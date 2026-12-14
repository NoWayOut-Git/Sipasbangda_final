<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Input                                  $input
 * @property CI_Loader                                 $load
 * @property CI_Session                                $session
 * @property CI_Upload                                 $upload
 * @property Surat_keluar_model                        $Surat_keluar_model
 */
class Surat_keluar extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Surat_keluar_model');
    }

    private function _require_login(): bool
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return FALSE;
        }
        return TRUE;
    }

    private function _user_id(): int
    {
        return (int) $this->session->userdata('user_id');
    }

    private function _user_unit_id(): int
    {
        return (int) $this->session->userdata('unit_id');
    }

    private function _get_units(): array
    {
        return $this->db->order_by('id', 'ASC')->get('_units')->result_array();
    }

    private function _find_unit(int $unitId): ?array
    {
        $row = $this->db->get_where('_units', ['id' => $unitId])->row_array();
        return $row ?: NULL;
    }

    private function _build_timeline_by_sk(array $ketRows): array
    {
        $out = [];
        foreach ($ketRows as $r) {
            $skId = (int) ($r['surat_keluar_id'] ?? 0);
            if ($skId <= 0) {
                continue;
            }
            $ts = !empty($r['created_at']) ? strtotime((string) $r['created_at']) : false;
            $out[$skId][] = [
                'catatan' => (string) ($r['keterangan'] ?? ''),
                'tgl'     => $ts ? date('d/m/Y', $ts) : '-',
                'waktu'   => $ts ? date('H:i', $ts) : '',
                'petugas' => (string) ($r['nama_petugas'] ?? ''),
            ];
        }
        return $out;
    }

    private function _handle_upload(int $skId, int $userId): ?string
    {
        if (empty($_FILES['dokumen_nd']['name'])) {
            return NULL;
        }

        $uploadDir = FCPATH . 'storage/surat_keluar/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, TRUE);
        }

        $this->load->library('upload', [
            'upload_path'      => $uploadDir,
            'allowed_types'    => 'pdf|doc|docx|jpg|jpeg|png',
            'max_size'         => 25600,
            'encrypt_name'     => TRUE,
            'file_ext_tolower' => TRUE,
        ]);

        if (!$this->upload->do_upload('dokumen_nd')) {
            return strip_tags($this->upload->display_errors('', ''));
        }

        $up       = $this->upload->data();
        $fullPath = (string) ($up['full_path'] ?? '');
        $sha256   = is_file($fullPath) ? hash_file('sha256', $fullPath) : NULL;

        $this->Surat_keluar_model->add_file($skId, [
            'kategori_file' => 'NOTA_DINAS',
            'original_name' => (string) ($up['orig_name'] ?? $up['client_name'] ?? 'dokumen'),
            'storage_path'  => 'storage/surat_keluar/' . (string) ($up['file_name'] ?? ''),
            'mime_type'     => (string) ($up['file_type'] ?? 'application/octet-stream'),
            'size_bytes'    => (int) (($up['file_size'] ?? 0) * 1024),
            'sha256'        => $sha256,
        ], $userId);

        return NULL;
    }

    public function index()
    {
        if (!$this->_require_login()) {
            return;
        }

        $q         = trim((string) $this->input->get('q', TRUE));
        $filterDir = (int) $this->input->get('unit_id', TRUE);

        $rows = $this->Surat_keluar_model->search($q, $filterDir, 200);
        $ids  = array_map('intval', array_column($rows, 'id'));

        $ketRows      = $this->Surat_keluar_model->get_keterangan_rows($ids);
        $timelineBySk = $this->_build_timeline_by_sk($ketRows);

        $this->render('surat_keluar', [
            'q'                => $q,
            'filterDir'        => $filterDir,
            'isOperatorUnit'   => FALSE,
            'masterDirektorat' => $this->_get_units(),
            'rows'             => $rows,
            'canManage'        => TRUE,
            'timelineBySk'     => $timelineBySk,
            'flashSuccess'     => (string) $this->session->flashdata('success'),
            'flashError'       => (string) $this->session->flashdata('error'),
        ]);
    }

    public function registrasi()
    {
        if (!$this->_require_login()) {
            return;
        }

        $this->render('surat_keluar_registrasi', [
            'isOperatorUnit'   => FALSE,
            'masterDirektorat' => $this->_get_units(),
            'statusOptions'    => $this->Surat_keluar_model->status_options(),
            'userUnitId'       => $this->_user_unit_id(),
            'flashSuccess'     => (string) $this->session->flashdata('success'),
            'flashError'       => (string) $this->session->flashdata('error'),
        ]);
    }

    public function store()
    {
        if (!$this->_require_login()) {
            return;
        }

        if (strtoupper($this->input->method()) !== 'POST') {
            redirect('surat_keluar/registrasi');
            return;
        }

        $unitId       = (int) $this->input->post('unit_pengolah_id', TRUE);
        $nomorNd      = trim((string) $this->input->post('nomor_nota_dinas', TRUE));
        $tanggalNd    = trim((string) $this->input->post('tanggal_nota_dinas', TRUE));
        $status       = trim((string) $this->input->post('status', TRUE));
        $tujuanNama   = trim((string) $this->input->post('tujuan_nama', TRUE));
        $perihal      = trim((string) $this->input->post('perihal', TRUE));
        $keterangan   = trim((string) $this->input->post('keterangan', TRUE));
        $submitAction = (string) $this->input->post('submit_action', TRUE);

        if ($unitId <= 0 || $nomorNd === '' || $tanggalNd === '' || $perihal === '') {
            $this->session->set_flashdata('error', 'Direktorat, Nomor Nota Dinas, Tanggal ND, dan Perihal wajib diisi.');
            redirect('surat_keluar/registrasi');
            return;
        }

        $unit = $this->_find_unit($unitId);
        if (!$unit) {
            $this->session->set_flashdata('error', 'Unit pengolah tidak ditemukan.');
            redirect('surat_keluar/registrasi');
            return;
        }

        $validStatuses = $this->Surat_keluar_model->status_options();
        if (!in_array($status, $validStatuses, TRUE)) {
            $status = $validStatuses[0];
        }

        $userId = $this->_user_id();

        $this->db->trans_begin();
        try {
            $reg = $this->Surat_keluar_model->register([
                'unit'               => $unit,
                'nomor_nota_dinas'   => $nomorNd,
                'tanggal_nota_dinas' => $tanggalNd,
                'tujuan_nama'        => $tujuanNama,
                'perihal'            => $perihal,
                'keterangan'         => $keterangan,
                'status'             => $status,
            ], $userId);

            $skId      = (int) ($reg['id'] ?? 0);
            $uploadErr = $this->_handle_upload($skId, $userId);
            if ($uploadErr !== NULL) {
                throw new RuntimeException($uploadErr);
            }

            $this->db->trans_commit();

            $agenda = (string) ($reg['agenda'] ?? '');
            $msg    = "Surat internal berhasil diregistrasi (No. Agenda: {$agenda}).";
            if (!empty($reg['nomor_disposisi'])) {
                $msg .= " No. Disposisi: {$reg['nomor_disposisi']}.";
            }
            $this->session->set_flashdata('success', $msg);

            if ($submitAction === 'save_and_new') {
                redirect('surat_keluar/registrasi');
                return;
            }
            redirect('surat_keluar');
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Gagal menyimpan surat internal: ' . $e->getMessage());
            redirect('surat_keluar/registrasi');
        }
    }

    public function edit($id = 0)
    {
        if (!$this->_require_login()) {
            return;
        }

        $skId = (int) $id;
        if ($skId <= 0) {
            show_404();
            return;
        }

        $surat = $this->Surat_keluar_model->find_with_unit($skId);
        if (!$surat) {
            show_404();
            return;
        }

        $this->render('surat_keluar_edit', [
            'pageTitle'        => 'Edit Surat Internal',
            'breadcrumb'       => 'Surat Internal / Edit',
            'surat'            => $surat,
            'isOperatorUnit'   => FALSE,
            'masterDirektorat' => $this->_get_units(),
            'statusOptions'    => $this->Surat_keluar_model->status_options($surat['status'] ?? NULL),
            'flashSuccess'     => (string) $this->session->flashdata('success'),
            'flashError'       => (string) $this->session->flashdata('error'),
        ]);
    }

    public function update($id = 0)
    {
        if (!$this->_require_login()) {
            return;
        }

        if (strtoupper($this->input->method()) !== 'POST') {
            redirect('surat_keluar');
            return;
        }

        $skId = (int) $id;
        if ($skId <= 0) {
            show_404();
            return;
        }

        $existing = $this->Surat_keluar_model->find_with_unit($skId);
        if (!$existing) {
            show_404();
            return;
        }

        $unitId           = (int) $this->input->post('unit_pengolah_id', TRUE);
        $nomorNd          = trim((string) $this->input->post('nomor_nota_dinas', TRUE));
        $tanggalNd        = trim((string) $this->input->post('tanggal_nota_dinas', TRUE));
        $tujuanNama       = trim((string) $this->input->post('tujuan_nama', TRUE));
        $perihal          = trim((string) $this->input->post('perihal', TRUE));
        $status           = trim((string) $this->input->post('status', TRUE));
        $nomorSurat       = trim((string) $this->input->post('nomor_surat', TRUE));
        $tanggalSurat     = trim((string) $this->input->post('tanggal_surat', TRUE));
        $catatanPerubahan = trim((string) $this->input->post('catatan_perubahan', TRUE));

        if ($unitId <= 0 || $nomorNd === '' || $tanggalNd === '' || $perihal === '') {
            $this->session->set_flashdata('error', 'Direktorat, Nomor Nota Dinas, Tanggal ND, dan Perihal wajib diisi.');
            redirect('surat_keluar/edit/' . $skId);
            return;
        }

        $validStatuses = $this->Surat_keluar_model->status_options($existing['status'] ?? NULL);
        if (!in_array($status, $validStatuses, TRUE)) {
            $status = (string) ($existing['status'] ?? 'DIPERIKSA');
        }

        $userId = $this->_user_id();

        $this->db->trans_begin();
        try {
            $this->Surat_keluar_model->update_data($skId, [
                'unit_pengolah_id'   => $unitId,
                'nomor_nota_dinas'   => $nomorNd,
                'tanggal_nota_dinas' => $tanggalNd,
                'tujuan_nama'        => $tujuanNama,
                'perihal'            => $perihal,
                'status'             => $status,
                'nomor_surat'        => $nomorSurat,
                'tanggal_surat'      => $tanggalSurat,
                'catatan_perubahan'  => $catatanPerubahan,
            ], $userId);

            $uploadErr = $this->_handle_upload($skId, $userId);
            if ($uploadErr !== NULL) {
                throw new RuntimeException($uploadErr);
            }

            $this->db->trans_commit();
            $this->session->set_flashdata('success', 'Perubahan surat internal berhasil disimpan.');
            redirect('surat_keluar');
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Gagal memperbarui surat internal: ' . $e->getMessage());
            redirect('surat_keluar/edit/' . $skId);
        }
    }

    public function riwayat()
    {
        if (!$this->_require_login()) {
            return;
        }

        $selectedSkId  = (int) $this->input->get('id', TRUE);
        $selectedSurat = $selectedSkId > 0 ? $this->Surat_keluar_model->find_with_unit($selectedSkId) : NULL;
        $historiesList = $selectedSurat ? $this->Surat_keluar_model->get_keterangan_history($selectedSkId) : [];

        $this->render('surat_keluar_riwayat', [
            'isOperatorUnit'    => FALSE,
            'selectedSkId'      => $selectedSkId,
            'selectedSurat'     => $selectedSurat,
            'daftarSuratKeluar' => $this->Surat_keluar_model->get_options_for_history(),
            'historiesList'     => $historiesList,
            'canManage'         => TRUE,
            'statusOptions'     => $this->Surat_keluar_model->status_options($selectedSurat['status'] ?? NULL),
            'flashSuccess'      => (string) $this->session->flashdata('success'),
            'flashError'        => (string) $this->session->flashdata('error'),
        ]);
    }

    public function store_riwayat()
    {
        if (!$this->_require_login()) {
            return;
        }

        if (strtoupper($this->input->method()) !== 'POST') {
            redirect('surat_keluar/riwayat');
            return;
        }

        $skId       = (int) $this->input->post('surat_keluar_id', TRUE);
        $kategori   = trim((string) $this->input->post('kategori_tahap', TRUE));
        $statusBaru = trim((string) $this->input->post('status_terkini', TRUE));
        $catatan    = trim((string) $this->input->post('catatan_perkembangan', TRUE));

        if ($skId <= 0 || $catatan === '') {
            $this->session->set_flashdata('error', 'Pilih surat dan isi catatan perkembangan terlebih dahulu.');
            redirect($skId > 0 ? 'surat_keluar/riwayat?id=' . $skId : 'surat_keluar/riwayat');
            return;
        }

        $userId = $this->_user_id();

        $this->db->trans_begin();
        try {
            $this->Surat_keluar_model->add_progress($skId, $kategori, $catatan, $statusBaru, $userId, 0);
            $this->db->trans_commit();
            $this->session->set_flashdata('success', 'Catatan perkembangan berhasil disimpan.');
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', $e->getMessage());
        }

        redirect('surat_keluar/riwayat?id=' . $skId);
    }
}