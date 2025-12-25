<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Pegawai - E-Arsip Kejaksaan</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kejaksaan: {
                            dark: '#0a3d1b',   // Hijau Tua Gelap
                            primary: '#156f35', // Hijau Kejaksaan
                            gold: '#f4c430',    // Kuning Emas
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased h-screen flex overflow-hidden bg-gray-50">

    <div class="hidden md:flex md:w-1/2 bg-kejaksaan-primary relative justify-center items-center overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-kejaksaan-dark to-kejaksaan-primary opacity-90"></div>
        
        <div class="absolute -top-20 -left-20 w-80 h-80 bg-white opacity-5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-kejaksaan-gold opacity-10 rounded-full blur-2xl"></div>

        <div class="relative z-10 text-center px-10">
                <div class="w-40 h-auto mx-auto mb-6 flex items-center justify-center drop-shadow-2xl">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo Kejaksaan" class="w-full h-full object-contain">
                </div>

            
            <h1 class="text-4xl font-bold text-white mb-2">E-Arsip Digital</h1>
            <p class="text-kejaksaan-gold font-semibold tracking-widest text-sm uppercase mb-6">Kejaksaan Negeri Banjarmasin</p>
            
            <div class="w-20 h-1 bg-kejaksaan-gold mx-auto rounded-full mb-6"></div>
            
            <p class="text-gray-200 text-sm leading-relaxed max-w-md mx-auto">
                Sistem Informasi Manajemen Arsip Kepegawaian Terpadu.
                Silakan login untuk mengakses dokumen Map 1 s.d Map 6.
            </p>
        </div>
    </div>

    <div class="w-full md:w-1/2 flex flex-col justify-center items-center bg-white p-8 md:p-12 relative">
        
        <a href="/" class="absolute top-6 left-6 text-gray-400 hover:text-kejaksaan-primary flex items-center gap-2 text-sm transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>

        <div class="w-full max-w-md">
            <div class="text-center md:text-left mb-10">
                <h2 class="text-3xl font-bold text-gray-800">Login Pegawai</h2>
                <p class="text-gray-500 mt-2">Masukan NIP dan Password Anda</p>
            </div>

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700">
                    <p class="font-bold text-sm">Gagal Login:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="nip" class="block text-sm font-medium text-gray-700 mb-1">Nomor Induk Pegawai (NIP)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input id="nip" type="text" name="nip" value="{{ old('nip') }}" required autofocus autocomplete="username"
                            class="pl-10 block w-full rounded-lg border-gray-300 bg-gray-50 focus:border-kejaksaan-primary focus:ring-kejaksaan-primary shadow-sm py-3 transition ease-in-out duration-150" 
                            placeholder="Contoh: 1980xxxx..."
                        >
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-kejaksaan-primary hover:text-kejaksaan-dark font-medium">
                                Lupa Password?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="pl-10 block w-full rounded-lg border-gray-300 bg-gray-50 focus:border-kejaksaan-primary focus:ring-kejaksaan-primary shadow-sm py-3 transition ease-in-out duration-150" 
                            placeholder="••••••••"
                        >
                    </div>
                </div>

                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-kejaksaan-primary shadow-sm focus:ring-kejaksaan-primary h-4 w-4">
                    <label for="remember_me" class="ml-2 block text-sm text-gray-600">
                        Ingat Saya
                    </label>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-kejaksaan-primary hover:bg-kejaksaan-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-kejaksaan-primary transition duration-300 uppercase tracking-wide">
                        Masuk Sistem
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center border-t pt-6">
                <p class="text-xs text-gray-400">
                    &copy; {{ date('Y') }} Urusan Kepegawaian - Kejaksaan Negeri Banjarmasin
                </p>
            </div>
        </div>
    </div>
</body>
</html>