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

        if ($profile->status !== 'active') {
            $user = auth()->user();
            $canView = $user && ($user->role === 'admin' || $user->id === $profile->user_id);

            if (!$canView) {
                abort(404);
            }
        }

        return view('billboard.V_detail', compact('profile'));
    }
}
