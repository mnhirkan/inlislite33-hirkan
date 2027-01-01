<?php

namespace Peminjaman\Controllers;

use \CodeIgniter\Files\File;

class Peminjaman extends \Base\Controllers\BaseController
{
	public $auth;
	public $authorize;
	public $peminjamanModel;
	public $uploadPath;
	public $modulePath;
	public $collectionModel;
	public $collectionLoanModel;
	public $collectionLoanItemModel;
	public $cart;
	public $db;
    public $settingModel;

	function __construct()
	{
		$this->peminjamanModel = new \Peminjaman\Models\PeminjamanModel();
		$this->collectionModel = new \Peminjaman\Models\CollectionModel();
        $this->settingModel = new \PenomoranKoleksi\Models\PenomoranKoleksiModel();
		$this->collectionLoanModel = new \Peminjaman\Models\CollectionLoanModel();
		$this->collectionLoanItemModel = new \Peminjaman\Models\CollectionLoanItemModel();
		$this->cart = new \App\Libraries\Cart();
		$this->uploadPath = ROOTPATH . 'public/uploads/';
		$this->db=db_connect();
		$this->modulePath = ROOTPATH . 'public/uploads/peminjaman/';

		if (!file_exists($this->uploadPath)) {
			mkdir($this->uploadPath);
		}

		if (!file_exists($this->modulePath)) {
			mkdir($this->modulePath);
		}
		$this->cart = new \App\Libraries\Cart();

		helper('reference');
		helper('peminjaman');
		helper('member');
		helper('menu');
	}

	//mandiri
	public function mandiri()
	{
		$this->data['title'] = 'Peminjaman Mandiri';
		echo view('Peminjaman\Views\mandiri\index', $this->data);
	}


	public function index()
	{
		// $carts = json_decode(json_encode($this->cart->contents()), FALSE);
		// $carts_arr = get_object_array($carts,'id');

		// dd($carts_arr);
		$this->data['title'] = 'Daftar Peminjaman';
		echo view('Peminjaman\Views\list', $this->data);
	}

	public function create_loan(){
		
		echo view('Peminjaman\Views\create_loan');
	}



public function create()
{
    $this->data['title'] = 'Tambah Peminjaman';
        // Get parameters from URL
        $memberNo = $this->request->getGet('MemberNo');
        $nomorBarcode = $this->request->getGet('NomorBarcode');

        
        // Initialize data
        $this->data['memberNo'] = $memberNo;
        $this->data['nomorBarcode'] = $nomorBarcode;
        $this->data['memberData'] = null;
        $this->data['bookData'] = null;
        $this->data['selectedBooks'] = [];
        $this->data['currentBooks'] = [];
        $this->data['loanHistory'] = [];
        $this->data['errorMessage'] = '';
        $this->data['successMessage'] = '';
        
        
        // Process member validation
        if ($memberNo) {
          
            $memberResult = $this->validateMember($memberNo);
          
            if ($memberResult['success']) {
                $this->data['memberData'] = $memberResult['data'];
                $this->data['warningMessage'] = $memberResult['warning'] ?? '';
                $this->data['currentBooks'] = $memberResult['data']['current_books'] ?? [];
                $this->data['loanHistory'] = $memberResult['data']['loan_history'] ?? [];
                
                // Get current selected books from session
                $sessionKey = 'self_loan_books_' . $memberResult['data']['id'];
                $this->data['selectedBooks'] = $this->session->get($sessionKey) ?? [];
                
                // Process book validation if barcode provided (only if quota not full)
                if ($nomorBarcode && !$memberResult['data']['quota_full']) {
                    $bookResult = $this->validateBook($nomorBarcode, $memberResult['data']);
                    if ($bookResult['success']) {
                        // Add book to session
                        $this->addBookToSession($bookResult['data'], $sessionKey);
                        $this->data['selectedBooks'] = $this->session->get($sessionKey);
                        $this->data['successMessage'] = 'Buku "' . $bookResult['data']['title'] . '" berhasil ditambahkan';
                        
                        // Redirect to remove barcode from URL
                        return redirect()->to('sirkulasi-peminjaman/create?MemberNo=' . urlencode($memberNo));
                    } else {
                        $this->data['errorMessage'] = $bookResult['message'];
                    }
                }
            } else {
                $this->data['errorMessage'] = $memberResult['message'];
            }
        }
        
        return view('Peminjaman\Views\add', $this->data);
}

