<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas'; // Nama tabel di database

    /**
     * Kolom yang dapat diisi secara massal (mass assignable).
     * 'status_penilaian' ditambahkan untuk memungkinkan Controller mengubah status.
     */
    protected $fillable = [
        'user_id',
        'judul',
        'mapel',
        'deadline',
        'status_penilaian', // PERBAIKAN KRUSIAL SUDAH ADA
    ];

    /**
     * Mendefinisikan relasi: Tugas dimiliki oleh seorang User (Guru).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Mendefinisikan relasi ke nilai (submissions).
     */
    public function nilais()
    {
        // Asumsi relasi one-to-many ke Model Nilai
        return $this->hasMany(Nilai::class, 'tugas_id');
    }
}