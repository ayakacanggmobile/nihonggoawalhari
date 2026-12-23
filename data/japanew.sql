-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 20, 2026 at 03:37 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `japanew`
--

-- --------------------------------------------------------

--
-- Table structure for table `hasil_latihan`
--

CREATE TABLE `hasil_latihan` (
  `id_hasil` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_topik` int(11) NOT NULL,
  `skor` int(11) NOT NULL,
  `total_soal` int(11) NOT NULL,
  `nilai` int(11) NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil_latihan`
--

INSERT INTO `hasil_latihan` (`id_hasil`, `id_user`, `id_topik`, `skor`, `total_soal`, `nilai`, `tanggal`) VALUES
(1, 2, 2, 4, 4, 100, '2026-07-19 13:30:50'),
(2, 4, 0, 0, 0, 0, '2026-07-20 13:09:07'),
(3, 4, 2, 0, 8, 0, '2026-07-20 13:11:41'),
(4, 4, 2, 4, 8, 50, '2026-07-20 13:11:59'),
(5, 4, 2, 4, 8, 50, '2026-07-20 13:12:34'),
(6, 2, 1, 0, 2, 0, '2026-07-20 13:40:22'),
(7, 2, 1, 0, 2, 0, '2026-07-20 13:41:03'),
(8, 2, 1, 0, 2, 0, '2026-07-20 13:41:05'),
(9, 2, 1, 0, 2, 0, '2026-07-20 13:42:28'),
(10, 2, 1, 0, 2, 0, '2026-07-20 13:42:38'),
(11, 2, 1, 0, 1, 0, '2026-07-20 13:42:57'),
(12, 2, 1, 0, 1, 0, '2026-07-20 13:43:04'),
(13, 2, 1, 0, 1, 0, '2026-07-20 13:43:09'),
(14, 2, 1, 0, 1, 0, '2026-07-20 13:44:36'),
(15, 2, 1, 1, 2, 50, '2026-07-20 13:44:48'),
(16, 2, 1, 1, 2, 50, '2026-07-20 13:47:09'),
(17, 2, 1, 1, 2, 50, '2026-07-20 13:49:12'),
(18, 2, 1, 2, 2, 100, '2026-07-20 13:49:17'),
(19, 2, 2, 1, 1, 100, '2026-07-20 13:49:56');

-- --------------------------------------------------------

--
-- Table structure for table `hiragana`
--

CREATE TABLE `hiragana` (
  `id` int(11) NOT NULL,
  `karakter` varchar(10) NOT NULL,
  `romaji` varchar(20) NOT NULL,
  `kategori` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hiragana`
--

INSERT INTO `hiragana` (`id`, `karakter`, `romaji`, `kategori`) VALUES
(1, 'あ', 'a', 'dasar'),
(2, 'い', 'i', 'dasar'),
(3, 'う', 'u', 'dasar'),
(4, 'が ', 'ga', 'dakuon'),
(5, 'ぱ', 'pa', 'handakuon'),
(6, 'きゃ', 'kya', 'yoon'),
(7, 'え', 'e', 'dasar'),
(8, 'お', 'o', 'dasar'),
(9, 'か', 'ka', 'dasar'),
(10, 'き', 'ki', 'dasar'),
(11, 'く', 'ku', 'dasar'),
(12, 'け', 'ke', 'dasar'),
(13, 'こ', 'ko', 'dasar'),
(14, 'さ ', 'sa', 'dasar'),
(15, 'し', 'shi', 'dasar'),
(16, 'す', 'su', 'dasar'),
(17, 'せ', 'se', 'dasar'),
(18, 'そ', 'so', 'dasar'),
(19, 'た', 'ta', 'dasar'),
(20, 'ち', 'chi', 'dasar'),
(21, 'つ', 'tsu', 'dasar'),
(22, 'て', 'te', 'dasar'),
(23, 'と', 'to', 'dasar'),
(24, 'な', 'na', 'dasar'),
(25, 'に', 'ni', 'dasar'),
(26, 'ぬ', 'nu', 'dasar'),
(27, 'ね', 'ne', 'dasar'),
(28, 'の', 'no', 'dasar'),
(29, 'は', 'ha', 'dasar'),
(30, 'ひ', 'hi', 'dasar'),
(31, 'ふ', 'fu', 'dasar'),
(32, 'へ', 'he', 'dasar'),
(33, 'ほ', 'ho', 'dasar'),
(34, 'ま', 'ma', 'dasar'),
(35, 'み', 'mi', 'dasar'),
(36, 'む', 'mu', 'dasar'),
(37, 'め', 'me', 'dasar'),
(38, 'も', 'mo', 'dasar'),
(39, 'や', 'ya', 'dasar'),
(40, 'ゆ', 'yu', 'dasar'),
(41, 'よ', 'yo', 'dasar'),
(42, 'ら', 'ra', 'dasar'),
(43, 'り', 'ri', 'dasar'),
(44, 'る', 'ru', 'dasar'),
(45, 'れ', 're', 'dasar'),
(46, 'ろ', 'ro', 'dasar'),
(47, 'わ', 'wa', 'dasar'),
(48, 'を', 'wo', 'dasar'),
(49, 'ん', 'n', 'dasar'),
(50, 'が ', 'ga', 'dakuon'),
(51, 'ぎ ', 'gi', 'dakuon'),
(52, 'ぐ ', 'gu', 'dakuon'),
(53, 'げ ', 'ge', 'dakuon'),
(54, 'ご ', 'go', 'dakuon'),
(55, 'ざ ', 'za', 'dasar'),
(56, 'じ ', 'ji', 'dakuon'),
(57, 'ず ', 'zu', 'dakuon'),
(58, 'ぜ ', 'ze', 'dakuon'),
(59, 'ぞ ', 'zo', 'dakuon'),
(60, 'だ ', 'da', 'dakuon'),
(61, 'ぢ ', 'ji', 'dakuon'),
(62, 'づ ', 'zu', 'dakuon'),
(63, 'で ', 'de', 'dakuon'),
(64, 'ど ', 'do', 'dakuon'),
(65, 'ば ', 'ba', 'dakuon'),
(66, 'び ', 'bi', 'dakuon'),
(67, 'ぶ ', 'bu', 'dakuon'),
(68, 'べ ', 'be', 'dakuon'),
(69, 'ぼ ', 'bo', 'dakuon'),
(71, 'ぴ ', 'pi', 'handakuon'),
(72, 'ぷ ', 'pu', 'handakuon'),
(73, 'ぺ ', 'pe', 'handakuon'),
(74, 'ぽ ', 'po', 'handakuon');

-- --------------------------------------------------------

--
-- Table structure for table `katakana`
--

CREATE TABLE `katakana` (
  `id` int(11) NOT NULL,
  `karakter` varchar(10) NOT NULL,
  `romaji` varchar(20) NOT NULL,
  `kategori` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `katakana`
--

INSERT INTO `katakana` (`id`, `karakter`, `romaji`, `kategori`) VALUES
(1, 'ア', 'a', 'dasar'),
(2, 'イ', 'i', 'dasar'),
(3, 'ウ', 'u', 'dasar'),
(4, 'ガ', 'ga', 'dakuon'),
(5, 'パ', 'pa', 'handakuon'),
(6, 'キャ', 'kya', 'yoon'),
(11, 'エ', 'e', 'dasar'),
(12, 'オ ', 'o', 'dasar'),
(13, 'カ', 'ka', 'dasar'),
(14, 'キ', 'ki', 'dasar'),
(15, 'ク', 'ku', 'dasar'),
(16, 'ケ', 'ke', 'dasar'),
(17, 'コ', 'ko', 'dasar'),
(18, 'サ', 'sa', 'dasar'),
(19, 'シ', 'shi', 'dasar'),
(20, 'ス', 'su', 'dasar'),
(21, 'セ', 'se', 'dasar'),
(22, 'ソ', 'so', 'dasar'),
(23, 'タ', 'ta', 'dasar'),
(24, 'チ', 'chi', 'dasar'),
(25, 'ツ', 'tsu', 'dasar'),
(26, 'テ', 'te', 'dasar'),
(27, 'ト', 'to', 'dasar'),
(28, 'ナ', 'na', 'dasar'),
(29, 'ニ', 'ni', 'dasar'),
(30, 'ヌ', 'nu', 'dasar'),
(31, 'ネ', 'ne', 'dasar'),
(32, 'ノ', 'no', 'dasar'),
(33, 'ハ', 'ha', 'dasar'),
(34, 'ヒ', 'hi', 'dasar'),
(35, 'フ', 'fu', 'dasar'),
(36, 'ヘ', 'he', 'dasar'),
(37, 'ホ', 'ho', 'dasar'),
(38, 'マ', 'ma', 'dasar'),
(39, 'ミ', 'mi', 'dasar'),
(40, 'ム', 'mu', 'dasar'),
(41, 'メ', 'me', 'dasar'),
(42, 'モ', 'mo', 'dasar'),
(43, 'ヤ', 'ya', 'dasar'),
(44, 'ユ', 'yu', 'dasar'),
(45, 'ヨ', 'yo', 'dasar'),
(46, 'ラ', 'ra', 'dasar'),
(47, 'リ', 'ri', 'dasar'),
(48, 'ル', 'ru', 'dasar'),
(49, 'レ', 're', 'dasar'),
(50, 'ロ', 'ro', 'dasar'),
(51, 'ワ', 'wa', 'dasar'),
(52, 'ヲ', 'wo', 'dasar'),
(53, 'ン', 'n', 'dasar');

-- --------------------------------------------------------

--
-- Table structure for table `latihan`
--

CREATE TABLE `latihan` (
  `id_latihan` int(11) NOT NULL,
  `id_topik` int(11) DEFAULT NULL,
  `jenis_soal` varchar(50) DEFAULT NULL,
  `pertanyaan` text DEFAULT NULL,
  `jawaban_benar` text DEFAULT NULL,
  `opsi_a` varchar(255) DEFAULT NULL,
  `opsi_b` varchar(255) DEFAULT NULL,
  `opsi_c` varchar(255) DEFAULT NULL,
  `opsi_d` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `latihan`
--

INSERT INTO `latihan` (`id_latihan`, `id_topik`, `jenis_soal`, `pertanyaan`, `jawaban_benar`, `opsi_a`, `opsi_b`, `opsi_c`, `opsi_d`) VALUES
(11, 6, 'Pilihan Ganda', 'Lengkapi kalimat berikut!\r\n\r\nわたし は ________ です。', 'がくせい', 'がくせい', 'から', 'はじめまして', 'きました'),
(12, 6, 'Pilihan Ganda', 'Lengkapi kalimat berikut!\r\n\r\nインドネシア ________ きました', 'から', 'は', 'です', 'から', 'を');

-- --------------------------------------------------------

--
-- Table structure for table `master_kana`
--

CREATE TABLE `master_kana` (
  `id` int(11) NOT NULL,
  `romaji` varchar(10) DEFAULT NULL,
  `hiragana` varchar(10) DEFAULT NULL,
  `katakana` varchar(10) DEFAULT NULL,
  `type` varchar(20) DEFAULT 'seion'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_kana`
--

INSERT INTO `master_kana` (`id`, `romaji`, `hiragana`, `katakana`, `type`) VALUES
(1, 'a', 'あ', 'ア', 'seion'),
(2, 'i', 'い', 'イ', 'seion'),
(3, 'u', 'う', 'ウ', 'seion'),
(4, 'e', 'え', 'エ', 'seion'),
(5, 'o', 'お', 'オ', 'seion'),
(6, 'ka', 'か', 'カ', 'seion'),
(7, 'ki', 'き', 'キ', 'seion'),
(8, 'ku', 'く', 'ク', 'seion'),
(9, 'ke', 'け', 'ケ', 'seion'),
(10, 'ko', 'こ', 'コ', 'seion'),
(11, 'sa', 'さ', 'サ', 'seion'),
(12, 'shi', 'し', 'シ', 'seion'),
(13, 'su', 'す', 'ス', 'seion'),
(14, 'se', 'せ', 'セ', 'seion'),
(15, 'so', 'そ', 'ソ', 'seion'),
(16, 'ta', 'た', 'タ', 'seion'),
(17, 'chi', 'ち', 'チ', 'seion'),
(18, 'tsu', 'つ', 'ツ', 'seion'),
(19, 'te', 'て', 'テ', 'seion'),
(20, 'to', 'と', 'ト', 'seion'),
(21, 'na', 'な', 'ナ', 'seion'),
(22, 'ni', 'に', 'ニ', 'seion'),
(23, 'nu', 'ぬ', 'ヌ', 'seion'),
(24, 'ne', 'ね', 'ネ', 'seion'),
(25, 'no', 'の', 'ノ', 'seion'),
(26, 'ha', 'は', 'ハ', 'seion'),
(27, 'hi', 'ひ', 'ヒ', 'seion'),
(28, 'fu', 'ふ', 'フ', 'seion'),
(29, 'he', 'へ', 'ヘ', 'seion'),
(30, 'ho', 'ほ', 'ホ', 'seion'),
(31, 'ma', 'ま', 'マ', 'seion'),
(32, 'mi', 'み', 'ミ', 'seion'),
(33, 'mu', 'む', 'ム', 'seion'),
(34, 'me', 'め', 'メ', 'seion'),
(35, 'mo', 'も', 'モ', 'seion'),
(36, 'ya', 'や', 'ヤ', 'seion'),
(37, 'yu', 'ゆ', 'ユ', 'seion'),
(38, 'yo', 'よ', 'ヨ', 'seion'),
(39, 'ra', 'ら', 'ラ', 'seion'),
(40, 'ri', 'り', 'リ', 'seion'),
(41, 'ru', 'る', 'ル', 'seion'),
(42, 're', 'れ', 'レ', 'seion'),
(43, 'ro', 'ろ', 'ロ', 'seion'),
(44, 'wa', 'わ', 'ワ', 'seion'),
(45, 'wo', 'を', 'ヲ', 'seion'),
(46, 'n', 'ん', 'ン', 'seion');

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id_materi` int(11) NOT NULL,
  `id_topik` int(11) DEFAULT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `pola_kalimat` text DEFAULT NULL,
  `penjelasan` text DEFAULT NULL,
  `contoh` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id_materi`, `id_topik`, `judul`, `pola_kalimat`, `penjelasan`, `contoh`) VALUES
(1, 2, 'Menanyakan harga 値段を聞く / nedan o kiku', '～はいくらですか。', 'Pola “ikura desu ka” (いくらですか) digunakan untuk menanyakan harga suatu barang dalam bahasa Jepang.\r\n\r\nいくら (ikura) = berapa (harga)\r\nですか (desu ka) = bentuk tanya (apakah / kah)\r\n\r\nJadi struktur umumnya:\r\n\r\n[barang] + は + いくらですか。', 'このシャツはいくらですか。\r\nKono shatsu wa ikura desu ka?\r\n(Baju ini harganya berapa?)\r\nそのかばんはいくらですか。\r\nSono kaban wa ikura desu ka?\r\n(Tas itu harganya berapa?)'),
(2, 2, 'Membeli Barang (買い物する / kaimono suru)', '～をください。', 'Pola “～をください” digunakan saat kita:\r\n\r\nMembeli barang di toko\r\nMemesan makanan/minuman\r\nMeminta sesuatu dengan sopan\r\n\r\nStruktur:\r\n\r\n[barang] + を + ください', 'これをください。\r\nKore o kudasai.\r\n(Tolong berikan ini.)\r\nこのパンをください。\r\nKono pan o kudasai.\r\n(Tolong beri saya roti ini.)'),
(6, 6, 'Perkenalan Diri', 'わたし は ～ です。', 'Pola ～は～です digunakan untuk memperkenalkan nama atau menyatakan identitas diri dalam bahasa Jepang.\r\n\r\nわたし (watashi) = saya\r\nは (wa) = penanda topik\r\n～ = nama atau identitas\r\nです (desu) = adalah\r\n\r\nJadi struktur umumnya:\r\n\r\nわたし は + nama + です。', 'わたし は アンディ です。\r\nWatashi wa Andi desu.\r\n(Saya Andi.)\r\n\r\nわたし は リナ です。\r\nWatashi wa Rina desu.\r\n(Saya Rina.)'),
(7, 6, 'Menyatakan asal seseorang', '～から きました。', 'Pola ～からきました digunakan untuk menyatakan asal seseorang.\r\n\r\n～ = nama negara atau kota\r\nから (kara) = dari\r\nきました (kimashita) = datang\r\n\r\nJadi struktur umumnya:\r\n\r\n[Tempat] + から + きました。', 'インドネシア から きました。\r\nIndonesia kara kimashita.\r\n(Saya berasal dari Indonesia.)\r\n\r\nジャカルタ から きました。\r\nJakaruta kara kimashita.\r\n(Saya berasal dari Jakarta.)'),
(8, 6, 'Menyatakan umur', '～さい です。', 'Pola ～さいです digunakan untuk menyatakan umur.\r\n\r\n～ = angka\r\nさい (sai) = tahun (umur)\r\nです (desu) = adalah\r\n\r\nJadi struktur umumnya:\r\n\r\n[Angka] + さい + です。', '18さい です。\r\nJūhassai desu.\r\n(Saya berumur 18 tahun.)\r\n\r\n20さい です。\r\nHatachi desu.\r\n(Saya berumur 20 tahun.)'),
(9, 6, 'Meynatakan profesi atau status', 'わたし は ～ です。', 'Selain untuk nama, pola ini juga digunakan untuk menyatakan profesi atau status.\r\n\r\nJadi struktur umumnya:\r\n\r\nわたし は + profesi/status + です。', 'わたし は がくせい です。\r\nWatashi wa gakusei desu.\r\n(Saya seorang pelajar.)\r\n\r\nわたし は だいがくせい です。\r\nWatashi wa daigakusei desu.\r\n(Saya seorang mahasiswa.)'),
(10, 6, 'Menyebutkan hobi', 'わたし の しゅみ は ～です。', 'Pola ini digunakan untuk menyebutkan hobi.\r\n\r\nわたし の (watashi no) = saya\r\nしゅみ (shumi) = hobi\r\nは (wa) = penanda topik\r\n～ = hobi\r\nです (desu) = adalah\r\n\r\nJadi struktur umumnya:\r\n\r\nわたし の しゅみ は + hobi + です。', 'わたし の しゅみ は おんがく を きくこと です。\r\nWatashi no shumi wa ongaku o kiku koto desu.\r\n(Hobi saya mendengarkan musik.)\r\n\r\nわたし の しゅみ は アニメ を みること です。\r\nWatashi no shumi wa anime o miru koto desu.\r\n(Hobi saya menonton anime.)'),
(11, 6, 'Menyatakan cita-cita atau impian', 'わたし の ゆめ は ～ に なることです。', 'Pola ini digunakan untuk menyatakan cita-cita atau impian.\r\n\r\nゆめ (yume) = impian\r\n～ に なる (ni naru) = menjadi\r\nことです (koto desu) = hal/tujuan\r\n\r\nJadi struktur umumnya:\r\n\r\nわたし の ゆめ は + profesi + に なることです。', 'わたし の ゆめ は せんせい に なることです。\r\nWatashi no yume wa sensei ni naru koto desu.\r\n(Cita-cita saya menjadi guru.)\r\n\r\nわたし の ゆめ は エンジニア に なることです。\r\nWatashi no yume wa enjinia ni naru koto desu.\r\n(Cita-cita saya menjadi insinyur.)'),
(12, 6, 'salam penutup', 'よろしく おねがいします。', 'Ungkapan ini digunakan sebagai salam penutup saat memperkenalkan diri. Artinya tidak bisa diterjemahkan secara harfiah, tetapi bermakna \"Senang berkenalan dengan Anda\" atau \"Mohon kerja samanya.\"', 'はじめまして。よろしく おねがいします。\r\nHajimemashite. Yoroshiku onegaishimasu.\r\n(Senang bertemu dengan Anda. Senang berkenalan.)\r\n\r\nよろしく おねがいします。\r\nYoroshiku onegaishimasu.\r\n(Mohon kerja samanya / Senang berkenalan.)');

-- --------------------------------------------------------

--
-- Table structure for table `percakapan`
--

CREATE TABLE `percakapan` (
  `id_percakapan` int(11) NOT NULL,
  `id_topik` int(11) DEFAULT NULL,
  `pembicara` varchar(50) DEFAULT NULL,
  `kalimat_jepang` text DEFAULT NULL,
  `arti_indonesia` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `percakapan`
--

INSERT INTO `percakapan` (`id_percakapan`, `id_topik`, `pembicara`, `kalimat_jepang`, `arti_indonesia`) VALUES
(1, 2, 'hasan', 'いらっしゃいませ', 'selamat datang'),
(2, 2, 'Rin', 'りんごをください', 'tolong berikan apel'),
(3, 2, 'hasan', ' はい、どうぞ。', 'baik, silahkan'),
(4, 4, 'luffy', 'はじめまして！わたしはモンキー・D・ルフィです', 'Salam kenal! Saya Monkey D. Luffy.'),
(5, 4, 'ace', 'はじめまして。ポートガス・D・エースです。', 'Salam kenal. Saya Portgas D. Ace.'),
(6, 5, 'nana', 'はじめまして。', 'perkenalkan'),
(7, 5, 'nana', 'わたし の なまえ は なな です。', 'nama saya nana'),
(8, 6, 'Aさん', 'はじめまして。', 'Senang bertemu dengan Anda.'),
(9, 6, 'Bさん', 'はじめまして。', 'Hajimemashite.'),
(10, 6, 'Aさん', 'わたし は アリフ です。', 'Saya Arif.'),
(11, 6, 'Bさん', 'わたし は リナ です。', 'Saya Rina.');

-- --------------------------------------------------------

--
-- Table structure for table `progress_user`
--

CREATE TABLE `progress_user` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `level_terbuka` int(11) DEFAULT 1,
  `skor_total` int(11) DEFAULT 0,
  `benar` int(11) DEFAULT 0,
  `salah` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `progress_user`
--

INSERT INTO `progress_user` (`id`, `id_user`, `level_terbuka`, `skor_total`, `benar`, `salah`) VALUES
(1, 2, 1, 0, 4, 1),
(2, 5, 1, 0, 0, 0),
(3, 4, 2, 0, 15, 5),
(4, 6, 1, 0, 0, 0),
(5, 7, 2, 0, 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `sentences`
--

CREATE TABLE `sentences` (
  `id` int(11) NOT NULL,
  `jepang` text NOT NULL,
  `romaji` varchar(255) NOT NULL,
  `arti` text NOT NULL,
  `level` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sentences`
--

INSERT INTO `sentences` (`id`, `jepang`, `romaji`, `arti`, `level`) VALUES
(1, 'すみません。', 'sumimasen', 'permisi', 'N5'),
(2, 'はるさんハウスはどこですか', 'Haru-san-Hausu wa doko desu ka', 'Rumah Haru-san ada di  mana?', 'N5'),
(3, 'ありがとうございます', 'Arigatou gozaimasu', 'Terimakasih banyak', 'N5'),
(4, 'イレはどこですか', 'Toire wa doko desu ka', 'Toilet ada dimana', 'N5'),
(6, 'おはようございます', 'Ohayou gozaimasu', 'selamat pagi', 'N5'),
(7, 'こんにちは', 'Konnichiwa', 'Selamat siang / Hallo', 'N5'),
(8, 'こんばんは', 'Konbanwa', 'Selamat Malam ', 'N5');

-- --------------------------------------------------------

--
-- Table structure for table `topik`
--

CREATE TABLE `topik` (
  `id_topik` int(11) NOT NULL,
  `nama_topik` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `level` varchar(5) NOT NULL DEFAULT 'N5'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `topik`
--

INSERT INTO `topik` (`id_topik`, `nama_topik`, `deskripsi`, `level`) VALUES
(1, 'Aisatsu', 'sapaan untuk keseharian', 'N5'),
(2, 'Belanja', 'untuk digunakan ketika berbelanja', 'N5'),
(6, 'Jikoshoukai', 'Pada topik ini, kamu akan belajar cara memperkenalkan diri, menyebutkan nama, profesi, dan kewarganegaraan.', 'N5');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `karakter` varchar(20) DEFAULT 'luffy'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`, `created_at`, `karakter`) VALUES
(2, 'Administrator', 'admin@grandline.com', '0192023a7bbd73250516f069df18b500', 'admin', '2026-06-15 03:18:08', 'sanji'),
(4, 'rinda', 'onepiece@gmail.com', 'eed83905a260b31bc5d254701999ee94', 'user', '2026-06-15 03:55:23', 'luffy'),
(5, 'Nami', 'Namisan@gmail.com', '0f064e34f4c1703f93825f7dc4a61865', 'user', '2026-06-16 02:42:59', 'luffy'),
(6, 'choper', 'onee@gmail.com', '202cb962ac59075b964b07152d234b70', 'user', '2026-06-17 03:39:41', 'luffy'),
(7, 'choper', 'satu@gmail.com', '202cb962ac59075b964b07152d234b70', 'user', '2026-06-29 03:01:32', 'luffy'),
(8, 'rinda', 'dua@gmail.com', '202cb962ac59075b964b07152d234b70', 'user', '2026-06-30 06:00:18', 'luffy');

-- --------------------------------------------------------

--
-- Table structure for table `vocabulary`
--

CREATE TABLE `vocabulary` (
  `id` int(11) NOT NULL,
  `kanji` varchar(50) DEFAULT NULL,
  `hiragana` varchar(50) NOT NULL,
  `romaji` varchar(50) DEFAULT NULL,
  `arti` varchar(100) NOT NULL,
  `level` varchar(10) DEFAULT 'N5'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vocabulary`
--

INSERT INTO `vocabulary` (`id`, `kanji`, `hiragana`, `romaji`, `arti`, `level`) VALUES
(1, '猫', 'ねこ', 'neko', 'Kucing', 'N5'),
(2, '犬', 'いぬ', 'inu', 'Anjing', 'N5'),
(3, '水', 'みず', 'mizu', 'Air', 'N5'),
(4, '学生', 'がくせい', 'gakusei', 'Murid', 'N5'),
(5, '食べる', 'たべる', 'taberu', 'Makan', 'N5'),
(6, '赤', 'あか', 'Aka', 'Merah', 'N5'),
(7, '青', 'あお', 'Ao', 'Biru', 'N4'),
(8, '車', 'くるま', 'kuruma', 'Mobil', 'N5'),
(9, '明日', 'あした', 'ashita', 'Besok', 'N5'),
(10, '家族', 'かぞく', 'kazoku', 'Keluarga', 'N4'),
(11, '世界', 'せかい', 'sekai', 'Dunia', 'N4'),
(12, '自由', 'じゆう', 'jiyuu', 'Kebebasan', 'N3'),
(13, '約束', 'やくそく', 'yakusoku', 'Janji', 'N3'),
(14, '経済', 'けいざい', 'keizai', 'Ekonomi', 'N2'),
(15, '憲法', 'けんぽう', 'kenpou', 'Konstitusi', 'N1'),
(16, '私', 'わたし', 'watashi', 'saya, aku', 'N5'),
(17, 'あなた', 'あなた', 'anata', 'kamu, Anda', 'N5'),
(18, 'ある', 'ある', 'aru', 'ada (tidak hidup)', 'N5'),
(19, 'いる', 'いる', 'iru', 'ada (hidup)', 'N5'),
(20, '行く', 'いく', 'iku', 'pergi', 'N5'),
(21, '来る', 'くる', 'kuru', 'datang', 'N5'),
(22, '食べる', 'たべる', 'taberu', 'makan', 'N5'),
(23, '飲む', 'のむ', 'nomu', 'minum', 'N5'),
(24, '分かる', 'わかる', 'wakaru', 'mengerti', 'N5'),
(25, '話す', 'はなす', 'hanasu', 'berbicara', 'N5'),
(26, '学生', 'がくせい', 'gakusei', 'pelajar', 'N5'),
(27, '学校', 'がっこう', 'gakkou', 'sekolah', 'N5'),
(28, '買い物', 'かいもの', 'kaimono', 'belanja', 'N5'),
(29, '家族', 'かぞく', 'kazoku', 'keluarga', 'N5'),
(30, '傘', 'かさ', 'kasa', 'payung', 'N5'),
(31, '風', 'かぜ', 'kaze', 'angin', 'N5'),
(32, '家', 'いえ', 'ie', 'rumah', 'N5'),
(33, 'うち', 'うち', 'uchi', 'rumah (informal)', 'N5'),
(34, '大きい', 'おおきい', 'ookii', 'besar', 'N5'),
(35, '小さい', 'ちいさい', 'chiisai', 'kecil', 'N5'),
(36, '赤字', 'あかじ', 'akaji', 'defisit', 'N1'),
(37, '悪事', 'あくじ', 'akuji', 'perbuatan jahat', 'N1'),
(38, '圧倒', 'あっとう', 'attou', 'mengalahkan, membanjiri', 'N1'),
(39, '扱い', 'あつかい', 'atsukai', 'perlakuan', 'N1'),
(40, '圧力', 'あつりょく', 'atsuryoku', 'tekanan', 'N1'),
(41, '過ち', 'あやまち', 'ayamachi', 'kesalahan', 'N1'),
(42, '買収', 'ばいしゅう', 'baishuu', 'akuisisi', 'N1'),
(43, '爆丹', 'ばくだん', 'bakudan', 'bom', 'N1'),
(44, '弁護', 'べんご', 'bengo', 'pembelaan', 'N1'),
(45, '弁解', 'べんかい', 'benkai', 'penjelasan (pembelaan)', 'N1'),
(46, '貧乏', 'びんぼう', 'binbou', 'kemiskinan', 'N1'),
(47, '敏感', 'びんかん', 'binkan', 'sensitif', 'N1'),
(48, '微笑', 'びしょう', 'bishou', 'senyuman', 'N1'),
(49, '膨張', 'ぼうちょう', 'bouchou', 'pembesaran', 'N1'),
(50, '防衛', 'ぼうえい', 'bouei', 'pertahanan', 'N1'),
(51, '暴力', 'ぼうりょく', 'bouryoku', 'kekerasan', 'N1'),
(52, '侮辱', 'ぶじょく', 'bujoku', 'penghinaan', 'N1'),
(53, '部下', 'ぶか', 'buka', 'bawahan (orang di bawah)', 'N1'),
(54, '分配', 'ぶんぱい', 'bunpai', 'pembagian', 'N1'),
(55, '分散', 'ぶんさん', 'bunsan', 'penyebaran', 'N1'),
(56, '明け方', 'あけがた', 'akegata', 'fajar / awal pagi', 'N2'),
(57, '青白い', 'あおじろい', 'aojiroi', 'pucat, agak putih kebiruan', 'N2'),
(58, '足跡', 'あしあと', 'ashiato', 'jejak kaki', 'N2'),
(59, '売買', 'ばいばい', 'baibai', 'jual beli', 'N2'),
(60, '売店', 'ばいてん', 'baiten', 'kios / stan', 'N2'),
(61, '募集', 'ぼしゅう', 'boshuu', 'perekrutan / pengumuman penerimaan', 'N2'),
(62, '長男', 'ちょうなん', 'chounan', 'anak sulung laki-laki', 'N2'),
(63, '楕円', 'だえん', 'daen', 'bentuk ellips', 'N2'),
(64, '大学院', 'だいがくいん', 'daigakuin', 'sekolah pascasarjana', 'N2'),
(65, '出入口', 'でいりぐち', 'deiriguchi', 'pintu masuk & keluar', 'N2'),
(66, '宴会', 'えんかい', 'enkai', 'pesta / jamuan', 'N2'),
(67, '円周', 'えんしゅう', 'enshuu', 'keliling lingkaran', 'N2'),
(68, '遠足', 'えんそく', 'ensoku', 'piknik / jalan-jalan sekolah', 'N2'),
(69, '学科', 'がっか', 'gakka', 'mata pelajaran / jurusan', 'N2'),
(70, '学会', 'がっかい', 'gakkai', 'pertemuan ilmiah / konferensi', 'N2'),
(71, '学力', 'がくりょく', 'gakuryoku', 'kemampuan akademik', 'N2'),
(72, '外科', 'げか', 'geka', 'departemen bedah / bedah', 'N2'),
(73, '売り切れ', 'うりきれ', 'urikire', 'habis terjual', 'N2'),
(74, '売り切れる', 'うりきれる', 'urikireru', 'menjadi habis / terjual habis', 'N2'),
(75, '売上', 'うりあげ', 'uriage', 'hasil penjualan', 'N2'),
(76, '愛', 'あい', 'ai', 'cinta', 'N3'),
(77, '愛情', 'あいじょう', 'aijou', 'kasih sayang', 'N3'),
(78, '合図', 'あいず', 'aizu', 'tanda / sinyal', 'N3'),
(79, '相手', 'あいて', 'aite', 'lawan / partner', 'N3'),
(80, '明かり', 'あかり', 'akari', 'cahaya / penerangan', 'N3'),
(81, '空き', 'あき', 'aki', 'kosong / lompong', 'N3'),
(82, '明らか', 'あきらか', 'akiraka', 'jelas / nyata', 'N3'),
(83, '諦める', 'あきらめる', 'akirameru', 'menyerah', 'N3'),
(84, '悪魔', 'あくま', 'akuma', 'setan / iblis', 'N3'),
(85, '握手', 'あくしゅ', 'akushu', 'jabat tangan', 'N3'),
(86, '困難', 'こんなん', 'konnan', 'kesulitan / susah', 'N3'),
(87, '婚約', 'こんやく', 'kon’yaku', 'pertunangan', 'N3'),
(88, '混乱', 'こんらん', 'konran', 'kekacauan / kebingungan', 'N3'),
(89, '差', 'さ', 'sa', 'perbedaan / variasi', 'N3'),
(90, '最終', 'さいしゅう', 'saishuu', 'yang terakhir / final', 'N3'),
(91, '財産', 'ざいさん', 'zaisan', 'harta / aset', 'N3'),
(92, '才能', 'さいのう', 'sainou', 'bakat / kemampuan', 'N3'),
(93, '作業', 'さぎょう', 'sagyou', 'pekerjaan / tugas', 'N3'),
(94, '桜', 'さくら', 'sakura', 'bunga sakura', 'N3'),
(95, '酒', 'さけ', 'sake', 'minuman alkohol / sake', 'N3'),
(96, '挨拶', 'あいさつ', 'aisatsu', 'salam / sapaan', 'N4'),
(97, '間', 'あいだ', 'aida', 'di antara', 'N4'),
(98, '青い', 'あおi', 'aoi', 'biru', 'N4'),
(99, '赤い', 'あかい', 'akai', 'merah', 'N4'),
(100, '赤ちゃん', 'あかちゃん', 'akachan', 'bayi', 'N4'),
(101, '上がる', 'あがる', 'agaru', 'naik', 'N4'),
(102, '安心', 'あんしん', 'anshin', 'tenang / lega', 'N4'),
(103, '安全', 'あんぜん', 'anzen', 'aman', 'N4'),
(104, '医者', 'いしゃ', 'isha', 'dokter', 'N4'),
(105, '以上', 'いじょう', 'ijou', 'lebih dari / di atas', 'N4'),
(106, '意見', 'いけん', 'iken', 'pendapat', 'N4'),
(107, '行く', 'いく', 'iku', 'pergi', 'N4'),
(108, '家族', 'かぞく', 'kazoku', 'keluarga', 'N4'),
(109, '買う', 'かう', 'kau', 'membeli', 'N4'),
(110, '学生', 'がくせい', 'gakusei', 'pelajar / siswa', 'N4'),
(111, '返す', 'かえす', 'kaesu', 'mengembalikan', 'N4'),
(112, '帰る', 'かえる', 'kaeru', 'pulang / kembali', 'N4'),
(113, '走る', 'はしる', 'hashiru', 'berlari', 'N4'),
(114, '手伝う', 'てつだう', 'tetsudau', 'membantu', 'N4'),
(115, '天気予報', 'てんきよほう', 'Tenki Yohou', 'prakiraan cuaca', 'N4'),
(116, '山', 'やま', 'yama', 'gunung', 'N5'),
(117, '花', 'はな', 'Hana', 'Bunga', 'N5'),
(118, '青', 'あお ', 'Ao', 'Biru', 'N5'),
(119, '山', 'やま', 'yama', 'gunung', 'N5'),
(120, '火', 'ひ', 'hi', 'api', 'N5');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hasil_latihan`
--
ALTER TABLE `hasil_latihan`
  ADD PRIMARY KEY (`id_hasil`);

--
-- Indexes for table `hiragana`
--
ALTER TABLE `hiragana`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `katakana`
--
ALTER TABLE `katakana`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `latihan`
--
ALTER TABLE `latihan`
  ADD PRIMARY KEY (`id_latihan`);

--
-- Indexes for table `master_kana`
--
ALTER TABLE `master_kana`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id_materi`),
  ADD KEY `id_topik` (`id_topik`);

--
-- Indexes for table `percakapan`
--
ALTER TABLE `percakapan`
  ADD PRIMARY KEY (`id_percakapan`);

--
-- Indexes for table `progress_user`
--
ALTER TABLE `progress_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sentences`
--
ALTER TABLE `sentences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `topik`
--
ALTER TABLE `topik`
  ADD PRIMARY KEY (`id_topik`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vocabulary`
--
ALTER TABLE `vocabulary`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hasil_latihan`
--
ALTER TABLE `hasil_latihan`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `hiragana`
--
ALTER TABLE `hiragana`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `katakana`
--
ALTER TABLE `katakana`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `latihan`
--
ALTER TABLE `latihan`
  MODIFY `id_latihan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `master_kana`
--
ALTER TABLE `master_kana`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id_materi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `percakapan`
--
ALTER TABLE `percakapan`
  MODIFY `id_percakapan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `progress_user`
--
ALTER TABLE `progress_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sentences`
--
ALTER TABLE `sentences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `topik`
--
ALTER TABLE `topik`
  MODIFY `id_topik` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `vocabulary`
--
ALTER TABLE `vocabulary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `materi`
--
ALTER TABLE `materi`
  ADD CONSTRAINT `materi_ibfk_1` FOREIGN KEY (`id_topik`) REFERENCES `topik` (`id_topik`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
