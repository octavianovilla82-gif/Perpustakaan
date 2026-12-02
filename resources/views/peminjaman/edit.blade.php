@extends('layouts.app')
@section('title', 'Edit Peminjaman')
@section('content')
<h4 class="mb-3">Edit Peminjaman</h4>
<p class="text-muted">{{ $item->anggota->nama }} meminjam <strong>{{ $item->buku->judul }}</strong> pada {{ $item->tanggal_pinjam->format('d/m/Y') }}</p>
<form method="POST" action="{{ route('peminjaman.update', $item) }}">
    @csrf
    @method('PUT')
    <x-field name="tanggal_jatuh_tempo" label="Jatuh Tempo" type="date" :value="$item->tanggal_jatuh_tempo->format('Y-m-d')" />
    <x-select name="status" label="Status" :options="['dipinjam' => 'Dipinjam', 'dikembalikan' => 'Dikembalikan']" :selected="$item->status" />
    <x-field name="tanggal_kembali" label="Tanggal Kembali (isi jika dikembalikan)" type="date" :value="$item->tanggal_kembali?->format('Y-m-d')" />
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
