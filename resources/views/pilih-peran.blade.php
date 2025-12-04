<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Peran | E-Learning</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #6366f1; --dark: #1e293b; --light: #f1f5f9;
            --success: #10b981; --warning: #f59e0b;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { 
            background-color: var(--light); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            flex-direction: column; 
            padding: 20px; /* Tambahkan padding agar pesan status tidak mepet */
        }
        
        .container { text-align: center; max-width: 900px; width: 90%; }
        h1 { color: var(--dark); margin-bottom: 5px; font-size: 2.2rem; }
        p { color: #64748b; margin-bottom: 40px; font-size: 1rem; }
        
        .role-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); /* Responsif */
            gap: 30px; 
        }
        .role-card {
            background: white; padding: 30px; border-radius: 15px; 
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); 
            text-decoration: none; display: block; transition: 0.3s;
            cursor: pointer; border: 2px solid transparent; /* Tambah border transparan */
        }
        .role-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); 
            border-color: var(--primary); /* Hover visual */
        }
        
        .icon-box { 
            width: 80px; height: 80px; border-radius: 50%; 
            display: flex; justify-content: center; align-items: center; 
            font-size: 2.5rem; margin: 0 auto 20px; color: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }
        .role-title { font-size: 1.2rem; font-weight: 700; color: var(--dark); margin-bottom: 5px; }
        .role-desc { font-size: 0.9rem; color: #64748b; }
        
        .bg-siswa { background: var(--primary); }
        .bg-guru { background: var(--success); }
        .bg-admin { background: var(--warning); }

        /* Style untuk Pesan Status/Error */
        .alert-status {
            background-color: #d1e7dd; 
            color: #0f5132; 
            padding: 15px; 
            margin-bottom: 30px; 
            border-radius: 8px; 
            border: 1px solid #badbcc;
            width: 90%;
            max-width: 900px;
            text-align: center;
        }

    </style>
</head>
<body>
    
    @if (session('status'))
        <div class="alert-status">
            {{ session('status') }}
        </div>
    @endif

    <div class="container">
        <h1>Selamat Datang di E-Learning 👋</h1>
        <p>Silakan pilih peran Anda untuk melanjutkan ke halaman login.</p>

        <div class="role-grid">
            
            <a href="{{ route('login') }}" class="role-card">
                <div class="icon-box bg-siswa"><i class="fa-solid fa-user-graduate"></i></div>
                <div class="role-title">Siswa</div>
                <div class="role-desc">Akses materi, tugas, dan lihat riwayat absensi.</div>
            </a>
            
            <a href="{{ route('login.guru') }}" class="role-card">
                <div class="icon-box bg-guru"><i class="fa-solid fa-chalkboard-user"></i></div>
                <div class="role-title">Guru</div>
                <div class="role-desc">Mengelola materi, memberikan tugas, dan memverifikasi kehadiran.</div>
            </a>

            <a href="{{ route('login.admin') }}" class="role-card">
                <div class="icon-box bg-admin"><i class="fa-solid fa-user-shield"></i></div>
                <div class="role-title">Administrator</div>
                <div class="role-desc">Manajemen user dan konfigurasi sistem E-Learning.</div>
            </a>

        </div>
    </div>

</body>
</html>