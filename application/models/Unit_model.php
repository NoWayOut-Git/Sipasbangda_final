<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 */
class Unit_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_parents(): array
    {
        return $this->db->query(
            "SELECT *
             FROM _units
             WHERE is_active::text IN ('1', 'true', 't', 'TRUE', 'Y', 'y')
               AND COALESCE(level_unit::text, '') IN ('ESELON_I', 'ESELON_II', 'SETDITJEN', 'DIRJEN')
             ORDER BY unit_name ASC, id ASC"
        )->result_array();
    }

    public function get_all(): array
    {
        return $this->db->query(
            "SELECT *
             FROM _units
             ORDER BY id ASC"
        )->result_array();
    }

    public function find(int $id): ?array
    {
        if ($id <= 0) {
            return NULL;
        }
        $row = $this->db->query(
            "SELECT * FROM _units WHERE id = ? LIMIT 1",
            [$id]
        )->row_array();
        return $row ?: NULL;
    }

    public function create(array $data)
    {
        $insertData = [
            'unit_code'  => $data['unit_code'] ?? '',
            'unit_name'  => $data['unit_name'] ?? '',
            'level_unit' => $data['level_unit'] ?? '',
            'is_active'  => isset($data['is_active']) ? (string) $data['is_active'] : '1',
        ];
        if (array_key_exists('parent_id', $data)) {
            $insertData['parent_id'] = $data['parent_id'];
        }

        if ($this->db->insert('_units', $insertData) === FALSE) {
            return FALSE;
        }

        $newId = (int) $this->db->insert_id();
        if ($newId > 0) {
            return $newId;
        }

        $row = $this->db->query(
            "SELECT id FROM _units WHERE unit_code = ? ORDER BY id DESC LIMIT 1",
            [$insertData['unit_code']]
        )->row_array();
        return (int) ($row['id'] ?? 0);
    }

    public function update_unit(int $id, array $data): bool
    {
        if ($id <= 0) {
            return FALSE;
        }

        $updateData = [
            'unit_code'  => $data['unit_code'] ?? '',
            'unit_name'  => $data['unit_name'] ?? '',
            'level_unit' => $data['level_unit'] ?? '',
        ];
        if (array_key_exists('parent_id', $data)) {
            $updateData['parent_id'] = $data['parent_id'];
        }
        if (array_key_exists('is_active', $data)) {
            $updateData['is_active'] = (string) $data['is_active'];
        }

        return $this->db->where('id', $id)->update('_units', $updateData) !== FALSE;
    }

    public function toggle_active(int $id): bool
    {
        $unit = $this->find($id);
        if (!$unit) {
            return FALSE;
        }
        $current = (string) ($unit['is_active'] ?? '1');
        $next    = in_array($current, ['1', 'true', 't', 'TRUE', 'Y', 'y'], TRUE) ? '0' : '1';
        return $this->db->where('id', $id)->update('_units', ['is_active' => $next]) !== FALSE;
    }
}