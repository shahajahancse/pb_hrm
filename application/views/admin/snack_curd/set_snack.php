<?php
$session = $this->session->userdata('username');
$get_animate = $this->Xin_model->get_content_animate();
$user_info = $this->Xin_model->read_user_info($session['user_id']);
$role_id = isset($user_info[0]->user_role_id) ? (int)$user_info[0]->user_role_id : (isset($session['role_id']) ? (int)$session['role_id'] : 0);
$is_admin = ($role_id == 1);
?>

<style>
.snack-card {
    border-radius: 6px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    background: #fff;
    margin-bottom: 25px;
}
.snack-header {
    padding: 14px 20px;
    border-bottom: 1px solid #eef2f5;
    background: #fafbfc;
    border-radius: 6px 6px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.snack-header h3 {
    margin: 0;
    font-size: 17px;
    font-weight: 600;
    color: #333;
}
.snack-body {
    padding: 20px;
}
.badge-active {
    background-color: #28a745;
    color: #fff;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 12px;
    display: inline-block;
}
.badge-inactive {
    background-color: #6c757d;
    color: #fff;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 12px;
    display: inline-block;
}
.table-responsive {
    overflow-x: visible !important;
}
@media (max-width: 767px) {
    .table-responsive {
        overflow-x: auto !important;
    }
}
.dropdown-menu {
    border-radius: 4px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    border: 1px solid #e1e6eb;
    min-width: 140px;
    padding: 5px 0;
}
.dropdown-menu > li > a {
    padding: 8px 16px;
    font-size: 13px;
    color: #333;
    font-weight: 500;
    display: block;
    transition: all 0.15s ease;
}
.dropdown-menu > li > a:hover {
    background-color: #f1f5f9;
    color: #1a73e8;
}
.dropdown-menu > li > a i {
    margin-right: 8px;
    width: 14px;
    text-align: center;
}
.dropdown-menu > li > a.text-danger:hover {
    background-color: #fef2f2;
    color: #dc2626 !important;
}
.help-calc-text {
    font-size: 11px;
    color: #888;
    margin-top: 3px;
}
</style>

<!-- Flash Messages -->
<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible" id="flash_message">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <i class="fa fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('warning')): ?>
    <div class="alert alert-danger alert-dismissible" id="flash_message1">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <i class="fa fa-exclamation-triangle"></i> <?php echo $this->session->flashdata('warning'); ?>
    </div>
<?php endif; ?>

<!-- Form Box: Add / Edit Snack Rate Setting (Admin Only) -->
<?php if ($is_admin): ?>
<div class="box box-primary <?php echo $get_animate; ?>" id="package_form_box">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-coffee text-primary"></i> <span id="form_title_text">Add New Snack Rate Setting</span>
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" title="Collapse">
                <i class="fa fa-minus"></i>
            </button>
        </div>
    </div>
    <div class="box-body">
        <form id="settingForm" class="form-horizontal" autocomplete="off">
            <input type="hidden" name="id" id="setting_id" value="">

            <div class="row">
                <!-- Day Name -->
                <div class="col-md-2 col-sm-6">
                    <div class="form-group" style="margin-left: 0; margin-right: 0;">
                        <label for="day_name" class="control-label">Day <span class="text-danger">*</span></label>
                        <select class="form-control" name="day_name" id="day_name" required>
                            <option value="All Days" selected>All Days</option>
                            <option value="Saturday">Saturday</option>
                            <option value="Sunday">Sunday</option>
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday">Friday</option>
                        </select>
                        <div class="help-calc-text">Select day or All Days</div>
                    </div>
                </div>

                <!-- Snack Name -->
                <div class="col-md-3 col-sm-6">
                    <div class="form-group" style="margin-left: 0; margin-right: 0;">
                        <label for="snack_name" class="control-label">Snack Name <span class="text-danger">*</span></label>
                        <input type="text" maxlength="127" class="form-control" name="snack_name" id="snack_name" placeholder="e.g. Singara / Somosa / Cake" required>
                        <div class="help-calc-text">Specific snack item name</div>
                    </div>
                </div>

                <!-- Snack Rate Amount -->
                <div class="col-md-2 col-sm-6">
                    <div class="form-group" style="margin-left: 0; margin-right: 0;">
                        <label for="amount" class="control-label">Snack Rate (TK) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" class="form-control" name="amount" id="amount" placeholder="e.g. 50.00" required>
                        <div class="help-calc-text">Company carries 100% cost</div>
                    </div>
                </div>

                <!-- Effective Date -->
                <div class="col-md-3 col-sm-6">
                    <div class="form-group" style="margin-left: 0; margin-right: 0;">
                        <label for="date" class="control-label">Effective Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="date" id="date" value="<?= date('Y-m-d') ?>" required>
                        <div class="help-calc-text">Date from which rate applies</div>
                    </div>
                </div>

                <!-- Status -->
                <div class="col-md-2 col-sm-6">
                    <div class="form-group" style="margin-left: 0; margin-right: 0;">
                        <label for="status" class="control-label">Status <span class="text-danger">*</span></label>
                        <select class="form-control" name="status" id="status" required>
                            <option value="1" selected>Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <div class="help-calc-text">Only active rates are used</div>
                    </div>
                </div>
            </div>

            <div class="row" style="margin-top: 15px;">
                <div class="col-md-12 text-right">
                    <button type="button" class="btn btn-default" id="btn_cancel_edit" style="display: none; margin-right: 5px;">
                        <i class="fa fa-times"></i> Cancel Edit
                    </button>
                    <button type="submit" class="btn btn-primary" id="btn_save_setting">
                        <i class="fa fa-check"></i> <span id="save_btn_text">Save Setting</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- List of Snack Settings -->
