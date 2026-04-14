<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <x-icon name="clipboard-document-list" class="w-6 h-6 text-indigo-600" />
                    Ajukan PKL
                </h2>

                @if(!$student)
                    <div class="text-center py-8">
                        <x-icon name="no-symbol" class="w-16 h-16 text-gray-400 mx-auto mb-4" />
                        <p class="text-gray-600 dark:text-gray-400">Data siswa belum terdaftar.</p>
                        <p class="text-sm text-gray-500 mt-2">Hubungi admin sekolah untuk mendaftarkan data kamu.</p>
                        <a href="{{ route('student.dashboard') }}"
                            class="mt-4 inline-flex items-center text-indigo-600 hover:text-indigo-800">
                            <x-icon name="arrow-left" class="w-4 h-4 mr-1" />
                            Kembali ke Dashboard
                        </a>
                    </div>
                @else
                    @if(session()->has('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded flex items-center gap-2">
                            <x-icon name="x-circle" class="w-5 h-5" />
                            {{ session('error') }}
                        </div>
                    @endif

                    <form wire:submit.prevent="submit" class="space-y-6">
                        <!-- Company Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Perusahaan Tujuan <span class="text-red-500">*</span>
                            </label>
                            <select wire:model="company_id"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                <option value="">-- Pilih Perusahaan --</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">
                                        {{ $company->name }} - {{ $company->business_field }} (Kuota:
                                        {{ $company->available_quota }})
                                    </option>
                                @endforeach
                            </select>
                            @error('company_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Company Info Preview -->
                        @if($company_id)
                            @php $selectedCompany = $companies->firstWhere('id', $company_id); @endphp
                            @if($selectedCompany)
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                    <div class="flex items-start gap-3">
                                        <div class="p-2 bg-indigo-100 dark:bg-indigo-900 rounded-lg">
                                            <x-icon name="building-office" class="w-6 h-6 text-indigo-600" />
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900 dark:text-white">{{ $selectedCompany->name }}
                                            </h4>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                                {{ $selectedCompany->business_field }}</p>
                                            <p class="text-sm text-gray-500 mt-1 flex items-center gap-1">
                                                <x-icon name="map-pin" class="w-3 h-3" />
                                                {{ $selectedCompany->address }}, {{ $selectedCompany->city }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif

                        <!-- Date Range -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Tanggal Mulai <span class="text-red-500">*</span>
                                </label>
                                <input type="date" wire:model="start_date"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                    min="{{ now()->addDay()->format('Y-m-d') }}">
                                @error('start_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Tanggal Selesai <span class="text-red-500">*</span>
                                </label>
                                <input type="date" wire:model="end_date"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                @error('end_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Motivation Letter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Surat Motivasi <span class="text-red-500">*</span>
                            </label>
                            <textarea wire:model="motivation_letter" rows="6"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                placeholder="Jelaskan mengapa kamu ingin melakukan PKL di perusahaan ini. Ceritakan juga tentang kemampuan dan minat kamu..."></textarea>
                            <p class="text-gray-500 text-sm mt-1">Minimal 100 karakter | Saat ini:
                                {{ strlen($motivation_letter ?? '') }} karakter</p>
                            @error('motivation_letter') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- CV Upload -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-1">
                                <x-icon name="document-arrow-up" class="w-4 h-4" />
                                Upload CV / Resume (Opsional)
                            </label>
                            <input type="file" wire:model="cv_file" accept=".pdf,.doc,.docx"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <p class="text-gray-500 text-sm mt-1">Format: PDF, DOC, DOCX (Maksimal 5MB)</p>
                            @if($cv_file)
                                <p class="text-green-600 text-sm mt-1 flex items-center gap-1">
                                    <x-icon name="check-circle" class="w-4 h-4" />
                                    {{ $cv_file->getClientOriginalName() }}
                                </p>
                            @endif
                            @error('cv_file') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition inline-flex items-center justify-center gap-2"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="submit">
                                <x-icon name="document-arrow-up" class="w-5 h-5" />
                            </span>
                            <span wire:loading.remove wire:target="submit">Kirim Pengajuan</span>
                            <span wire:loading wire:target="submit">Mengirim...</span>
                        </button>
                    </form>

                    <a href="{{ route('student.dashboard') }}"
                        class="block text-center mt-6 text-indigo-600 hover:text-indigo-800 inline-flex items-center justify-center gap-1">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        Kembali ke Dashboard
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>