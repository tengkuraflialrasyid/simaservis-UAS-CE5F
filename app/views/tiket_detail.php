<?php $opsi = function ($rows) {
  foreach ($rows as $r)
    echo "<option value='{$r['id']}'>" . e($r['nama']) . '</option>';
};
$f = fn($aksi) => csrf() . "<input type='hidden' name='aksi' value='$aksi'>"; ?>
<a href="?p=tiket" class="btn btn-sm btn-outline-secondary mb-3 d-print-none"><i
    class="bi bi-arrow-left me-1"></i>Kembali</a>
<?php if ($pesan): ?>
  <div class="alert alert-danger py-2 d-print-none"><i class="bi bi-exclamation-triangle me-1"></i><?= e($pesan) ?></div>
<?php endif ?>
<div class="row g-3">
  <div class="col-lg-7 col-print-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <div class="text-muted small">Nota servis</div>
            <div class="d-flex align-items-center gap-2">
              <h1 class="h4 mb-0 font-monospace"><?= $t['no_tiket'] ?></h1>
              <button type="button" id="btnCopyTiket" class="btn btn-sm btn-outline-secondary py-0 px-2 d-print-none"
                title="Salin Nomor Tiket">
                <i class="bi bi-clipboard"></i> <span id="copyTiketLabel">Salin</span>
              </button>
            </div>
          </div><?= badge($t['status']) ?>
        </div>
        <dl class="row mb-3 small">
          <dt class="col-sm-4 text-muted">Pelanggan</dt>
          <dd class="col-sm-8"><?= e("{$t['nama']} ({$t['no_hp']})") ?></dd>
          <dt class="col-sm-4 text-muted">Perangkat</dt>
          <dd class="col-sm-8"><?= e("{$t['jenis_perangkat']} {$t['merek']}, SN {$t['no_seri']}") ?></dd>
          <dt class="col-sm-4 text-muted">Keluhan</dt>
          <dd class="col-sm-8"><?= e($t['keluhan']) ?></dd>
          <dt class="col-sm-4 text-muted">Kelengkapan</dt>
          <dd class="col-sm-8 mb-0"><?= e($t['kelengkapan']) ?></dd>
        </dl>
        <?php if ($t['foto']): ?><img src="uploads/<?= e($t['foto']) ?>" alt="Foto unit"
            class="img-thumbnail mb-3 d-print-none" width="200"><?php endif ?>
        <table class="table table-sm align-middle mb-3">
          <thead>
            <tr>
              <th>Rincian</th>
              <th class="text-end">Biaya</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Jasa</td>
              <td class="text-end"><?= rp($t['biaya_jasa']) ?></td>
            </tr>
            <?php foreach ($parts as $x): ?>
              <tr>
                <td><?= e($x['nama']) ?> <span class="text-muted">x <?= $x['jumlah'] ?></span></td>
                <td class="text-end"><?= rp($x['jumlah'] * $x['harga_satuan']) ?></td>
              </tr><?php endforeach ?>
          </tbody>
          <tfoot>
            <tr class="table-light">
              <th>Total</th>
              <th class="text-end fs-6"><?= rp($total) ?></th>
            </tr>
          </tfoot>
        </table>
        <div class="d-flex justify-content-between align-items-end">
          <div class="d-flex align-items-center gap-2">
            <div id="qr" class="bg-white p-1 rounded border"></div>
            <div class="small text-muted">Scan QR untuk<br>cek status servis</div>
          </div>
          <button class="btn btn-outline-dark d-print-none" onclick="print()"><i class="bi bi-printer me-1"></i>Cetak
            nota / PDF</button>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-5 d-print-none">
    <?php if ($next): ?>
      <div class="card mb-3">
        <div class="card-header">Ubah status</div>
        <form method="post" class="card-body"><?= $f('status') ?>
          <select class="form-select mb-2" name="status"><?php foreach ($next as $s)
            echo "<option>$s</option>"; ?></select>
          <input class="form-control mb-2" name="catatan" placeholder="Catatan / diagnosa"><button
            class="btn btn-primary w-100">Ubah status</button>
        </form>
      </div><?php endif ?>
    <?php if ($admin): ?>
      <div class="card mb-3">
        <div class="card-header">Teknisi</div>
        <form method="post" class="card-body d-flex gap-2"><?= $f('tugas') ?>
          <select class="form-select" name="teknisi_id"><?php $opsi($teknisi) ?></select><button
            class="btn btn-secondary text-nowrap">Tugaskan</button>
        </form>
      </div><?php endif ?>
    <?php if ($terbuka): ?>
      <div class="card mb-3">
        <div class="card-header">Biaya &amp; suku cadang</div>
        <div class="card-body">
          <form method="post" class="input-group mb-3"><?= $f('jasa') ?><span class="input-group-text">Rp</span><input
              class="form-control" type="number" min="0" name="biaya" value="<?= (int) $t['biaya_jasa'] ?>"
              required><button class="btn btn-secondary">Simpan jasa</button></form>
          <form method="post" class="d-flex gap-2"><?= $f('part') ?><select class="form-select"
              name="part_id"><?php $opsi($stok) ?></select><input class="form-control" style="max-width:80px"
              type="number" min="1" value="1" name="jumlah"><button class="btn btn-secondary text-nowrap">Pakai</button>
          </form>
        </div>
      </div><?php endif ?>
    <?php if ($admin && $t['status'] === STATUS[4]): ?>
      <div class="card mb-3">
        <div class="card-header">Pembayaran</div>
        <form method="post" class="card-body d-flex gap-2"><?= $f('bayar') ?>
          <select class="form-select" name="metode">
            <option>Tunai</option>
            <option>Transfer</option>
            <option>QRIS</option>
          </select><button class="btn btn-success text-nowrap">Catat pembayaran</button>
        </form>
      </div><?php endif ?>
    <div class="card">
      <div class="card-header">Riwayat</div>
      <div class="card-body">
        <ul class="tl mb-0">
          <?php foreach ($riwayat as $h)
            echo '<li><div class="small text-muted">' . e($h['waktu']) . '</div><div class="fw-semibold">' . e($h['status']) . '</div>' . ($h['catatan'] ? '<div class="small">' . e($h['catatan']) . '</div>' : '') . '</li>'; ?>
        </ul>
      </div>
    </div>
  </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
  const ticketNo = <?= json_encode($t['no_tiket']) ?>;
  new QRCode(document.getElementById('qr'), {
    width: 90,
    height: 90,
    text: new URL('cek.php?no=' + encodeURIComponent(ticketNo), location.href).href
  });

  document.getElementById('btnCopyTiket')?.addEventListener('click', async function () {
    await navigator.clipboard.writeText(ticketNo);
    const label = document.getElementById('copyTiketLabel');
    label.textContent = 'Tersalin!';
    setTimeout(() => (label.textContent = 'Salin'), 2000);
  });
</script>
