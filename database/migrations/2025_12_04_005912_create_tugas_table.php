<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi (membuat tabel Tugas).
     */
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            // Kolom ini menyimpan ID Guru yang membuat tugas (PENTING!)
            $table->foreignId('user_id') 
                  ->constrained('users') // Terhubung ke tabel 'users'
                  ->onDelete('cascade'); 
            
            $table->string('judul');
            $table->string('mapel');
            $table->date('deadline');
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Mengembalikan migrasi (menghapus tabel Tugas).
     */
    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};