-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 10:17 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_spk_buku`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `kategori` enum('Fiksi','Nonfiksi') NOT NULL,
  `genre` varchar(255) NOT NULL,
  `tahun_terbit` int(11) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `rating` decimal(3,2) NOT NULL,
  `kesulitan` tinyint(4) NOT NULL,
  `sampul` varchar(255) DEFAULT NULL,
  `sinopsis` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `judul`, `penulis`, `kategori`, `genre`, `tahun_terbit`, `harga`, `rating`, `kesulitan`, `sampul`, `sinopsis`, `created_at`, `updated_at`) VALUES
(2, 'Bumi Manusia (Tetralogi Buru #1)', 'Pramoedya Ananta Toer', 'Fiksi', 'Fiksi Sejarah (Historical Fiction)', 1980, 135000.00, 4.96, 3, '/storage/sampul-buku/bicrUHMUKJrukEzHvyQE6gjju92W4F84ircyCXdW.jpg', 'Roman sejarah monumental tentang Minke, pribumi terpelajar yang melawan diskriminasi kolonial Hindia Belanda lewat tulisan.', '2026-12-11 00:54:25', '2026-12-11 15:20:17'),
(3, 'Seporsi Mie Ayam Sebelum Mati', 'Brian Khrisna', 'Fiksi', 'Fiksi Realistis (Realistic Fiction)', 2025, 95000.00, 4.88, 1, '/storage/sampul-buku/CMIGdSPtG848h30YVF17GRBmDv2fddh95Y3zIXay.jpg', 'Drama kehidupan sehari-hari yang hangat namun mengharukan tentang seseorang yang menemukan kembali alasan bertahan hidup dari hal sederhana.', '2026-12-11 00:54:25', '2026-12-11 15:20:28'),
(4, 'Pulang', 'Leila S. Chudori', 'Fiksi', 'Fiksi Sejarah (Historical Fiction)', 2012, 128000.00, 4.90, 2, '/storage/sampul-buku/0abToZWn5baP8seFdTKBQH69xwQjjnd2sc20JTVN.jpg', 'Drama keluarga eksil politik Indonesia di Paris yang merindukan tanah air di tengah gejolak peristiwa 1965 dan Mei 1998.', '2026-12-11 00:54:25', '2026-12-11 15:20:55'),
(5, 'Sisi Tergelap Surga', 'Brian Khrisna', 'Fiksi', 'Fiksi Realistis (Realistic Fiction)', 2023, 99000.00, 4.82, 1, '/storage/sampul-buku/2m6Cgu4t59qNBZO09ou3n7xE5vwn6hHtoa9UVPO7.jpg', 'Potret realistis perjuangan kaum urban Jakarta dalam mengadu nasib di antara gemerlap kota dan kerasnya realitas hidup.', '2026-12-11 00:54:25', '2026-12-11 15:21:07'),
(6, 'Hujan', 'Tere Liye', 'Fiksi', 'Romansa', 2016, 95000.00, 4.85, 1, '/storage/sampul-buku/TSj2DPDjbFbeUl4b45PyWrUN7RD1pkHPgtKkKR5F.jpg', 'Kisah cinta dan persahabatan Lail dan Esok di tengah bencana alam dahsyat tahun 2042 dan teknologi penghapus memori.', '2026-12-11 00:54:25', '2026-12-11 15:25:00'),
(7, 'Perahu Kertas', 'Dee Lestari', 'Fiksi', 'Romansa', 2009, 105000.00, 4.76, 1, '/storage/sampul-buku/WMo9KWg3hiWGXl5ly7aMiawouojGfMfgmbYRipK4.jpg', 'Romansa slice-of-life tentang Kugy dan Keenan yang saling mengagumi sambil mengejar impian seni dan kepenulisan.', '2026-12-11 00:54:25', '2026-12-11 15:24:50'),
(8, 'The Name of the Wind', 'Patrick Rothfuss', 'Fiksi', 'Fantasi', 2007, 185000.00, 4.91, 3, '/storage/sampul-buku/gn4syutZUKHuhmBlVl9MJkoIcmLpXHRMf155Bvy7.jpg', 'Epik fantasi tentang Kvothe, penyihir dan musisi legendaris yang menceritakan kisah hidupnya di dunia penuh sihir simpatetik.', '2026-12-11 00:54:25', '2026-12-11 15:24:39'),
(9, 'Dune', 'Frank Herbert', 'Fiksi', 'Fiksi Ilmiah (Sci-Fi)', 1965, 195000.00, 4.89, 3, '/storage/sampul-buku/kBkqqmXwtBUPcOwGrCfwlo1wEYLODpvfaGhjL2si.jpg', 'Mahakarya fiksi ilmiah tentang intrik politik antar-planet, ekologi gurun Arrakis, dan masa depan peradaban manusia.', '2026-12-11 00:54:25', '2026-12-11 15:24:24'),
(11, 'Kisah Tanah Jawa: Jogja Hidden Story', 'Bonaventura D. Genta', 'Fiksi', 'Horor', 2018, 88000.00, 4.65, 1, '/storage/sampul-buku/CpVqos6QOlGQX2Hu2eWy5rabosC1awwzrSgNZAnm.jpg', 'Penelusuran kisah mistis, mitos urban, dan sisi supranatural tempat-tempat bersejarah di tanah Jawa.', '2026-12-11 00:54:25', '2026-12-11 15:24:14'),
(12, 'Laskar Pelangi', 'Andrea Hirata', 'Fiksi', 'Fiksi Remaja (YA) & Anak', 2005, 94000.00, 4.86, 1, '/storage/sampul-buku/xpoO9q1yI9aKN38KBpUiOcfGctOxupbM1N6OWiXm.jpg', 'Kisah inspiratif persahabatan sepuluh anak Belitung yang berjuang meraih mimpi di sekolah sederhana penuh keterbatasan.', '2026-12-11 00:54:26', '2026-12-11 15:08:58'),
(13, 'Marmut Merah Jambu', 'Raditya Dika', 'Fiksi', 'Humor & Fanfiction', 2010, 79000.00, 4.62, 1, '/storage/sampul-buku/qpuksmQQGnPxxM0cZgetUNI6PTiDXV3wN9lGQMg2.jpg', 'Kumpulan cerita komedi jenaka seputar cinta pertama, masa SMA, dan kejadian absurd dalam persahabatan.', '2026-12-11 00:54:26', '2026-12-11 15:09:10'),
(15, 'Thus Spoke Zarathustra', 'Friedrich Nietzsche', 'Nonfiksi', 'Psikologi & Filsafat', 1883, 120000.00, 4.84, 3, '/storage/sampul-buku/r6dfupbdAocE8PYxSKCgdnIZdFhH4cECaAqAWgNi.jpg', 'Karya filsafat puitis tentang penciptaan nilai-nilai baru, kehendak untuk berkuasa, dan melampaui batas diri manusia.', '2026-12-11 00:54:26', '2026-12-11 15:12:58'),
(16, 'Filosofi Teras', 'Henry Manampiring', 'Nonfiksi', 'Psikologi & Filsafat', 2018, 98000.00, 4.88, 1, '/storage/sampul-buku/a6ULnsH4Tr4QzRcpax9FiIHgxsrYCALR8syQyaLb.jpg', 'Pengantar praktis filsafat Stoa Yunani-Romawi kuno untuk mengatasi kecemasan dan emosi negatif di kehidupan modern.', '2026-12-11 00:54:26', '2026-12-11 15:13:11'),
(17, 'Atomic Habits', 'James Clear', 'Nonfiksi', 'Pengembangan Diri & Motivasi', 2018, 108000.00, 4.92, 1, '/storage/sampul-buku/h2xSKoev4RZxgFMnwzPuW1xPPITxioNHxv4sS7es.jpg', 'Panduan ilmiah membangun kebiasaan kecil yang berdampak luar biasa melalui empat hukum perubahan perilaku.', '2026-12-11 00:54:26', '2026-12-11 15:15:54'),
(18, 'Catatan Seorang Demonstran', 'Soe Hok Gie', 'Nonfiksi', 'Biografi, Otobiografi & Memoar', 1983, 105000.00, 4.91, 2, '/storage/sampul-buku/k9gZT3AdpRIFn3KBzXl0wXzOdnl2UEDSLhexUytz.jpg', 'Catatan harian otentik aktivis mahasiswa tahun 1960-an yang jujur, kritis terhadap kekuasaan, dan mencintai alam.', '2026-12-11 00:54:26', '2026-12-11 15:16:51'),
(19, 'Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari', 'Nonfiksi', 'Sejarah', 2011, 149000.00, 4.90, 2, '/storage/sampul-buku/a1TecgXlE5FpANXl0R7IRTZyY5r3poNs7HikyiRj.jpg', 'Analisis sejarah besar umat manusia mulai dari revolusi kognitif, pertanian, penyatuan global, hingga revolusi sains.', '2026-12-11 00:54:26', '2026-12-11 15:16:23'),
(20, 'Cosmos', 'Carl Sagan', 'Nonfiksi', 'Sains Populer & Teknologi', 1980, 145000.00, 4.93, 2, '/storage/sampul-buku/jFK30R0JWUYv1fPMA1eVcnyn1oVXAdIbebffKjr7.jpg', 'Penjelasan astronomi, evolusi kosmik, dan metode ilmiah dengan bahasa puitis yang menggugah rasa ingin tahu.', '2026-12-11 00:54:26', '2026-12-11 15:17:07'),
(21, 'The Psychology of Money', 'Morgan Housel', 'Nonfiksi', 'Bisnis, Keuangan & Ekonomi', 2020, 102000.00, 4.89, 1, '/storage/sampul-buku/0jCzzEdm2RcjVNaXrtKiHOHLx8oRjEHwZFUdJ6SS.jpg', 'Pelajaran abadi mengenai kekayaan, ketamakan, dan kebahagiaan melalui 19 cerita pendek tentang perilaku manusia mengelola uang.', '2026-12-11 00:54:26', '2026-12-11 15:17:21'),
(22, 'In Cold Blood', 'Truman Capote', 'Nonfiksi', 'Kriminal Nyata (True Crime)', 1966, 138000.00, 4.79, 2, '/storage/sampul-buku/cI697WUVrvkuAvsW6fQ6dp6Hg4wEUQHMARwx10fM.jpg', 'Jurnalisme investigasi klasik yang merekonstruksi kasus pembunuhan nyata di Kansas beserta psikologi pelakunya.', '2026-12-11 00:54:26', '2026-12-11 15:19:45'),
(23, 'Why We Sleep: Mengungkap Manfaat Tidur & Mimpi', 'Matthew Walker', 'Nonfiksi', 'Buku Panduan, Kesehatan & Akademik', 2017, 132000.00, 4.85, 2, '/storage/sampul-buku/miQ6M9QxPmCT1BUtrkQBYSI71ORI1sp2BDQ2fYZ7.jpg', 'Panduan ilmiah berbasis riset neurosains tentang peran krusial tidur bagi memori, imunitas, dan kesehatan mental.', '2026-12-11 00:54:26', '2026-12-11 15:21:35'),
(24, 'Madilog: Materialisme, Dialektika, dan Logika', 'Tan Malaka', 'Nonfiksi', 'Psikologi & Filsafat', 1943, 110000.00, 4.89, 3, '/storage/sampul-buku/3RK5nfGj60G5EabqoMCD5iGP54CBYZUMSodSsyfi.jpg', 'Karya filsafat Indonesia tentang cara berpikir rasional, dialektis, dan ilmiah untuk memerdekakan cara pandang.', '2026-12-11 00:54:26', '2026-12-11 15:20:06'),
(25, 'Crime and Punishment (Kejahatan dan Hukuman)', 'Fyodor Dostoevsky', 'Fiksi', 'Misteri & Thriller', 1866, 165000.00, 4.95, 3, '/storage/sampul-buku/hrBfhkmZj1RsfAl2WGCCHDTWaFftMCm9q35m1ykV.jpg', 'Mahakarya psikologis Rusia tentang Raskolnikov, mantan mahasiswa miskin di St. Petersburg yang bergulat dengan rasa bersalah, moralitas, dan penebusan setelah melakukan pembunuhan.', '2026-12-11 14:52:02', '2026-12-11 14:55:59'),
(26, 'The Brothers Karamazov', 'Fyodor Dostoevsky', 'Fiksi', 'Fiksi Realistis (Realistic Fiction)', 1880, 189000.00, 4.96, 3, '/storage/sampul-buku/P6fTUqHHVova1a2fOdKn9QJjAthwCyZ9HTv6sGDs.jpg', 'Drama filosofis mendalam mengenai iman, keraguan, kehendak bebas, dan tragedi keluarga Karamazov yang mengguncang sastra dunia.', '2026-12-11 14:52:02', '2026-12-11 14:56:19'),
(27, 'White Nights (Malam-Malam Putih)', 'Fyodor Dostoevsky', 'Fiksi', 'Romansa', 1848, 160000.00, 4.87, 2, '/storage/sampul-buku/X6RKgNv0n7sA6p31lJPc8aAOawTbYObt2BvKoKaM.jpg', 'Novelet puitis tentang seorang pemimpi kesepian di St. Petersburg yang jatuh cinta pada Nastenka selama empat malam musim panas yang tak terlupakan.', '2026-12-11 14:52:02', '2026-12-11 15:34:26'),
(28, 'Ronggeng Dukuh Paruk', 'Ahmad Tohari', 'Fiksi', 'Fiksi Sejarah (Historical Fiction)', 1982, 118000.00, 4.92, 2, '/storage/sampul-buku/fQ5N1bqjBl1Ptkf42qD1vCGlKopxE4ERrOvI4eOv.jpg', 'Trilogi sastra Indonesia tentang Srintil, penari ronggeng di desa terpencil Banyumas yang hidupnya terpusar dalam tradisi dan gejolak politik 1965.', '2026-12-11 14:52:02', '2026-12-11 15:01:03'),
(29, 'Cantik Itu Luka', 'Eka Kurniawan', 'Fiksi', 'Fiksi Sejarah (Historical Fiction)', 2002, 132000.00, 4.88, 3, '/storage/sampul-buku/y3z3kOPCxdPgKkRwmomdZRvnnQLQrP1Wo9T6aheH.jpg', 'Epik realisme magis tentang Dewi Ayu dan keempat putrinya yang menyingkap sejarah kelam kolonialisme hingga kemerdekaan Indonesia.', '2026-12-11 14:52:02', '2026-12-11 15:01:14'),
(30, 'Gadis Kretek', 'Ratih Kumala', 'Fiksi', 'Fiksi Sejarah (Historical Fiction)', 2012, 98000.00, 4.83, 1, '/storage/sampul-buku/7vRPHM1lPCrrrTNCosIY8qBY5GjRcLBLTh50dd90.jpg', 'Penelusuran jejak sejarah industri kretek di Jawa sekaligus kisah cinta rahasia di masa lalu melalui pencarian sosok Jeng Yah.', '2026-12-11 14:52:02', '2026-12-11 15:01:27'),
(31, 'Negeri 5 Menara', 'Ahmad Fuadi', 'Fiksi', 'Fiksi Remaja (YA) & Anak', 2009, 96000.00, 4.84, 1, '/storage/sampul-buku/fNhys5dcm2TDZmauHsfRMXgEWU93Eldmy0HLAvw9.jpg', 'Kisah enam sahabat santri dari berbagai penjuru Nusantara yang merajut mimpi menaklukkan dunia dengan mantra Man Jadda Wajada.', '2026-12-11 14:52:02', '2026-12-11 15:01:37'),
(32, 'Pedagogy of the Oppressed (Pendidikan Kaum Tertindas)', 'Paulo Freire', 'Nonfiksi', 'Buku Panduan, Kesehatan & Akademik', 1968, 115000.00, 4.91, 3, '/storage/sampul-buku/I2A0MSq39TTraHM6ro5QuiN5XDw9JSAgXJVHq45m.jpg', 'Karya klasik filsafat pendidikan kritis yang mengkritik sistem pendidikan gaya bank dan menawarkan dialog pembebasan kesadaran manusia.', '2026-12-11 14:52:02', '2026-12-11 15:01:53'),
(33, 'Dunia Sophie (Sophie\'s World)', 'Jostein Gaarder', 'Nonfiksi', 'Psikologi & Filsafat', 1991, 190000.00, 4.91, 2, '/storage/sampul-buku/iXXyc0LG3i907xYWWPwir7YdqdU5TwinVscmnwQL.jpg', 'Novel pengantar sejarah filsafat Barat dari era Yunani Kuno hingga modern yang dikemas melalui surat-surat misterius kepada seorang remaja.', '2026-12-11 14:52:02', '2026-12-11 15:34:49'),
(35, 'Sebuah Seni untuk Bersikap Bodo Amat', 'Mark Manson', 'Nonfiksi', 'Pengembangan Diri & Motivasi', 2016, 95000.00, 4.78, 1, '/storage/sampul-buku/YEmmV2ECgFjuatxGmOjroTdxKjgTGvOSEmwD0IWj.jpg', 'Pendekatan realistis dan lugas dalam memprioritaskan hal-hal yang benar-benar penting di tengah tekanan budaya positif yang berlebihan.', '2026-12-11 14:52:02', '2026-12-11 15:07:11'),
(36, 'Berani Tidak Disukai', 'Ichiro Kishimi & Fumitake Koga', 'Nonfiksi', 'Psikologi & Filsafat', 2013, 98000.00, 4.87, 1, '/storage/sampul-buku/JJRcBsd4qjWMaSNoW46xwmNssINDThhlmaOoj59i.jpg', 'Dialog antara seorang filsuf dan pemuda mengenai psikologi Alfred Adler tentang kebebasan memilih kebahagiaan tanpa terbebani masa lalu.', '2026-12-11 14:52:02', '2026-12-11 15:07:29'),
(37, 'Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'Nonfiksi', 'Bisnis, Keuangan & Ekonomi', 1997, 99000.00, 4.82, 1, '/storage/sampul-buku/1AzWgrFaopDa5um73BQap9LjJ2nQxNHKmm5VkVxV.jpg', 'Perbandingan pola pikir literasi finansial tentang aset, liabilitas, dan cara membuat uang bekerja untuk membangun kebebasan finansial.', '2026-12-11 14:52:02', '2026-12-11 15:07:43'),
(38, '1984', 'George Orwell', 'Fiksi', 'Fiksi Ilmiah (Sci-Fi)', 1949, 89000.00, 4.92, 2, '/storage/sampul-buku/H8akfw1BvoSlhWb55yA4tue9FrlWKjne4uitbnoI.jpg', 'Novel distopia ikonik tentang pengawasan totaliter Big Brother, manipulasi bahasa, dan perlawanan menjaga kebebasan berpikir.', '2026-12-11 14:52:02', '2026-12-11 15:08:07'),
(39, 'Project Hail Mary', 'Andy Weir', 'Fiksi', 'Fiksi Ilmiah (Sci-Fi)', 2021, 168000.00, 4.95, 2, '/storage/sampul-buku/wZu1QU6Y0g3MuwKZ6va3PDEbVhOhaVkROECfLSJh.jpg', 'Seorang astronot terbangun dari koma di pesawat antarbintang tanpa ingatan, mengemban misi menyelamatkan matahari dan bumi dari kepunahan.', '2026-12-11 14:52:02', '2026-12-11 15:08:22'),
(40, 'Laut Bercerita', 'Leila S. Chudori', 'Fiksi', 'Fiksi Realistis (Realistic Fiction)', 2020, 145000.00, 4.95, 2, '/storage/sampul-buku/ZUBKkToG6RRc4iYbgwUoMbue9LpAbBTeVTUOFSjt.jpg', 'Refleksi mendalam keluarga yang ditinggalkan dan perjuangan merawat ingatan kolektif generasi muda Indonesia.', '2026-12-11 14:52:02', '2026-12-11 15:08:43'),
(41, 'Janji', 'Tere Liye', 'Fiksi', 'Fiksi Drama, Slice of Life', 2021, 120000.00, 4.50, 1, '/storage/sampul-buku/QOlzaXEg87gRaTo3L8Vf3D2wzvciqdBzieVCBGjY.jpg', 'Perjalanan tiga sekawan pembuat onar di sebuah sekolah agama yang diberi tugas khusus oleh Buya untuk mencari Bahar, mantan murid masa lalu yang memegang teguh lima pesan penting', '2026-12-11 15:28:00', '2026-12-11 15:28:00'),
(42, 'The Lord Of The Rings', 'J. R. R. Tolkien', 'Fiksi', 'Fiksi Fantasi', 1954, 200000.00, 5.00, 2, '/storage/sampul-buku/FjCdRLMCTw4BEyfbGam44AVvEeVLPxpyKTBJJ8ln.jpg', 'Mengisahkan perjalanan hobbit Frodo Baggins untuk menghancurkan Cincin Utama (One Ring) milik penguasa kegelapan Sauron di Gunung Api Mordor demi menyelamatkan Middle-earth', '2026-12-11 18:59:33', '2026-12-11 19:01:14'),
(43, 'The Chronicles of Narnia', 'C.S. Lewis', 'Fiksi', 'Fiksi Fantasi, Adventure', 1950, 200000.00, 4.90, 2, '/storage/sampul-buku/8IjtCveYxdKmaA5ZEAHz2GVyMIOXAQ09isC9VRxS.jpg', 'Petualangan anak-anak dari dunia nyata yang masuk ke dunia sihir bernama Narnia dan membantu singa agung Aslan menyelamatkan dunia tersebut dari kejahatan.', '2026-12-11 19:08:40', '2026-12-11 19:08:40');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kriteria`
--

