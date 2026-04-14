<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="document-text" class="w-6 h-6 text-purple-600" />
                        Pengajuan Dispensasi
                    </h2>
                    @if($canManage)
                        <button wire:click="openCreateModal"
                            class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                            <x-icon name="plus" class="w-4 h-4" />
                            Buat Pengajuan
                        </button>
                    @endif
                </div>

                @if(session()->has('success'))
                    <div
                        class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded flex items-center gap-2">
                        <x-icon name="check-circle" class="w-5 h-5" />
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Filters -->
                <div class="flex flex-wrap gap-4 mb-6">
                    <input type="text" wire:model.live.debounce.300ms="search"
                        placeholder="Cari alasan atau perusahaan..."
                        class="flex-1 min-w-[200px] rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <select wire:model.live="statusFilter"
                        class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <option value="">Semua Status</option>
                        <option value="pending">Menunggu</option>
                        <option value="approved">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                        <option value="cancelled">Dibatalkan</option>
                    </select>
                </div>

                @if($requests && $requests->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Tanggal</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Perusahaan</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Alasan</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Siswa</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Status</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($requests as $request)
                                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                                        <td class="px-4 py-3">
                                                            <p class="font-medium text-gray-900 dark:text-white">
                                                                {{ $request->start_date->format('d/m/Y') }}
                                                            </p>
                                                            @if($request->start_date->ne($request->end_date))
                                                                <p class="text-xs text-gray-500">s/d {{ $request->end_date->format('d/m/Y') }}</p>
                                                            @endif
                                                        </td>
                                                        <td class="px-4 py-3 text-gray-900 dark:text-white">
                                                            {{ $request->company->name ?? '-' }}
                                                        </td>
                                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400 max-w-xs">
                                                            <p class="truncate">{{ $request->reason }}</p>
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            <span
                                                                class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-medium">
                                                                {{ $request->students->count() }} siswa
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            <span
                                                                class="px-2 py-1 rounded-full text-xs font-medium
                                                                                                                                        {{ $request->status === 'approved' ? 'bg-green-100 text-green-800' :
                                    ($request->status === 'rejected' ? 'bg-red-100 text-red-800' :
                                        ($request->status === 'cancelled' ? 'bg-gray-100 text-gray-800' : 'bg-yellow-100 text-yellow-800')) }}">
                                                                {{ $request->status_text }}
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            <button wire:click="showDetail({{ $request->id }})"
                                                                class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition"
                                                                title="Detail">
                                                                <x-icon name="eye" class="w-4 h-4" />
                                                            </button>
                                                            @if($request->attachment)
                                                                <a href="{{ $request->attachment_url }}" target="_blank"
                                                                    class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition inline-block"
                                                                    title="Lampiran">
                                                                    <x-icon name="paper-clip" class="w-4 h-4" />
                                                                </a>
                                                            @endif
                                                            @if($canManage && $request->status === 'pending')
                                                                <button wire:click="confirmCancel({{ $request->id }})"
                                                                    class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition"
                                                                    title="Batalkan">
                                                                    <x-icon name="x-circle" class="w-4 h-4" />
                                                                </button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-6">{{ $requests->links() }}</div>
                @else
                    <div class="text-center py-12">
                        <x-icon name="document-text" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500">Belum ada pengajuan dispensasi</p>
                        @if($canManage)
                            <button wire:click="openCreateModal" class="mt-4 text-purple-600 hover:text-purple-800">
                                + Buat pengajuan pertama
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Create Modal -->
        @if($showModal)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto py-4">
                <div
                    class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-2xl mx-4 my-auto max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="document-plus" class="w-5 h-5 text-purple-600" />
                            Pengajuan Dispensasi Baru
                        </h3>
                        <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <form wire:submit="save">
                        <div class="space-y-4">
                            <!-- Company Selection -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Perusahaan Tujuan *
                                </label>
                                <select wire:model.live="company_id"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">-- Pilih Perusahaan --</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                                    @endforeach
                                </select>
                                @error('company_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Student Selection -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Siswa yang Didispensasi *
                                </label>
                                @if(count($availableStudents) > 0)
                                    <div class="border rounded-lg p-3 dark:border-gray-600 bg-gray-50 dark:bg-gray-700/50">
                                        <div class="flex justify-between items-center mb-2 pb-2 border-b dark:border-gray-600">
                                            <span class="text-xs font-semibold text-gray-500 uppercase">Pilih Siswa</span>
                                            <button type="button"
                                                wire:click="$set('selectedStudentIds', {{ collect($availableStudents)->pluck('id') }})"
                                                class="text-xs text-purple-600 hover:text-purple-800 font-medium">
                                                Pilih Semua
                                            </button>
                                        </div>
                                        <div class="max-h-48 overflow-y-auto space-y-1">
                                            @foreach($availableStudents as $student)
                                                <label
                                                    class="flex items-center gap-3 p-2 hover:bg-white dark:hover:bg-gray-600 rounded cursor-pointer transition">
                                                    <input type="checkbox" wire:model="selectedStudentIds"
                                                        value="{{ $student->id }}"
                                                        class="rounded border-gray-300 text-purple-600 focus:ring-purple-500 w-4 h-4">
                                                    <div class="flex-1">
                                                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                                                            {{ $student->user->name }}
                                                        </p>
                                                        <p class="text-xs text-gray-500">{{ $student->class->name ?? '-' }}</p>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                        <div class="mt-2 pt-2 border-t dark:border-gray-600 flex justify-between items-center">
                                            <span class="text-xs text-gray-500">Total: {{ count($availableStudents) }}
                                                siswa</span>
                                            <span class="text-xs font-medium text-purple-600">{{ count($selectedStudentIds) }}
                                                dipilih</span>
                                        </div>
                                    </div>
                                    @error('selectedStudentIds') <span
                                    class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                                @elseif($company_id)
                                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded">
                                        <p class="text-yellow-700 text-sm">Tidak ada siswa yang terdata di perusahaan ini.</p>
                                    </div>
                                @else
                                    <p class="text-gray-500 text-sm italic">Pilih perusahaan terlebih dahulu untuk melihat
                                        daftar siswa.</p>
                                @endif
                            </div>

                            <!-- Date Range -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        Tanggal Mulai *
                                    </label>
                                    <input type="date" wire:model="start_date"
                                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    @error('start_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                        Tanggal Selesai *
                                    </label>
                                    <input type="date" wire:model="end_date"
                                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    @error('end_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Reason -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Alasan Dispensasi *
                                </label>
                                <input type="text" wire:model="reason"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Contoh: Ujian Semester, Kegiatan Sekolah, dll">
                                @error('reason') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Keterangan Tambahan
                                </label>
                                <textarea wire:model="description" rows="2"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Penjelasan detail (opsional)"></textarea>
                            </div>

                            <!-- Attachment -->
                            <div x-data="{ uploading: false, progress: 0 }" x-on:livewire-upload-start="uploading = true"
                                x-on:livewire-upload-finish="uploading = false; progress = 0"
                                x-on:livewire-upload-cancel="uploading = false"
                                x-on:livewire-upload-error="uploading = false"
                                x-on:livewire-upload-progress="progress = $event.detail.progress">

                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Surat Dispensasi (opsional)
                                </label>
                                <input type="file" wire:model="attachment" accept=".pdf,.jpg,.jpeg,.png"
                                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 dark:file:bg-purple-900/30 dark:file:text-purple-400">
                                <p class="text-xs text-gray-400 mt-1">PDF/JPG/PNG, max 2MB</p>
                                @error('attachment') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                                <!-- Progress Bar -->
                                <div x-show="uploading" x-cloak class="mt-3">
                                    <div class="flex items-center justify-between mb-1">
                                        <span
                                            class="text-sm font-medium text-purple-700 dark:text-purple-400">Mengupload...</span>
                                        <span class="text-sm font-medium text-purple-700 dark:text-purple-400"
                                            x-text="progress + '%'"></span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5 overflow-hidden">
                                        <div class="bg-gradient-to-r from-purple-500 to-purple-600 h-2.5 rounded-full transition-all duration-300 ease-out"
                                            :style="'width: ' + progress + '%'">
                                        </div>
                                    </div>
                                </div>

                                <!-- Upload Success -->
                                @if($attachment)
                                    <div
                                        class="mt-3 flex items-center gap-2 text-green-600 dark:text-green-400 bg-green-50 dark:bg-green-900/20 p-2 rounded-lg">
                                        <x-icon name="check-circle" class="w-5 h-5" />
                                        <span class="text-sm font-medium">File berhasil dipilih</span>
                                        <span
                                            class="text-xs text-gray-500 dark:text-gray-400 ml-auto">{{ $attachment->getClientOriginalName() }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex gap-3 mt-6">
                            <button type="submit"
                                class="flex-1 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition inline-flex items-center justify-center gap-2">
                                <x-icon name="paper-airplane" class="w-4 h-4" />
                                Kirim Pengajuan
                            </button>
                            <button type="button" wire:click="closeModal"
                                class="flex-1 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- Detail Modal -->
        @if($showDetailModal && $detailRequest)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto py-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-lg mx-4 my-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Detail Dispensasi</h3>
                        <button wire:click="closeDetailModal" class="text-gray-500 hover:text-gray-700">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Perusahaan</span>
                            <span
                                class="font-medium text-gray-900 dark:text-white">{{ $detailRequest->company->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tanggal</span>
                            <span class="font-medium text-gray-900 dark:text-white">
                                {{ $detailRequest->start_date->format('d/m/Y') }} -
                                {{ $detailRequest->end_date->format('d/m/Y') }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Durasi</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $detailRequest->duration }}
                                hari</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block mb-1">Alasan</span>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $detailRequest->reason }}</p>
                            @if($detailRequest->description)
                                <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $detailRequest->description }}</p>
                            @endif
                        </div>
                        <div>
                            <span class="text-gray-500 block mb-2">Siswa ({{ $detailRequest->students->count() }})</span>
                            <div class="flex flex-wrap gap-2">
                                @foreach($detailRequest->students as $student)
                                    <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs">
                                        {{ $student->user->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="flex justify-between items-center pt-4 border-t">
                            <span class="text-gray-500">Status</span>
                            <span class="px-3 py-1 rounded-full text-sm font-medium
                                                    {{ $detailRequest->status === 'approved' ? 'bg-green-100 text-green-800' :
            ($detailRequest->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ $detailRequest->status_text }}
                            </span>
                        </div>
                        @if($detailRequest->status === 'rejected' && $detailRequest->rejection_reason)
                            <div class="bg-red-50 p-3 rounded">
                                <span class="text-red-600 font-medium text-xs">Alasan Ditolak:</span>
                                <p class="text-red-700">{{ $detailRequest->rejection_reason }}</p>
                            </div>
                        @endif
                        @if($detailRequest->status === 'cancelled')
                            <div class="bg-gray-50 p-3 rounded">
                                <span class="text-gray-600 font-medium text-xs">Dibatalkan pada:</span>
                                <p class="text-gray-700">{{ $detailRequest->cancelled_at?->format('d/m/Y H:i') ?? '-' }}</p>
                            </div>
                        @endif
                    </div>

                    @if($canManage && $detailRequest->status === 'pending')
                        <div class="flex gap-3 mt-6">
                            <button wire:click="confirmCancel({{ $detailRequest->id }})"
                                class="flex-1 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center justify-center gap-2">
                                <x-icon name="x-circle" class="w-5 h-5" />
                                Batalkan Pengajuan
                            </button>
                            <button wire:click="closeDetailModal"
                                class="flex-1 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition flex items-center justify-center gap-2">
                                Tutup
                            </button>
                        </div>
                    @else
                        <button wire:click="closeDetailModal"
                            class="w-full mt-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition flex items-center justify-center gap-2">
                            <x-icon name="x-mark" class="w-5 h-5" />
                            Tutup
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Cancel Confirmation Modal -->
    @if($showCancelModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[60]"
            wire:click.self="closeCancelModal">
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 w-full max-w-md mx-4 shadow-2xl transform transition-all">
                <div class="text-center">
                    <!-- Warning Icon -->
                    <div
                        class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 dark:bg-red-900/30 mb-4">
                        <x-icon name="exclamation-triangle" class="h-8 w-8 text-red-600 dark:text-red-400" />
                    </div>

                    <!-- Title -->
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                        Batalkan Pengajuan Dispensasi?
                    </h3>

                    <!-- Description -->
                    <p class="text-gray-500 dark:text-gray-400 text-sm mb-6">
                        Tindakan ini tidak dapat dibatalkan. Pengajuan dispensasi yang sudah dibatalkan tidak dapat
                        diaktifkan kembali.
                    </p>

                    <!-- Buttons -->
                    <div class="flex gap-3">
                        <button wire:click="closeCancelModal"
                            class="flex-1 py-2.5 px-4 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition font-medium">
                            Kembali
                        </button>
                        <button wire:click="cancelRequest"
                            class="flex-1 py-2.5 px-4 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium flex items-center justify-center gap-2">
                            <x-icon name="x-circle" class="w-4 h-4" />
                            Ya, Batalkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>