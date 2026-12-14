<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
// Variabel pendukung dengan nilai default/fallback agar view aman jika belum dipassing Controller
$currentTab          = $currentTab ?? 'sm';
$q                   = $q ?? '';
$filterStatus        = $filterStatus ?? '';
$filterUnit          = (int) ($filterUnit ?? 0);
$unitsList           = $unitsList ?? [];
$activeStatusOptions = $activeStatusOptions ?? [];
$smTargets           = $smTargets ?? [];
$skList              = $skList ?? [];
$buildTabUrl         = $buildTabUrl ?? static function ($t) {
    return site_url('monitoring?tab=' . $t);
};

$renderStatusText = static function (?string $st): string {
    if (function_exists('status_text')) {
        return (string) status_text($st);
    }
    return ucwords(strtolower(str_replace('_', ' ', (string) $st)));
};
?>

<style>
    .mon-page {
        --mon-surface: #ffffff;
        --mon-border: #e2e8f0;
        --mon-text: #0f172a;
        --mon-muted: #64748b;
        --mon-navy: #0f2744;
        --mon-blue: #1d4ed8;
        color: var(--mon-text);
    }

    .mon-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 16px;
    }

    .mon-title {
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--mon-navy);
    }

    .mon-subtitle {
        margin: 0;
        color: var(--mon-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .mon-banner {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border: 1px solid #86efac;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        box-shadow: 0 4px 16px rgba(22, 101, 52, 0.05);
    }

    .mon-page .panel.pad {
        background: var(--mon-surface);
        border: 1px solid var(--mon-border);
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    }

    .mon-page .panel.pad h2 {
        color: var(--mon-navy);
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .mon-page input[type="text"],
    .mon-page select {
        box-sizing: border-box;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #ffffff;
        color: var(--mon-text);
        font-family: inherit;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .mon-page input[type="text"]:focus,
    .mon-page select:focus {
        outline: none;
        border-color: var(--mon-blue);
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
    }

    .mon-page .btn {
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

    .mon-page .btn:active {
        transform: scale(0.98);
    }

    .mon-page .btn.small {
        padding: 6px 10px;
        font-size: 12px;
        border-radius: 7px;
    }

    .mon-tabs {
        display: flex;
        gap: 8px;
        border-bottom: 2px solid var(--mon-border);
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .mon-tabs .btn {
        border-radius: 10px 10px 0 0 !important;
        border-bottom: none !important;
        padding: 10px 16px;
    }

    .mon-page .table-wrap {
        overflow-x: auto;
        border: 1px solid var(--mon-border);
        border-radius: 11px;
    }

    .mon-page table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .mon-page thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px;
        border-bottom: 1px solid var(--mon-border);
        text-align: left;
    }

    .mon-page tbody td {
        padding: 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .mon-page tbody tr:last-child td {
        border-bottom: none;
    }

    .mon-page tbody tr {
        transition: background-color 0.14s ease;
    }

    .mon-page tbody tr:hover {
        background-color: #f8fafc;
    }

    .mon-page .empty {
        text-align: center;
        padding: 32px 16px !important;
        color: var(--mon-muted);
        font-style: italic;
    }

    .mon-page .status {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .mon-page .status.blue {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }

    .mon-page .status.red {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .mon-page .muted {
        color: var(--mon-muted);
    }
</style>

<div class="mon-page">
    <div class="mon-header">
        <div>
            <h1 class="mon-title">Daftar Monitoring Surat</h1>
            <p class="mon-subtitle">
                Halaman pemantauan (baca saja) atas data dan pembaruan yang dicatat melalui menu Penginputan. Pegawai direktorat dapat melihat perkembangan melalui halaman publik tanpa login.
            </p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="<?= site_url('tracking') ?>" target="_blank" class="btn" style="background:linear-gradient(135deg,#0369a1 0%,#0284c7 100%);color:#fff;font-size:12px;box-shadow:0 4px 12px rgba(2,132,199,0.18)">
                🔍 Buka Halaman Publik Pelacakan ↗
            </a>
            <a href="<?= site_url('monitoring/riwayat') ?>" class="btn" style="background:#fff;border:1px solid #cbd5e1;color:#334155;font-size:12px">
                📈 Riwayat Perkembangan
            </a>
        </div>
    </div>

    <!-- BANNER INFORMASI KONSEP MONITORING -->
    <div class="mon-banner">
        <div style="font-size:13px;color:#166534">
            <b>📌 Prinsip Monitoring SIPAS-BANGDA:</b>
            <div style="margin-top:3px;color:#15803d;font-size:12px">
                Monitoring bersifat baca saja. Perubahan data dilakukan melalui menu Penginputan (Surat Masuk, Disposisi, dan Surat Keluar). Pegawai direktorat cukup menggunakan tautan pelacakan publik.
            </div>
        </div>
        <div>
            <span style="font-size:11px;background:#ffffff;color:#166534;padding:4px 10px;border-radius:999px;font-weight:700;border:1px solid #86efac">
                Read Only
            </span>
        </div>
    </div>

    <!-- FORM PENCARIAN & FILTER -->
    <section class="panel pad" style="margin-bottom:16px">
        <form method="GET" action="<?= site_url('monitoring') ?>" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end">
            <input type="hidden" name="tab" value="<?= html_escape($currentTab) ?>">

            <div style="flex:2 1 260px">
                <label for="q" style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:4px">
                    Pencarian (No. Agenda, No. Surat / ND, Perihal, Unit/Arahan)
                </label>
                <input
                    id="q"
                    type="text"
                    name="q"
                    value="<?= html_escape($q) ?>"
                    placeholder="Ketik kata kunci..."
                    style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:9px;font-size:13px"
                >
            </div>

            <div style="flex:1 1 180px">
                <label for="status" style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:4px">
                    Status <?= $currentTab === 'sk' ? 'Surat Keluar' : 'Disposisi' ?>
                </label>
                <select
                    id="status"
                    name="status"
                    style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:9px;font-size:13px;background:#fff"
                >
                    <option value="">Semua Status</option>
                    <?php foreach ($activeStatusOptions as $stOpt): ?>
                        <option value="<?= html_escape($stOpt) ?>" <?= $filterStatus === $stOpt ? 'selected' : '' ?>>
                            <?= html_escape($renderStatusText($stOpt)) ?> (<?= html_escape($stOpt) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="flex:1 1 210px">
                <label for="unit_id" style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:4px">
                    Unit Tujuan / Pengolah
                </label>
                <select
                    id="unit_id"
                    name="unit_id"
                    style="width:100%;padding:8px 12px;border:1px solid #cbd5e1;border-radius:9px;font-size:13px;background:#fff"
                >
                    <option value="0">Semua Unit</option>
                    <?php foreach ($unitsList as $uOpt): ?>
                        <option value="<?= (int)$uOpt['id'] ?>" <?= $filterUnit === (int)$uOpt['id'] ? 'selected' : '' ?>>
                            <?= html_escape($uOpt['unit_name']) ?><?= !empty($uOpt['unit_code']) ? ' (' . html_escape($uOpt['unit_code']) . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display:flex;gap:8px">
                <button type="submit" class="btn" style="background:linear-gradient(135deg,#0f2744 0%,#1d4ed8 100%);color:#fff;padding:9px 14px;font-size:13px;box-shadow:0 4px 12px rgba(29,78,216,0.18)">
                    Terapkan Filter
                </button>
                <a href="<?= site_url('monitoring?tab=' . urlencode($currentTab)) ?>" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#334155;padding:9px 12px;font-size:13px">
                    Reset
                </a>
            </div>
        </form>
    </section>

    <!-- TAB SWITCHER -->
    <div class="mon-tabs">
        <a href="<?= html_escape(is_callable($buildTabUrl) ? $buildTabUrl('sm') : site_url('monitoring?tab=sm')) ?>" class="btn" style="border-radius:6px 6px 0 0;text-decoration:none;font-weight:600;font-size:13px;border-bottom:none;<?= $currentTab === 'sm' ? 'background:#2563eb;color:#fff;' : 'background:#f8fafc;color:#64748b;border:1px solid #cbd5e1;border-bottom:none;' ?>">
            ✉️ Monitoring Surat Masuk &amp; Disposisi Unit (<?= count($smTargets) ?>)
        </a>
        <a href="<?= html_escape(is_callable($buildTabUrl) ? $buildTabUrl('sk') : site_url('monitoring?tab=sk')) ?>" class="btn" style="border-radius:6px 6px 0 0;text-decoration:none;font-weight:600;font-size:13px;border-bottom:none;<?= $currentTab === 'sk' ? 'background:#2563eb;color:#fff;' : 'background:#f8fafc;color:#64748b;border:1px solid #cbd5e1;border-bottom:none;' ?>">
            ➤ Monitoring Surat Keluar &amp; Nota Dinas (<?= count($skList) ?>)
        </a>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 1: MONITORING SURAT MASUK & DISPOSISI UNIT                             -->
    <!-- ========================================================================= -->
    <?php if ($currentTab === 'sm'): ?>

        <section class="panel pad">
            <h2 style="margin:0 0 12px;font-size:16px">Daftar Status Penugasan Disposisi Unit</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:45px;text-align:center">No.</th>
                            <th>Nomor Agenda</th>
                            <th>Perihal Surat</th>
                            <th>Unit Tujuan</th>
                            <th>Tenggat</th>
                            <th>Status Saat Ini</th>
                            <th>Catatan Perkembangan Terakhir</th>
                            <th style="text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($smTargets)): ?>
                            <tr><td colspan="8" class="empty">Tidak ada penugasan disposisi yang sesuai dengan pencarian/filter.</td></tr>
                        <?php else: foreach ($smTargets as $idx => $t): 
                            $statusTarget = $t['status_target'] ?? '';
                            $isLate = (!empty($t['batas_waktu']) && $t['batas_waktu'] < date('Y-m-d') && !in_array($statusTarget, ['SELESAI', 'DITUTUP', 'DIBATALKAN'], true));
                        ?>
                            <tr style="<?= $isLate ? 'background:#fff5f5' : '' ?>">
                                <td style="text-align:center;color:#64748b;font-weight:600"><?= $idx + 1 ?></td>
                                <td>
                                    <span style="font-family:monospace;font-size:13px;font-weight:700;color:#1e3a8a;background:#e0e7ff;padding:2px 7px;border-radius:6px;display:inline-block">
                                        <?= html_escape($t['nomor_agenda'] ?? '') ?>
                                    </span>
                                    <small style="display:block;color:#64748b;margin-top:3px"><?= html_escape($t['nomor_surat'] ?? '') ?></small>
                                </td>
                                <td>
                                    <div style="font-size:13px;color:#1e293b;line-height:1.4"><?= html_escape($t['perihal'] ?? '') ?></div>
                                </td>
                                <td>
                                    <b style="color:#0f172a"><?= html_escape($t['unit_name'] ?? '') ?></b>
                                    <small style="display:block;color:#64748b">Arahan: <?= html_escape($t['tingkat_pemberi_arahan'] ?? '') ?></small>
                                </td>
                                <td style="white-space:nowrap">
                                    <?php if (!empty($t['batas_waktu'])): ?>
                                        <span style="color:<?= $isLate ? '#b91c1c;font-weight:700' : '#475569' ?>">
                                            <?= date('d/m/Y', strtotime($t['batas_waktu'])) ?>
                                        </span>
                                        <?php if ($isLate): ?><small style="display:block;color:#b91c1c;font-weight:700">Terlambat</small><?php endif; ?>
                                    <?php else: ?>
                                        <span class="muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status <?= $isLate ? 'red' : 'blue' ?>">
                                        <?= html_escape($renderStatusText($statusTarget)) ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="font-size:12px;color:#334155;line-height:1.4">
                                        <?= !empty($t['catatan_target']) ? html_escape(mb_strimwidth($t['catatan_target'], 0, 70, '...')) : '<span class="muted">-</span>' ?>
                                    </div>
                                </td>
                                <td style="text-align:center;white-space:nowrap">
                                    <a href="<?= site_url('monitoring/riwayat?jenis=sm&q=' . urlencode($t['nomor_agenda'] ?? '')) ?>" class="btn small" style="background:#16a34a;color:#fff" title="Lihat riwayat tindak lanjut (baca saja)">
                                        💬 Riwayat (<?= (int)($t['count_updates'] ?? 0) ?>)
                                    </a>
                                    <a href="<?= site_url('tracking?q=' . urlencode($t['nomor_agenda'] ?? '')) ?>" target="_blank" class="btn small" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#1e293b" title="Pratinjau tampilan publik">
                                        👁️ Publik
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    <!-- ========================================================================= -->
    <!-- TAB 2: MONITORING SURAT KELUAR & NOTA DINAS                                -->
    <!-- ========================================================================= -->
    <?php elseif ($currentTab === 'sk'): ?>

        <section class="panel pad">
            <h2 style="margin:0 0 12px;font-size:16px">Daftar Status Surat Keluar &amp; Nota Dinas</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:45px;text-align:center">No.</th>
                            <th>Nomor Agenda</th>
                            <th>Direktorat Pengirim</th>
                            <th>Nomor &amp; Tanggal ND</th>
                            <th>Perihal</th>
                            <th>Status</th>
                            <th>Keterangan Terakhir</th>
                            <th style="text-align:center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($skList)): ?>
                            <tr><td colspan="8" class="empty">Tidak ada surat keluar yang sesuai dengan pencarian/filter.</td></tr>
                        <?php else: foreach ($skList as $idx => $skItem): 
                            $skStatus = $skItem['status'] ?? '';
                        ?>
                            <tr>
                                <td style="text-align:center;color:#64748b;font-weight:600"><?= $idx + 1 ?></td>
                                <td>
                                    <span style="font-family:monospace;font-size:13px;font-weight:700;color:#1e3a8a;background:#e0e7ff;padding:2px 7px;border-radius:6px;display:inline-block">
                                        <?= html_escape($skItem['nomor_agenda'] ?? '') ?>
                                    </span>
                                </td>
                                <td>
                                    <b style="color:#0f172a"><?= html_escape($skItem['nama_direktorat'] ?? '') ?></b>
                                </td>
                                <td>
                                    <span style="font-weight:600;color:#166534">📋 <?= html_escape($skItem['nomor_nota_dinas'] ?? '') ?></span>
                                    <small style="display:block;color:#64748b"><?= !empty($skItem['tanggal_nota_dinas']) ? date('d/m/Y', strtotime($skItem['tanggal_nota_dinas'])) : date('d/m/Y') ?></small>
                                </td>
                                <td>
                                    <div style="font-size:13px;color:#1e293b;line-height:1.4"><?= html_escape($skItem['perihal'] ?? '') ?></div>
                                </td>
                                <td>
                                    <span class="status blue"><?= html_escape($renderStatusText($skStatus)) ?></span>
                                </td>
                                <td>
                                    <div style="font-size:12px;color:#334155;line-height:1.4">
                                        <?= !empty($skItem['keterangan']) ? html_escape(mb_strimwidth($skItem['keterangan'], 0, 70, '...')) : '<span class="muted">-</span>' ?>
                                    </div>
                                </td>
                                <td style="text-align:center;white-space:nowrap">
                                    <a href="<?= site_url('monitoring/riwayat?jenis=sk&q=' . urlencode($skItem['nomor_agenda'] ?? '')) ?>" class="btn small" style="background:#16a34a;color:#fff" title="Lihat riwayat perubahan (baca saja)">
                                        💬 Riwayat (<?= (int)($skItem['count_histories'] ?? 0) ?>)
                                    </a>
                                    <a href="<?= site_url('tracking?q=' . urlencode($skItem['nomor_agenda'] ?? '')) ?>" target="_blank" class="btn small" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#1e293b" title="Pratinjau tampilan publik">
                                        👁️ Publik
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    <?php endif; ?>
</div>