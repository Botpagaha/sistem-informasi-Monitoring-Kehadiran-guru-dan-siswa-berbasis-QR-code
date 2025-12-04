<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator | System Control</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* TEMA ADMIN: DARK NAVY/SLATE (Wibawa & Serius) */
        :root { 
            --primary: #1e293b; /* Warna Gelap */
            --primary-hover: #0f172a;
            --accent: #3b82f6; /* Sedikit sentuhan biru terang */
            --bg: #e2e8f0; 
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body { 
            background-color: var(--bg); 
            display: flex; justify-content: center; align-items: center; min-height: 100vh; 
        }

        .login-card {
            background: white; padding: 40px; border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            width: 100%; max-width: 400px; text-align: center;
            border-top: 6px solid var(--primary); /* Garis tegas di atas */
        }

        .brand { font-size: 1.5rem; font-weight: 700; color: var(--primary); margin-top: 10px; margin-bottom: 5px; display: block; }
        
        .badge { 
            background: var(--primary); color: white; 
            padding: 4px 12px; border-radius: 4px; 
            font-size: 0.7rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;
        }

        .subtitle { color: #64748b; margin-top: 15px; margin-bottom: 30px; font-size: 0.9rem; }
        
        .form-group { margin-bottom: 20px; text-align: left; }
        label { display: block; margin-bottom: 8px; color: var(--primary); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; }
        
        input {
            width: 100%; padding: 12px; border: 2px solid #cbd5e1;
            background: #f8fafc;
            border-radius: 6px; outline: none; transition: 0.3s;
        }
        input:focus { border-color: var(--primary); background: white; }

        .btn-login {
            width: 100%; padding: 14px; background: var(--primary);
            color: white; border: none; border-radius: 6px;
            font-weight: 600; cursor: pointer; transition: 0.3s; margin-top: 10px;
            letter-spacing: 1px;
        }
        .btn-login:hover { background: var(--primary-hover); transform: translateY(-2px); }

        .alert-error {
            background-color: #fee2e2; color: #991b1b;
            padding: 12px; border-radius: 6px; margin-bottom: 20px;
            text-align: left; font-size: 0.85rem; border-left: 4px solid #991b1b;
        }
        
        .back-link { margin-top: 25px; display: block; font-size: 0.85rem; color: #64748b; text-decoration: none; }
        .back-link:hover { color: var(--primary); }
    </style>
</head>
<body>

    <div class="login-card">
        <span class="badge">System Access</span>
        <span class="brand">ADMINISTRATOR</span>
        <p class="subtitle">Masuk untuk mengelola sistem</p>

        @if ($errors->any())
            <div class="alert-error">
                <strong>Akses Ditolak!</strong>
                <ul style="margin-top: 5px; padding-left: 15px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.admin.proses') }}" method="POST">
            @csrf 
            
            <div class="form-group">
                <label for="email">Email Administrator</label>
                <input type="email" id="email" name="email" placeholder="admin@sistem.com" required value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-login">LOGIN SYSTEM</button>
        </form>

        <a href="{{ route('home') }}" class="back-link">← Kembali ke Halaman Depan</a>
    </div>

</body>
</html>