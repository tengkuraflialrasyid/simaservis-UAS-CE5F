<?php

$opsi = function ($rows) {

    foreach ($rows as $r) {

        echo '<option value="' . (int)$r['id'] . '">' .
            e($r['nama']) .
            '</option>';

    }

};

// Kelompok filter berdasarkan status persis dari alur status tiket
$grup = [
    'Menunggu'   => ['Diterima', 'Menunggu persetujuan biaya'],
    'Dikerjakan' => ['Diagnosa', 'Dalam perbaikan'],
    'Selesai'    => ['Selesai - siap diambil'],
    'Diambil'    => ['Diambil'],
    'Dibatalkan' => ['Dibatalkan']
];

$hitung = array_fill_keys(array_keys($grup), 0);

foreach ($rows as $r) {
    foreach ($grup as $nama => $daftar) {
        if (in_array($r['status'], $daftar, true)) {
            $hitung[$nama]++;
            break;
        }
    }
}

?>

<div class="d-flex justify-content-between align-items-center mb-3">

    <div>
        <h1 class="h4 mb-1">Tiket Servis</h1>

        <p class="text-muted mb-0">
            Daftar unit yang masuk
        </p>
    </div>

    <?php if ($admin): ?>

        <button
            class="btn btn-primary"
            data-bs-toggle="collapse"
            data-bs-target="#formTiket"
        >
            <i class="bi bi-plus-lg me-1"></i>
            Terima Unit
        </button>

    <?php endif ?>

</div>

<?php if ($pesan): ?>

    <div class="alert alert-danger">
        <?= e($pesan) ?>
    </div>

<?php endif ?>

<?php if ($admin): ?>

<div
    class="collapse <?= $pesan ? 'show' : '' ?> mb-4"
    id="formTiket"
>

    <div class="card">

        <div class="card-header">
            Form Penerimaan Unit
        </div>

        <form
            method="post"
            enctype="multipart/form-data"
            class="card-body row g-3"
        >

            <?= csrf() ?>

            <div class="col-md-6">

                <label class="form-label">
                    Pelanggan
                </label>

                <select
                    class="form-select"
                    name="pelanggan_id"
                    required
                >

                    <option value="">
                        Pilih pelanggan
                    </option>

                    <?php $opsi($pelanggan) ?>

                </select>

            </div>

            <div class="col-md-6">

                <label class="form-label">
                    Teknisi
                </label>

                <select
                    class="form-select"
                    name="teknisi_id"
                >

                    <option value="">
                        Belum ditugaskan
                    </option>

                    <?php $opsi($teknisi) ?>

                </select>

            </div>

            <div class="col-md-4">

                <label class="form-label">
                    Jenis Perangkat
                </label>

                <input
                    class="form-control"
                    type="text"
                    name="jenis_perangkat"
                    maxlength="50"
                    placeholder="Laptop / PC / Printer"
                    required
                >

            </div>

            <div class="col-md-4">

                <label class="form-label">
                    Merek
                </label>

                <input
                    class="form-control"
                    type="text"
                    name="merek"
                    maxlength="50"
                    placeholder="Asus / Lenovo / HP"
                    required
                >

            </div>

            <div class="col-md-4">

                <label class="form-label">
                    Nomor Seri
                </label>

                <input
                    class="form-control"
                    type="text"
                    name="no_seri"
                    maxlength="100"
                >

            </div>

            <div class="col-md-6">

                <label class="form-label">
                    Keluhan
                </label>

                <textarea
                    class="form-control"
                    name="keluhan"
                    rows="3"
                    maxlength="2000"
                    required
                ></textarea>

            </div>

            <div class="col-md-6">

                <label class="form-label">
                    Kelengkapan
                </label>

                <textarea
                    class="form-control"
                    name="kelengkapan"
                    rows="3"
                    maxlength="255"
                    placeholder="Charger, tas, kabel, dan lainnya"
                ></textarea>

            </div>

            <div class="col-md-6">

                <label class="form-label">
                    Foto Unit
                </label>

                <input
                    class="form-control"
                    type="file"
                    name="foto"
                    accept="image/jpeg,image/png"
                >

                <small class="text-muted">
                    JPG atau PNG, maksimal 2 MB.
                </small>

            </div>

            <div class="col-12 text-end">

                <button
                    class="btn btn-primary"
                    type="submit"
                >
                    <i class="bi bi-check-lg me-1"></i>
                    Buat Tiket
                </button>

            </div>

        </form>

    </div>

</div>

<?php endif ?>

