<?php

namespace ApiMobile\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class ReadOnSpot extends ResourceController
{
    use ResponseTrait;

    private function jsonInput(): array
    {
        $input = $this->request->getJSON(true);
        return is_array($input) ? $input : [];
    }

    // GET api/mobile/read-on-spot/today
    public function today()
    {
        $db = db_connect();
        date_default_timezone_set('Asia/Jakarta');
        $today = date('Y-m-d');
        $locationId = (int) ($this->request->getGet('location_id') ?? 0);

        $builder = $db->table('bacaditempat b')
            ->select('
                b.ID AS id,
                b.NoPengunjung AS visitor_no,
                b.collection_id,
                b.Location_Id AS location_id,
                b.Member_id AS member_id,
                b.Nama AS guest_name,
                b.CreateDate AS scanned_at,
                col.NomorBarcode AS barcode,
                col.CallNumber AS call_number,
                cat.ID AS catalog_id,
                cat.Title AS title,
                cat.Author AS author,
                loc.Name AS location_name,
                m.MemberNo AS member_no,
                m.Fullname AS member_name
            ')
            ->join('collections col', 'col.ID = b.collection_id', 'left')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->join('locations loc', 'loc.ID = b.Location_Id', 'left')
            ->join('members m', 'm.ID = b.Member_id', 'left')
            ->where('DATE(b.CreateDate)', $today);

        if ($locationId > 0) {
            $builder->where('b.Location_Id', $locationId);
        }

        $items = $builder->orderBy('b.ID', 'DESC')->limit(200)->get()->getResultArray();

        $uniqueCollections = [];
        $byLocation = [];
        foreach ($items as $it) {
            if (!empty($it['collection_id'])) {
                $uniqueCollections[(int) $it['collection_id']] = true;
            }
            $locName = !empty($it['location_name']) ? $it['location_name'] : 'Ruang Baca';
            $byLocation[$locName] = ($byLocation[$locName] ?? 0) + 1;
        }

        return $this->respond([
            'status' => true,
            'data' => [
                'date' => $today,
                'total_today' => count($items),
                'unique_books' => count($uniqueCollections),
                'by_location' => $byLocation,
                'items' => $items,
            ],
        ]);
    }

    // POST api/mobile/read-on-spot/record
    public function record()
    {
        $data = $this->jsonInput();
        $barcode = trim((string) ($data['barcode'] ?? $this->request->getVar('barcode') ?? ''));
        $locationId = (int) ($data['location_id'] ?? $this->request->getVar('location_id') ?? 0);
        $memberNo = trim((string) ($data['member_no'] ?? $this->request->getVar('member_no') ?? ''));

        if ($barcode === '') {
            return $this->failValidationErrors(['barcode' => 'Barcode koleksi wajib diisi']);
        }

        $db = db_connect();
        date_default_timezone_set('Asia/Jakarta');

        $collection = $db->table('collections col')
            ->select('col.ID, col.NomorBarcode, col.CallNumber, col.Location_id, col.Branch_id, cat.Title, cat.Author')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->groupStart()
                ->where('col.NomorBarcode', $barcode)
                ->orWhere('col.NoInduk', $barcode)
            ->groupEnd()
            ->where('col.active', 1)
            ->get()->getRowArray();

        if (!$collection) {
            return $this->failNotFound('Koleksi dengan barcode "' . $barcode . '" tidak ditemukan');
        }

        $resolvedLocId = $locationId > 0 ? $locationId : (int) ($collection['Location_id'] ?? 0);
        if ($resolvedLocId < 1) {
            $firstLoc = $db->table('locations')->select('ID')->where('active', 1)->orderBy('ID', 'ASC')->get(1)->getRow();
            $resolvedLocId = $firstLoc ? (int) $firstLoc->ID : null;
        }

        // Anti-duplikat singkat 2 menit pada lokasi & eksemplar yang sama
        $dupQ = $db->table('bacaditempat')
            ->where('collection_id', (int) $collection['ID'])
            ->where('CreateDate >=', date('Y-m-d H:i:s', strtotime('-2 minutes')));
        if ($resolvedLocId) {
            $dupQ->where('Location_Id', $resolvedLocId);
        }
        if ($dupQ->countAllResults() > 0) {
            return $this->fail('Buku "' . ($collection['Title'] ?? $barcode) . '" baru saja dicatat dalam 2 menit terakhir.');
        }

        $memberId = null;
        $memberName = null;
        if ($memberNo !== '') {
            $m = $db->table('members')->select('ID, Fullname')->where('MemberNo', $memberNo)->get()->getRowArray();
            if ($m) {
                $memberId = (int) $m['ID'];
                $memberName = $m['Fullname'];
            }
        }

        $today = date('Y-m-d');
        $todayCount = (int) $db->table('bacaditempat')->where('DATE(CreateDate)', $today)->countAllResults();
        $visitorNo = date('Ymd') . str_pad((string) ($todayCount + 1), 4, '0', STR_PAD_LEFT);
        $now = date('Y-m-d H:i:s');
        $userId = (int) ($this->request->user->user_id ?? 1);
        $branchId = (int) ($collection['Branch_id'] ?? $this->request->user->branch_id ?? 1);

        $insertData = [
            'NoPengunjung' => $visitorNo,
            'collection_id' => (int) $collection['ID'],
            'CreateBy' => $userId,
            'CreateDate' => $now,
            'CreateTerminal' => 'Mobile',
            'Member_id' => $memberId,
            'Nama' => $memberName,
            'Location_Id' => $resolvedLocId,
            'Is_return' => '1',
            'Branch_id' => $branchId,
        ];

        $db->table('bacaditempat')->insert($insertData);
        $newId = (int) $db->insertID();

        $locName = 'Ruang Baca';
        if ($resolvedLocId) {
            $locRow = $db->table('locations')->select('Name')->where('ID', $resolvedLocId)->get()->getRow();
            if ($locRow && !empty($locRow->Name)) {
                $locName = $locRow->Name;
            }
        }

        return $this->respondCreated([
            'status' => true,
            'message' => 'Tercatat dibaca di tempat',
            'data' => [
                'id' => $newId,
                'visitor_no' => $visitorNo,
                'collection_id' => (int) $collection['ID'],
                'barcode' => $collection['NomorBarcode'] ?? $barcode,
                'title' => $collection['Title'] ?? 'Tanpa Judul',
                'author' => $collection['Author'] ?? '-',
                'call_number' => $collection['CallNumber'] ?? '-',
                'location_id' => $resolvedLocId,
                'location_name' => $locName,
                'member_name' => $memberName,
                'scanned_at' => $now,
            ],
        ]);
    }

    // DELETE api/mobile/read-on-spot/{id}
    public function delete($id = null)
    {
        $id = (int) $id;
        if ($id < 1) {
            return $this->failValidationErrors(['id' => 'ID tidak valid']);
        }
        $db = db_connect();
        $row = $db->table('bacaditempat')->where('ID', $id)->get()->getRowArray();
        if (!$row) {
            return $this->failNotFound('Data baca di tempat tidak ditemukan');
        }
        $db->table('bacaditempat')->where('ID', $id)->delete();
        return $this->respond([
            'status' => true,
            'message' => 'Catatan baca di tempat dibatalkan',
        ]);
    }
}
