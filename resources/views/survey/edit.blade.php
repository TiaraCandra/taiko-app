<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Asesmen Usaha - TAIKO & U</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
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

    <!-- Top Navigation Bar -->
    <header class="bg-white/95 backdrop-blur-md border-b border-peppermint/40 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="{{ route('businesses') }}" class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-delltone to-jujube flex items-center justify-center shadow-sm">
                    <span class="text-white font-extrabold text-lg">T</span>
                </div>
                <div>
                    <span class="text-2xl font-extrabold tracking-tight text-forest-900 block leading-tight">TAIKO <span class="text-delltone">&</span> U</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Perbarui Data Audit</span>
                </div>
            </a>
            <a href="{{ route('businesses') }}" class="text-sm font-bold text-forest-800 hover:text-forest-900 flex items-center gap-1.5 transition">
                <span>&larr;</span> Kembali ke Riwayat
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-10 space-y-8">
        <div class="space-y-2">
            <span class="inline-block px-3.5 py-1 rounded-full bg-frost border border-peppermint/60 text-forest-800 text-xs font-bold">
                Edit & Rekalkulasi Skor
            </span>
            <h1 class="text-3xl font-extrabold text-forest-900 tracking-tight">Perbarui Data Audit: {{ $survey->business_name }}</h1>
            <p class="text-slate-600 text-sm leading-relaxed max-w-2xl">
                Ubah informasi profil usaha atau perbaiki poin penilaian 6 faktor. Sistem akan menghitung ulang persentase skor dan kategori kesehatan secara otomatis.
            </p>
        </div>

        <form action="{{ route('survey.update', $survey->id) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Identitas Usaha -->
            <div class="p-8 bg-white rounded-3xl border border-peppermint/50 shadow-sm space-y-6">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <span class="w-8 h-8 rounded-lg bg-frost flex items-center justify-center font-bold text-sm">🏢</span>
                    <h2 class="text-lg font-bold text-forest-900">Identitas Portofolio Bisnis</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">
                            Nama Usaha / Brand Dagang <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="business_name" required value="{{ old('business_name', $survey->business_name) }}"
                            class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">
                            Sektor Industri <span class="text-red-500">*</span>
                        </label>
                        <select name="business_sector" required
                            class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                            @php
                                $sectors = [
                                    'Kuliner (Food & Beverage)',
                                    'Fashion, Konveksi & Tekstil',
                                    'Retail, Toko Grosir & Kelontong',
                                    'Jasa Profesional & Agensi Kreatif',
                                    'Kriya, Kerajinan & Furnitur',
                                    'Manufaktur Skala Mikro',
                                    'Sektor Lainnya'
                                ];
                            @endphp
                            @foreach($sectors as $sec)
                                <option value="{{ $sec }}" {{ old('business_sector', $survey->business_sector) == $sec ? 'selected' : '' }}>
                                    {{ $sec }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Penilaian 6 Faktor -->
            <div class="p-8 bg-white rounded-3xl border border-peppermint/50 shadow-sm space-y-10">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-lg font-bold text-forest-900">Penyesuaian Skor 6 Pilar Organisasi</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Pilih nilai skala 1 sampai 5 sesuai evaluasi terkini.</p>
                    </div>
                </div>

                <!-- 1. OV -->
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">OV</span>
                        <div>
                            <h3 class="text-sm font-bold text-forest-900">1. Organizational Values (Budaya & Komitmen Bersama)</h3>
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3 pt-1">
                        @for($i = 1; $i <= 5; $i++)
                            <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 cursor-pointer transition text-center">
                                <input type="radio" name="score_ov" value="{{ $i }}" {{ old('score_ov', $survey->score_ov) == $i ? 'checked' : '' }} required class="text-forest-900 focus:ring-delltone mb-2">
                                <span class="text-sm font-black text-forest-900">{{ $i }}</span>
                            </label>
                        @endfor
                    </div>
                </div>

                <!-- 2. LDI -->
                <div class="space-y-4 pt-6 border-t border-slate-100">
                    <div class="flex items-start gap-3">
                        <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">LDI</span>
                        <div>
                            <h3 class="text-sm font-bold text-forest-900">2. Leadership (Kepemimpinan & Pengambilan Keputusan)</h3>
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3 pt-1">
                        @for($i = 1; $i <= 5; $i++)
                            <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 cursor-pointer transition text-center">
                                <input type="radio" name="score_ldi" value="{{ $i }}" {{ old('score_ldi', $survey->score_ldi) == $i ? 'checked' : '' }} required class="text-forest-900 focus:ring-delltone mb-2">
                                <span class="text-sm font-black text-forest-900">{{ $i }}</span>
                            </label>
                        @endfor
                    </div>
                </div>

                <!-- 3. INS -->
                <div class="space-y-4 pt-6 border-t border-slate-100">
                    <div class="flex items-start gap-3">
                        <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">INS</span>
                        <div>
                            <h3 class="text-sm font-bold text-forest-900">3. Infrastructure (Kesiapan Fasilitas & Sarana Produksi)</h3>
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3 pt-1">
                        @for($i = 1; $i <= 5; $i++)
                            <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 cursor-pointer transition text-center">
                                <input type="radio" name="score_ins" value="{{ $i }}" {{ old('score_ins', $survey->score_ins) == $i ? 'checked' : '' }} required class="text-forest-900 focus:ring-delltone mb-2">
                                <span class="text-sm font-black text-forest-900">{{ $i }}</span>
                            </label>
                        @endfor
                    </div>
                </div>

                <!-- 4. OPS -->
                <div class="space-y-4 pt-6 border-t border-slate-100">
                    <div class="flex items-start gap-3">
                        <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">OPS</span>
                        <div>
                            <h3 class="text-sm font-bold text-forest-900">4. Operational Stability (SOP & Kerapian Alur Operasional)</h3>
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3 pt-1">
                        @for($i = 1; $i <= 5; $i++)
                            <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 cursor-pointer transition text-center">
                                <input type="radio" name="score_ops" value="{{ $i }}" {{ old('score_ops', $survey->score_ops) == $i ? 'checked' : '' }} required class="text-forest-900 focus:ring-delltone mb-2">
                                <span class="text-sm font-black text-forest-900">{{ $i }}</span>
                            </label>
                        @endfor
                    </div>
                </div>

                <!-- 5. WEQ -->
                <div class="space-y-4 pt-6 border-t border-slate-100">
                    <div class="flex items-start gap-3">
                        <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">WEQ</span>
                        <div>
                            <h3 class="text-sm font-bold text-forest-900">5. Work Environment Quality (Iklim Tim & Retensi Staf)</h3>
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3 pt-1">
                        @for($i = 1; $i <= 5; $i++)
                            <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 cursor-pointer transition text-center">
                                <input type="radio" name="score_weq" value="{{ $i }}" {{ old('score_weq', $survey->score_weq) == $i ? 'checked' : '' }} required class="text-forest-900 focus:ring-delltone mb-2">
                                <span class="text-sm font-black text-forest-900">{{ $i }}</span>
                            </label>
                        @endfor
                    </div>
                </div>

                <!-- 6. ECT -->
                <div class="space-y-4 pt-6 border-t border-slate-100">
                    <div class="flex items-start gap-3">
                        <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">ECT</span>
                        <div>
                            <h3 class="text-sm font-bold text-forest-900">6. Economic Performance (Disiplin Kas & Margin Profit)</h3>
                        </div>
                    </div>
                    <div class="grid grid-cols-5 gap-3 pt-1">
                        @for($i = 1; $i <= 5; $i++)
                            <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 cursor-pointer transition text-center">
                                <input type="radio" name="score_ect" value="{{ $i }}" {{ old('score_ect', $survey->score_ect) == $i ? 'checked' : '' }} required class="text-forest-900 focus:ring-delltone mb-2">
                                <span class="text-sm font-black text-forest-900">{{ $i }}</span>
                            </label>
                        @endfor
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between gap-4 pt-4">
                <a href="{{ route('businesses') }}" class="px-6 py-4 rounded-2xl border border-peppermint bg-white text-forest-900 font-bold text-sm hover:bg-frost/30 transition">
                    Batalkan
                </a>
                <button type="submit"
                    class="flex-1 py-4 px-8 bg-forest-900 hover:bg-forest-800 text-white font-black rounded-2xl shadow-xl transition text-base text-center">
                    Simpan Perubahan & Rekalkulasi &rarr;
                </button>
            </div>
        </form>
    </main>

</body>
</html>