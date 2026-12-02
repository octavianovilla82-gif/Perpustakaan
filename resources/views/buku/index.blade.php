@extends('layouts.app')
@section('title', 'Buku')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Buku</h4>
    <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul / penulis">
        <button class="btn btn-outline-secondary" type="submit">Cari</button>
    </div>
</form>
<div class="card"><div class="table-responsive">
<table class="table table-striped mb-0">
    <thead><tr><th>#</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Tahun</th><th>Stok</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $items->firstItem() + $loop->index }}</td>
            <td>{{ $item->judul }}</td>
            <td>{{ $item->penulis }}</td>
            <td>{{ $item->kategori->nama }}</td>
            <td>{{ $item->tahun_terbit }}</td>
            <td>{{ $item->stok }}</td>
            <td class="text-nowrap">
                <a href="{{ route('buku.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                @can('hapus-data')
                <form action="{{ route('buku.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                </form>
                @endcan
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
