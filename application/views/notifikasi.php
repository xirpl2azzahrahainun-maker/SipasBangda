<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$filter        = $filter ?? 'all';
$notifications = $notifications ?? [];
$unreadCount   = (int) ($unreadCount ?? 0);
$urgentCount   = (int) ($urgentCount ?? 0);
$kpiOverdue    = (int) ($kpiOverdue ?? 0);
$kpiDueSoon    = (int) ($kpiDueSoon ?? 0);
$kpiPendingSM  = (int) ($kpiPendingSM ?? 0);
$activeUsers   = $activeUsers ?? [];
$canManage     = (bool) ($canManage ?? true);
?>

<div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:12px">
    <div>
        <h1 style="margin:0 0 4px">Notifikasi & Pengingat Otomatis</h1>
        <p class="muted" style="margin:0">Pemantauan otomatis batas waktu disposisi, surat tertunda, dan memo tindak lanjut persuratan.</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <form method="post" action="<?= site_url('notifikasi/sync') ?>" style="margin:0">
            <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
            <input type="hidden" name="action" value="sync_reminders">
            <button type="submit" class="btn" style="background:#1769aa;color:#fff;padding:8px 14px;font-size:13px">
                🔄 Sinkronkan Pengingat
            </button>
        </form>
        <?php if ($unreadCount > 0): ?>
            <form method="post" action="<?= site_url('notifikasi/mark_all_read') ?>" style="margin:0">
                <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
                <input type="hidden" name="action" value="mark_all_read">
                <button type="submit" class="btn" style="background:#eaf3fb;color:#1768a8;padding:8px 14px;font-size:13px;border:1px solid #c7dff3">
                    ✓ Tandai Semua Dibaca
                </button>
            </form>
        <?php endif; ?>
        <form method="post" action="<?= site_url('notifikasi/delete_read') ?>" style="margin:0" onsubmit="return confirm('Hapus semua notifikasi yang sudah dibaca?');">
            <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
            <input type="hidden" name="action" value="delete_all_read">
            <button type="submit" class="btn" style="background:#f4f7fb;color:#66788a;padding:8px 14px;font-size:13px;border:1px solid #d6e0ea">
                🗑 Bersihkan Riwayat
            </button>
        </form>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px;margin:18px 0">
    <div class="panel pad" style="margin:0;border-left:4px solid #1769aa">
        <div style="font-size:12px;color:#71849a;font-weight:600">BELUM DIBACA</div>
        <div style="font-size:28px;font-weight:800;color:#102a43;margin:6px 0 2px"><?= number_format($unreadCount) ?></div>
        <small style="color:#71849a">Dari seluruh notifikasi masuk</small>
    </div>
    <div class="panel pad" style="margin:0;border-left:4px solid #bb3b3b;background:<?= $kpiOverdue > 0 ? '#fffafa' : '#fff' ?>">
        <div style="font-size:12px;color:<?= $kpiOverdue > 0 ? '#bb3b3b' : '#71849a' ?>;font-weight:600">DISPOSISI TERLAMBAT</div>
        <div style="font-size:28px;font-weight:800;color:#bb3b3b;margin:6px 0 2px"><?= number_format($kpiOverdue) ?></div>
        <small style="color:#71849a">Melewati batas waktu tindak lanjut</small>
    </div>
    <div class="panel pad" style="margin:0;border-left:4px solid #a96908">
        <div style="font-size:12px;color:#a96908;font-weight:600">JATUH TEMPO (H-3)</div>
        <div style="font-size:28px;font-weight:800;color:#a96908;margin:6px 0 2px"><?= number_format($kpiDueSoon) ?></div>
        <small style="color:#71849a">Tenggat 3 hari ke depan</small>
    </div>
    <div class="panel pad" style="margin:0;border-left:4px solid #25628e">
        <div style="font-size:12px;color:#25628e;font-weight:600">PERLU DISPOSISI</div>
        <div style="font-size:28px;font-weight:800;color:#25628e;margin:6px 0 2px"><?= number_format($kpiPendingSM) ?></div>
        <small style="color:#71849a">Surat belum didisposisi > 24 jam</small>
    </div>
</div>

