# Sistem Informasi Perpustakaan Sederhana

Project UAS Pemrograman Web Framework (SYS61645), S1 Sistem Informasi, Universitas Singaperbangsa Karawang.

## Deskripsi Aplikasi

Aplikasi web internal yang digunakan **admin** dan **petugas** perpustakaan untuk mengelola data kategori, buku, dan anggota, serta mencatat transaksi peminjaman dan pengembalian buku. Pembaca tidak memiliki akun; peminjaman dicatat langsung oleh petugas.

## Fitur

- Login, logout, dan protected page (middleware `auth`)
- Hak akses admin dan petugas (middleware `role` dan Gate)
- Dashboard: jumlah judul buku, total stok, jumlah anggota, jumlah pinjaman aktif
- Manajemen user (admin): lihat, tambah, ubah, hapus, tentukan role
- Manajemen kategori (admin: CRUD, petugas: lihat saja)
- Manajemen buku: CRUD, detail, pilih kategori, pencarian, filter kategori, pagination
- Manajemen anggota: CRUD, detail beserta riwayat peminjaman, nomor anggota otomatis
- Peminjaman: mencatat petugas, anggota, tanggal pinjam, due date 7 hari, detail buku dan jumlah, stok otomatis berkurang
- Pengembalian: mencatat tanggal kembali, status `returned`, stok otomatis bertambah
- Validasi pada seluruh form

## Hak Akses

| Modul | Admin | Petugas |
|-------|-------|---------|
| User | CRUD | Tidak ada akses |
| Kategori | CRUD | Lihat saja |
| Buku | CRUD | CRUD |
| Anggota | CRUD | CRUD |
| Peminjaman | Ya | Ya |
| Dashboard | Ya | Ya |

## Teknologi

- PHP [isi hasil `php -v`]
- Laravel [isi hasil `php artisan --version`]
- MySQL
- Composer
- HTML, Tailwind CSS (CDN), dan Blade

## Persyaratan Sistem

PHP, Composer, MySQL (XAMPP/Laragon), dan Git.

## Instalasi

```bash
git clone https://github.com/amiliyyah/perpustakaan.git
cd perpustakaan
composer install
cp .env.example .env
php artisan key:generate
```

Buat database `perpustakaan` di MySQL, lalu sesuaikan `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi dan seeder, lalu server:

```bash
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000

## Akun Demo

Akun ini khusus untuk demonstrasi.

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@perpus.test | password |
| Petugas | petugas@perpus.test | password |

## Struktur Database

Tabel: `users`, `categories`, `books`, `members`, `borrowings`, `borrowing_details`.

- Category 1 : N Book
- User 1 : N Borrowing
- Member 1 : N Borrowing
- Borrowing 1 : N BorrowingDetail
- Book 1 : N BorrowingDetail

## Pembagian Modul

- Authentication, user management, middleware
- Kategori, buku, dashboard
- Anggota, peminjaman, dokumentasi