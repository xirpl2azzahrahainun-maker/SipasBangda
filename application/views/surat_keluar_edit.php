<<<<<<< HEAD
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 * @property CI_Loader                                 $load
 * @property Agenda_model                              $Agenda_model
 */
class Surat_keluar_model extends CI_Model
{
    private const TBL_SK        = '_surat_keluar';
    private const TBL_SK_FILES  = '_surat_keluar_files';
    private const TBL_SK_STATUS = '_surat_keluar_status_histories';
    private const TBL_SK_KET    = '_surat_keluar_keterangan_histories';
    private const TBL_UNITS     = '_units';
    private const TBL_USERS     = '_users';

    public const STATUS_OPTIONS = ['DIPERIKSA', 'DITANDATANGANI', 'DISPOSISI'];

    public function status_options($current = NULL)
    {
        $options = self::STATUS_OPTIONS;
        if ($current !== NULL && $current !== '' && !in_array($current, $options, TRUE)) {
            $options[] = $current;
        }
        return $options;
    }

    public function register(array $d, $user_id)
    {
        $this->load->model('Agenda_model');
        $unit = $d['unit'];
        $ket  = (string) ($d['keterangan'] ?? '');
        $now  = date('Y-m-d H:i:s');

        [$agenda, $year, $seq] = $this->Agenda_model->generate_sk($unit['unit_code']);

        $this->db->insert(self::TBL_SK, [
            'nomor_agenda'       => $agenda,
            'tahun_agenda'       => $year,
            'urutan_agenda'      => $seq,
            'unit_pengolah_id'   => (int) $unit['id'],
            'nomor_nota_dinas'   => $d['nomor_nota_dinas'],
            'tanggal_nota_dinas' => $d['tanggal_nota_dinas'],
            'tujuan_nama'        => $d['tujuan_nama'] ?: 'Sesuai Nota Dinas',
            'perihal'            => $d['perihal'],
            'keterangan'         => $ket !== '' ? $ket : NULL,
            'status'             => $d['status'],
            'created_by'         => (int) $user_id,
            'created_at'         => $now,
            'updated_at'         => $now,
        ]);

        $id = (int) $this->db->insert_id();

        $note = 'Registrasi surat internal dari ' . $unit['unit_name']
              . ' (Nomor ND: ' . $d['nomor_nota_dinas'] . ') telah diterima dan diregistrasi oleh petugas.';
        if ($ket !== '') {
            $note .= "\nCatatan Awal: " . $ket;
        }

        $this->add_keterangan_history($id, $note, $user_id);
        $this->add_status_history($id, NULL, $d['status'], 'Registrasi awal Nota Dinas dari ' . $unit['unit_code'], $user_id);

        $no_disp = $this->Agenda_model->ensure_nomor_disposisi_sk($id);

        return [
            'id'              => $id,
            'agenda'          => $agenda,
            'nomor_disposisi' => $no_disp,
        ];
    }

    public function add_status_history($sk_id, $status_lama, $status_baru, $keterangan, $user_id)
    {
        return $this->db->insert(self::TBL_SK_STATUS, [
            'surat_keluar_id' => (int) $sk_id,
            'status_lama'     => $status_lama,
            'status_baru'     => $status_baru,
            'keterangan'      => $keterangan,
            'changed_by'      => (int) $user_id,
            'created_at'      => date('Y-m-d H:i:s'),
        ]);
    }

    public function add_keterangan_history($sk_id, $keterangan, $user_id)
    {
        return $this->db->insert(self::TBL_SK_KET, [
            'surat_keluar_id' => (int) $sk_id,
            'keterangan'      => $keterangan,
            'created_by'      => (int) $user_id,
            'created_at'      => date('Y-m-d H:i:s'),
        ]);
    }

    public function add_file($sk_id, array $f, $user_id)
    {
        $kategori = $f['kategori_file'] ?? 'NOTA_DINAS';

        $row = $this->db->select_max('version_no', 'v')
            ->where(['surat_keluar_id' => (int) $sk_id, 'kategori_file' => $kategori])
            ->get(self::TBL_SK_FILES)->row_array();

        return $this->db->insert(self::TBL_SK_FILES, [
            'surat_keluar_id' => (int) $sk_id,
            'kategori_file'   => $kategori,
            'original_name'   => $f['original_name'],
            'storage_path'    => $f['storage_path'],
            'mime_type'       => $f['mime_type'],
            'size_bytes'      => (int) $f['size_bytes'],
            'sha256'          => $f['sha256'] ?: NULL,
            'version_no'      => (int) ($row['v'] ?? 0) + 1,
            'uploaded_by'     => (int) $user_id,
            'created_at'      => date('Y-m-d H:i:s'),
        ]);
    }

