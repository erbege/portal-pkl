<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preview Sertifikat - {{ $student->user->name }}</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #1a1a2e;
            min-height: 100vh;
        }

        .preview-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }

        /* Toolbar */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            backdrop-filter: blur(10px);
        }

        .toolbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .toolbar h1 {
            font-size: 20px;
            color: white;
            font-weight: 600;
        }

        .toolbar-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
            text-decoration: none;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .btn-download {
            background: linear-gradient(135deg, #2b7a78, #3aa8a5);
            color: white;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(43, 122, 120, 0.4);
        }

        .btn-print {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
        }

        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
        }

        /* Page navigation */
        .page-nav {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .page-nav-btn {
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s;
        }

        .page-nav-btn.active {
            background: linear-gradient(135deg, #2b7a78, #3aa8a5);
        }

        .page-nav-btn:hover:not(.active) {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Certificate preview */
        .certificate-frame {
            background: white;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .page-container {
            display: none;
        }

        .page-container.active {
            display: block;
        }

        /* Certificate page styles (embedded for preview) */
        .certificate-page {
            width: 100%;
            aspect-ratio: 297/210;
            position: relative;
            overflow: hidden;
            background: #f8fafb;
        }

        .wave-top-right {
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 160px;
        }

        .wave-bottom-left {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 200px;
            height: 160px;
        }

        .cert-content {
            position: relative;
            z-index: 10;
            padding: 40px 60px;
            height: 100%;
        }

        .logo-section-left,
        .logo-section-right {
            position: absolute;
            top: 30px;
        }

        .logo-section-left {
            left: 40px;
        }

        .logo-section-right {
            right: 40px;
        }

        .logo-section-left img,
        .logo-section-right img {
            height: 40px;
            max-width: 120px;
            object-fit: contain;
        }

        .cert-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .cert-title {
            font-size: 42px;
            font-weight: bold;
            color: #2b7a78;
            font-style: italic;
            text-decoration: underline;
            text-decoration-thickness: 3px;
            text-underline-offset: 8px;
            letter-spacing: 3px;
        }

        .cert-number {
            font-size: 13px;
            color: #333;
            margin-top: 8px;
        }

        .cert-intro {
            text-align: center;
            font-size: 13px;
            color: #444;
            margin: 20px 0 10px;
        }

        .cert-name {
            text-align: center;
            font-size: 36px;
            font-weight: bold;
            color: #2b7a78;
            font-style: italic;
            margin: 10px 0;
        }

        .position-section {
            text-align: center;
            margin: 20px 0;
        }

        .position-intro {
            font-size: 12px;
            color: #444;
            margin-bottom: 10px;
        }

        .position-badge {
            display: inline-block;
            padding: 8px 35px;
            background: #f5f5f5;
            border: 2px solid
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
            font-size: 14px;
            font-weight: bold;
            color:
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
        }

        .cert-description {
            text-align: center;
            font-size: 12px;
            color: #333;
            line-height: 1.8;
            max-width: 550px;
            margin: 15px auto;
        }

        .company-name {
            font-weight: bold;
            color: #2b7a78;
        }

        .sig-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 25px;
            padding: 0 30px;
        }

        .sig-box {
            text-align: center;
            flex: 1;
        }

        .sig-line {
            width: 130px;
            height: 1px;
            background: #333;
            margin: 50px auto 5px;
        }

        .sig-name {
            font-size: 12px;
            font-weight: bold;
            color: #333;
        }

        .sig-title {
            font-size: 10px;
            color: #666;
        }

        .medal-center {
            text-align: center;
        }

        /* Page 2 Styles */
        .page2-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .page2-title {
            font-size: 24px;
            font-weight: bold;
            color: #2b7a78;
            letter-spacing: 2px;
        }

        .page2-subtitle {
            font-size: 11px;
            color: #666;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 30px;
            margin-bottom: 15px;
            font-size: 10px;
        }

        .info-row {
            display: flex;
        }

        .info-label {
            width: 120px;
            color: #666;
        }

        .info-value {
            font-weight: 600;
            color: #333;
        }

        .score-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 10px;
        }

        .score-table th {
            background: #2b7a78;
            color: white;
            padding: 6px 10px;
            text-align: left;
        }

        .score-table th:last-child {
            text-align: center;
            width: 80px;
        }

        .score-table td {
            padding: 5px 10px;
            border-bottom: 1px solid #e0e0e0;
        }

        .score-table td:last-child {
            text-align: center;
            font-weight: 600;
        }

        .score-table tr:nth-child(even) {
            background: #f8f9fa;
        }

        .score-table .total-row {
            background: #e8f4f3 !important;
        }

        .score-table .total-row td {
            font-weight: bold;
            border-top: 2px solid #2b7a78;
        }

        .grade-row {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }

        .grade-box {
            display: inline-block;
            background: linear-gradient(135deg, #2b7a78, #3aa8a5);
            color: white;
            padding: 10px 25px;
            border-radius: 8px;
            text-align: center;
        }

        .grade-label {
            font-size: 9px;
            opacity: 0.9;
            text-transform: uppercase;
        }

        .grade-value {
            font-size: 24px;
            font-weight: bold;
        }

        .predikat-box {
            display: inline-block;
            background: #f0f0f0;
            border: 2px solid #2b7a78;
            padding: 10px 20px;
            border-radius: 8px;
            text-align: center;
        }

        .predikat-label {
            font-size: 9px;
            color: #666;
            text-transform: uppercase;
        }

        .predikat-value {
            font-size: 14px;
            font-weight: bold;
            color: #2b7a78;
        }

        .page2-footer {
            position: absolute;
            bottom: 25px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #999;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .preview-container {
                padding: 15px;
            }

            .toolbar {
                flex-direction: column;
                gap: 15px;
            }

            .toolbar-buttons {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="preview-container" x-data="{ currentPage: 1 }">
        <!-- Toolbar -->
        <div class="toolbar">
            <div class="toolbar-left">
                <a href="{{ url()->previous() }}" class="btn btn-back">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
                <h1>Preview Sertifikat PKL</h1>
            </div>
            <div class="toolbar-buttons">
                <a href="{{ route('certificate.preview', $placement) }}" target="_blank" class="btn btn-print">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Lihat PDF
                </a>
                <a href="{{ route('certificate.download', $placement) }}" class="btn btn-download">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download PDF
                </a>
            </div>
        </div>

        <!-- Page Navigation -->
        <div class="page-nav">
            <button class="page-nav-btn" :class="{ 'active': currentPage === 1 }" @click="currentPage = 1">
                Halaman 1 - Sertifikat
            </button>
            <button class="page-nav-btn" :class="{ 'active': currentPage === 2 }" @click="currentPage = 2">
                Halaman 2 - Daftar Nilai
            </button>
        </div>

        <!-- Certificate Preview -->
        <div class="certificate-frame">
            <!-- Page 1 -->
            <div class="page-container" :class="{ 'active': currentPage === 1 }">
                <div class="certificate-page">
                    <!-- Waves -->
                    <svg class="wave-top-right" viewBox="0 0 200 160" preserveAspectRatio="none">
                        <path d="M200,0 L200,160 Q160,120 144,80 T80,40 Q40,20 0,0 Z" fill="#2b7a78" opacity="0.9" />
                        <path d="M200,0 L200,145 Q168,112 152,72 T96,32 Q56,12 16,0 Z" fill="#3aa8a5" opacity="0.7" />
                    </svg>
                    <svg class="wave-bottom-left" viewBox="0 0 200 160" preserveAspectRatio="none">
                        <path d="M0,160 L0,0 Q40,40 56,80 T120,120 Q160,140 200,160 Z" fill="#2b7a78" opacity="0.9" />
                        <path d="M0,160 L0,16 Q32,48 48,88 T104,128 Q144,148 184,160 Z" fill="#3aa8a5" opacity="0.7" />
                    </svg>

                    <!-- Logos -->
                    @if($certSettings->show_company_logo && isset($companyLogoPath) && $companyLogoPath)
                        <div class="logo-section-left">
                            <img src="{{ asset('storage/' . $placement->company->logo) }}" alt="Company Logo">
                        </div>
                    @endif

                    @if($certSettings->show_school_logo && isset($schoolLogoPath) && $schoolLogoPath)
                        <div class="logo-section-right">
                            <img src="{{ asset('storage/' . $placement->student->school->logo) }}" alt="School Logo">
                        </div>
                    @endif

                    <div class="cert-content">
                        <div class="cert-header">
                            <div class="cert-title">SERTIFIKAT</div>
                            <div class="cert-number">NOMOR: {{ $certificateNumber }}</div>
                        </div>

                        <div class="cert-intro">Sertifikat ini diberikan kepada:</div>
                        <div class="cert-name">{{ $student->user->name }}</div>

                        <div class="position-section">
                            <div class="position-intro">Telah melaksanakan program magang sebagai:</div>
                            <div class="position-badge">{{ $placement->department ?? 'Staf Magang' }}</div>
                        </div>

                        <div class="cert-description">
                            di Divisi {{ $placement->department ?? 'Umum' }} – <span
                                class="company-name">{{ $company->name }}</span>,
                            selama periode {{ $startDate }} s.d. {{ $endDate }}.
                            Dengan ini dinyatakan telah menyelesaikan program magang dengan baik dan
                            menunjukkan sikap profesional serta kemampuan kerja yang baik.
                        </div>

                        <div class="sig-section">
                            <div class="sig-box">
                                <div class="sig-line"></div>
                                <div class="sig-name">
                                    {{ $mentor->name ?? $company->contact_person ?? 'Pembimbing Industri' }}
                                </div>
                                <div class="sig-title">Pembimbing Industri</div>
                            </div>
                            <div class="medal-center">
                                <svg width="50" height="65" viewBox="0 0 60 80">
                                    <path d="M20,40 L10,80 L30,65 L50,80 L40,40 Z" fill="#2b7a78" />
                                    <circle cx="30" cy="30" r="25" fill="#d4af37" stroke="#b8922d" stroke-width="2" />
                                    <circle cx="30" cy="30" r="18" fill="none" stroke="#b8922d" stroke-width="1" />
                                </svg>
                            </div>
                            <div class="sig-box">
                                <div class="sig-line"></div>
                                <div class="sig-name">{{ $company->contact_person ?? 'Pimpinan Perusahaan' }}</div>
                                <div class="sig-title">{{ $company->name }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page 2 -->
            <div class="page-container" :class="{ 'active': currentPage === 2 }">
                <div class="certificate-page">
                    <!-- Waves -->
                    <svg class="wave-top-right" viewBox="0 0 200 160" preserveAspectRatio="none">
                        <path d="M200,0 L200,160 Q160,120 144,80 T80,40 Q40,20 0,0 Z" fill="#2b7a78" opacity="0.9" />
                        <path d="M200,0 L200,145 Q168,112 152,72 T96,32 Q56,12 16,0 Z" fill="#3aa8a5" opacity="0.7" />
                    </svg>
                    <svg class="wave-bottom-left" viewBox="0 0 200 160" preserveAspectRatio="none">
                        <path d="M0,160 L0,0 Q40,40 56,80 T120,120 Q160,140 200,160 Z" fill="#2b7a78" opacity="0.9" />
                        <path d="M0,160 L0,16 Q32,48 48,88 T104,128 Q144,148 184,160 Z" fill="#3aa8a5" opacity="0.7" />
                    </svg>

                    <div class="cert-content">
                        <div class="page2-header">
                            <div class="page2-title">DAFTAR NILAI MAGANG</div>
                            <div class="page2-subtitle">Praktik Kerja Lapangan (PKL)</div>
                        </div>

                        <div class="info-grid">
                            <div class="info-row">
                                <span class="info-label">Nama Lengkap</span>
                                <span class="info-value">: {{ $student->user->name }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Perusahaan</span>
                                <span class="info-value">: {{ $company->name }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">NIS</span>
                                <span class="info-value">: {{ $student->nis ?? '-' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Periode</span>
                                <span class="info-value">: {{ $startDate }} - {{ $endDate }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Kelas / Sekolah</span>
                                <span class="info-value">: {{ $student->class->name ?? '-' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Durasi</span>
                                <span class="info-value">: {{ $durationDays }} Hari ({{ $durationWeeks }} Minggu)</span>
                            </div>
                        </div>

                        <table class="score-table">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>Aspek Penilaian</th>
                                    <th>Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach($scores as $aspect => $score)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $aspect }}</td>
                                        <td>{{ $score }}</td>
                                    </tr>
                                @endforeach
                                <tr class="total-row">
                                    <td colspan="2">Nilai Rata-rata</td>
                                    <td>{{ $avgScore }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="grade-row">
                            <div class="grade-box">
                                <div class="grade-label">Nilai Akhir</div>
                                <div class="grade-value">{{ $grade }}</div>
                            </div>
                            <div class="predikat-box">
                                <div class="predikat-label">Predikat</div>
                                <div class="predikat-value">{{ $predikat }}</div>
                            </div>
                        </div>

                        <div class="page2-footer">
                            Diterbitkan pada {{ $issueDate }} • {{ $issueCity }} • PKL Portal System
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info text -->
        <p style="text-align: center; color: rgba(255,255,255,0.5); font-size: 12px;">
            Klik "Lihat PDF" untuk preview dalam PDF atau "Download PDF" untuk mengunduh sertifikat
        </p>
    </div>
</body>

</html>