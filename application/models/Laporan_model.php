<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 */
class Laporan_model extends CI_Model
{
    private const TBL_KLAS = '_klasifikasi_surat';
    private const TBL_SM   = '_surat_masuk';
    private const TBL_SK   = '_surat_keluar';
    private const TBL_DISP = '_disposisi';
    private const TBL_DT   = '_disposisi_tujuan';
    private const TBL_UNIT = '_units';

    public function get_klasifikasi_options()
    {
        return $this->db->select('id, kode, uraian')
            ->where('is_active', 1)
            ->order_by('kode')
            ->get(self::TBL_KLAS)
            ->result_array();
    }

    public function get_ringkasan($start_dt, $end_dt)
    {
        $r     = [$start_dt, $end_dt];
        $tblSm = self::TBL_SM;
        $tblSk = self::TBL_SK;
        $tblD  = self::TBL_DISP;
        $tblDt = self::TBL_DT;
        $tblU  = self::TBL_UNIT;

        $kpi = [];
        $kpi['total_sm'] = $this->scalar(
            "SELECT COUNT(*) FROM {$tblSm} WHERE tanggal_terima >= ? AND tanggal_terima <= ?",
            $r
        );
        $kpi['total_sk'] = $this->scalar(
            "SELECT COUNT(*) FROM {$tblSk} WHERE created_at >= ? AND created_at <= ?",
            $r
        );
        $kpi['total_disposisi'] = $this->scalar(
            "SELECT COUNT(DISTINCT d.id) FROM {$tblD} d WHERE d.tanggal_disposisi >= ? AND d.tanggal_disposisi <= ?",
            $r
        );
        $kpi['total_target'] = $this->scalar(
            "SELECT COUNT(dt.id) FROM {$tblDt} dt JOIN {$tblD} d ON d.id = dt.disposisi_id
             WHERE d.tanggal_disposisi >= ? AND d.tanggal_disposisi <= ?",
            $r
        );
        $kpi['target_selesai'] = $this->scalar(
            "SELECT COUNT(dt.id) FROM {$tblDt} dt JOIN {$tblD} d ON d.id = dt.disposisi_id
             WHERE d.tanggal_disposisi >= ? AND d.tanggal_disposisi <= ? AND dt.status IN ('SELESAI','DITUTUP')",
            $r
        );
        $kpi['target_terlambat'] = $this->scalar(
            "SELECT COUNT(dt.id) FROM {$tblDt} dt JOIN {$tblD} d ON d.id = dt.disposisi_id
             WHERE d.tanggal_disposisi >= ? AND d.tanggal_disposisi <= ? AND dt.batas_waktu IS NOT NULL
               AND dt.batas_waktu < CURRENT_DATE AND dt.status NOT IN ('SELESAI','DITUTUP','DIBATALKAN')",
            $r
        );
        $kpi['rate_penyelesaian'] = $kpi['total_target'] > 0
            ? round(($kpi['target_selesai'] / $kpi['total_target']) * 100, 1)
            : 0;

        $sm_status = $this->db->query(
            "SELECT status, COUNT(*) AS jml FROM {$tblSm}
             WHERE tanggal_terima >= ? AND tanggal_terima <= ? GROUP BY status ORDER BY jml DESC",
            $r
        )->result_array();

        $sm_sifat = $this->db->query(
            "SELECT sifat_surat, COUNT(*) AS jml FROM {$tblSm}
             WHERE tanggal_terima >= ? AND tanggal_terima <= ? GROUP BY sifat_surat ORDER BY jml DESC",
            $r
        )->result_array();

        $disp_status = $this->db->query(
            "SELECT dt.status, COUNT(*) AS jml FROM {$tblDt} dt JOIN {$tblD} d ON d.id = dt.disposisi_id
             WHERE d.tanggal_disposisi >= ? AND d.tanggal_disposisi <= ? GROUP BY dt.status ORDER BY jml DESC",
            $r
        )->result_array();

        $top_units = $this->db->query(
            "SELECT u.unit_name, u.level_unit, COUNT(dt.id) AS total,
                    SUM(CASE WHEN dt.status IN ('SELESAI','DITUTUP') THEN 1 ELSE 0 END) AS selesai
             FROM {$tblDt} dt
             JOIN {$tblD} d ON d.id = dt.disposisi_id
             JOIN {$tblU} u ON u.id = dt.unit_id
             WHERE d.tanggal_disposisi >= ? AND d.tanggal_disposisi <= ?
             GROUP BY u.id, u.unit_name, u.level_unit
             ORDER BY total DESC
             LIMIT 6",
            $r
        )->result_array();

        return [
            'kpi'                    => $kpi,
            'sm_status_group'        => $sm_status,
            'sm_sifat_group'         => $sm_sifat,
            'disposisi_status_group' => $disp_status,
            'top_units'              => $top_units,
        ];
    }

