<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Daily Snack Summary Report</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin-top: 30px;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .report-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .report-title {
            font-size: 20px;
            font-weight: bold;
            margin-top: 6px;
            color: #0177bc;
        }
        .report-date {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #475569;
        }
        .summary-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            background: #f8fafc;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #cbd5e1;
            font-size: 14px;
        }
        .summary-row:last-child {
            border-bottom: none;
        }
        .summary-row.total-highlight {
            background: #e0f2fe;
            margin: 10px -20px -20px -20px;
            padding: 15px 20px;
            border-radius: 0 0 8px 8px;
            font-size: 16px;
            font-weight: bold;
            color: #0284c7;
            border-top: 2px solid #38bdf8;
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
            margin-bottom: 15px;
        }
        @media print {
            .btn-print { display: none !important; }
            body { background: #fff; }
            .container { box-shadow: none; border: none; padding: 0; margin-top: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
<div class="container">
    <button class="btn-print" onclick="window.print()">Print</button>
    <div style="clear: both;"></div>

    <div class="report-header">
        <?php $this->load->view('admin/head_bangla'); ?>
        <div class="report-title">Daily Snack Summary Report</div>
        <?php 
            $date_str = !empty($date) ? $date : date('Y-m-d');
            $day_name = date('l', strtotime($date_str));
            $formatted_date = date('d-m-Y', strtotime($date_str));
            $snack = !empty($summary_data['snack']) ? $summary_data['snack'] : null;
            $active_emps = !empty($summary_data['active_emp_count']) ? $summary_data['active_emp_count'] : 0;
            $snack_name = !empty($summary_data['snack_name']) ? $summary_data['snack_name'] : '';
        ?>
        <div class="report-date">Date: <?= $formatted_date ?> (<?= $day_name ?>)</div>
    </div>

    <?php if (empty($snack)): ?>
        <div class="alert alert-warning text-center">
            <strong>No snack entry registered for <?= $formatted_date ?>.</strong>
        </div>
    <?php else: ?>
        <div class="summary-card">
            <h5 style="font-weight: bold; color: #0f172a; border-bottom: 2px solid #0177bc; padding-bottom: 8px; margin-bottom: 15px;">
                Consumption & Cost Details
            </h5>

            <?php if (!empty($snack_name)): ?>
            <div class="summary-row">
                <span>Snack Item:</span>
                <strong style="color: #0177bc; font-size: 14px;"><?= htmlspecialchars($snack_name) ?></strong>
            </div>
            <?php endif; ?>

            <div class="summary-row">
                <span>Active Employees Taking Snack:</span>
                <strong><?= $active_emps ?> Persons</strong>
            </div>
            <div class="summary-row">
                <span>Employee Snack Quantity:</span>
                <strong><?= (int)$snack->emp_m ?> Pcs</strong>
            </div>
            <div class="summary-row">
                <span>Guest Snack Quantity:</span>
                <strong><?= (int)$snack->guest_m ?> Pcs</strong>
            </div>
            <div class="summary-row">
                <span>Total Snack Quantity:</span>
                <strong style="color: #0284c7; font-size: 15px;"><?= (int)$snack->total_m ?> Pcs</strong>
            </div>
            <div class="summary-row">
                <span>Snack Rate:</span>
                <strong>৳ <?= number_format($snack->rate, 2) ?> / pc</strong>
            </div>
            <div class="summary-row">
                <span>Employee Snack Cost:</span>
                <strong>৳ <?= number_format($snack->emp_cost, 2) ?></strong>
            </div>
            <div class="summary-row">
                <span>Guest Snack Cost:</span>
                <strong>৳ <?= number_format($snack->guest_cost, 2) ?></strong>
            </div>
            <div class="summary-row total-highlight">
                <span>Total Cost:</span>
                <span>৳ <?= number_format($snack->total_cost, 2) ?></span>
            </div>
        </div>
        <div style="font-size: 12px; color: #64748b; font-style: italic; margin-top: -10px; margin-bottom: 20px; text-align: center;">
            * Note: 100% of snack expenses are provided by the company and paid directly to vendors. Employees are not charged.
        </div>

        <?php if (!empty($snack->bigcomment) || !empty($snack->guest_ref_comment)): ?>
        <div class="card" style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; background: #fff; margin-bottom: 25px;">
            <h6 style="font-weight: bold; color: #334155;">Remarks & Reference</h6>
            <?php if (!empty($snack->guest_ref_comment)): ?>
                <p style="margin-bottom: 6px;"><strong>Guest Reference:</strong> <?= htmlspecialchars($snack->guest_ref_comment) ?></p>
            <?php endif; ?>
            <?php if (!empty($snack->bigcomment)): ?>
                <p style="margin-bottom: 0;"><strong>Remarks:</strong> <?= htmlspecialchars($snack->bigcomment) ?></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div style="margin-top: 60px; display: flex; justify-content: space-between; padding: 0 20px;">
            <div style="text-align: center; border-top: 1px solid #64748b; width: 160px; padding-top: 5px; font-size: 13px;">
                Prepared By
            </div>
            <div style="text-align: center; border-top: 1px solid #64748b; width: 160px; padding-top: 5px; font-size: 13px;">
                Checked By
            </div>
            <div style="text-align: center; border-top: 1px solid #64748b; width: 160px; padding-top: 5px; font-size: 13px;">
                Approved By
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
