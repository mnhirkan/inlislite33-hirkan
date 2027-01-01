<?php

namespace Pengembalian\Controllers\Api;

use CodeIgniter\API\ResponseTrait;
use App\Libraries\DataTable;
use Peminjaman\Models\CollectionLoanModel;

//use Hermawan\DataTables\DataTable;

class Pengembalian extends \Base\Controllers\BaseResourceController
{
	use ResponseTrait;
	protected $pengembalianModel;
	protected $validation;
	protected $session;
	protected $modulePath;
	protected $uploadPath;
	protected $collectionLoanModel;
	public $collectionModel;
	protected $collectionLoanItemModel;
	protected $cart;
	protected $pelanggaranModel;

	function __construct()
	{
		$this->pengembalianModel = new \Pengembalian\Models\PengembalianModel();
		$this->collectionLoanItemModel = new \Peminjaman\Models\CollectionLoanItemModel();
		$this->collectionLoanModel = new \Peminjaman\Models\CollectionLoanModel();
		$this->collectionModel = new \Peminjaman\Models\CollectionModel();
		$this->pelanggaranModel = new \Pelanggaran\Models\PelanggaranModel();
		$this->validation = \Config\Services::validation();
		$this->session = session();
		$this->modulePath = ROOTPATH . 'public/uploads/pengembalian/';
		$this->uploadPath = WRITEPATH . 'uploads/';
		$this->cart = new \App\Libraries\Cart();

		if (!file_exists($this->modulePath)) {
			mkdir($this->modulePath);
		}

		helper('reference');
		helper('pengembalian');
	}

