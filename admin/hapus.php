<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Amankan gerbang akses login
include 'auth.php';
include '../config/database.php';

$user_role = $_SESSION['role'];
$user_id_umkm = $_SESSION['id_umkm'];

if (isset($_GET['id'])) {
    $id_produk = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Ambil data produk untuk verifikasi kepemilikan dan mengambil nama file gambar
    $query_cek = mysqli_query($conn, "SELECT id_umkm, foto_produk FROM tabel_produk WHERE id_produk = '$id_produk'");
    $produk = mysqli_fetch_assoc($query_cek);

    if ($produk) {
        // KUNCI KEAMANAN: Jika bukan admin, tolak akses apabila id_umkm produk tidak cocok dengan session-nya
        if ($user_role !== 'admin' && $produk['id_umkm'] !== $user_id_umkm) {
            $_SESSION['pesan_error_akses'] = "Aksi ditolak! Anda tidak memiliki akses untuk menghapus produk milik toko lain.";
            header("Location: index.php");
            exit;
        }

        // 2. Hapus file foto secara fisik dari penyimpanan lokal folder uploads
        if (!empty($produk['foto_produk']) && file_exists('../assets/uploads/' . $produk['foto_produk'])) {
            unlink('../assets/uploads/' . $produk['foto_produk']);
        }

        // 3. Hapus data record produk dari database
        $query_hapus = "DELETE FROM tabel_produk WHERE id_produk = '$id_produk'";
        if (mysqli_query($conn, $query_hapus)) {
            $_SESSION['pesan_sukses'] = 'Selamat! Data katalog produk telah berhasil dibersihkan.';
        } else {
            $_SESSION['pesan_error_akses'] = 'Gagal menghapus data produk dari sistem database.';
        }
    }
}

header("Location: index.php");
exit;