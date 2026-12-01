# 📚 Libby — Aplikasi Toko Buku Online

**Libby** adalah aplikasi web e-commerce dan manajemen toko buku berbasis **Laravel** dan **MySQL**. Aplikasi ini dirancang dengan pemisahan hak akses (Role-Based Access Control) yang jelas antara **Pelanggan (User)** dan **Admin Toko**. 

Sistem ini dilengkapi dengan manajemen katalog buku yang komprehensif, kategori, keranjang belanja, proses checkout, sistem pemesanan, fitur interaktif *Live Chat* antara pelanggan dan admin, serta sistem ulasan (review) dan rating buku.

---

## 📌 Daftar Isi
1. [Fitur Utama](#-fitur-utama)
2. [Arsitektur & Struktur Direktori](#-arsitektur--struktur-direktori)
3. [Alur Bisnis Aplikasi](#-alur-bisnis-aplikasi)
4. [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
5. [Panduan Instalasi](#-panduan-instalasi)
6. [Akun Default (Seeder)](#-akun-default-seeder)
7. [Screenshots Aplikasi](#-screenshots-aplikasi)

---

## ✨ Fitur Utama

### 👤 1. Sisi Pelanggan (User)
* **Autentikasi Aman**: Fitur Registrasi akun baru dan Login untuk pelanggan.
* **Katalog & Detail Buku**: Menjelajahi daftar buku yang tersedia, melihat detail (sinopsis, harga, stok), dan memfilter buku berdasarkan kategori.
* **Keranjang Belanja (Cart)**: Menambahkan buku ke dalam keranjang (`CartItem`) sebelum melakukan pembelian.
* **Transaksi & Checkout**: Melakukan proses pemesanan buku dari keranjang maupun pembelian langsung, serta melihat riwayat pesanan (`Order`).
* **Ulasan & Rating**: Fitur untuk memberikan ulasan (`Review`) dan penilaian bintang (`Rating`) pada buku yang telah dibeli.
* **Live Chat**: Fitur komunikasi dua arah secara *real-time* untuk berkonsultasi langsung dengan Admin Toko.
* **Manajemen Profil**: Mengubah informasi data diri, alamat, dan *password* melalui halaman profil (`ProfileUpdateRequest`).

### 🛠️ 2. Sisi Admin Toko (Admin)
* **Dashboard Analitik**: Ringkasan statistik performa toko, total penjualan, jumlah buku, dan pesanan terbaru.
* **Manajemen Katalog Buku (CRUD)**: Kendali penuh untuk Menambah, Membaca, Mengubah, dan Menghapus data buku beserta gambar sampulnya.
* **Manajemen Kategori (CRUD)**: Mengelola daftar kategori buku agar katalog tetap terstruktur.
* **Manajemen Pesanan (Order)**: Memantau pesanan masuk dari pelanggan, mengubah status pesanan, dan memproses transaksi.
* **Manajemen Pengguna (User)**: Melihat daftar pelanggan yang terdaftar di aplikasi Libby.
* **Pusat Live Chat**: Membalas pesan dan berkomunikasi dengan pelanggan melalui panel chat khusus admin.
* **Keamanan Ekstra**: Dilindungi oleh `AdminMiddleware` yang memastikan hanya akun ber-role admin yang dapat mengakses halaman ini.

---

## 🗄️ Arsitektur & Struktur Direktori

Proyek ini menggunakan pola arsitektur **MVC (Model-View-Controller)** bawaan Laravel. Berikut adalah gambaran umum struktur direktori utamanya:

```text
libby/
├── app/
│   ├── Events/                  # Event untuk notifikasi (MessageSent, NewChatNotification)
│   ├── Http/
│   │   ├── Controllers/         # Logika aplikasi
│   │   │   ├── Admin/           # Controller khusus Admin (Book, Category, Dashboard, Order, User)
│   │   │   ├── Auth/            # Controller Autentikasi
│   │   │   ├── CartController.php
│   │   │   ├── ChatController.php
│   │   │   ├── OrderController.php
│   │   │   ├── ProfileController.php
│   │   │   └── RatingController.php
│   │   ├── Middleware/          # AdminMiddleware (Proteksi rute admin)
│   │   └── Requests/            # Form Request Validation (BookRequest, ProfileUpdateRequest)
│   ├── Models/                  # Model Eloquent (Book, CartItem, Category, Conversation, Message, Order, Rating, Review, User)
│   ├── Providers/
│   └── Services/
├── database/
│   ├── migrations/              # Skema pembuatan tabel database
│   ├── seeders/                 # Data dummy/awal (AdminSeeder, DatabaseSeeder)
│   └── database.sqlite          # (Opsional) Database SQLite lokal
├── resources/
│   └── views/
│       ├── admin/               # Tampilan Blade Panel Admin (books, categories, chat, orders, users)
│       ├── auth/                # Tampilan Login & Register
│       ├── books/               # Tampilan Katalog untuk User
│       ├── cart/                # Tampilan Keranjang Belanja
│       ├── chat/                # Tampilan Chat User
│       ├── checkout/            # Tampilan Checkout
│       ├── components/          # Komponen Blade (Navbar, dll)
│       ├── layouts/             # Layout utama (app, guest, navigation)
│       ├── orders/              # Tampilan Riwayat Pesanan User
│       └── profile/             # Tampilan Profil User (dashboard, member-card, edit)
└── routes/
    ├── web.php                  # Rute utama aplikasi
    ├── auth.php                 # Rute autentikasi
    └── channels.php             # Rute untuk WebSockets (Live Chat)

---

## 🔄 Alur Bisnis Aplikasi
* **User Register/Login** -> User masuk ke aplikasi.
* **Eksplorasi Katalog** -> User melihat daftar buku dan memfilter berdasarkan kategori.
* **Tambah ke Keranjang** -> User memasukkan buku ke CartItem.
* **Checkout** -> User melakukan pemesanan, data tersimpan di tabel Order.
* **Review & Rating** -> Setelah membaca/membeli, user dapat memberikan Rating & Review.
* **Komunikasi (Live Chat)** -> Jika ada kendala, user dapat mengirim Message ke Admin.
* **Admin Verifikasi** -> Admin melihat pesanan di Dashboard dan memprosesnya melalui OrderController.
