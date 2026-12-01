# 📚 Libby — Aplikasi Toko Buku Online

**Libby** adalah aplikasi web e-commerce dan manajemen toko buku berbasis **Laravel** dan **MySQL**. Aplikasi ini dirancang dengan pemisahan hak akses (*Role-Based Access Control*) yang jelas antara **Pelanggan (User)** dan **Admin Toko**.

Sistem ini dilengkapi dengan manajemen katalog buku, kategori, keranjang belanja, proses checkout, sistem pemesanan, fitur interaktif *Live Chat* antara pelanggan dan admin, serta sistem ulasan (*review*) dan rating buku.

---

## 📌 Daftar Isi

1. [Fitur Utama](#-fitur-utama)
   - [Sisi Pelanggan (User)](#-1-sisi-pelanggan-user)
   - [Sisi Admin Toko (Admin)](#️-2-sisi-admin-toko-admin)
2. [Arsitektur & Struktur Direktori](#️-arsitektur--struktur-direktori)
3. [Alur Bisnis Aplikasi](#-alur-bisnis-aplikasi)
   - [Alur Pelanggan (User)](#1-alur-pelanggan-user)
   - [Alur Admin Toko](#2-alur-admin-toko)
   - [Alur Live Chat](#3-alur-live-chat)
4. [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
5. [Panduan Instalasi](#-panduan-instalasi)
   - [Prasyarat Sistem](#1-prasyarat-sistem)
   - [Clone Repository](#2-clone-repository)
   - [Install Dependensi](#3-install-dependensi)
   - [Konfigurasi Environment](#4-konfigurasi-environment)
   - [Migrasi Database & Seeder](#5-migrasi-database--seeder)
   - [Build Frontend & Jalankan Server](#6-build-frontend--jalankan-server)
6. [Akun Default (Seeder)](#-akun-default-seeder)
7. [Screenshots Aplikasi](#-screenshots-aplikasi)

---

## ✨ Fitur Utama

### 👤 1. Sisi Pelanggan (User)

- **Autentikasi Aman**: Fitur registrasi akun baru dan login untuk pelanggan.
- **Katalog & Detail Buku**: Menjelajahi daftar buku yang tersedia, melihat detail buku (sinopsis, harga, dan stok), serta memfilter buku berdasarkan kategori.
- **Keranjang Belanja (Cart)**: Menambahkan buku ke dalam keranjang (`CartItem`) sebelum melakukan pembelian.
- **Transaksi & Checkout**: Melakukan proses pemesanan buku dari keranjang maupun pembelian langsung, serta melihat riwayat pesanan (`Order`).
- **Ulasan & Rating**: Memberikan ulasan (`Review`) dan penilaian bintang (`Rating`) pada buku yang telah dibeli.
- **Live Chat**: Berkomunikasi secara dua arah dan *real-time* dengan Admin Toko untuk bertanya atau berkonsultasi.
- **Manajemen Profil**: Mengubah informasi data diri, alamat, dan *password* melalui halaman profil dengan validasi `ProfileUpdateRequest`.

### 🛠️ 2. Sisi Admin Toko (Admin)

- **Dashboard Analitik**: Menampilkan ringkasan statistik performa toko, total penjualan, jumlah buku, dan pesanan terbaru.
- **Manajemen Katalog Buku (CRUD)**: Mengelola data buku, mulai dari menambah, melihat, mengubah, hingga menghapus buku beserta gambar sampulnya.
- **Manajemen Kategori (CRUD)**: Mengelola daftar kategori buku agar katalog tetap terstruktur.
- **Manajemen Pesanan (Order)**: Memantau pesanan masuk dari pelanggan, mengubah status pesanan, dan memproses transaksi.
- **Manajemen Pengguna (User)**: Melihat daftar pelanggan yang telah terdaftar di aplikasi Libby.
- **Pusat Live Chat**: Membaca dan membalas pesan pelanggan melalui panel chat khusus admin.
- **Keamanan Ekstra**: Halaman admin dilindungi oleh `AdminMiddleware` untuk memastikan hanya akun dengan role admin yang dapat mengakses fitur administrasi.

---

## 🗄️ Arsitektur & Struktur Direktori

Proyek ini menggunakan pola arsitektur **MVC (Model-View-Controller)** bawaan Laravel untuk memisahkan logika aplikasi, pengelolaan data, dan tampilan antarmuka.

Berikut gambaran umum struktur direktori utama proyek:

```text
libby/
├── app/
│   ├── Events/
│   │   ├── MessageSent.php
│   │   └── NewChatNotification.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── BookController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   └── UserController.php
│   │   │   ├── Auth/
│   │   │   ├── CartController.php
│   │   │   ├── ChatController.php
│   │   │   ├── OrderController.php
│   │   │   ├── ProfileController.php
│   │   │   └── RatingController.php
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php
│   │   └── Requests/
│   │       ├── BookRequest.php
│   │       └── ProfileUpdateRequest.php
│   ├── Models/
│   │   ├── Book.php
│   │   ├── CartItem.php
│   │   ├── Category.php
│   │   ├── Conversation.php
│   │   ├── Message.php
│   │   ├── Order.php
│   │   ├── Rating.php
│   │   ├── Review.php
│   │   └── User.php
│   ├── Providers/
│   └── Services/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   │   ├── AdminSeeder.php
│   │   └── DatabaseSeeder.php
│   └── database.sqlite
│
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   └── echo.js
│   └── views/
│       ├── admin/
│       │   ├── books/
│       │   ├── categories/
│       │   ├── chat/
│       │   ├── orders/
│       │   └── users/
│       ├── auth/
│       ├── books/
│       ├── cart/
│       ├── chat/
│       ├── checkout/
│       ├── components/
│       ├── layouts/
│       ├── orders/
│       └── profile/
│
├── routes/
│   ├── web.php
│   ├── auth.php
│   └── channels.php
│
├── .env.example
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

**Keterangan Direktori:**

| Direktori | Fungsi |
|---|---|
| `app/Events/` | Menangani event untuk notifikasi dan komunikasi Live Chat. |
| `app/Http/Controllers/` | Mengelola logika aplikasi dan permintaan dari pengguna. |
| `app/Http/Middleware/` | Mengatur keamanan serta pembatasan hak akses pengguna. |
| `app/Http/Requests/` | Menangani validasi data yang dikirim melalui formulir. |
| `app/Models/` | Mengelola data dan relasi database menggunakan Eloquent ORM. |
| `database/migrations/` | Menyimpan struktur dan perubahan tabel database. |
| `database/seeders/` | Mengisi database dengan data awal untuk pengujian. |
| `resources/views/` | Menyimpan tampilan antarmuka aplikasi menggunakan Blade. |
| `resources/css/` | Menyimpan file CSS untuk mengatur tampilan aplikasi. |
| `resources/js/` | Menyimpan JavaScript untuk interaktivitas aplikasi. |
| `routes/` | Menyimpan definisi URL dan pengaturan rute aplikasi. |

---

## 🔄 Alur Bisnis Aplikasi

Alur bisnis aplikasi Libby melibatkan dua aktor utama, yaitu **Pelanggan (User)** dan **Admin Toko**. Keduanya memiliki hak akses dan fungsi yang berbeda sesuai dengan perannya masing-masing.

### 1. Alur Pelanggan (User)

1. **Registrasi / Login**  
   Pelanggan membuat akun baru melalui halaman Register atau masuk menggunakan akun yang sudah terdaftar melalui halaman Login.

2. **Eksplorasi Katalog Buku**  
   Setelah berhasil masuk, pelanggan dapat melihat katalog buku yang tersedia, membaca informasi detail buku, melihat harga, stok, sinopsis, serta mencari buku berdasarkan kategori.

3. **Menambahkan Buku ke Keranjang**  
   Pelanggan memilih buku yang diinginkan dan menambahkannya ke keranjang belanja (`CartItem`). Buku yang dipilih dapat diperiksa kembali sebelum melanjutkan pembelian.

4. **Checkout dan Pemesanan**  
   Pelanggan melanjutkan proses checkout, memeriksa detail pesanan, dan melakukan pemesanan buku. Sistem kemudian menyimpan informasi transaksi ke dalam database melalui model `Order`.

5. **Melihat Riwayat Pesanan**  
   Pelanggan dapat melihat daftar pesanan yang pernah dibuat beserta informasi dan status pesanannya.

6. **Memberikan Review dan Rating**  
   Pelanggan dapat memberikan ulasan (`Review`) serta penilaian bintang (`Rating`) terhadap buku yang telah dibeli.

7. **Live Chat dengan Admin**  
   Apabila pelanggan memiliki pertanyaan atau kendala, pelanggan dapat menghubungi Admin Toko melalui fitur Live Chat untuk mendapatkan bantuan secara langsung.

8. **Mengelola Profil**  
   Pelanggan dapat memperbarui informasi pribadi, alamat, dan password melalui halaman pengaturan profil.

### 2. Alur Admin Toko

1. **Login Admin**  
   Admin masuk menggunakan akun khusus yang memiliki role admin.

2. **Validasi Hak Akses**  
   Sistem memeriksa hak akses melalui `AdminMiddleware`. Hanya pengguna dengan role admin yang diperbolehkan mengakses halaman administrasi.

3. **Mengakses Dashboard**  
   Setelah berhasil masuk, admin dapat melihat ringkasan informasi toko, statistik penjualan, jumlah buku, dan pesanan terbaru.

4. **Mengelola Data Buku**  
   Admin dapat menambahkan buku baru, melihat daftar buku, mengubah informasi buku, memperbarui stok, harga, dan gambar sampul, serta menghapus data buku.

5. **Mengelola Kategori**  
   Admin dapat menambah, mengubah, melihat, dan menghapus kategori buku untuk menjaga katalog tetap terorganisasi.

6. **Mengelola Pesanan Pelanggan**  
   Admin dapat melihat pesanan yang masuk, memeriksa informasi transaksi, memperbarui status pesanan, dan memproses pesanan pelanggan.

7. **Mengelola Pengguna**  
   Admin dapat melihat daftar pelanggan yang telah terdaftar dalam sistem.

8. **Melayani Pelanggan melalui Live Chat**  
   Admin dapat melihat pesan masuk, membuka percakapan, dan membalas pertanyaan pelanggan melalui panel Live Chat.

### 3. Alur Live Chat

Fitur Live Chat memungkinkan komunikasi dua arah antara pelanggan dan Admin Toko secara *real-time*.

1. Pelanggan membuka halaman Live Chat.
2. Pelanggan mengirim pesan kepada Admin Toko.
3. Sistem menyimpan pesan ke dalam database melalui model `Message`.
4. Event `MessageSent` digunakan untuk menangani pengiriman pesan secara real-time.
5. Event `NewChatNotification` digunakan untuk memberikan notifikasi adanya percakapan atau pesan baru.
6. Admin menerima pesan dan membuka percakapan melalui panel chat.
7. Admin membalas pesan pelanggan.
8. Pelanggan menerima balasan sehingga komunikasi dapat berlangsung secara dua arah.

Dengan adanya fitur ini, pelanggan dapat memperoleh bantuan tanpa harus meninggalkan aplikasi Libby.

---

## 💻 Teknologi yang Digunakan

| **Komponen** | **Teknologi** | **Keterangan** |
|---|---|---|
| Backend Framework | Laravel (PHP 8.x) | Framework utama dengan arsitektur MVC. |
| Bahasa Pemrograman Backend | PHP | Menangani logika dan proses aplikasi. |
| Database | MySQL | Menyimpan data pengguna, buku, kategori, keranjang, pesanan, dan pesan. |
| ORM | Eloquent ORM | Mengelola interaksi dan relasi database. |
| Frontend | Blade Templating | Mengelola tampilan menggunakan template Laravel. |
| Styling | CSS (Custom) | Mengatur desain dan tampilan antarmuka melalui `resources/css/app.css`. |
| Interaktivitas | JavaScript | Menangani interaksi pengguna melalui `resources/js/app.js`. |
| Real-time Communication | Laravel Echo / Pusher | Mendukung komunikasi Live Chat secara real-time melalui `echo.js`. |
| Build Tool | Vite | Mengelola dan mengompilasi aset frontend. |
| Dependency Manager | Composer & NPM | Mengelola dependensi PHP dan JavaScript. |

---

## 🚀 Panduan Instalasi

Ikuti langkah-langkah berikut untuk menjalankan proyek **Libby** di komputer lokal.

### 1. Prasyarat Sistem

Pastikan komputer sudah memiliki perangkat lunak berikut:

- PHP >= 8.1 (disarankan PHP 8.2 atau lebih baru).
- Composer.
- Node.js dan NPM.
- MySQL Database.
- XAMPP atau Laragon (untuk menjalankan server lokal).
- Git.

### 2. Clone Repository

Buka terminal atau Command Prompt, kemudian jalankan perintah berikut:

```bash
git clone https://github.com/keyrasadana/Libby.git
```

Masuk ke direktori proyek:

```bash
cd Libby
```

### 3. Install Dependensi

Install seluruh dependensi Laravel menggunakan Composer:

```bash
composer install
```

Kemudian install dependensi frontend menggunakan NPM:

```bash
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows Command Prompt:

```cmd
copy .env.example .env
```

Untuk PowerShell atau Git Bash:

```bash
cp .env.example .env
```

Buka file `.env`, kemudian sesuaikan konfigurasi database MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=libby
DB_USERNAME=root
DB_PASSWORD=
```

**Catatan:**
- Pastikan MySQL sudah berjalan melalui XAMPP atau Laragon.
- Buat database dengan nama `libby` melalui phpMyAdmin atau MySQL.
- Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan konfigurasi MySQL pada komputer masing-masing.

Setelah konfigurasi selesai, generate application key:

```bash
php artisan key:generate
```

### 5. Migrasi Database & Seeder

Jalankan perintah berikut untuk membuat seluruh tabel database berdasarkan migration sekaligus mengisi data awal menggunakan seeder:

```bash
php artisan migrate --seed
```

Perintah tersebut akan membuat struktur tabel yang dibutuhkan aplikasi dan memasukkan data awal, termasuk akun admin apabila sudah dikonfigurasi pada `AdminSeeder` dan `DatabaseSeeder`.

### 6. Build Frontend & Jalankan Server

Jalankan Vite untuk mengompilasi dan menjalankan aset frontend:

```bash
npm run dev
```

Biarkan terminal tersebut tetap berjalan.

Kemudian, buka terminal baru dan jalankan server Laravel:

```bash
php artisan serve
```

Jika berhasil, aplikasi dapat diakses melalui browser pada alamat:

```text
http://127.0.0.1:8000
```

**Catatan:** Kedua terminal (`npm run dev` dan `php artisan serve`) harus tetap berjalan selama pengembangan lokal.

---

## 🔑 Akun Default (Seeder)

Aplikasi Libby menyediakan akun default yang dapat digunakan untuk menguji fitur berdasarkan masing-masing hak akses.

| **Role Akun** | **Email** | **Password** | **Hak Akses Utama** |
|---|---|---|---|
| **Admin Toko** | `libbyadmin@gmail.com` | `admin123` | Dashboard, CRUD Buku, Manajemen Kategori, Manajemen Pesanan, Manajemen Pengguna, dan Live Chat Admin. |
| **Pelanggan (User)** | `adelia@gmail.com` | `adelia123` | Katalog Buku, Keranjang Belanja, Checkout, Riwayat Pesanan, Rating, Review, dan Live Chat. |
| **Pelanggan (User)** | `dhevia@gmail.com` | `piawp123` | Katalog Buku, Keranjang Belanja, Checkout, Riwayat Pesanan, Rating, Review, dan Live Chat. |

> **Catatan:** Akun default di atas dapat digunakan setelah proses database seeding berhasil dijalankan. Pengguna juga dapat membuat akun pelanggan baru melalui halaman **Register** pada aplikasi.

---

## 📸 Screenshots Aplikasi

Bagian ini digunakan untuk menampilkan dokumentasi visual dari tampilan dan fitur aplikasi Libby.

Tambahkan screenshot aplikasi ke dalam repository GitHub, misalnya dengan membuat folder `screenshots/`.

Contoh struktur folder:

```text
screenshots/
├── login.png
├── register.png
├── dashboard-user.png
├── katalog-buku.png
├── detail-buku.png
├── keranjang.png
├── checkout.png
├── riwayat-pesanan.png
├── live-chat-user.png
├── dashboard-admin.png
├── manajemen-buku.png
├── manajemen-kategori.png
├── manajemen-pesanan.png
└── live-chat-admin.png
```

Setelah screenshot diunggah, tampilkan gambar menggunakan Markdown:

```markdown
![Halaman Login](screenshots/Login.JPEG)

![Katalog Buku](screenshots/Katalog Buku.JPEG)

![Dashboard Admin](screenshots/ADMIN LIBBY/Dashboard.JPEG)
```

---

**Libby — Aplikasi Toko Buku Online**

Dikembangkan menggunakan Laravel dan MySQL untuk menyediakan pengalaman berbelanja buku secara online dengan fitur manajemen toko yang terintegrasi, aman, dan interaktif.
