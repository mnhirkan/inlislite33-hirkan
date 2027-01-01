<?php

namespace Katalog\Controllers\Api;

use App\Libraries\App;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Files\File;
use App\Libraries\DataTable;
// use Hermawan\DataTables\DataTable;

class Katalog extends \Base\Controllers\BaseResourceController
{
	use ResponseTrait;
	public $fileModel;
	public $katalogModel;
	public $serialArticleFilesModel;
	public $validation;
	public $session;
	public $modulePath;
	public $uploadPath;
	public $artikelModel;
	public $edisiSerialModel;

	function __construct()
	{
		$this->fileModel = new \Katalog\Models\FileModel();
		$this->katalogModel = new \Katalog\Models\KatalogModel();
		$this->edisiSerialModel = new \Katalog\Models\EdisiSerialModel();
		$this->serialArticleFilesModel = new \Katalog\Models\SerialArticleFilesModel();
		$this->artikelModel = new \Katalog\Models\ArtikelModel();
		$this->validation = \Config\Services::validation();
		$this->session = session();
		$this->modulePath = ROOTPATH . 'public/uploads/katalog/';
		$this->uploadPath = WRITEPATH . 'uploads/';

		if (!file_exists($this->modulePath)) {
			mkdir($this->modulePath);
		}
		helper('auth');
	}

	public function datatable($IsQUARANTINE = 0)
	{
		$db = db_connect('data');

		$builder = $db->table('catalogs as a')
			->select('a.ID, a.ID as action')
			->select('a.ControlNumber, a.BIBID,a.CallNumber, a.Title, a.Author, a.Edition, a.Publisher, a.PublishLocation, a.PublishYear, a.Publikasi, a.Subject, a.PhysicalDescription, a.ISBN, a.CallNumber, a.Note, a.Languages, a.DeweyNo, a.ApproveDateOPAC, a.IsOPAC, a.IsBNI, a.IsKIN, a.IsRDA, a.CoverURL, a.Worksheet_id, a.CreateBy, a.CreateDate, a.CreateTerminal, a.UpdateBy, a.UpdateDate, a.UpdateTerminal, a.MARC_LOC, a.PRESERVASI_ID, a.QUARANTINEDBY, a.QUARANTINEDDATE, a.QUARANTINEDTERMINAL, a.Member_id, a.KIILastUploadDate')
			->select('0 as Eksemplar')
			->where('a.IsQUARANTINE', $IsQUARANTINE)
			->orderBy('a.ID', 'DESC');

		$dataTable = DataTable::of($builder)
			->addNumbering('no')
			->edit('ID', function ($row) {
				return '<input type="checkbox" class="check" name="ID[]" value="' . $row->ID . '">';
			})
			->edit('BIBID', function ($row) {
				helper('reference');
				$html  = $row->BIBID . '<br>';


				return $html;
			})
			->edit('Eksemplar', function ($row) {
				helper('eksemplar');
				return count_collections($row->ID);
			})
			->edit('IsRDA', function ($row) {
				return $row->IsRDA == 1
					? '<span class="badge badge-success">RDA</span>'
					: '<span class="badge badge-secondary">AACR</span>';
			})
			->edit('IsOPAC', function ($row) {
				$checked = $row->IsOPAC == 1 ? 'checked' : '';
				return '<input type="checkbox" class="apply-status" data-href="' . base_url('api/katalog/switch/' . $row->ID) . '" data-checked="' . $checked . '" data-field="IsOPAC" ' . $checked . ' data-toggle="toggle" data-onstyle="success" data-on="Ya" data-off="Tdk" data-size="mini">';
			})
			->edit('action', function ($row) use ($IsQUARANTINE) {
				if ($row->IsRDA == 0) {
					$edit = '<a href="' . base_url('katalog/edit/' . $row->ID . '?rda=0') . '" data-toggle="tooltip" data-placement="top" title="Ubah" class="btn btn-primary show-data"><i class="pe-7s-note font-weight-bold"> </i></a>';
				} else {
					$edit = '<a href="' . base_url('katalog/edit/' . $row->ID . '?rda=1') . '" data-toggle="tooltip" data-placement="top" title="Ubah" class="btn btn-primary show-data"><i class="pe-7s-note font-weight-bold"> </i></a>';
				}


				return $edit;
			})
			->toJson();

		return $dataTable;
	}

	public function katalog($IsQUARANTINE = 0)
	{
		$branch_id = $this->request->getGet('branch_id');
		$db = db_connect('data');

		$builder = $db->table('catalogs as a')
			->select('a.ID, a.ID as action')
			->select('a.ControlNumber, a.BIBID, a.Title, a.Author, a.Edition, a.Publisher, a.PublishLocation, a.PublishYear, a.Publikasi, a.Subject, a.PhysicalDescription, a.ISBN, a.CallNumber, a.Note, a.Languages, a.DeweyNo, a.ApproveDateOPAC, a.IsOPAC, a.IsBNI, a.IsKIN, a.IsRDA, a.CoverURL, a.Worksheet_id, a.CreateBy, a.CreateDate, a.CreateTerminal, a.UpdateBy, a.UpdateDate, a.UpdateTerminal, a.MARC_LOC, a.PRESERVASI_ID, a.QUARANTINEDBY, a.QUARANTINEDDATE, a.QUARANTINEDTERMINAL, a.Member_id, a.KIILastUploadDate')
			->select('a.Branch_id, a.Location_id')
			->select('0 as Eksemplar')
			->where('a.IsQUARANTINE', $IsQUARANTINE)
			->orderBy('a.ID', 'DESC');

		

		$dataTable = DataTable::of($builder)
			->addNumbering('no')
			->edit('ID', function ($row) {
				$html = '<input type="checkbox" class="check" name="ID[]" value="' . $row->ID . '">';
				return $html;
			})
			->edit('BIBID', function ($row) {
				helper('reference');
				$html  = $row->BIBID . '<br>';

				if (!empty($branch_id)) {
					$html .= '<span class="badge badge-primary">' . get_ref_single('branchs', 'ID=' . $row->Branch_id, 'data')->Code . '</span><br>';
					$html .= '<span class="badge badge-info">' . get_ref_single('locations', 'ID=' . $row->Location_id, 'data')->Name . '</span> ';
				}

				return $html;
			})
			->edit('Eksemplar', function ($row) {
				helper('eksemplar');

				$html  = count_collections($row->ID);

				return $html;
			})
			->edit('IsRDA', function ($row) {
				return $row->IsRDA == 1
					? '<span class="badge badge-success">RDA</span>'
					: '<span class="badge badge-secondary">AACR</span>';
			})
			->edit('IsOPAC', function ($row) {
				$checked = $row->IsOPAC == 1 ? 'checked' : '';
				$html = '<input type="checkbox" class="apply-status" data-href="' . base_url('api/katalog/switch/' . $row->ID) . '" data-checked="' . $checked . '" data-field="IsOPAC" ' . $checked . ' data-toggle="toggle" data-onstyle="success" data-on="Ya" data-off="Tdk" data-size="mini">';
				return $html;
			})
			->edit('action', function ($row) {
				$edit = '<a href="javascript:void(0);" data-href="' . base_url('katalog/edit/' . $row->ID) . '" data-toggle="tooltip" data-placement="top" title="Ubah" class="btn btn-primary show-data"><i class="pe-7s-note font-weight-bold"> </i></a>';

				$delete = '<a href="javascript:void(0);" data-href="' . base_url('katalog/delete/' . $row->ID) . '" data-toggle="tooltip" data-placement="top" title="Hapus " class="btn btn-danger remove-data"><i class="pe-7s-trash font-weight-bold"> </i></a>';
				return $edit . ' ' . $delete;
			})
			->toJson();
		return $dataTable;
	}

