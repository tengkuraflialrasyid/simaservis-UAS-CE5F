<?php $ikon = [['box-arrow-in-down','primary'],['check2-circle','success'],['cash-coin','warning']]; $i = 0; ?>
<div class="mb-4"><h1 class="h4 mb-0">Dashboard</h1><p class="text-muted mb-0">Ringkasan aktivitas servis bulan ini</p></div>
<div class="row g-3 mb-4">
<?php foreach ($kartu as $k => $v): [$ic,$wr] = $ikon[$i++ % 3]; ?><div class="col-md-4"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
  <div class="stat-icon bg-<?= $wr ?>-subtle text-<?= $wr ?>-emphasis"><i class="bi bi-<?= $ic ?>"></i></div>
  <div><div class="text-muted small"><?= e($k) ?></div><div class="fs-3 fw-bold lh-1 mt-1"><?= $v ?></div></div></div></div></div><?php endforeach ?></div>
<div class="card"><div class="card-header"><i class="bi bi-exclamation-triangle text-warning me-1"></i>Peringatan stok</div><div class="card-body">
<?php if (!$menipis): ?><p class="text-muted mb-0"><i class="bi bi-check-circle text-success me-1"></i>Semua stok suku cadang aman.</p><?php endif ?>
<?php foreach ($menipis as $s): ?><div class="alert alert-warning py-2 mb-2 d-flex justify-content-between"><span>Stok menipis: <strong><?= e($s['nama']) ?></strong></span><span>sisa <?= $s['stok'] ?></span></div><?php endforeach ?></div></div>
