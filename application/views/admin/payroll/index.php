<style>
  .emp-count {
    color: red;
    font-weight: bold; /* optional */
  }
</style>

<?php $session = $this->session->userdata('username');?>
<?php $get_animate = $this->Xin_model->get_content_animate();?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']);?>
<link rel="stylesheet" href="<?php echo base_url() ?>skin/hrsale_assets/css/loader.css">

<div class="col-lg-8">
  <div class="box mb-4 <?php echo $get_animate;?>">
    <div class="box-body">
      <div class="row">

        <input type="hidden" name="report_type" id="report_type" value="1">
        <!-- <div class="col-md-4">
          <div class="form-group">
            <label>Salary Report Type</label>
            <select class="form-control input-sm" name="report_type" id="report_type" onchange="get_salary_emp_list()">
              <option value="1">Regular Salary List</option>
              <option value="2">Hold Salary List</option>
            </select>
          </div>
        </div> -->

        <input type="hidden" name="process_type" id="process_type" value="1">
        <!-- <div class="col-md-4">
          <div class="form-group">
            <label>Process Type</label>
            <select class="form-control input-sm" name="process_type" id="process_type">
              <option value="">Select one</option>
              <option value="1">Only Salary Process</option>
              <option value="2">Salary with Lunch Process</option>
            </select>
          </div>
        </div> -->

        <div class="col-md-5">
          <div class="form-group">
            <label>Select Month</label>
            <input onchange="get_salary_emp_list()" type="month" class="form-control input-sm" id="salary_month" name="salary_month">
          </div>
        </div>

        <input type="hidden" name="emp_type" id="emp_type" value="3">
        <!-- <div class="col-md-4">
          <div class="form-group">
            <label>Emp Type</label>
              <select class="form-control" name="emp_type" id="emp_type" onchange="get_salary_emp_list()">
                <option value="3">Regular</option>
                <option value="8">Remote</option>
              </select>
          </div>
        </div> -->

        <div class="col-md-7">
          <div class="form-group">
            <label>Select Status</label>
            <div class="input-group input-group-sm">
              <select class="form-control" name="status" id="status" onchange="get_salary_emp_list()">
                <option value="1">Active</option>
                <option value="2">Inactive</option>
              </select>
              <span class="input-group-btn" style="">
                <button class="btn btn-success" type="button" onclick="salary_process()">Process</button>
                <button style="margin-left: 5px;" class="btn btn-primary" type="button" onclick="salary_final()">Final</button>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>



  <!-- modal -->
  <div class="modal fade bd-example-modal-lg" id="my_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">

      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button  type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Modify Employee Salary</h4>
        </div>



        <div class="modal-body">


              <form  id="salaryForm">
                  <div id="total" class="col-md-12" style="display: inline-flex;">
                </div>
                <div class="col-md-12" style="display: inline-flex;margin-bottom: -16px;">
                          <div class="form-group col-md-3">
                            <label style="margin-left: -22px;">Employee name</label>
                          </div>


                          <!-- hh -->
                          <div class="form-group col-md-2">
                            <label>Basic Salary</label>
                          </div>
                          <div class="form-group col-md-1" style="padding: 0;text-align-last: center;">
                            <label>Late</label>
                            </div>
                          <div class="form-group col-md-1" style="padding: 0;text-align-last: center;">
                            <label >d day</label>
                            </div>

                          <div class="form-group col-md-2" style="padding: 0;text-align-last: center;">
                            <label>L Deduct</label>
                          </div>
                          <div class="form-group col-md-1" style="padding: 0;text-align-last: center;">
                            <label style="margin-left: 16px;">m day</label>
                          </div>
                          <!-- hh -->


                          <div class="form-group col-md-2">
                            <label style="margin-left: 27px;">Modify</label>
                          </div>
                </div>
                  <div id="empfrom"></div>
              <div class="modal-footer" >
                  <button type="button" name="btn" onclick=save_modify_salary() class="btn btn-sm btn-success" style="margin-top:10px !important">Save</button>
                  <button type="button" class="btn btn-sm btn-danger" style="margin-top:10px !important" data-dismiss="modal">Close</button>
              </div>
          </form>
        </div>

      </div>

    </div>
  </div>
  <!-- modal close -->


  <div id="loader"  align="center" style="margin:0 auto; width:600px; overflow:hidden; display:none; margin-top:10px;"><img src="<?php echo base_url('skin/img/ajax-loader.gif'); ?>" /></div>

  <div class="box <?php echo $get_animate;?>">
    <div class="box-header with-border" id="report_title">
      <h3 class="box-title" id="report"> Salary Report </h3>
      <!-- <button onclick=modify_salary()  class="btn btn-sm btn-primary pull-right" style="padding: 6px 10px !important;">Modify Salary</button> -->
      <a href="<?= base_url('admin/payroll/bank_salary_config') ?>" class="btn btn-sm btn-primary pull-right" style="padding: 6px 10px !important;margin: 0 9px;">Bank salary configuration</a>
      <!-- <button id="hold_salary" class="btn btn-sm btn-primary pull-right" style="padding: 6px 10px !important;">Hold / Active Salary</button> -->
    </div>

    <div class="box-body" id="emp_report">
      <ul class="nav nav-tabs " id="myTab" role="tablist">
          <li class="nav-item active">
            <a class="nav-link " id="daily-tab" data-toggle="tab" href="#daily" role="tab" aria-controls="daily" aria-selected="true">Report</a>
          </li>
          <!-- <li class="nav-item">
            <a class="nav-link" id="monthly-tab" data-toggle="tab" href="#monthly" role="tab" aria-controls="monthly" aria-selected="false">Excel</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="continuously-tab" data-toggle="tab" href="#continuously" role="tab" aria-controls="continuously" aria-selected="false">Continuously</a>
          </li> -->
      </ul>
      <!-- hh -->

      <div class="tab-content" id="myTabContent">


        <div class="tab-pane fade active in" id="daily" role="tabpanel" aria-labelledby="daily-tab" style="margin-top: 30px;">
            <button class="btn btn-sm mr-5 rounded" style="background: #2393e3eb; color: white;margin-right: 10px;padding:6px 10px !important;" onclick="actual_salary_sheet_excel()">Salary Sheet</button>
            <button class="btn btn-sm mr-5 rounded" style="background: #2393e3eb; color: white;margin-right: 10px;padding:6px 10px !important;" onclick="actual_salary_sheet_excel_bank(2,1)">Bank Salary Sheet</button>
            <button class="btn btn-sm mr-5 rounded" style="background: #2393e3eb; color: white;margin-right: 10px;padding:6px 10px !important;" onclick="actual_salary_sheet_excel_bank(2,0)">Cash Salary Sheet</button>
            <!-- <button class="btn btn-sm mr-5 rounded" style="background: #2393e3eb; color: white;margin-right: 10px;padding:6px 10px !important;" onclick="report_salary_sheet()">Salary Report</button> -->
            <button class="btn btn-sm mr-5 rounded" style="background: #2393e3eb; color: white;margin-right: 10px;padding:6px 10px !important;" onclick="actual_payslip()">Pay Slip</button>
            <!-- <button class="btn btn-sm mr-5 rounded" style="background: #2393e3eb; color: white;margin-right: 10px;padding:6px 10px !important;" onclick="yearly_emp_salary_summary()">Y. Salary Summary</button> -->
            <!-- <button class="btn btn-sm mr-5 rounded" style="background: #2393e3eb; color: white;margin-right: 10px;padding:6px 10px !important;" onclick="genarate_payslip()">Genarate Payslip</button>
          <br>
          <br>
          <button  class="btn btn-sm mr-5 rounded" style="background: #2393e3eb; color: white;margin-right: 10px;padding:6px 10px  !important;"  onclick="movReport(2)">Unpaid Movement</button>
          <button  class="btn btn-sm mr-5 rounded" style="background: #2393e3eb; color: white;margin-right: 10px;padding:6px 10px !important;" onclick="movReport(1)">Process Movement</button>
          <button  class="btn btn-sm mr-5 rounded" style="background: #2393e3eb; color: white;margin-right: 10px;padding:6px 10px !important;" onclick="movReport(3)">Reject Movement</button>
          <button  class="btn btn-sm mr-5 rounded" style="background: #2393e3eb; color: white;margin-right: 10px;padding:6px 10px !important;"  onclick="movReport(4)">Paid Movement</button> -->

        </div>

        <!-- <div class="tab-pane fade" id="monthly" role="tabpanel" aria-labelledby="monthly-tab" style="margin-top: 30px;">
          <button class="btn btn-sm mr-5 rounded" style="background: #2393e3eb; color: white;margin-right: 10px;padding:6px 10px !important;" onclick="salary_sheet_excel()">Salary Sheet</button>

        </div>

        <div class="tab-pane fade" id="continuously" role="tabpanel" aria-labelledby="continuously-tab" style="margin-top: 30px;">
          <button class="btn btn-sm btn-success rounded" style="padding:6px 10px !important;" onclick="jobCard()">Job Card</button>

        </div> -->
        <!-- h -->
      </div>

    </div>
    <div  class="box-body" id="entry_form">  </div>
  </div>
