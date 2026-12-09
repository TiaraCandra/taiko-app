<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Multi-Usaha - TAIKO & U</title>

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
<body class="bg-[#F8FCF9] text-forest-900 font-sans antialiased min-h-screen flex">

    <aside class="w-64 bg-forest-900 text-white flex flex-col justify-between p-6 shrink-0 min-h-screen sticky top-0">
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
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
                    <span>📊</span> Ringkasan Eksekutif
                </a>
                <a href="{{ route('survey.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
                    <span>📝</span> Asesmen Baru
                </a>
                <a href="{{ route('recommendations') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-frost/80 hover:bg-forest-800 hover:text-white transition">
                    <span>⚠️</span> Titik Kritis & Aksi
                </a>
                <a href="{{ route('businesses') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-forest-800 text-pear border border-peppermint/20 shadow-sm transition">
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

    <main class="flex-1 p-8 lg:p-10 max-w-7xl mx-auto space-y-8 overflow-y-auto flex flex-col justify-between">

        <div class="space-y-8">
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200 text-teal-800 text-sm font-semibold flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <span class="text-teal-600 font-bold">✓</span>
                </div>
            @endif

            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-peppermint/50 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-frost text-forest-800 text-xs font-bold border border-peppermint/60 mb-2">
                        Portofolio & Business Directory
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-forest-900 tracking-tight">Riwayat Seluruh Unit Usaha</h1>
                    <p class="text-sm text-slate-500 mt-1">Bagikan link undangan ke responden, pantau jumlah pengisi, dan kelola data usaha.</p>
                </div>

                <a href="{{ route('survey.create') }}" class="px-6 py-3.5 bg-forest-900 hover:bg-forest-800 text-white font-bold text-sm rounded-xl shadow-lg transition text-center shrink-0">
                    + Daftarkan Usaha Baru
                </a>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-peppermint/50 shadow-sm space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-forest-900">Entitas Bisnis Terdaftar</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Skor dihitung dari rata-rata akumulasi seluruh responden pada usaha terkait.</p>
                    </div>
                    <span class="text-xs font-extrabold text-forest-900 bg-frost px-3 py-1.5 rounded-xl border border-peppermint">
                        Total: {{ $businesses->count() }} Usaha
                    </span>
                </div>

                @if ($businesses->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-frost/40 text-forest-900 text-xs font-bold uppercase tracking-wider border-b border-peppermint/30">
                                <tr>
                                    <th class="p-4 rounded-l-2xl">Nama Bisnis / Brand</th>
                                    <th class="p-4">Sektor Industri</th>
                                    <th class="p-4">Responden</th>
                                    <th class="p-4">Skor Akumulasi</th>
                                    <th class="p-4">Kategori Status</th>
                                    <th class="p-4 rounded-r-2xl text-center">Aksi / Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($businesses as $item)
                                    @php $inviteUrl = route('survey.invite', $item->invite_token); @endphp
                                    <tr class="hover:bg-frost/20 transition">
                                        <td class="p-4 font-bold text-forest-900">
                                            {{ $item->business_name }}
                                            <span class="block text-[11px] font-normal text-slate-400">Update: {{ $item->created_at->format('d M Y') }}</span>
                                        </td>
                                        <td class="p-4 text-slate-600">{{ $item->business_sector }}</td>
                                        <td class="p-4">
                                            <span class="px-2.5 py-1 rounded-lg bg-frost text-forest-900 text-xs font-extrabold">
                                                {{ $item->respondent_count }} Orang
                                            </span>
                                        </td>
                                        <td class="p-4 font-black text-forest-900">{{ $item->total_percentage }}%</td>
                                        <td class="p-4">
                                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold
                                                {{ $item->total_percentage >= 75 ? 'bg-peppermint/50 text-forest-900' : ($item->total_percentage >= 50 ? 'bg-pear text-forest-900' : 'bg-red-100 text-red-700') }}">
                                                {{ $item->health_category }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-center">
                                            <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                                <button type="button" onclick="copyInviteLink('{{ $inviteUrl }}')"
                                                    class="px-3 py-1.5 bg-pear/80 hover:bg-pear text-forest-900 rounded-lg text-xs font-bold transition">
                                                    Link Responden
                                                </button>

                                                <a href="{{ route('dashboard', ['survey_id' => $item->id]) }}"
                                                    class="px-3 py-1.5 bg-forest-900 hover:bg-forest-800 text-white rounded-lg text-xs font-bold transition">
                                                    Dashboard
                                                </a>

                                                <a href="{{ route('survey.edit', $item->id) }}"
                                                    class="px-3 py-1.5 bg-frost border border-peppermint hover:bg-peppermint/40 text-forest-900 rounded-lg text-xs font-bold transition">
                                                    Edit
                                                </a>

                                                <form action="{{ route('survey.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus entri terakhir untuk {{ $item->business_name }}?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-bold transition border border-red-200">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-sm text-slate-500">Belum ada portofolio bisnis yang didaftarkan.</p>
                    </div>
                @endif
            </div>
        </div>

        <footer class="pt-8 pb-4 mt-8 border-t border-peppermint/40 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-4">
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

    <script>
        function copyInviteLink(url) {
            navigator.clipboard.writeText(url).then(() => {
                alert('Link undangan responden berhasil disalin:\n' + url);
            });
        }
    </script>

</body>
</html>