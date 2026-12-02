<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<style>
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
    .badge-secondary {
        background-color: #6c757d;
        color: #fff;
    }
</style>

<!-- Early Out Request Form -->
<div class="card animated fadeInLeft">
    <div class="card-body">
        <h4>Early Out Request Form</h4><hr>
        <?php $attributes = array('id' => 'early-out-form', 'autocomplete' => 'off', 'class' => 'm-b-1 add');?>
        <?php echo form_open('admin/attendance/early_out_add', $attributes);?>
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Date <span class="text-danger">*</span></label>
                        <input type="date" name="attendance_date" id="attendance_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Early Leaving Time <span class="text-danger">*</span></label>
                        <input type="time" name="early_leaving" id="early_leaving" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Remarks / Reason <span class="text-danger">*</span></label>
                        <textarea name="early_out_cmt" class="form-control" rows="2" placeholder="Enter remarks/reason for early out" required></textarea>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary" style="margin-top:28px">Submit</button>
                    </div>
                </div>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>

<!-- Flash Messages -->
<div class="<?php echo $get_animate;?>" style="width:100%">
    <?php if($this->session->flashdata('success')):?>
        <div class="alert alert-success flash_message" style="text-align: center; padding: 10px;">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <?php echo $this->session->flashdata('success');?>
        </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('delete')):?>
        <div class="alert alert-danger flash_message" style="text-align: center; padding: 10px;">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <?php echo $this->session->flashdata('delete');?>
        </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')):?>
        <div class="alert alert-danger flash_message" style="text-align: center; padding: 10px;">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <?php echo $this->session->flashdata('error');?>
        </div>
    <?php endif; ?>
</div>

