# Simagang - Sistem Informasi Manajemen Pendaftaran Magang

**Simagang** adalah aplikasi berbasis web yang dibangun menggunakan framework **Laravel** untuk mengelola alur pendaftaran peserta magang secara daring, verifikasi berkas administrasi, penerbitan surat balasan/selesai magang, hingga pengumpulan laporan akhir.

## ✨ Fitur Utama

### 🎓 Halaman Mahasiswa (Peserta Magang)
* **Pendaftaran Magang Online:** Pengisian formulir pendaftaran dan pengelolaan data anggota/peserta magang dalam satu kelompok.
* **Unduh Dokumen Resmi:** Fitur cetak otomatis untuk **Surat Balasan Magang** dan **Surat Keterangan Selesai Magang**.
* **Pengumpulan Laporan Akhir:** Unggah dokumen laporan hasil magang langsung melalui dashboard peserta.
* **Manajemen Profil:** Pengelolaan data diri dan status keikutsertaan magang.

### 🛡️ Dashboard Admin
* **Verifikasi Pendaftaran:** Meninjau, menyetujui, atau memproses pengajuan magang yang masuk.
* **Manajemen Dokumen & Berkas:** Mengunggah surat balasan resmi dan memantau daftar laporan akhir yang dikumpulkan peserta.
* **Manajemen Akun & Notifikasi WA:** Mengelola aktivasi akun pengguna serta integrasi kirim pesan notifikasi melalui **WhatsApp** (`/kirim-wa`).

## 🛠️ Teknologi yang Digunakan
* **Backend:** PHP 8.x, Laravel
* **Frontend:** Blade Template, Bootstrap / CSS, JavaScript
* **Database:** MySQL

## 🚀 Cara Menjalankan Proyek (Lokal)
1. Clone repositori ini:
   ```bash
   git clone https://github.com
   ```
2. Masuk ke direktori proyek dan install dependensi:
   ```bash
   cd simagang
   composer install
   ```
3. Salin file `.env.example` menjadi `.env` dan buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Atur konfigurasi database pada file `.env`, lalu jalankan migrasi:
   ```bash
   php artisan migrate
   ```
5. Jalankan server pengembangan lokal:
   ```bash
   php artisan serve
   ```
