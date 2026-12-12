-- Kedai Sore Syahla | MySQL 8+
CREATE DATABASE IF NOT EXISTS kedai_sore_syahla CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kedai_sore_syahla;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('Owner','Admin','Kasir') NOT NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE menus (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_menu VARCHAR(100) NOT NULL,
  kategori ENUM('Kopi','Non-Kopi','Makanan') NOT NULL,
  harga INT UNSIGNED NOT NULL,
  stok INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;
CREATE TABLE transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_transaksi VARCHAR(20) NOT NULL UNIQUE,
  nama_pelanggan VARCHAR(100) NOT NULL,
  user_id INT NOT NULL,
  total_bayar INT UNSIGNED NOT NULL,
  tanggal_transaksi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_transaksi_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE detail_transaksis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  transaksi_id INT NOT NULL,
  menu_id INT NOT NULL,
  harga_satuan INT UNSIGNED NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  subtotal INT UNSIGNED NOT NULL,
  CONSTRAINT fk_detail_transaksi FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
  CONSTRAINT fk_detail_menu FOREIGN KEY (menu_id) REFERENCES menus(id)
) ENGINE=InnoDB;

-- Login awal: owner / password (wajib ganti setelah login)
INSERT INTO users (nama, username, password_hash, role) VALUES
('Pemilik Kedai','owner','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Owner');
INSERT INTO menus (nama_menu,kategori,harga,stok) VALUES
('Kopi Susu Senja','Kopi',18000,30),('Americano','Kopi',15000,25),('Matcha Latte','Non-Kopi',20000,20),('Roti Bakar','Makanan',16000,15);
