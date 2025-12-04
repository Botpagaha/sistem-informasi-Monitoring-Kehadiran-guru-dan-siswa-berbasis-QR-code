<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Dashboard Siswa | E-Learning</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <style>
        :root {
            --primary: #6366f1; --primary-dark: #4f46e5;
            --dark: #1e293b; --light: #f1f5f9; --text-grey: #64748b;
            --danger: #ef4444; --success: #10b981; --warning: #f59e0b; --info: #0ea5e9;
            --sidebar-width: 260px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--light); display: flex; min-height: 100vh; }

        /* --- SIDEBAR --- */
        .sidebar { width: var(--sidebar-width); background: var(--dark); color: #fff; padding: 25px; position: fixed; height: 100%; z-index: 100; }
        .brand { font-size: 1.5rem; font-weight: 700; color: var(--primary); margin-bottom: 40px; display: flex; align-items: center; gap: 10px; }
        .menu-item { display: flex; align-items: center; gap: 15px; padding: 12px 15px; color: #cbd5e1; text-decoration: none; border-radius: 10px; margin-bottom: 8px; transition: 0.3s; font-size: 0.95rem; cursor: pointer; }
        .menu-item:hover, .menu-item.active { background: var(--primary); color: #fff; }
        .btn-logout { background: #ef4444; color: white; width: 100%; border: none; margin-top: auto; justify-content: center; }
        
        /* --- MAIN CONTENT --- */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .user-profile { display: flex; align-items: center; gap: 15px; }
        .avatar { width: 45px; height: 45px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }

        /* --- GRID SYSTEM --- */
        .dashboard-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
        .card { background: white; border-radius: 16px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); margin-bottom: 25px; }

        /* --- STATS CARD --- */
        .stats-row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 25px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .stat-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .stat-info h3 { font-size: 1.5rem; font-weight: 700; color: var(--dark); margin: 0; }
        .stat-info p { font-size: 0.8rem; color: var(--text-grey); margin: 0; }

        /* --- TABS --- */
        .tabs-header { display: flex; gap: 20px; border-bottom: 2px solid #e2e8f0; margin-bottom: 20px; }
        .tab-btn { background: none; border: none; padding-bottom: 10px; font-weight: 600; color: var(--text-grey); cursor: pointer; border-bottom: 3px solid transparent; transition: 0.3s; }
        .tab-btn.active { color: var(--primary); border-bottom-color: var(--primary); }
        .tab-content { display: none; animation: fadeIn 0.3s; }
        .tab-content.active { display: block; }

        /* Task Item Styles */
        .task-item { display: flex; justify-content: space-between; align-items: center; padding: 15px; border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 15px; transition: 0.2s; }
        .task-item:hover { border-color: var(--primary); background: #f8fafc; }
        .task-left { display: flex; gap: 15px; align-items: center; }
        .task-icon { background: #fee2e2; color: var(--danger); width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .btn-upload { background: var(--dark); color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-size: 0.8rem; }
        .btn-upload:hover { background: var(--primary); }

        /* Grades Table */
        .grades-table { width: 100%; border-collapse: collapse; }
        .grades-table th { text-align: left; color: var(--text-grey); padding: 10px; border-bottom: 2px solid #f1f5f9; }
        .grades-table td { padding: 15px 10px; border-bottom: 1px solid #f1f5f9; font-weight: 600; color: var(--dark); }
        .grade-badge { background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; }

        /* --- QR CARD --- */
        .qr-card { text-align: center; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white; }
        .btn-scan { background: white; color: var(--primary); border: none; padding: 12px 25px; border-radius: 50px; font-weight: 700; cursor: pointer; width: 100%; margin-top: 15px; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.2s; }
        .btn-scan:hover { background: #e0e7ff; }

        /* --- REALTIME CALENDAR STYLE --- */
        .calendar-mini { margin-top: 25px; position: relative; overflow: hidden; }
        .cal-header { 
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 15px; font-weight: 700; color: var(--dark);
        }
        .realtime-clock {
            font-size: 0.85rem; color: var(--primary); background: #e0e7ff;
            padding: 4px 10px; border-radius: 20px; font-weight: 600;
        }
        .cal-grid { 
            display: grid; grid-template-columns: repeat(7, 1fr); 
            gap: 8px; text-align: center; font-size: 0.9rem; 
        }
        .cal-day-name { font-size: 0.75rem; color: var(--text-grey); font-weight: 600; margin-bottom: 5px; }
        .cal-date { 
            padding: 8px 0; border-radius: 8px; color: var(--dark); cursor: default; transition: 0.2s;
        }
        .cal-date:hover { background: #f1f5f9; }
        .cal-date.today { 
            background: var(--primary); color: white; font-weight: bold; 
            box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);
        }
        .cal-date.empty { background: transparent; pointer-events: none; }

        /* --- MODALS --- */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 999; align-items: center; justify-content: center; }
        .modal-box { background: white; width: 90%; max-width: 500px; padding: 25px; border-radius: 15px; position: relative; text-align: center; }
        .btn-close { position: absolute; top: 15px; right: 20px; background: none; border: none; font-size: 1.5rem; cursor: pointer; }
        #reader { width: 100%; border-radius: 10px; overflow: hidden; background: black; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="brand"><i class="fa-solid fa-graduation-cap"></i> E-Learning</div>
        
        <a href="{{ route('dashboard') }}" class="menu-item active">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>
        <a href="{{ route('materi') }}" class="menu-item">
            <i class="fa-solid fa-book"></i> Materi Pelajaran
        </a>
        
        <a href="{{ route('absensi') }}" class="menu-item">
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
                <h2>Halo, {{ Auth::user()->name }}! 👋</h2>
                <p style="color: var(--text-grey);">Semangat belajar hari ini!</p>
            </div>
            <div class="user-profile"><div class="avatar">{{ substr(Auth::user()->name, 0, 1) }}</div></div>
        </header>

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon" style="background: #dcfce7; color: #166534;"><i class="fa-solid fa-check"></i></div>
                <div class="stat-info"><h3>{{ $totalHadir ?? 0 }}</h3><p>Hadir</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #ffedd5; color: #9a3412;"><i class="fa-solid fa-envelope-open-text"></i></div>
                <div class="stat-info"><h3>{{ $totalIzin ?? 0 }}</h3><p>Izin</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #fee2e2; color: #991b1b;"><i class="fa-solid fa-xmark"></i></div>
                <div class="stat-info"><h3>{{ $totalAlpha ?? 0 }}</h3><p>Alpha</p></div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="left-column">
                <div class="card">
                    <div class="tabs-header">
                        <button class="tab-btn active" onclick="switchTab('tugas')">Tugas Minggu Ini</button>
                        <button class="tab-btn" onclick="switchTab('nilai')">Riwayat Nilai</button>
                    </div>

                    <div id="tab-tugas" class="tab-content active">
                        
                        <div class="task-item">
                            <div class="task-left">
                                <div class="task-icon"><i class="fa-solid fa-calculator"></i></div>
                                <div>
                                    <h4 style="margin: 0;">PR Matematika Aljabar</h4>
                                    <small style="color: var(--danger);">Deadline: Besok, 23:59</small>
                                </div>
                            </div>
                            <button class="btn-upload" onclick="openUploadModal('PR Matematika')"><i class="fa-solid fa-upload"></i> Upload</button>
                        </div>

                        <div class="task-item">
                            <div class="task-left">
                                <div class="task-icon" style="background: #e0e7ff; color: var(--primary);"><i class="fa-solid fa-flask"></i></div>
                                <div>
                                    <h4 style="margin: 0;">Laporan Praktikum Kimia</h4>
                                    <small style="color: var(--warning);">Deadline: Jumat, 12:00</small>
                                </div>
                            </div>
                            <button class="btn-upload" onclick="openUploadModal('Laporan Kimia')"><i class="fa-solid fa-upload"></i> Upload</button>
                        </div>

                        <div class="task-item">
                            <div class="task-left">
                                <div class="task-icon" style="background: #f3e8ff; color: #9333ea;"><i class="fa-solid fa-video"></i></div>
                                <div>
                                    <h4 style="margin: 0;">Video Perkenalan (Speaking)</h4>
                                    <small style="color: var(--info);">Deadline: Senin Depan, 08:00</small>
                                </div>
                            </div>
                            <button class="btn-upload" onclick="openUploadModal('Video Bahasa Inggris')"><i class="fa-solid fa-upload"></i> Upload</button>
                        </div>

                        <div class="task-item">
                            <div class="task-left">
                                <div class="task-icon" style="background: #ecfccb; color: #65a30d;"><i class="fa-solid fa-leaf"></i></div>
                                <div>
                                    <h4 style="margin: 0;">Gambar Struktur Sel</h4>
                                    <small style="color: var(--text-grey);">Deadline: Rabu Depan</small>
                                </div>
                            </div>
                            <button class="btn-upload" onclick="openUploadModal('Tugas Biologi')"><i class="fa-solid fa-upload"></i> Upload</button>
                        </div>

                    </div>

                    <div id="tab-nilai" class="tab-content">
                        <table class="grades-table">
                            <thead><tr><th>Mata Pelajaran</th><th>Materi</th><th>Nilai</th></tr></thead>
                            <tbody>
                                <tr><td>Bahasa Indonesia</td><td>Puisi Baru</td><td><span class="grade-badge">90 (A)</span></td></tr>
                                <tr><td>Sejarah</td><td>Perang Dunia II</td><td><span class="grade-badge">85 (B+)</span></td></tr>
                                <tr><td>Fisika</td><td>Hukum Newton</td><td><span class="grade-badge">78 (B)</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="right-column">
                <div class="card qr-card">
                    <i class="fa-solid fa-qrcode" style="font-size: 3rem; margin-bottom: 15px;"></i>
                    <h3>Absensi Kelas</h3>
                    <p style="font-size: 0.9rem;">Scan QR Guru</p>
                    <button class="btn-scan" onclick="startScanner()"><i class="fa-solid fa-camera"></i> Scan</button>
                </div>

                <div class="card calendar-mini">
                    <div class="cal-header">
                        <span id="monthYear">...</span>
                        <span id="clock" class="realtime-clock">00:00:00</span>
                    </div>
                    <div class="cal-grid" id="calendarGrid">
                        </div>
                </div>
            </div>
        </div>
    </main>

    <div id="scanner-modal" class="modal">
        <div class="modal-box">
            <button class="btn-close" onclick="stopScanner()">&times;</button>
            <h3>Arahkan ke QR Code</h3>
            <div id="reader"></div>
        </div>
    </div>

    <div id="upload-modal" class="modal">
        <div class="modal-box" style="text-align: left;">
            <button class="btn-close" onclick="closeUploadModal()">&times;</button>
            <h3 id="upload-title" style="margin-bottom: 20px;">Upload Tugas</h3>
            <div style="border: 2px dashed #cbd5e1; padding: 40px; text-align: center; border-radius: 10px; cursor: pointer; background: #f8fafc;">
                <i class="fa-solid fa-cloud-arrow-up" style="font-size: 2rem; color: var(--primary);"></i>
                <p style="margin-top: 10px; color: var(--text-grey);">Klik untuk pilih file PDF / Word</p>
            </div>
            <button class="btn-scan" style="width: 100%; margin-top: 20px; background: var(--dark);" onclick="alert('File berhasil diupload!')">Kirim Tugas</button>
        </div>
    </div>

    <script>
        // --- CALENDAR LOGIC ---
        function initCalendar() {
            const date = new Date();
            const currentMonth = date.getMonth();
            const currentYear = date.getFullYear();
            const today = date.getDate();
            const monthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
            document.getElementById('monthYear').innerText = `${monthNames[currentMonth]} ${currentYear}`;
            
            const grid = document.getElementById('calendarGrid');
            grid.innerHTML = "";
            const days = ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"];
            days.forEach(day => grid.innerHTML += `<div class="cal-day-name">${day}</div>`);
            
            let firstDay = new Date(currentYear, currentMonth, 1).getDay();
            if (firstDay === 0) firstDay = 7; 
            const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
            
            for (let i = 1; i < firstDay; i++) grid.innerHTML += `<div class="cal-date empty"></div>`;
            for (let i = 1; i <= daysInMonth; i++) {
                let className = "cal-date";
                if (i === today) className += " today";
                grid.innerHTML += `<div class="${className}">${i}</div>`;
            }
        }

        // --- CLOCK LOGIC ---
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').innerText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
        initCalendar();
        setInterval(updateClock, 1000);
        updateClock();

        // --- TABS LOGIC ---
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            document.getElementById('tab-' + tabName).classList.add('active');
            if(tabName === 'tugas') document.querySelector('.tab-btn:nth-child(1)').classList.add('active');
            else document.querySelector('.tab-btn:nth-child(2)').classList.add('active');
        }

        // --- UPLOAD LOGIC ---
        function openUploadModal(taskName) {
            document.getElementById('upload-title').innerText = "Upload: " + taskName;
            document.getElementById('upload-modal').style.display = 'flex';
        }
        function closeUploadModal() { document.getElementById('upload-modal').style.display = 'none'; }

        // --- SCANNER LOGIC ---
        let html5QrcodeScanner;
        function startScanner() {
            document.getElementById('scanner-modal').style.display = 'flex';
            html5QrcodeScanner = new Html5Qrcode("reader");
            const config = { fps: 10, qrbox: { width: 250, height: 250 } };
            html5QrcodeScanner.start({ facingMode: "environment" }, config, onScanSuccess, onScanFailure)
            .catch(err => alert("Gagal buka kamera: " + err));
        }
        function stopScanner() {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.stop().then(() => {
                    document.getElementById('scanner-modal').style.display = 'none';
                    html5QrcodeScanner.clear();
                });
            } else { document.getElementById('scanner-modal').style.display = 'none'; }
        }
        function onScanSuccess(decodedText) {
            html5QrcodeScanner.stop();
            document.getElementById('scanner-modal').style.display = 'none';
            kirimAbsensi(decodedText);
        }
        function onScanFailure(error) {}
        function kirimAbsensi(isiQRCode) {
            fetch('{{ route('absen.scan') }}', { // Menggunakan route helper di sini juga lebih aman
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                body: JSON.stringify({ qr_code: isiQRCode })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') { 
                    alert("✅ " + data.message); 
                    location.reload(); 
                }
                else { 
                    alert("❌ " + data.message); 
                }
            })
            .catch(err => alert("Error koneksi"));
        }
    </script>
</body>
</html>