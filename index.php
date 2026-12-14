<?php
require 'app/bootstrap.php';
$p = $_GET['p'] ?? 'dashboard';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) exit('Token CSRF tidak valid');
if ($p !== 'login' && empty($_SESSION['u'])) go('index.php?p=login');
$rute = ['login'=>['AuthController','login'], 'logout'=>['AuthController','logout'], 'dashboard'=>['DashboardController','index'],
  'tiket'=>['TiketController','index'], 'laporan'=>['LaporanController','index'], 'pelanggan'=>['MasterController','index'],
  'part'=>['MasterController','index'], 'user'=>['MasterController','index']];
[$c, $m] = $rute[$p] ?? $rute['dashboard'];
(new $c)->$m($p);
