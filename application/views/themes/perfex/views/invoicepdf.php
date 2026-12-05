<?php

defined('BASEPATH') or exit('No direct script access allowed');

$dimensions = $pdf->getPageDimensions();

$info_right_column = '';
$info_left_column = '';

$info_right_column .= '<span style="font-weight:bold;font-size:27px;">' . _l('invoice_pdf_heading') . '</span><br />';
$info_right_column .= '<b style="color:#4e4e4e;"># ' . $invoice_number . '</b>';

if (get_option('show_status_on_pdf_ei') == 1) {
    $info_right_column .= '<br /><span style="color:rgb(' . invoice_status_color_pdf($status) . ');text-transform:uppercase;">' . format_invoice_status($status, '', false) . '</span>';
}

if (
    $status != Invoices_model::STATUS_PAID && $status != Invoices_model::STATUS_CANCELLED && get_option('show_pay_link_to_invoice_pdf') == 1
    && found_invoice_mode($payment_modes, $invoice->id, false)
) {
    $info_right_column .= ' - <a style="color:#84c529;text-decoration:none;text-transform:uppercase;" href="' . site_url('invoice/' . $invoice->id . '/' . $invoice->hash) . '"><1b>' . _l('view_invoice_pdf_link_pay') . '</1b></a>';
}

// Add logo
$info_left_column .= pdf_logo_url();

// Write top left logo and right column info/text
pdf_multi_row($info_left_column, $info_right_column, $pdf, ($dimensions['wk'] / 2) - $dimensions['lm']);

// Keep the metadata close to the invoice status while retaining clear separation.
$pdf->Ln(2);

// Bill From company details, formatted with the exact wrapping pattern used
// in the approved reference.
$street_parts = array_values(array_filter(array_map('trim', explode(',', (string) get_option('invoice_company_address'))), static function ($part) {
    return $part !== '';
}));

$address_line_1 = mb_strtolower(implode(', ', array_slice($street_parts, 0, 2)), 'UTF-8');
if ($address_line_1 !== '') {
    $address_line_1 .= ',';
}

$address_line_2_parts = [];
$remaining_street = implode(', ', array_slice($street_parts, 2));
if ($remaining_street !== '') {
    $address_line_2_parts[] = mb_strtolower($remaining_street, 'UTF-8');
}
$company_city = trim((string) get_option('invoice_company_city'));
if ($company_city !== '') {
    $address_line_2_parts[] = mb_strtolower($company_city, 'UTF-8');
}
$address_line_2 = implode(', ', $address_line_2_parts);
if ($address_line_2 !== '') {
    $address_line_2 .= ',';
}

$address_line_3_parts = array_values(array_filter([
    trim((string) get_option('company_state')),
    trim(trim((string) get_option('invoice_company_country_code')) . ' ' . trim((string) get_option('invoice_company_postal_code'))),
], static function ($part) {
    return $part !== '';
}));
$address_line_3 = implode(', ', $address_line_3_parts);

$company_phone = hooks()->apply_filters('invoice_pdf_company_contact_number', '+918828860303', $invoice);
$mobile_icon = str_replace('\\', '/', FCPATH . 'assets/images/pdf/mobile.png');
$whatsapp_icon = str_replace('\\', '/', FCPATH . 'assets/images/pdf/whatsapp.png');

$organization_info = '<span style="color:#424242;">';
$organization_info .= '<b style="color:#000000;">Bill From:</b>&nbsp;&nbsp;';
$organization_info .= '<b style="color:#424242;">' . e(get_option('invoice_company_name')) . '</b><br />';
if ($address_line_1 !== '') {
    $organization_info .= e($address_line_1) . '<br />';
}
if ($address_line_2 !== '') {
    $organization_info .= e($address_line_2) . '<br />';
}
if ($address_line_3 !== '') {
    $organization_info .= e($address_line_3) . '<br />';
}
$organization_info .= '<img src="' . e($mobile_icon) . '" width="9" height="9" />&nbsp;';
$organization_info .= '<img src="' . e($whatsapp_icon) . '" width="9" height="9" />&nbsp;: ';
$organization_info .= '<span style="color:#424242;">' . e($company_phone) . '</span>';
$organization_info .= '</span>';

