<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo (ganti password jika dipakai di luar pengembangan)
        User::create(['name' => 'Admin Perpustakaan', 'email' => 'admin@perpus.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Petugas Perpustakaan', 'email' => 'petugas@perpus.test', 'password' => 'password', 'role' => 'petugas']);

        $fiksi = Kategori::create(['nama' => 'Fiksi', 'deskripsi' => 'Novel dan cerita fiksi']);
        $teknologi = Kategori::create(['nama' => 'Teknologi', 'deskripsi' => 'Buku komputer dan pemrograman']);
        $sains = Kategori::create(['nama' => 'Sains', 'deskripsi' => 'Ilmu pengetahuan alam']);

        Buku::create(['kategori_id' => $fiksi->id, 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'tahun_terbit' => 2005, 'isbn' => '9789793062792', 'stok' => 5]);
        Buku::create(['kategori_id' => $teknologi->id, 'judul' => 'Belajar Laravel', 'penulis' => 'Budi Raharjo', 'penerbit' => 'Informatika', 'tahun_terbit' => 2022, 'isbn' => '9786026231111', 'stok' => 3]);
        Buku::create(['kategori_id' => $sains->id, 'judul' => 'Sejarah Singkat Waktu', 'penulis' => 'Stephen Hawking', 'penerbit' => 'Gramedia', 'tahun_terbit' => 2018, 'isbn' => '9786020330000', 'stok' => 2]);

        Anggota::create(['nomor_anggota' => 'A-0001', 'nama' => 'Siti Aminah', 'email' => 'siti@example.com', 'telepon' => '081234567890', 'alamat' => 'Bandung']);
        Anggota::create(['nomor_anggota' => 'A-0002', 'nama' => 'Rudi Hartono', 'email' => 'rudi@example.com', 'telepon' => '082345678901', 'alamat' => 'Cimahi']);
    }
}
