<!DOCTYPE html>
<html lang="en">

<head>
    <title>Compliance Payslip</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2f2f2;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 600px;
            margin: 0 auto 30px auto;
            padding: 8px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .page-break {
            page-break-before: always;
        }

        @media print {
            body {
                background-color: #fff;
            }
            .container {
                box-shadow: none;
                border-radius: 0;
                margin: 0 auto 20px auto;
            }
            .page-break {
                page-break-before: always;
            }
        }

        .company-info {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px dashed #1652f9ff;
            padding-bottom: 12px;
            margin-top: 70px;
        }

        .company-info h2 {
            margin: 0;
            font-size: 22px;
            color: #1652f9ff;
        }

        .company-info small {
            color: #6b7280;
            font-size: 13px;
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
    <?php if (!empty($values) && is_array($values)): ?>
        <?php foreach ($values as $index => $val): 
            $basic_salary = isset($val->basic_salary) ? (float)$val->basic_salary : 0;
            $present = isset($val->present) ? (float)$val->present : 0;
            $absent = isset($val->absent) ? (float)$val->absent : 0;
            $earn_leave = isset($val->earn_leave) ? (float)$val->earn_leave : 0;
            $sick_leave = isset($val->sick_leave) ? (float)$val->sick_leave : 0;
            $holiday = isset($val->holiday) ? (float)$val->holiday : 0;
            $weekend = isset($val->weekend) ? (float)$val->weekend : 0;
            $month_label = !empty($val->salary_month) ? date('m-Y', strtotime($val->salary_month)) : (isset($salary_month) ? $salary_month : '');
        ?>
        <div class="container <?= ($index > 0) ? 'page-break' : '' ?>">
            <!-- Company Info / Letterhead Space -->
            <div class="company-info">
            </div>

            <div class="header">
                <h5>Compliance Payment slip for the month of <?= htmlspecialchars($month_label) ?></h5>
            </div>
            <div class="info-row">
                <span class="info-label">EMP ID :</span>
                <span class="info-value"><?= htmlspecialchars($val->employee_id) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">EMP Name :</span>
                <span class="info-value"><?= htmlspecialchars($val->first_name . ' ' . $val->last_name) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Desg :</span>
                <span class="info-value"><?= htmlspecialchars($val->designation_name) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Dept :</span>
                <span class="info-value"><?= htmlspecialchars($val->department_name) ?></span>
            </div>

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
                            <td><?= number_format($present + $absent, 2) ?></td>
                            <td class="info-label">Earn</td>
                            <td><?= number_format($earn_leave, 2) ?></td>
                        </tr>
                        <tr>
                            <td>Absent</td>
                            <td>0.00</td>
                            <td class="info-label">Sick</td>
                            <td><?= number_format($sick_leave, 2) ?></td>
                        </tr>
                        <tr>
                            <td>Holiday</td>
                            <td><?= number_format($holiday, 2) ?></td>
                            <td colspan="2"></td>
                        </tr>
                        <tr>
                            <td>Weekend</td>
                            <td><?= number_format($weekend, 2) ?></td>
                            <td colspan="2"></td>
                        </tr>
                        <tr>
                            <td>Extra P</td>
                            <td>0.00</td>
                            <td colspan="2"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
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
                            <td>0.00</td>
                        </tr>
                        <tr>
                            <td>Modify Salary</td>
                            <td>0.00</td>
                            <td class="info-label">Absent</td>
                            <td>0.00</td>
                        </tr>
                        <tr>
                            <td>Extra Pay</td>
                            <td>0.00</td>
                            <td class="info-label">Lunch</td>
                            <td>0.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="net-pay">
                Net Pay: <?= number_format($basic_salary, 2) ?> BDT
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="container text-center" style="text-align: center; padding: 30px;">
            <h4 style="color:red;">No payslip records found</h4>
        </div>
    <?php endif; ?>
</body>

</html>
