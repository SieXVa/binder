@php
    $startDate = optional($interest->start_date)->format('d-m-Y') ?? '-';
    $endDate = optional($interest->end_date)->format('d-m-Y') ?? '-';
    $createdDate = optional($interest->completed_at)->format('d-m-Y') ?? optional($interest->updated_at)->format('d-m-Y');
    $fundingFormatted = $interest->funding_amount !== null
        ? 'Rp ' . number_format((float) $interest->funding_amount, 2, ',', '.')
        : '-';
@endphp

<div class="document-paper">
    <div class="text-center mb-4">
        <h3 class="document-title">SURAT PERJANJIAN KERJA SAMA</h3>
        @if ($interest->document_number)
            <p class="document-number">Nomor: {{ $interest->document_number }}</p>
        @endif
    </div>

    <p class="document-paragraph">
        Pada hari ini, tanggal {{ $createdDate }}, telah disepakati kerja sama antara pihak-pihak berikut:
    </p>

    <table class="document-table">
        <tr>
            <td class="doc-label">Nama Investor</td>
            <td class="doc-separator">:</td>
            <td class="fw-bold">{{ $interest->investor->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="doc-label">Nama UMKM</td>
            <td class="doc-separator">:</td>
            <td class="fw-bold">{{ $interest->umkm->umkm_name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="doc-label">Jenis Kerja Sama</td>
            <td class="doc-separator">:</td>
            <td>{{ $interest->cooperation_type_label }}</td>
        </tr>
        <tr>
            <td class="doc-label">Periode Kerja Sama</td>
            <td class="doc-separator">:</td>
            <td>{{ $startDate }} s.d. {{ $endDate }}</td>
        </tr>
        <tr>
            <td class="doc-label">Detail Kerja Sama</td>
            <td class="doc-separator">:</td>
            <td>
                @if ($interest->cooperation_type === 'promosi')
                    Investor memberikan dukungan berupa promosi dan pemasaran kepada UMKM.
                @elseif ($interest->cooperation_type === 'pemberian_dana')
                    Investor memberikan dukungan dana kepada UMKM sebesar <strong>{{ $fundingFormatted }}</strong>.
                @else
                    -
                @endif
            </td>
        </tr>
        @if ($interest->cooperation_type === 'pemberian_dana')
            <tr>
                <td class="doc-label">Nominal Dana</td>
                <td class="doc-separator">:</td>
                <td class="fw-bold">{{ $fundingFormatted }}</td>
            </tr>
        @endif
    </table>

    <p class="document-paragraph" style="margin-top: 24px;">
        Demikian surat perjanjian kerja sama ini dibuat dengan data yang tersimpan dalam sistem Binder
        dan disepakati oleh para pihak untuk dilaksanakan sebagaimana mestinya.
    </p>

    <table class="signature-table">
        <tr>
            <td style="width: 50%;"></td>
            <td style="width: 50%; text-align: center;">
                <div>Investor,</div>
                <div style="height: 110px; padding-top: 8px;">
                    @if ($signatureSrc)
                        <img src="{{ $signatureSrc }}" alt="Tanda tangan investor" class="signature-image">
                    @else
                        <span style="color: #888;">(Tanda tangan tidak tersedia)</span>
                    @endif
                </div>
                <div class="fw-bold" style="border-top: 1px solid #333; padding-top: 4px; display: inline-block; min-width: 200px;">
                    {{ $interest->investor->name ?? '-' }}
                </div>
            </td>
        </tr>
    </table>

    <p class="document-footer">Tanggal pembuatan dokumen: {{ $createdDate }}</p>
</div>
