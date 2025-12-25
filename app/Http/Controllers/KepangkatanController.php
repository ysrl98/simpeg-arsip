<?php

namespace App\Http\Controllers;

use App\Models\Kepangkatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KepangkatanController extends Controller
{
    // Menampilkan daftar pangkat milik pegawai tertentu
    public function index(Request $request)
    {
        // KONDISI 1: Jika ada user_id, tampilkan RIWAYAT detail pegawai tersebut
        if ($request->has('user_id')) {
            $user = User::findOrFail($request->user_id);
            
            // Ambil riwayat urut dari terbaru
            $riwayat = Kepangkatan::where('user_id', $user->id)
                                ->orderBy('tmt_pangkat', 'desc')
                                ->get();

            // Return ke view history (file lama yang sudah di-rename)
            return view('kepangkatan.history', compact('user', 'riwayat'));
        }

        // KONDISI 2: Jika tidak ada parameter, tampilkan DAFTAR SEMUA PEGAWAI
        // Kita ambil pegawai beserta pangkat terakhirnya (pangkatAktif)
        $pegawai = User::where('role', 'pegawai')
                    ->with('pangkatAktif') // Pastikan relasi ini ada di Model User
                    ->latest()
                    ->get();

        return view('kepangkatan.index', compact('pegawai'));
    }

    // Form Tambah Pangkat
    public function create(Request $request)
    {
        $user = User::findOrFail($request->user_id);
        return view('kepangkatan.create', compact('user'));
    }

    // Proses Simpan Pangkat Baru
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'golongan' => 'required|string',
            'nomor_sk' => 'required|string',
            'tanggal_sk' => 'required|date',
            'tmt_pangkat' => 'required|date',
            'jenis_kenaikan' => 'required|string',
            'file_sk' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120', // Max 5MB
        ]);

        DB::transaction(function () use ($request) {
            // 1. Non-aktifkan pangkat lama milik user ini
            Kepangkatan::where('user_id', $request->user_id)
                       ->update(['status' => 'riwayat']);

            // 2. Upload File SK (Jika ada)
            $filePath = null;
            if ($request->hasFile('file_sk')) {
                $file = $request->file('file_sk');
                $filename = 'SK_' . $request->user_id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('public/sk_pangkat', $filename);
            }

            // 3. Simpan Pangkat Baru
            Kepangkatan::create([
                'user_id' => $request->user_id,
                'golongan' => $request->golongan,
                'pangkat' => Kepangkatan::getNamaPangkat($request->golongan), // Otomatis dari Model
                'nomor_sk' => $request->nomor_sk,
                'tanggal_sk' => $request->tanggal_sk,
                'tmt_pangkat' => $request->tmt_pangkat,
                'mk_tahun' => $request->mk_tahun ?? 0,
                'mk_bulan' => $request->mk_bulan ?? 0,
                'jenis_kenaikan' => $request->jenis_kenaikan,
                'status' => 'aktif', // Yang baru jadi aktif
                'file_sk' => $filePath,
            ]);

            // 4. Update data induk User (agar sinkron)
            $user = User::find($request->user_id);
            $user->update([
                'golongan' => $request->golongan,
                // Bisa update jabatan juga jika diperlukan
            ]);
        });

        return redirect()->route('kepangkatan.index', ['user_id' => $request->user_id])
                         ->with('success', 'Kenaikan Pangkat berhasil dicatat!');
    }

    // Hapus data riwayat (Hanya admin yg boleh)
    public function destroy($id)
    {
        $data = Kepangkatan::findOrFail($id);
        $userId = $data->user_id;
        $data->delete();

        return redirect()->route('kepangkatan.index', ['user_id' => $userId])
                         ->with('success', 'Data riwayat dihapus.');
    }
}