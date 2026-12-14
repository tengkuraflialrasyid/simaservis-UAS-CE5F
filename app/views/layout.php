
<?php
$me  = $_SESSION['u'] ?? null;
$hal = $_GET['p'] ?? 'dashboard';

$menu = [
    'dashboard' => ['Dashboard', 'speedometer2']
];

if ($me) {
    if ($me['role'] !== 'Pemilik') {
        $menu['tiket'] = ['Tiket', 'ticket-detailed'];
    }

    if ($me['role'] === 'Admin') {
        $menu += [
            'pelanggan' => ['Pelanggan', 'people'],
            'part'      => ['Suku cadang', 'cpu'],
            'user'      => ['Pengguna', 'person-gear']
        ];
    }

    if ($me['role'] !== 'Teknisi') {
        $menu['laporan'] = ['Laporan', 'graph-up'];
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SIMASERVIS - TeknoFix Medan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- CSS Utama -->
    <link href="public/css/app.css" rel="stylesheet">
</head>

<body class="<?= $me ? 'halaman-dashboard' : 'halaman-login' ?>">

<?php if ($me): ?>

<!-- =================================
     NAVBAR SIMASERVIS
================================== -->

<nav class="navbar navbar-expand-lg navbar-dark navbar-sima d-print-none">

    <div class="container">

        <!-- LOGO DAN NAMA -->
        <a class="navbar-brand brand-sima d-flex align-items-center"
           href="index.php">

            <img
                src="public/css/image/TeknoFix-Icon.png"
                alt="TeknoFix"
                class="brand-icon"
            >

            <span class="brand-divider"></span>

            <span class="brand-name">
                TeknoFix Medan
            </span>

        </a>

        <!-- TOGGLE MOBILE -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#nav"
            aria-controls="nav"
            aria-expanded="false"
            aria-label="Buka navigasi"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="nav">

            <ul class="navbar-nav me-auto ms-lg-4 gap-lg-1 mt-3 mt-lg-0">

                <?php foreach ($menu as $k => [$v, $ic]): ?>

                    <li class="nav-item">

                        <a
                            class="nav-link <?= $hal === $k ? 'active' : '' ?>"
                            href="?p=<?= e($k) ?>"
                        >

                            <i class="bi bi-<?= e($ic) ?> me-1"></i>

                            <?= e($v) ?>

                        </a>

                    </li>

                <?php endforeach ?>

            </ul>

            <!-- INFORMASI PENGGUNA -->
            <div class="navbar-user d-flex align-items-center gap-3 mt-3 mt-lg-0">

                <div class="user-info text-white text-lg-end">

                    <span class="user-name">
                        <?= e($me['nama']) ?>
                    </span>

                    <span class="user-role">
                        <?= e($me['role']) ?>
                    </span>

                </div>

                <a
                    class="btn btn-logout"
                    href="?p=logout"
                >
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Keluar
                </a>

            </div>

        </div>

    </div>

</nav>

<?php endif ?>


<!-- =================================
     KONTEN UTAMA
================================== -->

<main class="<?= $me ? 'container dashboard-content py-4' : '' ?>">

    <?= $isi ?>

</main>


<!-- =================================
     FOOTER
================================== -->

<?php if ($me): ?>

<footer class="footer-sima text-center d-print-none">

    <div class="container">

        <span>
            &copy; <?= date('Y') ?> SIMASERVIS
            <span class="footer-divider">|</span>
            TeknoFix Medan
        </span>

    </div>

</footer>

<?php endif ?>


<!-- =================================
     JAVASCRIPT
================================== -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {

    $('.dt').DataTable({
        order: [],

        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            zeroRecords: 'Data tidak ditemukan',

            paginate: {
                previous: 'Sebelumnya',
                next: 'Berikutnya'
            }
        }
    });

});
</script>

</body>
</html>
