<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RefGolongan; // Import Model
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Halaman Filter
    public function index()
    {
        // Ambil Data Master Golongan untuk Dropdown
        // Diurutkan berdasarkan level agar rapi (I/a -> IV/e)
        $golonganList = RefGolongan::orderBy('level', 'asc')->get();
        
        return view('laporan.index', compact('golonganList'));
    }

    // Proses Cetak PDF/Print
    public function cetak(Request $request)
    {
        // 1. Mulai Query dengan Eager Loading (agar hemat query database)
        $query = User::with(['golongan', 'jabatan'])
                     ->where('role', 'pegawai');

        // 2. Filter Status (Aktif, Pensiun, dll)
        if ($request->has('status') && $request->status != 'semua') {
            $query->where('status_pegawai', $request->status);
        }

        // 3. Filter Golongan (Sekarang menggunakan ID)
        if ($request->has('golongan_id') && $request->golongan_id != 'semua') {
            $query->where('golongan_id', $request->golongan_id);
        }

        // 4. Filter Jabatan (Pencarian Teks di Tabel Relasi)
        if ($request->filled('jabatan')) {
            $keyword = $request->jabatan;
            $query->whereHas('jabatan', function($q) use ($keyword) {
                $q->where('nama_jabatan', 'like', '%' . $keyword . '%');
            });
        }

        // 5. Eksekusi Query
        // Kita ambil data, lalu urutkan manual berdasarkan Level Golongan (Senioritas)
        $pegawai = $query->get()->sortByDesc(function($user) {
            return $user->golongan->level ?? 0;
        });

        // 6. Siapkan Keterangan untuk Judul Laporan
        $namaGolongan = 'Semua Golongan';
        if($request->golongan_id != 'semua'){
            $gol = RefGolongan::find($request->golongan_id);
            $namaGolongan = $gol ? $gol->kode . ' - ' . $gol->nama_pangkat : '-';
        }

        $filterKet = [
            'status' => $request->status == 'semua' ? 'Semua Status' : ucfirst($request->status),
            'golongan' => $namaGolongan,
        ];

        return view('laporan.cetak', compact('pegawai', 'filterKet'));
    }
}