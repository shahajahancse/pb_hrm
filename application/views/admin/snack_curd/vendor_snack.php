<?php
$session = $this->session->userdata('username');
$user_info_auth = isset($user_info_auth) ? $user_info_auth : $this->Xin_model->read_user_info($session['user_id']);
$role_id_auth = isset($user_info_auth[0]->user_role_id) ? (int)$user_info_auth[0]->user_role_id : (isset($session['role_id']) ? (int)$session['role_id'] : 0);
$is_admin = isset($is_admin) ? $is_admin : ($role_id_auth == 1);
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
<style>
    #ve1, #dw1, #ve2, #dw2 {
        display: none;
    }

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

    .btn {
        padding: 5px;
        font-weight: bold;
    }

    .panels.open {
        max-height: 1000px;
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

    th {
        text-align: left;
    }
    td {
        text-align: left;
    }

    p {
        margin: 0 0 0px;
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
        min-width: 100px !important;
    }

    .btn {
        padding: 3px !important;
    }

    .serchbox {
        padding: 18px;
        display: flex;
        flex-direction: row;
        margin-bottom: 13px;
        gap: 62px;
        border-radius: 6px;
        box-shadow: 0px 0px 5px 4px #e5e5e5;
    }

    .inputb {
        height: 34px;
        padding: 8px;
        width: 100%;
        border-radius: 6px;
        border: 0;
        box-shadow: inset 4px 2px 20px 3px #dcdcdc;
    }
</style>

<?php
    $vendors = isset($vendors) && !empty($vendors) ? $vendors : $this->db->get('lunch_vendor_list')->result();
?>

<!-- Last Payment Summary -->
<div class="addbox" style="margin-bottom: 11px; min-height: 138px; font-size: 14px; width: 380px; padding: 12px 16px;">
    <?php
        if (!$pass_data) {
            $pass_data = (object)[
                'to_date' => 'Not Calculated',
                'previous_due' => 0,
                'total_qty' => 0,
                'net_payment' => 0,
                'paid_amount' => 0,
                'due' => 0
            ];
        }
        $last_paid_to_date = (!empty($pass_data) && $pass_data->to_date != 'Not Calculated') ? $pass_data->to_date : null;
        $min_entry_date = $last_paid_to_date ? date('Y-m-d', strtotime($last_paid_to_date . ' +1 day')) : null;
        $default_entry_date = date('Y-m-d');
        if ($min_entry_date && $default_entry_date < $min_entry_date) {
            $default_entry_date = $min_entry_date;
        }
    ?>
    <p style="font-size: 15px; font-weight: bold; color: #0177bc; margin-bottom: 8px; border-bottom: 1px solid #e0e0e0; padding-bottom: 4px;">
        <i class="fa fa-info-circle"></i> Last Payment Summary
    </p>
    <table style="width: 100%; font-size: 14px;">
        <tr>
            <td style="padding: 3px 0; color: #555; font-weight: 600;">Date:</td>
            <td style="padding: 3px 0; text-align: right; font-weight: bold;"><?= $pass_data->to_date ?></td>
        </tr>
        <tr>
            <td style="padding: 3px 0; color: #555; font-weight: 600;">Previous Due (Amount):</td>
            <td style="padding: 3px 0; text-align: right; font-weight: bold;"><?= is_numeric($pass_data->previous_due) ? number_format($pass_data->previous_due, 2) : $pass_data->previous_due ?></td>
        </tr>
        <tr>
            <td style="padding: 3px 0; color: #555; font-weight: 600;">Total Snack (Qty):</td>
            <td style="padding: 3px 0; text-align: right; font-weight: bold;"><?= isset($pass_data->total_qty) ? $pass_data->total_qty : (isset($pass_data->total_meal) ? $pass_data->total_meal : 0) ?></td>
        </tr>
        <tr>
            <td style="padding: 3px 0; color: #555; font-weight: 600;">Net Payable (Amount):</td>
            <td style="padding: 3px 0; text-align: right; font-weight: bold;"><?= is_numeric($pass_data->net_payment) ? number_format($pass_data->net_payment, 2) : $pass_data->net_payment ?></td>
        </tr>
        <tr>
            <td style="padding: 3px 0; color: #555; font-weight: 600;">Paid Amount:</td>
            <td style="padding: 3px 0; text-align: right; font-weight: bold; color: #28a745;"><?= is_numeric($pass_data->paid_amount) ? number_format($pass_data->paid_amount, 2) : $pass_data->paid_amount ?></td>
        </tr>
        <tr>
            <td style="padding: 3px 0; color: #555; font-weight: 600;">Due Amount:</td>
            <td style="padding: 3px 0; text-align: right; font-weight: bold; color: #dc3545;"><?= is_numeric($pass_data->due) ? number_format($pass_data->due, 2) : $pass_data->due ?></td>
        </tr>
    </table>
</div>

<div class="addbox">
    <p class="p" style="font-size: 25px; font-weight: bold; float: left;">Vendor Snack List</p>
    <a class="btn btn-primary accordion" style="float: right; font-weight: bold;" onclick="togglePaymentBox()">Add Snack</a>
</div>

<div class="panels payment_box" id="paymentBox">
    <section class="section_box">
        <div class="col-md-12">
            <input type="hidden" id="entry_id" value="">
            
            <!-- Row 1: Common Info -->
            <div class="row">
                <div class="form-group col-md-3">
                    <p class="levels">Date <span class="text-danger">*</span> <span id="entry_day_name" class="badge" style="background:#0288d1; font-size:11px;"><?= date('l', strtotime($default_entry_date)) ?></span></p>
                    <input type="date" class="form-control" id="entry_date" onchange="fetch_rate_for_date()" style="border-radius: 6px;" value="<?= $default_entry_date ?>" <?= $min_entry_date ? 'min="' . $min_entry_date . '"' : '' ?>>
                </div>
                <div class="form-group col-md-3">
                    <p class="levels">Snack Name <span class="text-danger">*</span></p>
                    <input type="text" maxlength="127" class="form-control" id="entry_snack_name" name="snack_name" placeholder="e.g. Singara / Somosa / Cake" style="border-radius: 6px;" value="<?= htmlspecialchars(!empty($default_snack_name) ? $default_snack_name : '') ?>" required>
                </div>
                <div class="form-group col-md-2">
                    <p class="levels">Rate (TK) <span class="text-danger">*</span></p>
                    <input type="number" step="0.01" min="0" class="form-control" id="entry_rate" onkeyup="recalc_amount()" onchange="recalc_amount()" style="border-radius: 6px;<?= empty($is_admin) ? 'background-color: #eee; cursor: not-allowed;' : '' ?>" value="<?= (isset($default_rate) && (float)$default_rate > 0) ? $default_rate : '15' ?>" <?= empty($is_admin) ? 'readonly title="Only Admin can edit rate"' : '' ?> required>
                </div>
                <div class="form-group col-md-2">
                    <p class="levels">Total Snack Qty</p>
                    <input class="form-control" id="total_snack_qty" style="border-radius: 6px; font-weight: bold;" value="0" disabled>
                </div>
                <div class="form-group col-md-2">
                    <p class="levels">Total Amount (TK)</p>
                    <input class="form-control" id="total_snack_amt" style="border-radius: 6px; font-weight: bold; color: #16a34a;" value="0.00" disabled>
                </div>
            </div>

            <!-- Row 2: Vendor One (Like Lunch) -->
            <div class="row">
                <div class="form-group col-md-4">
                    <p class="levels">Select Vendor One <span class="text-danger req-v1" style="display:none;">*</span></p>
                    <select name="vendor_one" id="vendor_one" class="form-control" style="border-radius: 6px;">
                        <option value="">Select One</option>
                        <?php foreach ($vendors as $key => $vendor): ?>
                            <option value="<?= $vendor->id ?>" <?= ($vendor->id == 1 || $vendor->name == 'Default Vendor' || $key === 0) ? 'selected' : '' ?>> <?= $vendor->name ?> </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <p class="levels">Vendor One Qty</p>
                    <input type="number" min="0" class="form-control" id="vendor_one_qty" style="border-radius: 6px;" onkeyup="recalc_amount()" onchange="recalc_amount()" value="0">
                </div>
                <div class="form-group col-md-2">
                    <p class="levels">Vendor One Amount</p>
                    <input class="form-control" id="vendor_one_amt" style="border-radius: 6px;" value="0.00" disabled>
                </div>
                <div class="col-md-4">
                    <input type="hidden" id="prefile1" value="">
                    <p class="levels" style="float: left; margin-right: 5px;">Upload Slip 1 <span class="text-danger req-f1" style="display:none;">* <small style="font-size:11px; font-weight:normal;">(Required)</small></span></p>
                    <a href="" id="ve1" class="pre" target="_blank" style="margin-right: 6px;">View</a>
                    <a href="" id="dw1" class="pre" download>Download</a>
                    <input type="file" id="file1" class="form-control" accept=".pdf, image/*" style="border-radius: 6px;">
                </div>
            </div>

            <!-- Row 3: Vendor Two (Like Lunch) -->
            <div class="row">
                <div class="form-group col-md-4">
                    <p class="levels">Select Vendor Two <span class="text-danger req-v2" style="display:none;">*</span></p>
                    <select name="vendor_two" id="vendor_two" class="form-control" style="border-radius: 6px;">
                        <option value="">Select One</option>
                        <?php foreach ($vendors as $key => $vendor): ?>
                            <option value="<?= $vendor->id ?>" <?= ($vendor->id == 2 || $key === 1) ? 'selected' : '' ?>> <?= $vendor->name ?> </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <p class="levels">Vendor Two Qty</p>
                    <input type="number" min="0" class="form-control" id="vendor_two_qty" style="border-radius: 6px;" onkeyup="recalc_amount()" onchange="recalc_amount()" value="0">
                </div>
                <div class="form-group col-md-2">
                    <p class="levels">Vendor Two Amount</p>
                    <input class="form-control" id="vendor_two_amt" style="border-radius: 6px;" value="0.00" disabled>
                </div>
                <div class="col-md-4">
                    <input type="hidden" id="prefile2" value="">
                    <p class="levels" style="float: left; margin-right: 5px;">Upload Slip 2 <span class="text-danger req-f2" style="display:none;">* <small style="font-size:11px; font-weight:normal;">(Required)</small></span></p>
                    <a href="" id="ve2" class="pre" target="_blank" style="margin-right: 6px;">View</a>
                    <a href="" id="dw2" class="pre" download>Download</a>
                    <input type="file" id="file2" class="form-control" accept=".pdf, image/*" style="border-radius: 6px;">
                </div>
            </div>

            <!-- Row 4: Remarks -->
            <div class="row">
                <div class="form-group col-md-12">
                    <p class="levels">Remarks <span class="text-danger">*</span></p>
                    <textarea class="form-control" id="entry_remarks" style="width: 100%; border-radius: 6px; height: 42px;" placeholder="Enter remarks..."></textarea>
                </div>
            </div>

            <div class="row" style="margin-top: 10px;">
                <div class="col-md-12">
                    <button type="button" id="submit_btn" onclick="submitVendorSnackMeal()" class="btn btn-primary" style="float: right; padding: 6px 18px !important;">
                        <i class="fa fa-check"></i> Submit
                    </button>
                    <button type="button" onclick="togglePaymentBox()" class="btn btn-default" style="float: right; margin-right: 8px; padding: 6px 15px !important;">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="list_box">
    <div class="col-md-12 serchbox">
        <div>
            <label for="from_date">First Date</label>
            <input class="inputb" onchange="calsnack()" type="date" id="from_date"
                max="<?php echo date('Y-m-d'); ?>" value="<?= ($pass_data->to_date != 'Not Calculated') ? $pass_data->to_date : date('Y-m-01') ?>">
        </div>
        <div>
            <label for="to_date">Last Date</label>
            <input class="inputb" type="date" onchange="calsnack()" id="to_date"
                max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>">
        </div>
        <div>
            <label for="total_meals">Total Snack Qty</label>
            <input class="inputb" type="text" id="total_meals" disabled>
        </div>
        <div>
            <label for="total_amounts">Total Amount</label>
            <input class="inputb" type="text" id="total_amounts" disabled>
        </div>
        <div>
            <label style="visibility: hidden;">.</label>
            <a class="btn btn-primary" onclick="print_vendor_snack()" style="padding: 6px 15px !important; display: block;">Print</a>
        </div>
    </div>
    <div id="tablebody">
        <!-- Rendered via AJAX -->
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.js"></script>
<script>
    function togglePaymentBox() {
        var paymentBox = document.getElementById('paymentBox');
        paymentBox.classList.toggle('open');

        if ($('#entry_id').val() === '') {
            var defaultDate = '<?= $default_entry_date ?>';
            $('#entry_date').val(defaultDate);
            $('#entry_snack_name').val('<?= htmlspecialchars(!empty($default_snack_name) ? $default_snack_name : '') ?>');

            $('#vendor_one').val('<?= isset($vendors[0]->id) ? $vendors[0]->id : 1 ?>');
            $('#vendor_one_qty').val(0);
            $('#vendor_one_amt').val('0.00');

            $('#vendor_two').val('<?= isset($vendors[1]->id) ? $vendors[1]->id : 2 ?>');
            $('#vendor_two_qty').val(0);
            $('#vendor_two_amt').val('0.00');

            $('#total_snack_qty').val(0);
            $('#total_snack_amt').val('0.00');
            $('#entry_remarks').val('');

            $('#prefile1').val('');
            $('#file1').val('');
            $('#prefile2').val('');
            $('#file2').val('');

            $('#ve1').css({ 'display': 'none' });
            $('#dw1').css({ 'display': 'none' });
            $('#ve2').css({ 'display': 'none' });
            $('#dw2').css({ 'display': 'none' });

            fetch_rate_for_date();
        }
    }

    function recalc_amount() {
        var rate = parseFloat($('#entry_rate').val()) || 0;
        var v1_qty = parseInt($('#vendor_one_qty').val()) || 0;
        var v2_qty = parseInt($('#vendor_two_qty').val()) || 0;

        var v1_amt = v1_qty * rate;
        var v2_amt = v2_qty * rate;
        var total_qty = v1_qty + v2_qty;
        var total_amt = v1_amt + v2_amt;

        $('#vendor_one_amt').val(v1_amt.toFixed(2));
        $('#vendor_two_amt').val(v2_amt.toFixed(2));
        $('#total_snack_qty').val(total_qty);
        $('#total_snack_amt').val(total_amt.toFixed(2));

        // Dynamic requirement indicators when qty > 0
        if (v1_qty > 0) {
            $('.req-v1').show();
            $('.req-f1').show();
        } else {
            $('.req-v1').hide();
            $('.req-f1').hide();
        }

        if (v2_qty > 0) {
            $('.req-v2').show();
            $('.req-f2').show();
        } else {
            $('.req-v2').hide();
            $('.req-f2').hide();
        }
    }

    $(document).ready(function() {
        $('#file1, #file2').on('change', function() {
            recalc_amount();
        });
        recalc_amount();
    });

    function fetch_rate_for_date() {
        var date = $('#entry_date').val();
        if (!date) return;

        var last_to_date = '<?= $last_paid_to_date ? $last_paid_to_date : "" ?>';
        var min_date = '<?= $min_entry_date ? $min_entry_date : "" ?>';
        if (last_to_date && date <= last_to_date) {
            Swal.fire({
                icon: 'warning',
                title: 'Date Locked',
                text: 'Payment has already been finalized up to ' + last_to_date + '. You cannot enter data for this date or earlier!'
            });
            $('#entry_date').val(min_date || '<?= $default_entry_date ?>');
            date = min_date || '<?= $default_entry_date ?>';
        }

        $.ajax({
            url: '<?= site_url("admin/snack_curd/get_snack_rate_by_date") ?>',
            type: 'POST',
            data: { date: date },
            dataType: 'json',
            success: function(res) {
                if (res && res.rate !== undefined) {
                    $('#entry_rate').val(parseFloat(res.rate) || 15);
                    if (res.day_name) {
                        $('#entry_day_name').text(res.day_name);
                    }
                    if (res.snack_name !== undefined) {
                        $('#entry_snack_name').val(res.snack_name || '');
                    }
                    recalc_amount();
                }
            }
        });
    }

    function submitVendorSnackMeal() {
        var id             = ($('#entry_id').val() || '').trim();
        var date           = ($('#entry_date').val() || '').trim();
        var snack_name     = ($('#entry_snack_name').val() || '').trim();
        var rate           = ($('#entry_rate').val() || '').trim();

        var vendor_one     = ($('#vendor_one').val() || '').trim();
        var vendor_one_qty = ($('#vendor_one_qty').val() || '').trim();
        var vendor_one_amt = ($('#vendor_one_amt').val() || '').trim();
        var prefile1       = ($('#prefile1').val() || '').trim();
        var filess1        = ($('#file1').val() || '').trim();

        var vendor_two     = ($('#vendor_two').val() || '').trim();
        var vendor_two_qty = ($('#vendor_two_qty').val() || '').trim();
        var vendor_two_amt = ($('#vendor_two_amt').val() || '').trim();
        var prefile2       = ($('#prefile2').val() || '').trim();
        var filess2        = ($('#file2').val() || '').trim();

        var total_qty      = ($('#total_snack_qty').val() || '').trim();
        var total_amt      = ($('#total_snack_amt').val() || '').trim();
        var remarks        = ($('#entry_remarks').val() || '').trim();

        // General validation
        if (date === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please enter date </span>'
            }).then(function () {
                $('#entry_date').focus();
            });
            return false;
        }

        if (snack_name === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please enter snack name </span>'
            }).then(function () {
                $('#entry_snack_name').focus();
            });
            return false;
        }

        if (rate === "" || parseFloat(rate) <= 0 || isNaN(parseFloat(rate))) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please enter valid snack rate </span>'
            }).then(function () {
                $('#entry_rate').focus();
            });
            return false;
        }

        if (total_qty === "" || parseFloat(total_qty) < 0 || isNaN(parseFloat(total_qty))) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please enter snack quantity </span>'
            }).then(function () {
                if (parseFloat(vendor_one_qty || 0) === 0) {
                    $('#vendor_two_qty').focus();
                } else {
                    $('#vendor_one_qty').focus();
                }
            });
            return false;
        }

        // Vendor One: if qty > 0, vendor selection and file slip are required
        if (parseFloat(vendor_one_qty) > 0) {
            if (vendor_one === "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning',
                    html: '<span style="font-size:18px;"> Please select vendor one </span>'
                }).then(function () {
                    $('#vendor_one').focus();
                });
                return false;
            }

            if (filess1 === "" && prefile1 === "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning',
                    html: '<span style="font-size:18px;"> Please upload file for vendor one </span>'
                }).then(function () {
                    $('#file1').focus();
                });
                return false;
            }
        }

        // Vendor Two: if qty > 0, vendor selection and file slip are required
        if (parseFloat(vendor_two_qty) > 0) {
            if (vendor_two === "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning',
                    html: '<span style="font-size:18px;"> Please select vendor two </span>'
                }).then(function () {
                    $('#vendor_two').focus();
                });
                return false;
            }

            if (filess2 === "" && prefile2 === "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning',
                    html: '<span style="font-size:18px;"> Please upload file for vendor two </span>'
                }).then(function () {
                    $('#file2').focus();
                });
                return false;
            }
        }

        // Remarks required
        if (remarks === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please enter remarks </span>'
            }).then(function () {
                $('#entry_remarks').focus();
            });
            return false;
        }

        // Duplicate Vendor Check
        if (vendor_one !== "" && vendor_two !== "" && vendor_one === vendor_two && parseFloat(vendor_one_qty) > 0 && parseFloat(vendor_two_qty) > 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Vendor One and Vendor Two cannot be the same! </span>'
            }).then(function () {
                $('#vendor_two').focus();
            });
            return false;
        }

        // Payment settled check
        var last_to_date = '<?= $last_paid_to_date ? $last_paid_to_date : "" ?>';
        if (last_to_date && date <= last_to_date) {
            Swal.fire({
                icon: 'warning',
                title: 'Validation Error',
                html: '<span style="font-size:18px;"> Payment has already been finalized up to ' + last_to_date + '. You cannot save data for this date or earlier! </span>'
            });
            $('#entry_date').focus();
            return false;
        }

        $('#submit_btn').prop('disabled', true);

        // Pre-validate via AJAX before file upload (same as lunch vendor)
        $.ajax({
            url: '<?= site_url("admin/snack_curd/validate_vendor_snack_meal") ?>',
            type: 'POST',
            data: { id: id, vendor_id: id, date: date, snack_name: snack_name, rate: rate, total_qty: total_qty, total_meal: total_qty },
            dataType: 'json',
            success: function(valRes) {
                if (valRes.status === false) {
                    $('#submit_btn').prop('disabled', false);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        html: '<span style="font-size:18px;">' + valRes.message + '</span>'
                    });
                    return false;
                }

                // Proceed with FormData save
                var formData = new FormData();
                formData.append('id', id);
                formData.append('date', date);
                formData.append('snack_name', snack_name);
                formData.append('rate', rate);

                formData.append('vendor_one', vendor_one);
                formData.append('vendor_one_qty', vendor_one_qty);
                formData.append('vendor_one_amt', vendor_one_amt);
                formData.append('prefile1', prefile1);

                formData.append('vendor_two', vendor_two);
                formData.append('vendor_two_qty', vendor_two_qty);
                formData.append('vendor_two_amt', vendor_two_amt);
                formData.append('prefile2', prefile2);

                formData.append('total_qty', total_qty);
                formData.append('total_amt', total_amt);
                formData.append('remarks', remarks);

                if ($('#file1')[0].files.length > 0) {
                    formData.append('file1', $('#file1')[0].files[0]);
                }
                if ($('#file2')[0].files.length > 0) {
                    formData.append('file2', $('#file2')[0].files[0]);
                }

                $.ajax({
                    url: '<?= site_url("admin/snack_curd/save_vendor_snack_meal") ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(res) {
                        $('#submit_btn').prop('disabled', false);
                        if (res.status === true) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(function() {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: res.message
                            });
                        }
                    },
                    error: function() {
                        $('#submit_btn').prop('disabled', false);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to save data. Please try again.'
                        });
                    }
                });
            },
            error: function() {
                $('#submit_btn').prop('disabled', false);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Validation check failed. Please try again.'
                });
            }
        });
        return false;
    }

    function edit_vendor_snack(id) {
        $.ajax({
            url: '<?= site_url("admin/snack_curd/edit_vendor_snack_data") ?>',
            type: 'POST',
            data: { id: id },
            dataType: 'json',
            success: function(data) {
                if (data.is_settled) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Locked Record',
                        text: 'Payment has already been finalized up to ' + (data.settled_to_date || '') + '. Editing this record is not allowed.'
                    });
                    return false;
                }

                var paymentBox = document.getElementById('paymentBox');
                if (!paymentBox.classList.contains('open')) {
                    paymentBox.classList.add('open');
                }

                $('#entry_id').val(data.id);
                $('#entry_date').val(data.date);
                $('#entry_snack_name').val(data.snack_name || '');
                $('#entry_rate').val(parseFloat(data.rate) || 15);

                $('#vendor_one').val(data.vendor_one || 1);
                $('#vendor_one_qty').val(data.vendor_one_qty !== undefined ? data.vendor_one_qty : data.qty);
                $('#vendor_one_amt').val(data.vendor_one_amt !== undefined ? data.vendor_one_amt : data.total_amt);

                $('#vendor_two').val(data.vendor_two || 2);
                $('#vendor_two_qty').val(data.vendor_two_qty || 0);
                $('#vendor_two_amt').val(data.vendor_two_amt || '0.00');

                $('#total_snack_qty').val(data.qty);
                $('#total_snack_amt').val(data.total_amt);
                $('#entry_remarks').val(data.remarks);

                $('#prefile1').val(data.file);
                $('#prefile2').val(data.file2);

                if (data.file && data.file !== '') {
                    $('#ve1').attr('href', '<?= base_url() ?>' + data.file).css({
                        'display': 'inline-block',
                        'color': 'red',
                        'font-size': '15px',
                        'margin-right': '6px'
                    });
                    $('#dw1').attr('href', '<?= base_url() ?>' + data.file).css({
                        'display': 'inline-block',
                        'color': 'blue',
                        'font-size': '14px'
                    });
                } else {
                    $('#ve1').css({ 'display': 'none' });
                    $('#dw1').css({ 'display': 'none' });
                }

                if (data.file2 && data.file2 !== '') {
                    $('#ve2').attr('href', '<?= base_url() ?>' + data.file2).css({
                        'display': 'inline-block',
                        'color': 'red',
                        'font-size': '15px',
                        'margin-right': '6px'
                    });
                    $('#dw2').attr('href', '<?= base_url() ?>' + data.file2).css({
                        'display': 'inline-block',
                        'color': 'blue',
                        'font-size': '14px'
                    });
                } else {
                    $('#ve2').css({ 'display': 'none' });
                    $('#dw2').css({ 'display': 'none' });
                }

                recalc_amount();
            }
        });
    }

    function delete_vendor_snack(id) {
        Swal.fire({
            title: 'Delete Snack Record?',
            text: 'Are you sure you want to delete this record?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete!'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= site_url("admin/snack_curd/delete_vendor_snack_data") ?>',
                    type: 'POST',
                    data: { id: id },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === true) {
                            Swal.fire({ icon: 'success', title: 'Deleted', text: res.message, timer: 1500, showConfirmButton: false });
                            calsnack();
                        } else {
                            Swal.fire({ icon: 'error', title: 'Error', text: res.message });
                        }
                    }
                });
            }
        });
    }

    function calsnack() {
        document.getElementById('tablebody').innerHTML = '<div style="text-align:center; padding:20px;"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</div>';

        var first_date = $('#from_date').val();
        var second_date = $('#to_date').val();

        $.ajax({
            url: '<?= site_url("admin/snack_curd/get_vendor_snack_data_list") ?>',
            method: 'POST',
            data: {
                first_date: first_date,
                second_date: second_date
            },
            dataType: 'json',
            success: function(response) {
                document.getElementById('tablebody').innerHTML = response.table;
                document.getElementById('total_meals').value = response.total_qty;
                document.getElementById('total_amounts').value = parseFloat(response.total_amt).toFixed(2);
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
            }
        });
    }

    function print_vendor_snack() {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        $.ajax({
            url: '<?= site_url("admin/snack_curd/print_vendor_snack_data") ?>',
            type: 'POST',
            data: {
                from_date: from_date,
                to_date: to_date,
            },
            success: function(response) {
                var newWindow = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1000,height=800');
                newWindow.document.write(response);
            }
        });
    }

    $(document).ready(function() {
        calsnack();
    });
</script>
