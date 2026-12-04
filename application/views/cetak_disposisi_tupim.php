<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$disposisiList = $disposisiList ?? [];
$tujuanList    = $tujuanList ?? [];

$targetCodes = [];
$targetNames = [];
foreach ($tujuanList as $r) {
    $code = (string) ($r['unit_code'] ?? '');
    $name = (string) ($r['unit_name'] ?? '');
    if ($code !== '') {
        $targetCodes[]      = $code;
        $targetNames[$code] = $name;
    }
}

$teruskan = [
    'KASUBBAG_TU_PEIPD' => 'KASUBBAG TU DIT. PEIPD',
    'KASUBBAG_TU_SUPD1' => 'KASUBBAG TU DIT. SUPD I',
    'KASUBBAG_TU_SUPD2' => 'KASUBBAG TU DIT. SUPD II',
    'KASUBBAG_TU_SUPD3' => 'KASUBBAG TU DIT. SUPD III',
    'KASUBBAG_TU_SUPD4' => 'KASUBBAG TU DIT. SUPD IV',
    'KABAG_LAINNYA'     => 'KABAG / UNIT TERKAIT LAINNYA',
];

$extraRows = [];
foreach ($targetNames as $code => $name) {
    if (!isset($teruskan[$code])) {
        $extraRows[] = $name;
    }
}

$arahan = [
    'Sangat Segera',
    'Segera',
    'Buat Tanggapan dan Saran',
    'Telaah dan Laporkan',
    'Proses lebih lanjut sesuai ketentuan',
    'Teliti / Cermati',
    'Ikuti Perkembangannya',
    'Koordinasikan / Konfirmasikan',
    'Bicarakan dengan saya',
    'Siapkan Bahan',
    'Dampingi / Wakili / Tugaskan yang Kompeten dan Laporkan',
    'Jadwalkan',
    'ACC / Ingatkan / Diterima / UMP',
    'Edarkan / File / Simpan',
];

$checked      = [];
$catatanParts = [];
$namaPejabat  = '';

foreach ($disposisiList as $d) {
    $ins = (string) ($d['instruksi'] ?? '');
    if (preg_match('/^Petunjuk Checklist:\n((?:- .*(?:\n|$))+)/u', $ins, $m)) {
        foreach (preg_split('/\n/', trim($m[1])) as $line) {
            $checked[] = trim(substr($line, 2));
        }
        $ins = trim(substr($ins, strlen($m[0])));
    }
    $ins = preg_replace('/^(Arahan Pimpinan|Instruksi\/Tindak Lanjut|Catatan Tambahan):\n/mu', '', (string) $ins);
    if (trim((string) $ins) !== '') {
        $catatanParts[] = trim((string) $ins);
    }
    if (!empty($d['nama_pemberi_arahan'])) {
        $namaPejabat = (string) $d['nama_pemberi_arahan'];
    }
}

$catatan = implode("\n\n", $catatanParts);
if ($namaPejabat === '') {
    $namaPejabat = 'Hasan Basri, S.STP., M.Tr.I.P';
}

$tglDisposisi = !empty($disposisiList) ? (string) ($disposisiList[0]['tanggal_disposisi'] ?? '') : '';
$tglDiterima  = $tglDisposisi !== '' ? $tglDisposisi : (string) ($surat['tanggal_terima'] ?? '');

$bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tgl = static function (?string $d) use ($bulan): string {
    $t = $d ? strtotime($d) : false;
    return $t ? date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t) : '-';
};

$sifat = (string) ($surat['sifat_surat'] ?? '');
$sifatChecked = [
    'Sangat Segera' => in_array('Sangat Segera', $checked, true),
    'Segera'        => in_array('Segera', $checked, true),
    'Penting'       => $sifat === 'PENTING',
    'Pribadi'       => false,
    'Rahasia'       => in_array($sifat, ['RAHASIA', 'SANGAT_RAHASIA'], true),
];

