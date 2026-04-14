<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="calendar-days" class="w-6 h-6 text-orange-600" />
                        Pengajuan Izin
                    </h2>
                    @if($hasPlacement)
                        <button wire:click="openCreateModal"
                            class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition">
                            <x-icon name="plus" class="w-4 h-4" />
                            Ajukan Izin Baru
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

                @if(session()->has('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded flex items-center gap-2">
                        <x-icon name="x-circle" class="w-5 h-5" />
                        {{ session('error') }}
                    </div>
                @endif

                @if(!$hasPlacement)
                    <div class="text-center py-12">
                        <x-icon name="exclamation-triangle" class="w-16 h-16 text-yellow-400 mx-auto mb-4" />
                        <p class="text-gray-500 dark:text-gray-400">Anda belum memiliki penempatan PKL aktif.</p>
                        <p class="text-gray-400 text-sm mt-2">Pengajuan izin hanya tersedia untuk siswa dengan PKL aktif.
                        </p>
                    </div>
                @elseif($requests && $requests->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Tanggal</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Jenis</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Alasan</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Durasi</th>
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
                                                        <td class="px-4 py-3">
                                                            <span
                                                                class="px-2 py-1 rounded text-xs font-medium
                                                                                                {{ $request->type === 'sick' ? 'bg-red-100 text-red-800' :
                                    ($request->type === 'personal' ? 'bg-blue-100 text-blue-800' :
                                        ($request->type === 'family' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800')) }}">
                                                                {{ $request->type_text }}
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400 max-w-xs">
                                                            <p class="truncate">{{ $request->reason }}</p>
                                                        </td>
                                                        <td class="px-4 py-3 text-center text-gray-900 dark:text-white font-medium">
                                                            {{ $request->duration }} hari
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            <span
                                                                class="px-2 py-1 rounded-full text-xs font-medium
                                                                                                {{ $request->status === 'approved' ? 'bg-green-100 text-green-800' :
                                    ($request->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                                {{ $request->status_text }}
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            <div class="flex items-center justify-center gap-1">
                                                                @if($request->attachment)
                                                                    <a href="{{ $request->attachment_url }}" target="_blank"
                                                                        class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition"
                                                                        title="Lihat Lampiran">
                                                                        <x-icon name="paper-clip" class="w-4 h-4" />
                                                                    </a>
                                                                @endif
                                                                @if($request->status === 'pending')
                                                                    <button wire:click="openEditModal({{ $request->id }})"
                                                                        class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition"
                                                                        title="Edit">
                                                                        <x-icon name="pencil" class="w-4 h-4" />
                                                                    </button>
                                                                    <button wire:click="confirmDelete({{ $request->id }})"
                                                                        class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition"
                                                                        title="Hapus">
                                                                        <x-icon name="trash" class="w-4 h-4" />
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-6">{{ $requests->links() }}</div>
                @else
                    <div class="text-center py-12">
                        <x-icon name="calendar-days" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500">Belum ada pengajuan izin</p>
                        <button wire:click="openCreateModal" class="mt-4 text-orange-600 hover:text-orange-800">
                            + Ajukan izin pertama
                        </button>
                    </div>
                @endif

                <a href="{{ route('student.dashboard') }}"
                    class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        @if($showModal)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto py-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-lg mx-4 my-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="{{ $editMode ? 'pencil' : 'plus' }}" class="w-5 h-5 text-orange-600" />
                            {{ $editMode ? 'Edit Pengajuan Izin' : 'Ajukan Izin Baru' }}
                        </h3>
                        <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <form wire:submit="save">
                        <div class="space-y-4">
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

                            <!-- Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Jenis Izin *
                                </label>
                                <select wire:model="type"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="sick">🤒 Sakit</option>
                                    <option value="personal">📋 Keperluan Pribadi</option>
                                    <option value="family">👨‍👩‍👧 Urusan Keluarga</option>
                                    <option value="other">📝 Lainnya</option>
                                </select>
                                @error('type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Reason -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Alasan Izin *
                                </label>
                                <textarea wire:model="reason" rows="3"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Jelaskan alasan pengajuan izin Anda..."></textarea>
                                @error('reason') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Attachment -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Lampiran (opsional)
                                </label>
                                <input type="file" wire:model="attachment" accept=".pdf,.jpg,.jpeg,.png"
                                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                                <p class="text-xs text-gray-400 mt-1">Surat keterangan dokter, dll. (PDF/JPG/PNG, max 2MB)
                                </p>
                                @error('attachment') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                                <div wire:loading wire:target="attachment" class="mt-2 text-orange-600 text-sm">
                                    <x-icon name="arrow-path" class="w-4 h-4 inline animate-spin" /> Mengupload...
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-6">
                            <button type="submit"
                                class="flex-1 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition inline-flex items-center justify-center gap-2">
                                <x-icon name="check" class="w-4 h-4" />
                                {{ $editMode ? 'Update' : 'Kirim Pengajuan' }}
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

        <!-- Delete Confirmation Modal -->
        @if($showDeleteModal && $requestToDelete)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <x-icon name="exclamation-triangle" class="w-6 h-6 text-red-600" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Hapus Pengajuan</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">
                            Apakah Anda yakin ingin menghapus pengajuan izin tanggal
                            <strong>{{ $requestToDelete->start_date->format('d/m/Y') }}</strong>?
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <button wire:click="deleteRequest"
                            class="flex-1 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            Ya, Hapus
                        </button>
                        <button wire:click="cancelDelete"
                            class="flex-1 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>