<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$q              = $q ?? '';
$statusFilter   = $statusFilter ?? '';
$rows           = $rows ?? [];
$canManage      = (bool)($canManage ?? true);
$filesBySurat   = $filesBySurat ?? [];
$dispBySurat    = $dispBySurat ?? [];
?>

<style>
    .sm-page {
        --sm-bg: #f8fafc;
        --sm-surface: #ffffff;
        --sm-border: #e2e8f0;
        --sm-text: #0f172a;
        --sm-muted: #64748b;
        --sm-navy: #0f2744;
        --sm-blue: #1d4ed8;
        --sm-blue-soft: #eff6ff;
        color: var(--sm-text);
    }

    .sm-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 18px;
    }

    .sm-title {
        margin: 0 0 4px;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--sm-navy);
    }

    .sm-subtitle {
        margin: 0;
        color: var(--sm-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .sm-page .panel.pad {
        background: var(--sm-surface);
        border: 1px solid var(--sm-border);
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    }

    .sm-page .toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 12px;
        padding-bottom: 16px;
        margin-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .sm-page .toolbar label {
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
    }

    .sm-page .toolbar input,
    .sm-page .toolbar select {
        height: 38px;
        padding: 0 12px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #fff;
        color: var(--sm-text);
        font-size: 13px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .sm-page .toolbar input:focus,
    .sm-page .toolbar select:focus {
        outline: none;
        border-color: var(--sm-blue);
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
    }

    .sm-page .btn {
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
        transition: transform 0.12s ease, background-color 0.15s ease, box-shadow 0.15s ease;
    }

    .sm-page .btn:active {
        transform: scale(0.98);
    }

    .sm-page .btn.primary {
        background: linear-gradient(135deg, var(--sm-navy) 0%, var(--sm-blue) 100%);
        color: #fff;
        box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18);
    }

    .sm-page .btn.primary:hover {
        filter: brightness(1.06);
    }

    .sm-page .btn.small {
        padding: 6px 10px;
        font-size: 12px;
        border-radius: 7px;
    }

    .sm-page .table-wrap {
        overflow-x: auto;
        border: 1px solid var(--sm-border);
        border-radius: 11px;
    }

    .sm-page table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .sm-page thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 12px;
        border-bottom: 1px solid var(--sm-border);
        text-align: left;
    }

    .sm-page tbody td {
        padding: 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .sm-page tbody tr:last-child td {
        border-bottom: none;
    }

    .sm-page tbody tr {
        transition: background-color 0.14s ease;
    }

    .sm-page tbody tr:hover {
        background-color: #f8fafc;
    }

    .sm-page .empty {
        text-align: center;
        padding: 32px 16px !important;
        color: var(--sm-muted);
        font-style: italic;
    }

    .sm-page .status {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .sm-page .status.green {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .sm-page .status.blue {
        background: #dbeafe;
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }

    .sm-page .status.amber {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .sm-page .modal-overlay {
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

    .sm-page .modal-overlay.active {
        display: flex;
    }

    .sm-page .modal-box {
        width: 100%;
        max-width: 680px;
        max-height: 88vh;
        overflow-y: auto;
        background: #fff;
        border: 1px solid var(--sm-border);
        border-radius: 16px;
        padding: 22px 24px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22);
    }

    .sm-page .muted {
        color: var(--sm-muted);
    }
</style>

<div class="sm-page">
    <div class="sm-header">
        <div>
            <h1 class="sm-title">Daftar Surat Eksternal</h1>
            <p class="sm-subtitle">
                Seluruh data naskah surat dinas eksternal yang telah diregistrasi di Unit Layanan Administrasi (ULA).
            </p>
        </div>
        <?php if ($canManage): ?>
            <div>
                <a href="<?= site_url('surat_masuk/registrasi') ?>" class="btn primary" style="padding:10px 18px">
                    ➕ Registrasi Surat Eksternal Baru
                </a>
            </div>
        <?php endif; ?>
    </div>

    <section class="panel pad">
        <form class="toolbar" method="get" action="<?= site_url('surat_masuk') ?>">
            <label style="min-width:320px;flex:1">Pencarian Surat
                <input name="q" value="<?= html_escape($q) ?>" placeholder="Cari nomor agenda, nomor surat, perihal, atau instansi pengirim">
            </label>

            <label style="min-width:180px">Status Surat
                <select name="status">
                    <option value="">-- Seluruh Status --</option>
                    <option value="DITERIMA" <?= $statusFilter === 'DITERIMA' ? 'selected' : '' ?>>Diterima</option>
                    <option value="DIDISPOSISIKAN" <?= $statusFilter === 'DIDISPOSISIKAN' ? 'selected' : '' ?>>Didisposisikan</option>
                    <option value="DALAM_TINDAK_LANJUT" <?= $statusFilter === 'DALAM_TINDAK_LANJUT' ? 'selected' : '' ?>>Dalam Tindak Lanjut</option>
                    <option value="SELESAI" <?= $statusFilter === 'SELESAI' ? 'selected' : '' ?>>Selesai</option>
                </select>
            </label>

            <button class="btn primary" type="submit">Saring Data</button>
            <?php if ($q !== '' || $statusFilter !== ''): ?>
                <a href="<?= site_url('surat_masuk') ?>" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569">Reset</a>
            <?php endif; ?>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:45px;text-align:center">No.</th>
                        <th style="min-width:125px">Nomor Agenda</th>
                        <th style="min-width:115px">Tanggal Diterima</th>
                        <th style="min-width:180px">Surat Dari</th>
                        <th style="min-width:160px">Nomor Surat</th>
                        <th style="min-width:240px">Perihal</th>
                        <th style="min-width:110px">Status</th>
                        <th style="text-align:center;min-width:220px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="8" class="empty">Tidak ada data surat eksternal yang ditemukan.</td>
                        </tr>
                    <?php else: foreach ($rows as $idx => $r):
                        $smId = (int)$r['id'];
                        $smStatus = $r['status'] ?? '';

                        $reviewData = [
                            'agenda'          => $r['nomor_agenda'] ?? '',
                            'asal'            => $r['asal_nama'] ?? '',
                            'nomor_surat'     => $r['nomor_surat'] ?? '',
                            'tgl_surat'       => !empty($r['tanggal_surat']) ? date('d F Y', strtotime($r['tanggal_surat'])) : '-',
                            'tgl_terima'      => !empty($r['tanggal_terima']) ? date('d F Y, H:i', strtotime($r['tanggal_terima'])) : '-',
                            'perihal'         => $r['perihal'] ?? '',
                            'sifat'           => $r['sifat_surat'] ?? 'BIASA',
                            'arahan_menteri'  => $r['arahan_menteri'] ?? '',
                            'arahan_sekjen'   => $r['arahan_sekjen_wamen'] ?? '',
                            'status'          => function_exists('status_text') ? status_text($smStatus) : $smStatus,
                            'file_id'         => $r['file_id'] ?? null,
                            'file_name'       => $r['file_name'] ?? null,
                            'files'           => $filesBySurat[$smId] ?? [],
                            'id'              => $smId,
                            'disposisi'       => array_values($dispBySurat[$smId] ?? [])
                        ];
                    ?>
                        <tr>
                            <td style="text-align:center;color:#64748b;font-weight:600">
                                <?= $idx + 1 ?>
                            </td>
                            <td>
                                <span style="font-family:monospace;font-size:13px;font-weight:700;color:#1e3a8a;background:#e0e7ff;padding:4px 8px;border-radius:6px;display:inline-block">
                                    <?= html_escape($r['nomor_agenda'] ?? '') ?>
                                </span>
                            </td>
                            <td>
                                <?= !empty($r['tanggal_terima']) ? date('d/m/Y', strtotime($r['tanggal_terima'])) : '-' ?>
                            </td>
                            <td>
                                <b style="color:#0f172a"><?= html_escape($r['asal_nama'] ?? '') ?></b>
                            </td>
                            <td>
                                <span style="font-weight:600;color:#1e293b"><?= html_escape($r['nomor_surat'] ?? '') ?></span>
                                <small style="display:block;color:#64748b"><?= !empty($r['tanggal_surat']) ? date('d/m/Y', strtotime($r['tanggal_surat'])) : '-' ?></small>
                            </td>
                            <td>
                                <div style="font-size:13px;color:#1e293b;line-height:1.45">
                                    <?= html_escape($r['perihal'] ?? '') ?>
                                </div>
                                <?php if (!empty($r['arahan_menteri']) || !empty($r['arahan_sekjen_wamen'])): ?>
                                    <div style="display:flex;gap:4px;margin-top:5px">
                                        <?php if (!empty($r['arahan_menteri'])): ?>
                                            <span style="font-size:10px;background:#fef9c3;color:#854d0e;padding:2px 6px;border-radius:4px;border:1px solid #fef08a">Menteri</span>
                                        <?php endif; ?>
                                        <?php if (!empty($r['arahan_sekjen_wamen'])): ?>
                                            <span style="font-size:10px;background:#dcfce7;color:#166534;padding:2px 6px;border-radius:4px;border:1px solid #bbf7d0">Sekjen/Wamen</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="status <?= ($smStatus === 'SELESAI' ? 'green' : ($smStatus === 'DIDISPOSISIKAN' ? 'blue' : 'amber')) ?>">
                                    <?= html_escape(function_exists('status_text') ? status_text($smStatus) : $smStatus) ?>
                                </span>
                            </td>
                            <td style="text-align:center;white-space:nowrap">
                                <button type="button" class="btn small" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#1e293b" onclick="openReviewModal(<?= html_escape(json_encode($reviewData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)) ?>)" title="Lihat detail surat & berkas">
                                    👁️ Detail
                                </button>
                                <?php if ($canManage): ?>
                                    <form method="post" action="<?= site_url('surat_masuk') ?>" style="display:inline;margin:0"
                                          onsubmit="return confirm('Hapus surat eksternal <?= html_escape($r['nomor_agenda']) ?>? Seluruh disposisi dan berkas terkait ikut terhapus dan tidak dapat dikembalikan.')">
                                        <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
                                        <input type="hidden" name="action" value="delete_surat">
                                        <input type="hidden" name="surat_id" value="<?= $smId ?>">
                                        <button type="submit" class="btn small" style="background:#dc2626;color:#fff" title="Hapus surat yang salah input">🗑️ Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="modal-overlay" id="reviewModal" onclick="if(event.target===this) closeReviewModal()">
        <div class="modal-box">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px;border-bottom:1px solid #e2e8f0;padding-bottom:12px">
                <div>
                    <span id="revAgenda" style="font-family:monospace;font-size:14px;font-weight:700;background:#dbeafe;color:#1e40af;padding:4px 9px;border-radius:6px"></span>
                    <span id="revStatus" class="status blue" style="margin-left:8px"></span>
                </div>
                <button type="button" style="background:none;border:none;font-size:20px;cursor:pointer;color:#64748b" onclick="closeReviewModal()">✕</button>
            </div>

            <div style="display:flex;flex-direction:column;gap:12px">
                <div>
                    <span class="muted" style="font-size:11px;display:block">Surat Dari (Instansi Pengirim):</span>
                    <b id="revAsal" style="font-size:15px;color:#0f172a"></b>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;background:#f8fafc;padding:12px;overflow-wrap:anywhere;border-radius:10px;border:1px solid #e2e8f0;font-size:12px">
                    <div>
                        <span class="muted" style="display:block">Nomor Surat:</span>
                        <b id="revNomorSurat"></b>
                    </div>
                    <div>
                        <span class="muted" style="display:block">Tanggal Surat:</span>
                        <b id="revTglSurat"></b>
                    </div>
                    <div>
                        <span class="muted" style="display:block">Tanggal Diterima ULA:</span>
                        <b id="revTglTerima"></b>
                    </div>
                    <div>
                        <span class="muted" style="display:block">Sifat Surat:</span>
                        <b id="revSifat"></b>
                    </div>
                </div>

                <div>
                    <span class="muted" style="font-size:11px;display:block">Perihal Surat:</span>
                    <div id="revPerihal" style="font-size:13px;line-height:1.5;color:#1e293b;margin-top:2px"></div>
                </div>

                <div id="revArahanBox" style="display:flex;flex-direction:column;gap:8px"></div>

                <div style="background:#fff;border:1px solid #e2e8f0;padding:12px;border-radius:10px">
                    <span class="muted" style="font-size:11px;display:block;margin-bottom:6px">Tujuan Disposisi:</span>
                    <div id="revDisposisiWrap"></div>
                </div>

                <div id="revFileWrap" style="display:flex;flex-direction:column;gap:10px"></div>
            </div>

            <div style="margin-top:20px;padding-top:14px;border-top:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
                <div id="revActionLinks" style="display:flex;gap:8px;flex-wrap:wrap"></div>
                <button type="button" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569" onclick="closeReviewModal()">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
const CSRF_TOKEN = <?= json_encode(function_exists('csrf_token') ? csrf_token() : '') ?>;
const CAN_MANAGE = <?= $canManage ? 'true' : 'false' ?>;

function esc(v) {
    return String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

function renderDisposisi(list) {
    const wrap = document.getElementById('revDisposisiWrap');
    if (!list || !list.length) {
        wrap.innerHTML = '<span style="color:#94a3b8;font-size:12px;font-style:italic">Belum ada disposisi yang dicatat untuk surat ini.</span>';
        return;
    }
    wrap.innerHTML = list.map(d => {
        const units = (d.units || []).map(u =>
            `<li style="margin:2px 0">${esc(u.nama)} <span style="color:#64748b;font-size:11px">(${esc(u.status)})</span></li>`
        ).join('') || '<li style="color:#94a3b8">Tidak ada unit tujuan</li>';
        const del = CAN_MANAGE ? `
            <form method="post" action="<?= site_url('surat_masuk') ?>" style="margin:0" onsubmit="return confirm('Hapus disposisi ini beserta unit tujuannya? Tindakan ini tidak dapat dibatalkan.')">
                <input type="hidden" name="csrf_token" value="${esc(CSRF_TOKEN)}">
                <input type="hidden" name="action" value="delete_disposisi">
                <input type="hidden" name="disposisi_id" value="${esc(d.id)}">
                <button type="submit" class="btn small" style="background:#dc2626;color:#fff;font-size:11px">🗑️ Hapus</button>
            </form>` : '';
        return `
            <div style="display:flex;justify-content:space-between;gap:10px;align-items:flex-start;padding:8px 0;border-bottom:1px solid #f1f5f9">
                <div style="font-size:12px">
                    <b>${esc(d.tanggal)}</b> &middot; ${esc(d.pemberi)}
                    <ul style="margin:4px 0 0 18px;padding:0">${units}</ul>
                </div>
                ${del}
            </div>`;
    }).join('');
}

const FILE_GROUPS = [
    ['SURAT_ASLI', 'Berkas Pemindaian Surat'],
    ['DISPOSISI_DIRJEN', 'Berkas Disposisi Dirjen'],
    ['DISPOSISI_SESDITJEN', 'Berkas Disposisi Sesditjen'],
    ['DISPOSISI_TUPIM', 'Berkas Disposisi Kasubbag TU Pimpinan'],
    ['DISPOSISI_LAINNYA', 'Berkas Disposisi Pimpinan Lainnya'],
    ['DISPOSISI', 'Berkas Disposisi'],
    ['LAMPIRAN', 'Lampiran'],
    ['LAINNYA', 'Berkas Lainnya']
];

function renderFiles(files) {
    const wrap = document.getElementById('revFileWrap');
    const boxes = FILE_GROUPS.map(([kode, judul]) => {
        const items = files.filter(f => f.kategori === kode);
        if (!items.length) return '';
        const rows = items.map(f => `
            <div style="display:flex;align-items:center;gap:10px;margin-top:6px">
                <span style="font-size:20px">📄</span>
                <div>
                    <b style="font-size:13px;color:#0f172a">${esc(f.nama)}</b>
                    ${items.length > 1 ? `<span style="font-size:11px;color:#64748b"> (versi ${esc(f.versi)})</span>` : ''}
                    <div style="font-size:12px;margin-top:2px">
                        <a href="<?= site_url('file_download?type=SURAT_MASUK&id=') ?>${encodeURIComponent(f.id)}" target="_blank" style="color:#2563eb;font-weight:600">Unduh / Pratinjau Dokumen PDF →</a>
                    </div>
                </div>
            </div>`).join('');
        return `
            <div style="background:#f8fafc;border:1px dashed #cbd5e1;padding:12px;border-radius:10px">
                <span class="muted" style="font-size:11px;display:block;margin-bottom:2px">${esc(judul)}:</span>
                ${rows}
            </div>`;
    }).join('');
    wrap.innerHTML = boxes || `
        <div style="background:#f8fafc;border:1px dashed #cbd5e1;padding:12px;border-radius:10px">
            <span class="muted" style="font-size:11px;display:block;margin-bottom:4px">Berkas Pemindaian Surat:</span>
            <span style="color:#94a3b8;font-size:12px;font-style:italic">Belum ada berkas scan yang diunggah untuk surat ini.</span>
        </div>`;
}

function openReviewModal(data) {
    document.getElementById('revAgenda').textContent = data.agenda;
    document.getElementById('revStatus').textContent = data.status;
    document.getElementById('revAsal').textContent = data.asal;
    document.getElementById('revNomorSurat').textContent = data.nomor_surat;
    document.getElementById('revTglSurat').textContent = data.tgl_surat;
    document.getElementById('revTglTerima').textContent = data.tgl_terima;
    document.getElementById('revSifat').textContent = data.sifat;
    document.getElementById('revPerihal').textContent = data.perihal;

    renderDisposisi(data.disposisi);

    const arahanBox = document.getElementById('revArahanBox');
    arahanBox.innerHTML = '';
    if (data.arahan_menteri) {
        arahanBox.innerHTML += `
            <div style="background:#fefce8;border:1px solid #fde047;padding:10px;border-radius:8px;font-size:12px;color:#854d0e">
                <b>🏛️ Arahan Menteri:</b><br>${esc(data.arahan_menteri)}
            </div>
        `;
    }
    if (data.arahan_sekjen) {
        arahanBox.innerHTML += `
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;padding:10px;border-radius:8px;font-size:12px;color:#166534">
                <b>🏛️ Arahan Sekjen / Wamen:</b><br>${esc(data.arahan_sekjen)}
            </div>
        `;
    }

    renderFiles(data.files || []);

    const actionLinks = document.getElementById('revActionLinks');
    actionLinks.innerHTML = `
        <a href="<?= site_url('cetak_disposisi?id=') ?>${data.id}" target="_blank" class="btn" style="background:#16a34a;color:#fff;font-size:12px"
           title="Format lembar mengikuti Pimpinan Pemberi Arahan pada registrasi surat">
            🖨️ Cetak Lembar Disposisi
        </a>
        <a href="<?= site_url('lembar_disposisi?surat_masuk_id=') ?>${data.id}" class="btn" style="background:#2563eb;color:#fff;font-size:12px">
            📝 Isi Disposisi
        </a>
        <?php if ($canManage): ?>
        <a href="<?= site_url('surat_masuk/edit/') ?>${encodeURIComponent(data.id)}" class="btn" style="background:#0284c7;color:#fff;font-size:12px" title="Perbaiki data registrasi">
            ✏️ Edit Surat
        </a>
        <?php endif; ?>
    `;

    document.getElementById('reviewModal').classList.add('active');
}

function closeReviewModal() {
    document.getElementById('reviewModal').classList.remove('active');
}
</script>