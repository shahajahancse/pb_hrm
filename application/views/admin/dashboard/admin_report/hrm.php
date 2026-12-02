
<?php $session = $this->session->userdata('username');?>
<?php $_tasks = $this->Timesheet_model->get_tasks();?>
<?php $get_animate = $this->Xin_model->get_content_animate();?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']);?>
<style>
  .breadcrumb {
       margin-bottom: 0px !important;
  }
  .dbtn {
    background: #0177bc !important;
    color: #fff !important;
  }
</style>
<div class="row m-b-1 <?php echo $get_animate;?>">
  <div class="col-md-8">
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">Employees Report </h3>
      </div>
      <div class="box-body">
      <?php   $this->load->view('admin/filter'); ?>
      </div>
    </div>
    <div class="box">
      <div class="box-body">
        <ul class="nav nav-tabs">
          <li class="active"><a data-toggle="tab" href="#tab1">Employees Report</a></li>
          <li><a data-toggle="tab" href="#tab2">Movement</a></li>
        </ul>

        <div class="tab-content">
          <div id="tab1" class="tab-pane fade in active">
            <div class="form-group" style="margin-top: 20px; display: flex; flex-wrap: wrap; gap: 8px 10px; align-items: center;">
              <button class="btn btn-sm dbtn ddgd " onclick="download_emp_excel_data()">Employee Data</button>
              <button class="btn dbtn btn-sm " onclick="employee_summary()">Employee summary</button>
              <button class="btn dbtn btn-sm " onclick="date_active_inactive_report()">Employee Active/Inactive List</button>
              <button class="btn dbtn btn-sm " onclick="show_report(1)">Employee Details List</button>
              <button class="btn dbtn btn-sm " onclick="emp_status_wise_report()">Status Wise List</button>
              <button class="btn dbtn btn-sm " onclick="advance_salary_report()">Advanced Salary Report</button>
              <button class="btn dbtn btn-sm" onclick="show_report(7,1)">All Increment List</button>
              <button class="btn dbtn btn-sm" onclick="show_report(2,1)">Increment</button>
              <button class="btn dbtn btn-sm" onclick="salary_review_report()">Salary Review</button>
              <button class="btn dbtn btn-sm" onclick="show_report(3,1)">Promotion</button>
              <button class="btn dbtn btn-sm" onclick="show_report(1,1)">Probation to Regular</button>
              <button class="btn dbtn btn-sm" onclick="show_report(4,1)">Intern to Probation</button>
              <button class="btn dbtn btn-sm" onclick="show_report(5,1)">Intern to Regular</button>
              <button class="btn dbtn btn-sm" onclick="employee_increment()">Single Increment/Promotion List</button>
              <button class="btn dbtn btn-sm" onclick="emp_salary_summary(5)">Salary Summary</button>
              <button class="btn dbtn btn-sm" onclick="actual_payslip()">Pay Slip</button>
              <button class="btn dbtn btn-sm" onclick="com_emp_salary_summary(5)">Com. Salary Summary</button>
              <button class="btn dbtn btn-sm" onclick="com_payslip()">Com. Pay Slip</button>
              <button class="btn btn-success btn-sm" onclick="show_report(5)">Using Device</button>
              <button class="btn btn-success btn-sm" onclick="holyday_list()">Holidays</button>
              <button class="btn btn-primary btn-sm" style="background:#0177bc; border-color:#0177bc; font-weight:700;" onclick="export_employee_lifecycle()"><i class="fa fa-file-excel-o"></i> Emp. Master Report</button>
            </div>
          </div>
          <div id="tab2" class="tab-pane fade">
                <div class="form-group" style="margin-top:20px">
                  <button class="btn btn-success btn-sm"  style="margin-right:10px" onclick="show_meeting_report(1)">Dailys</button>
                  <button class="btn btn-success btn-sm"  style="margin-right:10px" onclick="show_meeting_report(2)">Weekly</button>
                  <button class="btn btn-success btn-sm"  style="margin-right:10px" onclick="show_meeting_report(3)">Monthly</button>
                </div>
          </div>
          <style>
            .ddgd,
            .ddgd:hover,
            .ddgd:focus,
            .ddgd:active,
            .ddgd:focus:active {
                background-color: #1a1b1ceb !important;
                color: #fff !important;
                box-shadow: none !important;
            }
          </style>

        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4"> 
    <?php $this->load->view('admin/filtered_data'); ?> 
  </div>
