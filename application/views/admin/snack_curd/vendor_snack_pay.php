<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">

<style>
    .addbox {
        min-height: 49px;
        width: 100%;
        padding: 10px;
        border-radius: 5px;
        background: #fffcf9;
        box-shadow: 3px 8px 9px 3px rgb(0 0 0 / 10%);
        font-family: Arial, sans-serif;
        font-size: 18px;
        color: #333;
        line-height: 1.5;
    }

    .panels {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.6s ease-out;
    }

    .payment_box {
        opacity: 0;
        width: 100%;
        padding: 10px;
        border-radius: 5px;
        background: #fffcf9;
        box-shadow: 3px 8px 9px 3px rgb(0 0 0 / 10%);
        font-family: Arial, sans-serif;
        font-size: 18px;
        color: #333;
        transition: max-height 0.2s ease-out, opacity 0.2s ease-out;
    }

    .p {
        margin: 0 !important;
        padding: 0 !important;
    }

    .panels.open {
        max-height: 1200px;
        margin-top: 11px;
        margin-bottom: 13px;
        opacity: 1;
        transition: max-height .6s ease-out, opacity .6s ease-out;
    }

    .section_box {
        width: 100%;
        background: #fffcf9;
        height: fit-content;
        margin: 3px;
        padding: 13px;
        border-radius: 5px;
        box-shadow: inset 5px 3px 20px 7px rgb(0 0 0 / 10%);
        overflow: auto;
    }

    .section-heding {
        font-weight: bold;
        font-size: 19px;
    }

    .list_box {
        width: 100%;
        padding: 10px;
        border-radius: 5px;
        background: #fffcf9;
        box-shadow: 3px 8px 9px 3px rgb(0 0 0 / 10%);
        font-family: Arial, sans-serif;
        color: #333;
    }

    .levels {
        font-size: 13px;
        font-weight: bold;
    }

    .dropdown-item {
        overflow: hidden;
        padding: 4px;
        margin: 5px;
        height: 28px;
        text-align: center;
        border: 1px solid #0177bc;
        border-radius: 4px;
        background-color: #f8f9fa;
        color: #212529;
        transition: box-shadow 0.3s, color 0.3s;
    }

    .dropdown-item:hover {
        box-shadow: 0 0 5px #0177bc;
        color: #fff;
    }

    .dropdown-menu {
        margin-top: 28px;
        min-width: 180px !important;
    }
</style>

<?php
    $vendors = isset($vendors) && !empty($vendors) ? $vendors : $this->db->get('lunch_vendor_list')->result();
    $vendor_map = [];
    foreach ($vendors as $v) {
        $vendor_map[$v->id] = $v->name;
    }
    $v1_id = isset($vendors[0]->id) ? $vendors[0]->id : 1;
    $v2_id = isset($vendors[1]->id) ? $vendors[1]->id : 2;
    $v1_name = isset($vendor_map[$v1_id]) ? $vendor_map[$v1_id] : 'Vendor One';
    $v2_name = isset($vendor_map[$v2_id]) ? $vendor_map[$v2_id] : 'Vendor Two';
?>

<div class="addbox">
    <p class="p" style="font-size: 25px; font-weight: bold; float: left;">Vendor Snack Payment List</p>
    <a class="btn btn-primary accordion" style="float: right; font-weight: bold;" onclick="togglePaymentBox()">Make Payment</a>
</div>

