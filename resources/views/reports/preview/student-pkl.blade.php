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
                border-bottom: 2px solid #1e3a8a;
                padding-bottom: 15px;
                margin-bottom: 20px;
            }

            .document-header h1 {
                font-size: 16px;
                color: #1e3a8a;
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
                background: #1e3a8a;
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
                width: 130px;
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

            .progress-container {
                background: #e5e7eb;
                border-radius: 4px;
                height: 12px;
                margin: 8px 0;
                overflow: hidden;
            }

            .progress-bar {
                background: linear-gradient(90deg, #1e3a8a, #3b82f6);
                height: 100%;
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

            .stat-red {
                color: #dc2626;
            }

            .stat-blue {
                color: #2563eb;
            }

            .data-table {
                width: 100%;
                border-collapse: collapse;
            }

            .data-table th {
                background: #f3f4f6;
                border: 1px solid #d1d5db;
                padding: 6px 8px;
                text-align: left;
                font-weight: 600;
                font-size: 9px;
            }

            .data-table td {
                border: 1px solid #e5e7eb;
                padding: 5px 8px;
                font-size: 9px;
            }

            .grade-container {
                text-align: center;
                margin: 15px 0;
            }

            .grade-box {
                display: inline-block;
                background: linear-gradient(135deg, #1e3a8a, #3b82f6);
                color: white;
                padding: 12px 30px;
                border-radius: 8px;
            }

            .grade-box .grade-value {
                font-size: 32px;
                font-weight: bold;
            }

            .signature-table {
                width: 100%;
                margin-top: 30px;
            }

            .signature-table td {
                width: 33%;
                text-align: center;
                padding: 0 10px;
            }

            .signature-date {
                font-size: 9px;
                color: #6b7280;
                margin-bottom: 50px;
            }

            .signature-line {
                border-top: 1px solid #374151;
                width: 120px;
                margin: 0 auto 5px;
            }

            .signature-name {
                font-size: 9px;
                font-weight: bold;
            }

            .signature-title {
                font-size: 8px;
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
        </style>
    @endpush

    <!-- Document Header -->
    <div class="document-header">
        <h1>LAPORAN PRAKTIK KERJA LAPANGAN</h1>
        <div class="school-name">{{ $placement->student->school->name ?? 'SMK' }}</div>
    </div>

    <!-- Student & PKL Information -->
    <div class="section">
        <div class="section-header">DATA SISWA DAN PENEMPATAN</div>
        <table class="two-column">
            <tr>
                <td>
                    <table class="info-table">
                        <tr>
                            <td class="label">Nama Lengkap</td>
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
                            <td class="label">Email</td>
                            <td>: {{ $placement->student->user->email }}</td>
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
                                {{ $placement->end_date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td class="label">Durasi</td>
                            <td>: {{ $placement->duration_days }} hari</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="progress-container">
            <div class="progress-bar" style="width: {{ $placement->progress_percentage }}%"></div>
        </div>
        <div style="text-align: center; font-size: 9px; color: #6b7280;">Progress PKL:
            {{ $placement->progress_percentage }}%</div>
    </div>

    <!-- Attendance Statistics -->
    <div class="section">
        <div class="section-header">STATISTIK KEHADIRAN</div>
        <table class="stats-table">
            <tr>
                <td><span class="stat-number">{{ $attendanceStats['total'] }}</span><br><span class="stat-label">Total
                        Hari</span></td>
                <td><span class="stat-number stat-green">{{ $attendanceStats['present'] }}</span><br><span
                        class="stat-label">Hadir</span></td>
                <td><span class="stat-number stat-yellow">{{ $attendanceStats['late'] }}</span><br><span
                        class="stat-label">Terlambat</span></td>
                <td><span class="stat-number stat-red">{{ $attendanceStats['absent'] }}</span><br><span
                        class="stat-label">Tidak Hadir</span></td>
                <td><span
                        class="stat-number stat-blue">{{ $attendanceStats['sick'] + $attendanceStats['permission'] }}</span><br><span
                        class="stat-label">Izin/Sakit</span></td>
            </tr>
        </table>
    </div>

    <!-- Journal Statistics -->
    <div class="section">
        <div class="section-header">JURNAL KEGIATAN</div>
        <table class="stats-table">
            <tr>
                <td style="width: 33%"><span class="stat-number">{{ $journalStats['total'] }}</span><br><span
                        class="stat-label">Total Jurnal</span></td>
                <td style="width: 33%"><span
                        class="stat-number stat-green">{{ $journalStats['reviewed'] }}</span><br><span
                        class="stat-label">Sudah Direview</span></td>
                <td style="width: 33%"><span
                        class="stat-number stat-yellow">{{ $journalStats['total'] - $journalStats['reviewed'] }}</span><br><span
                        class="stat-label">Belum Direview</span></td>
            </tr>
        </table>
    </div>

    <!-- Assessment Section -->
    @if($assessment)
        <div class="section">
            <div class="section-header">HASIL PENILAIAN</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="25%">Kategori</th>
                        <th width="55%">Kriteria</th>
                        <th width="20%" style="text-align: center;">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td rowspan="5"><strong>Sikap (30%)</strong></td>
                        <td>Kedisiplinan</td>
                        <td style="text-align: center;"><strong>{{ $assessment->discipline_score ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td>Tanggung Jawab</td>
                        <td style="text-align: center;"><strong>{{ $assessment->responsibility_score ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td>Kerjasama</td>
                        <td style="text-align: center;"><strong>{{ $assessment->cooperation_score ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td>Inisiatif</td>
                        <td style="text-align: center;"><strong>{{ $assessment->initiative_score ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td>Kehadiran</td>
                        <td style="text-align: center;"><strong>{{ $assessment->attendance_score ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td rowspan="5"><strong>Keterampilan (50%)</strong></td>
                        <td>Kemampuan Teknis</td>
                        <td style="text-align: center;"><strong>{{ $assessment->technical_skill_score ?? '-' }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td>Komunikasi</td>
                        <td style="text-align: center;"><strong>{{ $assessment->communication_score ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td>Problem Solving</td>
                        <td style="text-align: center;"><strong>{{ $assessment->problem_solving_score ?? '-' }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <td>Kualitas Kerja</td>
                        <td style="text-align: center;"><strong>{{ $assessment->work_quality_score ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td>Kecepatan Kerja</td>
                        <td style="text-align: center;"><strong>{{ $assessment->work_speed_score ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td rowspan="2"><strong>Pengetahuan (20%)</strong></td>
                        <td>Pemahaman Materi</td>
                        <td style="text-align: center;"><strong>{{ $assessment->knowledge_score ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td>Penerapan Ilmu</td>
                        <td style="text-align: center;"><strong>{{ $assessment->application_score ?? '-' }}</strong></td>
                    </tr>
                </tbody>
            </table>

            <div class="grade-container">
                <div class="grade-box">
                    <div style="font-size: 8px; opacity: 0.9;">Nilai Akhir</div>
                    <div class="grade-value">{{ $assessment->grade ?? '-' }}</div>
                    <div style="font-size: 10px; opacity: 0.9;">{{ $assessment->total_score ?? 0 }} / 100</div>
                </div>
            </div>
        </div>
    @endif

    <!-- Signature Section -->
    <table class="signature-table">
        <tr>
            <td>
                <div class="signature-date">{{ $placement->company->city ?? '' }},
                    {{ now()->translatedFormat('d F Y') }}</div>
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
            <td>
                <div class="signature-date">&nbsp;</div>
                <div class="signature-line"></div>
                <div class="signature-name">
                    {{ $placement->student->school->principal_name ?? '______________________' }}</div>
                <div class="signature-title">Kepala Sekolah</div>
            </td>
        </tr>
    </table>

    <div class="document-footer">
        Dokumen ini digenerate secara otomatis oleh PKL Portal System
    </div>
</x-print-layout>