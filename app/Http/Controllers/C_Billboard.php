<?php

namespace App\Http\Controllers;

use App\Models\M_BillboardCategory;
use App\Models\M_UmkmProfile;
use Illuminate\Http\Request;

class C_Billboard extends Controller
{
    public function index()
    {
        $categories = M_BillboardCategory::orderBy('id')->pluck('name');

        $profiles = M_UmkmProfile::with('owner')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('category');

        return view('billboard.V_index', compact('categories', 'profiles'));
    }

    public function detail($id)
    {
        $profile = M_UmkmProfile::with('owner')->findOrFail($id);

        return view('billboard.V_detail', compact('profile'));
    }
}
