<x-print-layout :title="$title" :downloadUrl="$downloadUrl">
    @push('styles')
        <style>
            body {
                font-family: 'Segoe UI', sans-serif;
                font-size: 10px;
                line-height: 1.5;
                color: #1f2937;
            }

            .header {
                text-align: center;
                border-bottom: 2px solid #059669;
                padding-bottom: 12px;
                margin-bottom: 15px;
            }

            .header h1 {
                font-size: 16px;
                color: #059669;
                margin-bottom: 3px;
            }

            .period {
                text-align: center;
                background: #ecfdf5;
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

            .green {
                color: #059669;
            }

            .yellow {
                color: #d97706;
            }

            .red {
                color: #dc2626;
            }

            .blue {
                color: #2563eb;
            }

            .data-table {
                width: 100%;
                border-collapse: collapse;
            }

            .data-table th {
                background: #059669;
                color: white;
                padding: 6px 4px;
                text-align: left;
                font-size: 9px;
                font-weight: 600;
            }

            .data-table td {
                padding: 5px 4px;
                border-bottom: 1px solid #e5e7eb;
                font-size: 9px;
            }

            .data-table tr:nth-child(even) {
                background: #f9fafb;
            }

            .status-badge {
                display: inline-block;
                padding: 2px 6px;
                border-radius: 8px;
                font-size: 8px;
                font-weight: bold;
            }

            .status-present {
                background: #dcfce7;
                color: #059669;
            }

            .status-late {
                background: #fef9c3;
                color: #d97706;
            }

            .status-absent {
                background: #fee2e2;
                color: #dc2626;
            }

            .status-sick {
                background: #dbeafe;
                color: #2563eb;
            }

            .status-permission {
                background: #e0e7ff;
                color: #4f46e5;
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
    @endpush

    <div class="header">
        <h1>LAPORAN KEHADIRAN PKL</h1>
    </div>

    <div class="period">
        <strong>Periode:</strong> {{ $dateFrom->translatedFormat('d F Y') }} - {{ $dateTo->translatedFormat('d F Y') }}
    </div>

    <!-- Statistics -->
    <table class="stats-table">
        <tr>
            <td>
                <div class="number">{{ $stats['total'] }}</div>
                <div class="label">TOTAL</div>
            </td>
            <td>
                <div class="number green">{{ $stats['present'] }}</div>
                <div class="label">HADIR</div>
            </td>
            <td>
                <div class="number yellow">{{ $stats['late'] }}</div>
                <div class="label">TERLAMBAT</div>
            </td>
            <td>
                <div class="number red">{{ $stats['absent'] }}</div>
                <div class="label">ABSEN</div>
            </td>
            <td>
                <div class="number blue">{{ $stats['sick'] + $stats['permission'] }}</div>
                <div class="label">IZIN/SAKIT</div>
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
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $index => $att)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $att->date->format('d/m/Y') }}</td>
                    <td>{{ $att->student->user->name ?? '-' }}</td>
                    <td>{{ $att->placement?->company->name ?? '-' }}</td>
                    <td>{{ $att->check_in ?? '-' }}</td>
                    <td>{{ $att->check_out ?? '-' }}</td>
                    <td><span class="status-badge status-{{ $att->status }}">{{ strtoupper($att->status) }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px; color: #9ca3af;">
                        Tidak ada data kehadiran
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Digenerate dari PKL Portal System pada {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>
</x-print-layout>