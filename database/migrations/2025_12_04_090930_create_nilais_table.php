<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            
            // Kolom Wajib untuk Relasi
            $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // ID Siswa
            
            // Kolom Nilai
            $table->integer('nilai')->nullable();
            
            // Kolom Opsional: Guru yang memberi nilai
            $table->foreignId('guru_id')->nullable()->constrained('users')->onDelete('set null'); 

            // Kolom Unik (PENTING): Setiap siswa hanya punya satu nilai per tugas.
            $table->unique(['tugas_id', 'user_id']); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};