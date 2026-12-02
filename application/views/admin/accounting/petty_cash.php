<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&amp;display=swap">
<link rel="stylesheet" href="<?=base_url('skin/hrsale_assets/css/lunch_emp_bill.css')?>">
<style>
    .divrow {
        position: relative;
        text-align: center;
        display: flex;
        gap: 17px;
        /* margin-top: 40px; */
    }
    .content {
        display: flex;
        flex-direction: column;
    }

    .cash-wrapper{
        margin-top: 0px;
    }

    .table-card{
        background: #fff;
        border-radius: 8px;
        padding: 14px;
        box-shadow: 0 0 8px rgba(0,0,0,0.12);
        margin-bottom: 20px;
    }

    .table-title{
        font-size: 30px;
        font-weight: 600;
        margin-bottom: 15px;
        color: #22304a;
    }

    .custom-table{
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .custom-table thead th{
        background: #f5f6f8;
        font-weight: 600;
        color: #23395d;
        border: 1px solid #e2e2e2;
        padding: 5px;
        text-align: left;
    }

    .custom-table tbody td{
        border: 1px solid #e8e8e8;
        padding: 5px;
        vertical-align: top;

        /* IMPORTANT */
        white-space: normal;
        word-break: break-word;
        overflow-wrap: break-word;

        line-height: 1.6;
        font-size: 14px;
        color: #333;
    }

    .custom-table tbody tr:nth-child(even){
        background: #fafafa;
    }

    .table-responsive{
        overflow-x: auto;
    }
    .monthname {
        margin-top: -20px !important;
    }
    .divstats-info {
        padding: 10px;
    }
    .heading2 p {
        margin: 0px;
        text-align: left !important;
        font-size: 14px !important;
    }
    .table-title {
        font-size: 25px !important;
    }
</style>

<div class="monthname"> Petty Cash Summery of  <input id="get_date" type="date" value="<?= date('Y-m-d') ?>" style="border-radius: 10px;border: none;padding: 4px;box-shadow: inset 0px 0px 2px 1px #c1b9b9;" onchange="get_data()">
</div>

<div class="divrow col-md-12">
    <div class="divstats-info col-md-3" style="background-color: #d1ecf1;">
        <div class="heading">Previous Balance</div>
        <div class="heading2" id="">
            <p id="previous_cash"> Cash : 0 </p>
            <p id="previous_bank"> Bank : 0 </p>
            <p id="previous_banking"> M-Bank : 0 </p>
            <p id="previous_total"> Total : 0 </p>
        </div>
    </div>
    <div class="divstats-info col-md-3" style="background-color: #F1CFEE;">
        <div class="heading">Today Balance </div>
        <div class="heading2" id="">
            <p id="today_cash"> Cash : 0 </p>
            <p id="today_bank"> Bank : 0 </p>
            <p id="today_banking"> M-Bank : 0 </p>
            <p id="today_total"> Total : 0 </p>
        </div>
    </div>
    <div class="divstats-info col-md-3" style="background-color: #E5E5E5;">
        <div class="heading">Today Expenses </div>
        <div class="heading2" id="">
            <p id="today_ex_cash"> Cash : 0 </p>
            <p id="today_ex_bank"> Bank : 0 </p>
            <p id="today_ex_banking"> M-Bank : 0 </p>
            <p id="today_ex_total"> Total : 0 </p>
        </div>
    </div>
    <div class="divstats-info col-md-3" style="background-color: #D2F9EE;">
        <div class="heading">Rest Amount</div>
        <div class="heading2" id="">
            <p id="today_rest_cash"> Cash : 0 </p>
            <p id="today_rest_bank"> Bank : 0 </p>
            <p id="today_rest_banking"> M-Bank : 0 </p>
            <p id="today_rest_total"> Total : 0 </p>
        </div>
    </div>
</div>

<div class="col-md-12" style="margin: 10px 0px; display: flex;justify-content: flex-end;">
    <div>
        <!-- Modal in cash in -->
        <div id="cashinmodal" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <form id="cashinform">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <input style="float: right; margin-right: 20px;" type="date" name="in_date" id="in_date">
                            <h4 class="modal-title"> Today Cash In </h4>
                        </div>
                        <input type="hidden" name="in_id_hidden" id="in_id_hidden">
                        <div class="modal-body">
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="cash_received">Cash Received From</label>
                                    <select class="form-control" id="in_cash_received" name="cash_received">
                                        <option value="">Select</option>
                                        <option value="Client">Client</option>
                                        <option value="MD Sir">MD Sir</option>
                                        <option value="Director Mam">Director Mam</option>
                                        <option value="Chairman Sir">Chairman Sir</option>
                                        <option value="Bank">Bank</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="pay_method">Pay Method</label>
                                    <select class="form-control" id="in_pay_method" name="pay_method">
                                        <option value="">Select</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Bank">Bank</option>
                                        <option value="M-Banking">Mobile Bank</option>
                                        <!-- <option value="Other">Other</option> -->
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="amount">Amount</label>
                                    <input type="number" class="form-control" id="in_amount" name="amount">
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label for="remarks">Remarks</label>
                                    <textarea class="form-control" id="in_remarks" name="remarks"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal in cash out -->
        <div id="cashoutmodal" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    <form id="cashoutform">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <input style="float: right; margin-right: 20px;" type="date" name="out_date" id="out_date">
                                <h4 class="modal-title"> Today Cash Out </h4>
                            </div>
                            <input type="hidden" name="out_id_hidden" id="out_id_hidden">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="head_id">Head</label>
                                        <select name="head_id" id="head_id" class="form-control">
                                            <option value="">Select Head</option>
                                            <?php foreach($purposes as $pur): ?>
                                                <option value="<?php echo $pur->id; ?>"><?php echo $pur->title; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="pay_method">Pay Method</label>
                                        <select class="form-control" id="pay_method" name="pay_method">
                                            <option value="">Select</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Bank">Bank</option>
                                            <option value="M-Banking">Mobile Bank</option>
                                            <!-- <option value="Other">Other</option> -->
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="">Amount</label>
                                        <input type="number" class="form-control" id="cash_out_amount" name="cash_out_amount">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label for="">Details</label>
                                        <!-- <input type="text" class="form-control" id="cash_out_details" name="cash_out_details"> -->
                                        <textarea class="form-control" id="cash_out_details" name="cash_out_details"></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label for="">Remarks</label>
                                        <textarea class="form-control" id="cash_out_remarks" name="cash_out_remarks"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row cash-wrapper">

    <!-- CASH OUT List -->
    <div class="col-md-6" style="padding-right: 0px;">
        <div class="table-card" style="padding-left: 0px;">
            <button type="button" style="float: right;" class="btn btn-primary" data-toggle="modal" data-target="#cashoutmodal" id="cashoutbutton" >Cash Out</button>
            <h3 class="table-title" style="padding-left: 14px; margin-top: 0px;">Cash Out</h3>

            <div class="table-responsive">
                <table class="table custom-table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="">SL</th>
                            <th style="">Head</th>
                            <th style="">Details</th>
                            <th style="">Pay Method</th>
                            <th style="">Amount</th>
                            <th style="">Remarks</th>
                            <th style="">Action</th>
                        </tr>
                    </thead>
                    <tbody id="cash_out_data"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- CASH IN List -->
    <div class="col-md-6">
        <div class="table-card" style="padding-left: 0px;">
            <button type="button" style="float: right;" class="btn btn-primary" data-toggle="modal" data-target="#cashinmodal" id="cashinbutton">Cash In</button>
            <h3 class="table-title" style="padding-left: 14px; margin-top: 0px;">Cash In</h3>

            <div class="table-responsive">
                <table class="table custom-table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style="">SL</th>
                            <th style="">Received From</th>
                            <th style="">Pay Method</th>
                            <th style="">Amount</th>
                            <th style="">Remarks</th>
                            <th style="">Action</th>
                        </tr>
                    </thead>
                    <tbody id="cash_in_data"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '#cashoutbutton', function () {
        $('#cashoutform').trigger("reset");
    });
    $(document).on('click', '#cashinbutton', function () {
        $('#cashinform').trigger("reset");
    });
