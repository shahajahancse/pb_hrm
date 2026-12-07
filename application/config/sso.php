<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| One-Way SSO Configuration (Prio Bondhon -> PB HRM)
|--------------------------------------------------------------------------
| Must match PB_HRM_SSO_SECRET in Prio Bondhon's .env file.
*/
$config['sso_secret'] = 'pb_hrm_sso_7f9a3e2c1b8d4f0a6e5c9d2b1a8f4e3c7d6b5a4e3f2d1c0b9a8e7d6c5b4a3f2e';
$config['sso_issuer'] = 'priobondhon';
$config['sso_max_ttl'] = 120;

/*
|--------------------------------------------------------------------------
| Optional Email Mapping
|--------------------------------------------------------------------------
| First, PB HRM looks up xin_employees by the exact email from Prio Bondhon.
| If no exact match exists, it checks this map for a fallback email.
*/
$config['sso_email_map'] = array(
	'superadmin@priobondhon.com' => 'superadmin@gmail.com',
	'admin@priobondhon.com'      => 'admin@gmail.com',
	'manager@priobondhon.com'    => 'admin@gmail.com',
);
