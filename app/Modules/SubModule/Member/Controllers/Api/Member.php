<?php

namespace Member\Controllers\Api;

use CodeIgniter\API\ResponseTrait;
use Myth\Auth\Models\UserModel;

class Member extends \Base\Controllers\BaseResourceController
{
  use ResponseTrait;
  protected $client;
  protected $memberModel;
  protected $validation;
  protected $session;
  protected $modulePath;
  protected $uploadPath;

  public function __construct()
  {
    $this->client = \Config\Services::curlrequest();

    $this->memberModel = new \Member\Models\MemberModel();
    $this->validation = \Config\Services::validation();
    $this->session = session();
    $this->modulePath = ROOTPATH . 'public/uploads/anggota/';
    $this->uploadPath = WRITEPATH . 'uploads/';

    if (!file_exists($this->modulePath)) {
      mkdir($this->modulePath);
    }

    helper(['app', 'url', 'text', 'reference', 'thumbnail']);
  }

  public function register()
  {
    helper('member');
    helper('anggota');

    $email = $this->request->getPost('Email');
    $username = $this->request->getPost('IdentityNo');
    $password = get_parameter('password-default', 'inlislite=');
    $activate_hash = bin2hex(random_bytes(16));
    $form_data = $this->request->getPost();

    if (empty($email) || empty($username)) {
      return $this->simpleResponse([
        'error' => true,
        'message' => 'Email dan Nomor Identitas wajib diisi',
      ]);
    }

    $photoBase64 = (string) $this->request->getPost('PhotoBase64');
    $photoDevice = (string) $this->request->getPost('photo_device');
    unset($form_data['PhotoBase64'], $form_data['photo_device']);

    $form_data['MemberNo'] = generateMemberNumber($username);
    $password = $form_data['MemberNo'] ?: get_parameter('password-default', 'inlislite=');

    if ($photoBase64 !== '') {
      $photo = $this->savePhotoBase64($form_data['MemberNo'], $photoBase64);
      if (!empty($photo['error'])) {
        return $this->simpleResponse([
          'error' => true,
          'message' => $photo['message'],
        ]);
      }
      $form_data['PhotoUrl'] = $photo['filename'];
    } elseif ($photoDevice === 'mobile') {
      return $this->simpleResponse([
        'error' => true,
        'message' => 'Foto anggota wajib diambil atau diunggah',
      ]);
    }

    $response = member_register($email, $username, $password, $activate_hash, $form_data);
    return $this->simpleResponse($response);
  }

  private function savePhotoBase64($memberNo, $dataUrl)
  {
    if (preg_match('#^data:image/[a-z0-9+.-]+;base64,#i', $dataUrl)) {
      $dataUrl = substr($dataUrl, strpos($dataUrl, ',') + 1);
    }

    $binary = base64_decode(str_replace(' ', '+', $dataUrl), true);
    if ($binary === false || $binary === '') {
      return ['error' => true, 'message' => 'Format foto tidak valid'];
    }

    if (strlen($binary) > 8 * 1024 * 1024) {
      return ['error' => true, 'message' => 'Ukuran foto maksimal 8MB'];
    }

    $info = @getimagesizefromstring($binary);
    if ($info === false || empty($info['mime']) || strpos($info['mime'], 'image/') !== 0) {
      return ['error' => true, 'message' => 'File yang dikirim bukan gambar yang valid'];
    }

    $dir = ROOTPATH . 'public/uploads/anggota';
    if (!is_dir($dir)) {
      @mkdir($dir, 0755, true);
    }
    if (!is_writable($dir)) {
      return ['error' => true, 'message' => 'Folder upload tidak dapat ditulis'];
    }

    $stamp = date('YmdHis');

    if (function_exists('imagecreatefromstring') && function_exists('imagecreatetruecolor')) {
      $src = @imagecreatefromstring($binary);
      if ($src !== false) {
        $srcW = imagesx($src);
        $srcH = imagesy($src);
        $size = 400;
        $cropSize = min($srcW, $srcH);
        $srcX = (int) (($srcW - $cropSize) / 2);
        $srcY = (int) (($srcH - $cropSize) / 2);

        $dst = imagecreatetruecolor($size, $size);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefilledrectangle($dst, 0, 0, $size, $size, $white);
        imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $size, $size, $cropSize, $cropSize);

        $filename = $memberNo . '_' . $stamp . '.jpg';
        $target = $dir . '/' . $filename;
        $ok = @imagejpeg($dst, $target, 88);

        imagedestroy($src);
        imagedestroy($dst);

        if ($ok) {
          return ['error' => false, 'filename' => $filename];
        }
      }
    }

