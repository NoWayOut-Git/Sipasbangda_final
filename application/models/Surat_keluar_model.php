<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Surat keluar ("Surat Internal" / Nota Dinas).
 * Fungsi yang menulis data harus dipanggil di dalam transaksi.
 *
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property Agenda_model $Agenda_model
 */
class Surat_keluar_model extends CI_Model {

    const STATUS_OPTIONS = ['DIPERIKSA','DITANDATANGANI','DISPOSISI'];

    public function status_options($current = NULL){
        $options = self::STATUS_OPTIONS;

        if($current !== NULL && !in_array($current, $options, TRUE)){
            $options[] = $current;
        }
        return $options;
    }

    //------------ registrasi surat keluar -----------------
    public function register(array $d, $user_id) {
        $this->load->model('Agenda_model');
        $unit = $d['unit'];
        $ket  = (string)($d['keterangan'] ?? '');

        [$agenda, $year, $seq] = $this->Agenda_model->generate_sk($unit['unit_code']);

        $this->db->insert('_surat_keluar', [
            'nomor_agenda'       => $agenda,
            'tahun_agenda'       => $year,
            'urutan_agenda'      => $seq,
            'unit_pengolah_id'   => (int)$unit['id'],
            'nomor_nota_dinas'   => $d['nomor_nota_dinas'],
            'tanggal_nota_dinas' => $d['tanggal_nota_dinas'],
            'tujuan_nama'        => $d['tujuan_nama'] ?: 'Sesuai Nota Dinas',
            'perihal'            => $d['perihal'],
            'keterangan'         => $ket !== '' ? $ket : NULL,
            'status'             => $d['status'],
            'created_by'         => (int)$user_id,
        ]);
        /** @var int $id */
        $id = (int)$this->db->insert_id();

        $note = 'Registrasi surat internal dari ' . $unit['unit_name']
              . ' (Nomor ND: ' . $d['nomor_nota_dinas'] . ') telah diterima dan diregistrasi oleh petugas.';
        if ($ket !== '') {
            $note .= "\nCatatan Awal: " . $ket;
        }
        $this->add_keterangan_history($id, $note, $user_id);
        $this->add_status_history($id, NULL, $d['status'], 'Registrasi awal Nota Dinas dari ' . $unit['unit_code'], $user_id);

        $no_disp = $this->Agenda_model->ensure_nomor_disposisi_sk($id);

        return ['id' => $id, 'agenda' => $agenda, 'nomor_disposisi' => $no_disp];
    }

    public function add_status_history($sk_id, $status_lama, $status_baru, $keterangan, $user_id) {
        return $this->db->insert('_surat_keluar_status_histories', [
            'surat_keluar_id' => (int)$sk_id,
            'status_lama'     => $status_lama,
            'status_baru'     => $status_baru,
            'keterangan'      => $keterangan,
            'changed_by'      => (int)$user_id,
        ]);
    }

    public function add_keterangan_history($sk_id, $keterangan, $user_id) {
        return $this->db->insert('_surat_keluar_keterangan_histories', [
            'surat_keluar_id' => (int)$sk_id,
            'keterangan'      => $keterangan,
            'created_by'      => (int)$user_id,
        ]);
    }

    public function add_file($sk_id, array $f, $user_id) {
        $kategori = $f['kategori_file'] ?? 'NOTA_DINAS';

        /** @var array<string, mixed>|null $row */
        $row = $this->db->select_max('version_no', 'v')
            ->where(['surat_keluar_id' => (int)$sk_id, 'kategori_file' => $kategori])
            ->get('_surat_keluar_files')->row_array();

        return $this->db->insert('_surat_keluar_files', [
            'surat_keluar_id' => (int)$sk_id,
            'kategori_file'   => $kategori,
            'original_name'   => $f['original_name'],
            'storage_path'    => $f['storage_path'],
            'mime_type'       => $f['mime_type'],
            'size_bytes'      => (int)$f['size_bytes'],
            'sha256'          => $f['sha256'] ?: NULL,
            'version_no'      => (int)($row['v'] ?? 0) + 1,
            'uploaded_by'     => (int)$user_id,
        ]);
    }