 private function validateMember($memberNo)
    {
    try {
        // Clean and validate member number
        $memberNo = trim($memberNo);
        if (empty($memberNo)) {
            return ['success' => false, 'message' => 'Nomor anggota harus diisi'];
        }
        // Query member data
        $member = $this->db->table('members as m')
            ->select('m.ID, m.MemberNo, m.Fullname, m.Email, m.Phone, 
                     m.StatusAnggota_id, m.EndDate, m.JenisAnggota_id, m.Branch_id, m.PhotoUrl,
                     ja.jenisanggota as JenisAnggota_name, ja.MaxLoanDays, ja.MaxPinjamKoleksi,
                     sa.Nama as StatusAnggota_name')
            ->join('jenis_anggota as ja', 'ja.ID = m.JenisAnggota_id', 'left')
            ->join('status_anggota as sa', 'sa.ID = m.StatusAnggota_id', 'left')
            ->where('m.MemberNo', $memberNo)
            ->get()
            ->getRow();
        if (!$member) {
            return ['success' => false, 'message' => 'Anggota tidak ditemukan atau tidak aktif'];
        }
        
        // Check member status
        if ($member->StatusAnggota_id != 3) { // Assuming 3 = active status
            return ['success' => false, 'message' => 'Status anggota tidak aktif'];
        }
        
        // Check membership expiry
        if ($member->EndDate && strtotime($member->EndDate) < time()) {
            return ['success' => false, 'message' => 'Keanggotaan sudah berakhir'];
        }

        // Check active suspension (Jenis Denda Suspend)
        $suspends = $this->db->table('pelanggaran')
            ->select('JumlahSuspend, CreateDate')
            ->where('Member_id', $member->ID)
            ->where('JumlahSuspend >', 0)
            ->where('active', 1)
            ->get()
            ->getResult();
        foreach ($suspends as $sp) {
            $start = strtotime($sp->CreateDate);
            $end   = strtotime('+' . (int)$sp->JumlahSuspend . ' days', $start);
            if (time() <= $end) {
                return ['success' => false, 'message' => 'Anggota sedang dalam masa suspend sampai ' . date('d/m/Y', $end)];
            }
        }
        
        // Get current location from cookie
        $locationId = $this->request->getCookie('Location_id');
        
        // Check member location authorization
        $member_loc = $this->db->table('memberloanauthorizelocation')
            ->select('LocationLoan_id')
            ->where('Member_id', $member->ID)
            ->get()
            ->getResult();
        
        $member_loc_arr = [];
        foreach ($member_loc as $loc) {
            $member_loc_arr[] = $loc->LocationLoan_id;
        }
        if (!empty($member_loc_arr)) {
            // Get location library ID from current location
            $current_location = $this->db->table('locations')
                ->select('LocationLibrary_id')
                ->where('ID', $locationId)
                ->get()
                ->getRow();
            
            if ($current_location && !in_array($current_location->LocationLibrary_id, $member_loc_arr)) {
                return ['success' => false, 'message' => 'Anda tidak memiliki akses peminjaman di lokasi ini, silahkan hubungi petugas'];
            }
        }
        
    
        // Get current loans count
        $currentLoans = $this->db->table('collectionloanitems')
            ->where('member_id', $member->ID)
            ->where('LoanStatus', 'Loan')
            ->countAllResults();
          
        
        
        // Get loan configuration based on priority
        $loan_config = $this->getLoanConfiguration($member, []);
        $maxLoans = $loan_config['max_pinjam_koleksi'];
        $loanDays = $loan_config['max_loan_days'];
        $configSource = $loan_config['source'];
        
        $remainingLoans = $maxLoans - $currentLoans;
        
        // Get current borrowed books list (buku yang sedang dipinjam sebelumnya)
        $currentBooks = $this->db->table('collectionloanitems as cli')
            ->select('cli.ID as loan_item_id, cli.CollectionLoan_id, cli.LoanDate, cli.DueDate, cli.ActualReturn, cli.LateDays, cli.LoanStatus,
                      c.ID as collection_id, c.NomorBarcode,
                      cat.Title, cat.Author, cat.PublishYear, cat.CallNumber, cat.Publisher')
            ->join('collections as c', 'c.ID = cli.Collection_id', 'left')
            ->join('catalogs as cat', 'cat.ID = c.Catalog_id', 'left')
            ->where('cli.member_id', $member->ID)
            ->where('cli.LoanStatus', 'Loan')
            ->orderBy('cli.LoanDate', 'DESC')
            ->get()
            ->getResultArray();

        $todayTime = strtotime(date('Y-m-d'));
        foreach ($currentBooks as &$cb) {
            $dueTime = strtotime(date('Y-m-d', strtotime($cb['DueDate'])));
            $diffDays = (int) round(($dueTime - $todayTime) / 86400);
            $cb['days_left'] = $diffDays;
            $cb['is_overdue'] = $diffDays < 0;
            $cb['late_days'] = $diffDays < 0 ? abs($diffDays) : 0;
        }
        unset($cb);

        // Get loan history list (riwayat peminjaman sebelumnya yang sudah selesai/dikembalikan)
        $loanHistory = $this->db->table('collectionloanitems as cli')
            ->select('cli.ID as loan_item_id, cli.CollectionLoan_id, cli.LoanDate, cli.DueDate, cli.ActualReturn, cli.LateDays, cli.LoanStatus,
                      c.NomorBarcode,
                      cat.Title, cat.Author, cat.PublishYear, cat.CallNumber, cat.Publisher')
            ->join('collections as c', 'c.ID = cli.Collection_id', 'left')
            ->join('catalogs as cat', 'cat.ID = c.Catalog_id', 'left')
            ->where('cli.member_id', $member->ID)
            ->where('cli.LoanStatus', 'Return')
            ->orderBy('cli.ActualReturn', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();
        
        // Build member data
        $memberData = [
            'id' => $member->ID,
            'member_no' => $member->MemberNo,
            'fullname' => $member->Fullname,
            'email' => $member->Email,
            'phone' => $member->Phone,
            'photo_url' => $member->PhotoUrl ?? '',
            'current_loans' => $currentLoans,
            'max_loans' => $maxLoans,
            'remaining_loans' => $remainingLoans,
            'loan_days' => $loanDays,
            'branch_id' => $member->Branch_id,
            'config_source' => $configSource,
            'member_object' => $member,
            'authorized_locations' => $member_loc_arr,
            'jenis_anggota_id' => $member->JenisAnggota_id,
            'jenis_anggota_name' => $member->JenisAnggota_name,
            'status_anggota_id' => $member->StatusAnggota_id,
            'status_anggota_name' => $member->StatusAnggota_name,
            'end_date' => $member->EndDate,
            'quota_full' => $remainingLoans <= 0,
            'current_books' => $currentBooks,
            'loan_history' => $loanHistory
        ];
        
        // If quota full, return with data + error message (view will show quota full UI)
        if ($remainingLoans <= 0) {
            return [
                'success' => true,
                'data' => $memberData,
                'warning' => 'Kuota peminjaman sudah penuh (' . $currentLoans . '/' . $maxLoans . ' dari ' . $configSource . ')'
            ];
        }
        
        return [
            'success' => true,
            'data' => $memberData
        ];
        
   } catch (\Exception $e) {
    log_message('error', 'Member validation error: ' . $e->getMessage());
    
    // Mengembalikan pesan error asli dari sistem
    return [
        'success' => false, 
        'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage() . ' di baris ' . $e->getLine()
    ];
}
    }
    
    private function validateBook($barcode, $memberData)
    {
        try {
            // Clean barcode
            $barcode = trim($barcode);
            if (empty($barcode)) {
                return ['success' => false, 'message' => 'Barcode harus diisi'];
            }
            
            // Check if book already in session
            $sessionKey = 'self_loan_books_' . $memberData['id'];
            $selectedBooks = $this->session->get($sessionKey) ?? [];
            
            foreach ($selectedBooks as $book) {
                if ($book['barcode'] === $barcode) {
                    return ['success' => false, 'message' => 'Buku sudah ditambahkan ke daftar'];
                }
            }
            
            // Query collection data
            $collection = $this->db->table('collections as col')
                ->select('col.*, cat.Title, cat.Author, cat.Publisher, cat.PublishYear, cat.Worksheet_id,
                         loc.Name as Location_name, stat.Name as Status_name')
                ->join('catalogs as cat', 'cat.ID = col.Catalog_id', 'left')
                ->join('locations as loc', 'loc.ID = col.Location_id', 'left')
                ->join('collectionstatus as stat', 'stat.ID = col.Status_id', 'left')
                ->join('collectionrules as rule', 'rule.ID = col.Rule_id', 'left')
                ->where('col.NomorBarcode', $barcode)
                ->get()
                ->getRow();
            if (!$collection) {
                return ['success' => false, 'message' => 'Koleksi dengan barcode "' . $barcode . '" tidak ditemukan'];
            }
            
            // Create simulated cart for loan configuration check
            $simulatedCart = $selectedBooks;
            $simulatedCart[] = (object)[
                'options' => (object)[
                    'collection' => $collection,
                    'catalog' => (object)['Worksheet_id' => $collection->Worksheet_id],
                    'member' => $memberData['member_object']
                ]
            ];
            
            // Get updated loan configuration with new book
            $loan_config = $this->getLoanConfiguration($memberData['member_object'], $simulatedCart);
            $maxLoans = $loan_config['max_pinjam_koleksi'];
            $configSource = $loan_config['source'];
            
            // Check loan limit with new configuration
            $totalAfterAdd = count($selectedBooks) + 1 + $memberData['current_loans'];
            if ($totalAfterAdd > $maxLoans) {
                $available_slots = $maxLoans - ($memberData['current_loans'] + count($selectedBooks));
                $available_slots = max(0, $available_slots);
                return ['success' => false, 'message' => 'Melebihi limit peminjaman (' . $maxLoans . ' dari ' . $configSource . '). Tersisa ' . $available_slots . ' slot'];
            }
            
            // Check if collection can be loaned
            if ($collection->Rule_id != 1) {
                return ['success' => false, 'message' => 'Koleksi ini tidak dapat dipinjam'];
            }
        
            // Check collection status (assuming status_id 1 = available)
            if ($collection->Status_id != 1) {
                return ['success' => false, 'message' => 'Koleksi sedang tidak tersedia untuk dipinjam'];
            }
          
            // Check if already loaned
            $existingLoan = $this->db->table('collectionloanitems')
                ->where('Collection_id', $collection->ID)
                ->where('LoanStatus', 'Loan')
                ->get()
                ->getRow();
            
            if ($existingLoan) {
                return ['success' => false, 'message' => 'Koleksi sedang dipinjam oleh anggota lain'];
            }

            // Check member category authorization
            // Get member category authorization from database
            $member_cat_check = $this->db->table('memberloanauthorizecategory')
                ->where('Member_id', $memberData['id'])
                ->where('CategoryLoan_id', $collection->Category_id)
                ->get()
                ->getRow();
            
            // If member has category authorization records, check if this category is allowed
            $has_category_auth = $this->db->table('memberloanauthorizecategory')
                ->where('Member_id', $memberData['id'])
                ->countAllResults();
            
            if ($has_category_auth > 0 && !$member_cat_check) {
                return ['success' => false, 'message' => 'Anda tidak memiliki akses peminjaman pada jenis bahan pustaka ini'];
            }
            
            return [
                'success' => true,
                'data' => [
                    'id' => $collection->ID,
                    'barcode' => $collection->NomorBarcode,
                    'call_number' => $collection->CallNumber,
                    'title' => $collection->Title,
                    'author' => $collection->Author ?: 'Tidak diketahui',
                    'publisher' => $collection->Publisher ?: 'Tidak diketahui',
                    'publish_year' => $collection->PublishYear ?: '',
                    'location' => $collection->Location_name,
                    'Location_Library_id' => $collection->Location_Library_id,
                    'worksheet_id' => $collection->Worksheet_id
                ]
            ];
            
        } catch (\Exception $e) {
            log_message('error', 'Book validation error: ' . $e->getMessage());
            return ['success' => false,  'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage() . ' di baris ' . $e->getLine()];
        }
    }
private function getLoanConfiguration($member, $carts)
{
    $today = new \DateTime();
    $day_index = $today->format('N'); // 1=Monday, 7=Sunday
    
    // 1. Check peminjaman_hari (Day-based rules) - Highest Priority
    $day_rule = $this->db->table('peraturan_peminjaman_hari')
        ->where('DayIndex', $day_index)
        ->where('active', 1)
        ->get()
        ->getRow();
        
    if ($day_rule) {
        return [
            'max_loan_days' => $day_rule->MaxLoanDays,
            'max_pinjam_koleksi' => $day_rule->MaxPinjamKoleksi,
            'source' => 'Peraturan Hari (' . $this->getDayName($day_index) . ')'
        ];
    }
    
    // 2. Check peminjaman_tanggal (Date range rules)
    $today_formatted = $today->format('Y-m-d H:i:s');
    $date_rule = $this->db->table('peraturan_peminjaman_tanggal')
        ->where('TanggalAwal <=', $today_formatted)
        ->where('TanggalAkhir >=', $today_formatted)
        ->where('active', 1)
        ->get()
        ->getRow();
        
    if ($date_rule) {
        return [
            'max_loan_days' => $date_rule->MaxLoanDays,
            'max_pinjam_koleksi' => $date_rule->MaxPinjamKoleksi,
            'source' => 'Peraturan Tanggal'
        ];
    }
    
    // 3. Check jenis bahan pustaka (Material type - worksheets)
    $worksheet_limits = $this->getWorksheetLimits($carts);
    if ($worksheet_limits) {
        // Check if current loan exceeds worksheet limit
        $current_loan_count = get_loan_count($member->ID);
        $total_requested = count($carts) + $current_loan_count;
        
        if ($total_requested > $worksheet_limits['max_pinjam_koleksi']) {
            // Return worksheet limit for validation
            return [
                'max_loan_days' => $worksheet_limits['max_loan_days'],
                'max_pinjam_koleksi' => $worksheet_limits['max_pinjam_koleksi'],
                'source' => 'Jenis Bahan Pustaka (' . ($worksheet_limits['worksheet_name'] ?? 'Unknown') . ')'
            ];
        }
    }
    
    // 4. Default to jenis_anggota (Member type) - Lowest Priority
    $jenis_anggota = get_ref_single('jenis_anggota', 'id="' . $member->JenisAnggota_id . '"', 'data');
    
    return [
        'max_loan_days' => $jenis_anggota->MaxLoanDays ?? 3,
        'max_pinjam_koleksi' => $jenis_anggota->MaxPinjamKoleksi ?? 1000,
        'source' => 'Jenis Anggota (' . $jenis_anggota->jenisanggota . ')'
    ];
}

  private function addBookToSession($bookData, $sessionKey)
    {
        $selectedBooks = $this->session->get($sessionKey) ?? [];
        $selectedBooks[] = $bookData;
        $this->session->set($sessionKey, $selectedBooks);
    }
    
    public function removeBook()
    {
        $memberNo = $this->request->getGet('MemberNo');
        $bookIndex = $this->request->getGet('index');
        
        if (!$memberNo || !is_numeric($bookIndex)) {
            return redirect()->to('/sirkulasi-peminjaman/create');
        }
        
        // Get member data to create session key
        $memberResult = $this->validateMember($memberNo);
        if (!$memberResult['success']) {
            return redirect()->to('/sirkulasi-peminjaman/create');
        }
        
        $sessionKey = 'self_loan_books_' . $memberResult['data']['id'];
        $selectedBooks = $this->session->get($sessionKey) ?? [];
        
        if (isset($selectedBooks[$bookIndex])) {
            unset($selectedBooks[$bookIndex]);
            $selectedBooks = array_values($selectedBooks); // Re-index array
            $this->session->set($sessionKey, $selectedBooks);
        }
        
        return redirect()->to('/sirkulasi-peminjaman/create?MemberNo=' . urlencode($memberNo));
    }
/**
 * Get worksheet limits for collections in cart
 */
private function getWorksheetLimits($carts)
{
    if (empty($carts)) {
        return null;
    }
    
	// Ambil Catalog_id dari collections
	$catalog_ids = [];
	foreach ($carts as $cart) {
		if (isset($cart->options->collection->Catalog_id)) {
			$catalog_ids[] = $cart->options->collection->Catalog_id;
		}
	}

	// Query ke tabel catalogs untuk mendapatkan Worksheet_id
	$catalogs = $this->db->table('catalogs')
		->select('Worksheet_id')
		->whereIn('ID', array_unique($catalog_ids))
		->where('Worksheet_id IS NOT NULL')
		->get()
		->getResult();

	// Ambil worksheet_ids dari hasil query catalogs
	$worksheet_ids = [];
	foreach ($catalogs as $catalog) {
		if ($catalog->Worksheet_id) {
			$worksheet_ids[] = $catalog->Worksheet_id;
		}
	}
    
    if (empty($worksheet_ids)) {
        return null;
    }
    
    // Get the most restrictive worksheet rule
    $worksheet = $this->db->table('worksheets')
        ->whereIn('ID', array_unique($worksheet_ids))
        ->where('active', 1)
        ->where('MaxPinjamKoleksi >', 0) // Only consider worksheets with limits
        ->orderBy('MaxPinjamKoleksi', 'ASC') // Most restrictive first
        ->get()
        ->getRow();
    
    if ($worksheet) {
        return [
            'max_loan_days' => $worksheet->MaxLoanDays,
            'max_pinjam_koleksi' => $worksheet->MaxPinjamKoleksi
        ];
    }
    
    return null;
}

/**
 * Get day name from day index
 */
private function getDayName($day_index)
{
    $days = [
        1 => 'Senin',
        2 => 'Selasa', 
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu'
    ];
    
    return $days[$day_index] ?? 'Unknown';
}

	public function delete(int $id = 0)
	{
		if (!$id) {
			set_message('toastr_msg', 'Sorry you have to provide parameter (id)');
			set_message('toastr_type', 'error');
			return redirect()->to('sirkulasi-peminjaman');
		}

		$cli = $this->collectionLoanItemModel->find($id);
		$cli_delete = $this->collectionLoanItemModel->delete($id);
		if ($cli_delete) {
			$cl = $this->collectionLoanModel->find($cli->CollectionLoan_id);
			$this->collectionLoanModel->update($cli->CollectionLoan_id, [
				'CollectionCount' => $cl->CollectionCount - 1,
				'UpdateBy' => user_id(),
				'UpdateTerminal' => $this->request->getIPAddress(),
			]);

			set_message('toastr_msg', 'Peminjaman berhasil dihapus');
			set_message('toastr_type', 'success');
			return redirect()->back();
		} else {
			set_message('toastr_msg', 'Peminjaman gagal dihapus');
			set_message('toastr_type', 'warning');
			set_message('message', 'Peminjaman gagal dihapus');
			return redirect()->back();
		}
	}

    public function processLoan()
    {
        set_time_limit(120);
        $memberNo = $this->request->getPost('MemberNo');
        
        if (!$memberNo) {
            return redirect()->to('/sirkulasi-peminjaman/create')->with('error', 'Data tidak valid');
        }
        
        // Validate member
        $memberResult = $this->validateMember($memberNo);
        if (!$memberResult['success']) {
            return redirect()->to('/sirkulasi-peminjaman/create')->with('error', $memberResult['message']);
        }
        
        $memberData = $memberResult['data'];
        $sessionKey = 'self_loan_books_' . $memberData['id'];
        $selectedBooks = $this->session->get($sessionKey) ?? [];
      
        
        if (empty($selectedBooks)) {
            return redirect()->to('/sirkulasi-peminjaman/create?MemberNo=' . urlencode($memberNo))
                   ->with('error', 'Tidak ada buku yang dipilih');
        }
        
        // Final loan configuration check
        $simulatedCart = [];
        foreach ($selectedBooks as $book) {
            $simulatedCart[] = (object)[
                'options' => (object)[
                    'collection' => (object)['Catalog_id' => 1], // Dummy for structure
                    'catalog' => (object)['Worksheet_id' => $book['worksheet_id'] ?? null],
                    'member' => $memberData['member_object']
                ]
            ];
        }
        
        $loan_config = $this->getLoanConfiguration($memberData['member_object'], $simulatedCart);
        $loanDays = $loan_config['max_loan_days'];
        $maxLoans = $loan_config['max_pinjam_koleksi'];
        
        // Final validation
        $totalLoan = count($selectedBooks) + $memberData['current_loans'];
        if ($totalLoan > $maxLoans) {
            return redirect()->to('/sirkulasi-peminjaman/create?MemberNo=' . urlencode($memberNo))
                   ->with('error', 'Melebihi limit peminjaman (' . $maxLoans . ' dari ' . $loan_config['source'] . ')');
        }
        
        // --- PERBAIKAN TRANSAKSI DIMULAI DI SINI ---
        // Gunakan transBegin() untuk transaksi manual
        $this->db->transBegin();
        
        try {
           $todayPrefix = date('ymd');

            // Ambil MAX ID khusus hari ini agar counter tidak bentrok dengan ID lama (format beda panjang)
            $maxRow = $this->db->query(
                "SELECT MAX(ID) AS max_id FROM collectionloans WHERE ID LIKE ? LOCK IN SHARE MODE",
                [$todayPrefix . '%']
            )->getRow();

            $lastNumber = ($maxRow && $maxRow->max_id) ? (int) substr($maxRow->max_id, -5) : 0;
            $increment = $lastNumber + 1;

            $collection_loan_id = get_pad_number($increment, $todayPrefix, 5);

            $loanDateInput = $this->request->getPost('loan_date');
            $loanDate = (!empty($loanDateInput) && $loanDateInput <= date('Y-m-d'))
                ? $loanDateInput . date(' H:i:s')
                : date('Y-m-d H:i:s');
            $dueDate = date('Y-m-d H:i:s', strtotime("{$loanDate} +{$loanDays} days"));
            
            // Create collection loan record
            $loanData = [
                'ID' => $collection_loan_id,
                'CollectionCount' => count($selectedBooks),
                'LateCount' => 0,
                'ExtendCount' => 0,
                'LoanCount' => count($selectedBooks),
                'ReturnCount' => 0,
                'Member_id' => $memberData['id'],
                'LocationLibrary_id' => $selectedBooks[0]['Location_Library_id'] ?? null, // Asumsi semua buku dari library yang sama
                'Branch_id' => $memberData['branch_id'],
                'CreateBy' => user_id(), // System user
                'CreateDate' => $loanDate,
                'CreateTerminal' => $this->request->getIPAddress(),
               
            ];
      
            
            // Cek apakah insert master berhasil
            if (!$this->db->table('collectionloans')->insert($loanData)) {
                $dbError = $this->db->error();
                throw new \Exception('Gagal insert collectionloans: ' . $dbError['message']);
            }
            
            
            // Process each collection
            foreach ($selectedBooks as $book) {
                // Create loan item
                $loanItemData = [
                    'CollectionLoan_id' => $collection_loan_id,
                    'LoanDate' => $loanDate,
                    'DueDate' => $dueDate,
                    'LoanStatus' => 'Loan',
                    'Collection_id' => $book['id'],
                    'member_id' => $memberData['id'],
                    'CreateBy' => user_id(),
                    'CreateDate' => date('Y-m-d H:i:s'),
                    'CreateTerminal' => $this->request->getIPAddress(),
                    'Branch_id' => $memberData['branch_id'],
                ];
             
                // Cek apakah insert item berhasil
                if (!$this->db->table('collectionloanitems')->insert($loanItemData)) {
                    $dbError = $this->db->error();
                    throw new \Exception('Gagal insert collectionloanitems (Buku ID: '.$book['id'].'): ' . $dbError['message']);
                }
                
                // Update collection status to "Dipinjam"
                if (!$this->db->table('collections')
                    ->where('ID', $book['id'])
                    ->update([
                        'Status_id' => 5, // Dipinjam status
                        'UpdateBy' => user_id(),
                        'UpdateDate' => $loanDate,
                        'UpdateTerminal' => $this->request->getIPAddress()
                    ])) {
                    $dbError = $this->db->error();
                    throw new \Exception('Gagal update collections: ' . $dbError['message']);
                }
            }
            
            // Cek status akhir transaksi sebelum di-commit
            if ($this->db->transStatus() === false) {
                throw new \Exception('Status transaksi false, dibatalkan oleh sistem.');
            }
            
            // Commit semua perubahan jika sukses
            $this->db->transCommit();

            // --- Pemesanan Anggota: tandai pesanan terkait sebagai Dipenuhi ---
            try {
                helper('pemesanan');
                $bookingDb = db_connect('data');
                foreach ($selectedBooks as $book) {
                    $bookings = $bookingDb->table('bookinglogs')
                        ->where('memberId', $memberData['member_no'])
                        ->where('collectionId', $book['id'])
                        ->whereIn('bookingStatus', ['Proses', 'Siap diambil'])
                        ->get()->getResult();
                    foreach ($bookings as $booking) {
                        pemesanan_set_dipenuhi($booking->ID);
                    }
                }
            } catch (\Throwable $e) {
                log_message('error', 'Booking fulfill hook: ' . $e->getMessage());
            }

            // --- Kunjungan Anggota Otomatis: Catat kunjungan buku tamu jika belum mengisi hari ini ---
            try {
                helper('kunjungan');
                $loanLocationId = $selectedBooks[0]['Location_Library_id'] ?? $this->request->getCookie('Location_id');
                $currentUserId = function_exists('user_id') ? user_id() : (session()->get('user_id') ?? 1);
                record_member_loan_visit($memberData['member_no'], $collection_loan_id, $loanLocationId, $currentUserId);
            } catch (\Throwable $e) {
                log_message('error', 'Auto visit loan hook: ' . $e->getMessage());
            }
            
            // Clear session
            $this->session->remove($sessionKey);
            
            // Redirect to success page
            return redirect()->to('/sirkulasi-peminjaman/success?loan_id=' . $collection_loan_id);
            
        } catch (\Exception $e) {
            // Rollback jika terjadi kegagalan di titik manapun
            $this->db->transRollback();
            
            // Catat error sebenarnya ke file log
            log_message('error', 'Loan processing error: ' . $e->getMessage());
            
            // Menampilkan error database langsung ke user (Bagus untuk tahap development/debugging)
            return redirect()->to('/sirkulasi-peminjaman/create?MemberNo=' . urlencode($memberNo))
                   ->with('error', 'Gagal memproses: ' . $e->getMessage());
        }
    }

    public function success()
    {
        $this->data['title'] = 'Struk Peminjaman';
        $loanId = $this->request->getGet('loan_id');
        $itemId = $this->request->getGet('item_id');

        if (!$loanId && $itemId) {
            $itemRow = $this->db->table('collectionloanitems')->select('CollectionLoan_id')->where('ID', $itemId)->get()->getRow();
            if ($itemRow) {
                $loanId = $itemRow->CollectionLoan_id;
            }
        }

        if (!$loanId) {
            return redirect()->to('/sirkulasi-peminjaman/create');
        }

        // Get loan details
        $loan = $this->db->table('collectionloans as cl')
            ->select('cl.*, m.MemberNo, m.Fullname, m.Email, m.Phone')
            ->join('members as m', 'm.ID = cl.Member_id')
            ->where('cl.ID', $loanId)
            ->get()
            ->getRow();

        if (!$loan) {
            return redirect()->to('/sirkulasi-peminjaman/create');
        }

        // Get loan items
        $loanItems = $this->db->table('collectionloanitems as cli')
            ->select('cli.*, col.NomorBarcode, col.CallNumber, cat.Title, cat.Author')
            ->join('collections as col', 'col.ID = cli.Collection_id')
            ->join('catalogs as cat', 'cat.ID = col.Catalog_id')
            ->where('cli.CollectionLoan_id', $loanId)
            ->get()
            ->getResult();

        $perpusName = $this->db->table('settingparameters')
            ->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? 'Perpustakaan';
        $perpusNpp = $this->db->table('settingparameters')
            ->where('Name', 'NPPPerpustakaan')->get()->getRow()->Value ?? '';
        if ($perpusNpp === '') {
            $perpusNpp = $this->db->table('settingparameters')
                ->where('Name', 'NPP')->get()->getRow()->Value ?? '';
        }

        $qrImage = '';
        try {
            $qrOpts  = new \chillerlan\QRCode\QROptions(['scale' => 6, 'imageBase64' => true]);
            $qrCode  = new \chillerlan\QRCode\QRCode($qrOpts);
            $qrVal   = site_url('sirkulasi-peminjaman/success?loan_id=' . urlencode((string) $loan->ID));
            $qrImage = $qrCode->render($qrVal);
        } catch (\Throwable $e) {
            $qrImage = '';
        }

        $this->data['loan']        = $loan;
        $this->data['loanItems']   = $loanItems;
        $this->data['perpus_name'] = $perpusName;
        $this->data['perpus_npp']  = $perpusNpp;
        $this->data['qr_image']    = $qrImage;

        return view('Peminjaman\Views\success', $this->data);
    }

    public function sendStruk($loanId): \CodeIgniter\HTTP\ResponseInterface
    {
        $loan = $this->db->table('collectionloans as cl')
            ->select('cl.*, m.MemberNo, m.Fullname, m.Email, m.Phone')
            ->join('members as m', 'm.ID = cl.Member_id')
            ->where('cl.ID', $loanId)
            ->get()
            ->getRow();

        if (!$loan) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data peminjaman tidak ditemukan.']);
        }

        $imageBase64 = $this->request->getPost('image_base64');
        $mode        = $this->request->getPost('mode') ?? 'email';
        $emailLib    = new \App\Libraries\EmailNotificationLibrary();

        if ($mode === 'wa_save') {
            $saved = $emailLib->saveReceiptImage($imageBase64, 'struk-pinjam', (string) $loan->ID);
            return $this->response->setJSON([
                'success'   => (bool) $saved,
                'image_url' => $saved['url'] ?? null,
                'filename'  => $saved['filename'] ?? null,
            ]);
        }

        $loanItems = $this->db->table('collectionloanitems as cli')
            ->select('cli.*, col.NomorBarcode, col.CallNumber, cat.Title, cat.Author')
            ->join('collections as col', 'col.ID = cli.Collection_id')
            ->join('catalogs as cat', 'cat.ID = col.Catalog_id')
            ->where('cli.CollectionLoan_id', $loanId)
            ->get()
            ->getResult();

        $result = $emailLib->sendStrukEmail($loan, $loanItems, $imageBase64);

        return $this->response->setJSON($result);
    }

	public function apply_status($id)
	{
		$field = $this->request->getGet('field');
		$value = $this->request->getGet('value');

		$peminjamanUpdate = $this->peminjamanModel->update($id, array($field => $value));

		if ($peminjamanUpdate) {
			set_message('toastr_msg', 'Peminjaman berhasil diubah');
			set_message('toastr_type', 'success');
		} else {
			set_message('toastr_msg', 'Peminjaman gagal diubah');
			set_message('toastr_type', 'warning');
		}
		return redirect()->to('/peminjaman');
	}

    private function getOverdueData(): array
{
    $db = db_connect();

    // --- Ambil pengaturan hari libur weekend ---
    $settingsData = $this->settingModel
        ->select('Name, Value')
        ->whereIn('Name', ['IsSaturdayHoliday', 'IsSundayHoliday'])
        ->findAll();

    $settings          = array_column($settingsData, 'Value', 'Name');
    $isSaturdayHoliday = $settings['IsSaturdayHoliday'] ?? 'True';
    $isSundayHoliday   = $settings['IsSundayHoliday']   ?? 'True';

    $weekendDaysToIgnore = [];
    if ($isSaturdayHoliday !== 'False') $weekendDaysToIgnore[] = '6';
    if ($isSundayHoliday   !== 'False') $weekendDaysToIgnore[] = '7';

    // --- Ambil hari libur nasional/kustom ---
    $holidayRows = $db->table('holidays as h')
        ->select('h.Dates')
        ->where('h.active', 1)
        ->get()
        ->getResult();

    $holidayList = [];
    foreach ($holidayRows as $holiday) {
        $holidayList[date('Y-m-d', strtotime($holiday->Dates))] = true;
    }

    // --- Query pinjaman yang sudah melewati jatuh tempo ---
    $today = date('Y-m-d');
    $rows  = $db->table('collectionloans cl')
        ->select([
            'cli.ID',
            'cli.CollectionLoan_id',
            'cli.LoanDate',
            'cli.DueDate',
            'col.NomorBarcode',
            'a.Title',
            'a.Publisher',
            'm.Fullname',
            'm.MemberNo',
            'm.Email',            // <-- pastikan kolom ini ada di tabel members
        ])
        ->join('collectionloanitems cli', 'cli.CollectionLoan_id = cl.ID')
        ->join('collections col',         'col.ID = cli.Collection_id')
        ->join('catalogs a',              'a.ID = col.Catalog_id')
        ->join('members m',               'm.ID = cli.member_id')
        ->where('cli.LoanStatus', 'Loan')
        ->where('cli.DueDate <', $today)        // Hanya yang sudah melewati jatuh tempo
        ->orderBy('cli.DueDate', 'ASC')
        ->get()
        ->getResult();

    // --- Hitung hari terlambat per row (tanpa hari libur) ---
    foreach ($rows as &$row) {
        $periods  = \Carbon\CarbonPeriod::create($row->DueDate, $today);
        $lateDates = [];

        foreach ($periods as $period) {
            $currentDayOfWeek = $period->format('N');
            $currentDate      = $period->format('Y-m-d');

            // Lewati tanggal jatuh tempo itu sendiri
            if ($currentDate == $row->DueDate) continue;

            // Lewati weekend yang dianggap libur
            if (in_array($currentDayOfWeek, $weekendDaysToIgnore)) continue;

            // Lewati hari libur nasional/kustom
            if (isset($holidayList[$currentDate])) continue;

            $lateDates[] = $currentDate;
        }

        $row->LateDays = count($lateDates); // Integer hari terlambat
    }
    unset($row);

    return $rows;
}


// ---------- METHOD 1: Kirim notifikasi ke SATU item pinjaman ---------------

/**
 * Kirim email notifikasi keterlambatan untuk satu item pinjaman.
 * Endpoint: POST /api/sirkulasi-peminjaman/send-notification/{id}
 *
 * @param  int  $id  ID dari collectionloanitems
 */
public function sendNotification(int $id): \CodeIgniter\HTTP\ResponseInterface
{
    $db   = db_connect();
    $today = date('Y-m-d');

    // --- Ambil data spesifik berdasarkan ID ---
    $row = $db->table('collectionloans cl')
        ->select([
            'cli.ID',
            'cli.CollectionLoan_id',
            'cli.LoanDate',
            'cli.DueDate',
            'col.NomorBarcode',
            'a.Title',
            'a.Publisher',
            'm.Fullname',
            'm.MemberNo',
            'm.Email',
        ])
        ->join('collectionloanitems cli', 'cli.CollectionLoan_id = cl.ID')
        ->join('collections col',         'col.ID = cli.Collection_id')
        ->join('catalogs a',              'a.ID = col.Catalog_id')
        ->join('members m',               'm.ID = cli.member_id')
        ->where('cli.ID', $id)
        ->where('cli.LoanStatus', 'Loan')
        ->get()
        ->getRow();

    if (!$row) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Data pinjaman tidak ditemukan.'
        ]);
    }

    // Cek apakah benar-benar terlambat
    if ($row->DueDate >= $today) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Buku belum melewati jatuh tempo, notifikasi tidak dikirim.'
        ]);
    }

