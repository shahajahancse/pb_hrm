<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill Requisition Table</title>
    <style>
        table{
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
            text-align: left;
        }

        th, td {
            padding: 8px;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <?php $this->load->view('admin/head_bangla')?>
    <span style="justify-content: center;display: flex;">Bill Requisition Report <?= $first_date?> to <?= $second_date?></span>
    <br>
    <table>
        <thead>
            <tr>
                <th class="text-center">No.</th>
                <th class="text-center">Date</th>
                <th class="text-center">Name</th>
                <th class="text-center">Bill Type</th>
                <th class="text-center">Number</th>
                <th class="text-center">Amount</th>
                <th class="text-center">Minutes</th>
                <th class="text-center">Packages</th>
                <th class="text-center">App. Amount</th>
                <th class="text-center">Status</th>
                <th class="text-center">Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php $total = $minutes = $packages = $grand_total = 0; ?>
            <?php foreach($mobiles as $key => $rows) { ?>
                <tr>
                    <td  class="text-center"><?php echo ($key+1)."."; ?></td>
                    <td  class="text-center"><?php echo date('d M Y',strtotime($rows->created_at)); ?></td>
                    <td  class="text-center"><?php echo $rows->first_name." ".$rows->last_name; ?></td>
                    <td  class="text-center"><?php echo $rows->purpose?></td>
                    <td  class="text-center"><?php echo '0'.$rows->mobile_no?></td>
                    <td  class="text-center"><?php echo $rows->amount; ?></td>
                    <td  class="text-center"><?php echo $rows->minutes; ?></td>
                    <td  class="text-center"><?php echo $rows->packages; ?></td>
                    <td  class="text-center"><?php echo $rows->approved_amount; ?></td>
                    <?php
                        $total = $total + $rows->amount;
                        $minutes = $minutes + $rows->minutes;
                        $packages = $packages + $rows->packages;
                        $grand_total = $grand_total + $rows->approved_amount;
                    ?>
                    <td  class="text-center">
                        <?php if ($rows->status == 1) {
                            $status = "<span class='using' style='color:#c3b901'> <i class='fa fa-dot-circle-o'></i> Pending</span>";
                        } elseif ($rows->status == 2) {
                            $status = "<span class='using' style='color:green'> <i class='fa fa-dot-circle-o'></i> Approved</span>";
                        } elseif ($rows->status == 3) {
                            $status = "<span class='using' style='color:red'> <i class='fa fa-dot-circle-o'></i>Rejected</span>";
                        } elseif ($rows->status == 4) {
                            $status = "<span class='using' style='color:#19ae1c'> <i class='fa fa-dot-circle-o'></i>Paid</span>";
                        } else {
                            $status = "<span class='using' style='color:#c3b901'> <i class='fa fa-dot-circle-o'></i> First Approve</span>";
                        } ?>
                        <?php echo $status; ?>
                    </td>
                    <td  class="text-center"><?php echo $rows->remarks; ?></td>
                </tr>
            <?php } ?>
            <tr>
                <td  class="text-center">-</td>
                <td  class="text-center">-</td>
                <td  class="text-center">-</td>
                <td  class="text-center">-</td>
                <td  class="text-center">Total</td>
                <td  class="text-center"><?php echo $total; ?></td>
                <td  class="text-center"><?php echo $minutes; ?></td>
                <td  class="text-center"><?php echo $packages; ?></td>
                <td  class="text-center"><?php echo $grand_total; ?></td>
                <td  class="text-center">-</td>
                <td  class="text-center">-</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
