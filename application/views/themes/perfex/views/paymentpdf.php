<?php

defined('BASEPATH') or exit('No direct script access allowed');

$dimensions = $pdf->getPageDimensions();
$accent_color = '#b42318';

$info_left_column = pdf_logo_url();
$info_right_column = '<span style="font-weight:bold;font-size:27px;">' . mb_strtoupper(_l('payment_receipt'), 'UTF-8') . '</span>';

pdf_multi_row($info_left_column, $info_right_column, $pdf, ($dimensions['wk'] / 2) - $dimensions['lm']);
$pdf->Ln(4);

$company_info = '<div style="color:#424242;">' . format_organization_info() . '</div>';
$client_details = '<div style="color:#424242;">' . format_customer_info($payment->invoice_data, 'payment', 'billing') . '</div>';

$party_table = '<table width="100%" cellpadding="3" cellspacing="0" border="0"><tr>';
$party_table .= '<td width="55%" valign="top"><b style="color:#101828;">' . _l('invoice_bill_to') . ':</b><br />' . $client_details . '</td>';
$party_table .= '<td width="45%" valign="top" align="right">' . $company_info . '</td>';
$party_table .= '</tr></table>';
$pdf->writeHTML($party_table, true, false, false, false, '');
$pdf->SetY($pdf->GetY() - 2);

$payment_name = $payment->name;
if (!empty($payment->paymentmethod)) {
    $payment_name .= ' - ' . $payment->paymentmethod;
}

$metadata = '<table width="100%" cellpadding="0" cellspacing="0" border="0"><tr>';
$metadata .= '<td width="1%" bgcolor="' . $accent_color . '"></td>';
$metadata .= '<td width="99%" bgcolor="#f5f6f8"><table width="100%" cellpadding="5" cellspacing="0" border="0">';
$metadata .= '<tr><td width="33%"><b style="color:#475467;">' . _l('payment_date') . '</b><br /><span style="color:#101828;">' . _d($payment->date) . '</span></td>';
$metadata .= '<td width="34%"><b style="color:#475467;">' . _l('payment_view_mode') . '</b><br /><span style="color:#101828;">' . $payment_name . '</span></td>';
$metadata .= '<td width="33%"><b style="color:#475467;">' . _l('payment_transaction_id') . '</b><br /><span style="color:#101828;">' . (!empty($payment->transactionid) ? $payment->transactionid : '&mdash;') . '</span></td></tr>';
$metadata .= '</table></td></tr></table>';
$pdf->writeHTML($metadata, true, false, false, false, '');
$pdf->Ln(4);

$amount_panel = '<table width="100%" cellpadding="0" cellspacing="0" border="0"><tr>';
$amount_panel .= '<td width="1%" bgcolor="' . $accent_color . '"></td>';
$amount_panel .= '<td width="99%" bgcolor="#eef1f4"><table width="100%" cellpadding="6" cellspacing="0" border="0"><tr>';
$amount_panel .= '<td width="65%"><b style="color:#475467;">' . _l('payment_total_amount') . '</b></td>';
$amount_panel .= '<td width="35%" align="right"><strong style="color:#101828;font-size:15px;">' . app_format_money($payment->amount, $payment->invoice_data->currency_name) . '</strong></td>';
$amount_panel .= '</tr></table></td></tr></table>';
$pdf->writeHTML($amount_panel, true, false, false, false, '');

$pdf->Ln(8);

$pdf->SetFont($font_name, 'B', 12);
$pdf->Cell(0, 0, _l('payment_for_string'), 0, 1, 'L', 0, '', 0);
$pdf->SetFont($font_name, '', $font_size);
$pdf->Ln(3);

$column_width = $amountDue ? 20 : 25;
$tblhtml = '<table width="100%" bgcolor="#ffffff" cellspacing="0" cellpadding="6" border="0">';
$tblhtml .= '<thead><tr style="color:#344054;" bgcolor="#eef1f4">';
$tblhtml .= '<th width="' . $column_width . '%"><b>' . _l('payment_table_invoice_number') . '</b></th>';
$tblhtml .= '<th width="' . $column_width . '%"><b>' . _l('payment_table_invoice_date') . '</b></th>';
$tblhtml .= '<th width="' . $column_width . '%"><b>' . _l('payment_table_invoice_amount_total') . '</b></th>';
$tblhtml .= '<th width="' . $column_width . '%"><b>' . _l('payment_table_payment_amount_total') . '</b></th>';

if ($amountDue) {
    $tblhtml .= '<th width="20%"><b>' . _l('invoice_amount_due') . '</b></th>';
}

$tblhtml .= '</tr></thead><tbody><tr bgcolor="#f8fafc">';
$tblhtml .= '<td>' . format_invoice_number($payment->invoice_data->id) . '</td>';
$tblhtml .= '<td>' . _d($payment->invoice_data->date) . '</td>';
$tblhtml .= '<td>' . app_format_money($payment->invoice_data->total, $payment->invoice_data->currency_name) . '</td>';
$tblhtml .= '<td><b>' . app_format_money($payment->amount, $payment->invoice_data->currency_name) . '</b></td>';
if ($amountDue) {
    $tblhtml .= '<td style="color:#991b1b;"><b>' . app_format_money($payment->invoice_data->total_left_to_pay, $payment->invoice_data->currency_name) . '</b></td>';
}
$tblhtml .= '</tr></tbody></table>';

$table_page = $pdf->getPage();
$table_y = $pdf->GetY();
$pdf->writeHTML($tblhtml, true, false, false, false, '');
$table_end_page = $pdf->getPage();
$table_end_y = $pdf->GetY();
$pdf->setPage($table_page);
$pdf->SetDrawColor(180, 35, 24);
$pdf->SetLineWidth(0.45);
$pdf->Line($dimensions['lm'], $table_y, $dimensions['wk'] - $dimensions['rm'], $table_y);
$pdf->SetDrawColor(0, 0, 0);
$pdf->SetLineWidth(0.2);
$pdf->setPage($table_end_page);
$pdf->SetY($table_end_y);