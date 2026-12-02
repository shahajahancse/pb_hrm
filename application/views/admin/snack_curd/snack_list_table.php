<style>
    .snack-action-dropdown .dropdown-menu {
        min-width: 135px !important;
        border-radius: 6px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15) !important;
        border: 1px solid #dce2e6 !important;
        padding: 5px 0 !important;
        margin-top: 3px !important;
        text-align: left !important;
        text-align-last: left !important;
        background: #ffffff !important;
    }

    .snack-action-dropdown .dropdown-menu > li > a {
        display: flex !important;
        align-items: center !important;
        padding: 8px 16px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #2c3e50 !important;
        text-align: left !important;
        text-align-last: left !important;
        text-decoration: none !important;
        background: #ffffff !important;
        border: none !important;
        border-radius: 0 !important;
        width: 100% !important;
        height: auto !important;
        line-height: normal !important;
        margin: 0 !important;
        box-shadow: none !important;
        transition: background 0.15s ease, color 0.15s ease !important;
    }

    .snack-action-dropdown .dropdown-menu > li > a i {
        width: 18px !important;
        margin-right: 8px !important;
        text-align: center !important;
        font-size: 13px !important;
    }

    .snack-action-dropdown .dropdown-menu > li > a:hover,
    .snack-action-dropdown .dropdown-menu > li > a:focus {
        background-color: #0177bc !important;
        color: #ffffff !important;
        text-decoration: none !important;
    }

    .snack-action-dropdown .dropdown-menu > li > a:hover i,
    .snack-action-dropdown .dropdown-menu > li > a:focus i {
        color: #ffffff !important;
    }

    .snack-action-dropdown .dropdown-menu > li > a.item-delete {
        color: #e74c3c !important;
    }

    .snack-action-dropdown .dropdown-menu > li > a.item-delete:hover,
    .snack-action-dropdown .dropdown-menu > li > a.item-delete:focus {
        background-color: #e74c3c !important;
        color: #ffffff !important;
    }

    .snack-action-dropdown .dropdown-menu > li > a.item-delete:hover i,
    .snack-action-dropdown .dropdown-menu > li > a.item-delete:focus i {
        color: #ffffff !important;
    }
</style>

