<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Input                                  $input
 * @property CI_Loader                                 $load
 * @property CI_Session                                $session
 * @property CI_Upload                                 $upload
 * @property Disposisi_model                           $Disposisi_model
 * @property Surat_masuk_model                         $Surat_masuk_model
 */
class Lembar_disposisi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model(['Disposisi_model', 'Surat_masuk_model']);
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

    public function index()
    {
        if (!$this->_require_login()) {
            return;
        }

        $selectedSmId  = (int) $this->input->get('surat_masuk_id', TRUE);
        $selectedSurat = $selectedSmId > 0 ? $this->Surat_masuk_model->find($selectedSmId) : NULL;
        if (!$selectedSurat) {
            $selectedSmId = 0;
        }

        $unitsEselon2 = $this->db->order_by('id', 'ASC')->get('_units')->result_array();

        $this->render('lembar_disposisi', [
            'selectedSmId'      => $selectedSmId,
            'selectedSurat'     => $selectedSurat,
            'canManage'         => TRUE,
            'checkOptionsSes'   => Disposisi_model::ARAHAN_SESDITJEN,
            'direktorat'        => $unitsEselon2,
            'tujuanPerPemberi'  => Disposisi_model::TUJUAN_PER_PEMBERI,
            'unitsEselon2'      => $unitsEselon2,
            'daftarSuratMasuk'  => $this->Disposisi_model->get_surat_options(250),
            'existingDisposisi' => $selectedSmId > 0 ? $this->Disposisi_model->get_with_targets($selectedSmId) : [],
            'uploadedDispFiles' => $selectedSmId > 0 ? $this->Disposisi_model->get_berkas($selectedSmId) : [],
            'flashSuccess'      => (string) $this->session->flashdata('success'),
            'flashError'        => (string) $this->session->flashdata('error'),
        ]);
    }

    public function store()
    {
        if (!$this->_require_login()) {
            return;
        }

        if (strtoupper($this->input->method()) !== 'POST') {
            redirect('lembar_disposisi');
            return;
        }

        $smId        = (int) $this->input->post('surat_masuk_id', TRUE);
        $tglDisp     = trim((string) $this->input->post('tanggal_disposisi', TRUE));
        $tingkat     = trim((string) $this->input->post('tingkat_pemberi_arahan', TRUE));
        $namaPemberi = trim((string) $this->input->post('nama_pemberi_arahan', TRUE));
        $arahan      = trim((string) $this->input->post('arahan_pimpinan', TRUE));
        $instruksiTl = trim((string) $this->input->post('instruksi_tindak_lanjut', TRUE));
        $catatan     = trim((string) $this->input->post('catatan', TRUE));
        $checklist   = (array) ($this->input->post('instruksi_checklist', TRUE) ?: []);
        $rawUnitIds  = (array) ($this->input->post('unit_ids', TRUE) ?: []);

        $redirectUrl = $smId > 0 ? 'lembar_disposisi?surat_masuk_id=' . $smId : 'lembar_disposisi';

        if ($smId <= 0 || $tglDisp === '' || $tingkat === '' || $namaPemberi === '' || $arahan === '') {
            $this->session->set_flashdata('error', 'Surat eksternal, tanggal disposisi, tingkat/nama pimpinan, dan arahan wajib diisi.');
            redirect($redirectUrl);
            return;
        }

        $unitIds = $this->Disposisi_model->filter_units_for_pemberi($tingkat, $rawUnitIds);
        if (empty($unitIds)) {
            $this->session->set_flashdata('error', 'Pilih minimal satu unit tujuan yang sesuai dengan tingkat pemberi arahan.');
            redirect($redirectUrl);
            return;
        }

        $userId      = $this->_user_id();
        $fullInstruksi = $this->Disposisi_model->compose_instruksi($checklist, $arahan, $instruksiTl);

        $this->db->trans_begin();
        try {
            $res = $this->Disposisi_model->create([
                'surat_masuk_id'         => $smId,
                'tanggal_disposisi'      => $tglDisp,
                'tingkat_pemberi_arahan' => $tingkat,
                'nama_pemberi_arahan'    => $namaPemberi,
                'instruksi'              => $fullInstruksi,
                'catatan'                => $catatan,
            ], $unitIds, $userId);

            $dispId = (int) ($res['id'] ?? 0);

            if (!empty($_FILES['file_disposisi']['name'])) {
                $uploadDir = FCPATH . 'storage/disposisi/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, TRUE);
                }

                $this->load->library('upload', [
                    'upload_path'      => $uploadDir,
                    'allowed_types'    => 'pdf|jpg|jpeg|png',
                    'max_size'         => 25600,
                    'file_name'        => 'disp_' . $dispId . '_' . date('YmdHis'),
                    'file_ext_tolower' => TRUE,
                ]);

                if (!$this->upload->do_upload('file_disposisi')) {
                    throw new RuntimeException(strip_tags($this->upload->display_errors('', '')));
                }

                $up       = $this->upload->data();
                $fullPath = (string) ($up['full_path'] ?? '');
                $sha256   = is_file($fullPath) ? hash_file('sha256', $fullPath) : NULL;

                $this->Disposisi_model->add_berkas($smId, $tingkat, [
                    'original_name' => (string) ($up['orig_name'] ?? $up['client_name'] ?? 'disposisi'),
                    'storage_path'  => 'storage/disposisi/' . (string) ($up['file_name'] ?? ''),
                    'mime_type'     => (string) ($up['file_type'] ?? 'application/octet-stream'),
                    'size_bytes'    => (int) (($up['file_size'] ?? 0) * 1024),
                    'sha256'        => $sha256,
                ], $userId);
            }

            $this->db->trans_commit();

            $msg = "Lembar disposisi berhasil disimpan dan didistribusikan ke {$res['jumlah_unit']} unit.";
            if (!empty($res['nomor_agenda_sesditjen'])) {
                $msg .= " No. Agenda Sesditjen: {$res['nomor_agenda_sesditjen']}.";
            }
            $this->session->set_flashdata('success', $msg);
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Gagal menyimpan disposisi: ' . $e->getMessage());
        }

        redirect($redirectUrl);
    }
}