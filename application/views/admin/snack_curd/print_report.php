<?php
$date_from_str = 'Start';
if (!empty($filters['date_from'])) {
    $date_from_str = date('d-m-Y', strtotime($filters['date_from']));
}
$date_to_str = 'Present';
if (!empty($filters['date_to'])) {
    $date_to_str = date('d-m-Y', strtotime($filters['date_to']));
}
$grand_total_price_val = 0;
if (isset($summary['grand_total_price'])) {
    $grand_total_price_val = $summary['grand_total_price'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Snack Management Report</title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 12px;
      color: #000000;
      margin: 20px;
    }
    .header-table {
      width: 100%;
      border-bottom: 2px solid #0284c7;
      padding-bottom: 10px;
      margin-bottom: 15px;
      text-align: center;
    }
    .title {
      font-size: 18px;
      font-weight: bold;
      color: #0284c7;
      text-align: center;
    }
    .subtitle {
      font-size: 11px;
      color: #475569;
      margin-top: 4px;
      text-align: center;
    }
    .summary-card {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 15px;
      background: #f8fafc;
      border: 1px solid #cbd5e1;
    }
    .summary-card td {
      padding: 8px 12px;
      font-size: 11px;
      border-right: 1px solid #cbd5e1;
      color: #000000;
    }
    .summary-card td:last-child {
      border-right: none;
    }
    .data-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    .data-table th {
      background-color: #f1f5f9;
      color: #000000;
      font-weight: bold;
      text-align: left;
      border: 1px solid #cbd5e1;
      padding: 8px;
      font-size: 11px;
    }
    .data-table td {
      border: 1px solid #e2e8f0;
      padding: 8px;
      font-size: 11px;
      color: #000000;
    }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .total-row {
      background-color: #f0f9ff;
      font-weight: bold;
    }
    @media print {
      @page { margin: 15mm; }
      body { margin: 0; }
    }
  </style>
</head>
<body>

  <table class="header-table" cellpadding="0" cellspacing="0">
    <tr>
      <td align="center">
        <div class="title">SNACK MANAGEMENT REPORT</div>
        <div class="subtitle">
          Generated: <?php echo date('d M Y, h:i A'); ?> &nbsp;|&nbsp;
          Period: <?php echo $date_from_str; ?> to <?php echo $date_to_str; ?>
        </div>
      </td>
    </tr>
  </table>

  <?php
  $s_in = $summary['total_quantity'];
  if (isset($summary['total_in'])) {
      $s_in = $summary['total_in'];
  }
  $s_out = 0;
  if (isset($summary['total_out'])) {
      $s_out = $summary['total_out'];
  }
  $s_st = 0;
  if (isset($summary['total_stock'])) {
      $s_st = $summary['total_stock'];
  }
  ?>
  <table class="summary-card" cellpadding="0" cellspacing="0">
    <tr>
      <td width="25%"><strong>Total Records:</strong> <?php echo number_format($summary['total_records']); ?></td>
      <td width="25%"><strong>Total In:</strong> <?php echo number_format($s_in); ?> Pcs</td>
      <td width="25%"><strong>Total Out:</strong> <?php echo number_format($s_out); ?> Pcs</td>
      <td width="25%"><strong>Current Stock:</strong> <?php echo number_format($s_st); ?> Pcs</td>
    </tr>
  </table>

  <table class="data-table" cellpadding="0" cellspacing="0">
    <thead>
      <tr>
        <th width="6%" class="text-center">#</th>
        <th width="15%" class="text-center">Date</th>
        <th width="40%">Item Name</th>
        <th width="13%" class="text-center">In</th>
        <th width="13%" class="text-center">Out</th>
        <th width="13%" class="text-center">Stock</th>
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
            <td width="6%" class="text-center"><?php echo $sl++; ?></td>
            <td width="15%" class="text-center"><?php echo date('d-m-Y', strtotime($item->date)); ?></td>
            <td width="40%"><strong><?php echo htmlspecialchars($item->name); ?></strong></td>
            <td width="13%" class="text-center"><?php echo $in_val; ?> Pcs</td>
            <td width="13%" class="text-center"><?php echo $out_val; ?> Pcs</td>
            <td width="13%" class="text-center"><strong><?php echo $st_val; ?> Pcs</strong></td>
          </tr>
        <?php } ?>
        <tr class="total-row">
          <td colspan="3" width="61%" class="text-right">GRAND TOTAL:</td>
          <td width="13%" class="text-center"><?php echo number_format($tot_in); ?> Pcs</td>
          <td width="13%" class="text-center"><?php echo number_format($tot_out); ?> Pcs</td>
          <td width="13%" class="text-center"><?php echo number_format($tot_st); ?> Pcs</td>
        </tr>
      <?php } else { ?>
        <tr>
          <td colspan="6" class="text-center">No records found.</td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

  <script>
    window.onload = function() {
      window.print();
    };
  </script>
</body>
</html>
