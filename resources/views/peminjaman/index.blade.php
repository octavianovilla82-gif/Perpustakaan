@extends('layouts.app')
@section('title', 'Peminjaman')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Peminjaman</h4>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Catat Peminjaman</a>
</div>
<div class="card"><div class="table-responsive">
<table class="table table-striped mb-0">
    <thead><tr><th>#</th><th>Anggota</th><th>Buku</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Kembali</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $items->firstItem() + $loop->index }}</td>
            <td>{{ $item->anggota->nama }}</td>
            <td>{{ $item->buku->judul }}</td>
            <td>{{ $item->tanggal_pinjam->format('d/m/Y') }}</td>
            <td>{{ $item->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
            <td>{{ $item->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
            <td>
                @if ($item->status === 'dikembalikan')
                    <span class="badge bg-success">Dikembalikan</span>
                @elseif ($item->tanggal_jatuh_tempo->isPast())
                    <span class="badge bg-danger">Terlambat</span>
                @else
                    <span class="badge bg-warning text-dark">Dipinjam</span>
                @endif
            </td>
            <td class="text-nowrap">
                <a href="{{ route('peminjaman.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                @can('hapus-data')
                <form action="{{ route('peminjaman.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                </form>
                @endcan
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
