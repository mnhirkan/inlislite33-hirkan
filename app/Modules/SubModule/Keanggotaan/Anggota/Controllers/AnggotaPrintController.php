<?php

namespace Anggota\Controllers;

use Base\Models\BaseModel;
use chillerlan\QRCode\{QRCode, QROptions};
use Dompdf\Dompdf;

/**
 * AnggotaPrintController
 *
 * Menangani: cetak kartu anggota, kartu belakang, multiple print,
 * bebas pustaka, dan upload background kartu.
 */
class AnggotaPrintController extends \Base\Controllers\BaseController
{
    use AnggotaBase;

    function __construct()
    {
        $this->initAnggotaBase();
        $this->ensureBebasPustakaTable();
    }

    // ----------------------------------------------------------------
    // CETAK KARTU ANGGOTA (SINGLE)
    // ----------------------------------------------------------------

    public function printanggota($id = null)
    {
        $templateModel = new BaseModel('t_template');
        $template = $templateModel->where('active', 1)->first();

        if (empty($template)) {
            echo "Tidak ada template untuk di cetak";
            exit;
        }

        $bgPath = ROOTPATH . 'public/uploads/master-template/' . $template->file_image;
        $bg = (is_file($bgPath) && file_exists($bgPath)) ? file_get_contents($bgPath) : '';
        $this->data['bg_base64'] = $bg ? 'data:image/png;base64,' . base64_encode($bg) : '';

        $db = db_connect();

        $anggota = $db->table('members m')->select('m.*')->where('m.id', $id)->get()->getRow();
        if (!$anggota) {
            throw new \Exception('Data anggota tidak ditemukan');
        }
        $this->data['anggota'] = $anggota;

        $req = service('request');
        $orientation = $req->getGet('orientation') ?: 'horizontal';
        $libraryNameInput = trim((string) $req->getGet('library_name'));
        $perpusName = $libraryNameInput !== '' ? $libraryNameInput : ($db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? 'Perpustakaan Nasional');
        $this->data['orientation'] = in_array($orientation, ['vertical', 'horizontal']) ? $orientation : 'horizontal';
        $this->data['library_name_input'] = $libraryNameInput;
        $fgColor = trim((string) $req->getGet('fg_color'));
        if ($fgColor === '') {
            $fgColor = '#1f2937';
        }
        $opacity = $req->getGet('opacity');
        $opacity = ($opacity === null) ? 0.85 : max(0, min(1, (float) $opacity));
        $this->data['fg_color'] = $fgColor;
        $this->data['opacity'] = $opacity;
        $this->data['perpus_name'] = $perpusName;
        $this->data['show_logo'] = $req->getGet('show_logo') !== null ? 1 : 1;
        $this->data['show_photo'] = $req->getGet('show_photo') !== null ? 1 : 1;
        $this->data['show_name'] = $req->getGet('show_name') !== null ? 1 : 1;
        $this->data['show_member_no'] = $req->getGet('show_member_no') !== null ? 1 : 1;
        $this->data['show_jenis'] = $req->getGet('show_jenis') !== null ? 1 : 1;
        $this->data['show_qr'] = $req->getGet('show_qr') !== null ? 1 : 1;
        $this->data['show_validity'] = $req->getGet('show_validity') !== null ? 1 : 1;

        $nppVal = $db->table('settingparameters')->where('Name', 'NPPPerpustakaan')->get()->getRow()->Value ?? '';
        if ($nppVal === '') {
            $nppVal = $db->table('settingparameters')->where('Name', 'NPP')->get()->getRow()->Value ?? '';
        }
        $this->data['npp'] = $nppVal;
        $this->data['perpus_npp'] = $nppVal;

        $logo_setting = $db->table('settingparameters')->where('Name', 'Logo')->get()->getRow();
        $logo_base64  = '';
        if ($logo_setting && $logo_setting->Value) {
            $logo_path = ROOTPATH . 'public/uploads/branch/' . $logo_setting->Value;
            if (file_exists($logo_path)) {
                $logo_base64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logo_path));
            }
        }
        $this->data['logo_base64'] = $logo_base64 ?: 'https://placehold.co/80x80/cccccc/666666?text=LOGO';

        $photo_base64 = '';
        if ($anggota->PhotoUrl) {
            $photo_path = ROOTPATH . 'public/uploads/anggota/' . $anggota->PhotoUrl;
            if (file_exists($photo_path)) {
                $photo_base64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($photo_path));
            }
        }
        if (empty($photo_base64)) {
            $defaultSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="260" height="340" viewBox="0 0 260 340"><rect width="260" height="340" fill="#dbeafe"/><circle cx="130" cy="125" r="52" fill="#93c5fd"/><path d="M35 340 C35 245 225 245 225 340 Z" fill="#93c5fd"/></svg>';
            $photo_base64 = 'data:image/svg+xml;base64,' . base64_encode($defaultSvg);
        }
        $this->data['photo_base64'] = $photo_base64;

        $options  = new QROptions(['scale' => 7, 'imageBase64' => true]);
        $qrcode   = new QRCode($options);
        $this->data['qr_image'] = $qrcode->render($anggota->MemberNo);

        $bulanIndo = [
            1 => 'JANUARI', 2 => 'FEBRUARI', 3 => 'MARET', 4 => 'APRIL',
            5 => 'MEI', 6 => 'JUNI', 7 => 'JULI', 8 => 'AGUSTUS',
            9 => 'SEPTEMBER', 10 => 'OKTOBER', 11 => 'NOVEMBER', 12 => 'DESEMBER',
        ];
        $ts = !empty($anggota->EndDate) ? strtotime($anggota->EndDate) : time();
        $this->data['end_date'] = date('d', $ts) . ' ' . ($bulanIndo[(int) date('n', $ts)] ?? strtoupper(date('F', $ts))) . ' ' . date('Y', $ts);

        $jenis_anggota = $this->jenisanggotaModel->find($anggota->JenisAnggota_id);
        $this->data['jenis_anggota_nama'] = $jenis_anggota ? $jenis_anggota->jenisanggota : 'UMUM';

        $background_image_filename = $db->table('settingparameters')
            ->where('Name', 'FileKartuAnggota')->get()->getRow()->Value ?? null;

        $backgroundStyle = '';
        if (!empty($background_image_filename)) {
            $bgPath = ROOTPATH . 'public/uploads/master-template/' . $background_image_filename;
            if (file_exists($bgPath)) {
                $ext   = strtolower(pathinfo($bgPath, PATHINFO_EXTENSION));
                $mime  = $ext === 'jpg' ? 'image/jpeg' : 'image/' . $ext;
                $bgB64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($bgPath));
                $backgroundStyle = "background: url('{$bgB64}') no-repeat center center / cover;";
            }
        }
        $this->data['backgroundStyle'] = $backgroundStyle;

        $slug = $req->getGet('slug') ?? 'template-1';
        if ($slug === 'template-2') {
            echo view('Anggota\Views\pdf\cetak-kartu-template2', $this->data);
        } else {
            echo view('Anggota\Views\pdf\pdf1', $this->data);
        }
    }

    // ----------------------------------------------------------------
    // CETAK KARTU BELAKANG
    // ----------------------------------------------------------------

    public function printkartubelakang($id = null)
    {
        $db = db_connect();

        $this->data['perpus_name'] = $db->table('settingparameters')
            ->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? "Perpustakaan Nasional";

        $this->data['lokasi_perpustakaan'] = $db->table('settingparameters')
            ->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow()->Value ?? "Perpustakaan Nasional";

        $logo_setting = $db->table('settingparameters')->where('Name', 'Logo')->get()->getRow();
        $logo_base64  = '';
        if ($logo_setting && $logo_setting->Value) {
            $logo_path = ROOTPATH . 'public/uploads/branch/' . $logo_setting->Value;
            if (file_exists($logo_path)) {
                $logo_base64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logo_path));
            }
        }
        $this->data['logo_base64'] = $logo_base64 ?: 'https://placehold.co/80x80/cccccc/666666?text=LOGO';

        echo view('Anggota\Views\pdf\cetak-kartubelakang', $this->data);
    }

    // ----------------------------------------------------------------
    // CETAK KARTU MULTIPLE
    // ----------------------------------------------------------------

    public function multipleprint()
    {
        $member_ids = $this->request->getPost('member_ids');

        if (!$member_ids || !is_array($member_ids)) {
            throw new \Exception('ID anggota tidak valid');
        }

        $db = db_connect();

        $perpus_name = $db->table('settingparameters')
            ->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? "Perpustakaan Nasional";

        $logo_setting = $db->table('settingparameters')->where('Name', 'Logo')->get()->getRow();
        $logo_base64  = '';
        if ($logo_setting && $logo_setting->Value) {
            $logo_path = ROOTPATH . 'public/uploads/branch/' . $logo_setting->Value;
            if (file_exists($logo_path)) {
                $logo_base64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logo_path));
            }
        }
        $logo_base64 = $logo_base64 ?: 'https://placehold.co/80x80/cccccc/666666?text=LOGO';

        $members_data = [];

        foreach ($member_ids as $member_id) {
            $anggota = $db->table('members m')->select('m.*')->where('m.id', $member_id)->get()->getRow();
            if (!$anggota) continue;

            $photo_base64 = '';
            if ($anggota->PhotoUrl) {
                $photo_path = ROOTPATH . 'public/uploads/anggota/' . $anggota->PhotoUrl;
                if (file_exists($photo_path)) {
                    $photo_base64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($photo_path));
                }
            }
            $photo_src = $photo_base64 ?: 'https://placehold.co/250x280/cccccc/666666?text=FOTO';

            $options = new QROptions(['scale' => 7, 'imageBase64' => true]);
            $qrcode  = new QRCode($options);
            $qr_image = $qrcode->render($anggota->MemberNo);

            $jenis_anggota_data = $db->table('jenis_anggota')
                ->select('jenisanggota')->where('id', $anggota->JenisAnggota_id)->get()->getRow();

            $members_data[] = [
                'anggota'          => $anggota,
                'photo_base64'     => $photo_src,
                'qr_image'         => $qr_image,
                'end_date'         => date('d F Y', strtotime($anggota->EndDate)),
                'jenis_anggota_nama' => $jenis_anggota_data ? $jenis_anggota_data->jenisanggota : 'UMUM',
            ];
        }

        $bg_b64     = '';
        $bg_setting = $db->table('settingparameters')->where('Name', 'FileKartuAnggota')->get()->getRow();
        if ($bg_setting && $bg_setting->Value) {
            $bgPath = ROOTPATH . 'public/uploads/master-template/' . $bg_setting->Value;
            if (file_exists($bgPath)) {
                $ext    = strtolower(pathinfo($bgPath, PATHINFO_EXTENSION));
                $mime   = $ext === 'jpg' ? 'image/jpeg' : 'image/' . $ext;
                $bg_b64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($bgPath));
            }
        }

        $this->data['members_data'] = $members_data;
        $this->data['perpus_name']  = $perpus_name;
        $this->data['logo_base64']  = $logo_base64;
        $this->data['bg_b64']       = $bg_b64;
        $this->data['title']        = 'Cetak Kartu Anggota - Multiple';

        return view('Anggota\Views\pdf\multiple-pdf1', $this->data);
    }

    // ----------------------------------------------------------------
    // BEBAS PUSTAKA
    // ----------------------------------------------------------------

    public function bebaspustaka(?int $id = null)
    {
        $db = db_connect();
        $anggota = $this->anggotaModel->find($id);

        if (!$anggota) {
            return redirect()->to('anggota')->with('error', 'Anggota tidak ditemukan.');
        }

        // 1. Cek tunggakan peminjaman aktif
        $outstanding = $db->table('collectionloanitems cli')
            ->select('cli.ID, col.NomorBarcode, a.Title, cli.DueDate')
            ->join('collections col', 'col.ID = cli.Collection_id')
            ->join('catalogs a', 'a.ID = col.Catalog_id')
            ->where('cli.member_id', $anggota->ID)
            ->where('cli.LoanStatus', 'Loan')
            ->where('cli.ActualReturn IS NULL')
            ->get()->getResult();

        if (count($outstanding) > 0) {
            return redirect()->to('anggota/bebas-pustaka')->with('error', 'Anggota masih memiliki ' . count($outstanding) . ' buku yang belum dikembalikan.');
        }

        // 2. Cek denda belum dibayar vs toleransi
        $settings = $this->getBebasPustakaSettings();
        $toleransi = (float) ($settings['BebasPustaka_ToleransiDenda'] ?? 0);

        $unpaidFines = $db->table('pelanggaran')
            ->select('JumlahDenda')
            ->where('Member_id', $anggota->ID)
            ->where('(Paid = 0 OR Paid IS NULL OR Paid = "")')
            ->get()->getResult();

        $totalDenda = 0;
        foreach ($unpaidFines as $f) {
            $totalDenda += (float) ($f->JumlahDenda ?? 0);
        }

        if ($totalDenda > $toleransi) {
            return redirect()->to('anggota/bebas-pustaka')->with('error', 'Anggota memiliki denda Rp ' . number_format($totalDenda, 0, ',', '.') . ' (toleransi: Rp ' . number_format($toleransi, 0, ',', '.') . '). Bebas pustaka tidak dapat diterbitkan.');
        }

        $keperluan = trim((string) $this->request->getGet('keperluan'));
        $logId = (int) $this->request->getGet('log_id');

        $log = null;
        if ($logId > 0) {
            $log = $db->table('bebas_pustaka_log')->where('id', $logId)->get()->getRow();
        }

        $days = max(1, (int) ($settings['BebasPustaka_MasaBerlakuHari'] ?? 30));
        $now = date('Y-m-d H:i:s');
        $validUntil = date('Y-m-d', strtotime('+' . $days . ' days'));

        if (!$log) {
            $nomorSurat = $this->generateNomorSurat($settings);
            $token = bin2hex(random_bytes(16));
            $petugas = session()->get('user')->username ?? (session()->get('username') ?? 'Petugas Perpustakaan');

            $logData = [
                'nomor_surat'        => $nomorSurat,
                'member_id'          => $anggota->ID,
                'no_anggota'         => $anggota->MemberNo,
                'nama'               => $anggota->Fullname ?? ($anggota->FullName ?? ''),
                'identitas'          => $anggota->IdentityNo,
                'tipe_subjek'        => 'anggota',
                'keperluan'          => $keperluan ?: 'Bebas Tanggungan Perpustakaan',
                'tgl_terbit'         => $now,
                'tgl_berlaku_hingga' => $validUntil,
                'pejabat_nama'       => $settings['BebasPustaka_PejabatNama'] ?? 'Kepala Perpustakaan',
                'pejabat_nip'        => $settings['BebasPustaka_PejabatNIP'] ?? '-',
                'pejabat_jabatan'    => $settings['BebasPustaka_PejabatJabatan'] ?? 'Kepala Perpustakaan',
                'petugas'            => $petugas,
                'token_verifikasi'   => $token,
                'status'             => 'aktif',
                'created_at'         => $now,
                'updated_at'         => $now,
            ];
            $db->table('bebas_pustaka_log')->insert($logData);
        } else {
            $nomorSurat = $log->nomor_surat;
            $token = $log->token_verifikasi;
            $now = $log->tgl_terbit;
            $validUntil = $log->tgl_berlaku_hingga;
            if (empty($keperluan)) {
                $keperluan = $log->keperluan;
            }
        }

        $jenis_perpustakaan = $this->settingModel->where('Name', 'JenisPerpustakaan')->first()->Value ?? 'UMUM';
        $kelas_nama    = null;
        $fakultas_nama = null;
        $jurusan_nama  = null;

        if (strtoupper($jenis_perpustakaan) === 'SEKOLAH') {
            if (!empty($anggota->Kelas_id)) {
                $kelas = $db->table('kelas_siswa')->where('id', $anggota->Kelas_id)->get()->getRow();
                $kelas_nama = $kelas->namakelassiswa ?? null;
            }
        } elseif (strtoupper($jenis_perpustakaan) === 'PERGURUAN TINGGI') {
            if (!empty($anggota->Fakultas_id)) {
                $fakultas = $db->table('master_fakultas')->where('id', $anggota->Fakultas_id)->get()->getRow();
                $fakultas_nama = $fakultas->Nama ?? null;
            }
            if (!empty($anggota->Jurusan_id)) {
                $jurusan = $db->table('master_jurusan')->where('id', $anggota->Jurusan_id)->get()->getRow();
                $jurusan_nama = $jurusan->Nama ?? null;
            }
        }

        $jenis_anggota = $this->jenisanggotaModel->find($anggota->JenisAnggota_id);

        $viewData = [
            'anggota'            => $anggota,
            'is_non_member'      => false,
            'nomor_surat'        => $nomorSurat,
            'token_verifikasi'   => $token,
            'tgl_terbit'         => $now,
            'tgl_berlaku_hingga' => $validUntil,
            'keperluan'          => $keperluan,
            'jenis_perpustakaan' => strtoupper($jenis_perpustakaan),
            'kelas_nama'         => $kelas_nama,
            'fakultas_nama'      => $fakultas_nama,
            'jurusan_nama'       => $jurusan_nama,
            'jenis_anggota_nama' => $jenis_anggota ? $jenis_anggota->jenisanggota : 'UMUM',
            'pejabat_nama'       => $settings['BebasPustaka_PejabatNama'] ?? 'Kepala Perpustakaan',
            'pejabat_nip'        => $settings['BebasPustaka_PejabatNIP'] ?? '-',
            'pejabat_jabatan'    => $settings['BebasPustaka_PejabatJabatan'] ?? 'Kepala Perpustakaan',
        ];

        $filename = 'BebasPustaka-' . preg_replace('/[^A-Za-z0-9\-]/', '_', $nomorSurat) . '.pdf';
        $this->renderBebasPustakaPdf($viewData, $filename);
    }

    // ----------------------------------------------------------------
    // UPLOAD BACKGROUND KARTU
    // ----------------------------------------------------------------

    public function uploadBackground()
    {
        $validationRule = [
            'bgImage' => [
                'label' => 'Background Image',
                'rules' => [
                    'uploaded[bgImage]',
                    'is_image[bgImage]',
                    'mime_in[bgImage,image/jpg,image/jpeg,image/png,image/gif]',
                    'max_size[bgImage,2048]',
                ],
            ],
        ];

        if (!$this->validate($validationRule)) {
            return $this->response->setJSON(['success' => false, 'errors' => $this->validator->getErrors()]);
        }

        $img = $this->request->getFile('bgImage');

        if ($img->isValid() && !$img->hasMoved()) {
            $newName    = $img->getRandomName();
            $uploadPath = ROOTPATH . 'public/uploads/master-template/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            try {
                $img->move($uploadPath, $newName);

                $db      = db_connect();
                $setting = $db->table('settingparameters')->where('Name', 'FileKartuAnggota')->get()->getRow();

                if ($setting) {
                    if ($setting->Value && file_exists($uploadPath . $setting->Value)) {
                        unlink($uploadPath . $setting->Value);
                    }
                    $db->table('settingparameters')->where('ID', $setting->ID)->update(['Value' => $newName]);
                } else {
                    $db->table('settingparameters')->insert(['Name' => 'FileKartuAnggota', 'Value' => $newName]);
                }

                return $this->response->setJSON([
                    'success'  => true,
                    'message'  => 'Background kartu berhasil diupdate.',
                    'file_url' => base_url('uploads/master-template/' . $newName),
                ]);
            } catch (\Exception $e) {
                return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
            }
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal memproses file yang diunggah.']);
    }

    public function sendWhatsApp()
    {
        $memberId = $this->request->getPost('member_id');
        $imageData = $this->request->getPost('image');

        if (!$memberId || !$imageData) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak lengkap']);
        }

        $db = db_connect();
        $anggota = $db->table('members')->select('Fullname, MemberNo, Phone')->where('ID', $memberId)->get()->getRow();

        if (!$anggota || empty($anggota->Phone)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Nomor telepon anggota tidak ditemukan']);
        }

        $imageData = str_replace('data:image/png;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);
        $imageBinary = base64_decode($imageData);
        if (!$imageBinary) {
            return $this->response->setJSON(['success' => false, 'message' => 'Gambar kartu tidak valid']);
        }

        // Simpan langsung ke folder publik server (tidak bergantung pada host eksternal uguu.se)
        $waDir = FCPATH . 'uploads/kartu-wa';
        if (!is_dir($waDir)) {
            @mkdir($waDir, 0775, true);
        }
        $safeNo = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($anggota->MemberNo ?? $memberId));
        $fileName = 'kartu_' . ($safeNo ?: $memberId) . '_' . time() . '.png';
        $destPath = $waDir . '/' . $fileName;
        if (file_put_contents($destPath, $imageBinary) === false) {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal menyimpan gambar kartu di server']);
        }

        $fileUrl = base_url('uploads/kartu-wa/' . $fileName);

        $phone = preg_replace('/[^0-9]/', '', $anggota->Phone);
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        } elseif (substr($phone, 0, 2) !== '62') {
            $phone = '62' . $phone;
        }

        return $this->response->setJSON([
            'success' => true,
            'phone'   => $phone,
            'url'     => $fileUrl,
            'message' => 'Kartu siap dikirim via WhatsApp',
        ]);
    }

    public function sendEmail()
    {
        $memberId = $this->request->getPost('member_id');
        $imageData = $this->request->getPost('image');

        if (!$memberId || !$imageData) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak lengkap']);
        }

        $db = db_connect();
        $anggota = $db->table('members')->select('Fullname, Email, MemberNo')->where('ID', $memberId)->get()->getRow();

        if (!$anggota || empty($anggota->Email)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Email anggota tidak ditemukan']);
        }

        $smtpUser = trim((string) env('email.SMTPUser', ''));
        $smtpPass = trim((string) env('email.SMTPPass', ''));
        if ($smtpUser === '' || $smtpPass === '') {
            return $this->response->setJSON(['success' => false, 'message' => 'Konfigurasi SMTP email perpustakaan (.env) belum diisi.']);
        }

        $imageData = str_replace('data:image/png;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);
        $imageBinary = base64_decode($imageData);

        $tmpFile = WRITEPATH . 'uploads/kartu_' . $memberId . '.png';
        if (!is_dir(dirname($tmpFile))) {
            @mkdir(dirname($tmpFile), 0775, true);
        }
        file_put_contents($tmpFile, $imageBinary);

        $libName = trim((string) ($db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? ''));
        if ($libName === '') {
            $libName = trim((string) env('email.fromName', 'Perpustakaan')) ?: 'Perpustakaan';
        }
        $fromEmail = trim((string) env('email.fromEmail', $smtpUser)) ?: $smtpUser;

        $email = \Config\Services::email();
        $email->initialize([
            'protocol'   => 'smtp',
            'SMTPHost'   => trim((string) env('email.SMTPHost', 'smtp.gmail.com')) ?: 'smtp.gmail.com',
            'SMTPUser'   => $smtpUser,
            'SMTPPass'   => $smtpPass,
            'SMTPPort'   => (int) (env('email.SMTPPort', 587) ?: 587),
            'SMTPCrypto' => trim((string) env('email.SMTPCrypto', 'tls')) ?: 'tls',
            'mailType'   => 'html',
            'charset'    => 'UTF-8',
            'newline'    => "\r\n",
            'CRLF'       => "\r\n",
        ]);
        $email->clear(true);
        $email->attach($tmpFile, 'inline', 'kartu-anggota.png');
        $cid = $email->setAttachmentCID($tmpFile);
        $email->setFrom($fromEmail, $libName);
        $email->setTo($anggota->Email);
        $email->setSubject('Kartu Anggota Perpustakaan - ' . $anggota->Fullname);
        $email->setMessage('
            <html><body style="font-family:Arial,sans-serif;padding:20px">
                <h2>Kartu Anggota ' . htmlspecialchars($libName) . '</h2>
                <p>Halo <strong>' . htmlspecialchars($anggota->Fullname) . '</strong><br>
                Nomor Anggota: <strong>' . htmlspecialchars($anggota->MemberNo) . '</strong></p>
                <p>Berikut kartu anggota perpustakaan Anda:</p>
                <p><img src="cid:' . $cid . '" alt="Kartu Anggota" style="max-width:100%"></p>
            </body></html>
        ');

        if ($email->send()) {
            @unlink($tmpFile);
            return $this->response->setJSON(['success' => true, 'message' => 'Kartu berhasil dikirim ke ' . $anggota->Email]);
        } else {
            @unlink($tmpFile);
            $debug = $email->printDebugger(['headers', 'subject', 'message']);
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal kirim email: ' . (is_string($debug) ? strip_tags($debug) : 'unknown error')]);
        }
    }

    // ----------------------------------------------------------------
    // LAYANAN BEBAS PUSTAKA (Anggota & Non-Anggota)
    // ----------------------------------------------------------------

    public function bebasPustakaService()
    {
        $this->data['title'] = 'Layanan Bebas Pustaka';
        echo view('Anggota\Views\bebas-pustaka-service', $this->data);
    }

    public function bebasPustakaCheck($memberNo = null)
    {
        $db = db_connect();
        $member = $this->anggotaModel->where('MemberNo', $memberNo)->first();
        if (!$member) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anggota tidak ditemukan.']);
        }

        // fetch jenis anggota name
        $ja = null;
        if (!empty($member->JenisAnggota_id)) {
            $ja = $db->table('jenis_anggota')->where('id', $member->JenisAnggota_id)->get()->getRow();
        }
        $member->JenisAnggota = $ja->jenisanggota ?? '-';

        // 1. Cek pinjaman aktif yang belum kembali
        $outstanding = $db->table('collectionloanitems cli')
            ->select('cli.ID, col.NomorBarcode, a.Title, cli.DueDate')
            ->join('collections col', 'col.ID = cli.Collection_id')
            ->join('catalogs a', 'a.ID = col.Catalog_id')
            ->where('cli.member_id', $member->ID)
            ->where('cli.LoanStatus', 'Loan')
            ->where('cli.ActualReturn IS NULL')
            ->get()->getResult();

        // 2. Cek denda belum dibayar
        $unpaidFines = $db->table('pelanggaran')
            ->select('JumlahDenda')
            ->where('Member_id', $member->ID)
            ->where('(Paid = 0 OR Paid IS NULL OR Paid = "")')
            ->get()->getResult();

        $totalDenda = 0;
        foreach ($unpaidFines as $f) {
            $totalDenda += (float) ($f->JumlahDenda ?? 0);
        }

        $settings = $this->getBebasPustakaSettings();
        $toleransi = (float) ($settings['BebasPustaka_ToleransiDenda'] ?? 0);

        return $this->response->setJSON([
            'success'         => true,
            'member'          => $member,
            'has_outstanding' => count($outstanding) > 0,
            'count'           => count($outstanding),
            'items'           => $outstanding,
            'total_denda'     => $totalDenda,
            'toleransi_denda' => $toleransi,
        ]);
    }

    public function bebaspustakaNonMember()
    {
        $nama      = trim((string)$this->request->getPost('nama'));
        $identitas = trim((string)$this->request->getPost('identitas'));
        $alamat    = trim((string)$this->request->getPost('alamat'));
        $instansi  = trim((string)$this->request->getPost('instansi'));
        $keperluan = trim((string)$this->request->getPost('keperluan'));

        if ($nama === '' || $identitas === '') {
            return redirect()->back()->with('error', 'Nama dan No. Identitas wajib diisi.');
        }

        $db = db_connect();
        $settings = $this->getBebasPustakaSettings();

        $days = max(1, (int) ($settings['BebasPustaka_MasaBerlakuHari'] ?? 30));
        $now = date('Y-m-d H:i:s');
        $validUntil = date('Y-m-d', strtotime('+' . $days . ' days'));

        $nomorSurat = $this->generateNomorSurat($settings);
        $token = bin2hex(random_bytes(16));
        $petugas = session()->get('user')->username ?? (session()->get('username') ?? 'Petugas Perpustakaan');

        $logData = [
            'nomor_surat'        => $nomorSurat,
            'member_id'          => null,
            'no_anggota'         => null,
            'nama'               => $nama,
            'identitas'          => $identitas,
            'tipe_subjek'        => 'non-anggota',
            'keperluan'          => $keperluan ?: 'Bebas Tanggungan Perpustakaan',
            'tgl_terbit'         => $now,
            'tgl_berlaku_hingga' => $validUntil,
            'pejabat_nama'       => $settings['BebasPustaka_PejabatNama'] ?? 'Kepala Perpustakaan',
            'pejabat_nip'        => $settings['BebasPustaka_PejabatNIP'] ?? '-',
            'pejabat_jabatan'    => $settings['BebasPustaka_PejabatJabatan'] ?? 'Kepala Perpustakaan',
            'petugas'            => $petugas,
            'token_verifikasi'   => $token,
            'status'             => 'aktif',
            'created_at'         => $now,
            'updated_at'         => $now,
        ];
        $db->table('bebas_pustaka_log')->insert($logData);

        $nonMember = (object)[
            'Fullname'   => $nama,
            'IdentityNo' => $identitas,
            'Address'    => $alamat,
            'MemberNo'   => '-',
        ];

        $jenis_perpustakaan = $this->settingModel->where('Name', 'JenisPerpustakaan')->first()->Value ?? 'UMUM';

        $viewData = [
            'anggota'            => null,
            'non_member'         => $nonMember,
            'is_non_member'      => true,
            'instansi'           => $instansi,
            'nomor_surat'        => $nomorSurat,
            'token_verifikasi'   => $token,
            'tgl_terbit'         => $now,
            'tgl_berlaku_hingga' => $validUntil,
            'keperluan'          => $keperluan,
            'jenis_perpustakaan' => strtoupper($jenis_perpustakaan),
            'kelas_nama'         => null,
            'fakultas_nama'      => null,
            'jurusan_nama'       => null,
            'jenis_anggota_nama' => 'NON-ANGGOTA',
            'pejabat_nama'       => $settings['BebasPustaka_PejabatNama'] ?? 'Kepala Perpustakaan',
            'pejabat_nip'        => $settings['BebasPustaka_PejabatNIP'] ?? '-',
            'pejabat_jabatan'    => $settings['BebasPustaka_PejabatJabatan'] ?? 'Kepala Perpustakaan',
        ];

        $filename = 'BebasPustaka-NonMember-' . preg_replace('/[^A-Za-z0-9\-]/', '_', $nomorSurat) . '.pdf';
        $this->renderBebasPustakaPdf($viewData, $filename);
    }

    public function bebasPustakaReprint($logId)
    {
        $db = db_connect();
        $log = $db->table('bebas_pustaka_log')->where('id', $logId)->get()->getRow();
        if (!$log) {
            return redirect()->to('anggota/bebas-pustaka/log')->with('error', 'Data riwayat tidak ditemukan.');
        }

        if ($log->tipe_subjek === 'anggota' && !empty($log->member_id)) {
            return redirect()->to('anggota/bebaspustaka/' . $log->member_id . '?log_id=' . $log->id);
        }

        // Non member reprint
        $nonMember = (object)[
            'Fullname'   => $log->nama,
            'IdentityNo' => $log->identitas,
            'Address'    => '',
            'MemberNo'   => '-',
        ];

        $jenis_perpustakaan = $this->settingModel->where('Name', 'JenisPerpustakaan')->first()->Value ?? 'UMUM';

        $viewData = [
            'anggota'            => null,
            'non_member'         => $nonMember,
            'is_non_member'      => true,
            'instansi'           => '',
            'nomor_surat'        => $log->nomor_surat,
            'token_verifikasi'   => $log->token_verifikasi,
            'tgl_terbit'         => $log->tgl_terbit,
            'tgl_berlaku_hingga' => $log->tgl_berlaku_hingga,
            'keperluan'          => $log->keperluan,
            'jenis_perpustakaan' => strtoupper($jenis_perpustakaan),
            'kelas_nama'         => null,
            'fakultas_nama'      => null,
            'jurusan_nama'       => null,
            'jenis_anggota_nama' => 'NON-ANGGOTA',
            'pejabat_nama'       => $log->pejabat_nama,
            'pejabat_nip'        => $log->pejabat_nip,
            'pejabat_jabatan'    => $log->pejabat_jabatan,
        ];

        $filename = 'BebasPustaka-' . preg_replace('/[^A-Za-z0-9\-]/', '_', $log->nomor_surat) . '.pdf';
        $this->renderBebasPustakaPdf($viewData, $filename);
    }

    // ----------------------------------------------------------------
    // PENGATURAN BEBAS PUSTAKA
    // ----------------------------------------------------------------

    public function bebasPustakaSettings()
    {
        $this->data['title'] = 'Pengaturan Bebas Pustaka';
        $this->data['settings'] = $this->getBebasPustakaSettings();
        echo view('Anggota\Views\bebas-pustaka-settings', $this->data);
    }

    public function bebasPustakaSettingsSave()
    {
        $db = db_connect();
        $post = $this->request->getPost();

        $allowedKeys = [
            'BebasPustaka_NomorFormat',
            'BebasPustaka_NomorSeqDigit',
            'BebasPustaka_PejabatNama',
            'BebasPustaka_PejabatNIP',
            'BebasPustaka_PejabatJabatan',
            'BebasPustaka_Kota',
            'BebasPustaka_RedaksiPembuka',
            'BebasPustaka_RedaksiPernyataan',
            'BebasPustaka_RedaksiPenutup',
            'BebasPustaka_SyaratKetentuan',
            'BebasPustaka_ToleransiDenda',
            'BebasPustaka_MasaBerlakuHari',
        ];

        foreach ($allowedKeys as $key) {
            if (isset($post[$key])) {
                $val = trim((string) $post[$key]);
                $exists = $db->table('settingparameters')->where('Name', $key)->get()->getRow();
                if ($exists) {
                    $db->table('settingparameters')->where('ID', $exists->ID)->update(['Value' => $val]);
                } else {
                    $db->table('settingparameters')->insert(['Name' => $key, 'Value' => $val]);
                }
            }
        }

        // Toggle QR
        $enableQR = !empty($post['BebasPustaka_EnableQR']) ? '1' : '0';
        $existsQR = $db->table('settingparameters')->where('Name', 'BebasPustaka_EnableQR')->get()->getRow();
        if ($existsQR) {
            $db->table('settingparameters')->where('ID', $existsQR->ID)->update(['Value' => $enableQR]);
        } else {
            $db->table('settingparameters')->insert(['Name' => 'BebasPustaka_EnableQR', 'Value' => $enableQR]);
        }

        // Upload kop image if provided
        $img = $this->request->getFile('kop_image');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $uploadPath = ROOTPATH . 'public/uploads/bebas-pustaka/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $newName = $img->getRandomName();
            $img->move($uploadPath, $newName);

            $existsKop = $db->table('settingparameters')->where('Name', 'BebasPustaka_KopSurat')->get()->getRow();
            if ($existsKop) {
                if ($existsKop->Value && file_exists($uploadPath . $existsKop->Value)) {
                    @unlink($uploadPath . $existsKop->Value);
                }
                $db->table('settingparameters')->where('ID', $existsKop->ID)->update(['Value' => $newName]);
            } else {
                $db->table('settingparameters')->insert(['Name' => 'BebasPustaka_KopSurat', 'Value' => $newName]);
            }
        }

        return redirect()->to('anggota/bebas-pustaka/settings')->with('success', 'Pengaturan Bebas Pustaka berhasil disimpan.');
    }

    public function bebasPustakaDeleteKop()
    {
        $db = db_connect();
        $uploadPath = ROOTPATH . 'public/uploads/bebas-pustaka/';
        $setting = $db->table('settingparameters')->where('Name', 'BebasPustaka_KopSurat')->get()->getRow();

        if ($setting && $setting->Value) {
            if (file_exists($uploadPath . $setting->Value)) {
                @unlink($uploadPath . $setting->Value);
            }
            $db->table('settingparameters')->where('ID', $setting->ID)->update(['Value' => '']);
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Kop surat kustom berhasil dihapus.']);
    }

    // ----------------------------------------------------------------
    // RIWAYAT & AUDIT LOG BEBAS PUSTAKA
    // ----------------------------------------------------------------

    public function bebasPustakaLog()
    {
        $db = db_connect();

        $tglMulai = $this->request->getGet('tgl_mulai');
        $tglSelesai = $this->request->getGet('tgl_selesai');
        $status = $this->request->getGet('status');
        $q = trim((string)$this->request->getGet('q'));

        $builder = $db->table('bebas_pustaka_log');

        if (!empty($tglMulai)) {
            $builder->where('DATE(tgl_terbit) >=', $tglMulai);
        }
        if (!empty($tglSelesai)) {
            $builder->where('DATE(tgl_terbit) <=', $tglSelesai);
        }
        if (!empty($status) && in_array($status, ['aktif', 'batal'])) {
            $builder->where('status', $status);
        }
        if ($q !== '') {
            $builder->groupStart()
                ->like('nomor_surat', $q)
                ->orLike('nama', $q)
                ->orLike('no_anggota', $q)
                ->orLike('identitas', $q)
                ->groupEnd();
        }

        $logs = $builder->orderBy('id', 'DESC')->get()->getResult();

        // Stats
        $total = $db->table('bebas_pustaka_log')->countAllResults();
        $aktif = $db->table('bebas_pustaka_log')->where('status', 'aktif')->countAllResults();
        $batal = $db->table('bebas_pustaka_log')->where('status', 'batal')->countAllResults();
        $today = $db->table('bebas_pustaka_log')->where('DATE(tgl_terbit)', date('Y-m-d'))->countAllResults();

        $this->data['title']   = 'Riwayat Log Bebas Pustaka';
        $this->data['logs']    = $logs;
        $this->data['filters'] = [
            'tgl_mulai'   => $tglMulai,
            'tgl_selesai' => $tglSelesai,
            'status'      => $status,
            'q'           => $q,
        ];
        $this->data['stats']   = [
            'total' => $total,
            'aktif' => $aktif,
            'batal' => $batal,
            'today' => $today,
        ];

        echo view('Anggota\Views\bebas-pustaka-log', $this->data);
    }

    public function bebasPustakaCancel($id)
    {
        $db = db_connect();
        $alasan = trim((string)$this->request->getPost('alasan'));

        $log = $db->table('bebas_pustaka_log')->where('id', $id)->get()->getRow();
        if (!$log) {
            return $this->response->setJSON(['success' => false, 'message' => 'Catatan surat tidak ditemukan.']);
        }

        $db->table('bebas_pustaka_log')->where('id', $id)->update([
            'status'           => 'batal',
            'keterangan_batal' => $alasan ?: 'Dibatalkan oleh petugas perpustakaan',
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON(['success' => true, 'message' => 'Surat berhasil dibatalkan.']);
    }

    // ----------------------------------------------------------------
    // VERIFIKASI PUBLIK QR
    // ----------------------------------------------------------------

    public function bebasPustakaVerify($token = null)
    {
        $db = db_connect();
        $log = $db->table('bebas_pustaka_log')->where('token_verifikasi', $token)->get()->getRow();

        $nama_perpustakaan = $db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? 'Perpustakaan';

        if (!$log) {
            return view('Anggota\Views\bebas-pustaka-verify', [
                'not_found'         => true,
                'log'               => null,
                'is_expired'        => false,
                'nama_perpustakaan' => $nama_perpustakaan,
            ]);
        }

        $isExpired = (!empty($log->tgl_berlaku_hingga) && strtotime($log->tgl_berlaku_hingga) < strtotime(date('Y-m-d')));

        return view('Anggota\Views\bebas-pustaka-verify', [
            'not_found'         => false,
            'log'               => $log,
            'is_expired'        => $isExpired,
            'nama_perpustakaan' => $nama_perpustakaan,
        ]);
    }

    // ----------------------------------------------------------------
    // INTERNAL HELPERS
    // ----------------------------------------------------------------

    protected function ensureBebasPustakaTable()
    {
        static $ensured = false;
        if ($ensured) return;

        $db = db_connect();
        $sql = "CREATE TABLE IF NOT EXISTS `bebas_pustaka_log` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `nomor_surat` VARCHAR(100) NOT NULL,
            `member_id` INT(11) NULL DEFAULT NULL,
            `no_anggota` VARCHAR(50) NULL DEFAULT NULL,
            `nama` VARCHAR(150) NOT NULL,
            `identitas` VARCHAR(100) NULL DEFAULT NULL,
            `tipe_subjek` ENUM('anggota', 'non-anggota') NOT NULL DEFAULT 'anggota',
            `keperluan` TEXT NULL DEFAULT NULL,
            `tgl_terbit` DATETIME NOT NULL,
            `tgl_berlaku_hingga` DATE NULL DEFAULT NULL,
            `pejabat_nama` VARCHAR(150) NULL DEFAULT NULL,
            `pejabat_nip` VARCHAR(100) NULL DEFAULT NULL,
            `pejabat_jabatan` VARCHAR(150) NULL DEFAULT NULL,
            `petugas` VARCHAR(100) NULL DEFAULT NULL,
            `token_verifikasi` VARCHAR(64) NOT NULL,
            `status` ENUM('aktif', 'batal') NOT NULL DEFAULT 'aktif',
            `keterangan_batal` TEXT NULL DEFAULT NULL,
            `created_at` DATETIME NULL DEFAULT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_bp_nomor` (`nomor_surat`),
            UNIQUE KEY `idx_bp_token` (`token_verifikasi`),
            KEY `idx_bp_member` (`member_id`),
            KEY `idx_bp_tgl` (`tgl_terbit`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        try {
            $db->query($sql);
            $ensured = true;
        } catch (\Throwable $e) {
            log_message('error', 'ensureBebasPustakaTable error: ' . $e->getMessage());
        }
    }

    protected function getBebasPustakaSettings()
    {
        $db = db_connect();
        $rows = $db->table('settingparameters')
            ->like('Name', 'BebasPustaka_', 'after')
            ->get()->getResult();

        $settings = [
            'BebasPustaka_NomorFormat'       => 'BP-{YYYYMMDD}-{SEQ}',
            'BebasPustaka_NomorSeqDigit'     => '3',
            'BebasPustaka_PejabatNama'       => 'Kepala Perpustakaan',
            'BebasPustaka_PejabatNIP'        => '-',
            'BebasPustaka_PejabatJabatan'    => 'Kepala Perpustakaan',
            'BebasPustaka_Kota'              => '',
            'BebasPustaka_RedaksiPembuka'    => 'Saya yang bertanda tangan di bawah ini menerangkan bahwa :',
            'BebasPustaka_RedaksiPernyataan' => 'Telah terbebas dari tanggungan / tunggakan peminjaman koleksi dan denda keterlambatan di {NAMA_PERPUSTAKAAN}.',
            'BebasPustaka_RedaksiPenutup'    => 'Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.',
            'BebasPustaka_SyaratKetentuan'   => '',
            'BebasPustaka_ToleransiDenda'    => '0',
            'BebasPustaka_MasaBerlakuHari'   => '30',
            'BebasPustaka_EnableQR'          => '1',
            'BebasPustaka_KopSurat'          => '',
        ];

        foreach ($rows as $r) {
            $settings[$r->Name] = $r->Value;
        }

        if (empty($settings['BebasPustaka_Kota'])) {
            $kotaRow = $db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow();
            $settings['BebasPustaka_Kota'] = $kotaRow->Value ?? 'Mataram';
        }

        return $settings;
    }

    protected function generateNomorSurat($settings)
    {
        $db = db_connect();
        $format = $settings['BebasPustaka_NomorFormat'] ?? 'BP-{YYYYMMDD}-{SEQ}';
        $seqDigits = max(1, (int) ($settings['BebasPustaka_NomorSeqDigit'] ?? 3));

        $today = date('Y-m-d');
        $countToday = $db->table('bebas_pustaka_log')
            ->where('DATE(tgl_terbit)', $today)
            ->countAllResults();

        $nextSeq = $countToday + 1;
        $seqStr = str_pad((string)$nextSeq, $seqDigits, '0', STR_PAD_LEFT);

        $nomor = str_replace(
            ['{YYYY}', '{MM}', '{DD}', '{YYYYMMDD}', '{SEQ}'],
            [date('Y'), date('m'), date('d'), date('Ymd'), $seqStr],
            $format
        );

        while ($db->table('bebas_pustaka_log')->where('nomor_surat', $nomor)->countAllResults() > 0) {
            $nextSeq++;
            $seqStr = str_pad((string)$nextSeq, $seqDigits, '0', STR_PAD_LEFT);
            $nomor = str_replace(
                ['{YYYY}', '{MM}', '{DD}', '{YYYYMMDD}', '{SEQ}'],
                [date('Y'), date('m'), date('d'), date('Ymd'), $seqStr],
                $format
            );
        }

        return $nomor;
    }

    protected function renderBebasPustakaPdf($viewData, $filename = 'bebas-pustaka.pdf')
    {
        $db = db_connect();
        $settings = $this->getBebasPustakaSettings();

        $nama_perpustakaan = $db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value ?? 'Perpustakaan';
        $lokasi_perpustakaan = $db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow()->Value ?? '';
        $npp = $db->table('settingparameters')->where('Name', 'NPPPerpustakaan')->get()->getRow()->Value ?? ($db->table('settingparameters')->where('Name', 'NPP')->get()->getRow()->Value ?? '');

        // Logo base64
        $logo_base64 = '';
        $logo_setting = $db->table('settingparameters')->where('Name', 'Logo')->get()->getRow();
        if ($logo_setting && $logo_setting->Value) {
            $logo_path = ROOTPATH . 'public/uploads/branch/' . $logo_setting->Value;
            if (file_exists($logo_path)) {
                $logo_base64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logo_path));
            }
        }

        // Kop Image base64
        $kop_image_base64 = '';
        if (!empty($settings['BebasPustaka_KopSurat'])) {
            $kop_path = ROOTPATH . 'public/uploads/bebas-pustaka/' . $settings['BebasPustaka_KopSurat'];
            if (file_exists($kop_path)) {
                $ext = strtolower(pathinfo($kop_path, PATHINFO_EXTENSION));
                $mime = in_array($ext, ['jpg', 'jpeg']) ? 'image/jpeg' : 'image/png';
                $kop_image_base64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($kop_path));
            }
        }

        // QR Code
        $qr_base64 = '';
        if (!empty($viewData['token_verifikasi']) && ($settings['BebasPustaka_EnableQR'] ?? '1') === '1') {
            $verifyUrl = base_url('anggota/bebas-pustaka/verify/' . $viewData['token_verifikasi']);
            $options = new QROptions(['scale' => 5, 'imageBase64' => true]);
            $qrcode = new QRCode($options);
            $qr_base64 = $qrcode->render($verifyUrl);
        }

        // Redaksi text replacements
        $redaksi_pembuka = $settings['BebasPustaka_RedaksiPembuka'] ?? '';
        $redaksi_pernyataan = str_replace('{NAMA_PERPUSTAKAAN}', $nama_perpustakaan, $settings['BebasPustaka_RedaksiPernyataan'] ?? '');
        $redaksi_penutup = $settings['BebasPustaka_RedaksiPenutup'] ?? '';
        $syarat_ketentuan = $settings['BebasPustaka_SyaratKetentuan'] ?? '';

        $viewData['nama_perpustakaan']   = $nama_perpustakaan;
        $viewData['lokasi_perpustakaan'] = $lokasi_perpustakaan;
        $viewData['npp']                 = $npp;
        $viewData['logo_base64']         = $logo_base64;
        $viewData['kop_image_base64']    = $kop_image_base64;
        $viewData['qr_base64']           = $qr_base64;
        $viewData['enable_qr']           = ($settings['BebasPustaka_EnableQR'] ?? '1') === '1';
        $viewData['redaksi_pembuka']     = $redaksi_pembuka;
        $viewData['redaksi_pernyataan']  = $redaksi_pernyataan;
        $viewData['redaksi_penutup']     = $redaksi_penutup;
        $viewData['syarat_ketentuan']    = $syarat_ketentuan;
        $viewData['kota_terbit']         = $settings['BebasPustaka_Kota'] ?? 'Mataram';

        if (empty($viewData['pejabat_nama'])) {
            $viewData['pejabat_nama'] = $settings['BebasPustaka_PejabatNama'] ?? 'Kepala Perpustakaan';
        }
        if (empty($viewData['pejabat_nip'])) {
            $viewData['pejabat_nip'] = $settings['BebasPustaka_PejabatNIP'] ?? '-';
        }
        if (empty($viewData['pejabat_jabatan'])) {
            $viewData['pejabat_jabatan'] = $settings['BebasPustaka_PejabatJabatan'] ?? 'Kepala Perpustakaan';
        }

        $dompdf = new Dompdf();
        $html   = view('Anggota\Views\bebas-pustaka', $viewData);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($filename, ['Attachment' => false]);
    }
}
