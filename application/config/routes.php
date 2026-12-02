<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// ADMS Routes
$route['iclock/(.*)'] = 'Iclock/$1';
$route['iclock'] = 'Iclock';

// API Routes
$route['api/emergency-contacts'] = 'api/emergency_contacts';
$route['api/business-team-employees'] = 'api/business_team_employees';
$route['api/bill-requisition-list'] = 'api/bill_requisition/bill_requisition_list';
$route['api/bill-requisition/bulk-change-status'] = 'api/bill_requisition/bulk_change_bill_requisition_status';

// Increment CRUD API Routes
$route['api/increment'] = 'api/increment/list';
$route['api/increment/list'] = 'api/increment/list';
$route['api/increment/history'] = 'api/increment/history';
$route['api/increment/employee-history'] = 'api/increment/history';
$route['api/increment/create'] = 'api/increment/create';
$route['api/increment/update'] = 'api/increment/update';
$route['api/increment/delete'] = 'api/increment/delete';

