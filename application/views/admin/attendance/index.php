
<?php $session = $this->session->userdata('username'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">

    <style>
        #loading {
            visibility: hidden;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 3;
            /* set z-index higher than other elements */
            background-color: rgba(255, 255, 255, 0.8);
            /* semi-transparent background */
        }

        #loading img {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .sbtn {
            background: #2393e3eb;
            color: white;
            margin-right: 10px;
            padding: 6px 10px !important;
            margin-top: 13px;
        }

        /* Customize the label (the checkbox-btn) */
        .checkbox-btn {
            display: block;
            position: relative;
            padding-left: 30px;
            margin-bottom: 10px;
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        /* Hide the browser's default checkbox */
        .checkbox-btn input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        .checkbox-btn label {
            cursor: pointer;
            font-size: 14px;
        }

        /* Create a custom checkbox */
        .checkmark {
            content: 'zfdsdf';
            position: absolute;
            top: 0;
            left: 0;
            height: 25px;
            width: 25px;
            border: 2.5px solid #000000;
            transition: .2s linear;
        }

        .checkbox-btn input:checked~.checkmark {
            background-color: transparent;
            color: #0ea021;
        }

        /* Create the checkmark/indicator (hidden when not checked) */
        .checkmark:after {
            content: "";
            position: absolute;
            visibility: hidden;
            opacity: 0;
            left: 50%;
            top: 40%;
            width: 10px;
            height: 14px;
            border: 2px solid #0ea021;
            filter: drop-shadow(0px 0px 10px #0ea021);
            border-width: 0 2.5px 2.5px 0;
            transition: .2s linear;
            transform: translate(-50%, -50%) rotate(-90deg) scale(0.2);
        }

        /* Show the checkmark when checked */
        .checkbox-btn input:checked~.checkmark:after {
            visibility: visible;
            opacity: 1;
            transform: translate(-50%, -50%) rotate(0deg) scale(1);
            animation: pulse 1s ease-in;
        }

        .checkbox-btn input:checked~.checkmark {
            transform: rotate(45deg);
            border: none;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: translate(-50%, -50%) rotate(0deg) scale(1);
            }

            50% {
                transform: translate(-50%, -50%) rotate(0deg) scale(1.6);
            }
        }
        .emp-count {
            color: red;
            font-weight: bold; /* optional */
        }
    </style>

    <div id="loading">
        <img src="<?php echo base_url() ?>skin/hrsale_assets/img/loding.gif">
    </div>

    <div class="modal fade bd-example-modal-lg" id="latecommentm" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">

            <div class="modal-content" style="padding: 18px;border: 1px solid black;margin: 5px;overflow: auto;">
                <div class="col-md-12">
                    <p class="col-md-6" style="font-weight: bold;font-size: 20px;text-align: left;">Late comment</p>
                    <p class="col-md-6" style="font-weight: bold;font-size: 20px;text-align: right;">Date <span
                            id="date"></span></p>
                </div>

                <form id="lateform">
                    <input type="hidden" id="datein" name="date" value="">
                    <div id="latecommentform"></div>
                    <div class="col-md-12" style="margin-top: 10px;text-align-last: right;">
                        <input class="btn btn-primary" type="submit" value="Save">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade bd-example-modal-lg" id="extra_present_approval_modal" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="margin-top: 65px;">
            <div class="modal-content" style="padding: 18px;border: 1px solid black;margin: 5px;overflow: auto;">
                <div class="col-md-12">
                    <p class="col-md-6" style="font-weight: bold;font-size: 20px;text-align: left;">Extra Present Approval
                    </p>
                </div>
                <form id="extra_present_approval_form">
                    <div class="col-md-12" style="display: flex;flex-direction: column;gap: 9px;">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Employee Name</th>
                                    <th>Date</th>
                                    <th>In</th>
                                    <th>Out</th>
                                    <th>Status</th>
                                    <th>Approve status</th>
                                </tr>
                            </thead>
                            <tbody id="extra_present_approval_data">

                            </tbody>
                        </table>
                        <div class="col-md-12" style="margin-top: 10px;text-align-last: right;">
                            <a class="btn btn-primary" href="#" data-dismiss="modal">Close</a>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- punishment modal -->
    <div class="modal fade bd-example-modal-lg" id="punish_modal" tabindex="-1" aria-hidden="true" role="dialog"
        aria-labelledby="myLargeModalLabel">
        <div class="modal-dialog modal-lg">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Manual Attendance List</h4>
                </div>

                <div class="modal-body">
                    <form id="punishForm">
                        <div class="col-md-12" style="">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Employee name</th>
                                        <th>Date</th>
                                        <th>Remark</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="punish_from"> </tbody>
                            </table>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-danger" style="margin-top:10px !important"
                                data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- modal close -->

    <!-- Confirm attendance modal -->
    <div class="modal fade bd-example-modal-lg" id="emp_attn_status_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                <button  type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Employee Attendance Status Wise List</h4>
                </div>

                <div class="modal-body">
                    <div class="col-md-12" style="display: inline-flex;margin-bottom: -16px;">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <td>Sl.</td>
                                    <td style="">Employee Name</td>
                                    <td style="">Date</td>
                                    <td style="">In</td>
                                    <td style="">Out</td>
                                    <td style="">Status</td>
                                    <td style="">Remark</td>
                                </tr>
                            </thead>
                            <tbody id="emp_attendance_list">

                            </tbody>
                        </table>
                    </div>

                    <div class="modal-footer" >
                        <button type="button" class="btn btn-sm btn-danger" style="margin-top:10px !important" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- modal close -->


    <div class="col-lg-8">
        <!-- search, filter and process -->
        <div class="box mb-4 <?php echo $get_animate; ?>">
            <div class="box-body">
                <?php $this->load->view('admin/filter'); ?>
                <div class="col-md-12 text-right">
                    <div class="form-group"> &nbsp;
                        <!-- <button class="btn btn-primary" onclick="remote_attn_process()">Remote Process</button>
                        <button class="btn btn-success" onclick="attn_final_process()">Final Process</button> -->
                        <button class="btn btn-primary" onclick="date_between_attn_process()">Date between Process</button>
                        <button class="btn btn-success" onclick="attn_process()">Process</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- loader -->
        <div id="loader" align="center" style="margin:0 auto; width:600px; overflow:hidden; display:none; margin-top:10px;">
            <img src="<?php echo base_url('skin/img/ajax-loader.gif'); ?>" />
        </div>

        <!-- employee report content start -->
        <div class="box <?php echo $get_animate; ?>">
            <div class="box-header with-border" id="report_title">
                <h3 class="box-title" id="report"> Emp. Report
                </h3>
                <div class="box-tools pull-right">
                    <!-- <button id="confirm_attn" class="btn btn-sm btn-primary" style="padding: 6px 10px !important;">Confirm Attn</button> -->
                    <button id="manually_entry" class="btn btn-sm btn-primary" style="padding: 6px 10px !important;">Manual Attn</button>

                    <?php if (false) { // Disabled Punch, Early Out, E.Present Approve ?>
                    <?php
                        $this->db->select("attendance_request.*, xin_employees.first_name, xin_employees.last_name");
                        $this->db->from('attendance_request');
                        $this->db->join('xin_employees', 'xin_employees.user_id = attendance_request.emp_id');
                        $this->db->where('proxi_id !=', 0);
                        $this->db->order_by("attendance_request.id", "desc");
                        $count = $this->db->get()->num_rows();
                    ?>

                    <a class="btn btn-sm btn-primary" target="_blank" href="<?= base_url('admin/attendance/punch_request_list') ?>" style="padding: 6px 10px !important;">Punch
                        <span class="badge badge-danger" style="background-color: red !important; color: white !important;"><?= $count ?></span>
                    </a>

                    <?php
                        $date = date('Y-m-d');
                        $early_out_pending_count = 0;
                        if ($this->db->table_exists('xin_early_out_request')) {
                            $user_info_idx = $this->Xin_model->read_user_info($session['user_id']);
                            $role_id_idx = !empty($user_info_idx[0]->user_role_id) ? $user_info_idx[0]->user_role_id : (isset($session['role_id']) ? $session['role_id'] : 0);
                            if ($role_id_idx == 3) {
                                $early_out_pending_count = $this->db->get_where('xin_early_out_request', array('date >=' => $date, 'status' => 0, 'emp_id' => $session['user_id']))->num_rows();
                            } else {
                                $early_out_pending_count = $this->db->get_where('xin_early_out_request', array('date >=' => $date, 'status' => 0))->num_rows();
                            }
                        }
                    ?>
                    <a class="btn btn-sm btn-primary" href="<?= base_url('admin/attendance/early_out_request') ?>" style="padding: 6px 10px !important;">Early Out
                        <span class="badge badge-danger" style="background-color: red !important; color: white !important;"><?= $early_out_pending_count ?></span>
                    </a>

                    <button onclick="extra_present_approval()" class="btn btn-sm btn-primary" style="padding: 6px 10px !important;">E.Present Approve</button>
                    <?php } ?>
                </div>
            </div>

            <!-- Report Content -->
            <div class="box-body" id="emp_report">
                <ul class="nav nav-tabs " id="myTab" role="tablist">
                    <li class="nav-item active">
                        <a class="nav-link " id="daily-tab" data-toggle="tab" href="#daily" role="tab" aria-controls="daily"
                            aria-selected="true">Daily</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" id="monthly-tab" data-toggle="tab" href="#monthly" role="tab"
                            aria-controls="monthly" aria-selected="false">Monthly</a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link" id="continuously-tab" data-toggle="tab" href="#continuously" role="tab"
                            aria-controls="continuously" aria-selected="false">Continuously</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" id="performance-tab" data-toggle="tab" href="#performance" role="tab"
                            aria-controls="performance" aria-selected="false">Performance</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="hrm-tab" data-toggle="tab" href="#hrm" role="tab"
                            aria-controls="hrm" aria-selected="false">Hrm</a>
                    </li> -->
                </ul>

                <!-- Tab panes Report button -->
                <div class="tab-content" id="myTabContent">

                    <div class="tab-pane fade active in" id="daily" role="tabpanel" aria-labelledby="daily-tab">
                        <!-- <button class="btn btn-sm sbtn" onclick="latecomment('latecomment')">Daily Late comment</button>
                        <button class="btn btn-sm sbtn" onclick="daily_attn_summary(1)">attn Summary</button> -->
                        <button class="btn btn-sm sbtn" onclick="daily_report('all')">All</button>
                        <button class="btn btn-sm sbtn" onclick="daily_report('Present')">Present</button>
                        <button class="btn btn-sm sbtn" onclick="daily_report('Absent')">Absent</button>
                        <!-- <button class="btn btn-sm sbtn" onclick="daily_report('Present',1)">Late</button>
                        <button class="btn btn-sm sbtn" onclick="daily_report('Early Out')">Early Out</button>
                        <button class="btn btn-sm sbtn" onclick="lunch_report('Lunch in/out')">Lunch In/Out</button>
                        <button class="btn btn-sm sbtn" onclick="lunch_report('Lunch Late',1)">Lunch Late</button>
                        <button class="btn btn-sm sbtn" onclick="movement_report('Movement')">Movement</button> -->
                        <button class="btn btn-sm sbtn" onclick="leavecal(1,[1,2,3,4])">Leave Applyed</button>
                    </div>

                    <?php if (false) { // Disabled Monthly tab ?>
                    <div class="tab-pane fade" id="monthly" role="tabpanel" aria-labelledby="monthly-tab">
                        <button class="btn btn-sm sbtn" onclick="monthly_report()">Monthly Register Report</button>
                        <button class="btn btn-sm sbtn" onclick="leavecal(2,[1,4])">Leave Pending</button>
                        <button class="btn btn-sm sbtn" onclick="leavecal(2,[2])">Leave Approved</button>
                        <button class="btn btn-sm sbtn" onclick="leavecal(2,[3])">Leave Rejected</button>
                    </div>
                    <?php } ?>

                    <div class="tab-pane fade" id="continuously" role="tabpanel" aria-labelledby="continuously-tab">
                        <button class="btn btn-sm sbtn" onclick="jobCard()">Job Card</button>
                        <?php if (false) { // Disabled extra Continuously buttons ?>
                        <?php if ($session['role_id'] == 1) { ?>
                        <button class="btn btn-sm sbtn" onclick="manual_entry_list()">Manual Entry</button>
                        <?php } ?>
                        <button class="btn btn-sm sbtn" onclick="list_punishment_ajax()"> Modify Attendance </button>
                        <button class="btn btn-sm sbtn" onclick="attn_confirm_report()">Attn confirmed Report</button>
                        <button class="btn btn-sm sbtn" onclick="extra_present()">Extra Present</button>
                        <button class="btn btn-sm sbtn" onclick="latecount(0)">No Late</button>
                        <button class="btn btn-sm sbtn" onclick="movReport('all')">All Movement</button>
                        <button class="btn btn-sm sbtn" onclick="movReport(0)">Unpaid Movement</button>
                        <button class="btn btn-sm sbtn" onclick="movReport(1)">Process Movement</button>
                        <button class="btn btn-sm sbtn" onclick="movReport(3)">Reject Movement</button>
                        <button class="btn btn-sm sbtn" onclick="movReport(4)">Paid Movement</button>
                        <button class="btn btn-sm sbtn" onclick="leavecal(3,[1,4])">Leave Pending</button>
                        <button class="btn btn-sm sbtn" onclick="leavecal(3,[2])">Leave Approved</button>
                        <button class="btn btn-sm sbtn" onclick="leavecal(3,[3])">Leave Rejected</button>
                        <button class="btn btn-sm sbtn" onclick="absent()">Absent</button>
                        <button class="btn btn-sm sbtn" onclick="overtime()">Overtime</button>
                        <button class="btn btn-sm sbtn" onclick="nda_report()">NDA Report</button>
                        <?php } ?>
                    </div>

                    <?php if (false) { // Disabled Performance & Hrm tabs ?>
                    <div class="tab-pane fade" id="performance" role="tabpanel" aria-labelledby="performance-tab">
                        <button class="btn btn-sm ddgd" onclick="latecountsummary()">Late Summary Report</button>
                        <button class="btn btn-sm sbtn" onclick="latecount(1)">Late</button>
                        <button class="btn btn-sm sbtn" onclick="latecount(0)">No Late</button>
                        <button class="btn btn-sm sbtn" onclick="overtime()">Overtime</button>
                        <button class="btn btn-sm sbtn" onclick="absent()">Absent</button>
                        <button class="btn btn-sm sbtn" onclick="extra_present()">Extra Present</button>
                        <button class="btn btn-sm sbtn" onclick="overall_performance()">Over All Performance</button>
                        <button class="btn btn-sm sbtn" onclick="overall_performance_yearly()">Get Yearly report</button>
                    </div>

                    <div class="tab-pane fade" id="hrm" role="tabpanel" aria-labelledby="hrm-tab">
                        <button class="btn btn-sm ddgd" onclick="download_emp_excel_data()">Employee Data</button>
                        <button class="btn btn-sm sbtn" onclick="employee_summary()">Employee summary</button>
                        <button class="btn btn-sm sbtn" onclick="date_active_inactive_report()">Employee Active/Inactive List</button>
                        <button class="btn btn-sm sbtn" onclick="show_report(1)">Employee Details List</button>
                        <button class="btn btn-sm sbtn" onclick="emp_status_wise_report()">Status Wise List</button>
                        <button class="btn btn-sm sbtn" onclick="advance_salary_report()">Advanced Salary Report</button>
                        <button class="btn btn-sm sbtn" onclick="show_report(7,1)">All Increment List</button>
                        <button class="btn btn-sm sbtn" onclick="show_report(2,1)">Increment</button>
                        <button class="btn btn-sm sbtn" onclick="salary_review_report()">Salary Review</button>
                        <button class="btn btn-sm sbtn" onclick="show_report(3,1)">Promotion</button>
                        <button class="btn btn-sm sbtn" onclick="show_report(1,1)">Probation to Regular</button>
                        <button class="btn btn-sm sbtn" onclick="show_report(4,1)">Intern to Probation</button>
                        <button class="btn btn-sm sbtn" onclick="show_report(5,1)">Intern to Regular</button>
                        <button class="btn btn-sm sbtn" onclick="employee_increment()">Single Increment/Promotion List</button>
                        <button class="btn btn-sm sbtn" onclick="emp_salary_summary(5)">Salary Summary</button>
                        <button class="btn btn-sm sbtn" onclick="actual_payslip()">Pay Slip</button>
                        <button class="btn btn-sm sbtn" onclick="com_emp_salary_summary(5)">Com. Salary Summary</button>
                        <button class="btn btn-sm sbtn" onclick="com_payslip()">Com. Pay Slip</button>
                        <button class="btn btn-sm btn-success" style="padding: 6px 10px !important;" onclick="show_report(5)">Using Device</button>
                        <button class="btn btn-sm btn-success" style="padding: 6px 10px !important;" onclick="holyday_list()">Holidays</button>
                        <button class="btn btn-sm btn-primary" style="background:#0177bc; border-color:#0177bc; font-weight:700; padding: 6px 10px !important;" onclick="export_employee_lifecycle()"><i class="fa fa-file-excel-o"></i> Emp. Master Report</button>
                    </div>
                    <?php } // End disabled Performance & Hrm tabs ?>

                    <style>
                        #myTabContent > .tab-pane.active {
                            display: flex !important;
                            flex-wrap: wrap !important;
                            gap: 8px 10px !important;
                            align-items: center !important;
                            margin-top: 20px !important;
                        }
                        #myTabContent > .tab-pane .sbtn,
                        #myTabContent > .tab-pane .ddgd,
                        #myTabContent > .tab-pane .btn {
                            margin-top: 0 !important;
                            margin-right: 0 !important;
                            margin-bottom: 0 !important;
                        }
                        .sbtn {
                            background: #2393e3eb;
                            color: white;
                            padding: 6px 10px !important;
                        }
                        .ddgd,
                        .ddgd:hover,
                        .ddgd:focus,
                        .ddgd:active,
                        .ddgd:focus:active {
                            background-color: #1a1b1ceb !important;
                            color: #fff !important;
                            border-color: #1a1b1ceb !important;
                            box-shadow: none !important;
                            padding: 6px 10px !important;
                        }
                    </style>
                </div>
            </div>

            <div class="box-body" id="confirm_attn_form"> </div>

            <div class="box-body" id="entry_form"> </div>
        </div>
    </div>

    <div class="col-lg-4">
        <?php $this->load->view('admin/filtered_data'); ?>
    </div>

