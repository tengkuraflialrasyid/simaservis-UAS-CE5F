
<?php
$ikon = [
    ['box-arrow-in-down', 'masuk', 'Unit Masuk Bulan Ini'],
    ['check2-circle', 'selesai', 'Unit Selesai Bulan Ini'],
    ['cash-coin', 'pendapatan', 'Pendapatan Bulan Ini']
];
$i = 0;
?>

<div class="dashboard-page">

    <!-- HEADER DASHBOARD -->
    <div class="dashboard-heading">
        <div>
            <span class="dashboard-eyebrow">
                <i class="bi bi-grid-1x2-fill me-1"></i>
                RINGKASAN OPERASIONAL
            </span>
            <h1>Dashboard</h1>
            <p>Pantau aktivitas dan kondisi operasional servis TeknoFix.</p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-calendar3"></i>
            <?= date('F Y') ?>
        </div>
    </div>

    <!-- KARTU STATISTIK -->
    <div class="row g-3 dashboard-statistics mb-4">

        <?php foreach ($kartu as $k => $v):
            [$ic, $class, $label] = $ikon[$i++ % 3];
        ?>
            <div class="col-md-4">
                <div class="dashboard-stat-card <?= $class ?>">
                    <div class="stat-card-top">
                        <div class="stat-card-icon">
                            <i class="bi bi-<?= $ic ?>"></i>
                        </div>
                        <span class="stat-card-label"><?= e($label) ?></span>
                    </div>

                    <div class="stat-card-value">
    <?= e($v) ?>
</div>

                    <div class="stat-card-decoration"></div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <!-- PERINGATAN STOK -->
    <div class="dashboard-stock-card">

        <div class="stock-card-heading">
            <div class="d-flex align-items-center gap-3">
                <div class="stock-heading-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <div>
                    <h5>Peringatan Stok Suku Cadang</h5>
                    <p>Pantau barang yang perlu segera ditambahkan.</p>
                </div>
            </div>

            <?php if ($menipis): ?>
                <span class="stock-total">
                    <?= count($menipis) ?> Item Menipis
                </span>
            <?php else: ?>
                <span class="stock-total stock-safe">
                    Stok Aman
                </span>
            <?php endif; ?>
        </div>

        <div class="stock-card-body">

            <?php if (!$menipis): ?>

                <div class="stock-empty">
                    <div class="stock-empty-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h6>Semua stok dalam kondisi aman</h6>
                    <p>Tidak ada suku cadang yang berada di bawah batas minimum.</p>
                </div>

            <?php else: ?>

                <div class="stock-list">

                    <?php foreach ($menipis as $s): ?>
                        <div class="stock-row">

                            <div class="stock-item-info">
                                <div class="stock-item-icon">
                                    <i class="bi bi-cpu"></i>
                                </div>

                                <div>
                                    <span class="stock-item-caption">Suku Cadang</span>
                                    <h6><?= e($s['nama']) ?></h6>
                                </div>
                            </div>

                            <div class="stock-item-action">
                                <span class="stock-remaining">
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    Sisa: <?= e($s['stok']) ?>
                                </span>

                                <?php if (($_SESSION['u']['role'] ?? '') === 'Admin'): ?>
                                    <a href="?p=part" class="stock-restock-btn">
                                        Restok <i class="bi bi-arrow-up-right"></i>
                                    </a>
                                <?php endif; ?>
                            </div>

                        </div>
                    <?php endforeach; ?>

                </div>

                <?php if (($_SESSION['u']['role'] ?? '') === 'Admin'): ?>
                    <div class="stock-footer">
                        <span>
                            <i class="bi bi-info-circle me-1"></i>
                            Periksa ketersediaan suku cadang secara berkala.
                        </span>
                        <a href="?p=part">Kelola Suku Cadang <i class="bi bi-arrow-right"></i></a>
                    </div>
                <?php endif; ?>

            <?php endif; ?>

        </div>
    </div>

    <div class="dashboard-footer-note">
        <i class="bi bi-shield-check me-1"></i>
        Sistem Informasi Manajemen Servis TeknoFix Medan
    </div>

</div>
