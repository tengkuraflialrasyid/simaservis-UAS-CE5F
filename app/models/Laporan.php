
<?php

class Laporan {

    // Ringkasan dashboard
    static function ringkasan() {

        $bulan = function ($kolom, $tabel, $hitung = 'COUNT(*)') {

            return q(
                "SELECT COALESCE($hitung, 0)
                 FROM $tabel
                 WHERE DATE_FORMAT($kolom, '%Y%m')
                 = DATE_FORMAT(NOW(), '%Y%m')"
            )->fetchColumn();
        };

        return [
            'Unit masuk bulan ini' =>
                $bulan('tgl_masuk', 'tiket_servis'),

            'Unit selesai bulan ini' =>
                $bulan('tgl_selesai', 'tiket_servis'),

            'Pendapatan bulan ini' =>
                rp($bulan('tgl_bayar', 'pembayaran', 'SUM(total)'))
        ];
    }

    // Laporan pendapatan per teknisi
    static function perTeknisi($a, $b) {

        return q(
            "SELECT
                COALESCE(u.nama, 'Belum ditugaskan') AS teknisi,
                COUNT(*) AS jumlah,
                SUM(b.total) AS pendapatan

            FROM pembayaran b

            JOIN tiket_servis t
                ON t.id = b.tiket_id

            LEFT JOIN users u
                ON u.id = t.teknisi_id

            WHERE DATE(b.tgl_bayar) BETWEEN ? AND ?

            GROUP BY u.id, u.nama

            ORDER BY pendapatan DESC",
            [$a, $b]
        )->fetchAll();
    }
}
