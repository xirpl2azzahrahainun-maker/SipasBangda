<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Surat Masuk (Surat Eksternal) — disesuaikan untuk skema _surat_masuk di db_administrasi_surat.
 *
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Loader                                 $load
 * @property Agenda_model                              $Agenda_model
 */
class Surat_masuk_model extends CI_Model
{
    private const TBL_SURAT         = '_surat_masuk';
    private const TBL_FILES         = '_surat_masuk_files';
    private const TBL_HISTORIES     = '_surat_masuk_status_histories';
    private const TBL_DISPOSISI     = '_disposisi';
    private const TBL_DISP_TUJUAN   = '_disposisi_tujuan';
    private const TBL_UNITS         = '_units';
    private const TBL_USERS         = '_users';
    private const TBL_MONITORING    = '_monitoring_updates';
    private const TBL_NOTIFICATIONS = '_notifications';

    public function register(array $d, $user_id)
    {
        $this->load->model('Agenda_model');
        [$agenda, $year, $seq] = $this->Agenda_model->generate_sm();
        $now = date('Y-m-d H:i:s');

        $this->db->insert(self::TBL_SURAT, [
            'nomor_agenda'            => $agenda,
            'tahun_agenda'            => $year,
            'urutan_agenda'           => $seq,
            'nomor_surat'             => $d['nomor_surat'],
            'tanggal_surat'           => $d['tanggal_surat'],
            'tanggal_terima'          => $d['tanggal_terima'] . ' ' . date('H:i:s'),
            'asal_nama'               => $d['asal_nama'],
            'perihal'                 => $d['perihal'],
            'arahan_menteri'          => $d['arahan_menteri'] ?: NULL,
            'arahan_sekjen_wamen'     => $d['arahan_sekjen_wamen'] ?: NULL,
            'sifat_surat'             => $d['sifat_surat'],
            'media_penerimaan'        => $d['media_penerimaan'],
            'pimpinan_pemberi_arahan' => $d['pimpinan_pemberi_arahan'] ?: NULL,
            'nomor_agenda_sesditjen'  => NULL,
            'status'                  => 'DITERIMA',
            'perlu_tindak_lanjut'     => 1,
            'created_by'              => (int) $user_id,
            'created_at'              => $now,
            'updated_at'              => $now,
        ]);

        /** @var int $id */
        $id = (int) $this->db->insert_id();

        $agenda_pimpinan = NULL;
        if (($d['pimpinan_pemberi_arahan'] ?? '') === 'SESDITJEN') {
            $agenda_pimpinan = $this->Agenda_model->ensure_agenda_sesditjen($id);
        }

        $this->add_status_history($id, NULL, 'DITERIMA', 'Registrasi surat eksternal di ULA', $user_id);

        return [
            'id'              => $id,
            'agenda'          => $agenda,
            'agenda_pimpinan' => $agenda_pimpinan,
        ];
    }

