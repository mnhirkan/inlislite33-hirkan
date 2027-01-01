<?php

namespace ApiMobile\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Booking extends ResourceController
{
    use ResponseTrait;

    public function __construct()
    {
        helper('pemesanan');
    }

    private function staffId()
    {
        $user = $this->request->user ?? null;
        return (int) ($user->user_id ?? 0);
    }

    private function normalizeStatus($status)
    {
        $status = trim((string) $status);
        if ($status === '' || strtolower($status) === 'semua' || strtolower($status) === 'all') {
            return null;
        }
        return in_array($status, pemesanan_statuses(), true) ? $status : null;
    }

    private function mapRow($r)
    {
        return [
            'id'            => (int) $r->ID,
            'member_no'     => (string) ($r->memberId ?? ''),
            'member_name'   => (string) ($r->member_name ?? ''),
            'member_phone'  => (string) ($r->member_phone ?? ''),
            'catalog_id'    => (int) ($r->catalogId ?? 0),
            'title'         => (string) ($r->title ?? ''),
            'author'        => (string) ($r->author ?? ''),
            'cover'         => (string) ($r->cover ?? ''),
            'barcode'       => trim((string) ($r->barcode_no ?? '')),
            'call_number'   => trim((string) ($r->call_number ?? '')),
            'location_name' => trim((string) ($r->location_name ?? '')),
            'collection_id' => (int) ($r->collectionId ?? 0),
            'status'        => (string) ($r->bookingStatus ?? ''),
            'status_label'  => pemesanan_status_label($r->bookingStatus ?? ''),
            'booking_date'  => (string) ($r->bookingDate ?? ''),
            'pickup_type'   => (string) ($r->pickupType ?? 'ambil_sendiri'),
            'staff_note'    => (string) ($r->staffNote ?? ''),
            'cancel_reason' => (string) ($r->cancelReason ?? ''),
            'updated_at'    => (string) ($r->updatedAt ?? ''),
        ];
    }

    // GET api/mobile/booking
    public function index()
    {
        $status  = $this->normalizeStatus($this->request->getGet('status'));
        $keyword = strtolower(trim((string) $this->request->getGet('keyword')));
        $sort    = strtolower(trim((string) $this->request->getGet('sort')));
        $limit   = (int) ($this->request->getGet('limit') ?: 20);
        $offset  = (int) ($this->request->getGet('offset') ?: 0);
        if ($limit < 1 || $limit > 100) {
            $limit = 20;
        }
        if ($offset < 0) {
            $offset = 0;
        }

        $rows = pemesanan_all(null, $status, $sort === 'shelf' ? 'shelf' : '');

        if ($keyword !== '') {
            $rows = array_values(array_filter($rows, function ($r) use ($keyword) {
                $hay = strtolower(($r->member_name ?? '') . ' ' . ($r->memberId ?? '') . ' ' . ($r->title ?? '') . ' ' . ($r->author ?? '') . ' ' . ($r->barcode_no ?? '') . ' ' . ($r->call_number ?? '') . ' ' . ($r->location_name ?? ''));
                return strpos($hay, $keyword) !== false;
            }));
        }

        $total = count($rows);
        $page  = array_slice($rows, $offset, $limit);

        return $this->respond([
            'status' => true,
            'data'   => [
                'items'  => array_map([$this, 'mapRow'], $page),
                'total'  => $total,
                'limit'  => $limit,
                'offset' => $offset,
                'status' => $status,
            ],
        ]);
    }

    // GET api/mobile/booking/summary
    public function summary()
    {
        $db     = db_connect('data');
        $counts = array_fill_keys(pemesanan_statuses(), 0);
        $rows   = $db->table('bookinglogs')
            ->select('bookingStatus, COUNT(*) AS total')
            ->groupBy('bookingStatus')
            ->get()->getResult();

        foreach ($rows as $r) {
            $counts[(string) $r->bookingStatus] = (int) $r->total;
        }

        $counts['Semua'] = array_sum($counts);

        return $this->respond([
            'status' => true,
            'data'   => [
                'counts'    => $counts,
                'proses'    => (int) ($counts['Proses'] ?? 0),
                'siap'      => (int) ($counts['Siap diambil'] ?? 0),
                'dibatalkan'=> (int) ($counts['Dibatalkan'] ?? 0),
                'selesai'   => (int) ($counts['Selesai'] ?? 0),
            ],
        ]);
    }

