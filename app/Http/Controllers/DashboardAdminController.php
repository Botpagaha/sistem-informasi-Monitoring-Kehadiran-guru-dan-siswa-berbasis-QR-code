<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

// Panggil Model yang sesuai dengan struktur folder kamu
use App\Models\User;
use App\Models\Siswa;     // Karena ada file Siswa.php
use App\Models\Guru;      // Karena ada file Guru.php
use App\Models\Absensi;   // Karena ada file Absensi.php

class DashboardAdminController extends Controller
{
    public function index()
    {
        $user = Auth::user(); // Ambil data admin yang sedang login

        // 1. Hitung Total Siswa (Pakai Model Siswa agar akurat)
        $totalSiswa = Siswa::count();

        // 2. Hitung Total Guru (Pakai Model Guru)
        $totalGuru = Guru::count();

        // 3. Hitung Kehadiran HARI INI
        $hariIni = Carbon::today();
        $hadirHariIni = Absensi::whereDate('created_at', $hariIni)->count();

        // 4. Hitung Yang Terlambat (Sesuaikan status 'terlambat' dengan database kamu)
        $terlambat = Absensi::whereDate('created_at', $hariIni)
                            ->where('status', 'terlambat') 
                            ->count();

        // 5. Ambil 5 Data Scan Terbaru
        // Menggunakan with('user') karena di web.php kamu insert absensi pakai 'user_id'
        $logTerbaru = Absensi::with('user') 
                             ->whereDate('created_at', $hariIni)
                             ->latest()
                             ->take(5)
                             ->get();

        return view('dashboard-admin', compact(
            'user',
            'totalSiswa', 
            'totalGuru', 
            'hadirHariIni', 
            'terlambat', 
            'logTerbaru'
        ));
    }
}