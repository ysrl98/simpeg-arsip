<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index()
    {
        // Ambil data log terbaru dengan pagination
        $logs = ActivityLog::with('user')->latest()->paginate(20);
        
        // Pastikan view 'activity_log.index' sesuai dengan nama folder di langkah 3
        return view('activity_log.index', compact('logs'));
    }
}