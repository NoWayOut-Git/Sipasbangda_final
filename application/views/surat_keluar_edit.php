<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$surat            = $surat ?? [];
$isOperatorUnit   = (bool)($isOperatorUnit ?? false);
$masterDirektorat = $masterDirektorat ?? [];
?>

<div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
    <div>
        <h1 style="margin:0 0 4px;font-size:22px">Edit Surat Internal: <?= html_escape($surat['nomor_agenda'] ?? '') ?></h1>
        <p style="margin:0;color:#64748b;font-size:13px">
            Perbarui data Nota Dinas atau naskah surat internal yang telah diregistrasi.
        </p>
    </div>
    <div>
        <a href="<?= site_url('surat_keluar') ?>" class="btn" style="background:#fff;border:1px solid #cbd5e1;color:#334155">
            ← Kembali ke Daftar Surat Internal
        </a>
    </div>
</div>

<section class="panel pad">
    <form method="post" action="<?= site_url('surat_keluar/update/' . (int)($surat['id'] ?? 0)) ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">

        <div class="form-grid">
            <label>Nomor Agenda (Terkunci oleh Sistem)
                <input value="<?= html_escape($surat['nomor_agenda'] ?? '') ?>" disabled style="background:#f1f5f9;font-family:monospace;font-weight:700;color:#1e40af">
            </label>

            <label>Surat Dari (Direktorat Eselon II) *
                <?php if ($isOperatorUnit): ?>
                    <input type="hidden" name="unit_pengolah_id" value="<?= function_exists('user_unit_id') ? user_unit_id() : '' ?>">
                    <input value="<?= html_escape(($surat['nama_unit_pengolah'] ?? '-') . ' (' . ($surat['kode_unit_pengolah'] ?? '') . ')') ?>" disabled style="background:#f1f5f9">
                <?php else: ?>
                    <select name="unit_pengolah_id" required>
                        <?php foreach ($masterDirektorat as $dir): ?>
                            <option value="<?= $dir['id'] ?>" <?= ((int)($surat['unit_pengolah_id'] ?? 0) === (int)$dir['id']) ? 'selected' : '' ?>>
                                <?= html_escape($dir['unit_name']) ?> (<?= html_escape($dir['unit_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </label>

            <label>Nomor Nota Dinas *
                <input name="nomor_nota_dinas" required maxlength="180" value="<?= html_escape($surat['nomor_nota_dinas'] ?? '') ?>">
            </label>

            <label>Tanggal Nota Dinas *
                <input type="date" name="tanggal_nota_dinas" required value="<?= html_escape(!empty($surat['tanggal_nota_dinas']) ? date('Y-m-d', strtotime($surat['tanggal_nota_dinas'])) : date('Y-m-d')) ?>">
            </label>

            <label class="wide">Perihal Surat Internal *
                <input name="perihal" required maxlength="500" value="<?= html_escape($surat['perihal'] ?? '') ?>">
            </label>

            <label>Tujuan / Penerima Surat
                <input name="tujuan_nama" value="<?= html_escape($surat['tujuan_nama'] ?? '') ?>">
            </label>

            <label>Status Naskah
                <?php if ($isOperatorUnit): ?>
                    <input type="hidden" name="status" value="<?= html_escape($surat['status'] ?? '') ?>">
                    <input value="<?= html_escape(function_exists('status_text') ? status_text($surat['status'] ?? '') : ($surat['status'] ?? '')) ?>" disabled style="background:#f1f5f9;font-weight:600">
                <?php else: ?>
                    <select name="status">
                        <?php 
                        $statusOptions = function_exists('sk_status_options') ? sk_status_options($surat['status'] ?? '') : [];
                        foreach ($statusOptions as $st): 
                        ?>
                            <option value="<?= $st ?>" <?= (($surat['status'] ?? '') === $st) ? 'selected' : '' ?>>
                                <?= html_escape(function_exists('status_text') ? status_text($st) : $st) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </label>

            <label>Nomor Surat Resmi (Jika Sudah Terbit)
                <input name="nomor_surat" value="<?= html_escape($surat['nomor_surat'] ?? '') ?>" placeholder="Contoh: 100.2.1/4321/Bangda">
            </label>

            <label>Tanggal Surat Resmi
                <input type="date" name="tanggal_surat" value="<?= !empty($surat['tanggal_surat']) ? html_escape(date('Y-m-d', strtotime($surat['tanggal_surat']))) : '' ?>">
            </label>

            <label class="wide">Alasan / Catatan Perubahan (Akan masuk ke Riwayat)
                <textarea name="catatan_perubahan" rows="2" placeholder="Tuliskan catatan perbaikan data yang dilakukan..."></textarea>
            </label>

            <label class="wide" style="background:#f8fafc;border:1px dashed #cbd5e1;padding:16px;border-radius:8px">
                <b style="color:#1e293b;display:block;margin-bottom:4px">📎 Dokumen Nota Dinas / Naskah Surat Terlampir</b>
                <?php if (!empty($surat['file_id'])): ?>
                    <div style="margin-bottom:8px;font-size:12px;color:#0284c7">
                        Berkas saat ini: <b><?= html_escape($surat['file_name'] ?? '') ?></b> 
                        (<a href="<?= site_url('file_download?type=SURAT_KELUAR&id=' . (int)$surat['file_id']) ?>" target="_blank">Unduh / Pratinjau Dokumen</a>)
                    </div>
                <?php endif; ?>
                <input type="file" name="dokumen_nd" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <div class="field-hint">Pilih berkas baru hanya jika ingin mengganti dokumen yang tersimpan.</div>
            </label>
        </div>

        <div style="margin-top:20px;display:flex;gap:10px;align-items:center;padding-top:16px;border-top:1px solid #e2e8f0">
            <button type="submit" class="btn primary" style="padding:10px 22px">
                Simpan Perubahan
            </button>
            <a href="<?= site_url('surat_keluar') ?>" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569">
                Batal
            </a>
        </div>
    </form>
</section>