<table class="table table-hover" id="Snack_table" style="text-align-last: center;">
    <thead>
        <tr>
            <th style="text-align:center">Sl</th>
            <th style="text-align:center">Date</th>
            <th style="text-align:center">Days</th>
            <th style="text-align:center">Emp.Snack</th>
            <th style="text-align:center">Guest Snack</th>
            <th style="text-align:center">Total Snack</th>
            <th style="text-align:center">Rate</th>
            <th style="text-align:center">Emp.Cost</th>
            <th style="text-align:center">Guest Cost</th>
            <th style="text-align:center">Total Cost</th>
            <th style="text-align:center">Remarks</th>
            <?php if ($session['role_id'] == 1): ?>
                <th style="text-align:center">Edit Perm</th>
            <?php endif; ?>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($results)): ?>
            <?php foreach ($results as $key => $result) { ?>
            <tr>
                <td style="text-align:center"><?= $key + 1 ?></td>

                <?php 
                    $dateStr = $result->date;
                    $dayName = date("l", strtotime($dateStr));
                    $convertedDate = date('d-m-Y', strtotime($dateStr));
                    $is_settled = (!empty($last_paid_to_date) && $result->date <= $last_paid_to_date);
                ?>
                <td style="text-align:center"><?= $convertedDate ?></td>
                <td style="text-align:center"><?= $dayName ?></td>
                <td style="text-align:center"><?= $result->emp_m ?></td>
                <td style="text-align:center"><?= $result->guest_m ?></td>
                <td style="text-align:center; font-weight:bold;"><?= $result->total_m ?></td>
                <td style="text-align:center"><?= number_format((float)$result->rate, 2) ?></td>
                <td style="text-align:center"><?= number_format((float)$result->emp_cost, 2) ?></td>
                <td style="text-align:center"><?= number_format((float)$result->guest_cost, 2) ?></td>
                <td style="text-align:center; font-weight:bold;"><?= number_format((float)$result->total_cost, 2) ?></td>

                <?php if (!empty($result->bigcomment)): ?>
                    <td title="<?= htmlspecialchars($result->bigcomment); ?>" style="text-align:center">
                        <?= htmlspecialchars(implode(' ', array_slice(explode(' ', $result->bigcomment), 0, 4))); ?>
                    </td>
                <?php else: ?>
                    <td style="text-align:center">--</td>
                <?php endif; ?>

                <?php if ($session['role_id'] == 1): ?>
                <td style="text-align: center;">
                    <?php if ($is_settled): ?>
                        <span class="badge" style="background:#a0aec0; color:#fff; font-size:10px;" title="Payment finalized up to <?= date('d-m-Y', strtotime($last_paid_to_date)) ?>">
                            <i class="fa fa-lock"></i> Locked
                        </span>
                    <?php else: ?>
                        <input type="checkbox" name="" class="chkbox"
                            onchange='hrp(<?= $result->id ?>, <?= $result->if_eidit ?>)'
                            <?= ($result->if_eidit == 0) ? '' : 'checked' ?>>
                    <?php endif; ?>
                </td>
                <?php endif; ?>

                <td style="text-align: center;">
                    <div class="dropdown snack-action-dropdown">
                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="actionButton_<?= $result->id ?>"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 4px 12px !important; border-radius: 4px; font-weight: 500;">
                            Action <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="actionButton_<?= $result->id ?>">
                            <li>
                                <a href="<?= base_url('admin/snack_curd/details/' . $result->id . '/' . $result->date) ?>">
                                    <i class="fa fa-eye" style="color: #0177bc;"></i> Details
                                </a>
                            </li>
                            <?php if ($is_settled): ?>
                                <li>
                                    <a href="javascript:void(0);" onclick="Swal.fire({icon: 'warning', title: 'Payment Finalized', text: 'Payment already completed up to <?= date('d-m-Y', strtotime($last_paid_to_date)) ?>. Editing is locked.'});" style="color: #a0aec0; cursor: not-allowed;">
                                        <i class="fa fa-lock" style="color: #a0aec0;"></i> Edit (Locked)
                                    </a>
                                </li>
                                <?php if ($session['role_id'] == 1 || $session['role_id'] == 2): ?>
                                <li class="divider" style="margin: 2px 0;"></li>
                                <li>
                                    <a href="javascript:void(0);" onclick="Swal.fire({icon: 'warning', title: 'Payment Finalized', text: 'Payment already completed up to <?= date('d-m-Y', strtotime($last_paid_to_date)) ?>. Deletion is locked.'});" style="color: #a0aec0; cursor: not-allowed;">
                                        <i class="fa fa-lock" style="color: #a0aec0;"></i> Delete (Locked)
                                    </a>
                                </li>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if ($result->date == date('Y-m-d') || $result->if_eidit == 1 || $session['role_id'] == 1 || $session['role_id'] == 2): ?>
                                <li>
                                    <a href="<?= base_url('admin/snack_curd/today_snack/' . $result->id) ?>">
                                        <i class="fa fa-edit" style="color: #27ae60;"></i> Edit
                                    </a>
                                </li>
                                <?php endif; ?>
                                <?php if ($session['role_id'] == 1 || $session['role_id'] == 2): ?>
                                <li class="divider" style="margin: 2px 0;"></li>
                                <li>
                                    <a href="javascript:void(0);" class="item-delete" onclick="deleteSnack(<?= $result->id ?>)">
                                        <i class="fa fa-trash" style="color: #e74c3c;"></i> Delete
                                    </a>
                                </li>
                                <?php endif; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </td>
            </tr>
            <?php } ?>
        <?php else: ?>
            <tr>
                <td colspan="<?= ($session['role_id'] == 1) ? 13 : 12 ?>" style="text-align:center; padding: 20px; color:#888;">
                    No snack records found for this period.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
