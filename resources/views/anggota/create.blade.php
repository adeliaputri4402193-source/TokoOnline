@extends('layouts.app')

@section('title', 'Tambah Data')

@section('content')

<h2>Tambah Anggota</h2>

<form method="POST" action="{{ route('anggota.store') }}">
    @csrf

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control">
    </div>

    <div class="mb-3">
        <label>HP</label>
        <input type="text" name="hp" class="form-control">
    </div>

    <button class="btn btn-primary">Simpan</button>
</form>

@endsection
