<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$filterJenis     = $filterJenis ?? 'all';
$search          = $search ?? '';
$canManage       = (bool)($canManage ?? true);
$statusSmOptions = $statusSmOptions ?? [];
$rows            = $rows ?? [];
$perPage         = 10;

$renderStatusText = static function (?string $st): string {
    if (function_exists('status_text')) {
        return (string) status_text($st);
    }
    return ucwords(strtolower(str_replace('_', ' ', (string) $st)));
};
?>

<style>
.mr-page {
    --mr-surface: #ffffff;
    --mr-border: #e2e8f0;
    --mr-text: #0f172a;
    --mr-muted: #64748b;
    --mr-navy: #0f2744;
    --mr-blue: #1d4ed8;
    color: var(--mr-text);
}

.mr-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 12px;
}

.mr-title {
    margin: 0 0 2px;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--mr-navy);
}

.mr-subtitle {
    margin: 0;
    color: var(--mr-muted);
    font-size: 13px;
    line-height: 1.45;
}

.mr-page .panel.pad {
    background: var(--mr-surface);
    border: 1px solid var(--mr-border);
    border-radius: 14px;
    padding: 14px 16px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
}

.mr-page .toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 10px;
    padding: 12px 14px;
    margin-bottom: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 11px;
}

.mr-page .toolbar label {
    display: flex;
    flex-direction: column;
    gap: 5px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.03em;
    text-transform: uppercase;
    color: #475569;
    margin: 0;
}

.mr-page .toolbar input,
.mr-page .toolbar select {
    height: 36px;
    padding: 0 11px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #ffffff;
    color: var(--mr-text);
    font-size: 13px;
    font-weight: 500;
    box-sizing: border-box;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.mr-page .toolbar input:focus,
.mr-page .toolbar select:focus {
    outline: none;
    border-color: var(--mr-blue);
    box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
}

.mr-toolbar-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    height: 36px;
}

.mr-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border: none;
    border-radius: 8px;
    height: 36px;
    padding: 0 13px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    box-sizing: border-box;
    transition: transform 0.12s ease, filter 0.15s ease, box-shadow 0.15s ease;
}

.mr-page .btn:active {
    transform: scale(0.98);
}

.mr-page .btn.primary {
    background: linear-gradient(135deg, var(--mr-navy) 0%, var(--mr-blue) 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18);
}

.mr-page .btn.primary:hover {
    filter: brightness(1.06);
}

.mr-page .btn.reset {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #475569;
}

.mr-page .btn.reset:hover {
    background: #f1f5f9;
    color: #0f172a;
}

.mr-page .btn.small {
    height: auto;
    padding: 5px 9px;
    font-size: 12px;
    border-radius: 7px;
}

.mr-page .table-wrap {
    overflow-x: auto;
    border: 1px solid var(--mr-border);
    border-radius: 11px;
}

.mr-page table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.mr-page thead th {
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 10px;
    border-bottom: 1px solid var(--mr-border);
    text-align: left;
}

.mr-page tbody td {
    padding: 9px 10px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.mr-page tbody tr:last-child td {
    border-bottom: none;
}

.mr-page tbody tr {
    transition: background-color 0.14s ease;
}

.mr-page tbody tr:hover {
    background-color: #f8fafc;
}

.mr-page .empty {
    text-align: center;
    padding: 28px 14px !important;
    color: var(--mr-muted);
    font-style: italic;
}

.mr-page .status {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 999px;
    font-weight: 700;
    letter-spacing: 0.02em;
}

.mr-page .status.blue {
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #bfdbfe;
}

.mr-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 10px;
    font-size: 12px;
    color: var(--mr-muted);
}

.mr-pagination-btns {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.mr-page-btn {
    min-width: 30px;
    height: 30px;
    padding: 0 8px;
    border-radius: 7px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.mr-page-btn.active {
    background: #0f2744;
    border-color: #0f2744;
    color: #ffffff;
}

.mr-page-btn:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}

.mr-modal-card {
    background: #ffffff;
    border: 1px solid var(--mr-border);
    border-radius: 16px;
    max-width: 540px;
    width: 100%;
    padding: 22px 24px;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22);
}

.mr-modal-card input[type="datetime-local"],
.mr-modal-card input[type="date"],
.mr-modal-card select,
.mr-modal-card textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 9px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    background: #ffffff;
    color: var(--mr-text);
    font-family: inherit;
    font-size: 13px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.mr-modal-card input:focus,
.mr-modal-card select:focus,
.mr-modal-card textarea:focus {
    outline: none;
    border-color: var(--mr-blue);
    box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
}
</style>

