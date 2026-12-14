# SIMASERVIS
Sistem manajemen servis perangkat komputer (PHP 8, MySQL/MariaDB, Bootstrap 5).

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
Kode awal dibuat dengan Claude. Prompt utama: "buat webnya" + PDF studi kasus.

## Pembagian tugas
1. Bagian 1 Proses Bisnis
2. Bagian 2 Database
3. Bagian 3 Backend atau Coding

## Struktur MVC
- `app/models` query dan aturan data
- `app/views` tampilan
- `app/controllers` alur request
- `index.php`, `api.php` router
