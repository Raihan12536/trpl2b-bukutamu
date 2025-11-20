<?php
include ("koneksi.php");

if (!isset($db) || $db->connect_error) {
    $status_class = "danger";
    $status_icon = "bi-database-slash";
    $status_message = "Error: Koneksi database gagal.";
    $action_link = "<a href='create.php' class='btn btn-secondary mt-3'>Isi Ulang Formulir</a>";
} else if (isset($_POST['submit'])) { 
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];

    $sql = "INSERT INTO tamu (nama, email, komentar) VALUES (?, ?, ?)";

    $stmt = $db->prepare($sql);

    if ($stmt === false) {
        $status_class = "danger";
        $status_icon = "bi-exclamation-octagon-fill";
        $status_message = "Error dalam menyiapkan statement: " . $db->error;
        $action_link = "<a href='create.php' class='btn btn-secondary mt-3'>Kembali Mengisi</a>";
    } else {
        $stmt->bind_param("sss", $nama, $email, $komentar);

        if ($stmt->execute()) {
            // Sukses
            $status_class = "success";
            $status_icon = "bi-check-circle-fill";
            $status_message = "Terima kasih, **$nama**! Data Anda telah berhasil disimpan.";
            $action_link = '
                <a href="index.php" class="btn btn-primary btn-lg mt-3 me-2">
                    <i class="bi bi-list-columns"></i> Tampilkan Daftar Tamu
                </a>
                <a href="create.php" class="btn btn-outline-primary btn-lg mt-3">
                    <i class="bi bi-pencil-square"></i> Isi Buku Tamu Lagi
                </a>
            ';
        } else {
            // Gagal eksekusi
            $status_class = "warning";
            $status_icon = "bi-x-circle-fill";
            $status_message = "Proses input buku tamu Gagal! Error: (" . $stmt->error . ")";
            $action_link = "<a href='create.php' class='btn btn-secondary mt-3'>Coba Lagi</a>";
        }

        $stmt->close();
    }
} else {
    
    $status_class = "info";
    $status_icon = "bi-info-circle-fill";
    $status_message = "Akses ditolak. Silakan isi formulir terlebih dahulu.";
    $action_link = "<a href='create.php' class='btn btn-info mt-3'>Isi Formulir Buku Tamu</a>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Proses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg p-5 text-center">
                <div class="alert alert-<?php echo $status_class; ?> d-flex align-items-center justify-content-center" role="alert">
                    <i class="bi <?php echo $status_icon; ?> flex-shrink-0 me-2" style="font-size: 1.5rem;"></i>
                    <div class="h5 mb-0">
                        <?php echo $status_message; ?>
                    </div>
                </div>
                
                <div class="mt-4">
                    <?php echo $action_link; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>