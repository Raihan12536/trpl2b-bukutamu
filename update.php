<?php
include('koneksi.php');

$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$komentar = $_POST['komentar'];

// Eksekusi query update
$update = $db->query("UPDATE tamu SET nama='$nama', email='$email', komentar='$komentar' WHERE id='$id'");

if ($update) {
    echo "<script>
        alert('Data berhasil diperbarui!');
        window.location.href='index.php';
    </script>";
} else {
    echo "Gagal mengupdate data: " . $db->error;
}
?>
