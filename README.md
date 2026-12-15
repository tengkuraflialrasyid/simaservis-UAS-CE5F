# SIMASERVIS
Sistem Informasi Manajemen Servis Perangkat Komputer untuk TeknoFix Medan. Proyek akhir mata kuliah Pemrograman Web, D3 Teknik Komputer, Politeknik Negeri Medan.
| | |
|---|---|
| Aplikasi (URL publik) | https://tengkurafli.com/simaservis/ |
| Halaman cek status pelanggan | https://tengkurafli.com/simaservis/cek.php |
| Repositori | https://github.com/tengkuraflialrasyid/simaservis-UAS-CE5F |
| Video demo |  |

## Deskripsi

TeknoFix Medan adalah usaha servis laptop, PC, printer, dan perangkat jaringan dengan 2 teknisi, 1 admin, dan sekitar 15 unit masuk per hari. Pencatatan sebelumnya memakai buku tulis dan grup WhatsApp, sehingga nota hilang, pelanggan harus menelepon untuk menanyakan progres, stok suku cadang tidak terpantau, dan pemilik tidak punya laporan.

SIMASERVIS menangani penerimaan unit, pelacakan status servis, pengelolaan stok suku cadang, pembayaran dan nota, serta laporan. Pelanggan dapat mengecek status servis sendiri lewat nomor tiket tanpa login.

# Fitur Utama

### Manajemen Akses & Keamanan
* **Multi-Role Authentication**: Pembagian hak akses khusus untuk **Admin**, **Teknisi**, dan **Pemilik**.
* **Perlindungan Keamanan**: Dilengkapi proteksi **CSRF Token**, sanitasi output XSS (`e()`), pembatasan akses direktori inti (`app/.htaccess`), serta pengamanan folder unggahan (`uploads/.htaccess`).
* **Split-Screen Login**: Antarmuka masuk modern dengan fitur *show/hide password*.

### Antarmuka Modern (UI/UX)
* **Design System Kustom**: Menggunakan tipografi **Plus Jakarta Sans** dan **JetBrains Mono** (untuk nomor tiket & nominal), kartu berbayang lembut (*soft elevation*), serta *soft pastel pill badges*.
* **Dark & Light Mode**: Pengubah tema gelap/terang otomatis yang tersimpan secara persisten melalui `localStorage`.
* **Tabel Interaktif**: Terintegrasi dengan **DataTables** untuk pencarian instan, pengurutan, dan *pagination*.

### Operasional & Pelacakan Servis
* **Dashboard KPI & Peringatan Stok**: Ringkasan statistik bulanan dengan kartu gradasi serta notifikasi otomatis apabila stok suku cadang menyentuh batas minimum.
* **Manajemen Tiket & Quick Filter**: Penerimaan unit masuk lengkap dengan unggah foto kondisi awal perangkat serta filter cepat berdasarkan status (*Menunggu*, *Dikerjakan*, *Selesai*, *Diambil*).
* **Pelacakan Publik Mandiri (`cek.php`)**: Pelanggan dapat memantau progres perbaikan secara *real-time* menggunakan nomor tiket tanpa perlu login, dilengkapi **Visual Progress Stepper** dan riwayat pengerjaan.
* **Master Data & Laporan**: Pengelolaan terpusat untuk data pelanggan, suku cadang, pengguna, serta rekapitulasi performa dan pendapatan per teknisi.

# Struktur Direktori (Arsitektur MVC)

```text
simaservis/
├── app/
│   ├── controllers/        # Logika alur aplikasi (Auth, Dashboard, Tiket, Master, Laporan, Api)
│   ├── models/             # Query database & pengelolaan data (User, Tiket, Master, SukuCadang, Laporan)
│   ├── views/              # Antarmuka pengguna (layout, login, dashboard, tiket, master, laporan)
│   ├── bootstrap.php       # Inisialisasi session, koneksi DB, dan fungsi helper global
│   ├── config.php          # Konfigurasi kredensial database
│   └── .htaccess           # Proteksi akses langsung ke folder aplikasi
├── assets/
│   ├── css/custom.css      # Design tokens, dark mode, komponen modern, dan utilitas tabel
│   └── js/app.js           # Pengelola tema (Light/Dark) & interaksi global
├── uploads/                # Penyimpanan foto kondisi unit servis
├── api.php                 # Endpoint API pelacakan status tiket (JSON)
├── cek.php                 # Halaman publik pelacakan servis pelanggan
├── database.sql            # Skema & struktur tabel database MySQL
└── index.php               # Front controller utama aplikasi
```
# Tools yang Digunakan

* **Backend**: PHP 8.x (Native MVC Architecture)
* **Database**: MySQL / MariaDB (PDO)
* **Frontend**: HTML5, CSS3, JavaScript
* **UI Framework & Library**: Bootstrap 5.3, Bootstrap Icons, DataTables, Google Fonts
* **Deployment**: GitHub Actions

## Instalasi (XAMPP)
1. Salin folder `simaservis` ke `htdocs`, jalankan Apache dan MySQL.
2. phpMyAdmin > Import > `database.sql`.
3. Buka http://localhost/simaservis/

## Akun uji (password: rahasia123)
admin, budi (Teknisi), sari (Teknisi), pemilik

## API
- GET `api/tiket/{no_tiket}`
- GET `api/suku-cadang`
- POST `api/tiket/{id}/status` header `X-API-Token`, body `{"status":"Diagnosa","catatan":"..."}`

## Penggunaan AI

Dalam proses pengembangan SIMASERVIS, AI generatif dimanfaatkan sebagai alat bantu untuk mendukung pengerjaan proyek tersebut terutama dalam memahami konsep pemrograman, menganalisis kebutuhan sistem, mencari solusi terhadap kendala, serta memberikan saran perbaikan.

**Bentuk penggunaan AI:**
- Memberikan saran pengembangan fitur sesuai kebutuhan sistem.
- Membantu menganalisis kesalahan dan kendala pada kode program.
- Memberikan masukan untuk memperbaiki tampilan antarmuka menggunakan Bootstrap 5.
- Membantu menyusun dokumentasi proyek.

**Prompt utama yang digunakan:**
- "Bantu analisis kebutuhan sistem SIMASERVIS berdasarkan studi kasus dan berikan saran pengembangan fitur yang sesuai."
- "Jelaskan penerapan PHP dan konsep MVC pada sistem SIMASERVIS serta berikan arahan untuk memperbaiki kode yang belum sesuai."
- "Bantu identifikasi penyebab kesalahan pada kode PHP dan berikan alternatif solusi agar fitur berjalan sesuai fungsinya."

## Pembagian tugas
1. Bagian 1 Proses Bisnis (Joy)
2. Bagian 2 Database (Rafli)
3. Bagian 3 Backend atau Coding (Nicholas)

## Struktur MVC
- `app/models` query dan aturan data
- `app/views` tampilan
- `app/controllers` alur request
- `index.php`, `api.php` router
