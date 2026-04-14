<x-print-layout :title="$title" :downloadUrl="$downloadUrl">
    @push('styles')
        <style>
            body {
                font-family: 'Segoe UI', sans-serif;
                font-size: 10px;
                line-height: 1.6;
                color: #1f2937;
            }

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
            }

            .document-header .school-name {
                font-size: 11px;
                color: #6b7280;
            }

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
            }

            .info-table {
                width: 100%;
                border-collapse: collapse;
            }

            .info-table td {
                padding: 4px 8px;
                vertical-align: top;
            }

            .info-table .label {
                width: 100px;
                color: #4b5563;
            }

            .two-column {
                width: 100%;
            }

            .two-column td {
                width: 50%;
                vertical-align: top;
                padding-right: 15px;
            }

            .stats-table {
                width: 100%;
                border-collapse: collapse;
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
            }

            .stats-table .stat-label {
                font-size: 8px;
                color: #6b7280;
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

            .journal-table {
                width: 100%;
                border-collapse: collapse;
            }

            .journal-table th {
                background:
                    {{ $certSettings->primary_color ?? '#7c3aed' }}
                ;
                color: white;
                padding: 8px 6px;
                text-align: left;
                font-size: 9px;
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

            .status-badge {
                display: inline-block;
                padding: 2px 8px;
                border-radius: 4px;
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

            .signature-table {
                width: 100%;
                margin-top: 30px;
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

            .document-footer {
                margin-top: 25px;
                padding-top: 10px;
                border-top: 1px solid #e5e7eb;
                text-align: center;
                font-size: 8px;
                color: #9ca3af;
            }

            .empty-state {
                text-align: center;
                padding: 30px;
                color: #9ca3af;
                font-style: italic;
            }
        </style>
    @endpush

    <!-- Document Header -->
    <div class="document-header">
        <h1>BUKU JURNAL KEGIATAN PKL</h1>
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
                            <td>: <strong>{{ $placement->student->user->name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label">NIS</td>
                            <td>: {{ $placement->student->nis ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Kelas</td>
                            <td>: {{ $placement->student->class->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Guru Pembimbing</td>
                            <td>: {{ $placement->supervisor->user->name ?? '-' }}</td>
                        </tr>
                    </table>
                </td>
                <td>
                    <table class="info-table">
                        <tr>
                            <td class="label">Perusahaan</td>
                            <td>: <strong>{{ $placement->company->name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label">Bidang Usaha</td>
                            <td>: {{ $placement->company->business_field ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Periode</td>
                            <td>: {{ $placement->start_date->format('d/m/Y') }} -
                                {{ $placement->end_date->format('d/m/Y') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="label">Durasi</td>
                            <td>: {{ $placement->duration_days }} hari</td>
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
                    <span class="stat-number">{{ $journalStats['total'] }}</span><br>
                    <span class="stat-label">Total Jurnal</span>
                </td>
                <td style="width: 25%">
                    <span class="stat-number stat-green">{{ $journalStats['reviewed'] }}</span><br>
                    <span class="stat-label">Sudah Direview</span>
                </td>
                <td style="width: 25%">
                    <span class="stat-number stat-yellow">{{ $journalStats['submitted'] }}</span><br>
                    <span class="stat-label">Menunggu Review</span>
                </td>
                <td style="width: 25%">
                    <span class="stat-number stat-blue">{{ $journalStats['draft'] }}</span><br>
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
                        <th style="text-align: center; width: 30px;">No</th>
                        <th style="text-align: center; width: 65px;">Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Hasil Pembelajaran</th>
                        <th>Hambatan</th>
                        <th>Solusi</th>
                        <th style="text-align: center; width: 60px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($journals as $index => $journal)
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td style="text-align: center;">{{ $journal->date->format('d/m/Y') }}</td>
                            <td>{{ Str::limit($journal->activities, 100) }}</td>
                            <td>{{ Str::limit($journal->learning_outcomes, 80) }}</td>
                            <td>{{ Str::limit($journal->challenges, 60) ?? '-' }}</td>
                            <td>{{ Str::limit($journal->solutions, 60) ?? '-' }}</td>
                            <td style="text-align: center;">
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
    <table class="signature-table">
        <tr>
            <td>
                <div class="signature-date">{{ $placement->company->city ?? '' }},
                    {{ $printDate->translatedFormat('d F Y') }}
                </div>
                <div class="signature-line"></div>
                <div class="signature-name">{{ $placement->company->contact_person ?? '______________________' }}</div>
                <div class="signature-title">Pembimbing Industri</div>
            </td>
            <td>
                <div class="signature-date">&nbsp;</div>
                <div class="signature-line"></div>
                <div class="signature-name">{{ $placement->supervisor->user->name ?? '______________________' }}</div>
                <div class="signature-title">Guru Pembimbing</div>
            </td>
        </tr>
    </table>

    <div class="document-footer">
        Dokumen ini digenerate secara otomatis oleh PKL Portal System
    </div>
</x-print-layout>