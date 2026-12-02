<?php
$data = $snack;
$dateStr = !empty($data->date) ? $data->date : date('Y-m-d');
$dayName = date("l", strtotime($dateStr));
$convertedDate = date('d-m-Y', strtotime($dateStr));
$rate = (!empty($data->rate) && $data->rate > 0) ? (float)$data->rate : 15.00;
?>

<style>
    .panel {
        border-radius: 8px;
        box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        background: #fff;
        padding: 15px;
    }
    @media print {
        .no-print {
            display: none !important;
        }
    }
</style>

<div class="container-fluid">
    <div class="row no-print" style="margin-bottom: 15px;">
        <div class="col-md-12">
            <a href="<?= base_url('admin/snack_curd/snack_list') ?>" class="btn btn-default">
                <i class="fa fa-arrow-left"></i> Back to Snack List
            </a>
            <a href="<?= base_url('admin/snack_curd/today_snack/' . $data->id) ?>" class="btn btn-info pull-right" style="margin-left: 10px;">
                <i class="fa fa-edit"></i> Edit
            </a>
            <button onclick="window.print()" class="btn btn-primary pull-right">
                <i class="fa fa-print"></i> Print
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading" style="background:#f4f6f9; border-bottom:1px solid #e0e0e0; padding:10px 15px; border-radius:6px;">
                    <h4 style="margin:0; font-weight:bold; text-align:center;">
                        Snack Details - <?= $convertedDate; ?> (<?= $dayName; ?>)
                    </h4>
                </div>

                <div class="panel-body" style="padding-top: 15px;">
                    <table class="table table-bordered table-hover" style="text-align-last: center;">
                        <thead style="background:#eef2f7;">
                            <tr>
                                <th style="text-align:center; width:50px;">S.N</th>
                                <th style="text-align:left; padding-left:15px;">Employee Name</th>
                                <th style="text-align:center; width:120px;">P.Status</th>
                                <th style="text-align:center; width:120px;">Quantity</th>
                                <th style="text-align:center; width:140px;">Cost (Tk)</th>
                                <th style="text-align:center; width:250px;">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $numKey = 0; 
                                $total_qty = 0;
                                $total_cost = 0;
                            ?>
                            <?php if (!empty($snack_details)): ?>
                                <?php foreach ($snack_details as $key => $detail): ?>
                                    <?php 
                                        $numKey = $key + 1; 
                                        $emp_cost = (int)$detail->meal_amount * $rate;
                                        $total_qty += (int)$detail->meal_amount;
                                        $total_cost += $emp_cost;
                                    ?>
                                    <tr>
                                        <td style="text-align:center;"><?= $numKey ?></td>
                                        <td style="text-align:left; padding-left:15px;"><?= $detail->first_name . ' ' . $detail->last_name ?></td>
                                        <td style="text-align:center;"><?= !empty($detail->p_stutus) ? $detail->p_stutus : '-' ?></td>
                                        <td style="text-align:center;"><?= $detail->meal_amount ?></td>
                                        <td style="text-align:center;"><?= number_format($emp_cost, 2) ?></td>
                                        <td style="text-align:center;" title="<?= htmlspecialchars((string)$detail->comment); ?>">
                                            <?= !empty($detail->comment) ? htmlspecialchars($detail->comment) : '--' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <?php if (!empty($data->guest_m) && $data->guest_m > 0): ?>
                                <?php 
                                    $numKey++; 
                                    $guest_cost = (int)$data->guest_m * $rate;
                                    $total_qty += (int)$data->guest_m;
                                    $total_cost += $guest_cost;
                                ?>
                                <tr style="color:blue; font-weight:bold;">
                                    <td style="text-align:center;"><?= $numKey ?></td>
                                    <td style="text-align:left; padding-left:15px;">Guest Snack</td>
                                    <td style="text-align:center;">-</td>
                                    <td style="text-align:center;"><?= $data->guest_m ?></td>
                                    <td style="text-align:center;"><?= number_format($guest_cost, 2) ?></td>
                                    <td style="text-align:center;"><?= !empty($data->guest_ref_comment) ? htmlspecialchars($data->guest_ref_comment) : '--' ?></td>
                                </tr>
                            <?php endif; ?>

                            <tr style="background:#f9fbfd; font-weight:bold;">
                                <td colspan="3" style="text-align:right; padding-right:20px;">Total:</td>
                                <td style="text-align:center;"><?= $total_qty ?></td>
                                <td style="text-align:center;"><?= number_format($total_cost, 2) ?></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>

                    <br>

                    <!-- Summary Card -->
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered" style="text-align:center; background:#fafafa;">
                                <thead style="background:#eef2f7;">
                                    <tr>
                                        <th style="text-align:center;">Total Snack</th>
                                        <th style="text-align:center;">Employee Snack</th>
                                        <th style="text-align:center;">Guest Snack</th>
                                        <th style="text-align:center;">Rate</th>
                                        <th style="text-align:center;">Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="font-weight:bold;">
                                        <td><?= $data->total_m ?></td>
                                        <td><?= $data->emp_m ?></td>
                                        <td><?= $data->guest_m ?></td>
                                        <td><?= number_format($rate, 2) ?> Tk</td>
                                        <td style="color:#0177bc; font-size:16px;"><?= number_format((float)$data->total_cost, 2) ?> Tk</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <?php if (!empty($data->bigcomment)): ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div style="background:#fcf8e3; border:1px solid #faebcc; padding:12px; border-radius:5px; color:#8a6d3b;">
                                <strong>Remarks:</strong> <?= htmlspecialchars($data->bigcomment); ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>
