<?php
/* Snack Detailed Report View */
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

// Calculate grand totals for metric cards
$calc_total_records = count($items);
$calc_total_pcs     = 0;
$calc_total_amount  = 0;
$calc_active_count  = 0;
$calc_total_in      = 0;
$calc_total_out     = 0;
$calc_total_stock   = 0;

if (!empty($items)) {
  foreach ($items as $it) {
    $calc_total_pcs += (int)$it->amount;
    if ($it->total_price > 0) {
      $t_p = $it->total_price;
    } else {
      $t_p = $it->amount * $it->unit_price;
    }
    $calc_total_amount += $t_p;
    if ($it->status == 1) {
      $calc_active_count++;
    }

    $in_v = (int)$it->amount;
    if (isset($it->in_qty)) {
      $in_v = (int)$it->in_qty;
    }
    $out_v = 0;
    if (isset($it->out_qty)) {
      $out_v = (int)$it->out_qty;
    }
    $st_v = max(0, $in_v - $out_v);
    if (isset($it->available_stock)) {
      $st_v = (int)$it->available_stock;
    }

    $calc_total_in += $in_v;
    $calc_total_out += $out_v;
    $calc_total_stock += $st_v;
  }
}
?>

<style>
  .metric-card-clickable {
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .metric-card-clickable:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 22px rgba(0, 0, 0, 0.1);
  }
</style>

<!-- 4 Summary Metric Cards (Clickable - Open Details Modal) -->
<div class="row <?php echo $get_animate; ?>">
  <div class="col-md-3 col-sm-6 col-xs-12">
    <div class="metric-card-clickable" onclick="showCardModal('records');" title="Click to view total records details" style="background: #f0f7ff; border-radius: 14px; padding: 18px 20px; position: relative; border: 1px solid #e0f2fe; margin-bottom: 20px; min-height: 100px;">
      <div style="font-size: 13px; font-weight: 700; color: #000000; text-transform: uppercase; letter-spacing: 0.5px;">Total Records</div>
      <div style="font-size: 26px; font-weight: 800; color: #000000; margin-top: 6px;"><?php echo number_format($calc_total_records); ?></div>
      <i class="fa fa-list-alt" style="font-size: 34px; color: #0284c7; position: absolute; right: 20px; bottom: 15px; opacity: 0.9;"></i>
    </div>
  </div>

  <div class="col-md-3 col-sm-6 col-xs-12">
    <div class="metric-card-clickable" onclick="showCardModal('quantity');" title="Click to view quantity details" style="background: #fff7ed; border-radius: 14px; padding: 18px 20px; position: relative; border: 1px solid #ffedd5; margin-bottom: 20px; min-height: 100px;">
      <div style="font-size: 13px; font-weight: 700; color: #000000; text-transform: uppercase; letter-spacing: 0.5px;">Total Quantity</div>
      <div style="font-size: 26px; font-weight: 800; color: #000000; margin-top: 6px;"><?php echo number_format($calc_total_pcs); ?> Pcs</div>
      <i class="fa fa-cubes" style="font-size: 34px; color: #ea580c; position: absolute; right: 20px; bottom: 15px; opacity: 0.9;"></i>
    </div>
  </div>

  <div class="col-md-3 col-sm-6 col-xs-12">
    <div class="metric-card-clickable" onclick="showCardModal('active');" title="Click to view active items details" style="background: #eff6ff; border-radius: 14px; padding: 18px 20px; position: relative; border: 1px solid #dbeafe; margin-bottom: 20px; min-height: 100px;">
      <div style="font-size: 13px; font-weight: 700; color: #000000; text-transform: uppercase; letter-spacing: 0.5px;">Active Items</div>
      <div style="font-size: 26px; font-weight: 800; color: #000000; margin-top: 6px;"><?php echo number_format($calc_active_count); ?></div>
      <i class="fa fa-check-circle" style="font-size: 34px; color: #2563eb; position: absolute; right: 20px; bottom: 15px; opacity: 0.9;"></i>
    </div>
  </div>

  <div class="col-md-3 col-sm-6 col-xs-12">
    <div class="metric-card-clickable" onclick="showCardModal('price');" title="Click to view total price details" style="background: #f0fdf4; border-radius: 14px; padding: 18px 20px; position: relative; border: 1px solid #dcfce7; margin-bottom: 20px; min-height: 100px;">
      <div style="font-size: 13px; font-weight: 700; color: #000000; text-transform: uppercase; letter-spacing: 0.5px;">Grand Total Price</div>
      <div style="font-size: 26px; font-weight: 800; color: #000000; margin-top: 6px;">৳ <?php echo number_format($calc_total_amount, 2); ?></div>
      <i class="fa fa-calculator" style="font-size: 34px; color: #16a34a; position: absolute; right: 20px; bottom: 15px; opacity: 0.9;"></i>
    </div>
  </div>
