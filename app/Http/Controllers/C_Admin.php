<?php

namespace App\Http\Controllers;

use App\Models\M_Kategori;
use App\Models\M_KetertarikanInvestor;
use App\Models\M_ProfilUmkm;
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
            'total_billboards' => M_ProfilUmkm::count(),
            'total_interests' => M_KetertarikanInvestor::count(),
            'pending_interests' => M_KetertarikanInvestor::where('status', 'pending')->count(),
            'on_progress_interests' => M_KetertarikanInvestor::where('status', 'on_progress')->count(),
            'completed_interests' => M_KetertarikanInvestor::where('status', 'completed')->count(),
        ];

        $recentCooperations = M_KetertarikanInvestor::with(['investor', 'umkm'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.V_dasbor', compact('stats', 'recentCooperations'));
    }

    public function investorUsers()
    {
        $users = M_User::where('role', 'investor')
            ->withCount('ketertarikanInvestor')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.V_pengguna_investor', compact('users'));
    }

    public function umkmUsers()
    {
        $users = M_User::where('role', 'umkm')
            ->withCount('profilUmkm')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.V_pengguna_umkm', compact('users'));
    }

    public function billboards()
    {
        $billboards = M_ProfilUmkm::with('owner')
            ->withCount('interests')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.V_billboard', compact('billboards'));
    }

    public function categories()
    {
        $categories = M_Kategori::orderBy('name')->get();

        foreach ($categories as $category) {
            $category->usage_count = M_ProfilUmkm::where('category', $category->name)->count();
        }

        return view('admin.V_kategori', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:kategori,name',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori tersebut sudah ada.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $name = trim($validated['name']);

        if ($name === '') {
            return back()->withInput()->with('error', 'Nama kategori wajib diisi.');
        }

        if (M_Kategori::whereRaw('LOWER(name) = ?', [strtolower($name)])->exists()) {
            return back()->withInput()->with('error', 'Kategori tersebut sudah ada.');
        }

        M_Kategori::create(['name' => $name]);

        return back()->with('success', "Kategori \"{$name}\" berhasil ditambahkan.");
    }

    public function deleteCategory($id)
    {
        $category = M_Kategori::findOrFail($id);

        $usage = M_ProfilUmkm::where('category', $category->name)->count();

        if ($usage > 0) {
            return back()->with('error', "Kategori \"{$category->name}\" masih digunakan oleh {$usage} billboard dan tidak dapat dihapus.");
        }

        $name = $category->name;
        $category->delete();

        return back()->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }

    public function cooperations()
    {
        $cooperations = M_KetertarikanInvestor::with(['investor', 'umkm'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.V_kerja_sama', compact('cooperations'));
    }

    public function reportInvestor()
    {
        $users = M_User::where('role', 'investor')
            ->withCount([
                'ketertarikanInvestor',
                'ketertarikanInvestor as pending_count' => fn ($q) => $q->where('status', 'pending'),
                'ketertarikanInvestor as on_progress_count' => fn ($q) => $q->where('status', 'on_progress'),
                'ketertarikanInvestor as completed_count' => fn ($q) => $q->where('status', 'completed'),
                'ketertarikanInvestor as rejected_count' => fn ($q) => $q->where('status', 'rejected'),
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.V_laporan_investor', compact('users'));
    }

    public function reportUmkm()
    {
        $users = M_User::where('role', 'umkm')
            ->withCount('profilUmkm')
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($users as $user) {
            $user->total_interests = M_KetertarikanInvestor::whereHas('umkm', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->count();
        }

        return view('admin.V_laporan_umkm', compact('users'));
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
        $profile = M_ProfilUmkm::findOrFail($id);
        $profile->delete();

        return back()->with('success', 'Postingan billboard berhasil dihapus.');
    }
}
