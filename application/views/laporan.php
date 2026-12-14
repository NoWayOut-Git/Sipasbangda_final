<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$tab              = $tab ?? 'ringkasan';
$startDate        = $startDate ?? date('Y-m-01');
$endDate          = $endDate ?? date('Y-m-d');
$filterStatus     = $filterStatus ?? '';
$filterSifat      = $filterSifat ?? '';
$filterUnitId     = (int) ($filterUnitId ?? 0);
$searchQ          = $searchQ ?? '';

$units            = $units ?? [];
$klasifikasiList  = $klasifikasiList ?? [];

$kpi              = $kpi ?? ['total_sm' => 0, 'total_sk' => 0, 'total_disposisi' => 0, 'total_target' => 0, 'target_selesai' => 0, 'target_terlambat' => 0, 'rate_penyelesaian' => 0];
$smStatusGroup    = $smStatusGroup ?? [];
$smSifatGroup     = $smSifatGroup ?? [];
$disposisiStatusGroup = $disposisiStatusGroup ?? [];
$topUnits         = $topUnits ?? [];

$smRows           = $smRows ?? [];
$skRows           = $skRows ?? [];
$disposisiRows    = $disposisiRows ?? [];
$kinerjaRows      = $kinerjaRows ?? [];

$userName         = $userName ?? 'Petugas ULA';

$renderStatusText = static function (?string $st): string {
    if (function_exists('status_text')) {
        return (string) status_text($st);
    }
    return ucwords(strtolower(str_replace('_', ' ', (string) $st)));
};
?>

<style>
.lap-page {
    --lap-surface: #ffffff;
    --lap-border: #e2e8f0;
    --lap-text: #0f172a;
    --lap-muted: #64748b;
    --lap-navy: #0f2744;
    --lap-blue: #1d4ed8;
    color: var(--lap-text);
}

.lap-page h1 {
    margin: 0 0 4px;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--lap-navy);
}

.lap-page .panel.pad {
    background: var(--lap-surface);
    border: 1px solid var(--lap-border);
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
}

.lap-page .panel.pad h2,
.lap-page .panel.pad h3 {
    color: var(--lap-navy);
    font-weight: 700;
    letter-spacing: -0.01em;
}

.lap-page .toolbar label {
    display: flex;
    flex-direction: column;
    gap: 5px;
    font-size: 12px;
    font-weight: 600;
    color: #334155;
}

