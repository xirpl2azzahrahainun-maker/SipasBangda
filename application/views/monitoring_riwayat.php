<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$filterJenis    = $filterJenis ?? 'all';
$search         = $search ?? '';
$canManage      = (bool)($canManage ?? true);
$statusSmOptions = $statusSmOptions ?? [];
$rows           = $rows ?? [];

$renderStatusText = static function (?string $st): string {
    if (function_exists('status_text')) {
        return (string) status_text($st);
    }
    return ucwords(strtolower(str_replace('_', ' ', (string) $st)));
};
?>

<div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
    <div>
        <h1 style="margin:0 0 4px;font-size:22px">Riwayat Perkembangan Surat</h1>
        <p style="margin:0;color:#64748b;font-size:13px">
            Catatan log linimasa seluruh aktivitas pembaruan perkembangan surat eksternal dan surat internal yang dicatat oleh petugas ULA.
        </p>
    </div>
    <div>
        <a href="<?= site_url('monitoring') ?>" class="btn" style="background:#fff;border:1px solid #cbd5e1;color:#334155;font-size:12px">
            📋 Daftar Monitoring
        </a>
        <a href="<?= site_url('tracking') ?>" target="_blank" class="btn" style="background:#0284c7;color:#fff;font-size:12px;margin-left:6px">
            🔍 Halaman Publik ↗
        </a>
    </div>
</div>

