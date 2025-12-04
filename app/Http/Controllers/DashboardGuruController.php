<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tugas; // Pastikan Model Tugas dipanggil
use App\Models\Absensi; // Pastikan Model Absensi dipanggil
use App\Models\User; 
use Carbon\Carbon;

class DashboardGuruController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // --- Logic Absensi QR ---
        $qrSession = session('QR_ACTIVE', []); 
        $isQrActive = is_array($qrSession) && 
                      ($qrSession['status'] ?? false) && 
                      (Carbon::now()->timestamp < ($qrSession['expires_at'] ?? 0));
        
        // --- Logic Statistik Absensi Global ---
        $totalHadir = Absensi::where('status', 'hadir')->count();
        $totalAbsensiTercatat = Absensi::count();
        $averageAttendance = 0;
        if ($totalAbsensiTercatat > 0) {
            $averageAttendance = round(($totalHadir / $totalAbsensiTercatat) * 100);
        }
        
        // --- Logic Tugas: Mengambil 4 Tugas Terbaru milik Guru yang sedang login ---
        // PENTING: with('nilais') memastikan data nilai terbaru dari relasi Nilai
        $listTugas = Tugas::with('nilais') 
                          ->where('user_id', $user->id)
                          ->orderBy('deadline', 'asc')
                          ->take(4) 
                          ->get();

        return view('dashboard-guru', compact('user', 'isQrActive', 'averageAttendance', 'listTugas'));
    }
}