	public function index()
	{
		// Retrieve parameters from the request
		$fields = $this->request->getVar('fields') ?? []; // Fields to retrieve
		$search = $this->request->getVar('search') ?? ''; // Search search
		$limit = (int)($this->request->getVar('limit') ?? 10); // Number of records per page
		$page = (int)($this->request->getVar('page') ?? 1); // Current page number
		$offset = ($page - 1) * $limit; // Calculate offset for pagination
		$order = $this->request->getVar('order') ?? 'ID'; // Field to order by
		$direction = $this->request->getVar('direction') ?? 'desc'; // Sorting direction

		// Ensure fields is an array and contains valid field names
		if (is_string($fields)) {
			$fields = json_decode($fields, true);
		}

		// Clone the query builder to use for counting total records
		$countBuilder = clone $this->katalogModel;

		// Apply search filter to each specified field
		if (!empty($search)) {
			foreach ($fields as $field) {
				$countBuilder->orLike($field, $search);
			}
		}

		// Get the total record count after applying the search filter
		$total_record = $countBuilder->countAllResults(false);

		// Use the original query builder to get the paginated data
		$builder = $this->katalogModel;

		if (!empty($search)) {
			foreach ($fields as $field) {
				$builder->orLike($field, $search);
			}
		}

		if (!empty($order)) {
			$builder->orderBy($order, $direction);
		}

		$data = $builder->findAll($limit, $offset);

		$total_page = ceil($total_record / $limit);

		$response = [
			"total_record" => $total_record,
			"per_page" => $limit,
			"total_page" => $total_page,
			"current_page" => $page,
			"result" => [
				"error" => false,
				"param" => [
					"limit" => $limit,
					"offset" => $offset,
					"page" => $page,
					"fields" => $fields,
					"search" => $search,
					"order" => $order,
					"direction" => $direction,
				],
				"data" => $data
			]
		];

		return $this->respond($response, 200);
	}


	public function detail($id = null)
	{
		$data = $this->katalogModel->find($id);
		if ($data) {
			return $this->respond($data);
		} else {
			return $this->failNotFound('No Data Found with id ' . $id);
		}
	}

	public function create()
	{
		$slug = url_title($this->request->getPost('name') ?? '', '-', TRUE);
		$save_data = array(
			'code' => $this->request->getPost('code'),
			'name' => $this->request->getPost('name'),
			'slug' => $slug,
		);

		$save_data_id = $this->katalogModel->insert($save_data);
		if ($save_data_id) {
			$this->session->setFlashdata('toastr_msg', 'Katalog berhasil disimpan');
			$this->session->setFlashdata('toastr_type', 'success');
			$response = [
				'error' => false,
				'message' => 'Katalog berhasil disimpan',
			];
		} else {
			$response = [
				'error' => true,
				'message' => 'Katalog gagal disimpan. Silakan coba lagi',
			];
		}

		return $this->simpleResponse($response);
	}

	public function edit($id = null)
	{
		$slug = url_title($this->request->getPost('name') ?? '', '-', TRUE);
		$update_data = array(
			'code' => $this->request->getPost('code'),
			'name' => $this->request->getPost('name'),
			'slug' => $slug,
		);

		$update_data_id = $this->katalogModel->update($id, $update_data);
		if ($update_data_id) {
			$this->session->setFlashdata('toastr_msg', 'Katalog berhasil disimpan');
			$this->session->setFlashdata('toastr_type', 'success');
			$response = [
				'error' => false,
				'message' => 'Katalog berhasil disimpan',
			];
		} else {
			$response = [
				'error' => true,
				'message' => 'Katalog gagal disimpan. Silakan coba lagi',
			];
		}

		return $this->simpleResponse($response);
	}

	public function delete($id = null)
	{
		$data = $this->katalogModel->find($id);
		if ($data) {
			$this->katalogModel->delete($id);
			$response = [
				'status'   => 200,
				'error'    => null,
				'messages' => [
					'success' => 'Katalog berhasil dihapus'
				]
			];
			return $this->respondDeleted($response);
		} else {
			return $this->failNotFound(lang('Katalog.info.not_found') . ' ID:' . $id);
		}
	}

	public function switch($id = null)
	{
		$field = $this->request->getPost('field') ?? $this->request->getGet('field');
		$value = $this->request->getPost('value') ?? $this->request->getGet('value');

		$update_data_id = $this->katalogModel->update($id, [
			$field       => ($value == 'true' || $value === true || $value === 1) ? 1 : 0,
			'UpdateBy'   => user_id(),
			'UpdateDate' => date('Y-m-d H:i:s'),
		]);

		if ($update_data_id) {
			$response = [
				'error' => false,
				'message' => 'Field Katalog berhasil disimpan',
			];
		} else {
			$response = [
				'error' => true,
				'message' => 'Field Katalog gagal disimpan. Silakan coba lagi',
			];
		}
		return $this->simpleResponse($response);
	}

	public const COVER_MAX_BYTES = 307200; // 300 KB

	public function upload_cover()
    {
        try {
            $upload_id = $this->request->getPost('upload_id');
            $upload_field = $this->request->getPost('upload_field');

            $fieldCheck = $this->checkCoverField($upload_field);
            if ($fieldCheck !== null) {
                return $fieldCheck;
            }

            $files = (array) $this->request->getPost('upload_file');

            return $this->processCoverUpload($upload_id, $upload_field, $files);
        } catch (\Exception $e) {
            $this->session->setFlashdata('swal_icon', 'error');
            $this->session->setFlashdata('swal_title', 'Terjadi Kesalahan');
            $this->session->setFlashdata('swal_text', 'Error: ' . $e->getMessage());

            return $this->respond([
                'status'   => 500,
                'error'    => true,
                'messages' => ['error' => 'Terjadi kesalahan: ' . $e->getMessage()]
            ], 500);
        }
    }

	public function upload_cover_url()
    {
        try {
            $upload_id = $this->request->getPost('upload_id');
            $upload_field = $this->request->getPost('upload_field');
            $cover_url = trim((string) $this->request->getPost('cover_url'));

            $fieldCheck = $this->checkCoverField($upload_field);
            if ($fieldCheck !== null) {
                return $fieldCheck;
            }

            if ($cover_url === '') {
                return $this->respond([
                    'status'   => 400,
                    'error'    => true,
                    'messages' => ['error' => 'URL gambar belum diisi.']
                ], 400);
            }

            $stagedPath = $this->downloadCoverFromUrl($cover_url);

            return $this->processCoverUpload($upload_id, $upload_field, ['url' => basename($stagedPath)]);
        } catch (\Exception $e) {
            return $this->respond([
                'status'   => 400,
                'error'    => true,
                'messages' => ['error' => $e->getMessage()]
            ], 400);
        }
    }

