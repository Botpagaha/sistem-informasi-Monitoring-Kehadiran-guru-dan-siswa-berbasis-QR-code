<!DOCTYPE html>
<html lang="id">

<head>
    
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi Pelajaran | E-Learning</title>
    
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --dark: #1e293b;
            --light: #f1f5f9;
            --text-grey: #64748b;
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--light);
            display: flex;
            min-height: 100vh;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--dark);
            color: #fff;
            padding: 25px;
            position: fixed;
            height: 100%;
            z-index: 100;
        }

        .brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 15px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 8px;
            transition: 0.3s;
            font-size: 0.95rem;
            cursor: pointer;
        }

        .menu-item:hover,
        .menu-item.active {
            background: var(--primary);
            color: #fff;
        }

        .btn-logout {
            background: #ef4444;
            color: white;
            width: 100%;
            border: none;
            margin-top: auto;
            justify-content: center;
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .avatar {
            width: 45px;
            height: 45px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        /* --- MATERI SPECIFIC STYLES --- */
        .search-box {
            background: white;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 1rem;
            color: var(--dark);
        }

        .search-box i {
            color: var(--text-grey);
        }

        .materials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .mat-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
            border: 1px solid #e2e8f0;
        }

        .mat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        .mat-header {
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        .file-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Warna Icon Berdasarkan Tipe */
        .icon-pdf {
            background: #fee2e2;
            color: #ef4444;
        }

        .icon-video {
            background: #f3e8ff;
            color: #9333ea;
        }

        .icon-ppt {
            background: #ffedd5;
            color: #ea580c;
        }

        .mat-body {
            padding: 20px;
        }

        .mat-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .mat-desc {
            font-size: 0.85rem;
            color: var(--text-grey);
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .mat-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            font-size: 0.8rem;
            color: var(--text-grey);
        }

        .btn-download {
            background: var(--light);
            color: var(--dark);
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-download:hover {
            background: var(--primary);
            color: white;
        }

        .subject-badge {
            background: #e0e7ff;
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
        }
    </style>
</head>

<body>

    <nav class="sidebar">
        <div class="brand"><i class="fa-solid fa-graduation-cap"></i> E-Learning</div>
        
        <a href="{{ route('dashboard') }}" class="menu-item">
            <i class="fa-solid fa-house"></i> Dashboard
            </a>

        <a href="{{ route('materi') }}" class="menu-item active">
            <i class="fa-solid fa-book"></i> Materi Pelajaran
            </a>

        <a href="{{ route('absensi') }}" class="menu-item">
            <i class="fa-solid fa-calendar-check"></i> Absensi Saya
            </a>
        
        <form action="{{ route('logout') }}" method="POST" style="margin-top: 50px;">
            @csrf
            <button type="submit" class="menu-item btn-logout"><i
                    class="fa-solid fa-right-from-bracket"></i> Keluar</button>
            </form>
        </nav>

    <main class="main-content">
        <header class="header">
            <div>
                <h2>Materi Pelajaran 📚</h2>
                <p style="color: var(--text-grey);">Akses semua bahan ajar di sini.</p>
                </div>
            <div class="user-profile">
                <div class="avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
            </div>
            </header>

        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Cari materi pelajaran (contoh: Aljabar)...">
            </div>

        <div class="materials-grid">
            
            @foreach ($materials as $materi)
                <div class="mat-card">
                    <div class="mat-header">
                        @if ($materi['type'] == 'pdf')
                            <div class="file-icon icon-pdf"><i class="fa-solid fa-file-pdf"></i></div>
                        @elseif($materi['type'] == 'video')
                            <div class="file-icon icon-video"><i class="fa-solid fa-circle-play"></i></div>
                        @else
                            <div class="file-icon icon-ppt"><i class="fa-solid fa-file-powerpoint"></i></div>
                        @endif

                        <div>
                            <span class="subject-badge">{{ $materi['mapel'] }}</span>
                            <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 2px;">
                                {{ $materi['guru'] }}</div>
                            </div>
                        </div>
                    
                    <div class="mat-body">
                        <h3 class="mat-title">{{ $materi['judul'] }}</h3>
                        <p class="mat-desc">{{ $materi['deskripsi'] }}</p>
                        
                        <div class="mat-footer">
                            <span><i class="fa-regular fa-clock"></i>
                                {{ $materi['tanggal'] }}</span>
                            <button class="btn-download"
                                onclick="alert('Mendownload file: {{ $materi['judul'] }}')">
                                <i class="fa-solid fa-download"></i> Unduh
                                </button>
                            </div>
                        </div>
                    </div>
            @endforeach

            </div>
        </main>

</body>

</html>
