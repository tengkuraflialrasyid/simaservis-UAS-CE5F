SET SESSION auto_increment_increment = 1, auto_increment_offset = 1;
CREATE DATABASE IF NOT EXISTS simaservis; USE simaservis;
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, username VARCHAR(50) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL, role ENUM('Admin','Teknisi','Pemilik') NOT NULL, aktif TINYINT DEFAULT 1);
CREATE TABLE pelanggan (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, no_hp VARCHAR(20) NOT NULL, email VARCHAR(100), alamat VARCHAR(255));
CREATE TABLE tiket_servis (id INT AUTO_INCREMENT PRIMARY KEY, no_tiket VARCHAR(20) UNIQUE NOT NULL, pelanggan_id INT NOT NULL, teknisi_id INT, jenis_perangkat VARCHAR(50), merek VARCHAR(50), no_seri VARCHAR(100), keluhan TEXT, kelengkapan VARCHAR(255), foto VARCHAR(100), status VARCHAR(40) NOT NULL, biaya_jasa INT DEFAULT 0, tgl_masuk DATETIME DEFAULT CURRENT_TIMESTAMP, tgl_selesai DATETIME, INDEX(status), INDEX(tgl_masuk), FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id), FOREIGN KEY (teknisi_id) REFERENCES users(id));
CREATE TABLE riwayat_status (id INT AUTO_INCREMENT PRIMARY KEY, tiket_id INT NOT NULL, status VARCHAR(40), catatan TEXT, user_id INT, waktu DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (tiket_id) REFERENCES tiket_servis(id), FOREIGN KEY (user_id) REFERENCES users(id));
CREATE TABLE suku_cadang (id INT AUTO_INCREMENT PRIMARY KEY, kode VARCHAR(20) UNIQUE NOT NULL, nama VARCHAR(100) NOT NULL, kategori VARCHAR(50), stok INT NOT NULL DEFAULT 0, stok_minimum INT NOT NULL DEFAULT 3, harga INT NOT NULL);
CREATE TABLE pemakaian_part (id INT AUTO_INCREMENT PRIMARY KEY, tiket_id INT NOT NULL, part_id INT NOT NULL, jumlah INT NOT NULL, harga_satuan INT NOT NULL, FOREIGN KEY (tiket_id) REFERENCES tiket_servis(id), FOREIGN KEY (part_id) REFERENCES suku_cadang(id));
CREATE TABLE pembayaran (id INT AUTO_INCREMENT PRIMARY KEY, tiket_id INT UNIQUE NOT NULL, total INT NOT NULL, metode VARCHAR(20), tgl_bayar DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (tiket_id) REFERENCES tiket_servis(id));

INSERT INTO users (nama,username,password,role) VALUES ('Admin','admin','$2y$10$fUU.N1r3aIIXmzZ0G.doJesy5SK.YLwPKin8uov.lRj3/IgUfDQwe','Admin'),('Budi','budi','$2y$10$fUU.N1r3aIIXmzZ0G.doJesy5SK.YLwPKin8uov.lRj3/IgUfDQwe','Teknisi'),('Sari','sari','$2y$10$fUU.N1r3aIIXmzZ0G.doJesy5SK.YLwPKin8uov.lRj3/IgUfDQwe','Teknisi'),('Pemilik','pemilik','$2y$10$fUU.N1r3aIIXmzZ0G.doJesy5SK.YLwPKin8uov.lRj3/IgUfDQwe','Pemilik');
INSERT INTO pelanggan (nama,no_hp,alamat) VALUES ('Andi','081200000001','Medan'),('Rina','081200000002','Medan'),('Doni','081200000003','Binjai'),('Maya','081200000004','Medan'),('Fajar','081200000005','Deli Serdang');
INSERT INTO suku_cadang (kode,nama,kategori,stok,harga)
WITH RECURSIVE s(n) AS (SELECT 1 UNION ALL SELECT n+1 FROM s WHERE n<20)
SELECT CONCAT('SP',n), CONCAT(ELT(1+MOD(n,4),'RAM','SSD','Keyboard','Adaptor'),' tipe ',n), ELT(1+MOD(n,4),'RAM','SSD','Keyboard','Adaptor'), MOD(n*3,15), 100000+n*15000 FROM s;
INSERT INTO tiket_servis (no_tiket,pelanggan_id,teknisi_id,jenis_perangkat,merek,keluhan,status,biaya_jasa,tgl_masuk,tgl_selesai)
WITH RECURSIVE s(n) AS (SELECT 1 UNION ALL SELECT n+1 FROM s WHERE n<30)
SELECT CONCAT('TFX-',DATE_FORMAT(CURDATE()-INTERVAL n DAY,'%Y%m%d'),'-001'), 1+MOD(n,5), 2+MOD(n,2), ELT(1+MOD(n,3),'Laptop','PC','Printer'), ELT(1+MOD(n,3),'Asus','Lenovo','Epson'), 'Tidak bisa menyala',
 ELT(1+MOD(n,6),'Diterima','Diagnosa','Menunggu persetujuan biaya','Dalam perbaikan','Selesai - siap diambil','Diambil'), 75000, CURDATE()-INTERVAL n DAY, IF(MOD(n,6)>=4, CURDATE()-INTERVAL n DAY, NULL) FROM s;
INSERT INTO riwayat_status (tiket_id,status,catatan,waktu) SELECT id,status,'Data contoh',tgl_masuk FROM tiket_servis;
INSERT INTO pembayaran (tiket_id,total,metode,tgl_bayar) SELECT id,biaya_jasa,'Tunai',tgl_selesai FROM tiket_servis WHERE status='Diambil';
