================================================================================
   PAKET MASTER APLIKASI INLISLITE (TEMA BIRU) & DATABASE KOSONG PERPUSTAKAAN
================================================================================

1. ISI PAKET MASTER:
   - Seluruh kode sumber aplikasi INLISLite (CodeIgniter 4) siap pakai:
     * app/        : Modul aplikasi (Katalog, Sirkulasi, Keanggotaan, Buku Tamu,
                     OPAC, Laporan, Pengaturan Email SMTP, dll.)
     * public/     : Document root web server (aset CSS/JS tema Biru #1565c0,
                     uploads/banner No. 1, dll.)
     * vendor/     : Library PHP pihak ketiga (sudah terbundel, tidak perlu
                     menjalankan composer install lagi)
     * writable/   : Direktori cache, session, logs, dan temp (kosong & bersih)
     * .env        : File konfigurasi environment (database, URL, SMTP)
   - Folder `database_clone/`:
     * `inlislite_master_mitra_kosong.sql`    : File SQL database kosong siap pakai
     * `inlislite_master_mitra_kosong.sql.gz` : Versi terkompresi (.gz) untuk
                                                import cepat via phpMyAdmin

--------------------------------------------------------------------------------
2. SPESIFIKASI DEFAULT DATABASE MASTER (`inlislite_master_mitra_kosong.sql`):
   - Nama Perpustakaan : Perpustakaan Mitra
   - Alamat, Telp, Email: Dikosongkan (siap diisi oleh perpustakaan tujuan)
   - Tema Tampilan     : Biru Corporate (#1565c0)
   - Banner Beranda    : Tersedia 1 banner utama (Banner No. 1)
   - Data Wilayah      : Lengkap 91.162 wilayah Kemendagri terbaru se-Indonesia
                         (Provinsi, Kabupaten/Kota, Kecamatan, Kelurahan/Desa)
   - Data Transaksi    : 100% KOSONG (Katalog, Koleksi, Anggota, Peminjaman,
                         Buku Tamu, Denda, Survei, dan Log sudah dikosongkan)

--------------------------------------------------------------------------------
3. DAFTAR AKUN LOGIN DEFAULT (BACKOFFICE / ADMIN):
   Terdapat 2 akun Administrator yang langsung aktif:

   a) Akun Super Admin (Terkunci / Tidak Bisa Dihapus):
      - Username : hirkan
      - Password : Bismillah*172
      - Catatan  : Akun ini diproteksi di sistem (tidak dapat dihapus maupun
                   dinonaktifkan dari menu Manajemen User).

   b) Akun Admin Perpustakaan:
      - Username : inlislite
      - Password : inlislite=

--------------------------------------------------------------------------------
4. LANGKAH INSTALASI DI SERVER / HOSTING / LARAGON / XAMPP:
   1) Buat database baru di MySQL / MariaDB (misal: `inlislite_mitra`).
   2) Import file `database_clone/inlislite_master_mitra_kosong.sql` (atau
      versi `.sql.gz`) ke dalam database tersebut melalui phpMyAdmin atau CLI:
      mysql -u root -p inlislite_mitra < database_clone/inlislite_master_mitra_kosong.sql
   3) Buka file `.env` di folder utama aplikasi, lalu sesuaikan:
      - `app.baseURL`, `app.app.baseURL`, `app.app.siteURL` (ganti dengan URL
        domain atau localhost perpustakaan Anda, akhiri dengan tanda `/`)
      - `view.activateUrl`, `view.loginUrl`, `view.resetUrl`
      - `database.default.*` dan `database.data.*` (isi `hostname`, `database`,
        `username`, dan `password` sesuai database yang dibuat pada langkah 1)
   4) Arahkan Document Root web server (Apache / Nginx / VirtualHost / Subdomain)
      ke folder `public/`.
   5) Pastikan folder `writable/` dan `public/uploads/` memiliki izin tulis
      (chmod 755 atau 775 di Linux/cPanel).

--------------------------------------------------------------------------------
5. PENGATURAN IDENTITAS PERPUSTAKAAN & EMAIL SMTP:
   Setelah login ke halaman Admin (`/login`):
   - Buka menu: **Administrasi -> Pengaturan Umum -> Nama Perpustakaan**
     (`/administrasi-pengaturan-umum-nama-perpustakaan`)
   - Pada halaman tersebut Anda dapat langsung mengatur:
     1) Nama Perpustakaan, NPP, Jenis Perpustakaan, Alamat, No. Telepon, Email,
        Website, Sosmed, dan Logo Perpustakaan.
     2) **Pengaturan Email SMTP & Password**:
        - Email Pengirim (SMTP User) : misal `perpustakaan@gmail.com`
        - Password SMTP / App Password: (dilengkapi tombol ikon mata untuk
          melihat/menyembunyikan password)
        - SMTP Host, Port, Enkripsi  : default `smtp.gmail.com`, Port `587`, `TLS`
   - Klik **Simpan**, maka pengaturan identitas dan konfigurasi Email SMTP akan
     otomatis tersimpan ke database dan disinkronkan ke file `.env`.
================================================================================
