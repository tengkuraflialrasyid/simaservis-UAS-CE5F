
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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <link href="public/css/app.css" rel="stylesheet">
</head>

<body class="<?= $me ? 'halaman-dashboard' : 'halaman-login' ?>">

<?php if ($me): ?>

<nav class="navbar navbar-expand-lg navbar-dark navbar-sima d-print-none">

    <div class="container">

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

            <div class="navbar-user">

                <div class="user-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="user-info">

                    <span class="user-name">
                        <?= e($me['nama']) ?>
                    </span>

                    <span class="user-role">
                        <?= e($me['role']) ?>
                    </span>

                </div>

                <form
                    method="post"
                    action="?p=logout"
                    class="m-0"
                    onsubmit="return confirm('Apakah Anda yakin ingin keluar?')"
                >
                    <?= csrf() ?>

                    <button type="submit" class="btn btn-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>

            </div>

        </div>

    </div>

</nav>

<?php endif ?>

<main class="<?= $me ? 'container dashboard-content py-4' : '' ?>">

    <?= $isi ?>

</main>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {

    $('.dt').DataTable({
        autoWidth: false,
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
