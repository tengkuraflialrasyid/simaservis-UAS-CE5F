SET SESSION auto_increment_increment = 1, auto_increment_offset = 1;
CREATE DATABASE IF NOT EXISTS simaservis; USE simaservis;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS login_gagal, pembayaran, pemakaian_part, riwayat_status, tiket_servis, suku_cadang, pelanggan, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, username VARCHAR(50) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL, role ENUM('Admin','Teknisi','Pemilik') NOT NULL, aktif TINYINT DEFAULT 1);
CREATE TABLE pelanggan (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, no_hp VARCHAR(20) NOT NULL, email VARCHAR(100), alamat VARCHAR(255));
CREATE TABLE tiket_servis (id INT AUTO_INCREMENT PRIMARY KEY, no_tiket VARCHAR(20) UNIQUE NOT NULL, pelanggan_id INT NOT NULL, teknisi_id INT, jenis_perangkat VARCHAR(50), merek VARCHAR(50), no_seri VARCHAR(100), keluhan TEXT, kelengkapan VARCHAR(255), foto VARCHAR(100), status VARCHAR(40) NOT NULL, biaya_jasa INT DEFAULT 0, tgl_masuk DATETIME DEFAULT CURRENT_TIMESTAMP, tgl_selesai DATETIME, INDEX(status), INDEX(tgl_masuk), FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id), FOREIGN KEY (teknisi_id) REFERENCES users(id));
CREATE TABLE riwayat_status (id INT AUTO_INCREMENT PRIMARY KEY, tiket_id INT NOT NULL, status VARCHAR(40), catatan TEXT, user_id INT, waktu DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (tiket_id) REFERENCES tiket_servis(id), FOREIGN KEY (user_id) REFERENCES users(id));
CREATE TABLE suku_cadang (id INT AUTO_INCREMENT PRIMARY KEY, kode VARCHAR(20) UNIQUE NOT NULL, nama VARCHAR(100) NOT NULL, kategori VARCHAR(50), stok INT NOT NULL DEFAULT 0, stok_minimum INT NOT NULL DEFAULT 3, harga INT NOT NULL);
CREATE TABLE pemakaian_part (id INT AUTO_INCREMENT PRIMARY KEY, tiket_id INT NOT NULL, part_id INT NOT NULL, jumlah INT NOT NULL, harga_satuan INT NOT NULL, FOREIGN KEY (tiket_id) REFERENCES tiket_servis(id), FOREIGN KEY (part_id) REFERENCES suku_cadang(id));
CREATE TABLE pembayaran (id INT AUTO_INCREMENT PRIMARY KEY, tiket_id INT UNIQUE NOT NULL, total INT NOT NULL, metode VARCHAR(20), tgl_bayar DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (tiket_id) REFERENCES tiket_servis(id));
CREATE TABLE login_gagal (id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45) NOT NULL, username VARCHAR(50), waktu DATETIME DEFAULT CURRENT_TIMESTAMP, INDEX(ip, waktu));

INSERT INTO users (nama,username,password,role) VALUES ('Admin','admin','$2y$10$fUU.N1r3aIIXmzZ0G.doJesy5SK.YLwPKin8uov.lRj3/IgUfDQwe','Admin'),('Budi','budi','$2y$10$fUU.N1r3aIIXmzZ0G.doJesy5SK.YLwPKin8uov.lRj3/IgUfDQwe','Teknisi'),('Sari','sari','$2y$10$fUU.N1r3aIIXmzZ0G.doJesy5SK.YLwPKin8uov.lRj3/IgUfDQwe','Teknisi'),('Pemilik','pemilik','$2y$10$fUU.N1r3aIIXmzZ0G.doJesy5SK.YLwPKin8uov.lRj3/IgUfDQwe','Pemilik');

INSERT INTO pelanggan (nama,no_hp,email,alamat) VALUES
('Andi Pratama','081200000001','andi@example.com','Jl. Gatot Subroto No. 12, Medan'),
('Rina Sari','081200000002','rina@example.com','Jl. Setia Budi No. 45, Medan'),
('Doni Saputra','081200000003','doni@example.com','Jl. Sudirman No. 8, Binjai'),
('Maya Lestari','081200000004','maya@example.com','Jl. Dr. Mansur No. 3, Medan'),
('Fajar Nugroho','081200000005','fajar@example.com','Jl. Lubuk Pakam No. 21, Deli Serdang'),
('Siti Aisyah','081200000006','siti@example.com','Jl. Ringroad No. 77, Medan'),
('Rizky Hidayat','081200000007','rizky@example.com','Jl. Sisingamangaraja No. 10, Medan'),
('Putri Ananda','081200000008','putri@example.com','Jl. Brigjend Katamso No. 5, Medan'),
('Bayu Kurniawan','081200000009','bayu@example.com','Jl. Perjuangan No. 14, Medan'),
('Dewi Maharani','081200000010','dewi@example.com','Jl. Karya No. 30, Medan');

