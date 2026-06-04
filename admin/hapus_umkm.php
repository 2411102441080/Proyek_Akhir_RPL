<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'auth.php';
include '../config/database.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_umkm = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Cari semua foto produk dari toko ini, lalu hapus file fisiknya dari folder uploads
    $query_foto = mysqli_query($conn, "SELECT foto_produk FROM tabel_produk WHERE id_umkm = '$id_umkm'");
    while ($produk = mysqli_fetch_assoc($query_foto)) {
        $path_foto = '../assets/uploads/' . $produk['foto_produk'];
        if (file_exists($path_foto) && !empty($produk['foto_produk'])) {
            unlink($path_foto); // Hapus gambar fisik dari folder penyimpanan laptop
        }
    }

    // 2. Hapus data produk yang terikat dengan toko ini di database
    mysqli_query($conn, "DELETE FROM tabel_produk WHERE id_umkm = '$id_umkm'");

    // 3. Hapus data utama toko UMKM tersebut
    $query_hapus_umkm = "DELETE FROM tabel_umkm WHERE id_umkm = '$id_umkm'";
    
    if (mysqli_query($conn, $query_hapus_umkm)) {
        $_SESSION['pesan_sukses'] = 'Sukses! Data toko beserta seluruh produk di dalamnya telah dihapus bersih.';
        header("Location: umkm.php");
        exit;
    }
}

header("Location: umkm.php");
exit;
?>