    public function search($q = '', $unit_id = 0, $limit = 200)
    {
        $tblSk    = self::TBL_SK;
        $tblUnits = self::TBL_UNITS;
        $tblFiles = self::TBL_SK_FILES;
        $tblKet   = self::TBL_SK_KET;

        $this->db->select(
            "sk.*, up.unit_name AS nama_unit_pengolah, up.unit_code AS kode_unit_pengolah,
             (SELECT f.id FROM {$tblFiles} f WHERE f.surat_keluar_id = sk.id ORDER BY f.id DESC LIMIT 1) AS file_id,
             (SELECT f.original_name FROM {$tblFiles} f WHERE f.surat_keluar_id = sk.id ORDER BY f.id DESC LIMIT 1) AS file_name,
             (SELECT COUNT(*) FROM {$tblKet} kh WHERE kh.surat_keluar_id = sk.id) AS count_histories",
            FALSE
        )->from("{$tblSk} sk")->join("{$tblUnits} up", 'up.id = sk.unit_pengolah_id', 'left');

        if ($q !== '') {
            $lk = $this->db->escape('%' . $q . '%');
            $this->db->where(
                "(sk.nomor_agenda ILIKE {$lk} OR sk.nomor_nota_dinas ILIKE {$lk}
                  OR sk.nomor_surat ILIKE {$lk} OR sk.perihal ILIKE {$lk}
                  OR up.unit_name ILIKE {$lk} OR sk.keterangan ILIKE {$lk})",
                NULL,
                FALSE
            );
        }

        if ((int) $unit_id > 0) {
            $this->db->where('sk.unit_pengolah_id', (int) $unit_id);
        }

