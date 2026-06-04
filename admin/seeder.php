<?php
include '../config/database.php';

echo "<h2>Proses Seeding Data Awal...</h2>";

// -- 1. Bersihkan data lama agar tidak bentrok (Opsional)
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
mysqli_query($conn, "TRUNCATE TABLE tabel_admin");
mysqli_query($conn, "TRUNCATE TABLE tabel_umkm");
mysqli_query($conn, "TRUNCATE TABLE tabel_kategori");
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

// -- 2. Seed Tabel Kategori
$kategori = ['Makanan & Minuman', 'Kerajinan Tangan', 'Fashion & Pakaian', 'Kecantikan & Kesehatan'];
foreach ($kategori as $kat) {
    mysqli_query($conn, "INSERT INTO tabel_kategori (nama_kategori) VALUES ('$kat')");
}
echo "✓ Kategori berhasil ditambahkan.<br>";

// -- 3. Seed Tabel Profil Toko UMKM
$query_umkm = "INSERT INTO tabel_umkm (nama_umkm, alamat, no_whatsapp) VALUES ('Barokah Bakery', 'Jl. Pasundan No. 12, Samarinda', '081234567890')";
mysqli_query($conn, $query_umkm);
$id_umkm_baru = mysqli_insert_id($conn); // Ambil ID otomatis yang baru saja dibuat
echo "✓ Profil Toko Contoh berhasil ditambahkan.<br>";

// -- 4. Seed Tabel Autentikasi Menggunakan password_hash() Bawaan PHP
$password_admin = password_hash('admin123', PASSWORD_DEFAULT);
$password_mitra = password_hash('mitra123', PASSWORD_DEFAULT);

// -- Akun Admin Utama (id_umkm bernilai NULL)
$query_admin = "INSERT INTO tabel_admin (id_umkm, username, password, role, status_akun) VALUES (NULL, 'admin_alwi', '$password_admin', 'admin', 'aktif')";

// -- Akun Pemilik UMKM (Terikat dengan id_umkm toko Barokah Bakery)
$query_mitra = "INSERT INTO tabel_admin (id_umkm, username, password, role, status_akun) VALUES ('$id_umkm_baru', 'mitra_barokah', '$password_mitra', 'umkm', 'aktif')";

if (mysqli_query($conn, $query_admin) && mysqli_query($conn, $query_mitra)) {
    echo "<br><strong style='color:green;'>✓ SEEDING BERHASIL!</strong><br>";
    echo "Silakan gunakan akun berikut untuk demo presentasi:<br>";
    echo "1. <strong>Admin:</strong> username: <em>admin_alwi</em> | password: <em>admin123</em><br>";
    echo "2. <strong>Mitra UMKM:</strong> username: <em>mitra_barokah</em> | password: <em>mitra123</em><br>";
    echo "<br><span style='color:red;'>PENTING: Segera hapus file seeder.php ini dari folder proyek kamu!</span>";
} else {
    echo "<br><strong style='color:red;'>✗ Gagal memasukkan akun:</strong> " . mysqli_error($conn);
}
?>