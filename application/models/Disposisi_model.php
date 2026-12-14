<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property Agenda_model                             $Agenda_model
 * @property Surat_masuk_model                        $Surat_masuk_model
 * @property Unit_model                               $Unit_model
 */
class Disposisi_model extends CI_Model {

    const ARAHAN_SESDITJEN = [
        'Siapkan Bahan',
        'Kita Bicarakan',
        'Proses lebih lanjut/Ikuti Perkembangan',
        'Koordinasikan/Konfirmasikan/Dimonitor',
        'Siapkan Dukungan/Tanggapan/Saran',
        'Dampingi/Hadiri/Wakili/Tugaskan',
        'Telaah/Cermati/Beri Penjelasan/Laporkan',
        'Tunjuk/Edarkan',
        'Jadwalkan/Ingatkan Saya',
        'ACC/UMP/Arsip',
    ];

    const TUJUAN_PER_PEMBERI = [
        'DIRJEN'         => ['BANGDA_SESDITJEN', 'BANGDA_PEIPD', 'BANGDA_SUPD 1', 'BANGDA_SUPD 2', 'BANGDA_SUPD 3', 'BANGDA_SUPD 4'],
        'SESDITJEN'      => ['KABAG_PERENCANAAN', 'KABAG_KEUANGAN', 'KOOR_PUU', 'KABAG_UMUM',
                             'BANGDA_PEIPD', 'BANGDA_SUPD 1', 'BANGDA_SUPD 2', 'BANGDA_SUPD 3', 'BANGDA_SUPD 4'],
        'KASUBBAG_TUPIM' => ['KABAG_LAINNYA', 'KASUBBAG_TU_PEIPD', 'KASUBBAG_TU_SUPD1', 'KASUBBAG_TU_SUPD2',
                             'KASUBBAG_TU_SUPD3', 'KASUBBAG_TU_SUPD4'],
        'LAINNYA'        => NULL,
    ];

    const KATEGORI_BERKAS = [
        'DIRJEN'         => 'DISPOSISI_DIRJEN',
        'SESDITJEN'      => 'DISPOSISI_SESDITJEN',
        'KASUBBAG_TUPIM' => 'DISPOSISI_TUPIM',
        'LAINNYA'        => 'DISPOSISI_LAINNYA',
    ];

    /**
     * @param string $tingkat
     * @return string
     */
    public function kategori_berkas($tingkat) {
        return self::KATEGORI_BERKAS[$tingkat] ?? 'DISPOSISI_LAINNYA';
    }

    /**
     * @param array  $checklist
     * @param string $arahan
     * @param string $instruksi
     * @return string
     */
    public function compose_instruksi(array $checklist, $arahan, $instruksi) {
        $full = '';
        if ($checklist) {
            $full .= "Petunjuk Checklist:\n- " . implode("\n- ", array_map(function ($x) {
                return strip_tags((string)$x);
            }, $checklist)) . "\n\n";
        }
        if ($arahan !== '') {
            $full .= "Arahan Pimpinan:\n" . $arahan . "\n\n";
        }
        if ($instruksi !== '') {
            $full .= "Instruksi/Tindak Lanjut:\n" . $instruksi;
        }
        return trim($full);
    }

    /**
     * @param string $tingkat
     * @param array  $unit_ids
     * @return array
     */
    public function filter_units_for_pemberi($tingkat, array $unit_ids) {
        $unit_ids = array_values(array_unique(array_filter(array_map('intval', $unit_ids))));
        if (!$unit_ids) return [];

        $allowed = self::TUJUAN_PER_PEMBERI[$tingkat] ?? NULL;
        if ($allowed === NULL) return $unit_ids;

        $rows  = $this->db->select('unit_code')->where_in('id', $unit_ids)->get('_units')->result_array();
        $codes = array_column($rows, 'unit_code');
        return array_diff($codes, $allowed) ? [] : $unit_ids;
    }

    /**
     * @param int $limit
     * @return array
     */
    public function get_surat_options($limit = 250) {
        return $this->db->select('id, nomor_agenda, nomor_surat, asal_nama, perihal, status')
            ->where_not_in('status', ['DIBATALKAN', 'DITUTUP'])
            ->order_by('tanggal_terima', 'DESC')->order_by('id', 'DESC')
            ->limit((int)$limit)->get('_surat_masuk')->result_array();
    }

