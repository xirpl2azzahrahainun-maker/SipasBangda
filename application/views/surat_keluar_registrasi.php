<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
<<<<<<< HEAD
$isOperatorUnit   = (bool) ($isOperatorUnit ?? false);
$masterDirektorat = $masterDirektorat ?? [];
$statusOptions    = $statusOptions ?? ['DIPERIKSA', 'DITANDATANGANI', 'DISPOSISI'];
$userUnitId       = (int) ($userUnitId ?? 0);
?>

<div
    style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
    <div>
        <h1 style="margin:0 0 4px;font-size:22px">Registrasi Surat Internal</h1>
        <p style="margin:0;color:#64748b;font-size:13px">
            Pencatatan Nota Dinas dan naskah dinas internal dari Direktorat Eselon II Ditjen Bina Pembangunan Daerah.
        </p>
    </div>
    <div>
        <a href="<?= site_url('surat_keluar') ?>" class="btn"
            style="background:#fff;border:1px solid #cbd5e1;color:#334155">
=======
$isOperatorUnit   = (bool)($isOperatorUnit ?? false);
$masterDirektorat = $masterDirektorat ?? [];
?>

<div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
    <div>
        <h1 style="margin:0 0 4px;font-size:22px">Registrasi Surat Internal</h1>
        <p style="margin:0;color:#64748b;font-size:13px">
            Pencatatan Nota Dinas dan naskah dinas internal dari Direktorat Eselon II di lingkungan Ditjen Bina Pembangunan Daerah.
        </p>
    </div>
    <div>
        <a href="<?= site_url('surat_keluar') ?>" class="btn" style="background:#fff;border:1px solid #cbd5e1;color:#334155">
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
            📋 Lihat Daftar Surat Internal
        </a>
    </div>
</div>

<section class="panel pad">
<<<<<<< HEAD
    <div
        style="background:#f0f7ff;border:1px solid #bfdbfe;border-radius:8px;padding:12px 16px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
        <div>
            <b style="color:#1e40af;font-size:13px">Nomor Agenda Surat Internal:</b>
            <span
                style="font-family:monospace;font-size:13px;background:#fff;padding:4px 10px;border-radius:5px;border:1px solid #93c5fd;color:#1d4ed8;font-weight:700;margin-left:8px">
                Otomatis oleh Sistem (Tahun <?= date('Y') ?>)
            </span>
        </div>
        <span style="font-size:12px;color:#64748b">
            ℹ️ Dibuat otomatis saat data disimpan.
=======
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px 16px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
        <div>
            <b style="color:#166534;font-size:13px">Nomor Agenda Surat Internal:</b>
            <span style="font-family:monospace;font-size:13px;background:#fff;padding:4px 10px;border-radius:5px;border:1px solid #86efac;color:#15803d;font-weight:700;margin-left:8px">
                Otomatis oleh Sistem (Format: 0001/[KODE_DIREKTORAT]/<?= date('Y') ?>)
            </span>
        </div>
        <span style="font-size:12px;color:#64748b">
            ℹ️ Nomor agenda dibuat otomatis per direktorat dan berbeda dari nomor Nota Dinas sumber.
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
        </span>
    </div>

    <form method="post" action="<?= site_url('surat_keluar/store') ?>" enctype="multipart/form-data">
