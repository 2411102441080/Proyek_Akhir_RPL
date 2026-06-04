<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// KUNCI KEAMANAN 1: Jika belum login atau session hilang, paksa kembali ke login
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

// Ambil nama file yang sedang diakses saat ini
$halaman_sekarang = basename($_SERVER['SCRIPT_NAME']);

// DAFTAR PROTEKSI KHUSUS ADMIN UTAMA:
// File-file di bawah ini hanya boleh diakses oleh pemilik web (role: admin)
$halaman_khusus_admin = ['umkm.php', 'tambah_umkm.php', 'edit_umkm.php', 'hapus_umkm.php'];

if (in_array($halaman_sekarang, $halaman_khusus_admin)) {
    if ($_SESSION['role'] !== 'admin') {
        // Jika akun UMKM nekat mengakses, kunci akses dan lempar ke halaman produk
        $_SESSION['pesan_error_akses'] = "Hak akses ditolak! Menu kelola toko tersebut hanya boleh dibuka oleh Admin Utama.";
        header("Location: index.php");
        exit;
    }
}
?>