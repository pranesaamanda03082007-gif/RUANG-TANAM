<?php
<<<<<<< HEAD
// Koneksi ke database ruang_tanam (default XAMPP / Laragon)
$host = "localhost";
$user = "root";
$pass = "";             // kosong kalau pakai XAMPP default
$db   = "ruang_tanam";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = new mysqli($host, $user, $pass, $db);
    $koneksi->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
=======
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ruang_tanam";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
>>>>>>> 36b7533c82ccaf03ee154a72ce9626a4ca49f1a5
