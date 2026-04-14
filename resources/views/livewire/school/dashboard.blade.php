<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 overflow-hidden shadow-xl sm:rounded-lg mb-6">
            <div class="p-6 text-white">
                <h2 class="text-2xl font-bold">
                    @role('school-admin')
                        Dashboard Sekolah
                    @else
                        Dashboard Pembimbing
                    @endrole
                </h2>
                <p class="mt-1 text-blue-100">
                    Selamat datang, {{ Auth::user()->name }}!
                    @if($school)
                        | {{ $school->name }}
                    @endif
                </p>
            </div>
        </div>

        @role('school-admin')
        <!-- School Admin Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <a href="{{ route('school.students.manage') }}" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 hover:shadow-xl hover:scale-[1.02] transition-all cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Siswa</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_students'] ?? 0 }}</p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <x-icon name="users" class="w-6 h-6 text-blue-600" />
                    </div>
                </div>
            </a>
            <a href="{{ route('school.students') }}" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 hover:shadow-xl hover:scale-[1.02] transition-all cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">PKL Aktif</p>
                        <p class="text-2xl font-bold text-green-600">{{ $stats['active_placements'] ?? 0 }}</p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-lg">
                        <x-icon name="chart-bar" class="w-6 h-6 text-green-600" />
                    </div>
                </div>
            </a>
            <a href="{{ route('school.applications') }}" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 hover:shadow-xl hover:scale-[1.02] transition-all cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Pengajuan Pending</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending_applications'] ?? 0 }}</p>
                    </div>
                    <div class="p-3 bg-yellow-100 rounded-lg">
                        <x-icon name="clipboard-document-list" class="w-6 h-6 text-yellow-600" />
                    </div>
                </div>
            </a>
            <a href="{{ route('school.journals') }}" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 hover:shadow-xl hover:scale-[1.02] transition-all cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Jurnal Pending</p>
                        <p class="text-2xl font-bold text-purple-600">{{ $stats['pending_journals'] ?? 0 }}</p>
                    </div>
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <x-icon name="document-text" class="w-6 h-6 text-purple-600" />
                    </div>
                </div>
            </a>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- PKL Status Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Distribusi Status PKL Siswa</h3>
                <div class="h-64">
                    <canvas id="pklStatusChart"></canvas>
                </div>
            </div>

            <!-- Weekly Attendance Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Kehadiran 7 Hari Terakhir</h3>
                <div class="h-64">
                    <canvas id="weeklyAttendanceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Content Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Pending Applications -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pengajuan PKL Terbaru</h3>
                    <a href="{{ route('school.applications') }}" class="text-indigo-600 hover:text-indigo-800 text-sm">Lihat Semua →</a>
                </div>
                @if($recentApplications && count($recentApplications) > 0)
                    <div class="space-y-3">
                        @foreach($recentApplications as $app)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 flex items-center justify-center text-white font-bold">
                                        {{ strtoupper(substr($app->student->user->name ?? '?', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white text-sm">{{ $app->student->user->name ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">{{ $app->company->name ?? '-' }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('school.applications') }}" class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-lg text-sm hover:bg-indigo-200">
                                    Review
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-6">Tidak ada pengajuan pending</p>
                @endif
            </div>

            <!-- Pending Journals -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Jurnal Menunggu Review</h3>
                    <a href="{{ route('school.journals') }}" class="text-indigo-600 hover:text-indigo-800 text-sm">Lihat Semua →</a>
                </div>
                @if($pendingJournals && count($pendingJournals) > 0)
                    <div class="space-y-3">
                        @foreach($pendingJournals as $journal)
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white text-sm">{{ $journal->student->user->name ?? '-' }}</p>
                                    <p class="text-xs text-gray-500">{{ $journal->date?->format('d M Y') ?? '-' }}</p>
                                </div>
                                <a href="{{ route('school.journals') }}" class="px-3 py-1 bg-purple-100 text-purple-700 rounded-lg text-sm hover:bg-purple-200">
                                    Review
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-6">Tidak ada jurnal pending</p>
                @endif
            </div>
        </div>
        @endrole

        @role('teacher')
        <!-- Teacher Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <a href="{{ route('school.students') }}" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 hover:shadow-xl hover:scale-[1.02] transition-all cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Siswa Bimbingan</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['supervised_students'] ?? 0 }}</p>
                    </div>
                    <div class="p-4 bg-blue-100 rounded-lg">
                        <x-icon name="users" class="w-8 h-8 text-blue-600" />
                    </div>
                </div>
            </a>
            <a href="{{ route('school.attendance') }}" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 hover:shadow-xl hover:scale-[1.02] transition-all cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Hadir Hari Ini</p>
                        <p class="text-3xl font-bold text-green-600">{{ $stats['today_attendance'] ?? 0 }}</p>
                    </div>
                    <div class="p-4 bg-green-100 rounded-lg">
                        <x-icon name="check-circle" class="w-8 h-8 text-green-600" />
                    </div>
                </div>
            </a>
            <a href="{{ route('school.journals') }}" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 hover:shadow-xl hover:scale-[1.02] transition-all cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Jurnal Pending</p>
                        <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_journals'] ?? 0 }}</p>
                    </div>
                    <div class="p-4 bg-yellow-100 rounded-lg">
                        <x-icon name="document-text" class="w-8 h-8 text-yellow-600" />
                    </div>
                </div>
            </a>
        </div>

        <!-- Pending Journals for Teacher -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Jurnal Menunggu Review</h3>
                <a href="{{ route('school.journals') }}" class="text-indigo-600 hover:text-indigo-800 text-sm">Lihat Semua →</a>
            </div>
            @if($pendingJournals && count($pendingJournals) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($pendingJournals as $journal)
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($journal->student->user->name ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $journal->student->user->name ?? '-' }}</p>
                                    <p class="text-xs text-gray-500">{{ $journal->date?->format('d M Y') ?? '-' }}</p>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2 mb-3">{{ Str::limit($journal->activities ?? '', 100) }}</p>
                            <a href="{{ route('school.journals') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 text-sm">
                                Review Jurnal →
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-6">Tidak ada jurnal pending</p>
            @endif
        </div>
        @endrole

        <!-- Quick Actions -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Aksi Cepat</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('school.students') }}" class="p-4 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 rounded-lg text-center transition">
                    <x-icon name="users" class="w-8 h-8 mx-auto text-blue-600 mb-2" />
                    <p class="font-medium text-gray-900 dark:text-white">Monitoring Siswa</p>
                </a>
                <a href="{{ route('school.journals') }}" class="p-4 bg-purple-50 hover:bg-purple-100 dark:bg-purple-900/20 rounded-lg text-center transition">
                    <x-icon name="document-text" class="w-8 h-8 mx-auto text-purple-600 mb-2" />
                    <p class="font-medium text-gray-900 dark:text-white">Review Jurnal</p>
                </a>
                <a href="{{ route('school.attendance') }}" class="p-4 bg-green-50 hover:bg-green-100 dark:bg-green-900/20 rounded-lg text-center transition">
                    <x-icon name="chart-bar" class="w-8 h-8 mx-auto text-green-600 mb-2" />
                    <p class="font-medium text-gray-900 dark:text-white">Rekap Kehadiran</p>
                </a>
                @role('school-admin')
                <a href="{{ route('school.applications') }}" class="p-4 bg-yellow-50 hover:bg-yellow-100 dark:bg-yellow-900/20 rounded-lg text-center transition">
                    <x-icon name="clipboard-document-list" class="w-8 h-8 mx-auto text-yellow-600 mb-2" />
                    <p class="font-medium text-gray-900 dark:text-white">Review Pengajuan</p>
                </a>
                @endrole
            </div>
        </div>
    </div>
</div>

@role('school-admin')
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // PKL Status Pie Chart
    const pklStatusCtx = document.getElementById('pklStatusChart');
    if (pklStatusCtx) {
        new Chart(pklStatusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Belum Mendaftar', 'Pending', 'Sedang PKL', 'Selesai'],
                datasets: [{
                    data: [
                        {{ $pklStatusChart['not_applied'] ?? 0 }},
                        {{ $pklStatusChart['pending'] ?? 0 }},
                        {{ $pklStatusChart['in_progress'] ?? 0 }},
                        {{ $pklStatusChart['completed'] ?? 0 }}
                    ],
                    backgroundColor: ['#9ca3af', '#fbbf24', '#22c55e', '#3b82f6'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Weekly Attendance Stacked Bar Chart
    const weeklyCtx = document.getElementById('weeklyAttendanceChart');
    if (weeklyCtx) {
        const weeklyData = @json($weeklyAttendance);
        new Chart(weeklyCtx, {
            type: 'bar',
            data: {
                labels: weeklyData.map(d => d.day),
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
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    x: {
                        stacked: true
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true
                    }
                }
            }
        });
    }
});
</script>
@endpush
@endrole
