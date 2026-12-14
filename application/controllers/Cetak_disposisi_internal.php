<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input        $input
 * @property CI_Loader       $load
 * @property CI_Session      $session
 * @property Disposisi_model $Disposisi_model
 */
class Cetak_disposisi_internal extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Disposisi_model');
    }

    public function index()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return;
        }

        $skId = (int) $this->input->get('id', TRUE);
        $data = $skId > 0 ? $this->Disposisi_model->get_internal_print_data($skId) : NULL;
        if (!$data) {
            show_404();
            return;
        }

        $sk = $data['sk'];
        if (($sk['status'] ?? '') !== 'DISPOSISI' || empty($sk['nomor_disposisi'])) {
            show_error('Lembar disposisi internal hanya tersedia untuk surat berstatus DISPOSISI dan sudah memiliki Nomor Disposisi.', 409);
            return;
        }

        $this->load->view('cetak_disposisi_internal', [
            'sk'          => $sk,
            'tglDiterima' => $data['tgl_diterima'],
        ]);
    }
}