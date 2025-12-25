<x-app-layout>
    @section('title', 'Profil Saya')

    <div class="max-w-4xl mx-auto">
        
        <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-gold p-6 mb-6 flex items-center gap-6">
            <div class="w-24 h-24 rounded-full bg-kejaksaan-primary flex items-center justify-center text-white text-3xl font-bold border-4 border-gray-100 shadow-sm shrink-0">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                
                <p class="text-kejaksaan-primary font-semibold">{{ $user->jabatan->nama_jabatan ?? 'Pegawai' }}</p>
                
                <div class="flex items-center gap-3 mt-2 text-sm text-gray-500">
                    <span class="bg-gray-100 px-2 py-1 rounded">NIP: {{ $user->nip }}</span>
                    
                    <span class="bg-kejaksaan-gold/20 text-kejaksaan-dark px-2 py-1 rounded font-bold">Gol: {{ $user->golongan->kode ?? '-' }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="flex items-center justify-between mb-6 border-b pb-4">
                <h3 class="text-lg font-bold text-gray-800">Edit Informasi Pribadi</h3>
                
                @if (session('status') === 'profile-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600 font-bold bg-green-50 px-3 py-1 rounded-lg">
                        ✓ Data Berhasil Disimpan
                    </p>
                @endif
            </div>

            <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                @csrf
                @method('patch')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2 bg-gray-50 p-4 rounded-lg border border-gray-200 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase">NIP (Tidak dapat diubah)</label>
                            <input type="text" value="{{ $user->nip }}" class="mt-1 w-full rounded-md border-gray-300 bg-gray-200 text-gray-500 cursor-not-allowed" disabled>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase">Jabatan</label>
                            <input type="text" value="{{ $user->jabatan->nama_jabatan ?? '-' }}" class="mt-1 w-full rounded-md border-gray-300 bg-gray-200 text-gray-500 cursor-not-allowed" disabled>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase">Pangkat / Golongan</label>
                            <input type="text" value="{{ $user->golongan->kode ?? '-' }} - {{ $user->golongan->nama_pangkat ?? '' }}" class="mt-1 w-full rounded-md border-gray-300 bg-gray-200 text-gray-500 cursor-not-allowed" disabled>
                        </div>
                         <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase">Status Kepegawaian</label>
                            <input type="text" value="{{ ucfirst($user->status_pegawai) }}" class="mt-1 w-full rounded-md border-gray-300 bg-gray-200 text-gray-500 cursor-not-allowed" disabled>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required>
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">NIK (Nomor Induk Kependudukan)</label>
                        <input type="number" name="nik" value="{{ old('nik', $user->nik) }}" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required>
                        @error('nik') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Alamat Domisili</label>
                        <textarea name="alamat" rows="3" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>

                    <div class="md:col-span-2 border-t pt-4 mt-2">
                        <h4 class="text-sm font-bold text-gray-800 mb-4">Ganti Password (Opsional)</h4>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                        <input type="password" name="password" autocomplete="new-password" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" placeholder="Kosongkan jika tidak ganti">
                        @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" autocomplete="new-password" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" placeholder="Ulangi password baru">
                    </div>

                </div>

                <div class="flex items-center justify-end pt-6">
                    <button type="submit" class="bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white font-bold py-3 px-8 rounded-lg shadow-md transition duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>