<?php
session_start();
require_once "koneksi.php";

// Cek apakah ada ID yang dikirim dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header("Location: daftar.php");
  exit;
}

$id = (int) $_GET['id'];

// Ambil data lama berdasarkan ID
$stmt = mysqli_prepare($conn, "SELECT * FROM pendaftaran WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Jika data tidak ada, kembali ke daftar
if (mysqli_num_rows($result) === 0) {
  $_SESSION["edit_error"] = "Data tidak ditemukan.";
  header("Location: daftar.php");
  exit;
}

$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Edit Peserta - <?= htmlspecialchars($data['nama_peserta']) ?></title>
  <link rel="stylesheet" href="style.css" />
  <style>
    .edit-container {
      background-color: #ffffff;
      border: 1px solid #d0d7de;
      padding: 20px;
      margin: 20px 0;
      max-width: 600px;
    }

    .edit-container h2 {
      color: #003366;
      border-bottom: 2px solid #003366;
      padding-bottom: 6px;
      margin-top: 0;
      margin-bottom: 16px;
    }

    .btn {
      display: inline-block;
      padding: 8px 14px;
      margin: 8px 6px 0 0;
      text-decoration: none;
      border-radius: 4px;
      font-weight: bold;
      border: none;
      cursor: pointer;
      color: #fff;
    }

    .btn-simpan {
      background-color: #28a745;
    }

    .btn-batal {
      background-color: #6c757d;
    }
  </style>
</head>

<body>
  <header>
    <div class="header-top">
      <h1>Edit Data Peserta</h1>
    </div>
    <nav>
      <ul id="navMenu" class="nav-open">
        <li><a href="index.php">Beranda</a></li>
        <li><a href="daftar.php">Daftar Peserta</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="edit-container">
      <h2>Edit Peserta Seminar</h2>

      <?php if (isset($_SESSION["edit_error"])): ?>
        <div style="background-color:#f8d7da;color:#721c24;padding:10px;margin-bottom:15px;">
          <?= htmlspecialchars($_SESSION["edit_error"]) ?>
        </div>
      <?php unset($_SESSION["edit_error"]);
      endif; ?>

      <form action="proses_update.php" method="post">
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">

        <div class="form-group">
          <label>Nama Peserta</label><br>
          <input class="input-form" type="text" name="nama_peserta" value="<?= htmlspecialchars($data['nama_peserta']) ?>" required>
        </div>
        <div class="form-group">
          <label>NIM</label><br>
          <input class="input-form" type="text" name="nim" value="<?= htmlspecialchars($data['nim']) ?>" required>
        </div>
        <div class="form-group">
          <label>Program Studi</label><br>
          <input class="input-form" type="text" name="program_studi" value="<?= htmlspecialchars($data['program_studi']) ?>" required>
        </div>
        <div class="form-group">
          <label>Pilihan Seminar</label><br>
          <select class="input-form" name="pilihan_seminar" required>
            <?php
            $daftar_seminar = ['Artificial Intelligence', 'Web Development', 'Cyber Security', 'Data Analytics'];
            foreach ($daftar_seminar as $seminar) {
              $selected = ($seminar === $data['pilihan_seminar']) ? 'selected' : '';
              echo "<option value='$seminar' $selected>$seminar</option>";
            }
            ?>
          </select>
        </div>
        <div class="form-group">
          <label>Alasan</label><br>
          <textarea class="input-form" name="alasan" required><?= htmlspecialchars($data['alasan']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-simpan">Simpan Perubahan</button>
        <a href="daftar.php" class="btn btn-batal">Batal</a>
      </form>
    </section>
  </main>

  <footer>
    <p>&copy; <?= date("Y") ?> Cantika Putih [0344300002]</p>
  </footer>
  <script src="script.js"></script>
</body>

</html>