    public function add_status_history($surat_id, $status_lama, $status_baru, $keterangan, $user_id)
    {
        return $this->db->insert(self::TBL_HISTORIES, [
            'surat_masuk_id' => (int) $surat_id,
            'status_lama'    => $status_lama,
            'status_baru'    => $status_baru,
            'keterangan'     => $keterangan,
            'changed_by'     => (int) $user_id,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
    }

    public function add_file($surat_id, array $f, $user_id)
    {
        return $this->db->insert(self::TBL_FILES, [
            'surat_masuk_id' => (int) $surat_id,
            'kategori_file'  => $f['kategori_file'] ?? 'SURAT_ASLI',
            'original_name'  => $f['original_name'],
            'storage_path'   => $f['storage_path'],
            'mime_type'      => $f['mime_type'],
            'size_bytes'     => (int) $f['size_bytes'],
            'sha256'         => $f['sha256'] ?: NULL,
            'version_no'     => (int) ($f['version_no'] ?? 1),
            'uploaded_by'    => (int) $user_id,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
    }

    public function search($q = '', $status = '', $limit = 200)
    {
        $tblSurat = self::TBL_SURAT;
        $tblDisp  = self::TBL_DISPOSISI;
        $tblFiles = self::TBL_FILES;

        $this->db->select(
            "sm.*,
             (SELECT COUNT(*) FROM {$tblDisp} d WHERE d.surat_masuk_id = sm.id) AS count_disposisi,
             (SELECT f.id FROM {$tblFiles} f WHERE f.surat_masuk_id = sm.id ORDER BY f.id DESC LIMIT 1) AS file_id,
             (SELECT f.original_name FROM {$tblFiles} f WHERE f.surat_masuk_id = sm.id ORDER BY f.id DESC LIMIT 1) AS file_name",
            FALSE
        )->from("{$tblSurat} sm");

        if ($q !== '') {
            $lk = $this->db->escape('%' . $q . '%');
            $this->db->where(
                "(sm.nomor_agenda ILIKE {$lk} OR sm.nomor_surat ILIKE {$lk}
                  OR sm.perihal ILIKE {$lk} OR sm.asal_nama ILIKE {$lk})",
                NULL,
                FALSE
            );
        }

        if ($status !== '') {
            $this->db->where('sm.status', $status);
        }

        return $this->db->order_by('sm.tanggal_terima', 'DESC')
            ->order_by('sm.id', 'DESC')
            ->limit((int) $limit)
            ->get()
            ->result_array();
    }

    public function get_files_grouped(array $ids)
    {
        $ids = array_map('intval', $ids);
        if (!$ids) {
            return [];
        }

        $rows = $this->db->select('id, surat_masuk_id, kategori_file, original_name, version_no')
            ->where_in('surat_masuk_id', $ids)
            ->where('kategori_file !=', 'BUKTI_TINDAK_LANJUT')
            ->order_by('surat_masuk_id', 'ASC')
            ->order_by('version_no', 'DESC')
            ->order_by('id', 'DESC')
            ->get(self::TBL_FILES)
            ->result_array();

        $out = [];
        foreach ($rows as $r) {
            $out[(int) $r['surat_masuk_id']][] = [
                'id'       => (int) $r['id'],
                'kategori' => (string) $r['kategori_file'],
                'nama'     => (string) $r['original_name'],
                'versi'    => (int) $r['version_no'],
            ];
        }

        return $out;
    }

    public function get_disposisi_rows(array $ids)
    {
        $ids = array_map('intval', $ids);
        if (!$ids) {
            return [];
        }

        return $this->db->select(
            'd.id AS disp_id, d.surat_masuk_id, d.tingkat_pemberi_arahan, d.nama_pemberi_arahan,
             d.tanggal_disposisi, u.unit_name, dt.status AS tujuan_status',
            FALSE
        )
            ->from(self::TBL_DISPOSISI . ' d')
            ->join(self::TBL_DISP_TUJUAN . ' dt', 'dt.disposisi_id = d.id', 'left')
            ->join(self::TBL_UNITS . ' u', 'u.id = dt.unit_id', 'left')
            ->where_in('d.surat_masuk_id', $ids)
            ->order_by('d.id', 'ASC')
            ->order_by('dt.id', 'ASC')
            ->get()
            ->result_array();
    }

    public function find($id)
    {
        return $this->db->get_where(self::TBL_SURAT, ['id' => (int) $id])->row_array();
    }

    public function delete_with_children($id)
    {
        $id = (int) $id;

        $tblSurat = self::TBL_SURAT;
        $tblMon   = self::TBL_MONITORING;
        $tblDt    = self::TBL_DISP_TUJUAN;
        $tblDisp  = self::TBL_DISPOSISI;

        $surat = $this->db->query("SELECT * FROM {$tblSurat} WHERE id = ? FOR UPDATE", [$id])->row_array();
        if (!$surat) {
            throw new RuntimeException('Surat eksternal tidak ditemukan.');
        }

        /** @var object{n?: int|string}|null $monRow */
        $monRow = $this->db->query(
            "SELECT COUNT(*) AS n FROM {$tblMon} mu
             JOIN {$tblDt} dt ON dt.id = mu.disposisi_tujuan_id
             JOIN {$tblDisp} d ON d.id = dt.disposisi_id
             WHERE d.surat_masuk_id = ?",
            [$id]
        )->row();
        $mon = (int) ($monRow->n ?? 0);

        if ($mon > 0) {
            throw new RuntimeException(
                'Surat ' . $surat['nomor_agenda'] . ' tidak dapat dihapus karena sudah memiliki catatan monitoring tindak lanjut. Gunakan perubahan status (Dibatalkan) pada menu Edit.'
            );
        }

        $disp_ids = array_map(
            'intval',
            array_column(
                $this->db->select('id')->get_where(self::TBL_DISPOSISI, ['surat_masuk_id' => $id])->result_array(),
                'id'
            )
        );

        $files = $this->db->select('storage_path, original_name')
            ->get_where(self::TBL_FILES, ['surat_masuk_id' => $id])
            ->result_array();

        if ($disp_ids) {
            $this->db->where_in('entity_type', ['DISPOSISI', 'DISPOSISI_TUJUAN'])
                ->where_in('entity_id', $disp_ids)
                ->delete(self::TBL_NOTIFICATIONS);
            $this->db->where_in('disposisi_id', $disp_ids)
                ->delete(self::TBL_DISP_TUJUAN);
            $this->db->where('surat_masuk_id', $id)
                ->update(self::TBL_DISPOSISI, ['parent_disposisi_id' => NULL]);
            $this->db->where_in('id', $disp_ids)
                ->delete(self::TBL_DISPOSISI);
        }

        $this->db->where(['entity_type' => 'SURAT_MASUK', 'entity_id' => $id])
            ->delete(self::TBL_NOTIFICATIONS);
        $this->db->where('surat_masuk_id', $id)
            ->delete(self::TBL_FILES);
        $this->db->where('surat_masuk_id', $id)
            ->delete(self::TBL_HISTORIES);
        $this->db->where('duplicate_of_id', $id)
            ->update(self::TBL_SURAT, ['duplicate_of_id' => NULL]);
        $this->db->where('id', $id)
            ->delete(self::TBL_SURAT);

        return [
            'surat'            => $surat,
            'files'            => $files,
            'jumlah_disposisi' => count($disp_ids),
        ];
    }

    public function find_with_file($id)
    {
        $tblSurat = self::TBL_SURAT;
        $tblFiles = self::TBL_FILES;

        return $this->db->select(
            "sm.*,
             (SELECT f.id FROM {$tblFiles} f WHERE f.surat_masuk_id = sm.id ORDER BY f.id DESC LIMIT 1) AS file_id,
             (SELECT f.original_name FROM {$tblFiles} f WHERE f.surat_masuk_id = sm.id ORDER BY f.id DESC LIMIT 1) AS file_name",
            FALSE
        )->from("{$tblSurat} sm")->where('sm.id', (int) $id)->get()->row_array();
    }

    public function update_data($id, array $d)
    {
        $id = (int) $id;

        $this->db->where('id', $id)->update(self::TBL_SURAT, [
            'asal_nama'               => $d['asal_nama'],
            'nomor_surat'             => $d['nomor_surat'],
            'tanggal_surat'           => $d['tanggal_surat'],
            'tanggal_terima'          => $d['tanggal_terima'] . ' ' . date('H:i:s'),
            'perihal'                 => $d['perihal'],
            'arahan_menteri'          => $d['arahan_menteri'] ?: NULL,
            'arahan_sekjen_wamen'     => $d['arahan_sekjen_wamen'] ?: NULL,
            'sifat_surat'             => $d['sifat_surat'],
            'pimpinan_pemberi_arahan' => $d['pimpinan_pemberi_arahan'] ?: NULL,
            'updated_at'              => date('Y-m-d H:i:s'),
        ]);

        if (($d['pimpinan_pemberi_arahan'] ?? '') === 'SESDITJEN') {
            $this->load->model('Agenda_model');
            $this->Agenda_model->ensure_agenda_sesditjen($id);
        }
    }

    public function change_status($id, $status_baru, $keterangan, $user_id)
    {
        $tblSurat = self::TBL_SURAT;

        /** @var array<string, mixed>|null $row */
        $row = $this->db->query(
            "SELECT status FROM {$tblSurat} WHERE id = ? FOR UPDATE",
            [(int) $id]
        )->row_array();
        if (!$row) {
            throw new RuntimeException('Surat eksternal tidak ditemukan.');
        }

        $this->db->where('id', (int) $id)->update(self::TBL_SURAT, [
            'status'     => $status_baru,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->add_status_history($id, $row['status'], $status_baru, $keterangan, $user_id);
        return $row['status'];
    }

    public function get_pending_verification()
    {
        $tblSurat = self::TBL_SURAT;
        $tblUsers = self::TBL_USERS;
        $tblFiles = self::TBL_FILES;

        return $this->db->select(
            "sm.id, sm.nomor_agenda, sm.nomor_surat, sm.tanggal_surat, sm.tanggal_terima,
             sm.asal_nama, sm.perihal, sm.sifat_surat, sm.status, u.name AS pencatat,
             (SELECT COUNT(*) FROM {$tblFiles} f WHERE f.surat_masuk_id = sm.id) AS jumlah_file",
            FALSE
        )->from("{$tblSurat} sm")
         ->join("{$tblUsers} u", 'u.id = sm.created_by')
         ->where_in('sm.status', ['DITERIMA', 'DIVERIFIKASI'])
         ->order_by('sm.tanggal_terima', 'DESC')
         ->get()->result_array();
    }

    public function apply_decision($id, $action, $notes, $user_id)
    {
        if (!in_array($action, ['VERIFIKASI', 'KEMBALIKAN'], true)) {
            throw new RuntimeException('Keputusan tidak valid.');
        }

        $tblSurat = self::TBL_SURAT;

        /** @var array<string, mixed>|null $row */
        $row = $this->db->query(
            "SELECT id, status FROM {$tblSurat} WHERE id = ? FOR UPDATE",
            [(int) $id]
        )->row_array();
        if (!$row) {
            throw new RuntimeException('Surat masuk tidak ditemukan.');
        }
        if (!in_array($row['status'], ['DITERIMA', 'DIVERIFIKASI'], true)) {
            throw new RuntimeException('Status surat tidak memungkinkan verifikasi.');
        }

        $baru = ($action === 'VERIFIKASI') ? 'DIVERIFIKASI' : 'DITERIMA';

        $this->db->set('status', $baru)
                 ->set('verified_by', (int) $user_id)
                 ->set('verified_at', 'NOW()', FALSE)
                 ->set('updated_at', date('Y-m-d H:i:s'))
                 ->where('id', (int) $id)
                 ->update(self::TBL_SURAT);

        $ket = ($action === 'VERIFIKASI' ? 'Verifikasi administrasi: ' : 'Dikembalikan untuk perbaikan: ') . $notes;
        $this->add_status_history($id, $row['status'], $baru, $ket, $user_id);

        return ['status_lama' => $row['status'], 'status_baru' => $baru];
    }
}