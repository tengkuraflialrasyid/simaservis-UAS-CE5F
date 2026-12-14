<?php
session_start();
require __DIR__.'/config.php';
spl_autoload_register(function ($c) {
  require __DIR__.(str_ends_with($c, 'Controller') ? '/controllers/' : '/models/')."$c.php";
});
function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES); }
function rp($v) { return 'Rp ' . number_format((float)$v, 0, ',', '.'); }
function go($u) { header("Location: $u"); exit; }
function csrf() { $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">'; }
function role(...$r) { if (!in_array($_SESSION['u']['role'] ?? '', $r)) { http_response_code(403); exit('Akses ditolak'); } }
function view($nama, $data = []) {
  extract($data); ob_start(); require __DIR__."/views/$nama.php";
  $isi = ob_get_clean(); require __DIR__.'/views/layout.php';
}
function badge($s) {
  $c = ['Diterima'=>'secondary','Diagnosa'=>'info','Menunggu persetujuan biaya'=>'warning','Dalam perbaikan'=>'primary','Selesai - siap diambil'=>'success','Diambil'=>'dark','Dibatalkan'=>'danger'][$s] ?? 'secondary';
  return '<span class="badge text-bg-'.$c.'">'.e($s).'</span>';
}
