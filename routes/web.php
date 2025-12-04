<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Absensi; // Panggil Model Absensi
use App\Models\Tugas; // Panggil Model Tugas (Untuk CRUD)
use App\Models\Materi; // Panggil Model Materi (Untuk Siswa)
use Carbon\Carbon; // Panggil Pengatur Waktu
use App\Http\Controllers\SubmissionController; // Panggil Submission Controller

// PERBAIKAN: Import Controller baru untuk dashboard (Sudah benar)
use App\Http\Controllers\DashboardGuruController; 

use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\SiswaController;

/*
|--------------------------------------------------------------------------
| Web Routes - E-Learning Tadulako
|--------------------------------------------------------------------------
*/

// 1. RUTE UTAMA: Menampilkan halaman PILIH PERAN (home page)
Route::get('/', function () {
    return view('pilih-peran');
})->name('home');

// ==========================================
// A. LOGIN SYSTEM & LOGOUT UMUM
// ==========================================

// 3. LOGOUT (Diarahkan kembali ke halaman pemilihan peran)
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    $request->session()->forget('QR_ACTIVE'); 
    return redirect()->route('home');
})->name('logout');


// ==========================================
// B. KHUSUS LOGIN SISWA & PROTEKSI SISWA (Views di root)
// ==========================================

// 1. TAMPILKAN FORM LOGIN SISWA
Route::get('/login/siswa', function () {
    return view('login');
})->name('login')->middleware('guest'); 

// 2. PROSES LOGIN SISWA
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        $isSiswa = User::where('id', $user->id)->whereHas('peran', fn($q) => $q->where('nama_peran', 'siswa'))->exists();
        
        if (!$isSiswa) {
            Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); 
            return back()->withErrors(['email' => 'Akses Ditolak! Gunakan login yang sesuai peran Anda.']);
        }
        
        $request->session()->regenerate();
        return redirect()->route('dashboard'); 
    }
    return back()->withErrors(['email' => 'Email atau password yang Anda masukkan salah.'])->onlyInput('email');
})->name('login.proses');


// B-1. AREA PROTEKSI SISWA
Route::middleware(['auth', 'role:siswa'])->group(function () {
    
    // 1. DASHBOARD SISWA
    Route::get('/dashboard-siswa', function () {
        $user = Auth::user();
        $totalHadir = Absensi::where('user_id', $user->id)->where('status', 'hadir')->count();
        $totalIzin  = Absensi::where('user_id', $user->id)->where('status', 'izin')->count();
        $totalAlpha = Absensi::where('user_id', $user->id)->where('status', 'alpha')->count();
        return view('dashboard', compact('totalHadir', 'totalIzin', 'totalAlpha'));
    })->name('dashboard');

    // 2. HALAMAN MATERI PELAJARAN (DATA DUMMY STATIS)
    Route::get('/materi-siswa', function () {
        $materials = [['judul' => 'Rumus Aljabar Dasar', 'mapel' => 'Matematika', 'guru' => 'Pak Budi Santoso', 'type' => 'pdf', 'deskripsi' => 'Rangkuman rumus penting aljabar linear untuk persiapan ujian.', 'tanggal' => '2 Hari lalu'],];
        return view('materi', compact('materials')); 
    })->name('materi'); 

    // 3. HALAMAN RIWAYAT ABSENSI
    Route::get('/absensi-siswa', function () {
        $user = Auth::user();
        $riwayat = Absensi::where('user_id', $user->id)->orderBy('tanggal', 'desc')->orderBy('waktu', 'desc')->get();
        $totalHadir = Absensi::where('user_id', $user->id)->where('status', 'hadir')->count();
        $totalIzin  = Absensi::where('user_id', $user->id)->where('status', 'izin')->count();
        $totalAlpha = Absensi::where('user_id', $user->id)->where('status', 'alpha')->count();
        return view('absensi', compact('riwayat', 'totalHadir', 'totalIzin', 'totalAlpha'));
    })->name('absensi');


    // 4. PROSES SCAN QR CODE
    Route::post('/absen/scan', function (Request $request) {
        $isiQR = $request->input('qr_code');
        $user = Auth::user();
        $hariIni = Carbon::now()->toDateString(); 
        
        $qrSession = session('QR_ACTIVE', []); 

        if (empty($qrSession) || !($qrSession['status'] ?? false)) {
             return response()->json(['status' => 'error', 'message' => 'Sesi absensi belum diaktifkan atau sudah diakhiri Guru.']);
        }

        $expiryTimestamp = $qrSession['expires_at'];
        
        if (Carbon::now()->timestamp > $expiryTimestamp) {
            $request->session()->forget('QR_ACTIVE');
            return response()->json(['status' => 'error', 'message' => 'Waktu absensi sudah HABIS. Sesi berakhir.']);
        }

        $expectedDatePrefix = 'PRESENSI_' . $hariIni; 
        $sudahAbsen = Absensi::where('user_id', $user->id)->where('tanggal', $hariIni)->exists();

        if ($sudahAbsen) {
            return response()->json(['status' => 'error', 'message' => 'Anda sudah absen hari ini!']);
        }

        if (strpos($isiQR, $expectedDatePrefix) === 0) { 
            Absensi::create(['user_id' => $user->id, 'status'  => 'hadir', 'tanggal' => $hariIni, 'waktu'   => Carbon::now()->toTimeString()]);
            return response()->json(['status' => 'success', 'message' => 'Absensi Berhasil!']);
        } 
        else {
            return response()->json(['status' => 'error', 'message' => 'QR Code Salah!']);
        }

    })->name('absen.scan');

});


