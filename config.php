<?php
// ==========================================================
// File Konfigurasi Koneksi Database
// Sesuaikan host, username, password, dan nama database
// dengan pengaturan server MySQL Anda (contoh: XAMPP/Laragon)
// ==========================================================

$host    = "localhost";
$user    = "root";
$pass    = "";
$dbname  = "toko_db";

$koneksi = new mysqli($host, $user, $pass, $dbname);

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");
?>
