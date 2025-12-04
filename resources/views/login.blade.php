<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa | E-Learning Tadulako</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary: #6366f1; --dark: #1e293b; --light: #f1f5f9; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body { 
            background-color: var(--light); 
            display: flex; justify-content: center; align-items: center; min-height: 100vh; 
        }

        .login-card {
            background: white; padding: 40px; border-radius: 15px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            width: 100%; max-width: 400px; text-align: center;
        }

        .brand { font-size: 1.8rem; font-weight: 700; color: var(--primary); margin-bottom: 10px; display: block; }
        .subtitle { color: #64748b; margin-bottom: 30px; font-size: 0.9rem; }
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
        .btn-login:hover { background: #4f46e5; }

        /* Tambahan Style untuk Alert Error */
        .alert-error {
            background-color: #fee2e2; color: #ef4444;
            padding: 10px; border-radius: 8px; margin-bottom: 20px;
            text-align: left; font-size: 0.85rem; border: 1px solid #fecaca;
        }
        
        /* STYLE BARU UNTUK KEMBALI KE HOME */
        .back-link { 
            margin-top: 20px; 
            display: block; 
            font-size: 0.85rem; 
            color: #64748b; 
            text-decoration: none; 
        }
        .back-link:hover { color: var(--primary); }

    </style>
</head>
<body>

    <div class="login-card">
        <span class="brand">Login Siswa</span>
        <p class="subtitle">Silakan login untuk mulai belajar</p>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>⚠ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST">
            @csrf 
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="contoh@sekolah.com" required value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn-login">Masuk Sekarang</button>
        </form>
        
        <a href="{{ route('home') }}" class="back-link">
            ← Kembali ke Halaman Depan
        </a>
    </div>

</body>
</html>