    //------- daftar & pencarian surat 
    public function search($q = '', $unit_id = 0, $limit = 200) {
        $this->db->select(
            "sk.*, up.unit_name AS nama_unit_pengolah, up.unit_code AS kode_unit_pengolah,
             (SELECT f.id FROM _surat_keluar_files f WHERE f.surat_keluar_id = sk.id ORDER BY f.id DESC LIMIT 1) AS file_id,
             (SELECT f.original_name FROM _surat_keluar_files f WHERE f.surat_keluar_id = sk.id ORDER BY f.id DESC LIMIT 1) AS file_name,
             (SELECT COUNT(*) FROM _surat_keluar_keterangan_histories kh WHERE kh.surat_keluar_id = sk.id) AS count_histories",
            FALSE
        )->from('_surat_keluar sk')->join('_units up', 'up.id = sk.unit_pengolah_id', 'left');

        if ($q !== '') {
            $lk = $this->db->escape('%' . $q . '%');
            $this->db->where(
                "(sk.nomor_agenda ILIKE {$lk} OR sk.nomor_nota_dinas ILIKE {$lk}
                  OR sk.nomor_surat ILIKE {$lk} OR sk.perihal ILIKE {$lk}
                  OR up.unit_name ILIKE {$lk} OR sk.keterangan ILIKE {$lk})",
                NULL, FALSE
            );
        }
        if ((int)$unit_id > 0) {
            $this->db->where('sk.unit_pengolah_id', (int)$unit_id);
        }

