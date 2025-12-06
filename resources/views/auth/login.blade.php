<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Akademik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-900 overflow-hidden">

<div class="flex min-h-screen">

    <!-- Left Section Video -->
    <div class="hidden lg:flex w-1/2 relative">
        <video autoplay loop muted playsinline
            class="absolute inset-0 object-contain bg-black w-full h-full">
            <source src="/asset/Video WhatsApp 2025-12-01 pukul 11.16.11_c33912cb.mp4" type="video/mp4">
        </video>

        <div class="absolute inset-0 bg-black bg-opacity-45"></div>

        <div class="absolute bottom-10 left-10 text-white">
            <h1 class="text-3xl font-bold drop-shadow-lg leading-snug">
                Sistem Akademik Sekolah
            </h1>
            <p class="text-gray-200 mt-2">Selamat datang kembali</p>
        </div>
    </div>

    <!-- Right Section Form -->
    <div class="flex w-full lg:w-1/2 justify-center items-center p-6 bg-gray-50">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 border border-gray-100 animate-fadeIn">

            <h2 class="text-2xl font-bold text-center text-gray-900 mb-6 tracking-wide">
                LOGIN ADMINISTRATOR
            </h2>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" type="email" name="email" required autofocus
                        class="block w-full mt-1 rounded-lg border-gray-300 focus:ring-blue-600" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <div class="flex justify-between items-center">
                        <x-input-label for="password" :value="__('Password')" />
                        @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-blue-600 hover:underline">
                            Lupa password?
                        </a>
                        @endif
                    </div>

                    <x-text-input id="password" type="password" name="password" required
                        class="block w-full mt-1 rounded-lg border-gray-300 focus:ring-blue-600" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" class="rounded border-gray-300 text-blue-600" name="remember">
                    Ingat saya
                </label>

                <button class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                    Masuk Sekarang
                </button>
            </form>
        </div>

    </div>

</div>

</body>
</html>
