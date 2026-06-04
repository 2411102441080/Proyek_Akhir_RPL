<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/database.php';

// Ambil semua daftar kategori untuk komponen filter tab
$kategori_options = mysqli_query($conn, "SELECT * FROM tabel_kategori ORDER BY nama_kategori ASC");

// Inisialisasi variabel filter
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$filter_kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, trim($_GET['kategori'])) : '';

// Bangun query dasar
$query_str = "SELECT p.*, u.nama_umkm, k.nama_kategori 
              FROM tabel_produk p 
              JOIN tabel_umkm u ON p.id_umkm = u.id_umkm 
              JOIN tabel_kategori k ON p.id_kategori = k.id_kategori 
              WHERE p.status_produk = 'disetujui'";

// Kondisi penambahan FILTER SEARCH
if (!empty($search)) {
    $query_str .= " AND (p.nama_produk LIKE '%$search%' OR p.deskripsi LIKE '%$search%' OR u.nama_umkm LIKE '%$search%')";
}

// Kondisi penambahan FILTER KATEGORI
if (!empty($filter_kategori)) {
    $query_str .= " AND p.id_kategori = '$filter_kategori'";
}

$query_str .= " ORDER BY p.id_produk DESC";
$result = mysqli_query($conn, $query_str);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Digital UMKM - Dukung Produk Lokal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:16px_16px] flex flex-col justify-between">

    <!-- Navbar / Header -->
    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-40 border-b border-slate-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2">
                <span class="w-3 h-3 bg-blue-700 rounded-full animate-pulse"></span>
                <h1 class="text-lg font-black tracking-tight text-slate-800 uppercase">Katalog <span class="text-blue-700">UMKM</span></h1>
            </a>
            
            <div class="flex items-center gap-4">
                <!-- KONDISI SINKRONISASI TOMBOL NAVBAR BERDASARKAN STATUS LOGIN -->
                <?php if (isset($_SESSION['username']) && isset($_SESSION['role'])) : ?>
                    <!-- Tampilan jika Admin atau Pemilik UMKM sudah login -->
                    <span class="text-xs font-medium text-slate-400 hidden sm:inline">Halo, <strong class="text-slate-700"><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
                    <a href="admin/index.php" class="bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-xs transition duration-150 uppercase tracking-wide">
                        Masuk Dashboard
                    </a>
                <?php else : ?>
                    <!-- Tampilan bawaan jika pengunjung umum belum login -->
                    <a href="register.php" class="text-xs font-bold text-slate-500 hover:text-blue-700 transition duration-150">Daftar Mitra</a>
                    <a href="admin/login.php" class="bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-xs transition duration-150 uppercase tracking-wide">
                        Dashboard Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <section class="bg-white border-b border-slate-200 py-16 sm:py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50/40 via-transparent to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center sm:text-left flex flex-col sm:flex-row items-center justify-between gap-8">
            <div class="max-w-xl space-y-4">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-100 uppercase tracking-wider">Maju Bersama Produk Lokal</span>
                <h2 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                    Pusat Informasi & <br class="hidden sm:inline"><span class="text-blue-700">Katalog Produk</span> UMKM
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                    Temukan, jelajahi, dan dukung produk kreatif terbaik dari seluruh pelaku usaha UMKM lokal secara langsung tanpa perantara.
                </p>
            </div>
        </div>
    </section>

    <main id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex-1 w-full">
        
        <div class="max-w-2xl mx-auto mb-10">
            <form action="index.php#katalog" method="GET" class="flex gap-2 bg-white p-2 rounded-2xl border border-slate-200 shadow-xs">
                <?php if (!empty($filter_kategori)) : ?>
                    <input type="hidden" name="kategori" value="<?= htmlspecialchars($filter_kategori); ?>">
                <?php endif; ?>
                
                <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" placeholder="Cari nama produk, deskripsi, atau nama toko..." class="w-full px-4 text-sm bg-transparent border-0 focus:outline-none">
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs px-6 py-3 rounded-xl uppercase tracking-wider transition cursor-pointer">
                    Cari
                </button>
            </form>
            <?php if (!empty($search) || !empty($filter_kategori)) : ?>
                <div class="text-center mt-3">
                    <a href="index.php#katalog" class="text-xs text-red-600 font-semibold hover:underline">✕ Bersihkan Filter Pencarian</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-8">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-3 text-center sm:text-left">Pilih Kategori Produk:</p>
            <div class="flex flex-wrap gap-2 justify-center sm:justify-start">
                <a href="index.php?search=<?= urlencode($search); ?>#katalog" class="px-4 py-2 rounded-xl text-xs font-bold border transition duration-150 uppercase tracking-wide <?= empty($filter_kategori) ? 'bg-blue-700 text-white border-blue-700 shadow-xs' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100' ?>">
                    Semua Produk
                </a>
                
                <?php while ($kat = mysqli_fetch_assoc($kategori_options)) : ?>
                    <a href="index.php?kategori=<?= $kat['id_kategori']; ?>&search=<?= urlencode($search); ?>#katalog" class="px-4 py-2 rounded-xl text-xs font-bold border transition duration-150 uppercase tracking-wide <?= $filter_kategori == $kat['id_kategori'] ? 'bg-blue-700 text-white border-blue-700 shadow-xs' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100' ?>">
                        <?= htmlspecialchars($kat['nama_kategori']); ?>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php if (mysqli_num_rows($result) > 0) : ?>
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition duration-200 flex flex-col justify-between group">
                        <div>
                            <div class="aspect-square w-full overflow-hidden bg-slate-100 border-b border-slate-100 relative">
                                <img src="assets/uploads/<?= $row['foto_produk']; ?>" alt="<?= htmlspecialchars($row['nama_produk']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-xs text-[9px] font-bold px-2.5 py-1 rounded-md border border-slate-200 text-blue-700 uppercase tracking-wider shadow-xs">
                                    <?= htmlspecialchars($row['nama_kategori']); ?>
                                </span>
                            </div>

                            <div class="p-4 space-y-1.5">
                                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wide block">
                                    <?= htmlspecialchars($row['nama_umkm']); ?>
                                </span>
                                <h4 class="font-bold text-sm text-slate-800 line-clamp-2 min-h-[40px] group-hover:text-blue-700 transition duration-150">
                                    <?= htmlspecialchars($row['nama_produk']); ?>
                                </h4>
                                <p class="text-xs text-slate-500 line-clamp-2 min-h-[32px]">
                                    <?= htmlspecialchars($row['deskripsi']); ?>
                                </p>
                            </div>
                        </div>

                        <div class="p-4 pt-0">
                            <div class="border-t border-slate-100 pt-3 flex items-center justify-between gap-2">
                                <div class="flex flex-col">
                                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Harga Resmi</span>
                                    <span class="text-sm font-extrabold text-blue-700">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></span>
                                </div>
                                <a href="detail.php?id=<?= $row['id_produk']; ?>" class="bg-slate-100 hover:bg-blue-700 text-slate-700 hover:text-white font-bold py-2 px-3.5 rounded-xl text-[10px] uppercase tracking-wider shadow-xs transition duration-150 text-center">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="col-span-full py-20 text-center bg-white rounded-2xl border border-dashed border-slate-300">
                    <p class="text-sm font-medium text-slate-400">Wah, produk yang kamu cari belum terdaftar atau tidak ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="bg-white border-t border-slate-200 py-6 text-center text-[11px] font-semibold text-slate-400 tracking-wide uppercase">
        &copy; 2026 Katalog Digital UMKM - Hak Cipta Dilindungi.
    </footer>

</body>
</html>