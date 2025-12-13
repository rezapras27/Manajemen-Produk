<?php
include 'koneksi.php';

// Ambil ID produk dari URL
if (isset($_GET['id'])) {
    $id_produk = $_GET['id']; 

    // Query DELETE
    $query_delete = "DELETE FROM produk_busana WHERE id_produk='$id_produk'";

    // Jalankan query
    if (mysqli_query($koneksi, $query_delete)) {
        // Redirect kembali ke halaman utama
        header("location:index.php");
        exit;
    } else {
        echo "Error menghapus data: " . mysqli_error($koneksi);
    }
} else {
    // Jika tidak ada ID yang diberikan, kembalikan ke index
    header("location:index.php");
    exit;
}
?>