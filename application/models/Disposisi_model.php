<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Loader                                  $load
 * @property Agenda_model                               $Agenda_model
 * @property Surat_masuk_model                          $Surat_masuk_model
 */
class Disposisi_model extends CI_Model
{
    private const TBL_DISP       = '_disposisi';
    private const TBL_DISP_TUJ   = '_disposisi_tujuan';
    private const TBL_SURAT      = '_surat_masuk';
    private const TBL_SURAT_FILE = '_surat_masuk_files';
    private const TBL_UNITS      = '_units';
    private const TBL_USERS      = '_users';
    private const TBL_MONITORING = '_monitoring_updates';
    private const TBL_SK         = '_surat_keluar';
    private const TBL_SK_STATUS  = '_surat_keluar_status_histories';

    public const ARAHAN_SESDITJEN = [
        'Siapkan Bahan',
        'Kita Bicarakan',
        'Proses lebih lanjut/Ikuti Perkembangan',
        'Koordinasikan/Konfirmasikan/Dimonitor',
        'Siapkan Dukungan/Tanggapan/Saran',
        'Dampingi/Hadiri/Wakili/Tugaskan',
        'Telaah/Cermati/Beri Penjelasan/Laporkan',
        'Tunjuk/Edarkan',
        'Jadwalkan/Ingatkan Saya',
        'ACC/UMP/Arsip',
    ];

    public const TUJUAN_PER_PEMBERI = [
        'DIRJEN'         => ['BANGDA_SESDITJEN', 'BANGDA_PEIPD', 'BANGDA_SUPD 1', 'BANGDA_SUPD 2', 'BANGDA_SUPD 3', 'BANGDA_SUPD 4'],
        'SESDITJEN'      => [
            'KABAG_PERENCANAAN', 'KABAG_KEUANGAN', 'KOOR_PUU', 'KABAG_UMUM',
            'BANGDA_PEIPD', 'BANGDA_SUPD 1', 'BANGDA_SUPD 2', 'BANGDA_SUPD 3', 'BANGDA_SUPD 4',
        ],
        'KASUBBAG_TUPIM' => [
            'KABAG_LAINNYA', 'KASUBBAG_TU_PEIPD', 'KASUBBAG_TU_SUPD1', 'KASUBBAG_TU_SUPD2',
            'KASUBBAG_TU_SUPD3', 'KASUBBAG_TU_SUPD4',
        ],
        'LAINNYA'        => NULL,
    ];

    public const KATEGORI_BERKAS = [
        'DIRJEN'         => 'DISPOSISI_DIRJEN',
        'SESDITJEN'      => 'DISPOSISI_SESDITJEN',
        'KASUBBAG_TUPIM' => 'DISPOSISI_TUPIM',
        'LAINNYA'        => 'DISPOSISI_LAINNYA',
    ];

    public function kategori_berkas($tingkat)
    {
        return self::KATEGORI_BERKAS[$tingkat] ?? 'DISPOSISI_LAINNYA';
    }

    public function compose_instruksi(array $checklist, $arahan, $instruksi)
    {
        $full = '';
        if ($checklist) {
            $full .= "Petunjuk Checklist:\n- " . implode("\n- ", array_map(static function ($x) {
                return strip_tags((string) $x);
            }, $checklist)) . "\n\n";
        }
        if ($arahan !== '') {
            $full .= "Arahan Pimpinan:\n" . $arahan . "\n\n";
        }
        if ($instruksi !== '') {
            $full .= "Instruksi/Tindak Lanjut:\n" . $instruksi;
        }
        return trim($full);
    }

    public function filter_units_for_pemberi($tingkat, array $unit_ids)
    {
        $unit_ids = array_values(array_unique(array_filter(array_map('intval', $unit_ids))));
        if (!$unit_ids) {
            return [];
        }

        $allowed = self::TUJUAN_PER_PEMBERI[$tingkat] ?? NULL;
        if ($allowed === NULL) {
            return $unit_ids;
        }

        $rows  = $this->db->select('unit_code')->where_in('id', $unit_ids)->get(self::TBL_UNITS)->result_array();
        $codes = array_column($rows, 'unit_code');
        return array_diff($codes, $allowed) ? [] : $unit_ids;
    }

    public function get_surat_options($limit = 250)
    {
        return $this->db->select('id, nomor_agenda, nomor_surat, asal_nama, perihal, status')
            ->where_not_in('status', ['DIBATALKAN', 'DITUTUP'])
            ->order_by('tanggal_terima', 'DESC')
            ->order_by('id', 'DESC')
            ->limit((int) $limit)
            ->get(self::TBL_SURAT)
            ->result_array();
    }

