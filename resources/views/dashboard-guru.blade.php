<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Guru | E-Learning</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #28a745; --primary-dark: #1e7e34;
            --dark: #1e293b; --light: #f1f5f9; --text-grey: #64748b;
            --danger: #dc3545; --info: #007bff; --warning: #ffc107;
            --sidebar-width: 260px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--light); display: flex; min-height: 100vh; }
        .sidebar { width: var(--sidebar-width); background: var(--dark); color: #fff; padding: 25px; position: fixed; height: 100%; z-index: 100; }
        .brand { font-size: 1.5rem; font-weight: 700; color: var(--primary); margin-bottom: 40px; display: flex; align-items: center; gap: 10px; }
        .menu-item { display: flex; align-items: center; gap: 15px; padding: 12px 15px; color: #cbd5e1; text-decoration: none; border-radius: 10px; margin-bottom: 8px; transition: 0.3s; font-size: 0.95rem; cursor: pointer; }
        .menu-item:hover, .menu-item.active { background: var(--primary); color: #fff; }
        .btn-logout { background: var(--danger); color: white; width: 100%; border: none; margin-top: auto; justify-content: center; }
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .avatar { width: 45px; height: 45px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
        
        /* Dashboard menggunakan 1 kolom penuh */
        .dashboard-grid { 
            display: grid; 
            grid-template-columns: 1fr; 
            gap: 25px; 
        }

        /* Stats Row tetap 2 kolom */
        .stats-row { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 25px; } 

        .stat-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .card { background: white; border-radius: 16px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); margin-bottom: 25px; }
        .qr-card { text-align: center; color: white; }
        .btn-qr { background: white; color: var(--primary); border: none; padding: 12px 25px; border-radius: 50px; font-weight: 700; cursor: pointer; width: 100%; margin-top: 20px; transition: 0.2s; text-decoration: none; display: inline-flex; justify-content: center; align-items: center; gap: 8px; }
        .crud-button { text-decoration: none; color: white; background: var(--primary); padding: 5px 15px; border-radius: 5px; font-size: 0.9rem; transition: 0.2s; cursor: pointer; }
        .crud-button:hover { background: var(--primary-dark); }
        .info-button { background: var(--info); }
        .info-button:hover { background: #0056b3; }
        .list-item-content { padding: 10px 0; border-bottom: 1px solid #eee; }
        .status-active { background: #34d399; color: var(--dark); padding: 5px 10px; border-radius: 5px; font-weight: 700; }
        .status-inactive { background: #fcd34d; color: var(--dark); padding: 5px 10px; border-radius: 5px; font-weight: 700; }
        .qr-card-active { background: var(--primary); }
        .qr-card-inactive { background: #475569; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb; font-weight: 600; }
        .task-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 10px; border-bottom: 1px solid #eee; }
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4); justify-content: center; align-items: center; }
        .modal-content { background-color: #fefefe; padding: 20px; border-radius: 10px; width: 90%; max-width: 500px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); position: relative; }
        .close-btn { color: #aaa; float: right; font-size: 28px; font-weight: bold; position: absolute; top: 10px; right: 15px; cursor: pointer; }
        .form-group { margin-bottom: 15px; text-align: left; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: var(--dark); }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="brand"><i class="fa-solid fa-graduation-cap"></i> E-Learning</div>
        
        <a href="{{ route('dashboard.guru') }}" class="menu-item active">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        
        <a href="{{ route('tugas.index') }}" class="menu-item">
            <i class="fa-solid fa-graduation-cap"></i> Nilai & Tugas
        </a>
        
        <form action="{{ route('logout') }}" method="POST" style="margin-top: 50px;">
            @csrf
            <button type="submit" class="menu-item btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
        </form>
    </nav>

    <main class="main-content">
        <header class="header">
            <div>
                <h2>Halo, {{ Auth::user()->name ?? 'Guru' }}! 👋</h2>
                <p style="color: var(--text-grey);">Selamat datang di pusat kendali akademik Anda.</p>
            </div>
            <div class="user-profile"><div class="avatar">{{ substr(Auth::user()->name ?? 'G', 0, 1) }}</div></div>
        </header>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="dashboard-grid">
            
            {{-- 1. STATISTIK RINGKAS - Diletakkan di paling atas --}}
            <div class="stats-row">
                {{-- Statistik 1: Rata-rata Kehadiran --}}
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e6f7ff; color: var(--info);"><i class="fa-solid fa-user-check"></i></div>
                    <div class="stat-info">
                        <h3>{{ $averageAttendance ?? 'XX' }}%</h3> 
                        <p>Rata-rata Kehadiran</p>
                    </div>
                </div>
                
                {{-- Statistik 2: Total Tugas Aktif --}}
                <div class="stat-card">
                    <div class="stat-icon" style="background: #fff3cd; color: #ffc107;"><i class="fa-solid fa-hourglass-half"></i></div>
                    <div class="stat-info"><h3>{{ $listTugas->count() }}</h3><p>Total Tugas Aktif</p></div>
                </div>
            </div>
            
            {{-- 2. KONTROL ABSENSI HARIAN (QR CODE) - Diletakkan di bawah Statistik --}}
            @php
                $qrSession = session('QR_ACTIVE', []);
                $isActive = $isQrActive; 
                $expiryTimestamp = $qrSession['expires_at'] ?? null;
                $expiryTime = $expiryTimestamp ? \Carbon\Carbon::createFromTimestamp($expiryTimestamp) : null;
            @endphp
            
            <div class="card qr-card @if($isActive) qr-card-active @else qr-card-inactive @endif" style="margin-bottom: 0;">
                <i class="fa-solid fa-qrcode" style="font-size: 3rem; margin-bottom: 15px;"></i>
                <h3>Kontrol Absensi Harian</h3>
                
                <p style="font-size: 0.9rem; margin-bottom: 15px;">
                    Status Sesi: 
                    @if ($isActive)
                        <span class="status-active">AKTIF</span>
                    @else
                        <span class="status-inactive">TIDAK AKTIF</span>
                    @endif
                </p>
                
                @if ($isActive && $expiryTime)
                    <p style="font-size: 0.8rem; margin-bottom: 15px;">
                        Berakhir pada: <strong>{{ $expiryTime->format('H:i:s') }} WITA</strong>
                    </p>
                @endif

                <a href="{{ route('qr.show') }}" class="btn-qr">
                    <i class="fa-solid fa-qrcode"></i> 
                    @if ($isActive)
                        Lihat QR Code Aktif
                    @else
                        Generate & Aktifkan Sesi
                    @endif
                </a>
                
                <form method="POST" action="{{ route('qr.end') }}">
                    @csrf
                    <button type="submit" class="btn-qr" style="background: var(--danger); color: white; margin-top: 10px;" @if(!$isActive) disabled @endif>
                        <i class="fa-solid fa-power-off"></i> Akhiri Sesi Absensi
                    </button>
                </form>
            </div>


            {{-- 3. TUGAS YANG PERLU DINILAI - Diletakkan di bawah QR Card --}}
            <div class="card" style="margin-top: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="color: var(--dark); margin: 0;">Tugas yang Perlu Dinilai</h3>
                    {{-- TOMBOL TAMBAH TUGAS BARU (MEMANGGIL MODAL) --}}
                    <button onclick="openModal('createTaskModal')" class="crud-button" style="border: none;">
                        <i class="fa-solid fa-plus"></i> Tambah Tugas
                    </button>
                </div>
                
                {{-- START: LOGIC TAMPILAN TUGAS DARI DATABASE (SUDAH DIPERBAIKI) --}}
                @forelse ($listTugas as $tugas)
                    @php
                        // --- LOGIKA PERHITUNGAN STATUS BARU ---
                        // CATATAN: Total Students diasumsikan 2 (Budi & Ani)
                        // Pastikan Controller menggunakan Tugas::with('nilais')
                        $totalStudents = 2; 
                        $gradedCount = $tugas->nilais->count(); 
                        $ungradedCount = max(0, $totalStudents - $gradedCount); 
                        
                        // Tentukan style tombol
                        $buttonBg = ($ungradedCount > 0) ? '#ffc107' : '#34d399'; 
                        $buttonColor = ($ungradedCount > 0) ? 'var(--dark)' : 'white';
                        $buttonText = ($ungradedCount > 0) ? 'Nilai (' . $ungradedCount . ')' : 'Selesai Dinilai';

                        // --- Logic Deadline Lama ---
                        $deadlineDate = \Carbon\Carbon::parse($tugas->deadline);
                        $diffInDays = now()->startOfDay()->diffInDays($deadlineDate, false);
                        
                        $color = 'var(--text-grey)'; 
                        if ($diffInDays == 0) { $deadlineText = 'Deadline: Hari Ini'; $color = 'var(--danger)'; } 
                        elseif ($diffInDays == 1) { $deadlineText = 'Deadline: Besok'; $color = 'var(--warning)'; } 
                        else { $deadlineText = 'Deadline: ' . $deadlineDate->isoFormat('D MMM YYYY'); }
                    @endphp
                    <div class="task-item" @if ($loop->last) style="border-bottom: none;" @endif>
                        <span>{{ $tugas->judul }} ({{ $tugas->mapel }})</span>
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <small style="color: {{ $color }};">{{ $deadlineText }}</small>
                            
                            {{-- Tombol Nilai (SUDAH DIPERBAIKI) --}}
                            <a href="#" class="btn-qr" style="width: auto; padding: 5px 10px; font-size: 0.85rem; margin: 0; background: {{ $buttonBg }}; color: {{ $buttonColor }};">
                                {{ $buttonText }}
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="task-item" style="justify-content: center; color: var(--text-grey); border-bottom: none;">
                        Belum ada tugas yang Anda tambahkan.
                    </div>
                @endforelse
                {{-- END: LOGIC TAMPILAN TUGAS DARI DATABASE --}}
            </div>

            {{-- 4. JADWAL MENGAJAR HARI INI - Diletakkan paling bawah --}}
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="color: var(--dark); margin: 0;">Jadwal Mengajar Hari Ini</h3>
                    <button onclick="alert('Fitur Jadwal dinonaktifkan.')" class="crud-button info-button" style="border: none;">
                        <i class="fa-solid fa-pen-to-square"></i> Atur Jadwal
                    </button>
                </div>
                
                <p style="color: var(--text-grey); font-style: italic;">[Fitur Jadwal dinonaktifkan. Tampilan di bawah ini bersifat statis.]</p>
                
                <div style="padding-top: 15px; border-top: 1px solid #eee; margin-top: 5px;">
                    {{-- DATA DUMMY STATIS (Untuk visualisasi) --}}
                    <div class="list-item-content">
                        <p><strong>08:00 - 09:30</strong>: Matematika (Kelas X A)</p>
                    </div>
                    <div class="list-item-content">
                        <p><strong>10:00 - 11:30</strong>: Biologi (Kelas X B)</p>
                    </div>
                    <div class="list-item-content" style="border-bottom: none;">
                        <p><strong>13:00 - 14:30</strong>: Sejarah (Kelas X C)</p>
                    </div>
                </div>
            </div>

        </div>

    </main>

    {{-- MODAL TAMBAH TUGAS (CREATE TASK MODAL) --}}
    <div id="createTaskModal" class="modal" onclick="closeModal('createTaskModal', event)">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal('createTaskModal', event)">&times;</span>
            <h3 style="margin-bottom: 20px; color: var(--dark);">Tambahkan Tugas Baru</h3>
            
            <form action="{{ route('tugas.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="task_title">Judul Tugas</label>
                    <input type="text" id="task_title" name="judul" required>
                </div>
                
                <div class="form-group">
                    <label for="task_mapel">Mata Pelajaran</label>
                    <select id="task_mapel" name="mapel" required>
                        <option value="">Pilih Mata Pelajaran</option>
                        <option value="Matematika">Matematika</option>
                        <option value="Biologi">Biologi</option>
                        <option value="Sejarah">Sejarah</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="task_deadline">Deadline</label>
                    <input type="date" id="task_deadline" name="deadline" required>
                </div>
                
                <button type="submit" class="btn-qr" style="background: var(--primary); color: white; margin-top: 10px;">
                    <i class="fa-solid fa-save"></i> Simpan Tugas
                </button>
            </form>
        </div>
    </div>
    
    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId, event) {
            const modal = document.getElementById(modalId);
            // Hanya tutup jika yang diklik adalah modal itu sendiri atau tombol close
            if (event.target === modal || event.target.className === 'close-btn') {
                 modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>