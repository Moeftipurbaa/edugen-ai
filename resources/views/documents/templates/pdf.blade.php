<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>{{ $document->type_label }} - {{ $document->topic }}</title>
    <style>
        /* ============================================================
           PAGE SETUP — A4 Portrait dengan margin dokumen dinas
           ============================================================ */
        @page {
            size: a4 portrait;
            margin: 2.5cm 2cm 2.5cm 2cm;
        }

        /* ============================================================
           BASE TYPOGRAPHY
           DomPDF tidak support Google Fonts / external CSS.
           Gunakan font stack serif standar.
           ============================================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #000000;
            width: 100%;
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
        }

        /* ============================================================
           DOCUMENT HEADER
           ============================================================ */
        .doc-header {
            text-align: center;
            border-bottom: 3px double #000000;
            padding-bottom: 10pt;
            margin-bottom: 14pt;
            width: 100%;
        }

        .doc-header h1 {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1pt;
            color: #000000;
            margin: 0;
            padding: 0;
        }

        .doc-header h2 {
            font-size: 12pt;
            font-weight: normal;
            margin-top: 4pt;
            color: #000000;
        }

        .doc-header p {
            font-size: 11pt;
            margin-top: 4pt;
            color: #000000;
        }

        /* ============================================================
           IDENTITY TABLE
           DomPDF renders tables well — use table for identity block.
           ============================================================ */
        .identity-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16pt;
            font-size: 11pt;
            word-wrap: break-word;
        }

        .identity-table td {
            padding: 3pt 6pt;
            vertical-align: top;
            word-wrap: break-word;
            word-break: break-word;
        }

        .identity-table td:first-child {
            font-weight: bold;
            width: 38%;
        }

        .identity-table td:nth-child(2) {
            width: 4%;
            text-align: center;
        }

        .identity-table td:nth-child(3) {
            width: 58%;
        }

        /* ============================================================
           CONTENT AREA — semua elemen harus word-wrap
           ============================================================ */
        .content {
            width: 100%;
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
        }

        /* Headings — prevent page-break directly after heading */
        .content h1,
        .content h2,
        .content h3,
        .content h4,
        .content h5,
        .content h6 {
            page-break-after: avoid;
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
        }

        .content h2 {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5pt;
            color: #000000;
            margin-top: 16pt;
            margin-bottom: 6pt;
            padding: 4pt 8pt;
            background-color: #eeeeee;
            border-left: 4pt solid #000000;
        }

        .content h3 {
            font-size: 11pt;
            font-weight: bold;
            color: #000000;
            margin-top: 12pt;
            margin-bottom: 4pt;
        }

        .content h4,
        .content h5 {
            font-size: 11pt;
            font-weight: bold;
            text-decoration: underline;
            color: #000000;
            margin-top: 8pt;
            margin-bottom: 3pt;
        }

        /* Paragraphs */
        .content p {
            font-size: 12pt;
            line-height: 1.6;
            margin-bottom: 5pt;
            text-align: justify;
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
        }

        /* Lists */
        .content ul,
        .content ol {
            margin: 4pt 0 4pt 20pt;
            padding: 0;
        }

        .content li {
            font-size: 12pt;
            line-height: 1.6;
            margin-bottom: 2pt;
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
        }

        /* Tables inside content — prevent page break inside */
        .content table {
            page-break-inside: avoid;
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8pt;
            word-wrap: break-word;
        }

        .content table td,
        .content table th {
            border: 1px solid #999999;
            padding: 4pt 6pt;
            font-size: 11pt;
            word-wrap: break-word;
            word-break: break-word;
        }

        /* Blockquote */
        .content blockquote {
            border-left: 3pt solid #999999;
            margin: 6pt 0 6pt 12pt;
            padding: 4pt 8pt;
            font-style: italic;
            color: #333333;
        }

        /* Code / pre */
        .content pre,
        .content code {
            font-family: 'Courier New', Courier, monospace;
            font-size: 10pt;
            background-color: #f5f5f5;
            padding: 2pt 4pt;
            word-wrap: break-word;
            word-break: break-all;
            white-space: pre-wrap;
        }

        /* Bold / strong */
        .content strong,
        .content b {
            font-weight: bold;
        }

        /* Italic / em */
        .content em,
        .content i {
            font-style: italic;
        }

        /* Horizontal rule */
        .content hr {
            border: none;
            border-top: 1px solid #cccccc;
            margin: 10pt 0;
        }

        /* ============================================================
           SIGNATURE BLOCK
           ============================================================ */
        .doc-footer {
            margin-top: 24pt;
            padding-top: 12pt;
            border-top: 1pt solid #cccccc;
            width: 100%;
        }

        .signature-wrap {
            width: 100%;
        }

        .signature-block {
            float: right;
            text-align: center;
            width: 200pt;
        }

        .signature-block p {
            font-size: 11pt;
            line-height: 1.5;
        }

        .signature-space {
            height: 50pt;
        }

        .clearfix {
            clear: both;
        }

        /* ============================================================
           PREVENT orphan/widow lines
           ============================================================ */
        p {
            orphans: 3;
            widows: 3;
        }
    </style>
</head>
<body>

    {{-- ======================================================== --}}
    {{-- DOCUMENT HEADER                                          --}}
    {{-- ======================================================== --}}
    <div class="doc-header">
        <h1>{{ $document->type_label }}</h1>
        <h2>Kurikulum Merdeka</h2>
        @if($document->user->school_name ?? null)
            <p>{{ $document->user->school_name }}</p>
        @endif
    </div>

    {{-- ======================================================== --}}
    {{-- IDENTITY TABLE                                           --}}
    {{-- ======================================================== --}}
    <table class="identity-table">
        <tr>
            <td>Mata Pelajaran</td>
            <td>:</td>
            <td>{{ $document->subject }}</td>
        </tr>
        <tr>
            <td>Kelas / Fase</td>
            <td>:</td>
            <td>{{ $document->grade }}</td>
        </tr>
        <tr>
            <td>Topik / Materi</td>
            <td>:</td>
            <td>{{ $document->topic }}</td>
        </tr>
        <tr>
            <td>Alokasi Waktu</td>
            <td>:</td>
            <td>{{ $document->time_allocation }}</td>
        </tr>
        <tr>
            <td>Model Pembelajaran</td>
            <td>:</td>
            <td>{{ $document->learning_model }}</td>
        </tr>
        <tr>
            <td>Nama Guru</td>
            <td>:</td>
            <td>{{ $document->user->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIP</td>
            <td>:</td>
            <td>{{ $document->user->nip ?? '-' }}</td>
        </tr>
    </table>

    {{-- ======================================================== --}}
    {{-- MAIN CONTENT                                             --}}
    {{-- Render markdown dengan Str::markdown() agar bold, list,  --}}
    {{-- heading, dll berubah jadi native HTML untuk DomPDF.      --}}
    {{-- ======================================================== --}}
    <div class="content">
        @php
            use Illuminate\Support\Str;

            /**
             * Sanitize AI output sebelum di-render:
             * 1. Hapus karakter kontrol XML illegal
             * 2. Normalize smart quotes & unicode dashes ke ASCII
             * 3. Render markdown → HTML via Str::markdown()
             *
             * Str::markdown() menggunakan CommonMark — support:
             *   **bold**, *italic*, # heading, - list, 1. list, ---
             */
            $sanitized = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $document->content ?? '');
            $sanitized = str_replace(
                ["\u{2013}", "\u{2014}", "\u{2018}", "\u{2019}", "\u{201C}", "\u{201D}", "\u{2026}"],
                ['-',        '--',       "'",         "'",         '"',        '"',        '...'],
                $sanitized
            );

            $html = Str::markdown($sanitized, [
                'html_input'         => 'strip',   // strip any raw HTML in AI output (security)
                'allow_unsafe_links' => false,
            ]);
        @endphp

        {!! $html !!}
    </div>

    {{-- ======================================================== --}}
    {{-- SIGNATURE BLOCK                                          --}}
    {{-- ======================================================== --}}
    <div class="doc-footer">
        <div class="signature-wrap">
            <div class="signature-block">
                <p>{{ $document->user->school_name ? $document->user->school_name . ',' : 'Mengetahui,' }}</p>
                <p>Guru Mata Pelajaran {{ $document->subject }}</p>
                <div class="signature-space"></div>
                <p><strong>{{ $document->user->name ?? '' }}</strong></p>
                <p>NIP. {{ $document->user->nip ?? '-' }}</p>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>

</body>
</html>
