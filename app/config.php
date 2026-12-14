<?php
date_default_timezone_set('Asia/Jakarta');
const API_TOKEN = 'ganti-token-ini';
const STATUS = ['Diterima','Diagnosa','Menunggu persetujuan biaya','Dalam perbaikan','Selesai - siap diambil','Diambil','Dibatalkan'];
$db = new PDO('mysql:host=localhost;dbname=simaservis;charset=utf8mb4', 'root', '',
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
