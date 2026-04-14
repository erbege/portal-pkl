<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Sertifikat PKL - {{ $placement->student->user->name }}</title>
    <style>
        @page {
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .certificate {
            width: 100%;
            min-height: 100vh;
            padding: 30px;
            position: relative;
        }

        .certificate-inner {
            background: white;
            border: 8px solid #d4af37;
            border-radius: 15px;
            padding: 40px;
            position: relative;
            min-height: calc(100vh - 60px);
        }

        .corner-decoration {
            position: absolute;
            width: 80px;
            height: 80px;
            border: 4px solid #d4af37;
        }

        .corner-tl {
            top: 15px;
            left: 15px;
            border-right: none;
            border-bottom: none;
        }

        .corner-tr {
            top: 15px;
            right: 15px;
            border-left: none;
            border-bottom: none;
        }

        .corner-bl {
            bottom: 15px;
            left: 15px;
            border-right: none;
            border-top: none;
        }

        .corner-br {
            bottom: 15px;
            right: 15px;
            border-left: none;
            border-top: none;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header .logo {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .header h1 {
            font-size: 32px;
            color: #4f46e5;
            letter-spacing: 8px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .header .subtitle {
            font-size: 14px;
            color: #666;
            letter-spacing: 3px;
        }

        .divider {
            width: 200px;
            height: 3px;
            background: linear-gradient(to right, transparent, #d4af37, transparent);
            margin: 20px auto;
        }

        .intro {
            text-align: center;
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .recipient-name {
            text-align: center;
            font-size: 36px;
            font-weight: bold;
            color: #1e293b;
            margin: 20px 0;
            font-family: 'DejaVu Serif', Georgia, serif;
        }

        .details-table {
            width: 60%;
            margin: 25px auto;
        }

        .details-table td {
            padding: 5px 10px;
            font-size: 12px;
        }

        .details-table .label {
            color: #666;
            text-align: right;
            width: 45%;
        }

        .details-table .value {
            font-weight: 600;
            color: #1e293b;
        }

        .achievement {
            text-align: center;
            margin: 30px 0;
        }

        .achievement p {
            font-size: 13px;
            color: #666;
            line-height: 1.8;
        }

        .grade-badge {
            display: inline-block;
            background: linear-gradient(135deg, #d4af37, #f4d03f);
            color: #1e293b;
            font-size: 48px;
            font-weight: bold;
            width: 100px;
            height: 100px;
            line-height: 100px;
            border-radius: 50%;
            margin: 15px 0;
            box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);
        }

        .predikat {
            font-size: 18px;
            font-weight: bold;
            color: #16a34a;
            letter-spacing: 3px;
        }

        .signatures {
            display: table;
            width: 100%;
            margin-top: 40px;
        }

        .signature-box {
            display: table-cell;
            width: 33%;
            text-align: center;
            vertical-align: top;
        }

        .signature-box .title {
            font-size: 11px;
            color: #666;
            margin-bottom: 50px;
        }

        .signature-box .name {
            font-size: 12px;
            font-weight: bold;
            border-top: 1px solid #333;
            padding-top: 5px;
            display: inline-block;
            min-width: 150px;
        }

        .footer {
            position: absolute;
            bottom: 25px;
            left: 0;
            right: 0;
            text-align: center;
        }

        .footer .doc-id {
            font-size: 9px;
            color: #999;
        }

        .footer .date {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="certificate">
        <div class="certificate-inner">
            <div class="corner-decoration corner-tl"></div>
            <div class="corner-decoration corner-tr"></div>
            <div class="corner-decoration corner-bl"></div>
            <div class="corner-decoration corner-br"></div>

            <div class="header">
                <div class="logo">🎓</div>
                <h1>Sertifikat</h1>
                <div class="subtitle">PRAKTIK KERJA LAPANGAN</div>
            </div>

            <div class="divider"></div>

            <div class="intro">
                Dengan ini menyatakan bahwa
            </div>

            <div class="recipient-name">
                {{ $placement->student->user->name }}
            </div>

            <table class="details-table">
                <tr>
                    <td class="label">NIS</td>
                    <td class="value">: {{ $placement->student->nis ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Kelas</td>
                    <td class="value">: {{ $placement->student->class->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Sekolah</td>
                    <td class="value">: {{ $placement->student->school->name ?? '-' }}</td>
                </tr>
            </table>

            <div class="achievement">
                <p>
                    Telah menyelesaikan Praktik Kerja Lapangan (PKL) di<br>
                    <strong style="font-size: 16px; color: #4f46e5;">{{ $placement->company->name }}</strong><br>
                    pada periode {{ $placement->start_date->format('d M Y') }} sampai
                    {{ $placement->end_date->format('d M Y') }}<br>
                    selama {{ $placement->duration_days }} hari kerja dengan hasil:
                </p>

                <div class="grade-badge">{{ $grade }}</div>

                <div class="predikat">
                    {{ $avgScore >= 90 ? 'SANGAT BAIK' : ($avgScore >= 80 ? 'BAIK' : ($avgScore >= 70 ? 'CUKUP' : 'LULUS')) }}
                </div>
                @if($avgScore)
                    <p style="margin-top: 10px;">Nilai: {{ $avgScore }}/100</p>
                @endif
            </div>

            <div class="signatures">
                <div class="signature-box">
                    <div class="title">Pembimbing Industri</div>
                    <div class="name">_________________</div>
                </div>
                <div class="signature-box">
                    <div class="title">{{ $placement->company->leader_position ?? 'Direktur/Pimpinan' }}</div>
                    <div class="name">{{ $placement->company->leader_name ?? $placement->company->name }}</div>
                </div>
                <div class="signature-box">
                    <div class="title">Kepala Sekolah</div>
                    <div class="name">_________________</div>
                </div>
            </div>

            <div class="footer">
                <div class="date">
                    Diterbitkan pada {{ now()->format('d F Y') }}
                </div>
                <div class="doc-id">
                    ID: PKL-{{ $placement->id }}-{{ now()->format('Ymd') }}
                </div>
            </div>
        </div>
    </div>
</body>

</html>