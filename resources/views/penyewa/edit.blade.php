@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Edit Penyewa</h2>

<form method="POST" action="{{ route('penyewa.update', $penyewa) }}" class="space-y-4">
    @csrf
    @method('PUT')
    <input type="text" name="nama" value="{{ $penyewa->nama }}" class="w-full border p-2 rounded" required>
    <input type="text" name="no_hp" value="{{ $penyewa->no_hp }}" class="w-full border p-2 rounded" required>

    <select name="kamar_id" class="w-full border p-2 rounded" required>
        @foreach($kamars as $kamar)
            <option value="{{ $kamar->id }}" {{ $penyewa->kamar_id == $kamar->id ? 'selected' : '' }}>
                {{ $kamar->nama_kamar }}
            </option>
        @endforeach
    </select>

    <input type="date" name="tanggal_masuk" value="{{ $penyewa->tanggal_masuk }}" class="w-full border p-2 rounded" required>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection