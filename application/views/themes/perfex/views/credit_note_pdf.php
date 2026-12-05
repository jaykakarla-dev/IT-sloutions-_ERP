<?php

defined('BASEPATH') or exit('No direct script access allowed');

$dimensions = $pdf->getPageDimensions();
$accent_color = '#b42318';

$info_right_column = '';
$info_left_column = '';

$info_right_column .= '<span style="font-weight:bold;font-size:27px;color:#101828;">' . _l('credit_note_pdf_heading') . '</span><br />';
$info_right_column .= '<b style="color:#4e4e4e;"># ' . $credit_note_number . '</b>';

if (get_option('show_status_on_pdf_ei') == 1) {
    $info_right_column .= '<br /><span style="color:rgb(' . credit_note_status_color_pdf($credit_note->status) . ');text-transform:uppercase;">' . format_credit_note_status($credit_note->status, false) . '</span>';
}
// Add logo
$info_left_column .= pdf_logo_url();
// Write top left logo and right column info/text
pdf_multi_row($info_left_column, $info_right_column, $pdf, ($dimensions['wk'] / 2) - $dimensions['lm']);

$pdf->ln(10);

$organization_info = '<div style="color:#424242;">';

$organization_info .= format_organization_info();

$organization_info .= '</div>';

// Bill to
$credit_note_info = '<b>' . _l('credit_note_bill_to') . '</b>';
$credit_note_info .= '<div style="color:#424242;">';
$credit_note_info .= format_customer_info($credit_note, 'credit_note', 'billing');
$credit_note_info .= '</div>';

// ship to to
if ($credit_note->include_shipping == 1 && $credit_note->show_shipping_on_credit_note == 1) {
    $credit_note_info .= '<br /><b>' . _l('ship_to') . '</b>';
    $credit_note_info .= '<div style="color:#424242;">';
    $credit_note_info .= format_customer_info($credit_note, 'credit_note', 'shipping');
    $credit_note_info .= '</div>';
}

$credit_note_info = hooks()->apply_filters('credit_note_pdf_header_after_shipping_info', $credit_note_info, $credit_note);

$credit_note_info .= '<br />' . _l('credit_note_date') . ': ' . _d($credit_note->date) . '<br />';

$credit_note_info = hooks()->apply_filters('credit_note_pdf_header_after_date', $credit_note_info, $credit_note);

if (!empty($credit_note->reference_no)) {
    $credit_note_info .= _l('reference_no') . ': ' . $credit_note->reference_no . '<br />';
    $credit_note_info = hooks()->apply_filters('credit_note_pdf_header_after_reference_no', $credit_note_info, $credit_note);
}

if ($credit_note->project_id && get_option('show_project_on_credit_note') == 1) {
    $credit_note_info .= _l('project') . ': ' . get_project_name_by_id($credit_note->project_id) . '<br />';
    $credit_note_info = hooks()->apply_filters('credit_note_pdf_header_after_project', $credit_note_info, $credit_note);
}

$credit_note_info = hooks()->apply_filters('credit_note_pdf_header_before_custom_fields', $credit_note_info, $credit_note);

foreach ($pdf_custom_fields as $field) {
    $value = get_custom_field_value($credit_note->id, $field['id'], 'credit_note');
    if ($value == '') {
        continue;
    }
    $credit_note_info .= $field['name'] . ': ' . $value . '<br />';
}

$credit_note_info = hooks()->apply_filters('credit_note_pdf_header_after_custom_fields', $credit_note_info, $credit_note);

$party_table = '<table width="100%" cellpadding="3" cellspacing="0" border="0"><tr>';
$party_table .= '<td width="55%" valign="top">' . $credit_note_info . '</td>';
$party_table .= '<td width="45%" valign="top" align="right">' . $organization_info . '</td>';
$party_table .= '</tr></table>';
$pdf->writeHTML($party_table, true, false, false, false, '');

// The Table
$pdf->Ln(hooks()->apply_filters('pdf_info_and_table_separator', 4));

// The items table
$items = get_items_table_data($credit_note, 'credit_note', 'pdf');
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
    <td align="right" width="85%"><strong>' . _l('credit_note_subtotal') . '</strong></td>
    <td align="right" width="15%">' . app_format_money($credit_note->subtotal, $credit_note->currency_name) . '</td>
