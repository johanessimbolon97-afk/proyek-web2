# Project 1 — Sistem Informasi Penggajian Karyawan (Web 2)

Aplikasi berbasis web menggunakan **PHP** dan **MySQL/MariaDB** untuk mengelola data pegawai serta menjalankan proses penggajian secara terkomputerisasi. Proyek ini ditempatkan pada branch terpisah di repositori `proyek-web2` agar riwayat kode dan dokumentasinya tidak bercampur dengan proyek lain.

- **Branch:** `project-1`
- **Repository:** `https://github.com/johanessimbolon97-afk/proyek-web2/tree/project-1`
- **Dokumen Pengumpulan (Google Docs):** 

## Fitur Utama
- Dashboard utama pengelolaan penggajian (`index.php`).
- Penambahan dan penghapusan data karyawan (`tambah_karyawan.php`, `hapus_karyawan.php`).
- Pemrosesan perhitungan/pencatatan gaji (`proses_gaji.php`).
- Riwayat penggajian (`riwayat.php`).
- **Pencegahan penggajian ganda:** validasi agar satu karyawan tidak tercatat menerima gaji dua kali pada periode bulan dan tahun yang sama.
- Koneksi basis data MySQL/MariaDB (`config.php` dan `koneksi.php`).

## Struktur File
```text
penggajian/
├── config.php            # Konfigurasi host, port, DB, dan koneksi mysqli
├── koneksi.php           # File koneksi pendukung (cek pemakaian sebelum rilis)
├── database.sql          # Skema tabel & data awal database
├── index.php             # Halaman utama / dashboard
├── proses_gaji.php       # Logika proses penggajian
├── riwayat.php           # Daftar riwayat transaksi gaji
├── tambah_karyawan.php   # Form/proses tambah karyawan
├── hapus_karyawan.php    # Proses hapus karyawan
├── tambah.php            # Utilitas/form tambahan (cek jika masih dipakai)
├── hapus.php             # Utilitas/hapus tambahan (cek jika masih dipakai)
├── style.css             # Styling antarmuka
└── README.md             # Dokumentasi khusus Project 1