<script type="text/javascript" src="<?php echo base_url() ?>skin/hrsale_assets/js/hrm.js"></script>

<script>
    function resetReport() {
        $('#emp_report').show();
        $('#report_title').show();
        $("#back_report").hide();
        $("#back_to_report").hide();
        $('#manu_form').hide();
        $("#form_manually").hide();
    }
    $(document).ready(function(){
        $('#process_date').on('changeDate', function (e) {
            resetReport();
        });

        $('#process_date').click('changeDate', function (e) {
            resetReport();
        });
    });
</script>

<script>
    $(document).ready(function () {
        $("#confirm_attn").click(function () {
            var process_date = $('#process_date').val();
            if (process_date == '') {
                alert('Please select process date');
                return;
            }
            $('#emp_report').hide();
            $('#report_title').hide();

            $("#confirm_attn_form").load(
                "<?php echo base_url() ?>admin/attendance/confirm_attn",
                { process_date: process_date }
            );
        });
    });
</script>



<script>
    function advance_salary_report() {
        var ajaxRequest;  // The variable that makes Ajax possible!
        ajaxRequest = new XMLHttpRequest();
        first_date = document.getElementById('process_date').value;
        second_date = document.getElementById('second_date').value;

        var checkboxes = document.getElementsByName('select_emp_id[]');
        var sql = get_checked_value(checkboxes);
        if (sql == '') {
            alert('Please select employee Id');
            return;
        }
        var data = "first_date=" + first_date + "&second_date=" + second_date + '&sql=' + sql;
        url = "<?= base_url('admin/reports/advance_salary_report') ?>";
        ajaxRequest.open("POST", url, true);
        ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
        ajaxRequest.send(data);
        ajaxRequest.onreadystatechange = function () {
            if (ajaxRequest.readyState == 4) {
                var resp = ajaxRequest.responseText;
                a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
                a.document.write(resp);
            }
        }
    }
