<div class="container"><div class="card shadow-lg mx-auto" style="max-width:400px"><div class="card-body p-4 p-md-5">
  <div class="text-center mb-4"><div class="stat-icon bg-primary-subtle text-primary mx-auto mb-3"><i class="bi bi-tools"></i></div>
  <h1 class="h4 mb-1">SIMASERVIS</h1><p class="text-muted small mb-0">Silakan masuk untuk melanjutkan</p></div>
  <?php if ($err): ?><div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-triangle me-1"></i><?= e($err) ?></div><?php endif ?>
  <form method="post"><?= csrf() ?>
    <label class="form-label small">Username</label>
    <div class="input-group mb-3"><span class="input-group-text"><i class="bi bi-person"></i></span><input class="form-control" name="username" placeholder="Username" required autofocus></div>
    <label class="form-label small">Password</label>
    <div class="input-group mb-4"><span class="input-group-text"><i class="bi bi-lock"></i></span><input class="form-control" type="password" name="password" placeholder="Password" required></div>
    <button class="btn btn-primary w-100 mb-3">Masuk</button>
    <a class="btn btn-outline-secondary w-100" href="cek.php"><i class="bi bi-search me-1"></i>Cek status servis</a>
  </form></div></div></div>
