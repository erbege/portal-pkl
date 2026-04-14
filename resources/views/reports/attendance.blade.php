<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Kehadiran</title>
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
            font-size: 10px;
            line-height: 1.4;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #16a34a;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 18px;
            color: #16a34a;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
        }

        .period {
            text-align: center;
            background: #f0fdf4;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .period strong {
            color: #16a34a;
        }

        .stats-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .stats-grid td {
            text-align: center;
            padding: 12px;
            border: 1px solid #ddd;
            background: white;
        }

        .stats-grid .number {
            font-size: 22px;
            font-weight: bold;
        }

        .stats-grid .label {
            font-size: 10px;
            color: #666;
            margin-top: 3px;
        }

        .present {
            color: #16a34a !important;
            background: #f0fdf4 !important;
        }

        .late {
            color: #ca8a04 !important;
            background: #fefce8 !important;
        }

        .absent {
            color: #dc2626 !important;
            background: #fef2f2 !important;
        }

        .permission {
            color: #3b82f6 !important;
            background: #eff6ff !important;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.data-table th {
            background: #16a34a;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: 600;
            font-size: 10px;
        }

        table.data-table td {
            padding: 6px 8px;
            border-bottom: 1px solid #eee;
            font-size: 10px;
        }

        table.data-table tr:nth-child(even) {
            background: #f9fafb;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
        }

        .status-present {
            background: #dcfce7;
            color: #16a34a;
        }

        .status-late {
            background: #fef9c3;
            color: #ca8a04;
        }

        .status-absent {
            background: #fee2e2;
            color: #dc2626;
        }

        .status-sick {
            background: #dbeafe;
            color: #3b82f6;
        }

        .status-permission {
            background: #e0e7ff;
            color: #4f46e5;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            color: #999;
            font-size: 9px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>LAPORAN KEHADIRAN PKL</h1>
        <p>Attendance Report</p>
    </div>

    <div class="period">
        Periode: <strong>{{ $dateFrom->format('d M Y') }}</strong> sampai
        <strong>{{ $dateTo->format('d M Y') }}</strong>
    </div>

    <!-- Statistics -->
    <table class="stats-grid">
        <tr>
            <td>
                <div class="number">{{ $stats['total'] }}</div>
                <div class="label">Total Record</div>
            </td>
            <td class="present">
                <div class="number">{{ $stats['present'] }}</div>
                <div class="label">Hadir</div>
            </td>
            <td class="late">
                <div class="number">{{ $stats['late'] }}</div>
                <div class="label">Terlambat</div>
            </td>
            <td class="absent">
                <div class="number">{{ $stats['absent'] }}</div>
                <div class="label">Tidak Hadir</div>
            </td>
            <td class="permission">
                <div class="number">{{ $stats['sick'] + $stats['permission'] }}</div>
                <div class="label">Izin/Sakit</div>
            </td>
        </tr>
    </table>

    <!-- Attendance Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Perusahaan</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $index => $attendance)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $attendance->date->format('d/m/Y') }}</td>
                    <td>{{ $attendance->student->user->name ?? '-' }}</td>
                    <td>{{ $attendance->placement->company->name ?? '-' }}</td>
                    <td>{{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '-' }}</td>
                    <td>{{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '-' }}
                    </td>
                    <td>
                        <span class="status-badge status-{{ $attendance->status }}">
                            {{ strtoupper($attendance->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px; color: #999;">
                        Tidak ada data kehadiran pada periode ini
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini digenerate otomatis oleh Sistem PKL Portal pada {{ now()->format('d M Y H:i') }}
    </div>
</body>

</html>