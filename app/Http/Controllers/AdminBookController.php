<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kriteria;
use App\Models\PenilaianBuku;
use App\Models\RiwayatRekomendasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminBookController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses khusus Administrator.');
        }

        $bukuList = Buku::latest()->get();
        $kriteriaList = Kriteria::orderBy('kode')->get();
        $totalRiwayat = RiwayatRekomendasi::count();

        // Buku yang paling sering menjadi Rekomendasi #1
        $populer = RiwayatRekomendasi::select('buku_terbaik_id', DB::raw('count(*) as total'))
            ->groupBy('buku_terbaik_id')
            ->orderByDesc('total')
            ->with('bukuTerbaik')
            ->first();

        return view('admin.dashboard', compact('bukuList', 'kriteriaList', 'totalRiwayat', 'populer'));
    }

    public function storeBuku(Request $request)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'penulis'      => 'required|string|max:150',
            'genre'        => 'required|string|max:100',
            'tahun_terbit' => 'required|integer|min:1800|max:2030',
            'harga'        => 'required|numeric|min:1000',
            'rating'       => 'required|numeric|min:1|max:5',
            'kesulitan'    => 'required|integer|in:1,2,3',
            'sampul'       => 'nullable|string|max:500',
            'sampul_file'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sinopsis'     => 'required|string',
        ]);

        $pathSampul = $request->sampul;
        if ($request->hasFile('sampul_file')) {
            $stored = $request->file('sampul_file')->store('sampul-buku', 'public');
            $pathSampul = '/storage/' . $stored;
        }

        $buku = Buku::create([
            'judul'        => $request->judul,
            'penulis'      => $request->penulis,
            'genre'        => $request->genre,
            'tahun_terbit' => $request->tahun_terbit,
            'harga'        => $request->harga,
            'rating'       => $request->rating,
            'kesulitan'    => $request->kesulitan,
            'sampul'       => $pathSampul ?: 'https://placehold.co/600x800?text=Buku',
            'sinopsis'     => $request->sinopsis,
        ]);

        $this->sinkronPenilaianBuku($buku);

        return back()->with('success', 'Buku "' . $buku->judul . '" berhasil ditambahkan dan disinkronkan ke matriks SAW.');
    }

    public function updateBuku(Request $request, Buku $buku)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'penulis'      => 'required|string|max:150',
            'genre'        => 'required|string|max:100',
            'tahun_terbit' => 'required|integer|min:1800|max:2030',
            'harga'        => 'required|numeric|min:1000',
            'rating'       => 'required|numeric|min:1|max:5',
            'kesulitan'    => 'required|integer|in:1,2,3',
            'sampul'       => 'nullable|string|max:500',
            'sampul_file'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sinopsis'     => 'required|string',
        ]);

        $pathSampul = $request->filled('sampul') ? $request->sampul : $buku->sampul;
        if ($request->hasFile('sampul_file')) {
            $stored = $request->file('sampul_file')->store('sampul-buku', 'public');
            $pathSampul = '/storage/' . $stored;
        }

        $buku->update([
            'judul'        => $request->judul,
            'penulis'      => $request->penulis,
            'genre'        => $request->genre,
            'tahun_terbit' => $request->tahun_terbit,
            'harga'        => $request->harga,
            'rating'       => $request->rating,
            'kesulitan'    => $request->kesulitan,
            'sampul'       => $pathSampul,
            'sinopsis'     => $request->sinopsis,
        ]);

        $this->sinkronPenilaianBuku($buku);

        return back()->with('success', 'Data & matriks penilaian buku "' . $buku->judul . '" berhasil diperbarui.');
    }

    public function destroyBuku(Buku $buku)
    {
        $judul = $buku->judul;
        $buku->delete();
        return back()->with('success', 'Buku "' . $judul . '" berhasil dihapus dari koleksi.');
    }

    public function updateKriteria(Request $request, Kriteria $kriteria)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:120',
            'jenis'         => 'required|in:benefit,cost',
            'bobot_default' => 'required|numeric|min:0.01|max:1',
        ]);

        $kriteria->update($request->only('nama_kriteria', 'jenis', 'bobot_default'));
        return back()->with('success', 'Parameter kriteria ' . $kriteria->kode . ' (' . $kriteria->nama_kriteria . ') berhasil diperbarui.');
    }

    private function sinkronPenilaianBuku(Buku $buku): void
    {
        $kriteria = Kriteria::all()->keyBy('kode');

        if (isset($kriteria['C2'])) {
            PenilaianBuku::updateOrCreate(
                ['buku_id' => $buku->id, 'kriteria_id' => $kriteria['C2']->id],
                ['nilai' => $buku->harga]
            );
        }
        if (isset($kriteria['C3'])) {
            PenilaianBuku::updateOrCreate(
                ['buku_id' => $buku->id, 'kriteria_id' => $kriteria['C3']->id],
                ['nilai' => $buku->rating]
            );
        }
        if (isset($kriteria['C4'])) {
            PenilaianBuku::updateOrCreate(
                ['buku_id' => $buku->id, 'kriteria_id' => $kriteria['C4']->id],
                ['nilai' => $buku->kesulitan]
            );
        }
    }
}