</div>

<div class="col-lg-4">
  <div class="box" style="height: 74vh;overflow-y: scroll;">
    <input type="text" id="searchi" class="form-control" style="margin: 6px 8px;width: 96%;" placeholder="Search">
    <table class="table table-striped table-hover">
      <thead>
        <tr style="position: sticky;top: 0;z-index:1">
            <th class="active" style="width:10%"><input type="checkbox" id="select_all" class="select-all checkbox" name="select-all" /></th>
            <th class="" style="width:10%;background:#0177bcc2;color:white">Id</th>
            <th id="tot_emp" style="background:#0177bc;color:white">Employee ( 0 ) </th>
        </tr>
      </thead>
      <tbody id="fileDiv">

      </tbody>

    </table>
  </div>
</div>



<script type="text/javascript" src="<?php echo base_url() ?>skin/hrsale_assets/js/hrm.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>skin/hrsale_assets/js/salary.js"></script>

<script>
    $(document).ready(function () {
      $("#hold_salary").click(function () {
          $('#emp_report').hide();
          $('#report_title').hide();
          $("#entry_form").load("<?php echo base_url() ?>" + "admin/attendance/hold_salary");
      });
    });
</script>

  <script>
    $(document).ready(function() {
      $("#searchi").on("keyup", function() {
        var visibleCount = 0;
        var value = $(this).val().toLowerCase();
        $("#fileDiv tr").filter(function() {
          var isMatch = $(this).text().toLowerCase().indexOf(value) > -1;
          $(this).toggle(isMatch);
          if (isMatch) visibleCount++; // count visible rows
        });
        // show count with red color
        // $('#tot_emp').html('Employee ( <span style="color:red;">' + visibleCount + '</span> )');
      });
    });
	</script>

