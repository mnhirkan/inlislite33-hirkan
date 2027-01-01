<?php

namespace LaporanAnggota\Controllers;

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

class LaporanAnggota extends \Base\Controllers\BaseController
{
    public $auth;
    public $authorize;
    public $anggotaModel;
    public $userModel;
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->anggotaModel = new \Anggota\Models\AnggotaModel();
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

        $educationOptions = $this->db->table('master_pendidikan')
            ->select('id, Nama')
            ->orderBy('Nama', 'ASC')
            ->get()
            ->getResult();

        $genderOptions = $this->db->table('jenis_kelamin')
            ->select('ID as id, Name')
            ->orderBy('Name', 'ASC')
            ->get()
            ->getResult();

        $memberTypeOptions = $this->db->table('jenis_anggota')
            ->select('id, jenisanggota')
            ->orderBy('jenisanggota', 'ASC')
            ->get()
            ->getResult();

        $userOptions = $this->userModel->select('id, username')
            ->where('active', 1)
            ->whereNotIn('category', ['anggota'])
            ->orderBy('username', 'ASC')
            ->findAll();

        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';

        $data = [
            'title'              => 'Laporan Anggota',
            'columns'            => $columns,
            'educationOptions'   => $educationOptions,
            'genderOptions'      => $genderOptions,
            'memberTypeOptions'  => $memberTypeOptions,
            'userOptions'        => $userOptions,
            'namaPerpustakaan'   => $namaPerpustakaan,
            'lokasiPerpustakaan' => $lokasiPerpustakaan,
            'logoBase64'         => $this->getLogoBase64(),
        ];

        return view('LaporanAnggota\Views\index', $data);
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
            $groupBy    = $this->request->getPost('group_by') ?: 'jenis_anggota';
            $page       = max(1, (int) ($this->request->getPost('page') ?: 1));
            $perPageRaw = $this->request->getPost('per_page') ?: 25;
            $perPage    = ($perPageRaw === 'all') ? 500 : max(10, min(500, (int) $perPageRaw));

            // ===================== ANGGOTA AKTIF PINJAM =====================
            if ($reportType === 'aktif_pinjam') {
                $allowedActiveCols = array_keys($this->getActiveBorrowerColumnLabels());
                $activeCols = array_values(array_intersect($allowedActiveCols, $columns));
                if (empty($activeCols)) {
                    $activeCols = $allowedActiveCols;
                }

                $builder  = $this->getActiveBorrowerBuilder();
                $subSql   = (clone $builder)->getCompiledSelect(false);
                $statRow  = $this->db->query(
                    "SELECT COUNT(*) as total_rows, COALESCE(SUM(jumlah_transaksi), 0) as sum_transaksi, COALESCE(SUM(jumlah_eksemplar), 0) as sum_eksemplar FROM ({$subSql}) as _sub"
                )->getRowArray() ?: [];

                $totalAll       = (int) ($statRow['total_rows'] ?? 0);
                $totalTransaksi = (int) ($statRow['sum_transaksi'] ?? 0);
                $totalEksemplar = (int) ($statRow['sum_eksemplar'] ?? 0);

                $totalPages = max(1, (int) ceil($totalAll / $perPage));
                if ($page > $totalPages) {
                    $page = $totalPages;
                }
                $offset  = ($page - 1) * $perPage;
                $allRows = $builder->limit($perPage, $offset)->get()->getResultArray();

                $formatted = [];
                foreach ($allRows as $row) {
                    $formatted[] = [
                        'MemberNo'         => $this->cleanUtf8($row['MemberNo'] ?? '-'),
                        'Fullname'         => $this->cleanUtf8($row['Fullname'] ?? '-'),
                        'JenisAnggota'     => $this->cleanUtf8($row['JenisAnggota'] ?? '-'),
                        'InstitutionName'  => $this->cleanUtf8($row['InstitutionName'] ?? '-'),
                        'Phone'            => $this->cleanUtf8($row['Phone'] ?? '-'),
                        'jumlah_transaksi' => (int) ($row['jumlah_transaksi'] ?? 0),
                        'jumlah_eksemplar' => (int) ($row['jumlah_eksemplar'] ?? 0),
                        'pinjam_terakhir'  => !empty($row['pinjam_terakhir']) && strtotime($row['pinjam_terakhir'])
                            ? date('d/m/Y', strtotime($row['pinjam_terakhir']))
                            : '-',
                    ];
                }

                return $this->response->setJSON([
                    'status'            => 'success',
                    'report_type'       => 'aktif_pinjam',
                    'server_pagination' => true,
                    'page'              => $page,
                    'per_page'          => $perPage,
                    'total_pages'       => $totalPages,
                    'start_no'          => $offset,
                    'data'              => $formatted,
                    'columns'           => $activeCols,
                    'total'             => count($formatted),
                    'total_all'         => $totalAll,
                    'totals'            => [
                        'jumlah_transaksi' => $totalTransaksi,
                        'jumlah_eksemplar' => $totalEksemplar,
                    ],
                ]);
            }

