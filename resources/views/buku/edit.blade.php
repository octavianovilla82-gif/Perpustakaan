@extends('layouts.app')
@section('title', 'Edit Buku')
@section('content')
<h4 class="mb-3">Edit Buku</h4>
@include('buku._form', ['action' => route('buku.update', $item), 'method' => 'PUT'])
@endsection