<div class="panels payment_box" id="paymentBox">
    <section class="section_box">
        <!-- Row 1: Last Calculation Summary -->
        <div class="col-md-12">
            <p style="font-size: 15px; font-weight: bold; color: #0177bc; margin-bottom: 8px;">
                <i class="fa fa-info-circle"></i> Last Settlement Status
            </p>
            <div class="form-group col-md-3">
                <p class="levels">Last Calculation Date</p>
                <input type="text" class="form-control" style="border-radius: 6px;"
                    value="<?= isset($result->to_date) ? date('d-m-Y', strtotime($result->to_date)) : 'Not Calculated' ?>" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Total Snack Qty</p>
                <input type="text" class="form-control" style="border-radius: 6px;"
                    value="<?= isset($result->total_qty) ? $result->total_qty : '0' ?>" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Total Amount</p>
                <input type="text" class="form-control" style="border-radius: 6px;"
                    value="<?= isset($result->net_payment) ? number_format($result->net_payment, 2) : '0.00' ?>" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Pay Amount</p>
                <input type="text" class="form-control" style="border-radius: 6px; color: green; font-weight: bold;"
                    value="<?= isset($result->paid_amount) ? number_format($result->paid_amount, 2) : '0.00' ?>" disabled>
            </div>
            <div class="form-group col-md-3">
                <p class="levels">Previous Balance Due</p>
                <input type="text" class="form-control" id="pre_due" style="border-radius: 6px; color: red; font-weight: bold;"
                    value="<?= isset($result->due) ? (float)$result->due : 0 ?>" disabled>
            </div>
        </div>

        <div class="col-md-12"><hr style="margin: 8px 0;"></div>

        <!-- Row 2: Period Calculation -->
        <div class="col-md-12">
            <p style="font-size: 15px; font-weight: bold; color: #0177bc; margin-bottom: 8px;">
                <i class="fa fa-calculator"></i> Period Calculation
            </p>
            <?php
                $calc_from_date = isset($result->to_date) ? date('Y-m-d', strtotime($result->to_date . ' +1 day')) : (isset($first_snack_date) ? $first_snack_date : date('Y-m-01'));
                $default_to_date = date('Y-m-d');
                if ($default_to_date < $calc_from_date) {
                    $default_to_date = $calc_from_date;
                }
            ?>
            <div class="form-group col-md-3">
                <p class="levels">From Date</p>
                <input type="date" class="form-control" id="from_date" style="border-radius: 6px;"
                    value="<?= $calc_from_date ?>" disabled>
            </div>
            <div class="form-group col-md-3">
                <p class="levels">To Date <span class="text-danger">*</span></p>
                <input type="date" class="form-control" onchange="cal_snack_period()" id="to_date" style="border-radius: 6px;" value="<?= $default_to_date ?>" min="<?= $calc_from_date ?>">
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Total Snack Qty</p>
                <input type="text" class="form-control" id="total_meal" style="border-radius: 6px; font-weight: bold;" value="0" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Total Amount</p>
                <input type="text" class="form-control" id="total_amount" style="border-radius: 6px; font-weight: bold;" value="0" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Payable Amount</p>
                <input type="text" class="form-control" id="payable_amount" style="border-radius: 6px; font-weight: bold; color: #0177bc;" value="0" disabled>
            </div>
        </div>

        <!-- Row 3: Vendor One (Like Lunch) -->
        <div class="col-md-12">
            <div class="form-group col-md-2">
                <p class="levels">Vendor One</p>
                <select name="vendor_one" id="vendor_one" class="form-control" style="border-radius: 6px;" disabled>
                    <option value="<?= $v1_id ?>"><?= $v1_name ?></option>
                </select>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Previous Due</p>
                <input value="<?= isset($result->vendor_one_due) ? $result->vendor_one_due : '0' ?>" name="prev_due_one" id="prev_due_one" class="form-control" disabled style="border-radius: 6px;">
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Total Amount</p>
                <input type="hidden" name="vendor_one_meal" id="vendor_one_meal" value="0">
                <input value="<?= isset($result->vendor_one_due) ? $result->vendor_one_due : '0' ?>" name="total_amount_one" id="total_amount_one" class="form-control" disabled style="border-radius: 6px;">
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Payable Amount</p>
                <input value="<?= isset($result->vendor_one_due) ? $result->vendor_one_due : '0' ?>" name="payable_amount_one" id="payable_amount_one" class="form-control" disabled style="border-radius: 6px;">
            </div>
            <div class="form-group col-md-2">
                <p class="levels">One Pay Amount</p>
                <input oninput="cal_due()" name="pay_amount_one" id="pay_amount_one" type="number" step="0.01" min="0" class="form-control" style="border-radius: 6px; font-weight: bold;" placeholder="0.00">
            </div>
            <div class="form-group col-md-2">
                <p class="levels">One Due</p>
                <input value="<?= isset($result->vendor_one_due) ? $result->vendor_one_due : '0' ?>" name="due_one" id="due_one" class="form-control" disabled style="border-radius: 6px; color: red; font-weight: bold;">
            </div>
        </div>

        <!-- Row 4: Vendor Two (Like Lunch) -->
        <div class="col-md-12">
            <div class="form-group col-md-2">
                <p class="levels">Vendor Two</p>
                <select name="vendor_two" id="vendor_two" class="form-control" style="border-radius: 6px;" disabled>
                    <option value="<?= $v2_id ?>"><?= $v2_name ?></option>
                </select>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Previous Due</p>
                <input value="<?= isset($result->vendor_two_due) ? $result->vendor_two_due : '0' ?>" name="prev_due_two" id="prev_due_two" class="form-control" disabled style="border-radius: 6px;">
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Total Amount</p>
                <input type="hidden" name="vendor_two_meal" id="vendor_two_meal" value="0">
                <input value="<?= isset($result->vendor_two_due) ? $result->vendor_two_due : '0' ?>" name="total_amount_two" id="total_amount_two" class="form-control" disabled style="border-radius: 6px;">
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Payable Amount</p>
                <input value="<?= isset($result->vendor_two_due) ? $result->vendor_two_due : '0' ?>" name="payable_amount_two" id="payable_amount_two" class="form-control" disabled style="border-radius: 6px;">
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Two Pay Amount</p>
                <input oninput="cal_due()" name="pay_amount_two" id="pay_amount_two" type="number" step="0.01" min="0" class="form-control" style="border-radius: 6px; font-weight: bold;" placeholder="0.00">
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Two Due</p>
                <input value="<?= isset($result->vendor_two_due) ? $result->vendor_two_due : '0' ?>" name="due_two" id="due_two" class="form-control" disabled style="border-radius: 6px; color: red; font-weight: bold;">
            </div>
        </div>

        <!-- Row 5: Total Pay, Due & Remarks -->
        <div class="col-md-12" style="justify-content: right; display: inline-flex; align-items: flex-end;">
            <div class="form-group col-md-2">
                <p class="levels">Total Pay</p>
                <input type="number" class="form-control" id="pay_amount" style="border-radius: 6px; font-weight: bold; color: green;" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Total Due</p>
                <input type="number" class="form-control" id="due_amount" style="border-radius: 6px; font-weight: bold; color: red;" disabled>
            </div>
            <div class="form-group col-md-8">
                <p class="levels">Remarks</p>
                <textarea class="form-control" id="remarks" style="border-radius: 6px; height: 38px;" placeholder="Payment reference, receipt no..."></textarea>
            </div>
        </div>

        <input type="hidden" id="last_collection_id" name="last_collection_id" value="<?= isset($result->id) ? $result->id : '' ?>">

        <div class="col-md-12" style="margin-top: 10px;">
            <button type="button" onclick="submit_payment()" class="btn btn-primary" style="float: right; margin-right: 15px; font-weight: bold; padding: 6px 20px;">
                <i class="fa fa-calculator"></i> Calculate & Pay
            </button>
            <button type="button" onclick="pay_due()" class="btn btn-warning" style="float: right; margin-right: 10px; font-weight: bold; padding: 6px 18px; color: #fff;">
                <i class="fa fa-money"></i> Pay Due
            </button>
            <button type="button" onclick="togglePaymentBox()" class="btn btn-default" style="float: right; margin-right: 10px; padding: 6px 15px;">
                Cancel
            </button>
        </div>
    </section>
