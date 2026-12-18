<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$bulanIndo       = $bulanIndo ?? [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$tanggalHariIni  = $tanggalHariIni ?? date('d M Y');
$unreadUrgent    = (int) ($unreadUrgent ?? 0);

$filterPeriod    = $filterPeriod ?? 'bulan_ini';
$filterYear      = (int) ($filterYear ?? date('Y'));
$filterMonth     = (int) ($filterMonth ?? date('n'));
$filterUnitId    = (int) ($filterUnitId ?? 0);
$currentYear     = (int) ($currentYear ?? date('Y'));
$startDate       = $startDate ?? date('Y-m-01');
$endDate         = $endDate ?? date('Y-m-d');
$labelPeriode    = $labelPeriode ?? '';
$masterUnits     = $masterUnits ?? [];

$totalSM             = (int) ($totalSM ?? 0);
$totalSK             = (int) ($totalSK ?? 0);
$totalBelumSelesai   = (int) ($totalBelumSelesai ?? 0);
$totalSelesai        = (int) ($totalSelesai ?? 0);
$ratePenyelesaian    = (float) ($ratePenyelesaian ?? 0);
$totalTerlambat      = (int) ($totalTerlambat ?? 0);
$totalDueSoon        = (int) ($totalDueSoon ?? 0);

$chartYear       = (int) ($chartYear ?? $filterYear);
$monthlyStats    = $monthlyStats ?? [];
$maxChartVal     = max(1, (int) ($maxChartVal ?? 1));

$overdueList     = $overdueList ?? [];
$dueSoonList     = $dueSoonList ?? [];
$unitPerformance = $unitPerformance ?? [];
$latestSM        = $latestSM ?? [];

$renderStatusText = static function (?string $st): string {
    if (function_exists('status_text')) {
        return (string) status_text($st);
    }
    return ucwords(strtolower(str_replace('_', ' ', (string) $st)));
};
?>

<style>
.exec-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin: 18px 0;
}

