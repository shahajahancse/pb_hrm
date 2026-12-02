<!-- < ?php dd($late_status);?> -->

<link rel="stylesheet" href="<?php echo base_url();?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>skin/hrsale_assets/css/hrsale/xin_hrsale_custom.css">

<style type="text/css">
	.box-tools {
	    margin-right: -5px !important;
	}

	table thead tr th {
		font-size:12px;
		padding: 3px !important;
	}

	table tbody tr td {
		font-size: 12px;
		padding: 3px !important;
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
		body {
			zoom: 80% !important;
		}
	}

</style>

<div class="box" id="print_area">
  	<div style="text-align: center;">
		<?php  $this->load->view('admin/head_bangla'); ?>
  		<h4 class="box-title">Attendance Confirm Report from <?=$first_date?> to <?=$second_date?></h4>
	  	<br>
  	</div>

	<div class="container">
		<div class="box-body">
			<div class="box-datatable table-responsive">
				<table class="table table-striped table-bordered">
					<thead>
						<th>Sl. No.</th>
						<th>Date</th>
						<th>Total</th>
						<th>Present</th>
						<th>Absent</th>
						<th>Leave</th>
						<th>Half Days</th>
						<th>Late</th>
						<th>W/H</th>
						<th>Remarks</th>
					</thead>
					<?php $i=1; foreach($values as $row){ ?>
						<?php
							$data = json_decode($row->attn_data);
							$h = isset($data->holiday) ? $data->holiday : 0;
							$w = isset($data->offday) ? $data->offday : 0;
							$hlf = $data->total_present + $data->total_absent + $data->total_leave + $h + $w;
							$hdata = (int)$data->total_employee - $hlf;
						?>
						<tbody >
							<td><?php echo $i++; ?></td>
							<td><?php echo date('d-m-Y', strtotime($row->attn_date)) ?></td>
							<td><?php echo $data->total_employee; ?></td>
							<td><?php echo $data->total_present; ?></td>
							<td><?php echo $data->total_absent; ?></td>
							<td><?php echo $data->total_leave; ?></td>
							<td><?php echo $hdata; ?></td>
							<td><?php echo $data->total_late; ?></td>
							<td><?= $w; ?> / <?= $h; ?></td>
							<td><?php echo $row->remarks; ?></td>
						</tbody>
					<?php }?>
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
