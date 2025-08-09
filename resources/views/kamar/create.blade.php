@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#001BB7] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-lg bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-2xl text-center font-bold mb-6 text-[#001BB7]">Tambah Kamar</h2>

        <form action="{{ route('kamar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[#001BB7] font-medium mb-2">Nama</label>
                <input type="text" name="nama" 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       required>
            </div>

            <div>
                <label class="block text-[#001BB7] font-medium mb-2">Harga</label>
                <input type="number" name="harga" 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       required>
            </div>

            <div>
                <label class="block text-[#001BB7] font-medium mb-2">Fasilitas</label>
                <textarea name="fasilitas" rows="3" 
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div>
                <label class="block text-[#001BB7] font-medium mb-2">Gambar</label>
                <input type="file" name="gambar" 
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="pt-4">
                <button type="submit" 
                        class="w-full bg-[#001BB7] text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection