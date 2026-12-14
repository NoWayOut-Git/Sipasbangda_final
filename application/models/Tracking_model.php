<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tracking_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_tracking($q, $id = 0, $jenis = '')
    {
        $out = [
            'search_matches' => [],
            'search_result'  => NULL,
            'jenis_surat'    => '',
            'timeline'       => [],
            'last_updated'   => NULL,
        ];

        $q = trim((string) $q);
        if ($q === '') {
            return $out;
        }

        $out['search_matches'] = $this->cari($q);
        if (empty($out['search_matches'])) {
            return $out;
        }

        $chosen = $this->pilih_hasil($out['search_matches'], $q, (int) $id, strtoupper(trim((string) $jenis)));
        if ($chosen !== NULL) {
            $out['search_result'] = $chosen;
            $out['jenis_surat']   = $chosen['jenis_key'];
            list($out['timeline'], $out['last_updated']) = $this->get_linimasa($chosen);
        }

        return $out;
    }

    public function cari($q)
    {
        $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
        $matches = [];

        $rows = $this->_run("
            SELECT id, nomor_agenda, nomor_surat, tanggal_surat, tanggal_terima, asal_nama, perihal, status, updated_at
            FROM _surat_masuk
            WHERE COALESCE(sifat_surat, '') NOT IN ('RAHASIA', 'SANGAT_RAHASIA')
              AND (
                   nomor_agenda ILIKE ? ESCAPE '!'
                OR nomor_surat  ILIKE ? ESCAPE '!'
                OR asal_nama    ILIKE ? ESCAPE '!'
                OR perihal      ILIKE ? ESCAPE '!'
              )
            ORDER BY COALESCE(LOWER(nomor_agenda) = LOWER(?) OR LOWER(nomor_surat) = LOWER(?), FALSE) DESC,
                     tanggal_terima DESC, id DESC
            LIMIT 30
        ", [$like, $like, $like, $like, $q, $q])->result_array();

        foreach ($rows as $row) {
            $matches[] = [
                'jenis_key'       => 'SURAT_MASUK',
                'id'              => (int) $row['id'],
                'jenis'           => 'Surat Eksternal',
                'agenda'          => $row['nomor_agenda'],
                'nomor_dokumen'   => $row['nomor_surat'] ?: '-',
                'tanggal_dokumen' => $row['tanggal_surat'],
                'tanggal_terima'  => $row['tanggal_terima'],
                'asal'            => $row['asal_nama'] ?: '-',
                'perihal'         => $row['perihal'],
                'status'          => $row['status'],
                'updated_at'      => $row['updated_at'],
                'created_at'      => $row['tanggal_terima'],
            ];
        }

        $rows = $this->_run("
            SELECT sk.id, sk.nomor_agenda, sk.nomor_nota_dinas, sk.nomor_surat, sk.tanggal_nota_dinas, sk.tujuan_nama,
                   sk.perihal, sk.status, sk.updated_at, sk.created_at,
                   up.unit_name AS nama_direktorat, up.unit_code AS kode_direktorat
            FROM _surat_keluar sk
            LEFT JOIN _units up ON up.id = sk.unit_pengolah_id
            WHERE COALESCE(sk.sifat_surat, '') NOT IN ('RAHASIA', 'SANGAT_RAHASIA')
              AND (
                   sk.nomor_agenda     ILIKE ? ESCAPE '!'
                OR sk.nomor_nota_dinas ILIKE ? ESCAPE '!'
                OR sk.nomor_surat      ILIKE ? ESCAPE '!'
                OR sk.tujuan_nama      ILIKE ? ESCAPE '!'
                OR sk.perihal          ILIKE ? ESCAPE '!'
                OR up.unit_name        ILIKE ? ESCAPE '!'
                OR up.unit_code        ILIKE ? ESCAPE '!'
              )
            ORDER BY COALESCE(LOWER(sk.nomor_agenda) = LOWER(?)
                              OR LOWER(sk.nomor_nota_dinas) = LOWER(?)
                              OR LOWER(sk.nomor_surat) = LOWER(?), FALSE) DESC,
                     sk.created_at DESC, sk.id DESC
            LIMIT 30
        ", [$like, $like, $like, $like, $like, $like, $like, $q, $q, $q])->result_array();

        foreach ($rows as $row) {
            $asalLabel = trim((string) (isset($row['nama_direktorat']) ? $row['nama_direktorat'] : ''));
            if (!empty($row['kode_direktorat'])) {
                $asalLabel .= ($asalLabel !== '' ? ' (' . $row['kode_direktorat'] . ')' : $row['kode_direktorat']);
            }
            if ($asalLabel === '') {
                $asalLabel = $row['tujuan_nama'] ?: '-';
            }

            $matches[] = [
                'jenis_key'       => 'SURAT_KELUAR',
                'id'              => (int) $row['id'],
                'jenis'           => 'Surat Internal / Nota Dinas',
                'agenda'          => $row['nomor_agenda'],
                'nomor_dokumen'   => $row['nomor_nota_dinas'] ?: ($row['nomor_surat'] ?: '-'),
                'tanggal_dokumen' => $row['tanggal_nota_dinas'],
                'tanggal_terima'  => $row['created_at'],
                'asal'            => $asalLabel,
                'perihal'         => $row['perihal'],
                'status'          => $row['status'],
                'updated_at'      => $row['updated_at'],
                'created_at'      => $row['created_at'],
            ];
        }

        return $matches;
    }

    public function pilih_hasil(array $matches, $q, $selected_id = 0, $selected_jenis = '')
    {
        if ($selected_id > 0 && in_array($selected_jenis, ['SURAT_MASUK', 'SURAT_KELUAR'], TRUE)) {
            foreach ($matches as $m) {
                if ($m['jenis_key'] === $selected_jenis && $m['id'] === $selected_id) {
                    return $m;
                }
            }
        }

        foreach ($matches as $m) {
            if (strcasecmp((string) $m['agenda'], $q) === 0 || strcasecmp((string) $m['nomor_dokumen'], $q) === 0) {
                return $m;
            }
        }

        if (count($matches) === 1) {
            return $matches[0];
        }

        return NULL;
    }

    public function get_linimasa(array $chosen)
    {
        return $chosen['jenis_key'] === 'SURAT_MASUK'
            ? $this->_linimasa_surat_masuk($chosen)
            : $this->_linimasa_surat_keluar($chosen);
    }

    protected function _linimasa_surat_masuk(array $chosen)
    {
        $smRow = $this->_run(
            'SELECT nomor_agenda, nomor_agenda_sesditjen, tanggal_terima, created_at FROM _surat_masuk WHERE id = ?',
            [(int) $chosen['id']]
        )->row_array();
        if (!$smRow) $smRow = [];

        $tl = [];
        $waktuReg = (string) (isset($smRow['created_at']) ? $smRow['created_at'] : '') !== ''
            ? (string) $smRow['created_at']
            : (string) (isset($smRow['tanggal_terima']) ? $smRow['tanggal_terima'] : '');
        if ($waktuReg !== '') {
            $tl[] = ['waktu' => $waktuReg, 'ord' => 0, 'tipe' => 'REGISTRASI', 'judul' => 'Surat diterima dan diregistrasi',
                     'catatan' => 'Surat tercatat di ULA dengan Nomor Agenda ' . (isset($smRow['nomor_agenda']) ? $smRow['nomor_agenda'] : '-') . '.',
                     'unit_terkait' => NULL, 'nama_petugas' => NULL, 'status' => NULL];
        }

        $pimpinanLabel = [
            'DIRJEN'         => 'Direktur Jenderal',
            'SESDITJEN'      => 'Sekretaris Direktorat Jenderal',
            'KASUBBAG_TUPIM' => 'Kasubbag TU Pimpinan',
        ];
        $metodeLabel = [
            'SURAT_FISIK' => 'surat fisik', 'APLIKASI_RESMI' => 'aplikasi resmi',
            'EMAIL_DINAS' => 'email dinas', 'LAINNYA' => 'cara lain',
        ];

        $dispRows = $this->_run(
            'SELECT id, tingkat_pemberi_arahan, tanggal_disposisi, nomor_agenda_sesditjen
             FROM _disposisi WHERE surat_masuk_id = ? ORDER BY tanggal_disposisi ASC, id ASC',
            [(int) $chosen['id']]
        )->result_array();

        $tujuanByDisp = [];
        if ($dispRows) {
            $ids = array_map('intval', array_column($dispRows, 'id'));
            $rowsT = $this->_run("
                SELECT dt.disposisi_id, u.unit_name, dt.tanggal_distribusi, dt.metode_distribusi, dt.tanggal_konfirmasi_terima
                FROM _disposisi_tujuan dt
                JOIN _units u ON u.id = dt.unit_id
                WHERE dt.disposisi_id IN ?
                ORDER BY dt.id ASC
            ", [$ids])->result_array();
            foreach ($rowsT as $rt) {
                $tujuanByDisp[(int) $rt['disposisi_id']][] = $rt;
            }
        }

        foreach ($dispRows as $dr) {
            $tingkat = (string) $dr['tingkat_pemberi_arahan'];
            $label   = isset($pimpinanLabel[$tingkat]) ? $pimpinanLabel[$tingkat] : 'Pimpinan';
            $tujuan  = isset($tujuanByDisp[(int) $dr['id']]) ? $tujuanByDisp[(int) $dr['id']] : [];
            $namaUnit = array_column($tujuan, 'unit_name');

            $cat = $namaUnit ? 'Diteruskan kepada: ' . implode(', ', $namaUnit) . '.' : 'Disposisi dicatat oleh ULA.';
            if ($tingkat === 'SESDITJEN' && !empty($dr['nomor_agenda_sesditjen'])) {
                $cat .= ' No. Agenda Sesditjen: ' . $dr['nomor_agenda_sesditjen'] . '.';
            }
            $tl[] = ['waktu' => (string) $dr['tanggal_disposisi'], 'ord' => 1, 'tipe' => 'DISPOSISI', 'judul' => 'Disposisi dari ' . $label,
                     'catatan' => $cat, 'unit_terkait' => NULL, 'nama_petugas' => NULL, 'status' => NULL];

            foreach ($tujuan as $tj) {
                if (!empty($tj['tanggal_distribusi'])) {
                    $via = isset($metodeLabel[(string) $tj['metode_distribusi']]) ? $metodeLabel[(string) $tj['metode_distribusi']] : NULL;
                    $tl[] = ['waktu' => (string) $tj['tanggal_distribusi'], 'ord' => 2, 'tipe' => 'DISTRIBUSI', 'judul' => 'Disposisi didistribusikan',
                             'catatan' => 'Disposisi dari ' . $label . ' diserahkan ke unit tujuan' . ($via ? ' melalui ' . $via : '') . '.',
                             'unit_terkait' => $tj['unit_name'], 'nama_petugas' => NULL, 'status' => NULL];
                }
                if (!empty($tj['tanggal_konfirmasi_terima'])) {
                    $tl[] = ['waktu' => (string) $tj['tanggal_konfirmasi_terima'], 'ord' => 3, 'tipe' => 'TERIMA', 'judul' => 'Unit mengonfirmasi menerima disposisi',
                             'catatan' => 'Unit tujuan telah menerima disposisi dari ' . $label . '.',
                             'unit_terkait' => $tj['unit_name'], 'nama_petugas' => NULL, 'status' => NULL];
                }
            }
        }

        $updates = $this->_run("
            SELECT
                mu.tanggal_informasi AS waktu,
                mu.status_baru AS status,
                mu.catatan,
                u.unit_name AS unit_terkait,
                usr.name AS nama_petugas
            FROM _monitoring_updates mu
            JOIN _disposisi_tujuan dt ON dt.id = mu.disposisi_tujuan_id
            JOIN _units u ON u.id = dt.unit_id
            JOIN _disposisi d ON d.id = dt.disposisi_id
            LEFT JOIN _users usr ON usr.id = mu.dicatat_oleh
            WHERE d.surat_masuk_id = ?
            ORDER BY mu.tanggal_informasi ASC, mu.id ASC
        ", [(int) $chosen['id']])->result_array();

        foreach ($updates as $mu) {
            $tl[] = ['waktu' => (string) $mu['waktu'], 'ord' => 4, 'tipe' => 'UPDATE', 'judul' => 'Pembaruan perkembangan',
                     'catatan' => (string) $mu['catatan'], 'unit_terkait' => $mu['unit_terkait'],
                     'nama_petugas' => $mu['nama_petugas'], 'status' => (string) $mu['status']];
        }

        usort($tl, function (array $a, array $b) {
            return [strtotime($a['waktu']), $a['ord']] <=> [strtotime($b['waktu']), $b['ord']];
        });

        if (!empty($tl)) {
            $last = end($tl);
            $lastUpdated = $last['waktu'];
        } else {
            $lastUpdated = isset($chosen['updated_at']) && $chosen['updated_at'] ? $chosen['updated_at'] : $chosen['tanggal_terima'];
        }

        return [$tl, $lastUpdated];
    }

    protected function _linimasa_surat_keluar(array $chosen)
    {
        $tl = $this->_run("
            SELECT
                kh.created_at AS waktu,
                'PERKEMBANGAN'::text AS status,
                kh.keterangan AS catatan,
                up.unit_name AS unit_terkait,
                usr.name AS nama_petugas
            FROM _surat_keluar_keterangan_histories kh
            JOIN _surat_keluar sk ON sk.id = kh.surat_keluar_id
            LEFT JOIN _units up ON up.id = sk.unit_pengolah_id
            LEFT JOIN _users usr ON usr.id = kh.created_by
            WHERE kh.surat_keluar_id = ?
            ORDER BY kh.created_at ASC, kh.id ASC
        ", [(int) $chosen['id']])->result_array();

        if (!empty($tl)) {
            $last = end($tl);
            $lastUpdated = $last['waktu'];
        } else {
            $lastUpdated = isset($chosen['updated_at']) && $chosen['updated_at'] ? $chosen['updated_at'] : $chosen['created_at'];
        }

        return [$tl, $lastUpdated];
    }

    protected function _run($sql, $binds = FALSE)
    {
        $q = $this->db->query($sql, $binds);
        if ($q === FALSE) {
            $err = $this->db->error();
            throw new RuntimeException('Query gagal: ' . (isset($err['message']) ? $err['message'] : 'tidak diketahui'));
        }
        return $q;
    }
}