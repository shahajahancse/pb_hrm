<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Vendor Snack Meal Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #333;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ccc;
            margin-top: 15px;
        }
        th, td {
            padding: 6px 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        tfoot { font-weight: bold; background: #fafafa; }
        .btn {
            float: right;
            background: #0177bc;
            padding: 6px 14px;
            cursor: pointer;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        @media print {
            .btn { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <button class="btn" onclick="window.print()">Print</button>
    <?php $this->load->view('admin/head_bangla'); ?>
    <div style="font-size:14px; font-weight: bold; text-align:center; margin-top: 10px;">
        Vendor Snack Report of <?= date('d-m-Y', strtotime($from_date)) ?> to <?= date('d-m-Y', strtotime($to_date)) ?>
    </div>

    <?php
        $vendor_map = [];
        if (!empty($vendors)) {
            foreach ($vendors as $v) {
                $vendor_map[$v->id] = $v->name;
            }
        }
        $v1_name = isset($vendors[0]) ? $vendors[0]->name : 'Vendor 1';
        $v2_name = isset($vendors[1]) ? $vendors[1]->name : 'Vendor 2';
    ?>

    <table>
        <thead>
            <tr>
                <th class="center" style="width: 40px;">SL</th>
                <th class="center">Date</th>
                <th class="center">Day</th>
                <th class="center">Snack Name</th>
                <th class="center"><?= $v1_name ?> (Qty)</th>
                <th class="center"><?= $v2_name ?> (Qty)</th>
                <th class="center">Total Snack</th>
                <th class="right">Rate (TK)</th>
                <th class="right">Total Amount (TK)</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $tot_v1 = 0;
            $tot_v2 = 0;
            $total_qty = 0;
            $total_amount = 0;
            if (!empty($meals)):
                foreach ($meals as $key => $row):
                    $v1_q = isset($row->vendor_one_qty) ? $row->vendor_one_qty : $row->qty;
                    $v2_q = isset($row->vendor_two_qty) ? $row->vendor_two_qty : 0;
                    $tot_v1 += $v1_q;
                    $tot_v2 += $v2_q;
                    $total_qty += $row->qty;
                    $total_amount += $row->total_amt;
            ?>
            <tr>
                <td class="center"><?= $key + 1 ?></td>
                <td class="center"><?= date('d-m-Y', strtotime($row->date)) ?></td>
                <td class="center"><?= date('l', strtotime($row->date)) ?></td>
                <td class="center"><?= !empty($row->snack_name) ? htmlspecialchars($row->snack_name) : '-' ?></td>
                <td class="center"><?= $v1_q ?></td>
                <td class="center"><?= $v2_q ?></td>
                <td class="center" style="font-weight: bold; color: #0177bc;"><?= $row->qty ?></td>
                <td class="right"><?= number_format($row->rate, 2) ?></td>
                <td class="right" style="font-weight: bold; color: #16a34a;"><?= number_format($row->total_amt, 2) ?></td>
                <td><?= htmlspecialchars($row->remarks) ?></td>
            </tr>
            <?php endforeach; else: ?>
            <tr>
                <td colspan="10" class="center" style="color: red; padding: 15px;">No records found for selected period.</td>
            </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="center">Total</td>
                <td class="center"><?= $tot_v1 ?></td>
                <td class="center"><?= $tot_v2 ?></td>
                <td class="center"><?= $total_qty ?></td>
                <td class="right">-</td>
                <td class="right"><?= number_format($total_amount, 2) ?></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
