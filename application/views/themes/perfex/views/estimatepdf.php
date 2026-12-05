<?php

defined('BASEPATH') or exit('No direct script access allowed');

$dimensions = $pdf->getPageDimensions();
$accent_color = '#b42318';

$info_right_column = '';
$info_left_column = '';

$info_right_column .= '<span style="font-weight:bold;font-size:27px;color:#101828;">' . _l('estimate_pdf_heading') . '</span><br />';
$info_right_column .= '<b style="color:#4e4e4e;"># ' . $estimate_number . '</b>';

if (get_option('show_status_on_pdf_ei') == 1) {
    $info_right_column .= '<br /><span style="color:rgb(' . estimate_status_color_pdf($status) . ');text-transform:uppercase;">' . format_estimate_status($status, '', false) . '</span>';
}

// Add logo
$info_left_column .= pdf_logo_url();
// Write top left logo and right column info/text
pdf_multi_row($info_left_column, $info_right_column, $pdf, ($dimensions['wk'] / 2) - $dimensions['lm']);

$pdf->ln(10);

$organization_info = '<div style="color:#424242;">';
$organization_info .= format_organization_info();
$organization_info .= '</div>';

// Estimate to
$estimate_info = '<b>' . _l('estimate_to') . '</b>';
$estimate_info .= '<div style="color:#424242;">';
$estimate_info .= format_customer_info($estimate, 'estimate', 'billing');
$estimate_info .= '</div>';

// ship to to
if ($estimate->include_shipping == 1 && $estimate->show_shipping_on_estimate == 1) {
    $estimate_info .= '<br /><b>' . _l('ship_to') . '</b>';
    $estimate_info .= '<div style="color:#424242;">';
    $estimate_info .= format_customer_info($estimate, 'estimate', 'shipping');
    $estimate_info .= '</div>';
}

$estimate_info .= '<br />' . _l('estimate_data_date') . ': ' . _d($estimate->date) . '<br />';

if (!empty($estimate->expirydate)) {
    $estimate_info .= _l('estimate_data_expiry_date') . ': ' . _d($estimate->expirydate) . '<br />';
}

if (!empty($estimate->reference_no)) {
    $estimate_info .= _l('reference_no') . ': ' . $estimate->reference_no . '<br />';
}

if ($estimate->sale_agent && get_option('show_sale_agent_on_estimates') == 1) {
    $estimate_info .= _l('sale_agent_string') . ': ' . get_staff_full_name($estimate->sale_agent) . '<br />';
}

if ($estimate->project_id && get_option('show_project_on_estimate') == 1) {
    $estimate_info .= _l('project') . ': ' . get_project_name_by_id($estimate->project_id) . '<br />';
}

foreach ($pdf_custom_fields as $field) {
    $value = get_custom_field_value($estimate->id, $field['id'], 'estimate');
    if ($value == '') {
        continue;
    }
    $estimate_info .= $field['name'] . ': ' . $value . '<br />';
}

$organization_info = hooks()->apply_filters('estimatepdf_organization_info', $organization_info, $estimate);

$party_table = '<table width="100%" cellpadding="3" cellspacing="0" border="0"><tr>';
$party_table .= '<td width="55%" valign="top">' . $estimate_info . '</td>';
$party_table .= '<td width="45%" valign="top" align="right">' . $organization_info . '</td>';
$party_table .= '</tr></table>';
$pdf->writeHTML($party_table, true, false, false, false, '');

// The Table
$pdf->Ln(hooks()->apply_filters('pdf_info_and_table_separator', 4));

// The items table
$items = get_items_table_data($estimate, 'estimate', 'pdf');
$items->set_number_heading('S.no');
$tblhtml = $items->table();
$tblhtml = str_replace('width="5%;" align="center"', 'width="8%;" align="left"', $tblhtml);
$tblhtml = str_replace('align="center" width="5%"', 'align="left" width="8%"', $tblhtml);
$tblhtml = preg_replace_callback('/(>S\.no<\/th><th width=")([0-9.]+)(%")/', static function ($matches) {
    return $matches[1] . max(1, (float) $matches[2] - 3) . $matches[3];
}, $tblhtml, 1);
$tblhtml = preg_replace_callback('/<(th|td)([^>]*class="description"[^>]*)>/', static function ($matches) {
    $attributes = preg_replace_callback('/width="([0-9.]+)%"/', static function ($widthMatch) {
        return 'width="' . max(1, (float) $widthMatch[1] - 3) . '%"';
    }, $matches[2], 1);

    return '<' . $matches[1] . $attributes . '>';
}, $tblhtml);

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

