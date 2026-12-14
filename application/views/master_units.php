<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
// Variabel pendukung dengan nilai default/fallback agar view tetap aman jika belum dipassing Controller
$parents = $parents ?? [];
$rows    = $rows ?? [];
?>

<style>
.munit-page {
    --mu-surface: #ffffff;
    --mu-border: #e2e8f0;
    --mu-text: #0f172a;
    --mu-muted: #64748b;
    --mu-navy: #0f2744;
    --mu-blue: #1d4ed8;
    color: var(--mu-text);
}

.munit-page h1 {
    margin: 0 0 4px;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--mu-navy);
}

.munit-page .muted {
    color: var(--mu-muted);
    font-size: 13px;
    line-height: 1.5;
    margin: 0 0 14px;
}

.munit-page .panel.pad {
    background: var(--mu-surface);
    border: 1px solid var(--mu-border);
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04);
}

.munit-page .panel.pad h2 {
    margin: 0 0 14px;
    font-size: 16px;
    font-weight: 700;
    color: var(--mu-navy);
    letter-spacing: -0.01em;
}

.munit-page .form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 14px;
}

.munit-page label {
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    color: #334155;
}

.munit-page input[type="text"],
.munit-page input:not([type]),
.munit-page select {
    width: 100%;
    box-sizing: border-box;
    padding: 8px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    background: #ffffff;
    color: var(--mu-text);
    font-family: inherit;
    font-size: 13px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.munit-page input:focus,
.munit-page select:focus {
    outline: none;
    border-color: var(--mu-blue);
    box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
}

.munit-page .btn {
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

.munit-page .btn:active {
    transform: scale(0.98);
}

.munit-page .btn.primary {
    background: linear-gradient(135deg, var(--mu-navy) 0%, var(--mu-blue) 100%);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(29, 78, 216, 0.18);
}

.munit-page .btn.primary:hover {
    filter: brightness(1.06);
}

.munit-page .table-wrap {
    overflow-x: auto;
    border: 1px solid var(--mu-border);
    border-radius: 11px;
}

.munit-page table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.munit-page thead th {
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 12px;
    border-bottom: 1px solid var(--mu-border);
    text-align: left;
}

.munit-page tbody td {
    padding: 12px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.munit-page tbody tr:last-child td {
    border-bottom: none;
}

.munit-page tbody tr {
    transition: background-color 0.14s ease;
}

.munit-page tbody tr:hover {
    background-color: #f8fafc;
}

.munit-page .empty {
    text-align: center;
    padding: 32px 16px !important;
    color: var(--mu-muted);
    font-style: italic;
}

.munit-page .badge-aktif {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    background: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.munit-page .badge-nonaktif {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}
</style>

<div class="munit-page">
    <h1>Master Unit Organisasi</h1>
    <p class="muted">Master unit Eselon I/II dan unit internal yang menjadi objek monitoring. Unit tujuan tidak dibuatkan akun aplikasi.</p>

    <section class="panel pad">
        <h2>Tambah unit</h2>
        <form method="post" action="<?= site_url('master_units/store') ?>">
            <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
            <div class="form-grid">
                <label>
                    Kode unit *
                    <input name="unit_code" required maxlength="30">
                </label>
                <label>
                    Nama unit *
                    <input name="unit_name" required maxlength="180">
                </label>
                <label>
                    Tingkatan
                    <select name="level_unit">
                        <option value="ESELON_I">Eselon I</option>
                        <option value="ESELON_II">Eselon II</option>
                        <option value="INTERNAL">Internal</option>
                        <option value="EKSTERNAL">Eksternal</option>
                        <option value="LAINNYA">Lainnya</option>
                    </select>
                </label>
                <label>
                    Unit induk
                    <select name="parent_id">
                        <option value="">Tanpa induk</option>
                        <?php foreach ($parents as $p): ?>
                            <option value="<?= (int)$p['id'] ?>"><?= html_escape($p['unit_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <p style="margin:14px 0 0"><button type="submit" class="btn primary">Tambah unit</button></p>
        </form>
    </section>

    <section class="panel pad" style="margin-top:18px">
        <h2>Daftar unit</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama unit</th>
                        <th>Tingkatan</th>
                        <th>Unit induk</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="5" class="empty">Belum ada data unit organisasi.</td>
                        </tr>
                    <?php else: foreach ($rows as $r): 
                        $aktif = !empty($r['is_active']) && in_array((string)$r['is_active'], ['1', 'true', 't', 'TRUE', 'Y', 'y'], true);
                    ?>
                        <tr>
                            <td><b><?= html_escape($r['unit_code'] ?? '') ?></b></td>
                            <td><?= html_escape($r['unit_name'] ?? '') ?></td>
                            <td><?= html_escape($r['level_unit'] ?? '') ?></td>
                            <td><?= html_escape($r['parent_name'] ?? '-') ?></td>
                            <td>
                                <span class="<?= $aktif ? 'badge-aktif' : 'badge-nonaktif' ?>">
                                    <?= $aktif ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>