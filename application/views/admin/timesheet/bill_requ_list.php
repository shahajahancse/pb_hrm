<!-- Filter Section Top -->
<div style="background: #fff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); padding: 15px 20px; margin-bottom: 20px; border: 1px solid #e9ecef;">
    <div style="display: flex; align-items: flex-end; flex-wrap: wrap; gap: 15px;">
        <div class="form-group" style="margin-bottom: 0;">
            <label for="start_date" style="font-weight: 700; color: #32325d; font-size: 13px;">Start Date</label>
            <input type="date" id="start_date" name="start_date" oninput="get_bill_requ_list_ajax()" class="form-control" style="width: 170px;">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label for="end_date" style="font-weight: 700; color: #32325d; font-size: 13px;">End Date</label>
            <input type="date" id="end_date" name="end_date" oninput="get_bill_requ_list_ajax()" class="form-control" style="width: 170px;">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label for="bill_status" style="font-weight: 700; color: #32325d; font-size: 13px;">Bill Status</label>
            <select id="bill_status" name="bill_status" onchange="get_bill_requ_list_ajax()" class="form-control" style="width: 170px;">
                <option value="">All</option>
                <option value="1">Pending</option>
                <option value="5">First Approve</option>
                <option value="2">Approved</option>
                <option value="4">Paid</option>
                <option value="3">Rejected</option>
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label for="employee_id" style="font-weight: 700; color: #32325d; font-size: 13px;">Employee</label>
            <select id="employee_id" name="employee_id" onchange="get_bill_requ_list_ajax()" class="form-control" style="width: 220px;">
                <option value="">All</option>
                <?php if(!empty($all_employees)): ?>
                    <?php foreach($all_employees as $emp): ?>
                        <option value="<?php echo $emp->user_id; ?>"><?php echo $emp->first_name . ' ' . $emp->last_name; ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
    </div>
</div>

<!-- Bulk Action Section Top -->
<div style="background: #f8f9fe; border: 1px solid #e9ecef; border-radius: 12px; padding: 12px 20px; margin-bottom: 15px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <span style="font-weight: 700; color: #32325d; font-size: 14px;">
            <i class="fa fa-tasks" style="margin-right: 5px;"></i> Bulk Action:
        </span>
        <select class="form-control bulk_bill_status" style="display: inline-block; width: 180px;">
            <option value="">-- Select Status --</option>
            <option value="5">First Approve</option>
            <option value="2">Approve</option>
            <option value="4">Paid</option>
            <option value="3">Reject</option>
        </select>
        <button type="button" onclick="bulk_update_bill_status(this)" class="btn btn-success" style="border-radius: 20px; padding: 6px 20px; font-weight: 600;">
            <i class="fa fa-check-circle"></i> Submit
        </button>
    </div>
    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <span class="badge badge-info" style="font-size: 13px; padding: 8px 15px; border-radius: 20px; background-color: #0177bc; color: #fff;">
            Selected: <span class="selected_count">0</span> items
        </span>
        <span class="badge badge-success" style="font-size: 13px; padding: 8px 15px; border-radius: 20px; background-color: #2dce89; color: #fff;">
            Amount: <span class="selected_amount">0.00</span>
        </span>
        <span class="badge badge-warning" style="font-size: 13px; padding: 8px 15px; border-radius: 20px; background-color: #fb6340; color: #fff;">
            App. Amount: <span class="selected_m_amount">0.00</span>
        </span>
    </div>
</div>

<div id="bill_list_container">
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
          <input type="checkbox" id="master_select_all" onclick="toggle_select_all(this)"> Select All
        </label>
      </th>
    </tr>
  </thead>
  <tbody>
    <?php  foreach($mobiles as $key => $rows) { ?>
      <tr>
        <td  class="text-center"><?php echo ($key+1)."."; ?></td>
        <td  class="text-center"><?php echo date('d M Y',strtotime($rows->created_at)); ?></td>
        <td  class="text-center"><?php echo $rows->first_name." ".$rows->last_name; ?></td>
        <td  class="text-center"><?php echo $rows->purpose?></td>
        <td  class="text-center"><?php echo '0'.$rows->mobile_no?></td>
        <td  class="text-center"><?php echo $rows->amount; ?></td>
        <td  class="text-center"><?php echo $rows->minutes; ?></td>
        <td  class="text-center"><?php echo $rows->packages; ?></td>
        <td  class="text-center"><?php echo $rows->approved_amount=='' || $rows->approved_amount==null ? '0': $rows->approved_amount; ?></td>
        <td  class="text-center">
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
        <td  class="text-center" title="<?php echo $rows->remarks; ?>"><?php echo substr($rows->remarks, 0, 15); ?> ...</td>
        <td  class="text-center">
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
    <?php }?>
  </tbody>
</table>
</div>