<!-- Tabs Filter -->
<div style="display:flex;gap:8px;flex-wrap:wrap;margin:20px 0 14px;border-bottom:1px solid #d6e0ea;padding-bottom:10px">
    <a href="<?= site_url('notifikasi?filter=all') ?>" class="btn small" style="<?= $filter === 'all' ? 'background:#102a43;color:#fff;' : 'background:#fff;color:#334d6e;border:1px solid #d6e0ea;' ?>">
        Semua
    </a>
    <a href="<?= site_url('notifikasi?filter=unread') ?>" class="btn small" style="<?= $filter === 'unread' ? 'background:#102a43;color:#fff;' : 'background:#fff;color:#334d6e;border:1px solid #d6e0ea;' ?>">
        Belum Dibaca <?= ($unreadCount > 0 ? "($unreadCount)" : '') ?>
    </a>
    <a href="<?= site_url('notifikasi?filter=overdue') ?>" class="btn small" style="<?= $filter === 'overdue' ? 'background:#bb3b3b;color:#fff;' : 'background:#fff;color:#bb3b3b;border:1px solid #f2c7c7;' ?>">
        ⚠️ Terlambat
    </a>
    <a href="<?= site_url('notifikasi?filter=due_soon') ?>" class="btn small" style="<?= $filter === 'due_soon' ? 'background:#a96908;color:#fff;' : 'background:#fff;color:#a96908;border:1px solid #fae1ba;' ?>">
        ⏳ Mendekati Batas Waktu
    </a>
    <a href="<?= site_url('notifikasi?filter=disposisi') ?>" class="btn small" style="<?= $filter === 'disposisi' ? 'background:#102a43;color:#fff;' : 'background:#fff;color:#334d6e;border:1px solid #d6e0ea;' ?>">
        Disposisi
    </a>
    <a href="<?= site_url('notifikasi?filter=surat_masuk') ?>" class="btn small" style="<?= $filter === 'surat_masuk' ? 'background:#102a43;color:#fff;' : 'background:#fff;color:#334d6e;border:1px solid #d6e0ea;' ?>">
        Surat Eksternal
    </a>
    <a href="<?= site_url('notifikasi?filter=surat_keluar') ?>" class="btn small" style="<?= $filter === 'surat_keluar' ? 'background:#102a43;color:#fff;' : 'background:#fff;color:#334d6e;border:1px solid #d6e0ea;' ?>">
        Surat Internal
    </a>
</div>

