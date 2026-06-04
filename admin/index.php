<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Pastikan file auth.php dipanggil paling atas untuk mengamankan halaman
include 'auth.php'; 
include '../config/database.php';

// AMBIL DATA LEVEL DAN ID UMKM DARI SESSION LOGIN
$user_role = $_SESSION['role'];
$user_id_umkm = $_SESSION['id_umkm'];

// STRATEGI QUERY BERDASARKAN ROLE
if ($user_role === 'admin') {
    // Admin Utama: Bisa melihat semua produk dari semua toko (termasuk yang pending/disetujui)
    $query_str = "SELECT p.*, u.nama_umkm, k.nama_kategori 
                  FROM tabel_produk p
                  JOIN tabel_umkm u ON p.id_umkm = u.id_umkm
                  JOIN tabel_kategori k ON p.id_kategori = k.id_kategori 
                  ORDER BY p.id_produk DESC";
} else {
    // Pemilik UMKM: Hanya bisa melihat semua produk milik tokonya sendiri
    $query_str = "SELECT p.*, u.nama_umkm, k.nama_kategori 
                  FROM tabel_produk p
                  JOIN tabel_umkm u ON p.id_umkm = u.id_umkm
                  JOIN tabel_kategori k ON p.id_kategori = k.id_kategori 
                  WHERE p.id_umkm = '$user_id_umkm'
                  ORDER BY p.id_produk DESC";
}

$result = mysqli_query($conn, $query_str);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Admin - Katalog UMKM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:16px_16px]">

<div class="flex flex-col md:flex-row min-h-screen">
    <?php include 'components/sidebar.php'; ?>
    <div class="flex-1 p-6 md:p-10">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight">Daftar Produk Mitra</h1>
                <p class="text-xs text-slate-400 mt-1">
                    <?= $user_role === 'admin' ? 'Pantau semua produk dari temen-temen UMKM Samarinda.' : 'Kelola katalog produk tokomu di sini.'; ?>
                </p>
            </div>
            <a href="tambah.php" class="bg-blue-700 hover:bg-blue-800 text-white font-bold py-2.5 px-5 rounded-xl shadow-md transition duration-200 text-xs tracking-wide uppercase">Tambah Produk Baru</a>
        </div>

        <div class="bg-white rounded-2xl shadow-xs border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 text-[10px] font-bold uppercase tracking-wider">
                            <th class="p-4 w-16 text-center">Visual</th>
                            <th class="p-4">Nama Produk</th>
                            <th class="p-4">Nama Toko / UMKM</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Harga Jual</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center w-40">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <?php if (mysqli_num_rows($result) > 0) : ?>
                            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                                <tr class="hover:bg-slate-50/80 transition duration-150">
                                    <td class="p-4 text-center">
                                        <img src="../assets/uploads/<?= $row['foto_produk']; ?>" class="w-12 h-12 object-cover rounded-xl border border-slate-200 mx-auto shadow-xs">
                                    </td>
                                    <td class="p-4 font-bold text-slate-800"><?= htmlspecialchars($row['nama_produk']); ?></td>
                                    <td class="p-4 text-slate-500 font-medium"><?= htmlspecialchars($row['nama_umkm']); ?></td>
                                    <td class="p-4">
                                        <span class="px-2.5 py-1 text-[10px] font-bold rounded-md bg-blue-50 text-blue-700 border border-blue-100 uppercase"><?= $row['nama_kategori']; ?></span>
                                    </td>
                                    <td class="p-4 font-bold text-blue-700">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                    
                                    <td class="p-4 text-center">
                                        <?php if ($row['status_produk'] === 'disetujui') : ?>
                                            <span class="px-2 py-1 text-[9px] font-bold rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-wide">Disetujui</span>
                                        <?php else : ?>
                                            <span class="px-2 py-1 text-[9px] font-bold rounded-md bg-amber-50 text-amber-700 border border-amber-200 uppercase tracking-wide animate-pulse">Pending</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="p-4 text-center space-x-1">
                                        <a href="edit.php?id=<?= $row['id_produk']; ?>" class="inline-block text-[10px] bg-amber-500 hover:bg-amber-600 text-white font-bold py-1.5 px-3 rounded-lg transition duration-150 uppercase">Ubah</a>
                                        <button class="btn-hapus inline-block text-[10px] bg-slate-100 hover:bg-red-600 text-slate-600 hover:text-white border border-slate-200 hover:border-red-600 font-bold py-1.5 px-3 rounded-lg transition duration-150 uppercase" data-url="hapus.php?id=<?= $row['id_produk']; ?>">Hapus</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr><td colspan="7" class="p-12 text-center text-slate-400 font-medium">Belum ada data produk.</td></tr>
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