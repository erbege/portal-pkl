<div class="py-12">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="document-text" class="w-6 h-6 text-indigo-600" />
                        Jurnal Kegiatan PKL
                    </h2>
                    <div class="flex items-center gap-2 mt-4 sm:mt-0">
                        @if($placement && $placement->status === 'completed')
                            <button wire:click="openPrintModal" type="button"
                                class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                                <x-icon name="printer" class="w-4 h-4 mr-2" />
                                Cetak Jurnal
                            </button>
                        @endif
                        <a href="{{ route('student.journals.create') }}"
                            class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg font-semibold hover:from-indigo-600 hover:to-purple-700 transition">
                            <x-icon name="plus" class="w-4 h-4 mr-2" />
                            Tulis Jurnal Baru
                        </a>
                    </div>
                </div>

                @if(session()->has('success'))
                    <div
                        class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded flex items-center gap-2">
                        <x-icon name="check-circle" class="w-5 h-5" />
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Filters -->
                <div class="flex flex-col sm:flex-row gap-4 mb-6">
                    <div class="flex-1">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari kegiatan..."
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <select wire:model.live="statusFilter"
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Status</option>
                            <option value="draft">Draft</option>
                            <option value="submitted">Menunggu Review</option>
                            <option value="reviewed">Sudah Diperiksa</option>
                            <option value="revision_needed">Perlu Revisi</option>
                        </select>
                    </div>
                </div>

                <!-- Journal List -->
                @if($journals && $journals->count() > 0)
                    <div class="space-y-4">
                        @foreach($journals as $journal)
                                    <div
                                        class="border-l-4 {{ 
                                                                                                                                $journal->status === 'reviewed' ? 'border-green-500' :
                            ($journal->status === 'revision_needed' ? 'border-red-500' :
                                ($journal->status === 'draft' ? 'border-gray-400' : 'border-yellow-500')) 
                                                                                                                            }} bg-gray-50 dark:bg-gray-700 rounded-r-lg p-4 hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-3 mb-2">
                                                    <span class="text-gray-500 dark:text-gray-400 text-sm flex items-center gap-1">
                                                        <x-icon name="calendar" class="w-4 h-4" />
                                                        {{ $journal->date->format('d M Y') }}
                                                    </span>
                                                    <span
                                                        class="px-2 py-0.5 text-xs rounded-full {{ 
                                                                                                                                                $journal->status === 'reviewed' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' :
                            ($journal->status === 'revision_needed' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' :
                                ($journal->status === 'draft' ? 'bg-gray-200 text-gray-700 dark:bg-gray-600 dark:text-gray-300' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300')) 
                                                                                                                                            }}">
                                                        {{ $journal->status === 'reviewed' ? 'Diperiksa' :
                            ($journal->status === 'revision_needed' ? 'Perlu Revisi' :
                                ($journal->status === 'draft' ? 'Draft' : 'Menunggu')) }}
                                                    </span>
                                                </div>
                                                <p class="text-gray-900 dark:text-white">{{ Str::limit($journal->activities, 150) }}</p>

                                                @if($journal->supervisor_feedback || $journal->mentor_feedback)
                                                    <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-600">
                                                        @if($journal->supervisor_feedback)
                                                            <p class="text-sm text-gray-600 dark:text-gray-400 flex items-start gap-2">
                                                                <x-icon name="chat-bubble-left" class="w-4 h-4 mt-0.5 text-indigo-500" />
                                                                <span><strong>Guru Pembimbing:</strong>
                                                                    {{ $journal->supervisor_feedback }}</span>
                                                            </p>
                                                        @endif
                                                        @if($journal->mentor_feedback)
                                                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1 flex items-start gap-2">
                                                                <x-icon name="chat-bubble-left" class="w-4 h-4 mt-0.5 text-purple-500" />
                                                                <span><strong>Pembimbing Industri:</strong>
                                                                    {{ $journal->mentor_feedback }}</span>
                                                            </p>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-2 ml-4">
                                                @if($journal->status === 'draft' || $journal->status === 'revision_needed')
                                                    <a href="{{ route('student.journals.edit', $journal->id) }}"
                                                        class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold inline-flex items-center gap-1">
                                                        <x-icon name="pencil" class="w-4 h-4" /> Edit
                                                    </a>
                                                @endif
                                                @if($journal->status === 'draft')
                                                    <button wire:click="deleteJournal({{ $journal->id }})"
                                                        wire:confirm="Yakin ingin menghapus draft ini?"
                                                        class="text-red-600 hover:text-red-800 text-sm font-semibold inline-flex items-center gap-1">
                                                        <x-icon name="trash" class="w-4 h-4" /> Hapus
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $journals->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <x-icon name="document-text" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500 dark:text-gray-400">Belum ada jurnal kegiatan.</p>
                        <a href="{{ route('student.journals.create') }}"
                            class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition">
                            <x-icon name="plus" class="w-4 h-4 mr-2" />
                            Tulis Jurnal Pertamamu
                        </a>
                    </div>
                @endif

                <a href="{{ route('student.dashboard') }}"
                    class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Print Modal -->
    @if($showPrintModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closePrintModal"></div>

                <!-- Modal panel -->
                <div
                    class="relative inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white dark:bg-gray-800 shadow-xl rounded-2xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="printer" class="w-5 h-5 text-green-600" />
                            Cetak Jurnal PKL
                        </h3>
                        <button wire:click="closePrintModal" class="text-gray-400 hover:text-gray-600">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="mb-6">
                        <label for="printDate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Tanggal Pencetakan
                        </label>
                        <input type="date" wire:model="printDate" id="printDate"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-green-500 focus:border-green-500">
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tanggal ini akan ditampilkan pada dokumen
                            cetak.</p>
                    </div>

                    <div class="flex gap-3">
                        <button wire:click="closePrintModal" type="button"
                            class="flex-1 px-4 py-2 text-gray-700 bg-gray-100 rounded-lg font-semibold hover:bg-gray-200 transition dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                            Batal
                        </button>
                        <a href="{{ route('reports.preview.journal', ['placementId' => $placement->id ?? 0, 'date' => $printDate]) }}"
                            target="_blank"
                            class="flex-1 inline-flex justify-center items-center px-4 py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                            <x-icon name="printer" class="w-4 h-4 mr-2" />
                            Cetak
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>