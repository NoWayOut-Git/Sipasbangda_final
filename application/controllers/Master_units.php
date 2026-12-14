<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input   $input
 * @property CI_Loader  $load
 * @property CI_Session $session
 * @property Unit_model $Unit_model
 */
class Master_units extends MY_Controller
{
    private const VALID_LEVELS = ['ESELON_I', 'ESELON_II', 'INTERNAL', 'EKSTERNAL', 'LAINNYA'];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Unit_model');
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

        $this->render('master_units', [
            'parents' => $this->Unit_model->get_parents(),
            'rows'    => $this->Unit_model->get_all(),
        ]);
    }

    public function store()
    {
        if (!$this->_require_login()) {
            return;
        }

        if (strtoupper($this->input->method()) !== 'POST') {
            redirect('master_units');
            return;
        }

        $code     = strtoupper(trim((string) $this->input->post('unit_code', TRUE)));
        $name     = trim((string) $this->input->post('unit_name', TRUE));
        $level    = strtoupper(trim((string) $this->input->post('level_unit', TRUE)));
        $parentId = (int) $this->input->post('parent_id', TRUE);

        if ($code === '' || $name === '' || !in_array($level, self::VALID_LEVELS, TRUE)) {
            $this->session->set_flashdata('error', 'Kode unit, nama unit, dan tingkatan wajib diisi dengan benar.');
            redirect('master_units');
            return;
        }

        $id = $this->Unit_model->create([
            'unit_code'  => $code,
            'unit_name'  => $name,
            'level_unit' => $level,
            'parent_id'  => $parentId > 0 ? $parentId : NULL,
        ]);

        if ($id === FALSE) {
            $this->session->set_flashdata('error', 'Gagal menyimpan unit organisasi (kode unit mungkin sudah ada).');
        } else {
            $this->session->set_flashdata('success', 'Unit organisasi berhasil ditambahkan.');
        }

        redirect('master_units');
    }
}