.lap-page input[type="date"],
.lap-page input[name="q"],
.lap-page select {
    box-sizing: border-box;
    padding: 8px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    background: #ffffff;
    color: var(--lap-text);
    font-family: inherit;
    font-size: 13px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.lap-page input[type="date"]:focus,
.lap-page input[name="q"]:focus,
.lap-page select:focus {
    outline: none;
    border-color: var(--lap-blue);
    box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
}

.lap-page .btn {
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

.lap-page .btn:active {
    transform: scale(0.98);
}

.lap-page .btn.primary {
    background: linear-gradient(135deg, var(--lap-navy) 0%, var(--lap-blue) 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18);
}

.lap-page .btn.primary:hover {
    filter: brightness(1.06);
}

.lap-page .btn.small {
    padding: 7px 13px;
    font-size: 12px;
    border-radius: 999px;
}

.lap-page .kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 14px;
}

.lap-page .kpi {
    background: var(--lap-surface);
    border: 1px solid var(--lap-border);
    border-radius: 14px;
    padding: 16px 18px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.lap-page .kpi span {
    font-size: 12px;
    font-weight: 600;
    color: var(--lap-muted);
}

.lap-page .kpi strong {
    font-size: 24px;
    font-weight: 800;
    color: var(--lap-navy);
    line-height: 1.2;
}

.lap-page .kpi small {
    font-size: 11px;
    color: var(--lap-muted);
}

.lap-page .table-wrap {
    overflow-x: auto;
    border: 1px solid var(--lap-border);
    border-radius: 11px;
}

.lap-page table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.lap-page thead th {
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 12px;
    border-bottom: 1px solid var(--lap-border);
    text-align: left;
}

.lap-page tbody td {
    padding: 12px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.lap-page tbody tr:last-child td {
    border-bottom: none;
}

.lap-page tbody tr {
    transition: background-color 0.14s ease;
}

.lap-page tbody tr:hover {
    background-color: #f8fafc;
}

.lap-page tbody td small {
    display: block;
    color: var(--lap-muted);
    margin-top: 2px;
}

.lap-page .empty {
    text-align: center;
    padding: 32px 16px !important;
    color: var(--lap-muted);
    font-style: italic;
}

.lap-page .status {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.02em;
}

.lap-page .status.blue {
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #bfdbfe;
}

.lap-page .status.green {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.lap-page .status.amber {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
}

.lap-page .status.red {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

@media print {
    body { background: #fff !important; color: #000 !important; font-size: 11pt !important; margin: 0; padding: 0; }
    .simple-top, .toolbar, .tabs-wrap, .btn, .no-print, header, nav, .foot-nav { display: none !important; }
    .simple-content { max-width: 100% !important; margin: 0 !important; padding: 0 !important; }
    .panel { border: none !important; box-shadow: none !important; margin: 0 !important; padding: 0 !important; }
    .table-wrap { overflow: visible !important; }
    table { width: 100% !important; border-collapse: collapse !important; border: 1px solid #000 !important; font-size: 9pt !important; }
    th, td { border: 1px solid #333 !important; padding: 6px 8px !important; color: #000 !important; }
    th { background: #f0f0f0 !important; }
    .print-header { display: block !important; }
    .print-signature { display: flex !important; justify-content: space-between; margin-top: 40px; page-break-inside: avoid; }
    .status { border: 1px solid #333 !important; background: transparent !important; color: #000 !important; }
}
.print-header { display: none; margin-bottom: 20px; text-align: center; border-bottom: 3px double #000; padding-bottom: 12px; }
.print-header h2 { margin: 0; font-size: 14pt; letter-spacing: 0.5px; }
.print-header h3 { margin: 2px 0; font-size: 12pt; }
.print-header p { margin: 4px 0 0; font-size: 9pt; color: #333; }
.print-signature { display: none; }
</style>

<div class="lap-page">
    <div class="print-header">
        <h2>KEMENTERIAN DALAM NEGERI REPUBLIK INDONESIA</h2>
        <h3>DIREKTORAT JENDERAL BINA PEMBANGUNAN DAERAH</h3>
        <h4 style="margin:2px 0;font-weight:700">UNIT LAYANAN ADMINISTRASI (ULA)</h4>
        <p>Jl. TMP Kalibata No. 20, Jakarta Selatan 12750 · Telp/Faks: (021) 7942651-53 · bangda.kemendagri.go.id</p>
        <div style="margin-top:14px;border-top:1px solid #000;padding-top:8px">
            <b style="font-size:12pt;text-transform:uppercase">
                <?= 'LAPORAN REKAPITULASI ' . strtoupper(str_replace('_', ' ', $tab)) ?>
            </b>
            <div style="font-size:10pt;margin-top:3px">
                Periode: <?= date('d F Y', strtotime($startDate)) ?> s/d <?= date('d F Y', strtotime($endDate)) ?>
            </div>
        </div>
    </div>

    <div class="no-print" style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
        <div>
            <h1 style="margin:0 0 4px">Laporan & Rekapitulasi Persuratan</h1>
            <p class="muted" style="margin:0">
                Rekapitulasi data surat eksternal, surat internal, disposisi, dan evaluasi kepatuhan tindak lanjut unit Ditjen Bina Pembangunan Daerah.
            </p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button type="button" class="btn" onclick="window.print()" style="background:linear-gradient(135deg,#0369a1 0%,#0284c7 100%);color:#fff;padding:8px 14px;font-size:13px;box-shadow:0 4px 12px rgba(2,132,199,0.18)">
                🖨️ Cetak Laporan
            </button>
            <?php
            $exportQuery = $_GET;
            $exportQuery['export'] = 'csv';
            $exportUrl = 'laporan?' . http_build_query($exportQuery);
            ?>
            <a href="<?= site_url($exportUrl) ?>" class="btn" style="background:linear-gradient(135deg,#15803d 0%,#16a34a 100%);color:#fff;padding:8px 14px;font-size:13px;text-decoration:none;box-shadow:0 4px 12px rgba(22,163,74,0.18)">
                📥 Ekspor Excel / CSV
            </a>
        </div>
    </div>

    <div class="no-print tabs-wrap" style="display:flex;gap:8px;flex-wrap:wrap;margin:16px 0 14px;border-bottom:1px solid #d6e0ea;padding-bottom:10px">
        <a href="<?= site_url('laporan?tab=ringkasan&start_date=' . $startDate . '&end_date=' . $endDate) ?>" class="btn small" style="<?= $tab === 'ringkasan' ? 'background:#102a43;color:#fff;' : 'background:#fff;color:#334d6e;border:1px solid #d6e0ea;' ?>">
            📊 Ringkasan Eksekutif
        </a>
        <a href="<?= site_url('laporan?tab=surat_masuk&start_date=' . $startDate . '&end_date=' . $endDate) ?>" class="btn small" style="<?= $tab === 'surat_masuk' ? 'background:#102a43;color:#fff;' : 'background:#fff;color:#334d6e;border:1px solid #d6e0ea;' ?>">
            ✉️ Rekap Surat Eksternal
        </a>
        <a href="<?= site_url('laporan?tab=surat_keluar&start_date=' . $startDate . '&end_date=' . $endDate) ?>" class="btn small" style="<?= $tab === 'surat_keluar' ? 'background:#102a43;color:#fff;' : 'background:#fff;color:#334d6e;border:1px solid #d6e0ea;' ?>">
            ➤ Rekap Surat Internal
        </a>
        <a href="<?= site_url('laporan?tab=disposisi&start_date=' . $startDate . '&end_date=' . $endDate) ?>" class="btn small" style="<?= $tab === 'disposisi' ? 'background:#102a43;color:#fff;' : 'background:#fff;color:#334d6e;border:1px solid #d6e0ea;' ?>">
            ⇢ Rekapitulasi Disposisi
        </a>
        <a href="<?= site_url('laporan?tab=kinerja_unit&start_date=' . $startDate . '&end_date=' . $endDate) ?>" class="btn small" style="<?= $tab === 'kinerja_unit' ? 'background:#102a43;color:#fff;' : 'background:#fff;color:#334d6e;border:1px solid #d6e0ea;' ?>">
            🏛️ Kinerja Kepatuhan Unit
        </a>
    </div>

    <section class="panel pad no-print" style="margin-bottom:20px;background:#f9fbfd">
        <form method="get" action="<?= site_url('laporan') ?>" class="toolbar" style="margin:0;align-items:flex-end;display:flex;flex-wrap:wrap;gap:12px">
            <input type="hidden" name="tab" value="<?= html_escape($tab) ?>">

            <label style="min-width:160px">Dari Tanggal:
                <input type="date" name="start_date" value="<?= html_escape($startDate) ?>" required>
            </label>

            <label style="min-width:160px">Sampai Tanggal:
                <input type="date" name="end_date" value="<?= html_escape($endDate) ?>" required>
            </label>

            <?php if ($tab === 'surat_masuk'): ?>
                <label style="min-width:160px">Status Surat:
                    <select name="status">
                        <option value="">-- Semua Status --</option>
                        <?php foreach (['DITERIMA','DIVERIFIKASI','MENUNGGU_DISPOSISI','DIDISPOSISIKAN','DALAM_TINDAK_LANJUT','MENUNGGU_VERIFIKASI','SELESAI','DITUTUP','DIBATALKAN'] as $st): ?>
                            <option value="<?= $st ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= $renderStatusText($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label style="min-width:140px">Sifat Surat:
                    <select name="sifat">
                        <option value="">-- Semua Sifat --</option>
                        <option value="BIASA" <?= $filterSifat === 'BIASA' ? 'selected' : '' ?>>Biasa</option>
                        <option value="PENTING" <?= $filterSifat === 'PENTING' ? 'selected' : '' ?>>Penting</option>
                        <option value="RAHASIA" <?= $filterSifat === 'RAHASIA' ? 'selected' : '' ?>>Rahasia</option>
                        <option value="SANGAT_RAHASIA" <?= $filterSifat === 'SANGAT_RAHASIA' ? 'selected' : '' ?>>Sangat Rahasia</option>
                    </select>
                </label>
                <label style="flex:1;min-width:200px">Kata Kunci:
                    <input name="q" value="<?= html_escape($searchQ) ?>" placeholder="Cari agenda, nomor, asal...">
                </label>
            <?php elseif ($tab === 'surat_keluar'): ?>
                <label style="min-width:160px">Status:
                    <select name="status">
                        <option value="">-- Semua Status --</option>
                        <?php foreach (['DIPERIKSA','DITANDATANGANI','DISPOSISI','SELESAI','KONSEP','MENUNGGU_PERSETUJUAN','DISETUJUI','SUDAH_DINOMORI','DIKIRIM','DIARSIPKAN'] as $st): ?>
                            <option value="<?= $st ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= $renderStatusText($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label style="flex:1;min-width:200px">Kata Kunci:
                    <input name="q" value="<?= html_escape($searchQ) ?>" placeholder="Cari agenda, nomor, tujuan, perihal...">
                </label>
            <?php elseif ($tab === 'disposisi'): ?>
                <label style="min-width:200px">Unit Tujuan:
                    <select name="unit_id">
                        <option value="0">-- Seluruh Unit --</option>
                        <?php foreach ($units as $u): ?>
                            <option value="<?= $u['id'] ?>" <?= $filterUnitId === (int)$u['id'] ? 'selected' : '' ?>>
                                <?= html_escape($u['unit_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label style="min-width:160px">Status Tindak Lanjut:
                    <select name="status">
                        <option value="">-- Semua Status --</option>
                        <option value="TERLAMBAT" <?= $filterStatus === 'TERLAMBAT' ? 'selected' : '' ?>>⚠️ Terlambat (Overdue)</option>
                        <?php foreach (['DIDISTRIBUSIKAN','DITERIMA','DALAM_PROSES','MENUNGGU_VERIFIKASI','SELESAI','DITUTUP'] as $st): ?>
                            <option value="<?= $st ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= $renderStatusText($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label style="flex:1;min-width:180px">Kata Kunci:
                    <input name="q" value="<?= html_escape($searchQ) ?>" placeholder="Cari agenda, perihal, arahan...">
                </label>
            <?php endif; ?>

            <div style="display:flex;gap:6px">
                <button type="submit" class="btn primary" style="padding:10px 16px">Tampilkan</button>
                <a href="<?= site_url('laporan?tab=' . $tab . '&start_date=' . date('Y-m-01') . '&end_date=' . date('Y-m-d')) ?>" class="btn" style="background:#fff;border:1px solid #d6e0ea;color:#66788a;padding:10px 14px">Reset</a>
            </div>
        </form>
    </section>

    <?php if ($tab === 'ringkasan'): ?>
        <section class="kpi-grid" style="margin-bottom:20px">
            <article class="kpi">
                <span>Surat Eksternal Periode Ini</span>
                <strong><?= number_format($kpi['total_sm']) ?></strong>
                <small>Surat teregistrasi di ULA</small>
            </article>
            <article class="kpi">
                <span>Surat Internal Periode Ini</span>
                <strong><?= number_format($kpi['total_sk']) ?></strong>
                <small>Nota dinas & surat internal</small>
            </article>
            <article class="kpi">
                <span>Lembar Disposisi Tercatat</span>
                <strong><?= number_format($kpi['total_disposisi']) ?></strong>
                <small><?= number_format($kpi['total_target']) ?> penugasan ke unit kerja</small>
            </article>
            <article class="kpi" style="border-left:4px solid #16845b">
                <span>Tingkat Kepatuhan Selesai</span>
                <strong style="color:#16845b"><?= $kpi['rate_penyelesaian'] ?>%</strong>
                <small><?= number_format($kpi['target_selesai']) ?> dari <?= number_format($kpi['total_target']) ?> penugasan selesai</small>
            </article>
        </section>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:18px;margin-bottom:20px">
            <div class="panel pad" style="margin:0">
                <h3 style="margin:0 0 12px;font-size:15px;color:#102a43">Distribusi Status Surat Eksternal</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Status Administrasi</th><th style="text-align:right">Jumlah Surat</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($smStatusGroup)): ?>
                                <tr><td colspan="2" class="empty">Tidak ada surat eksternal pada periode ini.</td></tr>
                            <?php else: foreach ($smStatusGroup as $st): ?>
                                <tr>
                                    <td><span class="status blue"><?= html_escape($renderStatusText($st['status'] ?? '')) ?></span></td>
                                    <td style="text-align:right"><b><?= number_format((int)$st['jml']) ?></b></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel pad" style="margin:0">
                <h3 style="margin:0 0 12px;font-size:15px;color:#102a43">Status Tindak Lanjut Penugasan Unit</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Status Tindak Lanjut</th><th style="text-align:right">Jumlah Penugasan</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($disposisiStatusGroup)): ?>
                                <tr><td colspan="2" class="empty">Tidak ada penugasan disposisi pada periode ini.</td></tr>
                            <?php else: foreach ($disposisiStatusGroup as $dst): 
                                $statusVal = $dst['status'] ?? '';
                            ?>
                                <tr>
                                    <td>
                                        <span class="status <?= $statusVal === 'SELESAI' || $statusVal === 'DITUTUP' ? 'green' : ($statusVal === 'DALAM_PROSES' ? 'amber' : 'blue') ?>">
                                            <?= html_escape($renderStatusText($statusVal)) ?>
                                        </span>
                                    </td>
                                    <td style="text-align:right"><b><?= number_format((int)$dst['jml']) ?></b></td>
                                </tr>
                            <?php endforeach; endif; ?>
                            <?php if ($kpi['target_terlambat'] > 0): ?>
                                <tr style="background:#fffafa">
                                    <td><span class="status red">⚠️ Terlambat Melewati Batas Waktu</span></td>
                                    <td style="text-align:right;color:#bb3b3b"><b><?= number_format($kpi['target_terlambat']) ?></b></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <section class="panel pad">
            <h3 style="margin:0 0 12px;font-size:15px;color:#102a43">Unit Kerja Penerima Disposisi Terbanyak</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Unit Kerja (Eselon I / II)</th>
                            <th>Level Unit</th>
                            <th style="text-align:center">Total Disposisi</th>
                            <th style="text-align:center">Selesai</th>
                            <th>Tingkat Penyelesaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($topUnits)): ?>
                            <tr><td colspan="5" class="empty">Belum ada data disposisi unit pada periode ini.</td></tr>
                        <?php else: foreach ($topUnits as $tu): 
                            $rate = (int)$tu['total'] > 0 ? round(((int)$tu['selesai'] / (int)$tu['total']) * 100, 1) : 0;
                        ?>
                            <tr>
                                <td><b><?= html_escape($tu['unit_name'] ?? '') ?></b></td>
                                <td><?= html_escape($tu['level_unit'] ?? '') ?></td>
                                <td style="text-align:center"><b><?= number_format((int)$tu['total']) ?></b></td>
                                <td style="text-align:center;color:#16845b"><b><?= number_format((int)$tu['selesai']) ?></b></td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <div style="flex:1;background:#e5ebf1;border-radius:10px;height:8px;overflow:hidden">
                                            <div style="background:<?= $rate >= 80 ? '#16845b' : ($rate >= 50 ? '#a96908' : '#bb3b3b') ?>;height:100%;width:<?= $rate ?>%"></div>
                                        </div>
                                        <span style="font-size:11px;font-weight:700"><?= $rate ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    <?php elseif ($tab === 'surat_masuk'): ?>
        <section class="panel pad">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap">
                <h2 style="margin:0">Rekap Surat Eksternal</h2>
                <small class="muted">Total <?= count($smRows) ?> surat ditemukan pada periode <?= date('d/m/Y', strtotime($startDate)) ?> - <?= date('d/m/Y', strtotime($endDate)) ?></small>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:40px">No</th>
                            <th>Nomor Agenda</th>
                            <th>Nomor & Tanggal Surat</th>
                            <th>Tanggal Terima</th>
                            <th>Asal Pengirim</th>
                            <th>Perihal</th>
                            <th>Sifat</th>
                            <th>Status Administrasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($smRows)): ?>
                            <tr><td colspan="8" class="empty">Tidak ada data surat eksternal untuk filter ini.</td></tr>
                        <?php else: $no = 1; foreach ($smRows as $r): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><b><?= html_escape($r['nomor_agenda'] ?? '') ?></b></td>
                                <td>
                                    <b><?= html_escape($r['nomor_surat'] ?? '') ?></b>
                                    <small>Tgl: <?= !empty($r['tanggal_surat']) ? date('d-m-Y', strtotime($r['tanggal_surat'])) : '-' ?></small>
                                </td>
                                <td><?= !empty($r['tanggal_terima']) ? date('d-m-Y H:i', strtotime($r['tanggal_terima'])) : '-' ?></td>
                                <td>
                                    <?= html_escape($r['asal_nama'] ?? '') ?>
                                    <?php if (!empty($r['asal_unit'])): ?><small style="color:#71849a"><?= html_escape($r['asal_unit']) ?></small><?php endif; ?>
                                </td>
                                <td>
                                    <?= html_escape($r['perihal'] ?? '') ?>
                                    <?php if (!empty($r['kode_klas'])): ?><small style="color:#71849a">Klas: <?= html_escape($r['kode_klas']) ?></small><?php endif; ?>
                                </td>
                                <td><span class="status blue"><?= html_escape($r['sifat_surat'] ?? '') ?></span></td>
                                <td><span class="status blue"><?= html_escape($renderStatusText($r['status'] ?? '')) ?></span></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    <?php elseif ($tab === 'surat_keluar'): ?>
        <section class="panel pad">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap">
                <h2 style="margin:0">Rekap Surat Internal</h2>
                <small class="muted">Total <?= count($skRows) ?> surat keluar pada periode <?= date('d/m/Y', strtotime($startDate)) ?> - <?= date('d/m/Y', strtotime($endDate)) ?></small>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:40px">No</th>
                            <th>Nomor Agenda</th>
                            <th>Nomor Surat Resmi</th>
                            <th>Tanggal Surat</th>
                            <th>Tujuan / Penerima</th>
                            <th>Perihal</th>
                            <th>Persetujuan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($skRows)): ?>
                            <tr><td colspan="8" class="empty">Tidak ada data surat internal untuk filter ini.</td></tr>
                        <?php else: $no = 1; foreach ($skRows as $r): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><b><?= html_escape($r['nomor_agenda'] ?? '') ?></b></td>
                                <td><?= html_escape($r['nomor_surat'] ?: 'Belum dinomori') ?></td>
                                <td><?= html_escape(!empty($r['tanggal_surat']) ? date('d-m-Y', strtotime($r['tanggal_surat'])) : '-') ?></td>
                                <td>
                                    <b><?= html_escape($r['tujuan_nama'] ?? '') ?></b>
                                    <?php if (!empty($r['unit_tujuan'])): ?><small style="color:#71849a"><?= html_escape($r['unit_tujuan']) ?></small><?php endif; ?>
                                </td>
                                <td><?= html_escape($r['perihal'] ?? '') ?></td>
                                <td>
                                    <?= html_escape($r['nama_pejabat_penyetuju'] ?: '-') ?>
                                    <?php if (!empty($r['tanggal_persetujuan'])): ?><small><?= date('d-m-Y', strtotime($r['tanggal_persetujuan'])) ?></small><?php endif; ?>
                                </td>
                                <td><span class="status blue"><?= html_escape($renderStatusText($r['status'] ?? '')) ?></span></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    <?php elseif ($tab === 'disposisi'): ?>
        <section class="panel pad">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap">
                <h2 style="margin:0">Rekapitulasi Disposisi & Distribusi Tindak Lanjut</h2>
                <small class="muted">Total <?= count($disposisiRows) ?> penugasan tercatat</small>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:40px">No</th>
                            <th>Agenda Surat</th>
                            <th>Tanggal Disposisi</th>
                            <th>Pemberi Arahan</th>
                            <th>Instruksi Pimpinan</th>
                            <th>Unit Tujuan</th>
                            <th>Batas Waktu</th>
                            <th>Status Tindak Lanjut</th>
                            <th>Kepatuhan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($disposisiRows)): ?>
                            <tr><td colspan="9" class="empty">Tidak ada data disposisi untuk filter ini.</td></tr>
                        <?php else: $no = 1; foreach ($disposisiRows as $r): 
                            $statusTarget = $r['status_target'] ?? '';
                            $isLate = (!empty($r['batas_waktu']) && $r['batas_waktu'] < date('Y-m-d') && !in_array($statusTarget, ['SELESAI','DITUTUP','DIBATALKAN'], true));
                        ?>
                            <tr style="<?= $isLate ? 'background:#fffafa' : '' ?>">
                                <td><?= $no++ ?></td>
                                <td>
                                    <b><?= html_escape($r['nomor_agenda'] ?? '') ?></b>
                                    <small><?= html_escape($r['perihal'] ?? '') ?></small>
                                </td>
                                <td><?= !empty($r['tanggal_disposisi']) ? date('d-m-Y H:i', strtotime($r['tanggal_disposisi'])) : '-' ?></td>
                                <td>
                                    <b><?= html_escape($r['nama_pemberi_arahan'] ?? '') ?></b>
                                    <small><?= html_escape($r['jabatan_pemberi_arahan'] ?: '-') ?></small>
                                </td>
                                <td><?= html_escape($r['instruksi'] ?? '') ?></td>
                                <td><b><?= html_escape($r['unit_tujuan'] ?? '') ?></b></td>
                                <td><?= !empty($r['batas_waktu']) ? date('d-m-Y', strtotime($r['batas_waktu'])) : '-' ?></td>
                                <td>
                                    <span class="status <?= $statusTarget === 'SELESAI' || $statusTarget === 'DITUTUP' ? 'green' : ($statusTarget === 'DALAM_PROSES' ? 'amber' : 'blue') ?>">
                                        <?= html_escape($renderStatusText($statusTarget)) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($isLate): ?>
                                        <span class="status red">Terlambat</span>
                                    <?php elseif ($statusTarget === 'SELESAI' || $statusTarget === 'DITUTUP'): ?>
                                        <span class="status green">Selesai</span>
                                    <?php else: ?>
                                        <span class="status blue">Sesuai Jadwal</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    <?php elseif ($tab === 'kinerja_unit'): ?>
        <section class="panel pad">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;flex-wrap:wrap">
                <div>
                    <h2 style="margin:0">Kinerja & Kepatuhan Tindak Lanjut per Unit Kerja</h2>
                    <p class="muted" style="margin:2px 0 0;font-size:12px">Evaluasi kecepatan dan persentase penyelesaian arahan pimpinan oleh unit kerja Ditjen Bangda.</p>
                </div>
                <small class="muted">Periode: <?= date('d/m/Y', strtotime($startDate)) ?> s/d <?= date('d/m/Y', strtotime($endDate)) ?></small>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:40px">No</th>
                            <th>Kode</th>
                            <th>Unit Kerja Ditjen Bangda</th>
                            <th>Level Unit</th>
                            <th style="text-align:center">Total Diterima</th>
                            <th style="text-align:center">Selesai</th>
                            <th style="text-align:center">Dalam Proses</th>
                            <th style="text-align:center">Terlambat</th>
                            <th style="min-width:160px">Tingkat Penyelesaian (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($kinerjaRows)): ?>
                            <tr><td colspan="9" class="empty">Tidak ada data unit kerja.</td></tr>
                        <?php else: $no = 1; foreach ($kinerjaRows as $k): 
                            $total   = (int)($k['total_disposisi'] ?? 0);
                            $selesai = (int)($k['total_selesai'] ?? 0);
                            $proses  = (int)($k['total_proses'] ?? 0);
                            $telat   = (int)($k['total_terlambat'] ?? 0);
                            $rate    = ($total > 0) ? round(($selesai / $total) * 100, 1) : 0;
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><code><?= html_escape($k['unit_code'] ?? '') ?></code></td>
                                <td><b><?= html_escape($k['unit_name'] ?? '') ?></b></td>
                                <td><small><?= html_escape($k['level_unit'] ?? '') ?></small></td>
                                <td style="text-align:center"><b><?= number_format($total) ?></b></td>
                                <td style="text-align:center;color:#16845b"><b><?= number_format($selesai) ?></b></td>
                                <td style="text-align:center;color:#a96908"><?= number_format($proses) ?></td>
                                <td style="text-align:center;color:#bb3b3b"><b><?= number_format($telat) ?></b></td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <div style="flex:1;background:#e5ebf1;border-radius:10px;height:8px;overflow:hidden">
                                            <div style="background:<?= $rate >= 80 ? '#16845b' : ($rate >= 50 ? '#a96908' : '#bb3b3b') ?>;height:100%;width:<?= $rate ?>%"></div>
                                        </div>
                                        <span style="font-size:12px;font-weight:700"><?= $rate ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>

    <div class="print-signature">
        <div style="text-align:center;width:250px">
            <p style="margin:0">Petugas Pencatat Laporan,</p>
            <div style="height:65px"></div>
            <p style="margin:0;font-weight:700;text-decoration:underline"><?= html_escape($userName) ?></p>
            <p style="margin:2px 0 0;font-size:9pt;color:#555">Unit Layanan Administrasi</p>
        </div>

        <div style="text-align:center;width:250px">
            <p style="margin:0">Jakarta, <?= date('d F Y') ?></p>
            <p style="margin:2px 0 0">Mengetahui,<br><b>Koordinator Unit Layanan Administrasi</b></p>
            <div style="height:55px"></div>
            <p style="margin:0;font-weight:700;text-decoration:underline">....................................................</p>
            <p style="margin:2px 0 0;font-size:9pt;color:#555">NIP. .................................................</p>
        </div>
    </div>
</div>