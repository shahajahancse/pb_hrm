<style>
  /* Custom styles for pill-shaped badge */
  .badge-pill {
    border-radius: 10px;
    /* Adjust the value for pill shape */
  }

  .badge-danger {
    background-color: #e42520;
    /* Bootstrap's default danger color */
    color: white;
    /* Text color for visibility */
  }

  /* Parent and Child Menu Indentation & Spacing Enhancement */
  .sidebar-menu > li > a {
    padding-left: 15px !important;
    font-weight: 600 !important;
  }

  /* Level 1 Submenu (Child of Main Parent e.g. HR Department -> Attendance) */
  .sidebar-menu .treeview-menu > li > a {
    padding-left: 28px !important;
    font-weight: 500;
    font-size: 13.5px;
    transition: padding-left 0.2s ease, background-color 0.2s ease;
  }

  /* Level 2 Submenu (Grandchild e.g. Attendance -> File Upload) */
  .sidebar-menu .treeview-menu .treeview-menu > li > a {
    padding-left: 44px !important;
    font-weight: 400;
    font-size: 13px;
  }

  /* Level 3 Submenu (Great-Grandchild if any) */
  .sidebar-menu .treeview-menu .treeview-menu .treeview-menu > li > a {
    padding-left: 58px !important;
    font-size: 12.5px;
  }

  /* Visual Tree Border / Left Indicator Line */
  .sidebar-menu .treeview-menu {
    border-left: 3px solid rgba(1, 119, 188, 0.2) !important;
    margin-left: 10px !important;
    padding-left: 0 !important;
  }

  .sidebar-menu .treeview-menu .treeview-menu {
    border-left: 2px solid rgba(1, 119, 188, 0.35) !important;
    margin-left: 12px !important;
  }
</style>

