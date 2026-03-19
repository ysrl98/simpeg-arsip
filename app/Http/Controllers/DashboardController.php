<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\User;
use App\Models\Kepangkatan; // Pastikan import ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // --- LOGIC UNTUK ADMIN ---
        if ($user->role == 'admin') {
            $stats = [
                'card1_label' => 'Total Arsip',
                'card1_value' => Archive::count(),
                'card2_label' => 'Pegawai Terdaftar',
                'card2_value' => User::where('role', 'pegawai')->count(),
                // 'card3_label' => 'Kenaikan Pangkat (Thn Ini)',
                // 'card3_value' => Kepangkatan::where('status', 'aktif')->whereYear('tmt_pangkat', date('Y'))->count(),
                'card4_label' => 'Arsip Mutasi',
                'card4_value' => Archive::where('kategori', 4)->count(),
            ];
            
            // Grafik Admin: Semua Upload
            $chartQuery = Archive::select(DB::raw('MONTH(created_at) as month'), DB::raw('count(*) as total'))
                        ->whereYear('created_at', date('Y'))
                        ->groupBy('month')->orderBy('month')->pluck('total', 'month')->toArray();
            
            // Aktivitas: Semua User
            $recentActivities = Archive::with('user')->latest()->take(5)->get();
        } 
        
        // --- LOGIC UNTUK PEGAWAI ---
        else {
            $stats = [
                'card1_label' => 'Arsip Saya',
                'card1_value' => Archive::where('user_id', $user->id)->count(),
                'card2_label' => 'Pangkat Saat Ini',
                'card2_value' => $user->golongan->kode ?? '-', // Menggunakan relasi
                'card3_label' => 'Jabatan',
                'card3_value' => $user->jabatan->nama_jabatan ?? '-', // Menggunakan relasi
                'card4_label' => 'Status Pegawai',
                'card4_value' => ucfirst($user->status_pegawai),
            ];

            // Grafik Pegawai: Upload Saya Saja
            $chartQuery = Archive::where('user_id', $user->id)
                        ->select(DB::raw('MONTH(created_at) as month'), DB::raw('count(*) as total'))
                        ->whereYear('created_at', date('Y'))
                        ->groupBy('month')->orderBy('month')->pluck('total', 'month')->toArray();

            // Aktivitas: Saya Saja
            $recentActivities = Archive::with('user')->where('user_id', $user->id)->latest()->take(5)->get();
        }

        // Normalisasi Chart (Isi bulan kosong dengan 0)
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $chartQuery[$i] ?? 0;
        }

        return view('dashboard', compact('stats', 'chartData', 'recentActivities'));
    }
}