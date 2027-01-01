<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    /**
     * @var string
     */
    public $fromEmail;

    /**
     * @var string
     */
    public $fromName;

    /**
     * @var string
     */
    public $recipients;

    /**
     * The "user agent"
     *
     * @var string
     */
    public $userAgent = 'CodeIgniter';

    /**
     * The mail sending protocol: mail, sendmail, smtp
     *
     * @var string
     */
    public $protocol = 'mail';

    /**
     * The server path to Sendmail.
     *
     * @var string
     */
    public $mailPath = '/usr/sbin/sendmail';

    /**
     * SMTP Server Address
     *
     * @var string
     */
    public $SMTPHost;

    /**
     * SMTP Username
     *
     * @var string
     */
    public $SMTPUser;

    /**
     * SMTP Password
     *
     * @var string
     */
    public $SMTPPass;

    /**
     * SMTP Port
     *
     * @var int
     */
    public $SMTPPort = 25;

    /**
     * SMTP Timeout (in seconds)
     *
     * @var int
     */
    public $SMTPTimeout = 5;

    /**
     * Enable persistent SMTP connections
     *
     * @var bool
     */
    public $SMTPKeepAlive = false;

    /**
     * SMTP Encryption. Either tls or ssl
     *
     * @var string
     */
    public $SMTPCrypto = 'tls';

    /**
     * Enable word-wrap
     *
     * @var bool
     */
    public $wordWrap = true;

    /**
     * Character count to wrap at
     *
     * @var int
     */
    public $wrapChars = 76;

    /**
     * Type of mail, either 'text' or 'html'
     *
     * @var string
     */
    public $mailType = 'text';

    /**
     * Character set (utf-8, iso-8859-1, etc.)
     *
     * @var string
     */
    public $charset = 'UTF-8';

    /**
     * Whether to validate the email address
     *
     * @var bool
     */
    public $validate = false;

    /**
     * Email Priority. 1 = highest. 5 = lowest. 3 = normal
     *
     * @var int
     */
    public $priority = 3;

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     *
     * @var string
     */
    public $CRLF = "\r\n";

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     *
     * @var string
     */
    public $newline = "\r\n";

    /**
     * Enable BCC Batch Mode.
     *
     * @var bool
     */
    public $BCCBatchMode = false;

    /**
     * Number of emails in each BCC batch
     *
     * @var int
     */
    public $BCCBatchSize = 200;

    /**
     * Enable notify message from server
     *
     * @var bool
     */
    public $DSN = false;

    public function __construct()
    {
        parent::__construct();
        try {
            $db = \Config\Database::connect();
            $rows = $db->table('settingparameters')
                ->select('Name, Value')
                ->whereIn('Name', ['SmtpHost', 'SmtpUser', 'SmtpPass', 'SmtpPort', 'SmtpCrypto', 'EmailFrom', 'EmailFromName', 'NamaPerpustakaan'])
                ->get()
                ->getResultArray();
            $map = [];
            foreach ($rows as $r) {
                $map[$r['Name']] = trim((string) ($r['Value'] ?? ''));
            }
            if (!empty($map['SmtpUser'])) {
                $this->protocol   = 'smtp';
                $this->SMTPUser   = $map['SmtpUser'];
                $this->SMTPHost   = !empty($map['SmtpHost']) ? $map['SmtpHost'] : ($this->SMTPHost ?: 'smtp.gmail.com');
                $this->SMTPPort   = !empty($map['SmtpPort']) ? (int) $map['SmtpPort'] : ((int) $this->SMTPPort ?: 587);
                $this->SMTPCrypto = isset($map['SmtpCrypto']) && $map['SmtpCrypto'] !== '' ? $map['SmtpCrypto'] : ($this->SMTPCrypto ?: 'tls');
                $this->fromEmail  = !empty($map['EmailFrom']) ? $map['EmailFrom'] : $map['SmtpUser'];
            }
            if (!empty($map['SmtpPass'])) {
                $this->SMTPPass = $map['SmtpPass'];
            }
            if (!empty($map['EmailFromName'])) {
                $this->fromName = $map['EmailFromName'];
            } elseif (!empty($map['NamaPerpustakaan']) && empty($this->fromName)) {
                $this->fromName = $map['NamaPerpustakaan'];
            }
        } catch (\Throwable $e) {
            // ignore DB errors during early boot
        }
    }
}
