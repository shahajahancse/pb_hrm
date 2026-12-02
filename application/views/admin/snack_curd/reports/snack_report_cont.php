<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Continuous Snack Report</title>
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
        .actions-bar {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 12px;
        }
        .btn-action {
            padding: 5px 16px;
            font-weight: bold;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }
        .btn-print {
            background-color: #0177bc;
            color: #fff;
        }
        .btn-excel {
            background-color: #16a34a;
            color: #fff;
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
            text-align: center;
        }
        tfoot td {
            background-color: #f1f5f9;
            font-weight: bold;
            font-size: 13px;
            border: 1px solid #cbd5e1;
            padding: 8px !important;
        }
        @media print {
            .actions-bar { display: none !important; }
            body { background: #fff; }
            .container-fluid { padding: 0; }
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="actions-bar">
        <form action="<?= base_url('admin/snack_curd/snack_reports/1') ?>" method="post" style="display: inline;">
            <input type="hidden" name="first_date" value="<?= $first_date ?>">
            <input type="hidden" name="second_date" value="<?= $second_date ?>">
            <input type="hidden" name="sql" value="<?= isset($sql) ? $sql : '' ?>">
            <input type="hidden" name="status" value="3">
            <button type="submit" class="btn-action btn-excel">Export Excel</button>
        </form>
        <button class="btn-action btn-print" onclick="window.print()">Print</button>
    </div>

    <div class="report-header">
        <?php $this->load->view('admin/head_bangla'); ?>
        <div class="report-title">Continuous Snack Report</div>
        <div class="report-date">
            Period: <?= date('d-m-Y', strtotime($first_date)) ?> to <?= date('d-m-Y', strtotime($second_date)) ?>
        </div>
    </div>

    <?php if (empty($snack_data)): ?>
        <div class="alert alert-warning text-center">
            <strong>No snack data recorded for the selected period.</strong>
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
                        <th style="width: 100px;">Emp Snacks</th>
                        <th style="width: 100px;">Guest Snacks</th>
                        <th style="width: 110px;">Total Snacks</th>
                        <th style="width: 90px; text-align: right;">Rate (TK)</th>
                        <th style="width: 110px; text-align: right;">Emp Cost (TK)</th>
                        <th style="width: 110px; text-align: right;">Guest Cost (TK)</th>
                        <th style="width: 120px; text-align: right;">Total Cost (TK)</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sl = 1;
                    $tot_emp_m = 0;
                    $tot_guest_m = 0;
                    $tot_all_m = 0;
                    $tot_emp_cost = 0;
                    $tot_guest_cost = 0;
                    $tot_all_cost = 0;

                    foreach ($snack_data as $row):
                        $emp_m = (int)$row->emp_m;
                        $guest_m = (int)$row->guest_m;
                        $total_m = (int)$row->total_m;
                        $rate = (float)$row->rate;
                        $emp_c = (float)$row->emp_cost;
                        $guest_c = (float)$row->guest_cost;
                        $total_c = (float)$row->total_cost;

                        $tot_emp_m += $emp_m;
                        $tot_guest_m += $guest_m;
                        $tot_all_m += $total_m;
                        $tot_emp_cost += $emp_c;
                        $tot_guest_cost += $guest_c;
                        $tot_all_cost += $total_c;

                        $day_name = date('l', strtotime($row->date));
                    ?>
                    <tr>
                        <td><?= $sl++ ?></td>
                        <td><?= date('d-m-Y', strtotime($row->date)) ?></td>
                        <td><?= $day_name ?></td>
                        <td><?= !empty($row->snack_name) ? htmlspecialchars($row->snack_name) : '-' ?></td>
                        <td class="font-weight-bold"><?= $emp_m ?></td>
                        <td><?= $guest_m ?></td>
                        <td class="font-weight-bold text-primary"><?= $total_m ?></td>
                        <td class="text-right"><?= number_format($rate, 2) ?></td>
                        <td class="text-right"><?= number_format($emp_c, 2) ?></td>
                        <td class="text-right"><?= number_format($guest_c, 2) ?></td>
                        <td class="text-right font-weight-bold"><?= number_format($total_c, 2) ?></td>
                        <td style="text-align: left;"><?= htmlspecialchars($row->bigcomment) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right font-weight-bold">Grand Total:</td>
                        <td class="text-center font-weight-bold"><?= $tot_emp_m ?> Pcs</td>
                        <td class="text-center font-weight-bold"><?= $tot_guest_m ?> Pcs</td>
                        <td class="text-center font-weight-bold text-primary" style="font-size: 14px;"><?= $tot_all_m ?> Pcs</td>
                        <td>-</td>
                        <td class="text-right font-weight-bold">৳ <?= number_format($tot_emp_cost, 2) ?></td>
                        <td class="text-right font-weight-bold">৳ <?= number_format($tot_guest_cost, 2) ?></td>
                        <td class="text-right font-weight-bold text-success" style="font-size: 14px;">৳ <?= number_format($tot_all_cost, 2) ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
