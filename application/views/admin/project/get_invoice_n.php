<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?= isset($invoice_data->id) ? (int)$invoice_data->id : 0 ?></title>
    <style>
        :root {
            --primary: #1d4ed8;
            --primary-soft: #dbeafe;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
            --bg: #f3f6fb;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 24px;
            background: var(--bg);
            font-family: "Segoe UI", Tahoma, sans-serif;
            color: var(--text);
        }

        .invoice {
            max-width: 920px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }

        .invoice-head {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
            color: #fff;
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .invoice-head h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: .4px;
        }

        .invoice-meta {
            text-align: right;
            font-size: 14px;
            line-height: 1.7;
        }

        .invoice-body {
            padding: 24px;
        }

        .party-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 18px;
        }

        .party-card {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px;
            background: #fff;
        }

        .party-card h3 {
            margin: 0 0 8px 0;
            font-size: 13px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            font-size: 14px;
        }

        th {
            background: var(--primary-soft);
            color: #1e3a8a;
            font-weight: 700;
        }

        .total-row td {
            font-weight: 700;
            background: #f8fafc;
        }

        .meta-box {
            margin-top: 16px;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px;
            background: #fff;
            font-size: 14px;
            line-height: 1.8;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background: #e0ecff;
            color: #1d4ed8;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .invoice { box-shadow: none; border: none; border-radius: 0; }
        }
    </style>
</head>
<body>
<?php
    $invoiceId = isset($invoice_data->id) ? (int)$invoice_data->id : 0;
    $invoiceDate = !empty($invoice_data->date) ? date('d M Y', strtotime($invoice_data->date)) : '-';
    $amount = isset($invoice_data->pyment_amount) ? $invoice_data->pyment_amount : 0;
    $title = isset($invoice_data->title) ? $invoice_data->title : '-';
    $clientName = isset($invoice_data->client_name) ? $invoice_data->client_name : '-';
    $paymentWay = !empty($invoice_data->payment_way) ? $invoice_data->payment_way : '-';
    $paymentFor = (isset($invoice_data->payment_for) && (int)$invoice_data->payment_for === 2) ? 'Service Payment' : 'Software Payment';
?>
    <div class="invoice">
        <div class="invoice-head">
            <h1>Invoice</h1>
            <div class="invoice-meta">
                <div><strong>#<?= $invoiceId ?></strong></div>
                <div><?= $invoiceDate ?></div>
            </div>
        </div>

        <div class="invoice-body">
            <div class="party-grid">
                <div class="party-card">
                    <h3>Pay To</h3>
                    <div>Mysoftheaven LTD</div>
                    <div>Shapla House 363/H/2</div>
                    <div>North Pirerbag, Dhaka-1207</div>
                </div>
                <div class="party-card">
                    <h3>Bill To</h3>
                    <div><?= $clientName ?></div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th style="width: 160px;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= $title ?></td>
                        <td>BDT <?= $amount ?></td>
                    </tr>
                    <tr class="total-row">
                        <td>Grand Total</td>
                        <td>BDT <?= $amount ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="meta-box">
                <div><strong>Payment For:</strong> <span class="badge"><?= $paymentFor ?></span></div>
                <div><strong>Payment Way:</strong> <?= $paymentWay ?></div>
                <div><strong>Created At:</strong> <?= !empty($invoice_data->create_at) ? $invoice_data->create_at : '-' ?></div>
            </div>
        </div>
    </div>
</body>
</html>
