<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$tab              = $tab ?? '';
$q                = $q ?? '';
$tipe             = $tipe ?? '';
$tabs             = $tabs ?? [];
$opsiTipe         = $opsiTipe ?? [];
$kategoriPerJenis = $kategoriPerJenis ?? [];
$labelKategori    = $labelKategori ?? [];
$items            = $items ?? [];
$suratMasukList   = $suratMasukList ?? [];
$suratKeluarList  = $suratKeluarList ?? [];
$monitoringList   = $monitoringList ?? [];
$flashSuccess     = (string) ($flashSuccess ?? '');
$flashError       = (string) ($flashError ?? '');
?>

<h1>Arsip Dokumen Surat</h1>
<p class="muted">Pencarian berkas arsip surat eksternal, surat internal, dan bukti tindak lanjut monitoring serta unggah
    dokumen baru.</p>

<?php if ($flashSuccess !== ''): ?>
<div
    style="background:#dcfce7;color:#166534;border:1px solid #86efac;padding:12px 16px;border-radius:8px;margin-bottom:14px;font-weight:600">
    <?= html_escape($flashSuccess) ?>
</div>
<?php endif; ?>

<?php if ($flashError !== ''): ?>
<div
    style="background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;padding:12px 16px;border-radius:8px;margin-bottom:14px;font-weight:600">
    <?= html_escape($flashError) ?>
</div>
<?php endif; ?>

<section class="panel pad" style="margin-bottom:18px">
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px">
        <?php foreach ($tabs as $key => $label):
            $urlTab = site_url('arsip?' . http_build_query(array_filter([
                'tab'  => $key !== '' ? $key : null,
                'q'    => $q !== '' ? $q : null,
                'tipe' => $tipe !== '' ? $tipe : null,
            ])));
        ?>
        <a href="<?= html_escape($urlTab) ?>" class="btn small <?= $tab === $key ? 'primary' : '' ?>">
            <?= html_escape($label) ?>
        </a>
        <?php endforeach; ?>
    </div>

    <form method="get" action="<?= site_url('arsip') ?>" style="display:flex;gap:10px;flex-wrap:wrap">
        <?php if ($tab !== ''): ?>
        <input type="hidden" name="tab" value="<?= html_escape($tab) ?>">
        <?php endif; ?>
        <select name="tipe" style="padding:8px 10px;border:1px solid #cbd5e1;border-radius:6px">
            <option value="">Semua Jenis Arsip</option>
            <?php foreach ($opsiTipe as $kTipe => $lblTipe): ?>
            <option value="<?= html_escape($kTipe) ?>" <?= $tipe === $kTipe ? 'selected' : '' ?>>
                <?= html_escape($lblTipe) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="q" value="<?= html_escape($q) ?>"
            placeholder="Cari agenda, nomor surat, perihal, nama file..."
            style="flex:1;min-width:220px;padding:8px 12px;border:1px solid #cbd5e1;border-radius:6px">
        <button type="submit" class="btn primary small">Cari</button>
    </form>
</section>

