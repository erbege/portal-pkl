<x-print-layout :title="$title" :downloadUrl="$downloadUrl">
    @push('styles')
        <style>
            body {
                font-family: 'Segoe UI', sans-serif;
                font-size: 10px;
                line-height: 1.6;
                color: #1f2937;
            }

            .header {
                text-align: center;
                border-bottom: 2px solid #7c3aed;
                padding-bottom: 15px;
                margin-bottom: 20px;
            }

            .header h1 {
                font-size: 16px;
                color: #7c3aed;
                margin-bottom: 3px;
            }

            .section {
                margin-bottom: 15px;
            }

            .section-header {
                background: #7c3aed;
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
                padding: 4px 0;
            }

            .info-table .label {
                width: 120px;
                color: #4b5563;
            }

            .two-column {
                width: 100%;
            }

            .two-column td {
                width: 50%;
                vertical-align: top;
            }

            .assessment-table {
                width: 100%;
                border-collapse: collapse;
            }

            .assessment-table th {
                background: #7c3aed;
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
                background: #faf5ff;
            }

            .category-cell {
                background: #f3e8ff !important;
                font-weight: bold;
                color: #6b21a8;
            }

            .score-cell {
                text-align: center;
                font-weight: bold;
                font-size: 11px;
            }

            .score-bar {
                background: #e5e7eb;
                border-radius: 3px;
                height: 8px;
                overflow: hidden;
            }

            .score-fill {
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

            .grade-container {
                text-align: center;
                margin: 20px 0;
            }

            .grade-box {
                display: inline-block;
                background: linear-gradient(135deg, #7c3aed, #a855f7);
                color: white;
                padding: 15px 40px;
                border-radius: 10px;
            }

            .grade-box .grade-value {
                font-size: 42px;
                font-weight: bold;
            }

            .feedback-box {
                background: #f9fafb;
                border: 1px solid #e5e7eb;
                border-left: 4px solid #7c3aed;
                padding: 12px;
                margin-top: 10px;
            }

            .feedback-box h4 {
                color: #7c3aed;
                font-size: 10px;
                margin-bottom: 5px;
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

            .footer {
                margin-top: 25px;
                padding-top: 10px;
                border-top: 1px solid #e5e7eb;
                text-align: center;
                font-size: 8px;
                color: #9ca3af;
            }
        </style>
    @endpush

    <div class="header">
        <h1>LEMBAR PENILAIAN PKL</h1>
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
                            <td class="label">Sekolah</td>
                            <td>: {{ $placement->student->school->name ?? '-' }}</td>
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
                            <td class="label">Guru Pembimbing</td>
                            <td>: {{ $placement->supervisor->user->name ?? '-' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    @if($companyAssessment)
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
                                <div class="score-bar">
                                    <div class="score-fill {{ $scoreClass }}" style="width: {{ $item[1] }}%"></div>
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
                                <div class="score-bar">
                                    <div class="score-fill {{ $scoreClass }}" style="width: {{ $item[1] }}%"></div>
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
                                <div class="score-bar">
                                    <div class="score-fill {{ $scoreClass }}" style="width: {{ $item[1] }}%"></div>
                                </div>
                            </td>
                            <td class="score-cell">{{ $item[1] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="grade-container">
                <div class="grade-box">
                    <div style="font-size: 9px; opacity: 0.9;">Nilai Akhir</div>
                    <div class="grade-value">{{ $companyAssessment->grade ?? '-' }}</div>
                    <div style="font-size: 12px; opacity: 0.9;">{{ number_format($companyAssessment->total_score ?? 0, 1) }}
                        / 100</div>
                </div>
            </div>

            @if($companyAssessment->strengths || $companyAssessment->weaknesses || $companyAssessment->recommendations)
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
            @endif
        </div>
    @else
        <div class="section">
            <div class="section-header">PENILAIAN DARI PERUSAHAAN</div>
            <p style="text-align: center; padding: 30px; color: #9ca3af;">Belum ada penilaian dari perusahaan</p>
        </div>
    @endif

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
        </tr>
    </table>

    <div class="footer">
        Digenerate dari PKL Portal System pada {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>
</x-print-layout>