</script>

<script>
    function list_punishment_ajax() {
        var url_ab = "<?php echo base_url('admin/attendance/list_punishment_ajax'); ?>";
        from_date = document.getElementById('process_date').value;
        to_date = document.getElementById('second_date').value;

        if (from_date == '') {
            alert('Please select First Date');
            return;
        }

        if (to_date == '') {
            alert('Please select Second Date');
            return;
        }

        $.ajax({
            url: url_ab,
            type: 'POST',
            data: {
                from_date: from_date,
                to_date: to_date
            },
            // Handle the response from the server
            success: function (jsonArray) {
                // Clear the contents of two HTML elements with IDs 'total' and 'empfrom'
                $('#punish_from').empty();
                // Parse the response from the server, which is expected to be a JSON array
                const response = JSON.parse(jsonArray);
                // Create a variable named "item" that will hold the HTML code for each row in the employee table
                let item = '';

                // Loop through each element in the JSON array and create HTML code for each row in the employee table
                $.each(response, function (index, employee) {
                    // Convert to Date object
                    let d = employee.date ? new Date(employee.date) : null;
                    // Format as dd-mm-yyyy
                    let formattedDate = ("0" + d.getDate()).slice(-2) + "-" +
                        ("0" + (d.getMonth() + 1)).slice(-2) + "-" +
                        d.getFullYear();

                    const row = `<tr>
              <td> ${index + 1} </td>
              <td> ${employee.first_name} ${employee.last_name} </td>
              <td> ${formattedDate} </td>
              <td> ${employee.reason} </td>
              <td>
                <a onclick="delete_punishment(this, ${employee.id}, 2)" class="btn btn-sm btn-success" style="padding: 6px 10px !important;margin-right:16px;margin-top:5px">Approved</a>
                <a onclick="delete_punishment(this, ${employee.id}, 3)" class="btn btn-sm btn-warning" style="padding: 6px 10px !important;margin-right:16px;margin-top:5px">Cancel</a>
                <a onclick="delete_punishment(this, ${employee.id}, 4)" class="btn btn-sm btn-danger" style="padding: 6px 10px !important;margin-right:16px;margin-top:5px">Delete</a>
              </td>
            </tr>`;
                    item += row;
                });

                // Add the HTML code for each row to an HTML element with ID 'empfrom'
                $('#punish_from').append(item);
                // Add count after the last row in #punish_from
                $('#punish_modal').modal('show');
            }
        });
    }

    function delete_punishment(el, id, status) {
        var url_ab = "<?php echo base_url('admin/attendance/delete_punishment'); ?>";
        var okyes;
        okyes = confirm('Are you sure you want to delete?');
        if (okyes == false) {
            return;
        };

        $.ajax({
            url: url_ab,
            type: 'POST',
            data: {
                "id": id,
                "status": status
            },
            success: function (response) {
                if (response == 'Successfully') {
                    $(el).closest('tr').remove();
                } else {
                    console.log(response);
                }
            }
        });
    }
