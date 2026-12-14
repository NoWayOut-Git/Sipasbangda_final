<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Surat masuk (surat eksternal). Bagian 1: registrasi, daftar, hapus.
 * Fungsi yang menulis data (register, delete_with_children) harus dipanggil di dalam transaksi.
 *
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property Agenda_model                             $Agenda_model
 */
class Surat_masuk_model extends CI_Model
{
    public function register(array $d, $user_id)
    {
        $this->load->model('Agenda_model');
        [$agenda, $year, $seq] = $this->Agenda_model->generate_sm();

        $this->db->insert('_surat_masuk', [
            'nomor_agenda'            => $agenda,
            'tahun_agenda'            => $year,
            'urutan_agenda'           => $seq,
            'nomor_surat'             => $d['nomor_surat'],
            'tanggal_surat'           => $d['tanggal_surat'],
            'tanggal_terima'          => $d['tanggal_terima'] . ' ' . date('H:i:s'),
            'asal_nama'               => $d['asal_nama'],
            'perihal'                 => $d['perihal'],
            'arahan_menteri'          => $d['arahan_menteri'] ?: NULL,
            'arahan_sekjen_wamen'     => $d['arahan_sekjen_wamen'] ?: NULL,
            'sifat_surat'             => $d['sifat_surat'],
            'media_penerimaan'        => $d['media_penerimaan'],
            'pimpinan_pemberi_arahan' => $d['pimpinan_pemberi_arahan'] ?: NULL,
            'nomor_agenda_sesditjen'  => NULL,
            'status'                  => 'DITERIMA',
            'perlu_tindak_lanjut'     => 1,
            'created_by'              => (int) $user_id,
        ]);

        /** @var int $id */
        $id = (int) $this->db->insert_id();

        $agenda_pimpinan = NULL;
        if (($d['pimpinan_pemberi_arahan'] ?? '') === 'SESDITJEN') {
            $agenda_pimpinan = $this->Agenda_model->ensure_agenda_sesditjen($id);
        }

        $this->add_status_history($id, NULL, 'DITERIMA', 'Registrasi surat eksternal di ULA', $user_id);

        return [
            'id'              => $id,
            'agenda'          => $agenda,
            'agenda_pimpinan' => $agenda_pimpinan,
        ];
    }

    public function add_status_history($surat_id, $status_lama, $status_baru, $keterangan, $user_id)
    {
        return $this->db->insert('_surat_masuk_status_histories', [
            'surat_masuk_id' => (int) $surat_id,
            'status_lama'    => $status_lama,
            'status_baru'    => $status_baru,
            'keterangan'     => $keterangan,
            'changed_by'     => (int) $user_id,
        ]);
    }

    public function add_file($surat_id, array $f, $user_id)
    {
        return $this->db->insert('_surat_masuk_files', [
            'surat_masuk_id' => (int) $surat_id,
            'kategori_file'  => $f['kategori_file'] ?? 'SURAT_ASLI',
            'original_name'  => $f['original_name'],
            'storage_path'   => $f['storage_path'],
            'mime_type'      => $f['mime_type'],
            'size_bytes'     => (int) $f['size_bytes'],
            'sha256'         => $f['sha256'] ?: NULL,
            'version_no'     => (int) ($f['version_no'] ?? 1),
            'uploaded_by'    => (int) $user_id,
        ]);
    }

    public function search($q = '', $status = '', $limit = 200)
    {
        $this->db->select(
            "sm.*,
             (SELECT COUNT(*) FROM _disposisi d WHERE d.surat_masuk_id = sm.id) AS count_disposisi,
             (SELECT f.id FROM _surat_masuk_files f WHERE f.surat_masuk_id = sm.id ORDER BY f.id DESC LIMIT 1) AS file_id,
             (SELECT f.original_name FROM _surat_masuk_files f WHERE f.surat_masuk_id = sm.id ORDER BY f.id DESC LIMIT 1) AS file_name",
            FALSE
        )->from('_surat_masuk sm');

        if ($q !== '') {
            $lk = $this->db->escape('%' . $q . '%');
            $this->db->where(
                "(sm.nomor_agenda ILIKE {$lk} OR sm.nomor_surat ILIKE {$lk}
                  OR sm.perihal ILIKE {$lk} OR sm.asal_nama ILIKE {$lk})",
                NULL,
                FALSE
            );
        }

        if ($status !== '') {
            $this->db->where('sm.status', $status);
        }

