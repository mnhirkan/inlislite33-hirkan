<?php
namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

class ImportDdcReference extends BaseCommand
{
    protected $group       = 'ddc';
    protected $name        = 'ddc:import';
    protected $description = 'Import data referensi DDC ke tabel ddc_reference dari catalogs, masterkelas, dan CHM TOC.';
    protected $usage       = 'ddc:import [--clear] [--source=catalog,masterkelas,chm]';
    protected $options     = [
        '--clear'   => 'Hapus semua data ddc_reference sebelum import',
        '--source'  => 'Sumber data: catalog,masterkelas,chm (default: all)',
    ];

    public function run(array $params)
    {
        $clear  = in_array('--clear', $params, true);
        $source = null;
        foreach ($params as $p) {
            if (strpos($p, '--source=') === 0) {
                $source = trim(substr($p, 9));
            }
        }

        $db = Database::connect('data');

        CLI::write('=== DDC Reference Import ===', 'green');
        CLI::newLine();

        // 1) Buat tabel jika belum ada
        $this->createTable($db);

        // 2) Clear data jika diminta
        if ($clear) {
            CLI::write('Clearing existing data...', 'yellow');
            $db->query('DELETE FROM ddc_reference');
            $db->query('ALTER TABLE ddc_reference AUTO_INCREMENT = 1');
            CLI::write('Data cleared.', 'green');
            CLI::newLine();
        }

        // 3) Import dari masing-masing sumber
        $sources = $source ? explode(',', $source) : ['masterkelas', 'chm', 'catalog'];
        $totalImported = 0;

        foreach ($sources as $src) {
            $src = trim($src);
            switch ($src) {
                case 'masterkelas':
                    $totalImported += $this->importMasterKelas($db);
                    break;
                case 'chm':
                    $totalImported += $this->importChmToc($db);
                    break;
                case 'catalog':
                    $totalImported += $this->importCatalog($db);
                    break;
                default:
                    CLI::error("Sumber tidak dikenal: {$src}");
            }
        }

        // 4) Tampilkan ringkasan
        $count = $db->query('SELECT COUNT(*) as cnt FROM ddc_reference')->getRow()->cnt;
        $byLevel = $db->query('SELECT ddc_level, COUNT(*) as cnt FROM ddc_reference GROUP BY ddc_level')->getResult();
        $bySource = $db->query('SELECT source, COUNT(*) as cnt FROM ddc_reference GROUP BY source ORDER BY source')->getResult();

        CLI::newLine();
        CLI::write('=== Ringkasan ===', 'green');
        CLI::write('Total baris: ' . number_format($count));
        CLI::write('Baris diimport: ' . number_format($totalImported));
        CLI::newLine();

        CLI::write('Berdasarkan level:');
        foreach ($byLevel as $row) {
            $levelName = match($row->ddc_level) { 1 => 'Kelas', 2 => 'Divisi', 3 => 'Subdivisi', default => 'Unknown' };
            CLI::write("  {$levelName}: {$row->cnt}");
        }

        CLI::write('Berdasarkan sumber:');
        foreach ($bySource as $row) {
            CLI::write("  {$row->source}: {$row->cnt}");
        }

        CLI::newLine();
        CLI::write('Import selesai!', 'green');
    }

