<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
<style>
    #ve {
        display: none;
    }

    #dw {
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
        float: right;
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
        /* width: 72px; */
        height: 28px;
        text-align: center;
        border: 1px solid #0177bc;
        border-radius: 4px;
        /* New style for dropdown-item */
        background-color: #f8f9fa;
        color: #212529;
        transition: box-shadow 0.3s, color 0.3s;
    }

    .dropdown-item:hover {
        /* Hover effect */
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
    $vendors = $this->db->get('lunch_vendor_list')->result();
?>

<!-- Last Payment Summary -->
<div class="addbox" style="margin-bottom: 11px; min-height: 138px; font-size: 14px; width: 380px; padding: 12px 16px;">
    <?php
        $pass_data = $this->db->order_by('id', 'desc')->get('lunch_payment_vendor', 1)->row();
        if (!$pass_data) {
            $pass_data = (object)[
                'to_date' => 'Not Calculate',
                'previous_due' => 0,
                'total_meal' => 0,
                'net_payment' => 0,
                'paid_amount' => 0,
                'due' => 0
            ];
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
            <td style="padding: 3px 0; color: #555; font-weight: 600;">Total Meal (Qty):</td>
            <td style="padding: 3px 0; text-align: right; font-weight: bold;"><?= $pass_data->total_meal ?></td>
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
    <p class="p" style="font-size: 25px; font-weight: bold; float: left;">Vendor Meal List</p>
    <a class="btn btn-primary accordion" onclick="togglePaymentBox()">Add Meal</a>
</div>

<div class="panels payment_box" id="paymentBox">
    <section class="section_box">
        <div class="col-md-12">
            <input type="hidden" id="vendor_id" value="">
            <div class="row">
                <div class="form-group col-md-4">
                    <p class="levels"> Date</p>
                    <input type="date" class="form-control" id="date" style="border-radius: 6px;" value="<?= date('Y-m-d')?>">
                </div>
                <div class="form-group col-md-4">
                    <p class="levels"> Total Meal </p>
                    <input class="form-control" id="total_meal" style="border-radius: 6px;" value="0" disabled>
                </div>
                <div class="form-group col-md-4">
                    <p class="levels">Total Amount</p>
                    <input id="total_amount" class="form-control" style="border-radius: 6px;" value="0" disabled>
                </div>
            </div>

            <div class="row">
                <div class="form-group col-md-4">
                    <p class="levels">Select Vendor One</p>
                    <select name="vendor_one" id="vendor_one" class="form-control" >
                        <option value="" >Select One</option>
                        <?php foreach ($vendors as $key => $vendor): ?>
                            <option value="<?= $vendor->id ?>" <?= ($vendor->id == 1 || $vendor->name == 'Default Vendor' || $key === 0) ? 'selected' : '' ?>> <?= $vendor->name ?> </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <p class="levels">Vendor One Meal</p>
                    <input class="form-control" id="vendor_one_meal" style="border-radius: 6px;" onkeyup="changemeal()" value="0">
                </div>
                <div class="form-group col-md-2">
                    <p class="levels">Vendor One Amount</p>
                    <input class="form-control" id="vendor_one_amount" style="border-radius: 6px;" value="0" disabled>
                </div>
                <div class="col-md-4">
                    <input type="hidden" name="" id="prefile1" value="">
                    <p class="levels" style="float: left;margin-right: 5px;">Upload File</p>
                    <a href="" id="ve" class="pre">View</a>
                    <a href="" id="dw" class="pre" download>Download</a>
                    <input type="file" id="file1" accept=".pdf, image/*">
                </div>
            </div>

            <div class="row">
                <div class="form-group col-md-4">
                    <p class="levels">Select Vendor Two</p>
                    <select value="" name="vendor_two" id="vendor_two" class="form-control" >
                        <option value="" >Select One</option>
                        <?php foreach ($vendors as $key => $vendor): ?>
                            <option value="<?= $vendor->id ?>" <?= ($vendor->id == 2 || $key === 1) ? 'selected' : '' ?>> <?= $vendor->name ?> </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <p class="levels">Vendor Two Meal</p>
                    <input class="form-control" id="vendor_two_meal" style="border-radius: 6px;" onkeyup="changemeal()" value="">
                </div>
                <div class="form-group col-md-2">
                    <p class="levels">Vendor Two Amount</p>
                    <input class="form-control" id="vendor_two_amount" style="border-radius: 6px;" value="0" disabled>
                </div>
                <div class="col-md-4">
                    <input type="hidden" name="" id="prefile2" value="">
                    <p class="levels" style="float: left;margin-right: 5px;">Upload File</p>
                    <a href="" id="ve2" class="pre">View</a>
                    <a href="" id="dw2" class="pre" download>Download</a>
                    <input type="file" id="file2" accept=".pdf, image/*">
                </div>
            </div>

            <div class="row">
                <div class="form-group col-md-12">
                    <p class="levels">Remarks</p>
                    <textarea name="" id="remarks" style="width: 100%; border-radius: 6px;" required></textarea>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <a id="submit_btn" onclick="submitVendorMeal()" class="btn btn-primary" style="float: right;margin-right: 19px;">Submit</a>
            </div>
        </div>
    </section>
</div>

<div class="list_box">
    <div class="col-md-12 serchbox">
        <div>
            <label for="">First Date</label>
            <input class="inputb" onchange="calmeal()" type="date" name="" id="from_date"
                max="<?php echo date('Y-m-d'); ?>" value="<?= $pass_data->to_date?>">
        </div>
        <div>
            <label for=""> Last Date</label>
            <input class="inputb" type="date" onchange="calmeal()" name="" id="to_date"
                max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>">
        </div>
        <div>
            <label for="">Total Meal</label>
            <input class="inputb" type="text" name="" id="total_meals" disabled>
        </div>
        <div>
            <label for="">Total Amount</label>
            <input class="inputb" type="text" name="" id="total_amounts" disabled>
        </div>
        <div>
            <label style=" visibility: hidden; ">.</label>
            <a class="btn btn-primary" onclick="print_vendor_data()">Print</a>
        </div>
    </div>
    <div id="tablebody">
        <?php echo $lunchtable  ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.js"></script>
<script>
    function togglePaymentBox() {
        var paymentBox = document.getElementById('paymentBox');
        paymentBox.classList.toggle('open');

        if ($('#vendor_id').val() === '') {
            var currentDate = new Date().toISOString().split('T')[0];
            $('#date').val(currentDate);
            $('#total_meal').val(0);
            $('#remarks').val('');
            $('#total_amount').val(0);

            $('#vendor_one').val('<?= isset($vendors[0]->id) ? $vendors[0]->id : 1 ?>');
            $('#vendor_one_meal').val('0');
            $('#vendor_one_amount').val('0');

            $('#vendor_two').val('<?= isset($vendors[1]->id) ? $vendors[1]->id : 2 ?>');
            $('#vendor_two_meal').val('');
            $('#vendor_two_amount').val('0');

            $('#prefile1').val('');
            $('#file1').val('');
            $('#prefile2').val('');
            $('#file2').val('');

            $('#ve').css({
                'display': 'none',
            });

            $('#dw').css({
                'display': 'none',
            });

            $('#ve2').css({
                'display': 'none',
            });

            $('#dw2').css({
                'display': 'none',
            });
        }
    }
</script>


<script>
    function changemeal() {
        var vendor_one_meal = parseInt($("#vendor_one_meal").val()) || 0;
        var vendor_two_meal = parseInt($("#vendor_two_meal").val()) || 0;
        var total = (vendor_one_meal + vendor_two_meal) * 110;

        $("#vendor_one_amount").val(vendor_one_meal * 110);
        $("#vendor_two_amount").val(vendor_two_meal * 110);
        $("#total_meal").val(vendor_one_meal + vendor_two_meal);
        $("#total_amount").val(total);
    }
</script>
<script>
    function submitVendorMeal() {
        // ================= FORM VALUES =================
        var vendor_id    = ($('#vendor_id').val() || '').trim();
        var date         = ($('#date').val() || '').trim();
        var totalMeal    = ($('#total_meal').val() || '').trim();
        var total_amount = ($('#total_amount').val() || '').trim();
        var remarks      = ($('#remarks').val() || '').trim();

        var vendor_one   = ($('#vendor_one').val() || '').trim();
        var vendor_one_m = ($('#vendor_one_meal').val() || '').trim();
        vendor_one_amt   = ($('#vendor_one_amount').val() || '').trim();
        var filess       = ($('#file1').val() || '').trim();
        var prefile1     = ($('#prefile1').val() || '').trim();

        var vendor_two   = ($('#vendor_two').val() || '').trim();
        var vendor_two_m = ($('#vendor_two_meal').val() || '').trim();
        vendor_two_amt   = ($('#vendor_two_amount').val() || '').trim();
        var files2       = ($('#file2').val() || '').trim();
        var prefile2     = ($('#prefile2').val() || '').trim();

        // ================= GENERAL VALIDATION =================
        if (date === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please enter date </span>'
            }).then(function () {
                $('#date').focus();
            });
            return false;
        }

        if (totalMeal === "" || parseFloat(totalMeal) <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please enter meal quantity </span>'
            }).then(function () {
                if (parseFloat(vendor_one_m || 0) === 0) {
                    $('#vendor_two_meal').focus();
                } else {
                    $('#vendor_one_meal').focus();
                }
            });
            return false;
        }

        // ================= VENDOR ONE =================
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

        if (vendor_one_m === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please enter vendor one meal </span>'
            }).then(function () {
                $('#vendor_one_meal').focus();
            });
            return false;
        }

        if (parseFloat(vendor_one_m) > 0 && filess === "" && prefile1 === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please upload file for vendor one </span>'
            }).then(function () {
                $('#file1').focus();
            });
            return false;
        }

        // ================= VENDOR TWO (CONDITIONAL) =================
        if (vendor_two_m !== "" && vendor_two === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please select vendor two </span>'
            }).then(function () {
                $('#vendor_two').focus();
            });
            return false;
        }

        if (vendor_two !== "" && vendor_two_m === "" && (vendor_one_m === "" || parseFloat(vendor_one_m) === 0)) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please enter vendor two meal </span>'
            }).then(function () {
                $('#vendor_two_meal').focus();
            });
            return false;
        }

        if (parseFloat(vendor_two_m) > 0 && files2 === "" && prefile2 === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please upload file for vendor two </span>'
            }).then(function () {
                $('#file2').focus();
            });
            return false;
        }

        // ================= REMARKS =================
        if (remarks === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Please enter remarks </span>'
            }).then(function () {
                $('#remarks').focus();
            });
            return false;
        }

        // ================= CHECK DUPLICATE VENDOR =================
        if (vendor_one !== "" && vendor_two !== "" && vendor_one === vendor_two) {
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                html: '<span style="font-size:18px;"> Vendor One and Vendor Two cannot be the same! </span>'
            }).then(function () {
                $('#vendor_two').focus();
            });
            return false;
        }

        // ================= VALIDATE REQUEST =================
        validate_vendor_meal(vendor_id, date, totalMeal)
        .done(function(res) {
            if (res.status == false) {
                 Swal.fire({
                    icon: 'warning',
                    title: 'Warning',
                    html: '<span style="font-size:18px;">' + res.message + '</span>'
                });
                return false;
            }

            // ================= FORM DATA =================
            var formData = new FormData();
            formData.append('date', date);
            formData.append('total_meal', totalMeal);
            formData.append('total_amount', total_amount);

            formData.append('vendor_one', vendor_one);
            formData.append('vendor_one_meal', vendor_one_m);
            formData.append('vendor_one_amount', vendor_one_amt);
            formData.append('prefile1', prefile1);

            formData.append('vendor_two', vendor_two);
            formData.append('vendor_two_meal', vendor_two_m);
            formData.append('vendor_two_amount', vendor_two_amt);
            formData.append('prefile2', prefile2);

            formData.append('remarks', remarks);

            // append file
            if ($('#file1')[0].files.length > 0) {
                formData.append('file', $('#file1')[0].files[0]);
            }
            if ($('#file2')[0].files.length > 0) {
                formData.append('file2', $('#file2')[0].files[0]);
            }
            // ================= AJAX SAVE =================
            var url = '<?= base_url('admin/lunch/vendor_data') ?>';
            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                beforeSend: function () {
                    // disable button
                    $('#submit_btn').prop('disabled', true);
                },
                success: function(response) {
                    $('#submit_btn').prop('disabled', false);
                    Swal.close();
                    if (response.status == true) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 3000,
                            showConfirmButton: false
                        }).then(function () {
                            $('#vendor_id').val('');
                            $('#date').val('');
                            $('#total_meal').val('0');
                            $('#remarks').val('');
                            $('#total_amount').val('0');
                            $('#vendor_one').val('<?= isset($vendors[0]->id) ? $vendors[0]->id : 1 ?>');
                            $('#vendor_one_meal').val('0');
                            $('#vendor_one_amount').val('0');
                            $('#vendor_two').val('<?= isset($vendors[1]->id) ? $vendors[1]->id : 2 ?>');
                            $('#vendor_two_meal').val('');
                            $('#vendor_two_amount').val('0');
                            $('#prefile1').val('');
                            $('#file1').val('');
                            $('#prefile2').val('');
                            $('#file2').val('');
                            calmeal();
                            // location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message
                        });
                    }
                },
                error: function(xhr, status, error) {
                    $('#submit_btn').prop('disabled', false);
                    Swal.close();
                    console.log('AJAX request error');
                    console.log(xhr.responseText);
                    console.log(status);
                    console.log(error);
                    Swal.fire({
                        icon: 'error',
                        title: 'AJAX Error',
                        text: 'Something went wrong. Please try again.'
                    });
                }
            });
        })
        .fail(function(xhr, status, error) {
            console.log('Validation AJAX error');
            console.log(xhr.responseText);
            console.log(status);
            console.log(error);
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Could not validate data.'
            });
        });
        return false;
    }
