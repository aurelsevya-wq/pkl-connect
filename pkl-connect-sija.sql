-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Bulan Mei 2026 pada 07.12
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pkl-connect-sija`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `dudi_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','diterima','ditolak') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bookings`
--

INSERT INTO `bookings` (`id`, `siswa_id`, `dudi_id`, `status`, `created_at`, `updated_at`) VALUES
(20, 62, 9, 'diterima', '2026-05-26 00:07:46', '2026-05-26 00:08:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dudis`
--

CREATE TABLE `dudis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_perusahaan` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `alamat` text NOT NULL,
  `deskripsi` text NOT NULL,
  `kuota` int(11) NOT NULL,
  `foto_perusahaan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `dudis`
--

INSERT INTO `dudis` (`id`, `nama_perusahaan`, `foto`, `alamat`, `deskripsi`, `kuota`, `foto_perusahaan`, `created_at`, `updated_at`) VALUES
(9, 'PT Hummatech Digital Indonesia', NULL, 'Perum Permata Regency 1 Blok\r\n10/28, Perum Gpa. Ngijo,\r\nKarangploso, Kabupaten Malang,\r\nJawa Timur 65152', 'Perusahaan teknologi (IT Software\r\nHouse) yang fokus pada\r\npengembangan aplikasi web,\r\nmobile, IoT, dan pelatihan prakerin.', 2, 'dudi/V6vwTFBZHLkwnaju5R498QrBUtaw67terdbJUDk2.png', '2026-05-25 20:24:55', '2026-05-26 00:08:43'),
(10, 'Politeknik Angkatan Darat (Poltekad)', NULL, 'Kesatrian Poltekad, Jl. Raya Anggrek,\r\nDesa Pendem, Kec. Junrejo, Kota\r\nBatu, Jawa Timur 65324', 'Institusi pendidikan tinggi militer di\r\nbawah TNI Angkatan Darat yang\r\nfokus pada riset sains, teknik, dan\r\nteknologi pertahanan.', 3, 'dudi/ifxMQoNG8M8D1aj1RHlmeMe8ZpiOn0hvzOziZ7jh.png', '2026-05-25 20:31:20', '2026-05-25 20:51:11'),
(11, 'CV SPEKTRUM TEKNOLOGI', NULL, 'Jl. Bantaran Indah Blk. A No.14A, Tulusrejo, Kec. Lowokwaru, Kota Malang, Jawa Timur 65141', 'Perusahaan penyedia solusi teknologi, layanan IT, atau pengadaan perangkat keras (hardware) dan jaringan komputer untuk instansi maupun korporasi.', 3, 'dudi/E1G4Bx0H7aRHjYxIll9QcVXdruFFf358C0ScNdu8.jpg', '2026-05-25 20:39:05', '2026-05-25 20:51:54'),
(12, 'Mitra Komputer', NULL, 'Jl. Jayasrani I, Jl. Sawojajar II,\r\nNgadipuro Lor, Sekarpuro, Kec.\r\nPakis, Kabupaten Malang, Jawa\r\nTimur 65154', 'Toko komputer dan pusat servis\r\nyang melayani perbaikan laptop,\r\nrakit PC, serta penjualan\r\nkomponen komputer.', 3, 'dudi/uzvBeHhFx2kTFE6LPB3J0cRvaWCTiyRqRpUmRNv4.png', '2026-05-25 20:57:00', '2026-05-25 20:57:17'),
(13, 'Biznizzo Digital Agency', NULL, 'Jalan Elfari VI No.VP5,\r\nCemorokandang, Kec.\r\nKedungkandang, Kota Malang, Jawa\r\nTimur 65138', 'Agensi digital kreatif yang\r\nmelayani pembuatan website,\r\npenjenamaan (branding), dan\r\nstrategi pemasaran digital.', 3, 'dudi/wvFdbf2cypm7BckTKFUOHqs7HBmJG2rpPVe6YeZG.jpg', '2026-05-25 21:00:52', '2026-05-25 21:01:16'),
(14, 'Content Garage', NULL, 'Perum Jl. Bukit Dieng Blok P-11,\r\nPisang Candi, Kec. Sukun, Kota\r\nMalang, Jawa Timur 65146', 'Rumah produksi konten digital,\r\nmanajemen media sosial,\r\npembuatan video iklan, dan jasa\r\nkreatif visual.', 3, 'dudi/2HnSlVudafbhQXEnAHx6e9vt7iC3Z5EZHRjitTvR.jpg', '2026-05-25 21:03:08', '2026-05-25 21:03:23'),
(15, 'Dinas Komunikasi dan Informatika (Diskominfo) Kota Malang', NULL, 'Jl. Mayjend Sungkono, Arjowinangun,\r\nKec. Kedungkandang, Kota Malang,\r\nJawa Timur 65132', 'Instansi pemerintah daerah yang\r\nmengelola infrastruktur jaringan,\r\ntelekomunikasi, informasi publik,\r\ndan e-government.', 3, 'dudi/6XxncKGpQgM0ktuHZArnKtFZEIHYZj31rZ7Y5oPf.jpg', '2026-05-25 21:04:19', '2026-05-25 21:06:05'),
(16, 'UPT. Pusat Teknologi Informasi dan Komunikasi ITN Kampus 2', NULL, 'Jl. Sigura - Gura No.2, Sumbersari,\r\nKec. Lowokwaru, Kota Malang, Jawa\r\nTimur 65145', 'Jl. Sigura - Gura No.2, Sumbersari,\r\nKec. Lowokwaru, Kota Malang, Jawa\r\nTimur 65145', 3, 'dudi/TQ6wPs8ig3nxSXPgsDkzEZ50y1FZbwVJcik5oek7.jpg', '2026-05-25 21:07:13', '2026-05-25 21:10:29'),
(17, 'Nuswantara Media', NULL, 'Jl. Janti Barat Blk. A No.Kav.2,\r\nBandungrejosari, Kec. Sukun, Kota\r\nMalang, Jawa Timur 65148', 'Perusahaan media digital,\r\npenyedia layanan internet (ISP),\r\natau pengembangan konten\r\nmultimedia komunikasi.', 3, 'dudi/EhBLA36RSQL9M8W73YuaKaKg3nJXuRuHWdqiESwz.jpg', '2026-05-25 21:11:32', '2026-05-25 21:11:48'),
(18, 'PSIK Fakultas Peternakan Universitas Brawijaya', NULL, 'Jl. Veteran, MT. Haryono No.165,\r\nKetawanggede, Kec. Lowokwaru,\r\nKota Malang, Jawa Timur 65145', 'Unit Pengelola Sistem Informasi\r\ndan Kehumasan (PSIK) yang\r\nmenangani server, web, jaringan,\r\ndan dokumentasi digital fakultas.', 3, 'dudi/lvfFbDYtkt6q8zE7E8xISYSVhmXrjcfxi8gY0pOy.jpg', '2026-05-25 21:13:06', '2026-05-25 21:13:25'),
(19, 'Fakultas Ilmu Komputer Universitas Brawijaya (FILKOM UB)', NULL, 'Jl. Veteran, MT. Haryono No.165,\r\nKetawanggede, Kec. Lowokwaru,\r\nKota Malang, Jawa Timur 65145', 'Fakultas Ilmu Komputer\r\nUniversitas Brawijaya; tempat\r\nriset, laboratorium rekayasa\r\nperangkat lunak, jaringan, dan\r\nkecerdasan buatan.', 3, 'dudi/xZgASrDsQ7qTnUjGtDyW7m0Cl4Jb8h8TSf85rb3w.jpg', '2026-05-25 21:14:36', '2026-05-25 21:15:01'),
(20, 'Nawasena Digital Studio', NULL, 'Jl. Terusan Cikampek No 6,\r\nPenanggungan, Kec. Klojen, Kota\r\nMalang, Jawa Timur 65113', 'Studio kreatif atau agensi digital\r\nyang berfokus pada\r\npengembangan perangkat lunak\r\ndan solusi penjenamaan bisnis.', 3, 'dudi/hHX0vwuirSW7LRgGwrFIbvoxIhvOXQ8QPpuuqgRo.jpg', '2026-05-25 21:15:34', '2026-05-25 21:15:51'),
(21, 'PT Venturo Pro Indonesia', NULL, 'Jl. Rinjani No.26, Oro-oro Dowo, Kec.\r\nKlojen, Kota Malang, Jawa Timur\r\n65119', 'Perusahaan IT Software House\r\nyang berspesialisasi pada\r\npembuatan sistem informasi\r\nmanajemen, aplikasi mobile, dan\r\nPOS (Point of Sale).', 3, 'dudi/9l8gToMGPrGCZ6TRlGaqb6E7XfmuLDk6pJnELzMD.jpg', '2026-05-25 21:16:28', '2026-05-25 21:16:46'),
(22, 'Fakultas Ekonomika dan Bisnis Universitas Brawijaya (FEB UB)', NULL, 'Jl. Veteran, MT. Haryono No.165,\r\nKetawanggede, Kec. Lowokwaru,\r\nKota Malang, Jawa Timur 65145', 'Fakultas Ekonomika dan Bisnis\r\nUniversitas Brawijaya; mengelola\r\nadministrasi digital, jurnal ilmiah,\r\ndan infrastruktur IT fakultas.', 3, 'dudi/UuzZmKbnbwjuzeaqDkXRt7LIbuVFzFZxi8coUNUg.jpg', '2026-05-25 21:17:14', '2026-05-25 21:17:28'),
(23, 'PT Sarastya Biometrik Indonesia', NULL, 'Jl. Trs. Candi Mendut No.9B,\r\nMojolangu, Kec. Lowokwaru, Kota\r\nMalang, Jawa Timur 65142', 'Perusahaan teknologi yang\r\nbergerak di bidang sistem integrasi\r\n(system integrator), biometrik, IoT,\r\ndan konsultasi perangkat lunak.', 3, 'dudi/vYy5RLbqJtUS5Yp1wHHAQh2vFDwQ2lrc6cUPJ1DP.jpg', '2026-05-25 21:18:04', '2026-05-25 21:18:21'),
(24, 'Kampung Digipreneur', NULL, 'Jl. Buring Indah Regency VI, Buring,\r\nKec. Kedungkandang, Kota Malang,\r\nJawa Timur 65136', 'Pusat pelatihan wirausaha digital,\r\npembelajaran optimasi ecommerce,\r\npemasaran digital, dan\r\npembuatan konten kreatif.', 3, 'dudi/qvHMVYU9eh3SHqOofwcA1yad4swtoUlCjhEasubJ.jpg', '2026-05-25 21:22:46', '2026-05-25 21:23:23'),
(25, 'PT Naratel Pratama Indonesia', NULL, 'Jl. Puncak Borobudur, Mojolangu,\r\nKec. Lowokwaru, Kota Malang, Jawa\r\nTimur 65142', 'Perusahaan penyedia jasa internet\r\n(ISP), jaringan serat optik,\r\ninfrastruktur telekomunikasi, dan\r\nsolusi jaringan untuk korporasi.', 3, 'dudi/0SjywbA1kyNv4IXUe58E7bMzqOLQ6JeQTO90uvhu.jpg', '2026-05-25 21:26:05', '2026-05-25 21:26:26'),
(26, 'Aby Komputer', NULL, 'Jl. Ki Ageng Gribig No.16,\r\nMadyopuro, Kec. Kedungkandang,\r\nKota Malang, Jawa Timur 65136', 'Pusat perbaikan komputer, servis\r\nlaptop, dan penyedia perangkat\r\nkeras jaringan serta penjualan\r\naksesori PC.', 3, 'dudi/PbMN9S10I1e80N6O9jxfsh1NWwH6DskHHygntsuf.jpg', '2026-05-25 21:27:29', '2026-05-25 21:27:47'),
(27, 'Net Academy (Akomtek)', NULL, 'Gedung Graha Siar LPP RRI Malang,\r\nJl. Candi Panggung No. 58,\r\nMojolangu, Kec. Lowokwaru, Kota\r\nMalang, Jawa Timur 65142', 'Lembaga pelatihan dan kursus\r\nkomputer yang berfokus pada\r\nadministrasi jaringan komputer,\r\nperangkat keras, dan teknisi IT.', 3, 'dudi/ZyjHC1zWG25rkClFr4mOAuxIqoItQNWgWuT2E1Gh.jpg', '2026-05-25 21:28:26', '2026-05-25 21:29:23'),
(28, 'PT. Capoeng Digital Nusantara', NULL, 'Griya Permata Alam Blok HN 24\r\nLantai 2, Karangploso, Kabupaten\r\nMalang, Jawa Timur 65152', 'Perusahaan agensi digital yang\r\nbergerak di bidang animasi,\r\npembuatan aset visual, desain\r\ngrafis, dan pengembangan media\r\ndigital.', 3, 'dudi/xe4kSRKeNg7xLVtrmtpwCXaMUCOvbvrjNVLvvtw7.jpg', '2026-05-25 21:29:04', '2026-05-25 21:29:41'),
(29, 'Rudi Russel Akademie (Ausbildung)', NULL, 'Jl. Cengkeh No.26, Tulusrejo, Kec.\r\nLowokwaru, Kota Malang, Jawa\r\nTimur 65141', 'Lembaga persiapan dan pelatihan\r\nbahasa Jerman untuk program\r\nmagang kerja profesional\r\n(Ausbildung) di Jerman.', 3, NULL, '2026-05-25 21:30:31', '2026-05-25 21:30:31'),
(30, 'Hikamedia', NULL, 'Jl. Danau Sentani Raya H3/A28,\r\nMadyopuro, Kec. Kedungkandang,\r\nKota Malang, Jawa Timur 65139', 'Penerbitan buku, media informasi\r\ndigital, atau penyedia jasa\r\npercetakan dan desain tata letak\r\n(layout) buku.', 3, 'dudi/Wxm7E3Wi2wwPc1HCkYT2TejklnjxECAJceh7o7lu.jpg', '2026-05-25 21:31:07', '2026-05-25 21:31:32'),
(31, 'Harco Center Computer', NULL, 'JL. Kaliurang No. 38, Lowokwaru,\r\nKota Malang, Jawa Timur 65141', 'Toko komputer yang melayani\r\nperakitan komputer, perdagangan\r\nsuku cadang periferal, serta\r\nperbaikan perangkat IT.', 3, 'dudi/cxKg3W2qlpdZRJwlEGz3q8NBMpVjkWlH91bjb0Mg.jpg', '2026-05-25 21:32:38', '2026-05-25 21:36:05'),
(32, 'PT Kereta Api Indonesia (Persero) DAOP 8 Surabaya – Wilayah Malang', NULL, 'Jl. Gubeng Masjid No.39, Pacar\r\nKeling, Kec. Tambaksari, Kota\r\nSurabaya, Jawa Timur 60131', 'Badan Usaha Milik Negara\r\n(BUMN) transportasi kereta api;\r\ndivisi IT-nya mengelola jaringan\r\nstasiun, tiket elektronik, dan sistem\r\nkomunikasi operasional.', 3, 'dudi/aBUNchgrrdsDLcWIcj9uUdoQJyEGOnYr2KUTp1zl.jpg', '2026-05-25 21:33:16', '2026-05-25 21:37:26'),
(34, 'PT PLN (Persero) ULP Tumpang', NULL, 'Jl. Raya Tulus Ayu No.15, Tumpang,\r\nKabupaten Malang, Jawa Timur\r\n65156', 'Unit Layanan Pelanggan PLN;\r\nmengelola kontrol distribusi listrik,\r\npenanganan gangguan\r\ninfrastruktur, dan administrasi\r\nkelistrikan.', 3, 'dudi/Odbz8DZ6lkNQ0GXNcTe0FzD8272ycH4MIZBkgu5F.jpg', '2026-05-25 21:38:13', '2026-05-25 21:38:34'),
(35, 'PT Digital Optimal Kreatif (DOT Indonesia)', NULL, 'DOT Techno Valley, Perum Permata\r\nHijau No. A15, Tlogomas, Kec.\r\nLowokwaru, Kota Malang, Jawa\r\nTimur 65144', 'Perusahaan rekayasa perangkat\r\nlunak (Software House) skala\r\nbesar yang melayani pembuatan\r\nplatform digital, website, dan\r\naplikasi mobile.', 3, 'dudi/zcyFUbLxWCU30sDp7ftxMrzSzUmIDclL7x0VePWs.jpg', '2026-05-25 21:39:03', '2026-05-25 21:40:35'),
(36, 'Lenovo Service Center (ASP MaxGlo)', NULL, 'Jl. Puncak Jaya Ujung Kav 1-2 No.\r\n1B, Pisang Candi, Kec. Sukun, Kota\r\nMalang, Jawa Timur 65115', 'Pusat perbaikan resmi (Authorized\r\nService Partner) untuk klaim\r\ngaransi, penggantian suku cadang\r\nasli, dan servis perangkat merk\r\nLenovo.', 3, 'dudi/cThwGTZhXewOm4UFrOAc3Nk1xaJ1IuyLc6IJsQ4L.jpg', '2026-05-25 21:39:38', '2026-05-25 21:41:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `gurus`
--

CREATE TABLE `gurus` (
  `id` bigint(20) NOT NULL,
  `nip` varchar(255) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `jabatan` enum('walikelas XII SIJA 1','walikelas XII SIJA 2','Kepala Program Keahlian') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `gurus`
--

INSERT INTO `gurus` (`id`, `nip`, `nama`, `jabatan`, `created_at`, `updated_at`) VALUES
(1, '198611182022212008', 'Kurnita Listiani,S.Pd.', 'walikelas XII SIJA 1', '2026-05-19 20:46:29', '2026-05-19 20:46:29'),
(2, '199104282022211015', 'Herman Efendi, S.Kom, Gr.', 'walikelas XII SIJA 2', '2026-05-19 20:46:29', '2026-05-19 20:46:29'),
(3, '198506032009032003', 'Ratna Puspita Sari, S.ST.', 'Kepala Program Keahlian', '2026-05-19 20:46:29', '2026-05-19 20:46:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kakonslis`
--

CREATE TABLE `kakonslis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nip` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kakonslis`
--

INSERT INTO `kakonslis` (`id`, `user_id`, `nama`, `nip`, `jabatan`, `created_at`, `updated_at`) VALUES
(1, 2, 'Ratna Puspita Sari, S.ST.', '198506032009032003', 'Kepala Konsentrasi Keahlian SIJA', '2026-05-18 22:50:44', '2026-05-18 22:50:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_05_19_035904_create_dudis_table', 1),
(6, '2026_05_19_040011_create_siswas_table', 1),
(7, '2026_05_19_040143_create_gurus_table', 1),
(8, '2026_05_19_040409_create_wali_kelas_table', 1),
(9, '2026_05_19_040502_create_kakonslis_table', 1),
(10, '2026_05_19_040538_create_bookings_table', 1),
(11, '2026_05_21_235752_add_foto_to_dudi_table', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswas`
--

CREATE TABLE `siswas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nis` varchar(255) NOT NULL,
  `kelas` varchar(255) NOT NULL,
  `jurusan` varchar(255) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `status_pkl` enum('belum','booking','diterima','ditolak','pending') DEFAULT 'belum',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `siswas`
--

INSERT INTO `siswas` (`id`, `user_id`, `nama`, `nis`, `kelas`, `jurusan`, `jenis_kelamin`, `status_pkl`, `created_at`, `updated_at`) VALUES
(3, 8, 'ACH IWAN DARMANSYAH', '18537/127/065', 'XII SIJA 1', 'SIJA', 'L', 'booking', '2026-05-18 23:27:46', '2026-05-24 21:06:57'),
(4, 9, 'ADITYA FABIAN PRATAMA', '18395/071/065', 'XII SIJA 1', 'SIJA', 'L', 'booking', '2026-05-18 23:27:47', '2026-05-25 19:38:49'),
(5, 10, 'AHMAD ZAKARIA BAKTIAR', '18397/073/065', 'XII SIJA 1', 'SIJA', 'L', 'booking', '2026-05-18 23:27:47', '2026-05-24 21:06:19'),
(6, 11, 'AKBAR RADHITYA JAYA PRADANA', '18399/074/065', 'XII SIJA 1', 'SIJA', 'L', 'diterima', '2026-05-18 23:27:47', '2026-05-23 01:54:13'),
(7, 12, 'ALENTA NADA PUTRI SHIFANA', '18400/075/065', 'XII SIJA 1', 'SIJA', 'P', 'booking', '2026-05-18 23:27:47', '2026-05-23 03:09:03'),
(8, 13, 'ALFIAN VIGO ARRAHMAN', '18401/076/065', 'XII SIJA 1', 'SIJA', 'L', 'diterima', '2026-05-18 23:27:47', '2026-05-23 02:17:44'),
(9, 14, 'ALMIRA SHIVANIA PUTRI', '18402/077/065', 'XII SIJA 1', 'SIJA', 'P', 'booking', '2026-05-18 23:27:47', '2026-05-24 21:06:36'),
(10, 15, 'ANDIKA BAYU PRATAMA', '18403/078/065', 'XII SIJA 1', 'SIJA', 'L', 'booking', '2026-05-18 23:27:47', '2026-05-24 21:08:08'),
(11, 16, 'ANGELLIYA CAHAYA PUTRI', '18404/079/065', 'XII SIJA 1', 'SIJA', 'P', 'booking', '2026-05-18 23:27:47', '2026-05-24 21:07:15'),
(12, 17, 'ANISA NOVI TRIHARSARI', '18405/080/065', 'XII SIJA 1', 'SIJA', 'P', 'belum', '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(13, 18, 'AUREL SEVYA PUTRI', '18406/081/065', 'XII SIJA 1', 'SIJA', 'P', 'booking', '2026-05-18 23:27:47', '2026-05-24 21:07:31'),
(14, 19, 'AZAHRA RAHMA FITRI', '18407/082/065', 'XII SIJA 1', 'SIJA', 'P', 'booking', '2026-05-18 23:27:47', '2026-05-24 21:07:47'),
(15, 20, 'CANTIKA EGARASIVA RAFIDA', '18408/083/065', 'XII SIJA 1', 'SIJA', 'P', 'booking', '2026-05-18 23:27:47', '2026-05-24 21:05:33'),
(16, 21, 'DIMAS PUTRA ARSYA PRATAMA', '18410/085/065', 'XII SIJA 1', 'SIJA', 'L', 'belum', '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(17, 22, 'DINAR RIZKI SAPUTRA', '18411/086/065', 'XII SIJA 1', 'SIJA', 'L', 'belum', '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(18, 23, 'FAKHRI AMMAR HABIBURROHIM', '18412/087/065', 'XII SIJA 1', 'SIJA', 'L', 'belum', '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(19, 24, 'FATHI AMRULLAH SAPUTRA', '18413/088/065', 'XII SIJA 1', 'SIJA', 'L', 'belum', '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(20, 25, 'FATHINA IFTITA SAHDA', '18414/089/065', 'XII SIJA 1', 'SIJA', 'P', 'belum', '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(21, 26, 'FATTAN HADI PRATAMA', '18415/090/065', 'XII SIJA 1', 'SIJA', 'L', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(22, 27, 'FAZA LANA TAMA', '18416/091/065', 'XII SIJA 1', 'SIJA', 'L', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(23, 28, 'FEBRIAN TRISTAN SUKARNO', '18417/092/065', 'XII SIJA 1', 'SIJA', 'L', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(24, 29, 'FHERIZ PRAMADITA DAEFALANI', '18418/093/065', 'XII SIJA 1', 'SIJA', 'L', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(25, 30, 'ISNAINI RAMADANI', '18420/095/065', 'XII SIJA 1', 'SIJA', 'P', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(26, 31, 'JASMINE PUTRI ANDRIANA SAKMAF', '18421/096/065', 'XII SIJA 1', 'SIJA', 'P', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(27, 32, 'LUTFIAH NUR IZZA', '18422/097/065', 'XII SIJA 1', 'SIJA', 'P', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(28, 33, 'MAHARANI NURITA ANGGRAENI', '18424/099/065', 'XII SIJA 1', 'SIJA', 'P', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(29, 34, 'MEGA YULIANI', '18425/100/065', 'XII SIJA 1', 'SIJA', 'P', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(30, 35, 'MEYRONALD RIFKY SAPUTRA', '18426/101/065', 'XII SIJA 1', 'SIJA', 'L', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(31, 36, 'MOCHAMMAD VICKY ISLAMI', '18427/102/065', 'XII SIJA 1', 'SIJA', 'L', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(32, 37, 'MOHAMMAD TARIQ AL JANABI', '18428/103/065', 'XII SIJA 1', 'SIJA', 'L', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(33, 38, 'MUHAMMAD AKHADI AL MACHZUMI', '18429/104/065', 'XII SIJA 1', 'SIJA', 'L', 'belum', '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(34, 39, 'MAULANA HARI YAHYA', '17891/122/065', 'XII SIJA 2', 'SIJA', 'L', 'belum', '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(35, 40, 'MUHAMMAD AQIL NAUFAL', '18431/105/065', 'XII SIJA 2', 'SIJA', 'L', 'belum', '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(36, 41, 'MUHAMMAD FATHUR ROZIQIN', '18432/106/065', 'XII SIJA 2', 'SIJA', 'L', 'belum', '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(37, 42, 'MUHAMMAD IRFAN MUSHTOFA', '18433/107/065', 'XII SIJA 2', 'SIJA', 'L', 'belum', '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(38, 43, 'MUHAMMAD RAFIF FIRJATULLAH', '18434/108/065', 'XII SIJA 2', 'SIJA', 'L', 'belum', '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(39, 44, 'MUHAMMAD RAIHAN', '18435/109/065', 'XII SIJA 2', 'SIJA', 'L', 'belum', '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(40, 45, 'NADHIFATUS ZALFA', '18436/110/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(41, 46, 'NADIA ATHANAIFA YUONO', '18437/111/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(42, 47, 'NADIA CHINTIA PUTRI', '18438/112/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(43, 48, 'NAFIS ACHMAD MA\'RUF', '18439/113/065', 'XII SIJA 2', 'SIJA', 'L', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(44, 49, 'NAFISA RAMADHANI', '18440/114/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(45, 50, 'NAYLA AMANDA KHAIRUNNISA', '18441/115/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(46, 51, 'NIA AMELIA PUTRI', '18442/116/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(47, 52, 'PRADITA GALUH SENDRY PRATIWI', '18443/117/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(48, 53, 'RADITYA DIAZ PAHLEVI SAFARUDIN', '18444/118/065', 'XII SIJA 2', 'SIJA', 'L', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(49, 54, 'RAFI ANGGA NUGROHO', '18445/119/065', 'XII SIJA 2', 'SIJA', 'L', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(50, 55, 'REVALDO EDMODA ARDANA', '18446/120/065', 'XII SIJA 2', 'SIJA', 'L', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(51, 56, 'SAFIRA TUNAJAH', '18447/121/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(52, 57, 'SALWA OKTAVIA MAHARANI', '18448/124/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(53, 58, 'SANNY AULIA SYAHRANI', '18449/125/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(54, 59, 'SELKY CALLISTA RETNADI', '18450/126/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(55, 60, 'SHELIA FITRI RAHMAWATI', '18451/127/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(56, 61, 'SHOFA ANNISATUS ZAHRA', '18452/128/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(57, 62, 'SILVI ANITASARI', '18453/129/065', 'XII SIJA 2', 'SIJA', 'P', 'booking', '2026-05-18 23:28:11', '2026-05-24 21:05:56'),
(58, 63, 'SITI FATIMATUZ ZAHRO', '18454/130/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(59, 64, 'SITI NAURAH ISLAMI PUTRI', '18455/131/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(60, 65, 'SOFI WULANDARI', '18456/132/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(61, 66, 'SONIA SINTA PUTRI', '18457/133/065', 'XII SIJA 2', 'SIJA', 'P', 'booking', '2026-05-18 23:28:12', '2026-05-25 01:18:38'),
(62, 67, 'SULTAN YUDHISTIRA ASMARRAMAN SYAH', '18458/134/065', 'XII SIJA 2', 'SIJA', 'L', 'diterima', '2026-05-18 23:28:12', '2026-05-26 00:08:43'),
(63, 68, 'VIOLA PUTRI RAMADANI', '18459/135/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(64, 69, 'YAN ARDIANSYAH', '18461/136/065', 'XII SIJA 2', 'SIJA', 'L', 'belum', '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(65, 70, 'ZAHIRATUL WARDA AULIA', '18462/137/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(66, 71, 'ZAKIYAH FIRDAUSI ABDILLAH', '18463/138/065', 'XII SIJA 2', 'SIJA', 'P', 'belum', '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(67, 72, 'ZASKIA CILLA RADHITA', '18464/139/065', 'XII SIJA 2', 'SIJA', 'P', 'booking', '2026-05-18 23:28:12', '2026-05-24 21:02:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','siswa','kakonsli','walikelas') NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, '123456', '$2y$10$NPP3w5jJN3W9sZUKE.9Ok.nlh4KmmuZ9qMlZa4JgGYppMSvMy6/uG', 'admin', NULL, '2026-05-18 22:50:44', '2026-05-18 22:50:44'),
(2, '198506032009032003', '$2y$10$/BQS9KxP5O1EuUN/L.ZpJeZQuktQ488FQRrW/hZZgkDVybp2aEZoK', 'kakonsli', NULL, '2026-05-18 22:50:44', '2026-05-18 22:50:44'),
(3, '198611182022212008', '$2y$10$X36LfLUy7CFKOfIJnn37uOs.yhZr9ICvTw2cUqDpxJBMf3NvUSTOG', 'walikelas', NULL, '2026-05-18 22:50:44', '2026-05-18 22:50:44'),
(4, '199104282022211015', '$2y$10$HlCzj9ehoAlGOuF3c5F57OIkJ4eovyLvnjP0ugZ61RbruiD47J1Hu', 'walikelas', NULL, '2026-05-18 22:50:44', '2026-05-18 22:50:44'),
(8, '18537/127/065', '$2y$10$8.zAnCLXAIdXDn0ADuJlPOR/2gNCEiphJGtiA0H/dxzTtwXNGbLMy', 'siswa', NULL, '2026-05-18 23:27:46', '2026-05-18 23:27:46'),
(9, '18395/071/065', '$2y$10$mEXJlTesAetGGrPI4J92Z.Bh8nz/EjOvMuCDn4brUOP3B3u.s6UtO', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(10, '18397/073/065', '$2y$10$mS84EA9qa5Ii3Ewv7lE2GO0lv0ZUvg4hD0f3ZhBj2QVxZTwt88zOa', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(11, '18399/074/065', '$2y$10$2kdVCzU9CIH8FUBsdi18XO5xKeXkukDxRKbx8ymw4cuBHABMqbY46', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(12, '18400/075/065', '$2y$10$qstaEzbUvMTM.af56lHkg.cM5tv9Ij.J5UoFjIVvPJpo/RjOaM01W', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(13, '18401/076/065', '$2y$10$cilCQdvCddgxiZFklJeiPeMCjbZHt4y9kIrKTKZ6TmU0QRWjH20VK', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(14, '18402/077/065', '$2y$10$F0eqY2yKx4oQXaOMq0MFQ.M4FaG8QuJcyzIl/25b5ct0wBkUWqNqW', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(15, '18403/078/065', '$2y$10$AQb/gvgzEQJTBESgek6BEuQS7/JWF2tYN7BkkFSX/RE3AL/gl7UX2', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(16, '18404/079/065', '$2y$10$LqluVuvZ7.r3PmcCvzsgZ.Z6dGXZCQEUYaXHOYEoG06AjV72rO5sW', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(17, '18405/080/065', '$2y$10$RMSmFVg5hTrE4pc0vXyjhOX.vQ11lxEMHnFqbo9WBFC/f77bVlDk.', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(18, '18406/081/065', '$2y$10$HK.qaEpwDSS/5otwxTWh4.DfEISt54R90i2f3FtEA/Q7BqWOtlsq6', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(19, '18407/082/065', '$2y$10$6AGsqdYxDyvPxi1czWi99usnYX/ZX2gCLCO8pIfUMmSgGmwaxYMk2', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(20, '18408/083/065', '$2y$10$qjkUb7DFN/PMTAt8Y59FIOtcnGHu/DZkDftPH37lNlnQWINj2LSj.', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(21, '18410/085/065', '$2y$10$wnxRqX/ivjO/Pm0kpaq7R.e/3dBbq0mrD.a0ZINP3WxNoU0jmuIcm', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(22, '18411/086/065', '$2y$10$pzYVpvVxMaaPIJZuieq2NO3DDeGoC12wpjca2q4hMPe09qiHKfS1O', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(23, '18412/087/065', '$2y$10$nTr5U/LcWhvxAyF5FLd35uYgvXva8rsTZi1Ws9is8azaGfsHDoeBy', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(24, '18413/088/065', '$2y$10$mlImy9PfzFVc3mkYHao4v.eHOijwcWMd059CdrLI0NrRL2UHNe4aK', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(25, '18414/089/065', '$2y$10$YVnRkmkYgGkTc.DDrHnYju/6McjkKbD4fUpGMzepfmJaunC6/A0Wi', 'siswa', NULL, '2026-05-18 23:27:47', '2026-05-18 23:27:47'),
(26, '18415/090/065', '$2y$10$DCfFg/r5G0KxsFE9MuAgre8iEc1TRtRlrsASaBsmIuDHSMitn9wm6', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(27, '18416/091/065', '$2y$10$rpBRN.QPoQgUqpyz3HG8h.zeCvyI2DsxrdVcx.a5j1hpYj/S/qvIG', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(28, '18417/092/065', '$2y$10$7tyy7MZQjp6OZQhjnsHJ.eohW5byXE2NMqYDLNf8Gv91GLuLh9mUK', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(29, '18418/093/065', '$2y$10$enl6EWemWSoLphmj2fxWQubu9NVCh7HsVqhoWeFKASXiOiLuazYd.', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(30, '18420/095/065', '$2y$10$9ut0phBLPrat.FPw1mYdcuUxeqoYgk9ugYR.V2kaZGHDqsz01nkFy', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(31, '18421/096/065', '$2y$10$CFNTbXSXYBlGYdKJRSfNH.fDJEQxQcYYO37Gtx/YMHOpgIv9apl3i', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(32, '18422/097/065', '$2y$10$f6RGdVJBoEQ/Vb4BcAbeh.vkCGj/YzV/V8iBsAtYUBs5Aynjdjjmq', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(33, '18424/099/065', '$2y$10$yu1DJsBJtJ2C4DcsKdBIdeTYDPUuL2PiIi3c03OZ8RuhS5y7/7CFK', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(34, '18425/100/065', '$2y$10$L20S5IaCYLcqAggWrDdLgORqjdlldmW7LzeGn6Jf4BZDufqV/jMkC', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(35, '18426/101/065', '$2y$10$9TE8PdnLJlJXwxLeVmYnqOk1NnnFTvTbv2mgBuGVjkGplv.cqgiOW', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(36, '18427/102/065', '$2y$10$dmqpwBs3VRk5sKV/F5ofFOPWmYHOViUAoKyvJjh3mA.tHw4FtcDna', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(37, '18428/103/065', '$2y$10$xEvmrlDNFndhIUPUDqnLK.FfDuuqrWOFJSjKfaqFyjEP2b5Kd5nE6', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(38, '18429/104/065', '$2y$10$a6zJ3wNe8R3Sb4uj8oy8EOWurnoEv4hLMSoqjO2breV40LyLFaWMq', 'siswa', NULL, '2026-05-18 23:27:48', '2026-05-18 23:27:48'),
(39, '17891/122/065', '$2y$10$140akWL.pbpD0BZbobN5NOKUquGc07cqpepr9y87jvnxTKWrmLBP6', 'siswa', NULL, '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(40, '18431/105/065', '$2y$10$mdITWNmQ0fThqnfnqlGcQOPCCY9V7KQk1wHsYxtdZXvfVTB0WhBvy', 'siswa', NULL, '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(41, '18432/106/065', '$2y$10$Iaw6CSXwZAhU6FeH23lTS.kLtqatU8qn7CnCBWOzSmJAg6YEVNlkm', 'siswa', NULL, '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(42, '18433/107/065', '$2y$10$wFeHjiNXIqKltH/Wu8MuDujjj03Lh.ejag8QcVF6SomfK3jfxAN02', 'siswa', NULL, '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(43, '18434/108/065', '$2y$10$GbWwDR0hrURB9I.9L8WqlegAtYaFv1HlxGHDmK3fSLlfgJejJjj96', 'siswa', NULL, '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(44, '18435/109/065', '$2y$10$l/UvTREuekYZii4fG2y7aubFxiVMKKAweZwb.Opnx0kqmFi04lYmq', 'siswa', NULL, '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(45, '18436/110/065', '$2y$10$W4aMFKFrim2BEm.kdOCYkupCA65wSLBt/l8V6XeeMqyaMMPx.b7TG', 'siswa', NULL, '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(46, '18437/111/065', '$2y$10$SlIq/NMw4vjX3mwD4sKCVOHwC2o36gi/mG3NsJax5dOSEvAeHIHrm', 'siswa', NULL, '2026-05-18 23:28:10', '2026-05-18 23:28:10'),
(47, '18438/112/065', '$2y$10$xfpyq3vQbB33oVZDBASyZOSRHs90x3Dvg88TuHl3aevfMrkVhcYzu', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(48, '18439/113/065', '$2y$10$ZrcLhrrf6u69yI1/mBmD9uU36ZTKpPyfbNy4tkXLYi59dh3wYTBge', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(49, '18440/114/065', '$2y$10$WuE.I5ouX6LsDPbS9CA6k.wrrSJdpqq4pD5m7jEwxYFfrTvYFG.LG', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(50, '18441/115/065', '$2y$10$JSHHkkShMzGJCTBse81JP.6UZpDlrltao0Jklt0ffFtoMdSUkYzda', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(51, '18442/116/065', '$2y$10$xb5h.4jtKWtBQWHzr43YqOh69fhMso5jw5LB/cmTjGeFeyDBLsAYu', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(52, '18443/117/065', '$2y$10$e.EhuTZ5QfgWjj5MEC2kFOBf3ihqp4qozFPQJaYtiClEvZ1u4bhcK', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(53, '18444/118/065', '$2y$10$OE4JQIrST7biTSpFFjZE/uqsO320biGOG6Dyk7WYuihTVLtsOAlky', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(54, '18445/119/065', '$2y$10$UqAiMkWV2SDlNaNB7C7XU.A25l7P6/3B8NwIo7oUvqe/UzKRx17dW', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(55, '18446/120/065', '$2y$10$70KynCYbrrg74BBHJ59h8OiluXPRz4JbafgcYbjWalW.Fe5dO7BX2', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(56, '18447/121/065', '$2y$10$pV5ibm81UvlCl6dS69FUaeZHZMlsz9bwzZ5QZfvPiPfDTEXuz5CDK', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(57, '18448/124/065', '$2y$10$prxEnpv29HJYkbEfi4ZT1eUm2L8XdMIbMsHN5S38.ipqBzlZZAWmO', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(58, '18449/125/065', '$2y$10$/32LKo7P32ebmX8pLaEWH.JyBdg0EW3gH5Bi6LNGG7bagkko5ksTa', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(59, '18450/126/065', '$2y$10$TGs8FKlRvry4.ER2P4k/FeJ4OeT82Yf45sO28LOILv2HYmG9mkTZ6', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(60, '18451/127/065', '$2y$10$v4N.AVKgJIMXIYGNDlDocu/rFdQ1gpj4ysBqtJBL4fUK54ZOBXyeS', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(61, '18452/128/065', '$2y$10$f9ovnuFRH3AOjlkPunnbe.8nwExY4B6K6rwyGvbE.NE3qvSXe5by2', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(62, '18453/129/065', '$2y$10$SoIT.53DjPbDFNrQ9jF9z.5z9hX3JMyYEt23sD9Qh/E5v8xwHf6bW', 'siswa', NULL, '2026-05-18 23:28:11', '2026-05-18 23:28:11'),
(63, '18454/130/065', '$2y$10$V0A8vWqfghjR3sVBB0ocHuqZT2Albq2dSfp.RF/aWLo4MXj9IvkAu', 'siswa', NULL, '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(64, '18455/131/065', '$2y$10$IqlvIZGnaL0im9q3LvBr..rbo3akRIp5IxNdKCIn/pjtPCnQizplG', 'siswa', NULL, '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(65, '18456/132/065', '$2y$10$q1Cn6CA854IprQFVkpsaKeNWXb9.ALFwIETL.oAuEFROvA6a7DAsm', 'siswa', NULL, '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(66, '18457/133/065', '$2y$10$xxSPIY//ayJxAVc/B150x.TZ.Y5f.CqfpqDUQq3aaMxM.8Im3K8cO', 'siswa', NULL, '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(67, '18458/134/065', '$2y$10$a0pswQV7iPUMyuhPp0ONNeZo9VnLXd9T1A.I5j8QbDjorXAioCbpe', 'siswa', NULL, '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(68, '18459/135/065', '$2y$10$gaid8eJJ71fI5nUFE7gTn.iNEGVKw.MQ93/46qpNwv4He89kEHIMm', 'siswa', NULL, '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(69, '18461/136/065', '$2y$10$yuYH1lRy7AHgIdzCu0WHLuzSoIxaYM0pwao/je76grDS9bK/NVmVS', 'siswa', NULL, '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(70, '18462/137/065', '$2y$10$M6gOQRh67fNu4TOMQ7Q5lOUIbr3P3/hdqeRnGGbpqa6iPniHfogly', 'siswa', NULL, '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(71, '18463/138/065', '$2y$10$mNrlAiOunpVs5Yc9N1TC5uzj0pNdyyF85DP3OOdjs59va5DuFsK0G', 'siswa', NULL, '2026-05-18 23:28:12', '2026-05-18 23:28:12'),
(72, '18464/139/065', '$2y$10$0lvQMHil47Hi2/XDjrlaz.fHlqHeUEZR2qyInBUAq/OzDQqJ4H/V6', 'siswa', NULL, '2026-05-18 23:28:12', '2026-05-18 23:28:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `wali_kelas`
--

CREATE TABLE `wali_kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nip` varchar(255) NOT NULL,
  `kelas_diampu` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `wali_kelas`
--

INSERT INTO `wali_kelas` (`id`, `user_id`, `nama`, `nip`, `kelas_diampu`, `created_at`, `updated_at`) VALUES
(1, 3, 'Kurnita Listiani,S.Pd.', '198611182022212008', 'XII SIJA 1', '2026-05-18 22:50:44', '2026-05-18 22:50:44'),
(2, 4, 'Wali XII SIJA 2', '199104282022211015', 'XII SIJA 2', '2026-05-18 22:50:44', '2026-05-18 22:50:44');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_siswa_id_foreign` (`siswa_id`),
  ADD KEY `bookings_dudi_id_foreign` (`dudi_id`);

--
-- Indeks untuk tabel `dudis`
--
ALTER TABLE `dudis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `gurus`
--
ALTER TABLE `gurus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nip` (`nip`);

--
-- Indeks untuk tabel `kakonslis`
--
ALTER TABLE `kakonslis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kakonslis_nip_unique` (`nip`),
  ADD KEY `kakonslis_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `siswas`
--
ALTER TABLE `siswas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `siswas_nis_unique` (`nis`),
  ADD KEY `siswas_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- Indeks untuk tabel `wali_kelas`
--
ALTER TABLE `wali_kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wali_kelas_nip_unique` (`nip`),
  ADD KEY `wali_kelas_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `dudis`
--
ALTER TABLE `dudis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `gurus`
--
ALTER TABLE `gurus`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kakonslis`
--
ALTER TABLE `kakonslis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `siswas`
--
ALTER TABLE `siswas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT untuk tabel `wali_kelas`
--
ALTER TABLE `wali_kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_dudi_id_foreign` FOREIGN KEY (`dudi_id`) REFERENCES `dudis` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswas` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kakonslis`
--
ALTER TABLE `kakonslis`
  ADD CONSTRAINT `kakonslis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `siswas`
--
ALTER TABLE `siswas`
  ADD CONSTRAINT `siswas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `wali_kelas`
--
ALTER TABLE `wali_kelas`
  ADD CONSTRAINT `wali_kelas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
