<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - TAIKO & U</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        pear: '#F3EEB6',
                        delltone: '#84BF93',
                        peppermint: '#AED9C5',
                        frost: '#DDECF1',
                        forest: { 800: '#153e32', 900: '#0e2b22' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F8FCF9] text-forest-900 font-sans antialiased min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md space-y-8">
        <div class="text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-delltone to-peppermint flex items-center justify-center mx-auto shadow-md">
                <span class="text-white font-black text-2xl">T</span>
            </div>
            <h1 class="text-2xl font-black text-forest-900 tracking-tight">Selamat Datang Kembali</h1>
            <p class="text-xs text-slate-500">Masuk untuk melihat riwayat analisis UMKM Anda</p>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200 text-teal-800 text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white p-8 rounded-3xl border border-peppermint/50 shadow-sm space-y-5">
            <!-- Tombol Login dengan Google -->
            <a href="{{ route('google.login') }}"
                class="w-full py-3.5 px-4 bg-white hover:bg-slate-50 text-forest-900 font-bold rounded-2xl border border-slate-200 shadow-xs transition text-sm flex items-center justify-center gap-3">
                <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                </svg>
                <span>Masuk dengan Google</span>
            </a>

            <div class="relative flex items-center py-1">
                <div class="grow border-t border-slate-200"></div>
                <span class="shrink mx-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">atau dengan email</span>
                <div class="grow border-t border-slate-200"></div>
            </div>

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="nama@email.com"
                        class="w-full px-4 py-3.5 rounded-xl border border-peppermint/80 bg-frost/20 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-forest-800">Password</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-bold text-delltone hover:underline">
                            Lupa password?
                        </a>
                    </div>
                    <input type="password" name="password" required
                        placeholder="••••••••"
                        class="w-full px-4 py-3.5 rounded-xl border border-peppermint/80 bg-frost/20 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded text-forest-900 focus:ring-delltone border-slate-300">
                    <label for="remember" class="ml-2 text-xs text-slate-500 font-medium">Ingat saya</label>
                </div>

                <button type="submit"
                    class="w-full py-4 bg-forest-900 hover:bg-forest-800 text-white font-bold rounded-2xl shadow-lg transition text-sm">
                    Masuk ke Akun
                </button>

                <div class="text-center pt-2">
                    <p class="text-xs text-slate-500">
                        Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-forest-900 hover:underline">Daftar sekarang</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

</body>
</html>