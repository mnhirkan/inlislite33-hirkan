<?php

namespace Pelanggaran\Controllers\Api;

use CodeIgniter\API\ResponseTrait;
use App\Libraries\DataTable;
//use Hermawan\DataTables\DataTable;

class Pelanggaran extends \Base\Controllers\BaseResourceController
{
	use ResponseTrait;
	protected $pelanggaranModel;
	protected $validation;
	protected $session;
	protected $modulePath;
	protected $uploadPath;

	function __construct()
	{
		$this->pelanggaranModel = new \Pelanggaran\Models\PelanggaranModel();
		$this->validation = \Config\Services::validation();
		$this->session = session();
		$this->modulePath = ROOTPATH . 'public/uploads/pelanggaran/';
		$this->uploadPath = WRITEPATH . 'uploads/';

		if (!file_exists($this->modulePath)) {
			mkdir($this->modulePath);
		}

		helper('reference');
		helper('pelanggaran');
	}

	public function datatable($slug = null)
	{
		set_time_limit(0);
		$db = db_connect();
		$builder = $db->table('pelanggaran p')
			->select('cli.ID, cli.ID as action')
			->select('cli.CollectionLoan_id, cli.LoanDate, cli.DueDate, cli.ActualReturn, cli.LateDays')
			->select('p.UpdateDate, p.JumlahDenda, p.JumlahSuspend, p.Paid')
			->select('jp.JenisPelanggaran')
			->select('jd.Name as JenisDenda')
			->select('col.NomorBarcode')
			->select('a.Title, a.PublishLocation, a.Publisher, a.PublishYear')
			->select('m.Fullname, m.MemberNo')
			->select('loc.Name as LocationLibrary')
			->join('jenis_pelanggaran jp', 'jp.ID = p.JenisPelanggaran_id')
			->join('jenis_denda jd', 'jd.ID = p.JenisDenda_id')
			->join('collectionloanitems cli', 'cli.ID = p.CollectionLoanItem_id')
			->join('collections col', 'col.ID = cli.Collection_id')
			->join('catalogs a', 'a.ID = col.Catalog_id')
			->join('branchs b', 'b.ID = a.Branch_id', 'inner')
			->join('members m', 'm.ID = cli.member_id')
			->join('location_library loc', 'loc.ID = col.Location_Library_id')
			->orderBy('p.UpdateDate', 'DESC');

		$countBuilder = $db->table('pelanggaran');

		$dataTable = DataTable::of($builder)
			->setCountBuilder($countBuilder)
			->addNumbering('no')
			->edit('CollectionLoan_id', function ($row) {
				return '<div class="text-nowrap"><span>' . $row->Fullname . '</span><br><small>' . $row->MemberNo . ' &middot; ' . $row->CollectionLoan_id . '</small></div>';
			})
			->edit('NomorBarcode', function ($row) {
				return '<b>' . $row->NomorBarcode . '</b>';
			})
			->edit('Title', function ($row) {
				return '<b>' . $row->Publisher . '</b><br><span>' . $row->Title . '</span>';
			})
			->edit('JenisPelanggaran', function ($row) {
				return $row->JenisPelanggaran . '<br><b>' . $row->JenisDenda . '</b>';
			})
			->edit('JumlahDenda', function ($row) {
				return formatRupiah($row->JumlahDenda);
			})
			->edit('JumlahSuspend', function ($row) {
				return formatRupiah($row->JumlahSuspend, '') . ' hari';
			})
			->edit('UpdateDate', function ($row) {
				return $row->UpdateDate;
			})
			->edit('action', function ($row) {
				$edit = '<a href="javascript:void(0);" data-href="' . base_url('api/sirkulasi-pelanggaran/detail/' . $row->ID) . '" class="btn btn-sm btn-outline-primary show-data">Edit</a>';
				$delete = '<a href="javascript:void(0);" data-href="' . base_url('pelanggaran/delete/' . $row->ID) . '" class="btn btn-sm btn-outline-danger remove-data">Hapus</a>';
				return $edit . ' ' . $delete;
			})
			->toJson();
		return $dataTable;
	}

	public function index()
	{
		$data = $this->pelanggaranModel->findAll();
		return $this->respond($data, 200);
	}

	public function detail($id = null)
	{
		$data = $this->pelanggaranModel->find($id);
		if ($data) {
			return $this->respond($data);
		} else {
			return $this->failNotFound('No Data Found with id ' . $id);
		}
	}

	public function create()
	{
		$save_data = array(
			'LoanDate' => $this->request->getPost('LoanDate'),
			'DueDate' => $this->request->getPost('DueDate'),
			'LateDays' => $this->request->getPost('LateDays'),
			'ActualReturn' => $this->request->getPost('ActualReturn'),
		);

		$save_data_id = $this->pelanggaranModel->insert($save_data);
		if ($save_data_id) {
			$this->session->setFlashdata('toastr_msg', 'Pelanggaran berhasil disimpan');
			$this->session->setFlashdata('toastr_type', 'success');
			$response = [
				'error' => false,
				'message' => 'Pelanggaran berhasil disimpan',
			];
		} else {
			$response = [
				'error' => true,
				'message' => 'Pelanggaran gagal disimpan. Silakan coba lagi',
			];
		}

		return $this->simpleResponse($response);
	}

	public function edit($id = null)
	{
		$update_data = array(
			'LoanDate' => $this->request->getPost('LoanDate'),
			'DueDate' => $this->request->getPost('DueDate'),
			'LateDays' => $this->request->getPost('LateDays'),
			'ActualReturn' => $this->request->getPost('ActualReturn'),
		);

		$update_data_id = $this->pelanggaranModel->update($id, $update_data);
		if ($update_data_id) {
			$this->session->setFlashdata('toastr_msg', 'Pelanggaran berhasil disimpan');
			$this->session->setFlashdata('toastr_type', 'success');
			$response = [
				'error' => false,
				'message' => 'Pelanggaran berhasil disimpan',
			];
		} else {
			$response = [
				'error' => true,
				'message' => 'Pelanggaran gagal disimpan. Silakan coba lagi',
			];
		}

		return $this->simpleResponse($response);
	}

	public function delete($id = null)
	{
		$data = $this->pelanggaranModel->find($id);
		if ($data) {
			$this->pelanggaranModel->delete($id);
			$response = [
				'error' => false,
				'message' => 'Pelanggaran berhasil dihapus',
			];
		} else {
			$response = [
				'error' => true,
				'message' => 'Pelanggaran gagal dihapus. Silakan coba lagi',
			];
		}
		return $this->simpleResponse($response);
	}

	public function switch($id = null)
	{
		$field = $this->request->getGet('field');
		$value = $this->request->getGet('value');

		$update_data_id = $this->pelanggaranModel->update($id, array($field => ($value == 'true') ? 1 : 0));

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
