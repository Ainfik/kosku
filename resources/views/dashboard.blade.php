@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="bg-[#001BB7] min-h-screen py-10">
    <div class="text-center">
        <h1 class="text-3xl font-bold text-white">Dashboard KosKu</h1>
    </div>

    <div class="flex justify-center mt-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl w-full">
            <!-- Card Ringkasan -->
            <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:bg-[#FF8040] text-white">
                <h2 class="text-xl font-semibold text-gray-800">Total Kamar</h2>
                <p class="text-3xl font-bold text-blue-900">{{ $totalKamar }}</p>
            </div>

            <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:bg-[#FF8040] text-white">
                <h2 class="text-xl font-semibold text-gray-800">User Aktif</h2>
                <p class="text-3xl font-bold text-green-600">{{ $totalUser }}</p>
            </div>
        </div>
    </div>

    <div class="mt-8 text-center">
        <a href="{{ route('kamar.index') }}" 
           class="bg-blue-600 text-white px-6 py-3 rounded-lg shadow hover:bg-blue-700 transition">
            Kelola Kamar
        </a>
    </div>
</div>
@endsection