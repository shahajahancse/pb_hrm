$(document).ready(function() {
   var xin_table = $('#xin_table').dataTable({
        "bDestroy": true,
		"ajax": {
            url : base_url+"/clients_list/",
            type : 'GET'
        },
    });

	$('[data-plugin="xin_select"]').select2($(this).attr('data-options'));
	$('[data-plugin="xin_select"]').select2({ width:'100%' });


	/* Delete data */
	$("#delete_record").submit(function(e){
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
					$('.delete-modal').modal('toggle');
					xin_table.api().ajax.reload(function(){
						toastr.success(JSON.result);
					}, true);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				}
			}
		});
	});

	// clear injected content when modal is hidden
	$(document).on('hidden.bs.modal', '.add_client_info-modal-data', function () {
		$(this).find('#ajax_modal_add_client_info').html('');
	});

	// edit
	$(document).on('show.bs.modal', '.edit-modal-data', function (event) {
		var button = $(event.relatedTarget);
		var client_id = button.data('client_id');
		var modal = $(this);
		modal.find('#ajax_modal').html('<div class="modal-body"><div class="text-center p-3">Loading...</div></div>');
		$.ajax({
			url : base_url+"/client_read/",
			type: "GET",
			data: 'jd=1&is_ajax=1&mode=modal&data=client&client_id='+client_id,
			success: function (response) {
				if(response) {
					modal.find("#ajax_modal").html(response);
				}
			}
		});
	});

	// clear edit modal on hide
	$(document).on('hidden.bs.modal', '.edit-modal-data', function () {
		$(this).find('#ajax_modal').html('');
	});

	// view
	$('.view-modal-data').on('show.bs.modal', function (event) {
		var button = $(event.relatedTarget);
		var client_id = button.data('client_id');
		var modal = $(this);
		$.ajax({
			url : base_url+"/client_read/",
			type: "GET",
			data: 'jd=1&is_ajax=1&mode=modal&data=view_client&client_id='+client_id,
			success: function (response) {
				if(response) {
					$("#ajax_modal_view").html(response);
				}
			}
		});
	});

	// add client info (custom modal) - delegated binding and loading placeholder
	$(document).on('show.bs.modal', '.add_client_info-modal-data', function (event) {
		var button = $(event.relatedTarget);
		var client_id = button.data('client_id');
		var service_id = button.data("service-id");
		var modal = $(this);
		modal.find('#ajax_modal_add_client_info').html('<div class="modal-body"><div class="text-center p-3">Loading...</div></div>');
		$.ajax({
			url : base_url+"/client_read/",
			type: "GET",
			data: 'jd=1&is_ajax=1&mode=modal&data=add_client_info&client_id='+client_id+'&service_id='+service_id,
			success: function (response) {
				if(response) {
					modal.find("#ajax_modal_add_client_info").html(response);
				}
			}
		});
	});

	// Auto-calculate next_pay_date based on start_date and service_type within a form context
	function calculateNextPayDate(context) {
		var $ctx = context ? $(context) : $(document);
		var startDateInput = $ctx.find('input[name="start_date"]');
		var nextPayDateInput = $ctx.find('input[name="next_pay_date"]');
		var serviceTypeSelect = $ctx.find('select[name="service_type"]');

		if (!startDateInput.length || !nextPayDateInput.length || !serviceTypeSelect.length) {
			return;
		}

		var startDateStr = startDateInput.val();
		var serviceType = serviceTypeSelect.val();

		if (!startDateStr) return;

		try {
			// Parse the start date (format: YYYY-MM-DD)
			var parts = startDateStr.split('-');
			var year = parseInt(parts[0], 10);
			var month = parseInt(parts[1], 10) - 1; // JS months are 0-indexed
			var day = parseInt(parts[2], 10);

			var startDate = new Date(year, month, day);
			var nextDate = new Date(startDate);

			// Calculate next pay date based on service type
			if (serviceType == 1) {
				// Weekly: add 7 days
				nextDate.setDate(nextDate.getDate() + 7);
			} else if (serviceType == 2 || serviceType == 'monthly') {
				// Monthly: add 1 month, handling month-end properly
				nextDate.setMonth(nextDate.getMonth() + 1);
				// If the day is greater than the days in the new month, set to last day
				var lastDay = new Date(nextDate.getFullYear(), nextDate.getMonth() + 1, 0).getDate();
				if (nextDate.getDate() > lastDay) {
					nextDate.setDate(lastDay);
				}
			} else if (serviceType == 3 || serviceType == 'yearly') {
				// Yearly: add 1 year
				nextDate.setFullYear(nextDate.getFullYear() + 1);
			}

			// Format as YYYY-MM-DD
			var nextYear = nextDate.getFullYear();
			var nextMonth = String(nextDate.getMonth() + 1).padStart(2, '0');
			var nextDay = String(nextDate.getDate()).padStart(2, '0');
			var nextDateFormatted = nextYear + '-' + nextMonth + '-' + nextDay;

			// Set the next_pay_date field
			nextPayDateInput.val(nextDateFormatted);
		} catch (e) {
			console.log('Error calculating next pay date:', e);
		}
	}

	// Recalculate when start_date changes within the current form
	$(document).on('change', 'input[name="start_date"]', function() {
		calculateNextPayDate($(this).closest('form'));
	});

	// Recalculate when service_type changes within the current form
	$(document).on('change', 'select[name="service_type"]', function() {
		calculateNextPayDate($(this).closest('form'));
	});

	// handle add_client_service submit (delegated)
	$(document).on('submit', '#add_client_service', function(e){
		// prevent other submit handlers from firing
		e.preventDefault();
		e.stopImmediatePropagation();
		var fd = new FormData(this);
		var obj = $(this), action = obj.attr('name');
		fd.append("is_ajax", 1);
		fd.append("add_type", 'client_service');
		fd.append("form", action);
		$('.save').prop('disabled', true);
		var modal = $(this).closest('.modal');
		$.ajax({
			url: e.target.action,
			type: "POST",
			data: fd,
			contentType: false,
			cache: false,
			processData: false,
			success: function(JSON) {
				if (JSON.error != '') {
					toastr.error(JSON.error);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					$('.save').prop('disabled', false);
				} else {
					xin_table.api().ajax.reload(null, true);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					$('.save').prop('disabled', false);
					toastr.success(JSON.result);
					// close the modal after successful save
					try {
						modal.modal('hide');
					} catch (e) {
						// fallback: remove modal content if hide fails
						$('.add_client_info-modal-data').find('#ajax_modal_add_client_info').html('');
					}
				}
			},
			error: function() {
				toastr.error('Something went wrong.');
				$('.save').prop('disabled', false);
			}
		});
	});

	/* Add data */ /*Form Submit*/
	$("#xin-form").submit(function(e){
		var fd = new FormData(this);
		var obj = $(this), action = obj.attr('name');
		fd.append("is_ajax", 1);
		fd.append("add_type", 'client');
		fd.append("form", action);
		e.preventDefault();
		$('.save').prop('disabled', true);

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
					toastr.error(JSON.error);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					$('.save').prop('disabled', false);
				} else {
					xin_table.api().ajax.reload(function(){
						toastr.success(JSON.result);
					}, true);
					$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
					$('.add-form').removeClass('in');
					$('.select2-selection__rendered').html('--Select--');
					$('#xin-form')[0].reset(); // To reset form fields
					$('.save').prop('disabled', false);
				}
			},
			error: function()
			{
				toastr.error(JSON.error);
				$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
				$('.save').prop('disabled', false);
			}
	   });
	});
});

$( document ).on( "click", ".delete", function() {
	$('input[name=_token]').val($(this).data('record-id'));
	$('#delete_record').attr('action',base_url+'/delete/'+$(this).data('record-id'));
});
