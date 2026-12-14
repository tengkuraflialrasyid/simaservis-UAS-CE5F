<?php $me = $_SESSION['u'] ?? null; $hal = $_GET['p'] ?? 'dashboard'; $menu = ['dashboard'=>['Dashboard','speedometer2']];
if ($me) {
  if ($me['role'] !== 'Pemilik') $menu['tiket'] = ['Tiket','ticket-detailed'];
  if ($me['role'] === 'Admin') $menu += ['pelanggan'=>['Pelanggan','people'],'part'=>['Suku cadang','cpu'],'user'=>['Pengguna','person-gear']];
  if ($me['role'] !== 'Teknisi') $menu['laporan'] = ['Laporan','graph-up'];
} ?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SIMASERVIS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
body{background:#f4f6fb}
.navbar-sima{background:linear-gradient(90deg,#0f172a,#1d4ed8)}
.navbar .nav-link{border-radius:.5rem;padding:.45rem .8rem}
.navbar .nav-link.active,.navbar .nav-link:hover{background:rgba(255,255,255,.15);color:#fff}
.card{border:0;border-radius:.75rem;box-shadow:0 1px 3px rgba(16,24,40,.08)}
.card-header{background:#fff;border-bottom:1px solid #eef0f4;font-weight:600}
.stat-icon{width:52px;height:52px;border-radius:.75rem;display:flex;align-items:center;justify-content:center;font-size:1.5rem}
.table>:not(caption)>*>*{padding:.7rem .75rem}
.table thead th{background:#f8f9fc;font-size:.8rem;text-transform:uppercase;letter-spacing:.03em;color:#6b7280;border-bottom:0}
.tl{list-style:none;margin:0;padding-left:1.1rem;border-left:2px solid #dee2e6}
.tl li{position:relative;padding:0 0 1rem .75rem}
.tl li::before{content:"";position:absolute;left:-1.55rem;top:.35rem;width:10px;height:10px;border-radius:50%;background:#1d4ed8}
.login-wrap{min-height:100vh;display:flex;align-items:center;background:linear-gradient(135deg,#0f172a,#1d4ed8)}
@media print{body{background:#fff}.card{box-shadow:none;border:1px solid #ddd}.col-print-12{flex:0 0 100%;max-width:100%}}
</style></head><body class="<?= $me ? '' : 'login-wrap' ?>">
<?php if ($me): ?><nav class="navbar navbar-expand-lg navbar-dark navbar-sima shadow-sm d-print-none"><div class="container">
<a class="navbar-brand fw-semibold" href="index.php"><i class="bi bi-tools me-2"></i>TeknoFix Medan</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav me-auto gap-lg-1 mt-2 mt-lg-0">
<?php foreach ($menu as $k=>[$v,$ic]) echo "<li class='nav-item'><a class='nav-link ".($hal===$k?'active':'')."' href='?p=$k'><i class='bi bi-$ic me-1'></i>$v</a></li>"; ?></ul>
<div class="d-flex align-items-center gap-2 text-white mt-2 mt-lg-0"><span class="small"><i class="bi bi-person-circle me-1"></i><?= e($me['nama']) ?> <span class="badge bg-light text-dark"><?= e($me['role']) ?></span></span>
<a class="btn btn-sm btn-outline-light" href="?p=logout"><i class="bi bi-box-arrow-right me-1"></i>Keluar</a></div></div></div></nav><?php endif ?>
<main class="container <?= $me ? 'py-4' : '' ?>"><?= $isi ?></main>
<?php if ($me): ?><footer class="text-center text-muted small pb-4 d-print-none">SIMASERVIS &copy; <?= date('Y') ?> TeknoFix Medan</footer><?php endif ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>$('.dt').DataTable({order:[],language:{search:'Cari:',lengthMenu:'Tampilkan _MENU_ data',info:'Menampilkan _START_–_END_ dari _TOTAL_ data',infoEmpty:'Tidak ada data',zeroRecords:'Data tidak ditemukan',paginate:{previous:'Sebelumnya',next:'Berikutnya'}}})</script></body></html>
