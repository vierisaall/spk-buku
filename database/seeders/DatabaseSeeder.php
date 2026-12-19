<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kriteria;
use App\Models\PenilaianBuku;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Pembaca
        User::updateOrCreate(
            ['email' => 'mvierisaldiraa@gmail.com'],
            ['name' => 'M. Vieris Aldira', 'password' => Hash::make('Aldira0101'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'pembaca@aksara.id'],
            ['name' => 'Pembaca Kurasi', 'password' => Hash::make('password123'), 'role' => 'pembaca']
        );

        // 2. 4 Kriteria Metode SAW
        $kriteriaData = [
            ['kode' => 'C1', 'nama_kriteria' => 'Kesesuaian Kategori & Genre', 'jenis' => 'benefit', 'bobot_default' => 0.35, 'keterangan' => 'Genre Utama=100, Genre Sekunder=85, Satu Kategori (Fiksi/Nonfiksi)=65, Lintas Kategori=30'],
            ['kode' => 'C2', 'nama_kriteria' => 'Harga Buku', 'jenis' => 'cost', 'bobot_default' => 0.25, 'keterangan' => 'Keterjangkauan harga dalam Rupiah (Semakin murah semakin tinggi nilai normalisasi)'],
            ['kode' => 'C3', 'nama_kriteria' => 'Rating Pembaca', 'jenis' => 'benefit', 'bobot_default' => 0.25, 'keterangan' => 'Skor ulasan rata-rata pembaca (Skala 1.00 - 5.00)'],
            ['kode' => 'C4', 'nama_kriteria' => 'Tingkat Kesulitan Bacaan', 'jenis' => 'benefit', 'bobot_default' => 0.15, 'keterangan' => 'Kesesuaian kedalaman nalar bacaan (1=Pemula, 2=Menengah, 3=Lanjutan)'],
        ];

        $kriteriaMap = [];
        foreach ($kriteriaData as $k) {
            $kriteriaMap[$k['kode']] = Kriteria::updateOrCreate(['kode' => $k['kode']], $k);
        }

        // 3. 24 Koleksi Buku Kurasi (Mencakup 9 Genre Fiksi & 8 Genre Nonfiksi)
        $daftarBuku = [
            // ================= KATEGORI: FIKSI =================
            [
                'judul' => 'Laut Bercerita',
                'penulis' => 'Leila S. Chudori',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Sejarah (Historical Fiction)',
                'tahun_terbit' => 2017,
                'harga' => 115000,
                'rating' => 4.94,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Kisah persahabatan, cinta, dan pengkhianatan para aktivis mahasiswa 1998 yang dituturkan dengan prosa liris nan menggugah.',
            ],
            [
                'judul' => 'Bumi Manusia (Tetralogi Buru #1)',
                'penulis' => 'Pramoedya Ananta Toer',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Sejarah (Historical Fiction)',
                'tahun_terbit' => 1980,
                'harga' => 135000,
                'rating' => 4.96,
                'kesulitan' => 3,
                'sampul' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Roman sejarah monumental tentang Minke, pribumi terpelajar yang melawan diskriminasi kolonial Hindia Belanda lewat tulisan.',
            ],
            [
                'judul' => 'Seporsi Mie Ayam Sebelum Mati',
                'penulis' => 'Brian Khrisna',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Realistis (Realistic Fiction)',
                'tahun_terbit' => 2025,
                'harga' => 95000,
                'rating' => 4.88,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Drama kehidupan sehari-hari yang hangat namun mengharukan tentang seseorang yang menemukan kembali alasan bertahan hidup dari hal sederhana.',
            ],
            [
                'judul' => 'Pulang',
                'penulis' => 'Leila S. Chudori',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Sejarah (Historical Fiction)',
                'tahun_terbit' => 2012,
                'harga' => 128000,
                'rating' => 4.90,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Drama keluarga eksil politik Indonesia di Paris yang merindukan tanah air di tengah gejolak peristiwa 1965 dan Mei 1998.',
            ],
            [
                'judul' => 'Sisi Tergelap Surga',
                'penulis' => 'Brian Khrisna',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Realistis (Realistic Fiction)',
                'tahun_terbit' => 2023,
                'harga' => 99000,
                'rating' => 4.82,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1519682337058-a94d519337bc?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Potret realistis perjuangan kaum urban Jakarta dalam mengadu nasib di antara gemerlap kota dan kerasnya realitas hidup.',
            ],
            [
                'judul' => 'Hujan',
                'penulis' => 'Tere Liye',
                'kategori' => 'Fiksi',
                'genre' => 'Romansa',
                'tahun_terbit' => 2016,
                'harga' => 95000,
                'rating' => 4.85,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Kisah cinta dan persahabatan Lail dan Esok di tengah bencana alam dahsyat tahun 2042 dan teknologi penghapus memori.',
            ],
            [
                'judul' => 'Perahu Kertas',
                'penulis' => 'Dee Lestari',
                'kategori' => 'Fiksi',
                'genre' => 'Romansa',
                'tahun_terbit' => 2009,
                'harga' => 105000,
                'rating' => 4.76,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1476275466078-4007374efbbe?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Romansa slice-of-life tentang Kugy dan Keenan yang saling mengagumi sambil mengejar impian seni dan kepenulisan.',
            ],
            [
                'judul' => 'The Name of the Wind',
                'penulis' => 'Patrick Rothfuss',
                'kategori' => 'Fiksi',
                'genre' => 'Fantasi',
                'tahun_terbit' => 2007,
                'harga' => 185000,
                'rating' => 4.91,
                'kesulitan' => 3,
                'sampul' => 'https://images.unsplash.com/photo-1535905557558-afc4877a26fc?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Epik fantasi tentang Kvothe, penyihir dan musisi legendaris yang menceritakan kisah hidupnya di dunia penuh sihir simpatetik.',
            ],
            [
                'judul' => 'Dune',
                'penulis' => 'Frank Herbert',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Ilmiah (Sci-Fi)',
                'tahun_terbit' => 1965,
                'harga' => 195000,
                'rating' => 4.89,
                'kesulitan' => 3,
                'sampul' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Mahakarya fiksi ilmiah tentang intrik politik antar-planet, ekologi gurun Arrakis, dan masa depan peradaban manusia.',
            ],
            [
                'judul' => 'The Devotion of Suspect X',
                'penulis' => 'Keigo Higashino',
                'kategori' => 'Fiksi',
                'genre' => 'Misteri & Thriller',
                'tahun_terbit' => 2005,
                'harga' => 112000,
                'rating' => 4.87,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1550399105-c4db5fb85c18?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Duel kecerdasan antara seorang jenius matematika dan detektif fisika dalam menyusun serta membongkar alibi pembunuhan sempurna.',
            ],
            [
                'judul' => 'Kisah Tanah Jawa: Jogja Hidden Story',
                'penulis' => 'Bonaventura D. Genta',
                'kategori' => 'Fiksi',
                'genre' => 'Horor',
                'tahun_terbit' => 2018,
                'harga' => 88000,
                'rating' => 4.65,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1509266272358-7701da638078?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Penelusuran kisah mistis, mitos urban, dan sisi supranatural tempat-tempat bersejarah di tanah Jawa.',
            ],
            [
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'kategori' => 'Fiksi',
                'genre' => 'Fiksi Remaja (YA) & Anak',
                'tahun_terbit' => 2005,
                'harga' => 94000,
                'rating' => 4.86,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Kisah inspiratif persahabatan sepuluh anak Belitung yang berjuang meraih mimpi di sekolah sederhana penuh keterbatasan.',
            ],
            [
                'judul' => 'Marmut Merah Jambu',
                'penulis' => 'Raditya Dika',
                'kategori' => 'Fiksi',
                'genre' => 'Humor & Fanfiction',
                'tahun_terbit' => 2010,
                'harga' => 79000,
                'rating' => 4.62,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1513001900722-370f803f498d?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Kumpulan cerita komedi jenaka seputar cinta pertama, masa SMA, dan kejadian absurd dalam persahabatan.',
            ],

            // ================= KATEGORI: NONFIKSI =================
            [
                'judul' => 'Meditations (Renungan)',
                'penulis' => 'Marcus Aurelius',
                'kategori' => 'Nonfiksi',
                'genre' => 'Psikologi & Filsafat',
                'tahun_terbit' => 180,
                'harga' => 85000,
                'rating' => 4.93,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1461360370896-922624d12aa1?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Catatan pribadi Kaisar Romawi tentang filsafat Stoikisme, pengendalian diri, kebajikan, dan ketenangan batin menghadapi cobaan.',
            ],
            [
                'judul' => 'Thus Spoke Zarathustra',
                'penulis' => 'Friedrich Nietzsche',
                'kategori' => 'Nonfiksi',
                'genre' => 'Psikologi & Filsafat',
                'tahun_terbit' => 1883,
                'harga' => 120000,
                'rating' => 4.84,
                'kesulitan' => 3,
                'sampul' => 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Karya filsafat puitis tentang penciptaan nilai-nilai baru, kehendak untuk berkuasa, dan melampaui batas diri manusia.',
            ],
            [
                'judul' => 'Filosofi Teras',
                'penulis' => 'Henry Manampiring',
                'kategori' => 'Nonfiksi',
                'genre' => 'Psikologi & Filsafat',
                'tahun_terbit' => 2018,
                'harga' => 98000,
                'rating' => 4.88,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Pengantar praktis filsafat Stoa Yunani-Romawi kuno untuk mengatasi kecemasan dan emosi negatif di kehidupan modern.',
            ],
            [
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'kategori' => 'Nonfiksi',
                'genre' => 'Pengembangan Diri & Motivasi',
                'tahun_terbit' => 2018,
                'harga' => 108000,
                'rating' => 4.92,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Panduan ilmiah membangun kebiasaan kecil yang berdampak luar biasa melalui empat hukum perubahan perilaku.',
            ],
            [
                'judul' => 'Catatan Seorang Demonstran',
                'penulis' => 'Soe Hok Gie',
                'kategori' => 'Nonfiksi',
                'genre' => 'Biografi, Otobiografi & Memoar',
                'tahun_terbit' => 1983,
                'harga' => 105000,
                'rating' => 4.91,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Catatan harian otentik aktivis mahasiswa tahun 1960-an yang jujur, kritis terhadap kekuasaan, dan mencintai alam.',
            ],
            [
                'judul' => 'Sapiens: Riwayat Singkat Umat Manusia',
                'penulis' => 'Yuval Noah Harari',
                'kategori' => 'Nonfiksi',
                'genre' => 'Sejarah',
                'tahun_terbit' => 2011,
                'harga' => 149000,
                'rating' => 4.90,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Analisis sejarah besar umat manusia mulai dari revolusi kognitif, pertanian, penyatuan global, hingga revolusi sains.',
            ],
            [
                'judul' => 'Cosmos',
                'penulis' => 'Carl Sagan',
                'kategori' => 'Nonfiksi',
                'genre' => 'Sains Populer & Teknologi',
                'tahun_terbit' => 1980,
                'harga' => 145000,
                'rating' => 4.93,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Penjelasan astronomi, evolusi kosmik, dan metode ilmiah dengan bahasa puitis yang menggugah rasa ingin tahu.',
            ],
            [
                'judul' => 'The Psychology of Money',
                'penulis' => 'Morgan Housel',
                'kategori' => 'Nonfiksi',
                'genre' => 'Bisnis, Keuangan & Ekonomi',
                'tahun_terbit' => 2020,
                'harga' => 102000,
                'rating' => 4.89,
                'kesulitan' => 1,
                'sampul' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Pelajaran abadi mengenai kekayaan, ketamakan, dan kebahagiaan melalui 19 cerita pendek tentang perilaku manusia mengelola uang.',
            ],
            [
                'judul' => 'In Cold Blood',
                'penulis' => 'Truman Capote',
                'kategori' => 'Nonfiksi',
                'genre' => 'Kriminal Nyata (True Crime)',
                'tahun_terbit' => 1966,
                'harga' => 138000,
                'rating' => 4.79,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1589998059171-988d887df646?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Jurnalisme investigasi klasik yang merekonstruksi kasus pembunuhan nyata di Kansas beserta psikologi pelakunya.',
            ],
            [
                'judul' => 'Why We Sleep: Mengungkap Manfaat Tidur & Mimpi',
                'penulis' => 'Matthew Walker',
                'kategori' => 'Nonfiksi',
                'genre' => 'Buku Panduan, Kesehatan & Akademik',
                'tahun_terbit' => 2017,
                'harga' => 132000,
                'rating' => 4.85,
                'kesulitan' => 2,
                'sampul' => 'https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Panduan ilmiah berbasis riset neurosains tentang peran krusial tidur bagi memori, imunitas, dan kesehatan mental.',
            ],
            [
                'judul' => 'Madilog: Materialisme, Dialektika, dan Logika',
                'penulis' => 'Tan Malaka',
                'kategori' => 'Nonfiksi',
                'genre' => 'Psikologi & Filsafat',
                'tahun_terbit' => 1943,
                'harga' => 110000,
                'rating' => 4.89,
                'kesulitan' => 3,
                'sampul' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80',
                'sinopsis' => 'Karya filsafat Indonesia tentang cara berpikir rasional, dialektis, dan ilmiah untuk memerdekakan cara pandang.',
            ],
        ];

        foreach ($daftarBuku as $data) {
            $buku = Buku::updateOrCreate(['judul' => $data['judul']], $data);

            PenilaianBuku::updateOrCreate(['buku_id' => $buku->id, 'kriteria_id' => $kriteriaMap['C2']->id], ['nilai' => $buku->harga]);
            PenilaianBuku::updateOrCreate(['buku_id' => $buku->id, 'kriteria_id' => $kriteriaMap['C3']->id], ['nilai' => $buku->rating]);
            PenilaianBuku::updateOrCreate(['buku_id' => $buku->id, 'kriteria_id' => $kriteriaMap['C4']->id], ['nilai' => $buku->kesulitan]);
        }
    }
}