-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 13, 2025 at 12:35 AM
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
-- Database: `db_disdikbud`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `reset_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `reset_token`) VALUES
(2, 'admin', '$2y$10$Zz9Kh29N7xuEab4dYi/PYu5D665xIiLzlcj2EdgSeBjy8wrZsExd6', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `kategori` enum('TK','SD','SMP','Umum') NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal_upload` date NOT NULL,
  `video` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `kategori`, `deskripsi`, `gambar`, `tanggal_upload`, `video`) VALUES
(6, 'Hasil Finalis Video Pembelajaran Inovatif, Tingkat SD & SMP thn.2021', 'Umum', 'Setelah berakhirnya pemilihan guru kreatif tahun 2021 pada Lomba Pembelajaran Inovatif SD-SMP kota Parepare, maka telah ditetapkan juara dari finalis sebagaimana tercantum pada daftar dibawah.\r\n\r\nBerkaitan dengan hal tersebut maka diharapkan kepada bapak/ibu agar video pembelajaran yang terpilih dapat digunakan dalam kegiatan proses belajar mode pembelajaran daring.\r\n\r\nTingkat SD :\r\n\r\n1. JUARA 1	:	RANDY SETIAWAN, S.Pd.\r\nUPTD SD NEGERI 54\r\nTautan video\r\nTautan RPP\r\n2. JUARA 2	:	HAERUDDIN, S.Pd.\r\nUPTD SD NEGERI 71\r\nTautan video\r\nTautan RPP\r\n3. JUARA 3	:	MAHRANI, S.Pd.\r\nUPTD SD NEGERI 5\r\nTautan video\r\nTautan RPP\r\n4. JUARA HARAPAN 1	:	IKAWATI ISKANDAR, S.Pd.\r\nUPTD SD NEGERI 30\r\nTautan video\r\nTautan RPP\r\n5. JUARA HARAPAN 2	:	ANDI FATIMAH LUKMAN, S.Pd.\r\nUPTD SD NEGERI 33\r\nTautan video\r\nTautan RPP\r\n\r\nTingkat SMP :\r\n\r\n1. JUARA 1	:	NUR RAHMI, S.Pd.\r\nUPTD SMP NEGERI 2\r\nTautan video\r\nTautan RPP\r\n2. JUARA 2	:	ASRULLAH, S.Pd.\r\nUPTD SMP NEGERI 2\r\nTautan video\r\nTautan RPP\r\n3. JUARA 3	:	NURSYAMSI, S.Pd.\r\nUPTD SMP NEGERI 4\r\nTautan video\r\nTautan RPP\r\n4. JUARA HARAPAN 1	:	GUSTINAH LAEWANG, S.Pd.\r\nUPTD SMP NEGERI 2\r\nTautan video\r\nTautan RPP\r\n5. JUARA HARAPAN 2	:	MIRNA, S.Pd.\r\nUPTD SMP NEGERI 10\r\nTautan video\r\nTautan RPP', 'img/1762349410_pembukaan-final-lomba-video-pembelajaran-inovatif-thn-2021.jpg', '2025-11-05', NULL),
(24, 'RAPAT KERJA', 'Umum', 'Pada 11 November 2025, Dinas Pendidikan dan Kebudayaan Kota Parepare menggelar rapat kerja rutin untuk mengevaluasi capaian sebelumnya dan merumuskan strategi serta program kerja tahun mendatang.\r\n\r\nPertemuan yang dihadiri seluruh jajaran manajemen ini membahas target tahunan, koordinasi antar-departemen, dan inovasi untuk meningkatkan efektivitas kerja. Para peserta juga memberikan masukan konstruktif untuk mengatasi berbagai tantangan yang dihadapi.\r\n\r\nRapat ini menekankan pentingnya kolaborasi, komunikasi, dan pemantauan progres, serta menegaskan bahwa kesuksesan organisasi bergantung pada sinergi dan komitmen seluruh tim.', 'img/1762908574_rapat kerja.jpg', '2025-11-12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `config_statistik`
--

CREATE TABLE `config_statistik` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nilai` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `config_statistik`
--

INSERT INTO `config_statistik` (`id`, `nama`, `nilai`) VALUES
(1, 'jumlah_sekolah', 169);

-- --------------------------------------------------------

--
-- Table structure for table `data_asn`
--

CREATE TABLE `data_asn` (
  `id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `tk` int(11) DEFAULT 0,
  `sd` int(11) DEFAULT 0,
  `smp` int(11) DEFAULT 0,
  `jumlah` int(11) GENERATED ALWAYS AS (`tk` + `sd` + `smp`) STORED,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_asn`
--

INSERT INTO `data_asn` (`id`, `status`, `tk`, `sd`, `smp`, `created_at`, `updated_at`) VALUES
(1, 'ASN', 85, 663, 374, '2025-11-05 15:49:58', '2025-11-09 20:00:19'),
(2, 'NON ASN', 243, 425, 116, '2025-11-05 15:49:58', '2025-11-05 15:49:58'),
(3, 'PPPK', 0, 152, 33, '2025-11-05 15:49:58', '2025-11-05 16:10:36');

-- --------------------------------------------------------

--
-- Table structure for table `data_tk`
--

CREATE TABLE `data_tk` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `laki` int(11) DEFAULT 0,
  `perempuan` int(11) DEFAULT 0,
  `total` int(11) DEFAULT 0,
  `lokasi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `paud_dikmas`
--

CREATE TABLE `paud_dikmas` (
  `id` int(11) NOT NULL,
  `nama_lembaga` varchar(255) NOT NULL,
  `npsn` varchar(50) DEFAULT NULL,
  `bentuk` enum('KB','PKBM','TPA','SKB') NOT NULL,
  `status` enum('Negeri','Swasta') NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `desa` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `paket_a_l` int(11) DEFAULT 0,
  `paket_a_p` int(11) DEFAULT 0,
  `paket_b_l` int(11) DEFAULT 0,
  `paket_b_p` int(11) DEFAULT 0,
  `paket_c_l` int(11) DEFAULT 0,
  `paket_c_p` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `paud_dikmas`
--

INSERT INTO `paud_dikmas` (`id`, `nama_lembaga`, `npsn`, `bentuk`, `status`, `alamat`, `desa`, `kecamatan`, `paket_a_l`, `paket_a_p`, `paket_b_l`, `paket_b_p`, `paket_c_l`, `paket_c_p`) VALUES
(1, 'PKBM AL HIDAYAH', 'P2964377', 'PKBM', 'Swasta', 'Elang Blok F 183 Perumnas', 'Lompoe', 'Bacukiki', 1, 1, 1, 1, 14, 13),
(2, 'PKBM INSANI', 'P2964371', 'PKBM', 'Swasta', 'Jln Laupe No 162 Parepare', 'Bukit Harapan', 'Soreang', 0, 0, 11, 1, 25, 8),
(3, 'PKBM LAPADDE', 'P2964372', 'PKBM', 'Swasta', 'Jend. Ahmad Yani KM 5 Komp. SD 48/62', 'Lapadde', 'Ujung', 2, 3, 25, 20, 50, 18),
(4, 'PKBM LEMOE', 'P2964370', 'PKBM', 'Swasta', 'Jl. Jend. Muh. Yusuf', 'Lompoe', 'Bacukiki', 2, 2, 39, 13, 60, 37),
(5, 'PKBM PANRITA', 'P9999236', 'PKBM', 'Swasta', 'Perum Grand Sulawesi Blok H No.76 Parepare', 'Lompoe', 'Bacukiki', 0, 1, 5, 2, 6, 2),
(6, 'PKBM SIPAKAINGE', 'P2964376', 'PKBM', 'Swasta', 'Jl. Andi Mappangulung Lrg. Nangka No.4B, Bukit Indah, Soreang', 'Bukit Indah', 'Soreang', 2, 0, 18, 9, 26, 10),
(7, 'PKBM SIPATUWO DECENG', 'P9962683', 'PKBM', 'Swasta', 'Jl. Kapten Haji Lanca No.20', 'Lakessi', 'Soreang', 1, 0, 60, 36, 81, 49),
(8, 'AT-TAUHID', '69949585', 'KB', 'Swasta', 'Jl. Manunggal', 'Bukit Harapan', 'Soreang', 0, 5, 5, 5, 5, 0),
(9, 'KB CEMARA HASRI', '69847327', 'KB', 'Swasta', 'SUAKA ALAM LESTARI', 'Bumi Harapan', 'Bacukiki Barat', 0, 0, 0, 0, 0, 0),
(10, 'KB. KARTIKA TATAG CENDEKIA', '69927081', 'KB', 'Swasta', 'JL.VETERAN NO.35', 'Ujung Sabbang', 'Ujung', 0, 0, 0, 0, 0, 0),
(11, 'DAYCARE KOTA PAREPARE', '70056974', 'TPA', 'Swasta', 'Jl. Bambu Runcing', 'Bumi Harapan', 'Bacukiki Barat', 0, 0, 0, 0, 0, 0),
(12, 'UPTD SPNF SKB PAREPARE', 'P9970280', 'SKB', 'Negeri', 'Jl. H. Agussalim No.71', 'Kampung Baru', 'Bacukiki Barat', 33, 13, 162, 47, 275, 89),
(13, 'PAUD KRISTEN GAMALIEL', '69990832', '', 'Swasta', 'Jl. Bau Massepe No.93', 'Kampung Baru', 'Bacukiki Barat', 4, 9, 10, 4, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `sd`
--

CREATE TABLE `sd` (
  `id` int(11) NOT NULL,
  `nama_sekolah` varchar(255) NOT NULL,
  `npsn` varchar(20) NOT NULL,
  `bentuk_pendidikan` varchar(50) DEFAULT 'SD',
  `status_sekolah` varchar(20) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `desa_kelurahan` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `t1_l` int(11) DEFAULT 0,
  `t1_p` int(11) DEFAULT 0,
  `t2_l` int(11) DEFAULT 0,
  `t2_p` int(11) DEFAULT 0,
  `t3_l` int(11) DEFAULT 0,
  `t3_p` int(11) DEFAULT 0,
  `t4_l` int(11) DEFAULT 0,
  `t4_p` int(11) DEFAULT 0,
  `t5_l` int(11) DEFAULT 0,
  `t5_p` int(11) DEFAULT 0,
  `t6_l` int(11) DEFAULT 0,
  `t6_p` int(11) DEFAULT 0,
  `maps_link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sd`
--

INSERT INTO `sd` (`id`, `nama_sekolah`, `npsn`, `bentuk_pendidikan`, `status_sekolah`, `alamat`, `desa_kelurahan`, `kecamatan`, `t1_l`, `t1_p`, `t2_l`, `t2_p`, `t3_l`, `t3_p`, `t4_l`, `t4_p`, `t5_l`, `t5_p`, `t6_l`, `t6_p`, `maps_link`) VALUES
(126, 'SD DDI UJUNG LARE PAREPARE', '40307713', 'SD', 'Swasta', 'Jl. Manunggal', 'Bukit Harapan', 'Soreang', 0, 1, 1, 1, 0, 2, 2, 1, 4, 1, 6, 5, NULL),
(127, 'SD HAFIZH AL QURBAH PAREPARE', '70034950', 'SD', 'Swasta', 'Jl. H.M. Arsyad', 'Wattang Soreang', 'Soreang', 27, 15, 21, 19, 18, 14, 20, 15, 13, 16, 15, 15, NULL),
(128, 'SD INTEGRAL TAMAN QURAN', '69992155', 'SD', 'Swasta', 'JL. SAKINAH KOMPLEKS PESANTREN HIDAYATULLAH', 'Bumi Harapan', 'Bacukiki Barat', 7, 5, 6, 1, 2, 0, 4, 3, 8, 4, 5, 9, NULL),
(129, 'SD IT MUHAMMADIYAH KH. AHMAD DAHLAN PAREPARE', '70046018', 'SD', 'Swasta', 'JALAN BUKIT MADANI TIMUR, TEGAL PAREPARE', 'Lapadde', 'Ujung', 3, 1, 6, 2, 6, 4, 9, 8, 8, 5, 3, 6, NULL),
(130, 'SD KATOLIK PAREPARE', '40307714', 'SD', 'Swasta', 'Jl. Veteran No. 20', 'Mallusetasi', 'Ujung', 20, 20, 24, 17, 16, 18, 25, 24, 24, 20, 22, 23, NULL),
(131, 'SD KRISTEN 1 PAREPARE', '40307716', 'SD', 'Swasta', 'Jl. Muh. Arsyad No. 22 a', 'Lakessi', 'Soreang', 10, 11, 5, 12, 9, 5, 10, 5, 8, 7, 10, 11, NULL),
(132, 'SD KRISTEN GAMALIEL', '70056757', 'SD', 'Swasta', 'JL. H. A. MUH. ARSYAD', 'Wattang Soreang', 'Soreang', 8, 8, 4, 3, 4, 13, 11, 5, 5, 3, 0, 0, NULL),
(133, 'SD MUHAMMADIYAH 1 PAREPARE', '40307718', 'SD', 'Swasta', 'Jl. KH. Sanusi Maggu, No.14', 'Kampung Pisang', 'Soreang', 3, 8, 4, 2, 2, 1, 5, 7, 6, 5, 7, 3, NULL),
(134, 'SD MUHAMMADIYAH 2 PAREPARE', '40307719', 'SD', 'Swasta', 'Jl. Jend. M Yusuf', 'Lapadde', 'Ujung', 12, 6, 13, 7, 17, 8, 10, 6, 11, 7, 5, 3, NULL),
(135, 'SD MUHAMMADIYAH 3 PAREPARE', '40307720', 'SD', 'Swasta', 'Jl. Andi Mallarangeng No. 4', 'Ujung Bulu', 'Ujung', 20, 11, 16, 11, 8, 15, 14, 11, 22, 13, 19, 12, NULL),
(136, 'SDIT AN NAAS', '70053183', 'SD', 'Swasta', 'Jl. Jati Putih', 'Bumi Harapan', 'Bacukiki Barat', 17, 14, 15, 8, 9, 19, 9, 11, 0, 0, 0, 0, NULL),
(137, 'SDIT ANDALUSIA', '69987920', 'SD', 'Swasta', 'JL. ATLETIK PAREPARE', 'Kampung Baru', 'Bacukiki Barat', 32, 32, 33, 37, 35, 21, 33, 19, 24, 24, 25, 20, NULL),
(138, 'SDIT BAHRUL ULUM PAREPARE', '70052817', 'SD', 'Swasta', 'Jl. Jend. M. Yusuf', 'Lemoe', 'Bacukiki', 1, 1, 4, 1, 1, 0, 1, 1, 2, 1, 0, 2, NULL),
(139, 'SDIT BINA INSAN PAREPARE', '69947484', 'SD', 'Swasta', 'JL. JEND. SUDIRMAN NO 44 A', 'Bumi Harapan', 'Bacukiki Barat', 55, 35, 51, 34, 46, 36, 37, 33, 25, 27, 27, 16, NULL),
(140, 'SDIT DARUL QUR AN MADANI', '70043637', 'SD', 'Swasta', 'JL. NURUSSAMAWATI', 'Bumi Harapan', 'Bacukiki Barat', 37, 25, 32, 24, 36, 28, 36, 27, 22, 13, 35, 22, NULL),
(141, 'SEKOLAH DASAR ISLAM TERPADU WAHDAH ISLAMIYAH PAREPARE', '70036038', 'SD', 'Swasta', 'JL. ISKANDAR KP. TONRANGENG PAREPARE', 'Lumpue', 'Bacukiki Barat', 13, 7, 9, 6, 4, 7, 4, 10, 14, 14, 13, 11, NULL),
(142, 'UPTD SD NEGERI 1 PAREPARE', '40307724', 'SD', 'Negeri', 'Jl. Anggrek No. 2', 'Mallusetasi', 'Ujung', 16, 10, 12, 13, 12, 12, 12, 11, 20, 10, 9, 12, NULL),
(143, 'UPTD SD NEGERI 10 PAREPARE', '40307725', 'SD', 'Negeri', 'Jl. H. A. MUH. ARSYAD', 'Wattang Soreang', 'Soreang', 11, 10, 16, 18, 15, 19, 10, 11, 12, 8, 11, 14, NULL),
(144, 'UPTD SD NEGERI 11 PAREPARE', '40307745', 'SD', 'Negeri', 'Jl. Atletik no.02', 'Ujung Bulu', 'Ujung', 14, 14, 13, 6, 16, 13, 15, 11, 13, 16, 9, 14, NULL),
(145, 'UPTD SD NEGERI 12 PAREPARE', '40307746', 'SD', 'Negeri', 'Jl. Chalik No. 18', 'Sumpang Minangae', 'Bacukiki Barat', 12, 16, 8, 14, 15, 16, 10, 14, 16, 13, 23, 17, NULL),
(146, 'UPTD SD NEGERI 14 PAREPARE', '40307784', 'SD', 'Negeri', 'JL. KH.Sanusi Maggu', 'Kampung Pisang', 'Soreang', 14, 11, 12, 10, 11, 7, 14, 10, 9, 12, 16, 12, NULL),
(147, 'UPTD SD NEGERI 15 PAREPARE', '40307783', 'SD', 'Negeri', 'Jl. Kesuma Utara No. 2', 'Kampung Baru', 'Bacukiki Barat', 20, 8, 12, 20, 16, 16, 13, 19, 10, 16, 16, 11, NULL),
(148, 'UPTD SD NEGERI 16 PAREPARE', '40307782', 'SD', 'Negeri', 'Jl. Bau Massepe No. 104', 'Cappagalung', 'Bacukiki Barat', 2, 7, 5, 10, 7, 4, 11, 17, 14, 6, 6, 4, NULL),
(149, 'UPTD SD NEGERI 17 PAREPARE', '40307781', 'SD', 'Negeri', 'Jl. M. Kurdi No. 1', 'Ujung Bulu', 'Ujung', 8, 14, 16, 7, 11, 8, 16, 13, 6, 7, 17, 17, NULL),
(150, 'UPTD SD NEGERI 18 PAREPARE', '40307780', 'SD', 'Negeri', 'Jl. Mesjid Raya No. 2', 'Ujung Sabbang', 'Ujung', 11, 6, 11, 7, 7, 4, 7, 7, 10, 6, 8, 13, NULL),
(151, 'UPTD SD NEGERI 19 PAREPARE', '40307769', 'SD', 'Negeri', 'Jl. Abu Bakar Lambogo No. 7', 'Ujung Lare', 'Soreang', 14, 14, 15, 18, 16, 18, 14, 19, 21, 17, 15, 14, NULL),
(152, 'UPTD SD NEGERI 2 PAREPARE', '40307768', 'SD', 'Negeri', 'Jl. Abubakar Lambogo No. 7', 'Ujung Lare', 'Soreang', 16, 12, 19, 3, 15, 11, 9, 13, 10, 11, 6, 8, NULL),
(153, 'UPTD SD NEGERI 20 PAREPARE', '40307767', 'SD', 'Negeri', 'Jl. Jend. Ahmad Yani Km. 6', 'Lapadde', 'Ujung', 20, 24, 28, 27, 23, 21, 15, 14, 21, 13, 16, 16, NULL),
(154, 'UPTD SD NEGERI 21 PAREPARE', '40307785', 'SD', 'Negeri', 'Jl. Panca Marga No. 7A', 'Ujung Bulu', 'Ujung', 7, 7, 2, 5, 5, 8, 12, 3, 6, 7, 7, 6, NULL),
(155, 'UPTD SD NEGERI 22 PAREPARE', '40307786', 'SD', 'Negeri', 'Jl. Jend. Ahmad Yani No. 230', 'Lapadde', 'Ujung', 8, 14, 16, 16, 4, 12, 12, 12, 11, 12, 10, 13, NULL),
(156, 'UPTD SD NEGERI 23 PAREPARE', '40307795', 'SD', 'Negeri', 'Jl. Takkalao no.40', 'Bukit Indah', 'Soreang', 17, 11, 22, 20, 13, 16, 20, 28, 15, 15, 21, 19, NULL),
(157, 'UPTD SD NEGERI 24 PAREPARE', '40307794', 'SD', 'Negeri', 'Jl. H. Agussalim No. 54', 'Tiro Sompe', 'Bacukiki Barat', 13, 13, 17, 18, 20, 11, 18, 21, 8, 22, 18, 14, NULL),
(158, 'UPTD SD NEGERI 25 PAREPARE', '40307793', 'SD', 'Negeri', 'Jl. Latassakka No. 140', 'Lumpue', 'Bacukiki Barat', 15, 8, 10, 6, 12, 9, 13, 9, 8, 15, 24, 9, NULL),
(159, 'UPTD SD NEGERI 26 PAREPARE', '40307792', 'SD', 'Negeri', 'Jl. Sultan Hasanuddin No. 27', 'Sumpang Minangae', 'Bacukiki Barat', 16, 14, 10, 15, 11, 14, 19, 12, 10, 17, 15, 14, NULL),
(160, 'UPTD SD NEGERI 27 PAREPARE', '40307791', 'SD', 'Negeri', 'Jl. Abu Bakar Lambogo No. 8', 'Ujung Lare', 'Soreang', 9, 5, 10, 7, 5, 8, 11, 10, 8, 10, 9, 11, NULL),
(161, 'UPTD SD NEGERI 28 PAREPARE', '40307790', 'SD', 'Negeri', 'Jl. Sultan Hasanuddin No. 44', 'Lapadde', 'Ujung', 6, 4, 7, 2, 4, 3, 5, 6, 3, 6, 7, 6, NULL),
(162, 'UPTD SD NEGERI 29 PAREPARE', '40307789', 'SD', 'Negeri', 'Jl. Bau Massepe No. 1', 'Cappagalung', 'Bacukiki Barat', 5, 3, 4, 2, 1, 3, 4, 2, 2, 3, 4, 5, NULL),
(163, 'UPTD SD NEGERI 3 PAREPARE', '40307788', 'SD', 'Negeri', 'Jl. Veteran No. 21', 'Mallusetasi', 'Ujung', 22, 18, 24, 21, 16, 18, 19, 21, 20, 18, 23, 20, NULL),
(164, 'UPTD SD NEGERI 4 PAREPARE', '40307787', 'SD', 'Negeri', 'Jl. H. A. Muh. Arsyad No. 12', 'Wattang Soreang', 'Soreang', 18, 14, 21, 20, 15, 19, 17, 16, 15, 14, 12, 13, NULL),
(165, 'UPTD SD NEGERI 5 PAREPARE', '40307776', 'SD', 'Negeri', 'Jl. Bau Massepe No. 17', 'Cappagalung', 'Bacukiki Barat', 12, 14, 9, 10, 8, 12, 13, 14, 7, 11, 8, 12, NULL),
(166, 'UPTD SD NEGERI 6 PAREPARE', '40307775', 'SD', 'Negeri', 'Jl. H. A. Muh. Arsyad No. 14', 'Wattang Soreang', 'Soreang', 15, 12, 17, 14, 12, 13, 15, 12, 14, 11, 13, 14, NULL),
(167, 'UPTD SD NEGERI 7 PAREPARE', '40307774', 'SD', 'Negeri', 'Jl. Jend. Sudirman No. 5', 'Bumi Harapan', 'Bacukiki Barat', 13, 12, 10, 14, 11, 15, 12, 11, 10, 12, 11, 10, NULL),
(168, 'UPTD SD NEGERI 8 PAREPARE', '40307773', 'SD', 'Negeri', 'Jl. Takkalao No. 12', 'Bukit Indah', 'Soreang', 16, 18, 20, 15, 17, 14, 15, 18, 20, 15, 14, 16, NULL),
(169, 'UPTD SD NEGERI 9 PAREPARE', '40307772', 'SD', 'Negeri', 'Jl. Kesuma Utara No. 1', 'Kampung Baru', 'Bacukiki Barat', 19, 15, 17, 21, 18, 20, 15, 17, 16, 18, 15, 19, NULL),
(170, 'UPTD SD NEGERI 43 PAREPARE', '40307758', 'SD', 'Negeri', 'Jl. Jend. Ahmad Yani No. 153', 'Ujung Baru', 'Soreang', 27, 29, 27, 25, 27, 39, 30, 34, 27, 17, 28, 28, NULL),
(171, 'UPTD SD NEGERI 44 PAREPARE', '40307759', 'SD', 'Negeri', 'Jl. Panorama Timur No. 1', 'Ujung Bulu', 'Ujung', 12, 16, 15, 14, 14, 14, 17, 8, 6, 8, 17, 6, NULL),
(172, 'UPTD SD NEGERI 45 PAREPARE', '40307760', 'SD', 'Negeri', 'Jl. Keterampilan No. 52', 'Cappagalung', 'Bacukiki Barat', 9, 7, 10, 13, 10, 8, 14, 11, 10, 11, 13, 6, NULL),
(173, 'UPTD SD NEGERI 46 PAREPARE', '40307761', 'SD', 'Negeri', 'Jl. Jend. Sudirman No. 35', 'Sumpang Minangae', 'Bacukiki Barat', 12, 16, 20, 14, 13, 17, 23, 17, 18, 17, 17, 14, NULL),
(174, 'UPTD SD NEGERI 47 PAREPARE', '40307762', 'SD', 'Negeri', 'Jl. Opu Daeng Risaju No. 12', 'Ujung Lare', 'Soreang', 16, 12, 29, 43, 22, 26, 25, 19, 15, 16, 12, 11, NULL),
(175, 'UPTD SD NEGERI 48 PAREPARE', '40307763', 'SD', 'Negeri', 'Jl. Andi Akrab No. 14 Km. 5 Lapadde', 'Lapadde', 'Ujung', 25, 23, 24, 17, 21, 19, 16, 19, 16, 21, 17, 17, NULL),
(176, 'UPTD SD NEGERI 49 PAREPARE', '40307764', 'SD', 'Negeri', 'Jl. Jend. Ahmad Yani Km. 3', 'Lapadde', 'Ujung', 11, 17, 11, 16, 11, 9, 9, 8, 11, 13, 14, 9, NULL),
(177, 'UPTD SD NEGERI 5 PAREPARE', '40307747', 'SD', 'Negeri', 'Jl. Anggrek No. 4', 'Mallusetasi', 'Ujung', 37, 47, 53, 45, 47, 56, 53, 43, 43, 42, 41, 47, NULL),
(178, 'UPTD SD NEGERI 50 PAREPARE', '40307667', 'SD', 'Negeri', 'Jl. Bau Massepe', 'Lumpue', 'Bacukiki Barat', 9, 13, 11, 12, 8, 11, 9, 8, 8, 6, 11, 11, NULL),
(179, 'UPTD SD NEGERI 51 PAREPARE', '40307649', 'SD', 'Negeri', 'Jl. Latanang No. 43', 'Lemoe', 'Bacukiki', 12, 16, 17, 12, 18, 12, 15, 11, 11, 12, 6, 16, NULL),
(180, 'UPTD SD NEGERI 52 PAREPARE', '40307650', 'SD', 'Negeri', 'Jl. H. Andi Arsyad No. 3', 'Wattang Soreang', 'Soreang', 11, 11, 13, 11, 14, 3, 9, 14, 14, 11, 12, 8, NULL),
(181, 'UPTD SD NEGERI 53 PAREPARE', '40307651', 'SD', 'Negeri', 'Jl. Takkalao No. 40 Parepare', 'Bukit Indah', 'Soreang', 8, 4, 11, 6, 14, 9, 27, 8, 10, 7, 10, 13, NULL),
(182, 'UPTD SD NEGERI 54 PAREPARE', '40307652', 'SD', 'Negeri', 'Jl. A. Makkulau', 'Bukit Indah', 'Soreang', 5, 11, 3, 5, 6, 14, 13, 10, 6, 4, 7, 7, NULL),
(183, 'UPTD SD NEGERI 55 PAREPARE', '40307653', 'SD', 'Negeri', 'Jl. Matahari No. 24', 'Mallusetasi', 'Ujung', 29, 26, 31, 27, 21, 20, 22, 25, 22, 15, 29, 17, NULL),
(184, 'UPTD SD NEGERI 56 PAREPARE', '40307654', 'SD', 'Negeri', 'Jl. Jend. Sudirman No. 139', 'Tiro Sompe', 'Bacukiki Barat', 17, 10, 17, 17, 18, 16, 11, 20, 9, 19, 13, 17, NULL),
(185, 'UPTD SD NEGERI 57 PAREPARE', '40307655', 'SD', 'Negeri', 'Jl. Bau Massepe No. 104', 'Cappagalung', 'Bacukiki Barat', 12, 22, 13, 11, 6, 4, 6, 8, 7, 6, 9, 14, NULL),
(186, 'UPTD SD NEGERI 58 PAREPARE', '40307656', 'SD', 'Negeri', 'Jl. Watang Bacukiki Nomor 5', 'Wattang Bacukiki', 'Bacukiki', 11, 7, 5, 0, 5, 9, 5, 13, 4, 6, 4, 8, NULL),
(187, 'UPTD SD NEGERI 59 PAREPARE', '40307657', 'SD', 'Negeri', 'Jl. ARUNG TARUMPU NO. 19 J', 'Lumpue', 'Bacukiki Barat', 7, 3, 10, 5, 14, 9, 4, 14, 6, 6, 9, 13, NULL),
(188, 'UPTD SD NEGERI 61 PAREPARE', '40307658', 'SD', 'Negeri', 'Jl. Panorama Timur No. 1', 'Ujung Bulu', 'Ujung', 12, 11, 13, 2, 7, 6, 8, 13, 9, 9, 10, 14, NULL),
(189, 'UPTD SD NEGERI 62 PAREPARE', '40307659', 'SD', 'Negeri', 'Jl. Jend. Ahmad Yani Km.5', 'Lapadde', 'Ujung', 29, 25, 32, 30, 31, 31, 14, 22, 24, 26, 15, 15, NULL),
(190, 'UPTD SD NEGERI 63 PAREPARE', '40307660', 'SD', 'Negeri', 'Jl. Laupe No. 132', 'Bukit Harapan', 'Soreang', 16, 9, 10, 15, 12, 15, 11, 17, 21, 15, 15, 11, NULL),
(191, 'UPTD SD NEGERI 64 PAREPARE', '40307661', 'SD', 'Negeri', 'Jl. Pemuda', 'Tiro Sompe', 'Bacukiki Barat', 11, 9, 7, 14, 5, 4, 11, 13, 9, 7, 10, 2, NULL),
(192, 'UPTD SD NEGERI 65 PAREPARE', '40307662', 'SD', 'Negeri', 'Jl. Jend. Sudirman No. 35 A', 'Sumpang Minangae', 'Bacukiki Barat', 10, 8, 9, 5, 5, 6, 8, 9, 8, 9, 12, 11, NULL),
(193, 'UPTD SD NEGERI 66 PAREPARE', '40307663', 'SD', 'Negeri', 'Jl. Keterampilan No.52', 'Cappagalung', 'Bacukiki Barat', 3, 11, 5, 6, 7, 7, 10, 6, 8, 8, 7, 7, NULL),
(194, 'UPTD SD NEGERI 67 PAREPARE', '40307664', 'SD', 'Negeri', 'Jl. Pemuda No.18', 'Tiro Sompe', 'Bacukiki Barat', 9, 14, 17, 25, 19, 15, 20, 14, 20, 24, 21, 12, NULL),
(195, 'UPTD SD NEGERI 68 PAREPARE', '40307665', 'SD', 'Negeri', 'Jl. H. P. Cara, no. 43 Parepare', 'Tiro Sompe', 'Bacukiki Barat', 9, 6, 11, 13, 9, 4, 8, 6, 9, 13, 9, 7, NULL),
(196, 'UPTD SD NEGERI 7 PAREPARE', '40307648', 'SD', 'Negeri', 'Jl. Belibis No. 3', 'Ujung Baru', 'Soreang', 6, 7, 8, 5, 6, 9, 12, 4, 4, 9, 5, 12, NULL),
(197, 'UPTD SD NEGERI 70 PAREPARE', '40307647', 'SD', 'Negeri', 'Jl.Bukit Indah No. 36', 'Bukit Indah', 'Soreang', 9, 11, 7, 20, 9, 9, 17, 11, 16, 13, 13, 14, NULL),
(198, 'UPTD SD NEGERI 71 PAREPARE', '40307636', 'SD', 'Negeri', 'Jl. WISATA JOMPIE', 'Bukit Indah', 'Soreang', 27, 23, 15, 25, 21, 31, 20, 27, 27, 16, 16, 18, NULL),
(199, 'UPTD SD NEGERI 73 PAREPARE', '40307635', 'SD', 'Negeri', 'Jl. Laupe', 'Bukit Harapan', 'Soreang', 18, 10, 9, 8, 9, 16, 15, 13, 13, 10, 11, 13, NULL),
(200, 'UPTD SD NEGERI 75 PAREPARE', '40307634', 'SD', 'Negeri', 'Jl. Bambu Runcing', 'Bumi Harapan', 'Bacukiki Barat', 27, 27, 29, 19, 22, 21, 14, 18, 16, 13, 16, 13, NULL),
(201, 'UPTD SD NEGERI 76 PAREPARE', '40307633', 'SD', 'Negeri', 'Jl. Petta Cangge Bilalang No. 32', 'Lemoe', 'Bacukiki', 18, 10, 9, 8, 8, 4, 6, 8, 4, 10, 15, 9, NULL),
(202, 'UPTD SD NEGERI 77 PAREPARE', '40307632', 'SD', 'Negeri', 'Jl. LINGKAR LANYER NO. 91', 'Galung Maloang', 'Bacukiki', 16, 13, 5, 14, 9, 15, 9, 6, 11, 8, 8, 12, NULL),
(203, 'UPTD SD NEGERI 78 PAREPARE', '40307631', 'SD', 'Negeri', 'Jl. Bukit Indah Lr. IV', 'Bukit Indah', 'Soreang', 11, 9, 17, 10, 12, 6, 14, 15, 6, 11, 5, 5, NULL),
(204, 'UPTD SD NEGERI 79 PAREPARE', '40307630', 'SD', 'Negeri', 'Jl. T. M. Pahlawan No. 1C', 'Sumpang Minangae', 'Bacukiki Barat', 4, 16, 14, 13, 14, 13, 14, 13, 11, 13, 13, 14, NULL),
(205, 'UPTD SD NEGERI 8 PAREPARE', '40307629', 'SD', 'Negeri', 'Jl. Belibis No. 3', 'Ujung Baru', 'Soreang', 8, 10, 9, 8, 7, 4, 9, 7, 3, 4, 5, 15, NULL),
(206, 'UPTD SD NEGERI 80 PAREPARE', '40307637', 'SD', 'Negeri', 'Jl. Bau Massepe No. 104', 'Cappagalung', 'Bacukiki Barat', 8, 8, 6, 6, 6, 5, 4, 9, 6, 0, 4, 8, NULL),
(207, 'UPTD SD NEGERI 81 PAREPARE', '40307638', 'SD', 'Negeri', 'Jl. Petta Oddo No. 58 C', 'Wattang Soreang', 'Soreang', 10, 14, 21, 11, 11, 8, 17, 8, 6, 14, 19, 14, NULL),
(208, 'UPTD SD NEGERI 82 PAREPARE', '40307646', 'SD', 'Negeri', 'Jl. H.A. Muh. Arsyad', 'Bukit Harapan', 'Soreang', 15, 8, 10, 10, 18, 16, 12, 5, 11, 13, 6, 9, NULL),
(209, 'UPTD SD NEGERI 83 PAREPARE', '40307645', 'SD', 'Negeri', 'Jl. Lasangga No.7B', 'Lompoe', 'Bacukiki', 10, 18, 9, 7, 14, 12, 11, 10, 16, 11, 16, 8, NULL),
(210, 'UPTD SD NEGERI 84 PAREPARE', '40307644', 'SD', 'Negeri', 'Jl. Beringin A 14 A', 'Bumi Harapan', 'Bacukiki Barat', 21, 17, 19, 10, 14, 16, 15, 17, 18, 11, 19, 19, NULL),
(211, 'UPTD SD NEGERI 85 PAREPARE', '40307643', 'SD', 'Negeri', 'Jl. Garuda / Lawang Perumnas', 'Lompoe', 'Bacukiki', 35, 25, 46, 43, 43, 46, 49, 43, 33, 35, 24, 35, NULL),
(212, 'UPTD SD NEGERI 86 PAREPARE', '40307642', 'SD', 'Negeri', 'Jl.Handayani No.9', 'Lapadde', 'Ujung', 16, 9, 14, 4, 10, 4, 4, 6, 17, 18, 9, 6, NULL),
(213, 'UPTD SD NEGERI 88 PAREPARE', '40307641', 'SD', 'Negeri', 'Jl. Kesuma Timur No. 50', 'Kampung Baru', 'Bacukiki Barat', 6, 7, 7, 5, 7, 5, 5, 11, 11, 12, 8, 12, NULL),
(214, 'UPTD SD NEGERI 89 PAREPARE', '40307640', 'SD', 'Negeri', 'JL. STADION GELORA MANDIRI NO.60A', 'Lompoe', 'Bacukiki', 12, 15, 10, 10, 8, 12, 4, 7, 12, 9, 11, 4, NULL),
(215, 'UPTD SD NEGERI 9 PAREPARE', '40307639', 'SD', 'Negeri', 'Jl. Bau Massepe No. 472', 'Ujung Sabbang', 'Ujung', 8, 13, 7, 7, 11, 3, 15, 9, 12, 15, 10, 5, NULL),
(216, 'SD DDI UJUNG BARU PAREPARE', '40307712', 'SD', 'Negeri', 'Jl. Andi Sinta No. 42', 'Ujung Baru', 'Soreang', 1, 4, 4, 4, 4, 2, 1, 2, 1, 3, 3, 5, '');

-- --------------------------------------------------------

--
-- Table structure for table `sekretariat`
--

CREATE TABLE `sekretariat` (
  `id` int(11) NOT NULL,
  `nama_berkas` varchar(255) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `tanggal_upload` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sekretariat`
--

INSERT INTO `sekretariat` (`id`, `nama_berkas`, `kategori`, `file_path`, `tanggal_upload`) VALUES
(3, 'SK Kompensasi', 'Pelayanan Publik', 'berkas/SK_Kompensasi_.pdf', '2025-11-05'),
(4, 'SK Tim Pelayanan', 'Pelayanan Publik', 'berkas/SK_Tim_pelayanan.pdf', '2025-11-05'),
(5, 'SK Tim Pengelola Pengaduan Disdikbud', 'Pelayanan Publik', 'berkas/SK_TIm_pengelola_pengaduan_Disdikbud.pdf', '2025-11-05'),
(6, 'RENJA 2024 Pendidikan', 'Pelayanan Publik', 'berkas/RENJA_2024_pendidikan.pdf', '2025-11-05'),
(7, 'RENSTRA-DISDIKBUD 2024-2026', 'Pelayanan Publik', 'berkas/RENSTRA-DISDIKBUD_2024-2026.pdf', '2025-11-05');

-- --------------------------------------------------------

--
-- Table structure for table `smp`
--

CREATE TABLE `smp` (
  `id` int(11) NOT NULL,
  `nama_smp` varchar(255) NOT NULL,
  `npsn` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `kelurahan` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `link_map` varchar(255) DEFAULT NULL,
  `t7_l` int(11) DEFAULT 0,
  `t7_p` int(11) DEFAULT 0,
  `t8_l` int(11) DEFAULT 0,
  `t8_p` int(11) DEFAULT 0,
  `t9_l` int(11) DEFAULT 0,
  `t9_p` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `smp`
--

INSERT INTO `smp` (`id`, `nama_smp`, `npsn`, `status`, `alamat`, `kelurahan`, `kecamatan`, `link_map`, `t7_l`, `t7_p`, `t8_l`, `t8_p`, `t9_l`, `t9_p`) VALUES
(1, 'SMP AL BADAR BILALANG PAREPARE', '40307688', 'Swasta', 'Jl. Pesantren No. 10', 'Lemoe', 'Bacukiki', 'https://maps.app.goo.gl/hr9WbMnYFaLhmBedA', 7, 10, 8, 3, 11, 7),
(2, 'SMP AL BIRRU PAREPARE', '69899899', 'Swasta', 'Jalan Marham Alam Raya', 'Bumi Harapan', 'Bacukiki Barat', 'https://maps.app.goo.gl/WTyM28zUN1ncUY9J9', 1, 2, 2, 4, 15, 7),
(3, 'SMP FRATER PAREPARE', '40307670', 'Swasta', 'Jl. Veteran No. 22', 'Mallusetasi', 'Ujung', 'https://maps.app.goo.gl/5BWoP3qdxj36LcYN6', 26, 33, 22, 29, 28, 21),
(4, 'SMP GUPPI PAREPARE', '40312452', 'Swasta', 'Jl Swaka alam lestari', 'Bumi Harapan', 'Bacukiki Barat', 'https://maps.app.goo.gl/oTwUkqiQSwxaGw9L6', 7, 3, 9, 5, 6, 1),
(5, 'SMP HIDAYATULLAH PAREPARE', '40318296', 'Swasta', 'Jl. Sakinah', 'Bumi Harapan', 'Bacukiki Barat', 'https://maps.app.goo.gl/qqbdTrWzMTbtqez2A', 11, 18, 9, 13, 8, 21),
(6, 'SMP ISLAM DARU ANWAARIL FIRDAUS', '70039960', 'Swasta', 'Jl. Jenderal M. Yusuf (Laccoling)', 'Lompoe', 'Bacukiki', 'https://maps.app.goo.gl/zEfxPeKQyHJLjLPi6', 39, 0, 24, 0, 28, 0),
(7, 'SMP ISLAM TERPADU ANDALUSIA PAREPARE', '70057547', 'Swasta', 'Jl. Atletik', 'Kampung Baru', 'Bacukiki Barat', '', 12, 6, 4, 0, 5, 1),
(8, 'SMP ISLAM TERPADU BINA INSAN PAREPARE', '70003852', 'Swasta', 'Jl. Jend. Sudirman No. 44 A', 'Bumi Harapan', 'Bacukiki Barat', 'https://maps.app.goo.gl/PCgPF1rVTdJAvCCx8', 32, 30, 25, 28, 34, 25),
(9, 'SMP KRISTEN PAREPARE', '40307672', 'Swasta', 'Jl. Muh. Arsyad No. 22B', 'Lakessi', 'Soreang', 'https://maps.app.goo.gl/yp47E65sMksMMpFW8', 10, 3, 5, 4, 3, 1),
(10, 'SMP MUHAMMADIYAH PAREPARE', '40307673', 'Swasta', 'Jl. Muhammadiyah No. 8', 'Ujung Lare', 'Soreang', 'https://maps.app.goo.gl/7UG3mQk6uoVdvs3u7', 17, 8, 31, 34, 39, 28),
(11, 'SMP PGRI 1 PAREPARE', '40307674', 'Swasta', 'Jl. Jenderal Sudirman No. 70', 'Lapadde', 'Ujung', 'https://maps.app.goo.gl/tC793YBmx28PSc8H6', 5, 6, 4, 3, 8, 2),
(12, 'SMPIT DARUL QURAN MADANI', '70043636', 'Swasta', 'Jl. Nurussamawati', 'Bumi Harapan', 'Bacukiki Barat', 'https://maps.app.goo.gl/G1B9DoFj6dY2h914A', 12, 11, 10, 6, 9, 3),
(13, 'UPTD SMP NEGERI 1 PAREPARE', '40307676', 'Negeri', 'Jl. Karaeng Burane No. 18', 'Mallusetasi', 'Ujung', 'https://maps.app.goo.gl/j1qE8S9YV32eANL8A', 120, 143, 172, 172, 174, 184),
(14, 'UPTD SMP NEGERI 10 PAREPARE', '40307677', 'Negeri', 'Jl. Bau Massepe No.474', 'Ujung Sabbang', 'Ujung', 'https://maps.app.goo.gl/tZCYT5fA4JGhg5J1A', 93, 102, 145, 155, 117, 94),
(15, 'UPTD SMP NEGERI 11 PAREPARE', '40307679', 'Negeri', 'Jl. H. Syamsul Alam Bulu No.42', 'Lompoe', 'Bacukiki', 'https://maps.app.goo.gl/5QsFrnACmoStRNty5', 22, 12, 21, 28, 20, 14),
(16, 'UPTD SMP NEGERI 12 PAREPARE', '40307680', 'Negeri', 'Jl. Pendidikan', 'Bukit Harapan', 'Soreang', 'https://maps.app.goo.gl/Q6k3eQmbfgoXF3JG7', 37, 28, 20, 24, 26, 13),
(17, 'UPTD SMP NEGERI 13 PAREPARE', '40312453', 'Negeri', 'Jl. Watang Bacukiki No.5', 'Wattang Bacukiki', 'Bacukiki', 'https://maps.app.goo.gl/8wBVHUECCMD2atWF9', 15, 8, 3, 5, 3, 5),
(18, 'UPTD SMP NEGERI 2 PAREPARE', '40307681', 'Negeri', 'Jl. Lahalede No. 84', 'Ujung Lare', 'Soreang', 'https://maps.app.goo.gl/7eh1ZNw6D7uJ8SX7A', 141, 165, 177, 189, 153, 189),
(19, 'UPTD SMP NEGERI 3 PAREPARE', '40307682', 'Negeri', 'Jl. Jend. Sudirman No.4', 'Bumi Harapan', 'Bacukiki Barat', 'https://maps.app.goo.gl/UZ7xRQqxfWwyXkis5', 122, 126, 123, 118, 113, 104),
(20, 'UPTD SMP NEGERI 4 PAREPARE', '40307683', 'Negeri', 'Jl. Handayani No. 3', 'Lapadde', 'Ujung', 'https://maps.app.goo.gl/7m6tu484xUT1BjDg7', 142, 105, 105, 96, 82, 99),
(21, 'UPTD SMP NEGERI 5 PAREPARE', '40307684', 'Negeri', 'Jl. Bau Massepe No. 24', 'Lumpue', 'Bacukiki Barat', 'https://maps.app.goo.gl/z41DLABCeGoQeenQ6', 56, 40, 40, 34, 47, 39),
(22, 'UPTD SMP NEGERI 6 PAREPARE', '40307685', 'Negeri', 'Jl. Pendidikan', 'Bukit Harapan', 'Soreang', 'https://maps.app.goo.gl/w9ppBuorHZrodsKc9', 31, 18, 21, 22, 21, 14),
(23, 'UPTD SMP NEGERI 7 PAREPARE', '40307686', 'Negeri', 'Jl. Kebun Kacang No. 66', 'Lemoe', 'Bacukiki', 'https://maps.app.goo.gl/SrKDJCfCSA9N3rcx8', 23, 30, 26, 16, 12, 28),
(24, 'UPTD SMP NEGERI 8 PAREPARE', '40307687', 'Negeri', 'Jl. Lasangga Wekkee No. 10', 'Lompoe', 'Bacukiki', 'https://maps.app.goo.gl/FMQDWnWZUGDVp99eA', 73, 71, 57, 52, 56, 42),
(25, 'UPTD SMP NEGERI 9 PAREPARE', '40307707', 'Negeri', 'Jl. Bau Massepe No. 94 A', 'Kampung Baru', 'Bacukiki Barat', 'https://maps.app.goo.gl/zbnVkPqpK1ciUK9A9', 118, 135, 98, 105, 81, 87);

-- --------------------------------------------------------

--
-- Table structure for table `struktur_organisasi`
--

CREATE TABLE `struktur_organisasi` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `jabatan` varchar(150) NOT NULL,
  `pangkat` varchar(100) DEFAULT NULL,
  `level` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `struktur_organisasi`
--

INSERT INTO `struktur_organisasi` (`id`, `nama`, `jabatan`, `pangkat`, `level`, `foto`, `keterangan`) VALUES
(1, 'H. M. MAKMUR, S.Pd., MM.', 'KEPALA DINAS', 'Pembina Utama Muda, IV/c', 1, 'img/1762532246_kadis.jpg', NULL),
(2, NULL, 'Kelompok Jabatan Fungsional', NULL, 2, NULL, 'Pengawas PAUD, SD, SMP, Penilik, Pamong Budaya'),
(3, 'Johansa, S.Pd., M.Pd.', 'SEKRETARIS', 'Pembina Tk. I, IV/b', 2, 'img/1762477199_profil.png', NULL),
(4, 'H. RAMLI, S.Pd.', 'KASUBAG.ADMINISTRASI UMUM DAN KEPEGAWAIAN', 'Penata Tk. I, III/d', 3, 'img/1762532532_adm umum.jpg', NULL),
(5, 'MUH. AGUS LATIF, SE', 'KASUBAG.PERENCANAAN KEUANGAN', 'Penata, III/c', 3, 'img/1762532561_perencanaan keungan.jpg', NULL),
(6, 'HJ. A. ANUGRAH T.R, S.IP., MM', 'KASUBAG.EVALUASI DAN PELAPORAN', 'Penata, III/c', 3, 'img/1762532620_kasubag evaluasi.jpg', NULL),
(7, 'JUMIATI, SE', 'KEPALA BIDANG \nPENDIDIKAN DASAR', 'Penata Tk. I, III/d', 4, 'img/1762532642_kabid pendidikan dasar.jpg', NULL),
(8, 'NINIEK HARYSANI, SE', 'KEPALA BIDANG \nKEBUDAYAAN', 'Penata Tk. I, III/d', 4, 'img/1762532682_kebudayaan.jpg', NULL),
(9, 'RUSMIN, SE', 'KEPALA BIDANG \nPAUD DAN DIKMAS', 'Penata Tk. I, III/d', 4, 'img/1762532733_kabid paud dan dikmas.jpg', NULL),
(10, 'DR. H. MUH. DAHLAN, S.Pd.I., M.Pd.I', '     KEPALA BIDANG PENINGKATAN MUTU GURU, TENAGA KEPENDIDIKAN DAN INFORMASI', 'Pembina Tk. I, IV/b', 4, 'img/1762532783_bpmg,tki.jpg', NULL),
(11, 'ABDUL HAMZAH, S.Ag.', 'KEPALA SEKSI KURIKULUM PENDIDIKAN DASAR', 'Penata Tk. I, III/d', 5, 'img/1762532811_seksi kurikulum pen das.jpg', NULL),
(12, 'AHMAD, S.Pd.I., M.Pd.I', 'KEPALA SEKSI SARANA & PRASARANA PENDIDIKAN DASAR', 'Penata, III/c', 5, 'img/1762532846_seksi sarana prasarana pen das.jpg', NULL),
(13, 'Hj. SURYANTI, S.Pd.', 'KEPALA SEKSI PEMBINAAN PAUD', 'Penata Tk. I, III/d', 5, 'img/1762532917_seksi pembinaan paud.jpg', NULL),
(14, 'AGUS, S.Pd.', 'KEPALA SEKSI PEMBINAAN KURSUS DAN PELATIHAN', 'Pembina, IV/a', 5, 'img/1762532876_seksi kursus dan pelatihan.jpg', NULL),
(15, 'HADERIAH, SE', 'KEPALA SEKSI PENINGKATAN MUTU GURU, TENAGA KEPENDIDIKAN PAUD DIKMAS', 'Penata Tk. I, III/d', 5, 'img/1762532990_seksi pmg ,tkpd.jpg', NULL),
(16, 'FITRINI P, S.Pd.', 'KEPALA SEKSI PENINGKATAN MUTU GURU, TENAGA KEPENDIDIKAN DASAR', 'Penata Muda Tk. I, III/b', 5, 'img/1762533030_seksi pmg,teenaga pen das.jpg', NULL),
(17, NULL, 'UPTD Pendidikan Formal', NULL, 6, NULL, 'TK Negeri, SD Negeri, SMP Negeri'),
(18, 'SUMANG, S.Pd.', 'UPTD Pendidikan Non Formal (SKB)', 'Penata Muda Tk. I, III/b', 6, 'img/1762494987_profil.png', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tk`
--

CREATE TABLE `tk` (
  `id` int(11) NOT NULL,
  `nama_sekolah` varchar(255) NOT NULL,
  `npsn` varchar(50) DEFAULT NULL,
  `status` enum('Negeri','Swasta') NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `desa` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `tka_l` int(11) DEFAULT 0,
  `tka_p` int(11) DEFAULT 0,
  `tkb_l` int(11) DEFAULT 0,
  `tkb_p` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tk`
--

INSERT INTO `tk` (`id`, `nama_sekolah`, `npsn`, `status`, `alamat`, `desa`, `kecamatan`, `tka_l`, `tka_p`, `tkb_l`, `tkb_p`) VALUES
(1, 'PAUD TERPADU AL-MADINAH', '70008902', 'Negeri', 'JL. Bukit Madani Parepare', 'Lapadde', 'Ujung', 10, 5, 28, 29),
(2, 'TK AISYIYAH 5', '40315429', '', 'JL. Jalur Dua Perumnas Wekkee', 'Galung Maloang', 'Bacukiki', 2, 14, 29, 36),
(3, 'TK AL QUROBIL', '69847315', '', 'JL. JEND MUH. YUSUF NO.13', 'Galung Maloang', 'Bacukiki', 9, 6, 27, 21),
(4, 'TK AL-AHWAN', '69901013', '', 'JL. INDUSTRI KECIL LR. JOMPIE NO. 56', 'Bukit Harapan', 'Soreang', 3, 1, 5, 2),
(5, 'TK AL-ISRA', '69847316', '', 'JL. Bangau Blok F No 175A', 'Lompoe', 'Bacukiki', 3, 3, 1, 5),
(6, 'TK ANDI ISKANDAR', '40315389', '', 'JL. H. ANDI ISKANDAR', 'Lumpue', 'Bacukiki Barat', 4, 4, 22, 21),
(7, 'TK AZ ZAITUN', '40315409', '', 'JL. LINGKAR LAPADDE MAS', 'Lapadde', 'Ujung', 7, 3, 10, 11),
(8, 'TK D NAILAH', '69987941', '', 'PERUMAHAN GRAHA D NAILAH BLOK J NO. 9', 'Galung Maloang', 'Bacukiki', 1, 0, 3, 13),
(9, 'TK IMAN Al-QURBAH KOTA PAREPARE', '70041071', '', 'Jl. H. A. M. Arsyad', 'Wattang Soreang', 'Soreang', 5, 8, 25, 20),
(10, 'TK ISLAM TERPADU BUNDA WARDAH', '70032525', '', 'Perum. Marham Alam Raya Blok H No. 6 Parepare', 'Bumi Harapan', 'Bacukiki Barat', 4, 2, 6, 8),
(11, 'TK KEMALA BHAYANGKARI 04 BRIMOB', '40315394', '', 'JL.CHALIK NO.3', 'Sumpang Minangae', 'Bacukiki Barat', 5, 7, 21, 14),
(12, 'TK KUMALA', '69847317', '', 'JL. BAMBU RUNCING', 'Bumi Harapan', 'Bacukiki Barat', 6, 10, 7, 9),
(13, 'TK MELATI', '69900215', '', 'JL. JEND.A.YANI (BTN PEPABRI BLOK E8/28)', 'Lapadde', 'Ujung', 13, 7, 27, 22),
(14, 'TK NEGERI BANDAR MADANI', '40315413', '', 'JL. H.Agussalim No.63', 'Mallusetasi', 'Ujung', 21, 12, 77, 83),
(15, 'TK NEGERI PERTIWI', '40315386', '', 'JL. TAMAN PAHLAWAN NO.1 A', 'Sumpang Minangae', 'Bacukiki Barat', 7, 8, 41, 34),
(16, 'TK PGRI UJUNG', '40315406', '', 'JL. JEND.AHMAD YANI KM.3', 'Lapadde', 'Ujung', 6, 4, 5, 8),
(17, 'TK PUTRI RAMADHANI', '40316695', '', 'JL. JEND. SUDIRMAN NO. 86', 'Bumi Harapan', 'Bacukiki Barat', 9, 10, 44, 29),
(18, 'TK SC2 MENARA', '69914251', '', 'Jl. Menara', 'Wattang Soreang', 'Soreang', 0, 0, 15, 17),
(19, 'TK SUMPANG MINANGAE', '40315396', '', 'JL. BAU MASSEPE NO.11B', 'Sumpang Minangae', 'Bacukiki Barat', 2, 3, 6, 1),
(20, 'TK SYAHRAH', '40315407', '', 'JL. JEND AHMAD YANI KM 2  NO.22', 'Lapadde', 'Ujung', 1, 6, 10, 11),
(21, 'TK TUNAS BANGSA', '40315387', '', 'Jalan Reformasi No. 39', 'Kampung Baru', 'Bacukiki Barat', 0, 3, 10, 5),
(22, 'TK ZAMZAM', '70052236', '', 'Perumahan Emerald Zamzam', 'Lompoe', 'Bacukiki', 2, 3, 6, 4),
(23, 'TK-IT AN NAAS', '70050567', '', 'Jl. Jati Putih', 'Bumi Harapan', 'Bacukiki Barat', 1, 3, 13, 8),
(24, 'TK-IT DZUL QUWWATIL MATIIN', '70044520', '', 'Jl. Amal Bakti', 'Bukit Harapan', 'Soreang', 7, 3, 8, 1),
(25, 'TK.  AISYIYAH 1', '40315425', '', 'JL. LASINRANG GANG 35 NO.12.B', 'Kampung Pisang', 'Soreang', 4, 6, 13, 12),
(26, 'TK.  AL AZHARI', '40315398', '', 'JL. BAU MASSEPE No.182', 'Lumpue', 'Bacukiki Barat', 2, 2, 3, 7),
(27, 'TK. ADE REZKY', '69949925', '', 'Jl. Jend.M.Yusuf (BTN Bukit Sawitto Blok A.No.14)', 'Lemoe', 'Bacukiki', 7, 5, 10, 10),
(28, 'TK. AIRAH FATHIN AZZAHRA', '69980445', '', 'Jl. Jend.Muh Yusuf', 'Lompoe', 'Bacukiki', 6, 2, 6, 6),
(29, 'TK. AL -I TIROOF', '69980047', '', 'Jl. Petta Cangge Bilalang', 'Lemoe', 'Bacukiki', 10, 6, 0, 2),
(30, 'TK. AL FIRDAUS', '69973044', '', 'Jl. Lambo No.30', 'Cappagalung', 'Bacukiki Barat', 2, 5, 6, 12),
(31, 'TK. AL-IMANIAH', '69949578', '', 'Jl. Pendidikan', 'Bukit Harapan', 'Soreang', 5, 4, 15, 18),
(32, 'TK. AMANDA', '40315411', '', 'JL. ATLETIK NO.17', 'Lapadde', 'Ujung', 10, 8, 26, 14),
(33, 'TK. AN NUR', '69989668', '', 'JL. GUNUNG TOLONG NO. 10B', 'Lumpue', 'Bacukiki Barat', 8, 9, 18, 18),
(34, 'TK. ANUGRAH', '40315410', '', 'Jl. Kalimantan No,55', 'Ujung Sabbang', 'Ujung', 3, 4, 6, 3),
(35, 'TK. BRATA UTAMA', '40315419', '', 'JL. ANDI MAPPANGULUNG JOMPIE', 'Bukit Indah', 'Soreang', 5, 1, 7, 2),
(36, 'TK. BUKIT INDAH', '40315422', '', 'JL. Industri Kecil', 'Bukit Indah', 'Soreang', 6, 9, 9, 8),
(37, 'TK. FADIL RAHMAT', '69987643', '', 'JL. JEND. M.YUSUF', 'Lemoe', 'Bacukiki', 2, 2, 9, 6),
(38, 'TK. FADILAH', '40315421', '', 'JL. H.A.MUH. ARSYAD', 'Bukit Harapan', 'Soreang', 2, 5, 7, 2),
(39, 'TK. GRAND LAUGI', '69959148', '', 'Jend. Muh.Yusuf (Perum. Grand Sulawesi Blok. D No.42)', 'Lompoe', 'Bacukiki', 3, 7, 18, 16),
(40, 'TK. KARTIKA XX-40', '40315405', '', 'JL. JEND.AHMAD YANI KM.4', 'Lapadde', 'Ujung', 4, 2, 25, 15),
(41, 'TK. KEMALA BHAYANGKARI 19', '40315416', '', 'M. KURDI NO.1', 'Ujung Baru', 'Soreang', 9, 6, 28, 31),
(42, 'TK. NASDA ANNAFIU', '40319059', '', 'JL. LAUPE', 'Bukit Harapan', 'Soreang', 3, 2, 8, 7),
(43, 'TK. NUSA INDAH', '69903457', '', 'JL. A. MAPPAGULUNG NO.6 JOMPIE', 'Bukit Indah', 'Soreang', 3, 7, 13, 5),
(44, 'TK. PAMULANG', '70001994', '', 'JL. Liu Buloe Perumahan Griya Pamulang', 'Lompoe', 'Bacukiki', 0, 0, 10, 7),
(45, 'TK. PELANGI HARAPAN', '69974517', '', 'JL. LINGKAR, BTN LOMPOE MAS 1, BLOK I.15', 'Lompoe', 'Bacukiki', 7, 6, 6, 8),
(46, 'TK. RAUDHATUL JANNAH', '69987640', '', 'JL. ARUNG MAMPI', 'Lumpue', 'Bacukiki Barat', 2, 7, 9, 7),
(47, 'TK. SAFRI ANNURSIAH', '69979844', '', 'Jl. Gelora Mandiri', 'Lompoe', 'Bacukiki', 0, 0, 12, 12),
(48, 'TK. TAHFIZH AL ILMI', '69988603', '', 'JL. LANUMANG NO.8', 'Labukkang', 'Ujung', 4, 7, 9, 6),
(49, 'TK. TRIDAYA', '40315418', '', 'JL.Sumur Jodoh', 'Wattang Soreang', 'Soreang', 6, 4, 11, 4),
(50, 'TK. WIDYAH HANDAYANI', '69987523', '', 'JL. KETERAMPILAN', 'Cappagalung', 'Bacukiki Barat', 6, 3, 11, 14),
(51, 'TK. YASRIL ANANTA BAHARUDDIN', '40315397', '', 'JL. KETERAMPILAN NO.105', 'Cappagalung', 'Bacukiki Barat', 2, 2, 6, 0),
(52, 'TK.HUTRI', '69928451', '', 'JL.TAKKALAO NO.46', 'Bukit Indah', 'Soreang', 6, 11, 16, 14),
(53, 'TK.NURHALIFAH', '69918390', '', 'BTN Lapadde Mas Blok H No.48', 'Lapadde', 'Ujung', 0, 0, 3, 6),
(54, 'TKIT AT-TAUHID', '69977077', '', 'JL. MANUNGGAL N0.11', 'Bukit Harapan', 'Soreang', 2, 0, 5, 7),
(55, 'TKIT DARUL QURAN MADANI PAREPARE', '70027759', '', 'Jl. LAGALIGO TIMUR', 'Lapadde', 'Ujung', 3, 5, 26, 8),
(56, 'TKIT. AL WILDAN', '69972996', '', 'JL. Matalie', 'Lumpue', 'Bacukiki Barat', 2, 3, 6, 2),
(57, 'TKIT. AL-AZIZI', '69989571', '', 'JL. GURU M. AMIN NO. 24', 'Ujung Baru', 'Soreang', 17, 10, 28, 40),
(58, 'TKIT. ANDALUSIA', '69980574', '', 'JL. SYAMSUL BAHRI NO.26', 'Labukkang', 'Ujung', 2, 3, 14, 7),
(59, 'TKN PEMBINA', '40315385', '', 'JL. JEND.AHMAD YANI KM.5', 'Bukit Harapan', 'Soreang', 13, 6, 5, 9),
(60, 'TKN PEMBINA II', '69913877', '', 'Jl.Bumi Harapan', 'Bumi Harapan', 'Bacukiki Barat', 7, 3, 16, 7),
(61, 'TKS AISYIYAH 2', '40315426', '', 'JL. DRS. A.MALLARANGENG NO.4', 'Ujung Bulu', 'Ujung', 6, 8, 36, 35),
(62, 'TKS AISYIYAH 3', '40315427', '', 'JL. PANTI ASUHAN', 'Ujung Lare', 'Soreang', 3, 9, 20, 22),
(63, 'TKS AISYIYAH 4', '40315428', '', 'JL. JEND . AHMAD YANI KM.5', 'Bukit Harapan', 'Soreang', 9, 9, 4, 11),
(64, 'TKS AL-AQSHA', '40315390', '', 'JL. GELATIK NO.1 PERUMNAS', 'Galung Maloang', 'Bacukiki', 3, 2, 9, 7),
(65, 'TKS ALTERNATIF', '40315392', '', 'JL. PADI NO.43 KOMPLEKS SD NEGERI 51 PAREPARE', 'Lemoe', 'Bacukiki', 4, 7, 17, 13),
(66, 'TKS HARAPAN KRISTEN', '40315417', '', 'JL. MUH.ARSYAD NO.22A', 'Lakessi', 'Soreang', 0, 4, 5, 6),
(67, 'TKS HIGSDI', '40315408', '', 'JL. LAGALIGO KOMP.SDN 48', 'Lapadde', 'Ujung', 2, 3, 9, 5),
(68, 'TKS KARTIKA XX 39', '40315402', '', 'JL. VETERAN NO.40', 'Ujung Sabbang', 'Ujung', 13, 14, 87, 62),
(69, 'TKS KARTIKA XX-12', '40315415', '', 'JL. H.A.M. ARSYAD NO. 103', 'Wattang Soreang', 'Soreang', 17, 12, 44, 38),
(70, 'TKS KATOLIK', '40315403', '', 'JL. VETERAN NO.20', 'Mallusetasi', 'Ujung', 1, 5, 16, 17),
(71, 'TKS NURUL HUDA', '40315404', '', 'JL. ANDI CAMMI NO.52', 'Mallusetasi', 'Ujung', 1, 2, 10, 13),
(72, 'TKS PGRI BACUKIKI', '40315391', '', 'JL. LATASAKKA NO. 140', 'Lumpue', 'Bacukiki Barat', 2, 6, 4, 6),
(73, 'TKS PGRI SOREANG', '40315420', '', 'JL. MELINGKAR', 'Bukit Harapan', 'Soreang', 3, 2, 12, 5),
(74, 'TKS YAA BUNAYYA', '40315401', '', 'JL. SAKINAH', 'Bumi Harapan', 'Bacukiki Barat', 4, 4, 5, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `config_statistik`
--
ALTER TABLE `config_statistik`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indexes for table `data_asn`
--
ALTER TABLE `data_asn`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `data_tk`
--
ALTER TABLE `data_tk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paud_dikmas`
--
ALTER TABLE `paud_dikmas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sd`
--
ALTER TABLE `sd`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sekretariat`
--
ALTER TABLE `sekretariat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `smp`
--
ALTER TABLE `smp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `struktur_organisasi`
--
ALTER TABLE `struktur_organisasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tk`
--
ALTER TABLE `tk`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `config_statistik`
--
ALTER TABLE `config_statistik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `data_asn`
--
ALTER TABLE `data_asn`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `data_tk`
--
ALTER TABLE `data_tk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `paud_dikmas`
--
ALTER TABLE `paud_dikmas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `sd`
--
ALTER TABLE `sd`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=218;

--
-- AUTO_INCREMENT for table `sekretariat`
--
ALTER TABLE `sekretariat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `smp`
--
ALTER TABLE `smp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `struktur_organisasi`
--
ALTER TABLE `struktur_organisasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tk`
--
ALTER TABLE `tk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
