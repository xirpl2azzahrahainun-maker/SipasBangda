<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Input                                  $input
 * @property CI_Loader                                 $load
 * @property CI_Session                                $session
 * @property Audit_log                                 $Audit_log
 */
class Audit extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('Audit_log');
    }

    private function _require_login(): bool
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return FALSE;
        }
        return TRUE;
    }

    private function _parse_filters(): array
    {
        $startDate = trim((string) $this->input->get('start_date', TRUE));
        $endDate   = trim((string) $this->input->get('end_date', TRUE));

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $startDate = date('Y-m-01');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $endDate = date('Y-m-d');
        }
        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $filterUserId = (int) $this->input->get('user_id', TRUE);
        $filterAction = strtoupper(trim((string) $this->input->get('action_type', TRUE)));
        $filterEntity = trim((string) $this->input->get('entity_type', TRUE));
        $searchQ      = trim((string) $this->input->get('q', TRUE));

        $filters = [
            'user_id' => $filterUserId > 0 ? $filterUserId : NULL,
            'action'  => $filterAction !== '' ? $filterAction : NULL,
            'entity'  => $filterEntity !== '' ? $filterEntity : NULL,
            'q'       => $searchQ !== '' ? $searchQ : NULL,
        ];

        return [
            'startDate'    => $startDate,
            'endDate'      => $endDate,
            'from'         => $startDate . ' 00:00:00',
            'to'           => $endDate . ' 23:59:59',
            'filterUserId' => $filterUserId,
            'filterAction' => $filterAction,
            'filterEntity' => $filterEntity,
            'searchQ'      => $searchQ,
            'filters'      => $filters,
        ];
    }

    public function index()
    {
        if (!$this->_require_login()) {
            return;
        }

        $p       = $this->_parse_filters();
        $from    = $p['from'];
        $to      = $p['to'];
        $filters = $p['filters'];

        $kpiAudit = [
            'total'           => $this->Audit_log->count_filtered($from, $to, $filters),
            'data_changes'    => $this->Audit_log->count_filtered($from, $to, array_merge($filters, ['actions' => ['CREATE', 'UPDATE', 'DELETE', 'VERIFIKASI', 'SETUJUI', 'PERIKSA']])),
            'auth_events'     => $this->Audit_log->count_filtered($from, $to, array_merge($filters, ['actions' => ['LOGIN_SUCCESS', 'LOGIN_FAILED', 'LOGOUT']])),
            'security_alerts' => $this->Audit_log->count_filtered($from, $to, array_merge($filters, ['actions' => ['LOGIN_FAILED', 'RESET_PASSWORD', 'TOGGLE_STATUS']])),
        ];

        $allUsers = $this->db
            ->select('id, name, username')
            ->where('deleted_at IS NULL', NULL, FALSE)
            ->order_by('name', 'ASC')
            ->get('_users')
            ->result_array();

        $currentUser = $this->session->userdata('user') ?: [
            'name' => (string) ($this->session->userdata('name') ?: $this->session->userdata('username') ?: 'Petugas ULA'),
        ];

        $this->load->view('audit', [
            'startDate'    => $p['startDate'],
            'endDate'      => $p['endDate'],
            'filterUserId' => $p['filterUserId'],
            'filterAction' => $p['filterAction'],
            'filterEntity' => $p['filterEntity'],
            'searchQ'      => $p['searchQ'],
            'allUsers'     => $allUsers,
            'rows'         => $this->Audit_log->get_filtered($from, $to, $filters, 250),
            'kpiAudit'     => $kpiAudit,
            'currentUser'  => $currentUser,
        ]);
    }

    public function export()
    {
        if (!$this->_require_login()) {
            return;
        }

        $p    = $this->_parse_filters();
        $rows = $this->Audit_log->get_filtered($p['from'], $p['to'], $p['filters'], 0);

        $this->Audit_log->log('EXPORT_REPORT', 'audit_logs', NULL, [
            'start_date' => $p['startDate'],
            'end_date'   => $p['endDate'],
            'total_rows' => count($rows),
        ]);

        $filename = "audit_logs_{$p['startDate']}_to_{$p['endDate']}.csv";
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['ID', 'Waktu', 'Nama Pengguna', 'Username', 'Aksi', 'Modul/Objek', 'ID Objek', 'IP Address', 'Old Values', 'New Values']);

        foreach ($rows as $r) {
            fputcsv($out, [
                $r['id'] ?? '',
                $r['created_at'] ?? '',
                $r['name'] ?? 'Sistem',
                $r['username'] ?? '',
                $r['action'] ?? '',
                $r['entity_type'] ?? '',
                $r['entity_id'] ?? '',
                $r['ip_address'] ?? '',
                $r['old_values'] ?? '',
                $r['new_values'] ?? '',
            ]);
        }

        fclose($out);
        exit;
    }
}