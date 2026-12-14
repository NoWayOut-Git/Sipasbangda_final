<?php
$notice = isset($notice) ? $notice : '';
$error = isset($error) ? $error : '';
$q = isset($q) ? $q : '';
$filter = isset($filter) ? $filter : '';
$tipe = isset($tipe) ? $tipe : '';
$isSearching = ($q !== '' || $tipe !== '');

$kategoriLabel = isset($kategoriLabel) ? $kategoriLabel : [];
$tipeOpts = [
    'SURAT_MASUK' => 'Surat Eksternal',
    'SURAT_KELUAR' => 'Surat Internal',
    'MONITORING' => 'Bukti tindak lanjut'
];

$tabs = [
    '' => 'Semua',
    'DIRJEN' => 'Disposisi Dirjen',
    'SESDITJEN' => 'Disposisi Sesditjen',
    'TUPIM' => 'Disposisi Kasubbag TU Pimpinan',
    'LAIN' => 'Dokumen lainnya'
];

$incoming = isset($incoming) ? $incoming : [];
$outgoing = isset($outgoing) ? $outgoing : [];
$updates = isset($updates) ? $updates : [];
$files = isset($files) ? $files : [];

$keep = [];
if ($q !== '') $keep['q'] = $q;
if ($tipe !== '') $keep['tipe'] = $tipe;

$tabUrl = function ($key) use ($keep) {
    $params = $keep;
    if ($key !== '') {
        $params = array_merge(['f' => $key], $params);
    }
    return site_url('arsip') . ($params ? '?' . http_build_query($params) : '');
};
?>

