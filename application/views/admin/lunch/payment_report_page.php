<!DOCTYPE html>
<html>

<head>
    <title>Employee Lunch Collection</title>
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <style>
    .table-bordered {
        border: 1px solid #dee2e6;
    }

    .table {
        margin-top: 20px;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
        padding: 8px;
    }

    .table-hover tbody tr:hover {
        background-color: #f5f5f5;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #f9f9f9;
    }

    .table-striped tbody tr:nth-of-type(even) {
        background-color: #ffffff;
    }

    .table-hover>tbody>tr:hover>td,
    .table-hover>tbody>tr:hover>th {
        background-color: #eaeaea;
    }

    .table-bordered thead th {
        background-color: #f5f5f5;
        border-bottom: 2px solid #ddd;
        text-align: center;
    }

    .table-bordered thead th:first-child,
    .table-bordered tbody td:first-child {
        border-left: none;
    }

    .table-bordered thead th:last-child,
    .table-bordered tbody td:last-child {
        border-right: none;
    }

    .table-bordered tbody tr:last-child td {
        border-bottom: none;
    }

    td {
        margin: 0 !important;
        padding: 0 !important;
    }

    table thead tr th {
        font-size: 12px;
        color: blue;
        padding: 3px !important;
    }

    @media print {
        .btn {
            display: none;
        }

    }
    </style>
</head>

<body>

    <?php 
        if (empty($lunch_data)) {
            echo "<p style='text-align: center; color: red'>Record not found</p>";
            exit;
        }

        $date = new DateTime($lunch_data[0]->end_date);
        $date->add(new DateInterval('P1M'));
        $newDate = $date->format('Y-m-d');
    ?>

    <div class="container">
        <a onclick="window.print()" class="btn btn-primary" style="float: right;margin-top: 26px;">Print</a>
        <?php if(isset($status)): ?>
        <div class="export-button">
            <form style="float: right;margin-top: 27px;margin-right: 5px;"
                action="<?php echo base_url();?>admin/Lunch/paymentreport" method="post">
                <input type="hidden" name="status" value="<?php echo $status; ?>"></input>
                <input type="hidden" name="first_date" value="<?php echo isset($first_date) ? $first_date : ''; ?>"></input>
                <input type="hidden" name="second_date" value="<?php echo isset($second_date) ? $second_date : ''; ?>"></input>
                <input type="hidden" name="sql" value="<?php echo isset($sql) ? $sql : ''; ?>"></input>
                <input type="hidden" name="excel" value="1"></input>
                <button type="submit" class="btn btn-primary" style="border: 0; cursor:pointer;" alt="XLS Export">XLS
                    Export</button>
            </form>
        </div>
        <?php endif; ?>


        <div style="font-size:20px; font-weight:bold; text-align:center;margin-top:10px">
            <?php echo xin_company_info(1)->company_name; ?></div>
        <div style="font-size:12px; font-weight:bold; text-align:center;height:0px;"></div>
        <div style="font-size:12px; line-height:15px; font-weight:bold; text-align:center;">
            <?php echo xin_company_info(1)->address_1 ." ". xin_company_info(1)->address_2; ?></div>

        <div style="font-size:13px; line-height:15px; text-align:center;">Monthly Lunch Payment Report
            of <?php 
                $convertedDate1 = (!empty($lunch_data) && isset($lunch_data[0]->end_date)) ? date('d-m-Y', strtotime($lunch_data[0]->end_date)) : '';
                $convertedDate2 = (!empty($lunch_data) && isset($lunch_data[0]->next_date)) ? date('d-m-Y', strtotime($lunch_data[0]->next_date)) : ''; 
            ?>
            <?= $convertedDate1; ?> to <?= $convertedDate2; ?>
        </div>
    </div>
    <div class="table-responsive" style="margin-top: 0px; padding:10px;">
        <table class="table table-bordered table-hover table-striped">
            <thead style="text-align: center;">
                <tr>
                    <th style="color: blue;">SL</th>
                    <th style="color: blue;">Name</th>
                    <th style="color: blue;">Current Meal</th>
                    <th style="color: blue;">Stock Amount</th>
                    <th style="color: blue;">Stock Days</th>
                    <th style="color: blue;">Collection Days</th>
                    <th style="color: blue;">Collection Amount</th>
                    <th style="color: blue;">Status</th>
                </tr>
            </thead>
            <tbody style="text-align: center;">
                <?php  
                $total_probable_meal = 0;
                $total_stock_amount = 0;
                $total_stock_days = 0;
                $total_coll_days = 0;
                $total_amount = 0;
                if (!empty($lunch_data)):
                    foreach ($lunch_data as $key=>$employee): 
                        $advance_date = date('Y-m-d', strtotime($employee->end_date . ' +1 day'));
                        $advance_package = lunch_package($advance_date);
                        if (empty($advance_package) || empty($advance_package->stuf_give_tk)) {
                            $advance_package = lunch_package($employee->next_date);
                        }
                        $advance_rate = (!empty($advance_package) && !empty($advance_package->stuf_give_tk)) ? (float)$advance_package->stuf_give_tk : 50;

                        $stock_amount = (float)$employee->prev_amount;
                        $stock_days = ($advance_rate > 0) ? ($stock_amount / $advance_rate) : 0;
                        $coll_days = ($advance_rate > 0) ? ($employee->collection_amount / $advance_rate) : 0;

                        $total_probable_meal += $employee->probable_meal;
                        $total_stock_amount += $stock_amount;
                        $total_stock_days += $stock_days;
                        $total_coll_days += $coll_days;
                        $total_amount += $employee->collection_amount;
                ?>

                <tr>
                    <td style="text-align:center"><?php echo $key+1 ?></td>
                    <td><?php echo $employee->first_name;?> <?php echo $employee->last_name; ?></td>
                    <td style="text-align:center"><?php echo $employee->probable_meal;?></td>
                    <td style="text-align:center"><?php echo number_format($stock_amount, 2);?></td>
                    <td style="text-align:center"><?php echo number_format($stock_days, 2);?></td>
                    <td style="text-align:center"><?php echo number_format($coll_days, 2);?></td>
                    <td style="text-align:center"><?php echo number_format($employee->collection_amount, 2);?></td>
                    <td style="color: <?php echo $employee->status == 1 ? 'blue' : 'red'; ?>; text-align:center">
                        <?php echo $employee->status == 1 ? 'Paid' : 'Unpaid'; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align:center; color: red;">No Records Found</td>
                </tr>
                <?php endif; ?>
            </tbody>
            <tfoot style="text-align: center;font-weight: bold;">
                <tr>
                    <td style="text-align: center; margin-right: 5px;" colspan="2">Total</td>
                    <td colspan="1"><?= number_format($total_probable_meal) ?></td>
                    <td colspan="1"><?= number_format($total_stock_amount, 2) ?></td>
                    <td colspan="1"><?= number_format($total_stock_days, 2) ?></td>
                    <td colspan="1"><?= number_format($total_coll_days, 2) ?></td>
                    <td colspan="1"><?= number_format($total_amount, 2) ?></td>
                    <td colspan="1"></td>
                </tr>
            </tfoot>
        </table>
    </div>


    <!-- Include Bootstrap JS -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>

</html>