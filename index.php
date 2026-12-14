<?php
require 'app/bootstrap.php';
$p = $_GET['p'] ?? 'dashboard';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) exit('Token CSRF tidak valid');
if ($p !== 'login' && empty($_SESSION['u'])) go('index.php?p=login');

// Sesi dicek ulang ke database: akun yang dihapus/dinonaktifkan langsung keluar,
// dan perubahan peran langsung berlaku tanpa menunggu login ulang
if (!empty($_SESSION['u'])) {
    $segar = q('SELECT id,nama,username,role,aktif FROM users WHERE id=? AND aktif=1', [$_SESSION['u']['id']])->fetch();
    if (!$segar) { session_destroy(); go('index.php?p=login'); }
    $_SESSION['u'] = $segar;
}

$rute = ['login'=>['AuthController','login'], 'logout'=>['AuthController','logout'], 'dashboard'=>['DashboardController','index'],
  'tiket'=>['TiketController','index'], 'laporan'=>['LaporanController','index'], 'pelanggan'=>['MasterController','index'],
  'part'=>['MasterController','index'], 'user'=>['MasterController','index']];
[$c, $m] = $rute[$p] ?? $rute['dashboard'];
(new $c)->$m($p);