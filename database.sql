CREATE DATABASE IF NOT EXISTS db_voting_kakang_senduk;
USE db_voting_kakang_senduk;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  no_hp VARCHAR(20) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','pemilih') NOT NULL DEFAULT 'pemilih'
);

CREATE TABLE kontestan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor_peserta VARCHAR(10) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  kategori ENUM('Kakang','Senduk') NOT NULL,
  foto VARCHAR(255) DEFAULT NULL,
  asal_instansi VARCHAR(150),
  tempat_tgl_lahir VARCHAR(150),
  visi TEXT, misi TEXT, prestasi TEXT, deskripsi TEXT
);

CREATE TABLE voting (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  kontestan_id INT NOT NULL,
  kategori ENUM('Kakang','Senduk') NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_user_kategori (user_id, kategori),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (kontestan_id) REFERENCES kontestan(id) ON DELETE CASCADE
);

CREATE TABLE pembayaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id VARCHAR(50) NOT NULL UNIQUE,
  user_id INT NOT NULL,
  kontestan_id INT NOT NULL,
  kategori ENUM('Kakang','Senduk') NOT NULL,
  jumlah INT NOT NULL,
  reference VARCHAR(100) DEFAULT NULL,
  status ENUM('pending','paid','failed') NOT NULL DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (kontestan_id) REFERENCES kontestan(id) ON DELETE CASCADE
);

CREATE TABLE periode_voting (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_periode VARCHAR(100) NOT NULL,
  tanggal_mulai DATETIME NOT NULL,
  tanggal_selesai DATETIME NOT NULL,
  status ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Nonaktif'
);

-- Admin: admin@kakangsenduk.test / admin123
INSERT INTO users (nama,email,no_hp,password,role) VALUES
('Administrator','admin@kakangsenduk.test','081234567890','$2y$10$ABMZIW6Ssrq/psK1YspSKOP2TU57cVPlkBKATA0Mxo231id3YP5za','admin');

INSERT INTO kontestan (nomor_peserta,nama,kategori,asal_instansi,tempat_tgl_lahir,visi,misi,prestasi,deskripsi) VALUES
('01','Raka Pratama','Kakang','SMKN 1 Ponorogo','Ponorogo, 12 Mei 2005','Melestarikan budaya Reog.','1. Promosi wisata\n2. Edukasi budaya','Juara 1 Lomba Pidato','Pemuda aktif di bidang seni dan budaya.'),
('02','Dimas Aji','Kakang','SMAN 2 Ponorogo','Ponorogo, 3 Maret 2004','Wisata Ponorogo mendunia.','1. Konten digital\n2. Kolaborasi UMKM','Finalis Debat Provinsi','Aktif di organisasi kepemudaan.'),
('03','Bagas Wicaksono','Kakang','Universitas Muhammadiyah Ponorogo','Madiun, 8 Agustus 2003','Generasi muda cinta daerah.','1. Festival budaya\n2. Wisata desa','Penari Reog Nasional','Penari dan pegiat wisata desa.'),
('01','Ayu Lestari','Senduk','SMKN 1 Ponorogo','Ponorogo, 21 Januari 2005','Mengangkat pesona Ponorogo.','1. Kuliner lokal\n2. Seni tari','Juara 2 Tari Tradisional','Penari berbakat dan duta literasi.'),
('02','Salsa Nabila','Senduk','SMAN 1 Ponorogo','Ponorogo, 14 Juli 2004','Wisata ramah semua.','1. Wisata inklusif\n2. Promosi digital','Juara Karya Tulis','Aktif menulis dan berorganisasi.'),
('03','Putri Maharani','Senduk','IAIN Ponorogo','Trenggalek, 2 Februari 2003','Budaya sebagai identitas.','1. Edukasi sejarah\n2. Pelestarian batik','Mahasiswa Berprestasi','Mahasiswa aktif dan pegiat budaya.');

INSERT INTO periode_voting (nama_periode,tanggal_mulai,tanggal_selesai,status) VALUES
('Pemilihan Kakang Senduk Ponorogo 2026','2026-12-01 00:00:00','2026-12-31 23:59:59','Aktif');
