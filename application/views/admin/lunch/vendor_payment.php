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

    .dropup .dropdown-menu {
        top: 30;
        bottom: inherit;
        right: 0 !important;
        left: auto !important;
        min-width: 100px !important;
    }
</style>

<!-- Modal -->
<div class="modal fade" id="make_payment" tabindex="-1" role="dialog" aria-labelledby="make_payment" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle" style="float: left">Payment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="float: right">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="overflow: auto; padding:0px;">
                <input type="hidden" id="rawid" value="">
                <input type="hidden" id="prepaid" value="">
                <div class="form-group col-md-4" style="padding-top: 7px">
                    <label for="deu_amount">Deu Amount</label>
                    <input type="number" class="form-control" id="deu_amount" placeholder="Amount"
                        style="border-radius: 5px" disabled>
                </div>
                <div class="form-group  col-md-4" style="padding-top: 7px">
                    <label for="paid_amount">Amount</label>
                    <input type="number" onchange=changpayment() class="form-control" id="paid_amount"
                        placeholder="Amount" style="border-radius: 5px">
                </div>
                <div class="form-group  col-md-4" style="padding-top: 7px">
                    <label for="present_deu">Deu</label>
                    <input type="number" class="form-control" id="present_deu" placeholder="Amount" disabled
                        style="border-radius: 5px">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="mcloss" data-dismiss="modal"
                    style="margin-right:3px;">Close</button>
                <button type="button" onclick="make_id_payment()" class="btn btn-primary"
                    style="margin-right:3px;">Pay</button>
            </div>
        </div>
    </div>
</div>
<div class="addbox">
    <p class="p" style="font-size: 25px; font-weight: bold; float: left;">Payment List</p>
    <a class="btn btn-primary accordion" style="float: right" onclick="togglePaymentBox()">Make Payment</a>
</div>

<?php
    $vendors = $this->db->get('lunch_vendor_list')->result();
?>