</script>

<script>
    function validate_vendor_meal(vendor_id, date, total_meal) {
        var url = '<?= base_url('/admin/lunch/validate_vendor_meal')?>';
        return $.ajax({
            url: url,
            type: 'POST',
            dataType: 'json',
            data: {
                vendor_id: vendor_id,
                date: date,
                total_meal: total_meal
            }
        });
    }
</script>

<script>
    function edit_vendor_data(id) {
        url = '<?= base_url('/admin/lunch/edit_vendor_data/')?>';
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                id: id,
            },
            success: function(response) {
                togglePaymentBox();
                var parsedData = JSON.parse(response);
                // Assigning values to fields
                $('#vendor_id').val(id);
                $('#date').val(parsedData.date);
                $('#total_meal').val(parsedData.meal_qty);
                $('#total_amount').val(parsedData.amount);
                $('#vendor_one').val(parsedData.vendor_one);
                $('#vendor_one_meal').val(parsedData.vendor_one_meal);
                $('#vendor_one_amount').val(parsedData.vendor_one_amt);
                $('#vendor_two').val(parsedData.vendor_two);
                $('#vendor_two_meal').val(parsedData.vendor_two_meal);
                $('#vendor_two_amount').val(parsedData.vendor_two_amt);
                $('#prefile1').val(parsedData.file);
                $('#prefile2').val(parsedData.file2);
                $('#remarks').val(parsedData.remarks);

                $('#ve').attr('href', '<?= base_url() ?>' + parsedData.file).css({
                    'display': 'inline-block',
                    'color': 'red',
                    'font-size': '16px'
                });

                $('#dw').attr('href', '<?= base_url() ?>' + parsedData.file).css({
                    'display': 'inline-block',
                    'color': 'blue',
                    'font-size': '14px'
                });

                $('#ve2').attr('href', '<?= base_url() ?>' + parsedData.file2).css({
                    'display': 'inline-block',
                    'color': 'red',
                    'font-size': '16px'
                });

                $('#dw2').attr('href', '<?= base_url() ?>' + parsedData.file2).css({
                    'display': 'inline-block',
                    'color': 'blue',
                    'font-size': '14px'
                });
            },
            error: function(xhr, status, error) {
                // Handle the error
                console.log('AJAX request error');
                console.log(xhr.responseText);
            }
        });
    }
