<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Absensi | E-Learning</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #6366f1; --primary-dark: #4f46e5;
            --dark: #1e293b; --light: #f1f5f9; --text-grey: #64748b;
            --danger: #ef4444; --success: #10b981; --warning: #f59e0b;
            --sidebar-width: 260px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--light); display: flex; min-height: 100vh; }

        /* --- SIDEBAR --- */
        .sidebar { width: var(--sidebar-width); background: var(--dark); color: #fff; padding: 25px; position: fixed; height: 100%; z-index: 100; }
        .brand { font-size: 1.5rem; font-weight: 700; color: var(--primary); margin-bottom: 40px; display: flex; align-items: center; gap: 10px; }
        .menu-item { display: flex; align-items: center; gap: 15px; padding: 12px 15px; color: #cbd5e1; text-decoration: none; border-radius: 10px; margin-bottom: 8px; transition: 0.3s; font-size: 0.95rem; cursor: pointer; }
        .menu-item:hover, .menu-item.active { background: var(--primary); color: #fff; }
        .btn-logout { background: var(--danger); color: white; width: 100%; border: none; margin-top: auto; justify-content: center; }

        /* --- MAIN CONTENT --- */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .user-profile { display: flex; align-items: center; gap: 15px; }
        .avatar { width: 45px; height: 45px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }

        /* --- STATS SMALL --- */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-box { background: white; padding: 20px; border-radius: 15px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .stat-info h3 { font-size: 1.8rem; margin: 0; color: var(--dark); }
        .stat-info p { margin: 0; color: var(--text-grey); font-size: 0.9rem; }
        .stat-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }

        /* --- TABLE STYLE --- */
        .table-container { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .table-title { font-size: 1.2rem; font-weight: 700; color: var(--dark); margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; padding: 15px; color: var(--text-grey); font-size: 0.9rem; border-bottom: 2px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: var(--dark); font-size: 0.95rem; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background-color: #f8fafc; }

        /* Status Badges */
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: inline-block; }
        .bg-hadir { background: #dcfce7; color: #166534; }
        .bg-izin { background: #ffedd5; color: #9a3412; }
        .bg-alpha { background: #fee2e2; color: #991b1b; }

        /* Empty State */
        .empty-state { text-align: center; padding: 40px; color: var(--text-grey); }
        .empty-icon { font-size: 3rem; margin-bottom: 15px; color: #cbd5e1; }
    </style>
</head>
<body>
    <nav class="sidebar">
        <div class="brand"><i class="fa-solid fa-graduation-cap"></i> E-Learning</div>
        
        <a href="{{ route('dashboard') }}" class="menu-item">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>
        <a href="{{ route('materi') }}" class="menu-item">
            <i class="fa-solid fa-book"></i> Materi Pelajaran
        </a>
        <a href="{{ route('absensi') }}" class="menu-item active">
            <i class="fa-solid fa-calendar-check"></i> Absensi Saya
        </a>
        
        <form action="{{ route('logout') }}" method="POST" style="margin-top: 50px;">
            @csrf
            <button type="submit" class="menu-item btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
        </form>
    </nav>

    <main class="main-content">
        <header class="header">
            <div>
                <h2>Riwayat Kehadiran 📅</h2>
                <p style="color: var(--text-grey);">Rekap data absensi Anda semester ini.</p>
            </div>
            <div class="user-profile"><div class="avatar">{{ substr(Auth::user()->name ?? 'S', 0, 1) }}</div></div>
        </header>

        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-info"><h3>{{ $totalHadir ?? 0 }}</h3><p>Total Hadir</p></div>
                <div class="stat-icon" style="background: #dcfce7; color: #166534;"><i class="fa-solid fa-check"></i></div>
            </div>
            <div class="stat-box">
                <div class="stat-info"><h3>{{ $totalIzin ?? 0 }}</h3><p>Total Izin</p></div>
                <div class="stat-icon" style="background: #ffedd5; color: #9a3412;"><i class="fa-solid fa-envelope-open-text"></i></div>
            </div>
            <div class="stat-box">
                <div class="stat-info"><h3>{{ $totalAlpha ?? 0 }}</h3><p>Total Alpha</p></div>
                <div class="stat-icon" style="background: #fee2e2; color: #991b1b;"><i class="fa-solid fa-xmark"></i></div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-title">Log Absensi Terbaru</div>
            
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat ?? [] as $absen)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($absen->tanggal)->locale('id')->isoFormat('dddd, D MMMM Y') }}</td>
                        
                        <td style="font-weight: bold;">{{ $absen->waktu }}</td>
                        
                        <td>
                            @if($absen->status == 'hadir')
                                <span class="badge bg-hadir">Hadir</span>
                            @elseif($absen->status == 'izin')
                                <span class="badge bg-izin">Izin</span>
                            @else
                                <span class="badge bg-alpha">Alpha</span>
                            @endif
                        </td>
                        
                        <td>
                            @if($absen->status == 'hadir')
                                <span style="color: #166534; font-size: 0.85rem;"><i class="fa-solid fa-check-circle"></i> Tepat Waktu</span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <i class="fa-solid fa-clipboard-list empty-icon"></i>
                                <p>Belum ada data absensi yang terekam.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>