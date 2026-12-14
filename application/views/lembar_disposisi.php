<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php  
$selectedSmId      = (int) ($selectedSmId ?? 0);
$selectedSurat     =$selectedSurat ?? null;
$canManage         = (bool) ($canManage ?? true);
$checkOptionsSes   =$checkOptionsSes ?? [];
$direktorat        =$direktorat ?? [];
$tujuanPerPemberi  =$tujuanPerPemberi ?? [];
$unitsEselon2      =$unitsEselon2 ?? [];
$daftarSuratMasuk  =$daftarSuratMasuk ?? [];
$existingDisposisi =$existingDisposisi ?? [];
$uploadedDispFiles =$uploadedDispFiles ?? [];

$renderStatusText = static function (?string $st): string {
    if (function_exists('status_text')) {
        return (string) status_text($st);
    }
    return ucwords(strtolower(str_replace('_', ' ', (string) $st)));
};
?>

<style>
    .ld-wrap {
        --ld-surface: #ffffff;
        --ld-border: #e2e8f0;
        --ld-text: #0f172a;
        --ld-muted: #64748b;
        --ld-navy: #0f2744;
        --ld-blue: #1d4ed8;
        color: var(--ld-text);
    }

    .ld-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 18px;
    }

    .ld-head h1 {
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--ld-navy);
    }

    .ld-head p {
        margin: 0;
        color: var(--ld-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .ld-wrap .panel.pad {
        background: var(--ld-surface);
        border: 1px solid var(--ld-border);
        border-radius: 14px;
        padding: 20px 22px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    }

    .ld-wrap .panel.pad h2 {
        font-size: 16px;
        font-weight: 700;
        color: var(--ld-navy);
        letter-spacing: -0.01em;
    }

    .ld-wrap .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 18px;
    }

    .ld-wrap .form-grid > .wide {
        grid-column: 1 / -1;
    }

    .ld-wrap label {
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
    }

    .ld-wrap input[type="text"],
    .ld-wrap input:not([type]),
    .ld-wrap input[type="date"],
    .ld-wrap select,
    .ld-wrap textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #ffffff;
        color: var(--ld-text);
        font-family: inherit;
        font-size: 13px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .ld-wrap textarea {
        resize: vertical;
        line-height: 1.5;
    }

    .ld-wrap input:focus,
    .ld-wrap select:focus,
    .ld-wrap textarea:focus {
        outline: none;
        border-color: var(--ld-blue);
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
    }

    .ld-wrap .field-hint {
        font-size: 12px;
        color: var(--ld-muted);
        line-height: 1.45;
    }

    .ld-wrap .btn {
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

    .ld-wrap .btn:active {
        transform: scale(0.98);
    }

    .ld-wrap .btn.primary {
        background: linear-gradient(135deg, var(--ld-navy) 0%, var(--ld-blue) 100%);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18);
    }

    .ld-wrap .btn.primary:hover {
        filter: brightness(1.06);
    }

    .ld-wrap .btn.small {
        padding: 6px 10px;
        font-size: 12px;
        border-radius: 7px;
    }

    .ld-wrap .status.blue {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }

    .ld-surat-box {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #cbd5e1;
        border-left: 5px solid var(--ld-blue);
        border-radius: 14px;
        padding: 20px 22px;
        margin-bottom: 22px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    }

    .ld-history-card {
        background: #ffffff;
        border: 1px solid var(--ld-border);
        border-radius: 11px;
        padding: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        transition: border-color 0.15s ease;
    }

    .ld-history-card:hover {
        border-color: #93c5fd;
    }

    .ld-wrap .unit-card {
        transition: border-color 0.14s ease, background-color 0.14s ease, box-shadow 0.14s ease;
    }

    .ld-wrap .unit-card:hover {
        border-color: #93c5fd !important;
        background: #eff6ff !important;
        box-shadow: 0 2px 8px rgba(29, 78, 216, 0.06);
    }

    .ld-wrap input[type="checkbox"] {
        accent-color: var(--ld-blue);
        cursor: pointer;
    }

    .ld-wrap .muted {
        color: var(--ld-muted);
    }

    @media (max-width: 768px) {
        .ld-wrap .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="ld-wrap">
    <div class="ld-head">
        <div>
            <h1>Lembar Disposisi Surat Eksternal</h1>
            <p>
                Pencatatan instruksi pimpinan, distribusi ke unit pengolah Eselon I/II, pratinjau data registrasi, dan cetak lembar disposisi kedinasan.
            </p>
        </div>
        <?php if ($selectedSmId > 0): ?>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="<?= site_url('cetak_disposisi?id=' . $selectedSmId) ?>" target="_blank" class="btn" style="background:#16a34a;color:#fff">
                    🖨️ Cetak Lembar Disposisi
                </a>
                <a href="<?= site_url('surat_masuk') ?>" class="btn" style="background:#fff;border:1px solid #cbd5e1;color:#334155">
                    📋 Daftar Surat Eksternal
                </a>
            </div>
        <?php endif; ?>
    </div>

    <section class="panel pad" style="margin-bottom:20px">
        <label style="font-weight:700;font-size:14px;color:#0f172a;display:block;margin-bottom:8px">
            Pilih Surat Eksternal yang Didisposisikan:
        </label>
        <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
            <select id="pilihSuratSelect" style="flex:1;min-width:320px;padding:10px;border-radius:9px;border:1px solid #cbd5e1;font-size:13px" onchange="if(this.value) window.location.href='<?= site_url('lembar_disposisi?surat_masuk_id=') ?>'+this.value">
                <option value="">-- Pilih Surat Eksternal untuk Mengisi / Melihat Lembar Disposisi --</option>
                <?php foreach ($daftarSuratMasuk as$smItem): ?>
                    <option value="<?= $smItem['id'] ?>" <?= ($selectedSmId === (int)$smItem['id']) ? 'selected' : '' ?>>
                        <?= html_escape($smItem['nomor_agenda'] . ' — ' .$smItem['asal_nama'] . ' — ' . $smItem['nomor_surat'] . ' (' . mb_strimwidth($smItem['perihal'], 0, 45, '...') . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($selectedSmId > 0): ?>
                <a href="<?= site_url('lembar_disposisi') ?>" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569">
                    Reset Pilihan
                </a>
            <?php endif; ?>
        </div>
    </section>

    <?php if ($selectedSurat): ?>
    <div class="ld-surat-box">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;margin-bottom:12px">
            <div>
                <span style="font-family:monospace;font-size:14px;font-weight:700;background:#dbeafe;color:#1e40af;padding:3px 9px;border-radius:6px">
                    <?= html_escape($selectedSurat['nomor_agenda'] ?? '') ?>
                </span>
                <span class="status blue" style="margin-left:8px"><?= html_escape($renderStatusText($selectedSurat['status'] ?? '')) ?></span>
                <h3 style="margin:8px 0 4px;font-size:16px;color:#0f172a"><?= html_escape($selectedSurat['perihal'] ?? '') ?></h3>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a href="<?= site_url('cetak_disposisi?id=' . $selectedSurat['id']) ?>" target="_blank" class="btn small" style="background:#2563eb;color:#fff"
                   title="Format lembar mengikuti Pimpinan Pemberi Arahan pada registrasi surat (Dirjen / Sesditjen / Kasubbag TU Pimpinan)">
                    🖨️ Cetak Lembar Disposisi
                </a>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;background:#f8fafc;padding:12px 16px;border-radius:10px;border:1px solid #e2e8f0;font-size:13px">
            <div>
                <span class="muted" style="display:block;font-size:11px">Surat Dari (Pengirim):</span>
                <b style="color:#0f172a"><?= html_escape($selectedSurat['asal_nama'] ?? '') ?></b>
            </div>
            <div>
                <span class="muted" style="display:block;font-size:11px">Nomor Surat Asli:</span>
                <b style="color:#0f172a"><?= html_escape($selectedSurat['nomor_surat'] ?? '') ?></b>
            </div>
            <div>
                <span class="muted" style="display:block;font-size:11px">Tanggal Surat:</span>
                <b><?= !empty($selectedSurat['tanggal_surat']) ? date('d F Y', strtotime($selectedSurat['tanggal_surat'])) : '-' ?></b>
            </div>
            <div>
                <span class="muted" style="display:block;font-size:11px">Tanggal Diterima ULA:</span>
                <b><?= !empty($selectedSurat['tanggal_terima']) ? date('d F Y', strtotime($selectedSurat['tanggal_terima'])) : '-' ?></b>
            </div>
        </div>

        <?php if (!empty($selectedSurat['arahan_menteri']) || !empty($selectedSurat['arahan_sekjen_wamen'])): ?>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:10px;margin-top:12px">
                <?php if (!empty($selectedSurat['arahan_menteri'])): ?>
                    <div style="background:#fefce8;color:#854d0e;padding:9px 12px;border-radius:8px;font-size:12px;border:1px solid #fef08a">
                        <b>🏛️ Arahan Menteri:</b> <?= html_escape($selectedSurat['arahan_menteri']) ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($selectedSurat['arahan_sekjen_wamen'])): ?>
                    <div style="background:#f0fdf4;color:#166534;padding:9px 12px;border-radius:8px;font-size:12px;border:1px solid #bbf7d0">
                        <b>🏛️ Arahan Sekjen / Wamen:</b> <?= html_escape($selectedSurat['arahan_sekjen_wamen']) ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($selectedSmId > 0 && !empty($existingDisposisi)): ?>
    <section class="panel pad" style="margin-bottom:22px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <div>
                <h2 style="margin:0 0 2px;font-size:16px">Lembar Disposisi yang Sudah Tercatat (<?= count($existingDisposisi) ?>)</h2>
                <p class="muted" style="margin:0;font-size:12px">Riwayat arahan pimpinan yang telah disimpan untuk surat ini.</p>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:12px">
            <?php foreach ($existingDisposisi as$ed): ?>
                <div class="ld-history-card">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:8px;margin-bottom:8px">
                        <div>
                            <span style="font-size:11px;font-weight:700;padding:2px 9px;border-radius:12px;background:#dbeafe;color:#1e40af">
                                <?= html_escape($ed['tingkat_pemberi_arahan'] ?? '') ?>
                            </span>
                            <b style="font-size:14px;color:#0f172a;margin-left:6px"><?= html_escape($ed['nama_pemberi_arahan'] ?? '') ?></b>
                            <?php if (!empty($ed['nomor_agenda_sesditjen'])): ?>
                                <span style="font-size:11px;font-weight:700;padding:2px 9px;border-radius:12px;background:#dcfce7;color:#166534;margin-left:6px">
                                    No. Agenda Sesditjen: <?= html_escape($ed['nomor_agenda_sesditjen']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div style="font-size:12px;color:#64748b">
                            📅 <?= !empty($ed['tanggal_disposisi']) ? date('d M Y, H:i', strtotime($ed['tanggal_disposisi'])) : '-' ?>
                        </div>
                    </div>

                    <div style="background:#f8fafc;border-left:3px solid #2563eb;padding:10px 14px;border-radius:6px;margin-bottom:10px">
                        <b style="font-size:12px;color:#475569;display:block;margin-bottom:4px">Isi Arahan &amp; Instruksi:</b>
                        <div style="font-size:13px;color:#1e293b;white-space:pre-wrap;line-height:1.5"><?= html_escape($ed['instruksi'] ?? '') ?></div>
                    </div>

                    <div style="font-size:12px;color:#475569">
                        <b>Diteruskan Kepada:</b>
                        <?php foreach ($ed['targets'] ?? [] as$tgt): ?>
                            <span style="display:inline-block;background:#e2e8f0;padding:2px 8px;border-radius:5px;font-weight:600;margin:2px 4px;font-size:11px">
                                <?= html_escape($tgt['unit_name'] ?? '') ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($canManage): ?>
    <section class="panel pad">
        <h2 style="margin-top:0">
            <?= $selectedSurat ? 'Input Lembar Disposisi: ' . html_escape($selectedSurat['nomor_agenda']) : 'Input Lembar Disposisi Pimpinan' ?>
        </h2>
        <p class="muted" style="font-size:13px;margin:0 0 16px">
            Catat tanggal disposisi, arahan pimpinan, pilih unit tujuan penerima disposisi, petunjuk tindak lanjut, dan unggah berkas disposisi bertanda tangan.
        </p>

        <form method="post" action="<?= site_url('lembar_disposisi/store') ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">

            <?php if (!$selectedSurat): ?>
                <div style="margin-bottom:16px">
                    <label>Pilih Surat Eksternal Terlebih Dahulu *
                        <select name="surat_masuk_id" required>
                            <option value="">-- Pilih Surat Eksternal --</option>
                            <?php foreach ($daftarSuratMasuk as$smItem): ?>
                                <option value="<?= $smItem['id'] ?>">
                                    <?= html_escape($smItem['nomor_agenda'] . ' — ' . $smItem['asal_nama'] . ' — ' .$smItem['perihal']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>
            <?php else: ?>
                <input type="hidden" name="surat_masuk_id" value="<?= $selectedSurat['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <label>Tanggal Disposisi *
                    <input type="date" name="tanggal_disposisi" required value="<?= date('Y-m-d') ?>">
                </label>

                <label>Tingkat Pemberi Arahan *
                    <select name="tingkat_pemberi_arahan" id="tingkatPemberi" required>
                        <option value="DIRJEN">Direktur Jenderal (Dirjen)</option>
                        <option value="SESDITJEN">Sekretaris Ditjen (Sesditjen)</option>
                        <option value="KASUBBAG_TUPIM">Kasubbag Tata Usaha Pimpinan</option>
                        <option value="LAINNYA">Pimpinan Lainnya</option>
                    </select>
                </label>

                <div id="wrapAgendaSes" class="field-hint" style="display:none;align-self:end;background:#f8fafc;border:1px solid #cbd5e1;border-radius:9px;padding:10px 12px">
                    <span id="agendaAutoText"></span>
                </div>

                <label class="wide">Nama Pejabat / Pimpinan Pemberi Arahan *
                    <input name="nama_pemberi_arahan" id="namaPemberi" required placeholder="Contoh: Dr. Ir. Restuardy Daud, M.Sc., CGRE" value="Dr. Ir. Restuardy Daud, M.Sc., CGRE">
                </label>

                <label class="wide">Disposisi / Arahan Pimpinan *
                    <textarea name="arahan_pimpinan" rows="3" required placeholder="Tuliskan arahan pokok pimpinan terhadap surat ini"></textarea>
                </label>

                <div class="wide" style="background:#f8fafc;border:1px solid #cbd5e1;padding:16px;border-radius:10px">
                    <b style="font-size:13px;color:#0f172a;display:block;margin-bottom:6px">
                        Diteruskan Kepada (Pilihan Unit / Pejabat Ditjen Bina Bangda) * :
                    </b>
                    <span class="muted" style="font-size:12px;display:block;margin-bottom:12px">
                        Dapat memilih lebih dari satu. Pilihan menyesuaikan Tingkat Pemberi Arahan di atas.
                    </span>

                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:10px">
                        <?php foreach ($unitsEselon2 as $u):$allowedFor = [];
                            foreach ($tujuanPerPemberi as $tk =>$codes) {
                                if ($codes === null || in_array($u['unit_code'],$codes, true)) $allowedFor[] =$tk;
                            }
                        ?>
                            <label class="unit-card" data-tingkat="<?= html_escape(implode(',', $allowedFor)) ?>" style="display:flex;align-items:flex-start;gap:8px;background:#fff;border:1px solid #cbd5e1;padding:10px 12px;border-radius:8px;cursor:pointer;margin:0">
                                <input type="checkbox" name="unit_ids[]" value="<?= $u['id'] ?>" style="width:auto;margin-top:3px">
                                <div>
                                    <b style="font-size:13px;color:#1e293b"><?= html_escape($u['unit_name']) ?></b>
                                    <small style="display:block;color:#64748b;font-size:11px">Kode: <?= html_escape($u['unit_code']) ?></small>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="wide" style="background:#fff;border:1px solid #cbd5e1;padding:16px;border-radius:10px">
                    <b style="font-size:13px;color:#0f172a;display:block;margin-bottom:8px">
                        Arahan Lanjut:
                    </b>
                    <div id="checkDirjen" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:8px;margin-bottom:12px">
                        <?php 
                        $checkOptions = [
                            'Sangat Segera', 'Segera', 'Buat Tanggapan dan Saran', 'Telaah dan Laporkan',
                            'Proses lebih lanjut sesuai ketentuan', 'Teliti / Cermati', 'Ikuti Perkembangannya',
                            'Koordinasikan / Konfirmasikan', 'Bicarakan dengan saya', 'Siapkan Bahan',
                            'Dampingi / Wakili / Tugaskan yang Kompeten dan Laporkan', 'Jadwalkan',
                            'ACC / Ingatkan / Diterima / UMP', 'Edarkan / File / Simpan'
                        ];
                        foreach ($checkOptions as$opt):
                        ?>
                            <label style="display:flex;align-items:center;gap:8px;font-size:12px;cursor:pointer;margin:0">
                                <input type="checkbox" name="instruksi_checklist[]" value="<?= html_escape($opt) ?>" style="width:auto">
                                <span><?= html_escape($opt) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    
                    <div id="checkSes" style="display:none;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:8px;margin-bottom:12px">
                        <?php foreach ($checkOptionsSes as$opt): ?>
                            <label style="display:flex;align-items:center;gap:8px;font-size:12px;cursor:pointer;margin:0">
                                <input type="checkbox" name="instruksi_checklist[]" value="<?= html_escape($opt) ?>" style="width:auto" disabled>
                                <span><?= html_escape($opt) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <label style="margin-top:8px">Uraian Instruksi / Petunjuk Tambahan (Opsional)
                        <textarea name="instruksi_tindak_lanjut" rows="2" placeholder="Catatan instruksi atau petunjuk teknis lebih lanjut..."></textarea>
                    </label>
                </div>
                <label class="wide">Catatan Tambahan
                    <textarea name="catatan" rows="2" placeholder="Catatan khusus lainnya (jika ada)"></textarea>
                </label>
                <label class="wide" style="background:#f8fafc;border:1px dashed #cbd5e1;padding:16px;border-radius:10px">
                    <b style="color:#1e293b;display:block;margin-bottom:4px">📎 Upload File Hasil Scan Lembar Disposisi (PDF / JPG / PNG)</b>
                    <input type="file" name="file_disposisi" accept=".pdf,.jpg,.jpeg,.png">
                    <div class="field-hint">Upload hasil scan lembar disposisi yang sudah diparaf atau ditandatangani basah oleh pimpinan.</div>
                </label>
            </div>

            <div style="margin-top:20px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding-top:16px;border-top:1px solid #e2e8f0">
                <button type="submit" class="btn primary" style="padding:10px 22px">
                    💾 Simpan Lembar Disposisi
                </button>
                <?php if ($selectedSmId > 0): ?>
                    <a href="<?= site_url('cetak_disposisi?id=' . $selectedSmId) ?>" target="_blank" class="btn" style="background:#16a34a;color:#fff;padding:10px 18px">
                        🖨️ Cetak Disposisi
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </section>
    <?php endif; ?>
</div>

<script>
(function () {
    const sel = document.getElementById('tingkatPemberi');
    if (!sel) return;
    function applyTujuan() {
        const t = sel.value;
        document.querySelectorAll('.unit-card').forEach(card => {
            const ok = card.dataset.tingkat.split(',').includes(t);
            card.style.display = ok ? 'flex' : 'none';
            const cb = card.querySelector('input[type=checkbox]');
            cb.disabled = !ok;
            if (!ok) cb.checked = false;
        });
    }
    const namaPejabat = {
        'DIRJEN': 'Dr. Ir. Restuardy Daud, M.Sc., CGRE',
        'SESDITJEN': 'Drs. Maddaremmeng, M.Si',
        'KASUBBAG_TUPIM': 'Hasan Basri, S.STP., M.Tr.I.P',
        'LAINNYA': ''
    };
    const namaInput = document.getElementById('namaPemberi');
    function applyNama() {
        if (!namaInput) return;
        namaInput.value = namaPejabat[sel.value] ?? '';
        namaInput.placeholder = sel.value === 'LAINNYA' ? 'Ketik nama pejabat pemberi arahan' : '';
    }
    const wrapSes = document.getElementById('wrapAgendaSes');
    const textSes = document.getElementById('agendaAutoText');
    function applyAgendaSes() {
        const on = sel.value === 'SESDITJEN';
        wrapSes.style.display = on ? '' : 'none';
        if (on) textSes.textContent = 'No. Agenda Sesditjen (format 0001/SET/L/2026) dibuat otomatis saat disposisi disimpan, urutannya terpisah dari Nomor Agenda surat.';
    }
    const gDirjen = document.getElementById('checkDirjen');
    const gSes = document.getElementById('checkSes');
    function applyChecklist() {
        const ses = sel.value === 'SESDITJEN';
        if (!gDirjen || !gSes) return;
        gSes.style.display = ses ? 'grid' : 'none';
        gDirjen.style.display = ses ? 'none' : 'grid';
        gSes.querySelectorAll('input').forEach(function (i) { i.disabled = !ses; if (!ses) i.checked = false; });
        gDirjen.querySelectorAll('input').forEach(function (i) { i.disabled = ses; if (ses) i.checked = false; });
    }
    sel.addEventListener('change', function () { applyTujuan(); applyNama(); applyAgendaSes(); applyChecklist(); });
    applyChecklist();
    applyTujuan();
    applyAgendaSes();
})();
</script>