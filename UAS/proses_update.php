<?php
session_start();
require_once "koneksi.php";

// Soal No. 5: Hanya terima metode POST (Post-Redirect-Get)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: daftar.php");
  exit;
}

// 1. Ambil dan sanitasi data dari form
$id = (int) ($_POST['id'] ?? 0);
$nama = trim($_POST['nama_peserta'] ?? "");
$nim = trim($_POST['nim'] ?? "");
$prodi = trim($_POST['program_studi'] ?? "");
$seminar = trim($_POST['pilihan_seminar'] ?? "");
$alasan = trim($_POST['alasan'] ?? "");

// 2. Validasi sisi server
$valid_seminar = ['Artificial Intelligence', 'Web Development', 'Cyber Security', 'Data Analytics'];

if ($nama === "" || $nim === "" || $prodi === "" || $alasan === "" || !in_array($seminar, $valid_seminar)) {
  $_SESSION["edit_error"] = "Semua kolom wajib diisi dengan benar.";
  header("Location: edit.php?id=$id"); // Redirect kembali ke form edit
  exit;
}

// 3. Update data ke database menggunakan Prepared Statement (Soal No. 3)
// s = string, i = integer (untuk ID)
$stmt = mysqli_prepare($conn, "UPDATE pendaftaran SET nama_peserta=?, nim=?, program_studi=?, pilihan_seminar=?, alasan=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "sssssi", $nama, $nim, $prodi, $seminar, $alasan, $id);

if (mysqli_stmt_execute($stmt)) {
  $_SESSION["seminar_success"] = "Data peserta berhasil diperbarui!";
} else {
  $_SESSION["seminar_error"] = "Gagal memperbarui data: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);

// 4. Redirect ke halaman daftar (PRG Pattern)
header("Location: daftar.php");
exit;
