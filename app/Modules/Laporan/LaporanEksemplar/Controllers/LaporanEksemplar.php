<?php

namespace LaporanEksemplar\Controllers;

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

class LaporanEksemplar extends \Base\Controllers\BaseController
{
    public $auth;
    public $authorize;
    public $eksemplarModel;
    public $userModel;
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->eksemplarModel = new \Eksemplar\Models\EksemplarModel();
        $this->userModel = new \User\Models\UserModel();
        helper('reference');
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
        $columns = $this->getAllColumnLabels();

        $userOptions = $this->userModel->select('id, username')
            ->where('active', 1)
            ->whereNotIn('category', ['anggota'])
            ->orderBy('username', 'ASC')
            ->findAll();

        $sourceList   = $this->db->query("SELECT ID, Name FROM collectionsources ORDER BY Name ASC")->getResultArray();
        $statusList   = $this->db->query("SELECT ID, Name FROM collectionstatus ORDER BY ID ASC")->getResultArray();
        $categoryList = $this->db->query("SELECT ID, Name FROM collectioncategorys ORDER BY Name ASC")->getResultArray();
        $libraryList  = $this->db->query("SELECT ID, Name FROM location_library ORDER BY Name ASC")->getResultArray();
        $ruangList    = $this->db->query("SELECT ID, Name, LocationLibrary_id FROM locations ORDER BY Name ASC")->getResultArray();

        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';

        $data = [
            'title'              => 'Laporan Eksemplar',
            'columns'            => $columns,
            'userOptions'        => $userOptions,
            'sourceList'         => $sourceList,
            'statusList'         => $statusList,
            'categoryList'       => $categoryList,
            'libraryList'        => $libraryList,
            'ruangList'          => $ruangList,
            'namaPerpustakaan'   => $namaPerpustakaan,
            'lokasiPerpustakaan' => $lokasiPerpustakaan,
            'logoBase64'         => $this->getLogoBase64(),
        ];

