<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 *
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 */
class Dashboard_model extends CI_Model {

    // ---------- Periode  ----------

    /**
     * @param array $in period, year, month, start_date, end_date (dari $_GET)
     * @return array period, year, month, start_date, end_date, start_dt, end_dt, label
     */
    public function resolve_period(array $in) {
        $currentYear  = (int)date('Y');
        $currentMonth = (int)date('n');

        $period = $in['period'] ?? 'bulan_ini';
        $year   = (int)($in['year'] ?? $currentYear);
        $month  = (int)($in['month'] ?? $currentMonth);

        switch ($period) {
            case 'hari_ini':
                $start = date('Y-m-d');
                $end   = date('Y-m-d');
                $label = 'Hari ini (' . date('d M Y') . ')';
                break;
            case 'tahun_ini':
                $start = sprintf('%04d-01-01', $year);
                $end   = sprintf('%04d-12-31', $year);
                $label = 'Tahun ' . $year;
                break;
            case 'triwulan_ini':
                $q = (int)ceil($currentMonth / 3);
                $qStartMonth = ($q - 1) * 3 + 1;
                $qEndMonth   = $q * 3;
                $start = sprintf('%04d-%02d-01', $year, $qStartMonth);
                $end   = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $year, $qEndMonth)));
                $label = 'Triwulan ' . $q . ' ' . $year;
                break;
            case 'semua':
                $start = '2000-01-01';
                $end   = '2099-12-31';
                $label = 'Seluruh Waktu (Kumulatif)';
                break;
            case 'custom':
                $start = $in['start_date'] ?? date('Y-m-01');
                $end   = $in['end_date'] ?? date('Y-m-d');
                $label = date('d/m/Y', strtotime($start)) . ' s/d ' . date('d/m/Y', strtotime($end));
                break;
            case 'bulan_ini':
            default:
                $period = 'bulan_ini';
                $start  = sprintf('%04d-%02d-01', $year, $month);
                $end    = date('Y-m-t', strtotime($start));
                $bulan  = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                $label  = ($bulan[$month] ?? 'Bulan') . ' ' . $year;
                break;
        }

        return [
            'period'     => $period,
            'year'       => $year,
            'month'      => $month,
            'start_date' => $start,
            'end_date'   => $end,
            'start_dt'   => $start . ' 00:00:00',
            'end_dt'     => $end . ' 23:59:59',
            'label'      => $label,
        ];
    }

    // ---------- 1. Kartu statistik (index.php:72-168) ----------

    /**
     * @param string $start_dt
     * @param string $end_dt
     * @param int    $unit_id
     * @return array total_sm, total_sk, total_disposisi, belum_selesai, selesai,
     *               total_penugasan, rate_penyelesaian, terlambat, due_soon
     */
    public function get_summary($start_dt, $end_dt, $unit_id = 0) {
        $unit_id = (int)$unit_id;
        $range   = [$start_dt, $end_dt];

        $total_sm = $this->scalar(
            'SELECT COUNT(DISTINCT id) FROM surat_masuk WHERE tanggal_terima >= ? AND tanggal_terima <= ?', $range);

        $total_sk = $this->scalar(
            'SELECT COUNT(DISTINCT id) FROM surat_keluar WHERE created_at >= ? AND created_at <= ?', $range);

        $total_disposisi = $this->scalar(
            'SELECT COUNT(DISTINCT d.id) FROM disposisi d WHERE d.tanggal_disposisi >= ? AND d.tanggal_disposisi <= ?', $range);

        // Penugasan unit belum selesai
        $sql = "SELECT COUNT(DISTINCT dt.id) FROM disposisi_tujuan dt
                JOIN disposisi d ON d.id = dt.disposisi_id
                WHERE d.tanggal_disposisi >= ? AND d.tanggal_disposisi <= ?
                  AND dt.status NOT IN ('SELESAI', 'DITUTUP', 'DIBATALKAN')";
        $p = $range;
        if ($unit_id > 0) { $sql .= ' AND dt.unit_id = ?'; $p[] = $unit_id; }
        $belum = $this->scalar($sql, $p);

        // Penugasan unit selesai
        $sql = "SELECT COUNT(DISTINCT dt.id) FROM disposisi_tujuan dt
                JOIN disposisi d ON d.id = dt.disposisi_id
                WHERE d.tanggal_disposisi >= ? AND d.tanggal_disposisi <= ?
                  AND dt.status IN ('SELESAI', 'DITUTUP')";
        $p = $range;
        if ($unit_id > 0) { $sql .= ' AND dt.unit_id = ?'; $p[] = $unit_id; }
        $selesai = $this->scalar($sql, $p);

        $total_penugasan = $belum + $selesai;
        $rate = ($total_penugasan > 0) ? round(($selesai / $total_penugasan) * 100, 1) : 0.0;

        // Terlambat
        $sql = "SELECT COUNT(DISTINCT dt.id) FROM disposisi_tujuan dt
                JOIN disposisi d ON d.id = dt.disposisi_id
                WHERE dt.batas_waktu IS NOT NULL
                  AND dt.batas_waktu < CURRENT_DATE
                  AND dt.status NOT IN ('SELESAI', 'DITUTUP', 'DIBATALKAN')
                  AND d.status = 'AKTIF'";
        $p = [];
        if ($unit_id > 0) { $sql .= ' AND dt.unit_id = ?'; $p[] = $unit_id; }
        $terlambat = $this->scalar($sql, $p);

        // Mendekati tenggat (H-3 sampai hari-H)
        $sql = "SELECT COUNT(DISTINCT dt.id) FROM disposisi_tujuan dt
                JOIN disposisi d ON d.id = dt.disposisi_id
                WHERE dt.batas_waktu IS NOT NULL
                  AND dt.batas_waktu >= CURRENT_DATE
                  AND dt.batas_waktu <= CURRENT_DATE + 3
                  AND dt.status NOT IN ('SELESAI', 'DITUTUP', 'DIBATALKAN')
                  AND d.status = 'AKTIF'";
        $p = [];
        if ($unit_id > 0) { $sql .= ' AND dt.unit_id = ?'; $p[] = $unit_id; }
        $due_soon = $this->scalar($sql, $p);

        return [
            'total_sm'          => $total_sm,
            'total_sk'          => $total_sk,
            'total_disposisi'   => $total_disposisi,
            'belum_selesai'     => $belum,
            'selesai'           => $selesai,
            'total_penugasan'   => $total_penugasan,
            'rate_penyelesaian' => $rate,
            'terlambat'         => $terlambat,
            'due_soon'          => $due_soon,
        ];
    }

    // ---------- 2. Grafik bulanan  ----------

    /**
     * @param int $year
     * @return array ['stats' => [1..12 => ['label','masuk','keluar','selesai']], 'max' => nilai tertinggi (minimal 1)]
     */
    public function get_monthly_stats($year) {
        $year  = (int)$year;
        $label = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

        $stats = [];
        for ($m = 1; $m <= 12; $m++) {
            $stats[$m] = ['label' => $label[$m], 'masuk' => 0, 'keluar' => 0, 'selesai' => 0];
        }

        $rows = $this->db->query(
            'SELECT EXTRACT(MONTH FROM tanggal_terima)::int AS bln, COUNT(DISTINCT id) AS total
             FROM surat_masuk WHERE EXTRACT(YEAR FROM tanggal_terima) = ? GROUP BY bln', [$year]
        )->result_array();
        foreach ($rows as $r) {
            if (isset($stats[(int)$r['bln']])) $stats[(int)$r['bln']]['masuk'] = (int)$r['total'];
        }

        $rows = $this->db->query(
            'SELECT EXTRACT(MONTH FROM created_at)::int AS bln, COUNT(DISTINCT id) AS total
             FROM surat_keluar WHERE EXTRACT(YEAR FROM created_at) = ? GROUP BY bln', [$year]
        )->result_array();
        foreach ($rows as $r) {
            if (isset($stats[(int)$r['bln']])) $stats[(int)$r['bln']]['keluar'] = (int)$r['total'];
        }

        $rows = $this->db->query(
            "SELECT EXTRACT(MONTH FROM d.tanggal_disposisi)::int AS bln, COUNT(DISTINCT dt.id) AS total
             FROM disposisi_tujuan dt JOIN disposisi d ON d.id = dt.disposisi_id
             WHERE EXTRACT(YEAR FROM d.tanggal_disposisi) = ? AND dt.status IN ('SELESAI', 'DITUTUP')
             GROUP BY bln", [$year]
        )->result_array();
        foreach ($rows as $r) {
            if (isset($stats[(int)$r['bln']])) $stats[(int)$r['bln']]['selesai'] = (int)$r['total'];
        }

        $max = 1;
        foreach ($stats as $ms) {
            $max = max($max, $ms['masuk'], $ms['keluar'], $ms['selesai']);
        }
        return ['stats' => $stats, 'max' => $max];
    }

    // ---------- 3 & 4. Daftar terlambat / mendekati tenggat  ----------

    /**
     * @param int $unit_id
     * @param int $limit
     * @return array
     */
    public function get_overdue_list($unit_id = 0, $limit = 10) {
        $sql = "SELECT dt.id AS target_id, dt.batas_waktu, dt.status AS status_target, dt.catatan,
                       (CURRENT_DATE - dt.batas_waktu) AS hari_terlambat,
                       u.unit_name, sm.nomor_agenda, sm.perihal, sm.nomor_surat, d.nama_pemberi_arahan
                FROM disposisi_tujuan dt
                JOIN disposisi d ON d.id = dt.disposisi_id
                JOIN surat_masuk sm ON sm.id = d.surat_masuk_id
                JOIN units u ON u.id = dt.unit_id
                WHERE dt.batas_waktu IS NOT NULL
                  AND dt.batas_waktu < CURRENT_DATE
                  AND dt.status NOT IN ('SELESAI', 'DITUTUP', 'DIBATALKAN')
                  AND d.status = 'AKTIF'";
        $p = [];
        if ((int)$unit_id > 0) { $sql .= ' AND dt.unit_id = ?'; $p[] = (int)$unit_id; }
        $sql .= ' ORDER BY dt.batas_waktu ASC LIMIT ' . (int)$limit;
        return $this->db->query($sql, $p)->result_array();
    }

    /**
     * @param int $unit_id
     * @param int $limit
     * @return array
     */
    public function get_due_soon_list($unit_id = 0, $limit = 10) {
        $sql = "SELECT dt.id AS target_id, dt.batas_waktu, dt.status AS status_target, dt.catatan,
                       (dt.batas_waktu - CURRENT_DATE) AS sisa_hari,
                       u.unit_name, sm.nomor_agenda, sm.perihal, sm.nomor_surat, d.nama_pemberi_arahan
                FROM disposisi_tujuan dt
                JOIN disposisi d ON d.id = dt.disposisi_id
                JOIN surat_masuk sm ON sm.id = d.surat_masuk_id
                JOIN units u ON u.id = dt.unit_id
                WHERE dt.batas_waktu IS NOT NULL
                  AND dt.batas_waktu >= CURRENT_DATE
                  AND dt.batas_waktu <= CURRENT_DATE + 3
                  AND dt.status NOT IN ('SELESAI', 'DITUTUP', 'DIBATALKAN')
                  AND d.status = 'AKTIF'";
        $p = [];
        if ((int)$unit_id > 0) { $sql .= ' AND dt.unit_id = ?'; $p[] = (int)$unit_id; }
        $sql .= ' ORDER BY dt.batas_waktu ASC LIMIT ' . (int)$limit;
        return $this->db->query($sql, $p)->result_array();
    }

    // ---------- 5. Kinerja per unit Eselon I/II ----------

    /**
     * @param string $start_dt
     * @param string $end_dt
     * @param int    $unit_id
     * @return array
     */
    public function get_unit_performance($start_dt, $end_dt, $unit_id = 0) {
        $sql = "SELECT u.id, u.unit_code, u.unit_name, u.level_unit,
                       COUNT(DISTINCT dt.id) AS total_disposisi,
                       COUNT(DISTINCT CASE WHEN dt.status IN ('SELESAI', 'DITUTUP') THEN dt.id END) AS selesai,
                       COUNT(DISTINCT CASE WHEN dt.status IN ('DIDISTRIBUSIKAN', 'DITERIMA', 'DALAM_PROSES', 'MENUNGGU_VERIFIKASI') THEN dt.id END) AS dalam_proses,
                       COUNT(DISTINCT CASE WHEN dt.batas_waktu IS NOT NULL AND dt.batas_waktu < CURRENT_DATE AND dt.status NOT IN ('SELESAI', 'DITUTUP', 'DIBATALKAN') THEN dt.id END) AS terlambat
                FROM units u
                LEFT JOIN disposisi_tujuan dt ON dt.unit_id = u.id
                LEFT JOIN disposisi d ON d.id = dt.disposisi_id AND d.tanggal_disposisi >= ? AND d.tanggal_disposisi <= ?
                WHERE u.level_unit IN ('ESELON_I', 'ESELON_II') AND u.is_active = 1";
        $p = [$start_dt, $end_dt];
        if ((int)$unit_id > 0) { $sql .= ' AND u.id = ?'; $p[] = (int)$unit_id; }
        $sql .= ' GROUP BY u.id ORDER BY total_disposisi DESC, u.unit_name ASC';
        return $this->db->query($sql, $p)->result_array();
    }

    // ---------- Surat terbaru (index.php:321) ----------

    /**
     * @param int $limit
     * @return array
     */
    public function get_latest_surat_masuk($limit = 6) {
        return $this->db->select('nomor_agenda, perihal, asal_nama, tanggal_terima, status')
            ->order_by('tanggal_terima', 'DESC')
            ->limit((int)$limit)
            ->get('surat_masuk')->result_array();
    }

    // ---------- Pembantu ----------

    /**
     * @param string $sql
     * @param array  $binds
     * @return int
     */
    private function scalar($sql, array $binds = []) {
        $row = $this->db->query($sql, $binds)->row_array();
        return (int)array_shift($row);
    }
}

?>
