<?php
/* Snack Add Item View */
$session = $this->session->userdata('username');
$get_animate = $this->Xin_model->get_content_animate();
?>

<div class="row <?php echo $get_animate; ?>">
  <div class="col-md-12">
    <div class="box box-primary" style="border-top-color: #0284c7; border-radius: 6px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
      <div class="box-header with-border" style="padding: 12px 15px;">
        <h3 class="box-title" style="font-weight: 700; color: #000000; float: left; margin-top: 3px;">
          <i class="fa fa-plus-circle" style="color: #0284c7;"></i> Add New Snack Item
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

      <form action="<?php echo site_url('admin/snack_curd/save_item'); ?>" method="post" enctype="multipart/form-data" id="add_item_form">
        <!-- Hidden Fixed Category & Unit -->
        <input type="hidden" name="category" value="snack">
        <input type="hidden" name="unit" value="Piece">

        <div class="box-body" style="padding: 20px;">
          <div class="row">
            <!-- Item Name -->
            <div class="col-md-12">
              <div class="form-group">
                <label style="font-weight: 600; color: #000000;">Item Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" placeholder="e.g. EnergyPlus Biscuits, Singara, Cake..." required style="border-radius: 4px; color: #000000;">
              </div>
            </div>
          </div>

          <div class="row">
            <!-- Total Pieces (Quantity) -->
            <div class="col-md-4">
              <div class="form-group">
                <label style="font-weight: 600; color: #000000;">Pieces (Quantity) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input type="number" step="1" min="1" name="amount" id="pieces_input" class="form-control" placeholder="0" required style="border-radius: 4px 0 0 4px; color: #000000;">
                  <span class="input-group-addon" style="background: #f1f5f9; color: #000000; font-weight: 600;">Pcs</span>
                </div>
              </div>
            </div>

            <!-- Unit Price (Per Piece) -->
            <div class="col-md-4">
              <div class="form-group">
                <label style="font-weight: 600; color: #000000;">Unit Price (Per Piece) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-addon" style="background: #f1f5f9; color: #000000; font-weight: 600;">৳</span>
                  <input type="number" step="0.01" min="0" name="unit_price" id="unit_price_input" class="form-control" placeholder="0.00" required style="border-radius: 0 4px 4px 0; color: #000000;">
                </div>
              </div>
            </div>

            <!-- Total Price -->
            <div class="col-md-4">
              <div class="form-group">
                <label style="font-weight: 600; color: #000000;">Total Price <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-addon" style="background: #e0f2fe; color: #0284c7; font-weight: 700;">৳</span>
                  <input type="number" step="0.01" min="0" name="total_price" id="total_price_input" class="form-control" placeholder="0.00" required style="border-radius: 0 4px 4px 0; font-weight: 700; color: #0284c7; background: #f0f9ff;">
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <!-- Date -->
            <div class="col-md-4">
              <div class="form-group">
                <label style="font-weight: 600; color: #000000;">Entry Date <span class="text-danger">*</span></label>
                <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required style="border-radius: 4px; color: #000000;">
              </div>
            </div>

            <!-- Order Level (Notification limit) -->
            <div class="col-md-4">
              <div class="form-group">
                <label style="font-weight: 600; color: #000000;">Order Level (Notification Limit) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input type="number" step="1" min="0" name="order_level" class="form-control" value="5" required style="border-radius: 4px 0 0 4px; color: #000000;">
                  <span class="input-group-addon" style="background: #f1f5f9; color: #000000; font-weight: 600;">Pcs</span>
                </div>
              </div>
            </div>

            <!-- Status -->
            <div class="col-md-4">
              <div class="form-group">
                <label style="font-weight: 600; color: #000000;">Status</label>
                <select name="status" class="form-control" style="border-radius: 4px; color: #000000;">
                  <option value="1" selected>Active</option>
                  <option value="0">Inactive</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <div class="box-footer" style="background: #f1f5f9; text-align: right; border-bottom-left-radius: 6px; border-bottom-right-radius: 6px; padding: 15px;">
          <a href="<?php echo site_url('admin/snack_curd/items'); ?>" class="btn btn-default" style="border-radius: 4px; margin-right: 5px;">Cancel</a>
          <button type="submit" class="btn btn-primary" style="background-color: #0284c7; border-color: #0284c7; color: #ffffff; border-radius: 4px; font-weight: 600;">
            <i class="fa fa-save"></i> Save Item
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