</div>





<script type="text/javascript" src="<?php echo base_url() ?>skin/hrsale_assets/js/hrm.js"></script>

<script>
  function emp_salary_summary() {
    var ajaxRequest; // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    first_date = document.getElementById('process_date').value;
    second_date = document.getElementById('second_date').value;

    if(first_date ==''){
      alert('Please select First month or First Date');
      return ;
    }

    if(second_date ==''){
      alert('Please select second month or Second Date');
      return ;
    }

    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if(sql ==''){
      alert('Please select employee Id');
      return ;
    }
    let array = sql.split(",");
    if(array.length!= 1){
      alert('Please select only one employee');
      return
    };

    var data = "first_date=" + first_date + "&second_date=" + second_date + '&sql=' + sql + "&excel=" + 0;
    url = '<?= base_url('admin/dashboard/emp_salary_summary')?>';

    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);

    ajaxRequest.onreadystatechange = function() {
      if (ajaxRequest.readyState == 4) {
        // console.log(ajaxRequest);
        var resp = ajaxRequest.responseText;

        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1600,height=800');
        a.document.write(resp);
      }
    }
  }

  function com_emp_salary_summary() {
    var ajaxRequest; // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    first_date = document.getElementById('process_date').value;
    second_date = document.getElementById('second_date').value;

    if(first_date ==''){
      alert('Please select First month or First Date');
      return ;
    }

    if(second_date ==''){
      alert('Please select second month or Second Date');
      return ;
    }

    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if(sql ==''){
      alert('Please select employee Id');
      return ;
    }
    let array = sql.split(",");
    if(array.length!= 1){
      alert('Please select only one employee');
      return
    };

    var data = "first_date=" + first_date + "&second_date=" + second_date + '&sql=' + sql + "&excel=" + 0;
    url = '<?= base_url('admin/dashboard/com_emp_salary_summary')?>';

    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);

    ajaxRequest.onreadystatechange = function() {
      if (ajaxRequest.readyState == 4) {
        var resp = ajaxRequest.responseText;

        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1600,height=800');
        a.document.write(resp);
      }
    }
  }
</script>

<script>
  function actual_payslip() {
    var ajaxRequest; // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    salary_month = document.getElementById('process_date').value;
    status = 0;

    if(salary_month ==''){
      alert('Please select salary month or first date');
      return ;
    }

    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if(sql ==''){
      alert('Please select employee Id');
      return ;
    }
    let array = sql.split(",");
    if(array.length!= 1){
      alert('Please select only one employee');
      return;
    }

    var data = "salary_month=" + salary_month + "&status=" + status + '&sql=' + sql + "&excel=" + 0;
    url = '<?= base_url('admin/dashboard/actual_payslip')?>';

    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);

    ajaxRequest.onreadystatechange = function() {
      if (ajaxRequest.readyState == 4) {
        var resp = ajaxRequest.responseText;

        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1200,height=800');
        a.document.write(resp);
      }
    }
  }

  function com_payslip() {
    var ajaxRequest; // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    first_date = document.getElementById('process_date').value;
    second_date_el = document.getElementById('second_date');
    second_date = second_date_el ? second_date_el.value : '';
    status = 0;

    if(first_date ==''){
      alert('Please select First month or First Date');
      return ;
    }

    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if(sql ==''){
      alert('Please select employee Id');
      return ;
    }
    let array = sql.split(",");
    if(array.length!= 1){
      alert('Please select only one employee');
      return;
    }

    var data = "first_date=" + first_date + "&second_date=" + second_date + "&salary_month=" + first_date + "&status=" + status + '&sql=' + sql + "&excel=" + 0;
    url = '<?= base_url('admin/dashboard/com_payslip')?>';

    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);

    ajaxRequest.onreadystatechange = function() {
      if (ajaxRequest.readyState == 4) {
        var resp = ajaxRequest.responseText;

        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1200,height=800');
        a.document.write(resp);
      }
    }
  }

  function payslip() {
    actual_payslip();
  }