<section class="panel pad" style="margin-bottom:18px">
    <h2 style="margin-top:0">Daftar Dokumen Arsip (<?= count($items) ?>)</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Agenda / No. Surat</th>
                    <th>Jenis & Kategori</th>
                    <th>Perihal / Asal</th>
                    <th>Nama Berkas</th>
                    <th>Versi / Ukuran</th>
                    <th>Tanggal Unggah</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $it): ?>
                <tr>
                    <td>
                        <b><?= html_escape($it['nomor_agenda'] ?? '') ?></b>
                        <small style="display:block"><?= html_escape($it['nomor_surat'] ?? '-') ?></small>
                    </td>
                    <td>
                        <?= html_escape($opsiTipe[$it['tipe'] ?? ''] ?? ($it['tipe'] ?? '')) ?>
                        <small
                            style="display:block"><?= html_escape($labelKategori[$it['kategori'] ?? ''] ?? ($it['kategori'] ?? '')) ?></small>
                    </td>
                    <td>
                        <?= html_escape($it['perihal'] ?? '') ?>
                        <?php if (!empty($it['asal'])): ?>
                        <small style="display:block">Asal: <?= html_escape($it['asal']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= html_escape($it['original_name'] ?? '') ?></td>
                    <td>
                        v<?= (int) ($it['versi'] ?? 1) ?>
                        <small style="display:block"><?= number_format(((int) ($it['size_bytes'] ?? 0)) / 1024, 1) ?>
                            KB</small>
                    </td>
                    <td><?= html_escape($it['created_at'] ?? '') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$items): ?>
                <tr>
                    <td colspan="6" class="empty">Tidak ada dokumen arsip yang sesuai filter.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel pad">
    <h2 style="margin-top:0">Unggah Dokumen Arsip Baru</h2>
    <form method="post" action="<?= site_url('arsip/store') ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token"
            value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">

        <div class="form-grid">
            <label>Jenis Arsip *
                <select name="jenis" id="arsipJenis" required>
                    <?php foreach ($opsiTipe as $kTipe => $lblTipe): ?>
                    <option value="<?= html_escape($kTipe) ?>"><?= html_escape($lblTipe) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label id="wrapSm">Pilih Surat Eksternal *
                <select name="surat_masuk_id">
                    <option value="">-- Pilih Surat Eksternal --</option>
                    <?php foreach ($suratMasukList as $sm): ?>
                    <option value="<?= (int) $sm['id'] ?>">
                        <?= html_escape(($sm['nomor_agenda'] ?? '') . ' — ' . ($sm['perihal'] ?? '')) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label id="wrapSk" style="display:none">Pilih Surat Internal *
                <select name="surat_keluar_id">
                    <option value="">-- Pilih Surat Internal --</option>
                    <?php foreach ($suratKeluarList as $sk): ?>
                    <option value="<?= (int) $sk['id'] ?>">
                        <?= html_escape(($sk['nomor_agenda'] ?? '') . ' — ' . ($sk['perihal'] ?? '')) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label id="wrapMon" style="display:none">Pilih Riwayat Monitoring *
                <select name="monitoring_update_id">
                    <option value="">-- Pilih Riwayat Monitoring --</option>
                    <?php foreach ($monitoringList as $mu): ?>
                    <option value="<?= (int) $mu['id'] ?>">
                        <?= html_escape(($mu['nomor_agenda'] ?? '') . ' — ' . ($mu['unit_name'] ?? '') . ' (' . ($mu['tanggal_informasi'] ?? '') . ')') ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Kategori Dokumen *
                <select name="kategori" id="arsipKategori" required></select>
            </label>

            <label class="wide">Pilih Berkas (Maks. 10 MB) *
                <input type="file" name="berkas" required>
            </label>
        </div>

        <div style="margin-top:16px">
            <button type="submit" class="btn primary">Simpan Dokumen Arsip</button>
        </div>
    </form>
</section>

<script>
(function() {
    const katMap = <?= json_encode($kategoriPerJenis, JSON_UNESCAPED_UNICODE) ?>;
    const lblMap = <?= json_encode($labelKategori, JSON_UNESCAPED_UNICODE) ?>;
    const selJenis = document.getElementById('arsipJenis');
    const selKat = document.getElementById('arsipKategori');
    const wrapSm = document.getElementById('wrapSm');
    const wrapSk = document.getElementById('wrapSk');
    const wrapMon = document.getElementById('wrapMon');

    function syncForm() {
        const j = selJenis.value;
        wrapSm.style.display = j === 'SURAT_MASUK' ? '' : 'none';
        wrapSk.style.display = j === 'SURAT_KELUAR' ? '' : 'none';
        wrapMon.style.display = j === 'MONITORING' ? '' : 'none';

        const list = katMap[j] || [];
        selKat.innerHTML = '';
        list.forEach(function(k) {
            const opt = document.createElement('option');
            opt.value = k;
            opt.textContent = lblMap[k] || k;
            selKat.appendChild(opt);
        });
    }

    selJenis.addEventListener('change', syncForm);
    syncForm();
})();
</script>