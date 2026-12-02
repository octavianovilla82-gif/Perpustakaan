@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">Daftar Petugas</h4>
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <x-field name="name" label="Nama" />
                    <x-field name="email" label="Email" type="email" />
                    <x-field name="password" label="Password (min. 8 karakter)" type="password" />
                    <x-field name="password_confirmation" label="Konfirmasi Password" type="password" />
                    <button class="btn btn-primary w-100" type="submit">Daftar</button>
                </form>
                <p class="mt-3 mb-0 text-center">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