<div class="mr-page">
    <div class="mr-header">
        <div>
            <h1 class="mr-title">Riwayat Perkembangan Surat</h1>
            <p class="mr-subtitle">
                Catatan log linimasa seluruh aktivitas pembaruan perkembangan surat eksternal dan surat internal yang
                dicatat oleh petugas ULA.
            </p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="<?= site_url('monitoring') ?>" class="btn"
                style="background:#fff;border:1px solid #cbd5e1;color:#334155;font-size:12px">
                📋 Daftar Monitoring
            </a>
            <a href="<?= site_url('tracking') ?>" target="_blank" class="btn"
                style="background:linear-gradient(135deg,#0369a1 0%,#0284c7 100%);color:#fff;font-size:12px;box-shadow:0 4px 12px rgba(2,132,199,0.18)">
                🔍 Halaman Publik ↗
            </a>
        </div>
    </div>

    <section class="panel pad">
        <form class="toolbar" method="get" action="<?= site_url('monitoring/riwayat') ?>">
            <label style="min-width:250px;flex:1">
                <span>Pencarian Riwayat</span>
                <input name="q" value="<?= html_escape($search) ?>"
                    placeholder="Cari nomor agenda, perihal, isi catatan, atau nama petugas ULA">
            </label>

            <label style="min-width:190px">
                <span>Jenis Surat</span>
                <select name="jenis">
                    <option value="all" <?= $filterJenis === 'all' ? 'selected' : '' ?>>Semua Jenis Surat</option>
                    <option value="sm" <?= $filterJenis === 'sm' ? 'selected' : '' ?>>Surat Eksternal</option>
                    <option value="sk" <?= $filterJenis === 'sk' ? 'selected' : '' ?>>Surat Internal</option>
                </select>
            </label>

            <div class="mr-toolbar-actions">
                <button class="btn primary" type="submit">🔍 Terapkan</button>
                <?php if ($search !== '' || $filterJenis !== 'all'): ?>
                <a href="<?= site_url('monitoring/riwayat') ?>" class="btn reset">↺ Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-wrap">
            <table id="riwayatTable">
                <thead>
                    <tr>
                        <th style="width:45px;text-align:center">No.</th>
                        <th style="min-width:130px">Waktu Pencatatan</th>
                        <th style="min-width:110px">Jenis Surat</th>
                        <th style="min-width:135px">Nomor Agenda</th>
                        <th style="min-width:150px">Unit / Direktorat</th>
                        <th style="min-width:260px">Catatan Perkembangan</th>
                        <th style="min-width:125px">Petugas ULA</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="8" class="empty">Tidak ada riwayat perkembangan yang sesuai filter.</td>
                    </tr>
                    <?php else: $no = 1; foreach ($rows as $r): 
                        $jenisKode = $r['jenis_kode'] ?? '';
                        $statusTerbaru = $r['status_terbaru'] ?? '';
                    ?>
                    <tr class="mr-row">
                        <td style="text-align:center;color:#64748b;font-weight:600"><?= $no++ ?></td>
                        <td style="white-space:nowrap;font-size:12px">
                            <?= !empty($r['waktu_catat']) ? date('d/m/Y H:i', strtotime($r['waktu_catat'])) : '-' ?> WIB
                        </td>
                        <td>
                            <span
                                style="font-size:11px;font-weight:700;padding:3px 8px;border-radius:999px;display:inline-block;background:<?= $jenisKode === 'SURAT_KELUAR' ? '#dcfce7' : '#dbeafe' ?>;color:<?= $jenisKode === 'SURAT_KELUAR' ? '#166534' : '#1e40af' ?>">
                                <?= html_escape($r['jenis_label'] ?? '') ?>
                            </span>
                        </td>
                        <td>
                            <span
                                style="font-family:monospace;font-size:13px;font-weight:700;color:#1e3a8a;background:#e0e7ff;padding:2px 7px;border-radius:6px;display:inline-block">
                                <?= html_escape($r['nomor_agenda'] ?? '') ?>
                            </span>
                            <small
                                style="display:block;color:#64748b;margin-top:2px"><?= html_escape(mb_strimwidth($r['perihal'] ?? '', 0, 40, '...')) ?></small>
                        </td>
                        <td>
                            <b style="color:#0f172a"><?= html_escape($r['unit_terkait'] ?? '-') ?></b>
                        </td>
                        <td>
                            <div style="font-size:13px;color:#1e293b;line-height:1.4;white-space:pre-wrap">
                                <?= html_escape($r['isi_perkembangan'] ?? '') ?></div>
                            <?php if ($statusTerbaru !== 'PERKEMBANGAN'): ?>
                            <span class="status blue" style="font-size:10px;margin-top:3px">
                                Status: <?= html_escape($renderStatusText($statusTerbaru)) ?>
                            </span>
                            <?php endif; ?>
                            <?php if (!empty($r['batas_waktu'])): ?>
                            <span style="font-size:11px;color:#64748b;margin-left:6px">
                                Batas waktu: <?= date('d/m/Y', strtotime((string)$r['batas_waktu'])) ?>
                            </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span style="font-weight:600;color:#334155;font-size:12px">
                                👤 <?= html_escape($r['nama_petugas'] ?? 'Petugas ULA') ?>
                            </span>
                        </td>
                        <td style="text-align:center;white-space:nowrap">
                            <?php if ($canManage): ?>
                            <button type="button" class="btn small btn-edit-riwayat"
                                style="background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;margin-right:4px"
                                data-entry-id="<?= (int)$r['entry_id'] ?>" data-jenis="<?= html_escape($jenisKode) ?>"
                                data-agenda="<?= html_escape($r['nomor_agenda'] ?? '') ?>"
                                data-waktu="<?= html_escape(!empty($r['waktu_catat']) ? date('Y-m-d\TH:i', strtotime($r['waktu_catat'])) : '') ?>"
                                data-batas="<?= html_escape((string)($r['batas_waktu'] ?? '')) ?>"
                                data-status="<?= html_escape($statusTerbaru) ?>"
                                data-isi="<?= html_escape($r['isi_perkembangan'] ?? '') ?>"
                                title="Edit catatan riwayat ini">
                                ✏️ Edit
                            </button>
                            <?php endif; ?>
                            <a href="<?= site_url('tracking?q=' . urlencode($r['nomor_agenda'] ?? '')) ?>"
                                target="_blank" class="btn small"
                                style="background:#f1f5f9;border:1px solid #cbd5e1;color:#1e293b"
                                title="Buka tampilan publik surat ini">
                                🔍 Lacak
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($rows)): ?>
        <div class="mr-pagination" id="riwayatPagination">
            <span id="mrPageInfo"></span>
            <div class="mr-pagination-btns" id="mrPageButtons"></div>
        </div>
        <?php endif; ?>
    </section>

    <script>
    (function() {
        var perPage = <?= (int)$perPage ?>;
        var rows = Array.prototype.slice.call(document.querySelectorAll('#riwayatTable tbody tr.mr-row'));
        var infoEl = document.getElementById('mrPageInfo');
        var btnsEl = document.getElementById('mrPageButtons');
        if (!rows.length || !infoEl || !btnsEl) return;

        var totalPages = Math.max(1, Math.ceil(rows.length / perPage));
        var currentPage = 1;

        function renderPage(page) {
            currentPage = Math.min(Math.max(1, page), totalPages);
            var start = (currentPage - 1) * perPage;
            var end = start + perPage;

            rows.forEach(function(tr, idx) {
                tr.style.display = (idx >= start && idx < end) ? '' : 'none';
            });

            infoEl.textContent = 'Menampilkan ' + (start + 1) + '–' + Math.min(end, rows.length) + ' dari ' + rows
                .length + ' riwayat';

            btnsEl.innerHTML = '';
            var prevBtn = document.createElement('button');
            prevBtn.type = 'button';
            prevBtn.className = 'mr-page-btn';
            prevBtn.textContent = '‹';
            prevBtn.disabled = currentPage === 1;
            prevBtn.addEventListener('click', function() {
                renderPage(currentPage - 1);
            });
            btnsEl.appendChild(prevBtn);

            for (var p = 1; p <= totalPages; p++) {
                (function(pageNum) {
                    var b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'mr-page-btn' + (pageNum === currentPage ? ' active' : '');
                    b.textContent = String(pageNum);
                    b.addEventListener('click', function() {
                        renderPage(pageNum);
                    });
                    btnsEl.appendChild(b);
                })(p);
            }

            var nextBtn = document.createElement('button');
            nextBtn.type = 'button';
            nextBtn.className = 'mr-page-btn';
            nextBtn.textContent = '›';
            nextBtn.disabled = currentPage === totalPages;
            nextBtn.addEventListener('click', function() {
                renderPage(currentPage + 1);
            });
            btnsEl.appendChild(nextBtn);
        }

        renderPage(1);
    })();
    </script>

    <?php if ($canManage): ?>
    <div id="modalEditRiwayat"
        style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.52);backdrop-filter:blur(3px);z-index:9999;align-items:center;justify-content:center;padding:16px">
        <div class="mr-modal-card">
            <div
                style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid #e2e8f0">
                <h2 style="margin:0;font-size:17px;color:#0f2744;font-weight:700">Edit Catatan Riwayat Perkembangan</h2>
                <button type="button" id="btnCloseEditRiwayat"
                    style="background:none;border:none;font-size:20px;line-height:1;cursor:pointer;color:#64748b">&times;</button>
            </div>
            <form method="post" action="<?= site_url('monitoring/update_riwayat') ?>">
                <input type="hidden" name="csrf_token"
                    value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
                <input type="hidden" name="action" value="edit_riwayat">
                <input type="hidden" name="entry_id" id="editEntryId">
                <input type="hidden" name="jenis_kode" id="editJenisKode">
                <input type="hidden" name="filter_jenis" value="<?= html_escape($filterJenis) ?>">
                <input type="hidden" name="filter_q" value="<?= html_escape($search) ?>">

                <div
                    style="margin-bottom:12px;padding:9px 12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:9px;font-size:12px;color:#334155">
                    Nomor Agenda: <b id="editAgendaLabel">-</b>
                </div>

                <label id="editWaktuWrap"
                    style="display:block;margin-bottom:12px;font-size:13px;font-weight:600;color:#334155">
                    Waktu Pencatatan
                    <input type="datetime-local" name="waktu_catat" id="editWaktuCatat" required style="margin-top:5px">
                </label>

                <label id="editBatasWrap"
                    style="display:none;margin-bottom:12px;font-size:13px;font-weight:600;color:#334155">
                    Batas Waktu Tindak Lanjut
                    <input type="date" name="batas_waktu" id="editBatasWaktu" style="margin-top:5px">
                </label>

                <label id="editStatusWrap"
                    style="display:block;margin-bottom:12px;font-size:13px;font-weight:600;color:#334155">
                    Status Perkembangan
                    <select name="status_baru" id="editStatusBaru" data-no-search style="margin-top:5px">
                        <?php foreach ($statusSmOptions as $stOpt): ?>
                        <option value="<?= html_escape($stOpt) ?>"><?= html_escape($renderStatusText($stOpt)) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label style="display:block;margin-bottom:16px;font-size:13px;font-weight:600;color:#334155">
                    Catatan Perkembangan
                    <textarea name="isi_perkembangan" id="editIsiPerkembangan" rows="4" required
                        style="margin-top:5px"></textarea>
                </label>

                <div
                    style="display:flex;justify-content:flex-end;gap:8px;padding-top:12px;border-top:1px solid #e2e8f0">
                    <button type="button" id="btnCancelEditRiwayat" class="btn"
                        style="background:#f1f5f9;border:1px solid #cbd5e1;color:#334155">Batal</button>
                    <button type="submit" class="btn primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    <script>
    (function() {
        var modal = document.getElementById('modalEditRiwayat');
        if (!modal) return;
        var elId = document.getElementById('editEntryId');
        var elJenis = document.getElementById('editJenisKode');
        var elAgenda = document.getElementById('editAgendaLabel');
        var elWaktuWrap = document.getElementById('editWaktuWrap');
        var elWaktu = document.getElementById('editWaktuCatat');
        var elBatasWrap = document.getElementById('editBatasWrap');
        var elBatas = document.getElementById('editBatasWaktu');
        var elStatusWrap = document.getElementById('editStatusWrap');
        var elStatus = document.getElementById('editStatusBaru');
        var elIsi = document.getElementById('editIsiPerkembangan');

        function closeModal() {
            modal.style.display = 'none';
        }

        document.querySelectorAll('.btn-edit-riwayat').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var jenis = btn.getAttribute('data-jenis') || '';
                elId.value = btn.getAttribute('data-entry-id') || '';
                elJenis.value = jenis;
                elAgenda.textContent = btn.getAttribute('data-agenda') || '-';
                elWaktu.value = btn.getAttribute('data-waktu') || '';
                elBatas.value = btn.getAttribute('data-batas') || '';
                elIsi.value = btn.getAttribute('data-isi') || '';

                if (jenis === 'DISPOSISI_TUJUAN') {
                    elWaktuWrap.style.display = 'none';
                    elWaktu.required = false;
                    elBatasWrap.style.display = 'block';
                    elStatusWrap.style.display = 'block';
                    elStatus.value = btn.getAttribute('data-status') || 'DIDISTRIBUSIKAN';
                } else if (jenis === 'SURAT_MASUK') {
                    elWaktuWrap.style.display = 'block';
                    elWaktu.required = true;
                    elBatasWrap.style.display = 'none';
                    elStatusWrap.style.display = 'block';
                    elStatus.value = btn.getAttribute('data-status') || 'DALAM_PROSES';
                } else {
                    elWaktuWrap.style.display = 'block';
                    elWaktu.required = true;
                    elBatasWrap.style.display = 'none';
                    elStatusWrap.style.display = 'none';
                }
                modal.style.display = 'flex';
            });
        });

        document.getElementById('btnCloseEditRiwayat').addEventListener('click', closeModal);
        document.getElementById('btnCancelEditRiwayat').addEventListener('click', closeModal);
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeModal();
        });
    })();
    </script>
    <?php endif; ?>
</div>