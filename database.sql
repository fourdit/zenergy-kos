-- Database: zenergy_kos
-- Dibuat untuk: Sistem Manajemen Listrik Kos-kosan

CREATE DATABASE IF NOT EXISTS zenergy_kos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zenergy_kos;

-- =============================================
-- Tabel: pengguna
-- Deskripsi: Menyimpan data semua user (Owner, Penjaga, Penghuni)
-- =============================================
CREATE TABLE pengguna (
    id_pengguna INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('owner', 'penjaga', 'penghuni') NOT NULL,
    foto_profil VARCHAR(255) DEFAULT NULL,
    tanggal_dibuat DATETIME DEFAULT CURRENT_TIMESTAMP,
    tanggal_diperbarui DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB;

-- =============================================
-- Tabel: rumah
-- Deskripsi: Menyimpan data rumah kos yang dimiliki Owner
-- =============================================
CREATE TABLE rumah (
    id_rumah INT PRIMARY KEY AUTO_INCREMENT,
    id_owner INT NOT NULL,
    nama_rumah VARCHAR(100) NOT NULL,
    email_penjaga VARCHAR(100) DEFAULT NULL,
    harga_per_kwh DECIMAL(10,2) NOT NULL,
    foto_rumah VARCHAR(255) DEFAULT NULL,
    kapasitas_va INT DEFAULT 2200,
    tanggal_dibuat DATETIME DEFAULT CURRENT_TIMESTAMP,
    tanggal_diperbarui DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_owner) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE,
    INDEX idx_owner (id_owner),
    INDEX idx_email_penjaga (email_penjaga)
) ENGINE=InnoDB;

-- =============================================
-- Tabel: kamar
-- Deskripsi: Menyimpan data kamar dalam rumah kos
-- =============================================
CREATE TABLE kamar (
    id_kamar INT PRIMARY KEY AUTO_INCREMENT,
    id_rumah INT NOT NULL,
    nama_kamar VARCHAR(50) NOT NULL,
    email_penghuni VARCHAR(100) DEFAULT NULL,
    jatah_maksimal_kwh DECIMAL(10,2) NOT NULL,
    tanggal_dibuat DATETIME DEFAULT CURRENT_TIMESTAMP,
    tanggal_diperbarui DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rumah) REFERENCES rumah(id_rumah) ON DELETE CASCADE,
    INDEX idx_rumah (id_rumah),
    INDEX idx_email_penghuni (email_penghuni)
) ENGINE=InnoDB;

-- =============================================
-- Tabel: catatan_penggunaan
-- Deskripsi: Menyimpan catatan penggunaan listrik per minggu per kamar
-- =============================================
CREATE TABLE catatan_penggunaan (
    id_catatan INT PRIMARY KEY AUTO_INCREMENT,
    id_kamar INT NOT NULL,
    minggu INT NOT NULL CHECK (minggu BETWEEN 1 AND 5),
    bulan INT NOT NULL CHECK (bulan BETWEEN 1 AND 12),
    tahun INT NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    tanggal_dibuat DATETIME DEFAULT CURRENT_TIMESTAMP,
    tanggal_diperbarui DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kamar) REFERENCES kamar(id_kamar) ON DELETE CASCADE,
    UNIQUE KEY unique_catatan (id_kamar, minggu, bulan, tahun),
    INDEX idx_kamar_periode (id_kamar, bulan, tahun)
) ENGINE=InnoDB;

-- =============================================
-- Tabel: alat_elektronik
-- Deskripsi: Menyimpan detail alat elektronik dalam catatan penggunaan
-- =============================================
CREATE TABLE alat_elektronik (
    id_alat INT PRIMARY KEY AUTO_INCREMENT,
    id_catatan INT NOT NULL,
    nama_alat VARCHAR(100) NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    daya_watt INT NOT NULL,
    durasi_jam_perminggu DECIMAL(10,2) NOT NULL,
    kwh_perminggu DECIMAL(10,2) GENERATED ALWAYS AS ((daya_watt * durasi_jam_perminggu) / 1000) STORED,
    tanggal_dibuat DATETIME DEFAULT CURRENT_TIMESTAMP,
    tanggal_diperbarui DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_catatan) REFERENCES catatan_penggunaan(id_catatan) ON DELETE CASCADE,
    INDEX idx_catatan (id_catatan)
) ENGINE=InnoDB;

-- =============================================
-- DATA SAMPLE UNTUK TESTING
-- =============================================

