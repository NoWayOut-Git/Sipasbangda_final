<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$isOperatorUnit     = (bool)($isOperatorUnit ?? false);
$selectedSkId       = (int)($selectedSkId ?? 0);
$selectedSurat      = $selectedSurat ?? null;
$daftarSuratKeluar  = $daftarSuratKeluar ?? [];
$historiesList      = $historiesList ?? [];
$canManage          = (bool)($canManage ?? true);
?>

<div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
    <div>
        <h1 style="margin:0 0 4px;font-size:22px">Riwayat Keterangan Surat Internal</h1>
        <p style="margin:0;color:#64748b;font-size:13px">
            Catatan perjalanan naskah surat dari waktu ke waktu. Setiap pembaruan tersimpan sebagai linimasa utuh tanpa menghapus catatan sebelumnya.
        </p>
    </div>
    <div>
        <a href="<?= site_url('surat_keluar') ?>" class="btn" style="background:#fff;border:1px solid #cbd5e1;color:#334155">
            📋 Daftar Surat Internal
        </a>
    </div>
</div>

<section class="panel pad" style="margin-bottom:20px">
    <label style="font-weight:700;font-size:14px;color:#0f172a;display:block;margin-bottom:8px">
        Pilih Surat Internal untuk Melihat & Menambah Riwayat:
    </label>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
        <select style="flex:1;min-width:320px;padding:10px;border-radius:7px;border:1px solid #cbd5e1;font-size:13px" onchange="if(this.value) window.location.href='<?= site_url('surat_keluar/riwayat?id=') ?>'+this.value">
            <option value="">-- Pilih Surat Internal berdasarkan Nomor Agenda / Nota Dinas --</option>
            <?php foreach ($daftarSuratKeluar as $skItem): ?>
                <option value="<?= (int)$skItem['id'] ?>" <?= ($selectedSkId === (int)$skItem['id']) ? 'selected' : '' ?>>
                    <?= html_escape($skItem['nomor_agenda'] . ' — ' . $skItem['unit_name'] . ' (ND: ' . $skItem['nomor_nota_dinas'] . ') — ' . mb_strimwidth($skItem['perihal'], 0, 45, '...')) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if ($selectedSkId > 0): ?>
            <a href="<?= site_url('surat_keluar/riwayat') ?>" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569">
                Reset Pilihan
            </a>
        <?php endif; ?>
    </div>
</section>

<?php if ($selectedSurat): ?>
<div style="background:#fff;border:1px solid #bbf7d0;border-left:5px solid #16a34a;border-radius:9px;padding:18px 22px;margin-bottom:22px;box-shadow:0 1px 4px rgba(0,0,0,0.04)">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;margin-bottom:12px">
        <div>
            <span style="font-family:monospace;font-size:14px;font-weight:700;background:#dcfce7;color:#166534;padding:3px 8px;border-radius:4px">
                <?= html_escape($selectedSurat['nomor_agenda'] ?? '') ?>
            </span>
            <span class="status blue" style="margin-left:8px"><?= html_escape(function_exists('status_text') ? status_text($selectedSurat['status'] ?? '') : ($selectedSurat['status'] ?? '')) ?></span>
            <?php if (($selectedSurat['status'] ?? '') === 'DISPOSISI' && !empty($selectedSurat['nomor_disposisi'])): ?>
                <span style="font-family:monospace;font-size:13px;font-weight:700;background:#ede9fe;color:#5b21b6;padding:3px 8px;border-radius:4px;margin-left:8px">
                    No. Disposisi: <?= html_escape($selectedSurat['nomor_disposisi']) ?>
                </span>
            <?php endif; ?>
            <h3 style="margin:8px 0 4px;font-size:16px;color:#0f172a"><?= html_escape($selectedSurat['perihal'] ?? '') ?></h3>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <?php if (($selectedSurat['status'] ?? '') === 'DISPOSISI' && !empty($selectedSurat['nomor_disposisi'])): ?>
                <a href="<?= site_url('cetak_disposisi_internal?id=' . (int)$selectedSurat['id']) ?>" target="_blank" class="btn small" style="background:#7c3aed;color:#fff">
                    🖨️ Cetak Lembar Disposisi
                </a>
            <?php endif; ?>
            <a href="<?= site_url('surat_keluar/edit/' . (int)$selectedSurat['id']) ?>" class="btn small" style="background:#0284c7;color:#fff">
                ✏️ Edit Surat
            </a>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;background:#f8fafc;padding:12px 16px;border-radius:6px;border:1px solid #e2e8f0;font-size:13px">
        <div>
            <span class="muted" style="display:block;font-size:11px">Direktorat Pengirim (Surat Dari):</span>
            <b style="color:#0f172a"><?= html_escape($selectedSurat['nama_unit_pengolah'] ?? '-') ?> (<?= html_escape($selectedSurat['kode_unit_pengolah'] ?? '') ?>)</b>
        </div>
        <div>
            <span class="muted" style="display:block;font-size:11px">Nomor & Tanggal Nota Dinas:</span>
            <b><?= html_escape($selectedSurat['nomor_nota_dinas'] ?? '-') ?></b> (<?= !empty($selectedSurat['tanggal_nota_dinas']) ? date('d/m/Y', strtotime($selectedSurat['tanggal_nota_dinas'])) : date('d/m/Y') ?>)
        </div>
        <div>
            <span class="muted" style="display:block;font-size:11px">Tujuan / Penerima:</span>
            <b><?= html_escape($selectedSurat['tujuan_nama'] ?? '-') ?></b>
        </div>
        <div>
            <span class="muted" style="display:block;font-size:11px">Dokumen Terlampir:</span>
            <?php if (!empty($selectedSurat['file_id'])): ?>
                <a href="<?= site_url('file_download?type=SURAT_KELUAR&id=' . (int)$selectedSurat['file_id']) ?>" target="_blank" style="color:#2563eb;font-weight:600">
                    📄 <?= html_escape(mb_strimwidth($selectedSurat['file_name'] ?? 'Dokumen', 0, 18, '...')) ?>
                </a>
            <?php else: ?>
                <span class="muted">Belum ada file</span>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($canManage): ?>
