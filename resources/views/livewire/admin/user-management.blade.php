<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="users" class="w-6 h-6 text-pink-600" />
                        Manajemen Pengguna
                    </h2>
                    <button wire:click="openCreateModal"
                        class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
                        <x-icon name="plus" class="w-4 h-4" />
                        Tambah Pengguna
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
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau email..."
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <select wire:model.live="roleFilter"
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ ucfirst(str_replace('-', ' ', $role->name)) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Users Table -->
                @if($users && $users->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Pengguna</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Email</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Role</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Terdaftar</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($users as $user)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-gradient-to-r from-pink-500 to-rose-500 flex items-center justify-center text-white font-bold">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <p class="font-medium text-gray-900 dark:text-white">{{ $user->name }}</p>
                                                    @if($user->phone)
                                                        <p class="text-sm text-gray-500">{{ $user->phone }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                            {{ $user->email }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            @foreach($user->roles as $role)
                                                                    <span
                                                                        class="px-2 py-1 rounded-full text-xs font-semibold 
                                                                                                                                                                                    {{ $role->name === 'admin' ? 'bg-red-100 text-red-800' :
                                                ($role->name === 'student' ? 'bg-blue-100 text-blue-800' :
                                                    ($role->name === 'teacher' ? 'bg-green-100 text-green-800' :
                                                        (str_contains($role->name, 'company') ? 'bg-cyan-100 text-cyan-800' : 'bg-purple-100 text-purple-800'))) }}">
                                                                        {{ ucfirst(str_replace('-', ' ', $role->name)) }}
                                                                    </span>
                                            @endforeach
                                        </td>
                                        <td class="px-4 py-3 text-center text-gray-500 text-sm">
                                            {{ $user->created_at->format('d M Y') }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button wire:click="openEditModal({{ $user->id }})"
                                                    class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition"
                                                    title="Edit">
                                                    <x-icon name="pencil" class="w-4 h-4" />
                                                </button>
                                                @if($user->id !== auth()->id())
                                                    <button wire:click="confirmDelete({{ $user->id }})"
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

                    <div class="mt-6">{{ $users->links() }}</div>
                @else
                    <div class="text-center py-12">
                        <x-icon name="users" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500">Belum ada data pengguna</p>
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
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-xl mx-4 my-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <x-icon name="{{ $editMode ? 'pencil' : 'plus' }}" class="w-5 h-5 text-pink-600" />
                            {{ $editMode ? 'Edit Data Pengguna' : 'Tambah Pengguna Baru' }}
                        </h3>
                        <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>

                    <form wire:submit="save">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap
                                    *</label>
                                <input type="text" wire:model="name"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Nama lengkap">
                                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email
                                    *</label>
                                <input type="email" wire:model="email"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="email@example.com">
                                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Password {{ $editMode ? '(kosongkan jika tidak diubah)' : '*' }}
                                </label>
                                <input type="password" wire:model="password"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="Minimal 6 karakter">
                                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No.
                                    Telepon</label>
                                <input type="text" wire:model="phone"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    placeholder="081234567890">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Role
                                    *</label>
                                <select wire:model.live="selectedRole"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <option value="">Pilih Role</option>
                                    @foreach($allowedRoles as $role)
                                        <option value="{{ $role->name }}">{{ ucwords(str_replace('-', ' ', $role->name)) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('selectedRole') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                <p class="text-xs text-gray-500 mt-1">Admin hanya dapat membuat: Admin, School Admin,
                                    Company Admin</p>
                            </div>

                            {{-- School Dropdown - Only show when school-admin selected --}}
                            @if($selectedRole === 'school-admin')
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sekolah
                                        *</label>
                                    <input type="text" wire:model.live.debounce.300ms="schoolSearch"
                                        placeholder="Cari sekolah..."
                                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white mb-2">
                                    <select wire:model="school_id"
                                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                        <option value="">Pilih Sekolah</option>
                                        @foreach($schools as $school)
                                            <option value="{{ $school->id }}">{{ $school->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('school_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            @endif

                            {{-- Company Dropdown - Only show when company-admin selected --}}
                            @if($selectedRole === 'company-admin')
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Perusahaan
                                        *</label>
                                    <input type="text" wire:model.live.debounce.300ms="companySearch"
                                        placeholder="Cari perusahaan..."
                                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white mb-2">
                                    <select wire:model="company_id"
                                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                        <option value="">Pilih Perusahaan</option>
                                        @foreach($companies as $company)
                                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('company_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>

                        <div class="flex gap-3 mt-6">
                            <button type="submit"
                                class="flex-1 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition inline-flex items-center justify-center gap-2">
                                <x-icon name="check" class="w-4 h-4" />
                                {{ $editMode ? 'Update Pengguna' : 'Simpan Pengguna' }}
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
        @if($showDeleteModal && $userToDelete)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-md mx-4">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <x-icon name="exclamation-triangle" class="w-6 h-6 text-red-600" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Hapus Pengguna</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">
                            Apakah Anda yakin ingin menghapus pengguna <strong>{{ $userToDelete->name }}</strong>?
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <button wire:click="deleteUser"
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