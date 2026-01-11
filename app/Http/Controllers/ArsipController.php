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
    
    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required',
            'judul' => 'required',
            'file_arsip' => 'required|file|max:5120',
            'retensi' => 'required|numeric|min:1', // Validasi baru
        ]);
        
        $path = $request->file('file_arsip')->store('public/arsip');
        
        // Hitung Tanggal Kadaluarsa
        // Jika upload skrg (2025) + retensi (5 thn) = Expired 2030
        $expiredAt = now()->addYears($request->retensi);

        Archive::create([
            'user_id' => auth()->id(),
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'file_path' => $path,
            'retensi' => $request->retensi,     // Simpan tahun
            'expired_at' => $expiredAt          // Simpan tanggal mati
        ]);

        return redirect()->route('arsip.mine')->with('success', 'Arsip disimpan. Berlaku hingga ' . $expiredAt->format('d M Y'));
    }
    
    public function show($id)
    {
        $file = Archive::findOrFail($id);

        // Proteksi: Cuma boleh download punya sendiri ATAU jika admin
        if(auth()->user()->role != 'admin' && $file->user_id != auth()->id()) abort(403);

        // CARA 1: Cek apakah file ada di Storage (Format Baru: public/arsip/...)
        if (Storage::exists($file->file_path)) {
            return Storage::download($file->file_path, $file->judul . '.' . pathinfo($file->file_path, PATHINFO_EXTENSION));
        }
        
        // CARA 2: Cek apakah ini file lama (Format Lama: cuma nama file, ada di public/uploads)
        // Kita asumsikan file lama ada di folder public/uploads
        $legacyPath = public_path('uploads/' . $file->file_path);
        if (file_exists($legacyPath)) {
            return response()->download($legacyPath, $file->judul . '.' . pathinfo($file->file_path, PATHINFO_EXTENSION));
        }
        
        // CARA 3: Cek di folder public/img (siapa tahu tersasar kesana)
        $imgPath = public_path('img/' . $file->file_path);
        if (file_exists($imgPath)) {
            return response()->download($imgPath, $file->judul . '.' . pathinfo($file->file_path, PATHINFO_EXTENSION));
        }

        // Jika tidak ketemu di mana-mana
        return back()->with('error', 'File fisik tidak ditemukan di server. Mohon upload ulang.');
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
        // Hapus "where('role', 'pegawai')" agar Admin juga muncul di daftar
        $pegawai = User::withCount('archives')->get();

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

    // FUNGSI PERBAIKAN: Untuk tombol "Upload" di dalam spesifik Map
    // FUNGSI UPLOAD PER MAP (LENGKAP)
    public function create($kategori)
    {
        if ($kategori < 1 || $kategori > 6) abort(404);

        // 1. Ambil Nama Map
        $mapName = $this->getMapName($kategori);

        // 2. Siapkan Data Pegawai (Khusus jika Admin yang buka)
        $users = [];
        if (auth()->user()->role == 'admin') {
            // Ambil semua user kecuali admin sendiri (atau semua juga boleh)
            $users = User::where('role', 'pegawai')->get();
        }

        // 3. Kirim semua data ke View
        return view('arsip.create', compact('kategori', 'mapName', 'users'));
    }
    // FUNGSI BARU: Cetak Semua Arsip Saya
    public function cetakAll()
    {
        $user = auth()->user();
        
        // Ambil semua arsip milik user login, urutkan dari yang terbaru
        $archives = Archive::where('user_id', $user->id)
                           ->latest()
                           ->get();

        return view('arsip.cetak_all', compact('archives', 'user'));
    }

    // Halaman Audit Penyusutan Arsip (Khusus Admin)
    public function retensiChecker()
    {
        // Ambil semua arsip yang tanggal expired-nya SUDAH LEWAT hari ini
        $expiredArchives = Archive::with('user')
                                ->whereDate('expired_at', '<', now())
                                ->orderBy('expired_at', 'asc')
                                ->get();

        return view('arsip.admin_retensi', compact('expiredArchives'));
    }

    // Aksi Perpanjang Umur Arsip
    public function perpanjang($id)
    {
        $file = Archive::findOrFail($id);
        // Tambah 5 tahun lagi dari sekarang
        $file->update([
            'expired_at' => now()->addYears(5),
            'retensi' => $file->retensi + 5
        ]);
        
        return back()->with('success', 'Masa aktif arsip diperpanjang 5 tahun.');
    }

    // FUNGSI BARU: Admin Cetak Semua Arsip milik Pegawai Tertentu
    public function adminCetakUser($id)
    {
        // 1. Ambil data pegawai target
        $user = User::findOrFail($id);

        // 2. Ambil semua arsip milik pegawai tersebut
        $archives = Archive::where('user_id', $user->id)
                           ->latest()
                           ->get();

        // 3. Gunakan view yang SAMA dengan fitur "Arsip Saya" (Reuse View)
        return view('arsip.cetak_all', compact('archives', 'user'));
    }
    
    // FUNGSI BARU: Cetak Rekapitulasi Per Kategori Map (Seluruh Pegawai)
    public function adminCetakKategori($kategori)
    {
        if ($kategori < 1 || $kategori > 6) abort(404);

        $mapName = $this->getMapName($kategori);

        // Ambil semua user, dan load arsip HANYA yang sesuai kategori ini
        $data = User::with(['archives' => function($query) use ($kategori) {
                        $query->where('kategori', $kategori)->latest();
                    }])
                    ->get();

        return view('arsip.cetak_kategori', compact('data', 'mapName', 'kategori'));
    }

    // FUNGSI BARU: Halaman Preview Data Per Map (Sebelum Cetak)
    public function adminLihatMap($kategori)
    {
        if ($kategori < 1 || $kategori > 6) abort(404);

        $mapName = $this->getMapName($kategori);

        // Ambil data pegawai yang memiliki arsip di kategori ini
        // Kita gunakan whereHas agar pegawai yang TIDAK punya arsip tidak memenuhi tabel (opsional, tergantung selera)
        // Tapi untuk rekap lengkap, sebaiknya tampilkan semua atau yang punya saja.
        // Di sini kita tampilkan semua dokumen yang ada di kategori tersebut.
        
        $archives = Archive::with('user')
                           ->where('kategori', $kategori)
                           ->latest()
                           ->get();

        return view('arsip.admin_rekap_kategori', compact('archives', 'mapName', 'kategori'));
    }
}