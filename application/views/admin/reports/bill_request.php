<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<?php
    $this->load->model('Reports_model');
    $this->load->model('Xin_model');
    $stype = "Bill report";
?>

<link rel="stylesheet"  href="<?php echo base_url(); ?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>skin/hrsale_assets/css/hrsale/xin_hrsale_custom.css">

<style type="text/css">
    .box-tools {
        margin-right: -5px !important;
    }

    .table-sm td,
    .table-sm th {
        padding: .6rem .8rem !important;
        /* Increased padding */
        font-size: 12px !important;
        /* Slightly larger font size */
        border-color: #f0f2f5;
        /* Very light border for table cells */
    }

    .compact-table {
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        /* More diffused shadow */
        border-radius: 12px;
        /* More rounded corners */
        margin-bottom: 30px;
        /* Increased margin */
        background-color: #ffffff;
        /* Ensure white background for table */
    }

    .compact-table tbody tr:hover {
        background-color: #f8faff;
        /* Very light blue on hover */
        transition: background-color 0.3s ease-in-out;
        /* Smoother transition */
    }

    .compact-table thead th {
        background-color: #f0f2f5;
        /* Soft grey for table headers */
        color: #495057;
        /* Darker text for contrast */
        font-weight: 600;
        border-bottom: 2px solid #e9ecef;
        /* More prominent bottom border */
        text-transform: uppercase;
        /* Uppercase for headers */
        letter-spacing: 0.05em;
        /* Slight letter spacing */
    }

    .btn-icon {
        padding: .4rem .8rem;
        /* Increased padding */
        font-size: .85rem;
        /* Slightly larger font */
        line-height: 1.5;
        border-radius: .3rem;
        /* More rounded buttons */
        transition: all 0.2s ease-in-out;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        /* Subtle shadow for buttons */
    }

    .btn-icon:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        /* More pronounced shadow on hover */
    }

    .edit-form-row td {
        padding: 20px !important;
        /* Increased padding */
        background-color: #fdfdfd;
        border: 1px solid #eee;
        /* Lighter border */
        border-radius: 8px;
        /* Rounded corners for edit row */
    }

    .form-group label {
        font-weight: 600;
        /* Bolder labels */
        color: #495057;
        /* Darker label color */
        margin-bottom: .5rem;
        /* Spacing below label */
    }

    .form-control {
        /* Styling for input fields */
        border: 1px solid #ced4da;
        border-radius: .25rem;
        padding: .5rem .75rem;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.075);
        /* Subtle inner shadow */
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-control:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 .2rem rgba(0, 123, 255, .25);
        /* Bootstrap-like focus ring */
    }

    /* New styles for card-like structure */
    .card {
        border: none;
        border-radius: 15px;
        /* Even more rounded corners */
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
        /* More prominent and diffused shadow */
        margin-bottom: 30px;
        overflow: hidden;
        background-color: #ffffff;
        /* Ensure white background for card */
    }

    .card-header {
        background: linear-gradient(135deg, #6dd5ed 0%, #2193b0 100%);
        /* More vibrant gradient */
        border-bottom: none;
        /* Remove border */
        padding: 1.5rem 2rem;
        /* Increased padding */
        color: #ffffff;
        /* White text for contrast */
        font-weight: 700;
        font-size: 1.2em;
        /* Larger font size */
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        /* Subtle text shadow */
    }

    .card-body {
        padding: 0;
        /* Table will provide its own padding */
    }

    .box-body {
        padding: 30px;
    }

    /* Status Badges - refine colors */
    .badge {
        padding: .4em .6em;
        font-size: 75%;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: .25rem;
        transition: all .2s ease-in-out;
    }

    .badge-danger {
        background-color: #dc3545;
        color: #fff;
    }

    .badge-success {
        background-color: #28a745;
        color: #fff;
    }

    .badge-info {
        background-color: #17a2b8;
        color: #fff;
    }

    .badge-warning {
        background-color: #ffc107;
        color: #212529;
    }

    /* Darker text for warning */

    @media print {
        body {
            zoom: 80% !important;
        }
    }

    body {
        /* Global font smoothing and modern font family */
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        font-family: 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', 'Fira Sans', 'Droid Sans', 'Helvetica Neue', sans-serif;

    }

    body {
        line-height: 1.45 !important;
        color: #000000 !important;
        background-color: #ffffff !important;
    }

    @media print {
        body {
            zoom: 80% !important;
        }
    }
</style>

<?php $user = $this->session->userdata('username'); ?>

<div class="box" id="print_area">
    <div style="text-align: center;">
        <?php  $this->load->view('admin/head_bangla'); ?>
        <h4>Bill Report of <small>(<?php echo $first_date; ?> - <?php echo $second_date; ?>)</small>
        </h4>
    </div>
    <div class="container-fluid">
        <div class="box-body">
            <div class="table-responsive">
                <?php foreach ($user_ids as $key => $emp) {
                    $employee_info = $this->Xin_model->read_user_info($emp);
                    $data = $this->Reports_model->get_single_bill($emp, $first_date, $second_date, $type, $status);
                    // dd($data);
                    ?>
                    <table class="table table-bordered table-sm compact-table">
                        <tbody>
                            <tr>
                                <th colspan="12" style="background: #e8e8e8;color: blue;font-size: 18px !important;">
                                    <?php echo $employee_info[0]->first_name . ' ' . $employee_info[0]->last_name; ?>
                                </th>
                            </tr>

                            <tr>
                                <th>No.</th>
                                <th>Date</th>
                                <th>Bill Type</th>
                                <th>Number</th>
                                <th>Amount</th>
                                <th>Minutes</th>
                                <th>Packages</th>
                                <th>App. Amount</th>
                                <th>Remarks</th>
                                <th>Hr Note</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>

                            <?php $total = $minutes = $packages = $grand_total = 0;
                            foreach ($data as $key => $rows) {
                                $total += $rows->amount;
                                $minutes += $rows->minutes;
                                $packages += $rows->packages;
                                $grand_total += $rows->approved_amount;
                            ?>

                                <tr id="leave-row-<?php echo $rows->id; ?>">
                                    <td  class=""><?php echo ($key+1); ?></td>
                                    <td  class=""><?php echo date('d M Y',strtotime($rows->created_at)); ?></td>
                                    <td  class=""><?php echo $rows->purpose?></td>
                                    <td  class=""><?php echo '0'.$rows->mobile_no?></td>
                                    <td  class=""><?php echo $rows->amount; ?></td>
                                    <td  id="list_minutes_<?php echo $rows->id; ?>"><?php echo $rows->minutes; ?></td>
                                    <td  id="list_packages_<?php echo $rows->id; ?>"><?php echo $rows->packages; ?></td>
                                    <td  id="list_approved_amount_<?php echo $rows->id; ?>"><?php echo $rows->approved_amount; ?></td>
                                    <td  class=""><?php echo $rows->remarks; ?></td>
                                    <td  id="list_hr_remarks_<?php echo $rows->id; ?>"><?php echo $rows->hr_remarks; ?></td>
                                    <td class="status">
                                        <?php if ($rows->status == 1) {
                                            echo $statss = '<span class="badge badge-warning current_status">Pending</span>';
                                        } elseif ($rows->status == 2) {
                                            echo $statss = '<span class="badge badge-success current_status">Approved</span>';
                                        } elseif ($rows->status == 3) {
                                            echo $statss = '<span class="badge badge-danger current_status">Rejected</span>';
                                        } elseif ($rows->status == 4) {
                                            echo $statss = '<span class="badge badge-primary current_status">Handover</span>';
                                        } else {
                                            echo $statss = '<span class="badge badge-info current_status">First Approval</span>';
                                        } ?>
                                    </td>

                                    <td>
                                        <?php $json = htmlspecialchars(json_encode($rows), ENT_QUOTES, 'UTF-8') ?>
                                        <div class="btn-group"
                                            style="display: flex;flex-direction: column;gap: 8px;align-items: center;">
                                            <?php if ($rows->status != 4) { ?>
                                                <button onclick="edit_row_data(this, <?php echo $json; ?>)"><i class="fa fa-pencil"></i> Edit </button>
                                            <?php } ?>
                                            <div class="dropdown" style="display: inline-block;">

                                                <button class="btn btn-primary btn-sm dropdown-toggle" type="button"
                                                    data-toggle="dropdown"><i class="fa fa-cog"></i> Status
                                                    <span class="caret"></span></button>
                                                <ul class="dropdown-menu">
                                                    <?php if ($user['role_id'] == 1) { ?>
                                                        <li>
                                                            <a href="#" onclick='return bill_status_change(<?= $json ?>, 2, this, <?= $user["role_id"] ?>)'> Approved </a>
                                                        </li>
                                                        <li>
                                                            <a href="#" onclick='return bill_status_change(<?= $json ?>, 3, this, <?= $user["role_id"] ?>)'> Rejected </a>
                                                        </li>
                                                        <li>
                                                            <a href="#" onclick='return bill_status_change(<?= $json ?>, 5, this, <?= $user["role_id"] ?>)'> First Approval </a>
                                                        </li>
                                                        <li>
                                                            <a href="#" onclick='return bill_status_change(<?= $json ?>, 1, this, <?= $user["role_id"] ?>)'> Pending </a>
                                                        </li>
                                                        <li>
                                                            <!-- <a href="#" onclick='return bill_status_change(<?= $json ?>, 4, this, <?= $user["role_id"] ?>)'> Handover </a> -->
                                                            <a href="#" onclick='return ta_handover_petty(<?= $rows->id ?>, 4, this)'> Handover </a>
                                                        </li>

                                                    <?php  } else if ($user['role_id'] == 4 && $rows->status != 4) { ?>
                                                        <li>
                                                            <a href="#" onclick='return bill_status_change(<?= $json ?>, 5, this, <?= $user["role_id"] ?>)'> First Approval </a>
                                                        </li>
                                                        <li>
                                                            <a href="#" onclick='return bill_status_change(<?= $json ?>, 1, this, <?= $user["role_id"] ?>)'> Pending </a>
                                                        </li>
                                                        <li>
                                                            <a href="#" onclick='return bill_status_change(<?= $json ?>, 3, this, <?= $user["role_id"] ?>)'> Rejected </a>
                                                        </li>
                                                    <?php  } else if ($user['role_id'] == 2 && $rows->status == 2) { ?>
                                                        <li>
                                                            <!-- <a href="#" onclick='return bill_status_change(<?= $json ?>, 4, this, <?= $user["role_id"] ?>)'> Handover </a> -->
                                                            <a href="#" onclick='return ta_handover_petty(<?= $rows->id ?>, 4, this)'> Handover </a>
                                                        </li>
                                                    <?php } else { ?>
                                                        <li> &nbsp; No action </li>
                                                    <?php } ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>

                                </tr>
                                <tr class="edit-form-row" id="edit-form-<?php echo $rows->id; ?>" style="display: none;">
                                    <td colspan="12"></td>
                                </tr>
                            <?php } ?>
                            <tr>
                                <td >-</td>
                                <td >-</td>
                                <td >-</td>
                                <td >Total</td>
                                <td ><?php echo $total; ?></td>
                                <td ><?php echo $minutes; ?></td>
                                <td ><?php echo $packages; ?></td>
                                <td ><?php echo $grand_total; ?></td>
                                <td >-</td>
                                <td >-</td>
                                <td >-</td>
                                <td >-</td>
                            </tr>
                        </tbody>
                    </table>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal for TA Handover with Petty Cash -->
<div class="modal fade" id="pettyCashModal" tabindex="-1" role="dialog" aria-labelledby="pettyCashLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pettyCashLabel">Hand Over TA Amounts</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-top: -25px;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="bill_modal_body" style="padding: 0px 15px;">
                <!-- Form will be populated here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveTAPettyCash()">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url(); ?>skin/hrsale_assets/theme_assets/bower_components/jquery/dist/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

<script>
    function ta_handover_petty(id, status, obj) {
        let html = '<form id="TAHandoverForm" style="margin-bottom:-15px;">';

            html += '<input type="hidden" name="bill_id" value="' + id + '">';
            html += '<input type="hidden" name="status" value="' + status + '">';

            html += '<div class="form-group">';
            html += '<label for="pay_method">Pay Method</label>';
            html += '<select class="form-control" id="pay_method" name="pay_method" required>';
            html += '<option value="">Select</option>';
            html += '<option value="Cash">Cash</option>';
            html += '<option value="Bank">Bank</option>';
            html += '<option value="M-Banking">Mobile Banking</option>';
            html += '</select>';
            html += '</div>';

        html += '</form>';

        $('#bill_modal_body').html(html);
        $('#pettyCashModal').data('bill_id', id);
        $('#pettyCashModal').data('row', obj);   // <-- Save the clicked element
        $('#pettyCashModal').modal('show');
    }

    function saveTAPettyCash() {
        var bill_id = $('#pettyCashModal').data('bill_id');
        var obj = $('#pettyCashModal').data('row');   // <-- Get it back
        var formData = $('#TAHandoverForm').serialize();

        $.ajax({
            type: 'POST',
            url: '<?= base_url("new_movement/change_bill_status_petty_cash") ?>',
            data: formData + '&bill_id=' + bill_id,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#pettyCashModal').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'TA amounts updated successfully',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        stt = '<span class="badge badge-primary current_status">Handover</span>';
                        $(obj).closest('tr').find('.status').html(stt);
                    });

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Error updating TA amounts'
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while updating'
                });
            }
        });
    }
