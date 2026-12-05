<?php

defined('BASEPATH') or exit('No direct script access allowed');
$dimensions = $pdf->getPageDimensions();
$accent_color = '#b42318';

$info_left_column = pdf_logo_url();
$info_right_column = '<span style="font-weight:bold;font-size:27px;color:#101828;">' . mb_strtoupper(_l('account_summary'), 'UTF-8') . '</span>';
pdf_multi_row($info_left_column, $info_right_column, $pdf, ($dimensions['wk'] / 2) - $dimensions['lm']);
$pdf->ln(4);

$company_info = '<div style="color:#424242;">' . format_organization_info() . '</div>';
$client_details = '<b style="color:#101828;">' . _l('statement_bill_to') . '</b>';
$client_details .= '<div style="color:#424242;">' . format_customer_info($statement['client'], 'statement', 'billing') . '</div>';

$party_table = '<table width="100%" cellpadding="3" cellspacing="0" border="0"><tr>';
$party_table .= '<td width="55%" valign="top">' . $client_details . '</td>';
$party_table .= '<td width="45%" valign="top" align="right">' . $company_info . '</td>';
$party_table .= '</tr></table>';
$pdf->writeHTML($party_table, true, false, false, false, '');
$pdf->Ln(3);

$summary = '<table width="100%" cellpadding="0" cellspacing="0" border="0"><tr>';
$summary .= '<td width="1%" bgcolor="' . $accent_color . '"></td>';
$summary .= '<td width="99%" bgcolor="#f5f6f8"><table width="100%" cellpadding="5" cellspacing="0" border="0">';
$summary .= '<tr><td colspan="2"><strong style="color:#101828;">' . _l('account_summary') . '</strong><br />';
$summary .= '<span style="color:#667085;">' . _l('statement_from_to', [_d($statement['from']), _d($statement['to'])]) . '</span></td></tr>';
$summary .= '<tr><td width="70%" style="color:#475467;">' . _l('statement_beginning_balance') . '</td><td width="30%" align="right">' . app_format_money($statement['beginning_balance'], $statement['currency']) . '</td></tr>';
$summary .= '<tr bgcolor="#eef1f4"><td width="70%" style="color:#475467;">' . _l('invoiced_amount') . '</td><td width="30%" align="right">' . app_format_money($statement['invoiced_amount'], $statement['currency']) . '</td></tr>';
$summary .= '<tr><td width="70%" style="color:#475467;">' . _l('amount_paid') . '</td><td width="30%" align="right">' . app_format_money($statement['amount_paid'], $statement['currency']) . '</td></tr>';
$summary .= '<tr bgcolor="#eef1f4"><td width="70%"><strong style="color:#101828;">' . _l('balance_due') . '</strong></td><td width="30%" align="right"><strong style="color:#991b1b;">' . app_format_money($statement['balance_due'], $statement['currency']) . '</strong></td></tr>';
$summary .= '</table></td></tr></table>';
$pdf->writeHTML($summary, true, false, false, false, '');

$summary_info = '<div style="text-align:center;color:#667085;">' . _l('customer_statement_info', [
    _d($statement['from']),
    _d($statement['to']),
]) . '</div>';

$pdf->ln(5);
$pdf->writeHTMLCell($dimensions['wk'] - ($dimensions['rm'] + $dimensions['lm']), '', '', $pdf->getY(), $summary_info, 0, 1, false, true, 'C', false);
$pdf->ln(5);

$tmpBeginningBalance = $statement['beginning_balance'];

$tblhtml = '<table width="100%" cellspacing="0" cellpadding="7" border="0">
<thead>
 <tr height="10" bgcolor="#eef1f4" style="color:#344054;">
     <th width="13%"><b>' . _l('statement_heading_date') . '</b></th>
     <th width="27%"><b>' . _l('statement_heading_details') . '</b></th>
     <th align="right"><b>' . _l('statement_heading_amount') . '</b></th>
     <th align="right"><b>' . _l('statement_heading_payments') . '</b></th>
     <th align="right"><b>' . _l('statement_heading_balance') . '</b></th>
 </tr>
