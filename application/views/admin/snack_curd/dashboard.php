<?php
/* Snack Dashboard View */
$session = $this->session->userdata('username');
$get_animate = $this->Xin_model->get_content_animate();
?>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.5.1"></script>

<!-- Flash Messages -->
<?php if ($this->session->flashdata('success')) { ?>
  <div class="alert alert-success alert-dismissible" style="margin-bottom: 15px; border-radius: 6px;">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <i class="icon fa fa-check"></i> <?php echo $this->session->flashdata('success'); ?>
  </div>
<?php } ?>
<?php if ($this->session->flashdata('error')) { ?>
  <div class="alert alert-danger alert-dismissible" style="margin-bottom: 15px; border-radius: 6px;">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <i class="icon fa fa-ban"></i> <?php echo $this->session->flashdata('error'); ?>
  </div>
<?php } ?>

<?php
if (!isset($role_resources_ids)) {
  $role_resources_ids = $this->Xin_model->user_role_resource();
}
if (!isset($user_role_id)) {
  $session_val = $this->session->userdata('username');
  $u_info = $this->Xin_model->read_user_info($session_val['user_id']);
  $user_role_id = $u_info[0]->user_role_id;
}
?>

<!-- Header Actions Bar -->
<div class="row mb-3 <?php echo $get_animate; ?>" style="margin-bottom: 15px;">
  <div class="col-md-12 text-right">
    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#stockOutModal" style="border-radius: 6px; font-weight: 600; background-color: #dc2626; border-color: #dc2626; color: #ffffff; margin-right: 5px;">
      <i class="fa fa-minus-circle"></i> Stock Out
    </button>
    <?php if (in_array('12102', $role_resources_ids) || $user_role_id == 1) { ?>
      <a href="<?php echo site_url('admin/snack_curd/add_item'); ?>" class="btn btn-primary btn-sm" style="border-radius: 6px; font-weight: 600; background-color: #0284c7; border-color: #0284c7; color: #ffffff; margin-right: 5px;">
        <i class="fa fa-plus-circle"></i> Add New Item
      </a>
    <?php } ?>
    <?php if (in_array('12106', $role_resources_ids) || $user_role_id == 1) { ?>
      <a href="<?php echo site_url('admin/snack_curd/items'); ?>" class="btn btn-info btn-sm" style="border-radius: 6px; font-weight: 600; background-color: #2563eb; border-color: #2563eb; color: #ffffff; margin-right: 5px;">
        <i class="fa fa-list"></i> View All Items
      </a>
    <?php } ?>
    <?php if (in_array('12105', $role_resources_ids) || $user_role_id == 1) { ?>
      <a href="<?php echo site_url('admin/snack_curd/reports'); ?>" class="btn btn-success btn-sm" style="border-radius: 6px; font-weight: 600; background-color: #16a34a; border-color: #16a34a; color: #ffffff;">
        <i class="fa fa-bar-chart"></i> View Reports
      </a>
    <?php } ?>
  </div>
</div>

<!-- Low Stock Notification Level Warning / Critical Alert -->
<?php
$current_stock = 0;
if (isset($counts['current_stock'])) {
  $current_stock = (float)$counts['current_stock'];
}

$notification_level = 5;
if (isset($counts['notification_level'])) {
  $notification_level = (int)$counts['notification_level'];
}

$c_bg = '#f0f9ff';
$c_border = '#bae6fd';
$c_title_color = '#075985';
$c_num_color = '#0284c7';
if ($current_stock <= $notification_level) {
  $c_bg = '#fffbeb';
  $c_border = '#fef08a';
  $c_title_color = '#854d0e';
  $c_num_color = '#d97706';
}

$active_cnt = 0;
if (isset($counts['active_items'])) {
  $active_cnt = (int)$counts['active_items'];
}
$total_cnt = 0;
if (isset($counts['total_items'])) {
  $total_cnt = (int)$counts['total_items'];
}
$inactive_cnt = $total_cnt - $active_cnt;
if ($inactive_cnt < 0) {
  $inactive_cnt = 0;
}

