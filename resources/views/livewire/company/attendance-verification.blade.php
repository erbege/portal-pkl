<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-icon name="map-pin" class="w-6 h-6 text-green-600" />
                        Verifikasi Kehadiran
                    </h2>
                    <a href="{{ route('reports.attendance') }}?from={{ $dateFilter }}&to={{ $dateFilter }}"
                        class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <x-icon name="arrow-down-tray" class="w-4 h-4" />
                        Export PDF
                    </a>
                </div>

                <!-- Filters -->
                <div class="flex flex-wrap gap-4 mb-6">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Tanggal</label>
                        <input type="date" wire:model.live="dateFilter"
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Siswa</label>
                        <input type="text" wire:model.live.debounce.300ms="studentFilter"
                            placeholder="Cari nama siswa..."
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Status</label>
                        <input type="text" wire:model.live.debounce.300ms="statusFilter" placeholder="Cari status..."
                            class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                </div>

                @if(session()->has('success'))
                    <div
                        class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded flex items-center gap-2">
                        <x-icon name="check-circle" class="w-5 h-5" />
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Attendance Table -->
                @if($attendances && $attendances->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Siswa</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Tanggal</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Check-in</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Check-out</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Status</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Verifikasi</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($attendances as $attendance)
                                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                                        <td class="px-4 py-3">
                                                            <div class="flex items-center gap-2">
                                                                <div
                                                                    class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white text-sm font-bold">
                                                                    {{ strtoupper(substr($attendance->student->user->name ?? 'N', 0, 1)) }}
                                                                </div>
                                                                <span
                                                                    class="font-medium text-gray-900 dark:text-white">{{ $attendance->student->user->name ?? '-' }}</span>
                                                            </div>
                                                        </td>
                                                        <td class="px-4 py-3 text-gray-600 dark:text-gray-400">
                                                            {{ $attendance->date->format('d M Y') }}
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            @if($attendance->check_in)
                                                                <span
                                                                    class="text-green-600 font-semibold">{{ \Carbon\Carbon::parse($attendance->check_in)->format('H:i') }}</span>
                                                            @else
                                                                <span class="text-gray-400">-</span>
                                                            @endif
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            @if($attendance->check_out)
                                                                <span
                                                                    class="text-blue-600 font-semibold">{{ \Carbon\Carbon::parse($attendance->check_out)->format('H:i') }}</span>
                                                            @else
                                                                <span class="text-gray-400">-</span>
                                                            @endif
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            <span
                                                                class="px-2 py-1 text-xs rounded-full 
                                                                                                                                                {{ $attendance->status === 'present' ? 'bg-green-100 text-green-800' :
                                    ($attendance->status === 'late' ? 'bg-yellow-100 text-yellow-800' :
                                        ($attendance->status === 'absent' ? 'bg-red-100 text-red-800' :
                                            ($attendance->status === 'sick' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800'))) }}">
                                                                {{ ucfirst($attendance->status) }}
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            @if($attendance->verified_at)
                                                                <span class="text-green-600 flex items-center justify-center gap-1">
                                                                    <x-icon name="check-circle" class="w-4 h-4" />
                                                                    <span class="text-xs">{{ $attendance->verified_at->format('H:i') }}</span>
                                                                </span>
                                                            @else
                                                                <span class="text-yellow-600 flex items-center justify-center gap-1">
                                                                    <x-icon name="clock" class="w-4 h-4" />
                                                                    <span class="text-xs">Pending</span>
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td class="px-4 py-3 text-center">
                                                            <button wire:click="selectAttendance({{ $attendance->id }})"
                                                                class="px-3 py-1 text-sm {{ $attendance->verified_at ? 'bg-gray-200 text-gray-700' : 'bg-green-600 text-white' }} rounded hover:opacity-90 inline-flex items-center gap-1">
                                                                <x-icon name="{{ $attendance->verified_at ? 'eye' : 'check' }}"
                                                                    class="w-3 h-3" />
                                                                {{ $attendance->verified_at ? 'Detail' : 'Verifikasi' }}
                                                            </button>
                                                        </td>
                                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">{{ $attendances->links() }}</div>
                @else
                    <div class="text-center py-12">
                        <x-icon name="map-pin" class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500">Tidak ada data kehadiran untuk tanggal ini</p>
                    </div>
                @endif

                <a href="{{ route('company.dashboard') }}"
                    class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Verification Modal -->
        @if($selectedAttendance)
                <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-lg mx-4">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                <x-icon name="map-pin" class="w-5 h-5 text-green-600" />
                                Detail Kehadiran
                            </h3>
                            <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700">
                                <x-icon name="x-mark" class="w-5 h-5" />
                            </button>
                        </div>

                        <div class="space-y-4">
                            <!-- Student Info -->
                            <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white font-bold text-xl">
                                    {{ strtoupper(substr($selectedAttendance->student->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ $selectedAttendance->student->user->name }}
                                    </p>
                                    <p class="text-sm text-gray-500">{{ $selectedAttendance->date->format('l, d M Y') }}</p>
                                </div>
                            </div>

                        </div>

                        <!-- Check-in/out Photos -->
                        @if($selectedAttendance->check_in_photo || $selectedAttendance->check_out_photo)
                            <div class="grid grid-cols-2 gap-4">
                                @if($selectedAttendance->check_in_photo)
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Foto Check-in</p>
                                        <div
                                            class="aspect-square bg-gray-100 dark:bg-gray-900 rounded-lg overflow-hidden border dark:border-gray-600">
                                            <a href="{{ $selectedAttendance->check_in_photo_url }}" target="_blank">
                                                <img src="{{ $selectedAttendance->check_in_photo_url }}" alt="Check-in Photo"
                                                    class="w-full h-full object-cover">
                                            </a>
                                        </div>
                                    </div>
                                @endif

                                @if($selectedAttendance->check_out_photo)
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1">Foto Check-out</p>
                                        <div
                                            class="aspect-square bg-gray-100 dark:bg-gray-900 rounded-lg overflow-hidden border dark:border-gray-600">
                                            <a href="{{ $selectedAttendance->check_out_photo_url }}" target="_blank">
                                                <img src="{{ $selectedAttendance->check_out_photo_url }}" alt="Check-out Photo"
                                                    class="w-full h-full object-cover">
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg text-center text-sm text-gray-500">
                                Tidak ada foto lampiran
                            </div>
                        @endif

                        <!-- Attendance Details -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-3 bg-green-50 dark:bg-green-900/20 rounded-lg text-center">
                                <p class="text-sm text-green-600">Check-in</p>
                                <p class="text-xl font-bold text-green-700">
                                    {{ $selectedAttendance->check_in ? \Carbon\Carbon::parse($selectedAttendance->check_in)->format('H:i') : '-' }}
                                </p>
                            </div>
                            <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg text-center">
                                <p class="text-sm text-blue-600">Check-out</p>
                                <p class="text-xl font-bold text-blue-700">
                                    {{ $selectedAttendance->check_out ? \Carbon\Carbon::parse($selectedAttendance->check_out)->format('H:i') : '-' }}
                                </p>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <p class="text-sm text-gray-500 mb-1">Status</p>
                            <span
                                class="px-3 py-1 text-sm rounded-full 
                                                    {{ $selectedAttendance->status === 'present' ? 'bg-green-100 text-green-800' :
                ($selectedAttendance->status === 'late' ? 'bg-yellow-100 text-yellow-800' :
                    ($selectedAttendance->status === 'absent' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                {{ ucfirst($selectedAttendance->status) }}
                            </span>
                        </div>

                        <!-- Location if available -->
                        @if($selectedAttendance->check_in_latitude && $selectedAttendance->check_in_longitude)
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-sm text-gray-500 mb-1">Lokasi Check-in</p>
                                <a href="https://maps.google.com/?q={{ $selectedAttendance->check_in_latitude }},{{ $selectedAttendance->check_in_longitude }}"
                                    target="_blank"
                                    class="text-indigo-600 hover:text-indigo-800 text-sm inline-flex items-center gap-1">
                                    <x-icon name="map-pin" class="w-4 h-4" />
                                    Lihat di Google Maps
                                </a>
                            </div>
                        @endif

                        <!-- Verification Notes -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Catatan
                                Verifikasi</label>
                            <textarea wire:model="verificationNotes" rows="2"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Catatan opsional..."></textarea>
                        </div>

                        @if($selectedAttendance->verified_at)
                            <div class="p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
                                <p class="text-sm text-green-600">Diverifikasi pada
                                    {{ $selectedAttendance->verified_at->format('d M Y H:i') }}
                                </p>
                                @if($selectedAttendance->verifier)
                                    <p class="text-sm text-green-600">Oleh: {{ $selectedAttendance->verifier->name }}</p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex gap-3 mt-6">
                        @if(!$selectedAttendance->verified_at)
                            <button wire:click="verifyAttendance"
                                class="flex-1 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition inline-flex items-center justify-center gap-1">
                                <x-icon name="check-circle" class="w-4 h-4" />
                                Verifikasi
                            </button>
                            <button wire:click="verifyAttendance('late')"
                                class="py-2 px-4 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
                                Terlambat
                            </button>
                            <button wire:click="verifyAttendance('absent')"
                                class="py-2 px-4 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                Tidak Hadir
                            </button>
                        @endif
                        <button wire:click="closeModal"
                            class="{{ $selectedAttendance->verified_at ? 'flex-1' : '' }} py-2 px-4 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center justify-center gap-2">
                            <x-icon name="x-mark" class="w-5 h-5" />
                        </button>
                    </div>
                </div>
            </div>
        @endif
</div>
</div>