<!-- Bulk Action Section Bottom -->
<div style="background: #f8f9fe; border: 1px solid #e9ecef; border-radius: 12px; padding: 12px 20px; margin-top: 15px; margin-bottom: 15px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <span style="font-weight: 700; color: #32325d; font-size: 14px;">
            <i class="fa fa-tasks" style="margin-right: 5px;"></i> Bulk Action:
        </span>
        <select class="form-control bulk_bill_status" style="display: inline-block; width: 180px;">
            <option value="">-- Select Status --</option>
            <option value="5">First Approve</option>
            <option value="2">Approve</option>
            <option value="4">Paid</option>
            <option value="3">Reject</option>
        </select>
        <button type="button" onclick="bulk_update_bill_status(this)" class="btn btn-success" style="border-radius: 20px; padding: 6px 20px; font-weight: 600;">
            <i class="fa fa-check-circle"></i> Submit
        </button>
    </div>
    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <span class="badge badge-info" style="font-size: 13px; padding: 8px 15px; border-radius: 20px; background-color: #0177bc; color: #fff;">
            Selected: <span class="selected_count">0</span> items
        </span>
        <span class="badge badge-success" style="font-size: 13px; padding: 8px 15px; border-radius: 20px; background-color: #2dce89; color: #fff;">
            Amount: <span class="selected_amount">0.00</span>
        </span>
        <span class="badge badge-warning" style="font-size: 13px; padding: 8px 15px; border-radius: 20px; background-color: #fb6340; color: #fff;">
            App. Amount: <span class="selected_m_amount">0.00</span>
        </span>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="mobileBillModal" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <?php echo form_open_multipart('admin/timesheet/bill_requisition_update', array('id' => 'mobileBillModalForm')); ?>
        <div class="modal-header" style="background-color: #3c8dbc; color: #fff;">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Bill Requisition Details</h4>
        </div>

        <div class="modal-body" id="mobileBillModalBody" style="padding-top: 0px !important;"> Loading... </div>
        <input type="hidden" name="action_type" id="action_type">
        <div class="modal-footer">
          <button type="submit" id="btnUpdate" class="btn btn-primary"> Update </button>
          <button type="submit" id="btnApprove" class="btn btn-success"> Approve </button>
          <button type="submit" id="btnPaid" class="btn btn-success"> Paid </button>
          <button type="submit" id="btnReject" class="btn btn-danger"> Reject </button>
          <button type="button" class="btn btn-default" data-dismiss="modal"> Close </button>
        </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>

<script>
  $(document).on('submit', '#mobileBillModalForm', function (e) {
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
      url: '<?php echo site_url("admin/timesheet/bill_requisition_update"); ?>',
      type: 'POST',
      data: formData,
      dataType: 'json',
      processData: false,
      contentType: false,
      success: function(response){
        if(response.status){
          alert(response.message);
          $('#mobileBillModal').modal('hide');
          location.reload();
        }else{
          alert(response.message);
        }
      },
      error: function(xhr){
        console.log(xhr.status);
        console.log(xhr.responseText);
      }
    });
  });
</script>

