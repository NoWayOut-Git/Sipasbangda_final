<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Input                                  $input
 * @property CI_Loader                                 $load
 * @property CI_Session                                $session
 * @property Notifikasi_model                          $Notifikasi_model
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
        $this->load->model('Notifikasi_model');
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

        if ($this->_table_exists('notifications')) {
            $where  = [];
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
                $cekMilik = $this->db->query(
                    'SELECT 1 FROM notifications WHERE (user_id IS NULL OR user_id = ?) LIMIT 1',
                    [$userId]
                )->row_array();
                if (!empty($cekMilik)) {
                    $where[]  = '(user_id IS NULL OR user_id = ?)';
                    $params[] = $userId;
                }
            }

            $sql = 'SELECT * FROM notifications';
            if (!empty($where)) {
                $sql .= ' WHERE ' . implode(' AND ', $where);
            }
            $sql .= ' ORDER BY (read_at IS NULL) DESC, created_at DESC, id DESC LIMIT 200';
            $notifications = $this->db->query($sql, $params ?: FALSE)->result_array();

            $unreadSql    = 'SELECT COUNT(*) AS jml FROM notifications WHERE read_at IS NULL';
            $unreadParams = [];
            if ($userId > 0) {
                $cekUnreadMilik = $this->db->query(
                    'SELECT 1 FROM notifications WHERE read_at IS NULL AND (user_id IS NULL OR user_id = ?) LIMIT 1',
                    [$userId]
                )->row_array();
                if (!empty($cekUnreadMilik)) {
                    $unreadSql     .= ' AND (user_id IS NULL OR user_id = ?)';
                    $unreadParams[] = $userId;
                }
            }
            $unreadRow   = $this->db->query($unreadSql, $unreadParams ?: FALSE)->row_array();
            $unreadCount = (int) ($unreadRow['jml'] ?? 0);

            $urgentSql = "SELECT COUNT(*) AS jml FROM notifications
                          WHERE read_at IS NULL
                            AND (UPPER(COALESCE(title, '')) LIKE '%TERLAMBAT%'
                                 OR UPPER(COALESCE(title, '')) LIKE '%OVERDUE%'
                                 OR UPPER(COALESCE(title, '')) LIKE '%BATAS WAKTU%'
                                 OR UPPER(COALESCE(title, '')) LIKE '%JATUH TEMPO%')";
            $urgentParams = [];
            if ($userId > 0) {
                $cekUrgentMilik = $this->db->query(
                    "SELECT 1 FROM notifications
                     WHERE read_at IS NULL
                       AND (UPPER(COALESCE(title, '')) LIKE '%TERLAMBAT%'
                            OR UPPER(COALESCE(title, '')) LIKE '%OVERDUE%'
                            OR UPPER(COALESCE(title, '')) LIKE '%BATAS WAKTU%'
                            OR UPPER(COALESCE(title, '')) LIKE '%JATUH TEMPO%')
                       AND (user_id IS NULL OR user_id = ?) LIMIT 1",
                    [$userId]
                )->row_array();
                if (!empty($cekUrgentMilik)) {
                    $urgentSql     .= ' AND (user_id IS NULL OR user_id = ?)';
                    $urgentParams[] = $userId;
                }
            }
            $urgentRow   = $this->db->query($urgentSql, $urgentParams ?: FALSE)->row_array();
            $urgentCount = (int) ($urgentRow['jml'] ?? 0);
        }

        $kpi          = $this->Notifikasi_model->get_kpi();
        $kpiOverdue   = (int) ($kpi['overdue'] ?? 0);
        $kpiDueSoon   = (int) ($kpi['due_soon'] ?? 0);
        $kpiPendingSM = (int) ($kpi['pending_sm'] ?? 0);

        $activeUsers = $this->Notifikasi_model->get_active_users();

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

        if ($this->_table_exists('notifications')) {
            $stat = $this->Notifikasi_model->generate_reminders();
            $this->session->set_flashdata(
                'success',
                sprintf(
                    'Pengingat disinkronkan (%d notifikasi baru dibuat).',
                    (int) ($stat['new_notifications_created'] ?? 0)
                )
            );
        } else {
            $this->session->set_flashdata('error', 'Tabel notifications belum tersedia di database.');
        }

        redirect('notifikasi');
    }

    public function mark_all_read()
    {
        if (!$this->_require_login()) {
            return;
        }
        $userId = $this->_current_user_id();
        if ($this->_table_exists('notifications')) {
            if ($userId > 0) {
                $this->db->query('UPDATE notifications SET read_at = NOW() WHERE read_at IS NULL AND (user_id IS NULL OR user_id = ?)', [$userId]);
            } else {
                $this->db->query('UPDATE notifications SET read_at = NOW() WHERE read_at IS NULL');
            }
        }
        $this->session->set_flashdata('success', 'Semua notifikasi ditandai sudah dibaca.');
        redirect('notifikasi');
    }

    public function delete_read()
    {
        if (!$this->_require_login()) {
            return;
        }
        $userId = $this->_current_user_id();
        if ($this->_table_exists('notifications')) {
            if ($userId > 0) {
                $this->db->query('DELETE FROM notifications WHERE read_at IS NOT NULL AND (user_id IS NULL OR user_id = ?)', [$userId]);
            } else {
                $this->db->query('DELETE FROM notifications WHERE read_at IS NOT NULL');
            }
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
        $userId = $this->_current_user_id();

        if ($id > 0 && $this->_table_exists('notifications')) {
            if ($action === 'mark_read') {
                $this->Notifikasi_model->mark_read($id, $userId);
            } elseif ($action === 'mark_unread') {
                $this->Notifikasi_model->mark_unread($id, $userId);
            }
        }
        redirect('notifikasi');
    }

    public function delete()
    {
        if (!$this->_require_login()) {
            return;
        }
        $id     = (int) $this->input->post('id', TRUE);
        $userId = $this->_current_user_id();
        if ($id > 0 && $this->_table_exists('notifications')) {
            $this->Notifikasi_model->delete($id, $userId);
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

        if ($this->_table_exists('notifications')) {
            $eType = $entityType !== '' ? $entityType : NULL;
            $eId   = $entityId > 0 ? $entityId : NULL;

            if ($targetType === 'all') {
                $this->Notifikasi_model->broadcast($title, $message, $eType, $eId);
            } elseif ($targetUserId > 0) {
                $this->Notifikasi_model->create_manual($targetUserId, $title, $message, $eType, $eId);
            } else {
                $this->db->insert('notifications', [
                    'user_id'     => NULL,
                    'title'       => $title,
                    'message'     => $message,
                    'entity_type' => $eType,
                    'entity_id'   => $eId,
                    'created_at'  => date('Y-m-d H:i:s'),
                ]);
            }
            $this->session->set_flashdata('success', 'Pengingat manual berhasil dikirim.');
        } else {
            $this->session->set_flashdata('error', 'Tabel notifications belum tersedia di database.');
        }

        redirect('notifikasi');
    }
}