<x-app-layout>
    @section('title', 'Tambah Pegawai')

    <div class="max-w-4xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('pegawai.index') }}" class="text-sm text-gray-500 hover:text-kejaksaan-primary flex items-center gap-1">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-lg border-t-4 border-kejaksaan-gold p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Input Data Pegawai Baru</h2>

            @if ($errors->any())
                <div class="mb-4 bg-red-50 text-red-600 p-4 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pegawai.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">NIP <span class="text-red-500">*</span></label>
                        <input type="text" name="nip" value="{{ old('nip') }}" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required placeholder="NIP Tanpa Spasi">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">NIK <span class="text-red-500">*</span></label>
                        <input type="number" name="nik" value="{{ old('nik') }}" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required placeholder="16 Digit NIK KTP">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required placeholder="Nama beserta gelar">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
                        <select name="jabatan_id" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required>
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach($jabatans as $jab)
                                <option value="{{ $jab->id }}" {{ old('jabatan_id') == $jab->id ? 'selected' : '' }}>
                                    {{ $jab->nama_jabatan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pangkat / Golongan <span class="text-red-500">*</span></label>
                        <select name="golongan_id" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required>
                            <option value="">-- Pilih Golongan --</option>
                            @foreach($golongans as $gol)
                                <option value="{{ $gol->id }}" {{ old('golongan_id') == $gol->id ? 'selected' : '' }}>
                                    {{ $gol->kode }} - {{ $gol->nama_pangkat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Pegawai</label>
                        <select name="status_pegawai" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary" required>
                            <option value="aktif" {{ old('status_pegawai') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="pensiun" {{ old('status_pegawai') == 'pensiun' ? 'selected' : '' }}>Pensiun</option>
                            <option value="pindah" {{ old('status_pegawai') == 'pindah' ? 'selected' : '' }}>Pindah Tugas</option>
                            <option value="berhenti" {{ old('status_pegawai') == 'berhenti' ? 'selected' : '' }}>Berhenti</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role Aplikasi <span class="text-red-500">*</span></label>
                        <select name="role" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required>
                            <option value="pegawai" {{ old('role') == 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        <p class="text-xs text-gray-400 mt-1">Admin bisa mengelola data pegawai lain.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password Awal <span class="text-red-500">*</span></label>
                        <input type="password" name="password" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required placeholder="Minimal 6 karakter">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                        <textarea name="alamat" rows="3" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" placeholder="Alamat domisili pegawai...">{{ old('alamat') }}</textarea>
                    </div>
                </div>

                <div class="pt-6 border-t mt-6">
                    <button type="submit" class="w-full md:w-auto bg-kejaksaan-primary hover:bg-kejaksaan-dark text-white font-bold py-3 px-8 rounded-lg transition shadow">
                        Simpan Data Pegawai
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>