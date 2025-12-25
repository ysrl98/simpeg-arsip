<x-app-layout>
    @section('title', 'Lapor Kinerja Harian')

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-primary p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Input Laporan Kinerja</h2>

            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <strong class="font-bold">Ada kesalahan input!</strong>
                    <ul class="mt-1 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kinerja.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal Kegiatan</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary" required>
                        @error('tanggal') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Hasil / Output</label>
                        <input type="text" name="hasil" value="{{ old('hasil') }}" class="w-full rounded-lg border-gray-300" placeholder="Contoh: 2 Dokumen, 1 Laporan" required>
                        @error('hasil') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Uraian Kegiatan</label>
                    <textarea name="kegiatan" rows="4" class="w-full rounded-lg border-gray-300" placeholder="Jelaskan detail pekerjaan Anda hari ini..." required>{{ old('kegiatan') }}</textarea>
                    @error('kegiatan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Bukti Dukung (Foto/PDF) - Opsional</label>
                    <input type="file" name="file_bukti" class="w-full border border-gray-300 rounded-lg p-2">
                    <p class="text-xs text-gray-500 mt-1">Maksimal 2MB. Format: JPG, PNG, PDF.</p>
                    @error('file_bukti') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('kinerja.pribadi') }}" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-600 font-bold hover:bg-gray-50">Batal</a>
                    <button type="submit" class="px-6 py-2.5 bg-kejaksaan-primary text-white rounded-lg font-bold hover:bg-kejaksaan-dark shadow-lg">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>