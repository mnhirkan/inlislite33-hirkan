<?php

namespace Perpanjangan\Controllers;

use \CodeIgniter\Files\File;

class Perpanjangan extends \Base\Controllers\BaseController
{
	public $auth;
	public $authorize;
	public $perpanjanganModel;
	public $uploadPath;
	public $modulePath;
	public $collectionModel;
	public $collectionLoanModel;
	public $collectionLoanItemModel;
	public $collectionLoanExtendModel;
	public $cart;

	function __construct()
	{
		$this->perpanjanganModel = new \Perpanjangan\Models\PerpanjanganModel();
		$this->collectionModel = new \Peminjaman\Models\CollectionModel();
		$this->collectionLoanModel = new \Peminjaman\Models\CollectionLoanModel();
		$this->collectionLoanItemModel = new \Peminjaman\Models\CollectionLoanItemModel();
		$this->collectionLoanExtendModel = new \Peminjaman\Models\CollectionLoanExtendModel();

		$this->uploadPath = ROOTPATH . 'public/uploads/';
		$this->modulePath = ROOTPATH . 'public/uploads/perpanjangan/';

		if (!file_exists($this->uploadPath)) {
			mkdir($this->uploadPath);
		}

		if (!file_exists($this->modulePath)) {
			mkdir($this->modulePath);
		}
		$this->cart = new \App\Libraries\Cart();



		helper('reference');
		helper('peminjaman');
		helper('perpanjangan');
	}
	public function index()
	{
		$carts = get_cart_extend();
		$this->data['carts'] = $carts;

		$this->data['title'] = 'Perpanjangan';
		echo view('Perpanjangan\Views\list', $this->data);
	}



	
public function create()
{
    $this->data['title'] = 'Perpanjangan Mandiri';
    $this->data['extend_days'] = (int)(get_setting_parameter('ExtendDaysPerpanjangan') ?? 7);
    return view('Perpanjangan\Views\add', $this->data);
}

public function checkBook()
{
    $rawInput = trim((string) $this->request->getPost('nomorBarcode'));

    if ($rawInput === '') {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Nomor barcode atau kode QR tidak boleh kosong']);
    }

    $db = db_connect();

    $loanIdFromQr = '';
    if (strpos($rawInput, 'loan_id=') !== false && preg_match('/[?&]loan_id=([^&#\s]+)/i', $rawInput, $m)) {
        $loanIdFromQr = urldecode($m[1]);
    }
    $cleanCode = ltrim($rawInput, '#');
    $targetLoanId = $loanIdFromQr ?: $cleanCode;

    // 1. Cek berdasarkan CollectionLoan_id (No. Transaksi / QR Struk)
    $scannedItem = $db->table('collectionloanitems cli')
        ->select('cli.CollectionLoan_id, cli.member_id, m.Fullname')
        ->join('members m', 'm.ID = cli.member_id', 'left')
        ->where('cli.CollectionLoan_id', $targetLoanId)
        ->where('cli.LoanStatus', 'Loan')
        ->where('cli.ActualReturn IS NULL')
        ->get()->getRow();

    // 2. Jika belum ketemu, cari berdasarkan NomorBarcode koleksi
    if (!$scannedItem) {
        $scannedItem = $db->table('collections c')
            ->select('cli.CollectionLoan_id, cli.member_id, m.Fullname')
            ->join('collectionloanitems cli', 'cli.Collection_id = c.ID AND cli.LoanStatus = "Loan" AND cli.ActualReturn IS NULL', 'inner')
            ->join('members m', 'm.ID = cli.member_id', 'left')
            ->where('c.NomorBarcode', $cleanCode)
            ->get()->getRow();
    }

    if (!$scannedItem) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Buku atau transaksi tidak ditemukan atau tidak sedang dalam status pinjam']);
    }

    // Ambil semua buku dalam transaksi yang sama
    $allItems = $db->table('collectionloanitems cli')
        ->select('cli.*, c.NomorBarcode, cat.Title, cat.Author')
        ->join('collections c', 'c.ID = cli.Collection_id')
        ->join('catalogs cat', 'cat.ID = c.Catalog_id', 'left')
        ->where('cli.CollectionLoan_id', $scannedItem->CollectionLoan_id)
        ->where('cli.LoanStatus', 'Loan')
        ->where('cli.ActualReturn IS NULL')
        ->get()->getResult();

    $today          = new \DateTime();
    $formattedItems = [];
    $rule           = $this->getMemberExtendRule((int) $scannedItem->member_id);
    $maxExtend      = $rule['max_extend'];

