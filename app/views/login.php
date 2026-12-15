<div class="container py-4">
  <div class="card shadow-lg mx-auto login-card">
    <div class="row g-0">
      
      <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 text-white login-brand-panel">
        <div>
          <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4"
            style="background:rgba(255,255,255,.12);font-size:.8rem">
            <i class="bi bi-tools"></i>
            <span class="fw-semibold">TeknoFix Medan</span>
          </div>
          <h2 class="h3 text-white fw-bold mb-2">SIMASERVIS</h2>
          <p class="small text-white-50 mb-4">Sistem Informasi Manajemen Servis terpadu untuk pencatatan unit,
            pemantauan teknisi, dan kendali stok suku cadang.</p>
        </div>

        <div class="d-flex flex-column gap-2">
          <div class="login-feature-item d-flex align-items-center gap-3">
            <i class="bi bi-ticket-perforated-fill fs-5 text-info"></i>
            <span>Manajemen tiket & riwayat perbaikan terstruktur</span>
          </div>
          <div class="login-feature-item d-flex align-items-center gap-3">
            <i class="bi bi-qr-code-scan fs-5 text-warning"></i>
            <span>Pelacakan status servis mandiri oleh pelanggan</span>
          </div>
          <div class="login-feature-item d-flex align-items-center gap-3">
            <i class="bi bi-graph-up-arrow fs-5 text-success"></i>
            <span>Rekapitulasi kinerja teknisi & laporan pendapatan</span>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card-body p-4 p-md-5">
          <div class="text-center text-lg-start mb-4">
            <div class="stat-icon bg-primary-subtle text-primary mx-auto mx-lg-0 mb-3 d-lg-none">
              <i class="bi bi-tools"></i>
            </div>
            <h1 class="h4 text-center mb-1">Selamat Datang</h1>
            <p class="text-muted text-center small mb-0">Silakan Masuk Untuk Mengelola Sistem</p>
          </div>

          <?php if ($err): ?>
            <div class="alert alert-danger py-2 small">
              <i class="bi bi-exclamation-triangle me-1"></i>
              <?= e($err) ?>
            </div>
          <?php endif ?>

          <form method="post">
            <?= csrf() ?>
            <div class="mb-3">
              <label class="form-label">Username</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input class="form-control" name="username" placeholder="Masukkan username" required autofocus>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label">Password</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="pwdInput" class="form-control" type="password" name="password"
                  placeholder="Masukkan password" required>
                <button class="btn btn-outline-secondary" type="button" id="togglePwd"
                  title="Tampilkan/Sembunyikan Password">
                  <i id="togglePwdIcon" class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <button class="btn btn-primary w-100 mb-3">
              <i class="bi bi-box-arrow-in-right me-1"></i>Masuk ke Sistem
            </button>

            <div class="text-center text-muted small my-2">atau</div>

            <a class="btn btn-outline-secondary w-100 mt-2" href="cek.php">
              <i class="bi bi-search me-1"></i>Cek Status Servis Pelanggan
            </a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('togglePwd')?.addEventListener('click', function () {
    const inp = document.getElementById('pwdInput');
    const icon = document.getElementById('togglePwdIcon');
    const isHidden = inp.type === 'password';
    inp.type = isHidden ? 'text' : 'password';
    icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
  });
</script>