// Bill To: build the billing block explicitly so the label and customer
// company name are guaranteed to remain on the same first line.
$billing_company = trim((string) ($invoice->client->company ?? ''));
if ($billing_company === '') {
    $billing_company = get_company_name($invoice->clientid);
}
$billing_country = get_country($invoice->billing_country);
$billing_country_code = $billing_country ? $billing_country->iso2 : '';
$billing_country_zip = trim($billing_country_code . ' ' . trim((string) $invoice->billing_zip));

$invoice_info = '<span style="color:#424242;">';
$invoice_info .= '<b style="color:#000000;">' . _l('invoice_bill_to') . ':</b>&nbsp;&nbsp;';
$invoice_info .= '<b style="color:#424242;">' . e($billing_company) . '</b><br />';
if (!empty($invoice->billing_street)) {
    $invoice_info .= e($invoice->billing_street) . '<br />';
}
if (!empty($invoice->billing_city)) {
    $invoice_info .= e($invoice->billing_city) . '<br />';
}
if (!empty($invoice->billing_state)) {
    $invoice_info .= e($invoice->billing_state) . '<br />';
}
if ($billing_country_zip !== '') {
    $invoice_info .= e($billing_country_zip) . '<br />';
}
if (!empty($invoice->client->vat)) {
    $invoice_info .= e(_l('client_vat_number')) . ': ' . e($invoice->client->vat);
}
$invoice_info .= '</span>';

if ($invoice->include_shipping == 1 && $invoice->show_shipping_on_invoice == 1) {
    $invoice_info .= '<br /><b>' . _l('ship_to') . ':</b>';
    $invoice_info .= '<div style="color:#424242;">';
    $invoice_info .= format_customer_info($invoice, 'invoice', 'shipping');
    $invoice_info .= '</div>';
}

// Invoice metadata occupies its own far-right column and starts at the same
// vertical position as Bill To and Bill From.
$invoice_meta = '<b>' . _l('invoice_data_date') . '</b> ' . _d($invoice->date) . '<br />';
$invoice_meta = hooks()->apply_filters('invoice_pdf_header_after_date', $invoice_meta, $invoice);

if (!empty($invoice->duedate)) {
    $invoice_meta .= '<b>' . _l('invoice_data_duedate') . '</b> ' . _d($invoice->duedate) . '<br />';
    $invoice_meta = hooks()->apply_filters('invoice_pdf_header_after_due_date', $invoice_meta, $invoice);
}

if ($invoice->sale_agent && get_option('show_sale_agent_on_invoices') == 1) {
    $invoice_meta .= '<b>' . _l('sale_agent_string') . ':</b> ' . get_staff_full_name($invoice->sale_agent) . '<br />';
    $invoice_meta = hooks()->apply_filters('invoice_pdf_header_after_sale_agent', $invoice_meta, $invoice);
}

if ($invoice->project_id && get_option('show_project_on_invoice') == 1) {
    $invoice_meta .= '<b>' . _l('project') . ':</b> ' . get_project_name_by_id($invoice->project_id) . '<br />';
    $invoice_meta = hooks()->apply_filters('invoice_pdf_header_after_project_name', $invoice_meta, $invoice);
}

$invoice_meta = hooks()->apply_filters('invoice_pdf_header_before_custom_fields', $invoice_meta, $invoice);

foreach ($pdf_custom_fields as $field) {
    $value = get_custom_field_value($invoice->id, $field['id'], 'invoice');
    if ($value == '') {
        continue;
    }
    $invoice_meta .= '<b>' . $field['name'] . ':</b> ' . $value . '<br />';
}

$invoice_meta = hooks()->apply_filters('invoice_pdf_header_after_custom_fields', $invoice_meta, $invoice);
$organization_info = hooks()->apply_filters('invoicepdf_organization_info', $organization_info, $invoice);

