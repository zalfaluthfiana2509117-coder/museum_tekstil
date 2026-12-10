# Sistem Informasi GLAM — Museum Tekstil Indonesia

Aplikasi web sistem informasi GLAM (*Galleries, Libraries, Archives, and Museums*) untuk dokumentasi dan katalog koleksi **Museum Tekstil Indonesia**, dibangun menggunakan **PHP Native**, **HTML5/CSS3**, dan **MySQL** (`mysqli`).

## Fitur Utama
- **Beranda (`index.php`):** Menampilkan profil singkat museum dan 4 koleksi unggulan secara dinamis.
- **Autentikasi & Keanggotaan (`daftar.php`, `login.php`, `logout.php`):** Pendaftaran anggota dengan validasi form, pilihan jenis keanggotaan, dan enkripsi kata sandi (`password_hash` / `password_verify`).
- **Katalog & Pencarian (`katalog.php`, `detail.php`):** Pencarian koleksi berdasarkan judul, nomor inventaris, atau kategori serta halaman metadata detail artefak.
- **Panel Admin/Kurator (`admin/`):**
  - Tambah, edit, dan hapus data koleksi beserta unggah foto (`JPG`, `PNG`, `WEBP` maks. 2 MB).
  - Kalkulator pemesanan tiket kunjungan dengan diskon rombongan otomatis (`>= 20` tiket diskon `15%`).

## Struktur Folder
```text
museum_tekstil/
├── admin/                  # Modul CRUD koleksi & pemesanan tiket (khusus admin)
├── gambar/                 # Aset foto koleksi tekstil
├── layout/                 # Template header.php dan footer.php
├── service/                # Koneksi MySQL (database.php) & helper upload (upload.php)
├── auth.php                # Manajemen sesi & proteksi hak akses
├── daftar.php              # Registrasi anggota baru
├── detail.php              # Rincian koleksi tekstil
├── index.php               # Halaman beranda
├── katalog.php             # Daftar & pencarian koleksi
├── login.php               # Halaman masuk
├── logout.php              # Keluar dari sesi
├── style.css               # Desain antarmuka CSS3
└── db_glam_museumtekstil.sql
```

## Cara Menjalankan di Lokal (XAMPP)
1. Salin folder proyek ke `htdocs/museum_tekstil`.
2. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Buat database bernama `db_glam_museumtekstil` di phpMyAdmin lalu impor file `db_glam_museumtekstil.sql`.
4. Sesuaikan pengaturan koneksi di `service/database.php` jika perlu (bawaan: host `localhost`, user `root`, password kosong).
5. Buka `http://localhost/museum_tekstil/` di peramban, lalu daftar akun baru melalui menu **Daftar**.
