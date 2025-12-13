<?php
// Pastikan file koneksi.php sudah di-include
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Data Produk Busana</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

    <!-- Menggunakan class standar .container -->
    <div class="container"> 
        <h1>Manajemen Katalog Produk Busana</h1>

        <!-- Tombol untuk menambah data (CREATE) -->
        <a href="tambah.php" class="btn-tambah">Tambah Produk Baru</a>
        <br><br>

        <!-- Menggunakan class standar .data-table -->
        <table class="data-table"> 
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Ukuran</th>
                    <th>Stok</th>
                    <th>Harga (Rp)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Query untuk mengambil semua data (READ)
                $query = mysqli_query($koneksi, "SELECT * FROM produk_busana ORDER BY id_produk DESC");
                $no = 1;
                
                // Perulangan untuk menampilkan setiap baris data
                while ($data = mysqli_fetch_array($query)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($data['nama_produk']); ?></td>
                    <td><?php echo htmlspecialchars($data['ukuran']); ?></td>
                    <td><?php echo htmlspecialchars($data['stok']); ?></td>
                    <td><?php echo number_format($data['harga'], 0, ',', '.'); ?></td>
                    <td>
                        <!-- Link ke file edit.php (UPDATE) -->
                        <a href="edit.php?id=<?php echo $data['id_produk']; ?>" class="btn-aksi edit">Edit</a>
                        
                        <!-- Link ke file hapus.php (DELETE) dengan konfirmasi JavaScript -->
                        <a href="hapus.php?id=<?php echo $data['id_produk']; ?>" class="btn-aksi hapus"
                           onclick="return confirm('Anda yakin ingin menghapus produk ini?');">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</body>
</html>