@extends('layouts.app')
@section('title', 'AksaraKurasi — Kurasi Fiksi, Nonfiksi & SPK SAW')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12 space-y-20">

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-600 text-red-700 p-4 text-xs font-semibold">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-[#1b4332] text-[#1b4332] p-4 text-xs font-semibold">{{ session('success') }}</div>
    @endif

    <!-- 1. HERO EDITORIAL -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-white border border-stone-200 p-8 md:p-12 shadow-2xs">
        <div class="lg:col-span-7 space-y-6">
            <span class="inline-block bg-[#1b4332]/10 text-[#1b4332] text-[11px] font-bold uppercase tracking-[0.2em] px-4 py-1.5 rounded-full">
                Multi-Criteria Literary Decision Support
            </span>

            <h1 class="text-3xl md:text-5xl font-extrabold text-stone-900 leading-[1.15]">
                Temukan Karya Fiksi &amp; Nonfiksi Terbaik
                <span class="font-serif italic font-normal text-[#b07d48]">Sesuai Minat &amp; Nalar Bacamu.</span>
            </h1>

            <p class="text-sm text-stone-600 leading-relaxed max-w-2xl">
                Menghimpun karya sastra pilihan dari <strong>Leila S. Chudori, Pramoedya Ananta Toer, Brian Khrisna</strong> hingga pemikiran klasik <strong>Marcus Aurelius, Nietzsche, dan Tan Malaka</strong>—dievaluasi secara objektif menggunakan metode <strong>Simple Additive Weighting (SAW)</strong>.
            </p>

            <div class="pt-1 flex flex-wrap gap-3">
                <a href="#simulator-saw" class="bg-[#1b4332] hover:bg-[#122e22] text-white text-xs font-bold uppercase tracking-widest px-7 py-4 rounded-full transition">
                    Mulai Simulator SAW ↓
                </a>
                <a href="#katalog-buku" class="bg-[#faf8f5] border border-stone-300 hover:border-stone-900 text-stone-900 text-xs font-bold uppercase tracking-widest px-7 py-4 rounded-full transition">
                    Jelajahi {{ $bukuList->count() }} Koleksi
                </a>
            </div>

            <div class="pt-4 border-t border-stone-200 grid grid-cols-3 gap-4 max-w-md text-xs">
                <div>
                    <span class="font-extrabold text-lg text-[#1b4332] block">{{ \App\Models\Buku::where('kategori', 'Fiksi')->count() }} Buku</span>
                    <span class="text-stone-500">9 Sub-Genre Fiksi</span>
                </div>
                <div>
                    <span class="font-extrabold text-lg text-[#b07d48] block">{{ \App\Models\Buku::where('kategori', 'Nonfiksi')->count() }} Buku</span>
                    <span class="text-stone-500">8 Sub-Genre Nonfiksi</span>
                </div>
                <div>
                    <span class="font-extrabold text-lg text-stone-900 block">4 Kriteria</span>
                    <span class="text-stone-500">Benefit &amp; Cost</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 grid grid-cols-2 gap-4">
            <div class="space-y-4">
                <div class="aspect-[3/4] overflow-hidden border border-stone-200 p-1.5 bg-[#faf8f5]">
                    <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover" alt="Sastra Fiksi">
                </div>
                <div class="bg-[#1b4332] text-white p-4 text-xs">
                    <span class="font-serif italic text-base block text-amber-200">Fiksi &amp; Sastra</span>
                    <span class="text-[11px] text-emerald-100">Romansa, Sejarah, Fantasi, Sci-Fi hingga Realistis.</span>
                </div>
            </div>
            <div class="space-y-4 mt-6">
                <div class="bg-[#faf8f5] border border-stone-200 p-4 text-xs">
                    <span class="font-bold uppercase tracking-wider text-[10px] text-[#b07d48] block">Nonfiksi &amp; Pemikiran</span>
                    <span class="font-semibold text-stone-800">Filsafat, Psikologi, Sains Populer, Biografi &amp; Bisnis.</span>
                </div>
                <div class="aspect-[3/4] overflow-hidden border border-stone-200 p-1.5 bg-[#faf8f5]">
                    <img src="https://images.unsplash.com/photo-1461360370896-922624d12aa1?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover" alt="Filsafat Nonfiksi">
                </div>
            </div>
        </div>
    </section>

    <!-- 2. SIMULATOR SAW BERBASIS KATEGORI FIKSI / NONFIKSI & 17 SUB-GENRE -->
    <section id="simulator-saw" class="bg-white border border-stone-200 p-8 md:p-10 shadow-xs space-y-8">
        <div class="border-b border-stone-200 pb-6 flex flex-col lg:flex-row justify-between items-start lg:items-end gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#b07d48]">Konfigurasi Keputusan SAW</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-stone-900 mt-1">Pilih Kategori, Genre &amp; Bobot Kriteria</h2>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-[11px]">
                <span class="font-bold text-stone-500 mr-1">Preset Profil:</span>
                <button type="button" onclick="terapkanPreset(35, 25, 25, 15)"
                        class="bg-[#faf8f5] hover:bg-[#1b4332] hover:text-white border border-stone-300 px-3 py-1.5 rounded-full font-bold transition cursor-pointer">
                    Seimbang (35/25/25/15)
                </button>
                <button type="button" onclick="terapkanPreset(25, 45, 20, 10)"
                        class="bg-[#faf8f5] hover:bg-[#1b4332] hover:text-white border border-stone-300 px-3 py-1.5 rounded-full font-bold transition cursor-pointer">
                    Hemat Anggaran (25/45/20/10)
                </button>
                <button type="button" onclick="terapkanPreset(45, 10, 25, 20)"
                        class="bg-[#faf8f5] hover:bg-[#1b4332] hover:text-white border border-stone-300 px-3 py-1.5 rounded-full font-bold transition cursor-pointer">
                    Fanatik Genre (45/10/25/20)
                </button>
            </div>
        </div>

        <form action="{{ route('spk.hitung') }}" method="POST" class="space-y-8">
            @csrf

            <!-- Baris 1: Kategori Utama -> Sub-Genre Utama -> Sub-Genre Sekunder -> Level & Anggaran -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-700 mb-2">1. Kategori Utama</label>
                    <select id="selectKategori" name="kategori_minat" onchange="perbaruiDaftarGenre()"
                            class="w-full bg-[#faf8f5] border border-stone-300 px-3.5 py-3 text-xs font-bold text-[#1b4332] focus:outline-none focus:border-[#1b4332]">
                        <option value="semua">Semua (Fiksi &amp; Nonfiksi)</option>
                        <option value="Fiksi">Buku Fiksi (9 Genre)</option>
                        <option value="Nonfiksi">Buku Nonfiksi (8 Genre)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-700 mb-2">2. Genre Utama (C1=100)</label>
                    <select id="selectGenreUtama" name="genre_minat"
                            class="w-full bg-[#faf8f5] border border-stone-300 px-3.5 py-3 text-xs font-semibold focus:outline-none focus:border-[#1b4332]">
                        <option value="semua">Semua Genre</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-700 mb-2">3. Genre Sekunder (C1=85)</label>
                    <select id="selectGenreSekunder" name="genre_sekunder"
                            class="w-full bg-[#faf8f5] border border-stone-300 px-3.5 py-3 text-xs font-semibold focus:outline-none focus:border-[#1b4332]">
                        <option value="">-- Opsional --</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-700 mb-2">4. Level Bacaan (C4)</label>
                    <select name="level_bacaan" class="w-full bg-[#faf8f5] border border-stone-300 px-3.5 py-3 text-xs font-semibold focus:outline-none focus:border-[#1b4332]">
                        <option value="1">Pemula (Ringan &amp; Populer)</option>
                        <option value="2" selected>Menengah (Analitis &amp; Naratif)</option>
                        <option value="3">Lanjutan (Mendalam &amp; Teknis)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-700 mb-2">5. Batas Anggaran</label>
                    <select name="max_harga" class="w-full bg-[#faf8f5] border border-stone-300 px-3.5 py-3 text-xs font-semibold focus:outline-none focus:border-[#1b4332]">
                        <option value="0">Semua Harga</option>
                        <option value="100000">Maksimal Rp 100.000</option>
                        <option value="130000">Maksimal Rp 130.000</option>
                        <option value="160000">Maksimal Rp 160.000</option>
                    </select>
                </div>
            </div>

            <!-- Baris 2: Slider Bobot W1 - W4 -->
            <div class="bg-[#faf8f5] border border-stone-200 p-6 space-y-5">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#1b4332]">
                        Distribusi Bobot Kepentingan Kriteria (W1 – W4)
                    </h3>
                    <div class="text-xs font-bold px-3.5 py-1 rounded-full bg-white border border-stone-300">
                        Total Bobot: <span id="totalBobotLabel" class="font-mono text-[#1b4332] font-extrabold">100%</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @php
                        $defaults = ['C1' => 35, 'C2' => 25, 'C3' => 25, 'C4' => 15];
                    @endphp
                    @foreach($kriteria as $k)
                        @php $codeLower = strtolower($k->kode); @endphp
                        <div class="bg-white border border-stone-200 p-4 space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="font-mono text-xs font-extrabold text-[#1b4332]">{{ $k->kode }}</span>
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full {{ $k->jenis === 'benefit' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $k->jenis }}
                                </span>
                            </div>

                            <p class="font-bold text-xs text-stone-900">{{ $k->nama_kriteria }}</p>

                            <div class="space-y-2">
                                <input type="range" id="range_{{ $codeLower }}" min="5" max="80"
                                       value="{{ $defaults[$k->kode] ?? 25 }}"
                                       oninput="sinkronDariSlider('{{ $codeLower }}', this.value)"
                                       class="w-full accent-[#1b4332] cursor-pointer">

                                <div class="flex items-center gap-1">
                                    <input type="number" id="input_{{ $codeLower }}" name="bobot_{{ $codeLower }}"
                                           value="{{ $defaults[$k->kode] ?? 25 }}" min="1" max="100" required
                                           oninput="sinkronDariInput('{{ $codeLower }}', this.value)"
                                           class="w-full bg-[#faf8f5] border border-stone-300 px-3 py-1.5 text-sm font-extrabold text-center focus:outline-none focus:border-[#1b4332]">
                                    <span class="text-xs font-bold text-stone-400">%</span>
                                </div>
                            </div>

                            <p class="text-[10px] text-stone-400 leading-snug">{{ $k->keterangan }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-[#1b4332] hover:bg-[#122e22] text-white text-xs font-bold uppercase tracking-[0.2em] py-4 px-6 transition shadow-sm cursor-pointer">
                Hitung &amp; Tampilkan Peringkat Rekomendasi Buku (SAW) →
            </button>
        </form>
    </section>

    <!-- 3. KATALOG LENGKAP KOLEKSI FIKSI & NONFIKSI -->
    <section id="katalog-buku" class="space-y-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 border-b border-stone-200 pb-5">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#b07d48]">Basis Data Alternatif</span>
                <h2 class="text-2xl font-extrabold text-stone-900 mt-1">
                    Katalog Koleksi {{ request('kategori') ? request('kategori') : 'Fiksi & Nonfiksi' }}
                    @if(request('genre')) — {{ request('genre') }} @endif
                </h2>
            </div>

            <!-- Tab Filter Cepat Kategori -->
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('home') }}#katalog-buku"
                   class="px-4 py-2 rounded-full text-xs font-bold {{ !request('kategori') && !request('genre') ? 'bg-stone-900 text-white' : 'bg-white border border-stone-300 text-stone-600' }}">
                    Semua ({{ \App\Models\Buku::count() }})
                </a>
                <a href="{{ route('home', ['kategori' => 'Fiksi']) }}#katalog-buku"
                   class="px-4 py-2 rounded-full text-xs font-bold {{ request('kategori') == 'Fiksi' && !request('genre') ? 'bg-[#1b4332] text-white' : 'bg-white border border-stone-300 text-stone-600' }}">
                    Fiksi ({{ \App\Models\Buku::where('kategori', 'Fiksi')->count() }})
                </a>
                <a href="{{ route('home', ['kategori' => 'Nonfiksi']) }}#katalog-buku"
                   class="px-4 py-2 rounded-full text-xs font-bold {{ request('kategori') == 'Nonfiksi' && !request('genre') ? 'bg-[#b07d48] text-white' : 'bg-white border border-stone-300 text-stone-600' }}">
                    Nonfiksi ({{ \App\Models\Buku::where('kategori', 'Nonfiksi')->count() }})
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
            @foreach($bukuList as $buku)
                <article onclick='bukaModalBuku(@json($buku), "{{ $buku->label_kesulitan }}")'
                         class="bg-white border border-stone-200 hover:border-[#1b4332] transition flex flex-col justify-between group cursor-pointer">
                    <div>
                        <div class="p-3.5 pb-0">
                            <div class="aspect-[3/4] w-full bg-stone-100 overflow-hidden relative">
                                <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider shadow-2xs {{ $buku->kategori === 'Fiksi' ? 'bg-[#1b4332] text-white' : 'bg-[#b07d48] text-white' }}">
                                    {{ $buku->kategori }}
                                </span>
                                <span class="absolute top-3 right-3 bg-white/95 text-stone-900 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full shadow-2xs">
                                    ★ {{ number_format($buku->rating, 2) }}
                                </span>
                                <img src="{{ $buku->sampul ?? 'https://placehold.co/600x800?text=Buku' }}"
                                     alt="{{ $buku->judul }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            </div>
                        </div>
                        <div class="p-5 space-y-1.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#b07d48] block">{{ $buku->genre }}</span>
                            <h3 class="font-bold text-sm text-stone-900 line-clamp-2 min-h-[2.5rem] group-hover:text-[#1b4332]">{{ $buku->judul }}</h3>
                            <p class="text-xs text-stone-500">{{ $buku->penulis }} ({{ $buku->tahun_terbit }})</p>
                            <p class="text-[11px] text-stone-500 line-clamp-2 pt-1">{{ $buku->sinopsis }}</p>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 border-t border-stone-100 flex justify-between items-center text-xs">
                        <span class="font-extrabold text-[#1b4332]">Rp {{ number_format($buku->harga, 0, ',', '.') }}</span>
                        <span class="text-[10px] bg-stone-100 px-2.5 py-1 rounded-full font-semibold text-stone-600">
                            {{ $buku->label_kesulitan }}
                        </span>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</div>

<!-- MODAL DETAIL SINOPSIS BUKU -->
<div id="modalDetailBuku" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
    <div class="bg-white border border-stone-300 w-full max-w-2xl overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-[#faf8f5] border-b border-stone-200 flex justify-between items-center">
            <span id="modalGenre" class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#b07d48]">Kategori &amp; Genre</span>
            <button type="button" onclick="tutupModalBuku()" class="text-stone-400 hover:text-stone-900 font-bold text-lg cursor-pointer">✕</button>
        </div>
        <div class="p-6 md:p-8 grid grid-cols-1 sm:grid-cols-12 gap-6 items-start">
            <div class="sm:col-span-4 aspect-[3/4] bg-stone-100 border border-stone-200 overflow-hidden">
                <img id="modalSampul" src="" alt="Sampul" class="w-full h-full object-cover">
            </div>
            <div class="sm:col-span-8 space-y-4">
                <div>
                    <h3 id="modalJudul" class="text-xl font-extrabold text-stone-900 leading-snug"></h3>
                    <p id="modalPenulis" class="text-xs text-stone-500 mt-1"></p>
                </div>
                <div class="grid grid-cols-3 gap-2 bg-[#faf8f5] border border-stone-200 p-3 text-center text-xs">
                    <div>
                        <span class="text-[10px] text-stone-400 block">Harga (C2)</span>
                        <span id="modalHarga" class="font-extrabold text-[#1b4332]"></span>
                    </div>
                    <div>
                        <span class="text-[10px] text-stone-400 block">Rating (C3)</span>
                        <span id="modalRating" class="font-extrabold text-amber-600"></span>
                    </div>
                    <div>
                        <span class="text-[10px] text-stone-400 block">Kesulitan (C4)</span>
                        <span id="modalLevel" class="font-bold text-stone-800"></span>
                    </div>
                </div>
                <div>
                    <h4 class="text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-1">Sinopsis Buku</h4>
                    <p id="modalSinopsis" class="text-xs text-stone-600 leading-relaxed"></p>
                </div>
                <div class="pt-2 flex justify-end">
                    <a href="#simulator-saw" onclick="tutupModalBuku()" class="bg-[#1b4332] text-white text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded-full">
                        Cari Rekomendasi Serupa →
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const genreMap = @json($genreMap);
    const codes = ['c1', 'c2', 'c3', 'c4'];

    function perbaruiDaftarGenre() {
        const kategori = document.getElementById('selectKategori').value;
        const utamaSelect = document.getElementById('selectGenreUtama');
        const sekunderSelect = document.getElementById('selectGenreSekunder');

        utamaSelect.innerHTML = '<option value="semua">Semua Genre ' + (kategori !== 'semua' ? kategori : '') + '</option>';
        sekunderSelect.innerHTML = '<option value="">-- Tidak Ada --</option>';

        let daftar = [];
        if (kategori === 'semua') {
            daftar = [...genreMap['Fiksi'], ...genreMap['Nonfiksi']];
        } else {
            daftar = genreMap[kategori] || [];
        }

        daftar.forEach(g => {
            utamaSelect.add(new Option(g, g));
            sekunderSelect.add(new Option(g, g));
        });
    }

    // Inisialisasi dropdown genre saat halaman dimuat
    document.addEventListener('DOMContentLoaded', perbaruiDaftarGenre);

    function hitungTotalBobot() {
        let total = 0;
        codes.forEach(c => {
            const el = document.getElementById('input_' + c);
            if (el) total += parseFloat(el.value) || 0;
        });
        const label = document.getElementById('totalBobotLabel');
        label.textContent = total + '%';
        label.className = total === 100
            ? 'font-mono text-[#1b4332] font-extrabold'
            : 'font-mono text-amber-600 font-extrabold';
    }

    function sinkronDariSlider(code, val) {
        document.getElementById('input_' + code).value = val;
        hitungTotalBobot();
    }

    function sinkronDariInput(code, val) {
        const range = document.getElementById('range_' + code);
        if (range && val >= 5 && val <= 80) range.value = val;
        hitungTotalBobot();
    }

    function terapkanPreset(w1, w2, w3, w4) {
        const vals = { c1: w1, c2: w2, c3: w3, c4: w4 };
        codes.forEach(c => {
            document.getElementById('input_' + c).value = vals[c];
            document.getElementById('range_' + c).value = vals[c];
        });
        hitungTotalBobot();
    }

    function bukaModalBuku(buku, labelLevel) {
        document.getElementById('modalGenre').textContent = buku.kategori + ' • ' + buku.genre + ' (' + buku.tahun_terbit + ')';
        document.getElementById('modalJudul').textContent = buku.judul;
        document.getElementById('modalPenulis').textContent = 'Penulis: ' + buku.penulis;
        document.getElementById('modalSampul').src = buku.sampul;
        document.getElementById('modalHarga').textContent = 'Rp ' + Number(buku.harga).toLocaleString('id-ID');
        document.getElementById('modalRating').textContent = '★ ' + Number(buku.rating).toFixed(2);
        document.getElementById('modalLevel').textContent = labelLevel;
        document.getElementById('modalSinopsis').textContent = buku.sinopsis;

        const modal = document.getElementById('modalDetailBuku');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalBuku() {
        const modal = document.getElementById('modalDetailBuku');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection