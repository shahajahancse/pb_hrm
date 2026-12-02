<!DOCTYPE html>
<html lang="en">

<head>
    <title>Salary Summary</title>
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
            max-width: 80%;
            margin: 0 auto;
            padding: 15px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .company-info {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px dashed #1652f9ff;
            padding-bottom: 12px;
            /* margin-top: 75px; */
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
            padding: 1px;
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
            padding: 1px;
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
        <div class="company-info">
            <h2><i class="bi bi-buildings"></i>Mysoft Heaven (BD) Ltd</h2>
            <small><i class="bi bi-geo-alt"></i>P.R.Tower, 924/1, Level 8, Begum Rokeya Sarani, Shewrapara , Mirpur, Dhaka-1216. </small>
        </div>

        <div class="header">
            <h5>Record on <?= $first_date ?> to <?= $second_date ?> </h5>
            <!-- <span> Record on <?= $first_date ?> to <?= $second_date ?> </span> -->
        </div>
        <div class="info-row">
            <span class="info-label">EMP ID :</span>
            <span class="info-value"><?= $values[0]->employee_id ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">EMP Name :</span>
            <span class="info-value"><?= $values[0]->first_name ?> <?= $values[0]->last_name ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Desg :</span>
            <span class="info-value"><?= $values[0]->designation_name ?></span>
        </div>
        <!-- <div class="info-row">
            <span class="info-label">Ac No:</span>
            <span class="info-value"><?= $values[0]->account_number ?></span>
        </div> -->

        <div class="status">
            <!-- <p class="info-label">Pay Status :</p> -->
            <table class="pay-table">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Present</th>
                        <th>Absent</th>
                        <th>Weekend</th>
                        <th>Holiday</th>
                        <th>Leave</th>
                        <th>Extra</th>
                        <th>Salary</th>
                        <th>Deduction</th>
                        <th>Net Amount</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($values as $key => $value) { 
                        $extra_p = isset($value->extra_p) ? $value->extra_p : 0;
                        $modify_salary = isset($value->modify_salary) ? (float)$value->modify_salary : 0;
                        $aba_deduct = isset($value->aba_deduct) ? (float)$value->aba_deduct : 0;
                        $grand_net_salary = isset($value->grand_net_salary) ? (float)$value->grand_net_salary : 0;
                        $net_amount = $grand_net_salary + $modify_salary - $aba_deduct;

                        $late_deduct = isset($value->late_deduct) ? (float)$value->late_deduct : 0;
                        $absent_deduct = isset($value->absent_deduct) ? (float)$value->absent_deduct : 0;
                        $advanced_salary = isset($value->advanced_salary) ? (float)$value->advanced_salary : 0;
                        $lunch_deduct = isset($value->lunch_deduct) ? (float)$value->lunch_deduct : 0;
                        $prev_deduct = isset($value->prev_deduct) ? (float)$value->prev_deduct : 0;
                        $prev_ded = ($prev_deduct < 0) ? abs($prev_deduct) : 0;

                        $deduction = $late_deduct + $absent_deduct + $aba_deduct + $advanced_salary + $lunch_deduct + $prev_ded;
                        $basic_salary = isset($value->basic_salary) ? (float)$value->basic_salary : 0;
                        $sick_leave = isset($value->sick_leave) ? (float)$value->sick_leave : 0;
                        $earn_leave = isset($value->earn_leave) ? (float)$value->earn_leave : 0;
                    ?>
                        <tr>
                            <td><?= date('m-Y', strtotime($value->salary_month)) ?></td>
                            <td><?= $value->present ?></td>
                            <td><?= $value->absent ?></td>
                            <td><?= $value->weekend ?></td>
                            <td><?= $value->holiday ?></td>
                            <td><?= $sick_leave + $earn_leave ?></td>
                            <td><?= $extra_p ?></td>
                            <td><?= number_format($basic_salary, 2, '.', '') ?></td>
                            <td><?= number_format($deduction, 2, '.', '') ?></td>
                            <td><?= number_format($net_amount, 2, '.', '') ?></td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
        </div>

        <!-- <div class="net-pay">
            Net Pay: <?= ($values[0]->grand_net_salary) + ($values[0]->modify_salary) ?>
        </div> -->
    </div>
</body>

</html>