.kpi-card {
    background: #fff;
    border: 1px solid var(--line, #d6e0ea);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 3px 12px rgba(16, 42, 67, 0.04);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.kpi-card::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
}

.kpi-card.blue::before {
    background: #1769aa;
}

.kpi-card.amber::before {
    background: #d97706;
}

.kpi-card.green::before {
    background: #16845b;
}

.kpi-card.red::before {
    background: #bb3b3b;
}

.kpi-card .card-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.kpi-card .card-title {
    font-size: 12px;
    color: var(--muted, #71849a);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
}

.kpi-card .card-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: grid;
    place-items: center;
    font-size: 16px;
}

.kpi-card.blue .card-icon {
    background: #eaf3fb;
    color: #1769aa;
}

.kpi-card.amber .card-icon {
    background: #fff4df;
    color: #d97706;
}

.kpi-card.green .card-icon {
    background: #e8f6ef;
    color: #16845b;
}

.kpi-card.red .card-icon {
    background: #ffeded;
    color: #bb3b3b;
}

.kpi-card .card-val {
    font-size: 32px;
    font-weight: 800;
    color: var(--navy, #102a43);
    margin: 12px 0 4px;
    line-height: 1;
}

.kpi-card .card-sub {
    font-size: 11px;
    color: var(--muted, #71849a);
}

.chart-box {
    background: #fff;
    border: 1px solid var(--line, #d6e0ea);
    border-radius: 12px;
    padding: 22px;
    box-shadow: 0 3px 12px rgba(16, 42, 67, 0.04);
    margin-bottom: 22px;
}

.chart-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
}

.chart-legend {
    display: flex;
    gap: 16px;
    font-size: 12px;
    align-items: center;
}

.legend-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
    color: #334d6e;
}

.legend-color {
    width: 12px;
    height: 12px;
    border-radius: 3px;
    display: inline-block;
}

.bar-chart-container {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    height: 220px;
    padding-top: 25px;
    border-bottom: 1px solid #d6e0ea;
    position: relative;
}

.chart-month-col {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    height: 100%;
    justify-content: flex-end;
    position: relative;
}

.bars-group {
    display: flex;
    align-items: flex-end;
    gap: 3px;
    height: 100%;
    width: 100%;
    justify-content: center;
}

.bar-col {
    width: 12px;
    border-radius: 4px 4px 0 0;
    transition: height 0.4s ease, opacity 0.2s;
    position: relative;
    min-height: 2px;
}

.bar-col:hover {
    opacity: 0.85;
}

.bar-col.masuk {
    background: #1769aa;
}

.bar-col.keluar {
    background: #d97706;
}

.bar-col.selesai {
    background: #16845b;
}

.month-label {
    font-size: 11px;
    color: #71849a;
    margin-top: 8px;
    font-weight: 600;
    text-align: center;
}

.notice {
    padding: 12px 16px;
    border-radius: 8px;
    margin: 14px 0;
    background: #dcfce7;
    color: #166534;
    font-size: 13px;
    border: 1px solid #bbf7d0;
}

.notice.err {
    background: #fee2e2;
    color: #991b1b;
    border-color: #fecaca;
}

.btn.small {
    padding: 6px 12px;
    font-size: 12px;
}

.bar-col[data-tip]:hover::after {
    content: attr(data-tip);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: #102a43;
    color: #fff;
    padding: 4px 7px;
    border-radius: 5px;
    font-size: 10px;
    white-space: nowrap;
    z-index: 10;
    pointer-events: none;
    margin-bottom: 4px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}

.filter-panel {
    background: #fff;
    border: 1px solid var(--line, #d6e0ea);
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 20px;
}

.filter-form {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: flex-end;
}

.filter-form label {
    font-size: 12px;
    color: #49677f;
    font-weight: 600;
    display: block;
    margin: 0;
}

.filter-form select,
.filter-form input {
    height: 38px;
    border-radius: 7px;
    border: 1px solid #d6e0ea;
    padding: 0 10px;
    font-size: 12px;
    color: #102a43;
    background: #fff;
    margin-top: 4px;
}

.filter-form .ss-wrap {
    margin-top: 4px;
}

.filter-form .ss-wrap .ss-input {
    margin-top: 0;
}

.monitor-tabs {
    display: flex;
    gap: 8px;
    border-bottom: 1px solid var(--line, #d6e0ea);
    padding-bottom: 10px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}

.tab-btn {
    background: none;
    border: none;
    font-size: 13px;
    font-weight: 700;
    color: #71849a;
    cursor: pointer;
    padding: 6px 12px;
    border-radius: 6px;
}

.tab-btn.active {
    background: #102a43;
    color: #fff;
}

@media(max-width: 992px) {
    .exec-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .bar-col {
        width: 8px;
    }
}

@media(max-width: 580px) {
    .exec-grid {
        grid-template-columns: 1fr;
    }

    .bar-chart-container {
        height: 160px;
    }

    .bar-col {
        width: 5px;
    }
}
</style>

<div class="page-head">
    <div>
        <h1>Dashboard Eksekutif Persuratan</h1>
        <p>Pemantauan terpadu kondisi surat, disposisi, dan kepatuhan tindak lanjut Ditjen Bina Pembangunan Daerah.</p>
    </div>
    <div style="display:flex;gap:10px;align-items:center">
        <span class="date-pill">📅 <?= html_escape($tanggalHariIni) ?></span>
    </div>
</div>

<?php if ($totalTerlambat > 0 || $unreadUrgent > 0): ?>
<div class="notice err"
    style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:18px">
    <div>
        <b>⚠️ Peringatan Kepatuhan:</b> Terdapat <b><?= number_format($totalTerlambat) ?></b> tindak lanjut disposisi
        yang telah melewati batas waktu dan <b><?= number_format($totalDueSoon) ?></b> mendekati tenggat.
    </div>
    <div style="display:flex;gap:8px">
        <a href="<?= site_url('monitoring') ?>" class="btn small"
            style="background:#bb3b3b;color:#fff;text-decoration:none">
            Buka Monitoring
        </a>
        <a href="<?= site_url('notifikasi?filter=overdue') ?>" class="btn small"
            style="background:#fff;border:1px solid #d6e0ea;color:#bb3b3b;text-decoration:none">
            Lihat Pengingat
        </a>
    </div>
</div>
<?php endif; ?>

<section class="filter-panel">
    <form method="get" action="<?= site_url('dashboard') ?>" class="filter-form">
        <label>Periode Waktu
            <select name="period" id="periodSelect" onchange="toggleCustomDates(this.value)">
                <option value="bulan_ini" <?= $filterPeriod === 'bulan_ini' ? 'selected' : '' ?>>Bulan Tertentu</option>
                <option value="hari_ini" <?= $filterPeriod === 'hari_ini' ? 'selected' : '' ?>>Hari Ini</option>
                <option value="triwulan_ini" <?= $filterPeriod === 'triwulan_ini' ? 'selected' : '' ?>>Triwulan Ini
                </option>
                <option value="tahun_ini" <?= $filterPeriod === 'tahun_ini' ? 'selected' : '' ?>>Satu Tahun Penuh
                </option>
                <option value="semua" <?= $filterPeriod === 'semua' ? 'selected' : '' ?>>Seluruh Waktu (Kumulatif)
                </option>
                <option value="custom" <?= $filterPeriod === 'custom' ? 'selected' : '' ?>>Rentang Kustom</option>
            </select>
        </label>

        <div id="monthWrap" style="display:<?= $filterPeriod === 'bulan_ini' ? 'block' : 'none' ?>">
            <label>Bulan
                <select name="month">
                    <?php foreach ($bulanIndo as $num => $nama): ?>
                    <option value="<?= (int) $num ?>" <?= $filterMonth === (int) $num ? 'selected' : '' ?>>
                        <?= html_escape($nama) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>

        <div id="yearWrap"
            style="display:<?= in_array($filterPeriod, ['bulan_ini', 'tahun_ini', 'triwulan_ini'], true) ? 'block' : 'none' ?>">
            <label>Tahun
                <select name="year">
                    <?php for ($y = $currentYear + 1; $y >= $currentYear - 4; $y--): ?>
                    <option value="<?= $y ?>" <?= $filterYear === $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </label>
        </div>

        <div id="customDatesWrap" style="display:<?= $filterPeriod === 'custom' ? 'flex' : 'none' ?>;gap:8px">
            <label>Dari Tanggal
                <input type="date" name="start_date" value="<?= html_escape($startDate) ?>">
            </label>
            <label>Sampai Tanggal
                <input type="date" name="end_date" value="<?= html_escape($endDate) ?>">
            </label>
        </div>

        <label style="flex:1;min-width:220px">Unit Tujuan (Eselon I / II)
            <select name="unit_id">
                <option value="0">-- Seluruh Unit Ditjen Bangda --</option>
                <?php foreach ($masterUnits as $mu): ?>
                <?php $muId = (int) ($mu['id'] ?? 0); ?>
                <option value="<?= $muId ?>" <?= $filterUnitId === $muId ? 'selected' : '' ?>>
                    <?= html_escape($mu['unit_name'] ?? '') ?>
                </option>
                <?php endforeach; ?>
            </select>
        </label>

        <div style="display:flex;gap:6px">
            <button type="submit" class="btn primary" style="height:38px;padding:0 16px;font-size:12px">
                Terapkan Filter
            </button>
            <a href="<?= site_url('dashboard') ?>" class="btn"
                style="height:38px;padding:0 12px;font-size:12px;background:#f4f7fb;border:1px solid #d6e0ea;color:#66788a;display:inline-flex;align-items:center;text-decoration:none">
                Reset
            </a>
        </div>
    </form>
    <div style="font-size:11px;color:#71849a;margin-top:8px">
        Filter aktif: <b><?= html_escape($labelPeriode) ?></b> · Data diambil langsung dari basis data aktual
        SIPAS-BANGDA.
    </div>
</section>

<section class="exec-grid">
    <div class="kpi-card blue">
        <div class="card-head">
            <span class="card-title">Surat Eksternal</span>
            <div class="card-icon">✉️</div>
        </div>
        <div class="card-val"><?= number_format($totalSM) ?></div>
        <div class="card-sub">Surat eksternal teregistrasi di ULA</div>
    </div>

    <div class="kpi-card amber">
        <div class="card-head">
            <span class="card-title">Surat Internal</span>
            <div class="card-icon">➤</div>
        </div>
        <div class="card-val"><?= number_format($totalSK) ?></div>
        <div class="card-sub">Nota dinas & surat internal teregistrasi</div>
    </div>

    <div class="kpi-card green">
        <div class="card-head">
            <span class="card-title">Belum Selesai</span>
            <div class="card-icon">⏳</div>
        </div>
        <div class="card-val"><?= number_format($totalBelumSelesai) ?></div>
        <div class="card-sub">
            Sedang dalam proses tindak lanjut unit (Selesai: <b><?= number_format($totalSelesai) ?></b> /
            <?= html_escape((string) $ratePenyelesaian) ?>%)
        </div>
    </div>

    <div class="kpi-card red">
        <div class="card-head">
            <span class="card-title">Terlambat</span>
            <div class="card-icon">🚨</div>
        </div>
        <div class="card-val" style="color:#bb3b3b"><?= number_format($totalTerlambat) ?></div>
        <div class="card-sub">
            Melewati batas waktu penugasan (Tenggat dekat: <b><?= number_format($totalDueSoon) ?></b>)
        </div>
    </div>
</section>

<section class="chart-box">
    <div class="chart-head">
        <div>
            <h3 style="margin:0 0 4px;font-size:16px;color:#102a43">Grafik Aktivitas Persuratan Bulanan</h3>
            <p class="muted" style="margin:0;font-size:12px">Tren volume surat eksternal, surat internal, dan tindak
                lanjut selesai sepanjang tahun <b><?= $chartYear ?></b>.</p>
        </div>
        <div class="chart-legend">
            <span class="legend-item"><span class="legend-color" style="background:#1769aa"></span> Surat
                Eksternal</span>
            <span class="legend-item"><span class="legend-color" style="background:#d97706"></span> Surat
                Internal</span>
            <span class="legend-item"><span class="legend-color" style="background:#16845b"></span> Tindak Lanjut
                Selesai</span>
        </div>
    </div>

    <div class="bar-chart-container">
        <?php foreach ($monthlyStats as $mNum => $mStat):
            $masuk    = max(0, (int) ($mStat['masuk'] ?? 0));
            $keluar   = max(0, (int) ($mStat['keluar'] ?? 0));
            $selesai  = max(0, (int) ($mStat['selesai'] ?? 0));
            $heightSM = max(2, min(100, (int) round(($masuk / $maxChartVal) * 100)));
            $heightSK = max(2, min(100, (int) round(($keluar / $maxChartVal) * 100)));
            $heightSl = max(2, min(100, (int) round(($selesai / $maxChartVal) * 100)));
        ?>
        <div class="chart-month-col">
            <div class="bars-group">
                <div class="bar-col masuk" style="height:<?= $heightSM ?>%"
                    data-tip="<?= html_escape('Surat Eksternal: ' . $masuk) ?>"></div>
                <div class="bar-col keluar" style="height:<?= $heightSK ?>%"
                    data-tip="<?= html_escape('Surat Internal: ' . $keluar) ?>"></div>
                <div class="bar-col selesai" style="height:<?= $heightSl ?>%"
                    data-tip="<?= html_escape('Selesai: ' . $selesai) ?>"></div>
            </div>
            <span class="month-label"><?= html_escape($mStat['label'] ?? '') ?></span>
        </div>
        <?php endforeach; ?>
    </div>

    <div style="display:flex;justify-content:space-between;margin-top:10px;font-size:11px;color:#8695a3">
        <span>* Arahkan kursor pada batang grafik untuk melihat angka riil masing-masing kategori per bulan.</span>
        <span>Tahun Kalender: <b><?= $chartYear ?></b></span>
    </div>
</section>

<section class="panel pad">
    <div
        style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px">
        <div>
            <h2 style="margin:0 0 3px;font-size:17px">Monitoring Tindak Lanjut & Kinerja Unit</h2>
            <p class="muted" style="margin:0;font-size:12px">Pemantauan kepatuhan batas waktu dan rekapitulasi
                penyelesaian disposisi oleh unit Eselon I/II.</p>
        </div>
    </div>

    <div class="monitor-tabs">
        <button type="button" class="tab-btn active" onclick="switchMonitorTab('overdue', this)">
            🚨 Melewati Tenggat (<?= count($overdueList) ?>)
        </button>
        <button type="button" class="tab-btn" onclick="switchMonitorTab('duesoon', this)">
            ⏳ Mendekati Tenggat (<?= count($dueSoonList) ?>)
        </button>
        <button type="button" class="tab-btn" onclick="switchMonitorTab('performance', this)">
            🏛️ Rekap Kinerja Unit (<?= count($unitPerformance) ?>)
        </button>
    </div>

    <div id="tab-overdue" class="monitor-tab-content">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nomor Agenda & Surat</th>
                        <th>Perihal Surat</th>
                        <th>Unit Tujuan</th>
                        <th>Pemberi Arahan</th>
                        <th>Batas Waktu</th>
                        <th>Status Saat Ini</th>
                        <th>Keterlambatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($overdueList)): ?>
                    <tr>
                        <td colspan="7" class="empty" style="padding:28px;text-align:center;color:#16845b">
                            ✓ Tidak ada disposisi yang melewati batas waktu saat ini.
                        </td>
                    </tr>
                    <?php else: foreach ($overdueList as $ol): ?>
                    <tr style="background:#fffafa">
                        <td>
                            <b><?= html_escape($ol['nomor_agenda'] ?? '') ?></b>
                            <small><?= html_escape($ol['nomor_surat'] ?? '') ?></small>
                        </td>
                        <td><?= html_escape($ol['perihal'] ?? '') ?></td>
                        <td><b><?= html_escape($ol['unit_name'] ?? '') ?></b></td>
                        <td><?= html_escape($ol['nama_pemberi_arahan'] ?? '') ?></td>
                        <td style="color:#bb3b3b;font-weight:700">
                            <?= !empty($ol['batas_waktu']) ? html_escape(date('d-m-Y', strtotime((string) $ol['batas_waktu']))) : '-' ?>
                        </td>
                        <td><span
                                class="status red"><?= html_escape($renderStatusText($ol['status_target'] ?? '')) ?></span>
                        </td>
                        <td>
                            <span class="status red">Terlambat <?= (int) ($ol['hari_terlambat'] ?? 0) ?> hari</span>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="tab-duesoon" class="monitor-tab-content" style="display:none">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nomor Agenda & Surat</th>
                        <th>Perihal Surat</th>
                        <th>Unit Tujuan</th>
                        <th>Pemberi Arahan</th>
                        <th>Batas Waktu</th>
                        <th>Status Saat Ini</th>
                        <th>Sisa Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dueSoonList)): ?>
                    <tr>
                        <td colspan="7" class="empty" style="padding:28px;text-align:center">
                            Tidak ada penugasan yang jatuh tempo dalam 3 hari ke depan.
                        </td>
                    </tr>
                    <?php else: foreach ($dueSoonList as $ds):
                        $sisa = (int) ($ds['sisa_hari'] ?? 0);
                        $teksSisa = ($sisa === 0) ? 'HARI INI' : ($sisa . ' hari lagi');
                    ?>
                    <tr>
                        <td>
                            <b><?= html_escape($ds['nomor_agenda'] ?? '') ?></b>
                            <small><?= html_escape($ds['nomor_surat'] ?? '') ?></small>
                        </td>
                        <td><?= html_escape($ds['perihal'] ?? '') ?></td>
                        <td><b><?= html_escape($ds['unit_name'] ?? '') ?></b></td>
                        <td><?= html_escape($ds['nama_pemberi_arahan'] ?? '') ?></td>
                        <td style="color:#d97706;font-weight:700">
                            <?= !empty($ds['batas_waktu']) ? html_escape(date('d-m-Y', strtotime((string) $ds['batas_waktu']))) : '-' ?>
                        </td>
                        <td><span
                                class="status amber"><?= html_escape($renderStatusText($ds['status_target'] ?? '')) ?></span>
                        </td>
                        <td><span class="status amber"><?= html_escape($teksSisa) ?></span></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="tab-performance" class="monitor-tab-content" style="display:none">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Unit Kerja Ditjen Bangda (Eselon I / II)</th>
                        <th>Level</th>
                        <th style="text-align:center">Total Disposisi</th>
                        <th style="text-align:center">Selesai</th>
                        <th style="text-align:center">Dalam Proses</th>
                        <th style="text-align:center">Terlambat</th>
                        <th style="min-width:180px">Tingkat Kepatuhan Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($unitPerformance)): ?>
                    <tr>
                        <td colspan="8" class="empty">Tidak ada data unit kerja yang sesuai saringan.</td>
                    </tr>
                    <?php else: foreach ($unitPerformance as $up):
                        $tot  = max(0, (int) ($up['total_disposisi'] ?? 0));
                        $sel  = max(0, (int) ($up['selesai'] ?? 0));
                        $pro  = max(0, (int) ($up['dalam_proses'] ?? 0));
                        $lat  = max(0, (int) ($up['terlambat'] ?? 0));
                        $rate = ($tot > 0) ? max(0, min(100, round(($sel / $tot) * 100, 1))) : 0;
                        $barColor = ($rate >= 80) ? '#16845b' : (($rate >= 50) ? '#d97706' : '#bb3b3b');
                    ?>
                    <tr>
                        <td><code><?= html_escape($up['unit_code'] ?? '') ?></code></td>
                        <td><b><?= html_escape($up['unit_name'] ?? '') ?></b></td>
                        <td><small><?= html_escape($up['level_unit'] ?? '') ?></small></td>
                        <td style="text-align:center"><b><?= number_format($tot) ?></b></td>
                        <td style="text-align:center;color:#16845b;font-weight:700"><?= number_format($sel) ?></td>
                        <td style="text-align:center;color:#d97706"><?= number_format($pro) ?></td>
                        <td style="text-align:center;color:#bb3b3b;font-weight:700"><?= number_format($lat) ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px">
                                <div style="flex:1;background:#e5ebf1;border-radius:10px;height:8px;overflow:hidden">
                                    <div style="background:<?= $barColor ?>;height:100%;width:<?= $rate ?>%"></div>
                                </div>
                                <span style="font-size:12px;font-weight:700;color:<?= $barColor ?>"><?= $rate ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="panel pad" style="margin-top:22px">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <h3 style="margin:0;font-size:15px;color:#102a43">Surat Eksternal Terbaru di ULA</h3>
        <a href="<?= site_url('surat_masuk') ?>" class="action-link" style="font-size:12px">Lihat Seluruh Surat
            Eksternal →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nomor Agenda & Surat</th>
                    <th>Asal Pengirim / Instansi</th>
                    <th>Tanggal Diterima</th>
                    <th>Status Administrasi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($latestSM)): ?>
                <tr>
                    <td colspan="4" class="empty">Belum ada surat eksternal tercatat.</td>
                </tr>
                <?php else: foreach ($latestSM as $lsm): ?>
                <tr>
                    <td>
                        <b><?= html_escape($lsm['nomor_agenda'] ?? '') ?></b>
                        <small><?= html_escape($lsm['perihal'] ?? '') ?></small>
                    </td>
                    <td><?= html_escape($lsm['asal_nama'] ?? '') ?></td>
                    <td><?= !empty($lsm['tanggal_terima']) ? html_escape(date('d M Y, H:i', strtotime((string) $lsm['tanggal_terima']))) : '-' ?>
                    </td>
                    <td><span class="status blue"><?= html_escape($renderStatusText($lsm['status'] ?? '')) ?></span>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</section>

<p class="footnote">SIPAS-BANGDA · Dashboard Eksekutif & Monitoring Kinerja ULA · Ditjen Bina Pembangunan Daerah</p>

<script>
function toggleCustomDates(val) {
    document.getElementById('customDatesWrap').style.display = (val === 'custom') ? 'flex' : 'none';
    document.getElementById('monthWrap').style.display = (val === 'bulan_ini') ? 'block' : 'none';
    document.getElementById('yearWrap').style.display = (val === 'bulan_ini' || val === 'tahun_ini' || val ===
        'triwulan_ini') ? 'block' : 'none';
}

function switchMonitorTab(tabKey, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.monitor-tab-content').forEach(c => c.style.display = 'none');
    btn.classList.add('active');
    const target = document.getElementById('tab-' + tabKey);
    if (target) {
        target.style.display = 'block';
    }
}
</script>