CREATE TABLE `kriteria` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL,
  `nama_kriteria` varchar(255) NOT NULL,
  `jenis` enum('benefit','cost') NOT NULL,
  `bobot_default` decimal(5,2) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kriteria`
--

INSERT INTO `kriteria` (`id`, `kode`, `nama_kriteria`, `jenis`, `bobot_default`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'C1', 'Kesesuaian Kategori & Genre', 'benefit', 0.50, 'Genre Utama=100, Genre Sekunder=85, Satu Kategori (Fiksi/Nonfiksi)=65, Lintas Kategori=30', '2026-12-11 00:54:25', '2026-12-11 18:55:36'),
(2, 'C2', 'Harga Buku', 'cost', 0.25, 'Keterjangkauan harga dalam Rupiah (Semakin murah semakin tinggi nilai normalisasi)', '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(3, 'C3', 'Rating Pembaca', 'benefit', 0.30, 'Skor ulasan rata-rata pembaca (Skala 1.00 - 5.00)', '2026-12-11 00:54:25', '2026-12-11 18:55:48'),
(4, 'C4', 'Tingkat Kesulitan Bacaan', 'benefit', 0.15, 'Kesesuaian kedalaman nalar bacaan (1=Pemula, 2=Menengah, 3=Lanjutan)', '2026-12-11 00:54:25', '2026-12-11 00:54:25');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_11_063141_create_buku_table', 1),
(5, '2026_12_11_063142_create_kriteria_table', 1),
(6, '2026_12_11_063143_create_penilaian_buku_table', 1),
(7, '2026_12_11_063144_create_riwayat_rekomendasi_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penilaian_buku`
--

