<?php
class TiketController {
  function index() {
    role('Admin','Teknisi');
    empty($_GET['id']) ? $this->daftar() : $this->detail((int)$_GET['id']);
  }
  private function daftar() {
    $me = $_SESSION['u']; $admin = $me['role'] === 'Admin'; $pesan = '';
    if ($_POST) {
      role('Admin'); $foto = null;
      if (!empty($_FILES['foto']['tmp_name'])) {
        $ext = ['image/jpeg'=>'jpg','image/png'=>'png'][mime_content_type($_FILES['foto']['tmp_name'])] ?? null;
        if ($ext && $_FILES['foto']['size'] < 2e6) { $foto = bin2hex(random_bytes(8)).".$ext"; move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/$foto"); }
        else $pesan = 'Foto harus JPG/PNG di bawah 2 MB.';
      }
      foreach (['pelanggan_id','jenis_perangkat','merek','keluhan'] as $k) if (trim($_POST[$k] ?? '') === '') $pesan = 'Lengkapi data wajib.';
      if (!$pesan) go('?p=tiket&id='.Tiket::buat($_POST, $foto, $me['id']));
    }
    view('tiket_list', ['admin'=>$admin, 'pesan'=>$pesan, 'rows'=>Tiket::semua($admin ? null : $me['id']), 'pelanggan'=>Tiket::pelanggan(), 'teknisi'=>User::teknisi()]);
  }
  private function detail($id) {
    $me = $_SESSION['u']; $admin = $me['role'] === 'Admin'; $pesan = '';
    $t = Tiket::find($id);
    if (!$t || (!$admin && $t['teknisi_id'] != $me['id'])) exit('Tiket tidak bisa diakses');
    $terbuka = array_search($t['status'], STATUS) < 4;
    if ($_POST) {
      $a = $_POST['aksi'] ?? '';
      if ($a === 'status' && !Tiket::ubahStatus($id, $_POST['status'], trim($_POST['catatan']), $me['id'])) $pesan = 'Status ditolak (untuk Diambil, catat pembayaran dulu).';
      if ($a === 'tugas' && $admin) Tiket::tugaskan($id, (int)$_POST['teknisi_id']);
      if ($a === 'jasa' && $terbuka) Tiket::jasa($id, (int)$_POST['biaya']);
      if ($a === 'part' && $terbuka && !Tiket::pakaiPart($id, (int)$_POST['part_id'], (int)$_POST['jumlah'])) $pesan = 'Stok tidak cukup.';
      if ($a === 'bayar' && $admin && $t['status'] === STATUS[4]) Tiket::bayar($t, $_POST['metode']);
      if (!$pesan) go("?p=tiket&id=$id");
    }
    view('tiket_detail', ['t'=>$t, 'admin'=>$admin, 'terbuka'=>$terbuka, 'pesan'=>$pesan, 'parts'=>Tiket::parts($id), 'total'=>Tiket::total($t),
      'riwayat'=>Tiket::riwayat($id), 'next'=>Tiket::berikut($t['status']), 'teknisi'=>User::teknisi(), 'stok'=>SukuCadang::tersedia()]);
  }
}
