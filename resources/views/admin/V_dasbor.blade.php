@extends('layouts.V_admin')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Statistik & pemantauan platform Binder')

@section('content')
    @php
        $cards = [
            ['label' => 'Total Pengguna', 'value' => $stats['total_users'], 'icon' => 'bi-people-fill'],
            ['label' => 'Pengguna UMKM', 'value' => $stats['total_umkm_users'], 'icon' => 'bi-shop'],
            ['label' => 'Investor', 'value' => $stats['total_investor_users'], 'icon' => 'bi-cash-coin'],
            ['label' => 'Billboard', 'value' => $stats['total_billboards'], 'icon' => 'bi-grid-1x2-fill'],
            ['label' => 'Total Kerja Sama', 'value' => $stats['total_interests'], 'icon' => 'bi-handshake-fill'],
            ['label' => 'Pending', 'value' => $stats['pending_interests'], 'icon' => 'bi-hourglass-split'],
            ['label' => 'On Progress', 'value' => $stats['on_progress_interests'], 'icon' => 'bi-arrow-repeat'],
            ['label' => 'Completed', 'value' => $stats['completed_interests'], 'icon' => 'bi-check-circle-fill'],
        ];
    @endphp

    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card alert-green-card mb-0">
                <div class="position-relative z-index-2">
                    <div class="alert-green-date">{{ now()->format('d M Y') }}</div>
                    <div class="alert-green-text">Selamat datang kembali, {{ auth()->user()->name ?? 'Admin' }}!</div>
                </div>
                <a href="{{ route('admin.kerja-sama') }}" class="alert-green-link z-index-2">
                    <span>Lihat Semua Kerja Sama</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                <svg class="alert-green-bg-shape" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g transform="translate(50,50)">
                        <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" />
                        <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" transform="rotate(60)" />
                        <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" transform="rotate(120)" />
                    </g>
                </svg>
            </div>
        </div>

        @foreach ($cards as $card)
            <div class="col-6 col-md-4 col-xl-3">
                <div class="card card-stat mb-0 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="stat-label mb-0">{{ $card['label'] }}</span>
                        <span class="transaction-icon bg-forest-light text-lime binder-icon-sm">
                            <i class="bi {{ $card['icon'] }}"></i>
                        </span>
                    </div>
                    <div class="stat-value mb-0">{{ $card['value'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="table-card-custom">
        <div class="table-header-control">
            <div>
                <h2 class="card-title mb-1">Kerja Sama Terbaru</h2>
                <span class="table-pagination-info">Pantau perkembangan tahapan kerja sama terbaru</span>
            </div>
            <a href="{{ route('admin.kerja-sama') }}" class="btn-custom btn-custom-light btn-custom-sm">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Investor</th>
                        <th>UMKM</th>
                        <th>Jenis Kerja Sama</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentCooperations as $cooperation)
                        @php
                            $badgeClass = match ($cooperation->status) {
                                'completed' => 'success',
                                'rejected' => 'failed',
                                default => 'pending',
                            };
                        @endphp
                        <tr>
                            <td class="table-product-name">{{ $cooperation->investor->name ?? '-' }}</td>
                            <td>{{ $cooperation->umkm->umkm_name ?? '-' }}</td>
                            <td>{{ $cooperation->cooperation_type_label }}</td>
                            <td>{{ $cooperation->created_at->format('d M Y') }}</td>
                            <td><span class="badge-table {{ $badgeClass }}">{{ $cooperation->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted-green py-4">Belum ada kerja sama.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
