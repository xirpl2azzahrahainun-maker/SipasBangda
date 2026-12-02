<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    // Cari user untuk login (username ATAU email), belum dihapus
    public function get_for_login($identity) {
        return $this->db
            ->select('id, unit_id, name, username, email, password, is_active, deleted_at')
            ->group_start()
                ->where('LOWER(username)', strtolower($identity))
                ->or_where('LOWER(email)', strtolower($identity))
            ->group_end()
            ->limit(1)
            ->get('users')
            ->row_array();
    }

    // Daftar kode role milik user (SUPER_ADMIN, dst.)
    public function get_role_codes($user_id) {
        $rows = $this->db
            ->select('r.role_code')
            ->from('roles r')
            ->join('user_roles ur', 'ur.role_id = r.id')
            ->where('ur.user_id', (int)$user_id)
            ->where('r.is_active', 1)
            ->get()->result_array();
        return array_column($rows, 'role_code');
    }

    public function update_last_login($user_id) {
        $this->db->set('last_login_at', 'NOW()', FALSE)
                 ->where('id', (int)$user_id)
                 ->update('users');
    }

    // Satu user untuk form edit
    public function find($id) {
        return $this->db
            ->select('id, unit_id, name, username, email, is_active')
            ->where('id', (int)$id)
            ->where('deleted_at IS NULL', NULL, FALSE)
            ->get('users')->row_array();
    }

    // Daftar semua user beserta unit
    public function get_all() {
        return $this->db
            ->select('u.*, un.unit_name')
            ->from('users u')
            ->join('units un', 'un.id = u.unit_id', 'left')
            ->where('u.deleted_at IS NULL', NULL, FALSE)
            ->order_by('u.name')
            ->get()->result_array();
    }

    // Buat user + role dalam satu transaksi (gagal satu, batal semua)
    public function create($data, array $role_ids) {
        $this->db->trans_start();
        $this->db->insert('users', [
            'unit_id'   => (int)$data['unit_id'],
            'name'      => $data['name'],
            'username'  => $data['username'],
            'email'     => $data['email'] ?: NULL,
            'password'  => $data['password_hash'],   // hash dibuat di controller
            'is_active' => 1,
        ]);
        $user_id = $this->db->insert_id();
        foreach ($role_ids as $rid) {
            $this->db->insert('user_roles', ['user_id' => $user_id, 'role_id' => (int)$rid]);
        }
        $this->db->trans_complete();
        return $this->db->trans_status() ? $user_id : FALSE;
    }

    // Aktif <-> nonaktif (pengganti IF(...) ala MySQL)
    public function toggle_active($id) {
        $this->db->set('is_active', '1 - is_active', FALSE)
                 ->where('id', (int)$id)
                 ->where('deleted_at IS NULL', NULL, FALSE)
                 ->update('users');
    }

    public function update_password($id, $hash) {
        $this->db->where('id', (int)$id)
                 ->where('deleted_at IS NULL', NULL, FALSE)
                 ->update('users', ['password' => $hash]);
    }
}



?>