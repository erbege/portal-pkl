<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <x-icon name="chart-bar" class="w-6 h-6 text-indigo-600" />
                    Laporan Absensi
                </h2>

                <!-- Date Range & Filters -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dari
                            Tanggal</label>
                        <input type="date" wire:model.live="dateFrom"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sampai
                            Tanggal</label>
                        <input type="date" wire:model.live="dateTo"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select wire:model.live="statusFilter"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Status</option>
                            <option value="present">Hadir</option>
                            <option value="late">Terlambat</option>
                            <option value="absent">Tidak Hadir</option>
                            <option value="sick">Sakit</option>
                            <option value="permission">Izin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Siswa</label>
                        <select wire:model.live="studentFilter"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Semua Siswa</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center">
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] ?? 0 }}</p>
                        <p class="text-sm text-gray-500">Total Record</p>
                    </div>
                    <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-4 text-center">
                        <div class="flex items-center justify-center gap-1 text-green-600">
                            <x-icon name="check-circle" class="w-5 h-5" />
                            <p class="text-2xl font-bold">{{ $stats['present'] ?? 0 }}</p>
                        </div>
                        <p class="text-sm text-green-700 dark:text-green-400">Hadir</p>
                    </div>
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-4 text-center">
                        <div class="flex items-center justify-center gap-1 text-yellow-600">
                            <x-icon name="clock" class="w-5 h-5" />
                            <p class="text-2xl font-bold">{{ $stats['late'] ?? 0 }}</p>
                        </div>
                        <p class="text-sm text-yellow-700 dark:text-yellow-400">Terlambat</p>
                    </div>
                    <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-4 text-center">
                        <div class="flex items-center justify-center gap-1 text-red-600">
                            <x-icon name="x-circle" class="w-5 h-5" />
                            <p class="text-2xl font-bold">{{ $stats['absent'] ?? 0 }}</p>
                        </div>
                        <p class="text-sm text-red-700 dark:text-red-400">Tidak Hadir</p>
                    </div>
                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 text-center">
                        <div class="flex items-center justify-center gap-1 text-blue-600">
                            <x-icon name="information-circle" class="w-5 h-5" />
                            <p class="text-2xl font-bold">{{ $stats['permission'] ?? 0 }}</p>
                        </div>
                        <p class="text-sm text-blue-700 dark:text-blue-400">Izin/Sakit</p>
                    </div>
                </div>

                <!-- Attendance Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Tanggal</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Siswa</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Perusahaan</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Check-in</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Check-out</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                    Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($attendances as $attendance)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        {{ $attendance->date->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $attendance->student->user->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $attendance->placement->company->name ?? '-' }}
                                    </td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-sm {{ $attendance->check_in ? 'text-green-600' : 'text-gray-400' }}">
                                        {{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '-' }}
                                    </td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-sm {{ $attendance->check_out ? 'text-green-600' : 'text-gray-400' }}">
                                        {{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full 
                                                {{ $attendance->status === 'present' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $attendance->status === 'late' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $attendance->status === 'absent' ? 'bg-red-100 text-red-800' : '' }}
                                                {{ $attendance->status === 'sick' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $attendance->status === 'permission' ? 'bg-purple-100 text-purple-800' : '' }}
                                            ">
                                            {{ ucfirst($attendance->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                        Tidak ada data absensi
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $attendances->links() }}
                </div>

                <a href="{{ route('school.dashboard') }}"
                    class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>