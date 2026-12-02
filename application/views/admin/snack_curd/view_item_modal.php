<?php
/* Snack Item Detail Modal Content View */
$item_tot_price = $item->amount * $item->unit_price;
if ($item->total_price > 0) {
    $item_tot_price = $item->total_price;
}

$creator_str = 'User #' . $item->created_by;
if (!empty($item->creator_name)) {
    $creator_str = htmlspecialchars($item->creator_name);
}

$updater_str = 'N/A';
if (!empty($item->updater_name)) {
    $updater_str = htmlspecialchars($item->updater_name);
} else if (!empty($item->updated_by)) {
    $updater_str = 'User #' . $item->updated_by;
}

$updated_at_str = 'N/A';
if (!empty($item->updated_at)) {
    $updated_at_str = date('d M Y, h:i A', strtotime($item->updated_at));
}
?>
<div class="modal-header" style="background: #0284c7; color: #ffffff; padding: 15px 20px;">
  <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.9;">
    <span aria-hidden="true">&times;</span>
  </button>
  <h4 class="modal-title" style="font-weight: 700;">
    <i class="fa fa-info-circle"></i> Item Details — <?php echo htmlspecialchars($item->name); ?>
  </h4>
</div>

<div class="modal-body" style="padding: 20px; background: #fafafa;">
  <div class="row">
    <!-- Picture Preview Column -->
    <div class="col-md-4 text-center" style="margin-bottom: 15px;">
      <div style="background: #fff; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <?php if (!empty($item->picture) && file_exists('./uploads/snack_curd/' . $item->picture)) { ?>
          <img src="<?php echo base_url('uploads/snack_curd/' . $item->picture); ?>" class="img-responsive img-thumbnail" style="max-height: 180px; width: 100%; object-fit: cover; border-radius: 6px;" />
        <?php } else { ?>
          <div style="padding: 30px 10px; color: #94a3b8; background: #f1f5f9; border-radius: 6px;">
            <i class="fa fa-picture-o fa-3x"></i>
            <p style="margin-top: 8px; font-size: 12px;">No picture uploaded</p>
          </div>
        <?php } ?>
      </div>
    </div>

    <!-- Main Attributes Column -->
    <div class="col-md-8">
      <table class="table table-bordered table-striped" style="font-size: 13px; background: #ffffff; border-radius: 6px; overflow: hidden;">
        <tr>
          <th width="35%" style="background: #f1f5f9; color: #475569;">Item ID</th>
          <td>#<?php echo $item->id; ?></td>
        </tr>
        <tr>
          <th style="background: #f1f5f9; color: #475569;">Item Name</th>
          <td><strong style="color: #0f172a; font-size: 14px;"><?php echo htmlspecialchars($item->name); ?></strong></td>
        </tr>
        <tr>
          <th style="background: #f1f5f9; color: #475569;">Total Pieces</th>
          <td>
            <span class="badge" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-weight: 700; font-size: 13px; padding: 4px 10px;">
              <?php echo (int)$item->amount; ?> Pcs
            </span>
          </td>
        </tr>
        <tr>
          <th style="background: #f1f5f9; color: #475569;">Unit Price (Per Piece)</th>
          <td><strong style="color: #334155; font-size: 14px;">৳ <?php echo number_format($item->unit_price, 2); ?></strong></td>
        </tr>
        <tr>
          <th style="background: #f1f5f9; color: #475569;">Total Price</th>
          <td>
            <strong style="color: #0284c7; font-size: 16px;">৳ <?php echo number_format($item_tot_price, 2); ?></strong>
          </td>
        </tr>
        <tr>
          <th style="background: #f1f5f9; color: #475569;">Entry Date</th>
          <td><i class="fa fa-calendar text-muted"></i> <?php echo date('d M Y', strtotime($item->date)); ?></td>
        </tr>
        <tr>
          <th style="background: #f1f5f9; color: #475569;">Status</th>
          <td>
            <?php if ($item->status == 1) { ?>
              <span class="label label-success" style="background: #16a34a;">Active</span>
            <?php } else { ?>
              <span class="label label-danger" style="background: #dc2626;">Inactive</span>
            <?php } ?>
          </td>
        </tr>
      </table>
    </div>
  </div>

  <!-- Audit Log Information Card -->
  <div class="row" style="margin-top: 10px;">
    <div class="col-md-12">
      <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; font-size: 12px; color: #64748b;">
        <h5 style="margin-top: 0; font-weight: 700; color: #334155; font-size: 12px;"><i class="fa fa-history"></i> Audit Trail</h5>
        <div class="row">
          <div class="col-sm-6">
            <strong>Created By:</strong> <?php echo $creator_str; ?><br/>
            <strong>Created At:</strong> <?php echo date('d M Y, h:i A', strtotime($item->created_at)); ?>
          </div>
          <div class="col-sm-6">
            <strong>Last Updated By:</strong> <?php echo $updater_str; ?><br/>
            <strong>Last Updated At:</strong> <?php echo $updated_at_str; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal-footer" style="background: #f1f5f9; padding: 12px 20px;">
  <a href="<?php echo site_url('admin/snack_curd/edit_item/' . $item->id); ?>" class="btn btn-warning btn-sm" style="border-radius: 4px; font-weight: 600; background-color: #d97706; border-color: #d97706;">
    <i class="fa fa-pencil"></i> Edit Item
  </a>
  <button type="button" class="btn btn-default btn-sm" data-dismiss="modal" style="border-radius: 4px;">Close</button>
</div>
