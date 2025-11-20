<?php
require 'koneksi.php';

// deteksi nama variabel koneksi yang digunakan
if (isset($db)) {
    $conn = $db;
} elseif (isset($koneksi)) {
    $conn = $koneksi;
} else {
    die("Koneksi database tidak ditemukan.");
}

// ambil id dari URL
if (!isset($_GET['id'])) {
    header("Location: tabel.php");
    exit;
}

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM tamu WHERE id='$id'")->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='tabel.php';</script>";
    exit;
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light p-4">

    <div class="container">
      <div class="card shadow-lg mx-auto" style="max-width: 600px;">
        <div class="card-header bg-warning text-white text-center">
          <h4 class="mb-0">Edit Data Tamu</h4>
        </div>
        <div class="card-body">
          <form action="update.php" method="post">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Komentar</label>
              <textarea name="komentar" rows="4" class="form-control"><?= htmlspecialchars($data['komentar']) ?></textarea>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-success px-4 me-2">Simpan Perubahan</button>
              <a href="tabel.php" class="btn btn-secondary px-4">Batal</a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
