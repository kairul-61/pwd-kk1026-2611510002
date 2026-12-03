<?php
// =====================================================
// File: koneksi.php
// Fungsi: Menghubungkan aplikasi PHP ke database MySQL
// Tahap 2: Setup Koneksi Database
// =====================================================

// Konfigurasi database (sesuaikan dengan setting XAMPP kamu)
$host     = "localhost";       // Server database (lokal)
$username = "root";            // Username default XAMPP
$password = "";                // Password default XAMPP (kosong)
$database = "db_seminar_teknologi";  // Nama database yang dibuat di Langkah 1

// Membuat koneksi ke MySQL menggunakan mysqli
$conn = mysqli_connect($host, $username, $password, $database);

// Memeriksa apakah koneksi berhasil
if (!$conn) {
  // Jika gagal, hentikan program dan tampilkan pesan error
  die("Koneksi database gagal: " . mysqli_connect_error());
}

// Mengatur charset UTF-8 agar bisa menyimpan karakter Indonesia dengan benar
mysqli_set_charset($conn, "utf8mb4");
