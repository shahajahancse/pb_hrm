<?php
defined('BASEPATH') OR exit('No direct script access allowed');
if(isset($_GET['jd']) && isset($_GET['role_id']) && $_GET['data']=='role'){
$role_resources_ids = explode(',',$role_resources);

function r_check($val, $role_resources_ids) {
  return in_array((string)$val, $role_resources_ids) ? 'checked' : '';
}
?>
<div class="modal-header">
  <?php echo form_button(array('aria-label' => 'Close', 'data-dismiss' => 'modal', 'type' => 'button', 'class' => 'close', 'content' => '<span aria-hidden="true">×</span>')); ?>
  <h4 class="modal-title" id="edit-modal-data"><?php echo $this->lang->line('xin_role_editrole');?></h4>
</div>
<?php $attributes = array('name' => 'edit_role', 'id' => 'edit_role', 'autocomplete' => 'off','class' => '"m-b-1');?>
<?php $hidden = array('_method' => 'EDIT', 'ext_name' => $role_name, '_token' => $role_id);?>
<?php echo form_open('admin/roles/update/'.$role_id, $attributes, $hidden);?>
  <div class="modal-body">
    <div class="row">
      <div class="col-md-4">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label for="role_name"><?php echo $this->lang->line('xin_role_name');?><i class="hrsale-asterisk">*</i></label>
              <input class="form-control" placeholder="<?php echo $this->lang->line('xin_role_name');?>" name="role_name" type="text" value="<?php echo $role_name;?>">
            </div>
          </div>
        </div>
        <div class="row">
        	<input type="checkbox" name="role_resources[]" value="0" checked style="display:none;"/>
          <div class="col-md-12">
            <div class="form-group">
              <label for="role_access"><?php echo $this->lang->line('xin_role_access');?><i class="hrsale-asterisk">*</i></label>
              <select class="form-control custom-select" id="role_access_modal" name="role_access" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_role_access');?>">
                <option value="">&nbsp;</option>
                <option value="1" <?php if($role_access==1):?> selected="selected" <?php endif;?>><?php echo $this->lang->line('xin_role_all_menu');?></option>
                <option value="2" <?php if($role_access==2):?> selected="selected" <?php endif;?>><?php echo $this->lang->line('xin_role_cmenu');?></option>
              </select>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <p><strong><?php echo $this->lang->line('xin_role_note_title');?></strong></p>
            <p><?php echo $this->lang->line('xin_role_note1');?></p>
            <p><?php echo $this->lang->line('xin_role_note2');?></p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <label for="resources"><?php echo $this->lang->line('xin_role_resource');?></label>
              <div id="all_resources">
                <div class="demo-section k-content">
                  <div>
                    <div id="treeview_m1"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group">
              <div id="all_resources">
                <div class="demo-section k-content">
                  <div>
                    <div id="treeview_m2"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="modal-footer">
    <?php echo form_button(array('data-dismiss' => 'modal', 'type' => 'button', 'class' => 'btn btn-secondary', 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_close'))); ?> <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_update'))); ?>
  </div>
<?php echo form_close(); ?>
<script type="text/javascript">
 $(document).ready(function(){

		$('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
		$('[data-plugin="select_hrm"]').select2({ width:'100%' });
		 $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
		  checkboxClass: 'icheckbox_minimal-blue',
		  radioClass   : 'iradio_minimal-blue'
		});

		/* Edit data */
		$("#edit_role").submit(function(e){
		e.preventDefault();
			var obj = $(this), action = obj.attr('name');
			$('.save').prop('disabled', true);

			$.ajax({
				type: "POST",
				url: e.target.action,
				data: obj.serialize()+"&is_ajax=1&edit_type=role&form="+action,
				cache: false,
				success: function (JSON) {
					if (JSON.error != '') {
						toastr.error(JSON.error);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.save').prop('disabled', false);
					} else {
						// On page load: datatable
						var xin_table = $('#xin_table').dataTable({
							"bDestroy": true,
							"ajax": {
								url : "<?php echo site_url("admin/roles/role_list") ?>",
								type : 'GET'
							},
							dom: 'lBfrtip',
							"buttons": ['csv', 'excel', 'pdf', 'print'], // colvis > if needed
							"fnDrawCallback": function(settings){
							$('[data-toggle="tooltip"]').tooltip();
							}
						});
						xin_table.api().ajax.reload(function(){
							toastr.success(JSON.result);
						}, true);
						$('input[name="csrf_hrsale"]').val(JSON.csrf_hash);
						$('.edit-modal-data').modal('toggle');
						$('.save').prop('disabled', false);
					}
				}
			});
		});
	});
  </script>
  <script>

