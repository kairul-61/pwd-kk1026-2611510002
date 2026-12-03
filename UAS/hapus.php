<?php
session_start();
require_once "koneksi.php";

// Soal No. 4: Hapus data HARUS melalui metode POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: daftar.php");
  exit;
}

// 1. Ambil ID dari form POST
$id = (int) ($_POST['id'] ?? 0);

// Validasi ID
if ($id <= 0) {
  $_SESSION["seminar_error"] = "ID tidak valid.";
  header("Location: daftar.php");
  exit;
}

// 2. Hapus data berdasarkan kunci utama (id) menggunakan Prepared Statement
$stmt = mysqli_prepare($conn, "DELETE FROM pendaftaran WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

// 3. Eksekusi dan set flash message
if (mysqli_stmt_execute($stmt)) {
  $_SESSION["seminar_success"] = "Data peserta berhasil dihapus!";
} else {
  $_SESSION["seminar_error"] = "Gagal menghapus data: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);

// 4. Redirect ke halaman daftar (Pola PRG)
header("Location: daftar.php");
exit;
