<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Sertifikat PKL - {{ $student->user->name }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'DejaVu Sans', Arial, sans-serif;
            background: white;
            font-size: 0;
            /* Prevent whitespace issues */
        }

        .page {
            width: 100%;
            height: 209mm;
            /* A4 Landscape 210mm - 1mm safe buffer */
            position: relative;
            overflow: hidden;
            page-break-after: always;
            page-break-inside: avoid;
            /* background: #f8fafb; */
            background: white;
            margin: 0;
            font-size: 12px;
            /* Reset font size */
        }

        .page:last-child {
            page-break-after: avoid;
        }

        /* Wave decorations */
        .wave-top-right {
            position: absolute;
            top: 0;
            right: 0;
            width: 250px;
            height: 200px;
        }

        .wave-bottom-left {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 250px;
            height: 200px;
        }

        /* Content container */
        .content {
            position: relative;
            z-index: 10;
            padding: 20mm 30mm;
            height: 100%;
        }

        /* Header */
        .header {
            text-align: center;
            /* margin-bottom handled by table */
        }

        .title {
            font-size: 38px;
            font-weight: bold;
            color:
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
            /* font-style: italic;
            text-decoration: underline;
            text-decoration-thickness: 3px;
            text-underline-offset: 8px; */
            letter-spacing: 5px;
            margin-bottom: 5px;
        }

        .cert-number {
            font-size: 14px;
            color: #333;
            letter-spacing: 1px;
        }

        /* Intro text */
        .intro {
            text-align: center;
            font-size: 14px;
            color: #444;
            margin: 10px 0 5px;
        }

        /* Recipient name */
        .recipient-name {
            text-align: center;
            font-size: 36px;
            font-weight: bold;
            color:
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
            font-style: italic;
            margin: 10px 0;
            font-family: 'DejaVu Serif', Georgia, serif;
            text-decoration: underline;
            text-decoration-thickness: 3px;
            text-underline-offset: 8px;
        }

        /* Position badge */
        .position-section {
            text-align: center;
            margin: 10px 0;
        }

        .position-intro {
            font-size: 13px;
            color: #444;
            margin-bottom: 5px;
        }

        .position-badge {
            display: inline-block;
            position: relative;
            padding: 10px 40px;
            background: #f5f5f5;
            border: 2px solid
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
            border-radius: 0;
            font-size: 16px;
            font-weight: bold;
            color:
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
            margin-top: 20px;
        }

        .position-badge::before,
        .position-badge::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 30px;
            height: 2px;
            background:
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
        }

        .position-badge::before {
            left: -35px;
            transform: translateY(-50%);
        }

        .position-badge::after {
            right: -35px;
            transform: translateY(-50%);
        }

        /* Description */
        .description {
            text-align: center;
            font-size: 13px;
            color: #333;
            line-height: 1.5;
            max-width: 600px;
            margin: 10px auto;
        }

        .company-highlight {
            font-weight: bold;
            color:
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
        }

        /* Signature section */
        .signature-section {
            width: 100%;
            margin-top: 60px;
        }

        .signature-table {
            width: 100%;
            table-layout: fixed;
        }

        .signature-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: bottom;
            padding: 0 20px;
        }

        .signature-name {
            font-size: 14px;
            font-weight: bold;
            color: #333;
            margin-bottom: 3px;
        }

        .signature-title {
            font-size: 11px;
            color: #666;
        }

        .signature-line {
            width: 150px;
            height: 1px;
            background: #333;
            margin: 40px auto 5px;
        }

        /* Medal decoration */
        .medal {
            text-align: center;
        }

        .medal-icon {
            width: 60px;
            height: 80px;
        }

        /* Page 2 - Score Table */
        .page2-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .page2-title {
            font-size: 28px;
            font-weight: bold;
            color:
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .page2-subtitle {
            font-size: 12px;
            color: #666;
        }

        /* Student info */
        .student-info {
            display: table;
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }

        .student-info-row {
            display: table-row;
        }

        .student-info td {
            padding: 3px 8px;
            font-size: 10px;
        }

        .student-info .label {
            width: 150px;
            color: #666;
        }

        .student-info .value {
            font-weight: 600;
            color: #333;
        }

        /* Score table */
        .score-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .score-table th {
            background:
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
            color: white;
            padding: 6px 10px;
            text-align: left;
            font-size: 10px;
            font-weight: 600;
        }

        .score-table th:last-child {
            text-align: center;
            width: 100px;
        }

        .score-table td {
            padding: 5px 10px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 10px;
        }

        .score-table td:last-child {
            text-align: center;
            font-weight: 600;
        }

        .score-table tr:nth-child(even) {
            background: #f8f9fa;
        }

        .score-table .total-row {
            background: whitesmoke !important;
        }

        .score-table .total-row td {
            font-weight: bold;
            font-size: 11px;
            border-top: 2px solid
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
        }

        /* Grade section */
        /* Replaced by inline style or standard table classes */
        .grade-section {
            width: 100%;
            margin-top: 12px;
        }

        /* Grade box removed, using td */

        .grade-display {
            display: inline-block;
            background: linear-gradient(135deg,
                    {{ $certSettings->primary_color ?? '#2b7a78' }}
                    ,
                    {{ $certSettings->secondary_color ?? '#3aa8a5' }}
                );
            color: white;
            padding: 15px 40px;
            border-radius: 10px;
            text-align: center;
        }

        .grade-label {
            font-size: 10px;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .grade-value {
            font-size: 36px;
            font-weight: bold;
        }

        .predikat-display {
            display: inline-block;
            background: #f0f0f0;
            border: 2px solid
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
            padding: 15px 30px;
            border-radius: 10px;
            text-align: center;
        }

        .predikat-label {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .predikat-value {
            font-size: 20px;
            font-weight: bold;
            color:
                {{ $certSettings->primary_color ?? '#2b7a78' }}
            ;
        }

        /* Footer */
        .page2-footer {
            position: absolute;
            bottom: 20mm;
            left: 30mm;
            right: 30mm;
            text-align: center;
            font-size: 10px;
            color: #999;
        }
    </style>
</head>

<body>
    <!-- Page 1: Certificate Information -->
    <div class="page">
        <!-- Wave decoration top-right -->
        <!-- <svg class="wave-top-right" viewBox="0 0 250 200" preserveAspectRatio="none">
            <path d="M250,0 L250,200 Q200,150 180,100 T100,50 Q50,25 0,0 Z" fill="#2b7a78" opacity="0.9" />
            <path d="M250,0 L250,180 Q210,140 190,90 T120,40 Q70,15 20,0 Z" fill="#3aa8a5" opacity="0.7" />
        </svg> -->

        <!-- Wave decoration bottom-left -->
        <!-- <svg class="wave-bottom-left" viewBox="0 0 250 200" preserveAspectRatio="none">
            <path d="M0,200 L0,0 Q50,50 70,100 T150,150 Q200,175 250,200 Z" fill="#2b7a78" opacity="0.9" />
            <path d="M0,200 L0,20 Q40,60 60,110 T130,160 Q180,185 230,200 Z" fill="#3aa8a5" opacity="0.7" />
        </svg> -->

        <div class="content">
            <!-- Header Table / Logo Placement -->
            <table style="width: 100%; margin-bottom: 20px;">
                <tr>
                    <td style="width: 15%; text-align: left; vertical-align: middle;">
                        @if($certSettings->show_company_logo && isset($companyLogoPath) && $companyLogoPath)
                            <img src="{{ $companyLogoPath }}" alt="Company Logo"
                                style="height: 60px; max-width: 150px; object-fit: contain;">
                        @endif
                    </td>
                    <td style="width: 70%; text-align: center; vertical-align: middle;">
                        <!-- <div class="header">
                            <div class="title">{{ $certSettings->certificate_title ?? 'SERTIFIKAT' }}</div>
                            <div class="cert-number">NOMOR: {{ $certificateNumber }}</div>
                        </div> -->
                        &nbsp;
                    </td>
                    <td style="width: 15%; text-align: right; vertical-align: middle;">
                        @if($certSettings->show_school_logo && isset($schoolLogoPath) && $schoolLogoPath)
                            <img src="{{ $schoolLogoPath }}" alt="School Logo"
                                style="height: 60px; max-width: 150px; object-fit: contain;">
                        @endif
                    </td>
                </tr>
            </table>

            <table style="width: 100%; margin-top: 20px; margin-bottom: 40px;">
                <tr>
                    <td style="width: 70%; text-align: center; vertical-align: middle;">
                        <div class="header">
                            <div class="title">{{ $certSettings->certificate_title ?? 'SERTIFIKAT' }}</div>
                            <div class="cert-number">NOMOR: {{ $certificateNumber }}</div>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Body Content Table -->
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                    <td align="center">
                        <div class="intro">Sertifikat ini diberikan kepada:</div>
                    </td>
                </tr>
                <tr>
                    <td align="center">
                        <div class="recipient-name">{{ $student->user->name }}</div>
                    </td>
                </tr>
                <!-- <tr>
                    <td align="center">
                        <div class="position-section">
                            <div class="position-intro">Telah melaksanakan program magang sebagai:</div>
                            <div class="position-badge">{{ $placement->department ?? 'Staf Magang' }}</div>
                        </div>
                    </td>
                </tr> -->
                <!-- <tr>
                    <td align="center">
                        <div class="description">
                            di Divisi {{ $placement->department ?? 'Umum' }} – <span
                                class="company-highlight">{{ $company->name }}</span>,
                            selama periode {{ $startDate }} s.d. {{ $endDate }}.
                            Dengan ini dinyatakan telah menyelesaikan program magang dengan baik dan
                            menunjukkan sikap profesional serta kemampuan kerja yang baik.
                        </div>
                    </td>
                </tr> -->
                <tr>
                    <td align="center">
                        <div class="description">
                            telah melaksanakan Praktek Kerja Lapangan di <span
                                class="company-highlight">{{ $company->name }}</span>,
                            selama periode <strong>{{ $startDate }}</strong> s.d. <strong>{{ $endDate }}</strong>.
                            Dengan ini dinyatakan telah menyelesaikan Praktek Kerja Lapangan dengan baik dan
                            menunjukkan sikap profesional serta kemampuan kerja yang baik.
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Signatures -->
            <div class="signature-section">
                <table class="signature-table">
                    <tr>
                        <td>
                            <div class="signature-line"></div>
                            <div class="signature-name">
                                {{ $mentor->name ?? $company->contact_person ?? 'Pembimbing Industri' }}
                            </div>
                            <div class="signature-title">Pembimbing Industri</div>
                        </td>
                        <!-- <td class="medal"> -->
                        <!-- Medal SVG -->
                        <!-- <svg class="medal-icon" viewBox="0 0 60 80"> -->
                        <!-- Ribbon -->
                        <!-- <path d="M20,40 L10,80 L30,65 L50,80 L40,40 Z"
                                    fill="{{ $certSettings->primary_color ?? '#2b7a78' }}" /> -->
                        <!-- Medal circle -->
                        <!-- <circle cx="30" cy="30" r="25" fill="#d4af37" stroke="#b8922d" stroke-width="2" />
                                <circle cx="30" cy="30" r="18" fill="none" stroke="#b8922d" stroke-width="1" /> -->
                        <!-- </svg> -->
                        <!-- </td> -->
                        <td></td>
                        <td>
                            <div class="signature-line"></div>
                            <div class="signature-name">{{ $company->contact_person ?? 'Pimpinan Perusahaan' }}</div>
                            <div class="signature-title">{{ $company->name }}</div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="page">
        <!-- Wave decorations (same as page 1) -->
        <!-- <svg class="wave-top-right" viewBox="0 0 250 200" preserveAspectRatio="none">
            <path d="M250,0 L250,200 Q200,150 180,100 T100,50 Q50,25 0,0 Z" fill="#2b7a78" opacity="0.9" />
            <path d="M250,0 L250,180 Q210,140 190,90 T120,40 Q70,15 20,0 Z" fill="#3aa8a5" opacity="0.7" />
        </svg> -->

        <!-- <svg class="wave-bottom-left" viewBox="0 0 250 200" preserveAspectRatio="none">
            <path d="M0,200 L0,0 Q50,50 70,100 T150,150 Q200,175 250,200 Z" fill="#2b7a78" opacity="0.9" />
            <path d="M0,200 L0,20 Q40,60 60,110 T130,160 Q180,185 230,200 Z" fill="#3aa8a5" opacity="0.7" />
        </svg> -->

        <div class="content">
            <!-- Header -->
            <div class="page2-header">
                <div class="page2-title">DAFTAR NILAI MAGANG</div>
                <div class="page2-subtitle">Praktik Kerja Lapangan (PKL)</div>
            </div>

            <!-- Student Info -->
            <table class="student-info">
                <tr>
                    <td class="label">Nama Lengkap</td>
                    <td class="value">: {{ $student->user->name }}</td>
                    <td class="label">Perusahaan</td>
                    <td class="value">: {{ $company->name }}</td>
                </tr>
                <tr>
                    <td class="label">NIS</td>
                    <td class="value">: {{ $student->nis ?? '-' }}</td>
                    <td class="label">Periode</td>
                    <td class="value">: {{ $startDate }} - {{ $endDate }}</td>
                </tr>
                <tr>
                    <td class="label">Kelas / Sekolah</td>
                    <td class="value">: {{ $student->class->name ?? '-' }} / {{ $school->name ?? '-' }}</td>
                    <td class="label">Durasi</td>
                    <td class="value">: {{ $durationDays }} Hari ({{ $durationWeeks }} Minggu)</td>
                </tr>
            </table>

            <!-- Score Table -->
            <table class="score-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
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

            <!-- Grade Display -->
            <!-- Grade Display Table -->
            <table class="grade-section" width="100%" border="0" cellspacing="0" cellpadding="0"
                style="margin-top: 15px;">
                <tr>
                    <td width="50%" align="left" valign="middle">
                        <div class="grade-display">
                            <div class="grade-label">Nilai Akhir</div>
                            <div class="grade-value">{{ $grade }}</div>
                        </div>
                    </td>
                    <td width="50%" align="right" valign="middle">
                        <div class="predikat-display">
                            <div class="predikat-label">Predikat</div>
                            <div class="predikat-value">{{ $predikat }}</div>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Page 2 Footer -->
            <div class="page2-footer">
                Diterbitkan pada {{ $issueDate }} • {{ $issueCity }} •
                {{ $certSettings->certificate_footer_text ?? 'PKL Portal System' }}
            </div>
        </div>
    </div>
</body>

</html>