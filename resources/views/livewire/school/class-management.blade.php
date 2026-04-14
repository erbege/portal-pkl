<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="academic-cap" class="w-6 h-6 text-purple-600" />
                        Manajemen Kelas
                    </h2>
                    <button wire:click="openCreateModal"
                        class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <x-icon name="plus" class="w-4 h-4" />
                        Tambah Kelas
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
                            placeholder="Cari nama kelas atau jurusan..."
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <select wire:model.live="gradeFilter"
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Tingkat</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade }}">Kelas {{ $grade }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Classes Table -->
                @if($classes && $classes->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Kelas</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Tingkat</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Jurusan</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Tahun Ajaran</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Wali Kelas</th>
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
                                @foreach($classes as $class)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-2">
                                                <div
                                                    class="w-10 h-10 rounded-lg bg-gradient-to-r from-purple-500 to-indigo-500 flex items-center justify-center text-white font-bold">
                                                    {{ $class->grade }}
                                                </div>
                                                <span
                                                    class="font-medium text-gray-900 dark:text-white">{{ $class->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-sm font-semibold">
                                                {{ $class->grade }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                            {{ $class->major ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-center text-gray-600 dark:text-gray-400">
                                            {{ $class->academic_year }}
                                        </td>
                                        <td class="px-4 py-3">
                                            @if($class->homeroomTeacher)
                                                <div class="flex items-center gap-2">
                                                    <div
                                                        class="w-8 h-8 rounded-full bg-gradient-to-r from-green-500 to-teal-500 flex items-center justify-center text-white text-sm font-bold">
                                                        {{ strtoupper(substr($class->homeroomTeacher->name, 0, 1)) }}
                                                    </div>
                                                    <span
                                                        class="text-gray-900 dark:text-white">{{ $class->homeroomTeacher->name }}</span>
                                                </div>
                                            @else
                                                <span class="text-gray-400">Belum ditentukan</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                                                {{ $class->students_count }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button wire:click="toggleActive({{ $class->id }})"
                                                class="px-2 py-1 rounded-full text-xs font-semibold transition 
                                                        {{ $class->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                                {{ $class->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </button>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button wire:click="openEditModal({{ $class->id }})"
                                                    class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition"
                                                    title="Edit">
                                                    <x-icon name="pencil" class="w-4 h-4" />
                                                </button>
                                                <button wire:click="confirmDelete({{ $class->id }})"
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

                    <div class="mt-6">{{ $classes->links() }}</div>
                @else
                    <div class="text-center py-12">
                        <x-icon name="academic-cap" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500">Belum ada data kelas</p>
                        <button wire:click="openCreateModal" class="mt-4 text-indigo-600 hover:text-indigo-800">
                            + Tambah kelas pertama
                        </button>
                    </div>
                @endif

                <a href="{{ route('school.dashboard') }}"
                    class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        @if($showModal)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto py-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-xl mx-4 my-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="{{ $editMode ? 'pencil' : 'plus' }}" class="w-5 h-5 text-purple-600" />
                            {{ $editMode ? 'Edit Data Kelas' : 'Tambah Kelas Baru' }}
                        </h3>
                        <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <form wire:submit="save">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Name -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Kelas
                                    *</label>
                                <input type="text" wire:model="name"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Contoh: XII RPL 1">
                                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Grade -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tingkat/Kelas
                                    *</label>
                                <select wire:model="grade"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Pilih Tingkat</option>
                                    <option value="10">Kelas 10</option>
                                    <option value="11">Kelas 11</option>
                                    <option value="12">Kelas 12</option>
                                    <option value="13">Kelas 13</option>
                                </select>
                                @error('grade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Major -->
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jurusan</label>
                                <input type="text" wire:model="major"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Contoh: RPL, TKJ, MM">
                                @error('major') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Academic Year -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tahun Ajaran
                                    *</label>
                                <input type="text" wire:model="academic_year"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Contoh: 2024/2025">
                                @error('academic_year') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Homeroom Teacher -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Wali
                                    Kelas</label>
                                <select wire:model="homeroom_teacher_id"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Pilih Wali Kelas</option>
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">{{ $teacher->user->name }}</option>
                                    @endforeach
                                </select>
                                @error('homeroom_teacher_id') <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="md:col-span-2">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" wire:model="is_active"
                                        class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Kelas Aktif</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-6">
                            <button type="submit"
                                class="flex-1 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition inline-flex items-center justify-center gap-2">
                                <x-icon name="check" class="w-4 h-4" />
                                {{ $editMode ? 'Update Kelas' : 'Simpan Kelas' }}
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
        @if($showDeleteModal && $classToDelete)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <x-icon name="exclamation-triangle" class="w-6 h-6 text-red-600" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Hapus Kelas</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-2">
                            Apakah Anda yakin ingin menghapus kelas <strong>{{ $classToDelete->name }}</strong>?
                        </p>
                        @if($classToDelete->students_count > 0)
                            <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-3 mb-4">
                                <p class="text-red-800 dark:text-red-200 text-sm">
                                    ⚠️ Kelas ini memiliki {{ $classToDelete->students_count }} siswa. Pindahkan siswa terlebih
                                    dahulu.
                                </p>
                            </div>
                        @endif
                    </div>
                    <div class="flex gap-3">
                        <button wire:click="deleteClass"
                            class="flex-1 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition {{ $classToDelete->students_count > 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                            {{ $classToDelete->students_count > 0 ? 'disabled' : '' }}>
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