$box   = static fn(bool $on): string => '<span class="cb">' . ($on ? '&#10003;' : '') . '</span>';
$title = 'Disposisi Kasubbag TU Pimpinan ' . (string) ($surat['nomor_agenda'] ?? '');
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title><?= html_escape($title) ?></title>
    <style>
    @page {
        size: 165mm 215mm;
        margin: 7mm;
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 9.5pt;
        color: #000;
        background: #f1f5f9;
        margin: 0;
        padding: 20px;
    }

    .action-bar {
        max-width: 151mm;
        margin: 0 auto 14px;
        display: flex;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn {
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 13px;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
    }

    .btn.primary {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    .sheet {
        width: 151mm;
        max-width: 100%;
        margin: 0 auto;
        background: #fff;
        padding: 0;
    }

    .kop {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 6px;
    }

    .kop img {
        height: 62px;
        width: auto;
        flex: none;
    }

    .kop .teks-kop {
        flex: 1;
        text-align: center;
        font-weight: 700;
        line-height: 1.2;
        font-size: 10.5pt;
        padding-right: 40px;
    }

    table.box {
        width: 100%;
        border-collapse: collapse;
        border: 3px solid #000;
    }

    table.box td {
        vertical-align: top;
        padding: 4px 6px;
        font-size: 9.5pt;
    }

    .judul {
        text-align: center;
        font-weight: 700;
        font-size: 12pt;
        border-bottom: 2px solid #000;
        padding: 2px 0 !important;
    }

    .r-top td {
        border-bottom: 2px solid #000;
    }

    .r-top td.l {
        width: 52%;
        border-right: 2px solid #000;
    }

    .r-top p {
        margin: 0 0 4px;
    }

    .r-top .gap {
        height: 16px;
    }

    .r-hal td {
        border-bottom: 2px solid #000;
        height: 60px;
    }

    .r-mid td {
        border-bottom: 2px solid #000;
        padding-top: 4px;
    }

    .r-mid td.l {
        width: 46%;
        border-right: 0;
    }

    .item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin: 0 0 5px;
        font-size: 9pt;
        line-height: 1.15;
    }

    .cb {
        flex: none;
        display: inline-block;
        width: 12px;
        height: 12px;
        border: 1.3px solid #000;
        border-radius: 2px;
        text-align: center;
        font-size: 10px;
        line-height: 10px;
        font-weight: 700;
        margin-top: 1px;
    }

    .sifat {
        font-size: 9.5pt;
    }

    .sifat .cb {
        margin: 0 3px 0 4px;
        vertical-align: middle;
    }

    .catatan {
        height: 165px;
        position: relative;
    }

    .catatan .tgl {
        position: absolute;
        right: 12px;
        top: 4px;
        font-size: 9.5pt;
    }

    .catatan .teks {
        white-space: pre-wrap;
        font-size: 9pt;
        margin-top: 3px;
        max-width: 70%;
        max-height: 105px;
        overflow: hidden;
    }

    .nama {
        position: absolute;
        right: 6px;
        bottom: 3px;
        font-size: 9.5pt;
    }

    @media print {
        body {
            background: #fff;
            padding: 0;
        }

        .action-bar {
            display: none !important;
        }

        .sheet {
            width: 100%;
            max-width: 100%;
            padding: 0;
        }

        .cb,
        table.box {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
    </style>
</head>

<body>
    <div class="action-bar">
        <a class="btn" href="<?= site_url('lembar_disposisi?surat_masuk_id=' . ($surat['id'] ?? '')) ?>">&larr; Kembali
            / Edit Disposisi</a>
        <span>
            <a class="btn"
                href="<?= site_url('cetak_disposisi?id=' . ($surat['id'] ?? '') . '&format=dirjen') ?>">Format
                Dirjen</a>
            <a class="btn" href="<?= site_url('cetak_disposisi_sesditjen?id=' . ($surat['id'] ?? '')) ?>">Format
                Sesditjen</a>
        </span>
        <button type="button" class="btn primary" onclick="window.print()">Cetak Lembar Disposisi TU Pimpinan</button>
    </div>

    <div class="sheet">
        <div class="kop">
            <img src="<?= base_url('assets/logo_kemendagri.png') ?>" alt="" onerror="this.style.display='none'">
            <div class="teks-kop">
                KEMENTERIAN DALAM NEGERI<br>REPUBLIK INDONESIA<br>DIREKTORAT JENDERAL BINA PEMBANGUNAN
                DAERAH<br>KASUBBAG TATA USAHA PIMPINAN
            </div>
        </div>

        <table class="box">
            <tr>
                <td colspan="2" class="judul">LEMBAR DISPOSISI</td>
            </tr>

            <tr class="r-top">
                <td class="l">
                    <p>Surat dari &nbsp;: <?= html_escape($surat['asal_nama'] ?? '') ?></p>
                    <div class="gap"></div>
                    <p>No. Surat &nbsp;: <?= html_escape($surat['nomor_surat'] ?? '') ?></p>
                    <p>Tgl. Surat &nbsp;: <?= html_escape($tgl($surat['tanggal_surat'] ?? null)) ?></p>
                </td>
                <td>
                    <p>Diterima tgl &nbsp;: <?= html_escape($tgl($tglDiterima)) ?></p>
                    <p>Waktu &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</p>
                    <p>No. Agenda &nbsp;: <b><?= html_escape($surat['nomor_agenda'] ?? '') ?></b></p>
                    <div class="sifat">Sifat :
                        <?= $box($sifatChecked['Sangat Segera']) ?>Sangat Segera
                        <?= $box($sifatChecked['Segera']) ?>Segera<br>
                        <span style="display:inline-block;width:46px"></span>
                        <?= $box($sifatChecked['Penting']) ?>Penting
                        <?= $box($sifatChecked['Pribadi']) ?>Pribadi
                        <?= $box($sifatChecked['Rahasia']) ?>Rahasia
                    </div>
                </td>
            </tr>

            <tr class="r-hal">
                <td colspan="2"><i>Hal:</i> <?= html_escape($surat['perihal'] ?? '') ?></td>
            </tr>

            <tr class="r-mid">
                <td class="l">
                    Diteruskan kepada :
                    <div style="height:8px"></div>
                    <?php foreach ($teruskan as $code => $label): ?>
                    <div class="item">
                        <?= $box(in_array($code, $targetCodes, true)) ?><span><?= html_escape($label) ?></span></div>
                    <?php endforeach; ?>
                    <?php foreach ($extraRows as $exName): ?>
                    <div class="item"><?= $box(true) ?><span><?= html_escape($exName) ?></span></div>
                    <?php endforeach; ?>
                </td>
                <td>
                    Arahan :
                    <div style="height:8px"></div>
                    <?php foreach ($arahan as $a): ?>
                    <div class="item"><?= $box(in_array($a, $checked, true)) ?><span><?= html_escape($a) ?></span></div>
                    <?php endforeach; ?>
                </td>
            </tr>

            <tr>
                <td colspan="2" class="catatan">
                    <i>Catatan:</i>
                    <?php if ($tglDisposisi !== ''): ?><div class="tgl">
                        <?= html_escape(date('d-m-Y', strtotime($tglDisposisi))) ?></div><?php endif; ?>
                    <?php if ($catatan !== ''): ?><div class="teks"><?= html_escape($catatan) ?></div><?php endif; ?>
                    <div class="nama"><?= html_escape($namaPejabat) ?></div>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>