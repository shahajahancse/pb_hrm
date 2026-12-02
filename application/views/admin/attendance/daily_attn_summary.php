<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Attendance Summary</title>

    <link rel="stylesheet" href="<?php echo base_url();?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url();?>skin/hrsale_assets/css/hrsale/xin_hrsale_custom.css">

    <style type="text/css">
        .table {
            margin-bottom: 0px !important;
        }
        table tr th {
            font-size: 12px;
            padding: 3px !important;
        }

        table tr td {
            font-size: 12px;
            padding: 3px !important;
        }

        #print_div {
            width: 700px !important;
            margin: 0 auto;
            text-align: center;
        }

        p {
            margin: 5px !important;
        }

        .box-body {
            padding-bottom: 50px !important;
        }

        @media print {
            table tr th {
                font-size: 12px;
                padding: 3px !important;
            }

            table tr td {
                font-size: 14px;
                padding: 3px !important;
            }
        }
    </style>
</head>
<body>

    <div style="margin: 0px 0px 0 0; float: inline-end;">
        <!-- <?php echo form_open('admin/attendance/daily_attn_summary'); ?>
            <input type="hidden" name="process_date" value="<?php echo $date; ?>">
            <input type="hidden" name="type" value="2">
            <input type="hidden" name="sql" value="<?= $sql; ?>">
            <input class="btn btn-primary" type="submit" value="Excel">
        <?php echo form_close(); ?> -->
        <button type="button" class="btn btn-primary" id="print_area" onclick="window.print()" >Print</button>
    </div>

    <div class="box" id="print_div">
        <div style="text-align: center;">
            <?php  $this->load->view('admin/head_bangla'); ?>
            <h4 class="box-title">Daily Attendance Summary of <?php echo $date; ?></h4>
        </div>

        <div class="box-body">
            <?php if (!empty($values['mdata'])) { ?>
            <p>Meeting Report</p>
            <div class="box-datatable table-responsive">
                <table class="table table-striped table-bordered">
                    <tr>
                        <td style="width: 10%;">Sl. No.</td>
                        <td style="width: 30%;">Employee Name</td>
                        <td style="width: 40%;">Reason</td>
                    </tr>
                    <?php $i = 1; foreach($values['mdata'] as $row){ ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $row->first_name.' '.$row->last_name; ?></td>
                        <td><?php echo $row->comment; ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
            <?php } ?>

            <?php if (!empty($values['adata'])) { ?>
            <p>Absent Report</p>
            <div class="box-datatable table-responsive">
                <table class="table table-striped table-bordered">
                    <tr>
                        <td style="width: 10%;">Sl. No.</td>
                        <td style="width: 30%;">Employee Name</td>
                        <td style="width: 40%;">Reason</td>
                    </tr>
                    <?php $i = 1; foreach($values['adata'] as $row){ ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $row->first_name.' '.$row->last_name; ?></td>
                        <td><?php echo $row->comment; ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
            <?php } ?>

            <?php if (!empty($values['ldata'])) { ?>
            <p>Late Report</p>
            <div class="box-datatable table-responsive">
                <table class="table table-striped table-bordered">
                    <tr>
                        <td style="width: 10%;">Sl. No.</td>
                        <td style="width: 30%;">Employee Name</td>
                        <td style="width: 40%;">Minutes</td>
                    </tr>
                    <?php $i = 1; foreach($values['ldata'] as $row){ ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $row->first_name.' '.$row->last_name; ?></td>
                        <td><?php echo $row->late_time; ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
            <?php } ?>

            <?php if (empty($values['mdata']) && empty($values['adata']) && empty($values['ldata'])) { ?>
            <div class="box-datatable table-responsive">
                <table class="table table-striped table-bordered">
                    <tr>
                        <td style="width: 100%; text-align: center;"> No record found </td>
                    </tr>
                </table>
            </div>
            <?php } ?>
        </div>
    </div>

    <!-- jQuery 3 -->
    <script type="text/javascript" src="<?php echo base_url();?>skin/hrsale_assets/vendor/jquery/jquery-3.2.1.min.js">
    </script>

    <script  src="<?php echo base_url();?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/js/bootstrap.min.js">
    </script>
    <!-- Morris.js charts -->
</body>
</html>
