<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Guru | E-Learning</title>
    <style>
        /* ... (Semua style sebelumnya) ... */
        /* Pastikan style ini ada di file Anda */
        .crud-button { text-decoration: none; color: white; background: var(--primary); padding: 5px 15px; border-radius: 5px; font-size: 0.9rem; transition: 0.2s; cursor: pointer; }
        .crud-button:hover { background: var(--primary-dark); }
        /* ... (lanjutan style) ... */
    </style>
</head>
<body>

    <nav class="sidebar">...</nav>
    <main class="main-content">
        <header class="header">...</header>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="stats-row">
            </div>

        <div class="dashboard-grid">
            
            <div class="left-column">
                
                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h3 style="color: var(--dark); margin: 0;">Tugas yang Perlu Dinilai</h3>
                        {{-- TOMBOL TAMBAH TUGAS BARU (MEMANGGIL MODAL) --}}
                        <button onclick="openModal('createTaskModal')" class="crud-button" style="border: none;">
                            <i class="fa-solid fa-plus"></i> Tambah Tugas
                        </button>
                    </div>
                    
                    {{-- Tugas Baru (Simulasi Hasil Input) --}}
                    <div class="task-item">
                        <span>Proyek Akhir Fisika (Kelas X C)</span>
                        <small style="color: var(--info);">Deadline: 3 Hari Lagi</small>
                    </div>
                    
                    <div class="task-item">
                        <span>Laporan Biologi (Kelas X A)</span>
                        <a href="#" class="btn-qr" style="width: auto; padding: 5px 10px; font-size: 0.9rem; margin: 0; background: #e0e7ff; color: var(--info);">Nilai (12)</a>
                    </div>
                    <div class="task-item">
                        <span>Quiz Sejarah (Kelas X B)</span>
                        <a href="#" class="btn-qr" style="width: auto; padding: 5px 10px; font-size: 0.9rem; margin: 0; background: #e0e7ff; color: var(--info);">Nilai (9)</a>
                    </div>
                    <div class="task-item" style="border-bottom: none;">
                        <span>Tugas Bahasa Inggris (Kelas X A)</span>
                        <small style="color: var(--danger);">Deadline: Hari Ini</small>
                    </div>
                </div>
                
                <div class="card">
                    </div>
            </div>

            <div class="right-column">...</div>
        </div>

    </main>

    <div id="createTaskModal" class="modal" onclick="closeModal('createTaskModal', event)">
        <div class="modal-content">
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
                
                <button type="submit" class="btn-qr" style="background: var(--primary); color: white; margin-top: 10px;">
                    <i class="fa-solid fa-save"></i> Simpan Tugas
                </button>
            </form>
        </div>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId, event) {
            const modal = document.getElementById(modalId);
            // Tutup hanya jika tombol close diklik atau klik di luar modal (bukan di dalam modal-content)
            if (event.target === modal || event.target.className === 'close-btn') {
                 modal.style.display = 'none';
            }
        }
    </script>
</main>
</body>
</html>