<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Eksekutif & Analisis - TAIKO & U</title>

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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        @media print {
            aside, select, button, form, .no-print {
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

    <!-- Sidebar Drawer Navigasi -->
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
                <a href="{{ route('dashboard', $activeSurvey ? ['survey_id' => $activeSurvey->id] : []) }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-forest-800 text-pear border border-peppermint/20 shadow-sm transition">
                    <span>📊</span> Ringkasan Eksekutif
                </a>
                <a href="{{ route('survey.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
                    <span>📝</span> Asesmen Baru
                </a>
                <a href="{{ route('recommendations', $activeSurvey ? ['survey_id' => $activeSurvey->id] : []) }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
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

    <!-- Konten Utama Dashboard -->
    <main class="flex-1 p-8 lg:p-10 max-w-7xl mx-auto space-y-8 overflow-y-auto flex flex-col justify-between">

        <div class="space-y-8">
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200 text-teal-800 text-sm font-semibold flex items-center justify-between no-print">
                    <span>{{ session('success') }}</span>
                    <span class="text-teal-600 font-bold">✓</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-semibold flex items-center justify-between no-print">
                    <span>{{ session('error') }}</span>
                    <span class="text-red-600 font-bold">!</span>
                </div>
            @endif

            <!-- Top Header & Business Switcher -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-peppermint/50 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-frost text-forest-800 text-xs font-bold border border-peppermint/60 mb-2">
                        Executive Health Overview (Akumulasi Multi-Responden)
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900 tracking-tight">Ringkasan Eksekutif Organisasi</h1>
                    <p class="text-sm text-slate-500 mt-1">Akumulasi rata-rata skor 6 faktor dari seluruh responden pada unit bisnis terpilih.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3 no-print">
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
                            <span>🖨️</span> Cetak Laporan
                        </button>
                        @if ($activeSurvey)
                            <form action="{{ route('dashboard.sendReportEmail') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="survey_id" value="{{ $activeSurvey->id }}">
                                <button type="submit" title="Kirim ke {{ Auth::user()->email }}" class="px-4 py-2.5 bg-forest-900 hover:bg-forest-800 text-white font-bold text-sm rounded-xl transition flex items-center gap-2">
                                    <span>✉️</span> Kirim ke Email Owner
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>

            @if ($activeSurvey)
                @php
                    $inviteUrl = route('survey.invite', $activeSurvey->invite_token);
                    $scores = [
                        'Budaya Kerja (OV)' => $activeSurvey->score_ov,
                        'Kepemimpinan (LDI)' => $activeSurvey->score_ldi,
                        'Infrastruktur (INS)' => $activeSurvey->score_ins,
                        'Stabilitas SOP (OPS)' => $activeSurvey->score_ops,
                        'Iklim Kerja (WEQ)' => $activeSurvey->score_weq,
                        'Kinerja Finansial (ECT)' => $activeSurvey->score_ect
                    ];
                    asort($scores);
                    $weakestFactor = array_key_first($scores);
                    $weakestScore = round(($scores[$weakestFactor] / 5) * 100, 1);

                    arsort($scores);
                    $strongestFactor = array_key_first($scores);
                    $strongestScore = round(($scores[$strongestFactor] / 5) * 100, 1);
                @endphp

                <!-- Banner Entitas Terpilih & Link Undangan Responden -->
                <div class="p-6 bg-white rounded-3xl border border-peppermint/50 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-bold uppercase text-slate-400">Entitas Bisnis Terpilih</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-frost text-forest-800 text-[11px] font-extrabold border border-peppermint/60">
                                {{ $activeSurvey->respondent_count }} Responden Terakumulasi
                            </span>
                        </div>
                        <h2 class="text-2xl font-black text-forest-900 mt-1">{{ $activeSurvey->business_name }}</h2>
                        <p class="text-xs text-slate-500 mt-1">Sektor: {{ $activeSurvey->business_sector }} | Update Terakhir: {{ $activeSurvey->created_at->format('d F Y') }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <button type="button" onclick="copyInviteLink('{{ $inviteUrl }}')" class="px-3.5 py-2 bg-frost/50 hover:bg-peppermint/40 border border-peppermint text-forest-900 rounded-xl text-xs font-bold transition no-print">
                            🔗 Salin Link Responden
                        </button>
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

                <!-- Grid Radar Chart & Breakdown 6 Faktor -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-white p-8 rounded-3xl border border-peppermint/50 shadow-sm flex flex-col items-center">
                        <h3 class="text-base font-bold text-forest-900 mb-2 self-start">Keseimbangan Profil Organisasi (Radar Chart)</h3>
                        <p class="text-xs text-slate-500 mb-6 self-start">Rata-rata skor (skala 1–5) dari {{ $activeSurvey->respondent_count }} responden pada 6 faktor.</p>
                        <div class="w-full max-w-md h-[340px] flex items-center justify-center">
                            <canvas id="radarChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-3xl border border-peppermint/50 shadow-sm space-y-4">
                        <h3 class="text-base font-bold text-forest-900">Rincian Efektivitas 6 Faktor (Rata-Rata)</h3>
                        <p class="text-xs text-slate-500 mb-4">Persentase capaian rata-rata per pilar operasional berbanding target ideal.</p>

                        @php
                            $bars = [
                                ['label' => 'Budaya Kerja (Organizational Values)', 'val' => $activeSurvey->score_ov],
                                ['label' => 'Kepemimpinan (Leadership)', 'val' => $activeSurvey->score_ldi],
                                ['label' => 'Infrastruktur & Sarana (Infrastructure)', 'val' => $activeSurvey->score_ins],
                                ['label' => 'Stabilitas SOP (Operational Stability)', 'val' => $activeSurvey->score_ops],
                                ['label' => 'Iklim & Retensi Kerja (Work Environment)', 'val' => $activeSurvey->score_weq],
                                ['label' => 'Kinerja Finansial (Economic Performance)', 'val' => $activeSurvey->score_ect],
                            ];
                        @endphp

                        <div class="space-y-3.5">
                            @foreach($bars as $bar)
                                @php $pct = round(($bar['val'] / 5) * 100, 1); @endphp
                                <div>
                                    <div class="flex justify-between text-xs font-bold text-forest-900 mb-1">
                                        <span>{{ $bar['label'] }}</span>
                                        <span>{{ $pct }}% ({{ $bar['val'] }}/5)</span>
                                    </div>
                                    <div class="w-full h-2.5 bg-frost/50 rounded-full overflow-hidden">
                                        <div class="h-full bg-forest-900 rounded-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Rekap Responden Masuk -->
                <div class="bg-white p-6 rounded-3xl border border-peppermint/50 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-forest-900">Daftar Responden Terakumulasi ({{ $activeSurvey->respondent_count }})</h3>
                        <span class="text-xs text-slate-400">Link undangan: <code class="text-forest-800">{{ $inviteUrl }}</code></span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($activeSurvey->respondents as $resp)
                            <span class="px-3 py-1.5 rounded-xl bg-frost/40 border border-peppermint/50 text-xs font-semibold text-forest-900">
                                {{ $resp->respondent_name ?: 'Responden' }}
                                @if($resp->respondent_role) <span class="text-slate-400">({{ $resp->respondent_role }})</span> @endif
                                — <strong>{{ $resp->total_percentage }}%</strong>
                            </span>
                        @endforeach
                    </div>
                </div>

                <!-- Kartu Bottom Summary -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="p-6 bg-white rounded-3xl border border-peppermint/50 shadow-sm flex items-start gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-frost flex items-center justify-center font-bold text-forest-900 shrink-0">
                            🏆
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-forest-900">Modal Terkuat Bisnis (Akumulasi)</h4>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                Pilar <strong>{{ $strongestFactor }}</strong> mencatat efektivitas rata-rata tertinggi sebesar <strong>{{ $strongestScore }}%</strong>.
                            </p>
                        </div>
                    </div>

                    <div class="p-6 bg-white rounded-3xl border border-peppermint/50 shadow-sm flex items-start gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-pear flex items-center justify-center font-bold text-forest-900 shrink-0">
                            ⚡
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-forest-900">Arahan Cepat Manajemen</h4>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                Faktor terendah saat ini adalah <strong>{{ $weakestFactor }}</strong> ({{ $weakestScore }}%). Buka menu <strong>Titik Kritis & Aksi</strong> untuk rencana perbaikan 30 hari.
                            </p>
                        </div>
                    </div>
                </div>

                <script>
                    function copyInviteLink(url) {
                        navigator.clipboard.writeText(url).then(() => {
                            alert('Link undangan responden berhasil disalin:\n' + url);
                        });
                    }

                    const ctx = document.getElementById('radarChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'radar',
                        data: {
                            labels: [
                                'Budaya Kerja',
                                'Kepemimpinan',
                                'Infrastruktur',
                                'Stabilitas SOP',
                                'Iklim Kerja',
                                'Finansial'
                            ],
                            datasets: [{
                                label: 'Skor Rata-Rata',
                                data: [
                                    {{ $activeSurvey->score_ov }},
                                    {{ $activeSurvey->score_ldi }},
                                    {{ $activeSurvey->score_ins }},
                                    {{ $activeSurvey->score_ops }},
                                    {{ $activeSurvey->score_weq }},
                                    {{ $activeSurvey->score_ect }}
                                ],
                                backgroundColor: 'rgba(132, 191, 147, 0.35)',
                                borderColor: '#153e32',
                                pointBackgroundColor: '#153e32',
                                pointBorderColor: '#fff',
                                pointHoverBackgroundColor: '#fff',
                                pointHoverBorderColor: '#153e32',
                                borderWidth: 2.5
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                r: {
                                    angleLines: { color: 'rgba(0, 0, 0, 0.08)' },
                                    grid: { color: 'rgba(0, 0, 0, 0.08)' },
                                    pointLabels: {
                                        font: {
                                            size: 11,
                                            family: '"Plus Jakarta Sans", sans-serif',
                                            weight: '600'
                                        },
                                        color: '#153e32'
                                    },
                                    suggestedMin: 0,
                                    suggestedMax: 5,
                                    ticks: {
                                        stepSize: 1,
                                        backdropColor: 'transparent',
                                        color: '#94a3b8'
                                    }
                                }
                            },
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                </script>
            @else
                <div class="bg-white p-14 rounded-3xl border border-peppermint/50 text-center shadow-sm">
                    <h3 class="text-xl font-bold text-forest-900">Belum Ada Data Usaha</h3>
                    <p class="text-slate-500 text-sm max-w-md mx-auto mt-2 mb-6">Silakan buat asesmen bisnis pertama Anda untuk melihat ringkasan eksekutif dan visualisasi radar.</p>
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
                <span class="text-[11px] font-medium text-slate-500">v1.1.0 Multi-Respondent</span>
            </div>
        </footer>

    </main>

</body>
</html>[cite: 26]