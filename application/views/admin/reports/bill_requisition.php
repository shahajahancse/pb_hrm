
<?php $session = $this->session->userdata('username');?>
<?php $get_animate = $this->Xin_model->get_content_animate();?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']);?>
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
</style>
<div id="loading">
    <img src="<?php echo base_url()?>skin/hrsale_assets/img/loding.gif">
</div>

<div class="col-lg-8">
    <div class="box mb-4 <?php echo $get_animate;?>">
        <div class="box-body">
            <?php $this->load->view('admin/filter_bill'); ?>
        </div>
    </div>

    <div id="loader" align="center" style="margin:0 auto; width:600px; overflow:hidden; display:none; margin-top:10px;">
        <img src="<?php echo base_url();?>/uploads/ajax-loader.gif" /></div>

    <div class="box <?php echo $get_animate;?>">
        <div class="box-header with-border" id="report_title">
            <h3 class="box-title" id="report"> Employee Report </h3>
        </div>

        <div class="box-body" id="emp_report">
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade active in" id="daily" role="tabpanel" aria-labelledby="daily-tab">
                    <button class="btn btn-sm btn-warning" onclick="bill_request()">Bill Report</button>
                    <button class="btn btn-sm btn-primary" onclick="bill_report()">Bill Request</button>
                </div>
            </div>
        </div>
        <div class="box-body" id="entry_form"> </div>
    </div>
</div>

<div class="col-lg-4">
    <?php $this->load->view('admin/filtered_data'); ?>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>skin/hrsale_assets/js/hrm.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.js"></script>
<script>
    $(document).ready(function() {
        // select all item or deselect all item
        $("#select_all").click(function() {
            $('input:checkbox').not(this).prop('checked', this.checked);
        });
    });
</script>

<script>
    function bill_request() {
        var ajaxRequest; // The variable that makes Ajax possible!
        ajaxRequest = new XMLHttpRequest();
        first_date = document.getElementById('process_date').value;
        second_date = document.getElementById('second_date').value;
        var bill_type   = document.getElementById('bill_type').value;
        var bill_status = document.getElementById('bill_status').value;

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

        var data = "first_date=" + first_date + '&second_date=' + second_date + '&bill_type=' + bill_type + '&bill_status=' + bill_status + '&sql=' + sql;
        url = "<?php echo base_url('admin/reports/bill_request')?>";
        ajaxRequest.open("POST", url, true);
        ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
        ajaxRequest.send(data);
        ajaxRequest.onreadystatechange = function() {
            if (ajaxRequest.readyState == 4) {
                // console.log(ajaxRequest.responseText); return;
                var resp = ajaxRequest.responseText;
                a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1600,height=800');
                a.document.write(resp);
                // a.close();
            }
        }
    }
</script>


<script>
    function bill_report() {
        var ajaxRequest = new XMLHttpRequest();
        var first_date  = document.getElementById('process_date').value;
        var second_date = document.getElementById('second_date').value;
        var bill_type   = document.getElementById('bill_type').value;
        var bill_status = document.getElementById('bill_status').value;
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

        var data = "first_date=" + first_date + '&second_date=' + second_date + '&bill_type=' + bill_type + '&bill_status=' + bill_status + '&sql=' + sql;
        var url = "<?php echo base_url('admin/reports/bill_requisition_report')?>";
        ajaxRequest.open("POST", url, true);
        ajaxRequest.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
        ajaxRequest.send(data);
        ajaxRequest.onreadystatechange = function() {
            if (ajaxRequest.readyState == 4) {
                var resp = ajaxRequest.responseText;
                var a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1600,height=800');
                a.document.write(resp);
            }
        }
    }
</script>
