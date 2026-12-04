<?php 

defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php

$selectedSmId      = (int) ($selectedSmId ?? 0);
$selectedSurat     = $selectedSurat ?? null;
$canManage         = (bool) ($canManage ?? true);
$checkOptionsSes   = $checkOptionsSes ?? [];
$direktorat        = $direktorat ?? [];
$tujuanPerPemberi  = $tujuanPerPemberi ?? [];
$unitsEselon2      = $unitsEselon2 ?? [];
$daftarSuratMasuk  = $daftarSuratMasuk ?? [];
$existingDisposisi = $existingDisposisi ?? [];
$uploadedDispFiles = $uploadedDispFiles ?? [];
<<<<<<< HEAD
$flashSuccess      = (string) ($flashSuccess ?? '');
$flashError        = (string) ($flashError ?? '');
=======
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db

$renderStatusText = static function (?string $st): string {
    if (function_exists('status_text')) {
        return (string) status_text($st);
    }
    return ucwords(strtolower(str_replace('_', ' ', (string) $st)));
};
?> <<<<<<< HEAD <div
    style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
    <div>
        <h1 style="margin:0 0 4px;font-size:22px">Lembar Disposisi Surat Eksternal</h1>
        <p style="margin:0;color:#64748b;font-size:13px">
            Pencatatan instruksi pimpinan, distribusi ke unit pengolah Eselon I/II, pratinjau data registrasi, dan cetak
            lembar disposisi kedinasan.
        </p>
    </div>
    <?php if ($selectedSmId > 0): ?>
    <div style="display:flex;gap:8px">
        <a href="<?= site_url('cetak_disposisi?id=' . $selectedSmId) ?>" target="_blank" class="btn"
            style="background:#16a34a;color:#fff">
            🖨️ Cetak Lembar Disposisi
        </a>
        <a href="<?= site_url('surat_masuk') ?>" class="btn"
            style="background:#fff;border:1px solid #cbd5e1;color:#334155">
            📋 Daftar Surat Eksternal
        </a>
    </div>
    <?php endif; ?>
    </div>

    <?php if ($flashSuccess !== ''): ?>
    <div
        style="background:#dcfce7;color:#166534;border:1px solid #86efac;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13px;font-weight:600">
        <?= html_escape($flashSuccess) ?>
    </div>
    <?php endif; ?>

    <?php if ($flashError !== ''): ?>
    <div
        style="background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13px;font-weight:600">
        <?= html_escape($flashError) ?>
    </div>
    <?php endif; ?>

    =======
    <div
        style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
        <div>
            <h1 style="margin:0 0 4px;font-size:22px">Lembar Disposisi Surat Eksternal</h1>
            <p style="margin:0;color:#64748b;font-size:13px">
                Pencatatan instruksi pimpinan, distribusi ke unit pengolah Eselon I/II, pratinjau data registrasi, dan
                cetak lembar disposisi kedinasan.
            </p>
        </div>
        <?php if ($selectedSmId > 0): ?>
        <div style="display:flex;gap:8px">
            <a href="<?= site_url('cetak_disposisi?id=' . $selectedSmId) ?>" target="_blank" class="btn"
                style="background:#16a34a;color:#fff">
                🖨️ Cetak Lembar Disposisi
            </a>
            <a href="<?= site_url('surat_masuk') ?>" class="btn"
                style="background:#fff;border:1px solid #cbd5e1;color:#334155">
                📋 Daftar Surat Eksternal
            </a>
        </div>
        <?php endif; ?>
    </div>

    >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
    <section class="panel pad" style="margin-bottom:20px">
        <label style="font-weight:700;font-size:14px;color:#0f172a;display:block;margin-bottom:8px">
            Pilih Surat Eksternal yang Didisposisikan:
        </label>
        <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
            <<<<<<< HEAD <select id="pilihSuratSelect"
                style="flex:1;min-width:320px;padding:10px;border-radius:7px;border:1px solid #cbd5e1;font-size:13px"
                onchange="if(this.value) window.location.href='<?= site_url('lembar_disposisi?surat_masuk_id=') ?>'+this.value">
                <option value="">-- Pilih Surat Eksternal untuk Mengisi / Melihat Lembar Disposisi --</option>
                <?php foreach ($daftarSuratMasuk as $smItem): ?>
                <option value="<?= $smItem['id'] ?>" <?= ($selectedSmId === (int)$smItem['id']) ? 'selected' : '' ?>>
                    <?= html_escape($smItem['nomor_agenda'] . ' — ' . $smItem['asal_nama'] . ' — ' . $smItem['nomor_surat'] . ' (' . mb_strimwidth($smItem['perihal'], 0, 45, '...') . ')') ?>
                </option>
                <?php endforeach; ?>
                </select>
                <?php if ($selectedSmId > 0): ?>
                <a href="<?= site_url('lembar_disposisi') ?>" class="btn"
                    style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569">
                    Reset Pilihan
                </a>
                =======
                <select id="pilihSuratSelect"
                    style="flex:1;min-width:320px;padding:10px;border-radius:7px;border:1px solid #cbd5e1;font-size:13px"
                    onchange="if(this.value) window.location.href='<?= site_url('lembar_disposisi?surat_masuk_id=') ?>'+this.value">
                    <option value="">-- Pilih Surat Eksternal untuk Mengisi / Melihat Lembar Disposisi --</option>
                    <?php foreach ($daftarSuratMasuk as $smItem): ?>
                    <option value="<?= $smItem['id'] ?>"
                        <?= ($selectedSmId === (int)$smItem['id']) ? 'selected' : '' ?>>
                        <?= html_escape($smItem['nomor_agenda'] . ' — ' . $smItem['asal_nama'] . ' — ' . $smItem['nomor_surat'] . ' (' . mb_strimwidth($smItem['perihal'], 0, 45, '...') . ')') ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($selectedSmId > 0): ?>
                <a href="<?= site_url('lembar_disposisi') ?>" class="btn"
                    style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569">
                    Reset Pilihan
                </a>
                >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                <?php endif; ?>
        </div>
    </section>

    <?php if ($selectedSurat): ?>
    <<<<<<< HEAD <div
        style="background:#fff;border:1px solid #bfdbfe;border-left:5px solid #2563eb;border-radius:9px;padding:18px 22px;margin-bottom:22px;box-shadow:0 1px 4px rgba(0,0,0,0.04)">
        <div
            style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;margin-bottom:12px">
            <div>
                <span
                    style="font-family:monospace;font-size:14px;font-weight:700;background:#dbeafe;color:#1e40af;padding:3px 8px;border-radius:4px">
                    <?= html_escape($selectedSurat['nomor_agenda'] ?? '') ?>
                </span>
                <span class="status blue"
                    style="margin-left:8px"><?= html_escape($renderStatusText($selectedSurat['status'] ?? '')) ?></span>
                <h3 style="margin:8px 0 4px;font-size:16px;color:#0f172a">
                    <?= html_escape($selectedSurat['perihal'] ?? '') ?></h3>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="<?= site_url('cetak_disposisi?id=' . $selectedSurat['id']) ?>" target="_blank"
                    class="btn small" style="background:#2563eb;color:#fff"
                    title="Format lembar mengikuti Pimpinan Pemberi Arahan pada registrasi surat (Dirjen / Sesditjen / Kasubbag TU Pimpinan)">
                    =======
                    <div
                        style="background:#fff;border:1px solid #bfdbfe;border-left:5px solid #2563eb;border-radius:9px;padding:18px 22px;margin-bottom:22px;box-shadow:0 1px 4px rgba(0,0,0,0.04)">
                        <div
                            style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;margin-bottom:12px">
                            <div>
                                <span
                                    style="font-family:monospace;font-size:14px;font-weight:700;background:#dbeafe;color:#1e40af;padding:3px 8px;border-radius:4px">
                                    <?= html_escape($selectedSurat['nomor_agenda'] ?? '') ?>
                                </span>
                                <span class="status blue"
                                    style="margin-left:8px"><?= html_escape($renderStatusText($selectedSurat['status'] ?? '')) ?></span>
                                <h3 style="margin:8px 0 4px;font-size:16px;color:#0f172a">
                                    <?= html_escape($selectedSurat['perihal'] ?? '') ?></h3>
                            </div>
                            <div style="display:flex;gap:8px;flex-wrap:wrap">
                                <a href="<?= site_url('cetak_disposisi?id=' . $selectedSurat['id']) ?>" target="_blank"
                                    class="btn small" style="background:#2563eb;color:#fff"
                                    title="Format lembar mengikuti Pimpinan Pemberi Arahan pada registrasi surat (Dirjen / Sesditjen / Kasubbag TU Pimpinan)">
                                    >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                                    🖨️ Cetak Lembar Disposisi
                                </a>
                            </div>
                        </div>

                        <<<<<<< HEAD <div
                            style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;background:#f8fafc;padding:12px 16px;border-radius:6px;border:1px solid #e2e8f0;font-size:13px">
                            =======
                            <div
                                style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;background:#f8fafc;padding:12px 16px;border-radius:6px;border:1px solid #e2e8f0;font-size:13px">
                                >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                                <div>
                                    <span class="muted" style="display:block;font-size:11px">Surat Dari
                                        (Pengirim):</span>
                                    <b style="color:#0f172a"><?= html_escape($selectedSurat['asal_nama'] ?? '') ?></b>
                                </div>
                                <div>
                                    <span class="muted" style="display:block;font-size:11px">Nomor Surat Asli:</span>
                                    <b style="color:#0f172a"><?= html_escape($selectedSurat['nomor_surat'] ?? '') ?></b>
                                </div>
                                <div>
                                    <span class="muted" style="display:block;font-size:11px">Tanggal Surat:</span>
                                    <b><?= !empty($selectedSurat['tanggal_surat']) ? date('d F Y', strtotime($selectedSurat['tanggal_surat'])) : '-' ?></b>
                                </div>
                                <div>
                                    <span class="muted" style="display:block;font-size:11px">Tanggal Diterima
                                        ULA:</span>
                                    <b><?= !empty($selectedSurat['tanggal_terima']) ? date('d F Y', strtotime($selectedSurat['tanggal_terima'])) : '-' ?></b>
                                </div>
                            </div>

                            <?php if (!empty($selectedSurat['arahan_menteri']) || !empty($selectedSurat['arahan_sekjen_wamen'])): ?>
                            <<<<<<< HEAD <div
                                style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:10px;margin-top:12px">
                                <?php if (!empty($selectedSurat['arahan_menteri'])): ?>
                                <div
                                    style="background:#fefce8;color:#854d0e;padding:8px 12px;border-radius:6px;font-size:12px;border:1px solid #fef08a">
                                    <b>🏛️ Arahan Menteri:</b> <?= html_escape($selectedSurat['arahan_menteri']) ?>
                                </div>
                                <?php endif; ?>
                                <?php if (!empty($selectedSurat['arahan_sekjen_wamen'])): ?>
                                <div
                                    style="background:#f0fdf4;color:#166534;padding:8px 12px;border-radius:6px;font-size:12px;border:1px solid #bbf7d0">
                                    <b>🏛️ Arahan Sekjen / Wamen:</b>
                                    <?= html_escape($selectedSurat['arahan_sekjen_wamen']) ?>
                                </div>
                                <?php endif; ?>
                    </div>
                    =======
                    <div
                        style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:10px;margin-top:12px">
                        <?php if (!empty($selectedSurat['arahan_menteri'])): ?>
                        <div
                            style="background:#fefce8;color:#854d0e;padding:8px 12px;border-radius:6px;font-size:12px;border:1px solid #fef08a">
                            <b>🏛️ Arahan Menteri:</b> <?= html_escape($selectedSurat['arahan_menteri']) ?>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($selectedSurat['arahan_sekjen_wamen'])): ?>
                        <div
                            style="background:#f0fdf4;color:#166534;padding:8px 12px;border-radius:6px;font-size:12px;border:1px solid #bbf7d0">
                            <b>🏛️ Arahan Sekjen / Wamen:</b> <?= html_escape($selectedSurat['arahan_sekjen_wamen']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                    <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($selectedSmId > 0 && !empty($existingDisposisi)): ?>
            <section class="panel pad" style="margin-bottom:22px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                    <div>
                        <<<<<<< HEAD <h2 style="margin:0 0 2px;font-size:16px">Lembar Disposisi yang Sudah Tercatat
                            (<?= count($existingDisposisi) ?>)</h2>
                            <p class="muted" style="margin:0;font-size:12px">Riwayat arahan pimpinan yang telah disimpan
                                untuk surat
                                ini.</p>
                            =======
                            <h2 style="margin:0 0 2px;font-size:16px">Lembar Disposisi yang Sudah Tercatat
                                (<?= count($existingDisposisi) ?>)</h2>
                            <p class="muted" style="margin:0;font-size:12px">Riwayat arahan pimpinan yang telah disimpan
                                untuk surat ini.</p>
                            >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:12px">
                    <?php foreach ($existingDisposisi as $ed): ?>
                    <<<<<<< HEAD <div
                        style="background:#fff;border:1px solid #cbd5e1;border-radius:8px;padding:16px;box-shadow:0 1px 3px rgba(0,0,0,0.03)">
                        <div
                            style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:8px;margin-bottom:8px">
                            <div>
                                <span
                                    style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:12px;background:#dbeafe;color:#1e40af">
                                    <?= html_escape($ed['tingkat_pemberi_arahan'] ?? '') ?>
                                </span>
                                <b
                                    style="font-size:14px;color:#0f172a;margin-left:6px"><?= html_escape($ed['nama_pemberi_arahan'] ?? '') ?></b>
                                <?php if (!empty($ed['nomor_agenda_sesditjen'])): ?>
                                <span
                                    style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:12px;background:#dcfce7;color:#166534;margin-left:6px">
                                    No. Agenda Sesditjen: <?= html_escape($ed['nomor_agenda_sesditjen']) ?>
                                </span>
                                <?php endif; ?>
                            </div>
                            <div style="font-size:12px;color:#64748b">
                                📅
                                <?= !empty($ed['tanggal_disposisi']) ? date('d M Y, H:i', strtotime($ed['tanggal_disposisi'])) : '-' ?>
                            </div>
                        </div>

                        <div
                            style="background:#f8fafc;border-left:3px solid #2563eb;padding:10px 14px;border-radius:4px;margin-bottom:10px">
                            <b style="font-size:12px;color:#475569;display:block;margin-bottom:4px">Isi Arahan &
                                Instruksi:</b>
                            <div style="font-size:13px;color:#1e293b;white-space:pre-wrap;line-height:1.5">
                                <?= html_escape($ed['instruksi'] ?? '') ?></div>
                        </div>

                        <div style="font-size:12px;color:#475569">
                            <b>Diteruskan Kepada:</b>
                            <?php foreach ($ed['targets'] ?? [] as $tgt): ?>
                            <span
                                style="display:inline-block;background:#e2e8f0;padding:2px 8px;border-radius:4px;font-weight:600;margin:2px 4px;font-size:11px">
                                <?= html_escape($tgt['unit_name'] ?? '') ?>
                            </span>
                            <?php endforeach; ?>
                        </div>
                </div>
                =======
                <div
                    style="background:#fff;border:1px solid #cbd5e1;border-radius:8px;padding:16px;box-shadow:0 1px 3px rgba(0,0,0,0.03)">
                    <div
                        style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:8px;margin-bottom:8px">
                        <div>
                            <span
                                style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:12px;background:#dbeafe;color:#1e40af">
                                <?= html_escape($ed['tingkat_pemberi_arahan'] ?? '') ?>
                            </span>
                            <b
                                style="font-size:14px;color:#0f172a;margin-left:6px"><?= html_escape($ed['nama_pemberi_arahan'] ?? '') ?></b>
                            <?php if (!empty($ed['nomor_agenda_sesditjen'])): ?>
                            <span
                                style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:12px;background:#dcfce7;color:#166534;margin-left:6px">
                                No. Agenda Sesditjen: <?= html_escape($ed['nomor_agenda_sesditjen']) ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <div style="font-size:12px;color:#64748b">
                            📅
                            <?= !empty($ed['tanggal_disposisi']) ? date('d M Y, H:i', strtotime($ed['tanggal_disposisi'])) : '-' ?>
                        </div>
                    </div>

                    <div
                        style="background:#f8fafc;border-left:3px solid #2563eb;padding:10px 14px;border-radius:4px;margin-bottom:10px">
                        <b style="font-size:12px;color:#475569;display:block;margin-bottom:4px">Isi Arahan &
                            Instruksi:</b>
                        <div style="font-size:13px;color:#1e293b;white-space:pre-wrap;line-height:1.5">
                            <?= html_escape($ed['instruksi'] ?? '') ?></div>
                    </div>

                    <div style="font-size:12px;color:#475569">
                        <b>Diteruskan Kepada:</b>
                        <?php foreach ($ed['targets'] ?? [] as $tgt): ?>
                        <span
                            style="display:inline-block;background:#e2e8f0;padding:2px 8px;border-radius:4px;font-weight:600;margin:2px 4px;font-size:11px">
                            <?= html_escape($tgt['unit_name'] ?? '') ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
                >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                <?php endforeach; ?>
        </div>
        </section>
        <?php endif; ?>

        <?php if ($canManage): ?>
        <section class="panel pad">
            <h2 style="margin-top:0">
                <?= $selectedSurat ? 'Input Lembar Disposisi: ' . html_escape($selectedSurat['nomor_agenda']) : 'Input Lembar Disposisi Pimpinan' ?>
            </h2>
            <p class="muted" style="font-size:13px;margin:0 0 16px">
                <<<<<<< HEAD Catat tanggal disposisi, arahan pimpinan, pilih unit tujuan penerima disposisi, petunjuk
                    tindak lanjut, dan unggah berkas disposisi bertanda tangan. </p>

                    <form method="post" action="<?= site_url('lembar_disposisi/store') ?>"
                        enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token"
                            value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">

                        <?php if (!$selectedSurat): ?>
                        <div style="margin-bottom:16px">
                            <label>Pilih Surat Eksternal Terlebih Dahulu *
                                <select name="surat_masuk_id" required>
                                    <option value="">-- Pilih Surat Eksternal --</option>
                                    <?php foreach ($daftarSuratMasuk as $smItem): ?>
                                    <option value="<?= $smItem['id'] ?>">
                                        <?= html_escape($smItem['nomor_agenda'] . ' — ' . $smItem['asal_nama'] . ' — ' . $smItem['perihal']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                        </div>
                        <?php else: ?>
                        <input type="hidden" name="surat_masuk_id" value="<?= $selectedSurat['id'] ?>">
                        =======
                        Catat tanggal disposisi, arahan pimpinan, pilih unit tujuan penerima disposisi, petunjuk tindak
                        lanjut, dan unggah berkas disposisi bertanda tangan.
            </p>

            <form method="post" action="<?= site_url('lembar_disposisi/store') ?>" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token"
                    value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">

                <?php if (!$selectedSurat): ?>
                <div style="margin-bottom:16px">
                    <label>Pilih Surat Eksternal Terlebih Dahulu *
                        <select name="surat_masuk_id" required>
                            <option value="">-- Pilih Surat Eksternal --</option>
                            <?php foreach ($daftarSuratMasuk as $smItem): ?>
                            <option value="<?= $smItem['id'] ?>">
                                <?= html_escape($smItem['nomor_agenda'] . ' — ' . $smItem['asal_nama'] . ' — ' . $smItem['perihal']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>
                <?php else: ?>
                <input type="hidden" name="surat_masuk_id" value="<?= $selectedSurat['id'] ?>">
                >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                <?php endif; ?>

                <div class="form-grid">
                    <label>Tanggal Disposisi *
                        <input type="date" name="tanggal_disposisi" required value="<?= date('Y-m-d') ?>">
                    </label>

                    <label>Tingkat Pemberi Arahan *
                        <select name="tingkat_pemberi_arahan" id="tingkatPemberi" required>
                            <option value="DIRJEN">Direktur Jenderal (Dirjen)</option>
                            <option value="SESDITJEN">Sekretaris Ditjen (Sesditjen)</option>
                            <option value="KASUBBAG_TUPIM">Kasubbag Tata Usaha Pimpinan</option>
                            <option value="LAINNYA">Pimpinan Lainnya</option>
                        </select>
                    </label>

                    <div id="wrapAgendaSes" class="field-hint"
                        style="display:none;align-self:end;background:#f1f5f9;border:1px solid #cbd5e1;border-radius:6px;padding:8px 12px">
                        <span id="agendaAutoText"></span>
                    </div>

                    <label class="wide">Nama Pejabat / Pimpinan Pemberi Arahan *
                        <<<<<<< HEAD <input name="nama_pemberi_arahan" id="namaPemberi" required
                            placeholder="Contoh: Dr. Ir. Restuardy Daud, M.Sc., CGRE"
                            value="Dr. Ir. Restuardy Daud, M.Sc., CGRE">
                    </label>

                    <label class="wide">Disposisi / Arahan Pimpinan *
                        <textarea name="arahan_pimpinan" rows="3" required
                            placeholder="Tuliskan arahan pokok pimpinan terhadap surat ini"></textarea>
                        =======
                        <input name="nama_pemberi_arahan" id="namaPemberi" required
                            placeholder="Contoh: Dr. Ir. Restuardy Daud, M.Sc., CGRE"
                            value="Dr. Ir. Restuardy Daud, M.Sc., CGRE">
                    </label>

                    <label class="wide">Disposisi / Arahan Pimpinan *
                        <textarea name="arahan_pimpinan" rows="3" required
                            placeholder="Tuliskan arahan pokok pimpinan terhadap surat ini"></textarea>
                        >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                    </label>

                    <div class="wide"
                        style="background:#f8fafc;border:1px solid #cbd5e1;padding:16px;border-radius:8px">
                        <b style="font-size:13px;color:#0f172a;display:block;margin-bottom:6px">
                            Diteruskan Kepada (Pilihan Unit / Pejabat Ditjen Bina Bangda) * :
                        </b>
                        <span class="muted" style="font-size:12px;display:block;margin-bottom:12px">
                            Dapat memilih lebih dari satu. Pilihan menyesuaikan Tingkat Pemberi Arahan di atas.
                        </span>

                        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:10px">
                            <?php foreach ($unitsEselon2 as $u):
                        $allowedFor = [];
                        foreach ($tujuanPerPemberi as $tk => $codes) {
                            if ($codes === null || in_array($u['unit_code'], $codes, true)) $allowedFor[] = $tk;
                        }
                    ?>
                            <<<<<<< HEAD <label class="unit-card"
                                data-tingkat="<?= html_escape(implode(',', $allowedFor)) ?>"
                                style="display:flex;align-items:flex-start;gap:8px;background:#fff;border:1px solid #cbd5e1;padding:10px 12px;border-radius:6px;cursor:pointer;margin:0">
                                <input type="checkbox" name="unit_ids[]" value="<?= $u['id'] ?>"
                                    style="width:auto;margin-top:3px">
                                <div>
                                    <b style="font-size:13px;color:#1e293b"><?= html_escape($u['unit_name']) ?></b>
                                    <small style="display:block;color:#64748b;font-size:11px">Kode:
                                        <?= html_escape($u['unit_code']) ?></small>
                                </div>
                                </label>
                                =======
                                <label class="unit-card" data-tingkat="<?= html_escape(implode(',', $allowedFor)) ?>"
                                    style="display:flex;align-items:flex-start;gap:8px;background:#fff;border:1px solid #cbd5e1;padding:10px 12px;border-radius:6px;cursor:pointer;margin:0">
                                    <input type="checkbox" name="unit_ids[]" value="<?= $u['id'] ?>"
                                        style="width:auto;margin-top:3px">
                                    <div>
                                        <b style="font-size:13px;color:#1e293b"><?= html_escape($u['unit_name']) ?></b>
                                        <small style="display:block;color:#64748b;font-size:11px">Kode:
                                            <?= html_escape($u['unit_code']) ?></small>
                                    </div>
                                </label>
                                >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                                <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="wide" style="background:#fff;border:1px solid #cbd5e1;padding:16px;border-radius:8px">
                        <b style="font-size:13px;color:#0f172a;display:block;margin-bottom:8px">
                            Arahan Lanjut:
                        </b>
                        <<<<<<< HEAD <div id="checkDirjen"
                            style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:8px;margin-bottom:12px">
                            <?php
=======
                <div id="checkDirjen" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:8px;margin-bottom:12px">
                    <?php 
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                    $checkOptions = [
                        'Sangat Segera', 'Segera', 'Buat Tanggapan dan Saran', 'Telaah dan Laporkan',
                        'Proses lebih lanjut sesuai ketentuan', 'Teliti / Cermati', 'Ikuti Perkembangannya',
                        'Koordinasikan / Konfirmasikan', 'Bicarakan dengan saya', 'Siapkan Bahan',
                        'Dampingi / Wakili / Tugaskan yang Kompeten dan Laporkan', 'Jadwalkan',
                        'ACC / Ingatkan / Diterima / UMP', 'Edarkan / File / Simpan'
                    ];
                    foreach ($checkOptions as $opt):
                    ?>
                            <<<<<<< HEAD <label
                                style="display:flex;align-items:center;gap:8px;font-size:12px;cursor:pointer;margin:0">
                                <input type="checkbox" name="instruksi_checklist[]" value="<?= html_escape($opt) ?>"
                                    style="width:auto">
                                <span><?= html_escape($opt) ?></span>
                                </label>
                                <?php endforeach; ?>
                    </div>

                    <div id="checkSes"
                        style="display:none;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:8px;margin-bottom:12px">
                        <?php foreach ($checkOptionsSes as $opt): ?>
                        <label style="display:flex;align-items:center;gap:8px;font-size:12px;cursor:pointer;margin:0">
                            <input type="checkbox" name="instruksi_checklist[]" value="<?= html_escape($opt) ?>"
                                style="width:auto" disabled>
                            <span><?= html_escape($opt) ?></span>
                        </label>
                        =======
                        <label style="display:flex;align-items:center;gap:8px;font-size:12px;cursor:pointer;margin:0">
                            <input type="checkbox" name="instruksi_checklist[]" value="<?= html_escape($opt) ?>"
                                style="width:auto">
                            <span><?= html_escape($opt) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>

                    <div id="checkSes"
                        style="display:none;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:8px;margin-bottom:12px">
                        <?php foreach ($checkOptionsSes as $opt): ?>
                        <label style="display:flex;align-items:center;gap:8px;font-size:12px;cursor:pointer;margin:0">
                            <input type="checkbox" name="instruksi_checklist[]" value="<?= html_escape($opt) ?>"
                                style="width:auto" disabled>
                            <span><?= html_escape($opt) ?></span>
                        </label>
                        >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                        <?php endforeach; ?>
                    </div>

                    <label style="margin-top:8px">Uraian Instruksi / Petunjuk Tambahan (Opsional)
                        <<<<<<< HEAD <textarea name="instruksi_tindak_lanjut" rows="2"
                            placeholder="Catatan instruksi atau petunjuk teknis lebih lanjut..."></textarea>
                            =======
                            <textarea name="instruksi_tindak_lanjut" rows="2"
                                placeholder="Catatan instruksi atau petunjuk teknis lebih lanjut..."></textarea>
                            >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                    </label>
                </div>
                <label class="wide">Catatan Tambahan
                    <textarea name="catatan" rows="2" placeholder="Catatan khusus lainnya (jika ada)"></textarea>
                </label>
                <label class="wide" style="background:#f8fafc;border:1px dashed #cbd5e1;padding:16px;border-radius:8px">
                    <<<<<<< HEAD <b style="color:#1e293b;display:block;margin-bottom:4px">📎 Upload File Hasil Scan
                        Lembar Disposisi (PDF
                        / JPG / PNG)</b>
                        <input type="file" name="file_disposisi" accept=".pdf,.jpg,.jpeg,.png">
                        <div class="field-hint">Upload hasil scan lembar disposisi yang sudah diparaf atau
                            ditandatangani basah
                            oleh pimpinan.</div>
                </label>
                </div>

                <div
                    style="margin-top:20px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding-top:16px;border-top:1px solid #e2e8f0">
                    =======
                    <b style="color:#1e293b;display:block;margin-bottom:4px">📎 Upload File Hasil Scan Lembar Disposisi
                        (PDF / JPG / PNG)</b>
                    <input type="file" name="file_disposisi" accept=".pdf,.jpg,.jpeg,.png">
                    <div class="field-hint">Upload hasil scan lembar disposisi yang sudah diparaf atau ditandatangani
                        basah oleh pimpinan.</div>
                    </label>
                </div>

                <div
                    style="margin-top:20px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding-top:16px;border-top:1px solid #e2e8f0">
                    >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                    <button type="submit" class="btn primary" style="padding:10px 22px">
                        💾 Simpan Lembar Disposisi
                    </button>
                    <?php if ($selectedSmId > 0): ?>
                    <<<<<<< HEAD <a href="<?= site_url('cetak_disposisi?id=' . $selectedSmId) ?>" target="_blank"
                        class="btn" style="background:#16a34a;color:#fff;padding:10px 18px">
                        🖨️ Cetak Disposisi
                        </a>
                        =======
                        <a href="<?= site_url('cetak_disposisi?id=' . $selectedSmId) ?>" target="_blank" class="btn"
                            style="background:#16a34a;color:#fff;padding:10px 18px">
                            🖨️ Cetak Disposisi
                        </a>
                        >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                        <?php endif; ?>
                </div>
            </form>
        </section>
        <?php endif; ?>

        <script>
        << << << < HEAD
            (function() {
                    const sel = document.getElementById('tingkatPemberi');
                    if (!sel) return;

                    ===
                    ===
                    =
                    (function() {
                            const sel = document.getElementById('tingkatPemberi');
                            if (!sel) return; >>>
                            >>>
                            >
                            cf49a8bda26b0577c541eea689c70a2c840717db

                            function applyTujuan() {
                                const t = sel.value;
                                document.querySelectorAll('.unit-card').forEach(card => {
                                    const ok = card.dataset.tingkat.split(',').includes(t);
                                    card.style.display = ok ? 'flex' : 'none';
                                    const cb = card.querySelector('input[type=checkbox]');
                                    cb.disabled = !ok;
                                    if (!ok) cb.checked = false;
                                });
                            }
                            const namaPejabat = {
                                'DIRJEN': 'Dr. Ir. Restuardy Daud, M.Sc., CGRE',
                                'SESDITJEN': 'Drs. Maddaremmeng, M.Si',
                                'KASUBBAG_TUPIM': 'Hasan Basri, S.STP., M.Tr.I.P',
                                'LAINNYA': ''
                            };
                            const namaInput = document.getElementById('namaPemberi'); <<
                            <<
                            <<
                            <
                            HEAD

                                ===
                                ===
                                = >>>
                                >>>
                                >
                                cf49a8bda26b0577c541eea689c70a2c840717db

                            function applyNama() {
                                if (!namaInput) return;
                                namaInput.value = namaPejabat[sel.value] ?? '';
                                namaInput.placeholder = sel.value === 'LAINNYA' ? 'Ketik nama pejabat pemberi arahan' :
                                    '';
                            }
                            const wrapSes = document.getElementById('wrapAgendaSes');
                            const textSes = document.getElementById('agendaAutoText'); <<
                            <<
                            <<
                            <
                            HEAD

                            function applyAgendaSes() {
                                const on = sel.value === 'SESDITJEN';
                                wrapSes.style.display = on ? '' : 'none';
                                if (on) textSes.textContent =
                                    'No. Agenda Sesditjen (format 0001/SET/L/2026) dibuat otomatis saat disposisi disimpan, urutannya terpisah dari Nomor Agenda surat.';
                            }
                            const gDirjen = document.getElementById('checkDirjen');
                            const gSes = document.getElementById('checkSes');

                            ===
                            ===
                            =
                            function applyAgendaSes() {
                                const on = sel.value === 'SESDITJEN';
                                wrapSes.style.display = on ? '' : 'none';
                                if (on) textSes.textContent =
                                    'No. Agenda Sesditjen (format 0001/SET/L/2026) dibuat otomatis saat disposisi disimpan, urutannya terpisah dari Nomor Agenda surat.';
                            }
                            const gDirjen = document.getElementById('checkDirjen');
                            const gSes = document.getElementById('checkSes'); >>>
                            >>>
                            >
                            cf49a8bda26b0577c541eea689c70a2c840717db

                            function applyChecklist() {
                                const ses = sel.value === 'SESDITJEN';
                                if (!gDirjen || !gSes) return;
                                gSes.style.display = ses ? 'grid' : 'none';
                                gDirjen.style.display = ses ? 'none' : 'grid'; <<
                                <<
                                <<
                                <
                                HEAD
                                gSes.querySelectorAll('input').forEach(function(i) {
                                    i.disabled = !ses;
                                    if (!ses) i.checked = false;
                                });
                                gDirjen.querySelectorAll('input').forEach(function(i) {
                                    i.disabled = ses;
                                    if (ses) i.checked = false;
                                });
                            }
                            sel.addEventListener('change', function() {
                                applyTujuan();
                                applyNama();
                                applyAgendaSes();
                                applyChecklist();
                            }); ===
                            ===
                            =
                            gSes.querySelectorAll('input').forEach(function(i) {
                                i.disabled = !ses;
                                if (!ses) i.checked = false;
                            });
                            gDirjen.querySelectorAll('input').forEach(function(i) {
                                i.disabled = ses;
                                if (ses) i.checked = false;
                            });
                        }
                        sel.addEventListener('change', function() {
                            applyTujuan();
                            applyNama();
                            applyAgendaSes();
                            applyChecklist();
                        }); >>>
                        >>>
                        >
                        cf49a8bda26b0577c541eea689c70a2c840717db applyChecklist(); applyTujuan(); applyAgendaSes();
                    })();
        </script>