    public function get_surat_masuk($start_dt, $end_dt, $status = '', $sifat = '', $q = '', $limit = 250)
    {
        $tblSm   = self::TBL_SM;
        $tblUnit = self::TBL_UNIT;
        $tblKlas = self::TBL_KLAS;

        $sql = "SELECT sm.*, u.unit_name AS asal_unit, k.kode AS kode_klas, k.uraian AS uraian_klas
                FROM {$tblSm} sm
                LEFT JOIN {$tblUnit} u ON u.id = sm.asal_unit_id
                LEFT JOIN {$tblKlas} k ON k.id = sm.klasifikasi_id
                WHERE sm.tanggal_terima >= ? AND sm.tanggal_terima <= ?";
        $p = [$start_dt, $end_dt];

        if ($status !== '') {
            $sql .= ' AND sm.status = ?';
            $p[]  = $status;
        }
        if ($sifat !== '') {
            $sql .= ' AND sm.sifat_surat = ?';
            $p[]  = $sifat;
        }
        if ($q !== '') {
            $sql .= ' AND (sm.nomor_agenda ILIKE ? OR sm.nomor_surat ILIKE ? OR sm.perihal ILIKE ? OR sm.asal_nama ILIKE ?)';
            $lk = '%' . $q . '%';
            $p  = array_merge($p, [$lk, $lk, $lk, $lk]);
        }
        $sql .= ' ORDER BY sm.tanggal_terima DESC, sm.id DESC';
        if ((int) $limit > 0) {
            $sql .= ' LIMIT ' . (int) $limit;
        }

        return $this->db->query($sql, $p)->result_array();
    }

    public function get_surat_keluar($start_dt, $end_dt, $status = '', $q = '', $limit = 250)
    {
        $tblSk   = self::TBL_SK;
        $tblUnit = self::TBL_UNIT;

        $sql = "SELECT sk.*, u.unit_name AS tujuan_unit
                FROM {$tblSk} sk
                LEFT JOIN {$tblUnit} u ON u.id = sk.tujuan_unit_id
                WHERE sk.created_at >= ? AND sk.created_at <= ?";
        $p = [$start_dt, $end_dt];

        if ($status !== '') {
            $sql .= ' AND sk.status = ?';
            $p[]  = $status;
        }
        if ($q !== '') {
            $sql .= ' AND (sk.nomor_agenda ILIKE ? OR sk.nomor_surat ILIKE ? OR sk.tujuan_nama ILIKE ? OR sk.perihal ILIKE ?)';
            $lk = '%' . $q . '%';
            $p  = array_merge($p, [$lk, $lk, $lk, $lk]);
        }
        $sql .= ' ORDER BY sk.created_at DESC, sk.id DESC';
        if ((int) $limit > 0) {
            $sql .= ' LIMIT ' . (int) $limit;
        }

        return $this->db->query($sql, $p)->result_array();
    }

