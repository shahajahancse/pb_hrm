<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<style>
  .progress { position: relative; background-color: #cbd5e1; border-radius: 4px; overflow: hidden; margin-bottom: 0; }
  .progress-bar { display: flex !important; align-items: center !important; justify-content: center !important; font-weight: 800 !important; font-size: 11px !important; color: #ffffff !important; text-shadow: 0 1px 2px rgba(0,0,0,0.6) !important; text-align: center !important; line-height: 1 !important; }
  .breadcrumbs-hr-top .breadcrumb { margin-bottom: 0px !important; padding-bottom: 4px !important; }
  .content { padding-top: 6px !important; }
</style>

<div class="container-fluid <?php echo $get_animate; ?>" style="margin-top: 0px; padding-top: 0px;">


  <?php if ($this->session->flashdata('result')): ?>
    <div class="alert alert-success alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?php echo $this->session->flashdata('result'); ?></div>
  <?php endif; ?> 

  <div class="row" style="margin-bottom: 15px;">
    <div class="col-md-8">
      <h3 style="margin:0; font-weight:800; color:#1b2559;">Work Progress % Dashboard</h3>
      <p style="margin:2px 0 0 0; color:#707eae; font-size:12px;">Real-time Progress Tracker, Notice of Award & Work Order Milestones</p>
    </div>
  </div>

  <div class="box box-success">
    <div class="box-body table-responsive">
      <table class="table table-bordered table-striped" style="font-size:12px;">
        <thead>
          <tr style="background:#28a745; color:#fff;">
            <th>Proposal No</th>
            <th>Project Title</th>
            <th>Client</th>
            <th>Completed Progress %</th>
            <th>Remaining Work %</th>
            <th>Status</th>
            <th>Remarks</th>
            <th>Notice of Award (NOA)</th>
            <th>Work Order Received</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($proposals)): foreach ($proposals as $p): ?>
            <tr>
              <td><b style="color:#298bbc;"><?php echo htmlspecialchars($p->proposal_no); ?></b></td>
              <td><?php echo htmlspecialchars($p->project_title); ?></td>
              <td><?php echo htmlspecialchars($p->client_name); ?></td>
              <td style="width:180px;">
                <div class="progress" style="height:18px; margin-bottom:2px;">
                  <div class="progress-bar progress-bar-success" style="width:<?php echo (float)$p->progress; ?>%;">
                    <?php echo (float)$p->progress; ?>%
                  </div>
                </div>
              </td>
              <td><b style="color:#dc3545;"><?php echo (float)$p->remaining_progress; ?>% Remaining</b></td>
              <td>
                <?php
                  $status_badge = 'default';
                  if ($p->status == 'In Progress') $status_badge = 'info';
                  else if ($p->status == 'Completed') $status_badge = 'success';
                  else if ($p->status == 'Submitted') $status_badge = 'primary';
                  else if ($p->status == 'Won') $status_badge = 'success';
                  else if ($p->status == 'Lost') $status_badge = 'danger';
                  else if ($p->status == 'Cancelled') $status_badge = 'warning';
                ?>
                <span class="label label-<?php echo $status_badge; ?>" style="font-size:11px; padding:4px 8px;"><?php echo htmlspecialchars($p->status); ?></span>
              </td>
              <?php
                $progress = !empty($p->progress_log) ? htmlspecialchars($p->progress_log) : '';
                $short_progress = $progress ? implode(' ', array_slice(explode(' ', $progress), 0, 2)) : '-';
              ?>
              <td style="cursor: pointer;" title="<?= $progress; ?>"> <?= $short_progress; ?> </td>
              <!-- Notice of Award (NOA) Status Badge -->
              <td>
                <?php
                  $noa_val = !empty($p->noa_status) ? $p->noa_status : 'Awaiting...';
                  $noa_badge = 'warning';
                  if ($noa_val == 'Approved / Received' || $noa_val == 'Approved') $noa_badge = 'success';
                  else if ($noa_val == 'Under Review') $noa_badge = 'info';
                  else if ($noa_val == 'Not Awarded') $noa_badge = 'danger';
                  else if ($noa_val == 'N/A') $noa_badge = 'default';
                ?>
                <span class="label label-<?php echo $noa_badge; ?>" style="font-size:11px; padding:4px 8px;"><?php echo htmlspecialchars($noa_val); ?></span>
              </td>
              <!-- Work Order Received Status Badge -->
              <td>
                <?php
                  $wo_val = !empty($p->work_order_status) ? $p->work_order_status : 'Awaiting...';
                  $wo_badge = 'warning';
                  if ($wo_val == 'Received') $wo_badge = 'success';
                  else if ($wo_val == 'In Process') $wo_badge = 'info';
                  else if ($wo_val == 'Not Received') $wo_badge = 'danger';
                  else if ($wo_val == 'N/A') $wo_badge = 'default';
                ?>
                <span class="label label-<?php echo $wo_badge; ?>" style="font-size:11px; padding:4px 8px;"><?php echo htmlspecialchars($wo_val); ?></span>
              </td>
              <td style="white-space:nowrap;">
                <a href="<?php echo site_url('admin/doc_submission/details/' . $p->id); ?>" class="btn btn-xs btn-info" title="View Full Details" style="display:inline-block; margin-right:2px;"><i class="fa fa-eye"></i> View</a>
                <button type="button" class="btn btn-xs btn-primary" data-toggle="modal" data-target="#modalProgress<?php echo $p->id; ?>" style="display:inline-block;"><i class="fa fa-edit"></i> Update</button>
              </td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="9" class="text-center text-muted">No proposal records found in database.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Render Modals Outside Table and Container to prevent clipping & backdrop bugs -->
<?php if (!empty($proposals)): foreach ($proposals as $p): ?>
  <div class="modal fade" id="modalProgress<?php echo $p->id; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel<?php echo $p->id; ?>">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header" style="background:#28a745; color:#fff;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff;"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="modalLabel<?php echo $p->id; ?>">Update Progress, Status & Milestones</h4>
        </div>
        <form action="<?php echo site_url('admin/doc_submission/update_progress'); ?>" method="post">
          <input type="hidden" name="proposal_id" value="<?php echo $p->id; ?>">
          <div class="modal-body">
            <p><b><?php echo htmlspecialchars($p->proposal_no); ?></b> — <?php echo htmlspecialchars($p->project_title); ?></p>

            <div class="form-group">
              <label>Progress Percent (0-100%)</label>
              <input type="number" min="0" max="100" step="1" name="progress" class="form-control input-sm" value="<?php echo (float)$p->progress; ?>" required>
            </div>

            <div class="form-group">
              <label>Proposal Status</label>
              <select name="status" class="form-control input-sm">
                <option value="Completed" <?php echo ($p->status == 'Completed') ? 'selected' : ''; ?>>Completed (100% Work Done)</option>
                <option value="Submitted" <?php echo ($p->status == 'Submitted') ? 'selected' : ''; ?>>Submitted (Sent to Client)</option>
                <option value="In Progress" <?php echo ($p->status == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                <option value="Draft" <?php echo ($p->status == 'Draft') ? 'selected' : ''; ?>>Draft</option>
                <option value="Won" <?php echo ($p->status == 'Won') ? 'selected' : ''; ?>>Won Contract</option>
                <option value="Lost" <?php echo ($p->status == 'Lost') ? 'selected' : ''; ?>>Lost</option>
                <option value="Cancelled" <?php echo ($p->status == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
              </select>
            </div>

            <!-- Notice of Award (NOA) Dropdown -->
            <div class="form-group">
              <label>Notice of Award (NOA)</label>
              <select name="noa_status" class="form-control input-sm">
                <?php $curr_noa = !empty($p->noa_status) ? $p->noa_status : 'Awaiting...'; ?>
                <option value="Awaiting..." <?php echo ($curr_noa == 'Awaiting...') ? 'selected' : ''; ?>>Awaiting...</option>
                <option value="Approved / Received" <?php echo ($curr_noa == 'Approved / Received' || $curr_noa == 'Approved') ? 'selected' : ''; ?>>Approved / Received</option>
                <option value="Under Review" <?php echo ($curr_noa == 'Under Review') ? 'selected' : ''; ?>>Under Review</option>
                <option value="Not Awarded" <?php echo ($curr_noa == 'Not Awarded') ? 'selected' : ''; ?>>Not Awarded</option>
                <option value="N/A" <?php echo ($curr_noa == 'N/A') ? 'selected' : ''; ?>>N/A</option>
              </select>
            </div>

            <!-- Work Order Received Dropdown -->
            <div class="form-group">
              <label>Work Order Received</label>
              <select name="work_order_status" class="form-control input-sm">
                <?php $curr_wo = !empty($p->work_order_status) ? $p->work_order_status : 'Awaiting...'; ?>
                <option value="Awaiting..." <?php echo ($curr_wo == 'Awaiting...') ? 'selected' : ''; ?>>Awaiting...</option>
                <option value="Received" <?php echo ($curr_wo == 'Received') ? 'selected' : ''; ?>>Received</option>
                <option value="In Process" <?php echo ($curr_wo == 'In Process') ? 'selected' : ''; ?>>In Process</option>
                <option value="Not Received" <?php echo ($curr_wo == 'Not Received') ? 'selected' : ''; ?>>Not Received</option>
                <option value="N/A" <?php echo ($curr_wo == 'N/A') ? 'selected' : ''; ?>>N/A</option>
              </select>
            </div>

            <div class="form-group">
              <label>Remarks</label>
              <textarea name="remarks" class="form-control input-sm" rows="2"></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 0 !important;">
              <label style="color:#d97706;"><i class="fa fa-exclamation-triangle"></i> Proposal Issue / Blockage (Optional)</label>
              <textarea name="proposal_issue" class="form-control input-sm" rows="2" placeholder="Specify any issues or details encountered at this progress stage..."></textarea>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-success btn-sm"><i class="fa fa-save"></i> Save Progress & Milestones</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; endif; ?>
