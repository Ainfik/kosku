@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Tambah Penyewa</h2>

<form method="POST" action="{{ route('penyewa.store') }}" class="space-y-4">
    @csrf
    <input type="text" name="nama" placeholder="Nama" class="w-full border p-2 rounded" required>
    <input type="text" name="no_hp" placeholder="Nomor HP" class="w-full border p-2 rounded" required>

    <select name="kamar_id" class="w-full border p-2 rounded" required>
        <option value="">-- Pilih Kamar --</option>
        @foreach($kamars as $kamar)
            <option value="{{ $kamar->id }}">{{ $kamar->nama_kamar }}</option>
        @endforeach
    </select>

    <input type="date" name="tanggal_masuk" class="w-full border p-2 rounded" required>

    <button class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
</form>
@endsection