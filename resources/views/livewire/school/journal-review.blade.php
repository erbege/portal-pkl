<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if($isReviewing && $journal)
            <!-- Review Modal -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="document-text" class="w-6 h-6 text-indigo-600" />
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
                                class="w-12 h-12 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr($journal->student->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white">{{ $journal->student->user->name }}
                                </h3>
                                <p class="text-sm text-gray-500 flex items-center gap-1">
                                    <x-icon name="building-office" class="w-3 h-3" />
                                    {{ $journal->placement->company->name ?? '-' }}
                                    <span class="mx-1">•</span>
                                    <x-icon name="calendar" class="w-3 h-3" />
                                    {{ $journal->date->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Journal Content -->
                    <div class="space-y-4 mb-6">
                        <div>
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Kegiatan</h4>
                            <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                {{ $journal->activities }}</p>
                        </div>

                        @if($journal->learning_outcomes)
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Hasil Pembelajaran</h4>
                                <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    {{ $journal->learning_outcomes }}</p>
                            </div>
                        @endif

                        @if($journal->challenges)
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Kendala</h4>
                                <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    {{ $journal->challenges }}</p>
                            </div>
                        @endif

                        @if($journal->solutions)
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Solusi</h4>
                                <p class="text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    {{ $journal->solutions }}</p>
                            </div>
                        @endif

                        @if($journal->attachments && count($journal->attachments) > 0)
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Lampiran</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($journal->attachments as $attachment)
                                        <a href="{{ Storage::disk('s3')->temporaryUrl($attachment, now()->addMinutes(30)) }}" target="_blank"
                                            class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm hover:bg-blue-200 inline-flex items-center gap-1">
                                            <x-icon name="paper-clip" class="w-3 h-3" />
                                            {{ basename($attachment) }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Feedback Form -->
                    <div class="border-t dark:border-gray-700 pt-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Feedback / Catatan <span class="text-red-500">*</span>
                        </label>
                        <textarea wire:model="feedback" rows="3"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Berikan feedback untuk jurnal siswa..."></textarea>
                        @error('feedback') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                        <div class="flex gap-4 mt-4">
                            <button wire:click="approveJournal"
                                class="flex-1 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition inline-flex items-center justify-center gap-2"
                                wire:loading.attr="disabled">
                                <x-icon name="check-circle" class="w-5 h-5" />
                                Setujui
                            </button>
                            <button wire:click="requestRevision"
                                class="flex-1 py-3 bg-orange-600 text-white rounded-lg font-semibold hover:bg-orange-700 transition inline-flex items-center justify-center gap-2"
                                wire:loading.attr="disabled">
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
                            <x-icon name="document-text" class="w-6 h-6 text-indigo-600" />
                            Review Jurnal Siswa
                        </h2>
                        <select wire:model.live="statusFilter"
                            class="mt-4 sm:mt-0 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Status</option>
                            <option value="submitted">Menunggu Review</option>
                            <option value="reviewed">Sudah Direview</option>
                            <option value="revision_needed">Perlu Revisi</option>
                        </select>
                    </div>

                    @if(session()->has('success'))
                        <div
                            class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded flex items-center gap-2">
                            <x-icon name="check-circle" class="w-5 h-5" />
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($journals->count() > 0)
                        <div class="space-y-4">
                            @foreach($journals as $j)
                                    <div
                                        class="border-l-4 {{ 
                                                    $j->status === 'reviewed' ? 'border-green-500' :
                                ($j->status === 'revision_needed' ? 'border-red-500' : 'border-yellow-500') 
                                                }} bg-gray-50 dark:bg-gray-700 rounded-r-lg p-4 hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-3 mb-2">
                                                    <span
                                                        class="font-medium text-gray-900 dark:text-white">{{ $j->student->user->name }}</span>
                                                    <span class="text-gray-500 text-sm flex items-center gap-1">
                                                        <x-icon name="calendar" class="w-3 h-3" />
                                                        {{ $j->date->format('d M Y') }}
                                                    </span>
                                                    <span class="px-2 py-0.5 text-xs rounded-full {{ 
                                                                    $j->status === 'reviewed' ? 'bg-green-100 text-green-800' :
                                ($j->status === 'revision_needed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') 
                                                                }}">
                                                        {{ $j->status === 'reviewed' ? 'Diperiksa' :
                                ($j->status === 'revision_needed' ? 'Perlu Revisi' : 'Menunggu') }}
                                                    </span>
                                                </div>
                                                <p class="text-gray-700 dark:text-gray-300">{{ Str::limit($j->activities, 150) }}</p>
                                                @if($j->supervisor_feedback)
                                                    <p class="mt-2 text-sm text-gray-500 italic flex items-start gap-1">
                                                        <x-icon name="chat-bubble-left" class="w-4 h-4 mt-0.5" />
                                                        {{ Str::limit($j->supervisor_feedback, 100) }}
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                @if($j->status === 'submitted')
                                                    <button wire:click="startReview({{ $j->id }})"
                                                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700 inline-flex items-center gap-1">
                                                        <x-icon name="eye" class="w-4 h-4" /> Review
                                                    </button>
                                                @else
                                                    <button wire:click="startReview({{ $j->id }})"
                                                        class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg text-sm hover:bg-gray-300 inline-flex items-center gap-1">
                                                        <x-icon name="eye" class="w-4 h-4" /> Lihat
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $journals->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <x-icon name="check-circle" class="w-16 h-16 text-green-400 mx-auto mb-4" />
                            <p class="text-gray-500 dark:text-gray-400">Tidak ada jurnal yang perlu direview</p>
                        </div>
                    @endif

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