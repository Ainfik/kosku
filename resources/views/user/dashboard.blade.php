@extends('layouts.main')

@section('content')
    <h2 class="text-xl font-semibold mb-4">Dashboard Pengguna</h2>
    <p>Hai {{ auth()->user()->name }}! Lihat kamar kost yang tersedia di sini.</p>
@endsection
