<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php if (!empty($proposals)): ?>
  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover table-report">
      <thead>
        <tr>
          <th style="width: 5%;">#</th>
          <th style="width: 12%;">Proposal No</th>
          <th style="width: 25%;">Project Title</th>
          <th style="width: 15%;">Client / Ministry</th>
          <th style="width: 10%;">Submission Mode</th>
          <th style="width: 12%;">Submission Date</th>
          <th style="width: 13%;">Assigned Member(s)</th>
          <th style="width: 8%;">Status</th>
          <th style="width: 5%; text-align:center;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($proposals as $idx => $p): ?>
          <?php
            $sub_addr = isset($p->submission_address) ? strtolower($p->submission_address) : '';
            $is_online = ($p->document_type === 'e-GP' || (isset($p->submission_mode) && $p->submission_mode === 'Online') || (strpos($sub_addr, 'http') !== false) || (strpos($sub_addr, 'online') !== false));
            $mode_label = $is_online ? 'Online' : 'Offline';
            $mode_class = $is_online ? 'mode-badge-online' : 'mode-badge-offline';

            $status_class = 'label-default';
            if ($p->status == 'In Progress') { $status_class = 'label-info'; }
            elseif ($p->status == 'Completed') { $status_class = 'label-primary'; }
            elseif ($p->status == 'Submitted') { $status_class = 'label-warning'; }
            elseif ($p->status == 'Won') { $status_class = 'label-success'; }
            elseif ($p->status == 'Lost' || $p->status == 'Cancelled') { $status_class = 'label-danger'; }
          ?>
          <tr>
            <td><?php echo $idx + 1; ?></td>
            <td>
              <a href="<?php echo site_url('admin/doc_submission/details/' . $p->id); ?>" style="color:#0284c7; font-weight:700; text-decoration:none;" title="View Details">
                <?php echo htmlspecialchars($p->proposal_no); ?>
              </a>
            </td>
            <td>
              <a href="<?php echo site_url('admin/doc_submission/details/' . $p->id); ?>" style="font-weight: 700; color:#0284c7; text-decoration: none;" title="View Details">
                <?php echo htmlspecialchars($p->project_title); ?>
              </a>
              <?php if (!empty($p->tender_ref_no)): ?>
                <br><small class="text-muted"><i class="fa fa-tag"></i> Ref: <?php echo htmlspecialchars($p->tender_ref_no); ?></small>
              <?php endif; ?>
            </td>
            <td>
              <div><?php echo htmlspecialchars($p->client_name ?: '-'); ?></div>
              <?php if (!empty($p->ministry)): ?>
                <small class="text-muted"><?php echo htmlspecialchars($p->ministry); ?></small>
              <?php endif; ?>
            </td>
            <td>
              <span class="<?php echo $mode_class; ?>">
                <i class="fa <?php echo $is_online ? 'fa-globe' : 'fa-building-o'; ?>"></i> <?php echo $mode_label; ?>
              </span>
            </td>
            <td>
              <?php echo !empty($p->submission_datetime) ? date('d M Y, h:i A', strtotime($p->submission_datetime)) : '-'; ?>
            </td>
            <td>
              <?php if (!empty($p->assigned_employees)): ?>
                <?php foreach ($p->assigned_employees as $emp): ?>
                  <span class="label label-default" style="font-size:10px; margin-bottom:2px; display:inline-block;">
                    <i class="fa fa-user"></i> <?php echo htmlspecialchars($emp->first_name . ' ' . $emp->last_name); ?>
                  </span>
                <?php endforeach; ?>
              <?php else: ?>
                <span class="text-muted" style="font-size:11px;">Unassigned</span>
              <?php endif; ?>
            </td>
            <td>
              <span class="label <?php echo $status_class; ?>"><?php echo htmlspecialchars($p->status); ?></span>
            </td>
            <td text-align="center">
              <a href="<?php echo site_url('admin/doc_submission/details/' . $p->id); ?>" class="btn btn-info btn-xs" title="View Details">
                <i class="fa fa-eye"></i> View
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?php if (!empty($pagination) && isset($pagination['total_records']) && $pagination['total_records'] > 0): ?>
    <?php
      $cur_p = (int)$pagination['current_page'];
      $tot_p = (int)$pagination['total_pages'];
      $per_p = (int)$pagination['per_page'];
      $tot_r = (int)$pagination['total_records'];

      $start_rec = ($tot_r > 0) ? (($cur_p - 1) * $per_p) + 1 : 0;
      $end_rec   = min($cur_p * $per_p, $tot_r);
    ?>
    <div class="row" style="margin-top: 15px; padding-top: 10px; border-top: 1px solid #e2e8f0; align-items: center;">
      <div class="col-sm-6" style="font-size: 13px; color: #64748b; margin-top: 5px;">
        Showing <strong><?php echo $start_rec; ?></strong> to <strong><?php echo $end_rec; ?></strong> of <strong><?php echo $tot_r; ?></strong> entries
        (Page <strong><?php echo $cur_p; ?></strong> of <strong><?php echo $tot_p; ?></strong>)
      </div>
      <div class="col-sm-6 text-right">
        <div style="display: inline-flex; align-items: center; gap: 8px;">
          <span style="font-size: 12px; font-weight: 600; color: #475569;">Per Page:</span>
          <select class="form-control input-sm" style="width: auto; display: inline-block;" onchange="changePerPage(this.value);">
            <?php foreach (array(10, 25, 50, 100) as $opt_l): ?>
              <option value="<?php echo $opt_l; ?>" <?php echo ($per_p == $opt_l) ? 'selected' : ''; ?>><?php echo $opt_l; ?></option>
            <?php endforeach; ?>
          </select>

          <ul class="pagination pagination-sm" style="margin: 0;">
            <li class="<?php echo ($cur_p <= 1) ? 'disabled' : ''; ?>">
              <a href="javascript:void(0);" onclick="<?php echo ($cur_p > 1) ? 'changeReportPage(' . ($cur_p - 1) . ');' : ''; ?>">&laquo; Prev</a>
            </li>

            <?php
              $start_pg = max(1, $cur_p - 2);
              $end_pg   = min($tot_p, $cur_p + 2);
              for ($pg = $start_pg; $pg <= $end_pg; $pg++):
            ?>
              <li class="<?php echo ($pg == $cur_p) ? 'active' : ''; ?>">
                <a href="javascript:void(0);" onclick="changeReportPage(<?php echo $pg; ?>);"><?php echo $pg; ?></a>
              </li>
            <?php endfor; ?>

            <li class="<?php echo ($cur_p >= $tot_p) ? 'disabled' : ''; ?>">
              <a href="javascript:void(0);" onclick="<?php echo ($cur_p < $tot_p) ? 'changeReportPage(' . ($cur_p + 1) . ');' : ''; ?>">Next &raquo;</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  <?php endif; ?>
<?php else: ?>
  <div class="text-center" style="margin-top: 15px; padding: 18px; background-color: #f0f9ff; border: 1px solid #bae6fd; color: #0369a1; border-radius: 8px; font-size: 13px;">
    <i class="fa fa-info-circle fa-lg" style="margin-right: 6px; color: #0284c7;"></i>
    <span>No proposal records found for <strong><?php echo htmlspecialchars($mode_name); ?></strong> tab matching selected criteria.</span>
  </div>
<?php endif; ?>
