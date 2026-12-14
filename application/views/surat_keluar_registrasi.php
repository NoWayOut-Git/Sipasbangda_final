<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$isOperatorUnit   = (bool)($isOperatorUnit ?? false);
$masterDirektorat = $masterDirektorat ?? [];
$statusOptions    = $statusOptions ?? [];
$userUnitId       = (int)($userUnitId ?? 0);
$flashSuccess     = $flashSuccess ?? '';
$flashError       = $flashError ?? '';
?>

<style>
    .sk-reg-page {
        --sk-surface: #ffffff;
        --sk-border: #e2e8f0;
        --sk-text: #0f172a;
        --sk-muted: #64748b;
        --sk-navy: #0f2744;
        --sk-blue: #1d4ed8;
        color: var(--sk-text);
    }

    .sk-reg-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 18px;
    }

    .sk-reg-title {
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--sk-navy);
    }

    .sk-reg-subtitle {
        margin: 0;
        color: var(--sk-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .sk-reg-page .panel.pad {
        background: var(--sk-surface);
        border: 1px solid var(--sk-border);
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    }

    .sk-reg-alert {
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 16px;
        border: 1px solid;
    }

    .sk-reg-alert.success {
        background: #dcfce7;
        color: #166534;
        border-color: #86efac;
    }

    .sk-reg-alert.error {
        background: #fee2e2;
        color: #991b1b;
        border-color: #fca5a5;
    }

    .sk-reg-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .sk-reg-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .sk-reg-field.full {
        grid-column: 1 / -1;
    }

    .sk-reg-field label {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
    }

    .sk-reg-field label .req {
        color: #dc2626;
    }

    .sk-reg-field input[type="text"],
    .sk-reg-field input[type="date"],
    .sk-reg-field select,
    .sk-reg-field textarea {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #ffffff;
        color: var(--sk-text);
        font-size: 13px;
        font-family: inherit;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
        box-sizing: border-box;
    }

    .sk-reg-field input[type="text"],
    .sk-reg-field input[type="date"],
    .sk-reg-field select {
        height: 40px;
    }

    .sk-reg-field textarea {
        resize: vertical;
        min-height: 84px;
    }

    .sk-reg-field input:focus,
    .sk-reg-field select:focus,
    .sk-reg-field textarea:focus {
        outline: none;
        border-color: var(--sk-blue);
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
    }

    .sk-reg-field input[type="file"] {
        padding: 8px 10px;
        border: 1px dashed #94a3b8;
        border-radius: 9px;
        background: #f8fafc;
        font-size: 13px;
        color: #334155;
    }

    .sk-reg-hint {
        font-size: 11px;
        color: var(--sk-muted);
    }

    .sk-reg-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 22px;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
    }

    .sk-reg-page .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border: none;
        border-radius: 9px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: transform 0.12s ease, filter 0.15s ease;
    }

    .sk-reg-page .btn:active {
        transform: scale(0.98);
    }

    .sk-reg-page .btn.primary {
        background: linear-gradient(135deg, var(--sk-navy) 0%, var(--sk-blue) 100%);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18);
    }

    .sk-reg-page .btn.primary:hover {
        filter: brightness(1.06);
    }

    .sk-reg-page .btn.secondary {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .sk-reg-page .btn.ghost {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    @media (max-width: 640px) {
        .sk-reg-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="sk-reg-page">
    <div class="sk-reg-header">
        <div>
            <h1 class="sk-reg-title">Registrasi Surat Internal Baru</h1>
            <p class="sk-reg-subtitle">
                Pencatatan naskah dinas internal dan Nota Dinas dari Direktorat Eselon II Ditjen Bina Pembangunan Daerah.
            </p>
        </div>
        <div>
            <a href="<?= site_url('surat_keluar') ?>" class="btn ghost">
                ← Kembali ke Daftar
            </a>
        </div>
    </div>

    <?php if ($flashSuccess !== ''): ?>
        <div class="sk-reg-alert success"><?= html_escape($flashSuccess) ?></div>
    <?php endif; ?>

    <?php if ($flashError !== ''): ?>
        <div class="sk-reg-alert error"><?= html_escape($flashError) ?></div>
    <?php endif; ?>

    <section class="panel pad">
        <form method="post" action="<?= site_url('surat_keluar/store') ?>" enctype="multipart/form-data">
            <?php if ($this->security->get_csrf_token_name()): ?>
                <input type="hidden" name="<?= html_escape($this->security->get_csrf_token_name()) ?>" value="<?= html_escape($this->security->get_csrf_hash()) ?>">
            <?php endif; ?>

            <div class="sk-reg-grid">
                <div class="sk-reg-field">
                    <label for="unit_pengolah_id">Direktorat / Unit Pengirim <span class="req">*</span></label>
                    <select id="unit_pengolah_id" name="unit_pengolah_id" required>
                        <option value="">-- Pilih Direktorat Eselon II --</option>
                        <?php foreach ($masterDirektorat as $dir): 
                            $dirId = (int)$dir['id'];
                        ?>
                            <option value="<?= $dirId ?>" <?= ($userUnitId > 0 && $userUnitId === $dirId) ? 'selected' : '' ?>>
                                <?= html_escape($dir['unit_name']) ?> (<?= html_escape($dir['unit_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="sk-reg-field">
                    <label for="status">Status Awal Naskah</label>
                    <select id="status" name="status">
                        <?php foreach ($statusOptions as $st): ?>
                            <option value="<?= html_escape($st) ?>">
                                <?= html_escape(function_exists('status_text') ? status_text($st) : $st) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="sk-reg-field">
                    <label for="nomor_nota_dinas">Nomor Nota Dinas <span class="req">*</span></label>
                    <input type="text" id="nomor_nota_dinas" name="nomor_nota_dinas" placeholder="Contoh: 000.1.2/123/Bangda" required>
                </div>

                <div class="sk-reg-field">
                    <label for="tanggal_nota_dinas">Tanggal Nota Dinas <span class="req">*</span></label>
                    <input type="date" id="tanggal_nota_dinas" name="tanggal_nota_dinas" value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="sk-reg-field full">
                    <label for="tujuan_nama">Tujuan Surat</label>
                    <input type="text" id="tujuan_nama" name="tujuan_nama" placeholder="Contoh: Sekretaris Ditjen Bina Pembangunan Daerah / Direktur Jenderal">
                </div>

                <div class="sk-reg-field full">
                    <label for="perihal">Hal / Perihal <span class="req">*</span></label>
                    <textarea id="perihal" name="perihal" rows="3" placeholder="Tuliskan perihal lengkap nota dinas atau surat internal" required></textarea>
                </div>

                <div class="sk-reg-field full">
                    <label for="keterangan">Keterangan / Catatan Tambahan</label>
                    <textarea id="keterangan" name="keterangan" rows="2" placeholder="Catatan disposisi awal atau informasi pendukung (opsional)"></textarea>
                </div>

                <div class="sk-reg-field full">
                    <label for="dokumen_nd">Lampiran Dokumen Nota Dinas (Opsional)</label>
                    <input type="file" id="dokumen_nd" name="dokumen_nd" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <span class="sk-reg-hint">Format yang didukung: PDF, DOC, DOCX, JPG, PNG (Maksimal 25 MB).</span>
                </div>
            </div>

            <div class="sk-reg-actions">
                <a href="<?= site_url('surat_keluar') ?>" class="btn ghost">Batal</a>
                <button type="submit" name="submit_action" value="save_and_new" class="btn secondary">
                    Simpan &amp; Tambah Lagi
                </button>
                <button type="submit" name="submit_action" value="save" class="btn primary">
                    💾 Simpan Registrasi
                </button>
            </div>
        </form>
    </section>
</div>