<section class="panel pad">
    <form class="toolbar" method="get" action="<?= site_url('monitoring/riwayat') ?>">
        <label style="min-width:300px;flex:1">Pencarian Riwayat
            <input name="q" value="<?= html_escape($search) ?>" placeholder="Cari nomor agenda, perihal, isi catatan, atau nama petugas ULA">
        </label>

        <label style="min-width:180px">Jenis Surat
            <select name="jenis">
                <option value="all" <?= $filterJenis === 'all' ? 'selected' : '' ?>>-- Semua Jenis Surat --</option>
                <option value="sm" <?= $filterJenis === 'sm' ? 'selected' : '' ?>>✉️ Surat Eksternal Saja</option>
                <option value="sk" <?= $filterJenis === 'sk' ? 'selected' : '' ?>>➤ Surat Internal Saja</option>
            </select>
        </label>

        <button class="btn primary" type="submit">Filter Riwayat</button>
        <?php if ($search !== '' || $filterJenis !== 'all'): ?>
            <a href="<?= site_url('monitoring/riwayat') ?>" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569">Reset</a>
        <?php endif; ?>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:45px;text-align:center">No.</th>
                    <th style="min-width:135px">Waktu Pencatatan</th>
                    <th style="min-width:115px">Jenis Surat</th>
                    <th style="min-width:140px">Nomor Agenda</th>
                    <th style="min-width:160px">Unit / Direktorat</th>
                    <th style="min-width:280px">Catatan Perkembangan</th>
                    <th style="min-width:130px">Petugas ULA</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="8" class="empty">Tidak ada riwayat perkembangan yang sesuai filter.</td></tr>
                <?php else: $no = 1; foreach ($rows as $r): 
                    $jenisKode = $r['jenis_kode'] ?? '';
                    $statusTerbaru = $r['status_terbaru'] ?? '';
                ?>
                    <tr>
                        <td style="text-align:center;color:#64748b"><?= $no++ ?></td>
                        <td style="white-space:nowrap;font-size:12px">
                            <?= !empty($r['waktu_catat']) ? date('d/m/Y H:i', strtotime($r['waktu_catat'])) : '-' ?> WIB
                        </td>
                        <td>
                            <span style="font-size:11px;font-weight:700;padding:2px 7px;border-radius:4px;background:<?= $jenisKode === 'SURAT_KELUAR' ? '#dcfce7' : '#dbeafe' ?>;color:<?= $jenisKode === 'SURAT_KELUAR' ? '#166534' : '#1e40af' ?>">
                                <?= html_escape($r['jenis_label'] ?? '') ?>
                            </span>
                        </td>
                        <td>
                            <span style="font-family:monospace;font-size:13px;font-weight:700;color:#1e3a8a">
                                <?= html_escape($r['nomor_agenda'] ?? '') ?>
                            </span>
                            <small style="display:block;color:#64748b"><?= html_escape(mb_strimwidth($r['perihal'] ?? '', 0, 40, '...')) ?></small>
                        </td>
                        <td>
                            <b style="color:#0f172a"><?= html_escape($r['unit_terkait'] ?? '-') ?></b>
                        </td>
                        <td>
                            <div style="font-size:13px;color:#1e293b;line-height:1.4;white-space:pre-wrap"><?= html_escape($r['isi_perkembangan'] ?? '') ?></div>
                            <?php if ($statusTerbaru !== 'PERKEMBANGAN'): ?>
                                <span class="status blue" style="font-size:10px;margin-top:4px">
                                    Status: <?= html_escape($renderStatusText($statusTerbaru)) ?>
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($r['batas_waktu'])): ?>
                                <span style="font-size:11px;color:#64748b;margin-left:6px">
                                    Batas waktu: <?= date('d/m/Y', strtotime((string)$r['batas_waktu'])) ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span style="font-weight:600;color:#334155;font-size:12px">
                                👤 <?= html_escape($r['nama_petugas'] ?? 'Petugas ULA') ?>
                            </span>
                        </td>
                        <td style="text-align:center;white-space:nowrap">
                            <?php if ($canManage): ?>
                                <button
                                    type="button"
                                    class="btn small btn-edit-riwayat"
                                    style="background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;margin-right:4px"
                                    data-entry-id="<?= (int)$r['entry_id'] ?>"
                                    data-jenis="<?= html_escape($jenisKode) ?>"
                                    data-agenda="<?= html_escape($r['nomor_agenda'] ?? '') ?>"
                                    data-waktu="<?= html_escape(!empty($r['waktu_catat']) ? date('Y-m-d\TH:i', strtotime($r['waktu_catat'])) : '') ?>"
                                    data-batas="<?= html_escape((string)($r['batas_waktu'] ?? '')) ?>"
                                    data-status="<?= html_escape($statusTerbaru) ?>"
                                    data-isi="<?= html_escape($r['isi_perkembangan'] ?? '') ?>"
                                    title="Edit catatan riwayat ini"
                                >
                                    ✏️ Edit
                                </button>
                            <?php endif; ?>
                            <a href="<?= site_url('tracking?q=' . urlencode($r['nomor_agenda'] ?? '')) ?>" target="_blank" class="btn small" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#1e293b" title="Buka tampilan publik surat ini">
                                🔍 Lacak
                            </a>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php if ($canManage): ?>
