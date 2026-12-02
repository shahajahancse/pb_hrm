<!DOCTYPE html><html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Payment List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table{
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
            text-align: left;
        }

        th, td {
            padding: 8px;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        /* Modals are unaffected by nth-child due to being div wrappers outside tables */
        .clickable-amount {
            color: #0056b3;
            cursor: pointer;
        }

        .clickable-amount:hover {
            color: #003d82;
        }

        .inner-table {
            width: 100%;
            margin: 10px 0;
            background-color: #fff;
            border: 1px solid #ccc;
        }

        .inner-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .inner-table th {
            background-color: #f1f1f1;
        }

        /* Modal Styles */
        .custom-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
        }

        .custom-modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 900px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            position: relative;
        }

        .custom-modal-close {
            color: #999;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            margin-top: -10px;
        }

        .custom-modal-close:hover,
        .custom-modal-close:focus {
            color: #333;
            text-decoration: none;
        }

        .modal-title {
            margin-top: 0;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
            font-family: Arial, sans-serif;
            color: #333;
        }
    </style>
</head>
<body>
<?php $this->load->view('admin/head_bangla')?>
    <span style="justify-content: center;display: flex;margin-bottom: 15px;">Client Payment Report of <?= $first_date?> to <?= $second_date?></span>
    <table id="main-report-table">
        <thead style="font-size: 11px;">
            <tr>
                <th style="text-align:center">SL</th>
                <th style="text-align:center">Client Name</th>
                <th style="white-space:nowrap;text-align:center">Project Nmae</th>
                <th style="white-space:nowrap;text-align:center">Contact Person</th>
                <th style="text-align:center">Email</th>
                <th style="text-align:center">Mobile</th>
                <th style="white-space:nowrap;text-align:center">Payment Type</th>
                <th style="white-space:nowrap;text-align:center">Service Type</th>
                <th style="white-space:nowrap;text-align:center">Amount</th>
                <th style="white-space:nowrap;text-align:center"> Start Date</th>
                <th style="white-space:nowrap;text-align:center">End Date</th>
                <th style="text-align:center">Pay</th>
                <th style="text-align:center">Due</th>
                <th style="white-space:nowrap;text-align:center">Numbers of Due</th>
            </tr>
        </thead>
        <tbody style="font-size: 11px;">
            <?php
            $sl = 1;
            $modals = '';
            $grand_total_pay = 0;
            $grand_total_due = 0;
            if (!empty($grouped_data)) {
            foreach ($grouped_data as $client_id => $group) {
                $grand_total_pay += $group['total_pay'];
                $grand_total_due += $group['total_due'];
            ?>
                <tr>
                    <td><?= $sl++ ?></td>
                    <td style="white-space:nowrap"><?= htmlspecialchars($group['client_name']) ?></td>
                    <td style="white-space:nowrap"><?= htmlspecialchars($group['project_name']) ?></td>
                    <td style="white-space:nowrap"><?= htmlspecialchars($group['contact_person']) ?></td>
                    <td style="white-space:nowrap"><?= htmlspecialchars($group['person_email_a']) ?></td>
                    <td style="white-space:nowrap"><?= htmlspecialchars($group['person_phn_a']) ?></td>
                    <td style="white-space:nowrap"><?= htmlspecialchars($group['service_type'] == 2 ? "Monthly" : ($group['service_type'] ?"Yearly": "Weekly")) ?></td>
                    <td style="white-space:nowrap"><?= htmlspecialchars($group['method'] == 1 ? "Prepaid" : "Postpaid" ) ?></td>
                    <td style="white-space:nowrap"><?= htmlspecialchars($group['amount']) ?></td>
                    <td style="white-space:nowrap"><?= date('d M Y',strtotime(htmlspecialchars($group['start_date']))) ?></td>
                    <td style="white-space:nowrap"><?= date('d M Y',strtotime(htmlspecialchars($group['contact_end']))) ?></td>
                    <td>
                        <?php if ($group['total_pay'] > 0): ?>
                            <span class="clickable-amount" onclick="openModal('pay-modal-<?= $client_id ?>')"><?= number_format($group['total_pay'], 2) ?></span>
                        <?php else: ?>
                            0.00
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($group['total_due'] > 0): ?>
                            <span class="clickable-amount" onclick="openModal('due-modal-<?= $client_id ?>')"><?= number_format($group['total_due'], 2) ?></span>
                        <?php else: ?>
                            0.00
                        <?php endif; ?>
                    </td>
                    <td><?= count($group['due_list']) ?></td>
                </tr>

                <?php
                // Build modals HTML to output outside the table later
                if (count($group['pay_list']) > 0):
                    ob_start();
                ?>
                <div id="pay-modal-<?= $client_id ?>" class="custom-modal">
                    <div class="custom-modal-content">
                        <span class="custom-modal-close" onclick="closeModal('pay-modal-<?= $client_id ?>')">&times;</span>
                        <h3 class="modal-title">Pay Details for <?= htmlspecialchars($group['client_name']) ?></h3>
                        <table class="inner-table">
                            <thead>
                                <tr>
                                    <th>Sl. No.</th>
                                    <th>Invoice Number</th>
                                    <th>Method</th>
                                    <th>Amount</th>
                                    <th>Payment Month</th>
                                    <th>Payment Date</th>
                                    <th>Pay Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach ($group['pay_list'] as $pay): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= $pay->invoice_no ?></td>
                                    <td><?= $pay->method == 1 ? "Cash" : "Bank" ?></td>
                                    <td><?= number_format($pay->amount, 2) ?></td>
                                    <td><?= date("F Y",strtotime($pay->pay_month)) ?></td>
                                    <td><?= date("d-M-Y",strtotime($pay->recived_date)) ?></td>
                                    <td><?= number_format($pay->pay_amount, 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php
                    $modals .= ob_get_clean();
                endif;
                ?>

                <?php if (count($group['due_list']) > 0):
                    ob_start();
                ?>
                <div id="due-modal-<?= $client_id ?>" class="custom-modal">
                    <div class="custom-modal-content">
                        <span class="custom-modal-close" onclick="closeModal('due-modal-<?= $client_id ?>')">&times;</span>
                        <h3 class="modal-title">Due Details for <?= htmlspecialchars($group['client_name']) ?></h3>
                        <table class="inner-table">
                            <thead>
                                <tr>
                                    <th>Sl. No.</th>
                                    <th>Method</th>
                                    <th>Amount</th>
                                    <th>Due Month</th>
                                    <th>Due Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach ($group['due_list'] as $due): ?>
                                <tr>
                                    <td><?= $i++?></td>
                                    <td><?= $due->method == 1 ? "Cash" : "Bank" ?></td>
                                    <td><?= number_format($due->amount, 2) ?></td>
                                    <td><?= date("F Y",strtotime($due->pay_month)) ?></td>
                                    <td><?= number_format($due->due, 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php
                    $modals .= ob_get_clean();
                endif;
                ?>

            <?php }
            } ?>
            <tr style="background-color: #e9ecef; font-weight: bold;">
                <td colspan="11" style="text-align: right;">Grand Total:</td>
                <td><?= isset($grand_total_pay) ? number_format($grand_total_pay, 2) : '0.00' ?></td>
                <td><?= isset($grand_total_due) ? number_format($grand_total_due, 2) : '0.00' ?></td>
            </tr>
            <?php
            function getPaymentTypeLabel($paymentType) {
                $labels = [
                    1 => 'Weekly',
                    2 => 'Monthly',
                    3 => 'Yearly'
                ];
                return isset($labels[$paymentType]) ? $labels[$paymentType] : 'Unknown';
            }
            ?>
        </tbody>
    </table>

    <!-- Modals Output -->
    <?= isset($modals) ? $modals : '' ?>

    <script>
        function openModal(modalId) {
            var modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = 'block';
            }
        }

        function closeModal(modalId) {
            var modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = 'none';
            }
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            if (event.target.classList.contains('custom-modal')) {
                event.target.style.display = "none";
            }
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                var modals = document.getElementsByClassName('custom-modal');
                for (var i = 0; i < modals.length; i++) {
                    modals[i].style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>
