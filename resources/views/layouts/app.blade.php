<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AksaraKurasi — Kurasi Fiksi, Nonfiksi & SPK SAW')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#faf8f5] text-stone-900 flex flex-col min-h-screen antialiased">

    <div class="bg-[#1b4332] text-stone-100 text-[11px] print:hidden">
        <div class="max-w-7xl mx-auto px-6 py-2 flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-3">
                <span class="font-semibold tracking-wide">AksaraKurasi Literary Atelier</span>
                <span class="hidden sm:inline text-emerald-600">|</span>
                <span class="hidden sm:inline text-emerald-200">Rekomendasi Buku Fiksi &amp; Nonfiksi Berbasis Metode SAW</span>
            </div>
            <div>
                @auth
                    <span class="text-amber-200 font-semibold">Pembaca: {{ auth()->user()->name }}</span>
                @else
                    <span class="text-emerald-200">Login untuk menyimpan riwayat perhitungan SAW</span>
                @endauth
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-xs border-b border-stone-200 print:hidden">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between gap-4">

            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <span class="w-9 h-9 rounded-full bg-[#1b4332] text-amber-200 font-serif italic font-bold flex items-center justify-center text-lg">A</span>
                <div>
                    <span class="font-serif italic font-bold text-2xl tracking-tight text-[#1b4332] block leading-none">AksaraKurasi</span>
                    <span class="text-[9px] uppercase tracking-[0.24em] text-[#b07d48] font-bold">Literary Decision Engine</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-6 text-[11px] font-bold uppercase tracking-[0.15em] text-stone-700">
                <a href="{{ route('home') }}" class="hover:text-[#1b4332] transition">Beranda</a>

                <a href="{{ route('home') }}#simulator-saw" class="text-[#b07d48] hover:text-[#1b4332] transition">
                    Simulator SAW
                </a>

                <!-- Dropdown Fiksi (9 Genre) -->
                <div class="relative group py-6">
                    <button type="button" class="flex items-center gap-1 hover:text-[#1b4332] transition uppercase tracking-[0.15em] cursor-pointer">
                        <span>Fiksi</span>
                        <svg class="w-3 h-3 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="absolute left-0 top-full w-72 bg-[#faf8f5] border border-stone-200 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 py-2 z-50">
                        <a href="{{ route('home', ['kategori' => 'Fiksi']) }}#katalog-buku" class="block px-5 py-2 text-[10px] font-extrabold uppercase tracking-widest text-[#1b4332] border-b border-stone-200">
                            Semua Koleksi Fiksi →
                        </a>
                        @foreach(\App\Models\Buku::GENRE_MAP['Fiksi'] as $gf)
                            <a href="{{ route('home', ['kategori' => 'Fiksi', 'genre' => $gf]) }}#katalog-buku"
                               class="block px-5 py-2 text-[11px] font-medium normal-case tracking-normal text-stone-700 hover:bg-white hover:text-[#1b4332]">
                                {{ $gf }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Dropdown Nonfiksi (8 Genre) -->
                <div class="relative group py-6">
                    <button type="button" class="flex items-center gap-1 hover:text-[#1b4332] transition uppercase tracking-[0.15em] cursor-pointer">
                        <span>Nonfiksi</span>
                        <svg class="w-3 h-3 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="absolute left-0 top-full w-72 bg-[#faf8f5] border border-stone-200 shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 py-2 z-50">
                        <a href="{{ route('home', ['kategori' => 'Nonfiksi']) }}#katalog-buku" class="block px-5 py-2 text-[10px] font-extrabold uppercase tracking-widest text-[#b07d48] border-b border-stone-200">
                            Semua Koleksi Nonfiksi →
                        </a>
                        @foreach(\App\Models\Buku::GENRE_MAP['Nonfiksi'] as $gn)
                            <a href="{{ route('home', ['kategori' => 'Nonfiksi', 'genre' => $gn]) }}#katalog-buku"
                               class="block px-5 py-2 text-[11px] font-medium normal-case tracking-normal text-stone-700 hover:bg-white hover:text-[#1b4332]">
                                {{ $gn }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @auth
                    <a href="{{ route('spk.riwayat') }}" class="hover:text-[#1b4332] transition">Riwayat SAW</a>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="bg-[#b07d48] text-white px-3.5 py-1.5 rounded-full hover:bg-[#8f6234] transition">
                            Dashboard Admin
                        </a>
                    @endif
                @endauth
            </nav>

            <div class="flex items-center gap-4">
                <form action="{{ route('home') }}#katalog-buku" method="GET" class="hidden sm:flex items-center border-b border-stone-300 focus-within:border-[#1b4332] pb-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Judul / penulis..."
                           class="bg-transparent text-xs text-stone-900 placeholder-stone-400 focus:outline-none w-32 md:w-40">
                    <button type="submit" class="text-stone-500 hover:text-[#1b4332] cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </form>

                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-[11px] font-bold uppercase tracking-wider text-stone-600 hover:text-red-600 cursor-pointer">Logout</button>
                    </form>
                @else
                    <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-wider">
                        <a href="{{ route('login') }}" class="text-stone-700 hover:text-[#1b4332]">Login</a>
                        <a href="{{ route('register') }}" class="bg-[#1b4332] hover:bg-[#122e22] text-white px-4 py-2 rounded-full">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">@yield('content')</main>

    <footer class="bg-stone-900 text-stone-300 text-xs mt-20 print:hidden">
        <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-8 border-b border-stone-800">
            <div class="space-y-3 md:col-span-2">
                <span class="font-serif italic font-bold text-2xl text-white">AksaraKurasi</span>
                <p class="text-stone-400 max-w-md leading-relaxed">
                    Kurasi literatur Fiksi &amp; Nonfiksi berbasis Sistem Penunjang Keputusan Simple Additive Weighting (SAW) untuk menimbang kesesuaian genre, harga, rating, dan tingkat kesulitan bacaan.
                </p>
            </div>
            <div class="space-y-2">
                <h4 class="font-bold uppercase tracking-widest text-white text-[11px]">Klasifikasi Koleksi</h4>
                <ul class="space-y-1.5 text-stone-400">
                    <li>9 Sub-Genre Fiksi (Sastra, Sejarah, Sci-Fi, dll)</li>
                    <li>8 Sub-Genre Nonfiksi (Filsafat, Sains, Bisnis, dll)</li>
                </ul>
            </div>
            <div class="space-y-2">
                <h4 class="font-bold uppercase tracking-widest text-white text-[11px]">Pengembang</h4>
                <p class="text-stone-400">M. Vieris Aldira (081125007)</p>
                <p class="text-stone-400">Kecerdasan Buatan &amp; Robotik</p>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center text-[11px] text-stone-500">
            <span>&copy; {{ date('Y') }} AksaraKurasi Decision Engine.</span>
            <span>Laravel • MySQL • Metode SAW</span>
        </div>
    </footer>
</body>
</html>