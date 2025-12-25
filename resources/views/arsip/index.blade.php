<x-app-layout>
    @section('title', $mapName)

    <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $mapName }}</h2>
                <p class="text-sm text-gray-500">Daftar dokumen arsip yang tersimpan.</p>
            </div>
            
            <div class="flex gap-2">
                <a href="{{ route('arsip.cetak', $kategori) }}" target="_blank" class="px-5 py-2.5 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 rounded-lg shadow-sm font-semibold flex items-center gap-2 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak Daftar
                </a>

                <a href="{{ route('arsip.create', $kategori) }}" class="px-5 py-2.5 bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white rounded-lg shadow-lg font-semibold flex items-center gap-2 transition">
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
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                        <th class="p-4 border-b text-center w-10">No</th> <th class="p-4 border-b">NIP</th>
                        <th class="p-4 border-b">Tanggal</th>
                        @if(auth()->user()->role == 'admin') <th class="p-4 border-b">Pemilik Arsip</th> @endif
                        <th class="p-4 border-b">Judul Dokumen</th>
                        <th class="p-4 border-b">Keterangan</th>
                        <th class="p-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($archives as $file)
                    <tr class="hover:bg-green-50 transition">
                        <td class="p-4 text-gray-500">{{ $file->created_at->format('d M Y') }}</td>
                        
                        @if(auth()->user()->role == 'admin') 
                            <td class="p-4 font-semibold text-gray-800">
                                {{ $file->user->name }} <br>
                                <span class="text-xs text-gray-400">NIP: {{ $file->user->nip }}</span>
                            </td> 
                        @endif

                        <td class="p-4 font-medium text-kejaksaan-dark">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>
                                {{ $file->judul }}
                            </div>
                        </td>
                        <td class="p-4 text-gray-500 italic">{{ $file->keterangan ?? '-' }}</td>
                        <td class="p-4 text-center space-x-2">
                            <a href="{{ route('arsip.show', $file->id) }}" class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-bold hover:bg-blue-100 transition">
                                Download
                            </a>
                            
                            <form action="{{ route('arsip.destroy', $file->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus dokumen ini secara permanen?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-400">
                            Belum ada dokumen di {{ $mapName }}.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>