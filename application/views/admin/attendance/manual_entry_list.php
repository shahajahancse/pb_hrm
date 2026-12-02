<!-- < ?php dd($values);?> -->

<link rel="stylesheet" href="<?php echo base_url();?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>skin/hrsale_assets/css/hrsale/xin_hrsale_custom.css">

<style type="text/css">
	.box-tools {
	    margin-right: -5px !important;
	}

	table thead tr th {
		font-size:12px;
        color: blue;
		padding: 3px !important;
	}

	table tbody tr td {
		font-size: 11px;
		padding: 3px !important;
	}
    th,td{
        text-align: center;
    }

    .btn {
        background-color: #0890dd;
        height: 30px;
        width: 60px;
        font-size: 15px;
        padding-right: 5px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        color: #fff;
        font-family: Arial, sans-serif;
        /* text-transform: uppercase; */
        box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease-in-out;
        margin: 5px;
    }
    .ti1{
        margin-top: 3px;
        margin-bottom: 0px;
        font-size: 15px;
    }

	@media print {
		.box-tools {
	    margin-right: -5px !important;
		}

		table thead tr th {
			font-size: 12px;
			padding: 3px !important;
		}

		table tbody tr td {
			font-size: 14px;
			padding: 3px !important;
		}
	}

</style>


<!-- <div  style="float: right;">
    <button class="btn" onclick="printPageMove()">Print</button>   </div>
    <div>
        <form style="float: right;"  action="<?php echo base_url('admin/Attendance/movment_status_report_excel'); ?>" method="post">
            <input type="hidden" name="first_date" value="<?php echo $first_date; ?>">
            <input type="hidden" name="second_date" value="<?php echo $second_date; ?>">
            <input type="hidden" name="statusC" value="<?php echo $statusC; ?>">
            <button class="btn" type="submit">Excel</button>
        </form>
    </div>
</div> -->

<div style="clear: both;"></div>

<div class="box" id="print-content">
    <div style="text-align: center;">
        <?php  $this->load->view('admin/head_bangla'); ?>
        <h4 class="box-title  ti1">Manual Entry Report</h4>
        <p>Report date: <?php echo $first_date; ?> To <?php echo $second_date; ?> </p>
    </div>

    <div class="container">
        <div class="box-body" >
            <div class="box-datatable ">

                <table class="table table-bordered table-sm table-responsive">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Type</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (!empty($values)): ?>
                        <?php foreach ($values as $row): ?>
                            <!-- Employee Header -->
                            <tr style="background:#d9edf7;">
                                <td colspan="5" class="text-left">
                                    <strong>
                                        <?= $row->first_name . ' ' . $row->last_name ?>
                                    </strong>
                                </td>
                            </tr>

                            <?php
                                $logs = $this->db
                                    ->where('proxi_id', $row->proxi_id)
                                    ->where('date_time >=', $first_date)
                                    ->where('date_time <=', $second_date)
                                    ->where('device_id', 0)
                                    ->order_by('date_time', 'ASC')
                                    ->get('xin_att_machine')
                                    ->result();
                            ?>

                            <?php if (!empty($logs)): ?>
                                <?php foreach ($logs as $k => $log): ?>
                                    <tr>
                                        <td><?= $k + 1 ?></td>
                                        <td>
                                            <?= date('d-m-Y', strtotime($log->date_time)) ?>
                                        </td>
                                        <td>
                                            <?= date('h:i A', strtotime($log->date_time)) ?>
                                        </td>
                                        <td>
                                            <?= ($log->type == 1) ? 'From Apps' : 'Manual Entry' ?>
                                        </td>
                                        <td>
                                            <?= $log->remarks ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">
                                        No log found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                No data found.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<!-- jQuery 3 -->
<script type="text/javascript" src="<?php echo base_url();?>skin/hrsale_assets/vendor/jquery/jquery-3.2.1.min.js"></script>
<script src="<?php echo base_url();?>skin/hrsale_assets/theme_assets/bower_components/jquery/dist/jquery.min.js"></script>

<script src="<?php echo base_url();?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Morris.js charts -->
<script>function printPageMove() {
    var printContents = document.getElementById("print-content").innerHTML;
    var originalContents = document.body.innerHTML;

    // set custom layout, page size, page margin, and page heading
    var printCSS = '<style>@page { size: A4 landscape; margin: 1cm; @top-center { content: "My Custom Page Header"; } } \
                    body { -webkit-print-color-adjust: exact; color-adjust: exact; } \
                    table { border-collapse: collapse; width: 100%; margin: 0 auto; max-width: 100%; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); } \
                    th { background-color: #0177BC; color: white; font-size: 18px; font-weight: bold; text-align: center; padding: .5px} \
                    .im { background: #d5b2b2 !important; color: currentcolor !important; } \
                    td { font-size: 15px; text-align: center; border: 2px solid #ddd; width: 19px; } \
                    tr:hover { background-color: #f5f5f5; } \
                    .tdb { background-color: cadetblue; }</style>';

    document.body.innerHTML = printCSS + '<div id="print-content">' + printContents + '</div>';

    window.print();

    document.body.innerHTML = originalContents;
}
</script>
