<?php 
namespace LaporanAI\Controllers;

use \CodeIgniter\Files\File;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Dompdf\Dompdf;
use Dompdf\Options;

class LaporanAI extends \Base\Controllers\BaseController 
{
    public $auth;
    public $authorize;
    public $anggotaModel;
    private string $geminiApiKey;
    private string $geminiModel;
    protected $db;

    public function __construct()
    {
        $this->db = db_connect();

        $dbKey = $this->db->table('settingparameters')->where('Name', 'GeminiApiKey')->get()->getRow('Value') ?? '';
        $this->geminiApiKey = !empty($dbKey) ? trim($dbKey) : (string) env('GEMINI_API_KEY');

        $dbModel = $this->db->table('settingparameters')->where('Name', 'GeminiModel')->get()->getRow('Value') ?? '';
        $model = !empty($dbModel) ? trim($dbModel) : (string) env('GEMINI_MODEL', 'gemini-3.5-flash-lite');
        if (empty($model) || in_array($model, ['gemini-2.0-flash', 'gemini-1.5-flash', 'gemini-1.5-pro', 'gemini-2.5-flash'], true)) {
            $model = 'gemini-3.5-flash-lite';
        }
        $this->geminiModel = $model;
        
        // Handle MySQL ONLY_FULL_GROUP_BY mode
        $this->configureMySQLMode();
    }

    /**
     * Configure MySQL mode to handle ONLY_FULL_GROUP_BY
     */
    private function configureMySQLMode()
    {
        try {
            $result = $this->db->query("SELECT @@sql_mode as sql_mode");
            $currentMode = $result->getRowArray()['sql_mode'] ?? '';
            
            $newMode = str_replace('ONLY_FULL_GROUP_BY,', '', $currentMode);
            $newMode = str_replace(',ONLY_FULL_GROUP_BY', '', $newMode);
            $newMode = str_replace('ONLY_FULL_GROUP_BY', '', $newMode);
            
            $this->db->query("SET sql_mode = '{$newMode}'");
        } catch (\Throwable $e) {
            log_message('warning', 'Could not modify SQL mode: ' . $e->getMessage());
        }
    }

    protected function getLogoFilePath(): string
    {
        $logo = $this->db->table('settingparameters')->where('Name', 'Logo')->get()->getRow('Value') ?? '';
        if (!$logo) {
            $logo = $this->db->table('settingparameters')->where('Name', 'LogoKop')->get()->getRow('Value') ?? '';
        }
        if (!$logo) {
            return '';
        }
        $candidates = [
            ROOTPATH . 'public/uploads/branch/' . $logo,
            FCPATH . 'uploads/branch/' . $logo,
            ROOTPATH . 'uploads/branch/' . $logo,
        ];
        foreach ($candidates as $logoPath) {
            if (is_file($logoPath)) {
                return $logoPath;
            }
        }
        return '';
    }

    protected function getLogoBase64(): string
    {
        $logoPath = $this->getLogoFilePath();
        if ($logoPath && is_file($logoPath)) {
            $ext  = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
            $mime = in_array($ext, ['jpg', 'jpeg']) ? 'image/jpeg' : 'image/' . ($ext ?: 'png');
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }
        return '';
    }

    public function index()
    {
        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';

        $data = [
            'title'              => 'Laporan Cerdas AI - Smart Assistant',
            'namaPerpustakaan'   => $namaPerpustakaan,
            'lokasiPerpustakaan' => $lokasiPerpustakaan,
            'logoBase64'         => $this->getLogoBase64(),
            'hasApiKey'          => !empty($this->geminiApiKey),
            'modelName'          => $this->geminiModel,
        ];

        return view('LaporanAI\Views\index', $data);
    }

