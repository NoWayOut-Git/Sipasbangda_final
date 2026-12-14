<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Setup SIPAS-BANGDA</title>
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
</head>
<body class="auth-body">
    <main class="auth-card">
        <div class="brand">
            <div class="brand-mark">SB</div>
            <div><b>SIPAS-BANGDA</b><small>Setup administrator awal</small></div>
        </div>
        <h1>Buat akun Super Admin</h1>
        <p class="muted">Halaman ini hanya digunakan satu kali untuk membuat akun pertama.</p>
        
        <?php if (!empty($message)): ?>
            <div class="alert success"><?= html_escape($message) ?></div>
        <?php endif; ?>
        
        <?php if (!empty($error)): ?>
            <div class="alert error"><?= html_escape($error) ?></div>
        <?php endif; ?>
        
        <?php if ((int)($count ?? 0) === 0): ?>
            <form method="post" action="<?= site_url('setup_admin/store') ?>">
                <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
                <label>Nama lengkap
                    <input name="name" required maxlength="150">
                </label>
                <label>Username
                    <input name="username" required maxlength="100" autocomplete="username">
                </label>
                <label>Email (opsional)
                    <input type="email" name="email" maxlength="190">
                </label>
                <label>Password (minimal 12 karakter)
                    <input type="password" name="password" required minlength="12" autocomplete="new-password">
                </label>
                <button class="btn primary full" type="submit">Buat akun Super Admin</button>
            </form>
        <?php else: ?>
            <a class="btn primary full" href="<?= site_url('login') ?>">Ke halaman login</a>
        <?php endif; ?>
        
        <p class="security-note">Jangan gunakan password contoh. Setelah akun berhasil dibuat, hapus file <b>setup_admin.php</b> (atau controller terkait).</p>
    </main>
</body>
</html>