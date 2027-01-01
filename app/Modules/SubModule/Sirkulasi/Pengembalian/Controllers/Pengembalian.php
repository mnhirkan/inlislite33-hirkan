<?php

namespace Pengembalian\Controllers;

use \CodeIgniter\Files\File;

class Pengembalian extends \Base\Controllers\BaseController
{
	public $auth;
	public $authorize;
	public $pengembalianModel;
	public $collectionModel;
	public $uploadPath;
	public $modulePath;
	public $collectionLoanModel;
	public $collectionLoanItemModel;
	public $cart;
	public $db;

	function __construct()
	{
		$this->pengembalianModel = new \Pengembalian\Models\PengembalianModel();
		$this->collectionModel = new \Peminjaman\Models\CollectionModel();
		$this->collectionLoanModel = new \Peminjaman\Models\CollectionLoanModel();
		$this->collectionLoanItemModel = new \Peminjaman\Models\CollectionLoanItemModel();
		$this->cart = new \App\Libraries\Cart();
		$this->db = db_connect();

		$this->uploadPath = ROOTPATH . 'public/uploads/';
		$this->modulePath = ROOTPATH . 'public/uploads/pengembalian/';

		if (!file_exists($this->uploadPath)) {
			mkdir($this->uploadPath);
		}

		if (!file_exists($this->modulePath)) {
			mkdir($this->modulePath);
		}
		$this->cart = new \App\Libraries\Cart();



		helper('reference');
		helper('peminjaman');
		helper('pengembalian');
	}
	public function index()
	{
		$carts = get_cart_return();
		$this->data['carts'] = $carts;

		$this->data['title'] = 'Pengembalian';
		echo view('Pengembalian\Views\list', $this->data);
	}

	public function create()
	{
		// Get barcode parameter from URL
		$this->data['title'] = 'Pengembalian Mandiri';
		$nomorBarcode = $this->request->getGet('NomorBarcode');

		// Initialize data
		$this->data['nomorBarcode'] = $nomorBarcode;


		return view('Pengembalian\Views\add', $this->data);
	}

	public function checkBook()
    {
        $rawInput = trim((string) $this->request->getPost('nomorBarcode'));
        
        if ($rawInput === '') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Nomor barcode atau kode QR tidak boleh kosong']);
        }

        // Ekstrak loan_id atau item_ids jika input berasal dari scan QR URL Struk
        $loanIdFromQr = '';
        $itemIdsFromQr = [];
        if (strpos($rawInput, 'loan_id=') !== false && preg_match('/[?&]loan_id=([^&#\s]+)/i', $rawInput, $m)) {
            $loanIdFromQr = urldecode($m[1]);
        }
        if (strpos($rawInput, 'item_ids=') !== false && preg_match('/[?&]item_ids=([^&#\s]+)/i', $rawInput, $m)) {
            $itemIdsFromQr = array_filter(array_map('intval', explode(',', urldecode($m[1]))));
        } elseif (strpos($rawInput, 'item_id=') !== false && preg_match('/[?&]item_id=([^&#\s]+)/i', $rawInput, $m)) {
            $itemIdsFromQr = [(int) urldecode($m[1])];
        }

        $cleanCode = ltrim($rawInput, '#');
        $loanItems = [];

        // 1. Jika QR memiliki loan_id atau user memasukkan No. Transaksi (CollectionLoan_id)
        $targetLoanId = $loanIdFromQr ?: $cleanCode;
        $byLoan = $this->db->table('collectionloanitems cli')
            ->select('cli.*, c.NomorBarcode, cat.Title, cat.Author, m.Fullname')
            ->join('collections c', 'c.ID = cli.Collection_id')
            ->join('catalogs cat', 'cat.ID = c.Catalog_id', 'left')
            ->join('members m', 'm.ID = cli.member_id', 'left')
            ->where('cli.CollectionLoan_id', $targetLoanId)
            ->where('cli.LoanStatus', 'Loan')
            ->where('cli.ActualReturn IS NULL')
            ->get()->getResult();