    // GET api/mobile/booking/(:num)/collections
    public function collections($id = null)
    {
        $order = pemesanan_find($id);
        if (!$order) {
            return $this->failNotFound('Pesanan tidak ditemukan.');
        }

        $db   = db_connect('data');
        $rows = $db->table('collections')
            ->select('ID, NomorBarcode, CallNumber')
            ->where('Catalog_id', (int) $order->catalogId)
            ->where('Status_id', 1)
            ->where('active', 1)
            ->orderBy('ID', 'ASC')
            ->get()->getResultArray();

        return $this->respond(['status' => true, 'data' => $rows]);
    }

    // POST api/mobile/booking/(:num)/siap
    public function siap($id = null)
    {
        $collectionId = (int) ($this->request->getVar('collection_id') ?? 0);
        $barcode      = trim((string) ($this->request->getVar('barcode') ?? ''));
        $note         = (string) ($this->request->getVar('note') ?? '');
        $order        = pemesanan_find($id);

        if (!$order) {
            return $this->failNotFound('Pesanan tidak ditemukan.');
        }

        $db = db_connect('data');
        if ($barcode !== '') {
            $colRow = $db->table('collections')
                ->where('NomorBarcode', $barcode)
                ->where('active', 1)
                ->get()->getRow();
            if (!$colRow) {
                return $this->failNotFound('Barcode eksemplar "' . $barcode . '" tidak ditemukan.');
            }
            $collectionId = (int) $colRow->ID;
        }

        if ($collectionId < 1) {
            $collectionId = pemesanan_pick_available_collection($db, $order->catalogId);
        }

        $res = pemesanan_set_siap($id, $this->staffId(), $note, $collectionId);
        if (!$res['success']) {
            return $this->fail($res['message']);
        }

        $updated = pemesanan_find($id);

        return $this->respond([
            'status'  => true,
            'message' => $res['message'],
            'data'    => $updated ? $this->mapRow($updated) : null,
        ]);
    }

