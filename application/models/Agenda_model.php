<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Penomoran agenda. Asal: includes/bootstrap.php bagian 6 dan 7.
 * Semua fungsi di sini harus dipanggil DI DALAM transaksi (lihat contoh di controller).
 *
 * @property CI_DB_query_builder $db
 */
class Agenda_model extends CI_Model {

    // surat masuk dan keluar

    public function generate_sm() {
        $year = (int)date('Y');
        $next = $this->next_number('nomor_agenda_sequences', 'jenis_agenda', 'SM', $year);
        return [sprintf('%04d/L/%d', $next, $year), $year, $next];
    }

    // bootstrap.php:192 generate_agenda_sk() -> [ '0001/SUPD1/2026', 2026, 1 ]
    /**
     * @param string|null $unit_code
     * @return array
     */
    public function generate_sk($unit_code = 'BANGDA') {
        $year    = (int)date('Y');
        $singkat = $this->unit_singkatan($unit_code);
        $code    = strtoupper(preg_replace('/[^A-Za-z0-9_]/', '', $singkat)) ?: 'BANGDA';
        $next    = $this->next_number('surat_keluar_sequences', 'unit_code', $code, $year);
        return [sprintf('%04d/%s/%d', $next, $code, $year), $year, $next];
    }

    // bootstrap.php:208 generate_agenda()
    /**
     * @param string $kind
     * @param string|null $unit_code
     * @return array
     */
    public function generate($kind, $unit_code = '') {
        if (strtoupper((string)$kind) === 'SK') {
            return $this->generate_sk($unit_code ?: 'BANGDA');
        }
        return $this->generate_sm();
    }

    // sesditjen
    // bootstrap.php:221 next_pimpinan_sequence()
    /**
     * @param string $code
     * @param int|string $year
     * @return int
     */
    public function next_pimpinan_sequence($code, $year) {
        return $this->next_number('pimpinan_agenda_sequences', 'unit_code', $code, (int)$year);
    }

    // bootstrap.php:239 generate_agenda_sesditjen() -> '0001/SET/L/2026'
    public function generate_sesditjen() {
        $year = (int)date('Y');
        $next = $this->next_pimpinan_sequence('SES', $year);
        return sprintf('%04d/SET/L/%d', $next, $year);
    }

    // bootstrap.php:249 ensure_agenda_sesditjen()
    // Kembalikan nomor Sesditjen milik surat masuk; dibuat hanya kalau belum ada.
    // Melempar RuntimeException kalau suratnya tidak ditemukan.
    /**
     * @param int|string $surat_masuk_id
     * @return string
     */
    public function ensure_agenda_sesditjen($surat_masuk_id) {
        $row = $this->db->query(
            'SELECT nomor_agenda_sesditjen FROM surat_masuk WHERE id = ? FOR UPDATE',
            [(int)$surat_masuk_id]
        )->row_array();

        if (!$row) {
            throw new RuntimeException('Surat eksternal tidak ditemukan.');
        }
        $existing = $row['nomor_agenda_sesditjen'] ?? NULL;
        if ($existing !== NULL && trim((string)$existing) !== '') {
            return (string)$existing;
        }

        $no = $this->generate_sesditjen();
        $this->db->where('id', (int)$surat_masuk_id)
                 ->update('surat_masuk', ['nomor_agenda_sesditjen' => $no]);
        return $no;
    }

    // bootstrap.php:278 ensure_nomor_disposisi_sk()
    // Nomor disposisi surat internal. Return NULL kalau status bukan DISPOSISI.
    // Melempar RuntimeException kalau suratnya tidak ditemukan.
    /**
     * @param int|string $surat_keluar_id
     * @return string|null
     */
    public function ensure_nomor_disposisi_sk($surat_keluar_id) {
        $row = $this->db->query(
            'SELECT status, nomor_disposisi, unit_pengolah_id FROM surat_keluar WHERE id = ? FOR UPDATE',
            [(int)$surat_keluar_id]
        )->row_array();

        if (!$row) {
            throw new RuntimeException('Surat internal tidak ditemukan.');
        }
        if ($row['status'] !== 'DISPOSISI') {
            return NULL;
        }
        if ($row['nomor_disposisi'] !== NULL && trim((string)$row['nomor_disposisi']) !== '') {
            return (string)$row['nomor_disposisi'];
        }

        $unit = $this->db->select('unit_code')
                         ->get_where('units', ['id' => (int)$row['unit_pengolah_id']])
                         ->row_array();
        $singkat = $this->unit_singkatan($unit['unit_code'] ?? '');

        $year = (int)date('Y');
        $next = $this->next_pimpinan_sequence(substr('DSK_' . $singkat, 0, 20), $year);
        $no   = sprintf('%04d/SET/%s/%d', $next, $singkat, $year);

        $this->db->where('id', (int)$surat_keluar_id)
                 ->update('surat_keluar', ['nomor_disposisi' => $no]);
        return $no;
    }

    // bootstrap.php:271 unit_singkatan(): BANGDA_SUPD 1 / DIT_SUPD1 -> SUPD1
    /**
     * @param string|null $unit_code
     * @return string
     */
    public function unit_singkatan($unit_code) {
        $s = strtoupper(preg_replace('/^(BANGDA_|DIT_)/i', '', (string)$unit_code));
        $s = preg_replace('/\s+/', '', (string)$s);
        return $s !== '' ? $s : 'UNIT';
    }

    // ---------- Inti penomoran (dipakai semua fungsi di atas) ----------

    // $table dan $key_col hanya diisi dari kode di atas, bukan dari input pengguna.
    /**
     * @param string $table
     * @param string $key_col
     * @param string $key
     * @param int|string $year
     * @return int
     */
    private function next_number($table, $key_col, $key, $year) {
        $row = $this->db->query(
            "INSERT INTO {$table} ({$key_col}, tahun, last_number)
             VALUES (?, ?, 1)
             ON CONFLICT ({$key_col}, tahun)
             DO UPDATE SET last_number = {$table}.last_number + 1
             RETURNING last_number",
            [$key, (int)$year]
        )->row_array();

        return (int)$row['last_number'];
    }
}