<?php 
    $session = $this->session->userdata('username'); 
    $vendors = isset($vendors) && !empty($vendors) ? $vendors : $this->db->get('lunch_vendor_list')->result();
    $vendor_map = [];
    foreach ($vendors as $v) {
        $vendor_map[$v->id] = $v->name;
    }
    $last_paid_to_date = (!empty($last_payment) && !empty($last_payment->to_date)) ? $last_payment->to_date : null;
?>
<table class="table table-bordered table-striped table-hover" id="mySnackTable">
    <thead>
        <tr class="active">
            <th style="width: 50px; text-align: center;">SL</th>
            <th>Date</th>
            <th>Snack Name</th>
            <th style="text-align: center;">Snack Qty</th>
            <th style="text-align: right;">Rate (TK)</th>
            <th style="text-align: right;">Total Amount (TK)</th>
            <th>Remarks</th>
            <th style="text-align: center; width: 140px;">Voucher Files</th>
            <th style="text-align: right; width: 100px;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($payment_data)): ?>
            <?php foreach ($payment_data as $key => $row): 
                $v1_id = isset($row->vendor_one) ? $row->vendor_one : 1;
                $v2_id = isset($row->vendor_two) ? $row->vendor_two : 2;
                $v1_name = isset($vendor_map[$v1_id]) ? $vendor_map[$v1_id] : 'Vendor 1';
                $v2_name = isset($vendor_map[$v2_id]) ? $vendor_map[$v2_id] : 'Vendor 2';
                $v1_qty = isset($row->vendor_one_qty) ? $row->vendor_one_qty : $row->qty;
                $v2_qty = isset($row->vendor_two_qty) ? $row->vendor_two_qty : 0;
                $v1_amt = isset($row->vendor_one_amt) ? $row->vendor_one_amt : $row->total_amt;
                $v2_amt = isset($row->vendor_two_amt) ? $row->vendor_two_amt : 0.00;
                $is_settled = ($last_paid_to_date && $row->date <= $last_paid_to_date);
            ?>
            <tr>
                <td style="text-align: center; font-weight: bold;"><?php echo $key + 1; ?></td>
                <td>
                    <i class="fa fa-calendar text-muted"></i>
                    <?php echo date('d-m-Y', strtotime($row->date)); ?>
                    <?php if ($is_settled): ?>
                        <span class="label label-success" style="font-size: 10px; margin-left: 5px; padding: 2px 6px; border-radius: 3px;" title="Payment settled up to <?= date('d-m-Y', strtotime($last_paid_to_date)) ?>">Settled</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (!empty($row->snack_name)): ?>
                        <?= htmlspecialchars($row->snack_name) ?>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td style="text-align: center; color: #0177bc; font-weight: bold; cursor: pointer;" 
                    title="<?php echo htmlspecialchars($v1_name . ': ' . $v1_qty . ' | ' . $v2_name . ': ' . $v2_qty); ?>">
                    <?php echo $row->qty; ?>
                    <?php if ($v2_qty > 0): ?>
                        <small class="text-muted" style="display: block; font-size: 11px;">(<?= $v1_qty ?> + <?= $v2_qty ?>)</small>
                    <?php endif; ?>
                </td>
                <td style="text-align: right;">
                    <?php echo number_format($row->rate, 2); ?>
                </td>
                <td style="text-align: right; font-weight: bold; color: #16a34a; cursor: pointer;"
                    title="<?php echo htmlspecialchars($v1_name . ': ' . number_format($v1_amt, 2) . ' TK | ' . $v2_name . ': ' . number_format($v2_amt, 2) . ' TK'); ?>">
                    <?php echo number_format($row->total_amt, 2); ?>
                </td>
                <td>
                    <?php if (!empty($row->remarks)): ?>
                        <span title="<?php echo htmlspecialchars($row->remarks); ?>">
                            <?php echo htmlspecialchars(implode(' ', array_slice(explode(' ', $row->remarks), 0, 6))); ?>
                        </span>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td style="text-align: center;">
                    <div style="display: flex; gap: 4px; justify-content: center; flex-wrap: wrap;">
                        <?php if (!empty($row->file) && file_exists('./' . $row->file)): ?>
                            <a href="<?php echo base_url($row->file); ?>" target="_blank" class="btn btn-default btn-xs" title="View Slip 1 (<?= $v1_name ?>)" style="padding: 2px 5px; color: #dc2626;">
                                <i class="fa fa-file-text-o"></i> 1
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($row->file2) && file_exists('./' . $row->file2)): ?>
                            <a href="<?php echo base_url($row->file2); ?>" target="_blank" class="btn btn-default btn-xs" title="View Slip 2 (<?= $v2_name ?>)" style="padding: 2px 5px; color: #0284c7;">
                                <i class="fa fa-file-text-o"></i> 2
                            </a>
                        <?php endif; ?>
                        <?php if (empty($row->file) && empty($row->file2)): ?>
                            <span class="text-muted"><i class="fa fa-minus"></i></span>
                        <?php endif; ?>
                    </div>
                </td>
                <td style="text-align: right;">
                    <div class="dropdown">
                        <button class="btn btn-primary btn-xs dropdown-toggle" type="button" id="snackActionBtn<?= $row->id ?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 4px 10px; border-radius: 4px;">
                            Action <span class="caret"></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right list-group" aria-labelledby="snackActionBtn<?= $row->id ?>">
                            <?php if ($is_settled): ?>
                                <a href="javascript:void(0)" class="dropdown-item list-group-item text-muted" onclick="Swal.fire({icon: 'warning', title: 'Settled / Locked', text: 'Payment already finalized up to <?= date('d-m-Y', strtotime($last_paid_to_date)) ?>. Editing is locked.'});" style="opacity: 0.6; cursor: not-allowed;">
                                    <i class="fa fa-lock text-muted"></i> Edit (Locked)
                                </a>
                                <a href="javascript:void(0)" class="dropdown-item list-group-item text-muted" onclick="Swal.fire({icon: 'warning', title: 'Settled / Locked', text: 'Payment already finalized up to <?= date('d-m-Y', strtotime($last_paid_to_date)) ?>. Deletion is locked.'});" style="opacity: 0.6; cursor: not-allowed;">
                                    <i class="fa fa-lock text-muted"></i> Delete (Locked)
                                </a>
                            <?php else: ?>
                                <a href="javascript:void(0)" class="dropdown-item list-group-item" onclick="edit_vendor_snack(<?php echo $row->id; ?>)">
                                    <i class="fa fa-pencil text-primary"></i> Edit
                                </a>
                                <a href="javascript:void(0)" class="dropdown-item list-group-item text-danger" onclick="delete_vendor_snack(<?php echo $row->id; ?>)">
                                    <i class="fa fa-trash text-danger"></i> Delete
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($row->file)): ?>
                                <a class="dropdown-item list-group-item" href="<?php echo base_url($row->file); ?>" target="_blank">
                                    <i class="fa fa-file text-info"></i> View File 1
                                </a>
                                <a class="dropdown-item list-group-item" href="<?php echo base_url($row->file); ?>" download>
                                    <i class="fa fa-download text-success"></i> Download 1
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($row->file2)): ?>
                                <a class="dropdown-item list-group-item" href="<?php echo base_url($row->file2); ?>" target="_blank">
                                    <i class="fa fa-file text-info"></i> View File 2
                                </a>
                                <a class="dropdown-item list-group-item" href="<?php echo base_url($row->file2); ?>" download>
                                    <i class="fa fa-download text-success"></i> Download 2
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" style="text-align: center; color: red; padding: 20px;">
                    <i class="fa fa-info-circle fa-2x"></i><br>No Vendor Snack Records Found for Selected Date Range
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<script type="text/javascript" src="https://cdn.jsdelivr.net/gh/alfrcr/paginathing/dist/paginathing.min.js"></script>
<script type="text/javascript">
    jQuery(document).ready(function($) {
        <?php if (!empty($payment_data) && count($payment_data) > 31): ?>
        $('#mySnackTable tbody').paginathing({
            perPage: 31,
            insertAfter: '#mySnackTable',
            pageNumbers: true,
            limitPagination: 4,
            ulClass: 'pagination flex-wrap justify-content-center'
        });
        <?php endif; ?>
    });
</script>
