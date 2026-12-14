<?php
class SukuCadang {
  static function semua() { return q('SELECT kode,nama,kategori,stok,harga FROM suku_cadang')->fetchAll(); }
  static function tersedia() { return q('SELECT id,nama FROM suku_cadang WHERE stok>0')->fetchAll(); }
  static function menipis() { return q('SELECT nama,stok FROM suku_cadang WHERE stok<=stok_minimum')->fetchAll(); }
}
