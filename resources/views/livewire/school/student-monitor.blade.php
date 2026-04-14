<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if($selectedStudent)
            <!-- Student Detail View -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="user" class="w-6 h-6 text-indigo-600" />
                            Detail Siswa
                        </h2>
                        <a href="{{ route('school.students') }}"
                            class="w-8 h-8 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center transition">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </a>
                    </div>

                    <!-- Student Info Card -->
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg p-6 text-white mb-6">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center text-2xl font-bold">
                                {{ strtoupper(substr($selectedStudent->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="text-xl font-bold">{{ $selectedStudent->user->name }}</h3>
                                <p class="text-indigo-200">NIS: {{ $selectedStudent->nis ?? '-' }} |
                                    {{ $selectedStudent->class->name ?? '-' }}
                                </p>
                                <p class="text-indigo-200">
                                    <x-icon name="building-library" class="w-4 h-4 inline" />
                                    {{ $selectedStudent->school->name ?? '-' }}
                                </p>
                                <p class="text-indigo-200">{{ $selectedStudent->user->email }}</p>
                            </div>
                            <div class="ml-auto text-right">
                                <span class="px-3 py-1 rounded-full text-sm font-semibold {{ 
                                                            $selectedStudent->pkl_status === 'in_progress' ? 'bg-green-400/30 text-green-100' :
            ($selectedStudent->pkl_status === 'completed' ? 'bg-blue-400/30 text-blue-100' : 'bg-yellow-400/30 text-yellow-100')
                                                        }}">
                                    {{ ucfirst(str_replace('_', ' ', $selectedStudent->pkl_status)) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($selectedStudent->currentPlacement)
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                            <!-- PKL Info -->
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                    <x-icon name="building-office" class="w-5 h-5 text-indigo-500" />
                                    Informasi PKL
                                </h4>
                                <div class="space-y-2 text-sm">
                                    <p><span class="text-gray-500">Perusahaan:</span> <span
                                            class="font-medium text-gray-900 dark:text-white">{{ $selectedStudent->currentPlacement->company->name }}</span>
                                    </p>
                                    <p><span class="text-gray-500">Alamat:</span>
                                        {{ $selectedStudent->currentPlacement->company->address }}</p>
                                    <p><span class="text-gray-500">Periode:</span>
                                        {{ $selectedStudent->currentPlacement->start_date->format('d M Y') }} -
                                        {{ $selectedStudent->currentPlacement->end_date->format('d M Y') }}
                                    </p>
                                    <p><span class="text-gray-500">Progress:</span>
                                        <span
                                            class="font-semibold text-indigo-600">{{ $selectedStudent->currentPlacement->progress_percentage }}%</span>
                                    </p>
                                    <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                        <div class="bg-indigo-600 h-2 rounded-full"
                                            style="width: {{ $selectedStudent->currentPlacement->progress_percentage }}%"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Attendance Stats -->
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                    <x-icon name="chart-bar" class="w-5 h-5 text-green-500" />
                                    Statistik Kehadiran
                                </h4>
                                <div class="grid grid-cols-4 gap-2">
                                    <div class="text-center p-2 bg-gray-100 dark:bg-gray-600 rounded">
                                        <p class="text-lg font-bold text-gray-900 dark:text-white">
                                            {{ $attendanceStats['total'] ?? 0 }}
                                        </p>
                                        <p class="text-xs text-gray-500">Total</p>
                                    </div>
                                    <div class="text-center p-2 bg-green-100 dark:bg-green-900/30 rounded">
                                        <p class="text-lg font-bold text-green-600">{{ $attendanceStats['present'] ?? 0 }}</p>
                                        <p class="text-xs text-green-700">Hadir</p>
                                    </div>
                                    <div class="text-center p-2 bg-yellow-100 dark:bg-yellow-900/30 rounded">
                                        <p class="text-lg font-bold text-yellow-600">{{ $attendanceStats['late'] ?? 0 }}</p>
                                        <p class="text-xs text-yellow-700">Terlambat</p>
                                    </div>
                                    <div class="text-center p-2 bg-red-100 dark:bg-red-900/30 rounded">
                                        <p class="text-lg font-bold text-red-600">{{ $attendanceStats['absent'] ?? 0 }}</p>
                                        <p class="text-xs text-red-700">Absen</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Attendance -->
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                <x-icon name="calendar" class="w-5 h-5 text-blue-500" />
                                Absensi 7 Hari Terakhir
                            </h4>
                            <div class="flex gap-2 flex-wrap">
                                @forelse($recentAttendance as $att)
                                            <div
                                                class="flex flex-col items-center p-2 rounded-lg {{ 
                                                                                                                                                                $att->status === 'present' ? 'bg-green-100 text-green-800' :
                                    ($att->status === 'late' ? 'bg-yellow-100 text-yellow-800' :
                                        ($att->status === 'absent' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800'))
                                                                                                                                                            }}">
                                                <span class="text-xs font-medium">{{ $att->date->format('d/m') }}</span>
                                                <x-icon
                                                    name="{{ $att->status === 'present' ? 'check' : ($att->status === 'late' ? 'clock' : 'x-mark') }}"
                                                    class="w-4 h-4" />
                                            </div>
                                @empty
                                    <p class="text-gray-500 text-sm">Belum ada data absensi</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Recent Journals -->
                        <div>
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                <x-icon name="document-text" class="w-5 h-5 text-purple-500" />
                                Jurnal Terbaru
                            </h4>
                            @if(count($recentJournals) > 0)
                                <div class="space-y-3">
                                    @foreach($recentJournals as $journal)
                                        <div
                                            class="border-l-4 {{ $journal->status === 'reviewed' ? 'border-green-500' : 'border-yellow-500' }} bg-gray-50 dark:bg-gray-700 rounded-r-lg p-3">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <span class="text-sm text-gray-500">{{ $journal->date->format('d M Y') }}</span>
                                                    <p class="text-gray-900 dark:text-white mt-1">
                                                        {{ Str::limit($journal->activities, 150) }}
                                                    </p>
                                                </div>
                                                <span
                                                    class="px-2 py-1 text-xs rounded-full {{ $journal->status === 'reviewed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                    {{ $journal->status === 'reviewed' ? 'Diperiksa' : 'Menunggu' }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500 text-sm">Belum ada jurnal</p>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-8">
                            <x-icon name="information-circle" class="w-12 h-12 text-gray-400 mx-auto mb-3" />
                            <p class="text-gray-500">Siswa belum memiliki penempatan PKL aktif</p>
                        </div>
                    @endif

                    <a href="{{ route('school.students') }}"
                        class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        Kembali ke Daftar Siswa
                    </a>
                </div>
            </div>
        @else
            <!-- Student List View -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="users" class="w-6 h-6 text-indigo-600" />
                            Monitoring Siswa PKL
                        </h2>
                    </div>

                    <!-- Filters -->
                    <div class="flex flex-col md:flex-row gap-4 mb-6">
                        <div class="flex-1">
                            <input type="text" wire:model.live.debounce.300ms="search"
                                placeholder="Cari nama siswa atau NIS..."
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        </div>
                        <div>
                            <select wire:model.live="statusFilter"
                                class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Semua Status</option>
                                <option value="not_applied">Belum Mendaftar</option>
                                <option value="pending">Menunggu</option>
                                <option value="accepted">Diterima</option>
                                <option value="in_progress">Sedang PKL</option>
                                <option value="completed">Selesai</option>
                            </select>
                        </div>
                        <div>
                            <select wire:model.live="classFilter"
                                class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Semua Kelas</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Student Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Siswa</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Kelas</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Status PKL</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Tempat PKL</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($students as $student)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold">
                                                    {{ strtoupper(substr($student->user->name, 0, 1)) }}
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                        {{ $student->user->name }}
                                                    </div>
                                                    <div class="text-sm text-gray-500">NIS: {{ $student->nis ?? '-' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="text-sm text-gray-900 dark:text-white">{{ $student->class->name ?? '-' }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs rounded-full 
                                                                                                {{ $student->pkl_status === 'in_progress' ? 'bg-green-100 text-green-800' : '' }}
                                                                                                {{ $student->pkl_status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                                                                                                {{ $student->pkl_status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                                                                {{ $student->pkl_status === 'not_applied' ? 'bg-gray-100 text-gray-800' : '' }}
                                                                                                {{ $student->pkl_status === 'accepted' ? 'bg-purple-100 text-purple-800' : '' }}
                                                                                            ">
                                                {{ ucfirst(str_replace('_', ' ', $student->pkl_status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            @php
                                                $placement = $student->currentPlacement ?? $student->latestPlacement;
                                            @endphp
                                            @if($placement)
                                                <div>
                                                    <span
                                                        class="text-gray-900 dark:text-white">{{ $placement->company->name }}</span>
                                                    <div class="text-xs">
                                                        Progress: {{ $placement->progress_percentage }}%
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('school.students.detail', $student->id) }}"
                                                class="text-indigo-600 hover:text-indigo-900 inline-flex items-center gap-1">
                                                <x-icon name="eye" class="w-4 h-4" /> Detail
                                            </a>
                                            @if($student->pkl_status === 'completed' && ($student->currentPlacement || $student->latestPlacement))
                                                @php
                                                    $certPlacement = $student->currentPlacement ?? $student->latestPlacement;
                                                @endphp
                                                @if($canDownloadCertificate)
                                                    <a href="{{ route('certificate.html-preview', $certPlacement->id) }}"
                                                        target="_blank"
                                                        class="text-green-600 hover:text-green-900 inline-flex items-center gap-1 ml-3">
                                                        <x-icon name="academic-cap" class="w-4 h-4" /> Sertifikat
                                                    </a>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                            Tidak ada data siswa
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $students->links() }}
                    </div>

                    <a href="{{ route('school.dashboard') }}"
                        class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>