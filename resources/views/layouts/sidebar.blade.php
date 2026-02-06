<aside :class="sidebarOpen ? 'translate-x-0 ease-out' : '-translate-x-full ease-in'" 
       class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto transition duration-300 transform bg-kejaksaan-dark lg:translate-x-0 lg:static lg:inset-0 text-white shadow-2xl flex flex-col border-r-4 border-kejaksaan-gold font-sans">
    
    <div class="flex items-center justify-center h-24 bg-kejaksaan-primary shadow-lg shrink-0 relative z-10">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center p-1 shadow-md ring-2 ring-kejaksaan-gold/50">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
            </div>
            <div class="flex flex-col">
                <span class="text-xl font-bold tracking-widest text-white leading-none">E-ARSIP</span>
                <span class="text-[10px] text-kejaksaan-gold tracking-wide font-medium">KEJAKSAAN NEGERI</span>
            </div>
        </div>
    </div>

    <nav class="mt-6 px-4 space-y-1 flex-1 pb-10">
        
        <p class="px-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 mt-2">Menu Utama</p>

        <a href="{{ route('dashboard') }}" 
           class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group relative overflow-hidden
           {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-kejaksaan-primary to-kejaksaan-dark text-white shadow-md border-l-4 border-kejaksaan-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('dashboard') ? 'text-kejaksaan-gold' : 'text-gray-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            <span class="font-medium">Dashboard</span>
        </a>

        @if(Auth::user()->role == 'admin')
            <p class="px-2 text-[10px] font-bold text-kejaksaan-gold uppercase tracking-widest mb-2 mt-6">Administrasi</p>

            <a href="{{ route('pegawai.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group relative overflow-hidden mt-1
               {{ request()->routeIs('pegawai.*') ? 'bg-gradient-to-r from-kejaksaan-primary to-kejaksaan-dark text-white shadow-md border-l-4 border-kejaksaan-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('pegawai.*') ? 'text-kejaksaan-gold' : 'text-gray-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="font-medium">Data Pegawai</span>
            </a>
            <a href="{{ route('laporan.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group relative overflow-hidden mt-1
               {{ request()->routeIs('laporan.*') ? 'bg-gradient-to-r from-kejaksaan-primary to-kejaksaan-dark text-white shadow-md border-l-4 border-kejaksaan-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('laporan.*') ? 'text-kejaksaan-gold' : 'text-gray-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span class="font-medium">Cetak Pegawai</span>
            </a>

            <a href="{{ route('arsip.admin.rekap') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group relative overflow-hidden mt-1
                {{ request()->routeIs('arsip.admin.*') ? 'bg-gradient-to-r from-kejaksaan-primary to-kejaksaan-dark text-white shadow-md border-l-4 border-kejaksaan-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('arsip.admin.*') ? 'text-kejaksaan-gold' : 'text-gray-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span class="font-medium">Data Arsip Pegawai</span>
            </a>
            <a href="{{ route('activity.logs') }}" class="flex items-center px-4 py-2 mb-1 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('activity.logs') ? 'bg-kejaksaan-gold text-white shadow-md' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                {{-- Ikon Jam / History --}}
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Audit Log Sistem
            </a>

            <!-- <a href="{{ route('kepangkatan.index') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group relative overflow-hidden mt-1
               {{ request()->routeIs('kepangkatan.*') ? 'bg-gradient-to-r from-kejaksaan-primary to-kejaksaan-dark text-white shadow-md border-l-4 border-kejaksaan-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('kepangkatan.*') ? 'text-kejaksaan-gold' : 'text-gray-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-medium">Kepangkatan</span>
            </a> -->


            

            <!-- <a href="{{ route('kinerja.rekap') }}" 
                class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group relative overflow-hidden mt-1
                {{ request()->routeIs('kinerja.rekap', 'kinerja.show') ? 'bg-gradient-to-r from-kejaksaan-primary to-kejaksaan-dark text-white shadow-md border-l-4 border-kejaksaan-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('kinerja.rekap', 'kinerja.show') ? 'text-kejaksaan-gold' : 'text-gray-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    <span class="font-medium">Data E-Kinerja</span>
            </a> -->
        @endif

        <div class="my-6 border-t border-gray-700/50 mx-2"></div>

        <div class="flex items-center justify-between px-2 mb-3">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Arsip Digital</p>
            <span class="text-[9px] bg-kejaksaan-gold text-kejaksaan-dark px-1.5 py-0.5 rounded font-bold">6 MAP</span>
        </div>

        <div class="my-6 border-t border-gray-700/50 mx-2"></div>

        <!-- <div class="flex items-center justify-between px-2 mb-3">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Arsip Digital</p>
        </div> -->

        <a href="{{ route('arsip.mine') }}" 
        class="flex items-center px-4 py-3 mb-2 rounded-lg transition-all duration-200 group relative overflow-hidden
        {{ request()->routeIs('arsip.mine') ? 'bg-gradient-to-r from-kejaksaan-primary to-kejaksaan-dark text-white shadow-md border-l-4 border-kejaksaan-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('arsip.mine') ? 'text-kejaksaan-gold' : 'text-gray-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            <span class="font-medium">Arsip Saya</span>
        </a>

        <!-- <a href="{{ route('kinerja.pribadi') }}" 
        class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group relative overflow-hidden mt-1
        {{ request()->routeIs('kinerja.pribadi', 'kinerja.create') ? 'bg-gradient-to-r from-kejaksaan-primary to-kejaksaan-dark text-white shadow-md border-l-4 border-kejaksaan-gold' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('kinerja.pribadi', 'kinerja.create') ? 'text-kejaksaan-gold' : 'text-gray-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            <span class="font-medium">E-Kinerja Saya</span>
        </a> -->

        <a href="{{ route('arsip.general.create') }}" 
        class="flex items-center px-4 py-3 mb-4 rounded-lg transition-all duration-200 group bg-kejaksaan-gold/10 hover:bg-kejaksaan-gold/20 text-kejaksaan-gold border border-kejaksaan-gold/30">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
            <span class="font-bold">Upload Berkas</span>
        </a>
        <div x-data="{ open: {{ request()->is('arsip/kategori/*') ? 'true' : 'false' }} }">
    
            <button @click="open = !open" 
                    class="flex items-center justify-between w-full px-4 py-3 rounded-lg transition-all duration-200 text-gray-300 hover:bg-white/5 hover:text-white group">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-kejaksaan-gold transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                    <span class="font-medium">Lihat per Kategori</span>
                </div>
                <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180 text-white' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
        <div x-show="open" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="space-y-1 mt-1 bg-black/20 py-2 rounded-lg mx-2 border border-white/5">
         
        @php
            $maps = [
                1 => ['label' => 'Pengakuan Pegawai', 'color' => 'bg-red-500'],
                2 => ['label' => 'Kepangkatan', 'color' => 'bg-yellow-500'],
                3 => ['label' => 'Kenaikan Gaji', 'color' => 'bg-green-500'],
                4 => ['label' => 'Mutasi Wilayah', 'color' => 'bg-blue-500'],
                5 => ['label' => 'Hukuman & DP-3', 'color' => 'bg-purple-500'],
                6 => ['label' => 'Lain-lain', 'color' => 'bg-gray-500'],
            ];
        @endphp

        @foreach($maps as $key => $map)
        <a href="{{ route('arsip.index', $key) }}" 
           class="flex items-center px-4 py-2 rounded-md transition-all duration-200 group mx-2
           {{ request()->is('arsip/kategori/'.$key.'*') ? 'bg-white/10 text-white shadow-sm' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
            
            <span class="w-5 h-5 rounded flex items-center justify-center text-[9px] font-bold mr-3 shadow-sm {{ $map['color'] }} text-white group-hover:scale-110 transition-transform">
                {{ $key }}
            </span>
            
            <span class="text-xs font-medium">{{ $map['label'] }}</span>
        </a>
        @endforeach
    </div>
    </div>
    </nav>

    <a href="{{ route('profile.edit') }}" class="block p-4 bg-black/20 border-t border-gray-700/50 hover:bg-black/30 transition cursor-pointer group">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-kejaksaan-gold to-yellow-300 flex items-center justify-center text-kejaksaan-dark font-bold text-sm shadow-lg border border-white/20 group-hover:scale-105 transition-transform">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="overflow-hidden">
                <p class="text-xs font-bold text-white truncate group-hover:text-kejaksaan-gold transition-colors">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-gray-400 truncate uppercase">{{ Auth::user()->jabatan->nama_jabatan ?? 'Pegawai' }}</p>
            </div>
        </div>
    </a>
</aside>