</thead>
<tbody>
 <tr>
     <td width="13%">' . _d($statement['from']) . '</td>
     <td width="27%">' . _l('statement_beginning_balance') . '</td>
     <td align="right">' . app_format_money($statement['beginning_balance'], $statement['currency'], true) . '</td>
     <td></td>
     <td align="right">' . app_format_money($statement['beginning_balance'], $statement['currency'], true) . '</td>
 </tr>';
$count = 0;

foreach ($statement['result'] as $data) {
    $tblhtml .= '<tr' . (++$count % 2 ? ' bgcolor="#f8fafc"' : '') . '>
  <td width="13%">' . _d($data['date']) . '</td>
  <td width="27%">';
    if (isset($data['invoice_id'])) {
        $tblhtml .= _l('statement_invoice_details', [
            format_invoice_number($data['invoice_id']),
            _d($data['duedate']),
        ]);
    } elseif (isset($data['payment_id'])) {
        $tblhtml .= _l('statement_payment_details', [
            '#' . $data['payment_id'],
            format_invoice_number($data['payment_invoice_id']),
        ]);
    } elseif (isset($data['credit_note_id'])) {
        $tblhtml .= _l('statement_credit_note_details', format_credit_note_number($data['credit_note_id']));
    } elseif (isset($data['credit_id'])) {
        $tblhtml .= _l('statement_credits_applied_details', [
            format_credit_note_number($data['credit_applied_credit_note_id']),
            app_format_money($data['credit_amount'], $statement['currency'], true),
            format_invoice_number($data['credit_invoice_id']),
        ]);
    } elseif (isset($data['credit_note_refund_id'])) {
        $tblhtml .= _l('statement_credit_note_refund', format_credit_note_number($data['refund_credit_note_id']));
    }

    $tblhtml .= '</td>
    <td align="right">';
    if (isset($data['invoice_id'])) {
        $tblhtml .= app_format_money($data['invoice_amount'], $statement['currency'], true);
    } elseif (isset($data['credit_note_id'])) {
        $tblhtml .= app_format_money($data['credit_note_amount'], $statement['currency'], true);
    }
    $tblhtml .= '</td>
        <td align="right">';
    if (isset($data['payment_id'])) {
        $tblhtml .= app_format_money($data['payment_total'], $statement['currency'], true);
    } elseif (isset($data['credit_note_refund_id'])) {
        $tblhtml .= app_format_money($data['refund_amount'], $statement['currency'], true);
    }
    $tblhtml .= '</td>
            <td align="right">';
    if (isset($data['invoice_id'])) {
        $tmpBeginningBalance = ($tmpBeginningBalance + $data['invoice_amount']);
    } elseif (isset($data['payment_id'])) {
        $tmpBeginningBalance = ($tmpBeginningBalance - $data['payment_total']);
    } elseif (isset($data['credit_note_id'])) {
        $tmpBeginningBalance = ($tmpBeginningBalance - $data['credit_note_amount']);
    } elseif (isset($data['credit_note_refund_id'])) {
        $tmpBeginningBalance = ($tmpBeginningBalance + $data['refund_amount']);
    }
    if (!isset($data['credit_id'])) {
        $tblhtml .= app_format_money($tmpBeginningBalance, $statement['currency'], true);
    }

    $tblhtml .= '</td>
            </tr>';
}
$tblhtml .= '</tbody>
        <tfoot>
         <tr bgcolor="#eef1f4" style="color:#101828;">
             <td></td>
             <td></td>
             <td align="right"><b>' . _l('balance_due') . '</b></td>
             <td></td>
             <td align="right">
                 <b>' . app_format_money($statement['balance_due'], $statement['currency']) . '</b>
             </td>
         </tr>
     </tfoot>
 </table>';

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
