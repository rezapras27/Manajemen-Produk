<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id_produk = $_GET['id']; 

    $query_delete = "DELETE FROM produk_busana WHERE id_produk='$id_produk'";

    if (mysqli_query($koneksi, $query_delete)) {
        header("location:index.php");
        exit;
    } else {
        echo "Error menghapus data: " . mysqli_error($koneksi);
    }
} else {
    header("location:index.php");
    exit;
}
?>