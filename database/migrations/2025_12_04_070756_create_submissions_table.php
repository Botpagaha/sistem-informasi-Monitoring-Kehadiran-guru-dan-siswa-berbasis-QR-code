<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            
            // Foreign Key ke Tugas (Assignment) yang dikumpulkan
            $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
            
            // Foreign Key ke Siswa (User) yang mengumpulkan
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            $table->string('file_path')->nullable(); // Lokasi file yang diunggah siswa
            $table->timestamp('submitted_at')->useCurrent(); // Waktu pengumpulan
            
            $table->integer('grade')->nullable(); // Nilai yang diberikan Guru (0-100)
            $table->string('status')->default('submitted'); // Status: submitted, late, graded
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};