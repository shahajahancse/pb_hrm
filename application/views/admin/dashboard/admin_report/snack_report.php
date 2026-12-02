<?php $session = $this->session->userdata('username');?>
<?php $get_animate = $this->Xin_model->get_content_animate();?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']);?>
<style>
    #loading {
        visibility: hidden;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        background-color: rgba(255, 255, 255, 0.8);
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
        padding: 6px 12px !important;
        margin-top: 13px;
        border: none;
        border-radius: 4px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .sbtn:hover {
        background: #1a7ec4;
        color: #fff;
    }
</style>

<div id="loading"> <img src="<?php echo base_url()?>skin/hrsale_assets/img/loding.gif"> </div>

<div class="row">
    <div class="col-lg-8">
        <div class="box mb-4 <?php echo $get_animate;?>">
            <div class="box-body">
                <?php $this->load->view('admin/filter'); ?>
            </div>
        </div>

        <div id="loader" align="center" style="margin:0 auto; width:600px; overflow:hidden; display:none; margin-top:10px;">
            <img src="<?php echo base_url();?>/uploads/ajax-loader.gif" />
        </div>

        <div class="box box-5 <?php echo $get_animate;?>">
            <div class="box-header with-border" id="report_title">
                <h3 class="box-title" id="report">
                    <i class="fa fa-coffee" style="color: #0177bc; margin-right: 6px;"></i> Snack Report Panel
                </h3>
            </div>

            <div class="box-body" id="emp_report">
                <ul class="nav nav-tabs " id="myTab" role="tablist">
                    <li class="nav-item active">
                        <a class="nav-link " id="daily-tab" data-toggle="tab" href="#daily" role="tab" aria-controls="daily" aria-selected="true">
                            <i class="fa fa-calendar-check-o"></i> Daily
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="continue-tab" data-toggle="tab" href="#continue" role="tab" aria-controls="continue" aria-selected="false">
                            <i class="fa fa-calendar"></i> Continue
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="payment-tab" data-toggle="tab" href="#payment" role="tab" aria-controls="payment" aria-selected="false">
                            <i class="fa fa-money"></i> Vendor / Payment
                        </a>
                    </li>
                </ul>

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade active in" id="daily" role="tabpanel" aria-labelledby="daily-tab" style="margin-top: 25px; margin-bottom: 20px;">
                        <button class="btn btn-sm mr-5 sbtn mt-2" onclick="snack_perday(1)">
                            <i class="fa fa-check-circle"></i> Active Snack
                        </button>
                        <button class="btn btn-sm mr-5 sbtn mt-2" onclick="snack_perday(5)" style="background: #e11d48;">
                            <i class="fa fa-times-circle"></i> Inactive Snack
                        </button>
                        <button class="btn btn-sm mr-5 sbtn mt-2" onclick="snack_daily_summary()" style="background: #0284c7;">
                            <i class="fa fa-pie-chart"></i> Daily Snack Summary
                        </button>
                    </div>

                    <div class="tab-pane fade" id="continue" role="tabpanel" aria-labelledby="continue-tab" style="margin-top: 25px; margin-bottom: 20px;">
                        <button class="btn btn-sm mr-5 sbtn mt-2" onclick="snack_jobcard()">
                            <i class="fa fa-id-card-o"></i> Snack Card
                        </button>
                        <button class="btn btn-sm mr-5 sbtn mt-2" onclick="snack_perday(3)">
                            <i class="fa fa-table"></i> Continue Report
                        </button>
                        <button class="btn btn-sm mr-5 sbtn mt-2" onclick="snack_conemp(1)">
                            <i class="fa fa-users"></i> Employee Snack
                        </button>
                        <button class="btn btn-sm mr-5 sbtn mt-2" onclick="snack_conemp(2)" style="background: #d97706;">
                            <i class="fa fa-plus-circle"></i> Guest Snack
                        </button>
                    </div>

                    <div class="tab-pane fade" id="payment" role="tabpanel" aria-labelledby="payment-tab" style="margin-top: 25px; margin-bottom: 20px;">
                        <button class="btn btn-sm mr-5 sbtn mt-2" onclick="snack_vendor_meal_report()">
                            <i class="fa fa-cutlery"></i> Vendor Snack Meal
                        </button>
                        <button class="btn btn-sm mr-5 sbtn mt-2" onclick="snack_vendor_payment_report()" style="background: #059669;">
                            <i class="fa fa-credit-card"></i> Vendor Payment & Due
                        </button>
                        <button class="btn btn-sm mr-5 sbtn mt-2" onclick="snack_extra_analysis()" style="background: #4f46e5;">
                            <i class="fa fa-bar-chart"></i> Snack vs Guest Analysis
                        </button>
                    </div>
                </div>
            </div>

            <div class="box-body" id="entry_form">
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <?php $this->load->view('admin/filtered_data'); ?>
    </div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>skin/hrsale_assets/js/hrm.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>skin/hrsale_assets/hrsale_scripts/snack_report.js"></script>

<script>
    $(document).ready(function() {
        $("#select_all").click(function() {
            $('input:checkbox').not(this).prop('checked', this.checked);
        });

        // Initialize user filter list
        if (typeof get_user === 'function') {
            get_user();
        }
    });
</script>
