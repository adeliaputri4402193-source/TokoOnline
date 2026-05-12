@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <p>Selamat datang, {{ auth()->user()->nama }}</p>
@endsection
