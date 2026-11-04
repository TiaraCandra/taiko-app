<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Sandi Baru - TAIKO & U</title>
    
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
            <h1 class="text-2xl font-black text-forest-900 tracking-tight">Atur Ulang Kata Sandi</h1>
            <p class="text-xs text-slate-500">Masukkan kode verifikasi yang terkirim di Webhook dan buat sandi baru Anda.</p>
        </div>

        @if(session('status'))
            <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200 text-teal-800 text-xs font-semibold">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="bg-white p-8 rounded-3xl border border-peppermint/50 shadow-sm space-y-5">
            @csrf

            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-1">Email Pengguna</label>
                <input type="text" disabled value="{{ $email }}"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm font-semibold">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-1">Kode Verifikasi (Token)</label>
                <input type="text" name="token" required placeholder="Contoh: AB12CD"
                    class="w-full px-4 py-3.5 rounded-xl border border-peppermint/80 bg-frost/20 text-sm font-black tracking-widest uppercase focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
                <p class="text-[10px] text-slate-400 mt-1">Periksa payload <code>reset_code</code> pada layar webhook.site Anda.</p>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-1">Kata Sandi Baru</label>
                <input type="password" name="password" required placeholder="Minimal 6 karakter"
                    class="w-full px-4 py-3.5 rounded-xl border border-peppermint/80 bg-frost/20 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-1">Ulangi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" required placeholder="Konfirmasi kata sandi"
                    class="w-full px-4 py-3.5 rounded-xl border border-peppermint/80 bg-frost/20 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
            </div>

            <button type="submit"
                class="w-full py-4 bg-forest-900 hover:bg-forest-800 text-white font-bold rounded-2xl shadow-lg transition text-sm">
                Perbarui Kata Sandi &rarr;
            </button>
        </form>
    </div>

</body>
</html>