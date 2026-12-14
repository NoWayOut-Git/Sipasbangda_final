<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input       $input
 * @property CI_Loader      $load
 * @property Tracking_model $Tracking_model
 */
class Tracking extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Tracking_model');
    }

    public function index()
    {
        $q     = trim((string) $this->input->get('q', TRUE));
        $id    = (int) $this->input->get('id', TRUE);
        $jenis = strtoupper(trim((string) $this->input->get('jenis', TRUE)));

        $data = $this->Tracking_model->get_tracking($q, $id, $jenis);

        $this->load->view('tracking', [
            'searchQuery'   => $q,
            'searchMatches' => $data['search_matches'] ?? [],
            'searchResult'  => $data['search_result'] ?? NULL,
            'jenisSurat'    => $data['jenis_surat'] ?? '',
            'timeline'      => $data['timeline'] ?? [],
            'lastUpdated'   => $data['last_updated'] ?? NULL,
        ]);
    }
}