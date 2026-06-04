
<div class="w-full md:w-64 bg-blue-900 text-white p-6 flex flex-col justify-between shadow-xl md:sticky md:top-0 md:h-screen">
    <div>
        <div class="text-center border-b border-blue-800 pb-4 mb-6">
            <h2 class="text-lg font-extrabold tracking-tight">Katalog UMKM</h2>
            <span class="text-[10px] font-bold text-blue-300 tracking-widest uppercase block mt-0.5">
                Dashboard <?= ucfirst($user_role); ?>
            </span>
        </div>
        <nav class="space-y-2">
            <a href="index.php" class="block py-2.5 px-4 hover:bg-blue-800 rounded-xl font-medium text-sm transition duration-150 text-blue-100 hover:text-white">Kelola Produk Toko</a>
            
            <?php if ($user_role === 'admin') : ?>
                <a href="umkm.php" class="block py-2.5 px-4 hover:bg-blue-800 rounded-xl font-medium text-sm transition duration-150 text-blue-100 hover:text-white">Kelola Toko UMKM</a>
                <a href="validasi_mitra.php" class="block py-2.5 px-4 hover:bg-blue-800 rounded-xl font-medium text-sm transition duration-150 text-blue-100 hover:text-white">Validasi Pendaftar UMKM</a>
                <a href="validasi_produk.php" class="block py-2.5 px-4 hover:bg-blue-800 rounded-xl font-medium text-sm transition duration-150 text-blue-100 hover:text-white">Validasi Produk UMKM</a>
            <?php endif; ?>
            
            <a href="../index.php" class="block py-2.5 px-4 bg-amber-500 hover:bg-amber-600 rounded-xl font-bold text-xs text-center text-white transition duration-200 shadow-sm uppercase tracking-wider !mt-4">Lihat Web Pengunjung</a>
        </nav>
    </div>
    <div class="mt-8 md:mt-0">
    <button type="button" class="btn-logout w-full text-center bg-slate-950/40 hover:bg-red-600 hover:text-white border border-slate-800 py-2 px-4 rounded-xl text-xs font-bold transition duration-200 text-slate-400 cursor-pointer">
    Keluar
    </button>
    </div>
</div>