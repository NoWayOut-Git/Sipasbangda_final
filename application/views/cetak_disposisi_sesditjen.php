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

$teruskan = [
    'KABAG_PERENCANAAN' => 'KABAG PERENCANAAN',
    'KABAG_KEUANGAN'    => 'KABAG KEUANGAN',
    'KOOR_PUU'          => 'KOORDINATOR PADA BAG. PUU',
    'KABAG_UMUM'        => 'KABAG UMUM',
];

$extraRows = [];
foreach ($targetNames as $code => $name) {
    if (!isset($teruskan[$code])) {
        $extraRows[] = $name;
    }
}

$arahan = [
    'Siapkan Bahan',
    'Kita Bicarakan',
    'Proses lebih lanjut/Ikuti Perkembangan',
    'Koordinasikan/Konfirmasikan/Dimonitor',
    'Siapkan Dukungan/Tanggapan/Saran',
    'Dampingi/Hadiri/Wakili/Tugaskan',
    'Telaah/Cermati/Beri Penjelasan/Laporkan',
    'Tunjuk/Edarkan',
    'Jadwalkan/Ingatkan Saya',
    'ACC/UMP/Arsip',
];

$checked      = [];
$catatanParts = [];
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

$catatan = implode("\n\n", $catatanParts);
if ($namaPejabat === '') {
    $namaPejabat = 'Drs. Maddaremmeng, M.Si';
}

$noAgendaSes = (string) ($surat['nomor_agenda_sesditjen'] ?? '');
foreach ($disposisiList as $d) {
    if (!empty($d['nomor_agenda_sesditjen'])) {
        $noAgendaSes = (string) $d['nomor_agenda_sesditjen'];
    }
}

$tglDisposisi = !empty($disposisiList) ? (string) ($disposisiList[0]['tanggal_disposisi'] ?? '') : '';
$tglDiterima  = $tglDisposisi !== '' ? $tglDisposisi : (string) ($surat['tanggal_terima'] ?? '');

$bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tgl = static function (?string $d) use ($bulan): string {
    $t = $d ? strtotime($d) : false;
    return $t ? date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t) : '-';
};

$sifat = (string) ($surat['sifat_surat'] ?? '');
$sifatChecked = [
    'Sangat Segera' => false,
    'Segera'        => false,
    'Penting'       => $sifat === 'PENTING',
    'Pribadi'       => false,
    'Rahasia'       => in_array($sifat, ['RAHASIA', 'SANGAT_RAHASIA'], true),
];

