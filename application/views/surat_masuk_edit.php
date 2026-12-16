<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$surat = $surat ?? [];
?>

<style>
.sm-edit-page {
    --sm-surface: #ffffff;
    --sm-border: #e2e8f0;
    --sm-text: #0f172a;
    --sm-muted: #64748b;
    --sm-navy: #0f2744;
    --sm-blue: #1d4ed8;
    color: var(--sm-text);
}

.sm-edit-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 14px;
}

.sm-edit-page .panel.pad {
    background: var(--sm-surface);
    border: 1px solid var(--sm-border);
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
}

.sm-edit-page .form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.sm-edit-page .form-grid>label {
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #334155;
    min-width: 0;
}

.sm-edit-page .form-grid>label.wide {
    grid-column: 1 / -1;
}

.sm-edit-page input[type="text"],
.sm-edit-page input:not([type]),
.sm-edit-page input[type="date"],
.sm-edit-page select,
.sm-edit-page textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    background: #ffffff;
    color: var(--sm-text);
    font-size: 13px;
    font-family: inherit;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.sm-edit-page input[type="text"],
.sm-edit-page input:not([type]),
.sm-edit-page input[type="date"],
.sm-edit-page select {
    height: 38px;
    padding: 0 12px;
}

.sm-edit-page textarea {
    padding: 10px 12px;
    resize: vertical;
    line-height: 1.5;
}

.sm-edit-page input:focus,
.sm-edit-page select:focus,
.sm-edit-page textarea:focus {
    outline: none;
    border-color: var(--sm-blue);
    box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
}

.sm-edit-page input[disabled] {
    opacity: 1;
    cursor: not-allowed;
}

.sm-edit-page input[type="file"] {
    font-size: 12px;
    color: #334155;
    margin-top: 4px;
}

.sm-edit-page .field-hint {
    margin-top: 4px;
    font-size: 11px;
    font-weight: 400;
    color: var(--sm-muted);
}

.sm-edit-page .btn {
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
    transition: transform 0.12s ease, filter 0.15s ease;
}

.sm-edit-page .btn:active {
    transform: scale(0.98);
}

.sm-edit-page .btn.primary {
    background: linear-gradient(135deg, var(--sm-navy) 0%, var(--sm-blue) 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18);
}

.sm-edit-page .btn.primary:hover {
    filter: brightness(1.06);
}

