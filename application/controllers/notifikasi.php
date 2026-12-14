<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Input                                  $input
 * @property CI_Loader                                 $load
 * @property CI_Session                                $session
 */
class Notifikasi extends MY_Controller
{
    private const VALID_FILTERS = [
        'all',
        'unread',
        'overdue',
        'due_soon',
        'disposisi',
        'surat_masuk',
        'surat_keluar',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
    }

    private function _require_login(): bool
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return FALSE;
        }
        return TRUE;
    }

    private function _current_user_id(): int
    {
        $uid = (int) $this->session->userdata('user_id');
        if ($uid > 0) {
            return $uid;
        }
        $user = $this->session->userdata('user');
        return is_array($user) ? (int) ($user['id'] ?? 0) : 0;
    }

    private function _table_exists(string $table): bool
    {
        $row = $this->db->query(
            "SELECT to_regclass(?) AS reg",
            ['public.' . $table]
        )->row_array();
        return !empty($row['reg']);
    }

    public function index()
    {
        if (!$this->_require_login()) {
            return;
        }

        $filter = strtolower(trim((string) $this->input->get('filter', TRUE)));
        if (!in_array($filter, self::VALID_FILTERS, TRUE)) {
            $filter = 'all';
        }

        $userId        = $this->_current_user_id();
        $notifications = [];
        $unreadCount   = 0;
        $urgentCount   = 0;

        if ($this->_table_exists('_notifications')) {
            $where = [];
            $params = [];

            if ($filter === 'unread') {
                $where[] = 'read_at IS NULL';
            } elseif ($filter === 'overdue') {
                $where[] = "(UPPER(COALESCE(title, '')) LIKE '%TERLAMBAT%' OR UPPER(COALESCE(title, '')) LIKE '%OVERDUE%')";
            } elseif ($filter === 'due_soon') {
                $where[] = "(UPPER(COALESCE(title, '')) LIKE '%JATUH TEMPO%' OR UPPER(COALESCE(title, '')) LIKE '%H-3%' OR UPPER(COALESCE(title, '')) LIKE '%BATAS WAKTU%')";
            } elseif ($filter === 'disposisi') {
                $where[] = "UPPER(COALESCE(entity_type, '')) LIKE '%DISPOSISI%'";
            } elseif ($filter === 'surat_masuk') {
                $where[] = "UPPER(COALESCE(entity_type, '')) = 'SURAT_MASUK'";
            } elseif ($filter === 'surat_keluar') {
                $where[] = "UPPER(COALESCE(entity_type, '')) = 'SURAT_KELUAR'";
            }

            if ($userId > 0) {
                $where[] = '(user_id IS NULL OR user_id = ?)';
                $params[] = $userId;
            }

            $sql = 'SELECT * FROM _notifications';
            if (!empty($where)) {
                $sql .= ' WHERE ' . implode(' AND ', $where);
            }
            $sql .= ' ORDER BY created_at DESC, id DESC LIMIT 200';
            $notifications = $this->db->query($sql, $params ?: FALSE)->result_array();

            $unreadSql = 'SELECT COUNT(*) AS jml FROM _notifications WHERE read_at IS NULL';
            $unreadParams = [];
            if ($userId > 0) {
                $unreadSql .= ' AND (user_id IS NULL OR user_id = ?)';
                $unreadParams[] = $userId;
            }
            $unreadRow = $this->db->query($unreadSql, $unreadParams ?: FALSE)->row_array();
            $unreadCount = (int) ($unreadRow['jml'] ?? 0);

            $urgentRow = $this->db->query(
                "SELECT COUNT(*) AS jml FROM _notifications
                 WHERE read_at IS NULL
                   AND (UPPER(COALESCE(title, '')) LIKE '%TERLAMBAT%' OR UPPER(COALESCE(title, '')) LIKE '%OVERDUE%')"
            )->row_array();
            $urgentCount = (int) ($urgentRow['jml'] ?? 0);
        }

        $kpiOverdue = 0;
        $kpiDueSoon = 0;
        if ($this->_table_exists('_disposisi_tujuan')) {
            $rowOverdue = $this->db->query(
                "SELECT COUNT(*) AS jml
                 FROM _disposisi_tujuan
                 WHERE batas_waktu IS NOT NULL
                   AND TRIM(batas_waktu::text) <> ''
                   AND NULLIF(TRIM(batas_waktu::text), '')::date < CURRENT_DATE
                   AND COALESCE(status, '') NOT IN ('SELESAI', 'DITUTUP', 'DIBATALKAN')"
            )->row_array();
            $kpiOverdue = (int) ($rowOverdue['jml'] ?? 0);

            $rowDueSoon = $this->db->query(
                "SELECT COUNT(*) AS jml
                 FROM _disposisi_tujuan
                 WHERE batas_waktu IS NOT NULL
                   AND TRIM(batas_waktu::text) <> ''
                   AND NULLIF(TRIM(batas_waktu::text), '')::date >= CURRENT_DATE
                   AND NULLIF(TRIM(batas_waktu::text), '')::date <= (CURRENT_DATE + INTERVAL '3 days')::date
                   AND COALESCE(status, '') NOT IN ('SELESAI', 'DITUTUP', 'DIBATALKAN')"
            )->row_array();
            $kpiDueSoon = (int) ($rowDueSoon['jml'] ?? 0);
        }

        $kpiPendingSM = 0;
        if ($this->_table_exists('_surat_masuk')) {
            $rowPending = $this->db->query(
                "SELECT COUNT(*) AS jml
                 FROM _surat_masuk
                 WHERE COALESCE(status, '') IN ('DITERIMA', 'DIVERIFIKASI', 'MENUNGGU_DISPOSISI')
                   AND tanggal_terima IS NOT NULL
                   AND TRIM(tanggal_terima::text) <> ''
                   AND NULLIF(TRIM(tanggal_terima::text), '')::timestamp <= (NOW() - INTERVAL '24 hours')::timestamp"
            )->row_array();
            $kpiPendingSM = (int) ($rowPending['jml'] ?? 0);
        }

        $activeUsers = [];
        if ($this->_table_exists('_users')) {
            $activeUsers = $this->db->query(
                "SELECT id, name, username
                 FROM _users
                 WHERE is_active::text IN ('1', 'true', 't', 'TRUE', 'Y', 'y')
                 ORDER BY name ASC"
            )->result_array();
        }

        $this->render('notifikasi', [
            'filter'        => $filter,
            'notifications' => $notifications,
            'unreadCount'   => $unreadCount,
            'urgentCount'   => $urgentCount,
            'kpiOverdue'    => $kpiOverdue,
            'kpiDueSoon'    => $kpiDueSoon,
            'kpiPendingSM'  => $kpiPendingSM,
            'activeUsers'   => $activeUsers,
            'canManage'     => TRUE,
        ]);
    }

    public function sync()
    {
        if (!$this->_require_login()) {
            return;
        }
        $this->session->set_flashdata('success', 'Pengingat berhasil disinkronkan.');
        redirect('notifikasi');
    }

    public function mark_all_read()
    {
        if (!$this->_require_login()) {
            return;
        }
        if ($this->_table_exists('_notifications')) {
            $this->db->query('UPDATE _notifications SET read_at = NOW() WHERE read_at IS NULL');
        }
        $this->session->set_flashdata('success', 'Semua notifikasi ditandai sudah dibaca.');
        redirect('notifikasi');
    }

    public function delete_read()
    {
        if (!$this->_require_login()) {
            return;
        }
        if ($this->_table_exists('_notifications')) {
            $this->db->query('DELETE FROM _notifications WHERE read_at IS NOT NULL');
        }
        $this->session->set_flashdata('success', 'Notifikasi yang sudah dibaca telah dibersihkan.');
        redirect('notifikasi');
    }

    public function update_status()
    {
        if (!$this->_require_login()) {
            return;
        }
        $id     = (int) $this->input->post('id', TRUE);
        $action = (string) $this->input->post('action', TRUE);

        if ($id > 0 && $this->_table_exists('_notifications')) {
            if ($action === 'mark_read') {
                $this->db->query('UPDATE _notifications SET read_at = NOW() WHERE id = ?', [$id]);
            } elseif ($action === 'mark_unread') {
                $this->db->query('UPDATE _notifications SET read_at = NULL WHERE id = ?', [$id]);
            }
        }
        redirect('notifikasi');
    }

    public function delete()
    {
        if (!$this->_require_login()) {
            return;
        }
        $id = (int) $this->input->post('id', TRUE);
        if ($id > 0 && $this->_table_exists('_notifications')) {
            $this->db->query('DELETE FROM _notifications WHERE id = ?', [$id]);
        }
        redirect('notifikasi');
    }

    public function send_manual()
    {
        if (!$this->_require_login()) {
            return;
        }

        $targetType   = (string) $this->input->post('target_type', TRUE);
        $targetUserId = (int) $this->input->post('target_user_id', TRUE);
        $title        = trim((string) $this->input->post('title', TRUE));
        $entityType   = trim((string) $this->input->post('entity_type', TRUE));
        $entityId     = (int) $this->input->post('entity_id', TRUE);
        $message      = trim((string) $this->input->post('message', TRUE));

        if ($title === '' || $message === '') {
            $this->session->set_flashdata('error', 'Judul dan isi pesan pengingat wajib diisi.');
            redirect('notifikasi');
            return;
        }

        if ($this->_table_exists('_notifications')) {
            $uid = ($targetType === 'all' || $targetUserId <= 0) ? NULL : $targetUserId;
            $this->db->insert('_notifications', [
                'user_id'     => $uid,
                'title'       => $title,
                'message'     => $message,
                'entity_type' => $entityType !== '' ? $entityType : NULL,
                'entity_id'   => $entityId > 0 ? $entityId : NULL,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
            $this->session->set_flashdata('success', 'Pengingat manual berhasil dikirim.');
        } else {
            $this->session->set_flashdata('error', 'Tabel _notifications belum tersedia di database.');
        }

        redirect('notifikasi');
    }
}