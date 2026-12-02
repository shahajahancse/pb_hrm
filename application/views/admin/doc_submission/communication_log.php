<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<link rel="stylesheet" href="<?php echo base_url(); ?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
<style>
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

  <div class="row" style="margin-bottom: 15px;">
    <div class="col-md-8">
      <h3 style="margin:0; font-weight:800; color:#1b2559;">Communication & Follow-up Log</h3>
      <p style="margin:2px 0 0 0; color:#707eae; font-size:12px;">Internal Notes, Client Meetings, Call Records, Emails & Daily Follow-ups</p>
    </div>
    <div class="col-md-4 text-right">
      <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalAddLog">
        <i class="fa fa-commenting"></i> Add Log / Follow-up Note
      </button>
    </div>
  </div>

  <div class="box box-warning">
    <div class="box-body table-responsive">
      <table class="table table-bordered table-striped" style="font-size:12px;">
        <thead>
          <tr style="background:#fd7e14; color:#fff;">
            <th>Date & Time</th>
            <th>Proposal No</th>
            <th>Project Title</th>
            <th>Log Type</th>
            <th>User</th>
            <th>Comments / Follow-up Note</th>
            <th>Next Follow-up Date</th>
            <th style="width:110px; text-align:center;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($comments)): foreach ($comments as $c): ?>
            <tr>
              <td><?php echo date('d M Y, h:i A', strtotime($c->created_at)); ?></td>
              <td><b style="color:#298bbc;"><?php echo htmlspecialchars($c->proposal_no); ?></b></td>
              <td><?php echo htmlspecialchars($c->project_title); ?></td>
              <td><span class="label label-info"><?php echo htmlspecialchars($c->comment_type); ?></span></td>
              <td><b><?php echo htmlspecialchars($c->first_name . ' ' . $c->last_name); ?></b></td>
              <td><?php echo nl2br(htmlspecialchars($c->comments)); ?></td>
              <td>
                <?php if ($c->next_followup_date): ?>
                  <b style="color:#28a745;"><?php echo date('d M Y', strtotime($c->next_followup_date)); ?></b>
                <?php else: ?>
                  <span class="text-muted">—</span>
                <?php endif; ?>
              </td>
              <td class="text-center" style="white-space:nowrap;">
                <button type="button" class="btn btn-xs btn-warning btn-edit-comment" 
                  data-id="<?php echo $c->id; ?>" 
                  data-proposal_id="<?php echo $c->proposal_id; ?>" 
                  data-comment_type="<?php echo htmlspecialchars($c->comment_type); ?>" 
                  data-comments="<?php echo htmlspecialchars($c->comments); ?>" 
                  data-next_followup_date="<?php echo $c->next_followup_date; ?>">
                  <i class="fa fa-pencil"></i> Edit
                </button>
                <a href="<?php echo site_url('admin/doc_submission/delete_comment/' . $c->id); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Are you sure you want to delete this communication log?');">
                  <i class="fa fa-trash"></i> Delete
                </a>
              </td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="8" class="text-center text-muted">No communication / follow-up notes found in database.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Add Communication Log -->
<div class="modal fade" id="modalAddLog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background:#fd7e14; color:#fff;">
        <button type="button" class="close" data-dismiss="modal" style="color:#fff;"><span>&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-commenting"></i> Add Follow-up / Communication Log</h4>
      </div>
      <form action="<?php echo site_url('admin/doc_submission/save_comment'); ?>" method="post">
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
          <div class="form-group">
            <label>Comment / Log Type</label>
            <select name="comment_type" class="form-control input-sm">
              <option value="Internal">Internal</option>
              <option value="Client">Client</option>
              <option value="Meeting">Meeting</option>
              <option value="Email">Email</option>
              <option value="Phone">Phone</option>
              <option value="Follow-up">Follow-up</option>
            </select>
          </div>
          <div class="form-group">
            <label>Follow-up Comments / Notes <span class="text-danger">*</span></label>
            <textarea name="comments" class="form-control input-sm" rows="3" required placeholder="Enter follow-up details..."></textarea>
          </div>
          <div class="form-group">
            <label>Next Follow-up Date</label>
            <input type="date" name="next_followup_date" class="form-control input-sm">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-warning btn-sm"><i class="fa fa-save"></i> Save Log</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Communication Log -->
<div class="modal fade" id="modalEditLog" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background:#f39c12; color:#fff;">
        <button type="button" class="close" data-dismiss="modal" style="color:#fff;"><span>&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-edit"></i> Edit Communication / Follow-up Log</h4>
      </div>
      <form action="<?php echo site_url('admin/doc_submission/save_comment'); ?>" method="post">
        <input type="hidden" name="id" id="edit_comment_id">
        <div class="modal-body" style="font-size:12px;">
          <div class="form-group">
            <label>Select Proposal <span class="text-danger">*</span></label>
            <select name="proposal_id" id="edit_proposal_id" class="form-control input-sm" required>
              <option value="">Select Proposal</option>
              <?php if (!empty($proposals)): foreach ($proposals as $p): ?>
                <option value="<?php echo $p->id; ?>"><?php echo $p->proposal_no . ' — ' . $p->project_title; ?></option>
              <?php endforeach; endif; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Comment / Log Type</label>
            <select name="comment_type" id="edit_comment_type" class="form-control input-sm">
              <option value="Internal">Internal</option>
              <option value="Client">Client</option>
              <option value="Meeting">Meeting</option>
              <option value="Email">Email</option>
              <option value="Phone">Phone</option>
              <option value="Follow-up">Follow-up</option>
            </select>
          </div>
          <div class="form-group">
            <label>Follow-up Comments / Notes <span class="text-danger">*</span></label>
            <textarea name="comments" id="edit_comments" class="form-control input-sm" rows="3" required placeholder="Enter follow-up details..."></textarea>
          </div>
          <div class="form-group">
            <label>Next Follow-up Date</label>
            <input type="date" name="next_followup_date" id="edit_next_followup_date" class="form-control input-sm">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-warning btn-sm"><i class="fa fa-save"></i> Update Log</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  $(document).ready(function() {
    $('.btn-edit-comment').on('click', function() {
      var id = $(this).data('id');
      var proposalId = $(this).data('proposal_id');
      var commentType = $(this).data('comment_type');
      var comments = $(this).data('comments');
      var nextDate = $(this).data('next_followup_date');

      $('#edit_comment_id').val(id);
      $('#edit_proposal_id').val(proposalId);
      $('#edit_comment_type').val(commentType);
      $('#edit_comments').val(comments);
      $('#edit_next_followup_date').val(nextDate);

      $('#modalEditLog').modal('show');
    });
  });
</script>
