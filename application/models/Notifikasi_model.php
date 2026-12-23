<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Notifikasi & pengingat otomatis. Asal: notifikasi.php, includes/notifications.php.
 *
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 */
class Notifikasi_model extends CI_Model {

    // Role penerima pengingat otomatis (notifications.php:240)
    const ROLE_PENERIMA = ['SUPER_ADMIN', 'ADMIN_PERSURATAN'];

    // ---------- Hitungan (dipakai di setiap halaman & dashboard) ----------

    /** @param int|string $user_id */
    public function count_unread($user_id) {
        return (int)$this->db->where('user_id', (int)$user_id)
            ->where('read_at IS NULL', NULL, FALSE)
            ->count_all_results('notifications');
    }

    // yang mendesak: terlambat / mendekati batas waktu
    /** @param int|string $user_id */
    public function count_urgent($user_id) {
        return (int)$this->db->where('user_id', (int)$user_id)
            ->where('read_at IS NULL', NULL, FALSE)
            ->where("(title ILIKE '%[TERLAMBAT]%' OR title ILIKE '%[MENDEKATI BATAS WAKTU]%')", NULL, FALSE)
            ->count_all_results('notifications');
    }

    // ---------- Daftar ----------

    // $filter: all|unread|overdue|due_soon|disposisi|surat_masuk|surat_keluar
    /**
     * @param int|string $user_id
     * @param string     $filter
     * @param int        $limit
     */
    public function get_for_user($user_id, $filter = 'all', $limit = 100) {
        $this->db->select('id, user_id, title, message, entity_type, entity_id, read_at, created_at')
                 ->from('notifications')
                 ->where('user_id', (int)$user_id);

        switch ($filter) {
            case 'unread':
                $this->db->where('read_at IS NULL', NULL, FALSE); break;
            case 'overdue':
                $this->db->where("title ILIKE '%[TERLAMBAT]%'", NULL, FALSE); break;
            case 'due_soon':
                $this->db->where("title ILIKE '%[MENDEKATI BATAS WAKTU]%'", NULL, FALSE); break;
            case 'disposisi':
                $this->db->where("(entity_type IN ('DISPOSISI','DISPOSISI_TUJUAN') OR title ILIKE '%Disposisi%')", NULL, FALSE); break;
            case 'surat_masuk':
                $this->db->where("(entity_type = 'SURAT_MASUK' OR title ILIKE '%Surat Eksternal%' OR title ILIKE '%Surat Masuk%')", NULL, FALSE); break;
            case 'surat_keluar':
                $this->db->where("(entity_type = 'SURAT_KELUAR' OR title ILIKE '%Surat Internal%' OR title ILIKE '%Surat Keluar%')", NULL, FALSE); break;
        }

        // Yang belum dibaca di atas, lalu terbaru dulu
        return $this->db->order_by('(read_at IS NULL)', 'DESC', FALSE)
                        ->order_by('created_at', 'DESC')
                        ->limit((int)$limit)
                        ->get()->result_array();
    }

    // kartu ringkasan (KPI)
    public function get_kpi() {
        $akhir = "('SELESAI','DITUTUP','DIBATALKAN')";

        /** @var object{n?: int|string}|null $overdueRow */
        $overdueRow = $this->db->query(
            "SELECT COUNT(DISTINCT dt.id) AS n FROM disposisi_tujuan dt
             JOIN disposisi d ON d.id = dt.disposisi_id
             WHERE dt.batas_waktu IS NOT NULL AND dt.batas_waktu < CURRENT_DATE
               AND dt.status NOT IN {$akhir} AND d.status = 'AKTIF'"
        )->row();
        $overdue = (int)($overdueRow->n ?? 0);

        /** @var object{n?: int|string}|null $dueSoonRow */
        $dueSoonRow = $this->db->query(
            "SELECT COUNT(DISTINCT dt.id) AS n FROM disposisi_tujuan dt
             JOIN disposisi d ON d.id = dt.disposisi_id
             WHERE dt.batas_waktu IS NOT NULL
               AND dt.batas_waktu >= CURRENT_DATE AND dt.batas_waktu <= CURRENT_DATE + 3
               AND dt.status NOT IN {$akhir} AND d.status = 'AKTIF'"
        )->row();
        $due_soon = (int)($dueSoonRow->n ?? 0);

        /** @var object{n?: int|string}|null $pendingSmRow */
        $pendingSmRow = $this->db->query(
            "SELECT COUNT(*) AS n FROM surat_masuk
             WHERE status IN ('DITERIMA','MENUNGGU_DISPOSISI') AND perlu_tindak_lanjut = 1
               AND tanggal_terima <= NOW() - INTERVAL '1 day'"
        )->row();
        $pending_sm = (int)($pendingSmRow->n ?? 0);

        return ['overdue' => $overdue, 'due_soon' => $due_soon, 'pending_sm' => $pending_sm];
    }