<div class="box box-info <?php echo $get_animate; ?>">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-list text-info"></i> Snack Rate Settings History
        </h3>
    </div>
    <div class="box-body table-responsive">
        <table class="table table-bordered table-striped table-hover" id="settings_table">
            <thead>
                <tr class="active">
                    <th style="width: 50px; text-align: center;">SL</th>
                    <th>Day</th>
                    <th>Snack Name</th>
                    <th>Snack Rate (TK)</th>
                    <th>Effective Date</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center;">Created At</th>
                    <?php if ($is_admin): ?>
                    <th style="width: 120px; text-align: center;">Action</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($settings)): ?>
                    <?php foreach ($settings as $key => $row): ?>
                        <tr>
                            <td style="text-align: center; font-weight: bold;"><?= $key + 1 ?></td>
                            <td>
                                <span class="badge" style="font-size: 12px; font-weight: 600; background-color: #0288d1; color: #fff; padding: 4px 8px; border-radius: 4px;">
                                    <i class="fa fa-calendar-o"></i> <?= htmlspecialchars(!empty($row->day_name) ? $row->day_name : 'All Days') ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($row->snack_name)): ?>
                                    <?= htmlspecialchars($row->snack_name) ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong style="font-size: 15px; color: #0177bc;">
                                    <?= number_format($row->amount, 2) ?> TK
                                </strong>
                            </td>
                            <td>
                                <i class="fa fa-calendar-check-o text-muted"></i>
                                <?= date('d M, Y', strtotime($row->date)) ?>
                            </td>
                            <td style="text-align: center;">
                                <?php if ($row->status == 1): ?>
                                    <span class="badge-active"><i class="fa fa-check-circle"></i> Active</span>
                                <?php else: ?>
                                    <span class="badge-inactive"><i class="fa fa-times-circle"></i> Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: center; color: #777;">
                                <?= (!empty($row->created_at)) ? date('d-m-Y h:i A', strtotime($row->created_at)) : '-' ?>
                            </td>
                            <?php if ($is_admin): ?>
                            <td style="text-align: center;">
                                <div class="dropdown">
                                    <button class="btn btn-default btn-xs dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 4px 10px; border-radius: 4px;">
                                        Action <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-right">
                                        <li>
                                            <a href="javascript:void(0);" onclick="edit_setting(<?= $row->id ?>)">
                                                <i class="fa fa-pencil text-primary"></i> Edit
                                            </a>
                                        </li>
                                        <?php if ($row->status != 1): ?>
                                        <li>
                                            <a href="javascript:void(0);" onclick="activate_setting(<?= $row->id ?>)">
                                                <i class="fa fa-check text-success"></i> Set Active
                                            </a>
                                        </li>
                                        <?php endif; ?>
                                        <li role="separator" class="divider"></li>
                                        <li>
                                            <a href="javascript:void(0);" onclick="delete_setting(<?= $row->id ?>)" class="text-danger">
                                                <i class="fa fa-trash text-danger"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= $is_admin ? 8 : 7 ?>" style="text-align: center; color: #999; padding: 25px;">
                            <i class="fa fa-info-circle fa-2x"></i><br>No Snack Rate Settings Found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
