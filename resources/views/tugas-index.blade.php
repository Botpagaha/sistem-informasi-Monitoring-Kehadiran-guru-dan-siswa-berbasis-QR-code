<!DOCTYPE html>
<html>
<head>
    <title>Nilai & Tugas | E-Learning</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- PERBAIKAN 1: Tambahkan CSRF Token untuk AJAX Laravel --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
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
        .card { background: white; border-radius: 16px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); margin-bottom: 25px; }
        h2 { color: var(--dark); }
        .crud-button { text-decoration: none; color: white; background: var(--primary); padding: 8px 15px; border-radius: 5px; font-size: 0.9rem; transition: 0.2s; cursor: pointer; border: none;}
        .crud-button:hover { background: var(--primary-dark); }
        .info-button { background: var(--info); }
        .info-button:hover { background: #0056b3; }
        .table-container { overflow-x: auto; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: var(--dark); color: white; font-weight: 600; text-transform: uppercase; font-size: 0.9rem; }
        tr:hover { background-color: #f8fafc; }
        .status-badge { padding: 4px 8px; border-radius: 5px; font-size: 0.8rem; font-weight: 600; }
        .status-belum { background: #fee2e2; color: #ef4444; }
        .status-selesai { background: #d1fae5; color: #059669; }
        .action-cell { display: flex; gap: 8px; }

        /* --- MODAL STYLE --- */
        .modal {
            display: none; position: fixed; z-index: 1000; 
            left: 0; top: 0; width: 100%; height: 100%; overflow: auto;
            background-color: rgba(0,0,0,0.6); justify-content: center; align-items: center;
        }
        .modal-content {
            background-color: #fefefe; padding: 30px; border-radius: 10px; 
            width: 90%; max-width: 700px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            position: relative;
        }
        .close-btn { color: #aaa; float: right; font-size: 28px; font-weight: bold; position: absolute; top: 10px; right: 20px; cursor: pointer; }
        .detail-item { margin-bottom: 15px; }
        .detail-item strong { display: block; color: var(--primary); font-size: 1.1em; }
        .detail-item span { color: var(--text-grey); font-size: 0.9em; }
        .nilai-input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; margin-top: 5px; }
        .nilai-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        /* --- STYLE KHUSUS MODAL TAMBAH TUGAS --- */
        .modal-content.form-modal { max-width: 500px; padding: 20px; }
        .form-group { margin-bottom: 15px; text-align: left; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: var(--dark); }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="brand"><i class="fa-solid fa-graduation-cap"></i> E-Learning</div>
        
        <a href="{{ route('dashboard.guru') }}" class="menu-item">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        
        <a href="{{ route('tugas.index') }}" class="menu-item active">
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
                <h2>Nilai & Tugas</h2>
                <p style="color: var(--text-grey);">Kelola daftar tugas dan pantau status penilaian.</p>
            </div>
            <div class="user-profile"><div class="avatar">{{ substr(Auth::user()->name ?? 'G', 0, 1) }}</div></div>
        </header>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="color: var(--dark); margin: 0;">Daftar Tugas Aktif</h3>
                
                {{-- PERBAIKAN: Tombol sekarang memanggil modal --}}
                <button class="crud-button" onclick="openModal('createTaskModal')">
                    <i class="fa-solid fa-plus"></i> Tambah Tugas Baru
                </button>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Judul Tugas</th>
                            <th>Mata Pelajaran</th>
                            <th>Deadline</th>
                            <th>Status Penilaian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Data Tugas DARI DB (Asumsi variabelnya adalah $listTugas) --}}
                        @forelse ($listTugas as $tugas)
                        <tr>
                            <td>
                                <strong>{{ $tugas->judul }}</strong> <br>
                                <small style="color: var(--info);">({{ $tugas->mapel }})</small>
                            </td>
                            <td>{{ $tugas->mapel }}</td>
                            <td>{{ \Carbon\Carbon::parse($tugas->deadline)->isoFormat('D MMM YYYY') }}</td>
                            
                            {{-- PERBAIKAN: Status diambil dari database --}}
                            <td>
                                @php
                                    $status = $tugas->status_penilaian ?? 'Belum Dinilai'; // Asumsi field di DB adalah status_penilaian
                                    $class = (strpos($status, 'Selesai') !== false) ? 'status-selesai' : 'status-belum';
                                @endphp
                                <span class="status-badge {{ $class }}">{{ $status }}</span>
                            </td>
                            
                            <td class="action-cell">
                                <a href="javascript:void(0)" onclick="openDetailModal('{{ $tugas->id }}', '{{ $tugas->judul }}', '{{ $tugas->mapel }}')" class="crud-button info-button" style="padding: 5px 10px;">
                                    @if (strpos($status, 'Selesai') !== false)
                                        Lihat Nilai
                                    @else
                                        Detail & Nilai
                                    @endif
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748b;">Anda belum memiliki tugas yang ditambahkan.</td>
                        </tr>
                        @endforelse
                        
                        {{-- Data Statis Tugas 3 (Untuk visualisasi status selesai) --}}
                        <tr>
                            <td>Esai Sejarah Kemerdekaan</td>
                            <td>Sejarah</td>
                            <td>01 November 2025</td>
                            <td><span class="status-badge status-selesai">Selesai Dinilai</span></td>
                            <td class="action-cell">
                                <a href="javascript:void(0)" onclick="openDetailModal('999', 'Esai Sejarah Kemerdekaan', 'Sejarah')" class="crud-button info-button" style="padding: 5px 10px;">Lihat Nilai</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    {{-- MODAL TAMBAH TUGAS BARU (Disalin dari Dashboard) --}}
    <div id="createTaskModal" class="modal" onclick="closeModal('createTaskModal', event)">
        <div class="modal-content form-modal">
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
                
                <button type="submit" class="crud-button" style="background: var(--primary); color: white; margin-top: 10px; width: 100%;">
                    <i class="fa-solid fa-save"></i> Simpan Tugas
                </button>
            </form>
        </div>
    </div>
    {{-- END: MODAL TAMBAH TUGAS BARU --}}

    {{-- MODAL DETAIL NILAI (Modal yang sudah ada) --}}
    <div id="detailModal" class="modal" onclick="closeModal('detailModal', event)">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal('detailModal', event)">&times;</span>
            <h3 style="margin-bottom: 10px; color: var(--dark);" id="modalTitle">Detail Tugas</h3>
            <p style="color: var(--text-grey); margin-bottom: 20px;">ID Tugas: <strong id="modalTaskId">N/A</strong> | Mapel: <strong id="modalTaskMapel">N/A</strong></p>

            <div class="detail-box">
                <p>Status Penilaian: <strong style="color: var(--danger);">BELUM LENGKAP</strong></p>
                <p>Deadline: <strong>XX XXX 2025</strong></p>
            </div>

            <h4 style="margin-top: 25px; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Daftar Siswa Pengumpul</h4>

            <div class="nilai-grid">
                {{-- Placeholder Siswa 1 --}}
                <div>
                    <label for="nilai_siswa_1">Budiono Siregar</label>
                    <input type="number" id="nilai_siswa_1" class="nilai-input" placeholder="Masukkan Nilai (0-100)" value="-1">
                </div>
                
                {{-- Placeholder Siswa 2 --}}
                <div>
                    <label for="nilai_siswa_2">Hanifah</label>
                    <input type="number" id="nilai_siswa_2" class="nilai-input" placeholder="Masukkan Nilai (0-100)" value="-1">
                </div>
            </div>
            
            <button class="btn-submit crud-button" onclick="simpanNilai()" style="background: var(--primary); margin-top: 30px;">
                <i class="fa-solid fa-save"></i> Simpan Nilai & Selesaikan
            </button>
        </div>
    </div>

    <script>
        // Fungsi untuk membuka modal DETAIL NILAI
        function openDetailModal(taskId, title, mapel) {
            document.getElementById('modalTitle').innerText = 'Nilai Tugas: ' + title;
            document.getElementById('modalTaskId').innerText = taskId;
            document.getElementById('modalTaskMapel').innerText = mapel;
            
            document.getElementById('nilai_siswa_1').value = "-1";
            document.getElementById('nilai_siswa_2').value = "-1";
            
            document.getElementById('detailModal').style.display = 'flex';
        }
        
        // Fungsi dasar modal (untuk Modal Tambah Tugas)
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId, event) {
            const modal = document.getElementById(modalId);
            // Hanya tutup jika yang diklik adalah area di luar modal-content atau tombol close
            if (event.target === modal || event.target.className === 'close-btn') {
                 modal.style.display = 'none';
            }
        }
        
        // FUNGSI SIMPAN NILAI (AJAX REAL-TIME DENGAN FETCH)
        async function simpanNilai() {
            const taskId = document.getElementById('modalTaskId').innerText;
            const nilaiSiswa1 = document.getElementById('nilai_siswa_1').value;
            const nilaiSiswa2 = document.getElementById('nilai_siswa_2').value;
            
            // 1. Validasi Input Nilai
            if (nilaiSiswa1 === "" || nilaiSiswa1 === "-1" || nilaiSiswa2 === "" || nilaiSiswa2 === "-1") {
                alert("⚠️ Mohon lengkapi semua nilai dengan angka yang valid (bukan -1) sebelum menyimpan.");
                return;
            }

            // Ambil CSRF Token dari meta tag
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            // Data yang akan dikirim ke server
            const dataNilai = { 
                tugas_id: taskId, 
                nilai: [
                    { siswa_id: 1, nilai: nilaiSiswa1 }, 
                    { siswa_id: 2, nilai: nilaiSiswa2 }  
                ]
            };

            // Menggunakan rute Laravel yang benar
            const endpoint = '{{ route("submissions.grade.store") }}'; 
            
            try {
                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken 
                    },
                    body: JSON.stringify(dataNilai)
                });

                const result = await response.json();

                if (response.ok) {
                    alert(`✅ ${result.message || 'Nilai berhasil disimpan dan status diperbarui!'}`);
                    
                    document.getElementById('detailModal').style.display = 'none';
                    
                    window.location.reload(); 

                } else {
                    alert(`❌ Gagal menyimpan nilai. Error: ${result.message || 'Terjadi kesalahan server.'}`);
                    console.error('Server Error:', result);
                }

            } catch (error) {
                alert("Terjadi kesalahan koneksi. Pastikan rute API sudah benar.");
                console.error('Network Error:', error);
            }
        }
    </script>
</body>
</html>