<?php

defined('BASEPATH') or exit('No direct script access allowed');
$dimensions = $pdf->getPageDimensions();
$accent_color = '#b42318';

$pdf_logo_url = pdf_logo_url();
$pdf->writeHTMLCell(($dimensions['wk'] - ($dimensions['rm'] + $dimensions['lm'])), '', '', '', $pdf_logo_url, 0, 1, false, true, 'L', true);

$pdf->ln(4);

$proposal_info = '<div style="color:#424242;">';
$proposal_info .= format_organization_info();
$proposal_info .= '</div>';

// Proposal recipient: keep the complete block at the page's far-left margin.
$client_details = '<b>' . _l('proposal_to') . '</b>';
$client_details .= '<div style="color:#424242;">';
$client_details .= format_proposal_info($proposal, 'pdf');
$client_details .= '</div>';

$party_table = '<table width="100%" cellpadding="3" cellspacing="0" border="0"><tr>';
$party_table .= '<td width="55%" valign="top">' . $client_details . '</td>';
$party_table .= '<td width="45%" valign="top" align="right">' . $proposal_info . '</td>';
$party_table .= '</tr></table>';
$pdf->writeHTML($party_table, true, false, false, false, '');

$pdf->ln(6);

$proposal_date = _l('proposal_date') . ': ' . _d($proposal->date);
$open_till = '';

if (!empty($proposal->open_till)) {
    $open_till = _l('proposal_open_till') . ': ' . _d($proposal->open_till) . '<br />';
}

$project = '';
if ($proposal->project_id != '' && get_option('show_project_on_proposal') == 1) {
    $project .= _l('project') . ': ' . get_project_name_by_id($proposal->project_id) . '<br />';
}

$qty_heading = _l('estimate_table_quantity_heading', '', false);

if ($proposal->show_quantity_as == 2) {
    $qty_heading = _l($this->type . '_table_hours_heading', '', false);
} elseif ($proposal->show_quantity_as == 3) {
    $qty_heading = _l('estimate_table_quantity_heading', '', false) . '/' . _l('estimate_table_hours_heading', '', false);
}

// The items table
$items = get_items_table_data($proposal, 'proposal', 'pdf')
    ->set_headings('estimate')
    ->set_number_heading('S.no');

$items_html = '<table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td height="2" bgcolor="' . $accent_color . '"></td></tr></table>';
$items_html .= $items->table();
$items_html = str_replace('width="5%;" align="center"', 'width="8%;" align="left"', $items_html);
$items_html = str_replace('align="center" width="5%"', 'align="left" width="8%"', $items_html);
$items_html = preg_replace_callback('/(>S\.no<\/th><th width=")([0-9.]+)(%")/', static function ($matches) {
    return $matches[1] . max(1, (float) $matches[2] - 3) . $matches[3];
}, $items_html, 1);
$items_html = preg_replace_callback('/<(th|td)([^>]*class="description"[^>]*)>/', static function ($matches) {
    $attributes = preg_replace_callback('/width="([0-9.]+)%"/', static function ($widthMatch) {
        return 'width="' . max(1, (float) $widthMatch[1] - 3) . '%"';
    }, $matches[2], 1);

    return '<' . $matches[1] . $attributes . '>';
}, $items_html);

$items_html .= '<br /><br />';
$items_html .= '';
$items_html .= '<table cellpadding="6" style="font-size:' . ($font_size + 4) . 'px">';

$items_html .= '
<tr>
    <td align="right" width="85%"><strong>' . _l('estimate_subtotal') . '</strong></td>
    <td align="right" width="15%">' . app_format_money($proposal->subtotal, $proposal->currency_name) . '</td>
</tr>';

if (is_sale_discount_applied($proposal)) {
    $items_html .= '
    <tr>
        <td align="right" width="85%"><strong>' . _l('estimate_discount');
    if (is_sale_discount($proposal, 'percent')) {
        $items_html .= ' (' . app_format_number($proposal->discount_percent, true) . '%)';
    }
    $items_html .= '</strong>';
    $items_html .= '</td>';
    $items_html .= '<td align="right" width="15%">-' . app_format_money($proposal->discount_total, $proposal->currency_name) . '</td>
    </tr>';
}

foreach ($items->taxes() as $tax) {
    $items_html .= '<tr>
    <td align="right" width="85%"><strong>' . $tax['taxname'] . ' (' . app_format_number($tax['taxrate']) . '%)' . '</strong></td>
    <td align="right" width="15%">' . app_format_money($tax['total_tax'], $proposal->currency_name) . '</td>
</tr>';
}

if ((int) $proposal->adjustment != 0) {
    $items_html .= '<tr>
    <td align="right" width="85%"><strong>' . _l('estimate_adjustment') . '</strong></td>
    <td align="right" width="15%">' . app_format_money($proposal->adjustment, $proposal->currency_name) . '</td>
</tr>';
}
$items_html .= '
<tr bgcolor="#eef1f4" style="color:#101828;">
    <td align="right" width="85%"><strong>' . _l('estimate_total') . '</strong></td>
    <td align="right" width="15%"><strong>' . app_format_money($proposal->total, $proposal->currency_name) . '</strong></td>
</tr>';
$items_html .= '</table>';

if (get_option('total_to_words_enabled') == 1) {
    $items_html .= '<br /><br /><br />';
    $items_html .= '<strong style="text-align:center;">' . _l('num_word') . ': ' . $CI->numberword->convert($proposal->total, $proposal->currency_name) . '</strong>';
}

$proposal->content = str_replace('{proposal_items}', $items_html, $proposal->content);

// Get the proposals css
// Theese lines should aways at the end of the document left side. Dont indent these lines
$html = <<<EOF
    <table width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
    <td width="1%" bgcolor="{$accent_color}"></td>
    <td width="99%" bgcolor="#f5f6f8"><table width="100%" cellpadding="5" cellspacing="0" border="0"><tr><td>
    <strong style="font-size:20px;color:#101828;"># {$number}</strong><br />
    <span style="font-size:15px;color:#475467;">{$proposal->subject}</span>
    </td></tr></table></td></tr></table>
    <br />
    <span style="color:#475467;">{$proposal_date}</span>
    <br />
    {$open_till}
    {$project}
    <div style="width:675px !important;color:#344054;">
    {$proposal->content}
    </div>
    EOF;

$pdf->writeHTML($html, true, false, true, false, '');
