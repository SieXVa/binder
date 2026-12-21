@extends('layouts.V_app')

@section('title', 'Bisnis Saya')

@section('content')
    <section class="hero-gradient text-white py-4">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1">Bisnis Saya</h2>
                <p class="text-white-50 mb-0">Kelola billboard UMKM milik Anda</p>
            </div>
            <a href="{{ route('umkm.create') }}" class="btn btn-light text-primary fw-bold">
                <i class="bi bi-plus-lg me-1"></i>Buat Billboard
            </a>
        </div>
    </section>

    @php
        $statusMap = [
            'pending' => ['Pending', 'bg-warning text-dark'],
            'on_progress' => ['On Progress', 'bg-info text-dark'],
            'completed' => ['Completed', 'bg-success'],
            'rejected' => ['Rejected', 'bg-danger'],
        ];
    @endphp

    <section class="py-5">
        <div class="container">
            <h4 class="section-title text-primary fw-bold mb-4">
                <i class="bi bi-handshake-fill me-2"></i>Ajuan Kerja Sama Masuk
            </h4>
            <div class="card border-0 shadow-sm mb-5">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th>Investor</th>
                                <th>Billboard</th>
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
                                    <td>{{ $interest->umkm->umkm_name ?? '-' }}</td>
                                    <td class="small">{{ $interest->message ?? '-' }}</td>
                                    <td><span class="badge {{ $status[1] }}">{{ $status[0] }}</span></td>
                                    <td>{{ $interest->created_at->format('d M Y') }}</td>
                                    <td class="text-end">
                                        @if ($interest->status === 'pending')
                                            <form action="{{ route('umkm.interest.status', $interest->id) }}" method="POST" class="d-flex gap-1 justify-content-end">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="form-select form-select-sm" style="width: auto;">
                                                    <option value="pending" @selected($interest->status === 'pending')>Pending</option>
                                                    <option value="on_progress">Terima (On Progress)</option>
                                                    <option value="rejected">Tolak</option>
                                                </select>
                                                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                            </form>
                                        @else
                                            <small class="text-muted">
                                                {{ $interest->status === 'on_progress' ? 'Menunggu investor melengkapi formulir' : 'Tahap kerja sama selesai diproses' }}
                                            </small>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox" style="font-size: 2.5rem;"></i>
                                        <p class="mt-2 mb-0">Belum ada investor yang mengajukan kerja sama.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <h4 class="section-title text-primary fw-bold mb-4">
                <i class="bi bi-grid-1x2-fill me-2"></i>Billboard Saya
            </h4>
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th>Nama UMKM</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($profiles as $profile)
                                <tr>
                                    <td class="fw-semibold">{{ $profile->umkm_name }}</td>
                                    <td><span class="badge bg-primary-subtle text-primary">{{ $profile->category }}</span></td>
                                    <td>{{ $profile->location }}</td>
                                    <td>
                                        <span class="badge {{ $profile->status === 'active' ? 'bg-success' : ($profile->status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                            {{ ucfirst($profile->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('billboard.detail', $profile->id) }}" class="btn btn-outline-primary btn-sm me-1" title="Lihat">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                        <a href="{{ route('umkm.edit', $profile->id) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox" style="font-size: 2.5rem;"></i>
                                        <p class="mt-2 mb-0">Anda belum membuat billboard. Klik "Buat Billboard" untuk mulai.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