</div>

<!-- Payment List Table -->
<div class="list_box">
    <table class="table table-bordered table-striped table-hover" id="myPaymentTable" style="text-align: center;">
        <thead>
            <tr class="active">
                <th style="text-align: center;">SL</th>
                <th style="text-align: center;">Date</th>
                <th style="text-align: right;">P.Due</th>
                <th style="text-align: center;">From Date</th>
                <th style="text-align: center;">To Date</th>
                <th style="text-align: center;">Total Snack</th>
                <th style="text-align: right;">Pay Amount</th>
                <th style="text-align: right;">Net Payment</th>
                <th style="text-align: right;">Paid Amount</th>
                <th style="text-align: right;">Due</th>
                <th style="text-align: left;">Remarks</th>
                <th style="text-align: center;">Status</th>
                <th style="text-align: center; width: 120px;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($payment_data)): ?>
                <?php foreach ($payment_data as $key => $row): 
                    $v1_q = isset($row->vendor_one_qty) ? $row->vendor_one_qty : $row->total_qty;
                    $v2_q = isset($row->vendor_two_qty) ? $row->vendor_two_qty : 0;
                ?>
                <tr>
                    <td style="font-weight: bold;"><?php echo $key + 1 ?></td>
                    <td><?php echo date('d-m-Y', strtotime($row->date)); ?></td>
                    <td style="text-align: right;"><?php echo number_format($row->previous_due, 2); ?></td>
                    <td><?php echo date('d-m-Y', strtotime($row->from_date)); ?></td>
                    <td><?php echo date('d-m-Y', strtotime($row->to_date)); ?></td>
                    <td style="font-weight: bold; color: #0177bc; cursor: pointer;"
                        title="<?= htmlspecialchars($v1_name . ': ' . $v1_q . ' | ' . $v2_name . ': ' . $v2_q) ?>">
                        <?php echo $row->total_qty; ?>
                    </td>
                    <td style="text-align: right;"><?php echo number_format($row->pay_amount, 2); ?></td>
                    <td style="text-align: right; font-weight: bold;"><?php echo number_format($row->net_payment, 2); ?></td>
                    <td style="text-align: right; color: green; font-weight: bold;"><?php echo number_format($row->paid_amount, 2); ?></td>
                    <td style="text-align: right; color: red; font-weight: bold;"><?php echo number_format($row->due, 2); ?></td>
                    <td style="text-align: left;">
                        <?php if (!empty($row->remarks)): ?>
                            <span title="<?php echo htmlspecialchars($row->remarks); ?>">
                                <?php echo htmlspecialchars(implode(' ', array_slice(explode(' ', $row->remarks), 0, 5))); ?>
                            </span>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($row->due <= 0): ?>
                            <span class="label label-success">Paid</span>
                        <?php else: ?>
                            <span class="label label-danger">Due</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php
                            $row_has_v1 = (isset($row->vendor_one_amt) && $row->vendor_one_amt > 0) || 
                                          (isset($row->one_paid_amt) && $row->one_paid_amt > 0) || 
                                          (isset($row->vendor_one_due) && $row->vendor_one_due > 0) ||
                                          (!isset($row->vendor_two_amt) || ($row->vendor_two_amt == 0 && $row->two_paid_amt == 0));

                            $row_has_v2 = (isset($row->vendor_two_amt) && $row->vendor_two_amt > 0) || 
                                          (isset($row->two_paid_amt) && $row->two_paid_amt > 0) || 
                                          (isset($row->vendor_two_due) && $row->vendor_two_due > 0);
                        ?>
                        <div class="dropdown">
                            <button class="btn btn-primary btn-xs dropdown-toggle" type="button" id="payActionBtn<?= $row->id ?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 4px 10px; border-radius: 4px;">
                                Action <span class="caret"></span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right list-group" aria-labelledby="payActionBtn<?= $row->id ?>">
                                <?php if ($row_has_v1): ?>
                                    <a href="javascript:void(0)" class="dropdown-item list-group-item text-left" onclick="print_snack_voucher(<?= $row->id ?>, 1)">
                                        <i class="fa fa-print text-primary"></i> <?= htmlspecialchars($v1_name) ?> Invoice
                                    </a>
                                <?php endif; ?>
                                <?php if ($row_has_v2): ?>
                                    <a href="javascript:void(0)" class="dropdown-item list-group-item text-left" onclick="print_snack_voucher(<?= $row->id ?>, 2)">
                                        <i class="fa fa-print text-info"></i> <?= htmlspecialchars($v2_name) ?> Invoice
                                    </a>
                                <?php endif; ?>
                                <?php if ($row_has_v1 && $row_has_v2): ?>
                                    <a href="javascript:void(0)" class="dropdown-item list-group-item text-left" onclick="print_snack_voucher(<?= $row->id ?>, 'all')">
                                        <i class="fa fa-files-o text-success"></i> Both Invoices
                                    </a>
                                <?php endif; ?>
                                <a href="javascript:void(0)" class="dropdown-item list-group-item text-danger text-left" onclick="delete_snack_vendor_payment(<?= $row->id ?>)">
                                    <i class="fa fa-trash text-danger"></i> Delete
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="13" style="text-align: center; color: red; padding: 20px;">
                        <i class="fa fa-info-circle fa-2x"></i><br>No Vendor Snack Payment Records Found
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.js"></script>
<script>
    function togglePaymentBox() {
        var paymentBox = document.getElementById('paymentBox');
        paymentBox.classList.toggle('open');
        if (paymentBox.classList.contains('open')) {
            var first_date = $('#from_date').val();
            var second_date = $('#to_date').val();
            if (first_date && second_date && first_date <= second_date) {
                cal_snack_period();
            }
        }
    }

    function cal_snack_period() {
        var first_date = $('#from_date').val();
        var second_date = $('#to_date').val();
        if (!first_date || !second_date) {
            return false;
        }
        if (first_date > second_date) {
            Swal.fire({ icon: 'warning', title: 'Warning', text: 'To Date must be equal to or after From Date' });
            $('#to_date').val(first_date);
            return false;
        }

        $.ajax({
            url: '<?= site_url("admin/snack_curd/cal_snack_payment_data") ?>',
            type: 'POST',
            data: {
                from_date: first_date,
                to_date: second_date
            },
            dataType: 'json',
            success: function(data) {
                var total_amount = parseFloat(data.total_amt) || 0;
                var pre_due = parseFloat($('#pre_due').val()) || 0;
                var prev_due_one = parseFloat($('#prev_due_one').val()) || 0;
                var prev_due_two = parseFloat($('#prev_due_two').val()) || 0;

                var v1_amt = parseFloat(data.vendor_one_amt) || 0;
                var v2_amt = parseFloat(data.vendor_two_amt) || 0;

                var payable_amount = total_amount + pre_due;
                var payable_one = prev_due_one + v1_amt;
                var payable_two = prev_due_two + v2_amt;

                $('#total_meal').val(data.total_qty);
                $('#total_amount').val(total_amount.toFixed(2));
                $('#payable_amount').val(payable_amount.toFixed(2));

                $('#vendor_one_meal').val(data.vendor_one_qty);
                $('#total_amount_one').val(v1_amt.toFixed(2));
                $('#payable_amount_one').val(payable_one.toFixed(2));

                $('#vendor_two_meal').val(data.vendor_two_qty);
                $('#total_amount_two').val(v2_amt.toFixed(2));
                $('#payable_amount_two').val(payable_two.toFixed(2));

                $('#pay_amount_one').val('');
                $('#pay_amount_two').val('');
                $('#due_one').val(payable_one.toFixed(2));
                $('#due_two').val(payable_two.toFixed(2));

                $('#pay_amount').val('');
                $('#due_amount').val(payable_amount.toFixed(2));
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

    function cal_due() {
        var pay_one = parseFloat($('#pay_amount_one').val()) || 0;
        var pay_two = parseFloat($('#pay_amount_two').val()) || 0;

        var payable_one = parseFloat($('#payable_amount_one').val()) || 0;
        var payable_two = parseFloat($('#payable_amount_two').val()) || 0;

        var due_one = payable_one - pay_one;
        var due_two = payable_two - pay_two;

        $('#due_one').val(due_one.toFixed(2));
        $('#due_two').val(due_two.toFixed(2));

        var total_pay = pay_one + pay_two;
        var total_due = due_one + due_two;

        $('#pay_amount').val(total_pay.toFixed(2));
        $('#due_amount').val(total_due.toFixed(2));
    }

    function submit_payment() {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var total_qty = $('#total_meal').val();
        var pay_amount = $('#total_amount').val();
        var previous_due = $('#pre_due').val();
        var net_payment = $('#payable_amount').val();
        var paid_amount = $('#pay_amount').val();
        var due = $('#due_amount').val();
        var remarks = $('#remarks').val().trim();
        var last_collection_id = $('#last_collection_id').val();

        var vendor_one = $('#vendor_one').val() || 1;
        var vendor_one_qty = $('#vendor_one_meal').val() || 0;
        var vendor_one_amt = $('#total_amount_one').val() || 0;
        var one_net_pay = $('#payable_amount_one').val() || 0;
        var one_paid_amt = $('#pay_amount_one').val() || 0;
        var vendor_one_due = $('#due_one').val() || 0;

        var vendor_two = $('#vendor_two').val() || 2;
        var vendor_two_qty = $('#vendor_two_meal').val() || 0;
        var vendor_two_amt = $('#total_amount_two').val() || 0;
        var two_net_pay = $('#payable_amount_two').val() || 0;
        var two_paid_amt = $('#pay_amount_two').val() || 0;
        var vendor_two_due = $('#due_two').val() || 0;

        if (!from_date || !to_date) {
            Swal.fire({ icon: 'warning', title: 'Warning', text: 'Please select valid date range' });
            return false;
        }

        if (paid_amount === '' || parseFloat(paid_amount) < 0) {
            Swal.fire({ icon: 'warning', title: 'Warning', text: 'Please enter paid amount' });
            $('#pay_amount_one').focus();
            return false;
        }

        if (parseFloat(paid_amount) > parseFloat(net_payment)) {
            Swal.fire({ icon: 'warning', title: 'Warning', text: 'Paid amount cannot exceed total payable amount' });
            return false;
        }

        var postData = {
            from_date: from_date,
            to_date: to_date,
            total_qty: total_qty,
            pay_amount: pay_amount,
            previous_due: previous_due,
            net_payment: net_payment,
            paid_amount: paid_amount,
            due: due,
            remarks: remarks,
            last_collection_id: last_collection_id,

            vendor_one: vendor_one,
            vendor_one_qty: vendor_one_qty,
            vendor_one_amt: vendor_one_amt,
            one_net_pay: one_net_pay,
            one_paid_amt: one_paid_amt,
            vendor_one_due: vendor_one_due,

            vendor_two: vendor_two,
            vendor_two_qty: vendor_two_qty,
            vendor_two_amt: vendor_two_amt,
            two_net_pay: two_net_pay,
            two_paid_amt: two_paid_amt,
            vendor_two_due: vendor_two_due
        };

        $.ajax({
            url: '<?= site_url("admin/snack_curd/save_snack_vendor_payment") ?>',
            type: 'POST',
            data: postData,
            dataType: 'json',
            success: function(res) {
                if (res.status === true) {
                    Swal.fire({ icon: 'success', title: 'Success', text: res.message, timer: 1500, showConfirmButton: false }).then(function() {
                        location.reload();
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: res.message });
                }
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to save payment.' });
            }
        });
    }

    function pay_due() {
        var pre_due = $('#pre_due').val();
        var fromDate = $('#from_date').val();
        var toDate = $('#to_date').val();
        var dueAmount = $('#due_amount').val();
        var payAmount = $('#pay_amount').val();
        var remarks = $('#remarks').val().trim();
        var last_collection_id = $('#last_collection_id').val();

        var vendor_one = $('#vendor_one').val() || 1;
        var payable_amount_one = $('#payable_amount_one').val() || 0;
        var pay_amount_one = $('#pay_amount_one').val() || 0;
        var due_one = $('#due_one').val() || 0;

        var vendor_two = $('#vendor_two').val() || 2;
        var payable_amount_two = $('#payable_amount_two').val() || 0;
        var pay_amount_two = $('#pay_amount_two').val() || 0;
        var due_two = $('#due_two').val() || 0;

        if (payAmount === '' || parseFloat(payAmount) <= 0) {
            Swal.fire({ icon: 'warning', title: 'Warning', text: 'Please enter payment amount to settle due' });
            $('#pay_amount_one').focus();
            return false;
        }

        if (parseFloat(payAmount) > parseFloat(pre_due)) {
            Swal.fire({ icon: 'warning', title: 'Warning', text: 'Payment amount cannot exceed Previous Due (' + pre_due + ')' });
            return false;
        }

        var postData = {
            pre_due: pre_due,
            fromDate: fromDate,
            toDate: toDate,
            dueAmount: dueAmount,
            payAmount: payAmount,
            remarks: remarks,
            last_collection_id: last_collection_id,

            vendor_one: vendor_one,
            payable_amount_one: payable_amount_one,
            pay_amount_one: pay_amount_one,
            due_one: due_one,

            vendor_two: vendor_two,
            payable_amount_two: payable_amount_two,
            pay_amount_two: pay_amount_two,
            due_two: due_two
        };

        $.ajax({
            url: '<?= site_url("admin/snack_curd/make_snack_pay_due") ?>',
            type: 'POST',
            data: postData,
            dataType: 'json',
            success: function(res) {
                if (res.status === true) {
                    Swal.fire({ icon: 'success', title: 'Success', text: res.message, timer: 1500, showConfirmButton: false }).then(function() {
                        location.reload();
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: res.message });
                }
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to record due payment.' });
            }
        });
    }

    function print_snack_voucher(id, vendor) {
        var url = '<?= site_url("admin/snack_curd/print_snack_voucher/") ?>' + id;
        if (vendor !== undefined && vendor !== null) {
            url += '/' + vendor;
        }
        window.open(url, '_blank', 'menubar=1,resizable=1,scrollbars=1,width=900,height=850');
    }

    function delete_snack_vendor_payment(id) {
        Swal.fire({
            title: 'Delete Payment Record?',
            text: 'Are you sure you want to delete this payment record?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete!'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= site_url("admin/snack_curd/delete_snack_vendor_payment/") ?>' + id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === true) {
                            Swal.fire({ icon: 'success', title: 'Deleted', text: res.message, timer: 1500, showConfirmButton: false }).then(function() {
                                location.reload();
                            });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Error', text: res.message });
                        }
                    }
                });
            }
        });
    }

    $(document).ready(function() {
        // Calculation triggers when user opens "Make Payment" or changes "To Date"
    });
</script>
