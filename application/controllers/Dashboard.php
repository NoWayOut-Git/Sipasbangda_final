<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Loader $load
 * @property CI_Session $session
 */
class Dashboard extends MY_Controller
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
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return;
        }

        $totalSuratMasuk  = (int) $this->db->count_all('_surat_masuk');
        $totalSuratKeluar = (int) $this->db->count_all('_surat_keluar');
        $totalDisposisi   = (int) $this->db->count_all('_disposisi');
        $totalUsers       = (int) $this->db->count_all('_users');

        $disposisiAktif = (int) $this->db
            ->where_not_in('status', ['SELESAI', 'DITUTUP', 'DIBATALKAN'])
            ->count_all_results('_disposisi_tujuan');

        $suratMasukTerbaru = $this->db
            ->select('id, nomor_agenda, nomor_surat, tanggal_terima, asal_nama, perihal, sifat_surat, status')
            ->from('_surat_masuk')
            ->order_by('id', 'DESC')
            ->limit(5)
            ->get()
            ->result_array();

        $suratKeluarTerbaru = $this->db
            ->select('id, nomor_agenda, nomor_surat, nomor_nota_dinas, tanggal_nota_dinas, perihal, status')
            ->from('_surat_keluar')
            ->order_by('id', 'DESC')
            ->limit(5)
            ->get()
            ->result_array();

        $data = [
            'currentUser'         => [
                'id'       => (int) $this->session->userdata('user_id'),
                'unit_id'  => (int) $this->session->userdata('unit_id'),
                'username' => (string) $this->session->userdata('username'),
                'name'     => (string) $this->session->userdata('name'),
                'email'    => (string) $this->session->userdata('email'),
            ],
            'stats'               => [
                'surat_masuk'     => $totalSuratMasuk,
                'surat_keluar'    => $totalSuratKeluar,
                'disposisi'       => $totalDisposisi,
                'disposisi_aktif' => $disposisiAktif,
                'users'           => $totalUsers,
            ],
            'totalSuratMasuk'     => $totalSuratMasuk,
            'totalSuratKeluar'    => $totalSuratKeluar,
            'totalDisposisi'      => $totalDisposisi,
            'disposisiAktif'      => $disposisiAktif,
            'totalUsers'          => $totalUsers,
            'suratMasukTerbaru'   => $suratMasukTerbaru,
            'suratKeluarTerbaru'  => $suratKeluarTerbaru,
        ];

        $this->render('index', $data);
    }
}