<div class="card">

    <div class="card-header">

        <div class="filter-pills" id="ticketFilterPills">

            <button type="button" class="filter-pill active" data-filter="">
                Semua <span class="pill-count"><?= count($rows) ?></span>
            </button>

            <?php foreach ($grup as $nama => $daftar): ?>

                <button
                    type="button"
                    class="filter-pill"
                    data-status="<?= e($nama) ?>"
                    data-filter="<?= e('^\\s*(' . implode('|', array_map('preg_quote', $daftar)) . ')\\s*$') ?>"
                >
                    <?= e($nama) ?>
                    <span class="pill-count"><?= $hitung[$nama] ?></span>
                </button>

            <?php endforeach ?>

        </div>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table id="tabelTiket" class="table table-hover align-middle dt w-100">

                <thead>

                    <tr>
                        <th class="text-center col-fit">Nomor Tiket</th>
                        <th class="text-center">Pelanggan</th>
                        <th class="text-center">Perangkat</th>
                        <th class="text-center col-fit">Status</th>
                    </tr>

                <thead>

                    <tr>
                        <th class="text-center col-fit">Nomor Tiket</th>
                        <th class="text-start">Pelanggan</th>
                        <th class="text-start">Perangkat</th>
                        <th class="text-center col-fit">Status</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($rows as $r): ?>

                        <tr>

                            <td class="text-center col-fit font-monospace">
                                <a
                                    class="fw-semibold text-decoration-none"
                                    href="?p=tiket&id=<?= (int)$r['id'] ?>"
                                >
                                    <?= e($r['no_tiket']) ?>
                                </a>
                            </td>

                            <td class="text-start fw-medium">
                                <?= e($r['nama']) ?>
                            </td>

                            <td class="text-start">
                                <?= e(
                                    $r['jenis_perangkat'] . ' ' . $r['merek']
                                ) ?>
                            </td>

                            <td class="text-center col-fit">
                                <?= badge($r['status']) ?>
                            </td>

                        </tr>

                    <?php endforeach ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<style>
    .col-fit { width: 1%; white-space: nowrap; }
    .filter-pills { display: flex; flex-wrap: wrap; gap: .5rem; }
    .filter-pill {
        border: 1px solid transparent;
        border-radius: 50rem;
        padding: .32rem .85rem;
        font-size: .85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all .15s ease;
    }
    .filter-pill .pill-count {
        display: inline-block;
        min-width: 1.4rem;
        margin-left: .25rem;
        padding: 0 .4rem;
        border-radius: 50rem;
        background: rgba(0, 0, 0, .08);
        font-size: .75rem;
        text-align: center;
    }
    .filter-pill.active .pill-count { background: rgba(255, 255, 255, .25); color: #fff; }

    .filter-pill[data-filter=""] { background: #eef2ff; color: #3730a3; border-color: #c7d2fe; }
    .filter-pill[data-filter=""].active, .filter-pill[data-filter=""]:hover { background: #4338ca; color: #fff; }

    .filter-pill[data-status="Menunggu"] { background: #fef3c7; color: #92400e; border-color: #fde68a; }
    .filter-pill[data-status="Menunggu"].active, .filter-pill[data-status="Menunggu"]:hover { background: #d97706; color: #fff; }

    .filter-pill[data-status="Dikerjakan"] { background: #e0f2fe; color: #075985; border-color: #bae6fd; }
    .filter-pill[data-status="Dikerjakan"].active, .filter-pill[data-status="Dikerjakan"]:hover { background: #0284c7; color: #fff; }

    .filter-pill[data-status="Selesai"] { background: #dcfce7; color: #166534; border-color: #bbf7d0; }
    .filter-pill[data-status="Selesai"].active, .filter-pill[data-status="Selesai"]:hover { background: #16a34a; color: #fff; }

    .filter-pill[data-status="Diambil"] { background: #f1f5f9; color: #334155; border-color: #cbd5e1; }
    .filter-pill[data-status="Diambil"].active, .filter-pill[data-status="Diambil"]:hover { background: #334155; color: #fff; }

    .filter-pill[data-status="Dibatalkan"] { background: #fee2e2; color: #991b1b; border-color: #fecaca; }
    .filter-pill[data-status="Dibatalkan"].active, .filter-pill[data-status="Dibatalkan"]:hover { background: #dc2626; color: #fff; }
</style>

<script>
    document.querySelectorAll('#ticketFilterPills .filter-pill').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#ticketFilterPills .filter-pill').forEach(function (b) {
                b.classList.remove('active');
            });
            btn.classList.add('active');

            if (window.jQuery && $.fn.DataTable.isDataTable('#tabelTiket')) {
                $('#tabelTiket').DataTable().column(3).search(btn.dataset.filter, true, false).draw();
            }
        });
    });
</script>
