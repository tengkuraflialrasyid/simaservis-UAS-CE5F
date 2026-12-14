<?php
class AuthController {
  function login() {
    $err = '';
    if ($_POST) {
      if ($u = User::login($_POST['username'] ?? '', $_POST['password'] ?? '')) { session_regenerate_id(true); $_SESSION['u'] = $u; go('index.php'); }
      $err = 'Username atau password salah.';
    }
    view('login', compact('err'));
  }
  function logout() { session_destroy(); go('index.php?p=login'); }
}
