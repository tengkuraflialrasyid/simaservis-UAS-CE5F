<?php
class ApiController {
  private function out($d, $c = 200) { http_response_code($c); header('Content-Type: application/json'); exit(json_encode($d)); }
  function handle($r) {
    $m = $_SERVER['REQUEST_METHOD'];
    if ($m === 'GET' && preg_match('#^tiket/([\w-]+)$#', $r, $x)) {
      $t = q('SELECT id,no_tiket,jenis_perangkat,merek,status,tgl_masuk FROM tiket_servis WHERE no_tiket=?', [$x[1]])->fetch();
      if (!$t) $this->out(['error'=>'Tiket tidak ditemukan'], 404);
      $t['riwayat'] = array_map(fn($h) => ['status'=>$h['status'], 'waktu'=>$h['waktu']], Tiket::riwayat($t['id']));
      unset($t['id']); $this->out($t);
    }
    if ($m === 'GET' && $r === 'suku-cadang') $this->out(SukuCadang::semua());
    if ($m === 'POST' && preg_match('#^tiket/(\d+)/status$#', $r, $x)) {
      if (!hash_equals(API_TOKEN, $_SERVER['HTTP_X_API_TOKEN'] ?? '')) $this->out(['error'=>'Token salah'], 401);
      $b = json_decode(file_get_contents('php://input'), true);
      if (!Tiket::ubahStatus($x[1], $b['status'] ?? '', $b['catatan'] ?? '', null)) $this->out(['error'=>'Status tidak valid'], 422);
      $this->out(['ok'=>true]);
    }
    $this->out(['error'=>'Endpoint tidak ada'], 404);
  }
}
