<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard - LPK Fuji Academy</title>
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

    <div class="flex flex-col items-center pt-12 sm:pt-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">

        <div class="w-full mb-6 flex justify-start">
            <a href="/"
                class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-800 bg-white hover:bg-emerald-50 border border-emerald-100 rounded-full px-5 py-2.5 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Pencarian
            </a>
        </div>

        <div class="text-center w-full mb-10">
            <div
                class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-amber-100 text-amber-600 mb-4 shadow-sm border border-amber-200">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                    </path>
                </svg>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-emerald-950 mb-2">
                成績ランキング
            </h1>
            <p class="text-sm sm:text-base text-emerald-700/80 font-medium">
                Papan Peringkat Nilai Siswa (Top 50)
            </p>
        </div>

        <div
            class="w-full bg-white rounded-3xl p-4 sm:p-8 border border-emerald-50 shadow-[0_8px_30px_rgb(20,83,45,0.04)]">

            <div
                class="grid grid-cols-[auto_1fr_auto] gap-4 items-center mb-4 px-4 py-3 bg-stone-50 rounded-2xl border border-stone-100 font-bold text-stone-500 text-xs sm:text-sm uppercase tracking-wider">
                <div class="w-8 text-center">Rank</div>
                <div>Nama Siswa</div>
                <div class="text-right">Rata-Rata</div>
            </div>

            <div class="flex flex-col gap-3">
                @forelse ($leaderboards as $index => $student)
                    @php
                        // Menentukan gaya khusus untuk Top 3
                        $rank = $index + 1;
                        $bgClass = 'bg-white hover:bg-emerald-50/50';
                        $borderClass = 'border-stone-100';
                        $textRankClass = 'text-stone-400 font-semibold';

                        if ($rank === 1) {
                            $bgClass = 'bg-amber-50/50 hover:bg-amber-100/50';
                            $borderClass = 'border-amber-200';
                            $textRankClass = 'text-amber-600 font-black text-lg';
                        } elseif ($rank === 2) {
                            $bgClass = 'bg-stone-100/50 hover:bg-stone-200/50';
                            $borderClass = 'border-stone-300';
                            $textRankClass = 'text-stone-500 font-black text-lg';
                        } elseif ($rank === 3) {
                            $bgClass = 'bg-orange-50/50 hover:bg-orange-100/50';
                            $borderClass = 'border-orange-200';
                            $textRankClass = 'text-orange-700 font-black text-lg';
                        }
                    @endphp

                    <div
                        class="grid grid-cols-[auto_1fr_auto] gap-4 items-center px-4 py-3 sm:py-4 rounded-2xl border {{ $borderClass }} {{ $bgClass }} transition-colors duration-200">
                        <div class="w-8 text-center {{ $textRankClass }}">
                            @if ($rank === 1)
                                🥇
                            @elseif($rank === 2)
                                🥈
                            @elseif($rank === 3)
                                🥉
                            @else
                                #{{ $rank }}
                            @endif
                        </div>

                        <div class="flex flex-col">
                            <span
                                class="font-bold text-emerald-950 text-sm sm:text-base">{{ $student->nama_siswa }}</span>
                            <span class="text-xs text-stone-400 font-medium">Dievaluasi:
                                {{ \Carbon\Carbon::parse($student->created_at)->translatedFormat('d M Y') }}</span>
                        </div>

                        <div class="text-right flex items-center justify-end gap-2">
                            <div
                                class="bg-emerald-100/50 text-emerald-800 font-bold px-3 py-1.5 rounded-xl border border-emerald-200/50 text-sm sm:text-base">
                                {{ number_format($student->rata_rata, 1) }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-stone-500 text-sm">
                        Belum ada data evaluasi siswa.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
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
</body>

</html>
