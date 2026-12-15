<?php $opsi = function ($rows) {
    foreach ($rows as $r)
        echo "<option value='{$r['id']}'>" . e($r['nama']) . '</option>';
};
$counts = ['all' => count($rows), 'menunggu' => 0, 'dikerjakan' => 0, 'selesai' => 0, 'diambil' => 0];
foreach ($rows as $r) {
    $st = strtolower($r['status'] ?? '');
    if (str_contains($st, 'tunggu') || str_contains($st, 'terima')) $counts['menunggu']++;
    elseif (str_contains($st, 'kerja') || str_contains($st, 'proses') || str_contains($st, 'cek')) $counts['dikerjakan']++;
    elseif (str_contains($st, 'selesai') || str_contains($st, 'siap')) $counts['selesai']++;
    elseif (str_contains($st, 'ambil')) $counts['diambil']++;
} ?>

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
            <button type="button" class="filter-pill active" data-filter="">Semua <span class="pill-count"><?= $counts['all'] ?></span></button>
            <button type="button" class="filter-pill" data-filter="Menunggu|Diterima">Menunggu <span class="pill-count"><?= $counts['menunggu'] ?></span></button>
            <button type="button" class="filter-pill" data-filter="Dikerjakan|Proses|Pengecekan">Dikerjakan <span class="pill-count"><?= $counts['dikerjakan'] ?></span></button>
            <button type="button" class="filter-pill" data-filter="Selesai|Siap">Selesai <span class="pill-count"><?= $counts['selesai'] ?></span></button>
            <button type="button" class="filter-pill" data-filter="Diambil">Diambil <span class="pill-count"><?= $counts['diambil'] ?></span></button>
        </div>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle dt w-100">

                <thead>

                    <tr>
                        <th class="text-center col-fit">Nomor Tiket</th>
                        <th class="text-center">Pelanggan</th>
                        <th class="text-center">Perangkat</th>
                        <th class="text-center col-fit">Status</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($rows as $r): ?>

                        <tr>

                            <td class="col-fit">
                                <a
                                    class="fw-semibold text-decoration-none"
                                    href="?p=tiket&id=<?= (int)$r['id'] ?>"
                                >
                                    <?= e($r['no_tiket']) ?>
                                </a>
                            </td>

                            <td>
                                <?= e($r['nama']) ?>
                            </td>

                            <td>
                                <?= e(
                                    $r['jenis_perangkat'] . ' ' . $r['merek']
                                ) ?>
                            </td>

                            <td>
                                <?= badge($r['status']) ?>
                            </td>

                        </tr>

                    <?php endforeach ?>

                </tbody>

            </table>

        </div>

    </div>

    <script>
    document.querySelectorAll('#ticketFilterPills .filter-pill').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#ticketFilterPills .filter-pill').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            if (window.jQuery && $.fn.DataTable.isDataTable('#tabelTiket')) {
                $('#tabelTiket').DataTable().column(3).search(btn.dataset.filter, true, false).draw();
            }
        });
    });
</script>

</div>