<div class="panels payment_box" id="paymentBox">
    <section class="section_box">
        <div class="col-md-12">
            <div class="form-group col-md-4">
                <p class="levels">Last Calculation Date</p>
                <input type="date" class="form-control" style="border-radius: 6px;"
                    value="<?= isset($result->to_date) ? $result->to_date : '0' ?>" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Total Meal</p>
                <input type="number" class="form-control" style="border-radius: 6px;"
                    value="<?= isset($result->total_meal) ? $result->total_meal : '0' ?>" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Total Amount</p>
                <input type="number" class="form-control" style="border-radius: 6px;"
                    value="<?= isset($result->net_payment) ? $result->net_payment : '0' ?>" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Pay Amount</p>
                <input type="number" class="form-control" style="border-radius: 6px;"
                    value="<?= isset($result->paid_amount) ? $result->paid_amount : '0' ?>" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Due</p>
                <input type="text" class="form-control" id="pre_due" style="border-radius: 6px;"
                    value="<?= isset($result->due) ? $result->due : '0' ?>" disabled>
            </div>
        </div>

        <div class="col-md-12">
            <div class="form-group col-md-3">
                <p class="levels">From Date</p>

                <input type="date" class="form-control" id="from_date" type="text"
                    value="<?= isset($result->to_date) ? date('Y-m-d',strtotime($result->to_date . ' +1 day')) : '0' ?>"
                    style="border-radius: 6px;" disabled>
            </div>
            <div class="form-group col-md-3">
                <p class="levels">To Date</p>
                <input type="date" class="form-control" onchange="calmeal()" id="to_date" style="border-radius: 6px;">
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Total Meal</p>
                <input type="text" class="form-control" id="total_meal" style="border-radius: 6px;" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Total Amount</p>
                <input type="text" class="form-control" id="total_amount" style="border-radius: 6px;" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Payable Amount</p>
                <input type="text" class="form-control" id="payable_amount" style="border-radius: 6px;" disabled>
            </div>
        </div>

        <div class="col-md-12">
            <div class="form-group col-md-2">
                <p class="levels">Vendor One</p>
                <select name="vendor_one" id="vendor_one" class="form-control" disabled>
                    <option value="1" >Vendor One</option>
                    <!-- <?php foreach ($vendors as $vendor): ?>
                        <option value="<?= $vendor->id ?>"> <?= $vendor->name ?> </option>
                    <?php endforeach; ?> -->
                </select>
            </div>

            <div class="form-group col-md-2">
                <p class="levels">Previous Due</p>
                <input value="<?= isset($result->vendor_one_due) ? $result->vendor_one_due : '0' ?>" name="prev_due_one" id="prev_due_one" class="form-control" disabled style="border-radius: 6px;">
            </div>

            <div class="form-group col-md-2">
                <p class="levels">Total Amount</p>
                <input type="hidden" name="vendor_one_meal" id="vendor_one_meal" value="0" >
                <input value="<?= isset($result->vendor_one_due) ? $result->vendor_one_due : '0' ?>" name="total_amount_one" id="total_amount_one" class="form-control" disabled style="border-radius: 6px;">
            </div>

            <div class="form-group col-md-2">
                <p class="levels">Payable Amount</p>
                <input value="<?= isset($result->vendor_one_due) ? $result->vendor_one_due : '0' ?>" name="payable_amount_one" id="payable_amount_one" class="form-control" disabled style="border-radius: 6px;">
            </div>

            <div class="form-group col-md-2">
                <p class="levels">One Pay Amount</p>
                <input oninput="caldue()" name="pay_amount_one" id="pay_amount_one" type="number" class="form-control" style="border-radius: 6px;">
            </div>

            <div class="form-group col-md-2">
                <p class="levels">One Due</p>
                <input value="<?= isset($result->vendor_one_due) ? $result->vendor_one_due : '0' ?>" name="due_one" id="due_one" class="form-control" disabled style="border-radius: 6px;">
            </div>
        </div>

        <div class="col-md-12">
            <div class="form-group col-md-2">
                <p class="levels">Vendor Two</p>
                <select name="vendor_two" id="vendor_two" class="form-control" disabled>
                    <option value="1" >Vendor Two</option>
                    <!-- <?php foreach ($vendors as $vendor): ?>
                        <option value="<?= $vendor->id ?>"> <?= $vendor->name ?> </option>
                    <?php endforeach; ?> -->
                </select>
            </div>

            <div class="form-group col-md-2">
                <p class="levels">Previous Due</p>
                <input value="<?= isset($result->vendor_two_due) ? $result->vendor_two_due : '0' ?>" name="prev_due_two" id="prev_due_two" class="form-control" disabled style="border-radius: 6px;">
            </div>

            <div class="form-group col-md-2">
                <p class="levels">Total Amount</p>
                <input type="hidden" name="vendor_two_meal" id="vendor_two_meal" value="0" >
                <input value="<?= isset($result->vendor_two_due) ? $result->vendor_two_due : '0' ?>" name="total_amount_two" id="total_amount_two" class="form-control" disabled style="border-radius: 6px;">
            </div>

            <div class="form-group col-md-2">
                <p class="levels">Payable Amount</p>
                <input value="<?= isset($result->vendor_two_due) ? $result->vendor_two_due : '0' ?>" name="payable_amount_two" id="payable_amount_two" class="form-control" disabled style="border-radius: 6px;">
            </div>

            <div class="form-group col-md-2">
                <p class="levels">Two Pay Amount</p>
                <input oninput="caldue()" name="pay_amount_two" id="pay_amount_two" type="number" class="form-control" style="border-radius: 6px;">
            </div>

            <div class="form-group col-md-2">
                <p class="levels">Two Due</p>
                <input value="<?= isset($result->vendor_two_due) ? $result->vendor_two_due : '0' ?>" name="due_two" id="due_two" class="form-control" disabled style="border-radius: 6px;">
            </div>
        </div>

        <div class="col-md-12" style="justify-content: right;display: inline-flex;">
            <div class="form-group col-md-2">
                <p class="levels">Total Pay</p>
                <input type="number" class="form-control" id="pay_amount" style="border-radius: 6px;" disabled>
            </div>
            <div class="form-group col-md-2">
                <p class="levels">Total Due</p>
                <input type="number" class="form-control" id="due_amount" style="border-radius: 6px;" disabled>
            </div>
            <div class="form-group col-md-6">
                <p class="levels">Remarks</p>
                <textarea name="" cols="30" rows="1" class="form-control" id="remarks"
                    style="border-radius: 6px;"></textarea>
            </div>
        </div>

        <input type="hidden" id="last_collection_id" name="last_collection_id" value="<?= isset($result->id) ? $result->id : null ?>">
        <div class="col-md-12">
            <a onclick="submit()" class="btn btn-primary" style="float: right;margin-right: 19px;">Calculate</a>
            <a onclick="pay_due()" class="btn btn-primary" style="float: right;margin-right: 19px;">Pay Due</a>
        </div>
    </section>


