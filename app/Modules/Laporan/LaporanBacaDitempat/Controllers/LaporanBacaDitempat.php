<?php

namespace LaporanBacaDitempat\Controllers;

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

class LaporanBacaDitempat extends \Base\Controllers\BaseController
{
    public $auth;
    public $authorize;
    public $anggotaModel;
    public $guestModel;
    public $lokasiperpustakaanModel;
    public $tujuanKunjunganModel;
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->anggotaModel = new \Anggota\Models\AnggotaModel();
        $this->guestModel = new \LaporanBacaDitempat\Models\GuestModel();
        $this->lokasiperpustakaanModel = new \LokasiPerpustakaan\Models\LokasiPerpustakaanModel();
        $this->tujuanKunjunganModel = new \TujuanKunjungan\Models\TujuanKunjunganModel();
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

        $jenisAnggotaOptions = $this->db->table('jenis_anggota')
            ->select('id, jenisanggota as Name')
            ->orderBy('jenisanggota', 'ASC')
            ->get()
            ->getResult();

        $lokasiPerpustakaanOptions = $this->db->table('location_library')
            ->select('ID as id, Name')
            ->orderBy('Name', 'ASC')
            ->get()
            ->getResult();

        $lokasiRuangOptions = $this->db->table('locations')
            ->select('ID as id, Name, LocationLibrary_id as library_id')
            ->orderBy('Name', 'ASC')
            ->get()
            ->getResult();

        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';

        $data = [
            'title'                     => 'Laporan Baca di Tempat',
            'columns'                   => $columns,
            'jenisAnggotaOptions'       => $jenisAnggotaOptions,
            'lokasiPerpustakaanOptions' => $lokasiPerpustakaanOptions,
            'lokasiRuangOptions'        => $lokasiRuangOptions,
            'namaPerpustakaan'          => $namaPerpustakaan,
            'lokasiPerpustakaan'        => $lokasiPerpustakaan,
            'logoBase64'                => $this->getLogoBase64(),
        ];

        return view('LaporanBacaDitempat\Views\index', $data);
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
            $page       = max(1, (int) ($this->request->getPost('page') ?: 1));
            $perPageRaw = $this->request->getPost('per_page') ?: 25;
            $perPage    = ($perPageRaw === 'all') ? 500 : max(10, min(500, (int) $perPageRaw));

            // ===================== BUKU SERING DIBACA =====================
            if ($reportType === 'sering_dibaca') {
                $allowedTopCols = array_keys($this->getTopBookColumnLabels());
                $topCols = array_values(array_intersect($allowedTopCols, $columns));
                if (empty($topCols)) {
                    $topCols = $allowedTopCols;
                }

                $builder  = $this->getTopBookBuilder();
                $subSql   = (clone $builder)->getCompiledSelect(false);
                $statRow  = $this->db->query(
                    "SELECT COUNT(*) as total_rows, COALESCE(SUM(jumlah_dibaca), 0) as sum_dibaca FROM ({$subSql}) as _sub"
                )->getRowArray() ?: [];

                $totalAll    = (int) ($statRow['total_rows'] ?? 0);
                $totalDibaca = (int) ($statRow['sum_dibaca'] ?? 0);

                $totalPages = max(1, (int) ceil($totalAll / $perPage));
                if ($page > $totalPages) {
                    $page = $totalPages;
                }
                $offset  = ($page - 1) * $perPage;
                $allRows = $builder->limit($perPage, $offset)->get()->getResultArray();

                $formatted = [];
                foreach ($allRows as $row) {
                    $formatted[] = [
                        'JudulBuku'       => $this->cleanUtf8($row['JudulBuku'] ?? '-'),
                        'Pengarang'       => $this->cleanUtf8($row['Pengarang'] ?? '-'),
                        'Penerbit'        => $this->cleanUtf8($row['Penerbit'] ?? '-'),
                        'TahunTerbit'     => $this->cleanUtf8($row['TahunTerbit'] ?? '-'),
                        'NoPanggil'       => $this->cleanUtf8($row['NoPanggil'] ?? '-'),
                        'NoDDC'           => $this->cleanUtf8($row['NoDDC'] ?? '-'),
                        'jumlah_dibaca'   => (int) ($row['jumlah_dibaca'] ?? 0),
                        'terakhir_dibaca' => !empty($row['terakhir_dibaca']) && strtotime($row['terakhir_dibaca'])
                            ? date('d/m/Y H:i', strtotime($row['terakhir_dibaca']))
                            : '-',
                    ];
                }

                return $this->response->setJSON([
                    'status'            => 'success',
                    'report_type'       => 'sering_dibaca',
                    'server_pagination' => true,
                    'page'              => $page,
                    'per_page'          => $perPage,
                    'total_pages'       => $totalPages,
                    'start_no'          => $offset,
                    'data'              => $formatted,
                    'columns'           => $topCols,
                    'total'             => count($formatted),
                    'total_all'         => $totalAll,
                    'totals'            => [
                        'jumlah_dibaca' => $totalDibaca,
                    ],
                ]);
            }

