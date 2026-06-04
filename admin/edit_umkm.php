<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'auth.php';
include '../config/database.php';

$id_umkm = mysqli_real_escape_string($conn, $_GET['id']);
$query_toko = mysqli_query($conn, "SELECT * FROM tabel_umkm WHERE id_umkm = '$id_umkm'");
$toko = mysqli_fetch_assoc($query_toko);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_umkm = mysqli_real_escape_string($conn, $_POST['nama_umkm']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_whatsapp = mysqli_real_escape_string($conn, $_POST['no_whatsapp']);

    $query_update = "UPDATE tabel_umkm SET nama_umkm='$nama_umkm', alamat='$alamat', no_whatsapp='$no_whatsapp' WHERE id_umkm='$id_umkm'";
    if (mysqli_query($conn, $query_update)) {
        $_SESSION['pesan_sukses'] = 'Sip! Perubahan profil informasi toko berhasil disimpan.';
        header("Location: umkm.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Toko - Ruang Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen px-4 py-10">

<div class="max-w-xl mx-auto bg-white p-6 md:p-8 rounded-2xl shadow-xl border border-slate-200 relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-blue-700 to-indigo-800"></div>
    <div class="mb-6">
        <a href="umkm.php" class="text-xs font-bold text-blue-700 uppercase">← Kembali</a>
        <h1 class="text-2xl font-black text-slate-800 mt-2">Ubah Profil Toko</h1>
    </div>

    <form action="" method="POST" class="form-konfirmasi space-y-4">
        <input type="text" name="nama_umkm" value="<?= htmlspecialchars($toko['nama_umkm']); ?>" required class="w-full px-4 py-2.5 border rounded-xl text-sm bg-white">
        <textarea name="alamat" rows="3" required class="w-full px-4 py-2.5 border rounded-xl text-sm bg-white"><?= htmlspecialchars($toko['alamat']); ?></textarea>
        <input type="text" name="no_whatsapp" value="<?= htmlspecialchars($toko['no_whatsapp']); ?>" required class="w-full px-4 py-2.5 border rounded-xl text-sm bg-white">
        
        <button type="submit" name="update" class="w-full bg-amber-500 text-white font-bold py-3 rounded-xl text-xs uppercase shadow-md">Perbarui Profil Toko</button>
    </form>
</div>

<?php include 'components/sweetalert.php'; ?>
</body>
</html>