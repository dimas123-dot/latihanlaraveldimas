@extends('layouts.main')
@section('title', 'Layanan Kami')
@section('content')
    <h1>Layanan Kami</h1>
    <ul>
        @foreach ($layanan as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
@endsection