$pdf->Ln(2);
$tbltotal = '';
$tbltotal .= '<table cellpadding="6" style="font-size:' . ($font_size + 4) . 'px">';
$tbltotal .= '
<tr>
    <td align="right" width="85%"><strong>' . _l('estimate_subtotal') . '</strong></td>
    <td align="right" width="15%">' . app_format_money($estimate->subtotal, $estimate->currency_name) . '</td>
</tr>';

if (is_sale_discount_applied($estimate)) {
    $tbltotal .= '
    <tr>
        <td align="right" width="85%"><strong>' . _l('estimate_discount');
    if (is_sale_discount($estimate, 'percent')) {
        $tbltotal .= ' (' . app_format_number($estimate->discount_percent, true) . '%)';
    }
    $tbltotal .= '</strong>';
    $tbltotal .= '</td>';
    $tbltotal .= '<td align="right" width="15%">-' . app_format_money($estimate->discount_total, $estimate->currency_name) . '</td>
    </tr>';
}

foreach ($items->taxes() as $tax) {
    $tbltotal .= '<tr>
    <td align="right" width="85%"><strong>' . $tax['taxname'] . ' (' . app_format_number($tax['taxrate']) . '%)' . '</strong></td>
    <td align="right" width="15%">' . app_format_money($tax['total_tax'], $estimate->currency_name) . '</td>
</tr>';
}

if ((int) $estimate->adjustment != 0) {
    $tbltotal .= '<tr>
    <td align="right" width="85%"><strong>' . _l('estimate_adjustment') . '</strong></td>
    <td align="right" width="15%">' . app_format_money($estimate->adjustment, $estimate->currency_name) . '</td>
</tr>';
}

$tbltotal .= '
<tr bgcolor="#eef1f4" style="color:#101828;">
    <td align="right" width="85%"><strong>' . _l('estimate_total') . '</strong></td>
    <td align="right" width="15%"><strong>' . app_format_money($estimate->total, $estimate->currency_name) . '</strong></td>
</tr>';

$tbltotal .= '</table>';

$pdf->writeHTML($tbltotal, true, false, false, false, '');

if (get_option('total_to_words_enabled') == 1) {
    // Set the font bold
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->writeHTMLCell('', '', '', '', _l('num_word') . ': ' . $CI->numberword->convert($estimate->total, $estimate->currency_name), 0, 1, false, true, 'C', true);
    // Set the font again to normal like the rest of the pdf
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(4);
}

if (!empty($estimate->clientnote)) {
    $pdf->Ln(4);
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->Cell(0, 0, _l('estimate_note'), 0, 1, 'L', 0, '', 0);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(2);
    $pdf->writeHTMLCell('', '', '', '', $estimate->clientnote, 0, 1, false, true, 'L', true);
}

if (!empty($estimate->terms)) {
    $pdf->Ln(4);
    $terms_heading = '<table width="100%" cellpadding="0" cellspacing="0" border="0"><tr>';
    $terms_heading .= '<td width="1%" bgcolor="' . $accent_color . '"></td>';
    $terms_heading .= '<td width="99%" bgcolor="#f5f6f8"><table width="100%" cellpadding="4" cellspacing="0" border="0"><tr><td>';
    $terms_heading .= '<strong style="color:#101828;">' . _l('terms_and_conditions') . ':</strong>';
    $terms_heading .= '</td></tr></table></td></tr></table>';
    $pdf->writeHTML($terms_heading, true, false, false, false, '');
    $pdf->Ln(1);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->writeHTMLCell('', '', '', '', $estimate->terms, 0, 1, false, true, 'L', true);
}
