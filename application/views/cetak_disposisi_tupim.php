<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$disposisiList = $disposisiList ?? [];
$tujuanList    = $tujuanList ?? [];

$targetCodes = [];
$targetNames = [];
foreach ($tujuanList as $r) {
    $code = (string) ($r['unit_code'] ?? '');
    $name = (string) ($r['unit_name'] ?? '');
    if ($code !== '') {
        $targetCodes[]      = $code;
        $targetNames[$code] = $name;
    }
}

$kabagNames = [];
foreach ($targetNames as $code => $name) {
    if (strpos($code, 'KABAG_') === 0 && $code !== 'KABAG_LAINNYA') {
        $kabagNames[] = trim((string) preg_replace('/^Kepala Bagian\s+/u', '', $name));
    }
}
$kabagOn = (bool) array_filter($targetCodes, static fn($c) => strpos((string) $c, 'KABAG_') === 0);

$kasubbagRows = [
    'KASUBBAG_TU_PEIPD' => 'Kasubbag TU Dit. PEIPD',
    'KASUBBAG_TU_SUPD1' => 'Kasubbag TU Dit. SUPD I',
    'KASUBBAG_TU_SUPD2' => 'Kasubbag TU Dit. SUPD II',
    'KASUBBAG_TU_SUPD3' => 'Kasubbag TU Dit. SUPD III',
    'KASUBBAG_TU_SUPD4' => 'Kasubbag TU Dit. SUPD IV',
];

$catatanRows = [
    'Mohon Tanggapan dan Saran'           => ['Buat Tanggapan dan Saran'],
    'Mohon Proses Lebih Lanjut'           => ['Proses lebih lanjut sesuai ketentuan'],
    'Mohon Koordinasikan / Konfirmasikan' => ['Koordinasikan / Konfirmasikan'],
    'Mohon Laporkan Pimpinan'             => ['Telaah dan Laporkan'],
    'Mohon Siapkan bahan'                 => ['Siapkan Bahan'],
];

$checked      = [];
$catatanParts = [];
$noAgenda     = (string) ($surat['nomor_agenda'] ?? '');
$namaPejabat  = '';

foreach ($disposisiList as $d) {
    $ins = (string) ($d['instruksi'] ?? '');
    if (preg_match('/^Petunjuk Checklist:\n((?:- .*(?:\n|$))+)/u', $ins, $m)) {
        foreach (preg_split('/\n/', trim($m[1])) as $line) {
            $checked[] = trim(substr($line, 2));
        }
        $ins = trim(substr($ins, strlen($m[0])));
    }
    $ins = preg_replace('/^(Arahan Pimpinan|Instruksi\/Tindak Lanjut|Catatan Tambahan):\n/mu', '', (string) $ins);
    if (trim((string) $ins) !== '') {
        $catatanParts[] = trim((string) $ins);
    }
    if (!empty($d['nama_pemberi_arahan'])) {
        $namaPejabat = (string) $d['nama_pemberi_arahan'];
    }
}

$catatanLain = implode("\n\n", $catatanParts);
if ($namaPejabat === '') {
    $namaPejabat = 'Hasan Basri, S.STP, M.Tr.I.P';
}

$bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tgl = static function (?string $d) use ($bulan): string {
    $t = $d ? strtotime($d) : false;
    return $t ? date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t) : '-';
};

