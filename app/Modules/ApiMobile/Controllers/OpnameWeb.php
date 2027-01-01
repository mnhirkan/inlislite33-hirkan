<?php

namespace ApiMobile\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class OpnameWeb extends ResourceController
{
    use ResponseTrait;

    private $db;

    public function __construct()
    {
        $this->db = db_connect('data');
    }

    private function jsonInput()
    {
        $input = $this->request->getJSON(true);
        return is_array($input) ? $input : [];
    }

    private function parseMeta(?string $keterangan): array
    {
        $raw = (string) ($keterangan ?? '');
        if (preg_match('/\[META:(\{.*\})\]/s', $raw, $m)) {
            $decoded = json_decode($m[1], true);
            if (is_array($decoded)) {
                return [
                    'location_id' => (int) ($decoded['location_id'] ?? 0),
                    'location_name' => (string) ($decoded['location_name'] ?? ''),
                    'ddc_prefix' => trim((string) ($decoded['ddc_prefix'] ?? '')),
                ];
            }
        }
        return [
            'location_id' => 0,
            'location_name' => '',
            'ddc_prefix' => '',
        ];
    }

    // GET api/mobile/stockopname/sessions
    public function sessions()
    {
        $rows = $this->db->table('stockopname')
            ->select('ID, ProjectName, TglMulai, Tahun, Koordinator, Keterangan, active, CreateDate, UpdateDate')
            ->orderBy('ID', 'DESC')
            ->get()->getResultArray();

        $items = [];
        foreach ($rows as $r) {
            $itemCount = (int) $this->db->table('stockopnamedetail')
                ->where('StockOpnameID', $r['ID'])->countAllResults();
            $meta = $this->parseMeta($r['Keterangan'] ?? '');
            $items[] = [
                'id' => (int) $r['ID'],
                'name' => $r['ProjectName'],
                'status' => ($r['active'] == 1) ? 'Berjalan' : 'Selesai',
                'item_count' => $itemCount,
                'start_date' => $r['TglMulai'] ?? $r['CreateDate'],
                'finish_date' => $r['UpdateDate'],
                'location_id' => $meta['location_id'],
                'location_name' => $meta['location_name'],
                'ddc_prefix' => $meta['ddc_prefix'],
            ];
        }
        return $this->respond(['status' => true, 'data' => $items]);
    }

