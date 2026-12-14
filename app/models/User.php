<?php
class User {
  static function login($u, $pw) {
    $r = q('SELECT * FROM users WHERE username=? AND aktif=1', [$u])->fetch();
    return $r && password_verify($pw, $r['password']) ? $r : null;
  }
  static function teknisi() { return q("SELECT id,nama FROM users WHERE role='Teknisi' AND aktif=1")->fetchAll(); }
}
