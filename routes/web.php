<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Controllers\StudentReportController;

Route::get('/', function (Request $request) {
    $search = $request->input('search');
    $students = collect(); 

    if ($search) {
        $students = Student::where('nama_siswa', 'ILIKE', '%' . $search . '%')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    return view('welcome', compact('students', 'search'));
});

// Route Baru untuk Leaderboard
Route::get('/leaderboard', function () {
    // Mengambil semua data siswa, lalu mengurutkannya berdasarkan accessor 'rata_rata' secara menurun (descending)
    // ->values() digunakan untuk mereset index array agar ranking berurutan dari 1, 2, 3, dst.
    // ->take(50) membatasi hanya top 50 yang ditampilkan agar halaman tidak berat.
    $leaderboards = Student::get()->sortByDesc('rata_rata')->values()->take(50);
    
    return view('leaderboard', compact('leaderboards'));
})->name('leaderboard');

// Route PDF
Route::get('/student/{student}/pdf', [StudentReportController::class, 'downloadPdf'])->name('student.pdf');