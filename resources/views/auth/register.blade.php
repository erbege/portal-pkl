<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar - {{ config('app.name', 'PKL Portal') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .input-field {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
        }

        .input-field:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.4);
        }

        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 15s infinite ease-in-out;
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            top: -100px;
            left: -100px;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            bottom: -50px;
            right: -50px;
            animation-delay: 5s;
        }

        .shape-3 {
            width: 200px;
            height: 200px;
            top: 50%;
            left: 50%;
            animation-delay: 10s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            25% {
                transform: translate(30px, -30px) rotate(5deg);
            }

            50% {
                transform: translate(0, -50px) rotate(0deg);
            }

            75% {
                transform: translate(-30px, -30px) rotate(-5deg);
            }
        }

        .type-card {
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .type-card:hover {
            border-color: #a5b4fc;
        }

        .type-card.selected {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
        }

        .type-card.selected .type-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .password-toggle {
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .password-toggle:hover {
            color: #667eea;
        }
    </style>
</head>

<body class="antialiased" x-data="{ 
    registrationType: '{{ old('registration_type', 'school') }}',
    showPassword: false,
    showPasswordConfirm: false
}">
    <div class="min-h-screen flex">
        <!-- Left Side - Branding -->
        <div class="hidden lg:flex lg:w-1/2 gradient-bg relative overflow-hidden">
            <div class="floating-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
            </div>

            <div class="relative z-10 flex flex-col justify-center px-12 xl:px-16 text-white">
                <!-- Logo -->
                <div class="mb-10">
                    <div class="flex items-center gap-4 mb-4">
                        <img src="{{ asset('images/logo.png') }}" alt="Portal PKL" class="h-12 brightness-0 invert">
                    </div>
                    <p class="text-white/80 text-sm">Sistem Manajemen PKL Terpadu</p>
                </div>

                <!-- Benefits -->
                <div class="space-y-6">
                    <h2 class="text-2xl font-semibold">Bergabunglah Bersama Kami</h2>

                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0 backdrop-blur-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium">Gratis Selamanya</h3>
                            <p class="text-white/70 text-sm">Tidak ada biaya tersembunyi</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0 backdrop-blur-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium">Aman & Terpercaya</h3>
                            <p class="text-white/70 text-sm">Data dilindungi dengan enkripsi</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div
                            class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0 backdrop-blur-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium">Mudah Digunakan</h3>
                            <p class="text-white/70 text-sm">Interface yang intuitif</p>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-12 pt-6 border-t border-white/20">
                    <p class="text-white/60 text-sm">© {{ date('Y') }} PKL Portal. All rights reserved.</p>
                </div>
            </div>
        </div>

        <!-- Right Side - Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 bg-gray-50 dark:bg-gray-900">
            <div class="w-full max-w-md">
                <!-- Mobile Logo -->
                <div class="lg:hidden text-center mb-6">
                    <img src="{{ asset('images/logo.png') }}" alt="Portal PKL" class="h-10 mx-auto mb-2">
                </div>

                <!-- Register Card -->
                <div class="glass-card rounded-2xl shadow-xl p-6 dark:bg-gray-800 dark:border-gray-700">
                    <div class="text-center mb-5">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Daftar Akun Baru</h2>
                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Kelola PKL dengan mudah</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        <!-- Registration Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Daftar
                                sebagai</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label
                                    class="type-card block p-3 rounded-xl border-2 border-gray-200 dark:border-gray-600"
                                    :class="{ 'selected': registrationType === 'school' }">
                                    <input type="radio" name="registration_type" value="school" class="sr-only"
                                        x-model="registrationType" required>
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="type-icon w-9 h-9 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                                </path>
                                            </svg>
                                        </div>
                                        <div>
                                            <span
                                                class="font-medium text-sm text-gray-900 dark:text-white">Sekolah</span>
                                            <p class="text-xs text-gray-500">SMK/Institusi</p>
                                        </div>
                                    </div>
                                </label>
                                <label
                                    class="type-card block p-3 rounded-xl border-2 border-gray-200 dark:border-gray-600"
                                    :class="{ 'selected': registrationType === 'company' }">
                                    <input type="radio" name="registration_type" value="company" class="sr-only"
                                        x-model="registrationType" required>
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="type-icon w-9 h-9 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div>
                                            <span
                                                class="font-medium text-sm text-gray-900 dark:text-white">Perusahaan</span>
                                            <p class="text-xs text-gray-500">Mitra Industri</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <x-input-error :messages="$errors->get('registration_type')" class="mt-1" />
                        </div>

                        <!-- School Fields -->
                        <div x-show="registrationType === 'school'" x-cloak x-transition class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="school_name"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama
                                    Sekolah</label>
                                <input id="school_name" type="text" name="school_name" value="{{ old('school_name') }}"
                                    class="input-field w-full px-3 py-2 text-sm rounded-lg bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none"
                                    placeholder="SMK Negeri 1 ...">
                                <x-input-error :messages="$errors->get('school_name')" class="mt-1" />
                            </div>
                            <div>
                                <label for="npsn"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NPSN</label>
                                <input id="npsn" type="text" name="npsn" value="{{ old('npsn') }}"
                                    class="input-field w-full px-3 py-2 text-sm rounded-lg bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none"
                                    placeholder="12345678" maxlength="8">
                                <x-input-error :messages="$errors->get('npsn')" class="mt-1" />
                            </div>
                        </div>

                        <!-- Company Fields -->
                        <div x-show="registrationType === 'company'" x-cloak x-transition
                            class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="company_name"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama
                                    Perusahaan</label>
                                <input id="company_name" type="text" name="company_name"
                                    value="{{ old('company_name') }}"
                                    class="input-field w-full px-3 py-2 text-sm rounded-lg bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none"
                                    placeholder="PT. Contoh">
                                <x-input-error :messages="$errors->get('company_name')" class="mt-1" />
                            </div>
                            <div>
                                <label for="business_field"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bidang
                                    Usaha</label>
                                <input id="business_field" type="text" name="business_field"
                                    value="{{ old('business_field') }}"
                                    class="input-field w-full px-3 py-2 text-sm rounded-lg bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none"
                                    placeholder="Teknologi, dll.">
                                <x-input-error :messages="$errors->get('business_field')" class="mt-1" />
                            </div>
                        </div>

                        <!-- Name & Email -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="name"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama
                                    Admin</label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}"
                                    class="input-field w-full px-3 py-2 text-sm rounded-lg bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none"
                                    placeholder="Nama lengkap" required autofocus>
                                <x-input-error :messages="$errors->get('name')" class="mt-1" />
                            </div>
                            <div>
                                <label for="email"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                    class="input-field w-full px-3 py-2 text-sm rounded-lg bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none"
                                    placeholder="email@domain.com" required>
                                <x-input-error :messages="$errors->get('email')" class="mt-1" />
                            </div>
                        </div>

                        <!-- Passwords -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="password"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                                <div class="relative">
                                    <input id="password" :type="showPassword ? 'text' : 'password'" name="password"
                                        class="input-field w-full px-3 py-2 pr-9 text-sm rounded-lg bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none"
                                        placeholder="••••••••" required>
                                    <button type="button" @click="showPassword = !showPassword"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center password-toggle text-gray-400">
                                        <svg x-show="!showPassword" class="h-4 w-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-1" />
                            </div>
                            <div>
                                <label for="password_confirmation"
                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Konfirmasi</label>
                                <div class="relative">
                                    <input id="password_confirmation" :type="showPasswordConfirm ? 'text' : 'password'"
                                        name="password_confirmation"
                                        class="input-field w-full px-3 py-2 pr-9 text-sm rounded-lg bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none"
                                        placeholder="••••••••" required>
                                    <button type="button" @click="showPasswordConfirm = !showPasswordConfirm"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center password-toggle text-gray-400">
                                        <svg x-show="!showPasswordConfirm" class="h-4 w-4" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="showPasswordConfirm" x-cloak class="h-4 w-4" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                            </div>
                        </div>

                        <!-- Submit -->
                        <button type="submit"
                            class="btn-primary w-full py-2.5 rounded-xl text-white font-semibold text-sm">
                            Daftar Sekarang
                        </button>
                    </form>

                    <!-- Login Link -->
                    <p class="text-center text-sm text-gray-600 dark:text-gray-400 mt-4">
                        Sudah punya akun?
                        <a href="{{ route('login') }}"
                            class="text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 font-semibold">Login</a>
                    </p>
                </div>

                <!-- Info -->
                <div
                    class="mt-4 p-3 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg border border-indigo-100 dark:border-indigo-800">
                    <p class="text-xs text-indigo-700 dark:text-indigo-300 text-center">
                        <span class="font-medium">Info:</span> Akun siswa dibuat oleh sekolah setelah registrasi
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>