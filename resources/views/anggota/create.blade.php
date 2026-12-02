@extends('layouts.app')
@section('title', 'Tambah Anggota')
@section('content')
<h4 class="mb-3">Tambah Anggota</h4>
@include('anggota._form', ['action' => route('anggota.store'), 'item' => null, 'method' => null])
@endsection
