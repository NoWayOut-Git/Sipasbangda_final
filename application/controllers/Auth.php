<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Loader $load
 * @property CI_Session $session
 * @property CI_Security $security
 */
class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
            return;
        }

        $data = [
            'error' => (string) $this->session->flashdata('login_error'),
        ];

        $this->load->view('auth/login', $data);
    }

    public function login()
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            redirect('auth');
            return;
        }

        $identity = trim((string) $this->input->post('identity', TRUE));
        $password = (string) $this->input->post('password', FALSE);

        if ($identity === '' || $password === '') {
            $this->session->set_flashdata('login_error', 'Username/email dan password wajib diisi.');
            redirect('auth');
            return;
        }

        $user = $this->db
            ->group_start()
                ->where('username', $identity)
                ->or_where('email', $identity)
            ->group_end()
            ->group_start()
                ->where('deleted_at IS NULL', NULL, FALSE)
                ->or_where('deleted_at', '')
            ->group_end()
            ->get('_users')
            ->row_array();

        if (!$user || (int) ($user['is_active'] ?? 0) !== 1) {
            $this->session->set_flashdata('login_error', 'Akun tidak ditemukan atau tidak aktif.');
            redirect('auth');
            return;
        }

        $storedHash = (string) ($user['password'] ?? '');
        $validPass  = password_verify($password, $storedHash)
            || ($storedHash !== '' && hash_equals($storedHash, $password));

        if (!$validPass) {
            $this->session->set_flashdata('login_error', 'Username/email atau password salah.');
            redirect('auth');
            return;
        }

        $this->db
            ->where('id', $user['id'])
            ->update('_users', [
                'last_login_at' => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);

        $this->session->set_userdata([
            'logged_in' => TRUE,
            'user_id'   => (int) $user['id'],
            'unit_id'   => (int) ($user['unit_id'] ?? 0),
            'username'  => (string) ($user['username'] ?? ''),
            'name'      => (string) ($user['name'] ?? ''),
            'email'     => (string) ($user['email'] ?? ''),
        ]);

        redirect('dashboard');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}




?>