CREATE TABLE `penilaian_buku` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `buku_id` bigint(20) UNSIGNED NOT NULL,
  `kriteria_id` bigint(20) UNSIGNED NOT NULL,
  `nilai` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penilaian_buku`
--

INSERT INTO `penilaian_buku` (`id`, `buku_id`, `kriteria_id`, `nilai`, `created_at`, `updated_at`) VALUES
(4, 2, 2, 135000.00, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(5, 2, 3, 4.96, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(6, 2, 4, 3.00, '2026-12-11 00:54:25', '2026-12-11 15:20:17'),
(7, 3, 2, 95000.00, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(8, 3, 3, 4.88, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(9, 3, 4, 1.00, '2026-12-11 00:54:25', '2026-12-11 15:20:28'),
(10, 4, 2, 128000.00, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(11, 4, 3, 4.90, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(12, 4, 4, 2.00, '2026-12-11 00:54:25', '2026-12-11 15:20:55'),
(13, 5, 2, 99000.00, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(14, 5, 3, 4.82, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(15, 5, 4, 1.00, '2026-12-11 00:54:25', '2026-12-11 15:21:07'),
(16, 6, 2, 95000.00, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(17, 6, 3, 4.85, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(18, 6, 4, 1.00, '2026-12-11 00:54:25', '2026-12-11 15:25:00'),
(19, 7, 2, 105000.00, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(20, 7, 3, 4.76, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(21, 7, 4, 1.00, '2026-12-11 00:54:25', '2026-12-11 15:24:50'),
(22, 8, 2, 185000.00, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(23, 8, 3, 4.91, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(24, 8, 4, 3.00, '2026-12-11 00:54:25', '2026-12-11 15:24:39'),
(25, 9, 2, 195000.00, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(26, 9, 3, 4.89, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(27, 9, 4, 3.00, '2026-12-11 00:54:25', '2026-12-11 15:24:24'),
(31, 11, 2, 88000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(32, 11, 3, 4.65, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(33, 11, 4, 1.00, '2026-12-11 00:54:26', '2026-12-11 15:24:14'),
(34, 12, 2, 94000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(35, 12, 3, 4.86, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(36, 12, 4, 1.00, '2026-12-11 00:54:26', '2026-12-11 15:08:58'),
(37, 13, 2, 79000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(38, 13, 3, 4.62, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(39, 13, 4, 1.00, '2026-12-11 00:54:26', '2026-12-11 15:09:10'),
(43, 15, 2, 120000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(44, 15, 3, 4.84, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(45, 15, 4, 3.00, '2026-12-11 00:54:26', '2026-12-11 15:12:58'),
(46, 16, 2, 98000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(47, 16, 3, 4.88, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(48, 16, 4, 1.00, '2026-12-11 00:54:26', '2026-12-11 15:13:11'),
(49, 17, 2, 108000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(50, 17, 3, 4.92, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(51, 17, 4, 1.00, '2026-12-11 00:54:26', '2026-12-11 15:15:54'),
(52, 18, 2, 105000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(53, 18, 3, 4.91, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(54, 18, 4, 2.00, '2026-12-11 00:54:26', '2026-12-11 15:16:51'),
(55, 19, 2, 149000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(56, 19, 3, 4.90, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(57, 19, 4, 2.00, '2026-12-11 00:54:26', '2026-12-11 15:16:23'),
(58, 20, 2, 145000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(59, 20, 3, 4.93, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(60, 20, 4, 2.00, '2026-12-11 00:54:26', '2026-12-11 15:17:07'),
(61, 21, 2, 102000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(62, 21, 3, 4.89, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(63, 21, 4, 1.00, '2026-12-11 00:54:26', '2026-12-11 15:17:21'),
(64, 22, 2, 138000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(65, 22, 3, 4.79, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(66, 22, 4, 2.00, '2026-12-11 00:54:26', '2026-12-11 15:19:45'),
(67, 23, 2, 132000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(68, 23, 3, 4.85, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(69, 23, 4, 2.00, '2026-12-11 00:54:26', '2026-12-11 15:21:35'),
(70, 24, 2, 110000.00, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(71, 24, 3, 4.89, '2026-12-11 00:54:26', '2026-12-11 00:54:26'),
(72, 24, 4, 3.00, '2026-12-11 00:54:26', '2026-12-11 15:20:06'),
(73, 25, 2, 165000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(74, 25, 3, 4.95, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(75, 25, 4, 3.00, '2026-12-11 14:52:02', '2026-12-11 14:55:59'),
(76, 26, 2, 189000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(77, 26, 3, 4.96, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(78, 26, 4, 3.00, '2026-12-11 14:52:02', '2026-12-11 14:56:19'),
(79, 27, 2, 160000.00, '2026-12-11 14:52:02', '2026-12-11 15:34:26'),
(80, 27, 3, 4.87, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(81, 27, 4, 2.00, '2026-12-11 14:52:02', '2026-12-11 15:34:26'),
(82, 28, 2, 118000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(83, 28, 3, 4.92, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(84, 28, 4, 2.00, '2026-12-11 14:52:02', '2026-12-11 15:01:03'),
(85, 29, 2, 132000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(86, 29, 3, 4.88, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(87, 29, 4, 3.00, '2026-12-11 14:52:02', '2026-12-11 15:01:14'),
(88, 30, 2, 98000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(89, 30, 3, 4.83, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(90, 30, 4, 1.00, '2026-12-11 14:52:02', '2026-12-11 15:01:27'),
(91, 31, 2, 96000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(92, 31, 3, 4.84, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(93, 31, 4, 1.00, '2026-12-11 14:52:02', '2026-12-11 15:01:37'),
(94, 32, 2, 115000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(95, 32, 3, 4.91, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(96, 32, 4, 3.00, '2026-12-11 14:52:02', '2026-12-11 15:01:53'),
(97, 33, 2, 190000.00, '2026-12-11 14:52:02', '2026-12-11 15:34:49'),
(98, 33, 3, 4.91, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(99, 33, 4, 2.00, '2026-12-11 14:52:02', '2026-12-11 15:34:49'),
(103, 35, 2, 95000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(104, 35, 3, 4.78, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(105, 35, 4, 1.00, '2026-12-11 14:52:02', '2026-12-11 15:07:11'),
(106, 36, 2, 98000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(107, 36, 3, 4.87, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(108, 36, 4, 1.00, '2026-12-11 14:52:02', '2026-12-11 15:07:29'),
(109, 37, 2, 99000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(110, 37, 3, 4.82, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(111, 37, 4, 1.00, '2026-12-11 14:52:02', '2026-12-11 15:07:43'),
(112, 38, 2, 89000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(113, 38, 3, 4.92, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(114, 38, 4, 2.00, '2026-12-11 14:52:02', '2026-12-11 15:08:07'),
(115, 39, 2, 168000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(116, 39, 3, 4.95, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(117, 39, 4, 2.00, '2026-12-11 14:52:02', '2026-12-11 15:08:22'),
(118, 40, 2, 145000.00, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(119, 40, 3, 4.95, '2026-12-11 14:52:02', '2026-12-11 14:52:02'),
(120, 40, 4, 2.00, '2026-12-11 14:52:02', '2026-12-11 15:08:43'),
(121, 41, 2, 120000.00, '2026-12-11 15:28:00', '2026-12-11 15:28:00'),
(122, 41, 3, 4.50, '2026-12-11 15:28:00', '2026-12-11 15:28:00'),
(123, 41, 4, 1.00, '2026-12-11 15:28:00', '2026-12-11 15:28:00'),
(124, 42, 2, 200000.00, '2026-12-11 18:59:33', '2026-12-11 18:59:33'),
(125, 42, 3, 5.00, '2026-12-11 18:59:33', '2026-12-11 18:59:33'),
(126, 42, 4, 2.00, '2026-12-11 18:59:33', '2026-12-11 19:01:14'),
(127, 43, 2, 200000.00, '2026-12-11 19:08:40', '2026-12-11 19:08:40'),
(128, 43, 3, 4.90, '2026-12-11 19:08:40', '2026-12-11 19:08:40'),
(129, 43, 4, 2.00, '2026-12-11 19:08:40', '2026-12-11 19:08:40');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_rekomendasi`
--

