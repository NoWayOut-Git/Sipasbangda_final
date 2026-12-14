<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Input                                  $input
 * @property CI_Session                                $session
 */
class Audit_log extends CI_Model
{
    private string $table = '_audit_logs';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function _table_exists(): bool
    {
        $row = $this->db->query(
            "SELECT to_regclass(?) AS reg",
            ['public.' . $this->table]
        )->row_array();
        return !empty($row['reg']);
    }

    public function log(string $action, string $entityType, $entityId = NULL, $newValues = NULL, $oldValues = NULL): void
    {
        if (!$this->_table_exists()) {
            return;
        }

        $userId = (int) ($this->session->userdata('user_id') ?? 0);
        if ($userId <= 0 && isset($_SESSION['user']['id'])) {
            $userId = (int) $_SESSION['user']['id'];
        }

        $this->db->insert($this->table, [
            'user_id'     => $userId > 0 ? $userId : NULL,
            'action'      => strtoupper(trim($action)),
            'entity_type' => trim($entityType),
            'entity_id'   => $entityId !== NULL && $entityId !== '' ? (string) $entityId : NULL,
            'old_values'  => is_array($oldValues) ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : $oldValues,
            'new_values'  => is_array($newValues) ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : $newValues,
            'ip_address'  => (string) ($this->input->ip_address() ?? ''),
            'user_agent'  => substr((string) ($this->input->user_agent() ?? ''), 0, 255),
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    private function _build_where(array $filters, array &$params): string
    {
        $where = [];

        $startDate = trim((string) ($filters['start_date'] ?? ''));
        $endDate   = trim((string) ($filters['end_date'] ?? ''));
        $userId    = (int) ($filters['user_id'] ?? 0);
        $action    = strtoupper(trim((string) ($filters['action_type'] ?? '')));
        $entity    = trim((string) ($filters['entity_type'] ?? ''));
        $q         = trim((string) ($filters['q'] ?? ''));

        if ($startDate !== '') {
            $where[] = "a.created_at::date >= ?::date";
            $params[] = $startDate;
        }
        if ($endDate !== '') {
            $where[] = "a.created_at::date <= ?::date";
            $params[] = $endDate;
        }
        if ($userId > 0) {
            $where[] = "a.user_id::text = ?";
            $params[] = (string) $userId;
        }
        if ($action !== '') {
            $where[] = "UPPER(COALESCE(a.action::text, '')) = ?";
            $params[] = $action;
        }
        if ($entity !== '') {
            $where[] = "LOWER(COALESCE(a.entity_type::text, '')) = LOWER(?)";
            $params[] = $entity;
        }
        if ($q !== '') {
            $like = '%' . $q . '%';
            $where[] = "(
                COALESCE(a.ip_address::text, '') ILIKE ?
                OR COALESCE(a.entity_id::text, '') ILIKE ?
                OR COALESCE(a.action::text, '') ILIKE ?
                OR COALESCE(a.entity_type::text, '') ILIKE ?
                OR COALESCE(a.old_values::text, '') ILIKE ?
                OR COALESCE(a.new_values::text, '') ILIKE ?
                OR COALESCE(u.name::text, '') ILIKE ?
                OR COALESCE(u.username::text, '') ILIKE ?
            )";
            array_push($params, $like, $like, $like, $like, $like, $like, $like, $like);
        }

        return empty($where) ? '' : (' WHERE ' . implode(' AND ', $where));
    }

    public function get_logs(array $filters, int $limit = 300): array
    {
        if (!$this->_table_exists()) {
            return [];
        }

        $params = [];
        $whereSql = $this->_build_where($filters, $params);
        $params[] = max(1, min(1000, $limit));

        return $this->db->query(
            "SELECT a.*, u.name, u.username
             FROM {$this->table} a
             LEFT JOIN _users u ON u.id::text = a.user_id::text
             {$whereSql}
             ORDER BY a.created_at DESC, a.id DESC
             LIMIT ?",
            $params
        )->result_array();
    }

    public function get_kpi(array $filters): array
    {
        $default = [
            'total'           => 0,
            'data_changes'    => 0,
            'auth_events'     => 0,
            'security_alerts' => 0,
        ];

        if (!$this->_table_exists()) {
            return $default;
        }

        $params = [];
        $whereSql = $this->_build_where($filters, $params);

        $row = $this->db->query(
            "SELECT
                COUNT(*) AS total,
                COUNT(*) FILTER (WHERE UPPER(COALESCE(a.action::text, '')) IN ('CREATE', 'UPDATE', 'DELETE', 'VERIFIKASI', 'SETUJUI', 'PERIKSA', 'REVISI', 'TOLAK', 'DIBATALKAN')) AS data_changes,
                COUNT(*) FILTER (WHERE UPPER(COALESCE(a.action::text, '')) IN ('LOGIN_SUCCESS', 'LOGIN_FAILED', 'LOGOUT')) AS auth_events,
                COUNT(*) FILTER (WHERE UPPER(COALESCE(a.action::text, '')) IN ('LOGIN_FAILED', 'RESET_PASSWORD', 'TOGGLE_STATUS')) AS security_alerts
             FROM {$this->table} a
             LEFT JOIN _users u ON u.id::text = a.user_id::text
             {$whereSql}",
            $params ?: FALSE
        )->row_array();

        return [
            'total'           => (int) ($row['total'] ?? 0),
            'data_changes'    => (int) ($row['data_changes'] ?? 0),
            'auth_events'     => (int) ($row['auth_events'] ?? 0),
            'security_alerts' => (int) ($row['security_alerts'] ?? 0),
        ];
    }

    public function get_users(): array
    {
        $row = $this->db->query("SELECT to_regclass('public._users') AS reg")->row_array();
        if (empty($row['reg'])) {
            return [];
        }

        return $this->db->query(
            "SELECT id, name, username
             FROM _users
             ORDER BY name ASC, id ASC"
        )->result_array();
    }
}