        if (!empty($byLoan)) {
            $loanItems = $byLoan;
        } elseif (!empty($itemIdsFromQr)) {
            $loanItems = $this->db->table('collectionloanitems cli')
                ->select('cli.*, c.NomorBarcode, cat.Title, cat.Author, m.Fullname')
                ->join('collections c', 'c.ID = cli.Collection_id')
                ->join('catalogs cat', 'cat.ID = c.Catalog_id', 'left')
                ->join('members m', 'm.ID = cli.member_id', 'left')
                ->whereIn('cli.ID', $itemIdsFromQr)
                ->where('cli.LoanStatus', 'Loan')
                ->where('cli.ActualReturn IS NULL')
                ->get()->getResult();
        } else {
            // 2. Cari berdasarkan NomorBarcode koleksi
            $collection = $this->db->table('collections c')
                ->select('c.ID, c.NomorBarcode')
                ->where('c.NomorBarcode', $cleanCode)
                ->get()->getRow();

            if (!$collection) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Buku atau transaksi dengan kode tersebut tidak ditemukan']);
            }

            $singleItem = $this->db->table('collectionloanitems cli')
                ->select('cli.*, c.NomorBarcode, cat.Title, cat.Author, m.Fullname')
                ->join('collections c', 'c.ID = cli.Collection_id')
                ->join('catalogs cat', 'cat.ID = c.Catalog_id', 'left')
                ->join('members m', 'm.ID = cli.member_id', 'left')
                ->where('c.NomorBarcode', $cleanCode)
                ->where('cli.LoanStatus', 'Loan')
                ->where('cli.ActualReturn IS NULL')
                ->get()->getRow();

            if ($singleItem) {
                $loanItems = [$singleItem];
            }
        }

        if (empty($loanItems)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Buku pada transaksi/barcode tersebut sudah dikembalikan']);
        }

        $returnDateInput = $this->request->getPost('return_date');
        $refDate = (!empty($returnDateInput) && $returnDateInput <= date('Y-m-d'))
            ? new \DateTime($returnDateInput)
            : new \DateTime('today');

        $today = $refDate;
        $formattedItems = [];
        foreach ($loanItems as $loanItem) {
            $dueDate = new \DateTime($loanItem->DueDate);
            $dueDate->setTime(0, 0, 0);
            $isOverdue = $today > $dueDate;

            $formattedItems[] = [
                'id'           => $loanItem->ID,
                'title'        => $loanItem->Title,
                'author'       => $loanItem->Author,
                'barcode'      => $loanItem->NomorBarcode,
                'loan_date'    => $loanItem->LoanDate,
                'due_date'     => $loanItem->DueDate,
                'is_overdue'   => $isOverdue,
                'days_overdue' => $isOverdue ? $today->diff($dueDate)->days : 0
            ];
        }

        $first = $loanItems[0];
        return $this->response->setJSON([
            'status' => 'success',
            'data' => [
                'member_id'          => $first->member_id,
                'member_name'        => $first->Fullname,
                'collection_loan_id' => $first->CollectionLoan_id,
                'items'              => $formattedItems
            ]
        ]);
    }
