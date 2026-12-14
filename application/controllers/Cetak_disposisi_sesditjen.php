<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input          $input
 * @property CI_Loader         $load
 * @property CI_Session        $session
 * @property Disposisi_model   $Disposisi_model
 * @property Surat_masuk_model $Surat_masuk_model
 */
class Cetak_disposisi_sesditjen extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model(['Disposisi_model', 'Surat_masuk_model']);
    }

    public function index()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return;
        }

        $smId  = (int) $this->input->get('id', TRUE);
        $surat = $smId > 0 ? $this->Surat_masuk_model->find($smId) : NULL;
        if (!$surat) {
            show_404();
            return;
        }

        $print = $this->Disposisi_model->get_print_data($smId, 'SESDITJEN');
        $this->load->view('cetak_disposisi_sesditjen', [
            'surat'         => $surat,
            'disposisiList' => $print['disposisi'],
            'tujuanList'    => $print['tujuanList'],
        ]);
    }
}