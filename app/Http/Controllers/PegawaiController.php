<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RefJabatan;
use App\Models\RefGolongan;
use App\Models\ActivityLog; // <--- WAJIB DITAMBAHKAN AGAR TIDAK ERROR
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    // Menampilkan daftar pegawai
    public function index()
    {
        $pegawai = User::with(['jabatan', 'golongan'])
                       ->where('role', 'pegawai')
                       ->latest()
                       ->get();
                        
        return view('pegawai.index', compact('pegawai'));
    }

    // Menampilkan form tambah
    public function create()
    {
        $jabatans = RefJabatan::all();
        $golongans = RefGolongan::orderBy('level', 'asc')->get();

        return view('pegawai.create', compact('jabatans', 'golongans'));
    }

    // Menyimpan data pegawai baru
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'nip'           => 'required|unique:users,nip',
            'name'          => 'required|string|max:255',
            'nik'           => 'required|numeric|digits:16',
            'alamat'        => 'required|string',
            'golongan_id'   => 'required|exists:ref_golongans,id',
            'jabatan_id'    => 'required|exists:ref_jabatans,id',
            'role'          => 'required|in:admin,pegawai',
            'password'      => 'required|min:6',
        ]);

        // 2. Simpan ke Database
        User::create([
            'nip'           => $request->nip,
            'name'          => $request->name,
            'nik'           => $request->nik,
            'alamat'        => $request->alamat,
            'golongan_id'   => $request->golongan_id,
            'jabatan_id'    => $request->jabatan_id,
            'role'          => $request->role,
            'status_pegawai'=> 'Aktif',
            'password'      => Hash::make($request->password),
        ]);

        // [LOG SYSTEM]
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Tambah Pegawai', // <-- Saya perbaiki labelnya (sebelumnya Upload Arsip)
            'description' => 'Menambahkan pegawai baru: ' . $request->name . ' (' . $request->nip . ')',
            'ip_address' => $request->ip()
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $jabatans = RefJabatan::all();
        $golongans = RefGolongan::orderBy('level', 'asc')->get();

        // CATATAN: Biasanya kita TIDAK mencatat log saat "membuka form edit", 
        // tapi mencatat saat tombol "Simpan" ditekan (di fungsi update).
        // Jadi kode log di sini saya hapus agar log tidak penuh sampah (spam).
        
        return view('pegawai.edit', compact('user', 'jabatans', 'golongans'));
    }

    // Update data pegawai
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // 1. Validasi
        $request->validate([
            'nip'           => ['required', Rule::unique('users')->ignore($user->id)],
            'name'          => 'required|string|max:255',
            'nik'           => 'required|numeric',
            'alamat'        => 'required|string',
            'golongan_id'   => 'required|exists:ref_golongans,id',
            'jabatan_id'    => 'required|exists:ref_jabatans,id',
            'role'          => 'required|in:admin,pegawai',
            'status_pegawai'=> 'required', // validasi in:.. dihapus sementara biar fleksibel atau sesuaikan enum
        ]);

        // 2. Siapkan Data Update
        $data = [
            'nip'           => $request->nip,
            'name'          => $request->name,
            'nik'           => $request->nik,
            'alamat'        => $request->alamat,
            'golongan_id'   => $request->golongan_id,
            'jabatan_id'    => $request->jabatan_id,
            'role'          => $request->role,
            'status_pegawai'=> $request->status_pegawai,
        ];

        // 3. Update Password HANYA jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // [LOG SYSTEM]
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Edit Pegawai', // <-- Saya perbaiki labelnya
            'description' => 'Mengupdate data pegawai: ' . $user->name,
            'ip_address' => request()->ip()
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai diperbarui');
    }

    // Hapus pegawai
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Simpan nama dulu sebelum dihapus untuk keperluan log
        $namaPegawai = $user->name; 

        $user->delete();

        // [LOG SYSTEM]
        // PERBAIKAN UTAMA: Kode Log ditaruh SEBELUM return !!
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Hapus Pegawai',
            'description' => 'Menghapus pegawai: ' . $namaPegawai,
            'ip_address' => request()->ip()
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Pegawai dihapus');
    }
}