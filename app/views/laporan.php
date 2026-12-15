
<div class="mb-4">
    <h1 class="h4 mb-1">Laporan Pendapatan</h1>
    <p class="text-muted mb-0">
        Ringkasan pendapatan servis per teknisi
    </p>
</div>

<div class="card mb-4">
    <form method="get" class="card-body row g-3 align-items-end">

        <input type="hidden" name="p" value="laporan">

        <div class="col-md-3">
            <label class="form-label">Tanggal Dari</label>

            <input
                type="date"
                name="dari"
                class="form-control"
                value="<?= e($a) ?>"
                required
            >
        </div>

        <div class="col-md-3">
            <label class="form-label">Tanggal Sampai</label>

            <input
                type="date"
                name="sampai"
                class="form-control"
                value="<?= e($b) ?>"
                min="<?= e($a) ?>"
                required
            >
        </div>

        <div class="col-md-6 d-flex flex-wrap gap-2">

            <button
                type="submit"
                class="btn btn-primary"
            >
                <i class="bi bi-funnel me-1"></i>
                Tampilkan
            </button>

            <button
                type="submit"
                name="format"
                value="xlsx"
                class="btn btn-success"
            >
                <i class="bi bi-file-earmark-excel me-1"></i>
                Excel (.xlsx)
            </button>

            <button
                type="submit"
                name="format"
                value="pdf"
                class="btn btn-outline-danger"
            >
                <i class="bi bi-file-earmark-pdf me-1"></i>
                PDF
            </button>

        </div>

    </form>
</div>

<div class="card mb-4">
    <div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon bg-success-subtle text-success-emphasis"><i class="bi bi-cash-coin"></i></div>
        <div>
            <div class="text-muted small">Total pendapatan</div>
            <div class="fs-3 fw-bold lh-1"><?= rp(array_sum(array_column($rows, 'pendapatan'))) ?></div>
        </div>
    </div>

        <div class="fs-3 fw-bold">
            <?= rp(array_sum(array_column($rows, 'pendapatan'))) ?>
        </div>
    </div>
</div>

<div class="row g-4">

    <div class="col-lg-6">
        <div class="card h-100">

            <div class="card-header text-center">
                Detail Pendapatan Teknisi
            </div>

            <div class="card-body table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th class="text-center">Teknisi</th>
                            <th class="text-center">Jumlah Servis</th>
                            <th class="text-center">Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!$rows): ?>

                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    Tidak ada data laporan.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($rows as $r): ?>

                                <tr>
                                    <td><?= e($r['teknisi']) ?></td>

                                    <td>
                                        <?= (int) $r['jumlah'] ?>
                                    </td>

                                    <td>
                                        <?= rp($r['pendapatan']) ?>
                                    </td>
                                </tr>

                            <?php endforeach ?>

                        <?php endif ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">

            <div class="card-header text-center">
                Grafik Jumlah Servis
            </div>

            <div class="card-body">
                <canvas id="grafikLaporan"></canvas>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>

const labels = <?= json_encode(
    array_column($rows, 'teknisi'),
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
) ?>;

const jumlah = <?= json_encode(
    array_map('intval', array_column($rows, 'jumlah'))
) ?>;

new Chart(document.getElementById('grafikLaporan'), {

    type: 'bar',

    data: {

        labels: labels,

        datasets: [{

            label: 'Jumlah Servis',

            data: jumlah,

            backgroundColor: '#8064A2',

            borderRadius: 4,

            maxBarThickness: 45

        }]

    },

    options: {

        responsive: true,

        scales: {

            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }

        },

        plugins: {

            legend: {
                display: false
            }

        }

    }

});

</script>
