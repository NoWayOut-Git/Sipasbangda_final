<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property Audit_log $Audit_log
 */
//ambil daftar arsip surat masuk
class Arsip_model extends CI_Model
{
    const JENIS_VALID = ['SURAT_MASUK', 'SURAT_KELUAR', 'MONITORING'];
    const MAKS_BYTE   = 10485760;   // 10 MB (validasi dilakukan controller)

    // Kategori yang diizinkan per jenis arsip
    const KATEGORI_PER_JENIS = [
        'SURAT_MASUK'  => ['SURAT_ASLI', 'LAMPIRAN', 'DISPOSISI', 'DISPOSISI_DIRJEN', 'DISPOSISI_SESDITJEN', 'DISPOSISI_TUPIM', 'DISPOSISI_LAINNYA', 'BUKTI_TINDAK_LANJUT', 'LAINNYA'],
        'SURAT_KELUAR' => ['KONSEP', 'FINAL', 'LAMPIRAN', 'BUKTI_PENGIRIMAN', 'LAINNYA'],
        'MONITORING'   => ['BUKTI_TINDAK_LANJUT'],
    ];

    const LABEL_KATEGORI = [
        'SURAT_ASLI' => 'Surat asli', 'LAMPIRAN' => 'Lampiran', 'DISPOSISI' => 'Disposisi',
        'DISPOSISI_DIRJEN' => 'Disposisi Dirjen', 'DISPOSISI_SESDITJEN' => 'Disposisi Sesditjen',
        'DISPOSISI_TUPIM' => 'Disposisi Kasubbag TU Pimpinan', 'DISPOSISI_LAINNYA' => 'Disposisi pimpinan lainnya',
        'BUKTI_TINDAK_LANJUT' => 'Bukti tindak lanjut', 'KONSEP' => 'Konsep', 'FINAL' => 'Dokumen final',
        'BUKTI_PENGIRIMAN' => 'Bukti pengiriman', 'LAINNYA' => 'Lainnya',
    ];

    const TAB = [
        ''          => 'Semua',
        'DIRJEN'    => 'Disposisi Dirjen',
        'SESDITJEN' => 'Disposisi Sesditjen',
        'TUPIM'     => 'Disposisi Kasubbag TU Pimpinan',
        'LAIN'      => 'Dokumen lainnya',
    ];

    const OPSI_TIPE = [
        'SURAT_MASUK'  => 'Surat Eksternal',
        'SURAT_KELUAR' => 'Surat Internal',
        'MONITORING'   => 'Bukti tindak lanjut',
    ];

    // Tabel berkas per jenis (nama tetap/aman, tidak berasal dari input)
    protected $_peta = [
        'SURAT_MASUK'  => ['tabel' => '_surat_masuk_files',      'fk' => 'surat_masuk_id',      'induk' => '_surat_masuk',        'versi' => TRUE,  'tak_ada' => 'Surat masuk tidak ditemukan.'],
        'SURAT_KELUAR' => ['tabel' => '_surat_keluar_files',     'fk' => 'surat_keluar_id',     'induk' => '_surat_keluar',       'versi' => TRUE,  'tak_ada' => 'Surat keluar tidak ditemukan.'],
        'MONITORING'   => ['tabel' => '_monitoring_update_files', 'fk' => 'monitoring_update_id', 'induk' => '_monitoring_updates', 'versi' => FALSE, 'tak_ada' => 'Riwayat monitoring tidak ditemukan.'],
    ];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // =========================================================================
    // DATA DROPDOWN FORM UNGGAH
    // =========================================================================

    /**
     * @param string $jenis
     * @param string $kategori
     * @return bool
     */
    public function kategori_valid($jenis, $kategori)
    {
        return isset(self::KATEGORI_PER_JENIS[$jenis]) && in_array($kategori, self::KATEGORI_PER_JENIS[$jenis], TRUE);
    }

