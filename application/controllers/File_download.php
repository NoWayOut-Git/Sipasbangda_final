<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property File_model          $File_model
 * @property Audit_log           $Audit_log
 * @property CI_DB_query_builder $db
 * @property CI_Input            $input
 * @property CI_Loader           $load
 * @property CI_Session          $session
 */
class File_download extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->model(['File_model', 'Audit_log']);
    }

    public function index()
    {
        // Harus login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return;
        }

        // Ambil ?type=...&id=... dari URL
        $type = (string) $this->input->get('type', TRUE);
        $id   = (int) $this->input->get('id', TRUE);
        if (!$this->File_model->jenis_valid($type) || $id <= 0) {
            show_404();
        }

        // Ambil peran user
        $rows = $this->db->query(
            'SELECT r.role_code FROM user_roles ur JOIN roles r ON r.id = ur.role_id WHERE ur.user_id = ?',
            [(int) $this->session->userdata('user_id')]
        )->result_array();
        $roles = array_column($rows, 'role_code');

        $ctx = [
            'roles'            => $roles,
            'unit_id'          => (int) $this->session->userdata('unit_id'),
            'is_operator_unit' => in_array('OPERATOR_UNIT', $roles, TRUE)
                && !array_intersect(['SUPER_ADMIN', 'ADMIN_PERSURATAN'], $roles),
        ];

        // Cek hak akses
        $cek = $this->File_model->cek_akses_jenis($type, $ctx);
        if (!$cek['ok']) {
            show_error($cek['message'], $cek['code']);
        }

        // Cari data berkas di database
        $file = $this->File_model->get_berkas($type, $id);
        if (!$file) {
            show_404();
        }

        $cek = $this->File_model->cek_hak_unduh($type, $file, $ctx);
        if (!$cek['ok']) {
            show_error($cek['message'], $cek['code']);
        }

        // Cari file aslinya di storage/uploads
        $path = $this->File_model->resolve_path($file['storage_path'], FCPATH . 'storage/uploads');
        if ($path === NULL) {
            show_error('File tidak ditemukan di server: ' . html_escape($file['storage_path']), 404);
        }

        $this->Audit_log->log('DOWNLOAD_FILE', 'file_' . $type, $id, $this->File_model->payload_audit($file));

        // Kirim file ke browser
        header('Content-Type: ' . $file['mime_type']);
        header('Content-Disposition: inline; filename="' . $this->File_model->nama_unduhan($file['original_name']) . '"');
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }
}