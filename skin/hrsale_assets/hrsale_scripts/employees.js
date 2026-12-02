function updateCardSummary(json) {
	if (json && json.summary) {
		$('#active_employees_count').text(json.summary.active);
		$('#inactive_employees_count').text(json.summary.inactive);
		$('#male_employees_pct').text(json.summary.male_percentage + '%');
		$('#female_employees_pct').text(json.summary.female_percentage + '%');
	}
}

$(document).ready(function() {
var xin_table = $('#xin_table').dataTable({
	"bDestroy": true,
	"ajax": {
		url : base_url+"/employees_list/",
		type : 'GET'
	},
	"fnDrawCallback": function(settings){
		$('[data-toggle="tooltip"]').tooltip();
		updateCardSummary(settings.json);
	}
});

$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
$('[data-plugin="select_hrm"]').select2({ width:'100%' });

// Date
$('.date_of_birth').datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat:'yy-mm-dd',
  yearRange: '1940:' + new Date().getFullYear()
});
// Date
$('.date_of_joining').datepicker({
  changeMonth: true,
  changeYear: true,
  dateFormat:'yy-mm-dd',
  yearRange: '1940:' + ':' + new Date().getFullYear()
});

/* Delete data */
$("#delete_record").submit(function(e){
	/*Form Submit*/
	e.preventDefault();
	var obj = $(this), action = obj.attr('name');
	$.ajax({
		type: "POST",
		url: e.target.action,
		data: obj.serialize()+"&is_ajax=2&form="+action,
		cache: false,
		success: function (JSON) {
			if (JSON.error != '') {
				toastr.error(JSON.error);
				$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
			} else {
				$(".delete-emp-modal").modal("toggle");
				xin_table.api().ajax.reload(function(){
					toastr.success(JSON.result);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				}, true);
			}
		}
	});
});

// edit
$('.edit-modal-data').on('show.bs.modal', function (event) {
	var button = $(event.relatedTarget);
	var warning_id = button.data('warning_id');
	var modal = $(this);
$.ajax({
	url : base_url+"/read/",
	type: "GET",
	data: 'jd=1&is_ajax=1&mode=modal&data=warning&warning_id='+warning_id,
	success: function (response) {
		if(response) {
			$("#ajax_modal").html(response);
		}
	}
	});
});
$("#ihr_report").submit(function(e){
	/*Form Submit*/
	e.preventDefault();
	var filter_url = site_url + "employees/employees_list/?ihr=true"
		+ "&department_id=" + ($('#filter_department').val() || 0)
		+ "&designation_id=" + ($('#filter_designation').val() || 0)
		+ "&is_active=" + ($('#filter_is_active').val() || 'all')
		+ "&status=" + ($('#filter_status').val() || 'all')
		+ "&gender=" + ($('#filter_gender').val() || 'all')
		+ "&role_id=" + ($('#filter_role_id').val() || 'all');

	var xin_table2 = $('#xin_table').dataTable({
		"bDestroy": true,
		"ajax": {
			url : filter_url,
			type : 'GET'
		},
		"fnDrawCallback": function(settings){
			$('[data-toggle="tooltip"]').tooltip();
			updateCardSummary(settings.json);
		}
	});
	xin_table2.api().ajax.reload(null, false);
});

/* Auto-filter on select change */
$(document).on('change', '#ihr_report select', function() {
	$("#ihr_report").submit();
});

/* Clickable summary cards handler */
$(document).on('click', '.filter-card', function() {
	var $card = $(this);
	var filterType = $card.data('filter-type');
	var filterVal = $card.data('filter-val');

	if ($card.hasClass('active-card')) {
		$card.removeClass('active-card');
		if (filterType === 'is_active') {
			$('#filter_is_active').val('all').trigger('change');
		} else if (filterType === 'gender') {
			$('#filter_gender').val('all').trigger('change');
		}
	} else {
		$('.filter-card').removeClass('active-card');
		$card.addClass('active-card');

		if (filterType === 'is_active') {
			$('#filter_is_active').val(filterVal).trigger('change');
		} else if (filterType === 'gender') {
			$('#filter_gender').val(filterVal).trigger('change');
		}
	}
});

/* Reset filter handler */
$(document).on('click', '#btn_reset_filter', function(e) {
	e.preventDefault();
	$('.filter-card').removeClass('active-card');
	$('#ihr_report')[0].reset();
	$('#filter_department').val('0').trigger('change.select2');
	$('#filter_designation').val('0').trigger('change.select2');
	$('#filter_is_active').val('all').trigger('change.select2');
	$('#filter_status').val('all').trigger('change.select2');
	$('#filter_gender').val('all').trigger('change.select2');
	$('#filter_role_id').val('all').trigger('change.select2');

	var xin_table_reset = $('#xin_table').dataTable({
		"bDestroy": true,
		"ajax": {
			url : base_url + "/employees_list/",
			type : 'GET'
		},
		"fnDrawCallback": function(settings){
			$('[data-toggle="tooltip"]').tooltip();
			updateCardSummary(settings.json);
		}
	});
	xin_table_reset.api().ajax.reload(null, false);
});
/* Add data */ /*Form Submit*/
$("#xin-form").submit(function(e){
	var fd = new FormData(this);
	var obj = $(this), action = obj.attr('name');
	fd.append("is_ajax", 1);
	fd.append("add_type", 'employee');
	fd.append("form", action);
	e.preventDefault();
	$('.icon-spinner3').show();
	$('.save').prop('disabled', true);
	//$('#hrload-img').show();
	//toastr.info(processing_request);
	$.ajax({
		url: e.target.action,
		type: "POST",
		data:  fd,
		contentType: false,
		cache: false,
		processData:false,
		success: function(JSON)
		{
			if (JSON.error != '') {
				//toastr.clear();
//$('#hrload-img').hide();
				toastr.error(JSON.error);
				$('.icon-spinner3').hide();
				$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				$('.save').prop('disabled', false);
			} else {
				//toastr.success(JSON.result);
				$('.icon-spinner3').hide();
				xin_table.api().ajax.reload(function(){
					//toastr.clear();
//$('#hrload-img').hide();
					toastr.success(JSON.result);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				}, true);
				$('.add-form').removeClass('in');
				$('.select2-selection__rendered').html('--Select--');
				$('#xin-form')[0].reset(); // To reset form fields
				$('.save').prop('disabled', false);
			}
		},
		error: function()
		{
			//toastr.clear();
//$('#hrload-img').hide();
			toastr.error(JSON.error);
			$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
			$('.icon-spinner3').hide();
			$('.save').prop('disabled', false);
		}
   });
 });
});
