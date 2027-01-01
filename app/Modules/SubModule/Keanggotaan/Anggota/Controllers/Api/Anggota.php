<?php

namespace Anggota\Controllers\Api;

use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Files\File;
use CodeIgniter\HTTP\Files\UploadedFile;
use App\Libraries\DataTable;
//use Hermawan\DataTables\DataTable;

class Anggota extends \Base\Controllers\BaseResourceController
{
	use ResponseTrait;
	public $auth;
	public $authorize;
	public $anggotaModel;
	public $validation;
	public $session;
	public $modulePath;
	public $uploadPath;
	public $regionModel;

	function __construct()
	{
		$this->anggotaModel = new \Anggota\Models\AnggotaModel();
		$this->regionModel = new \Region\Models\RegionModel();
		$this->validation = \Config\Services::validation();
		$this->session = session();
		$this->modulePath = ROOTPATH . 'public/uploads/anggota/';
		$this->uploadPath = WRITEPATH . 'uploads/';

		if (!file_exists($this->modulePath)) {
			mkdir($this->modulePath);
		}

		helper('reference');
		helper('thumbnail');
	}

	public function index()
	{
		$data = $this->anggotaModel->findAll();
		return $this->respond($data, 200);
	}

	/**
	 * Show an array of resource (paginated).
	 *
	 * @return mixed
	 */
	public function datatable($isKeranjang = 0)
	{
		try {
			$db = db_connect();
			$builder = $db->table('members as a');
			$builder->select([
				'a.ID',
				'a.ID as action',
				'a.ID as cid',
				'a.IsKeranjang',
				'a.FullName',
				'a.Phone',
				'a.Email',
				'a.PhotoUrl',
				'a.MemberNo',
				'a.RegisterDate',
				'a.EndDate',
				'a.JenisAnggota_id',
				'a.StatusAnggota_id',
				'a.CreateDate',
				'jenis_anggota.jenisanggota as JenisAnggota',
				'status_anggota.Nama as StatusAnggota'
			]);
			$builder->join('jenis_anggota', 'jenis_anggota.id = a.JenisAnggota_id', 'left');
			$builder->join('status_anggota', 'status_anggota.id = a.StatusAnggota_id', 'left');
			
			if ($isKeranjang == 1) {
				$builder->where('a.IsKeranjang', $isKeranjang);
			} elseif ($isKeranjang == 0) {
				$builder->where('a.IsKeranjang', $isKeranjang);
			}
			
			$dataTable = DataTable::of($builder)
				->addNumbering('no')
				->edit('cid', function ($row) {
				$html = '<input type="checkbox" class="check" name="ID[]" value="' . $row->cid . '">';
				return $html;
			})
			->edit('FullName', function ($row) {
				$default = base_url('uploads/default/nophoto.jpg');
				$image = (!empty($row->PhotoUrl)) ? base_url('uploads/anggota/' . $row->PhotoUrl) : $default;

				$html =
					'<div class="d-flex align-items-start p-0">
							<div class="anggota-foto mr-3 flex-shrink-0">
								<a href="' . $image . '" class="image-link"><img width="90" height="90" class="rounded lazy" style="width:90px;height:90px;object-fit:cover;" src="' . $image . '" id="lazy' . $row->ID . '" data-src="' . $image . '" onerror="this.onerror=null;this.src=\'' . $default . '\';" alt=""></a>
								<div class="anggota-foto-actions">
									<button type="button" class="btn btn-light btn-sm btn-upload-foto" data-id="' . $row->ID . '" data-field="PhotoUrl" data-title="Upload Foto" title="Upload Foto"><i class="fa fa-upload"></i></button>
									<button type="button" class="btn btn-light btn-sm btn-ambil-foto" data-id="' . $row->ID . '" data-field="PhotoUrl" data-title="Ambil Foto" title="Ambil Foto"><i class="fa fa-camera"></i></button>
								</div>
							</div>
							<div class="flex-grow-1 anggota-ident">
								<div class="anggota-nama">' . $row->FullName . '</div>
								<div class="anggota-meta"><i class="fa fa-envelope"></i> ' . $row->Email . '</div>
								<div class="anggota-meta"><i class="fa fa-user"></i> ' . $row->JenisAnggota . '</div>
							</div>
						</div>';
				return $html;
			})
			->edit('MemberNo', function ($row) {
				$html =
					'<div class="widget-content p-0">
							<div class="widget-content-wrapper">
								<div class="widget-content-left mr-3">
									<i class="far fa-id-card fa-2x text-info"></i>
								</div>
								<div class="widget-content-left">
									<div class="widget-heading"><a href="' . base_url('anggota/edit/' . $row->ID) . '">' . $row->MemberNo . '</a></div>
								</div>
							</div>
						</div>';
				return $html;
			})
			->edit('RegisterDate', function ($row) {
				$html  =  '<span class="text-muted">' . substr($row->RegisterDate, 0, 10) . '</span>';
				return $html;
			})
			->edit('EndDate', function ($row) {
				$html  =  '<span class="badge badge-light border text-secondary font-weight-normal">' . substr($row->EndDate, 0, 10) . '</span>';
				return $html;
			})
			->edit('StatusAnggota', function ($row) {
				$html = '<select class="form-control apply-select" name="status_anggota" style="width:100%" data-href="' . base_url('api/anggota/switch/' . $row->ID) . '" data-field="StatusAnggota_id">';
				foreach (get_ref_table('status_anggota', 'id, Nama', 'id IS NOT NULL', 'data') as $row2) {
					$selected = $row2->id == $row->StatusAnggota_id ? 'selected' : '';
					$html .= '<option value="' . $row2->id . '" ' . $selected . '>' . $row2->Nama . '</option>';
				}
				return $html;
			})
		
			->edit('action', function ($row) {
				$edit = '<a href="' . base_url('anggota/edit/' . $row->ID) . '" data-toggle="tooltip" data-placement="top" title="Ubah " class="btn btn-primary"><i class="pe-7s-note font-weight-bold"> </i></a>';
				$delete = '<a href="javascript:void(0);" data-href="' . base_url('anggota/delete/' . $row->ID) . '" data-toggle="tooltip" data-placement="top" title="Hapus " class="btn btn-danger remove-data"><i class="pe-7s-trash font-weight-bold"> </i></a>';
				if ($row->IsKeranjang == 1) {
					$edit = '<a href="' . base_url('anggota/pulihkan_keranjang?ID[]=' . $row->ID) . '" data-toggle="tooltip" data-placement="top" title="Pulihkan " class="btn btn-warning"><i class="fa fa-undo font-weight-bold"> </i></a>';
				}
				return $edit . ' ' . $delete;
			})
			->toJson();

		return $dataTable;
		} catch (\Throwable $e) {
			log_message('error', 'DataTable anggota error: ' . $e->getMessage());
			return $this->response->setJSON([
				'draw' => (int) $this->request->getGetPost('draw'),
				'recordsTotal' => 0,
				'recordsFiltered' => 0,
				'data' => [],
				'error' => 'Terjadi kesalahan: ' . $e->getMessage()
			]);
		}
	}
	public function detail($id = null)
	{
		$data = $this->anggotaModel->find($id);
		if ($data) {
			return $this->respond($data);
		} else {
			return $this->failNotFound('No Data Found with id ' . $id);
		}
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

			$newAnggotaId = $this->anggotaModel->insert($save_data);
			if ($newAnggotaId) {
				$this->session->setFlashdata('toastr_msg', lang('Anggota.info.successfully_saved'));
				$this->session->setFlashdata('toastr_type', 'success');
				$response = [
					'status'   => 201,
					'error'    => null,
					'messages' => [
						'success' => lang('Anggota.info.successfully_saved')
					]
				];
				return $this->respondCreated($response);
			} else {
				$response = [
					'status'   => 400,
					'error'    => null,
					'messages' => [
						'error' =>  lang('Anggota.info.failed_saved')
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

			$anggotaUpdate = $this->anggotaModel->update($id, $update_data);
			if ($anggotaUpdate) {
				$this->session->setFlashdata('toastr_msg', lang('Anggota.info.successfully_updated'));
				$this->session->setFlashdata('toastr_type', 'success');
				$response = [
					'status'   => 201,
					'error'    => null,
					'messages' => [
						'success' => lang('Anggota.info.successfully_updated')
					]
				];
				return $this->respond($response);
			} else {
				return $this->fail('<div class="alert alert-danger fade show" role="alert">' . lang('Anggota.info.failed_updated') . '</div>', 400);
			}
		} else {
			$message = $this->validation->listErrors();
			return $this->fail($message, 400);
		}
	}

	public function delete($id = null)
	{
		$data = $this->anggotaModel->find($id);
		if ($data) {
			$this->anggotaModel->delete($id);
			$response = [
				'status'   => 200,
				'error'    => null,
				'messages' => [
					'success' => lang('Anggota.info.successfully_deleted')
				]
			];
			return $this->respondDeleted($response);
		} else {
			return $this->failNotFound(lang('Anggota.info.not_found') . ' ID:' . $id);
		}
	}

	public function hapusall()
	{

		$anggota_id = $this->request->getGet('anggota_id');

		$jmldata = count($anggota_id);

		// dd('stop');
		for ($i = 0; $i < $jmldata; $i++) {
			//check
			$cekdata = $this->anggotaModel->find($anggota_id[$i]);
			// dd($cekdata);

			$fotolama = $cekdata->Fullname;
			// dd($fotolama);
			// if ($fotolama != 'default.png') {
			//     unlink_file($this->modulePath, $anggota->PhotoUrl);
			// }
			$this->anggotaModel->delete($anggota_id[$i]);
		}

		$msg = [
			'sukses' => "$jmldata Data berhasil dihapus"
		];
		return redirect()->to('/anggota');
	}
	public function cities($code = '11')
	{
		$propinsi_id = $this->request->getGet('propinsi_id');
		if (!empty($propinsi_id)) {
			$data = get_dropdown('m_kota', 'propinsi_id = ' . $propinsi_id);
		} else {
			$data = get_dropdown('m_kota');
		}
		// $data= $this->regionModel
		// ->select('code,name')
		// ->where('level', 2)
		// ->like('code', $code)
		// ->findAll();

		return $this->respond($data, 200);
	}

	public function get_date()
	{
		$date = date('Y-m-d');
		return $this->respond($date, 200);
	}

	public function upload_file()
	{
		try {
			$upload_id    = (int) $this->request->getPost('upload_id');
			$upload_field = (string) ($this->request->getPost('upload_field') ?: 'PhotoUrl');

			if (!$upload_id) {
				return $this->fail(['error' => 'upload_id tidak valid'], 400);
			}

			$anggota = $this->anggotaModel->find($upload_id);
			if (!$anggota) {
				return $this->fail(['error' => 'Anggota tidak ditemukan'], 404);
			}

			// Sumber file: upload langsung (multipart) atau file hasil staging dropzone.
			$sources = $this->collectPhotoSources();
			if (empty($sources)) {
				return $this->fail(['error' => 'File foto belum tersedia. Silakan pilih file gambar lalu coba lagi.'], 400);
			}

			$listed_file = [];
			foreach ($sources as $source) {
				$saved = $this->storeMemberPhoto($source, $anggota);
				if ($saved !== '') {
					$listed_file[] = $saved;
				}
			}

			if (empty($listed_file)) {
				return $this->fail(['error' => 'Gagal menyimpan file foto anggota.'], 500);
			}

			$update_data = [$upload_field => implode(',', $listed_file)];
			$anggotaUpdate = $this->anggotaModel->protect(false)->update($upload_id, $update_data);

			if ($anggotaUpdate) {
				$this->removeOldPhoto($anggota, $listed_file);

				$this->session->setFlashdata('toastr_msg', 'Upload file berhasil');
				$this->session->setFlashdata('toastr_type', 'success');
				$response = [
					'status'   => 201,
					'error'    => null,
					'messages' => [
						'success' => 'Upload file berhasil'
					],
					'data'     => [
						'PhotoUrl' => $update_data[$upload_field]
					]
				];
				return $this->respondCreated($response);
			}

			return $this->fail(['error' => 'Upload file gagal. Data tidak dapat disimpan ke database.'], 400);
		} catch (\Throwable $e) {
			log_message('error', 'upload_file error: ' . $e->getMessage());
			return $this->fail(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Kumpulkan path file foto yang akan diproses.
	 *
	 * Mendukung dua mekanisme:
	 * 1. Upload langsung via multipart/form-data (field file_pendukung).
	 * 2. File hasil staging dropzone (nama file dikirim lewat POST file_pendukung).
	 *
	 * @return array<int, string>
	 */
	private function collectPhotoSources(): array
	{
		$sources = [];

		$files = $this->request->getFiles();
		if (!empty($files['file_pendukung'])) {
			foreach ((array) $files['file_pendukung'] as $file) {
				if ($file instanceof UploadedFile && $file->isValid() && !$file->hasMoved()) {
					$sources[] = $file->getTempName();
				}
			}
		}

		if (!empty($sources)) {
			return $sources;
		}

		// Fallback: file yang sudah diunggah ke folder staging (dropzone).
		$searchPaths = [
			WRITEPATH . 'uploads/',
			ROOTPATH . 'public/uploads/',
			ROOTPATH . 'public/uploads/anggota/',
		];

		$names = (array) $this->request->getPost('file_pendukung');
		foreach ($names as $name) {
			$name = basename(trim((string) $name));
			if ($name === '') {
				continue;
			}

			foreach ($searchPaths as $dir) {
				$candidate = $dir . $name;
				if (file_exists($candidate)) {
					$sources[] = $candidate;
					break;
				}
			}
		}

		return $sources;
	}

	/**
	 * Simpan file foto ke folder uploads/anggota dengan nama berawalan MemberNo.
	 *
	 * @return string nama file hasil simpan, string kosong bila gagal
	 */
	private function storeMemberPhoto(string $source, $member): string
	{
		if (!is_file($source)) {
			return '';
		}

		$ext = strtolower((string) pathinfo($source, PATHINFO_EXTENSION));
		if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif'], true)) {
			$ext = 'jpg';
		}

		$base = trim((string) ($member->MemberNo ?? ''));
		$base = ($base !== '') ? preg_replace('/[^A-Za-z0-9_-]/', '_', $base) : 'anggota';

		$dir = ROOTPATH . 'public/uploads/anggota/';
		if (!is_dir($dir)) {
			@mkdir($dir, 0755, true);
		}

		$name     = $base . '_' . time();
		$dest     = $dir . $name . '.' . $ext;
		$counter  = 1;
		while (file_exists($dest)) {
			$dest = $dir . $name . '_' . $counter . '.' . $ext;
			$counter++;
		}

		if (!@copy($source, $dest)) {
			return '';
		}

		// Bersihkan file staging (bukan file upload sementara PHP).
		foreach ([WRITEPATH . 'uploads/', ROOTPATH . 'public/uploads/'] as $stagingDir) {
			if (strpos($source, $stagingDir) === 0 && is_file($source)) {
				@unlink($source);
				break;
			}
		}

		return basename($dest);
	}

	/**
	 * Hapus foto lama anggota setelah foto baru berhasil disimpan.
	 */
	private function removeOldPhoto($member, array $savedFiles): void
	{
		$oldPhoto = trim((string) ($member->PhotoUrl ?? ''));
		if ($oldPhoto === '' || in_array($oldPhoto, $savedFiles, true)) {
			return;
		}

		$oldPath = ROOTPATH . 'public/uploads/anggota/' . basename($oldPhoto);
		if (file_exists($oldPath)) {
			@unlink($oldPath);
		}
	}

	public function capture_file()
	{
		try {
			$capture_id    = (int) $this->request->getPost('capture_id');
			$base64_string = trim((string) $this->request->getPost('camera_image'));

			if (!$capture_id) {
				return $this->fail(['error' => 'capture_id tidak valid'], 400);
			}

			$anggota = $this->anggotaModel->find($capture_id);
			if (!$anggota) {
				return $this->fail(['error' => 'Anggota tidak ditemukan'], 404);
			}

			if ($base64_string === '') {
				return $this->fail(['error' => 'Foto tidak ditemukan. Silakan ambil ulang foto.'], 400);
			}

			$newFileName = $this->storeCapturedPhoto($base64_string, $anggota);
			if ($newFileName === '') {
				return $this->fail(['error' => 'Gagal menyimpan foto anggota.'], 500);
			}

			$anggotaUpdate = $this->anggotaModel->protect(false)->update($capture_id, ['PhotoUrl' => $newFileName]);
			if (!$anggotaUpdate) {
				return $this->fail(['error' => 'Upload file gagal. Data tidak dapat disimpan ke database.'], 400);
			}

			$this->removeOldPhoto($anggota, [$newFileName]);

			$this->session->setFlashdata('toastr_msg', 'Upload file berhasil');
			$this->session->setFlashdata('toastr_type', 'success');
			$response = [
				'status'   => 201,
				'error'    => null,
				'messages' => [
					'success' => 'Upload file berhasil'
				],
				'data'     => [
					'PhotoUrl' => $newFileName
				]
			];
			return $this->respondCreated($response);
		} catch (\Throwable $e) {
			log_message('error', 'capture_file error: ' . $e->getMessage());
			return $this->fail(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Simpan foto hasil kamera (base64) ke folder uploads/anggota.
	 *
	 * @return string nama file hasil simpan, string kosong bila gagal
	 */
	private function storeCapturedPhoto(string $base64_string, $member): string
	{
		$payload = $base64_string;
		if (strpos($payload, ',') !== false) {
			$payload = substr($payload, strpos($payload, ',') + 1);
		}
		$binary = base64_decode(str_replace(' ', '+', $payload), true);
		if ($binary === false || $binary === '') {
			return '';
		}

		$dir = ROOTPATH . 'public/uploads/anggota/';
		if (!is_dir($dir)) {
			@mkdir($dir, 0755, true);
		}

		$base    = trim((string) ($member->MemberNo ?? ''));
		$base    = ($base !== '') ? preg_replace('/[^A-Za-z0-9_-]/', '_', $base) : 'anggota';
		$name    = $base . '_' . time();
		$dest    = $dir . $name . '.jpg';
		$counter = 1;
		while (file_exists($dest)) {
			$dest = $dir . $name . '_' . $counter . '.jpg';
			$counter++;
		}

		if (@file_put_contents($dest, $binary) === false) {
			return '';
		}

		return basename($dest);
	}

	public function switch($id = null)
{
    // Change from getGet to getPost to match how the data is sent in ajax_post function
    $field = $this->request->getPost('field');
    $value = $this->request->getPost('value');

    $update_data_id = $this->anggotaModel->update($id, array($field => $value));

    if ($update_data_id) {
        $response = [
            'error' => false,
            'message' => 'Field ' . $field . ' berhasil disimpan',
        ];
    } else {
        $response = [
            'error' => true,
            'message' => 'Field ' . $field . ' gagal disimpan. Silakan coba lagi',
        ];
    }
    return $this->simpleResponse($response);
}
}