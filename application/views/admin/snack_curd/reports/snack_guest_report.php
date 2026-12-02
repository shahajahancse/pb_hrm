<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Guest Snack Report</title>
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
        <div class="report-title">Guest Snack Report</div>
        <div class="report-date">
            Period: <?= date('d-m-Y', strtotime($first_date)) ?> to <?= date('d-m-Y', strtotime($second_date)) ?>
        </div>
    </div>

    <?php if (empty($guest_data)): ?>
        <div class="alert alert-warning text-center">
            <strong>No guest snack records found for the selected period.</strong>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="width: 45px;">SL</th>
                        <th style="width: 100px;">Date</th>
                        <th style="width: 110px;">Day</th>
                        <th style="width: 130px;">Snack Item</th>
                        <th style="width: 110px;">Guest Snacks (Pcs)</th>
                        <th style="width: 100px; text-align: right;">Rate (TK)</th>
                        <th style="width: 120px; text-align: right;">Total Cost (TK)</th>
                        <th style="text-align: left;">Reference / Note</th>
                        <th style="text-align: left;">Admin Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sl = 1;
                    $tot_guest_qty = 0;
                    $tot_guest_cost = 0;

                    foreach ($guest_data as $row):
                        $qty = (int)$row->guest_m;
                        $rate = !empty($row->rate) ? (float)$row->rate : 15.00;
                        $cost = (float)$row->guest_cost;
                        $tot_guest_qty += $qty;
                        $tot_guest_cost += $cost;
                    ?>
                    <tr>
                        <td class="text-center"><?= $sl++ ?></td>
                        <td class="text-center"><?= date('d-m-Y', strtotime($row->date)) ?></td>
                        <td class="text-center"><?= date('l', strtotime($row->date)) ?></td>
                        <td class="text-center"><?= !empty($row->snack_name) ? htmlspecialchars($row->snack_name) : '-' ?></td>
                        <td class="text-center font-weight-bold text-primary"><?= $qty ?></td>
                        <td class="text-right"><?= number_format($rate, 2) ?></td>
                        <td class="text-right font-weight-bold"><?= number_format($cost, 2) ?></td>
                        <td><?= htmlspecialchars($row->guest_ref_comment) ?></td>
                        <td><?= htmlspecialchars($row->bigcomment) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right font-weight-bold">Grand Total:</td>
                        <td class="text-center font-weight-bold text-primary" style="font-size: 14px;"><?= $tot_guest_qty ?> Pcs</td>
                        <td>-</td>
                        <td class="text-right font-weight-bold text-success" style="font-size: 14px;">৳ <?= number_format($tot_guest_cost, 2) ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
