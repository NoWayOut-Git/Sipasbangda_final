<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Loader $load
 * @property CI_Session $session
 * @property Dashboard_model $Dashboard_model
 */
class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Dashboard_model');
    }

    public function index()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return;
        }

        $periodIn = [
            'period'     => (string) $this->input->get('period', TRUE),
            'year'       => (int) $this->input->get('year', TRUE),
            'month'      => (int) $this->input->get('month', TRUE),
            'start_date' => (string) $this->input->get('start_date', TRUE),
            'end_date'   => (string) $this->input->get('end_date', TRUE),
        ];
        $unitId = (int) $this->input->get('unit_id', TRUE);

        $period  = $this->Dashboard_model->resolve_period($periodIn);
        $summary = $this->Dashboard_model->get_summary($period['start_dt'], $period['end_dt'], $unitId);
        $chart   = $this->Dashboard_model->get_monthly_stats($period['year']);

        $masterUnits = $this->db
            ->select('id, unit_name')
            ->from('units')
            ->where('is_active', 1)
            ->order_by('unit_name', 'ASC')
            ->get()
            ->result_array();

        $data = [
            'filterPeriod'      => $period['period'],
            'filterYear'        => $period['year'],
            'filterMonth'       => $period['month'],
            'filterUnitId'      => $unitId,
            'currentYear'       => (int) date('Y'),
            'startDate'         => $period['start_date'],
            'endDate'           => $period['end_date'],
            'labelPeriode'      => $period['label'],
            'masterUnits'       => $masterUnits,
            'totalSM'           => $summary['total_sm'],
            'totalSK'           => $summary['total_sk'],
            'totalBelumSelesai' => $summary['belum_selesai'],
            'totalSelesai'      => $summary['selesai'],
            'ratePenyelesaian'  => $summary['rate_penyelesaian'],
            'totalTerlambat'    => $summary['terlambat'],
            'totalDueSoon'      => $summary['due_soon'],
            'chartYear'         => $period['year'],
            'monthlyStats'      => $chart['stats'],
            'maxChartVal'       => $chart['max'],
            'overdueList'       => $this->Dashboard_model->get_overdue_list($unitId, 10),
            'dueSoonList'       => $this->Dashboard_model->get_due_soon_list($unitId, 10),
            'unitPerformance'   => $this->Dashboard_model->get_unit_performance($period['start_dt'], $period['end_dt'], $unitId),
            'latestSM'          => $this->Dashboard_model->get_latest_surat_masuk(6),
        ];

        $this->render('index', $data);
    }
}