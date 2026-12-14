<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input     $input
 * @property CI_Loader    $load
 * @property CI_Session   $session
 * @property Audit_log    $Audit_log
 */
class Audit extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Audit_log');
    }

    private function _require_login(): bool
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return FALSE;
        }
        return TRUE;
    }

    private function _filters(): array
    {
        $startDate = trim((string) $this->input->get('start_date', TRUE));
        $endDate   = trim((string) $this->input->get('end_date', TRUE));

        if ($startDate === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $startDate = date('Y-m-01');
        }
        if ($endDate === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $endDate = date('Y-m-d');
        }

        return [
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'user_id'     => (int) $this->input->get('user_id', TRUE),
            'action_type' => trim((string) $this->input->get('action_type', TRUE)),
            'entity_type' => trim((string) $this->input->get('entity_type', TRUE)),
            'q'           => trim((string) $this->input->get('q', TRUE)),
        ];
    }

    public function index()
    {
        if (!$this->_require_login()) {
            return;
        }

        $filters = $this->_filters();
        $user = $this->session->userdata('user');
        $currentUser = is_array($user) ? $user : [
            'name'     => (string) ($this->session->userdata('name') ?? 'Petugas ULA'),
            'username' => (string) ($this->session->userdata('username') ?? ''),
        ];

        $this->render('audit', [
            'startDate'    => $filters['start_date'],
            'endDate'      => $filters['end_date'],
            'filterUserId' => $filters['user_id'],
            'filterAction' => $filters['action_type'],
            'filterEntity' => $filters['entity_type'],
            'searchQ'      => $filters['q'],
            'allUsers'     => $this->Audit_log->get_users(),
            'rows'         => $this->Audit_log->get_logs($filters, 300),
            'kpiAudit'     => $this->Audit_log->get_kpi($filters),
            'currentUser'  => $currentUser,
        ]);
    }

    public function export()
    {
        if (!$this->_require_login()) {
            return;
        }

        $filters = $this->_filters();
        $rows = $this->Audit_log->get_logs($filters, 2000);
        $this->Audit_log->log('EXPORT_REPORT', 'audit', NULL, ['filters' => $filters, 'count' => count($rows)]);

        $filename = 'audit_trail_' . $filters['start_date'] . '_to_' . $filters['end_date'] . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($out, ['ID', 'Waktu (WIB)', 'Nama Pengguna', 'Username', 'Aksi', 'Modul / Objek', 'ID Objek', 'Alamat IP', 'User Agent', 'Old Values', 'New Values']);

        foreach ($rows as $r) {
            fputcsv($out, [
                $r['id'] ?? '',
                $r['created_at'] ?? '',
                $r['name'] ?? 'Sistem / Anonim',
                $r['username'] ?? '',
                $r['action'] ?? '',
                $r['entity_type'] ?? '',
                $r['entity_id'] ?? '',
                $r['ip_address'] ?? '',
                $r['user_agent'] ?? '',
                $r['old_values'] ?? '',
                $r['new_values'] ?? '',
            ]);
        }

        fclose($out);
        exit;
    }
}