        return $this->db->order_by('sk.created_at', 'DESC')
                        ->order_by('sk.id', 'DESC')
                        ->limit((int)$limit)
                        ->get()->result_array();
    }

    //--- catatan kronologis untuk banyak surat 
    public function get_keterangan_rows(array $ids) {
        $ids = array_map('intval', $ids);
        if (!$ids) return [];

        return $this->db->select('kh.surat_keluar_id, kh.keterangan, kh.created_at, u.name AS nama_petugas')
            ->from('_surat_keluar_keterangan_histories kh')
            ->join('_users u', 'u.id = kh.created_by', 'left')
            ->where_in('kh.surat_keluar_id', $ids)
            ->order_by('kh.created_at', 'ASC')
            ->order_by('kh.id', 'ASC')
            ->get()->result_array();
    }

    //---------- satu surat 
    public function find_with_unit($id) {
        return $this->db->select(
            "sk.*, up.unit_name AS nama_unit_pengolah, up.unit_code AS kode_unit_pengolah,
             (SELECT f.id FROM _surat_keluar_files f WHERE f.surat_keluar_id = sk.id ORDER BY f.id DESC LIMIT 1) AS file_id,
             (SELECT f.original_name FROM _surat_keluar_files f WHERE f.surat_keluar_id = sk.id ORDER BY f.id DESC LIMIT 1) AS file_name",
            FALSE
        )->from('_surat_keluar sk')
         ->join('_units up', 'up.id = sk.unit_pengolah_id', 'left')
         ->where('sk.id', (int)$id)
         ->get()->row_array();
    }

    //--------- edit surat 
    public function update_data($id, array $d, $user_id) {
        $id = (int)$id;
        $this->load->model('Agenda_model');

        /** @var array<string, mixed>|null $lama */
        $lama = $this->db->query('SELECT status FROM _surat_keluar WHERE id = ? FOR UPDATE', [$id])->row_array();
        if (!$lama) {
            throw new RuntimeException('Surat internal tidak ditemukan.');
        }

        $this->db->where('id', $id)->update('_surat_keluar', [
            'unit_pengolah_id'   => (int)$d['unit_pengolah_id'],
            'nomor_nota_dinas'   => $d['nomor_nota_dinas'],
            'tanggal_nota_dinas' => $d['tanggal_nota_dinas'],
            'tujuan_nama'        => $d['tujuan_nama'] ?: 'Sesuai Nota Dinas',
            'perihal'            => $d['perihal'],
            'status'             => $d['status'],
            'nomor_surat'        => $d['nomor_surat'] ?: NULL,
            'tanggal_surat'      => $d['tanggal_surat'] ?: NULL,
        ]);

        if ($d['status'] !== $lama['status']) {
            $this->add_status_history($id, $lama['status'], $d['status'], 'Status diubah melalui Edit Surat Internal', $user_id);
        }

        $note = 'Perubahan data surat internal dilakukan oleh petugas.';
        if (trim((string)($d['catatan_perubahan'] ?? '')) !== '') {
            $note .= "\nCatatan Perubahan: " . trim($d['catatan_perubahan']);
        }
        $this->add_keterangan_history($id, $note, $user_id);

        return $this->Agenda_model->ensure_nomor_disposisi_sk($id);
    }

    //------------ riwayat keterangan 

    public function get_options_for_history($unit_id = 0){
        $this->db->select('sk.id, sk.nomor_agenda, sk.nomor_nota_dinas, sk.perihal, up.unit_name, up.unit_code')
                 ->from('_surat_keluar sk')
                 ->join('_units up', 'up.id = sk.unit_pengolah_id', 'left');
        if ((int)$unit_id > 0) {
            $this->db->where('sk.unit_pengolah_id', (int)$unit_id);
        }
        return $this->db->order_by('sk.created_at', 'DESC')->order_by('sk.id', 'DESC')
                        ->limit(250)->get()->result_array();
    }

    public function get_keterangan_history($sk_id) {
        return $this->db->select('kh.*, u.name AS nama_petugas')
            ->from('_surat_keluar_keterangan_histories kh')
            ->join('_users u', 'u.id = kh.created_by')
            ->where('kh.surat_keluar_id', (int)$sk_id)
            ->order_by('kh.created_at', 'ASC')
            ->order_by('kh.id', 'ASC')
            ->get()->result_array();
    }

    public function add_progress($sk_id, $kategori, $catatan, $status_baru, $user_id, $restrict_unit_id = 0) {
        $sk_id = (int)$sk_id;
        $this->load->model('Agenda_model');

        if (!in_array($kategori, ['Diperiksa', 'Selesai', 'Dikembalikan'], TRUE)) {
            $kategori = 'Diperiksa';
        }

        /** @var array<string, mixed>|null $row */
        $row = $this->db->query(
            'SELECT id, status, nomor_agenda, unit_pengolah_id FROM _surat_keluar WHERE id = ? FOR UPDATE', [$sk_id]
        )->row_array();
        if (!$row) {
            throw new RuntimeException('Surat internal tidak ditemukan.');
        }
        if ((int)$restrict_unit_id > 0) {
            if ((int)$row['unit_pengolah_id'] !== (int)$restrict_unit_id) {
                throw new RuntimeException('Anda tidak berwenang memperbarui riwayat surat internal milik unit lain.');
            }
            $status_baru = '';
        }
        if ($status_baru !== '' && !in_array($status_baru, $this->status_options($row['status']), TRUE)) {
            $status_baru = '';
        }

        $full = '[' . $kategori . '] ' . $catatan;
        $this->add_keterangan_history($sk_id, $full, $user_id);

        $this->db->set('keterangan', $catatan);
        if ($status_baru !== '' && $status_baru !== $row['status']) {
            $this->db->set('status', $status_baru);
            $this->add_status_history($sk_id, $row['status'], $status_baru, $full, $user_id);
        }
        $this->db->where('id', $sk_id)->update('_surat_keluar');

        return [
            'nomor_agenda'    => $row['nomor_agenda'],
            'nomor_disposisi' => $this->Agenda_model->ensure_nomor_disposisi_sk($sk_id),
        ];
    }

    //------ verifikasi 

    public function get_pending_verification(){
        return $this->db->select(
            "sk.id, sk.nomor_agenda, sk.nomor_surat, sk.tujuan_nama, sk.perihal, sk.sifat_surat,
             sk.status, u.name AS pencatat,
             (SELECT COUNT(*) FROM _surat_keluar_files f WHERE f.surat_keluar_id = sk.id) AS jumlah_file",
            FALSE
        )->from('_surat_keluar sk')
         ->join('_users u', 'u.id = sk.created_by')
         ->where_in('sk.status', ['KONSEP', 'DIPERIKSA', 'MENUNGGU_PERSETUJUAN'])
         ->order_by('sk.created_at', 'DESC')
         ->get()->result_array();
    }

    public function apply_decision($id, $action, $notes, $user_id, $user_name) {
        $map = [
            'PERIKSA' => ['KONSEP', 'DIPERIKSA'],
            'SETUJUI' => ['MENUNGGU_PERSETUJUAN', 'DISETUJUI'],
            'TOLAK'   => ['MENUNGGU_PERSETUJUAN', 'DIPERIKSA'],
            'REVISI'  => ['DIPERIKSA', 'DIPERIKSA'],
        ];
        if (!isset($map[$action])) {
            throw new RuntimeException('Keputusan tidak valid.');
        }

        /** @var array<string, mixed>|null $row */
        $row = $this->db->query(
            'SELECT id, status FROM _surat_keluar WHERE id = ? FOR UPDATE', [(int)$id]
        )->row_array();
        if (!$row) {
            throw new RuntimeException('Surat keluar tidak ditemukan.');
        }
        [$diharapkan, $baru] = $map[$action];
        if ($row['status'] !== $diharapkan) {
            throw new RuntimeException('Status surat keluar tidak sesuai dengan tahap keputusan.');
        }

        $this->db->set('status', $baru);
        if ($action === 'SETUJUI') {
            $this->db->set('tanggal_persetujuan', 'NOW()', FALSE)
                     ->set('nama_pejabat_penyetuju', $user_name);
        }
        $this->db->where('id', (int)$id)->update('_surat_keluar');

        $this->add_status_history($id, $row['status'], $baru, $action . ': ' . $notes, $user_id);

        return ['status_lama' => $row['status'], 'status_baru' => $baru];
    }
}