<!DOCTYPE html>
<html lang="en">

<head>
    <title>Actual Payslip</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="<?= base_url('skin/hrsale_assets/theme_assets/bower_components/font-awesome/css/font-awesome.min.css') ?>">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2f2f2;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 8px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .company-info {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px dashed #1652f9ff;
            padding-bottom: 12px;
            margin-top: 15px;
        }

        .company-info h2 {
            margin: 0;
            font-size: 22px;
            color: #1652f9ff;
            font-weight: 700;
        }

        .company-info small {
            color: #4b5563;
            font-size: 13px;
            display: block;
            margin-top: 3px;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .header h5 {
            margin: 0;
            color: #007bff;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .info-label {
            font-weight: bold;
            color: #555;
        }

        .info-value {
            flex: 1;
            margin-left: 10px;
        }

        .status-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .status-table th,
        .status-table td {
            border: 1px solid #ddd;
            padding: 3px 6px;
            text-align: center;
            font-weight: bold;
        }

        .status-table th {
            background-color: #f0f0f0;
            color: #007bff;
        }

        .pay-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .pay-table th,
        .pay-table td {
            border: 1px solid #ddd;
            padding: 3px 6px;
            text-align: center;
            font-weight: bold;
        }

        .pay-table th {
            background-color: #f0f0f0;
            color: #007bff;
        }

        .net-pay {
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
            font-size: 18px;
            color: #007bff;
        }
    </style>
</head>

<body>
    <div class="container">
        <?php
            $cinfo = xin_company_info(1);
            $company_name = (!empty($cinfo) && !empty($cinfo->company_name)) ? $cinfo->company_name : 'Mysoft Heaven (BD) Ltd';
            $company_address = (!empty($cinfo)) ? trim((!empty($cinfo->address_1) ? $cinfo->address_1 : '') . ' ' . (!empty($cinfo->address_2) ? $cinfo->address_2 : '')) : '';
            $company_phone = (!empty($cinfo) && !empty($cinfo->phone)) ? $cinfo->phone : '';
            $company_email = (!empty($cinfo) && !empty($cinfo->email)) ? $cinfo->email : '';
        ?>
        <!-- Company Info -->
        <div class="company-info">
            <h2><?= htmlspecialchars($company_name) ?></h2>
            <?php if (!empty($company_address)): ?>
                <small><i class="fa fa-map-marker"></i> <?= htmlspecialchars($company_address) ?></small>
            <?php endif; ?>
            <?php if (!empty($company_phone) || !empty($company_email)): ?>
                <small>
                    <?php if (!empty($company_phone)): ?>
                        <span><i class="fa fa-phone"></i> <?= htmlspecialchars($company_phone) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($company_phone) && !empty($company_email)): ?>
                        &nbsp;|&nbsp;
                    <?php endif; ?>
                    <?php if (!empty($company_email)): ?>
                        <span><i class="fa fa-envelope-o"></i> <?= htmlspecialchars($company_email) ?></span>
                    <?php endif; ?>
                </small>
            <?php endif; ?>
        </div>

        <div class="header">
            <h5>Actual Payment slip for the month of <?= htmlspecialchars($salary_month) ?></h5>
        </div>
        <div class="info-row">
            <span class="info-label">EMP ID :</span>
            <span class="info-value"><?= htmlspecialchars($values[0]->employee_id) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">EMP Name :</span>
            <span class="info-value"><?= htmlspecialchars($values[0]->first_name . ' ' . $values[0]->last_name) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Desg :</span>
            <span class="info-value"><?= htmlspecialchars($values[0]->designation_name) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Dept :</span>
            <span class="info-value"><?= htmlspecialchars($values[0]->department_name) ?></span>
        </div>
        <?php if (!empty($values[0]->account_number)): ?>
        <div class="info-row">
            <span class="info-label">A/C No :</span>
            <span class="info-value"><?= htmlspecialchars($values[0]->account_number) ?></span>
        </div>
        <?php endif; ?>

        <div class="status">
            <p class="info-label">Working Status :</p>
            <table class="status-table">
                <thead>
                    <tr>
                        <th>Present Status</th>
                        <th>Day</th>
                        <th>Leave Status</th>
                        <th>Day</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Present</td>
                        <td><?= isset($values[0]->present) ? $values[0]->present : 0 ?></td>
                        <td class="info-label">Earn</td>
                        <td><?= isset($values[0]->earn_leave) ? $values[0]->earn_leave : 0 ?></td>
                    </tr>
                    <tr>
                        <td>Absent</td>
                        <td><?= isset($values[0]->absent) ? $values[0]->absent : 0 ?></td>
                        <td class="info-label">Sick</td>
                        <td><?= isset($values[0]->sick_leave) ? $values[0]->sick_leave : 0 ?></td>
                    </tr>
                    <tr>
                        <td>Holiday</td>
                        <td><?= isset($values[0]->holiday) ? $values[0]->holiday : 0 ?></td>
                        <td class="info-label">Extra P</td>
                        <td><?= isset($values[0]->extra_p) ? $values[0]->extra_p : 0 ?></td>
                    </tr>
                    <tr>
                        <td>Weekend</td>
                        <td><?= isset($values[0]->weekend) ? $values[0]->weekend : 0 ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <?php
            $basic_salary     = isset($values[0]->basic_salary) ? (float)$values[0]->basic_salary : 0;
            $modify_salary    = isset($values[0]->modify_salary) ? (float)$values[0]->modify_salary : 0;
            $extra_pay        = isset($values[0]->extra_pay) ? (float)$values[0]->extra_pay : 0;
            $total_allowances = isset($values[0]->total_allowances) ? (float)$values[0]->total_allowances : 0;
            $total_earnings   = $basic_salary + $modify_salary + $extra_pay + $total_allowances;

            $late_deduct      = isset($values[0]->late_deduct) ? (float)$values[0]->late_deduct : 0;
            $absent_deduct    = isset($values[0]->absent_deduct) ? (float)$values[0]->absent_deduct : 0;
            $advanced_salary  = isset($values[0]->advanced_salary) ? (float)$values[0]->advanced_salary : 0;
            $lunch_deduct     = isset($values[0]->lunch_deduct) ? (float)$values[0]->lunch_deduct : 0;
            $prev_deduct      = isset($values[0]->prev_deduct) ? (float)$values[0]->prev_deduct : 0;
            $prev_ded         = ($prev_deduct < 0) ? abs($prev_deduct) : 0;
            $aba_deduct       = isset($values[0]->aba_deduct) ? (float)$values[0]->aba_deduct : 0;
            $other_deduct     = $prev_ded + $aba_deduct;

            $total_deductions = $late_deduct + $absent_deduct + $advanced_salary + $lunch_deduct + $other_deduct;

            if (isset($values[0]->grand_net_salary) && (float)$values[0]->grand_net_salary > 0) {
                $net_amount = (float)$values[0]->grand_net_salary + $modify_salary - $aba_deduct;
            } else {
                $net_amount = $total_earnings - $total_deductions;
            }
        ?>

        <div class="status">
            <p class="info-label">Pay Status :</p>
            <table class="pay-table">
                <thead>
                    <tr>
                        <th>Earnings</th>
                        <th>Amount</th>
                        <th>Deductions</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Basic</td>
                        <td><?= number_format($basic_salary, 2) ?></td>
                        <td class="info-label">Late</td>
                        <td><?= number_format($late_deduct, 2) ?></td>
                    </tr>
                    <tr>
                        <td>Modify Salary</td>
                        <td><?= number_format($modify_salary, 2) ?></td>
                        <td class="info-label">Absent</td>
                        <td><?= number_format($absent_deduct, 2) ?></td>
                    </tr>
                    <tr>
                        <td>Extra Pay</td>
                        <td><?= number_format($extra_pay, 2) ?></td>
                        <td class="info-label">Advance</td>
                        <td><?= number_format($advanced_salary, 2) ?></td>
                    </tr>
                    <tr>
                        <td>Allowances</td>
                        <td><?= number_format($total_allowances, 2) ?></td>
                        <td class="info-label">Lunch</td>
                        <td><?= number_format($lunch_deduct, 2) ?></td>
                    </tr>
                    <?php if ($other_deduct > 0): ?>
                    <tr>
                        <td></td>
                        <td></td>
                        <td class="info-label">Other Deduct</td>
                        <td><?= number_format($other_deduct, 2) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr style="background:#f8fafc; font-weight:bold;">
                        <td>Total Earnings</td>
                        <td style="color:#059669;"><?= number_format($total_earnings, 2) ?></td>
                        <td>Total Deduct</td>
                        <td style="color:#dc2626;"><?= number_format($total_deductions, 2) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="net-pay">
            Net Pay: <?= number_format($net_amount, 2) ?> BDT
        </div>
    </div>
</body>

</html>
