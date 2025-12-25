<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RefJabatan;  // Import Model Master
use App\Models\RefGolongan; // Import Model Master
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    // Menampilkan daftar pegawai
    public function index()
    {
        // Gunakan 'with' untuk Eager Loading agar query cepat
        // Kita ambil relasi jabatan dan golongan
        $pegawai = User::with(['jabatan', 'golongan'])
                       ->where('role', 'pegawai')
                       ->latest()
                       ->get();
                       
        return view('pegawai.index', compact('pegawai'));
    }

    // Menampilkan form tambah
    public function create()
    {
        // Ambil data Master untuk Dropdown di Form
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
            // Validasi ID yang dipilih harus ada di tabel referensi
            'golongan_id'   => 'required|exists:ref_golongans,id',
            'jabatan_id'    => 'required|exists:ref_jabatans,id',
            'role'          => 'required|in:admin,pegawai',
            'password'      => 'required|min:6',
        ]);

        // 2. Simpan ke Database (Gunakan ID)
        User::create([
            'nip'           => $request->nip,
            'name'          => $request->name,
            'nik'           => $request->nik,
            'alamat'        => $request->alamat,
            'golongan_id'   => $request->golongan_id, // Simpan ID
            'jabatan_id'    => $request->jabatan_id,  // Simpan ID
            'role'          => $request->role,
            'status_pegawai'=> 'aktif', // Default aktif
            'password'      => Hash::make($request->password),
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $user = User::findOrFail($id);
        
        // Kirim juga data master untuk dropdown edit
        $jabatans = RefJabatan::all();
        $golongans = RefGolongan::orderBy('level', 'asc')->get();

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
            'status_pegawai'=> 'required|in:aktif,pensiun,pindah,berhenti',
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

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai diperbarui');
    }

    // Hapus pegawai
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('pegawai.index')->with('success', 'Pegawai dihapus');
    }
}