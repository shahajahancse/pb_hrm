<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!--[if gte mso 9]>
<xml>
 <x:ExcelWorkbook>
  <x:ExcelWorksheets>
   <x:ExcelWorksheet>
    <x:Name>Employee Lifecycle Report</x:Name>
    <x:WorksheetOptions>
     <x:DisplayGridlines/>
    </x:WorksheetOptions>
   </x:ExcelWorksheet>
  </x:ExcelWorksheets>
 </x:ExcelWorkbook>
</xml>
<![endif]-->
<style>
    body { font-family: Arial, sans-serif; font-size: 12px; color: #1e293b; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
    th { background-color: #f1f5f9; color: #0f172a; font-weight: bold; text-align: center; border: 1px solid #cbd5e1; padding: 7px 10px; font-size: 11px; white-space: nowrap; }
    td { border: 1px solid #cbd5e1; padding: 6px 10px; font-size: 11px; vertical-align: middle; }
    .title-row { font-size: 15px; font-weight: bold; color: #0177bc; text-align: center; padding: 12px 0; background-color: #f1f5f9; border: 1px solid #cbd5e1; }
    .section-header { font-size: 12px; font-weight: bold; background-color: #e0f2fe; color: #0369a1; padding: 8px 10px; border: 1px solid #bae6fd; text-transform: uppercase; }
    .lbl { font-weight: bold; background-color: #f8fafc; color: #475569; width: 15%; white-space: nowrap; }
    .val { font-weight: bold; color: #0f172a; width: 35%; white-space: nowrap; }
    .text-center { text-align: center; white-space: nowrap; }
    .text-right { text-align: right; white-space: nowrap; }
    .num { mso-number-format:"\#\,\#\#0\.00"; text-align: right; white-space: nowrap; }
</style>
</head>
<body>

<?php
  $emp_full_name = htmlspecialchars(trim((!empty($profile->first_name) ? $profile->first_name : '') . ' ' . (!empty($profile->last_name) ? $profile->last_name : '')));
  $emp_code      = htmlspecialchars(!empty($profile->employee_id) ? $profile->employee_id : ('EMP' . (!empty($profile->user_id) ? $profile->user_id : '')));
?>

<table>
    <tr>
        <td colspan="9" class="title-row">EMPLOYEE LIFECYCLE — <?php echo strtoupper($emp_full_name); ?></td>
    </tr>
</table>

<!-- 1. Profile Summary -->
<table>
    <tr>
        <td colspan="4" class="section-header">1. EMPLOYEE PROFILE SUMMARY</td>
    </tr>
    <tr>
        <td class="lbl">Employee Code:</td>
        <td class="val"><?php echo $emp_code; ?></td>
        <td class="lbl">Full Name:</td>
        <td class="val"><?php echo $emp_full_name; ?></td>
    </tr>
    <tr>
        <td class="lbl">Designation:</td>
        <td class="val"><?php echo htmlspecialchars(!empty($profile->designation_name) ? $profile->designation_name : 'N/A'); ?></td>
        <td class="lbl">Department:</td>
        <td class="val"><?php echo htmlspecialchars(!empty($profile->department_name) ? $profile->department_name : 'N/A'); ?></td>
    </tr>
    <tr>
        <td class="lbl">Branch / Location:</td>
        <td class="val"><?php echo htmlspecialchars(!empty($profile->location_name) ? $profile->location_name : 'N/A'); ?></td>
        <td class="lbl">Joining Date:</td>
        <td class="val"><?php echo htmlspecialchars($joining_date); ?></td>
    </tr>
    <tr>
        <td class="lbl">Status:</td>
        <td class="val"><?php echo (!empty($profile->is_active) && $profile->is_active == 1) ? 'Active' : 'Inactive'; ?></td>
        <td class="lbl">Current Basic (BDT):</td>
        <td class="val num"><?php echo number_format((float)(!empty($profile->basic_salary) ? $profile->basic_salary : 0), 2); ?></td>
    </tr>
    <tr>
        <td class="lbl">Service Duration:</td>
        <td class="val" colspan="3"><?php echo count($yearly_att); ?> Years</td>
    </tr>
</table>

<!-- 2. Personal & Official Details -->
<table>
    <tr>
        <td colspan="4" class="section-header">2. PERSONAL &amp; OFFICIAL DETAILS</td>
    </tr>
    <tr>
        <td class="lbl">Father's Name:</td>
        <td class="val"><?php echo htmlspecialchars(!empty($profile->father_name) ? $profile->father_name : 'N/A'); ?></td>
        <td class="lbl">Mother's Name:</td>
        <td class="val"><?php echo htmlspecialchars(!empty($profile->mother_name) ? $profile->mother_name : 'N/A'); ?></td>
    </tr>
    <tr>
        <td class="lbl">Date of Birth:</td>
        <td class="val"><?php echo htmlspecialchars(!empty($profile->date_of_birth) ? $profile->date_of_birth : 'N/A'); ?></td>
        <td class="lbl">Gender / Blood Group:</td>
        <td class="val"><?php echo htmlspecialchars(!empty($profile->gender) ? $profile->gender : 'N/A'); ?> / <?php echo htmlspecialchars(!empty($profile->blood_group) ? $profile->blood_group : 'N/A'); ?></td>
    </tr>
    <tr>
        <td class="lbl">Contact Number:</td>
        <td class="val"><?php
            $disp_email = !empty($profile->email) ? $profile->email : (!empty($profile->personal_email) ? $profile->personal_email : 'N/A');
            if (!empty($profile->email) && !empty($profile->personal_email) && strtolower(trim($profile->email)) !== strtolower(trim($profile->personal_email))) {
                $disp_email .= ' / ' . $profile->personal_email;
            }
            echo htmlspecialchars(!empty($profile->contact_no) ? $profile->contact_no : 'N/A');
        ?></td>
        <td class="lbl">NID:</td>
        <td class="val"><?php echo htmlspecialchars(!empty($profile->national_id) ? $profile->national_id : (!empty($profile->nid) ? $profile->nid : 'N/A')); ?></td>
    </tr>
    <tr>
        <td class="lbl">Personal Email:</td>
        <td class="val"><?php echo htmlspecialchars(!empty($profile->personal_email) ? $profile->personal_email : 'N/A'); ?></td>
        <td class="lbl">Office Email:</td>
        <td class="val"><?php echo htmlspecialchars(!empty($profile->email) ? $profile->email : 'N/A'); ?></td>
    </tr>
    <tr>
        <td class="lbl">Present Address:</td>
        <td class="val"><?php echo htmlspecialchars(!empty($profile->address) ? $profile->address : 'N/A'); ?></td>
        <td class="lbl">Permanent Address:</td>
        <td class="val"><?php echo htmlspecialchars(!empty($profile->per_address) ? $profile->per_address : (!empty($profile->permanent_address) ? $profile->permanent_address : 'N/A')); ?></td>
    </tr>
    <tr>
        <td class="lbl">Marital Status:</td>
        <td class="val" colspan="3"><?php echo htmlspecialchars(!empty($profile->marital_status) ? $profile->marital_status : 'N/A'); ?></td>
    </tr>
</table>


<!-- Emergency Contact Details -->
<table>
    <tr>
        <td colspan="4" class="section-header">EMERGENCY CONTACT INFORMATION</td>
    </tr>
    <?php if (!empty($emergency_contacts)): ?>
        <?php foreach ($emergency_contacts as $c_row): ?>
            <tr>
                <td class="lbl">Full Name:</td>
                <td class="val"><?php echo htmlspecialchars(!empty($c_row->contact_name) ? $c_row->contact_name : 'N/A'); ?></td>
                <td class="lbl">Relationship:</td>
                <td class="val"><?php echo htmlspecialchars(!empty($c_row->relation) ? $c_row->relation : 'N/A'); ?></td>
            </tr>
            <tr>
                <td class="lbl">Phone No:</td>
                <td class="val"><?php echo htmlspecialchars(!empty($c_row->mobile_phone) ? $c_row->mobile_phone : (!empty($c_row->work_phone) ? $c_row->work_phone : 'N/A')); ?></td>
                <td class="lbl">Address:</td>
                <td class="val"><?php echo htmlspecialchars(!empty($c_row->address_1) ? $c_row->address_1 : 'N/A'); ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td class="lbl">Full Name:</td>
            <td class="val">N/A</td>
            <td class="lbl">Relationship:</td>
            <td class="val">N/A</td>
        </tr>
        <tr>
            <td class="lbl">Phone No:</td>
            <td class="val">N/A</td>
            <td class="lbl">Address:</td>
            <td class="val">N/A</td>
        </tr>
    <?php endif; ?>
</table>

<!-- 3. Yearly Attendance Summary -->
<table>
    <tr>
        <td colspan="9" class="section-header">3. YEARLY ATTENDANCE SUMMARY (JOINING DATE TO CURRENT DATE)</td>
    </tr>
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
            <td class="text-center"><b><?php echo $yr; ?></b></td>
            <td class="text-center"><?php echo htmlspecialchars($row['period']); ?></td>
            <td class="text-center"><?php echo $row['total_days']; ?></td>
            <td class="text-center"><?php echo $row['working_days']; ?></td>
            <td class="text-center" style="color:#059669; font-weight:bold;"><?php echo $row['present']; ?></td>
            <td class="text-center" style="color:#dc2626; font-weight:bold;"><?php echo $row['absent']; ?></td>
            <td class="text-center" style="color:#d97706; font-weight:bold;"><?php echo $row['late']; ?></td>
            <td class="text-center" style="color:#2563eb; font-weight:bold;"><?php echo $row['leave']; ?></td>
            <td class="text-center"><?php echo $row['weekly_off'] + $row['holiday']; ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="9" class="text-center">No attendance records found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- 4. Payroll & Salary History -->
<table>
    <tr>
        <td colspan="14" class="section-header">4. PAYROLL &amp; SALARY HISTORY (NET SALARY)</td>
    </tr>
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
            <td class="text-center"><b><?php echo htmlspecialchars(!empty($sal->year) ? $sal->year : (!empty($sal->payment_date) ? $sal->payment_date : 'N/A')); ?></b></td>
            <td class="num"><?php echo (!empty($sal->months['01']) && $sal->months['01'] > 0) ? number_format($sal->months['01'], 2) : '-'; ?></td>
            <td class="num"><?php echo (!empty($sal->months['02']) && $sal->months['02'] > 0) ? number_format($sal->months['02'], 2) : '-'; ?></td>
            <td class="num"><?php echo (!empty($sal->months['03']) && $sal->months['03'] > 0) ? number_format($sal->months['03'], 2) : '-'; ?></td>
            <td class="num"><?php echo (!empty($sal->months['04']) && $sal->months['04'] > 0) ? number_format($sal->months['04'], 2) : '-'; ?></td>
            <td class="num"><?php echo (!empty($sal->months['05']) && $sal->months['05'] > 0) ? number_format($sal->months['05'], 2) : '-'; ?></td>
            <td class="num"><?php echo (!empty($sal->months['06']) && $sal->months['06'] > 0) ? number_format($sal->months['06'], 2) : '-'; ?></td>
            <td class="num"><?php echo (!empty($sal->months['07']) && $sal->months['07'] > 0) ? number_format($sal->months['07'], 2) : '-'; ?></td>
            <td class="num"><?php echo (!empty($sal->months['08']) && $sal->months['08'] > 0) ? number_format($sal->months['08'], 2) : '-'; ?></td>
            <td class="num"><?php echo (!empty($sal->months['09']) && $sal->months['09'] > 0) ? number_format($sal->months['09'], 2) : '-'; ?></td>
            <td class="num"><?php echo (!empty($sal->months['10']) && $sal->months['10'] > 0) ? number_format($sal->months['10'], 2) : '-'; ?></td>
            <td class="num"><?php echo (!empty($sal->months['11']) && $sal->months['11'] > 0) ? number_format($sal->months['11'], 2) : '-'; ?></td>
            <td class="num"><?php echo (!empty($sal->months['12']) && $sal->months['12'] > 0) ? number_format($sal->months['12'], 2) : '-'; ?></td>
            <td class="num" style="font-weight:bold; color:#059669;"><?php echo number_format((float)(!empty($sal->net_salary) ? $sal->net_salary : 0), 2); ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="14" class="text-center">No salary history recorded.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- 5. Leave Summary & Applications -->
<?php 
    $first_lv_ex = !empty($leave_summary) ? reset($leave_summary) : null;
    $total_sl_ex = $first_lv_ex ? (float)$first_lv_ex->total_sl : 0;
    $total_el_ex = $first_lv_ex ? (float)$first_lv_ex->total_el : 0;
?>
<table>
    <tr>
        <td colspan="5" class="section-header">5. LEAVE SUMMARY &amp; APPLICATIONS (Total Sick Leave: <?php echo $total_sl_ex; ?>, Total Earn Leave: <?php echo $total_el_ex; ?>)</td>
    </tr>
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
            <td class="text-center"><b><?php echo htmlspecialchars(!empty($lv->year) ? $lv->year : 'N/A'); ?></b></td>
            <td class="text-center"><?php echo (float)(!empty($lv->used_sl) ? $lv->used_sl : 0); ?></td>
            <td class="text-center"><?php echo (float)(!empty($lv->used_el) ? $lv->used_el : 0); ?></td>
            <td class="text-center" style="font-weight:bold; color:#059669;"><?php echo (float)(!empty($lv->balance_sl) ? $lv->balance_sl : 0); ?></td>
            <td class="text-center" style="font-weight:bold; color:#059669;"><?php echo (float)(!empty($lv->balance_el) ? $lv->balance_el : 0); ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="5" class="text-center">No leave summary recorded.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- 5. Promotions & Increments -->
<table>
    <tr>
        <td colspan="7" class="section-header">5. PROMOTIONS &amp; INCREMENTS</td>
    </tr>
    <thead>
        <tr>
            <th>SL. No.</th>
            <th>Year</th>
            <th>Type</th>
            <th>Previous Salary</th>
            <th>Inc. Amount</th>
            <th>New Salary</th>
            <th>Description / Remarks</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($promotions)): $sl = 1; foreach ($promotions as $prm): ?>
        <tr>
            <td class="text-center"><?php echo $sl++; ?></td>
            <td class="text-center"><?php echo htmlspecialchars(!empty($prm->year) ? $prm->year : (!empty($prm->promotion_date) ? date('Y', strtotime($prm->promotion_date)) : 'N/A')); ?></td>
            <td class="text-center"><?php echo htmlspecialchars(!empty($prm->promotion_title) ? $prm->promotion_title : 'N/A'); ?></td>
            <td class="text-right"><?php echo !empty($prm->old_salary) ? number_format((float)$prm->old_salary, 2) : '0.00'; ?></td>
            <td class="text-right"><?php echo isset($prm->inc_amount) && $prm->inc_amount > 0 ? '+' . number_format((float)$prm->inc_amount, 2) : (isset($prm->inc_amount) ? number_format((float)$prm->inc_amount, 2) : '0.00'); ?></td>
            <td class="text-right"><?php echo !empty($prm->new_salary) ? number_format((float)$prm->new_salary, 2) : '0.00'; ?></td>
            <td><?php echo htmlspecialchars(!empty($prm->description) ? $prm->description : 'N/A'); ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="7" class="text-center">No promotion/increment records found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- 6. Transfers -->
<table>
    <tr>
        <td colspan="4" class="section-header">6. TRANSFER HISTORY</td>
    </tr>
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
        <tr><td colspan="4" class="text-center">No transfer history records found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- 7. Loans & Advance Salaries -->
<table>
    <tr>
        <td colspan="6" class="section-header">7. ADVANCE SALARIES &amp; LOANS</td>
    </tr>
    <thead>
        <tr>
            <th>Created Date</th>
            <th>Advance Amount</th>
            <th>Monthly Deduction</th>
            <th>Installments</th>
            <th>Status</th>
            <th>Reason</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($loans)): foreach ($loans as $ln): ?>
        <?php 
          $ln_status = (int)$ln->status;
          if ($ln_status == 2 || $ln_status == 4) {
              $ln_st = 'Approved';
          } elseif ($ln_status == 3) {
              $ln_st = 'Rejected';
          } else {
              $ln_st = 'Pending';
          }
          $inst_str = !empty($ln->total_installments) ? $ln->total_installments . ' Month(s)' : '1 Month';
        ?>
        <tr>
            <td class="text-center"><?php echo htmlspecialchars(!empty($ln->created_at) ? date('Y-m-d', strtotime($ln->created_at)) : 'N/A'); ?></td>
            <td class="text-center"><?php echo number_format((float)(!empty($ln->advance_amount) ? $ln->advance_amount : 0), 2); ?></td>
            <td class="text-center"><?php echo number_format((float)(!empty($ln->monthly_deduction) ? $ln->monthly_deduction : 0), 2); ?></td>
            <td class="text-center"><?php echo $inst_str; ?></td>
            <td class="text-center"><?php echo $ln_st; ?></td>
            <td style="text-align:left;"><?php echo htmlspecialchars(!empty($ln->reason) ? $ln->reason : 'N/A'); ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="6" class="text-center">No loan/advance records found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- 8. Using Device List -->
<table>
    <tr>
        <td colspan="7" class="section-header">8. USING DEVICE LIST</td>
    </tr>
    <thead>
        <tr>
            <th>SL. No.</th>
            <th style="text-align:left;">Device Name / ID</th>
            <th style="text-align:left;">Category</th>
            <th style="text-align:left;">Model</th>
            <th>Assigned Date</th>
            <th style="text-align:left;">Specification / Details</th>
            <th style="text-align:left;">Remarks</th>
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
            <td><b><?php echo htmlspecialchars($dev_name); ?></b></td>
            <td><?php echo htmlspecialchars(!empty($dev->cat_name) ? $dev->cat_name : 'N/A'); ?></td>
            <td><?php echo htmlspecialchars(!empty($dev->model_name) ? $dev->model_name : 'N/A'); ?></td>
            <td class="text-center"><?php echo $assigned; ?></td>
            <td><?php echo htmlspecialchars($spec); ?></td>
            <td><?php echo htmlspecialchars(!empty($dev->remark) ? $dev->remark : '-'); ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="7" class="text-center">No device currently assigned to this employee.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
