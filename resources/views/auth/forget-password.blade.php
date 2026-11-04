<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - TAIKO & U</title>
    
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
        <!-- Logo Header -->
        <div class="text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-delltone to-peppermint flex items-center justify-center mx-auto shadow-md">
                <span class="text-white font-black text-2xl">T</span>
            </div>
            <h1 class="text-2xl font-black text-forest-900 tracking-tight">Pemulihan Akun</h1>
            <p class="text-xs text-slate-500">Masukkan email Anda untuk menerima kode verifikasi pemulihan sandi via Webhook automasi.</p>
        </div>

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="bg-white p-8 rounded-3xl border border-peppermint/50 shadow-sm space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-forest-800 mb-2">Alamat Email Terdaftar</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="nama@perusahaan.com"
                    class="w-full px-4 py-3.5 rounded-xl border border-peppermint/80 bg-frost/20 text-sm focus:outline-none focus:ring-2 focus:ring-delltone focus:bg-white transition">
            </div>

            <button type="submit"
                class="w-full py-4 bg-forest-900 hover:bg-forest-800 text-white font-bold rounded-2xl shadow-lg transition text-sm">
                Kirim Kode Pemulihan &rarr;
            </button>

            <div class="text-center pt-2">
                <a href="{{ route('login') }}" class="text-xs font-bold text-slate-400 hover:text-forest-900 transition">
                    &larr; Kembali ke Halaman Masuk
                </a>
            </div>
        </form>
    </div>

</body>
</html>