</script>

<script>
    $(document).on('click', '.edit-out', function () {
        const data_out = JSON.parse($(this).attr('data-item'));
        edit_out(data_out);
    });
    function edit_out(data) {
        $('#out_id_hidden').val(data.id);
        $('#out_date').val(data.date);
        $('#head_id').val(data.head_id);
        $('#pay_method').val(data.pay_method);
        $('#cash_out_amount').val(data.amount);
        $('#cash_out_details').val(data.details);
        $('#cash_out_remarks').val(data.remarks);
        $('#cash_out_id').val(data.id);
        $('#cashoutmodal').modal('show');
    }

    $(document).on('click', '.edit-in', function () {
        const data_in = JSON.parse($(this).attr('data-item'));
        edit_in(data_in);
    });
    function edit_in(data) {
        $('#in_id_hidden').val(data.id);
        $('#in_date').val(data.date);
        $('#in_cash_received').val(data.received_to);
        $('#in_pay_method').val(data.pay_method);
        $('#in_amount').val(data.amount);
        $('#in_remarks').val(data.remarks);
        $('#cash_in_id').val(data.id);
        $('#cashinmodal').modal('show');
    }
</script>

<script>
    function delete_record(url, id) {
        if (!confirm('Are you sure you want to delete this record?')) {
            return;
        }
        $.ajax({
            type: "POST",
            url: url,
            data: {
                id: id
            },
            dataType: "json",
            success: function(data) {
                if (data.status === true) {
                    showMessage('success', 'Deleted Successfully');
                } else {
                    showErrorAlert(data.responseText);
                }
                get_data();
            },
            error: function(data) {
                showErrorAlert(data.responseText);
            }
        });
    }

    function delete_in(id) {
        delete_record("<?php echo base_url('admin/accounting/petty_cash_in_delete/'); ?>", id);
    }

    function delete_out(id) {
        delete_record("<?php echo base_url('admin/accounting/petty_cash_out_delete/'); ?>", id);
    }
