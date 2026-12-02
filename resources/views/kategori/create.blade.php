@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('content')
<h4 class="mb-3">Tambah Kategori</h4>
@include('kategori._form', ['action' => route('kategori.store'), 'item' => null, 'method' => null])
@endsection
