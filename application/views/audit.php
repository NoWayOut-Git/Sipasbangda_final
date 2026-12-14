<?php defined('BASEPATH') OR exit('No direct script access allowed');
$startDate    = $startDate ?? date('Y-m-01');
$endDate      = $endDate ?? date('Y-m-d');
$filterUserId = (int) ($filterUserId ?? 0);
$filterAction = $filterAction ?? '';
$filterEntity = $filterEntity ?? '';
$searchQ      = $searchQ ?? '';
$allUsers     = $allUsers ?? [];
$rows         = $rows ?? [];
$kpiAudit     = $kpiAudit ?? [
    'total' => 0,
    'data_changes' => 0,
    'auth_events' => 0,
    'security_alerts' => 0
];
$currentUser = $currentUser ?? [];

$e = static function ($value) {
    return html_escape((string) ($value ?? ''));
};

$formatDate = static function ($value, $format = 'd-m-Y') {
    if (empty($value)) {
        return '-';
    }
    $timestamp = strtotime($value);
    return $timestamp ? date($format, $timestamp) : '-';
};

$actionTone = static function ($action) {
    switch (strtoupper((string) $action)) {
        case 'CREATE':
        case 'CREATE_USER':
        case 'LOGIN_SUCCESS':
            return 'green';

        case 'UPDATE':
        case 'UPDATE_USER':
        case 'VERIFIKASI':
        case 'SETUJUI':
        case 'PERIKSA':
            return 'blue';

        case 'LOGIN_FAILED':
        case 'RESET_PASSWORD':
        case 'TOGGLE_STATUS':
        case 'REVISI':
        case 'TOLAK':
            return 'amber';

        case 'DELETE':
        case 'DIBATALKAN':
            return 'red';

        default:
            return 'blue';
    }
};

$exportParams = $_GET;
$exportParams['export'] = 'csv';
$exportUrl = site_url('audit/export') . '?' . http_build_query($exportParams);
?>

<style>
.aud-page {
    --aud-surface: #ffffff;
    --aud-border: #e2e8f0;
    --aud-text: #0f172a;
    --aud-muted: #64748b;
    --aud-navy: #0f2744;
    --aud-blue: #1d4ed8;
    color: var(--aud-text);
}

.aud-page h1 {
    margin: 0 0 4px;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--aud-navy);
}

.aud-page h2 {
    color: var(--aud-navy);
    font-weight: 700;
    letter-spacing: -0.01em;
}

.aud-page .muted {
    color: var(--aud-muted);
    font-size: 13px;
    line-height: 1.5;
}

.aud-page .panel.pad {
    background: var(--aud-surface);
    border: 1px solid var(--aud-border);
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
}

.aud-page .kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 14px;
}

