# Sistem Perpustakaan (Laravel)

## Deskripsi
Aplikasi web pengelolaan perpustakaan sederhana: pencatatan buku, kategori, anggota, dan transaksi peminjaman/pengembalian. Dibuat sebagai Tugas Pengganti UTS.

## Fitur Utama
- Login, register, dan logout (autentikasi Laravel)
- CRUD **Kategori**, **Buku**, **Anggota**, **Peminjaman** (terhubung database)
- Relasi Eloquent: Kategori 1-N Buku, Anggota 1-N Peminjaman, Buku 1-N Peminjaman, User 1-N Peminjaman
- Stok buku otomatis berkurang saat dipinjam dan bertambah saat dikembalikan
- Validasi input pada semua form dan proteksi CSRF
- Authorization: hanya role `admin` yang boleh menghapus data (Gate `hapus-data`)
- Dashboard ringkasan, pencarian buku, pagination

## Teknologi
Laravel 11/12, PHP 8.2+, SQLite/MySQL, Blade, Bootstrap 5 (CDN), Eloquent ORM

## Cara Menjalankan
```bash
composer create-project laravel/laravel perpustakaan
cd perpustakaan
# salin isi folder overlay (app, database, resources, routes) ke dalam proyek, timpa file yang ada
php artisan migrate --seed
php artisan serve
```
Buka http://127.0.0.1:8000

Akun demo (dari seeder):
- Admin: `admin@perpus.test` / `password`
- Petugas: `petugas@perpus.test` / `password`

Catatan: file `.env` tidak diunggah ke GitHub. Salin dari `.env.example` lalu `php artisan key:generate` bila perlu.

## Anggota Kelompok
- (Nama 1) - (NIM 1) - (Kelas)
- (Nama 2) - (NIM 2) - (Kelas)
