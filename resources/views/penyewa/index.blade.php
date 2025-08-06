@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Daftar Penyewa</h2>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
@endif

<a href="{{ route('penyewa.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">+ Tambah Penyewa</a>

<table class="w-full table-auto bg-white shadow rounded">
    <thead>
        <tr class="bg-gray-100">
            <th class="p-3 text-left">Nama</th>
            <th class="p-3 text-left">No HP</th>
            <th class="p-3 text-left">Kamar</th>
            <th class="p-3 text-left">Tanggal Masuk</th>
            <th class="p-3 text-left">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($penyewas as $p)
        <tr class="border-t">
            <td class="p-3">{{ $p->nama }}</td>
            <td class="p-3">{{ $p->no_hp }}</td>
            <td class="p-3">{{ $p->kamar->nama_kamar ?? '-' }}</td>
            <td class="p-3">{{ $p->tanggal_masuk }}</td>
            <td class="p-3 flex gap-2">
                <a href="{{ route('penyewa.edit', $p) }}" class="text-blue-600 hover:underline">Edit</a>
                <form method="POST" action="{{ route('penyewa.destroy', $p) }}">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:underline" onclick="return confirm('Hapus penyewa ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection