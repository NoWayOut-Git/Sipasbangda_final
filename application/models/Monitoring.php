<?php 
defined('BASEPATH') OR exit('No direct script access allowed');


/**
 * Monitoring: pantauan disposisi per unit (surat eksternal), surat internal, dan riwayat.
 * edit_riwayat() harus dipanggil di dalam transaksi.
 *
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 */

class Monitoring extends CI_Model{
    //status yang sah pada disposisi / monitoring updates 

    const STATUS_TARGET = [
         'BELUM_DIDISTRIBUSIKAN', 'DIDISTRIBUSIKAN', 'DITERIMA', 'DALAM_PROSES',
        'MENUNGGU_VERIFIKASI', 'SELESAI', 'DITUTUP', 'DIBATALKAN',
     ];

      // ---------- Daftar monitoring (monitoring.php) ----------

    // monitoring.php. tab surat eksternal: penugasan disposisi per unit
    public function list_targets($q = '', $status = '', $unit_id = 0, $limit = 200) {
        $this->db->select(
            "dt.id AS target_id, dt.status AS status_target, dt.batas_waktu, dt.catatan AS catatan_target,
             u.unit_name, u.unit_code,
             sm.id AS sm_id, sm.nomor_agenda, sm.nomor_surat, sm.perihal,
             d.tingkat_pemberi_arahan, d.nama_pemberi_arahan,
             (SELECT COUNT(*) FROM monitoring_updates mu WHERE mu.disposisi_tujuan_id = dt.id) AS count_updates,
             (SELECT mu.tanggal_informasi FROM monitoring_updates mu WHERE mu.disposisi_tujuan_id = dt.id ORDER BY mu.id DESC LIMIT 1) AS last_update_waktu",
            FALSE
        )->from('disposisi_tujuan dt')
         ->join('disposisi d', 'd.id = dt.disposisi_id')
         ->join('surat_masuk sm', 'sm.id = d.surat_masuk_id')
         ->join('units u', 'u.id = dt.unit_id');

        if ($q !== '') {
            $lk = $this->db->escape('%' . $q . '%');
            $this->db->where(
                "(sm.nomor_agenda ILIKE {$lk} OR sm.nomor_surat ILIKE {$lk} OR sm.perihal ILIKE {$lk}
                  OR u.unit_name ILIKE {$lk} OR u.unit_code ILIKE {$lk}
                  OR d.tingkat_pemberi_arahan ILIKE {$lk} OR d.nama_pemberi_arahan ILIKE {$lk}
                  OR dt.catatan ILIKE {$lk})",
                NULL, FALSE
            );
        }
        if ($status !== '')       $this->db->where('dt.status', $status);
        if ((int)$unit_id > 0)    $this->db->where('dt.unit_id', (int)$unit_id);

        // Yang belum selesai di atas, lalu yang batas waktunya paling dekat
        return $this->db
            ->order_by("(dt.status IN ('SELESAI', 'DITUTUP', 'DIBATALKAN'))", '', FALSE)
            ->order_by('(dt.batas_waktu IS NULL)', '', FALSE)
            ->order_by('dt.batas_waktu', 'ASC')
            ->order_by('dt.id', 'DESC')
            ->limit((int)$limit)
            ->get()->result_array();
    }

    //MONITORING, TAB SURAT INTERNAL
     public function list_surat_keluar($q = '', $status = '', $unit_id = 0, $limit = 200) {
        $this->db->select(
            "sk.*, up.unit_name AS nama_direktorat, up.unit_code AS kode_direktorat,
             (SELECT COUNT(*) FROM surat_keluar_keterangan_histories kh WHERE kh.surat_keluar_id = sk.id) AS count_histories,
             (SELECT kh.created_at FROM surat_keluar_keterangan_histories kh WHERE kh.surat_keluar_id = sk.id ORDER BY kh.id DESC LIMIT 1) AS last_update_waktu",
            FALSE
        )->from('surat_keluar sk')->join('units up', 'up.id = sk.unit_pengolah_id', 'left');

        if ($q !== '') {
            $lk = $this->db->escape('%' . $q . '%');
            $this->db->where(
                "(sk.nomor_agenda ILIKE {$lk} OR sk.nomor_nota_dinas ILIKE {$lk} OR sk.perihal ILIKE {$lk}
                  OR sk.keterangan ILIKE {$lk} OR up.unit_name ILIKE {$lk} OR up.unit_code ILIKE {$lk})",
                NULL, FALSE
            );
        }
        if ($status !== '')       $this->db->where('sk.status', $status);
        if ((int)$unit_id > 0)    $this->db->where('sk.unit_pengolah_id', (int)$unit_id);

        // Yang sudah dikirim/diarsipkan di bawah, lalu terbaru dulu
        return $this->db
            ->order_by("(sk.status IN ('DIKIRIM', 'DIARSIPKAN'))", '', FALSE)
            ->order_by('sk.created_at', 'DESC')
            ->limit((int)$limit)
            ->get()->result_array();
    }

    //----------- riwayat perkembangan 
     public function get_history_feed($jenis = 'all', $search = '') {
        // Surat eksternal: catatan monitoring_updates
        $sm = "SELECT mu.id AS entry_id, 'SURAT_MASUK' AS jenis_kode, 'Surat Eksternal' AS jenis_label,
                      sm.id AS ref_id, sm.nomor_agenda, sm.perihal, u.unit_name AS unit_terkait,
                      mu.tanggal_informasi AS waktu_catat, mu.status_baru AS status_terbaru,
                      dt.batas_waktu AS batas_waktu, mu.catatan AS isi_perkembangan, usr.name AS nama_petugas
               FROM monitoring_updates mu
               JOIN disposisi_tujuan dt ON dt.id = mu.disposisi_tujuan_id
               JOIN units u ON u.id = dt.unit_id
               JOIN disposisi d ON d.id = dt.disposisi_id
               JOIN surat_masuk sm ON sm.id = d.surat_masuk_id
               LEFT JOIN users usr ON usr.id = mu.dicatat_oleh";

        // Disposisi unit yang belum punya catatan monitoring
        $dt = "SELECT dt.id AS entry_id, 'DISPOSISI_TUJUAN' AS jenis_kode, 'Disposisi Unit' AS jenis_label,
                      sm.id AS ref_id, sm.nomor_agenda, sm.perihal, u.unit_name AS unit_terkait,
                      COALESCE(dt.tanggal_distribusi, d.tanggal_disposisi, dt.created_at) AS waktu_catat,
                      dt.status AS status_terbaru, dt.batas_waktu AS batas_waktu,
                      COALESCE(NULLIF(dt.catatan, ''), d.instruksi, 'Disposisi didistribusikan ke unit tujuan.') AS isi_perkembangan,
                      usr.name AS nama_petugas
               FROM disposisi_tujuan dt
               JOIN disposisi d ON d.id = dt.disposisi_id
               JOIN surat_masuk sm ON sm.id = d.surat_masuk_id
               JOIN units u ON u.id = dt.unit_id
               LEFT JOIN users usr ON usr.id = d.dicatat_oleh
               WHERE d.status = 'AKTIF'
                 AND NOT EXISTS (SELECT 1 FROM monitoring_updates mu2 WHERE mu2.disposisi_tujuan_id = dt.id)";

        // Surat internal: riwayat keterangan
        $sk = "SELECT kh.id AS entry_id, 'SURAT_KELUAR' AS jenis_kode, 'Surat Internal' AS jenis_label,
                      sk.id AS ref_id, sk.nomor_agenda, sk.perihal, up.unit_name AS unit_terkait,
                      kh.created_at AS waktu_catat, 'PERKEMBANGAN' AS status_terbaru,
                      NULL::date AS batas_waktu, kh.keterangan AS isi_perkembangan, usr.name AS nama_petugas
               FROM surat_keluar_keterangan_histories kh
               JOIN surat_keluar sk ON sk.id = kh.surat_keluar_id
               LEFT JOIN units up ON up.id = sk.unit_pengolah_id
               LEFT JOIN users usr ON usr.id = kh.created_by";

        if ($jenis === 'sm') {
            $sql = "({$sm}) UNION ALL ({$dt}) ORDER BY waktu_catat DESC LIMIT 250";
        } elseif ($jenis === 'sk') {
            $sql = "({$sk}) ORDER BY waktu_catat DESC LIMIT 250";
        } else {
            $sql = "({$sm}) UNION ALL ({$dt}) UNION ALL ({$sk}) ORDER BY waktu_catat DESC LIMIT 300";
        }
        $rows = $this->db->query($sql)->result_array();

        if ($search !== '') {
            $term = strtolower($search);
            $rows = array_values(array_filter($rows, function ($r) use ($term) {
                return str_contains(strtolower((string)$r['nomor_agenda']), $term)
                    || str_contains(strtolower((string)$r['perihal']), $term)
                    || str_contains(strtolower((string)$r['isi_perkembangan']), $term)
                    || str_contains(strtolower((string)($r['unit_terkait'] ?? '')), $term)
                    || str_contains(strtolower((string)($r['nama_petugas'] ?? '')), $term);
            }));
        }
        return $rows;
    }
