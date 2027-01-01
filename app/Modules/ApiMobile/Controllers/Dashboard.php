<?php

namespace ApiMobile\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Dashboard extends ResourceController
{
    use ResponseTrait;

    public function index()
    {
        $db = db_connect();
        date_default_timezone_set('Asia/Jakarta');
        $today = date('Y-m-d');
        $branchId = $this->request->user->branch_id ?? 0;

        // Hitung total eksemplar/item buku yang dipinjam pada hari terkait
        // (menghitung jumlah data buku yang dipinjam, bukan jumlah transaksi header)
        $loanTodayCount = (int) ($db->table('collectionloanitems cli')
            ->groupStart()
                ->where('DATE(cli.LoanDate)', $today)
                ->orWhere('DATE(cli.CreateDate)', $today)
            ->groupEnd()
            ->countAllResults());

        $loanTodaySum = (int) ($db->table('collectionloans')
            ->select('COALESCE(SUM(CollectionCount), 0) as total')
            ->where('DATE(CreateDate)', $today)
            ->get()->getRow()->total ?? 0);

        $loanToday = max($loanTodayCount, $loanTodaySum);

        // Hitung total eksemplar/item buku yang dikembalikan pada hari terkait
        // (menghitung seluruh item buku yang dikembalikan, bukan jumlah transaksi pengembalian)
        $returnToday = (int) ($db->table('collectionloanitems')
            ->where('DATE(ActualReturn)', $today)
            ->countAllResults());

        $activeLoans = $db->table('collectionloanitems')
            ->select('COUNT(*) as total')
            ->where('LoanStatus', 'Loan')
            ->get()->getRow()->total ?? 0;

        $overdueToday = $db->table('collectionloanitems')
            ->select('COUNT(*) as total')
            ->where('LoanStatus', 'Loan')
            ->where('DueDate < NOW()', null, false)
            ->get()->getRow()->total ?? 0;

        $dueToday = $db->table('collectionloanitems cli')
            ->select('COUNT(*) as total')
            ->join('collections col', 'col.ID = cli.Collection_id')
            ->where('cli.LoanStatus', 'Loan')
            ->where('DATE(cli.DueDate)', $today)
            ->get()->getRow()->total ?? 0;

        // Peminjaman terbaru langsung dari collectionloanitems agar setiap eksemplar
        // yang dipinjam langsung muncul dan terurut secara realtime (ID DESC).
        $recentLoans = $db->table('collectionloanitems cli')
            ->select("
                cli.ID, cli.LoanDate, cli.CreateDate,
                col.NomorBarcode, col.CallNumber,
                cat.Title, cat.Author,
                m.MemberNo, m.Fullname as member_name
            ")
            ->join('collections col', 'col.ID = cli.Collection_id')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->join('members m', 'm.ID = cli.member_id', 'left')
            ->where('cli.LoanStatus', 'Loan')
            ->orderBy('cli.ID', 'DESC')
            ->limit(20)
            ->get()->getResultArray();

        // Pastikan kompatibel dengan model RecentLoan (punya elemen items dan format tanggal valid)
        foreach ($recentLoans as &$loanItem) {
            $loanItem['items'] = [
                [
                    'ID'           => $loanItem['ID'],
                    'NomorBarcode' => $loanItem['NomorBarcode'],
                    'Title'        => $loanItem['Title'],
                ]
            ];
            // Pastikan CreateDate terisi untuk parser waktu di client
            if (empty($loanItem['CreateDate'])) {
                $loanItem['CreateDate'] = $loanItem['LoanDate'];
            }
        }
        unset($loanItem);

        // Pengembalian terbaru: urutkan berdasarkan ActualReturn DESC lalu ID DESC
        $recentReturns = $db->table('collectionloanitems cli')
            ->select("
                cli.ID, cli.ActualReturn, cli.LateDays,
                col.NomorBarcode, col.CallNumber,
                cat.Title, cat.Author,
                m.MemberNo, m.Fullname as member_name
            ")
            ->join('collections col', 'col.ID = cli.Collection_id')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->join('members m', 'm.ID = cli.member_id', 'left')
            ->where('cli.LoanStatus', 'Return')
            ->where('cli.ActualReturn IS NOT NULL', null, false)
            ->orderBy('cli.ActualReturn', 'DESC')
            ->orderBy('cli.ID', 'DESC')
            ->limit(15)
            ->get()->getResultArray();

        $libraryNameRow = $db->table('settings')
            ->select('value')
            ->where('class', 'Config\\App')
            ->where('key', 'clientName')
            ->get()->getRow();
        $libraryName = $libraryNameRow->value ?? '';

        if (empty($libraryName)) {
            $libraryName = $this->request->user->branch_name ?? '';
        }
        if (empty($libraryName) && $branchId) {
            $branch = $db->table('branchs')
                ->select('Name')
                ->where('ID', $branchId)
                ->get()->getRow();
            if ($branch) {
                $libraryName = $branch->Name;
            }
        }
        if (empty($libraryName)) {
            $firstBranch = $db->table('branchs')
                ->select('Name')
                ->orderBy('ID', 'ASC')
                ->limit(1)
                ->get()->getRow();
            $libraryName = $firstBranch->Name ?? 'Perpustakaan';
        }

        $logoUrl = null;
        if (file_exists(FCPATH . 'uploads/logo.png')) {
            $logoUrl = base_url('uploads/logo.png');
        } elseif (file_exists(FCPATH . 'uploads/logo.jpg')) {
            $logoUrl = base_url('uploads/logo.jpg');
        }

        return $this->respond([
            'status' => true,
            'data' => [
                'date' => $today,
                'library_name' => $libraryName,
                'logo_url' => $logoUrl,
                'summary' => [
                    'loan_today' => (int)$loanToday,
                    'return_today' => (int)$returnToday,
                    'active_loans' => (int)$activeLoans,
                    'overdue_total' => (int)$overdueToday,
                    'due_today' => (int)$dueToday,
                ],
                'recent_loans' => $recentLoans,
                'recent_returns' => $recentReturns,
            ],
        ]);
    }

    /**
     * Riwayat sirkulasi lengkap (peminjaman + pengembalian) dengan
     * paginasi sederhana untuk halaman "Lihat Semua".
     */
    public function history()
    {
        $db = db_connect();
        $limit = (int)($this->request->getVar('limit') ?? 20);
        if ($limit < 1 || $limit > 100) $limit = 20;
        $offset = (int)($this->request->getVar('offset') ?? 0);
        if ($offset < 0) $offset = 0;
        $type = (string)($this->request->getVar('type') ?? 'all');
        $keyword = trim((string)($this->request->getVar('keyword') ?? ''));

        $namaPerpus = trim((string)($db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? ''));
        if ($namaPerpus === '') $namaPerpus = trim((string)(env('email.fromName') ?: 'Perpustakaan'));
        $npp = trim((string)(
            $db->table('settingparameters')->where('Name', 'NPPPerpustakaan')->get()->getRow()->Value
            ?? $db->table('settingparameters')->where('Name', 'NPP')->get()->getRow()->Value
            ?? '-'
        )) ?: '-';

        if ($type === 'extend' || $type === 'renewal') {
            $extBuilder = $db->table('collectionloanextends cle')
                ->select("
                    cle.ID, cle.CollectionLoan_id as loan_id, cle.DateExtend as extend_date,
                    cle.DueDateExtend as DueDate, cli.LoanDate, cli.LateDays,
                    col.NomorBarcode, col.CallNumber,
                    cat.Title, cat.Author, cat.CoverURL,
                    m.MemberNo, m.Fullname as member_name, m.Phone as member_phone, m.Email as member_email
                ")
                ->join('collectionloanitems cli', 'cli.ID = cle.CollectionLoanItem_id', 'left')
                ->join('collections col', 'col.ID = cle.Collection_id', 'left')
                ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
                ->join('members m', 'm.ID = cle.Member_id', 'left');

            if ($keyword !== '') {
                $extBuilder->groupStart()
                    ->like('cat.Title', $keyword)
                    ->orLike('col.NomorBarcode', $keyword)
                    ->orLike('m.Fullname', $keyword)
                    ->orLike('m.MemberNo', $keyword)
                    ->groupEnd();
            }

            $total = $extBuilder->countAllResults(false);
            $rows = $extBuilder->orderBy('cle.ID', 'DESC')->limit($limit, $offset)->get()->getResultArray();
            foreach ($rows as &$row) {
                $row['tx_type'] = 'extend';
                $row['is_return'] = false;
                $row['is_extend'] = true;
                $row['late_days'] = (int)($row['LateDays'] ?? 0);
                $row['library_name'] = $namaPerpus;
                $row['npp'] = $npp;
            }
            unset($row);

            return $this->respond([
                'status' => true,
                'data' => [
                    'items' => $rows,
                    'total' => (int)$total,
                    'limit' => $limit,
                    'offset' => $offset,
                    'type' => $type,
                    'keyword' => $keyword,
                ],
            ]);
        }

        $builder = $db->table('collectionloanitems cli')
            ->select("
                cli.ID, cli.CollectionLoan_id as loan_id, cli.LoanDate, cli.DueDate, cli.ActualReturn,
                cli.LoanStatus, cli.LateDays,
                col.NomorBarcode, col.CallNumber,
                cat.Title, cat.Author, cat.CoverURL,
                m.MemberNo, m.Fullname as member_name, m.Phone as member_phone, m.Email as member_email
            ")
            ->join('collections col', 'col.ID = cli.Collection_id')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->join('members m', 'm.ID = cli.member_id', 'left');

        if ($type === 'loan') {
            $builder->where('cli.LoanStatus', 'Loan');
        } elseif ($type === 'return') {
            $builder->where('cli.LoanStatus', 'Return');
        }

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('cat.Title', $keyword)
                ->orLike('col.NomorBarcode', $keyword)
                ->orLike('m.Fullname', $keyword)
                ->orLike('m.MemberNo', $keyword)
                ->groupEnd();
        }

        $total = $builder->countAllResults(false);

        if ($type === 'return') {
            $builder->orderBy('cli.ActualReturn', 'DESC')->orderBy('cli.ID', 'DESC');
        } elseif ($type === 'loan') {
            $builder->orderBy('cli.LoanDate', 'DESC')->orderBy('cli.ID', 'DESC');
        } else {
            $builder->orderBy('cli.ID', 'DESC');
        }

        $rows = $builder
            ->limit($limit, $offset)
            ->get()->getResultArray();

        foreach ($rows as &$row) {
            $isRet = ($row['LoanStatus'] ?? '') === 'Return';
            $row['tx_type'] = $isRet ? 'return' : 'loan';
            $row['is_return'] = $isRet;
            $row['is_extend'] = false;
            $row['late_days'] = (int)($row['LateDays'] ?? 0);
            $row['library_name'] = $namaPerpus;
            $row['npp'] = $npp;
        }
        unset($row);

        return $this->respond([
            'status' => true,
            'data' => [
                'items' => $rows,
                'total' => (int)$total,
                'limit' => $limit,
                'offset' => $offset,
                'type' => $type,
                'keyword' => $keyword,
            ],
        ]);
    }

    /**
     * GET api/mobile/dashboard/report?period=today|month
     * Rekap laporan layanan perpustakaan siap kirim ke Pimpinan (WA / PDF).
     */
    public function report()
    {
        $db = db_connect();
        date_default_timezone_set('Asia/Jakarta');

        $period = strtolower(trim((string) ($this->request->getGet('period') ?? 'today')));
        if (!in_array($period, ['today', 'month'], true)) {
            $period = 'today';
        }

        $today = date('Y-m-d');
        $startDate = $period === 'month' ? date('Y-m-01') : $today;
        $endDate = $today;
        $periodLabel = $period === 'month'
            ? 'Bulan ' . date('F Y')
            : 'Hari Ini (' . date('d/m/Y') . ')';

        $visits = (int) $db->table('memberguesses')
            ->where('DATE(CreateDate) >=', $startDate)
            ->where('DATE(CreateDate) <=', $endDate)
            ->countAllResults();

        $loans = (int) $db->table('collectionloanitems')
            ->where('DATE(LoanDate) >=', $startDate)
            ->where('DATE(LoanDate) <=', $endDate)
            ->countAllResults();

        $returns = (int) $db->table('collectionloanitems')
            ->where('DATE(ActualReturn) >=', $startDate)
            ->where('DATE(ActualReturn) <=', $endDate)
            ->countAllResults();

        $overdueActive = (int) $db->table('collectionloanitems')
            ->where('LoanStatus', 'Loan')
            ->where('DueDate < NOW()', null, false)
            ->countAllResults();

        $activeLoans = (int) $db->table('collectionloanitems')
            ->where('LoanStatus', 'Loan')
            ->countAllResults();

        $newMembers = (int) $db->table('members')
            ->where('DATE(CreateDate) >=', $startDate)
            ->where('DATE(CreateDate) <=', $endDate)
            ->countAllResults();

        $newCatalogs = (int) $db->table('catalogs')
            ->where('DATE(CreateDate) >=', $startDate)
            ->where('DATE(CreateDate) <=', $endDate)
            ->countAllResults();

        $newCollections = (int) $db->table('collections')
            ->where('DATE(CreateDate) >=', $startDate)
            ->where('DATE(CreateDate) <=', $endDate)
            ->countAllResults();

        $readOnSpot = 0;
        try {
            $readOnSpot = (int) $db->table('bacaditempat')
                ->where('DATE(CreateDate) >=', $startDate)
                ->where('DATE(CreateDate) <=', $endDate)
                ->countAllResults();
        } catch (\Throwable $e) {
        }

        $finesCollected = 0;
        $finesUnpaid = 0;
        try {
            $paidRow = $db->table('pelanggaran')
                ->select('COALESCE(SUM(JumlahDenda), 0) AS total')
                ->where('DATE(CreateDate) >=', $startDate)
                ->where('DATE(CreateDate) <=', $endDate)
                ->where('Paid', 1)
                ->get()->getRow();
            $finesCollected = (int) ($paidRow->total ?? 0);

            $unpaidRow = $db->table('pelanggaran')
                ->select('COALESCE(SUM(JumlahDenda), 0) AS total')
                ->where('DATE(CreateDate) >=', $startDate)
                ->where('DATE(CreateDate) <=', $endDate)
                ->where('(Paid = 0 OR Paid IS NULL)', null, false)
                ->get()->getRow();
            $finesUnpaid = (int) ($unpaidRow->total ?? 0);
        } catch (\Throwable $e) {
        }

        $bookingPending = 0;
        try {
            $bookingPending = (int) $db->table('bookinglogs')
                ->whereIn('bookingStatus', ['Proses', 'Siap diambil'])
                ->countAllResults();
        } catch (\Throwable $e) {
        }

        $topBooks = $db->table('collectionloanitems cli')
            ->select('cat.Title AS title, cat.Author AS author, COUNT(*) AS total')
            ->join('collections col', 'col.ID = cli.Collection_id', 'left')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->where('DATE(cli.LoanDate) >=', $startDate)
            ->where('DATE(cli.LoanDate) <=', $endDate)
            ->groupBy('cat.ID')
            ->orderBy('total', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        $libraryNameRow = $db->table('settings')
            ->select('value')
            ->where('class', 'Config\\App')
            ->where('key', 'clientName')
            ->get()->getRow();
        $libraryName = $libraryNameRow->value ?? '';
        if (empty($libraryName)) {
            $branchRow = $db->table('branchs')->select('Name')->orderBy('ID', 'ASC')->limit(1)->get()->getRow();
            $libraryName = $branchRow->Name ?? 'Perpustakaan';
        }

        $officerName = $this->request->user->fullname ?? ($this->request->user->username ?? 'Petugas');

        $waLines = [
            "*LAPORAN LAYANAN PERPUSTAKAAN*",
            "Perpustakaan: *{$libraryName}*",
            "Periode: {$periodLabel}",
            "",
            "• Kunjungan Buku Tamu: {$visits} orang",
            "• Peminjaman Baru: {$loans} eksemplar",
            "• Pengembalian: {$returns} eksemplar",
            "• Baca di Tempat: {$readOnSpot} eksemplar",
            "• Anggota Baru: {$newMembers} orang",
            "• Pengolahan Katalog: {$newCatalogs} judul ({$newCollections} eks)",
            "• Pinjaman Aktif: {$activeLoans} eks (Terlambat: {$overdueActive})",
            "• Pesanan Buku Menunggu: {$bookingPending}",
            "• Denda Lunas: Rp " . number_format($finesCollected, 0, ',', '.'),
            "• Denda Tertunggak: Rp " . number_format($finesUnpaid, 0, ',', '.'),
            "",
            "Dilaporkan oleh: {$officerName}",
            "Waktu cetak: " . date('d/m/Y H:i') . " WITA",
        ];

        return $this->respond([
            'status' => true,
            'data' => [
                'period' => $period,
                'period_label' => $periodLabel,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'library_name' => $libraryName,
                'officer_name' => $officerName,
                'generated_at' => date('Y-m-d H:i:s'),
                'metrics' => [
                    'visits' => $visits,
                    'loans' => $loans,
                    'returns' => $returns,
                    'read_on_spot' => $readOnSpot,
                    'active_loans' => $activeLoans,
                    'overdue_active' => $overdueActive,
                    'new_members' => $newMembers,
                    'new_catalogs' => $newCatalogs,
                    'new_collections' => $newCollections,
                    'fines_collected' => $finesCollected,
                    'fines_unpaid' => $finesUnpaid,
                    'booking_pending' => $bookingPending,
                ],
                'top_books' => $topBooks,
                'whatsapp_summary' => implode("\n", $waLines),
            ],
        ]);
    }
}
