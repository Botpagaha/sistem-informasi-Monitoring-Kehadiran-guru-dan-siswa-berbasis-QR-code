<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Monitoring Presensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            min-height: 100vh;
            background-color: #343a40; /* Warna sidebar gelap */
            color: white;
            transition: all 0.3s;
        }
        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            border-left: 3px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #495057;
            color: white;
            border-left-color: #28a745; /* Aksen hijau saat aktif */
        }
        .card-stat { 
            border: none; 
            border-radius: 10px; 
            color: white; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        /* Responsif untuk layar kecil */
        @media (max-width: 768px) {
            .sidebar { display: none; } 
        }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar p-3" style="width: 280px; flex-shrink: 0;">
        <h4 class="text-white mb-4 text-center py-2 border-bottom border-secondary">
            <i class="fas fa-school"></i> Admin Panel
        </h4>
        
        <ul class="list-unstyled">
            <small class="text-uppercase text-muted ms-3" style="font-size: 0.75rem;">Utama</small>
            <li><a href="#" class="active"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
            
            <small class="text-uppercase text-muted ms-3 mt-3 d-block" style="font-size: 0.75rem;">Master Data</small>
            <li>
                <a href="{{ route('siswa.index') }}" class="{{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                    <i class="fas fa-users me-2"></i> Kelola Siswa
                </a>
            </li>
            <li><a href="#"><i class="fas fa-chalkboard-teacher me-2"></i> Kelola Guru</a></li>
            <li><a href="#"><i class="fas fa-building me-2"></i> Data Kelas</a></li>
            
            <small class="text-uppercase text-muted ms-3 mt-3 d-block" style="font-size: 0.75rem;">Monitoring</small>
            <li><a href="#"><i class="fas fa-qrcode me-2"></i> Scan Presensi</a></li>
            <li><a href="#"><i class="fas fa-file-alt me-2"></i> Laporan Kehadiran</a></li>
            
            <hr class="border-secondary mt-4">
            <li><a href="#" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
        </ul>
    </div>

    <div class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark">Dashboard Monitoring</h2>
                <p class="text-muted mb-0">Selamat datang, Admin!</p>
            </div>
            <div class="bg-white px-3 py-2 rounded shadow-sm text-primary fw-bold">
                <i class="far fa-clock me-2"></i> <span id="realtime-clock">Loading...</span>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card card-stat bg-primary p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 text-white-50">Total Siswa</p>
                            <h3 class="fw-bold mb-0">1,250</h3>
                        </div>
                        <i class="fas fa-user-graduate fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat bg-info p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 text-white-50">Total Guru</p>
                            <h3 class="fw-bold mb-0">85</h3>
                        </div>
                        <i class="fas fa-chalkboard-teacher fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat bg-success p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 text-white-50">Hadir Hari Ini</p>
                            <h3 class="fw-bold mb-0">1,100</h3>
                            <small class="text-white-50" style="font-size: 12px;">88% Kehadiran</small>
                        </div>
                        <i class="fas fa-check-circle fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat bg-warning p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-dark">
                            <p class="mb-1 text-dark-50">Terlambat</p>
                            <h3 class="fw-bold mb-0">15</h3>
                            <small class="text-dark-50" style="font-size: 12px;">Perlu Konfirmasi</small>
                        </div>
                        <i class="fas fa-exclamation-triangle fa-3x opacity-25 text-dark"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark fw-bold"><i class="fas fa-history me-2 text-primary"></i> Aktivitas Scan Terbaru</h5>
                <button class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="fas fa-sync-alt me-1"></i> Refresh
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Waktu</th>
                                <th>Nama Lengkap</th>
                                <th>Status</th>
                                <th>Kelas/Jabatan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4 fw-bold text-dark">07:15:22</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 35px; height: 35px;">
                                            <i class="fas fa-user text-secondary"></i>
                                        </div>
                                        <div>
                                            <strong>Ahmad Fulan</strong>
                                            <div class="small text-muted">NIS: 123456</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-success rounded-pill px-3">Tepat Waktu</span></td>
                                <td>XII IPA 1</td>
                                <td class="text-muted"><i class="fas fa-qrcode text-success me-1"></i> QR Scan</td>
                            </tr>
                            
                            <tr>
                                <td class="ps-4 fw-bold text-dark">07:16:05</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 35px; height: 35px;">
                                            <i class="fas fa-user text-secondary"></i>
                                        </div>
                                        <div>
                                            <strong>Budi Santoso</strong>
                                            <div class="small text-muted">NIS: 123457</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-warning text-dark rounded-pill px-3">Terlambat</span></td>
                                <td>XI IPS 2</td>
                                <td class="text-muted"><i class="fas fa-qrcode text-success me-1"></i> QR Scan</td>
                            </tr>

                             <tr>
                                <td class="ps-4 fw-bold text-dark">07:20:00</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 35px; height: 35px;">
                                            <i class="fas fa-chalkboard-teacher text-info"></i>
                                        </div>
                                        <div>
                                            <strong>Ibu Siti Aminah</strong>
                                            <div class="small text-muted">Guru Fisika</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-primary rounded-pill px-3">Hadir (Guru)</span></td>
                                <td>Staff Pengajar</td>
                                <td class="text-muted"><i class="fas fa-qrcode text-success me-1"></i> QR Scan</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white text-center py-3">
                <a href="#" class="text-decoration-none fw-bold">Lihat Semua Laporan &rarr;</a>
            </div>
        </div>

    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const options = { hour: '2-digit', minute: '2-digit', second: '2-digit' };
        document.getElementById('realtime-clock').innerText = now.toLocaleTimeString('id-ID', options) + " WITA";
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>