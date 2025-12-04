<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Tugas; // Harus ada!
use App\Models\User; // Harus ada!

class Nilai extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database. 
     * (Opsional, tapi direkomendasikan untuk kejelasan)
     */
    protected $table = 'nilais';

    /**
     * Field yang dapat diisi massal menggunakan updateOrCreate.
     */
    protected $fillable = [
        'tugas_id',
        'user_id', // ID Siswa
        'nilai',
        'guru_id', // ID Guru yang memberi nilai
    ];
    
    //---------------------------------------------------------
    // RELASI
    //---------------------------------------------------------

    /**
     * Relasi ke Model Tugas (many-to-one).
     */
    public function tugas()
    {
    return $this->belongsTo(Tugas::class, 'tugas_id'); 
    }
    /**
     * Relasi ke Model User (Siswa) (many-to-one).
     * Menggunakan foreign key 'user_id'.
     */
    public function siswa()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Model User (Guru) (many-to-one).
     * Menggunakan foreign key 'guru_id'.
     */
    public function guru()
    {
        // Asumsi guru_id merujuk ke tabel users
        return $this->belongsTo(User::class, 'guru_id');
    }
}