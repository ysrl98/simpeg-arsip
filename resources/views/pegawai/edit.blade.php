<x-app-layout>
    @section('title', 'Edit Pegawai')

    <div class="max-w-4xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('pegawai.index') }}" class="text-sm text-gray-500 hover:text-kejaksaan-primary flex items-center gap-1">
                &larr; Kembali
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-lg border-t-4 border-yellow-400 p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Edit Data: {{ $user->name }}</h2>

            <form action="{{ route('pegawai.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
                        <input type="text" name="nip" value="{{ $user->nip }}" class="w-full rounded-lg border-gray-300 bg-gray-100 cursor-not-allowed" readonly>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                        <input type="number" name="nik" value="{{ $user->nik }}" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ $user->name }}" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Jabatan</label>
                        <select name="jabatan_id" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required>
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach($jabatans as $jab)
                                <option value="{{ $jab->id }}" {{ $user->jabatan_id == $jab->id ? 'selected' : '' }}>
                                    {{ $jab->nama_jabatan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pangkat / Golongan</label>
                        <select name="golongan_id" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required>
                            <option value="">-- Pilih Golongan --</option>
                            @foreach($golongans as $gol)
                                <option value="{{ $gol->id }}" {{ $user->golongan_id == $gol->id ? 'selected' : '' }}>
                                    {{ $gol->kode }} - {{ $gol->nama_pangkat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Pegawai</label>
                        <select name="status_pegawai" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary" required>
                            <option value="aktif" {{ $user->status_pegawai == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="pensiun" {{ $user->status_pegawai == 'pensiun' ? 'selected' : '' }}>Pensiun</option>
                            <option value="pindah" {{ $user->status_pegawai == 'pindah' ? 'selected' : '' }}>Pindah Tugas</option>
                            <option value="berhenti" {{ $user->status_pegawai == 'berhenti' ? 'selected' : '' }}>Berhenti</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role Aplikasi</label>
                        <select name="role" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" required>
                            <option value="pegawai" {{ $user->role == 'pegawai' ? 'selected' : '' }}>Pegawai Biasa</option>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru (Opsional)</label>
                        <input type="password" name="password" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary" placeholder="Isi hanya jika ingin ubah password">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                        <textarea name="alamat" rows="3" class="w-full rounded-lg border-gray-300 focus:ring-kejaksaan-primary focus:border-kejaksaan-primary">{{ $user->alamat }}</textarea>
                    </div>
                </div>

                <div class="pt-6 border-t mt-6">
                    <button type="submit" class="w-full md:w-auto bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-lg transition shadow">
                        Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>