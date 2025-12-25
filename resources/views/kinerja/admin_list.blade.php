<x-app-layout>
    @section('title', 'Verifikasi Kinerja')

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Verifikasi E-Kinerja</h2>
        <p class="text-sm text-gray-500">Pilih pegawai untuk melihat detail laporan kinerjanya.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($pegawai as $p)
        <div class="bg-white rounded-xl shadow-md border border-gray-100 hover:shadow-lg transition p-6 relative overflow-hidden">
            @if($p->waiting_count > 0)
                <div class="absolute top-0 right-0 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-bl-lg animate-pulse">
                    {{ $p->waiting_count }} Laporan Baru
                </div>
            @endif

            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 bg-gray-200 rounded-full flex items-center justify-center text-xl font-bold text-gray-500">
                    {{ substr($p->name, 0, 1) }}
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 line-clamp-1">{{ $p->name }}</h3>
                    <p class="text-xs text-gray-500">{{ $p->nip }}</p>
                    <p class="text-xs text-kejaksaan-primary font-semibold mt-1">{{ $p->jabatan->nama_jabatan ?? '-' }}</p>
                </div>
            </div>

            <a href="{{ route('kinerja.show', $p->id) }}" class="block w-full text-center py-2 border border-kejaksaan-primary text-kejaksaan-primary rounded-lg font-bold hover:bg-kejaksaan-primary hover:text-white transition">
                Lihat Laporan
            </a>
        </div>
        @endforeach
    </div>
</x-app-layout>