<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<style>
  /* Ultra-Premium Executive KPI Card Styling */
  .stat-card-pro {
    position: relative;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 18px 12px 18px;
    margin-bottom: 18px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04), 0 1px 3px rgba(15, 23, 42, 0.02);
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
  }
  .stat-card-pro::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3.5px;
    transition: height 0.2s ease;
  }
  .stat-card-pro:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px -4px rgba(15, 23, 42, 0.12), 0 4px 10px -2px rgba(15, 23, 42, 0.06);
    border-color: #cbd5e1;
  }
  .stat-card-pro:hover::before {
    height: 4.5px;
  }
  .stat-card-pro .card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
  }
  .stat-card-pro .stat-label {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    margin-bottom: 4px;
  }
  .stat-card-pro .stat-number {
    font-size: 28px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.15;
    letter-spacing: -0.5px;
  }
  .stat-card-pro .stat-icon-wrapper {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
    flex-shrink: 0;
    transition: transform 0.25s ease;
  }
  .stat-card-pro:hover .stat-icon-wrapper {
    transform: scale(1.1) rotate(2deg);
  }
  .stat-card-pro .card-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 12px;
    padding-top: 9px;
    border-top: 1px solid #f1f5f9;
  }
  .stat-card-pro .stat-chip {
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .stat-card-pro .card-arrow {
    font-size: 11px;
    font-weight: 600;
    color: #94a3b8;
    opacity: 0.7;
    transition: all 0.2s ease;
  }
  .stat-card-pro:hover .card-arrow {
    transform: translateX(3px);
    opacity: 1;
    color: #0f172a;
  }

  /* Distinct Color Themes (Top Hairline, Icon Capsule, and Pill Badge) */
  .card-total::before { background: linear-gradient(90deg, #0284c7, #38bdf8); }
  .card-total .stat-icon-wrapper { background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; }
  .card-total .stat-chip { background: #f0f9ff; color: #0369a1; border: 1px solid #e0f2fe; }

  .card-online::before { background: linear-gradient(90deg, #0d9488, #2dd4bf); }
  .card-online .stat-icon-wrapper { background: #ccfbf1; color: #0d9488; border: 1px solid #99f6e4; }
  .card-online .stat-chip { background: #f0fdfa; color: #0f766e; border: 1px solid #ccfbf1; }

  .card-offline::before { background: linear-gradient(90deg, #7c3aed, #a78bfa); }
  .card-offline .stat-icon-wrapper { background: #ede9fe; color: #7c3aed; border: 1px solid #ddd6fe; }
  .card-offline .stat-chip { background: #f5f3ff; color: #6d28d9; border: 1px solid #ede9fe; }

  .card-active::before { background: linear-gradient(90deg, #00acc1, #4dd0e1); }
  .card-active .stat-icon-wrapper { background: #e0f7fa; color: #00838f; border: 1px solid #b2ebf2; }
  .card-active .stat-chip { background: #f0fdfa; color: #00838f; border: 1px solid #e0f7fa; }

  .card-submitted::before { background: linear-gradient(90deg, #2563eb, #60a5fa); }
  .card-submitted .stat-icon-wrapper { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
  .card-submitted .stat-chip { background: #eff6ff; color: #1e40af; border: 1px solid #dbeafe; }

  .card-won::before { background: linear-gradient(90deg, #10b981, #34d399); }
  .card-won .stat-icon-wrapper { background: #d1fae5; color: #059669; border: 1px solid #a7f3d0; }
  .card-won .stat-chip { background: #ecfdf5; color: #047857; border: 1px solid #d1fae5; }

  .card-draft::before { background: linear-gradient(90deg, #64748b, #94a3b8); }
  .card-draft .stat-icon-wrapper { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
  .card-draft .stat-chip { background: #f8fafc; color: #334155; border: 1px solid #e2e8f0; }

  .card-lost::before { background: linear-gradient(90deg, #f43f5e, #fb7185); }
  .card-lost .stat-icon-wrapper { background: #ffe4e6; color: #e11d48; border: 1px solid #fecdd3; }
  .card-lost .stat-chip { background: #fff1f2; color: #be123c; border: 1px solid #ffe4e6; }

  .card-cancelled::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
  .card-cancelled .stat-icon-wrapper { background: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
  .card-cancelled .stat-chip { background: #fffbeb; color: #b45309; border: 1px solid #fef3c7; }
  .widget-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px; margin-bottom: 20px; }
  .widget-box h5 { font-weight: 700; font-size: 14px; color: #2b3674; margin-top: 0; margin-bottom: 16px; border-bottom: 2px solid #edf2f7; padding-bottom: 8px; }
  .clickable-row { cursor: pointer; }
  .clickable-row:hover { background-color: #eef6fc !important; }

  /* Progress Bar Centering & Clarity */
  .progress { position: relative; background-color: #cbd5e1; border-radius: 4px; overflow: hidden; margin-bottom: 0; }
  .progress-bar { display: flex !important; align-items: center !important; justify-content: center !important; font-weight: 800 !important; font-size: 11px !important; color: #ffffff !important; text-shadow: 0 1px 2px rgba(0,0,0,0.6) !important; text-align: center !important; line-height: 1 !important; }

  /* Compact Viewport Modal Styling (Fits strictly within screen) */
  .modal-dialog { margin: 20px auto !important; }
  .compact-modal { max-height: 92vh; display: flex; flex-direction: column; border-radius: 8px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.25); }
  .compact-modal .modal-header { padding: 8px 16px !important; flex-shrink: 0; }
  .compact-modal .modal-body { padding: 12px 16px !important; overflow-y: auto; max-height: calc(92vh - 90px); }
  .compact-modal .modal-footer { padding: 6px 16px !important; flex-shrink: 0; }
  .detail-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 4px 8px; margin-bottom: 5px; }
  .detail-label { font-size: 9px; font-weight: 700; text-transform: uppercase; color: #64748b; letter-spacing: 0.4px; margin-bottom: 1px; }
  .detail-value { font-size: 12px; font-weight: 700; color: #1e293b; line-height: 1.25; }

  /* Reduce gap between breadcrumbs and dashboard title (isolated to this page only) */
  .breadcrumbs-hr-top .breadcrumb { margin-bottom: 0px !important; padding-bottom: 4px !important; }
  .content { padding-top: 6px !important; }
</style>

<div class="container-fluid <?php echo $get_animate; ?>" style="margin-top: 0px; padding-top: 0px;">

  <?php if ($this->session->flashdata('result')): ?>
    <div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?php echo $this->session->flashdata('result'); ?></div>
  <?php endif; ?>

  <!-- Title & Action Bar -->
  <div class="row" style="margin-bottom: 15px;">
    <div class="col-md-4 col-sm-12" style="margin-bottom: 8px;" >
      <h3 style="margin:0; font-weight:700; color:#1b2559; display:inline-block; vertical-align:middle;">
        Tender Tracker Dashboard
      </h3>
      <div style="display:inline-block; margin-left:8px; vertical-align:middle;">
        <small style="font-size:11px; font-weight:700; color:#64748b; background:#f1f5f9; padding:4px 9px; border-radius:12px; border:1px solid #e2e8f0; display:inline-block;">
          <i class="fa fa-calendar text-primary"></i> <span id="badge_date_text"><?php echo date('d M Y', strtotime($start_date)); ?> &mdash; <?php echo date('d M Y', strtotime($end_date)); ?></span>
        </small>
      </div>
    </div>

    <!-- Search Filters (S.D, E.D, Sub Type, Type) -->
    <div class="col-md-8 col-sm-12 text-right">
      <div style="display:inline-flex; align-items:center; gap:8px; flex-wrap:wrap; justify-content:flex-end;">
        <!-- S.D (Start Date / From Date) -->
        <div style="display:flex; align-items:center; background:#fff; border:1px solid #cbd5e1; border-radius:6px; padding:2px 8px; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
          <span style="font-size:11px; font-weight:700; color:#475569; margin-right:5px; white-space:nowrap;"><i class="fa fa-calendar" style="color:#0177bc;"></i> S.D:</span>
          <input type="date" id="filter_from_date" name="from_date" value="<?php echo htmlspecialchars($start_date); ?>" class="form-control input-sm" style="height:26px; padding:2px 4px; font-size:12px; border:none; box-shadow:none; font-weight:600; width:128px; background:transparent;">
        </div>

        <!-- E.D (End Date / To Date) -->
        <div style="display:flex; align-items:center; background:#fff; border:1px solid #cbd5e1; border-radius:6px; padding:2px 8px; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
          <span style="font-size:11px; font-weight:700; color:#475569; margin-right:5px; white-space:nowrap;"><i class="fa fa-calendar" style="color:#0177bc;"></i> E.D:</span>
          <input type="date" id="filter_to_date" name="to_date" value="<?php echo htmlspecialchars($end_date); ?>" class="form-control input-sm" style="height:26px; padding:2px 4px; font-size:12px; border:none; box-shadow:none; font-weight:600; width:128px; background:transparent;">
        </div>



        <!-- Type (Document Type) -->
        <div style="display:flex; align-items:center; background:#fff; border:1px solid #cbd5e1; border-radius:6px; padding:2px 8px; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
          <select id="filter_doc_type" name="doc_type" class="form-control input-sm" style="height:26px; padding:2px 4px; font-size:12px; border:none; box-shadow:none; font-weight:600; width:135px; background:transparent; cursor:pointer;">
            <option value="" <?php echo empty($document_type) ? 'selected' : ''; ?>> Document Types </option>
            <option value="RFP" <?php echo ($document_type === 'RFP') ? 'selected' : ''; ?>>RFP</option>
            <option value="EOI" <?php echo ($document_type === 'EOI') ? 'selected' : ''; ?>>EOI</option>
            <option value="RFQ" <?php echo ($document_type === 'RFQ') ? 'selected' : ''; ?>>RFQ</option>
            <option value="Tender" <?php echo ($document_type === 'Tender') ? 'selected' : ''; ?>>Tender</option>
            <option value="e-GP" <?php echo ($document_type === 'e-GP') ? 'selected' : ''; ?>>e-GP</option>
            <option value="UI Design" <?php echo ($document_type === 'UI Design') ? 'selected' : ''; ?>>UI Design</option>
            <option value="UI/UX" <?php echo ($document_type === 'UI/UX') ? 'selected' : ''; ?>>UI/UX</option>
            <option value="Proposal" <?php echo ($document_type === 'Proposal') ? 'selected' : ''; ?>>Proposal</option>
            <option value="AMC" <?php echo ($document_type === 'AMC') ? 'selected' : ''; ?>>AMC</option>
            <option value="General" <?php echo ($document_type === 'General') ? 'selected' : ''; ?>>General</option>
          </select>
        </div>

        <!-- Reset Button -->
        <button type="button" id="btn_reset_filter" class="btn btn-default btn-sm" title="Reset to default (Past 7 days to next 2 months)" style="height:28px; border-radius:6px; font-size:11px; font-weight:700; padding:4px 8px; color:#475569; border-color:#cbd5e1;">
          <i class="fa fa-refresh"></i> Reset
        </button>
      </div>
    </div>
  </div>

  <!-- Dynamic & Clickable KPI Summary Cards with Icons -->
  <!-- Top Row: Total Notice, Total Online, Total Offline (3 Boxes) -->
  <div class="row">
    <div class="col-md-4 col-sm-6 col-xs-12">
      <div class="stat-card stat-card-pro card-total" data-toggle="modal" data-target="#modalKpiTotal">
        <div class="card-top">
          <div>
            <div class="stat-label">Total Notice</div>
            <div class="stat-number" id="count_total"><?php echo isset($counts['total']) ? $counts['total'] : 0; ?></div>
          </div>
          <div class="stat-icon-wrapper">
            <i class="fa fa-folder-open"></i>
          </div>
        </div>
        <div class="card-bottom">
          <span class="stat-chip"><i class="fa fa-database"></i> All Notices</span>
          <span class="card-arrow">View details <i class="fa fa-arrow-right"></i></span>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-sm-6 col-xs-12">
      <div class="stat-card stat-card-pro card-online" data-toggle="modal" data-target="#modalKpiOnline">
        <div class="card-top">
          <div>
            <div class="stat-label">Total Online</div>
            <div class="stat-number" id="count_online"><?php echo isset($counts['online']) ? $counts['online'] : 0; ?></div>
          </div>
          <div class="stat-icon-wrapper">
            <i class="fa fa-globe"></i>
          </div>
        </div>
        <div class="card-bottom">
          <span class="stat-chip"><i class="fa fa-wifi"></i> E-Submissions</span>
          <span class="card-arrow">View details <i class="fa fa-arrow-right"></i></span>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-sm-6 col-xs-12">
      <div class="stat-card stat-card-pro card-offline" data-toggle="modal" data-target="#modalKpiOffline">
        <div class="card-top">
          <div>
            <div class="stat-label">Total Offline</div>
            <div class="stat-number" id="count_offline"><?php echo isset($counts['offline']) ? $counts['offline'] : 0; ?></div>
          </div>
          <div class="stat-icon-wrapper">
            <i class="fa fa-building"></i>
          </div>
        </div>
        <div class="card-bottom">
          <span class="stat-chip"><i class="fa fa-envelope-o"></i> Physical Hardcopy</span>
          <span class="card-arrow">View details <i class="fa fa-arrow-right"></i></span>
        </div>
      </div>
    </div>
  </div>

  <!-- Bottom Rows: Status KPI Boxes (In Progress, Submitted, Won Contracts) -->
  <div class="row">
    <div class="col-md-4 col-sm-6 col-xs-12">
      <div class="stat-card stat-card-pro card-active" data-toggle="modal" data-target="#modalKpiActive">
        <div class="card-top">
          <div>
            <div class="stat-label">In Progress</div>
            <div class="stat-number" id="count_active"><?php echo isset($counts['active']) ? $counts['active'] : 0; ?></div>
          </div>
          <div class="stat-icon-wrapper">
            <i class="fa fa-spinner fa-spin"></i>
          </div>
        </div>
        <div class="card-bottom">
          <span class="stat-chip"><i class="fa fa-refresh"></i> In Pipeline</span>
          <span class="card-arrow">View details <i class="fa fa-arrow-right"></i></span>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-sm-6 col-xs-12">
      <div class="stat-card stat-card-pro card-submitted" data-toggle="modal" data-target="#modalKpiSubmitted">
        <div class="card-top">
          <div>
            <div class="stat-label">Submitted</div>
            <div class="stat-number" id="count_submitted"><?php echo isset($counts['submitted']) ? $counts['submitted'] : 0; ?></div>
          </div>
          <div class="stat-icon-wrapper">
            <i class="fa fa-paper-plane"></i>
          </div>
        </div>
        <div class="card-bottom">
          <span class="stat-chip"><i class="fa fa-clock-o"></i> Awaiting Result</span>
          <span class="card-arrow">View details <i class="fa fa-arrow-right"></i></span>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-sm-6 col-xs-12">
      <div class="stat-card stat-card-pro card-won" data-toggle="modal" data-target="#modalKpiWon">
        <div class="card-top">
          <div>
            <div class="stat-label">Won Contracts</div>
            <div class="stat-number" id="count_won"><?php echo isset($counts['won']) ? $counts['won'] : 0; ?></div>
          </div>
          <div class="stat-icon-wrapper">
            <i class="fa fa-trophy"></i>
          </div>
        </div>
        <div class="card-bottom">
          <span class="stat-chip"><i class="fa fa-check-circle"></i> Successfully Awarded</span>
          <span class="card-arrow">View details <i class="fa fa-arrow-right"></i></span>
        </div>
      </div>
    </div>
  </div>

  <!-- Bottom Rows: Status KPI Boxes (Draft Status, Lost Proposals, Cancelled / Dropped) -->
  <div class="row">
    <div class="col-md-4 col-sm-6 col-xs-12">
      <div class="stat-card stat-card-pro card-draft" data-toggle="modal" data-target="#modalKpiDraft">
        <div class="card-top">
          <div>
            <div class="stat-label">Draft Status</div>
            <div class="stat-number" id="count_draft"><?php echo isset($counts['draft']) ? $counts['draft'] : 0; ?></div>
          </div>
          <div class="stat-icon-wrapper">
            <i class="fa fa-pencil-square-o"></i>
          </div>
        </div>
        <div class="card-bottom">
          <span class="stat-chip"><i class="fa fa-edit"></i> Not Yet Submitted</span>
          <span class="card-arrow">View details <i class="fa fa-arrow-right"></i></span>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-sm-6 col-xs-12">
      <div class="stat-card stat-card-pro card-lost" data-toggle="modal" data-target="#modalKpiLost">
        <div class="card-top">
          <div>
            <div class="stat-label">Lost Proposals</div>
            <div class="stat-number" id="count_lost"><?php echo isset($counts['lost']) ? $counts['lost'] : 0; ?></div>
          </div>
          <div class="stat-icon-wrapper">
            <i class="fa fa-times-circle"></i>
          </div>
        </div>
        <div class="card-bottom">
          <span class="stat-chip"><i class="fa fa-minus-circle"></i> Unsuccessful</span>
          <span class="card-arrow">View details <i class="fa fa-arrow-right"></i></span>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-sm-6 col-xs-12">
      <div class="stat-card stat-card-pro card-cancelled" data-toggle="modal" data-target="#modalKpiCancelled">
        <div class="card-top">
          <div>
            <div class="stat-label">Cancelled / Dropped</div>
            <div class="stat-number" id="count_cancelled"><?php echo isset($counts['cancelled']) ? $counts['cancelled'] : 0; ?></div>
          </div>
          <div class="stat-icon-wrapper">
            <i class="fa fa-ban"></i>
          </div>
        </div>
        <div class="card-bottom">
          <span class="stat-chip"><i class="fa fa-exclamation-triangle"></i> Dropped Notice</span>
          <span class="card-arrow">View details <i class="fa fa-arrow-right"></i></span>
        </div>
      </div>
    </div>
  </div>

  <?php /* COMMENTED OUT AS REQUESTED (Below Selected Area) */ if (false): ?>
  <!-- Dynamic Tables & Activity Feed -->
  <div class="row">
    <!-- Upcoming Deadlines -->
    <div class="col-md-7">
      <div class="widget-box">
        <h5><i class="fa fa-bell" style="color:#e53e3e;"></i> Upcoming Deadline Alerts (Due Within Next 15 Days)</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-hover" style="font-size:12px; margin-bottom:0;">
            <thead>
              <tr style="background:#f8fafc;">
                <th>Proposal No</th>
                <th>Project Title</th>
                <th>Client</th>
                <th>Submission Datetime</th>
                <th>Countdown</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($upcoming_deadlines)): foreach ($upcoming_deadlines as $d): ?>
                <tr class="clickable-row" data-toggle="modal" data-target="#modalProposalDetail<?php echo $d->id; ?>">
                  <td><b style="color:#298bbc;"><?php echo htmlspecialchars($d->proposal_no); ?></b></td>
                  <td><?php echo htmlspecialchars($d->project_title); ?></td>
                  <td><?php echo htmlspecialchars($d->client_name); ?></td>
                  <td><?php echo date('d M Y, h:i A', strtotime($d->submission_datetime)); ?></td>
                  <td>
                    <?php
                      $days_left = isset($d->days_left) ? (int)$d->days_left : 0;
                      if ($days_left <= 3) {
                        echo '<span class="label label-danger">' . $days_left . ' Day(s) Left</span>';
                      } else {
                        echo '<span class="label label-warning">' . $days_left . ' Day(s) Left</span>';
                      }
                    ?>
                  </td>
                  <td><button class="btn btn-xs btn-info"><i class="fa fa-eye"></i> View</button></td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="6" class="text-center text-muted">No upcoming deadlines due in the next 15 days.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Active Proposals & Progress Overview -->
      <div class="widget-box">
        <h5><i class="fa fa-list-alt" style="color:#298bbc;"></i> Active Proposals Overview (Click row to read full details)</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-hover" style="font-size:12px; margin-bottom:0;">
            <thead>
              <tr style="background:#f8fafc;">
                <th>Proposal No</th>
                <th>Project Title</th>
                <th>Type</th>
                <th>Progress Bar</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($all_proposals)): foreach ($all_proposals as $p): ?>
                <tr class="clickable-row" data-toggle="modal" data-target="#modalProposalDetail<?php echo $p->id; ?>">
                  <td><b style="color:#298bbc;"><?php echo htmlspecialchars($p->proposal_no); ?></b></td>
                  <td><?php echo htmlspecialchars($p->project_title); ?></td>
                  <td><span class="label label-info"><?php echo htmlspecialchars($p->document_type); ?></span></td>
                  <td style="width:160px;">
                    <div class="progress" style="height:14px; margin-bottom:0;">
                      <div class="progress-bar progress-bar-success" style="width:<?php echo (float)$p->progress; ?>%;">
                        <?php echo (float)$p->progress; ?>%
                      </div>
                    </div>
                  </td>
                  <td>
                    <?php
                      $s_badge = 'primary';
                      if ($p->status == 'In Progress') $s_badge = 'info';
                      else if ($p->status == 'Submitted') $s_badge = 'success';
                      else if ($p->status == 'Won') $s_badge = 'success';
                      else if ($p->status == 'Lost') $s_badge = 'danger';
                      else if ($p->status == 'Cancelled') $s_badge = 'warning';
                    ?>
                    <span class="label label-<?php echo $s_badge; ?>"><?php echo htmlspecialchars($p->status); ?></span>
                  </td>
                </tr>
              <?php endforeach; else: ?>
                <tr><td colspan="5" class="text-center text-muted">No proposal records found in database.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Timeline & Audit Feed -->
    <div class="col-md-5">
      <div class="widget-box">
        <h5><i class="fa fa-comments" style="color:#319795;"></i> Recent Comments & Follow-up Log (Click to read)</h5>
        <ul class="list-group" style="margin-bottom:0; font-size:12px;">
          <?php if (!empty($comments)): foreach (array_slice($comments, 0, 5) as $c): ?>
            <li class="list-group-item clickable-row" data-toggle="modal" data-target="#modalCommentDetail<?php echo $c->id; ?>" style="border-left: 3px solid #319795;">
              <small class="text-muted pull-right"><?php echo date('d M h:i A', strtotime($c->created_at)); ?></small>
              <b><?php echo htmlspecialchars($c->first_name . ' ' . $c->last_name); ?></b> 
              <span class="label label-info"><?php echo htmlspecialchars($c->comment_type); ?></span>
              <br><small><b><?php echo htmlspecialchars($c->proposal_no); ?>:</b> <?php echo htmlspecialchars(substr($c->comments, 0, 70)); ?>...</small>
            </li>
          <?php endforeach; else: ?>
            <li class="list-group-item text-center text-muted">No follow-up notes logged yet.</li>
          <?php endif; ?>
        </ul>
      </div>

      <div class="widget-box">
        <h5><i class="fa fa-history" style="color:#805ad5;"></i> System Audit Trail Activity (Click to read)</h5>
        <ul class="list-group" style="margin-bottom:0; font-size:12px;">
          <?php if (!empty($logs)): foreach ($logs as $log): ?>
            <li class="list-group-item clickable-row" data-toggle="modal" data-target="#modalLogDetail<?php echo $log->id; ?>">
              <small class="text-muted pull-right"><?php echo date('d M h:i A', strtotime($log->created_at)); ?></small>
              <b><?php echo htmlspecialchars($log->first_name . ' ' . $log->last_name); ?></b> 
              <span class="label label-default"><?php echo htmlspecialchars($log->action); ?></span>
              <br><small class="text-muted"><?php echo htmlspecialchars($log->proposal_no . ' — ' . $log->new_value); ?></small>
            </li>
          <?php endforeach; else: ?>
            <li class="list-group-item text-center text-muted">No audit logs recorded yet.</li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
  <?php endif; /* END COMMENTED OUT */ ?>

</div>

<!-- ==================== MODALS SECTION (Screen Viewport Constrained) ==================== -->

<!-- 1. KPI Summary Modals -->
<?php
  $kpi_modal_types = array(
    'Total'     => array('title' => 'All Notices Summary', 'match' => 'all', 'bg' => '#0177bc', 'icon' => 'fa-folder-open'),
    'Online'    => array('title' => 'Online Notices Summary', 'match' => 'online', 'bg' => '#0891b2', 'icon' => 'fa-globe'),
    'Offline'   => array('title' => 'Offline Notices Summary', 'match' => 'offline', 'bg' => '#7c3aed', 'icon' => 'fa-building'),
    'Active'    => array('title' => 'In Progress Proposals', 'match' => 'status', 'status' => 'In Progress', 'bg' => '#00acc1', 'icon' => 'fa-spinner'),
    'Submitted' => array('title' => 'Submitted Proposals', 'match' => 'status', 'status' => 'Submitted', 'bg' => '#2563eb', 'icon' => 'fa-paper-plane'),
    'Won'       => array('title' => 'Won Contracts', 'match' => 'status', 'status' => 'Won', 'bg' => '#10b981', 'icon' => 'fa-trophy'),
    'Draft'     => array('title' => 'Draft Proposals', 'match' => 'status', 'status' => 'Draft', 'bg' => '#64748b', 'icon' => 'fa-pencil-square-o'),
    'Lost'      => array('title' => 'Lost Proposals', 'match' => 'status', 'status' => 'Lost', 'bg' => '#f43f5e', 'icon' => 'fa-times-circle'),
    'Cancelled' => array('title' => 'Cancelled / Dropped', 'match' => 'status', 'status' => 'Cancelled', 'bg' => '#f59e0b', 'icon' => 'fa-ban')
  );

  foreach ($kpi_modal_types as $kpi_key => $kpi_meta):
?>
  <div class="modal fade" id="modalKpi<?php echo $kpi_key; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content compact-modal">
        <div class="modal-header" style="background:<?php echo $kpi_meta['bg']; ?>; color:#fff; border-radius:8px 8px 0 0;">
          <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.9;"><span>&times;</span></button>
          <h4 class="modal-title" style="font-weight:700; font-size:15px;"><i class="fa <?php echo $kpi_meta['icon']; ?>"></i> <?php echo $kpi_meta['title']; ?></h4>
        </div>
        <div class="modal-body" style="font-size:12px;">
          <div class="table-responsive">
            <table class="table table-bordered table-hover" style="margin-bottom:0;">
              <thead>
                <tr style="background:#f1f5f9; color:#334155;">
                  <th>Proposal No</th>
                  <th>Project Title</th>
                  <th>Type</th>
                  <th>Sub Type</th>
                  <th>Client Name</th>
                  <th>Submission Datetime</th>
                  <th>Progress %</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  $has_kpi_items = false;
                  if (!empty($all_proposals)):
                    foreach ($all_proposals as $p):
                      $matched = false;
                      if ($kpi_meta['match'] === 'all') {
                        $matched = true;
                      } else if ($kpi_meta['match'] === 'online') {
                        $matched = (strcasecmp($p->submission_type, 'Online') === 0);
                      } else if ($kpi_meta['match'] === 'offline') {
                        $matched = (strcasecmp($p->submission_type, 'Offline') === 0);
                      } else if ($kpi_meta['match'] === 'status') {
                        $matched = ($p->status === $kpi_meta['status']);
                      }

                      if ($matched):
                        $has_kpi_items = true;
                ?>
                  <tr>
                    <td><b style="color:#298bbc;"><?php echo htmlspecialchars($p->proposal_no); ?></b></td>
                    <td><b><?php echo htmlspecialchars($p->project_title); ?></b></td>
                    <td><span class="label label-info"><?php echo htmlspecialchars($p->document_type); ?></span></td>
                    <td><span class="label <?php echo (strcasecmp($p->submission_type, 'Online') === 0) ? 'label-primary' : 'label-default'; ?>"><?php echo htmlspecialchars($p->submission_type ?: '—'); ?></span></td>
                    <td><?php echo htmlspecialchars($p->client_name); ?></td>
                    <td><?php echo $p->submission_datetime ? date('d M Y, h:i A', strtotime($p->submission_datetime)) : '—'; ?></td>
                    <td><b><?php echo (float)$p->progress; ?>%</b></td>
                    <td><span class="label label-primary"><?php echo htmlspecialchars($p->status); ?></span></td>
                  </tr>
                <?php
                      endif;
                    endforeach;
                  endif;
                  if (!$has_kpi_items):
                ?>
                  <tr><td colspan="8" class="text-center text-muted" style="padding:15px;">No proposal records found.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer" style="background:#f8fafc; border-radius:0 0 8px 8px;">
          <button type="button" class="btn btn-default btn-xs" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<?php /* COMMENTED OUT AS REQUESTED: Detail Modals */ if (false): ?>
<!-- 2. Compact Viewport Proposal Detail Modal -->
<?php if (!empty($all_proposals)): foreach ($all_proposals as $p): ?>
  <div class="modal fade" id="modalProposalDetail<?php echo $p->id; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content compact-modal">
        
        <!-- Header -->
        <div class="modal-header" style="background: linear-gradient(135deg, #1e293b, #334155); color:#fff; border-radius:8px 8px 0 0;">
          <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.9;"><span>&times;</span></button>
          <div class="pull-right" style="margin-right:15px;">
            <?php
              $m_badge = 'primary';
              if ($p->status == 'In Progress') $m_badge = 'info';
              else if ($p->status == 'Submitted') $m_badge = 'success';
              else if ($p->status == 'Won') $m_badge = 'success';
              else if ($p->status == 'Lost') $m_badge = 'danger';
              else if ($p->status == 'Cancelled') $m_badge = 'warning';
            ?>
            <span class="label label-<?php echo $m_badge; ?>" style="font-size:11px; padding:3px 8px;"><?php echo htmlspecialchars($p->status); ?></span>
          </div>
          <h4 class="modal-title" style="font-weight:700; font-size:15px;">
            <i class="fa fa-file-text-o" style="color:#38bdf8; margin-right:4px;"></i> Proposal Details Overview
          </h4>
        </div>

        <!-- Body (Scrolls internally if needed, screen viewport fixed) -->
        <div class="modal-body" style="background:#fff;">
          
          <!-- Compact Banner -->
          <div style="background:#f1f5f9; border-left:3px solid #0284c7; padding:8px 12px; border-radius:0 6px 6px 0; margin-bottom:10px;">
            <div style="font-size:9px; font-weight:700; color:#0284c7; text-transform:uppercase;">PROJECT TITLE & REFERENCE</div>
            <div style="font-size:14px; font-weight:800; color:#0f172a; margin-top:1px; line-height:1.2;"><?php echo htmlspecialchars($p->project_title); ?></div>
            <div style="font-size:11px; color:#64748b; margin-top:2px;">
              <i class="fa fa-barcode"></i> Proposal No: <b style="color:#0284c7;"><?php echo htmlspecialchars($p->proposal_no); ?></b> 
              &nbsp;|&nbsp; <i class="fa fa-tag"></i> Tender Ref: <b><?php echo htmlspecialchars($p->tender_ref_no ?: 'N/A'); ?></b>
            </div>
          </div>

          <!-- Compact 2-Column Grid -->
          <div class="row">
            <div class="col-md-6">
              
              <div class="detail-card">
                <div class="detail-label"><i class="fa fa-folder"></i> Document Type</div>
                <div class="detail-value">
                  <span class="label label-info" style="font-size:10px;"><?php echo htmlspecialchars($p->document_type); ?></span>
                </div>
              </div>

              <div class="detail-card">
                <div class="detail-label"><i class="fa fa-building"></i> Client / Organization</div>
                <div class="detail-value"><?php echo htmlspecialchars($p->client_name); ?></div>
              </div>

              <div class="detail-card">
                <div class="detail-label"><i class="fa fa-institution"></i> Ministry / Division</div>
                <div class="detail-value">
                  <?php echo htmlspecialchars($p->ministry ?: '—'); ?> 
                  <?php echo $p->division ? ' (' . htmlspecialchars($p->division) . ')' : ''; ?>
                </div>
              </div>

              <div class="detail-card">
                <div class="detail-label"><i class="fa fa-money"></i> Tender Fee</div>
                <div class="detail-value" style="color:#059669;">৳ <?php echo number_format($p->tender_fee, 2); ?> BDT</div>
              </div>

              <div class="detail-card">
                <div class="detail-label"><i class="fa fa-users"></i> Joint Venture (JV) Deal</div>
                <div class="detail-value">
                  <?php if ($p->is_jv): ?>
                    <span class="label label-success" style="font-size:10px;"><i class="fa fa-handshake-o"></i> Yes (<?php echo htmlspecialchars($p->jv_company); ?>)</span>
                  <?php else: ?>
                    <span class="text-muted">No (Single Entity)</span>
                  <?php endif; ?>
                </div>
              </div>

            </div>

            <div class="col-md-6">

              <div class="detail-card">
                <div class="detail-label"><i class="fa fa-calendar-check-o"></i> Published Date</div>
                <div class="detail-value"><?php echo $p->published_date ? date('d M Y', strtotime($p->published_date)) : '—'; ?></div>
              </div>

              <div class="detail-card">
                <div class="detail-label"><i class="fa fa-clock-o"></i> Submission Datetime</div>
                <div class="detail-value" style="color:#dc2626;">
                  <?php echo $p->submission_datetime ? date('d M Y, h:i A', strtotime($p->submission_datetime)) : '—'; ?>
                </div>
              </div>

              <div class="detail-card">
                <div class="detail-label"><i class="fa fa-phone"></i> Contact Person & Phone</div>
                <div class="detail-value">
                  <?php echo htmlspecialchars($p->contact_person ?: '—'); ?> 
                  <?php echo $p->contact_phone ? ' (' . htmlspecialchars($p->contact_phone) . ')' : ''; ?>
                </div>
              </div>

              <div class="detail-card">
                <div class="detail-label"><i class="fa fa-flag"></i> Priority Level</div>
                <div class="detail-value">
                  <?php
                    $p_class = 'default';
                    if ($p->priority == 'High' || $p->priority == 'Critical') $p_class = 'danger';
                    else if ($p->priority == 'Medium') $p_class = 'warning';
                  ?>
                  <span class="label label-<?php echo $p_class; ?>" style="font-size:10px;"><?php echo htmlspecialchars($p->priority); ?> Priority</span>
                </div>
              </div>

              <div class="detail-card">
                <div class="detail-label"><i class="fa fa-tasks"></i> Work Progress Percentage</div>
                <div class="detail-value">
                  <div class="progress" style="height:18px; margin-top:3px; margin-bottom:3px;">
                    <div class="progress-bar progress-bar-success" style="width:<?php echo (float)$p->progress; ?>%;">
                      <?php echo (float)$p->progress; ?>%
                    </div>
                  </div>
                  <small style="font-size:10px;" class="text-muted">Completed: <b><?php echo (float)$p->progress; ?>%</b> | Remaining: <b><?php echo (float)$p->remaining_progress; ?>%</b></small>
                </div>
              </div>

            </div>
          </div>

          <!-- Submission Address / Remarks Section -->
          <div style="margin-top:6px;">
            <div class="detail-label"><i class="fa fa-map-marker"></i> Submission Address & Internal Remarks</div>
            <div style="background:#f8fafc; border:1px solid #cbd5e1; padding:8px 12px; border-radius:4px; font-size:11px; color:#334155; line-height:1.4;">
              <?php echo nl2br(htmlspecialchars($p->submission_address ?: 'No specific address or remarks recorded for this proposal.')); ?>
            </div>
          </div>

        </div>

        <!-- Footer -->
        <div class="modal-footer" style="background:#f8fafc; border-radius:0 0 8px 8px;">
          <button type="button" class="btn btn-default btn-xs" data-dismiss="modal" style="font-weight:600;">Close</button>
        </div>

      </div>
    </div>
  </div>
<?php endforeach; endif; ?>

<!-- 3. Compact Comment Detail Modal -->
<?php if (!empty($comments)): foreach ($comments as $c): ?>
  <div class="modal fade" id="modalCommentDetail<?php echo $c->id; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content compact-modal">
        <div class="modal-header" style="background:#319795; color:#fff; border-radius:8px 8px 0 0;">
          <button type="button" class="close" data-dismiss="modal" style="color:#fff;"><span>&times;</span></button>
          <h4 class="modal-title" style="font-weight:700; font-size:14px;"><i class="fa fa-commenting"></i> Follow-up & Communication Details</h4>
        </div>
        <div class="modal-body" style="font-size:12px;">
          <div class="detail-card">
            <div class="detail-label">PROPOSAL & PROJECT</div>
            <div class="detail-value"><b style="color:#0284c7;"><?php echo htmlspecialchars($c->proposal_no); ?></b> — <?php echo htmlspecialchars($c->project_title); ?></div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="detail-card">
                <div class="detail-label">LOGGED BY</div>
                <div class="detail-value"><?php echo htmlspecialchars($c->first_name . ' ' . $c->last_name); ?></div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="detail-card">
                <div class="detail-label">LOG TYPE</div>
                <div class="detail-value"><span class="label label-info"><?php echo htmlspecialchars($c->comment_type); ?></span></div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="detail-card">
                <div class="detail-label">LOG TIMESTAMP</div>
                <div class="detail-value"><?php echo date('d M Y, h:i A', strtotime($c->created_at)); ?></div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="detail-card">
                <div class="detail-label">NEXT FOLLOW-UP DATE</div>
                <div class="detail-value" style="color:#059669;">
                  <?php echo $c->next_followup_date ? date('d M Y', strtotime($c->next_followup_date)) : '—'; ?>
                </div>
              </div>
            </div>
          </div>
          <div class="detail-label" style="margin-top:6px;">COMMENT / FOLLOW-UP REMARKS</div>
          <div style="background:#f8fafc; padding:10px; border-radius:4px; border:1px solid #cbd5e1; font-size:11px; color:#334155; line-height:1.4;">
            <?php echo nl2br(htmlspecialchars($c->comments)); ?>
          </div>
        </div>
        <div class="modal-footer" style="background:#f8fafc; border-radius:0 0 8px 8px;">
          <button type="button" class="btn btn-default btn-xs" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
<?php endforeach; endif; ?>

<!-- 4. Compact Audit Log Detail Modal -->
<?php if (!empty($logs)): foreach ($logs as $log): ?>
  <div class="modal fade" id="modalLogDetail<?php echo $log->id; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content compact-modal">
        <div class="modal-header" style="background:#805ad5; color:#fff; border-radius:8px 8px 0 0;">
          <button type="button" class="close" data-dismiss="modal" style="color:#fff;"><span>&times;</span></button>
          <h4 class="modal-title" style="font-weight:700; font-size:14px;"><i class="fa fa-history"></i> System Audit Log Record</h4>
        </div>
        <div class="modal-body" style="font-size:12px;">
          <div class="row">
            <div class="col-md-6">
              <div class="detail-card">
                <div class="detail-label">ACTION EVENT</div>
                <div class="detail-value"><span class="label label-primary"><?php echo htmlspecialchars($log->action); ?></span></div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="detail-card">
                <div class="detail-label">PERFORMED BY</div>
                <div class="detail-value"><?php echo htmlspecialchars($log->first_name . ' ' . $log->last_name); ?></div>
              </div>
            </div>
          </div>
          <div class="detail-card">
            <div class="detail-label">TARGET PROPOSAL</div>
            <div class="detail-value"><?php echo htmlspecialchars($log->proposal_no ?: '—'); ?> <?php echo $log->project_title ? ' (' . htmlspecialchars($log->project_title) . ')' : ''; ?></div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="detail-card">
                <div class="detail-label">TIMESTAMP</div>
                <div class="detail-value"><?php echo date('d M Y, h:i A', strtotime($log->created_at)); ?></div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="detail-card">
                <div class="detail-label">USER IP ADDRESS</div>
                <div class="detail-value"><?php echo htmlspecialchars($log->ip_address ?: '—'); ?></div>
              </div>
            </div>
          </div>
          <div class="detail-label" style="margin-top:6px;">ACTION DATA RECORD</div>
          <pre style="font-size:11px; background:#1e293b; color:#38bdf8; padding:8px; border-radius:4px; line-height:1.4; border:none; margin-bottom:0;"><?php echo htmlspecialchars($log->new_value); ?></pre>
        </div>
        <div class="modal-footer" style="background:#f8fafc; border-radius:0 0 8px 8px;">
          <button type="button" class="btn btn-default btn-xs" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
<?php endforeach; endif; ?>
<?php endif; /* END COMMENTED OUT */ ?>

<script>
  $(document).ready(function() {
    var defaultStartDate = '<?php echo date("Y-m-d", strtotime("-7 days")); ?>';
    var defaultEndDate   = '<?php echo date("Y-m-d", strtotime("+2 months")); ?>';

    function fetchDashboardFilteredData() {
      var fromDate = $('#filter_from_date').val();
      var toDate   = $('#filter_to_date').val();
      var docType  = $('#filter_doc_type').val();

      // Visual feedback
      $('.stat-card').css('opacity', '0.5');

      var ajaxUrl = '<?php echo site_url("admin/doc_submission/dashboard"); ?>';
      var params = {
        from_date: fromDate,
        to_date: toDate,
        doc_type: docType,
        ajax: 1
      };

      $.ajax({
        url: ajaxUrl,
        type: 'GET',
        data: params,
        dataType: 'json',
        success: function(res) {
          $('.stat-card').css('opacity', '1');
          if (res && res.status === 'success') {
            // 1. Update KPI Card numbers
            $('#count_total').text(res.counts.total !== undefined ? res.counts.total : 0);
            $('#count_online').text(res.counts.online !== undefined ? res.counts.online : 0);
            $('#count_offline').text(res.counts.offline !== undefined ? res.counts.offline : 0);
            $('#count_active').text(res.counts.active !== undefined ? res.counts.active : 0);
            $('#count_submitted').text(res.counts.submitted !== undefined ? res.counts.submitted : 0);
            $('#count_won').text(res.counts.won !== undefined ? res.counts.won : 0);
            $('#count_draft').text(res.counts.draft !== undefined ? res.counts.draft : 0);
            $('#count_lost').text(res.counts.lost !== undefined ? res.counts.lost : 0);
            $('#count_cancelled').text(res.counts.cancelled !== undefined ? res.counts.cancelled : 0);

            // 2. Update Date Range badge
            if (res.date_range_text) {
              $('#badge_date_text').html(res.date_range_text);
            }

            // 3. Update Modal Tables for each KPI
            updateModalTables(res.proposals || []);

            // 4. Update browser URL history without reloading
            var newQuery = '?from_date=' + encodeURIComponent(fromDate) + '&to_date=' + encodeURIComponent(toDate);
            if (docType) {
              newQuery += '&doc_type=' + encodeURIComponent(docType);
            }
            if (window.history && window.history.replaceState) {
              window.history.replaceState({}, '', '<?php echo site_url("admin/doc_submission/dashboard"); ?>' + newQuery);
            }
          }
        },
        error: function() {
          $('.stat-card').css('opacity', '1');
        }
      });
    }

    // Trigger onchange for filter inputs
    $('#filter_from_date, #filter_to_date, #filter_doc_type').on('change', function() {
      fetchDashboardFilteredData();
    });

    // Reset filter button
    $('#btn_reset_filter').on('click', function() {
      $('#filter_from_date').val(defaultStartDate);
      $('#filter_to_date').val(defaultEndDate);
      $('#filter_doc_type').val('');
      fetchDashboardFilteredData();
    });

    function updateModalTables(proposals) {
      var kpiFilters = {
        'Total': function(p) { return true; },
        'Online': function(p) { return (p.submission_type || '').toLowerCase() === 'online'; },
        'Offline': function(p) { return (p.submission_type || '').toLowerCase() === 'offline'; },
        'Active': function(p) { return p.status === 'In Progress'; },
        'Submitted': function(p) { return p.status === 'Submitted'; },
        'Won': function(p) { return p.status === 'Won'; },
        'Draft': function(p) { return p.status === 'Draft'; },
        'Lost': function(p) { return p.status === 'Lost'; },
        'Cancelled': function(p) { return p.status === 'Cancelled'; }
      };

      $.each(kpiFilters, function(kpiKey, filterFn) {
        var $tbody = $('#modalKpi' + kpiKey + ' tbody');
        if ($tbody.length) {
          $tbody.empty();
          var count = 0;
          $.each(proposals, function(idx, p) {
            if (filterFn(p)) {
              count++;
              var dtFormatted = p.submission_datetime ? p.submission_datetime : '—';
              var subTypeBadge = ((p.submission_type || '').toLowerCase() === 'online') ? 'label-primary' : 'label-default';
              var tr = '<tr>' +
                '<td><b style="color:#298bbc;">' + $('<div>').text(p.proposal_no || '').html() + '</b></td>' +
                '<td><b>' + $('<div>').text(p.project_title || '').html() + '</b></td>' +
                '<td><span class="label label-info">' + $('<div>').text(p.document_type || '').html() + '</span></td>' +
                '<td><span class="label ' + subTypeBadge + '">' + $('<div>').text(p.submission_type || '—').html() + '</span></td>' +
                '<td>' + $('<div>').text(p.client_name || '').html() + '</td>' +
                '<td>' + dtFormatted + '</td>' +
                '<td><b>' + (parseFloat(p.progress) || 0) + '%</b></td>' +
                '<td><span class="label label-primary">' + $('<div>').text(p.status || '').html() + '</span></td>' +
              '</tr>';
              $tbody.append(tr);
            }
          });

          if (count === 0) {
            $tbody.append('<tr><td colspan="8" class="text-center text-muted" style="padding:15px;">No proposal records found.</td></tr>');
          }
        }
      });
    }
  });
</script>
