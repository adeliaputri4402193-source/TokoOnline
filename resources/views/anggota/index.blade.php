@extends('layouts.app')

@section('title', 'Data Anggota')

@section('content')

<h2>Data Anggota</h2>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>HP</th>
        </tr>
    </thead>
    <tbody>
        @foreach($index as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->hp }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
