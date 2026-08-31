KOPMART System

KOPMART System adalah aplikasi manajemen koperasi berbasis web yang dikembangkan untuk membantu digitalisasi proses operasional koperasi, mulai dari transaksi penjualan, pengelolaan produk dan stok, data anggota, kasbon, manajemen pengguna, hingga laporan.

📌 Overview

KOPMART System menyediakan dashboard terintegrasi untuk membantu pengelola koperasi dalam memantau aktivitas penjualan, inventaris, piutang anggota, serta laporan operasional.

Sistem ini mencakup beberapa modul utama:

Dashboard
Kasir / Point of Sale (POS)
Transaksi Baru
Riwayat Penjualan
Data Anggota
Inventaris Produk
Kategori Produk
Laporan Kasbon
Manajemen User
Laporan Rekap
🖥️ Preview
Login
Dashboard
Kasir / POS
Riwayat Penjualan
Inventaris Produk
Data Anggota
Manajemen User
Laporan Rekap

✨ Fitur Utama
1. Dashboard
![Dashboard](docs/screenshots/dashboard.png)
Dashboard menyediakan ringkasan kondisi operasional koperasi, meliputi:
Omzet harian
Modal terjual
Laba bersih
Total piutang aktif
Ringkasan metode pembayaran
Tren penjualan bulanan
Perbandingan omzet tahunan
Aktivitas transaksi terbaru
Monitoring piutang terbesar


2. Kasir / Point of Sale (POS)
![Kasir / POS](docs/screenshots/kasir-pos.png)
Modul kasir digunakan untuk menangani proses transaksi penjualan.

Fitur yang tersedia:
Pencarian produk
Daftar belanja
Pemilihan anggota/pelanggan
Perhitungan total transaksi
Input pembayaran
Perhitungan uang kembalian
Pemilihan metode pembayaran
Proses transaksi


3. Transaksi Baru
![Transaksi Baru](docs/screenshots/transaksi-baru.png)
Modul transaksi digunakan untuk mencatat transaksi penjualan baru secara langsung.

Proses transaksi meliputi:
Memilih produk
Menentukan jumlah pembelian
Memilih anggota/pelanggan
Menentukan metode pembayaran
Menghitung total transaksi
Memproses transaksi


4. Riwayat Penjualan
![Riwayat Penjualan](docs/screenshots/riwayat-penjualan.png)
Modul riwayat penjualan digunakan untuk melihat transaksi yang telah dilakukan.

Fitur:
Pencarian transaksi
Filter berdasarkan tanggal
Informasi pelanggan
Informasi kasir
Metode pembayaran
Total transaksi
Detail transaksi


5. Data Anggota
![Data Anggota](docs/screenshots/data-anggota.png)
Modul data anggota digunakan untuk mengelola data anggota koperasi.

Fitur:
Menambahkan anggota
Mengubah data anggota
Menghapus anggota
Pencarian anggota
Melihat informasi anggota
Monitoring saldo/kasbon anggota


6. Inventaris Produk
![Inventaris Produk](docs/screenshots/inventaris-produk.png)
Modul inventaris digunakan untuk mengelola barang yang tersedia di koperasi.

Fitur:
Menambahkan produk
Mengubah produk
Menghapus produk
Mengelola stok
Harga modal
Harga jual
Perhitungan subtotal modal
Informasi nilai inventaris
Import data
Export data


7. Kategori Produk
![Kategori Produk](docs/screenshots/kategori-produk.png)
Kategori produk digunakan untuk mengelompokkan barang berdasarkan jenisnya.

Fitur:
Menambahkan kategori
Mengubah kategori
Menghapus kategori
Menampilkan daftar kategori


8. Laporan Kasbon
![Laporan Kasbon](docs/screenshots/laporan-kasbon.png)
Modul laporan kasbon digunakan untuk membantu monitoring piutang anggota.

Informasi yang ditampilkan meliputi:
Data anggota
Total transaksi kasbon
Total pembayaran
Sisa tagihan
Status pembayaran


9. Manajemen User
![Manajemen User](docs/screenshots/manajemen-user.png)
Modul manajemen user digunakan untuk mengelola pengguna yang memiliki akses terhadap sistem.

Fitur:
Menambahkan user
Mengubah data user
Menghapus user
Mengelola informasi pengguna
Pengaturan akses pengguna


10. Laporan Rekap
![Laporan Rekap](docs/screenshots/laporan-rekap.png)
Modul laporan digunakan untuk membantu pengelola melihat rekap aktivitas koperasi berdasarkan periode tertentu.

Informasi laporan dapat mencakup:
Total transaksi
Total penjualan
Total modal
Total laba
Total kasbon
Rekap transaksi berdasarkan periode