</tr>';

if (is_sale_discount_applied($credit_note)) {
    $tbltotal .= '
    <tr>
        <td align="right" width="85%"><strong>' . _l('credit_note_discount');
    if (is_sale_discount($credit_note, 'percent')) {
        $tbltotal .= ' (' . app_format_number($credit_note->discount_percent, true) . '%)';
    }
    $tbltotal .= '</strong>';
    $tbltotal .= '</td>';
    $tbltotal .= '<td align="right" width="15%">-' . app_format_money($credit_note->discount_total, $credit_note->currency_name) . '</td>
    </tr>';
}

foreach ($items->taxes() as $tax) {
    $tbltotal .= '<tr>
    <td align="right" width="85%"><strong>' . $tax['taxname'] . ' (' . app_format_number($tax['taxrate']) . '%)' . '</strong></td>
    <td align="right" width="15%">' . app_format_money($tax['total_tax'], $credit_note->currency_name) . '</td>
</tr>';
}

if ((int) $credit_note->adjustment != 0) {
    $tbltotal .= '<tr>
    <td align="right" width="85%"><strong>' . _l('credit_note_adjustment') . '</strong></td>
    <td align="right" width="15%">' . app_format_money($credit_note->adjustment, $credit_note->currency_name) . '</td>
</tr>';
}

$tbltotal .= '
<tr bgcolor="#eef1f4" style="color:#101828;">
    <td align="right" width="85%"><strong>' . _l('credit_note_total') . '</strong></td>
    <td align="right" width="15%"><strong>' . app_format_money($credit_note->total, $credit_note->currency_name) . '</strong></td>
</tr>';

if ($credit_note->credits_used) {
    $tbltotal .= '
    <tr>
        <td align="right" width="85%"><strong>' . _l('credits_used') . '</strong></td>
        <td align="right" width="15%">-' . app_format_money($credit_note->credits_used, $credit_note->currency_name) . '</td>
    </tr>';
}

if ($credit_note->total_refunds) {
    $tbltotal .= '
    <tr>
        <td align="right" width="85%"><strong>' . _l('refund') . '</strong></td>
        <td align="right" width="15%">-' . app_format_money($credit_note->total_refunds, $credit_note->currency_name) . '</td>
    </tr>';
}

$tbltotal .= '
    <tr>
        <td align="right" width="85%"><strong>' . _l('credits_remaining') . '</strong></td>
        <td align="right" width="15%">' . app_format_money($credit_note->remaining_credits, $credit_note->currency_name) . '</td>
   </tr>';

$tbltotal .= '</table>';

$pdf->writeHTML($tbltotal, true, false, false, false, '');

if (get_option('total_to_words_enabled') == 1) {
    // Set the font bold
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->writeHTMLCell('', '', '', '', _l('num_word') . ': ' . $CI->numberword->convert($credit_note->total, $credit_note->currency_name), 0, 1, false, true, 'C', true);
    // Set the font again to normal like the rest of the pdf
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(4);
}

if (!empty($credit_note->clientnote)) {
    $pdf->Ln(4);
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->Cell(0, 0, _l('credit_note_client_note'), 0, 1, 'L', 0, '', 0);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(2);
    $pdf->writeHTMLCell('', '', '', '', $credit_note->clientnote, 0, 1, false, true, 'L', true);
}

if (!empty($credit_note->terms)) {
    $pdf->Ln(4);
    $terms_heading = '<table width="100%" cellpadding="0" cellspacing="0" border="0"><tr>';
    $terms_heading .= '<td width="1%" bgcolor="' . $accent_color . '"></td>';
    $terms_heading .= '<td width="99%" bgcolor="#f5f6f8"><table width="100%" cellpadding="4" cellspacing="0" border="0"><tr><td>';
    $terms_heading .= '<strong style="color:#101828;">' . _l('terms_and_conditions') . ':</strong>';
    $terms_heading .= '</td></tr></table></td></tr></table>';
    $pdf->writeHTML($terms_heading, true, false, false, false, '');
    $pdf->Ln(1);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->writeHTMLCell('', '', '', '', $credit_note->terms, 0, 1, false, true, 'L', true);
}