</div>
<div class="list_box">
    <table class="table" id="myTable" style="text-align: center;">
        <thead>
            <tr>
                <th>SL</th>
                <th>Date</th>
                <th>P.Due</th>
                <th>From Date</th>
                <th>To Date</th>
                <th>Total Meal</th>
                <th>Pay Amount</th>
                <th>Net Payment</th>
                <th>Paid Amount</th>
                <th>Due</th>

                <th>Remarks</th>

                <th>Status</th>
                <!-- <th>Action</th> -->

            </tr>
        </thead>
        <tbody>
            <?php foreach ($payment_data as $key=>$row): ?>
            <tr>
                <td><?php echo $key+1 ?></td>
                <?php    $convert = date('d-m-Y', strtotime($row->date)); ?>
                <td><?php echo $convert; ?></td>
                <td><?php echo $row->previous_due; ?></td>
                <?php
                $convertedDate = date('d-m-Y', strtotime($row->from_date));
                $convertedDate2 = date('d-m-Y', strtotime($row->to_date));
                ?>
                <td><?php echo $convertedDate  ?></td>
                <td><?php echo  $convertedDate2 ?></td>
                <td><?php echo $row->total_meal; ?></td>
                <td><?php echo $row->pay_amount; ?></td>
                <td><?php echo $row->net_payment; ?></td>
                <td><?php echo $row->paid_amount; ?></td>
                <td><?php echo $row->due; ?></td>

                <?php if($row->Remarks){  ?>
                <td style="text-align: center;" title="<?php echo $row->Remarks; ?>">
                    <?php echo implode(' ', array_slice(explode(' ', $row->Remarks ), 0, 4)); ?></td>
                <?php }else{ ?>
                <td style="text-align: center;"> ...</td>
                <?php } ?>
                <!-- <td> -->
                <!-- <button onclick="pdf_report(<?=$row->id ?>)"> Print</button> -->
                <!-- </td> -->
                <td>
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="actionButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Action
                        <span class="caret"></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right list-group" aria-labelledby="actionButton">
                        <!-- <?php if ($row->status==0) { ?>
                            <a href="javascript:void(0)" data-toggle="modal" data-target="#make_payment" onclick="giveid(<?php echo $row->id .','. $row->due .','. $row->paid_amount; ?>)" class="dropdown-item list-group-item" >Paid</a>
                        <?php } else { ?>
                            <a href="javascript:void(0)" class="dropdown-item list-group-item"> Paid </a>
                        <?php } ?> -->
                        <a href="javascript:void(0)" class="dropdown-item list-group-item" onclick="pdf_report(<?=$row->id ?>)"> Print </a>
                        <a href="javascript:void(0)" class="dropdown-item list-group-item" onclick="delete_vendor_payment(<?=$row->id ?>)"> Delete </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#myTable').DataTable();
    });
</script>

<script type="text/javascript">
    function delete_vendor_payment(id) {
        var csrf_test_name = $('input[name="csrf_test_name"]').val();
        if (confirm("Are you sure you want to delete?")) {
            $.ajax({
                url: "<?= base_url('admin/lunch/delete_vendor_payment'); ?>",
                type: "POST",
                data: {
                    id: id,
                    csrf_test_name: csrf_test_name
                },
                dataType: "json",
                success: function(res) {
                    if (res.status) {
                        alert(res.message);
                        location.reload(); // page reload after delete
                    } else {
                        alert(res.message);
                    }
                },
                error: function() {
                    alert("Something went wrong!");
                }
            });
        }
    }
</script>


