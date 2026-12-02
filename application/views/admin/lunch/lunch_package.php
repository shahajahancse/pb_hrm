<?php
$session = $this->session->userdata('username');
$get_animate = $this->Xin_model->get_content_animate();
?>

<style>
.lunch-card {
    border-radius: 6px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    background: #fff;
    margin-bottom: 25px;
}
.lunch-header {
    padding: 14px 20px;
    border-bottom: 1px solid #eef2f5;
    background: #fafbfc;
    border-radius: 6px 6px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.lunch-header h3 {
    margin: 0;
    font-size: 17px;
    font-weight: 600;
    color: #333;
}
.lunch-body {
    padding: 20px;
}
.readonly-calc {
    background-color: #f7f9fa !important;
    cursor: not-allowed;
    color: #555;
    font-weight: 600;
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

<!-- Form Box: Add / Edit Lunch Package -->
<div class="box box-primary <?php echo $get_animate; ?>" id="package_form_box">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-cutlery text-primary"></i> <span id="form_title_text">Add New Lunch Package</span>
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse" title="Collapse">
                <i class="fa fa-minus"></i>
            </button>
        </div>
    </div>
    <div class="box-body">
        <form id="packageForm" class="form-horizontal" autocomplete="off">
            <input type="hidden" name="id" id="package_id" value="">

            <div class="row">
                <!-- Per Meal Cost -->
                <div class="col-md-4 col-sm-6">
                    <div class="form-group" style="margin-left: 0; margin-right: 0;">
                        <label for="per_mil" class="control-label">Per Meal Cost (TK) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-money"></i></span>
                            <input type="number" step="0.01" min="0" class="form-control common" name="per_mil" id="per_mil" placeholder="e.g. 110.00" required>
                        </div>
                        <div class="help-calc-text">Total cost for one meal</div>
                    </div>
                </div>

                <!-- Office Percentage -->
                <div class="col-md-4 col-sm-6">
                    <div class="form-group" style="margin-left: 0; margin-right: 0;">
                        <label for="office_give_percent" class="control-label">Office Share (%) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" step="0.01" min="0" max="100" class="form-control common" name="office_give_percent" id="office_give_percent" placeholder="e.g. 50" required>
                            <span class="input-group-addon">%</span>
                        </div>
                        <div class="help-calc-text">Percentage covered by company</div>
                    </div>
                </div>

                <!-- Employee Percentage -->
                <div class="col-md-4 col-sm-6">
                    <div class="form-group" style="margin-left: 0; margin-right: 0;">
                        <label for="stuf_give_percent" class="control-label">Employee Share (%)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" class="form-control common readonly-calc" name="stuf_give_percent" id="stuf_give_percent" placeholder="Auto calculated" readonly>
                            <span class="input-group-addon">%</span>
                        </div>
                        <div class="help-calc-text">Automatically: 100 - Office %</div>
                    </div>
                </div>

                <!-- Office TK -->
                <div class="col-md-4 col-sm-6">
                    <div class="form-group" style="margin-left: 0; margin-right: 0;">
                        <label for="office_give_tk" class="control-label">Office TK</label>
                        <div class="input-group">
                            <span class="input-group-addon">TK</span>
                            <input type="number" step="0.01" class="form-control common readonly-calc" name="office_give_tk" id="office_give_tk" placeholder="Auto calculated" readonly>
                        </div>
                        <div class="help-calc-text">Automatically: (Per Meal &times; Office %) &divide; 100</div>
                    </div>
                </div>

                <!-- Employee TK -->
                <div class="col-md-4 col-sm-6">
                    <div class="form-group" style="margin-left: 0; margin-right: 0;">
                        <label for="stuf_give_tk" class="control-label">Employee TK</label>
                        <div class="input-group">
                            <span class="input-group-addon">TK</span>
                            <input type="number" step="0.01" class="form-control common readonly-calc" name="stuf_give_tk" id="stuf_give_tk" placeholder="Auto calculated" readonly>
                        </div>
                        <div class="help-calc-text">Automatically: Per Meal - Office TK</div>
                    </div>
                </div>

                <!-- Effective Date -->
                <div class="col-md-4 col-sm-6">
                    <div class="form-group" style="margin-left: 0; margin-right: 0;">
                        <label for="effective_date" class="control-label">Effective Date <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            <input type="date" class="form-control" name="effective_date" id="effective_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="help-calc-text">Date from which this package applies</div>
                    </div>
                </div>

                <!-- Status -->
                <div class="col-md-4 col-sm-6">
                    <div class="form-group" style="margin-left: 0; margin-right: 0;">
                        <label for="status" class="control-label">Status <span class="text-danger">*</span></label>
                        <select class="form-control" name="status" id="status" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <div class="help-calc-text">Active package will be used for calculation</div>
                    </div>
                </div>

                <!-- Form Buttons -->
                <div class="col-md-8 col-sm-6" style="margin-top: 25px;">
                    <button type="submit" class="btn btn-primary" id="save_btn">
                        <i class="fa fa-check"></i> <span id="save_btn_text">Save Package</span>
                    </button>
                    <button type="button" class="btn btn-default" id="cancel_btn" style="display:none;" onclick="resetForm()">
                        <i class="fa fa-times"></i> Cancel Edit
                    </button>
                    <button type="button" class="btn btn-default" onclick="resetForm()">
                        <i class="fa fa-refresh"></i> Reset
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Table Box: Lunch Package List -->
<div class="box box-info <?php echo $get_animate; ?>">
    <div class="box-header with-border">
        <h3 class="box-title">
            <i class="fa fa-list-alt text-info"></i> Lunch Package List
        </h3>
        <div class="box-tools pull-right">
            <span class="label label-primary" style="font-size: 12px; padding: 5px 10px;">
                Total <?= count($packages) ?> Packages
            </span>
        </div>
    </div>
    <div class="box-body">
        <div class="table-responsive">
            <table class="datatables-demo table table-striped table-bordered table-hover" id="lunch_package_table" style="width: 100%;">
                <thead>
                    <tr class="active">
                        <th class="text-center" style="width: 40px;">#</th>
                        <th class="text-center" style="width: 120px;">Effective Date</th>
                        <th class="text-center" style="width: 110px;">Per Meal (TK)</th>
                        <th class="text-center" style="width: 160px;">Office Share</th>
                        <th class="text-center" style="width: 160px;">Employee Share</th>
                        <th class="text-center" style="width: 90px;">Status</th>
                        <th class="text-center" style="width: 110px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($packages)): ?>
                        <?php foreach ($packages as $index => $row): ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td class="text-center" data-order="<?= $row->effective_date ?>">
                                    <i class="fa fa-calendar-check-o text-muted"></i>
                                    <strong><?= date('d M, Y', strtotime($row->effective_date)) ?></strong>
                                    <br><small class="text-muted">(<?= $row->effective_date ?>)</small>
                                </td>
                                <td class="text-center">
                                    <span style="font-size: 15px; font-weight: bold; color: #2c3e50;">
                                        <?= number_format((float)$row->permeal, 2) ?> TK
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="text-primary" style="font-weight: 600;">
                                        <?= number_format((float)$row->office_givepercent, 2) ?>%
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        <?= number_format((float)$row->office_give_tk, 2) ?> TK
                                    </small>
                                </td>
                                <td class="text-center">
                                    <span class="text-success" style="font-weight: 600;">
                                        <?= number_format((float)$row->stuf_give_percent, 2) ?>%
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        <?= number_format((float)$row->stuf_give_tk, 2) ?> TK
                                    </small>
                                </td>
                                <td class="text-center">
                                    <?php if ($row->status == 1): ?>
                                        <span class="badge-active">
                                            <i class="fa fa-check-circle"></i> Active
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-inactive">
                                            <i class="fa fa-clock-o"></i> Inactive
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Action <span class="caret"></span>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-right">
                                            <li>
                                                <a href="javascript:void(0);" onclick='editPackage(<?= htmlspecialchars(json_encode($row), ENT_QUOTES, "UTF-8") ?>)'>
                                                    <i class="fa fa-pencil text-info"></i> Edit
                                                </a>
                                            </li>
                                            <?php if ($row->status != 1): ?>
                                                <li>
                                                    <a href="<?= base_url('admin/lunch/activate_lunch_package/' . $row->id); ?>" onclick="return confirm('Are you sure you want to set this lunch package as Active?');">
                                                        <i class="fa fa-check text-success"></i> Set Active
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                            <li role="separator" class="divider"></li>
                                            <li>
                                                <a href="<?= base_url('admin/lunch/delete_lunch_package/' . $row->id); ?>" onclick="return confirm('Are you sure you want to delete this lunch package?');" class="text-danger">
                                                    <i class="fa fa-trash text-danger"></i> Delete
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted" style="padding: 20px;">
                                No lunch packages found. Add one above!
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Auto calculation logic
function calculatePackage() {
    var perMil = parseFloat($('#per_mil').val()) || 0;
    var officePercent = parseFloat($('#office_give_percent').val()) || 0;

    if (officePercent > 100) {
        officePercent = 100;
        $('#office_give_percent').val(100);
    } else if (officePercent < 0) {
        officePercent = 0;
        $('#office_give_percent').val(0);
    }

    var stufPercent = (100 - officePercent);
    var officeTk = (perMil * officePercent) / 100;
    var stufTk = perMil - officeTk;

    $('#stuf_give_percent').val(stufPercent.toFixed(2));
    $('#office_give_tk').val(officeTk.toFixed(2));
    $('#stuf_give_tk').val(stufTk.toFixed(2));
}

// Bind live input changes
$('#per_mil, #office_give_percent').on('input change keyup', calculatePackage);

// Edit function: Populates the form with existing row data
function editPackage(row) {
    if (typeof row === 'string') {
        row = JSON.parse(row);
    }

    $('#package_id').val(row.id);
    $('#per_mil').val(row.permeal);
    $('#office_give_percent').val(row.office_givepercent);
    $('#stuf_give_percent').val(row.stuf_give_percent);
    $('#office_give_tk').val(row.office_give_tk);
    $('#stuf_give_tk').val(row.stuf_give_tk);
    $('#effective_date').val(row.effective_date);
    $('#status').val(row.status);

    // Update UI for Edit mode
    $('#form_title_text').html('<i class="fa fa-pencil text-warning"></i> Edit Lunch Package (ID #' + row.id + ')');
    $('#save_btn_text').text('Update Package');
    $('#save_btn').removeClass('btn-primary').addClass('btn-success');
    $('#cancel_btn').show();

    // Ensure calculation is refreshed
    calculatePackage();

    // Smooth scroll to form
    $('html, body').animate({
        scrollTop: $('#package_form_box').offset().top - 70
    }, 400);

    // Focus on per meal
    $('#per_mil').focus();
}

// Reset form to Add mode
function resetForm() {
    $('#package_id').val('');
    $('#packageForm')[0].reset();
    $('#effective_date').val('<?= date('Y-m-d') ?>');
    $('#status').val('1');
    $('#stuf_give_percent').val('');
    $('#office_give_tk').val('');
    $('#stuf_give_tk').val('');

    $('#form_title_text').text('Add New Lunch Package');
    $('#save_btn_text').text('Save Package');
    $('#save_btn').removeClass('btn-success').addClass('btn-primary');
    $('#cancel_btn').hide();
}

// Form Submission via AJAX
$(document).ready(function() {
    // Hide flash messages after 4 seconds
    setTimeout(function() {
        $('#flash_message, #flash_message1').slideUp(500);
    }, 4000);

    // Initialize DataTable if plugin is available
    if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#lunch_package_table')) {
        $('#lunch_package_table').DataTable({
            "order": [[ 1, "desc" ]],
            "pageLength": 25,
            "language": {
                "search": "Filter Packages:"
            }
        });
    }

    // Submit form
    $('#packageForm').on('submit', function(event) {
        event.preventDefault();

        // Calculate values before submitting
        calculatePackage();

        var formData = $(this).serialize();
        var submitBtn = $('#save_btn');
        var originalBtnHtml = submitBtn.html();

        submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: '<?= base_url("admin/lunch/add_lunch_pak") ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                submitBtn.prop('disabled', false).html(originalBtnHtml);

                if (response && response.status === 'success') {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(response.message || 'Operation successful!');
                    } else {
                        alert(response.message || 'Operation successful!');
                    }
                    setTimeout(function() {
                        location.reload();
                    }, 700);
                } else {
                    var errorMsg = response && response.message ? response.message : 'Error processing request.';
                    if (typeof toastr !== 'undefined') {
                        toastr.error(errorMsg);
                    } else {
                        alert(errorMsg);
                    }
                }
            },
            error: function(xhr, status, error) {
                submitBtn.prop('disabled', false).html(originalBtnHtml);
                console.error(error);
                if (typeof toastr !== 'undefined') {
                    toastr.error('Server error occurred. Please check console or try again.');
                } else {
                    alert('Server error occurred. Please try again.');
                }
            }
        });
    });
});
</script>