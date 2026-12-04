<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 */
class Unit_model extends CI_Model
{
    private const TBL_UNITS = '_units';

    // level unit : master unit
    public const LEVELS = ['ESELON_I', 'ESELON_II', 'INTERNAL', 'EKSTERNAL', 'LAINNYA'];

    // Urutan direktorat : surat keluar
    public const URUTAN_DIREKTORAT = [
        'DITJEN_BANGDA', 'SETDIT', 'DIT_PEIPD', 'DIT_SUPD1',
        'DIT_SUPD2', 'DIT_SUPD3', 'DIT_SUPD4', 'DIT_FKKPD',
    ];

    // Urutan tujuan disposisi : lembar disposisi
    public const URUTAN_DISPOSISI = [
        'BANGDA_SESDITJEN', 'KABAG_PERENCANAAN', 'KABAG_KEUANGAN', 'KOOR_PUU',
        'KABAG_UMUM', 'KABAG_LAINNYA',
        'BANGDA_PEIPD', 'BANGDA_SUPD 1', 'BANGDA_SUPD 2', 'BANGDA_SUPD 3', 'BANGDA_SUPD 4',
        'KASUBBAG_TU_PEIPD', 'KASUBBAG_TU_SUPD1', 'KASUBBAG_TU_SUPD2',
        'KASUBBAG_TU_SUPD3', 'KASUBBAG_TU_SUPD4',
    ];

    // ---------- Halaman Master Unit ----------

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

    // pilihan unit : master unit
    public function get_parent_options()
    {
        return $this->db->select('id, unit_name')
            ->where('is_active', 1)
            ->order_by('unit_name')
            ->get(self::TBL_UNITS)
            ->result_array();
    }

    // daftar semua unit + nama induknya
    public function get_all_with_parent()
    {
        return $this->db->select('u.*, p.unit_name AS parent_name')
            ->from(self::TBL_UNITS . ' u')
            ->join(self::TBL_UNITS . ' p', 'p.id = u.parent_id', 'left')
            ->order_by('u.level_unit')
            ->order_by('u.unit_name')
            ->get()
            ->result_array();
    }

    // tambah unit. Mendukung pemanggilan array (seperti blok atas) maupun argumen terpisah (seperti blok bawah).
    public function create($codeOrData, $name = '', $level = '', $parent_id = 0)
    {
        if (is_array($codeOrData)) {
            $data   = $codeOrData;
            $code   = strtoupper(trim((string) ($data['unit_code'] ?? '')));
            $name   = trim((string) ($data['unit_name'] ?? ''));
            $level  = strtoupper(trim((string) ($data['level_unit'] ?? '')));
            $parent = !empty($data['parent_id']) ? (int) $data['parent_id'] : NULL;
        } else {
            $code   = strtoupper(trim((string) $codeOrData));
            $name   = trim((string) $name);
            $level  = strtoupper(trim((string) $level));
            $parent = $parent_id ? (int) $parent_id : NULL;
        }

        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;

        $ok = $this->db->insert(self::TBL_UNITS, [
            'parent_id'  => $parent,
            'unit_code'  => $code,
            'unit_name'  => $name,
            'level_unit' => $level,
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->db->db_debug = $debug;
        return $ok ? (int) $this->db->insert_id() : FALSE;
    }

    // ---------- Pencarian ----------

    // lembar_disposisi & setup admin
    public function find_id_by_code($code)
    {
        $row = $this->db->select('id')
            ->where('unit_code', $code)
            ->get(self::TBL_UNITS)
            ->row_array();
        return $row ? (int) $row['id'] : 0;
    }

    // surat_keluar
    public function find_eselon($id)
    {
        return $this->db->select('id, unit_code, unit_name')
            ->where('id', (int) $id)
            ->where_in('level_unit', ['ESELON_I', 'ESELON_II'])
            ->where('is_active', 1)
            ->get(self::TBL_UNITS)
            ->row_array();
    }

    // ---------- Daftar untuk dropdown ----------

    // laporan.php, semua unit aktif
    public function get_active_options()
    {
        return $this->db->select('id, unit_name, level_unit')
            ->where('is_active', 1)
            ->order_by('level_unit')
            ->order_by('unit_name')
            ->get(self::TBL_UNITS)
            ->result_array();
    }

    // unit Eselon I/II aktif
    public function get_eselon_options()
    {
        return $this->db->select('id, unit_name, level_unit')
            ->where_in('level_unit', ['ESELON_I', 'ESELON_II'])
            ->where('is_active', 1)
            ->order_by('level_unit')
            ->order_by('unit_name')
            ->get(self::TBL_UNITS)
            ->result_array();
    }

    // semua unit (termasuk yang nonaktif)
    public function get_all_options()
    {
        return $this->db->select('id, unit_name, unit_code')
            ->order_by('unit_name', 'ASC')
            ->get(self::TBL_UNITS)
            ->result_array();
    }

    // surat_keluar & surat_keluar_edit, filter Direktorat
    public function get_direktorat_options()
    {
        $this->db->select('id, unit_code, unit_name, level_unit')
            ->where_in('level_unit', ['ESELON_I', 'ESELON_II'])
            ->where('is_active', 1);
        $this->order_by_codes(self::URUTAN_DIREKTORAT, TRUE);
        return $this->db->order_by('unit_name', 'ASC')
            ->get(self::TBL_UNITS)
            ->result_array();
    }

    // unit tujuan disposisi : lembar_disposisi
    public function get_active_ordered()
    {
        $this->db->select('id, unit_code, unit_name, level_unit')
            ->where('is_active', 1);
        $this->order_by_codes(self::URUTAN_DISPOSISI, FALSE);
        return $this->db->order_by('unit_name', 'ASC')
            ->get(self::TBL_UNITS)
            ->result_array();
    }

    // ---------- Penyiapan data ----------

    // lembar_disposisi, pengganti INSERT IGNORE (tidak error kalau sudah ada)
    public function ensure_exists($code, $name, $parent_id = NULL, $level = 'INTERNAL')
    {
        $tbl = self::TBL_UNITS;
        return $this->db->query(
            "INSERT INTO {$tbl} (parent_id, unit_code, unit_name, level_unit, is_active, created_at)
             VALUES (?, ?, ?, ?, 1, ?)
             ON CONFLICT (unit_code) DO NOTHING",
            [$parent_id ?: NULL, $code, $name, $level, date('Y-m-d H:i:s')]
        );
    }

    // ---------- Pembantu internal ----------

    // Pengganti FIELD(unit_code, 'a','b',...) milik MySQL
    private function order_by_codes(array $codes, $unlisted_first)
    {
        $list = implode(',', array_map([$this->db, 'escape'], $codes));
        $pos  = "array_position(ARRAY[{$list}]::text[], unit_code::text)";
        $expr = $unlisted_first ? "COALESCE({$pos}, 0)" : "{$pos} ASC NULLS LAST";
        $this->db->order_by($expr, '', FALSE);
    }
}