<?php

namespace App\Libraries;

use CodeIgniter\Email\Email;

/**
 * EmailNotificationLibrary
 * 
 * Library untuk mengirim notifikasi email keterlambatan pengembalian buku.
 * Letakkan file ini di: app/Libraries/EmailNotificationLibrary.php
 */
class EmailNotificationLibrary
{
    protected Email $email;
    protected string $fromEmail;
    protected string $fromName;
    protected array  $smtpConfig;
    protected $settingModel;

    public function __construct()
    {
        $this->email     = \Config\Services::email();
        $this->settingModel = new \PenomoranKoleksi\Models\PenomoranKoleksiModel();

        // Ambil konfigurasi SMTP dengan urutan prioritas:
        // Database (settingparameters) → .env (env()/getenv) → nilai default.
        $dbMap = [];
        try {
            $rows = \Config\Database::connect()->table('settingparameters')
                ->select('Name, Value')
                ->whereIn('Name', ['SmtpHost', 'SmtpUser', 'SmtpPass', 'SmtpPort', 'SmtpCrypto', 'EmailFrom', 'EmailFromName', 'NamaPerpustakaan'])
                ->get()
                ->getResultArray();
            foreach ($rows as $r) {
                $dbMap[$r['Name']] = trim((string) ($r['Value'] ?? ''));
            }
        } catch (\Throwable $e) {}

        $cfg = function (string $dbKey, string $envKey, string $default) use ($dbMap): string {
            if (!empty($dbMap[$dbKey])) {
                return $dbMap[$dbKey];
            }
            $v = env($envKey);
            if ($v === null || $v === false || $v === '') $v = getenv($envKey);
            if ($v === null || $v === false || $v === '') return $default;
            $v = is_string($v) ? trim($v, " \t\n\r\0\x0B\"'") : (string)$v;
            return $v === '' ? $default : $v;
        };

        $smtpUserVal     = $cfg('SmtpUser', 'email.SMTPUser', '');
        $this->fromEmail = $cfg('EmailFrom', 'email.fromEmail', $smtpUserVal);
        $this->fromName  = $cfg('EmailFromName', 'email.fromName', $dbMap['NamaPerpustakaan'] ?? 'Perpustakaan Mitra');

        // Catatan: port 465 (SSL) diblokir host ini; gunakan 587 + TLS.
        $this->smtpConfig = [
            'protocol'   => 'smtp',
            'SMTPHost'   => $cfg('SmtpHost', 'email.SMTPHost', 'smtp.gmail.com'),
            'SMTPUser'   => $smtpUserVal,
            'SMTPPass'   => $cfg('SmtpPass', 'email.SMTPPass', ''),
            'SMTPPort'   => (int) $cfg('SmtpPort', 'email.SMTPPort', '587'),
            'SMTPCrypto' => $cfg('SmtpCrypto', 'email.SMTPCrypto', 'tls'),
            'SMTPTimeout' => 20,
            'mailType'   => 'html',
            'charset'    => 'utf-8',
            'newline'    => "\r\n",
        ];
    }

    protected function isInternalEmail(?string $email): bool
    {
        $email = trim((string) $email);
        return $email === '' || str_ends_with(strtolower($email), '@noemail.local');
    }

