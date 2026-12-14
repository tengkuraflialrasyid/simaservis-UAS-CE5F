<?php
class LaporanController {
  function index() {
    role('Admin','Pemilik');
    $a = $_GET['dari'] ?? date('Y-m-01'); $b = $_GET['sampai'] ?? date('Y-m-d');
    $rows = Laporan::perTeknisi($a, $b);
    if (isset($_GET['csv'])) {
      header('Content-Type: text/csv'); header('Content-Disposition: attachment; filename=laporan.csv');
      $f = fopen('php://output','w'); fputcsv($f, ['Teknisi','Jumlah servis','Pendapatan']); foreach ($rows as $r) fputcsv($f, $r); exit;
    }
    view('laporan', compact('a','b','rows'));
  }
}
