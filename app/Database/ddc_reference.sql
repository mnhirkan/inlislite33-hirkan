-- ============================================================
-- Tabel ddc_reference: Referensi klasifikasi DDC untuk AI
-- Dibuat: 2026-07-07
-- Sumber: master_kelas_besar, CHM TOC, catalogs
-- ============================================================

CREATE TABLE IF NOT EXISTS `ddc_reference` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ddc_code` varchar(50) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `keywords` text DEFAULT NULL,
  `ddc_level` tinyint(4) DEFAULT 3 COMMENT '1=kelas,2=divisi,3=subdivisi',
  `source` varchar(50) DEFAULT 'ikhlas' COMMENT 'ikhlas,catalog,masterkelas',
  `active` int(11) DEFAULT 1,
  `CreateDate` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_source_ddc` (`source`,`ddc_code`),
  KEY `idx_ddc_code` (`ddc_code`),
  FULLTEXT KEY `idx_keywords` (`subject`,`keywords`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================================
-- Sumber 1: Kelas utama dari master_kelas_besar
-- ============================================================

INSERT INTO `ddc_reference` (`ddc_code`, `subject`, `description`, `keywords`, `ddc_level`, `source`, `active`, `CreateDate`)
VALUES
('000', 'Karya Umum, Ilmu Komputer, Informasi', 'Kelas 000: Karya umum, ilmu komputer, informasi, sistem', 'karya umum ilmu komputer informasi sistem data knowledge', 1, 'masterkelas', 1, NOW()),
('100', 'Filsafat dan Psikologi', 'Kelas 100: Filsafat, psikologi, logika, etika', 'filsafat psikologi logika etika moral epistemologi metafisika', 1, 'masterkelas', 1, NOW()),
('200', 'Agama', 'Kelas 200: Agama, teologi, keagamaan', 'agama teologi islam kristen hindu buddha yudaisme', 1, 'masterkelas', 1, NOW()),
('300', 'Ilmu Sosial', 'Kelas 300: Ilmu sosial, pendidikan, hukum, politik', 'ilmu sosial pendidikan hukum politik ekonomi sosiologi', 1, 'masterkelas', 1, NOW()),
('400', 'Bahasa', 'Kelas 400: Bahasa, linguistik', 'bahasa linguistik tata bahasa grammar fonetik morfologi', 1, 'masterkelas', 1, NOW()),
('500', 'Ilmu Murni', 'Kelas 500: Ilmu murni, matematika, fisika, kimia', 'ilmu murni matematika fisika kimia biologi astronomi', 1, 'masterkelas', 1, NOW()),
('600', 'Ilmu Terapan', 'Kelas 600: Ilmu terapan, teknologi, kedokteran, pertanian', 'ilmu terapan teknologi kedokteran pertanian teknik industri', 1, 'masterkelas', 1, NOW()),
('700', 'Kesenian dan Olahraga', 'Kelas 700: Kesenian, olahraga, rekreasi', 'kesenian olahraga rekreasi musik seni lukis arsitektur', 1, 'masterkelas', 1, NOW()),
('800', 'Kesusasteraan', 'Kelas 800: Kesusasteraan, sastra', 'kesusasteraan sastra cerpen novel puisi drama prosa', 1, 'masterkelas', 1, NOW()),
('900', 'Sejarah dan Geografi', 'Kelas 900: Sejarah, geografi, biografi', 'sejarah geografi biografi perjalanan wisata peta', 1, 'masterkelas', 1, NOW())
ON DUPLICATE KEY UPDATE `subject` = VALUES(`subject`);

-- ============================================================
-- Sumber 2: Divisi DDC dari CHM IKHLAS 2022 (105 divisi)
-- ============================================================

INSERT INTO `ddc_reference` (`ddc_code`, `subject`, `description`, `keywords`, `ddc_level`, `source`, `active`, `CreateDate`)
VALUES
-- Kelas 000-099: Karya Umum
('000-009', 'Ilmu Komputer, Pengetahuan, Sistem', 'Divisi 000-009: Ilmu komputer, pengetahuan umum, sistem', 'komputer informasi sistem data knowledge general', 2, 'ikhlas', 1, NOW()),
('010-019', 'Bibliografi', 'Divisi 010-019: Bibliografi, katalog, indeks', 'bibliografi katalog indeks daftar pustaka referensi', 2, 'ikhlas', 1, NOW()),
('020-029', 'Perpustakaan dan Ilmu Informasi', 'Divisi 020-029: Perpustakaan, ilmu informasi, pengelolaan', 'perpustakaan ilmu informasi pengelolaan koleksi katalog', 2, 'ikhlas', 1, NOW()),
('030-039', 'Ensiklopedi', 'Divisi 030-039: Ensiklopedi, karya referensi umum', 'ensiklopedi referensi umum kamus manual', 2, 'ikhlas', 1, NOW()),
('040-049', 'Tidak Digunakan', 'Divisi 040-049: Tidak digunakan', 'tidak digunakan reserved', 2, 'ikhlas', 1, NOW()),
('050-059', 'Terbitan Berseri Umum', 'Divisi 050-059: Terbitan berseri, majalah, jurnal', 'terbitan berseri majalah jurnal koran periodik', 2, 'ikhlas', 1, NOW()),
('060-069', 'Organisasi Umum dan Museologi', 'Divisi 060-069: Organisasi umum, museologi', 'organisasi umum museum museologi pameran', 2, 'ikhlas', 1, NOW()),
('070-079', 'Jurnalisme dan Media Massa', 'Divisi 070-079: Jurnalisme, media massa, pers', 'jurnalisme media massa pers surat kabar berita', 2, 'ikhlas', 1, NOW()),
('080-089', 'Kumpulan Koleksi Umum', 'Divisi 080-089: Kumpulan koleksi umum', 'kumpulan koleksi umum antologi campuran', 2, 'ikhlas', 1, NOW()),
('090-099', 'Manuskrip, Buku Langka', 'Divisi 090-099: Manuskrip, buku langka, karya langka', 'manuskrip buku langka karya langka naskah', 2, 'ikhlas', 1, NOW()),

-- Kelas 100-199: Filsafat
('100-109', 'Filsafat', 'Divisi 100-109: Filsafat umum', 'filsafat umum pemikiran filosofis', 2, 'ikhlas', 1, NOW()),
('110-119', 'Metafisika', 'Divisi 110-119: Metafisika, ontologi', 'metafisika ontologi realitas eksistensi', 2, 'ikhlas', 1, NOW()),
('120-129', 'Epistemologi', 'Divisi 120-129: Epistemologi, ilmu pengetahuan', 'epistemologi ilmu pengetahuan knowing truth', 2, 'ikhlas', 1, NOW()),
('130-139', 'Parapsikologi dan Okultisme', 'Divisi 130-139: Parapsikologi, okultisme', 'parapsikologi okultisme supranatural spiritual', 2, 'ikhlas', 1, NOW()),
('140-149', 'Filsafat Khusus dan Sistem Doktrin', 'Divisi 140-149: Filsafat khusus, sistem doktrin', 'filsafat khusus sistem doktrin ideologi', 2, 'ikhlas', 1, NOW()),
('150-159', 'Psikologi', 'Divisi 150-159: Psikologi, perilaku', 'psikologi perilaku mental jiwa kognitif', 2, 'ikhlas', 1, NOW()),
('160-169', 'Logika', 'Divisi 160-169: Logika, penalaran', 'logika penalaran deduksi induksi argumentasi', 2, 'ikhlas', 1, NOW()),
('170-179', 'Etika dan Filsafat Moral', 'Divisi 170-179: Etika, filsafat moral', 'etika moral etika profesional bioetik', 2, 'ikhlas', 1, NOW()),
('180-189', 'Filsafat Kuno', 'Divisi 180-189: Filsafat kuno, Yunani, Romawi', 'filsafat kuno yunani romawi klasik aristoteles platon', 2, 'ikhlas', 1, NOW()),
('190-199', 'Filsafat Modern', 'Divisi 190-199: Filsafat modern, kontemporer', 'filsafat modern kontemporer eksistensialisme pragmatisme', 2, 'ikhlas', 1, NOW()),

-- Kelas 200-299: Agama
('200-209', 'Mitologi Keagamaan', 'Divisi 200-209: Mitologi keagamaan', 'mitologi keagamaan dongeng legenda', 2, 'ikhlas', 1, NOW()),
('210-219', 'Filsafat dan Teori Agama', 'Divisi 210-219: Filsafat dan teori agama', 'filsafat teori agama teologi natural komparatif', 2, 'ikhlas', 1, NOW()),
('220-229', 'Alkitab', 'Divisi 220-229: Alkitab, kitab suci', 'alkitab kitab suci perjanjian lama baru injil', 2, 'ikhlas', 1, NOW()),
('230-239', 'Teologi Kristen', 'Divisi 230-239: Teologi Kristen', 'teologi kristen kristologi pneumatologi', 2, 'ikhlas', 1, NOW()),
('240-249', 'Moral Kristen dan Teologi Kebaktian', 'Divisi 240-249: Moral Kristen, teologi kebaktian', 'moral kristen teologi kebaktian liturgi ibadah', 2, 'ikhlas', 1, NOW()),
('250-259', 'Gereja Lokal dan Orde Keagamaan', 'Divisi 250-259: Gereja lokal, orde keagamaan', 'gereja lokal orde keagamaan denominasi sinode', 2, 'ikhlas', 1, NOW()),
('260-269', 'Teologi Sosial Kristen', 'Divisi 260-269: Teologi sosial Kristen', 'teologi sosial kristen gereja masyarakat', 2, 'ikhlas', 1, NOW()),
('270-279', 'Sejarah Kristianitas', 'Divisi 270-279: Sejarah Kristianitas', 'sejarah kristianitas gereja awal abad pertengahan', 2, 'ikhlas', 1, NOW()),
('280-289', 'Denominasi dan Sekte Kristen', 'Divisi 280-289: Denominasi dan sekte Kristen', 'denominasi sekte Kristen protestan baptis methodis', 2, 'ikhlas', 1, NOW()),
('290-299', 'Agama Selain Kristen', 'Divisi 290-299: Agama selain Kristen', 'agama hindu buddha yudaisme konfusianisme', 2, 'ikhlas', 1, NOW()),
('297', 'Islam', 'Subdivisi 297: Islam, ajaran Islam', 'islam muslim al-quran hadits fiqih syariah shalat puasa', 3, 'ikhlas', 1, NOW()),

-- Kelas 300-399: Ilmu Sosial
('301-309', 'Sosiologi dan Antropologi', 'Divisi 301-309: Sosiologi, antropologi', 'sosiologi antropologi masyarakat budaya sosial', 2, 'ikhlas', 1, NOW()),
('310-319', 'Statistik Umum', 'Divisi 310-319: Statistik umum', 'statistik data sensus survei', 2, 'ikhlas', 1, NOW()),
('320-329', 'Ilmu Politik dan Pemerintahan', 'Divisi 320-329: Ilmu politik, pemerintahan', 'ilmu politik pemerintahan demokrasi konstitusi', 2, 'ikhlas', 1, NOW()),
('330-339', 'Ilmu Ekonomi', 'Divisi 330-339: Ilmu ekonomi', 'ilmu ekonomi bisnis perdagangan pasar keuangan', 2, 'ikhlas', 1, NOW()),
('340-349', 'Ilmu Hukum', 'Divisi 340-349: Ilmu hukum', 'hukum undang-undang peraturan peradilan', 2, 'ikhlas', 1, NOW()),
('350-359', 'Administrasi Negara, Ilmu Kemiliteran', 'Divisi 350-359: Administrasi negara, ilmu kemiliteran', 'administrasi negara militer pertahanan keamanan', 2, 'ikhlas', 1, NOW()),
('360-369', 'Permasalahan dan Layanan Sosial', 'Divisi 360-369: Permasalahan dan layanan sosial', 'layanan sosial kesejahteraan kemiskinan disabilitas', 2, 'ikhlas', 1, NOW()),
('370-379', 'Pendidikan', 'Divisi 370-379: Pendidikan', 'pendidikan sekolah kurikulum pengajaran belajar', 2, 'ikhlas', 1, NOW()),
('380-389', 'Perdagangan, Komunikasi, Transportasi', 'Divisi 380-389: Perdagangan, komunikasi, transportasi', 'perdagangan komunikasi transportasi logistik', 2, 'ikhlas', 1, NOW()),
('390-399', 'Adat Istiadat, Etiket, Folklor', 'Divisi 390-399: Adat istiadat, etiket, folklor', 'adat istiadat etiket folklor tradisi budaya', 2, 'ikhlas', 1, NOW()),

-- Kelas 400-499: Bahasa
('401-409', 'Terminologi, Bilingual', 'Divisi 401-409: Terminologi, bilingual', 'terminologi bilingual dwibahasa kamus', 2, 'ikhlas', 1, NOW()),
('410-419', 'Linguistik, Bahasa Indonesia', 'Divisi 410-419: Linguistik, bahasa Indonesia', 'linguistik bahasa indonesia tata bahasa sastra', 2, 'ikhlas', 1, NOW()),
('420-429', 'Bahasa Inggris, Anglo-Saxon', 'Divisi 420-429: Bahasa Inggris, Anglo-Saxon', 'bahasa inggris anglo-saxon english', 2, 'ikhlas', 1, NOW()),
('430-439', 'Bahasa Jerman', 'Divisi 430-439: Bahasa Jerman', 'bahasa jerman deutsch german', 2, 'ikhlas', 1, NOW()),
('440-449', 'Bahasa Perancis', 'Divisi 440-449: Bahasa Perancis', 'bahasa perancis prancis french', 2, 'ikhlas', 1, NOW()),
('450-459', 'Bahasa Italia', 'Divisi 450-459: Bahasa Italia', 'bahasa italia italian', 2, 'ikhlas', 1, NOW()),
('460-469', 'Bahasa Spanyol dan Portugis', 'Divisi 460-469: Bahasa Spanyol dan Portugis', 'bahasa spanyol portugis spanish portuguese', 2, 'ikhlas', 1, NOW()),
('470-479', 'Bahasa Latin', 'Divisi 470-479: Bahasa Latin', 'bahasa latin roman', 2, 'ikhlas', 1, NOW()),
('480-489', 'Bahasa Yunani Kuno', 'Divisi 480-489: Bahasa Yunani Kuno', 'bahasa yunani kuno greek klasik', 2, 'ikhlas', 1, NOW()),
('490-499', 'Bahasa-bahasa Lain', 'Divisi 490-499: Bahasa-bahasa lain', 'bahasa lain timur tengah afrika asia', 2, 'ikhlas', 1, NOW()),
('499.221', 'Bahasa Indonesia (Spesifik)', 'Subdivisi 499.221: Bahasa Indonesia', 'bahasa indonesia melayu nusantara', 3, 'ikhlas', 1, NOW()),

-- Kelas 500-599: Ilmu Murni
('500-509', 'Ilmu Pengetahuan Alam', 'Divisi 501-509: Ilmu pengetahuan alam', 'ilmu pengetahuan alam sains natural', 2, 'ikhlas', 1, NOW()),
('510-519', 'Matematika', 'Divisi 510-519: Matematika', 'matematika aritmetika aljabar geometri kalkulus', 2, 'ikhlas', 1, NOW()),
('520-529', 'Astronomi', 'Divisi 520-529: Astronomi', 'astronomi planet bintang tata surya galaksi', 2, 'ikhlas', 1, NOW()),
('530-539', 'Fisika', 'Divisi 530-539: Fisika', 'fisika mekanika termodinamika optik elektrisitas', 2, 'ikhlas', 1, NOW()),
('540-549', 'Kimia', 'Divisi 540-549: Kimia', 'kimia organik anorganik analitik fisik', 2, 'ikhlas', 1, NOW()),
('550-559', 'Ilmu Bumi', 'Divisi 550-559: Ilmu bumi', 'ilmu bumi geologi meteorologi oceanografi', 2, 'ikhlas', 1, NOW()),
('560-569', 'Paleontologi, Paleozoologi', 'Divisi 560-569: Paleontologi', 'paleontologi fosil dinosaurus purba', 2, 'ikhlas', 1, NOW()),
('570-579', 'Biologi, Ilmu Hayat', 'Divisi 570-579: Biologi, ilmu hayat', 'biologi ilmu hayat sel molekul genetika', 2, 'ikhlas', 1, NOW()),
('580-589', 'Ilmu tentang Tumbuhan', 'Divisi 580-589: Ilmu tentang tumbuhan', 'tumbuhan botani tanaman flora', 2, 'ikhlas', 1, NOW()),
('590-599', 'Ilmu tentang Hewan', 'Divisi 590-599: Ilmu tentang hewan', 'hewan zoologi fauna satwa', 2, 'ikhlas', 1, NOW()),

-- Kelas 600-699: Ilmu Terapan
('601-609', 'Aneka Ragam Teknologi dan Ilmu Terapan', 'Divisi 601-609: Aneka ragam teknologi', 'teknologi ilmu terapan rekayasa inovasi', 2, 'ikhlas', 1, NOW()),
('610-619', 'Ilmu Kedokteran dan Kesehatan', 'Divisi 610-619: Ilmu kedokteran, kesehatan', 'kedokteran kesehatan medis obat farmasi', 2, 'ikhlas', 1, NOW()),
('620-629', 'Ilmu Teknik dan Ilmu yang Berkaitan', 'Divisi 620-629: Ilmu teknik', 'ilmu teknik mesin elektro sipil industri', 2, 'ikhlas', 1, NOW()),
('630-639', 'Pertanian dan Teknologi yang Berkaitan', 'Divisi 630-639: Pertanian', 'pertanian agronomi tanaman pangan perkebunan', 2, 'ikhlas', 1, NOW()),
('640-649', 'Kesejahteraan Rumah Tangga', 'Divisi 640-649: Kesejahteraan rumah tangga', 'kesejahteraan rumah tangga tata boga domestik', 2, 'ikhlas', 1, NOW()),
('650-659', 'Manajemen dan Ilmu yang Berkaitan', 'Divisi 650-659: Manajemen', 'manajemen bisnis organisasi administrasi kantor', 2, 'ikhlas', 1, NOW()),
('660-669', 'Teknologi Kimia dan Ilmu yang Berkaitan', 'Divisi 660-669: Teknologi kimia', 'teknologi kimia industri proses produksi', 2, 'ikhlas', 1, NOW()),
('670-679', 'Pabrik-pabrik, Manufaktur', 'Divisi 670-679: Pabrik, manufaktur', 'pabrik manufaktur produksi fabrikasi', 2, 'ikhlas', 1, NOW()),
('680-689', 'Produksi Khusus', 'Divisi 680-689: Produksi khusus', 'produksi khusus spesialis kerajinan', 2, 'ikhlas', 1, NOW()),
('690-699', 'Teknik Bangunan', 'Divisi 690-699: Teknik bangunan', 'teknik bangunan konstruksi arsitektur', 2, 'ikhlas', 1, NOW()),

-- Kelas 700-799: Kesenian
('701-709', 'Teori Kesenian', 'Divisi 701-709: Teori kesenian', 'teori kesenian estetika seni', 2, 'ikhlas', 1, NOW()),
('710-719', 'Seni Perkotaan dan Pertamanan', 'Divisi 710-719: Seni perkotaan, pertamanan', 'seni perkotaan pertamanan lansekap taman', 2, 'ikhlas', 1, NOW()),
('720-729', 'Arsitektur', 'Divisi 720-729: Arsitektur', 'arsitektur bangunan desain interior eksterior', 2, 'ikhlas', 1, NOW()),
('730-739', 'Seni Patung dan Seni Plastik', 'Divisi 730-739: Seni patung, seni plastik', 'seni patung plastik keramik pahat', 2, 'ikhlas', 1, NOW()),
('740-749', 'Menggambar dan Seni Dekorasi', 'Divisi 740-749: Menggambar, seni dekorasi', 'menggambar seni dekorasi ilustrasi grafis', 2, 'ikhlas', 1, NOW()),
('750-759', 'Seni Lukis dan Lukisan', 'Divisi 750-759: Seni lukis', 'seni lukis lukisan pelukis cat minyak', 2, 'ikhlas', 1, NOW()),
('760-769', 'Seni Grafika', 'Divisi 760-769: Seni grafika', 'seni grafika cetak sablon litografi', 2, 'ikhlas', 1, NOW()),
('770-779', 'Seni Fotografi dan Foto', 'Divisi 770-779: Seni fotografi', 'seni fotografi foto kamera digital', 2, 'ikhlas', 1, NOW()),
('780-789', 'Seni Musik', 'Divisi 780-789: Seni musik', 'seni musik instrumen orchestra band', 2, 'ikhlas', 1, NOW()),
('790-799', 'Olah Raga dan Seni Pertunjukan', 'Divisi 790-799: Olahraga, seni pertunjukan', 'olahraga seni pertunjukan teater tari film', 2, 'ikhlas', 1, NOW()),

-- Kelas 800-899: Kesusasteraan
('801-809', 'Teori Kesusastraan dan Retorika', 'Divisi 801-809: Teori kesusasteraan', 'teori kesusasteran retorika sastra kritik', 2, 'ikhlas', 1, NOW()),
('810-819', 'Sastra Indonesia', 'Divisi 810-819: Sastra Indonesia', 'sastra indonesia cerpen novel puisi roman', 2, 'ikhlas', 1, NOW()),
('820-829', 'Sastra Inggris', 'Divisi 820-829: Sastra Inggris', 'sastra inggris english literature novel', 2, 'ikhlas', 1, NOW()),
('830-839', 'Sastra Jerman', 'Divisi 830-839: Sastra Jerman', 'sastra jerman german literature', 2, 'ikhlas', 1, NOW()),
('840-849', 'Sastra Perancis', 'Divisi 840-849: Sastra Perancis', 'sastra perancis french literature', 2, 'ikhlas', 1, NOW()),
('850-859', 'Sastra Italia', 'Divisi 850-859: Sastra Italia', 'sastra italia italian literature', 2, 'ikhlas', 1, NOW()),
('860-869', 'Sastra Spanyol dan Portugis', 'Divisi 860-869: Sastra Spanyol dan Portugis', 'sastra spanyol portugis spanish portuguese', 2, 'ikhlas', 1, NOW()),
('870-879', 'Sastra Latin', 'Divisi 870-879: Sastra Latin', 'sastra latin roman classical', 2, 'ikhlas', 1, NOW()),
('880-889', 'Sastra Yunani Kuno', 'Divisi 880-889: Sastra Yunani Kuno', 'sastra yunani kuno greek ancient', 2, 'ikhlas', 1, NOW()),
('890-899', 'Sastra Lain-lain', 'Divisi 890-899: Sastra lain-lain', 'sastra lain asia afrika timur tengah', 2, 'ikhlas', 1, NOW()),
('899.221', 'Sastra Indonesia (Spesifik)', 'Subdivisi 899.221: Sastra Indonesia', 'sastra indonesia fiksi nonfiksi', 3, 'ikhlas', 1, NOW()),

-- Kelas 900-999: Sejarah dan Geografi
('901-909', 'Teori Ilmu Sejarah', 'Divisi 901-909: Teori ilmu sejarah', 'teori sejarah metodologi historiografi', 2, 'ikhlas', 1, NOW()),
('910-919', 'Geografi dan Perjalanan', 'Divisi 910-919: Geografi, perjalanan', 'geografi perjalanan wisata peta atlas', 2, 'ikhlas', 1, NOW()),
('920-929', 'Biografi dan Genealogi', 'Divisi 920-929: Biografi, genealogi', 'biografi riwayat hidup tokoh sejarah', 2, 'ikhlas', 1, NOW()),
('930-939', 'Sejarah Dunia Kuno', 'Divisi 930-939: Sejarah dunia kuno', 'sejarah kuno mesir romawi yunani babylonia', 2, 'ikhlas', 1, NOW()),
('940-949', 'Sejarah Umum Eropa', 'Divisi 940-949: Sejarah umum Eropa', 'sejarah eropa barat timur tengah abad pertengahan', 2, 'ikhlas', 1, NOW()),
('950-959', 'Sejarah Umum Asia', 'Divisi 950-959: Sejarah umum Asia', 'sejarah asia cina jepang india tenggara', 2, 'ikhlas', 1, NOW()),
('960-969', 'Sejarah Umum Afrika', 'Divisi 960-969: Sejarah umum Afrika', 'sejarah afrika utara selatan timur', 2, 'ikhlas', 1, NOW()),
('970-979', 'Sejarah Umum Amerika Utara', 'Divisi 970-979: Sejarah umum Amerika Utara', 'sejarah amerika utara kanada amerika serikat', 2, 'ikhlas', 1, NOW()),
('980-989', 'Sejarah Umum Amerika Selatan', 'Divisi 980-989: Sejarah umum Amerika Selatan', 'sejarah amerika selatan latin amerika', 2, 'ikhlas', 1, NOW()),
('990-999', 'Sejarah Umum Bagian Dunia Lainnya', 'Divisi 990-999: Sejarah umum lainnya', 'sejarah lainnya oseania antartika', 2, 'ikhlas', 1, NOW()),
('959.8', 'Sejarah Indonesia', 'Subdivisi 959.8: Sejarah Indonesia', 'sejarah indonesia nasional kemerdekaan', 3, 'ikhlas', 1, NOW()),
('912.598', 'Peta Indonesia', 'Subdivisi 912.598: Peta Indonesia', 'peta indonesia atlas geografi', 3, 'ikhlas', 1, NOW()),
('915.98', 'Geografi dan Perjalanan Wisata Indonesia', 'Subdivisi 915.98: Geografi Indonesia', 'geografi indonesia wisata perjalanan pulau', 3, 'ikhlas', 1, NOW())
ON DUPLICATE KEY UPDATE `subject` = VALUES(`subject`), `description` = VALUES(`description`);

-- ============================================================
-- Sumber 3: Data dari catalogs (group by DeweyNo)
-- Ambil DDC yang valid (mulai angka 3 digit) + subject/title
-- ============================================================

INSERT INTO `ddc_reference` (`ddc_code`, `subject`, `description`, `keywords`, `ddc_level`, `source`, `active`, `CreateDate`)
SELECT 
  sub.DeweyNo as ddc_code,
  sub.subject as subject,
  sub.subject as description,
  sub.subject as keywords,
  CASE 
    WHEN sub.DeweyNo REGEXP '^[0-9]{3}$' THEN 2
    ELSE 3
  END as ddc_level,
  'catalog' as source,
  1 as active,
  NOW() as CreateDate
FROM (
  SELECT 
    c.DeweyNo,
    MAX(COALESCE(NULLIF(c.Subject, ''), LEFT(c.Title, 255))) as subject
  FROM catalogs c
  WHERE c.DeweyNo REGEXP '^[0-9]{3}(\\.[0-9]+)?(\\s[0-9]+)*$'
    AND c.DeweyNo != ''
    AND c.Title IS NOT NULL AND c.Title != ''
  GROUP BY c.DeweyNo
) sub
ON DUPLICATE KEY UPDATE
  `subject` = VALUES(`subject`),
  `description` = VALUES(`description`);