<script>
    function togglePaymentBox() {
        var paymentBox = document.getElementById('paymentBox');
        paymentBox.classList.toggle('open');
    }

    function calmeal() {
        var first_date = $('#from_date').val();
        var second_date = $('#to_date').val();
        if (first_date > second_date) {
            alert('Please select valid Date');
            document.getElementById('to_date').value = first_date;
            return false;
        }

        // Prepare the data object
        var data = {
            first_date: first_date,
            second_date: second_date
        };
        url = '<?= base_url('/admin/lunch/get_payment_data/')?>'

        // Send AJAX request
        $.ajax({
            url: url,
            method: 'POST',
            data: data,
            success: function(response) {
                var data = JSON.parse(response)
                var total_amount =  data.total_am
                var prev_due_one = document.getElementById('prev_due_one').value;
                var prev_due_two = document.getElementById('prev_due_two').value;

                var pre_due = document.getElementById('pre_due').value;
                var payable_amount = parseInt(parseInt(total_amount) + parseInt(pre_due));
                var payable_one = parseInt(parseInt(prev_due_one) + parseInt(data.vendor_one_amt));
                var payable_two = parseInt(parseInt(prev_due_two) + parseInt(data.vendor_two_amt));

                document.getElementById('total_meal').value = data.total_m;
                document.getElementById('total_amount').value = total_amount;
                document.getElementById('payable_amount').value = payable_amount;

                document.getElementById('vendor_one_meal').value = parseInt(data.vendor_one_meal);
                document.getElementById('total_amount_one').value = parseInt(data.vendor_one_amt);
                document.getElementById('payable_amount_one').value = payable_one;
                document.getElementById('vendor_two_meal').value = parseInt(data.vendor_two_meal);
                document.getElementById('total_amount_two').value = parseInt(data.vendor_two_amt);
                document.getElementById('payable_amount_two').value = payable_two;

                document.getElementById('pay_amount_one').value = '';
                document.getElementById('pay_amount_two').value = '';
            },
            error: function(xhr, status, error) {
                // Handle errors
                console.log(xhr.responseText);
            }
        });
    }

    function caldue() {
        let pay_amount_one  = Number(document.getElementById('pay_amount_one').value) || 0;
        let pay_amount_two  = Number(document.getElementById('pay_amount_two').value) || 0;
        let payable_amount_one  = Number(document.getElementById('payable_amount_one').value) || 0;
        let payable_amount_two  = Number(document.getElementById('payable_amount_two').value) || 0;

        // let payable_amount  = Number(document.getElementById('payable_amount').value) || 0;
        // let total_meal      = Number(document.getElementById('total_meal').value) || 0;
        // if (payable_amount === 0 && total_meal === 0) {
        //     document.getElementById('due_amount').value = pre_due - pay_amount;
        // } else {
        document.getElementById('due_one').value = payable_amount_one - pay_amount_one;
        document.getElementById('due_two').value = payable_amount_two - pay_amount_two;
        due_one = payable_amount_one - pay_amount_one;
        due_two = payable_amount_two - pay_amount_two;
        document.getElementById('due_amount').value = due_one + due_two;
        document.getElementById('pay_amount').value = pay_amount_one + pay_amount_two;
        // console.log(document.getElementById('due_one').value);

        // }
    }
</script>

