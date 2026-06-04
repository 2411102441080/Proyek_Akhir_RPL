<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Pastikan file auth.php dipanggil paling atas untuk mengamankan halaman
include 'auth.php'; 
include '../config/database.php';

// Proteksi halaman: Hanya admin utama yang boleh mengelola toko
if ($_SESSION['role'] !== 'admin') {
    $_SESSION['pesan_error_akses'] = "Hak akses ditolak! Menu ini hanya dapat diakses oleh Admin Utama.";
    header("Location: index.php");
    exit;
}

// QUERY UTAMA: Menghubungkan tabel_umkm dengan tabel_admin untuk mengambil data username pemilik
$query_str = "SELECT u.*, a.username 
              FROM tabel_umkm u
              LEFT JOIN tabel_admin a ON u.id_umkm = a.id_umkm
              ORDER BY u.id_umkm DESC";

$result = mysqli_query($conn, $query_str);
$user_role = $_SESSION['role']; // Diperlukan untuk komponen sidebar.php
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Toko UMKM - Ruang Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:16px_16px]">

<div class="flex flex-col md:flex-row min-h-screen">
    <?php include 'components/sidebar.php'; ?>

    <div class="flex-1 p-6 md:p-10">
        <div class="mb-8">
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Daftar Mitra UMKM Terdaftar</h1>
            <p class="text-xs text-slate-400 mt-1">Pantau dan kelola seluruh informasi profil toko mitra serta akun login yang terikat ke sistem.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xs border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 text-[10px] font-bold uppercase tracking-wider">
                            <th class="p-4">Nama Toko / UMKM</th>
                            <th class="p-4">Username Pengguna</th>
                            <th class="p-4">Alamat Usaha</th>
                            <th class="p-4">No. WhatsApp</th>
                            <th class="p-4 text-center w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <?php if (mysqli_num_rows($result) > 0) : ?>
                            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                                <tr class="hover:bg-slate-50/80 transition duration-150">
                                    <td class="p-4 font-bold text-slate-800"><?= htmlspecialchars($row['nama_umkm']); ?></td>
                                    
                                    <td class="p-4 font-mono font-semibold">
                                        <?php if (!empty($row['username'])) : ?>
                                            <span class="text-blue-700">@<?= htmlspecialchars($row['username']); ?></span>
                                        <?php else : ?>
                                            <span class="text-slate-400 font-sans italic font-normal">Tidak Terikat Akun</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td class="p-4 text-slate-500 font-medium"><?= htmlspecialchars($row['alamat']); ?></td>
                                    <td class="p-4 text-emerald-700 font-bold"><?= htmlspecialchars($row['no_whatsapp']); ?></td>
                                    
                                    <td class="p-4 text-center">
                                        <a href="#" class="btn-hapus inline-block text-[10px] bg-slate-100 hover:bg-red-600 text-slate-600 hover:text-white border border-slate-200 hover:border-red-600 font-bold py-1.5 px-3 rounded-lg transition duration-150 uppercase" data-url="hapus_umkm.php?id=<?= $row['id_umkm']; ?>">Hapus Toko</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr><td colspan="5" class="p-12 text-center text-slate-400 font-medium">Belum ada data toko UMKM yang terdaftar di database.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'components/sweetalert.php'; ?>
</body>
</html>