    foreach ($allItems as $item) {
        $extendCount = $db->table('collectionloanextends')
            ->where('CollectionLoanItem_id', $item->ID)
            ->where('active', 1)
            ->countAllResults();

        $dueDate   = new \DateTime($item->DueDate);
        $isOverdue = $today > $dueDate;
        $canExtend = ($maxExtend === null) ? true : ($extendCount < $maxExtend);

        $formattedItems[] = [
            'id'            => $item->ID,
            'collection_id' => $item->Collection_id,
            'title'         => $item->Title,
            'author'        => $item->Author,
            'barcode'       => $item->NomorBarcode,
            'loan_date'     => $item->LoanDate,
            'due_date'      => $item->DueDate,
            'extend_count'  => $extendCount,
            'can_extend'    => $canExtend,
            'is_overdue'    => $isOverdue,
            'days_overdue'  => $isOverdue ? $today->diff($dueDate)->days : 0,
        ];
    }

    return $this->response->setJSON([
        'status' => 'success',
        'data'   => [
            'member_id'          => $scannedItem->member_id,
            'member_name'        => $scannedItem->Fullname,
            'collection_loan_id' => $scannedItem->CollectionLoan_id,
            'extend_days'        => $rule['extend_days'],
            'max_extend'         => $maxExtend,
            'jenis_anggota'      => $rule['jenis_anggota'],
            'items'              => $formattedItems
        ]
    ]);
}

private function getMemberExtendRule(int $memberId): array
{
    $db = db_connect();
    $row = $db->table('members m')
        ->select('ja.jenisanggota, ja.DayPerpanjang, ja.CountPerpanjang')
        ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
        ->where('m.ID', $memberId)
        ->get()->getRow();

    $defaultDays = (int) (get_setting_parameter('ExtendDaysPerpanjangan') ?? 7);
    $extendDays  = ($row && (int) ($row->DayPerpanjang ?? 0) > 0) ? (int) $row->DayPerpanjang : $defaultDays;
    $maxExtend   = ($row && $row->CountPerpanjang !== null && $row->CountPerpanjang !== '') ? (int) $row->CountPerpanjang : null;

    return [
        'extend_days'   => $extendDays,
        'max_extend'    => $maxExtend,
        'jenis_anggota' => $row->jenisanggota ?? '-',
    ];
}

public function processExtend()
{
    try {
        $itemIdsJson = $this->request->getPost('item_ids');

        if (empty($itemIdsJson)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tidak ada buku yang dipilih untuk diperpanjang']);
        }

        $itemIds = json_decode($itemIdsJson, true);
        if (!is_array($itemIds) || count($itemIds) === 0) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Format data tidak valid']);
        }

        $db = db_connect();
        $db->transStart();

        $loanItems = $db->table('collectionloanitems cli')
            ->select('cli.*, cat.Title')
            ->join('collections c', 'c.ID = cli.Collection_id', 'left')
            ->join('catalogs cat', 'cat.ID = c.Catalog_id', 'left')
            ->whereIn('cli.ID', $itemIds)
            ->where('cli.LoanStatus', 'Loan')
            ->where('cli.ActualReturn IS NULL')
            ->get()->getResult();

        if (count($loanItems) === 0) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Buku tidak ditemukan atau sudah dikembalikan']);
        }

        $rule       = $this->getMemberExtendRule((int) $loanItems[0]->member_id);
        $extendDays = $rule['extend_days'];
        $maxExtend  = $rule['max_extend'];

        foreach ($loanItems as $item) {
            if ($maxExtend !== null) {
                $curCount = $db->table('collectionloanextends')
                    ->where('CollectionLoanItem_id', $item->ID)
                    ->where('active', 1)
                    ->countAllResults();
                if ($curCount >= $maxExtend) {
                    $db->transRollback();
                    $title = $item->Title ?: ('ID #' . $item->ID);
                    $msg   = $maxExtend === 0
                        ? "Jenis anggota {$rule['jenis_anggota']} tidak diperbolehkan melakukan perpanjangan."
                        : "Buku \"{$title}\" sudah mencapai batas maksimal perpanjangan ({$maxExtend}x) untuk jenis anggota {$rule['jenis_anggota']}.";
                    return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
                }
            }
        }

        $extendDate       = date('Y-m-d H:i:s');
        $extendedCount    = 0;
        $collectionLoanId = null;
        $memberId         = null;

        foreach ($loanItems as $item) {
            if (!$collectionLoanId) $collectionLoanId = $item->CollectionLoan_id;
            if (!$memberId)         $memberId         = $item->member_id;

            // Hitung DueDate baru dari DueDate saat ini
            $currentDueDate = new \DateTime($item->DueDate);
            $newDueDate     = clone $currentDueDate;
            $newDueDate->modify('+' . $extendDays . ' days');

            // Insert ke collectionloanextends
            $db->table('collectionloanextends')->insert([
                'CollectionLoan_id'     => $item->CollectionLoan_id,
                'CollectionLoanItem_id' => $item->ID,
                'Collection_id'         => $item->Collection_id,
                'Member_id'             => $item->member_id,
                'DateExtend'            => $extendDate,
                'DueDateExtend'         => $newDueDate->format('Y-m-d H:i:s'),
                'CreateBy'              => user_id(),
                'CreateDate'            => $extendDate,
                'CreateTerminal'        => $this->request->getIPAddress(),
                'active'                => 1,
            ]);

            // Update DueDate di collectionloanitems
            $db->table('collectionloanitems')
                ->where('ID', $item->ID)
                ->update([
                    'DueDate'        => $newDueDate->format('Y-m-d H:i:s'),
                    'UpdateBy'       => user_id(),
                    'UpdateDate'     => $extendDate,
                    'UpdateTerminal' => $this->request->getIPAddress()
                ]);

            $extendedCount++;
        }

        // Update ExtendCount di tabel induk
        if ($extendedCount > 0 && $collectionLoanId) {
            $db->table('collectionloans')
                ->where('ID', $collectionLoanId)
                ->set('ExtendCount', 'ExtendCount + ' . $extendedCount, false)
                ->set('UpdateBy',       user_id())
                ->set('UpdateDate',     $extendDate)
                ->set('UpdateTerminal', $this->request->getIPAddress())
                ->update();
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Terjadi kesalahan saat memproses database']);
        }

        session()->set('struk_perpanjangan', [
            'item_ids'       => $itemIds,
            'extend_days'    => $extendDays,
            'extend_date'    => $extendDate,
        ]);

        return $this->response->setJSON([
            'status'    => 'success',
            'message'   => "<b>$extendedCount buku</b> berhasil diperpanjang selama <b>$extendDays hari</b>!",
            'struk_url' => base_url('sirkulasi-perpanjangan/success?item_ids=' . implode(',', $itemIds)),
            'data'      => ['member_id' => $memberId, 'extended_count' => $extendedCount]
        ]);

    } catch (\Exception $e) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'System Error: ' . $e->getMessage()]);
    }
}

