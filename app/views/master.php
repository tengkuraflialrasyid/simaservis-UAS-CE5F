<?php

$judul = [
    'pelanggan' => ['Data Pelanggan', 'people'],
    'part' => ['Data Suku Cadang', 'cpu'],
    'user' => ['Data Pengguna', 'person-gear']
][$p];

$label = fn($k) => ucfirst(str_replace('_', ' ', $k));

$tampil = array_diff($kolom, ['password']);

$batas = [
    'nama' => 100,
    'no_hp' => 20,
    'email' => 100,
    'alamat' => 255,
    'kode' => 20,
    'kategori' => 50,
    'username' => 50
];

?>

<?php $formTerbuka = $edit || $pesan; ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h4 mb-0">
        <i class="bi bi-<?= $judul[1] ?> me-2"></i>
        <?= $judul[0] ?>
    </h1>

    <button
        class="btn btn-primary"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#formMaster"
        aria-expanded="<?= $formTerbuka ? 'true' : 'false' ?>"
        aria-controls="formMaster"
    >
        <i class="bi bi-plus-lg me-1"></i>
        Tambah <?= $judul[0] ?>
    </button>
</div>

<?php if ($pesan): ?>

    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle me-1"></i>
        <?= e($pesan) ?>
    </div>

<?php endif ?>

<div class="collapse <?= $formTerbuka ? 'show' : '' ?>" id="formMaster">

<div class="card mb-4">

    <div class="card-header">
        <?= $edit ? 'Ubah Data' : 'Tambah Data' ?>
    </div>

    <form method="post" class="card-body row g-3">

        <?= csrf() ?>

        <?php foreach ($kolom as $k): ?>

            <div class="col-md-4">

                <label class="form-label">
                    <?= $label($k) ?>
                </label>

                <?php if ($k === 'role'): ?>

                    <select class="form-select" name="role" required>

                        <?php foreach (
                            ['Admin', 'Teknisi', 'Pemilik'] as $r
                        ): ?>

                            <option
                                value="<?= e($r) ?>"
                                <?= ($edit['role'] ?? '') === $r ? 'selected' : '' ?>
                            >
                                <?= e($r) ?>
                            </option>

                        <?php endforeach ?>

                    </select>

                <?php elseif ($k === 'aktif'): ?>

                    <select class="form-select" name="aktif" required>

                        <option value="1"
                            <?= (string)($edit['aktif'] ?? 1) === '1' ? 'selected' : '' ?>>
                            Aktif
                        </option>

                        <option value="0"
                            <?= (string)($edit['aktif'] ?? 1) === '0' ? 'selected' : '' ?>>
                            Nonaktif
                        </option>

                    </select>

                <?php else:

                    $tipe = $k === 'password'
                        ? 'password'
                        : ($k === 'email'
                            ? 'email'
                            : (in_array(
                                $k,
                                ['stok', 'stok_minimum', 'harga']
                            ) ? 'number' : 'text'));

                ?>

                    <input
                        class="form-control"
                        type="<?= $tipe ?>"
                        name="<?= e($k) ?>"
                        value="<?= $k === 'password' ? '' : e($edit[$k] ?? '') ?>"
                        <?= isset($batas[$k]) ? 'maxlength="' . $batas[$k] . '"' : '' ?>
                        <?= in_array($k, ['stok', 'stok_minimum', 'harga']) ? 'min="0"' : '' ?>
                        <?= $k === 'no_hp' ? 'pattern="(?:08[0-9]{8,11}|628[0-9]{8,11}|\+628[0-9]{8,11})" inputmode="tel" placeholder="081234567890"' : '' ?>
                        <?= $k === 'password' ? 'minlength="8" maxlength="72"' : '' ?>
                        <?= $k === 'password' && $edit ? 'placeholder="Kosongkan jika tidak diubah"' : '' ?>
                        <?= in_array($k, ['nama', 'no_hp', 'username', 'kode', 'password']) && !$edit ? 'required' : '' ?>
                    >

                <?php endif ?>

            </div>

        <?php endforeach ?>

        <div class="col-12">

            <button class="btn btn-primary" type="submit">
                <i class="bi bi-save me-1"></i>
                Simpan
            </button>

            <?php if ($edit): ?>

                <a
                    href="?p=<?= e($p) ?>"
                    class="btn btn-outline-secondary"
                >
                    Batal
                </a>

            <?php else: ?>

                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    data-bs-toggle="collapse"
                    data-bs-target="#formMaster"
                >
                    Batal
                </button>

            <?php endif ?>

        </div>

    </form>

</div>

</div>

<div class="card">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle dt w-100">

                <thead>
                    <tr>

                        <?php foreach ($tampil as $k): ?>

                            <th><?= $label($k) ?></th>

                        <?php endforeach ?>

                        <th class="text-center col-fit">Aksi</th>

                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($rows as $r): ?>

                        <tr>

                            <?php foreach ($tampil as $k): ?>

                                <?php if ($k === 'harga'): ?>

                                    <td><?= rp($r[$k]) ?></td>

                                <?php elseif ($k === 'aktif'): ?>

                                    <td>
                                        <?= $r[$k] ? 'Aktif' : 'Nonaktif' ?>
                                    </td>

                                <?php elseif ($k === 'stok'): ?>

                                    <td><?= e($r[$k]) ?></td>

                                <?php else: ?>

                                    <td><?= e($r[$k]) ?></td>

                                <?php endif ?>

                            <?php endforeach ?>

                            <td class="text-center col-fit">

                                <div class="aksi-wrapper">

                                    <a
                                        href="?p=<?= e($p) ?>&id=<?= (int)$r['id'] ?>"
                                        class="btn btn-action btn-action-edit"
                                        title="Ubah data"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                        <span>Ubah</span>
                                    </a>

                                    <form
                                        method="post"
                                        class="form-hapus"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                                    >

                                        <?= csrf() ?>

                                        <button
                                            class="btn btn-action btn-action-delete"
                                            type="submit"
                                            name="hapus"
                                            value="<?= (int)$r['id'] ?>"
                                            title="Hapus data"
                                        >
                                            <i class="bi bi-trash3"></i>
                                            <span>Hapus</span>
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
