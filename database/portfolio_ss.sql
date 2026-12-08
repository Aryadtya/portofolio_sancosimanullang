-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 08 Des 2026 pada 06.37
-- Versi server: 8.0.30
-- Versi PHP: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `portfolio_ss`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `nama`, `email`, `password`, `photo`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@example.com', '$2y$10$OvNUSr6oJLrOoF93/P6j9OltrFVLwoQSLd79x6dpr2ldetFg.bV9G', NULL, '2026-08-31 07:22:36', '2026-11-10 13:43:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id` int NOT NULL,
  `kategori_id` int NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ringkasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `konten` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','publish') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `views` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`id`, `kategori_id`, `judul`, `slug`, `thumbnail`, `ringkasan`, `konten`, `status`, `views`, `created_at`, `updated_at`) VALUES
(1, 1, 'Jabat Kepala Cabang BPJS Ketenagakerjaan Gorontalo, Ini Profil Sanco Simanullang', 'jabat-kepala-cabang-bpjs-ketenagakerjaan-gorontalo-ini-profil-sanco-simanullang', 'news_6abb2dd340bec2.58818970.jpg', 'Kepala Kantor BPJS Ketenagakerjaan Cabang Gorontalo kini dinahkodai Dr. Ir. Sanco Simanullang, S.T., M.T., IPM ASEAN Eng., S.H.Ia menggantikan Widhi Astri Aprilia Nia, yang mutasi ...', '<h3 class=\"ql-align-justify\"><strong style=\"background-color: rgb(245, 247, 249); color: rgb(0, 0, 0);\">Kepala Kantor BPJS Ketenagakerjaan Cabang Gorontalo kini dinahkodai Dr. Ir. Sanco Simanullang, S.T., M.T., IPM ASEAN Eng., S.H.</strong></h3><p class=\"ql-align-justify\"><span style=\"background-color: rgb(245, 247, 249); color: rgb(0, 0, 0);\">Ia menggantikan Widhi Astri Aprilia Nia, yang mutasi menjadi Kepala Kantor di Pekalongan.</span></p><p class=\"ql-align-justify\"><span style=\"background-color: rgb(245, 247, 249); color: rgb(0, 0, 0);\">Sanco telah meminta arahan Kepala Kantor BPJS Ketenagakerjaan Wilayah Sulawesi Maluku (Sulama), jumat (22/8/2025), akhir pekan lalu di Makassar.</span></p><p class=\"ql-align-justify\"><span style=\"background-color: rgb(245, 247, 249); color: rgb(0, 0, 0);\">“Betul, kami telah menghadap ke Ibu Kakanwil. Beliau telah memberikan arahan bagaimana meningkatkan performa cabang Gorontalo, mudah mudahan kedepan dapat terealisasi,” jelas Sanco dalam keterangan tertulis, di Gorontalo, Minggu (24/08/2025) </span></p><p class=\"ql-align-justify\"><span style=\"background-color: rgb(245, 247, 249); color: rgb(0, 0, 0);\">.</span></p><p class=\"ql-align-justify\"><span style=\"background-color: rgb(245, 247, 249); color: rgb(0, 0, 0);\">Sanco mengharapkan dukungan dari seluruh pihak, terutama pemerintah Provinsi Gorontalo dan juga para Kepala Daerah Kabupaten/ Kota untuk mengoptimalkan perlindungan jaminan sosial ketenagakerjaan di kota yng dijuluki Serambi Madinah dalam filosofi “Adat bersendikan Sara’a, Sara’a bersendikan Kuru’ani”.</span></p><p class=\"ql-align-justify\"><span style=\"background-color: rgb(245, 247, 249); color: rgb(0, 0, 0);\">Sanco juga menyampaikan terimakasih atas bimbingan Kakanwil BPJS Ketenagakerjaan Sumbagut I Nyoman Suarjaya dan jajaran.</span></p><p class=\"ql-align-justify\"><span style=\"background-color: rgb(245, 247, 249); color: rgb(0, 0, 0);\">“Juga kepada jajaran Pemerintah Provinsi dan Kabupaten Kota di Aceh- Sumut, Apindo, Serikat Pekerja/ Buruh dan seluruh pihak, ” tutup Sanco.</span></p><p class=\"ql-align-justify\"><br></p><p class=\"ql-align-justify\"><img src=\"/portofolio-ss/uploads/berita/quileditor/eef57b422beaf3e755db4ec51ceabd83.jpg\" class=\"\"></p>', 'publish', 50, '2026-09-29 03:43:00', '2026-11-19 01:23:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `biodata`
--

CREATE TABLE `biodata` (
  `id` int NOT NULL,
  `riwayat_pendidikan` text COLLATE utf8mb4_unicode_ci,
  `pengalaman_kerja` text COLLATE utf8mb4_unicode_ci,
  `keahlian` text COLLATE utf8mb4_unicode_ci,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `biodata`
--

INSERT INTO `biodata` (`id`, `riwayat_pendidikan`, `pengalaman_kerja`, `keahlian`, `updated_at`) VALUES
(8, '[\"Universitas Terbuka\",\"Universitas Indonesia\"]', '[\"Kepala BPJSTK Gorontalo\",\"Akademisi\",\"Pengusaha\"]', '[\"IT\",\"ENGINEERING\",\"INDUSTRIAL\",\"IINFORMATIKA\",\"SISTEM INFORMASI\"]', '2026-09-29 06:12:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `foundation_settings`
--

CREATE TABLE `foundation_settings` (
  `id` int NOT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hero_statement` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `vision` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `values_json` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `pillars_json` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `programs_json` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `legal_aid_json` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `research_json` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `sustainability_json` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `governance_json` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `roadmap_json` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `impact_beneficiaries` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `impact_provinces` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `impact_partners` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `partnership_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `foundation_settings`
--

INSERT INTO `foundation_settings` (`id`, `tagline`, `hero_statement`, `vision`, `values_json`, `pillars_json`, `programs_json`, `legal_aid_json`, `research_json`, `sustainability_json`, `governance_json`, `roadmap_json`, `impact_beneficiaries`, `impact_provinces`, `impact_partners`, `partnership_text`, `updated_at`) VALUES
(1, 'Empowering People, Transforming Communities', 'Membangun manusia, memberdayakan masyarakat.', 'Menjadi lembaga nirlaba terpercaya dan berdaya saing dalam membangun manusia, meningkatkan kualitas pendidikan, memberdayakan masyarakat, memperkuat akses keadilan, serta menghasilkan inovasi bermanfaat berkelanjutan.', '[{\"letter\":\"S\",\"title\":\"Service\",\"label\":\"Pengabdian Utama\",\"description\":\"Mengutamakan pelayanan tulus masyarakat.\"},{\"letter\":\"A\",\"title\":\"Accountability\",\"label\":\"Akuntabel & Transparan\",\"description\":\"Bertanggung jawab penuh atas tata kelola.\"},{\"letter\":\"N\",\"title\":\"Noble Character\",\"label\":\"Karakter Mulia\",\"description\":\"Menjunjung tinggi moral dan integritas.\"},{\"letter\":\"C\",\"title\":\"Competence\",\"label\":\"Kompetensi Unggul\",\"description\":\"Mengedepankan profesionalisme tinggi.\"},{\"letter\":\"O\",\"title\":\"Opportunity\",\"label\":\"Peluang Inklusif\",\"description\":\"Membuka kesempatan dan akses luas.\"}]', '[\"Education\",\"Human Capital\",\"Social Care\",\"Community\",\"Research\",\"Youth Leadership\",\"Legal Aid\",\"Environment\",\"Health & Culture\",\"Professional Services\"]', '[{\"title\":\"Sanco Scholarship\",\"description\":\"Beasiswa pendidikan formal dan literasi digital berkesinambungan.\"},{\"title\":\"Human Capital Academy\",\"description\":\"Pelatihan kepemimpinan, sertifikasi, dan pengembangan karir profesional.\"},{\"title\":\"Sanco Care\",\"description\":\"Bantuan sosial kemanusiaan dan respon cepat kebencanaan.\"}]', '[{\"eyebrow\":\"Nirlaba \\/ Yayasan\",\"title\":\"Sanco Legal Aid & Justice Center\",\"description\":\"Penyuluhan, bantuan hukum gratis, dan akses keadilan warga miskin.\"},{\"eyebrow\":\"Entitas Profesional Terpisah\",\"title\":\"Sanco Law Firm\",\"description\":\"Jasa hukum komersial, litigasi, corporate legal, dan arbitrase profesional.\"}]', '[{\"title\":\"Sanco Research Institute\",\"description\":\"Kajian kebijakan publik, survei pembangunan daerah, dan riset ekonomi.\"},{\"title\":\"Community Empowerment\",\"description\":\"Pendampingan UMKM desa, koperasi, dan pengembangan ekonomi kreatif.\"},{\"title\":\"Sanco Young Leaders\",\"description\":\"Inkubasi wirausaha muda dan jaringan kepemimpinan sosial nasional.\"}]', '[{\"title\":\"Sanco Green Community\",\"description\":\"Program penghijauan, konservasi lingkungan, dan pengelolaan sampah desa.\"},{\"title\":\"Sanco Health & Culture\",\"description\":\"Edukasi kesehatan sosial, preservasi seni kebudayaan, dan literasi sejarah.\"}]', '[{\"title\":\"Organ Pembina\",\"description\":\"Dr. Ir. Sanco Simanullang\"},{\"title\":\"Organ Pengawas\",\"description\":\"Tim Pengawas Independen\"},{\"title\":\"Organ Pengurus\",\"description\":\"Ketua Umum & Direktur Eksekutif\"},{\"title\":\"Unit Pelaksana Kegiatan\",\"description\":\"10 unit program lintas pendidikan, sosial, riset, lingkungan, kesehatan, dan layanan profesional.\"}]', '[{\"year\":\"2026\",\"title\":\"Foundation Building\",\"description\":\"Legalitas penuh, branding, dan beasiswa perdana.\"},{\"year\":\"2027\",\"title\":\"Development\",\"description\":\"Peluncuran UMKM Center dan Legal Aid Center.\"},{\"year\":\"2028\",\"title\":\"Expansion\",\"description\":\"Ekspansi kemitraan kampus, industri, dan CSR.\"},{\"year\":\"2029\",\"title\":\"National Impact\",\"description\":\"Jaringan program skala nasional terintegrasi.\"},{\"year\":\"2030\",\"title\":\"Global Partnership\",\"description\":\"Kolaborasi riset internasional dan beasiswa global.\"}]', '10.000+', '10', '100+', 'Yayasan Sanco Simanullang membuka ruang kolaborasi bersama Pemerintah, Perguruan Tinggi, Dunia Usaha, dan Komunitas.', '2026-10-06 03:07:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

CREATE TABLE `galeri` (
  `id` int NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sumber` enum('upload','link') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'upload',
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `galeri`
--

