<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Kuesioner - {{ $businessName }} | TAIKO & U</title>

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

    <header class="bg-white/95 backdrop-blur-md border-b border-peppermint/40 sticky top-0 z-40">
        <div class="max-w-4xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-delltone to-jujube flex items-center justify-center shadow-sm">
                    <span class="text-white font-extrabold text-lg">T</span>
                </div>
                <div>
                    <span class="text-2xl font-extrabold tracking-tight text-forest-900 block leading-tight">TAIKO <span class="text-delltone">&</span> U</span>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Respondent Invite Form</span>
                </div>
            </a>
            <span class="px-3 py-1 rounded-full bg-frost border border-peppermint/60 text-forest-800 text-xs font-bold">
                {{ $businessName }}
            </span>
        </div>
    </header>

    <!-- Pop-Up Modal Ucapan Terima Kasih -->
    <div id="thankYouModal" class="{{ session('thank_you_modal') ? 'flex' : 'hidden' }} fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs items-center justify-center p-4">
        <div class="bg-white max-w-md w-full rounded-3xl border border-peppermint p-8 shadow-2xl text-center space-y-5">
            <div class="w-16 h-16 rounded-2xl bg-peppermint/50 text-forest-900 text-3xl flex items-center justify-center mx-auto font-black">
                ✓
            </div>
            <div class="space-y-2">
                <h2 class="text-2xl font-extrabold text-forest-900">Terima Kasih Banyak!</h2>
                <p id="thankYouText" class="text-sm text-slate-600 leading-relaxed">
                    {{ session('thank_you_modal') ?: 'Jawaban Anda sudah tercatat secara valid dan tidak dapat diisi ulang pada tautan ini.' }}
                </p>
            </div>
            <button type="button" onclick="closeThankYouModal()" class="w-full py-3.5 px-6 bg-forest-900 hover:bg-forest-800 text-white font-bold text-sm rounded-2xl transition">
                Tutup Pop-Up
            </button>
        </div>
    </div>

    <main class="max-w-4xl mx-auto px-6 py-10 space-y-8">
        @if(session('already_submitted'))
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-sm font-semibold">
                {{ session('already_submitted') }}
            </div>
        @endif

        <div class="p-8 bg-white rounded-3xl border border-peppermint/50 shadow-sm space-y-2">
            <span class="inline-block px-3.5 py-1 rounded-full bg-frost border border-peppermint/60 text-forest-800 text-xs font-bold">
                Undangan Pengisian Kuesioner Responden (Batas 1x Pengisian)
            </span>
            <h1 class="text-3xl font-extrabold text-forest-900 tracking-tight">{{ $businessName }}</h1>
            <p class="text-slate-600 text-sm leading-relaxed">
                Sektor: <strong>{{ $businessSector }}</strong>. Setiap responden hanya dapat mengisi 1 kali agar hasil akumulasi tetap valid.
            </p>
        </div>

        <!-- Card Status Jika Sudah Pernah Mengisi -->
        <div id="lockedNotice" class="{{ $alreadySubmittedCookie ? 'block' : 'hidden' }} p-8 bg-white rounded-3xl border border-peppermint shadow-sm text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-frost text-forest-900 font-black text-xl flex items-center justify-center mx-auto">
                ✓
            </div>
            <h2 class="text-xl font-extrabold text-forest-900">Kuesioner Sudah Diisi</h2>
            <p class="text-sm text-slate-600 max-w-lg mx-auto leading-relaxed">
                Terima kasih banyak! Respons Anda untuk <strong>{{ $businessName }}</strong> sudah tercatat. Untuk menjaga validitas data, tautan ini hanya menerima 1 kali pengisian per responden.
            </p>
        </div>

        <form id="inviteSurveyForm" action="{{ route('survey.invite.store', $token) }}" method="POST" class="{{ $alreadySubmittedCookie ? 'hidden' : 'block' }} space-y-8">
            @csrf

            <div class="p-8 bg-white rounded-3xl border border-peppermint/50 shadow-sm space-y-6">
                <h2 class="text-lg font-bold text-forest-900 border-b border-slate-100 pb-4">Identitas Responden</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">
                            Nama Responden <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="respondent_name" required value="{{ old('respondent_name') }}"
                            class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition"
                            placeholder="Contoh: Budi Santoso">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">
                            Email (Opsional)
                        </label>
                        <input type="email" name="respondent_email" value="{{ old('respondent_email') }}"
                            class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition"
                            placeholder="nama@email.com">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">
                            Peran / Divisi (Opsional)
                        </label>
                        <input type="text" name="respondent_role" value="{{ old('respondent_role') }}"
                            class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition"
                            placeholder="Contoh: Operasional / Kasir">
                    </div>
                </div>
            </div>

            <div class="p-8 bg-white rounded-3xl border border-peppermint/50 shadow-sm space-y-10">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-lg font-bold text-forest-900">Penilaian 6 Pilar Organisasi</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Skala 1 (Sangat Rendah) sampai 5 (Sangat Baik).</p>
                    </div>
                    <span class="text-xs font-extrabold text-delltone bg-frost px-3 py-1 rounded-lg border border-peppermint">
                        Skala Likert 1 - 5
                    </span>
                </div>

                @php
                    $factors = [
                        ['name' => 'score_ov', 'code' => 'OV', 'title' => '1. Organizational Values (Budaya Kerja & Komitmen)', 'labels' => [1 => 'Tidak ada/tidak jelas', 2 => 'Kurang komitmen', 3 => 'Cukup taat', 4 => 'Inisiatif baik', 5 => 'Solid & mandiri']],
                        ['name' => 'score_ldi', 'code' => 'LDI', 'title' => '2. Leadership (Kepemimpinan & Keputusan Krisis)', 'labels' => [1 => 'Pasif/bingung', 2 => 'Sering terlambat', 3 => 'Cukup solutif', 4 => 'Tegas & jelas', 5 => 'Strategis & mengayomi']],
                        ['name' => 'score_ins', 'code' => 'INS', 'title' => '3. Infrastructure (Kesiapan Alat & Fasilitas)', 'labels' => [1 => 'Sering macet', 2 => 'Terbatas/rusak', 3 => 'Standar cukup', 4 => 'Terawat & mendukung', 5 => 'Lengkap & efisien']],
                        ['name' => 'score_ops', 'code' => 'OPS', 'title' => '4. Operational Stability (SOP & Kerapian Alur)', 'labels' => [1 => 'Bergantung owner', 2 => 'Sering miss', 3 => 'Cukup mandiri', 4 => 'SOP tertulis rapi', 5 => 'Terkontrol & konsisten']],
                        ['name' => 'score_weq', 'code' => 'WEQ', 'title' => '5. Work Environment Quality (Iklim Kerja & Retensi)', 'labels' => [1 => 'Kurang kondusif', 2 => 'Sering gesekan', 3 => 'Profesional standar', 4 => 'Hangat & saling bantu', 5 => 'Kompak & loyalitas tinggi']],
                        ['name' => 'score_ect', 'code' => 'ECT', 'title' => '6. Economic Performance (Arus Kas & Daya Tahan)', 'labels' => [1 => 'Sering tekor', 2 => 'Pencatatan kurang rapi', 3 => 'Teratur/margin tipis', 4 => 'Profit & rapi', 5 => 'Kuat & berkelanjutan']],
                    ];
                @endphp

                @foreach($factors as $index => $factor)
                    <div class="space-y-4 {{ $index > 0 ? 'pt-6 border-t border-slate-100' : '' }}">
                        <div class="flex items-start gap-3">
                            <span class="px-2.5 py-1 bg-frost text-forest-900 text-xs font-black rounded-lg border border-peppermint">{{ $factor['code'] }}</span>
                            <h3 class="text-sm font-bold text-forest-900">{{ $factor['title'] }}</h3>
                        </div>
                        <div class="grid grid-cols-5 gap-3 pt-1">
                            @foreach($factor['labels'] as $score => $desc)
                                <label class="flex flex-col items-center justify-between p-3.5 rounded-2xl border border-peppermint/60 bg-frost/20 hover:bg-peppermint/30 hover:border-delltone cursor-pointer transition text-center group">
                                    <input type="radio" name="{{ $factor['name'] }}" value="{{ $score }}" required class="text-forest-900 focus:ring-delltone mb-2">
                                    <span class="text-sm font-black text-forest-900 group-hover:text-forest-700">{{ $score }}</span>
                                    <span class="text-[10px] text-slate-500 mt-1 leading-tight">{{ $desc }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="submit" class="w-full py-4 px-8 bg-forest-900 hover:bg-forest-800 text-white font-black rounded-2xl shadow-xl shadow-forest-900/10 transition text-base text-center">
                Kirim Jawaban Responden &rarr;
            </button>
        </form>
    </main>

    <script>
        const inviteKey = 'taiko_invited_{{ $token }}';
        const formEl = document.getElementById('inviteSurveyForm');
        const noticeEl = document.getElementById('lockedNotice');
        const modalEl = document.getElementById('thankYouModal');

        function lockInviteForm() {
            if (formEl) formEl.classList.add('hidden');
            if (noticeEl) noticeEl.classList.remove('hidden');
        }

        function closeThankYouModal() {
            if (modalEl) {
                modalEl.classList.add('hidden');
                modalEl.classList.remove('flex');
            }
        }

        @if(session('thank_you_modal'))
            localStorage.setItem(inviteKey, '1');
            lockInviteForm();
        @elseif($alreadySubmittedCookie)
            localStorage.setItem(inviteKey, '1');
            lockInviteForm();
        @else
            if (localStorage.getItem(inviteKey) === '1') {
                lockInviteForm();
            }
        @endif

        if (formEl) {
            formEl.addEventListener('submit', function () {
                localStorage.setItem(inviteKey, '1');
            });
        }
    </script>
</body>
</html>