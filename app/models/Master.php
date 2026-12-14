<?php

class Master {

    const DATA = [
        'pelanggan' => [
            'pelanggan',
            ['nama', 'no_hp', 'email', 'alamat']
        ],
        'part' => [
            'suku_cadang',
            ['kode', 'nama', 'kategori', 'stok', 'stok_minimum', 'harga']
        ],
        'user' => [
            'users',
            ['nama', 'username', 'password', 'role', 'aktif']
        ]
    ];

    static function all($p) {
        if (!isset(self::DATA[$p])) {
            throw new Exception('Jenis data tidak dikenal.');
        }
        return q('SELECT * FROM ' . self::DATA[$p][0] . ' ORDER BY id DESC')->fetchAll();
    }

    static function find($p, $id) {
        if (!isset(self::DATA[$p])) {
            throw new Exception('Jenis data tidak dikenal.');
        }
        return q('SELECT * FROM ' . self::DATA[$p][0] . ' WHERE id=?', [$id])->fetch();
    }

    // True kalau $id adalah satu-satunya Admin yang aktif
    private static function adminTerakhir($id) {
        $lama = q('SELECT role, aktif FROM users WHERE id=?', [$id])->fetch();
        if (!$lama || $lama['role'] !== 'Admin' || (int) $lama['aktif'] !== 1) {
            return false;
        }
        $lain = (int) q(
            "SELECT COUNT(*) FROM users WHERE role='Admin' AND aktif=1 AND id<>?",
            [$id]
        )->fetchColumn();
        return $lain === 0;
    }

    // Cegah perubahan yang membuat akun sendiri / admin terakhir hilang aksesnya
    private static function jagaAkun($id, $data) {
        $turun = ($data['role'] ?? '') !== 'Admin' || (int) ($data['aktif'] ?? 0) !== 1;
        if (!$turun) {
            return;
        }
        if ($id === (int) ($_SESSION['u']['id'] ?? 0)) {
            throw new Exception('Anda tidak bisa menonaktifkan atau menurunkan peran akun Anda sendiri.');
        }
        if (self::adminTerakhir($id)) {
            throw new Exception('Harus tersisa minimal satu Admin aktif.');
        }
    }

    static function delete($p, $id) {
        if (!isset(self::DATA[$p])) {
            throw new Exception('Jenis data tidak dikenal.');
        }

        $id = (int) $id;

        if ($p === 'user') {
            if ($id === (int) ($_SESSION['u']['id'] ?? 0)) {
                throw new Exception('Anda tidak bisa menghapus akun yang sedang Anda pakai.');
            }
            if (self::adminTerakhir($id)) {
                throw new Exception('Admin aktif terakhir tidak bisa dihapus.');
            }
        }

        q('DELETE FROM ' . self::DATA[$p][0] . ' WHERE id=?', [$id]);
    }

    static function save($p, $id, $input) {
        if (!isset(self::DATA[$p])) {
            throw new Exception('Jenis data tidak dikenal.');
        }

        $id = (int) $id;

        [$tabel, $kolom] = self::DATA[$p];

        $data = [];

        $batas = [
            'nama' => 100,
            'no_hp' => 20,
            'email' => 100,
            'alamat' => 255,
            'kode' => 20,
            'kategori' => 50,
            'username' => 50,
            'password' => 72
        ];

        foreach ($kolom as $k) {

            $v = trim((string) ($input[$k] ?? ''));

            // Validasi password
            if ($k === 'password') {

                if ($v === '' && $id) {
                    continue;
                }

                if ($v === '') {
                    throw new Exception('Password wajib diisi.');
                }

                if (strlen($v) < 8 || strlen($v) > 72) {
                    throw new Exception('Password harus 8 sampai 72 karakter.');
                }

                $v = password_hash($v, PASSWORD_DEFAULT);

            }

            // Validasi nomor HP
            elseif ($k === 'no_hp') {

                if (!preg_match(
                    '/^(?:08[0-9]{8,11}|628[0-9]{8,11}|\+628[0-9]{8,11})$/',
                    $v
                )) {
                    throw new Exception('Nomor HP tidak valid. Contoh: 081234567890.');
                }

            }

            // Validasi email
            elseif ($k === 'email') {

                if ($v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
                    throw new Exception('Format email tidak valid.');
                }

            }

            // Validasi data wajib
            elseif ($v === '' && !in_array($k, ['alamat', 'kategori'], true)) {

                throw new Exception(
                    ucfirst(str_replace('_', ' ', $k)) . ' wajib diisi.'
                );

            }

            // Validasi panjang input
            if (isset($batas[$k]) && strlen($v) > $batas[$k]) {

                throw new Exception(
                    ucfirst(str_replace('_', ' ', $k)) .
                    ' maksimal ' . $batas[$k] . ' karakter.'
                );

            }

            // Validasi angka
            if (in_array($k, ['stok', 'stok_minimum', 'harga', 'aktif'], true)) {

                if (!ctype_digit((string) $v)) {
                    throw new Exception(
                        ucfirst($k) . ' harus berupa angka positif atau nol.'
                    );
                }

            }

            // Status aktif hanya boleh 0 atau 1
            if ($k === 'aktif' && !in_array($v, ['0', '1'], true)) {
                throw new Exception('Status aktif tidak valid.');
            }

            // Validasi role
            if ($k === 'role') {

                if (!in_array($v, ['Admin', 'Teknisi', 'Pemilik'], true)) {
                    throw new Exception('Role tidak valid.');
                }

            }

            $data[$k] = $v;
        }

        // Pengamanan akun saat mengedit pengguna
        if ($p === 'user' && $id) {
            self::jagaAkun($id, $data);
        }

        $set = implode(',', array_map(fn($k) => "$k=?", array_keys($data)));

        if ($id) {

            if ($data) {
                q("UPDATE $tabel SET $set WHERE id=?", [...array_values($data), $id]);
            }

        } else {

            q("INSERT INTO $tabel SET $set", array_values($data));

        }

    }

}