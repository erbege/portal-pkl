<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 overflow-hidden shadow-xl sm:rounded-lg mb-6">
            <div class="p-6 text-white">
                <h2 class="text-2xl font-bold">Selamat Datang, {{ Auth::user()->name }}!</h2>
                @if($student && $placement)
                    <p class="mt-2 text-indigo-100">Anda sedang PKL di <strong>{{ $placement->company->name }}</strong></p>
                    <div class="mt-4 flex items-center gap-4">
                        <div class="bg-white/20 rounded-lg px-4 py-2">
                            <span class="text-sm">Progress PKL</span>
                            <div class="flex items-center gap-2 mt-1">
                                <div class="w-32 bg-white/30 rounded-full h-2">
                                    <div class="bg-white rounded-full h-2"
                                        style="width: {{ $placement->progress_percentage }}%"></div>
                                </div>
                                <span class="text-sm font-semibold">{{ $placement->progress_percentage }}%</span>
                            </div>
                        </div>
                        <div class="bg-white/20 rounded-lg px-4 py-2">
                            <span class="text-sm">Sisa Hari</span>
                            <p class="text-xl font-bold">{{ $placement->remaining_days }} Hari</p>
                        </div>
                        <a href="{{ route('reports.pkl', $placement->id) }}" 
                            class="bg-white/20 rounded-lg px-4 py-2 hover:bg-white/30 transition flex items-center gap-2">
                            <x-icon name="arrow-down-tray" class="w-5 h-5" />
                            <span class="text-sm">Download Laporan</span>
                        </a>
                        @if($placement->progress_percentage >= 80 || $placement->status === 'completed')
                        <a href="{{ route('certificate.html-preview', $placement->id) }}" 
                            class="bg-yellow-500/90 rounded-lg px-4 py-2 hover:bg-yellow-500 transition flex items-center gap-2">
                            <x-icon name="academic-cap" class="w-5 h-5" />
                            <span class="text-sm">Lihat Sertifikat</span>
                        </a>
                        @endif
                    </div>
                @elseif($student)
                    <p class="mt-2 text-indigo-100">Status PKL: <span
                            class="font-semibold">{{ ucfirst(str_replace('_', ' ', $student->pkl_status)) }}</span></p>
                    @if($student->pkl_status === 'not_applied')
                        <a href="{{ route('student.application.create') }}"
                            class="mt-4 inline-flex items-center px-4 py-2 bg-white text-indigo-600 rounded-lg font-semibold hover:bg-indigo-50 transition">
                            Ajukan PKL Sekarang
                            <x-icon name="arrow-right" class="w-4 h-4 ml-2" />
                        </a>
                    @endif
                @else
                    <p class="mt-2 text-indigo-100">Data siswa belum terdaftar. Hubungi admin sekolah.</p>
                @endif
            </div>
        </div>

        <!-- Prominent QR Scan Button -->
        @if($student)
        <div class="mb-6">
            <a href="{{ route('student.qr.scan') }}" 
               class="block w-full bg-gradient-to-r from-emerald-500 via-green-500 to-teal-500 hover:from-emerald-600 hover:via-green-600 hover:to-teal-600 text-white rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-[1.01] overflow-hidden">
                <div class="p-6 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                            <x-icon name="qr-code" class="w-10 h-10" />
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">Scan QR Code Absensi</h3>
                            <p class="text-green-100 text-sm">Tap untuk membuka scanner dan absen dengan QR Code perusahaan</p>
                        </div>
                    </div>
                    <div class="hidden md:flex items-center gap-2 bg-white/20 rounded-lg px-4 py-2">
                        <x-icon name="qr-code" class="w-5 h-5" />
                        <span class="font-medium">Buka Scanner</span>
                    </div>
                </div>
            </a>
        </div>
        @endif
        @if($placement)
            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Attendance Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Absensi Hari Ini</h3>
                            <div class="p-2 bg-indigo-100 dark:bg-indigo-900 rounded-lg">
                                <x-icon name="map-pin" class="w-6 h-6 text-indigo-600 dark:text-indigo-400" />
                            </div>
                        </div>
                        @if($todayAttendance)
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Check-in:</span>
                                    <span
                                        class="font-semibold text-green-600">{{ $todayAttendance->check_in ? \Carbon\Carbon::parse($todayAttendance->check_in)->format('H:i') : '-' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400">Check-out:</span>
                                    <span
                                        class="font-semibold {{ $todayAttendance->check_out ? 'text-green-600' : 'text-gray-400' }}">
                                        {{ $todayAttendance->check_out ? \Carbon\Carbon::parse($todayAttendance->check_out)->format('H:i') : '-' }}
                                    </span>
                                </div>
                            </div>
                            @if(!$todayAttendance->check_out)
                                <a href="{{ route('student.attendance') }}"
                                    class="mt-4 w-full inline-flex justify-center items-center px-4 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition">
                                    <x-icon name="arrow-right-on-rectangle" class="w-4 h-4 mr-2" />
                                    Check-out
                                </a>
                            @endif
                        @else
                            <p class="text-gray-500 dark:text-gray-400 mb-4">Belum absen hari ini</p>
                            <a href="{{ route('student.attendance') }}"
                                class="w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                                <x-icon name="check-circle" class="w-4 h-4 mr-2" />
                                Check-in Sekarang
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Journal Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Jurnal Kegiatan</h3>
                            <div class="p-2 bg-purple-100 dark:bg-purple-900 rounded-lg">
                                <x-icon name="document-text" class="w-6 h-6 text-purple-600 dark:text-purple-400" />
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Total Jurnal:</span>
                                <span class="font-semibold">{{ $journalStats['total'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Menunggu Review:</span>
                                <span class="font-semibold text-yellow-600">{{ $journalStats['pending'] }}</span>
                            </div>
                        </div>
                        <a href="{{ route('student.journals.create') }}"
                            class="mt-4 w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition">
                            <x-icon name="plus" class="w-4 h-4 mr-2" />
                            Tulis Jurnal Hari Ini
                        </a>
                    </div>
                </div>

                <!-- Attendance Stats -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Statistik Kehadiran</h3>
                            <div class="p-2 bg-emerald-100 dark:bg-emerald-900 rounded-lg">
                                <x-icon name="chart-bar" class="w-6 h-6 text-emerald-600 dark:text-emerald-400" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-green-100 dark:bg-green-900 rounded-lg p-3 text-center">
                                <p class="text-2xl font-bold text-green-600 dark:text-green-400">
                                    {{ $attendanceStats['present'] }}</p>
                                <p class="text-sm text-green-700 dark:text-green-300">Hadir</p>
                            </div>
                            <div class="bg-yellow-100 dark:bg-yellow-900 rounded-lg p-3 text-center">
                                <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">
                                    {{ $attendanceStats['late'] }}</p>
                                <p class="text-sm text-yellow-700 dark:text-yellow-300">Terlambat</p>
                            </div>
                            <div class="bg-red-100 dark:bg-red-900 rounded-lg p-3 text-center">
                                <p class="text-2xl font-bold text-red-600 dark:text-red-400">
                                    {{ $attendanceStats['absent'] }}</p>
                                <p class="text-sm text-red-700 dark:text-red-300">Tidak Hadir</p>
                            </div>
                            <div class="bg-blue-100 dark:bg-blue-900 rounded-lg p-3 text-center">
                                <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                    {{ $attendanceStats['permission'] }}</p>
                                <p class="text-sm text-blue-700 dark:text-blue-300">Izin/Sakit</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Journals -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Jurnal Terbaru</h3>
                        <a href="{{ route('student.journals') }}"
                            class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold inline-flex items-center">
                            Lihat Semua
                            <x-icon name="arrow-right" class="w-4 h-4 ml-1" />
                        </a>
                    </div>
                    @if($recentJournals && $recentJournals->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentJournals as $journal)
                                <div
                                    class="border-l-4 {{ $journal->status === 'reviewed' ? 'border-green-500' : 'border-yellow-500' }} bg-gray-50 dark:bg-gray-700 rounded-r-lg p-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $journal->date->format('d M Y') }}</p>
                                            <p class="mt-1 text-gray-900 dark:text-white">
                                                {{ Str::limit($journal->activities, 100) }}</p>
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
                        <p class="text-gray-500 dark:text-gray-400 text-center py-8">Belum ada jurnal. Mulai tulis jurnal
                            kegiatan PKL kamu!</p>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>