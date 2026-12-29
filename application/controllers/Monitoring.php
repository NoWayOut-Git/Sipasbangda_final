<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Loader $load
 * @property Monitoring_model $monitoring_model
 * @property CI_Session $session
 * @property Audit_log $Audit_log
 */
class Monitoring extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Monitoring_model', 'monitoring_model');
    }

    public function index()
    {
        $tabParam     = strtolower(trim((string) $this->input->get('tab', TRUE)));
        $currentTab   = $tabParam === 'sk' ? 'sk' : 'sm';
        $q            = trim((string) $this->input->get('q', TRUE));
        $filterStatus = strtoupper(trim((string) $this->input->get('status', TRUE)));
        $filterUnit   = (int) $this->input->get('unit_id', TRUE);

        $unitsList = $this->db
            ->select('id, unit_code, unit_name')
            ->from('units')
            ->where('is_active', 1)
            ->order_by('unit_name', 'ASC')
            ->get()
            ->result_array();

        $smTargets = $this->_getSmTargets(
            $q,
            $currentTab === 'sm' ? $filterStatus : '',
            $currentTab === 'sm' ? $filterUnit : 0
        );

        $skList = $this->_getSkList(
            $q,
            $currentTab === 'sk' ? $filterStatus : '',
            $currentTab === 'sk' ? $filterUnit : 0
        );

        $activeStatusOptions = ($currentTab === 'sk')
            ? ['DRAFT', 'MENUNGGU_VERIFIKASI', 'DISETUJUI', 'TERKIRIM', 'SELESAI', 'DIBATALKAN']
            : ['BELUM_DITERIMA', 'DITERIMA', 'DIPROSES', 'MENUNGGU_TINDAK_LANJUT', 'SELESAI', 'DITUTUP', 'DIBATALKAN'];

        if ($filterStatus !== '' && !in_array($filterStatus, $activeStatusOptions, TRUE)) {
            $filterStatus = '';
        }

        $buildTabUrl = static function (string $tab) use ($q, $filterStatus, $filterUnit): string {
            $params = ['tab' => $tab];
            if ($q !== '') {
                $params['q'] = $q;
            }
            if ($filterStatus !== '') {
                $params['status'] = $filterStatus;
            }
            if ($filterUnit > 0) {
                $params['unit_id'] = $filterUnit;
            }
            return site_url('monitoring?' . http_build_query($params));
        };

        $data = [
            'currentTab'          => $currentTab,
            'q'                   => $q,
            'filterStatus'        => $filterStatus,
            'filterUnit'          => $filterUnit,
            'unitsList'           => $unitsList,
            'activeStatusOptions' => $activeStatusOptions,
            'smTargets'           => $smTargets,
            'skList'              => $skList,
            'buildTabUrl'         => $buildTabUrl,
        ];

        $this->render('monitoring', $data);
    }

    public function riwayat()
    {
        $jenisParam = strtolower(trim((string) $this->input->get('jenis', TRUE)));
        $filterJenis = in_array($jenisParam, ['all', 'sm', 'sk'], TRUE) ? $jenisParam : 'all';
        $search      = trim((string) $this->input->get('q', TRUE));

        $rows = $this->monitoring_model->get_history_feed($filterJenis, $search);

        $data = [
            'filterJenis'     => $filterJenis,
            'search'          => $search,
            'rows'            => $rows,
            'canManage'       => TRUE,
            'statusSmOptions' => ['BELUM_DIDISTRIBUSIKAN', 'DIDISTRIBUSIKAN', 'DITERIMA', 'DALAM_PROSES', 'MENUNGGU_VERIFIKASI', 'SELESAI', 'DITUTUP', 'DIBATALKAN'],
        ];

        $this->render('monitoring_riwayat', $data);
    }

    // Simpan hasil edit dari modal "Edit Catatan Riwayat"
    public function update_riwayat()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return;
        }
        if ($this->input->method() !== 'post') {
            redirect('monitoring/riwayat');
            return;
        }

        $jenis  = (string) $this->input->post('jenis_kode', TRUE);
        $id     = (int) $this->input->post('entry_id', TRUE);
        $isi    = trim((string) $this->input->post('isi_perkembangan'));
        $status = (string) $this->input->post('status_baru', TRUE);
        $waktu  = strtotime((string) $this->input->post('waktu_catat', TRUE));
        $batas  = trim((string) $this->input->post('batas_waktu', TRUE));

        $statusValid = ['BELUM_DIDISTRIBUSIKAN', 'DIDISTRIBUSIKAN', 'DITERIMA', 'DALAM_PROSES', 'MENUNGGU_VERIFIKASI', 'SELESAI', 'DITUTUP', 'DIBATALKAN'];

        if ($id <= 0 || $isi === ''
            || ($jenis !== 'SURAT_KELUAR' && !in_array($status, $statusValid, TRUE))
            || ($jenis !== 'DISPOSISI_TUJUAN' && !$waktu)) {
            show_error('Data riwayat belum lengkap atau tidak valid.', 400);
        }

        $this->load->model('Audit_log');
        $this->db->trans_begin();
        try {
            $hasil = $this->monitoring_model->edit_riwayat(
                $jenis,
                $id,
                $waktu ? date('Y-m-d H:i:s', $waktu) : NULL,
                $isi,
                $status,
                $batas !== '' ? $batas : NULL
            );

            if ($this->db->trans_status() === FALSE) {
                throw new RuntimeException('Gagal menyimpan ke database.');
            }
            $this->db->trans_commit();
        } catch (Exception $e) {
            $this->db->trans_rollback();
            show_error($e->getMessage(), 500);
        }

        $this->Audit_log->log($hasil['action'], $hasil['entity'], $id, $hasil['new'], $hasil['old']);

        // Kembali ke halaman riwayat dengan filter yang sama
        redirect('monitoring/riwayat?' . http_build_query([
            'jenis' => (string) $this->input->post('filter_jenis', TRUE),
            'q'     => (string) $this->input->post('filter_q', TRUE),
        ]));
    }

    private function _getSmTargets(string $q, string $filterStatus, int $filterUnit): array
    {
        $this->db->select("
            dt.id,
            dt.disposisi_id,
            dt.unit_id,
            dt.batas_waktu,
            dt.status AS status_target,
            dt.catatan AS catatan_target,
            d.tingkat_pemberi_arahan,
            sm.nomor_agenda,
            sm.nomor_surat,
            sm.perihal,
            u.unit_name,
            (SELECT COUNT(*) FROM monitoring_updates mu WHERE mu.disposisi_tujuan_id = dt.id) AS count_updates
        ", FALSE);
        $this->db->from('disposisi_tujuan dt');
        $this->db->join('disposisi d', 'd.id = dt.disposisi_id', 'inner');
        $this->db->join('surat_masuk sm', 'sm.id = d.surat_masuk_id', 'inner');
        $this->db->join('units u', 'u.id = dt.unit_id', 'left');

        if ($filterStatus !== '') {
            $this->db->where('dt.status', $filterStatus);
        }
        if ($filterUnit > 0) {
            $this->db->where('dt.unit_id', $filterUnit);
        }
        if ($q !== '') {
            $this->db->group_start()
                ->like('sm.nomor_agenda', $q)
                ->or_like('sm.nomor_surat', $q)
                ->or_like('sm.perihal', $q)
                ->or_like('u.unit_name', $q)
                ->or_like('d.tingkat_pemberi_arahan', $q)
                ->group_end();
        }

        $this->db->order_by('dt.id', 'DESC');
        return $this->db->get()->result_array();
    }

    private function _getSkList(string $q, string $filterStatus, int $filterUnit): array
    {
        $this->db->select("
            sk.id,
            sk.nomor_agenda,
            sk.nomor_surat,
            sk.nomor_nota_dinas,
            sk.tanggal_nota_dinas,
            sk.perihal,
            sk.status,
            sk.keterangan,
            u.unit_name AS nama_direktorat,
            (SELECT COUNT(*) FROM surat_keluar_status_histories h WHERE h.surat_keluar_id = sk.id) AS count_histories
        ", FALSE);
        $this->db->from('surat_keluar sk');
        $this->db->join('units u', 'u.id = sk.unit_pengolah_id', 'left');

        if ($filterStatus !== '') {
            $this->db->where('sk.status', $filterStatus);
        }
        if ($filterUnit > 0) {
            $this->db->where('sk.unit_pengolah_id', $filterUnit);
        }
        if ($q !== '') {
            $this->db->group_start()
                ->like('sk.nomor_agenda', $q)
                ->or_like('sk.nomor_surat', $q)
                ->or_like('sk.nomor_nota_dinas', $q)
                ->or_like('sk.perihal', $q)
                ->or_like('u.unit_name', $q)
                ->group_end();
        }

        $this->db->order_by('sk.id', 'DESC');
        return $this->db->get()->result_array();
    }
}