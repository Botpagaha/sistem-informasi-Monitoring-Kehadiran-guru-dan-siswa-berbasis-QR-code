<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tugas; // Model Tugas Bilong (Asumsi)
use App\Models\Nilai; // Model untuk menyimpan Nilai Siswa (Asumsi)

class SubmissionController extends Controller
{
    /**
     * Menampilkan halaman Nilai & Tugas Guru (Index).
     * Route: GET /guru/tugas
     */
    public function indexTugas()
    {
        // PERBAIKAN: Menggunakan 'user_id' untuk mencari tugas yang dibuat oleh guru yang sedang login.
        $listTugas = Tugas::where('user_id', Auth::id()) 
                          ->orderBy('deadline', 'asc') // Mengambil semua tugas untuk halaman index
                          ->get();

        // Tampilkan view 'tugas-index'
        return view('tugas-index', compact('listTugas'));
    }

    //---------------------------------------------------------

    /**
     * Menangani permintaan AJAX POST untuk menyimpan nilai tugas.
     * Route: POST /submissions/grade
     */
    public function storeGrade(Request $request)
    {
        // 1. Ambil dan Validasi Data
        $data = $request->all();

        // Validasi input dari frontend
        $request->validate([
            'tugas_id' => 'required|integer|exists:tugas,id', 
            'nilai' => 'required|array',
            'nilai.*.siswa_id' => 'required|integer|exists:users,id', 
            'nilai.*.nilai' => 'required|numeric|min:0|max:100', 
        ]);

        $tugasId = $data['tugas_id'];
        
        try {
            
            // 2. Simpan atau Perbarui Nilai untuk Setiap Siswa
            foreach ($data['nilai'] as $item) {
                
                Nilai::updateOrCreate(
                    [
                        'tugas_id' => $tugasId,
                        'user_id' => $item['siswa_id'], 
                    ],
                    [
                        'nilai' => $item['nilai'],
                        // Tambahkan 'user_id' guru sebagai penanda jika perlu
                        'guru_id' => Auth::id() // Field ini mungkin perlu diubah jika struktur Nilai berbeda
                    ]
                );
            }
            
            // 3. UBAH STATUS TUGAS DI TABEL TUGAS
            Tugas::where('id', $tugasId)->update(['status_penilaian' => 'Selesai Dinilai']);


            // 4. Kirim respon sukses ke JavaScript
            return response()->json(['success' => true, 'message' => 'Nilai dan Status Tugas berhasil diperbarui!'], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan data ke database. Cek log server.', 'error' => $e->getMessage()], 500);
        }
    }
}