-- Insert sample users (password: 123456 untuk semua)
INSERT INTO pengguna (nama, email, password, role) VALUES
('Budi Santoso', 'owner@zenergy.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'owner'),
('Siti Aminah', 'penjaga@zenergy.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penjaga'),
('Jiwoo Kim', 'jiwoo@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penghuni'),
('Rafi Ahmad', 'rafi@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penghuni'),
('Udin Ariansyah', 'udin@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penghuni');

-- Insert sample rumah
INSERT INTO rumah (id_owner, nama_rumah, email_penjaga, harga_per_kwh, kapasitas_va) VALUES
(1, 'Kos Menteng Indah', 'penjaga@zenergy.com', 1352.00, 2200),
(1, 'Kos Sudirman Plaza', 'penjaga@zenergy.com', 1400.00, 3500),
(1, 'Kos Kemang Raya', 'penjaga@zenergy.com', 1300.00, 2200);

-- Insert sample kamar untuk Kos Menteng Indah
INSERT INTO kamar (id_rumah, nama_kamar, email_penghuni, jatah_maksimal_kwh) VALUES
(1, 'Kamar A1', 'rafi@gmail.com', 150),
(1, 'Kamar A2', 'udin@gmail.com', 150),
(1, 'Kamar A3', NULL, 120),
(1, 'Kamar B1', 'jiwoo@gmail.com', 130);

-- Insert sample catatan penggunaan untuk November 2025, Minggu 1
INSERT INTO catatan_penggunaan (id_kamar, minggu, bulan, tahun, tanggal_mulai, tanggal_selesai) VALUES
(1, 1, 11, 2025, '2025-11-01', '2025-11-07'),
(2, 1, 11, 2025, '2025-11-01', '2025-11-07'),
(4, 1, 11, 2025, '2025-11-01', '2025-11-07');

-- Insert sample alat elektronik untuk Kamar A1 (Rafi Ahmad)
INSERT INTO alat_elektronik (id_catatan, nama_alat, jumlah, daya_watt, durasi_jam_perminggu) VALUES
(1, 'Kulkas Mini', 1, 100, 168),
(1, 'Air Conditioner', 1, 1000, 70),
(1, 'Laptop', 1, 65, 56),
(1, 'Lampu LED', 2, 10, 84);

-- Insert sample alat elektronik untuk Kamar A2 (Udin Ariansyah)
INSERT INTO alat_elektronik (id_catatan, nama_alat, jumlah, daya_watt, durasi_jam_perminggu) VALUES
(2, 'Kulkas Mini', 1, 100, 168),
(2, 'Air Conditioner', 1, 1000, 84),
(2, 'Rice Cooker', 1, 400, 10),
(2, 'TV LED', 1, 80, 42);

-- Insert sample alat elektronik untuk Kamar B1 (Jiwoo)
INSERT INTO alat_elektronik (id_catatan, nama_alat, jumlah, daya_watt, durasi_jam_perminggu) VALUES
(3, 'Kulkas Mini', 1, 100, 168),
(3, 'Air Conditioner', 1, 1000, 70),
(3, 'Micro Wave', 1, 800, 8),
(3, 'Rice Cooker', 1, 400, 10);

-- =============================================
-- VIEW HELPER UNTUK QUERY KOMPLEKS
-- =============================================

-- View: Ringkasan penggunaan per kamar
CREATE OR REPLACE VIEW view_ringkasan_kamar AS
SELECT 
    k.id_kamar,
    k.id_rumah,
    k.nama_kamar,
    k.email_penghuni,
    k.jatah_maksimal_kwh,
    r.harga_per_kwh,
    r.nama_rumah,
    p.nama as nama_penghuni
FROM kamar k
LEFT JOIN rumah r ON k.id_rumah = r.id_rumah
LEFT JOIN pengguna p ON k.email_penghuni = p.email;

-- View: Detail catatan dengan total kWh
CREATE OR REPLACE VIEW view_detail_catatan AS
SELECT 
    cp.id_catatan,
    cp.id_kamar,
    cp.minggu,
    cp.bulan,
    cp.tahun,
    cp.tanggal_mulai,
    cp.tanggal_selesai,
    k.nama_kamar,
    k.email_penghuni,
    r.id_rumah,
    r.nama_rumah,
    r.harga_per_kwh,
    SUM(ae.kwh_perminggu) as total_kwh,
    SUM(ae.kwh_perminggu * r.harga_per_kwh) as total_biaya
FROM catatan_penggunaan cp
LEFT JOIN alat_elektronik ae ON cp.id_catatan = ae.id_catatan
LEFT JOIN kamar k ON cp.id_kamar = k.id_kamar
LEFT JOIN rumah r ON k.id_rumah = r.id_rumah
GROUP BY cp.id_catatan;

-- =============================================
-- STORED PROCEDURES
-- =============================================

DELIMITER //

-- Procedure: Hitung total kWh kamar dalam 1 bulan
CREATE PROCEDURE sp_hitung_kwh_kamar_bulan(
    IN p_id_kamar INT,
    IN p_bulan INT,
    IN p_tahun INT,
    OUT total_kwh DECIMAL(10,2)
)
BEGIN
    SELECT IFNULL(SUM(ae.kwh_perminggu), 0)
    INTO total_kwh
    FROM catatan_penggunaan cp
    JOIN alat_elektronik ae ON cp.id_catatan = ae.id_catatan
    WHERE cp.id_kamar = p_id_kamar
      AND cp.bulan = p_bulan
      AND cp.tahun = p_tahun;
END //

-- Procedure: Hitung total kWh rumah dalam 1 bulan
CREATE PROCEDURE sp_hitung_kwh_rumah_bulan(
    IN p_id_rumah INT,
    IN p_bulan INT,
    IN p_tahun INT,
    OUT total_kwh DECIMAL(10,2)
)
BEGIN
    SELECT IFNULL(SUM(ae.kwh_perminggu), 0)
    INTO total_kwh
    FROM catatan_penggunaan cp
    JOIN alat_elektronik ae ON cp.id_catatan = ae.id_catatan
    JOIN kamar k ON cp.id_kamar = k.id_kamar
    WHERE k.id_rumah = p_id_rumah
      AND cp.bulan = p_bulan
      AND cp.tahun = p_tahun;
END //

DELIMITER ;

-- =============================================
-- INDEXES TAMBAHAN UNTUK PERFORMA
-- =============================================

-- Index untuk query yang sering digunakan
CREATE INDEX idx_catatan_periode ON catatan_penggunaan(bulan, tahun);
CREATE INDEX idx_alat_kwh ON alat_elektronik(kwh_perminggu);

-- =============================================
-- GRANT PRIVILEGES (untuk production)
-- =============================================

CREATE USER 'zenergy_user'@'localhost' IDENTIFIED BY 'password_aman_123';
GRANT SELECT, INSERT, UPDATE, DELETE ON zenergy_kos.* TO 'zenergy_user'@'localhost';
FLUSH PRIVILEGES;

-- =============================================
-- SELESAI
-- =============================================

