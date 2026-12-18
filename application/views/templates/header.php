<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$seg1            = strtolower((string) $this->uri->segment(1));
$seg2            = strtolower((string) $this->uri->segment(2));
$pageTitle       = $pageTitle ?? 'SIPAS-BANGDA';
$breadcrumb      = $breadcrumb ?? ucwords(str_replace('_', ' ', $seg1 ?: 'Dashboard'));
$displayName     = $displayName ?? ($this->session->userdata('name') ?: ($this->session->userdata('username') ?: 'Pengguna'));
$userRoleDisplay = $userRoleDisplay ?? 'Petugas ULA';
$unreadNotif     = (int) ($unreadNotif ?? 0);

$isSmOpen  = in_array($seg1, ['surat_masuk', 'lembar_disposisi'], true);
$isSkOpen  = ($seg1 === 'surat_keluar');
$isMonOpen = ($seg1 === 'monitoring');
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($pageTitle) ?> | SIPAS-BANGDA</title>
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
    <style>
    body.app-layout {
        display: block;
        margin: 0;
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: 250px;
        height: 100vh;
        overflow-y: auto;
        overflow-x: hidden;
        z-index: 1000;
        transition: transform 0.22s ease;
        scrollbar-width: none;
    }

    .sidebar::-webkit-scrollbar {
        display: none;
    }

    .sidebar-top-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        padding: 14px 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-top-row .brand {
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        flex: 1;
    }

    .sidebar-top-row .brand-mark {
        width: 34px;
        height: 34px;
        font-size: 13px;
        flex-shrink: 0;
    }

    .sidebar-top-row .brand b {
        font-size: 13px;
        white-space: nowrap;
        display: block;
    }

    .sidebar-top-row .brand small {
        font-size: 10px;
        white-space: nowrap;
        display: block;
    }

    .main-area {
        margin-left: 250px;
        min-height: 100vh;
        min-width: 0;
        transition: margin-left 0.22s ease;
    }

    .content {
        width: 100%;
        padding: 18px 24px;
        box-sizing: border-box;
    }

    .content>.page {
        margin: 0 !important;
        padding: 0 !important;
        min-height: auto !important;
        width: 100% !important;
    }

    body.sidebar-collapsed .sidebar {
        transform: translateX(-100%) !important;
    }

    body.sidebar-collapsed .main-area {
        margin-left: 0 !important;
    }

    .topbar-toggle-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: 1px solid #d6e0ea;
        background: #ffffff;
        color: #102a43;
        cursor: pointer;
        font-size: 16px;
        margin-right: 12px;
    }

    .topbar-toggle-btn:hover {
        background: #f1f5f9;
    }

    .sidebar-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        z-index: 999;
    }

    body.sidebar-mobile-open .sidebar-backdrop {
        display: block;
    }

    @media(max-width: 900px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .main-area {
            margin-left: 0;
        }

        body.sidebar-mobile-open .sidebar {
            transform: translateX(0);
            box-shadow: 8px 0 30px rgba(15, 23, 42, 0.35);
        }
    }
    </style>
</head>

