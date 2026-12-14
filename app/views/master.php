<?php $judul = ['pelanggan'=>['Data pelanggan','people'],'part'=>['Data suku cadang','cpu'],'user'=>['Data pengguna','person-gear']][$p];
$label = fn($k) => ucfirst(str_replace('_', ' ', $k)); $tampil = array_diff($kolom, ['password']); ?>
<div class="mb-3"><h1 class="h4 mb-0"><i class="bi bi-<?= $judul[1] ?> me-2"></i><?= $judul[0] ?></h1></div>
<?php if ($pesan): ?><div class="alert alert-danger py-2"><i class="bi bi-exclamation-triangle me-1"></i><?= e($pesan) ?></div><?php endif ?>
<div class="card mb-3"><div class="card-header"><?= $edit ? 'Ubah data' : 'Tambah data' ?></div>
<form method="post" class="card-body row g-3"><?= csrf() ?>
<?php foreach ($kolom as $k): ?><div class="col-md-3"><label class="form-label"><?= $label($k) ?></label>
<?php if ($k === 'role'): ?><select class="form-select" name="role"><?php foreach (['Admin','Teknisi','Pemilik'] as $r) echo '<option'.(($edit['role'] ?? '')===$r?' selected':'').">$r</option>"; ?></select>
<?php elseif ($k === 'aktif'): $av = (string)($edit['aktif'] ?? 1); ?><select class="form-select" name="aktif"><option value="1" <?= $av==='1'?'selected':'' ?>>Aktif</option><option value="0" <?= $av==='0'?'selected':'' ?>>Nonaktif</option></select>
<?php else: $tipe = $k==='password' ? 'password' : ($k==='email' ? 'email' : (in_array($k,['stok','stok_minimum','harga']) ? 'number' : 'text')); ?>
<input class="form-control" name="<?= $k ?>" type="<?= $tipe ?>" min="0" <?= $k==='password' && $edit ? 'placeholder="Kosongkan jika tidak diubah"' : '' ?> value="<?= $k==='password' ? '' : e($edit[$k] ?? '') ?>"><?php endif ?></div><?php endforeach ?>
<div class="col-12 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button><?php if ($edit): ?><a class="btn btn-outline-secondary" href="?p=<?= $p ?>">Batal</a><?php endif ?></div></form></div>
<div class="card"><div class="card-body"><div class="table-responsive"><table class="table table-hover text-center align-middle dt w-100"><thead><tr><?php foreach ($tampil as $k) echo '<th class="text-center">'.$label($k).'</th>'; ?><th class="text-center">Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><?php foreach ($tampil as $k) {
  if ($k === 'harga') echo '<td>'.rp($r[$k]).'</td>';
  elseif ($k === 'aktif') echo '<td>'.($r[$k] ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>').'</td>';
  elseif ($k === 'stok') echo '<td>'.e($r[$k]).($r['stok'] <= $r['stok_minimum'] ? ' <i class="bi bi-exclamation-triangle-fill text-warning" title="Stok menipis"></i>' : '').'</td>';
  else echo '<td>'.e($r[$k]).'</td>'; } ?>
<td class="text-center text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?p=<?= $p ?>&id=<?= $r['id'] ?>"><i class="bi bi-pencil"></i> Ubah</a>
<form method="post" class="d-inline" onsubmit="return confirm('Hapus data ini?')"><?= csrf() ?><button class="btn btn-sm btn-outline-danger" name="hapus" value="<?= $r['id'] ?>"><i class="bi bi-trash"></i> Hapus</button></form></td></tr><?php endforeach ?>
</tbody></table></div></div></div>
