<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\User;
use App\Models\ActivityLog; // <--- WAJIB ADA: Agar bisa mencatat log
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    // Helper Nama Map
    private function getMapName($kategori) {
        $names = [
            1 => 'Kategori 1: Surat Pengakuan Pegawai',
            2 => 'Kategori 2: Kepangkatan',
            3 => 'Kategori 3: Kenaikan Gaji Berkala',
            4 => 'Kategori 4: Mutasi Jabatan Wilayah',
            5 => 'Kategori 5: Hukuman Disiplin & DP-3',
            6 => 'Kategori 6: Lain-lain'
        ];
        return $names[$kategori] ?? 'Kategori Tidak Diketahui';
    }

    // ==========================================
    // 1. AREA PRIBADI (Sidebar Dropdown)
    // ==========================================
    
    public function index($kategori)
    {
        if ($kategori < 1 || $kategori > 6) abort(404);

        $archives = Archive::where('user_id', auth()->id())
                           ->where('kategori', $kategori)
                           ->latest()
                           ->get();

        $mapName = $this->getMapName($kategori);
        
        return view('arsip.index', compact('archives', 'mapName', 'kategori'));
    }
    // FUNGSI: Cetak Daftar Arsip Per Kategori (Untuk tombol "Cetak Daftar" di sidebar)
    public function cetak($kategori)
    {
        // 1. Validasi input kategori (1-6)
        if ($kategori < 1 || $kategori > 6) abort(404);

        $user = auth()->user();
        $mapName = $this->getMapName($kategori);

        // 2. Ambil arsip milik user yang login, KHUSUS kategori ini saja
        $archives = Archive::where('user_id', $user->id)
                           ->where('kategori', $kategori)
                           ->latest()
                           ->get();

        // 3. Catat Log (Opsional, agar konsisten dengan fitur sebelumnya)
        // Jika tidak ingin pakai log, hapus bagian ActivityLog ini
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Cetak Kategori',
            'description' => "Mencetak daftar arsip: $mapName",
            'ip_address' => request()->ip()
        ]);

        // 4. Return ke view cetak
        return view('arsip.cetak', compact('archives', 'mapName', 'user', 'kategori'));
    }

    public function myArchives()
    {
        $archives = Archive::where('user_id', auth()->id())->latest()->get();
        $mapNames = [1=>'Pengakuan', 2=>'Kepangkatan', 3=>'KGB', 4=>'Mutasi', 5=>'Hukuman', 6=>'Lainnya'];
        return view('arsip.my_archives', compact('archives', 'mapNames'));
    }

    public function createGeneral() { return view('arsip.create_general'); }
    
    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required',
            'judul' => 'required',
            'file_arsip' => 'required|file|max:5120',
            'retensi' => 'required|numeric|min:1',
        ]);
        
        $path = $request->file('file_arsip')->store('public/arsip');
        
        // Hitung Tanggal Kadaluarsa
        $expiredAt = now()->addYears($request->retensi);

        Archive::create([
            'user_id' => auth()->id(),
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'file_path' => $path,
            'retensi' => $request->retensi,
            'expired_at' => $expiredAt
        ]);

        // === [BARU] CATAT LOG UPLOAD ===
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Upload Arsip',
            'description' => "Mengupload arsip: {$request->judul} (Kategori {$request->kategori})",
            'ip_address' => request()->ip()
        ]);
        // ==============================

        return redirect()->route('arsip.mine')->with('success', 'Arsip disimpan. Berlaku hingga ' . $expiredAt->format('d M Y'));
    }
    
    public function show($id)
    {
        $file = Archive::findOrFail($id);

        if(auth()->user()->role != 'admin' && $file->user_id != auth()->id()) abort(403);

        if (Storage::exists($file->file_path)) {
            return Storage::download($file->file_path, $file->judul . '.' . pathinfo($file->file_path, PATHINFO_EXTENSION));
        }
        
        $legacyPath = public_path('uploads/' . $file->file_path);
        if (file_exists($legacyPath)) {
            return response()->download($legacyPath, $file->judul . '.' . pathinfo($file->file_path, PATHINFO_EXTENSION));
        }
        
        $imgPath = public_path('img/' . $file->file_path);
        if (file_exists($imgPath)) {
            return response()->download($imgPath, $file->judul . '.' . pathinfo($file->file_path, PATHINFO_EXTENSION));
        }

        return back()->with('error', 'File fisik tidak ditemukan di server. Mohon upload ulang.');
    }

    public function destroy($id) {
        $file = Archive::findOrFail($id);
        
        // Simpan judul untuk log sebelum dihapus
        $judulFile = $file->judul;

        if(auth()->user()->role != 'admin' && $file->user_id != auth()->id()) abort(403);
        
        Storage::delete($file->file_path);
        $file->delete();

        // === [BARU] CATAT LOG HAPUS ===
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Hapus Arsip',
            'description' => "Menghapus arsip: {$judulFile}",
            'ip_address' => request()->ip()
        ]);
        // =============================

        return back()->with('success', 'Arsip dihapus');
    }


    // ==========================================
    // 2. AREA ADMIN
    // ==========================================

    public function adminRekap()
    {
        $pegawai = User::withCount('archives')->get();
        return view('arsip.admin_list', compact('pegawai'));
    }

    public function adminShowUser($id)
    {
        $user = User::findOrFail($id);
        
        $counts = Archive::where('user_id', $id)
                         ->selectRaw('kategori, count(*) as total')
                         ->groupBy('kategori')
                         ->pluck('total', 'kategori')
                         ->toArray();

        return view('arsip.admin_maps', compact('user', 'counts'));
    }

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

    public function create($kategori)
    {
        if ($kategori < 1 || $kategori > 6) abort(404);

        $mapName = $this->getMapName($kategori);

        $users = [];
        if (auth()->user()->role == 'admin') {
            $users = User::where('role', 'pegawai')->get();
        }

        return view('arsip.create', compact('kategori', 'mapName', 'users'));
    }

    public function cetakAll()
    {
        $user = auth()->user();
        $archives = Archive::where('user_id', $user->id)->latest()->get();
        return view('arsip.cetak_all', compact('archives', 'user'));
    }

    public function retensiChecker()
    {
        $expiredArchives = Archive::with('user')
                                ->whereDate('expired_at', '<', now())
                                ->orderBy('expired_at', 'asc')
                                ->get();

        return view('arsip.admin_retensi', compact('expiredArchives'));
    }

    public function perpanjang($id)
    {
        $file = Archive::findOrFail($id);
        $file->update([
            'expired_at' => now()->addYears(5),
            'retensi' => $file->retensi + 5
        ]);
        
        // Opsional: Catat log perpanjangan juga
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'Perpanjang Retensi',
            'description' => "Memperpanjang arsip: {$file->judul} (+5 Tahun)",
            'ip_address' => request()->ip()
        ]);
        
        return back()->with('success', 'Masa aktif arsip diperpanjang 5 tahun.');
    }

    public function adminCetakUser($id)
    {
        $user = User::findOrFail($id);
        $archives = Archive::where('user_id', $user->id)->latest()->get();
        return view('arsip.cetak_all', compact('archives', 'user'));
    }
    
    public function adminCetakKategori($kategori)
    {
        if ($kategori < 1 || $kategori > 6) abort(404);
        $mapName = $this->getMapName($kategori);
        $data = User::with(['archives' => function($query) use ($kategori) {
                        $query->where('kategori', $kategori)->latest();
                    }])->get();

        return view('arsip.cetak_kategori', compact('data', 'mapName', 'kategori'));
    }

    public function adminLihatMap($kategori)
    {
        if ($kategori < 1 || $kategori > 6) abort(404);
        $mapName = $this->getMapName($kategori);
        $archives = Archive::with('user')->where('kategori', $kategori)->latest()->get();
        return view('arsip.admin_rekap_kategori', compact('archives', 'mapName', 'kategori'));
    }
}