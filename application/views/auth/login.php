<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SIPAS-BANGDA</title>

    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
</head>

<body class="login-page">
    <section class="login-art">
        <div class="brand light">
            <div class="brand-mark">SB</div>
            <div>
                <b>SIPAS-BANGDA</b>
                <small>Administrasi Persuratan</small>
            </div>
        </div>

        <div class="art-copy">
            <span class="eyebrow">
                SISTEM INFORMASI ADMINISTRASI
            </span>
            <h1>
                Pengelolaan surat yang tertib, terukur, dan terdokumentasi.
            </h1>
            <p>
                Platform administrasi terpusat Unit Layanan Administrasi
                Ditjen Bina Pembangunan Daerah.
            </p>
            <ul>
                <li>Registrasi surat eksternal dan internal</li>
                <li>Disposisi dan monitoring tindak lanjut</li>
                <li>Arsip digital dan riwayat aktivitas</li>
            </ul>
        </div>
        <div class="login-foot">
            SIPAS-BANGDA · Lingkungan pengembangan lokal
        </div>
    </section>

    <section class="login-panel">
        <div class="login-box">
            <h2>Selamat datang</h2>
            <p>
                Masuk menggunakan akun petugas Unit Layanan Administrasi.
            </p>
            <?php if ($error): ?>
                <div class="alert error">
                    <?= html_escape($error) ?>
                </div>
            <?php endif; ?>
            <form method="post"
                  action="<?= site_url('auth/login') ?>"
                  autocomplete="on">
                <input type="hidden"
                       name="<?= $this->security->get_csrf_token_name() ?>"
                       value="<?= $this->security->get_csrf_hash() ?>">
                <label>
                    Username atau email
                    <input
                        type="text"
                        name="identity"
                        required
                        autocomplete="username"
                        autofocus>
                </label>
                <label>
                    Password
                    <input
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password">
                </label>
                <button class="btn primary full" type="submit">
                    Masuk ke aplikasi
                </button>
            </form>

            <div style="margin-top:18px;padding:12px 14px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;text-align:center">
                <b style="color:#166534;font-size:13px;display:block;margin-bottom:2px">
                    🔍 Pegawai Direktorat?
                </b>
                <span style="font-size:12px;color:#475569;display:block;margin-bottom:8px">
                    Pantau perkembangan surat dinas tanpa perlu login.
                </span>
                <a href="<?= site_url('tracking') ?>"
                   style="display:inline-block;background:#16a34a;color:#fff;padding:8px 14px;border-radius:6px;font-size:12px;font-weight:700;text-decoration:none">
                    Lacak Perkembangan Surat Publik →
                </a>
            </div>

            <div class="demo-note">
                Akun dibuat melalui setup_admin.php.
                Jika belum membuat akun pertama, buka halaman setup tersebut terlebih dahulu.
            </div>
        </div>

    </section>

</body>
</html>
