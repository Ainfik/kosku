@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="text-center">
    <h1 class="text-3xl font-bold text-blue-900">Dashboard KosKu</h1>
    <p class="text-gray-700 mt-2">Selamat datang, {{ Auth::user()->name }}</p>
</div>

<div class="flex justify-center mt-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl w-full">
        <!-- Card Ringkasan -->
        <div class="bg-white shadow rounded p-6 text-center">
            <h2 class="text-xl font-semibold">Total Kamar</h2>
            <p class="text-3xl font-bold text-blue-900">{{ $totalKamar }}</p>
        </div>

        <div class="bg-white shadow rounded p-6 text-center">
            <h2 class="text-xl font-semibold">User Aktif</h2>
            <p class="text-3xl font-bold text-green-600">{{ $totalUser }}</p>
        </div>
    </div>
</div>


<div class="mt-8 text-center">
    <a href="{{ route('kamar.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
        Kelola Kamar
    </a>
</div>
@endsection