CREATE DATABASE IF NOT EXISTS db_penggajian;
USE db_penggajian;

CREATE TABLE IF NOT EXISTS karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100) NOT NULL,
    no_telp VARCHAR(20),
    alamat TEXT,
    gaji_pokok DECIMAL(12,2) NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS penggajian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NULL,
    nama_karyawan VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100) NOT NULL,
    periode VARCHAR(20) NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL,
    tunjangan DECIMAL(15,2) NOT NULL DEFAULT 0,
    potongan DECIMAL(15,2) NOT NULL DEFAULT 0,
    total_gaji DECIMAL(15,2) NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (karyawan_id)
        REFERENCES karyawan(id)
        ON DELETE SET NULL
);