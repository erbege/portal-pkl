<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="users" class="w-6 h-6 text-blue-600" />
                        Manajemen Data Siswa
                    </h2>
                    <div class="flex gap-2 mt-4 sm:mt-0">
                        <a href="{{ route('export.students') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                            <x-icon name="arrow-down-tray" class="w-4 h-4" />
                            Export CSV
                        </a>
                        <button wire:click="openCreateModal"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            <x-icon name="plus" class="w-4 h-4" />
                            Tambah Siswa
                        </button>
                    </div>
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
                            placeholder="Cari nama, email, atau NIS..."
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <select wire:model.live="classFilter"
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Kelas</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select wire:model.live="statusFilter"
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Status PKL</option>
                            <option value="not_applied">Belum Mendaftar</option>
                            <option value="applied">Sudah Mendaftar</option>
                            <option value="accepted">Diterima</option>
                            <option value="active">Sedang PKL</option>
                            <option value="completed">Selesai PKL</option>
                        </select>
                    </div>
                </div>

                <!-- Students Table -->
                @if($students && $students->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Siswa</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        NIS</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Kelas</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Status PKL</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($students as $student)
                                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                                        <td class="px-4 py-3">
                                                            <div class="flex items-center gap-3">
                                                                @if($student->photo)
                                                                    <img src="{{ $student->photo_url }}" 
                                                                         class="w-10 h-10 rounded-full object-cover border-2 border-blue-200"
                                                                         alt="{{ $student->user->name }}">
                                                                @else
                                                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white font-bold">
                                                                        {{ strtoupper(substr($student->user->name, 0, 1)) }}
                                                                    </div>
                                                                @endif
                                                                <div>
                                                                    <p class="font-medium text-gray-900 dark:text-white">
                                                                        {{ $student->user->name }}
                                                                    </p>
                                                                    <p class="text-sm text-gray-500">{{ $student->user->email }}</p>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                                            {{ $student->nis }}
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <span class="px-2 py-1 bg-indigo-100 text-indigo-800 rounded text-sm">
                                                                {{ $student->class->name ?? '-' }}
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            <span
                                                                class="px-2 py-1 rounded-full text-xs 
                                                                                                {{ $student->pkl_status === 'active' ? 'bg-green-100 text-green-800' :
                                    ($student->pkl_status === 'completed' ? 'bg-blue-100 text-blue-800' :
                                        ($student->pkl_status === 'accepted' ? 'bg-cyan-100 text-cyan-800' :
                                            ($student->pkl_status === 'applied' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800'))) }}">
                                                                {{ ucfirst(str_replace('_', ' ', $student->pkl_status)) }}
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            <div class="flex items-center justify-center gap-1">
                                                                <button wire:click="openPhotoModal({{ $student->id }})"
                                                                    class="p-2 text-purple-600 hover:bg-purple-100 rounded-lg transition"
                                                                    title="Upload Foto">
                                                                    <x-icon name="photo" class="w-4 h-4" />
                                                                </button>
                                                                <button wire:click="openEditModal({{ $student->id }})"
                                                                    class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition"
                                                                    title="Edit">
                                                                    <x-icon name="pencil" class="w-4 h-4" />
                                                                </button>
                                                                <button wire:click="confirmDelete({{ $student->id }})"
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

                    <div class="mt-6">{{ $students->links() }}</div>
                @else
                    <div class="text-center py-12">
                        <x-icon name="users" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500">Belum ada data siswa</p>
                        <button wire:click="openCreateModal" class="mt-4 text-indigo-600 hover:text-indigo-800">
                            + Tambah siswa pertama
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
                            <x-icon name="{{ $editMode ? 'pencil' : 'plus' }}" class="w-5 h-5 text-blue-600" />
                            {{ $editMode ? 'Edit Data Siswa' : 'Tambah Siswa Baru' }}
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
                                    placeholder="Nama lengkap siswa">
                                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- NIS -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NIS *</label>
                                <input type="text" wire:model="nis"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Nomor Induk Siswa">
                                @error('nis') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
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

                            <!-- Class -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kelas
                                    *</label>
                                <select wire:model="class_id"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Pilih Kelas</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                                    @endforeach
                                </select>
                                @error('class_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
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

                            <!-- Address -->
                            <div class="md:col-span-2">
                                <label
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alamat</label>
                                <textarea wire:model="address" rows="2"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Alamat lengkap siswa"></textarea>
                                @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Parent Name -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Orang
                                    Tua/Wali</label>
                                <input type="text" wire:model="parent_name"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Nama orang tua/wali">
                                @error('parent_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <!-- Parent Phone -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No. Telepon
                                    Orang Tua</label>
                                <input type="text" wire:model="parent_phone"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="081234567890">
                                @error('parent_phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="flex gap-3 mt-6">
                            <button type="submit"
                                class="flex-1 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition inline-flex items-center justify-center gap-2">
                                <x-icon name="check" class="w-4 h-4" />
                                {{ $editMode ? 'Update Siswa' : 'Simpan Siswa' }}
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
        @if($showDeleteModal && $studentToDelete)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <x-icon name="exclamation-triangle" class="w-6 h-6 text-red-600" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Hapus Siswa</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">
                            Apakah Anda yakin ingin menghapus siswa <strong>{{ $studentToDelete->user->name }}</strong>?
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <button wire:click="deleteStudent"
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

        <!-- Photo Upload Modal -->
        @if($showPhotoModal && $photoStudent)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="photo" class="w-5 h-5 text-purple-600" />
                            Upload Foto Siswa
                        </h3>
                        <button wire:click="closePhotoModal" class="text-gray-500 hover:text-gray-700">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="text-center mb-4">
                        <p class="font-medium text-gray-900 dark:text-white">{{ $photoStudent->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $photoStudent->nis ?? '-' }}</p>
                    </div>

                    <!-- Current Photo -->
                    <div class="flex justify-center mb-4">
                        @if($photoStudent->photo)
                            <div class="relative">
                                <img src="{{ $photoStudent->photo_url }}" 
                                     class="w-32 h-32 rounded-full object-cover border-4 border-purple-200"
                                     alt="{{ $photoStudent->user->name }}">
                                <button wire:click="deletePhoto({{ $photoStudent->id }})"
                                    class="absolute -top-1 -right-1 p-1 bg-red-500 text-white rounded-full hover:bg-red-600"
                                    title="Hapus Foto">
                                    <x-icon name="x-mark" class="w-4 h-4" />
                                </button>
                            </div>
                        @else
                            <div class="w-32 h-32 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-white text-4xl font-bold">
                                {{ strtoupper(substr($photoStudent->user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <!-- Upload Input -->
                    <form wire:submit="uploadPhoto">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Pilih Foto Baru
                            </label>
                            <input type="file" wire:model="newPhoto" accept="image/*"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                            @error('newPhoto') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            
                            <div wire:loading wire:target="newPhoto" class="mt-2 text-purple-600 text-sm">
                                <x-icon name="arrow-path" class="w-4 h-4 inline animate-spin" /> Mengupload...
                            </div>
                        </div>

                        @if($newPhoto)
                            <div class="mb-4 text-center">
                                <p class="text-sm text-gray-500 mb-2">Preview:</p>
                                <img src="{{ $newPhoto->temporaryUrl() }}" class="w-24 h-24 rounded-full object-cover mx-auto border-2 border-purple-200">
                            </div>
                        @endif

                        <div class="flex gap-3">
                            <button type="submit"
                                class="flex-1 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition inline-flex items-center justify-center gap-2"
                                {{ !$newPhoto ? 'disabled' : '' }}>
                                <x-icon name="cloud-arrow-up" class="w-4 h-4" />
                                Upload Foto
                            </button>
                            <button type="button" wire:click="closePhotoModal"
                                class="flex-1 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>