<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_SESSION['pesan_sukses'])) : ?>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: '<?= $_SESSION['pesan_sukses']; ?>',
            icon: 'success',
            confirmButtonColor: '#1d4ed8'
        });
    </script>
    <?php unset($_SESSION['pesan_sukses']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['pesan_error_akses'])) : ?>
    <script>
        Swal.fire({
            title: 'Akses Ditolak!',
            text: '<?= $_SESSION['pesan_error_akses']; ?>',
            icon: 'error',
            confirmButtonColor: '#dc2626'
        });
    </script>
    <?php unset($_SESSION['pesan_error_akses']); ?>
<?php endif; ?>

<script>
    document.querySelectorAll('.btn-logout').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Mau keluar sistem?',
                text: "Kamu harus memasukkan username dan password lagi untuk kembali masuk.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc2626', // Merah
                cancelButtonColor: '#64748b',  // Abu-abu
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'logout.php';
                }
            });
        });
    });
    // Aksi Klik: Konfirmasi Hapus Data
    document.querySelectorAll('.btn-hapus').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); 
            const urlHapus = this.getAttribute('data-url');

            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Data yang dihapus akan hilang permanen dari sistem!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626', // Merah
                cancelButtonColor: '#64748b',  // Abu-abu
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = urlHapus;
                }
            });
        });
    });

    // Aksi Submit: Konfirmasi Form (Tambah & Edit)
    document.querySelectorAll('.form-konfirmasi').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Deteksi otomatis berdasarkan URL halaman
            const apakahEdit = window.location.href.includes('edit');
            
            const judulPopup = apakahEdit ? 'Simpan Perubahan?' : 'Tambah Data Baru?';
            const teksPopup = apakahEdit ? 'Pastikan data yang kamu ubah sudah benar ya!' : 'Data baru ini akan langsung diterbitkan ke dalam katalog sistem.';
            const warnaTombol = apakahEdit ? '#f59e0b' : '#1d4ed8'; // Amber untuk edit, Biru untuk tambah
            const teksTombol = apakahEdit ? 'Ya, Perbarui!' : 'Ya, Simpan!';

            Swal.fire({
                title: judulPopup,
                text: teksPopup,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: warnaTombol,
                cancelButtonColor: '#64748b',
                confirmButtonText: teksTombol,
                cancelButtonText: 'Cek Lagi'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>