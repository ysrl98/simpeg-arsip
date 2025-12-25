<x-app-layout>
    @section('title', 'Arsip Saya')

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Arsip Saya</h2>
            <p class="text-sm text-gray-500">Kelola semua dokumen yang pernah Anda unggah.</p>
        </div>
        <a href="{{ route('arsip.general.create') }}" class="px-5 py-2.5 bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white rounded-lg shadow-md font-semibold flex items-center gap-2 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
            Upload Dokumen
        </a>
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
                        <th class="p-4 border-b text-center w-10">No</th> <th class="p-4 border-b">NIP</th>
                        <th class="p-4 border-b">Tanggal</th>
                        <th class="p-4 border-b">Kategori Map</th>
                        <th class="p-4 border-b">Judul Dokumen</th>
                        <th class="p-4 border-b">Keterangan</th>
                        <th class="p-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($archives as $file)
                    <tr class="hover:bg-green-50 transition">
                        <td class="p-4 text-gray-500 whitespace-nowrap">{{ $file->created_at->format('d M Y') }}</td>
                        
                        <td class="p-4">
                            @php
                                $colors = [1=>'red', 2=>'yellow', 3=>'green', 4=>'blue', 5=>'purple', 6=>'gray'];
                                $color = $colors[$file->kategori] ?? 'gray';
                            @endphp
                            <span class="px-2 py-1 rounded text-xs font-bold bg-{{ $color }}-100 text-{{ $color }}-800 border border-{{ $color }}-200">
                                {{ $mapNames[$file->kategori] ?? 'Map '.$file->kategori }}
                            </span>
                        </td>

                        <td class="p-4 font-bold text-gray-700">{{ $file->judul }}</td>
                        <td class="p-4 text-gray-500 text-xs italic">{{Str::limit($file->keterangan, 30) ?? '-' }}</td>
                        
                        <td class="p-4 text-center space-x-2 whitespace-nowrap">
                            <a href="{{ route('arsip.show', $file->id) }}" class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-bold hover:bg-blue-100 transition">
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
                        <td colspan="5" class="p-8 text-center text-gray-400">
                            Anda belum mengunggah dokumen apapun.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>