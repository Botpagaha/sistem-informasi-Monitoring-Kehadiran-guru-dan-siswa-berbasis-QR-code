<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';

    /**
     * Kolom yang dapat diisi secara massal (mass assignable).
     */
    protected $fillable = [
        'user_id',
        'hari',
        'mapel',
        'kelas',
        'waktu_mulai',
        'waktu_selesai',
        'ruangan',
    ];

    /**
     * Mendefinisikan relasi: Jadwal dimiliki oleh seorang User (Guru).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}