    // POST api/mobile/stockopname/session
    public function create()
    {
        $data = $this->jsonInput();
        $name = trim((string) ($data['name'] ?? ''));
        if ($name === '') {
            return $this->failValidationErrors(['Nama sesi stock opname wajib diisi']);
        }
        $locationId = (int) ($data['location_id'] ?? 0);
        $ddcPrefix = trim((string) ($data['ddc_prefix'] ?? ''));
        $locationName = '';
        if ($locationId > 0) {
            $locRow = $this->db->table('locations')->select('Name')->where('ID', $locationId)->get()->getRow();
            $locationName = $locRow ? (string) $locRow->Name : '';
        }

        $ket = 'Dibuat dari aplikasi petugas';
        if ($locationId > 0 || $ddcPrefix !== '') {
            $metaJson = json_encode([
                'location_id' => $locationId,
                'location_name' => $locationName,
                'ddc_prefix' => $ddcPrefix,
            ], JSON_UNESCAPED_UNICODE);
            $ket .= ' | [META:' . $metaJson . ']';
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('stockopname')->insert([
            'ProjectName' => $name,
            'TglMulai' => $now,
            'Tahun' => (int) date('Y'),
            'Koordinator' => 'Petugas Mobile',
            'Keterangan' => substr($ket, 0, 255),
            'CreateDate' => $now,
            'CreateTerminal' => 'Mobile',
            'active' => 1,
        ]);
        $id = $this->db->insertID();
        return $this->respond([
            'status' => true,
            'message' => 'Sesi stock opname dibuat.',
            'data' => [
                'id' => $id,
                'name' => $name,
                'location_id' => $locationId,
                'location_name' => $locationName,
                'ddc_prefix' => $ddcPrefix,
            ],
        ]);
    }

    // POST api/mobile/stockopname/session/{id}/scan
    public function scan($id = null)
    {
        $id = (int) $id;
        $data = $this->jsonInput();
        $barcode = trim((string) ($data['barcode'] ?? ''));
        if ($barcode === '') {
            return $this->failValidationErrors(['Barcode wajib diisi']);
        }

        $session = $this->db->table('stockopname')->where('ID', $id)->get()->getRowArray();
        if (!$session) {
            return $this->failNotFound('Sesi stock opname tidak ditemukan.');
        }
        if ((int) $session['active'] != 1) {
            return $this->failServerError('Sesi stock opname sudah selesai.');
        }

        $collection = $this->db->table('collections col')
            ->select('col.*, loc.Name AS location_name, cat.Title, cat.Author, cat.DeweyNo')
            ->join('locations loc', 'loc.ID = col.Location_id', 'left')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->where('col.NomorBarcode', $barcode)
            ->get()->getRowArray();
        if (!$collection) {
            return $this->failNotFound('Koleksi dengan barcode ini tidak ditemukan.');
        }

        $meta = $this->parseMeta($session['Keterangan'] ?? '');
        $targetLocId = (int) ($data['location_id'] ?? $meta['location_id'] ?? 0);
        $targetDdc = trim((string) ($data['ddc_prefix'] ?? $meta['ddc_prefix'] ?? ''));

        $misplacedReasons = [];
        if ($targetLocId > 0 && (int) ($collection['Location_id'] ?? 0) !== $targetLocId) {
            $misplacedReasons[] = 'Seharusnya di: ' . ($collection['location_name'] ?: 'Ruang lain');
        }
        if ($targetDdc !== '') {
            $call = strtoupper(trim((string) ($collection['CallNumber'] ?? '')));
            $dewey = strtoupper(trim((string) ($collection['DeweyNo'] ?? '')));
            $needle = strtoupper($targetDdc);
            if (strpos($call, $needle) !== 0 && strpos($dewey, $needle) !== 0) {
                $misplacedReasons[] = 'DDC/Panggil tidak sesuai target (' . $targetDdc . ')';
            }
        }
        $isMisplaced = !empty($misplacedReasons);

        $existing = $this->db->table('stockopnamedetail')->where('StockOpnameID', $id)
            ->where('CollectionID', $collection['ID'])->get()->getRowArray();
        if ($existing) {
            return $this->respond([
                'status' => true,
                'already_scanned' => true,
                'message' => 'Koleksi sudah tercatat pada sesi ini.',
                'data' => [
                    'detail_id' => $existing['ID'],
                    'StockOpnameID' => $id,
                    'CollectionID' => $collection['ID'],
                    'NomorBarcode' => $collection['NomorBarcode'],
                    'CallNumber' => $collection['CallNumber'],
                    'Title' => $collection['Title'],
                    'Author' => $collection['Author'],
                    'location_name' => $collection['location_name'] ?? '',
                    'is_misplaced' => $isMisplaced,
                    'misplaced_reason' => implode(' • ', $misplacedReasons),
                ],
            ]);
        }

        $nextId = $this->db->query('SELECT IFNULL(MAX(ID),0)+1 AS nxt FROM stockopnamedetail')->getRow()->nxt;
        $now = date('Y-m-d H:i:s');
        $this->db->table('stockopnamedetail')->insert([
            'ID' => $nextId,
            'StockOpnameID' => $id,
            'CollectionID' => $collection['ID'],
            'PrevLocationID' => $collection['Location_id'] ?? null,
            'CurrentLocationID' => $collection['Location_id'] ?? null,
            'PrevStatusID' => $collection['Status_id'] ?? null,
            'CurrentStatusID' => $collection['Status_id'] ?? null,
            'PrevCollectionRuleID' => $collection['Rule_id'] ?? null,
            'CurrentCollectionRuleID' => $collection['Rule_id'] ?? null,
            'CreateBy' => 1,
            'CreateDate' => $now,
            'CreateTerminal' => 'Mobile',
        ]);

        $detail = $this->db->table('stockopnamedetail sd')
            ->select('sd.ID as detail_id, sd.StockOpnameID, sd.CollectionID, sd.CurrentStatusID, c.NomorBarcode, c.CallNumber, loc.Name as location_name, cat.Title, cat.Author')
            ->join('collections c', 'c.ID = sd.CollectionID')
            ->join('locations loc', 'loc.ID = c.Location_id', 'left')
            ->join('catalogs cat', 'cat.ID = c.Catalog_id', 'left')
            ->where('sd.ID', $nextId)->get()->getRowArray();

        if (is_array($detail)) {
            $detail['is_misplaced'] = $isMisplaced;
            $detail['misplaced_reason'] = implode(' • ', $misplacedReasons);
        }

        return $this->respond([
            'status' => true,
            'already_scanned' => false,
            'message' => $isMisplaced
                ? 'Tercatat, namun PERHATIAN: buku salah rak!'
                : 'Koleksi berhasil ditambahkan ke stockopname.',
            'data' => $detail,
        ]);
    }

    // GET api/mobile/stockopname/session/{id}/progress
    public function progress($id = null)
    {
        $id = (int) $id;
        $session = $this->db->table('stockopname')->where('ID', $id)->get()->getRowArray();
        if (!$session) {
            return $this->failNotFound('Sesi stock opname tidak ditemukan.');
        }

        $meta = $this->parseMeta($session['Keterangan'] ?? '');
        $locationId = (int) ($this->request->getGet('location_id') ?? $meta['location_id'] ?? 0);
        $ddcPrefix = trim((string) ($this->request->getGet('ddc_prefix') ?? $meta['ddc_prefix'] ?? ''));

        $scannedRows = $this->db->table('stockopnamedetail sd')
            ->select('sd.CollectionID, c.NomorBarcode, c.CallNumber, c.Location_id, loc.Name as location_name, cat.Title, cat.Author, cat.DeweyNo')
            ->join('collections c', 'c.ID = sd.CollectionID', 'left')
            ->join('locations loc', 'loc.ID = c.Location_id', 'left')
            ->join('catalogs cat', 'cat.ID = c.Catalog_id', 'left')
            ->where('sd.StockOpnameID', $id)
            ->get()->getResultArray();

        $scannedIds = [];
        $misplacedItems = [];
        foreach ($scannedRows as $sr) {
            $cid = (int) ($sr['CollectionID'] ?? 0);
            if ($cid > 0) {
                $scannedIds[$cid] = true;
            }
            $reasons = [];
            if ($locationId > 0 && (int) ($sr['Location_id'] ?? 0) !== $locationId) {
                $reasons[] = 'Seharusnya di ' . ($sr['location_name'] ?: 'Ruang lain');
            }
            if ($ddcPrefix !== '') {
                $call = strtoupper(trim((string) ($sr['CallNumber'] ?? '')));
                $dewey = strtoupper(trim((string) ($sr['DeweyNo'] ?? '')));
                $needle = strtoupper($ddcPrefix);
                if (strpos($call, $needle) !== 0 && strpos($dewey, $needle) !== 0) {
                    $reasons[] = 'DDC/CallNumber di luar target ' . $ddcPrefix;
                }
            }
            if (!empty($reasons)) {
                $misplacedItems[] = [
                    'collection_id' => $cid,
                    'barcode' => $sr['NomorBarcode'] ?? '',
                    'title' => $sr['Title'] ?? 'Tanpa Judul',
                    'call_number' => $sr['CallNumber'] ?? '',
                    'location_name' => $sr['location_name'] ?? '',
                    'reason' => implode(' • ', $reasons),
                ];
            }
        }

        $targetQuery = $this->db->table('collections col')
            ->select('col.ID, col.NomorBarcode, col.CallNumber, col.Status_id, cs.Name as status_name, loc.Name as location_name, cat.Title, cat.Author')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->join('locations loc', 'loc.ID = col.Location_id', 'left')
            ->join('collectionstatus cs', 'cs.ID = col.Status_id', 'left')
            ->where('col.active', 1);

        if ($locationId > 0) {
            $targetQuery->where('col.Location_id', $locationId);
        }
        if ($ddcPrefix !== '') {
            $targetQuery->groupStart()
                ->like('col.CallNumber', $ddcPrefix, 'after')
                ->orLike('cat.DeweyNo', $ddcPrefix, 'after')
                ->groupEnd();
        }

        $targetRows = $targetQuery->orderBy('col.CallNumber', 'ASC')->get()->getResultArray();
        $targetTotal = count($targetRows);
        $scannedInTarget = 0;
        $missingItems = [];

        foreach ($targetRows as $tr) {
            $cid = (int) $tr['ID'];
            if (isset($scannedIds[$cid])) {
                $scannedInTarget++;
            } else {
                // Catat yang belum terpindai di rak target (termasuk status tersedia maupun dipinjam sebagai info)
                if (count($missingItems) < 150) {
                    $missingItems[] = [
                        'id' => $cid,
                        'barcode' => $tr['NomorBarcode'] ?? '',
                        'title' => $tr['Title'] ?? 'Tanpa Judul',
                        'author' => $tr['Author'] ?? '',
                        'call_number' => $tr['CallNumber'] ?? '',
                        'location_name' => $tr['location_name'] ?? '',
                        'status_id' => (int) ($tr['Status_id'] ?? 0),
                        'status_name' => $tr['status_name'] ?? '',
                    ];
                }
            }
        }

        $missingCount = max(0, $targetTotal - $scannedInTarget);

        return $this->respond([
            'status' => true,
            'data' => [
                'session_id' => $id,
                'location_id' => $locationId,
                'location_name' => $meta['location_name'] ?? '',
                'ddc_prefix' => $ddcPrefix,
                'target_total' => $targetTotal,
                'scanned_total' => count($scannedRows),
                'scanned_in_target' => $scannedInTarget,
                'missing_count' => $missingCount,
                'misplaced_count' => count($misplacedItems),
                'missing_items' => $missingItems,
                'misplaced_items' => $misplacedItems,
            ],
        ]);
    }

    // POST api/mobile/stockopname/session/{id}/sync
    public function sync($id = null)
    {
        $id = (int) $id;
        $session = $this->db->table('stockopname')->where('ID', $id)->get()->getRowArray();
        if (!$session) {
            return $this->failNotFound('Sesi stock opname tidak ditemukan.');
        }

        $data = $this->jsonInput();
        $items = $data['items'] ?? [];
        if (!is_array($items)) {
            return $this->failValidationErrors(['Format items tidak valid']);
        }

        $inserted = 0;
        $updated = 0;
        $unknown = 0;
        $now = date('Y-m-d H:i:s');

        $this->db->transBegin();
        try {
            $nextId = (int) ($this->db->query('SELECT IFNULL(MAX(ID),0) AS mx FROM stockopnamedetail')->getRow()->mx ?? 0);

            foreach ($items as $it) {
                if (!is_array($it)) {
                    continue;
                }
                $barcode = trim((string) ($it['barcode'] ?? ''));
                if ($barcode === '') {
                    continue;
                }

                $collection = $this->db->table('collections')->where('NomorBarcode', $barcode)->get()->getRowArray();
                if (!$collection) {
                    $unknown++;
                    continue;
                }

                $newStatusId = isset($it['status_id']) && (int) $it['status_id'] > 0
                    ? (int) $it['status_id']
                    : (int) ($collection['Status_id'] ?? 1);

                if (isset($it['status_id']) && (int) $it['status_id'] > 0 && (int) ($collection['Status_id'] ?? 0) !== $newStatusId) {
                    $this->db->table('collections')->where('ID', $collection['ID'])->update([
                        'Status_id' => $newStatusId,
                        'UpdateDate' => $now,
                    ]);
                }

                $existing = $this->db->table('stockopnamedetail')
                    ->where('StockOpnameID', $id)
                    ->where('CollectionID', $collection['ID'])
                    ->get()->getRowArray();

                if ($existing) {
                    if ((int) ($existing['CurrentStatusID'] ?? 0) !== $newStatusId) {
                        $this->db->table('stockopnamedetail')->where('ID', $existing['ID'])->update([
                            'CurrentStatusID' => $newStatusId,
                        ]);
                        $updated++;
                    }
                } else {
                    $nextId++;
                    $scannedAt = !empty($it['scanned_at']) ? date('Y-m-d H:i:s', strtotime((string) $it['scanned_at'])) : $now;
                    $this->db->table('stockopnamedetail')->insert([
                        'ID' => $nextId,
                        'StockOpnameID' => $id,
                        'CollectionID' => $collection['ID'],
                        'PrevLocationID' => $collection['Location_id'] ?? null,
                        'CurrentLocationID' => $collection['Location_id'] ?? null,
                        'PrevStatusID' => $collection['Status_id'] ?? null,
                        'CurrentStatusID' => $newStatusId,
                        'PrevCollectionRuleID' => $collection['Rule_id'] ?? null,
                        'CurrentCollectionRuleID' => $collection['Rule_id'] ?? null,
                        'CreateBy' => 1,
                        'CreateDate' => $scannedAt,
                        'CreateTerminal' => 'Mobile',
                    ]);
                    $inserted++;
                }
            }

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return $this->failServerError('Gagal sinkronisasi stock opname: ' . $e->getMessage());
        }

        $totalCount = (int) $this->db->table('stockopnamedetail')->where('StockOpnameID', $id)->countAllResults();

        return $this->respond([
            'status' => true,
            'message' => 'Sinkronisasi stock opname berhasil.',
            'data' => [
                'session_id' => $id,
                'inserted' => $inserted,
                'updated' => $updated,
                'unknown' => $unknown,
                'item_count' => $totalCount,
            ],
        ]);
    }

    // POST api/mobile/stockopname/session/{id}/finish
    public function finish($id = null)
    {
        $id = (int) $id;
        $session = $this->db->table('stockopname')->where('ID', $id)->get()->getRowArray();
        if (!$session) {
            return $this->failNotFound('Sesi stock opname tidak ditemukan.');
        }
        $this->db->table('stockopname')->where('ID', $id)->update([
            'active' => 0,
            'UpdateDate' => date('Y-m-d H:i:s'),
            'UpdateBy' => 1,
            'UpdateTerminal' => 'Mobile',
        ]);
        $count = (int) $this->db->table('stockopnamedetail')->where('StockOpnameID', $id)->countAllResults();
        return $this->respond([
            'status' => true,
            'message' => 'Sesi stock opname selesai.',
            'data' => ['id' => $id, 'item_count' => $count],
        ]);
    }

    // GET api/mobile/stockopname/session/{id}/items
    public function items($id = null)
    {
        $id = (int) $id;
        $rows = $this->db->table('stockopnamedetail sd')
            ->select('sd.ID as detail_id, sd.CollectionID, sd.CurrentStatusID, c.NomorBarcode, c.CallNumber, cat.Title, cat.Author')
            ->join('collections c', 'c.ID = sd.CollectionID')
            ->join('catalogs cat', 'cat.ID = c.Catalog_id', 'left')
            ->where('sd.StockOpnameID', $id)
            ->orderBy('sd.ID', 'DESC')
            ->get()->getResultArray();
        return $this->respond(['status' => true, 'data' => $rows]);
    }

    // POST api/mobile/stockopname/detail/{detailId}/status
    public function updateDetailStatus($detailId = null)
    {
        $detailId = (int) $detailId;
        $data = $this->jsonInput();
        $statusId = (int) ($data['status_id'] ?? 0);
        if ($statusId < 1) {
            return $this->failValidationErrors(['status_id wajib diisi']);
        }
        $detail = $this->db->table('stockopnamedetail')->where('ID', $detailId)->get()->getRowArray();
        if (!$detail) {
            return $this->failNotFound('Detail stockopname tidak ditemukan.');
        }
        $this->db->table('stockopnamedetail')->where('ID', $detailId)->update([
            'CurrentStatusID' => $statusId,
            'UpdateBy' => 1,
            'UpdateDate' => date('Y-m-d H:i:s'),
            'UpdateTerminal' => 'Mobile',
        ]);
        // opsional: update koleksi seperti web
        if (!empty($detail['CollectionID'])) {
            try {
                $this->db->table('collections')->where('ID', $detail['CollectionID'])->update(['status_id' => $statusId]);
            } catch (\Throwable $e) {
            }
        }
        return $this->respond(['status' => true, 'message' => 'Status detail diperbarui.']);
    }
}
