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

  .custom-divider {
      height: 2px;
      background-color: #ccc;
      margin: 5px 0;
  }

  .dropdown-menu a.dropdown-item {
      color: #333;
      text-decoration: none;
      padding: 10px 20px;
  }
</style>

<link rel="stylesheet" href="<?= base_url('skin/hrsale_assets/css/lunch_emp_bill.css') ?>">

<!-- Short Dashboard for Requisition -->
<div class="row">
    <div class="divrow col-md-12" style="margin-bottom: 27px;margin-top: -15px!important;">
        <div class="divstats-info col-md-3" style="background-color: #F1CFEE;">
            <div class="h5">Total Requisition</div>
            <div class="h5"><?= isset($total_requisitions) ? $total_requisitions : 0 ?></div>
        </div>
        <div class="divstats-info col-md-3" style="background-color: #D2F9EE;">
            <div class="h5">Pending Requisitions</div>
            <div class="h5"><?= isset($pending_items) ? $pending_items : 0 ?></div>
        </div>
        <div class="divstats-info col-md-3" style="background-color: #d1ecf1;">
            <div class="h5">Approved Requisitions</div>
            <div class="h5"><?= isset($approved_items) ? $approved_items : 0 ?></div>
        </div>
        <div class="divstats-info col-md-3" style="background-color: #E5E5E5;">
            <div class="h5">Delivered / Handover</div>
            <div class="h5"><?= isset($delivered_items) ? $delivered_items : 0 ?></div>
        </div>
    </div>
</div>

<div class="row <?php echo $get_animate;?>">
  <div class="col-md-12">
    <span class="t2">If you need stationery items (Pen, Paper, Diary, etc.) or devices to work, feel free to fill out the requisition form.</span>
  </div>

  <div class="col-md-12" style="display:flex;margin-top:20px;margin-bottom:15px;">
    <div class="col-md-5" style="padding-left: 0px;margin-left: 0px;">
      <a href="<?= site_url('admin/inventory/create') ?>" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Create Requisition</a>
    </div>
    <div class="col-md-7 <?php echo $get_animate;?>">
      <?php if($this->session->flashdata('success')):?>
        <div class="alert alert-success" id="flash_message" style="text-align: center;padding: 6px;">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          <?php echo $this->session->flashdata('success');?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Requisition Information Table -->
<div class="row">
  <div id="list_data" style="width: 100%;"></div>
</div>

<script>
  $(document).ready(function(){
    $("#list_data").load("<?php echo base_url("admin/inventory/requisition_list")?>");
  });
</script>
