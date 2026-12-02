@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('content')
<h4 class="mb-3">Edit Kategori</h4>
@include('kategori._form', ['action' => route('kategori.update', $item), 'method' => 'PUT'])
@endsection
