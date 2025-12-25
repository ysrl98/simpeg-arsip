<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    // Helper Nama Map
    private function getMapName($kategori) {
        $names = [
            1 => 'Map 1: Surat Pengakuan Pegawai',
            2 => 'Map 2: Kepangkatan',
            3 => 'Map 3: Kenaikan Gaji Berkala',
            4 => 'Map 4: Mutasi Jabatan Wilayah',
            5 => 'Map 5: Hukuman Disiplin & DP-3',
            6 => 'Map 6: Lain-lain'
        ];
        return $names[$kategori] ?? 'Map Tidak Diketahui';
    }

    // ==========================================
    // 1. AREA PRIBADI (Sidebar Dropdown)
    // ==========================================
    
    // REVISI: Hanya menampilkan arsip milik user yang login (Personal)
    public function index($kategori)
    {
        if ($kategori < 1 || $kategori > 6) abort(404);

        // Filter: Hanya User ID sendiri
        $archives = Archive::where('user_id', auth()->id())
                           ->where('kategori', $kategori)
                           ->latest()
                           ->get();

        $mapName = $this->getMapName($kategori);
        
        return view('arsip.index', compact('archives', 'mapName', 'kategori'));
    }

    // "Arsip Saya" (Gabungan semua map)
    public function myArchives()
    {
        $archives = Archive::where('user_id', auth()->id())->latest()->get();
        // ... kode mapNames sama seperti sebelumnya ...
        $mapNames = [1=>'Pengakuan', 2=>'Kepangkatan', 3=>'KGB', 4=>'Mutasi', 5=>'Hukuman', 6=>'Lainnya'];
        return view('arsip.my_archives', compact('archives', 'mapNames'));
    }

    // ... method create, createGeneral, store, show, destroy biarkan tetap sama ...
    // ... (Pastikan createGeneral menyimpan user_id auth()->id()) ...
    public function createGeneral() { return view('arsip.create_general'); }
    
    public function store(Request $request) {
        // ... (Validasi & Simpan - Pastikan user_id diambil dari auth()->id()) ...
        // Kode store sama seperti sebelumnya
        $request->validate([
            'kategori' => 'required',
            'judul' => 'required',
            'file_arsip' => 'required|file|max:5120',
        ]);
        
        $path = $request->file('file_arsip')->store('public/arsip');
        
        Archive::create([
            'user_id' => auth()->id(), // Selalu milik pengupload
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'file_path' => $path
        ]);

        return redirect()->route('arsip.mine')->with('success', 'Arsip berhasil disimpan');
    }
    
    public function show($id) {
        // ... kode download ...
        $file = Archive::findOrFail($id);
        // Proteksi: Cuma boleh download punya sendiri ATAU jika admin
        if(auth()->user()->role != 'admin' && $file->user_id != auth()->id()) abort(403);
        return Storage::download($file->file_path, $file->judul . '.' . pathinfo($file->file_path, PATHINFO_EXTENSION));
    }

    public function destroy($id) {
        // ... kode hapus ...
        $file = Archive::findOrFail($id);
        if(auth()->user()->role != 'admin' && $file->user_id != auth()->id()) abort(403);
        Storage::delete($file->file_path);
        $file->delete();
        return back()->with('success', 'Arsip dihapus');
    }


    // ==========================================
    // 2. AREA ADMIN (Verifikasi Arsip Pegawai)
    // ==========================================

    // Halaman 1: List Pegawai
    public function adminRekap()
    {
        // Ambil pegawai beserta jumlah arsipnya
        $pegawai = User::where('role', 'pegawai') // Atau semua user jika mau
                       ->withCount('archives')
                       ->get();

        return view('arsip.admin_list', compact('pegawai'));
    }

    // Halaman 2: Lihat 6 Map milik Pegawai Tersebut
    public function adminShowUser($id)
    {
        $user = User::findOrFail($id);
        
        // Hitung jumlah file per kategori untuk user ini
        $counts = Archive::where('user_id', $id)
                         ->selectRaw('kategori, count(*) as total')
                         ->groupBy('kategori')
                         ->pluck('total', 'kategori')
                         ->toArray();

        return view('arsip.admin_maps', compact('user', 'counts'));
    }

    // Halaman 3: Detail File dalam Map Pegawai
    public function adminShowUserMap($id, $kategori)
    {
        $user = User::findOrFail($id);
        $mapName = $this->getMapName($kategori);

        $archives = Archive::where('user_id', $id)
                           ->where('kategori', $kategori)
                           ->latest()
                           ->get();

        return view('arsip.admin_map_detail', compact('user', 'archives', 'mapName', 'kategori'));
    }
}