jQuery("#treeview_m1").kendoTreeView({
	checkboxes: {
		checkChildren: true,
		template: "<label><input type='checkbox' #= item.check# class='#= item.class #' name='role_resources[]' value='#= item.value #'> #= item.text #</label>"
	},
	check: onCheck,
	dataSource: [
		// 1. HR Department
		{ id: "", class: "role-checkbox-modal", text: "HR Department", add_info: "", check: "<?php echo r_check('12', $role_resources_ids); ?>", value: "12", items: [
			{ id: "", class: "role-checkbox-modal", text: "Attendance", add_info: "", check: "<?php echo r_check('27', $role_resources_ids); ?>", value: "27", items: [
				{ id: "", class: "role-checkbox-modal", text: "File Upload", add_info: "", check: "<?php echo r_check('1001', $role_resources_ids); ?>", value: "1001"},
				{ id: "", class: "role-checkbox-modal", text: "Process", add_info: "", check: "<?php echo r_check('1002', $role_resources_ids); ?>", value: "1002"}
				/* ,{ id: "", class: "role-checkbox-modal", text: "Early Out Requests", add_info: "", check: "<?php echo r_check('389', $role_resources_ids); ?>", value: "389"} */
			]},
			/*
			{ id: "", class: "role-checkbox-modal", text: "Lunch", add_info: "", check: "<?php echo r_check('1050', $role_resources_ids); ?>", value: "1050", items: [
				{ id: "", class: "role-checkbox-modal", text: "Today lunch", add_info: "", check: "<?php echo r_check('1052', $role_resources_ids); ?>", value: "1052"},
				{ id: "", class: "role-checkbox-modal", text: "Lunch List", add_info: "", check: "<?php echo r_check('1051', $role_resources_ids); ?>", value: "1051"},
				{ id: "", class: "role-checkbox-modal", text: "Vendor lunch", add_info: "", check: "<?php echo r_check('1060', $role_resources_ids); ?>", value: "1060"},
				{ id: "", class: "role-checkbox-modal", text: "Employee Pay", add_info: "", check: "<?php echo r_check('1053', $role_resources_ids); ?>", value: "1053"},
				{ id: "", class: "role-checkbox-modal", text: "Vendor Pay", add_info: "", check: "<?php echo r_check('1054', $role_resources_ids); ?>", value: "1054"},
				{ id: "", class: "role-checkbox-modal", text: "Reports", add_info: "", check: "<?php echo r_check('1055', $role_resources_ids); ?>", value: "1055"},
				{ id: "", class: "role-checkbox-modal", text: "Applied Bill", add_info: "", check: "<?php echo r_check('1053', $role_resources_ids); ?>", value: "1053"},
				{ id: "", class: "role-checkbox-modal", text: "Collection", add_info: "", check: "<?php echo r_check('1059', $role_resources_ids); ?>", value: "1059"},
				{ id: "", class: "role-checkbox-modal", text: "Lunch Active", add_info: "", check: "<?php echo r_check('1059', $role_resources_ids); ?>", value: "1059"},
				{ id: "", class: "role-checkbox-modal", text: "Vendor List", add_info: "", check: "<?php echo r_check('1056', $role_resources_ids); ?>", value: "1056"},
				{ id: "", class: "role-checkbox-modal", text: "Lunch Package", add_info: "", check: "<?php echo r_check('1057', $role_resources_ids); ?>", value: "1057"},
				{ id: "", class: "role-checkbox-modal", text: "Lunch Menu", add_info: "", check: "<?php echo r_check('1058', $role_resources_ids); ?>", value: "1058"}
			]},
			{ id: "", class: "role-checkbox-modal", text: "Snack", add_info: "", check: "<?php echo r_check('12101', $role_resources_ids); ?>", value: "12101", items: [
				{ id: "", class: "role-checkbox-modal", text: "Today Snack", add_info: "", check: "<?php echo r_check('12102', $role_resources_ids); ?>", value: "12102"},
				{ id: "", class: "role-checkbox-modal", text: "Snack List", add_info: "", check: "<?php echo r_check('12103', $role_resources_ids); ?>", value: "12103"},
				{ id: "", class: "role-checkbox-modal", text: "Vendor Snack", add_info: "", check: "<?php echo r_check('12104', $role_resources_ids); ?>", value: "12104"},
				{ id: "", class: "role-checkbox-modal", text: "Vendor Snack Pay", add_info: "", check: "<?php echo r_check('12105', $role_resources_ids); ?>", value: "12105"},
				{ id: "", class: "role-checkbox-modal", text: "Reports", add_info: "", check: "<?php echo r_check('12106', $role_resources_ids); ?>", value: "12106"},
				{ id: "", class: "role-checkbox-modal", text: "Snack Package", add_info: "", check: "<?php echo r_check('12107', $role_resources_ids); ?>", value: "12107"}
			]},
			*/
			{ id: "", class: "role-checkbox-modal", text: "Leave", add_info: "", check: "<?php echo r_check('46', $role_resources_ids); ?>", value: "46", items: [
				{ id: "", class: "role-checkbox-modal", text: "Leave Entry", add_info: "", check: "<?php echo r_check('46', $role_resources_ids); ?>", value: "46"},
				{ id: "", class: "role-checkbox-modal", text: "Leave", add_info: "", check: "<?php echo r_check('124', $role_resources_ids); ?>", value: "124"}
			]},
			{ id: "", class: "role-checkbox-modal", text: "Payroll", add_info: "", check: "<?php echo r_check('32', $role_resources_ids); ?>", value: "32", items: [
				{ id: "", class: "role-checkbox-modal", text: "Process Salary", add_info: "", check: "<?php echo r_check('1021', $role_resources_ids); ?>", value: "1021"}
				/* ,{ id: "", class: "role-checkbox-modal", text: "Advance / Deduct", add_info: "", check: "<?php echo r_check('127', $role_resources_ids); ?>", value: "127"},
				{ id: "", class: "role-checkbox-modal", text: "Allowance", add_info: "", check: "<?php echo r_check('127', $role_resources_ids); ?>", value: "127"},
				{ id: "", class: "role-checkbox-modal", text: "Festival Bonus", add_info: "", check: "<?php echo r_check('128', $role_resources_ids); ?>", value: "128"} */
			]},
			/*
			{ id: "", class: "role-checkbox-modal", text: "Movement", add_info: "", check: "<?php echo r_check('123', $role_resources_ids); ?>", value: "123", items: [
				{ id: "", class: "role-checkbox-modal", text: "TA Reports", add_info: "", check: "<?php echo r_check('123', $role_resources_ids); ?>", value: "123"},
				{ id: "", class: "role-checkbox-modal", text: "TA List", add_info: "", check: "<?php echo r_check('123', $role_resources_ids); ?>", value: "123"},
				{ id: "", class: "role-checkbox-modal", text: "TA Summary", add_info: "", check: "<?php echo r_check('123', $role_resources_ids); ?>", value: "123"},
				{ id: "", class: "role-checkbox-modal", text: "List", add_info: "", check: "<?php echo r_check('123', $role_resources_ids); ?>", value: "123"}
			]},
			{ id: "", class: "role-checkbox-modal", text: "Bill Requisition", add_info: "", check: "<?php echo r_check('1001', $role_resources_ids); ?>", value: "1001"},
			{ id: "", class: "role-checkbox-modal", text: "Meeting Room", add_info: "", check: "<?php echo r_check('99', $role_resources_ids); ?>", value: "99"},
			*/
			{ id: "", class: "role-checkbox-modal", text: "Employees", add_info: "", check: "<?php echo r_check('13', $role_resources_ids); ?>", value: "13", items: [
				{ id: "", class: "role-checkbox-modal", text: "Enable Employees", add_info: "", check: "<?php echo r_check('13', $role_resources_ids); ?>", value: "13"},
				{ id: "", class: "role-checkbox-modal", text: "Add Employee", add_info: "", check: "<?php echo r_check('201', $role_resources_ids); ?>", value: "201"},
				{ id: "", class: "role-checkbox-modal", text: "Edit Employee", add_info: "", check: "<?php echo r_check('202', $role_resources_ids); ?>", value: "202"},
				{ id: "", class: "role-checkbox-modal", text: "Delete Employee", add_info: "", check: "<?php echo r_check('203', $role_resources_ids); ?>", value: "203"}
			]},
			{ id: "", class: "role-checkbox-modal", text: "Settings", add_info: "", check: "<?php echo r_check('60', $role_resources_ids); ?>", value: "60", items: [
				{ id: "", class: "role-checkbox-modal", text: "Holiday", add_info: "", check: "<?php echo r_check('8', $role_resources_ids); ?>", value: "8"},
				{ id: "", class: "role-checkbox-modal", text: "Weekend", add_info: "", check: "<?php echo r_check('8', $role_resources_ids); ?>", value: "8"},
				/* { id: "", class: "role-checkbox-modal", text: "Long Day", add_info: "", check: "<?php echo r_check('8', $role_resources_ids); ?>", value: "8"}, */
				{ id: "", class: "role-checkbox-modal", text: "Schedule", add_info: "", check: "<?php echo r_check('8', $role_resources_ids); ?>", value: "8"},
				{ id: "", class: "role-checkbox-modal", text: "Shift", add_info: "", check: "<?php echo r_check('8', $role_resources_ids); ?>", value: "8"},
				{ id: "", class: "role-checkbox-modal", text: "Leave Type", add_info: "", check: "<?php echo r_check('61', $role_resources_ids); ?>", value: "61"},
				{ id: "", class: "role-checkbox-modal", text: "Team Lead", add_info: "", check: "<?php echo r_check('400', $role_resources_ids); ?>", value: "400"},
				{ id: "", class: "role-checkbox-modal", text: "Type of Pay", add_info: "", check: "<?php echo r_check('1021', $role_resources_ids); ?>", value: "1021"},
				{ id: "", class: "role-checkbox-modal", text: "Department", add_info: "", check: "<?php echo r_check('3', $role_resources_ids); ?>", value: "3"},
				{ id: "", class: "role-checkbox-modal", text: "Designation", add_info: "", check: "<?php echo r_check('4', $role_resources_ids); ?>", value: "4"}
			]}
		]},

		/*
		// 2. Accounts
		{ id: "", class: "role-checkbox-modal", text: "Accounts", add_info: "", check: "<?php echo r_check('2000', $role_resources_ids); ?>", value: "2000", items: [
			{ id: "", class: "role-checkbox-modal", text: "Petty Cash", add_info: "", check: "<?php echo r_check('2004', $role_resources_ids); ?>", value: "2004"},
			{ id: "", class: "role-checkbox-modal", text: "Bill Requisition", add_info: "", check: "<?php echo r_check('2001', $role_resources_ids); ?>", value: "2001"},
			{ id: "", class: "role-checkbox-modal", text: "Bill Collection", add_info: "", check: "<?php echo r_check('2001', $role_resources_ids); ?>", value: "2001"},
			{ id: "", class: "role-checkbox-modal", text: "Reports", add_info: "", check: "<?php echo r_check('2005', $role_resources_ids); ?>", value: "2005"},
			{ id: "", class: "role-checkbox-modal", text: "Settings", add_info: "", check: "<?php echo r_check('2003', $role_resources_ids); ?>", value: "2003", items: [
				{ id: "", class: "role-checkbox-modal", text: "Head", add_info: "", check: "<?php echo r_check('2003', $role_resources_ids); ?>", value: "2003"},
				{ id: "", class: "role-checkbox-modal", text: "Client", add_info: "", check: "<?php echo r_check('119', $role_resources_ids); ?>", value: "119"},
				{ id: "", class: "role-checkbox-modal", text: "Project", add_info: "", check: "<?php echo r_check('44', $role_resources_ids); ?>", value: "44"}
			]},
			{ id: "", class: "role-checkbox-modal", text: "Expense", add_info: "", check: "<?php echo r_check('2002', $role_resources_ids); ?>", value: "2002"}
		]},

		// 3. Store & Inventory
		{ id: "", class: "role-checkbox-modal", text: "Store & Inventory", add_info: "", check: "<?php echo r_check('1030', $role_resources_ids); ?>", value: "1030", items: [
			{ id: "", class: "role-checkbox-modal", text: "Store Requisition", add_info: "", check: "<?php echo r_check('1070', $role_resources_ids); ?>", value: "1070", items: [
				{ id: "", class: "role-checkbox-modal", text: "Create", add_info: "", check: "<?php echo r_check('1071', $role_resources_ids); ?>", value: "1071"},
				{ id: "", class: "role-checkbox-modal", text: "Requisition List", add_info: "", check: "<?php echo r_check('1072', $role_resources_ids); ?>", value: "1072"},
				{ id: "", class: "role-checkbox-modal", text: "Pending List", add_info: "", check: "<?php echo r_check('1033', $role_resources_ids); ?>", value: "1033"},
				{ id: "", class: "role-checkbox-modal", text: "Approved List", add_info: "", check: "<?php echo r_check('1074', $role_resources_ids); ?>", value: "1074"},
				{ id: "", class: "role-checkbox-modal", text: "Delivered List", add_info: "", check: "<?php echo r_check('1075', $role_resources_ids); ?>", value: "1075"},
				{ id: "", class: "role-checkbox-modal", text: "Rejected List", add_info: "", check: "<?php echo r_check('1076', $role_resources_ids); ?>", value: "1076"}
			]},
			{ id: "", class: "role-checkbox-modal", text: "Store Purchase", add_info: "", check: "<?php echo r_check('1080', $role_resources_ids); ?>", value: "1080", items: [
				{ id: "", class: "role-checkbox-modal", text: "Purchase List", add_info: "", check: "<?php echo r_check('1081', $role_resources_ids); ?>", value: "1081"},
				{ id: "", class: "role-checkbox-modal", text: "Pending List", add_info: "", check: "<?php echo r_check('1082', $role_resources_ids); ?>", value: "1082"},
				{ id: "", class: "role-checkbox-modal", text: "Approved List", add_info: "", check: "<?php echo r_check('1083', $role_resources_ids); ?>", value: "1083"},
				{ id: "", class: "role-checkbox-modal", text: "Order Received", add_info: "", check: "<?php echo r_check('1084', $role_resources_ids); ?>", value: "1084"},
				{ id: "", class: "role-checkbox-modal", text: "Rejected List", add_info: "", check: "<?php echo r_check('1085', $role_resources_ids); ?>", value: "1085"}
			]},
			{ id: "", class: "role-checkbox-modal", text: "Store Product List", add_info: "", check: "<?php echo r_check('1042', $role_resources_ids); ?>", value: "1042"},
			{ id: "", class: "role-checkbox-modal", text: "Low Store Product", add_info: "", check: "<?php echo r_check('1047', $role_resources_ids); ?>", value: "1047"},
			{ id: "", class: "role-checkbox-modal", text: "Store Reports", add_info: "", check: "<?php echo r_check('1033', $role_resources_ids); ?>", value: "1033"},
			{ id: "", class: "role-checkbox-modal", text: "Store Settings", add_info: "", check: "<?php echo r_check('1041', $role_resources_ids); ?>", value: "1041", items: [
				{ id: "", class: "role-checkbox-modal", text: "Requisition Package", add_info: "", check: "<?php echo r_check('1041', $role_resources_ids); ?>", value: "1041"},
				{ id: "", class: "role-checkbox-modal", text: "Supplier", add_info: "", check: "<?php echo r_check('1046', $role_resources_ids); ?>", value: "1046"},
				{ id: "", class: "role-checkbox-modal", text: "Units", add_info: "", check: "<?php echo r_check('1043', $role_resources_ids); ?>", value: "1043"},
				{ id: "", class: "role-checkbox-modal", text: "Category", add_info: "", check: "<?php echo r_check('1044', $role_resources_ids); ?>", value: "1044"},
				{ id: "", class: "role-checkbox-modal", text: "Sub Category", add_info: "", check: "<?php echo r_check('1045', $role_resources_ids); ?>", value: "1045"}
			]},
			{ id: "", class: "role-checkbox-modal", text: "Inventory", add_info: "", check: "<?php echo r_check('1100', $role_resources_ids); ?>", value: "1100", items: [
				{ id: "", class: "role-checkbox-modal", text: "Device Movements", add_info: "", check: "<?php echo r_check('1048', $role_resources_ids); ?>", value: "1048"},
				{ id: "", class: "role-checkbox-modal", text: "Emp Using Device", add_info: "", check: "<?php echo r_check('1102', $role_resources_ids); ?>", value: "1102"},
				{ id: "", class: "role-checkbox-modal", text: "Room Device Assign", add_info: "", check: "<?php echo r_check('1102', $role_resources_ids); ?>", value: "1102"},
				{ id: "", class: "role-checkbox-modal", text: "Item List", add_info: "", check: "<?php echo r_check('1101', $role_resources_ids); ?>", value: "1101"},
				{ id: "", class: "role-checkbox-modal", text: "Item Add", add_info: "", check: "<?php echo r_check('1102', $role_resources_ids); ?>", value: "1102"},
				{ id: "", class: "role-checkbox-modal", text: "Reports", add_info: "", check: "<?php echo r_check('1103', $role_resources_ids); ?>", value: "1103"},
				{ id: "", class: "role-checkbox-modal", text: "Room / Lab List", add_info: "", check: "<?php echo r_check('1102', $role_resources_ids); ?>", value: "1102"},
				{ id: "", class: "role-checkbox-modal", text: "Category", add_info: "", check: "<?php echo r_check('1111', $role_resources_ids); ?>", value: "1111"},
				{ id: "", class: "role-checkbox-modal", text: "Device Model", add_info: "", check: "<?php echo r_check('1112', $role_resources_ids); ?>", value: "1112"},
				{ id: "", class: "role-checkbox-modal", text: "Add Phone Number", add_info: "", check: "<?php echo r_check('1113', $role_resources_ids); ?>", value: "1113"},
				{ id: "", class: "role-checkbox-modal", text: "Add Desk", add_info: "", check: "<?php echo r_check('1114', $role_resources_ids); ?>", value: "1114"}
			]}
		]}
	]
});

jQuery("#treeview_m2").kendoTreeView({
	checkboxes: {
		checkChildren: true,
		template: "<label><input type='checkbox' #= item.check# class='#= item.class #' name='role_resources[]' value='#= item.value #'> #= item.text #</label>"
	},
	check: onCheck,
	dataSource: [
		// 4. Doc Submission
		{ id: "", class: "role-checkbox-modal", text: "Doc Submission", add_info: "", check: "<?php echo r_check('11001', $role_resources_ids); ?>", value: "11001", items: [
			{ id: "", class: "role-checkbox-modal", text: "Dashboard", add_info: "", check: "<?php echo r_check('11002', $role_resources_ids); ?>", value: "11002"},
			{ id: "", class: "role-checkbox-modal", text: "Doc Type Reports", add_info: "", check: "<?php echo r_check('11008', $role_resources_ids); ?>", value: "11008"},
			{ id: "", class: "role-checkbox-modal", text: "Proposal Tracking", add_info: "", check: "<?php echo r_check('11003', $role_resources_ids); ?>", value: "11003"},
			{ id: "", class: "role-checkbox-modal", text: "Resource Allocation", add_info: "", check: "<?php echo r_check('11004', $role_resources_ids); ?>", value: "11004"},
			{ id: "", class: "role-checkbox-modal", text: "Work Progress", add_info: "", check: "<?php echo r_check('11005', $role_resources_ids); ?>", value: "11005"},
			{ id: "", class: "role-checkbox-modal", text: "Work Logs", add_info: "", check: "<?php echo r_check('11006', $role_resources_ids); ?>", value: "11006"},
			{ id: "", class: "role-checkbox-modal", text: "Doc & Notice", add_info: "", check: "<?php echo r_check('11007', $role_resources_ids); ?>", value: "11007"},
			{ id: "", class: "role-checkbox-modal", text: "Reports", add_info: "", check: "<?php echo r_check('11008', $role_resources_ids); ?>", value: "11008"}
		]},

		// 5. Admin Reports
		{ id: "", class: "role-checkbox-modal", text: "Admin Reports", add_info: "", check: "<?php echo r_check('117', $role_resources_ids); ?>", value: "110", items: [
			{ id: "", class: "role-checkbox-modal", text: "Admin Reports", add_info: "", check: "<?php echo r_check('117', $role_resources_ids); ?>", value: "117"}
		]},
		*/

		// 6. System
		{ id: "", class: "role-checkbox-modal", text: "System", add_info: "", check: "<?php echo r_check('57', $role_resources_ids); ?>", value: "57", items: [
			/* { id: "", class: "role-checkbox-modal", text: "Move Location", add_info: "", check: "<?php echo r_check('30', $role_resources_ids); ?>", value: "30"}, */
			{ id: "", class: "role-checkbox-modal", text: "Roles & Permissions", add_info: "", check: "<?php echo r_check('60', $role_resources_ids); ?>", value: "60"},
			/* { id: "", class: "role-checkbox-modal", text: "Multi Language", add_info: "", check: "<?php echo r_check('89', $role_resources_ids); ?>", value: "89"}, */
			{ id: "", class: "role-checkbox-modal", text: "Settings", add_info: "", check: "<?php echo r_check('60', $role_resources_ids); ?>", value: "60"}
			/* ,{ id: "", class: "role-checkbox-modal", text: "Setup Modules", add_info: "", check: "<?php echo r_check('93', $role_resources_ids); ?>", value: "93"},
			{ id: "", class: "role-checkbox-modal", text: "Theme Settings", add_info: "", check: "<?php echo r_check('94', $role_resources_ids); ?>", value: "94"},
			{ id: "", class: "role-checkbox-modal", text: "Payment Gateway", add_info: "", check: "<?php echo r_check('118', $role_resources_ids); ?>", value: "118"},
			{ id: "", class: "role-checkbox-modal", text: "Constants", add_info: "", check: "<?php echo r_check('61', $role_resources_ids); ?>", value: "61"},
			{ id: "", class: "role-checkbox-modal", text: "Database Backup", add_info: "", check: "<?php echo r_check('62', $role_resources_ids); ?>", value: "62"},
			{ id: "", class: "role-checkbox-modal", text: "Email Templates", add_info: "", check: "<?php echo r_check('63', $role_resources_ids); ?>", value: "63"} */
		]}
	]
});

function onCheck() {
var checkedNodes = [],
		treeView = jQuery("#treeview2").data("kendoTreeView"),
		message;
		jQuery("#result").html(message);
}
</script>
<?php } ?>
