<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$notice         = $notice ?? '';
$error          = $error ?? '';
$backupFiles    = $backupFiles ?? [];
$totalSizeHuman = $totalSizeHuman ?? '0 B';
$lastBackupDate = $lastBackupDate ?? 'Belum pernah ada cadangan';
?>

<style>
.bckup-page {
    --bckup-surface: #ffffff;
    --bckup-border: #e2e8f0;
    --bckup-text: #0f172a;
    --bckup-muted: #64748b;
    --bckup-navy: #0f2744;
    --bckup-blue: #1d4ed8;
    color: var(--bckup-text);
}

.bckup-page h1 {
    margin: 0 0 4px;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--bckup-navy);
}

.bckup-page .muted {
    color: var(--bckup-muted);
    font-size: 13px;
    line-height: 1.5;
}

.bckup-page .notice {
    padding: 12px 16px;
    border-radius: 10px;
    margin: 12px 0;
    font-size: 13px;
    font-weight: 600;
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #86efac;
}

.bckup-page .notice.err {
    background: #fef2f2;
    color: #991b1b;
    border-color: #fecaca;
}

.bckup-page .kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 14px;
}

.bckup-page .kpi {
    background: var(--bckup-surface);
    border: 1px solid var(--bckup-border);
    border-radius: 14px;
    padding: 16px 18px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.bckup-page .kpi span {
    font-size: 12px;
    font-weight: 600;
    color: var(--bckup-muted);
}

.bckup-page .kpi strong {
    font-size: 24px;
    font-weight: 800;
    color: var(--bckup-navy);
    line-height: 1.2;
}

.bckup-page .kpi small {
    font-size: 11px;
    color: var(--bckup-muted);
}

.bckup-page .panel.pad {
    background: var(--bckup-surface);
    border: 1px solid var(--bckup-border);
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
}

.bckup-page .panel.pad h2,
.bckup-page .panel.pad h3 {
    color: var(--bckup-navy);
    font-weight: 700;
    letter-spacing: -0.01em;
}

.bckup-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border: none;
    border-radius: 9px;
    padding: 9px 14px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.12s ease, filter 0.15s ease, box-shadow 0.15s ease;
}

.bckup-page .btn:active {
    transform: scale(0.98);
}

.bckup-page .btn.primary {
    background: linear-gradient(135deg, var(--bckup-navy) 0%, var(--bckup-blue) 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18);
}

.bckup-page .btn.primary:hover {
    filter: brightness(1.06);
}

.bckup-page .btn.small {
    padding: 6px 10px;
    font-size: 12px;
    border-radius: 8px;
}

.bckup-page .table-wrap {
    overflow-x: auto;
    border: 1px solid var(--bckup-border);
    border-radius: 11px;
}

.bckup-page table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.bckup-page thead th {
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 12px;
    border-bottom: 1px solid var(--bckup-border);
    text-align: left;
}

