<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        th, td { text-align: center; }
    </style>
</head>
<body>
<?php
$filename = "Employee_Snack_Summary_" . $first_date . "_to_" . $second_date . ".xls";
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');
?>
<table width="900" align="center" border="1" cellspacing="0" cellpadding="2" style="font-size:12px;">
    <tr>
        <td colspan="8" style="text-align:center; height: 90px;">
            <div style="font-size:20px; font-weight:bold;"><?php echo xin_company_info(1)->company_name; ?></div>
            <div style="font-size:14px;"><?php echo xin_company_info(1)->address_1 . " " . xin_company_info(1)->address_2; ?></div>
            <div style="font-size:16px; font-weight:bold; margin-top: 5px;">Employee Snack Summary Report</div>
            <div style="font-size:13px; font-weight:bold;">
                Period: <?= date('d-m-Y', strtotime($first_date)) ?> to <?= date('d-m-Y', strtotime($second_date)) ?>
            </div>
        </td>
    </tr>
    <tr style="font-weight:bold; background-color: #0177bc; color: white;">
        <th>SL</th>
        <th>Emp ID</th>
        <th style="text-align: left;">Employee Name</th>
        <th style="text-align: left;">Department</th>
        <th style="text-align: left;">Designation</th>
        <th>Active Days</th>
        <th>Total Snacks</th>
        <th>Total Amount (TK)</th>
    </tr>
    <?php 
    $this->load->model('Snack_curd_model');
    $sl = 1;
    $grand_days = 0;
    $grand_snacks = 0;
    $grand_amount = 0;

    if (!empty($all_employees)):
        foreach ($all_employees as $emp):
            $emp_data = $this->Snack_curd_model->get_data_date_wise($first_date, $second_date, $emp->user_id);
            $details = !empty($emp_data['emp_data']) ? $emp_data['emp_data'] : array();

            $active_days = 0;
            $tot_snacks = 0;
            $tot_cost = 0;

            foreach ($details as $d) {
                $q = (int)$d->meal_amount;
                if ($q > 0) {
                    $active_days++;
                    $tot_snacks += $q;
                    $r = !empty($d->rate) ? (float)$d->rate : 15.00;
                    $tot_cost += $q * $r;
                }
            }

            $grand_days += $active_days;
            $grand_snacks += $tot_snacks;
            $grand_amount += $tot_cost;
    ?>
    <tr>
        <td><?= $sl++ ?></td>
        <td><?= htmlspecialchars($emp->employee_id) ?></td>
        <td style="text-align: left;"><?= htmlspecialchars($emp->first_name . ' ' . $emp->last_name) ?></td>
        <td style="text-align: left;"><?= htmlspecialchars(!empty($emp->department_name) ? $emp->department_name : 'N/A') ?></td>
        <td style="text-align: left;"><?= htmlspecialchars(!empty($emp->designation_name) ? $emp->designation_name : 'N/A') ?></td>
        <td><?= $active_days ?></td>
        <td><?= $tot_snacks ?></td>
        <td><?= number_format($tot_cost, 2) ?></td>
    </tr>
    <?php endforeach; endif; ?>
    <tr style="font-weight:bold; background-color: #f1f5f9;">
        <td colspan="5" style="text-align: right;">Grand Total:</td>
        <td><?= $grand_days ?> Days</td>
        <td><?= $grand_snacks ?></td>
        <td><?= number_format($grand_amount, 2) ?></td>
    </tr>
</table>
</body>
</html>
