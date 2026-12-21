<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Perjanjian Kerja Sama</title>
    <style>
        body { font-family: "DejaVu Serif", "Times New Roman", serif; color: #111; font-size: 13px; line-height: 1.6; }
        .document-paper { padding: 10px 14px; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .mb-4 { margin-bottom: 16px; }
        .document-title { font-size: 17px; font-weight: bold; letter-spacing: 1px; text-decoration: underline; margin: 0 0 4px; }
        .document-number { margin: 0; }
        .document-paragraph { text-align: justify; margin: 10px 0; }
        .document-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .document-table td { vertical-align: top; padding: 3px 0; }
        .doc-label { width: 150px; }
        .doc-separator { width: 14px; text-align: center; }
        .signature-table { width: 100%; border-collapse: collapse; margin-top: 22px; }
        .signature-image { max-height: 100px; max-width: 210px; }
        .document-footer { margin-top: 22px; font-size: 12px; color: #555; }
    </style>
</head>
<body>
    <div class="document-paper">
        @include('investor._document_body', ['signatureSrc' => $signatureDataUri])
    </div>
</body>
</html>
