<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<link rel="stylesheet" href="<?php echo base_url(); ?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
<style>
  .report-filter-box { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 16px; margin-bottom: 20px; }
  .breadcrumbs-hr-top .breadcrumb { margin-bottom: 0px !important; padding-bottom: 4px !important; }
  .content { padding-top: 6px !important; }
</style>

<div class="container-fluid <?php echo $get_animate; ?>" style="margin-top: 0px; padding-top: 0px;">

  <!-- Header & Exporters -->
  <div class="row" style="margin-bottom: 15px;">
    <div class="col-md-7">
      <h3 style="margin:0; font-weight:800; color:#1b2559;">Advanced Reports & Multi-Format Exporter</h3>
      <p style="margin:2px 0 0 0; color:#707eae; font-size:12px;">Executive Submission Reports, Member Performance, Win/Loss Rates, JV Deals & Audit Records</p>
    </div>
    <div class="col-md-5 text-right">
      <?php
        $export_query = http_build_query(array(
          'document_type' => $this->input->get('document_type'),
          'status'        => $this->input->get('status'),
          'member_id'     => $this->input->get('member_id'),
          'date_preset'   => $this->input->get('date_preset'),
          'start_date'    => $this->input->get('start_date'),
          'end_date'      => $this->input->get('end_date')
        ));
      ?>
      <a href="<?php echo site_url('admin/doc_submission/export_csv?' . $export_query); ?>" class="btn btn-success btn-sm"><i class="fa fa-file-excel-o"></i> Export to Excel (CSV)</a>
      <button type="button" class="btn btn-default btn-sm" onclick="window.print();"><i class="fa fa-print"></i> Print Report</button>
    </div>
  </div>

  <!-- Dynamic Filter Form (All 1.7 Filters Included) -->
  <div class="report-filter-box">
    <form method="get" action="<?php echo site_url('admin/doc_submission/advanced_reports'); ?>">
      <div class="row">
        <div class="col-md-3">
          <label style="font-size:11px; font-weight:700;">DATE RANGE PRESET</label>
          <select name="date_preset" class="form-control input-sm">
            <option value="">All Dates</option>
            <option value="today" <?php echo ($this->input->get('date_preset') == 'today') ? 'selected' : ''; ?>>Today</option>
            <option value="last_7_days" <?php echo ($this->input->get('date_preset') == 'last_7_days') ? 'selected' : ''; ?>>Last 7 Days</option>
            <option value="last_15_days" <?php echo ($this->input->get('date_preset') == 'last_15_days') ? 'selected' : ''; ?>>Last 15 Days</option>
            <option value="this_week" <?php echo ($this->input->get('date_preset') == 'this_week') ? 'selected' : ''; ?>>This Week</option>
            <option value="this_month" <?php echo ($this->input->get('date_preset') == 'this_month') ? 'selected' : ''; ?>>This Month</option>
            <option value="last_2_months" <?php echo ($this->input->get('date_preset') == 'last_2_months') ? 'selected' : ''; ?>>Last 2 Months</option>
          </select>
        </div>

        <div class="col-md-3">
          <label style="font-size:11px; font-weight:700;">MEMBER-BASED FILTER</label>
          <select name="member_id" class="form-control input-sm">
            <option value="">All Team Members</option>
            <?php if (!empty($employees)): foreach ($employees as $e): ?>
              <option value="<?php echo $e->user_id; ?>" <?php echo ($this->input->get('member_id') == $e->user_id) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($e->first_name . ' ' . $e->last_name); ?>
              </option>
            <?php endforeach; endif; ?>
          </select>
        </div>

        <div class="col-md-3">
          <label style="font-size:11px; font-weight:700;">DOCUMENT TYPE</label>
          <select name="document_type" class="form-control input-sm">
            <option value="">All Types</option>
            <option value="RFP" <?php echo ($this->input->get('document_type') == 'RFP') ? 'selected' : ''; ?>>RFP</option>
            <option value="EOI" <?php echo ($this->input->get('document_type') == 'EOI') ? 'selected' : ''; ?>>EOI</option>
            <option value="RFQ" <?php echo ($this->input->get('document_type') == 'RFQ') ? 'selected' : ''; ?>>RFQ</option>
            <option value="Tender" <?php echo ($this->input->get('document_type') == 'Tender') ? 'selected' : ''; ?>>Tender</option>
            <option value="e-GP" <?php echo ($this->input->get('document_type') == 'e-GP') ? 'selected' : ''; ?>>e-GP</option>
            <option value="UI Design" <?php echo ($this->input->get('document_type') == 'UI Design') ? 'selected' : ''; ?>>UI Design</option>
            <option value="UI/UX" <?php echo ($this->input->get('document_type') == 'UI/UX') ? 'selected' : ''; ?>>UI/UX</option>
            <option value="Proposal" <?php echo ($this->input->get('document_type') == 'Proposal') ? 'selected' : ''; ?>>Proposal</option>
            <option value="AMC" <?php echo ($this->input->get('document_type') == 'AMC') ? 'selected' : ''; ?>>AMC</option>
            <option value="General" <?php echo ($this->input->get('document_type') == 'General') ? 'selected' : ''; ?>>General</option>
          </select>
        </div>

        <div class="col-md-3">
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
      </div>

      <div class="row" style="margin-top:10px;">
        <div class="col-md-3">
          <label style="font-size:11px; font-weight:700;">CUSTOM START DATE</label>
          <input type="date" name="start_date" class="form-control input-sm" value="<?php echo htmlspecialchars($this->input->get('start_date') ?: ''); ?>">
        </div>
        <div class="col-md-3">
          <label style="font-size:11px; font-weight:700;">CUSTOM END DATE</label>
          <input type="date" name="end_date" class="form-control input-sm" value="<?php echo htmlspecialchars($this->input->get('end_date') ?: ''); ?>">
        </div>
        <div class="col-md-3">
          <label style="font-size:11px; font-weight:700;">JOINT VENTURE (JV)</label>
          <select name="is_jv" class="form-control input-sm">
            <option value="">All Deals</option>
            <option value="1" <?php echo ($this->input->get('is_jv') === '1') ? 'selected' : ''; ?>>JV Deals Only</option>
            <option value="0" <?php echo ($this->input->get('is_jv') === '0') ? 'selected' : ''; ?>>Non-JV Deals Only</option>
          </select>
        </div>
        <div class="col-md-3" style="margin-top:22px;">
          <button type="submit" class="btn btn-primary btn-sm btn-block"><i class="fa fa-bar-chart"></i> Generate Report</button>
        </div>
      </div>
    </form>
  </div>

  <!-- Dynamic Report Results Table -->
  <div class="box box-default">
    <div class="box-header with-border" style="background:#f1f5f9;">
      <h3 class="box-title" style="font-size:14px; font-weight:700;">Generated Database Report Results</h3>
    </div>
    <div class="box-body table-responsive">
      <table class="table table-bordered table-striped" style="font-size:12px;">
        <thead>
          <tr style="background:#298bbc; color:#fff;">
            <th>#</th>
            <th>Proposal No</th>
            <th>Project Title</th>
            <th>Type</th>
            <th>Client Name</th>
            <th>Submission Datetime</th>
            <th>Tender Fee (BDT)</th>
            <th>Progress %</th>
            <th>Remaining %</th>
            <th>JV Deal</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php $total_fee = 0; $count = 0; if (!empty($proposals)): foreach ($proposals as $p): $count++; $total_fee += (float)$p->tender_fee; ?>
            <tr>
              <td><?php echo $count; ?></td>
              <td><b style="color:#298bbc;"><?php echo htmlspecialchars($p->proposal_no); ?></b></td>
              <td><?php echo htmlspecialchars($p->project_title); ?></td>
              <td><span class="label label-info"><?php echo htmlspecialchars($p->document_type); ?></span></td>
              <td><?php echo htmlspecialchars($p->client_name); ?></td>
              <td><?php echo $p->submission_datetime ? date('d M Y, h:i A', strtotime($p->submission_datetime)) : '—'; ?></td>
              <td>৳ <?php echo number_format($p->tender_fee, 2); ?></td>
              <td><?php echo (float)$p->progress; ?>%</td>
              <td><small class="text-muted"><?php echo (float)$p->remaining_progress; ?>%</small></td>
              <td>
                <?php if ($p->is_jv): ?>
                  <span class="label label-success">Yes (<?php echo htmlspecialchars($p->jv_company); ?>)</span>
                <?php else: ?>
                  <span class="label label-default">No</span>
                <?php endif; ?>
              </td>
              <td><span class="label label-primary"><?php echo htmlspecialchars($p->status); ?></span></td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="11" class="text-center text-muted">No report data matches the selected criteria.</td></tr>
          <?php endif; ?>
        </tbody>
        <tfoot>
          <tr style="background:#f8fafc; font-weight:700;">
            <td colspan="6" class="text-right">Total Summary (<?php echo $count; ?> Proposals):</td>
            <td>৳ <?php echo number_format($total_fee, 2); ?></td>
            <td colspan="4">Filtered dynamically from MySQL DB</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