🛠️ Teknologi yang Digunakan
Teknologi	Penggunaan
PHP	Bahasa pemrograman backend
Laravel	Framework aplikasi web
MySQL	Database
Blade	Template engine
JavaScript	Interaksi pada sisi frontend
Tailwind CSS	Styling dan layout antarmuka
Alpine.js	Interaksi frontend
Vite	Asset bundling dan development
Git	Version control
## 🏗️ Struktur Modul

```text
KOPMART System
│
├── Dashboard
│
├── Operasional Penjualan
│   ├── Kasir (POS)
│   ├── Transaksi Baru
│   ├── Riwayat Penjualan
│   └── Laporan Kasbon
│
├── Data Utama
│   ├── Data Anggota
│   └── Inventaris Toko
│       ├── Data Barang
│       └── Kategori Produk
│
└── Pengaturan Sistem
    ├── Manajemen User
    └── Laporan Rekap

## 📁 Struktur Project

Project menggunakan struktur standar Laravel:

```text
KOPMART/
├── app/
│   ├── Http/
│   ├── Models/
│   └── ...
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
├── storage/
├── tests/
│
├── .env.example
├── artisan
├── composer.json
├── package.json
├── vite.config.js
└── README.md

⚙️ Requirements
Sebelum menjalankan project, pastikan environment sudah memiliki:

PHP
Composer
MySQL
Node.js
NPM

Versi PHP, Laravel, dan dependency lainnya mengikuti konfigurasi pada project.

🚀 Installation
1. Clone Repository
    git clone https://github.com/dwitiara22/NAMA-REPOSITORY.git

    Masuk ke direktori project:

    cd NAMA-REPOSITORY

    Ganti NAMA-REPOSITORY dengan nama repository GitHub KOPMART kamu.

2. Install Dependency PHP
    composer install
3. Install Dependency JavaScript
    npm install
4. Konfigurasi Environment
    Salin file .env.example menjadi .env.
    cp .env.example .env
    Untuk Windows, file .env.example juga dapat disalin secara manual dan diberi nama:
    .env
5. Generate Application Key
    php artisan key:generate
6. Konfigurasi Database
    Buat database MySQL, kemudian sesuaikan konfigurasi pada file .env.
    Contoh:
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=kopmart
    DB_USERNAME=root
    DB_PASSWORD=
    Sesuaikan nama database, username, dan password dengan konfigurasi lokal.
7. Jalankan Migration
    php artisan migrate
    Jika project menggunakan database seeder:
    php artisan db:seed
    atau:
    php artisan migrate --seed
8. Jalankan Laravel
    php artisan serve
    Aplikasi dapat diakses melalui:
    http://127.0.0.1:8000
9. Jalankan Vite
    Pada terminal lain:
    npm run dev
🔐 Environment & Security
    File .env tidak disertakan dalam repository karena dapat berisi informasi konfigurasi yang bersifat sensitif.
    Repository hanya menyediakan:
    .env.example
    sebagai template konfigurasi.
    Pastikan file .env tetap tercantum dalam .gitignore.

📊 Modul Sistem
    Modul	Keterangan
    Dashboard	Monitoring kondisi dan aktivitas koperasi
    Kasir / POS	Proses transaksi penjualan
    Transaksi Baru	Pencatatan transaksi
    Riwayat Penjualan	Monitoring transaksi sebelumnya
    Data Anggota	Pengelolaan anggota koperasi
    Inventaris Produk	Pengelolaan produk dan stok
    Kategori Produk	Pengelompokan produk
    Laporan Kasbon	Monitoring piutang anggota
    Manajemen User	Pengelolaan pengguna sistem
    Laporan Rekap	Rekap aktivitas koperasi

🎯 Tujuan Project
    KOPMART System dikembangkan untuk membantu proses digitalisasi operasional koperasi dengan menyediakan sistem terintegrasi untuk:
    Mengurangi pencatatan transaksi secara manual
    Mempermudah pengelolaan data produk
    Membantu monitoring stok
    Mempermudah pengelolaan data anggota
    Membantu monitoring kasbon
    Mempermudah proses pencatatan transaksi
    Menyediakan informasi dan laporan operasional secara terstruktur
📌 Project Status
    Completed / Portfolio Project
    Project ini merupakan aplikasi manajemen koperasi berbasis web yang mencakup modul transaksi, inventaris, anggota, kasbon, manajemen pengguna, dashboard, dan laporan.

👩‍💻 Developer
    1. Dwi Tiara Puspa 
    2. Muhammad Fajrin Lubis

    GitHub: dwitiara22
    LinkedIn: dwitiarapuspa

📄 License
    This project is developed for portfolio and learning purposes.
