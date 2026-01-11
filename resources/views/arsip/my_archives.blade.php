<x-app-layout>
    @section('title', 'Arsip Saya')

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Arsip Saya</h2>
            <p class="text-sm text-gray-500">Kelola semua dokumen yang pernah Anda unggah.</p>
        </div>
        
        <div class="flex gap-3">
            <a href="{{ route('arsip.cetak_all') }}" target="_blank" class="px-5 py-2.5 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg shadow-sm font-semibold flex items-center gap-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Rekap
            </a>

            <a href="{{ route('arsip.general.create') }}" class="px-5 py-2.5 bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white rounded-lg shadow-md font-semibold flex items-center gap-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                Upload Dokumen
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-gold overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="p-4 border-b text-center w-10">No</th>
                    <th class="p-4 border-b">Tanggal Upload</th>
                    <th class="p-4 border-b">Kategori Map</th>
                    <th class="p-4 border-b">Judul Dokumen</th>
                    <th class="p-4 border-b">Keterangan</th>
                    <th class="p-4 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($archives as $file)
                <tr class="hover:bg-green-50 transition">
                    <td class="p-4 text-center text-gray-500 font-bold">
                        {{ $loop->iteration }}
                    </td>

                    <td class="p-4 text-gray-700 whitespace-nowrap">
                        {{ $file->created_at->format('d M Y') }}
                    </td>
                    
                    <td class="p-4">
                        @php
                            $colors = [1=>'red', 2=>'yellow', 3=>'green', 4=>'blue', 5=>'purple', 6=>'gray'];
                            $color = $colors[$file->kategori] ?? 'gray';
                            // Pastikan array mapNames ada, jika tidak pakai fallback
                            $label = $mapNames[$file->kategori] ?? 'Map '.$file->kategori;
                        @endphp
                        <span class="inline-block px-2 py-1 rounded text-xs font-bold bg-{{ $color }}-100 text-{{ $color }}-800 border border-{{ $color }}-200">
                            {{ $label }}
                        </span>
                    </td>

                    <td class="p-4 font-bold text-gray-800">
                        {{ $file->judul }}
                    </td>

                    <td class="p-4 text-gray-500 text-xs italic">
                        {{ Str::limit($file->keterangan, 30) ?: '-' }}
                    </td>
                    
                    <td class="p-4 text-center space-x-2 whitespace-nowrap">
                        <a href="{{ route('arsip.show', $file->id) }}" class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-bold hover:bg-blue-100 transition border border-blue-200">
                            Download
                        </a>
                        
                        <form action="{{ route('arsip.destroy', $file->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus dokumen ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-400 italic">
                        Anda belum mengunggah dokumen apapun.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>