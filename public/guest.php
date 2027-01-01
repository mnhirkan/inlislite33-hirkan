<?php

use CodeIgniter\Boot;

// Bootstrap CodeIgniter (path, env, autoloader) tanpa menjalankan siklus request,
// agar file ini tetap bisa diakses langsung lewat URL QR yang sudah tercetak.
// Kredensial database diambil dari konfigurasi/.env, bukan hard-coded.
if (! defined('FCPATH')) {
    define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
}
require_once FCPATH . '../app/Config/Paths.php';
$guestPaths = new Config\Paths();
require_once $guestPaths->systemDirectory . '/Boot.php';
// bootWorker = bootWeb lengkap (path, .env, ENVIRONMENT, helpers, autoloader,
// exception handler) tetapi TANPA dispatch siklus HTTP request.
Boot::bootWorker($guestPaths);

$roomCode = $_GET['room_code'] ?? '';
$message = '';
$success = false;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    try {
        $db = \Config\Database::connect('data');

        $roomCode = $_POST['room_code'] ?? $roomCode;
        $memberNo = $_POST['member_no'] ?? null;
        $name = $_POST['name'] ?? null;
        $phone = $_POST['phone'] ?? null;
        $institution = $_POST['institution'] ?? null;

        // Get location by code
        $location = $db->table('locations')
            ->select(['ID', 'Branch_id'])
            ->where('Code', $roomCode)
            ->where('active', 1)
            ->get()
            ->getRowArray();
        $locationId = $location['ID'] ?? null;
        $branchId = $location['Branch_id'] ?? null;

        if ($memberNo) {
            $member = $db->table('members')
                ->select(['ID', 'MemberNo', 'Fullname', 'Job_id', 'EducationLevel_id', 'Address'])
                ->where('MemberNo', $memberNo)
                ->get()
                ->getRowArray();

            if (!$member) {
                $message = 'Nomor anggota tidak ditemukan.';
            } else {
                $db->table('memberguesses')->insert([
                    'NoAnggota'             => $member['MemberNo'],
                    'Nama'                  => $member['Fullname'],
                    'Profesi_id'            => $member['Job_id'] ?: null,
                    'PendidikanTerakhir_id' => $member['EducationLevel_id'] ?: null,
                    'Alamat'                => $member['Address'] ?: null,
                    'Location_Id'           => $locationId,
                    'Branch_id'             => $branchId,
                    'TujuanKunjungan_Id'    => null,
                    'CreateDate'            => date('Y-m-d H:i:s'),
                    'CreateTerminal'        => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                    'active'                => 1,
                ]);
                $message = 'Check-in berhasil! Selamat datang, ' . htmlspecialchars($member['Fullname']) . '.';
                $success = true;
            }
        } else {
            if (empty($name) || empty($phone)) {
                $message = 'Nama dan Nomor WA harus diisi.';
            } else {
                $db->table('memberguesses')->insert([
                    'Nama'               => $name,
                    'HP'                 => $phone,
                    'Alamat'             => $institution ?: null,
                    'Location_Id'        => $locationId,
                    'Branch_id'          => $branchId,
                    'TujuanKunjungan_Id' => null,
                    'CreateDate'         => date('Y-m-d H:i:s'),
                    'CreateTerminal'     => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                    'active'             => 1,
                ]);
                $message = 'Check-in berhasil! Selamat datang, ' . htmlspecialchars($name) . '.';
                $success = true;
            }
        }
    } catch (Throwable $e) {
        if (function_exists('log_message')) {
            log_message('error', '[GUEST-CHECKIN] ' . $e->getMessage());
        }
        $message = 'Terjadi kesalahan sistem. Silakan hubungi petugas.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - Jendela Library</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { background: linear-gradient(135deg, #E91E63, #AD1457); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: white; border-radius: 20px; padding: 30px; width: 100%; max-width: 420px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .card h1 { color: #E91E63; text-align: center; margin-bottom: 5px; font-size: 22px; }
        .card .room { text-align: center; color: #888; font-size: 13px; margin-bottom: 20px; }
        .card .success { background: #E8F5E9; color: #2E7D32; padding: 12px; border-radius: 10px; text-align: center; margin-bottom: 16px; }
        .card .error { background: #FFEBEE; color: #C62828; padding: 12px; border-radius: 10px; text-align: center; margin-bottom: 16px; }
        label { display: block; font-weight: 500; margin-top: 12px; margin-bottom: 4px; font-size: 14px; color: #555; }
        input { width: 100%; padding: 12px 14px; border: 1.5px solid #ddd; border-radius: 10px; font-size: 14px; transition: border-color 0.2s; }
        input:focus { outline: none; border-color: #E91E63; }
        .toggle { display: flex; background: #f5f5f5; border-radius: 10px; padding: 3px; margin-bottom: 10px; }
        .toggle button { flex: 1; padding: 8px; border: none; background: transparent; border-radius: 8px; cursor: pointer; font-weight: 500; font-size: 14px; transition: all 0.2s; }
        .toggle button.active { background: #E91E63; color: white; }
        button.submit { width: 100%; padding: 14px; background: #E91E63; color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; margin-top: 20px; cursor: pointer; }
        button.submit:hover { background: #C62828; }
        .non-anggota, .anggota { display: none; }
        .non-anggota.show, .anggota.show { display: block; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Buku Tamu</h1>
        <div class="room">Ruangan: <?= htmlspecialchars($roomCode ?: 'Umum') ?></div>

        <?php if ($message): ?>
            <div class="<?= $success ? 'success' : 'error' ?>">
                <?= htmlspecialchars($message) ?>
                <?php if ($success): ?><br><small style="opacity:0.7">Jendela akan tertutup otomatis...</small><?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" id="guestForm">
            <input type="hidden" name="room_code" value="<?= htmlspecialchars($roomCode) ?>">

            <div class="toggle" id="typeToggle">
                <button type="button" class="active" data-type="anggota">Anggota</button>
                <button type="button" data-type="non-anggota">Non-Anggota</button>
            </div>

            <div class="anggota show" id="formAnggota">
                <label>Nomor Anggota</label>
                <input type="text" name="member_no" placeholder="Masukkan nomor anggota">
            </div>

            <div class="non-anggota" id="formNonAnggota">
                <label>Nama Lengkap *</label>
                <input type="text" name="name" placeholder="Nama lengkap">
                <label>Nomor WA *</label>
                <input type="text" name="phone" placeholder="Contoh: 08123456789">
                <label>Asal Instansi</label>
                <input type="text" name="institution" placeholder="Sekolah / Instansi">
            </div>

            <button type="submit" class="submit">Check-In</button>
        </form>
        <?php endif; ?>
    </div>

    <script>
        document.querySelectorAll('#typeToggle button').forEach(function(btn) {
            btn.onclick = function() {
                document.querySelectorAll('#typeToggle button').forEach(function(b) { b.classList.remove('active'); });
                this.classList.add('active');
                document.getElementById('formAnggota').classList.toggle('show', this.dataset.type === 'anggota');
                document.getElementById('formNonAnggota').classList.toggle('show', this.dataset.type === 'non-anggota');
            };
        });

        <?php if ($success): ?>
        setTimeout(function() {
            window.close();
        }, 3000);
        <?php endif; ?>
    </script>
</body>
</html>
