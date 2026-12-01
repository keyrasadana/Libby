📚 Libby — Aplikasi Toko Buku Online
Aplikasi web manajemen toko buku berbasis Laravel & MySQL dengan pemisahan hak akses antara Pelanggan (User) dan Admin Toko. Dilengkapi dengan manajemen katalog buku & kategori, keranjang belanja, sistem pemesanan, live chat, serta fitur ulasan (review) dan rating buku.

✨ Fitur Utama
👤 Pelanggan (User)
- Autentikasi: Registrasi dan Login untuk membuat akun baru.
- Katalog Buku: Melihat daftar buku, detail buku, dan filter berdasarkan kategori.
- Keranjang Belanja (Cart): Menambahkan buku ke keranjang sebelum melakukan pemesanan.
- Transaksi & Pesanan: Melakukan checkout dan melihat riwayat pesanan.
- Ulasan & Rating: Memberikan review dan rating pada buku yang sudah dibeli/dibaca.
- Live Chat: Konsultasi dan tanya jawab langsung dengan Admin Toko.
- Profil Pengguna: Mengubah data profil (ProfileUpdateRequest).

🛠️ Admin Toko (Admin)
- Dashboard Analitik: Ringkasan statistik toko.
- Manajemen Buku (CRUD): Tambah, ubah, dan hapus data buku beserta kategorinya.
- Manajemen Kategori: Mengelola kategori buku.
- Manajemen Pesanan: Melihat dan memproses pesanan dari pelanggan.
- Manajemen Pengguna: Melihat daftar user yang terdaftar.
- Live Chat Admin: Membalas pesan dari pelanggan.

🚀 Cara Instalasi & Menjalankan Project
1. Clone repository & masuk ke direktori project
git clone https://github.com/username-kamu/libby.git
cd libby

2. Install dependensi PHP & JavaScript
composer install
npm install

3. Salin file .env dan generate application key
cp .env.example .env
php artisan key:generate

4. Konfigurasi database
Buka file .env dan sesuaikan konfigurasi database (MySQL) kamu:

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=libby
DB_USERNAME=root
DB_PASSWORD=

5. Jalankan migrasi & seeder database
php artisan migrate --seed

6. Jalankan server aplikasi
php artisan serve
Aplikasi dapat diakses di http://127.0.0.1:8000

🔑 Akun Default (Seeder)
Gunakan akun berikut untuk mencoba aplikasi:

Role	Email	Password
Admin Toko	libbyadmin@gmail.com	admin123
Pelanggan (User)	adelia@gmail.com	adelia123
                    dhevia@gmail.com    piawp123
(Catatan: Pengguna lain juga bisa mendaftar melalui halaman Register).

🛠️ Teknologi yang Digunakan
- Framework: Laravel (PHP)
- Database: MySQL
- Frontend: Blade Templating, CSS, JavaScript
- Real-time: Laravel Echo / Pusher (Berdasarkan file echo.js dan channels.php)

Dibuat untuk keperluan pengembangan aplikasi web toko buku.