$box   = static fn(bool $on): string => '<span class="cb">' . ($on ? '&#10003;' : '') . '</span>';
$title = 'Disposisi Sesditjen ' . ($noAgendaSes !== '' ? $noAgendaSes : (string) ($surat['nomor_agenda'] ?? ''));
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
    .action-bar { max-width: 175mm; margin: 0 auto 14px; display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; background: #fff; padding: 10px 12px; border-radius: 8px; border: 1px solid #cbd5e1; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06); }
    .action-group { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 14px; border-radius: 6px; font-weight: 700; font-size: 12.5px; line-height: 1.2; white-space: nowrap; text-decoration: none; cursor: pointer; border: 1px solid #cbd5e1; background: #fff; color: #334155; }
    .btn:hover { background: #f8fafc; }
    .btn.primary { background: #2563eb; border-color: #2563eb; color: #fff; }
    .btn.primary:hover { background: #1d4ed8; }
    .sheet { width: 151mm; max-width: 100%; margin: 0 auto; background: #fff; padding: 0; border-radius: 4px; box-shadow: 0 8px 28px rgba(15, 23, 42, 0.12); }
    .kop { display: flex; align-items: center; gap: 10px; margin-bottom: 6px; }
    .kop img { height: 62px; width: auto; flex: none; }
    .kop .teks-kop { flex: 1; text-align: center; font-weight: 700; line-height: 1.2; font-size: 10.5pt; padding-right: 40px; }
    table.box { width: 100%; border-collapse: collapse; border: 3px solid #000; }
    table.box td { vertical-align: top; padding: 4px 6px; font-size: 9.5pt; }
    .judul { text-align: center; font-weight: 700; font-size: 12pt; border-bottom: 2px solid #000; padding: 2px 0 !important; }
    .r-top td { border-bottom: 2px solid #000; }
    .r-top td.l { width: 52%; border-right: 2px solid #000; }
    .r-top p { margin: 0 0 4px; }
    .r-top .gap { height: 16px; }
    .r-hal td { border-bottom: 2px solid #000; height: 60px; }
    .r-mid td { border-bottom: 2px solid #000; padding-top: 4px; }
    .r-mid td.l { width: 46%; border-right: 0; }
    .item { display: flex; align-items: flex-start; gap: 8px; margin: 0 0 5px; font-size: 9pt; line-height: 1.15; }
    .cb { flex: none; display: inline-block; width: 12px; height: 12px; border: 1.3px solid #000; border-radius: 2px; text-align: center; font-size: 10px; line-height: 10px; font-weight: 700; margin-top: 1px; }
    .sifat { font-size: 9.5pt; }
    .sifat .cb { margin: 0 3px 0 4px; vertical-align: middle; }
    .catatan { height: 165px; position: relative; }
    .catatan .tgl { position: absolute; right: 12px; top: 4px; font-size: 9.5pt; }
    .catatan .teks { white-space: pre-wrap; font-size: 9pt; margin-top: 3px; max-width: 70%; max-height: 105px; overflow: hidden; }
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
        <a class="btn" href="<?= site_url('cetak_disposisi?id=' . ($surat['id'] ?? '') . '&format=dirjen') ?>">Format Dirjen</a>
        <a class="btn" href="<?= site_url('cetak_disposisi?id=' . ($surat['id'] ?? '') . '&format=tupim') ?>">Format Kasubbag TU Pimpinan &rarr;</a>
        <button type="button" class="btn primary" onclick="window.print()">Cetak Lembar Disposisi Sesditjen</button>
    </div>
</div>

<div class="sheet">
    <div class="kop">
        <img src="<?= base_url('assets/logo_kemendagri.png') ?>" alt="" onerror="this.style.display='none'">
        <div class="teks-kop">
            KEMENTERIAN DALAM NEGERI<br>REPUBLIK INDONESIA<br>DIREKTORAT JENDERAL BINA PEMBANGUNAN DAERAH<br>SEKRETARIS DIREKTORAT JENDERAL
        </div>
    </div>

    <table class="box">
        <tr><td colspan="2" class="judul">LEMBAR DISPOSISI</td></tr>

        <tr class="r-top">
            <td class="l">
                <p>Surat dari &nbsp;: <?= html_escape($surat['asal_nama'] ?? '') ?></p>
                <div class="gap"></div>
                <p>No. Surat &nbsp;: <?= html_escape($surat['nomor_surat'] ?? '') ?></p>
                <p>Tgl. Surat &nbsp;: <?= html_escape($tgl($surat['tanggal_surat'] ?? null)) ?></p>
            </td>
            <td>
                <p>Diterima tgl &nbsp;: <?= html_escape($tgl($tglDiterima)) ?></p>
                <p>Waktu &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</p>
                <p>No. Agenda &nbsp;: <b><?= html_escape($noAgendaSes) ?></b></p>
                <div class="sifat">Sifat :
                    <?= $box($sifatChecked['Sangat Segera']) ?>Sangat Segera
                    <?= $box($sifatChecked['Segera']) ?>Segera<br>
                    <span style="display:inline-block;width:46px"></span>
                    <?= $box($sifatChecked['Penting']) ?>Penting
                    <?= $box($sifatChecked['Pribadi']) ?>Pribadi
                    <?= $box($sifatChecked['Rahasia']) ?>Rahasia
                </div>
            </td>
        </tr>

        <tr class="r-hal">
            <td colspan="2"><i>Hal:</i> <?= html_escape($surat['perihal'] ?? '') ?></td>
        </tr>

        <tr class="r-mid">
            <td class="l">
                Diteruskan kepada :
                <div style="height:8px"></div>
                <?php foreach ($teruskan as $code => $label): ?>
                    <div class="item"><?= $box(in_array($code, $targetCodes, true)) ?><span><?= html_escape($label) ?></span></div>
                <?php endforeach; ?>
                <div class="item"><?= $box(false) ?><span>KASUBBAG ........................</span></div>
                <div class="item"><?= $box(false) ?><span>ADC ....................................</span></div>
                <?php foreach ($extraRows as $exName): ?>
                    <div class="item"><?= $box(true) ?><span><?= html_escape($exName) ?></span></div>
                <?php endforeach; ?>
            </td>
            <td>
                Arahan :
                <div style="height:8px"></div>
                <?php foreach ($arahan as $a): ?>
                    <div class="item"><?= $box(in_array($a, $checked, true)) ?><span><?= html_escape($a) ?></span></div>
                <?php endforeach; ?>
            </td>
        </tr>

        <tr>
            <td colspan="2" class="catatan">
                <i>Catatan:</i>
                <?php if ($tglDisposisi !== ''): ?><div class="tgl"><?= html_escape(date('d-m-Y', strtotime($tglDisposisi))) ?></div><?php endif; ?>
                <?php if ($catatan !== ''): ?><div class="teks"><?= html_escape($catatan) ?></div><?php endif; ?>
                <div class="nama"><?= html_escape($namaPejabat) ?></div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>