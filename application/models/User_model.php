<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 */
class User_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_roles(): array
    {
        return $this->db->query(
            "SELECT * FROM _roles ORDER BY id ASC"
        )->result_array();
    }

    public function find(int $id): ?array
    {
        if ($id <= 0) {
            return NULL;
        }
        $row = $this->db->query(
            "SELECT * FROM _users WHERE id = ? LIMIT 1",
            [$id]
        )->row_array();
        return $row ?: NULL;
    }

    public function get_role_ids(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }
        $rows = $this->db->query(
            "SELECT role_id FROM _user_roles WHERE user_id = ?",
            [$userId]
        )->result_array();
        return array_map(static fn(array $r): int => (int) $r['role_id'], $rows);
    }

    public function get_all(): array
    {
        return $this->db->query(
            "SELECT u.*,
                    un.unit_name,
                    COALESCE(ur_agg.role_codes, '') AS role_codes
             FROM _users u
             LEFT JOIN _units un ON un.id::text = u.unit_id::text
             LEFT JOIN (
                 SELECT ur.user_id::text AS uid_key,
                        STRING_AGG(DISTINCT r.role_code::text, ',') AS role_codes
                 FROM _user_roles ur
                 JOIN _roles r ON r.id::text = ur.role_id::text
                 GROUP BY ur.user_id::text
             ) ur_agg ON ur_agg.uid_key = u.id::text
             ORDER BY u.id DESC"
        )->result_array();
    }

    public function create(array $data, array $roleIds)
    {
        $this->db->trans_begin();

        $insertData = [
            'name'          => $data['name'],
            'username'      => $data['username'],
            'email'         => $data['email'] !== '' ? $data['email'] : NULL,
            'unit_id'       => $data['unit_id'],
            'password_hash' => $data['password_hash'],
            'is_active'     => '1',
        ];

        if ($this->db->insert('_users', $insertData) === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $newId = (int) $this->db->insert_id();
        if ($newId <= 0) {
            $row = $this->db->query(
                "SELECT id FROM _users WHERE username = ? ORDER BY id DESC LIMIT 1",
                [$data['username']]
            )->row_array();
            $newId = (int) ($row['id'] ?? 0);
        }

        if ($newId <= 0) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $this->_sync_roles($newId, $roleIds);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $this->db->trans_commit();
        return $newId;
    }

    public function update_user(int $userId, array $data, array $roleIds): bool
    {
        if ($userId <= 0) {
            return FALSE;
        }

        $this->db->trans_begin();

        $ok = $this->db->where('id', $userId)->update('_users', [
            'name'     => $data['name'],
            'username' => $data['username'],
            'email'    => $data['email'] !== '' ? $data['email'] : NULL,
            'unit_id'  => $data['unit_id'],
        ]);

        if ($ok === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $this->_sync_roles($userId, $roleIds);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $this->db->trans_commit();
        return TRUE;
    }

    public function toggle_active(int $userId): bool
    {
        $user = $this->find($userId);
        if (!$user) {
            return FALSE;
        }
        $current = (string) ($user['is_active'] ?? '1');
        $next    = in_array($current, ['1', 'true', 't', 'TRUE', 'Y', 'y'], TRUE) ? '0' : '1';
        return $this->db->where('id', $userId)->update('_users', ['is_active' => $next]) !== FALSE;
    }

    public function update_password(int $userId, string $passwordHash): bool
    {
        if ($userId <= 0 || $passwordHash === '') {
            return FALSE;
        }
        return $this->db->where('id', $userId)->update('_users', ['password_hash' => $passwordHash]) !== FALSE;
    }

    private function _sync_roles(int $userId, array $roleIds): void
    {
        $this->db->query("DELETE FROM _user_roles WHERE user_id::text = ?", [(string) $userId]);

        $cleanIds = [];
        foreach ($roleIds as $rid) {
            $id = (int) $rid;
            if ($id > 0 && !in_array($id, $cleanIds, TRUE)) {
                $cleanIds[] = $id;
            }
        }

        foreach ($cleanIds as $rid) {
            $this->db->insert('_user_roles', [
                'user_id' => $userId,
                'role_id' => $rid,
            ]);
        }
    }
}