// Preserve any extension-provided company styling while keeping the company
// name in the same muted gray used by the Bill To block.
$organization_info = str_replace('color:black', 'color:#424242', $organization_info);

$invoice_info = hooks()->apply_filters('invoice_pdf_info', $invoice_info, $invoice);

// TCPDF-safe stacked header:
// 1. Invoice metadata at the top-right.
// 2. Bill To and Bill From together on the row below.
$invoice_accent_color = hooks()->apply_filters('invoice_pdf_accent_color', '#b42318', $invoice);
if (!is_string($invoice_accent_color) || !preg_match('/^#[0-9a-f]{6}$/i', $invoice_accent_color)) {
    $invoice_accent_color = '#b42318';
}

// Keep the metadata at the far right, with a quiet neutral panel and a slim
// brand accent that improves hierarchy without changing the approved layout.
$meta_table = '<table width="100%" cellpadding="0" cellspacing="0" border="0">';
$meta_table .= '<tr>';
$meta_table .= '<td width="68%"></td>';
$meta_table .= '<td width="32%" valign="top" align="right">';
$meta_table .= '<table width="100%" cellpadding="4" cellspacing="0" border="0"><tr>';
$meta_table .= '<td align="right"><span style="color:#475467;">' . $invoice_meta . '</span></td>';
$meta_table .= '</tr></table></td>';
$meta_table .= '</tr></table>';

$pdf->writeHTML($meta_table, true, false, false, false, '');
// Pull the parties slightly upward so they sit closer beneath the project row.
$pdf->SetY($pdf->GetY() - 2);

$party_table = '<table width="100%" cellpadding="3" cellspacing="0" border="0">';
$party_table .= '<tr>';
$party_table .= '<td width="55%" valign="top">' . $invoice_info . '</td>';
$party_table .= '<td width="45%" valign="top" align="right">' . $organization_info . '</td>';
$party_table .= '</tr></table>';

$pdf->writeHTML($party_table, true, false, false, false, '');

// Pull the items table upward while retaining a small clean separation.
$pdf->SetY($pdf->GetY() - 4);

// The items table
$items = get_items_table_data($invoice, 'invoice', 'pdf');
$items->set_number_heading('S.no');
$tblhtml = $items->table();

// The stock serial-number column is sized for a single "#". Widen it for
// "S.no" and return the same space from the description column so every
// heading and item row stays aligned at exactly 100% width.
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
$items_table_page = $pdf->getPage();
$items_table_y = $pdf->GetY();

$pdf->writeHTML($tblhtml, true, false, false, false, '');

// Overlay a thin brand rule at the table edge. Drawing it after writeHTML
// keeps it visible over the heading background, including when items paginate.
$items_table_end_page = $pdf->getPage();
$items_table_end_y = $pdf->GetY();
$pdf->setPage($items_table_page);
$pdf->SetDrawColor(180, 35, 24);
$pdf->SetLineWidth(0.45);
$pdf->Line($dimensions['lm'], $items_table_y, $dimensions['wk'] - $dimensions['rm'], $items_table_y);
$pdf->SetDrawColor(0, 0, 0);
$pdf->SetLineWidth(0.2);
$pdf->setPage($items_table_end_page);
$pdf->SetY($items_table_end_y);

// Keep totals close to the final item row without crowding the table.
$pdf->Ln(1);
$tbltotal = '';
$tbltotal .= '<table cellpadding="6" style="font-size:' . ($font_size + 4) . 'px">';
$tbltotal .= '
<tr>
    <td align="right" width="85%"><strong>' . _l('invoice_subtotal') . '</strong></td>
    <td align="right" width="15%">' . app_format_money($invoice->subtotal, $invoice->currency_name) . '</td>
</tr>';

