<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Verifikasi & persetujuan. Asal: verifikasi.php (fungsi record_decision, baris 7-38, dan 47-49).
 * Bekerja dengan Surat_masuk_model dan Surat_keluar_model.
 *
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property Surat_masuk_model  $Surat_masuk_model
 * @property Surat_keluar_model $Surat_keluar_model
 * @property Audit_log          $Audit_log
 */
class Verifikasi_model extends CI_Model {

    // Jenis surat => keputusan yang boleh diambil (verifikasi.php:9)
    const AKSI = [
        'SURAT_MASUK'  => ['VERIFIKASI', 'KEMBALIKAN'],
        'SURAT_KELUAR' => ['PERIKSA', 'SETUJUI', 'TOLAK', 'REVISI'],
    ];

    //antrean keputusan: ['incoming' => surat masuk, 'outgoing' => surat keluar]
    public function get_pending() {
        $this->load->model(['Surat_masuk_model', 'Surat_keluar_model']);
        return [
            'incoming' => $this->Surat_masuk_model->get_pending_verification(),
            'outgoing' => $this->Surat_keluar_model->get_pending_verification(),
        ];
    }

    //riwayat keputusan terbaru
    /** @param int $limit */
    public function get_history($limit = 100) {
        return $this->db->select('d.*, u.name')
            ->from('surat_review_decisions d')
            ->join('users u', 'u.id = d.decided_by')
            ->order_by('d.created_at', 'DESC')
            ->limit((int)$limit)
            ->get()->result_array();
    }

    //simpan satu keputusan
    /**
     * @param string     $type
     * @param int|string $entity_id
     * @param string     $action
     * @param string     $notes
     * @param int|string $user_id
     */
    public function record($type, $entity_id, $action, $notes, $user_id) {
        return $this->db->insert('surat_review_decisions', [
            'entity_type' => $type,
            'entity_id'   => (int)$entity_id,
            'action'      => $action,
            'notes'       => $notes,
            'decided_by'  => (int)$user_id,
        ]);
    }

    /**
     * Ambil satu keputusan: ubah status surat, catat riwayat status, catat keputusan, catat audit.
     * Mengelola transaksinya sendiri (jangan dipanggil di dalam transaksi lain).
     * Melempar RuntimeException kalau catatan terlalu pendek, keputusan/status tidak valid,
     * atau surat tidak ditemukan; semua perubahan dibatalkan.
     * Return: ['status_lama' => ..., 'status_baru' => ...]
     *
     * @param string     $type
     * @param int|string $id
     * @param string     $action
     * @param string     $notes
     * @param int|string $user_id
     * @param string     $user_name
     */
    public function decide($type, $id, $action, $notes, $user_id, $user_name) {
        $id    = (int)$id;
        $notes = trim((string)$notes);

        if ($id <= 0 || mb_strlen($notes) < 5) {
            throw new RuntimeException('Catatan keputusan minimal 5 karakter.');
        }
        if (!isset(self::AKSI[$type]) || !in_array($action, self::AKSI[$type], TRUE)) {
            throw new RuntimeException('Keputusan tidak valid.');
        }

        $this->load->model(['Surat_masuk_model', 'Surat_keluar_model', 'Audit_log']);

        $this->db->trans_begin();
        try {
            if ($type === 'SURAT_MASUK') {
                $hasil = $this->Surat_masuk_model->apply_decision($id, $action, $notes, $user_id);
            } else {
                $hasil = $this->Surat_keluar_model->apply_decision($id, $action, $notes, $user_id, $user_name);
            }

            $this->record($type, $id, $action, $notes, $user_id);
            $this->Audit_log->log($action, 'surat_review_' . $type, $id, ['notes' => $notes]);

            $this->db->trans_commit();
            return $hasil;
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            throw $e;
        }
    }
}