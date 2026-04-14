<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <x-icon name="document-text" class="w-6 h-6 text-indigo-600" />
                    {{ $isEdit ? 'Edit Jurnal' : 'Tulis Jurnal Kegiatan' }}
                </h2>

                @if(!$placement)
                    <div class="text-center py-8">
                        <x-icon name="exclamation-triangle" class="w-16 h-16 text-gray-400 mx-auto mb-4" />
                        <p class="text-gray-600 dark:text-gray-400">Anda belum memiliki penempatan PKL aktif.</p>
                        <a href="{{ route('student.dashboard') }}"
                            class="mt-4 inline-flex items-center text-indigo-600 hover:text-indigo-800">
                            <x-icon name="arrow-left" class="w-4 h-4 mr-1" />
                            Kembali ke Dashboard
                        </a>
                    </div>
                @else
                    @if(session()->has('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded flex items-center gap-2">
                            <x-icon name="x-circle" class="w-5 h-5" />
                            {{ session('error') }}
                        </div>
                    @endif

                    <form wire:submit.prevent="save" class="space-y-6">
                        <!-- Date -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-1">
                                <x-icon name="calendar" class="w-4 h-4" />
                                Tanggal
                            </label>
                            <input type="date" wire:model="date"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                max="{{ today()->format('Y-m-d') }}">
                            @error('date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Activities -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Kegiatan Hari Ini <span class="text-red-500">*</span>
                            </label>
                            <textarea wire:model="activities" rows="5"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Ceritakan kegiatan yang kamu lakukan hari ini secara detail..."></textarea>
                            <p class="text-gray-500 text-sm mt-1">Minimal 50 karakter | Saat ini: {{ strlen($activities) }}
                                karakter</p>
                            @error('activities') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Learning Outcomes -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Hasil Pembelajaran
                            </label>
                            <textarea wire:model="learning_outcomes" rows="3"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Apa yang kamu pelajari hari ini?"></textarea>
                        </div>

                        <!-- Challenges -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Kendala/Masalah
                            </label>
                            <textarea wire:model="challenges" rows="2"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Apa kesulitan yang kamu hadapi? (jika ada)"></textarea>
                        </div>

                        <!-- Solutions -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Solusi
                            </label>
                            <textarea wire:model="solutions" rows="2"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Bagaimana kamu mengatasi masalah tersebut?"></textarea>
                        </div>

                        <!-- Photo Upload Section -->
                        <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-4">
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2">
                                <x-icon name="photo" class="w-5 h-5 text-indigo-500" />
                                Foto Kegiatan
                            </label>

                            <!-- Photo Upload Input -->
                            <div class="mb-4">
                                <label
                                    class="flex flex-col items-center justify-center w-full h-32 cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-lg border border-gray-300 dark:border-gray-600 transition">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <x-icon name="arrow-up-tray" class="w-8 h-8 text-gray-400 mb-2" />
                                        <p class="mb-1 text-sm text-gray-500"><span class="font-semibold">Klik untuk
                                                upload</span> atau drag & drop</p>
                                        <p class="text-xs text-gray-400">PNG, JPG, GIF (Maks. 5MB per foto)</p>
                                    </div>
                                    <input type="file" wire:model="photos" multiple accept="image/*" class="hidden">
                                </label>

                                <!-- Loading indicator -->
                                <div wire:loading wire:target="photos"
                                    class="mt-2 text-sm text-indigo-600 flex items-center gap-2">
                                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    Mengupload foto...
                                </div>

                                @error('photos.*') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Existing Photos (Edit Mode) -->
                            @if(count($existingPhotos) > 0)
                                <div class="mb-4">
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Foto Tersimpan:</p>
                                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                                        @foreach($existingPhotos as $index => $photo)
                                            <div class="relative group">
                                                <img src="{{ Storage::disk('s3')->temporaryUrl($photo, now()->addMinutes(30)) }}" alt="Photo {{ $index + 1 }}"
                                                    class="w-full h-24 object-cover rounded-lg shadow">
                                                <button type="button" wire:click="removeExistingPhoto({{ $index }})"
                                                    class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition hover:bg-red-600">
                                                    <x-icon name="x-mark" class="w-4 h-4" />
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- New Photo Previews -->
                            @if(count($photos) > 0)
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Foto Baru:</p>
                                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                                        @foreach($photos as $index => $photo)
                                            <div class="relative group">
                                                <img src="{{ $photo->temporaryUrl() }}" alt="New Photo {{ $index + 1 }}"
                                                    class="w-full h-24 object-cover rounded-lg shadow border-2 border-indigo-500">
                                                <button type="button" wire:click="removeNewPhoto({{ $index }})"
                                                    class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition hover:bg-red-600">
                                                    <x-icon name="x-mark" class="w-4 h-4" />
                                                </button>
                                                <span
                                                    class="absolute bottom-1 left-1 bg-indigo-500 text-white text-xs px-1 rounded">Baru</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Attachments (Documents) -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-1">
                                <x-icon name="paper-clip" class="w-4 h-4" />
                                Lampiran Dokumen (Opsional)
                            </label>
                            <input type="file" wire:model="attachments" multiple
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <p class="text-gray-500 text-sm mt-1">Maksimal 5MB per file (PDF, Word, Excel, dll)</p>
                            @error('attachments.*') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                            @if($attachments)
                                <div class="flex flex-wrap gap-2 mt-2">
                                    @foreach($attachments as $file)
                                        <div class="bg-gray-100 dark:bg-gray-700 rounded px-3 py-1 text-sm flex items-center gap-1">
                                            <x-icon name="paper-clip" class="w-3 h-3" />
                                            {{ $file->getClientOriginalName() }}
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Existing Attachments (Edit Mode) -->
                        @if($isEdit && $journal->attachments)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Lampiran Tersimpan
                                </label>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($journal->attachments as $attachment)
                                        <a href="{{ Storage::disk('s3')->temporaryUrl($attachment, now()->addMinutes(30)) }}" target="_blank"
                                            class="bg-blue-100 dark:bg-blue-900 rounded px-3 py-1 text-sm text-blue-700 dark:text-blue-300 hover:bg-blue-200 flex items-center gap-1">
                                            <x-icon name="paper-clip" class="w-3 h-3" />
                                            {{ basename($attachment) }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="flex gap-4 pt-4">
                            <button type="button" wire:click="saveDraft"
                                class="flex-1 py-3 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-white rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-gray-500 transition inline-flex items-center justify-center gap-2"
                                wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="saveDraft">
                                    <x-icon name="floppy-disk" class="w-4 h-4" />
                                </span>
                                <span wire:loading.remove wire:target="saveDraft">Simpan Draft</span>
                                <span wire:loading wire:target="saveDraft">Menyimpan...</span>
                            </button>
                            <button type="submit"
                                class="flex-1 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg font-semibold hover:from-indigo-600 hover:to-purple-700 transition inline-flex items-center justify-center gap-2"
                                wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="save">
                                    <x-icon name="check" class="w-4 h-4" />
                                </span>
                                <span wire:loading.remove wire:target="save">Kirim Jurnal</span>
                                <span wire:loading wire:target="save">Mengirim...</span>
                            </button>
                        </div>
                    </form>

                    <a href="{{ route('student.journals') }}"
                        class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        Kembali ke Daftar Jurnal
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>