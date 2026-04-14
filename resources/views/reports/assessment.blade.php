<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Penilaian PKL - {{ $placement->student->user->name }}</title>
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
            width: 120px;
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

        /* Assessment Table */
        .assessment-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .assessment-table th {
            background:
                {{ $certSettings->primary_color ?? '#7c3aed' }}
            ;
            color: white;
            padding: 8px 10px;
            text-align: left;
            font-size: 9px;
        }

        .assessment-table td {
            padding: 6px 10px;
            border: 1px solid #e5e7eb;
            font-size: 9px;
        }

        .assessment-table tr:nth-child(even) {
            background: #f9fafb;
        }

        .category-cell {
            background: whitesmoke !important;
            font-weight: bold;
            color:
                {{ $certSettings->primary_color ?? '#6b21a8' }}
            ;
        }

        .score-cell {
            text-align: center;
            font-weight: bold;
            font-size: 11px;
        }

        /* Score Bar */
        .score-bar-container {
            background: #e5e7eb;
            border-radius: 3px;
            height: 8px;
            overflow: hidden;
        }

        .score-bar-fill {
            height: 100%;
            border-radius: 3px;
        }

        .score-excellent {
            background: linear-gradient(90deg, #059669, #10b981);
        }

        .score-good {
            background: linear-gradient(90deg, #2563eb, #3b82f6);
        }

        .score-average {
            background: linear-gradient(90deg, #d97706, #f59e0b);
        }

        .score-poor {
            background: linear-gradient(90deg, #dc2626, #ef4444);
        }

        /* Grade Box */
        .grade-container {
            text-align: center;
            margin: 20px 0;
        }

        .grade-box {
            display: inline-block;
            background: linear-gradient(135deg,
                    {{ $certSettings->primary_color ?? '#7c3aed' }}
                    ,
                    {{ $certSettings->secondary_color ?? '#a855f7' }}
                );
            color: white;
            padding: 15px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .grade-box .grade-label {
            font-size: 9px;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .grade-box .grade-value {
            font-size: 42px;
            font-weight: bold;
        }

        .grade-box .grade-score {
            font-size: 12px;
            opacity: 0.9;
        }

        .grade-predikat {
            margin-top: 10px;
            font-size: 11px;
            font-weight: bold;
            color:
                {{ $certSettings->primary_color ?? '#7c3aed' }}
            ;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Feedback Section */
        .feedback-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-left: 4px solid
                {{ $certSettings->primary_color ?? '#7c3aed' }}
            ;
            padding: 12px;
            margin-top: 10px;
        }

        .feedback-box h4 {
            color:
                {{ $certSettings->primary_color ?? '#7c3aed' }}
            ;
            font-size: 10px;
            margin-bottom: 5px;
        }

        .feedback-box p {
            color: #4b5563;
            font-size: 9px;
            line-height: 1.5;
        }

        /* Signature */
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
    </style>
</head>

<body>
    <!-- Header -->
    <div class="document-header">
        <h1>LEMBAR PENILAIAN PKL</h1>
        <h2>Assessment Report</h2>
    </div>

    <!-- Student & Company Info -->
    <div class="section">
        <div class="section-header">INFORMASI PESERTA</div>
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
                            <td class="label">Sekolah</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $placement->student->school->name ?? '-' }}</td>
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
                            <td class="label">Guru Pembimbing</td>
                            <td class="separator">:</td>
                            <td class="value">{{ $placement->supervisor->user->name ?? '-' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    @if($companyAssessment)
        <!-- Assessment Detail -->
        <div class="section">
            <div class="section-header">PENILAIAN DARI PERUSAHAAN</div>

            <table class="assessment-table">
                <thead>
                    <tr>
                        <th width="20%">Kategori</th>
                        <th width="35%">Kriteria</th>
                        <th width="30%">Indikator</th>
                        <th width="15%">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $attitudeScores = [
                            ['Kedisiplinan', $companyAssessment->discipline_score ?? 0],
                            ['Tanggung Jawab', $companyAssessment->responsibility_score ?? 0],
                            ['Kerjasama', $companyAssessment->cooperation_score ?? 0],
                            ['Inisiatif', $companyAssessment->initiative_score ?? 0],
                            ['Kehadiran', $companyAssessment->attendance_score ?? 0],
                        ];
                        $skillScores = [
                            ['Kemampuan Teknis', $companyAssessment->technical_skill_score ?? 0],
                            ['Komunikasi', $companyAssessment->communication_score ?? 0],
                            ['Problem Solving', $companyAssessment->problem_solving_score ?? 0],
                            ['Kualitas Kerja', $companyAssessment->work_quality_score ?? 0],
                            ['Kecepatan Kerja', $companyAssessment->work_speed_score ?? 0],
                        ];
                        $knowledgeScores = [
                            ['Pemahaman Materi', $companyAssessment->knowledge_score ?? 0],
                            ['Penerapan Ilmu', $companyAssessment->application_score ?? 0],
                        ];
                    @endphp

                    @foreach($attitudeScores as $index => $item)
                        @php $scoreClass = $item[1] >= 80 ? 'score-excellent' : ($item[1] >= 70 ? 'score-good' : ($item[1] >= 60 ? 'score-average' : 'score-poor')); @endphp
                        <tr>
                            @if($index === 0)
                                <td rowspan="5" class="category-cell">Sikap<br>(Bobot 30%)</td>
                            @endif
                            <td>{{ $item[0] }}</td>
                            <td>
                                <div class="score-bar-container">
                                    <div class="score-bar-fill {{ $scoreClass }}" style="width: {{ $item[1] }}%"></div>
                                </div>
                            </td>
                            <td class="score-cell">{{ $item[1] }}</td>
                        </tr>
                    @endforeach

                    @foreach($skillScores as $index => $item)
                        @php $scoreClass = $item[1] >= 80 ? 'score-excellent' : ($item[1] >= 70 ? 'score-good' : ($item[1] >= 60 ? 'score-average' : 'score-poor')); @endphp
                        <tr>
                            @if($index === 0)
                                <td rowspan="5" class="category-cell">Keterampilan<br>(Bobot 50%)</td>
                            @endif
                            <td>{{ $item[0] }}</td>
                            <td>
                                <div class="score-bar-container">
                                    <div class="score-bar-fill {{ $scoreClass }}" style="width: {{ $item[1] }}%"></div>
                                </div>
                            </td>
                            <td class="score-cell">{{ $item[1] }}</td>
                        </tr>
                    @endforeach

                    @foreach($knowledgeScores as $index => $item)
                        @php $scoreClass = $item[1] >= 80 ? 'score-excellent' : ($item[1] >= 70 ? 'score-good' : ($item[1] >= 60 ? 'score-average' : 'score-poor')); @endphp
                        <tr>
                            @if($index === 0)
                                <td rowspan="2" class="category-cell">Pengetahuan<br>(Bobot 20%)</td>
                            @endif
                            <td>{{ $item[0] }}</td>
                            <td>
                                <div class="score-bar-container">
                                    <div class="score-bar-fill {{ $scoreClass }}" style="width: {{ $item[1] }}%"></div>
                                </div>
                            </td>
                            <td class="score-cell">{{ $item[1] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Grade Display -->
            <div class="grade-container">
                <div class="grade-box">
                    <div class="grade-label">Nilai Akhir</div>
                    <div class="grade-value">{{ $companyAssessment->grade ?? '-' }}</div>
                    <div class="grade-score">{{ number_format($companyAssessment->total_score ?? 0, 1) }} / 100</div>
                </div>
                @php
                    $predikat = ($companyAssessment->total_score ?? 0) >= 90 ? 'SANGAT BAIK' :
                        (($companyAssessment->total_score ?? 0) >= 80 ? 'BAIK' :
                            (($companyAssessment->total_score ?? 0) >= 70 ? 'CUKUP' :
                                (($companyAssessment->total_score ?? 0) >= 60 ? 'KURANG' : 'SANGAT KURANG')));
                @endphp
                <div class="grade-predikat">{{ $predikat }}</div>
            </div>

            <!-- Feedback -->
            @if($companyAssessment->strengths || $companyAssessment->weaknesses || $companyAssessment->recommendations || $companyAssessment->comments)
                <div class="section">
                    <div class="section-header">CATATAN PENILAIAN</div>

                    @if($companyAssessment->strengths)
                        <div class="feedback-box">
                            <h4>✓ Kelebihan</h4>
                            <p>{{ $companyAssessment->strengths }}</p>
                        </div>
                    @endif

                    @if($companyAssessment->weaknesses)
                        <div class="feedback-box">
                            <h4>✗ Hal yang Perlu Ditingkatkan</h4>
                            <p>{{ $companyAssessment->weaknesses }}</p>
                        </div>
                    @endif

                    @if($companyAssessment->recommendations)
                        <div class="feedback-box">
                            <h4>→ Rekomendasi</h4>
                            <p>{{ $companyAssessment->recommendations }}</p>
                        </div>
                    @endif

                    @if($companyAssessment->comments)
                        <div class="feedback-box">
                            <h4>📝 Komentar Tambahan</h4>
                            <p>{{ $companyAssessment->comments }}</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @else
        <div class="section">
            <div class="section-header">PENILAIAN DARI PERUSAHAAN</div>
            <p style="text-align: center; padding: 30px; color: #9ca3af;">Belum ada penilaian dari perusahaan</p>
        </div>
    @endif

    <!-- Signature -->
    <div class="signature-section">
        <table class="signature-table">
            <tr>
                <td>
                    <div class="signature-date">{{ $placement->company->city ?? '' }},
                        {{ now()->translatedFormat('d F Y') }}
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