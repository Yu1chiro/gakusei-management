<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_siswa',
        'nilai_kanji_goi',
        'nilai_bunpou',
        'nilai_choukai',
        'nilai_kaiwa',
        'nilai_tugas',
        'is_chuukan_active',
        'nilai_chuukan',
        'is_kimatsu_active',
        'nilai_kimatsu',
        'nama_instruktur',
        'note_siswa',
    ];

    // Casting boolean untuk toggle Filament
    protected $casts = [
        'is_chuukan_active' => 'boolean',
        'is_kimatsu_active' => 'boolean',
    ];

    // Server-side calculation
    public function getRataRataAttribute()
    {
        // Kumpulkan nilai harian base
        $nilai = [
            $this->nilai_kanji_goi,
            $this->nilai_bunpou,
            $this->nilai_choukai,
            $this->nilai_kaiwa,
            $this->nilai_tugas
        ];

        // Masukkan nilai ujian JIKA toggle-nya diaktifkan
        if ($this->is_chuukan_active) {
            $nilai[] = $this->nilai_chuukan;
        }
        if ($this->is_kimatsu_active) {
            $nilai[] = $this->nilai_kimatsu;
        }

        // Filter hanya nilai yang benar-benar diisi (tidak null)
        $nilaiTerisi = array_filter($nilai, function($val) {
            return !is_null($val);
        });

        $jumlahMapel = count($nilaiTerisi);

        if ($jumlahMapel === 0) {
            return 0;
        }

        return array_sum($nilaiTerisi) / $jumlahMapel;
    }
}