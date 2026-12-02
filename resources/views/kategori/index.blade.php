@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Kategori</h4>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<div class="card"><div class="table-responsive">
<table class="table table-striped mb-0">
    <thead><tr><th>#</th><th>Nama</th><th>Deskripsi</th><th>Jumlah Buku</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $items->firstItem() + $loop->index }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->deskripsi }}</td>
            <td>{{ $item->buku_count }}</td>
            <td class="text-nowrap">
                <a href="{{ route('kategori.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                @can('hapus-data')
                <form action="{{ route('kategori.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                </form>
                @endcan
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