</script>

<script>
    var open_edit_form = null;
    function edit_row_data(obj, data) {
        const $tr = $(obj).closest('tr');
        const $editFormRow = $('#edit-form-' + data.id);
        if (open_edit_form) {
            $(open_edit_form).hide();
            $(open_edit_form).prev().show();
        }
        $date = new Date(data.created_at).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric'});
        if (data.type == 3) {
            type = `
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Minutes</label>
                        <input oninput="calculate_amount(${data.id})" type="number" class="form-control" id="minutes_${data.id}" value="${data.minutes}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Packages</label>
                        <input oninput="calculate_amount(${data.id})" type="number" class="form-control" id="packages_${data.id}" value="${data.packages}">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Approved Amount</label>
                        <input readonly type="number" class="form-control" id="approved_amount_${data.id}" value="${data.approved_amount}">
                    </div>
                </div>
            `;
        } else {
            type = `
                <input type="hidden" id="minutes_${data.id}" value="0">
                <input type="hidden" id="packages_${data.id}" value="0">

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Approved Amount</label>
                        <input type="number" class="form-control" id="approved_amount_${data.id}" value="${data.approved_amount}">
                    </div>
                </div>
            `;
        }

        var form_data = `
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Bill Date</label> <br>
                        <label>${$date}</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Bill Type</label> <br>
                        <label>${data.purpose}</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Mobile Number</label> <br>
                        <label>${data.mobile_no}</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Bill Amount</label> <br>
                        <label>${data.amount}</label>
                    </div>
                </div>
            </div>
            <div class="row">

                ${type}

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Employee Remarks</label> <br>
                        <label>${data.remarks}</label>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-10">
                    <div class="form-group">
                        <label>Remarks</label>
                        <textarea class="form-control" id="hr_remarks_${data.id}">${data.hr_remarks}</textarea>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group" style="margin-top: 25px;">
                        <button class="btn btn-success btn-icon" onclick="update_data(${data.id})"><i class="fa fa-save"></i> Save</button>
                        <button class="btn btn-danger btn-icon" onclick="cancel_edit(${data.id})"><i class="fa fa-times"></i> Cancel</button>
                    </div>
                </div>
            </div>
        `;

        $editFormRow.find('td').html(form_data);
        $tr.hide();
        $editFormRow.show();
        open_edit_form = $editFormRow;
    }