        return $this->db->order_by('sm.tanggal_terima', 'DESC')
            ->order_by('sm.id', 'DESC')
            ->limit((int) $limit)
            ->get()
            ->result_array();
    }

    public function get_files_grouped(array $ids)
    {
        $ids = array_map('intval', $ids);
        if (!$ids) {
            return [];
        }

        $rows = $this->db->select('id, surat_masuk_id, kategori_file, original_name, version_no')
            ->where_in('surat_masuk_id', $ids)
            ->where('kategori_file !=', 'BUKTI_TINDAK_LANJUT')
            ->order_by('surat_masuk_id', 'ASC')
            ->order_by('version_no', 'DESC')
            ->order_by('id', 'DESC')
            ->get('_surat_masuk_files')
            ->result_array();

        $out = [];
        foreach ($rows as $r) {
            $out[(int) $r['surat_masuk_id']][] = [
                'id'       => (int) $r['id'],
                'kategori' => (string) $r['kategori_file'],
                'nama'     => (string) $r['original_name'],
                'versi'    => (int) $r['version_no'],
            ];
        }

        return $out;
    }

    public function get_disposisi_rows(array $ids)
    {
        $ids = array_map('intval', $ids);
        if (!$ids) {
            return [];
        }

        return $this->db->select(
            'd.id AS disp_id, d.surat_masuk_id, d.tingkat_pemberi_arahan, d.nama_pemberi_arahan,
             d.tanggal_disposisi, u.unit_name, dt.status AS tujuan_status',
            FALSE
        )
            ->from('_disposisi d')
            ->join('_disposisi_tujuan dt', 'dt.disposisi_id = d.id', 'left')
            ->join('_units u', 'u.id = dt.unit_id', 'left')
            ->where_in('d.surat_masuk_id', $ids)
            ->order_by('d.id', 'ASC')
            ->order_by('dt.id', 'ASC')
            ->get()
            ->result_array();
    }

    public function find($id)
    {
        return $this->db->get_where('_surat_masuk', ['id' => (int) $id])->row_array();
    }

    public function delete_with_children($id)
    {
        $id = (int) $id;

        $surat = $this->db->query('SELECT * FROM _surat_masuk WHERE id = ? FOR UPDATE', [$id])->row_array();
        if (!$surat) {
            throw new RuntimeException('Surat eksternal tidak ditemukan.');
        }

        /** @var object{n?: int|string}|null $monRow */
        $monRow = $this->db->query(
            'SELECT COUNT(*) AS n FROM _monitoring_updates mu
             JOIN _disposisi_tujuan dt ON dt.id = mu.disposisi_tujuan_id
             JOIN _disposisi d ON d.id = dt.disposisi_id
             WHERE d.surat_masuk_id = ?',
            [$id]
        )->row();
        $mon = (int) ($monRow->n ?? 0);

        if ($mon > 0) {
            throw new RuntimeException(
                'Surat ' . $surat['nomor_agenda'] . ' tidak dapat dihapus karena sudah memiliki catatan monitoring tindak lanjut. Gunakan perubahan status (Dibatalkan) pada menu Edit.'
            );
        }

        $disp_ids = array_map(
            'intval',
            array_column(
                $this->db->select('id')->get_where('_disposisi', ['surat_masuk_id' => $id])->result_array(),
                'id'
            )
        );

        $files = $this->db->select('storage_path, original_name')
            ->get_where('_surat_masuk_files', ['surat_masuk_id' => $id])
            ->result_array();

        if ($disp_ids) {
            $this->db->where_in('entity_type', ['DISPOSISI', 'DISPOSISI_TUJUAN'])
                ->where_in('entity_id', $disp_ids)
                ->delete('_notifications');
            $this->db->where_in('disposisi_id', $disp_ids)
                ->delete('_disposisi_tujuan');
            $this->db->where('surat_masuk_id', $id)
                ->update('_disposisi', ['parent_disposisi_id' => NULL]);
            $this->db->where_in('id', $disp_ids)
                ->delete('_disposisi');
        }

        $this->db->where(['entity_type' => 'SURAT_MASUK', 'entity_id' => $id])
            ->delete('_notifications');
        $this->db->where('surat_masuk_id', $id)
            ->delete('_surat_masuk_files');
        $this->db->where('surat_masuk_id', $id)
            ->delete('_surat_masuk_status_histories');
        $this->db->where('duplicate_of_id', $id)
            ->update('_surat_masuk', ['duplicate_of_id' => NULL]);
        $this->db->where('id', $id)
            ->delete('_surat_masuk');

        return [
            'surat'            => $surat,
            'files'            => $files,
            'jumlah_disposisi' => count($disp_ids),
        ];
    }

    public function find_with_file($id)
    {
        return $this->db->select(
            "sm.*,
             (SELECT f.id FROM _surat_masuk_files f WHERE f.surat_masuk_id = sm.id ORDER BY f.id DESC LIMIT 1) AS file_id,
             (SELECT f.original_name FROM _surat_masuk_files f WHERE f.surat_masuk_id = sm.id ORDER BY f.id DESC LIMIT 1) AS file_name",
            FALSE
        )->from('_surat_masuk sm')->where('sm.id', (int)$id)->get()->row_array();
    }

    public function update_data($id, array $d)
    {
        $id = (int)$id;

        $this->db->where('id', $id)->update('_surat_masuk', [
            'asal_nama'               => $d['asal_nama'],
            'nomor_surat'             => $d['nomor_surat'],
            'tanggal_surat'           => $d['tanggal_surat'],
            'tanggal_terima'          => $d['tanggal_terima'] . ' ' . date('H:i:s'),
            'perihal'                 => $d['perihal'],
            'arahan_menteri'          => $d['arahan_menteri'] ?: NULL,
            'arahan_sekjen_wamen'     => $d['arahan_sekjen_wamen'] ?: NULL,
            'sifat_surat'             => $d['sifat_surat'],
            'pimpinan_pemberi_arahan' => $d['pimpinan_pemberi_arahan'] ?: NULL,
        ]);

        if (($d['pimpinan_pemberi_arahan'] ?? '') === 'SESDITJEN') {
            $this->load->model('Agenda_model');
            $this->Agenda_model->ensure_agenda_sesditjen($id);
        }
    }

    public function change_status($id, $status_baru, $keterangan, $user_id)
    {
        /** @var array<string, mixed>|null $row */
        $row = $this->db->query(
            'SELECT status FROM _surat_masuk WHERE id = ? FOR UPDATE', [(int)$id]
        )->row_array();
        if (!$row) {
            throw new RuntimeException('Surat eksternal tidak ditemukan.');
        }

        $this->db->where('id', (int)$id)->update('_surat_masuk', ['status' => $status_baru]);
        $this->add_status_history($id, $row['status'], $status_baru, $keterangan, $user_id);
        return $row['status'];
    }

    public function get_pending_verification()
    {
        return $this->db->select(
            "sm.id, sm.nomor_agenda, sm.nomor_surat, sm.tanggal_surat, sm.tanggal_terima,
             sm.asal_nama, sm.perihal, sm.sifat_surat, sm.status, u.name AS pencatat,
             (SELECT COUNT(*) FROM _surat_masuk_files f WHERE f.surat_masuk_id = sm.id) AS jumlah_file",
            FALSE
        )->from('_surat_masuk sm')
         ->join('_users u', 'u.id = sm.created_by')
         ->where_in('sm.status', ['DITERIMA', 'DIVERIFIKASI'])
         ->order_by('sm.tanggal_terima', 'DESC')
         ->get()->result_array();
    }

    public function apply_decision($id, $action, $notes, $user_id)
    {
        if (!in_array($action, ['VERIFIKASI', 'KEMBALIKAN'], true)) {
            throw new RuntimeException('Keputusan tidak valid.');
        }

        /** @var array<string, mixed>|null $row */
        $row = $this->db->query(
            'SELECT id, status FROM _surat_masuk WHERE id = ? FOR UPDATE', [(int)$id]
        )->row_array();
        if (!$row) {
            throw new RuntimeException('Surat masuk tidak ditemukan.');
        }
        if (!in_array($row['status'], ['DITERIMA', 'DIVERIFIKASI'], true)) {
            throw new RuntimeException('Status surat tidak memungkinkan verifikasi.');
        }

        $baru = ($action === 'VERIFIKASI') ? 'DIVERIFIKASI' : 'DITERIMA';

        $this->db->set('status', $baru)
                 ->set('verified_by', (int)$user_id)
                 ->set('verified_at', 'NOW()', FALSE)
                 ->where('id', (int)$id)
                 ->update('_surat_masuk');

        $ket = ($action === 'VERIFIKASI' ? 'Verifikasi administrasi: ' : 'Dikembalikan untuk perbaikan: ') . $notes;
        $this->add_status_history($id, $row['status'], $baru, $ket, $user_id);

        return ['status_lama' => $row['status'], 'status_baru' => $baru];
    }
}