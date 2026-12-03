<?php
session_start();
require_once "koneksi.php";

// Mengambil semua data dari tabel pendaftaran
$query = "SELECT * FROM pendaftaran ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
  die("Query gagal: " . mysqli_error($conn));
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar Peserta Seminar</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    .daftar-container {
      background-color: #ffffff;
      border: 1px solid #d0d7de;
      padding: 20px;
      margin: 20px 0;
    }

    .daftar-container h2 {
      color: #003366;
      border-bottom: 2px solid #003366;
      padding-bottom: 6px;
      margin-top: 0;
      margin-bottom: 16px;
    }

    .tabel-peserta {
      width: 100%;
      border-collapse: collapse;
      margin: 16px 0;
    }

    .tabel-peserta th,
    .tabel-peserta td {
      border: 1px solid #d0d7de;
      padding: 10px;
      text-align: left;
    }

    .tabel-peserta th {
      background-color: #003366;
      color: #ffffff;
      font-weight: bold;
    }

    .tabel-peserta tr:nth-child(even) {
      background-color: #f8fafc;
    }

    .tabel-peserta tr:hover {
      background-color: #e6f0fa;
    }

    .btn {
      display: inline-block;
      padding: 6px 12px;
      margin: 2px;
      text-decoration: none;
      border-radius: 4px;
      font-size: 14px;
      font-weight: bold;
      border: none;
      cursor: pointer;
    }

    .btn-detail {
      background-color: #007bff;
      color: #ffffff;
    }

    .btn-edit {
      background-color: #28a745;
      color: #ffffff;
    }

    .btn-hapus {
      background-color: #dc3545;
      color: #ffffff;
    }

    .btn-detail:hover {
      background-color: #0056b3;
    }

    .btn-edit:hover {
      background-color: #218838;
    }

    .btn-hapus:hover {
      background-color: #c82333;
    }

    .btn-kembali {
      display: inline-block;
      padding: 10px 20px;
      background-color: #003366;
      color: #ffffff;
      text-decoration: none;
      border-radius: 4px;
      margin-top: 16px;
      font-weight: bold;
    }

    .btn-kembali:hover {
      background-color: #00264d;
    }

    .pesan-kosong {
      background-color: #fff3cd;
      color: #856404;
      padding: 15px;
      border: 1px solid #ffeaa7;
      border-radius: 4px;
      text-align: center;
    }
  </style>
</head>

<body>
  <header>
    <div class="header-top">
      <h1>Daftar Peserta Seminar</h1>
      <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka navigasi">&#9776;</button>
    </div>
    <nav>
      <ul id="navMenu" class="nav-open">
        <li><a href="index.php">Beranda</a></li>
        <li><a href="index.php#about">Tentang</a></li>
        <li><a href="index.php#contact">Kontak</a></li>
        <li><a href="index.php#pendaftaran-seminar">Pendaftaran Seminar</a></li>
        <li><a href="daftar.php">Daftar Peserta</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="daftar-container">
      <h2>Daftar Peserta Seminar Teknologi</h2>

      <?php if (mysqli_num_rows($result) > 0): ?>
        <table class="tabel-peserta">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama Peserta</th>
              <th>NIM</th>
              <th>Program Studi</th>
              <th>Pilihan Seminar</th>
              <th>Tanggal Daftar</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['nama_peserta'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['nim'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['program_studi'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['pilihan_seminar'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['tanggal_daftar'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                  <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-detail">Detail</a>
                  <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                  <form method="post" action="hapus.php" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data peserta ini?');">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button type="submit" class="btn btn-hapus">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <div class="pesan-kosong">
          <p>Belum ada peserta yang terdaftar.</p>
        </div>
      <?php endif; ?>

      <a href="index.php" class="btn-kembali">← Kembali ke Beranda</a>
    </section>
  </main>

  <footer>
    <p>&copy; <?= date("Y") ?> Cantika Putih [0344300002]</p>
  </footer>

  <script src="script.js"></script>
</body>

</html>