<div>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    @if(!$company)
                        <div class="text-center py-12">
                            <x-icon name="exclamation-triangle" class="w-16 h-16 text-yellow-500 mx-auto mb-4" />
                            <p class="text-gray-600 dark:text-gray-400">Data perusahaan tidak ditemukan.</p>
                        </div>
                    @else
                        <!-- Header -->
                        <div class="text-center mb-6">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">QR Code Absensi</h2>
                            <p class="text-gray-500 mt-1">{{ $company->name }}</p>
                        </div>

                        @if(session()->has('success'))
                            <div
                                class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded flex items-center gap-2">
                                <x-icon name="check-circle" class="w-5 h-5" />
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- QR Code Display -->
                        <div
                            class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-gray-700 dark:to-gray-700 rounded-xl p-8 text-center mb-6">
                            <div class="bg-white p-4 rounded-lg inline-block shadow-lg mb-4" id="qr-printable">
                                {!! $qrCode !!}
                            </div>

                            <div class="space-y-2">
                                <p class="text-lg font-semibold text-gray-900 dark:text-white">Scan untuk Absensi</p>
                                <p class="text-sm text-gray-500">Tanggal: {{ now()->translatedFormat('l, d F Y') }}</p>
                                <p class="text-xs text-gray-400">Berlaku hingga: {{ $expiresAt }}</p>
                            </div>
                        </div>

                        <!-- Instructions -->
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
                            <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Cara Penggunaan:</h3>
                            <ol class="text-sm text-gray-600 dark:text-gray-400 space-y-2 list-decimal list-inside">
                                <li>Tunjukkan QR Code ini kepada siswa magang</li>
                                <li>Siswa scan menggunakan aplikasi PKL Portal</li>
                                <li>Sistem akan otomatis mencatat check-in/check-out</li>
                                <li>QR Code ini berlaku untuk hari ini saja</li>
                            </ol>
                        </div>

                        <!-- Actions -->
                        <div class="grid grid-cols-2 gap-4">
                            <button wire:click="$refresh"
                                class="flex items-center justify-center gap-2 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                <x-icon name="arrow-path" class="w-5 h-5" />
                                Refresh QR
                            </button>
                            <button onclick="window.print()"
                                class="flex items-center justify-center gap-2 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                                <x-icon name="printer" class="w-5 h-5" />
                                Print QR
                            </button>
                        </div>

                        <!-- Back Link -->
                        <div class="mt-6 text-center">
                            <a href="{{ route('company.dashboard') }}" class="text-indigo-600 hover:text-indigo-800">
                                ← Kembali ke Dashboard
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #qr-printable,
            #qr-printable * {
                visibility: visible;
            }

            #qr-printable {
                position: absolute;
                left: 50%;
                top: 50%;
                transform: translate(-50%, -50%);
            }
        }
    </style>
</div>