<body class="app-layout">
    <script>
    if (window.innerWidth > 900 && localStorage.getItem('sipas_sidebar_collapsed') === '1') {
        document.body.classList.add('sidebar-collapsed');
    }
    </script>

    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeMobileSidebar()"></div>

    <aside class="sidebar" id="appSidebar">
        <div class="sidebar-top-row">
            <div class="brand light">
                <div class="brand-mark">SB</div>
                <div>
                    <b>SIPAS-BANGDA</b>
                    <small>Administrasi Persuratan</small>
                </div>
            </div>
        </div>
        <div class="nav-label">Menu utama</div>
        <a class="nav-link <?= $seg1 === 'dashboard' ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>">▦ &nbsp;
            Dashboard Eksekutif</a>

        <?php if (!function_exists('has_any_role') || has_any_role(['SUPER_ADMIN', 'ADMIN_PERSURATAN'])): ?>
        <div class="nav-item-wrapper" style="margin:2px 0">
            <div class="nav-link <?= $isSmOpen ? 'active' : '' ?>"
                onclick="toggleSidebarSubmenu('smSubmenuIndex', 'smCaretIndex')"
                style="display:flex;align-items:center;justify-content:space-between;cursor:pointer">
                <span>✉️ &nbsp; Surat Eksternal</span>
                <span id="smCaretIndex"><?= $isSmOpen ? '▼' : '▶' ?></span>
            </div>
            <div id="smSubmenuIndex"
                style="display:<?= $isSmOpen ? 'flex' : 'none' ?>;margin:4px 0 6px 14px;padding-left:12px;border-left:2px solid rgba(255,255,255,0.18);flex-direction:column;gap:3px">
                <a class="nav-link <?= ($seg1 === 'surat_masuk' && $seg2 === 'registrasi') ? 'active' : '' ?>"
                    href="<?= site_url('surat_masuk/registrasi') ?>"
                    style="padding:8px 10px;font-size:12px;color:#b0c4d8">➕ &nbsp; Registrasi Surat Eksternal</a>
                <a class="nav-link <?= ($seg1 === 'surat_masuk' && $seg2 === '') ? 'active' : '' ?>"
                    href="<?= site_url('surat_masuk') ?>" style="padding:8px 10px;font-size:12px;color:#b0c4d8">📋
                    &nbsp; Daftar Surat Eksternal</a>
                <a class="nav-link <?= $seg1 === 'lembar_disposisi' ? 'active' : '' ?>"
                    href="<?= site_url('lembar_disposisi') ?>" style="padding:8px 10px;font-size:12px;color:#b0c4d8">📝
                    &nbsp; Lembar Disposisi</a>
            </div>
        </div>

        <div class="nav-item-wrapper" style="margin:2px 0">
            <div class="nav-link <?= $isSkOpen ? 'active' : '' ?>"
                onclick="toggleSidebarSubmenu('skSubmenuIndex', 'skCaretIndex')"
                style="display:flex;align-items:center;justify-content:space-between;cursor:pointer">
                <span>➤ &nbsp; Surat Internal</span>
                <span id="skCaretIndex"><?= $isSkOpen ? '▼' : '▶' ?></span>
            </div>
            <div id="skSubmenuIndex"
                style="display:<?= $isSkOpen ? 'flex' : 'none' ?>;margin:4px 0 6px 14px;padding-left:12px;border-left:2px solid rgba(255,255,255,0.18);flex-direction:column;gap:3px">
                <a class="nav-link <?= ($seg1 === 'surat_keluar' && $seg2 === 'registrasi') ? 'active' : '' ?>"
                    href="<?= site_url('surat_keluar/registrasi') ?>"
                    style="padding:8px 10px;font-size:12px;color:#b0c4d8">➕ &nbsp; Registrasi Surat Internal</a>
                <a class="nav-link <?= ($seg1 === 'surat_keluar' && $seg2 === '') ? 'active' : '' ?>"
                    href="<?= site_url('surat_keluar') ?>" style="padding:8px 10px;font-size:12px;color:#b0c4d8">📋
                    &nbsp; Daftar Surat Internal</a>
                <a class="nav-link <?= ($seg1 === 'surat_keluar' && $seg2 === 'riwayat') ? 'active' : '' ?>"
                    href="<?= site_url('surat_keluar/riwayat') ?>"
                    style="padding:8px 10px;font-size:12px;color:#b0c4d8">💬 &nbsp; Riwayat Keterangan Surat
                    Internal</a>
            </div>
        </div>

        <div class="nav-item-wrapper" style="margin:2px 0">
            <div class="nav-link <?= $isMonOpen ? 'active' : '' ?>"
                onclick="toggleSidebarSubmenu('monSubmenuIndex', 'monCaretIndex')"
                style="display:flex;align-items:center;justify-content:space-between;cursor:pointer">
                <span>◷ &nbsp; Monitoring Surat</span>
                <span id="monCaretIndex"><?= $isMonOpen ? '▼' : '▶' ?></span>
            </div>
            <div id="monSubmenuIndex"
                style="display:<?= $isMonOpen ? 'flex' : 'none' ?>;margin:4px 0 6px 14px;padding-left:12px;border-left:2px solid rgba(255,255,255,0.18);flex-direction:column;gap:3px">
                <a class="nav-link <?= ($seg1 === 'monitoring' && $seg2 === '') ? 'active' : '' ?>"
                    href="<?= site_url('monitoring') ?>" style="padding:8px 10px;font-size:12px;color:#b0c4d8">📋 &nbsp;
                    Daftar Monitoring Surat</a>
                <a class="nav-link <?= ($seg1 === 'monitoring' && $seg2 === 'riwayat') ? 'active' : '' ?>"
                    href="<?= site_url('monitoring/riwayat') ?>"
                    style="padding:8px 10px;font-size:12px;color:#b0c4d8">📈 &nbsp; Riwayat Perkembangan Surat</a>
            </div>
        </div>

        <a class="nav-link" href="<?= site_url('tracking') ?>" target="_blank" style="color:#38bdf8;font-size:12px">🔍
            &nbsp; Halaman Publik Pelacakan ↗</a>
        <?php endif; ?>

        <a class="nav-link <?= $seg1 === 'arsip' ? 'active' : '' ?>" href="<?= site_url('arsip') ?>">▤ &nbsp; Arsip
            Digital</a>
        <a class="nav-link <?= $seg1 === 'laporan' ? 'active' : '' ?>" href="<?= site_url('laporan') ?>">📊 &nbsp;
            Laporan & Rekap</a>

        <a class="nav-link <?= $seg1 === 'notifikasi' ? 'active' : '' ?>" href="<?= site_url('notifikasi') ?>"
            style="display:flex;align-items:center;justify-content:space-between">
            <span>🔔 &nbsp; Notifikasi & Pengingat</span>
            <?php if ($unreadNotif > 0): ?>
            <span
                style="background:#bb3b3b;color:#fff;font-size:10px;padding:2px 7px;border-radius:10px;font-weight:700">
                <?= $unreadNotif ?>
            </span>
            <?php endif; ?>
        </a>

        <?php if (!function_exists('has_role') || has_role('SUPER_ADMIN')): ?>
        <div class="nav-label">Pengawasan & Pengaturan</div>
        <a class="nav-link <?= $seg1 === 'users' ? 'active' : '' ?>" href="<?= site_url('users') ?>">♙ &nbsp; Pengaturan
            Pengguna</a>
        <a class="nav-link <?= $seg1 === 'master_units' ? 'active' : '' ?>" href="<?= site_url('master_units') ?>">⚙
            &nbsp; Master Data</a>
        <a class="nav-link <?= $seg1 === 'backup' ? 'active' : '' ?>" href="<?= site_url('backup') ?>">💾 &nbsp;
            Cadangan Database</a>
        <a class="nav-link <?= $seg1 === 'audit' ? 'active' : '' ?>" href="<?= site_url('audit') ?>">🛡️ &nbsp; Audit
            Trail Sistem</a>
        <?php endif; ?>

        <div class="side-bottom">
            <div class="side-user">
                <div class="avatar"><?= html_escape(strtoupper(substr($displayName, 0, 1))) ?></div>
                <div>
                    <b><?= html_escape($displayName) ?></b>
                    <small
                        style="color:#a8c4db;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:160px">
                        <?= html_escape($userRoleDisplay) ?>
                    </small>
                </div>
            </div>
            <a class="nav-link" href="<?= site_url('auth/logout') ?>">↪ &nbsp; Keluar</a>
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <div style="display:flex;align-items:center">
                <button type="button" class="topbar-toggle-btn" onclick="toggleAppSidebar()"
                    title="Tampilkan / Sembunyikan Sidebar" aria-label="Tampilkan / Sembunyikan Sidebar">☰</button>
                <span>SIPAS-BANGDA / <b><?= html_escape($breadcrumb) ?></b></span>
            </div>
            <div style="display:flex;align-items:center;gap:18px">
                <a href="<?= site_url('notifikasi') ?>"
                    style="position:relative;display:inline-flex;align-items:center;font-size:16px;text-decoration:none"
                    title="Notifikasi & Pengingat">
                    🔔
                    <?php if ($unreadNotif > 0): ?>
                    <span
                        style="position:absolute;top:-6px;right:-10px;background:#bb3b3b;color:#fff;font-size:10px;padding:1px 5px;border-radius:10px;font-weight:700;line-height:1.2">
                        <?= $unreadNotif ?>
                    </span>
                    <?php endif; ?>
                </a>
                <div class="profile">
                    <span class="avatar"><?= html_escape(strtoupper(substr($displayName, 0, 1))) ?></span>
                    <div>
                        <b><?= html_escape($displayName) ?></b>
                        <small><?= html_escape($userRoleDisplay) ?></small>
                    </div>
                </div>
            </div>
        </header>

        <div class="content">