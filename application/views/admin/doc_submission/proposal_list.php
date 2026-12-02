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

<link rel="stylesheet" href="<?php echo base_url(); ?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
<style>
  .filter-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px 16px; margin-bottom: 16px; }
  .progress { position: relative; background-color: #cbd5e1; border-radius: 4px; overflow: hidden; margin-bottom: 0; }
  .progress-bar { display: flex !important; align-items: center !important; justify-content: center !important; font-weight: 800 !important; font-size: 11px !important; color: #ffffff !important; text-shadow: 0 1px 2px rgba(0,0,0,0.6) !important; text-align: center !important; line-height: 1 !important; }

  /* Urgency animations and highlights for proposals nearing submission deadline */
  @keyframes urgentPulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.02); opacity: 0.88; }
    100% { transform: scale(1); opacity: 1; }
  }
  .proposal-row-critical {
    background-color: #fff1f2 !important;
  }
  .proposal-row-critical,
  .proposal-row-critical > td {
    background-color: #ffe4e6 !important;
  }
  .proposal-row-urgent {
    background-color: #fff7ed !important;
  }
  .proposal-row-urgent,
  .proposal-row-urgent > td {
    background-color: #ffedd5 !important;
  }
  .badge-pulse {
    animation: urgentPulse 1.8s infinite;
  }
  .breadcrumbs-hr-top .breadcrumb { margin-bottom: 0px !important; padding-bottom: 4px !important; }
  .content { padding-top: 6px !important; }
</style>

