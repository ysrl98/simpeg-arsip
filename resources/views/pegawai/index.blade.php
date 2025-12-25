<x-app-layout>
    @section('title', 'Data Pegawai')

    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Pegawai</h2>
        <a href="{{ route('pegawai.create') }}" class="px-4 py-2 bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white rounded-lg shadow-md text-sm font-semibold transition">
            + Tambah Pegawai
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-primary overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                        <th class="p-4 border-b text-center w-10">No</th> <th class="p-4 border-b">NIP</th>
                        <th class="p-4 border-b">Nama Lengkap</th>
                        <th class="p-4 border-b">Jabatan</th>
                        <th class="p-4 border-b">Status</th>
                        <th class="p-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @foreach($pegawai as $p)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 text-center font-bold text-gray-500">{{ $loop->iteration }}</td> 
                        <td class="p-4 font-medium text-gray-800">{{ $p->nip }}</td>
                        <td class="p-4">{{ $p->name }}</td>
                        <td class="p-4 text-gray-500">{{ $p->jabatan->nama_jabatan ?? '-' }}</td>
                        <td class="p-4 text-gray-500">{{ $p->status_pegawai ?? '-' }}</td>
                        <td class="p-4 text-center space-x-2">
                            <a href="{{ route('pegawai.edit', $p->id) }}" class="text-blue-600 hover:text-blue-800 font-medium text-xs border border-blue-200 px-2 py-1 rounded">Edit</a>
                            
                            <form action="{{ route('pegawai.destroy', $p->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus pegawai ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-xs border border-red-200 px-2 py-1 rounded">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($pegawai->isEmpty())
            <div class="p-6 text-center text-gray-500">
                Belum ada data pegawai. Silakan tambah data baru.
            </div>
        @endif
    </div>
</x-app-layout>