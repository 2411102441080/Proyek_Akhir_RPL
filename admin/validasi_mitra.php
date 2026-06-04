<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'auth.php'; 
include '../config/database.php';
$user_role = $_SESSION['role'];
if ($_SESSION['role'] !== 'admin') {
    $_SESSION['pesan_error_akses'] = "Hak akses ditolak! Menu validasi hanya untuk Admin Utama.";
    header("Location: index.php");
    exit;
}

// LOGIKA EKSEKUSI TOMBOL (SETUJUI / TOLAK)
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id_admin = mysqli_real_escape_string($conn, $_GET['id']);
    $aksi = $_GET['aksi'];

    if ($aksi === 'setuju') {
        // PERBAIKAN: Menggunakan kolom 'id'
        $query = "UPDATE tabel_admin SET status_akun = 'aktif' WHERE id = '$id_admin'";
        if (mysqli_query($conn, $query)) {
            $_SESSION['pesan_sukses'] = 'Akun mitra resmi diaktifkan! Pemilik sekarang bisa login.';
        }
    } elseif ($aksi === 'tolak') {
        // PERBAIKAN: Menggunakan kolom 'id'
        $cek_toko = mysqli_query($conn, "SELECT id_umkm FROM tabel_admin WHERE id = '$id_admin'");
        $data_toko = mysqli_fetch_assoc($cek_toko);
        $id_umkm = $data_toko['id_umkm'];

        $query = "DELETE FROM tabel_umkm WHERE id_umkm = '$id_umkm'";
        if (mysqli_query($conn, $query)) {
            $_SESSION['pesan_sukses'] = 'Pengajuan pendaftaran berhasil ditolak dan dibersihkan dari sistem.';
        }
    }
    header("Location: validasi_mitra.php");
    exit;
}

// AMBIL DAFTAR AKUN YANG STATUSNYA MASIH PENDING
// PERBAIKAN: Mengubah a.id_user_admin menjadi a.id
$query_tinjau = "SELECT a.id, a.username, u.nama_umkm, u.alamat, u.no_whatsapp 
                 FROM tabel_admin a
                 JOIN tabel_umkm u ON a.id_umkm = u.id_umkm
                 WHERE a.status_akun = 'pending'
                 ORDER BY a.id DESC";
$result = mysqli_query($conn, $query_tinjau);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Pendaftar UMKM Baru - Ruang Admin</title>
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
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Persetujuan Akun Mitra</h1>
            <p class="text-xs text-slate-400 mt-1">Tinjau profil usaha pendaftar sebelum memberikan izin masuk ke sistem.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xs border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-400 text-[10px] font-bold uppercase tracking-wider">
                            <th class="p-4">Username Akun</th>
                            <th class="p-4">Nama Toko UMKM</th>
                            <th class="p-4">Alamat Fisik</th>
                            <th class="p-4">No. WhatsApp</th>
                            <th class="p-4 text-center w-48">Validasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <?php if (mysqli_num_rows($result) > 0) : ?>
                            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                                <tr class="hover:bg-slate-50/80 transition duration-150">
                                    <td class="p-4 font-mono font-semibold text-slate-700">@<?= htmlspecialchars($row['username']); ?></td>
                                    <td class="p-4 font-bold text-slate-800"><?= htmlspecialchars($row['nama_umkm']); ?></td>
                                    <td class="p-4 text-slate-500"><?= htmlspecialchars($row['alamat']); ?></td>
                                    <td class="p-4 text-blue-700 font-semibold"><?= htmlspecialchars($row['no_whatsapp']); ?></td>
                                    <td class="p-4 text-center space-x-1">
                                        <a href="validasi_mitra.php?aksi=setuju&id=<?= $row['id']; ?>" class="inline-block text-[10px] bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-1.5 px-3 rounded-lg transition duration-150 uppercase">Setujui</a>
                                        <a href="validasi_mitra.php?aksi=tolak&id=<?= $row['id']; ?>" onclick="return confirm('Apakah kamu yakin ingin menolak pendaftaran ini?')" class="inline-block text-[10px] bg-red-100 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 hover:border-red-600 font-bold py-1.5 px-3 rounded-lg transition duration-150 uppercase">Tolak</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <tr><td colspan="5" class="p-12 text-center text-slate-400 font-medium">Bersih! Tidak ada pengajuan pendaftaran UMKM baru saat ini.</td></tr>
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