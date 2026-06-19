<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Evaluasi - Pastel Nature</title>
    <link rel="icon" href="https://ik.imagekit.io/yuidev25/logo_uji.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus+Jakarta+Sans', sans-serif;
        }
    </style>
</head>

<body
    class="bg-[#F4F7F4] min-h-screen text-stone-800 antialiased pb-20 selection:bg-emerald-200 selection:text-emerald-900">

    <div class="flex flex-col items-center pt-16 sm:pt-24 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">

        <div class="text-center w-full max-w-2xl mx-auto mb-10 sm:mb-14">
            <img src="https://ik.imagekit.io/yuidev25/logo_uji.png" alt="Logo LPK Fuji Academy"
                class="inline-flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16  mb-4 sm:mb-6 shadow-sm">
            </img>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-emerald-950 mb-3">
                点数評価システム
            </h1>
            <p class="text-sm sm:text-base text-emerald-700/80 font-medium">
                Sistem Evaluasi Nilai Harian LPK Fuji Academy. <br class="hidden sm:inline"> Masukkan nama siswa untuk
                melihat riwayat evaluasi.
            </p>
        </div>

        <div class="w-full max-w-xl mx-auto mb-12 sm:mb-20">
            <form action="/" method="GET" class="relative flex items-center group">
                <div class="absolute left-5 text-emerald-300 group-focus-within:text-emerald-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ $search ?? '' }}" required autocomplete="off"
                    class="block w-full py-4 pl-14 pr-32 text-sm sm:text-base text-emerald-950 bg-white border border-emerald-100/80 rounded-full focus:outline-none focus:ring-4 focus:ring-emerald-100 focus:border-emerald-300 transition-all shadow-[0_4px_20px_rgb(16,185,129,0.05)] placeholder-emerald-300"
                    placeholder="Masukkan nama siswa...">
                <button type="submit"
                    class="absolute right-2 bg-emerald-200 hover:bg-emerald-300 text-emerald-900 font-semibold rounded-full px-6 py-2.5 text-sm transition-colors flex items-center justify-center shadow-sm">
                    Cari Data
                </button>
            </form>
        </div>

        <div class="w-full max-w-5xl mx-auto">
            @if (isset($search))
                @if ($students->count() > 0)
                    <div
                        class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-emerald-100 pb-4">
                        <h2 class="text-base sm:text-lg text-stone-500">
                            Riwayat evaluasi untuk <span class="font-bold text-emerald-900">"{{ $search }}"</span>
                        </h2>
                        <span
                            class="inline-flex items-center text-xs font-semibold bg-emerald-100 text-emerald-800 px-3 py-1.5 rounded-full">
                            {{ $students->count() }} Data Ditemukan
                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @foreach ($students as $student)
                            <div
                                class="bg-white rounded-3xl p-6 sm:p-8 border border-emerald-50 shadow-[0_8px_30px_rgb(20,83,45,0.04)] flex flex-col h-full hover:shadow-[0_8px_30px_rgb(20,83,45,0.08)] transition-shadow duration-300">

                                <div class="flex justify-between items-start mb-8 gap-4">
                                    <div class="flex-1">
                                        <h3 class="text-xl sm:text-2xl font-bold text-emerald-950 mb-1.5">
                                            {{ $student->nama_siswa }}</h3>
                                        <p class="text-xs text-stone-400 font-medium flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-emerald-400" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                            {{ \Carbon\Carbon::parse($student->created_at)->translatedFormat('d M Y, H:i') }}
                                            WITA
                                        </p>
                                    </div>
                                    <div
                                        class="flex flex-col items-center justify-center bg-emerald-50 rounded-2xl w-16 h-16 border border-emerald-100/50 shrink-0">
                                        <span
                                            class="text-[9px] font-bold text-emerald-600 uppercase tracking-wider mb-0.5">AVG</span>
                                        <span
                                            class="text-xl font-bold text-emerald-900">{{ number_format($student->rata_rata, 1) }}</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4 mb-8 mt-auto">
                                    <div class="bg-stone-50 rounded-2xl p-4 border border-stone-100/50">
                                        <div class="text-[11px] text-stone-500 font-semibold mb-1 tracking-wide">漢字・語彙
                                        </div>
                                        <div class="text-2xl font-bold text-emerald-950">
                                            {{ $student->nilai_kanji_goi ?? '-' }}<span
                                                class="text-sm font-medium text-stone-400 ml-0.5">{{ $student->nilai_kanji_goi ? '/10' : '' }}</span>
                                        </div>
                                    </div>
                                    <div class="bg-stone-50 rounded-2xl p-4 border border-stone-100/50">
                                        <div class="text-[11px] text-stone-500 font-semibold mb-1 tracking-wide">文法
                                        </div>
                                        <div class="text-2xl font-bold text-emerald-950">
                                            {{ $student->nilai_bunpou ?? '-' }}<span
                                                class="text-sm font-medium text-stone-400 ml-0.5">{{ $student->nilai_bunpou ? '/10' : '' }}</span>
                                        </div>
                                    </div>
                                    <div class="bg-stone-50 rounded-2xl p-4 border border-stone-100/50">
                                        <div class="text-[11px] text-stone-500 font-semibold mb-1 tracking-wide">聴解
                                        </div>
                                        <div class="text-2xl font-bold text-emerald-950">
                                            {{ $student->nilai_choukai ?? '-' }}<span
                                                class="text-sm font-medium text-stone-400 ml-0.5">{{ $student->nilai_choukai ? '/10' : '' }}</span>
                                        </div>
                                    </div>
                                    <div class="bg-stone-50 rounded-2xl p-4 border border-stone-100/50">
                                        <div class="text-[11px] text-stone-500 font-semibold mb-1 tracking-wide">会話
                                        </div>
                                        <div class="text-2xl font-bold text-emerald-950">
                                            {{ $student->nilai_kaiwa ?? '-' }}<span
                                                class="text-sm font-medium text-stone-400 ml-0.5">{{ $student->nilai_kaiwa ? '/10' : '' }}</span>
                                        </div>
                                    </div>
                                    <div class="bg-emerald-50/40 rounded-2xl p-4 border border-emerald-100/50">
                                        <div class="text-[11px] text-emerald-600 font-semibold mb-1 tracking-wide">課題
                                            (Tugas)
                                        </div>
                                        <div class="text-2xl font-bold text-emerald-950">
                                            {{ $student->nilai_tugas ?? '-' }}<span
                                                class="text-sm font-medium text-emerald-400/70 ml-0.5">{{ $student->nilai_tugas ? '/10' : '' }}</span>
                                        </div>
                                    </div>

                                    @if ($student->is_chuukan_active)
                                        <div class="bg-amber-50 rounded-2xl p-4 border border-amber-100/50">
                                            <div class="text-[11px] text-amber-600 font-semibold mb-1 tracking-wide">中間
                                                (UTS)</div>
                                            <div class="text-2xl font-bold text-amber-950">
                                                {{ $student->nilai_chuukan ?? '-' }}<span
                                                    class="text-sm font-medium text-amber-400/70 ml-0.5">{{ $student->nilai_chuukan ? '/10' : '' }}</span>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($student->is_kimatsu_active)
                                        <div class="bg-blue-50 rounded-2xl p-4 border border-blue-100/50">
                                            <div class="text-[11px] text-blue-600 font-semibold mb-1 tracking-wide">期末
                                                (UAS)</div>
                                            <div class="text-2xl font-bold text-blue-950">
                                                {{ $student->nilai_kimatsu ?? '-' }}<span
                                                    class="text-sm font-medium text-blue-400/70 ml-0.5">{{ $student->nilai_kimatsu ? '/10' : '' }}</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                @if ($student->note_siswa)
                                    <div class="mb-8 bg-emerald-50/50 border border-emerald-100/60 rounded-2xl p-4">
                                        <p
                                            class="text-[11px] font-bold text-emerald-800 mb-2 uppercase tracking-wider flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                            ノート (Catatan)
                                        </p>
                                        <div
                                            class="text-sm text-emerald-900/80 prose prose-sm max-w-none leading-relaxed">
                                            {!! $student->note_siswa !!}
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-auto">
                                    <a href="{{ route('student.pdf', $student->id) }}" target="_blank"
                                        class="w-full inline-flex justify-center items-center gap-2 text-sm font-semibold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/60 rounded-xl px-4 py-3.5 transition-colors">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        Download PDF
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div
                        class="bg-white rounded-3xl p-12 text-center border border-emerald-50 shadow-[0_8px_30px_rgb(20,83,45,0.03)] max-w-2xl mx-auto">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-50 mb-4">
                            <svg class="w-8 h-8 text-emerald-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-emerald-950 mb-2">Data Tidak Ditemukan</h3>
                        <p class="text-stone-500 text-sm max-w-sm mx-auto">
                            Tidak ada riwayat nilai untuk <span
                                class="font-semibold text-emerald-800">"{{ $search }}"</span>. Pastikan ejaan
                            nama sudah sesuai.
                        </p>
                    </div>
                @endif
            @endif
        </div>
    </div>
    {{-- navbar bottom --}}
    <div
        class="fixed bottom-0 left-0 z-50 w-full h-16 sm:h-20 bg-white/90 backdrop-blur-md border-t border-emerald-100 shadow-[0_-4px_20px_rgba(16,185,129,0.06)]">
        <div class="grid h-full max-w-lg grid-cols-3 mx-auto font-medium">

            <a href="/"
                class="inline-flex flex-col items-center justify-center px-5 hover:bg-emerald-50/50 transition-all duration-300 {{ request()->is('/') ? 'text-emerald-600' : 'text-stone-400 hover:text-emerald-500' }}">
                <svg class="w-6 h-6 sm:w-7 sm:h-7 mb-1 {{ request()->is('/') ? 'fill-emerald-100 stroke-emerald-600' : 'fill-none stroke-currentColor' }}"
                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                <span class="text-[10px] sm:text-xs font-bold tracking-wide">Beranda</span>
            </a>

            <a href="{{ route('leaderboard') }}"
                class="inline-flex flex-col items-center justify-center px-5 hover:bg-emerald-50/50 transition-all duration-300 {{ request()->routeIs('leaderboard') ? 'text-amber-600' : 'text-stone-400 hover:text-amber-500' }}">
                <svg class="w-6 h-6 sm:w-7 sm:h-7 mb-1 {{ request()->routeIs('leaderboard') ? 'fill-amber-100 stroke-amber-600' : 'fill-none stroke-currentColor' }}"
                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                    </path>
                </svg>
                <span class="text-[10px] sm:text-xs font-bold tracking-wide">Peringkat</span>
            </a>

            {{-- more navigation --}}
        </div>
    </div>
    {{-- copyright by - hera --}}
</body>

</html>