    // ---------- Tandai & hapus (milik sendiri atau notifikasi umum user_id NULL) ----------

    /**
     * @param int|string $id
     * @param int|string $user_id
     */
    public function mark_read($id, $user_id) {
        $this->db->set('read_at', 'NOW()', FALSE)
                 ->where('id', (int)$id)
                 ->where("(user_id = " . (int)$user_id . " OR user_id IS NULL)", NULL, FALSE)
                 ->where('read_at IS NULL', NULL, FALSE)
                 ->update('notifications');
        return $this->db->affected_rows() > 0;
    }

    /**
     * @param int|string $id
     * @param int|string $user_id
     */
    public function mark_unread($id, $user_id) {
        $this->db->set('read_at', NULL)
                 ->where('id', (int)$id)
                 ->where("(user_id = " . (int)$user_id . " OR user_id IS NULL)", NULL, FALSE)
                 ->update('notifications');
        return $this->db->affected_rows() > 0;
    }

    // Return: jumlah yang ditandai
    /** @param int|string $user_id */
    public function mark_all_read($user_id) {
        $this->db->set('read_at', 'NOW()', FALSE)
                 ->where('user_id', (int)$user_id)
                 ->where('read_at IS NULL', NULL, FALSE)
                 ->update('notifications');
        return (int)$this->db->affected_rows();
    }

    /**
     * @param int|string $id
     * @param int|string $user_id
     */
    public function delete($id, $user_id) {
        $this->db->where('id', (int)$id)
                 ->where("(user_id = " . (int)$user_id . " OR user_id IS NULL)", NULL, FALSE)
                 ->delete('notifications');
        return $this->db->affected_rows() > 0;
    }

    // Return: jumlah yang dihapus
    /** @param int|string $user_id */
    public function delete_read($user_id) {
        $this->db->where('user_id', (int)$user_id)
                 ->where('read_at IS NOT NULL', NULL, FALSE)
                 ->delete('notifications');
        return (int)$this->db->affected_rows();
    }

    // ---------- Membuat notifikasi ----------

    // tidak membuat duplikat notifikasi yang masih belum dibaca (judul + entitas + pengguna yang sama)
    /**
     * @param int|string      $user_id
     * @param string          $title
     * @param string          $message
     * @param string|null     $entity_type
     * @param int|string|null $entity_id
     */
    public function create_if_not_exists($user_id, $title, $message, $entity_type = NULL, $entity_id = NULL) {
        $ada = $this->db->query(
            'SELECT id FROM notifications
             WHERE user_id = ? AND entity_type IS NOT DISTINCT FROM ? AND entity_id IS NOT DISTINCT FROM ?
               AND title = ? AND read_at IS NULL LIMIT 1',
            [(int)$user_id, $entity_type, $entity_id !== NULL ? (int)$entity_id : NULL, $title]
        )->row_array();
        if ($ada) {
            return FALSE;
        }

        $this->db->insert('notifications', [
            'user_id'     => (int)$user_id,
            'title'       => $title,
            'message'     => $message,
            'entity_type' => $entity_type,
            'entity_id'   => $entity_id !== NULL ? (int)$entity_id : NULL,
        ]);
        return TRUE;
    }

    // notifikasi/memo manual. Return: id notifikasi
    /**
     * @param int|string      $user_id
     * @param string          $title
     * @param string          $message
     * @param string|null     $entity_type
     * @param int|string|null $entity_id
     * @return int
     */
    public function create_manual($user_id, $title, $message, $entity_type = NULL, $entity_id = NULL) {
        $this->db->insert('notifications', [
            'user_id'     => (int)$user_id,
            'title'       => $title,
            'message'     => $message,
            'entity_type' => $entity_type,
            'entity_id'   => $entity_id !== NULL ? (int)$entity_id : NULL,
        ]);
        /** @var int $id */
        $id = (int)$this->db->insert_id();
        return $id;
    }

    // siaran ke semua petugas aktif. Return: jumlah penerima
    /**
     * @param string          $title
     * @param string          $message
     * @param string|null     $entity_type
     * @param int|string|null $entity_id
     */
    public function broadcast($title, $message, $entity_type = NULL, $entity_id = NULL) {
        $rows = [];
        foreach ($this->get_active_user_ids() as $uid) {
            $rows[] = [
                'user_id'     => (int)$uid,
                'title'       => $title,
                'message'     => $message,
                'entity_type' => $entity_type,
                'entity_id'   => $entity_id !== NULL ? (int)$entity_id : NULL,
            ];
        }
        if (!$rows) return 0;
        $this->db->insert_batch('notifications', $rows);
        return count($rows);
    }

    // ---------- Daftar pengguna ----------

