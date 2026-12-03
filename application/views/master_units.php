<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
// Variabel pendukung dengan nilai default/fallback agar view tetap aman jika belum dipassing Controller
$parents = $parents ?? [];
$rows    = $rows ?? [];
?>

<h1>Master Unit Organisasi</h1>
<p class="muted">Master unit Eselon I/II dan unit internal yang menjadi objek monitoring. Unit tujuan tidak dibuatkan akun aplikasi.</p>

<section class="panel pad">
    <h2>Tambah unit</h2>
    <form method="post" action="<?= site_url('master_units/store') ?>">
        <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
        <div class="form-grid">
            <label>
                Kode unit *
                <input name="unit_code" required maxlength="30">
            </label>
            <label>
                Nama unit *
                <input name="unit_name" required maxlength="180">
            </label>
            <label>
                Tingkatan
                <select name="level_unit">
                    <option value="ESELON_I">Eselon I</option>
                    <option value="ESELON_II">Eselon II</option>
                    <option value="INTERNAL">Internal</option>
                    <option value="EKSTERNAL">Eksternal</option>
                    <option value="LAINNYA">Lainnya</option>
                </select>
            </label>
            <label>
                Unit induk
                <select name="parent_id">
                    <option value="">Tanpa induk</option>
                    <?php foreach ($parents as $p): ?>
                        <option value="<?= (int)$p['id'] ?>"><?= html_escape($p['unit_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <p><button class="btn primary">Tambah unit</button></p>
    </form>
</section>

<section class="panel pad" style="margin-top:18px">
    <h2>Daftar unit</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama unit</th>
                    <th>Tingkatan</th>
                    <th>Unit induk</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="5" class="empty">Belum ada data unit organisasi.</td>
                    </tr>
                <?php else: foreach ($rows as $r): ?>
                    <tr>
                        <td><?= html_escape($r['unit_code'] ?? '') ?></td>
                        <td><?= html_escape($r['unit_name'] ?? '') ?></td>
                        <td><?= html_escape($r['level_unit'] ?? '') ?></td>
                        <td><?= html_escape($r['parent_name'] ?? '-') ?></td>
                        <td><?= !empty($r['is_active']) ? 'Aktif' : 'Nonaktif' ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</section>