</script>

<script>
    function calculate_amount(id) {
        var minutes = parseFloat($('#minutes_' + id).val()) || 0;
        var packages = parseFloat($('#packages_' + id).val()) || 0;
        var total = minutes + packages;
        $('#approved_amount_' + id).val(total);
    }
</script>

<script>
    function cancel_edit(id) {
        $('#edit-form-' + id).hide().prev().show();
        open_edit_form = null;
    }

    function update_data(id) {
        var minutes = $('#minutes_' + id).val();
        var packages = $('#packages_' + id).val();
        var approved_amount = $('#approved_amount_' + id).val();
        var hr_remarks = $('#hr_remarks_' + id).val();

        $.ajax({
            type: "POST",
            url: "<?= base_url('admin/reports/update_bill_request') ?>",
            dataType: "json",   // VERY IMPORTANT
            data: {
                id: id,
                minutes: minutes,
                packages: packages,
                approved_amount: approved_amount,
                hr_remarks: hr_remarks
            },
            success: function (data) {
                if (data.status == true) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Bill data updated successfully!',
                        timer: 5000,
                        showConfirmButton: false
                    });
                    update_value(id, minutes, packages, approved_amount, hr_remarks);
                    cancel_edit(id);
                } else {
                    console.log(data);
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: data.message
                    });
                }
            },
            error: function (xhr, status, error) {
                console.log(xhr.responseText);
            }
        });
    }