    public function get_with_targets($surat_masuk_id)
    {
        $rows = $this->db->select('d.*, u.name AS nama_pencatat')
            ->from(self::TBL_DISP . ' d')
            ->join(self::TBL_USERS . ' u', 'u.id = d.dicatat_oleh', 'left')
            ->where('d.surat_masuk_id', (int) $surat_masuk_id)
            ->order_by('d.tanggal_disposisi', 'DESC')
            ->order_by('d.id', 'DESC')
            ->get()
            ->result_array();

        foreach ($rows as &$r) {
            $r['targets'] = $this->db->select('dt.status AS status_target, u.unit_name, u.unit_code')
                ->from(self::TBL_DISP_TUJ . ' dt')
                ->join(self::TBL_UNITS . ' u', 'u.id = dt.unit_id')
                ->where('dt.disposisi_id', (int) $r['id'])
                ->get()
                ->result_array();
        }
        unset($r);
        return $rows;
    }

    public function get_berkas($surat_masuk_id)
    {
        return $this->db->where('surat_masuk_id', (int) $surat_masuk_id)
            ->where("(kategori_file LIKE 'DISPOSISI%' OR kategori_file = 'SURAT_ASLI')", NULL, FALSE)
            ->order_by('id', 'DESC')
            ->get(self::TBL_SURAT_FILE)
            ->result_array();
    }

