<?php $session = $this->session->userdata('username');?>
<span class="h4" id="manu_form">Salary Hold / Active Form</span>
<button id="back_report" class="btn btn-sm btn-primary col-6"  style="float:right;padding: 6px 10px !important;">Back Report</button>

<div id="form_manually" style="margin-top:30px">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item active">
            <a class="nav-link active" id="insert-tab" data-toggle="tab" href="#insert" role="tab" aria-controls="insert" aria-selected="true">Insert</a>
        </li>
    </ul>

    <div class="tab-content" id="myTabContent" style="margin-top:20px">
        <div class="tab-pane fade active in" id="insert" role="tabpanel" aria-labelledby="insert-tab">
            <div class="col-lg-12">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Select Type</label>
                        <div class="input-group input-group-sm">
                            <select class="form-control select2" name="active_hold_salary" id="active_hold_salary" style="width: 100%;">
                                <option value="">Select one</option>
                                <option value="3">Active Salary List</option>
                                <option value="2">Hold Salary List</option>
                                <option value="1">Inactive List</option>
                            </select>
                            <span class="input-group-btn" style="">
                                <button style="margin-left: 5px;" class="btn btn-primary" type="button" onclick="hold_active_salary()"> Submit </button>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>skin/hrsale_assets/js/hrm.js"></script>
<script>
    $(document).ready(function(){
        $("#back_report").click(function(){
            $('#emp_report').show();
            $('#report_title').show();
            $("#back_report").hide();
            $('#manu_form').hide();
            $("#form_manually").hide();
        });
    });
</script>

<script>
    function hold_active_salary() {
        var url_ab = "<?php echo base_url('admin/attendance/hold_active_salary'); ?>";
        active_hold = document.getElementById('active_hold_salary').value;
        salary_month = document.getElementById('salary_month').value;
        var emp_id = document.getElementsByName('select_emp_id[]');
        var sql = get_checked_value(emp_id);

        if(salary_month == ''){
            alert('Please select salary month');
            return ;
        }
        if(active_hold == ''){
            alert('Please select active or hold salary');
            return ;
        }

        if (sql == '') {
            alert('Please select employee Id');
            return;
        }

        var empIds = sql.split(',').filter(function(id) {
            return id.trim() !== '';
        });

        if (empIds.length > 1) {
            alert('Please select only one employee at a time.');
            return;
        }

        var okyes;
        okyes=confirm('Are you sure you want to update ?');
        if(okyes==false){
            return;
        };

        $.ajax({
            url: url_ab,
            type: 'POST',
            data: {
                "sql": sql,
                "active_hold": active_hold,
                "salary_month": salary_month
            },
            success: function(response) {
                if (response == 'Successfully') {
                    showSuccessAlert('Record Successfully Updated','no');
                }else{
                    showErrorAlert(response);
                }
            }
        });
    }
</script>

