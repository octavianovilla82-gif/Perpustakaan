@extends('layouts.app')
@section('title', 'Tambah Buku')
@section('content')
<h4 class="mb-3">Tambah Buku</h4>
@include('buku._form', ['action' => route('buku.store'), 'item' => null, 'method' => null])
@endsection