</script>
<script>
    function calmeal() {
        document.getElementById('tablebody').innerHTML = '';

        var first_date = $('#from_date').val();
        var second_date = $('#to_date').val();
        // Prepare the data object
        var data = {
            first_date: first_date,
            second_date: second_date
        };
        url = '<?= base_url('/admin/lunch/get_payment_data_list/')?>'
        // Send AJAX request
        $.ajax({
            url: url,
            method: 'POST',
            data: data,
            success: function(response) {
                document.getElementById('tablebody').innerHTML = response.table;
                document.getElementById('total_meals').value = response.total_m;
                document.getElementById('total_amounts').value = parseInt(response.total_am);
            },
            error: function(xhr, status, error) {
                // Handle errors
                console.log(xhr.responseText);
            }
        });
    }
</script>
<script>
    $(document).ready(function() {
        calmeal();
    });
</script>
<script>
    function print_vendor_data(){
        var from_date= $('#from_date').val();
        var to_date= $('#to_date').val();
        url = '<?= base_url('/admin/lunch/print_vendor_data/')?>';
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                from_date: from_date,
                to_date: to_date,
            },
            success: function(response) {
                var newWindow = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1000,height=800');
                newWindow.document.write(response);
            },
            error: function(xhr, status, error) {
                console.log('AJAX request error');
                console.log(xhr.responseText);
            }
        });
    }
</script>