</div>

<div class="row <?php echo $get_animate; ?>" id="report-table-section">
  <div class="col-md-12">
    <div class="box box-success" style="border-top-color: #16a34a; border-radius: 6px;">
      <div class="box-header with-border" style="padding: 12px 15px;">
        <h3 class="box-title" style="font-weight: 700; color: #000000; float: left; margin-top: 3px;"><i class="fa fa-file-text-o" style="color: #16a34a;"></i> Snack Comprehensive Report</h3>
        <div class="box-tools pull-right">
          <!-- Export Action Buttons (POST forms to prevent query strings in URL) -->
          <form method="post" action="<?php echo site_url('admin/snack_curd/export_excel'); ?>" style="display: inline-block;">
            <input type="hidden" name="search" value="<?php echo htmlspecialchars($filter_search); ?>">
            <input type="hidden" name="status" value="<?php echo htmlspecialchars($filter_status); ?>">
            <input type="hidden" name="date_from" value="<?php echo htmlspecialchars($filter_date_from); ?>">
            <input type="hidden" name="date_to" value="<?php echo htmlspecialchars($filter_date_to); ?>">
            <button type="submit" class="btn btn-success btn-sm btn-export-action" style="border-radius: 4px; font-weight: 600; background-color: #16a34a; border-color: #16a34a; margin-right: 5px;">
              <i class="fa fa-file-excel-o"></i> Export Excel
            </button>
          </form>

          <form method="post" action="<?php echo site_url('admin/snack_curd/export_pdf'); ?>" target="_blank" style="display: inline-block;">
            <input type="hidden" name="search" value="<?php echo htmlspecialchars($filter_search); ?>">
            <input type="hidden" name="status" value="<?php echo htmlspecialchars($filter_status); ?>">
            <input type="hidden" name="date_from" value="<?php echo htmlspecialchars($filter_date_from); ?>">
            <input type="hidden" name="date_to" value="<?php echo htmlspecialchars($filter_date_to); ?>">
            <button type="submit" class="btn btn-danger btn-sm btn-export-action" style="border-radius: 4px; font-weight: 600; background-color: #dc2626; border-color: #dc2626; margin-right: 5px;">
              <i class="fa fa-file-pdf-o"></i> Export PDF
            </button>
          </form>

          <form method="post" action="<?php echo site_url('admin/snack_curd/print_report'); ?>" target="_blank" style="display: inline-block;">
            <input type="hidden" name="search" value="<?php echo htmlspecialchars($filter_search); ?>">
            <input type="hidden" name="status" value="<?php echo htmlspecialchars($filter_status); ?>">
            <input type="hidden" name="date_from" value="<?php echo htmlspecialchars($filter_date_from); ?>">
            <input type="hidden" name="date_to" value="<?php echo htmlspecialchars($filter_date_to); ?>">
            <button type="submit" class="btn btn-primary btn-sm btn-export-action" style="border-radius: 4px; font-weight: 600; background-color: #0284c7; border-color: #0284c7;">
              <i class="fa fa-print"></i> Print Report
            </button>
          </form>
        </div>
      </div>

      <!-- Report Filter Panel (POST method) -->
      <div class="box-body" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 15px;">
        <form method="post" action="<?php echo site_url('admin/snack_curd/reports'); ?>" id="report_filter_form">
          <div class="row">
            <div class="col-md-5 col-sm-6">
              <div class="form-group">
                <label style="font-size: 12px; color: #000000; font-weight: 600;">Item Name / Search</label>
                <input type="text" name="search" class="form-control input-sm" placeholder="Search item..." value="<?php echo htmlspecialchars($filter_search); ?>">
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
            <div class="col-md-4 col-sm-12">
              <div class="form-group">
                <label style="font-size: 12px; color: #000000; font-weight: 600;">Date Period</label>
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
              <button type="submit" class="btn btn-primary btn-sm" style="background-color: #0284c7; border-color: #0284c7;">
                <i class="fa fa-search"></i> Generate Report
              </button>
              <a href="<?php echo site_url('admin/snack_curd/reports'); ?>" class="btn btn-default btn-sm">
                <i class="fa fa-refresh"></i> Reset
              </a>
            </div>
          </div>
        </form>
      </div>

      <!-- Report Table -->
      <div class="box-body table-responsive">
        <table class="table table-bordered table-striped table-hover" style="font-size: 13px;">
          <thead>
            <tr style="background: #f1f5f9; color: #000000;">
              <th width="6%" class="text-center" style="color: #000000; font-weight: 700;">SL</th>
              <th width="15%" class="text-center" style="color: #000000; font-weight: 700;">Date</th>
              <th width="40%" style="color: #000000; font-weight: 700;">Item Name</th>
              <th width="13%" class="text-center" style="color: #000000; font-weight: 700;">In</th>
              <th width="13%" class="text-center" style="color: #000000; font-weight: 700;">Out</th>
              <th width="13%" class="text-center" style="color: #000000; font-weight: 700;">Stock</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($items)) { ?>
              <?php
              $sl = 1;
              $tot_in = 0;
              $tot_out = 0;
              $tot_st = 0;
              foreach ($items as $item) {
                $in_val = (int)$item->amount;
                if (isset($item->in_qty)) {
                  $in_val = (int)$item->in_qty;
                }
                $out_val = 0;
                if (isset($item->out_qty)) {
                  $out_val = (int)$item->out_qty;
                }
                $st_val = max(0, $in_val - $out_val);
                if (isset($item->available_stock)) {
                  $st_val = (int)$item->available_stock;
                }

                $tot_in += $in_val;
                $tot_out += $out_val;
                $tot_st += $st_val;
              ?>
                <tr>
                  <td width="6%" class="text-center" style="color: #000000;"><?php echo $sl++; ?></td>
                  <td width="15%" class="text-center" style="color: #000000;"><?php echo date('d-m-Y', strtotime($item->date)); ?></td>
                  <td width="40%"><strong style="color: #000000; font-size: 14px;"><?php echo htmlspecialchars($item->name); ?></strong></td>
                  <td width="13%" class="text-center">
                    <span class="badge" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-weight: 700; font-size: 12px; padding: 5px 10px;">
                      <?php echo $in_val; ?> Pcs
                    </span>
                  </td>
                  <td width="13%" class="text-center">
                    <span class="badge" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; font-weight: 700; font-size: 12px; padding: 5px 10px;">
                      <?php echo $out_val; ?> Pcs
                    </span>
                  </td>
                  <td width="13%" class="text-center">
                    <span class="badge" style="background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; font-weight: 700; font-size: 12px; padding: 5px 10px;">
                      <?php echo $st_val; ?> Pcs
                    </span>
                  </td>
                </tr>
              <?php } ?>
              <!-- Summary Total Row -->
              <tr style="background: #f0f9ff; font-weight: bold; border-top: 2px solid #0284c7;">
                <td colspan="3" width="61%" class="text-right" style="font-size: 14px; color: #000000;">GRAND TOTAL:</td>
                <td width="13%" class="text-center" style="font-size: 14px; color: #0369a1;"><?php echo number_format($tot_in); ?> Pcs</td>
                <td width="13%" class="text-center" style="font-size: 14px; color: #dc2626;"><?php echo number_format($tot_out); ?> Pcs</td>
                <td width="13%" class="text-center" style="font-size: 14px; color: #15803d;"><?php echo number_format($tot_st); ?> Pcs</td>
              </tr>
            <?php } else { ?>
              <tr>
                <td colspan="6" class="text-center" style="color: #000000; padding: 25px;">
                  <i class="fa fa-info-circle fa-2x text-muted"></i><br/>No item data available for the selected report filters.
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal for Metric Card Short Details -->
<div class="modal fade" id="metricCardModal" tabindex="-1" role="dialog" aria-labelledby="metricCardModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width: 550px; margin-top: 50px;">
    <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.25);">
      <div class="modal-header" id="metricModalHeader" style="background: #0284c7; color: #ffffff; padding: 15px 20px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.9;">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="metricCardModalLabel" style="font-weight: 700; font-size: 16px; margin: 0; color: #ffffff;">
          <i class="fa fa-info-circle"></i> <span id="metricModalTitle">Card Details</span>
        </h4>
      </div>
      <div class="modal-body" id="metricModalBody" style="padding: 20px; font-size: 13px; color: #334155;">
        <!-- Injected via JavaScript -->
      </div>
      <div class="modal-footer" style="background: #f8fafc; padding: 12px 20px; border-top: 1px solid #e2e8f0;">
        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal" style="border-radius: 6px; font-weight: 600; padding: 6px 18px;">Close</button>
      </div>
    </div>
  </div>