</script>

<script>
    function update_value(id, minutes, packages, approved_amount, hr_remarks) {
        $('#list_minutes_' + id).text(minutes);
        $('#list_packages_' + id).text(packages);
        $('#list_approved_amount_' + id).text(approved_amount);
        $('#list_hr_remarks_' + id).text(hr_remarks);
    }
</script>

<script>
    function bill_status_change(val, status, obj, role) {
        const $btn_group = $(obj).closest('.btn-group');
        const $clickedBtn = $(obj);
        // prevent double click
        if ($clickedBtn.data('processing')) return false;
        $clickedBtn.data('processing', true);

        const leaveData = {
            id: val.id,
            status: status
        };

        function showLoader() {
            $btn_group.hide();
            if ($btn_group.next('.loading-gif').length === 0) {
                $btn_group.after(
                    '<img src="<?= base_url("skin/img/loading.gif") ?>" class="loading-gif" style="height:20px;">'
                );
            }
        }
        function hideLoader() {
            $btn_group.show();
            $btn_group.next('.loading-gif').remove();
            $clickedBtn.data('processing', false);
        }

        function sendRequest(extraData = {}) {
            showLoader();
            $.ajax({
                type: "POST",
                url: "<?= base_url('admin/reports/bill_status_change') ?>",
                data: { ...leaveData, ...extraData },
                dataType: "json",
                success: function (response) {
                    if (!response || response.status === false) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: response?.message || 'Something went wrong',
                            timer: 5000,
                            showConfirmButton: false
                        });
                        hideLoader();
                        return;
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 5000,
                            showConfirmButton: false
                        })
                        hideLoader();
                    }
                    updateStatus($btn_group, status);
                    $clickedBtn.data('processing', false);
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: 'Something went wrong. Please try again.',
                        timer: 5000,
                        showConfirmButton: false
                    });
                    hideLoader();
                }
            });
        }

        // Reject case
        if (status == 3) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to reject this Data?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, reject it!'
            }).then((result) => {
                if (!result.isConfirmed) {
                    $clickedBtn.data('processing', false);
                    return;
                }
                Swal.fire({
                    title: 'Why are you rejecting this leave?',
                    input: 'text',
                    inputPlaceholder: 'Enter rejection reason',
                    showCancelButton: true,
                    confirmButtonText: 'Reject',
                    inputValidator: (value) => {
                        if (!value) {
                            return 'Please enter rejection reason';
                        }
                    }
                }).then((inputResult) => {
                    if (!inputResult.isConfirmed) {
                        $clickedBtn.data('processing', false);
                        return;
                    }
                    sendRequest({
                        reason: inputResult.value
                    });
                });
            });
        } else {
            sendRequest();
        }
        return false;
    }

    function updateStatus(btn_group, status) {
        var stext = '';
        if (status == 1) {
            stext = `<span class="badge badge-warning current_status">Pending</span>`;
        } else if (status == 2) {
            stext = `<span class="badge badge-success current_status">Approved</span>`;
        } else if (status == 3) {
            stext = `<span class="badge badge-danger current_status">Rejected</span>`;
        } else if (status == 5) {
            stext = `<span class="badge badge-info current_status">First Approval</span>`;
        } else {
            stext = `<span class="badge badge-primary current_status">Handover</span>`;
        }

        var tr = $(btn_group).closest('tr');
        tr.find('.status').html(stext);

        $(btn_group).show();
        $(btn_group).next('.loading-gif').remove();
    }
</script>
