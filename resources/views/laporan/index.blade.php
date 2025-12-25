<x-app-layout>
    @section('title', 'Laporan Rekapitulasi')

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-gold p-8">
            
            <div class="flex items-center gap-4 mb-6">
                <div class="p-3 bg-green-100 text-kejaksaan-primary rounded-full">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Cetak Laporan Pegawai</h2>
                    <p class="text-sm text-gray-500">Filter data pegawai yang ingin dicetak dalam format PDF/Kertas.</p>
                </div>
            </div>

            <form action="{{ route('laporan.cetak') }}" method="GET" target="_blank" class="space-y-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Status Pegawai</label>
                        <select name="status" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary">
                            <option value="semua">-- Tampilkan Semua --</option>
                            <option value="aktif" selected>Aktif Bekerja</option>
                            <option value="pensiun">Pensiun</option>
                            <option value="pindah">Pindah Tugas</option>
                            <option value="berhenti">Berhenti</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Golongan / Pangkat</label>
                        <select name="golongan_id" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary">
                            <option value="semua" selected>-- Tampilkan Semua --</option>
                            @foreach($golonganList as $gol)
                                <option value="{{ $gol->id }}">{{ $gol->kode }} - {{ $gol->nama_pangkat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Cari Jabatan (Opsional)</label>
                        <input type="text" name="jabatan" placeholder="Contoh: Jaksa, Arsiparis, Tata Usaha..." class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary">
                        <p class="text-xs text-gray-400 mt-1">Kosongkan jika ingin mencetak semua jabatan.</p>
                    </div>
                </div>

                <div class="pt-6 border-t flex justify-end">
                    <button type="submit" class="flex items-center gap-2 bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white font-bold py-3 px-8 rounded-lg transition shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Cetak Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>