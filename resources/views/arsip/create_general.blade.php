<x-app-layout>
    @section('title', 'Upload Arsip')

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-primary p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-2">Upload Berkas Pegawai</h2>
            <p class="text-sm text-gray-500 mb-6">Silakan pilih kategori map dan unggah dokumen Anda.</p>

            <form action="{{ route('arsip.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                
                @if(auth()->user()->role == 'admin')
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}"> 
                @endif

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Kategori Map <span class="text-red-500">*</span></label>
                    <select name="kategori" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required>
                        <option value="">-- Pilih Map Arsip --</option>
                        <option value="1">Map 1: Surat Pengakuan Pegawai</option>
                        <option value="2">Map 2: Kepangkatan</option>
                        <option value="3">Map 3: Kenaikan Gaji Berkala</option>
                        <option value="4">Map 4: Mutasi Jabatan Wilayah</option>
                        <option value="5">Map 5: Hukuman Disiplin & DP-3</option>
                        <option value="6">Map 6: Lain-lain</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Judul Dokumen <span class="text-red-500">*</span></label>
                    <input type="text" name="judul" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required placeholder="Contoh: SK KGB 2025">
                </div>

                <div x-data="{ fileName: '' }">
                    <label class="block text-sm font-bold text-gray-700 mb-1">File Dokumen <span class="text-red-500">*</span></label>
                    
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed rounded-lg transition cursor-pointer group"
                         :class="fileName ? 'border-kejaksaan-primary bg-green-50' : 'border-gray-300 hover:bg-gray-50'">
                        
                        <div class="space-y-1 text-center relative w-full">
                            
                            <input id="file-upload" name="file_arsip" type="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" 
                                   required accept=".pdf,.jpg,.jpeg,.png"
                                   @change="fileName = $event.target.files[0].name">

                            <div x-show="!fileName">
                                <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-kejaksaan-primary transition" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 justify-center mt-2">
                                    <span class="font-medium text-kejaksaan-primary">Klik untuk upload</span>
                                    <span class="pl-1">atau drag file ke sini</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">PDF, JPG, PNG (Maks. 5MB)</p>
                            </div>


                            <div x-show="fileName" class="py-2" style="display: none;">
                                <svg class="mx-auto h-10 w-10 text-kejaksaan-primary mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p class="text-sm text-gray-500">File terpilih:</p>
                                <p class="text-lg font-bold text-kejaksaan-dark break-all" x-text="fileName"></p>
                                <p class="text-xs text-blue-500 mt-2 hover:underline">Klik lagi untuk mengganti</p>
                            </div>

                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Keterangan (Opsional)</label>
                    <textarea name="keterangan" rows="2" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary"></textarea>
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

                <div class="pt-4 border-t flex justify-between items-center">
                    <a href="{{ route('arsip.mine') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <button type="submit" class="bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white font-bold py-2.5 px-6 rounded-lg transition shadow-md">
                        Simpan Arsip
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>