<x-app-layout>
    @section('title', 'Data Arsip Pegawai')

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Verifikasi Arsip Digital</h2>
        <p class="text-sm text-gray-500">Pilih pegawai untuk memeriksa kelengkapan berkas (Map 1-6).</p>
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