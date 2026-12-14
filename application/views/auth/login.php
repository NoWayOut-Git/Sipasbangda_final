<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$error  = (string) ($error ?? $this->session->flashdata('error') ?? '');
$notice = (string) ($notice ?? $this->session->flashdata('success') ?? '');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SIPAS-BANGDA</title>
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
    <style>
        * {
            box-sizing: border-box;
        }

        body.login-page {
            margin: 0;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            font-family: Inter, "Segoe UI", Roboto, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
        }

        .login-art {
            background: linear-gradient(145deg, #0f2744 0%, #1d4ed8 100%);
            color: #fff;
            padding: 44px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand.light {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #2563eb;
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 16px;
        }

        .brand.light small {
            display: block;
            color: #cbd5e1;
            font-size: 12px;
        }

        .art-copy {
            max-width: 480px;
            margin: 32px 0;
        }

        .eyebrow {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #93c5fd;
            margin-bottom: 10px;
        }

        .art-copy h1 {
            margin: 0 0 12px;
            font-size: 28px;
            line-height: 1.25;
        }

        .art-copy p {
            margin: 0 0 18px;
            color: #e2e8f0;
            font-size: 14px;
            line-height: 1.6;
        }

        .art-copy ul {
            margin: 0;
            padding-left: 18px;
            color: #f8fafc;
            font-size: 13px;
            line-height: 1.8;
        }

        .login-foot {
            font-size: 12px;
            color: #cbd5e1;
        }

        .login-panel {
            display: grid;
            place-items: center;
            padding: 32px 24px;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
        }

        .login-box h2 {
            margin: 0 0 6px;
            font-size: 22px;
        }

        .login-box > p {
            margin: 0 0 18px;
            font-size: 13px;
            color: #64748b;
        }

        .login-box form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .login-box label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .login-box input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }

        .login-box input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 11px 16px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn.primary {
            background: #2563eb;
            color: #fff;
        }

        .btn.primary:hover {
            background: #1d4ed8;
        }

        .btn.full {
            width: 100%;
        }

        .alert {
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .alert.error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .alert.success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .demo-note {
            margin-top: 16px;
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
            text-align: center;
        }

        @media (max-width: 860px) {
            body.login-page {
                grid-template-columns: 1fr;
            }
            .login-art {
                padding: 28px 24px;
            }
        }
    </style>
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
            <span class="eyebrow">SISTEM INFORMASI ADMINISTRASI</span>
            <h1>Pengelolaan surat yang tertib, terukur, dan terdokumentasi.</h1>
            <p>Platform administrasi terpusat Unit Layanan Administrasi Ditjen Bina Pembangunan Daerah.</p>
            <ul>
                <li>Registrasi surat eksternal dan internal</li>
                <li>Disposisi dan monitoring tindak lanjut</li>
                <li>Arsip digital dan riwayat aktivitas</li>
            </ul>
        </div>

        <div class="login-foot">SIPAS-BANGDA · Lingkungan pengembangan lokal</div>
    </section>

    <section class="login-panel">
        <div class="login-box">
            <h2>Selamat datang</h2>
            <p>Masuk menggunakan akun petugas Unit Layanan Administrasi.</p>

            <?php if ($error !== ''): ?>
                <div class="alert error"><?= html_escape($error) ?></div>
            <?php endif; ?>

            <?php if ($notice !== ''): ?>
                <div class="alert success"><?= html_escape($notice) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('auth/login') ?>" autocomplete="on">
                <?php if ($this->config->item('csrf_protection')): ?>
                    <input type="hidden"
                           name="<?= html_escape($this->security->get_csrf_token_name()) ?>"
                           value="<?= html_escape($this->security->get_csrf_hash()) ?>">
                <?php endif; ?>

                <label>
                    Username atau email
                    <input type="text" name="identity" required autocomplete="username" autofocus>
                </label>

                <label>
                    Password
                    <input type="password" name="password" required autocomplete="current-password">
                </label>

                <button class="btn primary full" type="submit">Masuk ke aplikasi</button>
            </form>

            <div style="margin-top:18px;padding:12px 14px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;text-align:center">
                <b style="color:#166534;font-size:13px;display:block;margin-bottom:2px">🔍 Pegawai Direktorat?</b>
                <span style="font-size:12px;color:#475569;display:block;margin-bottom:8px">Pantau perkembangan surat dinas tanpa perlu login.</span>
                <a href="<?= site_url('tracking') ?>" style="display:inline-block;background:#16a34a;color:#fff;padding:8px 14px;border-radius:6px;font-size:12px;font-weight:700;text-decoration:none">
                    Lacak Perkembangan Surat Publik →
                </a>
            </div>

            <div class="demo-note">
                Akun dibuat melalui <a href="<?= site_url('setup_admin') ?>">setup_admin</a>. Jika belum membuat akun pertama, buka halaman setup tersebut terlebih dahulu.
            </div>
        </div>
    </section>
</body>
</html>