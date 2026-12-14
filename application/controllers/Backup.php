<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Input                                  $input
 * @property CI_Loader                                 $load
 * @property CI_Session                                $session
 * @property Backup_model                              $Backup_model
 * @property Audit_log                                 $Audit_log
 */
class Backup extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Backup_model');
        if (file_exists(APPPATH . 'models/Audit_log.php')) {
            $this->load->model('Audit_log');
        }
    }

    private function _require_login(): bool
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return FALSE;
        }
        return TRUE;
    }

    private function _log_audit(string $action, string $entity, $id, array $newData = []): void
    {
        if (!isset($this->Audit_log) || !method_exists($this->Audit_log, 'log')) {
            return;
        }

        $row = $this->db->query(
            "SELECT to_regclass(?) AS reg",
            ['public.audit_logs']
        )->row_array();

        if (empty($row['reg'])) {
            return;
        }

        try {
            $this->Audit_log->log($action, $entity, $id, $newData);
        } catch (Throwable $e) {
            // Lewati pencatatan audit jika struktur tabel audit_logs berbeda
        }
    }

    public function index()
    {
        if (!$this->_require_login()) {
            return;
        }

        if ($this->input->get('action', TRUE) === 'download') {
            $this->_download_file((string) $this->input->get('file', TRUE));
            return;
        }

        $error = '';

        if (strtoupper($this->input->method()) === 'POST') {
            $action = (string) $this->input->post('action', TRUE);

            try {
                if ($action === 'create_backup') {
                    $note = trim((string) $this->input->post('note', TRUE));
                    $res  = $this->Backup_model->create_database_backup($note ?: 'Pencadangan manual oleh Super Admin');
                    $this->_log_audit('CREATE_BACKUP', 'system_backup', NULL, ['filename' => $res['filename'], 'size_bytes' => $res['size_bytes']]);
                    $this->session->set_flashdata('success', sprintf(
                        'Cadangan database berhasil dibuat: %s (%s, %d tabel, %d baris).',
                        $res['filename'],
                        $res['size_human'],
                        $res['tables_count'],
                        $res['rows_count']
                    ));
                    redirect('backup');
                    return;
                }

                if ($action === 'restore_server') {
                    $filename = basename(trim((string) $this->input->post('filename', TRUE)));
                    $filePath = $this->Backup_model->get_backup_dir() . DIRECTORY_SEPARATOR . $filename;
                    if (!is_file($filePath)) {
                        throw new RuntimeException('Berkas cadangan tidak ditemukan di server.');
                    }

                    $res = $this->Backup_model->restore_database_backup($filePath);
                    $this->_log_audit('RESTORE_BACKUP', 'system_backup', NULL, ['filename' => $res['filename'], 'queries' => $res['queries_count']]);
                    $this->session->set_flashdata('success', sprintf(
                        'Pemulihan database berhasil dari %s (%d query dieksekusi dalam %s detik).',
                        $res['filename'],
                        $res['queries_count'],
                        $res['duration']
                    ));
                    redirect('backup');
                    return;
                }

                if ($action === 'upload_restore') {
                    $file = $_FILES['sql_file'] ?? NULL;
                    if (!is_array($file) || !isset($file['error']) || (int) $file['error'] !== UPLOAD_ERR_OK) {
                        throw new RuntimeException('Unggah berkas gagal. Periksa kembali berkas SQL Anda.');
                    }

                    $original = (string) ($file['name'] ?? '');
                    if (strtolower(pathinfo($original, PATHINFO_EXTENSION)) !== 'sql') {
                        throw new RuntimeException('Format berkas tidak valid. Hanya berkas .sql yang diizinkan.');
                    }

                    $res = $this->Backup_model->restore_database_backup((string) $file['tmp_name']);
                    $this->_log_audit('UPLOAD_RESTORE_BACKUP', 'system_backup', NULL, ['filename' => $original, 'queries' => $res['queries_count']]);
                    $this->session->set_flashdata('success', sprintf(
                        'Pemulihan database dari berkas unggahan "%s" berhasil (%d query dieksekusi dalam %s detik).',
                        $original,
                        $res['queries_count'],
                        $res['duration']
                    ));
                    redirect('backup');
                    return;
                }

                if ($action === 'delete_backup') {
                    $filename = basename(trim((string) $this->input->post('filename', TRUE)));
                    if ($this->Backup_model->delete_backup_file($filename)) {
                        $this->_log_audit('DELETE_BACKUP', 'system_backup', NULL, ['filename' => $filename]);
                        $this->session->set_flashdata('success', 'Berkas cadangan "' . $filename . '" berhasil dihapus.');
                        redirect('backup');
                        return;
                    }
                    throw new RuntimeException('Gagal menghapus berkas cadangan.');
                }
            } catch (Throwable $e) {
                $error = $e->getMessage();
            }
        }

        $backupFiles    = $this->Backup_model->get_backup_files();
        $totalSize      = (int) array_sum(array_column($backupFiles, 'size_bytes'));
        $lastBackupDate = !empty($backupFiles) ? (string) $backupFiles[0]['date'] : 'Belum pernah ada cadangan';

        $this->render('backup', [
            'notice'         => (string) ($this->session->flashdata('success') ?: ''),
            'error'          => $error,
            'backupFiles'    => $backupFiles,
            'totalSizeHuman' => $this->Backup_model->format_bytes($totalSize),
            'lastBackupDate' => $lastBackupDate,
        ]);
    }

    private function _download_file(string $rawName): void
    {
        $filename = basename(trim($rawName));
        if (!str_starts_with($filename, 'backup_sipasbangda_') || !str_ends_with($filename, '.sql')) {
            show_error('Nama berkas tidak valid.', 400);
            return;
        }

        $path = $this->Backup_model->get_backup_dir() . DIRECTORY_SEPARATOR . $filename;
        if (!is_file($path)) {
            show_error('Berkas cadangan tidak ditemukan.', 404);
            return;
        }

        $this->_log_audit('DOWNLOAD_BACKUP', 'system_backup', NULL, [
            'filename' => $filename,
            'size'     => (int) filesize($path),
        ]);

        header('Content-Type: application/sql; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: private, no-store, max-age=0');
        readfile($path);
        exit;
    }
}