//ubah satu catatan riwayat 
 public function edit_riwayat($jenis, $entry_id, $waktu_sql, $isi, $status_baru, $batas_sql = NULL) {
        $entry_id = (int)$entry_id;

        if ($jenis === 'DISPOSISI_TUJUAN') {
            $old = $this->db->query(
                'SELECT id, status, batas_waktu, catatan FROM disposisi_tujuan WHERE id = ? FOR UPDATE', [$entry_id]
            )->row_array();
            if (!$old) throw new RuntimeException('Data disposisi unit tidak ditemukan.');

            $this->db->where('id', $entry_id)->update('disposisi_tujuan', [
                'status' => $status_baru, 'batas_waktu' => $batas_sql, 'catatan' => $isi,
            ]);

            return [
                'action' => 'EDIT_RIWAYAT_DT', 'entity' => 'disposisi_tujuan',
                'new' => ['status' => $status_baru, 'batas_waktu' => $batas_sql, 'catatan' => $isi],
                'old' => ['status' => $old['status'], 'batas_waktu' => $old['batas_waktu'], 'catatan' => $old['catatan']],
            ];
        }

        if ($jenis === 'SURAT_MASUK') {
            $old = $this->db->query(
                'SELECT id, disposisi_tujuan_id, tanggal_informasi, status_baru, catatan
                 FROM monitoring_updates WHERE id = ? FOR UPDATE', [$entry_id]
            )->row_array();
            if (!$old) throw new RuntimeException('Data riwayat surat eksternal tidak ditemukan.');

            $this->db->where('id', $entry_id)->update('monitoring_updates', [
                'tanggal_informasi' => $waktu_sql, 'status_baru' => $status_baru, 'catatan' => $isi,
            ]);

            // Kalau ini catatan terbaru untuk tujuannya, status tujuan disposisi ikut disamakan
            $latest = $this->db->query(
                'SELECT id FROM monitoring_updates WHERE disposisi_tujuan_id = ?
                 ORDER BY tanggal_informasi DESC, id DESC LIMIT 1', [(int)$old['disposisi_tujuan_id']]
            )->row_array();
            if ($latest && (int)$latest['id'] === $entry_id) {
                $this->db->where('id', (int)$old['disposisi_tujuan_id'])
                         ->update('disposisi_tujuan', ['status' => $status_baru]);
            }

            return [
                'action' => 'EDIT_RIWAYAT_SM', 'entity' => 'monitoring_updates',
                'new' => ['tanggal_informasi' => $waktu_sql, 'status_baru' => $status_baru, 'catatan' => $isi],
                'old' => ['tanggal_informasi' => $old['tanggal_informasi'], 'status_baru' => $old['status_baru'], 'catatan' => $old['catatan']],
            ];
        }

        if ($jenis === 'SURAT_KELUAR') {
            $old = $this->db->query(
                'SELECT id, surat_keluar_id, keterangan, created_at
                 FROM surat_keluar_keterangan_histories WHERE id = ? FOR UPDATE', [$entry_id]
            )->row_array();
            if (!$old) throw new RuntimeException('Data riwayat surat internal tidak ditemukan.');

            $this->db->where('id', $entry_id)->update('surat_keluar_keterangan_histories', [
                'created_at' => $waktu_sql, 'keterangan' => $isi,
            ]);

            // Kalau ini catatan terbaru, kolom keterangan ringkas di surat_keluar ikut disamakan
            $latest = $this->db->query(
                'SELECT id FROM surat_keluar_keterangan_histories WHERE surat_keluar_id = ?
                 ORDER BY created_at DESC, id DESC LIMIT 1', [(int)$old['surat_keluar_id']]
            )->row_array();
            if ($latest && (int)$latest['id'] === $entry_id) {
                $ringkas = preg_replace('/^\[[^\]]+\]\s*/', '', $isi);   // buang awalan "[Tahap] "
                $this->db->where('id', (int)$old['surat_keluar_id'])
                         ->update('surat_keluar', ['keterangan' => $ringkas]);
            }

            return [
                'action' => 'EDIT_RIWAYAT_SK', 'entity' => 'surat_keluar_keterangan_histories',
                'new' => ['created_at' => $waktu_sql, 'keterangan' => $isi],
                'old' => ['created_at' => $old['created_at'], 'keterangan' => $old['keterangan']],
            ];
        }

        throw new RuntimeException('Jenis riwayat tidak dikenal.');
    }



}


?>