        return view('LaporanEksemplar\Views\index', $data);
    }

    public function preview()
    {
        try {
            $rawCols = $this->request->getPost('columns');
            if (is_string($rawCols)) {
                $columns = json_decode($rawCols, true) ?: [];
            } elseif (is_array($rawCols)) {
                $columns = $rawCols;
            } else {
                $columns = [];
            }

            if (empty($columns)) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Pilih minimal satu kolom untuk ditampilkan',
                ]);
            }

            $reportType = $this->request->getPost('report_type') ?: 'detail';
            $groupBy    = $this->request->getPost('group_by') ?: 'kelas_ddc';

            // ===================== RINGKASAN =====================
            if ($reportType === 'ringkasan') {
                if ($groupBy === 'kinerja_user') {
                    $filteredData = $this->getKinerjaUserRows();
                    $summaryCols  = ['kelompok', 'jumlah_dibuat', 'jumlah_diubah', 'total_kinerja'];
                    $totalRow     = [
                        'kelompok'      => 'TOTAL KESELURUHAN',
                        'jumlah_dibuat' => array_sum(array_column($filteredData, 'jumlah_dibuat')),
                        'jumlah_diubah' => array_sum(array_column($filteredData, 'jumlah_diubah')),
                        'total_kinerja' => array_sum(array_column($filteredData, 'total_kinerja')),
                    ];

                    return $this->response->setJSON([
                        'status'      => 'success',
                        'report_type' => 'ringkasan',
                        'group_by'    => $groupBy,
                        'data'        => $filteredData,
                        'columns'     => $summaryCols,
                        'total_row'   => $totalRow,
                        'total'       => count($filteredData),
                        'total_all'   => count($filteredData),
                    ]);
                }

                $builder = $this->getSummaryBuilder($groupBy);
                $rows = $builder->get()->getResultArray();

                $allowedSummaryCols = ['kelompok', 'jumlah_eksemplar', 'jumlah_judul', 'jumlah_tersedia', 'jumlah_opac', 'total_harga'];
                $summaryCols = array_values(array_intersect($allowedSummaryCols, array_merge(['kelompok'], $columns)));
                if (count($summaryCols) <= 1) {
                    $summaryCols = $allowedSummaryCols;
                }

                $filteredData = [];
                foreach ($rows as $row) {
                    $kel = (string) ($row['kelompok'] ?? '-');
                    if (function_exists('mb_convert_encoding')) {
                        $kel = mb_convert_encoding($kel, 'UTF-8', 'UTF-8');
                    }
                    $filteredData[] = [
                        'kelompok'         => $kel,
                        'jumlah_eksemplar' => (int) ($row['jumlah_eksemplar'] ?? 0),
                        'jumlah_judul'     => (int) ($row['jumlah_judul'] ?? 0),
                        'jumlah_tersedia'  => (int) ($row['jumlah_tersedia'] ?? 0),
                        'jumlah_opac'      => (int) ($row['jumlah_opac'] ?? 0),
                        'total_harga'      => (float) ($row['total_harga'] ?? 0),
                    ];
                }

                $totalRow = [
                    'kelompok'         => 'TOTAL KESELURUHAN',
                    'jumlah_eksemplar' => array_sum(array_column($filteredData, 'jumlah_eksemplar')),
                    'jumlah_judul'     => array_sum(array_column($filteredData, 'jumlah_judul')),
                    'jumlah_tersedia'  => array_sum(array_column($filteredData, 'jumlah_tersedia')),
                    'jumlah_opac'      => array_sum(array_column($filteredData, 'jumlah_opac')),
                    'total_harga'      => array_sum(array_column($filteredData, 'total_harga')),
                ];

                return $this->response->setJSON([
                    'status'      => 'success',
                    'report_type' => 'ringkasan',
                    'group_by'    => $groupBy,
                    'data'        => $filteredData,
                    'columns'     => $summaryCols,
                    'total_row'   => $totalRow,
                    'total'       => count($filteredData),
                    'total_all'   => count($filteredData),
                ]);
            }

            // ===================== DETAIL =====================
            $page       = max(1, (int) ($this->request->getPost('page') ?: 1));
            $perPageRaw = $this->request->getPost('per_page') ?: 25;
            $perPage    = ($perPageRaw === 'all') ? 500 : max(10, min(500, (int) $perPageRaw));

            $validColumns = array_values(array_intersect($columns, array_keys($this->getAllColumnLabels())));
            if (empty($validColumns)) {
                $validColumns = ['NomorBarcode', 'NoInduk', 'Title', 'Author', 'Publisher', 'PublishYear', 'CallNumber', 'DeweyNo', 'LokasiRuang', 'Ketersediaan'];
            }

            $builder    = $this->getDetailBuilder($validColumns);
            $totalAll   = (clone $builder)->countAllResults(false);
            $totalPages = max(1, (int) ceil($totalAll / $perPage));
            if ($page > $totalPages) {
                $page = $totalPages;
            }
            $offset = ($page - 1) * $perPage;
            $rows   = $builder->limit($perPage, $offset)->get()->getResultArray();

            $formattedRows = [];
            foreach ($rows as $row) {
                $item = [];
                foreach ($validColumns as $col) {
                    $item[$col] = $this->formatArrayValue($row, $col);
                }
                $formattedRows[] = $item;
            }

            return $this->response->setJSON([
                'status'            => 'success',
                'report_type'       => 'detail',
                'server_pagination' => true,
                'page'              => $page,
                'per_page'          => $perPage,
                'total_pages'       => $totalPages,
                'start_no'          => $offset,
                'data'              => $formattedRows,
                'columns'           => $validColumns,
                'total'             => count($formattedRows),
                'total_all'         => $totalAll,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal memuat preview: ' . $e->getMessage(),
            ]);
        }
    }

    public function export()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);

        $selectedColumns = $this->request->getPost('columns') ?? [];
        if (is_string($selectedColumns)) {
            $selectedColumns = json_decode($selectedColumns, true) ?: [];
        }
        if (empty($selectedColumns)) {
            return redirect()->back()->with('error', 'Pilih minimal satu kolom untuk diekspor');
        }

        $reportType         = $this->request->getPost('report_type') ?: 'detail';
        $groupBy            = $this->request->getPost('group_by') ?: 'kelas_ddc';
        $showKop            = $this->request->getPost('show_kop') !== '0';
        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
        $logoFilePath       = $this->getLogoFilePath();

        // ===================== EXPORT EXCEL RINGKASAN =====================
        if ($reportType === 'ringkasan') {
            $groupLabels = $this->getGroupLabels();
            if ($groupBy === 'kinerja_user') {
                $rows = $this->getKinerjaUserRows();
                $allSummaryCols = [
                    'kelompok'      => 'Nama Petugas (User)',
                    'jumlah_dibuat' => 'Eksemplar Dibuat',
                    'jumlah_diubah' => 'Eksemplar Diubah',
                    'total_kinerja' => 'Total Kinerja',
                ];
                $selectedKeys = array_keys($allSummaryCols);
            } else {
                $rows = $this->getSummaryBuilder($groupBy)->get()->getResultArray();
                $allSummaryCols = [
                    'kelompok'         => $groupLabels[$groupBy] ?? 'Kelompok',
                    'jumlah_eksemplar' => 'Total Eksemplar',
                    'jumlah_judul'     => 'Total Judul Unik',
                    'jumlah_tersedia'  => 'Status Tersedia',
                    'jumlah_opac'      => 'Tampil OPAC',
                    'total_harga'      => 'Total Nilai Harga (Rp)',
                ];
                $selectedKeys = array_values(array_intersect(array_keys($allSummaryCols), array_merge(['kelompok'], $selectedColumns)));
                if (count($selectedKeys) <= 1) {
                    $selectedKeys = array_keys($allSummaryCols);
                }
            }

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Ringkasan Eksemplar');

            $totalColsCount = count($selectedKeys) + 1; // +1 untuk kolom No
            $lastColLetter  = Coordinate::stringFromColumnIndex($totalColsCount);

            $headerRow = 1;
            if ($showKop) {
                $textStartCol = 'A';
                if ($logoFilePath && is_file($logoFilePath)) {
                    $drawing = new Drawing();
                    $drawing->setName('Logo Perpustakaan');
                    $drawing->setDescription('Logo Perpustakaan');
                    $drawing->setPath($logoFilePath);
                    $drawing->setHeight(48);
                    $drawing->setCoordinates('A1');
                    $drawing->setOffsetX(6);
                    $drawing->setOffsetY(4);
                    $drawing->setWorksheet($sheet);
                    $textStartCol = 'B';
                }

                $sheet->mergeCells($textStartCol . '1:' . $lastColLetter . '1');
                $sheet->setCellValue($textStartCol . '1', strtoupper($namaPerpustakaan));
                $sheet->getStyle($textStartCol . '1')->getFont()->setBold(true)->setSize(13);

                $sheet->mergeCells($textStartCol . '2:' . $lastColLetter . '2');
                $sheet->setCellValue($textStartCol . '2', $lokasiPerpustakaan ?: 'Sistem Otomasi Perpustakaan INLISLite');
                $sheet->getStyle($textStartCol . '2')->getFont()->setSize(10)->getColor()->setARGB('FF555555');

                $sheet->mergeCells($textStartCol . '3:' . $lastColLetter . '3');
                $sheet->setCellValue($textStartCol . '3', 'LAPORAN RINGKASAN EKSEMPLAR (' . strtoupper($groupLabels[$groupBy] ?? 'KELOMPOK') . ')');
                $sheet->getStyle($textStartCol . '3')->getFont()->setBold(true)->setSize(11);

                $sheet->getStyle('A3:' . $lastColLetter . '3')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_MEDIUM);
                $headerRow = 5;
            }

            // Header Tabel (Kolom A = No)
            $sheet->setCellValue('A' . $headerRow, 'No');
            $colIdx = 2;
            foreach ($selectedKeys as $key) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                $sheet->setCellValue($colLetter . $headerRow, $allSummaryCols[$key]);
                $colIdx++;
            }
            $sheet->getStyle('A' . $headerRow . ':' . $lastColLetter . $headerRow)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FF1E293B']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF3F4F6']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
            ]);
            $sheet->getStyle('A' . $headerRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Body Tabel
            $rowNum = $headerRow + 1;
            $totals = array_fill_keys($selectedKeys, 0);
            $no = 1;
            foreach ($rows as $item) {
                $sheet->setCellValue('A' . $rowNum, $no++);
                $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $colIdx = 2;
                foreach ($selectedKeys as $key) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    if ($key === 'kelompok') {
                        $kel = (string) ($item['kelompok'] ?? '-');
                        if (function_exists('mb_convert_encoding')) {
                            $kel = mb_convert_encoding($kel, 'UTF-8', 'UTF-8');
                        }
                        $sheet->setCellValueExplicit($colLetter . $rowNum, $kel, DataType::TYPE_STRING);
                    } elseif ($key === 'total_harga') {
                        $val = (float) ($item['total_harga'] ?? 0);
                        $totals[$key] += $val;
                        $sheet->setCellValueExplicit($colLetter . $rowNum, number_format($val, 0, ',', '.'), DataType::TYPE_STRING);
                    } else {
                        $val = (int) ($item[$key] ?? 0);
                        $totals[$key] += $val;
                        $sheet->setCellValue($colLetter . $rowNum, $val);
                    }
                    $colIdx++;
                }
                $rowNum++;
            }

            // Footer TOTAL (sama dengan tfoot Preview)
            $sheet->setCellValue('A' . $rowNum, '');
            $colIdx = 2;
            foreach ($selectedKeys as $key) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                if ($key === 'kelompok') {
                    $sheet->setCellValue($colLetter . $rowNum, 'TOTAL KESELURUHAN');
                } elseif ($key === 'total_harga') {
                    $sheet->setCellValueExplicit($colLetter . $rowNum, number_format($totals[$key], 0, ',', '.'), DataType::TYPE_STRING);
                } else {
                    $sheet->setCellValue($colLetter . $rowNum, $totals[$key]);
                }
                $colIdx++;
            }
            $sheet->getStyle('A' . $rowNum . ':' . $lastColLetter . $rowNum)->applyFromArray([
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFFF3EE']],
            ]);

            if ($rowNum >= $headerRow + 1) {
                $sheet->getStyle('A' . ($headerRow + 1) . ':' . $lastColLetter . $rowNum)->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFE2E8F0']]],
                ]);
            }

            for ($i = 1; $i <= $totalColsCount; $i++) {
                $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
            }

            $fileName = 'Laporan_Ringkasan_Eksemplar_' . date('YmdHis') . '.xlsx';
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            exit();
        }

        // ===================== EXPORT EXCEL DETAIL =====================
        $validColumns = array_values(array_intersect($selectedColumns, array_keys($this->getAllColumnLabels())));
        if (empty($validColumns)) {
            $validColumns = ['NomorBarcode', 'NoInduk', 'Title', 'Author', 'Publisher', 'PublishYear', 'CallNumber', 'DeweyNo', 'LokasiRuang', 'Ketersediaan'];
        }
        $builder = $this->getDetailBuilder($validColumns);
        $totalRecords = (clone $builder)->countAllResults(false);

        $maxRecords = 50000;
        if ($totalRecords > $maxRecords) {
            return redirect()->back()->with('error',
                "Jumlah data terlalu besar ({$totalRecords} baris). Maksimum export adalah {$maxRecords} baris. Silakan gunakan filter yang lebih spesifik."
            );
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Detail Eksemplar');

        $totalColsCount = count($validColumns) + 1; // +1 untuk kolom No
        $lastColLetter  = Coordinate::stringFromColumnIndex($totalColsCount);

        $headerRow = 1;
        if ($showKop) {
            $textStartCol = 'A';
            if ($logoFilePath && is_file($logoFilePath)) {
                $drawing = new Drawing();
                $drawing->setName('Logo Perpustakaan');
                $drawing->setDescription('Logo Perpustakaan');
                $drawing->setPath($logoFilePath);
                $drawing->setHeight(48);
                $drawing->setCoordinates('A1');
                $drawing->setOffsetX(6);
                $drawing->setOffsetY(4);
                $drawing->setWorksheet($sheet);
                $textStartCol = 'B';
            }

            $sheet->mergeCells($textStartCol . '1:' . $lastColLetter . '1');
            $sheet->setCellValue($textStartCol . '1', strtoupper($namaPerpustakaan));
            $sheet->getStyle($textStartCol . '1')->getFont()->setBold(true)->setSize(13);

            $sheet->mergeCells($textStartCol . '2:' . $lastColLetter . '2');
            $sheet->setCellValue($textStartCol . '2', $lokasiPerpustakaan ?: 'Sistem Otomasi Perpustakaan INLISLite');
            $sheet->getStyle($textStartCol . '2')->getFont()->setSize(10)->getColor()->setARGB('FF555555');

            $sheet->mergeCells($textStartCol . '3:' . $lastColLetter . '3');
            $sheet->setCellValue($textStartCol . '3', 'LAPORAN DETAIL DATA EKSEMPLAR');
            $sheet->getStyle($textStartCol . '3')->getFont()->setBold(true)->setSize(11);

            $sheet->getStyle('A3:' . $lastColLetter . '3')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_MEDIUM);
            $headerRow = 5;
        }

        // Header Tabel (Kolom A = No)
        $sheet->setCellValue('A' . $headerRow, 'No');
        $colIdx = 2;
        foreach ($validColumns as $column) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx);
            $sheet->setCellValue($colLetter . $headerRow, $this->getColumnLabel($column));
            $colIdx++;
        }
        $sheet->getStyle('A' . $headerRow . ':' . $lastColLetter . $headerRow)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FF1E293B']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF3F4F6']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
        ]);
        $sheet->getStyle('A' . $headerRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $chunkSize = 1000;
        $offset = 0;
        $rowNum = $headerRow + 1;
        $no     = 1;
        $stringForceCols = ['NomorBarcode', 'NoInduk', 'ISBN', 'CallNumber', 'DeweyNo', 'RFID', 'PublishYear', 'Price', 'TanggalPengadaan', 'CreateDate', 'UpdateDate'];

        do {
            $chunkQuery = clone $builder;
            $eksemplars = $chunkQuery->limit($chunkSize, $offset)->get()->getResultArray();
            if (empty($eksemplars)) {
                break;
            }
            foreach ($eksemplars as $eks) {
                $sheet->setCellValue('A' . $rowNum, $no++);
                $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $colIdx = 2;
                foreach ($validColumns as $column) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    $val = $this->formatArrayValue($eks, $column);
                    if (in_array($column, $stringForceCols, true)) {
                        $sheet->setCellValueExplicit($colLetter . $rowNum, (string) $val, DataType::TYPE_STRING);
                    } else {
                        $sheet->setCellValue($colLetter . $rowNum, $val);
                    }
                    $colIdx++;
                }
                $rowNum++;
            }
            $offset += $chunkSize;
            if ($offset % ($chunkSize * 5) === 0) {
                gc_collect_cycles();
            }
        } while (count($eksemplars) === $chunkSize);

        // Baris Footer TOTAL (sama dengan tfoot Preview)
        $sheet->mergeCells('A' . $rowNum . ':' . $lastColLetter . $rowNum);
        $sheet->setCellValue('A' . $rowNum, 'Total ' . number_format($totalRecords, 0, ',', '.') . ' baris eksemplar');
        $sheet->getStyle('A' . $rowNum . ':' . $lastColLetter . $rowNum)->applyFromArray([
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFFF3EE']],
        ]);

        if ($rowNum >= $headerRow + 1) {
            $sheet->getStyle('A' . ($headerRow + 1) . ':' . $lastColLetter . $rowNum)->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFE2E8F0']]],
            ]);
        }

        for ($i = 1; $i <= $totalColsCount; $i++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $writer->setUseDiskCaching(true);
        $fileName = 'Laporan_Eksemplar_' . date('d-m-Y_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);
        exit();
    }

    public function exportPdf()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);

        $selectedColumns = $this->request->getPost('columns') ?? [];
        if (is_string($selectedColumns)) {
            $selectedColumns = json_decode($selectedColumns, true) ?: [];
        }
        if (empty($selectedColumns)) {
            return redirect()->back()->with('error', 'Pilih minimal satu kolom untuk diekspor');
        }

        $reportType         = $this->request->getPost('report_type') ?: 'detail';
        $groupBy            = $this->request->getPost('group_by') ?: 'kelas_ddc';
        $showKop            = $this->request->getPost('show_kop') !== '0';
        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
        $logoBase64         = $this->getLogoBase64();

        // ===================== PDF RINGKASAN =====================
        if ($reportType === 'ringkasan') {
            $groupLabels = $this->getGroupLabels();
            if ($groupBy === 'kinerja_user') {
                $rows = $this->getKinerjaUserRows();
                $allSummaryCols = [
                    'kelompok'      => 'Nama Petugas (User)',
                    'jumlah_dibuat' => 'Eksemplar Dibuat',
                    'jumlah_diubah' => 'Eksemplar Diubah',
                    'total_kinerja' => 'Total Kinerja',
                ];
                $selectedKeys = array_keys($allSummaryCols);
            } else {
                $rows = $this->getSummaryBuilder($groupBy)->get()->getResultArray();
                $allSummaryCols = [
                    'kelompok'         => $groupLabels[$groupBy] ?? 'Kelompok',
                    'jumlah_eksemplar' => 'Total Eksemplar',
                    'jumlah_judul'     => 'Total Judul Unik',
                    'jumlah_tersedia'  => 'Status Tersedia',
                    'jumlah_opac'      => 'Tampil OPAC',
                    'total_harga'      => 'Total Nilai Harga (Rp)',
                ];
                $selectedKeys = array_values(array_intersect(array_keys($allSummaryCols), array_merge(['kelompok'], $selectedColumns)));
                if (count($selectedKeys) <= 1) {
                    $selectedKeys = array_keys($allSummaryCols);
                }
            }

            $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
                body { font-family: Arial, sans-serif; font-size: 10px; margin: 0; }
                .kop { display: flex; align-items: center; border-bottom: 2px solid #333; padding-bottom: 8px; margin-bottom: 10px; }
                .kop img { max-height: 55px; max-width: 110px; margin-right: 12px; }
                .kop-text h2 { margin: 0; font-size: 13px; text-transform: uppercase; }
                .kop-text p { margin: 2px 0 0; font-size: 9px; color: #555; }
                h3.report-title { text-align: center; font-size: 12px; margin: 6px 0 10px; }
                table { width: 100%; border-collapse: collapse; font-size: 9.5px; }
                th { background-color: #f3f4f6; color: #1e293b; padding: 5px 7px; text-align: left; border: 1px solid #cbd5e1; font-weight: bold; }
                td { padding: 4px 7px; border: 1px solid #e2e8f0; }
                tr:nth-child(even) td { background-color: #f8fafc; }
                tfoot td { background-color: #fff3ee; font-weight: bold; border: 1px solid #cbd5e1; }
            </style></head><body>';

            if ($showKop) {
                $html .= '<div class="kop">';
                if ($logoBase64) {
                    $html .= '<img src="' . $logoBase64 . '" alt="Logo">';
                }
                $html .= '<div class="kop-text"><h2>' . esc($namaPerpustakaan) . '</h2>'
                       . '<p>' . esc($lokasiPerpustakaan ?: 'Sistem Otomasi Perpustakaan INLISLite') . '</p></div></div>';
            }

            $html .= '<h3 class="report-title">LAPORAN RINGKASAN EKSEMPLAR (' . esc(strtoupper($groupLabels[$groupBy] ?? 'KELOMPOK')) . ')</h3>';
            $html .= '<table><thead><tr><th width="30" style="text-align:center;">No</th>';
            foreach ($selectedKeys as $key) {
                $html .= '<th>' . esc($allSummaryCols[$key]) . '</th>';
            }
            $html .= '</tr></thead><tbody>';

            $totals = array_fill_keys($selectedKeys, 0);
            $no = 1;
            foreach ($rows as $item) {
                $html .= '<tr><td style="text-align:center;">' . $no++ . '</td>';
                foreach ($selectedKeys as $key) {
                    if ($key === 'kelompok') {
                        $kel = (string) ($item['kelompok'] ?? '-');
                        if (function_exists('mb_convert_encoding')) {
                            $kel = mb_convert_encoding($kel, 'UTF-8', 'UTF-8');
                        }
                        $html .= '<td>' . esc($kel) . '</td>';
                    } elseif ($key === 'total_harga') {
                        $val = (float) ($item['total_harga'] ?? 0);
                        $totals[$key] += $val;
                        $html .= '<td>' . number_format($val, 0, ',', '.') . '</td>';
                    } else {
                        $val = (int) ($item[$key] ?? 0);
                        $totals[$key] += $val;
                        $html .= '<td>' . number_format($val, 0, ',', '.') . '</td>';
                    }
                }
                $html .= '</tr>';
            }
            $html .= '</tbody><tfoot><tr><td></td>';
            foreach ($selectedKeys as $key) {
                $html .= '<td>' . ($key === 'kelompok' ? 'TOTAL KESELURUHAN' : number_format($totals[$key], 0, ',', '.')) . '</td>';
            }
            $html .= '</tr></tfoot></table></body></html>';

            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true);
            $options->set('defaultFont', 'Arial');
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream('Laporan_Ringkasan_Eksemplar_' . date('d-m-Y_His') . '.pdf', ['Attachment' => true]);
            exit();
        }

        // ===================== PDF DETAIL =====================
        $validColumns = array_values(array_intersect($selectedColumns, array_keys($this->getAllColumnLabels())));
        $builder = $this->getDetailBuilder($validColumns);
        $totalRecords = (clone $builder)->countAllResults(false);

        $maxRecords = 5000;
        if ($totalRecords > $maxRecords) {
            return redirect()->back()->with('error',
                "Jumlah data terlalu besar ({$totalRecords} baris). Maksimum export PDF adalah {$maxRecords} baris. Silakan gunakan filter yang lebih spesifik atau gunakan Export Excel."
            );
        }

        $eksemplars = $builder->get()->getResultArray();

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; font-size: 8px; margin: 0; }
            .kop { display: flex; align-items: center; border-bottom: 2px solid #333; padding-bottom: 8px; margin-bottom: 10px; }
            .kop img { max-height: 60px; max-width: 120px; margin-right: 12px; }
            .kop-text { flex: 1; }
            .kop-text h2 { margin: 0; font-size: 13px; text-transform: uppercase; }
            .kop-text p { margin: 2px 0; font-size: 8px; color: #555; }
            h3.report-title { text-align: center; font-size: 11px; margin: 6px 0 10px 0; }
            table { width: 100%; border-collapse: collapse; font-size: 7.5px; }
            th { background-color: #f3f4f6; color: #1e293b; padding: 4px 5px; text-align: left; border: 1px solid #cbd5e1; font-weight: bold; }
            td { padding: 3px 5px; border: 1px solid #e2e8f0; vertical-align: top; }
            tr:nth-child(even) td { background-color: #f8fafc; }
            tfoot td { background-color: #fff3ee; font-weight: bold; border: 1px solid #cbd5e1; padding: 4px 5px; }
        </style></head><body>';

        if ($showKop) {
            $html .= '<div class="kop">';
            if ($logoBase64) {
                $html .= '<img src="' . $logoBase64 . '" alt="Logo">';
            }
            $html .= '<div class="kop-text"><h2>' . esc($namaPerpustakaan) . '</h2>'
                   . '<p>' . esc($lokasiPerpustakaan ?: 'Sistem Otomasi Perpustakaan INLISLite') . '</p></div></div>';
        }
        $html .= '<h3 class="report-title">LAPORAN DETAIL DATA EKSEMPLAR</h3>';

        $html .= '<table><thead><tr><th style="text-align:center;">No</th>';
        foreach ($validColumns as $col) {
            $html .= '<th>' . esc($this->getColumnLabel($col)) . '</th>';
        }
        $html .= '</tr></thead><tbody>';

        $no = 1;
        foreach ($eksemplars as $eks) {
            $html .= '<tr><td style="text-align:center;">' . $no++ . '</td>';
            foreach ($validColumns as $col) {
                $html .= '<td>' . esc($this->formatArrayValue($eks, $col)) . '</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</tbody><tfoot><tr><td colspan="' . (count($validColumns) + 1) . '">Total ' . number_format($totalRecords, 0, ',', '.') . ' baris eksemplar</td></tr></tfoot></table>';
        $html .= '</body></html>';

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', count($validColumns) > 6 ? 'landscape' : 'portrait');
        $dompdf->render();

        $fileName = 'Laporan_Eksemplar_' . date('d-m-Y_His') . '.pdf';
        $dompdf->stream($fileName, ['Attachment' => true]);
        exit();
    }

    public function getRuang()
    {
        $locationId = $this->request->getPost('location_id');
        if (!$locationId) {
            $ruangData = $this->db->query("SELECT ID, Name FROM locations ORDER BY Name ASC")->getResultArray();
            return $this->response->setJSON($ruangData);
        }
        $ruangData = $this->db->table('locations')
            ->select('ID, Name')
            ->where('LocationLibrary_id', $locationId)
            ->orderBy('Name', 'ASC')
            ->get()
            ->getResultArray();
        return $this->response->setJSON($ruangData);
    }

    protected function getDetailBuilder(array $selectedColumns)
    {
        $builder = $this->db->table('collections');
        $builder->select($this->buildSelectColumns($selectedColumns));
        $builder->join('catalogs', 'catalogs.ID = collections.Catalog_id', 'inner');
        $builder->join('collectionsources as sources', 'collections.Source_id = sources.ID', 'left');
        $builder->join('collectionmedias as medias', 'collections.Media_id = medias.ID', 'left');
        $builder->join('collectioncategorys as categories', 'collections.Category_id = categories.ID', 'left');
        $builder->join('collectionstatus as status', 'collections.Status_id = status.ID', 'left');
        $builder->join('collectionrules as rules', 'collections.Rule_id = rules.ID', 'left');
        $builder->join('partners', 'collections.Partner_id = partners.ID', 'left');
        $builder->join('locations', 'collections.Location_id = locations.ID', 'left');
        $builder->join('location_library as libraries', 'collections.Location_Library_id = libraries.ID', 'left');
        $builder->join('users as creator', 'collections.CreateBy = creator.id', 'left');
        $builder->join('users as updater', 'collections.UpdateBy = updater.id', 'left');

        $this->applyFilters($builder);
        $builder->orderBy('collections.CreateDate', 'DESC');
        return $builder;
    }

    protected function getSummaryBuilder(string $groupBy = 'kelas_ddc')
    {
        $builder = $this->db->table('collections');
        $builder->join('catalogs', 'catalogs.ID = collections.Catalog_id', 'inner');
        $builder->join('collectionsources as sources', 'collections.Source_id = sources.ID', 'left');
        $builder->join('collectionmedias as medias', 'collections.Media_id = medias.ID', 'left');
        $builder->join('collectioncategorys as categories', 'collections.Category_id = categories.ID', 'left');
        $builder->join('collectionstatus as status', 'collections.Status_id = status.ID', 'left');
        $builder->join('collectionrules as rules', 'collections.Rule_id = rules.ID', 'left');
        $builder->join('locations', 'collections.Location_id = locations.ID', 'left');
        $builder->join('location_library as libraries', 'collections.Location_Library_id = libraries.ID', 'left');
        $builder->join('users as creator', 'collections.CreateBy = creator.id', 'left');
        $builder->join('users as updater', 'collections.UpdateBy = updater.id', 'left');

        switch ($groupBy) {
            case 'status':
                $builder->select("IFNULL(NULLIF(TRIM(status.Name), ''), 'Tanpa Status') as kelompok", false);
                $builder->groupBy('collections.Status_id, status.Name');
                $builder->orderBy('jumlah_eksemplar', 'DESC');
                break;
            case 'lokasi_ruang':
                $builder->select("IFNULL(NULLIF(TRIM(locations.Name), ''), 'Tanpa Ruang') as kelompok", false);
                $builder->groupBy('collections.Location_id, locations.Name');
                $builder->orderBy('jumlah_eksemplar', 'DESC');
                break;
            case 'lokasi_perpustakaan':
                $builder->select("IFNULL(NULLIF(TRIM(libraries.Name), ''), 'Tanpa Lokasi Perpustakaan') as kelompok", false);
                $builder->groupBy('collections.Location_Library_id, libraries.Name');
                $builder->orderBy('jumlah_eksemplar', 'DESC');
                break;
            case 'sumber':
                $builder->select("IFNULL(NULLIF(TRIM(sources.Name), ''), 'Tanpa Sumber') as kelompok", false);
                $builder->groupBy('collections.Source_id, sources.Name');
                $builder->orderBy('jumlah_eksemplar', 'DESC');
                break;
            case 'kategori':
                $builder->select("IFNULL(NULLIF(TRIM(categories.Name), ''), 'Tanpa Kategori') as kelompok", false);
                $builder->groupBy('collections.Category_id, categories.Name');
                $builder->orderBy('jumlah_eksemplar', 'DESC');
                break;
            case 'bentuk_fisik':
                $builder->select("IFNULL(NULLIF(TRIM(medias.Name), ''), 'Tanpa Bentuk Fisik') as kelompok", false);
                $builder->groupBy('collections.Media_id, medias.Name');
                $builder->orderBy('jumlah_eksemplar', 'DESC');
                break;
            case 'akses':
                $builder->select("IFNULL(NULLIF(TRIM(rules.Name), ''), 'Tanpa Aturan Akses') as kelompok", false);
                $builder->groupBy('collections.Rule_id, rules.Name');
                $builder->orderBy('jumlah_eksemplar', 'DESC');
                break;
            case 'petugas':
                $builder->select("IFNULL(NULLIF(TRIM(creator.username), ''), 'Tanpa Petugas') as kelompok", false);
                $builder->groupBy('collections.CreateBy, creator.username');
                $builder->orderBy('jumlah_eksemplar', 'DESC');
                break;
            case 'petugas_pengubah':
                $builder->select("IFNULL(NULLIF(TRIM(updater.username), ''), 'Belum Pernah Diubah') as kelompok", false);
                $builder->groupBy('collections.UpdateBy, updater.username');
                $builder->orderBy('jumlah_eksemplar', 'DESC');
                break;
            case 'tanggal':
                $builder->select("IFNULL(DATE(collections.CreateDate), 'Tanpa Tanggal') as kelompok", false);
                $builder->groupBy('DATE(collections.CreateDate)');
                $builder->orderBy('kelompok', 'DESC');
                break;
            case 'kelas_ddc':
            default:
                $builder->select("CASE LEFT(TRIM(IFNULL(catalogs.DeweyNo, '')), 1)
                    WHEN '0' THEN '000 - Karya Umum'
                    WHEN '1' THEN '100 - Filsafat & Psikologi'
                    WHEN '2' THEN '200 - Agama'
                    WHEN '3' THEN '300 - Ilmu Sosial'
                    WHEN '4' THEN '400 - Bahasa'
                    WHEN '5' THEN '500 - Ilmu Murni / Sains'
                    WHEN '6' THEN '600 - Teknologi / Ilmu Terapan'
                    WHEN '7' THEN '700 - Seni & Olahraga'
                    WHEN '8' THEN '800 - Sastra'
                    WHEN '9' THEN '900 - Sejarah & Geografi'
                    ELSE 'Tanpa Kelas DDC'
                END as kelompok", false);
                $builder->groupBy("CASE WHEN LEFT(TRIM(IFNULL(catalogs.DeweyNo, '')), 1) IN ('0','1','2','3','4','5','6','7','8','9') THEN LEFT(TRIM(IFNULL(catalogs.DeweyNo, '')), 1) ELSE 'other' END");
                $builder->orderBy('kelompok', 'ASC');
                break;
        }

        $builder->select('COUNT(collections.ID) as jumlah_eksemplar', false);
        $builder->select('COUNT(DISTINCT collections.Catalog_id) as jumlah_judul', false);
        $builder->select('SUM(CASE WHEN collections.Status_id = 1 THEN 1 ELSE 0 END) as jumlah_tersedia', false);
        $builder->select('SUM(CASE WHEN collections.IsOPAC = 1 THEN 1 ELSE 0 END) as jumlah_opac', false);
        $builder->select('SUM(IFNULL(collections.Price, 0)) as total_harga', false);

        $this->applyFilters($builder);
        return $builder;
    }

    protected function getKinerjaUserRows(): array
    {
        $createBuilder = $this->db->table('collections');
        $createBuilder->select("collections.CreateBy as user_id, IFNULL(NULLIF(TRIM(creator.username), ''), 'Tanpa Petugas') as username, COUNT(collections.ID) as cnt", false);
        $createBuilder->join('catalogs', 'catalogs.ID = collections.Catalog_id', 'inner');
        $createBuilder->join('users as creator', 'collections.CreateBy = creator.id', 'left');
        $this->applyFilters($createBuilder, 'collections.CreateDate', false);
        $createBuilder->groupBy('collections.CreateBy, creator.username');
        $createRows = $createBuilder->get()->getResultArray();

        $updateBuilder = $this->db->table('collections');
        $updateBuilder->select("collections.UpdateBy as user_id, IFNULL(NULLIF(TRIM(updater.username), ''), 'Tanpa Petugas') as username, COUNT(collections.ID) as cnt", false);
        $updateBuilder->join('catalogs', 'catalogs.ID = collections.Catalog_id', 'inner');
        $updateBuilder->join('users as updater', 'collections.UpdateBy = updater.id', 'left');
        $updateBuilder->where('collections.UpdateBy IS NOT NULL', null, false);
        $this->applyFilters($updateBuilder, 'collections.UpdateDate', false);
        $updateBuilder->groupBy('collections.UpdateBy, updater.username');
        $updateRows = $updateBuilder->get()->getResultArray();

        $createByFilter = $this->request->getPost('createby');
        $updateByFilter = $this->request->getPost('updateby');

        $stats = [];
        foreach ($createRows as $r) {
            if ($createByFilter !== null && $createByFilter !== '' && (string) ($r['user_id'] ?? '') !== (string) $createByFilter) {
                continue;
            }
            if ($updateByFilter !== null && $updateByFilter !== '' && (string) ($r['user_id'] ?? '') !== (string) $updateByFilter) {
                continue;
            }
            $uname = (string) ($r['username'] ?? 'Tanpa Petugas');
            if (!isset($stats[$uname])) {
                $stats[$uname] = ['kelompok' => $uname, 'jumlah_dibuat' => 0, 'jumlah_diubah' => 0, 'total_kinerja' => 0];
            }
            $stats[$uname]['jumlah_dibuat'] += (int) ($r['cnt'] ?? 0);
        }

        foreach ($updateRows as $r) {
            if ($createByFilter !== null && $createByFilter !== '' && (string) ($r['user_id'] ?? '') !== (string) $createByFilter) {
                continue;
            }
            if ($updateByFilter !== null && $updateByFilter !== '' && (string) ($r['user_id'] ?? '') !== (string) $updateByFilter) {
                continue;
            }
            $uname = (string) ($r['username'] ?? 'Tanpa Petugas');
            if (!isset($stats[$uname])) {
                $stats[$uname] = ['kelompok' => $uname, 'jumlah_dibuat' => 0, 'jumlah_diubah' => 0, 'total_kinerja' => 0];
            }
            $stats[$uname]['jumlah_diubah'] += (int) ($r['cnt'] ?? 0);
        }

        foreach ($stats as &$item) {
            $item['total_kinerja'] = $item['jumlah_dibuat'] + $item['jumlah_diubah'];
        }
        unset($item);

        usort($stats, static function ($a, $b) {
            return $b['total_kinerja'] <=> $a['total_kinerja'];
        });

        return array_values($stats);
    }

    protected function applyFilters($query, ?string $forceDateCol = null, bool $applyUserFilters = true)
    {
        $dateField = $this->request->getPost('date_field');
        $dateCol   = $forceDateCol ?: ($dateField === 'update' ? 'collections.UpdateDate' : 'collections.CreateDate');

        $startDate = $this->request->getPost('start_date');
        $endDate   = $this->request->getPost('end_date');
        if ($startDate) {
            $query->where("DATE({$dateCol}) >=", $startDate);
        }
        if ($endDate) {
            $query->where("DATE({$dateCol}) <=", $endDate);
        }

        $tpStartDate = $this->request->getPost('tp_start_date');
        $tpEndDate   = $this->request->getPost('tp_end_date');
        if ($tpStartDate) {
            $query->where('DATE(collections.TanggalPengadaan) >=', $tpStartDate);
        }
        if ($tpEndDate) {
            $query->where('DATE(collections.TanggalPengadaan) <=', $tpEndDate);
        }

        $barcode = $this->request->getPost('barcode');
        if ($barcode !== null && $barcode !== '') {
            $query->groupStart()
                  ->like('collections.NomorBarcode', $barcode)
                  ->orLike('collections.NoInduk', $barcode)
                  ->groupEnd();
        }

        $title = $this->request->getPost('title');
        if ($title !== null && $title !== '') {
            $query->groupStart()
                  ->like('catalogs.Title', $title)
                  ->orLike('catalogs.ISBN', $title)
                  ->orLike('collections.CallNumber', $title)
                  ->groupEnd();
        }

        $author = $this->request->getPost('author');
        if ($author !== null && $author !== '') {
            $query->groupStart()
                  ->like('catalogs.Author', $author)
                  ->orLike('catalogs.Subject', $author)
                  ->groupEnd();
        }

        $publisher = $this->request->getPost('publisher');
        if ($publisher !== null && $publisher !== '') {
            $query->like('catalogs.Publisher', $publisher);
        }

        $publishLocation = $this->request->getPost('publishlocation');
        if ($publishLocation !== null && $publishLocation !== '') {
            $query->like('catalogs.PublishLocation', $publishLocation);
        }

        $subject = $this->request->getPost('subject');
        if ($subject !== null && $subject !== '') {
            $query->like('catalogs.Subject', $subject);
        }

        $kelasDdc = $this->request->getPost('kelas_ddc');
        if ($kelasDdc !== null && $kelasDdc !== '') {
            if ($kelasDdc === 'none') {
                $query->where("(catalogs.DeweyNo IS NULL OR TRIM(catalogs.DeweyNo) = '')", null, false);
            } else {
                $firstDigit = substr(trim($kelasDdc), 0, 1);
                $query->where("LEFT(TRIM(catalogs.DeweyNo), 1) =", $firstDigit);
            }
        }

        $statusId = $this->request->getPost('status_id');
        if ($statusId !== null && $statusId !== '') {
            $query->where('collections.Status_id', $statusId);
        }

        $sourceId = $this->request->getPost('source_id');
        if ($sourceId !== null && $sourceId !== '') {
            $query->where('collections.Source_id', $sourceId);
        }

        $categoryId = $this->request->getPost('category_id');
        if ($categoryId !== null && $categoryId !== '') {
            $query->where('collections.Category_id', $categoryId);
        }

        $location = $this->request->getPost('location');
        if ($location !== null && $location !== '') {
            $query->where('collections.Location_Library_id', $location);
        }

        $locationRuang = $this->request->getPost('location_ruang');
        if ($locationRuang !== null && $locationRuang !== '') {
            $query->where('collections.Location_id', $locationRuang);
        }

        if ($applyUserFilters) {
            $createBy = $this->request->getPost('createby');
            if ($createBy !== null && $createBy !== '') {
                $query->where('collections.CreateBy', $createBy);
            }

            $updateBy = $this->request->getPost('updateby');
            if ($updateBy !== null && $updateBy !== '') {
                $query->where('collections.UpdateBy', $updateBy);
            }
        }

        $isOpac = $this->request->getPost('is_opac');
        if ($isOpac !== null && $isOpac !== '') {
            $query->where('collections.IsOPAC', (int) $isOpac);
        }
    }

    protected function buildSelectColumns(array $selectedColumns): string
    {
        $selectFields = [];
        $columnMapping = [
            'NomorBarcode'     => 'collections.NomorBarcode',
            'TanggalPengadaan' => 'collections.TanggalPengadaan',
            'NoInduk'          => 'collections.NoInduk',
            'RFID'             => 'collections.RFID',
            'IsOPAC'           => 'collections.IsOPAC',
            'IsDRM'            => 'collections.ISDRM as IsDRM',
            'Currency'         => 'collections.Currency',
            'Price'            => 'collections.Price',
            'PriceType'        => 'collections.PriceType',
            'CreateDate'       => 'collections.CreateDate',
            'UpdateDate'       => 'collections.UpdateDate',
            'CallNumber'       => 'IFNULL(NULLIF(TRIM(collections.CallNumber), ""), catalogs.CallNumber) as CallNumber',
            'Title'            => 'catalogs.Title',
            'Author'           => 'catalogs.Author',
            'Edition'          => 'catalogs.Edition',
            'Publisher'        => 'catalogs.Publisher',
            'PublishLocation'  => 'catalogs.PublishLocation',
            'PublishYear'      => 'catalogs.PublishYear',
            'Subject'          => 'catalogs.Subject',
            'ISBN'             => 'catalogs.ISBN',
            'Languages'        => 'catalogs.Languages',
            'DeweyNo'          => 'catalogs.DeweyNo',
            'JenisSumber'      => 'sources.Name as JenisSumber',
            'BentukFisik'      => 'medias.Name as BentukFisik',
            'Kategori'         => 'categories.Name as Kategori',
            'Ketersediaan'     => 'status.Name as Ketersediaan',
            'Akses'            => 'rules.Name as Akses',
            'NamaSumber'       => 'partners.Name as NamaSumber',
            'LokasiRuang'      => 'locations.Name as LokasiRuang',
            'Perpustakaan'     => 'libraries.Name as Perpustakaan',
            'CreateBy'         => 'creator.username as CreateBy',
            'UpdateBy'         => 'updater.username as UpdateBy',
        ];

        foreach ($selectedColumns as $column) {
            if (isset($columnMapping[$column])) {
                $selectFields[] = $columnMapping[$column];
            }
        }

        return !empty($selectFields) ? implode(', ', $selectFields) : 'collections.ID';
    }

    protected function getAllColumnLabels(): array
    {
        return [
            'NomorBarcode'     => 'No. Barcode',
            'NoInduk'          => 'No. Induk',
            'Title'            => 'Judul',
            'Author'           => 'Pengarang',
            'Publisher'        => 'Penerbit',
            'PublishLocation'  => 'Tempat Terbit',
            'PublishYear'      => 'Tahun Terbit',
            'Edition'          => 'Edisi',
            'Subject'          => 'Subjek',
            'ISBN'             => 'ISBN',
            'CallNumber'       => 'No. Panggil',
            'DeweyNo'          => 'No. Dewey (DDC)',
            'Languages'        => 'Bahasa',
            'LokasiRuang'      => 'Lokasi Ruang',
            'Perpustakaan'     => 'Lokasi Perpustakaan',
            'Ketersediaan'     => 'Ketersediaan',
            'JenisSumber'      => 'Jenis Sumber',
            'NamaSumber'       => 'Nama Sumber / Mitra',
            'Kategori'         => 'Kategori',
            'BentukFisik'      => 'Bentuk Fisik',
            'Akses'            => 'Aturan Akses',
            'TanggalPengadaan' => 'Tgl Pengadaan',
            'Currency'         => 'Mata Uang',
            'Price'            => 'Harga',
            'PriceType'        => 'Satuan Harga',
            'RFID'             => 'No. RFID',
            'IsOPAC'           => 'Tampil OPAC',
            'IsDRM'            => 'Status DRM',
            'CreateBy'         => 'Dibuat Oleh',
            'CreateDate'       => 'Tgl Dibuat',
            'UpdateBy'         => 'Diubah Oleh',
            'UpdateDate'       => 'Tgl Diubah',
        ];
    }

    protected function getGroupLabels(): array
    {
        return [
            'kelas_ddc'           => 'Per Kelas Besar DDC (000-900)',
            'status'              => 'Per Status Ketersediaan',
            'lokasi_ruang'        => 'Per Lokasi Ruang',
            'lokasi_perpustakaan' => 'Per Lokasi Perpustakaan',
            'sumber'              => 'Per Jenis Sumber Perolehan',
            'kategori'            => 'Per Kategori Koleksi',
            'bentuk_fisik'        => 'Per Bentuk Fisik Media',
            'akses'               => 'Per Aturan Akses',
            'petugas'             => 'Per Petugas Input',
            'petugas_pengubah'    => 'Per Petugas Pengubah (Diubah Oleh)',
            'kinerja_user'        => 'Kinerja User (Dibuat & Diubah)',
            'tanggal'             => 'Per Tanggal Dibuat',
        ];
    }

    protected function getColumnLabel(string $column): string
    {
        $labels = $this->getAllColumnLabels();
        return $labels[$column] ?? $column;
    }

    protected function formatArrayValue(array $row, string $column): string
    {
        $value = $row[$column] ?? null;

        if (in_array($column, ['IsOPAC', 'IsDRM'], true)) {
            $isTrue = ($value === 1 || $value === '1' || $value === true || $value === "\x01");
            return $isTrue ? 'Ya' : 'Tidak';
        }

        if ($value === null || $value === '') {
            return '-';
        }

        if (in_array($column, ['CreateDate', 'UpdateDate', 'TanggalPengadaan'], true)) {
            $ts = strtotime((string) $value);
            return $ts ? date('d/m/Y', $ts) : '-';
        }

        if ($column === 'Price') {
            return is_numeric($value) ? number_format((float) $value, 0, ',', '.') : (string) $value;
        }

        $str = (string) $value;
        if (function_exists('mb_convert_encoding')) {
            $str = mb_convert_encoding($str, 'UTF-8', 'UTF-8');
        }
        return $str;
    }
}