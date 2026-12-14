<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input          $input
 * @property CI_Loader         $load
 * @property CI_Session        $session
 * @property Disposisi_model   $Disposisi_model
 * @property Surat_masuk_model $Surat_masuk_model
 */
class Cetak_disposisi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model(['Disposisi_model', 'Surat_masuk_model']);
    }

    private function _normalize_print_data($raw): array
    {
        if (!is_array($raw)) {
            $raw = [];
        }

        $disposisi = $raw['disposisi'] ?? $raw['disposisiList'] ?? [];
        $tujuanList = $raw['tujuanList'] ?? $raw['tujuan_list'] ?? $raw['tujuan'] ?? [];

        return [
            'disposisi'  => is_array($disposisi) ? $disposisi : [],
            'tujuanList' => is_array($tujuanList) ? $tujuanList : [],
        ];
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

        $format = method_exists($this->Disposisi_model, 'resolve_format')
            ? (string) $this->Disposisi_model->resolve_format(
                $surat['pimpinan_pemberi_arahan'] ?? '',
                (string) $this->input->get('format', TRUE)
            )
            : '';

        if ($format === 'sesditjen') {
            $print = $this->_normalize_print_data(
                $this->Disposisi_model->get_print_data($smId, 'SESDITJEN')
            );
            $this->load->view('cetak_disposisi_sesditjen', [
                'surat'         => $surat,
                'disposisiList' => $print['disposisi'],
                'tujuanList'    => $print['tujuanList'],
            ]);
            return;
        }

        if ($format === 'tupim') {
            $print = $this->_normalize_print_data(
                $this->Disposisi_model->get_print_data($smId, 'KASUBBAG_TUPIM')
            );
            $this->load->view('cetak_disposisi_tupim', [
                'surat'         => $surat,
                'disposisiList' => $print['disposisi'],
                'tujuanList'    => $print['tujuanList'],
            ]);
            return;
        }

        $print = $this->_normalize_print_data(
            $this->Disposisi_model->get_print_data($smId, NULL)
        );
        $this->load->view('cetak_disposisi', [
            'surat'         => $surat,
            'disposisiList' => $print['disposisi'],
            'tujuanList'    => $print['tujuanList'],
        ]);
    }
}