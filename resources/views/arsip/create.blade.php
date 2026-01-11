<x-app-layout>
    @section('title', 'Upload Dokumen')

    <div class="max-w-2xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('arsip.index', $kategori) }}" class="text-sm text-gray-500 hover:text-kejaksaan-primary flex items-center gap-1">
                &larr; Kembali ke {{ $mapName }}
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-primary p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Upload Dokumen Baru</h2>
            <p class="text-sm text-kejaksaan-gold font-semibold mb-4 uppercase tracking-wide">{{ $mapName }}</p>

            <form action="{{ route('arsip.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="kategori" value="{{ $kategori }}">

                @if(auth()->user()->role == 'admin')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pemilik Arsip (Pilih Pegawai)</label>
                    <select name="user_id" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary">
                        <option value="{{ auth()->id() }}">-- Diri Sendiri (Admin) --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} (NIP: {{ $u->nip }})</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Dokumen</label>
                    <input type="text" name="judul" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required placeholder="Nama Dokumen">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">File (PDF/Gambar)</label>
                    <input type="file" name="file_arsip" class="w-full border border-gray-300 rounded-lg p-2" required accept=".pdf,.jpg,.jpeg,.png">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary"></textarea>
                </div>

                <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Masa Retensi (Umur Arsip) <span class="text-red-500">*</span></label>
                <select name="retensi" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary" required>
                    <option value="5">5 Tahun (Standar)</option>
                    <option value="2">2 Tahun (Dokumen Sementara)</option>
                    <option value="10">10 Tahun (Dokumen Penting)</option>
                    <option value="25">25 Tahun (Jangka Panjang)</option>
                    <option value="100">Permanen / Seumur Hidup</option>
                </select>
                <p class="text-xs text-gray-500 mt-1">Setelah masa ini lewat, Admin akan mendapat notifikasi untuk penyusutan/pemusnahan.</p>
            </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white font-bold py-3 px-4 rounded-lg transition shadow">
                        Simpan Arsip
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>