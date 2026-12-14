<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$q                = $q ?? '';
$filterDir        = (int)($filterDir ?? 0);
$isOperatorUnit   = (bool)($isOperatorUnit ?? false);
$masterDirektorat = $masterDirektorat ?? [];
$rows             = $rows ?? [];
$canManage        = (bool)($canManage ?? true);
$timelineBySk     = $timelineBySk ?? [];
?>

<style>
    .sk-page {
        --sk-surface: #ffffff;
        --sk-border: #e2e8f0;
        --sk-text: #0f172a;
        --sk-muted: #64748b;
        --sk-navy: #0f2744;
        --sk-blue: #1d4ed8;
        color: var(--sk-text);
    }

    .sk-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 18px;
    }

    .sk-title {
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--sk-navy);
    }

    .sk-subtitle {
        margin: 0;
        color: var(--sk-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .sk-page .panel.pad {
        background: var(--sk-surface);
        border: 1px solid var(--sk-border);
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    }

    .sk-page .toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 12px;
        padding-bottom: 16px;
        margin-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .sk-page .toolbar label {
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
    }

    .sk-page .toolbar input,
    .sk-page .toolbar select {
        height: 38px;
        padding: 0 12px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #ffffff;
        color: var(--sk-text);
        font-size: 13px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .sk-page .toolbar input:focus,
    .sk-page .toolbar select:focus {
        outline: none;
        border-color: var(--sk-blue);
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
    }

    .sk-page .btn {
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

    .sk-page .btn:active {
        transform: scale(0.98);
    }

    .sk-page .btn.primary {
        background: linear-gradient(135deg, var(--sk-navy) 0%, var(--sk-blue) 100%);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18);
    }

    .sk-page .btn.primary:hover {
        filter: brightness(1.06);
    }

    .sk-page .btn.small {
        padding: 6px 10px;
        font-size: 12px;
        border-radius: 7px;
    }

    .sk-page .table-wrap {
        overflow-x: auto;
        border: 1px solid var(--sk-border);
        border-radius: 11px;
    }

    .sk-page table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .sk-page thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px;
        border-bottom: 1px solid var(--sk-border);
        text-align: left;
    }

    .sk-page tbody td {
        padding: 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .sk-page tbody tr:last-child td {
        border-bottom: none;
    }

    .sk-page tbody tr {
        transition: background-color 0.14s ease;
    }

    .sk-page tbody tr:hover {
        background-color: #f8fafc;
    }

    .sk-page .empty {
        text-align: center;
        padding: 32px 16px !important;
        color: var(--sk-muted);
        font-style: italic;
    }

    .sk-page .status {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .sk-page .status.blue {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }

    .sk-page .muted {
        color: var(--sk-muted);
    }

    .sk-page .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.48);
        backdrop-filter: blur(3px);
        z-index: 999;
        padding: 20px;
        align-items: center;
        justify-content: center;
    }

    .sk-page .modal-overlay.active {
        display: flex;
    }

    .sk-page .modal-box {
        width: 100%;
        max-height: 88vh;
        overflow-y: auto;
        border: 1px solid var(--sk-border);
        border-radius: 16px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22);
    }

    #detailSkModal .modal-box { max-width: 640px; padding: 0; background: #fff; }
    .rsk-head { display:flex; align-items:center; gap:12px; padding:16px 20px; background:#f8fafc; border-bottom:1px solid #e2e8f0; position:sticky; top:0; z-index:2; border-radius:16px 16px 0 0; }
    .rsk-icon { width:38px; height:38px; border-radius:10px; background:linear-gradient(135deg,#0f2744 0%,#2563eb 100%); display:grid; place-items:center; flex:none; box-shadow:0 4px 10px rgba(37,99,235,0.2); }
    .rsk-title { font-size:16px; font-weight:800; color:#0f172a; line-height:1.2; }
    .rsk-sub { font-family:monospace; font-size:12px; color:#64748b; margin-top:2px; }
    .rsk-close { margin-left:auto; background:none; border:0; font-size:20px; color:#64748b; cursor:pointer; line-height:1; }
    .rsk-body { padding:18px 20px 8px; display:flex; flex-direction:column; gap:16px; }
    .rsk-card { background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:14px 16px; }
    .rsk-card.blue { background:#f4f8ff; border-color:#dbe7fb; }
    .rsk-label { font-size:12px; color:#64748b; font-weight:600; display:flex; align-items:center; gap:6px; }
    .rsk-section { font-size:12px; font-weight:800; letter-spacing:.6px; text-transform:uppercase; color:#64748b; display:flex; align-items:center; gap:8px; margin-bottom:8px; }
    .rsk-nomor { font-family:monospace; font-size:15px; font-weight:800; color:#1d4ed8; display:inline-flex; align-items:center; gap:8px; margin-top:6px; }
    .rsk-copy { background:none; border:0; cursor:pointer; color:#94a3b8; padding:2px; display:inline-flex; }
    .rsk-copy:hover { color:#2563eb; }
    .rsk-badge { display:inline-block; padding:5px 14px; border-radius:999px; font-size:12px; font-weight:700; border:1px solid; }
    .rsk-badge.green { background:#dcfce7; color:#166534; border-color:#86efac; }
    .rsk-badge.blue { background:#dbeafe; color:#1e40af; border-color:#93c5fd; }
    .rsk-badge.amber { background:#fef3c7; color:#92400e; border-color:#fcd34d; }
    .rsk-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
    .rsk-val { font-size:15px; font-weight:700; color:#0f172a; margin-top:8px; word-break:break-word; }
    .rsk-val.mono { font-family:monospace; }
    .rsk-timeline { position:relative; padding-left:26px; display:flex; flex-direction:column; gap:10px; }
    .rsk-timeline::before { content:""; position:absolute; left:6px; top:10px; bottom:10px; width:2px; background:#bfdbfe; }
    .rsk-step { position:relative; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px 14px; font-size:13px; color:#0f172a; line-height:1.45; }
    .rsk-step::before { content:""; position:absolute; left:-26px; top:14px; width:14px; height:14px; border-radius:50%; background:#2563eb; border:2px solid #fff; box-shadow:0 0 0 1px #bfdbfe; }
    .rsk-step b { font-weight:700; }
    .rsk-step small { display:block; color:#94a3b8; font-size:11px; margin-top:3px; }
    .rsk-foot { padding:14px 20px 18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; border-top:1px solid #e2e8f0; margin-top:8px; }
    @media (max-width:520px) { .rsk-grid { grid-template-columns:1fr; } }
</style>

<div class="sk-page">
    <div class="sk-header">
        <div>
            <h1 class="sk-title">Daftar Surat Internal</h1>
            <p class="sk-subtitle">
                Seluruh data naskah dinas internal dan Nota Dinas dari Direktorat Eselon II Ditjen Bina Pembangunan Daerah.
            </p>
        </div>
        <?php if ($canManage): ?>
            <div>
                <a href="<?= site_url('surat_keluar/registrasi') ?>" class="btn primary" style="padding:10px 18px">
                    ➕ Registrasi Surat Internal Baru
                </a>
            </div>
        <?php endif; ?>
    </div>

    <section class="panel pad">
        <form class="toolbar" method="get" action="<?= site_url('surat_keluar') ?>">
            <label style="min-width:300px;flex:1">Pencarian Surat Internal
                <input name="q" value="<?= html_escape($q) ?>" placeholder="Cari nomor agenda, nomor nota dinas, perihal, atau keterangan">
            </label>

            <?php if (!$isOperatorUnit): ?>
            <label style="min-width:220px">Direktorat Pengirim
                <select name="unit_id">
                    <option value="0">-- Seluruh Direktorat Eselon II --</option>
                    <?php foreach ($masterDirektorat as $dir): ?>
                        <option value="<?= (int)$dir['id'] ?>" <?= $filterDir === (int)$dir['id'] ? 'selected' : '' ?>>
                            <?= html_escape($dir['unit_name']) ?> (<?= html_escape($dir['unit_code']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <?php endif; ?>

            <button class="btn primary" type="submit">Saring Data</button>
            <?php if ($q !== '' || (!$isOperatorUnit && $filterDir > 0)): ?>
                <a href="<?= site_url('surat_keluar') ?>" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569">Reset</a>
            <?php endif; ?>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:45px;text-align:center">No.</th>
                        <th style="min-width:130px">Nomor Agenda</th>
                        <th style="min-width:180px">Surat Dari</th>
                        <th style="min-width:160px">Nomor Nota Dinas</th>
                        <th style="min-width:115px">Tanggal ND</th>
                        <th style="min-width:240px">Keterangan</th>
                        <th style="text-align:center;min-width:220px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="7" class="empty">Tidak ada data surat internal yang ditemukan.</td>
                        </tr>
                    <?php else: foreach ($rows as $idx => $r): 
                        $skStatus = $r['status'] ?? '';
                        $skId = (int)$r['id'];
                        
                        $detailData = [
                            'agenda'          => $r['nomor_agenda'] ?? '',
                            'surat_dari'      => ($r['nama_unit_pengolah'] ?? 'Ditjen Bangda') . ' (' . ($r['kode_unit_pengolah'] ?? '') . ')',
                            'nomor_nd'        => $r['nomor_nota_dinas'] ?: '-',
                            'tanggal_nd'      => !empty($r['tanggal_nota_dinas']) ? date('d F Y', strtotime($r['tanggal_nota_dinas'])) : '-',
                            'perihal'         => $r['perihal'] ?? '',
                            'tujuan'          => $r['tujuan_nama'] ?? '',
                            'keterangan'      => $r['keterangan'] ?: '-',
                            'status'          => function_exists('status_text') ? status_text($skStatus) : $skStatus,
                            'nomor_resmi'     => $r['nomor_surat'] ?: 'Belum terbit',
                            'file_id'         => $r['file_id'] ?? null,
                            'file_name'       => $r['file_name'] ?? null,
                            'id'              => $skId,
                            'unit_singkat'    => preg_replace('/^(BANGDA_|DIT_)/', '', (string)($r['kode_unit_pengolah'] ?? '')),
                            'nomor'           => ($r['nomor_nota_dinas'] ?: ($r['nomor_surat'] ?: '-')),
                            'tanggal_surat'   => (!empty($r['tanggal_nota_dinas']) || !empty($r['tanggal_surat'])) ? date('d F Y', strtotime((string)($r['tanggal_nota_dinas'] ?: $r['tanggal_surat']))) : '-',
                            'status_kode'     => $skStatus,
                            'nomor_disposisi' => ($skStatus === 'DISPOSISI') ? ($r['nomor_disposisi'] ?? null) : null,
                            'timeline'        => $timelineBySk[$skId] ?? []
                        ];
                    ?>
                        <tr>
                            <td style="text-align:center;color:#64748b;font-weight:600">
                                <?= $idx + 1 ?>
                            </td>
                            <td>
                                <span style="font-family:monospace;font-size:13px;font-weight:700;color:#1e3a8a;background:#e0e7ff;padding:3px 8px;border-radius:6px;display:inline-block">
                                    <?= html_escape($r['nomor_agenda'] ?? '') ?>
                                </span>
                                <span class="status blue" style="font-size:10px;margin-top:4px;display:inline-block">
                                    <?= html_escape(function_exists('status_text') ? status_text($skStatus) : $skStatus) ?>
                                </span>
                                <?php if ($skStatus === 'DISPOSISI' && !empty($r['nomor_disposisi'])): ?>
                                    <small style="display:block;margin-top:3px;font-family:monospace;font-weight:700;color:#5b21b6">Disp: <?= html_escape($r['nomor_disposisi']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <b style="color:#0f172a"><?= html_escape($r['nama_unit_pengolah'] ?? 'Ditjen Bangda') ?></b>
                                <small style="display:block;color:#64748b"><?= html_escape($r['kode_unit_pengolah'] ?? '-') ?></small>
                            </td>
                            <td>
                                <span style="font-weight:600;color:#166534">📋 <?= html_escape($r['nomor_nota_dinas'] ?: '-') ?></span>
                                <?php if (!empty($r['nomor_surat'])): ?>
                                    <small style="display:block;color:#64748b">No Resmi: <?= html_escape($r['nomor_surat']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= !empty($r['tanggal_nota_dinas']) ? date('d/m/Y', strtotime($r['tanggal_nota_dinas'])) : '-' ?>
                            </td>
                            <td>
                                <div style="font-size:13px;color:#1e293b;line-height:1.4">
                                    <?= !empty($r['keterangan']) ? html_escape(mb_strimwidth($r['keterangan'], 0, 75, '...')) : '<span class="muted">-</span>' ?>
                                </div>
                                <small style="display:block;color:#64748b;margin-top:2px">Hal: <?= html_escape($r['perihal'] ?? '') ?></small>
                            </td>
                            <td style="text-align:center;white-space:nowrap">
                                <button type="button" class="btn small" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#1e293b" onclick="openDetailModal(<?= html_escape(json_encode($detailData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)) ?>)" title="Melihat seluruh data surat">
                                    👁️ Detail
                                </button>
                                <a href="<?= site_url('surat_keluar/riwayat?id=' . $skId) ?>" class="btn small" style="background:#16a34a;color:#fff" title="Melihat seluruh perubahan dan catatan perkembangan surat">
                                    💬 Riwayat (<?= (int)($r['count_histories'] ?? 0) ?>)
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="modal-overlay" id="detailSkModal" onclick="if(event.target===this) closeDetailModal()">
        <div class="modal-box">
            <div class="rsk-head">
                <div class="rsk-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 13h6M9 17h6"/></svg>
                </div>
                <div>
                    <div class="rsk-title" id="dtlTitle">Rincian Surat Internal</div>
                    <div class="rsk-sub" id="dtlSub"></div>
                </div>
                <button type="button" class="rsk-close" onclick="closeDetailModal()" title="Tutup">✕</button>
            </div>

            <div class="rsk-body">
                <div class="rsk-card blue" style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;flex-wrap:wrap">
                    <div>
                        <div class="rsk-label">Nomor Surat</div>
                        <div class="rsk-nomor">
                            <span id="dtlNomor"></span>
                            <button type="button" class="rsk-copy" id="dtlCopy" title="Salin nomor surat">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                            </button>
                        </div>
                    </div>
                    <div style="text-align:right">
                        <div class="rsk-label" style="justify-content:flex-end">Status Naskah</div>
                        <span class="rsk-badge" id="dtlStatus" style="margin-top:6px"></span>
                    </div>
                </div>

                <div>
                    <div class="rsk-section">Hal / Perihal Lengkap</div>
                    <div class="rsk-card blue" id="dtlPerihal" style="font-size:15px;font-weight:600;color:#0f172a;line-height:1.5"></div>
                </div>

                <div class="rsk-grid">
                    <div class="rsk-card">
                        <div class="rsk-label">📅 Tanggal Surat</div>
                        <div class="rsk-val" id="dtlTanggal"></div>
                    </div>
                    <div class="rsk-card">
                        <div class="rsk-label">🏷️ Kode Klasifikasi</div>
                        <div class="rsk-val mono" id="dtlKlasifikasi"></div>
                    </div>
                    <div class="rsk-card" id="dtlDispCard" style="display:none">
                        <div class="rsk-label">📝 No. Disposisi</div>
                        <div class="rsk-val mono" id="dtlNoDisposisi"></div>
                    </div>
                    <div class="rsk-card">
                        <div class="rsk-label">Surat Dari</div>
                        <div class="rsk-val" id="dtlSuratDari" style="font-size:13px"></div>
                    </div>
                    <div class="rsk-card">
                        <div class="rsk-label">Tujuan Surat</div>
                        <div class="rsk-val" id="dtlTujuan" style="font-size:13px"></div>
                    </div>
                </div>

                <div>
                    <div class="rsk-section">⇢ Jejak Alur &amp; Riwayat Posisi</div>
                    <div class="rsk-timeline" id="dtlTimeline"></div>
                </div>

                <div class="rsk-card" style="border-style:dashed">
                    <div class="rsk-label" style="margin-bottom:4px">Dokumen Nota Dinas / Naskah</div>
                    <div id="dtlFileWrap"></div>
                </div>
            </div>

            <div class="rsk-foot">
                <div id="dtlActionLinks" style="display:flex;gap:8px;flex-wrap:wrap"></div>
                <button type="button" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569" onclick="closeDetailModal()">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function esc(v) {
    return String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

function statusClass(kode) {
    if (['SELESAI', 'DITANDATANGANI', 'DIKIRIM', 'DISETUJUI', 'SUDAH_DINOMORI', 'DIARSIPKAN'].includes(kode)) return 'green';
    if (['KONSEP', 'DIPERIKSA', 'MENUNGGU_PERSETUJUAN'].includes(kode)) return 'amber';
    return 'blue';
}

function renderTimeline(list) {
    const wrap = document.getElementById('dtlTimeline');
    if (!list || !list.length) {
        wrap.innerHTML = '<div class="rsk-step" style="color:#94a3b8;font-style:italic">Belum ada catatan perubahan.</div>';
        return;
    }
    wrap.innerHTML = list.map(t => {
        const judul = `<b>${esc(t.catatan)}</b>`;
        const meta = [t.waktu, t.petugas].filter(Boolean).map(esc).join(' · ');
        return `<div class="rsk-step">${judul} <span style="color:#64748b">(${esc(t.tgl)})</span>${meta ? `<small>${meta}</small>` : ''}</div>`;
    }).join('');
}

function openDetailModal(data) {
    document.getElementById('dtlTitle').textContent = 'Rincian Surat Internal' + (data.unit_singkat ? ' ' + data.unit_singkat : '');
    document.getElementById('dtlSub').textContent = data.nomor && data.nomor !== '-' ? data.nomor : data.agenda;
    document.getElementById('dtlNomor').textContent = data.nomor;
    document.getElementById('dtlPerihal').textContent = data.perihal;
    document.getElementById('dtlTanggal').textContent = data.tanggal_surat;
    document.getElementById('dtlSuratDari').textContent = data.surat_dari;
    document.getElementById('dtlTujuan').textContent = data.tujuan || '-';

    const m = String(data.nomor || '').match(/^([^\/\s]+)\//);
    document.getElementById('dtlKlasifikasi').textContent = m ? m[1] : '-';

    const badge = document.getElementById('dtlStatus');
    badge.textContent = data.status;
    badge.className = 'rsk-badge ' + statusClass(data.status_kode);

    const copyBtn = document.getElementById('dtlCopy');
    copyBtn.onclick = function () {
        const txt = data.nomor || '';
        const done = () => { copyBtn.title = 'Tersalin!'; setTimeout(() => copyBtn.title = 'Salin nomor surat', 1500); };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(txt).then(done);
        } else {
            const ta = document.createElement('textarea');
            ta.value = txt; document.body.appendChild(ta); ta.select();
            try { document.execCommand('copy'); done(); } catch (e) {}
            document.body.removeChild(ta);
        }
    };

    renderTimeline(data.timeline);

    const dispCard = document.getElementById('dtlDispCard');
    dispCard.style.display = data.nomor_disposisi ? '' : 'none';
    document.getElementById('dtlNoDisposisi').textContent = data.nomor_disposisi || '';

    const fileWrap = document.getElementById('dtlFileWrap');
    if (data.file_id) {
        fileWrap.innerHTML = `
            <div style="display:flex;align-items:center;gap:10px">
                <span style="font-size:20px">📄</span>
                <div>
                    <b style="font-size:13px;color:#0f172a">${esc(data.file_name)}</b>
                    <div style="font-size:12px;margin-top:2px">
                        <a href="<?= site_url('file_download?type=SURAT_KELUAR&id=') ?>${encodeURIComponent(data.file_id)}" target="_blank" style="color:#2563eb;font-weight:600">Unduh / Pratinjau Dokumen →</a>
                    </div>
                </div>
            </div>`;
    } else {
        fileWrap.innerHTML = '<span style="color:#94a3b8;font-size:12px;font-style:italic">Tidak ada dokumen naskah terlampir.</span>';
    }

    const actionLinks = document.getElementById('dtlActionLinks');
    actionLinks.innerHTML = `
        ${data.nomor_disposisi ? `<a href="<?= site_url('cetak_disposisi_internal?id=') ?>${encodeURIComponent(data.id)}" target="_blank" class="btn" style="background:#7c3aed;color:#fff;font-size:12px">🖨️ Cetak Lembar Disposisi</a>` : ''}
        <a href="<?= site_url('surat_keluar/riwayat?id=') ?>${encodeURIComponent(data.id)}" class="btn" style="background:#16a34a;color:#fff;font-size:12px">💬 Buka Riwayat Keterangan</a>
        <?php if ($canManage): ?><a href="<?= site_url('surat_keluar/edit/') ?>${encodeURIComponent(data.id)}" class="btn" style="background:#0284c7;color:#fff;font-size:12px">✏️ Edit Surat</a><?php endif; ?>
    `;

    document.getElementById('detailSkModal').classList.add('active');
}

function closeDetailModal() {
    document.getElementById('detailSkModal').classList.remove('active');
}
</script>