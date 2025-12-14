<?php
// Konfigurasi Database
$host = "localhost"; 
$user = "root";      
$pass = "";          
$db = "db_busana";   

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>