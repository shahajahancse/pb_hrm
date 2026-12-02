<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Lifecycle 360 Report — <?php echo htmlspecialchars((!empty($profile->first_name) ? $profile->first_name : '') . ' ' . (!empty($profile->last_name) ? $profile->last_name : '')); ?></title>
    <link rel="stylesheet" href="<?php echo base_url();?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url();?>skin/hrsale_assets/theme_assets/bower_components/font-awesome/css/font-awesome.min.css">
    <style>
        body { background-color: #ffffff; font-family: 'Segoe UI', Arial, sans-serif; color: #000000; font-weight: normal; padding-bottom: 50px; }
        .top-action-bar { background: #0f172a; color: #fff; padding: 12px 24px; position: sticky; top: 0; z-index: 1000; display: flex; align-items: center; justify-content: flex-end; }
        .report-section { margin-top: 24px; }
        .header-title { color: #000000; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px; border-bottom: 1px solid #000000; padding-bottom: 8px; font-size: 15px; }
        .table-custom { width: 100%; border-collapse: collapse; margin-top: 12px; }
        .table-custom th { background: #f1f5f9; color: #000000; font-size: 12px; font-weight: bold; text-align: center; padding: 1px 1px; border: 1px solid #cbd5e1; white-space: nowrap; }
        .table-custom td { font-size: 12.5px; padding: 1px 1px; border: 1px solid #cbd5e1; vertical-align: middle; color: #000000; font-weight: normal; }
        .table-custom td.text-center { white-space: nowrap; }
        .table-custom tr:nth-child(even) { background-color: #f8fafc; }
        .info-label { font-weight: normal; color: #000000; font-size: 12px; width: 160px; background-color: #f8fafc; white-space: nowrap; }
        .info-val { font-weight: normal; color: #000000; font-size: 13px; white-space: nowrap; }

        @media print { .top-action-bar { display: none; } body { background: #fff; } }
    </style>
</head>
<body>

<div class="top-action-bar">
    <div>
        <a href="<?php echo site_url('admin/reports/export_employee_lifecycle/' . $user_id); ?>" class="btn btn-success btn-sm" style="font-weight:normal; background:#059669; border:none; padding:8px 18px; border-radius:4px; margin-right:8px;">
            <i class="fa fa-file-excel-o"></i> Export to Excel
        </a>
        <button onclick="window.print();" class="btn btn-primary btn-sm" style="font-weight:normal; background:#0177bc; border:none; padding:8px 18px; border-radius:4px;">
            <i class="fa fa-print"></i> Print Report
        </button>
    </div>
</div>

<div class="container" style="max-width:1250px;">
    
    <!-- Profile & Header Section -->
    <div class="report-section">
        <div style="display: flex; gap: 20px; align-items: flex-start;">
            <div style="flex: 0 0 auto; margin-top: 10px;">
                <?php 
                  $img_src = (!empty($profile->profile_picture) && file_exists('./uploads/profile/'.$profile->profile_picture)) 
                             ? base_url('uploads/profile/'.$profile->profile_picture) 
                             : base_url('uploads/profile/default.png');
                ?>
                <img src="<?php echo $img_src; ?>" alt="Profile" style="width: 120px; height: 120px; object-fit: cover; border: 1px solid #cbd5e1; border-radius: 4px;" />
            </div>
            <div style="flex: 1 1 auto;">
                <h3 style="font-weight:bold; color:#000000; margin-top:0; margin-bottom:4px;"><?php echo htmlspecialchars((!empty($profile->first_name) ? $profile->first_name : '') . ' ' . (!empty($profile->last_name) ? $profile->last_name : '')); ?></h3>
                <p style="font-size:13.5px; color:#000000; margin-bottom:12px;">
                   <b>  <?php echo htmlspecialchars(!empty($profile->designation_name) ? $profile->designation_name : 'N/A'); ?></b> | <b> <?php echo htmlspecialchars(!empty($profile->department_name) ? $profile->department_name : 'N/A'); ?> </b>
                </p>

                <table class="table table-bordered" style="margin: 0;">
                    <tbody>
                        <tr>
                            <td class="info-label" style="width:15%;">Joining Date</td>
                            <td class="info-val" style="width:35%;"><?php echo htmlspecialchars($joining_date); ?></td>
                            <td class="info-label" style="width:15%;">Status</td>
                            <td class="info-val" style="width:35%;"><?php echo (!empty($profile->is_active) && $profile->is_active == 1) ? 'Active' : 'Inactive'; ?></td>
                        </tr>   
                        <tr>
                            <td class="info-label">Current Basic (BDT)</td>
                            <td class="info-val"><?php echo round((float)(!empty($profile->basic_salary) ? $profile->basic_salary : 0), 2); ?></td>
                            <td class="info-label">Service Duration</td>
                            <td class="info-val"><?php echo count($yearly_att); ?> Years</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Personal & Official Details -->
    <div class="report-section">
        <div class="header-title"> Personal &amp; Official Information</div>
        <table class="table table-bordered" style="margin:0;">
            <tbody>
                <tr>
                    <td class="info-label">Employee Code</td>
                    <td class="info-val"><?php echo htmlspecialchars(!empty($profile->employee_id) ? $profile->employee_id : 'N/A'); ?></td>
                    <td class="info-label">Full Name</td>
                    <td class="info-val"><?php echo htmlspecialchars((!empty($profile->first_name) ? $profile->first_name : '') . ' ' . (!empty($profile->last_name) ? $profile->last_name : '')); ?></td>
                </tr>
                <tr>
                    <td class="info-label">Father's Name</td>
                    <td class="info-val"><?php echo htmlspecialchars(!empty($profile->father_name) ? $profile->father_name : 'N/A'); ?></td>
                    <td class="info-label">Mother's Name</td>
                    <td class="info-val"><?php echo htmlspecialchars(!empty($profile->mother_name) ? $profile->mother_name : 'N/A'); ?></td>
                </tr>
                <tr>
                    <td class="info-label">Date of Birth</td>
                    <td class="info-val"><?php echo htmlspecialchars(!empty($profile->date_of_birth) ? $profile->date_of_birth : 'N/A'); ?></td>
                    <td class="info-label">Gender / Blood Group</td>
                    <td class="info-val"><?php echo htmlspecialchars(!empty($profile->gender) ? $profile->gender : 'N/A'); ?> / <?php echo htmlspecialchars(!empty($profile->blood_group) ? $profile->blood_group : 'N/A'); ?></td>
                </tr>
                <tr>
                    <td class="info-label">Contact Number</td>
                    <td class="info-val"><?php
                        $disp_email = !empty($profile->email) ? $profile->email : (!empty($profile->personal_email) ? $profile->personal_email : 'N/A');
                        if (!empty($profile->email) && !empty($profile->personal_email) && strtolower(trim($profile->email)) !== strtolower(trim($profile->personal_email))) {
                            $disp_email .= ' / ' . $profile->personal_email;
                        }
                        echo htmlspecialchars(!empty($profile->contact_no) ? $profile->contact_no : 'N/A');
                    ?></td>
                    <td class="info-label">NID</td>
                    <td class="info-val"><?php echo htmlspecialchars(!empty($profile->national_id) ? $profile->national_id : (!empty($profile->nid) ? $profile->nid : 'N/A')); ?></td>
                </tr>
                <tr>
                    <td class="info-label">Personal Email</td>
                    <td class="info-val"><?php echo htmlspecialchars(!empty($profile->personal_email) ? $profile->personal_email : 'N/A'); ?></td>
                    <td class="info-label">Office Email</td>
                    <td class="info-val"><?php echo htmlspecialchars(!empty($profile->email) ? $profile->email : 'N/A'); ?></td>
                </tr>
                <tr>
                    <td class="info-label">Present Address</td>
                    <td class="info-val"><?php echo htmlspecialchars(!empty($profile->address) ? $profile->address : 'N/A'); ?></td>
                    <td class="info-label">Permanent Address</td>
                    <td class="info-val"><?php echo htmlspecialchars(!empty($profile->per_address) ? $profile->per_address : (!empty($profile->permanent_address) ? $profile->permanent_address : 'N/A')); ?></td>
                </tr>
            </tbody>
        </table>
    </div>


    <!-- Emergency Contact Information -->
    <div class="report-section">
        <div class="header-title"> Emergency Contact Information</div>
        <table class="table table-bordered" style="margin:0;">
            <tbody>
                <?php if (!empty($emergency_contacts)): ?>
                    <?php foreach ($emergency_contacts as $c_idx => $c_row): ?>
                        <tr>
                            <td class="info-label">Full Name</td>
                            <td class="info-val"><?php echo htmlspecialchars(!empty($c_row->contact_name) ? $c_row->contact_name : 'N/A'); ?></td>
                            <td class="info-label">Relationship</td>
                            <td class="info-val"><?php echo htmlspecialchars(!empty($c_row->relation) ? $c_row->relation : 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="info-label">Phone No</td>
                            <td class="info-val"><?php echo htmlspecialchars(!empty($c_row->mobile_phone) ? $c_row->mobile_phone : (!empty($c_row->work_phone) ? $c_row->work_phone : 'N/A')); ?></td>
                            <td class="info-label">Address</td>
                            <td class="info-val"><?php echo htmlspecialchars(!empty($c_row->address_1) ? $c_row->address_1 : 'N/A'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td class="info-label">Full Name</td>
                        <td class="info-val">N/A</td>
                        <td class="info-label">Relationship</td>
                        <td class="info-val">N/A</td>
                    </tr>
                    <tr>
                        <td class="info-label">Phone No</td>
                        <td class="info-val">N/A</td>
                        <td class="info-label">Address</td>
                        <td class="info-val">N/A</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Yearly Attendance Summary -->
    <div class="report-section">
        <div class="header-title">Yearly Attendance Summary (Joining Date to Current Date)</div>
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Year</th>
                    <th>Period Range</th>
                    <th>Total Days</th>
                    <th>Working Days</th>
                    <th>Present</th>
                    <th>Absent</th>
                    <th>Late</th>
                    <th>Leave</th>
                    <th>Weekly Off / Holiday</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($yearly_att)): foreach ($yearly_att as $yr => $row): ?>
                <tr>
                    <td class="text-center"><?php echo $yr; ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($row['period']); ?></td>
                    <td class="text-center"><?php echo $row['total_days']; ?></td>
                    <td class="text-center"><?php echo $row['working_days']; ?></td>
                    <td class="text-center" style="color:#000000;"><?php echo $row['present']; ?></td>
                    <td class="text-center" style="color:#000000;"><?php echo $row['absent']; ?></td>
                    <td class="text-center" style="color:#000000;"><?php echo $row['late']; ?></td>
                    <td class="text-center" style="color:#000000;"><?php echo $row['leave']; ?></td>
                    <td class="text-center"><?php echo $row['weekly_off'] + $row['holiday']; ?></td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Salary History -->
    <div class="report-section">
        <div class="header-title">Payroll &amp; Salary History (Net Salary)</div>
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Year</th>
                        <th>Jan</th>
                        <th>Feb</th>
                        <th>Mar</th>
                        <th>Apr</th>
                        <th>May</th>
                        <th>Jun</th>
                        <th>Jul</th>
                        <th>Aug</th>
                        <th>Sep</th>
                        <th>Oct</th>
                        <th>Nov</th>
                        <th>Dec</th>
                        <th>Total Net Salary</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($salary_history)): foreach ($salary_history as $sal): ?>
                    <tr>
                        <td class="text-center"><?php echo htmlspecialchars(!empty($sal->year) ? $sal->year : ($sal->payment_date ?: 'N/A')); ?></td>
                        <td class="text-center"><?php echo (!empty($sal->months['01']) && $sal->months['01'] > 0) ? round($sal->months['01'], 2) : '-'; ?></td>
                        <td class="text-center"><?php echo (!empty($sal->months['02']) && $sal->months['02'] > 0) ? round($sal->months['02'], 2) : '-'; ?></td>
                        <td class="text-center"><?php echo (!empty($sal->months['03']) && $sal->months['03'] > 0) ? round($sal->months['03'], 2) : '-'; ?></td>
                        <td class="text-center"><?php echo (!empty($sal->months['04']) && $sal->months['04'] > 0) ? round($sal->months['04'], 2) : '-'; ?></td>
                        <td class="text-center"><?php echo (!empty($sal->months['05']) && $sal->months['05'] > 0) ? round($sal->months['05'], 2) : '-'; ?></td>
                        <td class="text-center"><?php echo (!empty($sal->months['06']) && $sal->months['06'] > 0) ? round($sal->months['06'], 2) : '-'; ?></td>
                        <td class="text-center"><?php echo (!empty($sal->months['07']) && $sal->months['07'] > 0) ? round($sal->months['07'], 2) : '-'; ?></td>
                        <td class="text-center"><?php echo (!empty($sal->months['08']) && $sal->months['08'] > 0) ? round($sal->months['08'], 2) : '-'; ?></td>
                        <td class="text-center"><?php echo (!empty($sal->months['09']) && $sal->months['09'] > 0) ? round($sal->months['09'], 2) : '-'; ?></td>
                        <td class="text-center"><?php echo (!empty($sal->months['10']) && $sal->months['10'] > 0) ? round($sal->months['10'], 2) : '-'; ?></td>
                        <td class="text-center"><?php echo (!empty($sal->months['11']) && $sal->months['11'] > 0) ? round($sal->months['11'], 2) : '-'; ?></td>
                        <td class="text-center"><?php echo (!empty($sal->months['12']) && $sal->months['12'] > 0) ? round($sal->months['12'], 2) : '-'; ?></td>
                        <td class="text-center" style="color:#000000;"><?php echo round((float)($sal->net_salary ?: 0), 2); ?></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="14" class="text-center text-muted">No salary records logged for this employee.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Leave Summary & Applications -->
    <div class="report-section">
        <?php 
            $first_lv = !empty($leave_summary) ? reset($leave_summary) : null;
            $total_sl_val = $first_lv ? (float)$first_lv->total_sl : 0;
            $total_el_val = $first_lv ? (float)$first_lv->total_el : 0;
        ?>
        <div class="header-title">Leave Summary &amp; Applications (Total Sick Leave: <?php echo $total_sl_val; ?>, Total Earn Leave: <?php echo $total_el_val; ?>)</div>
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Year</th>
                    <th>Use SL Leave</th>
                    <th>Use EL Leave</th>
                    <th>Balance SL</th>
                    <th>Balance EL</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($leave_summary)): foreach ($leave_summary as $lv): ?>
                <tr>
                    <td class="text-center"><?php echo htmlspecialchars(!empty($lv->year) ? $lv->year : 'N/A'); ?></td>
                    <td class="text-center" style="color:#000000;"><?php echo (float)(!empty($lv->used_sl) ? $lv->used_sl : 0); ?></td>
                    <td class="text-center" style="color:#000000;"><?php echo (float)(!empty($lv->used_el) ? $lv->used_el : 0); ?></td>
                    <td class="text-center" style="color:#000000;"><?php echo (float)(!empty($lv->balance_sl) ? $lv->balance_sl : 0); ?></td>
                    <td class="text-center" style="color:#000000;"><?php echo (float)(!empty($lv->balance_el) ? $lv->balance_el : 0); ?></td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="5" class="text-center text-muted">No leave summary recorded for this employee.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Promotions & Increments -->
    <div class="report-section">
        <div class="header-title">Promotions &amp; Increments</div>
        <table class="table-custom">
            <thead>
                <tr>
                    <th class="text-center" style="width:60px;">SL. No.</th>
                    <th class="text-center">Year</th>
                    <th class="text-center">Type</th>
                    <th class="text-center">Previous Salary</th>
                    <th class="text-center">Inc. Amount</th>
                    <th class="text-center">New Salary</th>
                    <th>Description / Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($promotions)): $sl = 1; foreach ($promotions as $prm): ?>
                <tr>
                    <td class="text-center"><?php echo $sl++; ?></td>
                    <td class="text-center"><?php echo htmlspecialchars(!empty($prm->year) ? $prm->year : (!empty($prm->promotion_date) ? date('Y', strtotime($prm->promotion_date)) : 'N/A')); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars(!empty($prm->promotion_title) ? $prm->promotion_title : 'N/A'); ?></td>
                    <td class="text-center"><?php echo !empty($prm->old_salary) ? round((float)$prm->old_salary, 2) : '0.00'; ?></td>
                    <td class="text-center" style="color:#000000;"><?php echo isset($prm->inc_amount) && $prm->inc_amount > 0 ?  round((float)$prm->inc_amount, 2) : (isset($prm->inc_amount) ? round((float)$prm->inc_amount, 2) : '0.00'); ?></td>
                    <td class="text-center"><?php echo !empty($prm->new_salary) ? round((float)$prm->new_salary, 2) : '0.00'; ?></td>
                    <td><?php echo htmlspecialchars(!empty($prm->description) ? $prm->description : 'N/A'); ?></td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="7" class="text-center text-muted">No promotion / increment records logged for this employee.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Transfer History -->
    <div class="report-section">
        <div class="header-title">Transfer History</div>
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Transfer Date</th>
                    <th>Department</th>
                    <th>Location</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($transfers)): foreach ($transfers as $tr): ?>
                <tr>
                    <td class="text-center"><?php echo htmlspecialchars(!empty($tr->transfer_date) ? $tr->transfer_date : 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars(!empty($tr->department_name) ? $tr->department_name : 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars(!empty($tr->location_name) ? $tr->location_name : 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars(!empty($tr->description) ? $tr->description : 'N/A'); ?></td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="4" class="text-center text-muted">No transfer history records logged for this employee.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Advance Salary & Loans -->
    <div class="report-section">
        <div class="header-title">Advance Salary &amp; Loans</div>
        <table class="table-custom">
            <thead>
                <tr>
                    <th class="text-center">Created Date</th>
                    <th class="text-center">Advance Amount (BDT)</th>
                    <th class="text-center">Monthly Deduction (BDT)</th>
                    <th class="text-center">Installments</th>
                    <th class="text-center">Status</th>
                    <th style="text-align:left; padding-left:6px;">Reason / Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($loans)): foreach ($loans as $ln): ?>
                <?php 
                  $ln_status = (int)$ln->status;
                  if ($ln_status == 2 || $ln_status == 4) {
                      $ln_class = 'label-success';
                      $ln_txt   = 'Approved';
                  } elseif ($ln_status == 3) {
                      $ln_class = 'label-danger';
                      $ln_txt   = 'Rejected';
                  } else {
                      $ln_class = 'label-warning';
                      $ln_txt   = 'Pending';
                  }
                  $inst_str = !empty($ln->total_installments) ? $ln->total_installments . ' Month(s)' : '1 Month';
                ?>
                <tr>
                    <td class="text-center"><?php echo htmlspecialchars(!empty($ln->created_at) ? date('Y-m-d', strtotime($ln->created_at)) : 'N/A'); ?></td>
                    <td class="text-center"><?php echo round((float)(!empty($ln->advance_amount) ? $ln->advance_amount : 0), 2); ?></td>
                    <td class="text-center"><?php echo round((float)(!empty($ln->monthly_deduction) ? $ln->monthly_deduction : 0), 2); ?></td>
                    <td class="text-center"><?php echo $inst_str; ?></td>
                    <td class="text-center"><span class="label <?php echo $ln_class; ?>"><?php echo $ln_txt; ?></span></td>
                    <td style="padding-left:6px;"><?php echo htmlspecialchars(!empty($ln->reason) ? $ln->reason : 'N/A'); ?></td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6" class="text-center text-muted">No advance salary or loan records found for this employee.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Using Device List -->
    <div class="report-section">
        <div class="header-title">Using Device List</div>
        <table class="table-custom">
            <thead>
                <tr>
                    <th class="text-center" style="width:50px;">SL. No.</th>
                    <th style="width:180px; text-align:left; padding-left:6px;">Device Name / ID</th>
                    <th style="width:140px; text-align:left; padding-left:6px;">Category</th>
                    <th style="width:140px; text-align:left; padding-left:6px;">Model</th>
                    <th class="text-center" style="width:130px;">Assigned Date</th>
                    <th style="text-align:left; padding-left:6px;">Specification / Details</th>
                    <th style="width:150px; text-align:left; padding-left:6px;">Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($using_devices)): $dev_sl = 1; foreach ($using_devices as $dev): ?>
                <?php
                    $short_name = !empty($dev->cat_short_name) ? strtoupper(trim($dev->cat_short_name)) : '';
                    $dev_id_val = !empty($dev->device_name_id) ? trim($dev->device_name_id) : $dev->device_id;
                    $dev_name   = 'MHL-' . ($short_name ? $short_name . '-' : '') . $dev_id_val;
                    $spec = (!empty($dev->description) && $dev->description !== 'null') ? $dev->description : '';
                    if (!empty($dev->mobile_number)) {
                        $spec = ($spec ? $spec . ' | Number: ' : 'Number: ') . $dev->mobile_number;
                    }
                    if (empty($spec)) {
                        $spec = '-';
                    }
                    $assigned = !empty($dev->assigned_date) ? date('Y-m-d', strtotime($dev->assigned_date)) : '-';
                ?>
                <tr>
                    <td class="text-center"><?php echo $dev_sl++; ?></td>
                    <td style="font-weight:600; padding-left:6px;"><?php echo htmlspecialchars($dev_name); ?></td>
                    <td style="padding-left:6px;"><?php echo htmlspecialchars(!empty($dev->cat_name) ? $dev->cat_name : 'N/A'); ?></td>
                    <td style="padding-left:6px;"><?php echo htmlspecialchars(!empty($dev->model_name) ? $dev->model_name : 'N/A'); ?></td>
                    <td class="text-center"><?php echo $assigned; ?></td>
                    <td style="padding-left:6px;"><?php echo htmlspecialchars($spec); ?></td>
                    <td style="padding-left:6px;"><?php echo htmlspecialchars(!empty($dev->remark) ? $dev->remark : '-'); ?></td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="7" class="text-center text-muted">No device currently assigned to this employee.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
