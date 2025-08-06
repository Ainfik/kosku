@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Kamar</h2>

    <form action="{{ route('kamar.update', $kamar->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Kamar</label>
            <input type="text" name="nama_kamar" class="form-control" value="{{ old('nama_kamar', $kamar->nama_kamar) }}" required>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ old('harga', $kamar->harga) }}" required>
        </div>
        <div class="mb-3">
            <label>Fasilitas</label>
            <textarea name="fasilitas" class="form-control">{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
        </div>
        <div class="mb-3">
            <label>Gambar</label><br>
            @if($kamar->gambar)
                <img src="{{ asset('storage/'.$kamar->gambar) }}" width="100" class="mb-2"><br>
            @endif
            <input type="file" name="gambar" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection