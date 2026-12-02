<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Vendor Snack Payment & Due Report</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
            color: #333;
        }
        .container-fluid {
            padding: 20px 30px;
        }
        .report-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .report-title {
            font-size: 18px;
            font-weight: bold;
            color: #0177bc;
            margin-top: 5px;
        }
        .report-date {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .btn-print {
            float: right;
            background-color: #0177bc;
            color: #fff;
            border: none;
            padding: 6px 18px;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 12px;
        }
        table {
            width: 100%;
            background: #fff;
            border-collapse: collapse;
        }
        table thead th {
            background-color: #0177bc !important;
            color: #fff !important;
            font-size: 12px;
            padding: 8px 6px !important;
            text-align: center;
            border: 1px solid #01629c;
        }
        table tbody td {
            font-size: 12px;
            padding: 6px 8px !important;
            border: 1px solid #dee2e6;
        }
        tfoot td {
            background-color: #f1f5f9;
            font-weight: bold;
            font-size: 13px;
            border: 1px solid #cbd5e1;
            padding: 8px !important;
        }
        @media print {
            .btn-print { display: none !important; }
            body { background: #fff; }
            .container-fluid { padding: 0; }
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <button class="btn-print" onclick="window.print()">Print</button>
    <div style="clear: both;"></div>

    <div class="report-header">
        <?php $this->load->view('admin/head_bangla'); ?>
        <div class="report-title">Vendor Snack Payment & Due Report</div>
        <div class="report-date">
            Period: <?= date('d-m-Y', strtotime($first_date)) ?> to <?= date('d-m-Y', strtotime($second_date)) ?>
        </div>
    </div>

    <?php 
    $v1_name = isset($vendors[0]) ? $vendors[0]->name : 'Vendor 1';
    $v2_name = isset($vendors[1]) ? $vendors[1]->name : 'Vendor 2';

    if (empty($payments)): 
    ?>
        <div class="alert alert-warning text-center">
            <strong>No vendor snack payment records found for the selected period.</strong>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="width: 40px;">SL</th>
                        <th style="width: 90px;">Pay Date</th>
                        <th style="width: 150px;">Bill Period</th>
                        <th style="width: 80px;">Total Qty</th>
                        <th style="width: 100px; text-align: right;"><?= htmlspecialchars($v1_name) ?> Amt</th>
                        <th style="width: 100px; text-align: right;"><?= htmlspecialchars($v2_name) ?> Amt</th>
                        <th style="width: 105px; text-align: right;">Net Payable</th>
                        <th style="width: 100px; text-align: right;">Prev Due</th>
                        <th style="width: 105px; text-align: right;">Total Paid</th>
                        <th style="width: 100px; text-align: right;">Current Due</th>
                        <th style="width: 80px;">Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sl = 1;
                    $tot_all_qty = 0;
                    $tot_v1_amt = 0;
                    $tot_v2_amt = 0;
                    $tot_net_pay = 0;
                    $tot_paid = 0;
                    $tot_due = 0;

                    foreach ($payments as $p):
                        $tot_all_qty += (int)$p->total_qty;
                        $tot_v1_amt += (float)$p->vendor_one_amt;
                        $tot_v2_amt += (float)$p->vendor_two_amt;
                        $tot_net_pay += (float)$p->net_payment;
                        $tot_paid += (float)$p->paid_amount;
                        $tot_due += (float)$p->due;
                    ?>
                    <tr>
                        <td class="text-center"><?= $sl++ ?></td>
                        <td class="text-center"><?= date('d-m-Y', strtotime($p->date)) ?></td>
                        <td class="text-center">
                            <?= date('d-m-Y', strtotime($p->from_date)) ?> to <?= date('d-m-Y', strtotime($p->to_date)) ?>
                        </td>
                        <td class="text-center font-weight-bold"><?= (int)$p->total_qty ?></td>
                        <td class="text-right"><?= number_format($p->vendor_one_amt, 2) ?></td>
                        <td class="text-right"><?= number_format($p->vendor_two_amt, 2) ?></td>
                        <td class="text-right font-weight-bold"><?= number_format($p->net_payment, 2) ?></td>
                        <td class="text-right"><?= number_format($p->previous_due, 2) ?></td>
                        <td class="text-right text-success font-weight-bold"><?= number_format($p->paid_amount, 2) ?></td>
                        <td class="text-right text-danger font-weight-bold"><?= number_format($p->due, 2) ?></td>
                        <td class="text-center">
                            <?php if ($p->due <= 0): ?>
                                <span class="badge badge-success">Paid</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Due</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p->remarks) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right font-weight-bold">Grand Total:</td>
                        <td class="text-center font-weight-bold"><?= $tot_all_qty ?></td>
                        <td class="text-right font-weight-bold">৳ <?= number_format($tot_v1_amt, 2) ?></td>
                        <td class="text-right font-weight-bold">৳ <?= number_format($tot_v2_amt, 2) ?></td>
                        <td class="text-right font-weight-bold">৳ <?= number_format($tot_net_pay, 2) ?></td>
                        <td class="text-right">-</td>
                        <td class="text-right font-weight-bold text-success">৳ <?= number_format($tot_paid, 2) ?></td>
                        <td class="text-right font-weight-bold text-danger">৳ <?= number_format($tot_due, 2) ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
