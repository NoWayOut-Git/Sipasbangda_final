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
$extraRows  = [];
foreach ($targetNames as $code => $name) {
    if (strpos($code, 'KABAG_') === 0) {
        if ($code !== 'KABAG_LAINNYA') {
            $kabagNames[] = trim((string) preg_replace('/^Kepala Bagian\s+/u', '', $name));
        }
    } elseif ($code === 'KOOR_PUU' || strpos($code, 'KASUBBAG_TU_') === 0) {
        $extraRows[] = $name;
    }
}
$kabagOn = (bool) array_filter(array_keys($targetNames), static fn($c) => strpos((string) $c, 'KABAG_') === 0);

$teruskan = [
    'BANGDA_SESDITJEN' => 'Sekretaris Direktorat Jenderal',
    'BANGDA_PEIPD'     => 'Dir. Perenc, Evaluasi & Informasi Bangda',
    'BANGDA_SUPD 1'    => 'Dir. Sinkronisasi Urusan Pemda I',
    'BANGDA_SUPD 2'    => 'Dir. Sinkronisasi Urusan Pemda II',
    'BANGDA_SUPD 3'    => 'Dir. Sinkronisasi Urusan Pemda III',
    'BANGDA_SUPD 4'    => 'Dir. Sinkronisasi Urusan Pemda IV',
];

$arahanPrioritas = ['Sangat Segera', 'Segera'];
$arahanLanjut = [
    'Buat Tanggapan dan Saran',
    'Telaah dan Laporkan',
    'Proses lebih lanjut sesuai ketentuan',
    'Teliti / Cermati',
    'Ikuti Perkembangannya',
    'Koordinasikan / Konfirmasikan',
    'Bicarakan dengan saya',
    'Siapkan Bahan',
    'Dampingi / Wakili / Tugaskan yang Kompeten dan Laporkan',
    'Jadwalkan',
    'ACC / Ingatkan / Diterima / UMP',
    'Edarkan / File / Simpan',
];

// Ekstrak centang arahan & teks catatan dari kolom instruksi
$checked      = [];
$catatanParts = [];
$namaPimpinan = '';
foreach ($disposisiList as $d) {
    $ins = (string) ($d['instruksi'] ?? '');
    if (preg_match('/^Petunjuk Checklist:\n((?:- .*(?:\n|$))+)/u', $ins, $m)) {
        foreach (preg_split('/\n/', trim($m[1])) as $line) {
            $checked[] = trim(substr($line, 2));
        }
        $ins = trim(substr($ins, strlen($m[0])));
    }
    $ins = preg_replace('/^(Arahan Pimpinan|Instruksi\/Tindak Lanjut):\n/mu', '', $ins);
    $ins = preg_replace('/^Catatan Tambahan:\n/mu', '', (string) $ins);
    if (trim((string) $ins) !== '') {
        $catatanParts[] = trim((string) $ins);
    }
    if (!empty($d['nama_pemberi_arahan'])) {
        $namaPimpinan = (string) $d['nama_pemberi_arahan'];
    }
}

$noAgendaSesditjen = '';
foreach ($disposisiList as $d) {
    if (!empty($d['nomor_agenda_sesditjen'])) {
        $noAgendaSesditjen = (string) $d['nomor_agenda_sesditjen'];
    }
}

$catatan = implode("\n\n", $catatanParts);
if ($namaPimpinan === '') {
    $namaPimpinan = 'Dr. Ir. Restuardy Daud, M.Sc., CGRE';
}

$bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tgl = static function (?string $d) use ($bulan): string {
    if (!$d) {
        return '-';
    }
    $t = strtotime($d);
    return $t ? date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t) : '-';
};

$sifat = (string) ($surat['sifat_surat'] ?? '');
$sifatChecked = [
    'Sangat Segera' => in_array('Sangat Segera', $checked, true),
    'Segera'        => in_array('Segera', $checked, true),
    'Penting'       => $sifat === 'PENTING',
    'Pribadi'       => false,
    'Rahasia'       => in_array($sifat, ['RAHASIA', 'SANGAT_RAHASIA'], true),
];

