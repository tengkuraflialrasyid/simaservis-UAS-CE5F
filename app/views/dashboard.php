<?php $ikon = [['box-arrow-in-down', 'primary'], ['check2-circle', 'success'], ['cash-coin', 'warning']];
$i = 0; ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
  <div>
    <h1 class="h4 text-info mb-0">Dashboard</h1>
    <p class="text-black small mb-0">Ringkasan aktivitas operasional servis bulan ini</p>
  </div>
  <span class="badge text-bg-primary px-3 py-2">
    <i class="bi bi-calendar3 me-1"></i><?= date('F Y') ?>
  </span>
</div>

<div class="row g-3 mb-4">
  <?php foreach ($kartu as $k => $v):
    [$ic, $wr] = $ikon[$i++ % 3]; ?>
    <div class="col-md-4">
      <div class="card kpi-card kpi-<?= $wr ?> h-100">
        <div class="card-body d-flex align-items-center gap-3 p-4">
          <div class="kpi-icon"><i class="bi bi-<?= $ic ?>"></i></div>
          <div class="min-w-0">
            <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing:.03em"><?= e($k) ?></div>
            <div class="fs-3 fw-bold font-mono lh-1 mt-2"><?= $v ?></div>
          </div>
        </div>
      </div>
    </div><?php endforeach ?>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Peringatan Stok Suku Cadang</span>
    <?php if ($menipis): ?>
      <span class="badge text-bg-warning"><?= count($menipis) ?> Item Menipis</span>
    <?php endif ?>
  </div>
  <div class="card-body">
    <?php if (!$menipis): ?>
      <div class="text-center py-4">
        <div class="stat-icon bg-success-subtle text-success mx-auto mb-2">
          <i class="bi bi-shield-check"></i>
        </div>
        <div class="fw-semibold">Semua stok suku cadang aman</div>
        <p class="text-muted small mb-0">Tidak ada item yang berada di bawah batas minimum saat ini.</p>
      </div>
    <?php else: ?>
      <div class="d-flex flex-column gap-2">
        <?php foreach ($menipis as $s): ?>
          <div class="stock-alert-item d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-cpu text-warning fs-5"></i>
              <span>Stok menipis: <strong><?= e($s['nama']) ?></strong></span>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="badge text-bg-warning font-mono">Sisa: <?= $s['stok'] ?></span>
              <?php if (($_SESSION['u']['role'] ?? '') === 'Admin'): ?>
                <a href="?p=part" class="btn btn-sm btn-outline-primary">Restok</a>
              <?php endif ?>
            </div>
          </div>
        <?php endforeach ?>
      </div>
    <?php endif ?>
  </div>
</div>
