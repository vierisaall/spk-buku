<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kriteria;
use App\Models\RiwayatRekomendasi;
use Illuminate\Http\Request;

class SpkController extends Controller
{
    public function index(Request $request)
    {
        $genreMap = Buku::GENRE_MAP;
        $kriteria = Kriteria::orderBy('kode')->get();
        $bukuUnggulan = Buku::orderByDesc('rating')->take(4)->get();

        $query = Buku::query();

        if ($request->filled('kategori') && in_array($request->kategori, ['Fiksi', 'Nonfiksi'])) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('genre') && $request->genre !== 'semua') {
            $query->where('genre', $request->genre);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('penulis', 'like', '%' . $request->search . '%')
                  ->orWhere('genre', 'like', '%' . $request->search . '%');
            });
        }

        $bukuList = $query->orderByDesc('rating')->get();

        return view('spk.index', compact('bukuList', 'bukuUnggulan', 'genreMap', 'kriteria'));
    }

    public function hitungSaw(Request $request)
    {
        $request->validate([
            'kategori_minat' => 'required|in:semua,Fiksi,Nonfiksi',
            'genre_minat'    => 'required|string',
            'genre_sekunder' => 'nullable|string',
            'max_harga'      => 'nullable|numeric|min:0',
            'level_bacaan'   => 'required|integer|in:1,2,3',
            'bobot_c1'       => 'required|numeric|min:0|max:100',
            'bobot_c2'       => 'required|numeric|min:0|max:100',
            'bobot_c3'       => 'required|numeric|min:0|max:100',
            'bobot_c4'       => 'required|numeric|min:0|max:100',
        ]);

        // Filter batas anggaran maksimal jika dipilih
        $query = Buku::query();
        if ($request->filled('max_harga') && (float) $request->max_harga > 0) {
            $query->where('harga', '<=', (float) $request->max_harga);
        }

        $kandidatBuku = $query->get();

        if ($kandidatBuku->isEmpty()) {
            return back()->with('error', 'Tidak ada buku dalam batas anggaran tersebut. Silakan naikkan batas harga.');
        }

        // Normalisasi Bobot (W) agar total = 1.00
        $totalBobot = $request->bobot_c1 + $request->bobot_c2 + $request->bobot_c3 + $request->bobot_c4;
        if ($totalBobot <= 0) {
            return back()->with('error', 'Total bobot kriteria harus lebih dari 0.');
        }

        $W = [
            'c1' => round($request->bobot_c1 / $totalBobot, 4),
            'c2' => round($request->bobot_c2 / $totalBobot, 4),
            'c3' => round($request->bobot_c3 / $totalBobot, 4),
            'c4' => round($request->bobot_c4 / $totalBobot, 4),
        ];

        $kategoriMinat = $request->kategori_minat;
        $genreUtama    = $request->genre_minat;
        $genreSekunder = $request->genre_sekunder;
        $levelBacaan   = (int) $request->level_bacaan;

        // 1. Matriks Keputusan (X)
        $matriksX = [];
        foreach ($kandidatBuku as $buku) {
            // C1: Kesesuaian Kategori (Fiksi/Nonfiksi) & Sub-Genre
            if ($kategoriMinat === 'semua' && $genreUtama === 'semua') {
                $nilaiC1 = 100;
            } elseif ($genreUtama !== 'semua' && $buku->genre === $genreUtama) {
                $nilaiC1 = 100; // Cocok Sub-Genre Utama
            } elseif (!empty($genreSekunder) && $buku->genre === $genreSekunder) {
                $nilaiC1 = 85;  // Cocok Sub-Genre Sekunder
            } elseif ($kategoriMinat !== 'semua' && $buku->kategori === $kategoriMinat) {
                $nilaiC1 = 65;  // Satu Kategori Utama (sesama Fiksi atau sesama Nonfiksi)
            } else {
                $nilaiC1 = 30;  // Lintas Kategori
            }

            // C2: Harga Buku (Cost)
            $nilaiC2 = (float) $buku->harga;

            // C3: Rating Pembaca (Benefit)
            $nilaiC3 = (float) $buku->rating;

            // C4: Tingkat Kesulitan (Benefit)
            $selisihLevel = abs((int) $buku->kesulitan - $levelBacaan);
            $nilaiC4 = match ($selisihLevel) {
                0 => 100,
                1 => 70,
                default => 35,
            };

            $matriksX[$buku->id] = [
                'buku' => $buku,
                'c1'   => $nilaiC1,
                'c2'   => $nilaiC2,
                'c3'   => $nilaiC3,
                'c4'   => $nilaiC4,
            ];
        }

        $maxC1 = max(array_column($matriksX, 'c1'));
        $minC2 = min(array_column($matriksX, 'c2'));
        $maxC3 = max(array_column($matriksX, 'c3'));
        $maxC4 = max(array_column($matriksX, 'c4'));

        // 2. Normalisasi Matriks (R) & 3. Nilai Preferensi (V)
        $hasilPerhitungan = [];
        foreach ($matriksX as $row) {
            $r1 = $maxC1 > 0 ? $row['c1'] / $maxC1 : 0;
            $r2 = $row['c2'] > 0 ? $minC2 / $row['c2'] : 0;
            $r3 = $maxC3 > 0 ? $row['c3'] / $maxC3 : 0;
            $r4 = $maxC4 > 0 ? $row['c4'] / $maxC4 : 0;

            $kontribusi = [
                'v1' => round($W['c1'] * $r1, 4),
                'v2' => round($W['c2'] * $r2, 4),
                'v3' => round($W['c3'] * $r3, 4),
                'v4' => round($W['c4'] * $r4, 4),
            ];

            $skorV = array_sum($kontribusi);

            $hasilPerhitungan[] = [
                'buku'       => $row['buku'],
                'x'          => ['c1' => $row['c1'], 'c2' => $row['c2'], 'c3' => $row['c3'], 'c4' => $row['c4']],
                'r'          => ['r1' => round($r1, 4), 'r2' => round($r2, 4), 'r3' => round($r3, 4), 'r4' => round($r4, 4)],
                'kontribusi' => $kontribusi,
                'skor'       => round($skorV, 4),
            ];
        }

        usort($hasilPerhitungan, fn($a, $b) => $b['skor'] <=> $a['skor']);

        $labelPilihan = ($kategoriMinat === 'semua' ? 'Semua Kategori' : $kategoriMinat)
            . ($genreUtama !== 'semua' ? ' • ' . $genreUtama : '');

        if (auth()->check() && !empty($hasilPerhitungan)) {
            RiwayatRekomendasi::create([
                'user_id'         => auth()->id(),
                'buku_terbaik_id' => $hasilPerhitungan[0]['buku']->id,
                'genre_pilihan'   => $labelPilihan,
                'level_pilihan'   => $levelBacaan,
                'bobot_json'      => json_encode($W),
                'skor_akhir'      => $hasilPerhitungan[0]['skor'],
            ]);
        }

        return view('spk.hasil', [
            'hasil'         => $hasilPerhitungan,
            'bobot'         => $W,
            'kategoriMinat' => $kategoriMinat,
            'genreMinat'    => $genreUtama,
            'genreSekunder' => $genreSekunder,
            'maxHarga'      => $request->max_harga,
            'levelBacaan'   => $levelBacaan,
            'ekstrem'       => ['maxC1' => $maxC1, 'minC2' => $minC2, 'maxC3' => $maxC3, 'maxC4' => $maxC4],
        ]);
    }

    public function riwayat()
    {
        $riwayat = RiwayatRekomendasi::with('bukuTerbaik')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('spk.riwayat', compact('riwayat'));
    }
}