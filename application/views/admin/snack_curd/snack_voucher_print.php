<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Snack Vendor Payment Invoice #<?= $payment->id ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #333;
            margin: 20px;
            background-color: #f8fafc;
        }
        .voucher-box {
            border: 2px solid #333;
            padding: 22px;
            border-radius: 6px;
            max-width: 820px;
            margin: 0 auto 30px auto;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        .header-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 10px 0 15px 0;
            border-bottom: 2px solid #333;
            padding-bottom: 6px;
        }
        .vendor-badge-header {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 10px 14px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .vendor-name-title {
            font-size: 16px;
            font-weight: bold;
            color: #0177bc;
        }
        table.info-table {
            width: 100%;
            margin-bottom: 0px;
        }
        table.info-table td {
            padding: 4px 0;
            vertical-align: top;
        }
        table.details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table.details-table th, table.details-table td {
            border: 1px solid #333;
            padding: 8px 12px;
        }
        table.details-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .right { text-align: right; }
        .center { text-align: center; }
        .toolbar {
            max-width: 820px;
            margin: 0 auto 20px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            padding: 12px 18px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        .btn {
            background: #0177bc;
            padding: 7px 16px;
            cursor: pointer;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
        }
        .btn:hover {
            background: #025f95;
            color: #fff;
        }
        .btn-default {
            background: #e2e8f0;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .btn-default:hover {
            background: #cbd5e1;
            color: #1e293b;
        }
        .page-break {
            page-break-after: always;
            break-after: page;
        }
        @media print {
            .no-print, .toolbar {
                display: none !important;
            }
            body {
                margin: 0;
                padding: 0;
                background: #fff;
            }
            .voucher-box {
                box-shadow: none;
                border: 2px solid #333;
                margin: 0 auto;
                page-break-after: always;
                break-after: page;
            }
            .voucher-box:last-child {
                page-break-after: avoid;
                break-after: avoid;
            }
        }
    </style>
</head>
<body>

<?php
    $vendor_map = [];
    if (!empty($vendors)) {
        foreach ($vendors as $v) {
            $vendor_map[$v->id] = $v->name;
        }
    }
    $v1_id = isset($payment->vendor_one) ? $payment->vendor_one : 1;
    $v2_id = isset($payment->vendor_two) ? $payment->vendor_two : 2;
    $v1_name = isset($vendor_map[$v1_id]) ? $vendor_map[$v1_id] : 'Vendor One';
    $v2_name = isset($vendor_map[$v2_id]) ? $vendor_map[$v2_id] : 'Vendor Two';

    // Vendor 1 calculations
    $v1_qty  = isset($payment->vendor_one_qty) ? (int)$payment->vendor_one_qty : (int)$payment->total_qty;
    $v1_amt  = isset($payment->vendor_one_amt) ? (float)$payment->vendor_one_amt : (float)$payment->pay_amount;
    $v1_net  = isset($payment->one_net_pay) ? (float)$payment->one_net_pay : (float)$payment->net_payment;
    $v1_paid = isset($payment->one_paid_amt) ? (float)$payment->one_paid_amt : (float)$payment->paid_amount;
    $v1_due  = isset($payment->vendor_one_due) ? (float)$payment->vendor_one_due : (float)$payment->due;
    $v1_prev = max(0, $v1_net - $v1_amt);

    // Vendor 2 calculations
    $v2_qty  = isset($payment->vendor_two_qty) ? (int)$payment->vendor_two_qty : 0;
    $v2_amt  = isset($payment->vendor_two_amt) ? (float)$payment->vendor_two_amt : 0.00;
    $v2_net  = isset($payment->two_net_pay) ? (float)$payment->two_net_pay : 0.00;
    $v2_paid = isset($payment->two_paid_amt) ? (float)$payment->two_paid_amt : 0.00;
    $v2_due  = isset($payment->vendor_two_due) ? (float)$payment->vendor_two_due : 0.00;
    $v2_prev = max(0, $v2_net - $v2_amt);

    // Activity flags
    $has_v1 = ($v1_qty > 0 || $v1_amt > 0 || $v1_paid > 0 || $v1_due > 0 || ($v2_amt == 0 && $v2_paid == 0));
    $has_v2 = ($v2_qty > 0 || $v2_amt > 0 || $v2_paid > 0 || $v2_due > 0);

    // Filter by requested vendor target
    $show_v1 = false;
    $show_v2 = false;

    if ($vendor_target == 1 || $vendor_target === '1') {
        $show_v1 = true;
    } elseif ($vendor_target == 2 || $vendor_target === '2') {
        $show_v2 = true;
    } else {
        // 'all' or default
        $show_v1 = $has_v1;
        $show_v2 = $has_v2;
    }
?>

<!-- Top Action Toolbar -->
<div class="toolbar no-print">
    <div>
        <strong style="color: #0177bc; font-size: 15px;">Vendor Invoice Print</strong>
        <span style="color: #64748b; margin-left: 8px;">(Voucher #SVP-<?= str_pad($payment->id, 5, '0', STR_PAD_LEFT) ?>)</span>
    </div>
    <div style="display: flex; gap: 8px; align-items: center;">
        <?php if ($has_v1 && $has_v2): ?>
            <a href="<?= site_url('admin/snack_curd/print_snack_voucher/' . $payment->id . '/1') ?>" class="btn <?= ($vendor_target == 1) ? 'btn-primary' : 'btn-default' ?>">
                <?= htmlspecialchars($v1_name) ?> Invoice
            </a>
            <a href="<?= site_url('admin/snack_curd/print_snack_voucher/' . $payment->id . '/2') ?>" class="btn <?= ($vendor_target == 2) ? 'btn-primary' : 'btn-default' ?>">
                <?= htmlspecialchars($v2_name) ?> Invoice
            </a>
            <a href="<?= site_url('admin/snack_curd/print_snack_voucher/' . $payment->id) ?>" class="btn <?= (empty($vendor_target) || $vendor_target === 'all') ? 'btn-primary' : 'btn-default' ?>">
                All Invoices
            </a>
        <?php endif; ?>
        <button type="button" class="btn" onclick="window.print()" style="background: #16a34a;">
            <i class="fa fa-print"></i> Print Invoice
        </button>
    </div>
</div>

<!-- =========================================================================
     VENDOR ONE INVOICE
     ========================================================================= -->
<?php if ($show_v1): ?>
<div class="voucher-box" id="voucher-vendor-1">
    <?php $this->load->view('admin/head_bangla'); ?>
    <div class="header-title">SNACK VENDOR PAYMENT INVOICE</div>

    <div class="vendor-badge-header">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #cbd5e1; padding-bottom: 6px; margin-bottom: 6px;">
            <div class="vendor-name-title">
                Vendor: <?= htmlspecialchars($v1_name) ?>
            </div>
            <div style="font-size: 14px; font-weight: bold; color: #334155;">
                Voucher No: SVP-<?= str_pad($payment->id, 5, '0', STR_PAD_LEFT) ?>-V1
            </div>
        </div>
        <table class="info-table">
            <tr>
                <td style="width: 50%;"><strong>Billing Period:</strong> <?= date('d-m-Y', strtotime($payment->from_date)) ?> to <?= date('d-m-Y', strtotime($payment->to_date)) ?></td>
                <td style="width: 50%; text-align: right;"><strong>Payment Date:</strong> <?= date('d M, Y', strtotime($payment->date)) ?></td>
            </tr>
            <tr>
                <td><strong>Status:</strong> <?= $v1_due <= 0 ? '<span style="color: green; font-weight: bold;">FULLY PAID</span>' : '<span style="color: red; font-weight: bold;">PARTIAL / DUE</span>' ?></td>
                <td style="text-align: right;"><strong>Invoice For:</strong> <?= htmlspecialchars($v1_name) ?></td>
            </tr>
            <?php if (!empty($payment->remarks)): ?>
            <tr>
                <td colspan="2"><strong>Remarks:</strong> <?= htmlspecialchars($payment->remarks) ?></td>
            </tr>
            <?php endif; ?>
        </table>
    </div>

    <table class="details-table">
        <thead>
            <tr>
                <th>Description</th>
                <th class="center" style="width: 120px;">Qty</th>
                <th class="right" style="width: 180px;">Amount (TK)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Previous Balance Due</td>
                <td class="center">-</td>
                <td class="right"><?= number_format($v1_prev, 2) ?></td>
            </tr>
            <tr>
                <td>Current Period Snack Bill (<?= date('d-m-Y', strtotime($payment->from_date)) ?> to <?= date('d-m-Y', strtotime($payment->to_date)) ?>)</td>
                <td class="center"><?= $v1_qty ?> pcs</td>
                <td class="right"><?= number_format($v1_amt, 2) ?></td>
            </tr>
            <tr style="background: #fafafa; font-weight: bold;">
                <td colspan="2">Total Net Payable Amount</td>
                <td class="right"><?= number_format($v1_net, 2) ?></td>
            </tr>
            <tr style="font-weight: bold; color: green;">
                <td colspan="2">Amount Paid in this Voucher</td>
                <td class="right"><?= number_format($v1_paid, 2) ?></td>
            </tr>
            <tr style="background: #fff0f0; font-weight: bold; color: red;">
                <td colspan="2">Remaining Due Balance</td>
                <td class="right"><?= number_format($v1_due, 2) ?></td>
            </tr>
        </tbody>
    </table>

    <table style="width: 100%; margin-top: 75px;">
        <tr>
            <td style="text-align: center; width: 33%;">
                <div style="border-top: 1px dotted #333; width: 160px; margin: 0 auto; padding-top: 5px;">
                    <strong>Prepared By</strong>
                </div>
            </td>
            <td style="text-align: center; width: 33%;">
                <div style="border-top: 1px dotted #333; width: 160px; margin: 0 auto; padding-top: 5px;">
                    <strong>Checked By</strong>
                </div>
            </td>
            <td style="text-align: center; width: 33%;">
                <div style="border-top: 1px dotted #333; width: 180px; margin: 0 auto; padding-top: 5px;">
                    <strong>Vendor Signature</strong><br>
                    <small style="color: #64748b;">(<?= htmlspecialchars($v1_name) ?>)</small>
                </div>
            </td>
        </tr>
    </table>
</div>
<?php endif; ?>

<!-- =========================================================================
     VENDOR TWO INVOICE
     ========================================================================= -->
<?php if ($show_v2): ?>
<div class="voucher-box" id="voucher-vendor-2">
    <?php $this->load->view('admin/head_bangla'); ?>
    <div class="header-title">SNACK VENDOR PAYMENT INVOICE</div>

    <div class="vendor-badge-header">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #cbd5e1; padding-bottom: 6px; margin-bottom: 6px;">
            <div class="vendor-name-title" style="color: #0d9488;">
                Vendor: <?= htmlspecialchars($v2_name) ?>
            </div>
            <div style="font-size: 14px; font-weight: bold; color: #334155;">
                Voucher No: SVP-<?= str_pad($payment->id, 5, '0', STR_PAD_LEFT) ?>-V2
            </div>
        </div>
        <table class="info-table">
            <tr>
                <td style="width: 50%;"><strong>Billing Period:</strong> <?= date('d-m-Y', strtotime($payment->from_date)) ?> to <?= date('d-m-Y', strtotime($payment->to_date)) ?></td>
                <td style="width: 50%; text-align: right;"><strong>Payment Date:</strong> <?= date('d M, Y', strtotime($payment->date)) ?></td>
            </tr>
            <tr>
                <td><strong>Status:</strong> <?= $v2_due <= 0 ? '<span style="color: green; font-weight: bold;">FULLY PAID</span>' : '<span style="color: red; font-weight: bold;">PARTIAL / DUE</span>' ?></td>
                <td style="text-align: right;"><strong>Invoice For:</strong> <?= htmlspecialchars($v2_name) ?></td>
            </tr>
            <?php if (!empty($payment->remarks)): ?>
            <tr>
                <td colspan="2"><strong>Remarks:</strong> <?= htmlspecialchars($payment->remarks) ?></td>
            </tr>
            <?php endif; ?>
        </table>
    </div>

    <table class="details-table">
        <thead>
            <tr>
                <th>Description</th>
                <th class="center" style="width: 120px;">Qty</th>
                <th class="right" style="width: 180px;">Amount (TK)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Previous Balance Due</td>
                <td class="center">-</td>
                <td class="right"><?= number_format($v2_prev, 2) ?></td>
            </tr>
            <tr>
                <td>Current Period Snack Bill (<?= date('d-m-Y', strtotime($payment->from_date)) ?> to <?= date('d-m-Y', strtotime($payment->to_date)) ?>)</td>
                <td class="center"><?= $v2_qty ?> pcs</td>
                <td class="right"><?= number_format($v2_amt, 2) ?></td>
            </tr>
            <tr style="background: #fafafa; font-weight: bold;">
                <td colspan="2">Total Net Payable Amount</td>
                <td class="right"><?= number_format($v2_net, 2) ?></td>
            </tr>
            <tr style="font-weight: bold; color: green;">
                <td colspan="2">Amount Paid in this Voucher</td>
                <td class="right"><?= number_format($v2_paid, 2) ?></td>
            </tr>
            <tr style="background: #fff0f0; font-weight: bold; color: red;">
                <td colspan="2">Remaining Due Balance</td>
                <td class="right"><?= number_format($v2_due, 2) ?></td>
            </tr>
        </tbody>
    </table>

    <table style="width: 100%; margin-top: 75px;">
        <tr>
            <td style="text-align: center; width: 33%;">
                <div style="border-top: 1px dotted #333; width: 160px; margin: 0 auto; padding-top: 5px;">
                    <strong>Prepared By</strong>
                </div>
            </td>
            <td style="text-align: center; width: 33%;">
                <div style="border-top: 1px dotted #333; width: 160px; margin: 0 auto; padding-top: 5px;">
                    <strong>Checked By</strong>
                </div>
            </td>
            <td style="text-align: center; width: 33%;">
                <div style="border-top: 1px dotted #333; width: 180px; margin: 0 auto; padding-top: 5px;">
                    <strong>Vendor Signature</strong><br>
                    <small style="color: #64748b;">(<?= htmlspecialchars($v2_name) ?>)</small>
                </div>
            </td>
        </tr>
    </table>
</div>
<?php endif; ?>

</body>
</html>
