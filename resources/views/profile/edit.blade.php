<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profil Saya') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            
            <!-- Compact Profile Header -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-3">
                    <div class="flex items-center gap-3">
                        @if(isset($student) && $student && $student->photo)
                            <img src="{{ $student->photo_url }}" class="w-12 h-12 rounded-full object-cover border-2 border-white/50" alt="{{ $user->name }}">
                        @else
                            <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center text-xl font-bold text-white">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="flex-1 text-white">
                            <h1 class="text-lg font-bold">{{ $user->name }}</h1>
                            <p class="text-blue-200 text-xs">{{ $user->email }}</p>
                        </div>
                        @foreach($user->roles as $role)
                            @php
                                $roleColors = [
                                    'student' => 'bg-cyan-600 text-white',
                                    'teacher' => 'bg-purple-600 text-white',
                                    'school-admin' => 'bg-indigo-600 text-white',
                                    'company-admin' => 'bg-orange-600 text-white',
                                    'company-mentor' => 'bg-amber-600 text-white',
                                    'admin' => 'bg-red-600 text-white',
                                    'super-admin' => 'bg-rose-600 text-white',
                                ];
                                $color = $roleColors[$role->name] ?? 'bg-gray-600 text-white';
                            @endphp
                            <span class="px-2 py-0.5 rounded text-xs font-medium {{ $color }}">
                                {{ ucwords(str_replace('-', ' ', $role->name)) }}
                            </span>
                        @endforeach
                        @if(isset($canPrintCard) && $canPrintCard && isset($student))
                            <a href="{{ route('student.card') }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-white text-indigo-600 rounded-lg hover:bg-indigo-50 text-xs font-medium">
                                <x-icon name="identification" class="w-4 h-4" /> Cetak Kartu
                            </a>
                        @endif
                    </div>
                </div>

                @if(isset($student) && $student)
                    <div class="p-4 text-xs">
                        <!-- Data Pribadi & Orang Tua -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mb-3">
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">Nama Lengkap</span>
                                <p class="font-medium text-gray-900 dark:text-white truncate">{{ $user->name }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">TTL</span>
                                <p class="font-medium text-gray-900 dark:text-white truncate">{{ $student->birth_place ?? '-' }}{{ $student->birth_date ? ', ' . $student->birth_date->format('d/m/Y') : '' }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">Email</span>
                                <p class="font-medium text-gray-900 dark:text-white truncate">{{ $user->email }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">No. Telp</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $user->phone ?? '-' }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2 md:col-span-2">
                                <span class="text-gray-400">Alamat</span>
                                <p class="font-medium text-gray-900 dark:text-white truncate">{{ $student->address ?? '-' }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">Nama Ortu/Wali</span>
                                <p class="font-medium text-gray-900 dark:text-white truncate">{{ $student->parent_name ?? '-' }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">Telp Ortu/Wali</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $student->parent_phone ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Data Akademik -->
                        <div class="grid grid-cols-5 gap-2 mb-3">
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">NIS</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $student->nis ?? '-' }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">NISN</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $student->nisn ?? '-' }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">Kelas</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $student->class->name ?? '-' }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">Status PKL</span>
                                <p class="font-medium {{ $student->pkl_status === 'active' ? 'text-green-600' : 'text-gray-900 dark:text-white' }}">
                                    {{ ucwords(str_replace('_', ' ', $student->pkl_status)) }}
                                </p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">Sekolah</span>
                                <p class="font-medium text-gray-900 dark:text-white truncate">{{ Str::limit($student->school->name ?? '-', 20) }}</p>
                            </div>
                        </div>

                        @if(isset($placement) && $placement)
                            <div class="flex items-center justify-between bg-green-50 dark:bg-green-900/20 rounded p-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-green-100 rounded flex items-center justify-center text-green-600 font-bold text-xs">
                                        {{ strtoupper(substr($placement->company->name ?? '?', 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $placement->company->name ?? '-' }}</p>
                                        <p class="text-gray-500" style="font-size:10px">{{ $placement->start_date->format('d/m/Y') }} - {{ $placement->end_date->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-lg font-bold text-green-600">{{ $placement->progress_percentage }}%</span>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                @if(isset($teacher) && $teacher)
                    <div class="p-4 text-xs">
                        <div class="grid grid-cols-4 gap-2">
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">NIP</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $teacher->nip ?? '-' }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">Jabatan</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $teacher->position ?? '-' }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">Mapel</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $teacher->subject ?? '-' }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">Sekolah</span>
                                <p class="font-medium text-gray-900 dark:text-white truncate">{{ $teacher->school->name ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(isset($company) && $company)
                    <div class="p-4 text-xs">
                        <div class="grid grid-cols-4 gap-2">
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2 col-span-2">
                                <span class="text-gray-400">Perusahaan</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $company->name }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">Bidang</span>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $company->business_field ?? '-' }}</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded p-2">
                                <span class="text-gray-400">Status</span>
                                <p class="font-medium {{ $company->is_verified ? 'text-green-600' : 'text-yellow-600' }}">
                                    {{ $company->is_verified ? 'Verified' : 'Pending' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Settings Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4">
                    <h3 class="font-bold text-gray-900 dark:text-white mb-3 text-sm flex items-center gap-1">
                        <x-icon name="pencil-square" class="w-4 h-4 text-blue-500" /> Update Profil
                    </h3>
                    @include('profile.partials.update-profile-information-form')
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4">
                    <h3 class="font-bold text-gray-900 dark:text-white mb-3 text-sm flex items-center gap-1">
                        <x-icon name="key" class="w-4 h-4 text-yellow-500" /> Ganti Password
                    </h3>
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <details class="bg-white dark:bg-gray-800 rounded-xl shadow">
                <summary class="px-4 py-3 cursor-pointer text-sm font-medium text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl flex items-center gap-1">
                    <x-icon name="trash" class="w-4 h-4" /> Hapus Akun
                </summary>
                <div class="px-4 pb-4">
                    @include('profile.partials.delete-user-form')
                </div>
            </details>
        </div>
    </div>
</x-app-layout>