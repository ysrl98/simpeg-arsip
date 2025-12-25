<x-app-layout>
    @section('title', 'Detail Kinerja Pegawai')

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Detail Laporan: {{ $user->name }}</h2>
            <p class="text-sm text-gray-500">NIP: {{ $user->nip }} | Jabatan: {{ $user->jabatan->nama_jabatan ?? '-' }}</p>
        </div>
        <a href="{{ route('kinerja.rekap') }}" class="text-gray-500 hover:text-gray-700 font-bold flex items-center gap-1">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6">
        <form action="{{ route('kinerja.cetak') }}" method="GET" target="_blank" class="flex items-end gap-3">
            <input type="hidden" name="user_id" value="{{ $user->id }}"> <div>
                <label class="text-xs font-bold text-gray-500">Bulan</label>
                <select name="bulan" class="rounded text-sm border-gray-300">
                    @for($i=1;$i<=12;$i++) <option value="{{$i}}" {{date('n')==$i?'selected':''}}>{{$i}}</option> @endfor
                </select>
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500">Tahun</label>
                <select name="tahun" class="rounded text-sm border-gray-300">
                    <option value="{{date('Y')}}">{{date('Y')}}</option>
                </select>
            </div>
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded text-sm font-bold">Cetak PDF</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-kejaksaan-gold">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="p-4 border-b">Tanggal</th>
                    <th class="p-4 border-b w-1/3">Uraian</th>
                    <th class="p-4 border-b">Hasil</th>
                    <th class="p-4 border-b text-center">Bukti</th>
                    <th class="p-4 border-b text-center">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($kinerja as $k)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 whitespace-nowrap">{{ $k->tanggal->format('d/m/Y') }}</td>
                    <td class="p-4">{{ $k->kegiatan }}</td>
                    <td class="p-4">{{ $k->hasil }}</td>
                    <td class="p-4 text-center">
                        @if($k->file_bukti) <a href="{{ Storage::url($k->file_bukti) }}" target="_blank" class="text-blue-600 font-bold text-xs">Lihat</a>
                        @else - @endif
                    </td>
                    <td class="p-4 text-center">
                        @if($k->status == 'menunggu')
                            <div class="flex justify-center gap-2">
                                <form action="{{ route('kinerja.verify', $k->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="disetujui">
                                    <button class="bg-green-500 text-white p-1 rounded hover:bg-green-600" title="Setujui">✔</button>
                                </form>
                                <form action="{{ route('kinerja.verify', $k->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="ditolak">
                                    <button class="bg-red-500 text-white p-1 rounded hover:bg-red-600" onclick="return confirm('Tolak?')" title="Tolak">✘</button>
                                </form>
                            </div>
                        @else
                            <span class="text-xs font-bold {{ $k->status=='disetujui'?'text-green-600':'text-red-600' }}">
                                {{ strtoupper($k->status) }}
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-8 text-center text-gray-400">Pegawai ini belum lapor.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>