</script>


<script>
    $(document).ready(function () {

        // $('#manu_form').hide();
        $("#manually_entry").click(function () {
            $('#emp_report').hide();
            $('#report_title').hide();
            $("#entry_form").load("<?php echo base_url() ?>" + "admin/attendance/manually");
        });

        // select all item or deselect all item
        $("#select_all").click(function () {
            $('input:checkbox').not(this).prop('checked', this.checked);
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.js"></script>
<script>
    $(document).ready(function () {
        // Bind submit event of the form
        $('#lateform').submit(function (e) {
            e.preventDefault();
            $('#latecommentm').modal('hide');
            $('#loading').css({
                visibility: 'visible'
            });
            // Prevent form submission


            // Get the form data
            var formData = $(this).serialize();

            // Send AJAX request
            $.ajax({
                url: '<?php echo site_url("admin/attendance/add_latecomment"); ?>',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function (response) {
                    $('#loading').css({
                        visibility: 'hidden'
                    });
                    // Handle the response from the server
                    Swal.fire({
                        title: 'Success!',
                        text: response,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                },
                error: function (xhr, status, error) {
                    console.log(xhr.responseText);
                }
            });
        });
    });
</script>

<script>
    function extra_present_approval() {
        first_date = document.getElementById('process_date').value;
        second_date = document.getElementById('second_date').value;
        var checkboxes = document.getElementsByName('select_emp_id[]');
        var sql = get_checked_value(checkboxes);
        if (sql == '') {
            alert('Please select employee Id');
            return;
        }

        if (first_date == '') {
            alert('Please select first date');
            return;
        }
        if (second_date == '') {
            alert('Please select second date');
            return;
        }

        var url = "<?php echo base_url('admin/attendance/extra_present_approval'); ?>";
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                "sql": sql,
                "first_date": first_date,
                "second_date": second_date
            },
            success: function (response) {
                $('#extra_present_approval_modal').modal('show');
                var item = ''
                arr = JSON.parse(response);
                if (arr.length != 0) {
                    $.each(arr, function (index, value) {
                        item += '<tr>';
                        item += '<td class="">' + value.first_name + ' ' + value.last_name + '</td>';
                        item += '<td class="">' + value.attendance_date + '</td>';
                        item += '<td class="">' + value.clock_in + '</td>';
                        item += '<td class="">' + value.clock_out + '</td>';
                        item += '<td class="">Extra Present</td>';
                        item += `<td class="">
                            <label class="checkbox-btn">
                                    <label for="checkbox"></label>
                                    <input id="checkbox"  onchange="extra_present_approval_press(this,${value.time_attendance_id})" type="checkbox" ${value.extra_ap == 1 ? 'checked' : ''}>
                                    <span class="checkmark"></span>
                            </label>
                            </td>`;
                        item += '</tr>';
                    });
                }
                $('#extra_present_approval_data').html(item);
            },
            error: function (xhr, status, error) {
                console.log(xhr.responseText);
            }
        })
    }
</script>
<script>
    function extra_present_approval_press(data, time_attendance_id) {
        if (data.checked) {
            data = 1
        } else {
            data = 0
        }
        var url = "<?php echo base_url('admin/attendance/extra_present_approval_press'); ?>";
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                "data": data,
                "time_attendance_id": time_attendance_id
            },
            success: function (response) {
                console.log(response);
            },
            error: function (xhr, status, error) {
                console.log(xhr.responseText);
            }
        })
    }
