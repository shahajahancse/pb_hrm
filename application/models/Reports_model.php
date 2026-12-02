<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Reports_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model("Timesheet_model");
        $this->load->model("Attendance_model");
        $this->load->model("Inventory_model");
        $this->load->model("Reports_model");
        $this->load->model("Lunch_model");
        $this->load->model("Xin_model");
        $this->load->model("Job_card_model");
        $this->load->library('upload');
    }

    function get_single_bill($emp = null, $first_date = null, $second_date = null, $type = null, $status = null) {
        $this->db->select('bill.*, p.title as purpose');
		$this->db->from('bill_requisition bill');
		$this->db->join('xin_payment_out_purpose p', 'p.id = bill.type', 'left');
        if ($emp != "") {
            $this->db->where('bill.user_id', $emp);
        }
        if ($first_date != "" && $second_date != "") {
            $this->db->where('bill.created_at >=', $first_date . ' 00:00:00');
            $this->db->where('bill.created_at <=', $second_date . ' 23:59:59');
        }
        if ($type != "") {
            $this->db->where('bill.type', $type);
        }
        if ($status != "") {
            $this->db->where('bill.status', $status);
        }
		$data = $this->db->order_by('bill.id', 'desc')->get()->result();
        return $data;
    }

    // get payslip list> reports
    public function get_payslip_list($cid, $eid, $re_date)
    {
        if ($eid == '' || $eid == 0) {

            $sql = 'SELECT * from xin_salary_payslips where salary_month = ? and company_id = ?';
            $binds = array($re_date, $cid);
            $query = $this->db->query($sql, $binds);

            return $query;
        } else {

            $sql = 'SELECT * from xin_salary_payslips where employee_id = ? and salary_month = ? and company_id = ?';
            $binds = array($eid, $re_date, $cid);
            $query = $this->db->query($sql, $binds);

            return $query;
        }
    }
    // get training list> reports
    public function get_training_list($cid, $sdate, $edate)
    {

        $sql = 'SELECT * from `xin_training` where company_id = ? and start_date >= ? and finish_date <= ?';
        $binds = array($cid, $sdate, $edate);
        $query = $this->db->query($sql, $binds);

        return $query;
    }
    // get leave list> reports
    public function get_leave_application_list()
    {

        $sql = 'SELECT * from `xin_leave_applications` group by employee_id';
        $query = $this->db->query($sql);
        return $query;
    }
    // get filter leave list> reports
    public function get_leave_application_filter_list($sd, $ed, $user_id, $company_id)
    {

        $sql = 'SELECT * from `xin_leave_applications` where company_id = ? and employee_id = ? and from_date >= ? and to_date <= ? group by employee_id';
        $binds = array($company_id, $user_id, $sd, $ed);
        $query = $this->db->query($sql, $binds);
        return $query;
    }

    // get pending leave list> reports
    public function get_pending_leave_application_list($employee_id)
    {

        $sql = 'SELECT * from `xin_leave_applications` where employee_id = ? and status = ?';
        $binds = array($employee_id, 1);
        $query = $this->db->query($sql, $binds);
        return $query->num_rows();
    }
    // get approved leave list> reports
    public function get_approved_leave_application_list($employee_id)
    {

        $sql = 'SELECT * from `xin_leave_applications` where employee_id = ? and status = ?';
        $binds = array($employee_id, 2);
        $query = $this->db->query($sql, $binds);
        return $query->num_rows();
    }
    // get upcoming leave list> reports
    public function get_upcoming_leave_application_list($employee_id)
    {

        $sql = 'SELECT * from `xin_leave_applications` where employee_id = ? and status = ?';
        $binds = array($employee_id, 4);
        $query = $this->db->query($sql, $binds);
        return $query->num_rows();
    }
    // get rejected leave list> reports
    public function get_rejected_leave_application_list($employee_id)
    {

        $sql = 'SELECT * from `xin_leave_applications` where employee_id = ? and status = ?';
        $binds = array($employee_id, 3);
        $query = $this->db->query($sql, $binds);
        return $query->num_rows();
    }
    // get only pending leave list> reports
    public function get_pending_leave_list($employee_id, $status)
    {

        $sql = 'SELECT * from `xin_leave_applications` where employee_id = ? and status = ?';
        $binds = array($employee_id, $status);
        $query = $this->db->query($sql, $binds);
        return $query;
    }
    // get project list> reports
    public function get_project_list($projId, $projStatus)
    {

        if ($projId == 0 && $projStatus == 'all') {
            return $query = $this->db->query("SELECT * FROM `xin_projects`");
        } else if ($projId == 0 && $projStatus != 'all') {
            $sql = 'SELECT * from `xin_projects` where status = ?';
            $binds = array($projStatus);
            $query = $this->db->query($sql, $binds);
            return $query;
        } else if ($projId != 0 && $projStatus == 'all') {
            $sql = 'SELECT * from `xin_projects` where project_id = ?';
            $binds = array($projId);
            $query = $this->db->query($sql, $binds);
            return $query;
        } else if ($projId != 0 && $projStatus != 'all') {
            $sql = 'SELECT * from `xin_projects` where project_id = ? and status = ?';
            $binds = array($projId, $projStatus);
            $query = $this->db->query($sql, $binds);
            return $query;
        }
    }
    // get employee projects
    public function get_employee_projectsx($id)
    {

        $sql = "SELECT * FROM `xin_projects` where assigned_to like '%$id,%' or assigned_to like '%,$id%' or assigned_to = '$id'";
        $binds = array($id);
        $query = $this->db->query($sql, $binds);
        return $query;
    }

    // get task list> reports
    public function get_task_list($taskId, $taskStatus)
    {

        if ($taskId == 0 && $taskStatus == 4) {
            return $query = $this->db->query("SELECT * FROM xin_tasks");
        } else if ($taskId == 0 && $taskStatus != 4) {
            $sql = 'SELECT * from xin_tasks where task_status = ?';
            $binds = array($taskStatus);
            $query = $this->db->query($sql, $binds);
            return $query;
        } else if ($taskId != 0 && $taskStatus == 4) {
            $sql = 'SELECT * from xin_tasks where task_id = ?';
            $binds = array($taskId);
            $query = $this->db->query($sql, $binds);
            return $query;
        } else if ($taskId != 0 && $taskStatus != 4) {
            $sql = 'SELECT * from xin_tasks where task_id = ? and task_status = ?';
            $binds = array($taskId, $taskStatus);
            $query = $this->db->query($sql, $binds);
            return $query;
        }
    }

    // get roles list> reports
    public function get_roles_employees($role_id)
    {
        if ($role_id == 0) {
            return $query = $this->db->query("SELECT * FROM xin_employees");
        } else {
            $sql = 'SELECT * from xin_employees where user_role_id = ? AND user_role_id != 10';
            $binds = array($role_id);
            $query = $this->db->query($sql, $binds);
            return $query;
        }
    }

    // get employees list> reports
    public function get_employees_reports($company_id, $department_id, $designation_id)
    {
        if ($company_id == 0 && $department_id == 0 && $designation_id == 0) {
            return $query = $this->db->query("SELECT * FROM xin_employees");
        } else if ($company_id != 0 && $department_id == 0 && $designation_id == 0) {
            $sql = 'SELECT * from xin_employees where company_id = ?';
            $binds = array($company_id);
            $query = $this->db->query($sql, $binds);
            return $query;
        } else if ($company_id != 0 && $department_id != 0 && $designation_id == 0) {
            $sql = 'SELECT * from xin_employees where company_id = ? and department_id = ?';
            $binds = array($company_id, $department_id);
            $query = $this->db->query($sql, $binds);
            return $query;
        } else if ($company_id != 0 && $department_id != 0 && $designation_id != 0) {
            $sql = 'SELECT * from xin_employees where company_id = ? and department_id = ? and designation_id = ?';
            $binds = array($company_id, $department_id, $designation_id);
            $query = $this->db->query($sql, $binds);
            return $query;
        } else {
            return $query = $this->db->query("SELECT * FROM xin_employees");
        }
    }

    public function get_empolyees($status)
    {
        $this->db->select('user_id as emp_id, first_name, last_name');
        if ($status == 1) {
            $this->db->where_in('status', $status);
        } else if ($status == 4) {
            $this->db->where('status', $status);
        } else if ($status == 5) {
            $this->db->where_in('status', $status);
        } else if ($status == 2 || $status == 3 || $status == 18) {
            $this->db->where_in('status', [1, 4, 5]);
        } else {
            $this->db->where_in('status', $status);
        }
        $this->db->where('company_id', 1);
        $this->db->order_by('user_id', 'asc');
        return $result = $this->db->get('xin_employees')->result();
    }

    public function all_done_report($emp_ids = null, $first_date = null, $second_date = null)
    {
        $this->db->select('
			xin_employees.user_id,
			xin_employees.first_name,
			xin_employees.last_name,
			xin_employees.email,
			xin_employees.contact_no,
			xin_employees.address,
			xin_employees.note_file,
			xin_employees.remark,
            xin_employees.user_password,
			xin_employees.basic_salary,
			xin_employees.notify_incre_prob as next_incre_date,
			xin_employees.date_of_joining,
			xin_employees.status,

			xin_departments.department_name,
			xin_designations.designation_name,

			xin_employee_incre_prob.status as instatus,
			xin_employee_incre_prob.old_salary,
			xin_employee_incre_prob.new_salary,
			xin_employee_incre_prob.effective_date as last_incre_date,
		')
            ->from('xin_employees')
            ->join('xin_departments', 'xin_employees.department_id = xin_departments.department_id', 'left')
            ->join('xin_designations', 'xin_employees.designation_id = xin_designations.designation_id', 'left')
            ->join('xin_employee_incre_prob', 'xin_employees.user_id = xin_employee_incre_prob.emp_id', 'left');

        if (!empty($emp_ids)) {
            $this->db->where_in('xin_employees.user_id', $emp_ids);
        }
        $this->db->where_in('xin_employees.status', array(1, 4, 5));
        $this->db->where('xin_employee_incre_prob.effective_date between "' . $first_date . '" AND "' . $second_date . '"');
        $this->db->order_by('xin_employee_incre_prob.effective_date', 'DESC');
        // $this->db->group_by('xin_employees.user_id');
        $data = $this->db->get()->result();
        return $data;
    }

    public function all_pending_report($emp_ids = null, $first_date = null, $second_date = null)
    {

        $this->db->select('
			xin_employees.user_id,
			xin_employees.first_name,
			xin_employees.last_name,
			xin_employees.email,
			xin_employees.contact_no,
			xin_employees.address,
			xin_employees.note_file,
			xin_employees.remark,
            xin_employees.user_password,
			xin_employees.basic_salary,
			xin_employees.notify_incre_prob as next_incre_date,
			xin_employees.date_of_joining,
			xin_employees.status,

			xin_departments.department_name,
			xin_designations.designation_name,

			xin_employee_incre_prob.old_salary,
			xin_employee_incre_prob.new_salary,
			xin_employee_incre_prob.effective_date as last_incre_date,
		')
            ->from('xin_employees')
            ->join('xin_departments', 'xin_employees.department_id = xin_departments.department_id', 'left')
            ->join('xin_designations', 'xin_employees.designation_id = xin_designations.designation_id', 'left')
            ->join('xin_employee_incre_prob', 'xin_employees.user_id = xin_employee_incre_prob.emp_id', 'left');

        if (!empty($emp_ids)) {
            $this->db->where_in('xin_employees.user_id', $emp_ids);
        }
        $this->db->where_in('xin_employees.status', array(1, 4, 5));
        $this->db->where('xin_employees.notify_incre_prob between "' . $first_date . '" AND "' . $second_date . '"');
        $this->db->order_by('xin_employee_incre_prob.effective_date', 'DESC');
        // $this->db->group_by('xin_employees.user_id');
        $data = $this->db->get()->result();
        return $data;
    }

    public function done_inc_pro_prb_report($emp_ids = null, $status = null, $first_date = null, $second_date = null)
    {

        $this->db->select('
			xin_employees.user_id,
			xin_employees.first_name,
			xin_employees.last_name,
			xin_employees.email,
			xin_employees.contact_no,
			xin_employees.address,
			xin_employees.note_file,
			xin_employees.remark,
            xin_employees.user_password,
			xin_employees.basic_salary,
			xin_employees.notify_incre_prob as next_incre_date,
			xin_employees.date_of_joining,
			xin_employees.status,

			xin_departments.department_name,
			xin_designations.designation_name,

			xin_employee_incre_prob.old_salary,
			xin_employee_incre_prob.new_salary,
			xin_employee_incre_prob.effective_date as last_incre_date,
		')
            ->from('xin_employees')
            ->join('xin_departments', 'xin_employees.department_id = xin_departments.department_id', 'left')
            ->join('xin_designations', 'xin_employees.designation_id = xin_designations.designation_id', 'left')
            ->join('xin_employee_incre_prob', 'xin_employees.user_id = xin_employee_incre_prob.emp_id', 'left');

        $this->db->where_in('xin_employees.user_id', $emp_ids);
        $this->db->where('xin_employee_incre_prob.status', $status);
        $this->db->where('xin_employee_incre_prob.effective_date between "' . $first_date . '" AND "' . $second_date . '"');

        $this->db->order_by('xin_employee_incre_prob.effective_date', 'DESC');
        // $this->db->group_by('xin_employees.user_id');
        $data = $this->db->get()->result();
        return $data;
    }

    public function pending_inc_pro_prb_report($emp_ids = null, $status = null, $first_date = null, $second_date = null)
    {

        $this->db->select('
			xin_employees.user_id,
			xin_employees.first_name,
			xin_employees.last_name,
			xin_employees.email,
			xin_employees.contact_no,
			xin_employees.address,
			xin_employees.note_file,
			xin_employees.remark,
            xin_employees.user_password,
			xin_employees.basic_salary,
			xin_employees.notify_incre_prob as next_incre_date,
			xin_employees.date_of_joining,
			xin_employees.status,

			xin_departments.department_name,
			xin_designations.designation_name,

			xin_employee_incre_prob.old_salary,
			xin_employee_incre_prob.new_salary,
			xin_employee_incre_prob.effective_date as last_incre_date,
		')
            ->from('xin_employees')
            ->join('xin_departments', 'xin_employees.department_id = xin_departments.department_id', 'left')
            ->join('xin_designations', 'xin_employees.designation_id = xin_designations.designation_id', 'left')
            ->join('xin_employee_incre_prob', 'xin_employees.user_id = xin_employee_incre_prob.emp_id', 'left');

        $this->db->where_in('xin_employees.user_id', $emp_ids);
        $this->db->where('xin_employees.status', $status);
        $this->db->where('xin_employees.notify_incre_prob between "' . $first_date . '" AND "' . $second_date . '"');

        $this->db->order_by('xin_employee_incre_prob.effective_date', 'DESC');
        // $this->db->group_by('xin_employees.user_id');
        $data = $this->db->get()->result();
        return $data;
    }

    public function show_report($emp_ids = null, $status = null, $first_date = null, $second_date = null)
    {
        $this->db->select('
			xin_employees.user_id,
			xin_employees.first_name,
			xin_employees.last_name,
			xin_departments.department_name,
			xin_designations.designation_name,
			(SELECT lead_employees.first_name FROM xin_employees AS lead_employees WHERE lead_employees.user_id = xin_employees.lead_user_id) AS lead_first_name,
			(SELECT lead_employees.last_name FROM xin_employees AS lead_employees WHERE lead_employees.user_id = xin_employees.lead_user_id) AS lead_last_name,
			xin_employees.email,
			xin_employees.contact_no,
			xin_employees.address,
			xin_employees.password,
			xin_employees.note_file,
			xin_employees.remark,
            xin_employees.user_password,
			xin_employees.basic_salary,
			xin_employees.status,
			xin_employee_incre_prob.old_salary,
			xin_employee_incre_prob.new_salary,
			xin_employee_incre_prob.effective_date as last_incre_date,
			xin_employees.notify_incre_prob as next_incre_date,
			xin_employees.date_of_joining,
			DATEDIFF(NOW(), xin_employees.date_of_joining) AS duration,
		')
            ->from('xin_employees')
            ->join('xin_departments', 'xin_employees.department_id = xin_departments.department_id', 'left')
            ->join('xin_designations', 'xin_employees.designation_id = xin_designations.designation_id', 'left')
            // ->join('xin_employee_incre_prob', 'xin_employees.user_id = xin_employee_incre_prob.emp_id', 'left');
            ->join(
                "(SELECT p.*
                FROM xin_employee_incre_prob p
                INNER JOIN (
                        SELECT MAX(id) AS id
                        FROM xin_employee_incre_prob
                        GROUP BY emp_id
                ) x
                ON p.id = x.id
                ) xin_employee_incre_prob",
                "xin_employees.user_id = xin_employee_incre_prob.emp_id",
                "left",
                false
            );

        if ($emp_ids != null) {
            $this->db->where_in('xin_employees.user_id', $emp_ids);
        }

        if ($status == 1) {
            //$this->db->where_in('xin_employees.status', [1, 4, 5]);
            if ($first_date != null && $second_date != null) {
                $this->db->where('xin_employees.date_of_joining between "' . $first_date . '" AND "' . $second_date . '"');
            }
            $this->db->order_by('xin_employees.date_of_joining', 'ASC');
        }

        if (($first_date != null && $second_date != null) && $status == 2) {

            $this->db->where('xin_employees.notify_incre_prob between "' . $first_date . '" AND "' . $second_date . '"');
        }

        if ($status == 3) {
            $this->db->where('xin_employees.status', 4);
            if ($first_date != null && $second_date != null) {
                $this->db->where('xin_employees.notify_incre_prob between "' . $first_date . '" AND "' . $second_date . '"');
            }
        }

        if ($status == 4) {
            $this->db->where('xin_employees.status', 5);
            if ($first_date != null && $second_date != null) {
                $this->db->where('xin_employees.notify_incre_prob between "' . $first_date . '" AND "' . $second_date . '"');
            }
        }

        // $this->db->group_by('xin_employees.user_id');
        // $this->db->order_by('xin_employee_incre_prob.effective_date', 'DESC');
        $data = $this->db->get()->result();
        return $data;
    }

    public function late_report($emp_id, $key, $attendance_date, $second_date)
    {
        $this->db->select('
            xin_employees.user_id as emp_id,
            xin_employees.employee_id,
            xin_employees.first_name,
            xin_employees.last_name,
            xin_employees.department_id,
            xin_employees.designation_id,
            xin_employees.date_of_joining,
            xin_departments.department_name,
            xin_designations.designation_name,
            xin_attendance_time.attendance_date as ad,
            xin_attendance_time.clock_in,
            xin_attendance_time.clock_out,
            xin_attendance_time.attendance_status,
            xin_attendance_time.status,
            xin_attendance_time.late_status
        ');

        $this->db->from('xin_employees');
        $this->db->from('xin_departments');
        $this->db->from('xin_designations');
        $this->db->from('xin_attendance_time');
        $this->db->where("xin_attendance_time.late_status", 1);
        $this->db->where("xin_employees.is_active", 1);
        if ($key == 1) {
            $this->db->where("xin_attendance_time.attendance_date", $attendance_date);
        } else if ($key == 2) {
            $second_date = date('Y-m-d', strtotime("+6 days", strtotime($attendance_date)));
            $this->db->where("xin_attendance_time.attendance_date between '$attendance_date' and '$second_date'");
        } else {
            $this->db->where("xin_attendance_time.attendance_date between '$attendance_date' and '$second_date'");
        }
        $this->db->where_in("xin_attendance_time.employee_id", $emp_id);
        $this->db->where('xin_employees.department_id = xin_departments.department_id');
        $this->db->where('xin_employees.designation_id = xin_designations.designation_id');
        $this->db->where('xin_employees.user_id = xin_attendance_time.employee_id');
        $this->db->order_by('xin_attendance_time.clock_in', "ASC");
        $data = $this->db->get()->result();
        if ($data == '') {
            return "<h4 style='color:red; text-align:center'>Requested list is empty</h4>";
        } else {
            return $data;
        }
    }

    public function show_meeting_report($emp_id, $key, $attendance_date, $second_date)
    {
        // dd( $second_date);
        $this->db->select('empm.id, mr.title,
							em.first_name,
							em.last_name,
							empm.employee_id AS emp_id,
							empm.date,
							empm.out_time,
							empm.in_time,
							empm.status,
							mp.address,
							desig.designation_name
						');
        $this->db->from('xin_employee_move_register as empm');
        $this->db->join('xin_employees as em', 'em.user_id = empm.employee_id');
        $this->db->join('xin_designations as desig', 'em.designation_id = desig.designation_id');
        $this->db->join('xin_employee_move_reason as mr', 'empm.reason = mr.id');
        $this->db->join('xin_employee_move_place as mp', 'empm.place_adress = mp.place_id');
        $this->db->where_in('empm.employee_id', $emp_id);
        if ($key == 1) {
            $this->db->where("empm.date between'$attendance_date' AND'$second_date'");
        } else if ($key == 2) {
            $this->db->where("empm.date between'$attendance_date' AND'$second_date'");
        } else {
            $this->db->where("empm.date between'$attendance_date' AND'$second_date'");
        }
        $this->db->order_by('empm.id', 'DESC');

        return $this->db->get()->result();
        // $d = $this->db->get()->result();
        // dd($this->db->last_query());
    }

    public function get_product_reports_info($first_date = null, $second_date = null, $status = null, $emp_id = null)
    {
        // dd($status);
        $this->db->select('
                    ap.id as a_id,
                    ap.cat_id,
                    ap.device_model,
                    ap.device_name_id,
                    ap.description,
                    ap.status,
                    ap.remark,
                    ap.number,
                    pac.cat_name,
                    pac.cat_short_name,
                    pam.model_name,
                    pam.image,
                    mobile_numbers.number,
                    xin_employees.first_name,
                    xin_employees.last_name,
        ');
        $this->db->from('product_accessories as ap');
        $this->db->join('product_accessories_model as pam', 'ap.device_model = pam.id', 'left');
        $this->db->join('product_accessory_categories as pac', 'ap.cat_id = pac.id', 'left');
        $this->db->join('mobile_numbers', 'ap.number = mobile_numbers.id', 'left');
        $this->db->join('employee_using_device', 'ap.id = employee_using_device.device_id', 'left');
        $this->db->join('xin_employees', 'employee_using_device.user_id = xin_employees.user_id', 'left');
        if ($status == 'all_device_report') {
            $this->db->where_in('ap.status', [1, 2, 3, 4, 5]);
        } else if ($status == 'using') {
            $this->db->where('ap.status',1);
            $this->db->where_in('employee_using_device.user_id', $emp_id);
            // $this->db->order_by('ap.user_id', "ASC");
        } else if ($status == 'store') {
            $this->db->where('ap.status', 2);
            $this->db->order_by('ap.id', "ASC");
        } else if ($status == 'damage') {
            $this->db->where('ap.status', 4);
            $this->db->order_by('ap.id', "ASC");
        } else {
            $this->db->where('ap.cat_id', $status);
            $this->db->order_by('ap.id', "ASC");
        }

        $this->db->order_by('ap.status', "ASC");
        // $this->db->group_by('ap.id');
        return $this->db->get()->result();
    }

    public function device_report(){
        $data['desktop'] =$this->db->select('xin_emp_desktop.*, xin_employees.user_id,xin_employees.first_name, xin_employees.last_name')
                                   ->from('xin_employees')
                                   ->join('xin_emp_desktop','xin_emp_desktop.user_id = xin_employees.user_id')
                                   ->group_by('xin_emp_desktop.id')
                                   ->order_by('xin_emp_desktop.pc_no')
                                   ->get()->result();
        $data['laptop'] =$this->db->select('xin_emp_laptop.*, xin_employees.user_id,xin_employees.first_name, xin_employees.last_name')
                 ->from('xin_employees')
                 ->join('xin_emp_laptop','xin_emp_laptop.user_id = xin_employees.user_id')
                 ->group_by('xin_emp_laptop.id')
                 ->order_by('xin_emp_laptop.laptop_no')
                 ->get()->result();
        return $data;
    }
    public function show_store_report(){


        $data =  $this->db->select('product_accessories.*, product_accessories_model.model_name, product_accessory_categories.cat_name, product_accessory_categories.cat_short_name')
                ->from('product_accessories')
                ->join('product_accessories_model','product_accessories_model.id = product_accessories.device_model','LEFT')
                ->join('product_accessory_categories','product_accessory_categories.id = product_accessories_model.cat_id','LEFT')
                ->where('product_accessories.status',2)
                ->where('product_accessories.move_status',2)
                ->group_by('product_accessories.id')
                ->order_by('product_accessories.id', 'ASC')
                ->get()->result();
        return $data;
    }
    public function show_damage_report(){
        $data['laptop'] =$this->db->select('xin_emp_laptop.*, xin_employees.user_id,xin_employees.first_name, xin_employees.last_name')
                 ->from('xin_emp_laptop,xin_employees')
                 ->where('xin_emp_laptop.status',3)
                 ->group_by('xin_emp_laptop.id')
                 ->get()->result();
        // dd($data);
        return $data;
    }
    public function show_move_report($first_date = null, $second_date = null, $status = null, $emp_id = null)
    {
        $this->db->select('
			xin_employees.first_name,
			xin_employees.last_name,
			move_list.*,
			product_accessories_model.model_name,
			product_accessory_categories.cat_name,
			product_accessory_categories.cat_short_name,
			product_accessories.device_name_id,
			xin_departments.department_name,
			xin_designations.designation_name,
        ');
        $this->db->from('move_list');
        $this->db->join('xin_employees', 'xin_employees.user_id = move_list.user_id', 'left');
        $this->db->join('product_accessories_model', 'product_accessories_model.id = move_list.device_id', 'left');
        $this->db->join('product_accessory_categories', 'product_accessories_model.cat_id = product_accessory_categories.id', 'left');
        $this->db->join('product_accessories', 'product_accessories.device_model = move_list.device_id', 'left');
        $this->db->join('xin_departments', 'xin_departments.department_id = xin_employees.department_id');
        $this->db->join('xin_designations', 'xin_designations.designation_id = xin_employees.designation_id');
        $this->db->where_in('product_accessories.status', 5);

        if ($status == 'daily') {
            $this->db->where('move_list.created_at', $first_date);
        }
        if ($status == 'weekly') {
            $second_date = date('Y-m-d', strtotime('+6 days' . $first_date));
            $this->db->where('move_list.created_at between  "' . $first_date . '" AND "' . $second_date . '"');
        }
        if ($status == 'monthly') {
            $this->db->where('move_list.created_at between  "' . $first_date . '" AND "' . $second_date . '"');
        }

        $this->db->order_by('move_list.created_at', "ASC");
        return $this->db->get()->result();
    }

    public function show_mobile_bill_report($first_date = null, $second_date = null, $status = null, $emp_id = null)
    {
        $this->db->select('
			xin_employees.first_name,
			xin_employees.last_name,
			xin_departments.department_name,
			xin_designations.designation_name,
			mobile_bill_requisition.*
        ');
        $this->db->from('xin_employees');
        $this->db->join('xin_departments', 'xin_departments.department_id = xin_employees.department_id');
        $this->db->join('xin_designations', 'xin_designations.designation_id = xin_employees.designation_id');
        $this->db->join('mobile_bill_requisition', 'mobile_bill_requisition.user_id = xin_employees.user_id');
        $this->db->where_in('xin_employees.status', [1, 4, 5]);
        if ($status == 1) {
            $this->db->where('mobile_bill_requisition.created_at between  "' . $first_date . '" AND "' . $second_date . '"');
            $this->db->where('mobile_bill_requisition.status', 1);
        }
        if ($status == 2) {
            $this->db->where('mobile_bill_requisition.created_at between  "' . $first_date . '" AND "' . $second_date . '"');
            $this->db->where('mobile_bill_requisition.status', 2);
        }
        if ($status == 3) {
            $this->db->where('mobile_bill_requisition.created_at between  "' . $first_date . '" AND "' . $second_date . '"');
            $this->db->where('mobile_bill_requisition.status', 3);
        }
        return $this->db->get()->result();
    }

    public function get_movement_reports_info($date)
    {
        $this->db->select('
                    ap.id as a_id,
                    ap.cat_id,
                    ap.device_model,
                    ap.device_name_id,
                    ap.description,
                    ap.status,
                    ap.remark,
                    ap.number,
                    ap.user_id,
                    pac.cat_name,
                    pac.cat_short_name,
                    pam.model_name,
                    pam.image,
                    mobile_numbers.number,
                    xin_employees.first_name,
                    xin_employees.last_name,
        ');
        $this->db->from('product_accessories as ap');
        $this->db->join('product_accessories_model as pam', 'ap.device_model = pam.id', 'left');
        $this->db->join('product_accessory_categories as pac', 'ap.cat_id = pac.id', 'left');
        $this->db->join('mobile_numbers', 'ap.number = mobile_numbers.id', 'left');
        $this->db->join('xin_employees', 'ap.user_id = xin_employees.user_id', 'left');
        $this->db->order_by('ap.status', "ASC");
        $this->db->group_by('ap.id');
        return $this->db->get()->result();
    }
    public function get_product_reports_info_2($status = 'all')
    {
        $this->db->select('
                    ap.id as a_id,
                    ap.cat_id,
                    ap.device_model,
                    ap.device_name_id,
                    ap.description,
                    ap.status,
                    ap.remark,
                    ap.number,
                    ap.user_id,
                    pac.cat_name,
                    pac.cat_short_name,
                    pam.model_name,
                    pam.image,
                    mobile_numbers.number,
                    xin_employees.first_name,
                    xin_employees.last_name,
        ');
        $this->db->from('product_accessories as ap');
        $this->db->join('product_accessories_model as pam', 'ap.device_model = pam.id', 'left');
        $this->db->join('product_accessory_categories as pac', 'ap.cat_id = pac.id', 'left');
        $this->db->join('mobile_numbers', 'ap.number = mobile_numbers.id', 'left');
        $this->db->join('xin_employees', 'ap.user_id = xin_employees.user_id', 'left');

        if ($status == 'all') {
            $this->db->where_in('ap.status', [1, 2, 3, 4, 5]);
        } else if ($status == 'working') {
            $this->db->where('ap.status', 1);
        } else if ($status == 'store') {
            $this->db->where('ap.status', 2);
        }  else if ($status == 'servicing') {
            $this->db->where('ap.status', 3);
        }  else if ($status == 'damage') {
            $this->db->where('ap.status', 4);
        } else {
            $this->db->where('ap.cat_id', 5);
            $this->db->order_by('ap.id', "ASC");
        }

        $this->db->order_by('ap.status', "ASC");
        $this->db->group_by('ap.id');
        return $this->db->get()->result();
    }
    public function leave_application($first_date = null, $second_date = null, $emp_id = null)
    {
        $this->db->select('xin_employees.first_name,xin_departments.department_name,xin_designations.designation_name,xin_employees.last_name,xin_leave_applications.*');
        $this->db->from('xin_leave_applications');
        $this->db->join('xin_employees', 'xin_employees.user_id = xin_leave_applications.employee_id', 'left');
        $this->db->join('xin_departments', 'xin_departments.department_id = xin_employees.department_id', 'left');
        $this->db->join('xin_designations', 'xin_designations.designation_id = xin_employees.designation_id', 'left');
        if ($emp_id != null) {
            $this->db->where_in('xin_leave_applications.employee_id', $emp_id);
        }
        if ($first_date != '' && $second_date != '') {
            $this->db->where('xin_leave_applications.applied_on between "' . $first_date . '" AND "' . $second_date . '"');
        }
        $query = $this->db->order_by('xin_leave_applications.applied_on', 'ASC')->get()->result();
        // dd($query);
        return $query;
    }
    public function get_job_card($emp_id, $first_date, $second_date)
    {

        $this->db->select('
				xin_employees.user_id,
				xin_employees.first_name,
				xin_employees.last_name,
				xin_departments.department_name,
				xin_designations.designation_name,
			');
        $this->db->from('xin_employees');
        $this->db->join('xin_departments', 'xin_departments.department_id = xin_employees.department_id');
        $this->db->join('xin_designations', 'xin_designations.designation_id = xin_employees.designation_id');
        $this->db->where('xin_employees.user_id', $emp_id);
        $info = $this->db->get()->row();
        $emp_data = $this->Job_card_model->emp_job_card($first_date, $second_date, $emp_id);
        $attendance_data = [];
        $leave_count = 0;
        $present_count = 0;
        $holiday_count = 0;
        $extrap_count = 0;
        $att_status = '';
        $day_off_count = 0;
        $late_count = 0;
        $perror_count = 0;
        $early_count = 0;
        $absent_count = 0;
        foreach ($emp_data['emp_data'] as $key => $row) {

            if ($row->status == 'Leave') {
                $leave_type = $this->Job_card_model->get_leave_type($row->attendance_date, $emp_id);
                $att_status = $leave_type;
                $leave_count++;
            } elseif ($row->status == 'Hleave') {
                $leave_type = $this->Job_card_model->get_leave_type($row->attendance_date, $emp_id);
                $att_status = $leave_type;
                $leave_count = $leave_count + 0.5;

                if ($row->attendance_status == 'HalfDay' && $row->status == 'Hleave') {
                    $att_status = $leave_type . '  + HalfDay';
                    $present_count = $present_count + 0.5;
                }
            } elseif ($row->status == 'Holiday') {
                $att_status = "Holiday";
                $holiday_count++;
                if ($row->attendance_status == 'Present' && $row->status == 'Holiday') {
                    $extrap_count = $extrap_count + 1;
                    $att_status = '(Holiday + P)';
                } else {
                    $row->clock_in = "";
                    $row->clock_out = "";
                }

            } elseif ($row->status == 'Off Day') {
                $att_status = "Day Off";
                $day_off_count++;
                if ($row->attendance_status == 'Present' && $row->status == 'Off Day') {
                    $extrap_count = $extrap_count + 1;
                    $att_status = '(Off Day + P)';
                } else {
                    $row->clock_in = "";
                    $row->clock_out = "";
                }

            } else if ($row->attendance_status == 'HalfDay' && $row->status == 'HalfDay') {
                $present_count = $present_count + 0.5;
                $att_status = 'HalfDay';
                $absent_count = $absent_count + 0.5;
            } elseif (($row->clock_in != '' && $row->clock_out != '')) {
                $att_status = "P";
                $present_count++;
                if ($row->attendance_status == 'Meeting') {
                    $att_status = 'Meeting';
                }
            } elseif ($row->clock_in != '' || $row->clock_out != '') {
                $att_status = "P(Error)";
                $perror_count++;
            } else {
                $att_status = "A";
                $absent_count++;
            }
            $part_data = [];

            $part_data['attendance_date'] = $row->attendance_date;

            if ($row->clock_in == "") {
                $part_data['clock_in'] = " ";
            } else {
                $part_data['clock_in'] = date('h:i:s a', strtotime($row->clock_in));
            }
            if ($row->clock_out == "") {
                $part_data['clock_out'] = "&nbsp;";
            } else {
                $part_data['clock_out'] = date('h:i:s a', strtotime($row->clock_out));
            }

            if ($row->late_status == 1) {
                $late_count++;
                $part_data['late'] = 'late';
            } else {
                $part_data['late'] = '';
            }

            $part_data['lunch_in'] = $row->lunch_out != null ? date('h:i:s a', strtotime($row->lunch_out)) : '';

            $part_data['lunch_out'] = $row->lunch_in != null ? date('h:i:s a', strtotime($row->lunch_in)) : '';

            $part_data['att_status'] = $att_status;
            $attendance_data[$key] = $part_data;

        }
        $all_data['info'] = $info;
        $all_data['attendance_data'] = $attendance_data;
        $all_data['leave_count'] = $leave_count;
        $all_data['present_count'] = $present_count;
        $all_data['holiday_count'] = $holiday_count;
        $all_data['extrap_count'] = $extrap_count;
        return $all_data;
    }
    public function get_extra_present($first_date, $second_date)
    {
        $this->db->select('xin_attendance_time.* , xin_employees.first_name, xin_employees.last_name');
        $this->db->from('xin_attendance_time');
        $this->db->join('xin_employees', 'xin_employees.user_id = xin_attendance_time.employee_id');
        $this->db->where('xin_attendance_time.attendance_date >=', $first_date);
        $this->db->where('xin_attendance_time.attendance_date <=', $second_date);
        $this->db->where('xin_attendance_time.attendance_status', 'Present');
        $this->db->where_in('xin_attendance_time.status', array('Off Day', 'Holiday'));
        // $this->db->group_by('xin_attendance_time.employee_id');
        $query = $this->db->get();
        return $query->result();
    }
    public function get_leave_report($emp_id, $first_date, $second_date, $status)
    {

        $this->db->select('xin_leave_applications.*, xin_employees.first_name, xin_employees.last_name');
        $this->db->from('xin_leave_applications');
        $this->db->join('xin_employees', 'xin_employees.user_id = xin_leave_applications.employee_id');
        $this->db->where('xin_leave_applications.from_date >=', $first_date);
        $this->db->where('xin_leave_applications.to_date <=', $second_date);
        $this->db->where('xin_leave_applications.status', $status);
        $this->db->where_in('xin_leave_applications.employee_id', $emp_id);
        $query = $this->db->get();
        return $query->result();
    }
    public function get_attendence_report($emp_id, $first_date, $second_date, $status)
    {

        $this->db->select('xin_attendance_time.*, xin_employees.first_name, xin_employees.last_name');
        $this->db->from('xin_attendance_time');
        $this->db->join('xin_employees', 'xin_employees.user_id = xin_attendance_time.employee_id');
        $this->db->where("xin_attendance_time.attendance_date between '$first_date' and '$second_date'");

        if ($status == 'Present') {
            $this->db->where('xin_attendance_time.status', 'Present');
        } elseif ($status == 'Absent') {
            $this->db->where('xin_attendance_time.status', 'Absent');
        } elseif ($status == 'Late') {
            $this->db->where('xin_attendance_time.status', 'Present');
            $this->db->where('xin_attendance_time.late_status', 1);
        } elseif ($status == 'Early Out') {
            $this->db->where('xin_attendance_time.status', 'Present');
            $this->db->where('xin_attendance_time.early_out_status', 1);
        }

        $this->db->where_in('xin_attendance_time.employee_id', $emp_id);
        $query = $this->db->get();
        return $query->result();
    }
    //wrong
    public function get_requisition_report($first_date, $second_date, $status)
    {
        $this->db->select("
        xin_employees.first_name,
        xin_employees.last_name,
        products.product_name,
        products_requisition_details.*
    ")
            ->from("products_requisition_details")
            ->join('xin_employees', 'products_requisition_details.user_id = xin_employees.user_id', 'left')
            ->join('products', 'products_requisition_details.product_id = products.id', 'left')
            ->where_in('products_requisition_details.status', $status)
            ->where("products_requisition_details.created_at between '$first_date' and '$second_date'")
            ->group_by('products_requisition_details.id')
            ->order_by('products_requisition_details.id', 'desc');
        return $this->db->get()->result();

    }
    public function get_store_in_report($first_date, $second_date, $status=null)
    {
        $this->db->select('
            p.id,
            p.product_id,
            p.quantity,
            p.ap_quantity,
            p.user_id,
            p.status,
            p.created_at,
            p.updated_by,
            emp.first_name,
            emp.last_name,
            products.product_name
            ')->from('products_purches_details as p')
            ->join('xin_employees as emp', 'emp.user_id = p.user_id', 'left')
            ->join('products', 'p.product_id = products.id', 'left');
        $this->db->order_by('p.id', 'desc');
        $this->db->where("p.created_at between '$first_date' and '$second_date'");
        if ($status != null) {
            $this->db->where('p.status', $status);
        }else{
            $this->db->where('p.status', 3);
        }
        return $this->db->get()->result();
    }
    public function get_store_out_report($first_date, $second_date)
    {
        $this->db->select("
        xin_employees.first_name,
        xin_employees.last_name,
        products.product_name,
        products_requisition_details.*
    ")
            ->from("products_requisition_details")
            ->join('xin_employees', 'products_requisition_details.user_id = xin_employees.user_id', 'left')
            ->join('products', 'products_requisition_details.product_id = products.id', 'left')
            ->where_in('products_requisition_details.status', 3)
            ->where("products_requisition_details.created_at between '$first_date' and '$second_date'")
            ->group_by('products_requisition_details.id')
            ->order_by('products_requisition_details.id', 'desc');
        return $this->db->get()->result();

    }
    public function leave_report_monthly_all_employee($date)
    {
        $employee_id = [];
        $first_date = date('Y-m-01', strtotime($date));
        $second_date = date('Y-m-t', strtotime($date));

        $this->db->select('xin_leave_applications.employee_id');
        $this->db->from('xin_leave_applications');
        $this->db->where('xin_leave_applications.from_date between "' . $first_date . '" AND "' . $second_date . '"');
        $query = $this->db->order_by('xin_leave_applications.applied_on', 'ASC')->get()->result();
        foreach ($query as $key => $value) {
            if (!in_array($value->employee_id, $employee_id)) {
                $employee_id[] = $value->employee_id;
            }
        }
        $data = [];

        foreach ($employee_id as $key => $value) {
            $data[$key] = new stdClass(); // Initialize $data[$key] with an empty object
            $this->db->select('
			   xin_employees.user_id as employee_id,
			   xin_employees.first_name,
			   xin_employees.last_name,
			   xin_employees.department_id,
			   xin_employees.designation_id,
			   xin_employees.date_of_joining,
			   xin_departments.department_name,
			   xin_designations.designation_name,
		   ');
            $this->db->from('xin_employees');
            $this->db->from('xin_departments');
            $this->db->from('xin_designations');
            $this->db->where("xin_employees.user_id", $value);
            $this->db->where('xin_employees.department_id = xin_departments.department_id');
            $this->db->where('xin_employees.designation_id = xin_designations.designation_id');

            $r = $this->db->get()->row();
            $l = [];
            $year = date('Y', strtotime($first_date));
            $leave_data_balance = cals_leave($value, $year);
            if (empty($leave_data_balance)) {
                $l['leave_totalel'] = 0;
                $l['leave_totalsl'] = 0;
                $l['leave_calel'] = 0;
                $l['leave_calel_percent'] = 0;
                $l['leave_calsl'] = 0;
                $l['leave_calls_percent'] = 0;
                $l['leave_calls_percent'] = 0;
            } else {
                $l['leave_totalel'] = floatval($leave_data_balance->el_total);
                $l['leave_totalsl'] = floatval($leave_data_balance->sl_total);
                $l['leave_calel'] = floatval($leave_data_balance->el_balanace);
                if (floatval($leave_data_balance->el_total) != 0) {
                    $l['leave_calel_percent'] = (floatval($leave_data_balance->el_total) - floatval($leave_data_balance->el_balanace)) * 100 / floatval($leave_data_balance->el_total);
                } else {
                    $l['leave_calel_percent'] = 0;
                }
                $l['leave_calsl'] = floatval($leave_data_balance->sl_balanace);
                $l['leave_calls_percent'] = 0;
                if (floatval($leave_data_balance->sl_total) != 0) {
                    $l['leave_calls_percent'] = (floatval($leave_data_balance->sl_total) - floatval($leave_data_balance->sl_balanace)) * 100 / floatval($leave_data_balance->sl_total);
                }
            }
            $data[$key]->employee_data = $r; // Access object property directly
            $data[$key]->employee_data->leave_data = $l; // Access object property directly
        }
        return $data;
    }
    public function leave_report_monthly_single_employee($employee_id, $date)
    {
        $data = [];
        $first_date = date('Y-m-01', strtotime($date));
        $second_date = date('Y-m-t', strtotime($date));
        $this->db->select('xin_leave_applications.*');
        $this->db->from('xin_leave_applications');
        $this->db->where('xin_leave_applications.from_date between "' . $first_date . '" AND "' . $second_date . '"');
        $this->db->where('xin_leave_applications.employee_id', $employee_id);
        $leave_data = $this->db->order_by('xin_leave_applications.applied_on', 'ASC')->get()->result();
        $this->db->select('
			   xin_employees.first_name,
			   xin_employees.last_name,
			   xin_employees.department_id,
			   xin_employees.designation_id,
			   xin_employees.date_of_joining,
			   xin_departments.department_name,
			   xin_designations.designation_name,
		   ');
        $this->db->from('xin_employees');
        $this->db->from('xin_departments');
        $this->db->from('xin_designations');
        $this->db->where("xin_employees.user_id", $employee_id);
        $this->db->where('xin_employees.department_id = xin_departments.department_id');
        $this->db->where('xin_employees.designation_id = xin_designations.designation_id');
        $r = $this->db->get()->row();
        $l = [];
        $year = date('Y', strtotime($first_date));
        $leave_data_balance = cals_leave($employee_id, $year);
        if (empty($leave_data_balance)) {
            $l['leave_totalel'] = 0;
            $l['leave_totalsl'] = 0;
            $l['leave_calel'] = 0;
            $l['leave_calel_percent'] = 0;
            $l['leave_calsl'] = 0;
            $l['leave_calls_percent'] = 0;
            $l['leave_calls_percent'] = 0;
        } else {
            $l['leave_totalel'] = floatval($leave_data_balance->el_total);
            $l['leave_totalsl'] = floatval($leave_data_balance->sl_total);
            $l['leave_calel'] = floatval($leave_data_balance->el_balanace);
            if (floatval($leave_data_balance->el_total) != 0) {
                $l['leave_calel_percent'] = (floatval($leave_data_balance->el_total) - floatval($leave_data_balance->el_balanace)) * 100 / floatval($leave_data_balance->el_total);
            } else {
                $l['leave_calel_percent'] = 0;
            }
            $l['leave_calsl'] = floatval($leave_data_balance->sl_balanace);
            $l['leave_calls_percent'] = 0;
            if (floatval($leave_data_balance->sl_total) != 0) {
                $l['leave_calls_percent'] = (floatval($leave_data_balance->sl_total) - floatval($leave_data_balance->sl_balanace)) * 100 / floatval($leave_data_balance->sl_total);
            }
        }
        $data['employee_data'] = $r;
        $data['leave_details'] = $l;
        $data['leave_data'] = $leave_data;
        return $data;
    }
    public function leave_report_yearly_all_employee($date)
    {
        $employee_id = [];
        $first_date = date('Y-m-01', strtotime($date));
        $second_date = date('Y-12-t', strtotime($date));

        $this->db->select('xin_leave_applications.employee_id');
        $this->db->from('xin_leave_applications');
        $this->db->where('xin_leave_applications.from_date between "' . $first_date . '" AND "' . $second_date . '"');
        $query = $this->db->order_by('xin_leave_applications.applied_on', 'ASC')->get()->result();
        foreach ($query as $key => $value) {
            if (!in_array($value->employee_id, $employee_id)) {
                $employee_id[] = $value->employee_id;
            }
        }
        $data = [];

        foreach ($employee_id as $key => $value) {
            $data[$key] = new stdClass(); // Initialize $data[$key] with an empty object
            $this->db->select('
			   xin_employees.user_id as employee_id,
			   xin_employees.first_name,
			   xin_employees.last_name,
			   xin_employees.department_id,
			   xin_employees.designation_id,
			   xin_employees.date_of_joining,
			   xin_departments.department_name,
			   xin_designations.designation_name,
		   ');
            $this->db->from('xin_employees');
            $this->db->from('xin_departments');
            $this->db->from('xin_designations');
            $this->db->where("xin_employees.user_id", $value);
            $this->db->where('xin_employees.department_id = xin_departments.department_id');
            $this->db->where('xin_employees.designation_id = xin_designations.designation_id');

            $r = $this->db->get()->row();
            $l = [];
            $year = date('Y', strtotime($first_date));
            $leave_data_balance = cals_leave($value, $year);
            if (empty($leave_data_balance)) {
                $l['leave_totalel'] = 0;
                $l['leave_totalsl'] = 0;
                $l['leave_calel'] = 0;
                $l['leave_calel_percent'] = 0;
                $l['leave_calsl'] = 0;
                $l['leave_calls_percent'] = 0;
                $l['leave_calls_percent'] = 0;
            } else {
                $l['leave_totalel'] = floatval($leave_data_balance->el_total);
                $l['leave_totalsl'] = floatval($leave_data_balance->sl_total);
                $l['leave_calel'] = floatval($leave_data_balance->el_balanace);
                if (floatval($leave_data_balance->el_total) != 0) {
                    $l['leave_calel_percent'] = (floatval($leave_data_balance->el_total) - floatval($leave_data_balance->el_balanace)) * 100 / floatval($leave_data_balance->el_total);
                } else {
                    $l['leave_calel_percent'] = 0;
                }
                $l['leave_calsl'] = floatval($leave_data_balance->sl_balanace);
                $l['leave_calls_percent'] = 0;
                if (floatval($leave_data_balance->sl_total) != 0) {
                    $l['leave_calls_percent'] = (floatval($leave_data_balance->sl_total) - floatval($leave_data_balance->sl_balanace)) * 100 / floatval($leave_data_balance->sl_total);
                }
            }
            $data[$key]->employee_data = $r; // Access object property directly
            $data[$key]->employee_data->leave_data = $l; // Access object property directly
        }
        return $data;
    }
    public function leave_report_yearly_single_employee($employee_id, $date)
    {
        $data = [];
        $first_date = date('Y-m-01', strtotime($date));
        $second_date = date('Y-12-t', strtotime($date));
        $this->db->select('xin_leave_applications.*');
        $this->db->from('xin_leave_applications');
        $this->db->where('xin_leave_applications.from_date between "' . $first_date . '" AND "' . $second_date . '"');
        $this->db->where('xin_leave_applications.employee_id', $employee_id);
        $leave_data = $this->db->order_by('xin_leave_applications.applied_on', 'ASC')->get()->result();
        $this->db->select('
			   xin_employees.first_name,
			   xin_employees.last_name,
			   xin_employees.department_id,
			   xin_employees.designation_id,
			   xin_employees.date_of_joining,
			   xin_departments.department_name,
			   xin_designations.designation_name,
		   ');
        $this->db->from('xin_employees');
        $this->db->from('xin_departments');
        $this->db->from('xin_designations');
        $this->db->where("xin_employees.user_id", $employee_id);
        $this->db->where('xin_employees.department_id = xin_departments.department_id');
        $this->db->where('xin_employees.designation_id = xin_designations.designation_id');
        $r = $this->db->get()->row();
        $l = [];
        $year = date('Y', strtotime($first_date));
        $leave_data_balance = cals_leave($employee_id, $year);
        if (empty($leave_data_balance)) {
            $l['leave_totalel'] = 0;
            $l['leave_totalsl'] = 0;
            $l['leave_calel'] = 0;
            $l['leave_calel_percent'] = 0;
            $l['leave_calsl'] = 0;
            $l['leave_calls_percent'] = 0;
            $l['leave_calls_percent'] = 0;
        } else {
            $l['leave_totalel'] = floatval($leave_data_balance->el_total);
            $l['leave_totalsl'] = floatval($leave_data_balance->sl_total);
            $l['leave_calel'] = floatval($leave_data_balance->el_balanace);
            if (floatval($leave_data_balance->el_total) != 0) {
                $l['leave_calel_percent'] = (floatval($leave_data_balance->el_total) - floatval($leave_data_balance->el_balanace)) * 100 / floatval($leave_data_balance->el_total);
            } else {
                $l['leave_calel_percent'] = 0;
            }
            $l['leave_calsl'] = floatval($leave_data_balance->sl_balanace);
            $l['leave_calls_percent'] = 0;
            if (floatval($leave_data_balance->sl_total) != 0) {
                $l['leave_calls_percent'] = (floatval($leave_data_balance->sl_total) - floatval($leave_data_balance->sl_balanace)) * 100 / floatval($leave_data_balance->sl_total);
            }
        }
        $data['employee_data'] = $r;
        $data['leave_details'] = $l;
        $data['leave_data'] = $leave_data;
        return $data;
    }

	public function get_advance_salary_report($emp_ids = null, $first_date = null, $second_date = null) {
        // এই লাইনটি কুয়েরির শুরুতে যোগ করুন
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");
		$this->db->select('a.*, e.first_name, e.last_name, e.employee_id as emp_code, d.department_name, dg.designation_name, SUM(a.requested_amount) as total_amount, SUM(a.approved_amount) as total_approved_amount, COUNT(a.id) as total_instalment, MIN(a.effective_month) as effective_month');
		$this->db->from('xin_advance_salaries a');
		$this->db->join('xin_employees e', 'a.emp_id = e.user_id', 'left');
		$this->db->join('xin_departments d', 'e.department_id = d.department_id', 'left');
		$this->db->join('xin_designations dg', 'e.designation_id = dg.designation_id', 'left');

		if (!empty($emp_ids) && is_array($emp_ids)) {
			$this->db->where_in('a.emp_id', $emp_ids);
		}

		$this->db->where('a.status >=', 2);

		if (!empty($first_date) && !empty($second_date)) {
			$this->db->where('a.effective_month >=', $first_date);
			$this->db->where('a.effective_month <=', $second_date);
		} else {
			$this->db->where('a.effective_month >=', date('Y-01-01'));
			$this->db->where('a.effective_month <=', date('Y-12-31'));
		}

		$this->db->group_by(['a.emp_id', 'a.group_id', 'a.created_at']);
		$this->db->order_by('a.effective_month', 'DESC');
		return $this->db->get()->result();
	}

	/* Employee Lifecycle Export Model Helpers */

	public function get_lifecycle_employee_profile($user_id) {
		$this->load->model('Employees_model');
		$this->Employees_model->check_and_create_emp_info_columns();
		$this->db->select('e.*, d.department_name, dg.designation_name, l.location_name, s.shift_name, c.name as company_name');
		$this->db->from('xin_employees e');
		$this->db->join('xin_departments d', 'e.department_id = d.department_id', 'left');
		$this->db->join('xin_designations dg', 'e.designation_id = dg.designation_id', 'left');
		$this->db->join('xin_office_location l', 'e.location_id = l.location_id', 'left');
		$this->db->join('xin_office_shift s', 'e.office_shift_id = s.office_shift_id', 'left');
		$this->db->join('xin_companies c', 'e.company_id = c.company_id', 'left');
		$this->db->where('e.user_id', $user_id);
		return $this->db->get()->row();
	}

	public function get_lifecycle_yearly_attendance($user_id, $joining_date) {
		$start_year = (!empty($joining_date) && $joining_date != '0000-00-00') ? (int)date('Y', strtotime($joining_date)) : (int)date('Y');
		$current_year = (int)date('Y');
		$yearly_data = array();

		// Fetch office shift & off days for the employee
		$off_days = array();
		$emp = $this->db->select('office_shift_id')->where('employee_id', $user_id)->or_where('user_id', $user_id)->get('xin_employees')->row();
		$office_shift_id = ($emp && !empty($emp->office_shift_id)) ? $emp->office_shift_id : 1;
		$shift = $this->db->where('office_shift_id', $office_shift_id)->get('xin_office_shift')->row();
		if (!$shift) {
			$shift = $this->db->where('default_shift', 1)->get('xin_office_shift')->row();
		}

		$days_map = array(
			1 => 'monday', 2 => 'tuesday', 3 => 'wednesday', 
			4 => 'thursday', 5 => 'friday', 6 => 'saturday', 7 => 'sunday'
		);
		if ($shift) {
			foreach ($days_map as $num => $name) {
				$in_col = $name . '_in_time';
				if (empty($shift->$in_col)) {
					$off_days[] = $num;
				}
			}
		}
		if (empty($off_days)) {
			$off_days = array(5, 6); // default Friday & Saturday
		}

		// Fetch published holidays array
		$holiday_dates = array();
		$holidays_db = $this->db->select('start_date, end_date')->get('xin_holidays')->result();
		if (!empty($holidays_db)) {
			foreach ($holidays_db as $h) {
				$cur_h = strtotime($h->start_date);
				$end_h = strtotime($h->end_date);
				while ($cur_h <= $end_h) {
					$holiday_dates[date('Y-m-d', $cur_h)] = true;
					$cur_h = strtotime('+1 day', $cur_h);
				}
			}
		}

		for ($y = $start_year; $y <= $current_year; $y++) {
			$year_start = ($y == $start_year && !empty($joining_date) && $joining_date != '0000-00-00') ? $joining_date : "$y-01-01";
			$year_end   = ($y == $current_year) ? date('Y-m-d') : "$y-12-31";

			if (strtotime($year_start) > strtotime($year_end)) {
				$year_start = "$y-01-01";
			}

			$d_start = new DateTime($year_start);
			$d_end   = new DateTime($year_end);
			$total_days = $d_start->diff($d_end)->days + 1;

			$this->db->select("
				COUNT(time_attendance_id) as total_records,
				SUM(CASE 
					WHEN (
						LOWER(COALESCE(attendance_status, '')) IN ('present','late','half day','halfday')
						OR LOWER(COALESCE(status, '')) IN ('present','late','half day','halfday')
						OR LOWER(COALESCE(hr_status, '')) IN ('present','late','half day','halfday')
						OR (clock_in IS NOT NULL AND clock_in != '' AND clock_in != '00:00:00')
					) THEN 1 ELSE 0 
				END) as total_present,
				SUM(CASE 
					WHEN (
						LOWER(COALESCE(attendance_status, '')) = 'absent'
						OR LOWER(COALESCE(status, '')) = 'absent'
						OR LOWER(COALESCE(hr_status, '')) = 'absent'
					) THEN 1 ELSE 0 
				END) as total_absent,
				SUM(CASE 
					WHEN (
						late_status = 1 OR late_status = '1'
						OR LOWER(COALESCE(attendance_status, '')) = 'late'
						OR LOWER(COALESCE(status, '')) = 'late'
						OR LOWER(COALESCE(hr_status, '')) = 'late'
					) THEN 1 ELSE 0 
				END) as total_late,
				SUM(CASE 
					WHEN (
						LOWER(COALESCE(attendance_status, '')) = 'leave'
						OR LOWER(COALESCE(status, '')) = 'leave'
						OR LOWER(COALESCE(hr_status, '')) = 'leave'
					) THEN 1 ELSE 0 
				END) as total_leave,
				SUM(CASE 
					WHEN (
						LOWER(COALESCE(attendance_status, '')) IN ('weekly off', 'weekend', 'off day')
						OR LOWER(COALESCE(status, '')) IN ('weekly off', 'weekend', 'off day')
						OR LOWER(COALESCE(hr_status, '')) IN ('weekly off', 'weekend', 'off day')
					) THEN 1 ELSE 0 
				END) as total_weekly_off,
				SUM(CASE 
					WHEN (
						LOWER(COALESCE(attendance_status, '')) = 'holiday'
						OR LOWER(COALESCE(status, '')) = 'holiday'
						OR LOWER(COALESCE(hr_status, '')) = 'holiday'
					) THEN 1 ELSE 0 
				END) as total_holiday,
				SUM(CASE 
					WHEN (
						LOWER(COALESCE(attendance_status, '')) IN ('weekly off','weekend','off day')
						OR LOWER(COALESCE(status, '')) IN ('weekly off','weekend','off day')
						OR LOWER(COALESCE(hr_status, '')) IN ('weekly off','weekend','off day')
					) AND (clock_in IS NOT NULL AND clock_in != '' AND clock_in != '00:00:00') THEN 1 ELSE 0 
				END) as worked_weekly_off,
				SUM(CASE 
					WHEN (
						LOWER(COALESCE(attendance_status, '')) = 'holiday'
						OR LOWER(COALESCE(status, '')) = 'holiday'
						OR LOWER(COALESCE(hr_status, '')) = 'holiday'
					) AND (clock_in IS NOT NULL AND clock_in != '' AND clock_in != '00:00:00') THEN 1 ELSE 0 
				END) as worked_holiday
			");
			$this->db->from('xin_attendance_time');
			if ($this->db->field_exists('employee_id', 'xin_attendance_time') && $this->db->field_exists('user_id', 'xin_attendance_time')) {
				$this->db->group_start();
				$this->db->where('employee_id', $user_id);
				$this->db->or_where('user_id', $user_id);
				$this->db->group_end();
			} else if ($this->db->field_exists('employee_id', 'xin_attendance_time')) {
				$this->db->where('employee_id', $user_id);
			} else if ($this->db->field_exists('user_id', 'xin_attendance_time')) {
				$this->db->where('user_id', $user_id);
			}
			$this->db->where('attendance_date >=', $year_start);
			$this->db->where('attendance_date <=', $year_end);
			$att = $this->db->get()->row();

			$this->db->select('SUM(DATEDIFF(to_date, from_date) + 1) as leave_days');
			$this->db->from('xin_leave_applications');
			if ($this->db->field_exists('employee_id', 'xin_leave_applications') && $this->db->field_exists('user_id', 'xin_leave_applications')) {
				$this->db->group_start();
				$this->db->where('employee_id', $user_id);
				$this->db->or_where('user_id', $user_id);
				$this->db->group_end();
			} else if ($this->db->field_exists('employee_id', 'xin_leave_applications')) {
				$this->db->where('employee_id', $user_id);
			} else if ($this->db->field_exists('user_id', 'xin_leave_applications')) {
				$this->db->where('user_id', $user_id);
			}
			$this->db->where('status', 2);
			$this->db->where('from_date >=', $year_start);
			$this->db->where('to_date <=', $year_end);
			$lv = $this->db->get()->row();

			// Calculate calendar weekly offs and holidays
			$calc_weekly_off = 0;
			$calc_holiday = 0;
			$cur_ts = strtotime($year_start);
			$end_ts = strtotime($year_end);
			while ($cur_ts <= $end_ts) {
				$d_str = date('Y-m-d', $cur_ts);
				$w_num = (int)date('N', $cur_ts);
				if (isset($holiday_dates[$d_str])) {
					$calc_holiday++;
				} else if (in_array($w_num, $off_days)) {
					$calc_weekly_off++;
				}
				$cur_ts = strtotime('+1 day', $cur_ts);
			}

			$db_w_off   = $att ? (int)$att->total_weekly_off : 0;
			$db_holiday = $att ? (int)$att->total_holiday : 0;

			$present      = $att ? (int)$att->total_present : 0;
			$db_absent    = $att ? (int)$att->total_absent : 0;
			$late         = $att ? (int)$att->total_late : 0;
			$leave        = ($lv && $lv->leave_days) ? (int)$lv->leave_days : ($att ? (int)$att->total_leave : 0);
			$weekly_off   = max($db_w_off, $calc_weekly_off);
			$holiday      = max($db_holiday, $calc_holiday);
			$working_days = max(0, $total_days - $weekly_off - $holiday);

			if ($att && (int)$att->total_records > 0) {
				$absent = max($db_absent, max(0, $working_days - $present - $leave));
			} else {
				$absent = 0;
			}

			$yearly_data[$y] = array(
				'year'            => $y,
				'period'          => date('d M', strtotime($year_start)) . ' to ' . date('d M', strtotime($year_end)),
				'total_days'      => $total_days,
				'working_days'    => $working_days,
				'present'         => $present,
				'absent'          => $absent,
				'late'            => $late,
				'leave'           => $leave,
				'weekly_off'      => $weekly_off,
				'holiday'         => $holiday,
				'worked_off'      => $att ? (int)$att->worked_weekly_off : 0,
				'worked_holiday'  => $att ? (int)$att->worked_holiday : 0
			);
		}
		return $yearly_data;
	}

	public function get_lifecycle_attendance_details($user_id) {
		$this->db->select('at.*, s.shift_name');
		$this->db->from('xin_attendance_time at');
		$this->db->join('xin_office_shift s', 'at.office_shift_id = s.office_shift_id', 'left');
		$this->db->where('at.employee_id', $user_id);
		$this->db->order_by('at.attendance_date', 'DESC');
		$this->db->limit(1000);
		return $this->db->get()->result();
	}

	public function get_lifecycle_leave_summary($user_id, $joining_date = NULL) {
		$leave_types = array();
		if ($this->db->table_exists('xin_leave_type')) {
			$leave_types = $this->db->get('xin_leave_type')->result();
		}

		$total_sl_quota = 14;
		$total_el_quota = 14;

		if (!empty($leave_types)) {
			foreach ($leave_types as $lt) {
				$tname = strtolower(!empty($lt->type_name) ? $lt->type_name : '');
				if ($lt->leave_type_id == 2 || strpos($tname, 'sick') !== false || strpos($tname, 'sl') !== false || strpos($tname, 'medical') !== false) {
					if (!empty($lt->days_per_year)) {
						$total_sl_quota = (float)$lt->days_per_year;
					}
				} else if ($lt->leave_type_id == 1 || strpos($tname, 'earn') !== false || strpos($tname, 'el') !== false || strpos($tname, 'casual') !== false) {
					if (!empty($lt->days_per_year)) {
						$total_el_quota = (float)$lt->days_per_year;
					}
				}
			}
		}

		$apps = array();
		if ($this->db->table_exists('xin_leave_applications')) {
			$this->db->select('la.*, lt.type_name');
			$this->db->from('xin_leave_applications la');
			$this->db->join('xin_leave_type lt', 'la.leave_type_id = lt.leave_type_id', 'left');
			if ($this->db->field_exists('employee_id', 'xin_leave_applications') && $this->db->field_exists('user_id', 'xin_leave_applications')) {
				$this->db->group_start();
				$this->db->where('la.employee_id', $user_id);
				$this->db->or_where('la.user_id', $user_id);
				$this->db->group_end();
			} else if ($this->db->field_exists('employee_id', 'xin_leave_applications')) {
				$this->db->where('la.employee_id', $user_id);
			} else if ($this->db->field_exists('user_id', 'xin_leave_applications')) {
				$this->db->where('la.user_id', $user_id);
			}
			$apps = $this->db->get()->result();
		}

		$start_year = (!empty($joining_date) && $joining_date != '0000-00-00') ? (int)date('Y', strtotime($joining_date)) : (int)date('Y');
		$current_year = (int)date('Y');

		$years = array();
		for ($y = $current_year; $y >= $start_year; $y--) {
			$years[$y] = (object) array(
				'year'         => $y,
				'total_sl'     => $total_sl_quota,
				'total_el'     => $total_el_quota,
				'used_sl'      => 0,
				'used_el'      => 0,
				'balance_sl'   => $total_sl_quota,
				'balance_el'   => $total_el_quota
			);
		}

		if (!empty($apps)) {
			foreach ($apps as $lv) {
				$is_approved = (isset($lv->status) && ($lv->status == 2 || $lv->status == '2' || $lv->status == 1 || $lv->status == '1'));
				if (!$is_approved) {
					continue;
				}

				$f_date = !empty($lv->from_date) ? $lv->from_date : (!empty($lv->created_at) ? $lv->created_at : '');
				if (empty($f_date)) continue;

				$yr = (int)date('Y', strtotime($f_date));
				if (!isset($years[$yr])) {
					$years[$yr] = (object) array(
						'year'         => $yr,
						'total_sl'     => $total_sl_quota,
						'total_el'     => $total_el_quota,
						'used_sl'      => 0,
						'used_el'      => 0,
						'balance_sl'   => $total_sl_quota,
						'balance_el'   => $total_el_quota
					);
				}

				$from_t = strtotime($lv->from_date);
				$to_t   = !empty($lv->to_date) ? strtotime($lv->to_date) : $from_t;
				$days   = !empty($lv->qty) ? (float)$lv->qty : max(1, (int)(($to_t - $from_t) / 86400 + 1));

				$tname = !empty($lv->type_name) ? strtolower($lv->type_name) : '';
				$is_sl = ($lv->leave_type_id == 2 || strpos($tname, 'sick') !== false || strpos($tname, 'sl') !== false || strpos($tname, 'medical') !== false);

				if ($is_sl) {
					$years[$yr]->used_sl += $days;
				} else {
					$years[$yr]->used_el += $days;
				}
			}
		}

		foreach ($years as $yr => $obj) {
			$obj->balance_sl = max(0, $obj->total_sl - $obj->used_sl);
			$obj->balance_el = max(0, $obj->total_el - $obj->used_el);
		}

		krsort($years);

		return array_values($years);
	}

	public function get_lifecycle_salary_history($user_id) {
		$rows = array();
		if ($this->db->table_exists('xin_salary_payslips')) {
			if (!$this->db->field_exists('lunch_return', 'xin_salary_payslips')) {
				@$this->db->query("ALTER TABLE `xin_salary_payslips` ADD COLUMN `lunch_return` DECIMAL(9,2) DEFAULT 0.00");
			}
			if (!$this->db->field_exists('prev_deduct', 'xin_salary_payslips')) {
				@$this->db->query("ALTER TABLE `xin_salary_payslips` ADD COLUMN `prev_deduct` DECIMAL(9,2) DEFAULT 0.00");
			}
			$deductions = array();
			if ($this->db->field_exists('absent_deduct', 'xin_salary_payslips')) {
				$deductions[] = 'COALESCE(absent_deduct,0)';
			}
			if ($this->db->field_exists('advanced_salary', 'xin_salary_payslips')) {
				$deductions[] = 'COALESCE(advanced_salary,0)';
			}
			if ($this->db->field_exists('lunch_deduct', 'xin_salary_payslips')) {
				$deductions[] = 'COALESCE(lunch_deduct,0)';
			}
			if ($this->db->field_exists('late_deduct', 'xin_salary_payslips')) {
				$deductions[] = 'COALESCE(late_deduct,0)';
			}
			if ($this->db->field_exists('prev_deduct', 'xin_salary_payslips')) {
				$deductions[] = 'COALESCE(prev_deduct,0)';
			}
			$total_deductions_expr = !empty($deductions) ? '(' . implode(' + ', $deductions) . ')' : '0';
			$total_allowances_expr = $this->db->field_exists('total_allowances', 'xin_salary_payslips') ? 'total_allowances' : '0 as total_allowances';
			$this->db->select('
				payslip_id,
				employee_id,
				salary_month as payment_date,
				salary_month as month_year,
				basic_salary,
				net_salary as gross_salary,
				' . $total_allowances_expr . ',
				' . $total_deductions_expr . ' as total_deductions,
				net_salary,
				IF(status = 1 OR status = 2 OR status = "1" OR status = "2", "Paid", "Pending") as status
			');
			$this->db->from('xin_salary_payslips');
			if ($this->db->field_exists('employee_id', 'xin_salary_payslips') && $this->db->field_exists('user_id', 'xin_salary_payslips')) {
				$this->db->group_start();
				$this->db->where('employee_id', $user_id);
				$this->db->or_where('user_id', $user_id);
				$this->db->group_end();
			} else if ($this->db->field_exists('employee_id', 'xin_salary_payslips')) {
				$this->db->where('employee_id', $user_id);
			} else if ($this->db->field_exists('user_id', 'xin_salary_payslips')) {
				$this->db->where('user_id', $user_id);
			}
			$this->db->order_by('salary_month', 'DESC');
			$rows = $this->db->get()->result();
		}

		if (empty($rows) && $this->db->table_exists('xin_make_payment')) {
			$this->db->select('*');
			$this->db->from('xin_make_payment');
			if ($this->db->field_exists('employee_id', 'xin_make_payment') && $this->db->field_exists('user_id', 'xin_make_payment')) {
				$this->db->group_start();
				$this->db->where('employee_id', $user_id);
				$this->db->or_where('user_id', $user_id);
				$this->db->group_end();
			} else if ($this->db->field_exists('employee_id', 'xin_make_payment')) {
				$this->db->where('employee_id', $user_id);
			} else if ($this->db->field_exists('user_id', 'xin_make_payment')) {
				$this->db->where('user_id', $user_id);
			}
			$this->db->order_by('payment_date', 'DESC');
			$rows = $this->db->get()->result();
		}

		if (empty($rows)) {
			return array();
		}

		$yearly = array();
		foreach ($rows as $r) {
			$d_str = !empty($r->payment_date) ? $r->payment_date : (!empty($r->month_year) ? $r->month_year : '');
			$yr = '';
			$mo = '';
			if (!empty($d_str)) {
				if (preg_match('/^(\d{4})[-_\/]?(\d{1,2})/', $d_str, $m)) {
					$yr = $m[1];
					$mo = str_pad($m[2], 2, '0', STR_PAD_LEFT);
				} else {
					$time = strtotime($d_str);
					if ($time) {
						$yr = date('Y', $time);
						$mo = date('m', $time);
					}
				}
			}
			if (empty($yr)) {
				$yr = 'Other';
			}

			if (!isset($yearly[$yr])) {
				$yearly[$yr] = (object) array(
					'year'             => $yr,
					'payment_date'     => $yr,
					'month_year'       => $yr,
					'months'           => array(
						'01' => 0, '02' => 0, '03' => 0, '04' => 0,
						'05' => 0, '06' => 0, '07' => 0, '08' => 0,
						'09' => 0, '10' => 0, '11' => 0, '12' => 0
					),
					'basic_salary'     => 0,
					'gross_salary'     => 0,
					'total_allowances' => 0,
					'total_deductions' => 0,
					'net_salary'       => 0,
					'status'           => 'Paid'
				);
			}

			$net = (float)(!empty($r->net_salary) ? $r->net_salary : 0);
			if (!empty($mo) && isset($yearly[$yr]->months[$mo])) {
				$yearly[$yr]->months[$mo] += $net;
			}

			$yearly[$yr]->basic_salary     += (float)(!empty($r->basic_salary) ? $r->basic_salary : 0);
			$yearly[$yr]->gross_salary     += (float)(!empty($r->gross_salary) ? $r->gross_salary : 0);
			$yearly[$yr]->total_allowances += (float)(!empty($r->total_allowances) ? $r->total_allowances : 0);
			$yearly[$yr]->total_deductions += (float)(!empty($r->total_deductions) ? $r->total_deductions : 0);
			$yearly[$yr]->net_salary       += $net;
		}

		krsort($yearly);

		return array_values($yearly);
	}

	public function get_lifecycle_promotions($user_id) {
		$records = array();

		// 1. Fetch from xin_employee_incre_prob (Increments, Promotions, Probation to Regular, etc.)
		if ($this->db->table_exists('xin_employee_incre_prob')) {
			$this->db->select('
				emip.id,
				emip.effective_date as promotion_date,
				emip.status,
				emip.old_salary,
				emip.new_salary,
				emip.remark as description
			');
			$this->db->from('xin_employee_incre_prob emip');
			$this->db->where('emip.emp_id', $user_id);
			$inc_results = $this->db->get()->result();

			foreach ($inc_results as $row) {
				$type_label = 'Increment';
				if ($row->status == 1) $type_label = 'Probation to Regular';
				elseif ($row->status == 2) $type_label = 'Increment';
				elseif ($row->status == 3) $type_label = 'Promotion';
				elseif ($row->status == 4) $type_label = 'Intern to Probation';
				elseif ($row->status == 5) $type_label = 'Intern to Regular';
				elseif ($row->status == 6) $type_label = 'Salary Review';

				$old_sal = (float)$row->old_salary;
				$new_sal = (float)$row->new_salary;
				$diff    = $new_sal - $old_sal;
				$year    = !empty($row->promotion_date) ? date('Y', strtotime($row->promotion_date)) : '';

				$records[] = (object) array(
					'promotion_date'   => $row->promotion_date,
					'year'             => $year,
					'promotion_title'  => $type_label,
					'old_salary'       => $old_sal,
					'inc_amount'       => $diff,
					'new_salary'       => $new_sal,
					'description'      => $row->description ? $row->description : ''
				);
			}
		}

		// 2. Fetch from xin_employee_promotions (Legacy/Manual Promotions)
		if ($this->db->table_exists('xin_employee_promotions')) {
			$this->db->select('p.*, p.title as promotion_title');
			$this->db->from('xin_employee_promotions p');
			$this->db->where('p.employee_id', $user_id);
			$prom_results = $this->db->get()->result();

			foreach ($prom_results as $prow) {
				$prom_date = !empty($prow->promotion_date) ? $prow->promotion_date : '';
				$year      = !empty($prom_date) ? date('Y', strtotime($prom_date)) : '';

				$records[] = (object) array(
					'promotion_date'   => $prom_date,
					'year'             => $year,
					'promotion_title'  => !empty($prow->promotion_title) ? $prow->promotion_title : 'Promotion',
					'old_salary'       => 0,
					'inc_amount'       => 0,
					'new_salary'       => 0,
					'description'      => !empty($prow->description) ? $prow->description : ''
				);
			}
		}

		// Sort all records by promotion_date DESC
		usort($records, function($a, $b) {
			return strtotime($b->promotion_date) - strtotime($a->promotion_date);
		});

		return $records;
	}

	public function get_lifecycle_transfers($user_id) {
		if (!$this->db->table_exists('xin_employee_transfer')) return array();
		$this->db->select('t.*, d.department_name, l.location_name');
		$this->db->from('xin_employee_transfer t');
		$this->db->join('xin_departments d', 't.transfer_department = d.department_id', 'left');
		$this->db->join('xin_office_location l', 't.transfer_location = l.location_id', 'left');
		$this->db->where('t.employee_id', $user_id);
		$this->db->order_by('t.transfer_date', 'DESC');
		return $this->db->get()->result();
	}

	public function get_lifecycle_loans($user_id) {
		if (!$this->db->table_exists('xin_advance_salaries')) return array();

		$this->db->select('
			MAX(group_id) as group_id,
			MAX(emp_id) as emp_id,
			MAX(type) as type,
			MAX(created_at) as created_at,
			MAX(reason) as reason,
			MAX(status) as status,
			MAX(is_paid) as is_paid,
			COUNT(*) as total_installments,
			SUM(IF(approved_amount > 0, approved_amount, requested_amount)) as advance_amount,
			AVG(IF(approved_amount > 0, approved_amount, requested_amount)) as monthly_deduction,
			MIN(effective_month) as start_month,
			MAX(effective_month) as end_month
		', FALSE);
		$this->db->from('xin_advance_salaries');
		$this->db->where('emp_id', $user_id);
		$this->db->group_by("IF(group_id != '' AND group_id IS NOT NULL, group_id, id)");
		$this->db->order_by('MAX(created_at)', 'DESC');
		return $this->db->get()->result();
	}

	public function get_lifecycle_using_devices($user_id) {
		if (!$this->db->table_exists('employee_using_device')) return array();

		$this->db->select('
			eud.id as eud_id,
			pa.id as device_id,
			pa.device_name_id,
			pa.description,
			pa.remark,
			pac.cat_name,
			pac.cat_short_name,
			pam.model_name,
			mb.number as mobile_number,
			MAX(log.action_at) as assigned_date
		', FALSE);
		$this->db->from('employee_using_device eud');
		$this->db->join('product_accessories pa', 'pa.id = eud.device_id', 'inner');
		$this->db->join('product_accessories_model pam', 'pam.id = pa.device_model', 'left');
		$this->db->join('product_accessory_categories pac', 'pac.id = pa.cat_id', 'left');
		$this->db->join('mobile_numbers mb', 'mb.id = pa.number', 'left');
		$this->db->join('device_usage_log log', 'log.device_id = pa.id AND log.user_id = eud.user_id AND log.action = "assigned"', 'left');
		$this->db->where('eud.user_id', $user_id);
		$this->db->group_by('eud.id');
		$this->db->order_by('pac.cat_name', 'ASC');
		$this->db->order_by('pa.device_name_id', 'ASC');
		return $this->db->get()->result();
	}


	public function get_lifecycle_emergency_contacts($user_id) {
		if (!$this->db->table_exists('xin_employee_contacts')) return array();

		$this->db->select('*');
		$this->db->from('xin_employee_contacts');
		$this->db->where('employee_id', $user_id);
		$this->db->order_by('is_primary', 'DESC');
		$this->db->order_by('contact_id', 'ASC');
		$rows = $this->db->get()->result();

		if (empty($rows)) {
			$emp = $this->db->select('user_id')->from('xin_employees')->where('employee_id', $user_id)->get()->row();
			if (!empty($emp)) {
				$this->db->select('*');
				$this->db->from('xin_employee_contacts');
				$this->db->where('employee_id', $emp->user_id);
				$this->db->order_by('is_primary', 'DESC');
				$this->db->order_by('contact_id', 'ASC');
				$rows = $this->db->get()->result();
			}
		}

		return $rows;
	}

}
