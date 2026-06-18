<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nama_siswa');
            
            // Nilai Harian & Tugas
            $table->integer('nilai_kanji_goi')->nullable();
            $table->integer('nilai_bunpou')->nullable();
            $table->integer('nilai_choukai')->nullable();
            $table->integer('nilai_kaiwa')->nullable();
            $table->integer('nilai_tugas')->nullable(); // Fitur Baru
            
            // Fitur Ujian dengan Toggle
            $table->boolean('is_chuukan_active')->default(false);
            $table->integer('nilai_chuukan')->nullable();
            
            $table->boolean('is_kimatsu_active')->default(false);
            $table->integer('nilai_kimatsu')->nullable();
            
            // Paraf & Catatan
            $table->string('nama_instruktur')->nullable(); // Fitur Baru
            $table->text('note_siswa')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};