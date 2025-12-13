<?php
// Konfigurasi Database
$host = "localhost"; // Server database (biasanya localhost)
$user = "root";      // Username MySQL (default XAMPP)
$pass = "";          // Password MySQL (default XAMPP: kosong)
$db = "db_busana";   // NAMA DATABASE yang Anda buat di phpMyAdmin

// Lakukan koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    // Jika koneksi gagal, hentikan program dan tampilkan pesan error
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>