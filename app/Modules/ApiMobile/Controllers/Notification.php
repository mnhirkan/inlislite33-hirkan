<?php

namespace ApiMobile\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class Notification extends ResourceController
{
    use ResponseTrait;

    private $dbData;

    public function __construct()
    {
        $this->dbData = db_connect('data');
        $this->ensureSchema();
    }

    private function ensureSchema()
    {
        $this->dbData->query(
            "CREATE TABLE IF NOT EXISTS staff_notifications (
                ID INT AUTO_INCREMENT PRIMARY KEY,
                type VARCHAR(30) NOT NULL DEFAULT 'info',
                title VARCHAR(255) NOT NULL,
                message TEXT NULL,
                action VARCHAR(50) NULL,
                is_read TINYINT NOT NULL DEFAULT 0,
                CreateDate DATETIME NULL,
                active TINYINT NOT NULL DEFAULT 1,
                KEY idx_staff_notif_read (is_read, active)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    // GET api/mobile/notifications?limit=50
    public function index()
    {
        $limit = (int) ($this->request->getGet('limit') ?: 50);
        if ($limit < 1 || $limit > 200) {
            $limit = 50;
        }

        $rows = $this->dbData->table('staff_notifications')
            ->where('active', 1)
            ->orderBy('ID', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();

        foreach ($rows as &$r) {
            $r['id'] = (int) $r['ID'];
            $r['is_read'] = (int) $r['is_read'];
            unset($r['ID']);
        }

        $unread = (int) $this->dbData->table('staff_notifications')
            ->where('active', 1)->where('is_read', 0)->countAllResults();

        return $this->respond([
            'status' => true,
            'data'   => [
                'items'        => $rows,
                'unread_count' => $unread,
            ],
        ]);
    }

    // POST api/mobile/notifications/read-all
    public function readAll()
    {
        $this->dbData->table('staff_notifications')
            ->where('active', 1)->where('is_read', 0)
            ->update(['is_read' => 1]);
        return $this->respond([
            'status'  => true,
            'message' => 'Semua notifikasi ditandai sudah dibaca.',
        ]);
    }

    // POST api/mobile/notifications/(:num)/read
    public function read($id = null)
    {
        $row = $this->dbData->table('staff_notifications')
            ->where('ID', (int) $id)->where('active', 1)->get()->getRowArray();
        if (!$row) {
            return $this->failNotFound('Notifikasi tidak ditemukan.');
        }
        $this->dbData->table('staff_notifications')->where('ID', (int) $id)
            ->update(['is_read' => 1]);
        return $this->respond(['status' => true]);
    }

    /// Dipanggil helper (booking/opname) untuk mencatat notifikasi petugas.
    public static function push($db, $type, $title, $message = '', $action = '')
    {
        try {
            // Panggilan statis tidak melewati constructor — pastikan tabel ada.
            $db->query(
                "CREATE TABLE IF NOT EXISTS staff_notifications (
                    ID INT AUTO_INCREMENT PRIMARY KEY,
                    type VARCHAR(30) NOT NULL DEFAULT 'info',
                    title VARCHAR(255) NOT NULL,
                    message TEXT NULL,
                    action VARCHAR(50) NULL,
                    is_read TINYINT NOT NULL DEFAULT 0,
                    CreateDate DATETIME NULL,
                    active TINYINT NOT NULL DEFAULT 1,
                    KEY idx_staff_notif_read (is_read, active)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
            $db->table('staff_notifications')->insert([
                'type'       => mb_substr((string) $type, 0, 30),
                'title'      => mb_substr((string) $title, 0, 255),
                'message'    => (string) $message,
                'action'     => (string) $action,
                'is_read'    => 0,
                'CreateDate' => date('Y-m-d H:i:s'),
                'active'     => 1,
            ]);
        } catch (\Throwable $e) {
        }
    }
}
