<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Employee Snack Summary Report</title>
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
        <form action="<?= base_url('admin/snack_curd/snack_conemp/1') ?>" method="post" style="display: inline;">
            <input type="hidden" name="first_date" value="<?= $first_date ?>">
            <input type="hidden" name="second_date" value="<?= $second_date ?>">
            <input type="hidden" name="sql" value="<?= isset($sql) ? $sql : '' ?>">
            <input type="hidden" name="status" value="1">
            <button type="submit" class="btn-action btn-excel">Export Excel</button>
        </form>
        <button class="btn-action btn-print" onclick="window.print()">Print</button>
    </div>

    <div class="report-header">
        <?php $this->load->view('admin/head_bangla'); ?>
        <div class="report-title">Employee Snack Summary Report</div>
        <div class="report-date">
            Period: <?= date('d-m-Y', strtotime($first_date)) ?> to <?= date('d-m-Y', strtotime($second_date)) ?>
        </div>
    </div>

    <?php 
    $this->load->model('Snack_curd_model');

    if (empty($all_employees)): 
    ?>
        <div class="alert alert-warning text-center">
            <strong>Please select at least one employee.</strong>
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
                        <th style="width: 100px; text-align: right;">Avg Rate (TK)</th>
                        <th style="width: 130px; text-align: right;">Total Amount (TK)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sl = 1;
                    $grand_days = 0;
                    $grand_snacks = 0;
                    $grand_amount = 0;

                    foreach ($all_employees as $emp):
                        $emp_data = $this->Snack_curd_model->get_data_date_wise($first_date, $second_date, $emp->user_id);
                        $details = !empty($emp_data['emp_data']) ? $emp_data['emp_data'] : array();

                        $active_days = 0;
                        $tot_snacks = 0;
                        $tot_cost = 0;
                        $rate = 15.00;

                        foreach ($details as $d) {
                            $q = (int)$d->meal_amount;
                            if ($q > 0) {
                                $active_days++;
                                $tot_snacks += $q;
                                $r = !empty($d->rate) ? (float)$d->rate : 15.00;
                                $rate = $r;
                                $tot_cost += $q * $r;
                            }
                        }

                        $grand_days += $active_days;
                        $grand_snacks += $tot_snacks;
                        $grand_amount += $tot_cost;
                    ?>
                    <tr>
                        <td class="text-center"><?= $sl++ ?></td>
                        <td class="text-center font-weight-bold"><?= htmlspecialchars($emp->employee_id) ?></td>
                        <td><?= htmlspecialchars($emp->first_name . ' ' . $emp->last_name) ?></td>
                        <td><?= htmlspecialchars(!empty($emp->department_name) ? $emp->department_name : 'N/A') ?></td>
                        <td><?= htmlspecialchars(!empty($emp->designation_name) ? $emp->designation_name : 'N/A') ?></td>
                        <td class="text-center"><?= $active_days ?></td>
                        <td class="text-center font-weight-bold text-primary"><?= $tot_snacks ?></td>
                        <td class="text-right"><?= number_format($rate, 2) ?></td>
                        <td class="text-right font-weight-bold"><?= number_format($tot_cost, 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-right font-weight-bold">Grand Total:</td>
                        <td class="text-center font-weight-bold"><?= $grand_days ?> Days</td>
                        <td class="text-center font-weight-bold text-primary" style="font-size: 14px;"><?= $grand_snacks ?> Pcs</td>
                        <td class="text-right">-</td>
                        <td class="text-right font-weight-bold text-success" style="font-size: 14px;">৳ <?= number_format($grand_amount, 2) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