    /**
     * @param int $surat_masuk_id
     * @return array
     */
    public function get_with_targets($surat_masuk_id) {
        $rows = $this->db->select('d.*, u.name AS nama_pencatat')
            ->from('_disposisi d')
            ->join('_users u', 'u.id = d.dicatat_oleh', 'left')
            ->where('d.surat_masuk_id', (int)$surat_masuk_id)
            ->order_by('d.tanggal_disposisi', 'DESC')->order_by('d.id', 'DESC')
            ->get()->result_array();

        foreach ($rows as &$r) {
            $r['targets'] = $this->db->select('dt.status AS status_target, u.unit_name, u.unit_code')
                ->from('_disposisi_tujuan dt')
                ->join('_units u', 'u.id = dt.unit_id')
                ->where('dt.disposisi_id', (int)$r['id'])
                ->get()->result_array();
        }
        unset($r);
        return $rows;
    }

    /**
     * @param int $surat_masuk_id
     * @return array
     */
    public function get_berkas($surat_masuk_id) {
        return $this->db->where('surat_masuk_id', (int)$surat_masuk_id)
            ->where("(kategori_file LIKE 'DISPOSISI%' OR kategori_file = 'SURAT_ASLI')", NULL, FALSE)
            ->order_by('id', 'DESC')
            ->get('_surat_masuk_files')->result_array();
    }

    /**
     * @param array      $d
     * @param array      $unit_ids
     * @param int|string $user_id
     * @return array
     */
    public function create(array $d, array $unit_ids, $user_id) {
        $this->load->model(['Agenda_model', 'Surat_masuk_model']);
        $sm_id   = (int)$d['surat_masuk_id'];
        $tingkat = $d['tingkat_pemberi_arahan'];

        $surat = $this->db->query(
            'SELECT id, status, nomor_agenda FROM _surat_masuk WHERE id = ? FOR UPDATE', [$sm_id]
        )->row_array();
        if (!$surat) {
            throw new RuntimeException('Surat eksternal tidak ditemukan.');
        }

        $no_ses = NULL;
        if ($tingkat === 'SESDITJEN') {
            $no_ses = $this->Agenda_model->ensure_agenda_sesditjen($sm_id);
        }

        $batas   = date('Y-m-d', strtotime('+7 days'));
        $catatan = trim((string)($d['catatan'] ?? ''));
        $this->db->insert('_disposisi', [
            'surat_masuk_id'         => $sm_id,
            'tingkat_pemberi_arahan' => $tingkat,
            'nomor_agenda_sesditjen' => $no_ses,
            'tanggal_disposisi'      => $d['tanggal_disposisi'] . ' ' . date('H:i:s'),
            'nama_pemberi_arahan'    => $d['nama_pemberi_arahan'],
            'instruksi'              => $d['instruksi'] . ($catatan !== '' ? "\n\nCatatan Tambahan:\n" . $catatan : ''),
            'batas_waktu_default'    => $batas,
            'dicatat_oleh'           => (int)$user_id,
        ]);
        $disp_id = (int)$this->db->insert_id();

        $jumlah = 0;
        foreach (array_values(array_unique(array_map('intval', $unit_ids))) as $uid) {
            $this->db->insert('_disposisi_tujuan', [
                'disposisi_id' => $disp_id,
                'unit_id'      => $uid,
                'batas_waktu'  => $batas,
                'status'       => 'DIDISTRIBUSIKAN',
            ]);
            $jumlah++;
        }

        $this->db->where('id', $sm_id)->update('_surat_masuk', ['status' => 'DIDISPOSISIKAN']);
        $this->Surat_masuk_model->add_status_history(
            $sm_id, $surat['status'], 'DIDISPOSISIKAN',
            'Lembar Disposisi (' . $tingkat . ') dicatat dan didistribusikan ke ' . $jumlah . ' unit',
            $user_id
        );

        return [
            'id'                     => $disp_id,
            'nomor_agenda'           => $surat['nomor_agenda'],
            'nomor_agenda_sesditjen' => $no_ses,
            'jumlah_unit'            => $jumlah,
        ];
    }

    /**
     * @param int        $surat_masuk_id
     * @param string     $tingkat
     * @param array      $f
     * @param int|string $user_id
     * @return mixed
     */
    public function add_berkas($surat_masuk_id, $tingkat, array $f, $user_id) {
        $this->load->model('Surat_masuk_model');
        $f['kategori_file'] = $this->kategori_berkas($tingkat);
        return $this->Surat_masuk_model->add_file($surat_masuk_id, $f, $user_id);
    }