CREATE TABLE `riwayat_rekomendasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `buku_terbaik_id` bigint(20) UNSIGNED NOT NULL,
  `genre_pilihan` varchar(255) NOT NULL,
  `level_pilihan` tinyint(4) NOT NULL,
  `bobot_json` text NOT NULL,
  `skor_akhir` decimal(8,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riwayat_rekomendasi`
--

INSERT INTO `riwayat_rekomendasi` (`id`, `user_id`, `buku_terbaik_id`, `genre_pilihan`, `level_pilihan`, `bobot_json`, `skor_akhir`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Fiksi • Fiksi Sejarah (Historical Fiction)', 3, '{\"c1\":0.3286,\"c2\":0.1502,\"c3\":0.3756,\"c4\":0.1455}', 0.9376, '2026-12-11 18:50:35', '2026-12-11 18:50:35'),
(2, 1, 28, 'Fiksi • Fiksi Sejarah (Historical Fiction)', 2, '{\"c1\":0.3187,\"c2\":0.239,\"c3\":0.259,\"c4\":0.1833}', 0.9169, '2026-12-11 19:15:32', '2026-12-11 19:15:32');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('FJ5UmOxK7ZktuSfCJRWOCspvm3lvNMbIkK3MVLcp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ1YU1OcmFoVXFXeTZyNTJvOFdZOEVDeWlzakd0NHRLTm9jWWNsUU9sIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImhvbWUifX0=', 1797041830),
('nylDMyvrG3rzecxvuGMh2Rd6x2fdB0yJ7T2xvuI8', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJxQWU4WVJRZHR4Qk5EckFCaXlsY3F6TVVTdTNGemdRQmhsN0hydUlEIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797062511),
('vgLwfEtKj7ZBTQhStTBMwM9sLycRiPAu4HSUAq8x', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJIR1ZGcEFjQXBTTTVFNjJYYUxvZ1ZWcWI4VFpheG1jYVJJWGNZWEhVIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluIiwicm91dGUiOiJhZG1pbi5kYXNoYm9hcmQifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiMDk5N2Q5YmNmOTY4NGM1YThmMDFlMGQyYzY2ODllZmJhYWEwOWFlN2IyY2U3MzE2ZjdmN2VhMTU4MTdjNDNiNyJ9', 1797028489);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'pembaca',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'M. Vieris Aldira', 'mvierisaldiraa@gmail.com', NULL, '$2y$12$XR3j/hgiizRYo/Y41binseGuLodlCqnSFIwCZF7Vzo.DJ9ujsuL7e', 'admin', NULL, '2026-12-11 00:54:25', '2026-12-11 00:54:25'),
(2, 'Pembaca Kurasi', 'pembaca@aksara.id', NULL, '$2y$12$NNqtKXid.3KnsjAJWtCFeu3W1z8HJLY28Tyfn/zmCuvXA3PU35kRi', 'pembaca', NULL, '2026-12-11 00:54:25', '2026-12-11 00:54:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kriteria_kode_unique` (`kode`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `penilaian_buku`
--
ALTER TABLE `penilaian_buku`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penilaian_buku_buku_id_foreign` (`buku_id`),
  ADD KEY `penilaian_buku_kriteria_id_foreign` (`kriteria_id`);

--
-- Indexes for table `riwayat_rekomendasi`
--
ALTER TABLE `riwayat_rekomendasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `riwayat_rekomendasi_user_id_foreign` (`user_id`),
  ADD KEY `riwayat_rekomendasi_buku_terbaik_id_foreign` (`buku_terbaik_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `penilaian_buku`
--
ALTER TABLE `penilaian_buku`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT for table `riwayat_rekomendasi`
--
ALTER TABLE `riwayat_rekomendasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `penilaian_buku`
--
ALTER TABLE `penilaian_buku`
  ADD CONSTRAINT `penilaian_buku_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `penilaian_buku_kriteria_id_foreign` FOREIGN KEY (`kriteria_id`) REFERENCES `kriteria` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `riwayat_rekomendasi`
--
ALTER TABLE `riwayat_rekomendasi`
  ADD CONSTRAINT `riwayat_rekomendasi_buku_terbaik_id_foreign` FOREIGN KEY (`buku_terbaik_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `riwayat_rekomendasi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
