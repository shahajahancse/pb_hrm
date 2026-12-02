<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        th, td { text-align: center; }
    </style>
</head>
<body>
<?php
$filename = "Snack_Report_" . $first_date . "_to_" . $second_date . ".xls";
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');
?>
<table width="1000" align="center" border="1" cellspacing="0" cellpadding="2" style="font-size:12px;">
    <tr>
        <td colspan="11" style="text-align:center; height: 90px;">
            <div style="font-size:20px; font-weight:bold;"><?php echo xin_company_info(1)->company_name; ?></div>
            <div style="font-size:14px;"><?php echo xin_company_info(1)->address_1 . " " . xin_company_info(1)->address_2; ?></div>
            <div style="font-size:16px; font-weight:bold; margin-top: 5px;">Continuous Snack Report</div>
            <div style="font-size:13px; font-weight:bold;">
                Period: <?= date('d-m-Y', strtotime($first_date)) ?> to <?= date('d-m-Y', strtotime($second_date)) ?>
            </div>
        </td>
    </tr>
    <tr style="font-weight:bold; background-color: #0177bc; color: white;">
        <th>SL</th>
        <th>Date</th>
        <th>Day</th>
        <th>Snack Item</th>
        <th>Emp Snacks</th>
        <th>Guest Snacks</th>
        <th>Total Snacks</th>
        <th>Rate (TK)</th>
        <th>Emp Cost (TK)</th>
        <th>Guest Cost (TK)</th>
        <th>Total Cost (TK)</th>
    </tr>
    <?php 
    $sl = 1;
    $tot_emp_m = 0;
    $tot_guest_m = 0;
    $tot_all_m = 0;
    $tot_emp_cost = 0;
    $tot_guest_cost = 0;
    $tot_all_cost = 0;

    if (!empty($snack_data)):
        foreach ($snack_data as $row):
            $emp_m = (int)$row->emp_m;
            $guest_m = (int)$row->guest_m;
            $total_m = (int)$row->total_m;
            $rate = (float)$row->rate;
            $emp_c = (float)$row->emp_cost;
            $guest_c = (float)$row->guest_cost;
            $total_c = (float)$row->total_cost;

            $tot_emp_m += $emp_m;
            $tot_guest_m += $guest_m;
            $tot_all_m += $total_m;
            $tot_emp_cost += $emp_c;
            $tot_guest_cost += $guest_c;
            $tot_all_cost += $total_c;
    ?>
    <tr>
        <td><?= $sl++ ?></td>
        <td><?= date('d-m-Y', strtotime($row->date)) ?></td>
        <td><?= date('l', strtotime($row->date)) ?></td>
        <td><?= !empty($row->snack_name) ? htmlspecialchars($row->snack_name) : '-' ?></td>
        <td><?= $emp_m ?></td>
        <td><?= $guest_m ?></td>
        <td><?= $total_m ?></td>
        <td><?= number_format($rate, 2) ?></td>
        <td><?= number_format($emp_c, 2) ?></td>
        <td><?= number_format($guest_c, 2) ?></td>
        <td><?= number_format($total_c, 2) ?></td>
    </tr>
    <?php endforeach; endif; ?>
    <tr style="font-weight:bold; background-color: #f1f5f9;">
        <td colspan="4">Grand Total</td>
        <td><?= $tot_emp_m ?></td>
        <td><?= $tot_guest_m ?></td>
        <td><?= $tot_all_m ?></td>
        <td>-</td>
        <td><?= number_format($tot_emp_cost, 2) ?></td>
        <td><?= number_format($tot_guest_cost, 2) ?></td>
        <td><?= number_format($tot_all_cost, 2) ?></td>
    </tr>
</table>
</body>
</html>
