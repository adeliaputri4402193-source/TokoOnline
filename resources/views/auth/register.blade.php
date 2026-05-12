@extends('layouts.app')

@section('title', 'Daftar - Toko Online')

@section('content')
    <h1>Daftar Akun</h1>
    <p>Buat akun baru untuk mulai berbelanja di Toko Online.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <label for="name">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Kata Sandi</label>
        <input id="password" type="password" name="password" required>

        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>

        <button type="submit" class="btn">Daftar</button>
    </form>

    <div class="links">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk di sini</a>
    </div>
@endsection
