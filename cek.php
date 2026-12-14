<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Cek status servis</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>body{min-height:100vh;background:linear-gradient(135deg,#0f172a,#1d4ed8)}.card{border:0;border-radius:.75rem}</style></head>
<body class="py-5"><div class="container" style="max-width:540px">
<div class="text-center text-white mb-4"><i class="bi bi-tools fs-1"></i><h1 class="h4 mt-2 mb-1">Cek status servis</h1><p class="small opacity-75 mb-0">TeknoFix Medan</p></div>
<div class="card shadow-lg"><div class="card-body p-4">
<form id="f" class="input-group"><input id="no" class="form-control" placeholder="TFX-20261203-001" pattern="TFX-\d{8}-\d{3}" required><button class="btn btn-primary"><i class="bi bi-search me-1"></i>Cek</button></form>
<div class="form-text mb-3">Masukkan nomor tiket pada nota Anda.</div>
<div id="s" class="fw-semibold mb-2"></div><ul id="h" class="list-group list-group-flush"></ul>
</div></div>
<div class="text-center mt-3"><a class="link-light small" href="index.php"><i class="bi bi-arrow-left me-1"></i>Kembali ke login</a></div>
<script>
f.onsubmit = async ev => {
  ev.preventDefault(); h.replaceChildren(); s.className = 'fw-semibold mb-2'; s.textContent = 'Memuat...';
  try {
    const d = await (await fetch('api/tiket/' + encodeURIComponent(no.value))).json();
    s.textContent = d.error || `${d.jenis_perangkat} ${d.merek}: ${d.status}`;
    if (d.error) s.classList.add('text-danger');
    (d.riwayat || []).forEach(x => { const li = document.createElement('li'); li.className = 'list-group-item px-0 d-flex justify-content-between'; const a = document.createElement('span'); a.textContent = x.status; const b = document.createElement('span'); b.className = 'text-muted small'; b.textContent = x.waktu; li.append(a, b); h.append(li); });
  } catch (err) { s.textContent = 'Gagal memuat data.'; s.classList.add('text-danger'); }
};
const n = new URLSearchParams(location.search).get('no'); if (n) { no.value = n; f.requestSubmit(); }
</script></div></body></html>
