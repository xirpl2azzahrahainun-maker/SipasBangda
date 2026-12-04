<<<<<<< HEAD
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
=======
<?php
$notice = isset($notice) ? $notice : '';
$error = isset($error) ? $error : '';
$q = isset($q) ? $q : '';
$filter = isset($filter) ? $filter : '';
$tipe = isset($tipe) ? $tipe : '';
$isSearching = ($q !== '' || $tipe !== '');

$kategoriLabel = isset($kategoriLabel) ? $kategoriLabel : [];
$tipeOpts = [
    'SURAT_MASUK' => 'Surat Eksternal',
    'SURAT_KELUAR' => 'Surat Internal',
    'MONITORING' => 'Bukti tindak lanjut'
];

$tabs = [
    '' => 'Semua',
    'DIRJEN' => 'Disposisi Dirjen',
    'SESDITJEN' => 'Disposisi Sesditjen',
    'TUPIM' => 'Disposisi Kasubbag TU Pimpinan',
    'LAIN' => 'Dokumen lainnya'
];

$incoming = isset($incoming) ? $incoming : [];
$outgoing = isset($outgoing) ? $outgoing : [];
$updates = isset($updates) ? $updates : [];
$files = isset($files) ? $files : [];

$keep = [];
if ($q !== '') $keep['q'] = $q;
if ($tipe !== '') $keep['tipe'] = $tipe;

$tabUrl = function ($key) use ($keep) {
    $params = $keep;
    if ($key !== '') {
        $params = array_merge(['f' => $key], $params);
    }
    return site_url('arsip') . ($params ? '?' . http_build_query($params) : '');
};
?>

<h1>Arsip Digital</h1>

<p class="muted">
    Penyimpanan dokumen PDF surat eksternal, surat internal,
    dan bukti tindak lanjut. File disimpan dengan nama acak
    dan tidak dapat diakses langsung melalui URL.
</p>

<?php if ($notice): ?>
    <div class="notice">
        <?= html_escape($notice) ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="notice err">
        <?= html_escape($error) ?>
    </div>
<?php endif; ?>
<section class="panel pad">

    <h2>Unggah dokumen</h2>

    <form method="post"
          action="<?= site_url('arsip/upload') ?>"
          enctype="multipart/form-data">

        <input type="hidden"
               name="<?= $this->security->get_csrf_token_name() ?>"
               value="<?= $this->security->get_csrf_hash() ?>">

        <div class="form-grid">

            <label>
                Jenis arsip *
                <select name="entity_type" id="entity_type" required>
                    <option value="SURAT_MASUK">Surat Eksternal</option>
                    <option value="SURAT_KELUAR">Surat Internal</option>
                    <option value="MONITORING">Bukti tindak lanjut</option>
                </select>
            </label>

            <label>
                Surat / riwayat *
                <select name="entity_id" id="entity_id" required>
                    <option value="">Pilih data</option>

                    <?php foreach ($incoming as $r): ?>
                        <option data-type="SURAT_MASUK"
                                value="<?= (int) $r['id'] ?>">
                            <?= html_escape($r['nomor_agenda'] . ' — ' . $r['perihal']) ?>
                        </option>
                    <?php endforeach; ?>

                    <?php foreach ($outgoing as $r): ?>
                        <option data-type="SURAT_KELUAR"
                                value="<?= (int) $r['id'] ?>">
                            <?= html_escape($r['nomor_agenda'] . ' — ' . $r['perihal']) ?>
                        </option>
                    <?php endforeach; ?>

                    <?php foreach ($updates as $r): ?>
                        <option data-type="MONITORING"
                                value="<?= (int) $r['id'] ?>">
                            <?= html_escape(
                                $r['nomor_agenda'] . ' — ' .
                                $r['unit_name'] . ' — ' .
                                date('d-m-Y H:i', strtotime($r['tanggal_informasi']))
                            ) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </label>

            <label>
                Kategori dokumen *
                <select name="kategori_file"
                        id="kategori_file"
                        required>
                </select>
            </label>

            <label>
                File PDF *
                <input type="file"
                       name="dokumen"
                       accept="application/pdf,.pdf"
                       required>

                <span class="field-hint">
                    Maksimal 10 MB. Untuk tahap ini hanya PDF.
                </span>
            </label>

        </div>

        <p>
            <button class="btn primary" type="submit">
                Unggah dan arsipkan
            </button>
        </p>

    </form>

</section>


