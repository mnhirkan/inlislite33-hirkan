<?php
// Create new TCPDF instance
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetPrintHeader(false);
$pdf->AddPage();

$html = '';
$no = 0;
$item = 0;
$rec = 0;
$jumlahData = count($LabelData);

foreach ($LabelData as $label) {
    $rec++;

    if ($item == 0) {
        $html .= '<table cellpadding="2" cellspacing="0" style="border-collapse:collapse;">';
    }

    if ($no == 0) {
        $html .= '<tr>';
    }

    $html .= '<td style="width:50%;">
                <table cellpadding="0" cellspacing="0" style="width:215px;" nobr="true">
                    <tr style="vertical-align:center">
                        <td style="border:solid 1px #CCC; height:35px; text-align: center; background-color: ' . htmlspecialchars($label['Warna1']) . ';" colspan="2">' .
                        '&nbsp;<br>' . strtoupper(htmlspecialchars($label['NamaPerpustakaan'])) . '</td>
                    </tr>
                    <tr>
                        <td style="height:70px; width:75%; text-align: center;padding: 0px 3px;border-left:solid 1px #CCC; border-bottom:solid 1px #CCC; border-right:solid 1px #CCC;">
                            <span style="font-size: 11px;">
                            &nbsp;&nbsp;' . htmlspecialchars(substr($label['Title'], 0, 25)) . '
                            <br>
                            <img src="' . $label['BarcodePNG'] . '" width="140" height="30">
                            <br>
                            </span>
                            *' . htmlspecialchars($label['Barcode']) . '*
                        </td>
                        <td style="width:25%;border-bottom:solid 1px #CCC; border-right:solid 1px #CCC;text-align: center;">' . 
                        '&nbsp;<br>' . htmlspecialchars($label['DeweyNo']) . '<br>' . htmlspecialchars($label['AuthorAbbr']) . '<br>' . strtolower(htmlspecialchars($label['TitleFirst'])) . '</td>
                    </tr>
                </table>
            </td>';

    if ($no == 1 || $rec == $jumlahData) {
        if ($rec == $jumlahData && $no == 0) {
            $html .= '<td style="width:50%;padding-bottom: 25px; padding-right: 55px; text-align: left;">&nbsp;</td>';
        }
        $html .= '</tr>';
        $no = 0;
    } else {
        $no++;
    }

    if ($item == 9 || $rec == $jumlahData) {
        if ($no > 0) {
            $html .= '</tr>';
            $no = 0;
        }
        $html .= '</table>';
        $html .= '</div>';
        $item = 0;
    } else {
        $item++;
    }
}

$pdf->writeHTML($html, true, false, false, false, '');
$pdf->Output('cetak-label-a4-3.pdf', 'D');
die;
