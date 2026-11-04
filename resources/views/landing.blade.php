<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAIKO & U - Analisis Kesehatan Organisasi UMKM</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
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
                            800: '#1e3a2b',
                            900: '#12251b',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .parallax-wrapper {
            perspective: 1000px;
        }
        .parallax-card {
            transition: transform 0.15s ease-out;
            transform-style: preserve-3d;
            will-change: transform;
        }
        .card-gradient-hover {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-gradient-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -10px rgba(132, 191, 147, 0.35);
        }

        /* Subtle Floating Keyframes untuk Badge */
        @keyframes float-slow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(1.5deg); }
        }
        .animate-float {
            animation: float-slow 6s ease-in-out infinite;
        }

        /* Ambient Aurora Drift Animations (Gerakan Sangat Lambat & Samar) */
        @keyframes aurora-1 {
            0%, 100% {
                transform: translate(0px, 0px) scale(1);
            }
            33% {
                transform: translate(70px, -45px) scale(1.18);
            }
            66% {
                transform: translate(-35px, 60px) scale(0.88);
            }
        }
        @keyframes aurora-2 {
            0%, 100% {
                transform: translate(0px, 0px) scale(1);
            }
            33% {
                transform: translate(-80px, 50px) scale(1.12);
            }
            66% {
                transform: translate(45px, -65px) scale(0.92);
            }
        }
        @keyframes aurora-3 {
            0%, 100% {
                transform: translate(0px, 0px) scale(1);
            }
            50% {
                transform: translate(60px, -35px) scale(1.25);
            }
        }
        @keyframes aurora-4 {
            0%, 100% {
                transform: translate(0px, 0px) scale(0.95);
            }
            50% {
                transform: translate(-50px, -40px) scale(1.15);
            }
        }

        .ambient-aurora-1 {
            animation: aurora-1 22s ease-in-out infinite;
            will-change: transform;
        }
        .ambient-aurora-2 {
            animation: aurora-2 26s ease-in-out infinite;
            will-change: transform;
        }
        .ambient-aurora-3 {
            animation: aurora-3 20s ease-in-out infinite;
            will-change: transform;
        }
        .ambient-aurora-4 {
            animation: aurora-4 28s ease-in-out infinite;
            will-change: transform;
        }
    </style>