    // Hitung hari terlambat untuk buku ini saja
    $settingsData = $this->settingModel
        ->select('Name, Value')
        ->whereIn('Name', ['IsSaturdayHoliday', 'IsSundayHoliday'])
        ->findAll();

    $settings          = array_column($settingsData, 'Value', 'Name');
    $isSaturdayHoliday = $settings['IsSaturdayHoliday'] ?? 'True';
    $isSundayHoliday   = $settings['IsSundayHoliday']   ?? 'True';

    $weekendDaysToIgnore = [];
    if ($isSaturdayHoliday !== 'False') $weekendDaysToIgnore[] = '6';
    if ($isSundayHoliday   !== 'False') $weekendDaysToIgnore[] = '7';

    $holidayList = [];
    $holidayRows = $db->table('holidays as h')->select('h.Dates')->where('h.active', 1)->get()->getResult();
    foreach ($holidayRows as $h) {
        $holidayList[date('Y-m-d', strtotime($h->Dates))] = true;
    }

    $periods   = \Carbon\CarbonPeriod::create($row->DueDate, $today);
    $lateDates = [];
    foreach ($periods as $period) {
        $dow  = $period->format('N');
        $date = $period->format('Y-m-d');
        if ($date == $row->DueDate) continue;
        if (in_array($dow, $weekendDaysToIgnore)) continue;
        if (isset($holidayList[$date])) continue;
        $lateDates[] = $date;
    }
    $lateDays = count($lateDates);