if ($current_stock <= $notification_level) {
?>
  <div class="row <?php echo $get_animate; ?>" style="margin-bottom: 15px;">
    <div class="col-md-12">
      <?php if ($current_stock < 5) { ?>
        <div class="alert alert-danger" style="border-radius: 10px; border-left: 6px solid #dc2626; background: #fef2f2; color: #991b1b; padding: 16px; margin-bottom: 0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
          <h4 style="margin-top: 0; font-weight: 700; color: #991b1b;"><i class="icon fa fa-warning"></i> ⚠ Critical Low Stock</h4>
          <p style="font-size: 15px; margin-bottom: 5px;">Only <strong><?php echo number_format($current_stock, 0); ?> pcs</strong> snack available.</p>
          <p style="margin-bottom: 0; font-size: 13px;">Snack stock has reached critical low level. Please arrange new stock immediately.</p>
        </div>
      <?php } else { ?>
        <div class="alert alert-warning" style="border-radius: 10px; border-left: 6px solid #d97706; background: #fffbeb; color: #92400e; padding: 16px; margin-bottom: 0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
          <h4 style="margin-top: 0; font-weight: 700; color: #92400e;"><i class="icon fa fa-warning"></i> ⚠ Low Snack Stock</h4>
          <p style="font-size: 14px; margin-bottom: 5px;">
            <strong>Current Stock:</strong> <?php echo number_format($current_stock, 0); ?> pcs &nbsp;|&nbsp; 
            <strong>Notification Level:</strong> <?php echo $notification_level; ?> pcs
          </p>
          <p style="margin-bottom: 0; font-size: 13px;">Snack stock has reached the minimum level. Please arrange new stock.</p>
        </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>

<style>
.dash-clickable-card {
  cursor: pointer;
  transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.dash-clickable-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.12) !important;
}
</style>

<!-- Daily Entry & Stock Out Summary Card Section -->
<?php
$low_stock_cnt = 0;
if (isset($counts['low_stock_count'])) {
  $low_stock_cnt = (int)$counts['low_stock_count'];
}

$low_card_bg = '#f8fafc';
$low_card_border = '#cbd5e1';
$low_card_title = '#475569';
$low_card_num = '#0f172a';
$low_card_icon = 'fa-check-circle';
$low_icon_color = '#16a34a';

if ($low_stock_cnt > 0) {
  $low_card_bg = '#fef2f2';
  $low_card_border = '#fecaca';
  $low_card_title = '#991b1b';
  $low_card_num = '#dc2626';
  $low_card_icon = 'fa-exclamation-triangle';
  $low_icon_color = '#dc2626';
}
?>
<div class="row <?php echo $get_animate; ?>">
  <div class="col-md-12">
    <div style="background: #ffffff; border-radius: 16px; padding: 20px; border: 1px solid #cbd5e1; box-shadow: 0 4px 12px rgba(0,0,0,0.04); margin-bottom: 20px;">
      <h4 style="font-size: 16px; font-weight: 700; color: #000000; margin-top: 0; margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <span><i class="fa fa-cubes" style="color: #0284c7;"></i> Daily Entry & Stock Out Summary <small class="text-muted" style="font-size:11px; font-weight:normal;">(Click card for details)</small></span>
      </h4>

      <div class="row">
        <!-- Today's Snack Entry -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="dash-clickable-card" onclick="loadDashDetail('today_entry')" style="background: #f0fdf4; border-radius: 14px; padding: 18px 20px; position: relative; border: 1px solid #bbf7d0; margin-bottom: 15px;">
            <div style="font-size: 14px; font-weight: 600; color: #166534;">Today's Snack Entry</div>
            <div style="font-size: 28px; font-weight: 800; color: #15803d; margin-top: 6px;">
              <?php echo number_format($counts['today_entry']); ?> <span style="font-size: 16px; font-weight: 600;">pcs</span>
            </div>
            <i class="fa fa-arrow-circle-down" style="font-size: 38px; color: #16a34a; position: absolute; right: 20px; bottom: 15px; opacity: 0.85;"></i>
          </div>
        </div>

        <!-- Today's Stock Out -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="dash-clickable-card" onclick="loadDashDetail('today_stock_out')" style="background: #fef2f2; border-radius: 14px; padding: 18px 20px; position: relative; border: 1px solid #fecaca; margin-bottom: 15px;">
            <div style="font-size: 14px; font-weight: 600; color: #991b1b;">Today's Stock Out</div>
            <div style="font-size: 28px; font-weight: 800; color: #dc2626; margin-top: 6px;">
              <?php echo number_format($counts['today_stock_out']); ?> <span style="font-size: 16px; font-weight: 600;">pcs</span>
            </div>
            <i class="fa fa-arrow-circle-up" style="font-size: 38px; color: #dc2626; position: absolute; right: 20px; bottom: 15px; opacity: 0.85;"></i>
          </div>
        </div>

        <!-- Current Stock -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="dash-clickable-card" onclick="loadDashDetail('current_stock')" style="background: <?php echo $c_bg; ?>; border-radius: 14px; padding: 18px 20px; position: relative; border: 1px solid <?php echo $c_border; ?>; margin-bottom: 15px;">
            <div style="font-size: 14px; font-weight: 600; color: <?php echo $c_title_color; ?>;">Current Stock</div>
            <div style="font-size: 28px; font-weight: 800; color: <?php echo $c_num_color; ?>; margin-top: 6px;">
              <?php echo number_format($current_stock); ?> <span style="font-size: 16px; font-weight: 600;">pcs</span>
            </div>
            <i class="fa fa-archive" style="font-size: 38px; color: <?php echo $c_num_color; ?>; position: absolute; right: 20px; bottom: 15px; opacity: 0.85;"></i>
          </div>
        </div>

        <!-- Low Quantity Items -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="dash-clickable-card" onclick="loadDashDetail('low_stock')" style="background: <?php echo $low_card_bg; ?>; border-radius: 14px; padding: 18px 20px; position: relative; border: 1px solid <?php echo $low_card_border; ?>; margin-bottom: 15px;">
            <div style="font-size: 14px; font-weight: 600; color: <?php echo $low_card_title; ?>;">Low Quantity Items</div>
            <div style="font-size: 28px; font-weight: 800; color: <?php echo $low_card_num; ?>; margin-top: 6px;">
              <?php echo number_format($low_stock_cnt); ?> <span style="font-size: 16px; font-weight: 600;">items</span>
            </div>
            <i class="fa <?php echo $low_card_icon; ?>" style="font-size: 38px; color: <?php echo $low_icon_color; ?>; position: absolute; right: 20px; bottom: 15px; opacity: 0.85;"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Main Cards Container with Black Text & Colorful Accents -->
<div class="row <?php echo $get_animate; ?>">
  <div class="col-md-12">
    <div style="background: #ffffff; border-radius: 16px; padding: 20px; border: 1px solid #cbd5e1; box-shadow: 0 4px 12px rgba(0,0,0,0.04); margin-bottom: 20px;">
      <h4 style="font-size: 16px; font-weight: 700; color: #000000; margin-top: 0; margin-bottom: 18px; display: flex; align-items: center; justify-content: space-between;">
        <span><i class="fa fa-cutlery" style="color: #0284c7;"></i> Snack Statistics Overview <small class="text-muted" style="font-size:11px; font-weight:normal;">(Click card for details)</small></span>
        <span style="font-size: 12px; font-weight: 600; color: #000000; background: #f1f5f9; padding: 4px 12px; border-radius: 20px; border: 1px solid #cbd5e1;"><i class="fa fa-clock-o" style="color: #0284c7;"></i> Today: <?php echo date('d M Y'); ?></span>
      </h4>

      <div class="row">
        <!-- 1. Total Items -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="dash-clickable-card" onclick="loadDashDetail('total_items')" style="background: #f0f7ff; border-radius: 14px; padding: 18px 20px; position: relative; border: 1px solid #e0f2fe; margin-bottom: 15px; min-height: 100px;">
            <div style="font-size: 14px; font-weight: 600; color: #000000;">Total Items</div>
            <div style="font-size: 26px; font-weight: 700; color: #000000; margin-top: 8px;"><?php echo number_format($counts['total_items']); ?></div>
            <i class="fa fa-cubes" style="font-size: 36px; color: #0284c7; position: absolute; right: 20px; bottom: 15px; opacity: 0.9;"></i>
          </div>
        </div>

        <!-- 2. Today's Quantity -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="dash-clickable-card" onclick="loadDashDetail('today_amount')" style="background: #f0fdf4; border-radius: 14px; padding: 18px 20px; position: relative; border: 1px solid #dcfce7; margin-bottom: 15px; min-height: 100px;">
            <div style="font-size: 14px; font-weight: 600; color: #000000;">Today's Quantity</div>
            <div style="font-size: 26px; font-weight: 700; color: #000000; margin-top: 8px;"><?php echo number_format($counts['today_amount']); ?> Pcs</div>
            <i class="fa fa-calendar-check-o" style="font-size: 36px; color: #16a34a; position: absolute; right: 20px; bottom: 15px; opacity: 0.9;"></i>
          </div>
        </div>

        <!-- 3. Current Month -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="dash-clickable-card" onclick="loadDashDetail('month_amount')" style="background: #fffbeb; border-radius: 14px; padding: 18px 20px; position: relative; border: 1px solid #fef3c7; margin-bottom: 15px; min-height: 100px;">
            <div style="font-size: 14px; font-weight: 600; color: #000000;">This Month Quantity</div>
            <div style="font-size: 26px; font-weight: 700; color: #000000; margin-top: 8px;"><?php echo number_format($counts['month_amount']); ?> Pcs</div>
            <i class="fa fa-calendar" style="font-size: 36px; color: #d97706; position: absolute; right: 20px; bottom: 15px; opacity: 0.9;"></i>
          </div>
        </div>

        <!-- 4. Active Items -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="dash-clickable-card" onclick="loadDashDetail('active_items')" style="background: #faf5ff; border-radius: 14px; padding: 18px 20px; position: relative; border: 1px solid #f3e8ff; margin-bottom: 15px; min-height: 100px;">
            <div style="font-size: 14px; font-weight: 600; color: #000000;">Active Items</div>
            <div style="font-size: 26px; font-weight: 700; color: #000000; margin-top: 8px;"><?php echo number_format($counts['active_items']); ?></div>
            <i class="fa fa-check-square-o" style="font-size: 36px; color: #9333ea; position: absolute; right: 20px; bottom: 15px; opacity: 0.9;"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Chart Visualizations -->
<div class="row <?php echo $get_animate; ?>">
  <!-- Daily Quantity Line Chart -->
  <div class="col-md-8">
    <div class="box box-primary" style="border-top-color: #0284c7; border-radius: 8px;">
      <div class="box-header with-border">
        <h3 class="box-title" style="font-weight:700; color:#000000;"><i class="fa fa-line-chart" style="color: #0284c7;"></i> Daily Quantity Trend <small class="text-muted">(Click chart point for date details)</small></h3>
      </div>
      <div class="box-body">
        <canvas id="chartDailyQuantity" style="height: 260px; width: 100%; cursor: pointer;"></canvas>
      </div>
    </div>
  </div>

  <!-- Status Distribution Doughnut Chart -->
  <div class="col-md-4">
    <div class="box box-info" style="border-top-color: #0284c7; border-radius: 8px;">
      <div class="box-header with-border">
        <h3 class="box-title" style="font-weight:700; color:#000000;"><i class="fa fa-pie-chart" style="color: #0284c7;"></i> Item Status Breakdown <small class="text-muted">(Click segment for details)</small></h3>
      </div>
      <div class="box-body">
        <canvas id="chartStatusDist" style="height: 260px; width: 100%; cursor: pointer;"></canvas>
      </div>
    </div>
  </div>
</div>

<div class="row <?php echo $get_animate; ?>">
  <!-- Recent Items Table -->
  <div class="col-md-12">
    <div class="box box-success" style="border-top-color: #16a34a; border-radius: 8px;">
      <div class="box-header with-border">
        <h3 class="box-title" style="font-weight:700; color:#000000;"><i class="fa fa-clock-o" style="color: #16a34a;"></i> Recent Item Entries</h3>
      </div>
      <div class="box-body table-responsive p-0">
        <table class="table table-hover table-striped table-bordered" style="font-size: 13px;">
          <thead>
            <tr style="background:#f8fafc; color:#000000;">
              <th width="40%" style="color:#000000; font-weight: 700;">Name</th>
              <th width="20%" class="text-center" style="color:#000000; font-weight: 700;">Pieces (Qty)</th>
              <th width="20%" class="text-right" style="color:#000000; font-weight: 700;">Unit Price</th>
              <th width="20%" class="text-center" style="color:#000000; font-weight: 700;">Date</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($recent_items)) { ?>
              <?php foreach ($recent_items as $item) { ?>
                <tr>
                  <td><strong style="color: #000000; font-size: 14px;"><?php echo htmlspecialchars($item->name); ?></strong></td>
                  <td class="text-center">
                    <span class="badge" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-weight: 700; font-size: 12px; padding: 5px 10px;">
                      <?php echo number_format($item->amount, 0); ?> Pcs
                    </span>
                  </td>
                  <td class="text-right" style="color: #000000;">
                    <strong style="color: #000000;">৳ <?php echo number_format($item->unit_price, 2); ?></strong>
                  </td>
                  <td class="text-center" style="color: #000000;"><?php echo date('d-m-Y', strtotime($item->date)); ?></td>
                </tr>
              <?php } ?>
            <?php } else { ?>
              <tr>
                <td colspan="4" align="center" style="color: #000000; padding: 20px;">No recent items recorded.</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  // Chart 1: Daily Quantity Trend
  var dailyLabels   = [<?php foreach ($chart_daily as $d) { echo '"' . date('d M', strtotime($d->date)) . '",'; } ?>];
  var dailyRawDates = [<?php foreach ($chart_daily as $d) { echo '"' . $d->date . '",'; } ?>];
  var dailyData     = [<?php foreach ($chart_daily as $d) { echo $d->total_amount . ','; } ?>];

  var ctx1 = document.getElementById('chartDailyQuantity').getContext('2d');
  new Chart(ctx1, {
    type: 'line',
    data: {
      labels: dailyLabels,
      datasets: [{
        label: 'Total Quantity (Pcs)',
        data: dailyData,
        borderColor: '#0284c7',
        backgroundColor: 'rgba(2, 132, 199, 0.1)',
        borderWidth: 2,
        fill: true,
        tension: 0.3,
        pointRadius: 5,
        pointHoverRadius: 8
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      onClick: function(evt, activeElements) {
        if (activeElements && activeElements.length > 0) {
          var index = activeElements[0].index;
          var rawDate = dailyRawDates[index];
          if (rawDate) {
            loadDashDetail('date_details', rawDate);
          }
        }
      },
      plugins: { legend: { display: true } }
    }
  });

  // Chart 2: Status Breakdown (Active vs Inactive)
  var ctx2 = document.getElementById('chartStatusDist').getContext('2d');
  new Chart(ctx2, {
    type: 'doughnut',
    data: {
      labels: ['Active Items', 'Inactive Items'],
      datasets: [{
        data: [<?php echo $active_cnt; ?>, <?php echo $inactive_cnt; ?>],
        backgroundColor: ['#16a34a', '#dc2626']
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      onClick: function(evt, activeElements) {
        if (activeElements && activeElements.length > 0) {
          var index = activeElements[0].index;
          var st = '0';
          if (index === 0) {
            st = '1';
          }
          loadDashDetail('status_details', null, st);
        }
      }
    }
  });
});
</script>

<!-- Stock Out Modal -->
<div class="modal fade" id="stockOutModal" tabindex="-1" role="dialog" aria-labelledby="stockOutModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="border-radius: 8px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
      <div class="modal-header" style="background: #dc2626; color: #ffffff; border-top-left-radius: 8px; border-top-right-radius: 8px; display: flex; align-items: center; justify-content: space-between;">
        <h4 class="modal-title" id="stockOutModalLabel" style="font-weight: 700; display: flex; align-items: center; gap: 8px; margin: 0;">
          <span><i class="fa fa-minus-circle"></i> Record Item Stock Out</span>
          <span class="badge" style="background: #ffffff; color: #dc2626; font-size: 12px; font-weight: 700; border-radius: 12px; padding: 5px 10px; margin-left: 10px;">
            <i class="fa fa-cubes"></i> Total Available: <?php echo number_format($current_stock); ?> Pcs
          </span>
        </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.9; margin: 0;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="<?php echo site_url('admin/snack_curd/save_stock_out'); ?>" method="post">
        <input type="hidden" name="redirect_to" value="dashboard">
        <input type="hidden" name="item_id" id="stock_out_item_id" value="">

        <div class="modal-body" style="padding: 20px;">
          <div class="form-group">
            <label style="font-weight: 600; color: #000000;">Item Name <span class="text-danger">*</span></label>
            <select name="item_name" id="stock_out_item_select" class="form-control" required style="border-radius: 4px; color: #000;">
              <option value="" data-stock="<?php echo (float)$current_stock; ?>" data-id="">-- Select Snack Item --</option>
              <?php if (!empty($active_items_list)) { ?>
                <?php foreach ($active_items_list as $ait) {
                  $ait_avail = 0;
                  if (isset($ait->available_stock)) {
                    $ait_avail = (float)$ait->available_stock;
                  }
                ?>
                  <option value="<?php echo htmlspecialchars($ait->name); ?>" data-stock="<?php echo $ait_avail; ?>" data-id="<?php echo $ait->id; ?>">
                    <?php echo htmlspecialchars($ait->name); ?> (Available: <?php echo number_format($ait_avail); ?> Pcs)
                  </option>
                <?php } ?>
              <?php } ?>
              <option value="General Snack Out" data-stock="<?php echo (float)$current_stock; ?>" data-id="">General Snack Out (Total Stock: <?php echo number_format($current_stock); ?> Pcs)</option>
            </select>

            <!-- Dynamic Selected Item Available Stock Banner -->
            <div id="stock_out_item_info" style="display: none; margin-top: 8px; padding: 8px 12px; background: #e0f2fe; border: 1px solid #bae6fd; border-radius: 6px; color: #0369a1; font-size: 13px; font-weight: 600;">
              <i class="fa fa-info-circle"></i> Available Stock for <span id="selected_item_name_lbl" style="font-weight: 700;"></span>: 
              <span id="selected_item_avail_stock" class="badge" style="background: #0284c7; color: #ffffff; font-weight: 700; font-size: 13px; margin-left: 4px;">0</span> Pcs
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label style="font-weight: 600; color: #000000;">Stock Out Quantity (Pcs) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <input type="number" step="1" min="1" name="qty" id="stock_out_qty_input" class="form-control" placeholder="0" required style="border-radius: 4px 0 0 4px; color: #000;">
                  <span class="input-group-addon" style="background: #f1f5f9; color: #000; font-weight: 600;">Pcs</span>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label style="font-weight: 600; color: #000000;">Stock Out Date <span class="text-danger">*</span></label>
                <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required style="border-radius: 4px; color: #000;">
              </div>
            </div>
          </div>

          <div class="form-group">
            <label style="font-weight: 600; color: #000000;">Remarks / Reason (Optional)</label>
            <input type="text" name="remarks" class="form-control" placeholder="e.g. Employee Evening Refreshment..." style="border-radius: 4px; color: #000;">
          </div>
        </div>

        <div class="modal-footer" style="background: #f8fafc; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 4px;">Cancel</button>
          <button type="submit" class="btn btn-danger" style="background-color: #dc2626; border-color: #dc2626; font-weight: 600; border-radius: 4px;">
            <i class="fa fa-save"></i> Save Stock Out
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  var itemSelect  = document.getElementById("stock_out_item_select");
  var itemInfoDiv = document.getElementById("stock_out_item_info");
  var nameLbl     = document.getElementById("selected_item_name_lbl");
  var stockBadge  = document.getElementById("selected_item_avail_stock");
  var itemIdInput = document.getElementById("stock_out_item_id");
  var qtyInput    = document.getElementById("stock_out_qty_input");

  if (itemSelect) {
    itemSelect.addEventListener("change", function () {
      var selectedOpt = this.options[this.selectedIndex];
      var val   = selectedOpt.value;
      var stock = selectedOpt.getAttribute("data-stock");
      var itemId = selectedOpt.getAttribute("data-id");

      if (val) {
        if (nameLbl) nameLbl.textContent = val;
        if (stockBadge) stockBadge.textContent = stock ? parseFloat(stock).toLocaleString() : '0';
        if (itemIdInput) itemIdInput.value = itemId || '';
        if (qtyInput && stock) qtyInput.setAttribute("max", stock);
        if (itemInfoDiv) itemInfoDiv.style.display = "block";
      } else {
        if (itemInfoDiv) itemInfoDiv.style.display = "none";
        if (itemIdInput) itemIdInput.value = '';
        if (qtyInput) qtyInput.removeAttribute("max");
      }
    });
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

<!-- Dashboard Card / Graph Click Detail Modal -->
<div class="modal fade" id="dashDetailModal" tabindex="-1" role="dialog" aria-labelledby="dashDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="max-width: 850px;">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
      <div class="modal-header" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; border-top-left-radius: 12px; border-top-right-radius: 12px; padding: 15px 20px; display: flex; align-items: center; justify-content: space-between;">
        <h4 class="modal-title" id="dashDetailModalLabel" style="font-weight: 700; color: #ffffff; margin: 0;">
          <span id="dashDetailTitle"><i class="fa fa-info-circle"></i> Details</span>
        </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #ffffff; opacity: 0.9; margin: 0;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="dashDetailBody" style="padding: 20px; max-height: 70vh; overflow-y: auto;">
        <div style="text-align: center; padding: 30px;">
          <i class="fa fa-spinner fa-spin fa-2x" style="color: #0284c7;"></i>
          <p style="margin-top: 10px; color: #64748b; font-weight: 600;">Loading details, please wait...</p>
        </div>
      </div>
      <div class="modal-footer" style="background: #f8fafc; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal" style="border-radius: 6px; font-weight: 600;">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
function loadDashDetail(type, date, status) {
  if (typeof $ === 'undefined') return;
  $('#dashDetailTitle').html('<i class="fa fa-info-circle"></i> Details');
  $('#dashDetailBody').html('<div style="text-align:center; padding:30px;"><i class="fa fa-spinner fa-spin fa-2x" style="color:#0284c7;"></i><p style="margin-top:10px; color:#64748b; font-weight:600;">Loading details, please wait...</p></div>');
  $('#dashDetailModal').modal('show');

  $.ajax({
    url: '<?php echo site_url("admin/snack_curd/get_dashboard_card_details_ajax"); ?>',
    type: 'POST',
    dataType: 'json',
    data: {
      type: type,
      date: date || '',
      status: status || ''
    },
    success: function(res) {
      if (res && (res.status === true || res.status === 'success')) {
        if (res.title) $('#dashDetailTitle').html(res.title);
        if (res.html) $('#dashDetailBody').html(res.html);
      } else {
        $('#dashDetailBody').html('<div class="alert alert-danger" style="border-radius: 6px;">Failed to load details.</div>');
      }
    },
    error: function() {
      $('#dashDetailBody').html('<div class="alert alert-danger" style="border-radius: 6px;">An error occurred while fetching details.</div>');
    }
  });
}
<?php
$auto_low_cnt = 0;
if (isset($counts['low_stock_count'])) {
  $auto_low_cnt = (int)$counts['low_stock_count'];
}
if ($auto_low_cnt > 0) {
?>
  document.addEventListener("DOMContentLoaded", function () {
    setTimeout(function() {
      loadDashDetail('low_stock');
    }, 400);
  });
<?php } ?>
</script>