    $ext = strtolower((string) preg_replace('#^image/#', '', $info['mime']));
    $ext = $ext === 'jpeg' ? 'jpg' : $ext;
    $ext = preg_replace('/[^a-z0-9]/', '', $ext) ?: 'jpg';
    $filename = $memberNo . '_' . $stamp . '.' . $ext;
    $target = $dir . '/' . $filename;

    if (@file_put_contents($target, $binary) === false) {
      return ['error' => true, 'message' => 'Gagal menyimpan foto'];
    }

    return ['error' => false, 'filename' => $filename];
  }

  public function login()
  {
    helper('auth');

    $auth = \Myth\Auth\Config\Services::authentication();
    $memberModel = new \Member\Models\MemberModel();
    $userModel = new \Auth\Models\UserModel();

    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');
    $logged_in = $auth->attempt(['username' => $username, 'password' => $password], true);
    if ($logged_in) {
      $anggota = $memberModel
        ->where('IdentityNo', $username)
        ->first();

      $user = $userModel
        ->where('username', $username)
        ->first();

      $data = array(
        "error" => false,
        "message" => "Login berhasil",
        "data" => array(
          "anggota" => $anggota,
          "user" => $user,
        ),
      );
    } else {
      $data = array(
        "error" => true,
        "message" => "Username atau password anda salah. <br>Silakan coba lagi."
      );
    }
    return $this->simpleResponse($data);
  }

  public function resend_email()
  {
    helper('member');
    $email = $this->request->getPost('email');
    $password = get_parameter('password-default', 'inlislite=');

    $userModel = new \Member\Models\UserModel();
    $data = $userModel
      ->where('email', $email)
      ->first();

    if (!empty($data)) {
      if ($data->active == 1) {
        $response = [
          'error' => true,
          'message' => 'Maaf, nomor anggota anda sudah aktif. <br>Silakan coba lagi',
        ];
      } else {
        $hash = bin2hex(random_bytes(16));
        $db->table('users')->where('id', $data->id)->update(['activate_hash' => $hash]);
        $response = member_notify($email, $password, $hash, $data);
      }
    } else {
      $response = [
        'error' => true,
        'message' => 'Maaf, email tidak ditemukan. <br>Silakan coba lagi',
      ];
    }

    return $this->simpleResponse($response);
  }

  public function reset_email()
  {
    helper('member');
    $email = $this->request->getPost('email');
    $password = get_parameter('password-default', 'inlislite=');

    $users = model(UserModel::class);
    $user = $users->where('email', $email)->first();

    if (is_null($user)) {
      $response = [
        'error' => true,
        'message' => 'Maaf, email tidak ditemukan. <br>Silakan coba lagi',
      ];
    }

    // Save the reset hash 
    $user->generateResetHash();
    $users->save($user);

    $data_user = [
      'username' => $user->username ?? $email,
      'email' => $user->email ?? $email,
    ];
    $response = member_notify($email, $password, $user->reset_hash ?? '', $data_user, false);

    return $this->simpleResponse($response);
  }

  public function check()
  {
    helper('member');
    $email = $this->request->getPost('email');
    $username = $this->request->getPost('username');
    $response = member_check($email, $username);
    // dd($response);

    return $this->simpleResponse($response);
  }
}
