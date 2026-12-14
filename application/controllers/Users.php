<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Input                                  $input
 * @property CI_Loader                                 $load
 * @property CI_Session                                $session
 * @property User_model                                $User_model
 * @property Audit_log                                 $Audit_log
 */
class Users extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model(['User_model', 'Audit_log']);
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

        $editId          = (int) $this->input->get('edit', TRUE);
        $editUser        = $editId > 0 ? $this->User_model->find($editId) : NULL;
        $editUserRoleIds = $editUser ? $this->User_model->get_role_ids((int) $editUser['id']) : [];

        $unitsList = $this->db->where('is_active', 1)->order_by('unit_name', 'ASC')->get('_units')->result_array();
        $ulaUnitId = 0;
        foreach ($unitsList as $un) {
            if (stripos((string) ($un['unit_code'] ?? ''), 'ULA') !== FALSE || stripos((string) ($un['unit_name'] ?? ''), 'ULA') !== FALSE) {
                $ulaUnitId = (int) $un['id'];
                break;
            }
        }
        if ($ulaUnitId === 0 && !empty($unitsList)) {
            $ulaUnitId = (int) $unitsList[0]['id'];
        }

        $roles   = $this->User_model->get_roles();
        $roleMap = [];
        foreach ($roles as $r) {
            $roleMap[$r['role_code']] = $r;
        }

        $this->render('users', [
            'roles'           => $roles,
            'unitsList'       => $unitsList,
            'ulaUnitId'       => $ulaUnitId,
            'editUser'        => $editUser,
            'editUserRoleIds' => $editUserRoleIds,
            'editId'          => $editUser ? (int) $editUser['id'] : 0,
            'users'           => $this->User_model->get_all(),
            'roleMap'         => $roleMap,
        ]);
    }

    public function store()
    {
        if (!$this->_require_login()) {
            return;
        }

        if (strtoupper($this->input->method()) !== 'POST') {
            redirect('users');
            return;
        }

        $action = strtolower(trim((string) $this->input->post('action', TRUE)));

        if ($action === 'create') {
            $name     = trim((string) $this->input->post('name', TRUE));
            $username = trim((string) $this->input->post('username', TRUE));
            $email    = trim((string) $this->input->post('email', TRUE));
            $unitId   = (int) $this->input->post('unit_id', TRUE);
            $password = (string) $this->input->post('password');
            $roleIds  = (array) $this->input->post('role_ids', TRUE);

            if ($name === '' || $username === '' || $unitId <= 0 || strlen($password) < 8 || empty($roleIds)) {
                $this->session->set_flashdata('error', 'Lengkapi semua field wajib (password min. 8 karakter dan minimal 1 peran).');
                redirect('users');
                return;
            }

            $newId = $this->User_model->create([
                'name'          => $name,
                'username'      => $username,
                'email'         => $email,
                'unit_id'       => $unitId,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ], $roleIds);

            if ($newId !== FALSE) {
                $this->Audit_log->log('CREATE_USER', 'users', $newId, ['username' => $username, 'role_ids' => $roleIds]);
                $this->session->set_flashdata('success', 'Akun pegawai berhasil dibuat.');
            } else {
                $this->session->set_flashdata('error', 'Gagal membuat akun pegawai (username/email mungkin sudah digunakan).');
            }
            redirect('users');
            return;
        }

        if ($action === 'update') {
            $userId   = (int) $this->input->post('user_id', TRUE);
            $name     = trim((string) $this->input->post('name', TRUE));
            $username = trim((string) $this->input->post('username', TRUE));
            $email    = trim((string) $this->input->post('email', TRUE));
            $unitId   = (int) $this->input->post('unit_id', TRUE);
            $roleIds  = (array) $this->input->post('role_ids', TRUE);

            $old = $this->User_model->find($userId);
            if (!$old || $name === '' || $username === '' || $unitId <= 0 || empty($roleIds)) {
                $this->session->set_flashdata('error', 'Data perubahan akun tidak valid.');
                redirect('users');
                return;
            }

            $ok = $this->User_model->update_user($userId, [
                'name'     => $name,
                'username' => $username,
                'email'    => $email,
                'unit_id'  => $unitId,
            ], $roleIds);

            if ($ok) {
                $this->Audit_log->log('UPDATE_USER', 'users', $userId, ['username' => $username, 'role_ids' => $roleIds], $old);
                $this->session->set_flashdata('success', 'Perubahan akun pegawai berhasil disimpan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui akun pegawai.');
            }
            redirect('users');
            return;
        }

        if ($action === 'toggle_active') {
            $userId = (int) $this->input->post('user_id', TRUE);
            $selfId = (int) ($this->session->userdata('user_id') ?: ($_SESSION['user']['id'] ?? 0));
            if ($userId > 0 && $userId !== $selfId) {
                $this->User_model->toggle_active($userId);
                $this->Audit_log->log('TOGGLE_STATUS', 'users', $userId);
                $this->session->set_flashdata('success', 'Status akun pegawai berhasil diubah.');
            }
            redirect('users');
            return;
        }

        if ($action === 'reset_password') {
            $userId  = (int) $this->input->post('user_id', TRUE);
            $newPass = (string) $this->input->post('new_password');
            if ($userId > 0 && strlen($newPass) >= 8) {
                $this->User_model->update_password($userId, password_hash($newPass, PASSWORD_DEFAULT));
                $this->Audit_log->log('RESET_PASSWORD', 'users', $userId);
                $this->session->set_flashdata('success', 'Kata sandi pegawai berhasil diatur ulang.');
            } else {
                $this->session->set_flashdata('error', 'Kata sandi baru minimal 8 karakter.');
            }
            redirect('users');
            return;
        }

        redirect('users');
    }
}