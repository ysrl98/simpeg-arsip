<x-app-layout>
    @section('title', 'Data Arsip Pegawai')

    <div class="mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Verifikasi Arsip Digital</h2>
                <p class="text-sm text-gray-500">Pantau kelengkapan berkas pegawai secara keseluruhan atau per kategori map.</p>
            </div>
        </div>

        <div class="bg-white p-2 rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
            <div class="flex space-x-2 min-w-max">
                
                {{-- 1. TOMBOL "PER PEGAWAI" (DEFAULT) --}}
                <a href="{{ route('arsip.admin.rekap') }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200 flex items-center gap-2
                   {{ request()->routeIs('arsip.admin.rekap') 
                        ? 'bg-kejaksaan-primary text-white shadow-md' 
                        : 'bg-gray-50 text-gray-600 hover:bg-gray-100 hover:text-kejaksaan-primary' }}">
                    
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Per Pegawai
                </a>

                {{-- GARIS PEMISAH --}}
                <div class="w-px bg-gray-300 mx-2 h-9 self-center"></div>

                {{-- 2. LOOPING TOMBOL MAP 1-6 --}}
                @php
                    $maps = [
                        1 => 'Map 1: Pengakuan',
                        2 => 'Map 2: Kepangkatan',
                        3 => 'Map 3: Kenaikan Gaji',
                        4 => 'Map 4: Mutasi',
                        5 => 'Map 5: Hukuman',
                        6 => 'Map 6: Lain-lain',
                    ];
                @endphp

                @foreach($maps as $key => $label)
                    {{-- Cek apakah tombol ini sedang aktif --}}
                    @php
                        $isActive = (request()->routeIs('arsip.admin.lihat_map') || request()->routeIs('arsip.admin.cetak_kategori')) && request()->segment(4) == $key;
                    @endphp

                    <a href="{{ route('arsip.admin.lihat_map', $key) }}" 
                       class="px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200 whitespace-nowrap
                       {{ $isActive 
                            ? 'bg-kejaksaan-gold text-black shadow-md border border-yellow-500' 
                            : 'bg-white text-gray-500 border border-gray-200 hover:border-kejaksaan-gold hover:text-yellow-700' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($pegawai as $p)
             <div class="bg-white rounded-xl shadow border border-gray-100 p-6 hover:shadow-lg transition">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 bg-green-100 text-green-700 rounded-full flex items-center justify-center font-bold text-lg">
                        {{ substr($p->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 line-clamp-1">{{ $p->name }}</h3>
                        <p class="text-xs text-gray-500">{{ $p->nip }}</p>
                        <span class="text-[10px] bg-gray-100 px-2 py-1 rounded mt-1 inline-block">
                            Total: {{ $p->archives_count }} Berkas
                        </span>
                    </div>
                </div>
                <a href="{{ route('arsip.admin.user', $p->id) }}" class="block w-full text-center py-2 bg-kejaksaan-primary text-white rounded-lg font-bold text-sm hover:bg-kejaksaan-dark">
                    Buka Arsip
                </a>
            </div>
        @endforeach
    </div>
</x-app-layout>