@media (max-width: 768px) {
    .sm-edit-page .form-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="sm-edit-page">
    <div class="sm-edit-header">
        <div>
            <h1 style="margin:0 0 4px;font-size:22px">Edit Surat Eksternal:
                <?= html_escape($surat['nomor_agenda'] ?? '') ?></h1>
            <p style="margin:0;color:#64748b;font-size:13px">
                Perbaiki data registrasi atau unggah ulang naskah surat fisik yang telah dipindai.
            </p>
        </div>
        <div>
            <a href="<?= site_url('surat_masuk') ?>" class="btn"
                style="background:#fff;border:1px solid #cbd5e1;color:#334155">
                ← Kembali ke Daftar Surat Eksternal
            </a>
        </div>
    </div>

    <section class="panel pad">
        <form method="post" action="<?= site_url('surat_masuk/update/' . (int)($surat['id'] ?? 0)) ?>"
            enctype="multipart/form-data">
            <input type="hidden" name="csrf_token"
                value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">

            <div class="form-grid">
                <label>Nomor Agenda (Dibuat otomatis oleh sistem)
                    <input value="<?= html_escape($surat['nomor_agenda'] ?? '') ?>" disabled
                        style="background:#f1f5f9;font-family:monospace;font-weight:700;color:#1e40af">
                </label>

                <label>Sifat Surat
                    <select name="sifat_surat">
                        <?php 
                        $sifat = $surat['sifat_surat'] ?? 'BIASA';
                        foreach (['BIASA', 'PENTING', 'RAHASIA', 'SANGAT_RAHASIA'] as $opt): 
                        ?>
                        <option value="<?= $opt ?>" <?= $sifat === $opt ? 'selected' : '' ?>>
                            <?= ucwords(strtolower(str_replace('_', ' ', $opt))) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>Pimpinan Pemberi Arahan
                    <select name="pimpinan_pemberi_arahan" id="pimpinanPemberi">
                        <?php $pimp = $surat['pimpinan_pemberi_arahan'] ?? ''; ?>
                        <option value="" <?= $pimp === '' ? 'selected' : '' ?>>— Belum ditentukan —</option>
                        <option value="DIRJEN" <?= $pimp === 'DIRJEN' ? 'selected' : '' ?>>Direktur Jenderal (Dirjen)
                        </option>
                        <option value="SESDITJEN" <?= $pimp === 'SESDITJEN' ? 'selected' : '' ?>>Sekretaris Ditjen
                            (Sesditjen)</option>
                        <option value="KASUBBAG_TUPIM" <?= $pimp === 'KASUBBAG_TUPIM' ? 'selected' : '' ?>>Kasubbag Tata
                            Usaha Pimpinan</option>
                    </select>
                </label>

                <label>Nomor Agenda Sesditjen (Otomatis)
                    <input
                        value="<?= html_escape((($surat['nomor_agenda_sesditjen'] ?? '') !== '') ? $surat['nomor_agenda_sesditjen'] : 'Dibuat otomatis bila pimpinan = Sesditjen') ?>"
                        disabled style="background:#f1f5f9;font-family:monospace;font-weight:700;color:#1e40af">
                </label>

                <label>Surat Dari (Instansi / Pengirim) *
                    <input name="surat_dari" required maxlength="200"
                        value="<?= html_escape($surat['asal_nama'] ?? '') ?>">
                </label>

                <label>Nomor Surat (Nomor pada Surat Asli) *
                    <input name="nomor_surat" required maxlength="180"
                        value="<?= html_escape($surat['nomor_surat'] ?? '') ?>">
                </label>

                <label>Tanggal Surat *
                    <input type="date" name="tanggal_surat" required
                        value="<?= html_escape(!empty($surat['tanggal_surat']) ? date('Y-m-d', strtotime($surat['tanggal_surat'])) : date('Y-m-d')) ?>">
                </label>

                <label>Tanggal Diterima di ULA *
                    <input type="date" name="tanggal_terima" required
                        value="<?= html_escape(!empty($surat['tanggal_terima']) ? date('Y-m-d', strtotime($surat['tanggal_terima'])) : date('Y-m-d')) ?>">
                </label>

                <label class="wide">Perihal Surat *
                    <textarea name="perihal" rows="2" required><?= html_escape($surat['perihal'] ?? '') ?></textarea>
                </label>

                <label class="wide" style="background:#fefce8;border:1px solid #fde047;padding:14px;border-radius:8px">
                    <b style="color:#854d0e;display:block;margin-bottom:4px">🏛️ Arahan Menteri</b>
                    <textarea name="arahan_menteri"
                        rows="2"><?= html_escape($surat['arahan_menteri'] ?? '') ?></textarea>
                </label>

                <label class="wide" style="background:#f0fdf4;border:1px solid #bbf7d0;padding:14px;border-radius:8px">
                    <b style="color:#166534;display:block;margin-bottom:4px">🏛️ Arahan Sekjen / Wamen</b>
                    <textarea name="arahan_sekjen_wamen"
                        rows="2"><?= html_escape($surat['arahan_sekjen_wamen'] ?? '') ?></textarea>
                </label>

                <label class="wide" style="background:#f8fafc;border:1px dashed #cbd5e1;padding:16px;border-radius:8px">
                    <b style="color:#1e293b;display:block;margin-bottom:4px">📎 Berkas Hasil Pemindaian Surat (PDF)</b>
                    <?php if (!empty($surat['file_id'])): ?>
                    <div style="margin-bottom:8px;font-size:12px;color:#0284c7">
                        Berkas saat ini: <b><?= html_escape($surat['file_name'] ?? '') ?></b>
                        (<a href="<?= site_url('file_download?type=SURAT_MASUK&id=' . (int)$surat['file_id']) ?>"
                            target="_blank">Unduh / Buka File</a>)
                    </div>
                    <?php endif; ?>
                    <input type="file" name="dokumen_surat" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <div class="field-hint">Pilih file baru hanya jika ingin mengganti berkas yang sudah ada.</div>
                </label>
            </div>

            <div
                style="margin-top:20px;display:flex;gap:10px;align-items:center;padding-top:16px;border-top:1px solid #e2e8f0">
                <button type="submit" class="btn primary" style="padding:10px 22px">
                    Simpan Perubahan
                </button>
                <a href="<?= site_url('surat_masuk') ?>" class="btn"
                    style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569">
                    Batal
                </a>
            </div>
        </form>
    </section>
</div>