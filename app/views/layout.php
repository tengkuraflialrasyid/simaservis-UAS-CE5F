<?php $me = $_SESSION['u'] ?? null;
$hal = $_GET['p'] ?? 'dashboard';
$menu = ['dashboard' => ['Dashboard', 'speedometer2']];
if ($me) {
  if ($me['role'] !== 'Pemilik')
    $menu['tiket'] = ['Tiket', 'ticket-detailed'];
  if ($me['role'] === 'Admin')
    $menu += ['pelanggan' => ['Pelanggan', 'people'], 'part' => ['Suku cadang', 'cpu'], 'user' => ['Pengguna', 'person-gear']];
  if ($me['role'] !== 'Teknisi')
    $menu['laporan'] = ['Laporan', 'graph-up'];
} ?><!doctype html>
<html lang="id" data-bs-theme="light">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>SIMASERVIS</title>
  <script>
    (function () {
      const saved = localStorage.getItem('simaservis_theme') || 'light';
      document.documentElement.setAttribute('data-bs-theme', saved);
    })();
  </script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="assets/css/custom.css?v=3">
  <style>
    .navbar-sima {
      background: linear-gradient(90deg, #0f172a, #1d4ed8);
    }

    .navbar .nav-link {
      border-radius: .5rem;
      padding: .45rem .8rem;
    }

    .navbar .nav-link.active,
    .navbar .nav-link:hover {
      background: rgba(255, 255, 255, .15);
      color: #fff;
    }

    .stat-icon {
      width: 52px;
      height: 52px;
      border-radius: .75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }

    .tl {
      list-style: none;
      margin: 0;
      padding-left: 1.1rem;
      border-left: 2px solid #dee2e6;
    }

    .tl li {
      position: relative;
      padding: 0 0 1rem .75rem;
    }

    .tl li::before {
      content: "";
      position: absolute;
      left: -1.55rem;
      top: .35rem;
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: #1d4ed8;
    }

    .login-wrap {
      min-height: 100vh;
      display: flex;
      align-items: center;
      background: linear-gradient(135deg, #0f172a, #1d4ed8);
    }

    @media print {
      body {
        background: #fff;
      }

      .card {
        box-shadow: none;
        border: 1px solid #ddd;
      }

      .col-print-12 {
        flex: 0 0 100%;
        max-width: 100%;
      }
    }
  </style>
</head>

<body class="<?= $me ? '' : 'login-wrap' ?>">
  <?php if ($me): ?>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-sima shadow-sm d-print-none">
      <div class="container">
        <a class="navbar-brand fw-semibold" href="index.php"><i class="bi bi-tools me-2"></i>TeknoFix Medan</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span
            class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
          <ul class="navbar-nav me-auto gap-lg-1 mt-2 mt-lg-0">
            <?php foreach ($menu as $k => [$v, $ic])
              echo "<li class='nav-item'><a class='nav-link " . ($hal === $k ? 'active' : '') . "' href='?p=$k'><i class='bi bi-$ic me-1'></i>$v</a></li>"; ?>
          </ul>
          <div class="d-flex align-items-center text-nowrap gap-2 gap-lg-3 text-white mt-2 mt-lg-0">
            <button type="button" id="themeToggle" class="btn btn-theme-toggle" title="Ganti tema">
              <i id="themeIcon" class="bi bi-moon-stars-fill"></i>
            </button>
            <span class="badge rounded-pill bg-light bg-opacity-15 border border-secondary border-opacity-25 text-black fw-medium px-3 py-2 d-inline-flex align-items-center gap-1">
              <i class="bi bi-person-circle"></i>
              <?php if (strcasecmp($me['nama'], $me['role']) === 0): ?>
                <?= e($me['nama']) ?>
              <?php else: ?>
                <?= e($me['nama']) ?> <span class="opacity-75">(<?= e($me['role']) ?>)</span>
              <?php endif; ?>
            </span>
            <form method="post" action="?p=logout" class="d-inline m-0">
              <?= csrf() ?>
              <button type="submit" class="btn btn-sm btn-outline-light px-3"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button>
            </form>
          </div>
        </div>
      </div>
    </nav>
  <?php endif ?>
  <main class="container <?= $me ? 'py-4' : '' ?>">
    <?= $isi ?>
  </main>
  <?php if ($me): ?>
    <footer class="text-center text-muted small pb-4 d-print-none">SIMASERVIS &copy;
      <?= date('Y') ?> TeknoFix Medan
    </footer>
  <?php endif ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
  <script src="assets/js/app.js"></script>
  <script>$('.dt').DataTable({autoWidth: false, order: [], language: {search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_–_END_ dari _TOTAL_ data', infoEmpty: 'Tidak ada data', zeroRecords: 'Data tidak ditemukan', paginate: {previous: 'Sebelumnya', next: 'Berikutnya'}}})</script>
</body>

</html>
