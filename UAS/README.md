# pwd-kk1020-2611510002

pada UAS, saya melakukan:

1. Menyalin artefak dasar UAS.
2. Membuat database dengan nama db_seminar_teknologi menggunakan phpmyadmin.
3. Membuat tabel dengan nama pendaftaran.
4. Mengekspor struktur database ke `database/seminar_teknologi.sql`.
5. Membuat file `koneksi.php` untuk menghubungkan PHP ke MySQL.
6. Memodifikasi `index.php` untuk menyimpan data form seminar ke database menggunakan `mysqli_prepare` (Prepared Statement).
7. Menambahkan flash message (sukses/gagal) berbasis session.
8. Membuat file edit.php dan proses_update.php.
9. Menerapkan validasi server-side dan sanitasi input.
10. Membuat file hapus.php untuk memproses penghapusan data.
11. Mengubah tombol hapus di 'daftar.php' menjadi form dengan metode POST.
12. Menambahkan konfirmasi JavaScript (onsubmit) sebelum data dihapus.
13. Menggunakan MySQLi prepared statement untuk mencegah SQL Injection.
14. - **Validasi Server-side:** Memastikan tidak ada data kosong atau ilegal yang masuk ke database.

- **Sanitasi Input:** Menggunakan `trim()` untuk string dan casting `(int)` untuk angka.
- **Pengamanan Output:** Menggunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` di semua file view untuk mencegah serangan XSS.
- **Pola PRG:** Menerapkan `header("Location: ...")` setelah setiap proses POST untuk mencegah double-submit.
- **Flash Message:** Menggunakan `$_SESSION` untuk menampilkan notifikasi sukses/gagal sekali saja setelah redirect.

15. Melakukan pengujian fungsional, hasilnya semua tombol berfungsi dan sesuai dengan permintaan soal.
