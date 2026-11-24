<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - TAIKO & U</title>
    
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
                            800: '#1e3a2b',
                            900: '#12251b',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-b from-[#F9FCFA] via-[#F4F9F6] to-[#EEF6F2] text-forest-900 font-sans antialiased min-h-screen flex flex-col justify-between p-6">

    <div class="max-w-md w-full mx-auto my-auto py-8">
        <!-- Logo Header -->
        <div class="text-center mb-8">
            <a href="{{ route('landing') }}" class="inline-flex items-center space-x-3 group">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-delltone to-jujube flex items-center justify-center shadow-sm">
                    <span class="text-white font-extrabold text-xl">T</span>
                </div>
                <span class="text-2xl font-extrabold tracking-tight text-forest-900">TAIKO <span class="text-delltone">&</span> U</span>
            </a>
            <h2 class="text-2xl font-extrabold text-forest-900 mt-6 tracking-tight">Daftarkan Usaha Anda</h2>
            <p class="text-sm text-slate-500 mt-1">Mulai evaluasi dan pantau perkembangan organisasi UMKM</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white/95 backdrop-blur-sm border border-peppermint/60 rounded-3xl p-8 shadow-xl shadow-delltone/10">
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tombol Daftar dengan Google -->
            <a href="{{ route('google.login') }}"
                class="w-full py-3 px-4 bg-white hover:bg-slate-50 text-forest-900 font-bold rounded-xl border border-slate-200 shadow-xs transition text-sm flex items-center justify-center gap-3 mb-5">
                <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                </svg>
                <span>Daftar dengan Google</span>
            </a>

            <div class="relative flex items-center pb-5">
                <div class="grow border-t border-slate-200"></div>
                <span class="shrink mx-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">atau isi formulir</span>
                <div class="grow border-t border-slate-200"></div>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                        class="w-full px-4 py-2.5 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition"
                        placeholder="Contoh: Budi Santoso">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-1.5">Email Aktif</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition"
                        placeholder="pemilik@umkm.id">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-1.5">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full px-4 py-2.5 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition"
                        placeholder="Minimal 6 karakter">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-1.5">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="w-full px-4 py-2.5 rounded-xl border border-peppermint/80 bg-frost/20 text-forest-900 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition"
                        placeholder="Ulangi password di atas">
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3.5 px-4 bg-forest-900 hover:bg-forest-800 text-white font-bold rounded-xl shadow-md transition text-sm">
                        Buat Akun Sekarang
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-6 border-t border-slate-100 text-center text-xs text-slate-600">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="font-bold text-delltone hover:underline">Masuk di sini</a>
            </div>
        </div>
    </div>

    <footer class="text-center text-xs text-slate-400 py-4">
        &copy; 2026 TAIKO & U. Platform Analisis Kesehatan Organisasi UMKM.
    </footer>

</body>
</html>