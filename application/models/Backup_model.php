<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 */
class Backup_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_backup_dir(): string
    {
        $dir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'backups';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, TRUE);
        }
        return $dir;
    }

    public function get_backup_files(): array
    {
        $dir = $this->get_backup_dir();
        if (!is_dir($dir)) {
            return [];
        }

        $items = [];
        foreach (glob($dir . DIRECTORY_SEPARATOR . 'backup_sipasbangda_*.sql') ?: [] as $path) {
            if (!is_file($path)) {
                continue;
            }
            $sizeBytes = (int) filesize($path);
            $mtime     = (int) filemtime($path);
            $items[]   = [
                'filename'   => basename($path),
                'path'       => $path,
                'date'       => date('d-m-Y H:i:s', $mtime),
                'mtime'      => $mtime,
                'size_bytes' => $sizeBytes,
                'size_human' => $this->format_bytes($sizeBytes),
                'sha256'     => (string) hash_file('sha256', $path),
            ];
        }

        usort($items, static fn(array $a, array $b): int => $b['mtime'] <=> $a['mtime']);
        return $items;
    }

    public function format_bytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $pow   = min((int) floor(log($bytes, 1024)), count($units) - 1);
        $val   = $bytes / (1024 ** $pow);
        return number_format($val, $pow === 0 ? 0 : 2, ',', '.') . ' ' . $units[$pow];
    }

    public function create_database_backup(string $note = ''): array
    {
        $started = microtime(TRUE);
        $dir     = $this->get_backup_dir();
        $filename = 'backup_sipasbangda_' . date('Ymd_His') . '.sql';
        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;

        $tables = $this->db->query(
            "SELECT tablename
             FROM pg_tables
             WHERE schemaname = 'public'
             ORDER BY tablename ASC"
        )->result_array();

        $lines = [
            '-- SIPAS-BANGDA PostgreSQL Backup',
            '-- Generated at: ' . date('Y-m-d H:i:s'),
            '-- Note: ' . str_replace(["\r", "\n"], ' ', $note),
            'SET statement_timeout = 0;',
            'SET client_encoding = \'UTF8\';',
            '',
        ];

        $totalRows = 0;

        foreach ($tables as $t) {
            $tbl = (string) ($t['tablename'] ?? '');
            if ($tbl === '' || !preg_match('/^[a-zA-Z0-9_]+$/', $tbl)) {
                continue;
            }

            $qTbl = '"' . str_replace('"', '""', $tbl) . '"';
            $rows = $this->db->query("SELECT * FROM {$qTbl}")->result_array();
            $lines[] = "-- Table: {$tbl} (" . count($rows) . " rows)";

            foreach ($rows as $row) {
                $cols = [];
                $vals = [];
                foreach ($row as $col => $val) {
                    $cols[] = '"' . str_replace('"', '""', (string) $col) . '"';
                    if ($val === NULL) {
                        $vals[] = 'NULL';
                    } elseif (is_bool($val)) {
                        $vals[] = $val ? 'TRUE' : 'FALSE';
                    } elseif (is_int($val) || is_float($val)) {
                        $vals[] = (string) $val;
                    } else {
                        $vals[] = $this->db->escape((string) $val);
                    }
                }
                $lines[] = "INSERT INTO {$qTbl} (" . implode(', ', $cols) . ') VALUES (' . implode(', ', $vals) . ');';
                $totalRows++;
            }
            $lines[] = '';
        }

        $sqlContent = implode("\n", $lines);
        if (file_put_contents($fullPath, $sqlContent) === FALSE) {
            throw new RuntimeException('Gagal menulis berkas cadangan ke server.');
        }

        $sizeBytes = (int) filesize($fullPath);
        $duration  = number_format(microtime(TRUE) - $started, 2);

        return [
            'filename'     => $filename,
            'path'         => $fullPath,
            'size_bytes'   => $sizeBytes,
            'size_human'   => $this->format_bytes($sizeBytes),
            'tables_count' => count($tables),
            'rows_count'   => $totalRows,
            'duration'     => $duration,
            'sha256'       => (string) hash_file('sha256', $fullPath),
        ];
    }

    public function restore_database_backup(string $sqlPath): array
    {
        if (!is_file($sqlPath) || !is_readable($sqlPath)) {
            throw new RuntimeException('Berkas SQL tidak dapat dibaca.');
        }

        $started = microtime(TRUE);
        $rawSql  = (string) file_get_contents($sqlPath);
        if (trim($rawSql) === '') {
            throw new RuntimeException('Berkas SQL kosong.');
        }

        $statements = $this->_split_sql_statements($rawSql);
        if (empty($statements)) {
            throw new RuntimeException('Tidak ada statement SQL valid yang ditemukan.');
        }

        $this->db->trans_begin();
        $executed = 0;

        try {
            foreach ($statements as $stmt) {
                $trimmed = trim($stmt);
                if ($trimmed === '') {
                    continue;
                }
                $res = $this->db->query($trimmed);
                if ($res === FALSE) {
                    $err = $this->db->error();
                    throw new RuntimeException('Gagal menjalankan query restore: ' . ($err['message'] ?? 'kesalahan database'));
                }
                $executed++;
            }

            if ($this->db->trans_status() === FALSE) {
                throw new RuntimeException('Transaksi pemulihan database gagal.');
            }

            $this->db->trans_commit();
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            throw $e;
        }

        return [
            'filename'      => basename($sqlPath),
            'queries_count' => $executed,
            'duration'      => number_format(microtime(TRUE) - $started, 2),
        ];
    }

    public function delete_backup_file(string $filename): bool
    {
        $clean = basename($filename);
        if (!str_starts_with($clean, 'backup_sipasbangda_') || !str_ends_with($clean, '.sql')) {
            return FALSE;
        }
        $path = $this->get_backup_dir() . DIRECTORY_SEPARATOR . $clean;
        return is_file($path) ? @unlink($path) : FALSE;
    }

    private function _split_sql_statements(string $sql): array
    {
        $statements = [];
        $current    = '';
        $inString   = FALSE;
        $len        = strlen($sql);

        for ($i = 0; $i < $len; $i++) {
            $ch   = $sql[$i];
            $next = ($i + 1 < $len) ? $sql[$i + 1] : '';

            if (!$inString && $ch === '-' && $next === '-') {
                while ($i < $len && $sql[$i] !== "\n") {
                    $i++;
                }
                continue;
            }

            if ($ch === "'") {
                $current .= $ch;
                if ($inString && $next === "'") {
                    $current .= $next;
                    $i++;
                } else {
                    $inString = !$inString;
                }
                continue;
            }

            if (!$inString && $ch === ';') {
                $statements[] = $current;
                $current = '';
                continue;
            }

            $current .= $ch;
        }

        if (trim($current) !== '') {
            $statements[] = $current;
        }

        return $statements;
    }
}