        return $this->db->order_by('sk.created_at', 'DESC')
                        ->order_by('sk.id', 'DESC')
                        ->limit((int) $limit)
                        ->get()->result_array();
    }

    public function get_keterangan_rows(array $ids)
    {
        $ids = array_map('intval', $ids);
        if (!$ids) {
            return [];
        }

        return $this->db->select('kh.surat_keluar_id, kh.keterangan, kh.created_at, u.name AS nama_petugas')
            ->from(self::TBL_SK_KET . ' kh')
            ->join(self::TBL_USERS . ' u', 'u.id = kh.created_by', 'left')
            ->where_in('kh.surat_keluar_id', $ids)
            ->order_by('kh.created_at', 'ASC')
            ->order_by('kh.id', 'ASC')
            ->get()->result_array();
    }

    public function find_with_unit($id)
    {
        $tblSk    = self::TBL_SK;
        $tblUnits = self::TBL_UNITS;
        $tblFiles = self::TBL_SK_FILES;

        return $this->db->select(
            "sk.*, up.unit_name AS nama_unit_pengolah, up.unit_code AS kode_unit_pengolah,
             (SELECT f.id FROM {$tblFiles} f WHERE f.surat_keluar_id = sk.id ORDER BY f.id DESC LIMIT 1) AS file_id,
             (SELECT f.original_name FROM {$tblFiles} f WHERE f.surat_keluar_id = sk.id ORDER BY f.id DESC LIMIT 1) AS file_name",
            FALSE
        )->from("{$tblSk} sk")
         ->join("{$tblUnits} up", 'up.id = sk.unit_pengolah_id', 'left')
         ->where('sk.id', (int) $id)
         ->get()->row_array();
    }

    public function update_data($id, array $d, $user_id)
    {
        $id = (int) $id;
        $this->load->model('Agenda_model');
        $tblSk = self::TBL_SK;

        $lama = $this->db->query("SELECT status FROM {$tblSk} WHERE id = ? FOR UPDATE", [$id])->row_array();
        if (!$lama) {
            throw new RuntimeException('Surat internal tidak ditemukan.');
        }

        $this->db->where('id', $id)->update(self::TBL_SK, [
            'unit_pengolah_id'   => (int) $d['unit_pengolah_id'],
            'nomor_nota_dinas'   => $d['nomor_nota_dinas'],
            'tanggal_nota_dinas' => $d['tanggal_nota_dinas'],
            'tujuan_nama'        => $d['tujuan_nama'] ?: 'Sesuai Nota Dinas',
            'perihal'            => $d['perihal'],
            'status'             => $d['status'],
            'nomor_surat'        => $d['nomor_surat'] ?: NULL,
            'tanggal_surat'      => $d['tanggal_surat'] ?: NULL,
            'updated_at'         => date('Y-m-d H:i:s'),
        ]);

        if ($d['status'] !== $lama['status']) {
            $this->add_status_history($id, $lama['status'], $d['status'], 'Status diubah melalui Edit Surat Internal', $user_id);
        }

        $note = 'Perubahan data surat internal dilakukan oleh petugas.';
        if (trim((string) ($d['catatan_perubahan'] ?? '')) !== '') {
            $note .= "\nCatatan Perubahan: " . trim((string) $d['catatan_perubahan']);
        }
        $this->add_keterangan_history($id, $note, $user_id);

        return $this->Agenda_model->ensure_nomor_disposisi_sk($id);
    }

    public function get_options_for_history($unit_id = 0)
    {
        $this->db->select('sk.id, sk.nomor_agenda, sk.nomor_nota_dinas, sk.perihal, up.unit_name, up.unit_code')
                 ->from(self::TBL_SK . ' sk')
                 ->join(self::TBL_UNITS . ' up', 'up.id = sk.unit_pengolah_id', 'left');

        if ((int) $unit_id > 0) {
            $this->db->where('sk.unit_pengolah_id', (int) $unit_id);
        }

        return $this->db->order_by('sk.created_at', 'DESC')->order_by('sk.id', 'DESC')
                        ->limit(250)->get()->result_array();
    }

    public function get_keterangan_history($sk_id)
    {
        return $this->db->select('kh.*, u.name AS nama_petugas')
            ->from(self::TBL_SK_KET . ' kh')
            ->join(self::TBL_USERS . ' u', 'u.id = kh.created_by', 'left')
            ->where('kh.surat_keluar_id', (int) $sk_id)
            ->order_by('kh.created_at', 'ASC')
            ->order_by('kh.id', 'ASC')
            ->get()->result_array();
    }

    public function add_progress($sk_id, $kategori, $catatan, $status_baru, $user_id, $restrict_unit_id = 0)
    {
        $sk_id = (int) $sk_id;
        $this->load->model('Agenda_model');
        $tblSk = self::TBL_SK;

        if (!in_array($kategori, ['Diperiksa', 'Selesai', 'Dikembalikan'], TRUE)) {
            $kategori = 'Diperiksa';
        }

        $row = $this->db->query(
            "SELECT id, status, nomor_agenda, unit_pengolah_id FROM {$tblSk} WHERE id = ? FOR UPDATE",
            [$sk_id]
        )->row_array();
        if (!$row) {
            throw new RuntimeException('Surat internal tidak ditemukan.');
        }

        if ((int) $restrict_unit_id > 0) {
            if ((int) $row['unit_pengolah_id'] !== (int) $restrict_unit_id) {
                throw new RuntimeException('Anda tidak berwenang memperbarui riwayat surat internal milik unit lain.');
            }
            $status_baru = '';
        }

        if ($status_baru !== '' && !in_array($status_baru, $this->status_options($row['status']), TRUE)) {
            $status_baru = '';
        }

        $full = '[' . $kategori . '] ' . $catatan;
        $this->add_keterangan_history($sk_id, $full, $user_id);

        $this->db->set('keterangan', $catatan)
                 ->set('updated_at', date('Y-m-d H:i:s'));
        if ($status_baru !== '' && $status_baru !== $row['status']) {
            $this->db->set('status', $status_baru);
            $this->add_status_history($sk_id, $row['status'], $status_baru, $full, $user_id);
        }
        $this->db->where('id', $sk_id)->update(self::TBL_SK);

        return [
            'nomor_agenda'    => $row['nomor_agenda'],
            'nomor_disposisi' => $this->Agenda_model->ensure_nomor_disposisi_sk($sk_id),
        ];
    }

    public function get_pending_verification()
    {
        $tblSk    = self::TBL_SK;
        $tblUsers = self::TBL_USERS;
        $tblFiles = self::TBL_SK_FILES;

        return $this->db->select(
            "sk.id, sk.nomor_agenda, sk.nomor_surat, sk.tujuan_nama, sk.perihal, sk.sifat_surat,
             sk.status, u.name AS pencatat,
             (SELECT COUNT(*) FROM {$tblFiles} f WHERE f.surat_keluar_id = sk.id) AS jumlah_file",
            FALSE
        )->from("{$tblSk} sk")
         ->join("{$tblUsers} u", 'u.id = sk.created_by', 'left')
         ->where_in('sk.status', ['KONSEP', 'DIPERIKSA', 'MENUNGGU_PERSETUJUAN'])
         ->order_by('sk.created_at', 'DESC')
         ->get()->result_array();
    }

    public function apply_decision($id, $action, $notes, $user_id, $user_name)
    {
        $map = [
            'PERIKSA' => ['KONSEP', 'DIPERIKSA'],
            'SETUJUI' => ['MENUNGGU_PERSETUJUAN', 'DISETUJUI'],
            'TOLAK'   => ['MENUNGGU_PERSETUJUAN', 'DIPERIKSA'],
            'REVISI'  => ['DIPERIKSA', 'DIPERIKSA'],
        ];
        if (!isset($map[$action])) {
            throw new RuntimeException('Keputusan tidak valid.');
        }

        $tblSk = self::TBL_SK;
        $row = $this->db->query(
            "SELECT id, status FROM {$tblSk} WHERE id = ? FOR UPDATE",
            [(int) $id]
        )->row_array();
        if (!$row) {
            throw new RuntimeException('Surat keluar tidak ditemukan.');
        }

        [$diharapkan, $baru] = $map[$action];
        if ($row['status'] !== $diharapkan) {
            throw new RuntimeException('Status surat keluar tidak sesuai dengan tahap keputusan.');
        }

        $this->db->set('status', $baru)
                 ->set('updated_at', date('Y-m-d H:i:s'));
        if ($action === 'SETUJUI') {
            $this->db->set('tanggal_persetujuan', date('Y-m-d H:i:s'))
                     ->set('nama_pejabat_penyetuju', $user_name);
        }
        $this->db->where('id', (int) $id)->update(self::TBL_SK);

        $this->add_status_history($id, $row['status'], $baru, $action . ': ' . $notes, $user_id);

        return ['status_lama' => $row['status'], 'status_baru' => $baru];
    }
}
=======
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$surat            = $surat ?? [];
$isOperatorUnit   = (bool)($isOperatorUnit ?? false);
$masterDirektorat = $masterDirektorat ?? [];
?>

