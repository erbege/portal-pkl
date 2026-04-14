<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Jurnal PKL - {{ $placement->student->user->name }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 2.5cm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9px;
            line-height: 1.5;
            color: #1f2937;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #7c3aed;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 16px;
            color: #7c3aed;
            margin-bottom: 3px;
        }

        .info-section {
            margin-bottom: 15px;
        }

        .info-table {
            width: 100%;
        }

        .info-table td {
            padding: 3px 0;
        }

        .info-table .label {
            width: 100px;
            color: #6b7280;
        }

        .info-table .value {
            font-weight: 500;
        }

        .stats-row {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }

        .stat-box {
            display: table-cell;
            text-align: center;
            padding: 10px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
        }

        .stat-box .number {
            font-size: 20px;
            font-weight: bold;
            color: #7c3aed;
        }

        .stat-box .label {
            font-size: 8px;
            color: #6b7280;
        }

        .journal-entry {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            margin-bottom: 10px;
            page-break-inside: avoid;
        }

        .journal-header {
            background: #f5f3ff;
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        .journal-header .date {
            font-weight: bold;
            color: #7c3aed;
        }

        .journal-header .status {
            float: right;
            padding: 2px 8px;
            border-radius: 8px;
            font-size: 7px;
            font-weight: bold;
        }

        .status-draft {
            background: #e5e7eb;
            color: #6b7280;
        }

        .status-submitted {
            background: #fef9c3;
            color: #d97706;
        }

        .status-reviewed {
            background: #dcfce7;
            color: #059669;
        }

        .status-revision {
            background: #ffedd5;
            color: #ea580c;
        }

        .journal-body {
            padding: 10px;
        }

        .journal-title {
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 5px;
            color: #1f2937;
        }

        .journal-activities {
            color: #4b5563;
            margin-bottom: 8px;
        }

        .journal-meta {
            font-size: 8px;
            color: #9ca3af;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>BUKU JURNAL PKL</h1>
    </div>

    <!-- Student Info -->
    <div class="info-section">
        <table class="info-table">
            <tr>
                <td class="label">Nama Siswa</td>
                <td class="value">: {{ $placement->student->user->name }}</td>
                <td class="label">Perusahaan</td>
                <td class="value">: {{ $placement->company->name }}</td>
            </tr>
            <tr>
                <td class="label">Kelas</td>
                <td class="value">: {{ $placement->student->class->name ?? '-' }}</td>
                <td class="label">Periode</td>
                <td class="value">: {{ $placement->start_date->format('d/m/Y') }} -
                    {{ $placement->end_date->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="label">Sekolah</td>
                <td class="value">: {{ $placement->student->school->name ?? '-' }}</td>
                <td class="label">Pembimbing</td>
                <td class="value">: {{ $placement->supervisor?->user->name ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-box">
            <div class="number">{{ $stats['total'] }}</div>
            <div class="label">TOTAL</div>
        </div>
        <div class="stat-box">
            <div class="number" style="color: #6b7280;">{{ $stats['draft'] }}</div>
            <div class="label">DRAFT</div>
        </div>
        <div class="stat-box">
            <div class="number" style="color: #d97706;">{{ $stats['submitted'] }}</div>
            <div class="label">DIKIRIM</div>
        </div>
        <div class="stat-box">
            <div class="number" style="color: #059669;">{{ $stats['reviewed'] }}</div>
            <div class="label">REVIEWED</div>
        </div>
    </div>

    <!-- Journal Entries -->
    @forelse($journals as $journal)
        <div class="journal-entry">
            <div class="journal-header">
                <span class="date">{{ $journal->date->translatedFormat('l, d F Y') }}</span>
                <span class="status status-{{ $journal->status }}">{{ strtoupper($journal->status) }}</span>
            </div>
            <div class="journal-body">
                <div class="journal-title">{{ $journal->title ?? 'Tanpa Judul' }}</div>
                <div class="journal-activities">{{ $journal->activities }}</div>
                @if($journal->skills_learned)
                    <div class="journal-meta"><strong>Skill:</strong> {{ $journal->skills_learned }}</div>
                @endif
                @if($journal->challenges)
                    <div class="journal-meta"><strong>Tantangan:</strong> {{ $journal->challenges }}</div>
                @endif
                <div class="journal-meta">Durasi: {{ $journal->duration ?? '-' }} jam</div>
            </div>
        </div>
    @empty
        <p style="text-align: center; padding: 30px; color: #9ca3af;">Belum ada jurnal</p>
    @endforelse

    <div class="footer">
        Diekspor dari PKL Portal System pada {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>
</body>

</html>