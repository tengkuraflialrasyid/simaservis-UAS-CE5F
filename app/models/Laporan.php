<?php
class Laporan {
  static function ringkasan() {
    $bln = fn($kolom, $tabel, $hitung = 'COUNT(*)') => q("SELECT COALESCE($hitung,0) FROM $tabel WHERE DATE_FORMAT($kolom,'%Y%m')=DATE_FORMAT(NOW(),'%Y%m')")->fetchColumn();
    return ['Unit masuk bulan ini' => $bln('tgl_masuk','tiket_servis'), 'Unit selesai bulan ini' => $bln('tgl_selesai','tiket_servis'),
      'Pendapatan bulan ini' => rp($bln('tgl_bayar','pembayaran','SUM(total)'))];
  }
  static function perTeknisi($a, $b) {
    return q("SELECT COALESCE(u.nama,'Belum ditugaskan') teknisi, COUNT(*) jumlah, SUM(b.total) pendapatan FROM pembayaran b JOIN tiket_servis t ON t.id=b.tiket_id LEFT JOIN users u ON u.id=t.teknisi_id WHERE DATE(b.tgl_bayar) BETWEEN ? AND ? GROUP BY u.id,u.nama", [$a,$b])->fetchAll();
  }
}