    public function get_disposisi($start_dt, $end_dt, $unit_id = 0, $status = '', $q = '', $limit = 250)
    {
        $tblDt   = self::TBL_DT;
        $tblD    = self::TBL_DISP;
        $tblSm   = self::TBL_SM;
        $tblUnit = self::TBL_UNIT;

        $sql = "SELECT d.*, sm.nomor_agenda, sm.perihal, dt.batas_waktu, dt.status AS status_target,
                       dt.catatan AS catatan_target, u.unit_name AS unit_tujuan, u.level_unit
                FROM {$tblDt} dt
                JOIN {$tblD} d ON d.id = dt.disposisi_id
                JOIN {$tblSm} sm ON sm.id = d.surat_masuk_id
                JOIN {$tblUnit} u ON u.id = dt.unit_id
                WHERE d.tanggal_disposisi >= ? AND d.tanggal_disposisi <= ?";
        $p = [$start_dt, $end_dt];

        if ((int) $unit_id > 0) {
            $sql .= ' AND dt.unit_id = ?';
            $p[]  = (int) $unit_id;
        }
        if ($status !== '') {
            if ($status === 'TERLAMBAT') {
                $sql .= " AND dt.batas_waktu < CURRENT_DATE AND dt.status NOT IN ('SELESAI','DITUTUP','DIBATALKAN')";
            } else {
                $sql .= ' AND dt.status = ?';
                $p[]  = $status;
            }
        }
        if ($q !== '') {
            $sql .= ' AND (sm.nomor_agenda ILIKE ? OR sm.perihal ILIKE ? OR d.nama_pemberi_arahan ILIKE ? OR d.instruksi ILIKE ?)';
            $lk = '%' . $q . '%';
            $p  = array_merge($p, [$lk, $lk, $lk, $lk]);
        }
        $sql .= ' ORDER BY d.tanggal_disposisi DESC, dt.id DESC';
        if ((int) $limit > 0) {
            $sql .= ' LIMIT ' . (int) $limit;
        }

        return $this->db->query($sql, $p)->result_array();
    }

    public function get_kinerja_unit($start_dt, $end_dt)
    {
        $tblU  = self::TBL_UNIT;
        $tblDt = self::TBL_DT;
        $tblD  = self::TBL_DISP;

        return $this->db->query(
            "SELECT u.id, u.unit_code, u.unit_name, u.level_unit,
                    COUNT(dt.id) AS total_disposisi,
                    SUM(CASE WHEN dt.status IN ('SELESAI','DITUTUP') THEN 1 ELSE 0 END) AS total_selesai,
                    SUM(CASE WHEN dt.status IN ('DIDISTRIBUSIKAN','DITERIMA','DALAM_PROSES','MENUNGGU_VERIFIKASI') THEN 1 ELSE 0 END) AS total_proses,
                    SUM(CASE WHEN dt.batas_waktu IS NOT NULL AND dt.batas_waktu < CURRENT_DATE AND dt.status NOT IN ('SELESAI','DITUTUP','DIBATALKAN') THEN 1 ELSE 0 END) AS total_terlambat
             FROM {$tblU} u
             LEFT JOIN {$tblDt} dt ON dt.unit_id = u.id
             LEFT JOIN {$tblD} d ON d.id = dt.disposisi_id AND d.tanggal_disposisi >= ? AND d.tanggal_disposisi <= ?
             WHERE u.level_unit IN ('ESELON_I', 'ESELON_II', 'INTERNAL') AND u.is_active = 1
             GROUP BY u.id, u.unit_code, u.unit_name, u.level_unit
             ORDER BY u.level_unit, total_disposisi DESC, u.unit_name ASC",
            [$start_dt, $end_dt]
        )->result_array();
    }

    private function scalar($sql, array $binds = [])
    {
        $row = $this->db->query($sql, $binds)->row_array();
        if (!$row) {
            return 0;
        }
        return (int) array_shift($row);
    }
}