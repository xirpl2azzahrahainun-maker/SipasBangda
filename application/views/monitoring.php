<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
// Variabel pendukung dengan nilai default/fallback agar view aman jika belum dipassing Controller
$currentTab          = $currentTab ?? 'sm';
$q                   = $q ?? '';
$filterStatus        = $filterStatus ?? '';
$filterUnit          = (int) ($filterUnit ?? 0);
$unitsList           = $unitsList ?? [];
$activeStatusOptions = $activeStatusOptions ?? [];
$smTargets           = $smTargets ?? [];
$skList              = $skList ?? [];
<<<<<<< HEAD
$buildTabUrl         = $buildTabUrl ?? static function($t) {
    return site_url('monitoring?tab=' . $t);
};
=======
$buildTabUrl         = $buildTabUrl ?? static fn($t) => site_url('monitoring?tab=' . $t);
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db

$renderStatusText = static function (?string $st): string {
    if (function_exists('status_text')) {
        return (string) status_text($st);
    }
    return ucwords(strtolower(str_replace('_', ' ', (string) $st)));
};
?>

<<<<<<< HEAD <div
    style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
    <div>
        <h1 style="margin:0 0 4px;font-size:22px">Daftar Monitoring Surat</h1>
        <p style="margin:0;color:#64748b;font-size:13px">
            Halaman pemantauan (baca saja) atas data dan pembaruan yang dicatat melalui menu Penginputan. Pegawai
            direktorat dapat melihat perkembangan melalui halaman publik tanpa login.
        </p>
    </div>
    <div style="display:flex;gap:8px">
        <a href="<?= site_url('tracking') ?>" target="_blank" class="btn"
            style="background:#0284c7;color:#fff;font-size:12px">
            🔍 Buka Halaman Publik Pelacakan ↗
        </a>
        <a href="<?= site_url('monitoring/riwayat') ?>" class="btn"
            style="background:#fff;border:1px solid #cbd5e1;color:#334155;font-size:12px">
            =======
            <div
                style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
                <div>
                    <h1 style="margin:0 0 4px;font-size:22px">Daftar Monitoring Surat</h1>
                    <p style="margin:0;color:#64748b;font-size:13px">
                        Halaman pemantauan (baca saja) atas data dan pembaruan yang dicatat melalui menu Penginputan.
                        Pegawai direktorat dapat melihat perkembangan melalui halaman publik tanpa login.
                    </p>
                </div>
                <div style="display:flex;gap:8px">
                    <a href="<?= site_url('tracking') ?>" target="_blank" class="btn"
                        style="background:#0284c7;color:#fff;font-size:12px">
                        🔍 Buka Halaman Publik Pelacakan ↗
                    </a>
                    <a href="<?= site_url('monitoring/riwayat') ?>" class="btn"
                        style="background:#fff;border:1px solid #cbd5e1;color:#334155;font-size:12px">
                        >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                        📈 Riwayat Perkembangan
                    </a>
                </div>
            </div>

            <!-- BANNER INFORMASI KONSEP MONITORING -->
            <<<<<<< HEAD <div
                style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:14px 18px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
                <div style="font-size:13px;color:#166534">
                    <b>📌 Prinsip Monitoring SIPAS-BANGDA:</b>
                    <div style="margin-top:3px;color:#15803d;font-size:12px">
                        Monitoring bersifat baca saja. Perubahan data dilakukan melalui menu Penginputan (Surat Masuk,
                        Disposisi,
                        dan Surat Keluar). Pegawai direktorat cukup menggunakan tautan pelacakan publik.
                    </div>
                </div>
                <div>
                    <span
                        style="font-size:11px;background:#dcfce7;color:#166534;padding:4px 10px;border-radius:6px;font-weight:700;border:1px solid #86efac">
                        =======
                        <div
                            style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:14px 18px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
                            <div style="font-size:13px;color:#166534">
                                <b>📌 Prinsip Monitoring SIPAS-BANGDA:</b>
                                <div style="margin-top:3px;color:#15803d;font-size:12px">
                                    Monitoring bersifat baca saja. Perubahan data dilakukan melalui menu Penginputan
                                    (Surat Masuk, Disposisi, dan Surat Keluar). Pegawai direktorat cukup menggunakan
                                    tautan pelacakan publik.
                                </div>
                            </div>
                            <div>
                                <span
                                    style="font-size:11px;background:#dcfce7;color:#166534;padding:4px 10px;border-radius:6px;font-weight:700;border:1px solid #86efac">
                                    >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                                    Read Only
                                </span>
                            </div>
                        </div>

                        <!-- FORM PENCARIAN & FILTER -->
                        <section class="panel pad" style="margin-bottom:16px">
                            <<<<<<< HEAD <form method="GET" action="<?= site_url('monitoring') ?>"
                                style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end">
                                =======
                                <form method="GET" action="<?= site_url('monitoring') ?>"
                                    style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end">
                                    >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                                    <input type="hidden" name="tab" value="<?= html_escape($currentTab) ?>">

                                    <div style="flex:2 1 260px">
                                        <label for="q"
                                            style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:4px">
                                            Pencarian (No. Agenda, No. Surat / ND, Perihal, Unit/Arahan)
                                        </label>
                                        <<<<<<< HEAD <input id="q" type="text" name="q" value="<?= html_escape($q) ?>"
                                            placeholder="Ketik kata kunci..."
                                            style="width:100%;padding:8px 10px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px">
                                            =======
                                            <input id="q" type="text" name="q" value="<?= html_escape($q) ?>"
                                                placeholder="Ketik kata kunci..."
                                                style="width:100%;padding:8px 10px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px">
                                            >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                                    </div>

                                    <div style="flex:1 1 180px">
                                        <label for="status"
                                            style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:4px">
                                            Status <?= $currentTab === 'sk' ? 'Surat Keluar' : 'Disposisi' ?>
                                        </label>
                                        <<<<<<< HEAD <select id="status" name="status"
                                            style="width:100%;padding:8px 10px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;background:#fff">
                                            <option value="">Semua Status</option>
                                            <?php foreach ($activeStatusOptions as $stOpt): ?>
                                            <option value="<?= html_escape($stOpt) ?>"
                                                <?= $filterStatus === $stOpt ? 'selected' : '' ?>>
                                                <?= html_escape($renderStatusText($stOpt)) ?>
                                                (<?= html_escape($stOpt) ?>)
                                            </option>
                                            =======
                                            <select id="status" name="status"
                                                style="width:100%;padding:8px 10px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;background:#fff">
                                                <option value="">Semua Status</option>
                                                <?php foreach ($activeStatusOptions as $stOpt): ?>
                                                <option value="<?= html_escape($stOpt) ?>"
                                                    <?= $filterStatus === $stOpt ? 'selected' : '' ?>>
                                                    <?= html_escape($renderStatusText($stOpt)) ?>
                                                    (<?= html_escape($stOpt) ?>)
                                                </option>
                                                >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                                                <?php endforeach; ?>
                                            </select>
                                    </div>

                                    <div style="flex:1 1 210px">
                                        <label for="unit_id"
                                            style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:4px">
                                            Unit Tujuan / Pengolah
                                        </label>
                                        <<<<<<< HEAD <select id="unit_id" name="unit_id"
                                            style="width:100%;padding:8px 10px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;background:#fff">
                                            <option value="0">Semua Unit</option>
                                            <?php foreach ($unitsList as $uOpt): ?>
                                            <option value="<?= (int)$uOpt['id'] ?>"
                                                <?= $filterUnit === (int)$uOpt['id'] ? 'selected' : '' ?>>
                                                <?= html_escape($uOpt['unit_name']) ?><?= !empty($uOpt['unit_code']) ? ' (' . html_escape($uOpt['unit_code']) . ')' : '' ?>
                                            </option>
                                            =======
                                            <select id="unit_id" name="unit_id"
                                                style="width:100%;padding:8px 10px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;background:#fff">
                                                <option value="0">Semua Unit</option>
                                                <?php foreach ($unitsList as $uOpt): ?>
                                                <option value="<?= (int)$uOpt['id'] ?>"
                                                    <?= $filterUnit === (int)$uOpt['id'] ? 'selected' : '' ?>>
                                                    <?= html_escape($uOpt['unit_name']) ?><?= !empty($uOpt['unit_code']) ? ' (' . html_escape($uOpt['unit_code']) . ')' : '' ?>
                                                </option>
                                                >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                                                <?php endforeach; ?>
                                            </select>
                                    </div>

                                    <div style="display:flex;gap:8px">
                                        <button type="submit" class="btn"
                                            style="background:#2563eb;color:#fff;padding:8px 14px;font-size:13px">
                                            Terapkan Filter
                                        </button>
                                        <<<<<<< HEAD <a
                                            href="<?= site_url('monitoring?tab=' . urlencode($currentTab)) ?>"
                                            class="btn"
                                            style="background:#f1f5f9;border:1px solid #cbd5e1;color:#334155;padding:8px 12px;font-size:13px">
                                            =======
                                            <a href="<?= site_url('monitoring?tab=' . urlencode($currentTab)) ?>"
                                                class="btn"
                                                style="background:#f1f5f9;border:1px solid #cbd5e1;color:#334155;padding:8px 12px;font-size:13px">
                                                >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                                                Reset
                                            </a>
                                    </div>
                                </form>
                        </section>

                        <!-- TAB SWITCHER -->
                        <div style="display:flex;gap:8px;border-bottom:2px solid #e2e8f0;margin-bottom:20px">
                            <<<<<<< HEAD <a
                                href="<?= html_escape(is_callable($buildTabUrl) ? $buildTabUrl('sm') : site_url('monitoring?tab=sm')) ?>"
                                class="btn"
                                style="border-radius:6px 6px 0 0;text-decoration:none;font-weight:600;font-size:13px;border-bottom:none;<?= $currentTab === 'sm' ? 'background:#2563eb;color:#fff;' : 'background:#f8fafc;color:#64748b;border:1px solid #cbd5e1;border-bottom:none;' ?>">
                                ✉️ Monitoring Surat Masuk & Disposisi Unit (<?= count($smTargets) ?>)
        </a>
        <a href="<?= html_escape(is_callable($buildTabUrl) ? $buildTabUrl('sk') : site_url('monitoring?tab=sk')) ?>"
            class="btn"
            style="border-radius:6px 6px 0 0;text-decoration:none;font-weight:600;font-size:13px;border-bottom:none;<?= $currentTab === 'sk' ? 'background:#2563eb;color:#fff;' : 'background:#f8fafc;color:#64748b;border:1px solid #cbd5e1;border-bottom:none;' ?>">
            =======
            <a href="<?= html_escape(is_callable($buildTabUrl) ? $buildTabUrl('sm') : site_url('monitoring?tab=sm')) ?>"
                class="btn"
                style="border-radius:6px 6px 0 0;text-decoration:none;font-weight:600;font-size:13px;border-bottom:none;<?= $currentTab === 'sm' ? 'background:#2563eb;color:#fff;' : 'background:#f8fafc;color:#64748b;border:1px solid #cbd5e1;border-bottom:none;' ?>">
                ✉️ Monitoring Surat Masuk & Disposisi Unit (<?= count($smTargets) ?>)
            </a>
            <a href="<?= html_escape(is_callable($buildTabUrl) ? $buildTabUrl('sk') : site_url('monitoring?tab=sk')) ?>"
                class="btn"
                style="border-radius:6px 6px 0 0;text-decoration:none;font-weight:600;font-size:13px;border-bottom:none;<?= $currentTab === 'sk' ? 'background:#2563eb;color:#fff;' : 'background:#f8fafc;color:#64748b;border:1px solid #cbd5e1;border-bottom:none;' ?>">
                >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                ➤ Monitoring Surat Keluar & Nota Dinas (<?= count($skList) ?>)
            </a>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 1: MONITORING SURAT MASUK & DISPOSISI UNIT                             -->
    <!-- ========================================================================= -->
    <?php if ($currentTab === 'sm'): ?>

    <<<<<<< HEAD <section class="panel pad">
        <h2 style="margin:0 0 12px;font-size:16px">Daftar Status Penugasan Disposisi Unit</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:45px;text-align:center">No.</th>
                        <th>Nomor Agenda</th>
                        <th>Perihal Surat</th>
                        <th>Unit Tujuan</th>
                        <th>Tenggat</th>
                        <th>Status Saat Ini</th>
                        <th>Catatan Perkembangan Terakhir</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($smTargets)): ?>
                    <tr>
                        <td colspan="8" class="empty">Tidak ada penugasan disposisi yang sesuai dengan pencarian/filter.
                        </td>
                    </tr>
                    <?php else: foreach ($smTargets as $idx => $t): 
                        $statusTarget = $t['status_target'] ?? '';
                        $isLate = (!empty($t['batas_waktu']) && $t['batas_waktu'] < date('Y-m-d') && !in_array($statusTarget, ['SELESAI', 'DITUTUP', 'DIBATALKAN'], true));
                    ?>
                    <tr style="<?= $isLate ? 'background:#fffafa' : '' ?>">
                        <td style="text-align:center;color:#64748b"><?= $idx + 1 ?></td>
                        <td>
                            <span style="font-family:monospace;font-size:13px;font-weight:700;color:#1e3a8a">
                                <?= html_escape($t['nomor_agenda'] ?? '') ?>
                            </span>
                            <small
                                style="display:block;color:#64748b"><?= html_escape($t['nomor_surat'] ?? '') ?></small>
                        </td>
                        <td>
                            <div style="font-size:13px;color:#1e293b;line-height:1.4">
                                <?= html_escape($t['perihal'] ?? '') ?></div>
                        </td>
                        <td>
                            <b style="color:#0f172a"><?= html_escape($t['unit_name'] ?? '') ?></b>
                            <small style="display:block;color:#64748b">Arahan:
                                <?= html_escape($t['tingkat_pemberi_arahan'] ?? '') ?></small>
                        </td>
                        <td style="white-space:nowrap">
                            <?php if (!empty($t['batas_waktu'])): ?>
                            <span style="color:<?= $isLate ? '#b91c1c;font-weight:700' : '#475569' ?>">
                                <?= date('d/m/Y', strtotime($t['batas_waktu'])) ?>
                            </span>
                            <?php if ($isLate): ?><small
                                style="display:block;color:#b91c1c;font-weight:700">Terlambat</small><?php endif; ?>
                            <?php else: ?>
                            <span class="muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="status <?= $isLate ? 'red' : 'blue' ?>">
                                <?= html_escape($renderStatusText($statusTarget)) ?>
                            </span>
                        </td>
                        <td>
                            <div style="font-size:12px;color:#334155;line-height:1.4">
                                <?= !empty($t['catatan_target']) ? html_escape(mb_strimwidth($t['catatan_target'], 0, 70, '...')) : '<span class="muted">-</span>' ?>
                            </div>
                        </td>
                        <td style="text-align:center;white-space:nowrap">
                            <a href="<?= site_url('monitoring/riwayat?jenis=sm&q=' . urlencode($t['nomor_agenda'] ?? '')) ?>"
                                class="btn small" style="background:#16a34a;color:#fff"
                                title="Lihat riwayat tindak lanjut (baca saja)">
                                💬 Riwayat (<?= (int)($t['count_updates'] ?? 0) ?>)
                            </a>
                            <a href="<?= site_url('tracking?q=' . urlencode($t['nomor_agenda'] ?? '')) ?>"
                                target="_blank" class="btn small"
                                style="background:#f1f5f9;border:1px solid #cbd5e1;color:#1e293b"
                                title="Pratinjau tampilan publik">
                                👁️ Publik
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        </section>
        =======
        <section class="panel pad">
            <h2 style="margin:0 0 12px;font-size:16px">Daftar Status Penugasan Disposisi Unit</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:45px;text-align:center">No.</th>
                            <th>Nomor Agenda</th>
                            <th>Perihal Surat</th>
                            <th>Unit Tujuan</th>
                            <th>Tenggat</th>
                            <th>Status Saat Ini</th>
                            <th>Catatan Perkembangan Terakhir</th>
                            <th style="text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($smTargets)): ?>
                        <tr>
                            <td colspan="8" class="empty">Tidak ada penugasan disposisi yang sesuai dengan
                                pencarian/filter.</td>
                        </tr>
                        <?php else: foreach ($smTargets as $idx => $t): 
                        $statusTarget = $t['status_target'] ?? '';
                        $isLate = (!empty($t['batas_waktu']) && $t['batas_waktu'] < date('Y-m-d') && !in_array($statusTarget, ['SELESAI', 'DITUTUP', 'DIBATALKAN'], true));
                    ?>
                        <tr style="<?= $isLate ? 'background:#fffafa' : '' ?>">
                            <td style="text-align:center;color:#64748b"><?= $idx + 1 ?></td>
                            <td>
                                <span style="font-family:monospace;font-size:13px;font-weight:700;color:#1e3a8a">
                                    <?= html_escape($t['nomor_agenda'] ?? '') ?>
                                </span>
                                <small
                                    style="display:block;color:#64748b"><?= html_escape($t['nomor_surat'] ?? '') ?></small>
                            </td>
                            <td>
                                <div style="font-size:13px;color:#1e293b;line-height:1.4">
                                    <?= html_escape($t['perihal'] ?? '') ?></div>
                            </td>
                            <td>
                                <b style="color:#0f172a"><?= html_escape($t['unit_name'] ?? '') ?></b>
                                <small style="display:block;color:#64748b">Arahan:
                                    <?= html_escape($t['tingkat_pemberi_arahan'] ?? '') ?></small>
                            </td>
                            <td style="white-space:nowrap">
                                <?php if (!empty($t['batas_waktu'])): ?>
                                <span style="color:<?= $isLate ? '#b91c1c;font-weight:700' : '#475569' ?>">
                                    <?= date('d/m/Y', strtotime($t['batas_waktu'])) ?>
                                </span>
                                <?php if ($isLate): ?><small
                                    style="display:block;color:#b91c1c;font-weight:700">Terlambat</small><?php endif; ?>
                                <?php else: ?>
                                <span class="muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="status <?= $isLate ? 'red' : 'blue' ?>">
                                    <?= html_escape($renderStatusText($statusTarget)) ?>
                                </span>
                            </td>
                            <td>
                                <div style="font-size:12px;color:#334155;line-height:1.4">
                                    <?= !empty($t['catatan_target']) ? html_escape(mb_strimwidth($t['catatan_target'], 0, 70, '...')) : '<span class="muted">-</span>' ?>
                                </div>
                            </td>
                            <td style="text-align:center;white-space:nowrap">
                                <a href="<?= site_url('monitoring/riwayat?jenis=sm&q=' . urlencode($t['nomor_agenda'] ?? '')) ?>"
                                    class="btn small" style="background:#16a34a;color:#fff"
                                    title="Lihat riwayat tindak lanjut (baca saja)">
                                    💬 Riwayat (<?= (int)($t['count_updates'] ?? 0) ?>)
                                </a>
                                <a href="<?= site_url('tracking?q=' . urlencode($t['nomor_agenda'] ?? '')) ?>"
                                    target="_blank" class="btn small"
                                    style="background:#f1f5f9;border:1px solid #cbd5e1;color:#1e293b"
                                    title="Pratinjau tampilan publik">
                                    👁️ Publik
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
        >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db

        <!-- ========================================================================= -->
        <!-- TAB 2: MONITORING SURAT KELUAR & NOTA DINAS                                -->
        <!-- ========================================================================= -->
        <?php elseif ($currentTab === 'sk'): ?>

        <<<<<<< HEAD <section class="panel pad">
            <h2 style="margin:0 0 12px;font-size:16px">Daftar Status Surat Keluar & Nota Dinas</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:45px;text-align:center">No.</th>
                            <th>Nomor Agenda</th>
                            <th>Direktorat Pengirim</th>
                            <th>Nomor & Tanggal ND</th>
                            <th>Perihal</th>
                            <th>Status</th>
                            <th>Keterangan Terakhir</th>
                            <th style="text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($skList)): ?>
                        <tr>
                            <td colspan="8" class="empty">Tidak ada surat keluar yang sesuai dengan pencarian/filter.
                            </td>
                        </tr>
                        <?php else: foreach ($skList as $idx => $skItem): 
                        $skStatus = $skItem['status'] ?? '';
                    ?>
                        <tr>
                            <td style="text-align:center;color:#64748b"><?= $idx + 1 ?></td>
                            <td>
                                <span style="font-family:monospace;font-size:13px;font-weight:700;color:#1e3a8a">
                                    <?= html_escape($skItem['nomor_agenda'] ?? '') ?>
                                </span>
                            </td>
                            <td>
                                <b style="color:#0f172a"><?= html_escape($skItem['nama_direktorat'] ?? '') ?></b>
                            </td>
                            <td>
                                <span style="font-weight:600;color:#166534">📋
                                    <?= html_escape($skItem['nomor_nota_dinas'] ?? '') ?></span>
                                <small
                                    style="display:block;color:#64748b"><?= !empty($skItem['tanggal_nota_dinas']) ? date('d/m/Y', strtotime($skItem['tanggal_nota_dinas'])) : date('d/m/Y') ?></small>
                            </td>
                            <td>
                                <div style="font-size:13px;color:#1e293b;line-height:1.4">
                                    <?= html_escape($skItem['perihal'] ?? '') ?></div>
                            </td>
                            <td>
                                <span class="status blue"><?= html_escape($renderStatusText($skStatus)) ?></span>
                            </td>
                            <td>
                                <div style="font-size:12px;color:#334155;line-height:1.4">
                                    <?= !empty($skItem['keterangan']) ? html_escape(mb_strimwidth($skItem['keterangan'], 0, 70, '...')) : '<span class="muted">-</span>' ?>
                                </div>
                            </td>
                            <td style="text-align:center;white-space:nowrap">
                                <a href="<?= site_url('monitoring/riwayat?jenis=sk&q=' . urlencode($skItem['nomor_agenda'] ?? '')) ?>"
                                    class="btn small" style="background:#16a34a;color:#fff"
                                    title="Lihat riwayat perubahan (baca saja)">
                                    💬 Riwayat (<?= (int)($skItem['count_histories'] ?? 0) ?>)
                                </a>
                                <a href="<?= site_url('tracking?q=' . urlencode($skItem['nomor_agenda'] ?? '')) ?>"
                                    target="_blank" class="btn small"
                                    style="background:#f1f5f9;border:1px solid #cbd5e1;color:#1e293b"
                                    title="Pratinjau tampilan publik">
                                    👁️ Publik
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
            </section>
            =======
            <section class="panel pad">
                <h2 style="margin:0 0 12px;font-size:16px">Daftar Status Surat Keluar & Nota Dinas</h2>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:45px;text-align:center">No.</th>
                                <th>Nomor Agenda</th>
                                <th>Direktorat Pengirim</th>
                                <th>Nomor & Tanggal ND</th>
                                <th>Perihal</th>
                                <th>Status</th>
                                <th>Keterangan Terakhir</th>
                                <th style="text-align:center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($skList)): ?>
                            <tr>
                                <td colspan="8" class="empty">Tidak ada surat keluar yang sesuai dengan
                                    pencarian/filter.</td>
                            </tr>
                            <?php else: foreach ($skList as $idx => $skItem): 
                        $skStatus = $skItem['status'] ?? '';
                    ?>
                            <tr>
                                <td style="text-align:center;color:#64748b"><?= $idx + 1 ?></td>
                                <td>
                                    <span style="font-family:monospace;font-size:13px;font-weight:700;color:#1e3a8a">
                                        <?= html_escape($skItem['nomor_agenda'] ?? '') ?>
                                    </span>
                                </td>
                                <td>
                                    <b style="color:#0f172a"><?= html_escape($skItem['nama_direktorat'] ?? '') ?></b>
                                </td>
                                <td>
                                    <span style="font-weight:600;color:#166534">📋
                                        <?= html_escape($skItem['nomor_nota_dinas'] ?? '') ?></span>
                                    <small
                                        style="display:block;color:#64748b"><?= !empty($skItem['tanggal_nota_dinas']) ? date('d/m/Y', strtotime($skItem['tanggal_nota_dinas'])) : date('d/m/Y') ?></small>
                                </td>
                                <td>
                                    <div style="font-size:13px;color:#1e293b;line-height:1.4">
                                        <?= html_escape($skItem['perihal'] ?? '') ?></div>
                                </td>
                                <td>
                                    <span class="status blue"><?= html_escape($renderStatusText($skStatus)) ?></span>
                                </td>
                                <td>
                                    <div style="font-size:12px;color:#334155;line-height:1.4">
                                        <?= !empty($skItem['keterangan']) ? html_escape(mb_strimwidth($skItem['keterangan'], 0, 70, '...')) : '<span class="muted">-</span>' ?>
                                    </div>
                                </td>
                                <td style="text-align:center;white-space:nowrap">
                                    <a href="<?= site_url('monitoring/riwayat?jenis=sk&q=' . urlencode($skItem['nomor_agenda'] ?? '')) ?>"
                                        class="btn small" style="background:#16a34a;color:#fff"
                                        title="Lihat riwayat perubahan (baca saja)">
                                        💬 Riwayat (<?= (int)($skItem['count_histories'] ?? 0) ?>)
                                    </a>
                                    <a href="<?= site_url('tracking?q=' . urlencode($skItem['nomor_agenda'] ?? '')) ?>"
                                        target="_blank" class="btn small"
                                        style="background:#f1f5f9;border:1px solid #cbd5e1;color:#1e293b"
                                        title="Pratinjau tampilan publik">
                                        👁️ Publik
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            >>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db

            <?php endif; ?>