$box   = static fn(bool $on): string => '<span class="cb">' . ($on ? '&#10003;' : '') . '</span>';
$title = 'Disposisi Kasubbag TU Pimpinan ' . $noAgenda;
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title><?= html_escape($title) ?></title>
<style>
    @page { size: 165mm 215mm; margin: 9mm; }
    * { box-sizing: border-box; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 9.5pt; color: #000; background: #e2e8f0; margin: 0; padding: 20px 16px; }
    .action-bar { max-width: 175mm; margin: 0 auto 14px; display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; background: #fff; padding: 10px 12px; border-radius: 8px; border: 1px solid #cbd5e1; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06); }
    .action-group { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 14px; border-radius: 6px; font-weight: 700; font-size: 12.5px; line-height: 1.2; white-space: nowrap; text-decoration: none; cursor: pointer; border: 1px solid #cbd5e1; background: #fff; color: #334155; }
    .btn:hover { background: #f8fafc; }
    .btn.primary { background: #2563eb; border-color: #2563eb; color: #fff; }
    .btn.primary:hover { background: #1d4ed8; }
    .sheet { width: 165mm; max-width: 100%; margin: 0 auto; background: #fff; padding: 9mm; border-radius: 4px; box-shadow: 0 8px 28px rgba(15, 23, 42, 0.12); }
    .kop { text-align: center; font-weight: 700; font-size: 12pt; line-height: 1.3; margin-bottom: 14px; }
    table.info { border-collapse: collapse; width: 100%; margin-bottom: 12px; }
    table.info td { padding: 2px 0; vertical-align: top; }
    table.info td.k { width: 78px; }
    table.info td.s { width: 22px; text-align: center; }
    .item { display: flex; align-items: center; gap: 9px; margin: 0 0 5px; }
    .cb { flex: none; display: inline-block; width: 13px; height: 13px; border: 1.4px solid #000; border-radius: 2px; text-align: center; font-size: 11px; line-height: 11px; font-weight: 700; }
    h4 { margin: 12px 0 6px; font-size: 9.5pt; }
    .teks { white-space: pre-wrap; margin: 2px 0 6px 22px; }
    .ttd { margin: 16px 0 0 50%; }
    .ttd .nama { margin-top: 48px; }
    @media print {
        body { background: #fff; padding: 0; }
        .action-bar { display: none !important; }
        .sheet { width: 100%; max-width: 100%; padding: 0; border-radius: 0; box-shadow: none; }
        .cb { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
</head>
<body>
<div class="action-bar">
    <div class="action-group">
        <a class="btn" href="<?= site_url('lembar_disposisi?surat_masuk_id=' . ($surat['id'] ?? '')) ?>">&larr; Kembali / Edit Disposisi</a>
    </div>
    <div class="action-group">
        <a class="btn" href="<?= site_url('cetak_disposisi?id=' . ($surat['id'] ?? '') . '&format=dirjen') ?>">&larr; Format Dirjen</a>
        <a class="btn" href="<?= site_url('cetak_disposisi?id=' . ($surat['id'] ?? '') . '&format=sesditjen') ?>">Format Sesditjen</a>
        <button type="button" class="btn primary" onclick="window.print()">Cetak Lembar Disposisi TU Pimpinan</button>
    </div>
</div>

<div class="sheet">
    <div class="kop">KASUBBAG TU PIMPINAN<br>DITJEN BINA PEMBANGUNAN DAERAH</div>

    <table class="info">
        <tr><td class="k">Surat Dari</td><td class="s">:</td><td><?= html_escape($surat['asal_nama'] ?? '') ?></td></tr>
        <tr><td class="k">Nomor</td><td class="s">:</td><td><?= html_escape($surat['nomor_surat'] ?? '') ?></td></tr>
        <tr><td class="k">Tanggal</td><td class="s">:</td><td><?= html_escape($tgl($surat['tanggal_surat'] ?? null)) ?></td></tr>
        <tr><td class="k">No. Agenda</td><td class="s">:</td><td><?= html_escape($noAgenda !== '' ? $noAgenda : '-') ?></td></tr>
        <tr><td class="k">Hal</td><td class="s">:</td><td><?= html_escape($surat['perihal'] ?? '') ?></td></tr>
    </table>

    <div style="margin-bottom:12px">Sesuai Petunjuk Bapak Dirjen Diteruskan Kepada Yth:</div>
    <div class="item"><?= $box($kabagOn) ?><span>Bapak/Ibu Kabag <?= $kabagNames ? html_escape(implode(', ', $kabagNames)) : '..............' ?></span></div>
    <?php foreach ($kasubbagRows as $code => $label): ?>
        <div class="item"><?= $box(in_array($code, $targetCodes, true)) ?><span><?= html_escape($label) ?></span></div>
    <?php endforeach; ?>

    <h4>Catatan :</h4>
    <?php foreach ($catatanRows as $label => $opts): ?>
        <div class="item"><?= $box((bool) array_intersect($opts, $checked)) ?><span><?= html_escape($label) ?></span></div>
    <?php endforeach; ?>
    <div class="item"><?= $box($catatanLain !== '') ?><span><?= $catatanLain === '' ? '.......' : '' ?></span></div>
    <?php if ($catatanLain !== ''): ?><div class="teks"><?= html_escape($catatanLain) ?></div><?php endif; ?>

    <div class="ttd">
        Kasubbag TU Pimpinan
        <div class="nama"><?= html_escape($namaPejabat) ?></div>
    </div>
</div>
</body>
</html>