    // POST api/mobile/booking/(:num)/convert-loan
    public function convertLoan($id = null)
    {
        $order = pemesanan_find($id);
        if (!$order) {
            return $this->failNotFound('Pesanan tidak ditemukan.');
        }
        if (!in_array((string) $order->bookingStatus, ['Siap diambil', 'Proses'], true)) {
            return $this->fail('Pesanan berstatus "' . $order->bookingStatus . '" tidak dapat dikonversi menjadi pinjaman.');
        }

        $db = db_connect('data');
        $member = $db->table('members m')
            ->select('m.*, ja.MaxPinjamKoleksi, ja.MaxLoanDays')
            ->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left')
            ->where('m.MemberNo', trim((string) $order->memberId))
            ->where('m.IsKeranjang', 0)
            ->get()->getRowArray();

        if (!$member) {
            return $this->failNotFound('Data anggota pemesan (' . $order->memberId . ') tidak ditemukan.');
        }

        if ((int) ($member['StatusAnggota_id'] ?? 0) !== 3) {
            return $this->fail('Status anggota "' . ($member['Fullname'] ?? $order->memberId) . '" belum Aktif.');
        }

        $collectionId = (int) ($this->request->getVar('collection_id') ?? 0);
        $barcode      = trim((string) ($this->request->getVar('barcode') ?? ''));

        if ($barcode !== '') {
            $colRow = $db->table('collections')
                ->where('NomorBarcode', $barcode)
                ->where('active', 1)
                ->get()->getRowArray();
            if (!$colRow) {
                return $this->failNotFound('Barcode "' . $barcode . '" tidak ditemukan.');
            }
            $collectionId = (int) $colRow['ID'];
        } elseif ($collectionId < 1) {
            $collectionId = (int) ($order->collectionId ?? 0);
        }

        if ($collectionId < 1) {
            $collectionId = pemesanan_pick_available_collection($db, (int) $order->catalogId);
        }

        if ($collectionId < 1) {
            return $this->fail('Tidak ada eksemplar tersedia untuk judul ini.');
        }

        $col = $db->table('collections col')
            ->select('col.*, cat.Title, cat.Author')
            ->join('catalogs cat', 'cat.ID = col.Catalog_id', 'left')
            ->where('col.ID', $collectionId)
            ->get()->getRowArray();

        if (!$col) {
            return $this->failNotFound('Eksemplar tidak ditemukan.');
        }

        $alreadyLoaned = $db->table('collectionloanitems')
            ->where('Collection_id', $collectionId)
            ->where('LoanStatus', 'Loan')
            ->countAllResults();

        if ((int) ($col['Status_id'] ?? 1) !== 1 || $alreadyLoaned > 0) {
            return $this->fail('Eksemplar ' . ($col['NomorBarcode'] ?? $collectionId) . ' sedang dipinjam atau tidak tersedia.');
        }

        $loanDays = max(1, (int) ($member['MaxLoanDays'] ?? 7));
        $branchId = (int) ($member['Branch_id'] ?? $col['Branch_id'] ?? $this->request->user->branch_id ?? 1);
        $userId   = max(1, $this->staffId());
        $memberId = (int) $member['ID'];

        $db->transBegin();
        try {
            $todayPrefix = date('ymd');
            $maxRow = $db->query(
                "SELECT MAX(ID) AS max_id FROM collectionloans WHERE ID LIKE ?",
                [$todayPrefix . '%']
            )->getRow();
            $lastNumber = ($maxRow && $maxRow->max_id)
                ? (int) substr((string) $maxRow->max_id, -5)
                : 0;
            $increment = $lastNumber + 1;
            $loanId = $todayPrefix . str_pad((string) $increment, 5, '0', STR_PAD_LEFT);
            while ($db->table('collectionloans')->where('ID', $loanId)->countAllResults() > 0) {
                $increment++;
                $loanId = $todayPrefix . str_pad((string) $increment, 5, '0', STR_PAD_LEFT);
            }

            $now     = date('Y-m-d H:i:s');
            $dueDate = date('Y-m-d H:i:s', strtotime('+' . $loanDays . ' days'));

            $db->table('collectionloans')->insert([
                'ID'                 => $loanId,
                'CollectionCount'    => 1,
                'Member_id'          => $memberId,
                'LocationLibrary_id' => $branchId,
                'Branch_id'          => $branchId,
                'CreateBy'           => $userId,
                'CreateDate'         => $now,
                'CreateTerminal'     => $this->request->getIPAddress(),
            ]);

            $db->table('collectionloanitems')->insert([
                'CollectionLoan_id' => $loanId,
                'LoanDate'          => $now,
                'DueDate'           => $dueDate,
                'LoanStatus'        => 'Loan',
                'Collection_id'     => $collectionId,
                'member_id'         => $memberId,
                'Branch_id'         => $branchId,
                'CreateBy'          => $userId,
                'CreateDate'        => $now,
            ]);

            $db->table('collections')
                ->where('ID', $collectionId)
                ->update(['Status_id' => 5]);

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->failServerError('Gagal mengonversi pesanan ke peminjaman: ' . $e->getMessage());
        }

        // Tandai pesanan selesai setelah transaksi loan berhasil
        pemesanan_set_dipenuhi((int) $id);

        // Pengiriman email otomatis bukti peminjaman dari pesanan dinonaktifkan.

        return $this->respondCreated([
            'status'  => true,
            'message' => 'Pesanan berhasil diproses menjadi peminjaman!',
            'data'    => [
                'loan_id'      => $loanId,
                'due_date'     => date('Y-m-d', strtotime($dueDate)),
                'member_no'    => $member['MemberNo'],
                'member_name'  => $member['Fullname'],
                'member_phone' => $member['Phone'] ?? '',
                'barcode'      => $col['NomorBarcode'] ?? '',
                'call_number'  => $col['CallNumber'] ?? '',
                'title'        => $col['Title'] ?? ($order->title ?? ''),
            ],
        ]);
    }

    // POST api/mobile/booking/(:num)/batal
    public function batal($id = null)
    {
        $reason = trim((string) ($this->request->getVar('reason') ?? ''));
        if ($reason === '') {
            return $this->fail('Alasan pembatalan wajib diisi.');
        }

        $res = pemesanan_set_batal($id, $this->staffId(), $reason);
        if (!$res['success']) {
            return $this->fail($res['message']);
        }

        return $this->respond(['status' => true, 'message' => $res['message']]);
    }
}