// ==========================================
// C. KHUSUS LOGIN GURU & PROTEKSI GURU
// ==========================================

Route::get('/login/guru', function () {
    return view('login-guru');
})->name('login.guru')->middleware('guest');

Route::post('/login/guru', function (Request $request) {
    $credentials = $request->validate([ 'email' => 'required|email', 'password' => 'required' ]);

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        $isGuru = User::where('id', $user->id)->whereHas('peran', fn($q) => $q->where('nama_peran', 'guru'))->exists();

        if (!$isGuru) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return back()->withErrors(['email' => 'Akses Ditolak! Anda bukan Guru.']); }
        
        $request->session()->regenerate();
        return redirect()->route('dashboard.guru'); 
        
    }
    return back()->withErrors(['email' => 'Email/Password Salah'])->onlyInput('email');
})->name('login.guru.proses');


// C-1. AREA PROTEKSI GURU
Route::middleware(['auth', 'role:guru'])->group(function () {
    
    // 1. DASHBOARD GURU (SUDAH BENAR)
    // Rute ini diarahkan ke Controller baru untuk Eager Loading dan performa yang lebih baik.
    Route::get('/dashboard-guru', [DashboardGuruController::class, 'index'])->name('dashboard.guru');


    // 2. HALAMAN TUGAS & NILAI (INDEX)
    Route::get('/guru/tugas', [SubmissionController::class, 'indexTugas'])->name('tugas.index');
    
    // 3. GENERATE & TAMPILKAN QR CODE
    Route::get('/guru/absen-qr', function (Request $request) {
        $user = Auth::user();
        
        $qrSession = session('QR_ACTIVE', []); 
        
        if (is_array($qrSession) && ($qrSession['status'] ?? false) && (Carbon::now()->timestamp < ($qrSession['expires_at'] ?? 0))) {
             $expiryTime = Carbon::createFromTimestamp($qrSession['expires_at']);
        } else {
             $expiryTime = Carbon::now()->addMinutes(10);
             $request->session()->put('QR_ACTIVE', [
                 'status' => true,
                 'expires_at' => $expiryTime->timestamp
             ]); 
        }

        $qrData = 'PRESENSI_' . Carbon::now()->toDateString() . '_GURU' . $user->id . '_EXP' . $expiryTime->timestamp;
        $expiryMillis = $expiryTime->timestamp * 1000;

        return view('guru.qr-show', compact('qrData', 'expiryTime', 'expiryMillis'));
    })->name('qr.show');
    
    // 4. AKHIRI SESI ABSENSI (POST)
    Route::post('/guru/absen-qr/end', function (Request $request) {
        $request->session()->forget('QR_ACTIVE'); 
        
        return redirect()->route('dashboard.guru')
                         ->with('success', 'Sesi Absensi Mata Pelajaran berhasil diakhiri.');
    })->name('qr.end');

    // 5. LOGIC PENYIMPANAN TUGAS BARU (POST) - (Rute ini dipanggil oleh modal tambah tugas)
    Route::post('/guru/tugas/store', function (Request $request) { 
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'mapel' => 'required|string',
            'deadline' => 'required|date',
        ]);
        
        Tugas::create([
            'user_id' => Auth::id(), 
            'judul' => $validated['judul'],
            'mapel' => $validated['mapel'],
            'deadline' => $validated['deadline'],
            'status_penilaian' => 'Belum Dinilai' // Default status saat tugas baru dibuat
        ]);
        
        return redirect()->route('dashboard.guru')
                         ->with('success', '✅ Tugas "' . $validated['judul'] . '" berhasil ditambahkan ke database dan siap dinilai!');
    })->name('tugas.store');

    // 6. RUTE POST UNTUK MENYIMPAN NILAI BARU (AJAX)
    Route::post('/submissions/grade', [SubmissionController::class, 'storeGrade'])->name('submissions.grade.store');

});