<!-- Daftar Notifikasi -->
<section class="panel" style="margin-top:14px">
    <div class="panel-head">
        <b>Daftar Notifikasi & Pengingat</b>
        <span>Menampilkan <?= count($notifications) ?> notifikasi</span>
    </div>

    <?php if (empty($notifications)): ?>
        <div class="empty" style="padding:48px 20px;text-align:center">
            <div style="font-size:36px;margin-bottom:8px">🔔</div>
            <h3 style="margin:0 0 6px;color:#102a43">Tidak ada notifikasi</h3>
            <p class="muted" style="margin:0">Saat ini tidak ada pengingat atau notifikasi pada filter ini.</p>
        </div>
    <?php else: ?>
        <div style="display:flex;flex-direction:column">
            <?php foreach ($notifications as $n): 
                $isRead = ($n['read_at'] !== null);
                $badgeText   = function_exists('get_notification_badge') ? get_notification_badge($n['title'], $n['entity_type'])[0] : 'INFO';
                $badgeColor  = function_exists('get_notification_badge') ? get_notification_badge($n['title'], $n['entity_type'])[1] : 'blue';
                $targetUrl   = function_exists('get_notification_target_url') ? get_notification_target_url($n['entity_type'], (int)$n['entity_id']) : '#';
                $tgl         = !empty($n['created_at']) ? date('d M Y, H:i', strtotime($n['created_at'])) : '-';
            ?>
                <div style="padding:16px 20px;border-bottom:1px solid #edf1f5;display:flex;gap:14px;align-items:flex-start;background:<?= $isRead ? '#fff' : '#f9fbfe' ?>;transition:background 0.2s">
                    <div style="margin-top:4px;font-size:18px">
                        <?php if ($badgeColor === 'red'): ?>
                            🚨
                        <?php elseif ($badgeColor === 'amber'): ?>
                            ⏰
                        <?php else: ?>
                            ℹ️
                        <?php endif; ?>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:4px">
                            <span class="status <?= html_escape($badgeColor) ?>"><?= html_escape($badgeText) ?></span>
                            <?php if (!$isRead): ?>
                                <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#1769aa" title="Belum dibaca"></span>
                            <?php endif; ?>
                            <b style="font-size:14px;color:<?= $isRead ? '#334d6e' : '#102a43' ?>">
                                <?= html_escape($n['title'] ?? '') ?>
                            </b>
                            <span style="font-size:11px;color:#8695a3;margin-left:auto"><?= html_escape($tgl) ?></span>
                        </div>
                        <div style="font-size:13px;line-height:1.6;color:<?= $isRead ? '#596d82' : '#1c364f' ?>;margin-bottom:8px">
                            <?= nl2br(html_escape($n['message'] ?? '')) ?>
                        </div>
                        <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;font-size:12px">
                            <?php if ($targetUrl): ?>
                                <a href="<?= html_escape($targetUrl) ?>" class="action-link" style="display:inline-flex;align-items:center;gap:4px">
                                    ➜ Buka Dokumen / Tindak Lanjut
                                </a>
                            <?php endif; ?>

                            <form method="post" action="<?= site_url('notifikasi/update_status') ?>" style="display:inline;margin:0">
                                <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
                                <input type="hidden" name="id" value="<?= $n['id'] ?>">
                                <?php if ($isRead): ?>
                                    <input type="hidden" name="action" value="mark_unread">
                                    <button type="submit" style="background:none;border:0;color:#71849a;cursor:pointer;padding:0;text-decoration:underline;font-size:12px">
                                        Tandai belum dibaca
                                    </button>
                                <?php else: ?>
                                    <input type="hidden" name="action" value="mark_read">
                                    <button type="submit" style="background:none;border:0;color:#1768a8;font-weight:600;cursor:pointer;padding:0;text-decoration:underline;font-size:12px">
                                        ✓ Tandai sudah dibaca
                                    </button>
                                <?php endif; ?>
                            </form>

                            <form method="post" action="<?= site_url('notifikasi/delete') ?>" style="display:inline;margin:0" onsubmit="return confirm('Hapus notifikasi ini?');">
                                <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $n['id'] ?>">
                                <button type="submit" style="background:none;border:0;color:#bb3b3b;cursor:pointer;padding:0;font-size:12px">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php if ($canManage): ?>
    <section class="panel pad" style="margin-top:24px">
        <h2>Kirim Memo / Pengingat Manual ke Petugas</h2>
        <p class="muted">Gunakan formulir ini untuk memberikan instruksi pengingat khusus kepada petugas Unit Layanan Administrasi.</p>
        
        <form method="post" action="<?= site_url('notifikasi/send_manual') ?>" style="margin-top:14px">
            <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
            <input type="hidden" name="action" value="send_manual">

            <div class="form-grid">
                <label>Target Penerima *
                    <select name="target_type" id="target_type" onchange="document.getElementById('user_select_wrap').style.display = (this.value==='all') ? 'none' : 'block';">
                        <option value="single">Petugas Tertentu</option>
                        <option value="all">Seluruh Petugas Aktif (Broadcast)</option>
                    </select>
                </label>

                <div id="user_select_wrap">
                    <label>Pilih Petugas *
                        <select name="target_user_id">
                            <option value="">Pilih Petugas</option>
                            <?php foreach ($activeUsers as $u): ?>
                                <option value="<?= $u['id'] ?>"><?= html_escape($u['name']) ?> (<?= html_escape($u['username']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>

                <label class="wide">Judul Memo / Pengingat *
                    <input name="title" required placeholder="Contoh: Percepatan Konfirmasi Surat ke Dit. SUPD II" maxlength="180">
                </label>

                <label>Terkait Dokumen (Opsional)
                    <select name="entity_type">
                        <option value="">Tidak Terkait Langsung</option>
                        <option value="SURAT_MASUK">Surat Eksternal</option>
                        <option value="DISPOSISI">Disposisi</option>
                        <option value="DISPOSISI_TUJUAN">Monitoring Tindak Lanjut</option>
                        <option value="SURAT_KELUAR">Surat Internal</option>
                    </select>
                </label>

                <label>ID Dokumen / Nomor Entitas (Opsional)
                    <input type="number" name="entity_id" placeholder="Contoh ID referensi surat">
                </label>

                <label class="wide">Isi Pesan / Arahan Pengingat *
                    <textarea name="message" rows="3" required placeholder="Tuliskan arahan pengingat atau instruksi tindak lanjut secara jelas..."></textarea>
                </label>
            </div>

            <p style="margin-top:14px">
                <button type="submit" class="btn primary">Kirim Pengingat Manual</button>
            </p>
        </form>
    </section>
<?php endif; ?>

<section class="panel pad" style="margin-top:20px;background:#f9fbfd">
    <h3 style="margin:0 0 6px;font-size:14px;color:#102a43">Informasi Otomatisasi (Cron Job / Windows Task Scheduler)</h3>
    <p class="muted" style="font-size:12px;margin:0 0 10px;line-height:1.6">
        Sistem secara otomatis mengevaluasi pengingat setiap kali pengguna aktif membuka aplikasi. Untuk server produksi, Anda juga dapat menjadwalkan script cron independen melalui Task Scheduler (Windows) atau crontab (Linux) setiap hari pada pukul 08:00 WIB:
    </p>
    <code style="display:block;background:#eef3f8;padding:8px 12px;border-radius:6px;font-size:12px;color:#173f5f">
        php c:\xampp\htdocs\sipasbangda\cron_reminders.php
    </code>
</section>