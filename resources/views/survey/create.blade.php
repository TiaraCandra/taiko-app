<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instrumen Audit Kesehatan UMKM - TAIKO & U</title>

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
</head>
<body class="bg-[#F8FCF9] text-forest-900 font-sans antialiased min-h-screen">

    <header class="bg-white/95 backdrop-blur-md border-b border-peppermint/40 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-delltone to-jujube flex items-center justify-center shadow-sm">
                    <span class="text-white font-extrabold text-lg">T</span>
                </div>
                <div>
                    <span class="text-2xl font-extrabold tracking-tight text-forest-900 block leading-tight">TAIKO <span class="text-delltone">&</span> U</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Business Audit Diagnostic</span>
                </div>
            </a>
            <a href="{{ route('dashboard') }}" class="text-sm font-bold text-forest-800 hover:text-forest-900 flex items-center gap-1.5 transition">
                <span>&larr;</span> Kembali ke Dashboard
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-10 space-y-8">
        <div class="space-y-2">
            <span class="inline-block px-3.5 py-1 rounded-full bg-frost border border-peppermint/60 text-forest-800 text-xs font-bold">
                Asesmen Mendalam 6 Pilar Internal UMKM
            </span>
            <h1 class="text-3xl font-extrabold text-forest-900 tracking-tight">Kuesioner Diagnosa Kesehatan Bisnis</h1>
            <p class="text-slate-600 text-sm leading-relaxed max-w-2xl">
                Setelah tersimpan, Anda akan mendapat link undangan khusus untuk mengundang responden tambahan pada unit usaha ini.
            </p>
        </div>

        <form action="{{ route('survey.store') }}" method="POST" class="space-y-8">
            @csrf

            <div class="p-8 bg-white rounded-3xl border border-peppermint/50 shadow-sm space-y-6">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <span class="w-8 h-8 rounded-lg bg-frost flex items-center justify-center font-bold text-sm">🏢</span>
                    <h2 class="text-lg font-bold text-forest-900">Identitas Portofolio Bisnis & Responden Awal</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">
                            Nama Usaha / Brand Dagang <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="business_name" required value="{{ old('business_name') }}"
                            class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition"
                            placeholder="Contoh: Kopi Seduh Santai / Studio Konveksi Maju">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">
                            Sektor Industri <span class="text-red-500">*</span>
                        </label>
                        <select name="business_sector" required
                            class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                            <option value="Kuliner (Food & Beverage)">Kuliner (Food & Beverage)</option>
                            <option value="Fashion, Konveksi & Tekstil">Fashion, Konveksi & Tekstil</option>
                            <option value="Retail, Toko Grosir & Kelontong">Retail, Toko Grosir & Kelontong</option>
                            <option value="Jasa Profesional & Agensi Kreatif">Jasa Profesional & Agensi Kreatif</option>
                            <option value="Kriya, Kerajinan & Furnitur">Kriya, Kerajinan & Furnitur</option>
                            <option value="Manufaktur Skala Mikro">Manufaktur Skala Mikro</option>
                            <option value="Sektor Lainnya">Sektor Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">
                            Nama Pengisi / Responden Awal
                        </label>
                        <input type="text" name="respondent_name" value="{{ old('respondent_name', Auth::user()->name) }}"
                            class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">
                            Peran / Jabatan
                        </label>
                        <input type="text" name="respondent_role" value="{{ old('respondent_role', 'Owner / Analis') }}"
                            class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                    </div>
                </div>
            </div>

            <div class="p-8 bg-white rounded-3xl border border-peppermint/50 shadow-sm space-y-10">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-lg font-bold text-forest-900">Instrumen Penilaian Operasional & Manajerial</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Pilih tingkat kesesuaian dari skala 1 sampai 5.</p>
                    </div>
                    <span class="text-xs font-extrabold text-delltone bg-frost px-3 py-1 rounded-lg border border-peppermint hidden sm:inline">
                        Skala Likert 1 - 5
                    </span>
                </div>

                <!-- 1. OV -->
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">OV</span>
                        <div>
                            <h3 class="text-sm font-bold text-forest-900">1. Organizational Values (Kejelasan Arah, Komitmen & Budaya Kerja)</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                <strong>Studi Kasus:</strong> Apakah tim memahami tujuan utama bisnis, standar pelayanan pelanggan, dan memiliki rasa kepemilikan?
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3 pt-1">
                        @php
                            $labelsOV = [
                                1 => 'Tidak ada aturan/visi sama sekali',
                                2 => 'Paham garis besar tanpa komitmen',
                                3 => 'Cukup paham & taat jika diawasi',
                                4 => 'Paham dan tim berinisiatif baik',
                                5 => 'Budaya kerja solid & mandiri'
                            ];
                        @endphp
                        @foreach($labelsOV as $score => $desc)
                            <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 hover:border-delltone cursor-pointer transition text-center group">
                                <input type="radio" name="score_ov" value="{{ $score }}" required class="text-forest-900 focus:ring-delltone mb-2">
                                <span class="text-sm font-black text-forest-900 group-hover:text-forest-700">{{ $score }}</span>
                                <span class="text-[10px] text-slate-500 mt-1 leading-tight">{{ $desc }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 2. LDI -->
                <div class="space-y-4 pt-6 border-t border-slate-100">
                    <div class="flex items-start gap-3">
                        <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">LDI</span>
                        <div>
                            <h3 class="text-sm font-bold text-forest-900">2. Leadership (Gaya Kepemimpinan & Pengambilan Keputusan Krisis)</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                <strong>Studi Kasus:</strong> Seberapa cepat dan tegas pimpinan memberikan solusi terarah saat ada kendala atau komplain?
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3 pt-1">
                        @php
                            $labelsLDI = [
                                1 => 'Pasif, bingung saat ada kendala',
                                2 => 'Sering terlambat mengambil sikap',
                                3 => 'Cukup mampu menyelesaikan masalah umum',
                                4 => 'Tegas, solutif, komunikasi jelas',
                                5 => 'Strategis, antisipatif & mengayomi'
                            ];
                        @endphp
                        @foreach($labelsLDI as $score => $desc)
                            <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 hover:border-delltone cursor-pointer transition text-center group">
                                <input type="radio" name="score_ldi" value="{{ $score }}" required class="text-forest-900 focus:ring-delltone mb-2">
                                <span class="text-sm font-black text-forest-900 group-hover:text-forest-700">{{ $score }}</span>
                                <span class="text-[10px] text-slate-500 mt-1 leading-tight">{{ $desc }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 3. INS -->
                <div class="space-y-4 pt-6 border-t border-slate-100">
                    <div class="flex items-start gap-3">
                        <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">INS</span>
                        <div>
                            <h3 class="text-sm font-bold text-forest-900">3. Infrastructure (Kesiapan Alat, Software & Fasilitas Produksi)</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                <strong>Studi Kasus:</strong> Apakah peralatan, kasir/aplikasi, jaringan, dan ruang kerja mendukung kelancaran operasional?
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3 pt-1">
                        @php
                            $labelsINS = [
                                1 => 'Sangat serba kurang, sering macet',
                                2 => 'Alat terbatas, sering pinjam/rusak',
                                3 => 'Alat standar mencukupi kebutuhan',
                                4 => 'Modern, terawat & menunjang target',
                                5 => 'Sangat lengkap, efisien & otomatis'
                            ];
                        @endphp
                        @foreach($labelsINS as $score => $desc)
                            <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 hover:border-delltone cursor-pointer transition text-center group">
                                <input type="radio" name="score_ins" value="{{ $score }}" required class="text-forest-900 focus:ring-delltone mb-2">
                                <span class="text-sm font-black text-forest-900 group-hover:text-forest-700">{{ $score }}</span>
                                <span class="text-[10px] text-slate-500 mt-1 leading-tight">{{ $desc }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 4. OPS -->
                <div class="space-y-4 pt-6 border-t border-slate-100">
                    <div class="flex items-start gap-3">
                        <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">OPS</span>
                        <div>
                            <h3 class="text-sm font-bold text-forest-900">4. Operational Stability (SOP & Kerapian Alur Kerja)</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                <strong>Studi Kasus:</strong> Apakah alur kerja tetap berjalan tertib dan konsisten berkat SOP yang jelas?
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3 pt-1">
                        @php
                            $labelsOPS = [
                                1 => '100% bergantung pada owner hadir',
                                2 => 'Ada pembagian tugas tapi sering miss',
                                3 => 'Bisa jalan mandiri untuk hal rutin',
                                4 => 'SOP tertulis rapi & ditaati konsisten',
                                5 => 'Operasional auto-pilot & terkontrol'
                            ];
                        @endphp
                        @foreach($labelsOPS as $score => $desc)
                            <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 hover:border-delltone cursor-pointer transition text-center group">
                                <input type="radio" name="score_ops" value="{{ $score }}" required class="text-forest-900 focus:ring-delltone mb-2">
                                <span class="text-sm font-black text-forest-900 group-hover:text-forest-700">{{ $score }}</span>
                                <span class="text-[10px] text-slate-500 mt-1 leading-tight">{{ $desc }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 5. WEQ -->
                <div class="space-y-4 pt-6 border-t border-slate-100">
                    <div class="flex items-start gap-3">
                        <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">WEQ</span>
                        <div>
                            <h3 class="text-sm font-bold text-forest-900">5. Work Environment Quality (Iklim Hubungan Tim & Retensi)</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                <strong>Studi Kasus:</strong> Bagaimana komunikasi internal tim dan tingkat retensi/kenyamanan kerja?
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3 pt-1">
                        @php
                            $labelsWEQ = [
                                1 => 'Karyawan sering keluar/masuk & toksik',
                                2 => 'Sering terjadi gesekan tanpa resolusi',
                                3 => 'Hubungan kerja profesional standar',
                                4 => 'Kekeluargaan hangat & saling bantu',
                                5 => 'Sangat kompak, loyal & retensi tinggi'
                            ];
                        @endphp
                        @foreach($labelsWEQ as $score => $desc)
                            <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 hover:border-delltone cursor-pointer transition text-center group">
                                <input type="radio" name="score_weq" value="{{ $score }}" required class="text-forest-900 focus:ring-delltone mb-2">
                                <span class="text-sm font-black text-forest-900 group-hover:text-forest-700">{{ $score }}</span>
                                <span class="text-[10px] text-slate-500 mt-1 leading-tight">{{ $desc }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 6. ECT -->
                <div class="space-y-4 pt-6 border-t border-slate-100">
                    <div class="flex items-start gap-3">
                        <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">ECT</span>
                        <div>
                            <h3 class="text-sm font-bold text-forest-900">6. Economic Performance (Disiplin Arus Kas, Margin & Daya Tahan)</h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                <strong>Studi Kasus:</strong> Bagaimana kerapian pencatatan keuangan, margin, dan ketahanan kas usaha?
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3 pt-1">
                        @php
                            $labelsECT = [
                                1 => 'Uang campur aduk, sering tekor kas',
                                2 => 'Pencatatan manual tidak teratur',
                                3 => 'Arus kas teratur tapi margin pas-pasan',
                                4 => 'Profit stabil & pembukuan rapi bulanan',
                                5 => 'Margin tebal, ada dana darurat kuat'
                            ];
                        @endphp
                        @foreach($labelsECT as $score => $desc)
                            <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 hover:border-delltone cursor-pointer transition text-center group">
                                <input type="radio" name="score_ect" value="{{ $score }}" required class="text-forest-900 focus:ring-delltone mb-2">
                                <span class="text-sm font-black text-forest-900 group-hover:text-forest-700">{{ $score }}</span>
                                <span class="text-[10px] text-slate-500 mt-1 leading-tight">{{ $desc }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between gap-4 pt-4">
                <a href="{{ route('dashboard') }}" class="px-6 py-4 rounded-2xl border border-peppermint bg-white text-forest-900 font-bold text-sm hover:bg-frost/30 transition">
                    Batalkan
                </a>
                <button type="submit"
                    class="flex-1 py-4 px-8 bg-forest-900 hover:bg-forest-800 text-white font-black rounded-2xl shadow-xl shadow-forest-900/10 transition text-base text-center">
                    Simpan & Proses Evaluasi Diagnostik &rarr;
                </button>
            </div>
        </form>
    </main>

    <footer class="max-w-4xl mx-auto px-6 py-8 text-center text-xs text-slate-400">
        &copy; 2026 TAIKO & U. Platform Analisis Kesehatan Organisasi UMKM.
    </footer>

</body>
</html>