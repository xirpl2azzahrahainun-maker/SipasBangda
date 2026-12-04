<?php
defined('BASEPATH') OR exit('No direct script access allowed');

<<<<<<< HEAD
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
=======

class Unit_model extends CI_Model {

    //level unit : master unit
    const LEVELS = ['ESELON_I', 'ESELON_II', 'INTERNAL', 'EKSTERNAL', 'LAINNYA'];

    // Urutan direktorat : surat keluar
    const URUTAN_DIREKTORAT = [
        'DITJEN_BANGDA', 'SETDIT', 'DIT_PEIPD', 'DIT_SUPD1',
        'DIT_SUPD2', 'DIT_SUPD3', 'DIT_SUPD4', 'DIT_FKKPD',
    ];

    // Urutan tujuan disposisi : lemar disposisi
    const URUTAN_DISPOSISI = [
        'BANGDA_SESDITJEN', 'KABAG_PERENCANAAN', 'KABAG_KEUANGAN', 'KOOR_PUU',
        'KABAG_UMUM', 'KABAG_LAINNYA',
        'BANGDA_PEIPD', 'BANGDA_SUPD 1', 'BANGDA_SUPD 2', 'BANGDA_SUPD 3', 'BANGDA_SUPD 4',
        'KASUBBAG_TU_PEIPD', 'KASUBBAG_TU_SUPD1', 'KASUBBAG_TU_SUPD2',
        'KASUBBAG_TU_SUPD3', 'KASUBBAG_TU_SUPD4',
    ];

    // ---------- Halaman Master Unit ----------

    //pilihan unit  : master unit
    public function get_parent_options() {
        return $this->db->select('id, unit_name')
            ->where('is_active', 1)
            ->order_by('unit_name')
            ->get('units')->result_array();
    }

    //daftar semua unit + nama induknya
    public function get_all_with_parent() {
        return $this->db->select('u.*, p.unit_name AS parent_name')
            ->from('units u')
            ->join('units p', 'p.id = u.parent_id', 'left')
            ->order_by('u.level_unit')
            ->order_by('u.unit_name')
            ->get()->result_array();
    }

    //  tambah unit. Return id baru, atau FALSE misal nya dia gagal
    // (misalnya kode unit sudah dipakai)
    public function create($code, $name, $level, $parent_id = 0) {
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;          

        $ok = $this->db->insert('units', [
            'parent_id'  => $parent_id ? (int)$parent_id : NULL,
            'unit_code'  => $code,
            'unit_name'  => $name,
            'level_unit' => $level,
            'is_active'  => 1,
        ]);

        $this->db->db_debug = $debug;
        return $ok ? (int)$this->db->insert_id() : FALSE;
    }

    // ---------- Pencarian ----------

    // lembar_disposisi & setup atmin
    public function find_id_by_code($code) {
        $row = $this->db->select('id')->where('unit_code', $code)->get('units')->row_array();
        return $row ? (int)$row['id'] : 0;
    }

    // surat_keluar
    public function find_eselon($id) {
        return $this->db->select('id, unit_code, unit_name')
            ->where('id', (int)$id)
            ->where_in('level_unit', ['ESELON_I', 'ESELON_II'])
            ->where('is_active', 1)
            ->get('units')->row_array();
    }

    // ---------- Daftar untuk dropdown ----------

    // laporan.php:31, semua unit aktif
    public function get_active_options() {
        return $this->db->select('id, unit_name, level_unit')
            ->where('is_active', 1)
            ->order_by('level_unit')
            ->order_by('unit_name')
            ->get('units')->result_array();
    }

    // unit Eselon I/II aktif
    public function get_eselon_options() {
        return $this->db->select('id, unit_name, level_unit')
            ->where_in('level_unit', ['ESELON_I', 'ESELON_II'])
            ->where('is_active', 1)
            ->order_by('level_unit')
            ->order_by('unit_name')
            ->get('units')->result_array();
    }

    // semua unit (termasuk yang nonaktif)
    public function get_all_options() {
        return $this->db->select('id, unit_name, unit_code')
            ->order_by('unit_name', 'ASC')
            ->get('units')->result_array();
    }

    // surat_keluar.php:59 dan surat_keluar_edit.php:173, filter Direktorat
    public function get_direktorat_options() {
        $this->db->select('id, unit_code, unit_name, level_unit')
            ->where_in('level_unit', ['ESELON_I', 'ESELON_II'])
            ->where('is_active', 1);
        // Meniru FIELD() MySQL: kode yang tidak ada di daftar dianggap 0, jadi tampil paling awal
        $this->order_by_codes(self::URUTAN_DIREKTORAT, TRUE);
        return $this->db->order_by('unit_name', 'ASC')->get('units')->result_array();
    }

    // unit tujuan disposisi : lembar_disposisi
    public function get_active_ordered() {
        $this->db->select('id, unit_code, unit_name, level_unit')
            ->where('is_active', 1);
        // Kode yang tidak ada di daftar tampil paling akhir
        $this->order_by_codes(self::URUTAN_DISPOSISI, FALSE);
        return $this->db->order_by('unit_name', 'ASC')->get('units')->result_array();
    }

    // ---------- Penyiapan data ----------

    // lembar_disposisi.php:48, pengganti INSERT IGNORE (tidak error kalau sudah ada)
    public function ensure_exists($code, $name, $parent_id = NULL, $level = 'INTERNAL') {
        return $this->db->query(
            'INSERT INTO units (parent_id, unit_code, unit_name, level_unit, is_active)
             VALUES (?, ?, ?, ?, 1)
             ON CONFLICT (unit_code) DO NOTHING',
            [$parent_id ?: NULL, $code, $name, $level]
        );
    }

    // ---------- Pembantu internal ----------

    // Pengganti FIELD(unit_code, 'a','b',...) milik MySQL
    private function order_by_codes(array $codes, $unlisted_first) {
        $list = implode(',', array_map([$this->db, 'escape'], $codes));
        $pos  = "array_position(ARRAY[{$list}]::text[], unit_code::text)";
        $expr = $unlisted_first ? "COALESCE({$pos}, 0)" : "{$pos} ASC NULLS LAST";
        $this->db->order_by($expr, '', FALSE);
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
    }
}