<!-- Early Out Request List -->
<div class="card animated fadeInLeft">
    <div class="card-header">
        <h4 class="card-title">Early Out Request List</h4>
    </div>
    <div class="card-body">
        <div class="box_datatable table-responsive">
            <table class="datatables-demo table table-striped table-bordered" id="early_out_table">
                <thead>
                    <tr>
                        <th>Sl.</th>
                        <th>Employee</th>
                        <th>Attendance Date</th>
                        <th>Early Leaving Time</th>
                        <th>Clock In</th>
                        <th>Clock Out</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>HR Remarks</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($requests)) { ?>
                        <?php foreach($requests as $i => $row){ ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td>
                                    <?php 
                                        if(!empty($row->first_name)) {
                                            echo $row->first_name . ' ' . $row->last_name;
                                            if(!empty($row->emp_code)) { echo ' ('.$row->emp_code.')'; }
                                        } else {
                                            echo 'N/A';
                                        }
                                    ?>
                                </td>
                                <td><?php echo date('d-m-Y', strtotime($row->attendance_date)); ?></td>
                                <td>
                                    <?php 
                                        if(!empty($row->early_leaving)) {
                                            echo date('h:i A', strtotime($row->early_leaving));
                                        } else {
                                            echo '-';
                                        }
                                    ?>
                                </td>
                                <td><?php echo !empty($row->clock_in) ? date('h:i A', strtotime($row->clock_in)) : '-'; ?></td>
                                <td><?php echo !empty($row->clock_out) ? date('h:i A', strtotime($row->clock_out)) : '-'; ?></td>
                                <td>
                                    <?php if($row->early_out_status == 0){ ?>
                                        <span class="badge badge-warning">Pending</span>
                                    <?php } else if($row->early_out_status == 1){ ?>
                                        <span class="badge badge-success">Approved</span>
                                    <?php } else if($row->early_out_status == 2){ ?>
                                        <span class="badge badge-danger">Rejected</span>
                                    <?php } else { ?>
                                        <span class="badge badge-secondary">Normal</span>
                                    <?php } ?>
                                </td>
                                <td><?php echo htmlspecialchars($row->early_out_cmt ? $row->early_out_cmt : '-'); ?></td>
                                <td><?php echo htmlspecialchars($row->hr_remarks ? $row->hr_remarks : '-'); ?></td>
                                <td>
                                    <?php 
                                        $ref_time = !empty($row->attendance_date) ? $row->attendance_date : $row->early_out_created_at;
                                        $can_act = ($row->attendance_date >= date('Y-m-d')) && ((time() - strtotime($ref_time)) <= 86400);
                                        if($can_act){ 
                                    ?>
                                        <button type="button" class="btn btn-sm btn-info" onclick="openEditModal(<?php echo $row->id ? $row->id : $row->time_attendance_id; ?>, '<?php echo addslashes($row->early_out_cmt); ?>', '<?php echo $row->early_leaving; ?>', '<?php echo addslashes($row->hr_remarks ? $row->hr_remarks : ''); ?>', <?php echo (int)$row->early_out_status; ?>)">
                                            <i class="fa fa-pencil"></i> Edit / Action
                                        </button>
                                        <a href="<?php echo site_url('admin/attendance/early_out_delete/'.($row->id ? $row->id : $row->time_attendance_id)); ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this Early Out request?');">
                                            <i class="fa fa-trash"></i> Delete
                                        </a>
                                    <?php } else { ?>
                                        <span class="badge badge-secondary" title="Actions locked for past dates or after 24 hours">
                                            <i class="fa fa-lock"></i> Locked
                                        </span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="10" class="text-center">No early out requests found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editEarlyOutModal" tabindex="-1" role="dialog" aria-labelledby="editEarlyOutModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editEarlyOutModalLabel"><?php echo $is_admin ? 'Edit / Action Early Out Request' : 'Edit Early Out Request'; ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php echo form_open('admin/attendance/early_out_update', array('id' => 'edit-early-out-form')); ?>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id" value="">
                    <input type="hidden" name="time_attendance_id" id="edit_time_attendance_id" value="">
                    <input type="hidden" id="edit_orig_status" value="0">
                    
                    <?php if($is_admin) { ?>
                        <div class="form-group">
                            <label>Status <span class="text-danger">*</span></label>
                            <select name="status" id="edit_status" class="form-control">
                                <option value="0">Pending</option>
                                <option value="1">Approved</option>
                                <option value="2">Rejected</option>
                            </select>
                        </div>
                    <?php } ?>

                    <div class="form-group">
                        <label>Early Leaving Time <span class="text-danger">*</span></label>
                        <input type="time" name="early_leaving" id="edit_early_leaving" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Remarks / Reason <span class="text-danger">*</span></label>
                        <textarea name="early_out_cmt" id="edit_early_out_cmt" class="form-control" rows="2" required></textarea>
                    </div>

                    <?php if($is_admin) { ?>
                        <div class="form-group">
                            <label>HR Remarks <span class="text-danger">*</span></label>
                            <textarea name="hr_remarks" id="edit_hr_remarks" class="form-control" rows="2" placeholder="HR comments/remarks required when changing status"></textarea>
                        </div>
                    <?php } else { ?>
                        <div class="form-group" id="user_hr_remarks_view" style="display:none;">
                            <label>HR Remarks</label>
                            <p class="form-control-static text-info" id="user_hr_remarks_text"></p>
                        </div>
                    <?php } ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<script>
    function openEditModal(id, cmt, time, hrRemarks = '', status = 0) {
        $('#edit_id').val(id);
        $('#edit_time_attendance_id').val(id);
        $('#edit_orig_status').val(status);
        if ($('#edit_status').length) {
            $('#edit_status').val(status);
        }
        $('#edit_early_out_cmt').val(cmt);
        $('#edit_early_leaving').val(time);
        if ($('#edit_hr_remarks').length) {
            $('#edit_hr_remarks').val(hrRemarks);
        } else if ($('#user_hr_remarks_view').length) {
            if (hrRemarks && hrRemarks.trim() !== '') {
                $('#user_hr_remarks_text').text(hrRemarks);
                $('#user_hr_remarks_view').show();
            } else {
                $('#user_hr_remarks_view').hide();
            }
        }
        $('#editEarlyOutModal').modal('show');
    }

    $(document).ready(function(){
        function hideFlashMessages() {
            $(".flash_message").fadeOut("slow");
        }
        setTimeout(hideFlashMessages, 4000);

        $('#edit-early-out-form').on('submit', function(e) {
            var isAdmin = <?php echo $is_admin ? 'true' : 'false'; ?>;
            if (isAdmin && $('#edit_status').length) {
                var status = $('#edit_status').val();
                var origStatus = $('#edit_orig_status').val();
                var hrRemarks = $.trim($('#edit_hr_remarks').val());
                if (status != origStatus && (status == '1' || status == '2') && hrRemarks === '') {
                    alert('HR Remarks / Comment is mandatory when changing status.');
                    e.preventDefault();
                    return false;
                }
            }
        });
    });
</script>
