<?php

namespace Eksemplar\Controllers;

/**
 * EksemplarLabelController
 *
 * Menangani cetak label eksemplar.
 */
class EksemplarLabelController extends \Base\Controllers\BaseController
{
    use EksemplarBase;

    function __construct()
    {
        $this->initEksemplarBase();
    }

    public function print_label()
    {
        helper(['thumbnail', 'form']);

        $this->data['title'] = 'Cetak Label Eksemplar';

        $this->validation->setRules([
            'eksemplar_ids' => ['label' => 'Eksemplar',      'rules' => 'required'],
            'eksemplar_tpl' => ['label' => 'Template Label', 'rules' => 'required'],
        ]);

        $safeRedirect = function () {
            $prev = previous_url();
            if (!empty($prev) && $prev !== current_url()) {
                return redirect()->to($prev);
            }
            return redirect()->to(site_url('eksemplar'));
        };

        if (!$this->request->getPost() || !$this->validation->withRequest($this->request)->run()) {
            $this->session->setFlashdata('swal_icon',  'error');
            $this->session->setFlashdata('swal_title', 'Gagal');
            $this->session->setFlashdata('swal_html',
                $this->validation->getErrors()
                    ? $this->validation->listErrors()
                    : 'Tidak ada eksemplar yang dipilih.'
            );
            return $safeRedirect();
        }

        $post        = $this->request->getPost();
        $template    = $post['eksemplar_tpl'];
        $idsArr      = array_filter(
            array_map('intval', explode(',', preg_replace('/[^0-9,]/', '', $post['eksemplar_ids']))),
            fn($id) => $id > 0
        );

        if (empty($idsArr)) {
            $this->session->setFlashdata('swal_icon',  'warning');
            $this->session->setFlashdata('swal_title', 'Peringatan');
            $this->session->setFlashdata('swal_html',  'Tidak ada ID eksemplar yang valid.');
            return $safeRedirect();
        }

        $allowedTemplates = [
            'cetak-label-a4-1', 'cetak-label-a4-3',
            'cetak-label-a4-qrcode', 'cetak-label-a4-4-qrcode',
            'cetak-label-lr1',  'cetak-label-lr2',  'cetak-label-lr3',
            'cetak-label-lr4',  'cetak-label-lr5',  'cetak-label-lr6',
            'cetak-label-br1',  'cetak-label-br2',
            'cetak-label-tj121-1', 'cetak-label-tj121-2',
            'cetak-label-f4-qrcode', 'cetak-label-f4-4-qrcode',
        ];

        if (!in_array($template, $allowedTemplates, true)) {
            $this->session->setFlashdata('swal_icon',  'error');
            $this->session->setFlashdata('swal_title', 'Gagal');
            $this->session->setFlashdata('swal_html',  'Template tidak dikenali: ' . esc($template));
            return $safeRedirect();
        }

        $db = db_connect();

        $eksemplarData = $db->table('collections as a')
            ->select('a.ID, a.NomorBarcode, b.Title, b.Author, b.CallNumber, b.DeweyNo')
            ->join('catalogs b', 'b.ID = a.Catalog_id')
            ->whereIn('a.ID', $idsArr)
            ->get()
            ->getResultObject();

        $firstChars = array_values(array_unique(array_filter(
            array_map(fn($row) => strtoupper(substr((string) ($row->DeweyNo ?? ''), 0, 1)), $eksemplarData),
            fn($c) => $c !== ''
        )));

        $warnaMap = [];
        if (!empty($firstChars)) {
            $placeholders = implode(',', array_fill(0, count($firstChars), '?'));
            $kelasRows = $db->query(
                "SELECT KdKelas, Warna FROM master_kelas_besar WHERE LEFT(KdKelas, 1) IN ($placeholders)",
                $firstChars
            )->getResultArray();
            foreach ($kelasRows as $kelas) {
                $kdKelas = $kelas['KdKelas'] ?? $kelas['kdKelas'] ?? '';
                $warna   = $kelas['Warna'] ?? $kelas['warna'] ?? '#FFFF66';
                $key     = strtoupper(substr((string) $kdKelas, 0, 1));
                if (!isset($warnaMap[$key])) {
                    $warnaMap[$key] = $warna;
                }
            }
        }
      
   
        if (empty($eksemplarData)) {
            $this->session->setFlashdata('swal_icon',  'error');
            $this->session->setFlashdata('swal_title', 'Gagal');
            $this->session->setFlashdata('swal_html',  'Data eksemplar tidak ditemukan.');
            return $safeRedirect();
        }

        $settingRow = $db->table('settingparameters')
            ->where('Name', 'NamaPerpustakaan')
            ->get()
            ->getRow();
        $namaPerpustakaan = $settingRow?->Value ?? 'Perpustakaan Daerah KSB';

        $useQrCode = str_contains($template, 'qrcode');

        $LabelData = [];
        foreach ($eksemplarData as $row) {
            $firstChar   = strtoupper(substr((string) ($row->DeweyNo ?? ''), 0, 1));
            $authorStr   = trim(preg_replace('/[^a-zA-Z\s]/', '', $row->Author ?? ''));
            $titleStr    = trim(preg_replace('/[^a-zA-Z\s]/', '', $row->Title ?? ''));
            $authorAbbr  = !empty($authorStr) ? strtoupper(substr($authorStr, 0, 3)) : '';
            $titleFirst  = !empty($titleStr) ? strtoupper(substr($titleStr, 0, 1)) : '';
            $titleDisplay = strlen($row->Title) > 55
                ? substr($row->Title, 0, 55) . '...'
                : $row->Title;
            $LabelData[] = [
                'Title'              => $titleDisplay,
                'Barcode'            => $row->NomorBarcode,
                'CallNumber'         => $row->CallNumber,
                'DeweyNo'            => $row->DeweyNo,
                'AuthorAbbr'         => $authorAbbr,
                'TitleFirst'         => $titleFirst,
                'NamaPerpustakaan'   => $namaPerpustakaan,
                'Warna1'             => $warnaMap[$firstChar] ?? '#FFFF66',
                'BarcodePNG'         => $useQrCode
                                        ? get_qrcode_png($row->NomorBarcode)
                                        : get_barcode_png($row->NomorBarcode),
            ];
        }

        if (ob_get_length()) {
            ob_end_clean();
        }

        return view('Eksemplar\Views\template\\' . $template, ['LabelData' => $LabelData]);
    }
}
