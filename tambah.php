<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nama = $_POST['nama_produk'];
    $ukuran = $_POST['ukuran'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    $query_insert = "INSERT INTO produk_busana (nama_produk, ukuran, stok, harga) 
                     VALUES ('$nama', '$ukuran', '$stok', '$harga')";
    
    if (mysqli_query($koneksi, $query_insert)) {
        header("location:index.php"); 
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk Busana</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    
    <div class="container">
        <h1>Tambah Produk Busana Baru</h1>
        <a href="index.php">Kembali ke Katalog</a>
        <br><br>

        <form method="POST" action="tambah.php" class="form-data">
            <label for="nama_produk">Nama Produk:</label>
            <input type="text" id="nama_produk" name="nama_produk" required>

            <label for="ukuran">Ukuran (Contoh: M, XL):</label>
            <input type="text" id="ukuran" name="ukuran" required>

            <label for="stok">Stok:</label>
            <input type="number" id="stok" name="stok" required min="0">

            <label for="harga">Harga (Rp):</label>
            <input type="number" id="harga" name="harga" required min="0">

            <button type="submit" name="submit" class="btn-submit">Simpan Produk</button>
        </form>
    </div>
</body>
</html>