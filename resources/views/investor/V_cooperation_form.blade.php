@extends('layouts.V_app')

@section('title', 'Formulir Kerja Sama')

@section('content')
    <section class="hero-gradient text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Formulir Detail Kerja Sama</h2>
            <p class="text-white-50 mb-0">Lengkapi data perjanjian kerja sama dengan {{ $interest->umkm->umkm_name ?? 'UMKM' }}</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Investor</small>
                                    <span class="fw-semibold">{{ auth()->user()->name }}</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">UMKM</small>
                                    <span class="fw-semibold">{{ $interest->umkm->umkm_name ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali data Anda:</strong>
                            <ul class="mb-0 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('investor.cooperation.submit', $interest->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="fw-bold mb-0"><i class="bi bi-calendar-range text-primary me-2"></i>Informasi Periode Kerja Sama</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="start_date" class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                                        <input type="date" id="start_date" name="start_date"
                                               class="form-control @error('start_date') is-invalid @enderror"
                                               value="{{ old('start_date') }}" required>
                                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="end_date" class="form-label fw-semibold">Tanggal Berakhir <span class="text-danger">*</span></label>
                                        <input type="date" id="end_date" name="end_date"
                                               class="form-control @error('end_date') is-invalid @enderror"
                                               value="{{ old('end_date') }}" required>
                                        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="fw-bold mb-0"><i class="bi bi-handshake text-primary me-2"></i>Jenis Kerja Sama</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="cooperation_type" class="form-label fw-semibold">Pilih Jenis Kerja Sama <span class="text-danger">*</span></label>
                                    <select id="cooperation_type" name="cooperation_type"
                                            class="form-select @error('cooperation_type') is-invalid @enderror" required>
                                        <option value="" disabled @selected(!old('cooperation_type'))>-- Pilih jenis kerja sama --</option>
                                        <option value="promosi" @selected(old('cooperation_type') === 'promosi')>Promosi — dukungan promosi atau pemasaran</option>
                                        <option value="pemberian_dana" @selected(old('cooperation_type') === 'pemberian_dana')>Pemberian Dana — dukungan sejumlah dana</option>
                                    </select>
                                    @error('cooperation_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div id="funding_wrapper" class="d-none">
                                    <label for="funding_amount" class="form-label fw-semibold">Nominal Dana yang Diberikan <span class="text-danger">*</span></label>
                                    <div class="input-group @error('funding_amount') has-validation @enderror">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" id="funding_amount" name="funding_amount"
                                               class="form-control @error('funding_amount') is-invalid @enderror"
                                               min="1" step="0.01" value="{{ old('funding_amount') }}" placeholder="Contoh: 5000000">
                                        @error('funding_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="fw-bold mb-0"><i class="bi bi-pen text-primary me-2"></i>Tanda Tangan Investor</h5>
                            </div>
                            <div class="card-body">
                                <label for="signature" class="form-label fw-semibold">Unggah Gambar Tanda Tangan <span class="text-danger">*</span></label>
                                <input type="file" id="signature" name="signature" accept=".png,.jpg,.jpeg,image/png,image/jpeg"
                                       class="form-control @error('signature') is-invalid @enderror" required>
                                <div class="form-text">Format PNG atau JPG/JPEG, maksimal 2 MB.</div>
                                @error('signature')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                                <div id="signature_preview_wrapper" class="mt-3 d-none text-center">
                                    <small class="text-muted d-block mb-2">Preview Tanda Tangan</small>
                                    <img id="signature_preview" src="" alt="Preview tanda tangan"
                                         class="img-fluid border rounded p-2 bg-white" style="max-height: 160px;">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('investor.interests') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-success btn-lg fw-bold">
                                <i class="bi bi-check-circle-fill me-2"></i>Selesaikan Kerja Sama
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        #signature_preview { max-width: 260px; }
    </style>
@endpush

@push('scripts')
    <script>
        (function () {
            const typeSelect = document.getElementById('cooperation_type');
            const fundingWrapper = document.getElementById('funding_wrapper');
            const fundingInput = document.getElementById('funding_amount');

            function toggleFunding() {
                if (typeSelect.value === 'pemberian_dana') {
                    fundingWrapper.classList.remove('d-none');
                    fundingInput.required = true;
                } else {
                    fundingWrapper.classList.add('d-none');
                    fundingInput.required = false;
                }
            }

            typeSelect.addEventListener('change', toggleFunding);
            toggleFunding();

            const signatureInput = document.getElementById('signature');
            const previewWrapper = document.getElementById('signature_preview_wrapper');
            const preview = document.getElementById('signature_preview');

            signatureInput.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (!file) {
                    previewWrapper.classList.add('d-none');
                    preview.src = '';
                    return;
                }

                const allowed = ['image/png', 'image/jpeg'];
                if (!allowed.includes(file.type)) {
                    alert('Format tanda tangan harus PNG atau JPG/JPEG.');
                    signatureInput.value = '';
                    previewWrapper.classList.add('d-none');
                    preview.src = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    previewWrapper.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            });
        })();
    </script>
@endpush
