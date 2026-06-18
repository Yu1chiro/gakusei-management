<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Laporan Harian - {{ $student->nama_siswa }}</title>
    <style>
        body {
            font-family: sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #2d3748;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .table th {
            background-color: #f8f9fa;
        }

        .total {
            font-weight: bold;
            background-color: #f1f5f9;
        }

        .note-box {
            border: 1px dashed #cbd5e1;
            padding: 15px;
            min-height: 80px;
            background-color: #f8fafc;
            border-radius: 8px;
        }

        .signature-container {
            margin-top: 40px;
            width: 100%;
            display: table;
        }

        .signature-box {
            display: table-cell;
            text-align: right;
            width: 50%;
            padding-right: 20px;
        }

        .signature-line {
            margin-top: 60px;
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="header">

        <h2>Laporan Evaluasi Siswa - LPK Fuji Academy</h2>
        <p>Nama Siswa: <strong>{{ $student->nama_siswa }}</strong></p>
        <p>Tanggal Laporan: {{ \Carbon\Carbon::parse($student->created_at)->translatedFormat('d F Y') }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 70%;">Kompetensi / Mata Pelajaran</th>
                <th style="width: 30%;">Nilai Siswa</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Kanji / Goi </td>
                <td>{{ $student->nilai_kanji_goi ?? '-' }}</td>
            </tr>
            <tr>
                <td>Bunpou </td>
                <td>{{ $student->nilai_bunpou ?? '-' }}</td>
            </tr>
            <tr>
                <td>Choukai </td>
                <td>{{ $student->nilai_choukai ?? '-' }}</td>
            </tr>
            <tr>
                <td>Kaiwa </td>
                <td>{{ $student->nilai_kaiwa ?? '-' }}</td>
            </tr>
            <tr>
                <td>Nilai Tugas</td>
                <td>{{ $student->nilai_tugas ?? '-' }}</td>
            </tr>

            @if ($student->is_chuukan_active)
                <tr style="background-color: #fefce8;">
                    <td><strong>Chuukan Tesuto - UTS</strong></td>
                    <td><strong>{{ $student->nilai_chuukan ?? '-' }}</strong></td>
                </tr>
            @endif

            @if ($student->is_kimatsu_active)
                <tr style="background-color: #f0fdf4;">
                    <td><strong>Kimatsu Shiken - UAS</strong></td>
                    <td><strong>{{ $student->nilai_kimatsu ?? '-' }}</strong></td>
                </tr>
            @endif

            <tr class="total">
                <td>Rata-rata Keseluruhan</td>
                <td>{{ number_format($student->rata_rata, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <h3>Catatan Instruktur:</h3>
    <div class="note-box">
        {!! $student->note_siswa ?? '<em>Tidak ada catatan khusus untuk evaluasi ini.</em>' !!}
    </div>

    <div class="signature-container">
        <div style="display: table-cell; width: 50%;"></div>
        <div class="signature-box">
            <p>Singaraja, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p>Instruktur Bahasa Jepang</p>
            <div class="signature-line">
                {{ $student->nama_instruktur ?? '_______________________' }}
            </div>
        </div>
    </div>
</body>

</html>
