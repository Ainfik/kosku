<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $totalKamar = Kamar::count();
        $totalUser = User::count();

        return view('dashboard', compact('totalKamar', 'totalUser'));
    }
}