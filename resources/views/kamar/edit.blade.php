@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#001BB7] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-lg bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-2xl text-center font-bold mb-6 text-[#001BB7]">Edit Kamar</h2>

        <form action="{{ route('kamar.update', $kamar->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Nama Kamar -->
            <div>
                <label class="block text-[#001BB7] font-medium mb-2">Nama Kamar</label>
                <input type="text" name="nama_kamar" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    value="{{ old('nama_kamar', $kamar->nama_kamar) }}" required>
            </div>

            <!-- Harga -->
            <div>
                <label class="block text-[#001BB7] font-medium mb-2">Harga</label>
                <input type="number" name="harga" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                    value="{{ old('harga', $kamar->harga) }}" required>
            </div>

            <!-- Fasilitas -->
            <div>
                <label class="block text-[#001BB7] font-medium mb-2">Fasilitas</label>
                <textarea name="fasilitas" rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
            </div>

            <!-- Gambar -->
            <div>
                <label class="block text-[#001BB7] font-medium mb-2">Gambar</label>
                @if($kamar->gambar)
                    <img src="{{ asset('storage/'.$kamar->gambar) }}" class="mb-3 w-32 h-24 object-cover rounded-lg shadow">
                @endif
                <input type="file" name="gambar" 
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('kamar.index') }}" 
                    class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition">
                    Batal
                </a>
                <button type="submit" 
                    class="px-4 py-2 bg-[#001BB7] hover:bg-blue-700 text-white rounded-lg transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection