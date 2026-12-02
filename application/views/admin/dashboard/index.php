<?php
	$session = $this->session->userdata('username');
	$user_info = $this->Xin_model->read_user_info($session['user_id']);
	$theme = $this->Xin_model->read_theme_info(1);
	$company = $this->Xin_model->read_company_setting_info(1);
	$role_info = $this->Xin_model->read_user_role_info($user_info[0]->user_role_id);
	$full_name = trim($user_info[0]->first_name . ' ' . $user_info[0]->last_name);
	$role_name = !empty($role_info[0]->role_name) ? $role_info[0]->role_name : 'User';
	$company_name = !empty($company[0]->company_name) ? $company[0]->company_name : 'Smart HRM';
?>
<div class="box box-primary" style="margin-top: 15px; border-radius: 8px;">
	<div class="box-body" style="padding: 35px 30px;">
		<h2 style="margin-top: 0; font-weight: 600; color: #222;">
			Welcome back, <span style="color: #0177bc;"><?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>!</span>
		</h2>
		<p style="font-size: 15px; color: #555; margin-bottom: 0;">
			You are logged in as <strong><?php echo htmlspecialchars($role_name, ENT_QUOTES, 'UTF-8'); ?></strong> at <strong><?php echo htmlspecialchars($company_name, ENT_QUOTES, 'UTF-8'); ?></strong>.
		</p>
	</div>
</div>
<?php
/*
	if(in_array($user_info[0]->user_role_id, array(1,2))):
		$this->load->view('admin/dashboard/administrator_dashboard_3');
	elseif (in_array($user_info[0]->user_role_id, array(6))):
		$this->load->view('admin/dashboard/document_dashboard');
	else:
		$this->load->view('admin/dashboard/employee_dashboard');
	endif;
*/
?>











