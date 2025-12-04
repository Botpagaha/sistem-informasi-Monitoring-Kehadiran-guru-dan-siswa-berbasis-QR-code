<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa; // <--- PASTIKAN INI SESUAI NAMA MODEL ANDA

class SiswaController extends Controller
{
    public function index()
    {
        // Ambil semua data dari tabel siswa
        $data_siswa = Siswa::all(); 

        // Kirim data ke View (yang akan kita buat di langkah 3)
        return view('siswa.index', compact('data_siswa'));
    }
}