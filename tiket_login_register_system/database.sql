CREATE DATABASE IF NOT EXISTS tiket_kereta;
USE tiket_kereta;

-- Tabel pengguna
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Tabel pemesanan
CREATE TABLE pemesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  tujuan VARCHAR(100) NOT NULL,
  tanggal_keberangkatan DATE NOT NULL,
  jumlah_tiket INT NOT NULL,
  status_pembayaran ENUM('pending', 'lunas') DEFAULT 'pending',
  tanggal_pemesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
  

);

-- Tabel penumpang (nama-nama yang dipesan)
CREATE TABLE penumpang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pemesanan_id INT NOT NULL,
  nama_penumpang VARCHAR(100) NOT NULL,
  FOREIGN KEY (pemesanan_id) REFERENCES pemesanan(id)
);

ALTER TABLE pemesanan ADD tipe_kursi ENUM('Reguler', 'VIP') DEFAULT 'Reguler';

-- Tabel pembayaran
CREATE TABLE pembayaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pemesanan_id INT NOT NULL,
  metode_pembayaran VARCHAR(50),
  jumlah_bayar DECIMAL(12,2),
  tanggal_bayar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (pemesanan_id) REFERENCES pemesanan(id)
);

-- Admin awal
INSERT INTO users (username, password) VALUES ('admin', MD5('1234'));
