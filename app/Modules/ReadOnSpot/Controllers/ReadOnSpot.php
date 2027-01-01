<?php

namespace ReadOnSpot\Controllers;

class ReadOnSpot extends \App\Controllers\BaseController
{
    public $bacaditempatModel;
    public $uploadPath;
    public $modulePath;
    public $collectionModel;
    public $catalogModel;

    public $data = [];
    public $language;

    function __construct()
    {
        $this->language = \Config\Services::language();
        $this->language->setLocale('id');

        $this->bacaditempatModel = new \ReadOnSpot\Models\ReadOnSpotModel();
        $this->collectionModel   = new \Eksemplar\Models\EksemplarModel();
        $this->catalogModel      = new \Katalog\Models\KatalogModel();

        helper('reference');
        helper('peminjaman');
        helper('pengembalian');
        helper('member');
        helper('lokasiruang');
        helper('home');
    }

    /**
     * Main index page
     */
    public function index()
    {
        // Get location id from cookie
        $locationId = $this->request->getCookie('Location_id');

        // Check if location id is available
        if (!$locationId) {
            return redirect()->to('buku-tamu/lokasi');
        }

        // Get today's data
        $todayData = $this->bacaditempatModel->getTodayData($locationId);

        $locationName = 'Ruang Baca Perpustakaan';
        if ($locationId) {
            $loc = \Config\Database::connect()->table('locations')->select('Name')->where('ID', $locationId)->get()->getRow();
            if ($loc && !empty($loc->Name)) {
                $locationName = $loc->Name;
            }
        }

        $this->data['title'] = 'Baca Ditempat';
        $this->data['todayData'] = $todayData;
        $this->data['locationId'] = $locationId;
        $this->data['locationName'] = $locationName;
        
        echo view('ReadOnSpot\Views\index', $this->data);
    }

    /**
     * Add new member data via member number
     */
    public function addByMemberNumber()
    {
        $locationId = $this->request->getCookie('Location_id');
        $memberNumber = $this->request->getPost('member_number');

        if (!$locationId || !$memberNumber) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data tidak lengkap'
            ]);
        }

        // Find member by number
        $member = $this->getMemberByNumber($memberNumber);
        
        if (!$member) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Nomor anggota tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'data' => $member
        ]);
    }

    /**
     * Add book utilization via barcode only.
     */
    public function addByBarcode()
    {
        $locationId = $this->request->getCookie('Location_id');
        $barcode = $this->request->getPost('barcode');

        if (!$locationId || !$barcode) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Barcode buku wajib diisi'
            ]);
        }

        // Find collection by barcode
        $collection = $this->collectionModel->getByBarcode($barcode);

        if (!$collection) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Barcode buku tidak ditemukan'
            ]);
        }

        if ($this->isRecentDuplicate($collection->ID, $locationId)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Buku ini sudah tercatat dalam 5 menit terakhir'
            ]);
        }

        $data = [
            'NoPengunjung'  => $this->generateVisitorNumber(),
            'collection_id' => $collection->ID,
            'CreateDate'    => date('Y-m-d H:i:s'),
            'CreateTerminal'=> $this->request->getIPAddress(),
            'Member_id'     => null,
            'Nama'          => null,
            'Location_Id'   => $locationId,
            'Is_return'     => '1'
        ];

        $result = $this->bacaditempatModel->insert($data);

        if ($result) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Buku berhasil dicatat sebagai dibaca di tempat',
                'book'    => [
                    'barcode'    => $collection->NomorBarcode ?? $barcode,
                    'title'      => $collection->Title ?? 'Tanpa Judul',
                    'author'     => $collection->Author ?? '-',
                    'publisher'  => $collection->Publisher ?? '-',
                    'callnumber' => $collection->CallNumber ?? '-',
                    'time'       => date('H:i') . ' WIB'
                ]
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Gagal menyimpan data'
        ]);
    }

    /**
     * Add book via barcode for non-member (input name manually)
     */
    public function addByBarcodeNonMember()
    {
        return $this->addByBarcode();
    }

    /**
     * Get today's reading data via AJAX
     */
    public function getTodayData()
    {
        $locationId = $this->request->getCookie('Location_id');
        
        if (!$locationId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Location ID tidak ditemukan'
            ]);
        }

        $data = $this->bacaditempatModel->getTodayData($locationId);
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * Reset form
     */
    public function resetForm()
    {
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Form berhasil direset'
        ]);
    }

    /**
     * Helper function to get member by number
     */
    private function getMemberByNumber($memberNumber)
    {
        $db = \Config\Database::connect('data');
        return $db->table('members')
                  ->where('MemberNo', $memberNumber)
                  ->get()
                  ->getRowArray();
    }

    /**
     * Generate visitor number
     */
    private function generateVisitorNumber()
    {
        $date = date('Ymd');
        $lastNumber = $this->bacaditempatModel
            ->where('DATE(CreateDate)', date('Y-m-d'))
            ->countAllResults();
        
        return $date . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    }

    private function isRecentDuplicate($collectionId, $locationId)
    {
        return $this->bacaditempatModel
            ->where('collection_id', $collectionId)
            ->where('Location_Id', $locationId)
            ->where('CreateDate >=', date('Y-m-d H:i:s', strtotime('-5 minutes')))
            ->countAllResults() > 0;
    }
}
