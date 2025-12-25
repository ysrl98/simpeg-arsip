<x-app-layout>
    @section('title', 'Data Kepangkatan')

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Kepangkatan</h2>
            <p class="text-sm text-gray-500">Daftar pangkat terakhir seluruh pegawai.</p>
        </div>
        <div class="bg-white px-4 py-2 rounded-lg shadow border-l-4 border-kejaksaan-gold">
            <span class="text-xs text-gray-500 font-bold uppercase">Total Pegawai</span>
            <p class="text-lg font-bold text-kejaksaan-primary">{{ $pegawai->count() }} Orang</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-primary overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                    <th class="p-4 border-b text-center w-10">No</th> <th class="p-4 border-b">NIP</th>
                    <th class="p-4 border-b">Pegawai</th>
                    <th class="p-4 border-b">NIP / NIK</th>
                    <th class="p-4 border-b">Pangkat Terakhir (Aktif)</th>
                    <th class="p-4 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($pegawai as $p)
                <tr class="hover:bg-green-50 transition group">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
                                {{ substr($p->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">{{ $p->name }}</p>
                                <p class="text-xs text-gray-500">{{ $p->jabatan->nama_jabatan ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-4 text-gray-600">
                        <span class="block font-mono">{{ $p->nip }}</span>
                        <span class="text-xs text-gray-400">NIK: {{ $p->nik ?? '-' }}</span>
                    </td>
                    <td class="p-4">
                        @if($p->pangkatAktif)
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                {{ $p->pangkatAktif->golongan }} - {{ $p->pangkatAktif->pangkat }}
                            </span>
                            <div class="text-[10px] text-gray-500 mt-1">
                                TMT: {{ \Carbon\Carbon::parse($p->pangkatAktif->tmt_pangkat)->format('d M Y') }}
                            </div>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-500 border border-gray-200">
                                Belum Ada Data
                            </span>
                            <div class="text-[10px] text-gray-400 mt-1">
                                {{ $p->golongan->kode ?? '-' }}
                            </div>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <a href="{{ route('kepangkatan.index', ['user_id' => $p->id]) }}" class="inline-flex items-center px-4 py-2 bg-kejaksaan-primary text-white text-xs font-bold rounded-lg hover:bg-kejaksaan-dark transition shadow-md group-hover:shadow-lg">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            Kelola Riwayat
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-gray-400">Tidak ada data pegawai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>