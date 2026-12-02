<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"
    xmlns="http://www.w3.org/TR/REC-html40">

<body style="width:800px;">
    <?php
    	$filename = "Lunch_Report.xls";
    	header('Content-Type: application/vnd.ms-excel'); // Mime type
    	header('Content-Disposition: attachment;filename="'.$filename.'"'); // Tell the browser the file name
    	header('Cache-Control: max-age=0'); // No cache
    ?>



    <?php 
        if (empty($lunch_data)) {
            echo "<p style='text-align: center; color: red'>Record not found</p>";
            exit;
        }

        $date = new DateTime($lunch_data[0]->end_date);
        $date->add(new DateInterval('P1M'));
        $newDate = $date->format('Y-m-d');

    ?>

    <body>

        <div class="container">
            <div style="font-size:20px; font-weight:bold; text-align:center;margin-top:10px">
                <?php echo xin_company_info(1)->company_name; ?></div>
            <div style="font-size:12px; font-weight:bold; text-align:center;height:0px;"></div>
            <div style="font-size:12px; line-height:15px; font-weight:bold; text-align:center;">
                <?php echo xin_company_info(1)->address_1 ." ". xin_company_info(1)->address_2; ?></div>
            <div style="font-size:16px; line-height:15px;  text-align:center;">Monthly Lunch Payment
                Report of <?php 
                    $convertedDate1 = (!empty($lunch_data) && isset($lunch_data[0]->end_date)) ? date('d-m-Y', strtotime($lunch_data[0]->end_date)) : '';
                    $convertedDate2 = (!empty($lunch_data) && isset($lunch_data[0]->next_date)) ? date('d-m-Y', strtotime($lunch_data[0]->next_date)) : ''; 
                ?>
                <?= $convertedDate1; ?> to <?= $convertedDate2; ?> </div>
        </div>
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
    </body>




</body>

</html>