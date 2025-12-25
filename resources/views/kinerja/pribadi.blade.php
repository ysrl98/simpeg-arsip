<x-app-layout>
    @section('title', 'E-Kinerja Saya')

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">E-Kinerja Saya</h2>
            <p class="text-sm text-gray-500">Laporan aktivitas harian Anda.</p>
        </div>
        <a href="{{ route('kinerja.create') }}" class="px-5 py-2 bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white rounded-lg shadow font-bold flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Lapor Kegiatan
        </a>
    </div>

    @include('kinerja.partials.filter_cetak')

    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-kejaksaan-gold mt-6">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="p-4 border-b w-10 text-center">No</th>
                    <th class="p-4 border-b">Tanggal</th>
                    <th class="p-4 border-b w-1/3">Kegiatan</th>
                    <th class="p-4 border-b">Hasil</th>
                    <th class="p-4 border-b text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($kinerja as $k)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 text-center">{{ $loop->iteration }}</td>
                    <td class="p-4">{{ $k->tanggal->format('d M Y') }}</td>
                    <td class="p-4">{{ $k->kegiatan }}</td>
                    <td class="p-4">{{ $k->hasil }}</td>
                    <td class="p-4 text-center">
                        @if($k->status == 'menunggu') <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-bold">Menunggu</span>
                        @elseif($k->status == 'disetujui') <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-bold">Disetujui</span>
                        @else <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-bold" title="{{ $k->catatan_atasan }}">Ditolak</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-8 text-center text-gray-400">Belum ada laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>