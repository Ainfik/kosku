<?php

namespace App\Http\Controllers;

use App\Models\Penyewa;
use Illuminate\Http\Request;

class PenyewaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $penyewas = \App\Models\Penyewa::with('kamar')->latest()->get();
    return view('penyewa.index', compact('penyewas'));
}

public function create()
{
    $kamars = \App\Models\Kamar::whereDoesntHave('penyewa')->get();
    return view('penyewa.create', compact('kamars'));
}

public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'no_hp' => 'required|string|max:20',
        'pekerjaan' => 'nullable|string',
        'kamar_id' => 'required|exists:kamars,id',
        'tanggal_masuk' => 'required|date',
    ]);

    Penyewa::create($request->all());

    return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil ditambahkan.');
}

public function update(Request $request, Penyewa $penyewa)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'no_hp' => 'required|string|max:20',
        'pekerjaan' => 'nullable|string',
        'kamar_id' => 'required|exists:kamars,id',
        'tanggal_masuk' => 'required|date',
    ]);

    $penyewa->update($request->all());

    return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil diperbarui.');
}

public function edit(\App\Models\Penyewa $penyewa)
{
    $kamars = \App\Models\Kamar::all();
    return view('penyewa.edit', compact('penyewa', 'kamars'));
}

public function destroy(\App\Models\Penyewa $penyewa)
{
    $penyewa->delete();

    return redirect()->route('penyewa.index')->with('success', 'Data penyewa dihapus.');
}
}
