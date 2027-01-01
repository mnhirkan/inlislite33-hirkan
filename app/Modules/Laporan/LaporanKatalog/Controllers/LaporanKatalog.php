<?php

namespace LaporanKatalog\Controllers;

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

class LaporanKatalog extends \Base\Controllers\BaseController
{
    public $auth;
    public $authorize;
    public $katalogModel;
    public $masterkelasbesarModel;
    public $userModel;
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->katalogModel = new \Katalog\Models\KatalogModel();
        $this->masterkelasbesarModel = new \MasterKelasBesar\Models\MasterKelasBesarModel();
        $this->userModel = new \User\Models\UserModel();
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

        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';

        $data = [
            'title'              => 'Laporan Katalog',
            'columns'            => $columns,
            'userOptions'        => $userOptions,
            'namaPerpustakaan'   => $namaPerpustakaan,
            'lokasiPerpustakaan' => $lokasiPerpustakaan,
            'logoBase64'         => $this->getLogoBase64(),
        ];

        return view('LaporanKatalog\Views\index', $data);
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

                $allowedSummaryCols = ['kelompok', 'jumlah_judul', 'jumlah_eksemplar', 'jumlah_opac', 'jumlah_isbn'];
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
                        'jumlah_judul'     => (int) ($row['jumlah_judul'] ?? 0),
                        'jumlah_eksemplar' => (int) ($row['jumlah_eksemplar'] ?? 0),
                        'jumlah_opac'      => (int) ($row['jumlah_opac'] ?? 0),
                        'jumlah_isbn'      => (int) ($row['jumlah_isbn'] ?? 0),
                    ];
                }

                $totalRow = [
                    'kelompok'         => 'TOTAL',
                    'jumlah_judul'     => array_sum(array_column($filteredData, 'jumlah_judul')),
                    'jumlah_eksemplar' => array_sum(array_column($filteredData, 'jumlah_eksemplar')),
                    'jumlah_opac'      => array_sum(array_column($filteredData, 'jumlah_opac')),
                    'jumlah_isbn'      => array_sum(array_column($filteredData, 'jumlah_isbn')),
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
                $validColumns = ['BIBID', 'Title', 'Author', 'Publisher', 'PublishYear', 'DeweyNo', 'JumlahEksemplar'];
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

            $totalEksemplarAll = null;
            if (in_array('JumlahEksemplar', $validColumns, true)) {
                $eksBuilder = $this->db->table('catalogs');
                $this->applyFilters($eksBuilder);
                $eksBuilder->join('collections', 'collections.Catalog_id = catalogs.ID', 'inner');
                $totalEksemplarAll = (int) $eksBuilder->countAllResults();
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
                'total_eksemplar'   => $totalEksemplarAll,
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
                    'jumlah_dibuat' => 'Katalog Dibuat',
                    'jumlah_diubah' => 'Katalog Diubah',
                    'total_kinerja' => 'Total Kinerja',
                ];
                $selectedKeys = array_keys($allSummaryCols);
            } else {
                $rows = $this->getSummaryBuilder($groupBy)->get()->getResultArray();
                $allSummaryCols = [
                    'kelompok'         => $groupLabels[$groupBy] ?? 'Kelompok',
                    'jumlah_judul'     => 'Total Judul Katalog',
                    'jumlah_eksemplar' => 'Total Eksemplar',
                    'jumlah_opac'      => 'Tampil OPAC',
                    'jumlah_isbn'      => 'Memiliki ISBN',
                ];
                $selectedKeys = array_values(array_intersect(array_keys($allSummaryCols), array_merge(['kelompok'], $selectedColumns)));
                if (count($selectedKeys) <= 1) {
                    $selectedKeys = array_keys($allSummaryCols);
                }
            }

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Ringkasan Katalog');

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
                $sheet->setCellValue($textStartCol . '3', 'LAPORAN RINGKASAN KATALOG (' . strtoupper($groupLabels[$groupBy] ?? 'KELOMPOK') . ')');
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
                    } else {
                        $val = (int) ($item[$key] ?? 0);
                        $sheet->setCellValue($colLetter . $rowNum, $val);
                        $totals[$key] += $val;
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
                $sheet->setCellValue($colLetter . $rowNum, $key === 'kelompok' ? 'TOTAL KESELURUHAN' : $totals[$key]);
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

            $fileName = 'Laporan_Ringkasan_Katalog_' . date('YmdHis') . '.xlsx';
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
            $validColumns = ['BIBID', 'Title', 'Author', 'Publisher', 'PublishYear', 'DeweyNo', 'JumlahEksemplar'];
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
        $sheet->setTitle('Detail Katalog');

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
            $sheet->setCellValue($textStartCol . '3', 'LAPORAN DETAIL DATA KATALOG');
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
        $stringForceCols = ['BIBID', 'ControlNumber', 'ISBN', 'CallNumber', 'DeweyNo', 'PublishYear', 'CreateDate', 'UpdateDate'];

        do {
            $chunkQuery = clone $builder;
            $katalogs = $chunkQuery->limit($chunkSize, $offset)->get()->getResultArray();
            if (empty($katalogs)) {
                break;
            }
            foreach ($katalogs as $katalog) {
                $sheet->setCellValue('A' . $rowNum, $no++);
                $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $colIdx = 2;
                foreach ($validColumns as $column) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    $val = $this->formatArrayValue($katalog, $column);
                    if (in_array($column, $stringForceCols, true)) {
                        $sheet->setCellValueExplicit($colLetter . $rowNum, (string) $val, DataType::TYPE_STRING);
                    } elseif ($column === 'JumlahEksemplar') {
                        $sheet->setCellValue($colLetter . $rowNum, (int) $val);
                        $sheet->getStyle($colLetter . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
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
        } while (count($katalogs) === $chunkSize);

        // Baris Footer TOTAL (sama dengan tfoot Preview)
        $hasEksemplar = in_array('JumlahEksemplar', $validColumns, true);
        $totalText = 'Total ' . number_format($totalRecords, 0, ',', '.') . ' Katalog';
        if ($hasEksemplar) {
            $eksBuilder = $this->db->table('catalogs');
            $this->applyFilters($eksBuilder);
            $eksBuilder->join('collections', 'collections.Catalog_id = catalogs.ID', 'inner');
            $totalEksemplar = (int) $eksBuilder->countAllResults();
            $totalText .= ' | ' . number_format($totalEksemplar, 0, ',', '.') . ' Eksemplar';
        }
        $sheet->mergeCells('A' . $rowNum . ':' . $lastColLetter . $rowNum);
        $sheet->setCellValue('A' . $rowNum, $totalText);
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
        $fileName = 'Laporan_Katalog_' . date('d-m-Y_His') . '.xlsx';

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
                    'jumlah_dibuat' => 'Katalog Dibuat',
                    'jumlah_diubah' => 'Katalog Diubah',
                    'total_kinerja' => 'Total Kinerja',
                ];
                $selectedKeys = array_keys($allSummaryCols);
            } else {
                $rows = $this->getSummaryBuilder($groupBy)->get()->getResultArray();
                $allSummaryCols = [
                    'kelompok'         => $groupLabels[$groupBy] ?? 'Kelompok',
                    'jumlah_judul'     => 'Total Judul Katalog',
                    'jumlah_eksemplar' => 'Total Eksemplar',
                    'jumlah_opac'      => 'Tampil OPAC',
                    'jumlah_isbn'      => 'Memiliki ISBN',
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

            $html .= '<h3 class="report-title">LAPORAN RINGKASAN KATALOG (' . esc(strtoupper($groupLabels[$groupBy] ?? 'KELOMPOK')) . ')</h3>';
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
            $dompdf->stream('Laporan_Ringkasan_Katalog_' . date('d-m-Y_His') . '.pdf', ['Attachment' => true]);
            exit();
        }

        // ===================== PDF DETAIL =====================
        $validColumns = array_values(array_intersect($selectedColumns, array_keys($this->getAllColumnLabels())));
        if (empty($validColumns)) {
            $validColumns = ['BIBID', 'Title', 'Author', 'Publisher', 'PublishYear', 'DeweyNo', 'JumlahEksemplar'];
        }
        $builder = $this->getDetailBuilder($validColumns);
        $totalRecords = (clone $builder)->countAllResults(false);

        $maxRecords = 5000;
        if ($totalRecords > $maxRecords) {
            return redirect()->back()->with('error',
                "Jumlah data terlalu besar ({$totalRecords} baris). Maksimum export PDF adalah {$maxRecords} baris. Silakan gunakan filter yang lebih spesifik atau gunakan Export Excel."
            );
        }

        $katalogs = $builder->get()->getResultArray();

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
        $html .= '<h3 class="report-title">LAPORAN DETAIL DATA KATALOG</h3>';

        $html .= '<table><thead><tr><th style="text-align:center;">No</th>';
        foreach ($validColumns as $col) {
            $align = ($col === 'JumlahEksemplar') ? 'text-align:center;' : '';
            $html .= '<th style="' . $align . '">' . esc($this->getColumnLabel($col)) . '</th>';
        }
        $html .= '</tr></thead><tbody>';

        $no = 1;
        foreach ($katalogs as $katalog) {
            $html .= '<tr><td style="text-align:center;">' . $no++ . '</td>';
            foreach ($validColumns as $col) {
                $val = $this->formatArrayValue($katalog, $col);
                if ($col === 'JumlahEksemplar') {
                    $html .= '<td style="text-align:center;">' . number_format((int) $val, 0, ',', '.') . '</td>';
                } else {
                    $html .= '<td>' . esc($val) . '</td>';
                }
            }
            $html .= '</tr>';
        }

        $hasEksemplar = in_array('JumlahEksemplar', $validColumns, true);
        $totalText = 'Total ' . number_format($totalRecords, 0, ',', '.') . ' Katalog';
        if ($hasEksemplar) {
            $eksBuilder = $this->db->table('catalogs');
            $this->applyFilters($eksBuilder);
            $eksBuilder->join('collections', 'collections.Catalog_id = catalogs.ID', 'inner');
            $totalEksemplar = (int) $eksBuilder->countAllResults();
            $totalText .= ' &nbsp;|&nbsp; ' . number_format($totalEksemplar, 0, ',', '.') . ' Eksemplar';
        }
        $html .= '</tbody><tfoot><tr><td colspan="' . (count($validColumns) + 1) . '">' . $totalText . '</td></tr></tfoot></table>';
        $html .= '</body></html>';

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', count($validColumns) > 6 ? 'landscape' : 'portrait');
        $dompdf->render();

        $fileName = 'Laporan_Katalog_' . date('d-m-Y_His') . '.pdf';
        $dompdf->stream($fileName, ['Attachment' => true]);
        exit();
    }

    protected function getDetailBuilder(array $selectedColumns)
    {
        $builder = $this->db->table('catalogs');
        $builder->select($this->buildSelectColumns($selectedColumns));
        $builder->join('users as creator', 'catalogs.CreateBy = creator.id', 'left');
        $builder->join('users as updater', 'catalogs.UpdateBy = updater.id', 'left');
        $this->applyFilters($builder);
        $builder->orderBy('catalogs.CreateDate', 'DESC');
        return $builder;
    }

    protected function getSummaryBuilder(string $groupBy = 'kelas_ddc')
    {
        $builder = $this->db->table('catalogs');
        $builder->join('users as creator', 'catalogs.CreateBy = creator.id', 'left');
        $builder->join('users as updater', 'catalogs.UpdateBy = updater.id', 'left');
        $builder->join('(SELECT Catalog_id, COUNT(*) as eks_count FROM collections GROUP BY Catalog_id) col_stat', 'col_stat.Catalog_id = catalogs.ID', 'left');

        switch ($groupBy) {
            case 'tahun_terbit':
                $builder->select("IFNULL(NULLIF(TRIM(catalogs.PublishYear), ''), 'Tanpa Tahun') as kelompok", false);
                $builder->groupBy("IFNULL(NULLIF(TRIM(catalogs.PublishYear), ''), 'Tanpa Tahun')");
                $builder->orderBy('kelompok', 'DESC');
                break;
            case 'penerbit':
                $builder->select("IFNULL(NULLIF(TRIM(catalogs.Publisher), ''), 'Tanpa Penerbit') as kelompok", false);
                $builder->groupBy("IFNULL(NULLIF(TRIM(catalogs.Publisher), ''), 'Tanpa Penerbit')");
                $builder->orderBy('jumlah_judul', 'DESC');
                break;
            case 'bahasa':
                $builder->select("IFNULL(NULLIF(TRIM(catalogs.Languages), ''), 'Tanpa Bahasa') as kelompok", false);
                $builder->groupBy("IFNULL(NULLIF(TRIM(catalogs.Languages), ''), 'Tanpa Bahasa')");
                $builder->orderBy('jumlah_judul', 'DESC');
                break;
            case 'petugas':
                $builder->select("IFNULL(NULLIF(TRIM(creator.username), ''), 'Tanpa Petugas') as kelompok", false);
                $builder->groupBy('catalogs.CreateBy, creator.username');
                $builder->orderBy('jumlah_judul', 'DESC');
                break;
            case 'petugas_pengubah':
                $builder->select("IFNULL(NULLIF(TRIM(updater.username), ''), 'Belum Pernah Diubah') as kelompok", false);
                $builder->groupBy('catalogs.UpdateBy, updater.username');
                $builder->orderBy('jumlah_judul', 'DESC');
                break;
            case 'tanggal':
                $builder->select("IFNULL(DATE(catalogs.CreateDate), 'Tanpa Tanggal') as kelompok", false);
                $builder->groupBy('DATE(catalogs.CreateDate)');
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

        $builder->select('COUNT(catalogs.ID) as jumlah_judul', false);
        $builder->select('IFNULL(SUM(col_stat.eks_count), 0) as jumlah_eksemplar', false);
        $builder->select('SUM(CASE WHEN catalogs.IsOPAC = 1 THEN 1 ELSE 0 END) as jumlah_opac', false);
        $builder->select("SUM(CASE WHEN catalogs.ISBN IS NOT NULL AND TRIM(catalogs.ISBN) != '' THEN 1 ELSE 0 END) as jumlah_isbn", false);

        $this->applyFilters($builder);
        return $builder;
    }

    protected function getKinerjaUserRows(): array
    {
        $createBuilder = $this->db->table('catalogs');
        $createBuilder->select("catalogs.CreateBy as user_id, IFNULL(NULLIF(TRIM(creator.username), ''), 'Tanpa Petugas') as username, COUNT(catalogs.ID) as cnt", false);
        $createBuilder->join('users as creator', 'catalogs.CreateBy = creator.id', 'left');
        $this->applyFilters($createBuilder, 'catalogs.CreateDate', false);
        $createBuilder->groupBy('catalogs.CreateBy, creator.username');
        $createRows = $createBuilder->get()->getResultArray();

        $updateBuilder = $this->db->table('catalogs');
        $updateBuilder->select("catalogs.UpdateBy as user_id, IFNULL(NULLIF(TRIM(updater.username), ''), 'Tanpa Petugas') as username, COUNT(catalogs.ID) as cnt", false);
        $updateBuilder->join('users as updater', 'catalogs.UpdateBy = updater.id', 'left');
        $updateBuilder->where('catalogs.UpdateBy IS NOT NULL', null, false);
        $this->applyFilters($updateBuilder, 'catalogs.UpdateDate', false);
        $updateBuilder->groupBy('catalogs.UpdateBy, updater.username');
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
        $dateCol   = $forceDateCol ?: ($dateField === 'update' ? 'catalogs.UpdateDate' : 'catalogs.CreateDate');

        $startDate = $this->request->getPost('start_date');
        $endDate   = $this->request->getPost('end_date');
        if ($startDate) {
            $query->where("DATE({$dateCol}) >=", $startDate);
        }
        if ($endDate) {
            $query->where("DATE({$dateCol}) <=", $endDate);
        }

        $title = $this->request->getPost('title');
        if ($title !== null && $title !== '') {
            $query->like('catalogs.Title', $title);
        }

        $author = $this->request->getPost('author');
        if ($author !== null && $author !== '') {
            $query->like('catalogs.Author', $author);
        }

        $subject = $this->request->getPost('subject');
        if ($subject !== null && $subject !== '') {
            $query->like('catalogs.Subject', $subject);
        }

        $publisher = $this->request->getPost('publisher');
        if ($publisher !== null && $publisher !== '') {
            $query->like('catalogs.Publisher', $publisher);
        }

        $publishLocation = $this->request->getPost('publishlocation');
        if ($publishLocation !== null && $publishLocation !== '') {
            $query->like('catalogs.PublishLocation', $publishLocation);
        }

        $publishYear = $this->request->getPost('publish_year');
        if ($publishYear !== null && $publishYear !== '') {
            $query->like('catalogs.PublishYear', $publishYear);
        }

        $languages = $this->request->getPost('languages');
        if ($languages !== null && $languages !== '') {
            $query->like('catalogs.Languages', $languages);
        }

        $isOpac = $this->request->getPost('is_opac');
        if ($isOpac !== null && $isOpac !== '') {
            $query->where('catalogs.IsOPAC', (int) $isOpac);
        }

        if ($applyUserFilters) {
            $createBy = $this->request->getPost('createby');
            if ($createBy !== null && $createBy !== '') {
                $query->where('catalogs.CreateBy', $createBy);
            }

            $updateBy = $this->request->getPost('updateby');
            if ($updateBy !== null && $updateBy !== '') {
                $query->where('catalogs.UpdateBy', $updateBy);
            }
        }

        $kelasDdc = $this->request->getPost('kelas_ddc');
        if ($kelasDdc === null || $kelasDdc === '') {
            $kelasDdc = $this->request->getPost('masterkelasbesar_id');
        }
        if ($kelasDdc !== null && $kelasDdc !== '') {
            $firstDigit = substr(trim((string) $kelasDdc), 0, 1);
            if ($firstDigit !== '' && ctype_digit($firstDigit)) {
                $query->where('LEFT(TRIM(catalogs.DeweyNo), 1) =', $firstDigit);
            } else {
                $query->like('catalogs.DeweyNo', $kelasDdc);
            }
        }
    }

    protected function buildSelectColumns(array $selectedColumns): string
    {
        $selectFields = [];
        foreach ($selectedColumns as $column) {
            if ($column === 'JumlahEksemplar') {
                $selectFields[] = '(SELECT COUNT(1) FROM collections WHERE collections.Catalog_id = catalogs.ID) as JumlahEksemplar';
            } elseif ($column === 'CreateBy') {
                $selectFields[] = 'creator.username as CreateBy';
            } elseif ($column === 'UpdateBy') {
                $selectFields[] = 'updater.username as UpdateBy';
            } else {
                $selectFields[] = 'catalogs.' . $column;
            }
        }
        return implode(', ', $selectFields);
    }

    protected function getGroupLabels(): array
    {
        return [
            'kelas_ddc'        => 'Per Kelas DDC',
            'tahun_terbit'     => 'Per Tahun Terbit',
            'penerbit'         => 'Per Penerbit',
            'bahasa'           => 'Per Bahasa',
            'petugas'          => 'Per Petugas Input',
            'petugas_pengubah' => 'Per Petugas Pengubah (Diubah Oleh)',
            'kinerja_user'     => 'Kinerja User (Dibuat & Diubah)',
            'tanggal'          => 'Per Tanggal Input',
        ];
    }

    protected function getAllColumnLabels(): array
    {
        return [
            'BIBID'               => 'BIB ID',
            'ControlNumber'       => 'No. Kontrol',
            'Title'               => 'Judul',
            'Author'              => 'Pengarang',
            'Edition'             => 'Edisi',
            'Publisher'           => 'Penerbit',
            'PublishLocation'     => 'Tempat Terbit',
            'PublishYear'         => 'Tahun Terbit',
            'Subject'             => 'Subjek',
            'PhysicalDescription' => 'Deskripsi Fisik',
            'ISBN'                => 'ISBN',
            'CallNumber'          => 'No. Panggil',
            'DeweyNo'             => 'Kelas DDC',
            'JumlahEksemplar'     => 'Jumlah Eksemplar',
            'Languages'           => 'Bahasa',
            'Note'                => 'Abstrak',
            'IsOPAC'              => 'Status OPAC',
            'IsBNI'               => 'Status BNI',
            'IsKIN'               => 'Status KIN',
            'IsRDA'               => 'Status RDA',
            'CreateBy'            => 'Dibuat Oleh',
            'CreateDate'          => 'Tanggal Dibuat',
            'UpdateBy'            => 'Diubah Oleh',
            'UpdateDate'          => 'Tanggal Diubah',
        ];
    }

    protected function getColumnLabel(string $column): string
    {
        $labels = $this->getAllColumnLabels();
        return $labels[$column] ?? $column;
    }

    protected function formatArrayValue(array $katalog, string $column)
    {
        $value = $katalog[$column] ?? '';
        if ($column === 'JumlahEksemplar') {
            return (int) $value;
        }
        if (in_array($column, ['IsOPAC', 'IsBNI', 'IsKIN', 'IsRDA'], true)) {
            $isTrue = ($value === 1 || $value === '1' || $value === true || $value === "\x01");
            return $isTrue ? 'Ya' : 'Tidak';
        }
        if (in_array($column, ['CreateDate', 'UpdateDate'], true) && $value) {
            return date('d-m-Y', strtotime((string) $value));
        }
        if ($value === null || $value === '') {
            return '-';
        }
        $str = (string) $value;
        if (function_exists('mb_convert_encoding')) {
            $str = mb_convert_encoding($str, 'UTF-8', 'UTF-8');
        }
        return $str;
    }
}