<?php
session_start();
include 'config/database.php';

// Pastikan ada ID produk yang dikirim di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_produk = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data produk, toko UMKM, dan kategorinya menggunakan JOIN
$query_str = "SELECT p.*, u.nama_umkm, u.alamat, u.no_whatsapp, k.nama_kategori 
              FROM tabel_produk p
              JOIN tabel_umkm u ON p.id_umkm = u.id_umkm
              JOIN tabel_kategori k ON p.id_kategori = k.id_kategori 
              WHERE p.id_produk = '$id_produk'";

$result = mysqli_query($conn, $query_str);

// Jika produk tidak ada di database, tendang balik ke halaman utama
if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit;
}

$row = mysqli_fetch_assoc($result);

// Format nomor WhatsApp agar sesuai standar internasional (62) untuk link API
$no_wa = $row['no_whatsapp'];
if (substr($no_wa, 0, 1) === '0') {
    $no_wa = '62' . substr($no_wa, 1);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - <?= htmlspecialchars($row['nama_produk']); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:16px_16px] flex flex-col justify-between">

    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-2 cursor-pointer">
                <span class="w-3 h-3 bg-blue-700 rounded-full animate-pulse"></span>
                <h1 class="text-lg font-black tracking-tight text-slate-800 uppercase">Katalog <span class="text-blue-700">UMKM</span></h1>
            </a>
            <a href="index.php" class="text-xs font-bold text-blue-700 hover:text-blue-800 transition duration-150 uppercase tracking-wide">
                ← Kembali Cari Produk
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-12 flex-1 w-full">
        
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs grid grid-cols-1 md:grid-cols-2">
            
            <div class="bg-slate-100 h-72 md:h-full relative min-h-[350px]">
                <img src="assets/uploads/<?= $row['foto_produk']; ?>" alt="<?= htmlspecialchars($row['nama_produk']); ?>" class="w-full h-full object-cover">
                <span class="absolute top-4 left-4 text-[9px] font-bold uppercase tracking-wider bg-white/90 text-blue-700 px-2.5 py-1 rounded-md border border-slate-200 shadow-xs">
                    <?= htmlspecialchars($row['nama_kategori']); ?>
                </span>
            </div>

            <div class="p-6 md:p-8 flex flex-col justify-between space-y-6">
                
                <div class="space-y-4">
                    <div>
                        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wide block mb-1">Nama Produk</span>
                        <h1 class="text-xl md:text-2xl font-black text-slate-800 tracking-tight leading-tight"><?= htmlspecialchars($row['nama_produk']); ?></h1>
                    </div>
                    
                    <div class="bg-blue-50/50 border border-blue-100 p-3.5 rounded-xl">
                        <span class="text-[9px] font-bold uppercase tracking-wider text-blue-700 block mb-0.5">Diproduksi Oleh</span>
                        <p class="text-xs font-bold text-slate-800 uppercase tracking-wide"><?= htmlspecialchars($row['nama_umkm']); ?></p>
                        <p class="text-xs text-slate-500 mt-1 flex items-start gap-1">
                            <span>📍</span> <span><?= htmlspecialchars($row['alamat']); ?></span>
                        </p>
                    </div>

                    <div class="pt-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Deskripsi Produk</span>
                        <p class="text-xs text-slate-600 leading-relaxed font-normal"><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></p>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-6 space-y-4">
                    <div class="flex justify-between items-end gap-2">
                        <div>
                            <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider block mb-0.5">Harga Resmi</span>
                            <p class="text-xl font-black text-blue-700">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
                        </div>
                        
                        <div class="flex flex-col items-end gap-1">
                            <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Mau Beli Berapa?</span>
                            <div class="flex items-center border border-slate-200 rounded-xl bg-slate-50 p-1">
                                <button type="button" onclick="ubahJumlah(-1)" class="w-8 h-8 font-bold text-slate-600 hover:bg-slate-200 rounded-lg transition duration-150 cursor-pointer">-</button>
                                <span id="jumlah_beli" class="w-10 text-center text-xs font-bold text-slate-800">1</span>
                                <button type="button" onclick="ubahJumlah(1)" class="w-8 h-8 font-bold text-slate-600 hover:bg-slate-200 rounded-lg transition duration-150 cursor-pointer">+</button>
                            </div>
                        </div>
                    </div>

                    <button type="button" onclick="kirimPesanan()" class="w-full text-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl shadow-xs transition duration-150 text-[10px] tracking-wider uppercase cursor-pointer flex items-center justify-center gap-2">
                        💬 Hubungi Penjual Via WhatsApp
                    </button>
                    <p class="text-[9px] text-slate-400 text-center leading-relaxed">Sistem akan menyusun teks pesanan otomatis, kamu tinggal klik kirim di WhatsApp tanpa perantara.</p>
                </div>

            </div>
        </div>

    </main>

    <footer class="bg-white border-t border-slate-200 py-6 text-center text-[11px] font-semibold text-slate-400 tracking-wide uppercase">
        &copy; 2026 Katalog Digital UMKM - Hak Cipta Dilindungi.
    </footer>

    <script>
        let kuantitas = 1;
        const hargaSatuan = <?= $row['harga']; ?>;
        const namaProduk = "<?= textSlasher($row['nama_produk']); ?>";
        const namaUmkm = "<?= textSlasher($row['nama_umkm']); ?>";
        const nomorWaPenjual = "<?= $no_wa; ?>";

        function ubahJumlah(nilai) {
            kuantitas += nilai;
            if (kuantitas < 1) kuantitas = 1; 
            document.getElementById('jumlah_beli').innerText = kuantitas;
        }

        function kirimPesanan() {
            const totalHarga = hargaSatuan * kuantitas;
            const formatTotal = new Intl.NumberFormat('id-ID').format(totalHarga);
            
            const teks = `Halo admin ${namaUmkm}, saya melihat produk Anda di website Katalog UMKM.\n\nSaya tertarik untuk memesan:\n- Nama Produk: *${namaProduk}*\n- Jumlah: *${kuantitas} pcs*\n- Estimasi Total: *Rp ${formatTotal}*\n\nApakah produk ini tersedia? Bagaimana sistem pembayarannya ya? Terima kasih!`;
            
            const urlWhatsApp = `https://api.whatsapp.com/send?phone=${nomorWaPenjual}&text=${encodeURIComponent(teks)}`;
            window.open(urlWhatsApp, '_blank');
        }
    </script>

</body>
</html>

<?php
function textSlasher($data) {
    return str_replace(array("\r", "\n", "'", '"'), array('', '', "\'", '\"'), $data);
}
?>