    /**
     * @param int $limit
     * @return array
     */
    public function get_dropdown_surat_masuk($limit = 300)
    {
        return $this->_run("SELECT id, nomor_agenda, perihal, sifat_surat FROM _surat_masuk
                            WHERE status <> 'DIBATALKAN' ORDER BY id DESC LIMIT " . (int) $limit)->result_array();
    }

    /**
     * @param int $limit
     * @return array
     */
    public function get_dropdown_surat_keluar($limit = 300)
    {
        return $this->_run("SELECT id, nomor_agenda, perihal, sifat_surat FROM _surat_keluar
                            WHERE status <> 'DIBATALKAN' ORDER BY id DESC LIMIT " . (int) $limit)->result_array();
    }

    /**
     * @param int $limit
     * @return array
     */
    public function get_dropdown_monitoring($limit = 300)
    {
        return $this->_run("
            SELECT mu.id, sm.nomor_agenda, u.unit_name, mu.tanggal_informasi
            FROM _monitoring_updates mu
            JOIN _disposisi_tujuan dt ON dt.id = mu.disposisi_tujuan_id
            JOIN _units u ON u.id = dt.unit_id
            JOIN _disposisi d ON d.id = dt.disposisi_id
            JOIN _surat_masuk sm ON sm.id = d.surat_masuk_id
            ORDER BY mu.id DESC LIMIT " . (int) $limit)->result_array();
    }

    // =========================================================================
    // DAFTAR & PENCARIAN ARSIP
    // =========================================================================

    /**
     * Daftar arsip gabungan (surat masuk + surat keluar + bukti monitoring).
     *
     * @param string $filter ''|'DIRJEN'|'SESDITJEN'|'TUPIM'|'LAIN' (tab); nilai lain dianggap ''
     * @param string $q      kata kunci (maks 100 karakter; dipotong di sini)
     * @param string $tipe   ''|'SURAT_MASUK'|'SURAT_KELUAR'|'MONITORING'; nilai lain dianggap ''
     * @param int    $limit
     * @return array
     */
    public function cari_arsip($filter = '', $q = '', $tipe = '', $limit = 200)
    {
        $q = trim((string) $q);
        if (function_exists('mb_substr')) {
            $q = mb_substr($q, 0, 100, 'UTF-8');
        } else {
            $q = substr($q, 0, 100);
        }
        if (!isset(self::OPSI_TIPE[$tipe])) {
            $tipe = '';
        }

        $filterMap = [
            'DIRJEN'    => "kategori = 'DISPOSISI_DIRJEN'",
            'SESDITJEN' => "kategori = 'DISPOSISI_SESDITJEN'",
            'TUPIM'     => "kategori = 'DISPOSISI_TUPIM'",
            // semua kategori kecuali yang berawalan DISPOSISI_ (underscore literal)
            'LAIN'      => "kategori NOT ILIKE 'DISPOSISI!_%' ESCAPE '!'",
        ];

        $where = [];
        $p     = [];
        if (isset($filterMap[$filter])) {
            $where[] = $filterMap[$filter];
        }
        if ($tipe !== '') {
            $where[] = 'tipe = ?';
            $p[]     = $tipe;
        }
        if ($q !== '') {
            $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
            $cols = ['nomor_agenda', 'perihal', 'original_name', 'nomor_surat', 'asal', 'no_agenda_sesditjen'];
            $parts = [];
            foreach ($cols as $c) {
                $parts[] = "$c ILIKE ? ESCAPE '!'";
                $p[]     = $like;
            }
            $where[] = '(' . implode(' OR ', $parts) . ')';
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $sql = "SELECT * FROM (
            SELECT 'SURAT_MASUK'::text AS tipe,
                   f.id::text AS file_id,
                   f.original_name::text AS original_name,
                   f.kategori_file::text AS kategori,
                   NULLIF(regexp_replace(f.size_bytes::text, '\D', '', 'g'), '')::bigint AS size_bytes,
                   f.created_at::text AS created_at,
                   NULLIF(regexp_replace(f.version_no::text, '\D', '', 'g'), '')::bigint AS versi,
                   sm.nomor_agenda::text AS nomor_agenda,
                   sm.perihal::text AS perihal,
                   sm.sifat_surat::text AS sifat_surat,
                   sm.nomor_surat::text AS nomor_surat,
                   sm.asal_nama::text AS asal,
                   (SELECT STRING_AGG(DISTINCT d.nomor_agenda_sesditjen::text, ' ') FROM _disposisi d WHERE d.surat_masuk_id = sm.id)::text AS no_agenda_sesditjen
            FROM _surat_masuk_files f
            JOIN _surat_masuk sm ON sm.id = f.surat_masuk_id
            UNION ALL
            SELECT 'SURAT_KELUAR'::text,
                   f.id::text,
                   f.original_name::text,
                   f.kategori_file::text,
                   NULLIF(regexp_replace(f.size_bytes::text, '\D', '', 'g'), '')::bigint,
                   f.created_at::text,
                   NULLIF(regexp_replace(f.version_no::text, '\D', '', 'g'), '')::bigint,
                   sk.nomor_agenda::text,
                   sk.perihal::text,
                   sk.sifat_surat::text,
                   sk.nomor_nota_dinas::text,
                   NULL::text,
                   NULL::text
            FROM _surat_keluar_files f
            JOIN _surat_keluar sk ON sk.id = f.surat_keluar_id
            UNION ALL
            SELECT 'MONITORING'::text,
                   f.id::text,
                   f.original_name::text,
                   'BUKTI_TINDAK_LANJUT'::text,
                   NULLIF(regexp_replace(f.size_bytes::text, '\D', '', 'g'), '')::bigint,
                   f.created_at::text,
                   1::bigint,
                   sm.nomor_agenda::text,
                   CONCAT('Bukti monitoring: ', u.unit_name)::text,
                   sm.sifat_surat::text,
                   sm.nomor_surat::text,
                   sm.asal_nama::text,
                   NULL::text
            FROM _monitoring_update_files f
            JOIN _monitoring_updates mu ON mu.id = NULLIF(regexp_replace(f.monitoring_update_id::text, '\D', '', 'g'), '')::smallint
            JOIN _disposisi_tujuan dt ON dt.id = mu.disposisi_tujuan_id
            JOIN _units u ON u.id = dt.unit_id
            JOIN _disposisi d ON d.id = dt.disposisi_id
            JOIN _surat_masuk sm ON sm.id = d.surat_masuk_id
        ) arsip $whereSql ORDER BY created_at DESC LIMIT " . (int) $limit;

        return $this->_run($sql, $p ?: FALSE)->result_array();
    }

    // =========================================================================
    // SIMPAN METADATA UNGGAHAN (bagian "tulis" dari arsip.php)
    // =========================================================================

    /**
     * @param string     $jenis       SURAT_MASUK | SURAT_KELUAR | MONITORING
     * @param int|string $entity_id   id surat / riwayat monitoring
     * @param string     $kategori    sudah divalidasi dengan kategori_valid()
     * @param array      $f           original_name (maks 255), storage_path (relatif, mis. 'storage/uploads/2026/11/xxx.pdf'),
     *                                mime_type, size_bytes, sha256
     * @param int|string $user_id
     * @return int id berkas baru
     * @throws RuntimeException  (controller menghapus berkas fisik bila ini terjadi)
     */
    public function simpan_dokumen($jenis, $entity_id, $kategori, array $f, $user_id)
    {
        if (!isset($this->_peta[$jenis])) {
            throw new RuntimeException('Jenis dokumen tidak valid.');
        }
        $m = $this->_peta[$jenis];
        $entity_id = (int) $entity_id;

        $this->db->trans_begin();
        try {
            // Pastikan induk ada sekaligus kunci baris (serialisasi nomor versi)
            $ada = $this->_run('SELECT id FROM ' . $m['induk'] . ' WHERE id = ? FOR UPDATE', [$entity_id])->row_array();
            if (!$ada) {
                throw new RuntimeException($m['tak_ada']);
            }

            $data = [
                $m['fk']        => $entity_id,
                'original_name' => function_exists('mb_substr') ? mb_substr($f['original_name'], 0, 255, 'UTF-8') : substr($f['original_name'], 0, 255),
                'storage_path'  => $f['storage_path'],
                'mime_type'     => $f['mime_type'],
                'size_bytes'    => (int) $f['size_bytes'],
                'sha256'        => $f['sha256'],
                'uploaded_by'   => (int) $user_id,
            ];

            if ($m['versi']) {
                $v = $this->_run(
                    'SELECT COALESCE(MAX(version_no), 0) + 1 AS v FROM ' . $m['tabel'] . ' WHERE ' . $m['fk'] . ' = ? AND kategori_file = ?',
                    [$entity_id, $kategori]
                )->row_array();
                $data['kategori_file'] = $kategori;
                $data['version_no']    = (int) $v['v'];
            }

            if ($this->db->insert($m['tabel'], $data) === FALSE) {
                $err = $this->db->error();
                throw new RuntimeException('Insert gagal: ' . (isset($err['message']) ? $err['message'] : 'tidak diketahui'));
            }
            $fileId = (int) $this->db->insert_id();

            $this->_audit('UPLOAD', 'document_' . $jenis, $fileId, [
                'entity_id'  => $entity_id,
                'category'   => $kategori,
                'sha256'     => $f['sha256'],
                'size_bytes' => (int) $f['size_bytes'],
            ], (int) $user_id);

            $this->db->trans_commit();
            return $fileId;
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            throw $e instanceof RuntimeException ? $e : new RuntimeException($e->getMessage(), 0, $e);
        }
    }

    // =========================================================================
    // INTERNAL
    // =========================================================================

    /**
     * >>> Sesuaikan pemanggilan dengan method di Audit_log milikmu. <<<
     * Parameter native: audit_log($pdo, $action, $entity, $id, $new = [], $old = [])
     *
     * @param string          $action
     * @param string          $entity
     * @param int|string      $id
     * @param array           $new
     * @param int|string|null $user_id
     * @return void
     */
    protected function _audit($action, $entity, $id, array $new = [], $user_id = NULL)
    {
        $this->load->model('Audit_log');
        if (!method_exists($this->Audit_log, 'log')) {
            throw new RuntimeException('Audit_log::log() belum tersedia. Sesuaikan wrapper di Arsip_model::_audit().');
        }
        /** @var object $audit */
        $audit = $this->Audit_log;
        $audit->log($action, $entity, $id, $new, [], $user_id);
    }

    /**
     * @param string     $sql
     * @param array|bool $binds
     * @return mixed
     */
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