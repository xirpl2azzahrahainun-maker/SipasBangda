<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Audit_log extends CI_Model {

    // Catat aktivitas user
    public function log($action, $entity, $entity_id = NULL, array $new = [], array $old = []) {
        $user = $this->session->userdata('user');

        return $this->db->insert('audit_logs', [
            'user_id'     => $user['id'] ?? NULL,
            'action'      => $action,
            'entity_type' => $entity,
            'entity_id'   => $entity_id,
            'old_values'  => $old ? json_encode($old, JSON_UNESCAPED_UNICODE) : NULL,
            'new_values'  => $new ? json_encode($new, JSON_UNESCAPED_UNICODE) : NULL,
            'ip_address'  => $this->input->ip_address(),
            'user_agent'  => substr((string)$this->input->user_agent(), 0, 500),
        ]);
    }

    // Hitung LOGIN_FAILED dari satu IP dalam N menit terakhir
    public function count_failed_logins($ip, $minutes = 15) {
        $minutes = (int)$minutes;
        return (int)$this->db
            ->where('action', 'LOGIN_FAILED')
            ->where('ip_address', $ip)
            ->where("created_at >= NOW() - INTERVAL '{$minutes} minutes'", NULL, FALSE)
            ->count_all_results('audit_logs');
    }

    // Daftar log dengan filter (kode lama: LIMIT 250; $limit = 0 = tanpa batas)
    public function get_filtered($from, $to, array $f = [], $limit = 250) {
        $this->db->select('a.*, u.name, u.username');
        $this->apply_filters($from, $to, $f);
        $this->db->order_by('a.created_at', 'DESC');
        if ($limit > 0) $this->db->limit((int)$limit);
        return $this->db->get()->result_array();
    }

    // Hitung log dengan filter (untuk kartu ringkasan)
    public function count_filtered($from, $to, array $f = []) {
        $this->apply_filters($from, $to, $f);
        return (int)$this->db->count_all_results();
    }

    // Filter bersama: dipakai oleh daftar dan hitungan
    private function apply_filters($from, $to, array $f = []) {
        $this->db->from('audit_logs a')
                 ->join('users u', 'u.id = a.user_id', 'left')
                 ->where('a.created_at >=', $from)
                 ->where('a.created_at <=', $to);

        if (!empty($f['user_id']))  $this->db->where('a.user_id', (int)$f['user_id']);
        if (!empty($f['action']))   $this->db->where('a.action', $f['action']);
        if (!empty($f['actions']))  $this->db->where_in('a.action', $f['actions']);

        if (!empty($f['entity'])) {
            $lk = $this->db->escape('%' . $f['entity'] . '%');
            $this->db->where("a.entity_type::text ILIKE {$lk}", NULL, FALSE);
        }

        if (!empty($f['q'])) {
            $lk = $this->db->escape('%' . $f['q'] . '%');
            $this->db->where(
                "(a.ip_address::text ILIKE {$lk}
                  OR a.old_values::text ILIKE {$lk}
                  OR a.new_values::text ILIKE {$lk}
                  OR u.name::text ILIKE {$lk}
                  OR u.username::text ILIKE {$lk})",
                NULL, FALSE
            );
        }
    }
}