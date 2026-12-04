<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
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
            📋 Lihat Daftar Surat Internal
        </a>
    </div>
</div>

<section class="panel pad">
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
        </span>
    </div>

    <form method="post" action="<?= site_url('surat_keluar/store') ?>" enctype="multipart/form-data">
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
            </label>

            <label>Tanggal Nota Dinas *
                <input type="date" name="tanggal_nota_dinas" required value="<?= date('Y-m-d') ?>">
            </label>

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
        </div>
    </form>
</section>