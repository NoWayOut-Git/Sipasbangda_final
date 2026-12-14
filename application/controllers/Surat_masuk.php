<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Input                                  $input
 * @property CI_Loader                                 $load
 * @property CI_Session                                $session
 * @property CI_Upload                                 $upload
 * @property Surat_masuk_model                         $Surat_masuk_model
 */
class Surat_masuk extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Surat_masuk_model');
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

    private function _build_disp_by_surat(array $dispRows): array
    {
        $grouped = [];
        foreach ($dispRows as $row) {
            $smId   = (int) ($row['surat_masuk_id'] ?? 0);
            $dispId = (int) ($row['disp_id'] ?? 0);
            if ($smId <= 0 || $dispId <= 0) {
                continue;
            }

            if (!isset($grouped[$smId][$dispId])) {
                $pemberi = trim((string) ($row['nama_pemberi_arahan'] ?? ''));
                if ($pemberi === '') {
                    $pemberi = (string) ($row['tingkat_pemberi_arahan'] ?? '-');
                }
                $tgl = !empty($row['tanggal_disposisi'])
                    ? date('d/m/Y', strtotime((string) $row['tanggal_disposisi']))
                    : '-';

                $grouped[$smId][$dispId] = [
                    'id'      => $dispId,
                    'tanggal' => $tgl,
                    'pemberi' => $pemberi,
                    'units'   => [],
                ];
            }

            if (!empty($row['unit_name'])) {
                $grouped[$smId][$dispId]['units'][] = [
                    'nama'   => (string) $row['unit_name'],
                    'status' => (string) ($row['tujuan_status'] ?? 'MENUNGGU'),
                ];
            }
        }
        return $grouped;
    }

    private function _handle_upload(int $suratId, int $userId): ?string
    {
        if (empty($_FILES['dokumen_surat']['name'])) {
            return NULL;
        }

        $uploadDir = FCPATH . 'storage/surat_masuk/';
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

        if (!$this->upload->do_upload('dokumen_surat')) {
            return strip_tags($this->upload->display_errors('', ''));
        }

        $up = $this->upload->data();
        $fullPath = (string) ($up['full_path'] ?? '');
        $sha256 = is_file($fullPath) ? hash_file('sha256', $fullPath) : NULL;

        $this->Surat_masuk_model->add_file($suratId, [
            'kategori_file' => 'SURAT_ASLI',
            'original_name' => (string) ($up['orig_name'] ?? $up['client_name'] ?? 'dokumen'),
            'storage_path'  => 'storage/surat_masuk/' . (string) ($up['file_name'] ?? ''),
            'mime_type'     => (string) ($up['file_type'] ?? 'application/octet-stream'),
            'size_bytes'    => (int) (($up['file_size'] ?? 0) * 1024),
            'sha256'        => $sha256,
            'version_no'    => 1,
        ], $userId);

        return NULL;
    }

    public function index()
    {
        if (!$this->_require_login()) {
            return;
        }

        $userId = $this->_user_id();

        if (strtoupper($this->input->method()) === 'POST') {
            $action = (string) $this->input->post('action', TRUE);

            if ($action === 'delete_surat') {
                $suratId = (int) $this->input->post('surat_id', TRUE);
                if ($suratId <= 0) {
                    $this->session->set_flashdata('error', 'ID surat tidak valid.');
                    redirect('surat_masuk');
                    return;
                }

                $this->db->trans_begin();
                try {
                    $res = $this->Surat_masuk_model->delete_with_children($suratId);
                    $this->db->trans_commit();

                    foreach (($res['files'] ?? []) as $f) {
                        $rel = ltrim((string) ($f['storage_path'] ?? ''), '/');
                        $abs = FCPATH . $rel;
                        if ($rel !== '' && is_file($abs)) {
                            @unlink($abs);
                        }
                    }

                    $agenda = (string) ($res['surat']['nomor_agenda'] ?? '#' . $suratId);
                    $this->session->set_flashdata('success', "Surat eksternal {$agenda} berhasil dihapus.");
                } catch (Throwable $e) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('error', $e->getMessage());
                }

                redirect('surat_masuk');
                return;
            }

            if ($action === 'delete_disposisi') {
                $dispId = (int) $this->input->post('disposisi_id', TRUE);
                if ($dispId > 0) {
                    $this->db->trans_begin();
                    try {
                        $this->db->where_in('entity_type', ['DISPOSISI', 'DISPOSISI_TUJUAN'])
                            ->where('entity_id', $dispId)
                            ->delete('_notifications');
                        $this->db->where('disposisi_id', $dispId)
                            ->delete('_disposisi_tujuan');
                        $this->db->where('parent_disposisi_id', $dispId)
                            ->update('_disposisi', ['parent_disposisi_id' => NULL]);
                        $this->db->where('id', $dispId)
                            ->delete('_disposisi');
                        $this->db->trans_commit();
                        $this->session->set_flashdata('success', 'Disposisi berhasil dihapus.');
                    } catch (Throwable $e) {
                        $this->db->trans_rollback();
                        $this->session->set_flashdata('error', 'Gagal menghapus disposisi.');
                    }
                }
                redirect('surat_masuk');
                return;
            }
        }

        $q            = trim((string) $this->input->get('q', TRUE));
        $statusFilter = trim((string) $this->input->get('status', TRUE));

        $rows = $this->Surat_masuk_model->search($q, $statusFilter, 200);
        $ids  = array_map('intval', array_column($rows, 'id'));

        $filesBySurat = $this->Surat_masuk_model->get_files_grouped($ids);
        $dispRows     = $this->Surat_masuk_model->get_disposisi_rows($ids);
        $dispBySurat  = $this->_build_disp_by_surat($dispRows);

        $data = [
            'q'            => $q,
            'statusFilter' => $statusFilter,
            'rows'         => $rows,
            'canManage'    => TRUE,
            'filesBySurat' => $filesBySurat,
            'dispBySurat'  => $dispBySurat,
            'flashSuccess' => (string) $this->session->flashdata('success'),
            'flashError'   => (string) $this->session->flashdata('error'),
            'userId'       => $userId,
        ];

        $this->render('surat_masuk', $data);
    }

    public function registrasi()
    {
        if (!$this->_require_login()) {
            return;
        }

        $this->render('surat_masuk_registrasi', [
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
            redirect('surat_masuk/registrasi');
            return;
        }

        $asalNama      = trim((string) $this->input->post('surat_dari', TRUE));
        $nomorSurat    = trim((string) $this->input->post('nomor_surat', TRUE));
        $tanggalSurat  = trim((string) $this->input->post('tanggal_surat', TRUE));
        $tanggalTerima = trim((string) $this->input->post('tanggal_terima', TRUE));
        $perihal       = trim((string) $this->input->post('perihal', TRUE));
        $sifatSurat    = trim((string) $this->input->post('sifat_surat', TRUE));
        $mediaTerima   = trim((string) $this->input->post('media_penerimaan', TRUE));
        $pimpinan      = trim((string) $this->input->post('pimpinan_pemberi_arahan', TRUE));
        $arahanMenteri = trim((string) $this->input->post('arahan_menteri', TRUE));
        $arahanSekjen  = trim((string) $this->input->post('arahan_sekjen_wamen', TRUE));
        $submitAction  = (string) $this->input->post('submit_action', TRUE);

        if ($asalNama === '' || $nomorSurat === '' || $tanggalSurat === '' || $tanggalTerima === '' || $perihal === '') {
            $this->session->set_flashdata('error', 'Field bertanda * wajib diisi.');
            redirect('surat_masuk/registrasi');
            return;
        }

        $userId = $this->_user_id();

        $this->db->trans_begin();
        try {
            $reg = $this->Surat_masuk_model->register([
                'asal_nama'               => $asalNama,
                'nomor_surat'             => $nomorSurat,
                'tanggal_surat'           => $tanggalSurat,
                'tanggal_terima'          => $tanggalTerima,
                'perihal'                 => $perihal,
                'sifat_surat'             => $sifatSurat !== '' ? $sifatSurat : 'BIASA',
                'media_penerimaan'        => $mediaTerima !== '' ? $mediaTerima : 'FISIK',
                'pimpinan_pemberi_arahan' => $pimpinan !== '' ? $pimpinan : NULL,
                'arahan_menteri'          => $arahanMenteri !== '' ? $arahanMenteri : NULL,
                'arahan_sekjen_wamen'     => $arahanSekjen !== '' ? $arahanSekjen : NULL,
            ], $userId);

            $suratId = (int) ($reg['id'] ?? 0);
            $uploadErr = $this->_handle_upload($suratId, $userId);
            if ($uploadErr !== NULL) {
                throw new RuntimeException($uploadErr);
            }

            $this->db->trans_commit();

            $agenda = (string) ($reg['agenda'] ?? '');
            $msg = "Surat eksternal berhasil diregistrasi (No. Agenda: {$agenda}).";
            if (!empty($reg['agenda_pimpinan'])) {
                $msg .= " No. Agenda Sesditjen: {$reg['agenda_pimpinan']}.";
            }
            $this->session->set_flashdata('success', $msg);

            if ($submitAction === 'save_and_new') {
                redirect('surat_masuk/registrasi');
                return;
            }
            redirect('surat_masuk');
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Gagal menyimpan registrasi: ' . $e->getMessage());
            redirect('surat_masuk/registrasi');
        }
    }

    public function edit($id = 0)
    {
        if (!$this->_require_login()) {
            return;
        }

        $suratId = (int) $id;
        if ($suratId <= 0) {
            show_404();
            return;
        }

        $surat = $this->Surat_masuk_model->find_with_file($suratId);
        if (!$surat) {
            show_404();
            return;
        }

        $this->load->view('surat_masuk_edit', [
            'surat'        => $surat,
            'flashSuccess' => (string) $this->session->flashdata('success'),
            'flashError'   => (string) $this->session->flashdata('error'),
        ]);
    }

    public function update($id = 0)
    {
        if (!$this->_require_login()) {
            return;
        }

        if (strtoupper($this->input->method()) !== 'POST') {
            redirect('surat_masuk');
            return;
        }

        $suratId = (int) $id;
        if ($suratId <= 0) {
            show_404();
            return;
        }

        $existing = $this->Surat_masuk_model->find($suratId);
        if (!$existing) {
            show_404();
            return;
        }

        $asalNama      = trim((string) $this->input->post('surat_dari', TRUE));
        $nomorSurat    = trim((string) $this->input->post('nomor_surat', TRUE));
        $tanggalSurat  = trim((string) $this->input->post('tanggal_surat', TRUE));
        $tanggalTerima = trim((string) $this->input->post('tanggal_terima', TRUE));
        $perihal       = trim((string) $this->input->post('perihal', TRUE));
        $sifatSurat    = trim((string) $this->input->post('sifat_surat', TRUE));
        $pimpinan      = trim((string) $this->input->post('pimpinan_pemberi_arahan', TRUE));
        $arahanMenteri = trim((string) $this->input->post('arahan_menteri', TRUE));
        $arahanSekjen  = trim((string) $this->input->post('arahan_sekjen_wamen', TRUE));

        if ($asalNama === '' || $nomorSurat === '' || $tanggalSurat === '' || $tanggalTerima === '' || $perihal === '') {
            $this->session->set_flashdata('error', 'Field bertanda * wajib diisi.');
            redirect('surat_masuk/edit/' . $suratId);
            return;
        }

        $userId = $this->_user_id();

        $this->db->trans_begin();
        try {
            $this->Surat_masuk_model->update_data($suratId, [
                'asal_nama'               => $asalNama,
                'nomor_surat'             => $nomorSurat,
                'tanggal_surat'           => $tanggalSurat,
                'tanggal_terima'          => $tanggalTerima,
                'perihal'                 => $perihal,
                'sifat_surat'             => $sifatSurat !== '' ? $sifatSurat : 'BIASA',
                'pimpinan_pemberi_arahan' => $pimpinan !== '' ? $pimpinan : NULL,
                'arahan_menteri'          => $arahanMenteri !== '' ? $arahanMenteri : NULL,
                'arahan_sekjen_wamen'     => $arahanSekjen !== '' ? $arahanSekjen : NULL,
            ]);

            $uploadErr = $this->_handle_upload($suratId, $userId);
            if ($uploadErr !== NULL) {
                throw new RuntimeException($uploadErr);
            }

            $this->db->trans_commit();
            $this->session->set_flashdata('success', 'Perubahan data surat eksternal berhasil disimpan.');
            redirect('surat_masuk');
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Gagal memperbarui data: ' . $e->getMessage());
            redirect('surat_masuk/edit/' . $suratId);
        }
    }
}