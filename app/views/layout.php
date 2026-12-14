<?php
$me  = $_SESSION['u'] ?? null;
$hal = $_GET['p'] ?? 'dashboard';
$menu = ['dashboard' => ['Dashboard', 'speedometer2']];
if ($me) {
  if ($me['role'] !== 'Pemilik') $menu['tiket'] = ['Tiket', 'ticket-detailed'];
  if ($me['role'] === 'Admin') $menu += ['pelanggan' => ['Pelanggan', 'people'], 'part' => ['Suku cadang', 'cpu'], 'user' => ['Pengguna', 'person-gear']];
  if ($me['role'] !== 'Teknisi') $menu['laporan'] = ['Laporan', 'graph-up'];
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>SIMASERVIS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="public/css/app.css" rel="stylesheet">
</head>
<body class="<?= $me ? '' : 'halaman-login' ?>">
<?php if ($me): ?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-sima d-print-none">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="index.php">TeknoFix Medan</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto gap-lg-1 mt-2 mt-lg-0">
        <?php foreach ($menu as $k => [$v, $ic]): ?>
          <li class="nav-item"><a class="nav-link <?= $hal === $k ? 'active' : '' ?>" href="?p=<?= $k ?>"><i class="bi bi-<?= $ic ?> me-1"></i><?= $v ?></a></li>
        <?php endforeach ?>
      </ul>
      <div class="d-flex align-items-center gap-2 text-white mt-2 mt-lg-0">
        <span class="small"><?= e($me['nama']) ?> <span class="badge bg-light text-dark"><?= e($me['role']) ?></span></span>
        <a class="btn btn-sm btn-outline-light" href="?p=logout">Keluar</a>
      </div>
    </div>
  </div>
</nav>
<?php endif ?>
<main class="<?= $me ? 'container py-4' : '' ?>"><?= $isi ?></main>
<?php if ($me): ?><footer class="text-center text-muted small pb-4 d-print-none">SIMASERVIS &copy; <?= date('Y') ?> TeknoFix Medan</footer><?php endif ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$('.dt').DataTable({order:[], language:{search:'Cari:', lengthMenu:'Tampilkan _MENU_ data', info:'Menampilkan _START_–_END_ dari _TOTAL_ data', infoEmpty:'Tidak ada data', zeroRecords:'Data tidak ditemukan', paginate:{previous:'Sebelumnya', next:'Berikutnya'}}});
</script>
</body>
</html>