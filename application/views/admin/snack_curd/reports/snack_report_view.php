<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Daily Active Snack Report</title>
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
            margin-top: 5px;
            color: #0177bc;
        }
        .report-date {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .metric-badge {
            display: inline-block;
            background: #e0f2fe;
            color: #0369a1;
            padding: 5px 12px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
            margin: 0 5px;
            border: 1px solid #bae6fd;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            margin-top: 15px;
        }
        table thead th {
            background-color: #0177bc !important;
            color: #fff !important;
            font-size: 12px;
            padding: 8px 6px !important;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #01629c;
        }
        table tbody td {
            font-size: 12px;
            padding: 6px 8px !important;
            vertical-align: middle;
            border: 1px solid #dee2e6;
        }
        tfoot td {
            background-color: #f1f5f9;
            font-weight: bold;
            font-size: 13px;
            border: 1px solid #cbd5e1;
            padding: 8px !important;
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
            margin-bottom: 10px;
        }
        .btn-print:hover {
            background-color: #015c91;
            color: #fff;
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
    
    <div class="report-header">
        <?php $this->load->view('admin/head_bangla'); ?>
        <div class="report-title">Daily Active Snack Report</div>
        <?php 
            $date_str = !empty($first_date) ? $first_date : date('Y-m-d');
            $day_name = date('l', strtotime($date_str));
            $formatted_date = date('d-m-Y', strtotime($date_str));
            $cur_snack_item = (!empty($snack_details[0]->snack_name)) ? $snack_details[0]->snack_name : '';
            if (empty($cur_snack_item)) {
                $vm = $this->db->where('date', $date_str)->get('snack_vendor_meals')->row();
                $cur_snack_item = !empty($vm->snack_name) ? $vm->snack_name : '';
            }
        ?>
        <div class="report-date">
            Date: <?= $formatted_date ?> (<?= $day_name ?>)
            <?php if (!empty($cur_snack_item)): ?>
                &nbsp;|&nbsp; <span style="color: #0f172a; font-weight: bold;">Item: <?= htmlspecialchars($cur_snack_item) ?></span>
            <?php endif; ?>
        </div>

        <?php
            $tot_emp_qty = 0;
            $tot_emp_cost = 0;
            $default_rate = !empty($snack_master->rate) ? (float)$snack_master->rate : 15.00;

            if (!empty($snack_details)) {
                foreach ($snack_details as $sd) {
                    $tot_emp_qty += (int)$sd->meal_amount;
                    $r = !empty($sd->rate) ? (float)$sd->rate : $default_rate;
                    $tot_emp_cost += (int)$sd->meal_amount * $r;
                }
            }

            $guest_qty = (!empty($snack_master) && $snack_master->guest_m > 0) ? (int)$snack_master->guest_m : 0;
            $guest_cost = $guest_qty * $default_rate;
            $grand_total_qty = $tot_emp_qty + $guest_qty;
            $grand_total_cost = $tot_emp_cost + $guest_cost;
            $emp_count = count($snack_details);
        ?>
        <div style="margin-bottom: 15px;">
            <span class="metric-badge">Active Employees: <?= $emp_count ?></span>
            <?php if ($guest_qty > 0): ?>
                <span class="metric-badge" style="background: #e0e7ff; color: #4338ca; border-color: #c7d2fe;">Guest Snacks: <?= $guest_qty ?> Pcs</span>
            <?php endif; ?>
            <span class="metric-badge">Total Snacks: <?= $grand_total_qty ?> Pcs</span>
            <span class="metric-badge" style="background: #ecfdf5; color: #065f46; border-color: #a7f3d0;">Total Cost: ৳ <?= number_format($grand_total_cost, 2) ?></span>
        </div>
    </div>

    <?php if (empty($snack_details) && $guest_qty == 0): ?>
        <div class="alert alert-warning text-center" style="margin-top: 30px;">
            <strong>No active snack records found for <?= $formatted_date ?>.</strong>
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
                        <th style="width: 90px;">Snack Qty</th>
                        <th style="width: 90px; text-align: right;">Rate (TK)</th>
                        <th style="width: 110px; text-align: right;">Total Cost (TK)</th>
                        <th style="width: 100px;">Attn Status</th>
                        <th>Comment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sl = 1;
                    $sum_qty = 0;
                    $sum_cost = 0;
                    if (!empty($snack_details)):
                        foreach ($snack_details as $row):
                            $qty = (int)$row->meal_amount;
                            $rate = !empty($row->rate) ? (float)$row->rate : $default_rate;
                            $cost = $qty * $rate;
                            $sum_qty += $qty;
                            $sum_cost += $cost;
                    ?>
                    <tr>
                        <td class="text-center"><?= $sl++ ?></td>
                        <td class="text-center font-weight-bold"><?= htmlspecialchars($row->employee_id) ?></td>
                        <td><?= htmlspecialchars($row->first_name . ' ' . $row->last_name) ?></td>
                        <td><?= htmlspecialchars(!empty($row->department_name) ? $row->department_name : 'N/A') ?></td>
                        <td><?= htmlspecialchars(!empty($row->designation_name) ? $row->designation_name : 'N/A') ?></td>
                        <td class="text-center font-weight-bold text-primary"><?= $qty ?></td>
                        <td class="text-right"><?= number_format($rate, 2) ?></td>
                        <td class="text-right font-weight-bold"><?= number_format($cost, 2) ?></td>
                        <td class="text-center">
                            <?php if (!empty($row->p_stutus) && $row->p_stutus != '-'): ?>
                                <span class="badge badge-<?= ($row->p_stutus == 'Present' || $row->p_stutus == 'P') ? 'success' : 'info' ?>"><?= $row->p_stutus ?></span>
                            <?php else: ?>
                                <span class="badge badge-success">Present</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row->comment) ?></td>
                    </tr>
                    <?php 
                        endforeach; 
                    endif;
                    ?>

                    <?php if ($guest_qty > 0): ?>
                    <tr style="background-color: #eff6ff; color: #1e40af; font-weight: 600;">
                        <td class="text-center"><?= $sl++ ?></td>
                        <td class="text-center font-weight-bold">-</td>
                        <td><strong>Guest Snacks</strong></td>
                        <td>Office / Guest</td>
                        <td>-</td>
                        <td class="text-center font-weight-bold text-primary"><?= $guest_qty ?></td>
                        <td class="text-right"><?= number_format($default_rate, 2) ?></td>
                        <td class="text-right font-weight-bold"><?= number_format($guest_cost, 2) ?></td>
                        <td class="text-center"><span class="badge badge-primary">Guest</span></td>
                        <td><?= htmlspecialchars(!empty($snack_master->guest_ref_comment) ? $snack_master->guest_ref_comment : 'Guest Snack Consumption') ?></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-right font-weight-bold" style="font-size: 13px;">Grand Total:</td>
                        <td class="text-center font-weight-bold text-primary" style="font-size: 14px;"><?= $grand_total_qty ?> Pcs</td>
                        <td class="text-right">-</td>
                        <td class="text-right font-weight-bold text-success" style="font-size: 14px;">৳ <?= number_format($grand_total_cost, 2) ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div style="margin-top: 30px; margin-bottom: 20px;">
            <table class="table table-bordered text-center" style="background: #fff; width: 100%; border: 2px solid #cbd5e1;">
                <thead>
                    <tr style="background-color: #f1f5f9; color: #1e293b; font-weight: bold;">
                        <th style="padding: 10px; border: 1px solid #cbd5e1;">Total Snacks</th>
                        <th style="padding: 10px; border: 1px solid #cbd5e1;">Employee Snacks</th>
                        <th style="padding: 10px; border: 1px solid #cbd5e1;">Guest Snacks</th>
                        <th style="padding: 10px; border: 1px solid #cbd5e1;">Snack Rate</th>
                        <th style="padding: 10px; border: 1px solid #cbd5e1;">Employee Cost</th>
                        <th style="padding: 10px; border: 1px solid #cbd5e1;">Guest Cost</th>
                        <th style="padding: 10px; border: 1px solid #cbd5e1;">Total Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="font-weight: bold; font-size: 14px;">
                        <td style="padding: 10px; border: 1px solid #cbd5e1;" class="text-primary"><?= $grand_total_qty ?> Pcs</td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;"><?= $tot_emp_qty ?> Pcs</td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;" class="text-info"><?= $guest_qty ?> Pcs</td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;">৳ <?= number_format($default_rate, 2) ?></td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;">৳ <?= number_format($tot_emp_cost, 2) ?></td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;">৳ <?= number_format($guest_cost, 2) ?></td>
                        <td style="padding: 10px; border: 1px solid #cbd5e1;" class="text-success font-weight-bold">৳ <?= number_format($grand_total_cost, 2) ?></td>
                    </tr>
                </tbody>
            </table>
            <div style="font-size: 12px; color: #64748b; font-style: italic; margin-top: 6px; text-align: center;">
                * Note: 100% of snack expenses are provided by the company and paid to the vendor. Employees do not pay for snacks.
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