.bckup-page tbody td {
    padding: 12px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.bckup-page tbody tr:last-child td {
    border-bottom: none;
}

.bckup-page tbody tr {
    transition: background-color 0.14s ease;
}

.bckup-page tbody tr:hover {
    background-color: #f8fafc;
}

.bckup-page .empty {
    text-align: center;
    padding: 32px 16px !important;
    color: var(--bckup-muted);
    font-style: italic;
}

.bckup-page input[type="file"] {
    width: 100%;
    box-sizing: border-box;
    padding: 8px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    background: #ffffff;
    color: var(--bckup-text);
    font-size: 13px;
}
</style>

<div class="bckup-page">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
        <div>
            <h1 style="margin:0 0 4px">Pencadangan & Pemulihan Database</h1>
            <p class="muted" style="margin:0">
                Pengelolaan cadangan database terpusat untuk menjamin kelangsungan data (Disaster Recovery) Ditjen Bina Pembangunan Daerah.
            </p>
        </div>
        <form method="post" action="<?= site_url('backup') ?>" style="margin:0">
            <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
            <input type="hidden" name="action" value="create_backup">
            <button type="submit" class="btn primary" style="padding:9px 16px;font-size:13px">
                💾 Buat Cadangan Sekarang
            </button>
        </form>
    </div>

    <?php if ($notice !== ''): ?><div class="notice"><?= html_escape($notice) ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="notice err"><?= html_escape($error) ?></div><?php endif; ?>

    <!-- RINGKASAN STATUS CADANGAN -->
    <section class="kpi-grid" style="margin-bottom:20px">
        <article class="kpi">
            <span>Jumlah Berkas Cadangan</span>
            <strong><?= count($backupFiles) ?></strong>
            <small>Tersimpan aman di server</small>
        </article>
        <article class="kpi">
            <span>Total Ruang Penyimpanan</span>
            <strong><?= html_escape($totalSizeHuman) ?></strong>
            <small>Folder storage/backups/</small>
        </article>
        <article class="kpi" style="border-left:4px solid #16845b">
            <span>Waktu Cadangan Terakhir</span>
            <strong style="font-size:18px;margin-top:10px;color:#102a43"><?= html_escape($lastBackupDate) ?></strong>
            <small>Status integritas termonitor</small>
        </article>
        <article class="kpi" style="border-left:4px solid #1769aa">
            <span>Kebijakan Retensi Otomatis</span>
            <strong style="font-size:18px;margin-top:10px;color:#1769aa">30 Hari</strong>
            <small>Rotasi pembersihan berkas lama</small>
        </article>
    </section>

    <!-- DAFTAR BERKAS CADANGAN DI SERVER -->
    <section class="panel pad" style="margin-bottom:24px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px">
            <div>
                <h2 style="margin:0 0 3px;font-size:16px">Daftar Berkas Cadangan Database (.sql)</h2>
                <small class="muted">Seluruh berkas disimpan di folder penyimpanan aplikasi.</small>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Berkas Cadangan</th>
                        <th>Waktu Dibuat</th>
                        <th>Ukuran</th>
                        <th>Checksum SHA-256</th>
                        <th>Aksi Pengelolaan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($backupFiles)): ?>
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada berkas cadangan database. Klik tombol <b>"Buat Cadangan Sekarang"</b> di atas.
                            </td>
                        </tr>
                    <?php else: foreach ($backupFiles as $bf): ?>
                        <tr>
                            <td>
                                <b><?= html_escape($bf['filename']) ?></b>
                            </td>
                            <td><?= html_escape($bf['date']) ?> WIB</td>
                            <td><b><?= html_escape($bf['size_human']) ?></b></td>
                            <td>
                                <code style="font-size:11px;color:#596d82" title="<?= html_escape($bf['sha256']) ?>">
                                    <?= html_escape(substr($bf['sha256'], 0, 16)) ?>...
                                </code>
                            </td>
                            <td>
                                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                                    <a href="<?= site_url('backup?action=download&file=' . urlencode($bf['filename'])) ?>" class="btn small" style="background:#eaf3fb;color:#1768a8;border:1px solid #c7dff3;font-size:12px;padding:5px 8px;text-decoration:none">
                                        📥 Unduh
                                    </a>

                                    <form method="post" action="<?= site_url('backup') ?>" style="display:inline;margin:0" onsubmit="return confirm('PERINGATAN KRITIS:\nApakah Anda yakin ingin MEMULIHKAN database dari berkas \'<?= html_escape(addslashes($bf['filename'])) ?>\'?\n\nSeluruh data database saat ini akan ditimpa dengan data cadangan ini!');">
                                        <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
                                        <input type="hidden" name="action" value="restore_server">
                                        <input type="hidden" name="filename" value="<?= html_escape($bf['filename']) ?>">
                                        <button type="submit" class="btn small" style="background:#fff4df;color:#a96908;border:1px solid #fae1ba;font-size:12px;padding:5px 8px">
                                            🔄 Pulihkan
                                        </button>
                                    </form>

                                    <form method="post" action="<?= site_url('backup') ?>" style="display:inline;margin:0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berkas cadangan \'<?= html_escape(addslashes($bf['filename'])) ?>\'?');">
                                        <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
                                        <input type="hidden" name="action" value="delete_backup">
                                        <input type="hidden" name="filename" value="<?= html_escape($bf['filename']) ?>">
                                        <button type="submit" class="btn small" style="background:#ffeded;color:#bb3b3b;border:1px solid #f8d7d7;font-size:12px;padding:5px 8px">
                                            🗑 Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- PANEL UNGGAH & PULIHKAN DARI BERKAS LUAR -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px;margin-bottom:24px">
        <section class="panel pad" style="margin:0">
            <h3 style="margin:0 0 6px;font-size:15px;color:#102a43">Unggah & Pulihkan Berkas Cadangan (.sql)</h3>
            <p class="muted" style="font-size:12px;margin:0 0 14px">
                Gunakan fitur ini jika Anda memindahkan database dari server lain atau memulihkan dari arsip penyimpanan fisik terpisah.
            </p>

            <form method="post" action="<?= site_url('backup') ?>" enctype="multipart/form-data" onsubmit="return confirm('PERINGATAN:\nMemulihkan database dari berkas luar akan menimpa seluruh tabel yang ada saat ini. Lanjutkan proses pemulihan?');">
                <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
                <input type="hidden" name="action" value="upload_restore">

                <label style="display:grid;gap:6px;font-size:13px;font-weight:600">
                    Pilih Berkas SQL Cadangan *
                    <input type="file" name="sql_file" accept=".sql" required style="padding:8px">
                </label>

                <p style="margin-top:14px">
                    <button type="submit" class="btn" style="background:#d97706;color:#fff;padding:9px 16px;font-size:13px">
                        🚀 Unggah & Pulihkan Sekarang
                    </button>
                </p>
            </form>
        </section>

        <!-- PANDUAN OTOMATISASI PENJADWALAN (TASK SCHEDULER / CRON) -->
        <section class="panel pad" style="margin:0;background:#f9fbfd">
            <h3 style="margin:0 0 6px;font-size:15px;color:#102a43">Penjadwalan Cadangan Otomatis Berkala</h3>
            <p class="muted" style="font-size:12px;margin:0 0 10px;line-height:1.6">
                Pencadangan database dapat dijalankan otomatis setiap hari melalui Windows Task Scheduler atau crontab Linux:
            </p>

            <div style="font-size:12px;font-weight:700;color:#102a43;margin-bottom:4px">Perintah CLI (Windows Task Scheduler / Cmd):</div>
            <code style="display:block;background:#eef3f8;padding:8px 12px;border-radius:6px;font-size:11px;color:#173f5f;word-break:break-all;margin-bottom:12px">
                php C:\laragon\www\SipasBangdafin\index.php backup
            </code>

            <div style="font-size:12px;font-weight:700;color:#102a43;margin-bottom:4px">Linux Crontab (Setiap Hari Pukul 23:00 WIB):</div>
            <code style="display:block;background:#eef3f8;padding:8px 12px;border-radius:6px;font-size:11px;color:#173f5f;word-break:break-all">
                0 23 * * * php /var/www/html/sipasbangda/index.php backup > /dev/null 2>&1
            </code>
        </section>
    </div>
</div>