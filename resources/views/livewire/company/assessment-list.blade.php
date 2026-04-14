<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if($isAssessing && $selectedPlacement)
            <!-- Assessment Form -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="chart-bar" class="w-6 h-6 text-green-600" />
                            Penilaian Peserta Magang
                        </h2>
                        <button wire:click="cancelAssessment" class="text-gray-500 hover:text-gray-700 p-2">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <!-- Student Info -->
                    <div class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-lg p-6 text-white mb-6">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center text-2xl font-bold">
                                {{ strtoupper(substr($selectedPlacement->student->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="text-xl font-bold">{{ $selectedPlacement->student->user->name }}</h3>
                                <p class="text-green-200">{{ $selectedPlacement->student->class->name ?? '-' }}</p>
                                <p class="text-green-200">Periode: {{ $selectedPlacement->start_date->format('d M') }} -
                                    {{ $selectedPlacement->end_date->format('d M Y') }}</p>
                            </div>
                            <div class="ml-auto text-right">
                                <p class="text-sm text-green-200">Progress</p>
                                <p class="text-2xl font-bold">{{ $selectedPlacement->progress_percentage }}%</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <!-- ATTITUDE SECTION (30%) -->
                        <div>
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                <span
                                    class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-sm">30%</span>
                                Sikap & Perilaku
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-blue-50 dark:bg-gray-700 rounded-lg p-4">
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kedisiplinan</label>
                                    <div class="flex items-center gap-3">
                                        <input type="range" wire:model.live="discipline_score" min="0" max="100"
                                            class="flex-1 accent-blue-500">
                                        <span
                                            class="w-12 text-center font-bold text-gray-900 dark:text-white">{{ $discipline_score }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggung
                                        Jawab</label>
                                    <div class="flex items-center gap-3">
                                        <input type="range" wire:model.live="responsibility_score" min="0" max="100"
                                            class="flex-1 accent-blue-500">
                                        <span
                                            class="w-12 text-center font-bold text-gray-900 dark:text-white">{{ $responsibility_score }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kerjasama</label>
                                    <div class="flex items-center gap-3">
                                        <input type="range" wire:model.live="cooperation_score" min="0" max="100"
                                            class="flex-1 accent-blue-500">
                                        <span
                                            class="w-12 text-center font-bold text-gray-900 dark:text-white">{{ $cooperation_score }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Inisiatif</label>
                                    <div class="flex items-center gap-3">
                                        <input type="range" wire:model.live="initiative_score" min="0" max="100"
                                            class="flex-1 accent-blue-500">
                                        <span
                                            class="w-12 text-center font-bold text-gray-900 dark:text-white">{{ $initiative_score }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kehadiran</label>
                                    <div class="flex items-center gap-3">
                                        <input type="range" wire:model.live="attendance_score" min="0" max="100"
                                            class="flex-1 accent-blue-500">
                                        <span
                                            class="w-12 text-center font-bold text-gray-900 dark:text-white">{{ $attendance_score }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-center">
                                    <span class="text-lg font-semibold text-blue-600">Rata-rata:
                                        {{ $this->attitudeAverage }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- SKILLS SECTION (50%) -->
                        <div>
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                <span
                                    class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white text-sm">50%</span>
                                Keterampilan & Kemampuan
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-green-50 dark:bg-gray-700 rounded-lg p-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kemampuan
                                        Teknis</label>
                                    <div class="flex items-center gap-3">
                                        <input type="range" wire:model.live="technical_skill_score" min="0" max="100"
                                            class="flex-1 accent-green-500">
                                        <span
                                            class="w-12 text-center font-bold text-gray-900 dark:text-white">{{ $technical_skill_score }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Komunikasi</label>
                                    <div class="flex items-center gap-3">
                                        <input type="range" wire:model.live="communication_score" min="0" max="100"
                                            class="flex-1 accent-green-500">
                                        <span
                                            class="w-12 text-center font-bold text-gray-900 dark:text-white">{{ $communication_score }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Problem
                                        Solving</label>
                                    <div class="flex items-center gap-3">
                                        <input type="range" wire:model.live="problem_solving_score" min="0" max="100"
                                            class="flex-1 accent-green-500">
                                        <span
                                            class="w-12 text-center font-bold text-gray-900 dark:text-white">{{ $problem_solving_score }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kualitas
                                        Kerja</label>
                                    <div class="flex items-center gap-3">
                                        <input type="range" wire:model.live="work_quality_score" min="0" max="100"
                                            class="flex-1 accent-green-500">
                                        <span
                                            class="w-12 text-center font-bold text-gray-900 dark:text-white">{{ $work_quality_score }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kecepatan
                                        Kerja</label>
                                    <div class="flex items-center gap-3">
                                        <input type="range" wire:model.live="work_speed_score" min="0" max="100"
                                            class="flex-1 accent-green-500">
                                        <span
                                            class="w-12 text-center font-bold text-gray-900 dark:text-white">{{ $work_speed_score }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-center">
                                    <span class="text-lg font-semibold text-green-600">Rata-rata:
                                        {{ $this->skillAverage }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- KNOWLEDGE SECTION (20%) -->
                        <div>
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                                <span
                                    class="w-8 h-8 rounded-full bg-purple-500 flex items-center justify-center text-white text-sm">20%</span>
                                Pengetahuan
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-purple-50 dark:bg-gray-700 rounded-lg p-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pemahaman
                                        Materi</label>
                                    <div class="flex items-center gap-3">
                                        <input type="range" wire:model.live="knowledge_score" min="0" max="100"
                                            class="flex-1 accent-purple-500">
                                        <span
                                            class="w-12 text-center font-bold text-gray-900 dark:text-white">{{ $knowledge_score }}</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Penerapan
                                        Ilmu</label>
                                    <div class="flex items-center gap-3">
                                        <input type="range" wire:model.live="application_score" min="0" max="100"
                                            class="flex-1 accent-purple-500">
                                        <span
                                            class="w-12 text-center font-bold text-gray-900 dark:text-white">{{ $application_score }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TOTAL SCORE -->
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg p-6 text-white text-center">
                            <p class="text-sm opacity-80 mb-1">Nilai Akhir</p>
                            <p class="text-5xl font-bold">{{ $this->totalScore }}</p>
                            <div class="mt-2 inline-block px-4 py-1 bg-white/20 rounded-full text-lg font-semibold">
                                Grade: {{ $this->grade }}
                            </div>
                            <p class="text-sm mt-2 opacity-80">
                                @if($this->totalScore >= 90) Sangat Baik (Excellent)
                                @elseif($this->totalScore >= 80) Baik (Good)
                                @elseif($this->totalScore >= 70) Cukup Baik (Fair)
                                @elseif($this->totalScore >= 60) Cukup (Adequate)
                                @else Perlu Perbaikan (Needs Improvement)
                                @endif
                            </p>
                        </div>

                        <!-- FEEDBACK SECTION -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    <span class="text-green-500">✓</span> Kelebihan / Strengths
                                </label>
                                <textarea wire:model="strengths" rows="3"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Apa kelebihan peserta ini?"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    <span class="text-red-500">✗</span> Kelemahan / Weaknesses
                                </label>
                                <textarea wire:model="weaknesses" rows="3"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Apa yang perlu ditingkatkan?"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    <span class="text-blue-500">→</span> Rekomendasi
                                </label>
                                <textarea wire:model="recommendations" rows="3"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Saran untuk pengembangan peserta"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    <span class="text-gray-500">📝</span> Komentar Tambahan
                                </label>
                                <textarea wire:model="comments" rows="3"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Catatan atau komentar lainnya"></textarea>
                            </div>
                        </div>

                        <!-- Save Button -->
                        <button wire:click="saveAssessment"
                            class="w-full py-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg font-semibold text-lg hover:from-green-600 hover:to-emerald-700 transition inline-flex items-center justify-center gap-2"
                            wire:loading.attr="disabled">
                            <x-icon name="check-circle" class="w-6 h-6" />
                            <span wire:loading.remove wire:target="saveAssessment">Simpan Penilaian</span>
                            <span wire:loading wire:target="saveAssessment">Menyimpan...</span>
                        </button>
                    </div>
                </div>
            </div>
        @else
            <!-- Placement List -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="chart-bar" class="w-6 h-6 text-green-600" />
                            Penilaian Peserta Magang
                        </h2>
                        <div class="flex flex-col sm:flex-row gap-4 mt-4 sm:mt-0 w-full sm:w-auto">
                            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama siswa..."
                                class="w-full sm:w-64 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <select wire:model.live="schoolFilter"
                                class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Semua Sekolah</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->id }}">{{ $school->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @if(session()->has('success'))
                        <div
                            class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded flex items-center gap-2">
                            <x-icon name="check-circle" class="w-5 h-5" />
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($placements && $placements->count() > 0)
                        <div class="space-y-4">
                            @foreach($placements as $placement)

                                @php
                                    $assessment = $placement->assessments->first();
                                    $hasAssessment = $assessment != null;
                                    $score = $hasAssessment ? $assessment->total_score : null;
                                @endphp

                                <div
                                    class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition">
                                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white font-bold text-lg">
                                                {{ strtoupper(substr($placement->student->user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-900 dark:text-white">
                                                    {{ $placement->student->user->name }}</h4>
                                                <p class="text-sm text-gray-500">{{ $placement->student->class->name ?? '-' }}</p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <span
                                                        class="text-xs bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-2 py-0.5 rounded">
                                                        {{ $placement->start_date->format('d M') }} -
                                                        {{ $placement->end_date->format('d M Y') }}
                                                    </span>
                                                    <span
                                                        class="text-xs {{ $placement->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }} px-2 py-0.5 rounded">
                                                        {{ ucfirst($placement->status) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-6">
                                            <div class="text-right">
                                                <p class="text-xs text-gray-500 mb-1">Status Penilaian</p>
                                                @if($hasAssessment)
                                                    <div class="flex items-center gap-2 justify-end">
                                                        <span
                                                            class="font-bold text-lg {{ $score >= 80 ? 'text-green-600' : ($score >= 60 ? 'text-yellow-600' : 'text-red-600') }}">
                                                            {{ $score }}
                                                        </span>
                                                        <span
                                                            class="px-2 py-0.5 rounded text-xs bg-green-100 text-green-800">Selesai</span>
                                                    </div>
                                                    <p class="text-xs text-gray-400">Dinilai:
                                                        {{ $assessment->created_at->format('d M Y') }}</p>
                                                @else
                                                    <span
                                                        class="px-2 py-0.5 rounded text-xs bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">Belum
                                                        Dinilai</span>
                                                @endif
                                            </div>

                                            <button wire:click="startAssessment({{ $placement->id }})"
                                                class="px-4 py-2 {{ $hasAssessment ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-indigo-600 hover:bg-indigo-700' }} text-white rounded-lg transition flex items-center gap-2">
                                                <x-icon name="{{ $hasAssessment ? 'pencil-square' : 'plus-circle' }}"
                                                    class="w-4 h-4" />
                                                {{ $hasAssessment ? 'Edit Nilai' : 'Beri Nilai' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">{{ $placements->links() }}</div>
                    @else
                        <div class="text-center py-12">
                            <x-icon name="users" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                            <p class="text-gray-500">Belum ada peserta magang untuk dinilai</p>
                        </div>
                    @endif

                    <a href="{{ route('company.dashboard') }}"
                        class="block text-center mt-6 text-indigo-600 hover:text-indigo-800">
                        ← Kembali ke Dashboard
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>