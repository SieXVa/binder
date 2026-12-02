@extends('layouts.V_app')

@section('title', 'Dashboard Admin')

@section('content')
    <section class="hero-gradient text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Dashboard Admin</h2>
            <p class="text-white-50 mb-0">Statistik &amp; manajemen platform Binder</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-md-4 col-lg-2">
                    <div class="card border-0 shadow-sm text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-people-fill text-primary fs-2"></i>
                            <h3 class="fw-bold text-primary mb-0 mt-2">{{ $stats['total_users'] }}</h3>
                            <small class="text-muted">Total Pengguna</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <div class="card border-0 shadow-sm text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-shop text-primary fs-2"></i>
                            <h3 class="fw-bold text-primary mb-0 mt-2">{{ $stats['total_umkm_users'] }}</h3>
                            <small class="text-muted">Pengguna UMKM</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <div class="card border-0 shadow-sm text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-cash-coin text-primary fs-2"></i>
                            <h3 class="fw-bold text-primary mb-0 mt-2">{{ $stats['total_investor_users'] }}</h3>
                            <small class="text-muted">Investor</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <div class="card border-0 shadow-sm text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-grid-1x2-fill text-primary fs-2"></i>
                            <h3 class="fw-bold text-primary mb-0 mt-2">{{ $stats['total_billboards'] }}</h3>
                            <small class="text-muted">Billboard</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <div class="card border-0 shadow-sm text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-handshake-fill text-primary fs-2"></i>
                            <h3 class="fw-bold text-primary mb-0 mt-2">{{ $stats['total_interests'] }}</h3>
                            <small class="text-muted">Ketertarikan</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2">
                    <div class="card border-0 shadow-sm text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-hourglass-split text-warning fs-2"></i>
                            <h3 class="fw-bold text-warning mb-0 mt-2">{{ $stats['pending_interests'] }}</h3>
                            <small class="text-muted">Ajuan Menunggu</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-5">
                <h4 class="section-title text-primary fw-bold mb-4">
                    <i class="bi bi-people-fill me-2"></i>Kelola Pengguna
                </h4>
                <div class="card border-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Terdaftar</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr>
                                        <td class="fw-semibold">{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : ($user->role === 'umkm' ? 'bg-primary' : 'bg-info') }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td>{{ $user->created_at->format('d M Y') }}</td>
                                        <td class="text-end">
                                            @if ($user->id !== auth()->id())
                                                <form action="{{ route('admin.user.delete', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash-fill"></i></button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pengguna.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div>
                <h4 class="section-title text-primary fw-bold mb-4">
                    <i class="bi bi-grid-1x2-fill me-2"></i>Kelola Billboard
                </h4>
                <div class="card border-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Nama UMKM</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Pemilik</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($billboards as $billboard)
                                    <tr>
                                        <td class="fw-semibold">{{ $billboard->umkm_name }}</td>
                                        <td><span class="badge bg-primary-subtle text-primary">{{ $billboard->category }}</span></td>
                                        <td>{{ $billboard->location }}</td>
                                        <td>{{ $billboard->owner->name ?? '-' }}</td>
                                        <td>
                                            <span class="badge {{ $billboard->status === 'active' ? 'bg-success' : ($billboard->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                                {{ ucfirst($billboard->status) }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('billboard.detail', $billboard->id) }}" class="btn btn-outline-primary btn-sm me-1" title="Lihat postingan">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                            <form action="{{ route('admin.umkm.delete', $billboard->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus postingan billboard ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash-fill"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada billboard.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <h4 class="section-title text-primary fw-bold mb-4">
                    <i class="bi bi-handshake-fill me-2"></i>Ajuan Kerja Sama Investor
                </h4>
                @php
                    $statusMap = [
                        'interested' => ['Menunggu', 'bg-warning text-dark'],
                        'connected' => ['Diterima', 'bg-success'],
                        'rejected' => ['Ditolak', 'bg-danger'],
                    ];
                @endphp
                <div class="card border-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Investor</th>
                                    <th>UMKM</th>
                                    <th>Pesan</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($interests as $interest)
                                    @php
                                        $status = $statusMap[$interest->status] ?? [ucfirst($interest->status), 'bg-secondary'];
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold">
                                            {{ $interest->investor->name ?? '-' }}
                                            <small class="d-block text-muted">{{ $interest->investor->email ?? '' }}</small>
                                        </td>
                                        <td>
                                            @if ($interest->umkm)
                                                <a href="{{ route('billboard.detail', $interest->umkm_id) }}" class="text-decoration-none fw-semibold">
                                                    {{ $interest->umkm->umkm_name }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="small">{{ $interest->message ?? '-' }}</td>
                                        <td><span class="badge {{ $status[1] }}">{{ $status[0] }}</span></td>
                                        <td>{{ $interest->created_at->format('d M Y') }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('admin.interest.status', $interest->id) }}" method="POST" class="d-flex gap-1 justify-content-end">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="form-select form-select-sm" style="width: auto;">
                                                    <option value="interested" @selected($interest->status === 'interested')>Menunggu</option>
                                                    <option value="connected" @selected($interest->status === 'connected')>Terima</option>
                                                    <option value="rejected" @selected($interest->status === 'rejected')>Tolak</option>
                                                </select>
                                                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada ajuan kerja sama.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
