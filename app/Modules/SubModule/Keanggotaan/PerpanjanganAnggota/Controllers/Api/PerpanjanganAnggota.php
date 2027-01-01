<?php

namespace PerpanjanganAnggota\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Libraries\DataTable;
use CodeIgniter\Files\File;

class PerpanjanganAnggota extends \Base\Controllers\BaseResourceController
{
	use ResponseTrait;
	protected $perpanjanganModel;
	protected $validation;
	protected $session;
	protected $modulePath;
	protected $uploadPath;

	function __construct()
	{
		$this->perpanjanganModel = new \PerpanjanganAnggota\Models\PerpanjanganAnggotaModel();
		$this->validation = \Config\Services::validation();
		$this->session = session();
		$this->modulePath = ROOTPATH . 'public/uploads/perpanjangan-anggota/';
		$this->uploadPath = WRITEPATH . 'uploads/';

		if (!file_exists($this->modulePath)) {
			mkdir($this->modulePath);
		}
	}

	public function index()
	{
		$data = $this->perpanjanganModel->findAll();
		return $this->respond($data, 200);
	}

	public function detail($id = null)
	{
		$data = $this->perpanjanganModel->find($id);
		if ($data) {
			return $this->respond($data);
		} else {
			return $this->failNotFound('No Data Found with id ' . $id);
		}
	}

	public function datatable($isKarantina = 0)
	{
		$db = db_connect();
		$builder = $db->table('member_perpanjangan as mp');
		$builder->select([
			'mp.ID',
			'mp.ID as action',
			'mp.Member_id',
			'mp.Tanggal',
			'mp.biaya',
			'mp.Keterangan',
			'mp.IsLunas',
			'mp.Branch_id',
			'mp.UpdateBy',
			'members.Fullname as nama',
			'members.MemberNo as MembersNo',
		]);
		$builder->join('members', 'members.ID = mp.Member_id', 'left');

		if (function_exists('branch_id') && branch_id()) {
			$builder->where('mp.Branch_id', branch_id());
		}

		$dataTable = DataTable::of($builder)
			->addNumbering('no')
			->edit('biaya', function ($row) {
				return $row->biaya ?? '0';
			})
			->edit('IsLunas', function ($row) {
				$checked = $row->IsLunas == 1 ? 'checked' : '';
				return '<input type="checkbox" class="apply-status" '
					. 'data-href="' . base_url('perpanjangan-anggota/apply_status') . '" '
					. 'data-field="is_lunas" '
					. 'data-id="' . $row->ID . '" ' . $checked . ' '
					. 'data-toggle="toggle" data-onstyle="success">';
			})
			->edit('action', function ($row) {
				$html = '';
				if (function_exists('is_allowed') && is_allowed('perpanjangan-anggota/delete')) {
					$html = '<a href="javascript:void(0);" '
						. 'data-href="' . base_url('perpanjangan-anggota/delete/' . $row->ID) . '" '
						. 'data-toggle="tooltip" data-placement="top" title="Hapus" '
						. 'class="btn btn-xs btn-danger remove-data">'
						. '<i class="pe-7s-trash font-weight-bold"></i></a>';
				}
				return $html;
			});

		return $dataTable->toJson();
	}

	public function create()
	{
		$this->validation->setRule('name', 'Nama', 'required');
		if ($this->request->getPost() && $this->validation->withRequest($this->request)->run()) {
			$slug = url_title($this->request->getPost('name'), '-', TRUE);
			$save_data = array(
				'name' => $this->request->getPost('name'),
				'slug' => $slug,
				'sort' => $this->request->getPost('sort'),
				'description' => $this->request->getPost('description'),
			);

			$newPerpanjanganId = $this->perpanjanganModel->insert($save_data);
			if ($newPerpanjanganId) {
				$this->session->setFlashdata('toastr_msg', lang('PerpanjanganAnggota.info.successfully_saved'));
				$this->session->setFlashdata('toastr_type', 'success');
				$response = [
					'status' => 201,
					'error' => null,
					'messages' => [
						'success' => lang('PerpanjanganAnggota.info.successfully_saved')
					]
				];
				return $this->respondCreated($response);
			} else {
				$response = [
					'status' => 400,
					'error' => null,
					'messages' => [
						'error' => lang('PerpanjanganAnggota.info.failed_saved')
					]
				];
				return $this->fail($response);
			}
		} else {
			$message = $this->validation->listErrors();
			return $this->fail($message, 400);
		}
	}

	public function edit($id = null)
	{
		$this->validation->setRule('name', 'Nama', 'required');
		if ($this->request->getPost() && $this->validation->withRequest($this->request)->run()) {
			$slug = url_title($this->request->getPost('name'), '-', TRUE);
			$update_data = array(
				'name' => $this->request->getPost('name'),
				'slug' => $slug,
				'sort' => $this->request->getPost('sort'),
				'description' => $this->request->getPost('description'),
			);

			$perpanjanganUpdate = $this->perpanjanganModel->update($id, $update_data);
			if ($perpanjanganUpdate) {
				$this->session->setFlashdata('toastr_msg', lang('PerpanjanganAnggota.info.successfully_updated'));
				$this->session->setFlashdata('toastr_type', 'success');
				$response = [
					'status' => 201,
					'error' => null,
					'messages' => [
						'success' => lang('PerpanjanganAnggota.info.successfully_updated')
					]
				];
				return $this->respond($response);
			} else {
				return $this->fail('<div class="alert alert-danger fade show" role="alert">' . lang('PerpanjanganAnggota.info.failed_updated') . '</div>', 400);
			}
		} else {
			$message = $this->validation->listErrors();
			return $this->fail($message, 400);
		}
	}

	public function delete($id = null)
	{
		$data = $this->perpanjanganModel->find($id);
		if ($data) {
			$this->perpanjanganModel->delete($id);
			$response = [
				'status' => 200,
				'error' => null,
				'messages' => [
					'success' => lang('PerpanjanganAnggota.info.successfully_deleted')
				]
			];
			return $this->respondDeleted($response);
		} else {
			return $this->failNotFound(lang('PerpanjanganAnggota.info.not_found') . ' ID:' . $id);
		}
	}
}
