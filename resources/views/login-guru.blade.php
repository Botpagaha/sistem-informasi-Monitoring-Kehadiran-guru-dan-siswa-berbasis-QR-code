<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Guru | E-Learning Tadulako</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* SAYA GANTI WARNA PRIMARY JADI HIJAU TEAL AGAR BEDA DENGAN SISWA */
        :root { 
            --primary: #0f766e; /* Warna Teal/Hijau Tua */
            --primary-hover: #0d9488;
            --dark: #1e293b; 
            --light: #f0fdf4; /* Background agak kehijauan dikit */
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body { 
            background-color: var(--light); 
            display: flex; justify-content: center; align-items: center; min-height: 100vh; 
        }

        .login-card {
            background: white; padding: 40px; border-radius: 15px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            width: 100%; max-width: 400px; text-align: center;
            border-top: 5px solid var(--primary); /* Aksen garis di atas */
        }

        .brand { font-size: 1.8rem; font-weight: 700; color: var(--primary); margin-bottom: 5px; display: block; }
        .badge { background: #dcfce7; color: #166534; padding: 4px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; letter-spacing: 1px; }
        .subtitle { color: #64748b; margin-top: 15px; margin-bottom: 30px; font-size: 0.9rem; }
        
        .form-group { margin-bottom: 20px; text-align: left; }
        label { display: block; margin-bottom: 8px; color: var(--dark); font-weight: 600; font-size: 0.9rem; }
        
        input {
            width: 100%; padding: 12px; border: 2px solid #e2e8f0;
            border-radius: 8px; outline: none; transition: 0.3s;
        }
        input:focus { border-color: var(--primary); }

        .btn-login {
            width: 100%; padding: 12px; background: var(--primary);
            color: white; border: none; border-radius: 8px;
            font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-login:hover { background: var(--primary-hover); }

        .alert-error {
            background-color: #fee2e2; color: #ef4444;
            padding: 10px; border-radius: 8px; margin-bottom: 20px;
            text-align: left; font-size: 0.85rem; border: 1px solid #fecaca;
        }
        
        /* Link untuk pindah ke login siswa */
        .switch-login { margin-top: 20px; font-size: 0.85rem; color: #64748b; }
        .switch-login a { color: var(--primary); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

    <div class="login-card">
        <span class="brand">Portal Guru</span>
        <span class="badge">KHUSUS PENGAJAR</span>
        <p class="subtitle">Silakan masuk untuk mengelola kelas</p>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>⚠ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.guru.proses') }}" method="POST">
            @csrf 
            
            <div class="form-group">
                <label for="email">NIP / Email Guru</label>
                <input type="email" id="email" name="email" placeholder="nama@sekolah.sch.id" required value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn-login">Masuk ke Dashboard Guru</button>
        </form>

        <div class="switch-login">
            Bukan Guru? <a href="{{ route('login') }}">Login Siswa di sini</a>
        </div>
    </div>

</body>
</html>