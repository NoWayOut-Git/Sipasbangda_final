<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 */
class File_model extends CI_Model {

    // Cari berkas untuk surat masuk / keluar, belum dihapus
    const JENIS = ['SURAT_MASUK', 'SURAT_KELUAR', 'MONITORING'];

    // Peran yang boleh mengunduh dokumen RAHASIA / SANGAT_RAHASIA (sesuai kode native)
    const PERAN_DOKUMEN_TERBATAS = ['SUPER_ADMIN', 'ADMIN_PERSURATAN'];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * @param string $type
     * @return bool
     */
    public function jenis_valid($type)
    {
        return in_array($type, self::JENIS, TRUE);
    }

    /**
     * Pemeriksaan sebelum query: operator unit hanya boleh mengakses dokumen surat internal.
     * @param string $type
     * @param array $ctx ['is_operator_unit' => bool, 'unit_id' => int, 'roles' => string[]]
     * @return array ['ok' => bool, 'code' => int, 'message' => string]
     */
    public function cek_akses_jenis($type, array $ctx)
    {
        if (!empty($ctx['is_operator_unit']) && $type !== 'SURAT_KELUAR') {
            return $this->_tolak(403, 'Akses dokumen dibatasi hanya untuk surat internal unit Anda.');
        }
        return $this->_ok();
    }

    /**
     * Metadata berkas + sifat surat induk. NULL bila tidak ada.
     * Untuk SURAT_KELUAR ikut membawa unit_pengolah_id (dipakai cek_hak_unduh).
     *
     * @param string $type
     * @param int|string $id
     * @return array|null
     */
    public function get_berkas($type, $id)
    {
        $queries = [
            'SURAT_MASUK' => "SELECT f.original_name, f.storage_path, f.mime_type, f.size_bytes, sm.sifat_surat
                              FROM surat_masuk_files f
                              JOIN surat_masuk sm ON sm.id = f.surat_masuk_id
                              WHERE f.id = ?",
            'SURAT_KELUAR' => "SELECT f.original_name, f.storage_path, f.mime_type, f.size_bytes, sk.sifat_surat, sk.unit_pengolah_id
                               FROM surat_keluar_files f
                               JOIN surat_keluar sk ON sk.id = f.surat_keluar_id
                               WHERE f.id = ?",
            'MONITORING' => "SELECT f.original_name, f.storage_path, f.mime_type, f.size_bytes, sm.sifat_surat
                             FROM monitoring_update_files f
                             JOIN monitoring_updates mu ON mu.id = f.monitoring_update_id
                             JOIN disposisi_tujuan dt ON dt.id = mu.disposisi_tujuan_id
                             JOIN disposisi d ON d.id = dt.disposisi_id
                             JOIN surat_masuk sm ON sm.id = d.surat_masuk_id
                             WHERE f.id = ?",
        ];
        if (!isset($queries[$type])) {
            return NULL;
        }

        $q = $this->db->query($queries[$type], [(int) $id]);
        if ($q === FALSE) {
            $err = $this->db->error();
            throw new RuntimeException('Query gagal: ' . (isset($err['message']) ? $err['message'] : 'tidak diketahui'));
        }
        $row = $q->row_array();
        return $row ?: NULL;
    }

    /**
     * Pemeriksaan setelah berkas ditemukan: milik unit lain & klasifikasi terbatas.
     * @param string $type
     * @param array $row
     * @param array $ctx
     * @return array ['ok' => bool, 'code' => int, 'message' => string]
     */
    public function cek_hak_unduh($type, array $row, array $ctx)
    {
        // Operator unit hanya boleh mengunduh dokumen surat internal milik unitnya
        if (!empty($ctx['is_operator_unit'])
            && (int) (isset($row['unit_pengolah_id']) ? $row['unit_pengolah_id'] : 0) !== (int) (isset($ctx['unit_id']) ? $ctx['unit_id'] : 0)) {
            return $this->_tolak(403, 'Anda tidak berwenang mengunduh dokumen milik unit lain.');
        }

        // Dokumen RAHASIA / SANGAT_RAHASIA hanya untuk petugas berwenang
        if (in_array($row['sifat_surat'], ['RAHASIA', 'SANGAT_RAHASIA'], TRUE)) {
            $roles = isset($ctx['roles']) ? (array) $ctx['roles'] : [];
            if (!array_intersect(self::PERAN_DOKUMEN_TERBATAS, $roles)) {
                return $this->_tolak(403, 'Dokumen dengan klasifikasi terbatas hanya dapat diakses oleh petugas berwenang.');
            }
        }

        return $this->_ok();
    }

    /**
     * Pastikan storage_path ada di bawah folder unggahan (cegah path traversal) dan berkasnya ada.
     *
     * @param string $storage_path nilai kolom storage_path, mis. 'storage/uploads/2026/11/xxx.pdf'
     * @param string $uploads_base folder fisik 'storage/uploads' (BUKAN path relatif)
     * @return string|NULL path absolut, atau NULL bila tidak valid / tidak ada
     */
    public function resolve_path($storage_path, $uploads_base)
    {
        $relative = (string) $storage_path;
        // Folder yang boleh dibaca: 'uploads' dan folder upload lama. Folder lain (mis. backups) tetap ditolak.
        if (!preg_match('#^storage/(uploads|surat_masuk|surat_keluar|disposisi)/(.+)$#', $relative, $m)
            || strpos($relative, '..') !== FALSE || strpos($relative, '\\') !== FALSE) {
            return NULL;
        }

        $base = realpath(dirname($uploads_base) . DIRECTORY_SEPARATOR . $m[1]);
        $path = $base ? realpath($base . DIRECTORY_SEPARATOR . $m[2]) : FALSE;

        if (!$base || !$path || strpos($path, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($path)) {
            return NULL;
        }
        return $path;
    }

    /**
     * Nama berkas untuk header Content-Disposition.
     * @param string $original_name
     * @return string|null
     */
    public function nama_unduhan($original_name)
    {
        return preg_replace('/[^A-Za-z0-9._-]/', '_', basename((string) $original_name));
    }

    /**
     * Payload audit 'DOWNLOAD_FILE' seperti native (entity_type: 'file_' . $type).
     * @param array $row
     * @return array
     */
    public function payload_audit(array $row)
    {
        return ['filename' => $row['original_name'], 'sifat' => $row['sifat_surat']];
    }

    /**
     * @return array
     */
    protected function _ok()
    {
        return ['ok' => TRUE, 'code' => 200, 'message' => ''];
    }

    /**
     * @param int $code
     * @param string $message
     * @return array
     */
    protected function _tolak($code, $message)
    {
        return ['ok' => FALSE, 'code' => $code, 'message' => $message];
    }
}