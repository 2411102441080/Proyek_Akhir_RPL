# Platform Katalog Digital UMKM

Platform Katalog Digital UMKM adalah aplikasi berbasis web yang dirancang untuk merangkum, mempromosikan, dan mempermudah akses pencarian produk-produk kreatif dari pelaku usaha lokal secara langsung tanpa perantara. Proyek ini dibangun sebagai bentuk pemenuhan Tugas Akhir Mata Kuliah **Rekayasa Perangkat Lunak (RPL)**.

---

## Fitur Utama Sistem
*   **Sisi Pengunjung:** Pencarian produk berbasis teks (*Search*), filter produk berdasarkan kategori dinamis, serta navigasi detail spesifikasi produk.
*   **Integrasi WhatsApp:** Fitur pemesanan langsung yang menyusun teks template pesanan otomatis menuju nomor WhatsApp pelaku usaha.
*   **Multi-role Authentication:** Pemisahan hak akses dinamis antara Admin Utama dan Pemilik Mitra UMKM.
*   **Dashboard Mitra UMKM:** Kelola katalog produk mandiri (Tambah, Ubah, Hapus produk) dengan status validasi awal *Pending*.
*   **Dashboard Admin Utama:** Manajemen validasi pendaftar akun mitra baru, pemantauan semua produk, serta persetujuan status tayang produk publik.

---

## Dependensi & Prasyarat Sistem
Untuk menjalankan perangkat lunak prototipe ini, pastikan lingkungan server lokal Anda memenuhi spesifikasi berikut:
*   **PHP:** Versi 7.4 atau versi 8.x (Direkomendasikan menggunakan bundel XAMPP terbaru).
*   **Database:** MySQL / MariaDB.
*   **Web Browser:** Google Chrome, Mozilla Firefox, atau Microsoft Edge versi terbaru.
*   **Koneksi Internet:** Diperlukan untuk memuat aset *Tailwind CSS v4 Play CDN* dan komponen *SweetAlert2 via CDN*.

---

## Langkah-Langkah Instalasi

Ikuti panduan berikut langkah demi langkah untuk memasang proyek di lingkungan lokal Anda:

### 1. Clonal / Pindahkan Source Code
Ekstrak berkas proyek `.zip` atau lakukan *cloning* repositori ini ke dalam folder direktori server lokal Anda (biasanya di `C:/xampp/htdocs/` untuk pengguna XAMPP). Pastikan nama foldernya adalah `katalog-umkm`.

### 2. Konfigurasi Database
1. Aktifkan modul **Apache** dan **MySQL** pada panel kontrol XAMPP Anda.
2. Buka browser dan akses alamat `http://localhost/phpmyadmin/`.
3. Buat database baru bernama **`katalog_umkm`**.
4. Pilih database tersebut, masuk ke tab **Import**, lalu pilih berkas database `katalog_umkm.sql` yang tersedia di dalam folder utama proyek ini. Klik **Go/Import**.

### 3. Eksekusi Seeder Data Bawaan
Aplikasi ini menyediakan berkas otomatisasi data awal (*seeder*) agar Anda tidak perlu menginput data dari nol saat pengujian. Buka browser Anda dan jalankan alamat berikut sekali saja:
```text
http://localhost/katalog-umkm/admin/seeder.php