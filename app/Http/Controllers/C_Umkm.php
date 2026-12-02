<?php

namespace App\Http\Controllers;

use App\Http\Requests\R_StoreUmkm;
use App\Http\Requests\R_UpdateUmkm;
use App\Models\M_InvestorInterest;
use App\Models\M_UmkmProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class C_Umkm extends Controller
{
    public function dashboard()
    {
        $profiles = M_UmkmProfile::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $interests = M_InvestorInterest::with(['investor', 'umkm'])
            ->whereHas('umkm', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('umkm.V_dashboard', compact('profiles', 'interests'));
    }

    public function create()
    {
        $categories = ['Makanan', 'Jasa', 'Fashion', 'Teknologi', 'Retail', 'Kesehatan', 'Pendidikan', 'Lainnya'];

        return view('umkm.V_create', compact('categories'));
    }

    public function store(R_StoreUmkm $request)
    {
        $data = $request->only(['umkm_name', 'category', 'location', 'description', 'contact_info']);
        $data['user_id'] = Auth::id();
        $data['status'] = 'active';

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('umkm_images', 'public');
        }

        M_UmkmProfile::create($data);

        return redirect()->route('umkm.dashboard')->with('success', 'Billboard berhasil dibuat.');
    }

    public function edit($id)
    {
        $profile = M_UmkmProfile::where('user_id', Auth::id())->findOrFail($id);
        $categories = ['Makanan', 'Jasa', 'Fashion', 'Teknologi', 'Retail', 'Kesehatan', 'Pendidikan', 'Lainnya'];

        return view('umkm.V_edit', compact('profile', 'categories'));
    }

    public function update(R_UpdateUmkm $request, $id)
    {
        $profile = M_UmkmProfile::where('user_id', Auth::id())->findOrFail($id);

        $data = $request->only(['umkm_name', 'category', 'location', 'description', 'contact_info']);

        if ($request->hasFile('image')) {
            if ($profile->image_path && Storage::disk('public')->exists($profile->image_path)) {
                Storage::disk('public')->delete($profile->image_path);
            }
            $data['image_path'] = $request->file('image')->store('umkm_images', 'public');
        }

        $profile->update($data);

        return redirect()->route('umkm.dashboard')->with('success', 'Billboard berhasil diperbarui.');
    }

    public function updateInterestStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:interested,connected,rejected',
        ]);

        $interest = M_InvestorInterest::whereHas('umkm', function ($query) {
            $query->where('user_id', Auth::id());
        })->findOrFail($id);

        $interest->update(['status' => $validated['status']]);

        $label = $validated['status'] === 'connected' ? 'diterima' : ($validated['status'] === 'rejected' ? 'ditolak' : 'ditandai menunggu');

        return back()->with('success', "Ajuan kerja sama berhasil {$label}.");
    }
}
