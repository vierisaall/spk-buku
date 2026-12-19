<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kriteria;
use App\Models\PenilaianBuku;
use Illuminate\Database\Seeder;

class KatalogEkstraSeeder extends Seeder
{
    public function run(): void
    {
        $kriteriaMap = Kriteria::all()->keyBy('kode');

        $bukuEkstra = [
            // ================= KARYA FYODOR DOSTOEVSKY =================
            [
                'judul' => 'Crime and Punishment (Kejahatan dan Hukuman)',
                'penulis' => 'Fyodor Dostoevsky',
                'kategori' => 'Fiksi',
                'genre' => 'Misteri & Thriller',
                'tahun_terbit' => 1866,
                'harga' => 165000,
                'rating' => 4.95,
                'kesulitan' => 3,
                'sampul' => 'https://images.unsplash.com/photo-1541963463532-d68292c34b19?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Mahakarya psikologis Rusia tentang Raskolnikov, mantan mahasiswa miskin di St. Petersburg yang bergulat dengan rasa bersalah, moralitas, dan penebusan setelah melakukan pembunuhan.',
            ],
            [
                'judul' => 'The Brothers Karamazov',
                'penulis' => 'Fyodor Dostoevsky',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Realistis (Realistic Fiction)',
                'tahun_terbit' => 1880,
                'harga' => 189000,
                'rating' => 4.96,
                'kesulitan' => 3,
                'sampul' => 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Drama filosofis mendalam mengenai iman, keraguan, kehendak bebas, dan tragedi keluarga Karamazov yang mengguncang sastra dunia.',
            ],
            [
                'judul' => 'White Nights (Malam-Malam Putih)',
                'penulis' => 'Fyodor Dostoevsky',
                'kategori' => 'Fiksi',
                'genre' => 'Romansa',
                'tahun_terbit' => 1848,
                'harga' => 75000,
                'rating' => 4.87,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Novelet puitis tentang seorang pemimpi kesepian di St. Petersburg yang jatuh cinta pada Nastenka selama empat malam musim panas yang tak terlupakan.',
            ],

            // ================= KARYA AHMAD TOHARI & SASTRA INDONESIA =================
            [
                'judul' => 'Ronggeng Dukuh Paruk',
                'penulis' => 'Ahmad Tohari',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Sejarah (Historical Fiction)',
                'tahun_terbit' => 1982,
                'harga' => 118000,
                'rating' => 4.92,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Trilogi sastra Indonesia tentang Srintil, penari ronggeng di desa terpencil Banyumas yang hidupnya terpusar dalam tradisi dan gejolak politik 1965.',
            ],
            [
                'judul' => 'Cantik Itu Luka',
                'penulis' => 'Eka Kurniawan',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Sejarah (Historical Fiction)',
                'tahun_terbit' => 2002,
                'harga' => 132000,
                'rating' => 4.88,
                'kesulitan' => 3,
                'sampul' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Epik realisme magis tentang Dewi Ayu dan keempat putrinya yang menyingkap sejarah kelam kolonialisme hingga kemerdekaan Indonesia.',
            ],
            [
                'judul' => 'Gadis Kretek',
                'penulis' => 'Ratih Kumala',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Sejarah (Historical Fiction)',
                'tahun_terbit' => 2012,
                'harga' => 98000,
                'rating' => 4.83,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Penelusuran jejak sejarah industri kretek di Jawa sekaligus kisah cinta rahasia di masa lalu melalui pencarian sosok Jeng Yah.',
            ],
            [
                'judul' => 'Negeri 5 Menara',
                'penulis' => 'Ahmad Fuadi',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Remaja (YA) & Anak',
                'tahun_terbit' => 2009,
                'harga' => 96000,
                'rating' => 4.84,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Kisah enam sahabat santri dari berbagai penjuru Nusantara yang merajut mimpi menaklukkan dunia dengan mantra Man Jadda Wajada.',
            ],

            // ================= KARYA PAULO FREIRE & PEMIKIRAN / NONFIKSI RAMAI =================
            [
                'judul' => 'Pedagogy of the Oppressed (Pendidikan Kaum Tertindas)',
                'penulis' => 'Paulo Freire',
                'kategori' => 'Nonfiksi',
                'genre' => 'Buku Panduan, Kesehatan & Akademik',
                'tahun_terbit' => 1968,
                'harga' => 115000,
                'rating' => 4.91,
                'kesulitan' => 3,
                'sampul' => 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Karya klasik filsafat pendidikan kritis yang mengkritik sistem pendidikan gaya bank dan menawarkan dialog pembebasan kesadaran manusia.',
            ],
            [
                'judul' => 'Dunia Sophie (Sophie\'s World)',
                'penulis' => 'Jostein Gaarder',
                'kategori' => 'Nonfiksi',
                'genre' => 'Psikologi & Filsafat',
                'tahun_terbit' => 1991,
                'harga' => 148000,
                'rating' => 4.91,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1461360370896-922624d12aa1?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Novel pengantar sejarah filsafat Barat dari era Yunani Kuno hingga modern yang dikemas melalui surat-surat misterius kepada seorang remaja.',
            ],
            [
                'judul' => 'Man\'s Search for Meaning',
                'penulis' => 'Viktor E. Frankl',
                'kategori' => 'Nonfiksi',
                'genre' => 'Psikologi & Filsafat',
                'tahun_terbit' => 1946,
                'harga' => 92000,
                'rating' => 4.94,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Memoar sekaligus pengantar terapi logoterapi tentang bagaimana manusia menemukan makna hidup bahkan di tengah penderitaan paling ekstrem.',
            ],
            [
                'judul' => 'Sebuah Seni untuk Bersikap Bodo Amat',
                'penulis' => 'Mark Manson',
                'kategori' => 'Nonfiksi',
                'genre' => 'Pengembangan Diri & Motivasi',
                'tahun_terbit' => 2016,
                'harga' => 95000,
                'rating' => 4.78,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Pendekatan realistis dan lugas dalam memprioritaskan hal-hal yang benar-benar penting di tengah tekanan budaya positif yang berlebihan.',
            ],
            [
                'judul' => 'Berani Tidak Disukai',
                'penulis' => 'Ichiro Kishimi & Fumitake Koga',
                'kategori' => 'Nonfiksi',
                'genre' => 'Psikologi & Filsafat',
                'tahun_terbit' => 2013,
                'harga' => 98000,
                'rating' => 4.87,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Dialog antara seorang filsuf dan pemuda mengenai psikologi Alfred Adler tentang kebebasan memilih kebahagiaan tanpa terbebani masa lalu.',
            ],
            [
                'judul' => 'Rich Dad Poor Dad',
                'penulis' => 'Robert T. Kiyosaki',
                'kategori' => 'Nonfiksi',
                'genre' => 'Bisnis, Keuangan & Ekonomi',
                'tahun_terbit' => 1997,
                'harga' => 99000,
                'rating' => 4.82,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Perbandingan pola pikir literasi finansial tentang aset, liabilitas, dan cara membuat uang bekerja untuk membangun kebebasan finansial.',
            ],
            [
                'judul' => '1984',
                'penulis' => 'George Orwell',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Ilmiah (Sci-Fi)',
                'tahun_terbit' => 1949,
                'harga' => 89000,
                'rating' => 4.92,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Novel distopia ikonik tentang pengawasan totaliter Big Brother, manipulasi bahasa, dan perlawanan menjaga kebebasan berpikir.',
            ],
            [
                'judul' => 'Project Hail Mary',
                'penulis' => 'Andy Weir',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Ilmiah (Sci-Fi)',
                'tahun_terbit' => 2021,
                'harga' => 168000,
                'rating' => 4.95,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Seorang astronot terbangun dari koma di pesawat antarbintang tanpa ingatan, mengemban misi menyelamatkan matahari dan bumi dari kepunahan.',
            ],
            [
                'judul' => 'Laut Bercerita (Edisi Kolektor)',
                'penulis' => 'Leila S. Chudori',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Realistis (Realistic Fiction)',
                'tahun_terbit' => 2020,
                'harga' => 145000,
                'rating' => 4.95,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Refleksi mendalam keluarga yang ditinggalkan dan perjuangan merawat ingatan kolektif generasi muda Indonesia.',
            ],
        ];

        foreach ($bukuEkstra as $data) {
            $buku = Buku::updateOrCreate(['judul' => $data['judul']], $data);

            if (isset($kriteriaMap['C2'])) {
                PenilaianBuku::updateOrCreate(['buku_id' => $buku->id, 'kriteria_id' => $kriteriaMap['C2']->id], ['nilai' => $buku->harga]);
            }
            if (isset($kriteriaMap['C3'])) {
                PenilaianBuku::updateOrCreate(['buku_id' => $buku->id, 'kriteria_id' => $kriteriaMap['C3']->id], ['nilai' => $buku->rating]);
            }
            if (isset($kriteriaMap['C4'])) {
                PenilaianBuku::updateOrCreate(['buku_id' => $buku->id, 'kriteria_id' => $kriteriaMap['C4']->id], ['nilai' => $buku->kesulitan]);
            }
        }
    }
}