    // id semua pengguna aktif
    public function get_active_user_ids() {
        $rows = $this->db->select('id')->where('is_active', 1)
            ->where('deleted_at IS NULL', NULL, FALSE)->get('users')->result_array();
        return array_map('intval', array_column($rows, 'id'));
    }

    // untuk dropdown penerima
    public function get_active_users() {
        return $this->db->select('id, name, username')->where('is_active', 1)
            ->where('deleted_at IS NULL', NULL, FALSE)->order_by('name', 'ASC')
            ->get('users')->result_array();
    }

    /** @param array<int, string> $role_codes */
    public function get_active_user_ids_by_roles(array $role_codes) {
        if (!$role_codes) return [];
        $rows = $this->db->distinct()->select('u.id')
            ->from('users u')
            ->join('user_roles ur', 'ur.user_id = u.id')
            ->join('roles r', 'r.id = ur.role_id')
            ->where('u.is_active', 1)
            ->where('u.deleted_at IS NULL', NULL, FALSE)
            ->where_in('r.role_code', $role_codes)
            ->get()->result_array();
        return array_map('intval', array_column($rows, 'id'));
    }

    // ---------- Mesin pengingat otomatis (notifications.php:230-442) ----------

    /**
     * Periksa semua kondisi tenggat lalu terbitkan pengingat. $only_for_user_id membatasi
     * penerima ke satu pengguna (dipakai pemicu otomatis per pengguna).
     * Return: statistik (new_notifications_created, overdue_items, due_soon_items,
     *         pending_disposisi_items, pending_review_items)
     *
     * @param int|string|null $only_for_user_id
     */
    public function generate_reminders($only_for_user_id = NULL) {
        $created = 0;

        $penerima = $this->get_active_user_ids_by_roles(self::ROLE_PENERIMA);
        if ($only_for_user_id !== NULL) {
            $penerima = in_array((int)$only_for_user_id, $penerima, TRUE) ? [(int)$only_for_user_id] : [];
        }

        $overdue = $dueSoon = $pendingSm = $pendingSk = [];

        if ($penerima) {
            // 1. Disposisi terlambat
            $overdue = $this->get_overdue_targets();
            foreach ($overdue as $r) {
                $title = sprintf('[TERLAMBAT] Disposisi %s - Agenda %s', $r['unit_name'], $r['nomor_agenda']);
                $msg = sprintf(
                    'Tenggat waktu tindak lanjut pada surat agenda %s telah TERLEWATI %d hari (Batas: %s). Unit tujuan: %s. Perihal: "%s". Segera lakukan konfirmasi atau pembaruan monitoring.',
                    $r['nomor_agenda'], (int)$r['hari_terlambat'], date('d-m-Y', strtotime($r['batas_waktu'])),
                    $r['unit_name'], $r['perihal']
                );
                $created += $this->notify_many($penerima, $title, $msg, 'DISPOSISI_TUJUAN', (int)$r['target_id']);
            }

            // 2. Disposisi mendekati batas waktu (H-3 sampai hari-H)
            $dueSoon = $this->get_due_soon_targets(3);
            foreach ($dueSoon as $r) {
                $sisa  = (int)$r['sisa_hari'];
                $waktu = ($sisa === 0) ? 'HARI INI' : ($sisa . ' hari lagi');
                $title = sprintf('[MENDEKATI BATAS WAKTU] Disposisi %s - Agenda %s', $r['unit_name'], $r['nomor_agenda']);
                $msg = sprintf(
                    'Batas waktu tindak lanjut disposisi jatuh pada %s (%s). Unit: %s. Agenda: %s. Perihal: "%s". Pastikan perkembangan tindak lanjut dipantau.',
                    date('d-m-Y', strtotime($r['batas_waktu'])), $waktu, $r['unit_name'], $r['nomor_agenda'], $r['perihal']
                );
                $created += $this->notify_many($penerima, $title, $msg, 'DISPOSISI_TUJUAN', (int)$r['target_id']);
            }

            // 3. Surat masuk belum didisposisikan lebih dari 1 hari
            $pendingSm = $this->get_pending_surat_masuk();
            foreach ($pendingSm as $r) {
                $title = sprintf('[PERLU DISPOSISI] Surat Eksternal %s', $r['nomor_agenda']);
                $msg = sprintf(
                    'Surat eksternal dari %s perihal "%s" telah diterima sejak %s (%d hari lalu) dan belum dibuatkan disposisi pimpinan.',
                    $r['asal_nama'], $r['perihal'], date('d-m-Y H:i', strtotime($r['tanggal_terima'])), (int)$r['lama_hari']
                );
                $created += $this->notify_many($penerima, $title, $msg, 'SURAT_MASUK', (int)$r['id']);
            }

            // 4. Surat keluar menunggu pemeriksaan/persetujuan lebih dari 1 hari
            $pendingSk = $this->get_pending_surat_keluar();
            foreach ($pendingSk as $r) {
                $tahap = ($r['status'] === 'MENUNGGU_PERSETUJUAN') ? 'persetujuan' : 'pemeriksaan verifikator';
                $title = sprintf('[MENUNGGU PERSETUJUAN] Surat Internal %s', $r['nomor_agenda']);
                $msg = sprintf(
                    'Konsep surat internal agenda %s tujuan %s perihal "%s" menunggu tahap %s (%d hari dalam antrean).',
                    $r['nomor_agenda'], $r['tujuan_nama'], $r['perihal'], $tahap, (int)$r['lama_hari']
                );
                $created += $this->notify_many($penerima, $title, $msg, 'SURAT_KELUAR', (int)$r['id']);
            }
        }

        return [
            'new_notifications_created' => $created,
            'overdue_items'             => count($overdue),
            'due_soon_items'            => count($dueSoon),
            'pending_disposisi_items'   => count($pendingSm),
            'pending_review_items'      => count($pendingSk),
        ];
    }

