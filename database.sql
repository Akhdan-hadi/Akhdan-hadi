-- ==========================================================
-- Database: toko_db
-- Deskripsi: Struktur database untuk aplikasi CRUD Toko
-- Terdiri dari 3 tabel: kategori, supplier, produk
-- ==========================================================

CREATE DATABASE IF NOT EXISTS toko_db;
USE toko_db;

-- Tabel 1: kategori
CREATE TABLE IF NOT EXISTS kategori (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel 2: supplier
CREATE TABLE IF NOT EXISTS supplier (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(100) NOT NULL,
    alamat VARCHAR(255),
    telepon VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel 3: produk (relasi ke kategori dan supplier)
CREATE TABLE IF NOT EXISTS produk (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(150) NOT NULL,
    kategori_id INT(11) NOT NULL,
    supplier_id INT(11) NOT NULL,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    stok INT(11) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE CASCADE,
    FOREIGN KEY (supplier_id) REFERENCES supplier(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================================
-- Data contoh (opsional, boleh dihapus)
-- ==========================================================
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Elektronik', 'Barang-barang elektronik'),
('Makanan', 'Produk makanan dan minuman'),
('Alat Tulis', 'Perlengkapan alat tulis kantor');

INSERT INTO supplier (nama_supplier, alamat, telepon) VALUES
('CV Sumber Jaya', 'Jl. Merdeka No. 10, Jakarta', '021-1234567'),
('PT Maju Bersama', 'Jl. Sudirman No. 25, Bandung', '022-7654321'),
('UD Berkah Abadi', 'Jl. Diponegoro No. 5, Surabaya', '031-9876543');

INSERT INTO produk (nama_produk, kategori_id, supplier_id, harga, stok) VALUES
('Mouse Wireless', 1, 1, 85000, 50),
('Keripik Singkong', 2, 2, 15000, 100),
('Pulpen Standard', 3, 3, 3000, 200);
