<x-app-layout>
    @section('title', 'Input Kenaikan Pangkat')

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-gold p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Input Kenaikan Pangkat Baru</h2>
            <p class="text-gray-500 mb-6">Pegawai: <span class="font-bold text-kejaksaan-primary">{{ $user->name }}</span> ({{ $user->nip }})</p>

            <form action="{{ route('kepangkatan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="user_id" value="{{ $user->id }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Pangkat Baru</label>
                        <select name="golongan" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary" required>
                            <option value="">-- Pilih Golongan --</option>
                            @foreach(['I/a','I/b','I/c','I/d','II/a','II/b','II/c','II/d','III/a','III/b','III/c','III/d','IV/a','IV/b','IV/c','IV/d','IV/e'] as $gol)
                                <option value="{{ $gol }}" {{ old('golongan') == $gol ? 'selected' : '' }}>{{ $gol }} - {{ \App\Models\Kepangkatan::getNamaPangkat($gol) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Jenis Kenaikan</label>
                        <select name="jenis_kenaikan" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary">
                            <option value="reguler">Reguler (4 Tahunan)</option>
                            <option value="pilihan_struktural">Pilihan (Struktural)</option>
                            <option value="pilihan_fungsional">Pilihan (Fungsional)</option>
                            <option value="penyesuaian_ijazah">Penyesuaian Ijazah</option>
                            <option value="istimewa">Kenaikan Pangkat Istimewa</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">TMT Pangkat (Tanggal Berlaku)</label>
                        <input type="date" name="tmt_pangkat" class="w-full rounded-lg border-gray-300" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal SK</label>
                        <input type="date" name="tanggal_sk" class="w-full rounded-lg border-gray-300" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nomor SK</label>
                        <input type="text" name="nomor_sk" class="w-full rounded-lg border-gray-300" placeholder="Nomor Surat Keputusan..." required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Masa Kerja (Tahun)</label>
                        <input type="number" name="mk_tahun" class="w-full rounded-lg border-gray-300" placeholder="0">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Masa Kerja (Bulan)</label>
                        <input type="number" name="mk_bulan" class="w-full rounded-lg border-gray-300" placeholder="0">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Upload Scan SK (PDF/Gambar)</label>
                        <input type="file" name="file_sk" class="w-full border border-gray-300 rounded-lg p-2">
                    </div>
                </div>

                <div class="pt-6 border-t flex justify-end gap-3">
                    <a href="{{ route('kepangkatan.index', ['user_id' => $user->id]) }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-600 font-bold hover:bg-gray-50">Batal</a>
                    <button type="submit" class="px-6 py-3 bg-kejaksaan-primary text-white rounded-lg font-bold hover:bg-kejaksaan-dark shadow-lg">Simpan & Aktifkan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>