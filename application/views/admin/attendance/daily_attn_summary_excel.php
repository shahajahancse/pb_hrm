<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"
    xmlns="http://www.w3.org/TR/REC-html40">

<?php
    $filename = "excel_list.xls";
    header('Content-Type: application/vnd.ms-excel'); //mime type
    header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
    header('Cache-Control: max-age=0'); //no cache
?>
<link rel="stylesheet"href="<?php echo base_url(); ?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>skin/hrsale_assets/css/hrsale/xin_hrsale_custom.css">

<body>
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

        #print_area {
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
    </style>

    <div class="box" id="print_area">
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
</body>



