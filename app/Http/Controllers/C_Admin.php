<?php

namespace App\Http\Controllers;

use App\Models\M_InvestorInterest;
use App\Models\M_UmkmProfile;
use App\Models\M_User;
use Illuminate\Http\Request;

class C_Admin extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => M_User::count(),
            'total_umkm_users' => M_User::where('role', 'umkm')->count(),
            'total_investor_users' => M_User::where('role', 'investor')->count(),
            'total_billboards' => M_UmkmProfile::count(),
            'total_interests' => M_InvestorInterest::count(),
            'pending_interests' => M_InvestorInterest::where('status', 'interested')->count(),
        ];

        $users = M_User::orderBy('created_at', 'desc')->get();
        $billboards = M_UmkmProfile::with('owner')->orderBy('created_at', 'desc')->get();
        $interests = M_InvestorInterest::with(['investor', 'umkm'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.V_dashboard', compact('stats', 'users', 'billboards', 'interests'));
    }

    public function deleteUser($id)
    {
        $user = M_User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function deleteUmkm($id)
    {
        $profile = M_UmkmProfile::findOrFail($id);
        $profile->delete();

        return back()->with('success', 'Postingan billboard berhasil dihapus.');
    }

    public function updateInterestStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:interested,connected,rejected',
        ]);

        $interest = M_InvestorInterest::findOrFail($id);
        $interest->update(['status' => $validated['status']]);

        $label = $validated['status'] === 'connected' ? 'diterima' : ($validated['status'] === 'rejected' ? 'ditolak' : 'ditandai menunggu');

        return back()->with('success', "Ajuan kerja sama berhasil {$label}.");
    }
}
