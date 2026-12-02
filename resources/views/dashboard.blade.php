@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h4 class="mb-3">Dashboard</h4>
<div class="row g-3 mb-4">
    @foreach ([['Kategori', $jumlahKategori, 'primary'], ['Buku', $jumlahBuku, 'success'], ['Anggota', $jumlahAnggota, 'info'], ['Sedang Dipinjam', $sedangDipinjam, 'warning'], ['Terlambat', $terlambat, 'danger']] as [$label, $angka, $warna])
        <div class="col-6 col-md">
            <div class="card border-{{ $warna }}">
                <div class="card-body text-center">
                    <div class="fs-2 fw-bold">{{ $angka }}</div>
                    <div class="text-muted">{{ $label }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header">Peminjaman Terbaru</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($terbaru as $p)
                <tr>
                    <td>{{ $p->anggota->nama }}</td>
                    <td>{{ $p->buku->judul }}</td>
                    <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($p->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Belum ada peminjaman.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
