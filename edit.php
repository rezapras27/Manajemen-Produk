<?php
include 'koneksi.php';

$id_produk = $_GET['id'];

// --- TAHAP 1: LOAD DATA LAMA ---
$query_ambil = "SELECT * FROM produk_busana WHERE id_produk='$id_produk'";
$data_lama = mysqli_query($koneksi, $query_ambil);
$produk = mysqli_fetch_assoc($data_lama); 

if (!$produk) {
    echo "<div class='container'>Data produk tidak ditemukan. <a href='index.php'>Kembali</a></div>";
    exit;
}

// --- TAHAP 2: PROSES UPDATE JIKA FORM DISUBMIT ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_baru = $_POST['nama_produk'];
    $ukuran_baru = $_POST['ukuran'];
    $stok_baru = $_POST['stok'];
    $harga_baru = $_POST['harga'];

    $query_update = "UPDATE produk_busana SET 
                    nama_produk = '$nama_baru',
                    ukuran = '$ukuran_baru',
                    stok = '$stok_baru',
                    harga = '$harga_baru'
                    WHERE id_produk = '$id_produk'";
    
    if (mysqli_query($koneksi, $query_update)) {
        header("location:index.php"); 
        exit;
    } else {
        echo "Error saat mengupdate data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk Busana</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

    <div class="container"> 
        <h1>Edit Data Produk Busana</h1>
        <a href="index.php">Batal</a>
        <br><br>

        <!-- Menggunakan class standar .form-data -->
        <form method="POST" action="edit.php?id=<?php echo $id_produk; ?>" class="form-data">
            
            <label for="nama_produk">Nama Produk:</label>
            <input type="text" id="nama_produk" name="nama_produk" value="<?php echo htmlspecialchars($produk['nama_produk']); ?>" required>

            <label for="ukuran">Ukuran (Contoh: M, XL):</label>
            <input type="text" id="ukuran" name="ukuran" value="<?php echo htmlspecialchars($produk['ukuran']); ?>" required>

            <label for="stok">Stok:</label>
            <input type="number" id="stok" name="stok" value="<?php echo htmlspecialchars($produk['stok']); ?>" required min="0">

            <label for="harga">Harga (Rp):</label>
            <input type="number" id="harga" name="harga" value="<?php echo htmlspecialchars($produk['harga']); ?>" required min="0">

            <!-- Tombol submit dengan class update -->
            <button type="submit" name="submit" class="btn-submit update">Update Produk</button>
        </form>
    </div>

</body>
</html>