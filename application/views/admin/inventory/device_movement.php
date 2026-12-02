<?php
  $session = $this->session->userdata('username');
  $today_date = date('Y-m-d');
  $last_seven_days = date('Y-m-d', strtotime('-7 days'));
  $this_month_first_date = date('Y-m-01');

  $today_count = 0;
  $last_seven_count = 0;
  $this_month_count = 0;
  $pending_count = 0;

  if (!empty($movements)) {
      foreach ($movements as $m) {
          $created_date = date('Y-m-d', strtotime($m->created_at));
          if ($created_date == $today_date) {
              $today_count++;
          }
          if ($created_date >= $last_seven_days && $created_date <= $today_date) {
              $last_seven_count++;
          }
          if ($created_date >= $this_month_first_date && $created_date <= $today_date) {
              $this_month_count++;
          }
          if ($m->status == 1) {
              $pending_count++;
          }
      }
  }

  $get_animate = $this->Xin_model->get_content_animate();
?>

<style>
  .badge-pending { background-color: #ffc107; color: #212529; padding: 4px 10px; border-radius: 4px; font-weight: 500; font-size: 12px; display: inline-block; }
  .badge-approved { background-color: #28a745; color: #fff; padding: 4px 10px; border-radius: 4px; font-weight: 500; font-size: 12px; display: inline-block; }
  .badge-rejected { background-color: #dc3545; color: #fff; padding: 4px 10px; border-radius: 4px; font-weight: 500; font-size: 12px; display: inline-block; }
  .badge-closed { background-color: #17a2b8; color: #fff; padding: 4px 10px; border-radius: 4px; font-weight: 500; font-size: 12px; display: inline-block; }

  /* Category Group & Device Grid UI */
  .category-group-box {
    background: #f8f9fa;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px 15px;
    margin-bottom: 15px;
  }
  .category-group-title {
    font-size: 14px;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 10px;
    padding-bottom: 6px;
    border-bottom: 2px solid #3182ce;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .device-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
  }
  .device-item-card {
    background: #ffffff;
    border: 1px solid #cbd5e0;
    border-radius: 6px;
    padding: 8px 14px;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
    display: flex;
    align-items: center;
    gap: 8px;
    user-select: none;
    font-size: 13px;
    margin-bottom: 0;
  }
  .device-item-card:hover {
    border-color: #007bff;
    background: #f0f7ff;
  }
  .device-item-card.selected-item {
    border-color: #007bff;
    background: #ebf8ff;
    font-weight: 600;
    color: #0056b3;
    box-shadow: 0 1px 3px rgba(0,123,255,0.15);
  }
  .device-item-card input[type="checkbox"] {
    width: 16px;
    height: 16px;
    cursor: pointer;
  }

  /* Custom Flash Alert Box */
  .custom-flash-alert {
    position: relative !important;
    padding: 10px 40px 10px 15px !important;
    margin-bottom: 0 !important;
    border-radius: 4px !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    display: flex !important;
    align-items: center !important;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  }
  .custom-flash-alert .close-flash {
    position: absolute !important;
    right: 12px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    color: inherit !important;
    background: transparent !important;
    border: none !important;
    font-size: 20px !important;
    font-weight: bold !important;
    line-height: 1 !important;
    cursor: pointer !important;
    opacity: 0.75 !important;
    padding: 0 !important;
    margin: 0 !important;
    outline: none !important;
  }
  .custom-flash-alert .close-flash:hover {
    opacity: 1 !important;
  }
</style>
<link rel="stylesheet" href="<?= base_url('skin/hrsale_assets/css/lunch_emp_bill.css') ?>">

<!-- Short Dashboard for Device Movement History -->
<div class="row">
    <div class="divrow col-md-12" style="margin-bottom: 27px;margin-top: -15px!important;">
        <div class="divstats-info col-md-3" style="background-color: #d1ecf1;">
            <div class="h5">Today's Movements</div>
            <div class="h5"><?= $today_count ?></div>
        </div>

        <div class="divstats-info col-md-3" style="background-color: #F1CFEE;">
            <div class="h5">Last 7 Days</div>
            <div class="h5"><?= $last_seven_count ?></div>
        </div>
        <div class="divstats-info col-md-3" style="background-color: #E5E5E5;">
            <div class="h5">This Month</div>
            <div class="h5"><?= $this_month_count ?></div>
        </div>
        <div class="divstats-info col-md-3" style="background-color: #D2F9EE;">
            <div class="h5">Pending HR Approval</div>
            <div class="h5"><?= $pending_count ?></div>
        </div>
    </div>
</div>

<!-- Action Bar & Notifications -->
<div class="row <?= $get_animate; ?>" style="margin-bottom: 15px;">
    <div class="col-md-6">
        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#applyMovementModal">
            <i class="fa fa-plus-circle"></i> Apply Device Movement
        </button>
    </div>
    <div class="col-md-6">
        <?php if($this->session->flashdata('success')):?>
            <div class="alert alert-success custom-flash-alert" id="flash_message">
                <i class="fa fa-check-circle" style="margin-right: 8px; font-size: 15px;"></i>
                <span><?php echo $this->session->flashdata('success');?></span>
                <button type="button" class="close-flash" onclick="$(this).parent().fadeOut('fast');">&times;</button>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('warning')):?>
            <div class="alert alert-warning custom-flash-alert" id="flash_message">
                <i class="fa fa-exclamation-triangle" style="margin-right: 8px; font-size: 15px;"></i>
                <span><?php echo $this->session->flashdata('warning');?></span>
                <button type="button" class="close-flash" onclick="$(this).parent().fadeOut('fast');">&times;</button>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')):?>
            <div class="alert alert-danger custom-flash-alert" id="flash_message">
                <i class="fa fa-times-circle" style="margin-right: 8px; font-size: 15px;"></i>
                <span><?php echo $this->session->flashdata('error');?></span>
                <button type="button" class="close-flash" onclick="$(this).parent().fadeOut('fast');">&times;</button>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Date-wise Movement List Table -->
<div class="row <?= $get_animate; ?>">
    <div class="col-md-12">
        <div class="card" style="border-radius: 0px;">
            <div class="card-header" style="background: #f8f9fa;">
                <h5 class="card-title mb-0">Date-Wise Device Movement List</h5>
            </div>
            <div class="card-body">
                <table class="datatables-demo table table-striped table-bordered" id="movement_list_table" style="width: 100%; background: white;">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 40px;">No.</th>
                            <th class="text-center">Date & Time</th>
                            <?php if(isset($session['role_id']) && $session['role_id'] != 3){ ?>
                                <th class="text-center">Employee Name</th>
                            <?php } ?>
                            <th class="text-center">Device Name</th>
                            <th class="text-center">Location</th>
                            <th class="text-center">Reason</th>
                            <th class="text-center">Time Track</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 140px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($movements)){ foreach ($movements as $key => $row){ ?>
                            <tr>
                                <td class="text-center"><?= ($key+1) ?>.</td>
                                <td class="text-center"><?= date('d M Y, h:i A', strtotime($row->created_at)) ?></td>
                                <?php if(isset($session['role_id']) && $session['role_id'] != 3){ ?>
                                    <td class="text-center"><?= !empty($row->emp_first_name) ? trim($row->emp_first_name . ' ' . $row->emp_last_name) : 'N/A' ?></td>
                                <?php } ?>
                                <td class="text-center">
                                    <?php 
                                        if(!empty($row->device_id)){
                                            $d_ids = explode(',', $row->device_id);
                                            $labels = array();
                                            foreach($d_ids as $did){
                                                $did = trim($did);
                                                if($did !== '') {
                                                    $labels[] = isset($device_map[$did]) ? $device_map[$did] : ("MHL-ITEM-" . $did);
                                                }
                                            }
                                            echo implode('<br>', $labels);
                                        } else {
                                            echo 'N/A';
                                        }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        if(!empty($row->floor)){
                                            if($row->floor == '3') echo '3rd Floor';
                                            elseif($row->floor == '5') echo '5th Floor';
                                            elseif($row->floor == '1') echo 'Outside Office';
                                            else echo htmlspecialchars($row->floor);
                                        } else {
                                            echo 'Office';
                                        }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        if (!empty($row->purpose)) {
                                            echo function_exists('character_limiter') ? character_limiter($row->purpose, 30) : (strlen($row->purpose) > 30 ? substr($row->purpose, 0, 30) . '...' : $row->purpose);
                                        } else {
                                            echo 'N/A';
                                        }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        if(!empty($row->start_time)){
                                            $st_fmt = date('d M, h:i A', strtotime($row->start_time));
                                            
                                            if($row->status == 2){ // Active / Timer Running
                                                $s_dt = new DateTime($row->start_time);
                                                $n_dt = new DateTime();
                                                $diff = $s_dt->diff($n_dt);
                                                $dur = ($diff->d ? $diff->d.'d ' : '') . ($diff->h ? $diff->h.'h ' : '') . $diff->i.'m';
                                                
                                                echo '<div style="font-size: 11px; font-weight: 600; color: #16a34a;"><i class="fa fa-play-circle"></i> Taken: '.$st_fmt.'</div>';
                                                echo '<span class="badge" style="background: #fff3cd; color: #856404; border: 1px solid #ffeeba; font-size: 10px; font-weight: 600;"><i class="fa fa-hourglass-half"></i> Running: '.$dur.'</span>';
                                            } elseif($row->status == 4){ // Closed / Returned
                                                $cl_fmt = !empty($row->close_time) ? date('d M, h:i A', strtotime($row->close_time)) : 'N/A';
                                                $s_dt = new DateTime($row->start_time);
                                                $c_dt = new DateTime(!empty($row->close_time) ? $row->close_time : 'now');
                                                $diff = $s_dt->diff($c_dt);
                                                $dur = ($diff->d ? $diff->d.'d ' : '') . ($diff->h ? $diff->h.'h ' : '') . $diff->i.'m';
                                                
                                                echo '<div style="font-size: 11px; color: #475569;"><strong>Taking:</strong> '.$st_fmt.'</div>';
                                                echo '<div style="font-size: 11px; color: #475569;"><strong>Return:</strong> '.$cl_fmt.'</div>';
                                                echo '<span class="badge" style="background: #e2e8f0; color: #334155; font-size: 10px; font-weight: 600;"><i class="fa fa-clock-o"></i> Used: '.$dur.'</span>';
                                            } else {
                                                echo '<small class="text-muted">Awaiting Start</small>';
                                            }
                                        } else {
                                            echo '<small class="text-muted">Awaiting HR Start</small>';
                                        }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        if($row->status == 1){
                                            echo '<span class="badge-pending">Pending</span>';
                                        } elseif($row->status == 2){
                                            echo '<span class="badge-approved">Approved</span>';
                                        } elseif($row->status == 3){
                                            echo '<span class="badge-rejected">Rejected</span>';
                                        } else {
                                            echo '<span class="badge-closed">Closed</span>';
                                        }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#viewModal_<?= $row->id ?>" title="View Details">
                                        <i class="fa fa-eye"></i> View
                                    </button>

                                    <?php 
                                        $can_edit = false;
                                        if(isset($session['role_id'])){
                                            if($session['role_id'] != 3) {
                                                $can_edit = true;
                                            } elseif($row->status == 1 && $row->user_id == $session['user_id']) {
                                                $can_edit = true;
                                            }
                                        }
                                    ?>

                                    <?php if($can_edit){ ?>
                                        <button type="button" class="btn btn-warning btn-xs" data-toggle="modal" data-target="#editModal_<?= $row->id ?>" title="Edit Request">
                                            <i class="fa fa-pencil"></i> Edit
                                        </button>
                                    <?php } ?>

                                    <?php if(isset($session['role_id']) && $session['role_id'] != 3){ ?>
                                        <?php if($row->status == 1){ ?>
                                            <a href="<?= site_url('admin/inventory/approve_movement/' . $row->id) ?>" class="btn btn-success btn-xs" onclick="return confirm('Start timer and approve this movement request?');" title="Approve Request & Start Timer">
                                                <i class="fa fa-play"></i> Start Timer
                                            </a>
                                            <a href="<?= site_url('admin/inventory/reject_movement/' . $row->id) ?>" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to reject this movement request?');" title="Reject Request">
                                                <i class="fa fa-remove"></i>
                                            </a>
                                        <?php } elseif($row->status == 2){ ?>
                                            <a href="<?= site_url('admin/inventory/free_device/' . $row->id) ?>" class="btn btn-warning btn-xs" onclick="return confirm('Confirm device return and stop timer?');" title="Return Device & Stop Timer">
                                                <i class="fa fa-stop"></i> Return Device
                                            </a>
                                        <?php } ?>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php }} ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Details Modals Rendered Outside Table -->
<?php if(!empty($movements)){ foreach ($movements as $row){ ?>
    <div class="modal fade" id="viewModal_<?= $row->id ?>" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background: #17a2b8; color: white; padding: 10px 15px;">
                    <h5 class="modal-title" style="font-size: 15px; margin: 0; font-weight: 600;"><i class="fa fa-info-circle"></i> Movement Details #<?= $row->id ?></h5>
                    <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 0.9; margin-top: -4px;">&times;</button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 30%;">Request ID</th>
                            <td>#<?= $row->id ?></td>
                        </tr>
                        <tr>
                            <th>Request Date</th>
                            <td><?= date('d M Y, h:i A', strtotime($row->created_at)) ?></td>
                        </tr>
                        <tr>
                            <th>Employee Name</th>
                            <td><?= !empty($row->emp_first_name) ? trim($row->emp_first_name . ' ' . $row->emp_last_name) : 'N/A' ?></td>
                        </tr>
                        <tr>
                            <th>Device(s)</th>
                            <td>
                                <?php 
                                    if(!empty($row->device_id)){
                                        $d_ids = explode(',', $row->device_id);
                                        $labels = array();
                                        foreach($d_ids as $did){
                                            $did = trim($did);
                                            if($did !== '') {
                                                $labels[] = isset($device_map[$did]) ? $device_map[$did] : ("MHL-ITEM-" . $did);
                                            }
                                        }
                                        echo implode('<br>', $labels);
                                    } else {
                                        echo 'N/A';
                                    }
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Location</th>
                            <td>
                                <?php 
                                    if(!empty($row->floor)){
                                        if($row->floor == '3') echo '3rd Floor';
                                        elseif($row->floor == '5') echo '5th Floor';
                                        elseif($row->floor == '1') echo 'Outside Office';
                                        else echo htmlspecialchars($row->floor);
                                    } else {
                                        echo 'Office';
                                    }
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Reason</th>
                            <td><?= !empty($row->purpose) ? nl2br($row->purpose) : 'N/A' ?></td>
                        </tr>
                        <tr>
                            <th>Remark</th>
                            <td><?= !empty($row->remark) ? nl2br($row->remark) : 'N/A' ?></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <?php 
                                    if($row->status == 1){
                                        echo '<span class="badge-pending">Pending</span>';
                                    } elseif($row->status == 2){
                                        echo '<span class="badge-approved">Approved</span>';
                                    } elseif($row->status == 3){
                                        echo '<span class="badge-rejected">Rejected</span>';
                                    } else {
                                        echo '<span class="badge-closed">Closed</span>';
                                    }
                                ?>
                            </td>
                        </tr>
                        <?php if(!empty($row->start_time)){ ?>
                            <tr>
                                <th>Taking Time (Timer Started)</th>
                                <td>
                                    <span class="text-success" style="font-weight: 600;"><i class="fa fa-play-circle"></i> <?= date('d M Y, h:i A', strtotime($row->start_time)) ?></span>
                                    <?php if(!empty($row->actor_first_name)){ ?>
                                        <small class="text-muted">(by <?= trim($row->actor_first_name . ' ' . $row->actor_last_name) ?>)</small>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if(!empty($row->close_time)){ ?>
                            <tr>
                                <th>Return Time (Timer Stopped)</th>
                                <td><span class="text-primary" style="font-weight: 600;"><i class="fa fa-check-circle"></i> <?= date('d M Y, h:i A', strtotime($row->close_time)) ?></span></td>
                            </tr>
                        <?php } ?>
                        <?php if(!empty($row->start_time)){ ?>
                            <tr>
                                <th>Time Track</th>
                                <td>
                                    <?php 
                                        $s_dt = new DateTime($row->start_time);
                                        $c_dt = new DateTime(!empty($row->close_time) ? $row->close_time : 'now');
                                        $diff = $s_dt->diff($c_dt);
                                        $dur = ($diff->d ? $diff->d.' days ' : '') . ($diff->h ? $diff->h.' hrs ' : '') . $diff->i.' mins';
                                        
                                        if($row->status == 2){
                                            echo '<span class="badge" style="background: #fff3cd; color: #856404; font-size: 12px; padding: 5px 10px; border: 1px solid #ffeeba;"><i class="fa fa-hourglass-half"></i> Running Duration: '.$dur.'</span>';
                                        } elseif($row->status == 4){
                                            echo '<span class="badge" style="background: #e2e8f0; color: #334155; font-size: 12px; padding: 5px 10px;"><i class="fa fa-clock-o text-success"></i> Total Usage Duration: '.$dur.'</span>';
                                        }
                                    ?>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if(!empty($row->hr_remark)){ ?>
                            <tr>
                                <th style="background: #fef3c7; color: #92400e;">HR Device Change Remark</th>
                                <td style="background: #fffbeb; color: #92400e; font-size: 13px;">
                                    <?= $row->hr_remark ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
                <div class="modal-footer">
                    <?php if(isset($session['role_id']) && $session['role_id'] != 3){ ?>
                        <?php if($row->status == 1){ ?>
                            <a href="<?= site_url('admin/inventory/approve_movement/' . $row->id) ?>" class="btn btn-success btn-sm"><i class="fa fa-play"></i> Start Timer & Approve</a>
                            <a href="<?= site_url('admin/inventory/reject_movement/' . $row->id) ?>" class="btn btn-danger btn-sm"><i class="fa fa-remove"></i> Reject Request</a>
                        <?php } elseif($row->status == 2){ ?>
                            <a href="<?= site_url('admin/inventory/free_device/' . $row->id) ?>" class="btn btn-warning btn-sm" onclick="return confirm('Confirm device return and stop timer?');"><i class="fa fa-stop"></i> Return Device & Stop Timer</a>
                        <?php } ?>
                    <?php } ?>
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Movement Modal for Employee / HR -->
    <?php 
        $can_edit = false;
        if(isset($session['role_id'])){
            if($session['role_id'] != 3) {
                $can_edit = true;
            } elseif($row->status == 1 && $row->user_id == $session['user_id']) {
                $can_edit = true;
            }
        }
    ?>
    <?php if($can_edit){ ?>
        <div class="modal fade" id="editModal_<?= $row->id ?>" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <?php echo form_open('admin/inventory/edit_movement_submit'); ?>
                    <input type="hidden" name="id" value="<?= $row->id ?>">
                    <div class="modal-header" style="background: #f59e0b; color: white; padding: 10px 15px;">
                        <h5 class="modal-title" style="font-size: 15px; margin: 0; font-weight: 600;">
                            <i class="fa fa-pencil-square-o"></i> Edit Movement Application #<?= $row->id ?>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 0.9; margin-top: -4px;">&times;</button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted" style="font-size: 13px; margin-bottom: 15px;">
                            <i class="fa fa-info-circle"></i> You can modify the selected devices, target location, reason, and notes for this movement application before approval.
                        </p>

                        <?php 
                            $selected_dids = !empty($row->device_id) ? explode(',', $row->device_id) : array();
                            $selected_dids = array_map('trim', $selected_dids);
                        ?>

                        <label style="font-weight: 600; font-size: 14px; margin-bottom: 10px; color: #2d3748;">
                            Select Device(s) for Movement
                        </label>

                        <?php if(!empty($all_categories) && !empty($all_devices_by_cat)){ ?>
                            <?php foreach ($all_categories as $cat) { 
                                if(empty($all_devices_by_cat[$cat->id])) continue;
                                $cat_devs = $all_devices_by_cat[$cat->id];
                            ?>
                                <div class="category-group-box" style="border: 1px solid #cbd5e1; background: #f8fafc; padding: 12px 15px; border-radius: 6px; margin-bottom: 15px;">
                                    <div class="category-group-title" style="font-weight: 600; color: #1e293b; margin-bottom: 8px;">
                                        <i class="fa fa-folder-open text-primary"></i> <?= htmlspecialchars($cat->cat_name) ?>
                                    </div>
                                    <div class="device-grid" style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                                        <?php foreach ($cat_devs as $dev) { 
                                            $dev_val = !empty($dev->device_name_id) ? $dev->device_name_id : $dev->id;
                                            $is_checked = in_array((string)$dev_val, $selected_dids) || in_array((string)$dev->id, $selected_dids);
                                            $dev_code = "MHL-" . (!empty($dev->cat_short_name) ? $dev->cat_short_name : 'ITEM') . "-" . $dev_val;
                                            $dev_info = !empty($dev->model_name) ? trim($dev->model_name) : '';
                                        ?>
                                            <label class="device-item-card <?= $is_checked ? 'selected-item' : '' ?>" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; cursor: pointer;">
                                                <input type="checkbox" class="device-checkbox-edit" data-category="<?= $cat->id ?>" name="device_id[]" value="<?= $dev_val ?>" <?= $is_checked ? 'checked' : '' ?>>
                                                <span><?= htmlspecialchars($dev_code . (!empty($dev_info) ? " (" . $dev_info . ")" : "")) ?></span>
                                            </label>
                                        <?php } ?>
                                    </div>

                                    <?php if(isset($session['role_id']) && $session['role_id'] != 3){ ?>
                                        <!-- Category HR Change Remark -->
                                        <div class="form-group mb-0" style="margin-top: 8px;">
                                            <label style="font-weight: 600; font-size: 12px; color: #475569; margin-bottom: 4px;">
                                                <i class="fa fa-commenting-o"></i> Category Remark for <?= htmlspecialchars($cat->cat_name) ?> (Why device was changed):
                                            </label>
                                            <textarea class="form-control" name="cat_remark[<?= htmlspecialchars($cat->cat_name) ?>]" rows="2" style="font-size: 12px;" placeholder="Specify why HR changed the device in <?= htmlspecialchars($cat->cat_name) ?>..."></textarea>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        <?php } ?>

                        <div class="row" style="margin-top: 10px;">
                             <div class="col-md-12">
                                 <div class="form-group">
                                     <label style="font-weight: 600; font-size: 13px;">Target Location / Place <span class="text-danger">*</span></label>
                                     <?php
                                         $edit_floor_val = 'Office';
                                         if (!empty($row->floor)) {
                                             if ($row->floor == '3') $edit_floor_val = '3rd Floor';
                                             elseif ($row->floor == '5') $edit_floor_val = '5th Floor';
                                             elseif ($row->floor == '1') $edit_floor_val = 'Outside Office';
                                             else $edit_floor_val = $row->floor;
                                         }
                                     ?>
                                     <textarea class="form-control" name="floor" rows="2" required placeholder="Specify target location or place details..."><?= htmlspecialchars($edit_floor_val) ?></textarea>
                                 </div>
                             </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: 600; font-size: 13px;">Reason <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="purpose" rows="2" required placeholder="Specify reason or purpose..."><?= htmlspecialchars(!empty($row->purpose) ? $row->purpose : '') ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="font-weight: 600; font-size: 13px;">Remarks</label>
                                    <textarea class="form-control" name="remark" rows="2" placeholder="Additional remarks..."><?= htmlspecialchars(!empty($row->remark) ? $row->remark : '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <?php if(isset($session['role_id']) && $session['role_id'] != 3){ ?>
                            <div class="form-group">
                                <label style="font-weight: 600; font-size: 13px; color: #1e293b;">Overall HR Remark / Change Note:</label>
                                <textarea class="form-control" name="hr_remark" rows="2" placeholder="Any additional notes on why HR modified this movement application..."><?= !empty($row->hr_remark) ? strip_tags(str_replace('<br>', "\n", $row->hr_remark)) : '' ?></textarea>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-warning btn-sm" style="color: #fff; font-weight: 600;"><i class="fa fa-save"></i> Save Changes</button>
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                    </div>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    <?php } ?>
<?php }} ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Application Form Modal to Move Device -->
<div class="modal fade" id="applyMovementModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <?php $attributes = array('id' => 'device-movement-form', 'autocomplete' => 'off'); ?>
            <?php echo form_open('admin/inventory/move_create', $attributes); ?>
            <div class="modal-header" style="background: #007bff; color: white; padding: 10px 15px;">
                <h5 class="modal-title" style="font-size: 15px; margin: 0; font-weight: 600;"><i class="fa fa-paper-plane"></i> Device Movement Application Form</h5>
                <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 0.9; margin-top: -4px;">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12" style="margin-bottom: 15px;">
                        <div class="form-group mb-0">
                            <label style="font-weight: 600; font-size: 14px; margin-bottom: 10px; color: #2d3748;">
                                Select Device(s) for Movement <span class="text-danger">*</span>
                            </label>

                            <?php if(!empty($categories) && !empty($devices_by_cat)){ ?>
                                <?php foreach ($categories as $cat) { 
                                    if(empty($devices_by_cat[$cat->id])) continue;
                                    $cat_devices = $devices_by_cat[$cat->id];
                                ?>
                                    <div class="category-group-box">
                                        <div class="category-group-title">
                                            <i class="fa fa-folder-open text-primary"></i> <?= htmlspecialchars($cat->cat_name) ?>
                                        </div>
                                        <div class="device-grid">
                                            <?php foreach ($cat_devices as $dev) { 
                                                $dev_val = !empty($dev->device_name_id) ? $dev->device_name_id : $dev->id;
                                                $dev_code = "MHL-" . (!empty($dev->cat_short_name) ? $dev->cat_short_name : 'ITEM') . "-" . $dev_val;
                                                $dev_info = !empty($dev->model_name) ? trim($dev->model_name) : '';
                                            ?>
                                                <label class="device-item-card" id="card_<?= $dev_val ?>">
                                                    <input type="checkbox" class="device-checkbox" data-category="<?= $cat->id ?>" name="device_id[]" value="<?= $dev_val ?>">
                                                    <span><?= htmlspecialchars($dev_code . (!empty($dev_info) ? " (" . $dev_info . ")" : "")) ?></span>
                                                </label>
                                            <?php } ?>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } else { ?>
                                <div class="alert alert-warning mb-0" style="padding: 10px 15px;">
                                    <i class="fa fa-exclamation-triangle"></i> No movement devices are currently available.
                                </div>
                            <?php } ?>
                        </div>
                    </div>

                    <?php if(isset($session['role_id']) && $session['role_id'] != 3){ ?>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Employee Name <span class="text-danger">*</span></label>
                                <select class="form-control select2" name="user_id" id="emp_user_id" required style="width: 100%;">
                                    <option value="">Select Employee</option>
                                    <?php if(!empty($employees)){ foreach ($employees as $emp) { ?>
                                        <option value="<?= $emp->user_id ?>"><?= trim($emp->first_name . ' ' . $emp->last_name) ?></option>
                                    <?php }} ?>
                                </select>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Target Location / Place <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="floor" rows="2" placeholder="Specify target location or place details..." required></textarea>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Reason / Purpose <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="purpose" rows="3" placeholder="Specify the reason or purpose for moving the device..." required></textarea>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Remarks / Additional Note</label>
                            <textarea class="form-control" name="remark" rows="2" placeholder="Any additional remarks..."></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="padding: 10px 15px;">
                <button type="submit" class="btn btn-primary btn-sm" style="padding: 5px 18px;">Submit</button>
                <button type="button" class="btn btn-light btn-sm" data-dismiss="modal" style="background: #f8f9fa; border: 1px solid #ced4da; color: #495057; padding: 5px 18px;">Cancel</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#movement_list_table').DataTable({
            "order": [[ 0, "asc" ]]
        });
        $('.select2').select2({
            dropdownParent: $('#applyMovementModal')
        });

        // Radio-style checkbox selection handler (Max 1 checked per category, ALL remain enabled & clickable)
        $(document).on('change', '.device-checkbox, .device-checkbox-edit', function() {
            var $modal = $(this).closest('.modal');
            var isEdit = $(this).hasClass('device-checkbox-edit');
            var selector = isEdit ? '.device-checkbox-edit' : '.device-checkbox';
            var categoryId = $(this).data('category');
            var isChecked = $(this).is(':checked');

            if (isChecked) {
                // Uncheck all other checkboxes in the same category within this container/modal
                var $siblings = isEdit ? $modal.find(selector + '[data-category="' + categoryId + '"]') : $(selector + '[data-category="' + categoryId + '"]');
                $siblings.not(this).prop('checked', false).closest('.device-item-card').removeClass('selected-item');
                $(this).closest('.device-item-card').addClass('selected-item');
            } else {
                $(this).closest('.device-item-card').removeClass('selected-item');
            }
        });

        // Initialize pre-checked checkbox styles when modal opens
        $('.modal').on('shown.bs.modal', function() {
            var $modal = $(this);
            $modal.find('.device-checkbox-edit, .device-checkbox').each(function() {
                if ($(this).is(':checked')) {
                    $(this).closest('.device-item-card').addClass('selected-item');
                } else {
                    $(this).closest('.device-item-card').removeClass('selected-item');
                }
            });
        });

        // Form submission validation: Ensure at least 1 device checkbox is checked
        $('#device-movement-form').submit(function(e) {
            if ($('.device-checkbox:checked').length === 0) {
                alert('Please select at least one device for movement.');
                e.preventDefault();
                return false;
            }
        });

        setTimeout(function() {
            $("#flash_message").fadeOut();
        }, 4000);
    });
</script>