<div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
    <div>
        <h1 style="margin:0 0 4px;font-size:22px">Edit Surat Internal: <?= html_escape($surat['nomor_agenda'] ?? '') ?></h1>
        <p style="margin:0;color:#64748b;font-size:13px">
            Perbarui data Nota Dinas atau naskah surat internal yang telah diregistrasi.
        </p>
    </div>
    <div>
        <a href="<?= site_url('surat_keluar') ?>" class="btn" style="background:#fff;border:1px solid #cbd5e1;color:#334155">
            ← Kembali ke Daftar Surat Internal
        </a>
    </div>
</div>

<section class="panel pad">
    <form method="post" action="<?= site_url('surat_keluar/update/' . (int)($surat['id'] ?? 0)) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">

        <div class="form-grid">
            <label>Nomor Agenda (Terkunci oleh Sistem)
                <input value="<?= html_escape($surat['nomor_agenda'] ?? '') ?>" disabled style="background:#f1f5f9;font-family:monospace;font-weight:700;color:#1e40af">
            </label>

            <label>Surat Dari (Direktorat Eselon II) *
                <?php if ($isOperatorUnit): ?>
                    <input type="hidden" name="unit_pengolah_id" value="<?= function_exists('user_unit_id') ? user_unit_id() : '' ?>">
                    <input value="<?= html_escape(($surat['nama_unit_pengolah'] ?? '-') . ' (' . ($surat['kode_unit_pengolah'] ?? '') . ')') ?>" disabled style="background:#f1f5f9">
                <?php else: ?>
                    <select name="unit_pengolah_id" required>
                        <?php foreach ($masterDirektorat as $dir): ?>
                            <option value="<?= $dir['id'] ?>" <?= ((int)($surat['unit_pengolah_id'] ?? 0) === (int)$dir['id']) ? 'selected' : '' ?>>
                                <?= html_escape($dir['unit_name']) ?> (<?= html_escape($dir['unit_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </label>

            <label>Nomor Nota Dinas *
                <input name="nomor_nota_dinas" required maxlength="180" value="<?= html_escape($surat['nomor_nota_dinas'] ?? '') ?>">
            </label>

            <label>Tanggal Nota Dinas *
                <input type="date" name="tanggal_nota_dinas" required value="<?= html_escape(!empty($surat['tanggal_nota_dinas']) ? date('Y-m-d', strtotime($surat['tanggal_nota_dinas'])) : date('Y-m-d')) ?>">
            </label>

            <label class="wide">Perihal Surat Internal *
                <input name="perihal" required maxlength="500" value="<?= html_escape($surat['perihal'] ?? '') ?>">
            </label>

            <label>Tujuan / Penerima Surat
                <input name="tujuan_nama" value="<?= html_escape($surat['tujuan_nama'] ?? '') ?>">
            </label>

            <label>Status Naskah
                <?php if ($isOperatorUnit): ?>
                    <input type="hidden" name="status" value="<?= html_escape($surat['status'] ?? '') ?>">
                    <input value="<?= html_escape(function_exists('status_text') ? status_text($surat['status'] ?? '') : ($surat['status'] ?? '')) ?>" disabled style="background:#f1f5f9;font-weight:600">
                <?php else: ?>
                    <select name="status">
                        <?php 
                        $statusOptions = function_exists('sk_status_options') ? sk_status_options($surat['status'] ?? '') : [];
                        foreach ($statusOptions as $st): 
                        ?>
                            <option value="<?= $st ?>" <?= (($surat['status'] ?? '') === $st) ? 'selected' : '' ?>>
                                <?= html_escape(function_exists('status_text') ? status_text($st) : $st) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </label>

            <label>Nomor Surat Resmi (Jika Sudah Terbit)
                <input name="nomor_surat" value="<?= html_escape($surat['nomor_surat'] ?? '') ?>" placeholder="Contoh: 100.2.1/4321/Bangda">
            </label>

            <label>Tanggal Surat Resmi
                <input type="date" name="tanggal_surat" value="<?= !empty($surat['tanggal_surat']) ? html_escape(date('Y-m-d', strtotime($surat['tanggal_surat']))) : '' ?>">
            </label>

            <label class="wide">Alasan / Catatan Perubahan (Akan masuk ke Riwayat)
                <textarea name="catatan_perubahan" rows="2" placeholder="Tuliskan catatan perbaikan data yang dilakukan..."></textarea>
            </label>

            <label class="wide" style="background:#f8fafc;border:1px dashed #cbd5e1;padding:16px;border-radius:8px">
                <b style="color:#1e293b;display:block;margin-bottom:4px">📎 Dokumen Nota Dinas / Naskah Surat Terlampir</b>
                <?php if (!empty($surat['file_id'])): ?>
                    <div style="margin-bottom:8px;font-size:12px;color:#0284c7">
                        Berkas saat ini: <b><?= html_escape($surat['file_name'] ?? '') ?></b> 
                        (<a href="<?= site_url('file_download?type=SURAT_KELUAR&id=' . (int)$surat['file_id']) ?>" target="_blank">Unduh / Pratinjau Dokumen</a>)
                    </div>
                <?php endif; ?>
                <input type="file" name="dokumen_nd" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <div class="field-hint">Pilih berkas baru hanya jika ingin mengganti dokumen yang tersimpan.</div>
            </label>
        </div>

        <div style="margin-top:20px;display:flex;gap:10px;align-items:center;padding-top:16px;border-top:1px solid #e2e8f0">
            <button type="submit" class="btn primary" style="padding:10px 22px">
                Simpan Perubahan
            </button>
            <a href="<?= site_url('surat_keluar') ?>" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569">
                Batal
            </a>
        </div>
    </form>
</section>
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