</head>
<body class="bg-[#F8FCF9] text-forest-900 font-sans antialiased min-h-screen relative overflow-x-hidden selection:bg-peppermint selection:text-forest-900">

    <!-- Ambient Subtle Moving Color Lights (Lapisan Belakang Bergerak Lambat & Samar) -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden opacity-75">
        <!-- Aurora Orb 1: Peppermint Soft Green -->
        <div class="ambient-aurora-1 absolute -top-24 -left-20 w-[38rem] h-[38rem] rounded-full bg-gradient-to-tr from-[#AED9C5]/40 to-[#DDECF1]/50 blur-[110px]"></div>
        
        <!-- Aurora Orb 2: Sparkling Frost & Soft Sky -->
        <div class="ambient-aurora-2 absolute top-1/4 -right-28 w-[42rem] h-[42rem] rounded-full bg-gradient-to-bl from-[#DDECF1]/55 via-[#AED9C5]/30 to-transparent blur-[125px]"></div>
        
        <!-- Aurora Orb 3: Warm Pear Accent -->
        <div class="ambient-aurora-3 absolute top-[55%] left-1/4 w-[34rem] h-[34rem] rounded-full bg-gradient-to-r from-[#F3EEB6]/35 to-[#D4DB74]/20 blur-[130px]"></div>
        
        <!-- Aurora Orb 4: Delltone Calming Green -->
        <div class="ambient-aurora-4 absolute bottom-0 right-1/4 w-[40rem] h-[40rem] rounded-full bg-gradient-to-t from-[#84BF93]/25 via-[#DDECF1]/30 to-transparent blur-[120px]"></div>
    </div>

    <!-- Parallax Mouse Scroll Blobs (Lapisan Kedalaman Dinamis) -->
    <div id="blob-1" class="absolute top-10 left-10 w-96 h-96 bg-peppermint/15 rounded-full blur-3xl pointer-events-none transition-transform duration-200 z-0"></div>
    <div id="blob-2" class="absolute top-40 right-10 w-[30rem] h-[30rem] bg-frost/30 rounded-full blur-3xl pointer-events-none transition-transform duration-200 z-0"></div>

    <!-- Top Navigation -->
    <header class="sticky top-0 z-50 bg-[#F8FCF9]/80 backdrop-blur-md border-b border-peppermint/40">
        <nav class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-delltone to-jujube flex items-center justify-center shadow-sm">
                    <span class="text-white font-extrabold text-lg">T</span>
                </div>
                <span class="text-2xl font-extrabold tracking-tight text-forest-900">TAIKO <span class="text-delltone">&</span> U</span>
            </div>
            
            <div class="flex items-center space-x-3">
                <a href="{{ route('login') }}" class="px-5 py-2.5 text-sm font-semibold text-forest-800 hover:text-forest-900 transition">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-bold text-white bg-forest-900 hover:bg-forest-800 rounded-xl shadow-sm transition">
                    Mulai Sekarang
                </a>
            </div>
        </nav>
    </header>

    <main class="relative z-10">
        <!-- Hero Section with Mouse Parallax Trigger Container -->
        <section id="hero-container" class="max-w-7xl mx-auto px-6 pt-16 pb-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Text Column -->
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-frost/80 backdrop-blur-sm border border-peppermint/60 text-forest-800 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-jujube animate-pulse"></span>
                        Platform Analisis Kesehatan Organisasi UMKM
                    </div>
                    
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-forest-900 tracking-tight leading-[1.15]">
                        Kenali kondisi organisasi UMKM dengan lebih mudah.
                    </h1>
                    
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                        TAIKO & U membantu UMKM memahami kondisi internal organisasi melalui data kuesioner yang divisualisasikan menjadi dashboard sederhana, informatif, dan mudah dipahami.
                    </p>
                    
                    <div class="flex flex-wrap items-center gap-4 pt-3">
                        <a href="{{ route('register') }}" class="px-7 py-3.5 text-sm font-bold text-white bg-forest-900 hover:bg-forest-800 rounded-xl shadow-lg shadow-forest-900/15 transition">
                            Mulai Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="px-7 py-3.5 text-sm font-bold text-forest-800 bg-white/90 backdrop-blur-sm border border-peppermint hover:bg-frost/40 rounded-xl shadow-sm transition">
                            Masuk
                        </a>
                    </div>
                </div>

                <!-- Hero Graphic Card Preview with Parallax 3D Effect -->
                <div class="lg:col-span-6 flex justify-center parallax-wrapper">
                    <div id="parallax-target" class="w-full max-w-md bg-white/95 backdrop-blur-md rounded-3xl p-7 shadow-2xl shadow-delltone/20 border border-peppermint/60 relative parallax-card">
                        
                        <!-- Mini Floating Badge 3D Pop-out -->
                        <div class="absolute -top-4 -right-4 bg-forest-900 text-white text-[11px] font-bold px-3.5 py-1.5 rounded-xl shadow-lg border border-peppermint/30 flex items-center gap-1.5 animate-float" style="transform: translateZ(30px);">
                            <span class="w-2 h-2 rounded-full bg-jujube"></span> Live Monitoring
                        </div>

                        <div class="flex items-center justify-between mb-8" style="transform: translateZ(20px);">
                            <div class="flex space-x-2">
                                <span class="w-3 h-3 rounded-full bg-peppermint"></span>
                                <span class="w-3 h-3 rounded-full bg-delltone/60"></span>
                                <span class="w-3 h-3 rounded-full bg-jujube/60"></span>
                            </div>
                            <span class="text-xs font-bold text-delltone tracking-wider uppercase">Visual Health Metric</span>
                        </div>
                        
                        <div class="h-60 rounded-2xl bg-frost/50 p-6 flex items-end justify-between gap-3 border border-peppermint/30 shadow-inner" style="transform: translateZ(25px);">
                            <div class="w-full bg-peppermint/80 rounded-t-lg h-[40%] transition-all"></div>
                            <div class="w-full bg-delltone rounded-t-lg h-[65%] transition-all"></div>
                            <div class="w-full bg-forest-800 rounded-t-lg h-[92%] transition-all shadow-md"></div>
                            <div class="w-full bg-jujube rounded-t-lg h-[50%] transition-all"></div>
                            <div class="w-full bg-avocado rounded-t-lg h-[75%] transition-all"></div>
                        </div>

                        <div class="mt-6 flex items-center justify-between" style="transform: translateZ(20px);">
                            <div>
                                <p class="text-xs text-slate-400 font-medium">Status Indeks</p>
                                <p class="text-base font-extrabold text-forest-900">Kategori Sehat Optimal</p>
                            </div>
                            <span class="px-3.5 py-1.5 bg-pear/90 border border-avocado text-forest-900 text-xs font-bold rounded-lg shadow-sm">
                                Skor 88.4%
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="max-w-7xl mx-auto px-6 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 p-8 rounded-3xl bg-white/90 backdrop-blur-sm border border-peppermint/40 shadow-sm">
                <div>
                    <p class="text-3xl md:text-4xl font-extrabold text-forest-900">428</p>
                    <p class="text-xs md:text-sm font-medium text-slate-500 mt-1">UMKM dianalisis</p>
                </div>
                <div>
                    <p class="text-3xl md:text-4xl font-extrabold text-forest-900">6</p>
                    <p class="text-xs md:text-sm font-medium text-slate-500 mt-1">Faktor organisasi dinilai</p>
                </div>
                <div>
                    <p class="text-3xl md:text-4xl font-extrabold text-forest-900">2.34%</p>
                    <p class="text-xs md:text-sm font-medium text-slate-500 mt-1">UMKM kategori sehat</p>
                </div>
                <div>
                    <p class="text-3xl md:text-4xl font-extrabold text-forest-900">4+</p>
                    <p class="text-xs md:text-sm font-medium text-slate-500 mt-1">Visualisasi utama</p>
                </div>
            </div>
        </section>

        <!-- Value Proposition Section -->
        <section class="max-w-7xl mx-auto px-6 py-16">
            <div class="max-w-2xl mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-delltone">Kenapa TAIKO & U?</span>
                <h2 class="text-3xl font-extrabold text-forest-900 tracking-tight mt-2">
                    Membantu mengetahui persentase kesehatan organisasi & UMKM milikmu!
                </h2>
                <p class="text-slate-600 mt-3 text-sm md:text-base">
                    TAIKO & U dirancang agar pengguna tidak hanya melihat angka mentah, tetapi juga memahami kondisi organisasi serta rekomendasi perbaikan terarah.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-8 bg-white/95 backdrop-blur-sm rounded-2xl border border-peppermint/40 shadow-sm card-gradient-hover">
                    <div class="w-12 h-12 rounded-xl bg-frost flex items-center justify-center text-forest-900 font-bold mb-5 border border-peppermint">
                        📋
                    </div>
                    <h3 class="text-lg font-bold text-forest-900">Berbasis Kuesioner</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Pengukuran dilakukan melalui data kuesioner sehingga kondisi organisasi dapat dinilai secara lebih terstruktur dan objektif.
                    </p>
                </div>

                <div class="p-8 bg-white/95 backdrop-blur-sm rounded-2xl border border-peppermint/40 shadow-sm card-gradient-hover">
                    <div class="w-12 h-12 rounded-xl bg-frost flex items-center justify-center text-forest-900 font-bold mb-5 border border-peppermint">
                        📊
                    </div>
                    <h3 class="text-lg font-bold text-forest-900">Visualisasi Intuitif</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Data disajikan dalam bentuk chart visual sehingga pola, perbandingan, dan area kritis mudah diidentifikasi seketika.
                    </p>
                </div>

                <div class="p-8 bg-white/95 backdrop-blur-sm rounded-2xl border border-peppermint/40 shadow-sm card-gradient-hover">
                    <div class="w-12 h-12 rounded-xl bg-frost flex items-center justify-center text-forest-900 font-bold mb-5 border border-peppermint">
                        💡
                    </div>
                    <h3 class="text-lg font-bold text-forest-900">Rekomendasi Perbaikan</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Hasil analisis dilengkapi arahan perbaikan strategis agar pemilik usaha dapat langsung menentukan prioritas evaluasi.
                    </p>
                </div>
            </div>
        </section>

        <!-- 6 Faktor Organisasi Grid -->
        <section class="max-w-7xl mx-auto px-6 py-16">
            <div class="max-w-2xl mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-delltone">Faktor yang Dinilai</span>
                <h2 class="text-3xl font-extrabold text-forest-900 tracking-tight mt-2">
                    Analisis dilakukan pada 6 faktor kesehatan organisasi.
                </h2>
                <p class="text-slate-600 mt-3 text-sm md:text-base">
                    Mulai dari nilai internal, kepemimpinan, kesiapan fasilitas, hingga daya tahan finansial bisnis.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- 1: Organizational Values -->
                <div class="p-7 rounded-2xl bg-white/95 backdrop-blur-sm border border-peppermint/50 shadow-sm card-gradient-hover">
                    <span class="inline-block px-3 py-1 text-xs font-bold text-forest-900 bg-frost rounded-lg border border-peppermint/60 mb-4">OV</span>
                    <h3 class="text-lg font-bold text-forest-900">Organizational Values</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Menilai nilai organisasi, budaya kerja, dan arah yang menjadi dasar perilaku anggota.
                    </p>
                </div>

                <!-- 2: Leadership -->
                <div class="p-7 rounded-2xl bg-white/95 backdrop-blur-sm border border-peppermint/50 shadow-sm card-gradient-hover">
                    <span class="inline-block px-3 py-1 text-xs font-bold text-forest-900 bg-frost rounded-lg border border-peppermint/60 mb-4">LDI</span>
                    <h3 class="text-lg font-bold text-forest-900">Leadership</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Menilai kualitas kepemimpinan dalam mengarahkan, mengambil keputusan, dan mengelola tim.
                    </p>
                </div>

                <!-- 3: Infrastructure -->
                <div class="p-7 rounded-2xl bg-white/95 backdrop-blur-sm border border-peppermint/50 shadow-sm card-gradient-hover">
                    <span class="inline-block px-3 py-1 text-xs font-bold text-forest-900 bg-frost rounded-lg border border-peppermint/60 mb-4">INS</span>
                    <h3 class="text-lg font-bold text-forest-900">Infrastructure</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Menilai kesiapan sumber daya, fasilitas, dan dukungan yang membantu aktivitas organisasi.
                    </p>
                </div>

                <!-- 4: Operational Stability -->
                <div class="p-7 rounded-2xl bg-white/95 backdrop-blur-sm border border-peppermint/50 shadow-sm card-gradient-hover">
                    <span class="inline-block px-3 py-1 text-xs font-bold text-forest-900 bg-frost rounded-lg border border-peppermint/60 mb-4">OPS</span>
                    <h3 class="text-lg font-bold text-forest-900">Operational Stability</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Menilai kestabilan proses kerja, konsistensi operasional, dan keteraturan sistem kerja.
                    </p>
                </div>

                <!-- 5: Work Environment Quality -->
                <div class="p-7 rounded-2xl bg-white/95 backdrop-blur-sm border border-peppermint/50 shadow-sm card-gradient-hover">
                    <span class="inline-block px-3 py-1 text-xs font-bold text-forest-900 bg-frost rounded-lg border border-peppermint/60 mb-4">WEQ</span>
                    <h3 class="text-lg font-bold text-forest-900">Work Environment Quality</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Menilai kualitas lingkungan kerja, kenyamanan, dan hubungan kerja dalam organisasi.
                    </p>
                </div>

                <!-- 6: Economic Performance -->
                <div class="p-7 rounded-2xl bg-white/95 backdrop-blur-sm border border-peppermint/50 shadow-sm card-gradient-hover">
                    <span class="inline-block px-3 py-1 text-xs font-bold text-forest-900 bg-frost rounded-lg border border-peppermint/60 mb-4">ECT</span>
                    <h3 class="text-lg font-bold text-forest-900">Economic Performance</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Menilai kondisi kinerja ekonomi, hasil usaha, dan kemampuan organisasi untuk berkembang.
                    </p>
                </div>
            </div>
        </section>

        <!-- Bottom CTA -->
        <section class="max-w-7xl mx-auto px-6 py-12">
            <div class="rounded-3xl p-10 md:p-14 text-center bg-gradient-to-r from-forest-900 via-forest-800 to-forest-900 text-white shadow-xl relative overflow-hidden">
                <div class="relative z-10 max-w-2xl mx-auto">
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Siap melihat kondisi organisasi UMKM secara visual?
                    </h2>
                    <p class="text-frost/80 mt-3 text-sm sm:text-base leading-relaxed">
                        Masuk ke dashboard untuk melihat ringkasan data, visualisasi faktor, distribusi kategori, dan rekomendasi perbaikan organisasi.
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-4 mt-8">
                        <a href="{{ route('register') }}" class="px-7 py-3.5 text-sm font-bold text-forest-900 bg-pear hover:bg-avocado rounded-xl shadow-md transition">
                            Mulai Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="px-7 py-3.5 text-sm font-bold text-white border border-peppermint/40 hover:bg-white/10 rounded-xl transition">
                            Masuk
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="max-w-7xl mx-auto px-6 py-8 text-center text-xs text-slate-400 relative z-10">
        &copy; 2026 TAIKO & U. Platform Analisis Kesehatan Organisasi UMKM.
    </footer>

    <!-- Parallax Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const hero = document.getElementById('hero-container');
            const card = document.getElementById('parallax-target');
            const blob1 = document.getElementById('blob-1');
            const blob2 = document.getElementById('blob-2');

            // 1. Mouse Tilt 3D Parallax
            if (hero && card) {
                hero.addEventListener('mousemove', (e) => {
                    const rect = hero.getBoundingClientRect();
                    const x = e.clientX - rect.left - rect.width / 2;
                    const y = e.clientY - rect.top - rect.height / 2;

                    const rotateX = (-(y / rect.height) * 16).toFixed(2);
                    const rotateY = ((x / rect.width) * 16).toFixed(2);

                    card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
                });

                hero.addEventListener('mouseleave', () => {
                    card.style.transform = 'rotateX(0deg) rotateY(0deg)';
                    card.style.transition = 'transform 0.4s ease-out';
                });

                hero.addEventListener('mouseenter', () => {
                    card.style.transition = 'transform 0.1s ease-out';
                });
            }

            // 2. Scroll Parallax untuk Blobs
            window.addEventListener('scroll', () => {
                const scrollY = window.scrollY;
                if (blob1) blob1.style.transform = `translateY(${scrollY * 0.18}px)`;
                if (blob2) blob2.style.transform = `translateY(${scrollY * -0.12}px)`;
            });
        });
    </script>
</body>
</html>