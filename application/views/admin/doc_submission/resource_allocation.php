<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php 
  $user_role_id = isset($user_role_id) ? $user_role_id : 0;
  if (!$user_role_id && isset($session['user_id'])) {
    $u_info = $this->Xin_model->read_user_info($session['user_id']);
    if (!empty($u_info)) {
      $user_role_id = $u_info[0]->user_role_id;
    }
  }
?>

<style>
  .table-crisp { border: 2px solid #cbd5e1 !important; border-collapse: collapse !important; width: 100%; }
  .table-crisp th { background: linear-gradient(90deg, #0177bc, #0284c7) !important; color: #ffffff !important; border: 1px solid #015486 !important; font-size: 12px !important; font-weight: 800 !important; padding: 12px 10px !important; text-align: left; white-space: nowrap; }
  .table-crisp td { border: 1px solid #cbd5e1 !important; padding: 10px 12px !important; vertical-align: middle !important; font-size: 12px; }
  .table-crisp tr.proposal-group-end td { border-bottom: 2px solid #0177bc !important; }
  .merged-cell { background: #f0f7ff !important; border-right: 2px solid #0177bc !important; border-bottom: 2px solid #0177bc !important; vertical-align: middle !important; }
  .pulse-running {
    animation: pulse-animation 1.5s infinite;
    background-color: #ef4444 !important;
    color: #ffffff !important;
    border: 1px solid #dc2626 !important;
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-weight: 700;
  }
  @keyframes pulse-animation {
    0% { box-shadow: 0 0 0 0px rgba(239, 68, 68, 0.6); }
    70% { box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
    100% { box-shadow: 0 0 0 0px rgba(239, 68, 68, 0); }
  }
  #ajax_toast_alert {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    min-width: 280px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    display: none;
  }
  .btn-flex-container {
    display: flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
    flex-wrap: nowrap;
  }
  .breadcrumbs-hr-top .breadcrumb { margin-bottom: 0px !important; padding-bottom: 4px !important; }
  .content { padding-top: 6px !important; }
</style>

<!-- Floating Toast Alert for Seamless AJAX Responses -->
<div id="ajax_toast_alert" class="alert alert-success alert-dismissible" role="alert">
  <button type="button" class="close" onclick="$('#ajax_toast_alert').fadeOut();">&times;</button>
  <span id="ajax_toast_message">Operation completed successfully.</span>
</div>

<div class="container-fluid <?php echo $get_animate; ?>" style="margin-top: 0px; padding-top: 0px;">

  <?php if ($this->session->flashdata('result')): ?>
    <div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?php echo $this->session->flashdata('result'); ?></div>
  <?php endif; ?>
  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?php echo $this->session->flashdata('error'); ?></div>
  <?php endif; ?>

  <!-- Title & Action Bar -->
  <div class="row" style="margin-bottom: 15px;">
    <div class="<?php echo ($user_role_id != 3) ? 'col-md-8' : 'col-md-12'; ?>">
      <h3 style="margin:0; font-weight:800; color:#0177bc;">Resource Allocation & Multi-Trigger Time Tracking</h3>
    </div>
    <?php if ($user_role_id != 3): ?>
    <div class="col-md-4 text-right">
      <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#modalAssignResource" style="background:#0177bc; border:none; font-weight:700;">
        <i class="fa fa-user-plus"></i> Assign Resource(s)
      </button>
    </div>
    <?php endif; ?>
  </div>

  <div class="box box-info" style="border-top:3px solid #0177bc;">
    <div class="box-body table-responsive" style="overflow-x:auto;">
      <table class="table table-crisp" style="font-size:12px; min-width:980px;">
        <thead>
          <tr>
            <th>Proposal No</th>
            <th>Project Title</th>
            <?php if ($user_role_id != 3): ?>
            <th>Assigned Employee</th>
            <?php endif; ?>
            <th>Role</th>
            <th>Status</th>
            <th>Triggers</th>
            <th>Total Work Spent</th>
            <th style="min-width:240px; white-space:nowrap;">Actions / Multi-Trigger Controls</th>
          </tr>
        </thead>
        <tbody>
          <?php
            if (!empty($assignments)):
              $grouped = array();
              foreach ($assignments as $a) {
                $pid = $a->proposal_id ?: '0';
                if (!isset($grouped[$pid])) {
                  $grouped[$pid] = array();
                }
                $grouped[$pid][] = $a;
              }

              foreach ($grouped as $pid => $items):
                $rowcount = count($items);
                foreach ($items as $idx => $a):
                  $is_last_row = ($idx === $rowcount - 1);
                  $row_class = $is_last_row ? 'class="proposal-group-end"' : '';

                  $total_mins = (int)$a->total_minutes;
                  $hours = floor($total_mins / 60);
                  $mins  = $total_mins % 60;
                  $formatted_time = ($hours > 0 ? "{$hours}h {$mins}m" : "{$mins}m");
          ?>
            <tr id="assignment_row_<?php echo $a->id; ?>" <?php echo $row_class; ?>>
              <?php if ($idx === 0): ?>
                <td rowspan="<?php echo $rowcount; ?>" class="merged-cell">
                  <b style="color:#0177bc; font-size:13px; white-space:nowrap;"><?php echo htmlspecialchars($a->proposal_no); ?></b>
                </td>
                <td rowspan="<?php echo $rowcount; ?>" class="merged-cell" style="font-weight:700; color:#0f172a;">
                  <?php echo htmlspecialchars($a->project_title); ?>
                </td>
              <?php endif; ?>

              <?php if ($user_role_id != 3): ?>
              <td><b style="white-space:nowrap;"><?php echo htmlspecialchars($a->first_name . ' ' . $a->last_name); ?></b></td>
              <?php endif; ?>
              <td><span class="label" style="background:#e0f2fe; color:#0369a1; font-weight:700; border:1px solid #bae6fd; white-space:nowrap;"><?php echo htmlspecialchars($a->role ?: 'Member'); ?></span></td>
              
              <!-- Status Column -->
              <td class="col-status" style="white-space:nowrap;">
                <?php if ($a->is_timer_running): ?>
                  <span class="pulse-running"><i class="fa fa-clock-o fa-spin"></i> Running</span>
                <?php elseif ($a->task_status == 'Completed'): ?>
                  <span class="label label-success"><i class="fa fa-check"></i> Completed</span>
                <?php elseif ($a->task_status == 'Paused'): ?>
                  <span class="label label-warning" style="background:#fef3c7; color:#d97706; border:1px solid #fde68a;"><i class="fa fa-pause"></i> Paused</span>
                <?php else: ?>
                  <span class="label label-default"><i class="fa fa-hourglass-start"></i> Pending</span>
                <?php endif; ?>
              </td>

              <!-- Triggers Count Column -->
              <td class="col-triggers text-center" style="white-space:nowrap;">
                <span class="badge" style="background:#0284c7; color:#fff; font-size:11px;"><?php echo (int)$a->session_count; ?></span>
              </td>

              <!-- Total Work Spent Column -->
              <td class="col-total-time text-center" style="white-space:nowrap;"><b style="color:#059669;"><?php echo $formatted_time; ?></b></td>

              <!-- Actions & Timer Controls (Inline Flex Layout) -->
              <td class="col-actions text-center">
                <div class="btn-flex-container">
                  <?php if ($a->is_timer_running): ?>
                    <button type="button" class="btn btn-xs btn-danger btn-stop-timer" data-id="<?php echo $a->id; ?>" data-emp="<?php echo htmlspecialchars($a->first_name . ' ' . $a->last_name); ?>" data-start="<?php echo date('d M, h:i A', strtotime($a->current_start_datetime)); ?>">
                      <i class="fa fa-stop-circle"></i> Stop / Pause Timer
                    </button>
                  <?php elseif ($a->task_status == 'Completed'): ?>
                    <a href="<?php echo site_url('admin/doc_submission/reopen_work/' . $a->id); ?>" class="btn btn-xs btn-default btn-reopen-task" data-id="<?php echo $a->id; ?>" title="Re-open task for further work triggers">
                      <i class="fa fa-undo"></i> Re-Start
                    </a>
                  <?php else: ?>
                    <a href="<?php echo site_url('admin/doc_submission/start_work/' . $a->id); ?>" class="btn btn-xs btn-success btn-start-timer" data-id="<?php echo $a->id; ?>">
                      <i class="fa fa-play"></i> Start
                    </a>
                    <a href="<?php echo site_url('admin/doc_submission/complete_work/' . $a->id); ?>" class="btn btn-xs btn-primary btn-complete-task" data-id="<?php echo $a->id; ?>">
                      <i class="fa fa-check-circle"></i> Complete
                    </a>
                  <?php endif; ?>

                  <!-- Time Logs History Button -->
                  <button type="button" class="btn btn-xs btn-info btn-view-logs" data-id="<?php echo $a->id; ?>" data-emp="<?php echo htmlspecialchars($a->first_name . ' ' . $a->last_name); ?>" style="background:#0284c7; border:none;">
                    <i class="fa fa-history"></i> Logs (<?php echo (int)$a->session_count; ?>)
                  </button>
                </div>
              </td>
            </tr>
          <?php 
                endforeach;
              endforeach; 
            else: 
          ?>
            <tr><td colspan="<?php echo ($user_role_id != 3) ? '8' : '7'; ?>" class="text-center text-muted">No resource assignments found in database.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Stop / Pause Timer with Optional Remarks -->
<div class="modal fade" id="modalStopTimer" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background:#dc3545; color:#fff;">
        <button type="button" class="close" data-dismiss="modal" style="color:#fff;"><span>&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-pause-circle"></i> Stop / Pause Timer Trigger</h4>
      </div>
      <form id="formStopTimer" action="" method="post">
        <div class="modal-body" style="font-size:12px;">
          <p style="margin-bottom:10px;">Stopping session timer for <b id="stop_emp_name">Employee</b> (Started at: <span id="stop_start_time" class="text-primary font-weight-bold"></span>)</p>
          <div class="form-group">
            <label>Today's Session Notes / Remarks <small class="text-muted">(Optional)</small></label>
            <textarea name="session_remarks" class="form-control input-sm" rows="3" placeholder="Summary of work completed in this trigger session..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger btn-sm" id="btnSubmitStopTimer"><i class="fa fa-stop"></i> Stop & Record Trigger</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal View Session Time Logs History -->
<div class="modal fade" id="modalViewLogs" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background:#0177bc; color:#fff;">
        <button type="button" class="close" data-dismiss="modal" style="color:#fff;"><span>&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-history"></i> Work Session Triggers History — <span id="log_emp_name"></span></h4>
      </div>
      <div class="modal-body" style="font-size:12px;">
        <div class="row" style="margin-bottom:12px;">
          <div class="col-md-6">
            <h5 style="margin:0; font-weight:700; color:#0177bc;">Multiple Time Triggers Audit Log</h5>
          </div>
          <div class="col-md-6 text-right">
            <b style="font-size:13px; color:#059669;">Total Cumulative Duration: <span id="log_total_time">0m</span></b>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-striped" style="font-size:12px;">
            <thead style="background:#f1f5f9;">
              <tr>
                <th>Trigger #</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Duration Spent</th>
                <th>Session Remarks / Notes</th>
                <th style="width:60px;">Action</th>
              </tr>
            </thead>
            <tbody id="logs_table_body">
              <tr><td colspan="6" class="text-center">Loading session time logs...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Assign Resource (Supports Multiple Employee Selection & Multiselect Roles) -->
<div class="modal fade" id="modalAssignResource" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background:#0177bc; color:#fff;">
        <button type="button" class="close" data-dismiss="modal" style="color:#fff;"><span>&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-users"></i> Assign Resource(s) to Proposal</h4>
      </div>
      <form action="<?php echo site_url('admin/doc_submission/save_assignment'); ?>" method="post">
        <div class="modal-body" style="font-size:12px;">
          
          <div class="form-group">
            <label>Select Proposal <span class="text-danger">*</span></label>
            <select name="proposal_id" class="form-control input-sm" required>
              <option value="">Select Proposal</option>
              <?php if (!empty($proposals)): foreach ($proposals as $p): ?>
                <option value="<?php echo $p->id; ?>"><?php echo $p->proposal_no . ' — ' . $p->project_title; ?></option>
              <?php endforeach; endif; ?>
            </select>
          </div>

          <!-- Multiple Employees Selection Dropdown -->
          <div class="form-group">
            <label>Select Employee(s) <span class="text-danger">*</span> <small class="text-muted">(Select one or multiple employees)</small></label>
            <select name="employee_id[]" id="employee_select_allocation" class="form-control input-sm select2" multiple="multiple" data-placeholder="Select One or Multiple Employees..." style="width:100%;" required>
              <?php if (!empty($employees)): foreach ($employees as $e): ?>
                <option value="<?php echo $e->user_id; ?>"><?php echo htmlspecialchars($e->first_name . ' ' . $e->last_name); ?></option>
              <?php endforeach; endif; ?>
            </select>
          </div>

          <!-- Dynamic Individual Roles Multiselect Section per Selected Employee -->
          <div id="individual_roles_section" style="display:none; margin-bottom:15px; background:#f0f7ff; border:1px solid #bae6fd; border-radius:8px; padding:14px;">
            <label style="color:#0177bc; font-weight:800; font-size:12px; margin-bottom:10px; display:block;">
              <i class="fa fa-users"></i> Individual Project Role(s) per Employee <small class="text-muted">(Select or type multiple roles)</small>
            </label>
            <div id="individual_roles_container"></div>
          </div>

          <div class="form-group">
            <label>Remarks / Instructions</label>
            <textarea name="remarks" class="form-control input-sm" rows="2" placeholder="Task details or specific instructions..."></textarea>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-info btn-sm" style="background:#0177bc; border:none;"><i class="fa fa-save"></i> Assign Selected Resource(s)</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  var siteUrl = '<?php echo site_url(); ?>';
  if (!siteUrl.endsWith('/')) { siteUrl += '/'; }

  var availableRoles = [
    "Team Lead",
    "Proposal Writer",
    "Technical Specialist",
    "Financial Expert",
    "UI/UX Designer",
    "Solution Architect",
    "Business Analyst",
    "Project Manager",
    "Reviewer / QA"
  ];

  function showToast(message, isError) {
    var $toast = $('#ajax_toast_alert');
    var $msg = $('#ajax_toast_message');
    $msg.text(message);
    if (isError) {
      $toast.removeClass('alert-success').addClass('alert-danger');
    } else {
      $toast.removeClass('alert-danger').addClass('alert-success');
    }
    $toast.fadeIn().delay(3000).fadeOut();
  }

  function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
  }

  function renderRowActions(a) {
    var empName = escapeHtml((a.first_name || '') + ' ' + (a.last_name || ''));
    var html = '<div class="btn-flex-container">';
    if (a.is_timer_running) {
      html += '<button type="button" class="btn btn-xs btn-danger btn-stop-timer" data-id="' + a.id + '" data-emp="' + empName + '" data-start="' + escapeHtml(a.current_start_formatted || '') + '">' +
                '<i class="fa fa-stop-circle"></i> Stop / Pause Timer' +
              '</button>';
    } else if (a.task_status == 'Completed') {
      html += '<a href="' + siteUrl + 'admin/doc_submission/reopen_work/' + a.id + '" class="btn btn-xs btn-default btn-reopen-task" data-id="' + a.id + '">' +
                '<i class="fa fa-undo"></i> Re-Start' +
              '</a>';
    } else {
      html += '<a href="' + siteUrl + 'admin/doc_submission/start_work/' + a.id + '" class="btn btn-xs btn-success btn-start-timer" data-id="' + a.id + '">' +
                '<i class="fa fa-play"></i> Start' +
              '</a>' +
              '<a href="' + siteUrl + 'admin/doc_submission/complete_work/' + a.id + '" class="btn btn-xs btn-primary btn-complete-task" data-id="' + a.id + '">' +
                '<i class="fa fa-check-circle"></i> Complete' +
              '</a>';
    }
    html += '<button type="button" class="btn btn-xs btn-info btn-view-logs" data-id="' + a.id + '" data-emp="' + empName + '" style="background:#0284c7; border:none;">' +
              '<i class="fa fa-history"></i> Logs (' + parseInt(a.session_count) + ')' +
            '</button>';
    html += '</div>';
    return html;
  }

  function updateRowUI(a) {
    if (!a || !a.id) return;
    var $row = $('#assignment_row_' + a.id);
    if ($row.length > 0) {
      // Status
      var statusHtml = '';
      if (a.is_timer_running) {
        statusHtml = '<span class="pulse-running"><i class="fa fa-clock-o fa-spin"></i> Running</span>';
      } else if (a.task_status == 'Completed') {
        statusHtml = '<span class="label label-success"><i class="fa fa-check"></i> Completed</span>';
      } else if (a.task_status == 'Paused') {
        statusHtml = '<span class="label label-warning" style="background:#fef3c7; color:#d97706; border:1px solid #fde68a;"><i class="fa fa-pause"></i> Paused</span>';
      } else {
        statusHtml = '<span class="label label-default"><i class="fa fa-hourglass-start"></i> Pending</span>';
      }
      $row.find('.col-status').html(statusHtml);

      // Triggers Count
      $row.find('.col-triggers').html('<span class="badge" style="background:#0284c7; color:#fff; font-size:11px;">' + parseInt(a.session_count) + ' trigger(s)</span>');

      // Total Work Spent
      $row.find('.col-total-time').html('<b style="color:#059669;">' + (a.formatted_time || '0m') + '</b>');

      // Actions
      $row.find('.col-actions').html(renderRowActions(a));
    }
  }

  $(document).ready(function() {
    $('#modalAssignResource').on('shown.bs.modal', function() {
      if ($.fn.select2) {
        $('.select2').select2({
          placeholder: "Select One or Multiple Employees...",
          allowClear: true
        });
        $('.select2-role').select2({
          placeholder: "Select or Type Default Role(s)...",
          tags: true,
          tokenSeparators: [','],
          allowClear: true
        });
      }
    });

    $('#employee_select_allocation').on('change', function() {
      var selectedOptions = $(this).find('option:selected');
      var container = $('#individual_roles_container');
      container.empty();

      if (selectedOptions.length > 0) {
        $('#individual_roles_section').show();

        var roleOptsHtml = '';
        $.each(availableRoles, function(idx, roleName) {
          roleOptsHtml += '<option value="' + escapeHtml(roleName) + '">' + escapeHtml(roleName) + '</option>';
        });

        selectedOptions.each(function() {
          var empId = $(this).val();
          var empName = $(this).text();
          var rowHtml = '<div class="row" style="margin-bottom:10px; align-items:center; display:flex;">' +
                          '<div class="col-md-4" style="padding-top:2px;">' +
                            '<b style="font-size:12px; color:#0f172a;"><i class="fa fa-user-circle" style="color:#0177bc;"></i> ' + escapeHtml(empName) + '</b>' +
                          '</div>' +
                          '<div class="col-md-8">' +
                            '<select name="employee_roles[' + empId + '][]" class="form-control input-sm select2-ind-role" multiple="multiple" data-placeholder="Select Role(s) for ' + escapeHtml(empName) + '" style="width:100%;">' +
                              roleOptsHtml +
                            '</select>' +
                          '</div>' +
                        '</div>';
          container.append(rowHtml);
        });

        if ($.fn.select2) {
          $('.select2-ind-role').select2({
            placeholder: "Select Role(s)...",
            tags: true,
            tokenSeparators: [','],
            allowClear: true
          });
        }
      } else {
        $('#individual_roles_section').hide();
      }
    });

    // 1. AJAX Handler: Start Session Timer
    $(document).on('click', '.btn-start-timer', function(e) {
      e.preventDefault();
      var url = $(this).attr('href');
      var $btn = $(this);
      $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Starting...');

      $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',
        success: function(res) {
          if (res.success) {
            showToast(res.message, false);
            if (res.assignment) {
              updateRowUI(res.assignment);
            }
          } else {
            showToast(res.message || 'Error starting timer.', true);
            $btn.prop('disabled', false);
          }
        },
        error: function() {
          showToast('Failed to communicate with server.', true);
          $btn.prop('disabled', false);
        }
      });
    });

    // 2. Open Stop/Pause Timer Modal
    $(document).on('click', '.btn-stop-timer', function() {
      var assignmentId = $(this).data('id');
      var empName = $(this).data('emp');
      var startTime = $(this).data('start');

      $('#stop_emp_name').text(empName);
      $('#stop_start_time').text(startTime);
      $('#formStopTimer').attr('action', siteUrl + 'admin/doc_submission/end_work/' + assignmentId);
      $('#formStopTimer').find('textarea[name="session_remarks"]').val('');
      $('#modalStopTimer').modal('show');
    });

    // AJAX Handler: Submit Stop Timer Form
    $('#formStopTimer').on('submit', function(e) {
      e.preventDefault();
      var actionUrl = $(this).attr('action');
      var formData = $(this).serialize();
      var $submitBtn = $('#btnSubmitStopTimer');
      $submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Stopping...');

      $.ajax({
        url: actionUrl,
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(res) {
          $submitBtn.prop('disabled', false).html('<i class="fa fa-stop"></i> Stop & Record Trigger');
          $('#modalStopTimer').modal('hide');
          if (res.success) {
            showToast(res.message, false);
            if (res.assignment) {
              updateRowUI(res.assignment);
            }
          } else {
            showToast(res.message || 'Error stopping timer.', true);
          }
        },
        error: function() {
          $submitBtn.prop('disabled', false).html('<i class="fa fa-stop"></i> Stop & Record Trigger');
          showToast('Failed to stop timer.', true);
        }
      });
    });

    // 3. AJAX Handler: Complete Task
    $(document).on('click', '.btn-complete-task', function(e) {
      e.preventDefault();
      if (!confirm('Are you sure you want to mark this task as fully completed?')) { return; }
      var url = $(this).attr('href');
      var $btn = $(this);
      $btn.prop('disabled', true);

      $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',
        success: function(res) {
          if (res.success) {
            showToast(res.message, false);
            if (res.assignment) {
              updateRowUI(res.assignment);
            }
          } else {
            showToast(res.message || 'Error completing task.', true);
            $btn.prop('disabled', false);
          }
        },
        error: function() {
          showToast('Server error.', true);
          $btn.prop('disabled', false);
        }
      });
    });

    // 4. AJAX Handler: Re-open Task
    $(document).on('click', '.btn-reopen-task', function(e) {
      e.preventDefault();
      var url = $(this).attr('href');
      var $btn = $(this);
      $btn.prop('disabled', true);

      $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',
        success: function(res) {
          if (res.success) {
            showToast(res.message, false);
            if (res.assignment) {
              updateRowUI(res.assignment);
            }
          } else {
            showToast(res.message || 'Error reopening task.', true);
            $btn.prop('disabled', false);
          }
        },
        error: function() {
          showToast('Server error.', true);
          $btn.prop('disabled', false);
        }
      });
    });

    // 5. Open View Time Logs History Modal & AJAX Fetch
    var activeModalAssignmentId = null;

    function loadTimeLogsModal(assignmentId, empName) {
      activeModalAssignmentId = assignmentId;
      if (empName) { $('#log_emp_name').text(empName); }
      $('#logs_table_body').html('<tr><td colspan="6" class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading session time logs...</td></tr>');
      $('#modalViewLogs').modal('show');

      $.ajax({
        url: siteUrl + 'admin/doc_submission/get_time_logs_ajax/' + assignmentId,
        type: 'GET',
        dataType: 'json',
        success: function(res) {
          if (res.success && res.logs.length > 0) {
            var html = '';
            $('#log_total_time').text(res.formatted_time || '0m');

            $.each(res.logs, function(idx, log) {
              var triggerNum = res.logs.length - idx;
              var startStr = log.start_datetime ? log.start_datetime : '—';
              var endStr = log.end_datetime ? log.end_datetime : '<span class="label label-warning">Running</span>';
              var duration = log.end_datetime ? (log.total_minutes + ' mins') : 'In progress...';
              var remarks = log.remarks ? escapeHtml(log.remarks) : '<span class="text-muted">No notes</span>';
              var deleteUrl = siteUrl + 'admin/doc_submission/delete_time_log/' + log.id;

              html += '<tr>' +
                        '<td><b>Trigger #' + triggerNum + '</b></td>' +
                        '<td>' + startStr + '</td>' +
                        '<td>' + endStr + '</td>' +
                        '<td><b style="color:#059669;">' + duration + '</b></td>' +
                        '<td>' + remarks + '</td>' +
                        '<td><a href="' + deleteUrl + '" class="btn btn-xs btn-danger btn-delete-log" onclick="return confirm(\'Delete this trigger log?\');"><i class="fa fa-trash"></i></a></td>' +
                      '</tr>';
            });
            $('#logs_table_body').html(html);
          } else {
            $('#log_total_time').text('0m');
            $('#logs_table_body').html('<tr><td colspan="6" class="text-center text-muted">No session triggers recorded yet. Click "Start Timer" to begin a work session.</td></tr>');
          }
        },
        error: function() {
          $('#logs_table_body').html('<tr><td colspan="6" class="text-center text-danger">Failed to fetch time log history.</td></tr>');
        }
      });
    }

    $(document).on('click', '.btn-view-logs', function() {
      var assignmentId = $(this).data('id');
      var empName = $(this).data('emp');
      loadTimeLogsModal(assignmentId, empName);
    });

    // 6. AJAX Handler: Delete Time Log in Modal
    $(document).on('click', '.btn-delete-log', function(e) {
      e.preventDefault();
      var url = $(this).attr('href');
      var $tr = $(this).closest('tr');
      $tr.css('opacity', 0.5);

      $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',
        success: function(res) {
          if (res.success) {
            showToast(res.message, false);
            if (res.assignment) {
              updateRowUI(res.assignment);
              loadTimeLogsModal(res.assignment.id, (res.assignment.first_name + ' ' + res.assignment.last_name));
            }
          } else {
            showToast(res.message || 'Error deleting log.', true);
            $tr.css('opacity', 1);
          }
        },
        error: function() {
          showToast('Failed to delete log.', true);
          $tr.css('opacity', 1);
        }
      });
    });
  });
</script>