            // ===================== RINGKASAN =====================
            if ($reportType === 'ringkasan') {
                $builder = $this->getSummaryBuilder($groupBy);
                $rows = $builder->get()->getResultArray();

                $allowedSummaryCols = ['kelompok', 'jumlah_anggota', 'anggota_aktif', 'punya_pinjaman', 'total_pinjaman'];
                $summaryCols = array_values(array_intersect($allowedSummaryCols, array_merge(['kelompok'], $columns)));
                if (count($summaryCols) <= 1) {
                    $summaryCols = $allowedSummaryCols;
                }

                $filteredData = [];
                foreach ($rows as $row) {
                    $filteredData[] = [
                        'kelompok'       => $this->cleanUtf8($row['kelompok'] ?? '-'),
                        'jumlah_anggota' => (int) ($row['jumlah_anggota'] ?? 0),
                        'anggota_aktif'  => (int) ($row['anggota_aktif'] ?? 0),
                        'punya_pinjaman' => (int) ($row['punya_pinjaman'] ?? 0),
                        'total_pinjaman' => (int) ($row['total_pinjaman'] ?? 0),
                    ];
                }

                $totalRow = [
                    'kelompok'       => 'TOTAL KESELURUHAN',
                    'jumlah_anggota' => array_sum(array_column($filteredData, 'jumlah_anggota')),
                    'anggota_aktif'  => array_sum(array_column($filteredData, 'anggota_aktif')),
                    'punya_pinjaman' => array_sum(array_column($filteredData, 'punya_pinjaman')),
                    'total_pinjaman' => array_sum(array_column($filteredData, 'total_pinjaman')),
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
            $validColumns = array_values(array_intersect($columns, array_keys($this->getAllColumnLabels())));
            if (empty($validColumns)) {
                $validColumns = ['MemberNo', 'Fullname', 'JenisKelamin', 'JenisAnggota', 'Pendidikan', 'InstitutionName', 'Phone', 'City', 'RegisterDate'];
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
        $groupBy            = $this->request->getPost('group_by') ?: 'jenis_anggota';
        $showKop            = $this->request->getPost('show_kop') !== '0';
        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
        $logoFilePath       = $this->getLogoFilePath();

        // ===================== EXPORT EXCEL ANGGOTA AKTIF PINJAM =====================
        if ($reportType === 'aktif_pinjam') {
            $allActiveCols = $this->getActiveBorrowerColumnLabels();
            $selectedKeys  = array_values(array_intersect(array_keys($allActiveCols), $selectedColumns));
            if (empty($selectedKeys)) {
                $selectedKeys = array_keys($allActiveCols);
            }

            $rows = $this->getActiveBorrowerBuilder()->limit(1000)->get()->getResultArray();

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Anggota Aktif Pinjam');

            $totalColsCount = count($selectedKeys) + 1;
            $lastColLetter  = Coordinate::stringFromColumnIndex($totalColsCount);

            $headerRow = $this->renderExcelKop(
                $sheet,
                $showKop,
                $logoFilePath,
                $namaPerpustakaan,
                $lokasiPerpustakaan,
                'LAPORAN PERINGKAT ANGGOTA AKTIF MEMINJAM',
                $lastColLetter
            );

            $sheet->setCellValue('A' . $headerRow, 'No');
            $colIdx = 2;
            foreach ($selectedKeys as $key) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                $sheet->setCellValue($colLetter . $headerRow, $allActiveCols[$key]);
                $colIdx++;
            }
            $sheet->getStyle('A' . $headerRow . ':' . $lastColLetter . $headerRow)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FF1E293B']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF3F4F6']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
            ]);
            $sheet->getStyle('A' . $headerRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $rowNum = $headerRow + 1;
            $no = 1;
            $totalTransaksi = 0;
            $totalEksemplar = 0;
            foreach ($rows as $item) {
                $sheet->setCellValue('A' . $rowNum, $no++);
                $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $colIdx = 2;
                foreach ($selectedKeys as $key) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    if ($key === 'jumlah_transaksi') {
                        $val = (int) ($item['jumlah_transaksi'] ?? 0);
                        $totalTransaksi += $val;
                        $sheet->setCellValue($colLetter . $rowNum, $val);
                    } elseif ($key === 'jumlah_eksemplar') {
                        $val = (int) ($item['jumlah_eksemplar'] ?? 0);
                        $totalEksemplar += $val;
                        $sheet->setCellValue($colLetter . $rowNum, $val);
                    } elseif ($key === 'pinjam_terakhir') {
                        $val = !empty($item['pinjam_terakhir']) && strtotime($item['pinjam_terakhir'])
                            ? date('d/m/Y', strtotime($item['pinjam_terakhir']))
                            : '-';
                        $sheet->setCellValueExplicit($colLetter . $rowNum, $val, DataType::TYPE_STRING);
                    } else {
                        $val = $this->cleanUtf8($item[$key] ?? '-');
                        $sheet->setCellValueExplicit($colLetter . $rowNum, $val, DataType::TYPE_STRING);
                    }
                    $colIdx++;
                }
                $rowNum++;
            }