</div>

<?php
$d_from_lbl = 'Start';
if (!empty($filter_date_from)) {
  $d_from_lbl = date('d-m-Y', strtotime($filter_date_from));
}
$d_to_lbl = 'Present';
if (!empty($filter_date_to)) {
  $d_to_lbl = date('d-m-Y', strtotime($filter_date_to));
}
$period_modal_str = $d_from_lbl . ' to ' . $d_to_lbl;

$search_modal_str = '<em>All Items (No Search Filter)</em>';
if (!empty($filter_search)) {
  $search_modal_str = htmlspecialchars($filter_search);
}

$avg_p = 0;
if ($calc_total_records > 0) {
  $avg_p = $calc_total_amount / $calc_total_records;
}
?>

<script>
function showCardModal(type) {
  var title = "";
  var headerBg = "#0284c7";
  var bodyHtml = "";

  if (type === 'records') {
    title = "Total Records Details";
    headerBg = "#0284c7";
    bodyHtml = `
      <div class="table-responsive">
        <table class="table table-bordered table-striped" style="margin-bottom: 0;">
          <tr>
            <th width="50%" style="background: #f8fafc; font-weight: 600;">Total Records Count</th>
            <td><strong style="color: #0284c7; font-size: 16px;"><?php echo number_format($calc_total_records); ?></strong></td>
          </tr>
          <tr>
            <th style="background: #f8fafc; font-weight: 600;">Active Items</th>
            <td><span class="label label-success" style="font-size: 12px;"><?php echo number_format($calc_active_count); ?></span></td>
          </tr>
          <tr>
            <th style="background: #f8fafc; font-weight: 600;">Inactive Items</th>
            <td><span class="label label-danger" style="font-size: 12px;"><?php echo number_format($calc_total_records - $calc_active_count); ?></span></td>
          </tr>
          <tr>
            <th style="background: #f8fafc; font-weight: 600;">Date Period Filter</th>
            <td><?php echo $period_modal_str; ?></td>
          </tr>
          <tr>
            <th style="background: #f8fafc; font-weight: 600;">Search Keyword</th>
            <td><?php echo $search_modal_str; ?></td>
          </tr>
        </table>
      </div>
    `;
  } else if (type === 'quantity') {
    title = "Total Quantity & Stock Breakdown";
    headerBg = "#ea580c";
    bodyHtml = `
      <div class="table-responsive">
        <table class="table table-bordered table-striped" style="margin-bottom: 0;">
          <tr>
            <th width="50%" style="background: #f8fafc; font-weight: 600;">Total In (Purchased/Added)</th>
            <td><span class="badge" style="background: #e0f2fe; color: #0369a1; font-weight: 700; font-size: 13px; padding: 6px 12px;"><?php echo number_format($calc_total_in); ?> Pcs</span></td>
          </tr>
          <tr>
            <th style="background: #f8fafc; font-weight: 600;">Total Out (Distributed)</th>
            <td><span class="badge" style="background: #fef2f2; color: #dc2626; font-weight: 700; font-size: 13px; padding: 6px 12px;"><?php echo number_format($calc_total_out); ?> Pcs</span></td>
          </tr>
          <tr>
            <th style="background: #f8fafc; font-weight: 600;">Current Available Stock</th>
            <td><span class="badge" style="background: #f0fdf4; color: #15803d; font-weight: 700; font-size: 13px; padding: 6px 12px;"><?php echo number_format($calc_total_stock); ?> Pcs</span></td>
          </tr>
          <tr>
            <th style="background: #f8fafc; font-weight: 600;">Total Quantity Sum</th>
            <td><strong style="color: #ea580c; font-size: 15px;"><?php echo number_format($calc_total_pcs); ?> Pcs</strong></td>
          </tr>
        </table>
      </div>
    `;
  } else if (type === 'active') {
    title = "Active & Inactive Items Summary";
    headerBg = "#2563eb";
    bodyHtml = `
      <div class="table-responsive">
        <table class="table table-bordered table-striped" style="margin-bottom: 12px;">
          <tr>
            <th width="50%" style="background: #f8fafc; font-weight: 600;">Active Items</th>
            <td><span class="label label-success" style="font-size: 13px; padding: 4px 10px;"><?php echo number_format($calc_active_count); ?> Items</span></td>
          </tr>
          <tr>
            <th style="background: #f8fafc; font-weight: 600;">Inactive Items</th>
            <td><span class="label label-danger" style="font-size: 13px; padding: 4px 10px;"><?php echo number_format($calc_total_records - $calc_active_count); ?> Items</span></td>
          </tr>
        </table>
        <div style="max-height: 220px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 6px;">
          <table class="table table-condensed table-hover" style="font-size: 12px; margin-bottom: 0;">
            <thead>
              <tr style="background: #f1f5f9; color: #334155;">
                <th width="10%">#</th>
                <th width="65%">Item Name</th>
                <th width="25%">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if (!empty($items)) {
                $i_num = 1;
                foreach ($items as $it_item) {
                  if ($it_item->status == 1) {
                    $st_lbl = '<span class="label label-success">Active</span>';
                  } else {
                    $st_lbl = '<span class="label label-default">Inactive</span>';
                  }
                  echo '<tr>';
                  echo '<td>' . $i_num++ . '</td>';
                  echo '<td><strong style="color: #000000;">' . htmlspecialchars($it_item->name) . '</strong></td>';
                  echo '<td>' . $st_lbl . '</td>';
                  echo '</tr>';
                }
              } else {
                echo '<tr><td colspan="3" class="text-center text-muted">No items available</td></tr>';
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    `;
  } else if (type === 'price') {
    title = "Grand Total Financial Details";
    headerBg = "#16a34a";
    bodyHtml = `
      <div class="table-responsive">
        <table class="table table-bordered table-striped" style="margin-bottom: 0;">
          <tr>
            <th width="50%" style="background: #f8fafc; font-weight: 600;">Grand Total Price Amount</th>
            <td><strong style="color: #16a34a; font-size: 18px;">৳ <?php echo number_format($calc_total_amount, 2); ?></strong></td>
          </tr>
          <tr>
            <th style="background: #f8fafc; font-weight: 600;">Average Price / Item</th>
            <td><strong style="color: #0369a1; font-size: 14px;">৳ <?php echo number_format($avg_p, 2); ?></strong></td>
          </tr>
          <tr>
            <th style="background: #f8fafc; font-weight: 600;">Total Items Included</th>
            <td><strong><?php echo number_format($calc_total_records); ?> Items</strong></td>
          </tr>
        </table>
      </div>
    `;
  }

  document.getElementById("metricModalTitle").innerText = title;
  document.getElementById("metricModalHeader").style.backgroundColor = headerBg;
  document.getElementById("metricModalBody").innerHTML = bodyHtml;

  $('#metricCardModal').modal('show');
}

function scrollToTable() {
  var el = document.getElementById("report-table-section");
  if (el) {
    el.scrollIntoView({ behavior: "smooth" });
  }
}

function filterByStatus(statusVal) {
  var statusSelect = document.querySelector('#report_filter_form select[name="status"]');
  if (statusSelect) {
    statusSelect.value = statusVal;
    document.getElementById('report_filter_form').submit();
  }
}

document.addEventListener("DOMContentLoaded", function () {
  // Prevent loader overlay sticking when downloading/exporting reports
  var exportBtns = document.querySelectorAll(".btn-export-action");
  exportBtns.forEach(function(btn) {
    btn.addEventListener("click", function() {
      setTimeout(function() {
        var loaderImg = document.getElementById("hrload-img");
        if (loaderImg) loaderImg.style.display = "none";
        var loaderDiv = document.getElementById("loading");
        if (loaderDiv) loaderDiv.style.visibility = "hidden";
      }, 300);
    });
  });
});
</script>
