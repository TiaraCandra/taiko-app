<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Titik Kritis & Rekomendasi Aksi - TAIKO & U</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        pear: '#F3EEB6',
                        avocado: '#D4DB74',
                        jujube: '#9ABF17',
                        delltone: '#84BF93',
                        peppermint: '#AED9C5',
                        frost: '#DDECF1',
                        forest: {
                            700: '#1b4d3e',
                            800: '#153e32',
                            900: '#0e2b22',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @media print {
            aside, select, button, form.no-print, .no-print {
                display: none !important;
            }
            main {
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            body {
                background: white !important;
            }
        }
    </style>
</head>
<body class="bg-[#F8FCF9] text-forest-900 font-sans antialiased min-h-screen flex">

    <aside class="w-64 bg-forest-900 text-white flex flex-col justify-between p-6 shrink-0 min-h-screen sticky top-0 no-print">
        <div class="space-y-8">
            <div>
                <a href="{{ route('landing') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-delltone to-jujube flex items-center justify-center shadow-md">
                        <span class="text-white font-extrabold text-xl">T</span>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight block">TAIKO & U</span>
                        <span class="text-[10px] text-peppermint/80 uppercase font-bold tracking-wider">Executive Suite</span>
                    </div>
                </a>
            </div>

            <nav class="space-y-1.5 text-sm font-semibold">
                <a href="{{ route('dashboard', $activeSurvey ? ['survey_id' => $activeSurvey->id] : []) }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
                    <span>📊</span> Ringkasan Eksekutif
                </a>
                <a href="{{ route('survey.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
                    <span>📝</span> Asesmen Baru
                </a>
                <a href="{{ route('recommendations', $activeSurvey ? ['survey_id' => $activeSurvey->id] : []) }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-forest-800 text-pear border border-peppermint/20 shadow-sm transition">
                    <span>⚠️</span> Titik Kritis & Aksi
                </a>
                <a href="{{ route('businesses') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
                    <span>📂</span> Riwayat Multi-Usaha
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
                    <span>👤</span> Profil Pengguna
                </a>
            </nav>
        </div>

        <div class="pt-6 border-t border-forest-800">
            <div class="flex items-center justify-between">
                <div class="truncate mr-2">
                    <p class="text-[11px] text-frost/60">Analis Penilai</p>
                    <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar" class="p-2 rounded-lg bg-forest-800 hover:bg-red-500/20 text-red-400 hover:text-red-300 transition">
                        🚪
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="flex-1 p-8 lg:p-10 max-w-7xl mx-auto space-y-8 overflow-y-auto flex flex-col justify-between">

        <div class="space-y-8">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-peppermint/50 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-frost text-forest-800 text-xs font-bold border border-peppermint/60 mb-2">
                        Strategic Action Plan & Bottleneck Mitigation
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900 tracking-tight">Titik Kritis & Rekomendasi Solutif</h1>
                    <p class="text-sm text-slate-500 mt-1">Langkah mitigasi risiko berdasarkan akumulasi jawaban responden unit usaha.</p>
                </div>

                <div class="flex items-center gap-3 no-print">
                    @if ($businesses->count() > 0)
                        <div>
                            <select onchange="window.location.href = '?survey_id=' + this.value"
                                class="px-4 py-2.5 bg-frost/30 border border-peppermint text-forest-900 font-bold text-sm rounded-xl focus:outline-none focus:ring-2 focus:ring-delltone cursor-pointer">
                                @foreach ($businesses as $item)
                                    <option value="{{ $item->id }}" {{ $activeSurvey && $activeSurvey->id == $item->id ? 'selected' : '' }}>
                                        {{ $item->business_name }} ({{ $item->respondent_count }} Responden)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button onclick="window.print()" class="px-4 py-2.5 bg-white border border-peppermint hover:bg-frost/40 text-forest-900 font-bold text-sm rounded-xl transition flex items-center gap-2">
                            <span>🖨️</span> Cetak Lembar Rencana
                        </button>
                    @endif
                </div>
            </div>

            @if ($activeSurvey)
                @php
                    $scores = [
                        'Organizational Values (Budaya Kerja)' => $activeSurvey->score_ov,
                        'Leadership (Kepemimpinan & Keputusan)' => $activeSurvey->score_ldi,
                        'Infrastructure (Kesiapan Alat & Fasilitas)' => $activeSurvey->score_ins,
                        'Operational Stability (SOP & Kerapian Alur)' => $activeSurvey->score_ops,
                        'Work Environment (Iklim Kerja & Retensi)' => $activeSurvey->score_weq,
                        'Economic Performance (Arus Kas & Margin)' => $activeSurvey->score_ect
                    ];
                    asort($scores);
                    $weakestFactor = array_key_first($scores);
                    $weakestScore = round(($scores[$weakestFactor] / 5) * 100, 1);

                    arsort($scores);
                    $strongestFactor = array_key_first($scores);
                    $strongestScore = round(($scores[$strongestFactor] / 5) * 100, 1);
                @endphp

                <div class="p-6 bg-white rounded-3xl border border-peppermint/50 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase text-slate-400">Entitas Bisnis Dianalisis ({{ $activeSurvey->respondent_count }} Responden)</span>
                        <h2 class="text-2xl font-black text-forest-900">{{ $activeSurvey->business_name }}</h2>
                        <p class="text-xs text-slate-500 mt-1">Sektor: {{ $activeSurvey->business_sector }} | Update Terakhir: {{ $activeSurvey->created_at->format('d F Y') }}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-xs text-slate-400 font-semibold">Skor Akumulasi</p>
                            <p class="text-3xl font-black text-forest-900">{{ $activeSurvey->total_percentage }}%</p>
                        </div>
                        <span class="px-4 py-2 rounded-xl text-xs font-bold
                            {{ $activeSurvey->total_percentage >= 75 ? 'bg-peppermint/60 text-forest-900' : ($activeSurvey->total_percentage >= 50 ? 'bg-pear text-forest-900' : 'bg-red-100 text-red-700') }}">
                            {{ $activeSurvey->health_category }}
                        </span>
                    </div>
                </div>

                <!-- PANEL AI BUSINESS ADVISOR (GOOGLE GEMINI) -->
                <div class="bg-gradient-to-br from-forest-900 via-forest-800 to-forest-900 text-white p-6 sm:p-8 rounded-3xl border border-peppermint/30 shadow-lg space-y-6">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-peppermint/30 text-pear text-xs font-bold">
                                <span>✨</span> AI Business Advisor &bull; Powered by Google Gemini
                            </div>
                            <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight pt-1">
                                Konsultan Strategis AI untuk Owner {{ $activeSurvey->business_name }}
                            </h3>
                            <p class="text-xs sm:text-sm text-frost/80 max-w-2xl">
                                Analisis otomatis berbasis Generative AI yang membaca 6 skor kuesioner dan sektor <strong>{{ $activeSurvey->business_sector }}</strong> untuk memberikan saran konkret bagi pemilik usaha.
                            </p>
                        </div>
                    </div>

                    <!-- Form Input Tanya AI & Tombol Generate -->
                    <form action="{{ route('recommendations.aiAdvice') }}" method="POST" id="ai-advisor-form" class="flex flex-col sm:flex-row gap-3 no-print">
                        @csrf
                        <input type="hidden" name="survey_id" value="{{ $activeSurvey->id }}">
                        <input type="text" name="owner_question"
                            value="{{ session('ai_question') }}"
                            placeholder="Opsional: Tulis kendala spesifik owner (misal: cara bagi tugas ke karyawan baru)..."
                            class="flex-1 px-4 py-3 rounded-xl bg-white/10 border border-peppermint/30 text-white placeholder-frost/50 text-sm focus:outline-none focus:ring-2 focus:ring-pear">
                        <button type="submit" id="ai-submit-btn"
                            class="px-6 py-3 rounded-xl bg-pear hover:bg-avocado text-forest-900 font-extrabold text-sm shadow-md transition flex items-center justify-center gap-2 shrink-0 cursor-pointer">
                            <span>✨</span>
                            <span id="ai-btn-text">{{ session('ai_advice') && session('ai_business_id') == $activeSurvey->id ? 'Buat Ulang Saran AI' : 'Minta Saran AI untuk Owner' }}</span>
                        </button>
                    </form>

                    @if (session('ai_error'))
                        <div class="p-4 rounded-2xl bg-red-500/20 border border-red-300/40 text-red-100 text-xs sm:text-sm">
                            <strong>Catatan AI:</strong> {{ session('ai_error') }}
                        </div>
                    @endif

                    @if (session('ai_advice') && session('ai_business_id') == $activeSurvey->id)
                        <div class="p-6 rounded-2xl bg-white text-forest-900 border border-peppermint shadow-inner space-y-3">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <span class="text-xs font-extrabold uppercase tracking-wider text-forest-700 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-jujube"></span>
                                    Rekomendasi Personal AI untuk Owner
                                </span>
                                <span class="text-[11px] text-slate-400 font-semibold">Model: Gemini Flash</span>
                            </div>
                            <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line font-medium">
                                {{ session('ai_advice') }}
                            </div>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-8 bg-white rounded-3xl border border-peppermint/50 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-2xl bg-frost flex items-center justify-center text-forest-900 font-bold mb-5 border border-peppermint">
                                🔍
                            </div>
                            <h3 class="text-lg font-bold text-forest-900">Diagnosa Kesehatan</h3>
                            <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                                Berdasarkan {{ $activeSurvey->respondent_count }} responden, organisasi tergolong <strong>{{ $activeSurvey->health_category }}</strong>. Pilar terkuat berada pada <strong>{{ $strongestFactor }}</strong> ({{ $strongestScore }}%).
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-400 font-semibold">
                            Evaluasi Akumulasi Multi-Responden
                        </div>
                    </div>

                    <div class="p-8 bg-red-50/60 rounded-3xl border border-red-200 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-2xl bg-red-100 text-red-700 flex items-center justify-center font-bold mb-5 border border-red-200">
                                ⚠️
                            </div>
                            <h3 class="text-lg font-bold text-red-900">Area Kritis Terendah</h3>
                            <p class="text-sm text-red-800 mt-3 leading-relaxed">
                                <strong>{{ $weakestFactor }}</strong> menempati rata-rata terendah dengan efektivitas <strong>{{ $weakestScore }}%</strong>. Perlu ditangani agar tidak menghambat operasional.
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-red-200/80 text-xs font-bold text-red-600">
                            Prioritas Intervensi: Minggu ke-1 & 2
                        </div>
                    </div>

                    <div class="p-8 bg-white rounded-3xl border border-peppermint/50 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-2xl bg-pear/80 flex items-center justify-center text-forest-900 font-bold mb-5 border border-avocado">
                                🚀
                            </div>
                            <h3 class="text-lg font-bold text-forest-900">Roadmap Tindakan 30 Hari</h3>
                            <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                                {{ $activeSurvey->recommendation }}
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-400 font-semibold">
                            Panduan Langkah Nyata Pemilik Usaha
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-peppermint/50 shadow-sm space-y-6">
                    <h3 class="text-lg font-bold text-forest-900">Siklus Perbaikan Operasional Terstruktur</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                        <div class="p-5 rounded-2xl bg-frost/30 border border-peppermint/50 space-y-2">
                            <span class="px-2.5 py-1 bg-forest-900 text-white text-[11px] font-bold rounded-lg inline-block">Minggu 1</span>
                            <h4 class="font-bold text-sm text-forest-900">Audit & Briefing Tim</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">Bahas hasil akumulasi responden bersama tim inti, khususnya pada {{ $weakestFactor }}.</p>
                        </div>

                        <div class="p-5 rounded-2xl bg-frost/30 border border-peppermint/50 space-y-2">
                            <span class="px-2.5 py-1 bg-forest-900 text-white text-[11px] font-bold rounded-lg inline-block">Minggu 2 - 3</span>
                            <h4 class="font-bold text-sm text-forest-900">Pemberlakuan Standar Baru</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">Terapkan SOP sederhana atau perbaikan sarana prioritas agar hambatan berulang berkurang.</p>
                        </div>

                        <div class="p-5 rounded-2xl bg-frost/30 border border-peppermint/50 space-y-2">
                            <span class="px-2.5 py-1 bg-forest-900 text-white text-[11px] font-bold rounded-lg inline-block">Minggu 4</span>
                            <h4 class="font-bold text-sm text-forest-900">Evaluasi Ulang Berkala</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">Bagikan kembali link responden atau input asesmen lanjutan untuk memantau perubahan skor.</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white p-14 rounded-3xl border border-peppermint/50 text-center shadow-sm">
                    <h3 class="text-xl font-bold text-forest-900">Belum Ada Data Usaha</h3>
                    <p class="text-slate-500 text-sm max-w-md mx-auto mt-2 mb-6">Silakan buat asesmen bisnis pertama Anda untuk melihat analisis titik kritis dan rekomendasi.</p>
                    <a href="{{ route('survey.create') }}" class="px-6 py-3 bg-forest-900 text-white font-bold text-sm rounded-xl">Mulai Asesmen Baru</a>
                </div>
            @endif
        </div>

        <footer class="pt-8 pb-4 mt-8 border-t border-peppermint/40 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-4 no-print">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-delltone"></span>
                <span>&copy; 2026 <strong>TAIKO & U</strong>. Platform Analisis Kesehatan Organisasi UMKM.</span>
            </div>
            <div class="flex items-center gap-6">
                <span class="text-[11px] font-medium text-slate-500 bg-frost/50 px-2.5 py-1 rounded-lg border border-peppermint/40">Cloud Database: Supabase Active</span>
                <span class="text-[11px] font-medium text-slate-500">v1.2.0 AI Advisor</span>
            </div>
        </footer>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('ai-advisor-form');
            const btn = document.getElementById('ai-submit-btn');
            const btnText = document.getElementById('ai-btn-text');

            if (form && btn && btnText) {
                form.addEventListener('submit', () => {
                    btn.disabled = true;
                    btn.classList.add('opacity-75', 'cursor-wait');
                    btnText.textContent = 'AI sedang menganalisis skor...';
                });
            }
        });
    </script>

</body>
</html>