    /**
     * Kirim notifikasi keterlambatan ke SATU anggota.
     *
     * @param  object  $loanData   Row data dari query (stdClass)
     * @param  int     $lateDays   Jumlah hari terlambat (sudah dihitung tanpa hari libur)
     * @return array   ['success' => bool, 'message' => string]
     */
    public function sendOverdueNotification(object $loanData, int $lateDays): array
    {
        if (empty($loanData->Email) || $this->isInternalEmail($loanData->Email)) {
            return ['success' => false, 'message' => 'Email internal/tidak valid, notifikasi dinonaktifkan.'];
        }

        $this->email->initialize($this->smtpConfig); // wajib, seperti member_notify()
        $this->email->clear();
        $this->email->setFrom($this->fromEmail, $this->fromName);
        $this->email->setTo($loanData->Email);
        $this->email->setSubject('Notifikasi Keterlambatan Pengembalian Buku');
        $this->email->setMessage($this->buildSingleTemplate($loanData, $lateDays));

        try {
            $sent = $this->email->send();
            log_message('info', '[EmailNotif] Send to: ' . $loanData->Email . ' - ' . ($sent ? 'OK' : 'FAILED'));

            if ($sent) {
                return ['success' => true, 'message' => 'Email berhasil dikirim ke ' . $loanData->Email];
            }

            $debug = $this->email->printDebugger(['headers']);
            log_message('error', '[EmailNotif] Failed: ' . $debug);
            return ['success' => false, 'message' => 'Gagal kirim ke ' . $loanData->Email . '. Cek log untuk detail.'];

        } catch (\Exception $e) {
            log_message('error', '[EmailNotif] Exception: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Kirim notifikasi massal ke BANYAK anggota sekaligus.
     * Setiap anggota mendapat satu email yang merangkum semua pinjamannya yang terlambat.
     *
     * @param  array  $groupedLoans  Array berformat: [ email => [ loans ] ]
     *                               Tiap loan memiliki property: Fullname, MemberNo, Title,
     *                               NomorBarcode, DueDate, LateDays
     * @return array  ['sent' => int, 'failed' => int, 'errors' => []]
     */
    public function sendBulkOverdueNotification(array $groupedLoans): array
    {
        $result = ['sent' => 0, 'failed' => 0, 'errors' => []];

        foreach ($groupedLoans as $email => $loans) {
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) || $this->isInternalEmail($email)) {
                $result['failed']++;
                $result['errors'][] = "Email tidak valid: '{$email}'";
                continue;
            }

            $this->email->initialize($this->smtpConfig); // reinit tiap iterasi
            $this->email->clear();
            $this->email->setFrom($this->fromEmail, $this->fromName);
            $this->email->setTo($email);
            $this->email->setSubject('Notifikasi Keterlambatan Pengembalian Buku');
            $this->email->setMessage($this->buildBulkTemplate($loans));

            try {
                $sent = $this->email->send();
                log_message('info', '[EmailNotif] Bulk send to: ' . $email . ' - ' . ($sent ? 'OK' : 'FAILED'));

                if ($sent) {
                    $result['sent']++;
                } else {
                    $result['failed']++;
                    $debug = $this->email->printDebugger(['headers']);
                    log_message('error', '[EmailNotif] Bulk failed ' . $email . ': ' . $debug);
                    $result['errors'][] = "Gagal kirim ke {$email}";
                }
            } catch (\Exception $e) {
                $result['failed']++;
                log_message('error', '[EmailNotif] Bulk exception ' . $email . ': ' . $e->getMessage());
                $result['errors'][] = "Error kirim ke {$email}: " . $e->getMessage();
            }
        }

        return $result;
    }

    /**
     * Simpan base64 gambar struk (.jpg) ke public/uploads/struk/
     */
    public function saveReceiptImage(?string $imageBase64, string $prefix = 'struk', string $id = ''): ?array
    {
        if (empty($imageBase64)) {
            return null;
        }
        if (preg_match('/^data:image\/(\w+);base64,/', $imageBase64, $matches)) {
            $imageBase64 = substr($imageBase64, strpos($imageBase64, ',') + 1);
        }
        $binary = base64_decode(str_replace(' ', '+', $imageBase64), true);
        if ($binary === false || strlen($binary) < 100) {
            return null;
        }
        $dir = (defined('FCPATH') && is_dir(FCPATH)) ? rtrim(FCPATH, '/\\') . '/uploads/struk/' : ROOTPATH . 'public/uploads/struk/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $safeId   = preg_replace('/[^a-zA-Z0-9_-]/', '', $id ?: date('YmdHis'));
        $filename = $prefix . '-' . $safeId . '.jpg';
        $fullPath = $dir . $filename;
        if (@file_put_contents($fullPath, $binary) === false) {
            return null;
        }
        return [
            'path'     => $fullPath,
            'url'      => base_url('uploads/struk/' . $filename),
            'filename' => $filename,
        ];
    }

    /**
     * Kirim struk peminjaman ke email anggota (beserta lampiran JPG struk thermal).
     *
     * @param  object       $loan         Row data loan (harus punya Email, Fullname, MemberNo, ID, CreateDate)
     * @param  array        $loanItems    Array loan items (Title, NomorBarcode, CallNumber, DueDate)
     * @param  string|null  $imageBase64  Data URL base64 JPEG dari #thermal-receipt
     * @return array        ['success' => bool, 'message' => string, 'image_url' => string|null]
     */
    public function sendStrukEmail(object $loan, array $loanItems, ?string $imageBase64 = null): array
    {
        if (empty($loan->Email) || $this->isInternalEmail($loan->Email)) {
            return ['success' => false, 'message' => 'Email anggota tidak ditemukan.'];
        }

        if (!filter_var($loan->Email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Format email tidak valid: ' . $loan->Email];
        }

        $savedImg = $this->saveReceiptImage($imageBase64, 'struk-pinjam', (string) ($loan->ID ?? ''));

        $this->email->initialize($this->smtpConfig);
        $this->email->clear(true);
        $this->email->setFrom($this->fromEmail, $this->fromName);
        $this->email->setTo($loan->Email);
        $this->email->setSubject('Bukti Peminjaman Buku (JPG) - ID #' . $loan->ID);

        $cid = null;
        if ($savedImg && is_file($savedImg['path'])) {
            $this->email->attach($savedImg['path'], 'attachment', $savedImg['filename']);
            $cid = $this->email->setAttachmentCID($savedImg['filename']);
        }

        $msgHtml = $this->buildStrukTemplate($loan, $loanItems);
        if ($savedImg) {
            $imgSrc  = $cid ? "cid:{$cid}" : $savedImg['url'];
            $imgHtml = '<div style="text-align:center;margin:18px 0 24px;"><p style="margin:0 0 8px;color:#475569;font-size:12px;font-weight:600;">Lampiran Gambar Struk Thermal (.JPG):</p><img src="' . $imgSrc . '" alt="Struk Peminjaman" style="max-width:360px;width:100%;border-radius:8px;border:1px solid #cbd5e1;box-shadow:0 4px 12px rgba(0,0,0,0.08);"></div>';
            $msgHtml = str_replace('Berikut struk peminjaman Anda.</p>', 'Berikut struk peminjaman Anda (juga terlampir sebagai file <b>.JPG</b>).</p>' . $imgHtml, $msgHtml);
        }

        $this->email->setMessage($msgHtml);

        try {
            $sent = $this->email->send();
            log_message('info', '[EmailNotif] Struk to: ' . $loan->Email . ' - ' . ($sent ? 'OK' : 'FAILED'));

            if ($sent) {
                return [
                    'success'   => true,
                    'message'   => 'Struk (.JPG) berhasil dikirim ke ' . $loan->Email,
                    'image_url' => $savedImg['url'] ?? null,
                ];
            }

            $debug = $this->email->printDebugger(['headers']);
            log_message('error', '[EmailNotif] Struk failed: ' . $debug);
            return ['success' => false, 'message' => 'Gagal mengirim struk ke ' . $loan->Email . '. Cek log untuk detail.'];

        } catch (\Exception $e) {
            log_message('error', '[EmailNotif] Struk exception: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // =========================================================================
    // PRIVATE: Template Builder
    // =========================================================================

    /**
     * Template HTML untuk notifikasi satu buku.
     */
    private function buildSingleTemplate(object $loan, int $lateDays): string
    {
        $appName = $this->settingModel->where('Name', 'NamaPerpustakaan')->first()->Value ?? 'Perpustakaan Mitra';
        $dueDate = date('d F Y', strtotime($loan->DueDate));

        return <<<HTML
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Notifikasi Keterlambatan</title>
        </head>
        <body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif;">
            <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9;padding:40px 0;">
                <tr>
                    <td align="center">
                        <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">
                            <!-- HEADER -->
                            <tr>
                                <td style="background:linear-gradient(135deg,#1a3a5c,#2563eb);padding:32px 40px;text-align:center;">
                                    <h1 style="margin:0;color:#ffffff;font-size:22px;font-weight:700;letter-spacing:0.5px;">
                                        📚 {$appName}
                                    </h1>
                                    <p style="margin:8px 0 0;color:#bfdbfe;font-size:13px;">Sistem Informasi Perpustakaan</p>
                                </td>
                            </tr>

                            <!-- ALERT BANNER -->
                            <tr>
                                <td style="background:#fef2f2;border-left:4px solid #ef4444;padding:16px 40px;">
                                    <p style="margin:0;color:#b91c1c;font-size:14px;font-weight:600;">
                                        ⚠️ Buku Anda telah melewati tanggal jatuh tempo pengembalian.
                                    </p>
                                </td>
                            </tr>

                            <!-- BODY -->
                            <tr>
                                <td style="padding:32px 40px;">
                                    <p style="margin:0 0 8px;color:#374151;font-size:15px;">
                                        Kepada Yth. <strong>{$loan->Fullname}</strong> ({$loan->MemberNo}),
                                    </p>
                                    <p style="margin:0 0 24px;color:#6b7280;font-size:14px;line-height:1.6;">
                                        Kami menginformasikan bahwa Anda memiliki buku yang <strong>belum dikembalikan</strong>
                                        dan telah melewati batas waktu pengembalian.
                                    </p>

                                    <!-- BOOK INFO CARD -->
                                    <table width="100%" cellpadding="0" cellspacing="0"
                                           style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;margin-bottom:24px;">
                                        <tr>
                                            <td style="background:#1e40af;padding:12px 20px;">
                                                <p style="margin:0;color:#ffffff;font-size:13px;font-weight:600;">📖 Detail Pinjaman</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:20px;">
                                                <table width="100%" cellpadding="4" cellspacing="0">
                                                    <tr>
                                                        <td style="color:#6b7280;font-size:13px;width:140px;">No. Transaksi</td>
                                                        <td style="color:#374151;font-size:13px;font-weight:600;">: {$loan->CollectionLoan_id}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="color:#6b7280;font-size:13px;">No. Barcode</td>
                                                        <td style="color:#374151;font-size:13px;font-weight:600;">: {$loan->NomorBarcode}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="color:#6b7280;font-size:13px;">Judul Buku</td>
                                                        <td style="color:#374151;font-size:13px;font-weight:600;">: {$loan->Title}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="color:#6b7280;font-size:13px;">Penerbit</td>
                                                        <td style="color:#374151;font-size:13px;">: {$loan->Publisher}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="color:#6b7280;font-size:13px;">Jatuh Tempo</td>
                                                        <td style="color:#ef4444;font-size:13px;font-weight:700;">: {$dueDate}</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- LATE DAYS BADGE -->
                                    <table width="100%" cellpadding="0" cellspacing="0"
                                           style="background:linear-gradient(135deg,#fef2f2,#fff1f2);border:1px solid #fca5a5;border-radius:8px;margin-bottom:24px;">
                                        <tr>
                                            <td style="padding:20px;text-align:center;">
                                                <p style="margin:0;color:#6b7280;font-size:13px;">Total Hari Terlambat (tidak termasuk hari libur)</p>
                                                <p style="margin:8px 0 0;color:#dc2626;font-size:42px;font-weight:800;line-height:1;">
                                                    {$lateDays}
                                                </p>
                                                <p style="margin:4px 0 0;color:#dc2626;font-size:14px;font-weight:600;">Hari</p>
                                            </td>
                                        </tr>
                                    </table>

                                    <p style="margin:0;color:#6b7280;font-size:13px;line-height:1.7;">
                                        Mohon segera kembalikan buku tersebut ke perpustakaan untuk menghindari
                                        penambahan denda. Jika sudah dikembalikan, abaikan pesan ini.
                                    </p>
                                </td>
                            </tr>

                            <!-- FOOTER -->
                            <tr>
                                <td style="background:#f8fafc;border-top:1px solid #e5e7eb;padding:20px 40px;text-align:center;">
                                    <p style="margin:0;color:#9ca3af;font-size:12px;">
                                        Email ini dikirim secara otomatis oleh sistem {$appName}.<br>
                                        Harap tidak membalas email ini.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
        </html>
        HTML;
    }

    /**
     * Template HTML untuk notifikasi massal (banyak buku dalam satu email).
     *
     * @param  array  $loans  Array of loan objects untuk satu anggota
     */
    private function buildBulkTemplate(array $loans): string
    {
        $appName    = $this->settingModel->where('Name', 'NamaPerpustakaan')->first()->Value ?? 'Perpustakaan Mitra';
        $firstLoan  = $loans[0];
        $memberName = $firstLoan->Fullname;
        $memberNo   = $firstLoan->MemberNo;
        $totalBooks = count($loans);

        // Build rows for each overdue book
        $bookRows = '';
        foreach ($loans as $i => $loan) {
            $dueDate  = date('d F Y', strtotime($loan->DueDate));
            $rowBg    = ($i % 2 === 0) ? '#f8fafc' : '#ffffff';
            $bookRows .= <<<ROW
            <tr style="background:{$rowBg};">
                <td style="padding:10px 16px;color:#374151;font-size:13px;border-bottom:1px solid #f1f5f9;">
                    <strong>{$loan->Title}</strong><br>
                    <span style="color:#9ca3af;font-size:11px;">{$loan->NomorBarcode} &bull; {$loan->Publisher}</span>
                </td>
                <td style="padding:10px 16px;color:#ef4444;font-size:13px;font-weight:600;text-align:center;border-bottom:1px solid #f1f5f9;white-space:nowrap;">
                    {$dueDate}
                </td>
                <td style="padding:10px 16px;font-size:13px;text-align:center;border-bottom:1px solid #f1f5f9;white-space:nowrap;">
                    <span style="background:#fef2f2;color:#dc2626;font-weight:700;padding:3px 10px;border-radius:20px;font-size:12px;">
                        +{$loan->LateDays} hari
                    </span>
                </td>
            </tr>
            ROW;
        }

        return <<<HTML
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
        </head>
        <body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif;">
            <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9;padding:40px 0;">
                <tr>
                    <td align="center">
                        <table width="650" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">
                            <!-- HEADER -->
                            <tr>
                                <td style="background:linear-gradient(135deg,#1a3a5c,#2563eb);padding:32px 40px;text-align:center;">
                                    <h1 style="margin:0;color:#ffffff;font-size:22px;font-weight:700;">
                                        📚 {$appName}
                                    </h1>
                                    <p style="margin:8px 0 0;color:#bfdbfe;font-size:13px;">Sistem Informasi Perpustakaan</p>
                                </td>
                            </tr>

                            <!-- ALERT BANNER -->
                            <tr>
                                <td style="background:#fef2f2;border-left:4px solid #ef4444;padding:16px 40px;">
                                    <p style="margin:0;color:#b91c1c;font-size:14px;font-weight:600;">
                                        ⚠️ Anda memiliki <strong>{$totalBooks} buku</strong> yang melewati tanggal jatuh tempo pengembalian.
                                    </p>
                                </td>
                            </tr>

                            <!-- BODY -->
                            <tr>
                                <td style="padding:32px 40px 16px;">
                                    <p style="margin:0 0 8px;color:#374151;font-size:15px;">
                                        Kepada Yth. <strong>{$memberName}</strong> ({$memberNo}),
                                    </p>
                                    <p style="margin:0 0 24px;color:#6b7280;font-size:14px;line-height:1.6;">
                                        Berikut adalah daftar buku yang <strong>belum dikembalikan</strong>
                                        dan telah melewati batas waktu pengembalian:
                                    </p>

                                    <!-- BOOKS TABLE -->
                                    <table width="100%" cellpadding="0" cellspacing="0"
                                           style="border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;margin-bottom:24px;">
                                        <tr style="background:#1e40af;">
                                            <th style="padding:10px 16px;color:#ffffff;font-size:12px;text-align:left;font-weight:600;">Judul Buku</th>
                                            <th style="padding:10px 16px;color:#ffffff;font-size:12px;text-align:center;font-weight:600;">Jatuh Tempo</th>
                                            <th style="padding:10px 16px;color:#ffffff;font-size:12px;text-align:center;font-weight:600;">Terlambat</th>
                                        </tr>
                                        {$bookRows}
                                    </table>

                                    <p style="margin:0 0 24px;color:#6b7280;font-size:13px;line-height:1.7;">
                                        Mohon segera kembalikan buku-buku tersebut ke perpustakaan untuk menghindari
                                        penambahan denda. Jika sudah dikembalikan, abaikan pesan ini.
                                    </p>
                                </td>
                            </tr>

                            <!-- FOOTER -->
                            <tr>
                                <td style="background:#f8fafc;border-top:1px solid #e5e7eb;padding:20px 40px;text-align:center;">
                                    <p style="margin:0;color:#9ca3af;font-size:12px;">
                                        Email ini dikirim secara otomatis oleh sistem {$appName}.<br>
                                        Harap tidak membalas email ini.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
        </html>
        HTML;
    }

    /**
     * Kirim struk pengembalian ke email anggota (beserta lampiran JPG struk thermal).
     *
     * @param  object       $member       Data anggota (Email, Fullname, MemberNo)
     * @param  array        $items        Array items yang dikembalikan (Title, NomorBarcode, DueDate, LateDays)
     * @param  string|null  $imageBase64  Data URL base64 JPEG dari #thermal-receipt
     * @return array        ['success' => bool, 'message' => string, 'image_url' => string|null]
     */
    public function sendStrukPengembalianEmail(object $member, array $items, ?string $imageBase64 = null): array
    {
        if (empty($member->Email) || $this->isInternalEmail($member->Email)) {
            return ['success' => false, 'message' => 'Email anggota tidak ditemukan.'];
        }

        if (!filter_var($member->Email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Format email tidak valid: ' . $member->Email];
        }

        $savedImg = $this->saveReceiptImage($imageBase64, 'struk-kembali', (string) ($member->MemberNo ?? date('YmdHis')));

        $this->email->initialize($this->smtpConfig);
        $this->email->clear(true);
        $this->email->setFrom($this->fromEmail, $this->fromName);
        $this->email->setTo($member->Email);
        $this->email->setSubject('Struk Pengembalian Buku (JPG) - ' . date('d/m/Y H:i'));

        $cid = null;
        if ($savedImg && is_file($savedImg['path'])) {
            $this->email->attach($savedImg['path'], 'attachment', $savedImg['filename']);
            $cid = $this->email->setAttachmentCID($savedImg['filename']);
        }

        $msgHtml = $this->buildStrukPengembalianTemplate($member, $items);
        if ($savedImg) {
            $imgSrc  = $cid ? "cid:{$cid}" : $savedImg['url'];
            $imgHtml = '<div style="text-align:center;margin:18px 0 24px;"><p style="margin:0 0 8px;color:#475569;font-size:12px;font-weight:600;">Lampiran Gambar Struk Thermal (.JPG):</p><img src="' . $imgSrc . '" alt="Struk Pengembalian" style="max-width:360px;width:100%;border-radius:8px;border:1px solid #cbd5e1;box-shadow:0 4px 12px rgba(0,0,0,0.08);"></div>';
            $msgHtml = str_replace('Berikut struk pengembalian Anda.</p>', 'Berikut struk pengembalian Anda (juga terlampir sebagai file <b>.JPG</b>).</p>' . $imgHtml, $msgHtml);
        }

        $this->email->setMessage($msgHtml);

        try {
            $sent = $this->email->send();
            log_message('info', '[EmailNotif] Struk pengembalian to: ' . $member->Email . ' - ' . ($sent ? 'OK' : 'FAILED'));

            if ($sent) {
                return [
                    'success'   => true,
                    'message'   => 'Struk pengembalian (.JPG) berhasil dikirim ke ' . $member->Email,
                    'image_url' => $savedImg['url'] ?? null,
                ];
            }

            $debug = $this->email->printDebugger(['headers']);
            log_message('error', '[EmailNotif] Struk pengembalian failed: ' . $debug);
            return ['success' => false, 'message' => 'Gagal mengirim struk ke ' . $member->Email . '. Cek log untuk detail.'];

        } catch (\Exception $e) {
            log_message('error', '[EmailNotif] Struk pengembalian exception: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Kirim struk perpanjangan ke email anggota (beserta lampiran JPG struk thermal).
     */
    public function sendStrukPerpanjanganEmail(object $member, array $items, ?string $imageBase64 = null): array
    {
        if (empty($member->Email) || $this->isInternalEmail($member->Email)) {
            return ['success' => false, 'message' => 'Email anggota tidak ditemukan.'];
        }

        if (!filter_var($member->Email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Format email tidak valid: ' . $member->Email];
        }

        $savedImg = $this->saveReceiptImage($imageBase64, 'struk-perpanjang', (string) ($member->MemberNo ?? date('YmdHis')));

        $this->email->initialize($this->smtpConfig);
        $this->email->clear(true);
        $this->email->setFrom($this->fromEmail, $this->fromName);
        $this->email->setTo($member->Email);
        $this->email->setSubject('Bukti Perpanjangan Peminjaman Buku (JPG) - ' . ($member->MemberNo ?? 'Anggota'));

        $cid = null;
        if ($savedImg && is_file($savedImg['path'])) {
            $this->email->attach($savedImg['path'], 'attachment', $savedImg['filename']);
            $cid = $this->email->setAttachmentCID($savedImg['filename']);
        }

        $msgHtml = $this->buildStrukPerpanjanganTemplate($member, $items);
        if ($savedImg) {
            $imgSrc  = $cid ? "cid:{$cid}" : $savedImg['url'];
            $imgHtml = '<div style="text-align:center;margin:18px 0 24px;"><p style="margin:0 0 8px;color:#475569;font-size:12px;font-weight:600;">Lampiran Gambar Struk Thermal (.JPG):</p><img src="' . $imgSrc . '" alt="Struk Perpanjangan" style="max-width:360px;width:100%;border-radius:8px;border:1px solid #cbd5e1;box-shadow:0 4px 12px rgba(0,0,0,0.08);"></div>';
            $msgHtml = str_replace('Berikut struk perpanjangan Anda.</p>', 'Berikut struk perpanjangan Anda (juga terlampir sebagai file <b>.JPG</b>).</p>' . $imgHtml, $msgHtml);
        }

        $this->email->setMessage($msgHtml);

        try {
            $sent = $this->email->send();
            log_message('info', '[EmailNotif] Struk perpanjangan to: ' . $member->Email . ' - ' . ($sent ? 'OK' : 'FAILED'));

            if ($sent) {
                return [
                    'success'   => true,
                    'message'   => 'Struk perpanjangan (.JPG) berhasil dikirim ke ' . $member->Email,
                    'image_url' => $savedImg['url'] ?? null,
                ];
            }

            $debug = $this->email->printDebugger(['headers']);
            log_message('error', '[EmailNotif] Struk perpanjangan failed: ' . $debug);
            return ['success' => false, 'message' => 'Gagal mengirim struk ke ' . $member->Email . '. Cek log untuk detail.'];

        } catch (\Exception $e) {
            log_message('error', '[EmailNotif] Struk perpanjangan exception: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function buildStrukPerpanjanganTemplate(object $member, array $items): string
    {
        $appName    =  $this->settingModel->where('Name', 'NamaPerpustakaan')->first()->Value ?? 'Perpustakaan Mitra';
        $extendDate = date('d F Y H:i');
        $totalBooks = count($items);
        $loginUrl   = base_url('login');

        $newDueTs = !empty($items[0]->DueDateExtend) ? strtotime($items[0]->DueDateExtend) : time();
        $firstNewDue = date('d F Y', $newDueTs);

        // Google Calendar: event pengingat pada tanggal jatuh tempo baru.
        $gcalUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
            . '&text=' . rawurlencode('Kembalikan Buku: ' . ($items[0]->Title ?? 'Perpustakaan'))
            . '&dates=' . date('Ymd', $newDueTs) . 'T080000/' . date('Ymd', $newDueTs) . 'T090000'
            . '&details=' . rawurlencode('Batas waktu pengembalian buku setelah perpanjangan.')
            . '&location=' . rawurlencode($appName);

        $bookRows = '';
        foreach ($items as $i => $item) {
            $rowBg      = ($i % 2 === 0) ? '#f8fafc' : '#ffffff';
            $itemDue    = !empty($item->DueDateExtend) ? $item->DueDateExtend : ($item->DueDate ?? null);
            $newDueDate = $itemDue ? date('d F Y', strtotime($itemDue)) : '-';
            $barcode    = !empty($item->NomorBarcode)
                ? '<span style="color:#64748b;font-size:11px;">No. Induk: ' . htmlspecialchars((string) $item->NomorBarcode, ENT_QUOTES, 'UTF-8') . '</span>'
                : '';
            $callNumber = $item->CallNumber ?? '';
            $bookRows  .= <<<ROW
            <tr style="background:{$rowBg};">
                <td style="padding:10px 16px;color:#374151;font-size:13px;border-bottom:1px solid #f1f5f9;">
                    <strong>{$item->Title}</strong><br>
                    {$barcode}
                </td>
                <td style="padding:10px 16px;color:#6b7280;font-size:12px;text-align:center;border-bottom:1px solid #f1f5f9;">{$callNumber}</td>
                <td style="padding:10px 16px;color:#b91c1c;font-size:12px;font-weight:700;text-align:center;border-bottom:1px solid #f1f5f9;white-space:nowrap;">{$newDueDate}</td>
            </tr>
            ROW;
        }

        return <<<HTML
        <!DOCTYPE html>
        <html lang="id">
        <head><meta charset="UTF-8"></head>
        <body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif;">
            <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9;padding:40px 0;">
                <tr><td align="center">
                    <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">
                        <tr>
                            <td style="background:linear-gradient(135deg,#0f2356,#1B3878);padding:32px 40px;text-align:center;">
                                <h1 style="margin:0;color:#ffffff;font-size:22px;font-weight:700;">{$appName}</h1>
                                <p style="margin:8px 0 0;color:#bfdbfe;font-size:13px;">Struk Perpanjangan Buku</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="background:#f0fdf4;border-left:4px solid #22c55e;padding:16px 40px;">
                                <p style="margin:0;color:#15803d;font-size:14px;font-weight:600;">✅ Perpanjangan masa pinjam berhasil diproses.</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:32px 40px;">
                                <p style="margin:0 0 8px;color:#374151;font-size:15px;">Halo, <strong>{$member->Fullname}</strong> ({$member->MemberNo})</p>
                                <p style="margin:0 0 24px;color:#6b7280;font-size:14px;line-height:1.6;">Masa pinjam buku Anda telah berhasil diperpanjang. Berikut struk perpanjangan Anda.</p>
                                <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;margin-bottom:24px;">
                                    <tr><td style="background:#1e40af;padding:12px 20px;"><p style="margin:0;color:#ffffff;font-size:13px;font-weight:600;">📋 Informasi Perpanjangan</p></td></tr>
                                    <tr><td style="padding:20px;">
                                        <table width="100%" cellpadding="4" cellspacing="0">
                                            <tr><td style="color:#6b7280;font-size:13px;width:140px;">Nomor Anggota</td><td style="color:#374151;font-size:13px;font-weight:600;">: {$member->MemberNo}</td></tr>
                                            <tr><td style="color:#6b7280;font-size:13px;">Tanggal Perpanjang</td><td style="color:#374151;font-size:13px;font-weight:600;">: {$extendDate}</td></tr>
                                            <tr><td style="color:#6b7280;font-size:13px;">Jumlah Buku</td><td style="color:#374151;font-size:13px;font-weight:600;">: {$totalBooks} buku</td></tr>
                                            <tr><td style="color:#6b7280;font-size:13px;">Jatuh Tempo Baru</td><td style="color:#b91c1c;font-size:13px;font-weight:700;">: {$firstNewDue}</td></tr>
                                            <tr><td colspan="2" style="padding:10px 0 0;">
                                                <a href="{$gcalUrl}" style="display:inline-block;background:#ffffff;color:#1B3878;text-decoration:none;font-size:12.5px;font-weight:600;padding:8px 18px;border:1px solid #c7d2e3;border-radius:8px;">📅 Tambahkan ke Google Calendar</a>
                                            </td></tr>
                                        </table>
                                    </td></tr>
                                </table>
                                <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;margin-bottom:24px;">
                                    <tr style="background:#1e40af;">
                                        <th style="padding:10px 16px;color:#fff;font-size:12px;text-align:left;font-weight:600;">Judul Buku</th>
                                        <th style="padding:10px 16px;color:#fff;font-size:12px;text-align:center;font-weight:600;">No. Panggil</th>
                                        <th style="padding:10px 16px;color:#fff;font-size:12px;text-align:center;font-weight:600;">Jatuh Tempo Baru</th>
                                    </tr>
                                    {$bookRows}
                                </table>
                                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:8px;">
                                    <tr>
                                        <td align="center">
                                            <a href="{$loginUrl}" style="display:inline-block;background:#1B3878;color:#ffffff;text-decoration:none;font-size:14px;font-weight:600;padding:12px 32px;border-radius:8px;">🔐 Masuk &amp; Lihat Histori Akun</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="center" style="padding-top:6px;">
                                            <span style="color:#9ca3af;font-size:12px;">Masuk ke dashboard anggota untuk melihat riwayat peminjaman Anda.</span>
                                        </td>
                                    </tr>
                                </table>
                                <p style="margin:0;color:#6b7280;font-size:13px;line-height:1.7;">Harap kembalikan buku sebelum tanggal jatuh tempo baru untuk menghindari denda.</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="background:#f8fafc;border-top:1px solid #e5e7eb;padding:20px 40px;text-align:center;">
                                <p style="margin:0;color:#9ca3af;font-size:12px;">Email ini dikirim otomatis oleh sistem {$appName}. Harap tidak membalas email ini.</p>
                            </td>
                        </tr>
                    </table>
                </td></tr>
            </table>
        </body>
        </html>
        HTML;
    }

    private function buildStrukPengembalianTemplate(object $member, array $items): string
    {
        $appName    = $this->settingModel->where('Name', 'NamaPerpustakaan')->first()->Value ?? 'Perpustakaan Mitra';
        $returnDate = date('d F Y H:i');
        $totalBooks = count($items);

        $bookRows = '';
        foreach ($items as $i => $item) {
            $rowBg    = ($i % 2 === 0) ? '#f8fafc' : '#ffffff';
            $lateDays = (int)($item->LateDays ?? 0);
            $dueDate  = date('d F Y', strtotime($item->DueDate));
            $statusHtml = $lateDays > 0
                ? "<span style=\"background:#fef2f2;color:#dc2626;font-weight:700;padding:3px 10px;border-radius:20px;font-size:12px;\">+{$lateDays} hari terlambat</span>"
                : "<span style=\"background:#f0fdf4;color:#16a34a;font-weight:700;padding:3px 10px;border-radius:20px;font-size:12px;\">Tepat Waktu</span>";

            $bookRows .= <<<ROW
            <tr style="background:{$rowBg};">
                <td style="padding:10px 16px;color:#374151;font-size:13px;border-bottom:1px solid #f1f5f9;">
                    <strong>{$item->Title}</strong><br>
                    <span style="color:#9ca3af;font-size:11px;">{$item->NomorBarcode}</span>
                </td>
                <td style="padding:10px 16px;color:#6b7280;font-size:12px;text-align:center;border-bottom:1px solid #f1f5f9;white-space:nowrap;">{$dueDate}</td>
                <td style="padding:10px 16px;text-align:center;border-bottom:1px solid #f1f5f9;">{$statusHtml}</td>
            </tr>
            ROW;
        }

        return <<<HTML
        <!DOCTYPE html>
        <html lang="id">
        <head><meta charset="UTF-8"></head>
        <body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif;">
            <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9;padding:40px 0;">
                <tr><td align="center">
                    <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">
                        <tr>
                            <td style="background:linear-gradient(135deg,#0f2356,#1B3878);padding:32px 40px;text-align:center;">
                                <h1 style="margin:0;color:#ffffff;font-size:22px;font-weight:700;">📚 {$appName}</h1>
                                <p style="margin:8px 0 0;color:#bfdbfe;font-size:13px;">Struk Pengembalian Buku</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="background:#f0fdf4;border-left:4px solid #22c55e;padding:16px 40px;">
                                <p style="margin:0;color:#15803d;font-size:14px;font-weight:600;">✅ Pengembalian berhasil diproses pada {$returnDate}.</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:32px 40px;">
                                <p style="margin:0 0 8px;color:#374151;font-size:15px;">Kepada Yth. <strong>{$member->Fullname}</strong> ({$member->MemberNo}),</p>
                                <p style="margin:0 0 24px;color:#6b7280;font-size:14px;line-height:1.6;">Terima kasih telah mengembalikan buku tepat waktu. Berikut struk pengembalian Anda.</p>
                                <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;margin-bottom:24px;">
                                    <tr><td style="background:#1e40af;padding:12px 20px;"><p style="margin:0;color:#ffffff;font-size:13px;font-weight:600;">📋 Ringkasan Pengembalian</p></td></tr>
                                    <tr><td style="padding:20px;">
                                        <table width="100%" cellpadding="4" cellspacing="0">
                                            <tr><td style="color:#6b7280;font-size:13px;width:140px;">Nomor Anggota</td><td style="color:#374151;font-size:13px;font-weight:600;">: {$member->MemberNo}</td></tr>
                                            <tr><td style="color:#6b7280;font-size:13px;">Tanggal Kembali</td><td style="color:#374151;font-size:13px;font-weight:600;">: {$returnDate}</td></tr>
                                            <tr><td style="color:#6b7280;font-size:13px;">Jumlah Buku</td><td style="color:#374151;font-size:13px;font-weight:600;">: {$totalBooks} buku</td></tr>
                                        </table>
                                    </td></tr>
                                </table>
                                <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;margin-bottom:24px;">
                                    <tr style="background:#1e40af;">
                                        <th style="padding:10px 16px;color:#fff;font-size:12px;text-align:left;font-weight:600;">Judul Buku</th>
                                        <th style="padding:10px 16px;color:#fff;font-size:12px;text-align:center;font-weight:600;">Jatuh Tempo</th>
                                        <th style="padding:10px 16px;color:#fff;font-size:12px;text-align:center;font-weight:600;">Status</th>
                                    </tr>
                                    {$bookRows}
                                </table>
                                <p style="margin:0;color:#6b7280;font-size:13px;line-height:1.7;">Jika ada denda keterlambatan, silakan selesaikan di loket perpustakaan.</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="background:#f8fafc;border-top:1px solid #e5e7eb;padding:20px 40px;text-align:center;">
                                <p style="margin:0;color:#9ca3af;font-size:12px;">Email ini dikirim otomatis oleh sistem {$appName}.<br>Harap tidak membalas email ini.</p>
                            </td>
                        </tr>
                    </table>
                </td></tr>
            </table>
        </body>
        </html>
        HTML;
    }

    private function buildStrukTemplate(object $loan, array $loanItems): string
    {
        $appName    =  $this->settingModel->where('Name', 'NamaPerpustakaan')->first()->Value ?? 'Perpustakaan Mitra';
        $loanDate   = date('d F Y H:i', strtotime($loan->CreateDate));
        $firstDue   = !empty($loanItems) ? date('d F Y', strtotime($loanItems[0]->DueDate)) : '-';
        $totalBooks = count($loanItems);
        $loginUrl   = base_url('login');

        // Google Calendar: buat tautan event untuk tanggal jatuh tempo.
        $gcalUrl = '';
        if (!empty($loanItems) && !empty($loanItems[0]->DueDate)) {
            $dueTs   = strtotime($loanItems[0]->DueDate);
            $start   = date('Ymd', $dueTs) . 'T080000';
            $end     = date('Ymd', $dueTs) . 'T090000';
            $gTitle  = 'Kembalikan Buku: ' . ($loanItems[0]->Title ?? 'Perpustakaan');
            $gDetail = 'Batas waktu pengembalian buku. ID Peminjaman #' . $loan->ID;
            $gcalUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
                . '&text=' . rawurlencode($gTitle)
                . '&dates=' . $start . '/' . $end
                . '&details=' . rawurlencode($gDetail)
                . '&location=' . rawurlencode($appName);
        }

        $bookRows = '';
        foreach ($loanItems as $i => $item) {
            $rowBg   = ($i % 2 === 0) ? '#f8fafc' : '#ffffff';
            $dueDate = date('d F Y', strtotime($item->DueDate));
            $barcode = !empty($item->NomorBarcode)
                ? '<span style="color:#64748b;font-size:11px;">No. Induk: ' . htmlspecialchars((string) $item->NomorBarcode, ENT_QUOTES, 'UTF-8') . '</span>'
                : '';
            $bookRows .= <<<ROW
            <tr style="background:{$rowBg};">
                <td style="padding:10px 16px;color:#374151;font-size:13px;border-bottom:1px solid #f1f5f9;">
                    <strong>{$item->Title}</strong><br>
                    {$barcode}
                </td>
                <td style="padding:10px 16px;color:#6b7280;font-size:12px;text-align:center;border-bottom:1px solid #f1f5f9;">{$item->CallNumber}</td>
                <td style="padding:10px 16px;color:#b91c1c;font-size:12px;font-weight:700;text-align:center;border-bottom:1px solid #f1f5f9;white-space:nowrap;">{$dueDate}</td>
            </tr>
            ROW;
        }

        $gcalRow = $gcalUrl !== ''
            ? <<<GCAL
                                            <tr><td colspan="2" style="padding:10px 0 0;">
                                                <a href="{$gcalUrl}" style="display:inline-block;background:#ffffff;color:#1B3878;text-decoration:none;font-size:12.5px;font-weight:600;padding:8px 18px;border:1px solid #c7d2e3;border-radius:8px;">📅 Tambahkan ke Google Calendar</a>
                                            </td></tr>
                                GCAL
            : '';

        return <<<HTML
        <!DOCTYPE html>
        <html lang="id">
        <head><meta charset="UTF-8"></head>
        <body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif;">
            <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9;padding:40px 0;">
                <tr><td align="center">
                    <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">
                        <tr>
                            <td style="background:linear-gradient(135deg,#0f2356,#1B3878);padding:32px 40px;text-align:center;">
                                <h1 style="margin:0;color:#ffffff;font-size:22px;font-weight:700;">{$appName}</h1>
                                <p style="margin:8px 0 0;color:#bfdbfe;font-size:13px;">Struk Peminjaman Buku</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="background:#f0fdf4;border-left:4px solid #22c55e;padding:16px 40px;">
                                <p style="margin:0;color:#15803d;font-size:14px;font-weight:600;">✅ Peminjaman berhasil diproses.</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:32px 40px;">
                                <p style="margin:0 0 8px;color:#374151;font-size:15px;">Halo, <strong>{$loan->Fullname}</strong> ({$loan->MemberNo})</p>
                                <p style="margin:0 0 24px;color:#6b7280;font-size:14px;line-height:1.6;">Berikut struk peminjaman Anda.</p>
                                <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;margin-bottom:24px;">
                                    <tr><td style="background:#1e40af;padding:12px 20px;"><p style="margin:0;color:#ffffff;font-size:13px;font-weight:600;">📋 Informasi Peminjaman</p></td></tr>
                                    <tr><td style="padding:20px;">
                                        <table width="100%" cellpadding="4" cellspacing="0">
                                            <tr><td style="color:#6b7280;font-size:13px;width:140px;">ID Peminjaman</td><td style="color:#374151;font-size:13px;font-weight:600;">: #{$loan->ID}</td></tr>
                                            <tr><td style="color:#6b7280;font-size:13px;">Tanggal Pinjam</td><td style="color:#374151;font-size:13px;font-weight:600;">: {$loanDate}</td></tr>
                                            <tr><td style="color:#6b7280;font-size:13px;">Nomor Anggota</td><td style="color:#374151;font-size:13px;font-weight:600;">: {$loan->MemberNo}</td></tr>
                                            <tr><td style="color:#6b7280;font-size:13px;">Jumlah Buku</td><td style="color:#374151;font-size:13px;font-weight:600;">: {$totalBooks} buku</td></tr>
                                            <tr><td style="color:#6b7280;font-size:13px;">Tanggal Kembali</td><td style="color:#b91c1c;font-size:13px;font-weight:700;">: {$firstDue}</td></tr>
                                            {$gcalRow}
                                        </table>
                                    </td></tr>
                                </table>
                                <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;margin-bottom:24px;">
                                    <tr style="background:#1e40af;">
                                        <th style="padding:10px 16px;color:#fff;font-size:12px;text-align:left;font-weight:600;">Judul Buku</th>
                                        <th style="padding:10px 16px;color:#fff;font-size:12px;text-align:center;font-weight:600;">No. Panggil</th>
                                        <th style="padding:10px 16px;color:#fff;font-size:12px;text-align:center;font-weight:600;">Tgl Kembali</th>
                                    </tr>
                                    {$bookRows}
                                </table>
                                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:8px;">
                                    <tr>
                                        <td align="center">
                                            <a href="{$loginUrl}" style="display:inline-block;background:#1B3878;color:#ffffff;text-decoration:none;font-size:14px;font-weight:600;padding:12px 32px;border-radius:8px;">🔐 Masuk &amp; Lihat Histori Akun</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td align="center" style="padding-top:6px;">
                                            <span style="color:#9ca3af;font-size:12px;">Masuk ke dashboard anggota untuk melihat riwayat peminjaman Anda.</span>
                                        </td>
                                    </tr>
                                </table>
                                <p style="margin:0;color:#6b7280;font-size:13px;line-height:1.7;">Harap kembalikan buku sebelum tanggal jatuh tempo untuk menghindari denda.</p>
                            </td>
                        </tr>
                        <tr>
                            <td style="background:#f8fafc;border-top:1px solid #e5e7eb;padding:20px 40px;text-align:center;">
                                <p style="margin:0;color:#9ca3af;font-size:12px;">Email ini dikirim otomatis oleh sistem {$appName}. Harap tidak membalas email ini.</p>
                            </td>
                        </tr>
                    </table>
                </td></tr>
            </table>
        </body>
        </html>
        HTML;
    }

    /**
     * Kirim email pengingat kustom (dari pratinjau mobile petugas via SMTP).
     *
     * @param string $toEmail
     * @param string $subject
     * @param string $message
     * @param int    $loanItemId
     * @return array ['success' => bool, 'message' => string]
     */
    public function sendCustomReminder(string $toEmail, string $subject, string $message, int $loanItemId = 0): array
    {
        if ($this->isInternalEmail($toEmail)) {
            return ['success' => false, 'message' => 'Email internal/tidak valid, notifikasi dinonaktifkan.'];
        }
        if (empty($toEmail) || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Alamat email anggota tidak valid.'];
        }

        $this->email->initialize($this->smtpConfig);
        $this->email->clear();
        $this->email->setFrom($this->fromEmail, $this->fromName);
        $this->email->setTo($toEmail);
        $this->email->setSubject($subject ?: 'Pengingat Pengembalian Buku');

        $appName = $this->fromName;
        try {
            $settingName = $this->settingModel->where('Name', 'NamaPerpustakaan')->first();
            if ($settingName && !empty($settingName->Value)) {
                $appName = $settingName->Value;
            }
        } catch (\Throwable $e) {}

        $messageHtml = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
        $body = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9;padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.06);border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background:linear-gradient(135deg,#0f2356,#1B3878);padding:26px 36px;text-align:center;">
                            <h1 style="margin:0;color:#ffffff;font-size:20px;font-weight:700;">{$appName}</h1>
                            <p style="margin:6px 0 0;color:#bfdbfe;font-size:12.5px;">Layanan Sirkulasi &amp; Pengembalian Koleksi</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px 36px;color:#1e293b;font-size:14.5px;line-height:1.7;">
                            {$messageHtml}
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f8fafc;border-top:1px solid #f1f5f9;padding:16px 36px;text-align:center;">
                            <p style="margin:0;color:#94a3b8;font-size:12px;">Email ini dikirim otomatis oleh {$appName}.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
        $this->email->setMessage($body);

        try {
            $sent = $this->email->send();
            if ($sent) {
                log_message('info', '[EmailNotif] Custom reminder sent to: ' . $toEmail);
                return ['success' => true, 'message' => 'Email berhasil dikirim ke ' . $toEmail];
            }

            $debug = $this->email->printDebugger(['headers']);
            log_message('error', '[EmailNotif] Failed sending custom reminder to ' . $toEmail . ': ' . $debug);
            return ['success' => false, 'message' => 'Gagal mengirim email: Cek log koneksi SMTP server.'];
        } catch (\Throwable $e) {
            log_message('error', '[EmailNotif] Exception in sendCustomReminder: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