if (is_sale_discount_applied($invoice)) {
    $tbltotal .= '
    <tr>
        <td align="right" width="85%"><strong>' . _l('invoice_discount');
    if (is_sale_discount($invoice, 'percent')) {
        $tbltotal .= ' (' . app_format_number($invoice->discount_percent, true) . '%)';
    }
    $tbltotal .= '</strong>';
    $tbltotal .= '</td>';
    $tbltotal .= '<td align="right" width="15%">-' . app_format_money($invoice->discount_total, $invoice->currency_name) . '</td>
    </tr>';
}

foreach ($items->taxes() as $tax) {
    $tbltotal .= '<tr>
    <td align="right" width="85%"><strong>' . $tax['taxname'] . ' (' . app_format_number($tax['taxrate']) . '%)' . '</strong></td>
    <td align="right" width="15%">' . app_format_money($tax['total_tax'], $invoice->currency_name) . '</td>
</tr>';
}

if ((int) $invoice->adjustment != 0) {
    $tbltotal .= '<tr>
    <td align="right" width="85%"><strong>' . _l('invoice_adjustment') . '</strong></td>
    <td align="right" width="15%">' . app_format_money($invoice->adjustment, $invoice->currency_name) . '</td>
</tr>';
}

$tbltotal .= '
<tr bgcolor="#eef1f4" style="color:#101828;">
    <td align="right" width="85%"><strong>' . _l('invoice_total') . '</strong></td>
    <td align="right" width="15%"><strong>' . app_format_money($invoice->total, $invoice->currency_name) . '</strong></td>
</tr>';

if (count($invoice->payments) > 0 && get_option('show_total_paid_on_invoice') == 1) {
    $tbltotal .= '
    <tr>
        <td align="right" width="85%"><strong>' . _l('invoice_total_paid') . '</strong></td>
        <td align="right" width="15%">-' . app_format_money(sum_from_table(db_prefix() . 'invoicepaymentrecords', [
            'field' => 'amount',
            'where' => [
                'invoiceid' => $invoice->id,
            ],
        ]), $invoice->currency_name) . '</td>
    </tr>';
}

if (get_option('show_credits_applied_on_invoice') == 1 && $credits_applied = total_credits_applied_to_invoice($invoice->id)) {
    $tbltotal .= '
    <tr>
        <td align="right" width="85%"><strong>' . _l('applied_credits') . '</strong></td>
        <td align="right" width="15%">-' . app_format_money($credits_applied, $invoice->currency_name) . '</td>
    </tr>';
}

if (get_option('show_amount_due_on_invoice') == 1 && $invoice->status != Invoices_model::STATUS_CANCELLED) {
    $tbltotal .= '<tr bgcolor="#fff1f2" style="color:#991b1b;">
       <td align="right" width="85%"><strong>' . _l('invoice_amount_due') . '</strong></td>
       <td align="right" width="15%"><strong>' . app_format_money($invoice->total_left_to_pay, $invoice->currency_name) . '</strong></td>
   </tr>';
}

$tbltotal .= '</table>';
$pdf->writeHTML($tbltotal, true, false, false, false, '');

if (get_option('total_to_words_enabled') == 1) {
    // Set the font bold
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->writeHTMLCell('', '', '', '', _l('num_word') . ': ' . $CI->numberword->convert($invoice->total, $invoice->currency_name), 0, 1, false, true, 'C', true);
    // Set the font again to normal like the rest of the pdf
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(4);
}

