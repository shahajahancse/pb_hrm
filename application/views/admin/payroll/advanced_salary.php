<!-- Ensure you include the required libraries for DataTables and jQuery
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script> -->

<style>
    .using {
        display: inline-flex;
        padding: 4.5px 14.3px 5.5px 9px;
        align-items: center;
        gap: 9px;
        border-radius: 50px;
        border: 1px solid #CCC;
        background: #FFF;
    }
</style>

<div class="card">
    <div class="card-body">
        <h4>Advanced Salary</h4>
        <!-- <form class="form-inline" id="myForm"> -->
        <?php $attributes = array('id' => 'unit_insert', 'autocomplete' => 'off', 'class' => 'add form-hrm ');?>
        <!-- < ?php $hidden = array('user_id' => $session['user_id'],'user_id' => $session['user_id']);?> -->
        <?php echo form_open_multipart('admin/payroll/advanced_salary_add', $attributes);?>
            <input type="hidden" name="group_id" id="edit_group_id" value="">
            <input type="hidden" name="is_draft" id="is_draft" value="0">
            <div class="row">
                <!-- employee info -->
                <div class="form-group col-md-5">
                    <label for="select_data" class="mr-2">Select Employee</label>
                    <select class="form-control" id="select_data" name="user_id" required>
                        <option value="">Select Employee</option>
                        <?php
                        $users = $this->db->select('user_id,first_name,last_name')->where('user_role_id',3)->where_in('status',[1,4,5])->get('xin_employees')->result();
                        foreach($users as $user) {
                        ?>
                        <option value="<?php echo $user->user_id ?>"><?php echo $user->first_name.' '.$user->last_name; ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- deduct type -->
                 <?php $deducts = $this->db->where_in('type',[2,3])->get('xin_allowance_deduction_types')->result(); ?>
                <div class="form-group col-md-3">
                    <label for="deductType">Type</label>
                    <select name="type" id="deductType" class="form-control" required>
                        <option value="">Select Type</option>
                        <?php foreach($deducts as $deduct){ ?>
                            <option value="<?php echo $deduct->id ?>"><?php echo $deduct->name ?></option>
                        <?php } ?>
                    </select>
                </div>

                <!-- amount -->
                <div class="form-group col-md-3">
                    <label for="formGroupExampleInput">Amount</label>
                    <input type="number" onkeyup="installment()" class="form-control form-control-sm" id="total_amount"
                        name="requested_amount" placeholder="Set Amount" required>
                </div>
            </div>

            <div class="row">

                <!-- received date -->
                <div class="form-group col-md-3">
                    <label>Received Date</label>
                    <input type="date" class="form-control" id="probable_pay" name="probable_pay" required  >
                </div>

                <!-- start deduct month -->
                <div class="form-group col-md-3">
                    <label>Start Deduct Month</label>
                    <input type="month" class="form-control" id="first_date" name="effective_month" onchange="installment()" required  >
                </div>

                <!-- instalment -->
                <div class="form-group col-md-3">
                    <label for="formGroupExampleInput2">Instalment</label>
                    <input class="form-control" id="total_instalment" onkeyup="installment()"
                        name="total_instalment" type="number" autocomplete="off" required>
                </div>
            </div>

            <!-- installment div -->
            <div class="row" id="installment_div">

            </div>

            <!-- reason -->
            <div class="row">
                <div class="form-group col-md-4">
                    <label for="formGroupExampleInput2">Reason</label>
                    <textarea style="width: 1047px; height: 91px;" class="form-control" id="formGroupExampleInput2" name="reason" placeholder="Enter reason" required></textarea>
                </div>
            </div>
            <button type="button" class="btn btn-danger mb-2 mr-2 ml-2" style="float:right; display:none;" id="cancel_btn">Cancel Edit</button>
            <!-- <button type="submit" class="btn btn-warning mb-2 ml-2 mr-2 ml-2" style="float:right;" id="draft_btn">Save as Draft</button> -->
            <button type="submit" class="btn btn-primary mb-2 ml-2 mr-2 ml-2" style="float:right" name="btn_advanced" id="submit_btn">Submit</button>
        <?php echo form_close(); ?>


        <br><br>
        <p class="h4">Requested List</p>
        <table class="table table-striped table-bordered" id="table_id">
            <thead>
                <tr>
                    <th scope="col" class="text-center">Sl.</th>
                    <th scope="col" class="text-center">Name</th>
                    <th scope="col" class="text-center">Type</th>
                    <th scope="col" class="text-center">Amount</th>
                    <th scope="col" class="text-center">Received Date</th>
                    <th scope="col" class="text-center">Start Deduct</th>
                    <th scope="col" class="text-center">Instalment</th>
                    <th scope="col" class="text-center">Reason</th>
                    <th scope="col" class="text-center">Status</th>
                    <th scope="col" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=1; foreach($results as $row){ ?>
                    <?php
                    $type = ($row->type == 3) ? 'Other' : 'Advanced';
                    ?>
                <tr class="text-center">
                    <td><?php echo $i++?></td>
                    <td><?= $row->first_name.' '.$row->last_name?></td>
                    <td><?= $type?></td>
                    <td><?= $row->total_amount?></td>
                    <td><?= !empty($row->probable_pay) ? date("d-m-Y", strtotime($row->probable_pay)) : 'N/A' ?></td>
                    <td><?= date("M Y", strtotime($row->effective_month))?></td>
                    <td><?= $row->total_instalment ?></td>
                    <td><?= $row->reason?></td>

                    <td style="white-space: nowrap">
                        <span class="using">
                            <?php
                                if($row->status == 1) {
                                    echo "<i class='fa fa-dot-circle-o' style='color:gray'></i> Draft";
                                } else if($row->status == 2) {
                                    echo "<i class='fa fa-dot-circle-o' style='color:#cd9a0f'></i> Pending HR/Admin";
                                } else if($row->status == 3) {
                                    echo "<i class='fa fa-dot-circle-o' style='color:blue'></i> First Level Aproved";
                                } else if($row->status == 4) {
                                    echo "<i class='fa fa-dot-circle-o' style='color:green'></i> Approved";
                                } else if($row->status == 5) {
                                    echo "<i class='fa fa-dot-circle-o' style='color:red'></i> Rejected";
                                } else {
                                    echo "<i class='fa fa-dot-circle-o' style='color:green'></i> Paid";
                                }
                            ?>
                        </span>
                    </td>

                    <?php if ($row->effective_month >= date('Y-01-31')) { ?>
                    <td style="white-space: nowrap">
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
                                Actions <span class="caret"></span> </button>

                            <ul class="dropdown-menu dropdown-menu-right">
                                <!-- Details -->
                                <li>
                                    <a href="javascript:void(0);" class="view-details-btn" data-toggle="modal"
                                    data-target="#detailsModal" data-group-id="<?= $row->group_id ?>">
                                    Details </a>
                                </li>

                                <!-- Edit -->
                                <?php if ($session['role_id'] == 1 && $row->status < 4) { ?>
                                    <li>
                                        <a href="javascript:void(0);" class="edit-data-btn" data-group-id="<?= $row->group_id ?>"
                                        data-amount="<?= $row->total_amount ?>"
                                        data-effect-month="<?= $row->effective_month ?>"
                                        data-reason="<?= $row->reason ?>"
                                        data-instalment="<?= $row->total_instalment ?>"
                                        data-type="<?= $row->type ?>"
                                        data-user-id="<?= $row->emp_id ?>"
                                        data-probable-pay="<?= $row->probable_pay ?>">
                                        Edit
                                        </a>
                                    </li>
                                <?php } else if (in_array($session['role_id'], [2, 4]) && $row->status < 3) { ?>
                                    <li>
                                        <a href="javascript:void(0);" class="edit-data-btn" data-group-id="<?= $row->group_id ?>"
                                        data-amount="<?= $row->total_amount ?>"
                                        data-effect-month="<?= $row->effective_month ?>"
                                        data-reason="<?= $row->reason ?>"
                                        data-instalment="<?= $row->total_instalment ?>"
                                        data-type="<?= $row->type ?>"
                                        data-user-id="<?= $row->emp_id ?>"
                                        data-probable-pay="<?= $row->probable_pay ?>">
                                        Edit
                                        </a>
                                    </li>
                                <?php } ?>

                                <!-- Approve Hr or Accounts -->
                                <?php if($row->status == 2 && in_array($session['role_id'], [2, 4])) { ?>
                                <li>
                                    <a href="<?= base_url('admin/payroll/forward_to_admin/'.$row->group_id)?>">
                                        First Level Approval
                                    </a>
                                </li>
                                <?php } ?>

                                <?php if($session['role_id'] == 1) { ?>
                                    <li>
                                        <a href="<?= base_url('admin/payroll/forward_to_admin/'.$row->group_id)?>">
                                            Approve
                                        </a>
                                    </li>

                                    <li>
                                        <a href="<?= base_url('admin/payroll/reject_advanced_salary/'.$row->group_id)?>"
                                        onclick="return confirm('Reject this request?')">
                                        Reject
                                        </a>
                                    </li>

                                    <li>
                                        <a href="<?= base_url('admin/payroll/delete_list/'.$row->id)?>"
                                        onclick="return confirm('Are you sure to delete')"
                                        style="color:red;">
                                        Delete
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </td>
                    <?php } else { ?>
                    <td> ...</td>
                    <?php } ?>

                </tr>
                <?php }?>
            </tbody>
        </table>
    </div>
</div>


<div class="modal fade" id="myModalss" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Approved</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php $attributes = array('id' => 'unit_insert', 'autocomplete' => 'off', 'class' => 'add form-hrm');?>
            <?php $hidden = array('user_id' => $session['user_id']);?>
            <?php echo form_open_multipart('admin/payroll/approved_amount', $attributes, $hidden);?>
            <div class="modal-body">
                <label for="requestedAmount">Requested Amount:</label>
                <input type="text" id="requested_amount" class="form-control" value="" readonly>
                <input type="hidden" name="rowId" id="row_idd" value="">
                <input type="hidden" name="group_id" id="group_id_val" value="">

                <label for="requestedAmount" class="mt-2">Approved Amount:</label>
                <input type="text" name="approved_amount" id="ap_amount" class="form-control" value="" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-success btn-sm">Approve</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailsModalLabel">Installment Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="installment_details_body">
                <!-- Data will be loaded here via AJAX -->
                <div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#table_id').DataTable();
        $('#select_data').select2();

        <?php if($this->session->flashdata('success')): ?>
            toastr.success("<?php echo $this->session->flashdata('success'); ?>");
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            toastr.error("<?php echo $this->session->flashdata('error'); ?>");
        <?php endif; ?>
    });

    $('.edit-data-btn').on('click', function() {
        var groupId = $(this).data("group-id");
        var amount = $(this).data("amount");
        var effectMonth = $(this).data("effect-month");
        var reason = $(this).data("reason");
        var instalment = $(this).data("instalment");
        var type = $(this).data("type");
        var userId = $(this).data("user-id");
        var probablePay = $(this).data("probable-pay");

        $('#edit_group_id').val(groupId);
        $('#total_amount').val(amount);

        $('#probable_pay').val(probablePay);

        // Format YYYY-MM
        var date = new Date(effectMonth);
        var month = (date.getMonth() + 1).toString().padStart(2, '0');
        var year = date.getFullYear();
        $('#first_date').val(year + '-' + month);

        $('#total_instalment').val(instalment);
        $('#formGroupExampleInput2').val(reason); // reason textarea
        $('#select_data').val(userId).trigger('change');
        $('#deductType').val(type).trigger('change');

        $('#submit_btn').text('Update');
        $('#cancel_btn').show();
        $('#draft_btn').hide();

        installment(); // Trigger installment breakdown calculation

        // Scroll to top of the card
        $('html, body').animate({
            scrollTop: $(".card").offset().top - 100
        }, 500);
    });

    $('#cancel_btn').on('click', function() {
        $('#edit_group_id').val('');
        $('#is_draft').val('0');
        $('#submit_btn').text('Submit Request');
        $('#draft_btn').show();
        $(this).hide();
        $('#unit_insert')[0].reset();
        $('#select_data').val('').trigger('change');
        $('#deductType').val('').trigger('change');
        $('#installment_div').html('');
    });

    $('#draft_btn').on('click', function() {
        $('#is_draft').val('1');
    });

    $('#submit_btn').on('click', function() {
        $('#is_draft').val('0');
    });

    $(document).on('click', '.approved_data', function() {
        var rowId = $(this).data("idd");
        var amount = $(this).data("amountt");
        var groupId = $(this).data("group-id");

        $('#requested_amount').val(amount);
        $('#ap_amount').val(amount);
        $('#row_idd').val(rowId);
        $('#group_id_val').val(groupId);
    });


    $('#approved_dataa').on('click', function() {
        var rowId = $('#row_idd').val();
        var approved_amount = $('#ap_amount').val();
        // alert(approved_amount);return false;

        if (approved_amount == '') {
            alert('Field is required!');
            return false;
        }
        var dataToSend = {
            rowId: rowId,
            approved_amount: approved_amount,
        };
        var url = "<?php echo base_url('admin/payroll/approved_amount/')?>" + rowId;
        // Send the AJAX request to update the data on the server.
        $('#myModalss').modal('hide');
        $.ajax({
            type: "POST",
            url: url,
            data: dataToSend,
            success: function(response) {
                showSuccessAlert("Approved");
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", error);
            }
        });
    });

    var instMonthUpdated = false;

    $(document).on('click', '.view-details-btn', function() {
        instMonthUpdated = false;
        var groupId = $(this).data("group-id");
        if(!groupId) {
            $('#installment_details_body').html('<div class="alert alert-warning">No installment details found for this record.</div>');
            return;
        }
        $('#installment_details_body').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');

        $.ajax({
            type: "GET",
            url: "<?php echo base_url('admin/payroll/get_installment_details/')?>" + groupId,
            success: function(response) {
                $('#installment_details_body').html(response);
            },
            error: function(xhr, status, error) {
                $('#installment_details_body').html('<div class="alert alert-danger">Error loading details.</div>');
                console.error("AJAX error:", error);
            }
        });
    });

    $(document).on('click', '.save-single-inst-btn', function() {
        var id = $(this).data('id');
        var input = $('input[name="installment_month[' + id + ']"]');
        var monthVal = input.val();

        if(!monthVal) {
            alert('Please select a month.');
            return;
        }

        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

        $.ajax({
            type: "POST",
            url: "<?php echo base_url('admin/payroll/update_installment_month'); ?>",
            data: { id: id, effective_month: monthVal },
            dataType: 'json',
            success: function(response) {
                btn.prop('disabled', false).html('Update');
                if(response.status === 'success') {
                    instMonthUpdated = true;
                    if(typeof toastr !== 'undefined') {
                        toastr.success(response.message);
                    } else {
                        alert(response.message);
                    }
                } else {
                    if(typeof toastr !== 'undefined') {
                        toastr.error(response.message);
                    } else {
                        alert(response.message);
                    }
                }
            },
            error: function() {
                btn.prop('disabled', false).html('Update');
                alert('Error updating installment month.');
            }
        });
    });

    $(document).on('click', '#save_all_inst_months_btn', function() {
        var installments = [];
        $('.inst-month-input').each(function() {
            var id = $(this).data('id');
            var val = $(this).val();
            if(id && val) {
                installments.push({ id: id, effective_month: val });
            }
        });

        if(installments.length === 0) {
            alert('No installment data to update.');
            return;
        }

        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            type: "POST",
            url: "<?php echo base_url('admin/payroll/update_installment_months'); ?>",
            data: { installments: installments },
            dataType: 'json',
            success: function(response) {
                btn.prop('disabled', false).html('<i class="fa fa-save"></i> Save All Changes');
                if(response.status === 'success') {
                    instMonthUpdated = true;
                    if(typeof toastr !== 'undefined') {
                        toastr.success(response.message);
                    } else {
                        alert(response.message);
                    }
                } else {
                    if(typeof toastr !== 'undefined') {
                        toastr.error(response.message);
                    } else {
                        alert(response.message);
                    }
                }
            },
            error: function() {
                btn.prop('disabled', false).html('<i class="fa fa-save"></i> Save All Changes');
                alert('Error updating installment months.');
            }
        });
    });

    $('#detailsModal').on('hidden.bs.modal', function () {
        if(instMonthUpdated) {
            location.reload();
        }
    });
