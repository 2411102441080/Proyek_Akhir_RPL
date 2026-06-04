<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'auth.php';
include '../config/database.php';

$user_role = $_SESSION['role'];
$user_id_umkm = $_SESSION['id_umkm'];

$kategori_query = mysqli_query($conn, "SELECT * FROM tabel_kategori");
$umkm_query = mysqli_query($conn, "SELECT * FROM tabel_umkm ORDER BY nama_umkm ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kategori = $_POST['id_kategori'];
    $nama_produk = mysqli_real_escape_string($conn, trim($_POST['nama_produk']));
    $harga = intval($_POST['harga']);
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    
    // LOGIKA PENENTUAN TOKO DAN STATUS BERDASARKAN ROLE
    if ($user_role === 'admin') {
        $pilihan_umkm = $_POST['pilihan_umkm'];
        $status_produk = 'disetujui'; // Admin input langsung aktif
        
        if ($pilihan_umkm === 'lama') {
            $id_umkm = $_POST['id_umkm_lama'];
        } else {
            $nama_umkm = mysqli_real_escape_string($conn, trim($_POST['nama_umkm_baru']));
            $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat_umkm_baru']));
            $no_whatsapp = mysqli_real_escape_string($conn, trim($_POST['wa_umkm_baru']));
            
            if (substr($no_whatsapp, 0, 1) === '0') {
                $no_whatsapp = '62' . substr($no_whatsapp, 1);
            }
            
            mysqli_query($conn, "INSERT INTO tabel_umkm (nama_umkm, alamat, no_whatsapp) VALUES ('$nama_umkm', '$alamat', '$no_whatsapp')");
            $id_umkm = mysqli_insert_id($conn);
        }
    } else {
        // Jika yang login UMKM, kunci ke tokonya sendiri & status pending
        $id_umkm = $user_id_umkm;
        $status_produk = 'pending';
    }

    $rand = rand();
    $ekstensi_diperbolehkan = ['png', 'jpg', 'jpeg'];
    $filename = $_FILES['foto_produk']['name'];
    $ukuran = $_FILES['foto_produk']['size'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (!empty($filename)) {
        if (in_array($ext, $ekstensi_diperbolehkan) && $ukuran < 2044070) {
            $xx = $rand . '_' . $filename;
            move_uploaded_file($_FILES['foto_produk']['tmp_name'], '../assets/uploads/' . $xx);
            
            // Masukkan data dengan kolom status_produk yang baru
            $query_produk = "INSERT INTO tabel_produk (id_umkm, id_kategori, nama_produk, harga, deskripsi, foto_produk, status_produk) 
                             VALUES ('$id_umkm', '$id_kategori', '$nama_produk', '$harga', '$deskripsi', '$xx', '$status_produk')";
            
            if (mysqli_query($conn, $query_produk)) {
                if ($user_role === 'admin') {
                    $_SESSION['pesan_sukses'] = 'Asyik! Produk baru berhasil ditambahkan ke katalog.';
                } else {
                    $_SESSION['pesan_sukses'] = 'Sukses! Produk berhasil diajukan, menunggu persetujuan Admin.';
                }
                header("Location: index.php");
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Baru - Ruang Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen px-4 py-10">

<div class="max-w-3xl mx-auto bg-white p-6 md:p-8 rounded-2xl shadow-xl border border-slate-200 relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-blue-700 to-indigo-800"></div>
    <div class="mb-6">
        <a href="index.php" class="text-xs font-bold text-blue-700 uppercase">← Kembali</a>
        <h1 class="text-2xl font-black text-slate-800 mt-2">Tambah Produk Mitra</h1>
    </div>

    <form action="" method="POST" enctype="multipart/form-data" class="form-konfirmasi space-y-6">
        
        <?php if ($user_role === 'admin') : ?>
            <div class="bg-slate-50 p-5 rounded-xl border border-slate-200 space-y-4">
                <div class="flex gap-6">
                    <label class="inline-flex items-center cursor-pointer"><input type="radio" name="pilihan_umkm" value="lama" checked onclick="toggleUMKM('lama')"><span class="ml-2 text-xs font-semibold">Pilih UMKM Terdaftar</span></label>
                    <label class="inline-flex items-center cursor-pointer"><input type="radio" name="pilihan_umkm" value="baru" onclick="toggleUMKM('baru')"><span class="ml-2 text-xs font-semibold">Daftarkan UMKM Baru</span></label>
                </div>
                <div id="form_umkm_lama">
                    <select name="id_umkm_lama" class="w-full px-4 py-2 border rounded-xl text-sm bg-white">
                        <?php while($u = mysqli_fetch_assoc($umkm_query)): ?><option value="<?= $u['id_umkm']; ?>"><?= htmlspecialchars($u['nama_umkm']); ?></option><?php endwhile; ?>
                    </select>
                </div>
                <div id="form_umkm_baru" class="hidden space-y-4">
                    <input type="text" name="nama_umkm_baru" placeholder="Nama UMKM Baru" class="w-full px-4 py-2 border rounded-xl text-sm bg-white">
                    <textarea name="alamat_umkm_baru" placeholder="Alamat Lengkap" class="w-full px-4 py-2 border rounded-xl text-sm bg-white"></textarea>
                    <input type="text" name="wa_umkm_baru" placeholder="No WhatsApp" class="w-full px-4 py-2 border rounded-xl text-sm bg-white">
                </div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <input type="text" name="nama_produk" placeholder="Nama Produk" required class="w-full px-4 py-2 border rounded-xl text-sm bg-white">
            <select name="id_kategori" required class="w-full px-4 py-2 border rounded-xl text-sm bg-white">
                <?php mysqli_data_seek($kategori_query, 0); while($k = mysqli_fetch_assoc($kategori_query)): ?><option value="<?= $k['id_kategori']; ?>"><?= $k['nama_kategori']; ?></option><?php endwhile; ?>
            </select>
        </div>
        <input type="number" name="harga" placeholder="Harga Jual" required class="w-full px-4 py-2 border rounded-xl text-sm bg-white">
        <textarea name="deskripsi" placeholder="Deskripsi Produk" rows="4" required class="w-full px-4 py-2 border rounded-xl text-sm bg-white"></textarea>
        <input type="file" name="foto_produk" required class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:bg-blue-50 file:text-blue-700">

        <button type="submit" class="w-full bg-blue-700 text-white font-bold py-3 rounded-xl text-xs uppercase shadow-md">Simpan Data Produk</button>
    </form>
</div>

<?php if ($user_role === 'admin') : ?>
<script>
    function toggleUMKM(tipe) {
        document.getElementById('form_umkm_lama').classList.toggle('hidden', tipe !== 'lama');
        document.getElementById('form_umkm_baru').classList.toggle('hidden', tipe === 'lama');
    }
</script>
<?php endif; ?>

<?php include 'components/sweetalert.php'; ?>
</body>
</html>