<div id="modalEditRiwayat" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:9999;align-items:center;justify-content:center;padding:16px">
    <div style="background:#fff;border-radius:12px;max-width:540px;width:100%;padding:20px 22px;box-shadow:0 20px 45px rgba(15,23,42,.25)">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h2 style="margin:0;font-size:17px;color:#0f172a">Edit Catatan Riwayat Perkembangan</h2>
            <button type="button" id="btnCloseEditRiwayat" style="background:none;border:none;font-size:20px;line-height:1;cursor:pointer;color:#64748b">&times;</button>
        </div>
        <form method="post" action="<?= site_url('monitoring/update_riwayat') ?>">
            <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
            <input type="hidden" name="action" value="edit_riwayat">
            <input type="hidden" name="entry_id" id="editEntryId">
            <input type="hidden" name="jenis_kode" id="editJenisKode">
            <input type="hidden" name="filter_jenis" value="<?= html_escape($filterJenis) ?>">
            <input type="hidden" name="filter_q" value="<?= html_escape($search) ?>">

            <div style="margin-bottom:10px;padding:8px 10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:6px;font-size:12px;color:#334155">
                Nomor Agenda: <b id="editAgendaLabel">-</b>
            </div>

            <label id="editWaktuWrap" style="display:block;margin-bottom:10px;font-size:13px;font-weight:600;color:#334155">
                Waktu Pencatatan
                <input type="datetime-local" name="waktu_catat" id="editWaktuCatat" required style="width:100%;margin-top:4px">
            </label>

            <label id="editBatasWrap" style="display:none;margin-bottom:10px;font-size:13px;font-weight:600;color:#334155">
                Batas Waktu Tindak Lanjut
                <input type="date" name="batas_waktu" id="editBatasWaktu" style="width:100%;margin-top:4px">
            </label>

            <label id="editStatusWrap" style="display:block;margin-bottom:10px;font-size:13px;font-weight:600;color:#334155">
                Status Perkembangan
                <select name="status_baru" id="editStatusBaru" data-no-search style="width:100%;margin-top:4px">
                    <?php foreach ($statusSmOptions as $stOpt): ?>
                        <option value="<?= html_escape($stOpt) ?>"><?= html_escape($renderStatusText($stOpt)) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label style="display:block;margin-bottom:14px;font-size:13px;font-weight:600;color:#334155">
                Catatan Perkembangan
                <textarea name="isi_perkembangan" id="editIsiPerkembangan" rows="4" required style="width:100%;margin-top:4px"></textarea>
            </label>

            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" id="btnCancelEditRiwayat" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#334155">Batal</button>
                <button type="submit" class="btn primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<script>
(function () {
    var modal = document.getElementById('modalEditRiwayat');
    if (!modal) return;
    var elId = document.getElementById('editEntryId');
    var elJenis = document.getElementById('editJenisKode');
    var elAgenda = document.getElementById('editAgendaLabel');
    var elWaktuWrap = document.getElementById('editWaktuWrap');
    var elWaktu = document.getElementById('editWaktuCatat');
    var elBatasWrap = document.getElementById('editBatasWrap');
    var elBatas = document.getElementById('editBatasWaktu');
    var elStatusWrap = document.getElementById('editStatusWrap');
    var elStatus = document.getElementById('editStatusBaru');
    var elIsi = document.getElementById('editIsiPerkembangan');

    function closeModal() { modal.style.display = 'none'; }

    document.querySelectorAll('.btn-edit-riwayat').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var jenis = btn.getAttribute('data-jenis') || '';
            elId.value = btn.getAttribute('data-entry-id') || '';
            elJenis.value = jenis;
            elAgenda.textContent = btn.getAttribute('data-agenda') || '-';
            elWaktu.value = btn.getAttribute('data-waktu') || '';
            elBatas.value = btn.getAttribute('data-batas') || '';
            elIsi.value = btn.getAttribute('data-isi') || '';

            if (jenis === 'DISPOSISI_TUJUAN') {
                elWaktuWrap.style.display = 'none';
                elWaktu.required = false;
                elBatasWrap.style.display = 'block';
                elStatusWrap.style.display = 'block';
                elStatus.value = btn.getAttribute('data-status') || 'DIDISTRIBUSIKAN';
            } else if (jenis === 'SURAT_MASUK') {
                elWaktuWrap.style.display = 'block';
                elWaktu.required = true;
                elBatasWrap.style.display = 'none';
                elStatusWrap.style.display = 'block';
                elStatus.value = btn.getAttribute('data-status') || 'DALAM_PROSES';
            } else {
                elWaktuWrap.style.display = 'block';
                elWaktu.required = true;
                elBatasWrap.style.display = 'none';
                elStatusWrap.style.display = 'none';
            }
            modal.style.display = 'flex';
        });
    });

    document.getElementById('btnCloseEditRiwayat').addEventListener('click', closeModal);
    document.getElementById('btnCancelEditRiwayat').addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
})();
</script>
<?php endif; ?>