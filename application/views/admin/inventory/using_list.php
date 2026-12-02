<?php
$session = $this->session->userdata('username');
$get_animate = $this->Xin_model->get_content_animate();
?>

<style>
  .using {
      display: inline-flex;
      padding: 4.5px 14.3px 5.5px 9px;
      align-items: center;
      gap: 9px;
      border-radius: 50px;
      border: 1px solid #CCC;
      background: #FFF;
  }

  .return {
      display: inline-flex;
      padding: 4.5px 14.3px 5.5px 9px;
      align-items: center;
      gap: 9px;
      border-radius: 50px;
      border: 1px solid #CCC;
      background: #FFF;
  }
</style>

<link rel="stylesheet" href="<?= base_url('skin/hrsale_assets/css/lunch_emp_bill.css') ?>">

<!-- Using Devices List Table -->
<div class="row <?= $get_animate; ?>" style="margin-top: 15px;">
    <div class="col-md-12">
        <div class="card" style="border-radius: 0px;">
            <div class="card-body">
                <table class="datatables-demo table table-striped table-bordered" id="using_devices_table" style="width: 100%;background: white;">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">No.</th>
                            <?php if(isset($session['role_id']) && $session['role_id'] != 3){ ?>
                                <th class="text-center">Employee Name</th>
                            <?php } ?>
                            <th class="text-center">Equipment Name</th>
                            <th class="text-center">MHL Code</th>
                            <th class="text-center">Provide Date</th>
                            <th class="text-center">Using Days</th>
                            <th class="text-center">Provide By</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($equipments)){ foreach ($equipments as $key => $rows){ ?>
                            <tr>  
                                <td class="text-center"><?php echo ($key+1)."."; ?></td>
                                <?php if(isset($session['role_id']) && $session['role_id'] != 3){ ?>
                                    <td class="text-center"><?php echo !empty($rows->emp_first_name) ? trim($rows->emp_first_name . ' ' . $rows->emp_last_name) : 'N/A'; ?></td>
                                <?php } ?>
                                <td class="text-center"><?php echo !empty($rows->cat_name) ? $rows->cat_name . (!empty($rows->model_name) ? ' ('.$rows->model_name.')' : '') : 'N/A'; ?></td>
                                <td class="text-center"><?php echo "MHL-" . (!empty($rows->cat_short_name) ? $rows->cat_short_name : 'ITEM') . "-" . $rows->device_name_id; ?></td>
                                <td class="text-center"><?php echo !empty($rows->provide_date) ? date('d M Y', strtotime($rows->provide_date)) : date('d M Y'); ?></td>
                                <?php
                                    $startDate = !empty($rows->provide_date) ? date('Y-m-d', strtotime($rows->provide_date)) : date('Y-m-d'); 
                                    $endDate = date('Y-m-d'); 
                                    $start = new DateTime($startDate);
                                    $end = new DateTime($endDate);
                                    $interval = $start->diff($end);
                                    $differenceInDays = $interval->days;
                                ?>
                                <td class="text-center"><?php echo $differenceInDays . ' Days'; ?></td>
                                <td class="text-center"><?php echo !empty($rows->provider_first_name) ? trim($rows->provider_first_name . ' ' . $rows->provider_last_name) : 'Admin'; ?></td>
                                <td class="text-center">
                                    <?php echo ($rows->device_status == 1 || $rows->device_status == 0 ? "<span class='using'><i class='fa fa-dot-circle-o' style='color:green'></i> Using</span>" : "<span class='return'><i class='fa fa-dot-circle-o' style='color:#FF715B'></i> Return</span>" ); ?>
                                </td>
                            </tr>
                        <?php }} ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#using_devices_table').DataTable();
    });
</script>
