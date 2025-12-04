<!DOCTYPE html>
<html>
<head>
    <title>QR Code Absensi</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #28a745; --danger: #dc3545; }
        body { font-family: 'Poppins', sans-serif; text-align: center; padding-top: 50px; background-color: #f4f4f9; }
        .card { max-width: 450px; margin: 0 auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { color: var(--primary); margin-bottom: 20px; }
        .qr-container { padding: 15px; border: 2px solid #eee; display: inline-block; border-radius: 8px; margin-bottom: 20px; }
        .token { font-family: monospace; font-size: 0.9em; color: #555; }
        .timer { font-size: 2.5rem; font-weight: 700; color: var(--danger); margin-top: 15px; margin-bottom: 20px; }
        .btn-back { background: #6c757d; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; margin-top: 20px; display: inline-block; }
        .btn-end { background: var(--danger); color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; display: block; width: 100%; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Presensi Aktif Sekarang</h2>
        <p style="margin-bottom: 5px;">Sesi berakhir pada **{{ $expiryTime->format('H:i:s') }} WITA**</p>
        
        <div class="timer" id="countdown">10:00</div>

        <div class="qr-container">
            {!! QrCode::size(300)->generate($qrData); !!}
        </div>
        
        <p style="font-size: 0.9rem; color: #64748b;">Token rahasia: <span class="token">{{ $qrData }}</span></p>

        <form method="POST" action="{{ route('qr.end') }}">
            @csrf
            <button type="submit" class="btn-end">
                <i class="fa-solid fa-power-off"></i> Akhiri Sesi (Manual)
            </button>
        </form>
        
        <a href="{{ route('dashboard.guru') }}" class="btn-back">← Kembali ke Dashboard</a>
    </div>

    <script>
        const expiryTime = {{ $expiryMillis }}; // Waktu kedaluwarsa dari PHP (dalam milidetik)
        const countdownElement = document.getElementById('countdown');
        
        function updateCountdown() {
            const now = new Date().getTime();
            const distance = expiryTime - now;

            if (distance < 0) {
                // Waktu habis, redirect untuk mengakhiri sesi di backend
                countdownElement.innerHTML = "Waktu Habis!";
                
                // Secara otomatis memicu form POST untuk mengakhiri sesi
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route('qr.end') }}';
                
                // Tambahkan token CSRF
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';

                form.appendChild(csrfInput);
                document.body.appendChild(form);
                form.submit();

                clearInterval(timerInterval);
                return;
            }

            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            countdownElement.innerHTML = 
                minutes.toString().padStart(2, '0') + ":" + seconds.toString().padStart(2, '0');
        }

        // Jalankan update segera dan kemudian setiap detik
        updateCountdown();
        const timerInterval = setInterval(updateCountdown, 1000);
    </script>
</body>
</html>