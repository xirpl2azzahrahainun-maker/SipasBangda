<<<<<<< HEAD
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 */
class User_model extends CI_Model
{
    private const TBL_USERS      = '_users';
    private const TBL_ROLES      = '_roles';
    private const TBL_USER_ROLES = '_user_roles';
    private const TBL_UNITS      = '_units';

    public function get_for_login($identity)
    {
=======
<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    // Cari user untuk login (username ATAU email), belum dihapus
    public function get_for_login($identity) {
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
        return $this->db
            ->select('id, unit_id, name, username, email, password, is_active, deleted_at')
            ->group_start()
                ->where('LOWER(username)', strtolower($identity))
                ->or_where('LOWER(email)', strtolower($identity))
            ->group_end()
<<<<<<< HEAD
            ->where('deleted_at IS NULL', NULL, FALSE)
            ->limit(1)
            ->get(self::TBL_USERS)
            ->row_array();
    }

    public function get_role_codes($user_id)
    {
        $rows = $this->db
            ->select('r.role_code')
            ->from(self::TBL_ROLES . ' r')
            ->join(self::TBL_USER_ROLES . ' ur', 'ur.role_id = r.id')
            ->where('ur.user_id', (int) $user_id)
            ->where('r.is_active', 1)
            ->get()
            ->result_array();
        return array_column($rows, 'role_code');
    }

    public function get_role_ids($user_id): array
    {
        $rows = $this->db
            ->select('role_id')
            ->where('user_id', (int) $user_id)
            ->get(self::TBL_USER_ROLES)
            ->result_array();
        return array_map('intval', array_column($rows, 'role_id'));
    }

    public function get_roles(): array
    {
        return $this->db
            ->where('is_active', 1)
            ->order_by('id', 'ASC')
            ->get(self::TBL_ROLES)
            ->result_array();
    }

    public function update_last_login($user_id)
    {
        $this->db->set('last_login_at', 'NOW()', FALSE)
            ->where('id', (int) $user_id)
            ->update(self::TBL_USERS);
    }

    public function find($id)
    {
        return $this->db
            ->select('id, unit_id, name, username, email, is_active')
            ->where('id', (int) $id)
            ->where('deleted_at IS NULL', NULL, FALSE)
            ->get(self::TBL_USERS)
            ->row_array();
    }

    public function get_all()
    {
        $tblU  = self::TBL_USERS;
        $tblUn = self::TBL_UNITS;
        $tblUr = self::TBL_USER_ROLES;
        $tblR  = self::TBL_ROLES;

        return $this->db->query(
            "SELECT u.*, un.unit_name,
                    STRING_AGG(DISTINCT r.role_code, ',') AS role_codes
             FROM {$tblU} u
             LEFT JOIN {$tblUn} un ON un.id = u.unit_id
             LEFT JOIN {$tblUr} ur ON ur.user_id = u.id
             LEFT JOIN {$tblR} r ON r.id = ur.role_id AND r.is_active = 1
             WHERE u.deleted_at IS NULL
             GROUP BY u.id, un.unit_name
             ORDER BY u.name ASC"
        )->result_array();
    }

    public function create($data, array $role_ids)
    {
        $this->db->trans_start();
        $this->db->insert(self::TBL_USERS, [
            'unit_id'    => (int) $data['unit_id'],
            'name'       => $data['name'],
            'username'   => $data['username'],
            'email'      => !empty($data['email']) ? $data['email'] : NULL,
            'password'   => $data['password_hash'],
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $user_id = (int) $this->db->insert_id();
        foreach (array_unique(array_map('intval', $role_ids)) as $rid) {
            if ($rid > 0) {
                $this->db->insert(self::TBL_USER_ROLES, [
                    'user_id' => $user_id,
                    'role_id' => $rid,
                ]);
            }
=======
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
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
        }
        $this->db->trans_complete();
        return $this->db->trans_status() ? $user_id : FALSE;
    }

<<<<<<< HEAD
    public function update_user($id, array $data, array $role_ids): bool
    {
        $id = (int) $id;
        $this->db->trans_start();
        $this->db->where('id', $id)
            ->where('deleted_at IS NULL', NULL, FALSE)
            ->update(self::TBL_USERS, [
                'unit_id'    => (int) $data['unit_id'],
                'name'       => $data['name'],
                'username'   => $data['username'],
                'email'      => !empty($data['email']) ? $data['email'] : NULL,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        $this->db->where('user_id', $id)->delete(self::TBL_USER_ROLES);
        foreach (array_unique(array_map('intval', $role_ids)) as $rid) {
            if ($rid > 0) {
                $this->db->insert(self::TBL_USER_ROLES, [
                    'user_id' => $id,
                    'role_id' => $rid,
                ]);
            }
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function toggle_active($id)
    {
        $this->db->set('is_active', '1 - is_active', FALSE)
            ->where('id', (int) $id)
            ->where('deleted_at IS NULL', NULL, FALSE)
            ->update(self::TBL_USERS);
    }

    public function update_password($id, $hash)
    {
        $this->db->where('id', (int) $id)
            ->where('deleted_at IS NULL', NULL, FALSE)
            ->update(self::TBL_USERS, [
                'password'   => $hash,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
    }
}
=======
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
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
