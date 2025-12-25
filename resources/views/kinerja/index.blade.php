<x-app-layout>
    @section('title', 'E-Kinerja')

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Laporan Kinerja Harian</h2>
            <p class="text-sm text-gray-500">
                @if(auth()->user()->role == 'admin')
                    Verifikasi laporan kinerja pegawai.
                @else
                    Riwayat laporan kinerja Anda.
                @endif
            </p>
        </div>
        
        @if(auth()->user()->role != 'admin')
        <a href="{{ route('kinerja.create') }}" class="px-5 py-2.5 bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white rounded-lg shadow-lg font-bold flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Buat Laporan Baru
        </a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6">
        <form action="{{ route('kinerja.cetak') }}" method="GET" target="_blank" class="flex flex-col md:flex-row gap-4 items-end">
            
            <div class="w-full md:w-auto">
                <label class="block text-xs font-bold text-gray-500 mb-1">Bulan</label>
                <select name="bulan" class="rounded-lg border-gray-300 text-sm focus:ring-kejaksaan-primary w-full md:w-40">
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ date('n') == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="w-full md:w-auto">
                <label class="block text-xs font-bold text-gray-500 mb-1">Tahun</label>
                <select name="tahun" class="rounded-lg border-gray-300 text-sm focus:ring-kejaksaan-primary w-full md:w-32">
                    @for ($y = date('Y'); $y >= date('Y')-2; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2 rounded-lg text-sm font-bold flex items-center gap-2 transition shadow">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Laporan
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-kejaksaan-gold">
        
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="p-4 border-b w-10 text-center">No</th>
                    <th class="p-4 border-b">Tanggal</th>
                    @if(auth()->user()->role == 'admin') <th class="p-4 border-b">Pegawai</th> @endif
                    <th class="p-4 border-b w-1/3">Uraian Kegiatan</th>
                    <th class="p-4 border-b">Hasil</th>
                    <th class="p-4 border-b text-center">Bukti</th>
                    <th class="p-4 border-b text-center">Status</th>
                    @if(auth()->user()->role == 'admin') <th class="p-4 border-b text-center">Aksi Verifikasi</th> @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($kinerja as $k)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 text-center text-gray-500 font-bold">{{ $loop->iteration }}</td>
                    <td class="p-4 text-gray-600 whitespace-nowrap">{{ $k->tanggal->format('d M Y') }}</td>
                    
                    @if(auth()->user()->role == 'admin') 
                        <td class="p-4 font-bold text-gray-700">{{ $k->user->name }}</td> 
                    @endif

                    <td class="p-4 text-gray-700">{{ $k->kegiatan }}</td>
                    <td class="p-4 text-gray-500">{{ $k->hasil }}</td>
                    
                    <td class="p-4 text-center">
                        @if($k->file_bukti)
                            <a href="{{ Storage::url($k->file_bukti) }}" target="_blank" class="text-blue-600 hover:underline text-xs font-bold">Lihat</a>
                        @else
                            <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>

                    <td class="p-4 text-center">
                        @if($k->status == 'menunggu')
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-bold border border-yellow-200">Menunggu</span>
                        @elseif($k->status == 'disetujui')
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-bold border border-green-200">Disetujui</span>
                        @else
                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-bold border border-red-200">Ditolak</span>
                        @endif
                    </td>

                    @if(auth()->user()->role == 'admin')
                    <td class="p-4 text-center">
                        @if($k->status == 'menunggu')
                            <div class="flex justify-center gap-2">
                                <form action="{{ route('kinerja.verify', $k->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white p-1.5 rounded shadow" title="Setujui">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </button>
                                </form>

                                <form action="{{ route('kinerja.verify', $k->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white p-1.5 rounded shadow" title="Tolak" onclick="return confirm('Tolak laporan ini?')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="text-xs text-gray-400">Selesai</span>
                        @endif
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="p-8 text-center text-gray-400">Belum ada laporan kinerja.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>