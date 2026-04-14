<x-print-layout :title="$title" :downloadUrl="$downloadUrl" paperSize="custom" orientation="landscape">
    @push('styles')
        <style>
            body {
                background: #f3f4f6;
            }

            .preview-note {
                text-align: center;
                margin-bottom: 20px;
                color: #6b7280;
                font-size: 12px;
            }

            .cards-container {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 20px;
            }

            .card-wrapper {
                background: white;
                border-radius: 8px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                overflow: hidden;
            }

            .card-front {
                width: 85.6mm;
                height: 54mm;
                background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #06b6d4 100%);
                position: relative;
                overflow: hidden;
                padding: 3mm;
                color: white;
                font-family: 'Segoe UI', sans-serif;
                font-size: 7px;
            }

            .card-front::before {
                content: '';
                position: absolute;
                top: -20mm;
                right: -20mm;
                width: 50mm;
                height: 50mm;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 50%;
            }

            .card-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 2mm;
            }

            .school-name {
                font-size: 6px;
                opacity: 0.9;
                max-width: 45mm;
                line-height: 1.3;
            }

            .card-title {
                background: rgba(255, 255, 255, 0.2);
                padding: 1mm 2mm;
                border-radius: 2mm;
                font-size: 5px;
                font-weight: bold;
                letter-spacing: 0.5px;
            }

            .student-info {
                display: flex;
                gap: 3mm;
                align-items: center;
            }

            .photo-placeholder {
                width: 18mm;
                height: 22mm;
                background: white;
                border-radius: 2mm;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #1e3a8a;
                font-size: 20px;
                font-weight: bold;
                flex-shrink: 0;
            }

            .details {
                flex: 1;
            }

            .student-name {
                font-size: 10px;
                font-weight: bold;
                margin-bottom: 1mm;
                line-height: 1.2;
            }

            .detail-row {
                display: flex;
                margin-bottom: 0.5mm;
            }

            .detail-label {
                width: 12mm;
                opacity: 0.8;
                font-size: 6px;
            }

            .detail-value {
                font-size: 6px;
                font-weight: 500;
            }

            .qr-section {
                position: absolute;
                bottom: 3mm;
                right: 3mm;
                text-align: center;
            }

            .qr-code {
                width: 15mm;
                height: 15mm;
                background: white;
                padding: 1mm;
                border-radius: 1mm;
            }

            .qr-code img {
                width: 100%;
                height: 100%;
            }

            .valid-until {
                font-size: 5px;
                opacity: 0.8;
                margin-top: 1mm;
            }

            .company-badge {
                position: absolute;
                bottom: 3mm;
                left: 3mm;
                background: rgba(255, 255, 255, 0.2);
                padding: 1.5mm 2mm;
                border-radius: 2mm;
                max-width: 40mm;
            }

            .company-badge .label {
                font-size: 5px;
                opacity: 0.8;
            }

            .company-badge .value {
                font-size: 6px;
                font-weight: bold;
            }

            /* Card Back */
            .card-back {
                width: 85.6mm;
                height: 54mm;
                background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
                padding: 3mm;
                color: white;
                font-family: 'Segoe UI', sans-serif;
                font-size: 6px;
            }

            .back-header {
                text-align: center;
                font-weight: bold;
                font-size: 7px;
                margin-bottom: 2mm;
                padding-bottom: 1mm;
                border-bottom: 0.5px solid rgba(255, 255, 255, 0.3);
            }

            .terms-list {
                font-size: 5px;
                line-height: 1.4;
                opacity: 0.9;
            }

            .terms-list li {
                margin-bottom: 1mm;
            }

            .back-footer {
                position: absolute;
                bottom: 3mm;
                left: 3mm;
                right: 3mm;
                text-align: center;
                font-size: 5px;
                opacity: 0.7;
            }

            @media print {
                body {
                    background: white;
                }

                .preview-note {
                    display: none;
                }

                .card-wrapper {
                    box-shadow: none;
                    margin: 0;
                }
            }
        </style>
    @endpush

    <div class="preview-note">
        <p>🎴 Kartu berukuran standar kartu kredit (85.6mm x 54mm) - siap dicetak dan dilaminasi</p>
    </div>

    <div class="cards-container">
        <!-- Front Card -->
        <div class="card-wrapper">
            <div class="card-front">
                <div class="card-header">
                    <div class="school-name">{{ $student->school->name ?? 'Sekolah Menengah Kejuruan' }}</div>
                    <div class="card-title">KARTU PKL</div>
                </div>

                <div class="student-info">
                    <div class="photo-placeholder">
                        {{ strtoupper(substr($student->user->name, 0, 2)) }}
                    </div>
                    <div class="details">
                        <div class="student-name">{{ $student->user->name }}</div>
                        <div class="detail-row">
                            <span class="detail-label">NIS</span>
                            <span class="detail-value">: {{ $student->nis ?? '-' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Kelas</span>
                            <span class="detail-value">: {{ $student->class->name ?? '-' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Jurusan</span>
                            <span class="detail-value">: {{ $student->class->major ?? '-' }}</span>
                        </div>
                        @if($placement)
                            <div class="detail-row">
                                <span class="detail-label">Periode</span>
                                <span class="detail-value">: {{ $placement->start_date->format('d/m/y') }} -
                                    {{ $placement->end_date->format('d/m/y') }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                @if($placement)
                    <div class="company-badge">
                        <div class="label">Tempat PKL:</div>
                        <div class="value">{{ Str::limit($placement->company->name, 30) }}</div>
                    </div>
                @endif

                <div class="qr-section">
                    <div class="qr-code">
                        <img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="QR Code">
                    </div>
                    @if($placement)
                        <div class="valid-until">s/d {{ $placement->end_date->format('d/m/Y') }}</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Back Card -->
        <div class="card-wrapper">
            <div class="card-back">
                <div class="back-header">KETENTUAN PENGGUNAAN KARTU</div>
                <ol class="terms-list">
                    <li>Kartu ini merupakan identitas resmi siswa PKL</li>
                    <li>Wajib dibawa saat melaksanakan kegiatan PKL</li>
                    <li>Scan QR Code untuk verifikasi kehadiran</li>
                    <li>Jika hilang, segera lapor ke sekolah</li>
                    <li>Tidak boleh dipinjamkan ke orang lain</li>
                    <li>Kartu berlaku selama periode PKL</li>
                </ol>
                <div class="back-footer">
                    PKL Portal System | {{ now()->year }}
                </div>
            </div>
        </div>
    </div>
</x-print-layout>