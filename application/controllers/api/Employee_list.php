<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Employee_list extends API_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('api_helper');
    }
    /**
     * demo method
     *
     * @link [api/user/demo]
     * @method POST
     * @return Response|void
     */
    public function test()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            echo json_encode($user_info);
            exit();
        } else {
            echo json_encode($user_info);
            exit();
        }
    }

    function get_employee_data()
    {
        $this->load->model("Salary_model");
        $this->load->model("Attendance_model");
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $employee_id = $this->input->post('employee_id');
            // Attendance
            $this->db->select("
                YEAR(attendance_date) AS year,
                COUNT(*) as total,
                SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END ) AS attend,
                SUM(CASE WHEN attendance_status = 'HalfDay'  AND status = 'HalfDay'  THEN 0.5 ELSE 0 END ) AS HalfDay,
                SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END ) AS absent,
                SUM(CASE WHEN status = 'Off Day' THEN 1 ELSE 0 END ) AS weekend,
                SUM(CASE WHEN status = 'Holiday' THEN 1 ELSE 0 END ) AS holiday,
                SUM(CASE WHEN status = 'Leave' THEN 1 ELSE 0 END ) AS leaves,
                SUM(CASE WHEN attendance_status = 'HalfDay' AND status = 'Hleave' THEN 0.5 ELSE 0 END ) AS Hleave1,
                SUM(CASE WHEN attendance_status = 'Hleave' AND status = 'Hleave' THEN 0.5 ELSE 0 END ) AS Hleave,
                SUM(CASE WHEN extra_ap = 1 THEN 1 ELSE 0 END) AS extra_p,
                SUM(CASE WHEN late_status = '1' THEN 1 ELSE 0 END ) AS late_status,
            ", FALSE);
            $this->db->from('xin_attendance_time');
            $this->db->where('employee_id', $employee_id);
            $this->db->group_by('YEAR(attendance_date)');
            $this->db->order_by('YEAR(attendance_date)', 'DESC');
            $attendance = $this->db->get()->result();

            // Increment
            $this->db->select("
                old_salary, new_salary, effective_date, end_date, status, remark
            ", FALSE);
            $this->db->from('xin_employee_incre_prob');
            $this->db->where('emp_id', $employee_id);
            $this->db->order_by('id', 'DESC');
            $increment = $this->db->get()->result();

            // Salary
            $this->db->select("
                salary_month, basic_salary, aba_deduct, late_deduct, absent_deduct, advanced_salary, lunch_deduct, net_salary, grand_net_salary
            ", FALSE);
            $this->db->from('xin_salary_payslips');
            $this->db->where('employee_id', $employee_id);
            $this->db->order_by('payslip_id', 'DESC');
            $salary = $this->db->get()->result();

            // Advance Salary & Loans
            $loans = [];
            if ($this->db->table_exists('xin_advance_salaries')) {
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
                $this->db->where('emp_id', $employee_id);
                $this->db->group_by("IF(group_id != '' AND group_id IS NOT NULL, group_id, id)");
                $this->db->order_by('MAX(created_at)', 'DESC');
                $loans = $this->db->get()->result();

                foreach ($loans as &$ln) {
                    $ln_status = (int)$ln->status;
                    if ($ln_status == 1) {
                        $ln->status_text = 'Draft';
                    } elseif ($ln_status == 2 || $ln_status == 3) {
                        $ln->status_text = 'Pending';
                    } elseif ($ln_status == 4) {
                        $ln->status_text = !empty($ln->is_paid) ? 'Paid' : 'Approved';
                    } elseif ($ln_status == 5) {
                        $ln->status_text = 'Rejected';
                    } else {
                        $ln->status_text = 'Pending';
                    }
                    $ln->advance_amount = round((float)$ln->advance_amount, 2);
                    $ln->monthly_deduction = round((float)$ln->monthly_deduction, 2);
                }
            }

            // Using Device List
            $using_devices = [];
            if ($this->db->table_exists('employee_using_device')) {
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
                $this->db->where('eud.user_id', $employee_id);
                $this->db->group_by('eud.id');
                $this->db->order_by('pac.cat_name', 'ASC');
                $this->db->order_by('pa.device_name_id', 'ASC');
                $using_devices = $this->db->get()->result();

                foreach ($using_devices as &$dev) {
                    $short_name = !empty($dev->cat_short_name) ? strtoupper(trim($dev->cat_short_name)) : '';
                    $dev_id_val = !empty($dev->device_name_id) ? trim($dev->device_name_id) : $dev->device_id;
                    $dev->device_full_name = 'MHL-' . ($short_name ? $short_name . '-' : '') . $dev_id_val;
                }
            }

            // Emergency Contacts
            $emergency_contacts = [];
            if ($this->db->table_exists('xin_employee_contacts')) {
                $this->db->select('contact_id, employee_id, contact_name, relation, mobile_phone, work_phone, personal_email, address_1 as address, is_primary');
                $this->db->from('xin_employee_contacts');
                $this->db->where('employee_id', $employee_id);
                $this->db->order_by('is_primary', 'DESC');
                $this->db->order_by('contact_id', 'ASC');
                $emergency_contacts = $this->db->get()->result();

                if (empty($emergency_contacts)) {
                    $emp_row = $this->db->select('user_id')->from('xin_employees')->where('employee_id', $employee_id)->get()->row();
                    if (!empty($emp_row)) {
                        $this->db->select('contact_id, employee_id, contact_name, relation, mobile_phone, work_phone, personal_email, address_1 as address, is_primary');
                        $this->db->from('xin_employee_contacts');
                        $this->db->where('employee_id', $emp_row->user_id);
                        $this->db->order_by('is_primary', 'DESC');
                        $this->db->order_by('contact_id', 'ASC');
                        $emergency_contacts = $this->db->get()->result();
                    }
                }
            }

            $this->api_return([
                'status' => true,
                'message' => 'Employee Attendance Data',
                'data' => [
                    'attendance' => $attendance,
                    'increment' => $increment,
                    'salary' => $salary,
                    'loans' => $loans,
                    'using_devices' => $using_devices,
                    'emergency_contacts' => $emergency_contacts
                ]
            ], 200);
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        };
    }

    public function index(){
        $this->db->select('xin_employees.*,xin_departments.department_name,xin_designations.designation_name');
        $this->db->from('xin_employees');
        $this->db->join('xin_departments', 'xin_employees.department_id = xin_departments.department_id', 'left');
        $this->db->join('xin_designations', 'xin_employees.designation_id = xin_designations.designation_id', 'left');
        $this->db->where('xin_employees.user_role_id', 3);
        $this->db->where_in('xin_employees.status', [1,4,5]);
        $this->db->order_by('xin_employees.basic_salary','DESC');
        $data['Employee']=$this->db->get()->result();

        $this->api_return([
            'success' => true,
            'message'=>'Success',
            'data' => $data,
        ],200);
    }

    /**
     * Emergency Contacts API Method
     * GET/POST: api/employee_list/emergency_contacts
     */
    public function emergency_contacts()
    {
        $params = $this->input->post(NULL, TRUE);
        if (empty($params)) {
            $raw_input = file_get_contents('php://input');
            if (!empty($raw_input)) {
                $decoded = json_decode($raw_input, TRUE);
                if (is_array($decoded)) {
                    $params = $decoded;
                }
            }
        }
        if (empty($params)) {
            $params = $this->input->get(NULL, TRUE);
        }

        $employee_id = isset($params['employee_id']) ? trim($params['employee_id']) : (isset($params['user_id']) ? trim($params['user_id']) : null);
        $search = isset($params['search']) ? trim($params['search']) : null;

        $this->db->select("
            CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
            e.contact_no AS employee_phone,
            e.email AS employee_email,
            dept.department_name,
            desg.designation_name,
            c.contact_name,
            c.relation,
            c.mobile_phone,
            c.address_1 AS address,
            c.is_primary
        ", FALSE);
        $this->db->from('xin_employee_contacts c');
        $this->db->join('xin_employees e', 'c.employee_id = e.user_id', 'left');
        $this->db->join('xin_departments dept', 'e.department_id = dept.department_id', 'left');
        $this->db->join('xin_designations desg', 'e.designation_id = desg.designation_id', 'left');

        if (!empty($employee_id)) {
            $this->db->group_start();
            $this->db->where('c.employee_id', $employee_id);
            $this->db->or_where('e.employee_id', $employee_id);
            $this->db->group_end();
        }

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('c.contact_name', $search);
            $this->db->or_like('c.mobile_phone', $search);
            $this->db->or_like('c.work_email', $search);
            $this->db->or_like('c.relation', $search);
            $this->db->or_like("CONCAT(e.first_name, ' ', e.last_name)", $search);
            $this->db->or_like('e.email', $search);
            $this->db->or_like('e.contact_no', $search);
            $this->db->group_end();
        }

        $this->db->order_by('c.contact_id', 'DESC');
        $contacts = $this->db->get()->result();

        $this->api_return([
            'status' => true,
            'message' => 'Emergency contacts retrieved successfully',
            'total_records' => count($contacts),
            'data' => $contacts
        ], 200);
    }

    /**
     * Business Team Employees API Method
     * GET/POST: api/employee_list/business_team_employees
     */
    public function business_team_employees()
    {
        $params = $this->input->post(NULL, TRUE);
        if (empty($params)) {
            $raw_input = file_get_contents('php://input');
            if (!empty($raw_input)) {
                $decoded = json_decode($raw_input, TRUE);
                if (is_array($decoded)) {
                    $params = $decoded;
                }
            }
        }
        if (empty($params)) {
            $params = $this->input->get(NULL, TRUE);
        }

        $user_id = isset($params['user_id']) ? trim($params['user_id']) : (isset($params['employee_id']) ? trim($params['employee_id']) : null);
        $department_id = isset($params['department_id']) ? trim($params['department_id']) : null;
        $department_name = isset($params['department_name']) ? trim($params['department_name']) : null;
        $designation_id = isset($params['designation_id']) ? trim($params['designation_id']) : null;
        $designation_name = isset($params['designation_name']) ? trim($params['designation_name']) : null;
        $search = isset($params['search']) ? trim($params['search']) : null;

        $this->db->select("
            e.user_id,
            e.employee_id AS employee_code,
            e.first_name,
            e.last_name,
            CONCAT(e.first_name, ' ', e.last_name) AS full_name,
            e.email,
            e.contact_no,
            e.gender,
            e.date_of_joining,
            e.status,
            e.is_active,
            dept.department_id,
            dept.department_name,
            desg.designation_id,
            desg.designation_name,
            e.profile_picture
        ", FALSE);
        $this->db->from('xin_employees e');
        $this->db->join('xin_departments dept', 'e.department_id = dept.department_id', 'left');
        $this->db->join('xin_designations desg', 'e.designation_id = desg.designation_id', 'left');

        if (!empty($user_id)) {
            $this->db->group_start();
            $this->db->where('e.user_id', $user_id);
            $this->db->or_where('e.employee_id', $user_id);
            $this->db->group_end();
        }

        if (!empty($department_id)) {
            $this->db->where('e.department_id', $department_id);
        } elseif (!empty($department_name)) {
            $this->db->like('dept.department_name', $department_name);
        } else {
            $this->db->group_start();
            $this->db->where('dept.department_name', 'Business Team');
            $this->db->or_where('e.department_id', 5);
            $this->db->group_end();
        }

        if (!empty($designation_id)) {
            $this->db->where('e.designation_id', $designation_id);
        } elseif (!empty($designation_name)) {
            $this->db->like('desg.designation_name', $designation_name);
        } else {
            $this->db->group_start();
            $this->db->like('desg.designation_name', 'Business Development Executive');
            $this->db->or_like('desg.designation_name', 'Technical Documentation Writer');
            $this->db->group_end();
        }

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like("CONCAT(e.first_name, ' ', e.last_name)", $search);
            $this->db->or_like('e.email', $search);
            $this->db->or_like('e.contact_no', $search);
            $this->db->or_like('e.employee_id', $search);
            $this->db->group_end();
        }

        $this->db->order_by('e.user_id', 'ASC');
        $employees = $this->db->get()->result();

        $base_url = base_url();
        foreach ($employees as &$emp) {
            if (!empty($emp->profile_picture) && $emp->profile_picture != 'no_file') {
                $emp->profile_picture_url = $base_url . 'uploads/profile/' . $emp->profile_picture;
            } else {
                $emp->profile_picture_url = $base_url . 'uploads/profile/default.jpg';
            }
        }

        $this->api_return([
            'status' => true,
            'message' => 'Business team employees retrieved successfully',
            'department_filter' => 'Business Team',
            'designation_filter' => 'Business Development Executive (Technical Documentation Writer)',
            'total_records' => count($employees),
            'data' => $employees
        ], 200);
    }

    /**
     * Complete Employee Lifecycle API Endpoint
     * GET/POST: api/employee-lifecycle?employee_id=38
     */
    public function lifecycle()
    {
        $this->load->model("Reports_model");
        $employee_id = $this->input->get_post("employee_id", TRUE);
        if (empty($employee_id)) {
            $employee_id = $this->input->get_post("user_id", TRUE);
        }

        if (empty($employee_id)) {
            $raw_input = file_get_contents("php://input");
            if (!empty($raw_input)) {
                $decoded = json_decode($raw_input, TRUE);
                if (!empty($decoded["employee_id"])) {
                    $employee_id = $decoded["employee_id"];
                } elseif (!empty($decoded["user_id"])) {
                    $employee_id = $decoded["user_id"];
                }
            }
        }

        if (empty($employee_id)) {
            $this->api_return([
                "status" => false,
                "message" => "employee_id is required",
                "data" => []
            ], 400);
            return;
        }

        $profile = $this->Reports_model->get_lifecycle_employee_profile($employee_id);
        if (empty($profile)) {
            $this->api_return([
                "status" => false,
                "message" => "Employee record not found",
                "data" => []
            ], 404);
            return;
        }

        $user_id = $profile->user_id;
        $joining_date = $profile->date_of_joining ? $profile->date_of_joining : ($profile->created_at ? date("Y-m-d", strtotime($profile->created_at)) : "2020-01-01");

        $emergency_contacts = $this->Reports_model->get_lifecycle_emergency_contacts($user_id);
        $yearly_att         = $this->Reports_model->get_lifecycle_yearly_attendance($user_id, $joining_date);
        $att_details        = $this->Reports_model->get_lifecycle_attendance_details($user_id);
        $leave_summary      = $this->Reports_model->get_lifecycle_leave_summary($user_id, $joining_date);
        $salary_history     = $this->Reports_model->get_lifecycle_salary_history($user_id);
        $promotions         = $this->Reports_model->get_lifecycle_promotions($user_id);
        $transfers          = $this->Reports_model->get_lifecycle_transfers($user_id);
        $loans              = $this->Reports_model->get_lifecycle_loans($user_id);
        $using_devices      = $this->Reports_model->get_lifecycle_using_devices($user_id);

        $this->api_return([
            "status" => true,
            "message" => "Employee Lifecycle Data",
            "data" => [
                "profile"            => $profile,
                "emergency_contacts" => $emergency_contacts,
                "yearly_attendance"  => $yearly_att,
                "attendance_details" => $att_details,
                "leave_summary"      => $leave_summary,
                "salary_history"     => $salary_history,
                "loans"              => $loans,
                "using_devices"      => $using_devices,
                "promotions"         => $promotions,
                "transfers"          => $transfers
            ]
        ], 200);
    }

}
