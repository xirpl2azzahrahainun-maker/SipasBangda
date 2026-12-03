<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$roles            = $roles ?? [];
$unitsList        = $unitsList ?? [];
$ulaUnitId        = $ulaUnitId ?? 0;
$editUser         = $editUser ?? null;
$editUserRoleIds  = $editUserRoleIds ?? [];
$editId           = $editId ?? 0;
$users            = $users ?? [];
$roleMap          = $roleMap ?? [];
?>

<div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:12px">
    <div>
        <h1 style="margin:0 0 4px">Pengelolaan Akun Pegawai Terpusat</h1>
        <p class="muted" style="margin:0">
            Satu akun untuk setiap pegawai Unit Layanan Administrasi (ULA) dengan pengelolaan hak akses multi-peran secara terpusat.
        </p>
    </div>
    <?php if ($editUser): ?>
        <a href="<?= site_url('users') ?>" class="btn small" style="background:#f4f7fb;color:#1769aa;border:1px solid #d6e0ea">
            + Tambah Pegawai Baru
        </a>
    <?php endif; ?>
</div>

<div style="background:#f0f7ff;border:1px solid #cce3f8;border-radius:9px;padding:14px 18px;margin:16px 0;font-size:13px;line-height:1.6;color:#1c3d5a">
    <b style="color:#102a43">📌 Pedoman Akun Terpusat SIPAS-BANGDA:</b>
    <ul style="margin:6px 0 0;padding-left:20px">
        <li>Setiap pegawai ULA hanya memerlukan <b>satu akun login</b>. Tidak perlu membuat akun berbeda untuk tugas yang berbeda.</li>
        <li>Satu pegawai dapat memegang <b>beberapa hak akses sekaligus</b> (misalnya Persuratan + Disposisi).</li>
        <li>Unit Eselon I dan II tidak memiliki akun aplikasi (hanya sebagai objek tujuan surat dan monitoring).</li>
    </ul>
</div>

