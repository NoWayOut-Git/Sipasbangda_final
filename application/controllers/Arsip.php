<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input    $input
 * @property CI_Loader   $load
 * @property CI_Session  $session
 * @property CI_Upload   $upload
 * @property Arsip_model $Arsip_model
 */
class Arsip extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Arsip_model');
    }

    private function _current_user_id(): int
    {
        $uid = (int) $this->session->userdata('user_id');
        if ($uid > 0) {
            return $uid;
        }
        $user = $this->session->userdata('user');
        return is_array($user) ? (int) ($user['id'] ?? 0) : 0;
    }

    private function _require_login(): bool
    {
        $loggedIn = (bool) $this->session->userdata('logged_in') || $this->_current_user_id() > 0;
        if (!$loggedIn) {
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

        $tab  = strtoupper(trim((string) $this->input->get('tab', TRUE)));
        $q    = trim((string) $this->input->get('q', TRUE));
        $tipe = strtoupper(trim((string) $this->input->get('tipe', TRUE)));

        if (!isset(Arsip_model::TAB[$tab])) {
            $tab = '';
        }
        if (!isset(Arsip_model::OPSI_TIPE[$tipe])) {
            $tipe = '';
        }

        $this->render('arsip/index', [
            'tab'              => $tab,
            'q'                => $q,
            'tipe'             => $tipe,
            'tabs'             => Arsip_model::TAB,
            'opsiTipe'         => Arsip_model::OPSI_TIPE,
            'kategoriPerJenis' => Arsip_model::KATEGORI_PER_JENIS,
            'labelKategori'    => Arsip_model::LABEL_KATEGORI,
            'items'            => $this->Arsip_model->cari_arsip($tab, $q, $tipe, 200),
            'suratMasukList'   => $this->Arsip_model->get_dropdown_surat_masuk(300),
            'suratKeluarList'  => $this->Arsip_model->get_dropdown_surat_keluar(300),
            'monitoringList'   => $this->Arsip_model->get_dropdown_monitoring(300),
            'flashSuccess'     => (string) $this->session->flashdata('success'),
            'flashError'       => (string) $this->session->flashdata('error'),
        ]);
    }

    public function store()
    {
        if (!$this->_require_login()) {
            return;
        }

        if (strtoupper((string) $this->input->method()) !== 'POST') {
            redirect('arsip');
            return;
        }

        $jenis    = strtoupper(trim((string) $this->input->post('jenis', TRUE)));
        $kategori = strtoupper(trim((string) $this->input->post('kategori', TRUE)));
        $userId   = $this->_current_user_id();

        $entityMap = [
            'SURAT_MASUK'  => (int) $this->input->post('surat_masuk_id', TRUE),
            'SURAT_KELUAR' => (int) $this->input->post('surat_keluar_id', TRUE),
            'MONITORING'   => (int) $this->input->post('monitoring_update_id', TRUE),
        ];
        $entityId = $entityMap[$jenis] ?? 0;

        if (!in_array($jenis, Arsip_model::JENIS_VALID, TRUE) || $entityId <= 0 || !$this->Arsip_model->kategori_valid($jenis, $kategori)) {
            $this->session->set_flashdata('error', 'Jenis arsip, target data, atau kategori dokumen tidak valid.');
            redirect('arsip');
            return;
        }

        if (empty($_FILES['berkas']['name'])) {
            $this->session->set_flashdata('error', 'Pilih berkas yang ingin diunggah.');
            redirect('arsip');
            return;
        }

        $relDir    = 'storage/uploads/' . date('Y/m') . '/';
        $uploadDir = FCPATH . $relDir;
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, TRUE) && !is_dir($uploadDir)) {
            $this->session->set_flashdata('error', 'Folder tujuan unggahan tidak dapat dibuat.');
            redirect('arsip');
            return;
        }

        $this->load->library('upload', [
            'upload_path'      => $uploadDir,
            'allowed_types'    => 'pdf|jpg|jpeg|png|doc|docx|xls|xlsx',
            'max_size'         => 10240,
            'encrypt_name'     => TRUE,
            'file_ext_tolower' => TRUE,
        ]);

        if (!$this->upload->do_upload('berkas')) {
            $this->session->set_flashdata('error', 'Gagal mengunggah berkas: ' . strip_tags($this->upload->display_errors('', '')));
            redirect('arsip');
            return;
        }

        $up       = $this->upload->data();
        $fullPath = (string) ($up['full_path'] ?? '');
        $relPath  = $relDir . (string) ($up['file_name'] ?? '');
        $sha256   = ($fullPath !== '' && is_file($fullPath)) ? (hash_file('sha256', $fullPath) ?: '') : '';
        $sizeBytes = ($fullPath !== '' && is_file($fullPath))
            ? (int) filesize($fullPath)
            : (int) round(((float) ($up['file_size'] ?? 0)) * 1024);

        try {
            $this->Arsip_model->simpan_dokumen($jenis, $entityId, $kategori, [
                'original_name' => (string) ($up['orig_name'] ?? $up['client_name'] ?? 'dokumen'),
                'storage_path'  => $relPath,
                'mime_type'     => (string) ($up['file_type'] ?? 'application/octet-stream'),
                'size_bytes'    => $sizeBytes,
                'sha256'        => $sha256,
            ], $userId);

            $this->session->set_flashdata('success', 'Dokumen arsip berhasil disimpan.');
        } catch (Throwable $e) {
            if ($fullPath !== '' && is_file($fullPath)) {
                @unlink($fullPath);
            }
            $this->session->set_flashdata('error', 'Gagal menyimpan metadata arsip: ' . $e->getMessage());
        }

        redirect('arsip');
    }
}