<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php if (empty($reports)): ?>
  <h3 style='text-align:center;margin-top:20px;color:red'><b>No Data Available</b></h3>
<?php return; endif; ?>

<link rel="stylesheet" href="<?php echo base_url(); ?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
<style>
  body { font-size: 12px; }
  thead td { font-size:11px; font-weight:bold; text-align:center; background:#298bbc; color:#fff; padding:6px; }
  tbody td  { font-size:11px; text-align:center; padding:4px 6px; line-height:16px; }
  .cat-header {
    background: linear-gradient(135deg, #298bbc, #1a6a96);
    color:#fff; padding:6px 14px; font-weight:bold; font-size:12px;
    margin-bottom:0; border-radius:4px 4px 0 0;
  }
  .badge-emp  { background:#28a745; color:#fff; padding:2px 7px; border-radius:4px; font-size:10px; font-weight:bold; white-space:nowrap; }
  .badge-room { background:#5c7cfa; color:#fff; padding:2px 7px; border-radius:4px; font-size:10px; font-weight:bold; white-space:nowrap; }
  .badge-none { background:#aaa;    color:#fff; padding:2px 7px; border-radius:4px; font-size:10px; font-weight:bold; white-space:nowrap; }
  .status-group-header {
    background:#e8f4fd; text-align:left; font-weight:bold;
    padding:5px 10px; color:#1a6a96; font-size:11px; border-top:2px solid #298bbc;
  }
  tfoot td { background:#f5f5f5; font-weight:bold; font-size:11px; text-align:right; padding:5px; }
  .summary-box {
    background:#f8f9fc; border:1px solid #dde3ec; border-radius:6px;
    padding:10px 16px; margin-bottom:14px; font-size:11px; color:#444;
    display:flex; gap:20px; flex-wrap:wrap;
  }
  .summary-item { text-align:center; }
  .summary-item strong { display:block; font-size:18px; font-weight:800; color:#298bbc; }
  @media print { .no-print { display: none !important; } }
</style>

<?php
$status_labels = [
    1 => 'On Working',
    2 => 'Store',
    3 => 'Servicing',
    4 => 'Damage',
    5 => 'Movement',
];
$status_colors = [
    1 => '#28a745',
    2 => '#6c757d',
    3 => '#fd7e14',
    4 => '#dc3545',
    5 => '#6f42c1',
];

$show_all   = (empty($status) || (int)$status === 0);
$cat_name   = !empty($reports) ? $reports[0]->cat_name : '';
$cat_short  = !empty($reports) ? $reports[0]->cat_short_name : '';

// Counts
$emp_count  = count(array_filter((array)$reports, function($r) { return $r->assignment_type === 'employee'; }));
$room_count = count(array_filter((array)$reports, function($r) { return $r->assignment_type === 'room'; }));
$none_count = count(array_filter((array)$reports, function($r) { return $r->assignment_type === 'none'; }));

// Group by status when showing all
$grouped = []; 
foreach ($reports as $r) {
    $grouped[$r->status][] = $r;
}
?>

<div class="box" id="print_area">
  <div style="text-align:center;">
    <?php $this->load->view('admin/head_bangla'); ?>
  </div>

  <div class="container" style="margin-top:12px; width:85%; max-width:1100px;">

    <div class="no-print" style="margin-bottom: 12px;">
      <a href="<?php echo site_url('admin/reports/inventory'); ?>" class="btn btn-default btn-sm" style="background: #f4f4f4; border: 1px solid #ddd; color: #444;">
        <i class="fa fa-arrow-left"></i> Back
      </a>
    </div>

    <!-- Title -->
    <h5 class="text-center cat-header">
      <?php if ($show_all): ?>
        All Devices — <?php echo htmlspecialchars($cat_name); ?>
      <?php else: ?>
        <?php echo isset($status_labels[(int)$status]) ? $status_labels[(int)$status] : 'Report'; ?> — <?php echo htmlspecialchars($cat_name); ?>
      <?php endif; ?>
      <span style="font-weight:normal; font-size:11px;">
        (Employee + Rooms/Labs)
      </span>
    </h5>

    <!-- Summary bar -->
    <div class="summary-box">
      <div class="summary-item">
        <strong><?php echo count($reports); ?></strong>
        Total Devices
      </div>
      <?php if ($emp_count > 0): ?>
      <div class="summary-item">
        <strong style="color:#28a745;"><?php echo $emp_count; ?></strong>
        <span class="">👤 Employee</span>
      </div>
      <?php endif; ?>
      <?php if ($room_count > 0): ?>
      <div class="summary-item">
        <strong style="color:#5c7cfa;"><?php echo $room_count; ?></strong>
        <span class="">🏢 Room/Lab</span>
      </div>
      <?php endif; ?>
      <?php if ($none_count > 0): ?>
      <div class="summary-item">
        <strong style="color:#aaa;"><?php echo $none_count; ?></strong>
        <span class="">— Store</span>
      </div>
      <?php endif; ?>
    </div>

    <?php
    // Determine which status groups to render
    $render_groups = $show_all ? array_keys($status_labels) : [(int)$status];

    foreach ($render_groups as $st):
        if (!isset($grouped[$st]) || empty($grouped[$st])) continue;
        $group = $grouped[$st];
        $label = isset($status_labels[$st]) ? $status_labels[$st] : "Status $st";
        $color = isset($status_colors[$st]) ? $status_colors[$st] : '#298bbc';
    ?>

    <!-- Status group header (only shown when viewing all) -->
    <?php if ($show_all): ?>
    <div style="background:<?php echo $color; ?>22; border-left:4px solid <?php echo $color; ?>; padding:5px 12px; margin-top:14px; margin-bottom:0; font-weight:700; font-size:11px; color:<?php echo $color; ?>; border-radius:3px 3px 0 0;">
      <?php echo $label; ?>
      <span style="font-weight:normal; color:#666; margin-left:8px;">(<?php echo count($group); ?> device<?php echo count($group) > 1 ? 's' : ''; ?>)</span>
    </div>
    <?php endif; ?>

    <div class="table-responsive" style="margin-bottom:<?php echo $show_all ? '6px' : '0'; ?>;">
      <table class="table table-bordered table-striped bg-light" style="margin-bottom:0;">
        <thead>
          <tr>
            <td style="width:40px;">Sl.</td>
            <?php if ($st == 1): ?>
              <td>User / Room</td>
              <td>Type</td>
            <?php endif; ?>
            <td>Category</td>
            <td>Model</td>
            <td>Item Name</td>
            <td>Details</td>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; foreach ($group as $r): ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <?php if ($st == 1): ?>
                <td style="font-weight:600; text-align:left;">
                  <?php if ($r->cat_id == 2): ?>
                    <span style="color:#bbb;">—</span>
                  <?php elseif ($r->user_name): ?>
                    <?php echo htmlspecialchars($r->user_name); ?>
                  <?php else: ?>
                    <span style="color:#bbb;">—</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($r->cat_id == 2): ?>
                    <span class="badge-none">—</span>
                  <?php elseif ($r->assignment_type === 'employee'): ?>
                    <span class="badge-emp">👤 Employee</span>
                  <?php elseif ($r->assignment_type === 'room'): ?>
                    <span class="badge-room">🏢 Room</span>
                  <?php else: ?>
                    <span class="badge-none">— None</span>
                  <?php endif; ?>
                </td>
              <?php endif; ?>
              <td><?php echo htmlspecialchars($r->cat_name); ?></td>
              <td><?php echo htmlspecialchars(!empty($r->model_name) ? $r->model_name : '—'); ?></td>
              <td style="font-weight:600; text-transform:uppercase;">
                MHL-<?php echo htmlspecialchars($r->cat_short_name); ?>-<?php echo htmlspecialchars($r->device_name_id); ?>
              </td>
              <td><?php echo htmlspecialchars($r->description ?: '—'); ?></td>
            </tr>
          <?php endforeach; ?> 
        </tbody>
      </table>
    </div>

    <?php endforeach; ?>

    <!-- Grand footer -->
    <div style="text-align:right; padding:8px 4px; font-size:11px; color:#555; margin-top:4px;">
      Total <b><?php echo count($reports); ?></b> device(s)
      — 👤 Employee: <b><?php echo $emp_count; ?></b>
      &nbsp;|&nbsp; 🏢 Room: <b><?php echo $room_count; ?></b>
      &nbsp;|&nbsp; — Store: <b><?php echo $none_count; ?></b>
    </div>

  </div>
</div>