            // ===================== RINGKASAN =====================
            if ($reportType === 'ringkasan') {
                $builder = $this->getSummaryBuilder($groupBy);
                $rows = $builder->get()->getResultArray();

                $allowedSummaryCols = ['kelompok', 'jumlah_baca', 'jumlah_judul', 'jumlah_eksemplar', 'pembaca_anggota', 'pembaca_non_anggota'];
                $summaryCols = array_values(array_intersect($allowedSummaryCols, array_merge(['kelompok'], $columns)));
                if (count($summaryCols) <= 1) {
                    $summaryCols = $allowedSummaryCols;
                }

                $filteredData = [];
                foreach ($rows as $row) {
                    $filteredData[] = [
                        'kelompok'            => $this->cleanUtf8($row['kelompok'] ?? '-'),
                        'jumlah_baca'         => (int) ($row['jumlah_baca'] ?? 0),
                        'jumlah_judul'        => (int) ($row['jumlah_judul'] ?? 0),
                        'jumlah_eksemplar'    => (int) ($row['jumlah_eksemplar'] ?? 0),
                        'pembaca_anggota'     => (int) ($row['pembaca_anggota'] ?? 0),
                        'pembaca_non_anggota' => (int) ($row['pembaca_non_anggota'] ?? 0),
                    ];
                }

                $totalRow = [
                    'kelompok'            => 'TOTAL KESELURUHAN',
                    'jumlah_baca'         => array_sum(array_column($filteredData, 'jumlah_baca')),
                    'jumlah_judul'        => array_sum(array_column($filteredData, 'jumlah_judul')),
                    'jumlah_eksemplar'    => array_sum(array_column($filteredData, 'jumlah_eksemplar')),
                    'pembaca_anggota'     => array_sum(array_column($filteredData, 'pembaca_anggota')),
                    'pembaca_non_anggota' => array_sum(array_column($filteredData, 'pembaca_non_anggota')),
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
                $validColumns = ['periode', 'no_pengunjung', 'noanggota', 'nama', 'barcode', 'noinduk', 'judul_buku', 'pengarang', 'no_panggil', 'ddc', 'lokasi', 'lok_ruang'];
            }

            $builder    = $this->getDetailBuilder();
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
        $rawCols = $this->request->getPost('columns');
        if (is_string($rawCols)) {
            $selectedColumns = json_decode($rawCols, true) ?: [];
        } elseif (is_array($rawCols)) {
            $selectedColumns = $rawCols;
        } else {
            $selectedColumns = [];
        }

        if (empty($selectedColumns)) {
            return redirect()->back()->with('errors', ['Pilih minimal satu kolom untuk diekspor']);
        }

        $reportType = $this->request->getPost('report_type') ?: 'detail';
        $groupBy    = $this->request->getPost('group_by') ?: 'kelas_ddc';
        $showKop    = $this->request->getPost('kop') === '1';

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();

        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
        $logoPath           = $this->getLogoFilePath();

        // ===================== BUKU SERING DIBACA =====================
        if ($reportType === 'sering_dibaca') {
            $sheet->setTitle('Buku Sering Dibaca');
            $allTopLabels   = $this->getTopBookColumnLabels();
            $allowedTopCols = array_keys($allTopLabels);
            $topCols        = array_values(array_intersect($allowedTopCols, $selectedColumns));
            if (empty($topCols)) {
                $topCols = $allowedTopCols;
            }

            $totalCols  = count($topCols) + 1;
            $lastColStr = Coordinate::stringFromColumnIndex($totalCols);
            $row        = $this->writeExcelKopAndTitle(
                $sheet,
                $showKop,
                $logoPath,
                $namaPerpustakaan,
                $lokasiPerpustakaan,
                'PERINGKAT BUKU SERING DIBACA DI TEMPAT',
                $lastColStr
            );

            $startRowHeader = $row;
            $sheet->setCellValue('A' . $row, 'No');
            $colIdx = 2;
            foreach ($topCols as $colKey) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                $sheet->setCellValue($colLetter . $row, $allTopLabels[$colKey] ?? $colKey);
                $colIdx++;
            }
            $this->styleExcelHeaderRange($sheet, "A{$startRowHeader}:{$lastColStr}{$startRowHeader}");

            $rows = $this->getTopBookBuilder()->limit(500)->get()->getResultArray();
            $row++;
            $no = 1;
            $sumDibaca = 0;

            foreach ($rows as $r) {
                $sheet->setCellValue('A' . $row, $no);
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $colIdx = 2;
                foreach ($topCols as $colKey) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    if ($colKey === 'jumlah_dibaca') {
                        $val = (int) ($r[$colKey] ?? 0);
                        $sheet->setCellValueExplicit($colLetter . $row, $val, DataType::TYPE_NUMERIC);
                        $sheet->getStyle($colLetter . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    } elseif ($colKey === 'terakhir_dibaca') {
                        $val = (!empty($r['terakhir_dibaca']) && strtotime($r['terakhir_dibaca']))
                            ? date('d/m/Y H:i', strtotime($r['terakhir_dibaca']))
                            : '-';
                        $sheet->setCellValueExplicit($colLetter . $row, $val, DataType::TYPE_STRING);
                        $sheet->getStyle($colLetter . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    } else {
                        $val = $this->cleanUtf8($r[$colKey] ?? '-');
                        $sheet->setCellValueExplicit($colLetter . $row, $val, DataType::TYPE_STRING);
                    }
                    $colIdx++;
                }
                $sumDibaca += (int) ($r['jumlah_dibaca'] ?? 0);
                $no++;
                $row++;
            }

            $sheet->setCellValue('A' . $row, '');
            $colIdx = 2;
            $labelPlaced = false;
            foreach ($topCols as $colKey) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                if ($colKey === 'jumlah_dibaca') {
                    $sheet->setCellValueExplicit($colLetter . $row, $sumDibaca, DataType::TYPE_NUMERIC);
                    $sheet->getStyle($colLetter . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                } elseif (!$labelPlaced) {
                    $sheet->setCellValue($colLetter . $row, 'TOTAL (' . count($rows) . ' Judul)');
                    $labelPlaced = true;
                }
                $colIdx++;
            }
            $this->styleExcelFooterRange($sheet, "A{$row}:{$lastColStr}{$row}");
            $this->finalizeExcelSheet($sheet, $startRowHeader, $row, $totalCols, 'Laporan_Buku_Sering_Dibaca_');
        }

        // ===================== RINGKASAN =====================
        if ($reportType === 'ringkasan') {
            $sheet->setTitle('Ringkasan Baca di Tempat');
            $groupLabels = $this->getSummaryGroupLabels();
            $allSummaryHeaders = [
                'kelompok'            => $groupLabels[$groupBy] ?? 'Kelompok',
                'jumlah_baca'         => 'Frekuensi Baca',
                'jumlah_judul'        => 'Jumlah Judul Unik',
                'jumlah_eksemplar'    => 'Jumlah Eksemplar Unik',
                'pembaca_anggota'     => 'Oleh Anggota',
                'pembaca_non_anggota' => 'Oleh Non-Anggota',
            ];

            $allowedSummaryCols = array_keys($allSummaryHeaders);
            $summaryCols        = array_values(array_intersect($allowedSummaryCols, array_merge(['kelompok'], $selectedColumns)));
            if (count($summaryCols) <= 1) {
                $summaryCols = $allowedSummaryCols;
            }

            $totalCols  = count($summaryCols) + 1;
            $lastColStr = Coordinate::stringFromColumnIndex($totalCols);
            $row        = $this->writeExcelKopAndTitle(
                $sheet,
                $showKop,
                $logoPath,
                $namaPerpustakaan,
                $lokasiPerpustakaan,
                'RINGKASAN BACA DI TEMPAT — ' . strtoupper($groupLabels[$groupBy] ?? 'KELOMPOK'),
                $lastColStr
            );

            $startRowHeader = $row;
            $sheet->setCellValue('A' . $row, 'No');
            $colIdx = 2;
            foreach ($summaryCols as $colKey) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                $sheet->setCellValue($colLetter . $row, $allSummaryHeaders[$colKey] ?? $colKey);
                $colIdx++;
            }
            $this->styleExcelHeaderRange($sheet, "A{$startRowHeader}:{$lastColStr}{$startRowHeader}");

            $rows = $this->getSummaryBuilder($groupBy)->get()->getResultArray();
            $row++;
            $no = 1;
            $totals = [
                'jumlah_baca'         => 0,
                'jumlah_judul'        => 0,
                'jumlah_eksemplar'    => 0,
                'pembaca_anggota'     => 0,
                'pembaca_non_anggota' => 0,
            ];

            foreach ($rows as $r) {
                $sheet->setCellValue('A' . $row, $no);
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $colIdx = 2;
                foreach ($summaryCols as $colKey) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    if ($colKey === 'kelompok') {
                        $sheet->setCellValueExplicit($colLetter . $row, $this->cleanUtf8($r['kelompok'] ?? '-'), DataType::TYPE_STRING);
                    } else {
                        $val = (int) ($r[$colKey] ?? 0);
                        $sheet->setCellValueExplicit($colLetter . $row, $val, DataType::TYPE_NUMERIC);
                        $sheet->getStyle($colLetter . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $totals[$colKey] += $val;
                    }
                    $colIdx++;
                }
                $no++;
                $row++;
            }

            $sheet->setCellValue('A' . $row, '');
            $colIdx = 2;
            foreach ($summaryCols as $colKey) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                if ($colKey === 'kelompok') {
                    $sheet->setCellValue($colLetter . $row, 'TOTAL KESELURUHAN');
                } else {
                    $sheet->setCellValueExplicit($colLetter . $row, $totals[$colKey] ?? 0, DataType::TYPE_NUMERIC);
                    $sheet->getStyle($colLetter . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
                $colIdx++;
            }
            $this->styleExcelFooterRange($sheet, "A{$row}:{$lastColStr}{$row}");
            $this->finalizeExcelSheet($sheet, $startRowHeader, $row, $totalCols, 'Ringkasan_Baca_di_Tempat_');
        }

        // ===================== DETAIL =====================
        $sheet->setTitle('Detail Baca di Tempat');
        $columnMap    = $this->getAllColumnLabels();
        $validColumns = array_values(array_intersect($selectedColumns, array_keys($columnMap)));
        if (empty($validColumns)) {
            $validColumns = ['periode', 'no_pengunjung', 'noanggota', 'nama', 'barcode', 'noinduk', 'judul_buku', 'pengarang', 'no_panggil', 'ddc', 'lokasi', 'lok_ruang'];
        }

        $totalCols  = count($validColumns) + 1;
        $lastColStr = Coordinate::stringFromColumnIndex($totalCols);
        $row        = $this->writeExcelKopAndTitle(
            $sheet,
            $showKop,
            $logoPath,
            $namaPerpustakaan,
            $lokasiPerpustakaan,
            'LAPORAN DETAIL BACA DI TEMPAT',
            $lastColStr
        );

        $startRowHeader = $row;
        $sheet->setCellValue('A' . $row, 'No');
        $colIdx = 2;
        foreach ($validColumns as $colKey) {
            $colLetter = Coordinate::stringFromColumnIndex($colIdx);
            $sheet->setCellValue($colLetter . $row, $columnMap[$colKey] ?? $colKey);
            $colIdx++;
        }
        $this->styleExcelHeaderRange($sheet, "A{$startRowHeader}:{$lastColStr}{$startRowHeader}");

        $rows = $this->getDetailBuilder()->get()->getResultArray();
        $row++;
        $no = 1;

        foreach ($rows as $r) {
            $sheet->setCellValue('A' . $row, $no);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $colIdx = 2;
            foreach ($validColumns as $colKey) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                $val = $this->formatArrayValue($r, $colKey);
                $sheet->setCellValueExplicit($colLetter . $row, (string) $val, DataType::TYPE_STRING);
                if (in_array($colKey, ['periode', 'no_pengunjung', 'noanggota', 'barcode', 'noinduk', 'ddc', 'tahun_terbit'], true)) {
                    $sheet->getStyle($colLetter . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
                $colIdx++;
            }
            $no++;
            $row++;
        }

        // Footer row
        $sheet->setCellValue('A' . $row, '');
        $sheet->setCellValue('B' . $row, 'TOTAL BACA DI TEMPAT: ' . count($rows) . ' Data');
        if ($totalCols > 2) {
            $sheet->mergeCells("B{$row}:{$lastColStr}{$row}");
        }
        $this->styleExcelFooterRange($sheet, "A{$row}:{$lastColStr}{$row}");
        $this->finalizeExcelSheet($sheet, $startRowHeader, $row, $totalCols, 'Laporan_Detail_Baca_di_Tempat_');
    }

    public function exportPdf()
    {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);

        $rawCols = $this->request->getPost('columns');
        if (is_string($rawCols)) {
            $selectedColumns = json_decode($rawCols, true) ?: [];
        } elseif (is_array($rawCols)) {
            $selectedColumns = $rawCols;
        } else {
            $selectedColumns = [];
        }

        if (empty($selectedColumns)) {
            return redirect()->back()->with('errors', ['Pilih minimal satu kolom untuk diekspor']);
        }

        $reportType = $this->request->getPost('report_type') ?: 'detail';
        $groupBy    = $this->request->getPost('group_by') ?: 'kelas_ddc';
        $showKop    = $this->request->getPost('kop') === '1';

        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
        $logoBase64         = $showKop ? $this->getLogoBase64() : '';

        $headers = [];
        $rowsOut = [];
        $footerCells = [];
        $reportTitle = 'LAPORAN DETAIL BACA DI TEMPAT';

        if ($reportType === 'sering_dibaca') {
            $reportTitle    = 'PERINGKAT BUKU SERING DIBACA DI TEMPAT';
            $allTopLabels   = $this->getTopBookColumnLabels();
            $allowedTopCols = array_keys($allTopLabels);
            $topCols        = array_values(array_intersect($allowedTopCols, $selectedColumns));
            if (empty($topCols)) {
                $topCols = $allowedTopCols;
            }

            foreach ($topCols as $colKey) {
                $headers[$colKey] = $allTopLabels[$colKey] ?? $colKey;
            }

            $rows = $this->getTopBookBuilder()->limit(500)->get()->getResultArray();
            $sumDibaca = 0;

            foreach ($rows as $r) {
                $item = [];
                foreach ($topCols as $colKey) {
                    if ($colKey === 'jumlah_dibaca') {
                        $item[$colKey] = (int) ($r[$colKey] ?? 0);
                    } elseif ($colKey === 'terakhir_dibaca') {
                        $item[$colKey] = (!empty($r['terakhir_dibaca']) && strtotime($r['terakhir_dibaca']))
                            ? date('d/m/Y H:i', strtotime($r['terakhir_dibaca']))
                            : '-';
                    } else {
                        $item[$colKey] = $this->cleanUtf8($r[$colKey] ?? '-');
                    }
                }
                $sumDibaca += (int) ($r['jumlah_dibaca'] ?? 0);
                $rowsOut[] = $item;
            }

            $labelPlaced = false;
            foreach ($topCols as $colKey) {
                if ($colKey === 'jumlah_dibaca') {
                    $footerCells[$colKey] = $sumDibaca;
                } elseif (!$labelPlaced) {
                    $footerCells[$colKey] = 'TOTAL (' . count($rowsOut) . ' Judul)';
                    $labelPlaced = true;
                } else {
                    $footerCells[$colKey] = '';
                }
            }
        } elseif ($reportType === 'ringkasan') {
            $groupLabels = $this->getSummaryGroupLabels();
            $reportTitle = 'RINGKASAN BACA DI TEMPAT — ' . strtoupper($groupLabels[$groupBy] ?? 'KELOMPOK');
            $allSummaryHeaders = [
                'kelompok'            => $groupLabels[$groupBy] ?? 'Kelompok',
                'jumlah_baca'         => 'Frekuensi Baca',
                'jumlah_judul'        => 'Jumlah Judul Unik',
                'jumlah_eksemplar'    => 'Jumlah Eksemplar Unik',
                'pembaca_anggota'     => 'Oleh Anggota',
                'pembaca_non_anggota' => 'Oleh Non-Anggota',
            ];
            $allowedSummaryCols = array_keys($allSummaryHeaders);
            $summaryCols        = array_values(array_intersect($allowedSummaryCols, array_merge(['kelompok'], $selectedColumns)));
            if (count($summaryCols) <= 1) {
                $summaryCols = $allowedSummaryCols;
            }

            foreach ($summaryCols as $colKey) {
                $headers[$colKey] = $allSummaryHeaders[$colKey] ?? $colKey;
            }

            $rows = $this->getSummaryBuilder($groupBy)->get()->getResultArray();
            $totals = [
                'jumlah_baca'         => 0,
                'jumlah_judul'        => 0,
                'jumlah_eksemplar'    => 0,
                'pembaca_anggota'     => 0,
                'pembaca_non_anggota' => 0,
            ];

            foreach ($rows as $r) {
                $item = [];
                foreach ($summaryCols as $colKey) {
                    if ($colKey === 'kelompok') {
                        $item[$colKey] = $this->cleanUtf8($r['kelompok'] ?? '-');
                    } else {
                        $val = (int) ($r[$colKey] ?? 0);
                        $item[$colKey] = $val;
                        $totals[$colKey] += $val;
                    }
                }
                $rowsOut[] = $item;
            }

            foreach ($summaryCols as $colKey) {
                if ($colKey === 'kelompok') {
                    $footerCells[$colKey] = 'TOTAL KESELURUHAN';
                } else {
                    $footerCells[$colKey] = $totals[$colKey] ?? 0;
                }
            }
        } else {
            $columnMap    = $this->getAllColumnLabels();
            $validColumns = array_values(array_intersect($selectedColumns, array_keys($columnMap)));
            if (empty($validColumns)) {
                $validColumns = ['periode', 'no_pengunjung', 'noanggota', 'nama', 'barcode', 'noinduk', 'judul_buku', 'pengarang', 'no_panggil', 'ddc', 'lokasi', 'lok_ruang'];
            }

            foreach ($validColumns as $colKey) {
                $headers[$colKey] = $columnMap[$colKey] ?? $colKey;
            }

            $builder = $this->getDetailBuilder();
            $rows    = $builder->limit(3000)->get()->getResultArray();

            foreach ($rows as $r) {
                $item = [];
                foreach ($validColumns as $colKey) {
                    $item[$colKey] = $this->formatArrayValue($r, $colKey);
                }
                $rowsOut[] = $item;
            }
        }

        $centerCols = ['jumlah_baca', 'jumlah_judul', 'jumlah_eksemplar', 'pembaca_anggota', 'pembaca_non_anggota', 'jumlah_dibaca', 'terakhir_dibaca', 'periode', 'no_pengunjung', 'noanggota', 'barcode', 'noinduk', 'ddc', 'tahun_terbit'];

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
            table.data tfoot td { background-color: #f3f4f6; font-weight: bold; border-top: 2px solid #374151; }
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
            $html .= '<div class="kop-sub">Dicetak pada: ' . date('d/m/Y H:i') . '</div></td>';
            $html .= '</tr></table></div>';
        }

        $html .= '<div class="report-title">' . esc($reportTitle) . '</div>';
        $html .= '<table class="data"><thead><tr><th class="text-center" style="width:28px;">No</th>';
        foreach ($headers as $colKey => $label) {
            $center = in_array($colKey, $centerCols, true) ? ' class="text-center"' : '';
            $html .= '<th' . $center . '>' . esc($label) . '</th>';
        }
        $html .= '</tr></thead><tbody>';

        $no = 1;
        foreach ($rowsOut as $r) {
            $html .= '<tr><td class="text-center">' . $no++ . '</td>';
            foreach (array_keys($headers) as $colKey) {
                $center = in_array($colKey, $centerCols, true) ? ' class="text-center"' : '';
                $html .= '<td' . $center . '>' . esc((string) ($r[$colKey] ?? '-')) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody>';

        if (!empty($footerCells)) {
            $html .= '<tfoot><tr><td></td>';
            foreach (array_keys($headers) as $colKey) {
                $center = in_array($colKey, $centerCols, true) ? ' class="text-center"' : '';
                $html .= '<td' . $center . '>' . esc((string) ($footerCells[$colKey] ?? '')) . '</td>';
            }
            $html .= '</tr></tfoot>';
        }

        $html .= '</table>';
        $html .= '<div class="footer-note">Total Baris: ' . count($rowsOut) . ' data</div>';
        $html .= '</body></html>';

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', false);
        $options->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', count($headers) > 5 ? 'landscape' : 'portrait');
        $dompdf->render();

        $fileName = 'Laporan_Baca_di_Tempat_' . date('d-m-Y_His') . '.pdf';
        $dompdf->stream($fileName, ['Attachment' => true]);
        exit;
    }

    // ===================== QUERY BUILDERS =====================

    protected function getDetailBuilder()
    {
        $builder = $this->db->table('bacaditempat b');
        $builder->select([
            'b.ID',
            'b.CreateDate as periode',
            "COALESCE(NULLIF(TRIM(b.NoPengunjung), ''), '-') as no_pengunjung",
            "COALESCE(NULLIF(TRIM(m.MemberNo), ''), '-') as noanggota",
            "CASE
                WHEN b.Member_id IS NOT NULL AND TRIM(COALESCE(m.Fullname, '')) != '' THEN TRIM(m.Fullname)
                ELSE COALESCE((SELECT mg.Nama FROM memberguesses mg WHERE mg.NoPengunjung = b.NoPengunjung LIMIT 1), NULLIF(TRIM(b.NoPengunjung), ''), 'Pengunjung Non-Anggota')
            END as nama",
            "CASE
                WHEN b.Member_id IS NOT NULL THEN COALESCE(NULLIF(TRIM(ja.jenisanggota), ''), 'Anggota')
                ELSE 'Non Anggota'
            END as jenis_anggota",
            "COALESCE(NULLIF(TRIM(col.NomorBarcode), ''), '-') as barcode",
            "COALESCE(NULLIF(TRIM(col.NoInduk), ''), '-') as noinduk",
            "COALESCE(NULLIF(TRIM(cat.Title), ''), '-') as judul_buku",
            "COALESCE(NULLIF(TRIM(cat.Author), ''), '-') as pengarang",
            "COALESCE(NULLIF(TRIM(cat.Publisher), ''), '-') as penerbit",
            "COALESCE(NULLIF(TRIM(cat.PublishYear), ''), '-') as tahun_terbit",
            "COALESCE(NULLIF(TRIM(col.CallNumber), ''), NULLIF(TRIM(cat.CallNumber), ''), '-') as no_panggil",
            "COALESCE(NULLIF(TRIM(cat.DeweyNo), ''), '-') as ddc",
            "COALESCE(NULLIF(TRIM(ll.Name), ''), '-') as lokasi",
            "COALESCE(NULLIF(TRIM(loc.Name), ''), '-') as lok_ruang",
        ], false);

        $this->applyBaseJoinsAndFilters($builder);
        $builder->orderBy('b.CreateDate', 'DESC');
        return $builder;
    }

    protected function getSummaryBuilder(string $groupBy)
    {
        $builder = $this->db->table('bacaditempat b');
        $this->applyBaseJoinsAndFilters($builder);

        $ddcExpr = "CASE
            WHEN LEFT(TRIM(cat.DeweyNo), 1) = '0' THEN '000 - Karya Umum & Komputer'
            WHEN LEFT(TRIM(cat.DeweyNo), 1) = '1' THEN '100 - Filsafat & Psikologi'
            WHEN LEFT(TRIM(cat.DeweyNo), 1) = '2' THEN '200 - Agama'
            WHEN LEFT(TRIM(cat.DeweyNo), 1) = '3' THEN '300 - Ilmu Sosial'
            WHEN LEFT(TRIM(cat.DeweyNo), 1) = '4' THEN '400 - Bahasa'
            WHEN LEFT(TRIM(cat.DeweyNo), 1) = '5' THEN '500 - Sains & Matematika'
            WHEN LEFT(TRIM(cat.DeweyNo), 1) = '6' THEN '600 - Teknologi & Terapan'
            WHEN LEFT(TRIM(cat.DeweyNo), 1) = '7' THEN '700 - Kesenian & Olahraga'
            WHEN LEFT(TRIM(cat.DeweyNo), 1) = '8' THEN '800 - Kesusastraan'
            WHEN LEFT(TRIM(cat.DeweyNo), 1) = '9' THEN '900 - Sejarah & Geografi'
            ELSE 'Tanpa DDC / Lainnya'
        END";

        $groupExprMap = [
            'kelas_ddc'           => $ddcExpr,
            'lokasi_ruang'        => "COALESCE(NULLIF(TRIM(loc.Name), ''), 'Tanpa Lokasi Ruang')",
            'lokasi_perpustakaan' => "COALESCE(NULLIF(TRIM(ll.Name), ''), 'Tanpa Lokasi Perpustakaan')",
            'jenis_anggota'       => "CASE WHEN b.Member_id IS NOT NULL THEN COALESCE(NULLIF(TRIM(ja.jenisanggota), ''), 'Anggota') ELSE 'Non Anggota' END",
            'worksheet'           => "COALESCE(NULLIF(TRIM(ws.Name), ''), 'Lainnya')",
            'penerbit'            => "COALESCE(NULLIF(TRIM(cat.Publisher), ''), 'Tanpa Penerbit')",
            'tanggal'             => "DATE_FORMAT(b.CreateDate, '%Y-%m-%d')",
        ];

        $groupExpr = $groupExprMap[$groupBy] ?? $groupExprMap['kelas_ddc'];

        $builder->select([
            "{$groupExpr} as kelompok",
            "COUNT(b.ID) as jumlah_baca",
            "COUNT(DISTINCT col.Catalog_id) as jumlah_judul",
            "COUNT(DISTINCT b.Collection_id) as jumlah_eksemplar",
            "SUM(CASE WHEN b.Member_id IS NOT NULL THEN 1 ELSE 0 END) as pembaca_anggota",
            "SUM(CASE WHEN b.Member_id IS NULL THEN 1 ELSE 0 END) as pembaca_non_anggota",
        ], false);

        $builder->groupBy('kelompok');
        if ($groupBy === 'tanggal') {
            $builder->orderBy('kelompok', 'DESC');
        } elseif ($groupBy === 'kelas_ddc') {
            $builder->orderBy('kelompok', 'ASC');
        } else {
            $builder->orderBy('jumlah_baca', 'DESC');
        }

        return $builder;
    }

    protected function getTopBookBuilder()
    {
        $builder = $this->db->table('bacaditempat b');
        $builder->select([
            "COALESCE(NULLIF(TRIM(cat.Title), ''), '-') as JudulBuku",
            "COALESCE(NULLIF(TRIM(cat.Author), ''), '-') as Pengarang",
            "COALESCE(NULLIF(TRIM(cat.Publisher), ''), '-') as Penerbit",
            "COALESCE(NULLIF(TRIM(cat.PublishYear), ''), '-') as TahunTerbit",
            "COALESCE(NULLIF(TRIM(col.CallNumber), ''), NULLIF(TRIM(cat.CallNumber), ''), '-') as NoPanggil",
            "COALESCE(NULLIF(TRIM(cat.DeweyNo), ''), '-') as NoDDC",
            "COUNT(b.ID) as jumlah_dibaca",
            "MAX(b.CreateDate) as terakhir_dibaca",
        ], false);

        $this->applyBaseJoinsAndFilters($builder);
        $builder->groupBy('cat.ID');
        $builder->orderBy('jumlah_dibaca', 'DESC');
        $builder->orderBy('terakhir_dibaca', 'DESC');

        return $builder;
    }

    protected function applyBaseJoinsAndFilters($builder): void
    {
        $builder->join('collections col', 'col.ID = b.Collection_id', 'inner');
        $builder->join('catalogs cat', 'cat.ID = col.Catalog_id', 'inner');
        $builder->join('worksheets ws', 'ws.ID = cat.Worksheet_id', 'left');
        $builder->join('members m', 'm.ID = b.Member_id', 'left');
        $builder->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left');
        $builder->join('location_library ll', 'll.ID = col.Location_Library_id', 'left');
        $builder->join('locations loc', 'loc.ID = col.Location_id', 'left');

        $startDate         = trim((string) $this->request->getPost('start_date'));
        $endDate           = trim((string) $this->request->getPost('end_date'));
        $bookKeyword       = trim((string) $this->request->getPost('book_keyword'));
        $memberKeyword     = trim((string) $this->request->getPost('member_keyword'));
        $locationLibraryId = trim((string) $this->request->getPost('location_library_id'));
        $locationId        = trim((string) $this->request->getPost('location_id'));
        $ddcClass          = trim((string) $this->request->getPost('ddc_class'));
        $jenisAnggota      = trim((string) $this->request->getPost('jenis_anggota'));

        if ($startDate !== '') {
            $builder->where('b.CreateDate >=', $startDate . ' 00:00:00');
        }
        if ($endDate !== '') {
            $builder->where('b.CreateDate <=', $endDate . ' 23:59:59');
        }
        if ($bookKeyword !== '') {
            $builder->groupStart()
                ->like('cat.Title', $bookKeyword)
                ->orLike('cat.Author', $bookKeyword)
                ->orLike('cat.Publisher', $bookKeyword)
                ->orLike('col.NomorBarcode', $bookKeyword)
                ->orLike('col.NoInduk', $bookKeyword)
                ->groupEnd();
        }
        if ($memberKeyword !== '') {
            $builder->groupStart()
                ->like('m.Fullname', $memberKeyword)
                ->orLike('m.MemberNo', $memberKeyword)
                ->orLike('b.NoPengunjung', $memberKeyword)
                ->groupEnd();
        }
        if ($locationLibraryId !== '') {
            $builder->where('col.Location_Library_id', $locationLibraryId);
        }
        if ($locationId !== '') {
            $builder->where('col.Location_id', $locationId);
        }
        if ($ddcClass !== '' && preg_match('/^[0-9]/', $ddcClass)) {
            $digit = substr($ddcClass, 0, 1);
            $builder->where("LEFT(TRIM(cat.DeweyNo), 1) =", $digit);
        }
        if ($jenisAnggota !== '') {
            if ($jenisAnggota === 'NON_ANGGOTA') {
                $builder->where('b.Member_id IS NULL');
            } else {
                $builder->where('m.JenisAnggota_id', $jenisAnggota);
            }
        }
    }

    // ===================== HELPERS =====================

    protected function getAllColumnLabels(): array
    {
        return [
            'periode'       => 'Tanggal Baca',
            'no_pengunjung' => 'No. Kunjungan',
            'noanggota'     => 'No. Anggota',
            'nama'          => 'Nama Pembaca',
            'jenis_anggota' => 'Jenis Anggota',
            'barcode'       => 'Nomor Barcode',
            'noinduk'       => 'No. Induk',
            'judul_buku'    => 'Judul Buku',
            'pengarang'     => 'Pengarang',
            'penerbit'      => 'Penerbit',
            'tahun_terbit'  => 'Tahun Terbit',
            'no_panggil'    => 'No. Panggil',
            'ddc'           => 'Kode DDC',
            'lokasi'        => 'Lokasi Perpustakaan',
            'lok_ruang'     => 'Lokasi Ruang',
        ];
    }

    protected function getTopBookColumnLabels(): array
    {
        return [
            'JudulBuku'       => 'Judul Buku',
            'Pengarang'       => 'Pengarang',
            'Penerbit'        => 'Penerbit',
            'TahunTerbit'     => 'Tahun Terbit',
            'NoPanggil'       => 'No. Panggil',
            'NoDDC'           => 'Kode DDC',
            'jumlah_dibaca'   => 'Frekuensi Dibaca',
            'terakhir_dibaca' => 'Terakhir Dibaca',
        ];
    }

    protected function getSummaryGroupLabels(): array
    {
        return [
            'kelas_ddc'           => 'Kelas Besar DDC (000–900)',
            'lokasi_ruang'        => 'Lokasi Ruang',
            'lokasi_perpustakaan' => 'Lokasi Perpustakaan',
            'jenis_anggota'       => 'Jenis Anggota / Pengunjung',
            'worksheet'           => 'Jenis Bahan (Worksheet)',
            'penerbit'            => 'Penerbit',
            'tanggal'             => 'Tanggal Baca',
        ];
    }

    protected function formatArrayValue(array $row, string $col)
    {
        $val = $row[$col] ?? '';
        if ($col === 'periode') {
            if (!empty($val) && strtotime($val)) {
                return date('d/m/Y H:i', strtotime($val));
            }
            return '-';
        }
        return $this->cleanUtf8($val !== '' && $val !== null ? $val : '-');
    }

    protected function cleanUtf8($str): string
    {
        if ($str === null || $str === '') {
            return '-';
        }
        return mb_convert_encoding((string) $str, 'UTF-8', 'UTF-8');
    }

    protected function writeExcelKopAndTitle($sheet, bool $showKop, string $logoPath, string $namaPerpustakaan, string $lokasiPerpustakaan, string $reportTitle, string $lastColStr): int
    {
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

            $sheet->setCellValue('B3', 'Dicetak pada: ' . date('d/m/Y H:i'));
            $sheet->getStyle('B3')->getFont()->setItalic(true)->setSize(9)->getColor()->setARGB('FF6B7280');

            $sheet->getRowDimension(1)->setRowHeight(18);
            $sheet->getRowDimension(2)->setRowHeight(16);
            $sheet->getRowDimension(3)->setRowHeight(16);

            $sheet->getStyle("A3:{$lastColStr}3")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_MEDIUM);
            $row = 5;
        }

        $sheet->setCellValue("A{$row}", $reportTitle);
        $sheet->mergeCells("A{$row}:{$lastColStr}{$row}");
        $sheet->getStyle("A{$row}")->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getRowDimension($row)->setRowHeight(22);

        return $row + 2;
    }

    protected function styleExcelHeaderRange($sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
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
    }

    protected function styleExcelFooterRange($sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 10,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFF3F4F6'],
            ],
            'borders' => [
                'top'    => ['borderStyle' => Border::BORDER_MEDIUM],
                'bottom' => ['borderStyle' => Border::BORDER_DOUBLE],
            ],
        ]);
    }

    protected function finalizeExcelSheet($sheet, int $startRowHeader, int $lastRow, int $totalCols, string $filePrefix): void
    {
        $lastColStr = Coordinate::stringFromColumnIndex($totalCols);
        $sheet->getStyle("A{$startRowHeader}:{$lastColStr}{$lastRow}")
            ->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        for ($i = 1; $i <= $totalCols; $i++) {
            $colLetter = Coordinate::stringFromColumnIndex($i);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $sheet->freezePane('A' . ($startRowHeader + 1));

        $writer   = new Xlsx($sheet->getParent());
        $fileName = $filePrefix . date('d-m-Y_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}
