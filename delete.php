<?php

include ("koneksi.php");


if (isset($_GET['id']) && !empty($_GET['id'])) {

    $id_to_delete = $_GET['id'];
    
    $sql = "DELETE FROM tamu WHERE id = ?";
    
    $stmt = $db->prepare($sql);

    if ($stmt === false) {
        die("Error dalam menyiapkan statement: " . $db->error);
    }
    
    $stmt->bind_param("i", $id_to_delete);
    
    if ($stmt->execute()) {
        header("Location: index.php?status=sukses_hapus");
        exit();
    } else {
        echo "Gagal menghapus data: " . $stmt->error;
    }
    
    $stmt->close();
    
} else {
    echo "ID data tidak ditemukan atau tidak valid.<br>";
    echo "<a href='index.php'>Kembali ke Daftar Buku Tamu</a>";
}

$db->close();
?>