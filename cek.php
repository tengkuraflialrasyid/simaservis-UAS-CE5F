<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Cek Status Servis</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#0d6efd">
    <link rel="apple-touch-icon" href="public/css/image/TeknoFix-Icon.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="public/css/app.css" rel="stylesheet">
</head>

<body class="halaman-cek py-5">

    <div class="container" style="max-width: 540px;">

        <div class="text-center text-white mb-4">

        <img src="public/css/image/TeknoFix-Logo-Horizontal.png"
        alt="TeknoFix Medan"
        class="img-fluid mb-3"
        style="max-width: 260px;"
        >

            <h1 class="h4 mt-2 mb-1">
                Cek Status Servis
            </h1>

            <p class="small opacity-75 mb-0">
                TeknoFix Medan
            </p>

        </div>

        <div id="off" class="alert alert-warning py-2 small d-none">
            <i class="bi bi-wifi-off me-1"></i>
            Mode offline: menampilkan data terakhir yang tersimpan.
        </div>

        <div class="card shadow-lg">
            <div class="card-body p-4">

                <form id="f" class="input-group">

                    <input
                        type="text"
                        id="no"
                        class="form-control"
                        placeholder="TFX-20261203-001"
                        pattern="TFX-\d{8}-\d{3}"
                        required
                    >

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Cek
                    </button>

                </form>

                <div class="form-text mb-3">
                    Masukkan nomor tiket pada nota Anda.
                </div>

                <div id="s" class="fw-semibold mb-2"></div>

                <ul id="h" class="list-group list-group-flush"></ul>

            </div>
        </div>

        <div class="text-center mt-3">
            <a class="link-light small" href="index.php">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke login
            </a>
        </div>

    </div>

    <script>
        const f = document.getElementById('f');
        const no = document.getElementById('no');
        const s = document.getElementById('s');
        const h = document.getElementById('h');
        const off = document.getElementById('off');

        function tandaiOffline() {
            off.classList.toggle('d-none', navigator.onLine);
        }
        window.addEventListener('online', tandaiOffline);
        window.addEventListener('offline', tandaiOffline);
        tandaiOffline();

        f.onsubmit = async ev => {
            ev.preventDefault();

            h.replaceChildren();

            s.className = 'fw-semibold mb-2';
            s.textContent = 'Memuat...';

            try {
                const response = await fetch(
                    'api/tiket/' + encodeURIComponent(no.value)
                );

                const d = await response.json();

                s.textContent = d.error ||
                    `${d.jenis_perangkat} ${d.merek}: ${d.status}`;

                if (d.error) {
                    s.classList.add('text-danger');
                }

                (d.riwayat || []).forEach(x => {
                    const li = document.createElement('li');

                    li.className =
                        'list-group-item px-0 d-flex justify-content-between';

                    const a = document.createElement('span');
                    a.textContent = x.status;

                    const b = document.createElement('span');
                    b.className = 'text-muted small';
                    b.textContent = x.waktu;

                    li.append(a, b);
                    h.append(li);
                });

            } catch (err) {
                s.textContent = navigator.onLine
                    ? 'Gagal memuat data.'
                    : 'Anda sedang offline dan tiket ini belum pernah dibuka sebelumnya.';
                s.classList.add('text-danger');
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
