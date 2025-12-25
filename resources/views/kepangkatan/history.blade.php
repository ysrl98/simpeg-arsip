<x-app-layout>
    @section('title', 'Riwayat Kepangkatan')

    <div class="max-w-6xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-gold p-6 mb-6 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-kejaksaan-primary rounded-full flex items-center justify-center text-white text-2xl font-bold">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                    <p class="text-gray-500">NIP: {{ $user->nip }}</p>
                </div>
            </div>
            
            <div class="flex gap-3">
                <a href="{{ route('pegawai.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">Kembali</a>
                <a href="{{ route('kepangkatan.create', ['user_id' => $user->id]) }}" class="px-4 py-2 bg-kejaksaan-primary text-white rounded-lg hover:bg-kejaksaan-dark font-bold flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Input Kenaikan Pangkat
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="p-4">Golongan / Pangkat</th>
                        <th class="p-4">Jenis Kenaikan</th>
                        <th class="p-4">TMT Pangkat</th>
                        <th class="p-4">Nomor & Tgl SK</th>
                        <th class="p-4">Masa Kerja</th>
                        <th class="p-4 text-center">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($riwayat as $r)
                    <tr class="hover:bg-gray-50 {{ $r->status == 'aktif' ? 'bg-green-50/50' : '' }}">
                        <td class="p-4">
                            <span class="font-bold text-gray-800 text-lg">{{ $r->golongan }}</span><br>
                            <span class="text-gray-500">{{ $r->pangkat }}</span>
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded text-xs font-bold bg-blue-100 text-blue-700 uppercase">
                                {{ str_replace('_', ' ', $r->jenis_kenaikan) }}
                            </span>
                        </td>
                        <td class="p-4 font-medium">{{ $r->tmt_pangkat->format('d M Y') }}</td>
                        <td class="p-4 text-gray-600">
                            {{ $r->nomor_sk }}<br>
                            <span class="text-xs">Tgl: {{ $r->tanggal_sk->format('d/m/Y') }}</span>
                        </td>
                        <td class="p-4 text-gray-600">
                            {{ $r->mk_tahun }} Tahun {{ $r->mk_bulan }} Bulan
                        </td>
                        <td class="p-4 text-center">
                            @if($r->status == 'aktif')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-500 text-white shadow-sm">AKTIF</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-gray-200 text-gray-500">Riwayat</span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            <form action="{{ route('kepangkatan.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Hapus riwayat ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-400">Belum ada data riwayat kepangkatan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>