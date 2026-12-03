<script type="text/javascript">
//$(document).ready(function(){
	jQuery("#treeview_r1").kendoTreeView({
	checkboxes: {
	checkChildren: true,
	template: "<label><input type='checkbox' #= item.check# class='#= item.class #' name='role_resources[]' value='#= item.value #'> #= item.text #</label>"
	},
	check: onCheck,
	dataSource: [
	
	// 1. HR Department
	{ id: "", class: "role-checkbox", text: "HR Department", add_info: "", value: "12", items: [
		{ id: "", class: "role-checkbox", text: "Attendance", add_info: "", value: "27", items: [
			{ id: "", class: "role-checkbox", text: "File Upload", add_info: "", value: "1001"},
			{ id: "", class: "role-checkbox", text: "Process", add_info: "", value: "1002"}
			/* ,{ id: "", class: "role-checkbox", text: "Early Out Requests", add_info: "", value: "389"} */
		]},
		/*
		{ id: "", class: "role-checkbox", text: "Lunch", add_info: "", value: "1050", items: [
			{ id: "", class: "role-checkbox", text: "Today lunch", add_info: "", value: "1052"},
			{ id: "", class: "role-checkbox", text: "Lunch List", add_info: "", value: "1051"},
			{ id: "", class: "role-checkbox", text: "Vendor lunch", add_info: "", value: "1060"},
			{ id: "", class: "role-checkbox", text: "Employee Pay", add_info: "", value: "1053"},
			{ id: "", class: "role-checkbox", text: "Vendor Pay", add_info: "", value: "1054"},
			{ id: "", class: "role-checkbox", text: "Reports", add_info: "", value: "1055"},
			{ id: "", class: "role-checkbox", text: "Applied Bill", add_info: "", value: "1053"},
			{ id: "", class: "role-checkbox", text: "Collection", add_info: "", value: "1059"},
			{ id: "", class: "role-checkbox", text: "Lunch Active", add_info: "", value: "1059"},
			{ id: "", class: "role-checkbox", text: "Vendor List", add_info: "", value: "1056"},
			{ id: "", class: "role-checkbox", text: "Lunch Package", add_info: "", value: "1057"},
			{ id: "", class: "role-checkbox", text: "Lunch Menu", add_info: "", value: "1058"}
		]},
		{ id: "", class: "role-checkbox", text: "Snack", add_info: "", value: "12101", items: [
			{ id: "", class: "role-checkbox", text: "Today Snack", add_info: "", value: "12102"},
			{ id: "", class: "role-checkbox", text: "Snack List", add_info: "", value: "12103"},
			{ id: "", class: "role-checkbox", text: "Vendor Snack", add_info: "", value: "12104"},
			{ id: "", class: "role-checkbox", text: "Vendor Snack Pay", add_info: "", value: "12105"},
			{ id: "", class: "role-checkbox", text: "Reports", add_info: "", value: "12106"},
			{ id: "", class: "role-checkbox", text: "Snack Package", add_info: "", value: "12107"}
		]},
		*/
		{ id: "", class: "role-checkbox", text: "Leave", add_info: "", value: "46", items: [
			{ id: "", class: "role-checkbox", text: "Leave Entry", add_info: "", value: "46"},
			{ id: "", class: "role-checkbox", text: "Leave", add_info: "", value: "124"}
		]},
		{ id: "", class: "role-checkbox", text: "Payroll", add_info: "", value: "32", items: [
			{ id: "", class: "role-checkbox", text: "Process Salary", add_info: "", value: "1021"}
			/* ,{ id: "", class: "role-checkbox", text: "Advance / Deduct", add_info: "", value: "127"},
			{ id: "", class: "role-checkbox", text: "Allowance", add_info: "", value: "127"},
			{ id: "", class: "role-checkbox", text: "Festival Bonus", add_info: "", value: "128"} */
		]},
		/*
		{ id: "", class: "role-checkbox", text: "Movement", add_info: "", value: "123", items: [
			{ id: "", class: "role-checkbox", text: "TA Reports", add_info: "", value: "123"},
			{ id: "", class: "role-checkbox", text: "TA List", add_info: "", value: "123"},
			{ id: "", class: "role-checkbox", text: "TA Summary", add_info: "", value: "123"},
			{ id: "", class: "role-checkbox", text: "List", add_info: "", value: "123"}
		]},
		{ id: "", class: "role-checkbox", text: "Bill Requisition", add_info: "", value: "1001"},
		{ id: "", class: "role-checkbox", text: "Meeting Room", add_info: "", value: "99"},
		*/
		{ id: "", class: "role-checkbox", text: "Employees", add_info: "", value: "13", items: [
			{ id: "", class: "role-checkbox", text: "Enable Employees", add_info: "", value: "13"},
			{ id: "", class: "role-checkbox", text: "Add Employee", add_info: "", value: "201"},
			{ id: "", class: "role-checkbox", text: "Edit Employee", add_info: "", value: "202"},
			{ id: "", class: "role-checkbox", text: "Delete Employee", add_info: "", value: "203"}
		]},
		{ id: "", class: "role-checkbox", text: "Settings", add_info: "", value: "60", items: [
			{ id: "", class: "role-checkbox", text: "Holiday", add_info: "", value: "8"},
			{ id: "", class: "role-checkbox", text: "Weekend", add_info: "", value: "8"},
			/* { id: "", class: "role-checkbox", text: "Long Day", add_info: "", value: "8"}, */
			{ id: "", class: "role-checkbox", text: "Schedule", add_info: "", value: "8"},
			{ id: "", class: "role-checkbox", text: "Shift", add_info: "", value: "8"},
			{ id: "", class: "role-checkbox", text: "Leave Type", add_info: "", value: "61"},
			{ id: "", class: "role-checkbox", text: "Team Lead", add_info: "", value: "400"},
			{ id: "", class: "role-checkbox", text: "Type of Pay", add_info: "", value: "1021"},
			{ id: "", class: "role-checkbox", text: "Department", add_info: "", value: "3"},
			{ id: "", class: "role-checkbox", text: "Designation", add_info: "", value: "4"}
		]}
	]},

	/*
	// 2. Accounts
	{ id: "", class: "role-checkbox", text: "Accounts", add_info: "", value: "2000", items: [
		{ id: "", class: "role-checkbox", text: "Petty Cash", add_info: "", value: "2004"},
		{ id: "", class: "role-checkbox", text: "Bill Requisition", add_info: "", value: "2001"},
		{ id: "", class: "role-checkbox", text: "Bill Collection", add_info: "", value: "2001"},
		{ id: "", class: "role-checkbox", text: "Reports", add_info: "", value: "2005"},
		{ id: "", class: "role-checkbox", text: "Settings", add_info: "", value: "2003", items: [
			{ id: "", class: "role-checkbox", text: "Head", add_info: "", value: "2003"},
			{ id: "", class: "role-checkbox", text: "Client", add_info: "", value: "119"},
			{ id: "", class: "role-checkbox", text: "Project", add_info: "", value: "44"}
		]},
		{ id: "", class: "role-checkbox", text: "Expense", add_info: "", value: "2002"}
	]},

	// 3. Store & Inventory
	{ id: "", class: "role-checkbox", text: "Store & Inventory", add_info: "", value: "1030", items: [
		{ id: "", class: "role-checkbox", text: "Store Requisition", add_info: "", value: "1070", items: [
			{ id: "", class: "role-checkbox", text: "Create", add_info: "", value: "1071"},
			{ id: "", class: "role-checkbox", text: "Requisition List", add_info: "", value: "1072"},
			{ id: "", class: "role-checkbox", text: "Pending List", add_info: "", value: "1033"},
			{ id: "", class: "role-checkbox", text: "Approved List", add_info: "", value: "1074"},
			{ id: "", class: "role-checkbox", text: "Delivered List", add_info: "", value: "1075"},
			{ id: "", class: "role-checkbox", text: "Rejected List", add_info: "", value: "1076"}
		]},
		{ id: "", class: "role-checkbox", text: "Store Purchase", add_info: "", value: "1080", items: [
			{ id: "", class: "role-checkbox", text: "Purchase List", add_info: "", value: "1081"},
			{ id: "", class: "role-checkbox", text: "Pending List", add_info: "", value: "1082"},
			{ id: "", class: "role-checkbox", text: "Approved List", add_info: "", value: "1083"},
			{ id: "", class: "role-checkbox", text: "Order Received", add_info: "", value: "1084"},
			{ id: "", class: "role-checkbox", text: "Rejected List", add_info: "", value: "1085"}
		]},
		{ id: "", class: "role-checkbox", text: "Store Product List", add_info: "", value: "1042"},
		{ id: "", class: "role-checkbox", text: "Low Store Product", add_info: "", value: "1047"},
		{ id: "", class: "role-checkbox", text: "Store Reports", add_info: "", value: "1033"},
		{ id: "", class: "role-checkbox", text: "Store Settings", add_info: "", value: "1041", items: [
			{ id: "", class: "role-checkbox", text: "Requisition Package", add_info: "", value: "1041"},
			{ id: "", class: "role-checkbox", text: "Supplier", add_info: "", value: "1046"},
			{ id: "", class: "role-checkbox", text: "Units", add_info: "", value: "1043"},
			{ id: "", class: "role-checkbox", text: "Category", add_info: "", value: "1044"},
			{ id: "", class: "role-checkbox", text: "Sub Category", add_info: "", value: "1045"}
		]},
		{ id: "", class: "role-checkbox", text: "Inventory", add_info: "", value: "1100", items: [
			{ id: "", class: "role-checkbox", text: "Device Movements", add_info: "", value: "1048"},
			{ id: "", class: "role-checkbox", text: "Emp Using Device", add_info: "", value: "1102"},
			{ id: "", class: "role-checkbox", text: "Room Device Assign", add_info: "", value: "1102"},
			{ id: "", class: "role-checkbox", text: "Item List", add_info: "", value: "1101"},
			{ id: "", class: "role-checkbox", text: "Item Add", add_info: "", value: "1102"},
			{ id: "", class: "role-checkbox", text: "Reports", add_info: "", value: "1103"},
			{ id: "", class: "role-checkbox", text: "Room / Lab List", add_info: "", value: "1102"},
			{ id: "", class: "role-checkbox", text: "Category", add_info: "", value: "1111"},
			{ id: "", class: "role-checkbox", text: "Device Model", add_info: "", value: "1112"},
			{ id: "", class: "role-checkbox", text: "Add Phone Number", add_info: "", value: "1113"},
			{ id: "", class: "role-checkbox", text: "Add Desk", add_info: "", value: "1114"}
		]}
	]}

	]
	});
	
	jQuery("#treeview_r2").kendoTreeView({
	checkboxes: {
	checkChildren: true,
	template: "<label><input type='checkbox' #= item.check# class='#= item.class #' name='role_resources[]' value='#= item.value #'> #= item.text #</label>"
	},
	check: onCheck,
	dataSource: [

	// 4. Doc Submission
	{ id: "", class: "role-checkbox", text: "Doc Submission", add_info: "", value: "11001", items: [
		{ id: "", class: "role-checkbox", text: "Dashboard", add_info: "", value: "11002"},
		{ id: "", class: "role-checkbox", text: "Doc Type Reports", add_info: "", value: "11008"},
		{ id: "", class: "role-checkbox", text: "Proposal Tracking", add_info: "", value: "11003"},
		{ id: "", class: "role-checkbox", text: "Resource Allocation", add_info: "", value: "11004"},
		{ id: "", class: "role-checkbox", text: "Work Progress", add_info: "", value: "11005"},
		{ id: "", class: "role-checkbox", text: "Work Logs", add_info: "", value: "11006"},
		{ id: "", class: "role-checkbox", text: "Doc & Notice", add_info: "", value: "11007"},
		{ id: "", class: "role-checkbox", text: "Reports", add_info: "", value: "11008"}
	]},

	// 5. Admin Reports
	{ id: "", class: "role-checkbox", text: "Admin Reports", add_info: "", value: "110", items: [
		{ id: "", class: "role-checkbox", text: "Admin Reports", add_info: "", value: "117"}
	]},
	*/

	// 6. System
	{ id: "", class: "role-checkbox", text: "System", add_info: "", value: "57", items: [
		/* { id: "", class: "role-checkbox", text: "Move Location", add_info: "", value: "30"}, */
		{ id: "", class: "role-checkbox", text: "Roles & Permissions", add_info: "", value: "60"},
		/* { id: "", class: "role-checkbox", text: "Multi Language", add_info: "", value: "89"}, */
		{ id: "", class: "role-checkbox", text: "Settings", add_info: "", value: "60"}
		/* ,{ id: "", class: "role-checkbox", text: "Setup Modules", add_info: "", value: "93"},
		{ id: "", class: "role-checkbox", text: "Theme Settings", add_info: "", value: "94"},
		{ id: "", class: "role-checkbox", text: "Payment Gateway", add_info: "", value: "118"},
		{ id: "", class: "role-checkbox", text: "Constants", add_info: "", value: "61"},
		{ id: "", class: "role-checkbox", text: "Database Backup", add_info: "", value: "62"},
		{ id: "", class: "role-checkbox", text: "Email Templates", add_info: "", value: "63"} */
	]}

	]
	});
//});
function onCheck() {
var checkedNodes = [],
		treeView = jQuery("#treeview2").data("kendoTreeView"),
		message;
		jQuery("#result").html(message);
}
</script>