INSERT INTO pelanggan (nama, no_hp, email, alamat) VALUES
('Nadia Putri', '081200000011', 'nadia.putri@example.com', 'Jl. Setia Jadi No. 18, Medan'),
('Arif Ramadhan', '081200000012', 'arif.ramadhan@example.com', 'Jl. Karya Wisata No. 25, Medan'),
('Dinda Permata', '081200000013', 'dinda.permata@example.com', 'Jl. Jamin Ginting No. 42, Medan'),
('Rafi Alfarizi', '081200000014', 'rafi.alfarizi@example.com', 'Jl. Ahmad Yani No. 16, Binjai'),
('Citra Amelia', '081200000015', 'citra.amelia@example.com', 'Jl. Medan-Batang Kuis No. 32, Deli Serdang');


INSERT INTO suku_cadang (kode,nama,kategori,stok,stok_minimum,harga)
WITH RECURSIVE s(n) AS (SELECT 1 UNION ALL SELECT n+1 FROM s WHERE n<20)
SELECT CONCAT('SP',n), CONCAT(ELT(1+MOD(n,4),'RAM','SSD','Keyboard','Adaptor'),' tipe ',n), ELT(1+MOD(n,4),'RAM','SSD','Keyboard','Adaptor'), 2+MOD(n*3,14), 3, 100000+n*15000 FROM s;

INSERT INTO tiket_servis (no_tiket,pelanggan_id,teknisi_id,jenis_perangkat,merek,no_seri,keluhan,kelengkapan,status,biaya_jasa,tgl_masuk,tgl_selesai)
WITH RECURSIVE s(n) AS (SELECT 1 UNION ALL SELECT n+1 FROM s WHERE n<30)
SELECT CONCAT('TFX-',DATE_FORMAT(CURDATE()-INTERVAL n DAY,'%Y%m%d'),'-001'),
 1+MOD(n,10), 2+MOD(n,2),
 ELT(1+MOD(n,3),'Laptop','PC','Printer'),
 ELT(1+MOD(n,3),'Asus','Lenovo','Epson'),
 CONCAT('SN',LPAD(n*1237,8,'0')),
 ELT(1+MOD(n,3),'Tidak bisa menyala dan sering mati sendiri','Sangat lambat dan sering hang','Hasil cetak bergaris dan kertas macet'),
 ELT(1+MOD(n,3),'Charger, tas','Kabel power, mouse','Kabel power, kabel USB'),
 ELT(1+MOD(n,6),'Diterima','Diagnosa','Menunggu persetujuan biaya','Dalam perbaikan','Selesai - siap diambil','Diambil'),
 50000+MOD(n,4)*25000,
 CURDATE()-INTERVAL n DAY + INTERVAL 9 HOUR,
 IF(MOD(n,6)>=4, CURDATE()-INTERVAL n DAY + INTERVAL 16 HOUR, NULL)
FROM s;

INSERT INTO riwayat_status (tiket_id,status,catatan,user_id,waktu)
WITH RECURSIVE k(n) AS (SELECT 1 UNION ALL SELECT n+1 FROM k WHERE n<6)
SELECT t.id,
 ELT(k.n,'Diterima','Diagnosa','Menunggu persetujuan biaya','Dalam perbaikan','Selesai - siap diambil','Diambil'),
 ELT(k.n,'Unit diterima di meja admin','Mulai diagnosa oleh teknisi','Menunggu persetujuan biaya dari pelanggan','Perbaikan dikerjakan','Perbaikan selesai, unit siap diambil','Unit sudah diambil pelanggan'),
 IF(k.n=1,1,t.teknisi_id),
 t.tgl_masuk + INTERVAL (k.n-1)*3 HOUR
FROM tiket_servis t
JOIN k ON k.n <= FIELD(t.status,'Diterima','Diagnosa','Menunggu persetujuan biaya','Dalam perbaikan','Selesai - siap diambil','Diambil')
ORDER BY t.id, k.n;

INSERT INTO pemakaian_part (tiket_id,part_id,jumlah,harga_satuan)
SELECT t.id, s.id, 1+MOD(t.id,2), s.harga
FROM tiket_servis t
JOIN suku_cadang s ON s.id = 1+MOD(t.id*3,20)
WHERE t.status IN ('Dalam perbaikan','Selesai - siap diambil','Diambil');

INSERT INTO pembayaran (tiket_id,total,metode,tgl_bayar)
SELECT t.id,
 t.biaya_jasa + COALESCE((SELECT SUM(x.jumlah*x.harga_satuan) FROM pemakaian_part x WHERE x.tiket_id=t.id),0),
 ELT(1+MOD(t.id,3),'Tunai','Transfer','QRIS'),
 t.tgl_selesai
FROM tiket_servis t WHERE t.status='Diambil';