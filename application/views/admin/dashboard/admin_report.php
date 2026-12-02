<?php $session = $this->session->userdata('username');?>
<?php $get_animate = $this->Xin_model->get_content_animate();?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']);?>
<style>
    .box {
        margin-bottom: 2px !important;
    }
    .box-5 {
        margin-top: 5px !important;
    }
    .top {
        top: -20px !important;
    }
    #report_tap_menu {
        padding: 0px !important;
    }
    #report_taps>li.active>a, #report_taps>li.active>a:focus, #report_taps>li.active>a:hover {
        background-color: #8fb8d9 !important;
    }
</style>
<style>
    #loading {
        visibility: hidden; position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 9999;
        background-color: rgba(255, 255, 255, 0.8);
    }
    #loading img {
        position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
    }
    .sbtn {
        background: #2393e3eb;
        color: white;
        margin-right: 10px;
        padding: 6px 10px !important;
        margin-top: 13px;
    }
</style>

<div id="loading"> <img src="<?php echo base_url() ?>skin/hrsale_assets/img/loding.gif"> </div>

<div class="box top <?php echo $get_animate; ?>">
    <div class="box-body" id="report_tap_menu">
        <ul class="nav nav-tabs" id="report_taps">
            <!-- <li>
                <a href="javascript:void(0)" onclick="loadReport('ta',this)">TA</a>
            </li> -->
            <li>
                <a href="javascript:void(0)" onclick="loadReport('leave',this)">Leave</a>
            </li>
            <li class="active">
                <a href="javascript:void(0)" onclick="loadReport('attendance',this)">Attendance</a>
            </li>
            <li>
                <a href="javascript:void(0)" onclick="loadReport('salary',this)">Salary</a>
            </li>
            <!-- <li>
                <a href="javascript:void(0)" onclick="loadReport('lunch',this)">Lunch</a>
            </li>
            <li>
                <a href="javascript:void(0)" onclick="loadReport('accounts',this)">Accounts</a>
            </li>
            <li>
                <a href="javascript:void(0)" onclick="loadReport('sub_mission',this)">Sub Mission</a>
            </li>
            <li>
                <a href="javascript:void(0)" onclick="loadReport('store',this)">Store</a>
            </li>
            <li>
                <a href="javascript:void(0)" onclick="loadReport('inventory',this)">Inventory</a>
            </li> -->
            <li>
                <a href="javascript:void(0)" onclick="loadReport('hrm',this)">Hrm</a>
            </li>
            <!-- <li>
                <a href="javascript:void(0)" onclick="loadReport('snack',this)">Snack</a>
            </li> -->
        </ul>
    </div>
</div>

<div id="report_container"></div>


<script>
    function loadReport(type,obj)
    {
        $(".nav-tabs li").removeClass("active");
        $(obj).parent().addClass("active");

        $.ajax({
            url: "<?php echo site_url("admin/dynamic_dashboard/load_report_tab") ?>",
            type: "POST",
            data:{type:type},
            beforeSend:function(){
                $("#report_container").html("<center><h4>Loading...</h4></center>");
            },
            success:function(res){
                $("#report_container").html(res);
                initComponents();
            }
        });
    }

    $(function(){
        var defaultTab = '<?php echo $this->input->get("tab") ? htmlspecialchars($this->input->get("tab")) : "attendance"; ?>';
        var tabLink = $("#report_taps a[onclick*=\"loadReport('" + defaultTab + "'\"]")[0];
        if (!tabLink) {
            tabLink = $(".nav-tabs li:first a")[0];
            defaultTab = 'attendance';
        }
        loadReport(defaultTab, tabLink);
    });
</script>

<script>
    function initComponents()
    {
        $("#select_all").click(function () { $("input:checkbox").not(this).prop("checked", this.checked); });

        $(".attendance_date").datepicker({
            changeMonth: true,
            changeYear: true,
            maxDate: "0",
            dateFormat: "yy-mm-dd",
            altField: "#date_format",
            altFormat: js_date_format,
            yearRange: "1970:" + new Date().getFullYear(),
            beforeShow: function (input) {
                $(input).datepicker("widget").show();
            }
        });
    }
</script>