    public function create(array $d, array $unit_ids, $user_id)
    {
        $this->load->model(['Agenda_model', 'Surat_masuk_model']);
        $sm_id   = (int) $d['surat_masuk_id'];
        $tingkat = $d['tingkat_pemberi_arahan'];
        $tblSm   = self::TBL_SURAT;
        $now     = date('Y-m-d H:i:s');

        $surat = $this->db->query(
            "SELECT id, status, nomor_agenda FROM {$tblSm} WHERE id = ? FOR UPDATE",
            [$sm_id]
        )->row_array();
        if (!$surat) {
            throw new RuntimeException('Surat eksternal tidak ditemukan.');
        }

        $no_ses = NULL;
        if ($tingkat === 'SESDITJEN') {
            $no_ses = $this->Agenda_model->ensure_agenda_sesditjen($sm_id);
        }

        $batas   = date('Y-m-d', strtotime('+7 days'));
        $catatan = trim((string) ($d['catatan'] ?? ''));

        $this->db->insert(self::TBL_DISP, [
            'surat_masuk_id'         => $sm_id,
            'tingkat_pemberi_arahan' => $tingkat,
            'nomor_agenda_sesditjen' => $no_ses,
            'tanggal_disposisi'      => $d['tanggal_disposisi'] . ' ' . date('H:i:s'),
            'nama_pemberi_arahan'    => $d['nama_pemberi_arahan'],
            'instruksi'              => $d['instruksi'] . ($catatan !== '' ? "\n\nCatatan Tambahan:\n" . $catatan : ''),
            'batas_waktu_default'    => $batas,
            'dicatat_oleh'           => (int) $user_id,
            'created_at'             => $now,
            'updated_at'             => $now,
        ]);
        $disp_id = (int) $this->db->insert_id();

        $jumlah = 0;
        foreach (array_values(array_unique(array_map('intval', $unit_ids))) as $uid) {
            $this->db->insert(self::TBL_DISP_TUJ, [
                'disposisi_id' => $disp_id,
                'unit_id'      => $uid,
                'batas_waktu'  => $batas,
                'status'       => 'DIDISTRIBUSIKAN',
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
            $jumlah++;
        }

        $this->db->where('id', $sm_id)->update(self::TBL_SURAT, [
            'status'     => 'DIDISPOSISIKAN',
            'updated_at' => $now,
        ]);
        $this->Surat_masuk_model->add_status_history(
            $sm_id,
            $surat['status'],
            'DIDISPOSISIKAN',
            'Lembar Disposisi (' . $tingkat . ') dicatat dan didistribusikan ke ' . $jumlah . ' unit',
            $user_id
        );

        return [
            'id'                     => $disp_id,
            'nomor_agenda'           => $surat['nomor_agenda'],
            'nomor_agenda_sesditjen' => $no_ses,
            'jumlah_unit'            => $jumlah,
        ];
    }

    public function add_berkas($surat_masuk_id, $tingkat, array $f, $user_id)
    {
        $this->load->model('Surat_masuk_model');
        $f['kategori_file'] = $this->kategori_berkas($tingkat);
        return $this->Surat_masuk_model->add_file($surat_masuk_id, $f, $user_id);
    }

    public function delete($disposisi_id, $user_id)
    {
        $this->load->model('Surat_masuk_model');
        $id      = (int) $disposisi_id;
        $tblDisp = self::TBL_DISP;
        $tblDt   = self::TBL_DISP_TUJ;
        $tblMon  = self::TBL_MONITORING;
        $tblSf   = self::TBL_SURAT_FILE;
        $tblSm   = self::TBL_SURAT;

        $disp = $this->db->query("SELECT * FROM {$tblDisp} WHERE id = ? FOR UPDATE", [$id])->row_array();
        if (!$disp) {
            throw new RuntimeException('Disposisi tidak ditemukan.');
        }
        $sm_id = (int) $disp['surat_masuk_id'];

        $mon = (int) ($this->db->query(
            "SELECT COUNT(*) AS n FROM {$tblMon} mu
             JOIN {$tblDt} dt ON dt.id = mu.disposisi_tujuan_id
             WHERE dt.disposisi_id = ?",
            [$id]
        )->row()->n ?? 0);
        if ($mon > 0) {
            throw new RuntimeException('Disposisi tidak dapat dihapus karena sudah memiliki catatan monitoring tindak lanjut.');
        }

        $units = $this->db->select('u.unit_name')
            ->from(self::TBL_DISP_TUJ . ' dt')
            ->join(self::TBL_UNITS . ' u', 'u.id = dt.unit_id')
            ->where('dt.disposisi_id', $id)
            ->get()
            ->result_array();
        $unit_names = array_column($units, 'unit_name');

        $files = $this->db->query(
            "SELECT id, storage_path FROM {$tblSf}
             WHERE surat_masuk_id = ? AND kategori_file LIKE 'DISPOSISI%'
               AND storage_path LIKE ? ESCAPE '!'",
            [$sm_id, '%/disp!_' . $id . '!_%']
        )->result_array();
        foreach ($files as $f) {
            $this->db->where('id', (int) $f['id'])->delete(self::TBL_SURAT_FILE);
        }

        $this->db->where('disposisi_id', $id)->delete(self::TBL_DISP_TUJ);
        $this->db->where('id', $id)->delete(self::TBL_DISP);

        $sisa = (int) $this->db->where('surat_masuk_id', $sm_id)->count_all_results(self::TBL_DISP);
        if ($sisa === 0) {
            $s   = $this->db->query("SELECT status FROM {$tblSm} WHERE id = ? FOR UPDATE", [$sm_id])->row_array();
            $old = $s ? (string) $s['status'] : '';
            if ($old === 'DIDISPOSISIKAN') {
                $this->db->where('id', $sm_id)->update(self::TBL_SURAT, [
                    'status'     => 'DITERIMA',
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                $this->Surat_masuk_model->add_status_history(
                    $sm_id,
                    $old,
                    'DITERIMA',
                    'Disposisi dihapus; status dikembalikan',
                    $user_id
                );
            }
        }

        return [
            'disposisi'      => $disp,
            'surat_masuk_id' => $sm_id,
            'unit_tujuan'    => $unit_names,
            'files'          => array_column($files, 'storage_path'),
        ];
    }

    public function resolve_format($pimpinan_pemberi_arahan, $format_param = '')
    {
        $format_param = strtolower((string) $format_param);
        if (in_array($format_param, ['dirjen', 'sesditjen', 'tupim'], TRUE)) {
            return $format_param;
        }
        switch ((string) $pimpinan_pemberi_arahan) {
            case 'SESDITJEN':
                return 'sesditjen';
            case 'KASUBBAG_TUPIM':
                return 'tupim';
            default:
                return 'dirjen';
        }
    }

    public function get_print_data($surat_masuk_id, $tingkat = NULL)
    {
        $this->db->from(self::TBL_DISP . ' d')->where('d.surat_masuk_id', (int) $surat_masuk_id);
        if ($tingkat !== NULL) {
            $this->db->where('d.tingkat_pemberi_arahan', $tingkat);
        }
        $list = $this->db->select('d.*')
            ->order_by('d.tanggal_disposisi', 'ASC')
            ->order_by('d.id', 'ASC')
            ->get()
            ->result_array();

        $tujuanList = [];
        $targets    = [];
        if ($list) {
            $tujuanList = $this->db->distinct()
                ->select('u.unit_code, u.unit_name')
                ->from(self::TBL_DISP_TUJ . ' dt')
                ->join(self::TBL_UNITS . ' u', 'u.id = dt.unit_id')
                ->where_in('dt.disposisi_id', array_map('intval', array_column($list, 'id')))
                ->get()
                ->result_array();
            foreach ($tujuanList as $r) {
                $targets[$r['unit_code']] = $r['unit_name'];
            }
        }
        return [
            'disposisi'  => $list,
            'targets'    => $targets,
            'tujuanList' => $tujuanList,
        ];
    }

    public function get_internal_print_data($surat_keluar_id)
    {
        $sk = $this->db->select('sk.*, up.unit_name AS nama_unit_pengolah, up.unit_code AS kode_unit_pengolah')
            ->from(self::TBL_SK . ' sk')
            ->join(self::TBL_UNITS . ' up', 'up.id = sk.unit_pengolah_id', 'left')
            ->where('sk.id', (int) $surat_keluar_id)
            ->get()
            ->row_array();
        if (!$sk) {
            return NULL;
        }

        $h = $this->db->select_max('created_at', 'tgl')
            ->where(['surat_keluar_id' => (int) $surat_keluar_id, 'status_baru' => 'DISPOSISI'])
            ->get(self::TBL_SK_STATUS)
            ->row_array();

        return [
            'sk'           => $sk,
            'tgl_diterima' => (string) (($h['tgl'] ?? NULL) ?: $sk['created_at']),
        ];
    }
}