<script>
  // salary final process
  function salary_final()
  {
    var ajaxRequest;  // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();

    salary_month = document.getElementById('salary_month').value;
    if(salary_month =='')
    {
      alert('Please select process Month');
      return ;
    }
    process_month = salary_month +'-'+ '01'

    var okyes;
    okyes=confirm('Are you sure you want to Final Process?');
    if(okyes==false) return;

    $("#loader").show();
    var data = "process_month="+process_month;

    url = base_url + "/salary_final";
    var url = "<?php echo base_url('admin/payroll/salary_final'); ?>";
    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);

    ajaxRequest.onreadystatechange = function(){
      if(ajaxRequest.readyState == 4){
        var resp = ajaxRequest.responseText;
        $("#loader").hide();
        alert(resp);
      }
    }
  }
</script>

<script>
    $(document).ready(function(){
      // select all item or deselect all item
      $("#select_all").click(function(){
        $('input:checkbox').not(this).prop('checked', this.checked);
      });
    });

    function get_salary_emp_list() {
      report_type = document.getElementById('report_type').value;
      status = document.getElementById('status').value;
      salary_month = document.getElementById('salary_month').value;
      emp_type = document.getElementById('emp_type').value;
      if(salary_month =='')
      {
        alert('Please select salary month');
        return ;
      }

      $('#fileDiv .removeTr').remove();
      var url = "<?php echo base_url('admin/attendance/get_employee_ajax_request'); ?>";
      $.ajax({
        url: url,
        type: 'GET',
        data: {
          "report_type":report_type,
          "status":status,
          "emp_type":emp_type,
          "salary_month":salary_month
        },
        contentType: "application/json",
        dataType: "json",

        success: function(response){
          arr = response.employees;
          if (arr.length != 0) {
            $('#tot_emp').html('Employee ( <span class="emp-count"> ' + arr.length + ' </span> )');
            var items = '';
            $.each(arr, function(index,value) {
              items += '<tr class="removeTr">';
              items += '<td><input type="checkbox" class="checkbox" id="select_emp_id" name="select_emp_id[]" value="'+value.emp_id+'" ></td>';
              items += '<td class="success">'+value.emp_id+'</td>';
              items += '<td class="warning ">'+value.first_name +' '+ value.last_name +'</td>';
              items += '</tr>';
            });
            $('.removeTr').remove();
            $('#fileDiv').html(items);
          } else {
            $('#fileDiv .removeTr').remove();
          }
        }
      });
    }

    $("#emp_name option").filter(function() {
      return $id= $(this).val() == $("#gross_salary").val();
    }).attr('selected', true);

    function save_modify_salary() {

      // retrieve form data
      var formData = $('#salaryForm').serializeArray();

      // define the URL for the server-side PHP script that will handle the AJAX request
      var url = "<?php echo base_url('admin/payroll/save_modify_salary_all');?>";

      // send an AJAX request to the server-side PHP script
      $.ajax({
        url: url, // specify the URL of the PHP script
        type: 'POST', // specify the HTTP method (POST in this case)
        data: formData, // include the form data in the request
        success: function(response) {

          $('#total').empty();
          $('#empfrom').empty();
          modify_salary()
          $('#my_modal').modal('show');
          alert("Operation successful!");
        }
      });
    }

    $(document).ready(function(){
      $("#modify_salary").on('input',function(){
        $("#modify_salary").attr('style', 'border: 1px solid #ccd6e6 !important');
        if($("#modify_salary").val() ==''){
          $("#modify_salary").attr('style', 'border: 1px solid red !important');
          return false;
        }
      });

      $("#emp_name").on('input',function(){
        $("#emp_name").attr('style', 'border: 1px solid #ccd6e6 !important');
        if($("#emp_name").val() ==''){
          $("#emp_name").attr('style', 'border: 1px solid red !important');
          return false;
        }
      });
    });
</script>

<script>
  function actual_payslip() {
    var ajaxRequest = new XMLHttpRequest();
    var salary_month = document.getElementById('salary_month').value;
    var status = 0;

    if (salary_month == '') {
      alert('Please select salary month');
      return;
    }

    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if (sql == '') {
      alert('Please select employee Id');
      return;
    }
    var array = sql.split(",");
    if (array.length != 1) {
      alert('Please select only one employee');
      return;
    }

    var data = "salary_month=" + salary_month + "&status=" + status + "&sql=" + sql + "&excel=0";
    var url = "<?php echo base_url('admin/dashboard/actual_payslip'); ?>";

    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);

    ajaxRequest.onreadystatechange = function() {
      if (ajaxRequest.readyState == 4) {
        var resp = ajaxRequest.responseText;
        var a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1200,height=800');
        a.document.write(resp);
      }
    };
  }
</script>

<script>
  function chenge_s() {
    $("#status").trigger('change');
  }
</script>


