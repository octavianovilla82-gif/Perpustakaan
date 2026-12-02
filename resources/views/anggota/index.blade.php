@extends('layouts.app')
@section('title', 'Anggota')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Anggota</h4>
    <a href="{{ route('anggota.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<div class="card"><div class="table-responsive">
<table class="table table-striped mb-0">
    <thead><tr><th>#</th><th>No. Anggota</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $items->firstItem() + $loop->index }}</td>
            <td>{{ $item->nomor_anggota }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->telepon }}</td>
            <td class="text-nowrap">
                <a href="{{ route('anggota.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                @can('hapus-data')
                <form action="{{ route('anggota.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus anggota ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                </form>
                @endcan
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
