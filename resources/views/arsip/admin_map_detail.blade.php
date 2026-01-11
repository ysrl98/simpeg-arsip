<x-app-layout>
    @section('title', $mapName)

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $mapName }}</h2>
            <p class="text-sm text-gray-500">Milik Pegawai: <b>{{ $user->name }}</b> ({{ $user->nip }})</p>
        </div>
        <a href="{{ route('arsip.admin.user', $user->id) }}" class="text-gray-500 hover:text-gray-700 font-bold">&larr; Kembali ke Map</a>
    </div>

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded shadow-sm relative" role="alert">
            <strong class="font-bold">Gagal Download!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-gold overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="p-4 border-b w-10 text-center">No</th>
                    <th class="p-4 border-b">Tanggal</th>
                    <th class="p-4 border-b">Judul Dokumen</th>
                    <th class="p-4 border-b">Keterangan</th>
                    <th class="p-4 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($archives as $file)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 text-center">{{ $loop->iteration }}</td>
                    <td class="p-4 whitespace-nowrap">{{ $file->created_at->format('d M Y') }}</td>
                    <td class="p-4 font-bold text-gray-800">{{ $file->judul }}</td>
                    <td class="p-4 text-gray-500">{{ $file->keterangan ?? '-' }}</td>
                    <td class="p-4 text-center space-x-2">
                        <a href="{{ route('arsip.show', $file->id) }}" class="text-blue-600 hover:underline font-bold text-xs">Download</a>
                        <form action="{{ route('arsip.destroy', $file->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus file user ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-700 font-bold text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-8 text-center text-gray-400">Map ini masih kosong.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>