// ==========================================
// D. KHUSUS LOGIN ADMINISTRATOR & PROTEKSI ADMIN (Views di root)
// ==========================================
// ... (Rute Admin tetap sama) ...
Route::get('/login/admin', function () {
    return view('login-admin');
})->name('login.admin')->middleware('guest');

Route::post('/login/admin', function (Request $request) {
    $credentials = $request->validate([ 'email' => 'required|email', 'password' => 'required' ]);

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        $isAdmin = User::where('id', $user->id)->whereHas('peran', fn($q) => $q->where('nama_peran', 'admin'))->exists();

        if (!$isAdmin) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return back()->withErrors(['email' => 'Bukan Administrator!']); }
        
        $request->session()->regenerate();
        return redirect()->route('dashboard.admin');
        
    }
    return back()->withErrors(['email' => 'Kredensial tidak valid.'])->onlyInput('email');
})->name('login.admin.proses');


// D-1. AREA PROTEKSI ADMINISTRATOR
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    
    // Dashboard Utama
    Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('dashboard.admin');

    // Menu Sidebar Lainnya (Fitur Baru)
    Route::get('/siswa', [DashboardAdminController::class, 'kelolaSiswa'])->name('admin.siswa');
    Route::get('/guru', [DashboardAdminController::class, 'kelolaGuru'])->name('admin.guru');
    Route::get('/laporan', [DashboardAdminController::class, 'laporanKehadiran'])->name('admin.laporan');
    
    // Placeholder untuk Data Kelas & Scan (Nanti bisa dikembangkan)
    Route::get('/kelas', function() { return "Halaman Data Kelas (Under Construction)"; })->name('admin.kelas');
    Route::get('/scan', function() { return "Halaman Scan Manual (Under Construction)"; })->name('admin.scan');

    Route::get('/kelola-siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/', function () {
    return redirect()->route('dashboard'); // Redirect halaman awal ke dashboard
});
});


// ==========================================
// E. RUTE SETUP OTOMATIS (UJI COBA)
// ==========================================
Route::get('/setup-siswa', function () {
    $roleSiswa = \App\Models\Peran::firstOrCreate(['nama_peran' => 'siswa']);
    $siswa = \App\Models\User::updateOrCreate(
        ['email' => 'siswa@sekolah.com'],
        ['name' => 'Budi Siswa', 'password' => bcrypt('password'), 'peran_id' => $roleSiswa->id]
    );
    Auth::login($siswa);
    return redirect()->route('dashboard');
});