public function success()
{
    $struk     = session()->get('struk_perpanjangan');
    $getItemId = $this->request->getGet('item_id');
    $getItems  = $this->request->getGet('item_ids');
    $getLoanId = $this->request->getGet('loan_id');
    $db        = db_connect();

    $itemIds = [];
    if (!empty($getItems)) {
        $itemIds = array_filter(array_map('intval', explode(',', (string) $getItems)));
    } elseif (!empty($getItemId)) {
        $itemIds = [(int) $getItemId];
    } elseif (!empty($getLoanId)) {
        $rows = $db->table('collectionloanextends cle')
            ->select('cle.CollectionLoanItem_id')
            ->join('collectionloanitems cli', 'cli.ID = cle.CollectionLoanItem_id', 'left')
            ->groupStart()
                ->where('cle.CollectionLoan_id', $getLoanId)
                ->orWhere('cli.CollectionLoan_id', $getLoanId)
            ->groupEnd()
            ->get()->getResultArray();
        $itemIds = array_values(array_unique(array_column($rows, 'CollectionLoanItem_id')));
    } elseif (!empty($struk['item_ids'])) {
        $itemIds = $struk['item_ids'];
    }

    if (empty($itemIds)) {
        return redirect()->to('sirkulasi-perpanjangan/create');
    }

    // Get the latest extend record per item (MAX ID per CollectionLoanItem_id)
    $maxIds = $db->table('collectionloanextends')
        ->select('MAX(ID) as max_id')
        ->groupStart()
            ->whereIn('CollectionLoanItem_id', $itemIds)
            ->orWhereIn('ID', $itemIds)
        ->groupEnd()
        ->groupBy('CollectionLoanItem_id')
        ->get()->getResultArray();
    $maxIdList = array_column($maxIds, 'max_id');

    $items = [];
    if (!empty($maxIdList)) {
        $items = $db->table('collectionloanextends as ce')
            ->select('ce.ID, ce.CollectionLoan_id, ce.CollectionLoanItem_id, ce.DateExtend, ce.DueDateExtend, ce.Member_id, col.NomorBarcode, col.CallNumber, cat.Title, cat.Author')
            ->join('collections as col', 'col.ID = ce.Collection_id')
            ->join('catalogs as cat', 'cat.ID = col.Catalog_id')
            ->whereIn('ce.ID', $maxIdList)
            ->get()->getResult();
    }

    if (empty($items)) {
        return redirect()->to('sirkulasi-perpanjangan/create');
    }

    $member = $db->table('members')->where('ID', $items[0]->Member_id)->get()->getRow();

    $extendDays = $struk['extend_days'] ?? (int) (get_setting_parameter('ExtendDaysPerpanjangan') ?? 7);
    $extendDate = $struk['extend_date'] ?? ($items[0]->DateExtend ?? date('Y-m-d H:i:s'));
    $loanId     = $items[0]->CollectionLoan_id ?? ($getLoanId ?? '');

    $perpusName = $db->table('settingparameters')
        ->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? 'Perpustakaan';
    $perpusNpp = $db->table('settingparameters')
        ->where('Name', 'NPPPerpustakaan')->get()->getRow()->Value ?? '';
    if ($perpusNpp === '') {
        $perpusNpp = $db->table('settingparameters')
            ->where('Name', 'NPP')->get()->getRow()->Value ?? '';
    }

    $qrImage = '';
    try {
        $qrOpts  = new \chillerlan\QRCode\QROptions(['scale' => 6, 'imageBase64' => true]);
        $qrCode  = new \chillerlan\QRCode\QRCode($qrOpts);
        $qrVal   = $loanId
            ? site_url('sirkulasi-perpanjangan/success?loan_id=' . urlencode((string) $loanId))
            : site_url('sirkulasi-perpanjangan/success?item_ids=' . implode(',', array_column($items, 'CollectionLoanItem_id')));
        $qrImage = $qrCode->render($qrVal);
    } catch (\Throwable $e) {
        $qrImage = '';
    }

    $this->data['title']       = 'Struk Perpanjangan';
    $this->data['member']      = $member;
    $this->data['items']       = $items;
    $this->data['loan_id']     = $loanId;
    $this->data['extend_days'] = $extendDays;
    $this->data['extend_date'] = $extendDate;
    $this->data['perpus_name'] = $perpusName;
    $this->data['perpus_npp']  = $perpusNpp;
    $this->data['qr_image']    = $qrImage;

    return view('Perpanjangan\Views\success', $this->data);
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
        $saved   = $emailLib->saveReceiptImage($imageBase64, 'struk-perpanjang', $idLabel);
        return $this->response->setJSON([
            'success'   => (bool) $saved,
            'image_url' => $saved['url'] ?? null,
            'filename'  => $saved['filename'] ?? null,
        ]);
    }

    if (empty($itemIds) || !$memberId) {
        return $this->response->setJSON(['success' => false, 'message' => 'Data tidak lengkap.']);
    }

    $db     = db_connect();
    $member = $db->table('members')->where('ID', $memberId)->get()->getRow();
    if (!$member) {
        return $this->response->setJSON(['success' => false, 'message' => 'Data anggota tidak ditemukan.']);
    }

    $items = $db->table('collectionloanextends as ce')
        ->select('ce.ID, ce.DateExtend, ce.DueDateExtend, col.NomorBarcode, col.CallNumber, cat.Title, cat.Author')
        ->join('collections as col', 'col.ID = ce.Collection_id')
        ->join('catalogs as cat', 'cat.ID = col.Catalog_id')
        ->groupStart()
            ->whereIn('ce.ID', $itemIds)
            ->orWhereIn('ce.CollectionLoanItem_id', $itemIds)
        ->groupEnd()
        ->get()->getResult();

    $result = $emailLib->sendStrukPerpanjanganEmail($member, $items, $imageBase64);

    return $this->response->setJSON($result);
}

public function getExtendHistory()
{
    $limit     = $this->request->getGet('limit') ?? 5;
    $offset    = $this->request->getGet('offset') ?? 0;
    $member_id = $this->request->getGet('member_id');

    $db    = db_connect();
    $query = $db->table('collectionloanextends cle')
        ->select('cle.*, c.NomorBarcode, cat.Title, cat.Author')
        ->join('collectionloanitems cli', 'cli.ID = cle.CollectionLoanItem_id')
        ->join('collections c', 'c.ID = cle.Collection_id')
        ->join('catalogs cat', 'cat.ID = c.Catalog_id', 'left')
        ->where('cle.active', 1);

    if (!empty($member_id)) {
        $query->where('cle.Member_id', $member_id);
    }

    $history = $query->orderBy('cle.DateExtend', 'DESC')
        ->limit($limit, $offset)
        ->get()->getResult();

    return $this->response->setJSON(['status' => 'success', 'data' => $history]);
}

}
