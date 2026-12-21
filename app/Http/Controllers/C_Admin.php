<?php

namespace App\Http\Controllers;

use App\Models\M_BillboardCategory;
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
            'pending_interests' => M_InvestorInterest::where('status', 'pending')->count(),
            'on_progress_interests' => M_InvestorInterest::where('status', 'on_progress')->count(),
            'completed_interests' => M_InvestorInterest::where('status', 'completed')->count(),
        ];

        $recentCooperations = M_InvestorInterest::with(['investor', 'umkm'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.V_dashboard', compact('stats', 'recentCooperations'));
    }

    public function investorUsers()
    {
        $users = M_User::where('role', 'investor')
            ->withCount('investorInterests')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.V_users_investor', compact('users'));
    }

    public function umkmUsers()
    {
        $users = M_User::where('role', 'umkm')
            ->withCount('umkmProfiles')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.V_users_umkm', compact('users'));
    }

    public function billboards()
    {
        $billboards = M_UmkmProfile::with('owner')
            ->withCount('interests')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.V_billboards', compact('billboards'));
    }

    public function categories()
    {
        $categories = M_BillboardCategory::orderBy('name')->get();

        foreach ($categories as $category) {
            $category->usage_count = M_UmkmProfile::where('category', $category->name)->count();
        }

        return view('admin.V_categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:billboard_categories,name',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori tersebut sudah ada.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $name = trim($validated['name']);

        if ($name === '') {
            return back()->withInput()->with('error', 'Nama kategori wajib diisi.');
        }

        if (M_BillboardCategory::whereRaw('LOWER(name) = ?', [strtolower($name)])->exists()) {
            return back()->withInput()->with('error', 'Kategori tersebut sudah ada.');
        }

        M_BillboardCategory::create(['name' => $name]);

        return back()->with('success', "Kategori \"{$name}\" berhasil ditambahkan.");
    }

    public function deleteCategory($id)
    {
        $category = M_BillboardCategory::findOrFail($id);

        $usage = M_UmkmProfile::where('category', $category->name)->count();

        if ($usage > 0) {
            return back()->with('error', "Kategori \"{$category->name}\" masih digunakan oleh {$usage} billboard dan tidak dapat dihapus.");
        }

        $name = $category->name;
        $category->delete();

        return back()->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }

    public function cooperations()
    {
        $cooperations = M_InvestorInterest::with(['investor', 'umkm'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.V_cooperations', compact('cooperations'));
    }

    public function reportInvestor()
    {
        $users = M_User::where('role', 'investor')
            ->withCount([
                'investorInterests',
                'investorInterests as pending_count' => fn ($q) => $q->where('status', 'pending'),
                'investorInterests as on_progress_count' => fn ($q) => $q->where('status', 'on_progress'),
                'investorInterests as completed_count' => fn ($q) => $q->where('status', 'completed'),
                'investorInterests as rejected_count' => fn ($q) => $q->where('status', 'rejected'),
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.V_report_investor', compact('users'));
    }

    public function reportUmkm()
    {
        $users = M_User::where('role', 'umkm')
            ->withCount('umkmProfiles')
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($users as $user) {
            $user->total_interests = M_InvestorInterest::whereHas('umkm', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
        }

        return view('admin.V_report_umkm', compact('users'));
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
}