</script>

<script>
    $(document).on('submit', '#cashinform', function(e) {
        e.preventDefault();
        var form = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: '<?= base_url('admin/accounting/petty_cash_in_add') ?>',
            data: form,
            success: function(data) {
                if ($.trim(data) === 'success') {
                    $('#cashinmodal').modal('hide');
                    showMessage('success', 'Cash In Success');
                    get_data();
                } else {
                    $('#cashinmodal').modal('hide');
                    showErrorAlert(data);
                }
            }
        });
    });
</script>

<script>
    $(document).on('submit', '#cashoutform', function(e) {
        e.preventDefault();
        var form = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: '<?= base_url('admin/accounting/petty_cash_out_add') ?>',
            data: form,
            success: function(data) {
                if ($.trim(data) === 'success') {
                    $('#cashoutmodal').modal('hide');
                    showMessage('success', 'Cash Out Success');
                    get_data();
                } else {
                    $('#cashoutmodal').modal('hide');
                    showErrorAlert(data);
                }
            }
        });
    });
</script>

<script>
    if (typeof showMessage !== 'function') {
        window.showMessage = function(type, message) {
            alert(message);
        };
    }
    if (typeof showErrorAlert !== 'function') {
        window.showErrorAlert = function(message) {
            alert(message);
        };
    }
</script>

