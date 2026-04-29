# Masjid Digital Dashboard

Sistem informasi masjid lengkap yang terdiri dari 3 bagian utama:
1. **Landing Page (Website Profil Masjid)**
2. **TV Signage (Layar Display Masjid Realtime)**
3. **Admin Panel**

Sistem ini dikembangkan untuk mempermudah takmir masjid dalam menyampaikan informasi secara modern, elegan, dan transparan kepada jamaah.

---

## 🌟 Fitur Utama

### 1. TV Display (Digital Signage)
Dirancang khusus untuk layar TV di dalam masjid.
* **Waktu Sholat Realtime**: Menampilkan jadwal 5 waktu sholat dengan *countdown* otomatis.
* **Alarm Adzan & Iqamah**: Layar akan menjadi *fullscreen* saat masuk waktu sholat dan menampilkan hitung mundur (countdown) iqamah.
* **Rotasi Slide**:
  * Profil Masjid & Struktur DKM
  * Pengumuman / Kegiatan
  * Dewan Imam
  * Jadwal Khutbah Jum'at (Imam, Khotib, Muazin)
  * Laporan Keuangan Masjid (Transparansi)
* **Rotasi Ayat & Hadits**: Menampilkan teks arab, terjemahan, dan referensi Al-Quran/Hadits.
* **Running Text**: Teks berjalan di bagian bawah layar.

### 2. Website Landing Page
Website publik untuk jamaah mengakses informasi masjid dari HP atau komputer mereka.
* Jadwal Sholat hari ini & Jadwal Khutbah Jum'at
* Transparansi Keuangan
* Daftar Rekening Donasi & QRIS
* Berita / Pengumuman Kegiatan
* Struktur Organisasi (DKM & Imam)

### 3. Admin Panel
Dasbor manajemen untuk takmir masjid.
* Kelola Data Profil Masjid & Pengaturan Layar
* Kelola Jadwal Sholat (Bisa upload gambar/logo)
* Kelola Keuangan (Pemasukan, Pengeluaran, Saldo)
* Kelola Jadwal Khutbah
* Kelola Daftar Imam & Anggota DKM
* Kelola Pengumuman & Berita
* Kelola Channel Donasi (Rekening Bank, E-Wallet, Upload QRIS)
* Kelola Running Text

---

## 💻 Teknologi yang Digunakan
* **Framework:** Laravel 12.x
* **Frontend:** Tailwind CSS v4, Vanilla JavaScript
* **Database:** SQLite / MySQL / PostgreSQL
* **Icon:** SVG (No external dependencies)

---

## 🚀 Cara Instalasi

Proyek ini sangat mudah diinstal, baik di *Localhost* maupun *Shared Hosting/VPS*.

### Prasyarat
* PHP 8.2 atau lebih baru
* Composer
* Node.js & NPM

### Langkah-langkah
1. **Clone Repository**
   ```bash
   git clone <url-repository-ini>
   cd masjid-dashboard
   ```

2. **Install Dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Buka file `.env` dan atur koneksi database Anda (default menggunakan SQLite untuk kemudahan).*

4. **Migrasi dan Seeding Database**
   Langkah ini sangat penting untuk memasukkan akun admin dan data awal (dummy data) agar aplikasi langsung bisa digunakan.
   ```bash
   php artisan migrate --seed
   ```

5. **Link Storage (Untuk gambar/foto)**
   ```bash
   php artisan storage:link
   ```

6. **Compile Frontend Assets (Tailwind)**
   ```bash
   npm run build
   ```
   *(Gunakan `npm run dev` jika Anda sedang melakukan modifikasi CSS/JS)*

7. **Jalankan Aplikasi**
   ```bash
   php artisan serve
   ```

---

## 🔑 Akses Aplikasi
Setelah dijalankan (`http://localhost:8000`), Anda bisa mengakses:

* **Landing Page:** `http://localhost:8000/`
* **TV Display:** `http://localhost:8000/tv` (Tekan F11 di browser untuk Fullscreen di TV)
* **Admin Panel:** `http://localhost:8000/admin/login`

**Akun Admin Default:**
* **Email:** `admin@masjid.com`
* **Password:** `password`

*(Mohon segera ganti password ini setelah login pertama kali di menu manajemen pengguna - jika ada, atau buat user baru).*

---

## 📝 Lisensi
Proyek ini bersifat **Open Source** dengan lisensi **MIT**. Anda bebas menggunakan, memodifikasi, dan mendistribusikan ulang sistem ini untuk keperluan masjid mana pun secara **GRATIS**.

Dilarang keras memperjualbelikan *source code* ini secara langsung tanpa memberikan nilai tambah yang signifikan.

---
*Semoga sistem ini bisa menjadi amal jariyah dan bermanfaat untuk kemakmuran masjid di seluruh dunia. Amin.*
