<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'auth.php'; 
include '../config/database.php';
$user_role = $_SESSION['role'];
// Pastikan hanya Admin Utama yang bisa mengakses halaman ini
if ($_SESSION['role'] !== 'admin') {
    $_SESSION['pesan_error_akses'] = "Hak akses ditolak! Halaman ini hanya untuk Admin Utama.";
    header("Location: index.php");
    exit;
}

// LOGIKA PROSES TOMBOL (SETUJUI / HAPUS)
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id_produk = mysqli_real_escape_string($conn, $_GET['id']);
    $aksi = $_GET['aksi'];

    if ($aksi === 'setuju') {
        // Ubah status_produk menjadi disetujui agar tampil di halaman depan pengunjung
        $query = "UPDATE tabel_produk SET status_produk = 'disetujui' WHERE id_produk = '$id_produk'";
        if (mysqli_query($conn, $query)) {
            $_SESSION['pesan_sukses'] = 'Produk berhasil disetujui dan sekarang tampil di katalog utama!';
        }
    } elseif ($aksi === 'tolak') {
        // Ambil nama file foto terlebih dahulu sebelum data dihapus
        $cek_foto = mysqli_query($conn, "SELECT foto_produk FROM tabel_produk WHERE id_produk = '$id_produk'");
        $data_foto = mysqli_fetch_assoc($cek_foto);
        
        if (file_exists('../assets/uploads/' . $data_foto['foto_produk'])) {
            unlink('../assets/uploads/' . $data_foto['foto_produk']);
        }

        // Hapus produk dari database jika ditolak
        $query = "DELETE FROM tabel_produk WHERE id_produk = '$id_produk'";
        if (mysqli_query($conn, $query)) {
            $_SESSION['pesan_sukses'] = 'Pengajuan produk berhasil ditolak dan dihapus.';
        }
    }
    header("Location: validasi_produk.php");
    exit;
}

// AMBIL DAFTAR PRODUK YANG STATUSNYA MASIH PENDING
$query_produk = "SELECT p.*, u.nama_umkm, k.nama_kategori 
                 FROM tabel_produk p
                 JOIN tabel_umkm u ON p.id_umkm = u.id_umkm
                 JOIN tabel_kategori k ON p.id_kategori = k.id_kategori
                 WHERE p.status_produk = 'pending'
                 ORDER BY p.id_produk DESC";
$result = mysqli_query($conn, $query_produk);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Produk Baru - Ruang Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:16px_16px]">

<div class="flex flex-col md:flex-row min-h-screen">
    <?php include 'components/sidebar.php'; ?>

    <div class="flex-1 p-6 md:p-10">
        <div class="mb-8">
            <h1 class="text-2xl font-black text-slate-800">Validasi Produk Baru</h1>
            <p class="text-xs text-slate-400 mt-1">Tinjau kelayakan foto dan deskripsi produk sebelum ditampilkan ke publik.</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 font-bold text-slate-400 uppercase tracking-wider">
                        <th class="p-4 w-20 text-center">Foto</th>
                        <th class="p-4">Nama Produk</th>
                        <th class="p-4">Nama Toko</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4 text-center w-48">Aksi Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (mysqli_num_rows($result) > 0) : ?>
                        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr class="hover:bg-slate-50">
                                <td class="p-4"><img src="../assets/uploads/<?= $row['foto_produk']; ?>" class="w-12 h-12 object-cover rounded-xl border mx-auto shadow-xs"></td>
                                <td class="p-4 font-bold text-slate-800"><?= htmlspecialchars($row['nama_produk']); ?></td>
                                <td class="p-4 text-slate-500"><?= htmlspecialchars($row['nama_umkm']); ?></td>
                                <td class="p-4 font-bold text-blue-700">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td class="p-4 text-center space-x-1">
                                    <a href="validasi_produk.php?aksi=setuju&id=<?= $row['id_produk']; ?>" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-1.5 px-3 rounded-lg uppercase text-[10px]">Setujui</a>
                                    <a href="validasi_produk.php?aksi=tolak&id=<?= $row['id_produk']; ?>" onclick="return confirm('Tolak dan hapus produk ini?')" class="inline-block bg-red-100 hover:bg-red-600 text-red-600 hover:text-white font-bold py-1.5 px-3 rounded-lg uppercase text-[10px]">Tolak</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr><td colspan="5" class="p-12 text-center text-slate-400">Tidak ada pengajuan produk baru saat ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'components/sweetalert.php'; ?>
</body>
</html>