    private function checkCoverField($upload_field)
    {
        // SECURITY 1: Whitelist kolom (Cegah modifikasi kolom lain via Inspect Element)
        $allowed_fields = ['CoverURL'];
        if (!in_array($upload_field, $allowed_fields)) {
            return $this->respond([
                'status'   => 403,
                'error'    => true,
                'messages' => ['error' => 'Field tidak diizinkan untuk diubah.']
            ], 403);
        }

        return null;
    }

    private function processCoverUpload($upload_id, $upload_field, array $files)
    {
            if (count($files)) {
                $data = [];

                foreach ($files as $uuid => $name) {
                    // SECURITY 2: Cegah Directory Traversal (misal: ../../../file.php)
                    $cleanName = basename($name); 
                    $filePath = $this->uploadPath . $cleanName;

                    if (!empty($cleanName) && file_exists($filePath)) {
                        $file = new \CodeIgniter\Files\File($filePath);

                        // SECURITY 3: Validasi MIME Type (Pastikan yang masuk murni gambar)
                        $mime = $file->getMimeType();
                        $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

                        if (!in_array($mime, $allowed_mimes)) {
                            // Jika bukan gambar, langsung hapus file mencurigakan tersebut dari server
                            unlink($filePath);
                            
                            return $this->respond([
                                'status'   => 400,
                                'error'    => true,
                                'messages' => ['error' => 'File harus berupa gambar (JPG, PNG, GIF, WEBP).']
                            ], 400);
                        }

                        $newFileName = $file->getRandomName();

                        // Pindahkan ke folder module tujuan
                        $file->move($this->modulePath, $newFileName);

                        // Konversi ke WebP
                        if (is_webp_supported()) {
                            $webpPath = convert_to_webp($this->modulePath . $newFileName);
                            if ($webpPath !== false) {
                                $newFileName = basename($webpPath);
                            }
                        }

                        // Kompresi otomatis jika file cover terlalu besar
                        $compressed = compress_cover_if_large($this->modulePath . $newFileName, self::COVER_MAX_BYTES);
                        if (is_string($compressed) && $compressed !== '' && file_exists($compressed)) {
                            $newFileName = basename($compressed);
                        }

                        // SECURITY 4: Cleanup (Hapus file cover lama agar server tidak penuh)
                        $old_catalog = $this->katalogModel->find($upload_id);
                        $old_cover   = is_object($old_catalog)
                            ? ($old_catalog->{$upload_field} ?? '')
                            : ($old_catalog[$upload_field] ?? '');

                        if (!empty($old_cover)) {
                            // Hapus file utama
                            if (file_exists($this->modulePath . $old_cover)) {
                                unlink($this->modulePath . $old_cover);
                            }

                            // Hapus semua thumbnail cache (dibuat oleh get_catalog_thumb_url)
                            // Pola nama: thumb_{width}x{height}_{stem}.webp
                            $oldStem = pathinfo($old_cover, PATHINFO_FILENAME);
                            foreach (glob($this->modulePath . 'thumb_*_' . $oldStem . '.webp') ?: [] as $thumbFile) {
                                unlink($thumbFile);
                            }
                        }

                        // Siapkan data untuk update DB
                        $data = [
                            $upload_field => $newFileName,
                            'UpdateBy'    => user_id(),
                            'UpdateDate'  => date('Y-m-d H:i:s'),
                        ];
                    }
                }

                // Cek jika perulangan selesai tapi tidak ada data valid yang bisa diupdate
                if (empty($data)) {
                    return $this->respond([
                        'status'   => 400,
                        'error'    => true,
                        'messages' => ['error' => 'File tidak valid atau tidak ditemukan di server.']
                    ], 400);
                }

                // Eksekusi Update
                $updateData = $this->katalogModel->update($upload_id, $data);
                
                if ($updateData) {
                    $this->session->setFlashdata('swal_icon', 'success');
                    $this->session->setFlashdata('swal_title', 'Berhasil');
                    $this->session->setFlashdata('swal_text', 'File Cover berhasil diupload');

                    return $this->respondCreated([
                        'status'   => 201,
                        'error'    => false,
                        'messages' => ['success' => 'File Cover berhasil diupload']
                    ]);
                } else {
                    $this->session->setFlashdata('swal_icon', 'warning');
                    $this->session->setFlashdata('swal_title', 'Peringatan');
                    $this->session->setFlashdata('swal_text', 'File Cover gagal diupload');

                    return $this->respond([
                        'status'   => 400,
                        'error'    => true,
                        'messages' => ['error' => 'File Cover gagal diupload (Database Error)']
                    ], 400);
                }
            }
    }

    private function downloadCoverFromUrl(string $url): string
    {
        $maxBytes = 10 * 1024 * 1024; // batas unduh sebelum kompresi

        $parts = parse_url($url);
        if ($parts === false || empty($parts['scheme']) || empty($parts['host'])) {
            throw new \RuntimeException('URL tidak valid. Gunakan alamat yang diawali http:// atau https://');
        }

        $scheme = strtolower($parts['scheme']);
        if (!in_array($scheme, ['http', 'https'], true)) {
            throw new \RuntimeException('Hanya URL http/https yang diizinkan.');
        }

        if (isset($parts['user']) || isset($parts['pass'])) {
            throw new \RuntimeException('URL dengan username/password tidak diizinkan.');
        }

        $port = isset($parts['port']) ? (int) $parts['port'] : ($scheme === 'https' ? 443 : 80);
        if (!in_array($port, [80, 443], true)) {
            throw new \RuntimeException('Hanya port 80 dan 443 yang diizinkan.');
        }

        $current = $url;
        $tmpPath = $this->uploadPath . 'url_' . bin2hex(random_bytes(8)) . '.img';

        for ($hop = 0; $hop <= 3; $hop++) {
            $this->assertHostNotPrivate($parts['host']);

            $handle = fopen($tmpPath, 'wb');
            if ($handle === false) {
                throw new \RuntimeException('Gagal menyiapkan file sementara.');
            }

            $size = 0;
            $tooLarge = false;

            $ch = curl_init($current);
            curl_setopt_array($ch, [
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_MAXREDIRS      => 0,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_PROTOCOLS      => CURLPROTO_HTTP | CURLPROTO_HTTPS,
                CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
                CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; JendelaLibrary/1.0; +https://jendela.otomasiperpustakaan.id)',
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_HEADER         => false,
                CURLOPT_WRITEFUNCTION  => function ($ch, $chunk) use ($handle, &$size, &$tooLarge, $maxBytes) {
                    $len = strlen($chunk);
                    $size += $len;
                    if ($size > $maxBytes) {
                        $tooLarge = true;
                        return 0;
                    }
                    return fwrite($handle, $chunk);
                },
            ]);

            curl_exec($ch);
            $errno = curl_errno($ch);
            $code  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $redir = (string) curl_getinfo($ch, CURLINFO_REDIRECT_URL);
            curl_close($ch);
            fclose($handle);

            if (in_array($code, [301, 302, 303, 307, 308], true)) {
                @unlink($tmpPath);
                if ($redir === '') {
                    throw new \RuntimeException('Server gambar mengalihkan tanpa tujuan yang jelas.');
                }
                if (strpos($redir, '/') === 0) {
                    $redir = $scheme . '://' . $parts['host'] . ($port === 80 || $port === 443 ? '' : ':' . $port) . $redir;
                }
                $np = parse_url($redir);
                $ns = isset($np['scheme']) ? strtolower($np['scheme']) : '';
                if ($ns !== 'http' && $ns !== 'https') {
                    throw new \RuntimeException('Pengalihan menuju protokol yang tidak diizinkan.');
                }
                $parts = $np;
                $port  = isset($np['port']) ? (int) $np['port'] : ($ns === 'https' ? 443 : 80);
                if (!in_array($port, [80, 443], true) || empty($np['host'])) {
                    throw new \RuntimeException('Pengalihan menuju alamat yang tidak diizinkan.');
                }
                $scheme = $ns;
                $current = $redir;
                continue;
            }

            if ($tooLarge) {
                @unlink($tmpPath);
                throw new \RuntimeException('Ukuran gambar melebihi batas 10 MB.');
            }

            if ($errno !== 0) {
                @unlink($tmpPath);
                throw new \RuntimeException('Gagal mengunduh gambar dari URL (error: ' . $errno . ').');
            }

            if ($code !== 200) {
                @unlink($tmpPath);
                throw new \RuntimeException('Server gambar merespons dengan kode ' . $code . '.');
            }

            if ($size === 0) {
                @unlink($tmpPath);
                throw new \RuntimeException('File hasil unduhan kosong.');
            }

            $info = @getimagesize($tmpPath);
            $map  = [
                IMAGETYPE_JPEG => 'jpg',
                IMAGETYPE_PNG  => 'png',
                IMAGETYPE_GIF  => 'gif',
                IMAGETYPE_WEBP => 'webp',
            ];
            if ($info === false || !isset($map[$info[2]])) {
                @unlink($tmpPath);
                throw new \RuntimeException('URL tersebut bukan gambar JPG, PNG, GIF, atau WEBP.');
            }

            $newName = 'cover_url_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $map[$info[2]];
            $dest = $this->uploadPath . $newName;
            if (!@rename($tmpPath, $dest)) {
                @unlink($tmpPath);
                throw new \RuntimeException('Gagal menyimpan hasil unduhan.');
            }

            return $dest;
        }

        @unlink($tmpPath);
        throw new \RuntimeException('Terlalu banyak pengalihan saat mengambil gambar.');
    }

