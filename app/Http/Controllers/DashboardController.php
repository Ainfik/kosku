<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKamar = Kamar::count();
        $totalUser  = User::count();

        // Ambil semua kamar (urut terbaru dulu)
        $semuaKamar = Kamar::orderBy('created_at', 'desc')->get();

        return view('dashboard.index', compact('totalKamar', 'totalUser', 'semuaKamar'));
    }
}
