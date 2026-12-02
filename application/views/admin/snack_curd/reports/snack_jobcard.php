<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Snack Card</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #333;
        }
        .jobcard-container {
            max-width: 850px;
            margin: 20px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            page-break-after: always;
        }
        .jobcard-container:last-child {
            page-break-after: avoid;
        }
        .btn-print {
            position: fixed;
            top: 20px;
            right: 25px;
            background-color: #0177bc;
            color: #fff;
            border: none;
            padding: 7px 20px;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            z-index: 999;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        .btn-print:hover {
            background-color: #015c91;
            color: #fff;
        }
        .emp-info-table td {
            padding: 3px 6px;
            font-size: 13px;
        }
        .emp-data-table th {
            background-color: #0177bc;
            color: #fff;
            text-align: center;
            font-size: 12px;
            padding: 6px;
        }
        .emp-data-table td {
            text-align: center;
            font-size: 12px;
            padding: 5px;
        }
        @media print {
            .btn-print { display: none !important; }
            body { background: #fff; font-size: 12px; }
            .jobcard-container {
                box-shadow: none;
                border: none;
                padding: 10px;
                margin: 0 auto;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <button class="btn-print" onclick="window.print()">Print Snack Card</button>

    <?php 
    $this->load->model('Snack_curd_model');

    if (empty($all_employees)):
    ?>
    <div class="jobcard-container text-center">
        <div class="alert alert-warning">Please select at least one employee to generate Snack Card.</div>
    </div>
    <?php 
    else:
        foreach ($all_employees as $key => $emp): 
            $emp_data = $this->Snack_curd_model->get_data_date_wise($first_date, $second_date, $emp->user_id);
            $details = !empty($emp_data['emp_data']) ? $emp_data['emp_data'] : array();

            $tot_qty = 0;
            $tot_cost = 0;
    ?>
    <div class="jobcard-container">
        <?php $this->load->view('admin/head_bangla'); ?>

        <div style="text-align: center; margin: 10px 0 15px 0;">
            <span style="font-size: 16px; font-weight: bold; color: #0177bc;">EMPLOYEE SNACK CARD</span><br>
            <span style="font-size: 13px; font-weight: bold; color: #475569;">
                Period: <?= date('d-m-Y', strtotime($first_date)) ?> to <?= date('d-m-Y', strtotime($second_date)) ?>
            </span>
        </div>

        <table class="emp-info-table" width="100%" style="margin-bottom: 12px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">
            <tr>
                <td width="15%"><strong>Emp ID:</strong></td>
                <td width="35%"><?= htmlspecialchars($emp->employee_id) ?></td>
                <td width="15%"><strong>Name:</strong></td>
                <td width="35%"><?= htmlspecialchars($emp->first_name . ' ' . $emp->last_name) ?></td>
            </tr>
            <tr>
                <td><strong>Department:</strong></td>
                <td><?= htmlspecialchars(!empty($emp->department_name) ? $emp->department_name : 'N/A') ?></td>
                <td><strong>Designation:</strong></td>
                <td><?= htmlspecialchars(!empty($emp->designation_name) ? $emp->designation_name : 'N/A') ?></td>
            </tr>
            <tr>
                <td><strong>DOJ:</strong></td>
                <td><?= !empty($emp->date_of_joining) ? date("d-M-Y", strtotime($emp->date_of_joining)) : 'N/A' ?></td>
                <td><strong>DOB:</strong></td>
                <td><?= !empty($emp->date_of_birth) ? date("d-M-Y", strtotime($emp->date_of_birth)) : 'N/A' ?></td>
            </tr>
        </table>

        <table class="table table-bordered table-sm table-striped emp-data-table">
            <thead>
                <tr>
                    <th width="45">SL</th>
                    <th width="100">Date</th>
                    <th width="110">Day</th>
                    <th width="100">Quantity (Pcs)</th>
                    <th width="100">Rate (TK)</th>
                    <th width="110">Total Cost (TK)</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (empty($details)): 
                ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-3">No snack records found for this period.</td>
                </tr>
                <?php 
                else:
                    $sl = 1;
                    foreach ($details as $d):
                        $qty = (int)$d->meal_amount;
                        $rate = !empty($d->rate) ? (float)$d->rate : 15.00;
                        $cost = $qty * $rate;
                        $tot_qty += $qty;
                        $tot_cost += $cost;
                ?>
                <tr>
                    <td><?= $sl++ ?></td>
                    <td><?= date('d-m-Y', strtotime($d->date)) ?></td>
                    <td><?= date('l', strtotime($d->date)) ?></td>
                    <td class="font-weight-bold <?= ($qty > 0) ? 'text-primary' : 'text-muted' ?>"><?= $qty ?></td>
                    <td><?= number_format($rate, 2) ?></td>
                    <td class="font-weight-bold"><?= number_format($cost, 2) ?></td>
                    <td><?= htmlspecialchars($d->comment) ?></td>
                </tr>
                <?php 
                    endforeach;
                endif; 
                ?>
            </tbody>
            <tfoot>
                <tr style="background: #f1f5f9; font-weight: bold;">
                    <td colspan="3" class="text-right">Total:</td>
                    <td class="text-center text-primary" style="font-size: 13px;"><?= $tot_qty ?> Pcs</td>
                    <td>-</td>
                    <td class="text-right text-success" style="font-size: 13px;">৳ <?= number_format($tot_cost, 2) ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <div style="margin-top: 50px; display: flex; justify-content: space-between; padding: 0 15px;">
            <div style="text-align: center; border-top: 1px solid #64748b; width: 140px; padding-top: 4px; font-size: 12px;">
                Employee Signature
            </div>
            <div style="text-align: center; border-top: 1px solid #64748b; width: 140px; padding-top: 4px; font-size: 12px;">
                Checked By
            </div>
            <div style="text-align: center; border-top: 1px solid #64748b; width: 140px; padding-top: 4px; font-size: 12px;">
                Authorized Signature
            </div>
        </div>
    </div>
    <?php 
        endforeach;
    endif; 
    ?>
</body>
</html>