.aud-page .kpi {
    background: var(--aud-surface);
    border: 1px solid var(--aud-border);
    border-left: 4px solid var(--aud-blue);
    border-radius: 14px;
    padding: 16px 18px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.aud-page .kpi span {
    font-size: 12px;
    font-weight: 600;
    color: var(--aud-muted);
}

.aud-page .kpi strong {
    font-size: 26px;
    font-weight: 800;
    color: var(--aud-navy);
    line-height: 1.2;
}

.aud-page .kpi small {
    font-size: 11px;
    color: var(--aud-muted);
}

.aud-page .toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.aud-page label {
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #334155;
}

.aud-page input[type="date"],
.aud-page input[type="text"],
.aud-page input:not([type]),
.aud-page select {
    width: 100%;
    box-sizing: border-box;
    padding: 8px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    background: #ffffff;
    color: var(--aud-text);
    font-family: inherit;
    font-size: 13px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.aud-page input:focus,
.aud-page select:focus {
    outline: none;
    border-color: var(--aud-blue);
    box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
}

.aud-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border: none;
    border-radius: 9px;
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.12s ease, filter 0.15s ease, box-shadow 0.15s ease;
}

.aud-page .btn:active {
    transform: scale(0.98);
}

.aud-page .btn.primary {
    background: linear-gradient(135deg, var(--aud-navy) 0%, var(--aud-blue) 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18);
}

.aud-page .btn.primary:hover {
    filter: brightness(1.06);
}

.aud-page .btn.small {
    padding: 5px 10px;
    font-size: 12px;
    border-radius: 8px;
}

.aud-page .table-wrap {
    overflow-x: auto;
    border: 1px solid var(--aud-border);
    border-radius: 11px;
}

.aud-page table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.aud-page thead th {
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 12px;
    border-bottom: 1px solid var(--aud-border);
    text-align: left;
}

.aud-page tbody td {
    padding: 12px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.aud-page tbody tr:last-child td {
    border-bottom: none;
}

.aud-page tbody tr {
    transition: background-color 0.14s ease;
}

.aud-page tbody tr:hover {
    background-color: #f8fafc;
}

.aud-page tbody td small {
    display: block;
    margin-top: 2px;
}

.aud-page .empty {
    text-align: center;
    padding: 32px 16px !important;
    color: var(--aud-muted);
    font-style: italic;
}

.aud-page .status {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
}

.aud-page .status.blue {
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #bfdbfe;
}

.aud-page .status.green {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.aud-page .status.amber {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
}

.aud-page .status.red {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

@media print {
    body { background:#fff !important; color:#000 !important; font-size:10pt !important; margin:0; padding:0; }
    .simple-top, .toolbar, .no-print, header, nav, .foot-nav { display:none !important; }
    .simple-content { max-width:100% !important; margin:0 !important; padding:0 !important; }
    .panel { border:none !important; box-shadow:none !important; margin:0 !important; padding:0 !important; }
    .table-wrap { overflow:visible !important; }
    table { width:100% !important; border-collapse:collapse !important; border:1px solid #000 !important; font-size:8.5pt !important; }
    th, td { border:1px solid #333 !important; padding:5px 6px !important; color:#000 !important; }
    th { background:#f0f0f0 !important; }
    .print-header { display:block !important; }
    .print-signature { display:flex !important; justify-content:space-between; margin-top:40px; page-break-inside:avoid; }
    .status { border:1px solid #333 !important; background:transparent !important; color:#000 !important; }
    .print-only { display:block !important; }
}
.print-header { display:none; margin-bottom:20px; text-align:center; border-bottom:3px double #000; padding-bottom:12px; }
.print-header h2 { margin:0; font-size:13pt; letter-spacing:.5px; }
.print-header h3 { margin:2px 0; font-size:11pt; }
.print-header p { margin:4px 0 0; font-size:8.5pt; color:#333; }
.print-signature { display:none; }
.print-only { display:none; }
.audit-notice { background:#f0f7ff; border:1px solid #cce3f8; border-radius:12px; padding:12px 18px; margin-bottom:18px; display:flex; align-items:center; gap:14px; }
.audit-notice-text { font-size:12px; line-height:1.6; color:#1c3d5a; }
.audit-kpi-alert { border-left:4px solid #16845b; }
.audit-kpi-alert.warning { border-left-color:#a96908; }
.audit-kpi-alert strong { color:#16845b; }
.audit-kpi-alert.warning strong { color:#a96908; }
.audit-modal { display:none; position:fixed; inset:0; width:100%; height:100%; background:rgba(16,42,67,.55); z-index:9999; align-items:center; justify-content:center; padding:16px; }
.audit-modal-dialog { background:#fff; border-radius:14px; width:min(95%,800px); max-height:90vh; display:flex; flex-direction:column; box-shadow:0 20px 50px rgba(15,23,42,.25); overflow:hidden; }
.audit-modal-header, .audit-modal-footer { padding:14px 20px; border-color:#e5ebf1; display:flex; justify-content:space-between; align-items:center; background:#f9fbfd; }
.audit-modal-header { border-bottom:1px solid #e5ebf1; }
.audit-modal-footer { border-top:1px solid #e5ebf1; justify-content:flex-end; }
.audit-modal-body { padding:20px; overflow-y:auto; display:flex; flex-direction:column; gap:16px; }
.audit-modal-info { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:12px; background:#f4f7fb; padding:12px 14px; border-radius:8px; font-size:12px; }
.audit-diff-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
.audit-diff-grid pre { border-radius:8px; padding:12px; font-size:11px; overflow-x:auto; max-height:260px; margin:0; line-height:1.5; }
.audit-old { color:#bb3b3b; margin-bottom:6px; font-size:12px; font-weight:700; }
.audit-new { color:#16845b; margin-bottom:6px; font-size:12px; font-weight:700; }
.audit-old-json { background:#fff7f7; border:1px solid #fbd6d6; color:#842029; }
.audit-new-json { background:#f0faf5; border:1px solid #c3edd7; color:#0f5132; }
@media(max-width:650px) { .audit-diff-grid { grid-template-columns:1fr; } }
</style>

<div class="aud-page">
    <div class="print-header">
        <h2>KEMENTERIAN DALAM NEGERI REPUBLIK INDONESIA</h2>
        <h3>DIREKTORAT JENDERAL BINA PEMBANGUNAN DAERAH</h3>
        <h4 style="margin:2px 0;font-weight:700">UNIT LAYANAN ADMINISTRASI (ULA)</h4>
        <p>Jl. TMP Kalibata No. 20, Jakarta Selatan 12750 · bangda.kemendagri.go.id</p>
        <div style="margin-top:14px;border-top:1px solid #000;padding-top:8px">
            <b style="font-size:12pt;text-transform:uppercase">BERITA ACARA & REKAM JEJAK AUDIT SISTEM (AUDIT TRAIL)</b>
            <div style="font-size:9.5pt;margin-top:3px">
                Periode Penelusuran: <?= $e($formatDate($startDate, 'd F Y')); ?> s/d <?= $e($formatDate($endDate, 'd F Y')); ?>
            </div>
        </div>
    </div>

    <div class="no-print" style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
        <div>
            <h1 style="margin:0 0 4px">Audit Trail & Rekam Jejak Sistem</h1>
            <p class="muted" style="margin:0">
                Log forensik aktivitas pengguna, rekam jejak integritas persuratan, dan riwayat perubahan data (Append-Only).
            </p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button type="button" class="btn" onclick="window.print()" style="background:#1769aa;color:#fff;padding:8px 14px;font-size:13px">
                🖨️ Cetak Berita Acara Audit
            </button>
            <a href="<?= $e($exportUrl); ?>" class="btn" style="background:#16845b;color:#fff;padding:8px 14px;font-size:13px;text-decoration:none">
                📥 Ekspor Log CSV
            </a>
        </div>
    </div>

    <div class="audit-notice no-print">
        <div style="font-size:24px">🔒</div>
        <div class="audit-notice-text">
            <b>Prinsip Keamanan & Integritas Data (Non-Repudiation):</b>
            Seluruh log audit direkam secara otomatis oleh sistem dan bersifat <i>append-only immutable</i>
            (tidak dapat diedit, direvisi, atau dihapus oleh siapapun melalui antarmuka aplikasi)
            demi memenuhi standar pengawasan BPK / Itjen Kemendagri.
        </div>
    </div>

    <section class="kpi-grid no-print" style="margin-bottom:18px">
        <article class="kpi">
            <span>Total Aktivitas Periode Ini</span>
            <strong><?= number_format((int) ($kpiAudit['total'] ?? 0)); ?></strong>
            <small>Total transaksi audit terekam</small>
        </article>
        <article class="kpi">
            <span>Perubahan Data (CRUD)</span>
            <strong><?= number_format((int) ($kpiAudit['data_changes'] ?? 0)); ?></strong>
            <small>Pencatatan & pembaruan data</small>
        </article>
        <article class="kpi">
            <span>Autentikasi Pengguna</span>
            <strong><?= number_format((int) ($kpiAudit['auth_events'] ?? 0)); ?></strong>
            <small>Sesi login & logout pegawai</small>
        </article>
        <article class="kpi audit-kpi-alert <?= ((int) ($kpiAudit['security_alerts'] ?? 0) > 0) ? 'warning' : ''; ?>">
            <span>Aktivitas Perlu Perhatian</span>
            <strong><?= number_format((int) ($kpiAudit['security_alerts'] ?? 0)); ?></strong>
            <small>Login gagal, reset password, status akun</small>
        </article>
    </section>

    <!-- filtering -->
    <section class="panel pad no-print" style="margin-bottom:18px;background:#f9fbfd">
        <form method="get" action="<?= site_url('audit'); ?>" class="toolbar" style="margin:0;align-items:flex-end">
            <label style="min-width:150px">Dari Tanggal:
                <input type="date" name="start_date" value="<?= $e($startDate); ?>" required>
            </label>

            <label style="min-width:150px">Sampai Tanggal:
                <input type="date" name="end_date" value="<?= $e($endDate); ?>" required>
            </label>

            <label style="min-width:180px">Pengguna:
                <select name="user_id">
                    <option value="0">-- Seluruh Pengguna --</option>
                    <?php foreach ($allUsers as $u): ?>
                        <option value="<?= (int) $u['id']; ?>" <?= $filterUserId === (int) $u['id'] ? 'selected' : ''; ?>>
                            <?= $e($u['name'] ?? ''); ?> (<?= $e($u['username'] ?? ''); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label style="min-width:160px">Aksi:
                <select name="action_type">
                    <option value="">-- Semua Aksi --</option>
                    <optgroup label="Autentikasi">
                        <option value="LOGIN_SUCCESS" <?= $filterAction === 'LOGIN_SUCCESS' ? 'selected' : ''; ?>>Login Berhasil</option>
                        <option value="LOGIN_FAILED" <?= $filterAction === 'LOGIN_FAILED' ? 'selected' : ''; ?>>Login Gagal</option>
                        <option value="LOGOUT" <?= $filterAction === 'LOGOUT' ? 'selected' : ''; ?>>Logout</option>
                    </optgroup>
                    <optgroup label="Persuratan & Disposisi">
                        <option value="CREATE" <?= $filterAction === 'CREATE' ? 'selected' : ''; ?>>Pencatatan Baru (CREATE)</option>
                        <option value="UPDATE" <?= $filterAction === 'UPDATE' ? 'selected' : ''; ?>>Pembaruan Data (UPDATE)</option>
                        <option value="VERIFIKASI" <?= $filterAction === 'VERIFIKASI' ? 'selected' : ''; ?>>Verifikasi Administrasi</option>
                        <option value="SETUJUI" <?= $filterAction === 'SETUJUI' ? 'selected' : ''; ?>>Persetujuan Pejabat</option>
                    </optgroup>
                    <optgroup label="Keamanan & Pengguna">
                        <option value="CREATE_USER" <?= $filterAction === 'CREATE_USER' ? 'selected' : ''; ?>>Tambah Pengguna</option>
                        <option value="UPDATE_USER" <?= $filterAction === 'UPDATE_USER' ? 'selected' : ''; ?>>Ubah Pengguna & Hak Akses</option>
                        <option value="RESET_PASSWORD" <?= $filterAction === 'RESET_PASSWORD' ? 'selected' : ''; ?>>Reset Password</option>
                        <option value="TOGGLE_STATUS" <?= $filterAction === 'TOGGLE_STATUS' ? 'selected' : ''; ?>>Ubah Status Aktif/Nonaktif</option>
                    </optgroup>
                    <optgroup label="Arsip & Sistem">
                        <option value="DOWNLOAD_FILE" <?= $filterAction === 'DOWNLOAD_FILE' ? 'selected' : ''; ?>>Unduh Arsip Dokumen</option>
                        <option value="EXPORT_REPORT" <?= $filterAction === 'EXPORT_REPORT' ? 'selected' : ''; ?>>Ekspor Laporan</option>
                        <option value="SYNC_REMINDERS" <?= $filterAction === 'SYNC_REMINDERS' ? 'selected' : ''; ?>>Sinkronisasi Pengingat</option>
                    </optgroup>
                </select>
            </label>

            <label style="min-width:150px">Modul / Objek:
                <select name="entity_type">
                    <option value="">-- Semua Modul --</option>
                    <option value="surat_masuk" <?= $filterEntity === 'surat_masuk' ? 'selected' : ''; ?>>Surat Eksternal</option>
                    <option value="surat_keluar" <?= $filterEntity === 'surat_keluar' ? 'selected' : ''; ?>>Surat Internal</option>
                    <option value="disposisi" <?= $filterEntity === 'disposisi' ? 'selected' : ''; ?>>Disposisi</option>
                    <option value="disposisi_tujuan" <?= $filterEntity === 'disposisi_tujuan' ? 'selected' : ''; ?>>Monitoring Unit</option>
                    <option value="users" <?= $filterEntity === 'users' ? 'selected' : ''; ?>>Pengguna</option>
                    <option value="auth" <?= $filterEntity === 'auth' ? 'selected' : ''; ?>>Autentikasi</option>
                    <option value="file" <?= $filterEntity === 'file' ? 'selected' : ''; ?>>File & Arsip</option>
                </select>
            </label>

            <label style="flex:1;min-width:180px">Kata Kunci:
                <input name="q" value="<?= $e($searchQ); ?>" placeholder="Cari IP, ID, keterangan...">
            </label>

            <div style="display:flex;gap:6px">
                <button type="submit" class="btn primary" style="padding:10px 16px">Saring</button>
                <a href="<?= site_url('audit'); ?>" class="btn" style="background:#fff;border:1px solid #d6e0ea;color:#66788a;padding:10px 14px">Reset</a>
            </div>
        </form>
    </section>

    <!-- tabel audit log -->
    <section class="panel pad">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap;gap:8px">
            <h2 style="margin:0;font-size:16px">Daftar Rekam Jejak Sistem (Audit Logs)</h2>
            <small class="muted">Menampilkan <?= count($rows); ?> rekam jejak terbaru</small>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:145px">Waktu (WIB)</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                        <th>Modul / Objek</th>
                        <th>ID Objek</th>
                        <th>Rincian Data / Perubahan</th>
                        <th>Alamat IP & Perangkat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="7" class="empty">Tidak ada aktivitas tercatat yang sesuai dengan kriteria saringan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $r): ?>
                            <?php
                            $hasOld = !empty($r['old_values']) && $r['old_values'] !== 'null';
                            $hasNew = !empty($r['new_values']) && $r['new_values'] !== 'null';
                            $hasPayload = $hasOld || $hasNew;

                            $oldData = !empty($r['old_values']) ? json_decode($r['old_values'], true) : null;
                            $newData = !empty($r['new_values']) ? json_decode($r['new_values'], true) : null;

                            $detailData = [
                                'id' => $r['id'] ?? '',
                                'waktu' => $formatDate($r['created_at'] ?? '', 'd-m-Y H:i:s'),
                                'user' => ($r['name'] ?? 'Sistem') . (!empty($r['username']) ? ' (@' . $r['username'] . ')' : ''),
                                'action' => $r['action'] ?? '',
                                'entity' => $r['entity_type'] ?? '',
                                'entity_id' => $r['entity_id'] ?? '-',
                                'ip' => $r['ip_address'] ?? '-',
                                'ua' => $r['user_agent'] ?? '-',
                                'old' => $oldData,
                                'new' => $newData
                            ];
                            $detailJson = json_encode($detailData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                            ?>
                            <tr>
                                <td>
                                    <b><?= $e($formatDate($r['created_at'] ?? '', 'd-m-Y')); ?></b>
                                    <small style="color:#71849a"><?= $e($formatDate($r['created_at'] ?? '', 'H:i:s')); ?></small>
                                </td>
                                <td>
                                    <b><?= $e($r['name'] ?? 'Sistem / Anonim'); ?></b>
                                    <?php if (!empty($r['username'])): ?>
                                        <small style="color:#71849a">@<?= $e($r['username']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status <?= $e($actionTone($r['action'] ?? '')); ?>"><?= $e($r['action'] ?? ''); ?></span>
                                </td>
                                <td><code><?= $e($r['entity_type'] ?? '-'); ?></code></td>
                                <td><?= $e($r['entity_id'] ?? '-'); ?></td>
                                <td>
                                    <?php if ($hasPayload): ?>
                                        <button
                                            type="button"
                                            class="btn small no-print"
                                            onclick='openDiffModal(<?= $detailJson; ?>)'
                                            style="background:#eaf3fb;color:#1768a8;border:1px solid #c7dff3;font-size:11px;padding:4px 8px">
                                            🔍 Detail Perubahan
                                        </button>
                                        <div class="print-only" style="font-size:8pt">
                                            <?php if ($hasOld): ?><div><b>Old:</b> <?= $e($r['old_values']); ?></div><?php endif; ?>
                                            <?php if ($hasNew): ?><div><b>New:</b> <?= $e($r['new_values']); ?></div><?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="muted" style="font-size:11px">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <code style="font-size:11px;color:#173f5f"><?= $e($r['ip_address'] ?? '-'); ?></code>
                                    <?php if (!empty($r['user_agent'])): ?>
                                        <small style="display:block;color:#8695a3;max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="<?= $e($r['user_agent']); ?>">
                                            <?= $e($r['user_agent']); ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- modal detail perubahan -->
    <div id="diffModal" class="audit-modal">
        <div class="audit-modal-dialog">
            <div class="audit-modal-header">
                <div>
                    <b style="font-size:15px;color:#102a43">Inspeksi Rincian Audit Trail</b>
                    <div style="font-size:12px;color:#71849a" id="modalMetaInfo">-</div>
                </div>
                <button type="button" onclick="closeDiffModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#71849a">✕</button>
            </div>

            <div class="audit-modal-body">
                <div class="audit-modal-info">
                    <div><span class="muted">Pengguna:</span> <b id="modalUser">-</b></div>
                    <div><span class="muted">Aksi:</span> <b id="modalAction">-</b></div>
                    <div><span class="muted">Objek & ID:</span> <b id="modalEntity">-</b></div>
                    <div><span class="muted">Alamat IP:</span> <b id="modalIp">-</b></div>
                    <div style="grid-column:1/-1"><span class="muted">User Agent:</span> <span id="modalUa" style="word-break:break-all;color:#49677f">-</span></div>
                </div>

                <div class="audit-diff-grid" id="modalDiffGrid">
                    <div>
                        <div class="audit-old">◀ Nilai Sebelum (Old Values)</div>
                        <pre id="modalOldJson" class="audit-old-json"></pre>
                    </div>
                    <div>
                        <div class="audit-new">▶ Nilai Sesudah (New Values)</div>
                        <pre id="modalNewJson" class="audit-new-json"></pre>
                    </div>
                </div>
            </div>

            <div class="audit-modal-footer">
                <button type="button" class="btn" onclick="closeDiffModal()" style="background:#102a43;color:#fff;padding:8px 16px;font-size:13px">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
    function openDiffModal(data) {
        document.getElementById('modalMetaInfo').innerText =
            'ID Log #' + data.id + ' · Waktu: ' + data.waktu;

        document.getElementById('modalUser').innerText = data.user || '-';
        document.getElementById('modalAction').innerText = data.action || '-';
        document.getElementById('modalEntity').innerText =
            (data.entity || '-') + ' (ID: ' + (data.entity_id || '-') + ')';
        document.getElementById('modalIp').innerText = data.ip || '-';
        document.getElementById('modalUa').innerText = data.ua || '-';

        document.getElementById('modalOldJson').innerText = data.old
            ? JSON.stringify(data.old, null, 2)
            : '(Tidak ada data sebelumnya / Entitas Baru)';

        document.getElementById('modalNewJson').innerText = data.new
            ? JSON.stringify(data.new, null, 2)
            : '(Tidak ada data nilai baru / Entitas Dihapus)';

        document.getElementById('diffModal').style.display = 'flex';
    }

    function closeDiffModal() {
        document.getElementById('diffModal').style.display = 'none';
    }

    window.addEventListener('click', function (event) {
        const modal = document.getElementById('diffModal');
        if (event.target === modal) {
            closeDiffModal();
        }
    });
    </script>

    <!-- tanda tangan khusus cetak -->
    <div class="print-signature">
        <div style="text-align:center;width:250px">
            <p style="margin:0">Petugas Pemeriksa Sistem,</p>
            <div style="height:60px"></div>
            <p style="margin:0;font-weight:700;text-decoration:underline">
                <?= $e($currentUser['name'] ?? 'Petugas ULA'); ?>
            </p>
            <p style="margin:2px 0 0;font-size:9pt;color:#555">Pengelola Sistem Informasi</p>
        </div>

        <div style="text-align:center;width:250px">
            <p style="margin:0">Jakarta, <?= $e(date('d F Y')); ?></p>
            <p style="margin:2px 0 0">Mengetahui,<br><b>Koordinator Unit Layanan Administrasi</b></p>
            <div style="height:50px"></div>
            <p style="margin:0;font-weight:700;text-decoration:underline">....................................................</p>
            <p style="margin:2px 0 0;font-size:9pt;color:#555">NIP. .................................................</p>
        </div>
    </div>
</div>