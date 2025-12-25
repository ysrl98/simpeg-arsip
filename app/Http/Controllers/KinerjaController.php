<?php

namespace App\Http\Controllers;

use App\Models\KinerjaHarian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KinerjaController extends Controller
{
    // ==========================================
    // 1. BAGIAN PRIBADI (Semua User Akses Ini)
    // ==========================================

    // Halaman "E-Kinerja Saya"
    public function pribadi()
    {
        // Hanya ambil data milik user yang sedang login
        $kinerja = KinerjaHarian::where('user_id', auth()->id())
                                ->latest()
                                ->get();

        return view('kinerja.pribadi', compact('kinerja'));
    }

    // Form Tambah (Tetap sama)
    public function create()
    {
        return view('kinerja.create');
    }

    // Simpan Laporan (Tetap sama)
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string',
            'hasil' => 'required|string',
            'file_bukti' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('file_bukti')) {
            $file = $request->file('file_bukti');
            $filename = 'BUKTI_' . auth()->id() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/bukti_kinerja', $filename);
        }

        KinerjaHarian::create([
            'user_id' => auth()->id(),
            'tanggal' => $request->tanggal,
            'kegiatan' => $request->kegiatan,
            'hasil' => $request->hasil,
            'file_bukti' => $path,
            'status' => 'menunggu'
        ]);

        return redirect()->route('kinerja.pribadi')->with('success', 'Laporan kinerja berhasil dikirim.');
    }

    // ==========================================
    // 2. BAGIAN ADMIN (Hanya Admin)
    // ==========================================

    // Halaman 1: List Daftar Pegawai
    

    // Halaman 1: List Daftar Pegawai (REVISI: Menampilkan Semua User termasuk Admin)
    public function rekapPegawai()
    {
        // HAPUS ->where('role', 'pegawai') agar Admin juga muncul
        $pegawai = User::withCount(['kinerjaHarian as waiting_count' => function ($query) {
                           $query->where('status', 'menunggu');
                       }])
                       ->with('jabatan') // Eager load jabatan biar lebih cepat
                       ->get();

        return view('kinerja.admin_list', compact('pegawai'));
    }

    // Halaman 2: Detail Kinerja Pegawai Tertentu
    public function showPegawai($id)
    {
        $user = User::findOrFail($id);
        
        // Ambil kinerja pegawai tersebut
        $kinerja = KinerjaHarian::where('user_id', $user->id)
                                ->latest()
                                ->get();

        return view('kinerja.admin_detail', compact('user', 'kinerja'));
    }

    // Verifikasi (Tetap sama)
    public function verify(Request $request, $id)
    {
        if (auth()->user()->role != 'admin') abort(403);

        $kinerja = KinerjaHarian::findOrFail($id);
        $kinerja->update([
            'status' => $request->status,
            'catatan_atasan' => $request->catatan_atasan
        ]);

        return back()->with('success', 'Status laporan diperbarui.');
    }
    
    // Fungsi Cetak (Update sedikit agar fleksibel)
    public function cetak(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        
        // Cek: Apakah ini Admin mencetak user lain?
        if($request->has('user_id') && auth()->user()->role == 'admin'){
            $userId = $request->user_id;
        } else {
            $userId = auth()->id();
        }

        $user = User::findOrFail($userId);

        $kinerja = KinerjaHarian::where('user_id', $userId)
                    ->whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun)
                    ->orderBy('tanggal', 'asc')
                    ->get();

        $namaBulan = \Carbon\Carbon::create()->month($bulan)->translatedFormat('F');

        return view('kinerja.cetak', compact('kinerja', 'user', 'namaBulan', 'tahun', 'bulan'));
    }
}