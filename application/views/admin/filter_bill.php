<div class="row">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="process_date">First Date</label>
                    <input class="form-control attendance_date"
                        placeholder="<?php echo $this->lang->line('xin_select_date');?>" id="process_date"
                        name="process_date" type="text" value="<?php echo date('Y-m-d');?>">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="process_date">Second Date</label>
                    <input class="form-control attendance_date" placeholder="Second Date" id="second_date"
                        name="second_date" type="text" autocomplete="off">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="upload_file">Status</label>
                    <select class="form-control select22" name="status" id="status" onchange="get_user()">
                        <option value="0" selected>Active</option>
                        <option value="1">Inactive</option>
                        <option value="All">Regular All</option>
                        <option value="2">Remote</option>
                        <option value="3">Regular & Remote</option>
                    </select>
                </div>
            </div>
        </div>
        <?php $results = $this->db->where_in('user_type', [2,3])->get('xin_payment_out_purpose')->result(); ?>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="upload_file">Bill Type</label>
                    <select class="form-control" name="bill_type" id="bill_type">
                        <option value="">Select one</option>
                        <?php foreach ($results as $row) { ?>
                            <option value="<?php echo $row->id; ?>"><?php echo $row->title; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="upload_file">Bill Status</label>
                    <select class="form-control" name="bill_status" id="bill_status">
                        <option value="">Select one</option>
                        <option value="1">Pending</option>
                        <option value="2">Approved</option>
                        <option value="3">Rejected</option>
                        <option value="4">Paid</option>
                        <option value="5">First Level</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        get_user();
    })
    function get_user(){
        $('.removeTr').remove();
        $("#fileDiv").html('<tr class="removeTr"><td colspan="3">Loading...</td></tr>');

        var status = document.getElementById('status').value;
        var url = "<?php echo base_url('admin/reports/get_employeess_v2'); ?>";
        $.ajax({
        url: url,
        type: 'GET',
        data: {
            "status": status,
        },
        contentType: "application/json",
        dataType: "json",
        success: function (response) {
          arr = response.employees;
          if (arr.length != 0) {
            $('#tot_emp').html('Employee ( <span class="emp-count"> ' + arr.length + ' </span> )');
            var i = 1;
            var items = '';
            $.each(arr, function (index, value) {
              items += '<tr class="removeTr">';
              items += '<td><input type="checkbox" class="checkbox" id="select_emp_id" name="select_emp_id[]" value="' + value.emp_id + '" ></td>';
              items += '<td class="success">' + (i++) + '</td>';
              items += '<td class="warning ">' + value.first_name + ' ' + value.last_name + " (" +value.emp_id + ")" + '</td>';
              items += '</tr>';
            });
            $('.removeTr').remove();
            $('#fileDiv').html(items);
          }else{
            $('.removeTr').remove();
            $('#fileDiv').html('<tr class="removeTr"><td colspan="3">No Employee Found</td></tr>');
          }
        }
      });
    }

    $("#status").change(function () {
      status = document.getElementById('status').value;
      var url = "<?php echo base_url('admin/reports/get_employeess'); ?>";
      $("#select_all").prop("checked", false);
      $('#fileDiv .removeTr').remove();

      $.ajax({
        url: url,
        type: 'GET',
        data: { "status": status },
        contentType: "application/json",
        dataType: "json",
        success: function (response) {
          arr = response.employees;
          if (arr.length != 0) {
            $('#tot_emp').html('Employee ( <span class="emp-count"> ' + arr.length + ' </span> )');
            var i = 1;
            var items = '';
            $.each(arr, function (index, value) {
              items += '<tr class="removeTr">';
              items += '<td><input type="checkbox" class="checkbox" id="select_emp_id" name="select_emp_id[]" value="' + value.emp_id + '" ></td>';
              items += '<td class="success">' + (i++) + '</td>';
              items += '<td class="warning ">' + value.first_name + ' ' + value.last_name + " (" +value.emp_id + ")" + '</td>';
              items += '</tr>';
            });
            // Append the new rows
            $('#fileDiv tr:last').after(items);
          }
        }
      });
    });
</script>



