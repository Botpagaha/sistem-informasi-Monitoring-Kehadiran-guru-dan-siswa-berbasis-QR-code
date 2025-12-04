<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'tugas_id',
        'user_id',
        'file_path',
        'submitted_at',
        'grade',
        'status',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    // Relasi ke Tugas
    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }
    
    // Relasi ke Siswa
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}