<style>
    .ars-page {
        --ars-surface: #ffffff;
        --ars-border: #e2e8f0;
        --ars-text: #0f172a;
        --ars-muted: #64748b;
        --ars-navy: #0f2744;
        --ars-blue: #1d4ed8;
        color: var(--ars-text);
    }

    .ars-page h1 {
        margin: 0 0 6px;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--ars-navy);
    }

    .ars-page .muted {
        color: var(--ars-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .ars-page .notice {
        padding: 12px 16px;
        border-radius: 10px;
        margin: 12px 0;
        font-size: 13px;
        font-weight: 600;
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #86efac;
    }

    .ars-page .notice.err {
        background: #fef2f2;
        color: #991b1b;
        border-color: #fecaca;
    }

    .ars-page .panel.pad {
        background: var(--ars-surface);
        border: 1px solid var(--ars-border);
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
    }

    .ars-page .panel.pad h2 {
        margin: 0 0 14px;
        font-size: 16px;
        font-weight: 700;
        color: var(--ars-navy);
        letter-spacing: -0.01em;
    }

    .ars-page .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
    }

    .ars-page label {
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
    }

    .ars-page input[type="search"],
    .ars-page input[type="file"],
    .ars-page select {
        width: 100%;
        box-sizing: border-box;
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #ffffff;
        color: var(--ars-text);
        font-family: inherit;
        font-size: 13px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .ars-page input[type="search"]:focus,
    .ars-page input[type="file"]:focus,
    .ars-page select:focus {
        outline: none;
        border-color: var(--ars-blue);
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
    }

    .ars-page .field-hint {
        font-size: 11px;
        font-weight: 400;
        color: var(--ars-muted);
    }

    .ars-page .btn {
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

    .ars-page .btn:active {
        transform: scale(0.98);
    }

    .ars-page .btn.primary {
        background: linear-gradient(135deg, var(--ars-navy) 0%, var(--ars-blue) 100%);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18);
    }

    .ars-page .btn.primary:hover {
        filter: brightness(1.06);
    }

    .ars-page .btn.small {
        padding: 6px 11px;
        font-size: 12px;
        border-radius: 999px;
    }

    .ars-page .table-wrap {
        overflow-x: auto;
        border: 1px solid var(--ars-border);
        border-radius: 11px;
    }

    .ars-page table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .ars-page thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px;
        border-bottom: 1px solid var(--ars-border);
        text-align: left;
    }

    .ars-page tbody td {
        padding: 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .ars-page tbody tr:last-child td {
        border-bottom: none;
    }

    .ars-page tbody tr {
        transition: background-color 0.14s ease;
    }

    .ars-page tbody tr:hover {
        background-color: #f8fafc;
    }

    .ars-page tbody td small {
        display: block;
        color: var(--ars-muted);
        margin-top: 2px;
    }

    .ars-page .empty {
        text-align: center;
        padding: 32px 16px !important;
        color: var(--ars-muted);
        font-style: italic;
    }

    .ars-page .action-link {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        color: #1d4ed8;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        text-decoration: none;
        transition: background-color 0.14s ease;
    }

    .ars-page .action-link:hover {
        background: #dbeafe;
    }
</style>

<div class="ars-page">
    <h1>Arsip Digital</h1>

    <p class="muted">
        Penyimpanan dokumen PDF surat eksternal, surat internal,
        dan bukti tindak lanjut. File disimpan dengan nama acak
        dan tidak dapat diakses langsung melalui URL.
    </p>

    <?php if ($notice): ?>
        <div class="notice">
            <?= html_escape($notice) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="notice err">
            <?= html_escape($error) ?>
        </div>
    <?php endif; ?>

    <section class="panel pad">

        <h2>Unggah dokumen</h2>

        <form method="post"
              action="<?= site_url('arsip/upload') ?>"
              enctype="multipart/form-data">

            <input type="hidden"
                   name="<?= $this->security->get_csrf_token_name() ?>"
                   value="<?= $this->security->get_csrf_hash() ?>">

            <div class="form-grid">

                <label>
                    Jenis arsip *
                    <select name="entity_type" id="entity_type" required>
                        <option value="SURAT_MASUK">Surat Eksternal</option>
                        <option value="SURAT_KELUAR">Surat Internal</option>
                        <option value="MONITORING">Bukti tindak lanjut</option>
                    </select>
                </label>

                <label>
                    Surat / riwayat *
                    <select name="entity_id" id="entity_id" required>
                        <option value="">Pilih data</option>

                        <?php foreach ($incoming as $r): ?>
                            <option data-type="SURAT_MASUK"
                                    value="<?= (int) $r['id'] ?>">
                                <?= html_escape($r['nomor_agenda'] . ' — ' . $r['perihal']) ?>
                            </option>
                        <?php endforeach; ?>

                        <?php foreach ($outgoing as $r): ?>
                            <option data-type="SURAT_KELUAR"
                                    value="<?= (int) $r['id'] ?>">
                                <?= html_escape($r['nomor_agenda'] . ' — ' . $r['perihal']) ?>
                            </option>
                        <?php endforeach; ?>

                        <?php foreach ($updates as $r): ?>
                            <option data-type="MONITORING"
                                    value="<?= (int) $r['id'] ?>">
                                <?= html_escape(
                                    $r['nomor_agenda'] . ' — ' .
                                    $r['unit_name'] . ' — ' .
                                    date('d-m-Y H:i', strtotime($r['tanggal_informasi']))
                                ) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </label>

                <label>
                    Kategori dokumen *
                    <select name="kategori_file"
                            id="kategori_file"
                            required>
                    </select>
                </label>

                <label>
                    File PDF *
                    <input type="file"
                           name="dokumen"
                           accept="application/pdf,.pdf"
                           required>

                    <span class="field-hint">
                        Maksimal 10 MB. Untuk tahap ini hanya PDF.
                    </span>
                </label>

            </div>

            <p style="margin:14px 0 0">
                <button class="btn primary" type="submit">
                    Unggah dan arsipkan
                </button>
            </p>

        </form>

    </section>

    <section class="panel pad" style="margin-top:18px">

        <h2>Daftar arsip digital</h2>

        <form method="get"
              action="<?= site_url('arsip') ?>"
              style="display:flex;gap:8px;flex-wrap:wrap;align-items:flex-end;margin:10px 0 12px;padding:12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px">

            <?php if ($filter !== ''): ?>
                <input type="hidden"
                       name="f"
                       value="<?= html_escape($filter) ?>">
            <?php endif; ?>

            <label style="flex:2 1 260px;margin:0">
                Cari
                <input type="search"
                       name="q"
                       value="<?= html_escape($q) ?>"
                       maxlength="100"
                       placeholder="Nomor agenda, nomor surat, asal surat, perihal, nama file, No. Agenda Sesditjen">
            </label>

            <label style="flex:1 1 150px;margin:0">
                Jenis arsip
                <select name="tipe">

                    <option value="">Semua jenis</option>

                    <?php foreach ($tipeOpts as $k => $lbl): ?>
                        <option value="<?= html_escape($k) ?>"
                            <?= $tipe === $k ? 'selected' : '' ?>>
                            <?= html_escape($lbl) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </label>

            <div style="display:flex;gap:6px">

                <button class="btn primary" type="submit">
                    Cari
                </button>

                <?php if ($isSearching): ?>
                    <a class="btn"
                       href="<?= $filter !== ''
                           ? site_url('arsip') . '?f=' . urlencode($filter)
                           : site_url('arsip') ?>"
                       style="background:#fff;border:1px solid #cbd5e1;color:#334155">
                        Reset
                    </a>
                <?php endif; ?>

            </div>

        </form>

        <?php if ($isSearching): ?>
            <p class="muted" style="margin:0 0 8px;font-size:13px">

                Ditemukan <b><?= count($files) ?></b> dokumen

                <?= count($files) >= 200
                    ? '(ditampilkan maksimal 200, persempit pencarian)'
                    : '' ?>.

            </p>
        <?php endif; ?>

        <div style="display:flex;gap:6px;flex-wrap:wrap;margin:8px 0 12px">

            <?php foreach ($tabs as $k => $lbl): ?>

                <a href="<?= html_escape($tabUrl($k)) ?>"
                   class="btn small"
                   style="<?= $filter === $k
                       ? 'background:#2563eb;color:#fff'
                       : 'background:#f1f5f9;border:1px solid #cbd5e1;color:#334155' ?>">

                    <?= html_escape($lbl) ?>

                </a>

            <?php endforeach; ?>

        </div>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Tanggal unggah</th>
                        <th>Nomor agenda / perihal</th>
                        <th>Kategori</th>
                        <th>Nama file</th>
                        <th>Versi</th>
                        <th>Ukuran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($files as $f): ?>

                        <tr>

                            <td>
                                <?= html_escape(
                                    date('d-m-Y H:i', strtotime($f['created_at']))
                                ) ?>
                            </td>

                            <td>
                                <b>
                                    <?= html_escape($f['nomor_agenda']) ?>
                                </b>

                                <small>
                                    <?= html_escape($f['perihal']) ?>
                                </small>
                            </td>

                            <td>
                                <?= html_escape(
                                    isset($kategoriLabel[$f['kategori']])
                                        ? $kategoriLabel[$f['kategori']]
                                        : $f['kategori']
                                ) ?>
                            </td>

                            <td>
                                <?= html_escape($f['original_name']) ?>
                            </td>

                            <td>
                                <?= html_escape((string) $f['versi']) ?>
                            </td>

                            <td>
                                <?= number_format(
                                    (int) $f['size_bytes'] / 1024,
                                    1,
                                    ',',
                                    '.'
                                ) ?> KB
                            </td>

                            <td>
                                <a class="action-link"
                                   href="<?= site_url(
                                       'arsip/download/' .
                                       rawurlencode($f['tipe']) . '/' .
                                       (int) $f['file_id']
                                   ) ?>">
                                    Unduh
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>


                    <?php if (empty($files)): ?>

                        <tr>
                            <td colspan="7" class="empty">

                                <?= $isSearching
                                    ? 'Tidak ada dokumen yang cocok dengan pencarian.'
                                    : 'Belum ada dokumen diarsipkan.' ?>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>
</div>

<script>
const typeSelect = document.getElementById('entity_type');
const entitySelect = document.getElementById('entity_id');
const categorySelect = document.getElementById('kategori_file');

const categories = {
    SURAT_MASUK: [
        ['SURAT_ASLI', 'Surat asli'],
        ['LAMPIRAN', 'Lampiran'],
        ['DISPOSISI_DIRJEN', 'Disposisi Dirjen'],
        ['DISPOSISI_SESDITJEN', 'Disposisi Sesditjen'],
        ['DISPOSISI_TUPIM', 'Disposisi Kasubbag TU Pimpinan'],
        ['DISPOSISI_LAINNYA', 'Disposisi pimpinan lainnya'],
        ['BUKTI_TINDAK_LANJUT', 'Bukti tindak lanjut'],
        ['LAINNYA', 'Lainnya']
    ],

    SURAT_KELUAR: [
        ['KONSEP', 'Konsep'],
        ['FINAL', 'Dokumen final'],
        ['LAMPIRAN', 'Lampiran'],
        ['BUKTI_PENGIRIMAN', 'Bukti pengiriman'],
        ['LAINNYA', 'Lainnya']
    ],

    MONITORING: [
        ['BUKTI_TINDAK_LANJUT', 'Bukti tindak lanjut']
    ]
};

function refreshOptions() {

    const type = typeSelect.value;

    Array.from(entitySelect.options).forEach(option => {

        if (option.value) {
            option.hidden = option.dataset.type !== type;
        }

    });

    entitySelect.value = '';
    categorySelect.innerHTML = '';

    categories[type].forEach(([value, label]) => {

        const option = document.createElement('option');

        option.value = value;
        option.textContent = label;

        categorySelect.appendChild(option);

    });

}

typeSelect.addEventListener('change', refreshOptions);

refreshOptions();
</script>