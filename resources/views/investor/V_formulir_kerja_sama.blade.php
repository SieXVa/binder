@extends('layouts.V_app')

@section('title', 'Formulir Detail Kerja Sama')
@section('subtitle', 'Lengkapi data perjanjian kerja sama dengan ' . ($interest->umkm->umkm_name ?? 'UMKM'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Detail Kerja Sama</h2>
                    <span class="transaction-icon bg-forest-light text-lime binder-icon-sm">
                        <i class="bi bi-handshake"></i>
                    </span>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="binder-info-box">
                            <span class="stat-label d-block mb-1">Investor</span>
                            <span class="table-product-name">{{ auth()->user()->name }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="binder-info-box">
                            <span class="stat-label d-block mb-1">UMKM</span>
                            <span class="table-product-name">{{ $interest->umkm->umkm_name ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const errors = @json($errors->all());
                        Swal.fire({
                            icon: 'error',
                            title: 'Periksa kembali data Anda',
                            html: '<ul class="mb-0 text-start ps-3"></ul>',
                            didOpen: function () {
                                const list = document.querySelector('.swal2-html-container ul');
                                if (!list) {
                                    return;
                                }
                                errors.forEach(function (message) {
                                    const item = document.createElement('li');
                                    item.textContent = message;
                                    list.appendChild(item);
                                });
                            },
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#072F1F'
                        });
                    });
                </script>
            @endif

            <form action="{{ route('investor.kerja-sama.kirim', $interest->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Informasi Periode Kerja Sama</h2>
                        <span class="transaction-icon bg-forest-light text-lime binder-icon-sm">
                            <i class="bi bi-calendar-range"></i>
                        </span>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="start_date" class="form-label-custom">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" id="start_date" name="start_date"
                                class="form-control-custom @error('start_date') is-invalid-custom @enderror"
                                value="{{ old('start_date') }}" required>
                            @error('start_date')
                                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="end_date" class="form-label-custom">Tanggal Berakhir <span class="text-danger">*</span></label>
                            <input type="date" id="end_date" name="end_date"
                                class="form-control-custom @error('end_date') is-invalid-custom @enderror"
                                value="{{ old('end_date') }}" required>
                            @error('end_date')
                                <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Jenis Kerja Sama</h2>
                        <span class="transaction-icon bg-forest-light text-lime binder-icon-sm">
                            <i class="bi bi-diagram-3"></i>
                        </span>
                    </div>
                    <div class="mb-3">
                        <label for="cooperation_type" class="form-label-custom">Pilih Jenis Kerja Sama <span class="text-danger">*</span></label>
                        <select id="cooperation_type" name="cooperation_type"
                            class="form-select-custom @error('cooperation_type') is-invalid-custom @enderror" required>
                            <option value="" disabled @selected(!old('cooperation_type'))>-- Pilih jenis kerja sama --</option>
                            <option value="promosi" @selected(old('cooperation_type') === 'promosi')>Promosi &mdash; dukungan promosi atau pemasaran</option>
                            <option value="pemberian_dana" @selected(old('cooperation_type') === 'pemberian_dana')>Pemberian Dana &mdash; dukungan sejumlah dana</option>
                        </select>
                        @error('cooperation_type')
                            <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div id="funding_wrapper" class="d-none">
                        <label for="funding_amount" class="form-label-custom">Nominal Dana yang Diberikan <span class="text-danger">*</span></label>
                        <div class="input-group-custom @error('funding_amount') is-invalid-custom @enderror">
                            <span class="input-group-text-custom">Rp</span>
                            <input type="number" id="funding_amount" name="funding_amount"
                                class="form-control-custom @error('funding_amount') is-invalid-custom @enderror"
                                min="1" step="0.01" value="{{ old('funding_amount') }}" placeholder="Contoh: 5000000">
                        </div>
                        @error('funding_amount')
                            <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Tanda Tangan Investor</h2>
                        <span class="transaction-icon bg-forest-light text-lime binder-icon-sm">
                            <i class="bi bi-pen"></i>
                        </span>
                    </div>
                    <label for="signature" class="form-label-custom">Unggah Gambar Tanda Tangan <span class="text-danger">*</span></label>
                    <input type="file" id="signature" name="signature" accept=".png,.jpg,.jpeg,image/png,image/jpeg"
                        class="form-control-custom @error('signature') is-invalid-custom @enderror" required>
                    <div class="table-pagination-info mt-2">Format PNG atau JPG/JPEG, maksimal 2 MB.</div>
                    @error('signature')
                        <div class="form-feedback-custom invalid-custom"><i class="bi bi-exclamation-circle-fill"></i> {{ $message }}</div>
                    @enderror

                    <div id="signature_preview_wrapper" class="mt-3 d-none text-center">
                        <small class="text-muted-green d-block mb-2">Preview Tanda Tangan</small>
                        <img id="signature_preview" src="" alt="Preview tanda tangan"
                            class="img-fluid border rounded-3 p-2 bg-white" style="max-height: 160px;">
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <a href="{{ route('investor.ketertarikan') }}" class="btn-custom btn-custom-light">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn-custom btn-custom-primary btn-custom-lg">
                        <i class="bi bi-check-circle-fill"></i> Selesaikan Kerja Sama
                    </button>
                </div>
            </form>
        </div>
    </div>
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
