@extends('layouts.app')
@section('title', 'Hasil Rekomendasi SAW — PustakaSAW')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12 space-y-12">

    <!-- Header Hasil -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-stone-200 pb-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#b07d48]">Output Keputusan Metode SAW</span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-stone-900 mt-1">Peringkat Rekomendasi Buku Terbaik</h1>
            <p class="text-xs text-stone-500 mt-1">
                Genre Utama: <strong>{{ $genreMinat === 'semua' ? 'Semua Genre' : $genreMinat }}</strong>
                @if(!empty($genreSekunder)) • Sekunder: <strong>{{ $genreSekunder }}</strong> @endif
                @if(!empty($maxHarga) && $maxHarga > 0) • Batas Anggaran: <strong>≤ Rp {{ number_format($maxHarga, 0, ',', '.') }}</strong> @endif
                • Bobot (W): C1={{ $bobot['c1'] }}, C2={{ $bobot['c2'] }}, C3={{ $bobot['c3'] }}, C4={{ $bobot['c4'] }}
            </p>
        </div>
        <div class="flex gap-3 print:hidden">
            <a href="{{ route('home') }}#simulator-saw" class="bg-white border border-stone-300 px-4 py-2.5 rounded-full text-xs font-bold hover:border-stone-900">
                ← Ubah Preferensi
            </a>
            <button onclick="window.print()" class="bg-[#1b4332] text-white px-5 py-2.5 rounded-full text-xs font-bold cursor-pointer">
                Cetak Laporan (PDF)
            </button>
        </div>
    </div>

    <!-- TOP 3 PODIUM REKOMENDASI DENGAN PROGRESS BAR KONTRIBUSI KRITERIA -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @foreach(array_slice($hasil, 0, 3) as $idx => $item)
            <div class="bg-white border {{ $idx === 0 ? 'border-[#1b4332] ring-2 ring-[#1b4332]/20' : 'border-stone-200' }} p-6 flex flex-col justify-between space-y-5">
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase {{ $idx === 0 ? 'bg-[#1b4332] text-white' : 'bg-stone-100 text-stone-700' }}">
                            Peringkat #{{ $idx + 1 }}
                        </span>
                        <span class="font-mono text-sm font-extrabold text-[#b07d48]">Skor V: {{ number_format($item['skor'], 4) }}</span>
                    </div>

                    <div class="flex gap-4 items-start">
                        <img src="{{ $item['buku']->sampul }}" alt="{{ $item['buku']->judul }}" class="w-20 h-28 object-cover border border-stone-200 shrink-0">
                        <div class="space-y-1">
                            <span class="text-[10px] font-bold uppercase text-[#b07d48]">{{ $item['buku']->genre }}</span>
                            <h3 class="font-bold text-sm text-stone-900 leading-snug">{{ $item['buku']->judul }}</h3>
                            <p class="text-xs text-stone-500">{{ $item['buku']->penulis }}</p>
                            <p class="text-xs font-extrabold text-[#1b4332] pt-1">
                                Rp {{ number_format($item['buku']->harga, 0, ',', '.') }} • ★ {{ number_format($item['buku']->rating, 2) }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Rincian Kontribusi Skor V1 - V4 -->
                <div class="bg-[#faf8f5] border border-stone-200 p-3.5 space-y-2 text-[11px]">
                    <span class="font-bold uppercase tracking-wider text-[9px] text-stone-400 block">Rincian Kontribusi Bobot × Normalisasi</span>
                    <div class="grid grid-cols-2 gap-x-4 gap-y-1 font-mono text-[11px]">
                        <div class="flex justify-between"><span>C1 Genre:</span><strong>+{{ number_format($item['kontribusi']['v1'], 4) }}</strong></div>
                        <div class="flex justify-between"><span>C2 Harga:</span><strong>+{{ number_format($item['kontribusi']['v2'], 4) }}</strong></div>
                        <div class="flex justify-between"><span>C3 Rating:</span><strong>+{{ number_format($item['kontribusi']['v3'], 4) }}</strong></div>
                        <div class="flex justify-between"><span>C4 Level:</span><strong>+{{ number_format($item['kontribusi']['v4'], 4) }}</strong></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- TABEL TRANSPARANSI MATRIKS X, R, DAN V -->
    <div class="bg-white border border-stone-200 overflow-x-auto">
        <div class="px-6 py-4 border-b border-stone-200 bg-[#faf8f5]">
            <h2 class="font-bold text-sm text-stone-900">Matriks Keputusan (X), Normalisasi (R), &amp; Skor Preferensi Akhir (V)</h2>
            <p class="text-[11px] text-stone-500 mt-0.5">
                Nilai Ekstrem Kandidat: Max C1 = {{ $ekstrem['maxC1'] }} | Min C2 (Cost) = Rp {{ number_format($ekstrem['minC2'], 0, ',', '.') }} | Max C3 = {{ $ekstrem['maxC3'] }} | Max C4 = {{ $ekstrem['maxC4'] }}
            </p>
        </div>

        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-stone-200 text-stone-500 uppercase text-[10px] tracking-wider bg-stone-50">
                    <th class="py-3 px-4">Rank</th>
                    <th class="py-3 px-4">Alternatif Buku</th>
                    <th class="py-3 px-4 text-center">Matriks X (C1, C2, C3, C4)</th>
                    <th class="py-3 px-4 text-center">Normalisasi R (r1, r2, r3, r4)</th>
                    <th class="py-3 px-4 text-right">Skor Akhir (V)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @foreach($hasil as $rank => $row)
                    <tr class="{{ $rank === 0 ? 'bg-emerald-50/40 font-semibold' : 'hover:bg-stone-50' }}">
                        <td class="py-3.5 px-4 font-extrabold text-stone-900">#{{ $rank + 1 }}</td>
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-stone-900 block">{{ $row['buku']->judul }}</span>
                            <span class="text-[10px] text-stone-500">{{ $row['buku']->genre }} • {{ $row['buku']->label_kesulitan }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-center font-mono text-[11px] text-stone-600">
                            [{{ $row['x']['c1'] }}, {{ number_format($row['x']['c2']/1000, 0) }}k, {{ $row['x']['c3'] }}, {{ $row['x']['c4'] }}]
                        </td>
                        <td class="py-3.5 px-4 text-center font-mono text-[11px] text-stone-700">
                            [{{ $row['r']['r1'] }}, {{ $row['r']['r2'] }}, {{ $row['r']['r3'] }}, {{ $row['r']['r4'] }}]
                        </td>
                        <td class="py-3.5 px-4 text-right font-mono font-extrabold text-sm text-[#1b4332]">
                            {{ number_format($row['skor'], 4) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection