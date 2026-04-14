<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Preview Laporan' }}</title>
    <style>
        @page {
            size:
                {{ $paperSize ?? 'A4' }}
                {{ $orientation ?? 'portrait' }}
            ;
            margin:
                {{ $margin ?? '2.5cm' }}
            ;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
        }

        /* Print Toolbar */
        .print-toolbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .print-toolbar h1 {
            font-size: 16px;
            font-weight: 600;
        }

        .print-toolbar .actions {
            display: flex;
            gap: 10px;
        }

        .print-toolbar button,
        .print-toolbar a {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-print {
            background: white;
            color: #1e3a8a;
        }

        .btn-print:hover {
            background: #e0e7ff;
        }

        .btn-download {
            background: #059669;
            color: white;
        }

        .btn-download:hover {
            background: #047857;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Preview Container */
        .preview-container {
            padding: 80px 20px 40px;
            display: flex;
            justify-content: center;
        }

        .paper {
            background: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            width: 210mm;
            /* A4 width */
            min-height: 297mm;
            /* A4 height */
            padding: 2.5cm;
        }

        .paper.landscape {
            width: 297mm;
            min-height: 210mm;
        }

        /* Print styles */
        @media print {
            body {
                background: white;
            }

            .print-toolbar {
                display: none !important;
            }

            .preview-container {
                padding: 0;
            }

            .paper {
                box-shadow: none;
                width: 100%;
                min-height: auto;
                padding: 0;
            }
        }

        /* Icon styles for buttons */
        .icon {
            width: 16px;
            height: 16px;
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Print Toolbar -->
    <div class="print-toolbar">
        <h1>{{ $title ?? 'Preview Laporan' }}</h1>
        <div class="actions">
            @if(isset($backUrl))
                <a href="{{ $backUrl }}" class="btn-back">
                    ← Kembali
                </a>
            @else
                <a href="javascript:history.back()" class="btn-back">
                    ← Kembali
                </a>
            @endif
            <button onclick="window.print()" class="btn-print">
                🖨️ Print
            </button>
            @if(isset($downloadUrl))
                <a href="{{ $downloadUrl }}" class="btn-download">
                    📥 Download PDF
                </a>
            @endif
        </div>
    </div>

    <!-- Preview Container -->
    <div class="preview-container">
        <div class="paper {{ ($orientation ?? 'portrait') === 'landscape' ? 'landscape' : '' }}">
            {{ $slot }}
        </div>
    </div>

    @stack('scripts')
</body>

</html>