<script>
  function action_modal_data(id, action) {
    $.ajax({
      url: '<?php echo site_url("admin/timesheet/requisition_bill_modal") ?>',
      type: 'POST',
      dataType: 'json',
      data: {
        id: id
      },
      success: function(res) {
        let readonly = '';
        let tr = '';
        let mtr = '';
        let editable = (action == 'approve' || action == 'edit') ? true : false;
        if (res.type == 3) {
          readonly = 'readonly';
          if (editable) {
            tr = `
              <tr>
                <th>Minutes</th>
                <td>
                  <input oninput="calculate_amount()" type="number" class="form-control" name="minutes" value="${(res.minutes !== undefined && res.minutes !== null) ? res.minutes : 0}">
                </td>

                <th>Package/Internet</th>
                <td>
                  <input oninput="calculate_amount()" type="number" class="form-control" name="packages" value="${(res.packages !== undefined && res.packages !== null) ? res.packages : 0}">
                </td>
              </tr>
            `;
          } else {
            tr = `
              <tr>
                <th>Minutes</th>
                <td>${(res.minutes !== undefined && res.minutes !== null) ? res.minutes : 0}</td>
                <th>Package/Internet</th>
                <td>${(res.packages !== undefined && res.packages !== null) ? res.packages : 0}</td>
              </tr>
            `;
          }
          mtr = `
            <tr>
              <th>Employee</th>
              <td>${res.first_name} ${res.last_name}</td>

              <th>Mobile Number</th>
              <td>${res.mobile_no?.trim() ? '0' + res.mobile_no : 'N/A'}</td>
            </tr>
          `;
        } else {
          mtr = `
            <tr>
              <th>Employee</th>
              <td>${res.first_name} ${res.last_name}</td>

              <th>Purpose</th>
              <td>${res.purpose ? res.purpose : 'N/A'}</td>
            </tr>
          `;
        }

        /*=====================
          Edit / Approve / Reject
        =====================*/

        if(action == 'edit'){
          $('#btnUpdate').show();
          $('#btnApprove').hide();
          $('#btnPaid').hide();
          $('#btnReject').hide();
          $('#action_type').val('edit');
        }else if(action == 'approve'){
          $('#btnUpdate').hide();
          $('#btnApprove').show();
          $('#btnPaid').hide();
          $('#btnReject').hide();
          $('#action_type').val('approve');
        }else if(action == 'paid'){
          $('#btnUpdate').hide();
          $('#btnApprove').hide();
          $('#btnPaid').show();
          $('#btnReject').hide();
          $('#action_type').val('paid');
        } else {
          $('#btnUpdate').hide();
          $('#btnApprove').hide();
          $('#btnPaid').show();
          $('#btnReject').show();
          $('#action_type').val('reject');
        }

        if (action == 'reject') {
          apx = `<td> ${(res.approved_amount !== undefined && res.approved_amount !== null) ? res.approved_amount : 0} </td>`;
        } else {
          apx = `<td>
              <input ${readonly} id="approved_amount" type="number" class="form-control" name="approved_amount" value="${(res.approved_amount !== undefined && res.approved_amount !== null) ? res.approved_amount : 0}">
            </td>`;
        }

        let html = `
          <input type="hidden" name="id" value="${res.id}">
          <table class="table table-bordered">
            ${mtr}

            <tr>
              <th>Amount</th>
              <td>${res.amount}</td>
              <th>Approved Amount</th>
              ${apx}
            </tr>

            ${tr}

            <tr>
              <th>Remarks</th>
              <td colspan="3">
                ${res.remarks ? res.remarks : ''}
              </td>
            </tr>

            <tr>
              <th>HR Remarks</th>
              <td colspan="3"> <textarea class="form-control" name="hr_remarks">${res.hr_remarks ? res.hr_remarks : ''}</textarea>
              </td>
            </tr>
          </table>
        `;
        $('#mobileBillModalBody').html(html);
        $('#mobileBillModal').modal('show');
      }
    });
  }
</script>

<script>
  function review_modal_data(id) {
    $.ajax({
      url: '<?php echo site_url("admin/timesheet/requisition_bill_modal") ?>',
      type: 'POST',
      dataType: 'json',
      data: {
          id: id
      },
      success: function(res) {
        let tr = '';
        let mtr = '';

        if (res.type == 3) {
          tr = `
            <tr>
              <th>Minutes</th>
              <td>${(res.minutes !== undefined && res.minutes !== null) ? res.minutes : 0}</td>

              <th>Package/Internet</th>
              <td>${(res.packages !== undefined && res.packages !== null) ? res.packages : 0}</td>
            </tr>
          `;
          mtr = `
            <tr>
              <th>Employee</th>
              <td>${res.first_name} ${res.last_name}</td>

              <th>Mobile Number</th>
              <td>${res.mobile_no?.trim() ? '0' + res.mobile_no : 'N/A'}</td>
            </tr>
          `;
        } else {
          mtr = `
            <tr>
              <th>Employee</th>
              <td>${res.first_name} ${res.last_name}</td>

              <th>Purpose</th>
              <td>${res.purpose ? res.purpose : 'N/A'}</td>
            </tr>
          `;
        }

        let html = `
          <table class="table table-bordered table-striped">
            ${mtr}

            <tr>
              <th>Amount</th>
              <td><strong>${res.amount}</strong></td>

              <th>Approved Amount</th>
              <td>
                <strong class="text-success">
                  ${(res.approved_amount !== undefined && res.approved_amount !== null) ? res.approved_amount : 0}
                </strong>
              </td>
            </tr>

            ${tr}

            <tr>
              <th>Remarks</th>
              <td colspan="3">
                ${res.remarks?.trim() ? res.remarks : '<span class="text-muted">N/A</span>'}
              </td>
            </tr>

            <tr>
              <th>HR Remarks</th>
              <td colspan="3">
                ${res.hr_remarks?.trim() ? res.hr_remarks : '<span class="text-muted">N/A</span>'}
              </td>
            </tr>
            <tr>
              <th>Admin Remarks</th>
              <td colspan="3">
                ${res.admin_remarks?.trim() ? res.admin_remarks : '<span class="text-muted">N/A</span>'}
              </td>
            </tr>
          </table>
        `;

        $('#mobileBillModalBody').html(html);
        $('#mobileBillModal').find('button[type="submit"]').hide();
        $('#mobileBillModal').modal('show');
      }
    });
  }
</script>

