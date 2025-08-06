<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');

    $kamars = Kamar::when($search, function ($query, $search) {
        return $query->where('nama_kamar', 'like', "%{$search}%")
             ->orWhere('alamat', 'like', "%{$search}%")
             ->orWhere('fasilitas', 'like', "%{$search}%");

    })->get();

    return view('kamar.index', compact('kamars', 'search'));
}

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kamar' => 'required|string',
            'harga' => 'required|numeric',
            'fasilitas' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('kamars', 'public');
        }

        Kamar::create([
            'nama_kamar' => $request->nama_kamar,
            'harga' => $request->harga,
            'fasilitas' => $request->fasilitas,
            'gambar' => $gambarPath
        ]);

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil ditambahkan');
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $request->validate([
            'nama_kamar' => 'required|string',
            'harga' => 'required|numeric',
            'fasilitas' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->only(['nama_kamar', 'harga', 'fasilitas']);

        if ($request->hasFile('gambar')) {
            if ($kamar->gambar) {
                Storage::disk('public')->delete($kamar->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('kamars', 'public');
        }

        $kamar->update($data);

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil diperbarui');
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->gambar) {
            Storage::disk('public')->delete($kamar->gambar);
        }
        $kamar->delete();
        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil dihapus');
    }
}