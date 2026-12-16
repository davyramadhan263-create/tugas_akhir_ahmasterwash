CREATE DATABASE IF NOT EXISTS ah_master_wash_cafe;
USE ah_master_wash_cafe;
CREATE TABLE IF NOT EXISTS meja (
  id_meja INT AUTO_INCREMENT PRIMARY KEY,
  nomor_meja VARCHAR(10) NOT NULL UNIQUE,
  kode_qr VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS menu (
  id_menu INT AUTO_INCREMENT PRIMARY KEY,
  nama_menu VARCHAR(100) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  harga DECIMAL(12,2) NOT NULL CHECK (harga >= 0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS pesanan (
  id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
  id_meja INT NOT NULL,
  status_pesanan VARCHAR(20) NOT NULL DEFAULT 'menunggu',
  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (id_meja) REFERENCES meja(id_meja)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS detail_pesanan (
  id_detail INT AUTO_INCREMENT PRIMARY KEY,
  id_pesanan INT NOT NULL,
  id_menu INT NOT NULL,
  jumlah INT NOT NULL CHECK (jumlah > 0),
  harga_satuan DECIMAL(12,2) NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE,
  FOREIGN KEY (id_menu) REFERENCES menu(id_menu)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS transaksi (
  id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
  id_pesanan INT NOT NULL UNIQUE,
  metode_pembayaran VARCHAR(20) NOT NULL,
  jumlah_bayar DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan)
) ENGINE=InnoDB;
