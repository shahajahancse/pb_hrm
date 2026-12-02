<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Employee Snack Collection Sheet</title>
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
    <button class="btn-print" onclick="window.print()">Print Collection Sheet</button>
    <div style="clear: both;"></div>

    <div class="report-header">
        <?php $this->load->view('admin/head_bangla'); ?>
        <div class="report-title">Employee Snack Collection / Deduction Sheet</div>
        <div class="report-date">
            Period: <?= date('d-m-Y', strtotime($first_date)) ?> to <?= date('d-m-Y', strtotime($second_date)) ?>
        </div>
    </div>

    <?php if (empty($collection_data)): ?>
        <div class="alert alert-warning text-center">
            <strong>No snack collection data found for the selected employees/period.</strong>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="width: 45px;">SL</th>
                        <th style="width: 90px;">Emp ID</th>
                        <th style="text-align: left;">Employee Name</th>
                        <th style="text-align: left;">Department</th>
                        <th style="text-align: left;">Designation</th>
                        <th style="width: 100px;">Active Days</th>
                        <th style="width: 110px;">Total Snacks</th>
                        <th style="width: 100px; text-align: right;">Rate (TK)</th>
                        <th style="width: 130px; text-align: right;">Deduction (TK)</th>
                        <th style="width: 160px; text-align: center;">Employee Signature</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sl = 1;
                    $grand_snacks = 0;
                    $grand_cost = 0;

                    foreach ($collection_data as $row):
                        $snacks = (int)$row->total_snacks;
                        $rate = !empty($row->avg_rate) ? (float)$row->avg_rate : 15.00;
                        $cost = $snacks * $rate;
                        $grand_snacks += $snacks;
                        $grand_cost += $cost;
                    ?>
                    <tr>
                        <td class="text-center"><?= $sl++ ?></td>
                        <td class="text-center font-weight-bold"><?= htmlspecialchars($row->employee_id) ?></td>
                        <td><?= htmlspecialchars($row->first_name . ' ' . $row->last_name) ?></td>
                        <td><?= htmlspecialchars(!empty($row->department_name) ? $row->department_name : 'N/A') ?></td>
                        <td><?= htmlspecialchars(!empty($row->designation_name) ? $row->designation_name : 'N/A') ?></td>
                        <td class="text-center"><?= (int)$row->total_days ?></td>
                        <td class="text-center font-weight-bold text-primary"><?= $snacks ?></td>
                        <td class="text-right"><?= number_format($rate, 2) ?></td>
                        <td class="text-right font-weight-bold"><?= number_format($cost, 2) ?></td>
                        <td></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-right font-weight-bold">Grand Total:</td>
                        <td class="text-center font-weight-bold text-primary" style="font-size: 14px;"><?= $grand_snacks ?> Pcs</td>
                        <td class="text-right">-</td>
                        <td class="text-right font-weight-bold text-success" style="font-size: 14px;">৳ <?= number_format($grand_cost, 2) ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div style="margin-top: 60px; display: flex; justify-content: space-between; padding: 0 30px;">
            <div style="text-align: center; border-top: 1px solid #64748b; width: 170px; padding-top: 5px; font-size: 13px;">
                Prepared By (HR)
            </div>
            <div style="text-align: center; border-top: 1px solid #64748b; width: 170px; padding-top: 5px; font-size: 13px;">
                Accounts Department
            </div>
            <div style="text-align: center; border-top: 1px solid #64748b; width: 170px; padding-top: 5px; font-size: 13px;">
                Authorized Signature
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