INSERT INTO `galeri` (`id`, `judul`, `sumber`, `file_path`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Sanco Simanullang', 'link', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQjsBA_iHt4a7cPEUMA7RhLjHxoeSXmeF-2LZRptVAKigSVHKn_Wg_UV1RG&s=10', '', '2026-09-24 05:36:14', '2026-09-29 04:15:20'),
(2, '', 'link', 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjkxR7zl0gFU9TWb_aN7iaD5cKGMcyVkLTT427keVm1dc02kq78BGGVsEcvjeB6Sg_mq8xnyduLSedymub-OnlGIi_aoknncYkHyawTVTxA7sZYZThNHrCxZ_wmRHmVY8NSWIMbBRH1FFMG7qCogypm5Haaq3YWxluWN_Go0jE4d4RlEd1R_zYRLQMnCRKA/s1600/IMG-20260830-WA0010.jpg', '', '2026-09-24 06:26:05', '2026-09-24 06:26:05'),
(4, '', 'link', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSiH37Irerj1ApqwYbsgUiWRvn6RCMc8LeFL0IdhYvm_60aifFzwthuI9Q&s=10', '', '2026-09-24 06:28:20', '2026-09-24 06:28:20'),
(5, '', 'link', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQO0K7DVmxnuYoo0XCFFrF_IS5IQ9N3KemNtlepK1R6BLDP8B8BVaQRGH5y&s=10', '', '2026-09-24 06:29:20', '2026-09-24 06:29:20'),
(6, '', 'link', 'https://infobenua.com/wp-content/uploads/2025/08/img-20250824-wa00035955364107819230478.jpg', '', '2026-09-25 06:37:20', '2026-09-25 06:37:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `home_settings`
--

CREATE TABLE `home_settings` (
  `id` int NOT NULL,
  `judul_utama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ringkasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_profile` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `home_settings`
--

INSERT INTO `home_settings` (`id`, `judul_utama`, `tagline`, `ringkasan`, `foto_profile`, `updated_at`) VALUES
(1, 'Sanco Simanullang', 'Kepala Kantor BPJSTK Cabang Gorontalo', 'Dr. Ir. Sanco Simanullang, ST., MT., IPM., ASEAN Eng., S.H adalah seorang pejabat dan akademisi di BPJS Ketenagakerjaan (BPJamsostek) serta pengajar di beberapa universitas.', '1795077839_images.jpeg', '2026-11-19 08:43:59');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Umum', 'umum', '2026-08-31 07:22:36', '2026-08-31 07:22:36'),
(2, 'Teknologi', 'teknologi', '2026-08-31 07:22:36', '2026-08-31 07:22:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontak_info`
--

CREATE TABLE `kontak_info` (
  `id` int NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_sosial` json DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kontak_info`
--

INSERT INTO `kontak_info` (`id`, `email`, `telepon`, `alamat`, `link_sosial`, `updated_at`) VALUES
(1, 'sancosimanullang@gmail.com', '0813-7650-2229', 'Jl. Prof. DR. Jhon Aryo Katili No.22, Paguyaman, Kec. Kota Tengah, Kota Gorontalo, Gorontalo 96128', '{\"x\": \"\", \"github\": \"https://github.com\", \"medium\": \"\", \"tiktok\": \"https://www.tiktok.com/@sancosimanullang_?is_from_webapp=1&sender_device=pc\", \"behance\": \"\", \"discord\": \"\", \"spotify\": \"\", \"threads\": \"\", \"youtube\": \"https://youtube.com/@dr.sancosimanullang.st.mt.8221?si=K7N2D8IcmM7HiPEU\", \"dribbble\": \"\", \"facebook\": \"https://www.facebook.com/sanco.simanullang.9\", \"linkedin\": \"https://linkedin.com\", \"telegram\": \"\", \"whatsapp\": \"\", \"instagram\": \"https://instagram.com\", \"pinterest\": \"\"}', '2026-10-01 02:14:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesan_masuk`
--

CREATE TABLE `pesan_masuk` (
  `id` int NOT NULL,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subjek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('belum_dibaca','sudah_dibaca') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_dibaca',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pesan_masuk`
--

INSERT INTO `pesan_masuk` (`id`, `nama`, `email`, `subjek`, `pesan`, `status`, `created_at`) VALUES
(1, 'saya', 'saya@gmail.com', 'Undangan', 'Undangan hari ultah', 'sudah_dibaca', '2026-09-09 02:16:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `publikasi`
--

CREATE TABLE `publikasi` (
  `id` int NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penulis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` int NOT NULL,
  `jenis` enum('berita','jurnal','eksternal','konferensi','buku') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'jurnal',
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_eksternal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `publikasi`
--

INSERT INTO `publikasi` (`id`, `judul`, `penulis`, `tahun`, `jenis`, `deskripsi`, `file_dokumen`, `link_eksternal`, `thumbnail_url`, `created_at`, `updated_at`) VALUES
(3, 'Jabat Kepala Cabang BPJS Ketenagakerjaan Gorontalo, Ini Profil Sanco Simanullang', '', 2025, 'eksternal', '', NULL, 'https://infobenua.com/jabat-kepala-cabang-bpjs-ketenagakerjaan-gorontalo-ini-profil-sanco-simanullang/', NULL, '2026-09-21 07:32:51', '2026-09-21 07:32:51'),
(4, 'SUSTAINABLE LIFESTYLE DAN PEMANFAATAN LIMBAH ANORGANIK DI SMP MUHAMMADIYAH KOTA DUMAI', '', 2023, 'jurnal', '', NULL, 'https://ejournal.kompetif.com/index.php/diklatreview/article/view/1555/1063', NULL, '2026-09-21 07:36:11', '2026-09-21 07:36:11'),
(5, 'BPJS Ketenagakerjaan Karo Serahkan Jaminan Kematian dan Jaminan Hari Tua', '', 2018, 'eksternal', '', NULL, 'https://www.suaramerdeka.com/nasional/pr-0466331/bpjs-ketenagakerjaan-karo-serahkan-jaminan-kematian-dan-jaminan-hari-tua', NULL, '2026-09-24 01:41:54', '2026-09-24 05:40:52'),
(6, 'Sanco Simanullang Raih Gelar Sarjana Hukum dan Penghargaan Wisudawan Berkarya', '', 2026, 'eksternal', '', NULL, 'https://rri.co.id/gorontalo/regional/2666142/sanco-simanullang-raih-gelar-sarjana-hukum-dan-penghargaan-wisudawan-berkarya', NULL, '2026-11-19 01:26:33', '2026-11-19 01:26:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sertifikat`
--

CREATE TABLE `sertifikat` (
  `id` int NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerbit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_terbit` date DEFAULT NULL,
  `nomor_sertifikat` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_dokumen` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sertifikat`
--

INSERT INTO `sertifikat` (`id`, `nama`, `penerbit`, `tanggal_terbit`, `nomor_sertifikat`, `link_dokumen`, `catatan`, `created_at`, `updated_at`) VALUES
(2, 'Panitia Ujian Profesi Advokat', 'PERADI', '2026-11-19', '36-06771/PERADI-PUPA/VIII/26', '/portofolio-ss/assets/uploads/sertifikat/b7a1cf08200284aab60d171e94af7756.pdf', 'Advokat Sanco Simanullang', '2026-11-19 01:33:24', '2026-11-19 08:18:57');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_berita_kategori` (`kategori_id`);

--
-- Indeks untuk tabel `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `foundation_settings`
--
ALTER TABLE `foundation_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `home_settings`
--
ALTER TABLE `home_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `kontak_info`
--
ALTER TABLE `kontak_info`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pesan_masuk`
--
ALTER TABLE `pesan_masuk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `publikasi`
--
ALTER TABLE `publikasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sertifikat`
--
ALTER TABLE `sertifikat`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `foundation_settings`
--
ALTER TABLE `foundation_settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `home_settings`
--
ALTER TABLE `home_settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kontak_info`
--
ALTER TABLE `kontak_info`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pesan_masuk`
--
ALTER TABLE `pesan_masuk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `publikasi`
--
ALTER TABLE `publikasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `sertifikat`
--
ALTER TABLE `sertifikat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD CONSTRAINT `fk_berita_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
