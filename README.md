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

Dalam proses pengembangan SIMASERVIS, AI generatif dimanfaatkan sebagai alat bantu untuk mendukung pengerjaan proyek, terutama dalam memahami konsep pemrograman, menganalisis kebutuhan sistem, mencari solusi terhadap kendala, serta memberikan saran perbaikan.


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
1. Bagian 1 Proses Bisnis
2. Bagian 2 Database
3. Bagian 3 Backend atau Coding

## Struktur MVC
- `app/models` query dan aturan data
- `app/views` tampilan
- `app/controllers` alur request
- `index.php`, `api.php` router
