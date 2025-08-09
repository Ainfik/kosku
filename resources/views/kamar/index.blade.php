@extends('layouts.app')

@section('content')
<div class="bg-[#001BB7] min-h-screen">
<div class="container mx-auto pt-6 px-4">
    <!-- Baris Tombol + Pencarian -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <!-- Form Pencarian -->
        <form method="GET" action="{{ route('kamar.index') }}" class="flex items-center gap-2 w-full md:w-1/3">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari kamar..." 
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Cari
            </button>
        </form>

        <!-- Tombol Tambah Kamar -->
        <a href="{{ route('kamar.create') }}" 
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Kamar
        </a>
    </div>

    <!-- Daftar Kamar -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($kamars as $kamar)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="relative">
                <img src="{{ $kamar->gambar ? asset('storage/'.$kamar->gambar) : 'https://via.placeholder.com/600x400' }}" 
                     alt="{{ $kamar->nama }}" class="w-full h-40 object-cover">
                <span class="absolute top-2 right-2 px-3 py-1 text-xs font-bold text-white rounded-full 
                    {{ $kamar->status === 'Tersedia' ? 'bg-green-500' : 'bg-red-500' }}">
                    {{ $kamar->status }}
                </span>
            </div>
            <div class="p-4">
                <p class="text-gray-500 text-sm mb-1">
                    {{ $kamar->nama_kamar }}
                </p>

                <div class="flex flex-wrap gap-2 my-2">
                    @foreach(explode(',', $kamar->fasilitas) as $fasilitas)
                        <span class="bg-gray-200 text-xs px-2 py-1 rounded">{{ trim($fasilitas) }}</span>
                    @endforeach
                </div>

                <p class="font-bold text-lg text-gray-800">
                    Rp {{ number_format($kamar->harga, 0, ',', '.') }} <span class="text-sm text-gray-500">/bulan</span>
                </p>

                <!-- Tombol Edit & Hapus -->
                <div class="flex justify-end gap-4 mt-4">
                    <a href="{{ route('kamar.edit', $kamar->id) }}" class="text-blue-500 hover:text-blue-700 text-xl">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('kamar.destroy', $kamar->id) }}" method="POST" 
                          onsubmit="return confirm('Hapus kamar ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700 text-xl">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-500">Tidak ada data kamar.</p>
        @endforelse
    </div>
</div>
</div>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection