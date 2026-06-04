<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/database.php';

// Jika sudah login, lempar ke dashboard sesuai role
if (isset($_SESSION['username'])) {
    if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'umkm') {
        header("Location: admin/index.php");
        exit;
    }
}

$pesan_error = "";
$sukses = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama_umkm = mysqli_real_escape_string($conn, trim($_POST['nama_umkm']));
    $alamat   = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $whatsapp = mysqli_real_escape_string($conn, trim($_POST['no_whatsapp']));

    // 1. Validasi minimal: Cek apakah username sudah terdaftar
    $cek_username = mysqli_query($conn, "SELECT * FROM tabel_admin WHERE username = '$username'");
    if (mysqli_num_rows($cek_username) > 0) {
        $pesan_error = "Username sudah digunakan, silakan pilih username lain!";
    } else {
        // Tambahkan pengaman format nomor WhatsApp jika perlu (misal ubah 08 menjadi 62)
        if (substr($whatsapp, 0, 1) === '0') {
            $whatsapp = '62' . substr($whatsapp, 1);
        }

        // 2. Transaksi Database: Insert data Toko UMKM terlebih dahulu
        $query_umkm = "INSERT INTO tabel_umkm (nama_umkm, alamat, no_whatsapp) VALUES ('$nama_umkm', '$alamat', '$whatsapp')";
        
        if (mysqli_query($conn, $query_umkm)) {
            // Ambil ID UMKM yang baru saja terbuat
            $id_umkm_baru = mysqli_insert_id($conn);

            // 3. Insert data Akun ke tabel_admin (Role: umkm, Status: pending)
            $query_user = "INSERT INTO tabel_admin (username, password, role, status_akun, id_umkm) 
                           VALUES ('$username', '$password', 'umkm', 'pending', '$id_umkm_baru')";
            
            if (mysqli_query($conn, $query_user)) {
                $sukses = true;
            } else {
                $pesan_error = "Gagal membuat akun pengguna.";
            }
        } else {
            $pesan_error = "Gagal mendaftarkan data profil UMKM.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Mitra UMKM Baru</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex items-center justify-center px-4 py-12 bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:16px_16px]">

<div class="max-w-xl w-full bg-white p-6 md:p-8 rounded-2xl shadow-xl border border-slate-200 relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-blue-700 to-indigo-800"></div>
    
    <div class="text-center mb-8">
        <h1 class="text-2xl font-black text-slate-800 tracking-tight">Daftar Mitra UMKM</h1>
        <p class="text-xs text-slate-400 mt-1">Isi formulir dengan benar untuk mengajukan katalog toko Anda.</p>
    </div>

    <?php if (!empty($pesan_error)) : ?>
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 rounded-xl text-xs font-semibold text-center">
            <?= $pesan_error; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" class="space-y-5">
        <!-- Bagian Data Akun -->
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Informasi Akun (Untuk Login)</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input type="text" name="username" placeholder="Buat Username" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:outline-blue-600">
                <input type="password" name="password" placeholder="Buat Password" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:outline-blue-600">
            </div>
        </div>

        <hr class="border-slate-100">

        <!-- Bagian Data Profil UMKM -->
        <div>
            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Profil Usaha / UMKM</label>
            <div class="space-y-3">
                <input type="text" name="nama_umkm" placeholder="Nama Toko / UMKM Anda" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:outline-blue-600">
                <textarea name="alamat" placeholder="Alamat Lengkap Fisik Toko" rows="3" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:outline-blue-600"></textarea>
                <input type="text" name="no_whatsapp" placeholder="Nomor WhatsApp (Contoh: 08123456789)" required class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:outline-blue-600">
            </div>
        </div>

        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-xl text-xs uppercase shadow-md transition duration-200 tracking-wide mt-2">
            Ajukan Pendaftaran Mitra
        </button>
        
        <p class="text-center text-xs text-slate-400 pt-2">
            Sudah punya akun mitra? <a href="admin/login.php" class="text-blue-700 font-bold hover:underline">Login di sini</a>
        </p>
    </form>
</div>

<!-- Logika Notifikasi Sukses Menggunakan SweetAlert2 -->
<?php if ($sukses) : ?>
    <script>
        Swal.fire({
            title: 'Pendaftaran Berhasil!',
            text: 'Data pendaftaran Anda telah dikirim. Harap tunggu validasi dan aktivasi akun dari Admin utama.',
            icon: 'success',
            confirmButtonColor: '#1d4ed8',
            confirmButtonText: 'Paham'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'admin/login.php';
            }
        });
    </script>
<?php endif; ?>

</body>
</html>