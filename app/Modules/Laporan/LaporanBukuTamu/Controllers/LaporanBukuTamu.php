<?php

namespace LaporanBukuTamu\Controllers;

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

class LaporanBukuTamu extends \Base\Controllers\BaseController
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
        $this->guestModel = new \LaporanBukuTamu\Models\GuestModel();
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

        $genderOptions = $this->db->table('jenis_kelamin')
            ->select('ID as id, Name')
            ->orderBy('Name', 'ASC')
            ->get()
            ->getResult();

        $locationOptions = $this->db->table('location_library')
            ->select('ID as code, Name as name')
            ->orderBy('Name', 'ASC')
            ->get()
            ->getResult();

        $roomOptions = $this->db->table('locations')
            ->select('ID as id, Name as name, LocationLibrary_id as library_id')
            ->orderBy('Name', 'ASC')
            ->get()
            ->getResult();

        $destinationOptions = $this->db->table('tujuan_kunjungan')
            ->select('ID as code, TujuanKunjungan as name')
            ->orderBy('TujuanKunjungan', 'ASC')
            ->get()
            ->getResult();

        $jobOptions = $this->db->table('master_pekerjaan')
            ->select('id, Pekerjaan')
            ->orderBy('Pekerjaan', 'ASC')
            ->get()
            ->getResult();

        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';

        $data = [
            'title'              => 'Laporan Buku Tamu',
            'columns'            => $columns,
            'genderOptions'      => $genderOptions,
            'jobOptions'         => $jobOptions,
            'locationOptions'    => $locationOptions,
            'roomOptions'        => $roomOptions,
            'destinationOptions' => $destinationOptions,
            'namaPerpustakaan'   => $namaPerpustakaan,
            'lokasiPerpustakaan' => $lokasiPerpustakaan,
            'logoBase64'         => $this->getLogoBase64(),
        ];

        return view('LaporanBukuTamu\Views\index', $data);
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
            $groupBy    = $this->request->getPost('group_by') ?: 'kriteria';
            $page       = max(1, (int) ($this->request->getPost('page') ?: 1));
            $perPageRaw = $this->request->getPost('per_page') ?: 25;
            $perPage    = ($perPageRaw === 'all') ? 500 : max(10, min(500, (int) $perPageRaw));

            // ===================== ANGGOTA AKTIF BERKUNJUNG =====================
            if ($reportType === 'aktif_kunjung') {
                $allowedActiveCols = array_keys($this->getActiveVisitorColumnLabels());
                $activeCols = array_values(array_intersect($allowedActiveCols, $columns));
                if (empty($activeCols)) {
                    $activeCols = $allowedActiveCols;
                }

                $builder  = $this->getActiveVisitorBuilder();
                $subSql   = (clone $builder)->getCompiledSelect(false);
                $statRow  = $this->db->query(
                    "SELECT COUNT(*) as total_rows, COALESCE(SUM(jumlah_kunjungan), 0) as sum_kunjungan FROM ({$subSql}) as _sub"
                )->getRowArray() ?: [];

                $totalAll       = (int) ($statRow['total_rows'] ?? 0);
                $totalKunjungan = (int) ($statRow['sum_kunjungan'] ?? 0);

                $totalPages = max(1, (int) ceil($totalAll / $perPage));
                if ($page > $totalPages) {
                    $page = $totalPages;
                }
                $offset  = ($page - 1) * $perPage;
                $allRows = $builder->limit($perPage, $offset)->get()->getResultArray();

                $formatted = [];
                foreach ($allRows as $row) {
                    $formatted[] = [
                        'NoAnggota'          => $this->cleanUtf8($row['NoAnggota'] ?? '-'),
                        'Nama'               => $this->cleanUtf8($row['Nama'] ?? '-'),
                        'JenisKelamin'       => $this->cleanUtf8($row['JenisKelamin'] ?? '-'),
                        'JenisAnggota'       => $this->cleanUtf8($row['JenisAnggota'] ?? '-'),
                        'Pekerjaan'          => $this->cleanUtf8($row['Pekerjaan'] ?? '-'),
                        'Pendidikan'         => $this->cleanUtf8($row['Pendidikan'] ?? '-'),
                        'jumlah_kunjungan'   => (int) ($row['jumlah_kunjungan'] ?? 0),
                        'kunjungan_terakhir' => !empty($row['kunjungan_terakhir']) && strtotime($row['kunjungan_terakhir'])
                            ? date('d/m/Y H:i', strtotime($row['kunjungan_terakhir']))
                            : '-',
                    ];
                }

                return $this->response->setJSON([
                    'status'            => 'success',
                    'report_type'       => 'aktif_kunjung',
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
                        'jumlah_kunjungan' => $totalKunjungan,
                    ],
                ]);
            }

            // ===================== RINGKASAN =====================
            if ($reportType === 'ringkasan') {
                $builder = $this->getSummaryBuilder($groupBy);
                $rows = $builder->get()->getResultArray();

                $allowedSummaryCols = ['kelompok', 'jumlah_kunjungan', 'total_pengunjung', 'anggota', 'non_anggota', 'rombongan'];
                $summaryCols = array_values(array_intersect($allowedSummaryCols, array_merge(['kelompok'], $columns)));
                if (count($summaryCols) <= 1) {
                    $summaryCols = $allowedSummaryCols;
                }

                $filteredData = [];
                foreach ($rows as $row) {
                    $filteredData[] = [
                        'kelompok'         => $this->cleanUtf8($row['kelompok'] ?? '-'),
                        'jumlah_kunjungan' => (int) ($row['jumlah_kunjungan'] ?? 0),
                        'total_pengunjung' => (int) ($row['total_pengunjung'] ?? 0),
                        'anggota'          => (int) ($row['anggota'] ?? 0),
                        'non_anggota'      => (int) ($row['non_anggota'] ?? 0),
                        'rombongan'        => (int) ($row['rombongan'] ?? 0),
                    ];
                }

                $totalRow = [
                    'kelompok'         => 'TOTAL KESELURUHAN',
                    'jumlah_kunjungan' => array_sum(array_column($filteredData, 'jumlah_kunjungan')),
                    'total_pengunjung' => array_sum(array_column($filteredData, 'total_pengunjung')),
                    'anggota'          => array_sum(array_column($filteredData, 'anggota')),
                    'non_anggota'      => array_sum(array_column($filteredData, 'non_anggota')),
                    'rombongan'        => array_sum(array_column($filteredData, 'rombongan')),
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
                $validColumns = ['no_pengunjung', 'tgl_kunjungan', 'nama', 'ket', 'jumlah_orang', 'gender', 'pekerjaan', 'pendidikan', 'lokasi', 'lok_ruang', 'tujuan'];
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
        $groupBy    = $this->request->getPost('group_by') ?: 'kriteria';
        $showKop    = $this->request->getPost('kop') === '1';

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();

        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
        $logoPath           = $this->getLogoFilePath();

        // ===================== ANGGOTA AKTIF BERKUNJUNG =====================
        if ($reportType === 'aktif_kunjung') {
            $sheet->setTitle('Anggota Aktif Berkunjung');
            $allActiveLabels   = $this->getActiveVisitorColumnLabels();
            $allowedActiveCols = array_keys($allActiveLabels);
            $activeCols        = array_values(array_intersect($allowedActiveCols, $selectedColumns));
            if (empty($activeCols)) {
                $activeCols = $allowedActiveCols;
            }

            $totalCols  = count($activeCols) + 1;
            $lastColStr = Coordinate::stringFromColumnIndex($totalCols);
            $row        = $this->writeExcelKopAndTitle(
                $sheet,
                $showKop,
                $logoPath,
                $namaPerpustakaan,
                $lokasiPerpustakaan,
                'PERINGKAT ANGGOTA AKTIF BERKUNJUNG',
                $lastColStr
            );

            $startRowHeader = $row;
            $sheet->setCellValue('A' . $row, 'No');
            $colIdx = 2;
            foreach ($activeCols as $colKey) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                $sheet->setCellValue($colLetter . $row, $allActiveLabels[$colKey] ?? $colKey);
                $colIdx++;
            }
            $this->styleExcelHeaderRange($sheet, "A{$startRowHeader}:{$lastColStr}{$startRowHeader}");

            $rows = $this->getActiveVisitorBuilder()->limit(500)->get()->getResultArray();
            $row++;
            $no = 1;
            $sumKunjungan = 0;

            foreach ($rows as $r) {
                $sheet->setCellValue('A' . $row, $no);
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $colIdx = 2;
                foreach ($activeCols as $colKey) {
                    $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                    if ($colKey === 'jumlah_kunjungan') {
                        $val = (int) ($r[$colKey] ?? 0);
                        $sheet->setCellValueExplicit($colLetter . $row, $val, DataType::TYPE_NUMERIC);
                        $sheet->getStyle($colLetter . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    } elseif ($colKey === 'kunjungan_terakhir') {
                        $val = (!empty($r['kunjungan_terakhir']) && strtotime($r['kunjungan_terakhir']))
                            ? date('d/m/Y H:i', strtotime($r['kunjungan_terakhir']))
                            : '-';
                        $sheet->setCellValueExplicit($colLetter . $row, $val, DataType::TYPE_STRING);
                        $sheet->getStyle($colLetter . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    } else {
                        $val = $this->cleanUtf8($r[$colKey] ?? '-');
                        $sheet->setCellValueExplicit($colLetter . $row, $val, DataType::TYPE_STRING);
                    }
                    $colIdx++;
                }
                $sumKunjungan += (int) ($r['jumlah_kunjungan'] ?? 0);
                $no++;
                $row++;
            }

            $sheet->setCellValue('A' . $row, '');
            $colIdx = 2;
            $labelPlaced = false;
            foreach ($activeCols as $colKey) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                if ($colKey === 'jumlah_kunjungan') {
                    $sheet->setCellValueExplicit($colLetter . $row, $sumKunjungan, DataType::TYPE_NUMERIC);
                    $sheet->getStyle($colLetter . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                } elseif (!$labelPlaced) {
                    $sheet->setCellValue($colLetter . $row, 'TOTAL (' . count($rows) . ' Anggota)');
                    $labelPlaced = true;
                }
                $colIdx++;
            }
            $this->styleExcelFooterRange($sheet, "A{$row}:{$lastColStr}{$row}");
            $this->finalizeExcelSheet($sheet, $startRowHeader, $row, $totalCols, 'Laporan_Anggota_Aktif_Berkunjung_');
        }

        // ===================== RINGKASAN =====================
        if ($reportType === 'ringkasan') {
            $sheet->setTitle('Ringkasan Buku Tamu');
            $groupLabels = $this->getSummaryGroupLabels();
            $allSummaryHeaders = [
                'kelompok'         => $groupLabels[$groupBy] ?? 'Kelompok',
                'jumlah_kunjungan' => 'Frekuensi Kunjungan',
                'total_pengunjung' => 'Total Orang',
                'anggota'          => 'Anggota',
                'non_anggota'      => 'Non Anggota',
                'rombongan'        => 'Personel Rombongan',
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
                'RINGKASAN BUKU TAMU — ' . strtoupper($groupLabels[$groupBy] ?? 'KELOMPOK'),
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
                'jumlah_kunjungan' => 0,
                'total_pengunjung' => 0,
                'anggota'          => 0,
                'non_anggota'      => 0,
                'rombongan'        => 0,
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
            $this->finalizeExcelSheet($sheet, $startRowHeader, $row, $totalCols, 'Ringkasan_Buku_Tamu_');
        }

        // ===================== DETAIL =====================
        $sheet->setTitle('Detail Buku Tamu');
        $columnMap    = $this->getAllColumnLabels();
        $validColumns = array_values(array_intersect($selectedColumns, array_keys($columnMap)));
        if (empty($validColumns)) {
            $validColumns = ['no_pengunjung', 'tgl_kunjungan', 'nama', 'ket', 'jumlah_orang', 'gender', 'pekerjaan', 'pendidikan', 'lokasi', 'lok_ruang', 'tujuan'];
        }

        $totalCols  = count($validColumns) + 1;
        $lastColStr = Coordinate::stringFromColumnIndex($totalCols);
        $row        = $this->writeExcelKopAndTitle(
            $sheet,
            $showKop,
            $logoPath,
            $namaPerpustakaan,
            $lokasiPerpustakaan,
            'LAPORAN DETAIL BUKU TAMU',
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
        $totalOrang = 0;

        foreach ($rows as $r) {
            $sheet->setCellValue('A' . $row, $no);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $colIdx = 2;
            foreach ($validColumns as $colKey) {
                $colLetter = Coordinate::stringFromColumnIndex($colIdx);
                $val = $this->formatArrayValue($r, $colKey);
                if ($colKey === 'jumlah_orang') {
                    $sheet->setCellValueExplicit($colLetter . $row, (int) ($r['jumlah_orang'] ?? 1), DataType::TYPE_NUMERIC);
                    $sheet->getStyle($colLetter . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                } else {
                    $sheet->setCellValueExplicit($colLetter . $row, (string) $val, DataType::TYPE_STRING);
                    if (in_array($colKey, ['no_pengunjung', 'tgl_kunjungan', 'ket'], true)) {
                        $sheet->getStyle($colLetter . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    }
                }
                $colIdx++;
            }
            $totalOrang += (int) ($r['jumlah_orang'] ?? 1);
            $no++;
            $row++;
        }

        // Footer row
        $sheet->setCellValue('A' . $row, '');
        $sheet->setCellValue('B' . $row, 'TOTAL KUNJUNGAN: ' . count($rows) . ' Data (' . $totalOrang . ' Orang)');
        if ($totalCols > 2) {
            $sheet->mergeCells("B{$row}:{$lastColStr}{$row}");
        }
        $this->styleExcelFooterRange($sheet, "A{$row}:{$lastColStr}{$row}");
        $this->finalizeExcelSheet($sheet, $startRowHeader, $row, $totalCols, 'Laporan_Detail_Buku_Tamu_');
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
        $groupBy    = $this->request->getPost('group_by') ?: 'kriteria';
        $showKop    = $this->request->getPost('kop') === '1';

        $namaPerpustakaan   = $this->db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow('Value') ?? 'Perpustakaan';
        $lokasiPerpustakaan = $this->db->table('settingparameters')->where('Name', 'NamaLokasiPerpustakaan')->get()->getRow('Value') ?? '';
        $logoBase64         = $showKop ? $this->getLogoBase64() : '';

        $headers = [];
        $rowsOut = [];
        $footerCells = [];
        $reportTitle = 'LAPORAN DETAIL BUKU TAMU';

        if ($reportType === 'aktif_kunjung') {
            $reportTitle       = 'PERINGKAT ANGGOTA AKTIF BERKUNJUNG';
            $allActiveLabels   = $this->getActiveVisitorColumnLabels();
            $allowedActiveCols = array_keys($allActiveLabels);
            $activeCols        = array_values(array_intersect($allowedActiveCols, $selectedColumns));
            if (empty($activeCols)) {
                $activeCols = $allowedActiveCols;
            }

            foreach ($activeCols as $colKey) {
                $headers[$colKey] = $allActiveLabels[$colKey] ?? $colKey;
            }

            $rows = $this->getActiveVisitorBuilder()->limit(500)->get()->getResultArray();
            $sumKunjungan = 0;

            foreach ($rows as $r) {
                $item = [];
                foreach ($activeCols as $colKey) {
                    if ($colKey === 'jumlah_kunjungan') {
                        $item[$colKey] = (int) ($r[$colKey] ?? 0);
                    } elseif ($colKey === 'kunjungan_terakhir') {
                        $item[$colKey] = (!empty($r['kunjungan_terakhir']) && strtotime($r['kunjungan_terakhir']))
                            ? date('d/m/Y H:i', strtotime($r['kunjungan_terakhir']))
                            : '-';
                    } else {
                        $item[$colKey] = $this->cleanUtf8($r[$colKey] ?? '-');
                    }
                }
                $sumKunjungan += (int) ($r['jumlah_kunjungan'] ?? 0);
                $rowsOut[] = $item;
            }

            $labelPlaced = false;
            foreach ($activeCols as $colKey) {
                if ($colKey === 'jumlah_kunjungan') {
                    $footerCells[$colKey] = $sumKunjungan;
                } elseif (!$labelPlaced) {
                    $footerCells[$colKey] = 'TOTAL (' . count($rowsOut) . ' Anggota)';
                    $labelPlaced = true;
                } else {
                    $footerCells[$colKey] = '';
                }
            }
        } elseif ($reportType === 'ringkasan') {
            $groupLabels = $this->getSummaryGroupLabels();
            $reportTitle = 'RINGKASAN BUKU TAMU — ' . strtoupper($groupLabels[$groupBy] ?? 'KELOMPOK');
            $allSummaryHeaders = [
                'kelompok'         => $groupLabels[$groupBy] ?? 'Kelompok',
                'jumlah_kunjungan' => 'Frekuensi Kunjungan',
                'total_pengunjung' => 'Total Orang',
                'anggota'          => 'Anggota',
                'non_anggota'      => 'Non Anggota',
                'rombongan'        => 'Personel Rombongan',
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
                'jumlah_kunjungan' => 0,
                'total_pengunjung' => 0,
                'anggota'          => 0,
                'non_anggota'      => 0,
                'rombongan'        => 0,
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
                $validColumns = ['no_pengunjung', 'tgl_kunjungan', 'nama', 'ket', 'jumlah_orang', 'gender', 'pekerjaan', 'pendidikan', 'lokasi', 'lok_ruang', 'tujuan'];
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
            $center = in_array($colKey, ['jumlah_kunjungan', 'total_pengunjung', 'anggota', 'non_anggota', 'rombongan', 'jumlah_orang', 'no_pengunjung', 'tgl_kunjungan', 'ket', 'kunjungan_terakhir'], true)
                ? ' class="text-center"'
                : '';
            $html .= '<th' . $center . '>' . esc($label) . '</th>';
        }
        $html .= '</tr></thead><tbody>';

        $no = 1;
        foreach ($rowsOut as $r) {
            $html .= '<tr><td class="text-center">' . $no++ . '</td>';
            foreach (array_keys($headers) as $colKey) {
                $center = in_array($colKey, ['jumlah_kunjungan', 'total_pengunjung', 'anggota', 'non_anggota', 'rombongan', 'jumlah_orang', 'no_pengunjung', 'tgl_kunjungan', 'ket', 'kunjungan_terakhir'], true)
                    ? ' class="text-center"'
                    : '';
                $html .= '<td' . $center . '>' . esc((string) ($r[$colKey] ?? '-')) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody>';

        if (!empty($footerCells)) {
            $html .= '<tfoot><tr><td></td>';
            foreach (array_keys($headers) as $colKey) {
                $center = in_array($colKey, ['jumlah_kunjungan', 'total_pengunjung', 'anggota', 'non_anggota', 'rombongan', 'jumlah_orang'], true)
                    ? ' class="text-center"'
                    : '';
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

        $fileName = 'Laporan_Buku_Tamu_' . date('d-m-Y_His') . '.pdf';
        $dompdf->stream($fileName, ['Attachment' => true]);
        exit;
    }

    // ===================== QUERY BUILDERS =====================

    protected function getUnifiedVisitorSubquery(): string
    {
        return "
            SELECT
                'Anggota' AS ket,
                DATE_FORMAT(mg.CreateDate, '%Y-%m-%d') AS tgl_kunjungan,
                mg.CreateDate AS periode,
                COALESCE(NULLIF(TRIM(ll.Name), ''), '-') AS lokasi,
                ll.ID AS Library_id,
                COALESCE(NULLIF(TRIM(l.Name), ''), '-') AS lok_ruang,
                l.ID AS Room_id,
                COALESCE(NULLIF(TRIM(mg.NoAnggota), ''), '-') AS no_pengunjung,
                COALESCE(NULLIF(TRIM(mg.Nama), ''), NULLIF(TRIM(m.Fullname), ''), '-') AS nama,
                1 AS jumlah_orang,
                COALESCE(NULLIF(TRIM(jk.Name), ''), '-') AS gender,
                COALESCE(NULLIF(TRIM(mp.Pekerjaan), ''), '-') AS pekerjaan,
                COALESCE(NULLIF(TRIM(md.Nama), ''), '-') AS pendidikan,
                COALESCE(NULLIF(TRIM(tk.TujuanKunjungan), ''), '-') AS tujuan,
                COALESCE(NULLIF(TRIM(mg.Information), ''), '-') AS info
            FROM memberguesses mg
            LEFT JOIN members m ON m.MemberNo = mg.NoAnggota
            LEFT JOIN locations l ON l.ID = mg.Location_Id
            LEFT JOIN location_library ll ON ll.ID = l.LocationLibrary_id
            LEFT JOIN jenis_kelamin jk ON jk.ID = COALESCE(m.Sex_id, mg.JenisKelamin_id)
            LEFT JOIN master_pekerjaan mp ON mp.id = COALESCE(m.Job_id, mg.Profesi_id)
            LEFT JOIN master_pendidikan md ON md.id = COALESCE(m.EducationLevel_id, mg.PendidikanTerakhir_id)
            LEFT JOIN tujuan_kunjungan tk ON tk.ID = mg.TujuanKunjungan_Id
            WHERE mg.NoAnggota IS NOT NULL AND TRIM(mg.NoAnggota) != ''

            UNION ALL

            SELECT
                'Non Anggota' AS ket,
                DATE_FORMAT(mg.CreateDate, '%Y-%m-%d') AS tgl_kunjungan,
                mg.CreateDate AS periode,
                COALESCE(NULLIF(TRIM(ll.Name), ''), '-') AS lokasi,
                ll.ID AS Library_id,
                COALESCE(NULLIF(TRIM(l.Name), ''), '-') AS lok_ruang,
                l.ID AS Room_id,
                COALESCE(NULLIF(TRIM(mg.NoPengunjung), ''), '-') AS no_pengunjung,
                COALESCE(NULLIF(TRIM(mg.Nama), ''), '-') AS nama,
                1 AS jumlah_orang,
                COALESCE(NULLIF(TRIM(jk.Name), ''), '-') AS gender,
                COALESCE(NULLIF(TRIM(mp.Pekerjaan), ''), '-') AS pekerjaan,
                COALESCE(NULLIF(TRIM(md.Nama), ''), '-') AS pendidikan,
                COALESCE(NULLIF(TRIM(tk.TujuanKunjungan), ''), '-') AS tujuan,
                COALESCE(NULLIF(TRIM(mg.Information), ''), '-') AS info
            FROM memberguesses mg
            LEFT JOIN locations l ON l.ID = mg.Location_Id
            LEFT JOIN location_library ll ON ll.ID = l.LocationLibrary_id
            LEFT JOIN jenis_kelamin jk ON jk.ID = mg.JenisKelamin_id
            LEFT JOIN master_pekerjaan mp ON mp.id = mg.Profesi_id
            LEFT JOIN master_pendidikan md ON md.id = mg.PendidikanTerakhir_id
            LEFT JOIN tujuan_kunjungan tk ON tk.ID = mg.TujuanKunjungan_Id
            WHERE mg.NoAnggota IS NULL OR TRIM(mg.NoAnggota) = ''

            UNION ALL

            SELECT
                'Rombongan' AS ket,
                DATE_FORMAT(gg.CreateDate, '%Y-%m-%d') AS tgl_kunjungan,
                gg.CreateDate AS periode,
                COALESCE(NULLIF(TRIM(ll.Name), ''), '-') AS lokasi,
                ll.ID AS Library_id,
                COALESCE(NULLIF(TRIM(l.Name), ''), '-') AS lok_ruang,
                l.ID AS Room_id,
                COALESCE(NULLIF(TRIM(gg.NoPengunjung), ''), '-') AS no_pengunjung,
                CONCAT(COALESCE(NULLIF(TRIM(gg.NamaKetua), ''), '-'), CASE WHEN gg.AsalInstansi IS NOT NULL AND TRIM(gg.AsalInstansi) != '' THEN CONCAT(' (', TRIM(gg.AsalInstansi), ')') ELSE '' END) AS nama,
                GREATEST(COALESCE(gg.CountPersonel, COALESCE(gg.CountLaki, 0) + COALESCE(gg.CountPerempuan, 0), 1), 1) AS jumlah_orang,
                COALESCE(NULLIF(CONCAT_WS(', ',
                    CASE WHEN IFNULL(gg.CountLaki, 0) > 0 THEN CONCAT(gg.CountLaki, ' Laki-laki') END,
                    CASE WHEN IFNULL(gg.CountPerempuan, 0) > 0 THEN CONCAT(gg.CountPerempuan, ' Perempuan') END
                ), ''), 'Rombongan') AS gender,
                COALESCE(NULLIF(CONCAT_WS(', ',
                    CASE WHEN IFNULL(gg.CountPNS, 0) > 0 THEN CONCAT(gg.CountPNS, ' PNS') END,
                    CASE WHEN IFNULL(gg.CountPSwasta, 0) > 0 THEN CONCAT(gg.CountPSwasta, ' Swasta') END,
                    CASE WHEN IFNULL(gg.CountPeneliti, 0) > 0 THEN CONCAT(gg.CountPeneliti, ' Peneliti') END,
                    CASE WHEN IFNULL(gg.CountGuru, 0) > 0 THEN CONCAT(gg.CountGuru, ' Guru') END,
                    CASE WHEN IFNULL(gg.CountDosen, 0) > 0 THEN CONCAT(gg.CountDosen, ' Dosen') END,
                    CASE WHEN IFNULL(gg.CountPensiunan, 0) > 0 THEN CONCAT(gg.CountPensiunan, ' Pensiunan') END,
                    CASE WHEN IFNULL(gg.CountTNI, 0) > 0 THEN CONCAT(gg.CountTNI, ' TNI/Polri') END,
                    CASE WHEN IFNULL(gg.CountWiraswasta, 0) > 0 THEN CONCAT(gg.CountWiraswasta, ' Wiraswasta') END,
                    CASE WHEN IFNULL(gg.CountPelajar, 0) > 0 THEN CONCAT(gg.CountPelajar, ' Pelajar') END,
                    CASE WHEN IFNULL(gg.CountMahasiswa, 0) > 0 THEN CONCAT(gg.CountMahasiswa, ' Mahasiswa') END,
                    CASE WHEN IFNULL(gg.CountLainnya, 0) > 0 THEN CONCAT(gg.CountLainnya, ' Lainnya') END
                ), ''), 'Rombongan') AS pekerjaan,
                COALESCE(NULLIF(CONCAT_WS(', ',
                    CASE WHEN IFNULL(gg.CountSD, 0) > 0 THEN CONCAT(gg.CountSD, ' SD') END,
                    CASE WHEN IFNULL(gg.CountSMP, 0) > 0 THEN CONCAT(gg.CountSMP, ' SMP') END,
                    CASE WHEN IFNULL(gg.CountSMA, 0) > 0 THEN CONCAT(gg.CountSMA, ' SMA') END,
                    CASE WHEN IFNULL(gg.CountD1, 0) > 0 THEN CONCAT(gg.CountD1, ' D1') END,
                    CASE WHEN IFNULL(gg.CountD2, 0) > 0 THEN CONCAT(gg.CountD2, ' D2') END,
                    CASE WHEN IFNULL(gg.CountD3, 0) > 0 THEN CONCAT(gg.CountD3, ' D3') END,
                    CASE WHEN IFNULL(gg.CountS1, 0) > 0 THEN CONCAT(gg.CountS1, ' S1') END,
                    CASE WHEN IFNULL(gg.CountS2, 0) > 0 THEN CONCAT(gg.CountS2, ' S2') END,
                    CASE WHEN IFNULL(gg.CountS3, 0) > 0 THEN CONCAT(gg.CountS3, ' S3') END
                ), ''), 'Rombongan') AS pendidikan,
                COALESCE(NULLIF(TRIM(tk.TujuanKunjungan), ''), '-') AS tujuan,
                COALESCE(NULLIF(TRIM(gg.Information), ''), '-') AS info
            FROM groupguesses gg
            LEFT JOIN locations l ON l.ID = gg.Location_Id
            LEFT JOIN location_library ll ON ll.ID = l.LocationLibrary_id
            LEFT JOIN tujuan_kunjungan tk ON tk.ID = gg.TujuanKunjungan_Id
        ";
    }

    protected function getDetailBuilder()
    {
        $subquery = $this->getUnifiedVisitorSubquery();
        $builder  = $this->db->table("({$subquery}) as pengunjung");
        $this->applyCommonFilters($builder);
        $builder->orderBy('periode', 'DESC');
        return $builder;
    }

    protected function getSummaryBuilder(string $groupBy)
    {
        $subquery = $this->getUnifiedVisitorSubquery();
        $builder  = $this->db->table("({$subquery}) as pengunjung");
        $this->applyCommonFilters($builder);

        $groupExprMap = [
            'kriteria'            => "COALESCE(NULLIF(TRIM(ket), ''), 'Lainnya')",
            'lokasi_ruang'        => "COALESCE(NULLIF(TRIM(lok_ruang), ''), 'Tanpa Lokasi Ruang')",
            'lokasi_perpustakaan' => "COALESCE(NULLIF(TRIM(lokasi), ''), 'Tanpa Lokasi Perpustakaan')",
            'tujuan'              => "COALESCE(NULLIF(TRIM(tujuan), ''), 'Tanpa Tujuan Kunjungan')",
            'pendidikan'          => "COALESCE(NULLIF(TRIM(pendidikan), ''), 'Tidak Diketahui')",
            'pekerjaan'           => "COALESCE(NULLIF(TRIM(pekerjaan), ''), 'Tidak Diketahui')",
            'gender'              => "COALESCE(NULLIF(TRIM(gender), ''), 'Tidak Diketahui')",
            'tanggal'             => "COALESCE(tgl_kunjungan, '-')",
        ];

        $groupExpr = $groupExprMap[$groupBy] ?? $groupExprMap['kriteria'];

        $builder->select([
            "{$groupExpr} as kelompok",
            "COUNT(*) as jumlah_kunjungan",
            "SUM(COALESCE(jumlah_orang, 1)) as total_pengunjung",
            "SUM(CASE WHEN ket = 'Anggota' THEN 1 ELSE 0 END) as anggota",
            "SUM(CASE WHEN ket = 'Non Anggota' THEN 1 ELSE 0 END) as non_anggota",
            "SUM(CASE WHEN ket = 'Rombongan' THEN COALESCE(jumlah_orang, 1) ELSE 0 END) as rombongan",
        ], false);

        $builder->groupBy('kelompok');
        if ($groupBy === 'tanggal') {
            $builder->orderBy('kelompok', 'DESC');
        } else {
            $builder->orderBy('total_pengunjung', 'DESC');
        }

        return $builder;
    }

    protected function getActiveVisitorBuilder()
    {
        $builder = $this->db->table('memberguesses mg');
        $builder->select([
            'mg.NoAnggota as NoAnggota',
            "COALESCE(NULLIF(TRIM(m.Fullname), ''), NULLIF(TRIM(mg.Nama), ''), '-') as Nama",
            "COALESCE(NULLIF(TRIM(jk.Name), ''), '-') as JenisKelamin",
            "COALESCE(NULLIF(TRIM(ja.jenisanggota), ''), '-') as JenisAnggota",
            "COALESCE(NULLIF(TRIM(mp.Pekerjaan), ''), '-') as Pekerjaan",
            "COALESCE(NULLIF(TRIM(md.Nama), ''), '-') as Pendidikan",
            'COUNT(mg.ID) as jumlah_kunjungan',
            'MAX(mg.CreateDate) as kunjungan_terakhir',
        ], false);

        $builder->join('members m', 'm.MemberNo = mg.NoAnggota', 'left');
        $builder->join('locations l', 'l.ID = mg.Location_Id', 'left');
        $builder->join('location_library ll', 'll.ID = l.LocationLibrary_id', 'left');
        $builder->join('jenis_kelamin jk', 'jk.ID = COALESCE(m.Sex_id, mg.JenisKelamin_id)', 'left');
        $builder->join('jenis_anggota ja', 'ja.id = m.JenisAnggota_id', 'left');
        $builder->join('master_pekerjaan mp', 'mp.id = COALESCE(m.Job_id, mg.Profesi_id)', 'left');
        $builder->join('master_pendidikan md', 'md.id = COALESCE(m.EducationLevel_id, mg.PendidikanTerakhir_id)', 'left');
        $builder->join('tujuan_kunjungan tk', 'tk.ID = mg.TujuanKunjungan_Id', 'left');

        $builder->where('mg.NoAnggota IS NOT NULL');
        $builder->where("TRIM(mg.NoAnggota) !=", '');

        $startDate   = trim((string) $this->request->getPost('start_date'));
        $endDate     = trim((string) $this->request->getPost('end_date'));
        $genderId    = trim((string) $this->request->getPost('gender_id'));
        $location    = trim((string) $this->request->getPost('location'));
        $room        = trim((string) $this->request->getPost('room'));
        $destination = trim((string) $this->request->getPost('destination'));
        $pekerjaan   = trim((string) $this->request->getPost('pekerjaan'));
        $keyword     = trim((string) $this->request->getPost('keyword'));

        if ($startDate !== '') {
            $builder->where('mg.CreateDate >=', $startDate . ' 00:00:00');
        }
        if ($endDate !== '') {
            $builder->where('mg.CreateDate <=', $endDate . ' 23:59:59');
        }
        if ($genderId !== '') {
            $builder->like('jk.Name', $genderId);
        }
        if ($location !== '') {
            $builder->where('ll.ID', $location);
        }
        if ($room !== '') {
            $builder->where('l.Name', $room);
        }
        if ($destination !== '') {
            $builder->where('tk.TujuanKunjungan', $destination);
        }
        if ($pekerjaan !== '') {
            $builder->like('mp.Pekerjaan', $pekerjaan);
        }
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('mg.NoAnggota', $keyword)
                ->orLike('mg.Nama', $keyword)
                ->orLike('m.Fullname', $keyword)
                ->groupEnd();
        }

        $builder->groupBy('mg.NoAnggota');
        $builder->orderBy('jumlah_kunjungan', 'DESC');
        $builder->orderBy('kunjungan_terakhir', 'DESC');

        return $builder;
    }

    protected function applyCommonFilters($builder): void
    {
        $startDate    = trim((string) $this->request->getPost('start_date'));
        $endDate      = trim((string) $this->request->getPost('end_date'));
        $visitorType  = trim((string) $this->request->getPost('visitor_type'));
        $genderId     = trim((string) $this->request->getPost('gender_id'));
        $location     = trim((string) $this->request->getPost('location'));
        $room         = trim((string) $this->request->getPost('room'));
        $destination  = trim((string) $this->request->getPost('destination'));
        $pekerjaan    = trim((string) $this->request->getPost('pekerjaan'));
        $keyword      = trim((string) $this->request->getPost('keyword'));

        if ($startDate !== '') {
            $builder->where('periode >=', $startDate . ' 00:00:00');
        }
        if ($endDate !== '') {
            $builder->where('periode <=', $endDate . ' 23:59:59');
        }
        if ($visitorType !== '') {
            $builder->where('ket', $visitorType);
        }
        if ($genderId !== '') {
            $builder->like('gender', $genderId);
        }
        if ($location !== '') {
            $builder->where('Library_id', $location);
        }
        if ($room !== '') {
            $builder->where('lok_ruang', $room);
        }
        if ($destination !== '') {
            $builder->where('tujuan', $destination);
        }
        if ($pekerjaan !== '') {
            $builder->like('pekerjaan', $pekerjaan);
        }
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('no_pengunjung', $keyword)
                ->orLike('nama', $keyword)
                ->orLike('info', $keyword)
                ->groupEnd();
        }
    }

    // ===================== HELPERS =====================

    protected function getAllColumnLabels(): array
    {
        return [
            'no_pengunjung' => 'No. Kunjungan / Anggota',
            'tgl_kunjungan' => 'Tanggal Kunjungan',
            'nama'          => 'Nama Pengunjung',
            'ket'           => 'Kriteria Pengunjung',
            'jumlah_orang'  => 'Jumlah Orang',
            'gender'        => 'Jenis Kelamin',
            'pekerjaan'     => 'Pekerjaan',
            'pendidikan'    => 'Pendidikan',
            'lokasi'        => 'Lokasi Perpustakaan',
            'lok_ruang'     => 'Lokasi Ruang',
            'tujuan'        => 'Tujuan Kunjungan',
            'info'          => 'Informasi Dicari',
        ];
    }

    protected function getActiveVisitorColumnLabels(): array
    {
        return [
            'NoAnggota'          => 'No. Anggota',
            'Nama'               => 'Nama Lengkap',
            'JenisKelamin'       => 'Jenis Kelamin',
            'JenisAnggota'       => 'Jenis Anggota',
            'Pekerjaan'          => 'Pekerjaan',
            'Pendidikan'         => 'Pendidikan',
            'jumlah_kunjungan'   => 'Total Kunjungan',
            'kunjungan_terakhir' => 'Kunjungan Terakhir',
        ];
    }

    protected function getSummaryGroupLabels(): array
    {
        return [
            'kriteria'            => 'Kriteria Pengunjung',
            'lokasi_ruang'        => 'Lokasi Ruang',
            'lokasi_perpustakaan' => 'Lokasi Perpustakaan',
            'tujuan'              => 'Tujuan Kunjungan',
            'pendidikan'          => 'Pendidikan',
            'pekerjaan'           => 'Pekerjaan',
            'gender'              => 'Jenis Kelamin',
            'tanggal'             => 'Tanggal Kunjungan',
        ];
    }

    protected function formatArrayValue(array $row, string $col)
    {
        if ($col === 'jumlah_orang') {
            return (int) ($row['jumlah_orang'] ?? 1);
        }
        $val = $row[$col] ?? '';
        if ($col === 'tgl_kunjungan') {
            if (!empty($row['periode']) && strtotime($row['periode'])) {
                return date('d/m/Y H:i', strtotime($row['periode']));
            }
            if (!empty($val) && strtotime($val)) {
                return date('d/m/Y', strtotime($val));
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
        $str = (string) $str;
        $str = str_replace(['<br>', '<br/>', '<br />'], ', ', $str);
        return mb_convert_encoding($str, 'UTF-8', 'UTF-8');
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
