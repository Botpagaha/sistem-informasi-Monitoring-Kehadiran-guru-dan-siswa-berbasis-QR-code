<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations (membuat tabel Jadwal).
     */
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            // Foreign Key untuk Guru yang mengatur jadwal
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');
                  
            $table->string('hari');
            $table->string('mapel');
            $table->string('kelas');
            $table->time('waktu_mulai'); // Menggunakan tipe data TIME
            $table->time('waktu_selesai');
            $table->string('ruangan')->nullable(); // Ruangan bersifat opsional
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};