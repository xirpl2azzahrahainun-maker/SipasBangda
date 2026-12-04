<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 */
class Unit_model extends CI_Model
{
    private const TBL_UNITS = '_units';

    public function get_all(): array
    {
        $tbl = self::TBL_UNITS;
        return $this->db->query(
            "SELECT u.*, p.unit_name AS parent_name
             FROM {$tbl} u
             LEFT JOIN {$tbl} p ON p.id = u.parent_id
             ORDER BY u.level_unit ASC, u.unit_name ASC"
        )->result_array();
    }

    public function get_parents(): array
    {
        return $this->db->select('id, unit_code, unit_name, level_unit')
            ->where('is_active', 1)
            ->order_by('unit_name', 'ASC')
            ->get(self::TBL_UNITS)
            ->result_array();
    }

    public function create(array $data)
    {
        $ok = $this->db->insert(self::TBL_UNITS, [
            'unit_code'  => strtoupper(trim((string) $data['unit_code'])),
            'unit_name'  => trim((string) $data['unit_name']),
            'level_unit' => strtoupper(trim((string) $data['level_unit'])),
            'parent_id'  => !empty($data['parent_id']) ? (int) $data['parent_id'] : NULL,
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        return $ok ? (int) $this->db->insert_id() : FALSE;
    }
}