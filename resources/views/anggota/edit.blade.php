@extends('layouts.app')
@section('title', 'Edit Anggota')
@section('content')
<h4 class="mb-3">Edit Anggota</h4>
@include('anggota._form', ['action' => route('anggota.update', $item), 'method' => 'PUT'])
@endsection
