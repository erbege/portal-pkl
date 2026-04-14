<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session()->has('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded flex items-center gap-2">
                <x-icon name="check-circle" class="w-5 h-5" />
                {{ session('success') }}
            </div>
        @endif

        @if($selectedIntern)
            <!-- Intern Detail View -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="user" class="w-6 h-6 text-blue-600" />
                            Detail Peserta Magang
                        </h2>
                        <button wire:click="closeDetail"
                            class="w-8 h-8 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center transition">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <!-- Intern Info Card -->
                    <div class="bg-gradient-to-r from-blue-600 to-cyan-600 rounded-lg p-6 text-white mb-6">
                        <div class="flex flex-col md:flex-row md:items-center gap-4">
                            <div
                                class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center text-3xl font-bold">
                                {{ strtoupper(substr($selectedIntern->student->user->name, 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold">{{ $selectedIntern->student->user->name }}</h3>
                                <p class="text-blue-200">{{ $selectedIntern->student->nis ?? '-' }} |
                                    {{ $selectedIntern->student->class->name ?? '-' }}
                                </p>
                                <p class="text-blue-200">{{ $selectedIntern->student->school->name ?? '-' }}</p>
                                <p class="text-blue-200">{{ $selectedIntern->student->user->email }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-blue-200">Progress PKL</p>
                                <p class="text-3xl font-bold">{{ $selectedIntern->progress_percentage }}%</p>
                                <div class="w-40 bg-white/30 rounded-full h-3 mt-2">
                                    <div class="bg-white rounded-full h-3"
                                        style="width: {{ $selectedIntern->progress_percentage }}%"></div>
                                </div>
                                <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm font-semibold 
                                            {{ $selectedIntern->status === 'active' ? 'bg-green-400 text-green-900' :
            ($selectedIntern->status === 'completed' ? 'bg-blue-400 text-blue-900' : 'bg-red-400 text-red-900') }}">
                                    {{ ucfirst($selectedIntern->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <!-- PKL Info -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                <x-icon name="calendar" class="w-5 h-5 text-indigo-500" />
                                Informasi Magang
                            </h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Periode:</span>
                                    <span
                                        class="font-medium text-gray-900 dark:text-white">{{ $selectedIntern->start_date->format('d M Y') }}
                                        - {{ $selectedIntern->end_date->format('d M Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Durasi:</span>
                                    <span
                                        class="font-medium text-gray-900 dark:text-white">{{ $selectedIntern->duration_days }}
                                        hari</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Sisa Hari:</span>
                                    <span
                                        class="font-medium text-gray-900 dark:text-white">{{ max(0, $selectedIntern->remaining_days) }}
                                        hari</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Guru Pembimbing:</span>
                                    <span
                                        class="font-medium text-gray-900 dark:text-white">{{ $selectedIntern->supervisor->user->name ?? '-' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Total Jam Kerja:</span>
                                    <span
                                        class="font-medium text-gray-900 dark:text-white">{{ $internStats['working_hours'] ?? 0 }}
                                        jam</span>
                                </div>
                            </div>
                        </div>

                        <!-- Attendance Stats -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                <x-icon name="chart-bar" class="w-5 h-5 text-green-500" />
                                Kehadiran
                            </h4>
                            <div class="grid grid-cols-3 gap-2">
                                <div class="text-center p-2 bg-green-100 dark:bg-green-900/30 rounded">
                                    <p class="text-xl font-bold text-green-600">{{ $internStats['present'] ?? 0 }}</p>
                                    <p class="text-xs text-green-700">Hadir</p>
                                </div>
                                <div class="text-center p-2 bg-yellow-100 dark:bg-yellow-900/30 rounded">
                                    <p class="text-xl font-bold text-yellow-600">{{ $internStats['late'] ?? 0 }}</p>
                                    <p class="text-xs text-yellow-700">Terlambat</p>
                                </div>
                                <div class="text-center p-2 bg-red-100 dark:bg-red-900/30 rounded">
                                    <p class="text-xl font-bold text-red-600">{{ $internStats['absent'] ?? 0 }}</p>
                                    <p class="text-xs text-red-700">Absen</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 mt-2">
                                <div class="text-center p-2 bg-blue-100 dark:bg-blue-900/30 rounded">
                                    <p class="text-lg font-bold text-blue-600">{{ $internStats['sick'] ?? 0 }}</p>
                                    <p class="text-xs text-blue-700">Sakit</p>
                                </div>
                                <div class="text-center p-2 bg-purple-100 dark:bg-purple-900/30 rounded">
                                    <p class="text-lg font-bold text-purple-600">{{ $internStats['permission'] ?? 0 }}</p>
                                    <p class="text-xs text-purple-700">Izin</p>
                                </div>
                            </div>
                        </div>

                        <!-- Journal Stats -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                                <x-icon name="document-text" class="w-5 h-5 text-purple-500" />
                                Jurnal & Penilaian
                            </h4>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-500">Total Jurnal:</span>
                                    <span
                                        class="font-bold text-gray-900 dark:text-white text-lg">{{ $internStats['journals'] ?? 0 }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-500">Direview:</span>
                                    <span
                                        class="font-bold text-green-600 text-lg">{{ $internStats['journals_reviewed'] ?? 0 }}</span>
                                </div>
                                @php
                                    $assessment = $selectedIntern->assessments->firstWhere('type', 'company');
                                    $avgScore = $assessment && $assessment->scores ? round(array_sum($assessment->scores) / count($assessment->scores)) : null;
                                @endphp
                                <div class="pt-2 border-t dark:border-gray-600">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500">Nilai:</span>
                                        @if($avgScore)
                                            <span
                                                class="font-bold text-2xl {{ $avgScore >= 80 ? 'text-green-600' : ($avgScore >= 60 ? 'text-yellow-600' : 'text-red-600') }}">{{ $avgScore }}</span>
                                        @else
                                            <span class="text-gray-400">Belum dinilai</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    @if($selectedIntern->status === 'active')
                        <div class="flex flex-wrap gap-3 mb-6">
                            <button wire:click="openExtendModal"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition inline-flex items-center gap-2">
                                <x-icon name="calendar" class="w-4 h-4" />
                                Perpanjang PKL
                            </button>
                            <button wire:click="openCompleteModal"
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition inline-flex items-center gap-2">
                                <x-icon name="check-circle" class="w-4 h-4" />
                                Selesaikan PKL
                            </button>
                            <button wire:click="openTerminateModal"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition inline-flex items-center gap-2">
                                <x-icon name="x-circle" class="w-4 h-4" />
                                Hentikan PKL
                            </button>
                            <a href="{{ route('company.assessments') }}"
                                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition inline-flex items-center gap-2">
                                <x-icon name="chart-bar" class="w-4 h-4" />
                                Beri Penilaian
                            </a>
                            @if($selectedIntern->progress_percentage >= 80)
                                <a href="{{ route('certificate.download', $selectedIntern->id) }}"
                                    class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition inline-flex items-center gap-2">
                                    <x-icon name="academic-cap" class="w-4 h-4" />
                                    Sertifikat
                                </a>
                            @endif
                        </div>
                    @elseif($selectedIntern->status === 'completed')
                        <div class="flex gap-3 mb-6">
                            <a href="{{ route('reports.pkl', $selectedIntern->id) }}"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition inline-flex items-center gap-2">
                                <x-icon name="arrow-down-tray" class="w-4 h-4" />
                                Download Laporan PKL
                            </a>
                            <a href="{{ route('certificate.download', $selectedIntern->id) }}"
                                class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition inline-flex items-center gap-2">
                                <x-icon name="academic-cap" class="w-4 h-4" />
                                Download Sertifikat
                            </a>
                            <a href="{{ route('reports.assessment', $selectedIntern->id) }}"
                                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition inline-flex items-center gap-2">
                                <x-icon name="document-text" class="w-4 h-4" />
                                Download Penilaian
                            </a>
                        </div>
                    @endif

                    <!-- Extend Modal -->
                    @if($showExtendModal)
                        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                    <x-icon name="calendar" class="w-5 h-5 text-blue-600" />
                                    Perpanjang Masa PKL
                                </h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal
                                            Akhir Baru</label>
                                        <input type="date" wire:model="newEndDate"
                                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                        @error('newEndDate') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alasan
                                            Perpanjangan</label>
                                        <textarea wire:model="extendReason" rows="3"
                                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                            placeholder="Masukkan alasan perpanjangan..."></textarea>
                                        @error('extendReason') <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="flex gap-3 mt-6">
                                    <button wire:click="extendPlacement"
                                        class="flex-1 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                        Perpanjang
                                    </button>
                                    <button wire:click="$set('showExtendModal', false)"
                                        class="flex-1 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                        Batal
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Complete Modal -->
                    @if($showCompleteModal)
                        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                    <x-icon name="check-circle" class="w-5 h-5 text-green-600" />
                                    Selesaikan PKL
                                </h3>
                                <p class="text-gray-600 dark:text-gray-400 mb-4">
                                    Menandai PKL sebagai selesai akan memungkinkan siswa mengunduh sertifikat.
                                </p>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Catatan
                                        (Opsional)</label>
                                    <textarea wire:model="completionNotes" rows="3"
                                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        placeholder="Catatan penyelesaian PKL..."></textarea>
                                </div>
                                <div class="flex gap-3 mt-6">
                                    <button wire:click="completePlacement"
                                        class="flex-1 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                        Selesaikan PKL
                                    </button>
                                    <button wire:click="$set('showCompleteModal', false)"
                                        class="flex-1 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                        Batal
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Terminate Modal -->
                    @if($showTerminateModal)
                        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                    <x-icon name="x-circle" class="w-5 h-5 text-red-600" />
                                    Hentikan PKL
                                </h3>
                                <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-3 mb-4">
                                    <p class="text-red-800 dark:text-red-200 text-sm">
                                        ⚠️ Perhatian: Tindakan ini tidak dapat dibatalkan. Status siswa akan dikembalikan ke
                                        "Belum Mendaftar".
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alasan
                                        Pemberhentian *</label>
                                    <textarea wire:model="terminationReason" rows="3"
                                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        placeholder="Masukkan alasan pemberhentian..."></textarea>
                                    @error('terminationReason') <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="flex gap-3 mt-6">
                                    <button wire:click="terminatePlacement"
                                        class="flex-1 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                        Hentikan PKL
                                    </button>
                                    <button wire:click="$set('showTerminateModal', false)"
                                        class="flex-1 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                        Batal
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @else
                <!-- Intern List View -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                <x-icon name="users" class="w-6 h-6 text-blue-600" />
                                Manajemen Peserta Magang
                            </h2>
                        </div>

                        <!-- Filters -->
                        <div class="flex flex-col md:flex-row gap-4 mb-6">
                            <div class="flex-1">
                                <input type="text" wire:model.live.debounce.300ms="search"
                                    placeholder="Cari nama peserta magang..."
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            </div>
                            <div>
                                <select wire:model.live="statusFilter"
                                    class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Semua Status</option>
                                    <option value="active">Aktif</option>
                                    <option value="completed">Selesai</option>
                                    <option value="terminated">Diberhentikan</option>
                                </select>
                            </div>
                            <div>
                                <select wire:model.live="schoolFilter"
                                    class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Semua Sekolah</option>
                                    @foreach($schools as $school)
                                        <option value="{{ $school->id }}">{{ $school->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Stats Summary -->
                        @if($interns && $interns->count() > 0)
                            @php
                                $activeCount = $interns->where('status', 'active')->count();
                                $completedCount = $interns->where('status', 'completed')->count();
                            @endphp
                            <div class="grid grid-cols-3 gap-4 mb-6">
                                <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-3 text-center">
                                    <p class="text-2xl font-bold text-green-600">{{ $activeCount }}</p>
                                    <p class="text-sm text-green-700">Aktif</p>
                                </div>
                                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3 text-center">
                                    <p class="text-2xl font-bold text-blue-600">{{ $completedCount }}</p>
                                    <p class="text-sm text-blue-700">Selesai</p>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3 text-center">
                                    <p class="text-2xl font-bold text-gray-600">{{ $interns->total() }}</p>
                                    <p class="text-sm text-gray-700">Total</p>
                                </div>
                            </div>
                        @endif

                        <!-- Intern Cards (Compact Grid) -->
                        @if($interns && $interns->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                                    @foreach($interns as $intern)

                                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3 hover:shadow-md transition cursor-pointer border cursor-pointer border-gray-200 dark:border-gray-600 hover:border-blue-400 group relative"
                                            wire:click="viewIntern({{ $intern->id }})">

                                            <!-- Status Badge (Absolute Top Right) -->
                                            <div class="absolute top-2 right-2">
                                                <div class="w-2.5 h-2.5 rounded-full {{ $intern->status === 'active' ? 'bg-green-500' : ($intern->status === 'completed' ? 'bg-blue-500' : 'bg-red-500') }}"
                                                    title="{{ ucfirst($intern->status) }}"></div>
                                            </div>

                                            <div class="flex items-center gap-3 mb-2">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white text-sm font-bold shrink-0">
                                                    {{ strtoupper(substr($intern->student->user->name, 0, 1)) }}
                                                </div>
                                                <div class="overflow-hidden">
                                                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm truncate"
                                                        title="{{ $intern->student->user->name }}">
                                                        {{ $intern->student->user->name }}
                                                    </h4>
                                                    <p class="text-xs text-gray-500 truncate"
                                                        title="{{ $intern->student->class->name ?? '-' }}">
                                                        {{ $intern->student->class->name ?? '-' }}
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- Mini Stats -->
                                            <div class="grid grid-cols-2 gap-2 text-xs mb-2 bg-white dark:bg-gray-800 rounded p-1.5">
                                                <div class="text-center">
                                                    <span class="block text-gray-400 text-[10px]">Hadir</span>
                                                    <span class="font-bold text-green-600">
                                                        {{ $intern->attendances->where('status', 'present')->count() }}
                                                    </span>
                                                </div>
                                                <div class="text-center border-l dark:border-gray-600">
                                                    <span class="block text-gray-400 text-[10px]">Jurnal</span>
                                                    <span class="font-bold text-blue-600">
                                                        {{ $intern->journals->count() }}
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Progress Bar -->
                                            <div class="space-y-1">
                                                <div class="flex justify-between text-[10px] text-gray-500">
                                                    <span>Progress</span>
                                                    <span>{{ $intern->progress_percentage }}%</span>
                                                </div>
                                                <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-1.5 overflow-hidden">
                                                    <div class="bg-blue-600 h-1.5 rounded-full"
                                                        style="width: {{ $intern->progress_percentage }}%"></div>
                                                </div>
                                            </div>
                                        </div>
                            @endforeach
                        </div>

                            <div class="mt-6">
                                {{ $interns->links() }}
                            </div>
                        @else
                        <div class="text-center py-12">
                            <x-icon name="users" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                            <p class="text-gray-500">Belum ada peserta magang</p>
                        </div>
                    @endif

                    <a href="{{ route('company.dashboard') }}"
                        class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        @endif
</div>
</div>