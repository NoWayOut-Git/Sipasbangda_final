<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$searchQuery   = $searchQuery ?? '';
$searchMatches = $searchMatches ?? [];
$searchResult  = $searchResult ?? null;
$jenisSurat    = $jenisSurat ?? '';
$timeline      = $timeline ?? [];
$lastUpdated   = $lastUpdated ?? null;

if (!function_exists('tl_waktu')) {
    function tl_waktu(string $w): string {
        static $bln = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $t = strtotime($w);
        if (!$t) return '-';
        $out = date('j', $t) . ' ' . $bln[(int)date('n', $t)] . ' ' . date('Y', $t);
        return date('H:i', $t) === '00:00' ? $out : $out . ' – ' . date('H:i', $t) . ' WIB';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Monitoring Surat Publik | SIPAS-BANGDA</title>
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
    <style>
        body {
            margin: 0;
            background: #f1f5f9;
            font-family: Inter, Segoe UI, Roboto, sans-serif;
            color: #1e293b;
        }
        .public-nav {
            background: #0f2744;
            color: #fff;
            padding: 16px 5vw;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .public-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
        }
        .public-badge {
            width: 38px;
            height: 38px;
            background: #2563eb;
            color: #fff;
            border-radius: 9px;
            display: grid;
            place-items: center;
            font-weight: 800;
        }
        .public-container {
            max-width: 900px;
            margin: 36px auto;
            padding: 0 20px;
        }
        .search-card {
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            text-align: center;
            margin-bottom: 24px;
        }
        .search-box {
            display: flex;
            gap: 10px;
            max-width: 650px;
            margin: 20px auto 10px;
        }
        .search-input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s;
        }
        .search-input:focus {
            border-color: #2563eb;
        }
        .btn-search {
            background: #2563eb;
            color: #fff;
            font-weight: 700;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-search:hover {
            background: #1d4ed8;
        }
        .matches-card {
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 20px 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            margin-bottom: 24px;
        }
        .match-item {
            display: block;
            text-decoration: none;
            color: inherit;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 16px;
            margin-top: 10px;
            background: #f8fafc;
            transition: border-color 0.15s, background 0.15s;
        }
        .match-item:hover, .match-item.active {
            border-color: #2563eb;
            background: #eff6ff;
        }
        .result-card {
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 24px 28px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            margin-bottom: 24px;
        }
        .timeline-box {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-top: 16px;
        }
        .timeline-item {
            background: #f8fafc;
            border-left: 4px solid #2563eb;
            border-radius: 6px;
            padding: 14px 18px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            border-top: 1px solid #f1f5f9;
            border-right: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .security-badge {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12px;
            margin-top: 24px;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<header class="public-nav">
    <a href="<?= site_url('tracking') ?>" class="public-brand">
        <div class="public-badge">SB</div>
        <div>
            <b style="font-size:15px;display:block">SIPAS-BANGDA</b>
            <small style="font-size:10px;color:#94a3b8;text-transform:uppercase">Ditjen Bina Pembangunan Daerah · Kemendagri</small>
        </div>
    </a>
    <div>
        <a href="<?= site_url('login') ?>" style="color:#cbd5e1;text-decoration:none;font-size:12px;font-weight:600;padding:6px 12px;border:1px solid #334155;border-radius:6px">
            Petugas ULA? Masuk →
        </a>
    </div>
</header>

<main class="public-container">
    <div class="search-card">
        <span style="font-size:32px;display:block;margin-bottom:8px">🔍</span>
        <h1 style="margin:0 0 6px;font-size:22px;color:#0f172a">MONITORING SURAT SIPAS-BANGDA</h1>
        <p style="margin:0;font-size:13px;color:#64748b">
            Cari surat berdasarkan nomor agenda, nomor surat/nota dinas, asal/direktorat, atau perihal tanpa perlu login.
        </p>

        <form method="get" action="<?= site_url('tracking') ?>" class="search-box">
            <input type="text" name="q" value="<?= html_escape($searchQuery) ?>" class="search-input" placeholder="Ketik no. agenda, no. surat/ND, asal/direktorat, atau perihal..." required autofocus>
            <button type="submit" class="btn-search">Cari Perkembangan Surat</button>
        </form>

        <div style="font-size:11px;color:#94a3b8;margin-top:6px">
            Tips: Anda dapat mengetik sebagian nomor agenda, nomor surat/nota dinas, nama instansi/direktorat, atau kata kunci perihal.
        </div>
    </div>

    <?php if ($searchQuery !== ''): ?>
        <?php if (!empty($searchMatches)): ?>
            <?php if (count($searchMatches) > 1 || $searchResult === null): ?>
                <div class="matches-card">
                    <div style="font-size:14px;font-weight:700;color:#0f172a">
                        Ditemukan <?= count($searchMatches) ?> surat untuk kata kunci "<?= html_escape($searchQuery) ?>"
                    </div>
                    <div style="font-size:12px;color:#64748b;margin-top:2px">
                        Klik salah satu surat di bawah ini untuk melihat linimasa perkembangan lengkapnya:
                    </div>

                    <?php foreach ($searchMatches as $m):
                        $isSelected = ($searchResult !== null
                            && $searchResult['jenis_key'] === $m['jenis_key']
                            && $searchResult['id'] === $m['id']);
                        $itemUrl = site_url('tracking?' . http_build_query([
                            'q' => $searchQuery,
                            'jenis' => $m['jenis_key'],
                            'id' => $m['id'],
                        ]));
                    ?>
                        <a href="<?= html_escape($itemUrl) ?>" class="match-item <?= $isSelected ? 'active' : '' ?>">
                            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
                                <div>
                                    <span style="font-size:11px;font-weight:700;padding:2px 7px;border-radius:4px;background:<?= $m['jenis_key'] === 'SURAT_MASUK' ? '#dbeafe' : '#dcfce7' ?>;color:<?= $m['jenis_key'] === 'SURAT_MASUK' ? '#1e40af' : '#166534' ?>">
                                        <?= html_escape($m['jenis']) ?>
                                    </span>
                                    <span style="font-family:monospace;font-size:14px;font-weight:800;color:#0f172a;margin-left:6px">
                                        <?= html_escape($m['agenda']) ?>
                                    </span>
                                    <span style="font-size:12px;color:#64748b;margin-left:8px">
                                        No. Dok: <b><?= html_escape($m['nomor_dokumen']) ?></b>
                                    </span>
                                </div>
                                <span class="status blue" style="font-size:11px">
                                    <?= html_escape(function_exists('status_text') ? status_text($m['status']) : $m['status']) ?>
                                </span>
                            </div>
                            <div style="font-size:13px;font-weight:600;color:#1e293b;margin-top:6px">
                                <?= html_escape($m['perihal']) ?>
                            </div>
                            <div style="font-size:12px;color:#64748b;margin-top:3px">
                                Asal / Unit: <?= html_escape($m['asal']) ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($searchResult): ?>
                <div class="result-card">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;margin-bottom:16px;border-bottom:1px solid #e2e8f0;padding-bottom:14px">
                        <div>
                            <span style="font-size:11px;font-weight:700;padding:3px 8px;border-radius:4px;background:<?= $jenisSurat === 'SURAT_MASUK' ? '#dbeafe' : '#dcfce7' ?>;color:<?= $jenisSurat === 'SURAT_MASUK' ? '#1e40af' : '#166534' ?>">
                                <?= html_escape($searchResult['jenis']) ?>
                            </span>
                            <span style="font-family:monospace;font-size:16px;font-weight:800;color:#0f172a;margin-left:8px">
                                <?= html_escape($searchResult['agenda']) ?>
                            </span>
                            <h2 style="margin:8px 0 4px;font-size:17px;color:#0f172a">
                                <?= html_escape($searchResult['perihal']) ?>
                            </h2>
                        </div>
                        <div style="text-align:right">
                            <span class="status blue" style="font-size:12px;padding:5px 12px">
                                <?= html_escape(function_exists('status_text') ? status_text($searchResult['status']) : $searchResult['status']) ?>
                            </span>
                            <?php if ($lastUpdated): ?>
                                <small style="display:block;color:#64748b;margin-top:4px;font-size:11px">
                                    Pembaruan terakhir: <b><?= date('d M Y, H:i', strtotime($lastUpdated)) ?></b>
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;background:#f8fafc;padding:14px;border-radius:8px;border:1px solid #e2e8f0;font-size:13px;margin-bottom:20px">
                        <div>
                            <span style="color:#64748b;display:block;font-size:11px">Asal Surat / Pengirim:</span>
                            <b style="color:#0f172a"><?= html_escape($searchResult['asal']) ?></b>
                        </div>
                        <div>
                            <span style="color:#64748b;display:block;font-size:11px">Nomor Dokumen:</span>
                            <b style="color:#0f172a"><?= html_escape($searchResult['nomor_dokumen']) ?></b>
                        </div>
                        <div>
                            <span style="color:#64748b;display:block;font-size:11px">Tanggal Dokumen:</span>
                            <b><?= !empty($searchResult['tanggal_dokumen']) ? date('d F Y', strtotime($searchResult['tanggal_dokumen'])) : '-' ?></b>
                        </div>
                        <div>
                            <span style="color:#64748b;display:block;font-size:11px">Tanggal Diterima ULA:</span>
                            <b><?= date('d F Y, H:i', strtotime($searchResult['tanggal_terima'])) ?></b>
                        </div>
                    </div>

                    <h3 style="margin:20px 0 10px;font-size:15px;color:#0f172a">
                        Linimasa Riwayat Perkembangan Surat:
                    </h3>

                    <?php if (empty($timeline)): ?>
                        <div style="background:#f8fafc;border:1px dashed #cbd5e1;padding:18px;border-radius:8px;text-align:center;color:#64748b;font-size:13px">
                            Surat telah tercatat di ULA dan sedang dalam antrean proses administrasi unit kerja terkait.
                        </div>
                    <?php else: ?>
                        <div class="timeline-box">
                            <?php
                            $tipeStyle = [
                                'REGISTRASI' => ['📥', '#64748b'],
                                'DISPOSISI'  => ['📝', '#7c3aed'],
                                'DISTRIBUSI' => ['📤', '#0284c7'],
                                'TERIMA'     => ['✅', '#16a34a'],
                                'UPDATE'     => ['📈', '#2563eb'],
                            ];
                            ?>
                            <?php foreach ($timeline as $idx => $tItem): ?>
                                <?php [$ikon, $warna] = $tipeStyle[$tItem['tipe'] ?? 'UPDATE'] ?? ['📈', '#2563eb']; ?>
                                <div class="timeline-item" style="border-left-color:<?= $warna ?>">
                                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;font-size:12px;color:#64748b;margin-bottom:4px">
                                        <b style="color:#0f172a;font-size:13px">
                                            <?= $idx + 1 ?>. <?= html_escape(tl_waktu((string)$tItem['waktu'])) ?>
                                        </b>
                                        <?php if (!empty($tItem['unit_terkait'])): ?>
                                            <span style="background:#e2e8f0;padding:2px 8px;border-radius:4px;font-size:11px;color:#334155;font-weight:600">
                                                🏛️ <?= html_escape($tItem['unit_terkait']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($tItem['judul'])): ?>
                                        <div style="font-size:13px;font-weight:700;color:<?= $warna ?>">
                                            <?= $ikon ?> <?= html_escape($tItem['judul']) ?>
                                            <?php if (!empty($tItem['status'])): ?>
                                                <span style="font-weight:600;font-size:11px;background:#e0e7ff;color:#3730a3;padding:2px 8px;border-radius:10px;margin-left:6px"><?= html_escape(function_exists('status_text') ? status_text((string)$tItem['status']) : $tItem['status']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    <div style="font-size:13px;color:#1e293b;line-height:1.5;white-space:pre-wrap;margin-top:4px">
                                        <?= html_escape($tItem['catatan']) ?>
                                    </div>
                                    <?php if (!empty($tItem['nama_petugas'])): ?>
                                        <div style="font-size:11px;color:#94a3b8;margin-top:6px">
                                            Dicatat oleh: <?= html_escape($tItem['nama_petugas']) ?> (ULA Ditjen Bangda)
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="security-badge">
                        🔒 <b>Keamanan Informasi:</b> Halaman publik ini hanya menampilkan perkembangan naskah dinas resmi. Dokumen internal, arahan khusus pimpinan, dan naskah rahasia tidak dipublikasikan ke publik.
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div style="background:#fee2e2;border:1px solid #fecaca;color:#991b1b;padding:20px;border-radius:10px;text-align:center">
                <b style="display:block;font-size:15px;margin-bottom:4px">Surat Tidak Ditemukan</b>
                <span style="font-size:13px">
                    Surat dengan kata kunci "<b><?= html_escape($searchQuery) ?></b>" tidak ditemukan pada sistem registrasi ULA SIPAS-BANGDA.
                    Pastikan nomor agenda, nomor dokumen, asal surat, atau kata kunci perihal yang dimasukkan sudah benar.
                </span>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>

<footer style="text-align:center;padding:24px;font-size:12px;color:#64748b">
    SIPAS-BANGDA · Layanan Monitoring Perkembangan Surat Ditjen Bina Pembangunan Daerah · Kementerian Dalam Negeri RI
</footer>

</body>
</html>