    // Kirim email
    $emailLib = new \App\Libraries\EmailNotificationLibrary();
    $result   = $emailLib->sendOverdueNotification($row, $lateDays);

    return $this->response->setJSON($result);
}


// ---------- METHOD 2: Kirim notifikasi ke SEMUA yang terlambat -------------

/**
 * Kirim email notifikasi ke semua anggota yang memiliki pinjaman terlambat.
 * Tiap anggota mendapat SATU email berisi semua buku yang terlambat.
 * Endpoint: POST /api/sirkulasi-peminjaman/send-all-notification
 */
public function sendAllNotification(): \CodeIgniter\HTTP\ResponseInterface
{
    $overdueData = $this->getOverdueData();

    if (empty($overdueData)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Tidak ada data pinjaman yang terlambat.'
        ]);
    }

    // Group berdasarkan email anggota
    $groupedByEmail = [];
    foreach ($overdueData as $row) {
        $email = trim($row->Email ?? '');
        if (empty($email)) continue;

        $groupedByEmail[$email][] = $row;
    }

    if (empty($groupedByEmail)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Tidak ada anggota dengan email valid yang memiliki keterlambatan.'
        ]);
    }

    // Kirim bulk email
    $emailLib = new \App\Libraries\EmailNotificationLibrary();
    $result   = $emailLib->sendBulkOverdueNotification($groupedByEmail);

    $totalOverdue = count($overdueData);
    $totalMembers = count($groupedByEmail);

    return $this->response->setJSON([
        'success' => true,
        'message' => "Proses selesai. Berhasil: {$result['sent']} email, Gagal: {$result['failed']} email.",
        'detail'  => [
            'total_item_terlambat' => $totalOverdue,
            'total_anggota'        => $totalMembers,
            'email_terkirim'       => $result['sent'],
            'email_gagal'          => $result['failed'],
            'errors'               => $result['errors'],
        ]
    ]);
}


// ---------- METHOD 3: Preview data terlambat (untuk modal konfirmasi) ------

/**
 * Ambil ringkasan data terlambat untuk ditampilkan di modal konfirmasi Send All.
 * Endpoint: GET /api/sirkulasi-peminjaman/overdue-summary
 */
public function overdueSummary(): \CodeIgniter\HTTP\ResponseInterface
{
    $overdueData = $this->getOverdueData();

    // Hitung per anggota
    $summary = [];
    foreach ($overdueData as $row) {
        $memberNo = $row->MemberNo;
        if (!isset($summary[$memberNo])) {
            $summary[$memberNo] = [
                'member_no'  => $row->MemberNo,
                'fullname'   => $row->Fullname,
                'email'      => $row->Email ?? '-',
                'has_email'  => !empty($row->Email),
                'books'      => [],
            ];
        }
        $summary[$memberNo]['books'][] = [
            'title'     => $row->Title,
            'barcode'   => $row->NomorBarcode,
            'due_date'  => $row->DueDate,
            'late_days' => $row->LateDays,
        ];
    }

    return $this->response->setJSON([
        'success'       => true,
        'total_items'   => count($overdueData),
        'total_members' => count($summary),
        'data'          => array_values($summary),
    ]);
}


}