<script>
    function get_data() {
        var date = $('#get_date').val();
        $.ajax({
            type: 'get',
            url: '<?= base_url('admin/accounting/get_data_petty_cash') ?>',
            data: {
                'date': date
            },
            success: function(json) {
                var data = JSON.parse(json);
                if (data.status == 'error') {
                    // previous balance
                    $('#previous_cash').html('Cash : 0');
                    $('#previous_bank').html('Bank : 0');
                    $('#previous_banking').html('Banking : 0');
                    $('#previous_total').html('Total : 0');

                    // today balance
                    $('#today_cash').html('Cash : 0');
                    $('#today_bank').html('Bank : 0');
                    $('#today_banking').html('Banking : 0');
                    $('#today_total').html('Total : 0');

                    // today expenses
                    $('#today_ex_cash').html('Cash : 0');
                    $('#today_ex_bank').html('Bank : 0');
                    $('#today_ex_banking').html('Banking : 0');
                    $('#today_ex_total').html('Total : 0');

                    // rest amount
                    $('#today_rest_cash').html('Cash : 0');
                    $('#today_rest_bank').html('Bank : 0');
                    $('#today_rest_banking').html('Banking : 0');
                    $('#today_rest_total').html('Total : 0');
                } else {
                    var card_data = data.petty_cash_data;
                    var petty_cash_in_data = data.petty_cash_in_data;
                    var petty_cash_out_data = data.petty_cash_out_data;

                    // previous balance
                    $('#previous_cash').html('Cash : ' + card_data.cash_prev);
                    $('#previous_bank').html('Bank : ' + card_data.bank_prev);
                    $('#previous_banking').html('Banking : ' + card_data.banking_prev);
                    $('#previous_total').html('Total : ' + card_data.previous_balance);

                    // today balance
                    $('#today_cash').html('Cash : ' + card_data.today_cash);
                    $('#today_bank').html('Bank : ' + card_data.today_bank);
                    $('#today_banking').html('Banking : ' + card_data.today_banking);
                    $('#today_total').html('Total : ' + card_data.today_cash_in);

                    // today expenses
                    $('#today_ex_cash').html('Cash : ' + card_data.ex_cash);
                    $('#today_ex_bank').html('Bank : ' + card_data.ex_bank);
                    $('#today_ex_banking').html('Banking : ' + card_data.ex_banking);
                    $('#today_ex_total').html('Total : ' + card_data.today_expenses);

                    // rest amount
                    $('#today_rest_cash').html('Cash : ' + card_data.rest_cash);
                    $('#today_rest_bank').html('Bank : ' + card_data.rest_bank);
                    $('#today_rest_banking').html('Banking : ' + card_data.rest_banking);
                    $('#today_rest_total').html('Total : ' + card_data.rest_amount);

                    var dropdown = 'no allow';
                    var d = new Date();
                    d.setDate(d.getDate() - 2);
                    var prev_date = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');

                    var data_in = '';
                    if (petty_cash_in_data.length > 0) {
                        petty_cash_in_data.forEach((cash_in, index) => {
                            let dropdown = 'No allow';
                            if (cash_in.date >= prev_date) {
                                dropdown = `
                                    <div class="dropdown">
                                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                            Action
                                        </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="javascript:void(0);" class="edit-in" data-item='${JSON.stringify(cash_in)}' >Edit</a></li>
                                                <li><a href="javascript:void(0);" onclick="delete_in(${cash_in.id})">Delete</a></li>
                                            </ul>
                                    </div>`;
                            }

                            data_in += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${cash_in.received_to}</td>
                                <td>${cash_in.pay_method}</td>
                                <td>${cash_in.amount}</td>
                                <td>${cash_in.remarks}</td>
                                <td>${dropdown}</td>
                            </tr>`;
                        });
                    } else {
                        data_in = '<tr><td colspan="6">There is no data</td></tr>';
                    }

                    var data_out = '';
                    if (petty_cash_out_data.length > 0) {
                        petty_cash_out_data.forEach((cash_out, index) => {
                            let dropdown = 'No allow';
                            if (cash_out.date >= prev_date) {
                                dropdown = `
                                    <div class="dropdown">
                                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button" data-toggle="dropdown"> Action </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="javascript:void(0);" class="edit-out" data-item='${JSON.stringify(cash_out)}' >Edit</a></li>
                                                <li><a href="javascript:void(0);" onclick="delete_out(${cash_out.id})">Delete</a></li>
                                            </ul>
                                    </div>`;
                            }

                            data_out += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${cash_out.head}</td>
                                <td style="cursor: pointer; color: #396fd7" title="${cash_out.details}">${(cash_out.details || '').split(' ').slice(0, 3).join(' ')}</td>
                                <td>${cash_out.pay_method}</td>
                                <td>${cash_out.amount}</td>
                                <td style="cursor: pointer; color: #396fd7" title="${cash_out.remarks}">${(cash_out.remarks || '').split(' ').slice(0, 3).join(' ')}</td>
                                <td>${dropdown}</td>
                            </tr>`;
                        });
                    } else {
                        data_out = '<tr><td colspan="7">There is no data</td></tr>';
                    }

                    $('#cash_in_data').empty();
                    $('#cash_out_data').empty();
                    $('#cash_in_data').append(data_in);
                    $('#cash_out_data').append(data_out);
                }
            }
        });
    }
</script>

<script>
    $(document).ready(function() {
        get_data();
    })
</script>
