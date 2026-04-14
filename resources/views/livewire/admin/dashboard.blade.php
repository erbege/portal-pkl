<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div
            class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 overflow-hidden shadow-xl sm:rounded-lg mb-6">
            <div class="p-6 text-white">
                <h2 class="text-2xl font-bold">Dashboard Administrator</h2>
                <p class="mt-1 text-indigo-100">Selamat datang! Berikut adalah ringkasan sistem PKL.</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Siswa</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_students'] ?? 0 }}
                        </p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <x-icon name="users" class="w-6 h-6 text-blue-600" />
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Guru</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_teachers'] ?? 0 }}
                        </p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-lg">
                        <x-icon name="academic-cap" class="w-6 h-6 text-green-600" />
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Perusahaan</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_companies'] ?? 0 }}
                        </p>
                    </div>
                    <div class="p-3 bg-cyan-100 rounded-lg">
                        <x-icon name="building-office" class="w-6 h-6 text-cyan-600" />
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">PKL Aktif</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $stats['active_placements'] ?? 0 }}</p>
                    </div>
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <x-icon name="chart-bar" class="w-6 h-6 text-purple-600" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Application Status Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Status Pengajuan PKL</h3>
                <div class="h-64">
                    <canvas id="applicationStatusChart"></canvas>
                </div>
            </div>

            <!-- Monthly Attendance Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Kehadiran Bulanan {{ now()->year }}
                </h3>
                <div class="h-64">
                    <canvas id="monthlyAttendanceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Quick Stats & Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- Additional Stats -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Statistik Hari Ini</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <span class="text-gray-600 dark:text-gray-400">Kehadiran</span>
                        <span
                            class="font-bold text-gray-900 dark:text-white">{{ $stats['today_attendance'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <span class="text-gray-600 dark:text-gray-400">Jurnal Pending</span>
                        <span class="font-bold text-yellow-600">{{ $stats['pending_journals'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <span class="text-gray-600 dark:text-gray-400">Pengajuan Pending</span>
                        <span class="font-bold text-orange-600">{{ $stats['pending_applications'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <span class="text-gray-600 dark:text-gray-400">PKL Selesai</span>
                        <span class="font-bold text-green-600">{{ $stats['completed_placements'] ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Pengajuan Terbaru</h3>
                @if(count($recentApplications) > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left text-xs font-semibold text-gray-500 uppercase">
                                    <th class="pb-3">Siswa</th>
                                    <th class="pb-3">Perusahaan</th>
                                    <th class="pb-3">Status</th>
                                    <th class="pb-3">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($recentApplications as $app)
                                    <tr>
                                        <td class="py-2 text-sm text-gray-900 dark:text-white">
                                            {{ $app->student->user->name ?? '-' }}</td>
                                        <td class="py-2 text-sm text-gray-600 dark:text-gray-400">
                                            {{ $app->company->name ?? '-' }}</td>
                                        <td class="py-2">
                                            <span class="px-2 py-1 text-xs rounded-full 
                                                        {{ $app->status === 'submitted' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                        {{ $app->status === 'school_approved' ? 'bg-blue-100 text-blue-800' : '' }}
                                                        {{ $app->status === 'accepted' ? 'bg-green-100 text-green-800' : '' }}
                                                        {{ $app->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                                {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                                            </span>
                                        </td>
                                        <td class="py-2 text-sm text-gray-500">{{ $app->applied_date?->format('d/m/Y') ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-6">Belum ada pengajuan</p>
                @endif
            </div>
        </div>

        <!-- Top Companies -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Perusahaan Teratas (Berdasarkan Jumlah
                PKL)</h3>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                @foreach($topCompanies as $company)
                    <div
                        class="p-4 bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-gray-700 dark:to-gray-700 rounded-lg text-center">
                        <div
                            class="w-12 h-12 mx-auto rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold mb-2">
                            {{ strtoupper(substr($company->name, 0, 2)) }}
                        </div>
                        <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ $company->name }}</p>
                        <p class="text-xs text-gray-500">{{ $company->placements_count }} siswa</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Aksi Cepat</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('admin.companies') }}"
                    class="p-4 bg-cyan-50 hover:bg-cyan-100 dark:bg-cyan-900/20 rounded-lg text-center transition">
                    <x-icon name="building-office" class="w-8 h-8 mx-auto text-cyan-600 mb-2" />
                    <p class="font-medium text-gray-900 dark:text-white">Kelola Perusahaan</p>
                </a>
                <a href="{{ route('admin.schools') }}"
                    class="p-4 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-900/20 rounded-lg text-center transition">
                    <x-icon name="building-library" class="w-8 h-8 mx-auto text-indigo-600 mb-2" />
                    <p class="font-medium text-gray-900 dark:text-white">Kelola Sekolah</p>
                </a>
                <a href="{{ route('admin.users') }}"
                    class="p-4 bg-pink-50 hover:bg-pink-100 dark:bg-pink-900/20 rounded-lg text-center transition">
                    <x-icon name="users" class="w-8 h-8 mx-auto text-pink-600 mb-2" />
                    <p class="font-medium text-gray-900 dark:text-white">Kelola Pengguna</p>
                </a>
                <a href="{{ route('export.placements') }}"
                    class="p-4 bg-green-50 hover:bg-green-100 dark:bg-green-900/20 rounded-lg text-center transition">
                    <x-icon name="arrow-down-tray" class="w-8 h-8 mx-auto text-green-600 mb-2" />
                    <p class="font-medium text-gray-900 dark:text-white">Export Data</p>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Application Status Pie Chart
            const appStatusCtx = document.getElementById('applicationStatusChart');
            if (appStatusCtx) {
                new Chart(appStatusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Pending', 'Disetujui Sekolah', 'Diterima', 'Ditolak'],
                        datasets: [{
                            data: [
                            {{ $applicationStatusChart['pending'] ?? 0 }},
                            {{ $applicationStatusChart['school_approved'] ?? 0 }},
                            {{ $applicationStatusChart['accepted'] ?? 0 }},
                                {{ $applicationStatusChart['rejected'] ?? 0 }}
                            ],
                            backgroundColor: ['#fbbf24', '#3b82f6', '#22c55e', '#ef4444'],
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

            // Monthly Attendance Bar Chart
            const monthlyCtx = document.getElementById('monthlyAttendanceChart');
            if (monthlyCtx) {
                new Chart(monthlyCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                        datasets: [{
                            label: 'Jumlah Kehadiran',
                            data: @json($monthlyAttendance),
                            backgroundColor: 'rgba(99, 102, 241, 0.8)',
                            borderColor: 'rgb(99, 102, 241)',
                            borderWidth: 1,
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush