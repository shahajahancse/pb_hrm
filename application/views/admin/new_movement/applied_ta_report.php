
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet"
    href="<?php echo base_url(); ?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>skin/hrsale_assets/css/hrsale/xin_hrsale_custom.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style type="text/css">
    .box-tools {
        margin-right: -5px !important;
    }

    .table-sm td,
    .table-sm th {
        padding: .6rem .8rem !important;
        font-size: 12px !important;
        border-color: #f0f2f5;
    }

    .compact-table {
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        border-radius: 12px;
        margin-bottom: 30px;
        background-color: #ffffff;
    }

    .compact-table tbody tr:hover {
        background-color: #f8faff;
        transition: background-color 0.3s ease-in-out;
    }

    .compact-table thead th {
        background-color: #f0f2f5;
        color: #495057;
        font-weight: 600;
        border-bottom: 2px solid #e9ecef;
        letter-spacing: 0.05em;
    }

    .btn-icon {
        padding: .4rem .8rem;
        font-size: .85rem;
        line-height: 1.5;
        border-radius: .3rem;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .btn-icon:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .edit-form-row td {
        padding: 20px !important;
        background-color: #fdfdfd;
        border: 1px solid #eee;
        border-radius: 8px;
    }

    .form-group label {
        font-weight: 600;
        color: #495057;
        margin-bottom: .5rem;
    }

    .form-control {
        border: 1px solid #ced4da;
        border-radius: .25rem;
        padding: .5rem .75rem;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.075);
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-control:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 .2rem rgba(0, 123, 255, .25);
    }

    /* New styles for card-like structure */
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        overflow: hidden;
        background-color: #ffffff;
    }

    .card-header {
        background: linear-gradient(135deg, #6dd5ed 0%, #2193b0 100%);
        border-bottom: none;
        padding: 1.5rem 2rem;
        color: #ffffff;
        font-weight: 700;
        font-size: 1.2em;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
    }

    .card-body {
        padding: 0;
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
    .dropdown-menu li a,
    .dropdown-toggle {
        cursor: pointer;
    }
</style>

<style>
    .search-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: -10px;
        overflow: hidden;
        background-color: #ffffff;
        margin-top: 0px;
    }
    .container-center{
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .container-center .col-md-4{
        padding-right: 5px;
        padding-left: 5px;
    }
    .select2-container--default .select2-selection--single, .select2-selection .select2-selection--single
    {
        height: 30px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #444;
        line-height: 30px;
        padding-left: 10px !important;
    }
    .form-mod {
        margin-bottom: 0px !important;
    }
    .form-mod label {
        margin-bottom: -1rem !important;
    }
</style>

<?php $user = $this->session->userdata('username'); ?>

<div class="box" id="print_area">
    <div style="text-align: center;">
        <?php $this->load->view('admin/head_bangla'); ?>
        <h4>TA Report</h4>
        <small><?php echo date('d M, Y', strtotime($start_date)); ?> - <?php echo date('d M, Y', strtotime($end_date)); ?></small>
    </div>

    <?php $employees = $this->db->where('user_role_id', 3)->where_not_in('status', [2,3])->get('xin_employees')->result(); ?>

    <div class="search-card">
        <div class="container-center">
            <div class="col-md-4">
                <div class="form-group form-mod">
                    <label for="employee_id">Employee</label>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <select class="form-control select2" id="employee_id" name="employee_id" style="flex:1;">
                            <option value="">Select Employee</option>
                            <?php foreach ($employees as $value) { ?>
                                <option value="<?= $value->user_id ?>">
                                    <?= $value->first_name . ' ' . $value->last_name ?>
                                </option>
                            <?php } ?>
                        </select>

                        <div>
                            <form action="<?php echo base_url('new_movement/applied_ta_report');?>" method="post">
                            <input type="hidden" name="start_date" value="<?= $start_date ?>">
                            <input type="hidden" name="end_date" value="<?= $end_date ?>">
                            <input type="hidden" name="ta_status" value="<?= $status ?>">
                            <input type="hidden" name="emp_ids" value="<?= $emp_ids ?>">
                            <input type="hidden" name="excel" value="1">
                            <button  type="submit" class="btn btn-primary" style="margin-top: 15px; border: 0; cursor:pointer;" alt="XLS Export"> XLS Export </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" id="start_date" value="<?= $start_date ?>">
        <input type="hidden" id="end_date" value="<?= $end_date ?>">
        <input type="hidden" id="status" value="<?= $status ?>">
    </div>

    <div class="container-fluid">
        <div class="box-body" id="applied_ta_report_ajax">
            <div class="table-responsive">
                <?php $this->load->model('New_movement_model'); ?>
                <?php  foreach ($reports as $key => $main) { ?>
                    <?php
                        $serial = 1;  // global counter
                        $grand_apply_ta = 0;
                        $grand_modify_ta = 0;
                        $emp_id = array($main->employee_id);
                        $values = $this->New_movement_model->get_report_ta($start_date,$end_date,$emp_id,$status);
                    ?>
                    <table class="table table-bordered table-sm compact-table">
                        <!-- HEADER -->
                        <thead>
                            <tr>
                                <th colspan="17" style="background:#e8e8e8; color:blue; font-size:18px;">
                                   Name : <?= $main->first_name . ' ' . $main->last_name ?>
                                </th>
                            </tr>

                            <tr>
                                <th>Sl</th>
                                <th>Date</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Travel Remark</th>
                                <th>Type</th>
                                <th>From Location</th>
                                <th>To Location</th>
                                <th>Transport</th>
                                <th>Applied TA</th>
                                <th>Approved TA</th>
                                <th>TA Note</th>
                                <th>Meeting Purpose</th>
                                <th>Hr Remarks</th>
                                <th>Admin Remarks</th>
                                <th>Status</th>
                                <th style="width: 7%">Action</th>
                            </tr>
                        </thead>

                        <?php foreach ($values as $m => $value): ?>
                        <tbody>
                            <?php
                                $records = $this->New_movement_model->single_ta_travel($value->id);
                                // Total rowspan calculate
                                $totalRows = 0;
                                foreach ($records as $r){
                                    $tt = $this->New_movement_model->single_travel_expense($r->id);
                                    $totalRows += max(count($tt),1);
                                }
                                $printedStatus = false;
                            ?>
                            <?php foreach($records as $row): ?>
                                <?php
                                    $travels = $this->New_movement_model->single_travel_expense($row->id);
                                    if(empty($travels)){
                                        $travels = [null];
                                    }
                                    $rowspan = count($travels);
                                ?>

                                <?php foreach($travels as $i => $travel): ?>
                                    <tr>
                                        <?php if($i==0): ?>
                                            <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                                <?= $serial++ ?>
                                            </td>

                                            <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                                <?= date('d-m-Y',strtotime($row->created_at)) ?>
                                            </td>

                                            <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                                <?= date('h:i A',strtotime($row->start_time)) ?>
                                            </td>

                                            <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                                <?= date('h:i A',strtotime($row->end_time)) ?>
                                            </td>

                                            <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                                <?= $row->notes ?>
                                            </td>

                                            <?php if ($value->type == 2) { ?>
                                                <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                                    <?php if (!empty($value->start_photo)) {
                                                        $file = 'uploads/movements/'. $value->start_photo;
                                                    ?>
                                                        <a href="<?= base_url($file) ?>" download="<?= basename($file) ?>">
                                                            Manual
                                                        </a>
                                                    <?php } else { ?>
                                                        Manual
                                                    <?php } ?>
                                                </td>

                                                <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                                    <span> <?= $row->from_location ?> </span>
                                                </td>

                                                <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                                    <span> <?= $row->to_location ?> </span>
                                                </td>
                                            <?php } else { ?>
                                                <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                                    <?= 'Online' ?>
                                                </td>

                                                <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                                    <span class="location-text"
                                                        data-lat="<?= $row->start_lat ?>"
                                                        data-lng="<?= $row->start_lng ?>">
                                                        Loading...
                                                    </span>
                                                </td>

                                                <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                                    <span class="location-text"
                                                        data-lat="<?= $row->end_lat ?>"
                                                        data-lng="<?= $row->end_lng ?>">
                                                        Loading...
                                                    </span>
                                                </td>
                                            <?php } ?>
                                        <?php endif; ?>

                                        <td>
                                            <?= $travel ? $travel->transport_type : '' ?>
                                        </td>
                                        <td>
                                            <?= $travel ? $travel->amount : '' ?>
                                        </td>
                                        <td>
                                            <?= $travel ? $travel->approve_amount : '' ?>
                                        </td>
                                        <td>
                                            <?= $travel ? $travel->note : '' ?>
                                        </td>

                                        <?php
                                            if($travel){
                                                $grand_apply_ta += $travel->amount;
                                                $grand_modify_ta += $travel->approve_amount;
                                            }
                                        ?>

                                        <?php if(!$printedStatus): ?>

                                        <?php
                                            if ($value->ta_status == 'paid'){
                                                $t_status='Approved';
                                            } elseif($value->ta_status=='approved'){
                                                $t_status='First Approved';
                                            } else {
                                                $t_status=$value->ta_status;
                                            }
                                        ?>


                                        <td rowspan="<?= $totalRows ?>" style="vertical-align:middle">
                                            <?= $value->purpose ?>
                                        </td>
                                        <td rowspan="<?= $totalRows ?>" style="vertical-align:middle">
                                            <?= $value->hr_note ?>
                                        </td>
                                        <td rowspan="<?= $totalRows ?>" style="vertical-align:middle">
                                            <?= $value->ta_admin_note ?>
                                        </td>
                                        <td class="status" rowspan="<?= $totalRows ?>" style="vertical-align:middle">
                                            <?= $t_status ?>
                                        </td>
                                        <td rowspan="<?= $totalRows ?>" style="vertical-align:middle;width:7%;">
                                            <div class="btn-group">
                                                <?php if($value->ta_status!='handed_over'): ?>
                                                <button class="btn btn-info btn-sm" onclick="edit_ta_amt(this,<?= $value->id ?>)"> Edit </button>
                                                <?php endif; ?>

                                                <br><br>

                                                <div class="dropdown">
                                                    <button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown"> Status </button>

                                                    <ul class="dropdown-menu">
                                                        <?php if(!in_array($user['role_id'], [2,7])): ?>
                                                        <li> <a onclick="ta_status_change(<?= $value->id ?>,'approved',this)">
                                                        Forward </a>
                                                        </li>
                                                        <?php endif; ?>

                                                        <?php if(in_array($user['role_id'], [1, 2,7])): ?>
                                                            <li> <a onclick="ta_status_change(<?= $value->id ?>,'paid',this)"> Approved </a> </li>

                                                            <li> <a onclick="ta_handover_petty(<?= $value->id ?>,'handed_over',this)"> Handed Over </a> </li>

                                                            <!-- <li> <a onclick="ta_status_change(<?= $value->id ?>,'handed_over',this)"> Handed Over </a> </li> -->
                                                        <?php endif; ?>

                                                        <?php if(!in_array($user['role_id'], [2,7])): ?>
                                                        <li> <a onclick="ta_status_change(<?= $value->id ?>,'rejected',this)"> Rejected </a>
                                                        </li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>

                                        <?php $printedStatus=true; ?>

                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>
                        <?php endforeach; ?>
                        <tfoot>
                            <tr style="background:#e8e8e8;">
                                <th colspan="9">Total TA: </th>
                                <th ><?= $grand_apply_ta ?></th>
                                <th ><?= $grand_modify_ta ?></th>
                                <th colspan="6"></th>
                            </tr>
                        </tfoot>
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
            <div class="modal-body" id="ta_modal_body" style="padding: 0px 15px;">
                <!-- Form will be populated here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveTAPettyCash()">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Edit TA Amounts -->
<div class="modal fade" id="editTAModal" tabindex="-1" role="dialog" aria-labelledby="editTAModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editTAModalLabel">Edit TA Amounts</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-top: -25px;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modalBody" style="padding: 0px 15px;">
                <!-- Form will be populated here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveTAAmounts()">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?php echo base_url(); ?>skin/hrsale_assets/vendor/jquery/jquery-3.2.1.min.js"></script>

<script src="<?php echo base_url(); ?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $('#employee_id').on('select2:select', function (e) {
        var employee_id = e.params.data.id;
        var start_date = $('#start_date').val();
        var end_date = $('#end_date').val();
        var ta_status = $('#ta_status').val();

        $.ajax({
            url: "<?= base_url('new_movement/applied_ta_report_ajax') ?>",
            type: "POST",
            data: {
                start_date : start_date,
                end_date : end_date,
                ta_status : ta_status,
                employee_id: employee_id
            },
            success: function (response) {
                $('#applied_ta_report_ajax').html(response);
            }
        });
    });
</script>

<script>
    $(document).ready(function () {
        $('#employee_id').select2({
            placeholder: "Select Employee",
            allowClear: true,
            width: '90%'
        });
    });
</script>

<script>
    function ta_handover_petty(id, status, obj) {
        let html = '<form id="TAHandoverForm" style="margin-bottom:-15px;">';

            html += '<input type="hidden" name="ta_id" value="' + id + '">';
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

        $('#ta_modal_body').html(html);
        $('#pettyCashModal').data('ta_id', id);
        $('#pettyCashModal').modal('show');
    }

    function saveTAPettyCash() {
        var ta_id = $('#pettyCashModal').data('ta_id');
        var formData = $('#TAHandoverForm').serialize();
        $('#pettyCashModal').modal('hide');

        $.ajax({
            type: 'POST',
            url: '<?= base_url("new_movement/change_ta_status_petty_cash") ?>',
            data: formData + '&ta_id=' + ta_id,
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
                        location.reload();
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
    function edit_ta_amt(btn, id) {
        // Fetch TA data via AJAX
        $.ajax({
            type: 'POST',
            url: '<?= base_url("new_movement/edit_ta_amt") ?>',
            data: { id: id },
            dataType: 'json',
            success: function(result) {
                let html = '<form id="editTAForm" style="margin-bottom: -15px;">';
                data = result.data; // actual TA records
                role = result.role; // user's role
                if (data && data.length > 0) {
                    html += '<table class="table table-sm table-bordered" style="margin-bottom: -15px;">';
                    html += '<thead style="background-color: #007bff; color: white;">';
                    html += '<tr>';
                    html += '<th>Transport Type</th>';
                    html += '<th>Applied Amount</th>';
                    html += '<th>Approved Amount</th>';
                    html += '</tr>';
                    html += '</thead>';
                    html += '<tbody>';

                    data.forEach(function(item, idx) {
                        html += '<tr>';
                        html += '<td><strong>' + (item.transport_type || '') + '</strong></td>';
                        html += '<td>';
                        html += '<input type="hidden" name="expense_id[]" value="' + item.id + '">';
                        html += (item.amount || '0.00');
                        html += '</td>';
                        html += '<td>';
                        html += '<input type="number" class="form-control form-control-sm" name="approve_amount[]" value="' + (item.approve_amount || '0.00') + '" step="0.01">';
                        html += '</td>';
                        html += '</tr>';
                    });

                    // remark row
                    if (role == 1) {
                        remarkss = result.move.ta_admin_note;
                    } else {
                        remarkss = result.move.hr_note;
                    }

                    html += '<tr>';
                    html += '<td colspan="4">';
                    html += '<label for="ta_remarks" style="font-weight: 600; margin-bottom: 10px; display: block;"><strong>Remarks:</strong></label>';
                    html += '<textarea id="ta_remarks" name="ta_remarks" class="form-control" rows="3" placeholder="Enter any remarks or notes..." style="width: 100%;">' + (remarkss || '') + '</textarea>';
                    html += '</td>';
                    html += '</tr>';

                    html += '</tbody>';
                    html += '</table>';
                } else {
                    html += '<div class="alert alert-info">No records found</div>';
                }

                html += '</form>';

                $('#modalBody').html(html);
                $('#editTAModal').data('ta_id', id);
                $('#editTAModal').modal('show');
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load TA details'
                });
            }
        });
    }

    function saveTAAmounts() {
        var ta_id = $('#editTAModal').data('ta_id');
        var formData = $('#editTAForm').serialize();
        var remarks = $('#ta_remarks').val();

        $.ajax({
            type: 'POST',
            url: '<?= base_url("new_movement/update_ta_amounts") ?>',
            data: formData + '&ta_id=' + ta_id + '&remarks=' + encodeURIComponent(remarks),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#editTAModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'TA amounts updated successfully',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        location.reload();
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
    function ta_status_change(id, status, el) {
        // event.preventDefault();
        var $btn_group = $(el).closest('.btn-group');

        if (status == 'rejected') {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to reject this leave?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, reject it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: `Why are you refusing this TA ? Please tell the reason so they don't make this mistake again`,
                        input: 'text',
                        showCancelButton: true,
                        confirmButtonText: 'Reject',
                    }).then((inputResult) => {
                        if (inputResult.isConfirmed) {
                            var why = inputResult.value;
                            if (!why) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Please enter why you are rejecting this TA',
                                });
                                return false;
                            }

                            $btn_group.hide();
                            $btn_group.after('<img src="<?= base_url('skin/img/loading.gif') ?>" class="loading-gif" style="height: 20px;">');
                            $.ajax({
                                type: "POST",
                                url: "<?= base_url('new_movement/ta_status_change') ?>",
                                data: {
                                    id: id,
                                    status: status,
                                    reason: why
                                },
                                success: function (data) {
                                    if (data == 'error') {
                                        alert('Something went wrong');
                                        $btn_group.show();
                                        $btn_group.next('.loading-gif').remove();
                                    } else {
                                        updateStatus($btn_group, id, status);
                                    }
                                },
                                error: function (xhr, status, error) {
                                }
                            });
                        }
                    });
                }
            });
        } else {
            $btn_group.hide();
            $btn_group.after('<img src="<?= base_url('skin/img/loading.gif') ?>" class="loading-gif" style="height: 20px;">');
            $.ajax({
                type: "POST",
                url: "<?= base_url('new_movement/ta_status_change') ?>",
                data: {
                    id: id,
                    status: status
                },
                success: function (data) {
                    if (data == 'error') {
                        alert('Something went wrong');
                        $btn_group.show();
                        $btn_group.next('.loading-gif').remove();
                    } else {
                        updateStatus($btn_group, id, status);
                    }
                },
                error: function (xhr, status, error) {
                }
            });
        }
    }

    function updateStatus(btn_group, id, status) {
        if (status == 'approved') {
            sta = 'First Approval';
        } else if (status == 'paid') {
            sta = 'Approved';
        } else {
            sta = status;
        }
        var tr = $(btn_group).closest('tr');
        tr.find('.status').html(sta);
        $(btn_group).show();
        $(btn_group).next('.loading-gif').remove();
    }
</script>

<script>
    // simple in-memory cache
    const addressCache = {};

    // delay helper
    function delay(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    // fetch single address with cache
    async function getAddress(lat, lng) {
        const key = lat + ',' + lng;

        // return from cache if exists
        if (addressCache[key]) {
            return addressCache[key];
        }

        try {
            const res = await fetch(
                `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`,
                {
                    headers: {
                        'User-Agent': 'my-app-demo' // required
                    }
                }
            );

            const data = await res.json();

            let address = "Unknown";

            if (data && data.display_name) {
                address = data.display_name
                    .split(',')
                    .slice(0, 3)
                    .join(',');
            }

            // store in cache
            addressCache[key] = address;

            return address;

        } catch (err) {
            return "Error";
        }
    }

    // main function
    async function fetchAddresses() {
        const elements = document.querySelectorAll('.location-text');

        for (const el of elements) {
            const lat = el.dataset.lat;
            const lng = el.dataset.lng;

            // validation
            if (!lat || !lng || lat == 0 || lng == 0) {
                el.innerText = "Unknown";
                continue;
            }

            // loading text
            el.innerText = "Loading...";

            // get address
            const address = await getAddress(lat, lng);

            // update UI
            el.innerText = address;

            // ⏳ IMPORTANT: wait 1 second (avoid 429)
            await delay(1000);
        }
    }

    // run after page load
    document.addEventListener("DOMContentLoaded", function () {
        fetchAddresses();
    });
</script>
