<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>E-Arsip Kepegawaian - Kejaksaan Negeri Banjarmasin</title>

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
        
        <style>
            /* Pattern Background Tipis */
            .bg-pattern {
                background-color: #f8fafc;
                background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23156f35' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            }
        </style>
    </head>
    <body class="antialiased bg-pattern min-h-screen flex flex-col">

        <nav class="bg-kejaksaan-dark shadow-lg border-b-4 border-kejaksaan-gold">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 flex items-center gap-3">
                            <div class="w-10 h-10  flex items-center justify-center text-kejaksaan-primary font-bold text-xl shadow">
                                <img src="{{ asset('img/logo.png') }}" alt="Logo Kejaksaan">
                            </div>
                            <div class="flex flex-col">
                                <span class="text-white font-bold text-lg leading-tight">KEJAKSAAN NEGERI</span>
                                <span class="text-kejaksaan-gold font-semibold text-sm tracking-wider">BANJARMASIN</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                         @if (Route::has('login'))
                            <div class="space-x-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="text-gray-200 hover:text-white font-medium">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="text-gray-200 hover:text-kejaksaan-gold transition">Log in</a>
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <div class="flex-grow flex items-center justify-center p-6">
            <div class="max-w-4xl w-full bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
                
                <div class="md:w-1/2 bg-kejaksaan-primary p-10 flex flex-col justify-center text-white relative overflow-hidden">
                    <div class="absolute -top-10 -left-10 w-40 h-40 bg-white opacity-10 rounded-full"></div>
                    <div class="absolute -bottom-10 -right-10 w-60 h-60 bg-kejaksaan-gold opacity-10 rounded-full"></div>
                    
                    <div class="w-40 h-auto mx-auto mb-6 flex items-center justify-center drop-shadow-2xl">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo Kejaksaan" class="w-full h-full object-contain">
                    </div>

                    <h2 class="text-3xl font-bold mb-4 relative z-10">Sistem Arsip Digital</h2>
                    <p class="mb-6 opacity-90 relative z-10 text-sm leading-relaxed">
                        Platform pengelolaan data kepegawaian terpadu Kejaksaan Negeri Banjarmasin. Mengelola arsip Map 1 hingga Map 6 secara efisien, aman, dan mudah diakses.
                    </p>
                    <ul class="space-y-2 text-sm relative z-10">
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-kejaksaan-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Arsip Pengakuan Pegawai
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-kejaksaan-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Kepangkatan & Berkala
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-kejaksaan-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Mutasi & Disiplin
                        </li>
                    </ul>
                </div>

                <div class="md:w-1/2 p-10 flex flex-col justify-center bg-white">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-gray-800">Selamat Datang</h3>
                        <p class="text-gray-500 text-sm mt-2">Silakan masuk menggunakan NIP Anda</p>
                    </div>

                    @if (Route::has('login'))
                        <div class="flex flex-col gap-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="w-full py-3 px-4 bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white font-bold rounded-lg shadow-md transition duration-300 text-center flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                    </svg>
                                    Buka Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="group w-full py-3 px-4 bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white font-bold rounded-lg shadow-lg hover:shadow-xl transition duration-300 text-center flex items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-kejaksaan-gold group-hover:text-white transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                    </svg>
                                    Login Pegawai
                                </a>

                                <!-- @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="w-full py-3 px-4 bg-white border-2 border-kejaksaan-primary text-kejaksaan-primary hover:bg-green-50 font-bold rounded-lg transition duration-300 text-center">
                                        Registrasi Akun Baru
                                    </a>
                                @endif -->
                            @endauth
                        </div>
                    @endif

                    <div class="mt-8 text-center">
                        <p class="text-xs text-gray-400">&copy; {{ date('Y') }} Kejaksaan Negeri Banjarmasin.<br>Divisi Pembinaan - Urusan Kepegawaian.</p>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>