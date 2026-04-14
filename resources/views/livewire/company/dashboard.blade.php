<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(!$company)
            <div
                class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded mb-6 flex items-center gap-2">
                <x-icon name="exclamation-triangle" class="w-5 h-5" />
                Data perusahaan tidak ditemukan. Hubungi administrator.
            </div>
        @else
            <!-- Header -->
            <div
                class="bg-gradient-to-r from-cyan-600 via-teal-600 to-green-600 overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <div class="p-6 text-white">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-16 h-16 rounded-lg bg-white/20 flex items-center justify-center text-2xl font-bold">
                                {{ strtoupper(substr($company->name, 0, 2)) }}
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold">{{ $company->name }}</h2>
                                <p class="text-cyan-100">{{ $company->business_field }} | {{ $company->city }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="bg-white/20 rounded-lg px-4 py-2 text-center">
                                <p class="text-2xl font-bold">{{ now()->translatedFormat('H:i') }}</p>
                                <p class="text-xs text-cyan-100">{{ now()->translatedFormat('l, d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <!-- Stats Cards -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 border-l-4 border-green-500">
                    <p class="text-sm text-gray-500">Kuota Tersedia</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['available_quota'] ?? 0 }}</p>
                </div>
                <a href="{{ route('company.interns') }}"
                    class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 border-l-4 border-blue-500 hover:shadow-xl hover:scale-[1.02] transition-all cursor-pointer">
                    <p class="text-sm text-gray-500">Magang Aktif</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $stats['active_interns'] ?? 0 }}</p>
                </a>
                <a href="{{ route('company.applications') }}"
                    class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 border-l-4 border-yellow-500 hover:shadow-xl hover:scale-[1.02] transition-all cursor-pointer">
                    <p class="text-sm text-gray-500">Lamaran Pending</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending_applications'] ?? 0 }}</p>
                </a>
                <a href="{{ route('company.dispensations') }}" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 border-l-4 border-indigo-500 hover:shadow-xl hover:scale-[1.02] transition-all cursor-pointer">
                    <p class="text-sm text-gray-500">Dispensasi</p>
                    <p class="text-2xl font-bold text-indigo-600">{{ $stats['pending_dispensations'] ?? 0 }}</p>
                </a>
                <a href="{{ route('company.interns') }}"
                    class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 border-l-4 border-purple-500 hover:shadow-xl hover:scale-[1.02] transition-all cursor-pointer">
                    <p class="text-sm text-gray-500">PKL Selesai</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $stats['completed_interns'] ?? 0 }}</p>
                </a>
            </div>

            <!-- Charts Row 1 -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Weekly Attendance Chart -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <x-icon name="chart-bar" class="w-5 h-5 text-cyan-500" />
                        Kehadiran 7 Hari Terakhir
                    </h3>
                    <div class="h-64">
                        <canvas id="weeklyAttendanceChart"></canvas>
                    </div>
                </div>

                <!-- Attendance Distribution Donut -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <x-icon name="chart-pie" class="w-5 h-5 text-teal-500" />
                        Distribusi Kehadiran Bulan Ini
                    </h3>
                    <div class="h-64 flex items-center justify-center">
                        <canvas id="attendanceDonutChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Charts Row 2 -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <!-- Monthly Trend Line Chart -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <x-icon name="arrow-trending-up" class="w-5 h-5 text-green-500" />
                        Tren Kehadiran Bulanan
                    </h3>
                    <div class="h-48">
                        <canvas id="monthlyTrendChart"></canvas>
                    </div>
                </div>

                <!-- Assessment Score Distribution -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <x-icon name="academic-cap" class="w-5 h-5 text-purple-500" />
                        Distribusi Nilai
                    </h3>
                    <div class="h-48">
                        <canvas id="gradeDistributionChart"></canvas>
                    </div>
                </div>

                <!-- Journal Status -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <x-icon name="document-text" class="w-5 h-5 text-indigo-500" />
                        Status Jurnal
                    </h3>
                    <div class="h-48">
                        <canvas id="journalStatusChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Intern Progress & Score Averages -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Intern Progress Chart -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <x-icon name="users" class="w-5 h-5 text-blue-500" />
                        Progress PKL Magang
                    </h3>
                    <div class="h-64">
                        <canvas id="internProgressChart"></canvas>
                    </div>
                </div>

                <!-- Score Category Radar -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <x-icon name="star" class="w-5 h-5 text-yellow-500" />
                        Rata-rata Skor Per Kategori
                    </h3>
                    <div class="h-64 flex items-center justify-center">
                        <canvas id="scoreRadarChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Content Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Pending Applications -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Lamaran Baru</h3>
                        <a href="{{ route('company.applications') }}"
                            class="text-cyan-600 hover:text-cyan-800 text-sm">Lihat Semua →</a>
                    </div>
                    @if(count($pendingApplications) > 0)
                        <div class="space-y-3">
                            @foreach($pendingApplications as $app)
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-gradient-to-r from-cyan-500 to-teal-500 flex items-center justify-center text-white font-bold">
                                            {{ strtoupper(substr($app->student->user->name ?? '?', 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white text-sm">
                                                {{ $app->student->user->name ?? '-' }}</p>
                                            <p class="text-xs text-gray-500">{{ $app->student->class->name ?? '-' }} |
                                                {{ $app->student->school->name ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('company.applications') }}"
                                        class="px-3 py-1 bg-cyan-100 text-cyan-700 rounded-lg text-sm hover:bg-cyan-200">
                                        Review
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-6">Tidak ada lamaran pending</p>
                    @endif
                </div>

                <!-- Today's Attendance -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Kehadiran Hari Ini</h3>
                        <a href="{{ route('company.attendance') }}" class="text-cyan-600 hover:text-cyan-800 text-sm">Lihat
                            Semua →</a>
                    </div>
                    @if(count($todayAttendance) > 0)
                        <div class="space-y-2">
                            @foreach($todayAttendance as $att)
                                <div class="flex items-center justify-between p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="w-2 h-2 rounded-full {{ $att->status === 'present' ? 'bg-green-500' : ($att->status === 'late' ? 'bg-yellow-500' : 'bg-red-500') }}"></span>
                                        <span
                                            class="text-sm text-gray-900 dark:text-white">{{ $att->student->user->name ?? '-' }}</span>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $att->check_in ?? '-' }} - {{ $att->check_out ?? '-' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-6">Belum ada kehadiran hari ini</p>
                    @endif
                </div>
            </div>

            <!-- Active Interns Section -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Magang Aktif</h3>
                    <a href="{{ route('company.interns') }}" class="text-cyan-600 hover:text-cyan-800 text-sm">Lihat Semua
                        →</a>
                </div>
                @if(count($activeInterns) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($activeInterns as $intern)
                            <div
                                class="p-4 bg-gradient-to-br from-gray-50 to-cyan-50 dark:from-gray-700 dark:to-gray-700 rounded-lg">
                                <div class="flex items-center gap-3 mb-3">
                                    <div
                                        class="w-12 h-12 rounded-full bg-gradient-to-r from-cyan-500 to-teal-500 flex items-center justify-center text-white font-bold">
                                        {{ strtoupper(substr($intern->student->user->name ?? '?', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">
                                            {{ $intern->student->user->name ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">Pembimbing: {{ $intern->supervisor?->user->name ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <div class="flex justify-between text-xs text-gray-500 mb-1">
                                        <span>Progress</span>
                                        <span>{{ $intern->progress_percentage }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-cyan-500 to-teal-500 rounded-full h-2"
                                            style="width: {{ $intern->progress_percentage }}%"></div>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500">
                                    {{ $intern->start_date?->format('d M') }} - {{ $intern->end_date?->format('d M Y') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-6">Belum ada magang aktif</p>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Aksi Cepat</h3>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    <a href="{{ route('company.applications') }}"
                        class="p-4 bg-yellow-50 hover:bg-yellow-100 dark:bg-yellow-900/20 rounded-lg text-center transition">
                        <x-icon name="clipboard-document-list" class="w-8 h-8 mx-auto text-yellow-600 mb-2" />
                        <p class="font-medium text-gray-900 dark:text-white text-sm">Review Lamaran</p>
                    </a>
                    <a href="{{ route('company.journals') }}"
                        class="p-4 bg-purple-50 hover:bg-purple-100 dark:bg-purple-900/20 rounded-lg text-center transition">
                        <x-icon name="document-text" class="w-8 h-8 mx-auto text-purple-600 mb-2" />
                        <p class="font-medium text-gray-900 dark:text-white text-sm">Review Jurnal</p>
                    </a>
                    <a href="{{ route('company.assessments') }}"
                        class="p-4 bg-green-50 hover:bg-green-100 dark:bg-green-900/20 rounded-lg text-center transition">
                        <x-icon name="chart-bar" class="w-8 h-8 mx-auto text-green-600 mb-2" />
                        <p class="font-medium text-gray-900 dark:text-white text-sm">Penilaian</p>
                    </a>
                    <a href="{{ route('company.attendance') }}"
                        class="p-4 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 rounded-lg text-center transition">
                        <x-icon name="check-circle" class="w-8 h-8 mx-auto text-blue-600 mb-2" />
                        <p class="font-medium text-gray-900 dark:text-white text-sm">Kehadiran</p>
                    </a>
                    <a href="{{ route('company.qr') }}"
                        class="p-4 bg-cyan-50 hover:bg-cyan-100 dark:bg-cyan-900/20 rounded-lg text-center transition">
                        <x-icon name="qr-code" class="w-8 h-8 mx-auto text-cyan-600 mb-2" />
                        <p class="font-medium text-gray-900 dark:text-white text-sm">QR Code</p>
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

@if($company)
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const isDark = document.documentElement.classList.contains('dark');
                const textColor = isDark ? '#e5e7eb' : '#374151';
                const gridColor = isDark ? '#374151' : '#e5e7eb';

                Chart.defaults.color = textColor;
                Chart.defaults.borderColor = gridColor;

                // Weekly Attendance Stacked Bar Chart
                const weeklyCtx = document.getElementById('weeklyAttendanceChart');
                if (weeklyCtx) {
                    const weeklyData = @json($weeklyAttendance);
                    new Chart(weeklyCtx, {
                        type: 'bar',
                        data: {
                            labels: weeklyData.map(d => d.day + '\n' + d.date),
                            datasets: [
                                {
                                    label: 'Hadir',
                                    data: weeklyData.map(d => d.present),
                                    backgroundColor: 'rgba(34, 197, 94, 0.8)',
                                    borderRadius: 4
                                },
                                {
                                    label: 'Terlambat',
                                    data: weeklyData.map(d => d.late),
                                    backgroundColor: 'rgba(251, 191, 36, 0.8)',
                                    borderRadius: 4
                                },
                                {
                                    label: 'Tidak Hadir',
                                    data: weeklyData.map(d => d.absent),
                                    backgroundColor: 'rgba(239, 68, 68, 0.8)',
                                    borderRadius: 4
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'bottom' } },
                            scales: {
                                x: { stacked: true },
                                y: { stacked: true, beginAtZero: true }
                            }
                        }
                    });
                }

                // Attendance Distribution Donut
                const donutCtx = document.getElementById('attendanceDonutChart');
                if (donutCtx) {
                    const distData = @json($attendanceDistribution);
                    new Chart(donutCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Hadir', 'Terlambat', 'Absen', 'Sakit', 'Izin'],
                            datasets: [{
                                data: [distData.present, distData.late, distData.absent, distData.sick, distData.permission],
                                backgroundColor: [
                                    'rgba(34, 197, 94, 0.8)',
                                    'rgba(251, 191, 36, 0.8)',
                                    'rgba(239, 68, 68, 0.8)',
                                    'rgba(59, 130, 246, 0.8)',
                                    'rgba(168, 85, 247, 0.8)'
                                ],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '60%',
                            plugins: {
                                legend: { position: 'right' }
                            }
                        }
                    });
                }

                // Monthly Trend Line Chart
                const trendCtx = document.getElementById('monthlyTrendChart');
                if (trendCtx) {
                    const trendData = @json($monthlyTrends);
                    new Chart(trendCtx, {
                        type: 'line',
                        data: {
                            labels: trendData.map(d => d.week),
                            datasets: [{
                                label: 'Tingkat Kehadiran (%)',
                                data: trendData.map(d => d.rate),
                                borderColor: 'rgba(20, 184, 166, 1)',
                                backgroundColor: 'rgba(20, 184, 166, 0.2)',
                                fill: true,
                                tension: 0.4,
                                pointRadius: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: { beginAtZero: true, max: 100 }
                            }
                        }
                    });
                }

                // Grade Distribution Bar
                const gradeCtx = document.getElementById('gradeDistributionChart');
                if (gradeCtx) {
                    const gradeData = @json($assessmentScores['grades'] ?? []);
                    new Chart(gradeCtx, {
                        type: 'bar',
                        data: {
                            labels: ['A', 'B', 'C', 'D', 'E'],
                            datasets: [{
                                label: 'Jumlah',
                                data: [gradeData.A || 0, gradeData.B || 0, gradeData.C || 0, gradeData.D || 0, gradeData.E || 0],
                                backgroundColor: [
                                    'rgba(34, 197, 94, 0.8)',
                                    'rgba(59, 130, 246, 0.8)',
                                    'rgba(251, 191, 36, 0.8)',
                                    'rgba(249, 115, 22, 0.8)',
                                    'rgba(239, 68, 68, 0.8)'
                                ],
                                borderRadius: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                        }
                    });
                }

                // Journal Status Horizontal Bar
                const journalCtx = document.getElementById('journalStatusChart');
                if (journalCtx) {
                    const journalData = @json($journalStats);
                    new Chart(journalCtx, {
                        type: 'bar',
                        data: {
                            labels: ['Draft', 'Dikirim', 'Reviewed', 'Revisi'],
                            datasets: [{
                                label: 'Jumlah',
                                data: [journalData.draft, journalData.submitted, journalData.reviewed, journalData.revision],
                                backgroundColor: [
                                    'rgba(156, 163, 175, 0.8)',
                                    'rgba(251, 191, 36, 0.8)',
                                    'rgba(34, 197, 94, 0.8)',
                                    'rgba(249, 115, 22, 0.8)'
                                ],
                                borderRadius: 6
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: { x: { beginAtZero: true } }
                        }
                    });
                }

                // Intern Progress Horizontal Bar Chart
                const progressCtx = document.getElementById('internProgressChart');
                if (progressCtx) {
                    const progressData = @json($internProgress);
                    new Chart(progressCtx, {
                        type: 'bar',
                        data: {
                            labels: progressData.map(d => d.name),
                            datasets: [{
                                label: 'Progress (%)',
                                data: progressData.map(d => d.progress),
                                backgroundColor: progressData.map(d => {
                                    if (d.progress >= 80) return 'rgba(34, 197, 94, 0.8)';
                                    if (d.progress >= 50) return 'rgba(59, 130, 246, 0.8)';
                                    if (d.progress >= 25) return 'rgba(251, 191, 36, 0.8)';
                                    return 'rgba(156, 163, 175, 0.8)';
                                }),
                                borderRadius: 4
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: { x: { beginAtZero: true, max: 100 } }
                        }
                    });
                }

                // Score Radar Chart
                const radarCtx = document.getElementById('scoreRadarChart');
                if (radarCtx) {
                    const scoreData = @json($assessmentScores['averages'] ?? []);
                    new Chart(radarCtx, {
                        type: 'radar',
                        data: {
                            labels: ['Sikap', 'Keterampilan', 'Pengetahuan'],
                            datasets: [{
                                label: 'Rata-rata Skor',
                                data: [scoreData.attitude || 0, scoreData.skill || 0, scoreData.knowledge || 0],
                                backgroundColor: 'rgba(20, 184, 166, 0.2)',
                                borderColor: 'rgba(20, 184, 166, 1)',
                                pointBackgroundColor: 'rgba(20, 184, 166, 1)',
                                pointBorderColor: '#fff',
                                pointHoverBackgroundColor: '#fff',
                                pointHoverBorderColor: 'rgba(20, 184, 166, 1)'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                r: {
                                    beginAtZero: true,
                                    max: 100,
                                    ticks: { stepSize: 20 }
                                }
                            },
                            plugins: { legend: { display: false } }
                        }
                    });
                }
            });
        </script>
    @endpush
@endif