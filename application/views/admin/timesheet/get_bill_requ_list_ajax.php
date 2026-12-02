<table class="datatables-demo table table-striped table-bordered" id="bill_table" style="width:100%">
  <thead>
    <tr>
      <th class="text-center">No.</th>
      <th class="text-center">Date</th>
      <th class="text-center">Name</th>
      <th class="text-center">Bill Type</th>
      <th class="text-center">Number</th>
      <th class="text-center">Amount</th>
      <th class="text-center">Minutes</th>
      <th class="text-center">Packages</th>
      <th class="text-center">App. Amount</th>
      <th class="text-center">Status</th>
      <th class="text-center">Remarks</th>
      <th class="text-center">Action</th>
      <th class="text-center">
        <label style="margin-bottom: 0; cursor: pointer; font-weight: 700;">
          <input type="checkbox" id="master_select_all_ajax" onclick="toggle_select_all(this)"> Select All
        </label>
      </th>
    </tr>
  </thead>
  <tbody>
    <?php if(!empty($mobiles)): ?>
      <?php foreach($mobiles as $key => $rows): ?>
        <tr>
          <td class="text-center"><?php echo ($key+1)."."; ?></td>
          <td class="text-center"><?php echo date('d M Y', strtotime($rows->created_at)); ?></td>
          <td class="text-center"><?php echo $rows->first_name." ".$rows->last_name; ?></td>
          <td class="text-center"><?php echo $rows->purpose?></td>
          <td class="text-center"><?php echo '0'.$rows->mobile_no?></td>
          <td class="text-center"><?php echo $rows->amount; ?></td>
          <td class="text-center"><?php echo $rows->minutes; ?></td>
          <td class="text-center"><?php echo $rows->packages; ?></td>
          <td class="text-center"><?php echo $rows->approved_amount=='' || $rows->approved_amount==null ? '0': $rows->approved_amount; ?></td>
          <td class="text-center">
            <?php if ($rows->status == 1) {
              $status = "<span class='badge badge-warning' style='background-color: #ffbb33; color: #fff; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 11px;'><i class='fa fa-clock-o'></i> Pending</span>";
            } elseif ($rows->status == 2) {
              $status = "<span class='badge badge-success' style='background-color: #28a745; color: #fff; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 11px;'><i class='fa fa-check-circle'></i> Approved</span>";
            } elseif ($rows->status == 3) {
              $status = "<span class='badge badge-danger' style='background-color: #dc3545; color: #fff; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 11px;'><i class='fa fa-times-circle'></i> Rejected</span>";
            } elseif ($rows->status == 4) {
              $status = "<span class='badge badge-primary' style='background-color: #007bff; color: #fff; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 11px;'><i class='fa fa-money'></i> Paid</span>";
            } else {
              $status = "<span class='badge badge-info' style='background-color: #17a2b8; color: #fff; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 11px;'><i class='fa fa-dot-circle-o'></i> First Approve</span>";
            }
            ?>
            <?php echo $status; ?>
          </td>
          <td class="text-center" title="<?php echo $rows->remarks; ?>"><?php echo substr($rows->remarks, 0, 15); ?> ...</td>
          <td class="text-center">
            <div class="dropdown">
              <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="actionDropdown<?php echo $rows->id; ?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Actions <span class="caret"></span>
              </button>
                <ul class="dropdown-menu" aria-labelledby="actionDropdown<?php echo $rows->id; ?>">
                  <li>
                      <a href="javascript:void(0)" onclick="review_modal_data('<?php echo $rows->id; ?>')">
                          <b class="text-info">Review</b>
                      </a>
                  </li>
                  <?php if ($rows->status != 4) { ?>
                  <li>
                      <a href="javascript:void(0)" onclick="action_modal_data('<?php echo $rows->id; ?>','edit')">
                          <b class="text-primary">Edit</b>
                      </a>
                  </li>
                  <li>
                      <a href="javascript:void(0)" onclick="action_modal_data('<?php echo $rows->id; ?>','reject')">
                          <b class="text-danger">Reject</b>
                      </a>
                  </li>
                  <li>
                      <a href="javascript:void(0)" onclick="action_modal_data('<?php echo $rows->id; ?>','approve')">
                          <b class="text-success">Approve</b>
                      </a>
                  </li>
                  <?php } ?>
                  <?php if ($rows->status == 2) { ?>
                  <li>
                      <a href="javascript:void(0)" onclick="action_modal_data('<?php echo $rows->id; ?>','paid')">
                          <b class="text-primary">Paid</b>
                      </a>
                  </li>
                  <?php } ?>
                </ul>
            </div>
          </td>
          <td class="text-center">
            <input type="checkbox" class="checked_bill checkbox" value="<?php echo $rows->id; ?>" data-amount="<?php echo !empty($rows->amount) ? $rows->amount : 0; ?>" data-mamount="<?php echo !empty($rows->approved_amount) ? $rows->approved_amount : 0; ?>" />
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="13" class="text-center" style="color: #8898aa;">No bill requisitions found.</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>