<script>
  function calculate_amount() {
    let minutes = parseInt($('[name="minutes"]').val(), 10);
    let packages = parseInt($('[name="packages"]').val(), 10);
    minutes = Number.isNaN(minutes) ? 0 : minutes;
    packages = Number.isNaN(packages) ? 0 : packages;
    $('#approved_amount').val(minutes + packages);
  }
</script>

<script>
  function get_bill_requ_list_ajax() {
    var start_date = $('#start_date').val();
    var end_date = $('#end_date').val();

    if ((start_date && !end_date) || (!start_date && end_date)) {
        return false;
    }

    $.ajax({
      url: '<?php echo site_url("admin/timesheet/get_bill_requ_list_ajax"); ?>',
      type: 'POST',
      data: {
        start_date: start_date,
        end_date: end_date,
        bill_status: $('#bill_status').val(),
        employee_id: $('#employee_id').val()
      },
      success: function(response) {
        if ($.fn.DataTable.isDataTable('#bill_table')) {
          $('#bill_table').DataTable().destroy();
        }
        $('#bill_list_container').html(response);
        $('#bill_table').DataTable({
          "processing": true,
          "responsive": true,
          "pageLength": 25,
          "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
          "order": [],
          "columnDefs": [
            {
              "targets": [11, 12],
              "orderable": false,
              "searchable": false
            }
          ],
        });
        update_selected_count();
        $('#master_select_all, #master_select_all_ajax').prop('checked', false);
      },
      error: function() {
        $('#bill_list_container').html('<div class="text-center text-danger p-3">Error loading data</div>');
      }
    });
  }

  function toggle_select_all(master) {
    var isChecked = $(master).is(':checked');
    $('.checked_bill').prop('checked', isChecked);
    $('#master_select_all, #master_select_all_ajax').prop('checked', isChecked);
    update_selected_count();
  }

  function update_selected_count() {
    var count = 0;
    var totalAmount = 0;
    var totalMAmount = 0;

    $('.checked_bill:checked').each(function() {
      count++;
      var amt = parseFloat($(this).attr('data-amount')) || 0;
      var mAmt = parseFloat($(this).attr('data-mamount')) || 0;
      totalAmount += amt;
      totalMAmount += mAmt;
    });

    $('.selected_count').text(count);
    $('.selected_amount').text(totalAmount.toFixed(2));
    $('.selected_m_amount').text(totalMAmount.toFixed(2));
  }

  $(document).on('change', '.checked_bill', function() {
    update_selected_count();
    var total = $('.checked_bill').length;
    var checked = $('.checked_bill:checked').length;
    if(total > 0 && total === checked) {
      $('#master_select_all, #master_select_all_ajax').prop('checked', true);
    } else {
      $('#master_select_all, #master_select_all_ajax').prop('checked', false);
    }
  });

  $(document).on('change', '.bulk_bill_status', function() {
    $('.bulk_bill_status').val($(this).val());
  });

  function bulk_update_bill_status(btn) {
    var selected_ids = [];
    $('.checked_bill:checked').each(function() {
      selected_ids.push($(this).val());
    });

    if (selected_ids.length === 0) {
      alert('Please select at least one item from the list.');
      return;
    }

    var $select = btn ? $(btn).siblings('.bulk_bill_status') : $('.bulk_bill_status');
    var status = $select.val() || $('.bulk_bill_status').filter(function() { return !!$(this).val(); }).val();

    if (!status) {
      alert('Please select a target status to apply.');
      return;
    }

    var status_text = $select.find('option:selected').text() || $('.bulk_bill_status option:selected').filter(function() { return !!$(this).val(); }).text();
    if (!confirm('Are you sure you want to change status of ' + selected_ids.length + ' selected bill(s) to "' + status_text + '"?')) {
      return;
    }

    $.ajax({
      url: '<?php echo site_url("admin/timesheet/bulk_update_bill_status"); ?>',
      type: 'POST',
      data: {
        bill_ids: selected_ids,
        status: status
      },
      dataType: 'json',
      success: function(response) {
        if (response.status) {
          alert(response.message);
          location.reload();
        } else {
          alert(response.message || 'Error updating status');
        }
      },
      error: function() {
        alert('An error occurred during bulk status update.');
      }
    });
  }

  $(document).ready(function () {
    $('#bill_table').DataTable({
        "processing": true,
        "responsive": true,
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "order": [],
        "columnDefs": [
          {
            "targets": [11, 12], // Action & Checkbox columns
            "orderable": false,
            "searchable": false
          }
        ],
    });
    $("#bill_table_filter").append(
        '<a href="<?= base_url("admin/timesheet/bill_requisition_create"); ?>" class="btn btn-success btn-sm" style="margin-left:10px;">' +
        '<i class="fa fa-plus"></i> Add Bill</a>'
    );
  });
</script>