            // Footer TOTAL
            $sheet->setCellValue('A' . $rowNum, '');
            $colIdx = 2;
            $firstColSet = false;
            foreach ($selectedKeys as $key) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                if (!$firstColSet) {
                    $sheet->setCellValue($colLetter . $rowNum, 'TOTAL (' . count($rows) . ' Anggota)');
                    $firstColSet = true;
                } elseif ($key === 'jumlah_transaksi') {
                    $sheet->setCellValue($colLetter . $rowNum, $totalTransaksi);
                } elseif ($key === 'jumlah_eksemplar') {
                    $sheet->setCellValue($colLetter . $rowNum, $totalEksemplar);
                } else {
                    $sheet->setCellValue($colLetter . $rowNum, '');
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

            $fileName = 'Laporan_Anggota_Aktif_Pinjam_' . date('YmdHis') . '.xlsx';
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $fileName . '"');
            header('Cache-Control: max-age=0');
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            exit();
        }

        // ===================== EXPORT EXCEL RINGKASAN =====================
        if ($reportType === 'ringkasan') {
            $rows = $this->getSummaryBuilder($groupBy)->get()->getResultArray();
            $groupLabels = $this->getGroupLabels();
            $allSummaryCols = [
                'kelompok'       => $groupLabels[$groupBy] ?? 'Kelompok',
                'jumlah_anggota' => 'Total Anggota',
                'anggota_aktif'  => 'Keanggotaan Aktif',
                'punya_pinjaman' => 'Pernah Meminjam',
                'total_pinjaman' => 'Total Transaksi Pinjam',
            ];
            $selectedKeys = array_values(array_intersect(array_keys($allSummaryCols), array_merge(['kelompok'], $selectedColumns)));
            if (count($selectedKeys) <= 1) {
                $selectedKeys = array_keys($allSummaryCols);
            }

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Ringkasan Anggota');

            $totalColsCount = count($selectedKeys) + 1;
            $lastColLetter  = Coordinate::stringFromColumnIndex($totalColsCount);

            $headerRow = $this->renderExcelKop(
                $sheet,
                $showKop,
                $logoFilePath,
                $namaPerpustakaan,
                $lokasiPerpustakaan,
                'LAPORAN RINGKASAN ANGGOTA (' . strtoupper($groupLabels[$groupBy] ?? 'KELOMPOK') . ')',
                $lastColLetter
            );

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
                        $kel = $this->cleanUtf8($item['kelompok'] ?? '-');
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

            $fileName = 'Laporan_Ringkasan_Anggota_' . date('YmdHis') . '.xlsx';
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
            $validColumns = ['MemberNo', 'Fullname', 'JenisKelamin', 'JenisAnggota', 'Pendidikan', 'InstitutionName', 'Phone', 'City', 'RegisterDate'];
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
        $sheet->setTitle('Detail Anggota');

        $totalColsCount = count($validColumns) + 1;
        $lastColLetter  = Coordinate::stringFromColumnIndex($totalColsCount);

        $headerRow = $this->renderExcelKop(
            $sheet,
            $showKop,
            $logoFilePath,
            $namaPerpustakaan,
            $lokasiPerpustakaan,
            'LAPORAN DETAIL DATA ANGGOTA',
            $lastColLetter
        );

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
        $stringForceCols = ['MemberNo', 'IdentityNo', 'Phone', 'RT', 'RW', 'DateOfBirth', 'RegisterDate', 'EndDate'];

        do {
            $chunkQuery = clone $builder;
            $members = $chunkQuery->limit($chunkSize, $offset)->get()->getResultArray();
            if (empty($members)) {
                break;
            }
            foreach ($members as $member) {
                $sheet->setCellValue('A' . $rowNum, $no++);
                $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $colIdx = 2;
                foreach ($validColumns as $column) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    $val = $this->formatArrayValue($member, $column);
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
        } while (count($members) === $chunkSize);

        $sheet->mergeCells('A' . $rowNum . ':' . $lastColLetter . $rowNum);
        $sheet->setCellValue('A' . $rowNum, 'Total ' . number_format($totalRecords, 0, ',', '.') . ' baris anggota');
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
        $fileName = 'Laporan_Anggota_' . date('d-m-Y_His') . '.xlsx';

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
        $groupBy            = $this->request->getPost('group_by') ?: 'jenis_anggota';
        $showKop            = $this->request->getPost('show_kop') !== '0';
        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
        $logoBase64         = $this->getLogoBase64();

        // ===================== PDF ANGGOTA AKTIF PINJAM =====================
        if ($reportType === 'aktif_pinjam') {
            $allActiveCols = $this->getActiveBorrowerColumnLabels();
            $selectedKeys  = array_values(array_intersect(array_keys($allActiveCols), $selectedColumns));
            if (empty($selectedKeys)) {
                $selectedKeys = array_keys($allActiveCols);
            }

            $rows = $this->getActiveBorrowerBuilder()->limit(1000)->get()->getResultArray();

            $html = $this->buildPdfHeader($showKop, $logoBase64, $namaPerpustakaan, $lokasiPerpustakaan, 'LAPORAN PERINGKAT ANGGOTA AKTIF MEMINJAM', '9px');
            $html .= '<table><thead><tr><th width="30" style="text-align:center;">No</th>';
            foreach ($selectedKeys as $key) {
                $html .= '<th>' . esc($allActiveCols[$key]) . '</th>';
            }
            $html .= '</tr></thead><tbody>';

            $no = 1;
            $totalTransaksi = 0;
            $totalEksemplar = 0;
            foreach ($rows as $item) {
                $html .= '<tr><td style="text-align:center;">' . $no++ . '</td>';
                foreach ($selectedKeys as $key) {
                    if ($key === 'jumlah_transaksi') {
                        $val = (int) ($item['jumlah_transaksi'] ?? 0);
                        $totalTransaksi += $val;
                        $html .= '<td>' . number_format($val, 0, ',', '.') . '</td>';
                    } elseif ($key === 'jumlah_eksemplar') {
                        $val = (int) ($item['jumlah_eksemplar'] ?? 0);
                        $totalEksemplar += $val;
                        $html .= '<td>' . number_format($val, 0, ',', '.') . '</td>';
                    } elseif ($key === 'pinjam_terakhir') {
                        $val = !empty($item['pinjam_terakhir']) && strtotime($item['pinjam_terakhir'])
                            ? date('d/m/Y', strtotime($item['pinjam_terakhir']))
                            : '-';
                        $html .= '<td>' . esc($val) . '</td>';
                    } else {
                        $html .= '<td>' . esc($this->cleanUtf8($item[$key] ?? '-')) . '</td>';
                    }
                }
                $html .= '</tr>';
            }

            $html .= '</tbody><tfoot><tr><td></td>';
            $firstColSet = false;
            foreach ($selectedKeys as $key) {
                if (!$firstColSet) {
                    $html .= '<td>TOTAL (' . count($rows) . ' Anggota)</td>';
                    $firstColSet = true;
                } elseif ($key === 'jumlah_transaksi') {
                    $html .= '<td>' . number_format($totalTransaksi, 0, ',', '.') . '</td>';
                } elseif ($key === 'jumlah_eksemplar') {
                    $html .= '<td>' . number_format($totalEksemplar, 0, ',', '.') . '</td>';
                } else {
                    $html .= '<td></td>';
                }
            }
            $html .= '</tr></tfoot></table></body></html>';

            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true);
            $options->set('defaultFont', 'Arial');
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream('Laporan_Anggota_Aktif_Pinjam_' . date('d-m-Y_His') . '.pdf', ['Attachment' => true]);
            exit();
        }

        // ===================== PDF RINGKASAN =====================
        if ($reportType === 'ringkasan') {
            $rows = $this->getSummaryBuilder($groupBy)->get()->getResultArray();
            $groupLabels = $this->getGroupLabels();
            $allSummaryCols = [
                'kelompok'       => $groupLabels[$groupBy] ?? 'Kelompok',
                'jumlah_anggota' => 'Total Anggota',
                'anggota_aktif'  => 'Keanggotaan Aktif',
                'punya_pinjaman' => 'Pernah Meminjam',
                'total_pinjaman' => 'Total Transaksi Pinjam',
            ];
            $selectedKeys = array_values(array_intersect(array_keys($allSummaryCols), array_merge(['kelompok'], $selectedColumns)));
            if (count($selectedKeys) <= 1) {
                $selectedKeys = array_keys($allSummaryCols);
            }

            $html = $this->buildPdfHeader($showKop, $logoBase64, $namaPerpustakaan, $lokasiPerpustakaan, 'LAPORAN RINGKASAN ANGGOTA (' . strtoupper($groupLabels[$groupBy] ?? 'KELOMPOK') . ')', '9.5px');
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
                        $html .= '<td>' . esc($this->cleanUtf8($item['kelompok'] ?? '-')) . '</td>';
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
            $dompdf->stream('Laporan_Ringkasan_Anggota_' . date('d-m-Y_His') . '.pdf', ['Attachment' => true]);
            exit();
        }

        // ===================== PDF DETAIL =====================
        $validColumns = array_values(array_intersect($selectedColumns, array_keys($this->getAllColumnLabels())));
        if (empty($validColumns)) {
            $validColumns = ['MemberNo', 'Fullname', 'JenisKelamin', 'JenisAnggota', 'Pendidikan', 'InstitutionName', 'Phone', 'City', 'RegisterDate'];
        }
        $builder = $this->getDetailBuilder($validColumns);
        $totalRecords = (clone $builder)->countAllResults(false);

        $maxRecords = 5000;
        if ($totalRecords > $maxRecords) {
            return redirect()->back()->with('error',
                "Jumlah data terlalu besar ({$totalRecords} baris). Maksimum export PDF adalah {$maxRecords} baris. Silakan gunakan filter yang lebih spesifik atau gunakan Export Excel."
            );
        }

        $members = $builder->get()->getResultArray();

        $html = $this->buildPdfHeader($showKop, $logoBase64, $namaPerpustakaan, $lokasiPerpustakaan, 'LAPORAN DETAIL DATA ANGGOTA', '7.5px');
        $html .= '<table><thead><tr><th style="text-align:center;">No</th>';
        foreach ($validColumns as $col) {
            $html .= '<th>' . esc($this->getColumnLabel($col)) . '</th>';
        }
        $html .= '</tr></thead><tbody>';

        $no = 1;
        foreach ($members as $member) {
            $html .= '<tr><td style="text-align:center;">' . $no++ . '</td>';
            foreach ($validColumns as $col) {
                $html .= '<td>' . esc($this->formatArrayValue($member, $col)) . '</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</tbody><tfoot><tr><td colspan="' . (count($validColumns) + 1) . '">Total ' . number_format($totalRecords, 0, ',', '.') . ' baris anggota</td></tr></tfoot></table></body></html>';

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', count($validColumns) > 6 ? 'landscape' : 'portrait');
        $dompdf->render();

        $fileName = 'Laporan_Anggota_' . date('d-m-Y_His') . '.pdf';
        $dompdf->stream($fileName, ['Attachment' => true]);
        exit();
    }

    protected function renderExcelKop($sheet, bool $showKop, string $logoFilePath, string $namaPerpustakaan, string $lokasiPerpustakaan, string $reportTitle, string $lastColLetter): int
    {
        if (!$showKop) {
            return 1;
        }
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
        $sheet->setCellValue($textStartCol . '3', $reportTitle);
        $sheet->getStyle($textStartCol . '3')->getFont()->setBold(true)->setSize(11);

        $sheet->getStyle('A3:' . $lastColLetter . '3')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_MEDIUM);
        return 5;
    }

    protected function buildPdfHeader(bool $showKop, string $logoBase64, string $namaPerpustakaan, string $lokasiPerpustakaan, string $reportTitle, string $tableFontSize = '8px'): string
    {
        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
            body { font-family: Arial, sans-serif; font-size: 9px; margin: 0; }
            .kop { display: flex; align-items: center; border-bottom: 2px solid #333; padding-bottom: 8px; margin-bottom: 10px; }
            .kop img { max-height: 55px; max-width: 110px; margin-right: 12px; }
            .kop-text h2 { margin: 0; font-size: 13px; text-transform: uppercase; }
            .kop-text p { margin: 2px 0 0; font-size: 9px; color: #555; }
            h3.report-title { text-align: center; font-size: 11.5px; margin: 6px 0 10px; }
            table { width: 100%; border-collapse: collapse; font-size: ' . $tableFontSize . '; }
            th { background-color: #f3f4f6; color: #1e293b; padding: 4px 6px; text-align: left; border: 1px solid #cbd5e1; font-weight: bold; }
            td { padding: 3.5px 6px; border: 1px solid #e2e8f0; vertical-align: top; }
            tr:nth-child(even) td { background-color: #f8fafc; }
            tfoot td { background-color: #fff3ee; font-weight: bold; border: 1px solid #cbd5e1; padding: 4px 6px; }
        </style></head><body>';

        if ($showKop) {
            $html .= '<div class="kop">';
            if ($logoBase64) {
                $html .= '<img src="' . $logoBase64 . '" alt="Logo">';
            }
            $html .= '<div class="kop-text"><h2>' . esc($namaPerpustakaan) . '</h2>'
                   . '<p>' . esc($lokasiPerpustakaan ?: 'Sistem Otomasi Perpustakaan INLISLite') . '</p></div></div>';
        }
        $html .= '<h3 class="report-title">' . esc($reportTitle) . '</h3>';
        return $html;
    }

    protected function getDetailBuilder(array $selectedColumns)
    {
        $builder = $this->db->table('members');
        $builder->select($this->buildSelectColumns($selectedColumns));
        $builder->join('jenis_kelamin', 'jenis_kelamin.ID = members.Sex_id', 'left');
        $builder->join('jenis_anggota', 'jenis_anggota.id = members.JenisAnggota_id', 'left');
        $builder->join('master_pendidikan', 'master_pendidikan.id = members.EducationLevel_id', 'left');
        $builder->join('users as creator', 'members.CreateBy = creator.id', 'left');
        $builder->join('users as updater', 'members.UpdateBy = updater.id', 'left');

        $this->applyFilters($builder, 'detail');
        $builder->orderBy('members.RegisterDate', 'DESC');
        return $builder;
    }

    protected function getSummaryBuilder(string $groupBy = 'jenis_anggota')
    {
        $builder = $this->db->table('members');
        $builder->join('jenis_kelamin', 'jenis_kelamin.ID = members.Sex_id', 'left');
        $builder->join('jenis_anggota', 'jenis_anggota.id = members.JenisAnggota_id', 'left');
        $builder->join('master_pendidikan', 'master_pendidikan.id = members.EducationLevel_id', 'left');
        $builder->join('users as creator', 'members.CreateBy = creator.id', 'left');
        $builder->join('(SELECT member_id, COUNT(*) as loan_count FROM collectionloanitems GROUP BY member_id) loan_stat', 'loan_stat.member_id = members.ID', 'left');

        switch ($groupBy) {
            case 'pendidikan':
                $builder->select("IFNULL(NULLIF(TRIM(master_pendidikan.Nama), ''), 'Tanpa Data Pendidikan') as kelompok", false);
                $builder->groupBy('members.EducationLevel_id, master_pendidikan.Nama');
                $builder->orderBy('jumlah_anggota', 'DESC');
                break;
            case 'jenis_kelamin':
                $builder->select("IFNULL(NULLIF(TRIM(jenis_kelamin.Name), ''), 'Tidak Diketahui') as kelompok", false);
                $builder->groupBy('members.Sex_id, jenis_kelamin.Name');
                $builder->orderBy('jumlah_anggota', 'DESC');
                break;
            case 'institusi':
                $builder->select("IFNULL(NULLIF(TRIM(members.InstitutionName), ''), 'Tanpa Institusi') as kelompok", false);
                $builder->groupBy("IFNULL(NULLIF(TRIM(members.InstitutionName), ''), 'Tanpa Institusi')");
                $builder->orderBy('jumlah_anggota', 'DESC');
                break;
            case 'kota':
                $builder->select("IFNULL(NULLIF(TRIM(members.City), ''), 'Tanpa Kota/Kabupaten') as kelompok", false);
                $builder->groupBy("IFNULL(NULLIF(TRIM(members.City), ''), 'Tanpa Kota/Kabupaten')");
                $builder->orderBy('jumlah_anggota', 'DESC');
                break;
            case 'provinsi':
                $builder->select("IFNULL(NULLIF(TRIM(members.Province), ''), 'Tanpa Provinsi') as kelompok", false);
                $builder->groupBy("IFNULL(NULLIF(TRIM(members.Province), ''), 'Tanpa Provinsi')");
                $builder->orderBy('jumlah_anggota', 'DESC');
                break;
            case 'petugas':
                $builder->select("IFNULL(NULLIF(TRIM(creator.username), ''), 'Tanpa Petugas') as kelompok", false);
                $builder->groupBy('members.CreateBy, creator.username');
                $builder->orderBy('jumlah_anggota', 'DESC');
                break;
            case 'tanggal':
                $builder->select("IFNULL(DATE(members.RegisterDate), 'Tanpa Tanggal') as kelompok", false);
                $builder->groupBy('DATE(members.RegisterDate)');
                $builder->orderBy('kelompok', 'DESC');
                break;
            case 'jenis_anggota':
            default:
                $builder->select("IFNULL(NULLIF(TRIM(jenis_anggota.jenisanggota), ''), 'Tanpa Jenis Anggota') as kelompok", false);
                $builder->groupBy('members.JenisAnggota_id, jenis_anggota.jenisanggota');
                $builder->orderBy('jumlah_anggota', 'DESC');
                break;
        }

        $builder->select('COUNT(members.ID) as jumlah_anggota', false);
        $builder->select('SUM(CASE WHEN members.EndDate IS NULL OR DATE(members.EndDate) >= CURDATE() THEN 1 ELSE 0 END) as anggota_aktif', false);
        $builder->select('SUM(CASE WHEN IFNULL(loan_stat.loan_count, 0) > 0 THEN 1 ELSE 0 END) as punya_pinjaman', false);
        $builder->select('IFNULL(SUM(loan_stat.loan_count), 0) as total_pinjaman', false);

        $this->applyFilters($builder, 'ringkasan');
        return $builder;
    }

    protected function getActiveBorrowerBuilder()
    {
        $builder = $this->db->table('collectionloanitems cli');
        $builder->select('
            members.MemberNo,
            members.Fullname,
            IFNULL(jenis_anggota.jenisanggota, "-") as JenisAnggota,
            IFNULL(NULLIF(TRIM(members.InstitutionName), ""), "-") as InstitutionName,
            IFNULL(NULLIF(TRIM(members.Phone), ""), "-") as Phone,
            COUNT(cli.ID) as jumlah_transaksi,
            COUNT(DISTINCT cli.Collection_id) as jumlah_eksemplar,
            MAX(cli.LoanDate) as pinjam_terakhir
        ', false);
        $builder->join('members', 'members.ID = cli.member_id', 'inner');
        $builder->join('jenis_anggota', 'jenis_anggota.id = members.JenisAnggota_id', 'left');
        $builder->join('jenis_kelamin', 'jenis_kelamin.ID = members.Sex_id', 'left');
        $builder->join('master_pendidikan', 'master_pendidikan.id = members.EducationLevel_id', 'left');

        $this->applyFilters($builder, 'aktif_pinjam');

        $builder->groupBy('members.ID, members.MemberNo, members.Fullname, jenis_anggota.jenisanggota, members.InstitutionName, members.Phone');
        $builder->orderBy('jumlah_transaksi', 'DESC');
        return $builder;
    }

    protected function applyFilters($query, string $mode = 'detail')
    {
        $startDate = $this->request->getPost('start_date');
        $endDate   = $this->request->getPost('end_date');

        if ($mode === 'aktif_pinjam') {
            if ($startDate) {
                $query->where('DATE(cli.LoanDate) >=', $startDate);
            }
            if ($endDate) {
                $query->where('DATE(cli.LoanDate) <=', $endDate);
            }
        } else {
            if ($startDate) {
                $query->where('DATE(members.RegisterDate) >=', $startDate);
            }
            if ($endDate) {
                $query->where('DATE(members.RegisterDate) <=', $endDate);
            }
        }

        $keyword = $this->request->getPost('keyword');
        if ($keyword !== null && $keyword !== '') {
            $query->groupStart()
                  ->like('members.Fullname', $keyword)
                  ->orLike('members.MemberNo', $keyword)
                  ->orLike('members.IdentityNo', $keyword)
                  ->groupEnd();
        }

        $genderId = $this->request->getPost('gender_id');
        if ($genderId !== null && $genderId !== '') {
            $query->where('members.Sex_id', $genderId);
        }

        $memberTypeId = $this->request->getPost('member_type_id');
        if ($memberTypeId !== null && $memberTypeId !== '') {
            $query->where('members.JenisAnggota_id', $memberTypeId);
        }

        $educationId = $this->request->getPost('education_id');
        if ($educationId !== null && $educationId !== '') {
            $query->where('members.EducationLevel_id', $educationId);
        }

        $institutionName = $this->request->getPost('institution_name');
        if ($institutionName !== null && $institutionName !== '') {
            $query->like('members.InstitutionName', $institutionName);
        }

        $city = $this->request->getPost('city');
        if ($city !== null && $city !== '') {
            $query->like('members.City', $city);
        }

        $province = $this->request->getPost('province');
        if ($province !== null && $province !== '') {
            $query->like('members.Province', $province);
        }

        $statusAktif = $this->request->getPost('status_aktif');
        if ($statusAktif === 'aktif') {
            $query->where('(members.EndDate IS NULL OR DATE(members.EndDate) >= CURDATE())', null, false);
        } elseif ($statusAktif === 'expired') {
            $query->where('members.EndDate IS NOT NULL AND DATE(members.EndDate) < CURDATE()', null, false);
        }

        $createBy = $this->request->getPost('createby');
        if ($createBy !== null && $createBy !== '') {
            $query->where('members.CreateBy', $createBy);
        }
    }

    protected function buildSelectColumns(array $selectedColumns): string
    {
        $selectFields = [];
        $columnMapping = [
            'MemberNo'        => 'members.MemberNo',
            'Fullname'        => 'members.Fullname',
            'JenisKelamin'    => 'jenis_kelamin.Name as JenisKelamin',
            'JenisAnggota'    => 'jenis_anggota.jenisanggota as JenisAnggota',
            'Pendidikan'      => 'master_pendidikan.Nama as Pendidikan',
            'InstitutionName' => 'members.InstitutionName',
            'IdentityNo'      => 'members.IdentityNo',
            'PlaceOfBirth'    => 'members.PlaceOfBirth',
            'DateOfBirth'     => 'members.DateOfBirth',
            'Address'         => 'members.Address',
            'Phone'           => 'members.Phone',
            'Email'           => 'members.Email',
            'Province'        => 'members.Province',
            'City'            => 'members.City',
            'Kecamatan'       => 'members.Kecamatan',
            'Kelurahan'       => 'members.Kelurahan',
            'RT'              => 'members.RT',
            'RW'              => 'members.RW',
            'RegisterDate'    => 'members.RegisterDate',
            'EndDate'         => 'members.EndDate',
            'CreateBy'        => 'creator.username as CreateBy',
            'UpdateBy'        => 'updater.username as UpdateBy',
        ];

        foreach ($selectedColumns as $col) {
            if (isset($columnMapping[$col])) {
                $selectFields[] = $columnMapping[$col];
            }
        }

        return !empty($selectFields) ? implode(', ', $selectFields) : 'members.ID';
    }

    protected function getAllColumnLabels(): array
    {
        return [
            'MemberNo'        => 'Nomor Anggota',
            'Fullname'        => 'Nama Lengkap',
            'JenisKelamin'    => 'Jenis Kelamin',
            'JenisAnggota'    => 'Jenis Anggota',
            'Pendidikan'      => 'Pendidikan',
            'InstitutionName' => 'Nama Institusi',
            'IdentityNo'      => 'Nomor Identitas',
            'PlaceOfBirth'    => 'Tempat Lahir',
            'DateOfBirth'     => 'Tanggal Lahir',
            'Address'         => 'Alamat',
            'Phone'           => 'Telepon',
            'Email'           => 'Email',
            'Province'        => 'Provinsi',
            'City'            => 'Kota / Kabupaten',
            'Kecamatan'       => 'Kecamatan',
            'Kelurahan'       => 'Kelurahan',
            'RT'              => 'RT',
            'RW'              => 'RW',
            'RegisterDate'    => 'Tanggal Registrasi',
            'EndDate'         => 'Tanggal Berakhir',
            'CreateBy'        => 'Dibuat Oleh',
            'UpdateBy'        => 'Diperbarui Oleh',
        ];
    }

    protected function getActiveBorrowerColumnLabels(): array
    {
        return [
            'MemberNo'         => 'Nomor Anggota',
            'Fullname'         => 'Nama Lengkap',
            'JenisAnggota'     => 'Jenis Anggota',
            'InstitutionName'  => 'Nama Institusi',
            'Phone'            => 'Telepon',
            'jumlah_transaksi' => 'Total Transaksi Pinjam',
            'jumlah_eksemplar' => 'Total Buku Dipinjam',
            'pinjam_terakhir'  => 'Tgl Pinjam Terakhir',
        ];
    }

    protected function getGroupLabels(): array
    {
        return [
            'jenis_anggota' => 'Per Jenis Anggota',
            'pendidikan'    => 'Per Tingkat Pendidikan',
            'jenis_kelamin' => 'Per Jenis Kelamin',
            'institusi'     => 'Per Nama Institusi',
            'kota'          => 'Per Kota / Kabupaten',
            'provinsi'      => 'Per Provinsi',
            'petugas'       => 'Per Petugas Registrasi',
            'tanggal'       => 'Per Tanggal Registrasi',
        ];
    }

    protected function getColumnLabel(string $column): string
    {
        $labels = $this->getAllColumnLabels();
        return $labels[$column] ?? $column;
    }

    protected function cleanUtf8($val): string
    {
        $str = (string) ($val ?? '-');
        if ($str === '') {
            return '-';
        }
        if (function_exists('mb_convert_encoding')) {
            $str = mb_convert_encoding($str, 'UTF-8', 'UTF-8');
        }
        return $str;
    }

    protected function formatArrayValue(array $row, string $column): string
    {
        $value = $row[$column] ?? null;
        if ($value === null || $value === '') {
            return '-';
        }

        if (in_array($column, ['DateOfBirth', 'RegisterDate', 'EndDate'], true)) {
            $ts = strtotime((string) $value);
            return $ts ? date('d/m/Y', $ts) : '-';
        }

        return $this->cleanUtf8($value);
    }
}