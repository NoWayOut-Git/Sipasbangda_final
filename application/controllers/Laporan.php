<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Input                                  $input
 * @property CI_Loader                                 $load
 * @property CI_Session                                $session
 * @property Laporan_model                             $Laporan_model
 */
class Laporan extends MY_Controller
{
    private const VALID_TABS = ['ringkasan', 'surat_masuk', 'surat_keluar', 'disposisi', 'kinerja_unit'];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Laporan_model');
    }

    private function _require_login(): bool
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return FALSE;
        }
        return TRUE;
    }

    public function index()
    {
        if (!$this->_require_login()) {
            return;
        }

        $tab = strtolower(trim((string) $this->input->get('tab', TRUE)));
        if (!in_array($tab, self::VALID_TABS, TRUE)) {
            $tab = 'ringkasan';
        }

        $startDate = trim((string) $this->input->get('start_date', TRUE));
        $endDate   = trim((string) $this->input->get('end_date', TRUE));

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $startDate = date('Y-m-01');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $endDate = date('Y-m-d');
        }
        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $startDt = $startDate . ' 00:00:00';
        $endDt   = $endDate . ' 23:59:59';

        $filterStatus = strtoupper(trim((string) $this->input->get('status', TRUE)));
        $filterSifat  = strtoupper(trim((string) $this->input->get('sifat', TRUE)));
        $filterUnitId = (int) $this->input->get('unit_id', TRUE);
        $searchQ      = trim((string) $this->input->get('q', TRUE));
        $export       = strtolower(trim((string) $this->input->get('export', TRUE)));

        $ringkasan     = $this->Laporan_model->get_ringkasan($startDt, $endDt);
        $smRows        = $tab === 'surat_masuk'  || $export === 'csv'
            ? $this->Laporan_model->get_surat_masuk($startDt, $endDt, $filterStatus, $filterSifat, $searchQ, $export === 'csv' ? 2000 : 250)
            : [];
        $skRows        = $tab === 'surat_keluar' || $export === 'csv'
            ? $this->Laporan_model->get_surat_keluar($startDt, $endDt, $filterStatus, $searchQ, $export === 'csv' ? 2000 : 250)
            : [];
        $disposisiRows = $tab === 'disposisi'    || $export === 'csv'
            ? $this->Laporan_model->get_disposisi($startDt, $endDt, $filterUnitId, $filterStatus, $searchQ, $export === 'csv' ? 2000 : 250)
            : [];
        $kinerjaRows   = $tab === 'kinerja_unit' || $export === 'csv'
            ? $this->Laporan_model->get_kinerja_unit($startDt, $endDt)
            : [];

        if ($export === 'csv') {
            $this->_export_csv($tab, $startDate, $endDate, $ringkasan, $smRows, $skRows, $disposisiRows, $kinerjaRows);
            return;
        }

        $units = $this->db->where('is_active', 1)->order_by('unit_name', 'ASC')->get('_units')->result_array();

        $this->render('laporan', [
            'tab'                  => $tab,
            'startDate'            => $startDate,
            'endDate'              => $endDate,
            'filterStatus'         => $filterStatus,
            'filterSifat'          => $filterSifat,
            'filterUnitId'         => $filterUnitId,
            'searchQ'              => $searchQ,
            'units'                => $units,
            'klasifikasiList'      => $this->Laporan_model->get_klasifikasi_options(),
            'kpi'                  => $ringkasan['kpi'],
            'smStatusGroup'        => $ringkasan['sm_status_group'],
            'smSifatGroup'         => $ringkasan['sm_sifat_group'],
            'disposisiStatusGroup' => $ringkasan['disposisi_status_group'],
            'topUnits'             => $ringkasan['top_units'],
            'smRows'               => $smRows,
            'skRows'               => $skRows,
            'disposisiRows'        => $disposisiRows,
            'kinerjaRows'          => $kinerjaRows,
            'userName'             => (string) ($this->session->userdata('name') ?: $this->session->userdata('username') ?: 'Petugas ULA'),
        ]);
    }

    private function _export_csv(
        string $tab,
        string $startDate,
        string $endDate,
        array $ringkasan,
        array $smRows,
        array $skRows,
        array $disposisiRows,
        array $kinerjaRows
    ): void {
        $filename = "laporan_{$tab}_{$startDate}_to_{$endDate}.csv";
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");

        if ($tab === 'surat_masuk') {
            fputcsv($out, ['No', 'Nomor Agenda', 'Nomor Surat', 'Tanggal Surat', 'Tanggal Terima', 'Asal Pengirim', 'Perihal', 'Sifat', 'Status']);
            foreach ($smRows as $i => $r) {
                fputcsv($out, [
                    $i + 1,
                    $r['nomor_agenda'] ?? '',
                    $r['nomor_surat'] ?? '',
                    $r['tanggal_surat'] ?? '',
                    $r['tanggal_terima'] ?? '',
                    $r['asal_nama'] ?? '',
                    $r['perihal'] ?? '',
                    $r['sifat_surat'] ?? '',
                    $r['status'] ?? '',
                ]);
            }
        } elseif ($tab === 'surat_keluar') {
            fputcsv($out, ['No', 'Nomor Agenda', 'Nomor Surat Resmi', 'Tanggal Surat', 'Tujuan', 'Perihal', 'Status']);
            foreach ($skRows as $i => $r) {
                fputcsv($out, [
                    $i + 1,
                    $r['nomor_agenda'] ?? '',
                    $r['nomor_surat'] ?? '',
                    $r['tanggal_surat'] ?? '',
                    $r['tujuan_nama'] ?? '',
                    $r['perihal'] ?? '',
                    $r['status'] ?? '',
                ]);
            }
        } elseif ($tab === 'disposisi') {
            fputcsv($out, ['No', 'Nomor Agenda', 'Perihal', 'Tanggal Disposisi', 'Pemberi Arahan', 'Instruksi', 'Unit Tujuan', 'Batas Waktu', 'Status Target']);
            foreach ($disposisiRows as $i => $r) {
                fputcsv($out, [
                    $i + 1,
                    $r['nomor_agenda'] ?? '',
                    $r['perihal'] ?? '',
                    $r['tanggal_disposisi'] ?? '',
                    $r['nama_pemberi_arahan'] ?? '',
                    $r['instruksi'] ?? '',
                    $r['unit_tujuan'] ?? '',
                    $r['batas_waktu'] ?? '',
                    $r['status_target'] ?? '',
                ]);
            }
        } elseif ($tab === 'kinerja_unit') {
            fputcsv($out, ['No', 'Kode Unit', 'Nama Unit', 'Level Unit', 'Total Disposisi', 'Selesai', 'Dalam Proses', 'Terlambat']);
            foreach ($kinerjaRows as $i => $k) {
                fputcsv($out, [
                    $i + 1,
                    $k['unit_code'] ?? '',
                    $k['unit_name'] ?? '',
                    $k['level_unit'] ?? '',
                    $k['total_disposisi'] ?? 0,
                    $k['total_selesai'] ?? 0,
                    $k['total_proses'] ?? 0,
                    $k['total_terlambat'] ?? 0,
                ]);
            }
        } else {
            $kpi = $ringkasan['kpi'] ?? [];
            fputcsv($out, ['Indikator KPI', 'Nilai']);
            fputcsv($out, ['Total Surat Eksternal', $kpi['total_sm'] ?? 0]);
            fputcsv($out, ['Total Surat Internal', $kpi['total_sk'] ?? 0]);
            fputcsv($out, ['Total Lembar Disposisi', $kpi['total_disposisi'] ?? 0]);
            fputcsv($out, ['Total Target Unit', $kpi['total_target'] ?? 0]);
            fputcsv($out, ['Target Selesai', $kpi['target_selesai'] ?? 0]);
            fputcsv($out, ['Target Terlambat', $kpi['target_terlambat'] ?? 0]);
            fputcsv($out, ['Tingkat Penyelesaian (%)', ($kpi['rate_penyelesaian'] ?? 0) . '%']);
        }

        fclose($out);
        exit;
    }
}