<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cek Status Servis — TeknoFix Medan</title>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <script>
    document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('simaservis_theme') || 'light');
  </script>

  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#0d6efd">
  <link rel="apple-touch-icon" href="public/css/image/TeknoFix-Icon.png">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet">
  <link href="public/css/app.css" rel="stylesheet">
  <link href="assets/css/custom.css" rel="stylesheet">
</head>

<body class="halaman-cek tracking-hero min-vh-100 py-4" style="overflow-y: auto !important; height: auto !important;">
  <div class="container my-auto" style="max-width: 580px;">

    <div class="text-center text-white mb-4">
      <img src="public/css/image/TeknoFix-Logo-Horizontal.png" alt="TeknoFix Medan" class="img-fluid mb-2"
        style="max-width: 240px;">
      <h1 class="h4 text-white mt-2 mb-1">Cek Status Servis</h1>
      <p class="small text-white-50 mb-0">TeknoFix Medan &bull; Pantau progres perbaikan unit Anda secara real-time</p>
    </div>

    <div id="off" class="alert alert-warning py-2 small d-none">
      <i class="bi bi-wifi-off me-1"></i>
      Mode offline: menampilkan data terakhir yang tersimpan.
    </div>

    <div class="card tracking-card shadow-lg">
      <div class="card-body p-4">

        <form id="f">
          <label for="no" class="form-label">Nomor Tiket Servis</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-ticket-perforated"></i></span>
            <input type="text" id="no" class="form-control text-uppercase font-monospace" placeholder="TFX-20261203-001"
              pattern="TFX-\d{8}-\d{3}" required>
            <button type="submit" class="btn btn-primary px-3">
              <i class="bi bi-search me-1"></i>Cek
            </button>
          </div>
          <div class="form-text mt-2">Masukkan nomor tiket yang tertera pada nota Anda.</div>
        </form>

        <div id="alertBox" class="d-none mt-3"></div>

        <div id="resultBox" class="d-none mt-4 pt-3 border-top">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
              <span class="text-muted small d-block">Perangkat</span>
              <h2 id="devName" class="h5 mb-0"></h2>
            </div>
            <div class="d-flex align-items-center gap-2">
              <button type="button" id="btnCopyNo" class="btn btn-sm btn-outline-secondary" title="Salin Nomor Tiket">
                <i class="bi bi-clipboard"></i> <span id="copyText">Salin No. Tiket</span>
              </button>
              <span id="statusBadge" class="badge text-bg-primary fs-6"></span>
            </div>
          </div>

          <div class="d-flex align-items-center gap-3 p-2 rounded-3 mb-2" style="background-color: var(--bg-subtle);">
            <div id="qrBox" class="bg-white p-1 rounded-2 border"></div>
            <div class="small">
              <div class="fw-semibold">QR Code Pelacakan</div>
              <div class="text-muted">Pindai untuk membuka status tiket ini langsung di ponsel.</div>
            </div>
          </div>

          <div id="stepper" class="stepper-wrap">
            <div class="step-item" data-step="0">
              <span class="step-circle"><i class="bi bi-inbox"></i></span>
              <span class="step-label">Diterima</span>
            </div>
            <div class="step-item" data-step="1">
              <span class="step-circle"><i class="bi bi-wrench-adjustable"></i></span>
              <span class="step-label">Dikerjakan</span>
            </div>
            <div class="step-item" data-step="2">
              <span class="step-circle"><i class="bi bi-check2-circle"></i></span>
              <span class="step-label">Selesai</span>
            </div>
            <div class="step-item" data-step="3">
              <span class="step-circle"><i class="bi bi-bag-check"></i></span>
              <span class="step-label">Diambil</span>
            </div>
          </div>

          <div class="rounded-3 p-3" style="background-color: var(--bg-subtle);">
            <div class="small fw-bold text-muted text-uppercase mb-3" style="letter-spacing: .04em;">
              <i class="bi bi-clock-history me-1"></i>Riwayat Progres
            </div>
            <ul id="h" class="tracking-tl mb-0"></ul>
          </div>
        </div>

      </div>
    </div>

    <div class="text-center mt-4">
      <a class="link-light text-decoration-none small opacity-75" href="index.php">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke login
      </a>
    </div>

  </div>

  <script>
    const f = document.getElementById('f');
    const no = document.getElementById('no');
    const h = document.getElementById('h');
    const off = document.getElementById('off');
    const alertBox = document.getElementById('alertBox');
    const resultBox = document.getElementById('resultBox');
    const devName = document.getElementById('devName');
    const statusBadge = document.getElementById('statusBadge');
    const qrBox = document.getElementById('qrBox');
    const btnCopyNo = document.getElementById('btnCopyNo');
    const copyText = document.getElementById('copyText');

    function tandaiOffline() {
      off.classList.toggle('d-none', navigator.onLine);
    }
    window.addEventListener('online', tandaiOffline);
    window.addEventListener('offline', tandaiOffline);
    tandaiOffline();

    const getStepIndex = (status) => {
      const s = (status || '').toLowerCase();
      if (s.includes('ambil')) return 3;
      if (s.includes('selesai') || s.includes('siap')) return 2;
      if (s.includes('kerja') || s.includes('proses') || s.includes('cek') || s.includes('tunggu sparepart')) return 1;
      return 0;
    };

    const getBadgeClass = (status) => {
      const s = (status || '').toLowerCase();
      if (s.includes('batal')) return 'badge text-bg-danger';
      if (s.includes('ambil') || s.includes('selesai')) return 'badge text-bg-success';
      if (s.includes('kerja') || s.includes('proses')) return 'badge text-bg-warning';
      return 'badge text-bg-primary';
    };

    f.onsubmit = async (ev) => {
      ev.preventDefault();
      const ticketNo = no.value.trim().toUpperCase();
      no.value = ticketNo;

      resultBox.classList.add('d-none');
      alertBox.className = 'alert alert-info py-2 small mt-3 mb-0';
      alertBox.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Memuat data tiket...';

      try {
        const response = await fetch('api/tiket/' + encodeURIComponent(ticketNo));
        const d = await response.json();

        if (d.error) {
          alertBox.className = 'alert alert-danger py-2 small mt-3 mb-0';
          alertBox.innerHTML = `<i class="bi bi-exclamation-triangle me-1"></i>${d.error}`;
          return;
        }

        alertBox.classList.add('d-none');
        resultBox.classList.remove('d-none');

        devName.textContent = `${d.jenis_perangkat} ${d.merek}`;
        statusBadge.className = getBadgeClass(d.status);
        statusBadge.textContent = d.status;

        qrBox.replaceChildren();
        const trackUrl = `${location.origin}${location.pathname}?no=${encodeURIComponent(ticketNo)}`;
        new QRCode(qrBox, { text: trackUrl, width: 56, height: 56, correctLevel: QRCode.CorrectLevel.M });

        btnCopyNo.onclick = async () => {
          await navigator.clipboard.writeText(ticketNo);
          copyText.textContent = 'Tersalin!';
          setTimeout(() => (copyText.textContent = 'Salin No. Tiket'), 2000);
        };

        const currentIdx = getStepIndex(d.status);
        const isCancelled = (d.status || '').toLowerCase().includes('batal');
        document.querySelectorAll('#stepper .step-item').forEach((el, idx) => {
          el.classList.remove('done', 'active');
          if (!isCancelled) {
            if (idx < currentIdx) el.classList.add('done');
            else if (idx === currentIdx) el.classList.add('active');
          }
        });

        h.replaceChildren();
        (d.riwayat || []).forEach((x) => {
          const li = document.createElement('li');
          li.className = 'd-flex justify-content-between align-items-center gap-2';

          const a = document.createElement('span');
          a.className = 'fw-semibold small';
          a.textContent = x.status;

          const b = document.createElement('span');
          b.className = 'text-muted font-mono';
          b.style.fontSize = '0.78rem';
          b.textContent = x.waktu;

          li.append(a, b);
          h.append(li);
        });
      } catch (err) {
        alertBox.className = 'alert alert-danger py-2 small mt-3 mb-0';
        alertBox.innerHTML = navigator.onLine
          ? '<i class="bi bi-wifi-off me-1"></i>Gagal memuat data dari server.'
          : '<i class="bi bi-wifi-off me-1"></i>Anda sedang offline dan tiket ini belum pernah dibuka sebelumnya.';
      }
    };

    const n = new URLSearchParams(location.search).get('no');
    if (n) {
      no.value = n;
      f.requestSubmit();
    }

    if ('serviceWorker' in navigator) {
      window.addEventListener('load', () => {
        navigator.serviceWorker.register('service-worker.js');
      });
    }
  </script>
</body>

</html>
