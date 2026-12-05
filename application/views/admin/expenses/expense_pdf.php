<?php

defined('BASEPATH') or exit('No direct script access allowed');

$dimensions = $pdf->getPageDimensions();
$accent_color = '#b42318';
$section_heading = static function ($label) use ($accent_color) {
    $heading = '<table width="100%" cellpadding="0" cellspacing="0" border="0"><tr>';
    $heading .= '<td width="1%" bgcolor="' . $accent_color . '"></td>';
    $heading .= '<td width="99%" bgcolor="#f5f6f8" style="color:#101828;"><table width="100%" cellpadding="5" cellspacing="0" border="0"><tr><td><strong>' . $label . '</strong></td></tr></table></td>';

    return $heading . '</tr></table>';
};

$header_left = pdf_logo_url();
$header_right = '<span style="font-weight:bold;font-size:27px;color:#101828;">' . mb_strtoupper(_l('expense'), 'UTF-8') . '</span><br />';
$header_right .= '<span style="font-size:11px;color:#475467;">' . $expense->category_name . '</span>';
if (!empty($expense->expense_name)) {
    $header_right .= '<br /><span style="font-size:10px;color:#667085;">' . $expense->expense_name . '</span>';
}
pdf_multi_row($header_left, $header_right, $pdf, ($dimensions['wk'] / 2) - $dimensions['lm']);
$pdf->Ln(3);

$html = $section_heading(_l('expense'));
$html .= '<table width="100%" cellpadding="6" cellspacing="0" border="0" style="color:#344054;">';
$html .= '<tr bgcolor="#f8fafc"><td width="55%"><strong>' . _l('expense_amount') . '</strong></td><td width="45%" align="right"><strong style="color:#101828;">' . app_format_money($expense->amount, $expense->currency_data) . '</strong></td></tr>';
$html .= '<tr><td width="55%"><strong>' . _l('expense_date') . '</strong></td><td width="45%" align="right">' . _d($expense->date) . '</td></tr>';
if ($expense->paymentmode != '0' && !empty($expense->paymentmode)) {
    $html .= '<tr bgcolor="#f8fafc"><td colspan="2">' . _l('expense_paid_via', $expense->payment_mode_name) . '</td></tr>';
}
$html .= '</table>';

if ($expense->tax != 0 || $expense->tax2 != 0) {
    $total = $expense->amount;
    $html .= '<br />' . $section_heading(_l('total_with_tax'));
    $html .= '<table width="100%" cellpadding="6" cellspacing="0" border="0" style="color:#344054;">';
    if ($expense->tax != 0) {
        $html .= '<tr bgcolor="#f8fafc"><td><strong>' . _l('tax_1') . ':</strong> ' . $expense->taxrate . '% (' . $expense->tax_name . ')</td></tr>';
        $total += ($total / 100 * $expense->taxrate);
    }
    if ($expense->tax2 != 0) {
        $html .= '<tr><td><strong>' . _l('tax_2') . ':</strong> ' . $expense->taxrate2 . '% (' . $expense->tax_name2 . ')</td></tr>';
        $total += ($expense->amount / 100 * $expense->taxrate2);
    }
    $html .= '<tr bgcolor="#eef1f4"><td align="right"><strong style="color:#101828;">' . _l('total_with_tax') . ': ' . app_format_money($total, $expense->currency_data) . '</strong></td></tr>';
    $html .= '</table>';
}

$related_html = '';
if ($expense->billable == 1) {
    if ($expense->invoiceid == null) {
        $related_html .= '<p><strong>' . _l('invoice') . ':</strong> ' . _l('expense_invoice_not_created') . '</p>';
    } else {
        $related_html .= '<p><strong>' . _l('invoice') . ':</strong> ' . format_invoice_number($invoice->id);
        if ($invoice->status == 2) {
            $related_html .= '<br />' . _l('expense_billed');
        } else {
            $related_html .= '<br />' . _l('expense_not_billed');
        }
        $related_html .= '</p>';
    }
}
if ($expense->clientid) {
    $related_html .= '<p><strong>' . _l('expense_customer') . '</strong> ' . $expense->company . '</p>';
}
if ($expense->project_id) {
    $related_html .= '<p><strong>' . _l('project') . ':</strong> ' . $expense->project_data->name . '</p>';
}
if ($related_html !== '') {
    $html .= '<br />' . $section_heading(_l('project')) . $related_html;
}

$details_html = '';
if (!empty($expense->reference_no)) {
    $details_html .= '<p><strong>' . _l('expense_ref_noe') . '</strong> ' . $expense->reference_no . '</p>';
}
if (!empty($expense->note)) {
    $details_html .= '<p><strong>' . _l('expense_note') . '</strong> ' . $expense->note . '</p>';
}

$custom_fields = get_custom_fields('expenses');
foreach ($custom_fields as $field) {
    $value = get_custom_field_value($expense->expenseid, $field['id'], 'expenses');
    if ($value == '') {
        continue;
    }
    $details_html .= '<p><strong>' . $field['name'] . ':</strong> ' . $value . '</p>';
}
if ($details_html !== '') {
    $html .= '<br />' . $section_heading(_l('expense_note')) . $details_html;
}

$pdf->writeHTML($html, true, false, false, false, '');
