<?php

namespace LaporanSirkulasi\Controllers;

use \CodeIgniter\Files\File;
use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;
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
use LaporanSirkulasi\Models\CollectionLoanModel;

class LaporanSirkulasi extends \Base\Controllers\BaseController
{
    protected $db;
    protected $model;
    
    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->model = new CollectionLoanModel();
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
        if ($logoPath !== '') {
            $ext  = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
            $mime = in_array($ext, ['jpg', 'jpeg']) ? 'image/jpeg' : 'image/' . ($ext ?: 'png');
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }
        return '';
    }

    public function index()
    {
        $namaPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
        $logoBase64 = $this->getLogoBase64();

        $data = [
            'title' => 'Laporan Peminjaman Buku',
            'petugasList' => $this->model->getPetugasList(),
            'sourceList' => $this->model->getSourceList(),
            'genderList' => $this->model->getGenderList(),
            'namaPerpustakaan' => $namaPerpustakaan,
            'lokasiPerpustakaan' => $lokasiPerpustakaan,
            'logoBase64' => $logoBase64,
        ];
        
        return view('LaporanSirkulasi\Views\index', $data);
    }
    
    public function preview()
    {
        $columns = $this->request->getPost('columns') ?? [];
        if (empty($columns)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Pilih minimal satu kolom untuk ditampilkan'
            ]);
        }
        
        $filters = [
            'start_date'  => $this->request->getPost('start_date'),
            'end_date'    => $this->request->getPost('end_date'),
            'loan_status' => $this->request->getPost('loan_status'),
            'petugas'     => $this->request->getPost('petugas'),
            'member_name' => $this->request->getPost('member_name'),
            'book_title'  => $this->request->getPost('book_title'),
            'source_id'   => $this->request->getPost('source_id'),
            'kelas_ddc'   => $this->request->getPost('kelas_ddc'),
            'gender_id'   => $this->request->getPost('gender_id'),
        ];
        
        $reportType = $this->request->getPost('report_type') ?: 'detail';
        $groupBy    = $this->request->getPost('group_by') ?: 'anggota';

        // ===================== RINGKASAN =====================
        if ($reportType === 'ringkasan') {
            $builder = $this->model->getSummaryQuery($filters, $groupBy);
            $data = $builder->get()->getResultArray();

            $allowedSummaryCols = ['kelompok', 'jumlah_transaksi', 'jumlah_judul', 'jumlah_buku', 'jumlah_kembali', 'jumlah_terlambat', 'total_hari_terlambat'];
            $summaryCols = array_values(array_intersect($allowedSummaryCols, array_merge(['kelompok'], $columns)));
            if (count($summaryCols) <= 1) {
                $summaryCols = $allowedSummaryCols;
            }

            $filteredData = [];
            foreach ($data as $row) {
                $filteredData[] = [
                    'kelompok'             => $row['kelompok'] ?? '-',
                    'jumlah_transaksi'     => (int) ($row['jumlah_transaksi'] ?? 0),
                    'jumlah_judul'         => (int) ($row['jumlah_judul'] ?? 0),
                    'jumlah_buku'          => (int) ($row['jumlah_buku'] ?? 0),
                    'jumlah_kembali'       => (int) ($row['jumlah_kembali'] ?? 0),
                    'jumlah_terlambat'     => (int) ($row['jumlah_terlambat'] ?? 0),
                    'total_hari_terlambat' => (int) ($row['total_hari_terlambat'] ?? 0),
                ];
            }

            // Total kolom numerik
            $total = [
                'kelompok'             => 'TOTAL',
                'jumlah_transaksi'     => array_sum(array_column($filteredData, 'jumlah_transaksi')),
                'jumlah_judul'         => array_sum(array_column($filteredData, 'jumlah_judul')),
                'jumlah_buku'          => array_sum(array_column($filteredData, 'jumlah_buku')),
                'jumlah_kembali'       => array_sum(array_column($filteredData, 'jumlah_kembali')),
                'jumlah_terlambat'     => array_sum(array_column($filteredData, 'jumlah_terlambat')),
                'total_hari_terlambat' => array_sum(array_column($filteredData, 'total_hari_terlambat')),
            ];

            return $this->response->setJSON([
                'status'      => 'success',
                'report_type' => 'ringkasan',
                'group_by'    => $groupBy,
                'data'        => $filteredData,
                'columns'     => $summaryCols,
                'total_row'   => $total,
                'total'       => count($filteredData),
                'total_all'   => count($filteredData),
            ]);
        }

        // ===================== DETAIL =====================
        $page       = max(1, (int) ($this->request->getPost('page') ?: 1));
        $perPageRaw = $this->request->getPost('per_page') ?: 25;
        $perPage    = ($perPageRaw === 'all') ? 500 : max(10, min(500, (int) $perPageRaw));

        $builder    = $this->model->getFilteredQuery($filters);
        $totalAll   = (clone $builder)->countAllResults(false);
        $totalPages = max(1, (int) ceil($totalAll / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * $perPage;
        $data   = $builder->limit($perPage, $offset)->get()->getResultArray();
        
        $filteredData = [];
        foreach ($data as $row) {
            $filteredRow = [];
            foreach ($columns as $col) {
                if (array_key_exists($col, $row)) {
                    $filteredRow[$col] = $row[$col];
                }
            }
            $filteredData[] = $filteredRow;
        }
        
        return $this->response->setJSON([
            'status'            => 'success',
            'report_type'       => 'detail',
            'server_pagination' => true,
            'page'              => $page,
            'per_page'          => $perPage,
            'total_pages'       => $totalPages,
            'start_no'          => $offset,
            'data'              => $filteredData,
            'columns'           => $columns,
            'total'             => count($filteredData),
            'total_all'         => $totalAll,
        ]);
    }
    
    public function export()
    {
        $columns = $this->request->getPost('columns') ?? [];
        if (is_string($columns)) {
            $columns = json_decode($columns, true) ?: [];
        }
        if (empty($columns)) {
            return redirect()->back()->with('error', 'Pilih minimal satu kolom untuk diexport');
        }
        
        $filters = [
            'start_date'    => $this->request->getPost('start_date'),
            'end_date'      => $this->request->getPost('end_date'),
            'loan_status'   => $this->request->getPost('loan_status'),
            'petugas'       => $this->request->getPost('petugas'),
            'member_name'   => $this->request->getPost('member_name'),
            'book_title'    => $this->request->getPost('book_title'),
            'source_id'     => $this->request->getPost('source_id'),
            'kelas_ddc'     => $this->request->getPost('kelas_ddc'),
            'gender_id'     => $this->request->getPost('gender_id'),
        ];
        
        $reportType         = $this->request->getPost('report_type') ?: 'detail';
        $groupBy            = $this->request->getPost('group_by') ?: 'anggota';
        $showKop            = $this->request->getPost('show_kop') !== '0';
        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
        $logoFilePath       = $this->getLogoFilePath();

        // ===================== EXPORT EXCEL RINGKASAN =====================
        if ($reportType === 'ringkasan') {
            $builder = $this->model->getSummaryQuery($filters, $groupBy);
            $data = $builder->get()->getResultArray();

            $groupLabels = [
                'anggota'       => 'Per Anggota',
                'judul_buku'    => 'Per Judul Buku',
                'kelas_ddc'     => 'Per Kelas DDC',
                'tanggal'       => 'Per Tanggal',
                'jenis_anggota' => 'Per Jenis Anggota',
                'ruang'         => 'Per Ruang',
                'jenis_kelamin' => 'Per Jenis Kelamin',
            ];
            $allSummaryCols = [
                'kelompok'             => $groupLabels[$groupBy] ?? 'Kelompok',
                'jumlah_transaksi'     => 'Total Transaksi',
                'jumlah_judul'         => 'Total Judul Buku',
                'jumlah_buku'          => 'Total Eksemplar',
                'jumlah_kembali'       => 'Sudah Kembali',
                'jumlah_terlambat'     => 'Transaksi Terlambat',
                'total_hari_terlambat' => 'Total Hari Terlambat',
            ];
            $selectedKeys = array_values(array_intersect(array_keys($allSummaryCols), array_merge(['kelompok'], $columns)));
            if (count($selectedKeys) <= 1) {
                $selectedKeys = array_keys($allSummaryCols);
            }

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Ringkasan Sirkulasi');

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
                $sheet->setCellValue($textStartCol . '3', 'LAPORAN RINGKASAN SIRKULASI (' . strtoupper($groupLabels[$groupBy] ?? 'KELOMPOK') . ')');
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
            $row = $headerRow + 1;
            $totals = array_fill_keys($selectedKeys, 0);
            $no = 1;
            foreach ($data as $item) {
                $sheet->setCellValue('A' . $row, $no++);
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $colIdx = 2;
                foreach ($selectedKeys as $key) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    if ($key === 'kelompok') {
                        $kel = (string) ($item['kelompok'] ?? '-');
                        if ($groupBy === 'tanggal' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $kel)) {
                            $kel = date('d/m/Y', strtotime($kel));
                        }
                        $sheet->setCellValueExplicit($colLetter . $row, $kel, DataType::TYPE_STRING);
                    } else {
                        $val = (int) ($item[$key] ?? 0);
                        $totals[$key] += $val;
                        if ($key === 'total_hari_terlambat') {
                            $sheet->setCellValueExplicit($colLetter . $row, $val . ' hari', DataType::TYPE_STRING);
                        } else {
                            $sheet->setCellValue($colLetter . $row, $val);
                        }
                    }
                    $colIdx++;
                }
                $row++;
            }

            // Footer TOTAL (sama dengan tfoot Preview)
            $sheet->setCellValue('A' . $row, '');
            $colIdx = 2;
            foreach ($selectedKeys as $key) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                if ($key === 'kelompok') {
                    $sheet->setCellValue($colLetter . $row, 'TOTAL (' . count($data) . ' Kelompok)');
                } elseif ($key === 'total_hari_terlambat') {
                    $sheet->setCellValueExplicit($colLetter . $row, $totals[$key] . ' hari', DataType::TYPE_STRING);
                } else {
                    $sheet->setCellValue($colLetter . $row, $totals[$key]);
                }
                $colIdx++;
            }
            $sheet->getStyle('A' . $row . ':' . $lastColLetter . $row)->applyFromArray([
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFFF3EE']],
            ]);

            if ($row >= $headerRow + 1) {
                $sheet->getStyle('A' . ($headerRow + 1) . ':' . $lastColLetter . $row)->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFE2E8F0']]],
                ]);
            }

            for ($i = 1; $i <= $totalColsCount; $i++) {
                $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
            }

            $filename = 'Laporan_Ringkasan_Peminjaman_' . date('YmdHis') . '.xlsx';
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            exit;
        }

        // ===================== EXPORT EXCEL DETAIL =====================
        $builder = $this->model->getFilteredQuery($filters);
        $data = $builder->get()->getResultArray();

        // Label kolom identik 100% dengan tabel Preview
        $columnNames = [
            'nama_anggota'          => 'Nama Anggota',
            'MemberNo'              => 'No. Anggota',
            'jenis_kelamin'         => 'Jenis Kelamin',
            'NomorBarcode'          => 'Barcode',
            'judul_buku'            => 'Judul Buku',
            'kelas_ddc'             => 'Kelas DDC',
            'tanggal_peminjaman'    => 'Tgl Pinjam',
            'tanggal_jatuh_tempo'   => 'Jatuh Tempo',
            'tanggal_pengembalian'  => 'Tgl Kembali',
            'hari_terlambat'        => 'Hari Terlambat',
            'petugas_peminjaman'    => 'Petugas Pinjam',
            'petugas_pengembalian'  => 'Petugas Kembali',
            'status_peminjaman'     => 'Status (Kode)',
            'status_perpanjangan'   => 'Perpanjangan',
            'status_display'        => 'Status',
            'sumber_koleksi'        => 'Sumber Koleksi',
        ];
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Detail Sirkulasi');

        $totalColsCount = count($columns) + 1; // +1 untuk kolom No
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
            $sheet->setCellValue($textStartCol . '3', 'LAPORAN DETAIL SIRKULASI PEMINJAMAN & PENGEMBALIAN');
            $sheet->getStyle($textStartCol . '3')->getFont()->setBold(true)->setSize(11);

            $sheet->getStyle('A3:' . $lastColLetter . '3')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_MEDIUM);
            $headerRow = 5;
        }

        // Header Tabel (Kolom A = No)
        $sheet->setCellValue('A' . $headerRow, 'No');
        $colIdx = 2;
        foreach ($columns as $column) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx);
            $sheet->setCellValue($colLetter . $headerRow, $columnNames[$column] ?? $column);
            $colIdx++;
        }
        $sheet->getStyle('A' . $headerRow . ':' . $lastColLetter . $headerRow)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FF1E293B']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF3F4F6']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
        ]);
        $sheet->getStyle('A' . $headerRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $row = $headerRow + 1;
        $no  = 1;
        $stringForceCols = ['MemberNo', 'jenis_kelamin', 'NomorBarcode', 'kelas_ddc', 'tanggal_peminjaman', 'tanggal_jatuh_tempo', 'tanggal_pengembalian', 'hari_terlambat'];
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $colIdx = 2;
            foreach ($columns as $column) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                $value = $item[$column] ?? '-';
                if ($value === null || $value === '') {
                    $value = '-';
                }

                if (in_array($column, ['tanggal_peminjaman', 'tanggal_jatuh_tempo', 'tanggal_pengembalian'])) {
                    $value = ($value !== '-' && strtotime($value)) ? date('d/m/Y', strtotime($value)) : '-';
                } elseif ($column === 'hari_terlambat') {
                    $value = ((int) ($item['hari_terlambat'] ?? 0)) . ' hari';
                } elseif ($column === 'status_peminjaman') {
                    if ($value === 'Loan') {
                        $value = 'Dipinjam';
                    } elseif ($value === 'Return') {
                        $value = 'Dikembalikan';
                    }
                }

                if (in_array($column, $stringForceCols, true)) {
                    $sheet->setCellValueExplicit($colLetter . $row, (string) $value, DataType::TYPE_STRING);
                } else {
                    $sheet->setCellValue($colLetter . $row, $value);
                }
                $colIdx++;
            }
            $row++;
        }

        // Baris Footer TOTAL (sama dengan tfoot Preview)
        $sheet->mergeCells('A' . $row . ':' . $lastColLetter . $row);
        $sheet->setCellValue('A' . $row, 'Total ' . number_format(count($data), 0, ',', '.') . ' baris data sirkulasi');
        $sheet->getStyle('A' . $row . ':' . $lastColLetter . $row)->applyFromArray([
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFFF3EE']],
        ]);

        if ($row >= $headerRow + 1) {
            $sheet->getStyle('A' . ($headerRow + 1) . ':' . $lastColLetter . $row)->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFE2E8F0']]],
            ]);
        }

        for ($i = 1; $i <= $totalColsCount; $i++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
        }
        
        $filename = 'Laporan_Peminjaman_' . date('YmdHis') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function exportPdf()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);

        $columns = $this->request->getPost('columns') ?? [];
        if (is_string($columns)) {
            $columns = json_decode($columns, true) ?: [];
        }
        if (empty($columns)) {
            return redirect()->back()->with('error', 'Pilih minimal satu kolom untuk diexport');
        }

        $filters = [
            'start_date'  => $this->request->getPost('start_date'),
            'end_date'    => $this->request->getPost('end_date'),
            'loan_status' => $this->request->getPost('loan_status'),
            'petugas'     => $this->request->getPost('petugas'),
            'member_name' => $this->request->getPost('member_name'),
            'book_title'  => $this->request->getPost('book_title'),
            'source_id'   => $this->request->getPost('source_id'),
            'kelas_ddc'   => $this->request->getPost('kelas_ddc'),
            'gender_id'   => $this->request->getPost('gender_id'),
        ];

        $reportType         = $this->request->getPost('report_type') ?: 'detail';
        $groupBy            = $this->request->getPost('group_by') ?: 'anggota';
        $showKop            = $this->request->getPost('show_kop') !== '0';
        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
        $logoBase64         = $this->getLogoBase64();

        // ===================== PDF RINGKASAN =====================
        if ($reportType === 'ringkasan') {
            $builder = $this->model->getSummaryQuery($filters, $groupBy);
            $data = $builder->get()->getResultArray();
            $groupLabels = [
                'anggota'       => 'Per Anggota',
                'judul_buku'    => 'Per Judul Buku',
                'kelas_ddc'     => 'Per Kelas DDC',
                'tanggal'       => 'Per Tanggal',
                'jenis_anggota' => 'Per Jenis Anggota',
                'ruang'         => 'Per Ruang',
                'jenis_kelamin' => 'Per Jenis Kelamin',
            ];
            $allSummaryCols = [
                'kelompok'             => $groupLabels[$groupBy] ?? 'Kelompok',
                'jumlah_transaksi'     => 'Total Transaksi',
                'jumlah_judul'         => 'Total Judul Buku',
                'jumlah_buku'          => 'Total Eksemplar',
                'jumlah_kembali'       => 'Sudah Kembali',
                'jumlah_terlambat'     => 'Transaksi Terlambat',
                'total_hari_terlambat' => 'Total Hari Terlambat',
            ];
            $selectedKeys = array_values(array_intersect(array_keys($allSummaryCols), array_merge(['kelompok'], $columns)));
            if (count($selectedKeys) <= 1) {
                $selectedKeys = array_keys($allSummaryCols);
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
            $html .= '<h3 class="report-title">LAPORAN RINGKASAN SIRKULASI (' . esc(strtoupper($groupLabels[$groupBy] ?? 'KELOMPOK')) . ')</h3>';
            $html .= '<table><thead><tr><th width="35" style="text-align:center;">No</th>';
            foreach ($selectedKeys as $key) {
                $html .= '<th>' . esc($allSummaryCols[$key]) . '</th>';
            }
            $html .= '</tr></thead><tbody>';
            $totals = array_fill_keys($selectedKeys, 0);
            $no = 1;
            foreach ($data as $item) {
                $html .= '<tr><td style="text-align:center;">' . $no++ . '</td>';
                foreach ($selectedKeys as $key) {
                    if ($key === 'kelompok') {
                        $kel = (string) ($item['kelompok'] ?? '-');
                        if ($groupBy === 'tanggal' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $kel)) {
                            $kel = date('d/m/Y', strtotime($kel));
                        }
                        $html .= '<td>' . esc($kel) . '</td>';
                    } else {
                        $val = (int) ($item[$key] ?? 0);
                        $totals[$key] += $val;
                        $disp = $key === 'total_hari_terlambat' ? ($val . ' hari') : number_format($val, 0, ',', '.');
                        $html .= '<td>' . esc($disp) . '</td>';
                    }
                }
                $html .= '</tr>';
            }
            $html .= '</tbody><tfoot><tr><td></td>';
            foreach ($selectedKeys as $key) {
                if ($key === 'kelompok') {
                    $html .= '<td>TOTAL (' . count($data) . ' Kelompok)</td>';
                } elseif ($key === 'total_hari_terlambat') {
                    $html .= '<td>' . $totals[$key] . ' hari</td>';
                } else {
                    $html .= '<td>' . number_format($totals[$key], 0, ',', '.') . '</td>';
                }
            }
            $html .= '</tr></tfoot></table></body></html>';

            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream('Laporan_Ringkasan_Peminjaman_' . date('YmdHis') . '.pdf', ['Attachment' => true]);
            exit;
        }

        // ===================== PDF DETAIL =====================
        $builder = $this->model->getFilteredQuery($filters);

        $totalRecords = (clone $builder)->countAllResults(false);
        $maxRecords = 5000;
        if ($totalRecords > $maxRecords) {
            return redirect()->back()->with('error',
                "Jumlah data terlalu besar ({$totalRecords} records). Maksimum export PDF adalah {$maxRecords} records. " .
                "Silakan gunakan filter yang lebih spesifik atau gunakan export Excel."
            );
        }

        $data = $builder->get()->getResultArray();

        $columnNames = [
            'nama_anggota'          => 'Nama Anggota',
            'MemberNo'              => 'No. Anggota',
            'jenis_kelamin'         => 'Jenis Kelamin',
            'NomorBarcode'          => 'Barcode',
            'judul_buku'            => 'Judul Buku',
            'kelas_ddc'             => 'Kelas DDC',
            'tanggal_peminjaman'    => 'Tgl Pinjam',
            'tanggal_jatuh_tempo'   => 'Jatuh Tempo',
            'tanggal_pengembalian'  => 'Tgl Kembali',
            'hari_terlambat'        => 'Hari Terlambat',
            'petugas_peminjaman'    => 'Petugas Pinjam',
            'petugas_pengembalian'  => 'Petugas Kembali',
            'status_peminjaman'     => 'Status (Kode)',
            'status_perpanjangan'   => 'Perpanjangan',
            'status_display'        => 'Status',
            'sumber_koleksi'        => 'Sumber Koleksi',
        ];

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
        $html .= '<h3 class="report-title">LAPORAN DETAIL SIRKULASI PEMINJAMAN &amp; PENGEMBALIAN</h3>';

        $html .= '<table><thead><tr><th style="text-align:center;">No</th>';
        foreach ($columns as $col) {
            $html .= '<th>' . esc($columnNames[$col] ?? $col) . '</th>';
        }
        $html .= '</tr></thead><tbody>';

        $no = 1;
        foreach ($data as $item) {
            $html .= '<tr><td style="text-align:center;">' . $no++ . '</td>';
            foreach ($columns as $col) {
                $value = $item[$col] ?? '-';
                if ($value === null || $value === '') {
                    $value = '-';
                }
                if (in_array($col, ['tanggal_peminjaman', 'tanggal_jatuh_tempo', 'tanggal_pengembalian'])) {
                    $value = ($value !== '-' && strtotime($value)) ? date('d/m/Y', strtotime($value)) : '-';
                } elseif ($col === 'hari_terlambat') {
                    $value = ((int) ($item['hari_terlambat'] ?? 0)) . ' hari';
                } elseif ($col === 'status_peminjaman') {
                    if ($value === 'Loan') {
                        $value = 'Dipinjam';
                    } elseif ($value === 'Return') {
                        $value = 'Dikembalikan';
                    }
                }
                $html .= '<td>' . esc($value) . '</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</tbody><tfoot><tr><td colspan="' . (count($columns) + 1) . '">Total ' . number_format(count($data), 0, ',', '.') . ' baris data sirkulasi</td></tr></tfoot></table>';
        $html .= '</body></html>';

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', count($columns) > 6 ? 'landscape' : 'portrait');
        $dompdf->render();

        $fileName = 'Laporan_Peminjaman_' . date('d-m-Y_His') . '.pdf';
        $dompdf->stream($fileName, ['Attachment' => true]);
        exit();
    }

    /**
     * API: Get buku paling sering dipinjam.
     */
    public function apiBukuSeringDipinjam()
    {
        $filters = [
            'start_date' => $this->request->getGet('start_date'),
            'end_date'   => $this->request->getGet('end_date'),
            'limit'      => (int) ($this->request->getGet('limit') ?? 100),
        ];

        $data = $this->model->getKoleksiSeringDipinjam($filters);

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $data,
            'total'  => count($data)
        ]);
    }

    /**
     * API: Get anggota paling sering berkunjung.
     */
    public function apiAnggotaAktifBerkunjung()
    {
        $filters = [
            'start_date' => $this->request->getGet('start_date'),
            'end_date'   => $this->request->getGet('end_date'),
            'limit'      => (int) ($this->request->getGet('limit') ?? 100),
        ];

        $data = $this->model->getAnggotaSeringKunjung($filters);

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $data,
            'total'  => count($data)
        ]);
    }

    /**
     * API: Get anggota paling sering pinjam.
     */
    public function apiAnggotaAktifPinjam()
    {
        $filters = [
            'start_date' => $this->request->getGet('start_date'),
            'end_date'   => $this->request->getGet('end_date'),
            'limit'      => (int) ($this->request->getGet('limit') ?? 100),
        ];

        $data = $this->model->getAnggotaSeringMeminjam($filters);

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $data,
            'total'  => count($data)
        ]);
    }

    /**
     * API: Get petugas list for filter dropdown.
     */
    public function apiPetugasList()
    {
        $data = $this->model->getPetugasList();
        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $data
        ]);
    }

    public function exportBukuSeringDipinjam()
    {
        $filters = [
            'start_date' => $this->request->getPost('start_date'),
            'end_date'   => $this->request->getPost('end_date'),
            'limit'      => (int) ($this->request->getPost('limit') ?? 1000),
        ];

        $data = $this->model->getKoleksiSeringDipinjam($filters);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = ['Judul Buku', 'Pengarang', 'Penerbit', 'Tahun', 'ISBN', 'No. Panggil', 'No. DDC', 'Jml Pinjam'];
        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        foreach ($headers as $i => $h) {
            $sheet->setCellValue($cols[$i] . '1', $h);
            $sheet->getStyle($cols[$i] . '1')->getFont()->setBold(true);
            $sheet->getStyle($cols[$i] . '1')->getFill()->applyFromArray(['fillType' => 'solid', 'fgColor' => ['argb' => 'FF3E5C8B']]);
            $sheet->getStyle($cols[$i] . '1')->getFont()->getColor()->setRGB('FFFFFF');
        }

        $row = 2;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $item['JudulBuku'] ?? '-');
            $sheet->setCellValue('B' . $row, $item['Pengarang'] ?? '-');
            $sheet->setCellValue('C' . $row, $item['Penerbit'] ?? '-');
            $sheet->setCellValue('D' . $row, $item['TahunTerbit'] ?? '-');
            $sheet->setCellValue('E' . $row, $item['ISBN'] ?? '-');
            $sheet->setCellValue('F' . $row, $item['NoPanggil'] ?? '-');
            $sheet->setCellValue('G' . $row, $item['NoDDC'] ?? '-');
            $sheet->setCellValue('H' . $row, $item['JumlahPeminjaman'] ?? 0);
            $row++;
        }

        foreach ($cols as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }

        $filename = 'Buku_Sering_Dipinjam_' . date('YmdHis') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function exportBukuSeringDipinjamPdf()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);

        $filters = [
            'start_date' => $this->request->getPost('start_date'),
            'end_date'   => $this->request->getPost('end_date'),
            'limit'      => (int) ($this->request->getPost('limit') ?? 1000),
        ];

        $data = $this->model->getKoleksiSeringDipinjam($filters);
        $totalRecords = count($data);

        $namaPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $logoBase64 = $this->getLogoBase64();

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; font-size: 8px; margin: 0; }
            .kop { display: flex; align-items: center; border-bottom: 2px solid #333; padding-bottom: 8px; margin-bottom: 10px; }
            .kop img { max-height: 60px; max-width: 120px; margin-right: 12px; }
            .kop-text { flex: 1; }
            .kop-text h2 { margin: 0; font-size: 13px; }
            .kop-text p { margin: 2px 0; font-size: 8px; color: #555; }
            h3.report-title { text-align: center; font-size: 11px; margin: 6px 0 10px 0; }
            table { width: 100%; border-collapse: collapse; font-size: 7px; }
            th { background-color: #3e5c8b; color: #fff; padding: 4px 5px; text-align: left; border: 1px solid #ccc; }
            td { padding: 3px 5px; border: 1px solid #ddd; vertical-align: top; }
            tr:nth-child(even) td { background-color: #f5f5f5; }
            .footer { margin-top: 8px; font-size: 7px; color: #888; text-align: right; }
        </style></head><body>';

        $html .= '<div class="kop">';
        if ($logoBase64) {
            $html .= '<img src="' . $logoBase64 . '" alt="Logo">';
        }
        $html .= '<div class="kop-text"><h2>' . esc($namaPerpustakaan) . '</h2>'
               . '<p>Buku Sering Dipinjam &mdash; Dicetak: ' . date('d-m-Y H:i') . '</p></div></div>';
        $html .= '<h3 class="report-title">LAPORAN BUKU PALING SERING DIPINJAM</h3>';

        $html .= '<table><thead><tr><th>#</th><th>Judul Buku</th><th>Pengarang</th><th>Penerbit</th><th>Tahun</th><th>ISBN</th><th>No. Panggil</th><th>Jml Pinjam</th></tr></thead><tbody>';

        $no = 1;
        foreach ($data as $item) {
            $html .= '<tr><td>' . $no++ . '</td>'
                    . '<td>' . esc($item['JudulBuku'] ?? '-') . '</td>'
                    . '<td>' . esc($item['Pengarang'] ?? '-') . '</td>'
                    . '<td>' . esc($item['Penerbit'] ?? '-') . '</td>'
                    . '<td>' . esc($item['TahunTerbit'] ?? '-') . '</td>'
                    . '<td>' . esc($item['ISBN'] ?? '-') . '</td>'
                    . '<td>' . esc($item['NoPanggil'] ?? '-') . '</td>'
                    . '<td>' . ($item['JumlahPeminjaman'] ?? 0) . '</td></tr>';
        }

        $html .= '</tbody></table>';
        $html .= '<div class="footer">Total: ' . $totalRecords . ' data</div>';
        $html .= '</body></html>';

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $fileName = 'Buku_Sering_Dipinjam_' . date('d-m-Y_His') . '.pdf';
        $dompdf->stream($fileName, ['Attachment' => true]);
        exit();
    }

    public function exportAnggotaBerkunjung()
    {
        $filters = [
            'start_date' => $this->request->getPost('start_date'),
            'end_date'   => $this->request->getPost('end_date'),
            'limit'      => (int) ($this->request->getPost('limit') ?? 1000),
        ];

        $data = $this->model->getAnggotaSeringKunjung($filters);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = ['No. Anggota', 'Nama Anggota', 'Alamat', 'Telepon', 'Email', 'Jml Kunjung'];
        $cols = ['A', 'B', 'C', 'D', 'E', 'F'];
        foreach ($headers as $i => $h) {
            $sheet->setCellValue($cols[$i] . '1', $h);
            $sheet->getStyle($cols[$i] . '1')->getFont()->setBold(true);
            $sheet->getStyle($cols[$i] . '1')->getFill()->applyFromArray(['fillType' => 'solid', 'fgColor' => ['argb' => 'FF3E5C8B']]);
            $sheet->getStyle($cols[$i] . '1')->getFont()->getColor()->setRGB('FFFFFF');
        }

        $row = 2;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $item['NoAnggota'] ?? '-');
            $sheet->setCellValue('B' . $row, $item['NamaAnggota'] ?? '-');
            $sheet->setCellValue('C' . $row, $item['Alamat'] ?? '-');
            $sheet->setCellValue('D' . $row, $item['Phone'] ?? '-');
            $sheet->setCellValue('E' . $row, $item['Email'] ?? '-');
            $sheet->setCellValue('F' . $row, $item['JumlahKunjungan'] ?? 0);
            $row++;
        }

        foreach ($cols as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }

        $filename = 'Anggota_Aktif_Berkunjung_' . date('YmdHis') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function exportAnggotaBerkunjungPdf()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);

        $filters = [
            'start_date' => $this->request->getPost('start_date'),
            'end_date'   => $this->request->getPost('end_date'),
            'limit'      => (int) ($this->request->getPost('limit') ?? 1000),
        ];

        $data = $this->model->getAnggotaSeringKunjung($filters);
        $totalRecords = count($data);

        $namaPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $logoBase64 = $this->getLogoBase64();

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; font-size: 8px; margin: 0; }
            .kop { display: flex; align-items: center; border-bottom: 2px solid #333; padding-bottom: 8px; margin-bottom: 10px; }
            .kop img { max-height: 60px; max-width: 120px; margin-right: 12px; }
            .kop-text { flex: 1; }
            .kop-text h2 { margin: 0; font-size: 13px; }
            .kop-text p { margin: 2px 0; font-size: 8px; color: #555; }
            h3.report-title { text-align: center; font-size: 11px; margin: 6px 0 10px 0; }
            table { width: 100%; border-collapse: collapse; font-size: 7px; }
            th { background-color: #3e5c8b; color: #fff; padding: 4px 5px; text-align: left; border: 1px solid #ccc; }
            td { padding: 3px 5px; border: 1px solid #ddd; vertical-align: top; }
            tr:nth-child(even) td { background-color: #f5f5f5; }
            .footer { margin-top: 8px; font-size: 7px; color: #888; text-align: right; }
        </style></head><body>';

        $html .= '<div class="kop">';
        if ($logoBase64) {
            $html .= '<img src="' . $logoBase64 . '" alt="Logo">';
        }
        $html .= '<div class="kop-text"><h2>' . esc($namaPerpustakaan) . '</h2>'
               . '<p>Anggota Aktif Berkunjung &mdash; Dicetak: ' . date('d-m-Y H:i') . '</p></div></div>';
        $html .= '<h3 class="report-title">LAPORAN ANGGOTA PALING AKTIF BERKUNJUNG</h3>';

        $html .= '<table><thead><tr><th>#</th><th>No. Anggota</th><th>Nama Anggota</th><th>Alamat</th><th>Telepon</th><th>Email</th><th>Jml Kunjung</th></tr></thead><tbody>';

        $no = 1;
        foreach ($data as $item) {
            $html .= '<tr><td>' . $no++ . '</td>'
                    . '<td>' . esc($item['NoAnggota'] ?? '-') . '</td>'
                    . '<td>' . esc($item['NamaAnggota'] ?? '-') . '</td>'
                    . '<td>' . esc($item['Alamat'] ?? '-') . '</td>'
                    . '<td>' . esc($item['Phone'] ?? '-') . '</td>'
                    . '<td>' . esc($item['Email'] ?? '-') . '</td>'
                    . '<td>' . ($item['JumlahKunjungan'] ?? 0) . '</td></tr>';
        }

        $html .= '</tbody></table>';
        $html .= '<div class="footer">Total: ' . $totalRecords . ' data</div>';
        $html .= '</body></html>';

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $fileName = 'Anggota_Aktif_Berkunjung_' . date('d-m-Y_His') . '.pdf';
        $dompdf->stream($fileName, ['Attachment' => true]);
        exit();
    }

    public function exportAnggotaPinjam()
    {
        $filters = [
            'start_date' => $this->request->getPost('start_date'),
            'end_date'   => $this->request->getPost('end_date'),
            'limit'      => (int) ($this->request->getPost('limit') ?? 1000),
        ];

        $data = $this->model->getAnggotaSeringMeminjam($filters);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = ['No. Anggota', 'Nama Anggota', 'Alamat', 'Telepon', 'Email', 'Jml Pinjam'];
        $cols = ['A', 'B', 'C', 'D', 'E', 'F'];
        foreach ($headers as $i => $h) {
            $sheet->setCellValue($cols[$i] . '1', $h);
            $sheet->getStyle($cols[$i] . '1')->getFont()->setBold(true);
            $sheet->getStyle($cols[$i] . '1')->getFill()->applyFromArray(['fillType' => 'solid', 'fgColor' => ['argb' => 'FF3E5C8B']]);
            $sheet->getStyle($cols[$i] . '1')->getFont()->getColor()->setRGB('FFFFFF');
        }

        $row = 2;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $item['NoAnggota'] ?? '-');
            $sheet->setCellValue('B' . $row, $item['NamaAnggota'] ?? '-');
            $sheet->setCellValue('C' . $row, $item['Alamat'] ?? '-');
            $sheet->setCellValue('D' . $row, $item['Phone'] ?? '-');
            $sheet->setCellValue('E' . $row, $item['Email'] ?? '-');
            $sheet->setCellValue('F' . $row, $item['JumlahPeminjaman'] ?? 0);
            $row++;
        }

        foreach ($cols as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }

        $filename = 'Anggota_Aktif_Pinjam_' . date('YmdHis') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function exportAnggotaPinjamPdf()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);

        $filters = [
            'start_date' => $this->request->getPost('start_date'),
            'end_date'   => $this->request->getPost('end_date'),
            'limit'      => (int) ($this->request->getPost('limit') ?? 1000),
        ];

        $data = $this->model->getAnggotaSeringMeminjam($filters);
        $totalRecords = count($data);

        $namaPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $logoBase64 = $this->getLogoBase64();

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; font-size: 8px; margin: 0; }
            .kop { display: flex; align-items: center; border-bottom: 2px solid #333; padding-bottom: 8px; margin-bottom: 10px; }
            .kop img { max-height: 60px; max-width: 120px; margin-right: 12px; }
            .kop-text { flex: 1; }
            .kop-text h2 { margin: 0; font-size: 13px; }
            .kop-text p { margin: 2px 0; font-size: 8px; color: #555; }
            h3.report-title { text-align: center; font-size: 11px; margin: 6px 0 10px 0; }
            table { width: 100%; border-collapse: collapse; font-size: 7px; }
            th { background-color: #3e5c8b; color: #fff; padding: 4px 5px; text-align: left; border: 1px solid #ccc; }
            td { padding: 3px 5px; border: 1px solid #ddd; vertical-align: top; }
            tr:nth-child(even) td { background-color: #f5f5f5; }
            .footer { margin-top: 8px; font-size: 7px; color: #888; text-align: right; }
        </style></head><body>';

        $html .= '<div class="kop">';
        if ($logoBase64) {
            $html .= '<img src="' . $logoBase64 . '" alt="Logo">';
        }
        $html .= '<div class="kop-text"><h2>' . esc($namaPerpustakaan) . '</h2>'
               . '<p>Anggota Aktif Pinjam &mdash; Dicetak: ' . date('d-m-Y H:i') . '</p></div></div>';
        $html .= '<h3 class="report-title">LAPORAN ANGGOTA PALING AKTIF PINJAM</h3>';

        $html .= '<table><thead><tr><th>#</th><th>No. Anggota</th><th>Nama Anggota</th><th>Alamat</th><th>Telepon</th><th>Email</th><th>Jml Pinjam</th></tr></thead><tbody>';

        $no = 1;
        foreach ($data as $item) {
            $html .= '<tr><td>' . $no++ . '</td>'
                    . '<td>' . esc($item['NoAnggota'] ?? '-') . '</td>'
                    . '<td>' . esc($item['NamaAnggota'] ?? '-') . '</td>'
                    . '<td>' . esc($item['Alamat'] ?? '-') . '</td>'
                    . '<td>' . esc($item['Phone'] ?? '-') . '</td>'
                    . '<td>' . esc($item['Email'] ?? '-') . '</td>'
                    . '<td>' . ($item['JumlahPeminjaman'] ?? 0) . '</td></tr>';
        }

        $html .= '</tbody></table>';
        $html .= '<div class="footer">Total: ' . $totalRecords . ' data</div>';
        $html .= '</body></html>';

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $fileName = 'Anggota_Aktif_Pinjam_' . date('d-m-Y_His') . '.pdf';
        $dompdf->stream($fileName, ['Attachment' => true]);
        exit();
    }
}
