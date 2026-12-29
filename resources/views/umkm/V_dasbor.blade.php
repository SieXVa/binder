@extends('layouts.V_app')

@section('title', 'Bisnis Saya')
@section('subtitle', 'Kelola billboard UMKM milik Anda')

@section('header_action')
    <a href="{{ route('umkm.create') }}" class="btn-custom btn-custom-primary">
        <i class="bi bi-plus-lg"></i> Buat Billboard
    </a>
@endsection

@section('content')
    @php
        $statusMap = [
            'pending' => ['Pending', 'pending'],
            'on_progress' => ['On Progress', 'pending'],
            'completed' => ['Completed', 'success'],
            'rejected' => ['Rejected', 'failed'],
        ];
    @endphp

    <div class="table-card-custom">
        <div class="table-header-control">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari ajuan kerja sama...">
            </div>
            <span class="binder-chip"><i class="bi bi-handshake"></i> Ajuan Kerja Sama Masuk</span>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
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
                            $status = $statusMap[$interest->status] ?? [ucfirst($interest->status), 'pending'];
                        @endphp
                        <tr>
                            <td>
                                <div class="table-user-name">{{ $interest->investor->name ?? '-' }}</div>
                                <div class="table-user-sub">{{ $interest->investor->email ?? '' }}</div>
                            </td>
                            <td>{{ $interest->umkm->umkm_name ?? '-' }}</td>
                            <td style="white-space: normal; min-width: 180px;">{{ $interest->message ?? '-' }}</td>
                            <td><span class="badge-table {{ $status[1] }}">{{ $status[0] }}</span></td>
                            <td>{{ $interest->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                @if ($interest->status === 'pending')
                                    <form action="{{ route('umkm.ketertarikan.status', $interest->id) }}" method="POST" class="d-flex gap-2 justify-content-end align-items-center">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select-custom binder-select-sm">
                                            <option value="pending" @selected($interest->status === 'pending')>Pending</option>
                                            <option value="on_progress">Terima (On Progress)</option>
                                            <option value="rejected">Tolak</option>
                                        </select>
                                        <button type="submit" class="btn-custom btn-custom-primary btn-custom-sm">Simpan</button>
                                    </form>
                                @else
                                    <small class="text-muted-green">
                                        {{ $interest->status === 'on_progress' ? 'Menunggu investor melengkapi formulir' : 'Tahap kerja sama selesai diproses' }}
                                    </small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="binder-empty">
                                    <i class="bi bi-inbox"></i>
                                    <p class="mb-0">Belum ada investor yang mengajukan kerja sama.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="table-card-custom">
        <div class="table-header-control">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari billboard...">
            </div>
            <span class="binder-chip"><i class="bi bi-grid-1x2"></i> Billboard Saya</span>
        </div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Nama UMKM</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($profiles as $profile)
                        @php
                            $profileStatusMap = [
                                'active' => ['Aktif', 'success'],
                                'pending' => ['Pending', 'pending'],
                                'inactive' => ['Nonaktif', 'failed'],
                                'rejected' => ['Ditolak', 'failed'],
                            ];
                            $profileStatus = $profileStatusMap[$profile->status] ?? [ucfirst($profile->status), 'failed'];
                        @endphp
                        <tr>
                            <td class="table-product-name">{{ $profile->umkm_name }}</td>
                            <td><span class="binder-chip">{{ $profile->category }}</span></td>
                            <td>{{ $profile->location }}</td>
                            <td><span class="badge-table {{ $profileStatus[1] }}">{{ $profileStatus[0] }}</span></td>
                            <td>
                                <div class="d-flex justify-content-center gap-1 align-items-center">
                                    <a href="{{ route('billboard.show', $profile->id) }}" class="table-btn-action" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('umkm.edit', $profile->id) }}" class="table-btn-action" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('umkm.destroy', $profile->id) }}" method="POST" class="d-inline" data-confirm="Hapus billboard ini? Tindakan ini tidak dapat dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="table-btn-action delete" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="binder-empty">
                                    <i class="bi bi-inbox"></i>
                                    <p class="mb-0">Anda belum membuat billboard. Klik "Buat Billboard" untuk mulai.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
