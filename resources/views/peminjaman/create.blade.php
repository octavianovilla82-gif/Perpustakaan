@extends('layouts.app')
@section('title', 'Catat Peminjaman')
@section('content')
<h4 class="mb-3">Catat Peminjaman</h4>
<form method="POST" action="{{ route('peminjaman.store') }}">
    @csrf
    <x-select name="anggota_id" label="Anggota" :options="$anggota" />
    <x-select name="buku_id" label="Buku (stok tersedia)" :options="$buku" />
    <div class="row">
        <div class="col-md-6"><x-field name="tanggal_pinjam" label="Tanggal Pinjam" type="date" :value="now()->format('Y-m-d')" /></div>
        <div class="col-md-6"><x-field name="tanggal_jatuh_tempo" label="Jatuh Tempo" type="date" :value="now()->addDays(7)->format('Y-m-d')" /></div>
    </div>
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
