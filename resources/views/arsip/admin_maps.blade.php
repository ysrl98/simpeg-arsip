<x-app-layout>
    @section('title', 'Arsip: ' . $user->name)

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Arsip Pegawai: {{ $user->name }}</h2>
            <p class="text-sm text-gray-500">NIP: {{ $user->nip }} | Pilih Map untuk melihat detail.</p>
        </div>
        <a href="{{ route('arsip.admin.rekap') }}" class="text-gray-500 hover:text-gray-700 font-bold">&larr; Kembali</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @php
            $maps = [
                1 => ['label' => 'Map 1: Pengakuan', 'color' => 'bg-red-500'],
                2 => ['label' => 'Map 2: Kepangkatan', 'color' => 'bg-yellow-500'],
                3 => ['label' => 'Map 3: Kenaikan Gaji', 'color' => 'bg-green-500'],
                4 => ['label' => 'Map 4: Mutasi', 'color' => 'bg-blue-500'],
                5 => ['label' => 'Map 5: Hukuman', 'color' => 'bg-purple-500'],
                6 => ['label' => 'Map 6: Lain-lain', 'color' => 'bg-gray-500'],
            ];
        @endphp

        @foreach($maps as $key => $map)
        <a href="{{ route('arsip.admin.user.map', ['id' => $user->id, 'kategori' => $key]) }}" 
           class="group bg-white rounded-xl shadow border border-gray-100 p-6 hover:shadow-lg transition relative overflow-hidden">
            
            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition">
                <span class="text-6xl font-bold text-gray-800">{{ $key }}</span>
            </div>

            <div class="flex items-center gap-4">
                <div class="w-12 h-12 {{ $map['color'] }} text-white rounded-lg flex items-center justify-center font-bold text-xl shadow-md">
                    {{ $key }}
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">{{ $map['label'] }}</h3>
                    <p class="text-sm text-gray-500">
                        {{ $counts[$key] ?? 0 }} Dokumen
                    </p>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</x-app-layout>