    private function createTable($db): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS `ddc_reference` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `ddc_code` varchar(50) NOT NULL,
            `subject` varchar(255) NOT NULL,
            `description` text DEFAULT NULL,
            `keywords` text DEFAULT NULL,
            `ddc_level` tinyint(4) DEFAULT 3,
            `source` varchar(50) DEFAULT 'ikhlas',
            `active` int(11) DEFAULT 1,
            `CreateDate` datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_source_ddc` (`source`,`ddc_code`),
            KEY `idx_ddc_code` (`ddc_code`),
            FULLTEXT KEY `idx_keywords` (`subject`,`keywords`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8";

        try {
            $db->query($sql);
            CLI::write('  Tabel ddc_reference siap.', 'green');
        } catch (\Throwable $e) {
            // Table might already exist
            CLI::write('  Tabel sudah ada atau error: ' . $e->getMessage(), 'yellow');
        }
    }

    private function importMasterKelas($db): int
    {
        CLI::write('Importing from master_kelas_besar...', 'cyan');

        $rows = $db->table('master_kelas_besar')
            ->select('kdKelas, namakelas')
            ->where('active', 1)
            ->get()->getResult();

        $count = 0;
        foreach ($rows as $row) {
            $ddcCode = $row->kdKelas;
            $subject = $row->namakelas;

            $exists = $db->table('ddc_reference')
                ->where('ddc_code', $ddcCode)
                ->where('source', 'masterkelas')
                ->countAllResults();

            if (!$exists) {
                $db->table('ddc_reference')->insert([
                    'ddc_code'    => $ddcCode,
                    'subject'     => $subject,
                    'description' => $subject,
                    'keywords'    => $subject,
                    'ddc_level'   => 1,
                    'source'      => 'masterkelas',
                    'active'      => 1,
                    'CreateDate'  => date('Y-m-d H:i:s'),
                ]);
                $count++;
            }
        }

        CLI::write("  Imported: {$count} kelas utama", 'green');
        return $count;
    }

    private function importChmToc($db): int
    {
        CLI::write('Importing from CHM TOC (IKHLAS 2022)...', 'cyan');

        // Data extracted from CHM file names
        $chmData = [
            // Kelas 000-099
            ['000-009', 'Ilmu Komputer, Pengetahuan, Sistem', 'Ilmu komputer, pengetahuan umum, sistem'],
            ['010-019', 'Bibliografi', 'Bibliografi, katalog, indeks'],
            ['020-029', 'Perpustakaan dan Ilmu Informasi', 'Perpustakaan, ilmu informasi, pengelolaan'],
            ['030-039', 'Ensiklopedi', 'Ensiklopedi, karya referensi umum'],
            ['050-059', 'Terbitan Berseri Umum', 'Terbitan berseri, majalah, jurnal'],
            ['060-069', 'Organisasi Umum dan Museologi', 'Organisasi umum, museologi'],
            ['070-079', 'Jurnalisme dan Media Massa', 'Jurnalisme, media massa, pers'],
            ['080-089', 'Kumpulan Koleksi Umum', 'Kumpulan koleksi umum, antologi'],
            ['090-099', 'Manuskrip, Buku Langka', 'Manuskrip, buku langka, karya langka'],

            // Kelas 100-199
            ['100-109', 'Filsafat', 'Filsafat umum'],
            ['110-119', 'Metafisika', 'Metafisika, ontologi'],
            ['120-129', 'Epistemologi', 'Epistemologi, ilmu pengetahuan'],
            ['130-139', 'Parapsikologi dan Okultisme', 'Parapsikologi, okultisme'],
            ['140-149', 'Filsafat Khusus dan Sistem Doktrin', 'Filsafat khusus, sistem doktrin'],
            ['150-159', 'Psikologi', 'Psikologi, perilaku'],
            ['160-169', 'Logika', 'Logika, penalaran'],
            ['170-179', 'Etika dan Filsafat Moral', 'Etika, filsafat moral'],
            ['180-189', 'Filsafat Kuno', 'Filsafat kuno, Yunani, Romawi'],
            ['190-199', 'Filsafat Modern', 'Filsafat modern, kontemporer'],

            // Kelas 200-299
            ['200-209', 'Mitologi Keagamaan', 'Mitologi keagamaan'],
            ['210-219', 'Filsafat dan Teori Agama', 'Filsafat dan teori agama'],
            ['220-229', 'Alkitab', 'Alkitab, kitab suci'],
            ['230-239', 'Teologi Kristen', 'Teologi Kristen'],
            ['240-249', 'Moral Kristen dan Teologi Kebaktian', 'Moral Kristen, teologi kebaktian'],
            ['250-259', 'Gereja Lokal dan Orde Keagamaan', 'Gereja lokal, orde keagamaan'],
            ['260-269', 'Teologi Sosial Kristen', 'Teologi sosial Kristen'],
            ['270-279', 'Sejarah Kristianitas', 'Sejarah Kristianitas'],
            ['280-289', 'Denominasi dan Sekte Kristen', 'Denominasi dan sekte Kristen'],
            ['290-299', 'Agama Selain Kristen', 'Agama selain Kristen'],
            ['297', 'Islam', 'Islam, ajaran Islam'],

            // Kelas 300-399
            ['301-309', 'Sosiologi dan Antropologi', 'Sosiologi, antropologi'],
            ['310-319', 'Statistik Umum', 'Statistik umum'],
            ['320-329', 'Ilmu Politik dan Pemerintahan', 'Ilmu politik, pemerintahan'],
            ['330-339', 'Ilmu Ekonomi', 'Ilmu ekonomi'],
            ['340-349', 'Ilmu Hukum', 'Ilmu hukum'],
            ['350-359', 'Administrasi Negara, Ilmu Kemiliteran', 'Administrasi negara, ilmu kemiliteran'],
            ['360-369', 'Permasalahan dan Layanan Sosial', 'Permasalahan dan layanan sosial'],
            ['370-379', 'Pendidikan', 'Pendidikan'],
            ['380-389', 'Perdagangan, Komunikasi, Transportasi', 'Perdagangan, komunikasi, transportasi'],
            ['390-399', 'Adat Istiadat, Etiket, Folklor', 'Adat istiadat, etiket, folklor'],

            // Kelas 400-499
            ['401-409', 'Terminologi, Bilingual', 'Terminologi, bilingual'],
            ['410-419', 'Linguistik, Bahasa Indonesia', 'Linguistik, bahasa Indonesia'],
            ['420-429', 'Bahasa Inggris, Anglo-Saxon', 'Bahasa Inggris, Anglo-Saxon'],
            ['430-439', 'Bahasa Jerman', 'Bahasa Jerman'],
            ['440-449', 'Bahasa Perancis', 'Bahasa Perancis'],
            ['450-459', 'Bahasa Italia', 'Bahasa Italia'],
            ['460-469', 'Bahasa Spanyol dan Portugis', 'Bahasa Spanyol dan Portugis'],
            ['470-479', 'Bahasa Latin', 'Bahasa Latin'],
            ['480-489', 'Bahasa Yunani Kuno', 'Bahasa Yunani Kuno'],
            ['490-499', 'Bahasa-bahasa Lain', 'Bahasa-bahasa lain'],
            ['499.221', 'Bahasa Indonesia (Spesifik)', 'Bahasa Indonesia'],

            // Kelas 500-599
            ['500-509', 'Ilmu Pengetahuan Alam', 'Ilmu pengetahuan alam'],
            ['510-519', 'Matematika', 'Matematika'],
            ['520-529', 'Astronomi', 'Astronomi'],
            ['530-539', 'Fisika', 'Fisika'],
            ['540-549', 'Kimia', 'Kimia'],
            ['550-559', 'Ilmu Bumi', 'Ilmu bumi'],
            ['560-569', 'Paleontologi, Paleozoologi', 'Paleontologi, fosil'],
            ['570-579', 'Biologi, Ilmu Hayat', 'Biologi, ilmu hayat'],
            ['580-589', 'Ilmu tentang Tumbuhan', 'Ilmu tentang tumbuhan'],
            ['590-599', 'Ilmu tentang Hewan', 'Ilmu tentang hewan'],

            // Kelas 600-699
            ['601-609', 'Aneka Ragam Teknologi dan Ilmu Terapan', 'Aneka ragam teknologi'],
            ['610-619', 'Ilmu Kedokteran dan Kesehatan', 'Ilmu kedokteran, kesehatan'],
            ['620-629', 'Ilmu Teknik dan Ilmu yang Berkaitan', 'Ilmu teknik'],
            ['630-639', 'Pertanian dan Teknologi yang Berkaitan', 'Pertanian'],
            ['640-649', 'Kesejahteraan Rumah Tangga', 'Kesejahteraan rumah tangga'],
            ['650-659', 'Manajemen dan Ilmu yang Berkaitan', 'Manajemen'],
            ['660-669', 'Teknologi Kimia dan Ilmu yang Berkaitan', 'Teknologi kimia'],
            ['670-679', 'Pabrik-pabrik, Manufaktur', 'Pabrik, manufaktur'],
            ['680-689', 'Produksi Khusus', 'Produksi khusus'],
            ['690-699', 'Teknik Bangunan', 'Teknik bangunan'],

            // Kelas 700-799
            ['701-709', 'Teori Kesenian', 'Teori kesenian'],
            ['710-719', 'Seni Perkotaan dan Pertamanan', 'Seni perkotaan, pertamanan'],
            ['720-729', 'Arsitektur', 'Arsitektur'],
            ['730-739', 'Seni Patung dan Seni Plastik', 'Seni patung, seni plastik'],
            ['740-749', 'Menggambar dan Seni Dekorasi', 'Menggambar, seni dekorasi'],
            ['750-759', 'Seni Lukis dan Lukisan', 'Seni lukis'],
            ['760-769', 'Seni Grafika', 'Seni grafika'],
            ['770-779', 'Seni Fotografi dan Foto', 'Seni fotografi'],
            ['780-789', 'Seni Musik', 'Seni musik'],
            ['790-799', 'Olah Raga dan Seni Pertunjukan', 'Olahraga, seni pertunjukan'],

            // Kelas 800-899
            ['801-809', 'Teori Kesusastraan dan Retorika', 'Teori kesusasteraan'],
            ['810-819', 'Sastra Indonesia', 'Sastra Indonesia'],
            ['820-829', 'Sastra Inggris', 'Sastra Inggris'],
            ['830-839', 'Sastra Jerman', 'Sastra Jerman'],
            ['840-849', 'Sastra Perancis', 'Sastra Perancis'],
            ['850-859', 'Sastra Italia', 'Sastra Italia'],
            ['860-869', 'Sastra Spanyol dan Portugis', 'Sastra Spanyol dan Portugis'],
            ['870-879', 'Sastra Latin', 'Sastra Latin'],
            ['880-889', 'Sastra Yunani Kuno', 'Sastra Yunani Kuno'],
            ['890-899', 'Sastra Lain-lain', 'Sastra lain-lain'],
            ['899.221', 'Sastra Indonesia (Spesifik)', 'Sastra Indonesia'],

            // Kelas 900-999
            ['901-909', 'Teori Ilmu Sejarah', 'Teori ilmu sejarah'],
            ['910-919', 'Geografi dan Perjalanan', 'Geografi, perjalanan'],
            ['920-929', 'Biografi dan Genealogi', 'Biografi, genealogi'],
            ['930-939', 'Sejarah Dunia Kuno', 'Sejarah dunia kuno'],
            ['940-949', 'Sejarah Umum Eropa', 'Sejarah umum Eropa'],
            ['950-959', 'Sejarah Umum Asia', 'Sejarah umum Asia'],
            ['960-969', 'Sejarah Umum Afrika', 'Sejarah umum Afrika'],
            ['970-979', 'Sejarah Umum Amerika Utara', 'Sejarah umum Amerika Utara'],
            ['980-989', 'Sejarah Umum Amerika Selatan', 'Sejarah umum Amerika Selatan'],
            ['990-999', 'Sejarah Umum Bagian Dunia Lainnya', 'Sejarah umum lainnya'],
            ['959.8', 'Sejarah Indonesia', 'Sejarah Indonesia'],
            ['912.598', 'Peta Indonesia', 'Peta Indonesia'],
            ['915.98', 'Geografi dan Perjalanan Wisata Indonesia', 'Geografi Indonesia'],
        ];

        $count = 0;
        foreach ($chmData as [$ddcCode, $subject, $description]) {
            $exists = $db->table('ddc_reference')
                ->where('ddc_code', $ddcCode)
                ->where('source', 'chm')
                ->countAllResults();

            if (!$exists) {
                $db->table('ddc_reference')->insert([
                    'ddc_code'    => $ddcCode,
                    'subject'     => $subject,
                    'description' => $description,
                    'keywords'    => $description,
                    'ddc_level'   => (strlen($ddcCode) <= 3 && strpos($ddcCode, '-') === false) ? 2 : 3,
                    'source'      => 'chm',
                    'active'      => 1,
                    'CreateDate'  => date('Y-m-d H:i:s'),
                ]);
                $count++;
            }
        }

        CLI::write("  Imported: {$count} divisi/subdivisi dari CHM", 'green');
        return $count;
    }

    private function importCatalog($db): int
    {
        CLI::write('Importing from catalogs (this may take a while)...', 'cyan');

        // Import DDC codes from catalogs, grouped by DeweyNo
        $sql = "INSERT INTO ddc_reference (ddc_code, subject, description, keywords, ddc_level, source, active, CreateDate)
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
                    subject = VALUES(subject),
                    description = VALUES(description),
                    keywords = VALUES(keywords)";

        try {
            $result = $db->query($sql);
            $count = $db->affectedRows();
        } catch (\Throwable $e) {
            CLI::error("Error importing catalog: " . $e->getMessage());
            return 0;
        }

        // Also try a simpler approach - get count of unique DDC codes
        $uniqueCount = $db->query("SELECT COUNT(DISTINCT DeweyNo) as cnt FROM catalogs WHERE DeweyNo REGEXP '^[0-9]{3}' AND DeweyNo != '' AND Title IS NOT NULL")->getRow()->cnt;

        CLI::write("  Imported from catalog: ~{$uniqueCount} unique DDC codes", 'green');
        return $count;
    }
}