<?php
$session = $this->session->userdata('username');
$theme = $this->Xin_model->read_theme_info(1);
// set layout / fixed or static
if ($theme[0]->right_side_icons == 'true') {
  $icons_right = 'expanded menu-icon-right';
} else {
  $icons_right = '';
}
if ($theme[0]->bordered_menu == 'true') {
  $menu_bordered = 'menu-bordered';
} else {
  $menu_bordered = '';
}
$user_info = $this->Xin_model->read_user_info($session['user_id']);
if ($user_info[0]->is_active != 1) {
  redirect('admin/');
}
$role_user = $this->Xin_model->read_user_role_info($user_info[0]->user_role_id);
if (!is_null($role_user)) {
  $role_resources_ids = explode(',', $role_user[0]->role_resources);
} else {
  $role_resources_ids = explode(',', 0);
}
?>
<?php $system = $this->Xin_model->read_setting_info(1); ?>
<?php $arr_mod = $this->Xin_model->select_module_class($this->router->fetch_class(), $this->router->fetch_method()); ?>
<?php
if ($theme[0]->sub_menu_icons != '') {
  $submenuicon = $theme[0]->sub_menu_icons;
} else {
  $submenuicon = 'fa-circle-o';
}
?>
<?php
$cpimg = '';
if (!empty($user_info[0]->profile_picture) && $user_info[0]->profile_picture != 'no file' && file_exists(FCPATH . 'uploads/profile/' . $user_info[0]->profile_picture)) {
  $cpimg = base_url('uploads/profile/' . $user_info[0]->profile_picture);
} else {
  $def_avatar = ($user_info[0]->gender == 'Male') ? 'default_male.jpg' : 'default_female.jpg';
  if (file_exists(FCPATH . 'uploads/profile/' . $def_avatar)) {
    $cpimg = base_url('uploads/profile/' . $def_avatar);
  } else {
    $cpimg = base_url('skin/img/' . $def_avatar);
  }
}
?>
<section class="sidebar">
  <!-- Sidebar user panel -->
  <div class="user-panel">
    <div class="image text-center"><img src="<?php echo $cpimg; ?>" class="img-circle"
        alt="<?php echo $user_info[0]->first_name . ' ' . $user_info[0]->last_name; ?>"> </div>
    <div class="info">
      <p style="color:white; font-size: 16px;"><?php echo $user_info[0]->first_name . ' ' . $user_info[0]->last_name; ?>
      </p>
      <a href="<?php echo site_url('admin/profile'); ?>"><i class="fa fa-user"></i></a>
      <?php if (in_array('60', $role_resources_ids)) { ?>
        <a href="<?php echo site_url('admin/settings'); ?>"><i class="fa fa-gear"></i></a>
      <?php } ?>
      <a href="<?php echo site_url('admin/logout'); ?>"><i class="fa fa-power-off"></i></a>
    </div>
  </div>
  <?php
  $idocuments_expired = 0;
  $iimg_documents = 0;
  $icompany_license = 0;
  $iwarranty_assets = 0;
  if ($user_info[0]->user_role_id == 1) {
    $idocuments_expired = $this->Xin_model->count_get_documents_expired_all();
    $iimg_documents = $this->Xin_model->count_get_img_documents_expired_all();
    $icompany_license = $this->Xin_model->iicount_company_license_expired_all();
    $iwarranty_assets = $this->Xin_model->count_warranty_assets_expired_all();
  } else {
    $idocuments_expired = $this->Xin_model->count_get_user_documents_expired_all($session['user_id']);
    $iimg_documents = $this->Xin_model->count_get_user_img_documents_expired_all($session['user_id']);
    $icompany_license = $this->Xin_model->count_get_company_license_expired($session['user_id']);
    if (in_array('265', $role_resources_ids)) {
      $iwarranty_assets = $this->Xin_model->count_company_warranty_assets_expired_all($user_info[0]->company_id);
    } else {
      $iwarranty_assets = $this->Xin_model->count_user_warranty_assets_expired_all($session['user_id']);
    }
  }
  $exp_count = 0;

  // 1. Meeting Room Pending Bookings Count
  $pending_bookings_count = 0;
  $ci =& get_instance();
  if (!isset($ci->Room_management_model)) {
    $ci->load->model('Room_management_model');
  }
  if (method_exists($ci->Room_management_model, 'count_pending_bookings')) {
    $pending_bookings_count = $ci->Room_management_model->count_pending_bookings();
  }

  // 2. Early Out Requests Pending Count
  $date = date('Y-m-d');
  $eo_count = 0;
  if ($this->db->table_exists('xin_early_out_request')) {
    if ($user_info[0]->user_role_id == 3) {
      $eo_count = $this->db->get_where('xin_early_out_request', array('status' => 0, 'emp_id' => $session['user_id'], 'date >=' => $date))->num_rows();
    } else {
      $eo_count = $this->db->get_where('xin_early_out_request', array('status' => 0, 'date >=' => $date))->num_rows();
    }
  }

  // 3. Store Requisition & Purchase Notification Badges
  $req_pending_count = 0;
  $req_approved_count = 0;
  $req_total_count = 0;
  if ($this->db->table_exists('products_requisition_details')) {
    $r_pend = $this->db->select('COUNT(id) as id')->where('status', 1)->get('products_requisition_details')->row();
    $req_pending_count = ($r_pend && isset($r_pend->id)) ? (int)$r_pend->id : 0;

    $r_appr = $this->db->select('COUNT(id) as id')->where('status', 2)->get('products_requisition_details')->row();
    $req_approved_count = ($r_appr && isset($r_appr->id)) ? (int)$r_appr->id : 0;

    $req_total_count = $req_pending_count + $req_approved_count;
  }

  $pur_pending_count = 0;
  $pur_approved_count = 0;
  $pur_total_count = 0;
  if ($this->db->table_exists('products_purches_details')) {
    $p_pend = $this->db->select('COUNT(id) as id')->where('status', 1)->get('products_purches_details')->row();
    $pur_pending_count = ($p_pend && isset($p_pend->id)) ? (int)$p_pend->id : 0;

    $p_appr = $this->db->select('COUNT(id) as id')->where('status', 2)->get('products_purches_details')->row();
    $pur_approved_count = ($p_appr && isset($p_appr->id)) ? (int)$p_appr->id : 0;

    $pur_total_count = $pur_pending_count + $pur_approved_count;
  }

  if ($user_info[0]->user_role_id == 3) {
    $store_total_count = 0;
  } else {
    $store_total_count = $req_total_count + $pur_total_count;
  }
  ?>
  <!-- sidebar menu: style can be found in sidebar.less -->
  <ul class="sidebar-menu" data-widget="tree">

    <?php if ($user_info[0]->user_role_id == 3) { ?>

      <!-- ========================================================================= -->
      <!-- ROLE 3 (EMPLOYEE) MENU -->
      <!-- ========================================================================= -->

      <!-- 0. Dashboard -->
      <li class="<?php if (!empty($arr_mod['active'])) echo $arr_mod['active']; ?>">
        <a href="<?php echo site_url('admin/dashboard'); ?>"> <i class="fa fa-dashboard"></i>
          <span><?php echo $this->lang->line('dashboard_title'); ?></span>
        </a>
      </li>

      <!-- 1. HR Submenu (Employee) -->
      <?php 
        $is_emp_hr_active = (!empty($arr_mod['attnd_active']) || !empty($arr_mod['early_out_req_active']) || !empty($arr_mod['emp_move_new']) || !empty($arr_mod['emp_leave']) || !empty($arr_mod['emp_applied_leave']) || !empty($arr_mod['bill_requisition']) || !empty($arr_mod['room_msg']) || !empty($arr_mod['issue_active']));
      ?>
      <li class="treeview <?php if ($is_emp_hr_active) echo 'active'; ?>">
        <a href="#"> <i class="fa fa-users"></i> <span>HR</span>
          <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
        </a>
        <ul class="treeview-menu">
          <li class="<?php if (!empty($arr_mod['attnd_active'])) echo $arr_mod['attnd_active']; ?>">
            <a href="<?php echo site_url('admin/attendance/employee_attendance'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Attendance</a>
          </li>
          <li class="<?php if (!empty($arr_mod['emp_leave'])) echo $arr_mod['emp_leave']; ?>">
            <a href="<?php echo site_url('admin/leave/emp_leave'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Leave</a>
          </li>
          <?php if ($user_info[0]->is_emp_lead == 2) { ?>
            <li class="sidenav-link <?php if (!empty($arr_mod['emp_applied_leave']))
              echo $arr_mod['emp_applied_leave']; ?>"> <a href="<?php echo site_url("admin/leave/emp_applied_leave"); ?>"><i class="fa <?php echo $submenuicon; ?>"></i>Applied Leave</a></li>
          <?php } ?>

          <?php if (false) { // Disabled unused Employee HR items ?>
          <?php 
            $date = date('Y-m-d');
            $eo_count = 0;
            if ($this->db->table_exists('xin_early_out_request')) {
              $eo_count = $this->db->get_where('xin_early_out_request', array('status' => 0, 'emp_id' => $session['user_id'], 'date >=' => $date))->num_rows();
            }
          ?>
          <li class="<?php if (!empty($arr_mod['early_out_req_active'])) echo $arr_mod['early_out_req_active']; ?>">
            <a href="<?php echo site_url('admin/attendance/early_out_request'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Early Out Requests
              <?php if ($eo_count > 0) { ?>
                <span class="badge badge-danger" style="background-color: red !important; color: white !important; margin-left: 5px;"><?php echo $eo_count; ?></span>
              <?php } ?>
            </a>
          </li>
          <li class="<?php if (!empty($arr_mod['emp_move_new'])) echo $arr_mod['emp_move_new']; ?>">
            <a href="<?php echo site_url('new_movement/emp_dashboard'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Movement</a>
          </li>

          <li class="<?php if (!empty($arr_mod['bill_requisition'])) echo $arr_mod['bill_requisition']; ?>">
            <a href="<?php echo site_url('admin/timesheet/bill_requisition'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Bill Requisition</a>
          </li>
          <li class="<?php if (!empty($arr_mod['room_msg'])) echo $arr_mod['room_msg']; ?>">
            <a href="<?php echo site_url('admin/room_management/my_bookings'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Meeting Rooms
              <?php if (isset($pending_bookings_count) && $pending_bookings_count > 0) { ?>
                <span class="label label-warning pull-right" style="margin-top: 0px;"><?php echo $pending_bookings_count; ?></span>
              <?php } ?>
            </a>
          </li>
          <li class="<?php if (!empty($arr_mod['issue_active'])) echo $arr_mod['issue_active']; ?>">
            <a href="<?php echo site_url('admin/employees/employee_issue'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Add Issues</a>
          </li>
          <?php } ?>
        </ul>
      </li>

      <!-- 2. Payroll Submenu (Employee) -->
      <?php 
        $is_emp_pay_active = (!empty($arr_mod['payrl_open']) || !empty($arr_mod['selaryemp_active']) || !empty($arr_mod['emp_advanced_sal']) || !empty($arr_mod['selary_emp_active']) || !empty($arr_mod['emp_lunch_active']));
      ?>
      <li class="treeview <?php if ($is_emp_pay_active) echo 'active'; ?>">
        <a href="#"> <i class="fa fa-usd"></i> <span>Payroll</span>
          <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
        </a>
        <ul class="treeview-menu">
          <?php if (false) { ?>
          <li class="<?php if (!empty($arr_mod['selaryemp_active']) || !empty($arr_mod['emp_advanced_sal'])) echo 'active'; ?>">
            <a href="<?php echo site_url('admin/payroll/advanced_salary'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Advanced Loan</a>
          </li>
          <?php } ?>
          <li class="<?php if (!empty($arr_mod['selary_emp_active'])) echo $arr_mod['selary_emp_active']; ?>">
            <a href="<?php echo site_url('admin/payroll/selary_emp'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Salary</a>
          </li>
          <?php if (false) { ?>
          <li class="<?php if (!empty($arr_mod['emp_lunch_active'])) echo $arr_mod['emp_lunch_active']; ?>">
            <a href="<?php echo site_url('admin/lunch/lunch_emp_bill'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Lunch Bill</a>
          </li>
          <?php } ?>
        </ul>
      </li>

      <?php if (false) { // Disabled Store & Projects for Employee ?>
      <!-- 3. Store Submenu (Employee) -->
      <?php 
        $is_emp_store_active = (!empty($arr_mod['invtry_open']) || !empty($arr_mod['iqlist_open']) || !empty($arr_mod['using_list_active']) || !empty($arr_mod['move_open']));
      ?>
      <li class="treeview <?php if ($is_emp_store_active) echo 'active'; ?>">
        <a href="#"> <i class="fa fa-shopping-cart"></i> <span>Store</span>
          <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
        </a>
        <ul class="treeview-menu">
          <li class="<?php if (!empty($arr_mod['iqlist_open'])) echo $arr_mod['iqlist_open']; ?>">
            <a href="<?php echo site_url('admin/inventory/index'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Requisition</a>
          </li>
          <li class="<?php if (!empty($arr_mod['using_list_active'])) echo $arr_mod['using_list_active']; ?>">
            <a href="<?php echo site_url('admin/inventory/using_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Using List</a>
          </li>
          <li class="<?php if (!empty($arr_mod['move_open'])) echo $arr_mod['move_open']; ?>">
            <a href="<?php echo site_url('admin/inventory/moves'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Device Movement</a>
          </li>
        </ul>
      </li>

      <!-- 4. Projects Submenu (Employee) -->
      <?php 
        $is_emp_proj_active = (!empty($arr_mod['project_open']) || !empty($arr_mod['task_assigned_active']) || !empty($arr_mod['task_break_downs_active']));
      ?>
      <li class="treeview <?php if ($is_emp_proj_active) echo 'active'; ?>">
        <a href="#"> <i class="fa fa-tasks"></i> <span>Projects</span>
          <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
        </a>
        <ul class="treeview-menu">
          <li class="<?php if (!empty($arr_mod['task_assigned_active'])) echo $arr_mod['task_assigned_active']; ?>">
            <a href="<?php echo site_url('admin/task_break_downs/assigned'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Task Assigned List</a>
          </li>
          <li class="<?php if (!empty($arr_mod['task_break_downs_active'])) echo $arr_mod['task_break_downs_active']; ?>">
            <a href="<?php echo site_url('admin/task_break_downs/index'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Task Breakdown List</a>
          </li>
        </ul>
      </li>
      <?php } ?>

    <?php } else { ?>

      <!-- ========================================================================= -->
      <!-- ADMIN / HR / STORE KEEPER / MANAGER MENU (ROLES 1, 2, 4, ETC.) -->
      <!-- ========================================================================= -->

      <!-- 0. Dashboard -->
      <li class="<?php if (!empty($arr_mod['active'])) echo $arr_mod['active']; ?>">
        <a href="<?php echo site_url('admin/dashboard'); ?>"> <i class="fa fa-dashboard"></i>
          <span><?php echo $this->lang->line('dashboard_title'); ?></span>
        </a>
      </li>

      <!-- 1. HR Department -->
      <?php if (in_array('12', $role_resources_ids) || in_array('13', $role_resources_ids) || in_array('27', $role_resources_ids) || in_array('28', $role_resources_ids) || in_array('32', $role_resources_ids) || in_array('46', $role_resources_ids) || in_array('99', $role_resources_ids) || in_array('123', $role_resources_ids) || in_array('124', $role_resources_ids) || in_array('127', $role_resources_ids) || in_array('128', $role_resources_ids) || in_array('389', $role_resources_ids) || in_array('400', $role_resources_ids) || in_array('1001', $role_resources_ids) || in_array('1002', $role_resources_ids) || in_array('1021', $role_resources_ids) || in_array('1050', $role_resources_ids) || in_array('1051', $role_resources_ids) || in_array('1052', $role_resources_ids) || in_array('1053', $role_resources_ids) || in_array('1054', $role_resources_ids) || in_array('1055', $role_resources_ids) || in_array('1056', $role_resources_ids) || in_array('1057', $role_resources_ids) || in_array('1058', $role_resources_ids) || in_array('1059', $role_resources_ids) || in_array('1060', $role_resources_ids) || in_array('12101', $role_resources_ids) || in_array('12102', $role_resources_ids) || in_array('12103', $role_resources_ids) || in_array('12104', $role_resources_ids) || in_array('12105', $role_resources_ids) || in_array('12106', $role_resources_ids) || in_array('12107', $role_resources_ids) || in_array('8', $role_resources_ids) || in_array('61', $role_resources_ids) || in_array('3', $role_resources_ids) || in_array('4', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
      <?php 
        $is_hr_dept_active = (!empty($arr_mod['hr_dept_open']) || !empty($arr_mod['snack_curd_open']) || !empty($arr_mod['attnd_open']) || !empty($arr_mod['lunch_open']) || !empty($arr_mod['payrl_open']) || !empty($arr_mod['stff_open']) || !empty($arr_mod['admin_move_open']) || !empty($arr_mod['leave_open']) || !empty($arr_mod['leave_active']) || !empty($arr_mod['emp_leave']) || !empty($arr_mod['hr_leave_report']) || !empty($arr_mod['ta_reports']) || !empty($arr_mod['ta_list_active']) || !empty($arr_mod['ta_sum_active']) || !empty($arr_mod['dash_active']) || !empty($arr_mod['bill_requisition']) || !empty($arr_mod['room_msg']) || !empty($arr_mod['emp_active']) || !empty($arr_mod['hr_settings_open']) || !empty($arr_mod['constants_active']));
      ?>
      <li class="treeview <?php if ($is_hr_dept_active) echo 'active'; ?>">
        <a href="#"> <i class="fa fa-users"></i>
          <span>HR Department</span>
          <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
        </a>
        <ul class="treeview-menu">

          <!-- Attendance Submenu -->
          <?php if (in_array('1001', $role_resources_ids) || in_array('1002', $role_resources_ids) || in_array('389', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <?php 
            $is_attn_sub_active = (!empty($arr_mod['attnf_active']) || !empty($arr_mod['attnp_active']) || !empty($arr_mod['attnd_active']) || !empty($arr_mod['dtwise_attnd_active']) || !empty($arr_mod['upd_attnd_active']) || !empty($arr_mod['early_out_req_active']));
          ?>
          <li class="treeview <?php if ($is_attn_sub_active) echo 'active'; ?>">
            <a href="#"> <i class="fa fa-clock-o"></i> <span>Attendance</span>
              <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
            </a>
            <ul class="treeview-menu">
              <?php if (in_array('1001', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['attnf_active'])) echo $arr_mod['attnf_active']; ?>">
                  <a href="<?php echo site_url('admin/timesheet/attn_file_upload'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> File Upload</a>
                </li>
              <?php } ?>
              <?php if (in_array('1002', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['attnp_active'])) echo $arr_mod['attnp_active']; ?>">
                  <a href="<?php echo site_url('admin/attendance/'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Process</a>
                </li>
              <?php } ?>
              <?php if (false) { ?>
              <?php if (in_array('389', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['early_out_req_active'])) echo $arr_mod['early_out_req_active']; ?>">
                  <a href="<?php echo site_url('admin/attendance/early_out_request'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Early Out Requests
                    <?php if ($eo_count > 0) { ?>
                      <span class="badge badge-danger pull-right" style="background-color: red !important; color: white !important; margin-left: 5px;"><?php echo $eo_count; ?></span>
                    <?php } ?>
                  </a>
                </li>
              <?php } ?>
              <?php } ?>
            </ul>
          </li>
          <?php } ?>

          <?php if (false) { // Disabled Lunch & Snack ?>
          <!-- Lunch Submenu -->
          <?php if (in_array('1050', $role_resources_ids) || in_array('1051', $role_resources_ids) || in_array('1052', $role_resources_ids) || in_array('1053', $role_resources_ids) || in_array('1054', $role_resources_ids) || in_array('1055', $role_resources_ids) || in_array('1056', $role_resources_ids) || in_array('1057', $role_resources_ids) || in_array('1058', $role_resources_ids) || in_array('1059', $role_resources_ids) || in_array('1060', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <li class="treeview <?php if (!empty($arr_mod['lunch_open'])) echo 'active'; ?>">
            <a href="#"> <i class="fa fa-cutlery"></i> <span>Lunch</span>
              <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
            </a>
            <ul class="treeview-menu">
              <?php if (in_array('1052', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['today_active'])) echo $arr_mod['today_active']; ?>">
                  <a href="<?php echo site_url('admin/lunch/today_lunch'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Today lunch</a>
                </li>
              <?php } ?>
              <?php if (in_array('1051', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['lunch_active'])) echo $arr_mod['lunch_active']; ?>">
                  <a href="<?php echo site_url('admin/lunch/index'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Lunch List</a>
                </li>
              <?php } ?>
              <?php if (in_array('1060', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['vendor_list_active'])) echo $arr_mod['vendor_list_active']; ?>">
                  <a href="<?php echo site_url('admin/lunch/vendor_lunch_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Vendor lunch</a>
                </li>
              <?php } ?>
              <?php if (in_array('1053', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['emp_pay_active'])) echo $arr_mod['emp_pay_active']; ?>">
                  <a href="<?php echo site_url('admin/lunch/emp_pay_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Employee Pay</a>
                </li>
              <?php } ?>
              <?php if (in_array('1054', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['vendor_active'])) echo $arr_mod['vendor_active']; ?>">
                  <a href="<?php echo site_url('admin/lunch/vendor_payment'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Vendor Pay</a>
                </li>
              <?php } ?>
              <?php if (in_array('1055', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['lureport_active'])) echo $arr_mod['lureport_active']; ?>">
                  <a href="<?php echo site_url('admin/lunch/report'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Reports</a>
                </li>
              <?php } ?>
              <?php if (in_array('1053', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['apply_lunch_bill_active'])) echo $arr_mod['apply_lunch_bill_active']; ?>">
                  <a href="<?php echo site_url('admin/lunch/apply_lunch_bill'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Applied Bill</a>
                </li>
              <?php } ?>
              <?php if (in_array('1059', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['lemp_list_active'])) echo $arr_mod['lemp_list_active']; ?>">
                  <a href="<?php echo site_url('admin/lunch/employee_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Collection</a>
                </li>
              <?php } ?>
              <?php if (in_array('1059', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['l_active'])) echo $arr_mod['l_active']; ?>">
                  <a href="<?php echo site_url('admin/lunch/lunch_active_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Lunch Active</a>
                </li>
              <?php } ?>
              <?php if (in_array('1056', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['vendor_list'])) echo $arr_mod['vendor_list']; ?>">
                  <a href="<?php echo site_url('admin/lunch/vendor_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Vendor List</a>
                </li>
              <?php } ?>
              <?php if (in_array('1057', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['lpackage_active'])) echo $arr_mod['lpackage_active']; ?>">
                  <a href="<?php echo site_url('admin/lunch/lunch_package'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Lunch Package</a>
                </li>
              <?php } ?>
              <?php if (in_array('1058', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['lmenu_active'])) echo $arr_mod['lmenu_active']; ?>">
                  <a href="<?php echo site_url('admin/lunch/lunch_menu'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Lunch Menu</a>
                </li>
              <?php } ?>
            </ul>
          </li>
          <?php } ?>

          <!-- Snack Submenu -->
          <?php if (in_array('12101', $role_resources_ids) || in_array('12102', $role_resources_ids) || in_array('12103', $role_resources_ids) || in_array('12104', $role_resources_ids) || in_array('12105', $role_resources_ids) || in_array('12106', $role_resources_ids) || in_array('12107', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <?php 
            $is_snack_curd_active = (!empty($arr_mod['snack_curd_open']) || !empty($arr_mod['snack_curd_today_snack']) || !empty($arr_mod['snack_curd_snack_list']) || !empty($arr_mod['snack_curd_dashboard']) || !empty($arr_mod['snack_curd_items']) || !empty($arr_mod['snack_curd_add']) || !empty($arr_mod['snack_curd_set_snack']) || !empty($arr_mod['snack_curd_vendor_snack']) || !empty($arr_mod['snack_curd_vendor_snack_pay']) || !empty($arr_mod['snack_curd_reports']));
          ?>
          <li class="treeview <?php if ($is_snack_curd_active) echo 'active'; ?>">
            <a href="#"> <i class="fa fa-coffee"></i> <span>Snack</span>
              <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
            </a>
            <ul class="treeview-menu">
              <?php if (in_array('12102', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['snack_curd_today_snack'])) echo $arr_mod['snack_curd_today_snack']; ?>">
                  <a href="<?php echo site_url('admin/snack_curd/today_snack'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Today Snack</a>
                </li>
              <?php } ?>
              <?php if (in_array('12103', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['snack_curd_snack_list'])) echo $arr_mod['snack_curd_snack_list']; ?>">
                  <a href="<?php echo site_url('admin/snack_curd/snack_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Snack List</a>
                </li>
              <?php } ?>
              <?php if (in_array('12104', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['snack_curd_vendor_snack'])) echo $arr_mod['snack_curd_vendor_snack']; ?>">
                  <a href="<?php echo site_url('admin/snack_curd/vendor_snack'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Vendor Snack</a>
                </li>
              <?php } ?>
              <?php if (in_array('12105', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['snack_curd_vendor_snack_pay'])) echo $arr_mod['snack_curd_vendor_snack_pay']; ?>">
                  <a href="<?php echo site_url('admin/snack_curd/vendor_snack_pay'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Vendor Snack Pay</a>
                </li>
              <?php } ?>
              <?php if (in_array('12106', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['snack_curd_reports'])) echo $arr_mod['snack_curd_reports']; ?>">
                  <a href="<?php echo site_url('admin/dynamic_dashboard/admin_report?tab=snack'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Reports</a>
                </li>
              <?php } ?>
              <?php if (in_array('12107', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['snack_curd_set_snack'])) echo $arr_mod['snack_curd_set_snack']; ?>">
                  <a href="<?php echo site_url('admin/snack_curd/set_snack'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Snack Package</a>
                </li>
              <?php } ?>

              <!-- Temporarily commented out (Dashboard, Items, Add Item, Reports) - change false to true to re-enable -->
              <?php if (false) { ?>
              <?php if (in_array('12101', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['snack_curd_dashboard'])) echo $arr_mod['snack_curd_dashboard']; ?>">
                  <a href="<?php echo site_url('admin/snack_curd/dashboard'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Dashboard</a>
                </li>
              <?php } ?>
              <?php if (in_array('12106', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['snack_curd_items'])) echo $arr_mod['snack_curd_items']; ?>">
                  <a href="<?php echo site_url('admin/snack_curd/items'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Items</a>
                </li>
              <?php } ?>
              <?php if (in_array('12102', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['snack_curd_add'])) echo $arr_mod['snack_curd_add']; ?>">
                  <a href="<?php echo site_url('admin/snack_curd/add_item'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Add Item</a>
                </li>
              <?php } ?>

              <?php if (in_array('12105', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['snack_curd_reports'])) echo $arr_mod['snack_curd_reports']; ?>">
                  <a href="<?php echo site_url('admin/snack_curd/reports'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Reports</a>
                </li>
              <?php  } ?>
              <?php } // End temporary commented out ?>
              
            </ul>
          </li>
          <?php } ?>
          <?php } // End disabled Lunch & Snack ?>

          <!-- Leave Submenu -->
          <?php if (in_array('46', $role_resources_ids) || in_array('124', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <?php 
            $is_leave_sub_active = (!empty($arr_mod['leave_open']) || !empty($arr_mod['leave_active']) || !empty($arr_mod['emp_leave']) || !empty($arr_mod['emp_applied_leave']) || !empty($arr_mod['hr_leave_report']));
          ?>
          <li class="treeview <?php if ($is_leave_sub_active) echo 'active'; ?>">
            <a href="#"> <i class="fa fa-calendar-minus-o"></i> <span>Leave</span>
              <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
            </a>
            <ul class="treeview-menu">
              <?php if (in_array('46', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['leave_active'])) echo $arr_mod['leave_active']; ?>">
                  <a href="<?php echo site_url('admin/timesheet/leave'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Leave Entry</a>
                </li>
              <?php } ?>
              <?php if (in_array('124', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['emp_leave']) || !empty($arr_mod['hr_leave_report'])) echo 'active'; ?>">
                  <a href="<?php echo site_url('admin/reports/hr_leave_report'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Leave</a>
                </li>
              <?php } ?>
            </ul>
          </li>
          <?php } ?>

          <!-- Payroll Submenu -->
          <?php if (in_array('1021', $role_resources_ids) || in_array('127', $role_resources_ids) || in_array('128', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <li class="treeview <?php if (!empty($arr_mod['payrl_open'])) echo 'active'; ?>">
            <a href="#"> <i class="fa fa-usd"></i> <span>Payroll</span>
              <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
            </a>
            <ul class="treeview-menu">
              <?php if (in_array('1021', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['salary_active'])) echo $arr_mod['salary_active']; ?>">
                  <a href="<?php echo site_url('admin/payroll/index'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Process Salary</a>
                </li>
              <?php } ?>
              <?php if (false) { // Disabled Advance / Allowance / Festival Bonus ?>
              <?php if (in_array('127', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['emp_advanced_sal'])) echo $arr_mod['emp_advanced_sal']; ?>">
                  <a href="<?php echo site_url('admin/payroll/advanced_salary'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Advance / Deduct</a>
                </li>
              <?php } ?>
              <?php if (in_array('127', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['allowance_emp_list'])) echo $arr_mod['allowance_emp_list']; ?>">
                  <a href="<?php echo site_url('admin/payroll/allowance_emp_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Allowance</a>
                </li>
              <?php } ?>
              <?php if (in_array('128', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['emp_festival_bonus'])) echo $arr_mod['emp_festival_bonus']; ?>">
                  <a href="<?php echo site_url('admin/payroll/emp_festival_bonus'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Festival Bonus</a>
                </li>
              <?php } ?>
              <?php } ?>
            </ul>
          </li>
          <?php } ?>

          <?php if (false) { // Disabled Movement, Bill Requisition, Meeting Room ?>
          <!-- Movement Submenu -->
          <?php if (in_array('123', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <?php 
            $is_move_sub_active = (!empty($arr_mod['admin_move_open']) || !empty($arr_mod['ta_reports']) || !empty($arr_mod['ta_list_active']) || !empty($arr_mod['ta_sum_active']) || !empty($arr_mod['dash_active']) || !empty($arr_mod['emp_move_new']) || !empty($arr_mod['emp_move_active']));
          ?>
          <li class="treeview <?php if ($is_move_sub_active) echo 'active'; ?>">
            <a href="#"> <i class="fa fa-map-marker"></i> <span>Movement</span>
              <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
            </a>
            <ul class="treeview-menu">
              <li class="<?php if (!empty($arr_mod['ta_reports'])) echo $arr_mod['ta_reports']; ?>">
                <a href="<?php echo site_url('new_movement/reports'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> TA Reports</a>
              </li>
              <li class="<?php if (!empty($arr_mod['ta_list_active'])) echo $arr_mod['ta_list_active']; ?>">
                <a href="<?php echo site_url('new_movement/ta_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> TA List</a>
              </li>
              <li class="<?php if (!empty($arr_mod['ta_sum_active'])) echo $arr_mod['ta_sum_active']; ?>">
                <a href="<?php echo site_url('new_movement/ta_summary'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> TA Summary</a>
              </li>
              <li class="<?php if (!empty($arr_mod['dash_active'])) echo $arr_mod['dash_active']; ?>">
                <a href="<?php echo site_url('new_movement'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> List</a>
              </li>
            </ul>
          </li>
          <?php } ?>

          <!-- Bill Requisition -->
          <?php if (in_array('1001', $role_resources_ids) || in_array('2001', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <li class="<?php if (!empty($arr_mod['bill_requisition'])) echo $arr_mod['bill_requisition']; ?>">
            <a href="<?php echo site_url('admin/reports/bill_requisition'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Bill Requisition</a>
          </li>
          <?php } ?>

          <!-- Meeting Room -->
          <?php if (in_array('99', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <li class="<?php if (!empty($arr_mod['room_msg'])) echo $arr_mod['room_msg']; ?>">
            <a href="<?php echo site_url('admin/room_management/approvals'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Meeting Room
              <?php if (isset($pending_bookings_count) && $pending_bookings_count > 0) { ?>
                <span class="label label-warning pull-right" style="margin-top: 0px;"><?php echo $pending_bookings_count; ?></span>
              <?php } ?>
            </a>
          </li>
          <?php } ?>
          <?php } // End disabled Movement, Bill Requisition, Meeting Room ?>

          <!-- Employees -->
          <?php if (in_array('13', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['emp_active'])) echo $arr_mod['emp_active']; ?>">
              <a href="<?php echo site_url('admin/employees'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Employees</a>
            </li>
            <li>
              <a href="<?php echo site_url('admin/employees/increment_pro_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Increment / Promotion</a>
            </li>
          <?php } ?>

          <!-- HR Settings Submenu -->
          <?php if (in_array('8', $role_resources_ids) || in_array('61', $role_resources_ids) || in_array('400', $role_resources_ids) || in_array('1021', $role_resources_ids) || in_array('3', $role_resources_ids) || in_array('4', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <?php 
            $is_hr_sett_active = (!empty($arr_mod['hr_settings_open']) || !empty($arr_mod['hol_active']) || !empty($arr_mod['off_active']) || !empty($arr_mod['long_ab_active']) || !empty($arr_mod['sch_active']) || !empty($arr_mod['mch_active']) || !empty($arr_mod['team_leads_active']) || !empty($arr_mod['dep_active']) || !empty($arr_mod['des_active']) || !empty($arr_mod['constants_active']) || !empty($arr_mod['allowance_deduct_list']));
          ?>
          <li class="treeview <?php if ($is_hr_sett_active) echo 'active'; ?>">
            <a href="#"> <i class="fa fa-cog"></i> <span>Settings</span>
              <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
            </a>
            <ul class="treeview-menu">
              <?php if (in_array('8', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['hol_active'])) echo $arr_mod['hol_active']; ?>">
                  <a href="<?php echo site_url('admin/timesheet/holidays'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Holiday</a>
                </li>
                <li class="<?php if (!empty($arr_mod['off_active'])) echo $arr_mod['off_active']; ?>">
                  <a href="<?php echo site_url('admin/timesheet/off_day'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Weekend</a>
                </li>
                <?php if (false) { // Disabled Long Day absent penalty setting ?>
                <li class="<?php if (!empty($arr_mod['long_ab_active'])) echo $arr_mod['long_ab_active']; ?>">
                  <a href="<?php echo site_url('admin/timesheet/long_day_absent_setting'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Long Day</a>
                </li>
                <?php } ?>
                <li class="<?php if (!empty($arr_mod['sch_active'])) echo $arr_mod['sch_active']; ?>">
                  <a href="<?php echo site_url('admin/schedules/index'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Schedule</a>
                </li>
                <li class="<?php if (!empty($arr_mod['mch_active'])) echo $arr_mod['mch_active']; ?>">
                  <a href="<?php echo site_url('admin/schedules/shift_manage'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Shift</a>
                </li>
              <?php } ?>
              <?php if (in_array('61', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['constants_active'])) echo $arr_mod['constants_active']; ?>">
                  <a href="<?php echo site_url('admin/settings/constants'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Leave Type</a>
                </li>
              <?php } ?>
              <?php if (in_array('400', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['team_leads_active'])) echo $arr_mod['team_leads_active']; ?>">
                  <a href="<?php echo site_url('admin/employees/set_team_leads'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Team Lead</a>
                </li>
              <?php } ?>
              <?php if (in_array('1021', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['allowance_deduct_list'])) echo $arr_mod['allowance_deduct_list']; ?>">
                  <a href="<?php echo site_url('admin/payroll/allowance_deduct_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Type of Pay</a>
                </li>
              <?php } ?>
              <?php if (in_array('3', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['dep_active'])) echo $arr_mod['dep_active']; ?>">
                  <a href="<?php echo site_url('admin/department'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Department</a>
                </li>
              <?php } ?>
              <?php if (in_array('4', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['des_active'])) echo $arr_mod['des_active']; ?>">
                  <a href="<?php echo site_url('admin/designation'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Designation</a>
                </li>
              <?php } ?>
            </ul>
          </li>
          <?php } ?>

        </ul>
      </li>
    <?php } ?>

    <?php if (false) { // Disabled Accounts, Store & Inventory, Doc Submission ?>
    <!-- 2. Accounts -->
    <?php if (in_array('2000', $role_resources_ids) || in_array('2001', $role_resources_ids) || in_array('2002', $role_resources_ids) || in_array('2003', $role_resources_ids) || in_array('2004', $role_resources_ids) || in_array('2005', $role_resources_ids) || in_array('119', $role_resources_ids) || in_array('44', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
      <li class="treeview <?php if (!empty($arr_mod['account'])) echo $arr_mod['account']; ?>">
        <a href="#"> <i class="fa fa-calculator"></i>
          <span>Accounts</span>
          <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
        </a>
        <ul class="treeview-menu">
          <?php if (in_array('2004', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['petty_cash_active'])) echo $arr_mod['petty_cash_active']; ?>">
              <a href="<?php echo site_url('admin/accounting/petty_cash'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Petty Cash</a>
            </li>
          <?php } ?>
          <?php if (in_array('2001', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <li class="<?php if (!empty($arr_mod['bill_requ_list'])) echo $arr_mod['bill_requ_list']; ?>">
            <a href="<?php echo site_url('admin/timesheet/bill_requ_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Bill Requisition</a>
          </li>
          <?php } ?>
          <?php if (in_array('2001', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['get_payment_active'])) echo $arr_mod['get_payment_active']; ?>">
              <a href="<?php echo site_url('admin/project/get_payment_page'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Bill Collection</a>
            </li>
          <?php } ?>
          <?php if (in_array('2005', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['account_report_active'])) echo $arr_mod['account_report_active']; ?>">
              <a href="<?php echo site_url('admin/accounting/account_report'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Reports</a>
            </li>
          <?php } ?>

          <!-- Accounts Settings Submenu -->
          <?php if (in_array('2003', $role_resources_ids) || in_array('119', $role_resources_ids) || in_array('44', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <li class="treeview <?php if (!empty($arr_mod['account_setting_active'])) echo 'active'; ?>">
            <a href="#"> <i class="fa fa-cog"></i> <span>Settings</span>
              <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
            </a>
            <ul class="treeview-menu">
              <?php if (in_array('2003', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['acc_head_active'])) echo $arr_mod['acc_head_active']; ?>">
                  <a href="<?php echo site_url('admin/settings/account_setting_form'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Head</a>
                </li>
              <?php } ?>
              <?php if (in_array('119', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['hr_clients_active'])) echo $arr_mod['hr_clients_active']; ?>">
                  <a href="<?php echo site_url('admin/clients'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Client</a>
                </li>
              <?php } ?>
              <?php if (in_array('44', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['project_active'])) echo $arr_mod['project_active']; ?>">
                  <a href="<?php echo site_url('admin/project/index'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Project</a>
                </li>
              <?php } ?>
            </ul>
          </li>
          <?php } ?>

          <?php if (in_array('2002', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['out_payment_active'])) echo $arr_mod['out_payment_active']; ?>">
              <a href="<?php echo site_url('admin/accounting/payment_out_page'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Expense</a>
            </li>
          <?php } ?>
        </ul>
      </li>
    <?php } ?>

    <!-- 3. Store & Inventory -->
    <?php if (in_array('1030', $role_resources_ids) || in_array('1033', $role_resources_ids) || in_array('1041', $role_resources_ids) || in_array('1042', $role_resources_ids) || in_array('1043', $role_resources_ids) || in_array('1044', $role_resources_ids) || in_array('1045', $role_resources_ids) || in_array('1046', $role_resources_ids) || in_array('1047', $role_resources_ids) || in_array('1048', $role_resources_ids) || in_array('1070', $role_resources_ids) || in_array('1071', $role_resources_ids) || in_array('1072', $role_resources_ids) || in_array('1074', $role_resources_ids) || in_array('1075', $role_resources_ids) || in_array('1076', $role_resources_ids) || in_array('1080', $role_resources_ids) || in_array('1081', $role_resources_ids) || in_array('1082', $role_resources_ids) || in_array('1083', $role_resources_ids) || in_array('1084', $role_resources_ids) || in_array('1085', $role_resources_ids) || in_array('1100', $role_resources_ids) || in_array('1101', $role_resources_ids) || in_array('1102', $role_resources_ids) || in_array('1103', $role_resources_ids) || in_array('1111', $role_resources_ids) || in_array('1112', $role_resources_ids) || in_array('1113', $role_resources_ids) || in_array('1114', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
      <li class="treeview <?php if (!empty($arr_mod['invtry_open']) || !empty($arr_mod['access_open'])) echo 'active'; ?>">
        <a href="#"> <i class="fa fa-cubes"></i>
          <span>Store & Inventory</span>
          <span class="pull-right-container">
            <?php if ($store_total_count > 0) { ?>
              <span class="badge badge-pill pull-right" style="margin-right: 5px; background:#0bbd22; color:white;"><?php echo $store_total_count; ?></span>
            <?php } ?>
            <i class="fa fa-angle-left pull-right"></i>
          </span>
        </a>
        <ul class="treeview-menu">

          <!-- Store Requisition -->
          <?php if (in_array('1070', $role_resources_ids) || in_array('1071', $role_resources_ids) || in_array('1072', $role_resources_ids) || in_array('1033', $role_resources_ids) || in_array('1074', $role_resources_ids) || in_array('1075', $role_resources_ids) || in_array('1076', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <li class="treeview <?php if (!empty($arr_mod['requi_active'])) echo 'active'; ?>">
            <a href="#"> <i class="fa fa-clipboard"></i> <span>Store Requisition</span>
              <span class="pull-right-container">
                <?php if ($req_total_count > 0) { ?>
                  <span class="badge badge-pill badge-info pull-right" style="margin-right: 5px;"><?php echo $req_total_count; ?></span>
                <?php } ?>
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <?php if (in_array('1071', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['iqcreate_open'])) echo $arr_mod['iqcreate_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/create'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Create</a>
                </li>
              <?php } ?>
              <?php if (in_array('1072', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['iqlist_open'])) echo $arr_mod['iqlist_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/index'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Requisition List</a>
                </li>
              <?php } ?>
              <?php if (in_array('1033', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['iqpending_open'])) echo $arr_mod['iqpending_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/pending_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Pending List
                    <?php if ($req_pending_count > 0) { ?>
                      <span class="badge badge-pill badge-danger pull-right" style="background-color: red !important; color: white !important;"><?php echo $req_pending_count; ?></span>
                    <?php } ?>
                  </a>
                </li>
              <?php } ?>
              <?php if (in_array('1074', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['iqapprove_open'])) echo $arr_mod['iqapprove_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/aproved_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Approved List
                    <?php if ($req_approved_count > 0) { ?>
                      <span class="badge badge-pill pull-right" style="background: green; color: white;"><?php echo $req_approved_count; ?></span>
                    <?php } ?>
                  </a>
                </li>
              <?php } ?>
              <?php if (in_array('1075', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['iqdelivery_open'])) echo $arr_mod['iqdelivery_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/delivery_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Delivered List</a>
                </li>
              <?php } ?>
              <?php if (in_array('1076', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['reject_open'])) echo $arr_mod['reject_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/reject_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Rejected List</a>
                </li>
              <?php } ?>
            </ul>
          </li>
          <?php } ?>

          <!-- Store Purchase -->
          <?php if (in_array('1080', $role_resources_ids) || in_array('1081', $role_resources_ids) || in_array('1082', $role_resources_ids) || in_array('1083', $role_resources_ids) || in_array('1084', $role_resources_ids) || in_array('1085', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <li class="treeview <?php if (!empty($arr_mod['puiqu_active'])) echo 'active'; ?>">
            <a href="#"> <i class="fa fa-shopping-cart"></i> <span>Store Purchase</span>
              <span class="pull-right-container">
                <?php if ($pur_total_count > 0) { ?>
                  <span class="badge badge-pill badge-danger pull-right" style="margin-right: 5px;"><?php echo $pur_total_count; ?></span>
                <?php } ?>
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <?php if (in_array('1081', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['puscreate_open'])) echo $arr_mod['puscreate_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/purchase'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Purchase List</a>
                </li>
              <?php } ?>
              <?php if (in_array('1082', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['puspending_open'])) echo $arr_mod['puspending_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/purchase_panding_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Pending List
                    <?php if ($pur_pending_count > 0) { ?>
                      <span class="badge badge-pill badge-danger pull-right" style="background-color: red !important; color: white !important;"><?php echo $pur_pending_count; ?></span>
                    <?php } ?>
                  </a>
                </li>
              <?php } ?>
              <?php if (in_array('1083', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['pusaproved_open'])) echo $arr_mod['pusaproved_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/purchase_aproved_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Approved List
                    <?php if ($pur_approved_count > 0) { ?>
                      <span class="badge badge-pill pull-right" style="background: green; color: white;"><?php echo $pur_approved_count; ?></span>
                    <?php } ?>
                  </a>
                </li>
              <?php } ?>
              <?php if (in_array('1084', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['pusreceived_open'])) echo $arr_mod['pusreceived_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/purchase_order_received_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Order Received</a>
                </li>
              <?php } ?>
              <?php if (in_array('1085', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['pusreject_open'])) echo $arr_mod['pusreject_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/purchase_reject_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Rejected List</a>
                </li>
              <?php } ?>
            </ul>
          </li>
          <?php } ?>

          <!-- Store Product List -->
          <?php if (in_array('1042', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['product_open'])) echo $arr_mod['product_open']; ?>">
              <a href="<?php echo site_url('admin/inventory/products'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Store Product List</a>
            </li>
          <?php } ?>

          <!-- Low Store Product -->
          <?php if (in_array('1047', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['low_product_list'])) echo $arr_mod['low_product_list']; ?>">
              <a href="<?php echo site_url('admin/inventory/low_product_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Low Store Product</a>
            </li>
          <?php } ?>

          <!-- Store Reports -->
          <?php if (in_array('1033', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['inreport_active'])) echo $arr_mod['inreport_active']; ?>">
              <a href="<?php echo site_url('admin/reports/store_report'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Store Reports</a>
            </li>
          <?php } ?>

          <!-- Store Settings Submenu -->
          <?php if (in_array('1041', $role_resources_ids) || in_array('1046', $role_resources_ids) || in_array('1043', $role_resources_ids) || in_array('1044', $role_resources_ids) || in_array('1045', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <li class="treeview <?php if (!empty($arr_mod['insetting_open'])) echo 'active'; ?>">
            <a href="#"> <i class="fa fa-cog"></i> <span>Store Settings</span>
              <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
            </a>
            <ul class="treeview-menu">
              <?php if (in_array('1041', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['daily_pkg_open'])) echo $arr_mod['daily_pkg_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/daily_pkg'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Requisition Package</a>
                </li>
              <?php } ?>
              <?php if (in_array('1046', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['supplier_open'])) echo $arr_mod['supplier_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/supplier'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Supplier</a>
                </li>
              <?php } ?>
              <?php if (in_array('1043', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['unit_open'])) echo $arr_mod['unit_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/unit'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Units</a>
                </li>
              <?php } ?>
              <?php if (in_array('1044', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['cat_open'])) echo $arr_mod['cat_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/category'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Category</a>
                </li>
              <?php } ?>
              <?php if (in_array('1045', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['subcat_open'])) echo $arr_mod['subcat_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/sub_category'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Sub Category</a>
                </li>
              <?php } ?>
            </ul>
          </li>
          <?php } ?>

          <!-- Inventory Submenu -->
          <?php if (in_array('1100', $role_resources_ids) || in_array('1048', $role_resources_ids) || in_array('1101', $role_resources_ids) || in_array('1102', $role_resources_ids) || in_array('1103', $role_resources_ids) || in_array('1111', $role_resources_ids) || in_array('1112', $role_resources_ids) || in_array('1113', $role_resources_ids) || in_array('1114', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
          <li class="treeview <?php if (!empty($arr_mod['access_open']) || !empty($arr_mod['move_open'])) echo 'active'; ?>">
            <a href="#"> <i class="fa fa-archive"></i> <span>Inventory</span>
              <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
            </a>
            <ul class="treeview-menu">
              <?php if (in_array('1048', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['move_open'])) echo $arr_mod['move_open']; ?>">
                  <a href="<?php echo site_url('admin/inventory/moves'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Device Movements</a>
                </li>
              <?php } ?>
              <?php if (in_array('1102', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['employee_using_device'])) echo $arr_mod['employee_using_device']; ?>">
                  <a href="<?php echo site_url('admin/accessories/employee_using_device'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Emp Using Device</a>
                </li>
                <li class="<?php if (!empty($arr_mod['room_using_device'])) echo $arr_mod['room_using_device']; ?>">
                  <a href="<?php echo site_url('admin/accessories/room_using_device'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Room Device Assign</a>
                </li>
              <?php } ?>
              <?php if (in_array('1101', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['item_active'])) echo $arr_mod['item_active']; ?>">
                  <a href="<?php echo site_url('admin/accessories/index'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Item List</a>
                </li>
              <?php } ?>
              <?php if (in_array('1102', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['item_add_active'])) echo $arr_mod['item_add_active']; ?>">
                  <a href="<?php echo site_url('admin/accessories/item_add'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Item Add</a>
                </li>
              <?php } ?>
              <?php if (in_array('1103', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['acc_repo_active'])) echo $arr_mod['acc_repo_active']; ?>">
                  <a href="<?php echo site_url('admin/accessories/reports'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Reports</a>
                </li>
                <li class="<?php if (!empty($arr_mod['reports_projects_active'])) echo $arr_mod['reports_projects_active']; ?>">
                  <a href="<?php echo site_url('admin/reports/inventory'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Inventory Report</a>
                </li>
              <?php } ?>
              <?php if (in_array('1102', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['room_list_active'])) echo $arr_mod['room_list_active']; ?>">
                  <a href="<?php echo site_url('admin/accessories/room_list'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Room / Lab List</a>
                </li>
              <?php } ?>
              <?php if (in_array('1111', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['category_open'])) echo $arr_mod['category_open']; ?>">
                  <a href="<?php echo site_url('admin/accessories/category'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Category</a>
                </li>
              <?php } ?>
              <?php if (in_array('1112', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['device_open'])) echo $arr_mod['device_open']; ?>">
                  <a href="<?php echo site_url('admin/accessories/device_model'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Device Model</a>
                </li>
              <?php } ?>
              <?php if (in_array('1113', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['number_open'])) echo $arr_mod['number_open']; ?>">
                  <a href="<?php echo site_url('admin/accessories/number_add'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Add Phone Number</a>
                </li>
              <?php } ?>
              <?php if (in_array('1114', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
                <li class="<?php if (!empty($arr_mod['desk_open'])) echo $arr_mod['desk_open']; ?>">
                  <a href="<?php echo site_url('admin/accessories/desk_add'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Add Desk</a>
                </li>
              <?php } ?>
            </ul>
          </li>
          <?php } ?>

        </ul>
      </li>
    <?php } ?>

    <!-- 4. Doc Submission -->
    <?php if ($user_info[0]->user_role_id == 1 || in_array('11001', $role_resources_ids) || in_array('11002', $role_resources_ids) || in_array('11003', $role_resources_ids) || in_array('11004', $role_resources_ids) || in_array('11005', $role_resources_ids) || in_array('11006', $role_resources_ids) || in_array('11007', $role_resources_ids) || in_array('11008', $role_resources_ids)) { ?>
      <li class="treeview <?php if (!empty($arr_mod['doc_submission_open'])) echo $arr_mod['doc_submission_open']; ?>">
        <a href="#"> <i class="fa fa-folder-open-o"></i>
          <span>Doc Submission</span>
          <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
        </a>
        <ul class="treeview-menu">
          <?php if ($user_info[0]->user_role_id == 1 || in_array('11002', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['doc_sub_dashboard_active'])) echo $arr_mod['doc_sub_dashboard_active']; ?>">
              <a href="<?php echo site_url('admin/doc_submission/dashboard'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Dashboard</a>
            </li>
          <?php } ?>
          <?php if ($user_info[0]->user_role_id == 1 || in_array('11008', $role_resources_ids) || in_array('11001', $role_resources_ids)) { ?>
            <?php 
              $is_doc_rep = !empty($arr_mod['doc_sub_doc_type_rep_open']);
              $curr_sub_slug = strtolower($this->uri->segment(4) ?: 'rfp');
            ?>
            <li class="treeview <?php if ($is_doc_rep) echo 'active open'; ?>">
              <a href="#">
                <i class="fa fa-pie-chart"></i> <span>Doc Type Reports</span>
                <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
              </a>
              <ul class="treeview-menu" <?php if ($is_doc_rep) echo 'style="display: block;"'; ?>>
                <li class="<?php if ($is_doc_rep && $curr_sub_slug == 'rfp') echo 'active'; ?>"><a href="<?php echo site_url('admin/doc_submission/doc_type_report/rfp'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> RFP</a></li>
                <li class="<?php if ($is_doc_rep && $curr_sub_slug == 'eoi') echo 'active'; ?>"><a href="<?php echo site_url('admin/doc_submission/doc_type_report/eoi'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> EOI</a></li>
                <li class="<?php if ($is_doc_rep && $curr_sub_slug == 'rfq') echo 'active'; ?>"><a href="<?php echo site_url('admin/doc_submission/doc_type_report/rfq'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> RFQ</a></li>
                <li class="<?php if ($is_doc_rep && $curr_sub_slug == 'tender') echo 'active'; ?>"><a href="<?php echo site_url('admin/doc_submission/doc_type_report/tender'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Tender</a></li>
                <li class="<?php if ($is_doc_rep && $curr_sub_slug == 'egp') echo 'active'; ?>"><a href="<?php echo site_url('admin/doc_submission/doc_type_report/egp'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> e-GP</a></li>
                <li class="<?php if ($is_doc_rep && $curr_sub_slug == 'ui') echo 'active'; ?>"><a href="<?php echo site_url('admin/doc_submission/doc_type_report/ui'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> UI</a></li>
                <li class="<?php if ($is_doc_rep && $curr_sub_slug == 'design') echo 'active'; ?>"><a href="<?php echo site_url('admin/doc_submission/doc_type_report/design'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Design</a></li>
                <li class="<?php if ($is_doc_rep && $curr_sub_slug == 'ui_ux') echo 'active'; ?>"><a href="<?php echo site_url('admin/doc_submission/doc_type_report/ui_ux'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> UI/UX</a></li>
                <li class="<?php if ($is_doc_rep && $curr_sub_slug == 'proposal') echo 'active'; ?>"><a href="<?php echo site_url('admin/doc_submission/doc_type_report/proposal'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Proposal</a></li>
                <li class="<?php if ($is_doc_rep && $curr_sub_slug == 'amc') echo 'active'; ?>"><a href="<?php echo site_url('admin/doc_submission/doc_type_report/amc'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> AMC</a></li>
                <li class="<?php if ($is_doc_rep && $curr_sub_slug == 'general') echo 'active'; ?>"><a href="<?php echo site_url('admin/doc_submission/doc_type_report/general'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> General</a></li>
              </ul>
            </li>
          <?php } ?>
          <?php if ($user_info[0]->user_role_id == 1 || in_array('11003', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['doc_sub_proposal_active'])) echo $arr_mod['doc_sub_proposal_active']; ?>">
              <a href="<?php echo site_url('admin/doc_submission/proposal_tracking'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Tender Notice</a>
            </li>
          <?php } ?>
          <?php if ($user_info[0]->user_role_id == 1 || in_array('11004', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['doc_sub_resource_active'])) echo $arr_mod['doc_sub_resource_active']; ?>">
              <a href="<?php echo site_url('admin/doc_submission/resource_allocation'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Resource Allocation</a>
            </li>
          <?php } ?>
          <?php if ($user_info[0]->user_role_id == 1 || in_array('11005', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['doc_sub_work_progress_active'])) echo $arr_mod['doc_sub_work_progress_active']; ?>">
              <a href="<?php echo site_url('admin/doc_submission/work_progress'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Work Progress</a>
            </li>
          <?php } ?>
          <?php if ($user_info[0]->user_role_id == 1 || in_array('11006', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['doc_sub_communication_active'])) echo $arr_mod['doc_sub_communication_active']; ?>">
              <a href="<?php echo site_url('admin/doc_submission/communication_log'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Work Logs</a>
            </li>
          <?php } ?>
          <?php if ($user_info[0]->user_role_id == 1 || in_array('11007', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['doc_sub_notice_active'])) echo $arr_mod['doc_sub_notice_active']; ?>">
              <a href="<?php echo site_url('admin/doc_submission/notice_management'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Doc & Notice</a>
            </li>
          <?php } ?>
          <?php if ($user_info[0]->user_role_id == 1 || in_array('11008', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['doc_sub_reports_active'])) echo $arr_mod['doc_sub_reports_active']; ?>">
              <a href="<?php echo site_url('admin/doc_submission/advanced_reports'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Reports</a>
            </li>
          <?php } ?>
        </ul>
      </li>
    <?php } ?>
    <?php } // End disabled Accounts, Store & Inventory, Doc Submission ?>

    <?php if (false) { // Disabled Admin Reports ?>
    <!-- 5. Admin Reports -->
    <?php if ($user_info[0]->user_role_id == 1 || in_array('117', $role_resources_ids) || in_array('110', $role_resources_ids)) { ?>
      <li class="<?php if (!empty($arr_mod['admin_report'])) echo $arr_mod['admin_report']; ?>">
        <a href="<?php echo site_url('admin/dynamic_dashboard/admin_report'); ?>"> <i class="fa fa-bar-chart"></i>
          <span>Admin Reports</span>
        </a>
      </li>
    <?php } ?>
    <?php } ?>

    <!-- 6. System -->
    <?php if (in_array('57', $role_resources_ids) || in_array('30', $role_resources_ids) || in_array('60', $role_resources_ids) || in_array('62', $role_resources_ids) || in_array('63', $role_resources_ids) || in_array('89', $role_resources_ids) || $user_info[0]->user_role_id == 1 || $user_info[0]->user_role_id == 2) { ?>
      <?php 
        $is_system_active = empty($arr_mod['constants_active']) && (!empty($arr_mod['system_open']) || !empty($arr_mod['moveplace']) || !empty($arr_mod['roles_active']) || !empty($arr_mod['languages_active']) || !empty($arr_mod['settings_active']) || !empty($arr_mod['db_active']) || !empty($arr_mod['email_template_active']));
      ?>
      <li class="treeview <?php if ($is_system_active) echo 'active'; ?>">
        <a href="#"> <i class="fa fa-cogs"></i>
          <span>System</span>
          <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span>
        </a>
        <ul class="treeview-menu">
          <?php if (false) { // Disabled Move Location ?>
          <?php if ($user_info[0]->user_role_id == 1 || $user_info[0]->user_role_id == 2 || in_array('30', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['moveplace'])) echo $arr_mod['moveplace']; ?>">
              <a href="<?php echo site_url('admin/attendance/moveplace'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Move Location</a>
            </li>
          <?php } ?>
          <?php } ?>
          <?php if ($user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['roles_active'])) echo $arr_mod['roles_active']; ?>">
              <a href="<?php echo site_url('admin/roles'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('xin_role_urole'); ?></a>
            </li>
          <?php } ?>
          <?php if (false) { // Disabled Languages ?>
          <?php if ($system[0]->module_language == 'true') { ?>
            <?php if (in_array('89', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
              <li class="<?php if (!empty($arr_mod['languages_active'])) echo $arr_mod['languages_active']; ?>">
                <a href="<?php echo site_url('admin/languages'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('xin_multi_language'); ?></a>
              </li>
            <?php } ?>
          <?php } ?>
          <?php } ?>
          <?php if (in_array('60', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['settings_active'])) echo $arr_mod['settings_active']; ?>">
              <a href="<?php echo site_url('admin/settings'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('left_settings'); ?></a>
            </li>
          <?php } ?>

          <?php if (false) { ?>
          <!-- Setup Modules (Commented Out) -->
          <?php if (in_array('93', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['modules_active'])) echo $arr_mod['modules_active']; ?>">
              <a href="<?php echo site_url('admin/settings/modules'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('xin_setup_modules'); ?></a>
            </li>
          <?php } ?>

          <!-- Theme Settings (Commented Out) -->
          <?php if (in_array('94', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['theme_active'])) echo $arr_mod['theme_active']; ?>">
              <a href="<?php echo site_url('admin/theme'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('xin_theme_settings'); ?></a>
            </li>
          <?php } ?>

          <!-- Payment Gateway (Commented Out) -->
          <?php if (in_array('118', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['payment_gateway_active'])) echo $arr_mod['payment_gateway_active']; ?>">
              <a href="<?php echo site_url('admin/settings/payment_gateway'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('xin_acc_payment_gateway'); ?></a>
            </li>
          <?php } ?>

          <!-- Constants (Commented Out) -->
          <?php if (in_array('61', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['constants_active'])) echo $arr_mod['constants_active']; ?>">
              <a href="<?php echo site_url('admin/settings/constants'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('left_constants'); ?></a>
            </li>
          <?php } ?>
          <?php } ?>

          <?php if (false) { // Disabled Database Backup & Email Templates ?>
          <?php if (in_array('62', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['db_active'])) echo $arr_mod['db_active']; ?>">
              <a href="<?php echo site_url('admin/settings/database_backup'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('left_db_backup'); ?></a>
            </li>
          <?php } ?>
          <?php if (in_array('63', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
            <li class="<?php if (!empty($arr_mod['email_template_active'])) echo $arr_mod['email_template_active']; ?>">
              <a href="<?php echo site_url('admin/settings/email_template'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('left_email_templates'); ?></a>
            </li>
          <?php } ?>
          <?php } ?>
        </ul>
      </li>
    <?php } ?>
    <?php } ?>
  
    <!-- ========================================================================= -->
    <!-- UNUSED / HIDDEN MENUS BACKUP (CAN BE RE-ENABLED AT ANY TIME IN THE FUTURE) -->
    <!-- ========================================================================= -->
    <?php if (false) { ?>
    <!-- Staff (Old) -->
    <?php if (in_array('13', $role_resources_ids) || in_array('88', $role_resources_ids) || in_array('92', $role_resources_ids) || in_array('22', $role_resources_ids) || in_array('3', $role_resources_ids) || in_array('4', $role_resources_ids) || in_array('23', $role_resources_ids) || in_array('393', $role_resources_ids) || in_array('400', $role_resources_ids) || $user_info[0]->user_role_id == 1) { ?>
      <li class="<?php if (!empty($arr_mod['stff_open'])) echo $arr_mod['stff_open']; ?> treeview"> <a href="#"> <i class="fa fa-user"></i>
          <span><?php echo $this->lang->line('let_staff'); ?></span> <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span> </a>
        <ul class="treeview-menu">
          <?php if (in_array('13', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['emp_active'])) echo $arr_mod['emp_active']; ?>"><a href="<?php echo site_url('admin/employees'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('dashboard_employees'); ?></a></li>
          <?php } ?>
          <?php if (in_array('393', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['custom_fields_active'])) echo $arr_mod['custom_fields_active']; ?>"><a href="<?php echo site_url('admin/custom_fields'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('xin_hrsale_custom_fields'); ?></a></li>
          <?php } ?>
          <?php if (in_array('88', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['hremp_active'])) echo $arr_mod['hremp_active']; ?>"><a href="<?php echo site_url('admin/employees/hr'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('left_employees_directory'); ?></a></li>
          <?php } ?>
          <?php if (in_array('92', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['importemp_active'])) echo $arr_mod['importemp_active']; ?>"><a href="<?php echo site_url('admin/employees/import'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('xin_import_employees'); ?></a></li>
          <?php } ?>
          <?php if (in_array('23', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['emp_ex_active'])) echo $arr_mod['emp_ex_active']; ?>"><a href="<?php echo site_url('admin/employee_exit'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('left_employees_exit'); ?></a></li>
          <?php } ?>
          <?php if (in_array('400', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['team_leads_active'])) echo $arr_mod['team_leads_active']; ?>"><a href="<?php echo site_url('admin/employees/set_team_leads'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> Set Team Lead</a></li>
          <?php } ?>
          <?php if (in_array('22', $role_resources_ids)) { ?>
            <li class="<?php if (!empty($arr_mod['emp_ll_active'])) echo $arr_mod['emp_ll_active']; ?>"><a href="<?php echo site_url('admin/employees_last_login'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('left_employees_last_login'); ?></a></li>
          <?php } ?>
          <?php if (in_array('3', $role_resources_ids)) { ?>
            <li class="sidenav-link <?php if (!empty($arr_mod['dep_active'])) echo $arr_mod['dep_active']; ?>"><a href="<?php echo site_url('admin/department'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('left_department'); ?></a></li>
          <?php } ?>
          <?php if (in_array('4', $role_resources_ids)) { ?>
            <li class="sidenav-link <?php if (!empty($arr_mod['des_active'])) echo $arr_mod['des_active']; ?>"><a href="<?php echo site_url('admin/designation'); ?>"><i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('left_designation'); ?></a></li>
          <?php } ?>
        </ul>
      </li>
    <?php } ?>

    <!-- Quote Manager (Old) -->
    <?php if (in_array('87', $role_resources_ids) || in_array('410', $role_resources_ids) || in_array('415', $role_resources_ids) || in_array('121', $role_resources_ids) || in_array('330', $role_resources_ids)) { ?>
      <li class="<?php if (!empty($arr_mod['hr_quote_manager_open'])) echo $arr_mod['hr_quote_manager_open']; ?> treeview">
        <a href="#"> <i class="fa fa-calendar-plus-o"></i> <span><?php echo $this->lang->line('xin_quote_manager'); ?></span> <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span> </a>
        <ul class="treeview-menu">
          <?php if (in_array('410', $role_resources_ids)) { ?>
            <li class="sidenav-link <?php if (!empty($arr_mod['hr_leads_active'])) echo $arr_mod['hr_leads_active']; ?>"> <a href="<?php echo site_url('admin/leads'); ?>"> <i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('xin_leads'); ?> </a> </li>
          <?php } ?>
          <?php if (in_array('415', $role_resources_ids)) { ?>
            <li class="sidenav-link <?php if (!empty($arr_mod['hr_all_quotes_active'])) echo $arr_mod['hr_all_quotes_active']; ?>"> <a href="<?php echo site_url('admin/quotes'); ?>"> <i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('xin_estimates'); ?> </a> </li>
          <?php } ?>
          <?php if (in_array('121', $role_resources_ids)) { ?>
            <li class="sidenav-link <?php if (!empty($arr_mod['hr_all_inv_active'])) echo $arr_mod['hr_all_inv_active']; ?>"> <a href="<?php echo site_url('admin/invoices/'); ?>"> <i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('xin_invoices_title'); ?> </a> </li>
          <?php } ?>
        </ul>
      </li>
    <?php } ?>

    <!-- Training (Old) -->
    <?php if ($system[0]->module_training == 'true') { ?>
      <?php if (in_array('53', $role_resources_ids) || in_array('54', $role_resources_ids) || in_array('55', $role_resources_ids) || in_array('56', $role_resources_ids)) { ?>
        <li class="<?php if (!empty($arr_mod['training_open'])) echo $arr_mod['training_open']; ?> treeview"> <a href="#"> <i class="fa fa-graduation-cap"></i> <span><?php echo $this->lang->line('left_training'); ?></span> <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span> </a>
          <ul class="treeview-menu">
            <li class="sidenav-link <?php if (!empty($arr_mod['training_active'])) echo $arr_mod['training_active']; ?>"> <a href="<?php echo site_url('admin/training'); ?>"> <i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('left_training_list'); ?> </a> </li>
          </ul>
        </li>
      <?php } ?>
    <?php } ?>

    <!-- Performance (Old) -->
    <?php if ($system[0]->module_performance == 'yes') { ?>
      <?php if (in_array('40', $role_resources_ids) || in_array('41', $role_resources_ids) || in_array('42', $role_resources_ids)) { ?>
        <li class="<?php if (!empty($arr_mod['performance_open'])) echo $arr_mod['performance_open']; ?> treeview"> <a href="#"> <i class="fa fa-cube"></i> <span><?php echo $this->lang->line('left_performance'); ?></span> <span class="pull-right-container"> <i class="fa fa-angle-left pull-right"></i> </span> </a>
          <ul class="treeview-menu">
            <li class="sidenav-link <?php if (!empty($arr_mod['per_indi_active'])) echo $arr_mod['per_indi_active']; ?>"> <a href="<?php echo site_url('admin/performance_indicator'); ?>"> <i class="fa <?php echo $submenuicon; ?>"></i> <?php echo $this->lang->line('left_performance_xindicator'); ?> </a> </li>
          </ul>
        </li>
      <?php } ?>
    <?php } ?>
    <?php } ?>

    <li> &nbsp; </li>
  </ul>
</section>
