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
        Schema::table('tugas', function (Blueprint $table) {
            // Menambahkan kolom status_penilaian
            $table->string('status_penilaian')->default('Belum Dinilai')->after('deadline'); 
        });
        
        // PASTIKAN JUGA TABEL NILAIS SUDAH ADA (Jika belum pernah sukses migrate)
        // KODE INI BERSIFAT OPSIONAL, HANYA JIKA MIGRATION NILAIS BELUM PERNAH JALAN
        if (!Schema::hasTable('nilais')) {
            Schema::create('nilais', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // ID Siswa
                $table->integer('nilai')->nullable();
                $table->foreignId('guru_id')->nullable()->constrained('users')->onDelete('set null'); // ID Guru
                $table->unique(['tugas_id', 'user_id']); 
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            // Menghapus kolom status_penilaian
            $table->dropColumn('status_penilaian');
        });
        
        // HANYA JIKA DIBUAT DI UP():
        // Schema::dropIfExists('nilais'); 
    }
};