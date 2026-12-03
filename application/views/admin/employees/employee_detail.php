
<?php $session = $this->session->userdata('username');?>
<?php $system = $this->Xin_model->read_setting_info(1);?>
<?php
    $eid = $this->uri->segment(4);
    $eresult = $this->Employees_model->read_employee_information($eid);
?>
<?php
    $ar_sc = explode('- ',$system[0]->default_currency_symbol);
    $sc_show = $ar_sc[1];
    $leave_user = $this->Xin_model->read_user_info($eid);
?>
<?php $get_animate = $this->Xin_model->get_content_animate();?>
<?php $leave_categories_ids = explode(',',$leave_categories);?>
<?php $view_companies_ids = explode(',',$view_companies_id);?>
<?php $user_info = $this->Xin_model->read_user_info($session['user_id']);?>
<?php $role_resources_ids = $this->Xin_model->user_role_resource(); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css">
<style>
    #nda_start {
        display: none;
    }

    #nda_end {
        display: none;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="nav-tabs-custom mb-4">
            <ul class="nav nav-tabs">
                <li class="nav-item active"> <a class="nav-link active show" data-toggle="tab"
                        href="#xin_general"><?php echo $this->lang->line('xin_general');?></a> </li>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab"
                        href="#xin_profile_picture"><?php echo $this->lang->line('xin_e_details_profile_picture');?></a>
                </li>
                <?php if(in_array('351',$role_resources_ids)) {?>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab"
                        href="#xin_employee_set_salary"><?php echo $this->lang->line('xin_employee_set_salary');?></a>
                </li>
                <?php }?>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#xin_leaves"><?php echo $this->lang->line('left_leaves');?></a> </li>
                <!-- <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#NDA">NDA</a> </li>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#remarks">Remarks</a> </li>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#salary_review">Salary Review</a> </li> -->
                <li class="nav-item pull-right" style="margin-right: 10px; margin-top: 4px;">
                    <a href="<?php echo site_url('admin/employees/download_profile/' . $eid); ?>" target="_blank" class="btn btn-sm btn-success" style="background:#0F766E; border-color:#0F766E; font-weight:700; border-radius:6px; color:#fff;">
                        <i class="fa fa-download"></i> Download Profile
                    </a>
                </li>
                <!-- <li class="nav-item pull-right" style="margin-right: 10px; margin-top: 4px;">
                    <a href="<?php echo site_url('admin/reports/employee_lifecycle_view/' . $eid); ?>" target="_blank" class="btn btn-sm btn-primary" style="background:#0177bc; border-color:#0177bc; font-weight:700; border-radius:6px;">
                        <i class="fa fa-eye"></i> Employee Lifecycle Report
                    </a>
                </li> -->
            </ul>
            <div class="tab-content">
                <div class="tab-pane <?php echo $get_animate;?> active" id="xin_general">
                    <div class="card-body">
                        <div class="card overflow-hidden">
                            <div class="row no-gutters row-bordered row-border-light">
                                <div class="col-md-3 pt-0">
                                    <div class="list-group list-group-flush account-settings-links">
                                        <a class="list-group-item list-group-item-action  nav-tabs-link active"
                                            data-toggle="list" href="javascript:void(0);" data-profile="1"
                                            data-profile-block="user_basic_info" aria-expanded="true"
                                            id="user_profile_1"><?php echo $this->lang->line('xin_e_details_basic');?></a>
                                        <a class="list-group-item list-group-item-action nav-tabs-link"
                                            data-toggle="list" href="javascript:void(0);" data-profile="3"
                                            data-profile-block="contacts" aria-expanded="true"
                                            id="user_profile_3"><?php echo $this->lang->line('xin_employee_emergency_contacts');?></a>
                                        <!-- <a class="list-group-item list-group-item-action nav-tabs-link"
                                            data-toggle="list" href="javascript:void(0);" data-profile="4"
                                            data-profile-block="social-networking" aria-expanded="true"
                                            id="user_profile_4"><?php echo $this->lang->line('xin_e_details_social');?></a> -->
                                        <a class="list-group-item list-group-item-action nav-tabs-link"
                                            data-toggle="list" href="javascript:void(0);" data-profile="5"
                                            data-profile-block="documents" aria-expanded="true"
                                            id="user_profile_5"><?php echo $this->lang->line('xin_e_details_document');?></a>
                                        <!-- <a class="list-group-item list-group-item-action nav-tabs-link"
                                            data-toggle="list" href="javascript:void(0);" data-profile="6"
                                            data-profile-block="qualification" aria-expanded="true"
                                            id="user_profile_6"><?php echo $this->lang->line('xin_e_details_qualification');?></a> -->
                                        <a class="list-group-item list-group-item-action nav-tabs-link"
                                            data-toggle="list" href="javascript:void(0);" data-profile="8"
                                            data-profile-block="bank-account" aria-expanded="true"
                                            id="user_profile_8"><?php echo $this->lang->line('xin_e_details_baccount');?></a>
                                        <a class="list-group-item list-group-item-action nav-tabs-link"
                                            data-toggle="list" href="javascript:void(0);" data-profile="9"
                                            data-profile-block="change-password" aria-expanded="true"
                                            id="user_profile_9"><?php echo $this->lang->line('xin_e_details_cpassword');?></a>
                                        <!-- <a class="list-group-item list-group-item-action nav-tabs-link"
                                            data-toggle="list" href="javascript:void(0);" data-profile="13"
                                            data-profile-block="contract" aria-expanded="true" id="user_profile_13">
                                            <?php echo $this->lang->line('xin_e_details_contract');?> </a>
                                        <a class="list-group-item list-group-item-action nav-tabs-link"
                                            data-toggle="list" href="javascript:void(0);" data-profile="14"
                                            data-profile-block="emp_info_form" aria-expanded="true" id="user_profile_14">
                                            Employee Information Form </a> -->
                                    </div>
                                </div>

                                <div class="col-md-9">
                                    <div class="tab-content">
                                        <div class="tab-pane active current-tab <?php echo $get_animate;?>"
                                            id="user_basic_info">
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <?php echo $this->lang->line('xin_e_details_basic_info');?> </h3>
                                            </div>
                                            <div class="box-body">
                                                <?php $attributes = array('name' => 'basic_info', 'id' => 'basic_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('user_id' => $user_id, 'u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open_multipart('admin/employees/basic_info', $attributes, $hidden);?>
                                                <div class="bg-white">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label
                                                                    for="first_name"><?php echo $this->lang->line('xin_employee_first_name');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input class="form-control"
                                                                    placeholder="<?php echo $this->lang->line('xin_employee_first_name');?>"
                                                                    name="first_name" type="text"
                                                                    value="<?php echo $first_name;?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="last_name"
                                                                    class="control-label"><?php echo $this->lang->line('xin_employee_last_name');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input class="form-control"
                                                                    placeholder="<?php echo $this->lang->line('xin_employee_last_name');?>"
                                                                    name="last_name" type="text"
                                                                    value="<?php echo $last_name;?>">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- employee id, proxi id, username, email -->
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label
                                                                    for="employee_id"><?php echo $this->lang->line('dashboard_employee_id');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input class="form-control"
                                                                    placeholder="<?php echo $this->lang->line('dashboard_employee_id');?>"
                                                                    name="employee_id" type="text"
                                                                    value="<?php echo $employee_id;?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <div class="form-group">
                                                                <label for="employee_id">Proxi ID<i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input id="proxi_id" class="form-control"
                                                                    placeholder="Proxi ID" name="proxi_id" type="text"
                                                                    value="<?php echo $proxi_id?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label
                                                                    for="username"><?php echo $this->lang->line('dashboard_username');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input class="form-control"
                                                                    placeholder="<?php echo $this->lang->line('dashboard_username');?>"
                                                                    name="username" type="text"
                                                                    value="<?php echo $username;?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="email"
                                                                    class="control-label"><?php echo $this->lang->line('dashboard_email');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input class="form-control"
                                                                    placeholder="<?php echo $this->lang->line('dashboard_email');?>"
                                                                    name="email" type="text"
                                                                    value="<?php echo $email;?>">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <?php $colmd=4;
                                                        if($system[0]->is_active_sub_departments=='yes'){
                                                            $colmd=4;
                                                            $is_id= 'aj_subdepartments';
                                                        } else {
                                                            $colmd=4;
                                                            $is_id= 'is_aj_subdepartments';
                                                        }
                                                    ?>

                                                    <?php $el_result = $this->Department_model->ajax_company_location_information($company_id);?>
                                                    <?php $eall_departments = $this->Department_model->ajax_location_departments_information($location_id);?>

                                                    <?php if($system[0]->is_active_sub_departments=='yes'){?>
                                                    <?php $eall_designations = $this->Designation_model->ajax_designation_information($sub_department_id);?>
                                                    <?php } else {?>
                                                    <?php $eall_designations = $this->Designation_model->ajax_is_designation_information($department_id);?>
                                                    <?php } ?>

                                                    <!-- Department, Designation, role -->
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group" id="department_ajax">
                                                                <label
                                                                    for="department"><?php echo $this->lang->line('xin_employee_department');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <select class="form-control" name="department_id"
                                                                    id="<?php echo $is_id;?>" data-plugin="select_hrm"
                                                                    data-placeholder="<?php echo $this->lang->line('xin_employee_department');?>">
                                                                    <option value=""></option>
                                                                    <?php foreach($eall_departments as $department) {?>
                                                                    <option
                                                                        value="<?php echo $department->department_id?>"
                                                                        <?php if($department_id==$department->department_id):?>
                                                                        selected <?php endif;?>>
                                                                        <?php echo $department->department_name?>
                                                                    </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <input type="hidden" name="subdepartment_id" value="0" />

                                                        <div class="col-md-4">
                                                            <div class="form-group" id="designation_ajax">
                                                                <label
                                                                    for="designation"><?php echo $this->lang->line('xin_designation');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <select class="form-control" name="designation_id"
                                                                    data-plugin="select_hrm"
                                                                    data-placeholder="<?php echo $this->lang->line('xin_designation');?>">
                                                                    <option value=""></option>
                                                                    <?php foreach($eall_designations as $designation) {?>
                                                                    <option
                                                                        value="<?php echo $designation->designation_id?>"
                                                                        <?php if($designation_id==$designation->designation_id):?>
                                                                        selected <?php endif;?>>
                                                                        <?php echo $designation->designation_name?>
                                                                    </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="role">
                                                                    <?php echo $this->lang->line('xin_employee_role');?> <i class="hrsale-asterisk"><span style="color:red">*</span></i>
                                                                </label>
                                                                <select class="form-control" name="role" data-plugin="select_hrm" data-placeholder="<?php echo $this->lang->line('xin_employee_role');?>">
                                                                    <option value=""></option>
                                                                    <?php foreach($all_user_roles as $role) {?>
                                                                        <?php if($user_info[0]->user_role_id == 1){ ?>
                                                                        <option value="<?php echo $role->role_id?>"
                                                                            <?php if($user_role_id==$role->role_id):?>
                                                                            selected <?php endif;?>>
                                                                            <?php echo $role->role_name?></option>
                                                                        <?php } else { ?>
                                                                            <?php if(!in_array($role->role_id, array(1,2,6,7))){ ?>
                                                                            <option value="<?php echo $role->role_id?>"
                                                                                <?php if($user_role_id==$role->role_id):?>
                                                                                selected <?php endif;?>>
                                                                                <?php echo $role->role_name?></option>
                                                                        <?php } } ?>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">

                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="date_of_joining"
                                                                    class="control-label"><?php echo $this->lang->line('xin_employee_doj');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input class="form-control date" readonly
                                                                    placeholder="<?php echo $this->lang->line('xin_employee_doj');?>"
                                                                    autocomplete="off" name="date_of_joining"
                                                                    type="text" value="<?php echo $date_of_joining;?>">
                                                            </div>
                                                        </div>

                                                        <input type="hidden" name="company_id"
                                                            value="<?php echo $company_id?>">
                                                        <input type="hidden" name="location_id"
                                                            value="<?php echo $location_id?>">

                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="probation">Next Incre/Prob Date<i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input class="form-control date"
                                                                    placeholder="<?php echo $this->lang->line('xin_contact_number');?>"
                                                                    name="notify_incre_prob" autocomplete="off"
                                                                    type="text"
                                                                    value="<?php echo $notify_incre_prob;?>">
                                                            </div>
                                                        </div>

                                                        <?php if($session['role_id'] == 1){ ?>
                                                        <div class="col-md-3" id="status">
                                                            <div class="form-group">
                                                                <label > Status<i class="hrsale-asterisk"><span style="color:red">*</span></i></label>
                                                                <select name="status" id="status" class="form-control" >
                                                                    <option value="" >-- Select Status --</option>
                                                                    <option value="4" <?php echo ($status == 4)? "selected":"";?>> Internship </option>
                                                                    <option value="5" <?php echo ($status == 5)? "selected":"";?>> Probation </option>
                                                                    <option value="1" <?php echo ($status == 1)? "selected":"";?>> Regular </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <input type="hidden" name="floor_status" value="<?php echo $floor_status;?>">
                                                        <?php } else { ?>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="floor_status">Floor Set<i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <select name="floor_status" id="floor_status"
                                                                    class="form-control">
                                                                    <option>-- Select Floor --</option>
                                                                    <option value="3" <?php echo ($floor_status == 3)? "selected":"";?>> 3 <sup>rd</sup></option>
                                                                    <option value="5" <?php echo ($floor_status == 5)? "selected":"";?>> 5 <sup>th</sup></option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <?php } ?>

                                                        <input type="hidden" name="team_type" value="<?php echo htmlspecialchars((string)$team_type, ENT_QUOTES, 'UTF-8'); ?>">
                                                        <!-- <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="team_type">Team Type</label>
                                                                <select class="form-control" name="team_type">
                                                                    <option value="primary" <?php if($team_type=='primary'):?> selected <?php endif;?>>Primary</option>
                                                                    <option value="sales" <?php if($team_type=='sales'):?> selected <?php endif;?>>Sales</option>
                                                                </select>
                                                            </div>
                                                        </div> -->

                                                    </div>


                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="office_shift_id"
                                                                    class="control-label"><?php echo $this->lang->line('xin_employee_office_shift');?></label>
                                                                <select class="form-control" name="office_shift_id"
                                                                    data-plugin="select_hrm"
                                                                    data-placeholder="<?php echo $this->lang->line('xin_employee_office_shift');?>">
                                                                    <?php foreach($all_office_shifts as $shift) {?>
                                                                    <option value="<?php echo $shift->office_shift_id?>"
                                                                        <?php if($office_shift_id == $shift->office_shift_id):?>
                                                                        selected="selected" <?php endif; ?>>
                                                                        <?php echo $shift->shift_name?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="gender"
                                                                    class="control-label"><?php echo $this->lang->line('xin_employee_gender');?></label>
                                                                <select class="form-control" name="gender"
                                                                    data-plugin="select_hrm"
                                                                    data-placeholder="<?php echo $this->lang->line('xin_employee_gender');?>">
                                                                    <option value="Male" <?php if($gender=='Male'):?>
                                                                        selected <?php endif; ?>>Male</option>
                                                                    <option value="Female"
                                                                        <?php if($gender=='Female'):?> selected
                                                                        <?php endif; ?>>Female</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="marital_status"
                                                                    class="control-label"><?php echo $this->lang->line('xin_employee_mstatus');?></label>
                                                                <select class="form-control" name="marital_status"
                                                                    data-plugin="select_hrm"
                                                                    data-placeholder="<?php echo $this->lang->line('xin_employee_mstatus');?>">
                                                                    <option value=""></option>
                                                                    <option value="Single"
                                                                        <?php if(strtolower($marital_status)=='single' || $marital_status=='1'):?> selected
                                                                        <?php endif; ?>>
                                                                        <?php echo $this->lang->line('xin_status_single');?>
                                                                    </option>
                                                                    <option value="Married"
                                                                        <?php if(strtolower($marital_status)=='married' || $marital_status=='2'):?> selected
                                                                        <?php endif; ?>>
                                                                        <?php echo $this->lang->line('xin_status_married');?>
                                                                    </option>
                                                                    <option value="Widowed"
                                                                        <?php if(strtolower($marital_status)=='widowed' || $marital_status=='3'):?> selected
                                                                        <?php endif; ?>>
                                                                        <?php echo $this->lang->line('xin_status_widowed');?>
                                                                    </option>
                                                                    <option value="Divorced or Separated"
                                                                        <?php if(strtolower($marital_status)=='divorced or separated' || strtolower($marital_status)=='divorced' || $marital_status=='4'):?>
                                                                        selected <?php endif; ?>>
                                                                        <?php echo $this->lang->line('xin_status_divorced_separated');?>
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="contact_no"
                                                                    class="control-label"><?php echo $this->lang->line('xin_contact_number');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input class="form-control"
                                                                    placeholder="<?php echo $this->lang->line('xin_contact_number');?>"
                                                                    name="contact_no" type="text"
                                                                    value="<?php echo $contact_no;?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="is_active" class="control-label">active
                                                                    status</label>
                                                                <select class="form-control" name="is_active"
                                                                    data-plugin="select_hrm"
                                                                    data-placeholder="<?php echo $this->lang->line('dashboard_xin_status');?>">
                                                                    <option value="0" <?php if($is_active=='0'):?>
                                                                        selected <?php endif; ?>>
                                                                        <?php echo $this->lang->line('xin_employees_inactive');?>
                                                                    </option>
                                                                    <option value="1" <?php if($is_active=='1'):?>
                                                                        selected <?php endif; ?>>
                                                                        <?php echo $this->lang->line('xin_employees_active');?>
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="date_of_leaving"
                                                                    class="control-label"><?php echo $this->lang->line('xin_employee_dol');?></label>
                                                                <input class="form-control date" readonly
                                                                    placeholder="<?php echo $this->lang->line('xin_employee_dol');?>"
                                                                    name="date_of_leaving" type="text"
                                                                    value="<?php echo $date_of_leaving;?>">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label
                                                                    for="date_of_birth"><?php echo $this->lang->line('xin_employee_dob');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input class="form-control date" readonly
                                                                    placeholder="<?php echo $this->lang->line('xin_employee_dob');?>"
                                                                    name="date_of_birth" type="text"
                                                                    value="<?php echo $date_of_birth;?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label
                                                                    for="xin_hr_leave_cat"><?php echo $this->lang->line('xin_hr_leave_cat');?></label>
                                                                <input type="hidden" name="leave_categories[]"
                                                                    value="0" />
                                                                <select multiple="multiple" class="form-control"
                                                                    name="leave_categories[]" data-plugin="select_hrm"
                                                                    data-placeholder="<?php echo $this->lang->line('xin_hr_leave_cat');?>">
                                                                    <?php foreach($all_leave_types as $leave_type) {?>
                                                                    <option
                                                                        value="<?php echo $leave_type->leave_type_id?>"
                                                                        <?php if(isset($_GET)) { if(in_array($leave_type->leave_type_id,$leave_categories_ids)):?>
                                                                        selected <?php endif; }?>>
                                                                        <?php echo $leave_type->type_name?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="email" class="control-label">Give
                                                                    Letter</label>
                                                                <select class="form-control" name="letter_status"
                                                                    data-plugin="select_hrm">
                                                                    <option value="0"
                                                                        <?php echo ($letter_status == 0) ? 'selected' : ''; ?>>
                                                                        No</option>
                                                                    <option value="1"
                                                                        <?php echo ($letter_status == 1) ? 'selected' : ''; ?>>
                                                                        Yes</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="row">
                                                        <?php $ethnicity_type = $this->Xin_model->get_ethnicity_type();?>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="address">Present Address</label>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Present Address" name="address"
                                                                    value="<?php echo $address;?>" />
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="address">Permanent Address</label>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Permanent Address" name="per_address"
                                                                    value="<?php echo $per_address;?>" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="address">User PC Password</label>
                                                                <input type="text" class="form-control"
                                                                    placeholder="User PC password" name="user_password"
                                                                    value="<?php echo $user_password;?>" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php $module_attributes = $this->Custom_fields_model->all_hrsale_module_attributes();?>
                                                <div class="row">
                                                    <?php foreach($module_attributes as $mattribute):?>
                                                    <?php $attribute_info = $this->Custom_fields_model->get_employee_custom_data($user_id,$mattribute->custom_field_id);?>
                                                    <?php
                                                        if(!is_null($attribute_info)){
                                                            $attr_val = $attribute_info->attribute_value;
                                                        } else {
                                                            $attr_val = '';
                                                        }
                                                    ?>
                                                    <?php if($mattribute->attribute_type == 'date'){?>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="<?php echo $mattribute->attribute;?>"><?php echo $mattribute->attribute_label;?></label>
                                                            <input class="form-control date"
                                                                placeholder="<?php echo $mattribute->attribute_label;?>"
                                                                name="<?php echo $mattribute->attribute;?>" type="text"
                                                                value="<?php echo $attr_val;?>">
                                                        </div>
                                                    </div>
                                                    <?php } else if($mattribute->attribute_type == 'select'){?>
                                                    <div class="col-md-4">
                                                        <?php $iselc_val = $this->Custom_fields_model->get_attribute_selection_values($mattribute->custom_field_id);?>
                                                        <div class="form-group">
                                                            <label
                                                                for="<?php echo $mattribute->attribute;?>"><?php echo $mattribute->attribute_label;?></label>
                                                            <select class="form-control"
                                                                name="<?php echo $mattribute->attribute;?>"
                                                                data-plugin="select_hrm"
                                                                data-placeholder="<?php echo $mattribute->attribute_label;?>">
                                                                <?php foreach($iselc_val as $selc_val) {?>
                                                                <option
                                                                    value="<?php echo $selc_val->attributes_select_value_id?>"
                                                                    <?php if(isset($attribute_info->attribute_value)) {if($attribute_info->attribute_value==$selc_val->attributes_select_value_id):?>
                                                                    selected="selected" <?php endif; }?>>
                                                                    <?php echo $selc_val->select_label?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <?php } else if($mattribute->attribute_type == 'multiselect'){?>
                                                    <?php $multiselect_values = explode(',',$attribute_info->attribute_value);?>
                                                    <div class="col-md-4">
                                                        <?php $imulti_selc_val = $this->Custom_fields_model->get_attribute_selection_values($mattribute->custom_field_id);?>
                                                        <div class="form-group">
                                                            <label
                                                                for="<?php echo $mattribute->attribute;?>"><?php echo $mattribute->attribute_label;?></label>
                                                            <select multiple="multiple" class="form-control"
                                                                name="<?php echo $mattribute->attribute;?>[]"
                                                                data-plugin="select_hrm"
                                                                data-placeholder="<?php echo $mattribute->attribute_label;?>">
                                                                <?php foreach($imulti_selc_val as $multi_selc_val) {?>
                                                                <option
                                                                    value="<?php echo $multi_selc_val->attributes_select_value_id?>"
                                                                    <?php if(in_array($multi_selc_val->attributes_select_value_id,$multiselect_values)):?>
                                                                    selected <?php endif;?>>
                                                                    <?php echo $multi_selc_val->select_label?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <?php } else if($mattribute->attribute_type == 'textarea'){?>
                                                    <div class="col-md-8">
                                                        <div class="form-group">
                                                            <label
                                                                for="<?php echo $mattribute->attribute;?>"><?php echo $mattribute->attribute_label;?></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $mattribute->attribute_label;?>"
                                                                name="<?php echo $mattribute->attribute;?>" type="text"
                                                                value="<?php echo $attr_val;?>">
                                                        </div>
                                                    </div>
                                                    <?php } else if($mattribute->attribute_type == 'fileupload'){?>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="<?php echo $mattribute->attribute;?>"><?php echo $mattribute->attribute_label;?>
                                                                <?php if($attr_val!=''):?><a
                                                                    href="<?php echo site_url('admin/download');?>?type=custom_files&filename=<?php echo $attr_val;?>"><?php echo $this->lang->line('xin_download');?></a>
                                                                <?php endif;?>
                                                            </label>
                                                            <input class="form-control-file"
                                                                name="<?php echo $mattribute->attribute;?>" type="file">
                                                        </div>
                                                    </div>
                                                    <?php } else { ?>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="<?php echo $mattribute->attribute;?>"><?php echo $mattribute->attribute_label;?></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $mattribute->attribute_label;?>"
                                                                name="<?php echo $mattribute->attribute;?>" type="text"
                                                                value="<?php echo $attr_val;?>">
                                                        </div>
                                                    </div>
                                                    <?php }	?>
                                                    <?php endforeach;?>
                                                </div>
                                                <div class="form-actions box-footer">
                                                    <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                </div>
                                            </div>
                                            <?php echo form_close(); ?>
                                        </div>



                                        <div class="tab-pane current-tab <?php echo $get_animate;?>" id="immigration"
                                            style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_assigned_immigration');?>
                                                        <?php echo $this->lang->line('xin_records');?> </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_imgdocument" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_document');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_issue_date');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_expiry_date');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_issued_by');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_eligible_review_date');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new');?>
                                                    <?php echo $this->lang->line('xin_employee_immigration');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'immigration_info', 'id' => 'immigration_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('user_id' => $user_id, 'u_document_info' => 'UPDATE');?>
                                                <?php echo form_open_multipart('admin/employees/immigration_info', $attributes, $hidden);?>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="relation"><?php echo $this->lang->line('xin_e_details_document');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <select name="document_type_id" id="document_type_id"
                                                                class="form-control" data-plugin="select_hrm"
                                                                data-placeholder="<?php echo $this->lang->line('xin_e_details_choose_dtype');?>">
                                                                <option value=""></option>
                                                                <?php foreach($all_document_types as $document_type) {?>
                                                                <option
                                                                    value="<?php echo $document_type->document_type_id;?>">
                                                                    <?php echo $document_type->document_type;?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="document_number"
                                                                class="control-label"><?php echo $this->lang->line('xin_employee_document_number');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_employee_document_number');?>"
                                                                name="document_number" type="text">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="issue_date"
                                                                class="control-label"><?php echo $this->lang->line('xin_issue_date');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control date" readonly="readonly"
                                                                placeholder="Issue Date" name="issue_date" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="expiry_date"
                                                                class="control-label"><?php echo $this->lang->line('xin_e_details_doe');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control date" readonly="readonly"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_doe');?>"
                                                                name="expiry_date" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <fieldset class="form-group">
                                                                <label
                                                                    for="logo"><?php echo $this->lang->line('xin_e_details_document_file');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input type="file" class="form-control-file"
                                                                    id="p_file2" name="document_file">
                                                                <small><?php echo $this->lang->line('xin_e_details_d_type_file');?></small>
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="eligible_review_date"
                                                                class="control-label"><?php echo $this->lang->line('xin_eligible_review_date');?></label>
                                                            <input class="form-control date" readonly="readonly"
                                                                placeholder="<?php echo $this->lang->line('xin_eligible_review_date');?>"
                                                                name="eligible_review_date" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="send_mail"><?php echo $this->lang->line('xin_country');?></label>
                                                            <select class="form-control" name="country"
                                                                data-plugin="select_hrm"
                                                                data-placeholder="<?php echo $this->lang->line('xin_country');?>">
                                                                <option value="">
                                                                    <?php echo $this->lang->line('xin_select_one');?>
                                                                </option>
                                                                <?php foreach($all_countries as $scountry) {?>
                                                                <option value="<?php echo $scountry->country_id;?>">
                                                                    <?php echo $scountry->country_name;?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>
                                        <div class="tab-pane current-tab <?php echo $get_animate;?>" id="contacts"
                                            style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('xin_e_details_contacts');?> </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_contact" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_employees_full_name');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_relation');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('dashboard_email');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_mobile');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new');?>
                                                    <?php echo $this->lang->line('xin_e_details_contact');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'contact_info', 'id' => 'contact_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'ADD');?>
                                                <?php echo form_open('admin/employees/contact_info', $attributes, $hidden);?>
                                                <?php
                                                          $data_usr1 = array(
                                                            'type'  => 'hidden',
                                                            'name'  => 'user_id',
                                                            'id'    => 'user_id',
                                                            'value' => $user_id,
                                                        );
                                                        echo form_input($data_usr1);
                                                        ?>
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <label
                                                                for="relation"><?php echo $this->lang->line('xin_e_details_relation');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <select class="form-control" name="relation"
                                                                data-plugin="select_hrm"
                                                                data-placeholder="<?php echo $this->lang->line('xin_select_one');?>">
                                                                <option value="">
                                                                    <?php echo $this->lang->line('xin_select_one');?>
                                                                </option>
                                                                <option value="Self">
                                                                    <?php echo $this->lang->line('xin_self');?></option>
                                                                <option value="Parent">
                                                                    <?php echo $this->lang->line('xin_parent');?>
                                                                </option>
                                                                <option value="Spouse">
                                                                    <?php echo $this->lang->line('xin_spouse');?>
                                                                </option>
                                                                <option value="Child">
                                                                    <?php echo $this->lang->line('xin_child');?>
                                                                </option>
                                                                <option value="Sibling">
                                                                    <?php echo $this->lang->line('xin_sibling');?>
                                                                </option>
                                                                <option value="In Laws">
                                                                    <?php echo $this->lang->line('xin_in_laws');?>
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="form-group">
                                                            <label for="work_email"
                                                                class="control-label"><?php echo $this->lang->line('dashboard_email');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_work');?>"
                                                                name="work_email" type="text">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <label>
                                                                <input type="checkbox" class="minimal" value="1"
                                                                    id="is_primary" name="is_primary">
                                                                <?php echo $this->lang->line('xin_e_details_pcontact');?></span>
                                                            </label>
                                                            &nbsp;
                                                            <label>
                                                                <input type="checkbox" class="minimal" value="1"
                                                                    id="is_dependent" name="is_dependent">
                                                                <?php echo $this->lang->line('xin_e_details_dependent');?></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="form-group">
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_personal');?>"
                                                                name="personal_email" type="text">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <label for="name"
                                                                class="control-label"><?php echo $this->lang->line('xin_name');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_name');?>"
                                                                name="contact_name" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="form-group" id="designation_ajax">
                                                            <label for="address_1"
                                                                class="control-label"><?php echo $this->lang->line('xin_address');?></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_address_1');?>"
                                                                name="address_1" type="text">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <label
                                                                for="work_phone"><?php echo $this->lang->line('xin_phone');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <div class="row">
                                                                <div class="col-md-8">
                                                                    <input class="form-control"
                                                                        placeholder="<?php echo $this->lang->line('xin_e_details_work');?>"
                                                                        name="work_phone" type="text">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <input class="form-control"
                                                                        placeholder="<?php echo $this->lang->line('xin_e_details_phone_ext');?>"
                                                                        name="work_phone_extension" type="text">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="form-group">
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_address_2');?>"
                                                                name="address_2" type="text">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_mobile');?>"
                                                                name="mobile_phone" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="form-group">
                                                            <div class="row">
                                                                <div class="col-md-5">
                                                                    <input class="form-control"
                                                                        placeholder="<?php echo $this->lang->line('xin_city');?>"
                                                                        name="city" type="text">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <input class="form-control"
                                                                        placeholder="<?php echo $this->lang->line('xin_state');?>"
                                                                        name="state" type="text">
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <input class="form-control"
                                                                        placeholder="<?php echo $this->lang->line('xin_zipcode');?>"
                                                                        name="zipcode" type="text">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <div class="form-group">
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_home');?>"
                                                                name="home_phone" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="form-group">
                                                            <select name="country" id="select2-demo-6"
                                                                class="form-control" data-plugin="select_hrm"
                                                                data-placeholder="<?php echo $this->lang->line('xin_country');?>">
                                                                <option value=""></option>
                                                                <?php foreach($all_countries as $country) {?>
                                                                <option value="<?php echo $country->country_id;?>">
                                                                    <?php echo $country->country_name;?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-actions box-footer">
                                                    <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>
                                        <div class="tab-pane current-tab <?php echo $get_animate;?>" id="documents"
                                            style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('xin_e_details_documents');?> </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_document" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_dtype');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('dashboard_xin_title');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_notifyemail');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_doe');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new');?>
                                                    <?php echo $this->lang->line('xin_e_details_document');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'document_info', 'id' => 'document_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_document_info' => 'UPDATE');?>
                                                <?php echo form_open_multipart('admin/employees/document_info', $attributes, $hidden);?>
                                                <?php
                                                          $data_usr2 = array(
                                                            'type'  => 'hidden',
                                                            'name'  => 'user_id',
                                                            'value' => $user_id,
                                                        );
                                                        echo form_input($data_usr2);
                                                        ?>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="relation"><?php echo $this->lang->line('xin_e_details_dtype');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <select name="document_type_id" id="document_type_id"
                                                                class="form-control" data-plugin="select_hrm"
                                                                data-placeholder="<?php echo $this->lang->line('xin_e_details_choose_dtype');?>">
                                                                <option value=""></option>
                                                                <?php foreach($all_document_types as $document_type) {?>
                                                                <option
                                                                    value="<?php echo $document_type->document_type_id;?>">
                                                                    <?php echo $document_type->document_type;?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6" >
                                                        <div class="form-group">
                                                            <label for="date_of_expiry"
                                                                class="control-label"><?php echo $this->lang->line('xin_e_details_doe');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control date" readonly
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_doe');?>"
                                                                name="date_of_expiry" type="text">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6" style="display:none;">
                                                        <div class="form-group">
                                                            <label for="title"
                                                                class="control-label"><?php echo $this->lang->line('xin_e_details_dtitle');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_dtitle');?>"
                                                                name="title" value="no title" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="email"
                                                                class="control-label"><?php echo $this->lang->line('xin_e_details_notifyemail');?></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_notifyemail');?>"
                                                                name="email" type="email">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6" style="display:none;">
                                                        <div class="form-group">
                                                            <label for="description"
                                                                class="control-label"><?php echo $this->lang->line('xin_description');?></label>
                                                            <textarea class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_description');?>"
                                                                data-show-counter="1" data-limit="300"
                                                                name="description" cols="30" rows="3"
                                                                id="d_description"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <fieldset class="form-group">
                                                                <label
                                                                    for="logo"><?php echo $this->lang->line('xin_e_details_document_file');?></label>
                                                                <input type="file" class="form-control-file"
                                                                    id="document_file" name="document_file">
                                                                <small><?php echo $this->lang->line('xin_e_details_d_type_file');?></small>
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="send_mail"><?php echo $this->lang->line('xin_e_details_send_notifyemail');?></label>
                                                            <select name="send_mail" id="send_mail" class="form-control"
                                                                data-plugin="select_hrm">
                                                                <option value="1">
                                                                    <?php echo $this->lang->line('xin_yes');?></option>
                                                                <option value="2">
                                                                    <?php echo $this->lang->line('xin_no');?></option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>
                                        <div class="tab-pane current-tab <?php echo $get_animate;?>" id="qualification"
                                            style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('xin_e_details_qualification');?>
                                                    </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_qualification" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_inst_name');?>
                                                                    </th>
                                                                    <th> Passing Year
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_edu_level');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new');?>
                                                    <?php echo $this->lang->line('xin_e_details_qualification');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'qualification_info', 'id' => 'qualification_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/qualification_info', $attributes, $hidden);?>
                                                <?php
                                                      $data_usr3 = array(
                                                        'type'  => 'hidden',
                                                        'name'  => 'user_id',
                                                        'value' => $user_id,
                                                    );
                                                    echo form_input($data_usr3);
                                                    ?>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="name"><?php echo $this->lang->line('xin_e_details_inst_name');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_inst_name');?>"
                                                                name="name" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="education_level"
                                                                class="control-label"><?php echo $this->lang->line('xin_e_details_edu_level');?></label>
                                                            <select class="form-control" name="education_level"
                                                                data-plugin="select_hrm"
                                                                data-placeholder="<?php echo $this->lang->line('xin_e_details_edu_level');?>">
                                                                <?php foreach($all_education_level as $education_level) {?>
                                                                <option
                                                                    value="<?php echo $education_level->education_level_id?>">
                                                                    <?php echo $education_level->name?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12" style="display:none;">
                                                        <div class="form-group">
                                                            <label for="from_year"
                                                                class="control-label"><?php echo $this->lang->line('xin_e_details_timeperiod');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <input class="form-control date" readonly="readonly"
                                                                        placeholder="<?php echo $this->lang->line('xin_e_details_from');?>"
                                                                        name="from_year" type="text">
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <input class="form-control date" readonly="readonly"
                                                                        placeholder="<?php echo $this->lang->line('dashboard_to');?>"
                                                                        name="to_year" type="text">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">

                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <label for="">Passing Year</label>
                                                                    <input class="form-control"
                                                                        name="passing_year" type="text">
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label for="">Duration</label>
                                                                    <input class="form-control"
                                                                        name="duration" type="text">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" style="display:none;">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="language"
                                                                class="control-label"><?php echo $this->lang->line('xin_e_details_authority');?></label>
                                                            <select class="form-control" name="language"
                                                                data-plugin="select_hrm"
                                                                data-placeholder="<?php echo $this->lang->line('xin_e_details_authority');?>">
                                                                <?php foreach($all_qualification_language as $qualification_language) {?>
                                                                <option
                                                                    value="<?php echo $qualification_language->language_id?>">
                                                                    <?php echo $qualification_language->name?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="skill"
                                                                class="control-label"><?php echo $this->lang->line('xin_e_details_skill');?></label>
                                                            <select class="form-control" name="skill"
                                                                data-plugin="select_hrm"
                                                                data-placeholder="<?php echo $this->lang->line('xin_e_details_skill');?>">
                                                                <option value=""></option>
                                                                <?php foreach($all_qualification_skill as $qualification_skill) {?>
                                                                <option
                                                                    value="<?php echo $qualification_skill->skill_id?>">
                                                                    <?php echo $qualification_skill->name?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="to_year"
                                                                class="control-label"><?php echo $this->lang->line('xin_description');?></label>
                                                            <textarea class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_description');?>"
                                                                data-show-counter="1" data-limit="300"
                                                                name="description" cols="30" rows="3"
                                                                id="d_description"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>
                                        <div class="tab-pane current-tab <?php echo $get_animate;?>"
                                            id="work-experience" style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('xin_e_details_w_experience');?>
                                                    </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_work_experience" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_company_name');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_frm_date');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_to_date');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_post');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_description');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new');?>
                                                    <?php echo $this->lang->line('xin_e_details_w_experience');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'work_experience_info', 'id' => 'work_experience_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/work_experience_info', $attributes, $hidden);?>
                                                <?php
                                                      $data_usr4 = array(
                                                        'type'  => 'hidden',
                                                        'name'  => 'user_id',
                                                        'value' => $user_id,
                                                    );
                                                    echo form_input($data_usr4);
                                                    ?>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="company_name"><?php echo $this->lang->line('xin_company_name');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_company_name');?>"
                                                                name="company_name" type="text" value=""
                                                                id="company_name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="post"><?php echo $this->lang->line('xin_e_details_post');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_post');?>"
                                                                name="post" type="text" value="" id="post">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="from_year"
                                                                class="control-label"><?php echo $this->lang->line('xin_e_details_timeperiod');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <input class="form-control date" readonly="readonly"
                                                                        placeholder="<?php echo $this->lang->line('xin_e_details_from');?>"
                                                                        name="from_date" type="text">
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <input class="form-control date" readonly="readonly"
                                                                        placeholder="<?php echo $this->lang->line('dashboard_to');?>"
                                                                        name="to_date" type="text">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label
                                                                for="description"><?php echo $this->lang->line('xin_description');?></label>
                                                            <textarea class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_description');?>"
                                                                data-show-counter="1" data-limit="300"
                                                                name="description" cols="30" rows="4"
                                                                id="description"></textarea>
                                                            <span class="countdown"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>
                                        <div class="tab-pane current-tab <?php echo $get_animate;?>" id="bank-account"
                                            style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('xin_e_details_baccount');?> </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_bank_account" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_acc_title');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_acc_number');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_bank_name');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_bank_code');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_bank_branch');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new');?>
                                                    <?php echo $this->lang->line('xin_e_details_baccount');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'bank_account_info', 'id' => 'bank_account_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/bank_account_info', $attributes, $hidden);?>
                                                <?php
                                                    $data_usr4 = array(
                                                      'type'  => 'hidden',
                                                      'name'  => 'user_id',
                                                      'value' => $user_id,
                                                  );
                                                  echo form_input($data_usr4);
                                                  ?>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="account_title"><?php echo $this->lang->line('xin_e_details_acc_title');?></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_acc_title');?>"
                                                                name="account_title" type="text" value="Saving Account"
                                                                id="account_name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="account_number"><?php echo $this->lang->line('xin_e_details_acc_number');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_acc_number');?>"
                                                                name="account_number" type="text" value=""
                                                                id="account_number">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="bank_name"><?php echo $this->lang->line('xin_e_details_bank_name');?></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_bank_name');?>"
                                                                name="bank_name" type="text" value="Rupali Bank Limited"
                                                                id="bank_name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="bank_code"><?php echo $this->lang->line('xin_e_details_bank_code');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_bank_code');?>"
                                                                name="bank_code" type="text" value="" id="bank_code">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label
                                                                for="bank_branch"><?php echo $this->lang->line('xin_e_details_bank_branch');?></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_bank_branch');?>"
                                                                name="bank_branch" type="text"
                                                                value="Adabor Branch, Mohammadpur, Dhaka 1207"
                                                                id="bank_branch">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>
                                        <div class="tab-pane current-tab <?php echo $get_animate;?>"
                                            id="social-networking" style="display:none;">
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <?php echo $this->lang->line('xin_e_details_social');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'social_networking', 'id' => 'f_social_networking', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('user_id' => $user_id, 'u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/social_info', $attributes, $hidden);?>
                                                <div class="bg-white">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label
                                                                    for="facebook_profile"><?php echo $this->lang->line('xin_e_details_fb_profile');?></label>
                                                                <input class="form-control"
                                                                    placeholder="<?php echo $this->lang->line('xin_e_details_fb_profile');?>"
                                                                    name="facebook_link" type="text"
                                                                    value="<?php echo $facebook_link;?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label
                                                                    for="facebook_profile"><?php echo $this->lang->line('xin_e_details_twit_profile');?></label>
                                                                <input class="form-control"
                                                                    placeholder="<?php echo $this->lang->line('xin_e_details_twit_profile');?>"
                                                                    name="twitter_link" type="text"
                                                                    value="<?php echo $twitter_link;?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label
                                                                    for="twitter_profile"><?php echo $this->lang->line('xin_e_details_blogr_profile');?></label>
                                                                <input class="form-control"
                                                                    placeholder="<?php echo $this->lang->line('xin_e_details_blogr_profile');?>"
                                                                    name="blogger_link" type="text"
                                                                    value="<?php echo $blogger_link;?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label
                                                                    for="blogger_profile"><?php echo $this->lang->line('xin_e_details_linkd_profile');?></label>
                                                                <input class="form-control"
                                                                    placeholder="<?php echo $this->lang->line('xin_e_details_linkd_profile');?>"
                                                                    name="linkdedin_link" type="text"
                                                                    value="<?php echo $linkdedin_link;?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label
                                                                    for="blogger_profile"><?php echo $this->lang->line('xin_e_details_gplus_profile');?></label>
                                                                <input class="form-control"
                                                                    placeholder="<?php echo $this->lang->line('xin_e_details_gplus_profile');?>"
                                                                    name="google_plus_link" type="text"
                                                                    value="<?php echo $google_plus_link;?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label
                                                                    for="linkdedin_profile"><?php echo $this->lang->line('xin_e_details_insta_profile');?></label>
                                                                <input class="form-control"
                                                                    placeholder="<?php echo $this->lang->line('xin_e_details_insta_profile');?>"
                                                                    name="instagram_link" type="text"
                                                                    value="<?php echo $instagram_link;?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-actions box-footer">
                                                        <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>
                                        </div>
                                        <div class="tab-pane current-tab <?php echo $get_animate;?>"
                                            id="change-password" style="display:none;">
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <?php echo $this->lang->line('header_change_password');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'e_change_password', 'id' => 'e_change_password', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/change_password', $attributes, $hidden);?>
                                                <?php
                                                    $data_usr5 = array(
                                                      'type'  => 'hidden',
                                                      'name'  => 'user_id',
                                                      'value' => $user_id,
                                                  );
                                                  echo form_input($data_usr5);
                                                  ?>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="new_password"><?php echo $this->lang->line('xin_e_details_enpassword');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_enpassword');?>"
                                                                name="new_password" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="new_password_confirm"
                                                                class="control-label"><?php echo $this->lang->line('xin_e_details_ecnpassword');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_ecnpassword');?>"
                                                                name="new_password_confirm" type="text">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>
                                        </div>

                                        <div class="tab-pane current-tab <?php echo $get_animate;?>" id="security_level"
                                            style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('xin_esecurity_level_title');?>
                                                    </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_security_level" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_esecurity_level_title');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_doe');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_do_clearance');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new');?>
                                                    <?php echo $this->lang->line('xin_esecurity_level_title');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'security_level_info', 'id' => 'security_level_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/add_security_level', $attributes, $hidden);?>
                                                <?php
                                                  $data_usr4 = array(
                                                    'type'  => 'hidden',
                                                    'name'  => 'user_id',
                                                    'value' => $user_id,
                                                  );
                                                  echo form_input($data_usr4);
                                                  ?>
                                                <?php $security_level_list = $this->Xin_model->get_security_level_type();?>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="account_title"><?php echo $this->lang->line('xin_esecurity_level_title');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <select class="form-control" name="security_level"
                                                                data-plugin="select_hrm"
                                                                data-placeholder="<?php echo $this->lang->line('xin_esecurity_level_title');?>">
                                                                <option value="">
                                                                    <?php echo $this->lang->line('xin_esecurity_level_title');?>
                                                                </option>
                                                                <?php foreach($security_level_list->result() as $sc_level) {?>
                                                                <option value="<?php echo $sc_level->type_id?>">
                                                                    <?php echo $sc_level->name?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="account_number"><?php echo $this->lang->line('xin_e_details_doe');?></label>
                                                            <input class="form-control date"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_doe');?>"
                                                                name="expiry_date" type="text" value=""
                                                                id="expiry_date">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="account_number"><?php echo $this->lang->line('xin_e_details_do_clearance');?></label>
                                                            <input class="form-control date"
                                                                placeholder="<?php echo $this->lang->line('xin_e_details_do_clearance');?>"
                                                                name="date_of_clearance" type="text" value=""
                                                                id="date_of_clearance">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>
                                        <div class="tab-pane current-tab <?php echo $get_animate;?>" id="contract"
                                            style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('xin_e_details_contracts');?> </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_contract" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_duration');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('dashboard_designation');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_e_details_contract_type');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('dashboard_xin_title');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title"> <?php echo $this->lang->line('xin_add_new');?>
                                                    <?php echo $this->lang->line('xin_e_details_contract');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'contract_info', 'id' => 'contract_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/contract_info', $attributes, $hidden);?>
                                                <?php
                                                    $data_usr4 = array(
                                                    'type'  => 'hidden',
                                                    'name'  => 'user_id',
                                                    'value' => $user_id,
                                                  );
                                                  echo form_input($data_usr4);
                                                  ?>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="contract_type_id"
                                                            class=""><?php echo $this->lang->line('xin_e_details_contract_type');?></label>
                                                        <select class="form-control" name="contract_type_id"
                                                            data-plugin="select_hrm"
                                                            data-placeholder="<?php echo $this->lang->line('xin_select_one');?>">
                                                            <option value="">
                                                                <?php echo $this->lang->line('xin_select_one');?>
                                                            </option>
                                                            <?php foreach($all_contract_types as $contract_type) {?>
                                                            <option
                                                                value="<?php echo $contract_type->contract_type_id;?>">
                                                                <?php echo $contract_type->name;?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class=""
                                                            for="from_date"><?php echo $this->lang->line('xin_e_details_frm_date');?></label>
                                                        <input type="text" class="form-control cont_date"
                                                            name="from_date"
                                                            placeholder="<?php echo $this->lang->line('xin_e_details_frm_date');?>"
                                                            readonly value="">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="designation_id"
                                                            class=""><?php echo $this->lang->line('dashboard_designation');?></label>
                                                        <select class="form-control" name="designation_id"
                                                            data-plugin="select_hrm"
                                                            data-placeholder="<?php echo $this->lang->line('xin_select_one');?>">
                                                            <option value="">
                                                                <?php echo $this->lang->line('xin_select_one');?>
                                                            </option>
                                                            <?php foreach($all_designations as $designation) {?>
                                                            <?php if($designation_id==$designation->designation_id):?>
                                                            <option value="<?php echo $designation->designation_id?>"
                                                                <?php if($designation_id==$designation->designation_id):?>
                                                                selected <?php endif;?>>
                                                                <?php echo $designation->designation_name?></option>
                                                            <?php endif;?>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="title"
                                                            class=""><?php echo $this->lang->line('xin_e_details_contract_title');?></label>
                                                        <input class="form-control"
                                                            placeholder="<?php echo $this->lang->line('xin_e_details_contract_title');?>"
                                                            name="title" type="text" value="" id="title">
                                                    </div>
                                                    <div class="form-group">
                                                        <label
                                                            for="to_date"><?php echo $this->lang->line('xin_e_details_to_date');?></label>
                                                        <input type="text" class="form-control cont_date" name="to_date"
                                                            placeholder="<?php echo $this->lang->line('xin_e_details_to_date');?>"
                                                            readonly value="">
                                                    </div>
                                                    <div class="form-group">
                                                        <label
                                                            for="description"><?php echo $this->lang->line('xin_description');?></label>
                                                        <textarea class="form-control"
                                                            placeholder="<?php echo $this->lang->line('xin_description');?>"
                                                            data-show-counter="1" data-limit="300" name="description"
                                                            cols="30" rows="3" id="description"></textarea>
                                                        <span class="countdown"></span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>

                                        <!-- Employee Information Form Tab Pane -->
                                        <div class="tab-pane current-tab <?php echo $get_animate;?>" id="emp_info_form" style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border" style="display: flex; justify-content: space-between; align-items: center; padding: 15px;">
                                                    <h3 class="box-title" style="margin: 0; font-weight: bold;">Employee Information Form</h3>
                                                    <div>
                                                        <button type="button" class="btn btn-secondary waves-effect waves-light" onclick="printEmpInfoForm()"><i class="fa fa-print"></i> Print Form</button>
                                                    </div>
                                                </div>
                                                <div class="box-body" id="emp_info_form_print_area">
                                                    <?php $attributes = array('name' => 'emp_info_form_form', 'id' => 'emp_info_form_form', 'autocomplete' => 'off');?>
                                                    <?php $hidden = array('user_id' => $user_id);?>
                                                    <?php echo form_open('admin/employees/save_employee_info_form', $attributes, $hidden);?>

                                                    <!-- Section 1: Employee Information -->
                                                    <div class="card mb-4" style="border: 1px solid #e9ecef; margin-bottom: 20px; border-radius: 4px;">
                                                        <div class="card-header bg-primary text-white" style="background-color: #0288d1; color: white; padding: 10px 15px; font-weight: bold;">
                                                            Employee Information
                                                        </div>
                                                        <div class="card-body" style="padding: 15px;">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="emp_full_name">Full Name</label>
                                                                        <input type="text" class="form-control" id="emp_full_name" readonly value="<?php echo htmlspecialchars($first_name . ' ' . $last_name); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="emp_email_id">Personal E-mail</label>
                                                                        <input type="email" class="form-control" name="personal_email" id="emp_email_id" value="<?php echo htmlspecialchars(isset($personal_email) ? $personal_email : ''); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="emp_father_name">Father's Name</label>
                                                                        <input type="text" class="form-control" name="father_name" id="emp_father_name" value="<?php echo htmlspecialchars(isset($father_name) ? $father_name : ''); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="emp_mother_name">Mother's Name</label>
                                                                        <input type="text" class="form-control" name="mother_name" id="emp_mother_name" value="<?php echo htmlspecialchars(isset($mother_name) ? $mother_name : ''); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_contact_no">Cell Phone</label>
                                                                        <input type="text" class="form-control" name="contact_no" id="emp_contact_no" value="<?php echo htmlspecialchars($contact_no); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_home_phone">Home Phone</label>
                                                                        <input type="text" class="form-control" name="home_phone" id="emp_home_phone" value="<?php echo htmlspecialchars($home_phone); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_blood_group">Blood Group</label>
                                                                        <?php $bg_val = isset($blood_group) ? trim($blood_group) : ''; ?>
                                                                        <select class="form-control" name="blood_group" id="emp_blood_group">
                                                                            <option value="">Select Blood Group</option>
                                                                            <?php foreach (array('A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-') as $bg_opt) { ?>
                                                                                <option value="<?php echo $bg_opt; ?>" <?php if (strcasecmp($bg_val, $bg_opt) === 0) echo 'selected'; ?>><?php echo $bg_opt; ?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_national_id">National ID</label>
                                                                        <input type="text" class="form-control" name="national_id" id="emp_national_id" value="<?php echo htmlspecialchars($national_id); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_birth_date">Birth Date</label>
                                                                        <input type="text" class="form-control date" name="date_of_birth" id="emp_birth_date" value="<?php echo htmlspecialchars($date_of_birth); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_marital_status">Marital Status</label>
                                                                        <select class="form-control" name="marital_status" id="emp_marital_status">
                                                                            <option value=""></option>
                                                                            <option value="Single" <?php if(strtolower($marital_status) == 'single' || $marital_status == '1') echo 'selected'; ?>>Single</option>
                                                                            <option value="Married" <?php if(strtolower($marital_status) == 'married' || $marital_status == '2') echo 'selected'; ?>>Married</option>
                                                                            <option value="Widowed" <?php if(strtolower($marital_status) == 'widowed' || $marital_status == '3') echo 'selected'; ?>>Widowed</option>
                                                                            <option value="Divorced" <?php if(strtolower($marital_status) == 'divorced' || strtolower($marital_status) == 'divorced or separated' || $marital_status == '4') echo 'selected'; ?>>Divorced</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <style>#emp_info_form_form .form-group:empty { display: none; margin: 0; }</style>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="emp_address">Present Address</label>
                                                                        <input type="text" class="form-control" name="address" id="emp_address" value="<?php echo htmlspecialchars($address); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="emp_per_address">Permanent Address</label>
                                                                        <input type="text" class="form-control" name="per_address" id="emp_per_address" value="<?php echo htmlspecialchars(isset($per_address) ? $per_address : ''); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_spouse_name">Spouse's Name</label>
                                                                        <input type="text" class="form-control" name="spouse_name" id="emp_spouse_name" value="<?php echo htmlspecialchars($spouse_name); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_spouse_employer">Spouse's Employer</label>
                                                                        <input type="text" class="form-control" name="spouse_employer" id="emp_spouse_employer" value="<?php echo htmlspecialchars($spouse_employer); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_spouse_phone">Spouse's Phone No</label>
                                                                        <input type="text" class="form-control" name="spouse_phone" id="emp_spouse_phone" value="<?php echo htmlspecialchars($spouse_phone); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Section 2: Job Information -->
                                                    <div class="card mb-4" style="border: 1px solid #e9ecef; margin-bottom: 20px; border-radius: 4px;">
                                                        <div class="card-header bg-info text-white" style="background-color: #00acc1; color: white; padding: 10px 15px; font-weight: bold;">
                                                            Job Information
                                                        </div>
                                                        <div class="card-body" style="padding: 15px;">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_designation_id">Job Designation</label>
                                                                        <select class="form-control" name="designation_id" id="emp_designation_id">
                                                                            <option value="">Select Designation</option>
                                                                            <?php foreach($all_designations as $desig) { ?>
                                                                                <option value="<?php echo $desig->designation_id; ?>" <?php if($designation_id == $desig->designation_id) echo 'selected'; ?>>
                                                                                    <?php echo htmlspecialchars($desig->designation_name); ?>
                                                                                </option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_team_leader">Team leader</label>
                                                                        <input type="text" class="form-control" readonly id="emp_team_leader" value="<?php echo htmlspecialchars($team_leader_name); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_location_id">Work Location</label>
                                                                        <select class="form-control" name="location_id" id="emp_location_id">
                                                                            <option value="">Select Location</option>
                                                                            <?php foreach($all_office_locations as $loc) { ?>
                                                                                <option value="<?php echo $loc->location_id; ?>" <?php if($location_id == $loc->location_id) echo 'selected'; ?>>
                                                                                    <?php echo htmlspecialchars($loc->location_name); ?>
                                                                                </option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_job_email">Office E-mail</label>
                                                                        <input type="email" class="form-control" name="email" id="emp_job_email" value="<?php echo htmlspecialchars($email); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_work_phone">Work Phone</label>
                                                                        <input type="text" class="form-control" name="work_phone" id="emp_work_phone" value="<?php echo htmlspecialchars($work_phone); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-group">
                                                                        <label for="emp_job_cell_phone">Cell Phone</label>
                                                                        <input type="text" class="form-control" id="emp_job_cell_phone" value="<?php echo htmlspecialchars($contact_no); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="emp_joining_date">Joining Date</label>
                                                                        <input type="text" class="form-control date" name="date_of_joining" id="emp_joining_date" value="<?php echo htmlspecialchars($date_of_joining); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="emp_salary">Salary</label>
                                                                        <input type="text" class="form-control" name="salary" id="emp_salary" value="<?php echo htmlspecialchars($basic_salary); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Section 3: Emergency Contact Information -->
                                                    <?php
                                                    $emg_name = '';
                                                    $emg_address = '';
                                                    $emg_phone = '';
                                                    $emg_relation = '';
                                                    if (!empty($all_contacts)) {
                                                        $contacts_list = (is_object($all_contacts) && method_exists($all_contacts, 'result')) ? $all_contacts->result() : $all_contacts;
                                                        if (is_array($contacts_list) && isset($contacts_list[0])) {
                                                            $emg_name = $contacts_list[0]->contact_name;
                                                            $emg_address = $contacts_list[0]->address_1;
                                                            $emg_phone = $contacts_list[0]->mobile_phone;
                                                            $emg_relation = $contacts_list[0]->relation;
                                                        }
                                                    }
                                                    ?>
                                                    <div class="card mb-4" style="border: 1px solid #e9ecef; margin-bottom: 20px; border-radius: 4px;">
                                                        <div class="card-header bg-warning text-dark" style="background-color: #ffb300; color: #212529; padding: 10px 15px; font-weight: bold;">
                                                            Emergency Contact Information
                                                        </div>
                                                        <div class="card-body" style="padding: 15px;">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="emg_full_name">Full Name</label>
                                                                        <input type="text" class="form-control" name="emergency_contact_name" id="emg_full_name" value="<?php echo htmlspecialchars($emg_name); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="emg_address">Address</label>
                                                                        <input type="text" class="form-control" name="emergency_contact_address" id="emg_address" value="<?php echo htmlspecialchars($emg_address); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="emg_phone_no">Phone No</label>
                                                                        <input type="text" class="form-control" name="emergency_contact_phone" id="emg_phone_no" value="<?php echo htmlspecialchars($emg_phone); ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="emg_relationship">Relationship</label>
                                                                        <input type="text" class="form-control" name="emergency_contact_relation" id="emg_relationship" value="<?php echo htmlspecialchars($emg_relation); ?>">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-actions text-right" style="text-align: right; padding-top: 10px;">
                                                        <button type="submit" class="btn btn-primary waves-effect waves-light"><i class="fa fa-save"></i> Save Changes</button>
                                                    </div>
                                                    <?php echo form_close(); ?>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="xin_profile_picture">
                    <div class="box-body">
                        <div class="row no-gutters row-bordered row-border-light">
                            <div class="col-md-12">
                                <div class="tab-content">
                                    <div class="tab-pane  <?php echo $get_animate;?> active" id="profile-picture">
                                        <div class="box-body pb-2">
                                            <?php $attributes = array('name' => 'profile_picture', 'id' => 'f_profile_picture', 'autocomplete' => 'off');?>
                                            <?php $hidden = array('u_profile_picture' => 'UPDATE');?>
                                            <?php echo form_open_multipart('admin/employees/profile_picture', $attributes, $hidden);?>
                                            <?php
                                                                $data_usr = array(
                                                                  'type'  => 'hidden',
                                                                  'name'  => 'user_id',
                                                                  'id'    => 'user_id',
                                                                  'value' => $user_id,
                                                              );
                                                              echo form_input($data_usr);
                                                              ?>
                                                                                              <?php
                                                                $data_usr = array(
                                                                  'type'  => 'hidden',
                                                                  'name'  => 'session_id',
                                                                  'id'    => 'session_id',
                                                                  'value' => $session['user_id'],
                                                              );
                                                              echo form_input($data_usr);
                                                              ?>
                                            <div class="bg-white">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class='form-group'>
                                                            <fieldset class="form-group">
                                                                <label
                                                                    for="logo"><?php echo $this->lang->line('xin_browse');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input type="file" class="form-control-file" id="p_file"
                                                                    name="p_file">
                                                                <small><?php echo $this->lang->line('xin_e_details_picture_type');?></small>
                                                            </fieldset>
                                                            <?php if($profile_picture!='' && $profile_picture!='no file') {?>
                                                            <img src="<?php echo base_url().'uploads/profile/'.$profile_picture;?>"
                                                                width="50px" style="margin-left:20px;" id="u_file">
                                                            <?php } else {?>
                                                            <?php if($gender=='Male') { ?>
                                                            <?php $de_file = base_url().'uploads/profile/default_male.jpg';?>
                                                            <?php } else { ?>
                                                            <?php $de_file = base_url().'uploads/profile/default_female.jpg';?>
                                                            <?php } ?>
                                                            <img src="<?php echo $de_file;?>" width="50px"
                                                                style="margin-left:20px;" id="u_file">
                                                            <?php } ?>
                                                            <?php if($profile_picture!='' && $profile_picture!='no file') {?>
                                                            <br />
                                                            <label>
                                                                <input type="checkbox" class="minimal" value="1"
                                                                    id="remove_profile_picture"
                                                                    name="remove_profile_picture">
                                                                <?php echo $this->lang->line('xin_e_details_remove_pic');?></span>
                                                            </label>
                                                            <?php } else {?>
                                                            <div id="remove_file" style="display:none;">
                                                                <label>
                                                                    <input type="checkbox" class="minimal" value="1"
                                                                        id="remove_profile_picture"
                                                                        name="remove_profile_picture">
                                                                    <?php echo $this->lang->line('xin_e_details_remove_pic');?></span>
                                                                </label>
                                                            </div>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-action box-footer">
                                                    <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                </div>
                                            </div>
                                            <?php echo form_close(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if(in_array('351',$role_resources_ids)) {?>
                <div class="tab-pane <?php echo $get_animate;?>" id="xin_employee_set_salary">
                    <div class="card-body">
                        <div class="card overflow-hidden">
                            <div class="row no-gutters row-bordered row-border-light">
                                <div class="col-md-3 pt-0">
                                    <div class="list-group list-group-flush account-settings-links"> <a
                                            class="salary-tab-list list-group-item list-group-item-action active salary-tab"
                                            data-toggle="list" href="javascript:void(0);" data-profile="1"
                                            data-profile-block="salary" aria-expanded="true"
                                            id="suser_profile_1"><?php echo $this->lang->line('xin_employee_update_salary');?></a>
                                        <a class="salary-tab-list list-group-item list-group-item-action salary-tab"
                                            data-toggle="list" href="javascript:void(0);" data-profile="2"
                                            data-profile-block="set_allowances" aria-expanded="true"
                                            id="suser_profile_2"><?php echo $this->lang->line('xin_employee_set_allowances');?></a>
                                        <a class="salary-tab-list list-group-item list-group-item-action salary-tab"
                                            data-toggle="list" href="javascript:void(0);" data-profile="3"
                                            data-profile-block="commissions" aria-expanded="true"
                                            id="suser_profile_3"><?php echo $this->lang->line('xin_hr_commissions');?></a>
                                        <a class="salary-tab-list list-group-item list-group-item-action salary-tab"
                                            data-toggle="list" href="javascript:void(0);" data-profile="4"
                                            data-profile-block="loan_deductions" aria-expanded="true"
                                            id="suser_profile_4"><?php echo $this->lang->line('xin_employee_set_loan_deductions');?></a>
                                        <a class="salary-tab-list list-group-item list-group-item-action salary-tab"
                                            data-toggle="list" href="javascript:void(0);" data-profile="5"
                                            data-profile-block="statutory_deductions" aria-expanded="true"
                                            id="suser_profile_5"><?php echo $this->lang->line('xin_employee_set_statutory_deductions');?></a>
                                        <a class="salary-tab-list list-group-item list-group-item-action salary-tab"
                                            data-toggle="list" href="javascript:void(0);" data-profile="6"
                                            data-profile-block="other_payment" aria-expanded="true"
                                            id="suser_profile_6"><?php echo $this->lang->line('xin_employee_set_other_payment');?></a>
                                        <a class="salary-tab-list list-group-item list-group-item-action salary-tab"
                                            data-toggle="list" href="javascript:void(0);" data-profile="7"
                                            data-profile-block="overtime" aria-expanded="true"
                                            id="suser_profile_7"><?php echo $this->lang->line('dashboard_overtime');?></a>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="tab-content active">
                                        <div class="tab-pane <?php echo $get_animate;?> salary-current-tab active"
                                            id="salary">
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <?php echo $this->lang->line('xin_employee_update_salary');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'employee_update_salary', 'id' => 'employee_update_salary', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('user_id' => $user_id, 'u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/update_salary_option', $attributes, $hidden);?>
                                                <div class="bg-white">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label
                                                                    for="wages_type"><?php echo $this->lang->line('xin_employee_type_wages');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <select name="wages_type" id="wages_type"
                                                                    class="form-control" data-plugin="select_hrm">
                                                                    <option value="1" <?php if($wages_type==1):?>
                                                                        selected="selected" <?php endif;?>>
                                                                        <?php echo $this->lang->line('xin_payroll_basic_salary');?>
                                                                    </option>
                                                                    <option value="2" <?php if($wages_type==2):?>
                                                                        selected="selected" <?php endif;?>>
                                                                        <?php echo $this->lang->line('xin_employee_daily_wages');?>
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label
                                                                    for="basic_salary"><?php echo $this->lang->line('xin_salary_title');?><i
                                                                        class="hrsale-asterisk"><span
                                                                            style="color:red">*</span></i></label>
                                                                <input class="form-control basic_salary"
                                                                    placeholder="<?php echo $this->lang->line('xin_salary_title');?>"
                                                                    name="basic_salary" type="text"
                                                                    value="<?php echo $basic_salary;?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <div class="form-actions box-footer">
                                                                    <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>
                                        </div>
                                        <div class="tab-pane <?php echo $get_animate;?> salary-current-tab"
                                            id="set_allowances">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('xin_employee_set_allowances');?>
                                                    </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_all_allowances" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_salary_allowance_options');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('dashboard_xin_title');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_amount');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <?php echo $this->lang->line('xin_employee_set_allowances');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'employee_update_allowance', 'id' => 'employee_update_allowance', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/employee_allowance_option', $attributes, $hidden);?>
                                                <?php
                                                          $data_usr4 = array(
                                                          'type'  => 'hidden',
                                                          'name'  => 'user_id',
                                                          'value' => $user_id,
                                                        );
                                                        echo form_input($data_usr4);
                                                        ?>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label
                                                                for="is_allowance_taxable"><?php echo $this->lang->line('xin_salary_allowance_options');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <select name="is_allowance_taxable"
                                                                id="is_allowance_taxable" class="form-control"
                                                                data-plugin="select_hrm">
                                                                <option value="0">
                                                                    <?php echo $this->lang->line('xin_salary_allowance_non_taxable');?>
                                                                </option>
                                                                <option value="1">
                                                                    <?php echo $this->lang->line('xin_salary_allowance_taxable');?>
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="account_title"><?php echo $this->lang->line('dashboard_xin_title');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('dashboard_xin_title');?>"
                                                                name="allowance_title" type="text" value=""
                                                                id="allowance_title">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label
                                                                for="account_number"><?php echo $this->lang->line('xin_amount');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_amount');?>"
                                                                name="allowance_amount" type="text" value=""
                                                                id="allowance_amount">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <div class="box-footer hrsale-salary-button">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer"> &nbsp;</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>
                                        <div class="tab-pane <?php echo $get_animate;?> salary-current-tab"
                                            id="commissions" style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('xin_hr_commissions');?> </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_all_commissions" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('dashboard_xin_title');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_amount');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <?php echo $this->lang->line('xin_hr_commissions');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'employee_update_commissions', 'id' => 'employee_update_commissions', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/employee_commissions_option', $attributes, $hidden);?>
                                                <?php
                                                              $data_usr4 = array(
                                                              'type'  => 'hidden',
                                                              'name'  => 'user_id',
                                                              'value' => $user_id,
                                                            );
                                                            echo form_input($data_usr4);
                                                            ?>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="title"><?php echo $this->lang->line('dashboard_xin_title');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('dashboard_xin_title');?>"
                                                                name="title" type="text" value="" id="title">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="amount"><?php echo $this->lang->line('xin_amount');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_amount');?>"
                                                                name="amount" type="text" value="" id="amount">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <div class="box-footer hrsale-salary-button">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer"> &nbsp;</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>
                                        <div class="tab-pane <?php echo $get_animate;?> salary-current-tab"
                                            id="loan_deductions" style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('xin_employee_set_loan_deductions');?>
                                                    </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_all_deductions" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_employee_set_loan_deductions');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_employee_monthly_installment_title');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_employee_loan_time');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <?php echo $this->lang->line('xin_employee_set_loan_deductions');?>
                                                </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'add_loan_info', 'id' => 'add_loan_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/employee_loan_info', $attributes, $hidden);?>
                                                <?php
                                                            $data_usr4 = array(
                                                              'type'  => 'hidden',
                                                              'name'  => 'user_id',
                                                              'value' => $user_id,
                                                          );
                                                          echo form_input($data_usr4);
                                                          ?>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="loan_options"><?php echo $this->lang->line('xin_salary_loan_options');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <select name="loan_options" id="loan_options"
                                                                class="form-control" data-plugin="select_hrm">
                                                                <option value="1">
                                                                    <?php echo $this->lang->line('xin_loan_ssc_title');?>
                                                                </option>
                                                                <option value="2">
                                                                    <?php echo $this->lang->line('xin_loan_hdmf_title');?>
                                                                </option>
                                                                <option value="0">
                                                                    <?php echo $this->lang->line('xin_loan_other_sd_title');?>
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="month_year"><?php echo $this->lang->line('dashboard_xin_title');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('dashboard_xin_title');?>"
                                                                name="loan_deduction_title" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="edu_role"><?php echo $this->lang->line('xin_employee_monthly_installment_title');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_employee_monthly_installment_title');?>"
                                                                name="monthly_installment" type="text"
                                                                id="m_monthly_installment">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="month_year"><?php echo $this->lang->line('xin_start_date');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control cont_date"
                                                                placeholder="<?php echo $this->lang->line('xin_start_date');?>"
                                                                readonly="readonly" name="start_date" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label
                                                                for="end_date"><?php echo $this->lang->line('xin_end_date');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control cont_date" readonly="readonly"
                                                                placeholder="<?php echo $this->lang->line('xin_end_date');?>"
                                                                name="end_date" type="text">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label
                                                                for="description"><?php echo $this->lang->line('xin_reason');?></label>
                                                            <textarea class="form-control textarea"
                                                                placeholder="<?php echo $this->lang->line('xin_reason');?>"
                                                                name="reason" cols="30" rows="2"
                                                                id="reason2"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>
                                        <div class="tab-pane <?php echo $get_animate;?> salary-current-tab"
                                            id="statutory_deductions" style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('xin_employee_set_statutory_deductions');?>
                                                    </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_all_statutory_deductions" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_salary_sd_options');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('dashboard_xin_title');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_amount');?>
                                                                        <?php if($system[0]->statutory_fixed!='yes'):?>
                                                                        (%) <?php endif;?></th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <?php echo $this->lang->line('xin_employee_set_statutory_deductions');?>
                                                </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'statutory_deductions_info', 'id' => 'statutory_deductions_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/set_statutory_deductions', $attributes, $hidden);?>
                                                <?php
                                                        $data_usr4 = array(
                                                        'type'  => 'hidden',
                                                        'name'  => 'user_id',
                                                        'value' => $user_id,
                                                      );
                                                      echo form_input($data_usr4);
                                                      ?>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="statutory_options"><?php echo $this->lang->line('xin_salary_sd_options');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <select name="statutory_options" id="statutory_options"
                                                                class="form-control" data-plugin="select_hrm">
                                                                <option value="1">
                                                                    <?php echo $this->lang->line('xin_sd_ssc_title');?>
                                                                </option>
                                                                <option value="2">
                                                                    <?php echo $this->lang->line('xin_sd_phic_title');?>
                                                                </option>
                                                                <option value="3">
                                                                    <?php echo $this->lang->line('xin_sd_hdmf_title');?>
                                                                </option>
                                                                <option value="4">
                                                                    <?php echo $this->lang->line('xin_sd_wht_title');?>
                                                                </option>
                                                                <option value="0">
                                                                    <?php echo $this->lang->line('xin_sd_other_sd_title');?>
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label
                                                                for="title"><?php echo $this->lang->line('dashboard_xin_title');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('dashboard_xin_title');?>"
                                                                name="title" type="text" value="" id="title">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label
                                                                for="amount"><?php echo $this->lang->line('xin_amount');?>
                                                                <?php if($system[0]->statutory_fixed!='yes'):?> (%)
                                                                <?php endif;?><i class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i>
                                                            </label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_amount');?>"
                                                                name="amount" type="text" value="" id="amount">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <div class="box-footer hrsale-salary-button">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">&nbsp;</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>
                                        <div class="tab-pane <?php echo $get_animate;?> salary-current-tab"
                                            id="other_payment" style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('xin_employee_set_other_payment');?>
                                                    </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_all_other_payments" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('dashboard_xin_title');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_amount');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <?php echo $this->lang->line('xin_employee_set_other_payment');?>
                                                </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'other_payments_info', 'id' => 'other_payments_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/set_other_payments', $attributes, $hidden);?>
                                                <?php
                                                    $data_usr4 = array(
                                                    'type'  => 'hidden',
                                                    'name'  => 'user_id',
                                                    'value' => $user_id,
                                                  );
                                                  echo form_input($data_usr4);
                                                  ?>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="title"><?php echo $this->lang->line('dashboard_xin_title');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('dashboard_xin_title');?>"
                                                                name="title" type="text" value="" id="title">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label
                                                                for="amount"><?php echo $this->lang->line('xin_amount');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_amount');?>"
                                                                name="amount" type="text" value="" id="amount">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <div class="box-footer hrsale-salary-button">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">&nbsp;</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>
                                        <div class="tab-pane <?php echo $get_animate;?> salary-current-tab"
                                            id="overtime" style="display:none;">
                                            <div class="box">
                                                <div class="box-header with-border">
                                                    <h3 class="box-title">
                                                        <?php echo $this->lang->line('xin_list_all');?>
                                                        <?php echo $this->lang->line('dashboard_overtime');?> </h3>
                                                </div>
                                                <div class="box-body">
                                                    <div class="box-datatable table-responsive">
                                                        <table class="table table-striped table-bordered dataTable"
                                                            id="xin_table_emp_overtime" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th><?php echo $this->lang->line('xin_action');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_employee_overtime_title');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_employee_overtime_no_of_days');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_employee_overtime_hour');?>
                                                                    </th>
                                                                    <th><?php echo $this->lang->line('xin_employee_overtime_rate');?>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <?php echo $this->lang->line('dashboard_overtime');?> </h3>
                                            </div>
                                            <div class="box-body pb-2">
                                                <?php $attributes = array('name' => 'overtime_info', 'id' => 'overtime_info', 'autocomplete' => 'off');?>
                                                <?php $hidden = array('u_basic_info' => 'UPDATE');?>
                                                <?php echo form_open('admin/employees/set_overtime', $attributes, $hidden);?>
                                                <?php
                                                      $data_usr4 = array(
                                                        'type'  => 'hidden',
                                                        'name'  => 'user_id',
                                                        'value' => $user_id,
                                                    );
                                                    echo form_input($data_usr4);
                                                    ?>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label
                                                                for="overtime_type"><?php echo $this->lang->line('xin_employee_overtime_title');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_employee_overtime_title');?>"
                                                                name="overtime_type" type="text" value=""
                                                                id="overtime_type">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label
                                                                for="no_of_days"><?php echo $this->lang->line('xin_employee_overtime_no_of_days');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_employee_overtime_no_of_days');?>"
                                                                name="no_of_days" type="text" value="" id="no_of_days">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label
                                                                for="overtime_hours"><?php echo $this->lang->line('xin_employee_overtime_hour');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_employee_overtime_hour');?>"
                                                                name="overtime_hours" type="text" value=""
                                                                id="overtime_hours">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label
                                                                for="overtime_rate"><?php echo $this->lang->line('xin_employee_overtime_rate');?><i
                                                                    class="hrsale-asterisk"><span
                                                                        style="color:red">*</span></i></label>
                                                            <input class="form-control"
                                                                placeholder="<?php echo $this->lang->line('xin_employee_overtime_rate');?>"
                                                                name="overtime_rate" type="text" value=""
                                                                id="overtime_rate">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
                <div class="tab-pane <?php echo $get_animate;?>" id="xin_leaves">
                    <div class="box-body">
                        <div class="row no-gutters row-bordered row-border-light">
                            <div class="col-md-12">
                                <div class="tab-content">
                                    <div class="box-header with-border">
                                        <h3 class="box-title"> <?php echo $this->lang->line('xin_e_details_leave');?>
                                        </h3>
                                    </div>
                                    <div class="box-body pb-2">
                                    <?php $attributes = array('name' => 'leave', 'id' => 'leave', 'autocomplete' => 'off');?>
                                        <?php echo form_open('admin/employees/leave_efected', $attributes);?>
                                        <input type="hidden" name="user_id" value="<?= $user_id?>">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label for=""> Select Status</label>
                                                <select name="leave_start" id="leave_start" class='col-md-12 form-control'>
                                                    <option value="0">No</option>
                                                    <option value="1" <?=($is_leave_on==1)?'selected':''?> >Yes</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="">Efective date</label>
                                                <input type="date" class="form-control" name="leave_effective_date" value="<?=$leave_effective?>" >
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="form-actions box-footer">
                                                        <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php echo form_close(); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane <?php echo $get_animate;?>" id="NDA">
                    <div class="box-body">
                        <div class="row no-gutters row-bordered row-border-light">
                            <div class="col-md-12">
                                <div class="tab-content">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">NDA</h3>
                                    </div>
                                    <div class="box-body pb-2">
                                        <?php $attributes = array('name' => 'nda_info', 'id' => 'nda_info', 'autocomplete' => 'off');?>
                                        <?php echo form_open('admin/employees/nda', $attributes);?>

                                        <input type="hidden" name="ndaid" value="<?= isset($nda_id) ? $nda_id : '' ?>">
                                        <input type="hidden" name="user_id" value="<?= $user_id?>">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="email" class="control-label">NDA Status</label>
                                                        <select class="form-control" name="nda_status"
                                                            data-plugin="select_hrm" id="nda_status"
                                                            onchange="nda_update_click()">
                                                            <option value="0"
                                                                <?php echo ($nda_status == 0) ? 'selected' : ''; ?>>No
                                                            </option>
                                                            <option value="1"
                                                                <?php echo ($nda_status == 1) ? 'selected' : ''; ?>>Yes
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4" id="nda_start">
                                                    <div class="form-group">
                                                        <label for="email" class="control-label">NDA Start Date</label>
                                                        <input class="form-control date" name="nda_start_date"
                                                            placeholder="NDA Start Date" autocomplete="off" type="text"
                                                            value="<?= isset($nda_start_date) ? $nda_start_date : '' ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-4" id="nda_end">
                                                    <div class="form-group">
                                                        <label for="email" class="control-label">NDA End date</label>
                                                        <input class="form-control date" name="nda_end_date"
                                                            placeholder="NDA End Date" autocomplete="off" type="text"
                                                            value="<?= isset($nda_end_date) ? $nda_end_date : '' ?>">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane <?php echo $get_animate;?>" id="remarks">
                    <div class="box-body">
                        <div class="row no-gutters row-bordered row-border-light">
                            <div class="col-md-12">
                                <div class="tab-content">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">Remarks</h3>
                                    </div>
                                    <div class="box-body pb-2">
                                        <?php $attributes = array('name' => 'remarks_info', 'id' => 'remarks_info', 'autocomplete' => 'off');?>
                                        <?php echo form_open_multipart('admin/employees/remarks', $attributes);?>
                                        <input type="hidden" name="user_id" value="<?= $user_id?>">
                                        <div class="row">
                                            <div class="col-md-12">
                                              <a href="<?= base_url('uploads/profile/'). $note_file; ?>" target="_blank" class="btn btn-primary"> Previose File </a>
                                              <div class='form-group'>
                                                    <fieldset class="form-group">
                                                        <label for="logo">Note</label>
                                                        <input type="file" class="form-control-file" id="n_file" name="n_file"
                                                            accept=".gif, .png, .jpg, .jpeg, .pdf">
                                                        <small><?php echo $this->lang->line('xin_e_details_picture_type');?></small>
                                                    </fieldset>
                                                </div>
                                                <div class="form-group">
                                                    <label for="email" class="control-label">Remarks</label>
                                                    <textarea class="form-control" name="remarks" id="remarks"
                                                        placeholder="Remarks"><?= isset($remark) ? $remark : '' ?></textarea>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane <?php echo $get_animate;?>" id="salary_review">
                    <div class="box-body">
                        <div class="row no-gutters row-bordered row-border-light">
                            <div class="col-md-12">
                                <div class="tab-content">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">Remarks</h3>
                                    </div>
                                    <div class="box-body pb-2">
                                         <?php $attributes = array('name' => 'remarks_info', 'id' => 'remarks_info', 'autocomplete' => 'off');?>
                                        <?php echo form_open_multipart('admin/employees/salary_review_add', $attributes);?>
                                            <input type="hidden" name="user_id" value="<?= $user_id?>">

                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group col-md-6">
                                                        <select style="width: 199px;" onchange="getSalaryReview()" name="salary_review_is" id="salary_review_is">
                                                            <option value="1" <?= isset($salary_review_is) && $salary_review_is == 1 ? 'selected' : ''?>>Yes</option>
                                                            <option value="0" <?= isset($salary_review_is) && $salary_review_is == 0 ? 'selected' : ''?>>No</option>
                                                        </select>

                                                       <input style="width: 199px;" type="date" value="<?= isset($salary_review_date) ? $salary_review_date : ''?>" name="salary_review_date" id="salary_review_date">
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <div class="form-actions box-footer">
                                                                <?php echo form_button(array('name' => 'hrsale_form', 'type' => 'submit', 'class' => $this->Xin_model->form_button_class(), 'content' => '<i class="fa fa fa-check-square-o"></i> '.$this->lang->line('xin_save'))); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                        <?php echo form_close(); ?>
                                        <script>
                                            function getSalaryReview(){
                                                var salary_review_is = $('#salary_review_is').val();
                                                if (salary_review_is==1) {
                                                    $('#salary_review_date').show();
                                                }else{
                                                    $('#salary_review_date').hide();
                                                }

                                            }
                                            $(document).ready(function(){
                                                getSalaryReview();
                                            })
                                        </script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane <?php echo $get_animate;?>" id="set_team_lead">
                    <div class="box-body">
                        <div class="row no-gutters row-bordered row-border-light">
                            <div class="col-md-12">
                                <div class="tab-content">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">Team Lead</h3>
                                    </div>
                                    <div class="box-body pb-2">
                                        <?php $attributes = array('name' => 'team_lead', 'id' => 'team_leads', 'autocomplete' => 'off');?>
                                        <?php echo form_open('admin/employees/add_leads', $attributes);?>
                                          <input type="hidden" name="user_id" value="<?= $user_id?>">
                                            <!-- <div class="row"> -->
                                                <div class="col-md-4">
                                                    <select name="set_team_lead" id="team_lead" class="form-control">
                                                        <option value="">Selecet</option>
                                                        <?php $data = $this->db->select('user_id, first_name, last_name')
                                                                ->where_in('status', [0,1])
                                                                ->where('lead_user_id =', 0)
                                                                ->where('is_emp_lead =', 2)
                                                                ->order_by('user_id')
                                                                ->get('xin_employees')
                                                                ->result();
                                                            foreach($data as $row){
                                                        ?>
                                                        <option value="<?php echo $row->user_id?>" <?php echo $row->user_id == $lead_user_id ? 'selected':''?>><?php echo $row->first_name.''.$row->last_name?></option>
                                                        <?php }?>
                                                    </select><br>
                                                    <input type="submit" class="btn btn-sm btn-success" value="Save" name='btn'>
                                                </div>
                                            <!-- </div> -->
                                        <?php echo form_close(); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Include SweetAlert library -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.js"></script>


<script>
    $(document).ready(function() {
        // Bind submit event of the form
        $('#devicein').submit(function(e) {
            e.preventDefault(); // Prevent form submission

            // Get the form data
            var formData = $(this).serialize();

            // Send AJAX request
            $.ajax({
                url: '<?php echo site_url("admin/Employees/add_device"); ?>',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    // Handle the response from the server
                    console.log(response);
                    Swal.fire({
                        title: 'Success!',
                        text: response,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                }
            });
        });
    });
</script>

<script>
    $(document).ready(function() {
        // Bind submit event of the form
        $('#nda_info').submit(function(e) {
            e.preventDefault(); // Prevent form submission
            // Get the form data
            var formData = $(this).serialize();
            // Send AJAX request
            $.ajax({
                url: '<?php echo site_url("admin/Employees/nda"); ?>',
                type: 'POST',
                data: formData,
                success: function(response) {
                    // Handle the response from the server
                    console.log(response);
                    Swal.fire({
                        title: 'Success!',
                        text: response,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                },
                // error: function(xhr, status, error) {
                //     console.log(xhr.responseText);
                // }
            });
        });
    });
</script>
<script>
    function nda_update_click() {
        var active = $('#nda_status').val();
        if (active == 1) {
            $('#nda_start').fadeIn(500);
            $('#nda_end').fadeIn(500);
        } else {
            $('#nda_start').fadeOut(500);
            $('#nda_end').fadeOut(500);
        }
    }
    nda_update_click()
</script>

<script>
    $(document).ready(function() {
        $('#emp_contact_no').on('input change', function() {
            $('#emp_job_cell_phone').val($(this).val());
        });
        $('#emp_job_cell_phone').on('input change', function() {
            $('#emp_contact_no').val($(this).val());
        });
        $('#basic_info input[name="address"]').on('input change', function() {
            $('#emp_address').val($(this).val());
        });
        $('#basic_info input[name="per_address"]').on('input change', function() {
            $('#emp_per_address').val($(this).val());
        });
        $('#basic_info input[name="email"]').on('input change', function() {
            $('#emp_job_email').val($(this).val());
        });
        $('#basic_info input[name="contact_no"]').on('input change', function() {
            $('#emp_contact_no, #emp_job_cell_phone').val($(this).val());
        });
        $('#emp_info_form_form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                url: '<?php echo site_url("admin/employees/save_employee_info_form"); ?>',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.error && response.error !== '') {
                        $('#basic_info input[name="address"]').val($('#emp_address').val());
                        $('#basic_info input[name="per_address"]').val($('#emp_per_address').val());
                        $('#basic_info input[name="email"]').val($('#emp_job_email').val());
                        $('#basic_info input[name="contact_no"]').val($('#emp_contact_no').val());
                        $('#basic_info input[name="date_of_birth"]').val($('#emp_birth_date').val());
                        Swal.fire({
                            title: 'Error!',
                            text: response.error,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        $('#basic_info input[name="address"]').val($('#emp_address').val());
                        $('#basic_info input[name="per_address"]').val($('#emp_per_address').val());
                        $('#basic_info input[name="email"]').val($('#emp_job_email').val());
                        $('#basic_info input[name="contact_no"]').val($('#emp_contact_no').val());
                        $('#basic_info input[name="date_of_birth"]').val($('#emp_birth_date').val());
                        Swal.fire({
                            title: 'Success!',
                            text: response.result || 'Employee Information Form updated successfully.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred while saving information.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });
    });

    function printEmpInfoForm() {
        function getVal(id) {
            var el = document.getElementById(id);
            if (!el) return '';
            if (el.tagName === 'SELECT') {
                return (el.options && el.selectedIndex >= 0 && el.options[el.selectedIndex]) ? el.options[el.selectedIndex].text : '';
            }
            return el.value || '';
        }

        var fullName = getVal('emp_full_name');
        var fatherName = getVal('emp_father_name');
        var motherName = getVal('emp_mother_name');
        var perAddress = getVal('emp_per_address');
        var bloodGroup = getVal('emp_blood_group');
        var address = getVal('emp_address');
        var cellPhone = getVal('emp_contact_no');
        var homePhone = getVal('emp_home_phone');
        var emailId = getVal('emp_email_id');
        var nationalId = getVal('emp_national_id');
        var birthDate = getVal('emp_birth_date');
        var maritalStatus = getVal('emp_marital_status');
        var spouseName = getVal('emp_spouse_name');
        var spouseEmployer = getVal('emp_spouse_employer');
        var spousePhone = getVal('emp_spouse_phone');

        var designation = getVal('emp_designation_id');
        var teamLeader = getVal('emp_team_leader');
        var workLocation = getVal('emp_location_id');
        var jobEmail = getVal('emp_job_email');
        var workPhone = getVal('emp_work_phone');
        var jobCellPhone = getVal('emp_job_cell_phone');
        var joiningDate = getVal('emp_joining_date');
        var salary = getVal('emp_salary');

        var emgName = getVal('emg_full_name');
        var emgAddress = getVal('emg_address');
        var emgPhone = getVal('emg_phone_no');
        var emgRelation = getVal('emg_relationship');

        var printDoc = '<!DOCTYPE html><html><head><title>Employee Information Form</title>' +
            '<style>' +
            '@page { size: A4; margin: 15mm 20mm; }' +
            'body { font-family: "Segoe UI", Arial, sans-serif; font-size: 14px; color: #111; margin: 0; padding: 20px; line-height: 1.6; }' +
            '.header-title { text-align: center; font-size: 20px; font-weight: bold; margin-bottom: 25px; color: #222; }' +
            '.sec-header { font-size: 15px; font-weight: bold; text-decoration: underline; margin-top: 25px; margin-bottom: 15px; color: #111; }' +
            '.field-row { display: flex; align-items: flex-end; margin-bottom: 14px; width: 100%; }' +
            '.field-col-half { display: flex; align-items: flex-end; width: 48%; }' +
            '.field-col-spacer { width: 4%; }' +
            '.label { font-weight: normal; white-space: nowrap; padding-right: 6px; font-size: 14px; color: #111; }' +
            '.line-val { flex: 1; border-bottom: 1px solid #444; min-height: 20px; padding-left: 6px; font-size: 14px; color: #000; }' +
            '.full-line { width: 100%; border-bottom: 1px solid #444; min-height: 20px; margin-bottom: 14px; }' +
            '</style></head><body>' +
            '<div class="header-title">Employee Information Form</div>' +

            '<!-- Section 1: Employee Information -->' +
            '<div class="sec-header">Employee Information</div>' +

            '<div class="field-row">' +
            '  <div class="field-col-half"><span class="label">Full Name:</span><div class="line-val">' + fullName + '</div></div>' +
            '  <div class="field-col-spacer"></div>' +
            '  <div class="field-col-half"><span class="label">Personal E-mail:</span><div class="line-val">' + emailId + '</div></div>' +
            '</div>' +
            '<div class="field-row">' +
            '  <div class="field-col-half"><span class="label">Father\'s Name:</span><div class="line-val">' + fatherName + '</div></div>' +
            '  <div class="field-col-spacer"></div>' +
            '  <div class="field-col-half"><span class="label">Mother\'s Name:</span><div class="line-val">' + motherName + '</div></div>' +
            '</div>' +
            '<div class="field-row"><span class="label">Present Address:</span><div class="line-val">' + address + '</div></div>' +
            '<div class="field-row"><span class="label">Permanent Address:</span><div class="line-val">' + perAddress + '</div></div>' +
            '<div class="field-row"><span class="label">Blood Group:</span><div class="line-val">' + bloodGroup + '</div></div>' +

            '<div class="full-line"></div>' +

            '<div class="field-row">' +
            '  <div class="field-col-half"><span class="label">Cell Phone:</span><div class="line-val">' + cellPhone + '</div></div>' +
            '  <div class="field-col-spacer"></div>' +
            '  <div class="field-col-half"><span class="label">Home Phone:</span><div class="line-val">' + homePhone + '</div></div>' +
            '</div>' +


            '<div class="field-row"><span class="label">National ID:</span><div class="line-val">' + nationalId + '</div></div>' +

            '<div class="field-row">' +
            '  <div class="field-col-half"><span class="label">Birth Date:</span><div class="line-val">' + birthDate + '</div></div>' +
            '  <div class="field-col-spacer"></div>' +
            '  <div class="field-col-half"><span class="label">Marital Status:</span><div class="line-val">' + maritalStatus + '</div></div>' +
            '</div>' +

            '<div class="field-row"><span class="label">Spouse\'s Name:</span><div class="line-val">' + spouseName + '</div></div>' +
            '<div class="field-row"><span class="label">Spouse\'s Employer:</span><div class="line-val">' + spouseEmployer + '</div></div>' +
            '<div class="field-row"><span class="label">Spouse\'s Phone No:</span><div class="line-val">' + spousePhone + '</div></div>' +

            '<!-- Section 2: Job Information -->' +
            '<div class="sec-header">Job Information:</div>' +

            '<div class="field-row">' +
            '  <div class="field-col-half"><span class="label">Job Designation:</span><div class="line-val">' + designation + '</div></div>' +
            '  <div class="field-col-spacer"></div>' +
            '  <div class="field-col-half"><span class="label">Team leader:</span><div class="line-val">' + teamLeader + '</div></div>' +
            '</div>' +

            '<div class="field-row"><span class="label">Work Location:</span><div class="line-val">' + workLocation + '</div></div>' +
            '<div class="field-row"><span class="label">E-mail:</span><div class="line-val">' + jobEmail + '</div></div>' +

            '<div class="field-row">' +
            '  <div class="field-col-half"><span class="label">Work Phone:</span><div class="line-val">' + workPhone + '</div></div>' +
            '  <div class="field-col-spacer"></div>' +
            '  <div class="field-col-half"><span class="label">Cell Phone:</span><div class="line-val">' + jobCellPhone + '</div></div>' +
            '</div>' +

            '<div class="field-row">' +
            '  <div class="field-col-half"><span class="label">Joining Date:</span><div class="line-val">' + joiningDate + '</div></div>' +
            '  <div class="field-col-spacer"></div>' +
            '  <div class="field-col-half"><span class="label">Salary:</span><div class="line-val">' + salary + '</div></div>' +
            '</div>' +

            '<!-- Section 3: Emergency Contact Information -->' +
            '<div class="sec-header">Emergency Contact Information</div>' +

            '<div class="field-row"><span class="label">Full Name:</span><div class="line-val">' + emgName + '</div></div>' +
            '<div class="field-row"><span class="label">Address:</span><div class="line-val">' + emgAddress + '</div></div>' +
            '<div class="full-line"></div>' +

            '<div class="field-row">' +
            '  <div class="field-col-half"><span class="label">Phone No:</span><div class="line-val">' + emgPhone + '</div></div>' +
            '  <div class="field-col-spacer"></div>' +
            '  <div class="field-col-half"><span class="label">Relationship:</span><div class="line-val">' + emgRelation + '</div></div>' +
            '</div>' +

            '</body></html>';

        var printWindow = window.open('', '', 'height=850,width=1000');
        printWindow.document.write(printDoc);
        printWindow.document.close();
        printWindow.focus();
        setTimeout(function() {
            printWindow.print();
            printWindow.close();
        }, 500);
    }
</script>
