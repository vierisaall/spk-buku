@extends('layouts.app')
@section('title', 'Riwayat Rekomendasi SAW — PustakaSAW')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-12 space-y-8">
    <div>
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#b07d48]">Log Pengambilan Keputusan</span>
        <h1 class="text-2xl font-extrabold text-stone-900 mt-1">Riwayat Rekomendasi Saya</h1>
    </div>

    @if($riwayat->isEmpty())
        <div class="bg-white border border-stone-200 p-12 text-center text-sm text-stone-500">
            Belum ada riwayat perhitungan SAW tersimpan pada akun Anda.
        </div>
    @else
        <div class="space-y-4">
            @foreach($riwayat as $r)
                <div class="bg-white border border-stone-200 p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#1b4332]">
                            {{ $r->created_at->format('d M Y, H:i') }} WIB • Genre Minat: {{ $r->genre_pilihan }}
                        </span>
                        <h3 class="font-bold text-base text-stone-900 mt-1">Rekomendasi #1: {{ $r->bukuTerbaik->judul ?? '-' }}</h3>
                        <p class="text-xs text-stone-500">Komposisi Bobot: {{ $r->bobot_json }}</p>
                    </div>
                    <div class="sm:text-right">
                        <span class="text-[11px] text-stone-400 block">Skor Preferensi Akhir (V)</span>
                        <span class="font-mono font-extrabold text-lg text-[#b07d48]">{{ number_format($r->skor_akhir, 4) }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection