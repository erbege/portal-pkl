<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Jurnal PKL</title>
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

        .header p {
            font-size: 10px;
            color: #6b7280;
        }

        .period {
            text-align: center;
            background: #f5f3ff;
            padding: 8px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 10px;
        }

        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .stats-table td {
            text-align: center;
            padding: 8px;
            border: 1px solid #d1d5db;
            background: #f9fafb;
        }

        .stats-table .number {
            font-size: 18px;
            font-weight: bold;
        }

        .stats-table .label {
            font-size: 8px;
            color: #6b7280;
        }

        .purple {
            color: #7c3aed;
        }

        .gray {
            color: #6b7280;
        }

        .yellow {
            color: #d97706;
        }

        .green {
            color: #059669;
        }

        .orange {
            color: #ea580c;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            background: #7c3aed;
            color: white;
            padding: 6px 4px;
            text-align: left;
            font-size: 8px;
            font-weight: 600;
        }

        .data-table td {
            padding: 5px 4px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 8px;
            vertical-align: top;
        }

        .data-table tr:nth-child(even) {
            background: #faf5ff;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 6px;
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

        .activity-text {
            max-width: 200px;
            word-wrap: break-word;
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
        <h1>LAPORAN JURNAL PKL</h1>
        <p>Journal Report</p>
    </div>

    <div class="period">
        <strong>Periode:</strong> {{ $startDate->translatedFormat('d F Y') }} -
        {{ $endDate->translatedFormat('d F Y') }}
    </div>

    <!-- Statistics -->
    <table class="stats-table">
        <tr>
            <td>
                <div class="number purple">{{ $stats['total'] }}</div>
                <div class="label">TOTAL</div>
            </td>
            <td>
                <div class="number gray">{{ $stats['draft'] }}</div>
                <div class="label">DRAFT</div>
            </td>
            <td>
                <div class="number yellow">{{ $stats['submitted'] }}</div>
                <div class="label">DIKIRIM</div>
            </td>
            <td>
                <div class="number green">{{ $stats['reviewed'] }}</div>
                <div class="label">REVIEWED</div>
            </td>
            <td>
                <div class="number orange">{{ $stats['revision'] }}</div>
                <div class="label">REVISI</div>
            </td>
        </tr>
    </table>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Perusahaan</th>
                <th>Judul</th>
                <th>Kegiatan</th>
                <th>Jam</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($journals as $index => $journal)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $journal->date->format('d/m/Y') }}</td>
                    <td>{{ $journal->student->user->name ?? '-' }}</td>
                    <td>{{ $journal->placement?->company->name ?? '-' }}</td>
                    <td>{{ Str::limit($journal->title, 30) }}</td>
                    <td class="activity-text">{{ Str::limit($journal->activities, 80) }}</td>
                    <td>{{ $journal->duration ?? '-' }}</td>
                    <td>
                        <span class="status-badge status-{{ $journal->status }}">
                            {{ strtoupper($journal->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 20px; color: #9ca3af;">
                        Tidak ada data jurnal
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Diekspor dari PKL Portal System pada {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>
</body>

</html>