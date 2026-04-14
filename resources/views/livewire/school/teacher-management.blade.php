<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="users" class="w-6 h-6 text-green-600" />
                        Manajemen Data Guru
                    </h2>
                    <button wire:click="openCreateModal"
                        class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <x-icon name="plus" class="w-4 h-4" />
                        Tambah Guru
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
                            placeholder="Cari nama, email, atau NIP..."
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <select wire:model.live="supervisorFilter"
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Guru</option>
                            <option value="1">Guru Pembimbing</option>
                            <option value="0">Non Pembimbing</option>
                        </select>
                    </div>
                </div>

                <!-- Teachers Table -->
                @if($teachers && $teachers->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Guru</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        NIP</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Jabatan</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Pembimbing</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Siswa PKL</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Status</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($teachers as $teacher)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-teal-500 flex items-center justify-center text-white font-bold">
                                                    {{ strtoupper(substr($teacher->user->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <p class="font-medium text-gray-900 dark:text-white">
                                                        {{ $teacher->user->name }}
                                                    </p>
                                                    <p class="text-sm text-gray-500">{{ $teacher->user->email }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                            {{ $teacher->nip ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <div>
                                                <p class="text-gray-900 dark:text-white">{{ $teacher->position ?? '-' }}</p>
                                                @if($teacher->subject)
                                                    <p class="text-sm text-gray-500">{{ $teacher->subject }}</p>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button wire:click="toggleSupervisor({{ $teacher->id }})"
                                                class="px-2 py-1 rounded-full text-xs font-semibold transition 
                                                                {{ $teacher->is_supervisor ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                                {{ $teacher->is_supervisor ? 'Ya (' . $teacher->max_students . ')' : 'Tidak' }}
                                            </button>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            @if($teacher->is_supervisor)
                                                <span
                                                    class="px-2 py-1 rounded-full text-sm font-semibold 
                                                                            {{ $teacher->active_placements_count > 0 ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-600' }}">
                                                    {{ $teacher->active_placements_count }}/{{ $teacher->max_students }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span
                                                class="px-2 py-1 rounded-full text-xs font-semibold 
                                                                {{ $teacher->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $teacher->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button wire:click="openEditModal({{ $teacher->id }})"
                                                    class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition"
                                                    title="Edit">
                                                    <x-icon name="pencil" class="w-4 h-4" />
                                                </button>
                                                <button wire:click="confirmDelete({{ $teacher->id }})"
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

                    <div class="mt-6">{{ $teachers->links() }}</div>
                @else
                    <div class="text-center py-12">
                        <x-icon name="users" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500">Belum ada data guru</p>
                        <button wire:click="openCreateModal" class="mt-4 text-indigo-600 hover:text-indigo-800">
                            + Tambah guru pertama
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
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-2xl mx-4 my-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="{{ $editMode ? 'pencil' : 'plus' }}" class="w-5 h-5 text-green-600" />
                            {{ $editMode ? 'Edit Data Guru' : 'Tambah Guru Baru' }}
                        </h3>
                        <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <form wire:submit="save">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Name -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap
                                    *</label>
                                <input type="text" wire:model="name"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Nama lengkap guru">
                                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- NIP -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NIP</label>
                                <input type="text" wire:model="nip"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Nomor Induk Pegawai">
                                @error('nip') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email
                                    *</label>
                                <input type="email" wire:model="email"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="email@example.com">
                                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Password -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Password {{ $editMode ? '(kosongkan jika tidak diubah)' : '*' }}
                                </label>
                                <input type="password" wire:model="password"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Minimal 6 karakter">
                                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Position -->
                            <div>
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jabatan</label>
                                <input type="text" wire:model="position"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Contoh: Guru, Waka Kurikulum">
                                @error('position') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Subject -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mata
                                    Pelajaran</label>
                                <input type="text" wire:model="subject"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Contoh: Pemrograman Web">
                                @error('subject') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Gender -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis
                                    Kelamin</label>
                                <select wire:model="gender"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Pilih</option>
                                    <option value="male">Laki-laki</option>
                                    <option value="female">Perempuan</option>
                                </select>
                                @error('gender') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No.
                                    Telepon</label>
                                <input type="text" wire:model="phone"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="081234567890">
                                @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Supervisor Settings -->
                            <div class="md:col-span-2 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <label class="flex items-center gap-2 cursor-pointer mb-3">
                                    <input type="checkbox" wire:model.live="is_supervisor"
                                        class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Guru Pembimbing
                                        PKL</span>
                                </label>

                                @if($is_supervisor)
                                    <div class="mt-3">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kapasitas
                                            Maksimal Siswa</label>
                                        <input type="number" wire:model="max_students" min="1" max="50"
                                            class="w-32 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                        @error('max_students') <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                            </div>

                            <!-- Status -->
                            <div class="md:col-span-2">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" wire:model="is_active"
                                        class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Guru Aktif</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-6">
                            <button type="submit"
                                class="flex-1 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition inline-flex items-center justify-center gap-2">
                                <x-icon name="check" class="w-4 h-4" />
                                {{ $editMode ? 'Update Guru' : 'Simpan Guru' }}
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
        @if($showDeleteModal && $teacherToDelete)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <x-icon name="exclamation-triangle" class="w-6 h-6 text-red-600" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Hapus Guru</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-2">
                            Apakah Anda yakin ingin menghapus guru <strong>{{ $teacherToDelete->user->name }}</strong>?
                        </p>
                        @if($teacherToDelete->active_placements_count > 0)
                            <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-3 mb-4">
                                <p class="text-red-800 dark:text-red-200 text-sm">
                                    ⚠️ Guru ini masih membimbing {{ $teacherToDelete->active_placements_count }} siswa PKL
                                    aktif.
                                </p>
                            </div>
                        @endif
                    </div>
                    <div class="flex gap-3">
                        <button wire:click="deleteTeacher"
                            class="flex-1 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition {{ $teacherToDelete->active_placements_count > 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                            {{ $teacherToDelete->active_placements_count > 0 ? 'disabled' : '' }}>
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