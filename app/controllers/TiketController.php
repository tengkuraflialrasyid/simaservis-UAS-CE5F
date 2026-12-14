
<?php

class TiketController {

    function index() {

        role('Admin', 'Teknisi');

        empty($_GET['id'])
            ? $this->daftar()
            : $this->detail((int) $_GET['id']);

    }

    private function daftar() {

        $me = $_SESSION['u'];

        $admin = $me['role'] === 'Admin';

        $pesan = '';

        if ($_POST) {

            role('Admin');

            $d = $_POST;

            $foto = null;

            // Validasi teks
            $rules = [
                'jenis_perangkat' => ['Jenis perangkat', 50],
                'merek' => ['Merek', 50],
                'no_seri' => ['Nomor seri', 100],
                'keluhan' => ['Keluhan', 2000],
                'kelengkapan' => ['Kelengkapan', 255]
            ];

            foreach (
                ['jenis_perangkat', 'merek', 'keluhan'] as $key
            ) {

                if (trim((string)($d[$key] ?? '')) === '') {

                    $pesan = 'Jenis perangkat, merek, dan keluhan wajib diisi.';

                    break;

                }

            }

            foreach ($rules as $key => [$label, $max]) {

                if (
                    strlen(trim((string)($d[$key] ?? ''))) > $max
                ) {

                    $pesan = "$label maksimal $max karakter.";

                    break;

                }

            }

            // Validasi pelanggan
            $pelangganId = filter_var(
                $d['pelanggan_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                !$pesan &&
                (
                    !$pelangganId ||
                    !q(
                        'SELECT id FROM pelanggan WHERE id=?',
                        [$pelangganId]
                    )->fetchColumn()
                )
            ) {

                $pesan = 'Pilih pelanggan yang tersedia.';

            }

            // Validasi teknisi
            $teknisiId = trim(
                (string)($d['teknisi_id'] ?? '')
            );

            if (!$pesan && $teknisiId !== '') {

                $teknisi = q(
                    "SELECT id FROM users
                     WHERE id=? AND role='Teknisi' AND aktif=1",
                    [(int)$teknisiId]
                )->fetchColumn();

                if (!$teknisi) {
                    $pesan = 'Teknisi yang dipilih tidak valid.';
                }

            }

            // Validasi foto
            if (
                !$pesan &&
                isset($_FILES['foto']) &&
                $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                if (
                    $_FILES['foto']['error'] !== UPLOAD_ERR_OK ||
                    $_FILES['foto']['size'] > 2 * 1024 * 1024
                ) {

                    $pesan = 'Foto gagal diunggah atau melebihi 2 MB.';

                } else {

                    $mime = mime_content_type(
                        $_FILES['foto']['tmp_name']
                    );

                    $format = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png'
                    ];

                    $ext = $format[$mime] ?? null;

                    if (!$ext) {

                        $pesan = 'Foto harus JPG atau PNG.';

                    } else {

                        $folder = dirname(__DIR__, 2) . '/uploads';

                        if (!is_dir($folder)) {
                            mkdir($folder, 0775, true);
                        }

                        $foto = bin2hex(random_bytes(12)) . '.' . $ext;

                        if (!move_uploaded_file(
                            $_FILES['foto']['tmp_name'],
                            $folder . '/' . $foto
                        )) {

                            $pesan = 'Foto tidak dapat disimpan.';

                        }

                    }

                }

            }

            // Simpan tiket
            if (!$pesan) {

                try {

                    $id = Tiket::buat(
                        $d,
                        $foto,
                        $me['id']
                    );

                    go('?p=tiket&id=' . $id);

                } catch (Throwable $e) {

                    $pesan = 'Tiket gagal disimpan. Periksa kembali data.';

                }

            }

        }

        view('tiket_list', [

            'admin' => $admin,

            'pesan' => $pesan,

            'rows' => Tiket::semua(
                $admin ? null : $me['id']
            ),

            'pelanggan' => Tiket::pelanggan(),

            'teknisi' => User::teknisi()

        ]);

    }

    private function detail($id) {

        $me = $_SESSION['u'];

        $admin = $me['role'] === 'Admin';

        $pesan = '';

        $t = Tiket::find($id);

        if (
            !$t ||
            (!$admin && $t['teknisi_id'] != $me['id'])
        ) {

            exit('Tiket tidak bisa diakses');

        }

        $terbuka = array_search(
            $t['status'],
            STATUS,
            true
        ) < 4;

        if ($_POST) {

            $aksi = $_POST['aksi'] ?? '';

            if ($aksi === 'status') {

                $status = (string)($_POST['status'] ?? '');

                $catatan = trim(
                    (string)($_POST['catatan'] ?? '')
                );

                if (
                    strlen($catatan) > 1000 ||
                    !Tiket::ubahStatus(
                        $id,
                        $status,
                        $catatan,
                        $me['id']
                    )
                ) {

                    $pesan = 'Status atau catatan tidak valid.';

                }

            } elseif ($aksi === 'tugas' && $admin) {

                Tiket::tugaskan(
                    $id,
                    (int)($_POST['teknisi_id'] ?? 0)
                );

            } elseif ($aksi === 'jasa' && $terbuka) {

                $biaya = filter_var(
                    $_POST['biaya'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if ($biaya === false || $biaya < 0) {

                    $pesan = 'Biaya jasa harus berupa angka tidak negatif.';

                } else {

                    Tiket::jasa($id, $biaya);

                }

            } elseif ($aksi === 'part' && $terbuka) {

                $jumlah = filter_var(
                    $_POST['jumlah'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if (
                    $jumlah === false ||
                    $jumlah < 1 ||
                    !Tiket::pakaiPart(
                        $id,
                        (int)($_POST['part_id'] ?? 0),
                        $jumlah
                    )
                ) {

                    $pesan = 'Suku cadang tidak valid atau stok tidak mencukupi.';

                }

            } elseif (
                $aksi === 'bayar' &&
                $admin &&
                $t['status'] === STATUS[4]
            ) {

                $metode = (string)($_POST['metode'] ?? '');

                if (!in_array(
                    $metode,
                    ['Tunai', 'Transfer', 'QRIS'],
                    true
                )) {

                    $pesan = 'Metode pembayaran tidak valid.';

                } else {

                    Tiket::bayar($t, $metode);

                }

            }

            if (!$pesan) {
                go("?p=tiket&id=$id");
            }

        }

        view('tiket_detail', [

            't' => $t,

            'admin' => $admin,

            'terbuka' => $terbuka,

            'pesan' => $pesan,

            'parts' => Tiket::parts($id),

            'total' => Tiket::total($t),

            'riwayat' => Tiket::riwayat($id),

            'next' => Tiket::berikut($t['status']),

            'teknisi' => User::teknisi(),

            'stok' => SukuCadang::tersedia()

        ]);

    }

}
