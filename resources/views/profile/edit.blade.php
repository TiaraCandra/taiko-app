<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna - TAIKO & U</title>
    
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
<body class="bg-[#F8FCF9] text-forest-900 font-sans antialiased min-h-screen flex">

    <!-- Sidebar Drawer Navigasi -->
    <aside class="w-64 bg-forest-900 text-white flex flex-col justify-between p-6 shrink-0 min-h-screen sticky top-0">
        <div class="space-y-8">
            <div>
                <a href="{{ route('landing') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-delltone to-peppermint flex items-center justify-center shadow-md">
                        <span class="text-white font-extrabold text-xl">T</span>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight block">TAIKO & U</span>
                        <span class="text-[10px] text-peppermint/80 uppercase font-bold tracking-wider">Pengaturan Akun</span>
                    </div>
                </a>
            </div>

            <nav class="space-y-1.5 text-sm font-semibold">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
                    <span>📊</span> Ringkasan Eksekutif
                </a>
                <a href="{{ route('survey.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
                    <span>📝</span> Asesmen Baru
                </a>
                <a href="{{ route('recommendations') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
                    <span>⚠️</span> Titik Kritis & Aksi
                </a>
                <a href="{{ route('businesses') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
                    <span>📂</span> Riwayat Multi-Usaha
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-forest-800 text-pear border border-peppermint/20 shadow-sm transition">
                    <span>👤</span> Profil Pengguna
                </a>
            </nav>
        </div>

        <div class="pt-6 border-t border-forest-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-red-500/10 hover:bg-red-500/20 text-red-300 font-bold text-xs transition flex items-center justify-center gap-2">
                    <span>🚪</span> Keluar dari Sesi
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama Profil -->
    <main class="flex-1 p-8 lg:p-10 max-w-4xl mx-auto space-y-8 overflow-y-auto">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-frost text-forest-800 text-xs font-bold border border-peppermint mb-2">
                Manajemen Identitas
            </span>
            <h1 class="text-3xl font-extrabold text-forest-900 tracking-tight">Profil & Keamanan Akun</h1>
            <p class="text-sm text-slate-500 mt-1">Perbarui nama pengguna, alamat email, atau ganti kata sandi login Anda.</p>
        </div>

        @if(session('success'))
            <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200 text-teal-800 text-sm font-semibold flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <span class="text-teal-600 font-bold">✓</span>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm font-semibold">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Informasi Dasar -->
            <div class="p-8 bg-white rounded-3xl border border-peppermint/50 shadow-sm space-y-6">
                <h2 class="text-lg font-bold text-forest-900 border-b border-slate-100 pb-3">Informasi Akun</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                    </div>
                </div>
            </div>

            <!-- Ganti Password -->
            <div class="p-8 bg-white rounded-3xl border border-peppermint/50 shadow-sm space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-forest-900">Perbarui Kata Sandi</h2>
                    <p class="text-xs text-slate-400 mt-1">Kosongkan bagian ini jika tidak ingin mengubah kata sandi.</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">Password Saat Ini</label>
                        <input type="password" name="current_password" placeholder="Masukkan password lama"
                            class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">Password Baru</label>
                            <input type="password" name="new_password" placeholder="Minimal 6 karakter"
                                class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">Konfirmasi Password Baru</label>
                            <input type="password" name="new_password_confirmation" placeholder="Ulangi password baru"
                                class="w-full px-4 py-3 rounded-xl border border-peppermint/80 bg-frost/20 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit"
                class="w-full py-4 bg-forest-900 hover:bg-forest-800 text-white font-bold rounded-2xl shadow-lg transition text-sm">
                Simpan Perubahan Profil
            </button>
        </form>
    </main>

</body>
</html>