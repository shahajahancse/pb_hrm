<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Daily Inactive / Absent Snack Report</title>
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
            color: #dc3545;
        }
        .report-date {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .metric-badge {
            display: inline-block;
            background: #fee2e2;
            color: #b91c1c;
            padding: 5px 12px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
            margin: 0 5px;
            border: 1px solid #fecaca;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            margin-top: 15px;
        }
        table thead th {
            background-color: #dc3545 !important;
            color: #fff !important;
            font-size: 12px;
            padding: 8px 6px !important;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #bd2130;
        }
        table tbody td {
            font-size: 12px;
            padding: 6px 8px !important;
            vertical-align: middle;
            border: 1px solid #dee2e6;
        }
        tfoot td {
            background-color: #fef2f2;
            font-weight: bold;
            font-size: 13px;
            border: 1px solid #fecaca;
            padding: 8px !important;
        }
        .btn-print {
            float: right;
            background-color: #dc3545;
            color: #fff;
            border: none;
            padding: 6px 18px;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 10px;
        }
        .btn-print:hover {
            background-color: #bd2130;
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
        <div class="report-title">Daily Inactive / Absent Snack Report</div>
        <?php 
            $date_str = !empty($first_date) ? $first_date : date('Y-m-d');
            $day_name = date('l', strtotime($date_str));
            $formatted_date = date('d-m-Y', strtotime($date_str));
            $vm = $this->db->where('date', $date_str)->get('snack_vendor_meals')->row();
            $cur_snack_item = !empty($vm->snack_name) ? $vm->snack_name : '';
        ?>
        <div class="report-date">
            Date: <?= $formatted_date ?> (<?= $day_name ?>)
            <?php if (!empty($cur_snack_item)): ?>
                &nbsp;|&nbsp; <span style="color: #0f172a; font-weight: bold;">Item: <?= htmlspecialchars($cur_snack_item) ?></span>
            <?php endif; ?>
        </div>
        <div style="margin-bottom: 15px;">
            <span class="metric-badge">Inactive / Absent Count: <?= count($snack_details) ?> Employees</span>
            <?php if (!empty($emp_ids) && count($emp_ids) > 0): ?>
                <span class="metric-badge" style="background: #f1f5f9; color: #475569; border-color: #cbd5e1;">Total Checked: <?= count($emp_ids) ?></span>
                <span class="metric-badge" style="background: #e0f2fe; color: #0369a1; border-color: #bae6fd;">Active (Took Snack): <?= max(0, count($emp_ids) - count($snack_details)) ?></span>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($snack_details)): ?>
        <div class="alert alert-info text-center" style="margin-top: 30px;">
            <strong>No inactive/absent snack records found for <?= $formatted_date ?>. Everyone took snack!</strong>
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
                        <th style="width: 120px;">Attn Status</th>
                        <th>Remarks / Reason</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sl = 1;
                    foreach ($snack_details as $row):
                        $attn = !empty($row->p_stutus) ? trim($row->p_stutus) : 'Absent / Off';
                        $reason = !empty($row->off_comment) ? $row->off_comment : (!empty($row->comment) ? $row->comment : '');
                        if (empty($reason)) {
                            if (stripos($attn, 'Leave') !== false) {
                                $reason = 'On Approved Leave';
                            } elseif (stripos($attn, 'Present') !== false) {
                                $reason = 'Present in office (Snack not taken)';
                            } else {
                                $reason = 'Absent / Off day';
                            }
                        }
                    ?>
                    <tr>
                        <td class="text-center"><?= $sl++ ?></td>
                        <td class="text-center font-weight-bold"><?= htmlspecialchars($row->employee_id) ?></td>
                        <td><?= htmlspecialchars($row->first_name . ' ' . $row->last_name) ?></td>
                        <td><?= htmlspecialchars(!empty($row->department_name) ? $row->department_name : 'N/A') ?></td>
                        <td><?= htmlspecialchars(!empty($row->designation_name) ? $row->designation_name : 'N/A') ?></td>
                        <td class="text-center">
                            <?php if (stripos($attn, 'Present') !== false): ?>
                                <span class="badge badge-warning" style="background-color: #f59e0b; color: #fff;">Present (No Snack)</span>
                            <?php elseif (stripos($attn, 'Leave') !== false): ?>
                                <span class="badge badge-info" style="background-color: #0284c7; color: #fff;"><?= $attn ?></span>
                            <?php else: ?>
                                <span class="badge badge-danger"><?= $attn ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($reason) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-right font-weight-bold">Total Inactive / Absent:</td>
                        <td colspan="2" class="font-weight-bold text-danger"><?= count($snack_details) ?> Employees</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