<section class="panel pad" style="margin-top:18px">

    <h2>Daftar arsip digital</h2>

    <form method="get"
          action="<?= site_url('arsip') ?>"
          style="display:flex;gap:8px;flex-wrap:wrap;align-items:flex-end;margin:10px 0 12px;padding:12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px">

        <?php if ($filter !== ''): ?>
            <input type="hidden"
                   name="f"
                   value="<?= html_escape($filter) ?>">
        <?php endif; ?>

        <label style="flex:2 1 260px;margin:0">
            Cari
            <input type="search"
                   name="q"
                   value="<?= html_escape($q) ?>"
                   maxlength="100"
                   placeholder="Nomor agenda, nomor surat, asal surat, perihal, nama file, No. Agenda Sesditjen">
        </label>

        <label style="flex:1 1 150px;margin:0">
            Jenis arsip
            <select name="tipe">

                <option value="">Semua jenis</option>

                <?php foreach ($tipeOpts as $k => $lbl): ?>
                    <option value="<?= html_escape($k) ?>"
                        <?= $tipe === $k ? 'selected' : '' ?>>
                        <?= html_escape($lbl) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </label>

        <div style="display:flex;gap:6px">

            <button class="btn primary" type="submit">
                Cari
            </button>

            <?php if ($isSearching): ?>
                <a class="btn"
                   href="<?= $filter !== ''
                       ? site_url('arsip') . '?f=' . urlencode($filter)
                       : site_url('arsip') ?>"
                   style="background:#fff;border:1px solid #cbd5e1;color:#334155">
                    Reset
                </a>
            <?php endif; ?>

        </div>

    </form>

    <?php if ($isSearching): ?>
        <p class="muted" style="margin:0 0 8px;font-size:13px">

            Ditemukan <b><?= count($files) ?></b> dokumen

            <?= count($files) >= 200
                ? '(ditampilkan maksimal 200, persempit pencarian)'
                : '' ?>.

        </p>
    <?php endif; ?>

    <div style="display:flex;gap:6px;flex-wrap:wrap;margin:8px 0 12px">

        <?php foreach ($tabs as $k => $lbl): ?>

            <a href="<?= html_escape($tabUrl($k)) ?>"
               class="btn small"
               style="<?= $filter === $k
                   ? 'background:#2563eb;color:#fff'
                   : 'background:#f1f5f9;border:1px solid #cbd5e1;color:#334155' ?>">

                <?= html_escape($lbl) ?>

            </a>

        <?php endforeach; ?>

    </div>

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>Tanggal unggah</th>
                    <th>Nomor agenda / perihal</th>
                    <th>Kategori</th>
                    <th>Nama file</th>
                    <th>Versi</th>
                    <th>Ukuran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($files as $f): ?>

                    <tr>

                        <td>
                            <?= html_escape(
                                date('d-m-Y H:i', strtotime($f['created_at']))
                            ) ?>
                        </td>

                        <td>
                            <b>
                                <?= html_escape($f['nomor_agenda']) ?>
                            </b>

                            <small>
                                <?= html_escape($f['perihal']) ?>
                            </small>
                        </td>

                        <td>
                            <?= html_escape(
                                isset($kategoriLabel[$f['kategori']])
                                    ? $kategoriLabel[$f['kategori']]
                                    : $f['kategori']
                            ) ?>
                        </td>

                        <td>
                            <?= html_escape($f['original_name']) ?>
                        </td>

                        <td>
                            <?= html_escape((string) $f['versi']) ?>
                        </td>

                        <td>
                            <?= number_format(
                                (int) $f['size_bytes'] / 1024,
                                1,
                                ',',
                                '.'
                            ) ?> KB
                        </td>

                        <td>
                            <a class="action-link"
                               href="<?= site_url(
                                   'arsip/download/' .
                                   rawurlencode($f['tipe']) . '/' .
                                   (int) $f['file_id']
                               ) ?>">
                                Unduh
                            </a>
                        </td>

                    </tr>

                <?php endforeach; ?>


                <?php if (empty($files)): ?>

                    <tr>
                        <td colspan="7" class="empty">

                            <?= $isSearching
                                ? 'Tidak ada dokumen yang cocok dengan pencarian.'
                                : 'Belum ada dokumen diarsipkan.' ?>

                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<script>
const typeSelect = document.getElementById('entity_type');
const entitySelect = document.getElementById('entity_id');
const categorySelect = document.getElementById('kategori_file');

const categories = {
    SURAT_MASUK: [
        ['SURAT_ASLI', 'Surat asli'],
        ['LAMPIRAN', 'Lampiran'],
        ['DISPOSISI_DIRJEN', 'Disposisi Dirjen'],
        ['DISPOSISI_SESDITJEN', 'Disposisi Sesditjen'],
        ['DISPOSISI_TUPIM', 'Disposisi Kasubbag TU Pimpinan'],
        ['DISPOSISI_LAINNYA', 'Disposisi pimpinan lainnya'],
        ['BUKTI_TINDAK_LANJUT', 'Bukti tindak lanjut'],
        ['LAINNYA', 'Lainnya']
    ],

    SURAT_KELUAR: [
        ['KONSEP', 'Konsep'],
        ['FINAL', 'Dokumen final'],
        ['LAMPIRAN', 'Lampiran'],
        ['BUKTI_PENGIRIMAN', 'Bukti pengiriman'],
        ['LAINNYA', 'Lainnya']
    ],

    MONITORING: [
        ['BUKTI_TINDAK_LANJUT', 'Bukti tindak lanjut']
    ]
};

function refreshOptions() {

    const type = typeSelect.value;

    Array.from(entitySelect.options).forEach(option => {

        if (option.value) {
            option.hidden = option.dataset.type !== type;
        }

    });

    entitySelect.value = '';
    categorySelect.innerHTML = '';

    categories[type].forEach(([value, label]) => {

        const option = document.createElement('option');

        option.value = value;
        option.textContent = label;

        categorySelect.appendChild(option);

    });

}

typeSelect.addEventListener('change', refreshOptions);

refreshOptions();
</script>
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
