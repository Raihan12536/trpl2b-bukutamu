<?php
$host = "localhost";
$user = "root";
$password = "";
$db_name = "db_bukutamu";

// Membuat koneksi
$db = new mysqli($host, $user, $password, $db_name);

// Cek koneksi
if ($db->connect_error) {
    die("Koneksi gagal: " . $db->connect_error);
}
?>