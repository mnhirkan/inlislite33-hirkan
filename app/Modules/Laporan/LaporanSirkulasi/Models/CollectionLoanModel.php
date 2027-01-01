<?php

namespace LaporanSirkulasi\Models;

class CollectionLoanModel extends \App\Models\BaseModel
{
    protected $DBGroup          = 'data';
    protected $table            = '';
    protected $returnType       = 'object';
    protected $allowedFields    = [];

    /**
     * Shared base query for laporan sirkulasi (peminjaman table).
     * Used by preview, export, and exportPdf.
     */
    public function getFilteredQuery(array $filters = [])
    {
        $startDate    = $filters['start_date']    ?? null;
        $endDate      = $filters['end_date']      ?? null;
        $loanStatus   = $filters['loan_status']   ?? null;
        $petugas      = $filters['petugas']       ?? null;
        $memberName   = $filters['member_name']   ?? null;
        $bookTitle    = $filters['book_title']    ?? null;
        $sourceId     = $filters['source_id']     ?? null;
        $kelasDdc     = $filters['kelas_ddc']     ?? null;
        $genderId     = $filters['gender_id']     ?? null;

        $db = \Config\Database::connect();
        $builder = $db->table('collectionloanitems cli');
        $builder->select('
            cli.ID,
            m.Fullname as nama_anggota,
            m.MemberNo,
            IFNULL(jk.Name, \'-\') as jenis_kelamin,
            col.NomorBarcode,
            cat.Title as judul_buku,
            IFNULL(NULLIF(TRIM(cat.DeweyNo), \'\'), \'-\') as kelas_ddc,
            cli.LoanDate as tanggal_peminjaman,
            cli.DueDate as tanggal_jatuh_tempo,
            cli.ActualReturn as tanggal_pengembalian,
            u_loan.first_name as petugas_peminjaman,
            u_return.first_name as petugas_pengembalian,
            cli.LoanStatus as status_peminjaman,
            CASE WHEN cle.CollectionLoanItem_id IS NOT NULL THEN \'Diperpanjang\' ELSE \'\' END as status_perpanjangan,
            cs.Name as sumber_koleksi,
            CASE
                WHEN cli.LoanStatus = \'Loan\' AND cli.DueDate < CURDATE() THEN \'Jatuh Tempo\'
                WHEN cli.LoanStatus = \'Loan\' THEN \'Dipinjam\'
                WHEN cli.LoanStatus = \'Return\' THEN \'Dikembalikan\'
                ELSE cli.LoanStatus
            END as status_display,
            IF(cli.DueDate IS NOT NULL AND IFNULL(DATE(cli.ActualReturn), CURDATE()) > DATE(cli.DueDate), DATEDIFF(IFNULL(DATE(cli.ActualReturn), CURDATE()), DATE(cli.DueDate)), 0) as hari_terlambat
        ', false);
        $builder->join('members m', 'm.ID = cli.member_id', 'left');
        $builder->join('jenis_kelamin jk', 'jk.ID = m.Sex_id', 'left');
        $builder->join('collections col', 'col.ID = cli.Collection_id', 'left');
        $builder->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left');
        $builder->join('users u_loan', 'u_loan.id = cli.CreateBy', 'left');
        $builder->join('users u_return', 'u_return.id = cli.UpdateBy', 'left');
        $builder->join('collectionloanextends cle', 'cle.CollectionLoanItem_id = cli.ID AND cle.active = 1', 'left');
        $builder->join('collectionsources cs', 'cs.ID = col.Source_id', 'left');

        // Filter date
        if ($startDate && $endDate) {
            $builder->where('DATE(cli.LoanDate) >=', $startDate);
            $builder->where('DATE(cli.LoanDate) <=', $endDate);
        }

        // Filter loan status
        if ($loanStatus !== null && $loanStatus !== '') {
            if ($loanStatus === 'Extended') {
                // DIPERPANJANG: items that have been extended (have record in collectionloanextends)
                $builder->where('cle.CollectionLoanItem_id IS NOT NULL');
            } elseif ($loanStatus === 'overdue') {
                // JATUH TEMPO: still loaned and past due date
                $builder->where('cli.LoanStatus', 'Loan');
                $builder->where('cli.DueDate <', date('Y-m-d'));
            } else {
                $builder->where('cli.LoanStatus', $loanStatus);
            }
        }

        // Filter petugas peminjaman (CreateBy)
        if ($petugas !== null && $petugas !== '') {
            $builder->where('cli.CreateBy', $petugas);
        }

        // Filter nama anggota
        if ($memberName !== null && $memberName !== '') {
            $builder->like('m.Fullname', $memberName);
        }

        // Filter judul buku
        if ($bookTitle !== null && $bookTitle !== '') {
            $builder->like('cat.Title', $bookTitle);
        }

        // Filter sumber koleksi
        if ($sourceId !== null && $sourceId !== '') {
            $builder->where('col.Source_id', $sourceId);
        }

        // Filter Kelas DDC (000, 100, ..., 900)
        if ($kelasDdc !== null && $kelasDdc !== '') {
            $firstDigit = substr(trim((string) $kelasDdc), 0, 1);
            $builder->where('LEFT(TRIM(cat.DeweyNo), 1) =', $firstDigit);
        }

        // Filter Jenis Kelamin Anggota
        if ($genderId !== null && $genderId !== '') {
            $builder->where('m.Sex_id', $genderId);
        }

        $builder->orderBy('cli.LoanDate', 'DESC');

        return $builder;
    }

    /**
     * Query ringkasan (agregat) per kelompok.
     * $groupBy: 'anggota' | 'judul_buku' | 'tanggal' | 'jenis_anggota' | 'ruang' | 'kelas_ddc' | 'jenis_kelamin'
     */
    public function getSummaryQuery(array $filters = [], string $groupBy = 'anggota')
    {
        $startDate    = $filters['start_date']    ?? null;
        $endDate      = $filters['end_date']      ?? null;
        $loanStatus   = $filters['loan_status']   ?? null;
        $petugas      = $filters['petugas']       ?? null;
        $memberName   = $filters['member_name']   ?? null;
        $bookTitle    = $filters['book_title']    ?? null;
        $sourceId     = $filters['source_id']     ?? null;
        $kelasDdc     = $filters['kelas_ddc']     ?? null;
        $genderId     = $filters['gender_id']     ?? null;

        $db = \Config\Database::connect();
        $builder = $db->table('collectionloanitems cli');
        $builder->join('members m', 'm.ID = cli.member_id', 'left');
        $builder->join('jenis_kelamin jk', 'jk.ID = m.Sex_id', 'left');
        $builder->join('collections col', 'col.ID = cli.Collection_id', 'left');
        $builder->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left');
        $builder->join('collectionloanextends cle', 'cle.CollectionLoanItem_id = cli.ID AND cle.active = 1', 'left');
        $builder->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left');
        $builder->join('location_library loc', 'loc.ID = col.Location_Library_id', 'left');

        // Pilih kolom kelompok + group by
        switch ($groupBy) {
            case 'jenis_kelamin':
                $builder->select("IFNULL(jk.Name, 'Tanpa Keterangan') as kelompok", false);
                $builder->groupBy('m.Sex_id, jk.Name');
                break;
            case 'judul_buku':
                $builder->select("IFNULL(cat.Title, 'Tanpa Judul') as kelompok", false);
                $builder->groupBy('cat.ID, cat.Title');
                break;
            case 'kelas_ddc':
                $builder->select("CASE LEFT(TRIM(IFNULL(cat.DeweyNo, '')), 1)
                    WHEN '0' THEN '000 - Karya Umum'
                    WHEN '1' THEN '100 - Filsafat & Psikologi'
                    WHEN '2' THEN '200 - Agama'
                    WHEN '3' THEN '300 - Ilmu Sosial'
                    WHEN '4' THEN '400 - Bahasa'
                    WHEN '5' THEN '500 - Ilmu Murni / Sains'
                    WHEN '6' THEN '600 - Teknologi / Ilmu Terapan'
                    WHEN '7' THEN '700 - Seni & Olahraga'
                    WHEN '8' THEN '800 - Sastra'
                    WHEN '9' THEN '900 - Sejarah & Geografi'
                    ELSE 'Tanpa Kelas DDC'
                END as kelompok", false);
                $builder->groupBy("CASE WHEN LEFT(TRIM(IFNULL(cat.DeweyNo, '')), 1) IN ('0','1','2','3','4','5','6','7','8','9') THEN LEFT(TRIM(IFNULL(cat.DeweyNo, '')), 1) ELSE 'other' END");
                break;
            case 'tanggal':
                $builder->select("DATE(cli.LoanDate) as kelompok", false);
                $builder->groupBy('DATE(cli.LoanDate)');
                break;
            case 'jenis_anggota':
                $builder->select("IFNULL(ja.jenisanggota, 'Tanpa Jenis') as kelompok", false);
                $builder->groupBy('m.JenisAnggota_id');
                break;
            case 'ruang':
                $builder->select("IFNULL(loc.Name, 'Tanpa Ruang') as kelompok", false);
                $builder->groupBy('col.Location_Library_id');
                break;
            case 'anggota':
            default:
                $builder->select("IFNULL(m.Fullname, 'Tanpa Nama') as kelompok", false);
                $builder->groupBy('m.ID');
                break;
        }

        // Agregat numerik
        $builder->select('COUNT(*) as jumlah_transaksi', false);
        $builder->select('COUNT(DISTINCT col.Catalog_id) as jumlah_judul', false);
        $builder->select('COUNT(DISTINCT cli.Collection_id) as jumlah_buku', false);
        $builder->select("SUM(CASE WHEN cli.LoanStatus = 'Return' OR cli.ActualReturn IS NOT NULL THEN 1 ELSE 0 END) as jumlah_kembali", false);
        $builder->select("SUM(CASE WHEN cli.DueDate IS NOT NULL AND IFNULL(DATE(cli.ActualReturn), CURDATE()) > DATE(cli.DueDate) THEN 1 ELSE 0 END) as jumlah_terlambat", false);
        $builder->select("SUM(CASE WHEN cli.DueDate IS NOT NULL AND IFNULL(DATE(cli.ActualReturn), CURDATE()) > DATE(cli.DueDate) THEN DATEDIFF(IFNULL(DATE(cli.ActualReturn), CURDATE()), DATE(cli.DueDate)) ELSE 0 END) as total_hari_terlambat", false);

        // Filter (sama dengan getFilteredQuery)
        if ($startDate && $endDate) {
            $builder->where('DATE(cli.LoanDate) >=', $startDate);
            $builder->where('DATE(cli.LoanDate) <=', $endDate);
        }
        if ($loanStatus !== null && $loanStatus !== '') {
            if ($loanStatus === 'Extended') {
                $builder->where('cle.CollectionLoanItem_id IS NOT NULL');
            } elseif ($loanStatus === 'overdue') {
                $builder->where('cli.LoanStatus', 'Loan');
                $builder->where('cli.DueDate <', date('Y-m-d'));
            } else {
                $builder->where('cli.LoanStatus', $loanStatus);
            }
        }
        if ($petugas !== null && $petugas !== '') {
            $builder->where('cli.CreateBy', $petugas);
        }
        if ($memberName !== null && $memberName !== '') {
            $builder->like('m.Fullname', $memberName);
        }
        if ($bookTitle !== null && $bookTitle !== '') {
            $builder->like('cat.Title', $bookTitle);
        }
        if ($sourceId !== null && $sourceId !== '') {
            $builder->where('col.Source_id', $sourceId);
        }
        if ($kelasDdc !== null && $kelasDdc !== '') {
            $firstDigit = substr(trim((string) $kelasDdc), 0, 1);
            $builder->where('LEFT(TRIM(cat.DeweyNo), 1) =', $firstDigit);
        }
        if ($genderId !== null && $genderId !== '') {
            $builder->where('m.Sex_id', $genderId);
        }

        $builder->orderBy('jumlah_transaksi', 'DESC');
        return $builder;
    }

    /**
     * Get list of gender options.
     */
    public function getGenderList()
    {
        $db = \Config\Database::connect();
        return $db->table('jenis_kelamin')
            ->select('ID as id, Name')
            ->orderBy('Name', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Get list of users (petugas) who have created loans.
     */
    public function getPetugasList()
    {
        $db = \Config\Database::connect();
        $sql = "SELECT DISTINCT u.id, u.username, u.first_name, u.last_name
                FROM users u
                INNER JOIN collectionloanitems cli ON cli.CreateBy = u.id
                WHERE u.username IS NOT NULL AND u.username != ''
                ORDER BY u.first_name ASC";
        return $db->query($sql)->getResultArray();
    }

    /**
     * Get list of collection sources (sumber koleksi).
     */
    public function getSourceList()
    {
        $db = \Config\Database::connect();
        $sql = "SELECT ID, Code, Name FROM collectionsources WHERE active = 1 ORDER BY Name ASC";
        return $db->query($sql)->getResultArray();
    }

    /**
     * Get most frequently borrowed books.
     */
    public function getKoleksiSeringDipinjam(array $filters = [])
    {
        $startDate = $filters['start_date'] ?? null;
        $endDate   = $filters['end_date']   ?? null;
        $limit     = $filters['limit']      ?? 100;

        $db = \Config\Database::connect();
        $builder = $db->table('collectionloanitems cli');
        $builder->select('
            cat.Title as JudulBuku,
            cat.Author as Pengarang,
            cat.Publisher as Penerbit,
            cat.PublishYear as TahunTerbit,
            cat.PublishLocation as TempatTerbit,
            cat.ISBN as ISBN,
            cat.CallNumber as NoPanggil,
            cat.DeweyNo as NoDDC,
            COUNT(cli.ID) as JumlahPeminjaman
        ', false);
        $builder->join('collections col', 'col.ID = cli.Collection_id', 'inner');
        $builder->join('catalogs cat', 'cat.ID = col.Catalog_id', 'inner');

        if ($startDate && $endDate) {
            $builder->where('DATE(cli.LoanDate) >=', $startDate);
            $builder->where('DATE(cli.LoanDate) <=', $endDate);
        }

        $builder->groupBy('cat.Title, cat.Author, cat.Publisher, cat.PublishYear, cat.PublishLocation, cat.ISBN, cat.CallNumber, cat.DeweyNo');
        $builder->orderBy('JumlahPeminjaman', 'DESC');
        $builder->limit($limit);

        return $builder->get()->getResultArray();
    }

    /**
     * Get members who borrow most frequently.
     */
    public function getAnggotaSeringMeminjam(array $filters = [])
    {
        $startDate = $filters['start_date'] ?? null;
        $endDate   = $filters['end_date']   ?? null;
        $limit     = $filters['limit']      ?? 100;

        $db = \Config\Database::connect();
        $builder = $db->table('collectionloanitems cli');
        $builder->select('
            m.MemberNo as NoAnggota,
            m.Fullname as NamaAnggota,
            m.Address as Alamat,
            m.Phone as Phone,
            m.Email as Email,
            COUNT(cli.ID) as JumlahPeminjaman
        ', false);
        $builder->join('members m', 'm.ID = cli.member_id', 'inner');

        if ($startDate && $endDate) {
            $builder->where('DATE(cli.LoanDate) >=', $startDate);
            $builder->where('DATE(cli.LoanDate) <=', $endDate);
        }

        $builder->groupBy('m.MemberNo, m.Fullname, m.Address, m.Phone, m.Email');
        $builder->orderBy('JumlahPeminjaman', 'DESC');
        $builder->limit($limit);

        return $builder->get()->getResultArray();
    }

    /**
     * Get members who visit the library most frequently (from memberguesses table).
     */
    public function getAnggotaSeringKunjung(array $filters = [])
    {
        $startDate = $filters['start_date'] ?? null;
        $endDate   = $filters['end_date']   ?? null;
        $limit     = $filters['limit']      ?? 100;

        $db = \Config\Database::connect();
        $builder = $db->table('memberguesses mg');
        $builder->select('
            mg.NoAnggota as NoAnggota,
            mg.Nama as NamaAnggota,
            mg.Alamat as Alamat,
            mg.HP as Phone,
            mg.Email as Email,
            COUNT(mg.ID) as JumlahKunjungan
        ', false);

        if ($startDate && $endDate) {
            $builder->where('DATE(mg.CreateDate) >=', $startDate);
            $builder->where('DATE(mg.CreateDate) <=', $endDate);
        }

        $builder->groupBy('mg.NoAnggota, mg.Nama, mg.Alamat, mg.HP, mg.Email');
        $builder->orderBy('JumlahKunjungan', 'DESC');
        $builder->limit($limit);

        return $builder->get()->getResultArray();
    }

    /**
     * Get members who borrow most AND visit most (combined).
     */
    public function getAnggotaAktif(array $filters = [])
    {
        $startDate = $filters['start_date'] ?? null;
        $endDate   = $filters['end_date']   ?? null;
        $limit     = $filters['limit']      ?? 100;

        $db = \Config\Database::connect();

        // Subquery: peminjaman count per member
        $loanQuery = $db->table('collectionloanitems cli');
        $loanQuery->select('cli.member_id, COUNT(cli.ID) as JumlahPeminjaman', false);
        if ($startDate && $endDate) {
            $loanQuery->where('DATE(cli.LoanDate) >=', $startDate);
            $loanQuery->where('DATE(cli.LoanDate) <=', $endDate);
        }
        $loanQuery->groupBy('cli.member_id');
        $loanSubquery = $loanQuery->getCompiledSelect();

        // Subquery: kunjungan count per NoAnggota
        $visitQuery = $db->table('memberguesses mg');
        $visitQuery->select('mg.NoAnggota, COUNT(mg.ID) as JumlahKunjungan', false);
        if ($startDate && $endDate) {
            $visitQuery->where('DATE(mg.CreateDate) >=', $startDate);
            $visitQuery->where('DATE(mg.CreateDate) <=', $endDate);
        }
        $visitQuery->groupBy('mg.NoAnggota');
        $visitSubquery = $visitQuery->getCompiledSelect();

        $builder = $db->table('members m');
        $builder->select('
            m.MemberNo as NoAnggota,
            m.Fullname as NamaAnggota,
            m.Address as Alamat,
            m.Phone as Phone,
            m.Email as Email,
            COALESCE(loan_stats.JumlahPeminjaman, 0) as JumlahPeminjaman,
            COALESCE(visit_stats.JumlahKunjungan, 0) as JumlahKunjungan,
            (COALESCE(loan_stats.JumlahPeminjaman, 0) + COALESCE(visit_stats.JumlahKunjungan, 0)) as TotalAktivitas
        ', false);
        $builder->join("($loanSubquery) as loan_stats", 'loan_stats.member_id = m.ID', 'left');
        $builder->join("($visitSubquery) as visit_stats", 'visit_stats.NoAnggota = m.MemberNo', 'left');
        $builder->where('m.active', 1);
        $builder->orderBy('TotalAktivitas', 'DESC');
        $builder->limit($limit);

        return $builder->get()->getResultArray();
    }
}
