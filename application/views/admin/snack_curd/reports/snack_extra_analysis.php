<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Snack Consumption & Guest Analysis Report</title>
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
            font-size: 20px;
            font-weight: bold;
            color: #0177bc;
            margin-top: 5px;
        }
        .report-date {
            font-size: 14px;
            font-weight: bold;
            color: #475569;
            margin-bottom: 15px;
        }
        .metric-cards-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .analysis-card {
            background: #fff;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 12px 18px;
            min-width: 170px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .analysis-card .card-label {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
        }
        .analysis-card .card-val {
            font-size: 20px;
            font-weight: bold;
            margin-top: 4px;
        }
        .card-total { border-top: 3px solid #0177bc; }
        .card-total .card-val { color: #0177bc; }
        .card-emp { border-top: 3px solid #059669; }
        .card-emp .card-val { color: #059669; }
        .card-extra { border-top: 3px solid #dc2626; }
        .card-extra .card-val { color: #dc2626; }
        .card-cost { border-top: 3px solid #7c3aed; }
        .card-cost .card-val { color: #7c3aed; }

        .policy-alert {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            border-radius: 6px;
            padding: 10px 16px;
            font-size: 13px;
            margin-bottom: 20px;
            text-align: center;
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
            margin-bottom: 12px;
        }
        .btn-print:hover {
            background-color: #015c91;
            color: #fff;
        }
        .highlight-extra {
            background-color: #fef2f2;
            color: #b91c1c;
            font-weight: bold;
        }
        @media print {
            .btn-print { display: none !important; }
            body { background: #fff; margin: 0; }
            .container-fluid { padding: 0; }
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <button class="btn-print" onclick="window.print()">Print Report</button>
    
    <div class="report-header">
        <?php $this->load->view('admin/head_bangla'); ?>
        <div class="report-title">Snack Consumption & Guest Analysis Report</div>
        <?php 
            $f_date = !empty($first_date) ? date('d-m-Y', strtotime($first_date)) : date('d-m-Y');
            $t_date = !empty($second_date) ? date('d-m-Y', strtotime($second_date)) : $f_date;
            $records = !empty($analysis['records']) ? $analysis['records'] : [];
            $tot_snacks = !empty($analysis['tot_snacks']) ? $analysis['tot_snacks'] : 0;
            $tot_emp_snacks = !empty($analysis['tot_emp_snacks']) ? $analysis['tot_emp_snacks'] : 0;
            $tot_guest_snacks = !empty($analysis['tot_guest_snacks']) ? $analysis['tot_guest_snacks'] : 0;
            $tot_cost = !empty($analysis['tot_cost']) ? $analysis['tot_cost'] : 0;
            $extra_percent = !empty($analysis['extra_percent']) ? $analysis['extra_percent'] : 0;
            $emp_percent = ($tot_snacks > 0) ? round(($tot_emp_snacks / $tot_snacks) * 100, 1) : 0;
        ?>
        <div class="report-date">Period: <?= $f_date ?> to <?= $t_date ?></div>
    </div>

    <!-- Summary Metric Cards -->
    <div class="metric-cards-container">
        <div class="analysis-card card-total">
            <div class="card-label">Total Snack</div>
            <div class="card-val"><?= $tot_snacks ?> <span style="font-size: 13px; font-weight: normal;">Pcs</span></div>
        </div>
        <div class="analysis-card card-emp">
            <div class="card-label">Employee Intake</div>
            <div class="card-val"><?= $tot_emp_snacks ?> <span style="font-size: 13px; font-weight: normal;">Pcs (<?= $emp_percent ?>%)</span></div>
        </div>
        <div class="analysis-card card-extra">
            <div class="card-label">Guest Snack</div>
            <div class="card-val"><?= $tot_guest_snacks ?> <span style="font-size: 13px; font-weight: normal;">Pcs (<?= $extra_percent ?>%)</span></div>
        </div>
        <div class="analysis-card card-cost">
            <div class="card-label">Total Expense</div>
            <div class="card-val">৳ <?= number_format($tot_cost, 2) ?></div>
        </div>
    </div>

    <div class="policy-alert">
        <strong>Company Policy Note:</strong> Snack expenses are 100% borne by the company and paid directly to vendors. Employees are not charged. This report analyzes employee intake vs. guest snacks to track vendor supply variances.
    </div>

    <?php if (empty($records)): ?>
        <div class="alert alert-warning text-center" style="margin-top: 30px;">
            <strong>No snack records found for the period <?= $f_date ?> to <?= $t_date ?>.</strong>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="width: 40px;">SL</th>
                        <th style="width: 95px;">Date</th>
                        <th style="width: 85px;">Day</th>
                        <th style="width: 120px;">Snack Item</th>
                        <th style="width: 100px;">Total Snack</th>
                        <th style="width: 110px;">Employee Intake</th>
                        <th style="width: 110px;">Guest</th>
                        <th style="width: 75px;">Guest %</th>
                        <th style="width: 80px;">Rate (TK)</th>
                        <th style="width: 115px; text-align: right;">Employee Cost</th>
                        <th style="width: 115px; text-align: right;">Guest Cost</th>
                        <th style="width: 125px; text-align: right;">Total Cost</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sl = 1;
                    foreach ($records as $r):
                        $date_ts = strtotime($r->date);
                        $day = date('D', $date_ts);
                        $formatted_d = date('d-m-Y', $date_ts);
                        $t_m = (int)$r->total_m;
                        $e_m = (int)$r->emp_m;
                        $g_m = (int)$r->guest_m;
                        $pct = ($t_m > 0) ? round(($g_m / $t_m) * 100, 1) : 0;
                    ?>
                    <tr>
                        <td class="text-center"><?= $sl++ ?></td>
                        <td class="text-center font-weight-bold"><?= $formatted_d ?></td>
                        <td class="text-center text-muted"><?= $day ?></td>
                        <td class="text-center"><?= !empty($r->snack_name) ? htmlspecialchars($r->snack_name) : '-' ?></td>
                        <td class="text-center font-weight-bold text-primary"><?= $t_m ?> Pcs</td>
                        <td class="text-center font-weight-bold text-success"><?= $e_m ?> Pcs</td>
                        <td class="text-center font-weight-bold <?= ($g_m > 0) ? 'highlight-extra' : '' ?>"><?= $g_m ?> Pcs</td>
                        <td class="text-center <?= ($pct > 20) ? 'text-danger font-weight-bold' : '' ?>"><?= $pct ?>%</td>
                        <td class="text-right"><?= number_format($r->rate, 2) ?></td>
                        <td class="text-right"><?= number_format($r->emp_cost, 2) ?></td>
                        <td class="text-right <?= ($g_m > 0) ? 'text-danger font-weight-bold' : '' ?>"><?= number_format($r->guest_cost, 2) ?></td>
                        <td class="text-right font-weight-bold text-primary">৳ <?= number_format($r->total_cost, 2) ?></td>
                        <td><?= htmlspecialchars(!empty($r->guest_ref_comment) ? $r->guest_ref_comment : $r->bigcomment) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right font-weight-bold">Grand Total:</td>
                        <td class="text-center font-weight-bold text-primary"><?= $tot_snacks ?> Pcs</td>
                        <td class="text-center font-weight-bold text-success"><?= $tot_emp_snacks ?> Pcs</td>
                        <td class="text-center font-weight-bold text-danger"><?= $tot_guest_snacks ?> Pcs</td>
                        <td class="text-center font-weight-bold"><?= $extra_percent ?>%</td>
                        <td class="text-right">-</td>
                        <td class="text-right font-weight-bold">৳ <?= number_format($analysis['tot_emp_cost'], 2) ?></td>
                        <td class="text-right font-weight-bold text-danger">৳ <?= number_format($analysis['tot_guest_cost'], 2) ?></td>
                        <td class="text-right font-weight-bold text-primary" style="font-size: 14px;">৳ <?= number_format($tot_cost, 2) ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Executive Summary Insights -->
        <div style="background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 18px; margin-top: 25px;">
            <h6 style="font-weight: bold; color: #0f172a; border-bottom: 2px solid #0177bc; padding-bottom: 6px; margin-bottom: 12px;">
                Executive Consumption Analysis Summary
            </h6>
            <div class="row" style="font-size: 13px; line-height: 22px;">
                <div class="col-md-6">
                    <div>&bull; <strong>Total Working / Snack Days:</strong> <?= $analysis['total_days'] ?> Days</div>
                    <div>&bull; <strong>Average Employee Intake per Day:</strong> <?= $analysis['avg_emp_per_day'] ?> Snacks</div>
                    <div>&bull; <strong>Average Guest Snacks per Day:</strong> <?= $analysis['avg_extra_per_day'] ?> Snacks</div>
                </div>
                <div class="col-md-6">
                    <div>&bull; <strong>Employee Consumption Share:</strong> <?= $emp_percent ?>% (৳ <?= number_format($analysis['tot_emp_cost'], 2) ?>)</div>
                    <div>&bull; <strong>Guest Snack Share:</strong> <?= $extra_percent ?>% (৳ <?= number_format($analysis['tot_guest_cost'], 2) ?>)</div>
                    <div>&bull; <strong>Total Expense:</strong> ৳ <?= number_format($tot_cost, 2) ?></div>
                </div>
            </div>
        </div>

        <div style="margin-top: 50px; display: flex; justify-content: space-between; padding: 0 40px;">
            <div style="text-align: center; border-top: 1px solid #94a3b8; width: 170px; padding-top: 6px; font-size: 13px;">
                Prepared By
            </div>
            <div style="text-align: center; border-top: 1px solid #94a3b8; width: 170px; padding-top: 6px; font-size: 13px;">
                HR & Admin
            </div>
            <div style="text-align: center; border-top: 1px solid #94a3b8; width: 170px; padding-top: 6px; font-size: 13px;">
                Authorized By
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
