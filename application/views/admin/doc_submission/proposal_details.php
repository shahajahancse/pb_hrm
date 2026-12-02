<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap');
  
  .tender-details-wrapper { font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b; }
  
  /* Clean Light Hero Banner Theme */
  .hero-header-light {
    background: linear-gradient(135deg, #ffffff 0%, #f0f7ff 100%);
    color: #0f172a;
    border-radius: 0px;
    padding: 26px 32px;
    margin-bottom: 24px;
    box-shadow: 0 10px 30px rgba(1, 119, 188, 0.08);
    position: relative;
    border: 1px solid #bae6fd;
    border-top: 4px solid #0177bc;
  }

  /* Micro Summary Pills - Light Style */
  .stat-pill-light {
    background: #e0f2fe;
    border: 1px solid #bae6fd;
    border-radius: 10px;
    padding: 8px 14px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-right: 10px;
    margin-top: 12px;
  }
  .stat-pill-light .num { font-size: 15px; font-weight: 800; color: #0177bc; }
  .stat-pill-light .lbl { font-size: 11px; font-weight: 700; color: #0369a1; text-transform: uppercase; }

  /* Premium Content Box */
  .premium-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 0px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
    position: relative;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .premium-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #0177bc, #38bdf8);
    border-radius: 14px 14px 0 0;
  }
  .premium-box:hover { box-shadow: 0 8px 24px rgba(1, 119, 188, 0.06); }
  .premium-box h5 {
    font-weight: 800;
    font-size: 16px;
    color: #0177bc;
    margin-top: 0;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  /* Info Tile Grid */
  .premium-tile {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px 16px;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 14px;
  }
  .tile-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
  .icon-light-blue { background: #e0f2fe; color: #0177bc; }
  .icon-light-emerald { background: #d1fae5; color: #059669; }
  .icon-light-amber { background: #fef3c7; color: #d97706; }
  .icon-light-rose { background: #ffe4e6; color: #e11d48; }

  .tile-label { font-size: 10px; font-weight: 800; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px; margin-bottom: 2px; }
  .tile-val { font-size: 13.5px; font-weight: 700; color: #0f172a; line-height: 1.3; }

  /* Clean Light Table Styling */
  .table-light-theme th {
    background: #f1f5f9 !important;
    color: #0f172a !important;
    font-weight: 800 !important;
    font-size: 12px !important;
    border-bottom: 2px solid #cbd5e1 !important;
    padding: 12px 14px !important;
  }
  .table-light-theme td { padding: 12px 14px !important; vertical-align: middle !important; font-size: 12px; }

  .btn-light-primary {
    background: #0177bc;
    color: #fff !important;
    border: none;
    border-radius: 6px;
    font-weight: 700;
    padding: 5px 12px;
    transition: background 0.15s ease;
  }
  .btn-light-primary:hover { background: #0284c7; }
  .breadcrumbs-hr-top .breadcrumb { margin-bottom: 0px !important; padding-bottom: 4px !important; }
  .content { padding-top: 6px !important; }
</style>

<div class="container-fluid tender-details-wrapper <?php echo $get_animate; ?>" style="margin-top: 0px; padding-top: 0px;">

  <!-- Action Bar & Breadcrumbs -->
  <div class="row" style="margin-bottom: 16px;">
    <div class="col-md-12">
      <a href="<?php echo site_url('admin/doc_submission/proposal_tracking'); ?>" class="btn btn-default btn-sm" style="border-radius:8px; font-weight:700; background:#fff; border:1px solid #cbd5e1; color:#0177bc; padding:7px 14px;">
        <i class="fa fa-arrow-left" style="color:#0177bc;"></i> Back to Proposals List
      </a>
    </div>
  </div>

  <!-- Light Hero Header Banner -->
  <div class="hero-header-light">
    <div class="row">
      <div class="col-md-8">
        <div style="font-size:11px; font-weight:800; color:#0177bc; text-transform:uppercase; letter-spacing:1px; margin-bottom:6px;">
          <i class="fa fa-barcode"></i> PROPOSAL NO: <?php echo htmlspecialchars($proposal->proposal_no); ?>
        </div>
        <h2 style="margin:0 0 10px 0; font-weight:800; font-size:18px; color:#0f172a; line-height:1.3;">
          <?php echo htmlspecialchars($proposal->project_title); ?>
        </h2>
        <div style="font-size:13px; color:#475569; display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
          <span class="label" style="background:#e0f2fe; color:#0177bc; font-size:11px; padding:6px 12px; border-radius:6px; font-weight:800; border:1px solid #bae6fd;">
            <?php echo htmlspecialchars($proposal->document_type); ?>
          </span>
          <span><i class="fa fa-building" style="color:#0177bc;"></i> Client: <b><?php echo htmlspecialchars($proposal->client_name); ?></b></span>
          <?php if ($proposal->ministry): ?>
            <span><i class="fa fa-institution" style="color:#0177bc;"></i> Ministry: <b><?php echo htmlspecialchars($proposal->ministry); ?></b></span>
          <?php endif; ?>
        </div>

        <!-- Micro Summary Pills & Attachment Action Buttons -->
        <div style="margin-top:14px; display:flex; align-items:center; flex-wrap:wrap; gap:8px;">
          <div class="stat-pill-light">
            <span class="num"><?php echo count($assignments); ?></span>
            <span class="lbl">Team Assigned</span>
          </div>
          <div class="stat-pill-light">
            <span class="num"><?php echo count($documents); ?></span>
            <span class="lbl">Files Uploaded</span>
          </div>
          <div class="stat-pill-light">
            <span class="num"><?php echo count($comments); ?></span>
            <span class="lbl">Follow-up Logs</span>
          </div>

          <?php
            $main_file = !empty($proposal->file_name) ? $proposal->file_name : (!empty($documents) ? $documents[0]->file_name : '');
            $main_title = !empty($proposal->file_name) ? $proposal->file_name : (!empty($documents) ? ($documents[0]->original_name ?: $documents[0]->file_name) : '');
          ?>

          <?php if (!empty($main_file)): ?>
            <?php 
              $main_preview_url  = site_url('admin/doc_submission/preview_file?proposal_id=' . $proposal->id . (!empty($documents) && empty($proposal->file_name) ? '&doc_id=' . $documents[0]->id : ''));
              $main_download_url = site_url('admin/doc_submission/download_file?proposal_id=' . $proposal->id . (!empty($documents) && empty($proposal->file_name) ? '&doc_id=' . $documents[0]->id : ''));
            ?>
            <div style="margin-top:12px; margin-left:auto; display:inline-flex; align-items:center; gap:8px;">
              <button type="button" class="btn btn-info btn-sm" onclick="openAttachmentPreview('<?php echo $main_preview_url; ?>', '<?php echo htmlspecialchars($main_title); ?>');" style="border-radius:8px; font-weight:700; background:#0284c7; border:none; padding:7px 14px; box-shadow:0 2px 6px rgba(2,132,199,0.3);">
                <i class="fa fa-eye"></i> Preview
              </button>
              <a href="<?php echo $main_download_url; ?>" class="btn btn-success btn-sm" style="border-radius:8px; font-weight:700; background:#059669; border:none; padding:7px 14px; box-shadow:0 2px 6px rgba(5,150,105,0.3);">
                <i class="fa fa-download"></i> Download
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-md-4 text-right">
        <div style="margin-bottom:12px;">
          <?php
            $badge_style = 'background:#e0f2fe; color:#0284c7; border:1px solid #bae6fd;';
            if ($proposal->status == 'In Progress') $badge_style = 'background:#e0f2fe; color:#0284c7; border:1px solid #bae6fd;';
            else if ($proposal->status == 'Submitted' || $proposal->status == 'Won') $badge_style = 'background:#d1fae5; color:#047857; border:1px solid #a7f3d0;';
            else if ($proposal->status == 'Lost') $badge_style = 'background:#ffe4e6; color:#be123c; border:1px solid #fecdd3;';
            else if ($proposal->status == 'Cancelled') $badge_style = 'background:#fef3c7; color:#b45309; border:1px solid #fde68a;';
          ?>
          <span class="label" style="<?php echo $badge_style; ?> font-size:14px; font-weight:800; padding:8px 16px; border-radius:8px;">
            Status: <?php echo htmlspecialchars($proposal->status); ?>
          </span>
        </div>
        <div style="font-size:12px; color:#64748b; margin-top:14px;">
          SUBMISSION DEADLINE<br>
          <b style="font-size:15px; color:#e11d48; font-weight:800;">
            <?php echo $proposal->submission_datetime ? date('d M Y, h:i A', strtotime($proposal->submission_datetime)) : 'N/A'; ?>
          </b>
        </div>
      </div>
    </div>

    <!-- 2-Column Progress & Issues Row (6 Grid / 6 Grid) -->
    <div style="margin-top:20px;">
      <div class="row">
        <!-- Left 6-Grid: Work Progress Tracker -->
        <div class="col-md-6">
          <div style="background:#f8fafc; border:1px solid #cbd5e1; padding:14px 16px; border-radius:12px; height:100%; min-height:105px;">
            <div style="font-size:11px; font-weight:800; color:#0177bc; letter-spacing:0.5px; text-transform:uppercase;">WORK PROGRESS TRACKER</div>
            
            <div style="position:relative; height:24px; background:#e2e8f0; border-radius:8px; overflow:hidden; margin-top:8px;">
              <div style="position:absolute; top:0; left:0; bottom:0; width:<?php echo (float)$proposal->progress; ?>%; background:linear-gradient(90deg, #10b981 0%, #06b6d4 100%); border-radius:8px; transition:width 0.4s ease;"></div>
              <div style="position:absolute; top:0; left:0; right:0; bottom:0; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:12px; color:#0f172a; text-shadow:0 1px 1px rgba(255,255,255,0.8); pointer-events:none;">
                <?php echo (float)$proposal->progress; ?>% Completed
              </div>
            </div>

            <div style="font-size:11px; color:#64748b; margin-top:8px;">
              Completed: <b style="color:#059669;"><?php echo (float)$proposal->progress; ?>%</b> &nbsp;|&nbsp; Remaining Work: <b style="color:#e11d48;"><?php echo (float)$proposal->remaining_progress; ?>%</b>
            </div>
          </div>
        </div>

        <!-- Right 6-Grid: Proposal Issues (P. Issue) -->
        <div class="col-md-6">
          <div style="background:#f8fafc; border:1px solid #cbd5e1; padding:14px 16px; border-radius:12px; height:100%; min-height:105px;">
            <div style="font-size:11px; font-weight:800; color:#d97706; letter-spacing:0.5px; text-transform:uppercase; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:6px;">
              <span><i class="fa fa-exclamation-circle"></i> PROPOSAL ISSUES</span>
              <div style="font-size:10.5px; font-weight:700; text-transform:none;">
                <span style="color:#d97706; margin-right:10px;"><i class="fa fa-circle" style="color:#f59e0b;"></i> Pending</span>
                <span style="color:#059669;"><i class="fa fa-circle" style="color:#10b981;"></i> Solved</span>
              </div>
            </div>

            <div style="margin-top:10px; display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
              <?php if (!empty($issues)): ?>
                <?php foreach ($issues as $iss): ?>
                  <?php
                    $is_solved = ($iss->status === 'Solved');
                    $btn_class = $is_solved ? 'btn-success' : 'btn-warning';
                    $badge_label = (float)$iss->progress . '%';
                    $icon_class = $is_solved ? 'fa-check-circle' : 'fa-exclamation-triangle';
                  ?>
                  <button type="button" 
                          class="btn btn-sm <?php echo $btn_class; ?>" 
                          onclick="showIssueModal(<?php echo htmlspecialchars(json_encode($iss)); ?>);"
                          style="border-radius:8px; font-weight:800; padding:6px 14px; font-size:12px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                    <i class="fa <?php echo $icon_class; ?>"></i> <?php echo $badge_label; ?>
                  </button>
                <?php endforeach; ?>
              <?php else: ?>
                <div style="font-size:12px; color:#64748b; padding:8px 0;">
                  <i class="fa fa-check-circle" style="color:#059669;"></i> No blockages or issues reported.
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Actual Work Tracker Log & Milestones (Dynamic Widget) -->
    <?php
      // Dynamic Milestone Dates & Statuses calculation
      $published_str = $proposal->published_date ? date('Y-m-d', strtotime($proposal->published_date)) : date('Y-m-d', strtotime($proposal->created_at));

      $work_start_dt = NULL;
      if (!empty($proposal->work_start)) {
        $work_start_dt = $proposal->work_start;
      } else {
        $min_start = NULL;
        if (!empty($assignments)) {
          foreach ($assignments as $asg) {
            if (!empty($asg->start_datetime) && (empty($min_start) || $asg->start_datetime < $min_start)) {
              $min_start = $asg->start_datetime;
            }
          }
        }
        if ($min_start) {
          $work_start_dt = $min_start;
        } else if ((float)$proposal->progress > 0) {
          $work_start_dt = $proposal->created_at;
        }
      }

      $work_end_dt = NULL;
      if (!empty($proposal->work_end)) {
        $work_end_dt = $proposal->work_end;
      } else if ((float)$proposal->progress >= 100 || in_array($proposal->status, array('Completed', 'Submitted', 'Won'))) {
        $max_end = NULL;
        if (!empty($assignments)) {
          foreach ($assignments as $asg) {
            if (!empty($asg->end_datetime) && (empty($max_end) || $asg->end_datetime > $max_end)) {
              $max_end = $asg->end_datetime;
            }
          }
        }
        $work_end_dt = $max_end ?: ($proposal->updated_at ?: date('Y-m-d H:i:s'));
      }

      $submitted_dt = NULL;
      if (in_array($proposal->status, array('Submitted', 'Won', 'Lost'))) {
        $submitted_dt = $proposal->submission_datetime ?: ($proposal->updated_at ?: $proposal->created_at);
      }

      $noa_str = NULL;
      $wo_str  = NULL;
      if (!empty($proposal->noa_status)) {
        $noa_str = $proposal->noa_status;
      } else if ($proposal->status == 'Won') {
        $noa_str = $proposal->updated_at ? date('Y-m-d', strtotime($proposal->updated_at)) : 'Approved';
      } else if ($proposal->status == 'Lost') {
        $noa_str = 'Not Awarded';
      } else if ($proposal->status == 'Cancelled') {
        $noa_str = 'Cancelled';
      }

      if (!empty($proposal->work_order_status)) {
        $wo_str = $proposal->work_order_status;
      } else if ($proposal->status == 'Won') {
        $wo_str = $proposal->updated_at ? date('Y-m-d', strtotime($proposal->updated_at)) : 'Received';
      } else if ($proposal->status == 'Lost' || $proposal->status == 'Cancelled') {
        $wo_str = 'N/A';
      }

      // Total Time Taken calculation
      $sum_logged_mins = 0;
      if (!empty($assignments)) {
        foreach ($assignments as $asg) {
          $sum_logged_mins += (int)$asg->total_minutes;
        }
      }
      if ($sum_logged_mins <= 0 && !empty($proposal->total_minutes)) {
        $sum_logged_mins = (int)$proposal->total_minutes;
      }

      if ($work_start_dt && $work_end_dt) {
        $diff_sec = max(0, strtotime($work_end_dt) - strtotime($work_start_dt));
        $total_days = floor($diff_sec / 86400);
        $total_hours = floor(($diff_sec % 86400) / 3600);
        if ($total_days > 0) {
          $total_time_str = "{$total_days} Day" . ($total_days > 1 ? 's' : '') . ", {$total_hours} Hour" . ($total_hours != 1 ? 's' : '');
        } else {
          $total_time_str = "{$total_hours} Hour" . ($total_hours != 1 ? 's' : '');
        }
      } else if ($sum_logged_mins > 0) {
        $total_days = floor($sum_logged_mins / (24 * 60));
        $rem_mins = $sum_logged_mins % (24 * 60);
        $total_hours = floor($rem_mins / 60);
        $rem_m = $rem_mins % 60;
        if ($total_days > 0) {
          $total_time_str = "{$total_days} Day" . ($total_days > 1 ? 's' : '') . ", {$total_hours} Hour" . ($total_hours != 1 ? 's' : '');
        } else {
          $total_time_str = "{$total_hours} Hour" . ($total_hours != 1 ? 's' : '') . ($rem_m > 0 ? ", {$rem_m} Mins" : '');
        }
      } else {
        $total_time_str = "Pending Work Start";
      }
    ?>

    <style>
      .milestone-card-widget {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-top: 18px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
      }
      .milestone-widget-title {
        font-size: 15px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 24px;
      }
      .milestone-hz-container {
        position: relative;
        overflow-x: auto;
        padding: 6px 24px 10px 24px;
      }
      .milestone-hz-wrapper {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        position: relative;
        min-width: 780px;
        width: 100%;
        padding-left: 10px;
        padding-right: 10px;
      }
      .milestone-hz-line-bg {
        position: absolute;
        top: 10px;
        left: 20px;
        right: 20px;
        height: 3px;
        background: #e2e8f0;
        border-radius: 2px;
        z-index: 1;
      }
      .milestone-hz-step {
        flex: 1;
        position: relative;
        z-index: 2;
        padding-right: 12px;
      }
      .milestone-hz-step:last-child {
        padding-right: 0;
      }
      .milestone-hz-dot {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #cbd5e1;
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 2px #e2e8f0;
        margin-bottom: 12px;
        transition: all 0.2s ease;
      }
      .milestone-hz-step.is-active .milestone-hz-dot {
        background: #0284c7;
        box-shadow: 0 0 0 2px #38bdf8;
      }
      .milestone-hz-name {
        font-size: 13px;
        font-weight: 700;
        color: #94a3b8;
        line-height: 1.35;
      }
      .milestone-hz-step.is-active .milestone-hz-name {
        color: #0f172a;
      }
      .milestone-hz-date {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        margin-top: 4px;
        word-break: break-word;
      }
      .milestone-hz-date.is-awaiting {
        color: #d97706;
        font-weight: 700;
      }
      .milestone-widget-footer {
        border-top: 1px solid #e2e8f0;
        margin-top: 24px;
        padding-top: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
      }
      .milestone-footer-left {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
      }
      .milestone-footer-right {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
      }
    </style>

    <div class="milestone-card-widget">
      <div class="milestone-widget-title">Actual Work Tracker Log & Milestones</div>

      <div class="milestone-hz-container">
        <div class="milestone-hz-wrapper">
          <div class="milestone-hz-line-bg"></div>

          <!-- 1. Tender / RFP Published -->
          <div class="milestone-hz-step is-active">
            <div class="milestone-hz-dot"></div>
            <div class="milestone-hz-name">1. Tender / RFP Published</div>
            <div class="milestone-hz-date"><?php echo $published_str; ?></div>
          </div>

          <!-- 2. Work Started -->
          <div class="milestone-hz-step <?php echo ($work_start_dt && $work_start_dt != 'Awaiting...') ? 'is-active' : ''; ?>">
            <div class="milestone-hz-dot"></div>
            <div class="milestone-hz-name">2. Work Started</div>
            <div class="milestone-hz-date <?php echo (!$work_start_dt || $work_start_dt == 'Awaiting...') ? 'is-awaiting' : ''; ?>">
              <?php echo $work_start_dt ? date('Y-m-d H:i:s', strtotime($work_start_dt)) : 'Awaiting...'; ?>
            </div>
          </div>

          <!-- 3. Work Completed -->
          <div class="milestone-hz-step <?php echo ($work_end_dt && $work_end_dt != 'Awaiting...') ? 'is-active' : ''; ?>">
            <div class="milestone-hz-dot"></div>
            <div class="milestone-hz-name">3. Work Completed</div>
            <div class="milestone-hz-date <?php echo (!$work_end_dt || $work_end_dt == 'Awaiting...') ? 'is-awaiting' : ''; ?>">
              <?php echo $work_end_dt ? date('Y-m-d H:i:s', strtotime($work_end_dt)) : 'Awaiting...'; ?>
            </div>
          </div>

          <!-- 4. Proposal Submitted -->
          <div class="milestone-hz-step <?php echo ($submitted_dt && $submitted_dt != 'Awaiting...') ? 'is-active' : ''; ?>">
            <div class="milestone-hz-dot"></div>
            <div class="milestone-hz-name">4. Proposal Submitted</div>
            <div class="milestone-hz-date <?php echo (!$submitted_dt || $submitted_dt == 'Awaiting...') ? 'is-awaiting' : ''; ?>">
              <?php echo $submitted_dt ? date('Y-m-d H:i:s', strtotime($submitted_dt)) : 'Awaiting...'; ?>
            </div>
          </div>

          <!-- 5. Notice of Award (NOA) -->
          <div class="milestone-hz-step <?php echo ($noa_str && $noa_str != 'Awaiting...') ? 'is-active' : ''; ?>">
            <div class="milestone-hz-dot"></div>
            <div class="milestone-hz-name">Notice of Award (NOA)</div>
            <div class="milestone-hz-date <?php echo (!$noa_str || $noa_str == 'Awaiting...') ? 'is-awaiting' : ''; ?>">
              <?php echo $noa_str ? $noa_str : 'Awaiting...'; ?>
            </div>
          </div>

          <!-- 6. Work Order Received -->
          <div class="milestone-hz-step <?php echo ($wo_str && $wo_str != 'Awaiting...') ? 'is-active' : ''; ?>">
            <div class="milestone-hz-dot"></div>
            <div class="milestone-hz-name">Work Order Received</div>
            <div class="milestone-hz-date <?php echo (!$wo_str || $wo_str == 'Awaiting...') ? 'is-awaiting' : ''; ?>">
              <?php echo $wo_str ? $wo_str : 'Awaiting...'; ?>
            </div>
          </div>

        </div>
      </div>

      <div class="milestone-widget-footer">
        <div class="milestone-footer-left">
          <i class="fa fa-hourglass-half" style="font-size:16px; color:#475569;"></i>
          <span>Total Time Taken</span>
        </div>
        <div class="milestone-footer-right">
          <?php echo $total_time_str; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- 2 Columns Specification Grid -->
  <div class="row">
    <div class="col-md-6">
      <div class="premium-box">
        <h5><i class="fa fa-file-text-o" style="color:#0177bc;"></i> Contract Specifications</h5>

        <div class="premium-tile">
          <div class="tile-icon icon-light-blue"><i class="fa fa-tag"></i></div>
          <div>
            <div class="tile-label">Tender Reference Number</div>
            <div class="tile-val"><?php echo htmlspecialchars($proposal->tender_ref_no ?: 'Not Specified'); ?></div>
          </div>
        </div>

        <div class="premium-tile">
          <div class="tile-icon icon-light-emerald"><i class="fa fa-money"></i></div>
          <div>
            <div class="tile-label">Tender Document Fee</div>
            <div class="tile-val" style="color:#059669;">৳ <?php echo number_format($proposal->tender_fee, 2); ?> BDT</div>
          </div>
        </div>

        <div class="premium-tile">
          <div class="tile-icon icon-light-blue"><i class="fa fa-institution"></i></div>
          <div>
            <div class="tile-label">Ministry & Division</div>
            <div class="tile-val">
              <?php echo htmlspecialchars($proposal->ministry ?: '—'); ?> 
              <?php echo $proposal->division ? ' (' . htmlspecialchars($proposal->division) . ')' : ''; ?>
            </div>
          </div>
        </div>

        <div class="premium-tile">
          <div class="tile-icon icon-light-amber"><i class="fa fa-handshake-o"></i></div>
          <div>
            <div class="tile-label">Joint Venture (JV) Deal</div>
            <div class="tile-val">
              <?php if ($proposal->is_jv): ?>
                <span class="label" style="background:#d1fae5; color:#047857; font-size:11px; font-weight:800;"><i class="fa fa-check"></i> Yes (<?php echo htmlspecialchars($proposal->jv_company); ?>)</span>
              <?php else: ?>
                <span class="text-muted">No (Single Entity Submission)</span>
              <?php endif; ?>
            </div>
          </div>
        </div>

      </div>
    </div>

    <div class="col-md-6">
      <div class="premium-box">
        <h5><i class="fa fa-calendar" style="color:#0177bc;"></i> Timeline, Priority & Contact Details</h5>

        <div class="premium-tile">
          <div class="tile-icon icon-light-blue"><i class="fa fa-calendar-check-o"></i></div>
          <div>
            <div class="tile-label">Published Date</div>
            <div class="tile-val"><?php echo $proposal->published_date ? date('d M Y', strtotime($proposal->published_date)) : '—'; ?></div>
          </div>
        </div>

        <div class="premium-tile">
          <div class="tile-icon icon-light-rose"><i class="fa fa-phone"></i></div>
          <div>
            <div class="tile-label">Contact Person & Phone</div>
            <div class="tile-val">
              <?php echo htmlspecialchars($proposal->contact_person ?: '—'); ?> 
              <?php echo $proposal->contact_phone ? ' (' . htmlspecialchars($proposal->contact_phone) . ')' : ''; ?>
            </div>
          </div>
        </div>

        <div class="premium-tile">
          <div class="tile-icon icon-light-amber"><i class="fa fa-flag"></i></div>
          <div>
            <div class="tile-label">Priority Level</div>
            <div class="tile-val">
              <?php
                $p_badge = 'background:#f1f5f9; color:#475569;';
                if ($proposal->priority == 'High' || $proposal->priority == 'Critical') $p_badge = 'background:#ffe4e6; color:#be123c;';
                else if ($proposal->priority == 'Medium') $p_badge = 'background:#fef3c7; color:#b45309;';
              ?>
              <span class="label" style="<?php echo $p_badge; ?> font-size:11px; font-weight:800;"><?php echo htmlspecialchars($proposal->priority); ?> Priority</span>
            </div>
          </div>
        </div>

        <div class="premium-tile">
          <div class="tile-icon icon-light-blue"><i class="fa fa-map-marker"></i></div>
          <div>
            <div class="tile-label">Submission Address & Venue</div>
            <div class="tile-val"><?php echo nl2br(htmlspecialchars($proposal->submission_address ?: 'No specific address specified.')); ?></div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Assigned Team & Resource Allocation -->
  <div class="premium-box">
    <h5><i class="fa fa-users" style="color:#0177bc;"></i> Assigned Team & Resource Allocation</h5>
    <div class="table-responsive">
      <table class="table table-hover table-light-theme" style="margin-bottom:0;">
        <thead>
          <tr>
            <th>Assigned Member</th>
            <th>Project Role</th>
            <th>Assigned Date</th>
            <th>Work Start Time</th>
            <th>Work End Time</th>
            <th>Total Work Spent</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($assignments)): foreach ($assignments as $a): ?>
            <tr>
              <td><b><?php echo htmlspecialchars($a->first_name . ' ' . $a->last_name); ?></b></td>
              <td><span class="label" style="background:#e0f2fe; color:#0369a1; font-weight:700; font-size:10.5px;"><?php echo htmlspecialchars($a->role ?: 'Member'); ?></span></td>
              <td><?php echo date('d M Y', strtotime($a->assigned_date)); ?></td>
              <td><?php echo $a->start_datetime ? date('d M Y, h:i A', strtotime($a->start_datetime)) : '—'; ?></td>
              <td><?php echo $a->end_datetime ? date('d M Y, h:i A', strtotime($a->end_datetime)) : '—'; ?></td>
              <td>
                <?php 
                  $t_mins = (int)$a->total_minutes;
                  $t_hrs  = floor($t_mins / 60);
                  $t_m    = $t_mins % 60;
                  $t_fmt  = ($t_hrs > 0 ? "{$t_hrs}h {$t_m}m" : "{$t_m}m") . " ({$t_mins} mins)";
                ?>
                <b style="color:#059669;"><?php echo $t_fmt; ?></b>
              </td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="6" class="text-center text-muted" style="padding:20px;">No team members assigned to this tender yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Uploaded Tender Documents Repository -->
  <div class="premium-box">
    <h5><i class="fa fa-folder-open" style="color:#0177bc;"></i> Uploaded Tender Documents & Notice Files</h5>
    <div class="table-responsive">
      <table class="table table-hover table-light-theme" style="margin-bottom:0;">
        <thead>
          <tr>
            <th>Document Type</th>
            <th>File Name</th>
            <th>File Size</th>
            <th>Uploaded By</th>
            <th>Uploaded Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($documents)): foreach ($documents as $doc): ?>
            <?php 
              $doc_preview_url  = site_url('admin/doc_submission/preview_file?doc_id=' . $doc->id);
              $doc_download_url = site_url('admin/doc_submission/download_file?doc_id=' . $doc->id);
              $doc_title        = $doc->original_name ?: $doc->file_name;
            ?>
            <tr>
              <td><span class="label" style="background:#e0f2fe; color:#0369a1; font-weight:700; font-size:10.5px;"><?php echo htmlspecialchars($doc->document_type); ?></span></td>
              <td><b><?php echo htmlspecialchars($doc_title); ?></b></td>
              <td><?php echo number_format($doc->file_size / 1024, 2); ?> KB</td>
              <td><?php echo htmlspecialchars($doc->first_name . ' ' . $doc->last_name); ?></td>
              <td><?php echo date('d M Y, h:i A', strtotime($doc->uploaded_at)); ?></td>
              <td>
                <button type="button" class="btn btn-xs btn-info" onclick="openAttachmentPreview('<?php echo $doc_preview_url; ?>', '<?php echo htmlspecialchars($doc_title); ?>');" style="border-radius:4px; font-weight:700; background:#0284c7; border:none; margin-right:4px;">
                  <i class="fa fa-eye"></i> Preview
                </button>
                <a href="<?php echo $doc_download_url; ?>" class="btn btn-xs btn-success" style="border-radius:4px; font-weight:700; background:#059669; border:none;">
                  <i class="fa fa-download"></i> Download
                </a>
              </td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="6" class="text-center text-muted" style="padding:20px;">No document files uploaded for this tender.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Communication & Follow-up Timeline Feed -->
  <div class="premium-box">
    <h5><i class="fa fa-comments" style="color:#0177bc;"></i> Communication & Follow-up Timeline Feed</h5>
    <div class="table-responsive">
      <table class="table table-hover table-light-theme" style="margin-bottom:0;">
        <thead>
          <tr>
            <th>Date & Time</th>
            <th>Log Type</th>
            <th>Logged By</th>
            <th>Follow-up Remarks / Comments</th>
            <th>Next Follow-up Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($comments)): foreach ($comments as $c): ?>
            <tr>
              <td><?php echo date('d M Y, h:i A', strtotime($c->created_at)); ?></td>
              <td><span class="label" style="background:#e0f2fe; color:#0369a1; font-weight:700; font-size:10.5px;"><?php echo htmlspecialchars($c->comment_type); ?></span></td>
              <td><b><?php echo htmlspecialchars($c->first_name . ' ' . $c->last_name); ?></b></td>
              <td><?php echo nl2br(htmlspecialchars($c->comments)); ?></td>
              <td>
                <?php if ($c->next_followup_date): ?>
                  <b style="color:#059669;"><?php echo date('d M Y', strtotime($c->next_followup_date)); ?></b>
                <?php else: ?>
                  <span class="text-muted">—</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="5" class="text-center text-muted" style="padding:20px;">No follow-up notes logged for this tender.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- System Audit History -->
  <div class="premium-box">
    <h5><i class="fa fa-history" style="color:#0177bc;"></i> System Audit History for this Tender</h5>
    <ul class="list-group" style="margin-bottom:0; font-size:12px;">
      <?php if (!empty($logs)): foreach ($logs as $log): ?>
        <li class="list-group-item" style="border-left:4px solid #0177bc; margin-bottom:8px; border-radius:6px; background:#f8fafc;">
          <small class="text-muted pull-right"><?php echo date('d M Y, h:i A', strtotime($log->created_at)); ?></small>
          <b><?php echo htmlspecialchars($log->first_name . ' ' . $log->last_name); ?></b> 
          <span class="label" style="background:#e0f2fe; color:#0369a1; font-weight:700;"><?php echo htmlspecialchars($log->action); ?></span>
          <br><small class="text-muted" style="margin-top:2px; display:inline-block;"><?php echo htmlspecialchars($log->new_value); ?></small>
        </li>
      <?php endforeach; else: ?>
        <li class="list-group-item text-center text-muted" style="padding:20px;">No audit logs recorded for this tender.</li>
      <?php endif; ?>
    </ul>
  </div>

</div>

<!-- Attachment Preview Modal (Single Screen Page - No Scroll) -->
<div class="modal fade" id="modalAttachmentPreview" tabindex="-1" role="dialog" aria-labelledby="modalAttachmentPreviewLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" style="width: 85%; max-width: 950px; margin: 2vh auto;">
    <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.3); display: flex; flex-direction: column; max-height: 94vh;">
      
      <!-- Fixed Header (~45px) -->
      <div class="modal-header" style="background: linear-gradient(135deg, #0177bc 0%, #0284c7 100%); color: #ffffff; padding: 10px 20px; display: flex; align-items: center; justify-content: space-between; flex-shrink: 0;">
        <h4 class="modal-title" id="modalAttachmentPreviewLabel" style="font-weight: 800; font-size: 14px; margin: 0; color: #ffffff;">
          <i class="fa fa-file-text-o" style="margin-right: 6px;"></i> Attachment Preview — <span id="previewFileTitle" style="font-weight: 600; opacity: 0.95;"></span>
        </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.9; font-size: 22px; font-weight: 300; background: none; border: none; outline: none; margin-top: -2px;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Single Page Viewport Body (No Scroll) -->
      <div class="modal-body" style="padding: 0; background: #f1f5f9; overflow: hidden; flex: 1; display: flex; align-items: center; justify-content: center; min-height: 250px; max-height: calc(94vh - 90px);">
        <div id="previewContentArea" style="width: 100%; height: 100%; text-align: center; display: flex; align-items: center; justify-content: center; overflow: hidden;">
          <!-- Dynamic Content -->
        </div>
      </div>

      <!-- Fixed Footer (~45px) -->
      <div class="modal-footer" style="padding: 8px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; flex-shrink: 0;">
        <span style="font-size: 11.5px; color: #64748b; font-weight: 600;" id="previewFileInfo"></span>
        <div>
          <a id="previewDirectDownloadLink" href="#" class="btn btn-success btn-sm" download style="border-radius: 6px; font-weight: 700; background: #059669; border: none; padding: 5px 14px; font-size: 12px;">
            <i class="fa fa-download"></i> Download
          </a>
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal" style="border-radius: 6px; font-weight: 600; margin-left: 6px; font-size: 12px;">Close</button>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Proposal Issue Details & Status Modal -->
<div class="modal fade" id="modalViewIssue" tabindex="-1" role="dialog" aria-labelledby="modalViewIssueLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="margin-top: 10vh;">
    <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.25);">
      <div class="modal-header" id="modalViewIssueHeader" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%); color: #ffffff; padding: 14px 20px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff; opacity:0.9; margin-top:-2px;"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="modalViewIssueLabel" style="font-weight: 800; font-size: 15px; margin: 0; color: #ffffff;">
          <i class="fa fa-exclamation-triangle"></i> Proposal Issue Details — <span id="issueProgressBadge"></span>
        </h4>
      </div>
      <form action="<?php echo site_url('admin/doc_submission/update_issue_status'); ?>" method="post" id="formUpdateIssueStatus">
        <input type="hidden" name="issue_id" id="issueModalId" value="">
        <div class="modal-body" style="padding: 20px; font-size: 13px;">
          
          <div style="margin-bottom: 12px; color: #64748b;">
            Reported Date: <b id="issueDateText" style="color: #0f172a;"></b>
          </div>

          <!-- Issue Description Box -->
          <div class="form-group" style="background: #fff8f0; border: 1px solid #fde68a; border-radius: 8px; padding: 14px; margin-bottom: 16px;">
            <label style="font-weight: 800; color: #b45309; font-size: 11.5px; text-transform: uppercase;">Issue / Blockage Description</label>
            <div id="issueTextContent" style="color: #1e293b; font-weight: 600; font-size: 13.5px; white-space: pre-wrap; line-height: 1.5; margin-top: 4px;"></div>
          </div>

          <!-- Solved Display Box (Shown when status is Solved) -->
          <div id="issueSolvedDisplayBox" style="display:none; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 14px; margin-bottom: 12px;">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
              <span class="label label-success" style="font-size:12px; padding:5px 10px; font-weight:800; background:#059669;">
                <i class="fa fa-check-circle"></i> Status: Solved
              </span>
              <small style="color:#059669; font-weight:600;" id="issueSolvedDateText"></small>
            </div>
            <label style="font-weight: 800; color: #047857; font-size: 11.5px; text-transform: uppercase;">Resolution / Solution Comment</label>
            <div id="issueSolvedCommentText" style="color: #065f46; font-weight: 600; font-size: 13px; white-space: pre-wrap; line-height: 1.5; margin-top: 4px;"></div>
          </div>

          <!-- Pending Form Inputs (Shown when status is Pending) -->
          <div id="issuePendingFormGroup">
            <div class="form-group">
              <label style="font-weight: 800; color: #334155;">Issue Status</label>
              <select name="status" id="issueStatusSelect" class="form-control input-sm" style="font-weight: 700;">
                <option value="Pending">Pending</option>
                <option value="Solved">Solved</option>
              </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
              <label style="font-weight: 800; color: #334155;">Resolution / Solution Comment</label>
              <textarea name="solution_comment" id="issueSolutionCommentInput" class="form-control input-sm" rows="3" placeholder="Enter comment or notes on how the issue was resolved..."></textarea>
            </div>
          </div>

        </div>
        <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 12px 20px;">
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal" style="border-radius:6px;">Close</button>
          <button type="submit" id="btnSaveIssueStatus" class="btn btn-warning btn-sm" style="font-weight: 700; background: #d97706; color: #fff; border: none; border-radius:6px; padding: 6px 16px;">
            <i class="fa fa-save"></i> Save Issue Status
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function openAttachmentPreview(fileUrl, fileName) {
    var downloadUrl = fileUrl.replace('preview_file', 'download_file');
    $('#previewFileTitle').text(fileName || 'Document Preview');
    $('#previewDirectDownloadLink').attr('href', downloadUrl);
    
    var ext = (fileName ? fileName.split('.').pop() : fileUrl.split('.').pop()).toLowerCase();
    $('#previewFileInfo').text('File type: .' + ext.toUpperCase());
    
    var contentHtml = '';
    if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'].indexOf(ext) !== -1) {
        contentHtml = '<div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; padding:10px; overflow:hidden;">' +
                      '<img src="' + fileUrl + '" style="max-width:100%; max-height:calc(94vh - 105px); object-fit:contain; border-radius:8px; box-shadow:0 4px 20px rgba(0,0,0,0.15);" />' +
                      '</div>';
    } else if (ext === 'pdf' || fileUrl.indexOf('preview_file') !== -1) {
        contentHtml = '<iframe src="' + fileUrl + '#toolbar=1&navpanes=0" style="width:100%; height:calc(94vh - 90px); border:none;"></iframe>';
    } else {
        contentHtml = '<div style="padding: 35px 20px; text-align: center; color: #475569;">' +
                      '<i class="fa fa-file-archive-o fa-4x" style="color: #0177bc; margin-bottom: 15px;"></i>' +
                      '<h4 style="font-weight:700; color:#1e293b; margin-bottom:6px;">Inline Preview Not Available for <b>.' + ext.toUpperCase() + '</b></h4>' +
                      '<p style="font-size:12.5px; color:#64748b; margin-bottom:16px;">This file format cannot be rendered directly inside the browser viewer.</p>' +
                      '<a href="' + downloadUrl + '" class="btn btn-success btn-sm" style="border-radius:8px; font-weight:700; padding:8px 18px; background:#059669; border:none;"><i class="fa fa-download"></i> Direct Download File</a>' +
                      '</div>';
    }
    
    $('#previewContentArea').html(contentHtml);
    $('#modalAttachmentPreview').modal('show');
}

function showIssueModal(issueData) {
    if (!issueData) return;
    $('#issueModalId').val(issueData.id);
    $('#issueProgressBadge').text(issueData.progress + '% Progress Milestone');
    $('#issueDateText').text(issueData.created_at ? issueData.created_at : 'N/A');
    $('#issueTextContent').text(issueData.issue_details);
    
    if (issueData.status === 'Solved') {
        // Solved State: hide dropdown & save button, display Solved badge and comment
        $('#issuePendingFormGroup').hide();
        $('#btnSaveIssueStatus').hide();
        $('#issueSolvedDisplayBox').show();
        $('#modalViewIssueHeader').css('background', 'linear-gradient(135deg, #059669 0%, #10b981 100%)');
        $('#issueSolvedDateText').text(issueData.updated_at ? 'Resolved: ' + issueData.updated_at : '');
        $('#issueSolvedCommentText').text(issueData.solution_comment ? issueData.solution_comment : 'Marked as Solved (No resolution comment provided).');
    } else {
        // Pending State: show dropdown & comment input box, show save button
        $('#issueSolvedDisplayBox').hide();
        $('#issuePendingFormGroup').show();
        $('#btnSaveIssueStatus').show();
        $('#modalViewIssueHeader').css('background', 'linear-gradient(135deg, #d97706 0%, #f59e0b 100%)');
        $('#issueStatusSelect').val('Pending');
        $('#issueSolutionCommentInput').val(issueData.solution_comment ? issueData.solution_comment : '');
    }
    
    $('#modalViewIssue').modal('show');
}
</script>