</script>

<script>
  function emp_salary_summary() {
    var ajaxRequest;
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
      return;
    }

    var data = "first_date=" + first_date + "&second_date=" + second_date + '&sql=' + sql + "&excel=" + 0;
    url = '<?= base_url('admin/dashboard/emp_salary_summary')?>';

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

  function com_emp_salary_summary() {
    var ajaxRequest;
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
      return;
    }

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

  function actual_payslip() {
    var ajaxRequest;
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
    var ajaxRequest;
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

  function download_emp_excel_data() {
    var checkboxes = document.getElementsByName("select_emp_id[]");
    var sql = get_checked_value(checkboxes);

    if (sql == "") {
      alert("Please select employee Id");
      return;
    }

    var form = document.createElement("form");
    form.method = "POST";
    form.action = baseUrl + "admin/reports/download_emp_excel_data";
    form.target = "_blank";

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
    var ajaxRequest;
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
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }

  function employee_summary(){
    var ajaxRequest;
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
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }

  function emp_status_wise_report(){
    var ajaxRequest;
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
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }

  function holyday_list(){
    var ajaxRequest;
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
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }

  function employee_increment(){
    var ajaxRequest;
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
      return;
    }
    var data = "sql="+sql;
    url = baseUrl + "admin/reports/employee_increment";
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

  function salary_review_report(){
    var ajaxRequest;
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
        var resp = ajaxRequest.responseText;
        a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1400,height=800');
        a.document.write(resp);
      }
    }
  }

  function date_active_inactive_report(){
    var ajaxRequest;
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
