<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'E-Arsip Kejaksaan') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kejaksaan: {
                            dark: '#0a3d1b',   // Hijau Tua Gelap (Sidebar)
                            primary: '#156f35', // Hijau Utama (Tombol/Header)
                            light: '#e8f5e9',   // Hijau Pucat (Background)
                            gold: '#f4c430',    // Emas (Aksen)
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">
        
        @include('layouts.sidebar')

        <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
            
            @include('layouts.navigation')

            <main class="w-full flex-grow p-6">
                {{ $slot }}
            </main>
            
            <footer class="w-full p-6 text-center text-xs text-gray-500">
                &copy; {{ date('Y') }} Kejaksaan Negeri Banjarmasin - Sistem Arsip Digital.
            </footer>
        </div>
    </div>
</body>
</html>