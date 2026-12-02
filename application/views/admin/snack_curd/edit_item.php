<?php
/* Snack Edit Item View */
$session = $this->session->userdata('username');
$get_animate = $this->Xin_model->get_content_animate();

$it_category = 'snack';
if (!empty($item->category)) {
  $it_category = $item->category;
}

$it_unit = 'Piece';
if (!empty($item->unit)) {
  $it_unit = $item->unit;
}

$it_unit_price = '0.00';
if (isset($item->unit_price)) {
  $it_unit_price = $item->unit_price;
}

$it_total_price = '0.00';
if (isset($item->total_price)) {
  $it_total_price = $item->total_price;
}

$it_order_level = 5;
if (isset($item->order_level)) {
  $it_order_level = $item->order_level;
}
?>

<div class="row <?php echo $get_animate; ?>">
  <div class="col-md-12">
    <div class="box box-warning" style="border-top-color: #d97706; border-radius: 6px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
      <div class="box-header with-border" style="padding: 12px 15px;">
        <h3 class="box-title" style="font-weight: 700; color: #0f172a; float: left; margin-top: 3px;">
          <i class="fa fa-pencil" style="color: #d97706;"></i> Edit Snack Item #<?php echo $item->id; ?>
        </h3>
        <div class="box-tools pull-right">
          <a href="<?php echo site_url('admin/snack_curd/items'); ?>" class="btn btn-default btn-sm" style="border-radius: 4px; font-weight: 600;">
            <i class="fa fa-arrow-left"></i> Back to Items
          </a>
        </div>
      </div>

      <!-- Flash Messages -->
      <?php if ($this->session->flashdata('error')) { ?>
        <div class="alert alert-danger alert-dismissible" style="margin: 15px;">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
          <i class="icon fa fa-ban"></i> <?php echo $this->session->flashdata('error'); ?>
        </div>
      <?php } ?>

      <form action="<?php echo site_url('admin/snack_curd/update_item'); ?>" method="post" enctype="multipart/form-data" id="edit_item_form">
        <input type="hidden" name="id" value="<?php echo $item->id; ?>">
        <!-- Hidden Fixed Category & Unit -->
        <input type="hidden" name="category" value="<?php echo htmlspecialchars($it_category); ?>">
        <input type="hidden" name="unit" value="<?php echo htmlspecialchars($it_unit); ?>">

        <div class="box-body" style="padding: 20px;">
          <div class="row">
            <!-- Item Name -->
            <div class="col-md-12">
              <div class="form-group">
                <label style="font-weight: 600; color: #334155;">Item Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($item->name); ?>" required style="border-radius: 4px;">
              </div>
            </div>
          </div>

          <div class="row">
            <!-- Total Pieces (Quantity) -->
            <div class="col-md-4">
              <div class="form-group">
                <label style="font-weight: 600; color: #334155;">Pieces (Quantity) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input type="number" step="1" min="1" name="amount" id="pieces_input" class="form-control" value="<?php echo htmlspecialchars((int)$item->amount); ?>" required style="border-radius: 4px 0 0 4px;">
                  <span class="input-group-addon" style="background: #f1f5f9; color: #475569; font-weight: 600;">Pcs</span>
                </div>
              </div>
            </div>

            <!-- Unit Price (Per Piece) -->
            <div class="col-md-4">
              <div class="form-group">
                <label style="font-weight: 600; color: #334155;">Unit Price (Per Piece) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-addon" style="background: #f1f5f9; color: #475569; font-weight: 600;">৳</span>
                  <input type="number" step="0.01" min="0" name="unit_price" id="unit_price_input" class="form-control" value="<?php echo htmlspecialchars($it_unit_price); ?>" required style="border-radius: 0 4px 4px 0;">
                </div>
              </div>
            </div>

            <!-- Total Price -->
            <div class="col-md-4">
              <div class="form-group">
                <label style="font-weight: 600; color: #d97706;">Total Price <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-addon" style="background: #fef3c7; color: #d97706; font-weight: 700;">৳</span>
                  <input type="number" step="0.01" min="0" name="total_price" id="total_price_input" class="form-control" value="<?php echo htmlspecialchars($it_total_price); ?>" required style="border-radius: 0 4px 4px 0; font-weight: 700; color: #b45309; background: #fffbeb;">
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <!-- Date -->
            <div class="col-md-4">
              <div class="form-group">
                <label style="font-weight: 600; color: #334155;">Entry Date <span class="text-danger">*</span></label>
                <input type="date" name="date" class="form-control" value="<?php echo htmlspecialchars($item->date); ?>" required style="border-radius: 4px;">
              </div>
            </div>

            <!-- Order Level (Notification limit) -->
            <div class="col-md-4">
              <div class="form-group">
                <label style="font-weight: 600; color: #334155;">Order Level (Notification Limit) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input type="number" step="1" min="0" name="order_level" class="form-control" value="<?php echo htmlspecialchars($it_order_level); ?>" required style="border-radius: 4px 0 0 4px;">
                  <span class="input-group-addon" style="background: #f1f5f9; color: #475569; font-weight: 600;">Pcs</span>
                </div>
              </div>
            </div>

            <!-- Status -->
            <div class="col-md-4">
              <div class="form-group">
                <label style="font-weight: 600; color: #334155;">Status</label>
                <select name="status" class="form-control" style="border-radius: 4px;">
                  <option value="1" <?php if ($item->status == 1) { echo 'selected'; } ?>>Active</option>
                  <option value="0" <?php if ($item->status == 0) { echo 'selected'; } ?>>Inactive</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <div class="box-footer" style="background: #f1f5f9; text-align: right; border-bottom-left-radius: 6px; border-bottom-right-radius: 6px; padding: 15px;">
          <a href="<?php echo site_url('admin/snack_curd/items'); ?>" class="btn btn-default" style="border-radius: 4px; margin-right: 5px;">Cancel</a>
          <button type="submit" class="btn btn-warning" style="background-color: #d97706; border-color: #d97706; color: #fff; border-radius: 4px; font-weight: 600;">
            <i class="fa fa-refresh"></i> Update Item
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  // Real-time calculation: Total Price = Pieces * Unit Price
  var piecesInput = document.getElementById("pieces_input");
  var unitPriceInput = document.getElementById("unit_price_input");
  var totalPriceInput = document.getElementById("total_price_input");

  function calculateTotal() {
    var pcs = parseFloat(piecesInput.value) || 0;
    var unitPrice = parseFloat(unitPriceInput.value) || 0;
    if (pcs > 0 && unitPrice >= 0) {
      totalPriceInput.value = (pcs * unitPrice).toFixed(2);
    }
  }

  if (piecesInput && unitPriceInput) {
    piecesInput.addEventListener("input", calculateTotal);
    unitPriceInput.addEventListener("input", calculateTotal);
  }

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
