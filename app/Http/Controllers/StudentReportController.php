<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class StudentReportController extends Controller
{
    public function downloadPdf(Student $student)
    {
        // Mengirim data siswa termasuk accessor rata-rata ke view PDF
        $pdf = Pdf::loadView('pdf.student-report', compact('student'));
        
        return $pdf->download('Laporan_Harian_' . str_replace(' ', '_', $student->nama_siswa) . '.pdf');
    }
}