<x-app-layout>
    @section('title', 'Rekap: ' . $mapName)

    <div class="mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Data Arsip: {{ $mapName }}</h2>
                <p class="text-sm text-gray-500">Verifikasi kelengkapan dokumen seluruh pegawai pada map ini.</p>
            </div>

            <!-- <div class="w-full md:w-auto">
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
            </div> -->

            <a href="{{ route('arsip.admin.cetak_kategori', $kategori) }}" target="_blank" class="px-5 py-2.5 bg-gray-900 hover:bg-black text-white rounded-lg font-bold shadow-lg flex items-center gap-2 transition transform hover:-translate-y-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Laporan PDF
            </a>
        </div>

        <div class="bg-white p-2 rounded-xl shadow-sm border border-gray-200 overflow-x-auto mb-6">
            <div class="flex space-x-2 min-w-max">
                
                {{-- TOMBOL KEMBALI KE LIST PEGAWAI --}}
                <a href="{{ route('arsip.admin.rekap') }}" 
                   class="px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200 flex items-center gap-2 bg-gray-50 text-gray-600 hover:bg-gray-100 hover:text-kejaksaan-primary border border-transparent">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Per Pegawai
                </a>

                <div class="w-px bg-gray-300 mx-2 h-9 self-center"></div>

                {{-- LOOPING TAB MAP 1-6 --}}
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
                    {{-- Cek Aktif: Apakah URL saat ini mengandung ID Map ini? --}}
                    @php
                        // Kita ambil parameter dari URL, jika sama dengan $key maka dia aktif
                        $isActive = request()->segment(4) == $key; 
                    @endphp

                    <a href="{{ route('arsip.admin.lihat_map', $key) }}" 
                       class="px-4 py-2 rounded-lg text-sm font-bold transition-all duration-200 whitespace-nowrap
                       {{ $isActive 
                            ? 'bg-kejaksaan-gold text-black shadow-md border border-yellow-500 ring-2 ring-yellow-200' 
                            : 'bg-white text-gray-500 border border-gray-200 hover:border-kejaksaan-gold hover:text-yellow-700' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-gold overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="p-4 border-b w-10 text-center">No</th>
                        <th class="p-4 border-b">Pemilik Arsip</th>
                        <th class="p-4 border-b">Judul Dokumen</th>
                        <th class="p-4 border-b">Tanggal Upload</th>
                        <th class="p-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($archives as $file)
                    <tr class="hover:bg-green-50 transition">
                        <td class="p-4 text-center font-bold text-gray-500">{{ $loop->iteration }}</td>
                        
                        <td class="p-4">
                            <div class="font-bold text-gray-800">{{ $file->user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $file->user->nip }}</div>
                        </td>

                        <td class="p-4 font-medium text-gray-700">
                            {{ $file->judul }}
                            @if($file->keterangan)
                                <div class="text-xs text-gray-400 italic mt-1">{{ Str::limit($file->keterangan, 50) }}</div>
                            @endif
                        </td>

                        <td class="p-4 text-gray-600">
                            {{ $file->created_at->format('d M Y') }}
                        </td>

                        <td class="p-4 text-center whitespace-nowrap">
                            <div class="flex justify-center items-center gap-3">
                                <a href="{{ route('arsip.show', $file->id) }}" class="text-blue-600 hover:text-blue-800 font-bold text-xs flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                    Lihat
                                </a>

                                <form action="{{ route('arsip.destroy', $file->id) }}" method="POST" onsubmit="return confirm('PERINGATAN: Dokumen ini akan dihapus permanen. Lanjutkan?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-xs flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-400 italic">
                            Belum ada pegawai yang mengupload dokumen di map ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>