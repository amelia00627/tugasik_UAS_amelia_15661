<?php
// Pengaturan database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tugasik";

// Inisialisasi koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>