    /**
     * @param int        $disposisi_id
     * @param int|string $user_id
     * @return array
     */
    public function delete($disposisi_id, $user_id) {
        $this->load->model('Surat_masuk_model');
        $id = (int)$disposisi_id;

        $disp = $this->db->query('SELECT * FROM _disposisi WHERE id = ? FOR UPDATE', [$id])->row_array();
        if (!$disp) {
            throw new RuntimeException('Disposisi tidak ditemukan.');
        }
        $sm_id = (int)$disp['surat_masuk_id'];

        $mon = (int)$this->db->query(
            'SELECT COUNT(*) AS n FROM _monitoring_updates mu
             JOIN _disposisi_tujuan dt ON dt.id = mu.disposisi_tujuan_id
             WHERE dt.disposisi_id = ?', [$id]
        )->row()->n;
        if ($mon > 0) {
            throw new RuntimeException('Disposisi tidak dapat dihapus karena sudah memiliki catatan monitoring tindak lanjut.');
        }

        $units = $this->db->select('u.unit_name')->from('_disposisi_tujuan dt')
            ->join('_units u', 'u.id = dt.unit_id')->where('dt.disposisi_id', $id)
            ->get()->result_array();
        $unit_names = array_column($units, 'unit_name');

        $files = $this->db->query(
            "SELECT id, storage_path FROM _surat_masuk_files
             WHERE surat_masuk_id = ? AND kategori_file LIKE 'DISPOSISI%'
               AND storage_path LIKE ? ESCAPE '!'",
            [$sm_id, '%/disp!_' . $id . '!_%']
        )->result_array();
        foreach ($files as $f) {
            $this->db->where('id', (int)$f['id'])->delete('_surat_masuk_files');
        }

        $this->db->where('disposisi_id', $id)->delete('_disposisi_tujuan');
        $this->db->where('id', $id)->delete('_disposisi');

        $sisa = (int)$this->db->where('surat_masuk_id', $sm_id)->count_all_results('_disposisi');
        if ($sisa === 0) {
            $s   = $this->db->query('SELECT status FROM _surat_masuk WHERE id = ? FOR UPDATE', [$sm_id])->row_array();
            $old = $s ? (string)$s['status'] : '';
            if ($old === 'DIDISPOSISIKAN') {
                $this->db->where('id', $sm_id)->update('_surat_masuk', ['status' => 'DITERIMA']);
                $this->Surat_masuk_model->add_status_history(
                    $sm_id, $old, 'DITERIMA', 'Disposisi dihapus; status dikembalikan', $user_id
                );
            }
        }

        return [
            'disposisi'      => $disp,
            'surat_masuk_id' => $sm_id,
            'unit_tujuan'    => $unit_names,
            'files'          => array_column($files, 'storage_path'),
        ];
    }

    /**
     * @param string $pimpinan_pemberi_arahan
     * @param string $format_param
     * @return string
     */
    public function resolve_format($pimpinan_pemberi_arahan, $format_param = '') {
        $format_param = strtolower((string)$format_param);
        if (in_array($format_param, ['dirjen', 'sesditjen', 'tupim'], TRUE)) {
            return $format_param;
        }
        switch ((string)$pimpinan_pemberi_arahan) {
            case 'SESDITJEN':      return 'sesditjen';
            case 'KASUBBAG_TUPIM': return 'tupim';
            default:               return 'dirjen';
        }
    }

    /**
     * @param int         $surat_masuk_id
     * @param string|null $tingkat
     * @return array
     */
    public function get_print_data($surat_masuk_id, $tingkat = NULL) {
        $this->db->from('_disposisi d')->where('d.surat_masuk_id', (int)$surat_masuk_id);
        if ($tingkat !== NULL) {
            $this->db->where('d.tingkat_pemberi_arahan', $tingkat);
        }
        $list = $this->db->select('d.*')
            ->order_by('d.tanggal_disposisi', 'ASC')->order_by('d.id', 'ASC')
            ->get()->result_array();

        $targets = [];
        if ($list) {
            $rows = $this->db->distinct()->select('u.unit_code, u.unit_name')
                ->from('_disposisi_tujuan dt')->join('_units u', 'u.id = dt.unit_id')
                ->where_in('dt.disposisi_id', array_map('intval', array_column($list, 'id')))
                ->get()->result_array();
            foreach ($rows as $r) $targets[$r['unit_code']] = $r['unit_name'];
        }
        return ['disposisi' => $list, 'targets' => $targets];
    }

    /**
     * @param int $surat_keluar_id
     * @return array|null
     */
    public function get_internal_print_data($surat_keluar_id) {
        $sk = $this->db->select('sk.*, up.unit_name AS nama_unit_pengolah, up.unit_code AS kode_unit_pengolah')
            ->from('_surat_keluar sk')
            ->join('_units up', 'up.id = sk.unit_pengolah_id', 'left')
            ->where('sk.id', (int)$surat_keluar_id)
            ->get()->row_array();
        if (!$sk) return NULL;

        $h = $this->db->select_max('changed_at', 'tgl')
            ->where(['surat_keluar_id' => (int)$surat_keluar_id, 'status_baru' => 'DISPOSISI'])
            ->get('_surat_keluar_status_histories')->row_array();

        return ['sk' => $sk, 'tgl_diterima' => (string)(($h['tgl'] ?? NULL) ?: $sk['created_at'])];
    }
}