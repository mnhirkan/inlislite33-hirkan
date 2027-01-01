<?php

namespace ApiMobile\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Borrowing extends ResourceController
{
    use ResponseTrait;

    public function validateMember()
    {
        $rules = ['member_no' => 'required'];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $memberNo = $this->request->getVar('member_no');
        $keyword  = trim((string)$this->request->getVar('keyword'));
        $db = db_connect();

        $q = $db->table('members m')
            ->select("
                m.ID, m.MemberNo, m.Fullname, m.Phone, m.Email, m.PhotoUrl,
                m.EndDate, m.LoanReturnLateCount,
                ja.id as jenis_anggota_id, ja.jenisanggota,
                ja.MaxPinjamKoleksi, ja.MaxLoanDays,
                sa.id as status_id
            ")
            ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
            ->join('status_anggota sa', 'sa.id = m.StatusAnggota_id', 'left');

        $search = $keyword !== '' ? $keyword : $memberNo;
        $q->groupStart()
            ->where('m.MemberNo', $search)
            ->orWhere('m.IdentityNo', $search)
            ->orLike('m.Fullname', $search)
            ->groupEnd();

        $member = $q->where('m.IsKeranjang', 0)
            ->orderBy('m.Fullname', 'ASC')
            ->get()->getRowArray();

        if (!$member) {
            return $this->failNotFound('Anggota tidak ditemukan');
        }

        if ((int)$member['status_id'] !== 3) {
            $statusRow = $db->table('status_anggota')->where('id', $member['status_id'])->get()->getRow();
            $statusName = $statusRow->Nama ?? ($member['status_id'] == 1 ? 'Baru' : 'Nonaktif');
            return $this->respond([
                'status'       => false,
                'message'      => "Status anggota masih '$statusName' (belum Aktif).",
                'can_activate' => true,
                'member_id'    => (int)$member['ID'],
                'member_no'    => $member['MemberNo'],
                'fullname'     => $member['Fullname'],
                'status_id'    => (int)$member['status_id'],
                'status_nama'  => $statusName,
            ], 400);
        }

        if ($member['EndDate'] && $member['EndDate'] < date('Y-m-d')) {
            return $this->fail('Masa berlaku anggota sudah habis (' . $member['EndDate'] . ')');
        }

        $activeLoans = $db->table('collectionloanitems')
            ->select('COUNT(*) as total')
            ->where('member_id', $member['ID'])
            ->where('LoanStatus', 'Loan')
            ->get()->getRow()->total ?? 0;

        $maxLoans = (int)$member['MaxPinjamKoleksi'];
        $remaining = max(0, $maxLoans - (int)$activeLoans);

        if ($remaining <= 0) {
            return $this->fail('Kuota peminjaman sudah penuh (' . $activeLoans . '/' . $maxLoans . ')');
        }

        $photoUrl = null;
        if (!empty($member['PhotoUrl'])) {
            $photoUrl = base_url('uploads/member/' . $member['PhotoUrl']);
        }

        $currentLoanItems = $db->table('collectionloanitems cli')
            ->select("
                cli.ID, cli.LoanDate, cli.DueDate, cli.LoanStatus,
                col.NomorBarcode, col.CallNumber,
                cat.Title, cat.Author
            ")
            ->join('collections col', 'col.ID = cli.Collection_id')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->where('cli.member_id', $member['ID'])
            ->where('cli.LoanStatus', 'Loan')
            ->orderBy('cli.DueDate', 'ASC')
            ->get()->getResultArray();

        $overdueCount = 0;
        foreach ($currentLoanItems as &$item) {
            $item['is_overdue'] = ($item['DueDate'] && $item['DueDate'] < date('Y-m-d H:i:s'));
            if ($item['is_overdue']) {
                $overdueCount++;
            }
        }

        return $this->respond([
            'status' => true,
            'data' => [
                'id' => (int)$member['ID'],
                'member_no' => $member['MemberNo'],
                'fullname' => $member['Fullname'],
                'phone' => $member['Phone'],
                'email' => $member['Email'],
                'photo_url' => $photoUrl,
                'member_type' => $member['jenisanggota'],
                'end_date' => $member['EndDate'],
                'current_loans' => (int)$activeLoans,
                'max_loans' => $maxLoans,
                'remaining_loans' => $remaining,
                'loan_days' => (int)$member['MaxLoanDays'],
                'overdue_count' => $overdueCount,
                'current_loan_items' => $currentLoanItems,
            ],
        ]);
    }

    public function searchCollections()
    {
        $rules = [
            'keyword' => 'required',
            'member_id' => 'required|numeric',
        ];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $keyword = trim((string)$this->request->getVar('keyword'));
        if ($keyword === '') {
            return $this->failValidationErrors(['keyword' => 'Kata kunci harus diisi']);
        }
        $db = db_connect();

        $rows = $db->table('collections col')
            ->select("
                col.ID, col.NomorBarcode, col.CallNumber, col.Catalog_id,
                col.Rule_id, col.Status_id,
                cat.Title, cat.Author, cat.Publisher, cat.PublishYear,
                cat.ISBN, cs.Name as status_name
            ")
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->join('collectionstatus cs', 'cs.ID = col.Status_id', 'left')
            ->groupStart()
                ->where('col.NomorBarcode', $keyword)
                ->orWhere('col.NoInduk', $keyword)
                ->orLike('cat.ISBN', $keyword)
                ->orLike('cat.Title', $keyword)
                ->orLike('cat.Author', $keyword)
            ->groupEnd()
            ->where('col.active', 1)
            ->orderBy('cat.Title', 'ASC')
            ->limit(30)
            ->get()->getResultArray();

        $data = array_map(function ($c) {
            $loanable = (int)$c['Rule_id'] === 1 && (int)$c['Status_id'] === 1;
            return [
                'id' => (int)$c['ID'],
                'barcode' => $c['NomorBarcode'],
                'call_number' => $c['CallNumber'],
                'title' => $c['Title'],
                'author' => $c['Author'],
                'publisher' => $c['Publisher'],
                'publish_year' => $c['PublishYear'],
                'isbn' => $c['ISBN'],
                'status_name' => $c['status_name'],
                'loanable' => $loanable,
            ];
        }, $rows);

        return $this->respond([
            'status' => true,
            'data'   => $data,
        ]);
    }

    public function validateCollection()
    {
        $rules = [
            'barcode' => 'permit_empty',
            'keyword' => 'permit_empty',
            'member_id' => 'required|numeric',
        ];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $barcode = trim((string)$this->request->getVar('barcode'));
        $keyword = trim((string)$this->request->getVar('keyword'));
        $memberId = (int)$this->request->getVar('member_id');
        if ($barcode === '' && $keyword === '') {
            return $this->failValidationErrors(['barcode' => 'Barcode/ISBN/kata kunci harus diisi']);
        }
        $search = $barcode !== '' ? $barcode : $keyword;
        $db = db_connect();

        $collection = $db->table('collections col')
            ->select("
                col.ID, col.NomorBarcode, col.CallNumber, col.Catalog_id,
                col.Location_id, col.Status_id, col.Rule_id,
                col.Location_Library_id, col.Branch_id,
                cat.Title, cat.Author, cat.Publisher, cat.PublishYear,
                cat.ISBN,
                cs.Name as status_name
            ")
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->join('collectionstatus cs', 'cs.ID = col.Status_id', 'left')
            ->groupStart()
                ->where('col.NomorBarcode', $search)
                ->orWhere('col.NoInduk', $search)
                ->orLike('cat.ISBN', $search)
                ->orLike('cat.Title', $search)
            ->groupEnd()
            ->where('col.active', 1)
            ->orderBy('col.ID', 'ASC')
            ->get()->getRowArray();

        if (!$collection) {
            return $this->failNotFound('Koleksi "' . $search . '" tidak ditemukan');
        }

        if ((int)$collection['Rule_id'] !== 1) {
            return $this->fail('Koleksi ini tidak bisa dipinjam');
        }

        if ((int)$collection['Status_id'] !== 1) {
            if ((int)$collection['Status_id'] === 5) {
                return $this->fail('Koleksi sedang dipinjam orang lain');
            }
            return $this->fail('Koleksi tidak tersedia (status: ' . $collection['status_name'] . ')');
        }

        $alreadyLoaned = $db->table('collectionloanitems')
            ->where('Collection_id', $collection['ID'])
            ->where('LoanStatus', 'Loan')
            ->countAllResults();

        if ($alreadyLoaned > 0) {
            return $this->fail('Koleksi sedang dalam masa peminjaman');
        }

        return $this->respond([
            'status' => true,
            'data' => [
                'id' => (int)$collection['ID'],
                'barcode' => $collection['NomorBarcode'],
                'call_number' => $collection['CallNumber'],
                'title' => $collection['Title'],
                'author' => $collection['Author'],
                'publisher' => $collection['Publisher'],
                'publish_year' => $collection['PublishYear'],
                'isbn' => $collection['ISBN'],
                'status' => $collection['status_name'],
            ],
        ]);
    }

    public function process()
    {
        $rules = [
            'member_id' => 'required|numeric',
            'collection_ids' => 'required',
            'branch_id' => 'permit_empty|numeric',
        ];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $memberId = (int)$this->request->getVar('member_id');
        $collectionIds = $this->request->getVar('collection_ids');
        $branchId = $this->request->getVar('branch_id')
            ? (int)$this->request->getVar('branch_id')
            : ($this->request->user->branch_id ?? 1);
        $userId = $this->request->user->user_id ?? 1;

        if (is_string($collectionIds)) {
            $collectionIds = json_decode($collectionIds, true);
        }
        if (!is_array($collectionIds) || empty($collectionIds)) {
            return $this->failValidationError('Data koleksi tidak valid');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            // ID peminjaman mengikuti format web INLISLite: YYMMDD + nomor urut harian.
            // Collectionloans.ID bertipe string (bukan auto-increment), sehingga
            // scheme lama (time() % 100000) bisa bentrok dengan nomor web dan
            // membuat urutan "peminjaman terbaru" kacau.
            $todayPrefix = date('ymd');
            $maxRow = $db->query(
                "SELECT MAX(ID) AS max_id FROM collectionloans WHERE ID LIKE ?",
                [$todayPrefix . '%']
            )->getRow();
            $lastNumber = ($maxRow && $maxRow->max_id)
                ? (int) substr((string) $maxRow->max_id, -5)
                : 0;
            $increment = $lastNumber + 1;
            $loanId = $todayPrefix . str_pad($increment, 5, '0', STR_PAD_LEFT);
            // Pengaman: pastikan ID benar-benar belum dipakai.
            while ($db->table('collectionloans')->where('ID', $loanId)->countAllResults() > 0) {
                $increment++;
                $loanId = $todayPrefix . str_pad($increment, 5, '0', STR_PAD_LEFT);
            }

            $loanData = [
                'ID' => $loanId,
                'CollectionCount' => count($collectionIds),
                'Member_id' => $memberId,
                'LocationLibrary_id' => $branchId,
                'Branch_id' => $branchId,
                'CreateBy' => $userId,
                'CreateDate' => date('Y-m-d H:i:s'),
                'CreateTerminal' => $this->request->getIPAddress(),
            ];
            $db->table('collectionloans')->insert($loanData);

            foreach ($collectionIds as $collectionId) {
                $loanDate = date('Y-m-d H:i:s');
                $dueDate = date('Y-m-d H:i:s', strtotime('+7 days'));

                $itemData = [
                    'CollectionLoan_id' => $loanId,
                    'LoanDate' => $loanDate,
                    'DueDate' => $dueDate,
                    'LoanStatus' => 'Loan',
                    'Collection_id' => (int)$collectionId,
                    'member_id' => $memberId,
                    'Branch_id' => $branchId,
                    'CreateBy' => $userId,
                    'CreateDate' => date('Y-m-d H:i:s'),
                ];
                $db->table('collectionloanitems')->insert($itemData);

                $db->table('collections')
                    ->where('ID', (int)$collectionId)
                    ->update(['Status_id' => 5]);
            }

            $db->transCommit();

            // Pengiriman email otomatis bukti peminjaman dinonaktifkan.

            $items = $db->table('collectionloanitems cli')
                ->select('cli.ID, cli.LoanDate, cli.DueDate, col.NomorBarcode, col.CallNumber, cat.Title')
                ->join('collections col', 'col.ID = cli.Collection_id')
                ->join('catalogs cat', 'cat.ID = col.Catalog_id')
                ->where('cli.CollectionLoan_id', $loanId)
                ->get()->getResultArray();

            $memberRow = $db->table('members')->select('MemberNo, Fullname, Phone, Email')->where('ID', $memberId)->get()->getRow();
            $meta = $this->getLibraryMeta($db);

            return $this->respondCreated([
                'status' => true,
                'message' => 'Peminjaman berhasil diproses',
                'data' => [
                    'loan_id' => $loanId,
                    'library_name' => $meta['library_name'],
                    'npp' => $meta['npp'],
                    'verify_url' => site_url('sirkulasi-peminjaman/success?loan_id=' . urlencode((string) $loanId)),
                    'member_no' => $memberRow->MemberNo ?? '',
                    'member_name' => $memberRow->Fullname ?? '',
                    'member_phone' => $memberRow->Phone ?? '',
                    'member_email' => $memberRow->Email ?? '',
                    'total_items' => count($items),
                    'items' => $items,
                ],
            ]);
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->failServerError('Gagal memproses peminjaman: ' . $e->getMessage());
        }
    }

    /**
     * Kirim email bukti/informasi peminjaman ke anggota (HTML, bukan lampiran).
     * Mengembalikan array hasil; tidak melempar exception ke pemanggil.
     */
    private function sendLoanEmail(string $loanId): array
    {
        try {
            $db = db_connect();

            $loan = $db->table('collectionloans as cl')
                ->select('cl.*, m.MemberNo, m.Fullname, m.Email, m.Phone')
                ->join('members as m', 'm.ID = cl.Member_id')
                ->where('cl.ID', $loanId)
                ->get()->getRow();

            if (!$loan) {
                return ['success' => false, 'message' => 'Data peminjaman tidak ditemukan.'];
            }

            $loanItems = $db->table('collectionloanitems as cli')
                ->select('cli.*, col.NomorBarcode, col.CallNumber, cat.Title, cat.Author')
                ->join('collections as col', 'col.ID = cli.Collection_id')
                ->join('catalogs as cat', 'cat.ID = col.Catalog_id')
                ->where('cli.CollectionLoan_id', $loanId)
                ->get()->getResult();

            $emailLib = new \App\Libraries\EmailNotificationLibrary();
            $result   = $emailLib->sendStrukEmail($loan, $loanItems);
            log_message('info', '[ApiMobile] Loan email ' . $loanId . ': ' . ($result['message'] ?? ''));
            return $result;
        } catch (\Throwable $e) {
            log_message('error', '[ApiMobile] Loan email exception: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Kirim email bukti/struk perpanjangan ke anggota.
     */
    private function sendRenewalEmail(object $member, array $items): array
    {
        try {
            if (empty($member->Email)) {
                return ['success' => false, 'message' => 'Email anggota tidak ada.'];
            }
            $emailLib = new \App\Libraries\EmailNotificationLibrary();
            $result   = $emailLib->sendStrukPerpanjanganEmail($member, $items);
            log_message('info', '[ApiMobile] Renewal email to ' . $member->Email . ': ' . ($result['message'] ?? ''));
            return $result;
        } catch (\Throwable $e) {
            log_message('error', '[ApiMobile] Renewal email exception: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function returnCheck()
    {
        $rules = [
            'barcode' => 'permit_empty',
            'keyword' => 'permit_empty',
        ];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $barcode = trim((string)$this->request->getVar('barcode'));
        $keyword = trim((string)$this->request->getVar('keyword'));
        $search  = $barcode !== '' ? $barcode : $keyword;
        if ($search === '') {
            return $this->failValidationErrors(['barcode' => 'Barcode/ISBN/kata kunci harus diisi']);
        }
        $db = db_connect();

        $loanItem = $db->table('collectionloanitems cli')
            ->select("
                cli.ID, cli.LoanDate, cli.DueDate, cli.LoanStatus,
                cli.Collection_id, cli.member_id,
                col.NomorBarcode, col.CallNumber,
                cat.Title, cat.Author, cat.Publisher, cat.PublishYear,
                cli.CollectionLoan_id,
                m.MemberNo, m.Fullname as member_name, m.Phone as member_phone
            ")
            ->join('collections col', 'col.ID = cli.Collection_id')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->join('members m', 'm.ID = cli.member_id', 'left')
            ->groupStart()
                ->where('col.NomorBarcode', $search)
                ->orWhere('col.NoInduk', $search)
                ->orLike('cat.ISBN', $search)
                ->orLike('cat.Title', $search)
            ->groupEnd()
            ->where('cli.LoanStatus', 'Loan')
            ->orderBy('cli.ID', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        if (!$loanItem) {
            return $this->failNotFound('Koleksi tidak ditemukan dalam peminjaman aktif');
        }

        $loanDate = new \DateTime($loanItem['LoanDate']);
        $dueDate = new \DateTime($loanItem['DueDate']);
        $now = new \DateTime();

        $lateDays = 0;
        $isOverdue = false;
        if ($now > $dueDate) {
            $isOverdue = true;
            $diff = $dueDate->diff($now);
            $lateDays = (int)$diff->days;
        }

        $finePerDay = 0;
        $totalFine = 0;
        if ($isOverdue) {
            $memberType = $db->table('members m')
                ->select('ja.DendaType, ja.DendaPerTenor')
                ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id')
                ->where('m.ID', $loanItem['member_id'])
                ->get()->getRow();

            if ($memberType) {
                $finePerDay = (float)$memberType->DendaPerTenor;
                $totalFine = $lateDays * $finePerDay;
            }
        }

        return $this->respond([
            'status' => true,
            'data' => [
                'loan_item_id' => (int)$loanItem['ID'],
                'collection_id' => (int)$loanItem['Collection_id'],
                'barcode' => $loanItem['NomorBarcode'],
                'call_number' => $loanItem['CallNumber'],
                'title' => $loanItem['Title'],
                'author' => $loanItem['Author'],
                'publisher' => $loanItem['Publisher'],
                'publish_year' => $loanItem['PublishYear'],
                'member_no' => $loanItem['MemberNo'],
                'member_name' => $loanItem['member_name'],
                'member_phone' => $loanItem['member_phone'],
                'loan_date' => $loanItem['LoanDate'],
                'due_date' => $loanItem['DueDate'],
                'is_overdue' => $isOverdue,
                'late_days' => $lateDays,
                'fine_per_day' => $finePerDay,
                'total_fine' => $totalFine,
            ],
        ]);
    }

    public function returnProcess()
    {
        $rules = [
            'item_ids' => 'required',
            'return_date' => 'permit_empty|valid_date',
        ];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $bodyJson = $this->request->getJSON(true);
        if (!is_array($bodyJson)) {
            $bodyJson = [];
        }

        $itemIds = $bodyJson['item_ids'] ?? $this->request->getVar('item_ids');
        $returnDate = ($bodyJson['return_date'] ?? $this->request->getVar('return_date'))
            ?: date('Y-m-d H:i:s');

        $paidRaw = $bodyJson['paid'] ?? $this->request->getVar('paid') ?? 0;
        $isPaid = ($paidRaw === true || $paidRaw === 1 || $paidRaw === '1' || $paidRaw === 'true');
        $violationTypeId = (int) ($bodyJson['violation_type_id'] ?? $this->request->getVar('violation_type_id') ?? 0);
        $fineTypeId = (int) ($bodyJson['fine_type_id'] ?? $this->request->getVar('fine_type_id') ?? 0);
        $extraFine = max(0.0, (float) ($bodyJson['extra_fine'] ?? $this->request->getVar('extra_fine') ?? 0));
        $customStatusId = (int) ($bodyJson['collection_status_id'] ?? $this->request->getVar('collection_status_id') ?? 0);

        if (is_string($itemIds)) {
            $itemIds = json_decode($itemIds, true);
        }
        if (!is_array($itemIds) || empty($itemIds)) {
            return $this->failValidationError('Data item tidak valid');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            $results = [];
            $targetCollectionStatus = 1;
            if ($customStatusId > 0) {
                $targetCollectionStatus = $customStatusId;
            } elseif ($violationTypeId > 0) {
                $vRow = $db->table('jenis_pelanggaran')->where('ID', $violationTypeId)->get()->getRow();
                $vName = strtolower((string) ($vRow->JenisPelanggaran ?? ''));
                if (str_contains($vName, 'hilang')) {
                    $targetCollectionStatus = 8; // Hilang
                } elseif (str_contains($vName, 'rusak')) {
                    $targetCollectionStatus = 3; // Rusak
                }
            }

            foreach ($itemIds as $itemId) {
                $loanItem = $db->table('collectionloanitems')
                    ->where('ID', (int)$itemId)
                    ->where('LoanStatus', 'Loan')
                    ->get()->getRowArray();

                if (!$loanItem) {
                    continue;
                }

                $dueDate = new \DateTime($loanItem['DueDate']);
                $returnDt = new \DateTime($returnDate);
                $lateDays = 0;

                if ($returnDt > $dueDate) {
                    $diff = $dueDate->diff($returnDt);
                    $lateDays = (int)$diff->days;
                }

                $db->table('collectionloanitems')
                    ->where('ID', (int)$itemId)
                    ->update([
                        'ActualReturn' => $returnDate,
                        'LateDays' => $lateDays,
                        'LoanStatus' => 'Return',
                        'UpdateDate' => date('Y-m-d H:i:s'),
                    ]);

                $db->table('collections')
                    ->where('ID', $loanItem['Collection_id'])
                    ->update(['Status_id' => $targetCollectionStatus]);

                $loanItemDetail = $db->table('collectionloanitems cli')
                    ->select('col.NomorBarcode, cat.Title, col.CallNumber')
                    ->join('collections col', 'col.ID = cli.Collection_id')
                    ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
                    ->where('cli.ID', (int)$itemId)
                    ->get()->getRowArray();

                $lateFine = 0;
                if ($lateDays > 0) {
                    $memberType = $db->table('members m')
                        ->select('ja.DendaPerTenor')
                        ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
                        ->where('m.ID', $loanItem['member_id'])
                        ->get()->getRow();

                    $finePerDay = (float)($memberType->DendaPerTenor ?? 0);
                    $lateFine = $lateDays * $finePerDay;
                }

                $fine = $lateFine + $extraFine;
                if ($fine > 0 || $violationTypeId > 0) {
                    $resolvedViolationId = $violationTypeId > 0 ? $violationTypeId : 1;
                    $resolvedFineTypeId = $fineTypeId > 0 ? $fineTypeId : ($lateDays > 0 ? 6 : 1);

                    $db->table('pelanggaran')->insert([
                        'CollectionLoan_id' => $loanItem['CollectionLoan_id'],
                        'CollectionLoanItem_id' => (int)$itemId,
                        'JenisPelanggaran_id' => $resolvedViolationId,
                        'JenisDenda_id' => $resolvedFineTypeId,
                        'JumlahDenda' => $fine,
                        'JumlahSuspend' => $lateDays,
                        'Paid' => $isPaid ? 1 : 0,
                        'Member_id' => $loanItem['member_id'],
                        'Collection_id' => $loanItem['Collection_id'],
                        'Branch_id' => $loanItem['Branch_id'] ?? 1,
                        'CreateDate' => date('Y-m-d H:i:s'),
                    ]);
                    $pelanggaranId = (int) $db->insertID();
                    if ($pelanggaranId > 0) {
                        $db->query(
                            'UPDATE `pelanggaran` SET `Paid` = ' . ($isPaid ? "b'1'" : "b'0'") . ' WHERE `ID` = ?',
                            [$pelanggaranId]
                        );
                    }
                }

                $db->table('collectionloans')
                    ->where('ID', $loanItem['CollectionLoan_id'])
                    ->increment('ReturnCount');

                $results[] = [
                    'barcode' => $loanItemDetail['NomorBarcode'] ?? '',
                    'title' => $loanItemDetail['Title'] ?? '',
                    'call_number' => $loanItemDetail['CallNumber'] ?? '',
                    'late_days' => $lateDays,
                    'late_fine' => $lateFine,
                    'extra_fine' => $extraFine,
                    'fine' => $fine,
                    'paid' => $isPaid,
                    'collection_status_id' => $targetCollectionStatus,
                ];
            }

            $db->transCommit();

            $meta = $this->getLibraryMeta($db);
            $memberInfo = ['member_no' => '', 'member_name' => '', 'member_phone' => '', 'member_email' => ''];
            if (!empty($itemIds)) {
                $firstRow = $db->table('collectionloanitems cli')
                    ->select('m.MemberNo, m.Fullname, m.Phone, m.Email')
                    ->join('members m', 'm.ID = cli.member_id', 'left')
                    ->where('cli.ID', (int) $itemIds[0])
                    ->get()->getRow();
                if ($firstRow) {
                    $memberInfo = [
                        'member_no'    => $firstRow->MemberNo ?? '',
                        'member_name'  => $firstRow->Fullname ?? '',
                        'member_phone' => $firstRow->Phone ?? '',
                        'member_email' => $firstRow->Email ?? '',
                    ];
                }
            }

            return $this->respond([
                'status' => true,
                'message' => 'Pengembalian berhasil diproses',
                'data' => array_merge([
                    'library_name' => $meta['library_name'],
                    'npp'          => $meta['npp'],
                    'return_date'  => $returnDate,
                    'total_items'  => count($results),
                    'items'        => $results,
                ], $memberInfo),
            ]);
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->failServerError('Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }

    public function returnViolationTypes()
    {
        $db = db_connect();
        $types = $db->table('jenis_pelanggaran')
            ->select('ID, JenisPelanggaran')
            ->get()->getResultArray();

        return $this->respond(['status' => true, 'data' => $types]);
    }

    public function returnFineTypes()
    {
        $db = db_connect();
        $types = $db->table('jenis_denda')
            ->select('ID, Code, Name')
            ->get()->getResultArray();

        return $this->respond(['status' => true, 'data' => $types]);
    }

    public function renewal()
    {
        $db = db_connect();

        $barcodes = $this->request->getVar('barcodes');
        if (!empty($barcodes) && is_array($barcodes)) {
            return $this->renewalBatch($db, $barcodes);
        }

        $rules = ['barcode' => 'required'];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $barcode = $this->request->getVar('barcode');
        return $this->renewalSingle($db, $barcode);
    }

    private function renewalSingle($db, $barcode)
    {
        $loanItem = $db->table('collectionloanitems cli')
            ->select('cli.ID, cli.CollectionLoan_id, cli.Collection_id, cli.DueDate, cli.member_id, m.Fullname as member_name, m.MemberNo, m.Email, m.Phone, col.NomorBarcode, col.CallNumber, cat.Title, ja.MaxLoanDays')
            ->join('collections col', 'col.ID = cli.Collection_id')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->join('members m', 'm.ID = cli.member_id', 'left')
            ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
            ->where('col.NomorBarcode', $barcode)
            ->where('cli.LoanStatus', 'Loan')
            ->orderBy('cli.ID', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        if (!$loanItem) {
            return $this->failNotFound('Tidak ada peminjaman aktif untuk barcode ini');
        }

        $extensionDays = (int)($loanItem['MaxLoanDays'] ?? 7);
        $newDueDate = date('Y-m-d H:i:s', strtotime("+$extensionDays days"));

        $db->table('collectionloanitems')
            ->where('ID', $loanItem['ID'])
            ->update([
                'DueDate' => $newDueDate,
                'UpdateDate' => date('Y-m-d H:i:s'),
            ]);

        // Catat riwayat perpanjangan di collectionloanextends (best-effort)
        try {
            $db->table('collectionloanextends')->insert([
                'CollectionLoan_id'     => $loanItem['CollectionLoan_id'],
                'CollectionLoanItem_id' => $loanItem['ID'],
                'Collection_id'         => $loanItem['Collection_id'],
                'Member_id'             => $loanItem['member_id'],
                'DateExtend'            => date('Y-m-d H:i:s'),
                'DueDateExtend'         => $newDueDate,
                'CreateBy'              => $this->request->user->user_id ?? 1,
                'CreateDate'            => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
        }

        // Pengiriman email otomatis bukti perpanjangan dinonaktifkan.

        $meta = $this->getLibraryMeta($db);

        return $this->respond([
            'status' => true,
            'message' => 'Perpanjangan berhasil',
            'data' => [
                'loan_id'        => (string) ($loanItem['CollectionLoan_id'] ?? $loanItem['ID']),
                'library_name'   => $meta['library_name'],
                'npp'            => $meta['npp'],
                'title'          => $loanItem['Title'],
                'barcode'        => $loanItem['NomorBarcode'],
                'call_number'    => $loanItem['CallNumber'] ?? '',
                'member_no'      => $loanItem['MemberNo'] ?? '',
                'member_name'    => $loanItem['member_name'],
                'member_phone'   => $loanItem['Phone'] ?? '',
                'member_email'   => $loanItem['Email'] ?? '',
                'old_due_date'   => $loanItem['DueDate'],
                'new_due_date'   => $newDueDate,
                'extension_days' => $extensionDays,
            ],
        ]);
    }

    private function renewalBatch($db, array $barcodes)
    {
        $success = 0;
        $failed = [];

        foreach ($barcodes as $barcode) {
            $loanItem = $db->table('collectionloanitems cli')
                ->select('cli.ID, cli.DueDate, col.NomorBarcode, cat.Title, m.Fullname as member_name, ja.MaxLoanDays')
                ->join('collections col', 'col.ID = cli.Collection_id')
                ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
                ->join('members m', 'm.ID = cli.member_id', 'left')
                ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
                ->where('col.NomorBarcode', $barcode)
                ->where('cli.LoanStatus', 'Loan')
                ->orderBy('cli.ID', 'DESC')
                ->limit(1)
                ->get()->getRowArray();

            if (!$loanItem) {
                $failed[] = $barcode;
                continue;
            }

            $extensionDays = (int)($loanItem['MaxLoanDays'] ?? 7);
            $newDueDate = date('Y-m-d H:i:s', strtotime("+$extensionDays days"));

            $db->table('collectionloanitems')
                ->where('ID', $loanItem['ID'])
                ->update([
                    'DueDate' => $newDueDate,
                    'UpdateDate' => date('Y-m-d H:i:s'),
                ]);

            $success++;
        }

        return $this->respond([
            'status' => true,
            'message' => "$success buku berhasil diperpanjang" . (count($failed) > 0 ? ', ' . count($failed) . ' gagal' : ''),
            'data' => [
                'success_count' => $success,
                'failed_count' => count($failed),
                'failed_barcodes' => $failed,
            ],
        ]);
    }

    public function resetStatus()
    {
        $rules = ['barcode' => 'required'];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $barcode = $this->request->getVar('barcode');
        $db = db_connect();

        $collection = $db->table('collections')
            ->where('NomorBarcode', $barcode)
            ->get()->getRowArray();

        if (!$collection) {
            return $this->failNotFound('Koleksi dengan barcode ' . $barcode . ' tidak ditemukan');
        }

        $db->table('collections')
            ->where('ID', $collection['ID'])
            ->update(['Status_id' => 1]);

        return $this->respond([
            'status' => true,
            'message' => 'Status koleksi berhasil direset ke tersedia',
            'data' => [
                'id' => (int)$collection['ID'],
                'barcode' => $collection['NomorBarcode'],
                'old_status' => (int)$collection['Status_id'],
                'new_status' => 1,
            ],
        ]);
    }

    /**
     * Daftar peminjam yang melewati jatuh tempo (overdue).
     * Dipakai tab "Terlambat" pada aplikasi petugas untuk penagihan WA/Email.
     */
    private function ensureReminderLogTable($db): void
    {
        static $ensured = false;
        if ($ensured) {
            return;
        }
        try {
            $db->query("CREATE TABLE IF NOT EXISTS `mobile_reminder_logs` (
                `loan_item_id` INT(11) NOT NULL,
                `wa_reminded_at` DATETIME NULL DEFAULT NULL,
                `email_reminded_at` DATETIME NULL DEFAULT NULL,
                `updated_by` INT(11) NULL DEFAULT NULL,
                PRIMARY KEY (`loan_item_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
            $ensured = true;
        } catch (\Throwable $e) {
        }
    }

    public function overdueList()
    {
        $db = db_connect();
        $this->ensureReminderLogTable($db);

        $limit = (int)($this->request->getVar('limit') ?? 100);
        if ($limit < 1 || $limit > 500) {
            $limit = 100;
        }

        $rows = $db->table('collectionloanitems cli')
            ->select("
                cli.ID, cli.LoanDate, cli.DueDate, cli.Collection_id, cli.member_id,
                col.NomorBarcode, col.CallNumber,
                cat.Title, cat.Author,
                m.MemberNo, m.Fullname as member_name, m.Phone as member_phone, m.Email as member_email,
                ja.DendaPerTenor,
                mrl.wa_reminded_at, mrl.email_reminded_at
            ")
            ->join('collections col', 'col.ID = cli.Collection_id')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->join('members m', 'm.ID = cli.member_id', 'left')
            ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
            ->join('mobile_reminder_logs mrl', 'mrl.loan_item_id = cli.ID', 'left')
            ->where('cli.LoanStatus', 'Loan')
            ->where('cli.DueDate <', date('Y-m-d H:i:s'))
            ->orderBy('cli.DueDate', 'ASC')
            ->limit($limit)
            ->get()->getResultArray();

        $now = new \DateTime();
        $items = [];
        foreach ($rows as $r) {
            $dueDate = new \DateTime($r['DueDate']);
            $lateDays = $dueDate < $now ? (int)$dueDate->diff($now)->days : 0;
            $finePerDay = (float)($r['DendaPerTenor'] ?? 0);
            $items[] = [
                'loan_item_id' => (int)$r['ID'],
                'collection_id' => (int)$r['Collection_id'],
                'member_id' => (int)$r['member_id'],
                'member_no' => $r['MemberNo'],
                'member_name' => $r['member_name'],
                'member_phone' => $r['member_phone'],
                'member_email' => $r['member_email'],
                'barcode' => $r['NomorBarcode'],
                'call_number' => $r['CallNumber'],
                'title' => $r['Title'],
                'author' => $r['Author'],
                'loan_date' => $r['LoanDate'],
                'due_date' => $r['DueDate'],
                'late_days' => $lateDays,
                'fine' => $lateDays * $finePerDay,
                'fine_per_day' => $finePerDay,
                'total_fine' => $lateDays * $finePerDay,
                'wa_reminded_at' => $r['wa_reminded_at'] ?? null,
                'email_reminded_at' => $r['email_reminded_at'] ?? null,
            ];
        }

        $namaPerpusRow = $db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow();
        $libraryName = trim((string)($namaPerpusRow->Value ?? ''));
        if ($libraryName === '') {
            $libraryName = trim((string)(env('email.fromName') ?: ''));
        }
        if ($libraryName === '') {
            $libraryName = 'Jendela Library';
        }
        foreach ($items as &$it) {
            $it['library_name'] = $libraryName;
        }

        return $this->respond([
            'status' => true,
            'data' => [
                'total' => count($items),
                'items' => $items,
                'library_name' => $libraryName,
            ],
        ]);
    }

    /**
     * Kirim email pengingat keterlambatan koleksi ke anggota via SMTP terdaftar.
     * Endpoint: POST api/mobile/borrowing/send-reminder-email
     */
    public function sendReminderEmail()
    {
        $body = $this->request->getJSON(true) ?? [];
        $email = trim((string)($body['email'] ?? $this->request->getVar('email') ?? ''));
        $subject = trim((string)($body['subject'] ?? $this->request->getVar('subject') ?? ''));
        $message = trim((string)($body['message'] ?? $this->request->getVar('message') ?? ''));
        $loanItemId = (int)($body['loan_item_id'] ?? $this->request->getVar('loan_item_id') ?? 0);

        $db = db_connect();
        $this->ensureReminderLogTable($db);

        if (empty($email) && $loanItemId > 0) {
            $row = $db->table('collectionloanitems cli')
                ->select('m.Email')
                ->join('members m', 'm.ID = cli.member_id')
                ->where('cli.ID', $loanItemId)
                ->get()->getRow();
            if ($row && !empty($row->Email)) {
                $email = trim($row->Email);
            }
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->failValidationErrors('Alamat email anggota tidak valid atau tidak ditemukan.');
        }

        if (empty($message)) {
            return $this->failValidationErrors('Isi pesan email tidak boleh kosong.');
        }

        $emailLib = new \App\Libraries\EmailNotificationLibrary();
        $result = $emailLib->sendCustomReminder($email, $subject, $message, $loanItemId);

        if ($result['success']) {
            if ($loanItemId > 0) {
                $now = date('Y-m-d H:i:s');
                $userId = (int)($this->request->user->id ?? 0);
                $db->query(
                    'INSERT INTO `mobile_reminder_logs` (`loan_item_id`, `email_reminded_at`, `updated_by`) VALUES (?, ?, ?) '
                    . 'ON DUPLICATE KEY UPDATE `email_reminded_at` = VALUES(`email_reminded_at`), `updated_by` = VALUES(`updated_by`)',
                    [$loanItemId, $now, $userId]
                );
            }
            return $this->respond([
                'status'  => true,
                'message' => $result['message'],
                'data'    => [
                    'email'        => $email,
                    'loan_item_id' => $loanItemId,
                ],
            ]);
        }

        return $this->failServerError($result['message']);
    }

    /**
     * Kirim email pengingat keterlambatan secara massal via SMTP server.
     * Endpoint: POST api/mobile/borrowing/send-reminder-bulk
     */
    public function sendReminderBulk()
    {
        $body = $this->request->getJSON(true) ?? [];
        $items = $body['items'] ?? [];
        if (!is_array($items) || empty($items)) {
            return $this->failValidationErrors('Daftar item penagihan email kosong.');
        }

        $db = db_connect();
        $this->ensureReminderLogTable($db);
        $emailLib = new \App\Libraries\EmailNotificationLibrary();
        $now = date('Y-m-d H:i:s');
        $userId = (int)($this->request->user->id ?? 0);

        $sentIds = [];
        $errors = [];

        foreach ($items as $it) {
            if (!is_array($it)) {
                continue;
            }
            $loanItemId = (int)($it['loan_item_id'] ?? 0);
            $email = trim((string)($it['email'] ?? ''));
            $subject = trim((string)($it['subject'] ?? 'Pengingat Pengembalian Koleksi'));
            $message = trim((string)($it['message'] ?? ''));

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = ['loan_item_id' => $loanItemId, 'error' => 'Email tidak valid'];
                continue;
            }
            if ($message === '') {
                $errors[] = ['loan_item_id' => $loanItemId, 'error' => 'Pesan kosong'];
                continue;
            }

            $res = $emailLib->sendCustomReminder($email, $subject, $message, $loanItemId);
            if (!empty($res['success'])) {
                $sentIds[] = $loanItemId;
                if ($loanItemId > 0) {
                    $db->query(
                        'INSERT INTO `mobile_reminder_logs` (`loan_item_id`, `email_reminded_at`, `updated_by`) VALUES (?, ?, ?) '
                        . 'ON DUPLICATE KEY UPDATE `email_reminded_at` = VALUES(`email_reminded_at`), `updated_by` = VALUES(`updated_by`)',
                        [$loanItemId, $now, $userId]
                    );
                }
            } else {
                $errors[] = [
                    'loan_item_id' => $loanItemId,
                    'email' => $email,
                    'error' => $res['message'] ?? 'Gagal kirim SMTP',
                ];
            }
        }

        return $this->respond([
            'status' => count($sentIds) > 0,
            'message' => sprintf('Terkirim: %d email, Gagal: %d', count($sentIds), count($errors)),
            'data' => [
                'sent_count' => count($sentIds),
                'failed_count' => count($errors),
                'sent_ids' => $sentIds,
                'errors' => $errors,
            ],
        ]);
    }

    /**
     * Catat status penagihan (WA / Email) di server agar tersinkron antar-perangkat petugas.
     * Endpoint: POST api/mobile/borrowing/mark-reminded
     */
    public function markReminded()
    {
        $body = $this->request->getJSON(true) ?? [];
        $channel = strtolower(trim((string)($body['channel'] ?? 'wa')));
        $ids = $body['loan_item_ids'] ?? [];
        if (!is_array($ids) || empty($ids)) {
            $single = (int)($body['loan_item_id'] ?? 0);
            if ($single > 0) {
                $ids = [$single];
            }
        }
        if (empty($ids)) {
            return $this->failValidationErrors('loan_item_ids wajib diisi.');
        }

        $db = db_connect();
        $this->ensureReminderLogTable($db);
        $col = ($channel === 'email') ? 'email_reminded_at' : 'wa_reminded_at';
        $now = date('Y-m-d H:i:s');
        $userId = (int)($this->request->user->id ?? 0);

        $updated = 0;
        foreach ($ids as $rawId) {
            $loanItemId = (int)$rawId;
            if ($loanItemId <= 0) {
                continue;
            }
            $db->query(
                "INSERT INTO `mobile_reminder_logs` (`loan_item_id`, `{$col}`, `updated_by`) VALUES (?, ?, ?) "
                . "ON DUPLICATE KEY UPDATE `{$col}` = VALUES(`{$col}`), `updated_by` = VALUES(`updated_by`)",
                [$loanItemId, $now, $userId]
            );
            $updated++;
        }

        return $this->respond([
            'status' => true,
            'message' => 'Status penagihan tersimpan',
            'data' => [
                'channel' => $channel,
                'updated' => $updated,
                'reminded_at' => $now,
            ],
        ]);
    }

    private function getLibraryMeta($db): array
    {
        $nama = trim((string) ($db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? ''));
        if ($nama === '') {
            $nama = trim((string) (env('email.fromName') ?: 'Perpustakaan'));
        }
        $npp = trim((string) (
            $db->table('settingparameters')->where('Name', 'NPPPerpustakaan')->get()->getRow()->Value
            ?? $db->table('settingparameters')->where('Name', 'NPP')->get()->getRow()->Value
            ?? '-'
        ));
        return ['library_name' => $nama, 'npp' => $npp ?: '-'];
    }

    /**
     * Kirim bukti transaksi (pinjam/kembali/perpanjang) ke email anggota via EmailNotificationLibrary.
     * Endpoint: POST api/mobile/borrowing/send-receipt-email
     */
    public function sendReceiptEmail()
    {
        $body = $this->request->getJSON(true) ?? [];
        $type = strtolower(trim((string) ($body['type'] ?? 'loan')));
        $emailOverride = trim((string) ($body['email'] ?? ''));
        $memberNo = trim((string) ($body['member_no'] ?? ''));
        $loanId = trim((string) ($body['loan_id'] ?? ''));
        $rawItems = $body['items'] ?? [];

        $db = db_connect();
        if ($type === 'loan' && $loanId !== '' && $emailOverride === '') {
            $res = $this->sendLoanEmail($loanId);
            if (!empty($res['success'])) {
                return $this->respond(['status' => true, 'message' => $res['message'] ?? 'Struk peminjaman terkirim ke email anggota.']);
            }
            return $this->fail($res['message'] ?? 'Gagal mengirim email struk peminjaman.', 400);
        }

        $memberRow = null;
        if ($memberNo !== '') {
            $memberRow = $db->table('members')->select('Fullname, MemberNo, Email')->where('MemberNo', $memberNo)->get()->getRow();
        }
        $targetEmail = $emailOverride !== '' ? $emailOverride : trim((string) ($memberRow->Email ?? ''));
        if ($targetEmail === '' || !filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
            return $this->failValidationErrors('Email anggota tidak tersedia atau tidak valid.');
        }

        $memberObj = (object) [
            'Fullname' => $body['member_name'] ?? ($memberRow->Fullname ?? 'Anggota'),
            'MemberNo' => $memberNo !== '' ? $memberNo : ($memberRow->MemberNo ?? ''),
            'Email'    => $targetEmail,
        ];

        $itemObjs = [];
        if (is_array($rawItems)) {
            foreach ($rawItems as $it) {
                if (!is_array($it)) continue;
                $itemObjs[] = (object) [
                    'Title'         => $it['Title'] ?? $it['title'] ?? 'Koleksi',
                    'NomorBarcode'  => $it['NomorBarcode'] ?? $it['barcode'] ?? '',
                    'CallNumber'    => $it['CallNumber'] ?? $it['call_number'] ?? '',
                    'DueDate'       => $it['DueDate'] ?? $it['due_date'] ?? '',
                    'DueDateExtend' => $it['DueDateExtend'] ?? $it['new_due_date'] ?? $it['DueDate'] ?? '',
                    'LateDays'      => (int) ($it['LateDays'] ?? $it['late_days'] ?? 0),
                ];
            }
        }

        $emailLib = new \App\Libraries\EmailNotificationLibrary();
        if ($type === 'return') {
            $res = $emailLib->sendStrukPengembalianEmail($memberObj, $itemObjs);
        } elseif ($type === 'renewal') {
            $res = $emailLib->sendStrukPerpanjanganEmail($memberObj, $itemObjs);
        } else {
            $loanObj = (object) [
                'ID'         => $loanId !== '' ? $loanId : date('YmdHis'),
                'CreateDate' => date('Y-m-d H:i:s'),
                'Fullname'   => $memberObj->Fullname,
                'MemberNo'   => $memberObj->MemberNo,
                'Email'      => $memberObj->Email,
            ];
            $res = $emailLib->sendStrukPeminjamanEmail($loanObj, $itemObjs);
        }

        if (!empty($res['success'])) {
            return $this->respond(['status' => true, 'message' => $res['message'] ?? 'Struk berhasil dikirim ke email.']);
        }
        return $this->fail($res['message'] ?? 'Gagal mengirim email struk.', 400);
    }
}
