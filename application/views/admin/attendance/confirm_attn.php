<?php $session = $this->session->userdata('username');?>
<span class="h4" id="manu_form">Confirm Attendance Date : <span class="text-primary"><?= $process_date ? $process_date : '' ?></span> </span>
<button id="back_to_report" class="btn btn-sm btn-primary col-6" onclick="resetReport()" style="float:right;padding: 6px 10px !important;">Back Report</button>

<div id="form_manually" style="margin-top:30px">
  <div class="tab-content" id="myTabContent" style="margin-top:20px">
    <div class="row">
      <div class="col-md-12">
        <p class="text-danger">* Please make sure the date is correct, and confirm the attendance </p>
      </div>

      <br><br>
      <div class="col-md-12">
        <p>
          <span style="cursor: pointer;" onclick="confirm_attendance_modal('Present')" class="text-success"> Present : <?= $row->total_present ? $row->total_present : 0 ?>, &nbsp;&nbsp; </span>
          <span style="cursor: pointer;" onclick="confirm_attendance_modal('Absent')" class="text-danger" > Absent : <?= $row->total_absent ? $row->total_absent : 0 ?>, &nbsp;&nbsp; </span>
          <span style="cursor: pointer;" onclick="confirm_attendance_modal('Leave')" class="text-warning"> Leave : <?= $row->total_leave ? $row->total_leave : 0 ?>, &nbsp;&nbsp; </span>
          <?php $hlf = $row->total_present + $row->total_absent + $row->total_leave + $row->holiday + $row->offday; ?>
          <span style="cursor: pointer;" onclick="confirm_attendance_modal('HalfDay')" class="text-primary"> HalfDay : <?= $row->total_employee - $hlf ?>, &nbsp;&nbsp; </span>
          <span style="cursor: pointer;" onclick="confirm_attendance_modal('Late')" class="text-danger" > Total Late : <?= $row->total_late ? $row->total_late : 0 ?> &nbsp;&nbsp; </span>
          <span style="cursor: pointer;" class="text-success" > W/H : <?= $row->offday ? $row->offday : 0 ?> / <?= $row->holiday ? $row->holiday : 0 ?> </span>

        </p>
      </div>

      <br><br>
      <div class="col-md-12">
        <div class="form-group">
          <label>Remarks</label>
          <textarea type="text" id="remarks_attn_confirm" class="form-control"></textarea>
        </div>
      </div>
      <div class="col-lg-12">
        <span onclick="confirm_attn_submit()" class="btn btn-sm btn-success" style="float: right">Submit</span>
      </div>
    </div>
  </div>
</div>

<script>
    // Define a function confirm attendance date wise process data list
    function confirm_attendance_modal(status) {
      var process_date = $("#process_date").val();

      if (process_date == "") {
        alert("Please select process date");
        return;
      }

      $.ajax({
        url: "<?= base_url('admin/attendance/confirm_attendance_modal') ?>",
        type: "POST",
        dataType: "json", // IMPORTANT FIX
        data: {
          process_date: process_date,
          status: status,
        },
        success: function (response) {
          $("#emp_attendance_list").empty();

          let item = "";

          $.each(response, function (index, employee) {
            const row = `
              <tr>
                <td>${index + 1}</td>
                <td>${employee.first_name} ${employee.last_name}</td>
                <td>${employee.attendance_date}</td>
                <td>${employee.clock_in ? employee.clock_in.split(' ')[1] : ''}</td>
                <td>${employee.clock_out ? employee.clock_out.split(' ')[1] : ''}</td>
                <td>${employee.status}</td>
                <td>${employee.comment}</td>
              </tr>
            `;
            item += row;
          });

          $("#emp_attendance_list").append(item);
          $("#emp_attn_status_modal").modal("show");
        },
      });
    }
</script>

<script>
  function confirm_attn_submit() {
    var url_ab = "<?php echo base_url('admin/attendance/confirm_attn_submit'); ?>";
    let process_date = document.getElementById('process_date').value;
    let remarks = document.getElementById('remarks_attn_confirm').value;
    let confirm_date_value = <?= json_encode(!empty($row) ? $row : new stdClass()); ?>;

    if (process_date == '') {
      alert('Please select date');
      return;
    }

    // Current date or future date not allowed
    let selectedDate = new Date(process_date);
    let today = new Date();

    // Remove time part
    selectedDate.setHours(0, 0, 0, 0);
    today.setHours(0, 0, 0, 0);
    if (selectedDate >= today) {
      alert('Current date or future date is not allowed');
      return;
    }

    if (remarks == '') {
      alert('Please enter remarks');
      return;
    }

    $.ajax({
      url: url_ab,
      type: 'POST',
      data: {
        process_date: process_date,
        remarks: remarks,
        confirm_date_value: confirm_date_value
      },
      success: function(response) {
        if (response == 'Successfully') {
          showSuccessAlert('Record Successfully Updated', 'no');
          resetReport();
        } else {
          showErrorAlert(response);
        }
      }
    });
  }
</script>
