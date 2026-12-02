<?php $system = $this->Xin_model->read_setting_info(1);?>
<!-- Scripts
================================================== -->
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/jquery-2.1.3.min.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/custom.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/jquery.superfish.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/jquery.themepunch.tools.min.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/jquery.themepunch.revolution.min.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/jquery.themepunch.showbizpro.min.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/jquery.flexslider-min.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/chosen.jquery.min.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/jquery.magnific-popup.min.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/waypoints.min.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/jquery.counterup.min.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/jquery.jpanelmenu.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/stacktable.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/slick.min.js"></script>
<script src="<?php echo base_url();?>skin/jobs/hrsale/scripts/headroom.min.js"></script>
<!-- <script type="text/javascript" src="<?php echo base_url();?>skin/hrsale_assets/vendor/Trumbowyg/dist/trumbowyg.min.js"></script> -->
<script type="text/javascript" src="<?php echo base_url();?>skin/jobs/hrsale/scripts/jquery.sceditor.bbcode.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>skin/jobs/hrsale/scripts/jquery.sceditor.js"></script>
<script type="text/javascript">var site_url = '<?php echo site_url(); ?>';</script>
<script type="text/javascript">var base_url = '<?php echo site_url().$this->router->fetch_class(); ?>';</script>
<script type="text/javascript" src="<?php echo base_url();?>skin/hrsale_assets/vendor/toastr/toastr.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>skin/hrsale_assets/theme_assets/bower_components/jquery-ui/jquery-ui.js"></script>
<?php if($this->router->fetch_method()=='manage_jobs' || $this->router->fetch_method()=='manage_applications') { ?>
<!--<script type="text/javascript" src="<?php echo base_url(); ?>skin/jobs/hrsale/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>skin/jobs/hrsale/css/jquery.dataTables.min.css">
<script data-require="bootstrap@*" data-semver="3.1.1" src="<?php echo base_url(); ?>skin/jobs/hrsale/bootstrap.min.js"></script>
<link data-require="bootstrap-css@3.1.1" data-semver="3.1.1" rel="stylesheet" href="<?php echo base_url(); ?>skin/jobs/hrsale/css/bootstrap.min.css" />-->
<?php } ?>
<style type="text/css">
#xin_table th { text-align:left !important; }
.modal { z-index:999999 !important; }
</style>
<script type="text/javascript">
$(document).ready(function(){
	toastr.options.closeButton = <?php echo $system[0]->notification_close_btn;?>;
	toastr.options.progressBar = <?php echo $system[0]->notification_bar;?>;
	toastr.options.timeOut = 3000;
	toastr.options.preventDuplicates = true;
	toastr.options.positionClass = "<?php echo $system[0]->notification_position;?>";
	$('.date').datepicker({
		changeMonth: true,
		changeYear: true,
		dateFormat:'yy-mm-dd',
		yearRange: '1900:' + (new Date().getFullYear() + 15),
		beforeShow: function(input) {
			$(input).datepicker("widget").show();
		}
	});
});
</script>
<script type="text/javascript" src="<?php echo base_url().'skin/hrsale_assets/hrsale_scripts/jobs/'.$path_url.'.js'; ?>"></script>
