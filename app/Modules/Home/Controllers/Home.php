<?php

namespace Home\Controllers;

use \CodeIgniter\Files\File;
use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Home extends \Base\Controllers\BaseController
{
    public $auth;
    public $authorize;
    public $katalogModel;
    public $visitorModel;
    public $eksemplarModel;
    public $beritaModel;
    public $settingModel;
    public $db;
    public $bannerModel;

    function __construct()
    {
        $this->visitorModel = new \Opac\Models\VisitorModel();
        $this->bannerModel = new \Banner\Models\BannerModel();
        $this->katalogModel = new \Katalog\Models\KatalogModel();
        $this->eksemplarModel = new \Eksemplar\Models\EksemplarModel();
        $this->settingModel = new \PenomoranKoleksi\Models\PenomoranKoleksiModel();
        $this->beritaModel = new \Berita\Models\BeritaModel();
        $this->db = \Config\Database::connect('data');
        helper('reference');
    }

    public function index()
    {
        $this->data['title'] = 'Beranda - Perpustakaan Digital';

        $useCache = env('is_home_cache') == 1;
        $cacheKey = 'home_index_data';

        if ($useCache && $cached = cache($cacheKey)) {
            $this->data = array_merge($this->data, $cached);
        } else {
            $pageData = [
                'featured_books' => $this->getFeaturedBooks(),
                'most_borrowed'  => $this->getMostBorrowed(),
                'statistics'     => $this->getLibraryStatistics(),
                'news'           => $this->getNews(),
                'banners'        => $this->getBannersData(),
                'modules'        => $this->getLibraryModules(),
            ];

            if ($useCache) {
                cache()->save($cacheKey, $pageData, 300);
            }

            $this->data = array_merge($this->data, $pageData);
        }

        return view('Home\Views\index', $this->data);
    }

    /**
     * Get featured books from catalog
     */
    private function getFeaturedBooks()
    {
        try {
            return $this->db->table('catalogs')
                ->orderBy('CreateDate', 'DESC')
                ->limit(8)
                ->get()
                ->getResult();
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get library statistics
     */
    private function getLibraryStatistics()
    {
        try {
            $totalBooks = $this->eksemplarModel->countAllResults();

            // You can add more statistics from other tables
            return [
                'total_books' => $totalBooks,
                'total_members' => $this->getTotalMembers(),
                'books_borrowed' => $this->getBorrowedBooks(),
                'visitors_today' => $this->getTodayVisitors()
            ];
        } catch (\Exception $e) {
            return [
                'total_books' => 0,
                'total_members' => 0,
                'books_borrowed' => 0,
                'visitors_today' => 0
            ];
        }
    }

    /**
     * Get total members (if members table exists)
     */
    private function getTotalMembers()
    {
        try {
            if ($this->db->tableExists('members')) {
                return $this->db->table('members')->countAllResults();
            }
            return 1250; // Dummy data
        } catch (\Exception $e) {
            return 1250; // Dummy data
        }
    }

    /**
     * Get borrowed books count
     */
    private function getBorrowedBooks()
    {
        try {
            if ($this->db->tableExists('collectionloanitems')) {
                return $this->db->table('collectionloanitems')
                    ->where('LoanStatus', 'Loan')
                    ->countAllResults();
            }
            return 0; // Dummy data
        } catch (\Exception $e) {
            return 0; // Dummy data
        }
    }

    /**
     * Get today's visitors count
     */
    private function getTodayVisitors()
    {
        try {
        $today = date('Y-m-d');
        $builderAnggota = $this->db->table('memberguesses');
        $builderAnggota->where('DATE(CreateDate)', $today);
		 $totalAnggota = $builderAnggota->countAllResults();
		$builderRombongan = $this->db->table('groupguesses');
        $builderRombongan->selectSum('CountPersonel', 'total_personel');
        $builderRombongan->where('DATE(CreateDate)', $today);
		$resultRombongan = $builderRombongan->get()->getRow();
        $totalRombongan = (int)($resultRombongan->total_personel ?? 0);
		$totalKunjungan = $totalAnggota + $totalRombongan;
            return $totalKunjungan;
        } catch (\Exception $e) {
            return 23; // Dummy data
        }
    }

    /**
     * Get news/announcements (dummy data)
     */
  private function getNews()
{
    try {
        return $this->beritaModel
            ->asArray()
            ->select('t_berita.*, users.username')         
            ->join('users', 'users.id = t_berita.created_by', 'left')          
            ->where('t_berita.active', 1)
            ->orderBy('t_berita.created_at', 'DESC')
            ->findAll(4);
            
    } catch (\Exception $e) {
        return []; 
    }
}

    /**
     * Get banner data (dummy data)
     */


    private function getBannersData()
    {
        try {
            return $this->bannerModel->where('active', 1)->where('category', 'Beranda')->orderBy('sort', 'ASC')->findAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get library modules
     */
    private function getLibraryModules()
    {
        return [
            [
                'name' => 'OPAC',
                'description' => 'Cari dan jelajahi koleksi perpustakaan',
                'icon' => 'fas fa-search',
                'img' => base_url('assets/img/opac1.png'),
                'link' => base_url('opac'),
                'color' => 'primary'
            ],
            [
                'name' => 'Buku Tamu',
                'description' => 'Registrasi kunjungan perpustakaan',
                'img' => base_url('assets/img/bukutamu.png'),
                'icon' => 'fas fa-book-open',
                'link' => base_url('buku-tamu'),
                'color' => 'success'
            ],
            [
                'name' => 'Baca di Tempat',
                'description' => 'Layanan membaca di perpustakaan',
                'img' => base_url('assets/img/bacaditempat.png'),
                'icon' => 'fas fa-chair',
                'link' => base_url('baca-ditempat'),
                'color' => 'info'
            ],
            ...(env('Is_keanggotaan_online') == 1 ? [[
                'name' => 'Keanggotaan Online',
                'description' => 'Daftar menjadi anggota perpustakaan',
                'img' => base_url('assets/img/anggota.png'),
                'icon' => 'fas fa-user-plus',
                'link' => base_url('home/pendaftaran_online'),
                'color' => 'warning'
            ]] : []),
            [
                'name' => 'Peminjaman Mandiri',
                'description' => 'Pinjam buku secara mandiri',
                'img' => base_url('assets/img/peminjaman.png'),
                'icon' => 'fas fa-hand-holding-heart',
                'link' => base_url('peminjaman-mandiri'),
                'color' => 'danger'
            ],
            [
                'name' => 'Pengembalian Mandiri',
                'description' => 'Kembalikan buku secara mandiri',
                'img' => base_url('assets/img/pengembalian.png'),
                'icon' => 'fas fa-undo',
                'link' => base_url('pengembalian-mandiri'),
                'color' => 'secondary'
            ]
        ];
    }

    /**
     * Search books (for AJAX)
     */
    public function searchBooks()
    {
        $keyword = $this->request->getGet('q');

        if (!$keyword) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Keyword tidak boleh kosong'
            ]);
        }

        try {
            $books = $this->katalogModel
                ->select('ID, Title, Author, Publisher, ControlNumber')
                ->groupStart()
                ->like('Title', $keyword)
                ->orLike('Author', $keyword)
                ->orLike('Publisher', $keyword)
                ->groupEnd()
                ->limit(10)
                ->findAll();

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $books
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mencari buku'
            ]);
        }
    }

    public function pendaftaran_online()
    {
        if (env('Is_keanggotaan_online') != 1) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $this->data['title'] = 'Pendaftaran Online';
        return view('Home\Views\pendaftaran-online', $this->data);
    }

    public function web_visitor_hit()
    {
        try {
            $ip = $this->request->getIPAddress();
            if (empty($ip) || $ip == '0.0.0.0' || $ip == '::1') {
                return $this->response->setJSON(['status' => 'ok']);
            }

            $recent = $this->db->table('c_visitors')
                ->where('ip_address', $ip)
                ->where('timestamp >', date('Y-m-d H:i:s', time() - 60))
                ->countAllResults();
            if ($recent > 0) {
                return $this->response->setJSON(['status' => 'ok']);
            }

            $geo = ['city' => null, 'country' => null, 'region' => null, 'lat' => null, 'lon' => null, 'isp' => null];
            $private = preg_match('/^(127\.|10\.|192\.168\.|172\.(1[6-9]|2[0-9]|3[0-1])\.)/', $ip);
            if (!$private) {
                $json = @file_get_contents('http://ip-api.com/json/' . $ip . '?fields=status,city,country,regionName,lat,lon,isp', false, stream_context_create([
                    'http' => ['timeout' => 1.5, 'ignore_errors' => true]
                ]));
                if ($json) {
                    $d = json_decode($json, true);
                    if (is_array($d) && ($d['status'] ?? '') == 'success') {
                        $geo = [
                            'city' => $d['city'] ?? null,
                            'country' => $d['country'] ?? null,
                            'region' => $d['regionName'] ?? null,
                            'lat' => $d['lat'] ?? null,
                            'lon' => $d['lon'] ?? null,
                            'isp' => $d['isp'] ?? null,
                        ];
                    }
                }
            }

            $now = date('Y-m-d H:i:s');
            $this->db->table('c_visitors')->insert([
                'slug' => date('Y-m-d'),
                'ip_address' => $ip,
                'ip_country' => $geo['country'] ?? null,
                'ip_regionName' => $geo['region'] ?? null,
                'ip_city' => $geo['city'] ?? null,
                'ip_lat' => $geo['lat'] !== null ? (string) $geo['lat'] : null,
                'ip_lon' => $geo['lon'] !== null ? (string) $geo['lon'] : null,
                'ip_isp' => $geo['isp'] ?? null,
                'timestamp' => $now,
                'hits' => 1,
                'active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            return $this->response->setJSON(['status' => 'ok']);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error']);
        }
    }

    /**
     * Get most borrowed books (read-only aggregate, no writes)
     */
    private function getMostBorrowed()
    {
        try {
            $top = $this->db->table('collectionloanitems as cli')
                ->select('col.Catalog_id AS cat_id, COUNT(*) AS jml', false)
                ->join('collections as col', 'col.ID = cli.Collection_id')
                ->groupBy('col.Catalog_id')
                ->orderBy('jml', 'DESC')
                ->limit(8)
                ->get()
                ->getResultArray();

            if (empty($top)) {
                return [];
            }

            $ids    = array_column($top, 'cat_id');
            $counts = array_column($top, 'jml', 'cat_id');

            $books = $this->db->table('catalogs')
                ->select('ID, Title, Author, Publisher, CoverURL')
                ->whereIn('ID', $ids)
                ->get()
                ->getResultArray();

            if (empty($books)) {
                return [];
            }

            $availRows = $this->db->table('collections')
                ->select('Catalog_id, COUNT(*) AS total, SUM(CASE WHEN Status_id = 1 THEN 1 ELSE 0 END) AS avail', false)
                ->whereIn('Catalog_id', $ids)
                ->groupBy('Catalog_id')
                ->get()
                ->getResultArray();

            $availMap = [];
            foreach ($availRows as $a) {
                $availMap[$a['Catalog_id']] = [
                    'total' => (int) $a['total'],
                    'avail' => (int) $a['avail'],
                ];
            }

            $out = [];
            foreach ($books as $b) {
                $id = $b['ID'];
                $out[] = [
                    'book'         => $b,
                    'borrow_count' => (int) ($counts[$id] ?? 0),
                    'total_item'   => $availMap[$id]['total'] ?? 0,
                    'avail_item'   => $availMap[$id]['avail'] ?? 0,
                ];
            }

            usort($out, static fn($a, $b) => $b['borrow_count'] <=> $a['borrow_count']);

            return array_slice($out, 0, 8);
        } catch (\Throwable $e) {
            return [];
        }
    }
}