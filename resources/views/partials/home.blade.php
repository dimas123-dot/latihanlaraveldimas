@extends('layouts.main')
@section('title', 'Halaman Utama Website')
@section('content')
    <h1>Selamat Datang di Website Tutorial Laravel</h1>
    <p>Ini adalah halaman utama dari blade template (home.blade.php)</p>
    <p>Halo, {{ $nama }}</p>
@endsection