    // ---------- Query sumber pengingat ----------

    public function get_overdue_targets() {
        return $this->db->query(
            "SELECT dt.id AS target_id, dt.batas_waktu, dt.status AS status_target, u.unit_name,
                    sm.id AS surat_masuk_id, sm.nomor_agenda, sm.perihal,
                    (CURRENT_DATE - dt.batas_waktu) AS hari_terlambat
             FROM disposisi_tujuan dt
             JOIN disposisi d ON d.id = dt.disposisi_id
             JOIN surat_masuk sm ON sm.id = d.surat_masuk_id
             JOIN units u ON u.id = dt.unit_id
             WHERE dt.batas_waktu IS NOT NULL AND dt.batas_waktu < CURRENT_DATE
               AND dt.status NOT IN ('SELESAI','DITUTUP','DIBATALKAN') AND d.status = 'AKTIF'
             ORDER BY dt.batas_waktu ASC"
        )->result_array();
    }

    /** @param int $days */
    public function get_due_soon_targets($days = 3) {
        $days = (int)$days;
        return $this->db->query(
            "SELECT dt.id AS target_id, dt.batas_waktu, dt.status AS status_target, u.unit_name,
                    sm.id AS surat_masuk_id, sm.nomor_agenda, sm.perihal,
                    (dt.batas_waktu - CURRENT_DATE) AS sisa_hari
             FROM disposisi_tujuan dt
             JOIN disposisi d ON d.id = dt.disposisi_id
             JOIN surat_masuk sm ON sm.id = d.surat_masuk_id
             JOIN units u ON u.id = dt.unit_id
             WHERE dt.batas_waktu IS NOT NULL
               AND dt.batas_waktu >= CURRENT_DATE AND dt.batas_waktu <= CURRENT_DATE + {$days}
               AND dt.status NOT IN ('SELESAI','DITUTUP','DIBATALKAN') AND d.status = 'AKTIF'
             ORDER BY dt.batas_waktu ASC"
        )->result_array();
    }

    public function get_pending_surat_masuk() {
        return $this->db->query(
            "SELECT sm.id, sm.nomor_agenda, sm.perihal, sm.asal_nama, sm.tanggal_terima,
                    (CURRENT_DATE - sm.tanggal_terima::date) AS lama_hari
             FROM surat_masuk sm
             WHERE COALESCE(sm.status, '') IN ('DITERIMA','MENUNGGU_DISPOSISI')
               AND sm.tanggal_terima IS NOT NULL
               AND sm.tanggal_terima <= NOW() - INTERVAL '1 day'
             ORDER BY sm.tanggal_terima ASC"
        )->result_array();
    }

    public function get_pending_surat_keluar() {
        return $this->db->query(
            "SELECT sk.id, sk.nomor_agenda, sk.perihal, sk.tujuan_nama, sk.status, sk.created_at,
                    (CURRENT_DATE - sk.created_at::date) AS lama_hari
             FROM surat_keluar sk
             WHERE sk.status IN ('DIPERIKSA','MENUNGGU_PERSETUJUAN')
               AND sk.created_at <= NOW() - INTERVAL '1 day'
             ORDER BY sk.created_at ASC"
        )->result_array();
    }

    // Kirim ke banyak penerima. Return: jumlah yang benar-benar dibuat
    /**
     * @param array<int, int> $user_ids
     * @param string          $title
     * @param string          $message
     * @param string|null     $entity_type
     * @param int|string|null $entity_id
     */
    private function notify_many(array $user_ids, $title, $message, $entity_type, $entity_id) {
        $n = 0;
        foreach ($user_ids as $uid) {
            if ($this->create_if_not_exists($uid, $title, $message, $entity_type, $entity_id)) {
                $n++;
            }
        }
        return $n;
    }
}