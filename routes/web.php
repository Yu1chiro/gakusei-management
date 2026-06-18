<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Controllers\StudentReportController;

Route::get('/', function (Request $request) {
    $search = $request->input('search');
    $students = collect(); // Koleksi kosong secara default

    if ($search) {
        // Menggunakan ILIKE khusus PostgreSQL agar pencarian tidak sensitif huruf besar/kecil
        $students = Student::where('nama_siswa', 'ILIKE', '%' . $search . '%')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    return view('welcome', compact('students', 'search'));
});

// Route PDF
Route::get('/student/{student}/pdf', [StudentReportController::class, 'downloadPdf'])->name('student.pdf');