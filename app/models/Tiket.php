<?php
class Tiket {
  const JOIN = 'SELECT t.*,p.nama,p.no_hp FROM tiket_servis t JOIN pelanggan p ON p.id=t.pelanggan_id';
  static function semua($teknisi = null) { return q(self::JOIN.($teknisi ? ' WHERE teknisi_id=?' : '').' ORDER BY t.id DESC', $teknisi ? [$teknisi] : [])->fetchAll(); }
  static function find($id) { return q(self::JOIN.' WHERE t.id=?', [$id])->fetch(); }
  static function pelanggan() { return q('SELECT id,nama FROM pelanggan ORDER BY nama')->fetchAll(); }
  static function parts($id) { return q('SELECT s.nama,x.jumlah,x.harga_satuan FROM pemakaian_part x JOIN suku_cadang s ON s.id=x.part_id WHERE tiket_id=?', [$id])->fetchAll(); }
  static function riwayat($id) { return q('SELECT status,catatan,waktu FROM riwayat_status WHERE tiket_id=? ORDER BY id', [$id])->fetchAll(); }
  static function total($t) { return $t['biaya_jasa'] + array_sum(array_map(fn($x) => $x['jumlah']*$x['harga_satuan'], self::parts($t['id']))); }
  static function catat($id, $status, $catatan, $uid) { q('INSERT INTO riwayat_status (tiket_id,status,catatan,user_id) VALUES (?,?,?,?)', [$id,$status,$catatan,$uid]); }

  static function buat($d, $foto, $uid) {
    global $db;
    $awal = 'TFX-'.date('Ymd').'-';
    $no = $awal.sprintf('%03d', 1 + (int)q('SELECT MAX(RIGHT(no_tiket,3)) FROM tiket_servis WHERE no_tiket LIKE ?', ["$awal%"])->fetchColumn());
    q('INSERT INTO tiket_servis (no_tiket,pelanggan_id,teknisi_id,jenis_perangkat,merek,no_seri,keluhan,kelengkapan,foto,status) VALUES (?,?,?,?,?,?,?,?,?,?)',
      [$no,$d['pelanggan_id'],$d['teknisi_id'] ?: null,$d['jenis_perangkat'],$d['merek'],$d['no_seri'],$d['keluhan'],$d['kelengkapan'],$foto,STATUS[0]]);
    $id = $db->lastInsertId(); self::catat($id, STATUS[0], 'Unit diterima', $uid); return $id;
  }
  // Status harus berurutan; boleh dibatalkan sebelum selesai
  static function berikut($s) {
    $i = array_search($s, STATUS);
    if ($i === false || $i >= 5) return [];
    return $i < 4 ? [STATUS[$i+1], 'Dibatalkan'] : ['Diambil'];
  }
  static function ubahStatus($id, $baru, $catatan, $uid) {
    global $db;
    $lama = q('SELECT status FROM tiket_servis WHERE id=?', [$id])->fetchColumn();
    if (!in_array($baru, self::berikut($lama))) return false;
    if ($baru === 'Diambil' && !q('SELECT id FROM pembayaran WHERE tiket_id=?', [$id])->fetch()) return false;

    $db->beginTransaction();
    try {
      q('UPDATE tiket_servis SET status=?, tgl_selesai=IF(?=?, NOW(), tgl_selesai) WHERE id=?', [$baru,$baru,STATUS[4],$id]);
      if ($baru === 'Dibatalkan') {
        // kembalikan stok suku cadang yang sudah terpakai pada tiket ini
        q('UPDATE suku_cadang s
           JOIN (SELECT part_id, SUM(jumlah) AS j FROM pemakaian_part WHERE tiket_id=? GROUP BY part_id) x ON x.part_id=s.id
           SET s.stok=s.stok+x.j', [$id]);
      }
      self::catat($id, $baru, $catatan, $uid);
      $db->commit();
      return true;
    } catch (Throwable $e) {
      $db->rollBack();
      return false;
    }
  }
  static function tugaskan($id, $tek) { q('UPDATE tiket_servis SET teknisi_id=? WHERE id=?', [$tek,$id]); }
  static function jasa($id, $biaya) { q('UPDATE tiket_servis SET biaya_jasa=? WHERE id=?', [max(0,$biaya),$id]); }
  static function bayar($t, $metode) { q('INSERT IGNORE INTO pembayaran (tiket_id,total,metode) VALUES (?,?,?)', [$t['id'], self::total($t), $metode]); }
  static function pakaiPart($id, $part, $n) {
    global $db; $db->beginTransaction();
    if ($n > 0 && q('UPDATE suku_cadang SET stok=stok-? WHERE id=? AND stok>=?', [$n,$part,$n])->rowCount()) {
      q('INSERT INTO pemakaian_part (tiket_id,part_id,jumlah,harga_satuan) SELECT ?,id,?,harga FROM suku_cadang WHERE id=?', [$id,$n,$part]);
      $db->commit(); return true;
    }
    $db->rollBack(); return false;
  }
}