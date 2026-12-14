<?php $opsi = function ($rows) { foreach ($rows as $r) echo "<option value='{$r['id']}'>".e($r['nama']).'</option>'; }; ?>
<div class="d-flex justify-content-between align-items-center mb-3"><div><h1 class="h4 mb-0">Tiket servis</h1><p class="text-muted mb-0">Daftar unit yang masuk</p></div>
<?php if ($admin): ?><button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#formTiket"><i class="bi bi-plus-lg me-1"></i>Terima unit</button><?php endif ?></div>
<?php if ($pesan): ?><div class="alert alert-danger py-2"><i class="bi bi-exclamation-triangle me-1"></i><?= e($pesan) ?></div><?php endif ?>
<?php if ($admin): ?><div class="collapse <?= $pesan ? 'show' : '' ?> mb-3" id="formTiket"><div class="card"><div class="card-header">Form penerimaan unit</div>
<form method="post" enctype="multipart/form-data" class="card-body row g-3"><?= csrf() ?>
<div class="col-md-6"><label class="form-label">Pelanggan</label><select class="form-select" name="pelanggan_id" required><option value="">Pilih pelanggan</option><?php $opsi($pelanggan) ?></select></div>
<div class="col-md-6"><label class="form-label">Teknisi</label><select class="form-select" name="teknisi_id"><option value="">Belum ditugaskan</option><?php $opsi($teknisi) ?></select></div>
<div class="col-md-4"><label class="form-label">Jenis perangkat</label><input class="form-control" name="jenis_perangkat" placeholder="Laptop / PC / Printer" required></div>
<div class="col-md-4"><label class="form-label">Merek</label><input class="form-control" name="merek" required></div>
<div class="col-md-4"><label class="form-label">No. seri</label><input class="form-control" name="no_seri"></div>
<div class="col-md-6"><label class="form-label">Keluhan</label><textarea class="form-control" name="keluhan" rows="2" required></textarea></div>
<div class="col-md-6"><label class="form-label">Kelengkapan</label><textarea class="form-control" name="kelengkapan" rows="2" placeholder="Charger, tas, dll"></textarea></div>
<div class="col-md-6"><label class="form-label">Foto unit (JPG/PNG, maks 2 MB)</label><input class="form-control" type="file" name="foto" accept="image/jpeg,image/png"></div>
<div class="col-12 text-end"><button class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Buat tiket</button></div></form></div></div><?php endif ?>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle dt w-100"><thead><tr><th>Tiket</th><th>Pelanggan</th><th>Perangkat</th><th>Status</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><a class="fw-semibold text-decoration-none" href="?p=tiket&id=<?= $r['id'] ?>"><?= $r['no_tiket'] ?></a></td><td><?= e($r['nama']) ?></td><td><?= e("{$r['jenis_perangkat']} {$r['merek']}") ?></td><td><?= badge($r['status']) ?></td></tr><?php endforeach ?>
</tbody></table></div></div></div>