$box   = static fn(bool $on): string => '<span class="cb">' . ($on ? '&#10003;' : '') . '</span>';
$title = 'Lembar Disposisi ' . ($surat['nomor_agenda'] ?? '');
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title><?= html_escape($title) ?></title>
<style>
    @page { size: 165mm 215mm; margin: 7mm; } /* 16,5 cm x 21,5 cm */
    * { box-sizing: border-box; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 9.5pt; color: #000; background: #e2e8f0; margin: 0; padding: 20px 16px; }
    .action-bar { max-width: 185mm; margin: 0 auto 14px; display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; background: #fff; padding: 10px 12px; border-radius: 8px; border: 1px solid #cbd5e1; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06); }
    .action-group { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 14px; border-radius: 6px; font-weight: 700; font-size: 12.5px; line-height: 1.2; white-space: nowrap; text-decoration: none; cursor: pointer; border: 1px solid #cbd5e1; background: #fff; color: #334155; }
    .btn:hover { background: #f8fafc; }
    .btn.primary { background: #2563eb; border-color: #2563eb; color: #fff; }
    .btn.primary:hover { background: #1d4ed8; }
    .sheet { width: 151mm; max-width: 100%; margin: 0 auto; background: #fff; padding: 7mm; border-radius: 4px; box-shadow: 0 8px 28px rgba(15, 23, 42, 0.12); }
    .kop { text-align: center; font-weight: 700; line-height: 1.2; font-size: 10.5pt; }
    .kop img { height: 56px; display: block; margin: 0 auto 4px; }
    table.box { width: 100%; border-collapse: collapse; border: 3px solid #000; margin-top: 4px; }
    table.box td { vertical-align: top; padding: 4px 6px; font-size: 9.5pt; }
    .judul { text-align: center; font-weight: 700; font-size: 12pt; border-bottom: 2px solid #000; padding: 2px 0 !important; }
    .r-top td { border-bottom: 2px solid #000; }
    .r-top td.l { width: 52%; border-right: 2px solid #000; }
    .r-top p { margin: 0 0 3px; }
    .r-hal td { border-bottom: 2px solid #000; }
    .r-mid td { border-bottom: 2px solid #000; padding-top: 4px; }
    .r-mid td.l { width: 50%; }
    .item { display: flex; align-items: flex-start; gap: 8px; margin: 0 0 4px; font-size: 9pt; line-height: 1.15; }
    .item.sub { padding-left: 60px; }
    .item.cont { padding-left: 22px; margin-top: -2px; }
    .cb { flex: none; display: inline-block; width: 12px; height: 12px; border: 1.3px solid #000; border-radius: 2px; text-align: center; font-size: 10px; line-height: 10px; font-weight: 700; margin-top: 1px; }
    .sifat { font-weight: 700; font-size: 9.5pt; }
    .sifat .cb { margin: 0 3px 0 6px; vertical-align: middle; }
    .catatan { height: 150px; position: relative; }
    .catatan .teks { white-space: pre-wrap; font-size: 9pt; margin-top: 3px; max-height: 105px; overflow: hidden; }
    .nama { position: absolute; right: 6px; bottom: 3px; font-size: 9.5pt; }
    @media print {
        body { background: #fff; padding: 0; }
        .action-bar { display: none !important; }
        .sheet { width: 100%; max-width: 100%; padding: 0; border-radius: 0; box-shadow: none; }
        .cb, table.box { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
</head>
<body>
<div class="action-bar">
    <div class="action-group">
        <a class="btn" href="<?= site_url('lembar_disposisi?surat_masuk_id=' . ($surat['id'] ?? '')) ?>">&larr; Kembali / Edit Disposisi</a>
    </div>
    <div class="action-group">
        <a class="btn" href="<?= site_url('cetak_disposisi?id=' . ($surat['id'] ?? '') . '&format=sesditjen') ?>">Format Sesditjen</a>
        <a class="btn" href="<?= site_url('cetak_disposisi?id=' . ($surat['id'] ?? '') . '&format=tupim') ?>">Format Kasubbag TU Pimpinan &rarr;</a>
        <button type="button" class="btn primary" onclick="window.print()">Cetak Lembar Disposisi</button>
    </div>
</div>

<div class="sheet">
    <div class="kop">
        <img src="<?= base_url('assets/garuda.png') ?>" alt="" onerror="this.style.display='none'">
        KEMENTERIAN DALAM NEGERI<br>REPUBLIK INDONESIA<br>DIREKTUR JENDERAL BINA PEMBANGUNAN DAERAH
    </div>

    <table class="box">
        <tr><td colspan="2" class="judul">LEMBAR DISPOSISI</td></tr>

        <tr class="r-top">
            <td class="l">
                <p><b>Surat dari</b> : <?= html_escape($surat['asal_nama'] ?? '') ?></p>
                <p><b>No. Surat</b> : <?= html_escape($surat['nomor_surat'] ?? '') ?></p>
                <p><b>Tgl. Surat</b> : <?= html_escape($tgl($surat['tanggal_surat'] ?? null)) ?></p>
            </td>
            <td>
                <p><b>Diterima tgl</b>. : <?= html_escape($tgl($surat['tanggal_terima'] ?? null)) ?></p>
                <p><b>No. Agenda</b> : <?= html_escape($surat['nomor_agenda'] ?? '') ?></p>
                <?php if ($noAgendaSesditjen !== ''): ?>
                    <p><b>No. Agenda Sesditjen</b> : <?= html_escape($noAgendaSesditjen) ?></p>
                <?php endif; ?>
                <div class="sifat">Sifat :
                    <?= $box($sifatChecked['Sangat Segera']) ?>Sangat Segera
                    <?= $box($sifatChecked['Segera']) ?>Segera<br>
                    <?= $box($sifatChecked['Penting']) ?>Penting
                    <?= $box($sifatChecked['Pribadi']) ?>Pribadi
                    <?= $box($sifatChecked['Rahasia']) ?>Rahasia
                </div>
            </td>
        </tr>

        <tr class="r-hal">
            <td colspan="2"><i><b>Hal</b></i> : <?= html_escape($surat['perihal'] ?? '') ?></td>
        </tr>

        <tr class="r-mid">
            <td class="l">
                <b>Diteruskan kepada Yth. Sdr. :</b>
                <div style="height:8px"></div>
                <?php foreach ($teruskan as $code => $label): ?>
                    <div class="item"><?= $box(in_array($code, $targetCodes, true)) ?><span><?= html_escape($label) ?></span></div>
                <?php endforeach; ?>
                <div class="item"><?= $box($kabagOn) ?><span>Kabag <?= $kabagNames ? html_escape(implode(', ', $kabagNames)) : '..................................................' ?></span></div>
                <?php foreach ($extraRows as $exName): ?>
                    <div class="item"><?=$box(true)?><span><?= html_escape($exName) ?></span></div>
                <?php endforeach; ?>
                <div class="item"><?= $box(false) ?><span>Kasubdit .............................................</span></div>
                <div class="item"><?= $box(false) ?><span>Kasubag TU Pimpinan</span></div>
                <div class="item"><?= $box(false) ?><span>............................................................</span></div>
            </td>
            <td>
                <b>Arahan Lanjut</b> :
                <div style="height:8px"></div>
                <?php foreach ($arahanPrioritas as $a): ?>
                    <div class="item sub"><?= $box(in_array($a, $checked, true)) ?><span><?= html_escape($a) ?></span></div>
                <?php endforeach; ?>
                <?php foreach ($arahanLanjut as $a): ?>
                    <?php if ($a === 'Dampingi / Wakili / Tugaskan yang Kompeten dan Laporkan'): ?>
                        <div class="item"><?= $box(in_array($a, $checked, true)) ?><span>Dampingi / Wakili / Tugaskan yang</span></div>
                        <div class="item cont"><span>Kompeten dan Laporkan</span></div>
                    <?php else: ?>
                        <div class="item"><?= $box(in_array($a, $checked, true)) ?><span><?= html_escape($a) ?></span></div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </td>
        </tr>

        <tr>
            <td colspan="2" class="catatan">
                <i><b><u>Catatan</u></b></i> :
                <?php if ($catatan !== ''): ?><div class="teks"><?= html_escape($catatan) ?></div><?php endif; ?>
                <div class="nama"><?= html_escape($namaPimpinan) ?></div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>