@extends('layouts.V_admin')

@section('title', 'Pengguna Investor')
@section('subtitle', 'Daftar pengguna yang terdaftar sebagai investor')

@section('content')
    <div class="table-card-custom">
        <div class="table-header-control">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari investor...">
            </div>
            <span class="binder-chip"><i class="bi bi-cash-coin"></i> {{ $users->count() }} Investor</span>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Total Pengajuan Kerja Sama</th>
                        <th>Terdaftar</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="table-user-cell">
                                    <span class="table-user-avatar table-user-initial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    <div class="table-user-name">{{ $user->name }}</div>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge-table pending">{{ $user->ketertarikan_investor_count }}</span></td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                @if ($user->id !== auth()->id())
                                    <form action="{{ route('admin.pengguna.delete', $user->id) }}" method="POST" class="d-inline" data-confirm="Hapus pengguna ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="table-btn-action delete" title="Hapus pengguna"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted-green py-4">Belum ada pengguna investor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
