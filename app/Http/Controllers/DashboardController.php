<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'jumlahKategori' => Kategori::count(),
            'jumlahBuku' => Buku::count(),
            'jumlahAnggota' => Anggota::count(),
            'sedangDipinjam' => Peminjaman::where('status', 'dipinjam')->count(),
            'terlambat' => Peminjaman::where('status', 'dipinjam')->whereDate('tanggal_jatuh_tempo', '<', now())->count(),
            'terbaru' => Peminjaman::with(['anggota', 'buku'])->latest()->take(5)->get(),
        ]);
    }
}
