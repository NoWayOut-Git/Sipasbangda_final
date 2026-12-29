<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Input                                  $input
 * @property CI_Loader                                 $load
 * @property CI_Output                                 $output
 * @property Notifikasi_model                          $Notifikasi_model
 */
class Notif extends CI_Controller
{
    private const API_TOKEN = 'GANTI_TOKEN_RAHASIA';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function _table_exists(string $table): bool
    {
        $row = $this->db->query(
            'SELECT to_regclass(?) AS reg',
            ['public.' . $table]
        )->row_array();

        return !empty($row['reg']);
    }

    private function _json(int $statusCode, array $payload): void
    {
        $this->output
            ->set_status_header($statusCode)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload));
    }

    public function cek()
    {
        if (strtoupper($this->input->method()) !== 'GET') {
            $this->_json(405, ['error' => 'Method not allowed']);
            return;
        }

        $token = (string) $this->input->get_request_header('X-Token', TRUE);
        if ($token === '' || !hash_equals(self::API_TOKEN, $token)) {
            show_404();
            return;
        }

        $terlambat = 0;
        $pending   = 0;

        if ($this->_table_exists('disposisi_tujuan')) {
            $row = $this->db->query("
                SELECT
                    COUNT(*) FILTER (
                        WHERE batas_waktu IS NOT NULL
                          AND batas_waktu < CURRENT_DATE
                          AND UPPER(COALESCE(status, '')) NOT IN ('SELESAI', 'DITUTUP', 'DIBATALKAN')
                    ) AS terlambat,
                    COUNT(*) FILTER (
                        WHERE UPPER(COALESCE(status, '')) = 'BELUM_DIDISTRIBUSIKAN'
                          AND (batas_waktu >= CURRENT_DATE OR batas_waktu IS NULL)
                    ) AS pending
                FROM public.disposisi_tujuan
            ")->row_array();

            $terlambat = (int) ($row['terlambat'] ?? 0);
            $pending   = (int) ($row['pending'] ?? 0);
        }

        if (file_exists(APPPATH . 'models/Notifikasi_model.php')) {
            $this->load->model('Notifikasi_model');
            if (method_exists($this->Notifikasi_model, 'get_kpi')) {
                $kpi = $this->Notifikasi_model->get_kpi();
                if (is_array($kpi) && isset($kpi['overdue'])) {
                    $terlambat = (int) $kpi['overdue'];
                }
            }
        }

        $this->_json(200, [
            'terlambat' => $terlambat,
            'pending'   => $pending,
            'total'     => $terlambat + $pending,
            'checked_at'=> date('c'),
        ]);
    }
}