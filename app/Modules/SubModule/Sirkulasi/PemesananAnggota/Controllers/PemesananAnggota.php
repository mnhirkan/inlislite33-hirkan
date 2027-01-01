<?php

namespace PemesananAnggota\Controllers;

class PemesananAnggota extends \Base\Controllers\BaseController
{
	public function __construct()
	{
		helper('pemesanan');
		helper('menu');
	}

	protected function collectionBarcode($collectionId)
	{
		$db  = db_connect('data');
		$row = $db->table('collections')->select('NomorBarcode')->where('ID', (int) $collectionId)->get()->getRow();
		return $row ? trim((string) $row->NomorBarcode) : '';
	}

	private function statusCounts()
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
		return $counts;
	}

	public function index()
	{
		$this->data['title']  = 'Pesanan Buku';
		$status               = $this->request->getGet('status');
		$q                    = trim((string) $this->request->getGet('q'));

		$allowedStatus = in_array($status, pemesanan_statuses(), true) ? $status : null;
		$rows          = pemesanan_all(null, $allowedStatus);

		if ($q !== '') {
			$needle = strtolower($q);
			$rows   = array_values(array_filter($rows, function ($r) use ($needle) {
				$hay = strtolower(($r->member_name ?? '') . ' ' . ($r->memberId ?? '') . ' ' . ($r->title ?? '') . ' ' . ($r->author ?? ''));
				return strpos($hay, $needle) !== false;
			}));
		}

		$this->data['rows']   = $rows;
		$this->data['status'] = $status;
		$this->data['q']      = $q;
		$this->data['counts'] = $this->statusCounts();

		echo view('PemesananAnggota\Views\index', $this->data);
	}

	public function koleksi($catalogId)
	{
		$db   = db_connect('data');
		$rows = $db->table('collections')
			->select('ID, NomorBarcode')
			->where('Catalog_id', (int) $catalogId)
			->where('Status_id', 1)
			->where('active', 1)
			->orderBy('ID', 'ASC')
			->get()->getResult();
		return $this->response->setJSON(['success' => true, 'data' => $rows]);
	}

	public function siapkan($id)
	{
		$collectionId = (int) $this->request->getPost('collectionId');
		$note         = (string) $this->request->getPost('note');

		if ($collectionId < 1) {
			$order = pemesanan_find($id);
			if ($order) {
				$db           = db_connect('data');
				$collectionId = pemesanan_pick_available_collection($db, $order->catalogId);
			}
		}

		$res = pemesanan_set_siap($id, login_id(), $note, $collectionId);

		if ($this->request->isAJAX()) {
			return $this->response->setJSON($res);
		}
		$this->session->setFlashdata('toastr_msg', $res['message']);
		$this->session->setFlashdata('toastr_type', $res['success'] ? 'success' : 'warning');
		return redirect()->to(base_url('pemesanan-anggota'));
	}

	public function batalkan($id)
	{
		$reason = trim((string) $this->request->getPost('reason'));
		$res    = pemesanan_set_batal($id, login_id(), $reason);

		if ($this->request->isAJAX()) {
			return $this->response->setJSON($res);
		}
		$this->session->setFlashdata('toastr_msg', $res['message']);
		$this->session->setFlashdata('toastr_type', $res['success'] ? 'success' : 'warning');
		return redirect()->to(base_url('pemesanan-anggota'));
	}

	public function proses($id)
	{
		$order = pemesanan_find($id);
		if (!$order) {
			$this->session->setFlashdata('toastr_msg', 'Pesanan tidak ditemukan.');
			$this->session->setFlashdata('toastr_type', 'warning');
			return redirect()->to(base_url('pemesanan-anggota'));
		}

		$barcode = '';
		if (!empty($order->collectionId)) {
			$barcode = $this->collectionBarcode($order->collectionId);
		}

		if ($barcode === '') {
			$db  = db_connect('data');
			$cid = pemesanan_pick_available_collection($db, $order->catalogId);
			if ($cid) {
				$barcode = $this->collectionBarcode($cid);
				$db->table('bookinglogs')->where('ID', (int) $order->ID)->update([
					'collectionId' => $cid,
					'updatedAt'    => date('Y-m-d H:i:s'),
				]);
			}
		}

		if ($barcode === '') {
			$this->session->setFlashdata('toastr_msg', 'Tidak ada eksemplar yang tersedia untuk dipinjam.');
			$this->session->setFlashdata('toastr_type', 'warning');
			return redirect()->to(base_url('pemesanan-anggota'));
		}

		return redirect()->to('sirkulasi-peminjaman/create?MemberNo=' . urlencode($order->memberId) . '&NomorBarcode=' . urlencode($barcode));
	}
}
