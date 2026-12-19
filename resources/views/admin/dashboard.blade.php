@extends('layouts.app')
@section('title', 'Dashboard Admin SPK — PustakaSAW')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12 space-y-10">

    <!-- Header Dashboard -->
    <div class="border-b border-stone-200 pb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-[0.22em] text-[#b07d48]">Manajemen Basis Pengetahuan SPK</span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-stone-900 mt-1">Dashboard Admin PustakaSAW</h1>
        </div>
        <a href="{{ route('home') }}" class="bg-white border border-stone-300 hover:border-stone-900 px-5 py-2.5 rounded-full text-xs font-bold transition">
            ← Lihat Halaman Pembaca
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-[#1b4332] text-[#1b4332] p-4 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-600 text-red-700 p-4 text-xs font-semibold">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- 4 KARTU RINGKASAN STATISTIK SPK -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-stone-200 p-5">
            <span class="text-[10px] font-bold uppercase tracking-widest text-stone-400">Total Alternatif Buku</span>
            <p class="text-2xl font-extrabold text-[#1b4332] mt-1">{{ $bukuList->count() }} Judul</p>
        </div>
        <div class="bg-white border border-stone-200 p-5">
            <span class="text-[10px] font-bold uppercase tracking-widest text-stone-400">Kriteria Metode SAW</span>
            <p class="text-2xl font-extrabold text-stone-900 mt-1">{{ $kriteriaList->count() }} Parameter</p>
        </div>
        <div class="bg-white border border-stone-200 p-5">
            <span class="text-[10px] font-bold uppercase tracking-widest text-stone-400">Total Simulasi Pembaca</span>
            <p class="text-2xl font-extrabold text-[#b07d48] mt-1">{{ $totalRiwayat }} Kali</p>
        </div>
        <div class="bg-white border border-stone-200 p-5">
            <span class="text-[10px] font-bold uppercase tracking-widest text-stone-400">Rekomendasi #1 Terbanyak</span>
            <p class="text-sm font-extrabold text-stone-900 mt-1 line-clamp-1">
                {{ $populer?->bukuTerbaik?->judul ?? 'Belum ada simulasi' }}
            </p>
        </div>
    </div>

    <!-- KELOLA 4 KRITERIA SAW -->
    <div class="bg-white border border-stone-200 p-6 md:p-8 space-y-5">
        <div>
            <h2 class="font-bold text-base text-stone-900">Parameter Kriteria Metode SAW (C1 – C4)</h2>
            <p class="text-xs text-stone-500">Atur sifat atribut (Benefit / Cost) dan bobot acuan standar sistem.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($kriteriaList as $k)
                <form action="{{ route('admin.kriteria.update', $k) }}" method="POST" class="bg-[#faf8f5] border border-stone-200 p-4 space-y-2.5 text-xs">
                    @csrf @method('PUT')
                    <div class="flex justify-between items-center font-bold">
                        <span class="font-mono text-[#1b4332] text-sm">{{ $k->kode }}</span>
                        <span class="uppercase text-[10px] px-2 py-0.5 rounded-full {{ $k->jenis === 'benefit' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $k->jenis }}
                        </span>
                    </div>
                    <input type="text" name="nama_kriteria" value="{{ $k->nama_kriteria }}" class="w-full bg-white border border-stone-300 px-2.5 py-1.5 font-semibold">
                    <select name="jenis" class="w-full bg-white border border-stone-300 px-2.5 py-1.5">
                        <option value="benefit" {{ $k->jenis === 'benefit' ? 'selected' : '' }}>Benefit (Maksimasi)</option>
                        <option value="cost" {{ $k->jenis === 'cost' ? 'selected' : '' }}>Cost (Minimasi)</option>
                    </select>
                    <input type="number" step="0.01" name="bobot_default" value="{{ $k->bobot_default }}" class="w-full bg-white border border-stone-300 px-2.5 py-1.5 font-mono">
                    <button type="submit" class="w-full bg-stone-900 hover:bg-[#1b4332] text-white py-2 font-bold uppercase text-[10px] tracking-wider transition cursor-pointer">
                        Simpan Kriteria
                    </button>
                </form>
            @endforeach
        </div>
    </div>

    <!-- FORM TAMBAH BUKU BARU -->
    <div class="bg-white border border-stone-200 p-6 md:p-8 space-y-5">
        <div>
            <h2 class="font-bold text-base text-stone-900">Tambah Alternatif Buku Baru</h2>
            <p class="text-xs text-stone-500">Data buku baru otomatis masuk ke katalog sekaligus matriks penilaian SAW.</p>
        </div>

        <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            @csrf
            <input type="text" name="judul" placeholder="Judul Buku" required class="bg-[#faf8f5] border border-stone-300 px-3.5 py-2.5">
            <input type="text" name="penulis" placeholder="Nama Penulis" required class="bg-[#faf8f5] border border-stone-300 px-3.5 py-2.5">
            <input type="text" name="genre" placeholder="Genre (misal: Sains & Teknologi)" required class="bg-[#faf8f5] border border-stone-300 px-3.5 py-2.5">
            <input type="number" name="tahun_terbit" placeholder="Tahun Terbit (2024)" required class="bg-[#faf8f5] border border-stone-300 px-3.5 py-2.5">
            <input type="number" name="harga" placeholder="Harga Buku dalam Rp (misal: 125000)" required class="bg-[#faf8f5] border border-stone-300 px-3.5 py-2.5">
            <input type="number" step="0.01" min="1" max="5" name="rating" placeholder="Rating (1.00 - 5.00)" required class="bg-[#faf8f5] border border-stone-300 px-3.5 py-2.5">
            <select name="kesulitan" class="bg-[#faf8f5] border border-stone-300 px-3.5 py-2.5">
                <option value="1">Level 1: Pemula (Ringan)</option>
                <option value="2">Level 2: Menengah (Moderasi)</option>
                <option value="3">Level 3: Lanjutan (Mendalam)</option>
            </select>
            <input type="url" name="sampul" placeholder="URL Sampul (https://...)" class="bg-[#faf8f5] border border-stone-300 px-3.5 py-2.5">
            <input type="file" name="sampul_file" accept="image/*" class="bg-[#faf8f5] border border-stone-300 px-3 py-2 text-[11px]">
            <textarea name="sinopsis" rows="2" placeholder="Sinopsis singkat buku..." required class="md:col-span-3 bg-[#faf8f5] border border-stone-300 px-3.5 py-2.5"></textarea>
            <button type="submit" class="md:col-span-3 bg-[#1b4332] hover:bg-[#122e22] text-white font-bold uppercase tracking-widest py-3.5 transition cursor-pointer">
                + Simpan Buku &amp; Sinkronkan ke Matriks SAW
            </button>
        </form>
    </div>

    <!-- TABEL DAFTAR KOLEKSI BUKU -->
    <div class="bg-white border border-stone-200 overflow-x-auto">
        <div class="px-6 py-4 border-b border-stone-200 bg-[#faf8f5] flex justify-between items-center">
            <h2 class="font-bold text-sm text-stone-900">Daftar Koleksi Alternatif Buku ({{ $bukuList->count() }})</h2>
        </div>
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-stone-200 bg-stone-50 text-stone-500 uppercase text-[10px] tracking-wider">
                    <th class="py-3.5 px-5">Buku</th>
                    <th class="py-3.5 px-5">Genre (C1)</th>
                    <th class="py-3.5 px-5">Harga (C2)</th>
                    <th class="py-3.5 px-5">Rating (C3)</th>
                    <th class="py-3.5 px-5">Level (C4)</th>
                    <th class="py-3.5 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @foreach($bukuList as $b)
                    <tr class="hover:bg-stone-50">
                        <td class="py-3.5 px-5 flex items-center gap-3">
                            <img src="{{ $b->sampul }}" class="w-10 h-14 object-cover border border-stone-200 shrink-0">
                            <div>
                                <span class="font-bold text-stone-900 block">{{ $b->judul }}</span>
                                <span class="text-[11px] text-stone-500">{{ $b->penulis }} ({{ $b->tahun_terbit }})</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-5 font-medium">{{ $b->genre }}</td>
                        <td class="py-3.5 px-5 font-bold text-[#1b4332]">Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-5 font-bold text-amber-600">★ {{ number_format($b->rating, 2) }}</td>
                        <td class="py-3.5 px-5">{{ $b->label_kesulitan }}</td>
                        <td class="py-3.5 px-5 text-right space-x-3 whitespace-nowrap">
                            <button type="button"
                                    onclick='bukaModalEditBuku(@json($b), "{{ route('admin.buku.update', $b) }}")'
                                    class="text-[#b07d48] font-bold hover:underline cursor-pointer">
                                Edit
                            </button>
                            <form action="{{ route('admin.buku.destroy', $b) }}" method="POST" class="inline" onsubmit="return confirm('Hapus buku ini dari sistem SPK?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL EDIT BUKU & GANTI SAMPUL -->
<div id="modalEditBuku" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
    <div class="bg-white border border-stone-300 w-full max-w-2xl overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-[#faf8f5] border-b border-stone-200 flex justify-between items-center">
            <h3 class="font-bold text-sm text-stone-900">Edit Data &amp; Sampul Buku</h3>
            <button type="button" onclick="tutupModalEditBuku()" class="text-stone-400 hover:text-stone-900 font-bold text-lg cursor-pointer">✕</button>
        </div>

        <form id="formEditBuku" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-center bg-[#faf8f5] border border-stone-200 p-3.5">
                <div class="sm:col-span-3 aspect-[3/4] bg-white border border-stone-200 overflow-hidden">
                    <img id="editPreviewSampul" src="" alt="Preview" class="w-full h-full object-cover">
                </div>
                <div class="sm:col-span-9 space-y-2.5">
                    <div>
                        <label class="block font-bold mb-1">URL Gambar Sampul</label>
                        <input type="text" id="editSampulUrl" name="sampul" oninput="document.getElementById('editPreviewSampul').src = this.value"
                               class="w-full bg-white border border-stone-300 px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Atau Upload File Sampul Baru (JPG/PNG/WEBP)</label>
                        <input type="file" name="sampul_file" accept="image/*" onchange="previewFileEdit(event)"
                               class="w-full bg-white border border-stone-300 px-3 py-1.5 text-[11px]">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block font-bold mb-1">Judul Buku</label>
                    <input type="text" id="editJudul" name="judul" required class="w-full bg-[#faf8f5] border border-stone-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold mb-1">Penulis</label>
                    <input type="text" id="editPenulis" name="penulis" required class="w-full bg-[#faf8f5] border border-stone-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold mb-1">Genre (C1)</label>
                    <input type="text" id="editGenre" name="genre" required class="w-full bg-[#faf8f5] border border-stone-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold mb-1">Tahun Terbit</label>
                    <input type="number" id="editTahun" name="tahun_terbit" required class="w-full bg-[#faf8f5] border border-stone-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold mb-1">Harga Buku (Rp - C2)</label>
                    <input type="number" id="editHarga" name="harga" required class="w-full bg-[#faf8f5] border border-stone-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold mb-1">Rating (1.00 - 5.00 - C3)</label>
                    <input type="number" step="0.01" min="1" max="5" id="editRating" name="rating" required class="w-full bg-[#faf8f5] border border-stone-300 px-3 py-2">
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold mb-1">Level Kesulitan (C4)</label>
                    <select id="editKesulitan" name="kesulitan" class="w-full bg-[#faf8f5] border border-stone-300 px-3 py-2">
                        <option value="1">Level 1: Pemula (Ringan)</option>
                        <option value="2">Level 2: Menengah (Moderasi)</option>
                        <option value="3">Level 3: Lanjutan (Mendalam)</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold mb-1">Sinopsis</label>
                    <textarea id="editSinopsis" name="sinopsis" rows="2" required class="w-full bg-[#faf8f5] border border-stone-300 px-3 py-2"></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="tutupModalEditBuku()" class="px-4 py-2 border border-stone-300 font-bold cursor-pointer">Batal</button>
                <button type="submit" class="bg-[#1b4332] text-white px-6 py-2 font-bold uppercase tracking-wider cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalEditBuku(buku, actionUrl) {
        document.getElementById('formEditBuku').action = actionUrl;
        document.getElementById('editJudul').value = buku.judul;
        document.getElementById('editPenulis').value = buku.penulis;
        document.getElementById('editGenre').value = buku.genre;
        document.getElementById('editTahun').value = buku.tahun_terbit;
        document.getElementById('editHarga').value = buku.harga;
        document.getElementById('editRating').value = buku.rating;
        document.getElementById('editKesulitan').value = buku.kesulitan;
        document.getElementById('editSinopsis').value = buku.sinopsis;
        document.getElementById('editSampulUrl').value = buku.sampul || '';
        document.getElementById('editPreviewSampul').src = buku.sampul || 'https://placehold.co/600x800?text=Buku';

        const modal = document.getElementById('modalEditBuku');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalEditBuku() {
        const modal = document.getElementById('modalEditBuku');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function previewFileEdit(event) {
        const file = event.target.files[0];
        if (file) {
            document.getElementById('editPreviewSampul').src = URL.createObjectURL(file);
        }
    }
</script>
@endsection