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
      <h3 style="margin:0; font-weight:800; color:#1b2559;">Docs & Notice Management</h3>
      <p style="margin:2px 0 0 0; color:#707eae; font-size:12px;">Tender Notices, Schedules, Technical/Financial Documents & Notice Files</p>
    </div>
    <div class="col-md-4 text-right">
      <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalUploadDocument">
        <i class="fa fa-upload"></i> Upload Notice / Document
      </button>
    </div>
  </div>

  <div class="box box-purple" style="border-top-color:#6f42c1;">
    <div class="box-body table-responsive">
      <table class="table table-bordered table-striped" style="font-size:12px;">
        <thead>
          <tr style="background:#6f42c1; color:#fff;">
            <th>Proposal No</th>
            <th>Project Title</th>
            <th>Document Type</th>
            <th>File Name</th>
            <th>Size</th>
            <th>Uploaded By</th>
            <th>Uploaded Date</th>
            <th style="text-align:center; min-width:140px;">Actions / Download</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($documents)): foreach ($documents as $d): ?>
            <tr>
              <td><b style="color:#298bbc;"><?php echo htmlspecialchars($d->proposal_no); ?></b></td>
              <td><?php echo htmlspecialchars($d->project_title); ?></td>
              <td><span class="label label-primary"><?php echo htmlspecialchars($d->document_type); ?></span></td>
              <td><b><?php echo htmlspecialchars($d->original_name ?: $d->file_name); ?></b></td>
              <td><?php echo number_format($d->file_size / 1024, 2); ?> KB</td>
              <td><?php echo htmlspecialchars($d->first_name . ' ' . $d->last_name); ?></td>
              <td><?php echo date('d M Y, h:i A', strtotime($d->uploaded_at)); ?></td>
              <td class="text-center" style="white-space:nowrap;">
                <a href="<?php echo base_url('uploads/documents/' . $d->file_name); ?>" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-download"></i> Download</a>
                <a href="<?php echo site_url('admin/doc_submission/delete_document/' . $d->id); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Are you sure you want to delete this notice/document file?');"><i class="fa fa-trash"></i> Delete</a>
              </td>
            </tr>
          <?php endforeach; else: ?>
            <tr><td colspan="8" class="text-center text-muted">No document files uploaded in database.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Upload Document -->
<div class="modal fade" id="modalUploadDocument" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background:#6f42c1; color:#fff;">
        <button type="button" class="close" data-dismiss="modal" style="color:#fff;"><span>&times;</span></button>
        <h4 class="modal-title">Upload Proposal Document / Notice</h4>
      </div>
      <?php echo form_open_multipart('admin/doc_submission/upload_document'); ?>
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
            <label>Document Category</label>
            <select name="document_type" class="form-control input-sm">
              <option value="Notice">Notice</option>
              <option value="Schedule">Schedule</option>
              <option value="EOI">EOI</option>
              <option value="RFP">RFP</option>
              <option value="Technical">Technical Proposal</option>
              <option value="Financial">Financial Proposal</option>
              <option value="Presentation">Presentation</option>
              <option value="Image">Image</option>
              <option value="Other">Other</option>
            </select>
          </div>
          <div class="form-group">
            <label>Choose File (PDF, DOCX, XLSX, ZIP) <span class="text-danger">*</span></label>
            <input type="file" name="file" class="form-control input-sm" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary btn-sm" style="background:#6f42c1; border-color:#6f42c1;"><i class="fa fa-upload"></i> Upload File</button>
        </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>
