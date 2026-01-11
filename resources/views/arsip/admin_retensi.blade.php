<x-app-layout>
    @section('title', 'Penyusutan Arsip')

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-red-600 flex items-center gap-2">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            Jadwal Retensi Arsip (JRA)
        </h2>
        <p class="text-sm text-gray-600">Daftar dokumen di bawah ini sudah melewati masa retensi (Kadaluarsa) dan disarankan untuk dimusnahkan atau ditinjau ulang.</p>
    </div>

    <div class="bg-white rounded-xl shadow-lg border-t-4 border-red-500 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-red-50 text-red-800 text-xs uppercase tracking-wider">
                <tr>
                    <th class="p-4 border-b">Tgl Kadaluarsa</th>
                    <th class="p-4 border-b">Judul Dokumen</th>
                    <th class="p-4 border-b">Pemilik</th>
                    <th class="p-4 border-b">Status</th>
                    <th class="p-4 border-b text-center">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($expiredArchives as $file)
                <tr class="hover:bg-red-50 transition">
                    <td class="p-4 font-bold text-red-600">
                        {{ $file->expired_at->format('d M Y') }} <br>
                        <span class="text-xs font-normal text-gray-500">({{ $file->expired_at->diffForHumans() }})</span>
                    </td>
                    <td class="p-4">
                        <span class="font-bold block">{{ $file->judul }}</span>
                        <span class="text-xs text-gray-500">Map {{ $file->kategori }}</span>
                    </td>
                    <td class="p-4 text-gray-600">{{ $file->user->name }}</td>
                    <td class="p-4">
                        <span class="px-2 py-1 bg-red-200 text-red-800 rounded text-xs font-bold">INAKTIF</span>
                    </td>
                    <td class="p-4 text-center space-x-2">
                        <a href="{{ route('arsip.show', $file->id) }}" class="text-blue-600 hover:underline text-xs font-bold">Cek</a>

                        <form action="{{ route('arsip.perpanjang', $file->id) }}" method="POST" class="inline-block">
                            @csrf @method('PATCH')
                            <button class="text-green-600 hover:underline text-xs font-bold" onclick="return confirm('Perpanjang masa aktif 5 tahun lagi?')">Perpanjang</button>
                        </form>

                        <form action="{{ route('arsip.destroy', $file->id) }}" method="POST" class="inline-block" onsubmit="return confirm('PERINGATAN: Dokumen akan dimusnahkan permanen dari server. Lanjutkan?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-bold border border-red-200 px-2 py-1 rounded bg-red-50">MUSNAHKAN</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto text-green-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Semua arsip masih dalam masa aktif (Retensi Aman).
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>