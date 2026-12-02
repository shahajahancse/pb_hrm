<?php
// Calculate total logic in JS or PHP? easier in JS for live update
?>
<div class="modal-header">
    <h5 class="modal-title" style="float: left" id="editTAModalLabel">Edit TA Claim - Movement #<?php echo $movement->id; ?></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php //echo site_url('new_movement/update_expenses'); ?>
<form action="" method="post" id="form_edit_expenses_data">
    <div class="modal-body" style="top: -15px; margin-bottom: -35px">
        <input type="hidden" name="movement_id" value="<?php echo $movement->id; ?>">

        <div class="alert alert-info py-2" style="font-size: 13px;">
            <strong>Employee:</strong> <?php echo $movement->first_name . ' ' . $movement->last_name; ?> <br>
            <strong>Purpose:</strong> <?php echo $movement->purpose; ?>
        </div>

        <table class="table table-bordered table-sm">
            <thead class="bg-light">
                <tr>
                    <th width="20%">Travel Details</th>
                    <th width="20%">Transport</th>
                    <th width="15%">Amount</th>
                    <th width="15%">Modify</th>
                    <th width="30%">Note</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                $modify_total = 0;
                if(!empty($count_travels)):
                    foreach($count_travels as $travel):
                        $expenses = $this->New_movement_model->get_expenses_by_travel($movement->id, $travel->travel_id);
                        $true = true;
                        foreach ($expenses as $exp):
                            $exp->approve_amount = $exp->approve_amount == 0 ? $exp->amount : $exp->approve_amount;
                            $grand_total += $exp->amount;
                            $modify_total += $exp->approve_amount;
                ?>
                <tr>
                    <?php if($movement->type == 2) { ?>
                        <?php
                            $ttt = $this->db->where('id', $travel->travel_id)->get('new_movement_travels')->row();
                        ?>
                        <td rowspan="<?php echo $travel->total; ?>" class="align-middle">
                            <small class="travel-title">
                                <i class="fa fa-car mr-2"></i> <b>from</b>
                                <span> <?= $ttt->from_location; ?> </span>

                                <i class="fa fa-long-arrow-right mx-2 text-muted"></i> <b>to</b>
                                <span> <?= $ttt->to_location; ?> </span>
                            </small>
                        </td>
                    <?php } else { ?>
                        <?php if($true): ?>
                        <td rowspan="<?php echo $travel->total; ?>" class="align-middle">
                            <small class="travel-title">
                                <i class="fa fa-car mr-2"></i> <b>from</b>
                                <span class="location-text" data-lat="<?php echo $exp->start_lat; ?>" data-lng="<?php echo $exp->start_lng; ?>">
                                    <i class="fa fa-spinner fa-spin"></i> Loading...
                                </span>

                                <i class="fa fa-long-arrow-right mx-2 text-muted"></i> <b>to</b>

                                <?php if($exp->end_lat): ?>
                                    <span class="location-text" data-lat="<?php echo $exp->end_lat; ?>" data-lng="<?php echo $exp->end_lng; ?>">
                                        <i class="fa fa-spinner fa-spin"></i> Loading...
                                    </span>
                                <?php else: ?>
                                    <span class="text-warning">Running...</span>
                                <?php endif; ?>
                            </small>
                        </td>
                        <?php endif; ?>
                    <?php } ?>

                    <input type="hidden" name="expenses[<?php echo $exp->id; ?>][id]" value="<?php echo $exp->id; ?>">
                    <td>
                        <select name="expenses[<?php echo $exp->id; ?>][transport_type]" class="form-control form-control-sm">
                            <option value="Bus" <?php echo ($exp->transport_type == 'Bus') ? 'selected' : ''; ?>>Bus</option>
                            <option value="Rickshaw" <?php echo ($exp->transport_type == 'Rickshaw') ? 'selected' : ''; ?>>Rickshaw</option>
                            <option value="CNG" <?php echo ($exp->transport_type == 'CNG') ? 'selected' : ''; ?>>CNG</option>
                            <option value="Uber/RideShare" <?php echo ($exp->transport_type == 'Uber/RideShare') ? 'selected' : ''; ?>>Uber/RideShare</option>
                            <option value="Train" <?php echo ($exp->transport_type == 'Train') ? 'selected' : ''; ?>>Train</option>
                            <option value="Personal" <?php echo ($exp->transport_type == 'Personal') ? 'selected' : ''; ?>>Personal</option>
                            <option value="Other" <?php echo ($exp->transport_type == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control form-control-sm text-right expense-amount" name="expenses[<?php echo $exp->id; ?>][amount]" value="<?php echo $exp->amount; ?>" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control form-control-sm text-right expense-modified-amt" name="expenses[<?php echo $exp->id; ?>][modified_amt]" value="<?php echo $exp->approve_amount; ?>" required>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="expenses[<?php echo $exp->id; ?>][note]" value="<?php echo $exp->note; ?>">
                    </td>
                </tr>
                <?php $true = false; endforeach; endforeach; else: ?>
                    <tr><td colspan="4" class="text-center text-danger">No expenses found to edit.</td></tr>
                <?php endif; ?>
            </tbody>

            <tfoot>
                <tr>
                    <td colspan="2" class="text-right font-weight-bold">Total Claim:</td>
                    <td class="text-right font-weight-bold" id="total_claim_display"><?php echo number_format($grand_total, 2); ?></td>
                    <td class="text-right font-weight-bold" id="total_claim_modify"><?= number_format($modify_total, 2); ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="form-group">
             <label for="admin_note">Admin/HR Note (Optional)</label>
             <textarea class="form-control" name="ta_admin_note" rows="2" placeholder="Reason for modification..."><?=$movement->ta_admin_note?></textarea>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a class="btn btn-primary btn-update-expense">Update</a>
        <a class="btn btn-success btn-update-approve">Update & Approve</a>
    </div>
</form>

<script>
    $('.expense-amount').on('input', function() {
        var total = 0;
        $('.expense-amount').each(function() {
            var val = parseFloat($(this).val());
            if(!isNaN(val)) {
                total += val;
            }
        });
        $('#total_claim_display').text(total.toFixed(2));
    });

    $('.expense-modified-amt').on('input', function() {
        var total = 0;
        $('.expense-modified-amt').each(function() {
            var val = parseFloat($(this).val());
            if(!isNaN(val)) {
                total += val;
            }
        });
        $('#total_claim_modify').text(total.toFixed(2));
    });
</script>
<script>
    async function fetchAddresses() {
        const elements = document.querySelectorAll('.location-text');
        for (let el of elements) {
            const lat = el.getAttribute('data-lat');
            const lng = el.getAttribute('data-lng');

            if (lat && lng && lat != 0 && lng != 0) {
                try {
                    // Small delay to prevent rate limits or visual clash
                    await new Promise(r => setTimeout(r, 500));
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`);
                    const data = await res.json();
                    if (data && data.display_name) {
                        const parts = data.display_name.split(',');
                        // Show first 2 parts (Area, Thana) + small 3rd part (District)
                        // User wanted concise: "Mollapara, Pirerbag, Dhaka"
                        // I will slice 0,2 and join.
                        el.innerHTML = `<i class="fa fa-map-marker text-danger"></i> ` + parts.slice(0, 3).join(',');
                    }
                } catch (e) { console.log("Geocode error"); }
            } else {
                 el.innerHTML = "Unknown Location";
            }
        }
    }
    fetchAddresses();
</script>
