<?php

namespace App\Http\Controllers;

use App\Models\M_Kategori;
use App\Models\M_ProfilUmkm;

class C_Billboard extends Controller
{
    public function index()
    {
        $categories = M_Kategori::orderBy('id')->pluck('name');

        $profiles = M_ProfilUmkm::with('owner')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('category');

        return view('billboard.V_index', compact('categories', 'profiles'));
    }

    public function show($id)
    {
        $profile = M_ProfilUmkm::with('owner')->findOrFail($id);

        return view('billboard.V_detail', compact('profile'));
    }
}
