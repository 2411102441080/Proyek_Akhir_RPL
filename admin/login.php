<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config/database.php';

// PROTEKSI: Jika user sudah login (session role & username ada), lempar ke dashboard
if (isset($_SESSION['role']) && isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$pesan_error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM tabel_admin WHERE username = '$username'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        
        // 1. Verifikasi Kecocokan Hash Password
        if (password_verify($password, $row['password'])) {
            
            // 2. KUNCI KEAMANAN: Filter Status Validasi Akun
            if ($row['status_akun'] === 'pending') {
                $pesan_error = "Akun Anda belum aktif. Mohon tunggu proses verifikasi dari Admin utama!";
            } elseif ($row['status_akun'] === 'ditolak') {
                $pesan_error = "Maaf, pengajuan pendaftaran akun UMKM Anda ditolak oleh Admin.";
            } else {
                // Jika aktif, buat data session terintegrasi
                $_SESSION['username']     = $row['username'];
                $_SESSION['role']         = $row['role'];
                $_SESSION['id_umkm']       = $row['id_umkm']; // NULL jika admin
                $_SESSION['id_user_admin'] = $row['id_user_admin']; // Ganti ke id jika PK databasemu bernama 'id'
                
                header("Location: index.php");
                exit;
            }
        } else {
            $pesan_error = "Username atau Password yang Anda masukkan salah!";
        }
    } else {
        $pesan_error = "Username atau Password yang Anda masukkan salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Ruang Dashboard - Katalog UMKM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:16px_16px] flex items-center justify-center p-4">

<div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-200 w-full max-w-md relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-blue-700 to-indigo-800"></div>

    <div class="text-center mb-6">
        <h2 class="text-2xl font-black text-blue-800 tracking-tight">Selamat Datang!</h2>
        <p class="text-xs text-slate-400 mt-1">Silakan masuk untuk mengelola data produk katalog UMKM.</p>
    </div>

    <?php if (!empty($pesan_error)) : ?>
        <div class="bg-red-50 text-red-600 border border-red-200 p-3 rounded-xl mb-4 text-xs font-semibold text-center">
            <?= $pesan_error; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" class="space-y-4">
        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">Username</label>
            <input type="text" name="username" required autocomplete="off" 
                   class="w-full px-4 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-700 bg-slate-50/50">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">Password</label>
            <input type="password" name="password" required 
                   class="w-full px-4 py-2.5 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-700 bg-slate-50/50">
        </div>
        <button type="submit" name="login" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-xl shadow-md transition duration-200 text-xs tracking-wide uppercase cursor-pointer">
            Masuk Ke Dashboard
        </button>
    </form>
    
    <div class="text-center mt-5 pt-2 border-t border-slate-100">
        <p class="text-xs text-slate-400">
            Belum mendaftarkan Toko UMKM Anda? 
            <a href="../register.php" class="text-blue-700 font-bold hover:underline ml-1">Daftar di Sini</a>
        </p>
    </div>

    <div class="text-center mt-4">
        <a href="../index.php" class="text-xs text-slate-400 hover:text-blue-700 font-medium transition duration-150">
            ← Kembali ke Katalog Utama
        </a>
    </div>
</div>

</body>
</html>