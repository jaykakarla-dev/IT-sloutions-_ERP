<?php

defined('BASEPATH') or exit('No direct script access allowed');

$dimensions = $pdf->getPageDimensions();
$accent_color = '#b42318';

$header_left = pdf_logo_url();
$header_right = '<span style="font-weight:bold;font-size:27px;color:#101828;">' . mb_strtoupper(_l('contract'), 'UTF-8') . '</span><br />';
$header_right .= '<span style="font-size:11px;color:#475467;">' . e($contract->subject) . '</span>';

pdf_multi_row($header_left, $header_right, $pdf, ($dimensions['wk'] / 2) - $dimensions['lm']);
$pdf->Ln(3);

$header_rule = '<table width="100%" cellpadding="0" cellspacing="0" border="0"><tr>';
$header_rule .= '<td width="1%" bgcolor="' . $accent_color . '"></td>';
$header_rule .= '<td width="99%" height="5" bgcolor="#f5f6f8"></td>';
$header_rule .= '</tr></table>';
$pdf->writeHTML($header_rule, true, false, false, false, '');
$pdf->Ln(4);

// These lines must remain at the end of the document on the left side.
// Keep the editor-managed contract HTML unchanged inside the original wrapper.
$html = <<<EOF
    <div style="width:680px !important;color:#344054;line-height:1.5;">
    {$contract->content}
    </div>
    EOF;
$pdf->writeHTML($html, true, false, true, false, '');
