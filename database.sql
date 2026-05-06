-- Skema Database Perpustakaan Modern (Optimasi)
-- DROP DATABASE IF EXISTS db_perpustakaan;
-- CREATE DATABASE db_perpustakaan;
-- USE db_perpustakaan;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pengguna VARCHAR(50) NOT NULL UNIQUE,
    kata_sandi VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Tabel Buku
CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    tahun_terbit YEAR NOT NULL,
    stok INT DEFAULT 0
) ENGINE=InnoDB;

-- Tabel Anggota
CREATE TABLE IF NOT EXISTS anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    nomor_telepon VARCHAR(15),
    alamat TEXT
) ENGINE=InnoDB;

-- Tabel Transaksi Peminjaman (Optimasi Relasi & Manual Fine)
CREATE TABLE IF NOT EXISTS transaksi_peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_buku INT NOT NULL,
    id_anggota INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    batas_kembali DATE NOT NULL,
    tanggal_kembali DATE DEFAULT NULL,
    status ENUM('Dipinjam', 'Dikembalikan') DEFAULT 'Dipinjam',
    hari_terlambat INT DEFAULT 0, -- Diinput manual saat kembali
    denda INT DEFAULT 0,          -- Diinput manual saat kembali
    FOREIGN KEY (id_buku) REFERENCES buku(id) ON DELETE CASCADE,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Data Awal Admin (Password: admin123)
INSERT INTO admin (nama_pengguna, kata_sandi, nama_lengkap) 
VALUES ('admin', '$2y$10$7Okpv7GN36buzwQ5nc/4Xe7G7x8PMgXJHl.Op9nAD7CoY6qy7HX2O', 'Administrator Utama')
ON DUPLICATE KEY UPDATE kata_sandi='$2y$10$7Okpv7GN36buzwQ5nc/4Xe7G7x8PMgXJHl.Op9nAD7CoY6qy7HX2O', nama_lengkap='Administrator Utama';