// Tambahkan di dalam class Pengembalian

    public function getJenisPelanggaran()
    {
        $data = $this->db->table('jenis_pelanggaran')
            ->select('ID, JenisPelanggaran')
            ->where('active', 1)
            ->get()->getResult();

        return $this->response->setJSON(['status' => 'success', 'data' => $data]);
    }

    public function getJenisDenda()
    {
        $data = $this->db->table('jenis_denda')
            ->select('ID, Name')
            ->where('active', 1)
            ->get()->getResult();

        return $this->response->setJSON(['status' => 'success', 'data' => $data]);
    }
    public function processReturn()
{
    try {
        $itemIdsJson   = $this->request->getPost('item_ids');
        $processVio    = $this->request->getPost('process_violation'); // '1' atau '0'
        $vioDataJson   = $this->request->getPost('violation_data');    // JSON object

        if (empty($itemIdsJson)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tidak ada buku yang dipilih untuk dikembalikan']);
        }

        $itemIds = json_decode($itemIdsJson, true);
        if (!is_array($itemIds) || count($itemIds) === 0) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Format data tidak valid']);
        }

        $violationData = [];
        if ($processVio === '1' && !empty($vioDataJson)) {
            $violationData = json_decode($vioDataJson, true);
        }

        $this->db->transStart();

        $loanItems = $this->db->table('collectionloanitems')
            ->whereIn('ID', $itemIds)
            ->where('LoanStatus', 'Loan')
            ->where('ActualReturn IS NULL')
            ->get()->getResult();

        if (count($loanItems) === 0) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Buku sudah dikembalikan atau tidak ditemukan']);
        }

        $returnDateInput = $this->request->getPost('return_date');
        $returnDate      = (!empty($returnDateInput) && $returnDateInput <= date('Y-m-d'))
            ? $returnDateInput . date(' H:i:s')
            : date('Y-m-d H:i:s');
        $violationCount   = 0;
        $totalDenda       = 0;
        $loanCountByLoan  = [];
        $pendingCount     = 0;
        $pendingBooks     = [];
        $memberId         = null;

        foreach ($loanItems as $item) {
            if (!$memberId) $memberId = $item->member_id;

            $loanId = $item->CollectionLoan_id;

            $dueDate           = new \DateTime($item->DueDate);
            $dueDate->setTime(0, 0, 0);
            $actualReturnDate  = new \DateTime($returnDate);
            $actualReturnDate->setTime(0, 0, 0);
            $isOverdue         = $actualReturnDate > $dueDate;
            $lateDays          = $isOverdue ? $actualReturnDate->diff($dueDate)->days : 0;

            // Tentukan jenis pelanggaran
            $jenisId = (int)($violationData['jenis_pelanggaran_id'] ?? 0);
            $isPending = in_array($jenisId, [2, 3, 12]); // Rusak, Hilang, Telat+Rusak

            if ($isPending && $processVio === '1') {
                // Rusak / Hilang / Telat+Rusak: pengembalian DITUNDA
                // Update collection status: Rusak(3) atau Hilang(8)
                $collectionStatusId = ($jenisId === 3) ? 8 : 3; // Hilang=8, Rusak=3 atau Telat+Rusak=3
                $this->db->table('collections')
                    ->where('ID', $item->Collection_id)
                    ->update([
                        'Status_id'      => $collectionStatusId,
                        'UpdateBy'       => user_id(),
                        'UpdateDate'     => $returnDate,
                        'UpdateTerminal' => $this->request->getIPAddress()
                    ]);

                // Catat pelanggaran
                $this->db->table('pelanggaran')->insert([
                    'CollectionLoan_id'     => $item->CollectionLoan_id,
                    'CollectionLoanItem_id' => $item->ID,
                    'JenisPelanggaran_id'   => $jenisId,
                    'JenisDenda_id'         => $violationData['jenis_denda_id'] ?? null,
                    'JumlahDenda'           => (float)($violationData['jumlah_denda'] ?? 0),
                    'JumlahSuspend'         => (int)($violationData['jumlah_suspend'] ?? 0),
                    'Paid'                  => 0,
                    'Member_id'             => $item->member_id,
                    'Collection_id'         => $item->Collection_id,
                    'Branch_id'             => null,
                    'active'                => 1,
                    'CreateBy'              => user_id(),
                    'CreateDate'            => $returnDate,
                    'CreateTerminal'        => $this->request->getIPAddress()
                ]);

                $totalDenda += (float)($violationData['jumlah_denda'] ?? 0);
                $pendingCount++;
                $pendingBooks[] = $item->Collection_id;

            } else {
                // Telat (atau tidak ada pelanggaran): return DIPROSES normal
                // Update loan item
                $this->db->table('collectionloanitems')
                    ->where('ID', $item->ID)
                    ->update([
                        'ActualReturn'   => $returnDate,
                        'LateDays'       => $lateDays,
                        'LoanStatus'     => 'Return',
                        'UpdateBy'       => user_id(),
                        'UpdateDate'     => $returnDate,
                        'UpdateTerminal' => $this->request->getIPAddress()
                    ]);

                // Update status koleksi ke Available
                $this->db->table('collections')
                    ->where('ID', $item->Collection_id)
                    ->update([
                        'Status_id'      => 1,
                        'UpdateBy'       => user_id(),
                        'UpdateDate'     => $returnDate,
                        'UpdateTerminal' => $this->request->getIPAddress()
                    ]);

                // Catat pelanggaran Telat
                if ($processVio === '1' && !empty($violationData)) {
                    $jumlahDenda = isset($violationData['per_hari']) && $violationData['per_hari']
                        ? ($lateDays * (float)($violationData['jumlah_denda'] ?? 0))
                        : (float)($violationData['jumlah_denda'] ?? 0);

                    $this->db->table('pelanggaran')->insert([
                        'CollectionLoan_id'     => $item->CollectionLoan_id,
                        'CollectionLoanItem_id' => $item->ID,
                        'JenisPelanggaran_id'   => $jenisId ?: 1,
                        'JenisDenda_id'         => $violationData['jenis_denda_id'] ?? 1,
                        'JumlahDenda'           => $jumlahDenda,
                        'JumlahSuspend'         => (int)($violationData['jumlah_suspend'] ?? 0),
                        'Paid'                  => 0,
                        'Member_id'             => $item->member_id,
                        'Collection_id'         => $item->Collection_id,
                        'Branch_id'             => null,
                        'active'                => 1,
                        'CreateBy'              => user_id(),
                        'CreateDate'            => $returnDate,
                        'CreateTerminal'        => $this->request->getIPAddress()
                    ]);

                    $totalDenda += $jumlahDenda;
                    $violationCount++;
                }

                if (!isset($loanCountByLoan[$loanId])) {
                    $loanCountByLoan[$loanId] = 0;
                }
                $loanCountByLoan[$loanId]++;
            }
        }

        $returnedCount = array_sum($loanCountByLoan);
        foreach ($loanCountByLoan as $loanId => $count) {
            $this->db->table('collectionloans')
                ->where('ID', $loanId)
                ->set('ReturnCount', 'ReturnCount + ' . $count, false)
                ->set('UpdateBy',       user_id())
                ->set('UpdateDate',     $returnDate)
                ->set('UpdateTerminal', $this->request->getIPAddress())
                ->update();
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Terjadi kesalahan saat memproses database']);
        }

        // Jika ada pengembalian yang ditunda (Rusak/Hilang)
        if ($pendingCount > 0 && $returnedCount === 0) {
            $statusName = ($jenisId === 8 || $jenisId === 3) ? 'Hilang' : 'Rusak';
            $msg = "&#9888; <b>Pengembalian ditunda.</b><br>"
                 . "Anggota harus membawa buku pengganti dengan judul yang sama "
                 . "sebelum pengembalian dapat diproses.";

            return $this->response->setJSON([
                'status'       => 'success',
                'return_pending' => true,
                'message'      => $msg,
                'data'         => ['member_id' => $memberId, 'pending_count' => $pendingCount]
            ]);
        }

        // Campuran: ada yang ditunda dan ada yang diproses
        if ($pendingCount > 0 && $returnedCount > 0) {
            $msg = "<b>$returnedCount buku</b> berhasil dikembalikan.<br>"
                 . "&#9888; $pendingCount buku ditunda (menunggu buku pengganti).";

            session()->set('struk_pengembalian', [
                'item_ids'        => $itemIds,
                'violation_count' => $violationCount,
                'total_denda'     => $totalDenda,
                'return_date'     => $returnDate,
            ]);

            return $this->response->setJSON([
                'status'         => 'success',
                'return_pending' => true,
                'message'        => $msg,
                'struk_url'      => base_url('sirkulasi-pengembalian/success?item_ids=' . implode(',', $itemIds)),
                'data'           => ['member_id' => $memberId, 'returned_count' => $returnedCount, 'pending_count' => $pendingCount]
            ]);
        }

        // Semua diproses normal
        $msg = "<b>$returnedCount buku</b> berhasil dikembalikan!";
        if ($violationCount > 0) {
            $msg .= "<br><small>&#9888; $violationCount pelanggaran keterlambatan telah dicatat.</small>";
        }

        session()->set('struk_pengembalian', [
            'item_ids'        => $itemIds,
            'violation_count' => $violationCount,
            'total_denda'     => $totalDenda,
            'return_date'     => $returnDate,
        ]);

        return $this->response->setJSON([
            'status'    => 'success',
            'message'   => $msg,
            'struk_url' => base_url('sirkulasi-pengembalian/success?item_ids=' . implode(',', $itemIds)),
            'data'      => ['member_id' => $memberId, 'returned_count' => $returnedCount, 'violation_count' => $violationCount]
        ]);

    } catch (\Exception $e) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'System Error: ' . $e->getMessage()]);
    }
}


    public function sendStruk(): \CodeIgniter\HTTP\ResponseInterface
    {
        $itemIds     = json_decode($this->request->getPost('item_ids') ?? '[]', true);
        $memberId    = (int) $this->request->getPost('member_id');
        $imageBase64 = $this->request->getPost('image_base64');
        $mode        = $this->request->getPost('mode') ?? 'email';
        $emailLib    = new \App\Libraries\EmailNotificationLibrary();

        if ($mode === 'wa_save') {
            $idLabel = !empty($itemIds[0]) ? (string) $itemIds[0] : (string) $memberId;
            $saved   = $emailLib->saveReceiptImage($imageBase64, 'struk-kembali', $idLabel);
            return $this->response->setJSON([
                'success'   => (bool) $saved,
                'image_url' => $saved['url'] ?? null,
                'filename'  => $saved['filename'] ?? null,
            ]);
        }

        if (empty($itemIds) || !$memberId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak lengkap.']);
        }

        $member = $this->db->table('members')->where('ID', $memberId)->get()->getRow();
        if (!$member) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data anggota tidak ditemukan.']);
        }

        $items = $this->db->table('collectionloanitems as cli')
            ->select('cli.ID, cli.DueDate, cli.ActualReturn, cli.LateDays, col.NomorBarcode, col.CallNumber, cat.Title, cat.Author')
            ->join('collections as col', 'col.ID = cli.Collection_id')
            ->join('catalogs as cat', 'cat.ID = col.Catalog_id')
            ->whereIn('cli.ID', $itemIds)
            ->get()->getResult();

        $result = $emailLib->sendStrukPengembalianEmail($member, $items, $imageBase64);

        return $this->response->setJSON($result);
    }

    public function success()
    {
        $struk     = session()->get('struk_pengembalian');
        $getItemId = $this->request->getGet('item_id');
        $getItems  = $this->request->getGet('item_ids');
        $getLoanId = $this->request->getGet('loan_id');

        $itemIds = [];
        if (!empty($getItems)) {
            $itemIds = array_filter(array_map('intval', explode(',', (string) $getItems)));
        } elseif (!empty($getItemId)) {
            $itemIds = [(int) $getItemId];
        } elseif (!empty($getLoanId)) {
            $rows = $this->db->table('collectionloanitems')
                ->select('ID')
                ->where('CollectionLoan_id', $getLoanId)
                ->where('LoanStatus', 'Return')
                ->get()->getResultArray();
            if (empty($rows)) {
                $rows = $this->db->table('collectionloanitems')
                    ->select('ID')
                    ->where('CollectionLoan_id', $getLoanId)
                    ->get()->getResultArray();
            }
            $itemIds = array_column($rows, 'ID');
        } elseif (!empty($struk['item_ids'])) {
            $itemIds = $struk['item_ids'];
        }

        if (empty($itemIds)) {
            return redirect()->to('sirkulasi-pengembalian/create');
        }

        $items = $this->db->table('collectionloanitems as cli')
            ->select('cli.ID, cli.LoanDate, cli.DueDate, cli.ActualReturn, cli.LateDays, cli.CollectionLoan_id, cli.member_id, col.NomorBarcode, col.CallNumber, cat.Title, cat.Author')
            ->join('collections as col', 'col.ID = cli.Collection_id')
            ->join('catalogs as cat', 'cat.ID = col.Catalog_id')
            ->whereIn('cli.ID', $itemIds)
            ->get()->getResult();

        if (empty($items)) {
            return redirect()->to('sirkulasi-pengembalian/create');
        }

        $member = $this->db->table('members')
            ->where('ID', $items[0]->member_id)
            ->get()->getRow();

        $returnDate     = $struk['return_date'] ?? ($items[0]->ActualReturn ?: date('Y-m-d H:i:s'));
        $violationCount = 0;
        $totalDenda     = 0;

        if (isset($struk['violation_count']) && isset($struk['total_denda'])) {
            $violationCount = (int) $struk['violation_count'];
            $totalDenda     = (float) $struk['total_denda'];
        } else {
            foreach ($items as $it) {
                if (($it->LateDays ?? 0) > 0) {
                    $violationCount++;
                }
            }
            $dendaRow = $this->db->table('pelanggaran')
                ->selectSum('JumlahDenda', 'total')
                ->whereIn('CollectionLoanItem_id', $itemIds)
                ->get()->getRow();
            if ($dendaRow && $dendaRow->total) {
                $totalDenda = (float) $dendaRow->total;
            }
        }

        $perpusName = $this->db->table('settingparameters')
            ->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? 'Perpustakaan';
        $perpusNpp = $this->db->table('settingparameters')
            ->where('Name', 'NPPPerpustakaan')->get()->getRow()->Value ?? '';
        if ($perpusNpp === '') {
            $perpusNpp = $this->db->table('settingparameters')
                ->where('Name', 'NPP')->get()->getRow()->Value ?? '';
        }

        $loanId = $items[0]->CollectionLoan_id ?? '';
        $qrImage = '';
        try {
            $qrOpts  = new \chillerlan\QRCode\QROptions(['scale' => 6, 'imageBase64' => true]);
            $qrCode  = new \chillerlan\QRCode\QRCode($qrOpts);
            $qrVal   = site_url('sirkulasi-pengembalian/success?item_ids=' . implode(',', array_column($items, 'ID')));
            $qrImage = $qrCode->render($qrVal);
        } catch (\Throwable $e) {
            $qrImage = '';
        }

        $this->data['title']           = 'Struk Pengembalian';
        $this->data['member']          = $member;
        $this->data['items']           = $items;
        $this->data['loan_id']         = $loanId;
        $this->data['return_date']     = $returnDate;
        $this->data['violation_count'] = $violationCount;
        $this->data['total_denda']     = $totalDenda;
        $this->data['perpus_name']     = $perpusName;
        $this->data['perpus_npp']      = $perpusNpp;
        $this->data['qr_image']        = $qrImage;

        return view('Pengembalian\Views\success', $this->data);
    }

	public function getReturnHistory()
	{
		$limit = $this->request->getGet('limit') ?? 5;
		$offset = $this->request->getGet('offset') ?? 0;
		$member_id = $this->request->getGet('member_id'); // Menangkap member_id

		$query = $this->db->table('collectionloanitems cli')
			->select('cli.*, c.NomorBarcode, cat.Title, cat.Author')
			->join('collections c', 'c.ID = cli.Collection_id')
			->join('catalogs cat', 'cat.ID = c.Catalog_id', 'left')
			->where('cli.LoanStatus', 'Return');

		// Filter history jika member_id tersedia
		if (!empty($member_id)) {
			$query->where('cli.member_id', $member_id);
		}

		$history = $query->orderBy('cli.ActualReturn', 'DESC')
			->limit($limit, $offset)
			->get()->getResult();

		return $this->response->setJSON([
			'status' => 'success',
			'data' => $history
		]);
	}
}
