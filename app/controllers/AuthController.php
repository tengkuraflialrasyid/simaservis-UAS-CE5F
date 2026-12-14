<?php
class AuthController {
  const MAKS_GAGAL = 5;
  const BLOK_MENIT = 15;

  function login() {
    $err = '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if ($_POST) {
      $gagal = (int) q('SELECT COUNT(*) FROM login_gagal WHERE ip=? AND waktu > NOW() - INTERVAL '.self::BLOK_MENIT.' MINUTE', [$ip])->fetchColumn();
      if ($gagal >= self::MAKS_GAGAL) {
        $err = 'Terlalu banyak percobaan gagal. Coba lagi dalam '.self::BLOK_MENIT.' menit.';
      } elseif ($u = User::login($_POST['username'] ?? '', $_POST['password'] ?? '')) {
        q('DELETE FROM login_gagal WHERE ip=?', [$ip]);
        unset($u['password']);
        session_regenerate_id(true);
        $_SESSION['u'] = $u;
        go('index.php');
      } else {
        q('INSERT INTO login_gagal (ip,username) VALUES (?,?)', [$ip, substr((string)($_POST['username'] ?? ''), 0, 50)]);
        $err = 'Username atau password salah.';
      }
    }
    view('login', compact('err'));
  }

  function logout() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      session_destroy();
      go('index.php?p=login');
    }
    go('index.php'); // akses lewat link (GET) tidak lagi mengeluarkan user
  }
}