var existingSettings = <?php 
    $existing_arr = array();
    if (!empty($settings)) {
        foreach ($settings as $s) {
            $existing_arr[] = array(
                'id' => (int)$s->id,
                'day_name' => !empty($s->day_name) ? $s->day_name : 'All Days'
            );
        }
    }
    echo json_encode($existing_arr); 
?>;

$(document).ready(function() {
    // Form submission (Add / Edit)
    $('#settingForm').on('submit', function(e) {
        e.preventDefault();

        var snack_name = ($('#snack_name').val() || '').trim();
        var amount = $('#amount').val().trim();
        var date = $('#date').val().trim();
        var day_name = $('#day_name').val().trim();
        var current_id = $('#setting_id').val().trim();

        if (snack_name === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Snack Name Required',
                text: 'Please enter snack name.'
            });
            $('#snack_name').focus();
            return false;
        }

        if (amount === '' || parseFloat(amount) <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Amount',
                text: 'Please enter a valid snack rate amount.'
            });
            $('#amount').focus();
            return false;
        }

        if (date === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Date Required',
                text: 'Please select an effective date.'
            });
            $('#date').focus();
            return false;
        }

        // Duplicate Day validation check
        var isDuplicate = existingSettings.some(function(item) {
            return item.day_name === day_name && (!current_id || item.id != current_id);
        });

        if (isDuplicate) {
            Swal.fire({
                icon: 'warning',
                title: 'Duplicate Day Error',
                text: "Setting for '" + day_name + "' already exists! Duplicate days are not allowed. Please edit the existing entry."
            });
            return false;
        }

        var formData = $(this).serialize();
        $('#btn_save_setting').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: '<?= site_url("admin/snack_curd/save_snack_setting") ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(res) {
                $('#btn_save_setting').prop('disabled', false).html('<i class="fa fa-check"></i> <span id="save_btn_text">Save Setting</span>');
                if (res.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: res.message,
                        timer: 1500,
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
                $('#btn_save_setting').prop('disabled', false).html('<i class="fa fa-check"></i> <span id="save_btn_text">Save Setting</span>');
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Something went wrong while saving setting.'
                });
            }
        });
    });

    // Cancel edit
    $('#btn_cancel_edit').on('click', function() {
        reset_form();
    });
});

function edit_setting(id) {
    $.ajax({
        url: '<?= site_url("admin/snack_curd/get_snack_setting_ajax/") ?>' + id,
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data && data.id) {
                $('#setting_id').val(data.id);
                $('#day_name').val(data.day_name || 'All Days');
                $('#snack_name').val(data.snack_name || '');
                $('#amount').val(data.amount);
                $('#date').val(data.date);
                $('#status').val(data.status);

                $('#form_title_text').text('Edit Snack Rate Setting #' + data.id);
                $('#save_btn_text').text('Update Setting');
                $('#btn_cancel_edit').show();

                $('html, body').animate({
                    scrollTop: $("#package_form_box").offset().top - 70
                }, 400);
            }
        }
    });
}

function reset_form() {
    $('#setting_id').val('');
    $('#day_name').val('All Days');
    $('#snack_name').val('');
    $('#amount').val('');
    $('#date').val('<?= date("Y-m-d") ?>');
    $('#status').val('1');

    $('#form_title_text').text('Add New Snack Rate Setting');
    $('#save_btn_text').text('Save Setting');
    $('#btn_cancel_edit').hide();
}

function activate_setting(id) {
    Swal.fire({
        title: 'Activate Setting?',
        text: 'Are you sure you want to set this rate as Active?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, activate!'
    }).then(function(result) {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= site_url("admin/snack_curd/activate_snack_setting/") ?>' + id,
                type: 'POST',
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Activated',
                            text: res.message,
                            timer: 1200,
                            showConfirmButton: false
                        }).then(function() {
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

function delete_setting(id) {
    Swal.fire({
        title: 'Delete Setting?',
        text: 'This will permanently remove this rate setting record.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete!'
    }).then(function(result) {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= site_url("admin/snack_curd/delete_snack_setting/") ?>' + id,
                type: 'POST',
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted',
                            text: res.message,
                            timer: 1200,
                            showConfirmButton: false
                        }).then(function() {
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
</script>