</script>


<script>
  $(document).ready(function(){
      $("#select_all").click(function(){
        $('input:checkbox').not(this).prop('checked', this.checked);
      });
  });

  function download_emp_excel_data() {
    var checkboxes = document.getElementsByName("select_emp_id[]");
    var sql = get_checked_value(checkboxes);

    if (sql == "") {
      alert("Please select employee Id");
      return;
    }

    // Create form dynamically
    var form = document.createElement("form");
    form.method = "POST";
    form.action = baseUrl + "admin/reports/download_emp_excel_data";
    form.target = "_blank"; // open in new tab to download

    var input3 = document.createElement("input");
    input3.type = "hidden";
    input3.name = "sql";
    input3.value = sql;
    form.appendChild(input3);

    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
  }

  function show_report(r, done){
    var ajaxRequest;  // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    status = document.getElementById('status').value;
    first_date = document.getElementById('process_date').value;
    second_date = document.getElementById('second_date').value;
    if(status ==''){
      alert('Please select status');
      return ;
    }

    if(r == 2 ){
      if(first_date ==''){
        alert('Please select first date');
        return ;
      }
      if(second_date ==''){
        alert('Please select second date');
        return ;
      }
    }

    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if(sql ==''){
      alert('Please select employee Id');
      return ;
    }
    var data = "first_date="+first_date+"&second_date="+second_date+"&status="+r+'&sql='+sql+'&done='+done;
    url = baseUrl + "admin/reports/show_report";
    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);
    ajaxRequest.onreadystatechange = function(){
      if(ajaxRequest.readyState == 4){
        // console.log(ajaxRequest);
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }

  function employee_summary(){
    var ajaxRequest;  // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    status = document.getElementById('status').value;

    if(status ==''){
      alert('Please select status');
      return ;
    }
    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if(sql ==''){
      alert('Please select employee Id');
      return ;
    }
    var data = "sql="+sql;
    url = baseUrl + "admin/reports/get_employee_summary";
    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);
    ajaxRequest.onreadystatechange = function(){
      if(ajaxRequest.readyState == 4){
        // console.log(ajaxRequest);
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }

  function emp_status_wise_report(){
    var ajaxRequest;  // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    first_date = document.getElementById('process_date').value;
    if(first_date ==''){
      alert('Please select status');
      return ;
    }
    var data = "first_date="+first_date;
    url = baseUrl + "admin/reports/emp_status_wise_report";
    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);
    ajaxRequest.onreadystatechange = function(){
      if(ajaxRequest.readyState == 4){
        // console.log(ajaxRequest);
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }

  function holyday_list(){
    var ajaxRequest;  // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    first_date = document.getElementById('process_date').value;
    if(first_date ==''){
      alert('Please select status');
      return ;
    }
    var data = "first_date="+first_date;
    url = baseUrl + "admin/reports/holyday_list";
    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);
    ajaxRequest.onreadystatechange = function(){
      if(ajaxRequest.readyState == 4){
        // console.log(ajaxRequest);
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }
  function employee_increment(){
    var ajaxRequest;  // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    status = document.getElementById('status').value;
    if(status ==''){
      alert('Please select status');
      return ;
    }
    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if(sql ==''){
      alert('Please select employee Id');
      return ;
    }
    let array = sql.split(",");
    if(array.length!= 1){
      alert('Please select only one employee');
      return
    };
    var data = "sql="+sql;
    url = baseUrl + "admin/reports/employee_increment";
    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);
    ajaxRequest.onreadystatechange = function(){
      if(ajaxRequest.readyState == 4){
        // console.log(ajaxRequest);
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }
  function salary_review_report(){
    var ajaxRequest;  // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    status = document.getElementById('status').value;
    first_date = document.getElementById('process_date').value;
    second_date = document.getElementById('second_date').value;
    if(status ==''){
      alert('Please select status');
      return ;
    }


      if(first_date ==''){
        alert('Please select first date');
        return ;
      }
      if(second_date ==''){
        alert('Please select second date');
        return ;
      }


    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if(sql ==''){
      alert('Please select employee Id');
      return ;
    }
    var data = "first_date="+first_date+"&second_date="+second_date+'&sql='+sql
    url = baseUrl + "admin/reports/salary_review_report";
    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);
    ajaxRequest.onreadystatechange = function(){
      if(ajaxRequest.readyState == 4){
        // console.log(ajaxRequest);
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }
  function date_active_inactive_report(){
    var ajaxRequest;  // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    status = document.getElementById('status').value;
    first_date = document.getElementById('process_date').value;
    second_date = document.getElementById('second_date').value;
    if(status ==''){
      alert('Please select status');
      return ;
    }


      if(first_date ==''){
        alert('Please select first date');
        return ;
      }
      if(second_date ==''){
        alert('Please select second date');
        return ;
      }


    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if(sql ==''){
      alert('Please select employee Id');
      return ;
    }
    var data = "first_date="+first_date+"&second_date="+second_date+'&sql='+sql
    url = baseUrl + "admin/reports/date_active_inactive_report";
    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);
    ajaxRequest.onreadystatechange = function(){
      if(ajaxRequest.readyState == 4){
        // console.log(ajaxRequest);
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }

  function show_meeting_report(key){
    var ajaxRequest;  // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    status = document.getElementById('status').value;
    attendance_date = document.getElementById('process_date').value;
    if(status ==''){
      alert('Please select status');
      return ;
    }
    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if(sql ==''){
      alert('Please select employee Id');
      return ;
    }
    if(attendance_date ==''){
      alert('Please select date');
      return ;
    }
    var data = "a_date="+attendance_date+"&status="+status+'&sql='+sql+"&key="+key;
    url = baseUrl + "admin/reports/show_meeting_report";
    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);
    ajaxRequest.onreadystatechange = function(){
      if(ajaxRequest.readyState == 4){
        // console.log(ajaxRequest);
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1600,height=800');
        a.document.write(resp);
      }
    }
  }

  function advance_salary_report(){
    var ajaxRequest;  // The variable that makes Ajax possible!
    ajaxRequest = new XMLHttpRequest();
    first_date = document.getElementById('process_date').value;
    second_date = document.getElementById('second_date').value;

    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if(sql ==''){
      alert('Please select employee Id');
      return ;
    }
    var data = "first_date="+first_date+"&second_date="+second_date+'&sql='+sql;
    url = baseUrl + "admin/reports/advance_salary_report";
    ajaxRequest.open("POST", url, true);
    ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    ajaxRequest.send(data);
    ajaxRequest.onreadystatechange = function(){
      if(ajaxRequest.readyState == 4){
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }

  function export_employee_lifecycle() {
    var checkboxes = document.getElementsByName('select_emp_id[]');
    var sql = get_checked_value(checkboxes);
    if(sql == ''){
      alert('Please select at least one employee from the right-side employee list.');
      return;
    }
    var emp_ids = sql.split(',');
    var user_id = emp_ids[0].trim();
    var url = baseUrl + "admin/reports/employee_lifecycle_view/" + user_id;
    window.open(url, '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
  }
</script>
