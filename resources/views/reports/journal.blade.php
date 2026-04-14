<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Jurnal PKL - {{ $placement->student->user->name }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 2cm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.6;
            color: #1f2937;
        }

        /* Header */
        .document-header {
            text-align: center;
            border-bottom: 2px solid
                {{ $certSettings->primary_color ?? '#7c3aed' }}
            ;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .document-header h1 {
            font-size: 16px;
            color:
                {{ $certSettings->primary_color ?? '#7c3aed' }}
            ;
            font-weight: bold;
            margin-bottom: 3px;
            letter-spacing: 1px;
        }

        .document-header h2 {
            font-size: 12px;
            color: #374151;
            font-weight: normal;
        }

        .document-header .school-name {
            font-size: 11px;
            color: #6b7280;
            margin-top: 5px;
        }

        /* Section */
        .section {
            margin-bottom: 15px;
        }

        .section-header {
            background:
                {{ $certSettings->primary_color ?? '#7c3aed' }}
            ;
            color: white;
            padding: 6px 12px;
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        /* Info Table */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .info-table td {
            padding: 4px 0;
            vertical-align: top;
        }

        .info-table .label {
            width: 100px;
            color: #4b5563;
        }

        .info-table .separator {
            width: 15px;
            text-align: center;
        }

        .info-table .value {
            font-weight: 500;
        }

        /* Two Column */
        .two-column {
            width: 100%;
        }

        .two-column td {
            width: 50%;
            vertical-align: top;
        }

        /* Stats Table */
        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .stats-table td {
            border: 1px solid #d1d5db;
            text-align: center;
            padding: 10px 5px;
            background: #f9fafb;
        }

        .stats-table .stat-number {
            font-size: 18px;
            font-weight: bold;
            display: block;
        }

        .stats-table .stat-label {
            font-size: 8px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-green {
            color: #059669;
        }

        .stat-yellow {
            color: #d97706;
        }

        .stat-blue {
            color: #2563eb;
        }

        /* Journal Table */
        .journal-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .journal-table th {
            background:
                {{ $certSettings->primary_color ?? '#7c3aed' }}
            ;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
        }

        .journal-table th.center {
            text-align: center;
        }

        .journal-table td {
            padding: 6px;
            border: 1px solid #e5e7eb;
            font-size: 9px;
            vertical-align: top;
        }

        .journal-table tr:nth-child(even) {
            background: #f9fafb;
        }

        .journal-table .no-cell {
            text-align: center;
            width: 30px;
        }

        .journal-table .date-cell {
            width: 65px;
            text-align: center;
        }

        .journal-table .status-cell {
            width: 60px;
            text-align: center;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }

        .status-reviewed {
            background: #d1fae5;
            color: #059669;
        }

        .status-submitted {
            background: #fef3c7;
            color: #d97706;
        }

        .status-draft {
            background: #e5e7eb;
            color: #6b7280;
        }

        /* Signature Section */
        .signature-section {
            margin-top: 30px;
            page-break-inside: avoid;
        }

        .signature-table {
            width: 100%;
        }

        .signature-table td {
            width: 50%;
            text-align: center;
            padding: 0 30px;
        }

        .signature-date {
            font-size: 9px;
            color: #6b7280;
            margin-bottom: 50px;
        }

        .signature-line {
            border-top: 1px solid #374151;
            width: 150px;
            margin: 0 auto 5px;
        }

        .signature-name {
            font-size: 10px;
            font-weight: bold;
        }

        .signature-title {
            font-size: 9px;
            color: #6b7280;
        }

        /* Footer */
        .document-footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 8px;
            color: #9ca3af;
        }

        /* Page break */
        .page-break {
            page-break-before: always;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 30px;
            color: #9ca3af;
            font-style: italic;
        }
    </style>
</head>

<body style="padding: 30px;">
    <!-- Header -->
    <div class="document-header">
        <h1>BUKU JURNAL KEGIATAN PKL</h1>
        <h2>Internship Activity Journal</h2>
        <div class="school-name">{{ $placement->student->school->name ?? 'SMK' }}</div>
    </div>

    <!-- Student & Company Info -->
    <div class="section">
        <div class="section-header">DATA SISWA DAN PENEMPATAN</div>
        <table class="two-column">
            <tr>
                <td>
                    <table class="info-table">
                        <tr>
                            <td class="label">Nama Siswa</td>
                            <td class="separator">:</td>
                            <td class="value"><strong>{{ $placement->student->user->name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label">NIS</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $placement->student->nis ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Kelas</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $placement->student->class->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Guru Pembimbing</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $placement->supervisor->user->name ?? '-' }}</td>
                        </tr>
                    </table>
                </td>
                <td>
                    <table class="info-table">
                        <tr>
                            <td class="label">Perusahaan</td>
                            <td class="separator">:</td>
                            <td class="value"><strong>{{ $placement->company->name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label">Bidang Usaha</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $placement->company->business_field ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Periode</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $placement->start_date->format('d/m/Y') }} -
                                {{ $placement->end_date->format('d/m/Y') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="label">Durasi</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $placement->duration_days }} hari</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <!-- Journal Statistics -->
    <div class="section">
        <div class="section-header">RINGKASAN JURNAL</div>
        <table class="stats-table">
            <tr>
                <td style="width: 25%">
                    <span class="stat-number">{{ $journalStats['total'] }}</span>
                    <span class="stat-label">Total Jurnal</span>
                </td>
                <td style="width: 25%">
                    <span class="stat-number stat-green">{{ $journalStats['reviewed'] }}</span>
                    <span class="stat-label">Sudah Direview</span>
                </td>
                <td style="width: 25%">
                    <span class="stat-number stat-yellow">{{ $journalStats['submitted'] }}</span>
                    <span class="stat-label">Menunggu Review</span>
                </td>
                <td style="width: 25%">
                    <span class="stat-number stat-blue">{{ $journalStats['draft'] }}</span>
                    <span class="stat-label">Draft</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Journal Entries -->
    <div class="section">
        <div class="section-header">DAFTAR JURNAL KEGIATAN</div>

        @if($journals->count() > 0)
            <table class="journal-table">
                <thead>
                    <tr>
                        <th class="center">No</th>
                        <th class="center">Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Hasil Pembelajaran</th>
                        <th>Hambatan</th>
                        <th>Solusi</th>
                        <th class="center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($journals as $index => $journal)
                        <tr>
                            <td class="no-cell">{{ $index + 1 }}</td>
                            <td class="date-cell">{{ $journal->date->format('d/m/Y') }}</td>
                            <td>{{ Str::limit($journal->activities, 100) }}</td>
                            <td>{{ Str::limit($journal->learning_outcomes, 80) }}</td>
                            <td>{{ Str::limit($journal->challenges, 60) ?? '-' }}</td>
                            <td>{{ Str::limit($journal->solutions, 60) ?? '-' }}</td>
                            <td class="status-cell">
                                <span class="status-badge status-{{ $journal->status }}">
                                    {{ ucfirst($journal->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                Belum ada jurnal kegiatan yang dibuat
            </div>
        @endif
    </div>

    <!-- Signature Section -->
    <div class="signature-section">
        <table class="signature-table">
            <tr>
                <td>
                    <div class="signature-date">{{ $placement->company->city ?? '' }},
                        {{ $printDate->translatedFormat('d F Y') }}
                    </div>
                    <div class="signature-line"></div>
                    <div class="signature-name">{{ $placement->company->contact_person ?? '______________________' }}
                    </div>
                    <div class="signature-title">Pembimbing Industri</div>
                </td>
                <td>
                    <div class="signature-date">&nbsp;</div>
                    <div class="signature-line"></div>
                    <div class="signature-name">{{ $placement->supervisor->user->name ?? '______________________' }}
                    </div>
                    <div class="signature-title">Guru Pembimbing</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="document-footer">
        Dokumen ini digenerate secara otomatis oleh PKL Portal System pada {{ now()->translatedFormat('d F Y, H:i') }}
        WIB
    </div>
</body>

</html>