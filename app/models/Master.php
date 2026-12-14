<?php
class Master {
  const DATA = ['pelanggan'=>['pelanggan',['nama','no_hp','email','alamat']],
    'part'=>['suku_cadang',['kode','nama','kategori','stok','stok_minimum','harga']],
    'user'=>['users',['nama','username','password','role','aktif']]];
  static function all($p) { return q('SELECT * FROM '.self::DATA[$p][0].' ORDER BY id DESC')->fetchAll(); }
  static function find($p, $id) { return q('SELECT * FROM '.self::DATA[$p][0].' WHERE id=?', [$id])->fetch(); }
  static function delete($p, $id) { q('DELETE FROM '.self::DATA[$p][0].' WHERE id=?', [$id]); }
  static function save($p, $id, $input) {
    [$tabel, $kolom] = self::DATA[$p]; $d = [];
    foreach ($kolom as $k) {
      $v = trim($input[$k] ?? '');
      if ($k === 'password') { if ($v === '') { if ($id) continue; throw new Exception('Password wajib diisi'); } $v = password_hash($v, PASSWORD_DEFAULT); }
      elseif ($v === '' && !in_array($k, ['email','alamat','kategori'])) throw new Exception("$k wajib diisi");
      if (in_array($k, ['stok','stok_minimum','harga','aktif']) && (!is_numeric($v) || $v < 0)) throw new Exception("$k harus angka positif");
      $d[$k] = $v;
    }
    $set = implode(',', array_map(fn($k) => "$k=?", array_keys($d)));
    if ($id) q("UPDATE $tabel SET $set WHERE id=?", [...array_values($d), $id]);
    else q("INSERT INTO $tabel SET $set", array_values($d));
  }
}
