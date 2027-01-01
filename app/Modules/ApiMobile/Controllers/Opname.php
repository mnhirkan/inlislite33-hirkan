<?php

namespace ApiMobile\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Opname extends ResourceController
{
    use ResponseTrait;

    private $dbData;

    public function __construct()
    {
        $this->dbData = db_connect('data');
        $this->ensureSchema();
    }

    private function ensureSchema()
    {
        $this->dbData->query(
            "CREATE TABLE IF NOT EXISTS opname_sessions (
                ID INT AUTO_INCREMENT PRIMARY KEY,
                Name VARCHAR(255) NOT NULL,
                Status VARCHAR(20) NOT NULL DEFAULT 'Berjalan',
                staffId INT NULL,
                Note TEXT NULL,
                CreateDate DATETIME NULL,
                StartDate DATETIME NULL,
                FinishDate DATETIME NULL,
                active TINYINT NOT NULL DEFAULT 1
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );

        $this->dbData->query(
            "CREATE TABLE IF NOT EXISTS opname_items (
                ID INT AUTO_INCREMENT PRIMARY KEY,
                SessionId INT NOT NULL,
                collectionId INT NULL,
                catalogId INT NULL,
                NomorBarcode VARCHAR(150) NULL,
                Title VARCHAR(500) NULL,
                StatusAtScan INT NULL,
                StatusAfter INT NULL,
                Note TEXT NULL,
                staffId INT NULL,
                ScanDate DATETIME NULL,
                CreateDate DATETIME NULL,
                active TINYINT NOT NULL DEFAULT 1,
                KEY idx_opname_items_session (SessionId)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    private function staffId()
    {
        $user = $this->request->user ?? null;
        return (int) ($user->user_id ?? 0);
    }

    // GET api/mobile/opname/sessions
    public function sessions()
    {
        $rows = $this->dbData->table('opname_sessions s')
            ->select('s.*, (SELECT COUNT(*) FROM opname_items i WHERE i.SessionId = s.ID AND i.active = 1) AS item_count')
            ->where('s.active', 1)
            ->orderBy('s.ID', 'DESC')
            ->limit(50)
            ->get()->getResultArray();

        foreach ($rows as &$r) {
            $r['id'] = (int) $r['ID'];
            $r['name'] = (string) $r['Name'];
            $r['status'] = (string) $r['Status'];
            $r['item_count'] = (int) $r['item_count'];
            unset($r['ID'], $r['Name'], $r['Status'], $r['active']);
        }

        return $this->respond(['status' => true, 'data' => $rows]);
    }

    // POST api/mobile/opname/session  {name}
    public function create()
    {
        $name = trim((string) ($this->jsonInput('name') ?? $this->request->getVar('name') ?? ''));
        if ($name === '') {
            return $this->failValidationErrors('Nama sesi stock opname wajib diisi');
        }

        $now = date('Y-m-d H:i:s');
        $this->dbData->table('opname_sessions')->insert([
            'Name'       => mb_substr($name, 0, 255),
            'Status'     => 'Berjalan',
            'staffId'    => $this->staffId(),
            'CreateDate' => $now,
            'StartDate'  => $now,
            'active'     => 1,
        ]);
        $id = $this->dbData->insertID();

        return $this->respond([
            'status'  => true,
            'message' => 'Sesi stock opname dibuat.',
            'data'    => [
                'id'     => (int) $id,
                'name'   => $name,
                'status' => 'Berjalan',
            ],
        ]);
    }

    // POST api/mobile/opname/session/(:num)/sync  {items:[...]}
    public function sync($id = null)
    {
        $session = $this->dbData->table('opname_sessions')
            ->where('ID', (int) $id)->where('active', 1)->get()->getRowArray();
        if (!$session) {
            return $this->failNotFound('Sesi stock opname tidak ditemukan.');
        }
        if ((string) $session['Status'] === 'Selesai') {
            return $this->fail('Sesi sudah selesai dan tidak bisa disinkronkan.');
        }

        $items = $this->jsonInput('items');
        if (!is_array($items) || empty($items)) {
            return $this->failValidationErrors('items tidak boleh kosong');
        }

        $staffId = $this->staffId();
        $now     = date('Y-m-d H:i:s');
        $saved   = 0;
        $skipped = 0;

        $this->dbData->transBegin();
        foreach ($items as $it) {
            $barcode = trim((string) ($it['barcode'] ?? ''));
            if ($barcode === '') {
                $skipped++;
                continue;
            }

            $col = $this->findCollection($barcode);
            $collectionId = $col ? (int) $col['ID'] : null;
            $catalogId    = $col ? (int) $col['Catalog_id'] : null;
            $title        = (string) ($it['title'] ?? ($col['Title'] ?? ''));
            $statusAtScan = $col ? (int) $col['Status_id'] : null;

            $statusAfter = $it['status_id'] ?? null;
            $statusAfter = $statusAfter !== null && $statusAfter !== '' ? (int) $statusAfter : null;
            if ($statusAfter !== null && $collectionId !== null) {
                $this->dbData->table('collections')->where('ID', $collectionId)->update([
                    'Status_id'   => $statusAfter,
                    'UpdateBy'    => $staffId,
                    'UpdateDate'  => $now,
                ]);
            }

            $scanDate = (string) ($it['scanned_at'] ?? '');
            $scanDate = $scanDate !== '' ? substr(str_replace('T', ' ', $scanDate), 0, 19) : $now;

            $this->dbData->table('opname_items')->insert([
                'SessionId'     => (int) $id,
                'collectionId'  => $collectionId,
                'catalogId'     => $catalogId,
                'NomorBarcode'  => $barcode,
                'Title'         => mb_substr($title, 0, 500),
                'StatusAtScan'  => $statusAtScan,
                'StatusAfter'   => $statusAfter,
                'Note'          => (string) ($it['note'] ?? ''),
                'staffId'       => $staffId,
                'ScanDate'      => $scanDate,
                'CreateDate'    => $now,
                'active'        => 1,
            ]);
            $saved++;
        }

        if ($this->dbData->transStatus() === false) {
            $this->dbData->transRollback();
            return $this->failServerError('Gagal menyimpan hasil opname.');
        }
        $this->dbData->transCommit();

        return $this->respond([
            'status'  => true,
            'message' => "$saved item tersinkron, $skipped dilewati.",
            'data'    => ['saved' => $saved, 'skipped' => $skipped],
        ]);
    }

    // POST api/mobile/opname/session/(:num)/finish
    public function finish($id = null)
    {
        $session = $this->dbData->table('opname_sessions')
            ->where('ID', (int) $id)->where('active', 1)->get()->getRowArray();
        if (!$session) {
            return $this->failNotFound('Sesi stock opname tidak ditemukan.');
        }

        $this->dbData->table('opname_sessions')->where('ID', (int) $id)->update([
            'Status'     => 'Selesai',
            'FinishDate' => date('Y-m-d H:i:s'),
        ]);

        $count = (int) $this->dbData->table('opname_items')
            ->where('SessionId', (int) $id)->countAllResults();

        Notification::push(
            $this->dbData,
            'opname',
            'Sinkronisasi Stock Opname Berhasil',
            'Sesi "' . $session['Name'] . '" selesai. ' . $count . ' item tersinkron ke server.',
            'opname'
        );

        return $this->respond([
            'status'  => true,
            'message' => 'Sesi stock opname selesai.',
            'data'    => ['id' => (int) $id, 'item_count' => $count],
        ]);
    }

    private function findCollection($barcode)
    {
        $row = $this->dbData->table('collections')
            ->where('NomorBarcode', $barcode)->where('active', 1)
            ->get()->getRowArray();
        if ($row) {
            return $row;
        }
        return $this->dbData->table('collections')
            ->like('NomorBarcode', $barcode, 'after')
            ->where('active', 1)
            ->orderBy('ID', 'ASC')
            ->get(1)->getRowArray();
    }

    private function jsonInput($key = null)
    {
        $body = $this->request->getJSON(true);
        if ($body === null) {
            $raw = $this->request->getBody();
            $body = json_decode($raw, true) ?? [];
        }
        if ($key === null) {
            return $body;
        }
        return $body[$key] ?? $this->request->getPost($key) ?? null;
    }
}
