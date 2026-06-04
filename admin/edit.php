<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'auth.php';
include '../config/database.php';

$user_role = $_SESSION['role'];
$user_id_umkm = $_SESSION['id_umkm'];

$id_produk = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data produk yang akan diedit
$query_produk = mysqli_query($conn, "SELECT * FROM tabel_produk WHERE id_produk = '$id_produk'");
$produk = mysqli_fetch_assoc($query_produk);

// KUNCI KEAMANAN: Jika bukan admin, cek apakah produk ini benar milik tokonya sendiri
if ($user_role !== 'admin' && $produk['id_umkm'] !== $user_id_umkm) {
    $_SESSION['pesan_error_akses'] = "Aksi ditolak! Anda tidak berhak mengubah produk milik toko lain.";
    header("Location: index.php");
    exit;
}

$kategori_query = mysqli_query($conn, "SELECT * FROM tabel_kategori");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kategori = $_POST['id_kategori'];
    $nama_produk = mysqli_real_escape_string($conn, trim($_POST['nama_produk']));
    $harga = intval($_POST['harga']);
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));

    $filename = $_FILES['foto_produk']['name'];
    $ukuran = $_FILES['foto_produk']['size'];

    if (!empty($filename)) {
        $rand = rand();
        $ekstensi_diperbolehkan = ['png', 'jpg', 'jpeg'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $ekstensi_diperbolehkan) && $ukuran < 2044070) {
            // Hapus foto lama secara fisik jika ada
            if (file_exists('../assets/uploads/' . $produk['foto_produk'])) {
                unlink('../assets/uploads/' . $produk['foto_produk']);
            }

            $xx = $rand . '_' . $filename;
            move_uploaded_file($_FILES['foto_produk']['tmp_name'], '../assets/uploads/' . $xx);

            $query_update = "UPDATE tabel_produk SET id_kategori='$id_kategori', nama_produk='$nama_produk', harga='$harga', deskripsi='$deskripsi', foto_produk='$xx' WHERE id_produk='$id_produk'";
        }
    } else {
        $query_update = "UPDATE tabel_produk SET id_kategori='$id_kategori', nama_produk='$nama_produk', harga='$harga', deskripsi='$deskripsi' WHERE id_produk='$id_produk'";
    }

    if (mysqli_query($conn, $query_update)) {
        $_SESSION['pesan_sukses'] = 'Bagus! Informasi perubahan produk berhasil disimpan.';
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Produk - Ruang Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen px-4 py-10">

<div class="max-w-2xl mx-auto bg-white p-6 md:p-8 rounded-2xl shadow-xl border border-slate-200 relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-amber-500 to-orange-600"></div>
    <div class="mb-6">
        <a href="index.php" class="text-xs font-bold text-blue-700 uppercase">← Kembali</a>
        <h1 class="text-2xl font-black text-slate-800 mt-2">Ubah Data Produk</h1>
    </div>

    <form action="" method="POST" enctype="multipart/form-data" class="form-konfirmasi space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nama Produk</label>
                <input type="text" name="nama_produk" value="<?= htmlspecialchars($produk['nama_produk']); ?>" required class="w-full px-4 py-2 border rounded-xl text-sm bg-white">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Kategori Produk</label>
                <select name="id_kategori" required class="w-full px-4 py-2 border rounded-xl text-sm bg-white">
                    <?php while($k = mysqli_fetch_assoc($kategori_query)): ?>
                        <option value="<?= $k['id_kategori']; ?>" <?= $k['id_kategori'] == $produk['id_kategori'] ? 'selected' : ''; ?>><?= $k['nama_kategori']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Harga Jual (Rp)</label>
            <input type="number" name="harga" value="<?= $produk['harga']; ?>" required class="w-full px-4 py-2 border rounded-xl text-sm bg-white">
        </div>

        <div>
            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Deskripsi Produk</label>
            <textarea name="deskripsi" rows="4" required class="w-full px-4 py-2 border rounded-xl text-sm bg-white"><?= htmlspecialchars($produk['deskripsi']); ?></textarea>
        </div>

        <div>
            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Foto Produk Sekarang</label>
            <img src="../assets/uploads/<?= $produk['foto_produk']; ?>" class="w-24 h-24 object-cover rounded-xl border mb-3 shadow-xs">
            <input type="file" name="foto_produk" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:bg-blue-50 file:text-blue-700">
            <span class="text-[10px] text-slate-400 mt-1 block">*Biarkan kosong jika tidak ingin mengganti gambar.</span>
        </div>

        <button type="submit" class="w-full bg-amber-500 text-white font-bold py-3 rounded-xl text-xs uppercase shadow-md">Perbarui Data Produk</button>
    </form>
</div>

<?php include 'components/sweetalert.php'; ?>
</body>
</html>