<section class="panel pad" style="margin-top:18px">
    <h2><?= $editUser ? 'Ubah Akun & Hak Akses: ' . html_escape($editUser['name']) : 'Tambah Akun Pegawai Baru' ?></h2>
    <p class="muted" style="font-size:13px;margin:0 0 16px">
        <?= $editUser 
            ? 'Perbarui informasi pegawai dan centang hak akses tugas yang diemban.' 
            : 'Daftarkan pegawai ULA baru dan tentukan hak akses penugasannya.' ?>
    </p>

    <form method="post" action="<?= site_url('users/store') ?>" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
        <input type="hidden" name="action" value="<?= $editUser ? 'update' : 'create' ?>">
        <?php if ($editUser): ?>
            <input type="hidden" name="user_id" value="<?= (int)$editUser['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <label>Nama Lengkap Pegawai *
                <input name="name" required maxlength="150" value="<?= html_escape($editUser['name'] ?? '') ?>" placeholder="Contoh: Budi Santoso, S.STP">
            </label>

            <label>Username Login *
                <input name="username" required maxlength="100" value="<?= html_escape($editUser['username'] ?? '') ?>" placeholder="Contoh: budi.santoso" autocomplete="username">
            </label>

            <label>Email Dinas (Opsional)
                <input type="email" name="email" maxlength="190" value="<?= html_escape($editUser['email'] ?? '') ?>" placeholder="Contoh: budi@bangda.kemendagri.go.id">
            </label>

            <label>Unit Kerja / Direktorat *
                <select name="unit_id" required>
                    <?php
                    $selectedUnitId = $editUser ? (int)$editUser['unit_id'] : $ulaUnitId;
                    foreach ($unitsList as $un):
                    ?>
                        <option value="<?= (int)$un['id'] ?>" <?= $selectedUnitId === (int)$un['id'] ? 'selected' : '' ?>>
                            <?= html_escape($un['unit_name']) ?> (<?= html_escape($un['level_unit']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <?php if (!$editUser): ?>
                <label>Kata Sandi Awal (Min. 8 karakter) *
                    <input type="password" name="password" required minlength="8" placeholder="Masukkan kata sandi awal" autocomplete="new-password">
                </label>
            <?php else: ?>
                <div style="display:flex;flex-direction:column;justify-content:center;font-size:12px;color:#71849a;padding-top:18px">
                    ℹ️ Kata sandi tidak diubah di form ini. Gunakan tombol <b>Atur Ulang Kata Sandi</b> pada tabel di bawah jika ingin mereset password.
                </div>
            <?php endif; ?>

            <div class="wide" style="margin-top:8px">
                <b style="font-size:13px;color:#102a43;display:block;margin-bottom:8px">
                    Tentukan Hak Akses / Peran Tugas Pegawai * (Dapat dicentang lebih dari satu)
                </b>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:10px">
                    <?php 
                    $roleBadgeInfo = [
                        'SUPER_ADMIN'      => ['label' => 'Administrator', 'desc' => 'Mengelola konfigurasi sistem, database, dan akun pengguna', 'tone' => 'red'],
                        'ADMIN_PERSURATAN' => ['label' => 'Petugas Persuratan ULA', 'desc' => 'Input dan pengelolaan surat eksternal, surat internal, disposisi berjenjang, dan monitoring tindak lanjut', 'tone' => 'blue'],
                        'OPERATOR_UNIT'    => ['label' => 'Operator Unit Eselon II', 'desc' => 'Hanya dapat menginput dan memantau surat internal milik unit Eselon II masing-masing', 'tone' => 'green'],
                    ];

                    foreach ($roles as $r):
                        $code = $r['role_code'];
                        $info = $roleBadgeInfo[$code] ?? ['label' => $r['role_name'], 'desc' => $r['description'] ?? '', 'tone' => 'blue'];
                        $isChecked = $editUser ? in_array((int)$r['id'], $editUserRoleIds, true) : ($code === 'ADMIN_PERSURATAN');
                    ?>
                        <label style="display:flex;gap:10px;align-items:flex-start;background:#fff;border:1px solid #d6e0ea;padding:12px;border-radius:8px;cursor:pointer;margin:0">
                            <input type="checkbox" name="role_ids[]" value="<?= (int)$r['id'] ?>" <?= $isChecked ? 'checked' : '' ?> style="width:auto;margin-top:3px">
                            <div>
                                <b style="font-size:13px;color:#102a43"><?= html_escape($info['label']) ?></b>
                                <small style="display:block;color:#71849a;line-height:1.4;margin-top:2px"><?= html_escape($info['desc']) ?></small>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <p style="margin-top:18px;display:flex;gap:10px">
            <button type="submit" class="btn primary">
                <?= $editUser ? 'Simpan Perubahan Akun' : 'Simpan Akun Pegawai' ?>
            </button>
            <?php if ($editUser): ?>
                <a href="<?= site_url('users') ?>" class="btn" style="background:#f4f7fb;color:#49677f;border:1px solid #d6e0ea">
                    Batal
                </a>
            <?php endif; ?>
        </p>
    </form>
</section>

<section class="panel pad" style="margin-top:22px">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px">
        <div>
            <h2 style="margin:0 0 2px">Daftar Akun Pegawai ULA</h2>
            <small class="muted">Total <?= count($users) ?> pegawai terdaftar</small>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Pegawai</th>
                    <th>Unit Kerja</th>
                    <th>Email Dinas</th>
                    <th>Hak Akses / Peran</th>
                    <th>Terakhir Login</th>
                    <th>Status</th>
                    <th>Aksi & Pengelolaan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): 
                    $uRoles = !empty($u['role_codes']) ? explode(',', $u['role_codes']) : [];
                    $isActive = ((int)$u['is_active'] === 1);
                    $currentUserId = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : 0;
                    $isSelf = ((int)$u['id'] === $currentUserId);
                ?>
                    <tr style="<?= $editId === (int)$u['id'] ? 'background:#f0f7ff' : '' ?>">
                        <td>
                            <b><?= html_escape($u['name']) ?></b>
                            <small style="color:#71849a">@<?= html_escape($u['username']) ?><?= $isSelf ? ' <span style="color:#16845b;font-weight:700">(Anda)</span>' : '' ?></small>
                        </td>
                        <td><small style="color:#334155;font-weight:600"><?= html_escape($u['unit_name'] ?? '-') ?></small></td>
                        <td><?= html_escape($u['email'] ?: '-') ?></td>
                        <td>
                            <div style="display:flex;gap:4px;flex-wrap:wrap">
                                <?php if (empty($uRoles)): ?>
                                    <span class="status red">Belum Ada Peran</span>
                                <?php else: 
                                    foreach ($uRoles as $rc): 
                                        $info = $roleBadgeInfo[$rc] ?? ['label' => $rc, 'tone' => 'blue'];
                                    ?>
                                        <span class="status <?= html_escape($info['tone']) ?>"><?= html_escape($info['label']) ?></span>
                                    <?php endforeach; 
                                endif; ?>
                            </div>
                        </td>
                        <td>
                            <small>
                                <?= !empty($u['last_login_at']) ? date('d-m-Y H:i', strtotime($u['last_login_at'])) : 'Belum pernah login' ?>
                            </small>
                        </td>
                        <td>
                            <span class="status <?= $isActive ? 'green' : 'red' ?>">
                                <?= $isActive ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                                <a href="<?= site_url('users?edit=' . (int)$u['id']) ?>" class="btn small" style="background:#eaf3fb;color:#1768a8;border:1px solid #c7dff3;font-size:12px;padding:5px 8px">
                                    ✏️ Ubah
                                </a>

                                <button type="button" class="btn small" onclick="openResetModal(<?= (int)$u['id'] ?>, '<?= html_escape(addslashes($u['name'])) ?>', '<?= html_escape(addslashes($u['username'])) ?>')" style="background:#fff4df;color:#a96908;border:1px solid #fae1ba;font-size:12px;padding:5px 8px">
                                    🔑 Reset
                                </button>

                                <?php if (!$isSelf): ?>
                                    <form method="post" action="<?= site_url('users/store') ?>" style="display:inline;margin:0" onsubmit="return confirm('Apakah Anda yakin ingin <?= $isActive ? 'menonaktifkan' : 'mengaktifkan' ?> akun <?= html_escape(addslashes($u['name'])) ?>?');">
                                        <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
                                        <input type="hidden" name="action" value="toggle_active">
                                        <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                        <button type="submit" class="btn small" style="<?= $isActive ? 'background:#ffeded;color:#bb3b3b;border:1px solid #f8d7d7;' : 'background:#e8f6ef;color:#16845b;border:1px solid #c4edd7;' ?>font-size:12px;padding:5px 8px">
                                            <?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <!-- Tautan Lihat Log Aktivitas -->
                                <a href="<?= site_url('audit?user_id=' . (int)$u['id']) ?>" class="btn small" style="background:#f4f7fb;color:#49677f;border:1px solid #d6e0ea;font-size:12px;padding:5px 8px" title="Lihat riwayat aktivitas pegawai ini">
                                    📋 Aktivitas
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<div id="resetModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(16,42,67,0.5);z-index:999;align-items:center;justify-content:center">
    <div style="background:#fff;border-radius:12px;padding:24px;width:min(90%,420px);box-shadow:0 10px 25px rgba(0,0,0,0.2)">
        <h3 style="margin:0 0 8px;color:#102a43">Atur Ulang Kata Sandi</h3>
        <p class="muted" style="font-size:13px;margin:0 0 16px" id="resetModalUserText">
            Masukkan kata sandi baru untuk pegawai.
        </p>

        <form method="post" action="<?= site_url('users/store') ?>">
            <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
            <input type="hidden" name="action" value="reset_password">
            <input type="hidden" name="user_id" id="resetModalUserId" value="">

            <label style="display:grid;gap:6px;font-size:13px;font-weight:600">
                Kata Sandi Baru (Min. 8 karakter) *
                <input type="password" name="new_password" id="resetNewPass" required minlength="8" placeholder="Ketik kata sandi baru">
            </label>

            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:20px">
                <button type="button" class="btn" onclick="closeResetModal()" style="background:#f4f7fb;color:#49677f;border:1px solid #d6e0ea">
                    Batal
                </button>
                <button type="submit" class="btn primary">
                    Simpan Kata Sandi Baru
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openResetModal(userId, name, username) {
    document.getElementById('resetModalUserId').value = userId;
    document.getElementById('resetModalUserText').innerHTML = 'Atur ulang kata sandi untuk: <b>' + name + '</b> (@' + username + ')';
    document.getElementById('resetNewPass').value = '';
    document.getElementById('resetModal').style.display = 'flex';
}
function closeResetModal() {
    document.getElementById('resetModal').style.display = 'none';
}
</script>