<?php

namespace App\Http\Controllers;

use App\Models\M_InvestorInterest;
use App\Models\M_UmkmProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class C_Investor extends Controller
{
    public function connect(Request $request, $umkm_id)
    {
        $profile = M_UmkmProfile::where('status', 'active')->findOrFail($umkm_id);

        if ($profile->owner && $profile->owner->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengajukan kerja sama dengan bisnis Anda sendiri.');
        }

        $interest = M_InvestorInterest::create([
            'investor_id' => Auth::id(),
            'umkm_id' => $profile->id,
            'message' => $request->input('message'),
            'status' => 'interested',
        ]);

        return redirect()
            ->route('billboard.detail', $profile->id)
            ->with('success', "Ajukan kerja sama berhasil! Kontak UMKM ({$profile->umkm_name}): {$profile->contact_info}");
    }

    public function myInterests()
    {
        $interests = M_InvestorInterest::with('umkm')
            ->where('investor_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('investor.V_interests', compact('interests'));
    }
}
