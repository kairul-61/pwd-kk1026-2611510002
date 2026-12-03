CREATE DATABASE IF NOT EXISTS db_seminar_teknologi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE db_seminar_teknologi;

CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_peserta VARCHAR(100) NOT NULL,
    nim VARCHAR(20) NOT NULL,
    program_studi VARCHAR(50) NOT NULL,
    pilihan_seminar ENUM('Artificial Intelligence', 'Web Development', 'Cyber Security', 'Data Analytics') NOT NULL,
    alasan TEXT NOT NULL,
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);