    /**
     * Get all database tables
     */
    public function getTables()
    {
        try {
            $query = $this->db->query("SHOW TABLES");
            $tables = [];
            
            foreach ($query->getResultArray() as $row) {
                $tableName = array_values($row)[0];
                
                try {
                    $countQuery = $this->db->query("SELECT COUNT(*) as row_count FROM `{$tableName}`");
                    $rowCount = (int) ($countQuery->getRowArray()['row_count'] ?? 0);
                    
                    $sizeQuery = $this->db->query("SELECT 
                        ROUND(((DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024), 2) AS size_mb
                        FROM information_schema.tables 
                        WHERE table_schema = DATABASE() 
                        AND table_name = ?", [$tableName]);
                    
                    $sizeInfo = $sizeQuery->getRowArray();
                    $sizeMb = (float) ($sizeInfo['size_mb'] ?? 0);
                } catch (\Throwable $e) {
                    $rowCount = 0;
                    $sizeMb = 0;
                }
                
                $tables[] = [
                    'name'      => $tableName,
                    'row_count' => $rowCount,
                    'size_mb'   => $sizeMb
                ];
            }
            
            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $tables
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get table structure
     */
    public function getTableStructure($tableName)
    {
        try {
            if (!preg_match('/^[A-Za-z0-9_]+$/', (string) $tableName)) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Nama tabel tidak valid.'
                ]);
            }

            $query = $this->db->query("DESCRIBE `{$tableName}`");
            $structure = $query->getResultArray();
            
            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $structure
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get table data with pagination
     */
    public function getTableData($tableName)
    {
        try {
            if (!preg_match('/^[A-Za-z0-9_]+$/', (string) $tableName)) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Nama tabel tidak valid.'
                ]);
            }

            $page = max(1, (int) ($this->request->getGet('page') ?? 1));
            $limit = (int) ($this->request->getGet('limit') ?? 50);
            if ($limit < 1 || $limit > 200) {
                $limit = 50;
            }
            $offset = ($page - 1) * $limit;
            
            $countQuery = $this->db->query("SELECT COUNT(*) as total FROM `{$tableName}`");
            $total = (int) ($countQuery->getRowArray()['total'] ?? 0);
            
            $dataQuery = $this->db->query("SELECT * FROM `{$tableName}` LIMIT {$limit} OFFSET {$offset}");
            $rawRows = $dataQuery->getResultArray();
            
            $data = [];
            foreach ($rawRows as $r) {
                $item = [];
                foreach ($r as $k => $v) {
                    $item[$k] = $v !== null ? mb_convert_encoding((string) $v, 'UTF-8', 'UTF-8') : null;
                }
                $data[] = $item;
            }

            return $this->response->setJSON([
                'status'     => 'success',
                'data'       => $data,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages'  => ceil($total / $limit),
                    'total_rows'   => $total,
                    'limit'        => $limit
                ]
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Execute custom SQL query
     */
    public function executeQuery()
    {
        try {
            $json = $this->request->getJSON();
            $sql = $json->sql ?? $this->request->getPost('sql') ?? '';
            
            if (empty(trim((string) $sql))) {
                throw new \Exception('Kueri SQL tidak boleh kosong.');
            }
            
            $sql = trim((string) $sql);
            if (!preg_match('/^SELECT\s+/i', $sql)) {
                throw new \Exception('Keamanan: Hanya perintah SELECT yang diperbolehkan.');
            }
            
            // Limit to max 500 rows if no limit clause
            if (!preg_match('/\bLIMIT\b/i', $sql)) {
                $sql .= ' LIMIT 500';
            }

            $query = $this->db->query($sql);
            $rawRows = $query->getResultArray();
            
            $data = [];
            foreach ($rawRows as $r) {
                $item = [];
                foreach ($r as $k => $v) {
                    $item[$k] = $v !== null ? mb_convert_encoding((string) $v, 'UTF-8', 'UTF-8') : '-';
                }
                $data[] = $item;
            }

            return $this->response->setJSON([
                'status'        => 'success',
                'data'          => $data,
                'affected_rows' => count($data),
                'columns'       => !empty($data) ? array_keys($data[0]) : [],
                'executed_sql'  => $sql
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Convert natural language to SQL using Gemini AI
     */
    public function naturalToSQL()
    {
        try {
            if (empty($this->geminiApiKey)) {
                throw new \Exception('GEMINI_API_KEY belum dikonfigurasi di file .env server.');
            }

            $json = $this->request->getJSON();
            $naturalQuery = $json->query ?? $this->request->getPost('query') ?? '';
            
            if (empty(trim((string) $naturalQuery))) {
                throw new \Exception('Pertanyaan bahasa alami tidak boleh kosong.');
            }
            
            $schema = $this->getDatabaseSchema();
            $prompt = $this->buildPrompt($naturalQuery, $schema);
            $sqlQuery = $this->callGeminiAPI($prompt);
            
            return $this->response->setJSON([
                'status'         => 'success',
                'sql'            => $sqlQuery,
                'original_query' => $naturalQuery
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get database schema for AI context
     */
    private function getDatabaseSchema()
    {
        $schema = [];
        
        try {
            $importantTables = [
                'catalogs', 'collections', 'worksheets', 'locations', 'location_library', 
                'collectionmedias', 'collectioncategorys', 'collectionrules',
                'members', 'jenis_anggota', 'jenis_kelamin', 'master_pekerjaan', 'master_pendidikan',
                'collectionloanitems', 'collectionloans', 'pelanggaran', 'pelanggarans',
                'memberguesses', 'groupguesses', 'tujuan_kunjungan', 'bacaditempat',
                'settingparameters', 'users'
            ];

            foreach ($importantTables as $tableName) {
                try {
                    $columnsQuery = $this->db->query("SHOW COLUMNS FROM `{$tableName}`");
                    $columns = $columnsQuery->getResultArray();
                    
                    $schema[$tableName] = [];
                    foreach ($columns as $column) {
                        $schema[$tableName][] = [
                            'name' => $column['Field'],
                            'type' => $column['Type'],
                            'key'  => $column['Key']
                        ];
                    }
                } catch (\Throwable $e) {
                    continue;
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error getting database schema: ' . $e->getMessage());
        }
        
        return $schema;
    }

    /**
     * Build prompt for Gemini AI
     */
    private function buildPrompt($naturalQuery, $schema)
    {
        $schemaText = "INLISLite v3.3 MySQL Database Schema:\n";
        foreach ($schema as $tableName => $columns) {
            $schemaText .= "\nTable: `{$tableName}`\n";
            foreach ($columns as $column) {
                $schemaText .= "  - `{$column['name']}` ({$column['type']})";
                if ($column['key'] === 'PRI') $schemaText .= " [PRIMARY KEY]";
                $schemaText .= "\n";
            }
        }
        
        $prompt = "You are a senior SQL database expert specializing in the INLISLite v3.3 library automation system (MySQL).
Convert the following natural language request into a valid, optimized MySQL SELECT query based on the schema below.

{$schemaText}

User Request: \"{$naturalQuery}\"

CRITICAL RULES:
1. ONLY produce a SELECT statement. Never produce INSERT, UPDATE, DELETE, ALTER, DROP, or administrative queries.
2. Important relational joins in INLISLite v3.3:
   - catalogs cat JOIN collections col ON col.Catalog_id = cat.ID
   - collectionloanitems cli JOIN collections col ON cli.Collection_id = col.ID JOIN catalogs cat ON col.Catalog_id = cat.ID
   - collectionloanitems cli JOIN members m ON cli.Member_id = m.ID
   - memberguesses mg (visitors/buku tamu) LEFT JOIN members m ON m.MemberNo = mg.NoAnggota
   - bacaditempat b (reading on spot) JOIN collections col ON b.Collection_id = col.ID JOIN catalogs cat ON col.Catalog_id = cat.ID
   - members m LEFT JOIN jenis_kelamin jk ON m.Sex_id = jk.ID
   - members m LEFT JOIN jenis_anggota ja ON m.JenisAnggota_id = ja.id
   - members m LEFT JOIN master_pekerjaan mp ON m.Job_id = mp.id
   - members m LEFT JOIN master_pendidikan md ON m.EducationLevel_id = md.id
3. Column Aliases: Use descriptive Indonesian column aliases in quotes (e.g. cat.Title AS 'Judul Buku', cat.Author AS 'Pengarang', m.Fullname AS 'Nama Anggota', COUNT(*) AS 'Jumlah').
4. Do NOT use soft delete filter `deleted_at IS NULL` because INLISLite v3.3 legacy tables do not use soft deletes.
5. If the user asks for a top ranking or unspecified limit, append `LIMIT 50` or `LIMIT 100` to prevent memory issues.
6. Output format: Return ONLY the raw SQL query. Do NOT wrap in markdown fences (```sql ... ```), do NOT add explanatory text or comments.

SQL Query:";

        return $prompt;
    }

    /**
     * Call Gemini AI API with automatic multi-model fallback cascade
     */
    private function callGeminiAPI($prompt)
    {
        $candidateModels = array_values(array_unique([
            'gemini-3.5-flash-lite',
            $this->geminiModel,
            'gemini-3.5-flash',
            'gemini-3.8-flash',
            'gemini-flash-latest'
        ]));

        $lastError = '';

        foreach ($candidateModels as $model) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $this->geminiApiKey;
            
            $data = [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature'     => 0.1,
                    'maxOutputTokens' => 1024,
                ]
            ];
            
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 8);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            
            if ($curlError) {
                $lastError = "Koneksi ke Gemini API ({$model}) gagal: " . $curlError;
                continue;
            }
            
            if ($httpCode === 200) {
                $responseData = json_decode($response, true);
                if (isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
                    $sqlQuery = trim($responseData['candidates'][0]['content']['parts'][0]['text']);
                    $sqlQuery = preg_replace('/^```sql\s*\n?/i', '', $sqlQuery);
                    $sqlQuery = preg_replace('/^```\s*\n?/', '', $sqlQuery);
                    $sqlQuery = preg_replace('/\n?```$/', '', $sqlQuery);
                    return trim($sqlQuery);
                }
            } else {
                $errBody = json_decode($response, true);
                $lastError = $errBody['error']['message'] ?? "HTTP error {$httpCode} on model {$model}";
                // In case of 503 high demand or 404 deprecated, cascade to next candidate model
                continue;
            }
        }
        
        throw new \Exception('Gemini API Error: ' . $lastError);
    }

    /**
     * Export query results to Excel
     */
    public function exportToExcel()
    {
        try {
            $json = $this->request->getJSON();
            $sql = $json->sql ?? $this->request->getPost('sql') ?? '';
            $reportTitle = $this->request->getPost('report_title') ?: 'LAPORAN CERDAS AI';
            $showKop = $this->request->getPost('kop') === '1';

            if (empty(trim((string) $sql))) {
                throw new \Exception('Kueri SQL tidak boleh kosong.');
            }

            $sql = trim((string) $sql);
            if (!preg_match('/^SELECT\s+/i', $sql)) {
                throw new \Exception('Hanya kueri SELECT yang diizinkan untuk diekspor.');
            }

            $query = $this->db->query($sql);
            $data  = $query->getResultArray();

            $spreadsheet = new Spreadsheet();
            $sheet       = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Laporan AI');

            $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
            $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
            $logoPath           = $this->getLogoFilePath();

            $headers = !empty($data) ? array_keys($data[0]) : ['Informasi'];
            $totalCols = count($headers) + 1; // +1 for No
            $lastColStr = Coordinate::stringFromColumnIndex($totalCols);

            // Write Kop & Title
            $row = 1;
            if ($showKop) {
                if ($logoPath && is_file($logoPath)) {
                    $drawing = new Drawing();
                    $drawing->setName('Logo');
                    $drawing->setDescription('Logo Perpustakaan');
                    $drawing->setPath($logoPath);
                    $drawing->setCoordinates('A1');
                    $drawing->setHeight(52);
                    $drawing->setOffsetX(6);
                    $drawing->setOffsetY(4);
                    $drawing->setWorksheet($sheet);
                }

                $sheet->setCellValue('B1', strtoupper($namaPerpustakaan));
                $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(13);

                $sheet->setCellValue('B2', $lokasiPerpustakaan ?: 'Laporan Otomasi Perpustakaan');
                $sheet->getStyle('B2')->getFont()->setSize(10)->getColor()->setARGB('FF4B5563');

                $sheet->setCellValue('B3', 'Dicetak pada: ' . date('d/m/Y H:i') . ' | Dibuat dengan Smart AI Assistant');
                $sheet->getStyle('B3')->getFont()->setItalic(true)->setSize(9)->getColor()->setARGB('FF6B7280');

                $sheet->getRowDimension(1)->setRowHeight(18);
                $sheet->getRowDimension(2)->setRowHeight(16);
                $sheet->getRowDimension(3)->setRowHeight(16);

                $sheet->getStyle("A3:{$lastColStr}3")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_MEDIUM);
                $row = 5;
            }

            $sheet->setCellValue("A{$row}", strtoupper($reportTitle));
            $sheet->mergeCells("A{$row}:{$lastColStr}{$row}");
            $sheet->getStyle("A{$row}")->getFont()->setBold(true)->setSize(12);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getRowDimension($row)->setRowHeight(22);
            $row += 2;

            // Table Header
            $startRowHeader = $row;
            $sheet->setCellValue('A' . $row, 'No');
            $colIdx = 2;
            foreach ($headers as $h) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                $sheet->setCellValue($colLetter . $row, $h);
                $colIdx++;
            }

            $sheet->getStyle("A{$startRowHeader}:{$lastColStr}{$startRowHeader}")->applyFromArray([
                'font' => [
                    'bold'  => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                    'size'  => 10,
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF1F2937'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
            ]);

            // Table Body
            $row++;
            $no = 1;
            foreach ($data as $r) {
                $sheet->setCellValue('A' . $row, $no);
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $colIdx = 2;
                foreach ($headers as $h) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    $val = $r[$h] ?? '-';
                    if (is_numeric($val) && !preg_match('/^0[0-9]+/', (string) $val) && strlen((string) $val) < 12) {
                        $sheet->setCellValueExplicit($colLetter . $row, $val, DataType::TYPE_NUMERIC);
                    } else {
                        $sheet->setCellValueExplicit($colLetter . $row, (string) $val, DataType::TYPE_STRING);
                    }
                    $colIdx++;
                }
                $no++;
                $row++;
            }

            // Footer row
            $sheet->setCellValue('A' . $row, '');
            $sheet->setCellValue('B' . $row, 'TOTAL DATA: ' . count($data) . ' Baris');
            if ($totalCols > 2) {
                $sheet->mergeCells("B{$row}:{$lastColStr}{$row}");
            }
            $sheet->getStyle("A{$row}:{$lastColStr}{$row}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 10],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF3F4F6']],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_MEDIUM],
                    'bottom' => ['borderStyle' => Border::BORDER_DOUBLE],
                ],
            ]);

            // Styling borders & widths
            $sheet->getStyle("A{$startRowHeader}:{$lastColStr}{$row}")
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            for ($i = 1; $i <= $totalCols; $i++) {
                $colLetter = Coordinate::stringFromColumnIndex($i);
                $sheet->getColumnDimension($colLetter)->setAutoSize(true);
            }

            $sheet->freezePane('A' . ($startRowHeader + 1));

            $writer   = new Xlsx($spreadsheet);
            $fileName = 'Laporan_AI_' . date('d-m-Y_His') . '.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal mengekspor Excel: ' . $e->getMessage());
        }
    }

    /**
     * Export query results to PDF
     */
    public function exportPdf()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);

        try {
            $sql = $this->request->getPost('sql') ?? '';
            $reportTitle = $this->request->getPost('report_title') ?: 'LAPORAN CERDAS AI';
            $showKop = $this->request->getPost('kop') === '1';

            if (empty(trim((string) $sql))) {
                throw new \Exception('Kueri SQL tidak boleh kosong.');
            }

            $sql = trim((string) $sql);
            if (!preg_match('/^SELECT\s+/i', $sql)) {
                throw new \Exception('Hanya kueri SELECT yang diizinkan untuk diekspor.');
            }

            $query = $this->db->query($sql);
            $data  = $query->getResultArray();

            $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
            $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
            $logoBase64         = $showKop ? $this->getLogoBase64() : '';

            $headers = !empty($data) ? array_keys($data[0]) : [];

            $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
                body { font-family: Arial, Helvetica, sans-serif; font-size: 8.5px; color: #1f2937; margin: 0; }
                .kop { width: 100%; border-bottom: 2px solid #1f2937; padding-bottom: 8px; margin-bottom: 10px; }
                .kop-table { width: 100%; border-collapse: collapse; }
                .kop-table td { border: none; padding: 0; vertical-align: middle; }
                .kop-logo { width: 55px; }
                .kop-logo img { max-height: 48px; max-width: 48px; }
                .kop-title { font-size: 13px; font-weight: bold; text-transform: uppercase; color: #111827; margin: 0; }
                .kop-sub { font-size: 9px; color: #4b5563; margin: 2px 0 0; }
                .report-title { text-align: center; font-size: 11px; font-weight: bold; margin: 6px 0 10px; text-transform: uppercase; }
                table.data { width: 100%; border-collapse: collapse; font-size: 8px; }
                table.data th { background-color: #1f2937; color: #ffffff; padding: 5px 6px; text-align: left; border: 1px solid #374151; font-weight: bold; }
                table.data td { padding: 4px 6px; border: 1px solid #d1d5db; vertical-align: top; }
                table.data tr:nth-child(even) td { background-color: #f9fafb; }
                table.data tfoot td { background-color: #f3f4f6; font-weight: bold; border-top: 2px solid #374151; padding: 6px; }
                .text-center { text-align: center !important; }
                .footer-note { margin-top: 8px; font-size: 7.5px; color: #6b7280; text-align: right; }
            </style></head><body>';

            if ($showKop) {
                $html .= '<div class="kop"><table class="kop-table"><tr>';
                if ($logoBase64) {
                    $html .= '<td class="kop-logo"><img src="' . $logoBase64 . '" alt="Logo"></td>';
                }
                $html .= '<td><div class="kop-title">' . esc($namaPerpustakaan) . '</div>';
                if ($lokasiPerpustakaan) {
                    $html .= '<div class="kop-sub">' . esc($lokasiPerpustakaan) . '</div>';
                }
                $html .= '<div class="kop-sub">Dicetak pada: ' . date('d/m/Y H:i') . ' | Smart AI Assistant</div></td>';
                $html .= '</tr></table></div>';
            }

            $html .= '<div class="report-title">' . esc($reportTitle) . '</div>';
            $html .= '<table class="data"><thead><tr><th class="text-center" style="width:28px;">No</th>';
            foreach ($headers as $h) {
                $html .= '<th>' . esc($h) . '</th>';
            }
            $html .= '</tr></thead><tbody>';

            $no = 1;
            foreach ($data as $r) {
                $html .= '<tr><td class="text-center">' . $no++ . '</td>';
                foreach ($headers as $h) {
                    $val = $r[$h] ?? '-';
                    $html .= '<td>' . esc((string) $val) . '</td>';
                }
                $html .= '</tr>';
            }
            $html .= '</tbody>';
            $html .= '<tfoot><tr><td></td><td colspan="' . count($headers) . '">TOTAL: ' . count($data) . ' Data Baris</td></tr></tfoot>';
            $html .= '</table>';
            $html .= '<div class="footer-note">Dicetak otomatis dari Sistem Otomasi Perpustakaan INLISLite v3.3</div>';
            $html .= '</body></html>';

            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isPhpEnabled', false);
            $options->set('defaultFont', 'Arial');

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', count($headers) > 5 ? 'landscape' : 'portrait');
            $dompdf->render();

            $fileName = 'Laporan_AI_' . date('d-m-Y_His') . '.pdf';
            $dompdf->stream($fileName, ['Attachment' => true]);
            exit;
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal mengekspor PDF: ' . $e->getMessage());
        }
    }
}