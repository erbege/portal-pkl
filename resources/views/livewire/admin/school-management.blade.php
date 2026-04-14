<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="building-library" class="w-6 h-6 text-indigo-600" />
                        Manajemen Sekolah
                    </h2>
                    <button wire:click="openCreateModal"
                        class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <x-icon name="plus" class="w-4 h-4" />
                        Tambah Sekolah
                    </button>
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

                <!-- Filters -->
                <div class="flex flex-wrap gap-4 mb-6">
                    <div class="flex-1 min-w-64">
                        <input type="text" wire:model.live.debounce.300ms="search"
                            placeholder="Cari nama, NPSN, atau kota..."
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <select wire:model.live="statusFilter"
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <!-- Schools Table -->
                @if($schools && $schools->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Sekolah</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        NPSN</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Lokasi</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Kelas</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Guru</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Siswa</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Status PKL Siswa</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Status</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($schools as $school)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-12 h-12 rounded-lg bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold">
                                                    {{ strtoupper(substr($school->name, 0, 2)) }}
                                                </div>
                                                <div>
                                                    <p class="font-medium text-gray-900 dark:text-white">{{ $school->name }}</p>
                                                    @if($school->principal_name)
                                                        <p class="text-sm text-gray-500">Kepsek: {{ $school->principal_name }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                            {{ $school->npsn ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <p class="text-gray-900 dark:text-white">{{ $school->city }}</p>
                                            @if($school->province)
                                                <p class="text-sm text-gray-500">{{ $school->province }}</p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-sm font-semibold">
                                                {{ $school->classes_count }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                                                {{ $school->teachers_count }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                                                {{ $school->students_count }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap gap-1 justify-center">
                                                @if($school->students_pending_count > 0)
                                                    <span
                                                        class="px-2 py-0.5 bg-yellow-100 text-yellow-800 rounded-full text-xs font-medium"
                                                        title="Pending">
                                                        🕐 {{ $school->students_pending_count }}
                                                    </span>
                                                @endif
                                                @if($school->students_in_progress_count > 0)
                                                    <span
                                                        class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded-full text-xs font-medium"
                                                        title="Sedang PKL">
                                                        🔄 {{ $school->students_in_progress_count }}
                                                    </span>
                                                @endif
                                                @if($school->students_completed_count > 0)
                                                    <span
                                                        class="px-2 py-0.5 bg-green-100 text-green-800 rounded-full text-xs font-medium"
                                                        title="Selesai PKL">
                                                        ✅ {{ $school->students_completed_count }}
                                                    </span>
                                                @endif
                                                @if($school->students_pending_count == 0 && $school->students_in_progress_count == 0 && $school->students_completed_count == 0)
                                                    <span class="text-gray-400 text-xs">-</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button wire:click="toggleActive({{ $school->id }})"
                                                class="px-2 py-1 rounded-full text-xs font-semibold transition 
                                                                        {{ $school->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
                                                {{ $school->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </button>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button wire:click="openEditModal({{ $school->id }})"
                                                    class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition"
                                                    title="Edit">
                                                    <x-icon name="pencil" class="w-4 h-4" />
                                                </button>
                                                <button wire:click="confirmDelete({{ $school->id }})"
                                                    class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition"
                                                    title="Hapus">
                                                    <x-icon name="trash" class="w-4 h-4" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">{{ $schools->links() }}</div>
                @else
                    <div class="text-center py-12">
                        <x-icon name="building-library" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500">Belum ada data sekolah</p>
                        <button wire:click="openCreateModal" class="mt-4 text-indigo-600 hover:text-indigo-800">
                            + Tambah sekolah pertama
                        </button>
                    </div>
                @endif

                <a href="{{ route('admin.dashboard') }}"
                    class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        @if($showModal)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto py-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-2xl mx-4 my-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="{{ $editMode ? 'pencil' : 'plus' }}" class="w-5 h-5 text-indigo-600" />
                            {{ $editMode ? 'Edit Data Sekolah' : 'Tambah Sekolah Baru' }}
                        </h3>
                        <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <form wire:submit="save">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Sekolah
                                    *</label>
                                <input type="text" wire:model="name"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="SMK Negeri 1 Jakarta">
                                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NPSN</label>
                                <input type="text" wire:model="npsn"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="20100001">
                                @error('npsn') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kepala
                                    Sekolah</label>
                                <input type="text" wire:model="principal_name"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Nama Kepala Sekolah">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alamat
                                    *</label>
                                <textarea wire:model="address" rows="2"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Alamat lengkap sekolah"></textarea>
                                @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kota
                                    *</label>
                                <input type="text" wire:model="city"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Jakarta">
                                @error('city') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Provinsi</label>
                                <input type="text" wire:model="province"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="DKI Jakarta">
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telepon</label>
                                <input type="text" wire:model="phone"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="021-12345678">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                                <input type="email" wire:model="email"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="info@school.sch.id">
                            </div>

                            <div class="md:col-span-2">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" wire:model="is_active"
                                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Sekolah Aktif</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-6">
                            <button type="submit"
                                class="flex-1 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition inline-flex items-center justify-center gap-2">
                                <x-icon name="check" class="w-4 h-4" />
                                {{ $editMode ? 'Update Sekolah' : 'Simpan Sekolah' }}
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
        @if($showDeleteModal && $schoolToDelete)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <x-icon name="exclamation-triangle" class="w-6 h-6 text-red-600" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Hapus Sekolah</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-2">
                            Apakah Anda yakin ingin menghapus sekolah <strong>{{ $schoolToDelete->name }}</strong>?
                        </p>
                        @if($schoolToDelete->students_count > 0)
                            <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-3 mb-4">
                                <p class="text-red-800 dark:text-red-200 text-sm">
                                    ⚠️ Sekolah ini memiliki {{ $schoolToDelete->students_count }} siswa.
                                </p>
                            </div>
                        @endif
                    </div>
                    <div class="flex gap-3">
                        <button wire:click="deleteSchool"
                            class="flex-1 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition {{ $schoolToDelete->students_count > 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                            {{ $schoolToDelete->students_count > 0 ? 'disabled' : '' }}>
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