</script>

<script>
    function installment(){
        var total_amount = parseFloat($('#total_amount').val()) || 0;
        var first_date = $('#first_date').val();
        var total_instalment = parseInt($('#total_instalment').val()) || 0;
        $('#installment_div').html('');
        if (total_amount <= 0 || first_date == '' || total_instalment <= 0) {
            return false;
        }

        var base_amount = Math.floor(total_amount / total_instalment);
        var html='';
        for(var i = 0; i < total_instalment; i++){
            var current_amount = (i === total_instalment - 1) ? (total_amount - (base_amount * (total_instalment - 1)))
                : base_amount;

            date = new Date(first_date);
            date.setMonth(date.getMonth() + i);
            date = date.getFullYear() + '-' + (date.getMonth() + 1).toString().padStart(2, '0');
            html +=`
            <div class="col-md-12">
                <h5>Installment ${i+1}</h5>
                <div class="form-group col-md-6">
                    <label for="requestedAmount">Amount:</label>
                    <input type="text" name="sab_amount[]" id="installment_${i}" class="form-control" value="${current_amount}" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="requestedAmount">Month:</label>
                    <input type="month" name="sab_date[]" id="date_${i}" class="form-control" value="${date}" required>
                </div>
            </div>
            `
        }

        $('#installment_div').html(html);
        checkMonthCollisions();
    }

    function checkMonthCollisions() {
        var user_id = $('#select_data').val();
        var group_id = $('#edit_group_id').val();
        var months = [];
        $('input[name="sab_date[]"]').each(function() {
            if($(this).val()) {
                months.push($(this).val() + '-01');
            }
        });

        if(!user_id || months.length === 0) return;

        $.ajax({
            type: "POST",
            url: "<?php echo base_url('admin/payroll/check_month_availability')?>",
            data: {
                user_id: user_id,
                months: months,
                group_id: group_id
            },
            dataType: 'json',
            success: function(response) {
                if(response.status === 'error') {
                    toastr.error(response.message);
                    $('#submit_btn').prop('disabled', true);
                } else {
                    $('#submit_btn').prop('disabled', false);
                }
            }
        });
    }

    $('#select_data').on('change', function() {
        checkMonthCollisions();
    });
</script>