<script>
    function pay_due() {
        var pre_due = document.getElementById('pre_due').value;
        var fromDate = document.getElementById('from_date').value;
        var toDate = document.getElementById('to_date').value;
        var totalMeal = document.getElementById('total_meal').value;
        var totalAmount = document.getElementById('total_amount').value;
        var payableAmount = document.getElementById('payable_amount').value;
        var dueAmount = document.getElementById('due_amount').value;
        var payAmount = document.getElementById('pay_amount').value;
        var remarks = document.getElementById('remarks').value;

        var vendor_one  = Number(document.getElementById('vendor_one').value) || 0;
        var vendor_one_meal  = Number(document.getElementById('vendor_one_meal').value) || 0;
        var total_amount_one  = Number(document.getElementById('total_amount_one').value) || 0;
        var payable_amount_one  = Number(document.getElementById('payable_amount_one').value) || 0;
        var pay_amount_one  = Number(document.getElementById('pay_amount_one').value) || 0;
        var due_one  = Number(document.getElementById('due_one').value) || 0;

        var vendor_two  = Number(document.getElementById('vendor_two').value) || 0;
        var vendor_two_meal  = Number(document.getElementById('vendor_two_meal').value) || 0;
        var total_amount_two  = Number(document.getElementById('total_amount_two').value) || 0;
        var payable_amount_two  = Number(document.getElementById('payable_amount_two').value) || 0;
        var pay_amount_two  = Number(document.getElementById('pay_amount_two').value) || 0;
        var due_two  = Number(document.getElementById('due_two').value) || 0;

        if (pay_amount_one === '') {
            alert('Please Enter PayAmount One');
            return false;
        }

        if (pay_amount_two != '' && Number(pay_amount_two) < 0) {
            alert('Please Enter PayAmount Two at least 0');
            return false;
        }

        if (payAmount === '') {
            alert('Please Enter PayAmount');
            return false;
        }

        if (Number(payAmount) > Number(pre_due)) {
            alert('Please Enter PayAmount less than Previous Due Amount');
            return false;
        }

        if (Number(payAmount) > Number(dueAmount)) {
            alert('Please Enter PayAmount less than Due Amount');
            return false;
        }

        if (remarks === '') {
            alert('Please Enter Remarks');
            return false;
        }

        var last_collection_id = document.getElementById('last_collection_id').value;

        // Create an object with the input data
        var inputData = {
            pre_due: pre_due,
            fromDate: fromDate,
            toDate: toDate,
            totalMeal: totalMeal,
            totalAmount: totalAmount,
            payableAmount: payableAmount,
            dueAmount: dueAmount,
            payAmount: payAmount,

            vendor_one: vendor_one,
            vendor_one_meal: vendor_one_meal,
            total_amount_one: total_amount_one,
            payable_amount_one: payable_amount_one,
            pay_amount_one: pay_amount_one,
            due_one: due_one,

            vendor_two: vendor_two,
            vendor_two_meal: vendor_two_meal,
            total_amount_two: total_amount_two,
            payable_amount_two: payable_amount_two,
            pay_amount_two: pay_amount_two,
            due_two: due_two,

            remarks: remarks,
            last_collection_id: last_collection_id,
        };
        url = '<?= base_url('/admin/lunch/make_pay_due/')?>'

        // Make an AJAX request to send the input data
        // Replace the URL with your actual server endpoint
        $.ajax({
            url: url,
            type: 'POST',
            data: inputData,
            success: function(response) {
                // console.log(response);
                showSuccessAlert(response);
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
    function submit() {
        var pre_due = document.getElementById('pre_due').value;
        var fromDate = document.getElementById('from_date').value;
        var toDate = document.getElementById('to_date').value;
        var totalMeal = document.getElementById('total_meal').value;
        var totalAmount = document.getElementById('total_amount').value;
        var payableAmount = document.getElementById('payable_amount').value;
        var dueAmount = document.getElementById('due_amount').value;
        var payAmount = document.getElementById('pay_amount').value;
        var remarks = document.getElementById('remarks').value;

        var vendor_one  = Number(document.getElementById('vendor_one').value) || 0;
        var vendor_one_meal  = Number(document.getElementById('vendor_one_meal').value) || 0;
        var total_amount_one  = Number(document.getElementById('total_amount_one').value) || 0;
        var payable_amount_one  = Number(document.getElementById('payable_amount_one').value) || 0;
        var pay_amount_one  = Number(document.getElementById('pay_amount_one').value) || 0;
        var due_one  = Number(document.getElementById('due_one').value) || 0;

        var vendor_two  = Number(document.getElementById('vendor_two').value) || 0;
        var vendor_two_meal  = Number(document.getElementById('vendor_two_meal').value) || 0;
        var total_amount_two  = Number(document.getElementById('total_amount_two').value) || 0;
        var payable_amount_two  = Number(document.getElementById('payable_amount_two').value) || 0;
        var pay_amount_two  = Number(document.getElementById('pay_amount_two').value) || 0;
        var due_two  = Number(document.getElementById('due_two').value) || 0;

        if (pay_amount_one === '') {
            alert('Please Enter PayAmount One');
            return false;
        }

        if (pay_amount_two != '' && Number(pay_amount_two) < 0) {
            alert('Please Enter PayAmount Two at least 0');
            return false;
        }

        if(fromDate=='') {
            alert('Please Enter From Date');
            return false;
        }
        if(toDate=='') {
            alert('Please Enter To Date');
            return false;
        }
        if(totalMeal=='') {
            alert('Please Enter Total Meal');
            return false;
        }
        if(totalAmount=='') {
            alert('Please Enter Total Amount');
            return false;
        }
        if(payableAmount=='') {
            alert('Please Enter Payable Amount');
            return false;
        }
        if (payAmount === '') {
            alert('Please Enter PayAmount');
            return false;
        }
        if (Number(payAmount) > Number(payableAmount)) {
            alert('Please Enter PayAmount less than Payable Amount');
            return false;
        }
        if(remarks=='') {
            alert('Please Enter Remarks');
            return false;
        }

        var last_collection_id = document.getElementById('last_collection_id').value;

        // Create an object with the input data
        var inputData = {
            pre_due: pre_due,
            fromDate: fromDate,
            toDate: toDate,
            totalMeal: totalMeal,
            totalAmount: totalAmount,
            payableAmount: payableAmount,
            dueAmount: dueAmount,
            payAmount: payAmount,

            vendor_one: vendor_one,
            vendor_one_meal: vendor_one_meal,
            total_amount_one: total_amount_one,
            payable_amount_one: payable_amount_one,
            pay_amount_one: pay_amount_one,
            due_one: due_one,

            vendor_two: vendor_two,
            vendor_two_meal: vendor_two_meal,
            total_amount_two: total_amount_two,
            payable_amount_two: payable_amount_two,
            pay_amount_two: pay_amount_two,
            due_two: due_two,

            remarks: remarks,
            last_collection_id: last_collection_id,
        };
        // console.log(inputData); return;

        url = '<?= base_url('/admin/lunch/make_payment/')?>'

        // Make an AJAX request to send the input data
        // Replace the URL with your actual server endpoint
        $.ajax({
            url: url,
            type: 'POST',
            data: inputData,
            success: function(response) {
                // console.log(response);
                showSuccessAlert(response);
            },
            error: function(xhr, status, error) {
                alert('AJAX request error');
                console.log(xhr.responseText);
            }
        });
    }
</script>

<script>
    function giveid(id, deu, prepaid) {
        document.getElementById('rawid').value = id;
        document.getElementById('deu_amount').value = deu;
        document.getElementById('prepaid').value = prepaid;

    }

    function changpayment() {
        var deu_amount = $('#deu_amount').val();
        var amount = $('#paid_amount').val();
        document.getElementById('present_deu').value = deu_amount - amount
    }

    function make_id_payment() {
        var rawid = $('#rawid').val();
        var amount = $('#paid_amount').val();
        var deu_amount = $('#deu_amount').val();
        var prepaid = $('#prepaid').val();
        var present_deu = $('#present_deu').val();
        // Prepare the data object
        var data = {
            rawid: rawid,
            amount: amount,
            deu_amount: deu_amount,
            prepaid: prepaid,
            present_deu: present_deu
        };
        url = '<?= base_url('/admin/lunch/make_id_payment/')?>'

        // Send AJAX request
        $.ajax({
            url: url,
            method: 'POST',
            data: data,
            success: function(response) {
                $('#mcloss').click();
                showSuccessAlert(response);
            },
            error: function(xhr, status, error) {
                // Handle errors
                console.log(xhr.responseText);
            }
        });
    }

    function pdf_report(status) {
        var ajaxRequest; // The variable that makes Ajax possible!
        ajaxRequest = new XMLHttpRequest();



        var data = "id=" + status;

        // console.log(data); return;
        url = base_url + "/pay_vend_ajax_request";


        ajaxRequest.open("POST", url, true);
        ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
        ajaxRequest.send(data);

        ajaxRequest.onreadystatechange = function() {
            if (ajaxRequest.readyState == 4) {
                // console.log(ajaxRequest);
                var resp = ajaxRequest.responseText;
                a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1200,height=800');
                a.document.write(resp);
            }
        }

    }
</script>
