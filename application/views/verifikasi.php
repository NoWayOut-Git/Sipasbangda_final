<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$incoming = $incoming ?? [];
$outgoing = $outgoing ?? [];
$history  = $history ?? [];
?>

<h1>Verifikasi dan Persetujuan Surat</h1>
<p class="muted">Pemeriksaan administrasi surat eksternal, pemeriksaan konsep surat internal, dan pencatatan persetujuan. Keputusan tercatat permanen dalam riwayat aplikasi.</p>

<section class="panel pad">
    <h2>Verifikasi surat eksternal</h2>
    <p class="muted">Verifikasi administrasi bukan pengganti disposisi atau persetujuan substansi pimpinan.</p>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Agenda / Nomor surat</th>
                    <th>Asal / Perihal</th>
                    <th>Tanggal</th>
                    <th>Sifat</th>
                    <th>Dokumen</th>
                    <th>Status</th>
                    <th>Keputusan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($incoming as $r): ?>
                    <tr>
                        <td><b><?= html_escape($r['nomor_agenda'] ?? '') ?></b><small><?= html_escape($r['nomor_surat'] ?? '') ?></small></td>
                        <td><?= html_escape($r['asal_nama'] ?? '') ?><small><?= html_escape($r['perihal'] ?? '') ?></small></td>
                        <td><?= html_escape($r['tanggal_surat'] ?? '') ?><small>Diterima: <?= html_escape($r['tanggal_terima'] ?? '') ?></small></td>
                        <td><?= html_escape($r['sifat_surat'] ?? '') ?></td>
                        <td><?= ((int)($r['jumlah_file'] ?? 0)) ?> file</td>
                        <td><?= html_escape(function_exists('status_text') ? status_text($r['status'] ?? '') : ($r['status'] ?? '')) ?></td>
                        <td>
                            <form method="post" action="<?= site_url('verifikasi/store') ?>" class="review-form">
                                <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
                                <input type="hidden" name="entity_type" value="SURAT_MASUK">
                                <input type="hidden" name="entity_id" value="<?= (int)$r['id'] ?>">
                                <select name="action">
                                    <option value="VERIFIKASI">Verifikasi</option>
                                    <option value="KEMBALIKAN">Kembalikan untuk perbaikan</option>
                                </select>
                                <input name="notes" required minlength="5" placeholder="Catatan pemeriksaan">
                                <button class="btn primary small">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(!$incoming): ?>
                    <tr><td colspan="7" class="empty">Tidak ada surat eksternal yang menunggu verifikasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel pad" style="margin-top:18px">
    <h2>Pemeriksaan dan persetujuan surat internal</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Agenda</th>
                    <th>Tujuan / Perihal</th>
                    <th>Nomor surat resmi</th>
                    <th>Dokumen</th>
                    <th>Status</th>
                    <th>Keputusan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($outgoing as $r): 
                    $statusSk = $r['status'] ?? '';
                ?>
                    <tr>
                        <td><b><?= html_escape($r['nomor_agenda'] ?? '') ?></b></td>
                        <td><?= html_escape($r['tujuan_nama'] ?? '') ?><small><?= html_escape($r['perihal'] ?? '') ?></small></td>
                        <td><?= html_escape($r['nomor_surat'] ?: 'Belum ada') ?></td>
                        <td><?= ((int)($r['jumlah_file'] ?? 0)) ?> file</td>
                        <td><?= html_escape(function_exists('status_text') ? status_text($statusSk) : $statusSk) ?></td>
                        <td>
                            <form method="post" action="<?= site_url('verifikasi/store') ?>" class="review-form">
                                <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">
                                <input type="hidden" name="entity_type" value="SURAT_KELUAR">
                                <input type="hidden" name="entity_id" value="<?= (int)$r['id'] ?>">
                                <select name="action">
                                    <?php if($statusSk === 'KONSEP'): ?>
                                        <option value="PERIKSA">Periksa konsep</option>
                                    <?php elseif($statusSk === 'DIPERIKSA'): ?>
                                        <option value="REVISI">Minta revisi</option>
                                        <option value="SETUJUI">Ajukan persetujuan / setujui</option>
                                    <?php else: ?>
                                        <option value="SETUJUI">Setujui</option>
                                        <option value="TOLAK">Tolak / kembalikan</option>
                                    <?php endif; ?>
                                </select>
                                <input name="notes" required minlength="5" placeholder="Catatan pemeriksaan/keputusan">
                                <button class="btn primary small">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(!$outgoing): ?>
                    <tr><td colspan="6" class="empty">Tidak ada surat internal dalam antrean pemeriksaan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel pad" style="margin-top:18px">
    <h2>Riwayat keputusan</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Jenis</th>
                    <th>ID data</th>
                    <th>Keputusan</th>
                    <th>Catatan</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($history as $h): ?>
                    <tr>
                        <td><?= html_escape($h['created_at'] ?? '') ?></td>
                        <td><?= html_escape($h['entity_type'] ?? '') ?></td>
                        <td><?= html_escape((string)($h['entity_id'] ?? '')) ?></td>
                        <td><?= html_escape($h['action'] ?? '') ?></td>
                        <td><?= html_escape($h['notes'] ?? '') ?></td>
                        <td><?= html_escape($h['name'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if(!$history): ?>
                    <tr><td colspan="6">Belum ada keputusan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<style>
.review-form { display: grid; gap: 6px; min-width: 210px; }
.review-form input, .review-form select { padding: 7px; border: 1px solid #d6e0ea; border-radius: 6px; max-width: 260px; }
</style>