    private function assertHostNotPrivate(string $host): void
    {
        // IP literal (tanpa DNS): langsung dicek
        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            if ($this->isPrivateIp($host)) {
                throw new \RuntimeException('URL menuju jaringan internal dan ditolak.');
            }

            return;
        }

        $ips = [];
        foreach ([DNS_A, DNS_AAAA] as $type) {
            foreach ((@dns_get_record($host, $type)) ?: [] as $rec) {
                if (!empty($rec['ip'])) {
                    $ips[] = $rec['ip'];
                }
                if (!empty($rec['ipv6'])) {
                    $ips[] = $rec['ipv6'];
                }
            }
        }

        if ($ips === []) {
            $resolved = gethostbyname($host);
            if ($resolved !== $host) {
                $ips[] = $resolved;
            }
        }

        if ($ips === []) {
            throw new \RuntimeException('Domain gambar tidak dapat diresolusi.');
        }

        foreach ($ips as $ip) {
            if ($this->isPrivateIp($ip)) {
                throw new \RuntimeException('URL menuju jaringan internal dan ditolak.');
            }
        }
    }

    private function isPrivateIp(string $ip): bool
    {
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return true;
        }

        $blocked = [
            '0.0.0.0/8', '10.0.0.0/8', '100.64.0.0/10', '127.0.0.0/8', '169.254.0.0/16',
            '172.16.0.0/12', '192.0.0.0/24', '192.168.0.0/16', '198.18.0.0/15',
            '198.51.100.0/24', '203.0.113.0/24', '224.0.0.0/4', '240.0.0.0/4',
            '::1/128', 'fc00::/7', 'fe80::/10', 'ff00::/8', '2001:db8::/32',
        ];

        foreach ($blocked as $cidr) {
            if ($this->ipInCidr($ip, $cidr)) {
                return true;
            }
        }

        return false;
    }

    private function ipInCidr(string $ip, string $cidr): bool
    {
        [$subnet, $bits] = explode('/', $cidr);
        $ipBin  = @inet_pton($ip);
        $subBin = @inet_pton($subnet);
        if ($ipBin === false || $subBin === false || strlen($ipBin) !== strlen($subBin)) {
            return false;
        }

        $bytes = intdiv($bits, 8);
        $rest  = $bits % 8;

        if ($bytes > 0 && substr($ipBin, 0, $bytes) !== substr($subBin, 0, $bytes)) {
            return false;
        }

        if ($rest === 0) {
            return true;
        }

        $mask = chr(0xff << (8 - $rest) & 0xff);
        return ((ord($ipBin[$bytes]) ^ ord($subBin[$bytes])) & ord($mask)) === 0;
    }


	public function upload_file()
	{
		helper('auth');
		try {
			$upload_id = $this->request->getPost('upload_id');
			$upload_ref_id = $this->request->getPost('upload_ref_id');
			$upload_field = $this->request->getPost('upload_field');

			$files = (array) $this->request->getPost('upload_file');

			if (count($files)) {
				$insertData = [];
				$updateData = [];
				foreach ($files as $uuid => $name) {
					if (file_exists($this->uploadPath . $name)) {
						$file = new File($this->uploadPath . $name);

						// === Tambahan cek ukuran file ===
						$maxSize = 12 * 1024 * 1024; // 12MB
						if ($file->getSize() > $maxSize) {
							throw new \RuntimeException("Ukuran file '{$name}' melebihi batas 12MB.");
						}
						// === Akhir tambahan ===

						$newFileName = $file->getRandomName();

						// Move the file to the module path
						$file->move($this->modulePath, $newFileName);

						// Check if the file is a PDF
						if (strtolower($file->getExtension()) === 'pdf') {
							// Create an instance of the Encryption class
							$encryption = new \App\Libraries\Encryption();

							// Path to the moved file
							$filePath = $this->modulePath . $newFileName;

							// Path for the encrypted file
							$encryptedFilePath = $this->modulePath . 'encrypted_' . $newFileName;

							// Encrypt the file
							$encryption->encryptFile($filePath, $encryptedFilePath);

							// Delete the original unencrypted file
							unlink($filePath);

							// Update the filename to the encrypted version
							$newFileName = 'encrypted_' . $newFileName;
						}

						if (!empty($upload_id)) {
							$updateData = [
								$upload_field => $newFileName,
								'Catalog_id' => $upload_ref_id,
								'UpdateDate' => date('Y-m-d H:i:s'),
							];
						} else {
							$data = [
								$upload_field => $newFileName,
								'Catalog_id' => $upload_ref_id,
								'UpdateDate' => date('Y-m-d H:i:s'),
							];
							$insertData[] = $data;
						}
					}
				}

				if (!empty($updateData)) {
					$upsertData = $this->fileModel->update($upload_id, $updateData);
				}

				if (!empty($insertData)) {
					$upsertData = $this->fileModel->insertBatch($insertData);
				}

				if ($upsertData) {
					set_message('toastr_msg', 'File Konten Digital berhasil diupload');
					set_message('toastr_type', 'success');

					return $this->respondCreated([
						'status'   => 201,
						'error'    => false,
						'messages' => ['success' => 'File Konten Digital berhasil diupload']
					]);
				} else {
					set_message('toastr_msg', 'File Konten Digital gagal diupload');
					set_message('toastr_type', 'warning');

					return $this->respond([
						'status'   => 400,
						'error'    => true,
						'messages' => ['error' => 'File Konten Digital gagal diupload']
					]);
				}
			}
		} catch (\Exception $e) {
			set_message('toastr_msg', 'Terjadi kesalahan: ' . $e->getMessage());
			set_message('toastr_type', 'error');

			return $this->respond([
				'status'   => 500,
				'error'    => true,
				'messages' => ['error' => 'Terjadi kesalahan: ' . $e->getMessage()]
			]);
		}
	}

	public function upload_file_digital_artikel()
	{
		helper('auth');
		try {
			$upload_id = $this->request->getPost('upload_id');
			$upload_ref_id = $this->request->getPost('upload_ref_id');
			$upload_field = $this->request->getPost('upload_field');

			$files = (array) $this->request->getPost('upload_file');

			$upload_articles_id = $this->request->getPost('upload_articles_id');

			if (count($files)) {
				$insertData = [];
				$updateData = [];
				foreach ($files as $uuid => $name) {
					if (file_exists($this->uploadPath . $name)) {
						$file = new File($this->uploadPath . $name);

						// === Tambahan cek ukuran file ===
						$maxSize = 12 * 1024 * 1024; // 12MB
						if ($file->getSize() > $maxSize) {
							throw new \RuntimeException("Ukuran file '{$name}' melebihi batas 12MB.");
						}
						// === Akhir tambahan ===

						$newFileName = $file->getRandomName();

						// Move the file to the module path
						$file->move($this->modulePath, $newFileName);

						// Check if the file is a PDF
						if (strtolower($file->getExtension()) === 'pdf') {
							// Create an instance of the Encryption class
							$encryption = new \App\Libraries\Encryption();

							// Path to the moved file
							$filePath = $this->modulePath . $newFileName;

							// Path for the encrypted file
							$encryptedFilePath = $this->modulePath . 'encrypted_' . $newFileName;

							// Encrypt the file
							$encryption->encryptFile($filePath, $encryptedFilePath);

							// Delete the original unencrypted file
							unlink($filePath);

							// Update the filename to the encrypted version
							$newFileName = 'encrypted_' . $newFileName;
						}

						if (!empty($upload_id)) {
							$updateData = [
								$upload_field => $newFileName,
								// 'Catalog_id' => $upload_ref_id,
								'Articles_id' => $upload_articles_id,
								'UpdateDate' => date('Y-m-d H:i:s'),
							];
						} else {
							$data = [
								$upload_field => $newFileName,
								// 'Catalog_id' => $upload_ref_id,
								'Articles_id' => $upload_articles_id,
								'UpdateDate' => date('Y-m-d H:i:s'),
							];
							$insertData[] = $data;
						}
					}
				}

				if (!empty($updateData)) {
					$upsertData = $this->serialArticleFilesModel->update($upload_id, $updateData);
				}

				if (!empty($insertData)) {
					$upsertData = $this->serialArticleFilesModel->insertBatch($insertData);
				}

				if ($upsertData) {
					set_message('toastr_msg', 'File Konten Digital Artikel berhasil diupload');
					set_message('toastr_type', 'success');

					return $this->respondCreated([
						'status'   => 201,
						'error'    => false,
						'messages' => ['success' => 'File Konten Digital Artikel berhasil diupload']
					]);
				} else {
					set_message('toastr_msg', 'File Konten Digital Artikel gagal diupload');
					set_message('toastr_type', 'warning');

					return $this->respond([
						'status'   => 400,
						'error'    => true,
						'messages' => ['error' => 'File Konten Digital Artikel gagal diupload']
					]);
				}
			}
		} catch (\Exception $e) {
			set_message('toastr_msg', 'Terjadi kesalahan: ' . $e->getMessage());
			set_message('toastr_type', 'error');

			return $this->respond([
				'status'   => 500,
				'error'    => true,
				'messages' => ['error' => 'Terjadi kesalahan: ' . $e->getMessage()]
			]);
		}
	}

	public function view_decrypted($ID)
	{
		// Load the file model


		// Get the file record
		$file = $this->fileModel->find($ID);
		if (!$file || !file_exists($this->modulePath . $file->FileURL)) {
			return $this->response->setStatusCode(404)->setBody('File not found');
		}

		// Instead of serving the file directly, we'll render a view with our custom PDF viewer
		return view('Katalog\Views\slug\pdf_viewer', ['fileId' => $ID, 'fileName' => $file->FileURL]);
	}

	public function get_decrypted_content($ID)
	{

		$file = $this->fileModel->find($ID);

		if (!$file || !file_exists($this->modulePath . $file->FileURL)) {
			return $this->response->setStatusCode(404)->setBody('File not found');
		}

		$tempDecryptedFile = tempnam(sys_get_temp_dir(), 'decrypted_');
		$encryption = new \App\Libraries\Encryption();
		$encryption->decryptFile($this->modulePath . $file->FileURL, $tempDecryptedFile);

		$this->response->setContentType('application/pdf');
		$this->response->setHeader('Content-Disposition', 'inline; filename="' . $file->FileURL . '"');
		$this->response->setHeader('X-Frame-Options', 'SAMEORIGIN');
		$this->response->setHeader('Content-Security-Policy', "default-src 'self'; object-src 'self'");

		$content = file_get_contents($tempDecryptedFile);
		unlink($tempDecryptedFile);

		return $this->response->setBody($content);
	}
	public function get_all_tags($worksheet_id)
	{
		if ($worksheet_id === null) {
			return $this->fail('Field Worksheet ID tidak ditemukan.');
		}

		helper('katalog');
		$data = get_all_tags($worksheet_id);
		$filtered_tags = $data->filtered_tags;

		$response = array();
		foreach ($filtered_tags as $row) {
			array_push(
				$response,
				array('code' => $row['ID'], 'tag' => $row['Tag'], 'name' => $row['Name'])
			);
		}

		return $this->simpleResponse($response);
	}

	public function add_to_session($field_id = null)
	{
		if ($field_id === null) {
			return $this->fail('Field ID tidak ditemukan.');
		}

		helper('katalog');
		$data = add_to_session($field_id);
		$response = $data->worksheet_field;

		return $this->simpleResponse($response);
	}

	public function remove_from_session($field_id = null)
	{
		if ($field_id === null) {
			return $this->fail('Field ID tidak ditemukan.');
		}

		helper('katalog');
		$data = remove_from_session($field_id);
		$response = $data->worksheet_field;

		return $this->simpleResponse($response);
	}

	public function get_field_indicator1($field_id = null)
	{
		if ($field_id === null) {
			return $this->fail('Field ID tidak ditemukan.');
		}

		$db = db_connect();
		$builder = $db->table('fieldindicator1s as fi')
			->select('fi.Field_id as action, fi.Field_id, fi.Code, fi.Name')
			->where('fi.Field_id', $field_id);

		$dataTable = DataTable::of($builder)
			->addNumbering('no')
			->edit('action', function ($row) {
				$choose = '<a href="javascript:void(0)" data-href="' . base_url('katalog/edit/' . $row->action) . '" class="btn btn-warning choose-data1" data-field="indicator1_' . $row->Field_id . '" data-value="' . $row->Code . '"><i class="pe-7s-note font-weight-bold"> </i> Pilih</a>';
				return $choose;
			})
			->toJson();

		return $dataTable;
	}

	public function get_field_indicator2($field_id = null)
	{
		if ($field_id === null) {
			return $this->fail('Field ID tidak ditemukan.');
		}

		$db = db_connect();
		$builder = $db->table('fieldindicator2s as fi')
			->select('fi.Field_id as action, fi.Field_id, fi.Code, fi.Name')
			->where('fi.Field_id', $field_id);

		$dataTable = DataTable::of($builder)
			->addNumbering('no')
			->edit('action', function ($row) {
				$choose = '<a href="javascript:void(0)" data-href="' . base_url('katalog/edit/' . $row->action) . '" class="btn btn-warning choose-data2" data-field="indicator2_' . $row->Field_id . '" data-value="' . $row->Code . '"><i class="pe-7s-note font-weight-bold"> </i> Pilih</a>';
				return $choose;
			})
			->toJson();

		return $dataTable;
	}

	public function get_field_content($field_id = null)
	{
		if ($field_id === null) {
			return $this->fail('Field ID tidak ditemukan.');
		}

		$db = db_connect();
		$builder = $db->table('fielddatas as fi')
			->select('fi.Field_id as action, fi.Field_id, fi.Code, fi.Name, fi.Field_id as Input')
			->where('fi.Field_id', $field_id);

		$dataTable = DataTable::of($builder)
			->addNumbering('no')
			->edit('Input', function ($row) {
				$html = '<input type="text" class="form-control input-content" code="' . $row->Code . '" field="' . $row->Field_id . '" value="">';
				return $html;
			})
			->edit('action', function ($row) {
				$choose = '<a href="javascript:void(0)" data-href="' . base_url('katalog/edit/' . $row->action) . '" class="btn btn-warning choose-data2" data-field="content_' . $row->Field_id . '" data-value="' . $row->Code . '"><i class="pe-7s-note font-weight-bold"> </i> Pilih</a>';
				return $choose;
			})
			->toJson();

		return $dataTable;
	}

	public function delete_file($ID)
	{
		$file = $this->fileModel->find($ID);
		if ($file) {
			$content = $this->modulePath . $file->FileURL;
			unlink($content);
			$this->fileModel->delete($file->ID);
			set_message('toastr_msg', 'File Konten Digital berhasil dihapus');
			set_message('toastr_type', 'success');
			set_message('message', 'File Konten Digital berhasil dihapus');
		} else {
			set_message('toastr_msg', 'File Konten Digital gagal dihapus');
			set_message('toastr_type', 'warning');
			set_message('message', 'File Konten Digital gagal dihapus');
		}
		return redirect()->back();
	}

	public function delete_file_article($ID)
	{
		$file = $this->serialArticleFilesModel->find($ID);
		if ($file) {
			$content = $this->modulePath . $file->FileURL;
			unlink($content);
			$this->serialArticleFilesModel->delete($file->ID);
			set_message('toastr_msg', 'File Konten Digital Artikel berhasil dihapus');
			set_message('toastr_type', 'success');
			set_message('message', 'File Konten Digital Artikel berhasil dihapus');
		} else {
			set_message('toastr_msg', 'File Konten Digital Artikel gagal dihapus');
			set_message('toastr_type', 'warning');
			set_message('message', 'File Konten Digital Artikel gagal dihapus');
		}
		return redirect()->back();
	}

	public function datatableEdisiSerial(int $catalog_id)
	{
		$db = db_connect();
		$builder = $db->table('master_edisi_serial as a')
			->select('a.id, a.Catalog_id, a.no_edisi_serial, a.tgl_edisi_serial, a.CreateBy, a.CreateDate, a.UpdateBy, a.UpdateDate, a.id as action')
			->where('a.Catalog_id', $catalog_id);
		$dataTable = DataTable::of($builder)
			->addNumbering('no')
			->edit('action', function ($row) {
				$delete = '<a href="javascript:void(0);" data-href="' . base_url('katalog/delete-edisi-serial/' . $row->id . '/' . $row->Catalog_id) . '" data-toggle="tooltip" data-placement="top" title="Hapus " class="btn btn-danger remove-data"><i class="pe-7s-trash font-weight-bold"> </i></a>';
				return $delete;
			})
			->toJson();
		return $dataTable;
	}
	public function createEdisiSerial()
	{
		$save_data = array(
			'Catalog_id' => $this->request->getPost('catalog_id'),
			'no_edisi_serial' => $this->request->getPost('no_edisi_serial'),
			'tgl_edisi_serial' => $this->request->getPost('tgl_edisi_serial'),
			'CreateBy' => user_id(),
			'UpdateBy' => user_id()
		);
		$save_data_id = $this->edisiSerialModel->insert($save_data);
		if ($save_data_id) {
			$this->session->setFlashdata('toastr_msg', 'Edisi Serial berhasil disimpan');
			$this->session->setFlashdata('toastr_type', 'success');
			$response = [
				'error' => false,
				'message' => 'Edisi Serial berhasil disimpan',
			];
		} else {
			$response = [
				'error' => true,
				'message' => 'Edisi Serial gagal disimpan. Silakan coba lagi',
			];
		}
		return $this->simpleResponse($response);
	}

	public function datatable_artikel()
	{
		$db = db_connect();
		$catalog_id = $this->request->getGet('catalog_id')
			?? $this->request->getPost('catalog_id')
			?? $this->request->getVar('catalog_id');

		if (empty($catalog_id)) {
			return $this->response->setJSON([
				'error' => true,
				'message' => 'Catalog ID is required'
			])->setStatusCode(400);
		}

		$builder = $db->table('serial_articles as a')
			->select('a.id, a.Title, a.Creator, a.Contributor, a.StartPage, a.Pages, a.Subject, a.EDISISERIAL, a.TANGGAL_TERBIT_EDISI_SERIAL, a.ISOPAC')
			->where('a.Catalog_id', $catalog_id);

		$dataTable = \App\Libraries\DataTable::of($builder)
			->addNumbering('no')
			->edit('action', function ($row) {
				return '
						<button class="btn btn-primary btn-sm btn-edit-artikel" data-id="' . $row->id . '" type="button">
							<i class="fa fa-edit"></i>
						</button>
						<button class="btn btn-danger btn-sm btn-delete-artikel ml-1" data-id="' . $row->id . '" type="button">
							<i class="fa fa-trash"></i>
						</button>
				';
			})
			->toJson();

		return $dataTable;
	}

	public function create_artikel()
	{
		$validation = \Config\Services::validation();

		$catalog_id     = $this->request->getPost('catalog_id');
		$title          = $this->request->getPost('title');
		$creator        = $this->request->getPost('creator_final');
		$contributor    = $this->request->getPost('contributor_final');
		$start_page     = $this->request->getPost('start_page');
		$pages          = $this->request->getPost('pages');
		$subject        = $this->request->getPost('subject_final');
		$edisi_serial   = $this->request->getPost('edisi_serial');
		$tanggal_terbit = $this->request->getPost('tanggal_terbit');
		$isopac         = $this->request->getPost('isopac') ? 1 : 0;

		$validation->setRules([
			'catalog_id' => 'required|integer',
			'title'      => 'required|string',
		]);

		if (!$validation->withRequest($this->request)->run()) {
			return $this->response->setJSON([
				'status' => 400,
				'messages' => [
					'error' => $validation->getErrors()
				]
			]);
		}

		$data = [
			'Catalog_id'         => $catalog_id,
			'Title'             => $title,
			'Creator'           => $creator,
			'Contributor'       => $contributor,
			'StartPage'         => $start_page,
			'Pages'             => $pages,
			'Subject'           => $subject,
			'EDISISERIAL'       => $edisi_serial,
			'TANGGAL_TERBIT_EDISI_SERIAL' => $tanggal_terbit,
			'ISOPAC'            => $isopac,
		];

		$db = db_connect();
		$builder = $db->table('serial_articles');

		try {
			$builder->insert($data);
		} catch (\Exception $e) {
			$response = [
				'error' => true,
				'message' => 'Artikel gagal disimpan',
			];
		}

		$response = [
			'error' => false,
			'message' => 'Artikel berhasil disimpan',
		];

		return $this->simpleResponse($response);
	}

	public function edit_artikel($id = null)
	{
		if (!$id) {
			return $this->response->setJSON([
				'error' => true,
				'message' => 'ID is required'
			])->setStatusCode(400);
		}

		$validation = \Config\Services::validation();

		$catalog_id     = $this->request->getPost('catalog_id');
		$title          = $this->request->getPost('title');
		$creator        = $this->request->getPost('creator_final');
		$contributor    = $this->request->getPost('contributor_final');
		$start_page     = $this->request->getPost('start_page');
		$pages          = $this->request->getPost('pages');
		$subject        = $this->request->getPost('subject_final');
		$edisi_serial   = $this->request->getPost('edisi_serial');
		$tanggal_terbit = $this->request->getPost('tanggal_terbit');
		$isopac         = $this->request->getPost('isopac') ? 1 : 0;

		$validation->setRules([
			'catalog_id' => 'required|integer',
			'title'      => 'required|string',
		]);

		if (!$validation->withRequest($this->request)->run()) {
			return $this->response->setJSON([
				'error' => true,
				'message' => $validation->getErrors()
			])->setStatusCode(400);
		}

		$db = db_connect();
		$builder = $db->table('serial_articles');

		$existing = $builder->where('id', $id)->get()->getRow();
		if (!$existing) {
			return $this->response->setJSON([
				'error' => true,
				'message' => 'Artikel tidak ditemukan'
			])->setStatusCode(404);
		}

		$data = [
			'Catalog_id'         => $catalog_id,
			'Title'              => $title,
			'Creator'            => $creator,
			'Contributor'        => $contributor,
			'StartPage'          => $start_page,
			'Pages'              => $pages,
			'Subject'            => $subject,
			'EDISISERIAL'        => $edisi_serial,
			'TANGGAL_TERBIT_EDISI_SERIAL' => $tanggal_terbit,
			'ISOPAC'             => $isopac,
		];

		try {
			$builder->where('id', $id)->update($data);
		} catch (\Exception $e) {
			$response = [
				'error' => true,
				'message' => 'Artikel gagal disimpan',
			];
		}

		$response = [
			'error' => false,
			'message' => 'Artikel berhasil disimpan',
		];

		return $this->simpleResponse($response);
	}

	public function delete_artikel($id = null)
	{
		if (!$id) {
			return $this->response->setJSON([
				'error' => true,
				'message' => 'ID is required'
			])->setStatusCode(400);
		}

		$db = db_connect();
		$builder = $db->table('serial_articles');

		$artikel = $builder->where('id', $id)->get()->getRow();

		if (!$artikel) {
			return $this->response->setJSON([
				'error' => true,
				'message' => 'Artikel tidak ditemukan'
			])->setStatusCode(404);
		}

		try {
			$builder->where('id', $id)->delete();

			return $this->response->setJSON([
				'error' => false,
				'message' => 'Artikel berhasil dihapus.'
			]);
		} catch (\Exception $e) {
			return $this->response->setJSON([
				'error' => true,
				'message' => 'Gagal menghapus artikel: ' . $e->getMessage()
			])->setStatusCode(500);
		}
	}

	public function get_artikel($id = null)
	{
		if (!$id) {
			return $this->response->setJSON(['error' => true, 'message' => 'ID is required'])->setStatusCode(400);
		}

		$artikel = $this->artikelModel->get_by_id($id);

		if (!$artikel) {
			return $this->response->setJSON(['error' => true, 'message' => 'Article not found'])->setStatusCode(404);
		}

		return $this->response->setJSON(['error' => false, 'data' => $artikel]);
	}
	public function get_edisi_serial_by_catalog($catalog_id = null)
	{
		if (!$catalog_id) {
			return $this->response->setJSON([
				'error' => true,
				'message' => 'Catalog ID is required'
			])->setStatusCode(400);
		}

		$db = db_connect();
		$builder = $db->table('master_edisi_serial')
			->select('id, no_edisi_serial')
			->where('Catalog_id', $catalog_id)
			->orderBy('no_edisi_serial', 'ASC');

		$results = $builder->get()->getResult();

		return $this->response->setJSON([
			'error' => false,
			'data' => $results
		]);
	}

	private function delegateToMobileCatalog(string $method)
	{
		$apiCatalog = new \ApiMobile\Controllers\Catalog();
		$apiCatalog->initController($this->request, $this->response, $this->logger);
		$resp = $apiCatalog->$method();
		if ($resp instanceof \CodeIgniter\HTTP\ResponseInterface) {
			$json = json_decode((string) $resp->getBody(), true);
			if (is_array($json)) {
				$ok = !empty($json['status']) && $resp->getStatusCode() < 400;
				$msg = $json['message'] ?? null;
				if (!$msg && !empty($json['messages']) && is_array($json['messages'])) {
					$msg = implode(' ', array_map('strval', $json['messages']));
				}
				return $this->response->setJSON([
					'error'   => !$ok,
					'status'  => $ok,
					'message' => $msg ?: ($ok ? 'Berhasil' : 'Permintaan gagal'),
					'data'    => $json['data'] ?? null,
				])->setStatusCode($resp->getStatusCode());
			}
		}
		return $resp;
	}

	public function isbnLookup()
	{
		return $this->delegateToMobileCatalog('isbnLookup');
	}

	public function ocrKdt()
	{
		return $this->delegateToMobileCatalog('ocrKdt');
	}

	public function aiSuggest()
	{
		try {
			return $this->delegateToMobileCatalog('aiSuggest');
		} catch (\Throwable $th) {
			return $this->response->setJSON([
				'error'   => true,
				'status'  => false,
				'message' => 'Terjadi kesalahan: ' . $th->getMessage()
			])->setStatusCode(500);
		}
	}

	private function aiSuggestOpenRouter($title, $subtitle, $author)
	{
		$apiKey = env('OPENROUTER_API_KEY');
		$model  = env('OPENROUTER_MODEL', 'mistralai/mistral-7b-instruct');

		if (empty($apiKey)) {
			return $this->response->setJSON([
				'error'   => true,
				'message' => 'OPENROUTER_API_KEY belum diatur di .env'
			])->setStatusCode(500);
		}

		$prompt = $this->buildDdcPrompt($title, $subtitle, $author);

		$data = [
			'model' => $model,
			'messages' => [
				['role' => 'user', 'content' => $prompt]
			],
		];

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, 'https://openrouter.ai/api/v1/chat/completions');
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Authorization: Bearer ' . $apiKey,
			'HTTP-Referer: ' . base_url(),
		]);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$curlError = curl_error($ch);
		curl_close($ch);

		if ($response === false || $httpCode !== 200) {
			return $this->response->setJSON([
				'error'   => true,
				'message' => 'Gagal menghubungi OpenRouter (HTTP ' . $httpCode . '): ' . ($curlError ?: $response)
			])->setStatusCode(502);
		}

		$responseData = json_decode($response, true);
		$text = $responseData['choices'][0]['message']['content'] ?? '';

		$text = trim($text);
		$text = preg_replace('/^```(json)?\s*\n?/', '', $text);
		$text = preg_replace('/\n?```$/', '', $text);

		$suggestion = json_decode($text, true);

		if (!$suggestion || !isset($suggestion['ddc']) || !isset($suggestion['subject'])) {
			return $this->response->setJSON([
				'error'   => true,
				'message' => 'Respons AI tidak valid: ' . $text
			])->setStatusCode(502);
		}

		return $this->response->setJSON([
			'error' => false,
			'data'  => [
				'ddc'     => $suggestion['ddc'],
				'subject' => $suggestion['subject']
			]
		]);
	}

	private function aiSuggestGemini($title, $subtitle, $author)
	{
		$apiKey = env('GEMINI_API_KEY');
		$model  = env('GEMINI_MODEL', 'gemini-2.0-flash');

		if (empty($apiKey)) {
			return $this->response->setJSON([
				'error'   => true,
				'message' => 'GEMINI_API_KEY belum diatur di .env'
			])->setStatusCode(500);
		}

		$prompt = $this->buildDdcPrompt($title, $subtitle, $author);

		$url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $apiKey;

		$data = [
			'contents' => [
				['parts' => [['text' => $prompt]]]
			]
		];

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$curlError = curl_error($ch);
		curl_close($ch);

		if ($response === false || $httpCode !== 200) {
			return $this->response->setJSON([
				'error'   => true,
				'message' => 'Gagal menghubungi Gemini API (HTTP ' . $httpCode . '): ' . ($curlError ?: 'Unknown error')
			])->setStatusCode(502);
		}

		$responseData = json_decode($response, true);
		$text = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? '';

		$text = trim($text);
		$text = preg_replace('/^```(json)?\s*\n?/', '', $text);
		$text = preg_replace('/\n?```$/', '', $text);

		$suggestion = json_decode($text, true);

		if (!$suggestion || !isset($suggestion['ddc']) || !isset($suggestion['subject'])) {
			return $this->response->setJSON([
				'error'   => true,
				'message' => 'Respons AI tidak valid'
			])->setStatusCode(502);
		}

		return $this->response->setJSON([
			'error' => false,
			'data'  => [
				'ddc'     => $suggestion['ddc'],
				'subject' => $suggestion['subject']
			]
		]);
	}

	private function buildDdcPrompt($title, $subtitle, $author)
	{
		$dynamicExamples = $this->getDdcExamples($title . ' ' . $subtitle);
		$examples = $dynamicExamples ?: "- \"Pemrograman Python\" -> 005.13, \"Pemrograman komputer\"\n"
			. "- \"Sejarah Indonesia\" -> 959.8, \"Sejarah Indonesia\"\n"
			. "- \"Cara menanam padi\" -> 633.1, \"Budidaya padi\"\n"
			. "- \"Belajar bahasa Inggris\" -> 428, \"Bahasa Inggris\"\n"
			. "- \"Filsafat Nietzsche\" -> 193, \"Filsafat Jerman\"\n";

		return "Anda adalah pustakawan ahli klasifikasi DDC. Berdasarkan judul dan pengarang buku, "
			. "tentukan nomor DDC dan subjek/topik dalam Bahasa Indonesia.\n\n"
			. "Gunakan referensi DDC dari katalog Perpustakaan NTB di bawah ini bila relevan. "
			. "Jika referensi tidak cocok, gunakan kaidah DDC umum.\n\n"
			. "Rentang DDC:\n"
			. "000-099 = Karya umum, Ilmu komputer, Informasi\n"
			. "100-199 = Filsafat, Psikologi\n"
			. "200-299 = Agama\n"
			. "300-399 = Ilmu sosial\n"
			. "400-499 = Bahasa\n"
			. "500-599 = Ilmu alam dan matematika\n"
			. "600-699 = Teknologi dan ilmu terapan\n"
			. "700-799 = Kesenian, olahraga, rekreasi\n"
			. "800-899 = Kesusastraan\n"
			. "900-999 = Sejarah dan geografi\n\n"
			. "Contoh/referensi dari katalog perpustakaan ini:\n"
			. $examples . "\n"
			. "Judul: $title\n"
			. "Anak judul: " . ($subtitle ?: '-') . "\n"
			. "Pengarang: " . ($author ?: '-') . "\n\n"
			. "Respond only with JSON: {\"ddc\": \"xxx.xx\", \"subject\": \"Subjek dalam Bahasa Indonesia\"}";
	}

	private function getDdcExamples($text)
	{
		$text = trim((string) $text);
		if ($text === '') {
			return '';
		}

		try {
			$db = db_connect('data');
			$keywords = $this->extractDdcKeywords($text);
			if (empty($keywords)) {
				return '';
			}

			$booleanQuery = implode(' ', array_map(static fn($word) => '+' . $word . '*', $keywords));
			$rows = $db->query(
				"SELECT ddc_code, subject, source, ddc_level,
					MATCH(subject, keywords) AGAINST(? IN BOOLEAN MODE) AS score
				FROM ddc_reference
				WHERE active = 1
					AND MATCH(subject, keywords) AGAINST(? IN BOOLEAN MODE)
				ORDER BY score DESC, ddc_level DESC, source = 'catalog' DESC
				LIMIT 10",
				[$booleanQuery, $booleanQuery]
			)->getResult();

			$output = '';
			$seen = [];
			foreach ($rows as $row) {
				$key = $row->ddc_code . '|' . $row->subject;
				if (isset($seen[$key])) {
					continue;
				}
				$seen[$key] = true;
				$output .= '- "' . $row->subject . '" -> ' . $row->ddc_code . "\n";
			}

			return $output;
		} catch (\Throwable $th) {
			return '';
		}
	}

	private function extractDdcKeywords($text)
	{
		$text = strtolower($text);
		$text = preg_replace('/[^a-z0-9\s]/', ' ', $text);
		$words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
		$stopwords = array_flip(['dan', 'yang', 'untuk', 'dari', 'dalam', 'pada', 'dengan', 'atau', 'ke', 'di', 'ini', 'itu', 'the', 'of', 'and', 'a', 'an']);
		$keywords = [];

		foreach ($words as $word) {
			if (strlen($word) < 3 || isset($stopwords[$word])) {
				continue;
			}
			$keywords[$word] = true;
			if (count($keywords) >= 5) {
				break;
			}
		}

		return array_keys($keywords);
	}
}