if (count($invoice->payments) > 0 && get_option('show_transactions_on_invoice_pdf') == 1) {
    $pdf->Ln(4);
    $border = 'border-bottom-color:#000000;border-bottom-width:1px;border-bottom-style:solid; 1px solid black;';
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->Cell(0, 0, _l('invoice_received_payments') . ':', 0, 1, 'L', 0, '', 0);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(4);
    $tblhtml = '<table width="100%" bgcolor="#fff" cellspacing="0" cellpadding="5" border="0">
        <tr height="20"  style="color:#000;border:1px solid #000;">
        <th width="25%;" style="' . $border . '">' . _l('invoice_payments_table_number_heading') . '</th>
        <th width="25%;" style="' . $border . '">' . _l('invoice_payments_table_mode_heading') . '</th>
        <th width="25%;" style="' . $border . '">' . _l('invoice_payments_table_date_heading') . '</th>
        <th width="25%;" style="' . $border . '">' . _l('invoice_payments_table_amount_heading') . '</th>
    </tr>';
    $tblhtml .= '<tbody>';

    foreach ($invoice->payments as $payment) {
        $payment_name = $payment['name'];
        if (!empty($payment['paymentmethod'])) {
            $payment_name .= ' - ' . $payment['paymentmethod'];
        }
        $tblhtml .= '
            <tr>
            <td>' . $payment['paymentid'] . '</td>
            <td>' . $payment_name . '</td>
            <td>' . _d($payment['date']) . '</td>
            <td>' . app_format_money($payment['amount'], $invoice->currency_name) . '</td>
            </tr>
        ';
    }
    $tblhtml .= '</tbody>';
    $tblhtml .= '</table>';
    $pdf->writeHTML($tblhtml, true, false, false, false, '');
}

if (!empty($invoice->clientnote)) {
    $pdf->Ln(4);
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->Cell(0, 0, _l('invoice_note'), 0, 1, 'L', 0, '', 0);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(2);
    $pdf->writeHTMLCell('', '', '', '', $invoice->clientnote, 0, 1, false, true, 'L', true);
}

$invoice_terms = trim((string) ($invoice->terms ?? ''));
if ($invoice_terms === '') {
    $invoice_terms = trim((string) get_option('predefined_terms_invoice'));
}

$invoice_terms_html = nl2br($invoice_terms);
$plain_terms = preg_replace(
    ['/<br\s*\/?>/i', '/<\/p\s*>/i', '/<p\b[^>]*>/i'],
    ["\n", "\n", ''],
    $invoice_terms
);

// For plain-text point lists, use separate marker and content columns. This
// creates a hanging indent so wrapped lines begin directly beneath the text
// after "*", "-", "1.", etc., rather than returning to the page margin.
if ($plain_terms === strip_tags($plain_terms)) {
    $terms_rows = '';
    foreach (preg_split('/\R/u', html_entity_decode($plain_terms, ENT_QUOTES, 'UTF-8')) as $term_line) {
        $term_line = trim($term_line);
        if ($term_line === '') {
            continue;
        }

        if (preg_match('/^((?:\d+[.)])|[*•-])\s*(.+)$/u', $term_line, $term_parts)) {
            $terms_rows .= '<tr>';
            $terms_rows .= '<td width="4%" valign="top" align="right">' . e($term_parts[1]) . '&nbsp;</td>';
            $terms_rows .= '<td width="96%" valign="top">' . e($term_parts[2]) . '</td>';
            $terms_rows .= '</tr>';
        } else {
            $terms_rows .= '<tr><td width="100%" colspan="2">' . e($term_line) . '</td></tr>';
        }
    }
    $invoice_terms_html = '<table width="100%" cellpadding="1" cellspacing="0" border="0">' . $terms_rows . '</table>';
}

if ($invoice_terms !== '') {
    $pdf->Ln(4);
    $terms_heading = '<table width="100%" cellpadding="0" cellspacing="0" border="0"><tr>';
    $terms_heading .= '<td width="1%" bgcolor="' . $invoice_accent_color . '"></td>';
    $terms_heading .= '<td width="99%" bgcolor="#f5f6f8">';
    $terms_heading .= '<table width="100%" cellpadding="4" cellspacing="0" border="0"><tr><td>';
    $terms_heading .= '<strong style="color:#101828;">' . _l('terms_and_conditions') . ':</strong>';
    $terms_heading .= '</td></tr></table></td></tr></table>';
    $pdf->writeHTML($terms_heading, true, false, false, false, '');
    $pdf->Ln(1);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->writeHTMLCell('', '', '', '', $invoice_terms_html, 0, 1, false, true, 'L', true);
}
