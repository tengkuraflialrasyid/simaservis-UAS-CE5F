<div class="mb-3"><h1 class="h4 mb-0">Laporan pendapatan</h1><p class="text-muted mb-0">Per teknisi berdasarkan periode</p></div>
<div class="card mb-3 d-print-none"><form class="card-body row g-2 align-items-end"><input type="hidden" name="p" value="laporan">
<div class="col-sm-auto"><label class="form-label small mb-1">Dari</label><input type="date" name="dari" value="<?= e($a) ?>" class="form-control"></div>
<div class="col-sm-auto"><label class="form-label small mb-1">Sampai</label><input type="date" name="sampai" value="<?= e($b) ?>" class="form-control"></div>
<div class="col-sm-auto d-flex flex-wrap gap-2"><button class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Tampilkan</button>
<button class="btn btn-success" name="csv" value="1"><i class="bi bi-file-earmark-excel me-1"></i>Ekspor Excel (CSV)</button>
<button type="button" class="btn btn-outline-dark" onclick="print()"><i class="bi bi-printer me-1"></i>PDF</button></div></form></div>
<div class="card mb-3"><div class="card-body d-flex align-items-center gap-3"><div class="stat-icon bg-success-subtle text-success-emphasis"><i class="bi bi-cash-coin"></i></div>
<div><div class="text-muted small">Total pendapatan</div><div class="fs-3 fw-bold lh-1"><?= rp(array_sum(array_column($rows,'pendapatan'))) ?></div></div></div></div>
<div class="row g-3"><div class="col-lg-6"><div class="card h-100"><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th class="text-center">Teknisi</th><th class="text-center">Jumlah servis</th><th class="text-center">Pendapatan</th></tr></thead><tbody class="text-center align-middle">
<?php if (!$rows) echo '<tr><td colspan="3" class="text-center text-muted py-4">Tidak ada data pada periode ini.</td></tr>';
foreach ($rows as $r) echo '<tr><td>'.e($r['teknisi'])."</td><td class='text-center'>{$r['jumlah']}</td><td class='text-center'>".rp($r['pendapatan']).'</td></tr>'; ?></tbody></table></div></div></div></div>
<div class="col-lg-6"><div class="card h-100"><div class="card-header text-center">Grafik Jumlah Servis</div><div class="card-body"><canvas id="g"></canvas></div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>new Chart(document.getElementById('g'),{type:'bar',data:{labels:<?= json_encode(array_column($rows,'teknisi'), JSON_HEX_TAG) ?>,datasets:[{label:'Jumlah servis',backgroundColor:'#1d4ed8',borderRadius:6,data:<?= json_encode(array_column($rows,'jumlah')) ?>}]},options:{scales:{y:{beginAtZero:true,ticks:{precision:0}}}}})</script>
