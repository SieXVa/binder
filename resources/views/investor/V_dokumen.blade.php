<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Perjanjian Kerja Sama - {{ $interest->investor->name ?? 'Investor' }}</title>
    <link rel="stylesheet" href="{{ asset('spark-admin-v1.0.0/assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('spark-admin-v1.0.0/assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('spark-admin-v1.0.0/assets/css/main.css') }}">
    <style>
        body { background-color: var(--bs-body-bg); font-family: "Times New Roman", Times, serif; color: #111; }
        .toolbar { max-width: 800px; margin: 24px auto 0; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .document-paper {
            max-width: 800px;
            margin: 20px auto 40px;
            background: #fff;
            padding: 56px 64px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, .08);
            font-size: 16px;
            line-height: 1.7;
            border-radius: var(--radius-xl);
        }
        .document-title { font-weight: 700; letter-spacing: 1px; text-decoration: underline; }
        .document-number { margin-bottom: 0; }
        .document-paragraph { text-align: justify; }
        .document-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .document-table td { vertical-align: top; padding: 4px 0; }
        .doc-label { width: 170px; }
        .doc-separator { width: 16px; text-align: center; }
        .signature-table { width: 100%; border-collapse: collapse; margin-top: 28px; }
        .signature-image { max-height: 120px; max-width: 240px; object-fit: contain; }
        .document-footer { margin-top: 28px; font-size: 14px; color: #555; }

        @media (max-width: 768px) {
            .toolbar { padding: 0 12px; }
            .document-paper {
                margin: 16px 12px 28px;
                padding: 28px 20px;
                font-size: 14px;
                line-height: 1.6;
                border-radius: var(--radius-lg);
            }
            .doc-label { width: 110px; }
            .doc-separator { width: 12px; }
        }

        @media print {
            @page { size: A4; margin: 18mm; }
            body { background: #fff !important; }
            .toolbar { display: none !important; }
            .document-paper { box-shadow: none !important; margin: 0 !important; padding: 0 !important; max-width: none !important; border-radius: 0 !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('investor.ketertarikan') }}" class="btn-custom btn-custom-light">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
        <div class="d-flex gap-2">
            <button type="button" class="btn-custom btn-custom-primary" onclick="window.print()">
                <i class="bi bi-printer-fill"></i> Print
            </button>
            <a href="{{ route('investor.kerja-sama.pdf', $interest->id) }}" class="btn-custom btn-custom-danger">
                <i class="bi bi-file-earmark-pdf-fill"></i> Download PDF
            </a>
        </div>
    </div>

    <div class="document-paper">
        @include('investor._isi_dokumen', ['signatureSrc' => $interest->signature_url])
    </div>
</body>
</html>
