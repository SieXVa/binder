<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Perjanjian Kerja Sama - {{ $interest->investor->name ?? 'Investor' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #eef3fb; font-family: "Times New Roman", Times, serif; color: #111; }
        .toolbar { max-width: 800px; margin: 24px auto 0; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .document-paper {
            max-width: 800px;
            margin: 20px auto 40px;
            background: #fff;
            padding: 56px 64px;
            box-shadow: 0 6px 24px rgba(0, 0, 0, .08);
            font-size: 16px;
            line-height: 1.7;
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

        @media print {
            @page { size: A4; margin: 18mm; }
            body { background: #fff !important; }
            .toolbar { display: none !important; }
            .document-paper { box-shadow: none !important; margin: 0 !important; padding: 0 !important; max-width: none !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('investor.interests') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
        </a>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i>Print
            </button>
            <a href="{{ route('investor.cooperation.pdf', $interest->id) }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Download PDF
            </a>
        </div>
    </div>

    <div class="document-paper">
        @include('investor._document_body', ['signatureSrc' => $interest->signature_url])
    </div>
</body>
</html>
