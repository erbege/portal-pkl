<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if($isReviewing && $selectedJournal)
            <!-- Review Modal -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="document-text" class="w-6 h-6 text-purple-600" />
                            Review Jurnal
                        </h2>
                        <button wire:click="cancelReview" class="text-gray-500 hover:text-gray-700 p-2">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <!-- Student Info -->
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr($selectedJournal->student->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white">
                                    {{ $selectedJournal->student->user->name }}</h3>
                                <p class="text-sm text-gray-500 flex items-center gap-1">
                                    <x-icon name="calendar" class="w-3 h-3" />
                                    {{ $selectedJournal->date->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Journal Content -->
                    <div class="space-y-4 mb-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Kegiatan</h4>
                            <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                {{ $selectedJournal->activities }}</p>
                        </div>

                        @if($selectedJournal->learning_outcomes)
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Hasil Pembelajaran</h4>
                                <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    {{ $selectedJournal->learning_outcomes }}</p>
                            </div>
                        @endif

                        @if($selectedJournal->challenges)
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Kendala</h4>
                                <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    {{ $selectedJournal->challenges }}</p>
                            </div>
                        @endif

                        @if($selectedJournal->solutions)
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Solusi</h4>
                                <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    {{ $selectedJournal->solutions }}</p>
                            </div>
                        @endif

                        @if($selectedJournal->supervisor_feedback)
                            <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-lg p-4">
                                <h4 class="font-semibold text-indigo-900 dark:text-indigo-300 mb-2 flex items-center gap-1">
                                    <x-icon name="chat-bubble-left" class="w-4 h-4" />
                                    Feedback Guru Pembimbing
                                </h4>
                                <p class="text-indigo-800 dark:text-indigo-200">{{ $selectedJournal->supervisor_feedback }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Feedback Form -->
                    <div class="border-t dark:border-gray-700 pt-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Feedback Pembimbing Industri
                        </label>
                        <textarea wire:model="feedback" rows="3"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Berikan feedback untuk jurnal siswa..."></textarea>
                        @error('feedback') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                        <div class="flex gap-4 mt-4">
                            <button wire:click="approveJournal"
                                class="flex-1 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition inline-flex items-center justify-center gap-2">
                                <x-icon name="check-circle" class="w-5 h-5" />
                                Setujui
                            </button>
                            <button wire:click="requestRevision"
                                class="flex-1 py-3 bg-orange-600 text-white rounded-lg font-semibold hover:bg-orange-700 transition inline-flex items-center justify-center gap-2">
                                <x-icon name="arrow-path" class="w-5 h-5" />
                                Minta Revisi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Journal List -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="document-text" class="w-6 h-6 text-purple-600" />
                            Review Jurnal Magang
                        </h2>
                    </div>

                    <!-- Filters -->
                    <div class="flex flex-col md:flex-row gap-4 mb-6">
                        <div>
                            <select wire:model.live="statusFilter"
                                class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Semua Status</option>
                                <option value="submitted">Menunggu Review</option>
                                <option value="reviewed">Sudah Direview</option>
                                <option value="revision_needed">Perlu Revisi</option>
                            </select>
                        </div>
                        <div>
                            <select wire:model.live="studentFilter"
                                class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">Semua Siswa</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->user->name }}</option>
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

                    @if($journals && $journals->count() > 0)
                        <div class="space-y-4">
                            @foreach($journals as $journal)
                                    <div
                                        class="border-l-4 {{ 
                                                    $journal->status === 'reviewed' ? 'border-green-500' :
                                ($journal->status === 'revision_needed' ? 'border-red-500' : 'border-yellow-500') 
                                                }} bg-gray-50 dark:bg-gray-700 rounded-r-lg p-4 hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-3 mb-2">
                                                    <span
                                                        class="font-medium text-gray-900 dark:text-white">{{ $journal->student->user->name }}</span>
                                                    <span class="text-gray-500 text-sm flex items-center gap-1">
                                                        <x-icon name="calendar" class="w-3 h-3" />
                                                        {{ $journal->date->format('d M Y') }}
                                                    </span>
                                                    <span class="px-2 py-0.5 text-xs rounded-full {{ 
                                                                    $journal->status === 'reviewed' ? 'bg-green-100 text-green-800' :
                                ($journal->status === 'revision_needed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') 
                                                                }}">
                                                        {{ $journal->status === 'reviewed' ? 'Diperiksa' :
                                ($journal->status === 'revision_needed' ? 'Perlu Revisi' : 'Menunggu') }}
                                                    </span>
                                                </div>
                                                <p class="text-gray-700 dark:text-gray-300">{{ Str::limit($journal->activities, 150) }}
                                                </p>
                                                @if($journal->mentor_feedback)
                                                    <p class="mt-2 text-sm text-gray-500 italic flex items-start gap-1">
                                                        <x-icon name="chat-bubble-left" class="w-4 h-4 mt-0.5 text-blue-500" />
                                                        {{ Str::limit($journal->mentor_feedback, 100) }}
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <button wire:click="startReview({{ $journal->id }})"
                                                    class="px-4 py-2 {{ $journal->status === 'submitted' ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg text-sm hover:opacity-90 inline-flex items-center gap-1">
                                                    <x-icon name="eye" class="w-4 h-4" />
                                                    {{ $journal->status === 'submitted' ? 'Review' : 'Lihat' }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                            @endforeach
                        </div>

                        <div class="mt-6">{{ $journals->links() }}</div>
                    @else
                        <div class="text-center py-12">
                            <x-icon name="check-circle" class="w-16 h-16 text-green-400 mx-auto mb-4" />
                            <p class="text-gray-500">Tidak ada jurnal yang perlu direview</p>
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