<section class="panel pad" style="margin-bottom:22px">
    <h2 style="margin-top:0;font-size:16px">+ Tambah Catatan Perkembangan Surat Internal</h2>
    <p class="muted" style="font-size:13px;margin:0 0 14px">
        Setiap keterangan baru yang Anda tulis akan ditambahkan ke linimasa di bawah ini tanpa menghapus catatan sebelumnya.
    </p>

    <form method="post" action="<?= site_url('surat_keluar/store_riwayat') ?>">
        <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
        <input type="hidden" name="surat_keluar_id" value="<?= (int)$selectedSurat['id'] ?>">

        <div class="form-grid">
            <label>Tahap / Kategori Catatan
                <select name="kategori_tahap">
                    <option value="Diperiksa">Diperiksa</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dikembalikan">Dikembalikan</option>
                </select>
            </label>

            <label>Perbarui Status Surat (Opsional)
                <select name="status_terkini">
                    <option value="">-- Pertahankan Status Saat Ini (<?= html_escape(function_exists('status_text') ? status_text($selectedSurat['status'] ?? '') : ($selectedSurat['status'] ?? '')) ?>) --</option>
                    <?php 
                    $skOptions = function_exists('sk_status_options') ? sk_status_options($selectedSurat['status'] ?? '') : [];
                    foreach ($skOptions as $st): 
                    ?>
                        <option value="<?= $st ?>"><?= html_escape(function_exists('status_text') ? status_text($st) : $st) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="wide">Catatan Perkembangan Surat *
                <textarea name="catatan_perkembangan" rows="3" required placeholder="Contoh: Dokumen telah diperiksa dan diteruskan kepada bagian terkait / Menunggu kelengkapan dokumen pendukung..."></textarea>
            </label>
        </div>

        <p style="margin-top:14px">
            <button type="submit" class="btn primary" style="padding:10px 20px">
                💾 Simpan Catatan Perkembangan
            </button>
        </p>
    </form>
</section>
<?php endif; ?>

<section class="panel pad">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;border-bottom:1px solid #e2e8f0;padding-bottom:12px">
        <div>
            <h2 style="margin:0 0 2px;font-size:17px">Linimasa Riwayat Surat Internal</h2>
            <div style="font-size:12px;color:#64748b">
                Nomor Agenda: <b><?= html_escape($selectedSurat['nomor_agenda'] ?? '') ?></b> · Direktorat: <b><?= html_escape($selectedSurat['nama_unit_pengolah'] ?? '') ?></b>
            </div>
        </div>
        <span class="muted" style="font-size:12px">
            Total Riwayat: <b><?= count($historiesList) ?></b> catatan
        </span>
    </div>

    <?php if (empty($historiesList)): ?>
        <p class="muted" style="text-align:center;padding:24px 0">Belum ada riwayat perkembangan tercatat untuk surat ini.</p>
    <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:16px">
            <?php foreach ($historiesList as $idx => $h): ?>
                <div style="background:#fff;border:1px solid #cbd5e1;border-left:4px solid #16a34a;border-radius:8px;padding:16px;box-shadow:0 1px 3px rgba(0,0,0,0.03);position:relative">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:6px">
                        <b style="font-size:13px;color:#0f172a">
                            <?= $idx + 1 ?>. <?= !empty($h['created_at']) ? date('d F Y – H:i', strtotime($h['created_at'])) : '-' ?>
                        </b>
                        <span style="font-size:11px;color:#64748b;background:#f1f5f9;padding:3px 8px;border-radius:4px;border:1px solid #e2e8f0">
                            👤 Petugas: <b><?= html_escape($h['nama_petugas'] ?? 'Petugas') ?></b>
                        </span>
                    </div>

                    <div style="font-size:13px;color:#1e293b;line-height:1.5;white-space:pre-wrap;background:#f8fafc;padding:10px 14px;border-radius:6px;border:1px solid #f1f5f9;margin-top:6px">
                        <?= html_escape($h['keterangan'] ?? '') ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php else: ?>
    <div style="background:#fff;border:1px solid #cbd5e1;border-radius:8px;padding:36px;text-align:center;color:#64748b">
        <span style="font-size:32px;display:block;margin-bottom:8px">💬</span>
        <h3 style="margin:0 0 6px;color:#0f172a">Pilih Surat Internal</h3>
        <p style="margin:0 0 16px;font-size:13px">Silakan pilih surat internal pada dropdown di atas atau klik tombol <b>Riwayat</b> pada halaman Daftar Surat Internal.</p>
        <a href="<?= site_url('surat_keluar') ?>" class="btn primary">Buka Daftar Surat Internal</a>
    </div>
<?php endif; ?>