	public function datatable($slug = null)
	{
		set_time_limit(120);
		$db = db_connect();

		// 1. Menggabungkan Select agar lebih ringkas
		$builder = $db->table('collectionloans cl')
			->select('
            cli.ID, cli.ID as action, cli.CollectionLoan_id, cli.LoanDate, 
            cli.DueDate, cli.ActualReturn, cli.LateDays, cl.UpdateDate, 
            col.NomorBarcode, a.Title, a.PublishLocation, a.Publisher, 
            a.PublishYear, m.Fullname, m.MemberNo, loc.Name as LocationLibrary
        ')
			->join('collectionloanitems cli', 'cli.CollectionLoan_id = cl.ID')
			->join('collections col', 'col.ID = cli.Collection_id')
			->join('catalogs a', 'a.ID = col.Catalog_id')
			->join('members m', 'm.ID = cli.member_id')
			->join('location_library loc', 'loc.ID = col.Location_Library_id')
			->where('cli.LoanStatus', 'Return')
			->orderBy('cli.ActualReturn', 'DESC');

		$countBuilder = $db->table('collectionloanitems')
			->where('LoanStatus', 'Return');

		$dataTable = DataTable::of($builder)
			->setCountBuilder($countBuilder)
			->setForceIndex('cli', 'idx_cli_loanstatus_actualreturn')
			->addNumbering('no')
			->edit('CollectionLoan_id', function ($row) {
				$strukUrl = site_url('sirkulasi-pengembalian/success?loan_id=' . urlencode($row->CollectionLoan_id));
				return '<div class="trx-group-bar">'
					. '<div class="trx-group-info">'
					. '<span class="trx-id-pill"><i class="fa fa-hashtag"></i>' . esc($row->CollectionLoan_id) . '</span>'
					. '<span class="trx-member-name"><i class="fa fa-user-circle"></i> ' . esc($row->Fullname) . '</span>'
					. '<span class="trx-member-id">ID: ' . esc($row->MemberNo) . '</span>'
					. '</div>'
					. '<a href="' . $strukUrl . '" onclick="event.stopPropagation();" class="btn-struk-trx" title="Buka & Cetak Struk Pengembalian">'
					. '<span class="btn-struk-icon"><i class="fa fa-print"></i></span>'
					. '<span class="btn-struk-label">Struk Kembali</span>'
					. '<i class="fa fa-angle-right btn-struk-arrow"></i>'
					. '</a>'
					. '</div>';
			})
			->edit('NomorBarcode', function ($row) {
				return '<span class="badge badge-light border text-dark" style="font-family:monospace;font-size:12px;font-weight:700;padding:4px 8px;">' . esc($row->NomorBarcode) . '</span>';
			})
			->edit('Title', function ($row) {
				$pub = trim(($row->Publisher ?: '') . (!empty($row->PublishYear) ? ' (' . $row->PublishYear . ')' : ''));
				return '<div style="font-weight:700;color:#0f172a;line-height:1.35;">' . esc($row->Title) . '</div>'
					. ($pub ? '<small class="text-muted">' . esc($pub) . '</small>' : '');
			})
			->edit('LoanDate', function ($row) {
				$pinjam = !empty($row->LoanDate) ? date('d/m/Y', strtotime($row->LoanDate)) : '-';
				$tempo  = !empty($row->DueDate)  ? date('d/m/Y', strtotime($row->DueDate))  : '-';
				return '<div class="text-nowrap" style="font-size:12px;line-height:1.45;">'
					. '<div><span class="text-muted">Pinjam:</span> <b>' . $pinjam . '</b></div>'
					. '<div><span class="text-muted">Tempo:</span> <b class="text-dark">' . $tempo . '</b></div>'
					. '</div>';
			})
			->edit('ActualReturn', function ($row) {
				return !empty($row->ActualReturn) ? '<b style="font-size:12.5px;">' . date('d/m/Y', strtotime($row->ActualReturn)) . '</b>' : '-';
			})
			->edit('LateDays', function ($row) {
				$locHtml = '<div class="small text-muted mt-1">' . esc($row->LocationLibrary ?: '-') . '</div>';
				if (empty($row->DueDate) || empty($row->ActualReturn)) {
					return '-' . $locHtml;
				}
				$dueTs = strtotime($row->DueDate);
				$retTs = strtotime($row->ActualReturn);
				if ($retTs <= $dueTs) {
					return '<span class="badge badge-success badge-pill">Tepat Waktu</span>' . $locHtml;
				}
				$lateDays = 0;
				$ts = strtotime('+1 day', $dueTs);
				while ($ts <= $retTs) {
					if (!in_array(date('N', $ts), ['6', '7'])) $lateDays++;
					$ts = strtotime('+1 day', $ts);
				}
				if ($lateDays == 0) {
					return '<span class="badge badge-success badge-pill">Tepat Waktu</span>' . $locHtml;
				}
				return '<span class="badge badge-danger badge-pill">Terlambat +' . $lateDays . ' hari</span>' . $locHtml;
			})
			->toJson();

		return $dataTable;
	}

	public function create()
	{
		// Ambil data JSON dari request
		$json = $this->request->getJSON();

		if (!$json) {
			return $this->fail('Invalid JSON input', 400);
		}

		// $member_id = $json->member_id ?? null;
		// $branch_id = $json->branch_id ?? null;
		$collection_id = $json->collection_id ?? null;
		$user_id = $json->user_id ?? null;


		// Validasi input
		if (!$collection_id || !$user_id) {
			return $this->fail('Missing required fields', 400);
		}

		try {
			// Check if member exists
			$collectionloanitems = $this->collectionLoanItemModel
				->where('LoanStatus', 'Loan')
				->where('Collection_id', $collection_id)
				->first();

			if (!$collectionloanitems) { // Use `!` to check if $collectionloanitems is null
				return $this->fail('Collection loan items not found', 404);
			}

			// $member_id = $collectionloanitems->member_id;
			$ID = $collectionloanitems->ID;



			// Simpan ke tabel collectionloanitems
			$loanItemData = [
				'LoanStatus' => "Return", // Atur status peminjaman sesuai kebutuhan
				'ActualReturn' => date('Y-m-d H:i:s'),

				'UpdateBy' => $user_id,
				'UpdateDate' => date('Y-m-d H:i:s'),
				'CreateTerminal' => $this->request->getIPAddress(),
			];

			$this->collectionLoanItemModel->update($ID, $loanItemData);

			// Update status koleksi menjadi 5
			$this->collectionModel->where('id', $collection_id)
				->set(['Status_id' => 1])
				->update();

			// Kirim respons sukses
			return $this->respond(['message' => 'Loan return created successfully'], 200);
		} catch (\Exception $e) {
			return $this->fail('Error: ' . $e->getMessage(), 500);
		}
	}
	public function loan_datatable()
	{
		$db = db_connect();
		$builder = $db->table('collections col')
			->select('cli.ID, cli.ID as action')
			->select('cli.CollectionLoan_id, cli.LoanDate, cli.DueDate, cli.ActualReturn, cli.LateDays')
			->select('col.NomorBarcode, col.UpdateDate')
			->select('cat.Title, cat.PublishLocation, cat.Publisher, cat.PublishYear')
			->select('m.Fullname, m.MemberNo')
			->join('catalogs cat', 'cat.ID = col.Catalog_id')
			->join('collectionloanitems cli', 'cli.Collection_id = col.ID')
			->join('members m', 'm.ID = cli.member_id')
			->where('cli.LoanStatus', 'Loan');
		if (!empty(branch_id())) {
			$builder->where('col.Branch_id', branch_id());
		}

		$cart_cli_arr = array();
		$carts = get_cart_return();
		if (!empty($carts)) {
			foreach ($carts as $row) {
				$cart_cli_arr[] = $row->options->collection->ID;
			}
			if (!empty($cart_cli_arr)) {
				$builder->whereNotIn('col.ID', $cart_cli_arr);
			}
		}

		$dataTable = DataTable::of($builder)
			->addNumbering('no')
			->edit('ID', function ($row) {
				$html = '';
				if ($row->DueDate > date('Y-m-d')) {
					$html = '<input type="checkbox" class="check" name="ID[]" value="' . $row->ID . '">';
				}
				return $html;
			})
			->edit('NomorBarcode', function ($row) {
				$html =
					'<div class="widget-content p-0">
					<div class="widget-content-wrapper">
						<div class="widget-content-left mr-3">
							<i class="far fa-qrcode fa-2x text-info"></i>
						</div>
						<div class="widget-content-left">
							<div class="widget-heading">' . $row->NomorBarcode . '</div>
							<div class="widget-subheading">' . $row->MemberNo . '</div>
						</div>
					</div>
				</div>';
				return $html;
			})
			->edit('Title', function ($row) {
				$html =
					'<div class="widget-content p-0">
					<div class="widget-content-wrapper">
						<div class="widget-content-left mr-3">
							<i class="far fa-book fa-2x text-info"></i>
						</div>
						<div class="widget-content-left">
							<div class="widget-heading text-primary">' . $row->Publisher . '</div>
							<div class="widget-heading">' . $row->Title . '</div>
						</div>
					</div>
				</div>';
				return $html;
			})
			->edit('LoanDate', function ($row) {
				$html  =  '<badge class="badge badge-primary badge-pill">' . $row->LoanDate . '</badge>';
				$html .=  '<badge class="badge badge-warning badge-pill">' . $row->DueDate . '</badge>';
				return $html;
			})
			->edit('LateDays', function ($row) {
				$today = date('Y-m-d');
				$todayTs = strtotime($today);
				$dueTs = strtotime($row->DueDate);

				if ($row->DueDate > $today) {
					$startTs = $todayTs;
					$endTs = $dueTs;
					$skip = $today;
				} else {
					$startTs = $dueTs;
					$endTs = $todayTs;
					$skip = $row->DueDate;
				}

				$count = 0;
				$ts = strtotime('+1 day', $startTs);
				while ($ts <= $endTs) {
					if (date('Y-m-d', $ts) != $skip && !in_array(date('N', $ts), ['6', '7'])) {
						$count++;
					}
					$ts = strtotime('+1 day', $ts);
				}

				if ($row->DueDate > $today) {
					$diff = ($count == 0) ? '+' . $count : '-' . $count;
					$diff_class = ($count <= 3) ? (($count == 0) ? 'info' : 'warning') : 'secondary';
				} else {
					$diff = '+' . $count;
					$diff_class = ($count > 0) ? 'danger' : 'info';
				}

				return '<badge class="badge badge-' . $diff_class . ' badge-pill">' . $diff . ' hari</badge>';
			})
			->edit('UpdateDate', function ($row) {
				$html  =  '<badge class="badge badge-info badge-pill">' . $row->UpdateDate . '</badge>';
				return $html;
			})
			->edit('action', function ($row) {
				$edit = '<a href="javascript:void(0);" data-href="' . base_url('api/sirkulasi-pengembalian/detail/' . $row->ID) . '" data-toggle="tooltip" data-placement="top" title="Ubah" class="btn btn-primary show-data"><i class="pe-7s-note font-weight-bold"> </i></a>';
				$delete = '<a href="javascript:void(0);" data-href="' . base_url('pengembalian/delete/' . $row->ID) . '" data-toggle="tooltip" data-placement="top" title="Hapus " class="btn btn-danger remove-data"><i class="pe-7s-trash font-weight-bold"> </i></a>';
				return $edit . ' ' . $delete;
			})
			->toJson();
		return $dataTable;
	}

	public function save_violation()
	{
		if (!$this->request->isAJAX()) {
			return redirect()->back();
		}

		try {
			$collectionLoanItemId = $this->request->getPost('collection_loan_item_id');
			$lateDays = $this->request->getPost('late_days');

			// Validasi input
			$validation = \Config\Services::validation();
			$validation->setRules([
				'jenis_pelanggaran_id' => 'required',
				'jenis_denda_id' => 'required',
				'jumlah_denda' => 'required|numeric',
			]);

			if (!$validation->withRequest($this->request)->run()) {
				return $this->response->setJSON([
					'success' => false,
					'message' => 'Validasi gagal. Periksa kembali form Anda.'
				]);
			}

			// Get loan item data
			$loanItem =	$this->collectionLoanItemModel->find($collectionLoanItemId);

			if (!$loanItem) {
				return $this->response->setJSON([
					'success' => false,
					'message' => 'Data peminjaman tidak ditemukan'
				]);
			}

			$jenisPelanggaranId = $this->request->getPost('jenis_pelanggaran_id');
			$jenisDendaId = $this->request->getPost('jenis_denda_id');

			// Hitung denda berdasarkan hari keterlambatan
			$dendaPerHari = $this->request->getPost('jumlah_denda');
			$jumlahDenda = $dendaPerHari * $lateDays;

			// Hitung jumlah suspend
			$jumlahSuspend = $this->request->getPost('jumlah_suspend') ?: 0;

			$pelanggaranData = [
				'CollectionLoan_id' => $loanItem->CollectionLoan_id,
				'CollectionLoanItem_id' => $collectionLoanItemId,
				'JenisPelanggaran_id' => $jenisPelanggaranId,
				'JenisDenda_id' => $jenisDendaId,
				'JumlahDenda' => $jumlahDenda,
				'JumlahSuspend' => $jumlahSuspend,
				'Member_id' => $this->request->getPost('member_id'),
				'Collection_id' => $this->request->getPost('collection_id'),
				'Paid' => 1, // Belum dibayar
				'active' => 1,
				'CreateBy' => session()->get('user_id'),
				'CreateDate' => date('Y-m-d H:i:s'),
				'CreateTerminal' => $this->request->getIPAddress()
			];

			$this->pelanggaranModel->insert($pelanggaranData);

			return $this->response->setJSON([
				'success' => true,
				'message' => 'Pelanggaran berhasil disimpan. Total denda: Rp ' . number_format($jumlahDenda, 0, ',', '.')
			]);
		} catch (\Exception $e) {
			return $this->response->setJSON([
				'success' => false,
				'message' => 'Terjadi kesalahan: ' . $e->getMessage()
			]);
		}
	}

	public function index()
	{
		$data = $this->pengembalianModel->findAll();
		return $this->respond($data, 200);
	}

	public function detail($id = null)
	{
		$data = $this->pengembalianModel->find($id);
		if ($data) {
			return $this->respond($data);
		} else {
			return $this->failNotFound('No Data Found with id ' . $id);
		}
	}

	public function edit($id = null)
	{
		$update_data = array(
			'LoanDate' => $this->request->getPost('LoanDate'),
			'DueDate' => $this->request->getPost('DueDate'),
			'LateDays' => $this->request->getPost('LateDays'),
			'ActualReturn' => $this->request->getPost('ActualReturn'),
		);

		$update_data_id = $this->pengembalianModel->update($id, $update_data);
		if ($update_data_id) {
			$this->session->setFlashdata('toastr_msg', 'Pengembalian berhasil disimpan');
			$this->session->setFlashdata('toastr_type', 'success');
			$response = [
				'error' => false,
				'message' => 'Pengembalian berhasil disimpan',
			];
		} else {
			$response = [
				'error' => true,
				'message' => 'Pengembalian gagal disimpan. Silakan coba lagi',
			];
		}

		return $this->simpleResponse($response);
	}

	public function delete($id = null)
	{
		$data = $this->pengembalianModel->find($id);
		if ($data) {
			$this->pengembalianModel->delete($id);
			$response = [
				'error' => false,
				'message' => 'Pengembalian berhasil dihapus',
			];
		} else {
			$response = [
				'error' => true,
				'message' => 'Pengembalian gagal dihapus. Silakan coba lagi',
			];
		}
		return $this->simpleResponse($response);
	}

	public function switch($id = null)
	{
		$field = $this->request->getGet('field');
		$value = $this->request->getGet('value');

		$update_data_id = $this->pengembalianModel->update($id, array($field => ($value == 'true') ? 1 : 0));

		if ($update_data_id) {
			$response = [
				'error' => false,
				'message' => 'Field Upload Dokumen Keanggotaan berhasil disimpan',
			];
		} else {
			$response = [
				'error' => true,
				'message' => 'Field Upload Dokumen Keanggotaan gagal disimpan. Silakan coba lagi',
			];
		}
		return $this->simpleResponse($response);
	}
}
