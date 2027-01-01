<?php
$pdf = new TCPDF('P', 'mm', [215.9, 330.2], true, 'UTF-8', false);
$pdf->SetPrintHeader(false);
$pdf->SetMargins(8, 8, 8);

$html = '';
$no = 0;
$rec = 0;
$total = count($LabelData);

foreach ($LabelData as $label) {
    $rec++;

    if (($rec - 1) % 16 == 0) {
        if ($rec > 1) {
            $html .= '</table>';
            $pdf->writeHTML($html, true, false, false, false, '');
            $html = '';
        }
        $pdf->AddPage();
        $html = '<table cellpadding="0" cellspacing="0" style="width:100%;">';
        $no = 0;
    }

    if ($no == 0) $html .= '<tr>';

    $warna = htmlspecialchars($label['Warna1']);
    $judul = htmlspecialchars(substr($label['Title'], 0, 25));
    $barcode = htmlspecialchars($label['Barcode']);
    $barcodeImg = $label['BarcodePNG'];
    $ddc = htmlspecialchars($label['DeweyNo']);
    $author = strtoupper(htmlspecialchars($label['AuthorAbbr']));
    $titleFirst = strtolower(htmlspecialchars($label['TitleFirst']));
    $namaPerpus = strtoupper(htmlspecialchars($label['NamaPerpustakaan']));

    $html .= '<td style="width:50%; padding:0 2px;" nobr="true">
        <table cellpadding="0" cellspacing="0" style="width:215px; border: 1px solid #ddd;">
            <tr>
                <td style="border-bottom:1px solid #ddd; height:35px; text-align:center; vertical-align:middle; background-color:' . $warna . ';" colspan="2">
                    &nbsp;<br><b>' . $namaPerpus . '</b>
                </td>
            </tr>
            <tr>
                <td style="width:72%; height:70px; text-align:center; padding:0 2px; font-size:9px;">
                    <span style="font-size:11px;">' . $judul . '</span><br>
                    <img src="' . $barcodeImg . '" width="40" height="40"><br>
                    *' . $barcode . '*
                </td>
                <td style="width:28%; height:70px; text-align:center; vertical-align:middle; font-size:11px;">
                    ' . $ddc . '<br>' . $author . '<br>' . $titleFirst . '
                </td>
            </tr>
        </table>
    </td>';

    if ($no == 1 || $rec == $total) {
        if ($rec == $total && $no == 0) {
            $html .= '<td style="width:50%;">&nbsp;</td>';
        }
        $html .= '</tr>';
        $no = 0;
    } else {
        $no++;
    }
}

$html .= '</table>';
$pdf->writeHTML($html, true, false, false, false, '');
$pdf->Output('cetak-label-f4-4-qrcode.pdf', 'D');
die;
