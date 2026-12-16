<div class="mb-3">
    <h1 class="h4 text-info mb-0">Laporan Pendapatan</h1>
    <p class="text-black mb-0">
        Ringkasan pendapatan servis
    </p>
</div>

<div class="card mb-3 d-print-none">
    <form class="card-body row g-2 align-items-end"><input type="hidden" name="p" value="laporan">
        <div class="col-sm-auto"><label class="form-label text-warning small mb-1">Dari Tanggal</label><input type="date" name="dari"
                value="<?= e($a) ?>" class="form-control"></div>
        <div class="col-sm-auto"><label class="form-label text-danger small mb-1">Sampai Tanggal</label><input type="date" name="sampai"
                value="<?= e($b) ?>" class="form-control"></div>
        <div class="col-sm-auto d-flex flex-wrap gap-2"><button class="btn btn-primary"><i
                    class="bi bi-funnel me-1"></i>Tampilkan</button>
            <a class="btn btn-success" href="?p=laporan&dari=<?= e($a) ?>&sampai=<?= e($b) ?>&format=xlsx"><i class="bi bi-file-earmark-excel me-1"></i>Ekspor Excel</a>
            <a class="btn btn-outline-dark" href="?p=laporan&dari=<?= e($a) ?>&sampai=<?= e($b) ?>&format=pdf"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
        </div>
    </form>
</div>

<div class="card mb-3">
    <div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon bg-success-subtle text-success-emphasis"><i class="bi bi-cash-coin"></i></div>
        <div>
            <div class="small text-danger">Total pendapatan</div>
            <div class="fs-3 fw-bold lh-1"><?= rp(array_sum(array_column($rows, 'pendapatan'))) ?></div>
        </div>
    </div>
    </div>

<div class="row g-3">

    <div class="col-lg-6">
        <div class="card h-100">

            <div class="card-header text-center text-success">
                Detail Pendapatan Teknisi
            </div>

            <div class="card-body table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th class="text-center text-black">Teknisi</th>
                            <th class="text-center text-black">Jumlah Servis</th>
                            <th class="text-center text-black">Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody class="text-center align-middle">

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

            <div class="card-header text-center text-primary">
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