<<<<<<< HEAD
        <input type="hidden" name="csrf_token"
            value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">

        <div class="form-grid">
            <label>Surat Dari (Direktorat Eselon II) *
                <?php if ($isOperatorUnit && $userUnitId > 0): ?>
                <input type="hidden" name="unit_pengolah_id" value="<?= $userUnitId ?>">
                <input value="Unit Pengolah Aktif (#<?= $userUnitId ?>)" disabled style="background:#f1f5f9">
                <?php else: ?>
                <select name="unit_pengolah_id" required>
                    <option value="">-- Pilih Direktorat / Unit Pengolah --</option>
                    <?php foreach ($masterDirektorat as $dir): ?>
                    <option value="<?= (int) $dir['id'] ?>">
                        <?= html_escape($dir['unit_name']) ?> (<?= html_escape($dir['unit_code']) ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
                <?php endif; ?>
            </label>

            <label>Nomor Nota Dinas *
                <input name="nomor_nota_dinas" required maxlength="180" placeholder="Contoh: 100.2.1/123/Bangda">
=======
        <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">

        <div class="form-grid">
            <label>Surat Dari (Direktorat Eselon II Ditjen Bangda) *
                <?php if ($isOperatorUnit): ?>
                    <input type="hidden" name="unit_pengolah_id" value="<?= function_exists('user_unit_id') ? user_unit_id() : '' ?>">
                    <select disabled style="background:#f1f5f9">
                        <?php foreach ($masterDirektorat as $dir): if ((int)$dir['id'] === (function_exists('user_unit_id') ? user_unit_id() : 0)): ?>
                            <option selected><?= html_escape($dir['unit_name']) ?> (<?= html_escape($dir['unit_code']) ?>)</option>
                        <?php endif; endforeach; ?>
                    </select>
                    <div class="field-hint">Terkunci otomatis sesuai unit kerja akun Anda.</div>
                <?php else: ?>
                    <select name="unit_pengolah_id" required autofocus>
                        <option value="">-- Pilih Direktorat Eselon II Pengirim --</option>
                        <?php foreach ($masterDirektorat as $dir): ?>
                            <option value="<?= $dir['id'] ?>">
                                <?= html_escape($dir['unit_name']) ?> (<?= html_escape($dir['unit_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="field-hint">Pilihan diambil dari master Direktorat resmi, bukan diketik bebas.</div>
                <?php endif; ?>
            </label>

            <label>Status Naskah Surat
                <?php if ($isOperatorUnit): ?>
                    <input type="hidden" name="status" value="DIPERIKSA">
                    <input value="Diperiksa" disabled style="background:#f1f5f9;font-weight:600">
                <?php else: ?>
                    <select name="status">
                        <?php 
                        $skOptions = function_exists('sk_status_options') ? sk_status_options() : ['DIPERIKSA'];
                        foreach ($skOptions as $st): 
                        ?>
                            <option value="<?= $st ?>"><?= html_escape(function_exists('status_text') ? status_text($st) : $st) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </label>

            <label>Nomor Nota Dinas (Nomor ND dari Direktorat) *
                <input name="nomor_nota_dinas" required maxlength="180" placeholder="Contoh: 000.1.2/123/PEIPD">
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
            </label>

            <label>Tanggal Nota Dinas *
                <input type="date" name="tanggal_nota_dinas" required value="<?= date('Y-m-d') ?>">
            </label>

<<<<<<< HEAD
            <label>Status Awal Naskah *
                <select name="status" required>
                    <?php foreach ($statusOptions as $st): ?>
                    <option value="<?= html_escape($st) ?>">
                        <?= html_escape(function_exists('status_text') ? status_text($st) : $st) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Tujuan / Penerima Surat
                <input name="tujuan_nama" maxlength="200"
                    placeholder="Contoh: Direktur Jenderal / Sesditjen (default: Sesuai Nota Dinas)">
            </label>

            <label class="wide">Perihal Surat Internal *
                <input name="perihal" required maxlength="500"
                    placeholder="Tuliskan perihal Nota Dinas / surat internal">
            </label>

            <label class="wide">Keterangan / Catatan Awal
                <textarea name="keterangan" rows="2"
                    placeholder="Catatan awal atau ringkasan tindak lanjut (opsional)"></textarea>
            </label>

            <label class="wide" style="background:#f8fafc;border:1px dashed #cbd5e1;padding:16px;border-radius:8px">
                <b style="color:#1e293b;display:block;margin-bottom:4px">📎 Upload Dokumen Nota Dinas / Naskah</b>
                <input type="file" name="dokumen_nd" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <div class="field-hint">PDF diutamakan. Maksimal 25 MB.</div>
            </label>
        </div>

        <div
            style="margin-top:20px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding-top:16px;border-top:1px solid #e2e8f0">
            <button type="submit" name="submit_action" value="save" class="btn primary" style="padding:10px 22px">
                ✓ Simpan
            </button>
            <button type="submit" name="submit_action" value="save_and_new" class="btn"
                style="background:#0284c7;color:#fff;padding:10px 20px">
                + Simpan dan Tambah Baru
            </button>
            <a href="<?= site_url('surat_keluar') ?>" class="btn"
                style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569;padding:10px 18px">
                Batal
            </a>
=======
            <label class="wide">Perihal Surat Internal *
                <input name="perihal" required maxlength="500" placeholder="Perihal atau pokok surat / Nota Dinas">
            </label>

            <label class="wide">Tujuan / Penerima Surat
                <input name="tujuan_nama" placeholder="Contoh: Gubernur / Sekretaris Jenderal / Ditjen Bina Keuda (Opsional, default: Sesuai Nota Dinas)">
            </label>

            <label class="wide">Keterangan / Informasi Surat
                <textarea name="keterangan" rows="3" placeholder="Tuliskan keterangan surat, catatan disposisi internal, atau informasi awal naskah..."></textarea>
                <div class="field-hint">Keterangan ini akan menjadi catatan awal pada Riwayat Keterangan Surat.</div>
            </label>

            <label class="wide" style="background:#f8fafc;border:1px dashed #cbd5e1;padding:16px;border-radius:8px">
                <b style="color:#1e293b;display:block;margin-bottom:4px">📎 Upload Dokumen Nota Dinas / Naskah Surat (PDF / Dokumen)</b>
                <input type="file" name="dokumen_nd" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <div class="field-hint">PDF diutamakan. Maksimal 25 MB. Unggah jika berkas fisik/elektronik tersedia.</div>
            </label>
        </div>

        <div style="margin-top:22px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding-top:16px;border-top:1px solid #e2e8f0">
            <button type="submit" name="submit_action" value="save" class="btn primary" style="padding:10px 22px">
                ✓ Simpan
            </button>
            <button type="submit" name="submit_action" value="save_and_new" class="btn" style="background:#0284c7;color:#fff;padding:10px 20px">
                + Simpan dan Tambah Baru
            </button>
            <button type="reset" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569;padding:10px 18px" onclick="if(!confirm('Reset formulir?')) return false;">
                ↺ Reset
            </button>
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
        </div>
    </form>
</section>