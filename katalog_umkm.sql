-- 1. Buat Tabel Kategori Produk
CREATE TABLE tabel_kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 2. Buat Tabel Profil Toko UMKM
CREATE TABLE tabel_umkm (
    id_umkm INT AUTO_INCREMENT PRIMARY KEY,
    nama_umkm VARCHAR(150) NOT NULL,
    alamat TEXT NOT NULL,
    no_whatsapp VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

-- 3. Buat Tabel Autentikasi Pengguna (Admin & Pemilik UMKM)
CREATE TABLE tabel_admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_umkm INT NULL, -- Bernilai NULL jika role adalah 'admin' Utama
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Panjang 255 wajib untuk menampung password_hash()
    role ENUM('admin', 'umkm') NOT NULL DEFAULT 'umkm',
    status_akun ENUM('pending', 'aktif', 'ditolak') NOT NULL DEFAULT 'pending',
    FOREIGN KEY (id_umkm) REFERENCES tabel_umkm(id_umkm) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Buat Tabel Katalog Produk
CREATE TABLE tabel_produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    id_umkm INT NOT NULL,
    id_kategori INT NOT NULL,
    nama_produk VARCHAR(200) NOT NULL,
    harga INT NOT NULL,
    deskripsi TEXT NOT NULL,
    foto_produk VARCHAR(255) NOT NULL,
    status_produk ENUM('pending', 'disetujui') NOT NULL DEFAULT 'pending',
    FOREIGN KEY (id_umkm) REFERENCES tabel_umkm(id_umkm) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_kategori) REFERENCES tabel_kategori(id_kategori) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;