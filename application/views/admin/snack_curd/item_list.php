<?php
/* Snack Items Listing View */
$session = $this->session->userdata('username');
$get_animate = $this->Xin_model->get_content_animate();

$filter_search = '';
if (isset($filters['search'])) {
    $filter_search = $filters['search'];
}
$filter_status = '';
if (isset($filters['status'])) {
    $filter_status = $filters['status'];
}
$filter_date_from = '';
if (isset($filters['date_from'])) {
    $filter_date_from = $filters['date_from'];
}
$filter_date_to = '';
if (isset($filters['date_to'])) {
    $filter_date_to = $filters['date_to'];
}
if (!isset($role_resources_ids)) {
  $role_resources_ids = $this->Xin_model->user_role_resource();
}
if (!isset($user_role_id)) {
  $session_val = $this->session->userdata('username');
  $u_info = $this->Xin_model->read_user_info($session_val['user_id']);
  $user_role_id = $u_info[0]->user_role_id;
}
?>

<div class="row <?php echo $get_animate; ?>">
  <div class="col-md-12">
    <!-- Action Header -->
    <div class="box box-primary" style="border-top-color: #0284c7; border-radius: 6px;">
      <div class="box-header with-border" style="padding: 12px 15px;">
        <h3 class="box-title" style="font-weight: 700; color: #000000; float: left; margin-top: 3px;"><i class="fa fa-list" style="color: #0284c7;"></i> Snack Items Listing</h3>
        <div class="box-tools pull-right">
          <a href="<?php echo site_url('admin/snack_curd/dashboard'); ?>" class="btn btn-default btn-sm" style="border-radius: 4px; font-weight: 600; margin-right: 5px;">
            <i class="fa fa-dashboard"></i> Dashboard
          </a>
          <?php if (in_array('12102', $role_resources_ids) || $user_role_id == 1) { ?>
            <a href="<?php echo site_url('admin/snack_curd/add_item'); ?>" class="btn btn-primary btn-sm" style="border-radius: 4px; font-weight: 600; background-color: #0284c7; border-color: #0284c7; color: #fff; margin-right: 5px;">
              <i class="fa fa-plus-circle"></i> Add New Item
            </a>
          <?php } ?>
          <?php if (in_array('12105', $role_resources_ids) || $user_role_id == 1) { ?>
            <a href="<?php echo site_url('admin/snack_curd/reports'); ?>" class="btn btn-success btn-sm" style="border-radius: 4px; font-weight: 600; background-color: #16a34a; border-color: #16a34a; color: #fff;">
              <i class="fa fa-bar-chart"></i> Reports
            </a>
          <?php } ?>
        </div>
      </div>
      
      <!-- Filter Form -->
      <div class="box-body" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 15px;">
        <form method="get" action="<?php echo site_url('admin/snack_curd/items'); ?>" id="filter_form">
          <div class="row">
            <div class="col-md-4 col-sm-6">
              <div class="form-group">
                <label style="font-size: 12px; color: #000000; font-weight: 600;">Search Item Name</label>
                <input type="text" name="search" class="form-control input-sm" placeholder="Enter keyword..." value="<?php echo htmlspecialchars($filter_search); ?>">
              </div>
            </div>
            <div class="col-md-3 col-sm-6">
              <div class="form-group">
                <label style="font-size: 12px; color: #000000; font-weight: 600;">Status</label>
                <select name="status" class="form-control input-sm">
                  <option value="">-- All Status --</option>
                  <option value="1" <?php if (isset($filters['status']) && $filters['status'] === '1') { echo 'selected'; } ?>>Active</option>
                  <option value="0" <?php if (isset($filters['status']) && $filters['status'] === '0') { echo 'selected'; } ?>>Inactive</option>
                </select>
              </div>
            </div>
            <div class="col-md-5 col-sm-12">
              <div class="form-group">
                <label style="font-size: 12px; color: #000000; font-weight: 600;">Date Range</label>
                <div class="input-group">
                  <input type="date" name="date_from" class="form-control input-sm" value="<?php echo htmlspecialchars($filter_date_from); ?>">
                  <span class="input-group-addon" style="padding: 2px 6px; font-size: 11px;">to</span>
                  <input type="date" name="date_to" class="form-control input-sm" value="<?php echo htmlspecialchars($filter_date_to); ?>">
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12 text-right">
              <button type="submit" class="btn btn-primary btn-sm" style="background-color: #0284c7; border-color: #0284c7; color: #fff;">
                <i class="fa fa-filter"></i> Apply Filters
              </button>
              <a href="<?php echo site_url('admin/snack_curd/items'); ?>" class="btn btn-default btn-sm">
                <i class="fa fa-refresh"></i> Reset
              </a>
            </div>
          </div>
        </form>
      </div>

      <!-- Flash Messages -->
      <?php if ($this->session->flashdata('success')) { ?>
        <div class="alert alert-success alert-dismissible" style="margin: 15px;">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <i class="icon fa fa-check"></i> <?php echo $this->session->flashdata('success'); ?>
        </div>
      <?php } ?>
      <?php if ($this->session->flashdata('error')) { ?>
        <div class="alert alert-danger alert-dismissible" style="margin: 15px;">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <i class="icon fa fa-ban"></i> <?php echo $this->session->flashdata('error'); ?>
        </div>
      <?php } ?>

      <!-- Data Table -->
      <div class="box-body table-responsive">
        <table class="table table-bordered table-striped table-hover" id="xin_table" style="font-size: 13px;">
          <thead>
            <tr style="background: #f1f5f9; color: #000000;">
              <th width="5%" class="text-center" style="color: #000000; font-weight: 700;">SL</th>
              <th width="28%" style="color: #000000; font-weight: 700;">Item Name</th>
              <th width="14%" class="text-center" style="color: #000000; font-weight: 700;">Pieces (Qty)</th>
              <th width="14%" class="text-right" style="color: #000000; font-weight: 700;">Unit Price</th>
              <th width="14%" class="text-right" style="color: #000000; font-weight: 700;">Total Price</th>
              <th width="12%" class="text-center" style="color: #000000; font-weight: 700;">Date</th>
              <th width="8%" class="text-center" style="color: #000000; font-weight: 700;">Status</th>
              <th width="10%" class="text-center" style="color: #000000; font-weight: 700; white-space: nowrap;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($items)) { ?>
              <?php $sl = 1; foreach ($items as $item) {
                if ($item->total_price > 0) {
                  $tot_p = $item->total_price;
                } else {
                  $tot_p = $item->amount * $item->unit_price;
                }
              ?>
                <tr>
                  <td class="text-center" style="color: #000000;"><?php echo $sl++; ?></td>
                  <td>
                    <strong style="color: #000000; font-size: 14px;"><?php echo htmlspecialchars($item->name); ?></strong>
                  </td>
                  <td class="text-center">
                    <span class="badge" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-weight: 700; font-size: 12px; padding: 5px 10px;">
                      <?php echo (int)$item->amount; ?> Pcs
                    </span>
                  </td>
                  <td class="text-right" style="color: #000000;">
                    <strong style="color: #000000;">৳ <?php echo number_format($item->unit_price, 2); ?></strong>
                  </td>
                  <td class="text-right">
                    <strong style="font-size: 14px; color: #000000;">৳ <?php echo number_format($tot_p, 2); ?></strong>
                  </td>
                  <td class="text-center" style="color: #000000;">
                    <i class="fa fa-calendar text-muted"></i> <?php echo date('d-m-Y', strtotime($item->date)); ?>
                  </td>
                  <td class="text-center">
                    <?php if ($item->status == 1) { ?>
                      <span class="label label-success" style="background: #16a34a; padding: 4px 8px;">Active</span>
                    <?php } else { ?>
                      <span class="label label-danger" style="background: #dc2626; padding: 4px 8px;">Inactive</span>
                    <?php } ?>
                  </td>
                  <td class="text-center" style="white-space: nowrap;">
                    <div style="display: inline-flex; align-items: center; justify-content: center; gap: 4px;">
                      <button type="button" class="btn btn-default btn-xs btn-view-item" data-id="<?php echo $item->id; ?>" title="View Details" style="border-radius: 4px; padding: 3px 8px;">
                        <i class="fa fa-eye text-info"></i>
                      </button>
                      <?php if (in_array('12103', $role_resources_ids) || $user_role_id == 1) { ?>
                        <a href="<?php echo site_url('admin/snack_curd/edit_item/' . $item->id); ?>" class="btn btn-default btn-xs" title="Edit Item" style="border-radius: 4px; padding: 3px 8px;">
                          <i class="fa fa-pencil text-warning"></i>
                        </a>
                      <?php } ?>
                      <?php if (in_array('12104', $role_resources_ids) || $user_role_id == 1) { ?>
                        <a href="<?php echo site_url('admin/snack_curd/delete_item/' . $item->id); ?>" class="btn btn-default btn-xs" title="Delete Item" onclick="return confirm('Are you sure you want to delete this record?');" style="border-radius: 4px; padding: 3px 8px;">
                          <i class="fa fa-trash text-danger"></i>
                        </a>
                      <?php } ?>
                    </div>
                  </td>
                </tr>
              <?php } ?>
            <?php } else { ?>
              <tr>
                <td colspan="8" class="text-center" style="color: #000000; padding: 25px;">
                  <i class="fa fa-info-circle fa-2x text-muted"></i><br/>No snack item records found matching your filters.
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Container for Item Details -->
<div class="modal fade" id="viewItemModal" tabindex="-1" role="dialog" aria-labelledby="viewItemModalLabel">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content" style="border-radius: 8px; overflow: hidden;" id="view_item_modal_body">
      <!-- AJAX content loaded here -->
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  // Modal View Handler
  var viewButtons = document.querySelectorAll(".btn-view-item");
  viewButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      var itemId = this.getAttribute("data-id");
      var modalBody = document.getElementById("view_item_modal_body");
      modalBody.innerHTML = '<div class="text-center p-5" style="padding: 40px;"><i class="fa fa-spinner fa-spin fa-2x text-primary"></i><p style="margin-top: 10px;">Loading details...</p></div>';
      $('#viewItemModal').modal('show');

      fetch('<?php echo site_url("admin/snack_curd/view_details_ajax"); ?>?id=' + itemId)
        .then(function(res) { return res.json(); })
        .then(function(data) {
          if (data.status) {
            modalBody.innerHTML = data.html;
          } else {
            modalBody.innerHTML = '<div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Error</h4></div><div class="modal-body"><p class="text-danger">' + (data.message || 'Item details could not be retrieved.') + '</p></div>';
          }
        })
        .catch(function(err) {
          modalBody.innerHTML = '<div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title">Error</h4></div><div class="modal-body"><p class="text-danger">An error occurred while fetching details.</p></div>';
        });
    });
  });

  // Auto-hide Flash Alert Messages after 3 seconds (3000ms)
  setTimeout(function() {
    var alerts = document.querySelectorAll(".alert-dismissible");
    alerts.forEach(function(alertEl) {
      alertEl.style.transition = "opacity 0.6s ease-out";
      alertEl.style.opacity = "0";
      setTimeout(function() {
        if (alertEl && alertEl.parentNode) {
          alertEl.style.display = "none";
        }
      }, 600);
    });
  }, 3000);
});
</script>
