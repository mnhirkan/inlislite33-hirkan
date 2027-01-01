<?php
/**
 * Template Kertas Label Tom & Jerry 121 - Model TJ121-2 (QR Code Warna)
 * Layout  : Header penuh + warna background | Kolom kiri: Judul+QRCode | Kolom kanan: No. Panggil
 * Kertas  : F4 | Grid: 2 kolom × 6 baris = 12 label/hal
 * Ukuran label : 99mm × 50mm
 * Margin atas  : 18.5mm | kiri: 7mm | gap kolom: 3mm | gap baris: 0mm
 */

$pdf = new TCPDF('P', 'mm', 'F4', true, 'UTF-8', false);
$pdf->SetPrintHeader(false);
$pdf->SetPrintFooter(false);
$pdf->SetMargins(0, 0, 0, true);
$pdf->SetAutoPageBreak(false, 0);
$pdf->SetCellPadding(0);

// ── Konfigurasi grid ────────────────────────────────────────────────────
$cols       = 2;
$rows       = 6;
$labelW     = 99.0;
$labelH     = 50.0;
$marginLeft = 7.0;
$marginTop  = 18.5;
$gapCol     = 3.0;
$gapRow     = 0.0;

$col       = 0;
$row       = 0;
$total     = count($LabelData);
$idx       = 0;

$pdf->AddPage();

foreach ($LabelData as $data) {
    $idx++;

    $x = $marginLeft + $col * ($labelW + $gapCol);
    $y = $marginTop  + $row * ($labelH + $gapRow);

    $callNumber = str_replace(' ', '<br>', htmlspecialchars($data['CallNumber']));

    $html = '
    <table cellpadding="0" cellspacing="0" style="width:' . $labelW . 'mm;">
        <tr>
            <td colspan="2" style="border:solid 1px #CCC; height:13mm; text-align:center;
                       font-size:9pt; font-weight:bold; background-color: ' . htmlspecialchars($data['Warna1']) . ';">
                &nbsp;<br>' . strtoupper(htmlspecialchars($data['NamaPerpustakaan'])) . '
            </td>
        </tr>
        <tr>
            <td style="width:75%; border-left:solid 1px #CCC; border-bottom:solid 1px #CCC; border-right:solid 1px #CCC;
                       text-align:center; font-size:7pt; height:34mm; padding:2mm;">
                <span style="font-size:12px;">
                &nbsp;&nbsp;' . htmlspecialchars(substr($data['Title'], 0, 25)) . '
                <br>
                <img src="' . $data['BarcodePNG'] . '" width="55" height="55">
                <br>
                </span>
                *' . htmlspecialchars($data['Barcode']) . '*
            </td>
            <td style="width:25%; border-bottom:solid 1px #CCC; border-right:solid 1px #CCC;
                       text-align:center; font-size:8pt; font-weight:bold; vertical-align:middle;">
                ' . $callNumber . '
            </td>
        </tr>
    </table>';

    $pdf->SetXY($x, $y);
    $pdf->writeHTML($html, false, false, false, false, '');

    // ── Navigasi grid ──────────────────────────────────────────────────
    $col++;
    if ($col >= $cols) {
        $col = 0;
        $row++;
    }
    if ($row >= $rows) {
        $row = 0;
        $col = 0;
        if ($idx < $total) {
            $pdf->AddPage();
        }
    }
}

$pdf->Output('label-tj121-2.pdf', 'D');
die;
