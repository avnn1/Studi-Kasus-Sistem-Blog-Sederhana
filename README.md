# 📝 Studi Kasus — Sistem Blog Sederhana

**Sistem Blog Sederhana** adalah aplikasi web manajemen konten (CMS) berbasis framework **Laravel**. Proyek ini dibuat sebagai studi kasus untuk mengimplementasikan fitur CRUD (Create, Read, Update, Delete) artikel, pengelompokan kategori, dan pengelolaan pengguna secara efisien.

---

## ✨ Fitur Utama

- 🔐 **Autentikasi Pengguna**: Registrasi, Login, dan Logout sistem secara aman.
- ✍️ **Manajemen Artikel (Posts CRUD)**: Membuat, membaca, mengedit, dan menghapus postingan artikel.
- 🏷️ **Pengelompokan Kategori**: Pengorganisasian artikel berdasarkan topik/kategori.
- 🔍 **Pencarian & Detail Artikel**: Fitur untuk mencari postingan blog dan membaca konten secara penuh.
- 🎨 **Desain Responsif**: Antarmuka web yang nyaman diakses dari perangkat desktop maupun mobile.

---

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 8.x, [Laravel Framework](https://laravel.com/)
- **Frontend**: Blade Templating, Vite, CSS3
- **Database**: MySQL / MariaDB

---

## 📁 Struktur Utama Proyek

```text
Studi-Kasus-Sistem-Blog-Sederhana/
├── app/                      # Controllers, Models, & Middleware
├── config/                   # File konfigurasi aplikasi
├── database/                 # Migration & Database Seeders
├── resources/views/          # Tampilan UI (Blade Templates)
├── routes/web.php            # Route endpoint aplikasi web
├── public/                   # Asset publik (gambar, css, js)
├── vite.config.js            # Konfigurasi bundler Vite
└── README.md                 # Dokumentasi proyek

🚀 Cara Menjalankan Project
Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi di lingkungan lokal:

1. Clone Repository
bash
git clone https://github.com/avnn1/Studi-Kasus-Sistem-Blog-Sederhana.git
cd Studi-Kasus-Sistem-Blog-Sederhana
2. Install Dependensi PHP & Node.js
bash
composer install
npm install
3. Konfigurasi Environment File
Salin file .env.example menjadi .env:

bash
cp .env.example .env
Buka file .env di text editor Anda lalu sesuaikan nama database (DB_DATABASE), username, dan password-nya.

4. Generate App Key & Jalankan Migrasi Database
bash
php artisan key:generate
php artisan migrate --seed
5. Jalankan Application Server & Build Assets
Jalankan dua perintah berikut pada dua terminal terpisah:

bash
# Terminal 1: Jalankan Server Laravel
php artisan serve
# Terminal 2: Jalankan Asset Bundler Vite
npm run dev
Buka browser Anda dan akses aplikasi di http://127.0.0.1:8000.
