<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input         $input
 * @property CI_Loader        $load
 * @property CI_Session       $session
 * @property Verifikasi_model $Verifikasi_model
 */
class Verifikasi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Verifikasi_model');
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

        $pending = $this->Verifikasi_model->get_pending();

        $this->load->view('verifikasi', [
            'incoming'     => $pending['incoming'] ?? [],
            'outgoing'     => $pending['outgoing'] ?? [],
            'history'      => $this->Verifikasi_model->get_history(100),
            'flashSuccess' => (string) $this->session->flashdata('success'),
            'flashError'   => (string) $this->session->flashdata('error'),
        ]);
    }

    public function store()
    {
        if (!$this->_require_login()) {
            return;
        }

        if (strtoupper($this->input->method()) !== 'POST') {
            redirect('verifikasi');
            return;
        }

        $type     = strtoupper(trim((string) $this->input->post('entity_type', TRUE)));
        $entityId = (int) $this->input->post('entity_id', TRUE);
        $action   = strtoupper(trim((string) $this->input->post('action', TRUE)));
        $notes    = trim((string) $this->input->post('notes', TRUE));
        $userId   = (int) $this->session->userdata('user_id');
        $userName = (string) ($this->session->userdata('name') ?: $this->session->userdata('username') ?: 'Petugas');

        try {
            $res = $this->Verifikasi_model->decide($type, $entityId, $action, $notes, $userId, $userName);
            $baru = $res['status_baru'] ?? '';
            $this->session->set_flashdata(
                'success',
                "Keputusan {$action} berhasil disimpan." . ($baru !== '' ? " Status baru: {$baru}." : '')
            );
        } catch (Throwable $e) {
            $this->session->set_flashdata('error', 'Gagal menyimpan keputusan: ' . $e->getMessage());
        }

        redirect('verifikasi');
    }
}