<div class="container-fluid <?php echo $get_animate; ?>" style="margin-top: 0px; padding-top: 0px;">

  <?php if ($this->session->flashdata('result')): ?>
    <div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?php echo $this->session->flashdata('result'); ?></div>
  <?php endif; ?>
  <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?php echo $this->session->flashdata('error'); ?></div>
  <?php endif; ?>

  <!-- Header -->
  <div class="row" style="margin-bottom: 15px;">
    <div class="<?php echo ($user_role_id != 3) ? 'col-md-8' : 'col-md-12'; ?>">
      <h3 style="margin:0; font-weight:800; color:#1b2559;">Tender Notice Tracker</h3>
      <p style="margin:2px 0 0 0; color:#707eae; font-size:12px;">Manage Tenders, RFPs, EOIs, e-GP, UI/UX & AMC Proposals</p>
    </div>
    <?php if ($user_role_id != 3): ?>
    <div class="col-md-4 text-right">
      <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalCreateProposal" style="border-radius:6px; font-weight:600;">
        <i class="fa fa-plus"></i> Add New
      </button>
    </div>
    <?php endif; ?>
  </div>

  <!-- Filters Bar -->
  <div class="filter-card">
    <form method="get" action="<?php echo site_url('admin/doc_submission/proposal_tracking'); ?>">
      <div class="row">
        <div class="col-md-2">
          <label style="font-size:11px; font-weight:700;">SUBMISSION TYPE</label>
          <select name="submission_type" class="form-control input-sm">
            <option value="">All Submission Types</option>
            <option value="Online" <?php echo ($this->input->get('submission_type') == 'Online') ? 'selected' : ''; ?>>Online</option>
            <option value="Offline" <?php echo ($this->input->get('submission_type') == 'Offline') ? 'selected' : ''; ?>>Offline</option>
          </select>
        </div>
        <div class="col-md-2">
          <label style="font-size:11px; font-weight:700;">TYPE</label>
          <select name="doc_type" class="form-control input-sm">
            <option value="">All Document Types</option>
            <option value="RFP" <?php echo ($this->input->get('doc_type') == 'RFP') ? 'selected' : ''; ?>>RFP</option>
            <option value="EOI" <?php echo ($this->input->get('doc_type') == 'EOI') ? 'selected' : ''; ?>>EOI</option>
            <option value="RFQ" <?php echo ($this->input->get('doc_type') == 'RFQ') ? 'selected' : ''; ?>>RFQ</option>
            <option value="Tender" <?php echo ($this->input->get('doc_type') == 'Tender') ? 'selected' : ''; ?>>Tender</option>
            <option value="e-GP" <?php echo ($this->input->get('doc_type') == 'e-GP') ? 'selected' : ''; ?>>e-GP</option>
            <option value="UI Design" <?php echo ($this->input->get('doc_type') == 'UI Design') ? 'selected' : ''; ?>>UI Design</option>
            <option value="UI/UX" <?php echo ($this->input->get('doc_type') == 'UI/UX') ? 'selected' : ''; ?>>UI/UX</option>
            <option value="Proposal" <?php echo ($this->input->get('doc_type') == 'Proposal') ? 'selected' : ''; ?>>Proposal</option>
            <option value="AMC" <?php echo ($this->input->get('doc_type') == 'AMC') ? 'selected' : ''; ?>>AMC</option>
            <option value="General" <?php echo ($this->input->get('doc_type') == 'General') ? 'selected' : ''; ?>>General</option>
          </select>
        </div>
        <div class="col-md-2">
          <label style="font-size:11px; font-weight:700;">STATUS</label>
          <select name="status" class="form-control input-sm">
            <option value="">All Statuses</option>
            <option value="Draft" <?php echo ($this->input->get('status') == 'Draft') ? 'selected' : ''; ?>>Draft</option>
            <option value="In Progress" <?php echo ($this->input->get('status') == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
            <option value="Submitted" <?php echo ($this->input->get('status') == 'Submitted') ? 'selected' : ''; ?>>Submitted</option>
            <option value="Won" <?php echo ($this->input->get('status') == 'Won') ? 'selected' : ''; ?>>Won</option>
            <option value="Lost" <?php echo ($this->input->get('status') == 'Lost') ? 'selected' : ''; ?>>Lost</option>
            <option value="Cancelled" <?php echo ($this->input->get('status') == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
          </select>
        </div>
        <div class="col-md-2">
          <label style="font-size:11px; font-weight:700;">From Date</label>
          <input type="date" name="from_date" class="form-control input-sm" value="<?php echo htmlspecialchars(isset($from_date) ? $from_date : ($this->input->get('from_date') ?: '')); ?>" title="Filter by Submission Date From">
        </div>
        <div class="col-md-2">
          <label style="font-size:11px; font-weight:700;">To Date</label>
          <input type="date" name="to_date" class="form-control input-sm" value="<?php echo htmlspecialchars(isset($to_date) ? $to_date : ($this->input->get('to_date') ?: '')); ?>" title="Filter by Submission Date To">
        </div>
        <div class="col-md-2">
          <label style="font-size:11px; font-weight:700;">SEARCH BY TITLE / CODE / CLIENT</label>
          <input type="text" name="search" class="form-control input-sm" value="<?php echo htmlspecialchars($this->input->get('search') ?: ''); ?>" placeholder="Proposal No / Title / Client...">
        </div>
      </div>
      <div class="row" style="margin-top:10px;">
        <div class="col-md-12" style="display:flex; gap:6px;">
          <button type="submit" class="btn btn-info btn-sm" style="min-width:90px;"><i class="fa fa-filter"></i> Filter</button>
          <a href="<?php echo site_url('admin/doc_submission/proposal_tracking'); ?>" class="btn btn-default btn-sm" title="Reset to Current Date default" style="padding: 5px 12px;"><i class="fa fa-refresh"></i> Reset</a>
        </div>
      </div>
    </form>
  </div>

  <!-- Dynamic Proposals Table -->
  <div class="box box-primary">
    <div class="box-body table-responsive">
      <table class="table table-bordered table-striped table-hover" id="proposalTable" style="font-size:12px;">
        <thead>
          <tr style="background:#298bbc; color:#fff;">
            <th>Proposal No</th>
            <th>Project Title & Ref</th>
            <th>Document Type</th>
            <th>Ministry / Client</th>
            <th>Published</th>
            <th style="min-width:175px;">Submission Date & Time <i class="fa fa-sort-amount-asc" title="Sorted ASC (Earliest deadline first)" style="color:#fde047; font-size:11px;"></i></th>
            <th>Sub Type</th>
            <th>Tender Fee</th>
            <th>Progress %</th>
            <th>JV Deal</th>
            <th>Status</th>
            <th style="width:100px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($proposals)): foreach ($proposals as $p): ?>
            <?php
              $now = time();
              $sub_time = !empty($p->submission_datetime) ? strtotime($p->submission_datetime) : null;
              $diff_seconds = $sub_time ? ($sub_time - $now) : null;
              $diff_hours = $diff_seconds !== null ? ($diff_seconds / 3600) : null;

              $is_closed = in_array($p->status, array('Submitted', 'Won', 'Lost', 'Cancelled'));
              $is_critical_24h = false;
              $is_urgent_36h   = false;
              $is_expired      = false;

              if ($sub_time && !$is_closed) {
                if ($diff_seconds < 0) {
                  $is_expired = true;
                } elseif ($diff_hours <= 24) {
                  $is_critical_24h = true;
                  $is_urgent_36h   = true;
                } elseif ($diff_hours <= 36) {
                  $is_urgent_36h   = true;
                }
              }

              $row_class = '';
              if ($is_critical_24h) {
                $row_class = 'proposal-row-critical';
              } elseif ($is_urgent_36h) {
                $row_class = 'proposal-row-urgent';
              }
            ?>
            <tr class="<?php echo $row_class; ?>">
              <td>
                <a href="<?php echo site_url('admin/doc_submission/details/' . $p->id); ?>" style="color:#298bbc; font-weight:bold; text-decoration:none;" title="View Details">
                  <?php echo htmlspecialchars($p->proposal_no); ?>
                </a>
              </td>
              <td>
                <a href="<?php echo site_url('admin/doc_submission/details/' . $p->id); ?>" style="color:#1b2559; font-weight:bold; text-decoration:none;" title="View Details">
                  <?php echo htmlspecialchars($p->project_title); ?>
                </a><br>
                <small class="text-muted">Ref: <?php echo htmlspecialchars($p->tender_ref_no ?: '—'); ?></small>
              </td>
              <td><span class="label label-info"><?php echo htmlspecialchars($p->document_type); ?></span></td>
              <td>
                <b><?php echo htmlspecialchars($p->client_name); ?></b>
                <?php if ($p->ministry): ?><br><small class="text-muted"><?php echo htmlspecialchars($p->ministry); ?></small><?php endif; ?>
              </td>
              <td><?php echo $p->published_date ? date('d M Y', strtotime($p->published_date)) : '—'; ?></td>
              <td>
                <?php if ($sub_time): ?>
                  <?php if ($is_critical_24h): ?>
                    <?php
                      $rem_h = max(0, floor($diff_seconds / 3600));
                      $rem_m = max(0, floor(($diff_seconds % 3600) / 60));
                    ?>
                    <div style="font-weight: 800; color: #be123c; font-size: 12px;">
                      <i class="fa fa-calendar text-danger"></i> <?php echo date('d M Y, h:i A', $sub_time); ?>
                    </div>
                    <div style="margin-top: 4px;">
                      <span class="label label-danger badge-pulse" style="background-color: #e11d48 !important; color: #fff; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px; box-shadow: 0 1px 4px rgba(225,29,72,0.4);">
                        <i class="fa fa-clock-o"></i> <?php echo ($rem_h > 0 ? $rem_h . 'h ' : '') . $rem_m . 'm left'; ?> (&lt; 24h)
                      </span>
                    </div>
                  <?php elseif ($is_urgent_36h): ?>
                    <?php
                      $rem_h = max(0, floor($diff_seconds / 3600));
                      $rem_m = max(0, floor(($diff_seconds % 3600) / 60));
                    ?>
                    <div style="font-weight: 800; color: #c2410c; font-size: 12px;">
                      <i class="fa fa-calendar"></i> <?php echo date('d M Y, h:i A', $sub_time); ?>
                    </div>
                    <div style="margin-top: 4px;">
                      <span class="label label-danger" style="background-color: #ea580c !important; color: #fff; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px; box-shadow: 0 1px 3px rgba(234,88,12,0.3);">
                        <i class="fa fa-clock-o"></i> <?php echo ($rem_h > 0 ? $rem_h . 'h ' : '') . $rem_m . 'm left'; ?> (&lt; 36h)
                      </span>
                    </div>
                  <?php elseif ($is_expired): ?>
                    <div style="font-weight: 800; color: #be123c; font-size: 12px;">
                      <i class="fa fa-calendar text-danger"></i> <del><?php echo date('d M Y, h:i A', $sub_time); ?></del>
                    </div>
                    <div style="margin-top: 4px;">
                      <span class="label label-danger" style="background-color: #e11d48 !important; color: #fff; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px; box-shadow: 0 1px 4px rgba(225,29,72,0.4);">
                        <i class="fa fa-times-circle"></i> Deadline Passed
                      </span>
                    </div>
                  <?php else: ?>
                    <div style="font-weight: 600; color: #334155; font-size: 12px;">
                      <?php echo date('d M Y, h:i A', $sub_time); ?>
                    </div>
                    <?php if (!$is_closed): ?>
                      <div style="margin-top: 2px;">
                        <small class="text-muted"><i class="fa fa-clock-o"></i> in <?php echo max(1, ceil($diff_hours / 24)); ?> days</small>
                      </div>
                    <?php endif; ?>
                  <?php endif; ?>
                <?php else: ?>
                  —
                <?php endif; ?>
              </td>
              <td><?php echo htmlspecialchars($p->submission_type); ?></td>
              <td>৳ <?php echo number_format($p->tender_fee, 2); ?></td>
              <td>
                <div class="progress" style="height:18px; margin-bottom:0;">
                  <div class="progress-bar progress-bar-success" style="width:<?php echo (float)$p->progress; ?>%;">
                    <?php echo (float)$p->progress; ?>%
                  </div>
                </div>
                <small class="text-muted">Rem: <?php echo (float)$p->remaining_progress; ?>%</small>
              </td>
              <td>
                <?php if ($p->is_jv): ?>
                  <span class="label label-success">Yes (<?php echo htmlspecialchars($p->jv_company); ?>)</span>
                <?php else: ?>
                  <span class="label label-default">No</span>
                <?php endif; ?>
              </td>
              <td>
                <?php
                  $status_class = 'default';
                  if ($p->status == 'In Progress') $status_class = 'info';
                  else if ($p->status == 'Submitted') $status_class = 'primary';
                  else if ($p->status == 'Won') $status_class = 'success';
                  else if ($p->status == 'Lost') $status_class = 'danger';
                  else if ($p->status == 'Cancelled') $status_class = 'warning';
                ?>
                <span class="label label-<?php echo $status_class; ?>"><?php echo htmlspecialchars($p->status); ?></span>
              </td>
              <td style="white-space:nowrap;">
                <a href="<?php echo site_url('admin/doc_submission/details/' . $p->id); ?>" class="btn btn-xs btn-info" title="View Overall Tender Details" style="display:inline-block; margin-right:2px;"><i class="fa fa-eye"></i> View</a>
                <?php if ($user_role_id != 3): ?>
                <button type="button" class="btn btn-xs btn-warning" data-toggle="modal" data-target="#modalEditProposal<?php echo $p->id; ?>" title="Edit Proposal Specifications" style="display:inline-block; margin-right:2px;"><i class="fa fa-pencil"></i> Edit</button>
                <a href="<?php echo site_url('admin/doc_submission/delete_proposal/' . $p->id); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Are you sure you want to delete this proposal record?');" title="Delete" style="display:inline-block;"><i class="fa fa-trash"></i></a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="12" class="text-center text-muted">No proposal entries found in database.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Create Proposal Modal (DB Aligned) -->
<div class="modal fade" id="modalCreateProposal" tabindex="-1" role="dialog" aria-labelledby="modalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background:#298bbc; color:#fff;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff;"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="modalLabel">Insert New Proposal / Tender Record</h4>
      </div>
      <form action="<?php echo site_url('admin/doc_submission/save_proposal'); ?>" method="post" enctype="multipart/form-data">
        <div class="modal-body" style="font-size:12px;">
          <div class="row">
            <div class="col-md-8">
              <div class="form-group">
                <label>Project Title <span class="text-danger">*</span></label>
                <input type="text" name="project_title" class="form-control input-sm" required placeholder="Enter Project Title">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Proposal No (Auto Generated)</label>
                <input type="text" class="form-control input-sm" value="<?php echo isset($new_proposal_no) ? $new_proposal_no : 'PROP-2026-07-0001'; ?>" readonly style="background:#edf2f7; font-weight:700;">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Document Type <span class="text-danger">*</span></label>
                <select name="document_type" class="form-control input-sm" required>
                  <option value="RFP">RFP</option>
                  <option value="EOI">EOI</option>
                  <option value="RFQ">RFQ</option>
                  <option value="Tender">Tender</option>
                  <option value="e-GP">e-GP</option>
                  <option value="UI Design">UI Design</option>
                  <option value="UI/UX">UI/UX</option>
                  <option value="Proposal">Proposal</option>
                  <option value="AMC">AMC</option>
                  <option value="General">General</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Ministry</label>
                <input type="text" name="ministry" class="form-control input-sm" placeholder="e.g. Ministry of ICT">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Division</label>
                <input type="text" name="division" class="form-control input-sm" placeholder="e.g. Telecom Division">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Client Name <span class="text-danger">*</span></label>
                <input type="text" name="client_name" class="form-control input-sm" required placeholder="Client / Organization Name">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Tender Ref No</label>
                <input type="text" name="tender_ref_no" class="form-control input-sm" placeholder="Tender Ref No.">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Tender Fee (BDT)</label>
                <input type="number" step="0.01" name="tender_fee" class="form-control input-sm" placeholder="0.00">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label>Published Date</label>
                <input type="date" name="published_date" class="form-control input-sm" value="<?php echo date('Y-m-d'); ?>">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Submission Datetime</label>
                <input type="datetime-local" name="submission_datetime" class="form-control input-sm">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Submission Type</label>
                <select name="submission_type" class="form-control input-sm">
                  <option value="Online">Online</option>
                  <option value="Offline" selected>Offline</option>
                </select>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label>Priority</label>
                <select name="priority" class="form-control input-sm">
                  <option value="Low">Low</option>
                  <option value="Medium" selected>Medium</option>
                  <option value="High">High</option>
                  <option value="Critical">Critical</option>
                </select>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control input-sm">
                  <option value="Draft">Draft</option>
                  <option value="In Progress" selected>In Progress</option>
                  <option value="Completed">Completed</option>
                  <option value="Submitted">Submitted</option>
                  <option value="Won">Won</option>
                  <option value="Lost">Lost</option>
                  <option value="Cancelled">Cancelled</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Joint Venture (JV)?</label>
                <select name="is_jv" class="form-control input-sm">
                  <option value="0">No (Single)</option>
                  <option value="1">Yes (Joint Venture)</option>
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>JV Company Name</label>
                <input type="text" name="jv_company" class="form-control input-sm" placeholder="JV Partner Name">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Contact Person</label>
                <input type="text" name="contact_person" class="form-control input-sm" placeholder="Contact Name">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Contact Phone</label>
                <input type="text" name="contact_phone" class="form-control input-sm" placeholder="Phone Number">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Notice File</label>
                <input type="file" name="file_name" class="form-control input-sm" placeholder="Notice File">
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Submission Address & Remarks</label>
            <textarea name="submission_address" class="form-control input-sm" rows="2" placeholder="Submission Address / Internal Remarks..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-save"></i> Insert Proposal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Proposal Modals -->
<?php if (!empty($proposals)): foreach ($proposals as $p): ?>
  <div class="modal fade" id="modalEditProposal<?php echo $p->id; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content compact-modal">
        <form action="<?php echo site_url('admin/doc_submission/save_proposal'); ?>" method="post">
          <input type="hidden" name="id" value="<?php echo $p->id; ?>">
          <div class="modal-header" style="background:#0177bc; color:#fff;">
            <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
            <h4 class="modal-header-title"><i class="fa fa-pencil"></i> Edit Proposal: <?php echo htmlspecialchars($p->proposal_no); ?></h4>
          </div>
          <div class="modal-body">

            <div class="row">
              <div class="col-md-8">
                <div class="form-group">
                  <label>Project / Tender Title <span class="text-danger">*</span></label>
                  <input type="text" name="project_title" class="form-control input-sm" required value="<?php echo htmlspecialchars($p->project_title); ?>">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Document Type <span class="text-danger">*</span></label>
                  <select name="document_type" class="form-control input-sm" required>
                    <?php
                      $types = array('RFP','EOI','Tender','e-GP','UI Design','UI/UX','Proposal','AMC','General');
                      foreach ($types as $t) {
                        $sel = ($p->document_type == $t) ? 'selected' : '';
                        echo "<option value='$t' $sel>$t</option>";
                      }
                    ?>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>Ministry</label>
                  <input type="text" name="ministry" class="form-control input-sm" value="<?php echo htmlspecialchars($p->ministry); ?>">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Division</label>
                  <input type="text" name="division" class="form-control input-sm" value="<?php echo htmlspecialchars($p->division); ?>">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Client Name <span class="text-danger">*</span></label>
                  <input type="text" name="client_name" class="form-control input-sm" required value="<?php echo htmlspecialchars($p->client_name); ?>">
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>Tender Ref No</label>
                  <input type="text" name="tender_ref_no" class="form-control input-sm" value="<?php echo htmlspecialchars($p->tender_ref_no); ?>">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Published Date</label>
                  <input type="date" name="published_date" class="form-control input-sm" value="<?php echo $p->published_date; ?>">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Submission Deadline</label>
                  <input type="datetime-local" name="submission_datetime" class="form-control input-sm" value="<?php echo $p->submission_datetime ? date('Y-m-d\TH:i', strtotime($p->submission_datetime)) : ''; ?>">
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>Submission Type</label>
                  <select name="submission_type" class="form-control input-sm">
                    <option <?= ($p->submission_type == 'Online') ? 'selected' : '' ?> value="Online">Online</option>
                    <option <?= ($p->submission_type == 'Offline') ? 'selected' : '' ?> value="Offline">Offline</option>
                  </select>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Priority</label>
                  <select name="priority" class="form-control input-sm">
                    <option value="Low" <?php echo ($p->priority == 'Low') ? 'selected' : ''; ?>>Low</option>
                    <option value="Medium" <?php echo ($p->priority == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                    <option value="High" <?php echo ($p->priority == 'High') ? 'selected' : ''; ?>>High</option>
                    <option value="Critical" <?php echo ($p->priority == 'Critical') ? 'selected' : ''; ?>>Critical</option>
                  </select>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Status</label>
                  <select name="status" class="form-control input-sm">
                    <option value="Draft" <?php echo ($p->status == 'Draft') ? 'selected' : ''; ?>>Draft</option>
                    <option value="In Progress" <?php echo ($p->status == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                    <option value="Completed" <?php echo ($p->status == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                    <option value="Submitted" <?php echo ($p->status == 'Submitted') ? 'selected' : ''; ?>>Submitted</option>
                    <option value="Won" <?php echo ($p->status == 'Won') ? 'selected' : ''; ?>>Won</option>
                    <option value="Lost" <?php echo ($p->status == 'Lost') ? 'selected' : ''; ?>>Lost</option>
                    <option value="Cancelled" <?php echo ($p->status == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>Tender Fee (BDT)</label>
                  <input type="number" step="0.01" name="tender_fee" class="form-control input-sm" value="<?php echo (float)$p->tender_fee; ?>">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Joint Venture (JV)?</label>
                  <select name="is_jv" class="form-control input-sm">
                    <option value="0" <?php echo (!$p->is_jv) ? 'selected' : ''; ?>>No (Single)</option>
                    <option value="1" <?php echo ($p->is_jv) ? 'selected' : ''; ?>>Yes (Joint Venture)</option>
                  </select>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>JV Company Name</label>
                  <input type="text" name="jv_company" class="form-control input-sm" value="<?php echo htmlspecialchars($p->jv_company); ?>">
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>Contact Person</label>
                  <input type="text" name="contact_person" class="form-control input-sm" value="<?php echo htmlspecialchars($p->contact_person); ?>">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Contact Phone</label>
                  <input type="text" name="contact_phone" class="form-control input-sm" value="<?php echo htmlspecialchars($p->contact_phone); ?>">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Work Progress %</label>
                  <input type="number" min="0" max="100" name="progress" class="form-control input-sm" value="<?php echo (float)$p->progress; ?>">
                </div>
              </div>
            </div>

            <div class="form-group">
              <label>Submission Address & Remarks</label>
              <textarea name="submission_address" class="form-control input-sm" rows="2"><?php echo htmlspecialchars($p->submission_address); ?></textarea>
            </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-warning btn-sm"><i class="fa fa-save"></i> Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; endif; ?>

